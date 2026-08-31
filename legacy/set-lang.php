<?php
declare(strict_types=1);

require_once __DIR__ . '/lib_bootstrap.php';

$lang = trim((string)($_GET['lang'] ?? ''));
if (in_array($lang, app_supported_langs(), true)) {
    app_set_lang($lang);
}

$next = trim((string)($_GET['next'] ?? ''));
$target = $next !== '' ? safe_next_url($next) : safe_next_url(app_url('index.php'));

redirect($target);
