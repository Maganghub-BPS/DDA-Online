<?php

namespace App\Libraries;

/**
 * Generates OPD Surat Pengantar (.docx) on-the-fly from a Word template
 * using built-in ZipArchive + DOMDocument without leaving residual files.
 */
class SuratPengantarDocxService
{
    private const W_NS = 'http://schemas.openxmlformats.org/wordprocessingml/2006/main';
    private const XML_NS = 'http://www.w3.org/XML/1998/namespace';

    /**
     * Validate that an uploaded .docx template still contains all required dynamic markers
     * and the data table structure.
     *
     * @return array<int,string> List of missing requirements (empty if valid)
     */
    public static function validateTemplate(string $templatePath): array
    {
        if (!is_file($templatePath) || !is_readable($templatePath)) {
            return ['File template tidak dapat dibaca.'];
        }
        if (!class_exists(\ZipArchive::class)) {
            return ['Ekstensi ZipArchive tidak tersedia di server.'];
        }

        $zip = new \ZipArchive();
        if ($zip->open($templatePath) !== true) {
            return ['File bukan arsip DOCX yang valid.'];
        }

        $xmlContent = $zip->getFromName('word/document.xml');
        $zip->close();
        if ($xmlContent === false) {
            return ['Struktur word/document.xml tidak ditemukan pada file .docx.'];
        }

        $dom = new \DOMDocument('1.0', 'UTF-8');
        $prevUseErrors = libxml_use_internal_errors(true);
        $loaded = $dom->loadXML($xmlContent);
        libxml_clear_errors();
        libxml_use_internal_errors($prevUseErrors);

        if (!$loaded) {
            return ['XML pada dokumen .docx tidak valid.'];
        }

        $xpath = new \DOMXPath($dom);
        $xpath->registerNamespace('w', self::W_NS);

        $allText = '';
        $paragraphs = $xpath->query('//w:p');
        if ($paragraphs !== false) {
            foreach ($paragraphs as $p) {
                $tNodes = $xpath->query('.//w:t', $p);
                if ($tNodes === false) {
                    continue;
                }
                $line = '';
                foreach ($tNodes as $tn) {
                    $line .= $tn->nodeValue;
                }
                $allText .= $line . "\n";
            }
        }

        $missing = [];
        if (!preg_match('/(\[\s*Kop\s+Instan(?:si|is)\s+Dinamis\s*\]|KOP\s+DINAS\s*\[[^\]]*\]|\{\{KOP_DINAS\}\})/iu', $allText)) {
            $missing[] = '[Kop Instansi Dinamis]';
        }
        if (!preg_match('/(\[\s*Surat\s+Rujukan\s*\]|\[\s*Kepala\s+BPS[^\]]*diisi\s+admin\s*\]|\{\{RUJUKAN_SURAT_BPS\}\})/iu', $allText)) {
            $missing[] = '[Surat Rujukan]';
        }
        if (!preg_match('/(\[\s*Nama\s+Satuan\s+Kerja[^\]]*\]|\{\{NAMA_OPD\}\})/iu', $allText)) {
            $missing[] = '[Nama Satuan Kerja Dinamis]';
        }

        $dataTable = self::findDataTable($xpath);
        if ($dataTable === null) {
            $missing[] = 'Tabel daftar tabel (header No. / Data/Tabel)';
        } else {
            $rows = $xpath->query('./w:tr', $dataTable);
            if ($rows === false || $rows->length < 2) {
                $missing[] = 'Minimal 1 baris kosong di bawah header tabel daftar tabel';
            }
        }

        return $missing;
    }

    /**
     * Build binary .docx contents filled with OPD identity, BPS reference sentence,
     * and numbered filled tables.
     *
     * @param string $templatePath Absolute path to source .docx template
     * @param array{nama_opd:string,teks_surat_bps:string,tahun:int,tables:array<int,array{no_tabel:string,judul:string}>} $data
     * @return string Raw binary .docx bytes
     */
    public static function generate(string $templatePath, array $data): string
    {
        if (!is_file($templatePath) || !is_readable($templatePath)) {
            throw new \RuntimeException('File template surat tidak ditemukan.');
        }
        if (!class_exists(\ZipArchive::class)) {
            throw new \RuntimeException('Ekstensi PHP ZipArchive tidak tersedia di server.');
        }

        $tmpFile = tempnam(sys_get_temp_dir(), 'aksara_surat_');
        if ($tmpFile === false) {
            throw new \RuntimeException('Gagal membuat file sementara.');
        }

        try {
            if (!@copy($templatePath, $tmpFile)) {
                throw new \RuntimeException('Gagal menyalin template surat.');
            }

            $zip = new \ZipArchive();
            if ($zip->open($tmpFile) !== true) {
                throw new \RuntimeException('File template bukan arsip DOCX yang valid.');
            }

            $xmlContent = $zip->getFromName('word/document.xml');
            if ($xmlContent === false) {
                $zip->close();
                throw new \RuntimeException('Struktur word/document.xml tidak ditemukan pada template.');
            }

            $dom = new \DOMDocument('1.0', 'UTF-8');
            $dom->preserveWhiteSpace = true;
            $dom->formatOutput = false;
            $prevUseErrors = libxml_use_internal_errors(true);
            $loaded = $dom->loadXML($xmlContent);
            libxml_clear_errors();
            libxml_use_internal_errors($prevUseErrors);

            if (!$loaded) {
                $zip->close();
                throw new \RuntimeException('Gagal membaca XML template DOCX.');
            }

            $xpath = new \DOMXPath($dom);
            $xpath->registerNamespace('w', self::W_NS);

            $namaOpd = trim((string) ($data['nama_opd'] ?? ''));
            $namaOpdUpper = mb_strtoupper($namaOpd, 'UTF-8');
            $teksSuratBps = trim((string) ($data['teks_surat_bps'] ?? ''));
            if ($teksSuratBps === '') {
                $teksSuratBps = 'Kepala BPS Provinsi Jawa Tengah No. ................';
            }
            $tahun = (string) ($data['tahun'] ?? date('Y'));
            $tables = $data['tables'] ?? [];

            // 1. Replace text placeholders across all paragraphs (body + signature table)
            $paragraphs = $xpath->query('//w:p');
            if ($paragraphs !== false) {
                foreach ($paragraphs as $p) {
                    if ($p instanceof \DOMElement) {
                        self::replaceParagraphText($p, $xpath, $namaOpd, $namaOpdUpper, $teksSuratBps, $tahun);
                    }
                }
            }

            // 2. Populate the data table (first table whose header mentions "Data/Tabel" or "No Tabel")
            $targetTable = self::findDataTable($xpath);
            if ($targetTable !== null) {
                self::populateDataTable($dom, $xpath, $targetTable, $tables);
            }

            $updatedXml = $dom->saveXML();
            if ($updatedXml === false) {
                $zip->close();
                throw new \RuntimeException('Gagal menyusun ulang XML DOCX.');
            }

            $zip->addFromString('word/document.xml', $updatedXml);
            $zip->close();

            $binary = file_get_contents($tmpFile);
            if ($binary === false) {
                throw new \RuntimeException('Gagal membaca hasil DOCX.');
            }

            return $binary;
        } finally {
            if (is_file($tmpFile)) {
                @unlink($tmpFile);
            }
        }
    }

    private static function replaceParagraphText(
        \DOMElement $p,
        \DOMXPath $xpath,
        string $namaOpd,
        string $namaOpdUpper,
        string $teksSuratBps,
        string $tahun
    ): void {
        $textNodes = $xpath->query('.//w:t', $p);
        if ($textNodes === false || $textNodes->length === 0) {
            return;
        }

        $fullText = '';
        foreach ($textNodes as $tn) {
            $fullText .= $tn->nodeValue;
        }

        if ($fullText === '') {
            return;
        }

        $newText = $fullText;

        // Exact & regex replacements supporting clean markers, legacy markers, and curly placeholders
        $newText = preg_replace('/KOP\s+DINAS\s*\[[^\]]*\]/iu', $namaOpdUpper, $newText);
        $newText = preg_replace('/\[\s*Kop\s+Instan(?:si|is)\s+Dinamis\s*\]/iu', $namaOpdUpper, $newText);
        $newText = preg_replace('/\[\s*Surat\s+Rujukan\s*\]/iu', $teksSuratBps, $newText);
        $newText = preg_replace('/\[\s*Kepala\s+BPS[^\]]*diisi\s+admin\s*\]/iu', $teksSuratBps, $newText);
        $newText = preg_replace('/\[\s*Nama\s+Satuan\s+Kerja[^\]]*\]/iu', $namaOpd, $newText);

        $literalMap = [
            '{{NAMA_OPD}}'          => $namaOpd,
            '{{NAMA_OPD_UPPER}}'    => $namaOpdUpper,
            '{{KOP_DINAS}}'         => $namaOpdUpper,
            '{{RUJUKAN_SURAT_BPS}}' => $teksSuratBps,
            '{{NOMOR_SURAT_BPS}}'   => $teksSuratBps,
            '{{TAHUN}}'             => $tahun,
        ];
        $newText = strtr($newText, $literalMap);

        if ($newText === $fullText) {
            return;
        }

        // Hapus blok/warna penanda template (mis. shading navy #154679 + teks putih) agar hasil surat Walidata tetap bersih
        $rPrNodes = $xpath->query('.//w:rPr', $p);
        if ($rPrNodes !== false) {
            foreach ($rPrNodes as $rPr) {
                if (!$rPr instanceof \DOMElement) {
                    continue;
                }
                foreach (['shd', 'highlight'] as $stripTag) {
                    $nodes = $xpath->query('w:' . $stripTag, $rPr);
                    if ($nodes !== false) {
                        foreach ($nodes as $n) {
                            $rPr->removeChild($n);
                        }
                    }
                }
                $colorNodes = $xpath->query('w:color', $rPr);
                if ($colorNodes !== false) {
                    foreach ($colorNodes as $cn) {
                        if ($cn instanceof \DOMElement) {
                            $val = strtoupper((string) $cn->getAttributeNS(self::W_NS, 'val'));
                            if ($val === '' || $val === 'FFFFFF' || $val === '154679') {
                                $rPr->removeChild($cn);
                            }
                        }
                    }
                }
            }
        }

        $first = $textNodes->item(0);
        if ($first instanceof \DOMElement) {
            $first->setAttributeNS(self::XML_NS, 'xml:space', 'preserve');
            $first->nodeValue = $newText;
        }
        for ($i = 1; $i < $textNodes->length; $i++) {
            $node = $textNodes->item($i);
            if ($node !== null) {
                $node->nodeValue = '';
            }
        }
    }

    private static function findDataTable(\DOMXPath $xpath): ?\DOMElement
    {
        $tbls = $xpath->query('//w:body/w:tbl');
        if ($tbls === false) {
            return null;
        }

        foreach ($tbls as $tbl) {
            if (!$tbl instanceof \DOMElement) {
                continue;
            }
            $firstRow = $xpath->query('./w:tr[1]', $tbl);
            if ($firstRow === false || $firstRow->length === 0) {
                continue;
            }
            $headerText = strtolower(trim($firstRow->item(0)->textContent));
            if (str_contains($headerText, 'data/tabel') || str_contains($headerText, 'no tabel') || str_contains($headerText, 'tabel yang dikirim')) {
                return $tbl;
            }
        }

        return null;
    }

    /**
     * @param array<int,array{no_tabel:string,judul:string}> $tables
     */
    private static function populateDataTable(\DOMDocument $dom, \DOMXPath $xpath, \DOMElement $tbl, array $tables): void
    {
        $rows = $xpath->query('./w:tr', $tbl);
        if ($rows === false || $rows->length < 2) {
            return;
        }

        // Row 0 = Header, Row 1 = Template data row
        $templateRow = $rows->item(1);
        if (!$templateRow instanceof \DOMElement) {
            return;
        }
        $templateClone = $templateRow->cloneNode(true);

        // Remove all existing data rows (index >= 1)
        $toRemove = [];
        for ($i = 1; $i < $rows->length; $i++) {
            $toRemove[] = $rows->item($i);
        }
        foreach ($toRemove as $r) {
            if ($r !== null && $r->parentNode === $tbl) {
                $tbl->removeChild($r);
            }
        }

        $items = $tables;
        if (empty($items)) {
            $items = [[
                'no_tabel' => '-',
                'judul'    => 'Belum ada tabel bernomor yang berstatus Sudah Diisi.',
            ]];
        }

        foreach ($items as $idx => $item) {
            $newRow = $templateClone->cloneNode(true);
            if (!$newRow instanceof \DOMElement) {
                continue;
            }

            $cells = $xpath->query('./w:tc', $newRow);
            if ($cells !== false && $cells->length >= 3) {
                $noUrut = ($item['no_tabel'] === '-' && empty($tables)) ? '-' : (($idx + 1) . '.');
                self::setCellText($dom, $xpath, $cells->item(0), $noUrut);
                self::setCellText($dom, $xpath, $cells->item(1), (string) ($item['no_tabel'] ?? ''));
                self::setCellText($dom, $xpath, $cells->item(2), (string) ($item['judul'] ?? ''));
            } elseif ($cells !== false && $cells->length === 2) {
                $noUrut = ($item['no_tabel'] === '-' && empty($tables)) ? '-' : (($idx + 1) . '.');
                $combined = trim(((string) ($item['no_tabel'] ?? '')) . ' ' . ((string) ($item['judul'] ?? '')));
                self::setCellText($dom, $xpath, $cells->item(0), $noUrut);
                self::setCellText($dom, $xpath, $cells->item(1), $combined);
            }

            $tbl->appendChild($newRow);
        }
    }

    private static function setCellText(\DOMDocument $dom, \DOMXPath $xpath, ?\DOMNode $cell, string $text): void
    {
        if (!$cell instanceof \DOMElement) {
            return;
        }

        $textNodes = $xpath->query('.//w:t', $cell);
        if ($textNodes !== false && $textNodes->length > 0) {
            $first = $textNodes->item(0);
            if ($first instanceof \DOMElement) {
                $first->setAttributeNS(self::XML_NS, 'xml:space', 'preserve');
                $first->nodeValue = $text;
            }
            for ($i = 1; $i < $textNodes->length; $i++) {
                $node = $textNodes->item($i);
                if ($node !== null) {
                    $node->nodeValue = '';
                }
            }
            return;
        }

        // Fallback when template cell (e.g. "No Tabel" column) has an empty <w:p> without <w:r>/<w:t>
        $pList = $xpath->query('./w:p[1]', $cell);
        $p = ($pList !== false && $pList->length > 0) ? $pList->item(0) : null;
        if (!$p instanceof \DOMElement) {
            $p = $dom->createElementNS(self::W_NS, 'w:p');
            $cell->appendChild($p);
        }

        $r = $dom->createElementNS(self::W_NS, 'w:r');
        $t = $dom->createElementNS(self::W_NS, 'w:t');
        $t->setAttributeNS(self::XML_NS, 'xml:space', 'preserve');
        $t->nodeValue = $text;
        $r->appendChild($t);
        $p->appendChild($r);
    }

    /**
     * Render HTML A4 letter preview directly from the generated .docx XML
     * so the preview always matches any template text updates.
     *
     * @param array{nama_opd:string,teks_surat_bps:string,tahun:int,tables:array<int,array{no_tabel:string,judul:string}>} $data
     */
    public static function renderHtmlPreview(string $templatePath, array $data): string
    {
        $binary = self::generate($templatePath, $data);
        $tmpFile = tempnam(sys_get_temp_dir(), 'aksara_prev_');
        if ($tmpFile === false) {
            throw new \RuntimeException('Gagal membuat file pratinjau sementara.');
        }

        try {
            file_put_contents($tmpFile, $binary);
            $zip = new \ZipArchive();
            if ($zip->open($tmpFile) !== true) {
                throw new \RuntimeException('Gagal membuka hasil DOCX untuk pratinjau.');
            }
            $xmlContent = $zip->getFromName('word/document.xml');
            $zip->close();
            if ($xmlContent === false) {
                throw new \RuntimeException('word/document.xml tidak ditemukan.');
            }

            $dom = new \DOMDocument('1.0', 'UTF-8');
            $prev = libxml_use_internal_errors(true);
            $ok = $dom->loadXML($xmlContent);
            libxml_clear_errors();
            libxml_use_internal_errors($prev);
            if (!$ok) {
                throw new \RuntimeException('XML pratinjau tidak valid.');
            }

            $xp = new \DOMXPath($dom);
            $xp->registerNamespace('w', self::W_NS);

            $bodyList = $xp->query('//w:body');
            if ($bodyList === false || $bodyList->length === 0) {
                return '';
            }
            $body = $bodyList->item(0);

            $html = '<div class="bg-white border shadow-sm mx-auto p-4 p-md-5" style="max-width:720px;font-family:\'Times New Roman\',Georgia,serif;font-size:0.9rem;color:#000;line-height:1.45;">';
            foreach ($body->childNodes as $child) {
                if (!$child instanceof \DOMElement) {
                    continue;
                }
                if ($child->localName === 'p') {
                    $text = trim(self::extractNodeText($xp, $child));
                    if ($text === '') {
                        $html .= '<div style="height:8px;"></div>';
                        continue;
                    }
                    $align = self::getParagraphAlignCss($xp, $child);
                    $innerHtml = self::renderParagraphRunsHtml($xp, $child);
                    $html .= '<p style="' . $align . 'margin-bottom:4px;">' . $innerHtml . '</p>';
                } elseif ($child->localName === 'tbl') {
                    $isDataTbl = ($child === self::findDataTable($xp));
                    $rows = $xp->query('./w:tr', $child);
                    if ($rows === false || $rows->length === 0) {
                        continue;
                    }
                    if ($isDataTbl) {
                        $html .= '<table class="table table-bordered table-sm my-3" style="border-color:#000;font-size:0.85rem;">';
                        foreach ($rows as $rIdx => $row) {
                            $tag = ($rIdx === 0) ? 'th' : 'td';
                            $html .= ($rIdx === 0) ? '<thead><tr>' : '<tr>';
                            $cells = $xp->query('./w:tc', $row);
                            if ($cells !== false) {
                                foreach ($cells as $cIdx => $cell) {
                                    $cellText = htmlspecialchars(trim(self::extractNodeText($xp, $cell)), ENT_QUOTES, 'UTF-8');
                                    $cAlign = ($rIdx === 0 || $cIdx < 2) ? 'text-align:center;' : 'text-align:left;';
                                    $wStyle = ($cIdx === 0) ? 'width:46px;' : (($cIdx === 1) ? 'width:95px;' : '');
                                    $html .= '<' . $tag . ' style="border-color:#000;' . $cAlign . $wStyle . '">' . $cellText . '</' . $tag . '>';
                                }
                            }
                            $html .= ($rIdx === 0) ? '</tr></thead><tbody>' : '</tr>';
                        }
                        $html .= '</tbody></table>';
                    } else {
                        // Borderless signature / layout table
                        $html .= '<table class="table table-borderless table-sm mt-4 mb-0" style="font-size:0.86rem;width:100%;"><tbody>';
                        foreach ($rows as $row) {
                            $html .= '<tr>';
                            $cells = $xp->query('./w:tc', $row);
                            if ($cells !== false) {
                                foreach ($cells as $cell) {
                                    $html .= '<td style="vertical-align:top;padding:4px 8px;width:50%;">';
                                    $ps = $xp->query('./w:p', $cell);
                                    if ($ps !== false) {
                                        foreach ($ps as $cp) {
                                            if (!$cp instanceof \DOMElement) {
                                                continue;
                                            }
                                            $pText = trim(self::extractNodeText($xp, $cp));
                                            if ($pText === '') {
                                                $html .= '<div style="height:18px;"></div>';
                                            } else {
                                                $cAlign = self::getParagraphAlignCss($xp, $cp);
                                                $cInner = self::renderParagraphRunsHtml($xp, $cp);
                                                $html .= '<div style="' . $cAlign . '">' . $cInner . '</div>';
                                            }
                                        }
                                    }
                                    $html .= '</td>';
                                }
                            }
                            $html .= '</tr>';
                        }
                        $html .= '</tbody></table>';
                    }
                }
            }
            $html .= '</div>';

            return $html;
        } finally {
            if (is_file($tmpFile)) {
                @unlink($tmpFile);
            }
        }
    }

    private static function getParagraphAlignCss(\DOMXPath $xp, \DOMElement $p): string
    {
        $jcList = $xp->query('./w:pPr/w:jc/@w:val', $p);
        $jc = ($jcList !== false && $jcList->length > 0) ? strtolower((string) $jcList->item(0)->nodeValue) : 'left';
        return match ($jc) {
            'center'             => 'text-align:center;',
            'right'              => 'text-align:right;',
            'both', 'distribute' => 'text-align:justify;',
            default              => 'text-align:left;',
        };
    }

    private static function renderParagraphRunsHtml(\DOMXPath $xp, \DOMElement $p): string
    {
        $runs = $xp->query('.//w:r', $p);
        if ($runs === false || $runs->length === 0) {
            return htmlspecialchars(self::extractNodeText($xp, $p), ENT_QUOTES, 'UTF-8');
        }

        $out = '';
        foreach ($runs as $run) {
            if (!$run instanceof \DOMElement) {
                continue;
            }
            $runHtml = '';
            foreach ($run->childNodes as $rc) {
                if (!$rc instanceof \DOMElement) {
                    continue;
                }
                if ($rc->localName === 't' || $rc->localName === 'delText') {
                    $runHtml .= htmlspecialchars((string) $rc->nodeValue, ENT_QUOTES, 'UTF-8');
                } elseif ($rc->localName === 'tab') {
                    $runHtml .= '&emsp;';
                } elseif ($rc->localName === 'br') {
                    $runHtml .= '<br>';
                }
            }
            if ($runHtml === '') {
                continue;
            }

            $styles = [];
            $bNodes = $xp->query('./w:rPr/w:b', $run);
            if ($bNodes !== false && $bNodes->length > 0) {
                $bEl = $bNodes->item(0);
                $bVal = ($bEl instanceof \DOMElement) ? strtolower((string) $bEl->getAttributeNS(self::W_NS, 'val')) : '';
                if ($bVal !== '0' && $bVal !== 'false') {
                    $styles[] = 'font-weight:700';
                }
            }
            $iNodes = $xp->query('./w:rPr/w:i', $run);
            if ($iNodes !== false && $iNodes->length > 0) {
                $iEl = $iNodes->item(0);
                $iVal = ($iEl instanceof \DOMElement) ? strtolower((string) $iEl->getAttributeNS(self::W_NS, 'val')) : '';
                if ($iVal !== '0' && $iVal !== 'false') {
                    $styles[] = 'font-style:italic';
                }
            }
            $uNodes = $xp->query('./w:rPr/w:u', $run);
            if ($uNodes !== false && $uNodes->length > 0) {
                $uEl = $uNodes->item(0);
                $uVal = ($uEl instanceof \DOMElement) ? strtolower((string) $uEl->getAttributeNS(self::W_NS, 'val')) : '';
                if ($uVal !== 'none' && $uVal !== '0' && $uVal !== 'false') {
                    $styles[] = 'text-decoration:underline';
                }
            }

            if (!empty($styles)) {
                $out .= '<span style="' . implode(';', $styles) . ';">' . $runHtml . '</span>';
            } else {
                $out .= $runHtml;
            }
        }

        return $out;
    }

    private static function extractNodeText(\DOMXPath $xp, \DOMNode $node): string
    {
        $tNodes = $xp->query('.//w:t', $node);
        if ($tNodes === false) {
            return '';
        }
        $out = '';
        foreach ($tNodes as $tn) {
            $out .= $tn->nodeValue;
        }
        return $out;
    }
}
