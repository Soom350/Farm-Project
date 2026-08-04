<?php
declare(strict_types=1);

require_once __DIR__ . '/lib_bootstrap.php';

/**
 * Mailer: SMTP (production/local) avec journalisation dans data/mail.log.
 * Config via .env: MAIL_DRIVER=smtp|log, MAIL_HOST, MAIL_PORT, etc.
 */
function mail_log_path(): string
{
    return __DIR__ . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'mail.log';
}

function mail_driver(): string
{
    $driver = strtolower(trim((string)app_env('MAIL_DRIVER', 'log')));
    return in_array($driver, ['smtp', 'log'], true) ? $driver : 'log';
}

function mail_is_smtp_configured(): bool
{
    return mail_driver() === 'smtp'
        && trim((string)app_env('MAIL_HOST', '')) !== ''
        && trim((string)app_env('MAIL_USERNAME', '')) !== ''
        && trim((string)app_env('MAIL_PASSWORD', '')) !== '';
}

function mail_log_entry(array $entry): void
{
    $dir = dirname(mail_log_path());
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    file_put_contents(mail_log_path(), json_encode($entry, JSON_UNESCAPED_UNICODE) . PHP_EOL, FILE_APPEND | LOCK_EX);
}

/**
 * @return array{ok:bool, error:?string, mode:string}
 */
function send_email(string $to, string $subject, string $body): array
{
    $to = trim($to);
    $subject = trim($subject);
    $fromAddress = trim((string)app_env('MAIL_FROM_ADDRESS', (string)app_env('MAIL_USERNAME', 'noreply@timbuktu-farming.local')));
    $fromName = trim((string)app_env('MAIL_FROM_NAME', 'Timbuktu Farming'));

    $entry = [
        'at' => gmdate('c'),
        'to' => $to,
        'from' => $fromAddress,
        'subject' => $subject,
        'body' => $body,
        'mode' => 'log',
        'ok' => false,
        'error' => null,
    ];

    if ($to === '' || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
        $entry['error'] = 'Adresse destinataire invalide.';
        mail_log_entry($entry);
        return ['ok' => false, 'error' => $entry['error'], 'mode' => 'log'];
    }

    if (mail_is_smtp_configured()) {
        $result = mail_send_smtp($to, $subject, $body, $fromAddress, $fromName);
        $entry['mode'] = 'smtp';
        $entry['ok'] = $result['ok'];
        $entry['error'] = $result['error'];
        mail_log_entry($entry);
        return $result + ['mode' => 'smtp'];
    }

    // Mode log: site utilisable en local sans SMTP.
    $entry['ok'] = true;
    $entry['mode'] = 'log';
    $entry['error'] = 'SMTP non configure: email ecrit dans data/mail.log uniquement.';
    mail_log_entry($entry);
    return ['ok' => true, 'error' => $entry['error'], 'mode' => 'log'];
}

/**
 * @return array{ok:bool, error:?string}
 */
function mail_send_smtp(string $to, string $subject, string $body, string $fromAddress, string $fromName): array
{
    $host = trim((string)app_env('MAIL_HOST', ''));
    $port = (int)app_env('MAIL_PORT', '587');
    $encryption = strtolower(trim((string)app_env('MAIL_ENCRYPTION', 'tls'))); // tls|ssl|none
    $username = (string)app_env('MAIL_USERNAME', '');
    $password = (string)app_env('MAIL_PASSWORD', '');
    $timeout = (int)app_env('MAIL_TIMEOUT', '30');

    if ($port <= 0) {
        $port = $encryption === 'ssl' ? 465 : 587;
    }

    $remote = ($encryption === 'ssl' ? 'ssl://' : '') . $host;
    $errno = 0;
    $errstr = '';
    $fp = @stream_socket_client(
        $remote . ':' . $port,
        $errno,
        $errstr,
        $timeout,
        STREAM_CLIENT_CONNECT,
        stream_context_create([
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
                'allow_self_signed' => false,
            ],
        ])
    );

    if (!is_resource($fp)) {
        return ['ok' => false, 'error' => "Connexion SMTP impossible ({$errno}): {$errstr}"];
    }

    stream_set_timeout($fp, $timeout);

    try {
        mail_smtp_expect($fp, [220]);
        $ehloHost = preg_replace('/^www\./', '', (string)(parse_url((string)app_env('APP_URL', 'localhost'), PHP_URL_HOST) ?: 'localhost'));
        mail_smtp_cmd($fp, 'EHLO ' . $ehloHost, [250]);

        if ($encryption === 'tls') {
            mail_smtp_cmd($fp, 'STARTTLS', [220]);
            $crypto = STREAM_CRYPTO_METHOD_TLS_CLIENT;
            if (defined('STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT')) {
                $crypto = STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | (defined('STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT') ? STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT : 0);
            }
            if (!stream_socket_enable_crypto($fp, true, $crypto)) {
                throw new RuntimeException('STARTTLS / TLS echoue.');
            }
            mail_smtp_cmd($fp, 'EHLO ' . $ehloHost, [250]);
        }

        mail_smtp_cmd($fp, 'AUTH LOGIN', [334]);
        mail_smtp_cmd($fp, base64_encode($username), [334]);
        mail_smtp_cmd($fp, base64_encode($password), [235]);

        mail_smtp_cmd($fp, 'MAIL FROM:<' . $fromAddress . '>', [250]);
        mail_smtp_cmd($fp, 'RCPT TO:<' . $to . '>', [250, 251]);
        mail_smtp_cmd($fp, 'DATA', [354]);

        $headers = [
            'Date: ' . date('r'),
            'From: ' . mail_format_address($fromAddress, $fromName),
            'To: <' . $to . '>',
            'Subject: ' . mail_encode_header($subject),
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: 8bit',
            'Message-ID: <' . bin2hex(random_bytes(16)) . '@' . $ehloHost . '>',
        ];

        $payload = implode("\r\n", $headers) . "\r\n\r\n" . mail_dot_stuff($body) . "\r\n.";
        fwrite($fp, $payload . "\r\n");
        mail_smtp_expect($fp, [250]);
        mail_smtp_cmd($fp, 'QUIT', [221]);

        return ['ok' => true, 'error' => null];
    } catch (Throwable $e) {
        return ['ok' => false, 'error' => $e->getMessage()];
    } finally {
        if (is_resource($fp)) {
            fclose($fp);
        }
    }
}

function mail_format_address(string $email, string $name): string
{
    $name = trim($name);
    if ($name === '') {
        return '<' . $email . '>';
    }
    return mail_encode_header($name) . ' <' . $email . '>';
}

function mail_encode_header(string $value): string
{
    if (preg_match('/^[\x20-\x7E]*$/', $value)) {
        return $value;
    }
    return '=?UTF-8?B?' . base64_encode($value) . '?=';
}

function mail_dot_stuff(string $body): string
{
    $body = str_replace(["\r\n", "\r"], "\n", $body);
    $body = str_replace("\n", "\r\n", $body);
    return preg_replace('/^\./m', '..', $body) ?? $body;
}

/**
 * @param resource $fp
 * @param list<int> $okCodes
 */
function mail_smtp_cmd($fp, string $command, array $okCodes): void
{
    fwrite($fp, $command . "\r\n");
    mail_smtp_expect($fp, $okCodes);
}

/**
 * @param resource $fp
 * @param list<int> $okCodes
 */
function mail_smtp_expect($fp, array $okCodes): string
{
    $response = '';
    while (($line = fgets($fp, 515)) !== false) {
        $response .= $line;
        if (isset($line[3]) && $line[3] === ' ') {
            break;
        }
    }

    $code = (int)substr($response, 0, 3);
    if (!in_array($code, $okCodes, true)) {
        throw new RuntimeException('SMTP ' . $code . ': ' . trim($response));
    }
    return $response;
}
