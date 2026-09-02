<?php
declare(strict_types=1);

/**
 * Router for `php -S localhost:8080 router.php`.
 * Forces correct MIME types so mobile Safari does not ignore CSS/JS.
 */
$uri = (string)(parse_url((string)($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/');
$uri = rawurldecode($uri);
$file = __DIR__ . str_replace('/', DIRECTORY_SEPARATOR, $uri);

$types = [
    'css' => 'text/css; charset=UTF-8',
    'js' => 'text/javascript; charset=UTF-8',
    'svg' => 'image/svg+xml',
    'json' => 'application/json; charset=UTF-8',
    'woff2' => 'font/woff2',
    'woff' => 'font/woff',
    'png' => 'image/png',
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'gif' => 'image/gif',
    'webp' => 'image/webp',
    'ico' => 'image/x-icon',
];

if ($uri !== '/' && is_file($file) && is_readable($file)) {
    $ext = strtolower((string)pathinfo($file, PATHINFO_EXTENSION));
    if (isset($types[$ext])) {
        header('Content-Type: ' . $types[$ext]);
        header('Cache-Control: public, max-age=600');
        readfile($file);
        return true;
    }
    return false;
}

return false;
