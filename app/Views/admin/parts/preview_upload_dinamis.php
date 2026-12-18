<?php
/**
 * PARTIAL VIEW: PRATINJAU IMPOR DATA TABEL DINAMIS (preview_upload_dinamis.php)
 * Menampilkan ringkasan 3 metrik esensial dan matriks tabel interaktif sebelum data dikomit ke database.
 * Bersih, formal, dan bebas dari ikon dekoratif yang tidak perlu.
 */

$formattedSize = ($file_size > 1048576) 
    ? number_format($file_size / 1048576, 2, ',', '.') . ' MB' 
    : number_format($file_size / 1024, 1, ',', '.') . ' KB';
?>

<div class="preview-upload-dinamis-wrapper d-flex flex-column flex-grow-1" style="min-height: 0; overflow: hidden;">
    <style>
        /* ==========================================================================
           STYLING PRATINJAU TABEL UPLOAD DINAMIS
           Mengadopsi format minimalis, bersih & elegan dari Preview Konfigurasi Tabel
           ========================================================================== */
        .preview-matrix-scroll-wrapper {
            background: #ffffff !important;
            border: 1px solid #dee2e6 !important;
            border-radius: 8px !important;
        }

        .preview-matrix-scroll-wrapper table,
        .preview-matrix-scroll-wrapper .main-table,
        .preview-matrix-scroll-wrapper .table {
            font-size: 11px !important;
            width: 100% !important;
            border-collapse: collapse !important;
            background: #ffffff !important;
            margin-bottom: 0 !important;
            border: 1px solid #dee2e6 !important;
        }

        .preview-matrix-scroll-wrapper th,
        .preview-matrix-scroll-wrapper td {
            padding: 5px 8px !important;
            font-size: 11px !important;
            border: 1px solid #dee2e6 !important;
            vertical-align: middle !important;
        }

        /* THEAD HEADER: Bersih berlatar putih, teks gelap, border halus (Bukan Orange/Biru) */
        .preview-matrix-scroll-wrapper thead {
            background: #ffffff !important;
        }

        .preview-matrix-scroll-wrapper thead th {
            position: sticky;
            top: 0;
            z-index: 15;
            background: #ffffff !important;
            color: #212529 !important;
            font-weight: 700 !important;
            text-align: center !important;
            border: 1px solid #dee2e6 !important;
            box-shadow: none !important;
        }

        .preview-matrix-scroll-wrapper thead th div {
            color: #212529 !important;
            font-weight: 700 !important;
        }

        .preview-matrix-scroll-wrapper thead th i,
        .preview-matrix-scroll-wrapper thead th small,
        .preview-matrix-scroll-wrapper thead th .header-subtitle {
            color: #6c757d !important;
            font-size: 9.5px !important;
            font-weight: normal !important;
            font-style: italic !important;
            opacity: 1 !important;
        }

        /* BARIS NOMOR URUT KOLOM: (1), (2), (3)... Latar Putih & Teks Abu-abu */
        .preview-matrix-scroll-wrapper thead tr.num-row th {
            background: #ffffff !important;
            color: #6c757d !important;
            font-weight: normal !important;
            border: 1px solid #dee2e6 !important;
            font-size: 9.5px !important;
            padding: 3px 6px !important;
        }

        /* KOLOM STICKY KIRI: Wilayah & Nomor */
        .preview-matrix-scroll-wrapper table thead th.col-nomor,
        .preview-matrix-scroll-wrapper table thead th.col-wilayah {
            position: sticky;
            left: 0;
            z-index: 25;
            background-color: #ffffff !important;
            color: #212529 !important;
            border: 1px solid #dee2e6 !important;
        }

        .preview-matrix-scroll-wrapper table tbody td.col-nomor,
        .preview-matrix-scroll-wrapper table tbody td.col-wilayah {
            position: sticky;
            left: 0;
            z-index: 10;
            background-color: #ffffff !important;
            color: #212529 !important;
            border: 1px solid #dee2e6 !important;
            box-shadow: 1px 0 0 #dee2e6;
        }

        /* BARIS KATEGORI (misal: Kabupaten / Regency) */
        .preview-matrix-scroll-wrapper .category-row td,
        .preview-matrix-scroll-wrapper tr.category-row td {
            background: #f8fafc !important;
            color: #334155 !important;
            font-weight: bold !important;
            border: 1px solid #dee2e6 !important;
            padding: 6px 10px !important;
        }

        /* BARIS TOTAL / GRAND TOTAL */
        .preview-matrix-scroll-wrapper .grand-total-row td,
        .preview-matrix-scroll-wrapper tr.total-row td {
            background: #f8fafc !important;
            color: #212529 !important;
            font-weight: bold !important;
            border: 1px solid #dee2e6 !important;
        }
        .preview-matrix-scroll-wrapper tr.total-row td.col-wilayah {
            background: #f8fafc !important;
            color: #212529 !important;
        }

        /* ==========================================================================
           PEWARNAAN STATUS SEL DATA (HIJAU, ABU-ABU, KUNING)
           ========================================================================== */
        /* Sel Terisi Data Baru (Hijau Muda Segar) */
        .preview-matrix-scroll-wrapper tbody td.cell-filled-new {
            background-color: #dcfce7 !important;
            color: #15803d !important;
            font-weight: 600 !important;
            border: 1px solid #bbf7d0 !important;
        }

        /* Sel Berubah Nilai (Kuning dengan Border Amber) */
        .preview-matrix-scroll-wrapper tbody td.cell-modified {
            background-color: #fef3c7 !important;
            color: #92400e !important;
            font-weight: 700 !important;
            border: 1.5px solid #f59e0b !important;
        }

        /* Sel Kosong / Tidak Diisi (Abu-abu Lembut) */
        .preview-matrix-scroll-wrapper tbody td.cell-empty {
            background-color: #f8fafc !important;
            color: #94a3b8 !important;
            border: 1px solid #dee2e6 !important;
            text-align: center !important;
        }

        /* Sel Tetap / Nilai Sama dengan Database (Putih) */
        .preview-matrix-scroll-wrapper tbody td.cell-same {
            background-color: #ffffff !important;
            color: #334155 !important;
            border: 1px solid #dee2e6 !important;
        }

        .preview-matrix-scroll-wrapper .table-responsive-dda {
            border: none !important;
            border-radius: 0 !important;
            margin-bottom: 0 !important;
            background: #ffffff !important;
        }
    </style>
    <?php
        $metaParts = [
            'Berkas: ' . $file_name . ' (' . $formattedSize . ')',
            'Data Tahun: ' . $tahun_data,
        ];
        if (!empty($indikator->satuan)) {
            $metaParts[] = 'Satuan: ' . $indikator->satuan;
        }
        $previewMetaText = implode(' · ', $metaParts);
        $totalCells    = (int)($summary['total_cells'] ?? 0);
        $filledCells   = (int)($summary['filled_cells'] ?? 0);
        $emptyCells    = (int)($summary['empty_cells'] ?? 0);
        $modifiedCells = (int)($summary['modified_cells'] ?? 0);
    ?>

    <!-- Strip Ringkasan & Legenda 1 Baris (tanpa badge bertumpuk & tanpa banner redundan) -->
    <div class="px-4 py-2 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2 flex-shrink-0"
         style="background: #f8fafc; border-color: #e2e8f0 !important; font-size: 0.8rem;"
         data-preview-title="<?= esc($tabel->judul_ind, 'attr'); ?>"
         data-preview-meta="<?= esc($previewMetaText, 'attr'); ?>">
        <div class="d-flex flex-wrap align-items-center gap-2 text-secondary">
            <span><strong class="text-dark"><?= number_format($filledCells, 0, ',', '.'); ?></strong> / <?= number_format($totalCells, 0, ',', '.'); ?> sel terisi</span>
            <span class="text-black-50">&middot;</span>
            <span><?= number_format($emptyCells, 0, ',', '.'); ?> kosong</span>
            <?php if (!empty($hasExistingData) && $modifiedCells > 0): ?>
                <span class="text-black-50">&middot;</span>
                <span class="d-inline-flex align-items-center gap-1 fw-semibold" style="color: #92400e;">
                    <span style="width: 7px; height: 7px; border-radius: 50%; background: #f59e0b; display: inline-block;"></span>
                    <?= number_format($modifiedCells, 0, ',', '.'); ?> nilai diubah dari database
                </span>
            <?php elseif (!empty($hasExistingData) && $modifiedCells === 0 && $filledCells > 0): ?>
                <span class="text-black-50">&middot;</span>
                <span style="color: #0369a1;">Semua nilai sama dengan database</span>
            <?php endif; ?>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-3 text-secondary" style="font-size: 0.76rem;">
            <span class="d-inline-flex align-items-center gap-1">
                <span style="display: inline-block; width: 11px; height: 11px; background: #dcfce7; border: 1px solid #86efac; border-radius: 2px;"></span>
                <span>Diisi</span>
            </span>
            <?php if (!empty($hasExistingData)): ?>
                <span class="d-inline-flex align-items-center gap-1">
                    <span style="display: inline-block; width: 11px; height: 11px; background: #fef3c7; border: 1px solid #f59e0b; border-radius: 2px;"></span>
                    <span>Diubah</span>
                </span>
            <?php endif; ?>
            <span class="d-inline-flex align-items-center gap-1">
                <span style="display: inline-block; width: 11px; height: 11px; background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 2px;"></span>
                <span>Kosong (&mdash;)</span>
            </span>
            <?php if (!empty($hasExistingData)): ?>
                <span class="d-inline-flex align-items-center gap-1">
                    <span style="display: inline-block; width: 11px; height: 11px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 2px;"></span>
                    <span>Tetap</span>
                </span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Body tanpa scroll luar; hanya area matriks tabel yang di-scroll -->
    <div class="modal-body px-4 py-3 d-flex flex-column" style="overflow: hidden; flex: 1 1 auto; min-height: 0;">
        <?php if ($filledCells === 0): ?>
            <div class="alert alert-warning d-flex align-items-center gap-2 mb-2 py-2 px-3 border-0 rounded-2 flex-shrink-0" style="background: #fffbeb; color: #b45309; border: 1px solid #fde68a !important; font-size: 0.82rem;">
                <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
                <div>
                    <strong>Belum ada angka terisi (0 sel).</strong> Lengkapi data pada template Excel terlebih dahulu sebelum menyimpan.
                </div>
            </div>
        <?php endif; ?>

        <!-- Kontainer Matriks Tabel dengan Sticky Header & Sticky Kolom (satu-satunya area scroll) -->
        <div class="preview-matrix-scroll-wrapper" style="flex: 1 1 auto; min-height: 220px; overflow: auto; border: 1px solid #cbd5e1; border-radius: 8px; background: #ffffff;">
            <?= view('admin/parts/table_matrix_dinamis', [
                'tabel'             => $tabel,
                'indikator'         => $indikator,
                'structureKolom'    => $structureKolom,
                'itemsKolom'        => $itemsKolom,
                'itemsBaris'        => $itemsBaris,
                'kelompokBaris'     => $kelompokBaris,
                'itemsPeriode'      => $itemsPeriode,
                'kelompokPeriode'   => $kelompokPeriode,
                'nilaiMap'          => $nilaiMap,
                'available_years'   => [$tahun_data],
                'selected_years'    => [$tahun_data],
                'config_tampilan'   => $config_tampilan ?? [],
                'is_admin'          => false,
                'isImportPreview'   => true,
                'isPreview'         => true,
                'hasExistingData'   => !empty($hasExistingData),
                'matrix_dom_id'     => 'preview-dinamis-matrix-table',
            ]); ?>
        </div>
    </div>

    <!-- Action Buttons (Sticky Footer) -->
    <div class="modal-footer bg-white border-top px-4 py-2 justify-content-between flex-shrink-0" style="border-color: #e2e8f0 !important;">
        <button type="button" class="btn btn-light btn-sm border px-3 py-2 fw-semibold text-secondary shadow-none" style="border-radius: 7px;" id="btnPreviewBackToFile">
            <i class="bi bi-arrow-left me-1"></i> Ganti Berkas
        </button>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-light btn-sm border px-3 py-2 fw-semibold text-secondary shadow-none" style="border-radius: 7px;" data-bs-dismiss="modal">
                Batal
            </button>
            <button type="button" class="btn btn-sm text-white px-4 py-2 fw-semibold shadow-none" id="btnPreviewConfirmCommit" data-token="<?= esc($upload_token); ?>" <?= ($filledCells === 0) ? 'disabled style="background: #94a3b8; border-radius: 7px; cursor: not-allowed;" title="Tidak ada sel terisi untuk disimpan"' : 'style="background: #154679; border-radius: 7px;"'; ?>>
                Simpan Data
            </button>
        </div>
    </div>
</div>
