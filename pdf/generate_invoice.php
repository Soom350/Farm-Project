<?php
declare(strict_types=1);

require_once __DIR__ . '/PdfHelper.php';

/** @param array<string, mixed> $context */
function generate_order_invoice_pdf(array $context, string $absoluteDir): array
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
    $pdf->SetTitle('Facture ' . $orderRef);
    $pdf->setDocumentMeta('Facture commerciale export / Commercial export invoice');
    $pdf->SetMargins(10, 28, 10);
    $pdf->SetAutoPageBreak(true, 18);
    $pdf->AddPage();

    $pdf->SetFont('helvetica', 'B', 11);
    $pdf->Cell(0, 6, 'Facture N° / Invoice No.: ' . $orderRef, 0, 1, 'L');
    $pdf->SetFont('helvetica', '', 9);
    $pdf->Cell(0, 5, 'Date / Date: ' . (string)($order['created_at'] ?? ''), 0, 1, 'L');
    $pdf->Ln(2);

    $pdf->renderTwoColumnBlocks(
        'Vendeur / Seller',
        [
            (string)($company['legal_name'] ?? ''),
            (string)($company['address_line1'] ?? ''),
            (string)($company['address_line2'] ?? ''),
            'NIF / Tax ID: ' . (string)($company['tax_id'] ?? ''),
            'Email: ' . (string)($company['email'] ?? ''),
        ],
        'Acheteur / Buyer',
        array_merge(
            [(string)($customer['name'] ?? '')],
            !empty($customer['company']) ? [(string)$customer['company']] : [],
            (array)($customer['address_lines'] ?? []),
            ['Email: ' . (string)($customer['email'] ?? '')]
        )
    );

    $pdf->renderSectionTitle('Informations commerciales / Commercial information');
    $pdf->renderDataTable(
        ['Champ / Field', 'Valeur / Value'],
        [
            ['Incoterm', (string)($company['incoterm'] ?? 'FOB') . ' ' . (string)($company['incoterm_place'] ?? '')],
            ['Devise / Currency', $currency],
            ['Pays origine / Country of origin', (string)($company['origin_country'] ?? 'Mali')],
            ['Port expedition / Port of loading', (string)($company['shipping_port'] ?? '')],
            ['Port destination / Port of destination', (string)($company['destination_port'] ?? '')],
            ['Transport / Transport mode', (string)($company['transport_mode'] ?? '')],
        ],
        [70, 110],
        ['L', 'L']
    );

    $pdf->renderSectionTitle('Marchandises / Goods description');

    $totalNet = 0.0;
    $totalGross = 0.0;
    $rows = [];

    foreach ($items as $item) {
        $net = (float)($item['net_weight_kg'] ?? 0);
        $gross = (float)($item['gross_weight_kg'] ?? 0);
        $totalNet += $net;
        $totalGross += $gross;

        $rows[] = [
            (string)($item['name'] ?? ''),
            (string)($item['hs_code'] ?? ''),
            (string)($item['origin'] ?? 'Mali'),
            (string)($item['qty'] ?? 0),
            money((float)($item['unit_price'] ?? 0), $currency),
            money((float)($item['line_total'] ?? 0), $currency),
            number_format($net, 2, '.', ' ') . ' kg',
            number_format($gross, 2, '.', ' ') . ' kg',
        ];
    }

    $pdf->renderDataTable(
        ['Designation', 'HS', 'Origine', 'Qte', 'P.U.', 'Total', 'Poids net', 'Poids brut'],
        $rows,
        [42, 18, 18, 10, 20, 22, 18, 18],
        ['L', 'C', 'C', 'C', 'R', 'R', 'R', 'R']
    );

    $pdf->renderTotalsBlock([
        ['label' => 'Poids net total / Total net weight', 'value' => number_format($totalNet, 2, '.', ' ') . ' kg'],
        ['label' => 'Poids brut total / Total gross weight', 'value' => number_format($totalGross, 2, '.', ' ') . ' kg'],
        ['label' => 'Sous-total / Subtotal', 'value' => money((float)($order['subtotal'] ?? 0), $currency)],
        ['label' => 'Frais de port / Shipping', 'value' => money((float)($order['shipping'] ?? 0), $currency)],
        ['label' => 'Taxes / Taxes', 'value' => money((float)($order['taxes'] ?? 0), $currency)],
        ['label' => 'TOTAL FACTURE / INVOICE TOTAL', 'value' => money((float)($order['total'] ?? 0), $currency), 'strong' => true],
    ]);

    $pdf->renderSectionTitle('Declaration / Declaration');
    $pdf->renderParagraph(
        "FR: Nous certifions que les informations de cette facture sont exactes et que les marchandises "
        . "sont d origine " . (string)($company['origin_country'] ?? 'Mali') . ".\n"
        . "EN: We certify that the information on this invoice is true and correct and that the goods "
        . "are of " . (string)($company['origin_country_en'] ?? 'Malian') . " origin."
    );
    $pdf->Ln(8);
    $pdf->SetFont('helvetica', '', 9);
    $pdf->Cell(90, 6, 'Signature / Signature', 0, 0, 'L');
    $pdf->Cell(90, 6, 'Cachet / Company stamp', 0, 1, 'L');
    $pdf->Ln(12);
    $pdf->Cell(90, 0, '______________________________', 0, 0, 'L');
    $pdf->Cell(90, 0, '______________________________', 0, 1, 'L');

    $filename = 'invoice-' . preg_replace('/[^A-Za-z0-9_-]+/', '-', $orderRef) . '.pdf';
    $absolute = rtrim($absoluteDir, '\\/') . DIRECTORY_SEPARATOR . $filename;
    $pdf->Output($absolute, 'F');

    return [
        'ok' => true,
        'path' => documents_relative_path((int)$order['id'], 'invoice', $filename),
        'filename' => $filename,
    ];
}
