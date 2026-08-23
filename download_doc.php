<?php
declare(strict_types=1);

require_once __DIR__ . '/lib_documents.php';

$orderRef = trim((string)($_GET['order'] ?? ''));
$type = trim((string)($_GET['type'] ?? ''));
$inline = !empty($_GET['inline']);

if ($orderRef === '' || !isset(documents_types()[$type])) {
    http_response_code(400);
    echo h(t('site.doc.invalid_params'));
    exit;
}

if (app_frontend_only()) {
    http_response_code(503);
    echo h(t('site.doc.design_disabled'));
    exit;
}

$context = documents_order_context_by_ref($orderRef);
if (!$context) {
    http_response_code(404);
    echo h(t('site.order.not_found'));
    exit;
}

$order = (array)$context['order'];
if (!documents_user_can_access_order($order)) {
    http_response_code(403);
    echo h(t('site.common.access_denied'));
    exit;
}

$doc = documents_get((int)$order['id'], $type);
if (!$doc) {
    http_response_code(404);
    echo h(t('site.doc.not_generated'));
    exit;
}

try {
    $absolute = documents_absolute_path((string)$doc['file_path']);
} catch (InvalidArgumentException) {
    http_response_code(400);
    echo 'Chemin document invalide.';
    exit;
}

if (!is_file($absolute)) {
    http_response_code(404);
    echo 'Fichier introuvable sur le serveur.';
    exit;
}

$filename = basename($absolute);
$size = filesize($absolute);
if ($size === false) {
    http_response_code(500);
    echo 'Impossible de lire le fichier.';
    exit;
}

header('Content-Type: application/pdf');
header('Content-Length: ' . (string)$size);
header('Cache-Control: private, max-age=0, must-revalidate');
header('Pragma: public');

if ($inline) {
    header('Content-Disposition: inline; filename="' . rawurlencode($filename) . '"');
} else {
    header('Content-Disposition: attachment; filename="' . rawurlencode($filename) . '"');
}

readfile($absolute);
exit;
