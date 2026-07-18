<?php
declare(strict_types=1);

function pdf_load_tcpdf(): void
{
    static $loaded = false;
    if ($loaded) {
        return;
    }

    $candidates = [
        dirname(__DIR__) . '/vendor/tecnickcom/tcpdf/tcpdf.php',
        dirname(__DIR__) . '/vendor/tcpdf/tcpdf.php',
    ];

    foreach ($candidates as $path) {
        if (is_file($path)) {
            require_once $path;
            $loaded = true;
            return;
        }
    }

    throw new RuntimeException('TCPDF introuvable. Executez "composer install" ou placez TCPDF dans vendor/tcpdf/.');
}
