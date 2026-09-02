<?php
declare(strict_types=1);

// Bootstrap minimal for PHP "e-commerce" pages.
// - Session + cart
// - CSRF
// - Helpers output (XSS-safe)

if (session_status() !== PHP_SESSION_ACTIVE) {
    // HTTPS behind ngrok / reverse proxies uses X-Forwarded-Proto.
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => $https,
    ]);
    session_start();
}

// Defaults
$_SESSION['currency'] = $_SESSION['currency'] ?? 'USD';
$_SESSION['locale'] = $_SESSION['locale'] ?? 'en-US';

/**
* Mode "design only" (frontend only).
 * - true  => disable temporarily the business logic (auth/DB/checkout) to work on the design.
 * - false => reactivate the back afterwards.
 */
if (!defined('APP_FRONTEND_ONLY')) {
    define('APP_FRONTEND_ONLY', true);
}

function app_frontend_only(): bool
{
    return (bool)APP_FRONTEND_ONLY;
}

// Session idle timeout (basic hardening)
$now = time();
if (isset($_SESSION['_last_activity']) && is_int($_SESSION['_last_activity'])) {
    $idleSeconds = $now - $_SESSION['_last_activity'];
    if ($idleSeconds > 60 * 45) { // 45 minutes
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }
}
$_SESSION['_last_activity'] = $now;

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Base URL path of this project relative to the web server document root.
 *
 * SCRIPT_NAME is preferred so reverse proxies / ngrok keep the public URL path.
 *
 * Examples:
 * - If DOCUMENT_ROOT = C:\Sites and project is C:\Sites\Farm_project → "/Farm_project"
 * - If project is served as document root → ""
 */
function app_base_path(): string
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }

    $projectRoot = realpath(__DIR__) ?: __DIR__;
    $projectRoot = rtrim(str_replace('\\', '/', $projectRoot), '/');

    $scriptFilename = str_replace('\\', '/', (string)($_SERVER['SCRIPT_FILENAME'] ?? ''));
    $scriptName = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? ''));

    if ($scriptFilename !== '' && $scriptName !== '' && str_starts_with($scriptFilename, $projectRoot . '/')) {
        $relFs = substr($scriptFilename, strlen($projectRoot)); // e.g. "/auth/login.php"
        $relFs = str_replace('\\', '/', (string)$relFs);
        if ($relFs !== '' && str_ends_with($scriptName, $relFs)) {
            $cached = rtrim((string)substr($scriptName, 0, -strlen($relFs)), '/');
            return $cached;
        }
    }

    $docRoot = rtrim(str_replace('\\', '/', (string)($_SERVER['DOCUMENT_ROOT'] ?? '')), '/');
    if ($docRoot !== '' && str_starts_with($projectRoot, $docRoot)) {
        $rel = substr($projectRoot, strlen($docRoot));
        $rel = '/' . ltrim((string)$rel, '/');
        $cached = $rel === '/' ? '' : $rel;
        return $cached;
    }

    $dir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
    $cached = ($dir === '' || $dir === '/') ? '' : $dir;
    return $cached;
}

/** Build a URL within this project (handles subfolders). */
function app_url(string $path): string
{
    $base = app_base_path();
    return ($base !== '' ? $base : '') . '/' . ltrim($path, '/');
}

function app_host_is_tunnel(): bool
{
    $host = strtolower((string)($_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? ''));
    $forwarded = strtolower((string)($_SERVER['HTTP_X_FORWARDED_HOST'] ?? ''));
    foreach ([$host, $forwarded] as $value) {
        if ($value !== '' && (str_contains($value, 'ngrok') || str_contains($value, 'loca.lt'))) {
            return true;
        }
    }
    return false;
}

/** Cache-bust static assets so Safari/ngrok never reuse an interstitial HTML response as CSS/JS. */
function app_asset_url(string $path): string
{
    $url = app_url($path);
    $full = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, ltrim($path, '/'));
    if (is_file($full)) {
        $url .= (str_contains($url, '?') ? '&' : '?') . 'v=' . filemtime($full);
    }
    return $url;
}

/** Stylesheets loaded as <link> (theme.css is inlined in the head). */
function app_linked_stylesheet_paths(): array
{
    return [
        'styles/globals.css',
        'style/index.css',
        'style/pages.css',
        'styles/components.css',
        'styles/responsive.css',
    ];
}

function app_print_head_assets(): void
{
    echo '<link rel="icon" href="' . h(app_asset_url('assets/logo/favicon.svg')) . '" type="image/svg+xml">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
    echo '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@400;500;600&display=swap">' . "\n";

    $themePath = __DIR__ . DIRECTORY_SEPARATOR . 'styles' . DIRECTORY_SEPARATOR . 'theme.css';
    if (is_file($themePath)) {
        $theme = (string)file_get_contents($themePath);
        $theme = str_ireplace(['</style', '<script'], ['<\\/style', '&lt;script'], $theme);
        echo '<style id="app-theme">' . $theme . "</style>\n";
    }

    foreach (app_linked_stylesheet_paths() as $path) {
        echo '<link rel="stylesheet" href="' . h(app_asset_url($path)) . '">' . "\n";
    }

    echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">' . "\n";
    app_print_css_recovery();
}

/**
 * If a tunnel (ngrok) or Safari cached an HTML warning as CSS, reload stylesheets
 * with the skip header and inject them inline.
 */
function app_print_css_recovery(): void
{
    $hrefs = array_map(static fn(string $path): string => app_asset_url($path), app_linked_stylesheet_paths());
    $json = json_encode($hrefs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    if (!is_string($json)) {
        return;
    }
    echo <<<HTML
<script>
(function () {
  var hrefs = {$json};
  var injected = false;
  function cssMissing() {
    var v = getComputedStyle(document.documentElement).getPropertyValue('--app-css-loaded');
    return !String(v || '').trim();
  }
  function recover() {
    if (injected || !cssMissing()) return;
    injected = true;
    hrefs.forEach(function (href) {
      var url = href + (href.indexOf('?') >= 0 ? '&' : '?') + 'ngrok-skip-browser-warning=1';
      fetch(url, { credentials: 'same-origin', headers: { 'ngrok-skip-browser-warning': '1' } })
        .then(function (r) { return r.text(); })
        .then(function (css) {
          if (!css || /\\s*<(!DOCTYPE|html|head|body)\\b/i.test(css)) return;
          var s = document.createElement('style');
          s.setAttribute('data-css-recover', href);
          s.textContent = css;
          document.head.appendChild(s);
        })
        .catch(function () {});
    });
  }
  if (document.readyState === 'complete') recover();
  else window.addEventListener('load', recover);
  setTimeout(recover, 400);
})();
</script>
HTML;
}

if (!headers_sent() && app_host_is_tunnel()) {
    header('Cache-Control: no-store');
}

function url_with_params(string $path, array $params = []): string
{
    if (!$params) return $path;
    $qs = http_build_query($params);
    return $path . (str_contains($path, '?') ? '&' : '?') . $qs;
}

function money(float $amount, ?string $currency = null, ?string $locale = null): string
{
    $currency = $currency ?? ($_SESSION['currency'] ?? 'USD');
    $locale = $locale ?? ($_SESSION['locale'] ?? 'en-US');

    // intl may not be activated everywhere; fallback proper.
    if (class_exists(\NumberFormatter::class)) {
        try {
            $fmt = new \NumberFormatter($locale, \NumberFormatter::CURRENCY);
            $fmt->setTextAttribute(\NumberFormatter::CURRENCY_CODE, $currency);
            $out = $fmt->formatCurrency($amount, $currency);
            if (is_string($out)) return $out;
        } catch (\Throwable) {
            // ignore and fallback
        }
    }
    return $currency . ' ' . number_format($amount, 2, '.', ' ');
}

function csrf_token(): string
{
    if (!isset($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_meta_tag(): string
{
    return '<meta name="csrf-token" content="' . h(csrf_token()) . '">';
}

function require_csrf(): void
{
    $token = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(403);
        echo 'CSRF invalid or expired.';
        exit;
    }
}

function is_post(): bool
{
    return (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
}

function redirect(string $to): void
{
    header('Location: ' . $to);
    exit;
}

function flash_set(string $key, string $message): void
{
    $_SESSION['_flash'] = is_array($_SESSION['_flash'] ?? null) ? $_SESSION['_flash'] : [];
    $_SESSION['_flash'][$key] = $message;
}

function flash_get(string $key): ?string
{
    if (!is_array($_SESSION['_flash'] ?? null)) return null;
    if (!array_key_exists($key, $_SESSION['_flash'])) return null;
    $msg = $_SESSION['_flash'][$key];
    unset($_SESSION['_flash'][$key]);
    return is_string($msg) ? $msg : null;
}

function current_url_path(): string
{
    $uri = (string)($_SERVER['REQUEST_URI'] ?? '/');
    $path = parse_url($uri, PHP_URL_PATH);
    return is_string($path) && $path !== '' ? $path : '/';
}

function safe_next_url(string $fallback = 'index.php'): string
{
    $next = trim((string)($_GET['next'] ?? $_POST['next'] ?? ''));
    if ($next === '') return $fallback;
    // Only allow relative paths within the site (no scheme, no host).
    if (preg_match('/^\w+:\/\//', $next)) return $fallback;
    if (str_starts_with($next, '//')) return $fallback;
    return $next;
}

require_once __DIR__ . '/lib_config.php';
require_once __DIR__ . '/lib_plugins.php';
plugin_load_all();

