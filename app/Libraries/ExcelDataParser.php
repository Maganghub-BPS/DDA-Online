<?php

namespace App\Libraries;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

/**
 * Service Parser & Validasi Berkas Excel Walidata (.xlsx) untuk Tabel Dinamis DDA Online
 * Standar Publikasi BPS Provinsi Jawa Tengah (Sprint 5)
 */
class ExcelDataParser
{
    protected $db;
    protected $mTabelDinamis;
    const SECRET_SALT = 'BPS_JATENG_SECRET_SALT';

    public function __construct()
    {
        $this->db = \Config\Database::connect('default');
        $this->mTabelDinamis = new \App\Models\M_tabeldinamis();
    }

    /**
     * Parse berkas Excel yang diunggah dan ekstrak data sel matriks
     * 
     * @param string $filePath Path file fisik di server (temp name)
     * @param int $expectedIdTahunTabel ID tabel tahunan yang diharapkan
     * @return array Hasil parsing terstruktur
     * @throws \Exception
     */
    public function parse(string $filePath, int $expectedIdTahunTabel, ?int $tahunInputOverride = null): array
    {
        if (!file_exists($filePath)) {
            throw new \Exception("Berkas Excel tidak ditemukan di server.");
        }

        // 1. Muat Berkas Excel menggunakan PhpSpreadsheet
        $spreadsheet = null;
        try {
            $reader = IOFactory::createReader('Xlsx');
            // Format angka/persen tetap dibaca untuk deteksi tipe sel di bawah
            $reader->setReadDataOnly(false);
            $spreadsheet = $reader->load($filePath);
        } catch (\Throwable $e) {
            throw new \Exception("Gagal membaca berkas Excel. Pastikan berkas berformat .xlsx yang valid. Error: " . $e->getMessage());
        }

        try {
        // 2. Verifikasi Lembar Kerja Tersembunyi __METADATA_DDA__
        $metaSheet = $spreadsheet->getSheetByName('__METADATA_DDA__');
        if (!$metaSheet) {
            throw new \Exception("Berkas ini tidak memiliki lembar metadata resmi (__METADATA_DDA__). Pastikan Anda mengunggah berkas template resmi yang diunduh dari sistem DDA Online.");
        }

        // 3. Ekstraksi Informasi Kunci dari Metadata
        $payloadRaw = $metaSheet->getCell('B15')->getValue();
        $metaPayload = null;

        if (!empty($payloadRaw)) {
            $metaPayload = json_decode($payloadRaw, true);
        }

        // Fallback jika cell B15 kosong atau tidak valid JSON: baca manual baris per baris
        if (empty($metaPayload) || !is_array($metaPayload)) {
            $metaPayload = [
                'id_tahun_tabel' => (int)$metaSheet->getCell('B3')->getValue(),
                'id_indikator'   => (int)$metaSheet->getCell('B4')->getValue(),
                'tahun'          => (int)$metaSheet->getCell('B6')->getValue(),
                'data_start_row' => (int)$metaSheet->getCell('B10')->getValue(),
                'data_end_row'   => (int)$metaSheet->getCell('B11')->getValue(),
                'checksum'       => (string)$metaSheet->getCell('B14')->getValue(),
            ];
        }

        $idTahunTabelExcel = (int)($metaPayload['id_tahun_tabel'] ?? ($metaSheet->getCell('B3')->getValue() ?: 0));
        $idIndikatorExcel  = (int)($metaPayload['id_indikator'] ?? ($metaSheet->getCell('B4')->getValue() ?: 0));
        $idMasterExcel     = (int)($metaPayload['id_master_tabel'] ?? 0);
        $tahunExcel        = (int)($metaPayload['tahun_data'] ?? ($metaPayload['tahun'] ?? ($metaSheet->getCell('B16')->getValue() ?: $metaSheet->getCell('B6')->getValue())));
        $dataStartRowExcel = (int)($metaPayload['data_start_row'] ?? ($metaSheet->getCell('B10')->getValue() ?: 0));
        $dataEndRowExcel   = (int)($metaPayload['data_end_row'] ?? ($metaSheet->getCell('B11')->getValue() ?: 0));
        $checksumExcel     = trim((string)($metaPayload['checksum'] ?? ($metaSheet->getCell('B14')->getValue() ?: '')));

        // Hitung total kolom data (leaf columns)
        $totalCols = (int)($metaPayload['total_cols'] ?? (isset($metaPayload['leaf_columns']) ? count($metaPayload['leaf_columns']) : 0));
        if ($totalCols <= 0) {
            $colStartStr = trim((string)$metaSheet->getCell('B12')->getValue());
            $colEndStr   = trim((string)$metaSheet->getCell('B13')->getValue());
            if ($colStartStr !== '' && $colEndStr !== '') {
                $totalCols = Coordinate::columnIndexFromString($colEndStr) - Coordinate::columnIndexFromString($colStartStr) + 1;
            }
        }

        // 3. Verifikasi Keamanan Hash Checksum (Anti-Tampering Integrity Check)
        if (empty($checksumExcel)) {
            throw new \Exception("Token keamanan (Checksum) pada lembar metadata tidak ditemukan. Pastikan Anda mengunggah berkas template resmi yang diunduh dari sistem DDA Online.");
        }

        $v1Payload = $idTahunTabelExcel . '|' . $idIndikatorExcel . '|' . $dataStartRowExcel . '|' . $dataEndRowExcel . '|' . $totalCols;
        $v1Hash    = hash('sha256', $v1Payload . '|' . self::SECRET_SALT);

        $v2Payload = $v1Payload . '|' . $tahunExcel;
        $v2Hash    = hash('sha256', $v2Payload . '|' . self::SECRET_SALT);

        if (!hash_equals($v1Hash, $checksumExcel) && !hash_equals($v2Hash, $checksumExcel)) {
            throw new \Exception("Checksum keamanan berkas template Excel tidak valid! Lembar metadata tersembunyi telah dimodifikasi atau rusak. Pengunggahan ditolak demi integritas data.");
        }

        $activeTa = (int)date('Y');
        if (PHP_SAPI !== 'cli' && function_exists('session')) {
            try {
                $sess = session();
                if ($sess) {
                    $activeTa = (int)($sess->get('admin_ta') ?: ($sess->get('tahun') ?: $activeTa));
                }
            } catch (\Throwable $eSess) {}
        }
        $defaultTargetYear = $activeTa - 1;
        $targetTahun = ($tahunInputOverride !== null && (int)$tahunInputOverride > 0) ? (int)$tahunInputOverride : ($tahunExcel > 0 ? $tahunExcel : $defaultTargetYear);

        // Validasi Opsi 1: Cek integritas metadata tahun data pada template Excel
        if ($tahunExcel <= 0) {
            throw new \Exception("Metadata tahun data pada berkas template Excel tidak valid atau tidak ditemukan. Pastikan Anda mengunggah berkas template resmi yang diunduh dari sistem DDA Online.");
        }

        // Validasi Opsi 1: Strict Match - Tolak jika tahun template Excel tidak sama dengan target tahun data
        if ($tahunInputOverride !== null && (int)$tahunInputOverride > 0 && $tahunExcel !== (int)$tahunInputOverride) {
            throw new \Exception("Tahun data pada berkas template Excel ({$tahunExcel}) tidak sesuai dengan tahun data target ({$targetTahun}) pada DDA {$activeTa}. Pengunggahan dibatalkan untuk mencegah kesalahan data lintas tahun. Harap gunakan berkas template resmi untuk data tahun {$targetTahun}.");
        }

        $tahunData = $targetTahun;

        // 4. Resolusi Konteks Tabel Target
        $context = $this->mTabelDinamis->resolveTableContext($expectedIdTahunTabel, $tahunData, true);
        $tabel = $context['tabel'];
        $indikator = $context['indikator'];
        $tahunTabel = $context['tahun_tabel'];

        if (!$indikator) {
            $indikator = $this->db->table('m_indikator_tabel')
                ->where('id_tabel', (int)$expectedIdTahunTabel)
                ->get()->getRow();
        }

        if (!$indikator) {
            throw new \Exception("Konfigurasi dimensi tabel ini tidak ditemukan di sistem.");
        }

        // 5. Validasi Kesesuaian Target Tabel (Resilien terhadap Master ID maupun Tahun Tabel ID)
        $isMatch = false;
        if ($idIndikatorExcel > 0 && (int)$indikator->id === $idIndikatorExcel) {
            $isMatch = true;
        } elseif ($idMasterExcel > 0 && $tabel && (int)$tabel->id === $idMasterExcel) {
            $isMatch = true;
        } elseif ($idTahunTabelExcel === (int)$expectedIdTahunTabel || ($tabel && $idTahunTabelExcel === (int)$tabel->id)) {
            $isMatch = true;
        }

        if (!$isMatch && $idIndikatorExcel > 0) {
            // Ambil info nama tabel yang salah diunggah untuk pesan error yang ramah pengguna
            $lookupId = $idMasterExcel > 0 ? $idMasterExcel : $idTahunTabelExcel;
            $infoSalah = $this->db->table('m_list_tabel')
                ->select('no_tabel, judul_ind')
                ->where('id', $lookupId)
                ->get()->getRow();

            $namaTabelSalah = $infoSalah ? ($infoSalah->no_tabel ? 'Tabel ' . $infoSalah->no_tabel . ' ' : '') . $infoSalah->judul_ind : "ID {$lookupId}";

            throw new \Exception("Berkas Excel yang diunggah tidak cocok! Berkas ini merupakan template untuk: [{$namaTabelSalah}]. Mohon unggah berkas template yang sesuai.");
        }

        // 6. Ambil Lembar Data Utama ('Data')
        $dataSheet = $spreadsheet->getSheetByName('Data') ?: $spreadsheet->getSheet(0);
        if (!$dataSheet) {
            throw new \Exception("Lembar kerja 'Data' tidak ditemukan pada berkas Excel.");
        }

        // 7. Ambil Metadata Leaf Columns & Row Items
        $leafColumns = $metaPayload['leaf_columns'] ?? [];
        $rowItems    = $metaPayload['row_items'] ?? [];

        // Jika metadata JSON tidak lengkap di B15, bangun kembali dari struktur database aktif
        if (empty($leafColumns) || empty($rowItems)) {
            $id_karakteristik = (int)($indikator->id_karakteristik_kelompok ?? 0);
            $id_baris         = (int)($indikator->id_baris_kelompok ?? 0);
            $id_periode       = (int)($indikator->id_periode_kelompok ?? 0);
            $posisi_hirarki   = $indikator->posisi_hirarki ?? 'kolom_atas';

            $itemsKolom     = $id_karakteristik > 0 ? $this->mTabelDinamis->getKarakteristikItems($id_karakteristik) : [];
            $kolomStructure = $this->mTabelDinamis->buildColumnStructure($itemsKolom);
            $itemsBaris     = $id_baris > 0 ? $this->mTabelDinamis->getBarisItems($id_baris) : [];
            $tipePeriode    = $indikator->tipe_periode ?? 'tahunan';
            if (in_array($tipePeriode, ['tahunan', 'tahunan_jumlah', 'tahunan_rata', 'tahunan_jumlah_rata', 'tahun_ajaran'], true)) {
                $labelPeriode = ($tipePeriode === 'tahun_ajaran') ? "{$tahunData}/" . ($tahunData + 1) : (string)$tahunData;
                $itemsPeriode = [(object)['id' => 0, 'id_kelompok' => 0, 'nama_periode_ind' => $labelPeriode, 'nama_periode_en' => $labelPeriode, 'tipe_item' => 'periode', 'no_urut' => 1]];
                $id_periode = 0;
            } else {
                $itemsPeriode = $id_periode > 0 ? $this->mTabelDinamis->getPeriodeItems($id_periode) : [];
            }

            $rawHasGroups   = !empty($kolomStructure['has_groups']);
            $maxDepth       = !empty($kolomStructure['max_depth']) ? (int)$kolomStructure['max_depth'] : (!empty($kolomStructure['has_groups']) ? 2 : 1);
            $tingkat_kolom  = $indikator->tingkat_kolom ?? 'semua';

            $parseActiveLevels = function(?string $val, int $depth): array {
                if (empty($val) || $val === 'semua') {
                    $arr = [];
                    for ($i = 1; $i <= $depth; $i++) $arr[] = $i;
                    return $arr;
                }
                if ($val === 'sub_bab') {
                    return ($depth >= 3) ? [2, 3] : [2];
                }
                if ($val === 'bab') {
                    return [1];
                }
                $parts = array_filter(array_map('intval', explode(',', $val)));
                $parts = array_values(array_filter($parts, function($l) use ($depth) {
                    return $l >= 1 && $l <= $depth;
                }));
                if (!empty($parts)) return $parts;
                $arr = [];
                for ($i = 1; $i <= $depth; $i++) $arr[] = $i;
                return $arr;
            };

            $activeLevels = $parseActiveLevels($tingkat_kolom, $maxDepth);
            sort($activeLevels);

            $groups         = $kolomStructure['groups'] ?? [];
            $rawFlatKolom   = $kolomStructure['flat_items'] ?? $itemsKolom;

            // Tentukan flatKolom yang digunakan berdasarkan tingkat aktif terendah
            $flatKolom = $rawFlatKolom;
            if (!empty($kolomStructure) && $maxDepth >= 3) {
                if (in_array($maxDepth, $activeLevels) || in_array(3, $activeLevels)) {
                    $flatKolom = $rawFlatKolom;
                } elseif (in_array(2, $activeLevels)) {
                    $flatKolom = [];
                    foreach ($groups as $grp) {
                        if (!empty($grp['subgroups'])) {
                            foreach ($grp['subgroups'] as $sub) {
                                $firstChild = !empty($sub['children']) ? $sub['children'][0] : null;
                                $flatKolom[] = (object)[
                                    'id'       => $firstChild ? (int)$firstChild->id : 0,
                                    'item_ind' => $sub['title_ind'],
                                    'item_en'  => $sub['title_en'] ?? $sub['title_ind'],
                                ];
                            }
                        } else {
                            $firstChild = !empty($grp['children']) ? $grp['children'][0] : ($grp['item'] ?? null);
                            $flatKolom[] = (object)[
                                'id'       => $firstChild ? (int)$firstChild->id : 0,
                                'item_ind' => $grp['title_ind'],
                                'item_en'  => $grp['title_en'] ?? $grp['title_ind'],
                            ];
                        }
                    }
                } else {
                    $flatKolom = [];
                    foreach ($groups as $grp) {
                        $firstChild = !empty($grp['children']) ? $grp['children'][0] : ($grp['item'] ?? null);
                        $flatKolom[] = (object)[
                            'id'       => $firstChild ? (int)$firstChild->id : 0,
                            'item_ind' => $grp['title_ind'],
                            'item_en'  => $grp['title_en'] ?? $grp['title_ind'],
                        ];
                    }
                }
            } elseif (!empty($kolomStructure) && $maxDepth === 2) {
                if (in_array(2, $activeLevels)) {
                    $flatKolom = $rawFlatKolom;
                } else {
                    $flatKolom = [];
                    foreach ($groups as $grp) {
                        $firstChild = !empty($grp['children']) ? $grp['children'][0] : ($grp['item'] ?? null);
                        $flatKolom[] = (object)[
                            'id'       => $firstChild ? (int)$firstChild->id : 0,
                            'item_ind' => $grp['title_ind'],
                            'item_en'  => $grp['title_en'] ?? $grp['title_ind'],
                        ];
                    }
                }
            }

            $hasKolom    = !empty($flatKolom);
            $hasPeriode  = !empty($itemsPeriode);
            $hasBaris    = !empty($itemsBaris);
            $cfgTotalParser = $indikator->konfigurasi_total ?? 'default';
            $isRuntunWaktu  = ($cfgTotalParser === 'runtun_waktu');
            // Deteksi multi-column baris (||) untuk penyesuaian index kolom fallback
            $isMultiBaris = false;
            if ($hasBaris) {
                $titleBarisInd = $indikator->nama_kelompok_baris_ind ?? '';
                if (strpos($titleBarisInd, '||') !== false) {
                    $isMultiBaris = true;
                } else {
                    foreach ($itemsBaris as $b) {
                        if (strpos($b->nama_baris_ind ?? '', '||') !== false) {
                            $isMultiBaris = true;
                            break;
                        }
                    }
                }
            }

            // Hitung level maksimum pada seluruh kelompok baris
            $maxBarisGroupLevel = 0;
            foreach ($itemsBaris as $b) {
                $lvl = (int)($b->level_indentasi ?? 0);
                if ($lvl > $maxBarisGroupLevel) {
                    $maxBarisGroupLevel = $lvl;
                }
            }
            $totalTingkatBaris = $maxBarisGroupLevel + 1;

            $kelompokBaris = $id_baris > 0 ? $this->mTabelDinamis->getBarisKelompok($id_baris) : null;
            $titleSubBarisInd = !empty($kelompokBaris->judul_sub_baris_ind) ? $kelompokBaris->judul_sub_baris_ind : '';
            $cleanTitleSubInd = preg_replace('/^\d+\s+/', '', $titleSubBarisInd);
            $isPeriodeBaris = in_array($posisi_hirarki, ['periode_baris', 'periode_baris_pisah'], true);
            $isBarisDuaKolom = (!$isPeriodeBaris && !$isRuntunWaktu && $hasBaris && (($indikator->tampilan_baris ?? '1_kolom') === '2_kolom' || $isMultiBaris));

            if (!$hasBaris) {
                $colIdx = 2;
            } elseif ($isPeriodeBaris || $isRuntunWaktu) {
                $colIdx = ($isMultiBaris || $isBarisDuaKolom) ? 4 : 3;
            } else {
                $colIdx = ($isMultiBaris || $isBarisDuaKolom) ? 3 : 2;
            }

            $isParentBaris = function(int $idx, array $items) use ($maxBarisGroupLevel): bool {
                $cur = $items[$idx];
                $tipe = strtolower(trim($cur->tipe_baris ?? ''));

                // 1. Sesuai role badge di Master Dimensi
                if ($tipe === 'kategori') {
                    return true;
                }
                if ($tipe === 'data' || $tipe === 'total' || $tipe === 'subtotal') {
                    return false;
                }

                // 2. Fallback untuk data lawas jika belum terisi
                if ($maxBarisGroupLevel === 0) {
                    return false;
                }

                $lowerNama = strtolower(trim($cur->nama_baris_ind ?? ''));
                if (
                    $lowerNama === 'jumlah' || $lowerNama === 'total' || 
                    strpos($lowerNama, 'jawa tengah') !== false || 
                    strpos($lowerNama, 'produk domestik regional bruto') !== false || 
                    $lowerNama === 'pdrb' || 
                    strpos($lowerNama, 'gross regional domestic product') !== false || 
                    $lowerNama === 'grdp'
                ) {
                    if (strpos($lowerNama, 'curah hujan') === false && strpos($lowerNama, 'hari hujan') === false) {
                        return false;
                    }
                }

                if ($lowerNama === 'kabupaten' || $lowerNama === 'kota') {
                    return true;
                }

                return false;
            };

            if (in_array($posisi_hirarki, ['periode_baris', 'periode_baris_pisah'], true)) {
                if ($hasKolom) {
                    foreach ($flatKolom as $ch) {
                        $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                        $leafColumns[] = [
                            'excel_col'  => $colLetter,
                            'item_id'    => (int)$ch->id,
                            'item_ind'   => $ch->item_ind ?? ($ch->item_en ?? ''),
                            'periode_id' => 0,
                        ];
                        $colIdx++;
                    }
                } else {
                    $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                    $leafColumns[] = [
                        'excel_col'  => $colLetter,
                        'item_id'    => 0,
                        'periode_id' => 0,
                    ];
                    $colIdx++;
                }

                $startR = (int)($metaPayload['data_start_row'] ?? 7);
                $currR  = $startR;
                foreach ($itemsBaris as $bIdx => $bItem) {
                    $tipe = strtolower(trim($bItem->tipe_baris ?? ''));
                    $lowerBaris = strtolower(trim($bItem->nama_baris_ind ?? ''));
                    if (!$tipe) {
                        if (
                            $lowerBaris === 'jumlah' || $lowerBaris === 'total' || 
                            strpos($lowerBaris, 'jawa tengah') !== false || 
                            strpos($lowerBaris, 'produk domestik regional bruto') !== false || 
                            $lowerBaris === 'pdrb' || 
                            strpos($lowerBaris, 'gross regional domestic product') !== false || 
                            $lowerBaris === 'grdp'
                        ) {
                            if (strpos($lowerBaris, 'curah hujan') === false && strpos($lowerBaris, 'hari hujan') === false) {
                                $tipe = 'total';
                            }
                        }
                        if (!$tipe) $tipe = 'data';
                    }
                    if ($isParentBaris($bIdx, $itemsBaris)) {
                        $tipe = 'kategori';
                    }

                    $cfgTotal = $indikator->konfigurasi_total ?? 'default';
                    if ($tipe === 'total' && $cfgTotal === 'none') {
                        continue;
                    }

                    if ($tipe === 'kategori') {
                        $rowItems[] = [
                            'excel_row'  => $currR,
                            'id_baris'   => (int)$bItem->id,
                            'id_periode' => 0,
                            'tipe'       => 'kategori',
                            'nama'       => $bItem->nama_baris_ind ?? '',
                        ];
                        $currR++;
                    } else {
                        if ($hasPeriode) {
                            foreach ($itemsPeriode as $p) {
                                $rowItems[] = [
                                    'excel_row'  => $currR,
                                    'id_baris'   => (int)$bItem->id,
                                    'id_periode' => (int)$p->id,
                                    'tipe'       => $tipe,
                                    'nama'       => ($bItem->nama_baris_ind ?? '') . ' (' . ($p->nama_periode_ind ?? '') . ')',
                                ];
                                $currR++;
                            }
                        } else {
                            $rowItems[] = [
                                'excel_row'  => $currR,
                                'id_baris'   => (int)$bItem->id,
                                'id_periode' => 0,
                                'tipe'       => $tipe,
                                'nama'       => $bItem->nama_baris_ind ?? '',
                            ];
                            $currR++;
                        }
                    }
                }
            } elseif (!$hasBaris && $hasKolom && $hasPeriode) {
                // Kasus Runtun Waktu Makro (Tanpa Baris Wilayah): Periode sebagai baris, Kolom sebagai header
                foreach ($flatKolom as $ch) {
                    $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                    $leafColumns[] = [
                        'excel_col'  => $colLetter,
                        'item_id'    => (int)$ch->id,
                        'item_ind'   => $ch->item_ind ?? ($ch->item_en ?? ''),
                        'periode_id' => 0,
                    ];
                    $colIdx++;
                }
            } elseif (!$hasKolom && $hasPeriode) {
                foreach ($itemsPeriode as $p) {
                    $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                    $leafColumns[] = [
                        'excel_col'   => $colLetter,
                        'item_id'     => 0,
                        'periode_id'  => (int)$p->id,
                        'periode_ind' => $p->nama_periode_ind ?? ($p->nama_periode_en ?? ''),
                    ];
                    $colIdx++;
                }
            } elseif ($hasKolom && !$hasPeriode) {
                foreach ($flatKolom as $ch) {
                    $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                    $leafColumns[] = [
                        'excel_col'  => $colLetter,
                        'item_id'    => (int)$ch->id,
                        'item_ind'   => $ch->item_ind ?? ($ch->item_en ?? ''),
                        'periode_id' => 0,
                    ];
                    $colIdx++;
                }
            } elseif ($hasKolom && $hasPeriode) {
                if (!$hasBaris || $isRuntunWaktu) {
                    foreach ($flatKolom as $ch) {
                        $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                        $leafColumns[] = [
                            'excel_col'  => $colLetter,
                            'item_id'    => (int)$ch->id,
                            'item_ind'   => $ch->item_ind ?? ($ch->item_en ?? ''),
                            'periode_id' => 0,
                        ];
                        $colIdx++;
                    }
                } elseif ($posisi_hirarki === 'periode_atas') {
                    foreach ($itemsPeriode as $p) {
                        foreach ($flatKolom as $ch) {
                            $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                            $leafColumns[] = [
                                'excel_col'   => $colLetter,
                                'item_id'     => (int)$ch->id,
                                'item_ind'    => $ch->item_ind ?? ($ch->item_en ?? ''),
                                'periode_id'  => (int)$p->id,
                                'periode_ind' => $p->nama_periode_ind ?? ($p->nama_periode_en ?? ''),
                            ];
                            $colIdx++;
                        }
                    }
                } else {
                    foreach ($flatKolom as $ch) {
                        foreach ($itemsPeriode as $p) {
                            $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                            $leafColumns[] = [
                                'excel_col'   => $colLetter,
                                'item_id'     => (int)$ch->id,
                                'item_ind'    => $ch->item_ind ?? ($ch->item_en ?? ''),
                                'periode_id'  => (int)$p->id,
                                'periode_ind' => $p->nama_periode_ind ?? ($p->nama_periode_en ?? ''),
                            ];
                            $colIdx++;
                        }
                    }
                }
            }

            if (!$hasBaris && $hasKolom && $hasPeriode) {
                // Kasus Runtun Waktu Makro: Baris data berasal dari periodeItems
                $startR = (int)($metaPayload['data_start_row'] ?? 7);
                $currR  = $startR;
                foreach ($itemsPeriode as $p) {
                    $rowItems[] = [
                        'excel_row'  => $currR,
                        'id_baris'   => 0,
                        'id_periode' => (int)$p->id,
                        'tipe'       => 'data',
                        'nama'       => $p->nama_periode_ind ?? '',
                    ];
                    $currR++;
                }
            } elseif ($isRuntunWaktu) {
                $startR = (int)($metaPayload['data_start_row'] ?? 7);
                $currR  = $startR;
                $hasRenderedTotalFallback = false;
                $idPeriodeAktif = 0;
                if (!empty($itemsPeriode)) {
                    $tahunAktif = !empty($tahunData) ? (string)$tahunData : '';
                    foreach ($itemsPeriode as $p) {
                        if (!empty($tahunAktif) && trim((string)$p->nama_periode_ind) === trim((string)$tahunAktif)) {
                            $idPeriodeAktif = (int)$p->id;
                            break;
                        }
                    }
                    if (!$idPeriodeAktif) {
                        $idPeriodeAktif = (int)$itemsPeriode[0]->id;
                    }
                }
                foreach ($itemsBaris as $bIdx => $bItem) {
                    $tipe = strtolower(trim($bItem->tipe_baris ?? ''));
                    $lowerBaris = strtolower(trim($bItem->nama_baris_ind ?? ''));
                    if (!$tipe) {
                        if ($lowerBaris === 'jumlah' || $lowerBaris === 'total' || strpos($lowerBaris, 'jawa tengah') !== false) {
                            $tipe = 'total';
                        }
                        if (!$tipe) $tipe = 'data';
                    }
                    if ($isParentBaris($bIdx, $itemsBaris)) {
                        $tipe = 'kategori';
                    }

                    if ($tipe === 'kategori') {
                        $rowItems[] = [
                            'excel_row'  => $currR,
                            'id_baris'   => (int)$bItem->id,
                            'id_periode' => 0,
                            'tipe'       => 'kategori',
                            'nama'       => $bItem->nama_baris_ind ?? '',
                        ];
                        $currR++;
                    } elseif ($tipe === 'total') {
                        $hasRenderedTotalFallback = true;
                        foreach ($itemsPeriode as $p) {
                            $rowItems[] = [
                                'excel_row'  => $currR,
                                'id_baris'   => (int)$bItem->id,
                                'id_periode' => (int)$p->id,
                                'tipe'       => 'total',
                                'nama'       => ($bItem->nama_baris_ind ?? 'Jumlah') . ' (' . ($p->nama_periode_ind ?? '') . ')',
                            ];
                            $currR++;
                        }
                    } else {
                        $rowItems[] = [
                            'excel_row'  => $currR,
                            'id_baris'   => (int)$bItem->id,
                            'id_periode' => $idPeriodeAktif,
                            'tipe'       => $tipe,
                            'nama'       => $bItem->nama_baris_ind ?? '',
                        ];
                        $currR++;
                    }
                }
                if (!$hasRenderedTotalFallback && !empty($itemsPeriode)) {
                    foreach ($itemsPeriode as $p) {
                        $rowItems[] = [
                            'excel_row'  => $currR,
                            'id_baris'   => 0,
                            'id_periode' => (int)$p->id,
                            'tipe'       => 'total',
                            'nama'       => 'Jumlah (' . ($p->nama_periode_ind ?? '') . ')',
                        ];
                        $currR++;
                    }
                }
            } elseif (!in_array($posisi_hirarki, ['periode_baris', 'periode_baris_pisah'], true)) {
                $startR = (int)($metaPayload['data_start_row'] ?? 7);
                $currR  = $startR;
                foreach ($itemsBaris as $bIdx => $bItem) {
                    $tipe = strtolower(trim($bItem->tipe_baris ?? ''));
                    $lowerBaris = strtolower(trim($bItem->nama_baris_ind ?? ''));
                    if (!$tipe) {
                        if (
                            $lowerBaris === 'jumlah' || $lowerBaris === 'total' || 
                            strpos($lowerBaris, 'jawa tengah') !== false || 
                            strpos($lowerBaris, 'produk domestik regional bruto') !== false || 
                            $lowerBaris === 'pdrb' || 
                            strpos($lowerBaris, 'gross regional domestic product') !== false || 
                            $lowerBaris === 'grdp'
                        ) {
                            if (strpos($lowerBaris, 'curah hujan') === false && strpos($lowerBaris, 'hari hujan') === false) {
                                $tipe = 'total';
                            }
                        }
                        if (!$tipe) $tipe = 'data';
                    }
                    if ($isParentBaris($bIdx, $itemsBaris)) {
                        $tipe = 'kategori';
                    }

                    $level = (int)($bItem->level_indentasi ?? 0);
                    $hasChildren = false;
                    if ($level === 0) {
                        for ($j = $bIdx + 1; $j < count($itemsBaris); $j++) {
                            if ((int)($itemsBaris[$j]->level_indentasi ?? 0) > 0) {
                                $hasChildren = true;
                                break;
                            } else {
                                break;
                            }
                        }
                    }
                    if ($isBarisDuaKolom && $level === 0 && ($tipe === 'kategori' || $hasChildren)) {
                        continue;
                    }

                    $cfgTotal = $indikator->konfigurasi_total ?? 'default';
                    if ($tipe === 'total' && $cfgTotal === 'none') {
                        continue;
                    }

                    $rowItems[] = [
                        'excel_row' => $currR,
                        'id_baris'  => (int)$bItem->id,
                        'tipe'      => $tipe,
                        'nama'      => $bItem->nama_baris_ind ?? '',
                    ];
                    $currR++;
                }
            }
        }

        // =====================================================================
        // 7.5. VALIDASI INTEGRITAS STRUKTUR BARIS (ROW ANCHOR INTEGRITY CHECK)
        // Memastikan tidak ada baris yang disisipkan atau dihapus oleh pengguna
        // Setiap baris data dicocokkan dengan teks label wilayah/indikator di kolom A/B
        // =====================================================================
        $cleanAnchorStr = function(string $str): string {
            $str = mb_strtolower($str, 'UTF-8');
            $str = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $str);
            return trim(preg_replace('/\s+/', ' ', $str));
        };

        foreach ($rowItems as $rItem) {
            $rowIdx       = (int)($rItem['excel_row'] ?? 0);
            $expectedName = trim((string)($rItem['nama'] ?? ''));
            $rTipe        = $rItem['tipe'] ?? 'data';

            // Validasi difokuskan pada baris data aktual yang menampung sel angka
            if ($rowIdx <= 0 || empty($expectedName) || $rTipe === 'kategori') {
                continue;
            }

            $valA       = trim((string)$dataSheet->getCell("A{$rowIdx}")->getValue());
            $valB       = trim((string)$dataSheet->getCell("B{$rowIdx}")->getValue());
            $actualText = trim($valA . ' ' . $valB);

            $cExp    = $cleanAnchorStr($expectedName);
            $cActA   = $cleanAnchorStr($valA);
            $cActB   = $cleanAnchorStr($valB);
            $cActAll = $cleanAnchorStr($actualText);

            $isRowMatched = false;
            if ($cActAll === $cExp || $cActA === $cExp || $cActB === $cExp) {
                $isRowMatched = true;
            } elseif (!empty($cExp) && !empty($cActAll) && (strpos($cActAll, $cExp) !== false || strpos($cExp, $cActAll) !== false)) {
                $isRowMatched = true;
            } elseif (!empty($cExp) && !empty($cActA) && (strpos($cActA, $cExp) !== false || (mb_strlen($cActA) >= 3 && strpos($cExp, $cActA) !== false))) {
                $isRowMatched = true;
            } elseif (!empty($cExp) && !empty($cActB) && (strpos($cActB, $cExp) !== false || (mb_strlen($cActB) >= 3 && strpos($cExp, $cActB) !== false))) {
                $isRowMatched = true;
            }

            if (!$isRowMatched) {
                $ditemukan = !empty($actualText) ? "'{$actualText}'" : "(Baris Kosong)";
                throw new \Exception(
                    "Perubahan struktur template terdeteksi pada baris ke-{$rowIdx}! " .
                    "Diharapkan baris data untuk '{$expectedName}', namun ditemukan {$ditemukan}. " .
                    "Kemungkinan terdapat baris baru yang disisipkan atau dihapus. " .
                    "Pengunggahan ditolak demi mencegah pergeseran data. " .
                    "Mohon gunakan berkas template resmi tanpa menambah atau menghapus baris."
                );
            }
        }

        // =====================================================================
        // 7.6. VALIDASI INTEGRITAS STRUKTUR KOLOM (COLUMN ANCHOR INTEGRITY CHECK)
        // Memastikan tidak ada kolom yang disisipkan atau dihapus oleh pengguna
        // Setiap kolom data (leaf column) diverifikasi teks judul headernya
        // =====================================================================
        $firstDataRow = $dataStartRowExcel > 0 ? $dataStartRowExcel : (!empty($rowItems) ? (int)$rowItems[0]['excel_row'] : 7);
        $minHeaderRow = max(1, min($firstDataRow - 5, 7));

        // Petakan nilai sel header yang di-merge agar kolom anak (seperti Kolom E pada header bertingkat) ikut membaca label grup induknya
        $mergedHeaderMap = [];
        foreach ($dataSheet->getMergeCells() as $mergeRange) {
            [$rangeStart, $rangeEnd] = Coordinate::rangeBoundaries($mergeRange);
            $startCol = (int)$rangeStart[0];
            $startRow = (int)$rangeStart[1];
            $endCol   = (int)$rangeEnd[0];
            $endRow   = (int)$rangeEnd[1];

            if ($endRow < $minHeaderRow || $startRow >= $firstDataRow) {
                continue;
            }

            $topLeftVal = trim((string)$dataSheet->getCell(Coordinate::stringFromColumnIndex($startCol) . $startRow)->getValue());
            if ($topLeftVal === '') {
                continue;
            }

            $rFrom = max($minHeaderRow, $startRow);
            $rTo   = min($firstDataRow - 1, $endRow);
            for ($mr = $rFrom; $mr <= $rTo; $mr++) {
                for ($mc = $startCol; $mc <= $endCol; $mc++) {
                    $mergedHeaderMap[$mr][$mc] = $topLeftVal;
                }
            }
        }

        foreach ($leafColumns as $colItem) {
            $colLetter = trim((string)($colItem['excel_col'] ?? ''));
            if (empty($colLetter)) {
                continue;
            }
            $colIndex = Coordinate::columnIndexFromString($colLetter);

            // Kumpulkan calon teks label yang diharapkan untuk kolom ini
            $candidates = [];
            if (!empty($colItem['periode_ind']))     $candidates[] = trim((string)$colItem['periode_ind']);
            if (!empty($colItem['periode_en']))      $candidates[] = trim((string)$colItem['periode_en']);
            if (!empty($colItem['item_ind']))        $candidates[] = trim((string)$colItem['item_ind']);
            if (!empty($colItem['item_en']))         $candidates[] = trim((string)$colItem['item_en']);
            if (!empty($colItem['group_title_ind'])) $candidates[] = trim((string)$colItem['group_title_ind']);
            if (!empty($colItem['group_title_en']))  $candidates[] = trim((string)$colItem['group_title_en']);
            foreach (['item_ind', 'item_en'] as $itemKey) {
                if (!empty($colItem[$itemKey]) && strpos((string)$colItem[$itemKey], '||') !== false) {
                    $parts = array_values(array_filter(array_map('trim', explode('||', (string)$colItem[$itemKey])), fn($v) => $v !== ''));
                    if (!empty($parts)) {
                        $candidates[] = end($parts);
                    }
                }
            }

            // Jika tidak ada kandidat nama di metadata, lewati pemeriksaan spesifik
            if (empty($candidates)) {
                continue;
            }

            $primaryExpectedLabel = $candidates[0];

            // Baca seluruh teks di kolom ini pada rentang baris header (termasuk nilai dari sel ter-merge, tanpa baris nomor kolom)
            $headerTexts = [];
            for ($r = $minHeaderRow; $r < $firstDataRow; $r++) {
                $valCell = trim((string)$dataSheet->getCell("{$colLetter}{$r}")->getValue());
                if ($valCell === '' && isset($mergedHeaderMap[$r][$colIndex])) {
                    $valCell = $mergedHeaderMap[$r][$colIndex];
                }
                if ($valCell !== '' && !preg_match('/^\(\d+\)$/', $valCell)) {
                    $headerTexts[] = $valCell;
                }
            }
            $actualHeaderCombined = trim(implode(' ', $headerTexts));

            // Kasus 1: Kolom kosong total pada area header (seperti kolom kosong yang baru disisipkan oleh pengguna)
            if (empty($actualHeaderCombined)) {
                throw new \Exception(
                    "Perubahan struktur template terdeteksi pada Kolom {$colLetter}! " .
                    "Kolom ini kosong dan tidak memiliki judul header (diharapkan kolom untuk '{$primaryExpectedLabel}'). " .
                    "Terdeteksi adanya kolom baru yang disisipkan di berkas Excel. " .
                    "Pengunggahan ditolak demi mencegah pergeseran data. Mohon gunakan berkas template resmi tanpa menambah kolom."
                );
            }

            // Kasus 2: Periksa apakah teks header di kolom ini memuat salah satu kandidat nama yang diharapkan
            $cAct = $cleanAnchorStr($actualHeaderCombined);
            $isColMatched = false;

            foreach ($candidates as $cand) {
                $cExp = $cleanAnchorStr($cand);
                if (empty($cExp)) continue;

                if (strpos($cAct, $cExp) !== false || strpos($cExp, $cAct) !== false) {
                    $isColMatched = true;
                    break;
                }
            }

            if (!$isColMatched) {
                throw new \Exception(
                    "Perubahan struktur template terdeteksi pada Kolom {$colLetter}! " .
                    "Diharapkan kolom untuk '{$primaryExpectedLabel}', namun ditemukan header '{$actualHeaderCombined}'. " .
                    "Kemungkinan terdapat kolom yang disisipkan atau dihapus sehingga posisi kolom bergeser. " .
                    "Pengunggahan ditolak demi mencegah pergeseran data. Mohon gunakan berkas template resmi tanpa mengubah kolom."
                );
            }
        }

        // =====================================================================
        // 7.7. DETEKSI DATA KOLOM BERLEBIH (RIGHT-BOUNDARY OVERFLOW CHECK)
        // Memastikan tidak ada data di sebelah kanan kolom data resmi terakhir
        // =====================================================================
        if (!empty($leafColumns)) {
            $lastColMeta = end($leafColumns);
            $lastColLetter = $lastColMeta['excel_col'] ?? '';
            if (!empty($lastColLetter)) {
                $lastColIndex = Coordinate::columnIndexFromString($lastColLetter);
                $overflowColLetter = Coordinate::stringFromColumnIndex($lastColIndex + 1);

                $overflowFound = false;
                foreach ($rowItems as $rItem) {
                    $rIdx = (int)($rItem['excel_row'] ?? 0);
                    $rTipe = $rItem['tipe'] ?? 'data';
                    if ($rIdx <= 0 || $rTipe === 'kategori') continue;

                    $overVal = trim((string)$dataSheet->getCell("{$overflowColLetter}{$rIdx}")->getValue());
                    if ($overVal !== '') {
                        $overflowFound = true;
                        break;
                    }
                }

                if ($overflowFound) {
                    throw new \Exception(
                        "Perubahan struktur template terdeteksi! Ditemukan data pada Kolom {$overflowColLetter} " .
                        "yang berada di luar batas kolom template resmi (kolom data terakhir: {$lastColLetter}). " .
                        "Kemungkinan terdapat kolom baru yang disisipkan di sebelah kiri sehingga data bergeser ke kanan. " .
                        "Pengunggahan ditolak demi integritas data."
                    );
                }
            }
        }

        // 8. Ekstraksi Sel Data dari Lembar 'Data'
        $cellsToUpsert    = [];
        $totalCells       = 0;
        $filledCells      = 0;
        $emptyCells       = 0;
        $symbolCells      = 0;
        $skippedCatRows   = 0;
        $expectedDecimals = (int)($indikator->desimal ?? 0);

        foreach ($rowItems as $rItem) {
            $excelRow = (int)$rItem['excel_row'];
            $idBaris  = (int)($rItem['id_baris'] ?? ($rItem['item_id'] ?? 0));
            $tipe     = $rItem['tipe'] ?? 'data';

            // Lewati baris bertipe 'kategori' karena merupakan judul kelompok tanpa nilai data
            if ($tipe === 'kategori') {
                $skippedCatRows++;
                continue;
            }

            foreach ($leafColumns as $colItem) {
                $colLetter       = $colItem['excel_col'];
                $idKarakteristik = (int)($colItem['item_id'] ?? 0);
                $idPeriode       = (int)($rItem['id_periode'] ?? ($rItem['periode_id'] ?? ($colItem['periode_id'] ?? 0)));

                $cellCoord = "{$colLetter}{$excelRow}";
                $cell = $dataSheet->getCell($cellCoord);

                // Dapatkan nilai sel (jika berupa formula, ambil nilai hasil perhitungannya)
                $rawVal = null;
                $formattedVal = '';
                if ($cell) {
                    try {
                        $rawVal = $cell->getCalculatedValue();
                    } catch (\Throwable $e) {
                        $rawVal = $cell->getValue();
                    }
                    try {
                        $formattedVal = (string)$cell->getFormattedValue();
                    } catch (\Throwable $e) {
                        $formattedVal = '';
                    }

                    // Deteksi cerdas sel berformat waktu bawaan Excel (mis. 05:23:46 yang disimpan sebagai serial waktu float)
                    if (\PhpOffice\PhpSpreadsheet\Shared\Date::isDateTime($cell)) {
                        try {
                            $dtObj = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($rawVal);
                            $timeCandidate = $dtObj->format('H:i:s');
                            // Jika nilai < 1.0 (waktu murni dalam satu hari) atau formattedVal cocok format waktu
                            if ((is_numeric($rawVal) && (float)$rawVal < 1.0) || preg_match('/^([0-1]?[0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$/', trim($formattedVal))) {
                                $rawVal = (!empty($formattedVal) && preg_match('/^([0-1]?[0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$/', trim($formattedVal)))
                                    ? trim($formattedVal)
                                    : $timeCandidate;
                            }
                        } catch (\Throwable $e) {
                            if (!empty($formattedVal) && preg_match('/^([0-1]?[0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$/', trim($formattedVal))) {
                                $rawVal = trim($formattedVal);
                            }
                        }
                    }
                }

                $sanitized = $this->sanitizeValue($rawVal, $expectedDecimals);
                $totalCells++;

                // Ekstraksi jumlah desimal asli sel Excel (selaras DECIMAL(20,4), bebas artefak float General)
                $numDecimals = null;
                if ($sanitized['nilai'] !== null) {
                    $formatCode = trim((string)$cell->getStyle()->getNumberFormat()->getFormatCode());
                    $posFormat  = explode(';', $formatCode)[0] ?? '';
                    if ($posFormat !== '' && strcasecmp($posFormat, 'General') !== 0 && preg_match('/\.(0+)/', $posFormat, $mFmt)) {
                        $numDecimals = min(4, strlen($mFmt[1]));
                    } else {
                        $cleanValStr = number_format(round((float)$sanitized['nilai'], 4), 4, '.', '');
                        $decPart     = explode('.', $cleanValStr)[1] ?? '';
                        $numDecimals = strlen(rtrim($decPart, '0'));
                    }
                }

                if ($sanitized['nilai'] !== null || $sanitized['simbol'] !== null) {
                    $filledCells++;
                    if ($sanitized['simbol'] !== null && $sanitized['nilai'] === null) {
                        $symbolCells++;
                    }
                } else {
                    $emptyCells++;
                }

                $cellsToUpsert[] = [
                    'id_baris_item'         => $idBaris,
                    'id_karakteristik_item' => $idKarakteristik,
                    'id_periode_item'       => $idPeriode,
                    'nilai'                 => $sanitized['nilai'],
                    'simbol'                => $sanitized['simbol'],
                    'tahun_data'            => (int)$tahunData,
                    'jumlah_desimal'        => $numDecimals,
                ];
            }
        }

        return [
            'status'            => 'success',
            'id_tahun_tabel'    => $expectedIdTahunTabel,
            'id_indikator'      => (int)$indikator->id,
            'tahun_data'        => (int)$tahunData,
            'total_cells'       => $totalCells,
            'filled_cells'      => $filledCells,
            'empty_cells'       => $emptyCells,
            'symbol_cells'      => $symbolCells,
            'skipped_cat_rows'  => $skippedCatRows,
            'cells_data'        => $cellsToUpsert,
        ];
        } finally {
            if ($spreadsheet instanceof Spreadsheet) {
                $spreadsheet->disconnectWorksheets();
            }
            unset($spreadsheet);
        }
    }

    /**
     * Sanitasi dan pemisahan nilai sel antara angka desimal dan simbol statistik BPS
     * 
     * @param mixed $rawValue
     * @param int $expectedDecimals Konfigurasi desimal indikator tabel (jika ada)
     * @return array ['nilai' => float|null, 'simbol' => string|null]
     */
    protected function sanitizeValue($rawValue, int $expectedDecimals = 0): array
    {
        if ($rawValue === null || $rawValue === '') {
            return ['nilai' => null, 'simbol' => null];
        }

        // Jika sudah berupa float / int dari PhpSpreadsheet
        if (is_numeric($rawValue)) {
            return [
                'nilai'  => (float)$rawValue,
                'simbol' => null
            ];
        }

        $str = trim((string)$rawValue);
        $str = str_replace("\xc2\xa0", ' ', $str); // Non-breaking space
        $str = trim($str);
        if ($str === '') {
            return ['nilai' => null, 'simbol' => null];
        }

        // Deteksi Simbol Statistik Resmi BPS
        // '-' atau '–' (En Dash) atau '—' (Em Dash) atau '−': Tidak ada data / strip
        if ($str === '-' || $str === '–' || $str === '—' || $str === '−') {
            return ['nilai' => null, 'simbol' => '-'];
        }

        // 'NA' / 'N/A': Data belum tersedia
        if (strcasecmp($str, 'NA') === 0 || strcasecmp($str, 'N/A') === 0) {
            return ['nilai' => null, 'simbol' => 'NA'];
        }

        // '...' / '…': Data belum/tidak dapat ditampilkan
        if ($str === '...' || $str === '…') {
            return ['nilai' => null, 'simbol' => '...'];
        }

        // Deteksi Cerdas Format Waktu (HH:mm:ss atau H:mm:ss atau HH:mm) e.g. "05:23:46"
        if (preg_match('/^([0-1]?[0-9]|2[0-3]):([0-5][0-9])(?::([0-5][0-9]))?$/', $str, $mTime)) {
            $hh = str_pad($mTime[1], 2, '0', STR_PAD_LEFT);
            $mm = $mTime[2];
            $ss = isset($mTime[3]) ? str_pad($mTime[3], 2, '0', STR_PAD_LEFT) : '00';
            return [
                'nilai'  => null,
                'simbol' => "{$hh}:{$mm}:{$ss}"
            ];
        }

        // Deteksi Format Waktu dengan simbol catatan statistik e.g. "05:23:46*" atau "05:23:46e"
        if (preg_match('/^([0-1]?[0-9]|2[0-3]):([0-5][0-9])(?::([0-5][0-9]))?\s*([\*e])$/i', $str, $mTimeSym)) {
            $hh = str_pad($mTimeSym[1], 2, '0', STR_PAD_LEFT);
            $mm = $mTimeSym[2];
            $ss = isset($mTimeSym[3]) ? str_pad($mTimeSym[3], 2, '0', STR_PAD_LEFT) : '00';
            $sym = $mTimeSym[4];
            return [
                'nilai'  => null,
                'simbol' => "{$hh}:{$mm}:{$ss}{$sym}"
            ];
        }

        // Toleransi format waktu notasi titik khas Indonesia (HH.mm.ss) e.g. "05.23.46" atau "01.09.06"
        if (preg_match('/^([0-1]?[0-9]|2[0-3])\.([0-5][0-9])\.([0-5][0-9])$/', $str, $mTimeDot)) {
            $hh = str_pad($mTimeDot[1], 2, '0', STR_PAD_LEFT);
            return [
                'nilai'  => null,
                'simbol' => "{$hh}:{$mTimeDot[2]}:{$mTimeDot[3]}"
            ];
        }

        // Teks dengan angka estimasi e.g. "125e" atau "e125"
        if (preg_match('/^(\d+(?:[.,]\d+)?)\s*e$/i', $str, $m) || preg_match('/^e\s*(\d+(?:[.,]\d+)?)$/i', $str, $m)) {
            $numRes = $this->sanitizeValue($m[1], $expectedDecimals);
            return ['nilai' => $numRes['nilai'], 'simbol' => 'e'];
        }

        // Teks dengan angka sementara e.g. "125*" atau "*125"
        if (preg_match('/^(\d+(?:[.,]\d+)?)\s*\*$/', $str, $m) || preg_match('/^\*\s*(\d+(?:[.,]\d+)?)$/', $str, $m)) {
            $numRes = $this->sanitizeValue($m[1], $expectedDecimals);
            return ['nilai' => $numRes['nilai'], 'simbol' => '*'];
        }

        // Simbol persentase misalnya "6.77%" atau "12.5%"
        // Pertahankan sebagai simbol persentase agar tampil persis dengan simbolnya
        if (preg_match('/^[0-9.,]+\s*%$/', $str)) {
            return [
                'nilai'  => null,
                'simbol' => substr($str, 0, 10)
            ];
        }

        // Bersihkan spasi di dalam angka
        $cleaned = preg_replace('/\s+/', '', $str);

        // Normalisasi format desimal & ribuan (US vs Indonesia/Eropa)
        $hasComma = (strpos($cleaned, ',') !== false);
        $hasDot   = (strpos($cleaned, '.') !== false);

        if ($hasComma && $hasDot) {
            $lastComma = strrpos($cleaned, ',');
            $lastDot   = strrpos($cleaned, '.');

            if ($lastDot > $lastComma) {
                // Format US: koma adalah ribuan, titik adalah desimal (misal: "2,325.173" atau "1,234,567.89")
                $cleaned = str_replace(',', '', $cleaned);
            } else {
                // Format Indonesia: titik adalah ribuan, koma adalah desimal (misal: "2.325,173" atau "1.234.567,89")
                $cleaned = str_replace('.', '', $cleaned);
                $cleaned = str_replace(',', '.', $cleaned);
            }
        } elseif ($hasComma) {
            // Hanya ada koma
            $commaCount = substr_count($cleaned, ',');
            if ($commaCount > 1) {
                // Lebih dari 1 koma: ribuan US tanpa desimal (misal: "1,234,567")
                $cleaned = str_replace(',', '', $cleaned);
            } else {
                // 1 koma: jika tabel integer murni ($expectedDecimals === 0) dan cocok pola 3 digit ribuan: "1,500" -> 1500
                if ($expectedDecimals === 0 && preg_match('/^-?\d{1,3},\d{3}$/', $cleaned)) {
                    $cleaned = str_replace(',', '', $cleaned);
                } else {
                    // Desimal Indonesia: "12,5" -> 12.5 atau "1500,685" -> 1500.685
                    $cleaned = str_replace(',', '.', $cleaned);
                }
            }
        } elseif ($hasDot) {
            // Hanya ada titik
            $dotCount = substr_count($cleaned, '.');
            if ($dotCount > 1) {
                // Lebih dari 1 titik: ribuan Indonesia (misal: "1.234.567")
                $cleaned = str_replace('.', '', $cleaned);
            } else {
                // 1 titik: jika tabel integer murni ($expectedDecimals === 0) dan cocok pola 3 digit ribuan: "1.500" -> 1500
                if ($expectedDecimals === 0 && preg_match('/^-?\d{1,3}\.\d{3}$/', $cleaned)) {
                    $cleaned = str_replace('.', '', $cleaned);
                } else {
                    // Desimal standar (misal: "805.757", "6.77", "3.50") -> jangan buang titik!
                }
            }
        }

        if (is_numeric($cleaned)) {
            return [
                'nilai'  => (float)$cleaned,
                'simbol' => null
            ];
        }

        // Jika bukan angka, simpan sebagai simbol teks / satuan kustom (maks 100 char sesuai skema t_nilai_dinamis.simbol)
        return [
            'nilai'  => null,
            'simbol' => mb_substr($str, 0, 100)
        ];
    }
}
