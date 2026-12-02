<?php

declare(strict_types=1);

namespace App\Support;

class FarmPdf extends \TCPDF
{
    public const COLOR_PRIMARY = [45, 106, 79];
    public const COLOR_ACCENT = [245, 138, 69];
    public const COLOR_ROW_ALT = [232, 245, 233];
    public const COLOR_TEXT = [31, 41, 51];
    public const COLOR_MUTED = [100, 116, 139];

    protected string $documentTitle = 'DOCUMENT';
    protected string $generatedAt = '';

    public function setDocumentMeta(string $title, ?string $generatedAt = null): void
    {
        $this->documentTitle = strtoupper($title);
        $this->generatedAt = $generatedAt ?? gmdate('Y-m-d H:i:s') . ' UTC';
    }

    public function Header(): void
    {
        $this->SetY(8);
        $this->SetFillColor(...self::COLOR_PRIMARY);
        $this->Rect(10, 8, $this->getPageWidth() - 20, 14, 'F');
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('helvetica', 'B', 13);
        $this->SetXY(10, 10);
        $this->Cell(0, 10, $this->documentTitle, 0, 1, 'C', false);
        $this->SetTextColor(...self::COLOR_TEXT);
        $this->Ln(4);
    }

    public function Footer(): void
    {
        $this->SetY(-12);
        $this->SetFont('helvetica', '', 8);
        $this->SetTextColor(...self::COLOR_MUTED);
        $this->Cell(125, 5, 'Genere automatiquement le ' . $this->generatedAt, 0, 0, 'L');
        $this->Cell(0, 5, 'Page ' . $this->getAliasNumPage() . ' / ' . $this->getAliasNbPages(), 0, 0, 'R');
    }

    /** @param list<string> $left @param list<string> $right */
    public function renderTwoColumnBlocks(string $leftTitle, array $left, string $rightTitle, array $right): void
    {
        $x = $this->GetX();
        $y = $this->GetY();
        $width = ($this->getPageWidth() - 30) / 2;

        $this->SetFont('helvetica', 'B', 10);
        $this->SetTextColor(...self::COLOR_PRIMARY);
        $this->Cell($width, 6, $leftTitle, 0, 2, 'L');
        $this->SetFont('helvetica', '', 9);
        $this->SetTextColor(...self::COLOR_TEXT);
        foreach ($left as $line) {
            $this->SetX($x);
            $this->MultiCell($width, 4.5, $line, 0, 'L', false, 1);
        }

        $leftBottom = $this->GetY();
        $this->SetXY($x + $width + 10, $y);
        $this->SetFont('helvetica', 'B', 10);
        $this->SetTextColor(...self::COLOR_PRIMARY);
        $this->Cell($width, 6, $rightTitle, 0, 2, 'L');
        $this->SetFont('helvetica', '', 9);
        $this->SetTextColor(...self::COLOR_TEXT);
        foreach ($right as $line) {
            $this->SetX($x + $width + 10);
            $this->MultiCell($width, 4.5, $line, 0, 'L', false, 1);
        }

        $this->SetY(max($leftBottom, $this->GetY()) + 4);
    }

    public function renderSectionTitle(string $title): void
    {
        $this->Ln(2);
        $this->SetFillColor(...self::COLOR_PRIMARY);
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('helvetica', 'B', 10);
        $this->Cell(0, 7, '  ' . strtoupper($title), 0, 1, 'L', true);
        $this->SetTextColor(...self::COLOR_TEXT);
        $this->Ln(1);
    }

    /**
     * @param list<string> $headers
     * @param list<list<string>> $rows
     * @param list<float> $widths
     * @param list<string> $aligns
     */
    public function renderDataTable(array $headers, array $rows, array $widths, array $aligns): void
    {
        $this->setCellPaddings(1.5, 1, 1.5, 1);
        $headerNeeded = true;

        foreach ($rows as $index => $row) {
            $this->SetFont('helvetica', '', 8);
            $height = 7.0;
            foreach ($row as $i => $cell) {
                $height = max($height, $this->getStringHeight($widths[$i], (string) $cell, false, true, '', 1));
            }

            if ($this->GetY() + $height + ($headerNeeded ? 7 : 0) > $this->getPageHeight() - 19) {
                $this->AddPage();
                $headerNeeded = true;
            }
            if ($headerNeeded) {
                $this->SetFont('helvetica', 'B', 8);
                $this->SetFillColor(...self::COLOR_PRIMARY);
                $this->SetTextColor(255, 255, 255);
                foreach ($headers as $i => $header) {
                    $this->Cell($widths[$i], 7, $header, 1, 0, $aligns[$i], true);
                }
                $this->Ln(7);
                $headerNeeded = false;
            }

            $this->SetFont('helvetica', '', 8);
            $this->SetTextColor(...self::COLOR_TEXT);
            $this->SetFillColor(...self::COLOR_ROW_ALT);
            $x = $this->GetX();
            $y = $this->GetY();
            foreach ($row as $i => $cell) {
                $this->MultiCell($widths[$i], $height, (string) $cell, 1, $aligns[$i],
                    $index % 2 === 1, 0, $x, $y);
                $x += $widths[$i];
            }
            $this->SetY($y + $height);
        }

        $this->Ln(2);
    }

    /** @param list<array{label:string,value:string,strong?:bool}> $lines */
    public function renderTotalsBlock(array $lines): void
    {
        $this->SetFont('helvetica', '', 9);
        if ($this->GetY() + count($lines) * 6 > $this->getPageHeight() - 19) {
            $this->AddPage();
        }
        $widthLabel = 140;
        $widthValue = 50;

        foreach ($lines as $line) {
            $strong = !empty($line['strong']);
            if ($strong) {
                $this->SetFont('helvetica', 'B', 10);
                $this->SetTextColor(...self::COLOR_ACCENT);
            } else {
                $this->SetFont('helvetica', '', 9);
                $this->SetTextColor(...self::COLOR_TEXT);
            }

            $this->Cell($widthLabel, 6, $line['label'], 0, 0, 'R');
            $this->Cell($widthValue, 6, $line['value'], 0, 1, 'R');
        }

        $this->SetTextColor(...self::COLOR_TEXT);
        $this->Ln(2);
    }

    public function renderStatusBadge(string $label, array $rgb): void
    {
        $this->SetFillColor(...$rgb);
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('helvetica', 'B', 9);
        $this->Cell(42, 7, $label, 0, 1, 'C', true);
        $this->SetTextColor(...self::COLOR_TEXT);
        $this->Ln(1);
    }

    public function renderParagraph(string $text, int $fontSize = 9): void
    {
        $this->SetFont('helvetica', '', $fontSize);
        $this->MultiCell(0, 4.5, $text, 0, 'L', false, 1);
        $this->Ln(1);
    }
}
