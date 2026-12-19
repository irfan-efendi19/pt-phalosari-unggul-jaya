<?php

namespace App\Services;

class SimplePdfBuilder
{
    /**
     * Build a clean multi-page A4 PDF document from structured lines.
     *
     * @param  array<int, array{title: string, subtitle?: string, lines: array<int, string>}>  $pages
     */
    public function build(array $pages): string
    {
        $objects = [];
        $pageObjectIds = [];

        // Object 1: Catalog
        // Object 2: Pages
        // Object 3: Font Helvetica
        // Object 4: Font Helvetica-Bold
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';

        $nextId = 5;

        foreach ($pages as $page) {
            $contentStream = $this->renderPageStream(
                $page['title'],
                $page['subtitle'] ?? '',
                $page['lines'],
            );

            $contentId = $nextId++;
            $pageId = $nextId++;

            $objects[$contentId] = '<< /Length '.strlen($contentStream)." >>\nstream\n{$contentStream}\nendstream";
            $objects[$pageId] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents {$contentId} 0 R >>";
            $pageObjectIds[] = $pageId;
        }

        $kids = implode(' ', array_map(fn (int $id): string => "{$id} 0 R", $pageObjectIds));
        $objects[2] = '<< /Type /Pages /Kids ['.$kids.'] /Count '.count($pageObjectIds).' >>';
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';

        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $maxId = max(array_keys($objects));
        $pdf .= "xref\n0 ".($maxId + 1)."\n";
        $pdf .= "0000000000 65535 f \n";

        for ($i = 1; $i <= $maxId; $i++) {
            $offset = $offsets[$i] ?? 0;
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        $pdf .= "trailer\n<< /Size ".($maxId + 1)." /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$xrefOffset}\n%%EOF\n";

        return $pdf;
    }

    /**
     * @param  array<int, string>  $lines
     */
    private function renderPageStream(string $title, string $subtitle, array $lines): string
    {
        $commands = [];

        // Top PUJ brand blue header bar (#1B72AC) + orange accent stripe (#E37716)
        $commands[] = '0.106 0.447 0.675 rg';
        $commands[] = '0 770 595 72 re f';
        $commands[] = '0.890 0.467 0.086 rg';
        $commands[] = '0 766 595 4 re f';

        // Header title in white
        $commands[] = '1 1 1 rg';
        $commands[] = 'BT /F2 15 Tf 42 810 Td ('.$this->escapePdfText($title).') Tj ET';
        if ($subtitle !== '') {
            $commands[] = 'BT /F1 9.5 Tf 42 790 Td ('.$this->escapePdfText($subtitle).') Tj ET';
        }

        // Body text
        $commands[] = '0.08 0.10 0.10 rg';
        $y = 740;

        foreach ($lines as $line) {
            if ($y < 52) {
                break;
            }

            if ($line === '---') {
                $commands[] = '0.85 0.84 0.80 RG 0.8 w 42 '.($y + 4).' m 553 '.($y + 4).' l S';
                $y -= 14;

                continue;
            }

            $isHeading = str_starts_with($line, '## ');
            $text = $isHeading ? substr($line, 3) : $line;

            if ($isHeading) {
                $commands[] = '0.106 0.447 0.675 rg';
                $commands[] = 'BT /F2 11.5 Tf 42 '.$y.' Td ('.$this->escapePdfText($text).') Tj ET';
                $commands[] = '0.055 0.110 0.157 rg';
                $y -= 18;
            } else {
                foreach ($this->wrapLine($text, 88) as $wrapped) {
                    if ($y < 52) {
                        break;
                    }
                    $commands[] = 'BT /F1 9.5 Tf 42 '.$y.' Td ('.$this->escapePdfText($wrapped).') Tj ET';
                    $y -= 14;
                }
            }
        }

        // Footer
        $commands[] = '0.45 0.45 0.42 rg';
        $commands[] = 'BT /F1 8 Tf 42 28 Td ('.$this->escapePdfText('PT. Phalosari Unggul Jaya - Dokumen Resmi B2B | Halal Indonesia, NKV, ISO 9001:2015').') Tj ET';

        return implode("\n", $commands);
    }

    /**
     * @return array<int, string>
     */
    private function wrapLine(string $text, int $width): array
    {
        $text = trim($text);
        if ($text === '') {
            return [''];
        }

        return explode("\n", wordwrap($text, $width, "\n", true));
    }

    private function escapePdfText(string $text): string
    {
        $ascii = iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text);
        $clean = $ascii !== false ? $ascii : $text;

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $clean);
    }
}
