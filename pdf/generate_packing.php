<?php
declare(strict_types=1);

require_once __DIR__ . '/PdfHelper.php';

/** @param array<string, mixed> $context */
function generate_order_packing_pdf(array $context, string $absoluteDir): array
{
    $order = (array)($context['order'] ?? []);
    $items = (array)($context['items'] ?? []);
    $company = (array)($context['company'] ?? []);
    $customer = (array)($context['customer'] ?? []);
    $orderRef = (string)($order['order_ref'] ?? '');

    $packages = documents_build_packages($items);

    $pdf = new PdfHelper('P', 'mm', 'A4', true, 'UTF-8', false);
    $pdf->SetCreator('Timbuktu Farming');
    $pdf->SetAuthor((string)($company['brand'] ?? 'Timbuktu Farming'));
    $pdf->SetTitle('Packing list ' . $orderRef);
    $pdf->setDocumentMeta('Packing list / Liste de colisage');
    $pdf->SetMargins(10, 28, 10);
    $pdf->SetAutoPageBreak(true, 18);
    $pdf->AddPage();

    $pdf->SetFont('helvetica', 'B', 11);
    $pdf->Cell(0, 6, 'Commande / Order: ' . $orderRef, 0, 1, 'L');
    $pdf->SetFont('helvetica', '', 9);
    $pdf->Cell(0, 5, 'Destinataire / Consignee: ' . (string)($customer['name'] ?? ''), 0, 1, 'L');
    $pdf->Ln(2);

    $pdf->renderTwoColumnBlocks(
        'Expediteur / Shipper',
        [
            (string)($company['legal_name'] ?? ''),
            (string)($company['address_line1'] ?? ''),
            (string)($company['address_line2'] ?? ''),
        ],
        'Livraison / Delivery',
        (array)($customer['address_lines'] ?? [])
    );

    $pdf->renderSectionTitle('Detail des colis / Package details');

    $rows = [];
    $totalNet = 0.0;
    $totalGross = 0.0;
    $totalVolume = 0.0;

    foreach ($packages as $pkg) {
        $volume = ((float)$pkg['length_cm'] * (float)$pkg['width_cm'] * (float)$pkg['height_cm']) / 1000000;
        $totalNet += (float)$pkg['net_weight_kg'];
        $totalGross += (float)$pkg['gross_weight_kg'];
        $totalVolume += $volume;

        $rows[] = [
            (string)$pkg['package_no'],
            (string)$pkg['description'],
            (string)$pkg['packaging'],
            (string)$pkg['length_cm'] . ' x ' . (string)$pkg['width_cm'] . ' x ' . (string)$pkg['height_cm'],
            number_format((float)$pkg['gross_weight_kg'], 2, '.', ' ') . ' kg',
            number_format((float)$pkg['net_weight_kg'], 2, '.', ' ') . ' kg',
            (string)$pkg['marking'],
        ];
    }

    $pdf->renderDataTable(
        ['Colis', 'Description', 'Emballage', 'Dimensions (cm)', 'Poids brut', 'Poids net', 'Marquage'],
        $rows,
        [18, 42, 20, 28, 22, 22, 30],
        ['C', 'L', 'C', 'C', 'R', 'R', 'L']
    );

    $pdf->renderSectionTitle('Resume / Summary');
    $pdf->renderTotalsBlock([
        ['label' => 'Nombre total de colis / Total packages', 'value' => (string)count($packages)],
        ['label' => 'Poids net total / Total net weight', 'value' => number_format($totalNet, 2, '.', ' ') . ' kg'],
        ['label' => 'Poids brut total / Total gross weight', 'value' => number_format($totalGross, 2, '.', ' ') . ' kg'],
        ['label' => 'Volume total / Total volume', 'value' => number_format($totalVolume, 3, '.', ' ') . ' m3', 'strong' => true],
    ]);

    $pdf->renderSectionTitle('Instructions');
    $pdf->renderParagraph('Manutention / Handling: ' . (string)($company['handling_instructions'] ?? ''));
    $pdf->renderParagraph('Stockage / Storage: ' . (string)($company['storage_instructions'] ?? ''));

    $filename = 'packing-' . preg_replace('/[^A-Za-z0-9_-]+/', '-', $orderRef) . '.pdf';
    $absolute = rtrim($absoluteDir, '\\/') . DIRECTORY_SEPARATOR . $filename;
    $pdf->Output($absolute, 'F');

    return [
        'ok' => true,
        'path' => documents_relative_path((int)$order['id'], 'packing_list', $filename),
        'filename' => $filename,
    ];
}
