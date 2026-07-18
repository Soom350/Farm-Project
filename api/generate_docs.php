<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/lib_documents.php';

header('Content-Type: application/json; charset=UTF-8');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Methode non autorisee.'], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!documents_user_is_admin()) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Acces refuse. Session admin requise.'], JSON_UNESCAPED_UNICODE);
    exit;
}

require_csrf();

$orderRef = trim((string)($_POST['order_ref'] ?? ''));
$type = trim((string)($_POST['document_type'] ?? ''));
$notifyCustomer = !empty($_POST['notify_customer']);

if ($orderRef === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Reference commande manquante.'], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    if ($type === 'all') {
        $result = documents_generate_all($orderRef);
        if (!($result['ok'] ?? false)) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => (string)($result['error'] ?? 'Erreur generation.')], JSON_UNESCAPED_UNICODE);
            exit;
        }

        echo json_encode([
            'ok' => true,
            'message' => 'Tous les documents ont ete generes.',
            'documents' => $result['documents'] ?? [],
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if (!isset(documents_types()[$type])) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Type de document invalide.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $result = documents_generate($orderRef, $type);
    if (!($result['ok'] ?? false)) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => (string)($result['error'] ?? 'Erreur generation.')], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $payload = [
        'ok' => true,
        'message' => 'Document genere.',
        'document' => $result,
    ];

    if ($notifyCustomer && $type === 'receipt') {
        $notify = documents_notify_customer_receipt($orderRef);
        $payload['customer_notified'] = (bool)($notify['ok'] ?? false);
        if (!($notify['ok'] ?? false)) {
            $payload['notify_error'] = (string)($notify['error'] ?? 'Notification impossible.');
        }
    }

    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
