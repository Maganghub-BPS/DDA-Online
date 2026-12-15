<?php

namespace App\Libraries;

use App\Models\M_tabeldinamis;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * Generator file Excel (.xlsx) multi-sheet untuk gabungan Tabel Dinamis dan API Satu Data
 * dengan format publikasi bersih yang seragam dengan tampilan Input DDA.
 */
class MultiExcelExporter
{
    private $db;
    private M_tabeldinamis $mDinamis;

    public function __construct()
    {
        $this->db       = \Config\Database::connect();
        $this->mDinamis = new M_tabeldinamis();
    }

    /**
     * Hasilkan file .xlsx di path sementara dan kembalikan path + ringkasan sheet.
     */
    public function generate(array $tableIds, int $dariTahun, int $sampaiTahun, string $customFileName = ''): array
    {
        $tableIds = array_values(array_unique(array_filter(array_map('intval', $tableIds), static fn ($id) => $id > 0)));
        if (empty($tableIds)) {
            return ['status' => false, 'message' => 'Pilih minimal 1 tabel untuk diekspor.'];
        }
        if (count($tableIds) > 50) {
            return ['status' => false, 'message' => 'Maksimal 50 tabel dalam satu kali ekspor.'];
        }
        if ($dariTahun > $sampaiTahun) {
            [$dariTahun, $sampaiTahun] = [$sampaiTahun, $dariTahun];
        }

        $placeholders = implode(',', array_fill(0, count($tableIds), '?'));
        $tables = $this->db->query("
            SELECT ml.id, ml.no_tabel, ml.judul_ind, ml.judul_en, ml.id_unitkerja,
                   CASE
                       WHEN ml.jenis_sumber = 'api_kominfo' THEN 0
                       WHEN ml.jenis_sumber = 'dinamis' THEN 1
                       WHEN mi.id IS NOT NULL THEN 1
                       ELSE 0
                   END AS is_dynamic,
                   COALESCE(NULLIF(TRIM(ka.id_api), ''), ka.link_api, '') AS id_api,
                   ka.config_tabel,
                   COALESCE(u.unitkerja_ind, ml.id_unitkerja) AS unitkerja_ind
            FROM m_list_tabel ml
            LEFT JOIN m_unitkerja u ON u.id_unitkerja = ml.id_unitkerja
            LEFT JOIN m_indikator_tabel mi ON mi.id_tabel = ml.id
            LEFT JOIN m_konfigurasi_api ka ON ka.id_tabel = ml.id
            WHERE ml.is_active = 1 AND ml.id IN ({$placeholders})
        ", $tableIds)->getResultArray();

        if (empty($tables)) {
            return ['status' => false, 'message' => 'Tabel terpilih tidak ditemukan atau tidak aktif.'];
        }

        usort($tables, static function ($a, $b) {
            $na = trim((string) ($a['no_tabel'] ?? ''));
            $nb = trim((string) ($b['no_tabel'] ?? ''));
            if ($na === '' && $nb !== '') {
                return -1;
            }
            if ($na !== '' && $nb === '') {
                return 1;
            }
            return strnatcasecmp($na, $nb);
        });

        $spreadsheet = new Spreadsheet();
        $spreadsheet->getDefaultStyle()->getFont()->setName('Arial')->setSize(9.5);
        $spreadsheet->removeSheetByIndex(0);

        // Pre-fetch dataset API Portal Data secara paralel (maks. 5 koneksi bersamaan) sebelum membangun sheet
        $this->prefetchPortalDatasets($tables);

        $usedSheetNames = [];
        $exportedCount  = 0;

        foreach ($tables as $tbl) {
            $sheetName = $this->makeUniqueSheetName(
                (string) ($tbl['no_tabel'] ?? ''),
                (string) ($tbl['judul_ind'] ?? 'Tabel'),
                $usedSheetNames
            );
            $sheet = $spreadsheet->createSheet();
            $sheet->setTitle($sheetName);
            $sheet->setShowGridlines(true);

            $isDynamic = ((int) ($tbl['is_dynamic'] ?? 0) === 1);
            if ($isDynamic) {
                $this->writeDynamicSheet($sheet, $tbl, $dariTahun, $sampaiTahun);
            } else {
                $this->writePortalApiSheet($sheet, $tbl, $dariTahun, $sampaiTahun);
            }
            $exportedCount++;
        }

        $spreadsheet->setActiveSheetIndex(0);

        $tmpDir = WRITEPATH . 'uploads/export_multi/';
        if (!is_dir($tmpDir)) {
            @mkdir($tmpDir, 0755, true);
        }

        $cleanCustom = preg_replace('/\.xlsx$/i', '', trim($customFileName));
        $cleanCustom = preg_replace('/[\\\\\/\:\*\?"<>\|]+/', '_', (string) $cleanCustom);
        $cleanCustom = trim(preg_replace('/\s+/', '_', (string) $cleanCustom), '._- ');
        if ($cleanCustom !== '') {
            $cleanCustom  = mb_substr($cleanCustom, 0, 100);
            $downloadName = $cleanCustom . '.xlsx';
        } else {
            $downloadName = 'Export_DDA_' . $dariTahun . '_' . $sampaiTahun . '_' . date('Ymd_His') . '.xlsx';
        }

        $tmpFileName = uniqid('exp_', true) . '.xlsx';
        $filePath    = $tmpDir . $tmpFileName;

        $writer = new Xlsx($spreadsheet);
        $writer->save($filePath);
        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet);

        return [
            'status'    => true,
            'file_path' => $filePath,
            'file_name' => $downloadName,
            'sheets'    => $exportedCount,
        ];
    }

    private function writeDynamicSheet($sheet, array $tbl, int $dariTahun, int $sampaiTahun): void
    {
        $idTabel = (int) $tbl['id'];
        $ctx     = $this->mDinamis->resolveTableContext($idTabel, $sampaiTahun + 1, true);
        $indikator = $ctx['indikator'] ?? null;
        $tabelObj  = $ctx['tabel'] ?? (object) $tbl;

        if (!$indikator) {
            $startRow = $this->writeTitleBlock($sheet, $tbl, 3);
            $sheet->setCellValue('A' . $startRow, 'Konfigurasi dimensi tabel dinamis belum tersedia.');
            $this->writeFooterBlock($sheet, $startRow + 2, 3, $tbl);
            return;
        }

        $configTampilan = [
            'total_horizontal'        => false,
            'jenis_total_horizontal'  => 'sum',
            'only_total_horizontal'   => false,
            'group_total_horizontal'  => false,
            'total_vertikal'          => true,
            'jenis_total_vertikal'    => 'default',
            'label_total_kustom'      => '',
            'group_by_region'         => true,
            'prioritas_karakteristik' => false,
            'portrait_mode'           => false,
            'portrait_split_col'      => false,
        ];

        $hasSavedCfgJson = false;
        if (!empty($indikator->config_tampilan)) {
            $decodedCfg = json_decode((string) $indikator->config_tampilan, true);
            if (is_array($decodedCfg)) {
                $configTampilan  = array_merge($configTampilan, $decodedCfg);
                $hasSavedCfgJson = true;
            }
        }
        if (!$hasSavedCfgJson) {
            if (!empty($indikator->posisi_hirarki)) {
                if ($indikator->posisi_hirarki === 'periode_baris') {
                    $configTampilan['portrait_mode'] = true;
                    $configTampilan['portrait_split_col'] = false;
                } elseif ($indikator->posisi_hirarki === 'periode_baris_pisah') {
                    $configTampilan['portrait_mode'] = true;
                    $configTampilan['portrait_split_col'] = true;
                } elseif ($indikator->posisi_hirarki === 'kolom_atas') {
                    $configTampilan['prioritas_karakteristik'] = true;
                }
            }
            if (isset($indikator->konfigurasi_total)) {
                if ($indikator->konfigurasi_total === 'none') {
                    $configTampilan['total_vertikal'] = false;
                } else {
                    $configTampilan['total_vertikal'] = true;
                    $configTampilan['jenis_total_vertikal'] = $indikator->konfigurasi_total;
                }
            }
            if (($indikator->tipe_periode ?? '') === 'tahunan_jumlah') {
                $configTampilan['total_horizontal'] = true;
            }
        }
        if (!empty($indikator->label_total_kustom) && empty($configTampilan['label_total_kustom'])) {
            $configTampilan['label_total_kustom'] = $indikator->label_total_kustom;
        }

        $itemsKolom      = !empty($indikator->id_karakteristik_kelompok) ? $this->mDinamis->getKarakteristikItems((int) $indikator->id_karakteristik_kelompok) : [];
        $structureKolom  = !empty($itemsKolom) ? $this->mDinamis->buildColumnStructure($itemsKolom) : null;
        $kelompokBaris   = !empty($indikator->id_baris_kelompok) ? $this->mDinamis->getBarisKelompok((int) $indikator->id_baris_kelompok) : null;
        $itemsBaris      = !empty($indikator->id_baris_kelompok) ? $this->mDinamis->getBarisItems((int) $indikator->id_baris_kelompok) : [];
        $kelompokPeriode = !empty($indikator->id_periode_kelompok) ? $this->mDinamis->getPeriodeKelompok((int) $indikator->id_periode_kelompok) : null;
        $itemsPeriode    = !empty($indikator->id_periode_kelompok) ? $this->mDinamis->getPeriodeItems((int) $indikator->id_periode_kelompok) : [];

        $kontributors       = $this->mDinamis->getKontributorTabel($idTabel);
        $isMultiKontributor = count($kontributors) > 1;
        $sumberAktif        = $isMultiKontributor ? 'SUM' : '';

        $availableYears = $this->mDinamis->getAvailableYears((int) $indikator->id, null);
        $selectedYears  = range($dariTahun, $sampaiTahun);

        $cleanYears   = array_values(array_filter(array_map('intval', $selectedYears)));
        $nilaiBuilder = $this->db->table('t_nilai_dinamis')
            ->where('id_indikator', (int) $indikator->id);
        if (!empty($cleanYears)) {
            $nilaiBuilder->whereIn('tahun_data', $cleanYears);
        }
        $nilaiRows = $nilaiBuilder->get()->getResult();

        $nilaiMap = [];
        foreach ($nilaiRows as $nr) {
            $th  = (int) $nr->tahun_data;
            $bId = (int) $nr->id_baris_item;
            $kId = (int) $nr->id_karakteristik_item;
            $pId = (int) ($nr->id_periode_item ?? 0);

            if (!isset($nilaiMap[$th][$bId][$kId][$pId])) {
                $nilaiMap[$th][$bId][$kId][$pId] = [
                    'nilai'          => $nr->nilai !== null ? (float) $nr->nilai : null,
                    'simbol'         => $nr->simbol ?: null,
                    'jumlah_desimal' => $nr->jumlah_desimal !== null ? (int) $nr->jumlah_desimal : null,
                ];
            } else {
                $existingCell = &$nilaiMap[$th][$bId][$kId][$pId];
                if ($nr->nilai !== null) {
                    $existingCell['nilai']  = ($existingCell['nilai'] !== null ? (float) $existingCell['nilai'] : 0.0) + (float) $nr->nilai;
                    $existingCell['simbol'] = null;
                } elseif ($existingCell['nilai'] === null && !empty($nr->simbol) && empty($existingCell['simbol'])) {
                    $existingCell['simbol'] = $nr->simbol;
                }
            }
        }

        $viewData = [
            'tabel'           => $tabelObj,
            'indikator'       => $indikator,
            'structureKolom'  => $structureKolom,
            'itemsKolom'      => $itemsKolom,
            'kelompokBaris'   => $kelompokBaris,
            'itemsBaris'      => $itemsBaris,
            'kelompokPeriode' => $kelompokPeriode,
            'itemsPeriode'    => $itemsPeriode,
            'nilaiMap'        => $nilaiMap,
            'available_years' => $availableYears,
            'selected_years'  => $selectedYears,
            'config_tampilan' => $configTampilan,
            'is_admin'        => false,
            'isPreview'       => false,
            'isImportPreview' => false,
            'sumber_aktif'    => $sumberAktif,
            'kontributors'    => $kontributors,
        ];

        $html = view('admin/parts/table_matrix_dinamis', $viewData);
        $this->writeRenderedHtmlTableToSheet($sheet, $html, $tbl);
    }

    /**
     * Parsing HTML <table> hasil render table_matrix_dinamis.php ke PhpSpreadsheet
     * dengan tetap mempertahankan colspan, rowspan, indentasi baris, bold total, dan gaya publikasi BPS.
     */
    private function writeRenderedHtmlTableToSheet($sheet, string $html, array $tbl): void
    {
        $dom = new \DOMDocument('1.0', 'UTF-8');
        $prevErr = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);
        libxml_clear_errors();
        libxml_use_internal_errors($prevErr);

        $tables = $dom->getElementsByTagName('table');
        if ($tables->length === 0) {
            $startRow = $this->writeTitleBlock($sheet, $tbl, 3);
            $sheet->setCellValue('A' . $startRow, 'Data tabel tidak tersedia.');
            $this->writeFooterBlock($sheet, $startRow + 2, 3, $tbl);
            return;
        }

        $tableNode = $tables->item(0);
        $trNodes   = $tableNode->getElementsByTagName('tr');
        if ($trNodes->length === 0) {
            $startRow = $this->writeTitleBlock($sheet, $tbl, 3);
            $sheet->setCellValue('A' . $startRow, 'Data tabel kosong.');
            $this->writeFooterBlock($sheet, $startRow + 2, 3, $tbl);
            return;
        }

        // Hitung total kolom aktual dari seluruh baris
        $totalCols = 1;
        $parsedRows = [];
        $occupied   = [];
        $rIdx       = 0;

        foreach ($trNodes as $tr) {
            $parentTag = $tr->parentNode ? strtolower($tr->parentNode->nodeName) : '';
            $isHead    = ($parentTag === 'thead');
            $trClass   = strtolower((string) $tr->getAttribute('class'));

            $cells = [];
            $cIdx  = 1;
            foreach ($tr->childNodes as $child) {
                if (!($child instanceof \DOMElement)) {
                    continue;
                }
                $tag = strtolower($child->nodeName);
                if ($tag !== 'th' && $tag !== 'td') {
                    continue;
                }

                while (!empty($occupied[$rIdx][$cIdx])) {
                    $cIdx++;
                }

                $colspan = max(1, (int) ($child->getAttribute('colspan') ?: 1));
                $rowspan = max(1, (int) ($child->getAttribute('rowspan') ?: 1));

                for ($rr = $rIdx; $rr < $rIdx + $rowspan; $rr++) {
                    for ($cc = $cIdx; $cc < $cIdx + $colspan; $cc++) {
                        $occupied[$rr][$cc] = true;
                    }
                }

                $text      = $this->extractCleanCellText($child);
                $cellClass = strtolower((string) $child->getAttribute('class'));
                $cellStyle = strtolower((string) $child->getAttribute('style'));

                $indent = 0;
                if (preg_match('/padding-left\s*:\s*(\d+)/i', $cellStyle, $pm)) {
                    $px = (int) $pm[1];
                    if ($px >= 40) {
                        $indent = 2;
                    } elseif ($px >= 18) {
                        $indent = 1;
                    }
                }

                $isBold = $isHead
                    || str_contains($trClass, 'total')
                    || str_contains($trClass, 'subtotal')
                    || str_contains($trClass, 'kategori')
                    || str_contains($trClass, 'fw-bold')
                    || str_contains($cellClass, 'fw-bold')
                    || str_contains($cellStyle, 'font-weight: 700')
                    || str_contains($cellStyle, 'font-weight:700')
                    || str_contains($cellStyle, 'font-weight: bold')
                    || str_contains($cellStyle, 'font-weight:bold');

                $cells[] = [
                    'col'     => $cIdx,
                    'colspan' => $colspan,
                    'rowspan' => $rowspan,
                    'text'    => $text,
                    'isBold'  => $isBold,
                    'indent'  => $indent,
                ];

                if (($cIdx + $colspan - 1) > $totalCols) {
                    $totalCols = $cIdx + $colspan - 1;
                }
                $cIdx += $colspan;
            }

            if (!empty($cells)) {
                $parsedRows[] = [
                    'isHead'  => $isHead,
                    'trClass' => $trClass,
                    'cells'   => $cells,
                ];
                $rIdx++;
            }
        }

        $startRow   = $this->writeTitleBlock($sheet, $tbl, $totalCols);
        $currentRow = $startRow;
        $lastHeadRow = $startRow - 1;

        foreach ($parsedRows as $rowInfo) {
            $isHead  = $rowInfo['isHead'];
            $trClass = $rowInfo['trClass'];

            // Deteksi baris nomor kolom (1), (2), ...
            $isColNumRow = $isHead && !empty($rowInfo['cells']) && preg_match('/^\(\d+\)$/', trim($rowInfo['cells'][0]['text']));
            $firstText   = !empty($rowInfo['cells']) ? trim($rowInfo['cells'][0]['text']) : '';
            $isTotalRow  = !$isHead && (
                str_contains($trClass, 'total')
                || (bool) preg_match('/^(jumlah|total|jawa tengah)\b/i', $firstText)
            );
            $isCatRow = !$isHead && (
                str_contains($trClass, 'kategori')
                || (count($rowInfo['cells']) === 1 && $rowInfo['cells'][0]['colspan'] >= $totalCols)
            );

            foreach ($rowInfo['cells'] as $cell) {
                $colStart = Coordinate::stringFromColumnIndex($cell['col']);
                $colEnd   = Coordinate::stringFromColumnIndex($cell['col'] + $cell['colspan'] - 1);
                $rowEnd   = $currentRow + $cell['rowspan'] - 1;
                $coord    = $colStart . $currentRow;

                if ($isHead || $isCatRow) {
                    $sheet->setCellValue($coord, $cell['text']);
                } else {
                    $this->writeFormattedCell($sheet, $coord, $cell['text'], $cell['col'] === 1);
                }

                if ($cell['colspan'] > 1 || $cell['rowspan'] > 1) {
                    $sheet->mergeCells($colStart . $currentRow . ':' . $colEnd . $rowEnd);
                }

                $cellRange = $colStart . $currentRow . ':' . $colEnd . $rowEnd;
                if ($isHead) {
                    $sheet->getStyle($cellRange)->applyFromArray([
                        'font' => [
                            'name' => 'Arial',
                            'size' => $isColNumRow ? 8.5 : 9.5,
                            'bold' => !$isColNumRow,
                            'color' => ['rgb' => $isColNumRow ? '4B5563' : '111827'],
                        ],
                        'alignment' => [
                            'horizontal' => Alignment::HORIZONTAL_CENTER,
                            'vertical'   => Alignment::VERTICAL_CENTER,
                            'wrapText'   => true,
                        ],
                    ]);
                } else {
                    $isFirstCol = ($cell['col'] === 1);
                    $styleArr = [
                        'font' => [
                            'name'  => 'Arial',
                            'size'  => 9.5,
                            'bold'  => $cell['isBold'] || $isTotalRow || $isCatRow,
                            'color' => ['rgb' => '111827'],
                        ],
                        'alignment' => [
                            'horizontal' => $isFirstCol ? Alignment::HORIZONTAL_LEFT : Alignment::HORIZONTAL_RIGHT,
                            'vertical'   => Alignment::VERTICAL_CENTER,
                            'wrapText'   => $isFirstCol,
                            'indent'     => $isFirstCol ? $cell['indent'] : 0,
                        ],
                    ];
                    if (!$isFirstCol && ($cell['text'] === '-' || $cell['text'] === '…' || $cell['text'] === '...')) {
                        $styleArr['alignment']['horizontal'] = Alignment::HORIZONTAL_CENTER;
                    }
                    $sheet->getStyle($cellRange)->applyFromArray($styleArr);
                }
            }

            $fullRowRange = 'A' . $currentRow . ':' . Coordinate::stringFromColumnIndex($totalCols) . $currentRow;
            if ($isHead) {
                $lastHeadRow = $currentRow;
                $sheet->getRowDimension($currentRow)->setRowHeight($isColNumRow ? 18 : 26);
                $sheet->getStyle($fullRowRange)->getBorders()->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('D1D5DB');
            } else {
                $sheet->getRowDimension($currentRow)->setRowHeight(20);
                if ($isTotalRow) {
                    $sheet->getStyle($fullRowRange)->applyFromArray([
                        'borders' => [
                            'top'    => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '111827']],
                            'bottom' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => '111827']],
                        ],
                    ]);
                } else {
                    $sheet->getStyle($fullRowRange)->getBorders()->getBottom()
                        ->setBorderStyle(Border::BORDER_HAIR)->getColor()->setRGB('E5E7EB');
                }
            }

            $currentRow++;
        }

        // Garis tegas atas dan bawah blok header (gaya publikasi cetak BPS)
        if ($lastHeadRow >= $startRow) {
            $endCol = Coordinate::stringFromColumnIndex($totalCols);
            $sheet->getStyle('A' . $startRow . ':' . $endCol . $startRow)
                ->getBorders()->getTop()->setBorderStyle(Border::BORDER_MEDIUM)->getColor()->setRGB('111827');
            $sheet->getStyle('A' . $lastHeadRow . ':' . $endCol . $lastHeadRow)
                ->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('111827');
        }

        // Garis penutup bawah tabel
        $lastDataRow = $currentRow - 1;
        if ($lastDataRow > $lastHeadRow) {
            $endCol = Coordinate::stringFromColumnIndex($totalCols);
            $sheet->getStyle('A' . $lastDataRow . ':' . $endCol . $lastDataRow)
                ->getBorders()->getBottom()->setBorderStyle(Border::BORDER_MEDIUM)->getColor()->setRGB('111827');
        }

        $this->writeFooterBlock($sheet, $currentRow + 1, $totalCols, $tbl);
        $this->autoFitColumns($sheet, $totalCols);
    }

    private function writePortalApiSheet($sheet, array $tbl, int $dariTahun, int $sampaiTahun): void
    {
        $idApi = trim((string) ($tbl['id_api'] ?? ''));
        if ($idApi === '') {
            $startRow = $this->writeTitleBlock($sheet, $tbl, 3);
            $sheet->setCellValue('A' . $startRow, 'ID dataset API Satu Data belum diisi pada Master Tabel.');
            $this->writeFooterBlock($sheet, $startRow + 2, 3, $tbl);
            return;
        }

        $resolvedId = $this->resolvePortalId($idApi);
        $apiData    = $this->fetchPortalDataset($resolvedId);

        if (isset($apiData['error'])) {
            $startRow = $this->writeTitleBlock($sheet, $tbl, 3);
            $sheet->setCellValue('A' . $startRow, 'Gagal mengambil data API Satu Data: ' . $apiData['error']);
            $this->writeFooterBlock($sheet, $startRow + 2, 3, $tbl);
            return;
        }

        $rows = $apiData['rows'] ?? [];
        if (empty($rows)) {
            $startRow = $this->writeTitleBlock($sheet, $tbl, 3);
            $sheet->setCellValue('A' . $startRow, 'Dataset API Satu Data kosong.');
            $this->writeFooterBlock($sheet, $startRow + 2, 3, $tbl);
            return;
        }

        $columns    = array_keys($rows[0]);
        $yearColKey = $this->detectYearColumn($columns);
        $filtered   = [];

        if ($yearColKey !== null) {
            foreach ($rows as $r) {
                $yVal = (int) preg_replace('/\D+/', '', (string) ($r[$yearColKey] ?? ''));
                if ($yVal >= $dariTahun && $yVal <= $sampaiTahun) {
                    $filtered[] = $r;
                }
            }
        } else {
            $yearNamedCols = [];
            foreach ($columns as $colName) {
                if (preg_match('/^(19|20)\d{2}$/', trim((string) $colName))) {
                    $yearNamedCols[] = (string) $colName;
                }
            }
            if (!empty($yearNamedCols)) {
                $keepCols = [];
                foreach ($columns as $colName) {
                    $trimCol = trim((string) $colName);
                    if (preg_match('/^(19|20)\d{2}$/', $trimCol)) {
                        $yInt = (int) $trimCol;
                        if ($yInt >= $dariTahun && $yInt <= $sampaiTahun) {
                            $keepCols[] = $colName;
                        }
                    } else {
                        $keepCols[] = $colName;
                    }
                }
                $columns = $keepCols;
            }
            $filtered = $rows;
        }

        if (empty($filtered)) {
            $startRow = $this->writeTitleBlock($sheet, $tbl, 3);
            $sheet->setCellValue('A' . $startRow, "Tidak ada data pada rentang tahun {$dariTahun}–{$sampaiTahun}.");
            $this->writeFooterBlock($sheet, $startRow + 2, 3, $tbl);
            $this->autoFitColumns($sheet, 3);
            return;
        }

        // Terapkan konfigurasi pivot / tampilan kolom dari m_konfigurasi_api.config_tabel jika ada
        $cfg = null;
        if (!empty($tbl['config_tabel'])) {
            $decoded = json_decode((string) $tbl['config_tabel'], true);
            if (is_string($decoded)) {
                $decoded = json_decode($decoded, true);
            }
            if (is_array($decoded)) {
                $cfg = $decoded;
            }
        }

        if ($cfg && !empty($cfg['pivot']['enabled'])) {
            $this->writePivotedPortalSheet($sheet, $tbl, $filtered, $cfg, $dariTahun, $sampaiTahun);
            return;
        }

        // Non-pivot: hormati visibilitas & label kolom dari config_tabel jika ada
        $colLabelMap = [];
        if ($cfg && !empty($cfg['columns']) && is_array($cfg['columns'])) {
            $visibleKeys = [];
            foreach ($cfg['columns'] as $cCfg) {
                $cKey = (string) ($cCfg['key'] ?? '');
                if ($cKey === '' || !in_array($cKey, $columns, true)) {
                    continue;
                }
                if (isset($cCfg['visible']) && $cCfg['visible'] === false) {
                    continue;
                }
                $visibleKeys[] = $cKey;
                $lId = trim((string) ($cCfg['label_id'] ?? ''));
                $lEn = trim((string) ($cCfg['label_en'] ?? ''));
                if ($lId !== '') {
                    $colLabelMap[$cKey] = $lEn !== '' ? ($lId . "\n" . $lEn) : $lId;
                }
            }
            if (!empty($visibleKeys)) {
                $columns = $visibleKeys;
            }
        }

        $maxCols  = max(1, count($columns));
        $startRow = $this->writeTitleBlock($sheet, $tbl, $maxCols);

        $hasNested     = false;
        $parsedHeaders = [];
        foreach ($columns as $colName) {
            $parts = array_map('trim', explode('||', (string) $colName));
            if (count($parts) >= 2) {
                $hasNested = true;
                $parsedHeaders[] = [$this->humanizePortalColumn($parts[0]), $this->humanizePortalColumn($parts[1])];
            } else {
                $label = $colLabelMap[$colName] ?? $this->humanizePortalColumn((string) $colName);
                $parsedHeaders[] = [$label, $label];
            }
        }

        $rowIdx = $startRow;
        if ($hasNested) {
            $topRow = $rowIdx;
            $subRow = $rowIdx + 1;
            $c = 0;
            while ($c < $maxCols) {
                $topLabel  = $parsedHeaders[$c][0];
                $subLabel  = $parsedHeaders[$c][1];
                $colLetter = Coordinate::stringFromColumnIndex($c + 1);

                if ($topLabel === $subLabel) {
                    $sheet->setCellValue($colLetter . $topRow, $topLabel);
                    $sheet->mergeCells($colLetter . $topRow . ':' . $colLetter . $subRow);
                    $c++;
                } else {
                    $spanEnd = $c;
                    while ($spanEnd + 1 < $maxCols && $parsedHeaders[$spanEnd + 1][0] === $topLabel) {
                        $spanEnd++;
                    }
                    $endLetter = Coordinate::stringFromColumnIndex($spanEnd + 1);
                    $sheet->setCellValue($colLetter . $topRow, $topLabel);
                    if ($spanEnd > $c) {
                        $sheet->mergeCells($colLetter . $topRow . ':' . $endLetter . $topRow);
                    }
                    for ($k = $c; $k <= $spanEnd; $k++) {
                        $kLetter = Coordinate::stringFromColumnIndex($k + 1);
                        $sheet->setCellValue($kLetter . $subRow, $parsedHeaders[$k][1]);
                    }
                    $c = $spanEnd + 1;
                }
            }
            $this->applyCleanHeaderStyle($sheet, 'A' . $topRow . ':' . Coordinate::stringFromColumnIndex($maxCols) . $subRow);
            $sheet->getRowDimension($topRow)->setRowHeight(24);
            $sheet->getRowDimension($subRow)->setRowHeight(24);
            $rowIdx += 2;
        } else {
            foreach ($parsedHeaders as $c => $hdr) {
                $colLetter = Coordinate::stringFromColumnIndex($c + 1);
                $sheet->setCellValue($colLetter . $rowIdx, $hdr[0]);
            }
            $this->applyCleanHeaderStyle($sheet, 'A' . $rowIdx . ':' . Coordinate::stringFromColumnIndex($maxCols) . $rowIdx);
            $sheet->getRowDimension($rowIdx)->setRowHeight(26);
            $rowIdx++;
        }

        // Baris nomor kolom (1), (2), ...
        for ($c = 0; $c < $maxCols; $c++) {
            $colLetter = Coordinate::stringFromColumnIndex($c + 1);
            $sheet->setCellValue($colLetter . $rowIdx, '(' . ($c + 1) . ')');
        }
        $endLetter = Coordinate::stringFromColumnIndex($maxCols);
        $numRange  = 'A' . $rowIdx . ':' . $endLetter . $rowIdx;
        $sheet->getRowDimension($rowIdx)->setRowHeight(18);
        $sheet->getStyle($numRange)->applyFromArray([
            'font'      => ['name' => 'Arial', 'size' => 8.5, 'color' => ['rgb' => '4B5563']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders'   => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D1D5DB']],
                'bottom'     => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '111827']],
            ],
        ]);
        $sheet->getStyle('A' . $startRow . ':' . $endLetter . $startRow)
            ->getBorders()->getTop()->setBorderStyle(Border::BORDER_MEDIUM)->getColor()->setRGB('111827');
        $rowIdx++;

        foreach ($filtered as $dataRow) {
            $firstLabel = '';
            foreach ($columns as $c => $colKey) {
                $colLetter = Coordinate::stringFromColumnIndex($c + 1);
                $val       = $dataRow[$colKey] ?? '';
                if ($c === 0) {
                    $firstLabel = (string) $val;
                }
                $this->writeFormattedCell($sheet, $colLetter . $rowIdx, $val, $c === 0);
            }
            $isTotal = (bool) preg_match('/^(jumlah|total|jawa tengah)\b/i', trim($firstLabel));
            $rRange  = 'A' . $rowIdx . ':' . $endLetter . $rowIdx;
            $sheet->getRowDimension($rowIdx)->setRowHeight(20);
            $sheet->getStyle($rRange)->applyFromArray([
                'font' => ['name' => 'Arial', 'size' => 9.5, 'bold' => $isTotal, 'color' => ['rgb' => '111827']],
                'borders' => $isTotal ? [
                    'top'    => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '111827']],
                    'bottom' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => '111827']],
                ] : [
                    'bottom' => ['borderStyle' => Border::BORDER_HAIR, 'color' => ['rgb' => 'E5E7EB']],
                ],
            ]);
            $rowIdx++;
        }

        $lastDataRow = $rowIdx - 1;
        $sheet->getStyle('A' . $lastDataRow . ':' . $endLetter . $lastDataRow)
            ->getBorders()->getBottom()->setBorderStyle(Border::BORDER_MEDIUM)->getColor()->setRGB('111827');

        $this->writeFooterBlock($sheet, $rowIdx + 1, $maxCols, $tbl);
        $this->autoFitColumns($sheet, $maxCols);
    }

    /**
     * Render tabel API Satu Data yang sudah dikonfigurasi pivot di m_konfigurasi_api.config_tabel.
     */
    private function writePivotedPortalSheet($sheet, array $tbl, array $rows, array $cfg, int $dariTahun, int $sampaiTahun): void
    {
        $pivot         = $cfg['pivot'] ?? [];
        $rowKeys       = $pivot['row'] ?? [];
        $colKeys       = $pivot['col'] ?? [];
        $valKeys       = $pivot['val'] ?? [];
        $mappings      = $pivot['mappings'] ?? [];
        $groupByRegion = !empty($cfg['group_by_region']);
        $showTotalRow  = !empty($pivot['total_col']) || !empty($pivot['total_row']);

        if (empty($rowKeys) || empty($valKeys)) {
            $startRow = $this->writeTitleBlock($sheet, $tbl, 3);
            $sheet->setCellValue('A' . $startRow, 'Konfigurasi pivot tabel belum lengkap.');
            $this->writeFooterBlock($sheet, $startRow + 2, 3, $tbl);
            return;
        }

        $rowKey = (string) $rowKeys[0];
        $rowMap = $mappings[$rowKey] ?? null;
        $rowHeaderLabel = $rowMap && !empty(trim((string) ($rowMap['label_id'] ?? '')))
            ? trim((string) $rowMap['label_id']) . (!empty(trim((string) ($rowMap['label_en'] ?? ''))) ? "\n" . trim((string) $rowMap['label_en']) : '')
            : $this->humanizePortalColumn($rowKey);

        // Kumpulkan kombinasi kolom pivot & nilai per baris
        $colBuckets = [];
        $rowGroups  = [];

        // Jika kolom pivot adalah kolom tahun tunggal, pastikan seluruh tahun pada rentang tampil
        if (count($colKeys) === 1 && $this->detectYearColumn([(string) $colKeys[0]]) !== null) {
            foreach (range($dariTahun, $sampaiTahun) as $yr) {
                $colBuckets[(string) $yr] = true;
            }
        }

        foreach ($rows as $r) {
            $rVal = trim((string) ($r[$rowKey] ?? ''));
            if ($rVal === '') {
                continue;
            }
            $colParts = [];
            foreach ($colKeys as $ck) {
                $colParts[] = trim((string) ($r[$ck] ?? ''));
            }
            $colGroupKey = implode(' || ', $colParts);
            if ($colGroupKey === '') {
                $colGroupKey = 'Nilai';
            }
            $colBuckets[$colGroupKey] = true;

            if (!isset($rowGroups[$rVal])) {
                $rowGroups[$rVal] = [];
            }
            foreach ($valKeys as $vk) {
                $rawVal = $r[$vk] ?? null;
                if ($rawVal !== null && $rawVal !== '') {
                    $num = is_numeric($rawVal) ? (float) $rawVal : (float) str_replace(',', '.', str_replace('.', '', (string) $rawVal));
                    $rowGroups[$rVal][$colGroupKey][$vk] = ($rowGroups[$rVal][$colGroupKey][$vk] ?? 0.0) + $num;
                }
            }
        }

        $colBucketList = array_keys($colBuckets);
        sort($colBucketList, SORT_NATURAL);

        // Susun leaf columns: jika valKeys > 1, buat 2-level header; jika valKeys == 1, langsung pakai colBucket
        $multiVal   = count($valKeys) > 1;
        $leafCols   = [];
        foreach ($colBucketList as $cb) {
            $cbLabel = isset($mappings[$cb]['label_id']) && trim((string) $mappings[$cb]['label_id']) !== ''
                ? trim((string) $mappings[$cb]['label_id'])
                : $cb;
            foreach ($valKeys as $vk) {
                $vkLabel = isset($mappings[$vk]['label_id']) && trim((string) $mappings[$vk]['label_id']) !== ''
                    ? trim((string) $mappings[$vk]['label_id'])
                    : $this->humanizePortalColumn((string) $vk);
                $leafCols[] = [
                    'col_key'   => $cb,
                    'val_key'   => (string) $vk,
                    'top_label' => $cbLabel,
                    'sub_label' => $vkLabel,
                ];
            }
        }

        $hasNoCol = $groupByRegion || stripos($rowKey, 'wilayah') !== false || stripos($rowKey, 'kabupaten') !== false;
        $dataStartCol = $hasNoCol ? 3 : 2;
        $totalCols    = ($hasNoCol ? 2 : 1) + count($leafCols);
        $endLetter    = Coordinate::stringFromColumnIndex($totalCols);

        $startRow = $this->writeTitleBlock($sheet, $tbl, $totalCols);
        $rowIdx   = $startRow;

        // Render header
        if ($multiVal) {
            $topRow = $rowIdx;
            $subRow = $rowIdx + 1;
            if ($hasNoCol) {
                $sheet->setCellValue('A' . $topRow, 'No.');
                $sheet->mergeCells('A' . $topRow . ':A' . $subRow);
                $sheet->setCellValue('B' . $topRow, $rowHeaderLabel);
                $sheet->mergeCells('B' . $topRow . ':B' . $subRow);
            } else {
                $sheet->setCellValue('A' . $topRow, $rowHeaderLabel);
                $sheet->mergeCells('A' . $topRow . ':A' . $subRow);
            }

            $cPos = $dataStartCol;
            foreach ($colBucketList as $cb) {
                $cbLabel = isset($mappings[$cb]['label_id']) && trim((string) $mappings[$cb]['label_id']) !== ''
                    ? trim((string) $mappings[$cb]['label_id'])
                    : $cb;
                $cStartL = Coordinate::stringFromColumnIndex($cPos);
                $cEndL   = Coordinate::stringFromColumnIndex($cPos + count($valKeys) - 1);
                $sheet->setCellValue($cStartL . $topRow, $cbLabel);
                if (count($valKeys) > 1) {
                    $sheet->mergeCells($cStartL . $topRow . ':' . $cEndL . $topRow);
                }
                foreach ($valKeys as $vkIdx => $vk) {
                    $vkL     = Coordinate::stringFromColumnIndex($cPos + $vkIdx);
                    $vkLabel = isset($mappings[$vk]['label_id']) && trim((string) $mappings[$vk]['label_id']) !== ''
                        ? trim((string) $mappings[$vk]['label_id'])
                        : $this->humanizePortalColumn((string) $vk);
                    $sheet->setCellValue($vkL . $subRow, $vkLabel);
                }
                $cPos += count($valKeys);
            }
            $this->applyCleanHeaderStyle($sheet, 'A' . $topRow . ':' . $endLetter . $subRow);
            $sheet->getRowDimension($topRow)->setRowHeight(24);
            $sheet->getRowDimension($subRow)->setRowHeight(24);
            $rowIdx += 2;
        } else {
            if ($hasNoCol) {
                $sheet->setCellValue('A' . $rowIdx, 'No.');
                $sheet->setCellValue('B' . $rowIdx, $rowHeaderLabel);
            } else {
                $sheet->setCellValue('A' . $rowIdx, $rowHeaderLabel);
            }
            foreach ($leafCols as $idx => $lc) {
                $cL = Coordinate::stringFromColumnIndex($dataStartCol + $idx);
                $sheet->setCellValue($cL . $rowIdx, $lc['top_label']);
            }
            $this->applyCleanHeaderStyle($sheet, 'A' . $rowIdx . ':' . $endLetter . $rowIdx);
            $sheet->getRowDimension($rowIdx)->setRowHeight(26);
            $rowIdx++;
        }

        // Baris nomor kolom (1), (2), ...
        if ($hasNoCol) {
            $sheet->setCellValue('A' . $rowIdx, '');
            $sheet->setCellValue('B' . $rowIdx, '(1)');
            foreach ($leafCols as $idx => $lc) {
                $cL = Coordinate::stringFromColumnIndex($dataStartCol + $idx);
                $sheet->setCellValue($cL . $rowIdx, '(' . ($idx + 2) . ')');
            }
        } else {
            for ($c = 0; $c < $totalCols; $c++) {
                $cL = Coordinate::stringFromColumnIndex($c + 1);
                $sheet->setCellValue($cL . $rowIdx, '(' . ($c + 1) . ')');
            }
        }
        $sheet->getRowDimension($rowIdx)->setRowHeight(18);
        $sheet->getStyle('A' . $rowIdx . ':' . $endLetter . $rowIdx)->applyFromArray([
            'font'      => ['name' => 'Arial', 'size' => 8.5, 'color' => ['rgb' => '4B5563']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders'   => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D1D5DB']],
                'bottom'     => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '111827']],
            ],
        ]);
        $sheet->getStyle('A' . $startRow . ':' . $endLetter . $startRow)
            ->getBorders()->getTop()->setBorderStyle(Border::BORDER_MEDIUM)->getColor()->setRGB('111827');
        $rowIdx++;

        // Urutkan & kelompokkan baris jika group_by_region = true
        $rowNames = array_keys($rowGroups);
        $orderedRenderRows = [];
        $totalsByLeaf     = array_fill(0, count($leafCols), 0.0);
        $hasAnyDataByLeaf = array_fill(0, count($leafCols), false);
        $hasTotalInData   = false;

        if ($groupByRegion) {
            $kabList  = [];
            $kotaList = [];
            $otherList = [];
            $totalNames = [];
            foreach ($rowNames as $rn) {
                if (preg_match('/^(jawa tengah|jumlah|total)/i', $rn)) {
                    $totalNames[] = $rn;
                    $hasTotalInData = true;
                } elseif (stripos($rn, 'kota ') === 0) {
                    $kotaList[] = $rn;
                } elseif (stripos($rn, 'kab.') === 0 || stripos($rn, 'kabupaten ') === 0) {
                    $kabList[] = $rn;
                } else {
                    $otherList[] = $rn;
                }
            }
            if (!empty($kabList)) {
                $orderedRenderRows[] = ['type' => 'cat', 'label' => 'Kabupaten / Regency'];
                foreach ($kabList as $k) {
                    $clean = trim(preg_replace('/^kab\.\s*/i', '', $k));
                    $orderedRenderRows[] = ['type' => 'data', 'raw' => $k, 'label' => $clean];
                }
            }
            if (!empty($kotaList)) {
                $orderedRenderRows[] = ['type' => 'cat', 'label' => 'Kota / Municipality'];
                foreach ($kotaList as $k) {
                    $orderedRenderRows[] = ['type' => 'data', 'raw' => $k, 'label' => $k];
                }
            }
            foreach ($otherList as $o) {
                $orderedRenderRows[] = ['type' => 'data', 'raw' => $o, 'label' => $o];
            }
            foreach ($totalNames as $t) {
                $orderedRenderRows[] = ['type' => 'total', 'raw' => $t, 'label' => $t];
            }
        } else {
            foreach ($rowNames as $rn) {
                $isTot = (bool) preg_match('/^(jawa tengah|jumlah|total)/i', $rn);
                if ($isTot) {
                    $hasTotalInData = true;
                }
                $orderedRenderRows[] = ['type' => $isTot ? 'total' : 'data', 'raw' => $rn, 'label' => $rn];
            }
        }

        $seq = 1;
        foreach ($orderedRenderRows as $item) {
            if ($item['type'] === 'cat') {
                $sheet->setCellValue('A' . $rowIdx, $item['label']);
                $sheet->mergeCells('A' . $rowIdx . ':' . $endLetter . $rowIdx);
                $sheet->getRowDimension($rowIdx)->setRowHeight(20);
                $sheet->getStyle('A' . $rowIdx . ':' . $endLetter . $rowIdx)->applyFromArray([
                    'font'      => ['name' => 'Arial', 'size' => 9.5, 'bold' => true, 'color' => ['rgb' => '111827']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER],
                    'borders'   => ['bottom' => ['borderStyle' => Border::BORDER_HAIR, 'color' => ['rgb' => 'E5E7EB']]],
                ]);
                $rowIdx++;
                continue;
            }

            $rawName = $item['raw'];
            $isTotal = ($item['type'] === 'total');

            if ($hasNoCol) {
                $sheet->setCellValue('A' . $rowIdx, $isTotal ? '' : ($seq++ . '.'));
                $sheet->setCellValue('B' . $rowIdx, $item['label']);
                $sheet->getStyle('A' . $rowIdx)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('B' . $rowIdx)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            } else {
                $sheet->setCellValue('A' . $rowIdx, $item['label']);
                $sheet->getStyle('A' . $rowIdx)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            }

            foreach ($leafCols as $idx => $lc) {
                $cL  = Coordinate::stringFromColumnIndex($dataStartCol + $idx);
                $val = $rowGroups[$rawName][$lc['col_key']][$lc['val_key']] ?? null;
                if ($val !== null) {
                    if (!$isTotal) {
                        $totalsByLeaf[$idx] += (float) $val;
                        $hasAnyDataByLeaf[$idx] = true;
                    }
                    $this->writeFormattedCell($sheet, $cL . $rowIdx, (string) $val, false);
                } else {
                    $sheet->setCellValue($cL . $rowIdx, '...');
                    $sheet->getStyle($cL . $rowIdx)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }
            }

            $rRange = 'A' . $rowIdx . ':' . $endLetter . $rowIdx;
            $sheet->getRowDimension($rowIdx)->setRowHeight(20);
            $sheet->getStyle($rRange)->applyFromArray([
                'font'    => ['name' => 'Arial', 'size' => 9.5, 'bold' => $isTotal, 'color' => ['rgb' => '111827']],
                'borders' => $isTotal ? [
                    'top'    => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '111827']],
                    'bottom' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => '111827']],
                ] : [
                    'bottom' => ['borderStyle' => Border::BORDER_HAIR, 'color' => ['rgb' => 'E5E7EB']],
                ],
            ]);
            $rowIdx++;
        }

        if ($showTotalRow && !$hasTotalInData) {
            if ($hasNoCol) {
                $sheet->setCellValue('A' . $rowIdx, '');
                $sheet->setCellValue('B' . $rowIdx, 'Jawa Tengah');
            } else {
                $sheet->setCellValue('A' . $rowIdx, 'Jawa Tengah');
            }
            foreach ($leafCols as $idx => $lc) {
                $cL = Coordinate::stringFromColumnIndex($dataStartCol + $idx);
                if (!empty($hasAnyDataByLeaf[$idx])) {
                    $this->writeFormattedCell($sheet, $cL . $rowIdx, (string) $totalsByLeaf[$idx], false);
                } else {
                    $sheet->setCellValue($cL . $rowIdx, '...');
                    $sheet->getStyle($cL . $rowIdx)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }
            }
            $sheet->getRowDimension($rowIdx)->setRowHeight(20);
            $sheet->getStyle('A' . $rowIdx . ':' . $endLetter . $rowIdx)->applyFromArray([
                'font'    => ['name' => 'Arial', 'size' => 9.5, 'bold' => true, 'color' => ['rgb' => '111827']],
                'borders' => [
                    'top'    => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '111827']],
                    'bottom' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => '111827']],
                ],
            ]);
            $rowIdx++;
        } else {
            $lastDataRow = $rowIdx - 1;
            $sheet->getStyle('A' . $lastDataRow . ':' . $endLetter . $lastDataRow)
                ->getBorders()->getBottom()->setBorderStyle(Border::BORDER_MEDIUM)->getColor()->setRGB('111827');
        }

        $this->writeFooterBlock($sheet, $rowIdx + 1, $totalCols, $tbl);
        $this->autoFitColumns($sheet, $totalCols);
    }

    private function writeTitleBlock($sheet, array $tbl, int $maxCols): int
    {
        $endLetter = Coordinate::stringFromColumnIndex(max(1, $maxCols));
        $noTabel   = trim((string) ($tbl['no_tabel'] ?? ''));
        $hasNo     = ($noTabel !== '' && $noTabel !== '-' && $noTabel !== '-.-');

        $fullTitleId = ($hasNo ? "Tabel {$noTabel} " : '') . trim((string) ($tbl['judul_ind'] ?? ''));
        $sheet->setCellValue('A1', $fullTitleId);
        $sheet->mergeCells('A1:' . $endLetter . '1');
        $sheet->getStyle('A1')->applyFromArray([
            'font'      => ['name' => 'Arial', 'size' => 11, 'bold' => true, 'color' => ['rgb' => '111827']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(mb_strlen($fullTitleId) > 70 ? 36 : 24);

        $nextRow = 2;
        $judulEn = trim((string) ($tbl['judul_en'] ?? ''));
        if ($judulEn !== '') {
            $fullTitleEn = ($hasNo ? "Table {$noTabel} " : '') . $judulEn;
            $sheet->setCellValue('A' . $nextRow, $fullTitleEn);
            $sheet->mergeCells('A' . $nextRow . ':' . $endLetter . $nextRow);
            $sheet->getStyle('A' . $nextRow)->applyFromArray([
                'font'      => ['name' => 'Arial', 'size' => 9.5, 'italic' => true, 'color' => ['rgb' => '4B5563']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            ]);
            $sheet->getRowDimension($nextRow)->setRowHeight(mb_strlen($fullTitleEn) > 70 ? 30 : 21);
            $nextRow++;
        }

        $sheet->getRowDimension($nextRow)->setRowHeight(10);
        return $nextRow + 1;
    }

    private function writeFooterBlock($sheet, int $startRow, int $maxCols, array $tbl): void
    {
        $sumber = trim((string) ($tbl['unitkerja_ind'] ?? ''));
        if ($sumber === '') {
            return;
        }
        $endLetter = Coordinate::stringFromColumnIndex(max(1, $maxCols));
        $sheet->setCellValue('A' . $startRow, 'Sumber/Source: ' . $sumber);
        $sheet->mergeCells('A' . $startRow . ':' . $endLetter . $startRow);
        $sheet->getStyle('A' . $startRow)->applyFromArray([
            'font'      => ['name' => 'Arial', 'size' => 9, 'italic' => true, 'color' => ['rgb' => '374151']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
    }

    private function applyCleanHeaderStyle($sheet, string $range): void
    {
        $sheet->getStyle($range)->applyFromArray([
            'font'      => ['name' => 'Arial', 'bold' => true, 'size' => 9.5, 'color' => ['rgb' => '111827']],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
                'wrapText'   => true,
            ],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D1D5DB']]],
        ]);
    }

    private function extractCleanCellText(\DOMNode $node): string
    {
        $parts = [];
        foreach ($node->childNodes as $child) {
            if ($child instanceof \DOMText) {
                $t = trim(preg_replace('/\s+/', ' ', $child->wholeText));
                if ($t !== '') {
                    $parts[] = $t;
                }
            } elseif ($child instanceof \DOMElement) {
                $tag = strtolower($child->nodeName);
                if ($tag === 'br') {
                    $parts[] = "\n";
                    continue;
                }
                if ($tag === 'script' || $tag === 'style' || $tag === 'button') {
                    continue;
                }
                $inner = $this->extractCleanCellText($child);
                if ($inner !== '') {
                    if ($tag === 'div' || $tag === 'p' || $tag === 'small') {
                        $parts[] = "\n" . $inner;
                    } else {
                        $parts[] = $inner;
                    }
                }
            }
        }
        $joined = implode(' ', $parts);
        $joined = preg_replace('/ *\n */', "\n", $joined);
        $joined = preg_replace('/\n{2,}/', "\n", $joined);
        return trim((string) $joined);
    }

    private function writeFormattedCell($sheet, string $coord, $rawVal, bool $isFirstCol): void
    {
        $str = trim((string) $rawVal);
        if ($isFirstCol || $str === '' || $str === '-' || $str === '–' || $str === '—' || $str === '...' || $str === '…') {
            $sheet->setCellValue($coord, $str);
            return;
        }

        if (preg_match('/^-?\d+$/', $str)) {
            if (preg_match('/^(19|20)\d{2}$/', $str)) {
                $sheet->setCellValue($coord, (int) $str);
                $sheet->getStyle($coord)->getNumberFormat()->setFormatCode('0');
                return;
            }
            $sheet->setCellValue($coord, (int) $str);
            $sheet->getStyle($coord)->getNumberFormat()->setFormatCode('#,##0');
            return;
        }

        if (preg_match('/^-?\d{1,3}(\.\d{3})+$/', $str)) {
            $sheet->setCellValue($coord, (int) str_replace('.', '', $str));
            $sheet->getStyle($coord)->getNumberFormat()->setFormatCode('#,##0');
            return;
        }

        if (preg_match('/^-?(\d{1,3}(\.\d{3})*|\d+),\d+$/', $str)) {
            $num = (float) str_replace(',', '.', str_replace('.', '', $str));
            $sheet->setCellValue($coord, $num);
            $sheet->getStyle($coord)->getNumberFormat()->setFormatCode('#,##0.00');
            return;
        }

        if (preg_match('/^-?\d+\.\d+$/', $str)) {
            $sheet->setCellValue($coord, (float) $str);
            $sheet->getStyle($coord)->getNumberFormat()->setFormatCode('#,##0.00');
            return;
        }

        $sheet->setCellValue($coord, $str);
    }

    private function autoFitColumns($sheet, int $maxCols): void
    {
        for ($c = 1; $c <= $maxCols; $c++) {
            $colLetter = Coordinate::stringFromColumnIndex($c);
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }
    }

    private function resolvePortalId(string $idApi): string
    {
        $idApi = trim($idApi);
        if (preg_match('/[?&]id=([^&]+)/i', $idApi, $m)) {
            $idApi = trim($m[1]);
        } elseif (preg_match('/[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}/i', $idApi, $m)) {
            $idApi = $m[0];
        } else {
            if (strpos($idApi, '?') !== false) {
                $idApi = explode('?', $idApi)[0];
            }
            if (strpos($idApi, 'data/') !== false) {
                $idApi = explode('data/', $idApi)[1];
            }
            $idApi = trim($idApi, '/ ');
        }

        if (strpos($idApi, ',') !== false) {
            $parts = array_values(array_filter(array_map('trim', explode(',', $idApi))));
            $idApi = $parts[0] ?? $idApi;
        }

        if (!is_numeric($idApi) && $this->db->tableExists('t_tabel_match')) {
            $match = $this->db->table('t_tabel_match')
                ->select('id_api_new')
                ->where('id_api', $idApi)
                ->get()
                ->getRowArray();
            if (!empty($match['id_api_new'])) {
                return (string) $match['id_api_new'];
            }
        }
        return $idApi;
    }

    /**
     * Pre-fetch dataset Portal Satu Data yang belum ter-cache secara paralel (maks. 5 koneksi bersamaan).
     */
    private function prefetchPortalDatasets(array $tables): void
    {
        $token = (string) env('SATUDATA_TOKEN', '');
        if ($token === '' || !function_exists('curl_multi_init')) {
            return;
        }

        $cache = \Config\Services::cache();
        $toFetch = [];
        foreach ($tables as $tbl) {
            if ((int) ($tbl['is_dynamic'] ?? 0) === 1) {
                continue;
            }
            $idApiRaw = trim((string) ($tbl['id_api'] ?? ''));
            if ($idApiRaw === '') {
                continue;
            }
            $idPortal = $this->resolvePortalId($idApiRaw);
            if (!preg_match('/^[a-zA-Z0-9_-]{1,64}$/', $idPortal)) {
                continue;
            }
            $cacheKey = 'portal_api_' . md5($idPortal);
            $cached = $cache->get($cacheKey);
            if (!is_array($cached) || isset($cached['error'])) {
                $toFetch[$idPortal] = $cacheKey;
            }
        }

        if (count($toFetch) <= 1) {
            return;
        }

        $chunks = array_chunk($toFetch, 5, true);
        foreach ($chunks as $batch) {
            $mh = curl_multi_init();
            $handles = [];
            foreach ($batch as $idPortal => $cacheKey) {
                $url = "https://satudata.jatengprov.go.id/api/v1/data/{$idPortal}?peruntukan=DDA";
                $ch = curl_init($url);
                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_CONNECTTIMEOUT => 5,
                    CURLOPT_TIMEOUT        => 20,
                    CURLOPT_HTTPHEADER     => [
                        'Authorization: Bearer ' . $token,
                        'Accept: application/json',
                    ],
                ]);
                curl_multi_add_handle($mh, $ch);
                $handles[$idPortal] = ['ch' => $ch, 'key' => $cacheKey];
            }

            $running = null;
            do {
                $status = curl_multi_exec($mh, $running);
                if ($running) {
                    curl_multi_select($mh, 0.5);
                }
            } while ($running > 0 && $status === CURLM_OK);

            foreach ($handles as $item) {
                $ch = $item['ch'];
                $body = curl_multi_getcontent($ch);
                $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $err  = curl_error($ch);
                curl_multi_remove_handle($mh, $ch);
                curl_close($ch);

                if (!$err && $code > 0 && $code < 400 && $body) {
                    $decoded = json_decode($body, true);
                    if (is_array($decoded) && !isset($decoded['error'])) {
                        $cache->save($item['key'], $decoded, 900);
                    }
                }
            }
            curl_multi_close($mh);
        }
    }

    private function fetchPortalDataset(string $idPortal): array
    {
        if (!preg_match('/^[a-zA-Z0-9_-]{1,64}$/', $idPortal)) {
            return ['error' => 'Format ID Portal tidak valid.'];
        }

        $cache    = \Config\Services::cache();
        $cacheKey = 'portal_api_' . md5($idPortal);
        $res      = $cache->get($cacheKey);

        if (!is_array($res) || isset($res['error'])) {
            $token = (string) env('SATUDATA_TOKEN', '');
            if ($token === '') {
                return ['error' => 'SATUDATA_TOKEN belum dikonfigurasi.'];
            }

            $url = "https://satudata.jatengprov.go.id/api/v1/data/{$idPortal}?peruntukan=DDA";
            $ch  = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_TIMEOUT        => 20,
                CURLOPT_HTTPHEADER     => [
                    'Authorization: Bearer ' . $token,
                    'Accept: application/json',
                ],
            ]);
            $body = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $err  = curl_error($ch);
            curl_close($ch);

            if ($err) {
                return ['error' => 'Koneksi gagal: ' . $err];
            }
            if ($code >= 400 || !$body) {
                return ['error' => "HTTP {$code} dari Portal Satu Data."];
            }

            $res = json_decode($body, true);
            if (!is_array($res)) {
                return ['error' => 'Respons JSON Portal Satu Data tidak valid.'];
            }
            $cache->save($cacheKey, $res, 600);
        }

        $rows = [];
        if (isset($res['data']) && is_array($res['data'])) {
            $rows = $res['data'];
        } elseif (isset($res[0]) && is_array($res[0])) {
            $rows = $res;
        }

        return ['rows' => $rows];
    }

    private function detectYearColumn(array $columns): ?string
    {
        foreach ($columns as $col) {
            $low = strtolower(trim((string) $col));
            if (in_array($low, ['tahun', 'tahun_data', 'year', 'th', 'periode_tahun'], true)) {
                return (string) $col;
            }
        }
        return null;
    }

    private function humanizePortalColumn(string $col): string
    {
        $map = [
            'kabupaten'       => 'Kabupaten/Kota',
            'kabupaten_kota'  => 'Kabupaten/Kota',
            'kabkot'          => 'Kabupaten/Kota',
            'kab_kota'        => 'Kabupaten/Kota',
            'kab_kot'         => 'Kabupaten/Kota',
            'nama_kabupaten'  => 'Kabupaten/Kota',
            'kode_wil'        => 'Kode Wilayah',
            'kode_wilayah'    => 'Kode Wilayah',
            'kode_bps'        => 'Kode Wilayah',
            'tahun_data'      => 'Tahun',
            'tahun'           => 'Tahun',
            'jumlah'          => 'Jumlah',
        ];
        $low = strtolower(trim($col));
        if (isset($map[$low])) {
            return $map[$low];
        }
        return ucwords(str_replace('_', ' ', trim($col)));
    }

    private function makeUniqueSheetName(string $noTabel, string $judul, array &$usedNames): string
    {
        $raw   = ($noTabel !== '' && $noTabel !== '-' && $noTabel !== '-.-') ? ($noTabel . ' ' . $judul) : $judul;
        $clean = preg_replace('/[\\\\\/\?\*\[\]:]+/', ' ', $raw);
        $clean = trim(preg_replace('/\s+/', ' ', (string) $clean));
        if ($clean === '') {
            $clean = 'Tabel';
        }
        $base = mb_substr($clean, 0, 31);
        $name = $base;
        $idx  = 2;
        while (isset($usedNames[strtolower($name)])) {
            $suffix = '_' . $idx++;
            $name   = mb_substr($base, 0, 31 - strlen($suffix)) . $suffix;
        }
        $usedNames[strtolower($name)] = true;
        return $name;
    }
}
