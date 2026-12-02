<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderDocument;
use App\Support\FarmPdf;
use Illuminate\Support\Facades\Storage;

class DocumentService
{
    public function types(): array
    {
        return [
            'receipt' => __('admin.docs.type.receipt'),
            'invoice' => __('admin.docs.type.invoice'),
            'packing_list' => __('admin.docs.type.packing_list'),
        ];
    }

    public function forDownload(Order $order, string $type): OrderDocument
    {
        $document = $order->documents->firstWhere('document_type', $type);
        if ($document && str_starts_with($document->file_path, 'documents/v2/')
            && Storage::disk('local')->exists($document->file_path)) {
            return $document;
        }

        return $this->generate($order, $type);
    }

    public function generate(Order $order, string $type): OrderDocument
    {
        $order->loadMissing(['items', 'user']);
        $dir = 'documents/v2/order-'.$order->id;
        Storage::disk('local')->makeDirectory($dir);

        $filename = $type.'-'.$order->order_ref.'.pdf';
        $relative = $dir.'/'.$filename;
        $absoluteDir = Storage::disk('local')->path($dir);
        if (! is_dir($absoluteDir)) {
            mkdir($absoluteDir, 0775, true);
        }

        $this->renderPdf($order, $type, Storage::disk('local')->path($relative));

        return OrderDocument::query()->updateOrCreate(
            ['order_id' => $order->id, 'document_type' => $type],
            ['file_path' => $relative, 'generated_at' => now()]
        );
    }

    private function renderPdf(Order $order, string $type, string $absolutePath): void
    {
        $company = config('checkout.company');
        $pdf = new FarmPdf('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator('Timbuktu Farming');
        $pdf->SetAuthor($company['brand']);
        $titles = [
            'receipt' => 'Reçu / Receipt '.$order->order_ref,
            'invoice' => 'Facture / Invoice '.$order->order_ref,
            'packing_list' => 'Packing list '.$order->order_ref,
        ];
        $pdf->SetTitle($titles[$type] ?? $order->order_ref);
        $pdf->setDocumentMeta($titles[$type] ?? 'DOCUMENT');
        $pdf->SetMargins(10, 28, 10);
        $pdf->SetAutoPageBreak(true, 18);
        $pdf->AddPage();

        $pdf->SetFont('helvetica', 'B', 11);
        $pdf->Cell(0, 6, 'Commande / Order: '.$order->order_ref, 0, 1, 'L');
        $pdf->SetFont('helvetica', '', 9);
        $pdf->Cell(0, 5, 'Date: '.$order->created_at?->toDateTimeString(), 0, 1, 'L');
        $pdf->Cell(0, 5, 'Statut / Status: '.order_status_label($order->status), 0, 1, 'L');
        $pdf->Ln(2);

        $user = $order->user;
        $pdf->renderTwoColumnBlocks(
            'Vendeur / Seller',
            [
                (string) $company['legal_name'],
                (string) $company['address_line1'],
                (string) $company['address_line2'],
                'Email: '.(string) $company['email'],
            ],
            'Client / Buyer',
            [
                (string) ($user?->full_name ?? ''),
                (string) ($user?->company_name ?? ''),
                $order->shipping_line1,
                trim($order->shipping_postal_code.' '.$order->shipping_city),
                $order->shipping_country,
            ]
        );

        $rows = [];
        foreach ($order->items as $item) {
            $rows[] = [
                $item->sku,
                $item->name,
                (string) $item->qty,
                money((float) $item->unit_price, $order->currency),
                money((float) $item->line_total, $order->currency),
            ];
        }

        $pdf->renderSectionTitle('Articles / Line items');
        $pdf->renderDataTable(
            ['SKU', 'Produit', 'Qté', 'PU', 'Total'],
            $rows,
            [30, 75, 15, 35, 35],
            ['L', 'L', 'C', 'R', 'R']
        );

        $pdf->renderTotalsBlock([
            ['label' => 'Sous-total', 'value' => money((float) $order->subtotal, $order->currency)],
            ['label' => 'Livraison', 'value' => money((float) $order->shipping, $order->currency)],
            ['label' => 'Taxes', 'value' => money((float) $order->taxes, $order->currency)],
            ['label' => 'Total', 'value' => money((float) $order->total, $order->currency), 'strong' => true],
        ]);

        if ($type === 'packing_list') {
            $pdf->renderSectionTitle('Instructions');
            $pdf->renderParagraph('Manutention delicate. Conserver au sec, a l abri du soleil.');
        }

        $pdf->Output($absolutePath, 'F');
    }
}
