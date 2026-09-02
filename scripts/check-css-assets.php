<?php
declare(strict_types=1);

/**
 * Smoke checks for CSS loading (mobile / ngrok regressions).
 * Run: php scripts/check-css-assets.php
 */

$root = dirname(__DIR__);
$failures = 0;

function fail(string $msg): void
{
    global $failures;
    $failures++;
    fwrite(STDERR, "FAIL: {$msg}\n");
}

function pass(string $msg): void
{
    fwrite(STDOUT, "OK: {$msg}\n");
}

function strip_css_comments(string $text): string
{
    $out = '';
    $i = 0;
    $n = strlen($text);
    while ($i < $n) {
        if ($i + 1 < $n && $text[$i] === '/' && $text[$i + 1] === '*') {
            $end = strpos($text, '*/', $i + 2);
            if ($end === false) {
                return $out . "\n/*UNCLOSED*/";
            }
            $i = $end + 2;
            continue;
        }
        $out .= $text[$i];
        $i++;
    }
    return $out;
}

$indexCss = (string)file_get_contents($root . '/style/index.css');
$strippedIndex = strip_css_comments($indexCss);
if (str_contains($strippedIndex, '/*UNCLOSED*/') || str_contains($strippedIndex, '*/')) {
    fail('style/index.css has an unclosed or nested CSS comment');
} else {
    pass('style/index.css has no nested comments');
}

$globals = (string)file_get_contents($root . '/styles/globals.css');
$globalsStripped = strip_css_comments($globals);
if (preg_match('/@import\b/', $globalsStripped)) {
    fail('styles/globals.css still uses @import (blocks CSS on mobile/ngrok)');
} else {
    pass('styles/globals.css has no @import');
}
if (!str_contains($globals, '--app-css-loaded')) {
    fail('styles/globals.css missing --app-css-loaded canary');
} else {
    pass('styles/globals.css defines --app-css-loaded');
}

foreach (['style/index.css', 'style/pages.css', 'styles/globals.css', 'styles/theme.css', 'styles/components.css', 'styles/responsive.css'] as $rel) {
    $text = (string)file_get_contents($root . '/' . $rel);
    $stripped = strip_css_comments($text);
    $braces = 0;
    $min = 0;
    $len = strlen($stripped);
    for ($i = 0; $i < $len; $i++) {
        $ch = $stripped[$i];
        if ($ch === '{') {
            $braces++;
        } elseif ($ch === '}') {
            $braces--;
            $min = min($min, $braces);
        }
    }
    if ($braces !== 0 || $min < 0) {
        fail("{$rel} brace mismatch braces={$braces} min={$min}");
    } else {
        pass("{$rel} braces balanced");
    }
}

$bootstrap = (string)file_get_contents($root . '/lib_bootstrap.php');
foreach (['app_print_head_assets', 'app_asset_url', 'app_print_css_recovery'] as $fn) {
    if (!str_contains($bootstrap, "function {$fn}")) {
        fail("missing {$fn}()");
    } else {
        pass("{$fn}() is defined");
    }
}

foreach (['index.php', 'layout_top.php', 'admin/layout_top.php'] as $rel) {
    $src = (string)file_get_contents($root . '/' . $rel);
    if (!str_contains($src, 'app_print_head_assets()')) {
        fail("{$rel} does not call app_print_head_assets()");
    } else {
        pass("{$rel} uses shared head assets");
    }
    if (str_contains($src, "media=\"print\" onload=\"this.media='all'\"")) {
        fail("{$rel} still uses print-media Font Awesome trick");
    }
    if (str_contains($src, 'fas fa-bars')) {
        fail("{$rel} still depends on Font Awesome for the hamburger");
    }
}

$responsive = (string)file_get_contents($root . '/styles/responsive.css');
if (!str_contains($responsive, '.nav-toggle__icon')) {
    fail('styles/responsive.css missing CSS hamburger (.nav-toggle__icon)');
} else {
    pass('CSS hamburger is defined');
}

if (!is_file($root . '/router.php')) {
    fail('router.php is missing');
} else {
    pass('router.php exists');
}

exit($failures === 0 ? 0 : 1);
