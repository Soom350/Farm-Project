<?php
declare(strict_types=1);

/** @return list<string> */
function app_supported_langs(): array
{
    return ['fr', 'en'];
}

function app_lang(): string
{
    static $resolved = null;
    if ($resolved !== null) {
        return $resolved;
    }

    $sessionLang = $_SESSION['app_lang'] ?? null;
    if (is_string($sessionLang) && in_array($sessionLang, app_supported_langs(), true)) {
        $resolved = $sessionLang;
        return $resolved;
    }

    $cookie = (string)($_COOKIE['app_lang'] ?? '');
    if (in_array($cookie, app_supported_langs(), true)) {
        $_SESSION['app_lang'] = $cookie;
        $resolved = $cookie;
        return $resolved;
    }

    $resolved = 'fr';
    $_SESSION['app_lang'] = $resolved;

    return $resolved;
}

function app_set_lang(string $lang): void
{
    if (!in_array($lang, app_supported_langs(), true)) {
        return;
    }

    $_SESSION['app_lang'] = $lang;
    $_SESSION['locale'] = $lang === 'fr' ? 'fr-FR' : 'en-US';

    setcookie('app_lang', $lang, [
        'expires' => time() + 86400 * 365,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    ]);
}

function app_html_lang(): string
{
    return app_lang();
}

/** @return array<string, string> */
function i18n_strings(): array
{
    static $cache = [];

    $lang = app_lang();
    if (isset($cache[$lang])) {
        return $cache[$lang];
    }

    $path = __DIR__ . DIRECTORY_SEPARATOR . 'lang' . DIRECTORY_SEPARATOR . $lang . '.php';
    $cache[$lang] = is_file($path) ? (array)(require $path) : [];

    return $cache[$lang];
}

function t(string $key, array $replace = []): string
{
    $text = i18n_strings()[$key] ?? $key;

    foreach ($replace as $name => $value) {
        $text = str_replace(':' . $name, (string)$value, $text);
    }

    return $text;
}

function order_status_label(string $status): string
{
    $key = 'admin.status.' . $status;
    $label = t($key);
    return $label === $key ? $status : $label;
}

function availability_label(string $availability): string
{
    $key = 'catalog.avail.' . $availability;
    $label = t($key);
    return $label === $key ? $availability : $label;
}

function lang_switch_url(string $lang): string
{
    $next = current_url_path();
    $base = app_base_path();
    $indexPath = app_url('index.php');

    $isHome = $next === '/'
        || $next === $indexPath
        || ($base !== '' && ($next === $base || $next === $base . '/'))
        || ($base === '' && $next === '/index.php');

    if ($isHome) {
        $next = $indexPath;
    }

    return url_with_params(app_url('set-lang.php'), [
        'lang' => $lang,
        'next' => $next,
    ]);
}
