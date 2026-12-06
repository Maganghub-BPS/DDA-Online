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
    <!-- Body tanpa scroll luar; hanya area matriks tabel yang di-scroll -->
    <div class="modal-body px-4 py-3 d-flex flex-column" style="overflow: hidden; flex: 1 1 auto; min-height: 0;">
        <!-- Baris Info Berkas & Ringkasan Metrik Kompak -->
        <div class="p-3 mb-2 rounded-3 border d-flex flex-wrap align-items-center justify-content-between gap-2 flex-shrink-0" style="background: #f8fafc; border-color: #e2e8f0 !important;">
            <div class="min-w-0">
                <div class="fw-bold text-dark" style="font-size: 0.92rem; line-height: 1.35;">
                    <?= esc($tabel->judul_ind); ?>
                </div>
                <div class="text-secondary mt-1" style="font-size: 0.76rem;">
                    <span>Berkas: <strong class="text-dark"><?= esc($file_name); ?></strong> (<?= $formattedSize; ?>)</span>
                    <span class="mx-1">&middot;</span>
                    <span>Data Tahun: <strong class="text-dark"><?= esc($tahun_data); ?></strong></span>
                    <?php if (!empty($indikator->satuan)): ?>
                        <span class="mx-1">&middot;</span>
                        <span>Satuan: <strong class="text-dark"><?= esc($indikator->satuan); ?></strong></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                <span class="d-inline-flex align-items-center gap-1 bg-white text-dark border px-2 py-1 rounded-2 fw-semibold" style="font-size: 0.8rem; border-color: #cbd5e1 !important;">
                    Total: <strong><?= number_format($summary['total_cells'] ?? 0, 0, ',', '.'); ?></strong>
                </span>
                <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-2 fw-semibold" style="font-size: 0.8rem; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;">
                    Terisi: <strong><?= number_format($summary['filled_cells'] ?? 0, 0, ',', '.'); ?></strong>
                </span>
                <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-2 fw-semibold" style="font-size: 0.8rem; <?= ((int)($summary['empty_cells'] ?? 0) > 0) ? 'background: #fffbeb; color: #b45309; border: 1px solid #fde68a;' : 'background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1;'; ?>">
                    Kosong: <strong><?= number_format($summary['empty_cells'] ?? 0, 0, ',', '.'); ?></strong>
                </span>
                <?php if (!empty($hasExistingData) && (int)($summary['modified_cells'] ?? 0) > 0): ?>
                    <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-2 fw-semibold" style="font-size: 0.8rem; background: #fefce8; color: #854d0e; border: 1px solid #fde047;">
                        Diubah: <strong><?= (int)$summary['modified_cells']; ?></strong>
                    </span>
                <?php endif; ?>
                <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-2 fw-semibold" style="font-size: 0.8rem; background: #eef4fb; color: #154679; border: 1px solid #c9dcf0;">
                    <i class="bi bi-check-circle-fill"></i> Struktur sesuai
                </span>
            </div>
        </div>

    <?php if (!empty($hasExistingData) && (int)($summary['modified_cells'] ?? 0) > 0): ?>
        <div class="alert alert-warning d-flex align-items-center gap-2 mb-3 py-2 px-3 border-0 rounded-3 shadow-xs" style="background: #fefce8; color: #854d0e; border: 1px solid #fde047 !important; font-size: 0.85rem;">
            <i class="bi bi-pencil-square fs-5 flex-shrink-0 text-warning"></i>
            <div>
                <strong>Mode Pemutakhiran Data:</strong> Terdeteksi <strong><?= number_format($summary['modified_cells'], 0, ',', '.'); ?> sel nilai diubah</strong> dari data database sebelumnya (disorot warna kuning).
            </div>
        </div>
    <?php elseif (!empty($hasExistingData) && (int)($summary['modified_cells'] ?? 0) === 0 && (int)($summary['filled_cells'] ?? 0) > 0): ?>
        <div class="alert alert-info d-flex align-items-center gap-2 mb-3 py-2 px-3 border-0 rounded-3 shadow-xs" style="background: #f0f9ff; color: #0369a1; border: 1px solid #bae6fd !important; font-size: 0.85rem;">
            <i class="bi bi-info-circle-fill fs-5 flex-shrink-0 text-info"></i>
            <div>
                <strong>Informasi:</strong> Seluruh nilai pada berkas ini identik (sama persis) dengan data yang telah tersimpan di database. Tidak ada nilai yang berubah.
            </div>
        </div>
    <?php endif; ?>

    <?php if ((int)($summary['filled_cells'] ?? 0) === 0): ?>
        <div class="alert alert-warning d-flex align-items-center gap-2 mb-3 py-2 px-3 border-0 rounded-3 shadow-xs" style="background: #fffbeb; color: #b45309; border: 1px solid #fde68a !important; font-size: 0.85rem;">
            <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0 text-warning"></i>
            <div>
                <strong>Seluruh sel data masih kosong (0 sel terisi).</strong> Berkas ini belum berisi angka. Silakan isi data terlebih dahulu pada kolom data berkas template Excel sebelum menyimpan ke database.
            </div>
        </div>
    <?php endif; ?>

    <!-- Kontainer Matriks Tabel dengan Sticky Header & Sticky Kolom (satu-satunya area scroll) -->
    <div class="preview-matrix-scroll-wrapper mb-2" style="flex: 1 1 auto; min-height: 160px; overflow: auto; border: 1px solid #dee2e6; border-radius: 8px; background: #ffffff;">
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

    <!-- Keterangan Pewarnaan Sel -->
    <div class="d-flex flex-wrap align-items-center gap-3 px-1 mb-0 flex-shrink-0" style="font-size: 0.78rem;">
        <span class="text-secondary fw-semibold">Keterangan:</span>
        <span class="d-inline-flex align-items-center gap-2 text-secondary">
            <span style="display: inline-block; width: 13px; height: 13px; background: #dcfce7; border: 1.5px solid #86efac; border-radius: 3px;"></span>
            <span>Diisi</span>
        </span>
        <span class="d-inline-flex align-items-center gap-2 text-secondary">
            <span style="display: inline-block; width: 13px; height: 13px; background: #f8fafc; border: 1.5px solid #cbd5e1; border-radius: 3px;"></span>
            <span>Kosong (&mdash;)</span>
        </span>
        <?php if (!empty($hasExistingData)): ?>
            <span class="d-inline-flex align-items-center gap-2 text-secondary">
                <span style="display: inline-block; width: 13px; height: 13px; background: #fef3c7; border: 1.5px solid #f59e0b; border-radius: 3px;"></span>
                <span>Diubah</span>
            </span>
            <span class="d-inline-flex align-items-center gap-2 text-secondary">
                <span style="display: inline-block; width: 13px; height: 13px; background: #ffffff; border: 1.5px solid #cbd5e1; border-radius: 3px;"></span>
                <span>Tetap</span>
            </span>
        <?php endif; ?>
    </div>
    </div>

    <!-- Action Buttons (Sticky Footer) -->
    <div class="modal-footer bg-white border-top px-4 py-3 justify-content-between flex-shrink-0" style="border-color: #e2e8f0 !important;">
        <button type="button" class="btn btn-light btn-sm border px-3 py-2 fw-semibold text-secondary shadow-none" style="border-radius: 8px;" id="btnPreviewBackToFile">
            <i class="bi bi-arrow-left me-1"></i> Ganti Berkas
        </button>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-light btn-sm border px-3 py-2 fw-semibold text-secondary shadow-none" style="border-radius: 8px;" data-bs-dismiss="modal">
                Batal
            </button>
            <button type="button" class="btn btn-sm text-white px-4 py-2 fw-semibold shadow-none" id="btnPreviewConfirmCommit" data-token="<?= esc($upload_token); ?>" <?= ((int)($summary['filled_cells'] ?? 0) === 0) ? 'disabled style="background: #94a3b8; border-radius: 8px; cursor: not-allowed;" title="Tidak ada sel terisi untuk disimpan"' : 'style="background: #154679; border-radius: 8px;"'; ?>>
                <i class="bi bi-check2-circle me-1"></i> Simpan Data
            </button>
        </div>
    </div>
</div>
