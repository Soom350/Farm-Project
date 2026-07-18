<?php
declare(strict_types=1);

require_once __DIR__ . '/PdfHelper.php';

/** @param array<string, mixed> $context */
function generate_order_receipt_pdf(array $context, string $absoluteDir): array
{
    $order = (array)($context['order'] ?? []);
    $items = (array)($context['items'] ?? []);
    $company = (array)($context['company'] ?? []);
    $customer = (array)($context['customer'] ?? []);
    $currency = (string)($order['currency'] ?? 'USD');
    $orderRef = (string)($order['order_ref'] ?? '');

    $pdf = new PdfHelper('P', 'mm', 'A4', true, 'UTF-8', false);
    $pdf->SetCreator('Timbuktu Farming');
    $pdf->SetAuthor((string)($company['brand'] ?? 'Timbuktu Farming'));
    $pdf->SetTitle('Recu ' . $orderRef);
    $pdf->setDocumentMeta('Recu de commande / Order Receipt');
    $pdf->SetMargins(10, 28, 10);
    $pdf->SetAutoPageBreak(true, 18);
    $pdf->AddPage();

    $pdf->SetFont('helvetica', 'B', 11);
    $pdf->Cell(95, 6, 'Recu N° : ' . $orderRef, 0, 0, 'L');
    $pdf->Cell(95, 6, 'Date : ' . (string)($order['created_at'] ?? ''), 0, 1, 'R');
    $pdf->Ln(2);

    $status = (string)($order['status'] ?? 'processing');
    $pdf->renderStatusBadge(documents_status_label($status), documents_status_badge_rgb($status));

    $pdf->renderTwoColumnBlocks(
        'Expediteur / Shipper',
        [
            (string)($company['legal_name'] ?? ''),
            (string)($company['address_line1'] ?? ''),
            (string)($company['address_line2'] ?? ''),
            'Email : ' . (string)($company['email'] ?? ''),
            'Tel : ' . (string)($company['phone'] ?? ''),
        ],
        'Client / Customer',
        array_merge(
            [(string)($customer['name'] ?? '')],
            !empty($customer['company']) ? [(string)$customer['company']] : [],
            (array)($customer['address_lines'] ?? []),
            ['Email : ' . (string)($customer['email'] ?? '')]
        )
    );

    $pdf->renderSectionTitle('Detail des produits / Product details');

    $rows = [];
    foreach ($items as $item) {
        $rows[] = [
            (string)($item['name'] ?? ''),
            (string)($item['hs_code'] ?? ''),
            (string)($item['qty'] ?? 0),
            (string)($item['unit'] ?? 'u'),
            money((float)($item['unit_price'] ?? 0), $currency),
            money((float)($item['line_total'] ?? 0), $currency),
        ];
    }

    $pdf->renderDataTable(
        ['Designation', 'Code HS', 'Qte', 'Unite', 'P.U.', 'Total'],
        $rows,
        [58, 22, 12, 16, 28, 28],
        ['L', 'C', 'C', 'C', 'R', 'R']
    );

    $pdf->renderTotalsBlock([
        ['label' => 'Sous-total / Subtotal', 'value' => money((float)($order['subtotal'] ?? 0), $currency)],
        ['label' => 'Frais de port / Shipping', 'value' => money((float)($order['shipping'] ?? 0), $currency)],
        ['label' => 'Taxes (' . round((float)($order['tax_rate'] ?? 0) * 100, 1) . '%)', 'value' => money((float)($order['taxes'] ?? 0), $currency)],
        ['label' => 'TOTAL', 'value' => money((float)($order['total'] ?? 0), $currency), 'strong' => true],
    ]);

    $pdf->renderSectionTitle('Informations complementaires');
    $pdf->renderParagraph('Incoterm : ' . (string)($company['incoterm'] ?? 'FOB') . ' ' . (string)($company['incoterm_place'] ?? ''));
    $pdf->renderParagraph('Mode de livraison : ' . (string)($order['delivery_method'] ?? '') . ' (' . (string)($order['delivery_estimate_days'] ?? '') . ' jours)');
    $pdf->renderParagraph('Paiement : ' . (string)($order['payment_method'] ?? ''));
    $pdf->renderParagraph('Merci pour votre achat. Ce recu confirme la prise en compte de votre commande.');

    $filename = 'receipt-' . preg_replace('/[^A-Za-z0-9_-]+/', '-', $orderRef) . '.pdf';
    $absolute = rtrim($absoluteDir, '\\/') . DIRECTORY_SEPARATOR . $filename;
    $pdf->Output($absolute, 'F');

    return [
        'ok' => true,
        'path' => documents_relative_path((int)$order['id'], 'receipt', $filename),
        'filename' => $filename,
    ];
}
