<?php
/**
 * VIEW: VIEWER TABEL DINAMIS PUBLIKASI RESMI BPS (v_tabel_dinamis.php)
 * Didesain 100% selaras dengan tampilan View API (v_portal_tabel.php):
 * 1. Toolbar Modern: Tombol KEMBALI, filter TAHUN, KONFIGURASI, dan tombol EXPORT EXCEL Biru Navy BPS (#154679).
 * 2. Header Table Klasik BPS: Kotak nomor tabel terpisah garis vertikal dengan judul dwibahasa (Ind/En).
 * 3. Matriks Navy Resmi BPS: Header tabel biru navy (#154679) dengan teks putih, dan baris nomor kolom navy senada.
 * 4. Pemisah Wilayah: Banner pembatas Kabupaten / Regency dan Kota / Municipality berlatar #fff1e6 dengan border oranye.
 * 5. Baris Selang-Seling: Tampilan lembut bergantian (#fff dan #fff4eb), nilai kosong standar strip ('–').
 * 6. Catatan & Sumber Standar DDA BPS.
 */

// Siapkan Back URL dengan Smart Fallback ke Instansi Tabel
$id_unitkerja = $tabel->id_unitkerja ?? 0;
$smartFallback = !empty($id_unitkerja) ? base_url('admin/dda/view_tabel?id=' . $id_unitkerja) : base_url('admin/dda');

$back_url = $back_url ?? $smartFallback;
if (empty($back_url) && isset($_SERVER['HTTP_REFERER'])) {
    $referer = $_SERVER['HTTP_REFERER'];
    if (strpos($referer, 'view_tabel_dinamis') === false && strpos($referer, base_url()) !== false) {
        $back_url = $referer;
    }
}

// Ekstraksi Nomor Tabel & Judul Bersih
$no_tabel = $tabel->no_tabel ?? '';
if (empty($no_tabel) && preg_match('/^(\d+(?:\.\d+)+(?:[a-zA-Z])?)\s+(.*)$/u', $tabel->judul_ind, $m_num)) {
    $no_tabel = $m_num[1];
}
if (empty($no_tabel)) {
    $no_tabel = '1.1.1';
}

$cleanJudulInd = format_judul_tabel($tabel->judul_ind, $tabel->periode_id ?? $tabel->periode ?? '');
if (!empty($no_tabel)) {
    $cleanJudulInd = preg_replace('/^' . preg_quote($no_tabel, '/') . '\s*/u', '', $cleanJudulInd);
}

$cleanJudulEn = format_judul_tabel($tabel->judul_en ?: $tabel->judul_ind, $tabel->periode_en ?? $tabel->periode_id ?? $tabel->periode ?? '');
if (!empty($no_tabel)) {
    $cleanJudulEn = preg_replace('/^' . preg_quote($no_tabel, '/') . '\s*/u', '', $cleanJudulEn);
}

// Format Judul Kolom Baris Dinamis
$titleBarisInd = !empty($kelompokBaris->judul_baris_ind) ? $kelompokBaris->judul_baris_ind : ($kelompokBaris->nama_kelompok_ind ?? 'Kabupaten/Kota');
$cleanTitleInd = preg_replace('/^\d+\s+/', '', $titleBarisInd);
$titleBarisEn  = !empty($kelompokBaris->judul_baris_en) ? $kelompokBaris->judul_baris_en : ($kelompokBaris->nama_kelompok_en ?? '');

// Deteksi Multi-Kolom Baris (format pemisah '||')
$isMultiBaris = (strpos($cleanTitleInd, '||') !== false);
if (!$isMultiBaris && !empty($itemsBaris)) {
    foreach ($itemsBaris as $ib) {
        if (strpos($ib->nama_baris_ind ?? '', '||') !== false) {
            $isMultiBaris = true;
            break;
        }
    }
}

if ($isMultiBaris) {
    if (strpos($cleanTitleInd, '||') !== false) {
        $pInd = array_map('trim', explode('||', $cleanTitleInd));
        $titleCol1Ind = $pInd[0] ?? $cleanTitleInd;
        $titleCol2Ind = $pInd[1] ?? '';
    } else {
        $titleCol1Ind = $cleanTitleInd;
        $titleCol2Ind = '';
    }

    if (empty($titleCol2Ind)) {
        // Cerdas deteksi isi kolom 2 dari itemsBaris jika titleCol2Ind belum terisi
        $col2Samples = [];
        if (!empty($itemsBaris)) {
            foreach ($itemsBaris as $ib) {
                $nm = $ib->nama_baris_ind ?? '';
                if (strpos($nm, '||') !== false) {
                    $parts = explode('||', $nm);
                    $c2 = trim($parts[1] ?? '');
                    if ($c2 !== '') {
                        $col2Samples[] = strtolower($c2);
                    }
                }
            }
        }
        $sampleJoined = implode(' ', array_slice($col2Samples, 0, 15));
        if (strpos($sampleJoined, 'maret') !== false || strpos($sampleJoined, 'september') !== false || strpos($sampleJoined, 'januari') !== false || strpos($sampleJoined, 'desember') !== false || strpos($sampleJoined, 'juni') !== false) {
            $titleCol2Ind = 'Bulan';
            $titleCol2En  = 'Month';
        } elseif (strpos($sampleJoined, 'jakarta') !== false || strpos($sampleJoined, 'jawa') !== false || strpos($sampleJoined, 'bali') !== false || strpos($sampleJoined, 'sumatera') !== false || strpos($sampleJoined, 'yogyakarta') !== false || strpos($sampleJoined, 'kalimantan') !== false || strpos($sampleJoined, 'sulawesi') !== false) {
            $titleCol2Ind = 'Provinsi';
            $titleCol2En  = 'Province';
        } elseif (strpos($sampleJoined, 'unit') !== false || strpos($sampleJoined, 'juta') !== false || strpos($sampleJoined, 'rupiah') !== false || strpos($sampleJoined, 'persen') !== false || strpos($sampleJoined, '%') !== false || strpos($sampleJoined, 'ton') !== false || strpos($sampleJoined, 'kg') !== false) {
            $titleCol2Ind = 'Satuan';
            $titleCol2En  = 'Unit';
        } else {
            $titleCol2Ind = 'Satuan / Detail';
            $titleCol2En  = 'Detail';
        }
    }

    if (!empty($titleBarisEn) && strpos($titleBarisEn, '||') !== false) {
        $pEn = array_map('trim', explode('||', $titleBarisEn));
        $titleCol1En = $pEn[0] ?? $titleCol1Ind;
        $titleCol2En = $pEn[1] ?? ($titleCol2En ?: 'Detail');
    } elseif (empty($titleCol2En)) {
        $titleCol1En = $titleBarisEn ?: $titleCol1Ind;
        $lowerCol2 = strtolower($titleCol2Ind);
        if (strpos($lowerCol2, 'satuan') !== false || strpos($lowerCol2, 'unit') !== false) {
            $titleCol2En = 'Unit';
        } elseif (strpos($lowerCol2, 'provinsi') !== false) {
            $titleCol2En = 'Province';
        } elseif (strpos($lowerCol2, 'bulan') !== false) {
            $titleCol2En = 'Month';
        } else {
            $titleCol2En = 'Detail';
        }
    }
} else {
    $titleCol1Ind = $cleanTitleInd;
    $titleCol1En  = $titleBarisEn;
    $titleCol2Ind = '';
    $titleCol2En  = '';

    if (empty($titleBarisEn) || strtolower($titleBarisEn) === strtolower($cleanTitleInd)) {
        $lower = strtolower($cleanTitleInd);
        if (strpos($lower, 'kabupaten') !== false && strpos($lower, 'kota') !== false) {
            $titleBarisEn = 'Regency/Municipality';
        } elseif (strpos($lower, 'kabupaten') !== false) {
            $titleBarisEn = 'Regency';
        } elseif (strpos($lower, 'kota') !== false) {
            $titleBarisEn = 'Municipality';
        } elseif (strpos($lower, 'kecamatan') !== false) {
            $titleBarisEn = 'District';
        } elseif (strpos($lower, 'desa') !== false || strpos($lower, 'kelurahan') !== false) {
            $titleBarisEn = 'Village';
        } elseif (strpos($lower, 'provinsi') !== false) {
            $titleBarisEn = 'Province';
        } else {
            $titleBarisEn = 'Detail / Region';
        }
        $titleCol1En = $titleBarisEn;
    }
}

// Format Judul Kolom Periode Dinamis
$titlePeriodeInd = !empty($kelompokPeriode->judul_periode_ind) ? $kelompokPeriode->judul_periode_ind : 'Tahun';
$titlePeriodeEn  = !empty($kelompokPeriode->judul_periode_en) ? $kelompokPeriode->judul_periode_en : '';

// Format Judul Kolom Rincian / Sub-Baris Dinamis (Mode 2 Kolom)
$titleSubBarisInd = !empty($kelompokBaris->judul_sub_baris_ind) ? $kelompokBaris->judul_sub_baris_ind : '';
$cleanTitleSubInd = preg_replace('/^\d+\s+/', '', $titleSubBarisInd);
$titleSubBarisEn  = !empty($kelompokBaris->judul_sub_baris_en) ? $kelompokBaris->judul_sub_baris_en : '';

// Cek Kelengkapan Konfigurasi Dimensi (Minimal 2 dari 3 Dimensi: Baris, Kolom, Periode)
$hasDimBaris   = !empty($itemsBaris);
$hasDimKolom   = !empty($structureKolom) || !empty($itemsKolom);
$hasDimPeriode = !empty($itemsPeriode) || in_array($indikator->tipe_periode ?? '', ['tahunan', 'tahun_ajaran', 'tahunan_jumlah', 'tahunan_rata', 'tahunan_jumlah_rata'], true) || !empty($selected_years);
$dimCount      = ($hasDimBaris ? 1 : 0) + ($hasDimKolom ? 1 : 0) + ($hasDimPeriode ? 1 : 0);
$isConfigured  = ($indikator && $dimCount >= 2);
?>

<style>
    /* Parity 100% dengan v_portal_tabel.php (View API) */
    /* Pastikan scroll vertikal mengalir bebas di luar (natural outer scroll) */
    .main-content {
        height: auto !important;
        min-height: auto !important;
        overflow-y: visible !important;
        padding-bottom: 36px !important;
    }

    .content-body {
        height: auto !important;
        min-height: auto !important;
        flex: 1 0 auto !important;
        overflow-y: visible !important;
    }

    .dda-body {
        background: #fff;
        padding: 24px;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
        font-family: 'Arial', sans-serif;
        color: #000;
        line-height: 1.2;
        width: 100%;
        max-width: 100%;
        height: auto !important;
        max-height: none !important;
        overflow-y: visible !important;
        overflow-x: hidden;
        display: block;
        box-sizing: border-box;
    }

    /* Force parent containers in layout to stay within screen width */
    #content, .main-content, .content-body {
        overflow-x: hidden !important;
        max-width: 100% !important;
    }

    /* Action Toolbar Buttons */
    .btn-rounded-modern {
        border-radius: 50px;
        padding: 6px 18px;
        font-weight: 600;
        font-size: 0.8rem;
        transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        text-decoration: none;
        cursor: pointer;
    }

    .btn-back-modern {
        background: #f8fafc;
        color: #64748b;
        text-decoration: none;
        border: 1px solid #e2e8f0;
    }

    .btn-back-modern:hover {
        background: #fff;
        color: #154679;
        border-color: #154679;
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(21, 70, 121, 0.15);
        text-decoration: none;
    }

    .export-btn-modern {
        background: #154679;
        color: #fff !important;
        text-decoration: none;
    }

    .export-btn-modern:hover {
        background: #0f355c;
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(21, 70, 121, 0.25);
        text-decoration: none;
    }

    .upload-btn-modern {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%) !important;
        color: #fff !important;
        text-decoration: none;
        border: none !important;
    }

    .upload-btn-modern:hover {
        background: linear-gradient(135deg, #047857 0%, #059669 100%) !important;
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(16, 185, 129, 0.3);
        text-decoration: none;
    }

    /* Header Table (Title Box Standar Publikasi BPS) */
    .header-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 2px;
    }

    .header-table td {
        padding: 8px;
        border-bottom: 2px solid #000;
        vertical-align: middle;
    }

    .label-box {
        width: 1%;
        white-space: nowrap;
        text-align: center;
        border-right: 1px solid #000;
        vertical-align: middle !important;
        padding: 8px 20px 8px 12px !important;
    }

    .label-box-content {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 16px;
    }

    .label-text {
        display: inline-block;
        vertical-align: middle;
        text-align: left;
        line-height: 1.25;
    }

    .label-text b {
        font-size: 13.5px;
        font-weight: 700;
        color: #000;
    }

    .label-text i {
        font-size: 12.5px;
        color: #333;
    }

    .label-number {
        display: inline-block;
        vertical-align: middle;
        font-weight: 700;
        font-size: 15px;
        color: #000;
        letter-spacing: 0.3px;
        text-align: center;
    }

    .title-box {
        text-align: left;
        padding-left: 20px !important;
        vertical-align: middle !important;
    }

    .title-id {
        font-weight: bold;
        font-size: 14px;
        margin-bottom: 5px;
        display: block;
        color: #000;
        line-height: 1.3;
    }

    .title-en {
        font-style: italic;
        font-size: 13px;
        display: block;
        color: #333;
        line-height: 1.3;
    }

    /* Kontainer Scrollable Mulus (Murni horizontal, bebas dari scroll vertikal dalam) */
    .table-responsive-dda {
        width: 100%;
        max-width: 100%;
        height: auto !important;
        max-height: none !important;
        overflow-y: visible !important;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        margin-bottom: 25px;
        background: #fff;
        border: 1px solid #f1f5f9;
        border-radius: 12px;
        box-shadow: inset 0 0 10px rgba(0, 0, 0, 0.02);
    }

    .table-responsive-dda::-webkit-scrollbar {
        height: 10px;
    }

    .table-responsive-dda::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }

    .table-responsive-dda::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }

    .table-responsive-dda::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    .table-responsive-dda table {
        min-width: 100%;
        width: max-content !important;
    }

    /* Tabel Data Utama Oranye BPS */
    .main-table {
        width: 100%;
        border-collapse: collapse;
        border-top: 1px solid #000;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    .main-table thead th {
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
        padding: 8px 8px;
        font-size: 12px;
        font-weight: bold;
        text-align: center;
        vertical-align: middle;
        background: #154679 !important;
        color: white;
    }

    .main-table thead th i {
        display: block !important;
        font-style: italic !important;
        font-weight: normal !important;
        font-size: 0.85em !important;
        margin-top: 2px !important;
        line-height: 1.25 !important;
        opacity: 0.95 !important;
        color: #e0edfd !important;
    }

    /* Baris Penomoran (1), (2), (3)... Tema Navy BPS (#154679) Seragam dengan Header */
    .main-table thead tr.num-row th,
    .main-table thead tr.row-nomor-kolom th {
        font-weight: bold !important;
        padding: 6px 6px;
        background: #154679 !important;
        font-size: 11px;
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
        text-align: center;
    }

    /* Zebra Striping: Turunan Biru Lembut (#f1f6fc) & Putih Bersih (#ffffff) */
    .main-table tbody tr.row-odd,
    .main-table tbody tr.row-odd td {
        background-color: #f1f6fc !important;
        color: #1e293b !important;
    }

    .main-table tbody tr.row-even,
    .main-table tbody tr.row-even td {
        background-color: #ffffff !important;
        color: #1e293b !important;
    }

    .main-table tbody td {
        border: 1px solid #e2e8f0 !important;
        padding: 7px 10px;
        font-size: 12px;
        vertical-align: middle;
        color: #1e293b;
    }

    .main-table tbody td.col-val {
        text-align: right !important;
        padding-right: 12px !important;
        padding-left: 8px !important;
    }

    /* Baris Kategori Wilayah / Master Divider */
    .main-table tr.category-row,
    .main-table tr.category-row td,
    .main-table tr.row-category,
    .main-table tr.row-category td,
    .main-table tbody tr.category-row,
    .main-table tbody tr.category-row td {
        background-color: #f1f6fc !important;
        font-weight: bold !important;
        color: #0f2d59 !important;
        border: 1px solid #e2e8f0 !important;
        padding: 10px 15px !important;
    }

    /* Baris Subtotal / Sub-Jumlah */
    .main-table tbody tr.row-subtotal,
    .main-table tbody tr.row-subtotal td {
        background-color: #dbeafe !important;
        color: #1e3a8a !important;
        font-weight: bold !important;
        border: 1px solid #e2e8f0 !important;
    }

    .main-table tbody tr.row-subtotal td.col-val {
        color: #1e3a8a !important;
        text-align: right !important;
        font-weight: bold !important;
    }

    .main-table tbody tr.row-subtotal td i {
        color: #1e3a8a !important;
        font-weight: normal;
    }

    /* Baris Grand Total (Jumlah / Total / Jawa Tengah) Navy BPS (#154679) */
    .main-table tbody tr.row-total,
    .main-table tbody tr.row-total td,
    .main-table tbody tr.grand-total-row,
    .main-table tbody tr.grand-total-row td,
    .main-table tbody tr.grand-total-row th {
        background-color: #154679 !important;
        color: #ffffff !important;
        font-weight: bold !important;
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
    }

    .main-table tbody tr.row-total td.col-val,
    .main-table tbody tr.grand-total-row td.text-end,
    .main-table tbody tr.grand-total-row td.col-val {
        color: #ffffff !important;
        text-align: right !important;
        font-weight: bold !important;
        background-color: #154679 !important;
    }

    .main-table tbody tr.row-total td i,
    .main-table tbody tr.grand-total-row td i {
        color: #e0edfd !important;
        font-style: italic;
    }

    /* Hover effect dinonaktifkan agar selaras dengan view portal tabel */

    .main-table tfoot td {
        border-top: 2px solid #000;
        font-size: 12px;
        font-weight: bold;
    }

    /* Responsiveness */
    @media (max-width: 576px) {
        .btn-rounded-modern {
            width: 100%;
            justify-content: center;
            padding: 10px 16px;
        }
    }

    /* Print Media */
    @media print {
        body {
            background: #fff !important;
        }
        .top-navbar, .sidebar, #sidebar, .breadcrumb-container, .footer, .no-print {
            display: none !important;
        }
        .main-content {
            padding: 0 !important;
            margin: 0 !important;
        }
        .dda-body {
            padding: 0 !important;
        }
        .table-responsive-dda {
            overflow: visible !important;
            border: none !important;
            box-shadow: none !important;
        }
        .table-responsive-dda table {
            width: 100% !important;
        }
    }
</style>

<div class="dda-body">
    <!-- ===== TOOLBAR ATAS: KEMBALI, TAHUN CHECKLIST, KONFIGURASI, UPLOAD, UNDUH ===== -->
    <div class="row g-3 mb-4 align-items-center no-print">
        <div class="col-12 col-md-auto">
            <a href="<?= esc($back_url); ?>" class="btn-rounded-modern btn-back-modern w-100 w-md-auto">
                <i class="bi bi-arrow-left"></i> KEMBALI
            </a>
        </div>

        <div class="col-12 col-md d-flex flex-wrap gap-2 align-items-center justify-content-md-end">
            <!-- Dropdown Checklist Multi-Tahun -->
            <?php if (!empty($selectable_years)): ?>
                <div class="dropdown">
                    <button class="btn-rounded-modern btn-back-modern shadow-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside">
                        <i class="bi bi-calendar-event me-1 text-primary"></i> <span id="year-filter-label">Tahun (<?= count($selected_years ?? []); ?>)</span>
                    </button>
                    <div class="dropdown-menu p-3 shadow-lg border-0" style="border-radius: 1rem; min-width: 230px;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="dropdown-header px-0 mb-0 fw-bold text-dark" style="font-size: 11px;">PILIH TAHUN DATA</h6>
                            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none text-primary fw-semibold" style="font-size: 11px;" onclick="toggleAllYears()">Pilih Semua</button>
                        </div>
                        <div id="year-checklist-container" style="max-height: 200px; overflow-y: auto;">
                            <?php foreach ($selectable_years as $yr): ?>
                                <div class="form-check mb-2">
                                    <input class="form-check-input year-filter-check" type="checkbox" value="<?= $yr; ?>" id="yr-<?= $yr; ?>" <?= in_array($yr, $selected_years ?? [], true) ? 'checked' : ''; ?> onchange="applyYearFilter()">
                                    <label class="form-check-label small fw-bold" for="yr-<?= $yr; ?>">
                                        Tahun <?= $yr; ?>
                                        <?php if ($yr == ($ta - 1)): ?>
                                            <span class="badge bg-warning text-dark ms-1" style="font-size: 9px;">Aktif</span>
                                        <?php endif; ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <hr class="my-2">
                        <?php if (!empty($is_admin_bps)): ?>
                            <button type="button" onclick="lockDefaultYears()" class="btn btn-sm btn-outline-primary w-100 py-1 fw-semibold mb-2" style="font-size: 11px; border-radius: 6px;">
                                <i class="bi bi-pin-angle-fill me-1"></i> Kunci Sebagai Default
                            </button>
                        <?php endif; ?>
                        <button type="button" onclick="resetYearFilter()" class="btn btn-sm btn-link text-muted p-0 text-decoration-none small w-100 text-center" style="font-size: 11px;">Reset ke Default</button>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Dropdown Sumber Data Multi-Instansi (Admin, LO, Super Admin) -->
            <?php if (!empty($is_multi_kontributor) && !empty($is_bps_admin)): ?>
                <?php $curSumber = $sumber_aktif ?? 'SUM'; ?>
                <div class="dropdown sumber-dropdown-aksara" title="Pilih sumber data instansi atau Total Gabungan">
                    <button class="btn-rounded-modern btn-back-modern shadow-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi <?= ($curSumber === 'SUM') ? 'bi-layers-fill' : 'bi-building'; ?> me-1" style="color: #154679;"></i>
                        <span><?= ($curSumber === 'SUM') ? 'Total Gabungan' : esc($curSumber); ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end p-2 border shadow-lg" style="border-radius: 0.9rem; border-color: #e2e8f0 !important; min-width: 215px;">
                        <li>
                            <h6 class="dropdown-header px-2 py-1 mb-1 fw-bold text-uppercase" style="font-size: 10.5px; letter-spacing: 0.6px; color: #64748b;">Sumber Data</h6>
                        </li>
                        <li>
                            <?php $isSumAct = ($curSumber === 'SUM'); ?>
                            <button type="button" class="dropdown-item d-flex align-items-center justify-content-between rounded-2 py-2 px-2" style="font-size: 0.8rem; <?= $isSumAct ? 'background-color: #eef4fb; color: #154679; font-weight: 700;' : 'color: #334155; font-weight: 600;'; ?>" onclick="changeSumberKontributor('SUM')">
                                <span class="d-inline-flex align-items-center gap-2">
                                    <i class="bi bi-calculator" style="color: <?= $isSumAct ? '#154679' : '#64748b'; ?>;"></i>
                                    <span>Total Gabungan</span>
                                </span>
                                <?php if ($isSumAct): ?><i class="bi bi-check-lg" style="color: #154679;"></i><?php endif; ?>
                            </button>
                        </li>
                        <li><hr class="dropdown-divider my-1" style="border-color: #e2e8f0;"></li>
                        <?php foreach (($kontributors ?? []) as $kodeUk): ?>
                            <?php $isActUk = ($curSumber === $kodeUk); ?>
                            <li>
                                <button type="button" class="dropdown-item d-flex align-items-center justify-content-between rounded-2 py-2 px-2" style="font-size: 0.8rem; <?= $isActUk ? 'background-color: #eef4fb; color: #154679; font-weight: 700;' : 'color: #334155; font-weight: 600;'; ?>" onclick="changeSumberKontributor('<?= esc($kodeUk, 'js'); ?>')">
                                    <span class="d-inline-flex align-items-center gap-2">
                                        <i class="bi bi-building" style="color: <?= $isActUk ? '#154679' : '#64748b'; ?>;"></i>
                                        <span><?= esc($kodeUk); ?></span>
                                    </span>
                                    <?php if ($isActUk): ?><i class="bi bi-check-lg" style="color: #154679;"></i><?php endif; ?>
                                </button>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Tombol Konfigurasi Tabel (Khusus Admin BPS) -->
            <?php if (!empty($is_admin_bps)): ?>
                <button type="button" class="btn-rounded-modern btn-back-modern shadow-sm" data-bs-toggle="modal" data-bs-target="#configModalDinamis">
                    <i class="bi bi-gear-fill text-warning"></i> KONFIGURASI
                </button>
            <?php endif; ?>

            <!-- Tombol Upload Excel & Unduh Template (Super Admin, Admin, & Walidata Vertikal; tidak untuk LO & Walidata OPD) -->
            <?php if (can('input_dda_input')): ?>
                <?php $isSumReadOnly = (!empty($is_multi_kontributor) && !empty($is_bps_admin) && (($sumber_aktif ?? 'SUM') === 'SUM')); ?>
                <button type="button" class="btn-rounded-modern upload-btn-modern shadow-success" <?= $isSumReadOnly ? 'disabled title="Pilih kode instansi pada dropdown terlebih dahulu untuk mengunggah data" style="opacity:0.55;cursor:not-allowed;"' : 'data-bs-toggle="modal" data-bs-target="#ModalUploadExcelDinamis"'; ?>>
                    <i class="bi bi-cloud-arrow-up-fill"></i> <span class="d-none d-sm-inline">UPLOAD EXCEL</span><span class="d-inline d-sm-none">UPLOAD</span>
                </button>
                <?php
                $thDataOtomatis = (int)$ta - 1;
                $tplSumberQuery = (!empty($is_multi_kontributor) && !empty($sumber_aktif)) ? ('?sumber=' . urlencode($sumber_aktif)) : '';
                ?>
                <!-- Tombol Unduh Template Excel Otomatis Sesuai Tahun Publikasi ($ta - 1) -->
                <a href="<?= base_url('admin/download_template_tabel/' . $tabel->id . '/' . $thDataOtomatis) . $tplSumberQuery; ?>" class="btn-rounded-modern export-btn-modern shadow-primary" title="Unduh Template Excel Resmi Data Tahun <?= $thDataOtomatis; ?>">
                    <i class="bi bi-file-earmark-excel"></i> <span class="d-none d-sm-inline">UNDUH TEMPLATE</span><span class="d-inline d-sm-none">UNDUH</span>
                </a>
            <?php else: ?>
                <?php if (!(function_exists('current_user_role') && current_user_role() === 'lo')): ?>
                    <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill align-self-center me-1" title="Data OPD Pemprov Jateng tersinkronisasi otomatis via Satu Data">
                        <i class="bi bi-lock-fill text-muted me-1"></i> Read-Only (OPD Pemprov)
                    </span>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!$isConfigured): ?>
        <!-- ===== TAMPILAN JIKA DIMENSI BELUM DIRAKIT ===== -->
        <div class="text-center p-5 my-4 border rounded-3 bg-light">
            <div class="mb-3">
                <div class="d-inline-flex p-3 rounded-circle bg-white border text-secondary shadow-xs">
                    <i class="bi bi-grid-3x3-gap fs-1"></i>
                </div>
            </div>
            <h5 class="fw-bold text-dark mb-2">Dimensi Tabel Belum Dikonfigurasi</h5>
            <p class="text-secondary text-sm max-w-md mx-auto mb-4" style="max-width: 520px;">
                Tabel dinamis ini belum dirakit struktur dimensinya (Karakteristik Kolom, Judul Baris, dan Periode Waktu) oleh Admin BPS Provinsi Jawa Tengah.
            </p>
            <?php if (!empty($is_admin_bps)): ?>
                <a href="<?= base_url('admin/generator_tabel/' . $tabel->id); ?>" class="btn-rounded-modern export-btn-modern shadow-primary">
                    <i class="bi bi-gear-fill"></i> Rakit Dimensi di Konfigurasi
                </a>
            <?php else: ?>
                <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill text-xs">
                    <i class="bi bi-info-circle me-1"></i> Menunggu konfigurasi dimensi oleh Admin BPS
                </span>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <?php 
        $th_target_data = $th_target_data ?? ((int)$ta - 1);
        $target_year_found = !empty($available_years) && in_array((int)$th_target_data, array_map('intval', $available_years), true);
        if ($isConfigured && !empty($th_target_data) && !$target_year_found): 
        ?>
            <div class="alert border-0 shadow-xs d-flex align-items-center mb-3 p-3" style="background: #ffffff; border: 1px solid #fed7aa !important; border-left: 4px solid #f59e0b !important; border-radius: 10px; box-shadow: 0 2px 10px -2px rgba(245, 158, 11, 0.08) !important;">
                <div class="d-inline-flex align-items-center justify-content-center flex-shrink-0 me-3" style="width: 40px; height: 40px; background: #fff7ed; color: #d97706; border: 1px solid #fde68a; border-radius: 10px;">
                    <i class="bi bi-exclamation-triangle-fill" style="font-size: 1.15rem;"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                        <span class="fw-bold text-dark" style="font-size: 0.925rem; letter-spacing: -0.01em;">
                            Data Tahun <?= htmlspecialchars((string)$th_target_data); ?> Belum Tersedia
                        </span>
                        <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-0.5 fw-bold" style="font-size: 10px; letter-spacing: 0.3px;">
                            BELUM DIISI
                        </span>
                    </div>
                    <div class="text-muted" style="font-size: 0.835rem; line-height: 1.5;">
                        Publikasi DDA <?= htmlspecialchars((string)($ta ?? ((int)$th_target_data + 1))); ?> memerlukan data tahun <strong><?= htmlspecialchars((string)$th_target_data); ?></strong>. 
                        Tahun data tersedia saat ini: 
                        <?php if (!empty($available_years)): ?>
                            <?php foreach ($available_years as $yr): ?>
                                <span class="badge bg-light text-dark border px-2 py-0.5 fw-semibold me-1" style="font-size: 11px;"><?= htmlspecialchars((string)$yr); ?></span>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <span class="text-secondary fst-italic">Belum ada data</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- ===== TAMPILAN RESMI 100% PERSIS VIEW API (v_portal_tabel.php) ===== -->
        <div id="dda-container-all" style="padding: 20px;">
            <div class="table-wrapper">
            <!-- HEADER BAGIAN ATAS (KOTAK NOMOR DAN JUDUL BPS) -->
            <table class="header-table">
                <tr>
                    <td class="label-box">
                        <div class="label-box-content">
                            <div class="label-text">
                                <b>Tabel</b><br><i>Table</i>
                            </div>
                            <?php if (!empty($no_tabel)): ?>
                                <div class="label-number">
                                    <?= esc($no_tabel); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </td>

                    <td class="title-box">
                        <span class="title-id">
                            <?= esc($display_title_ind ?? $cleanJudulInd); ?>
                        </span>
                        <span class="title-en">
                            <?= esc($display_title_en ?? $cleanJudulEn); ?>
                        </span>
                    </td>
                </tr>
            </table>

            <!-- INFO NOTICE -->
            <?php if (!empty($fallback_notice)): ?>
                <div class="alert alert-info py-2 px-3 mb-3 border-0 rounded-3 shadow-none d-flex align-items-center gap-2" style="font-size: 0.82rem; background: #e0f2fe; color: #0369a1;">
                    <i class="bi bi-info-circle-fill fs-6"></i>
                    <span><?= esc($fallback_notice); ?></span>
                </div>
            <?php endif; ?>

            <!-- RENDER MATRIKS TABEL DINAMIS MULTI-TAHUN -->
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
                'available_years'   => $available_years ?? [],
                'selected_years'    => $selected_years ?? [],
                'config_tampilan'   => $config_tampilan ?? [],
                'is_admin'          => !empty($is_admin_bps),
            ]); ?>

            <!-- FOOTER CATATAN DAN SUMBER RESMI DDA BPS -->
            <div style="font-size: 11px; margin-top: 10px; opacity: 0.6; line-height: 1.5;" class="no-print">
                <?php if (!empty($indikator->satuan)): ?>
                    <div><b>Satuan/</b><i>Unit</i>: <?= esc($indikator->satuan); ?></div>
                <?php endif; ?>
                <div><b>Catatan/</b><i>Note</i>: <?= nl2br(esc($indikator->catatan ?: '-')); ?></div>
                <div><b>Sumber/</b><i>Source</i>: <?= esc($tabel->unitkerja_ind ?? 'BPS Provinsi Jawa Tengah'); ?></div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php if (can('input_dda_input')): ?>
<!-- MODAL UPLOAD EXCEL WALIDATA (TABEL DINAMIS) -->
<div id="ModalUploadExcelDinamis" class="modal fade" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" id="modalDialogUploadDinamis">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header border-bottom px-4 py-3 bg-white flex-shrink-0" style="border-color: #e2e8f0 !important;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; background: #eef4fb; color: #154679; border: 1px solid #c9dcf0;">
                        <i class="bi bi-file-earmark-spreadsheet fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0" id="modalUploadTitle" style="font-size: 1rem;">Upload Berkas Excel</h5>
                        <small class="text-secondary d-none" id="modalUploadSubtitle" style="font-size: 0.78rem;"></small>
                    </div>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            
            <div id="uploadStep1Container" class="d-flex flex-column flex-grow-1" style="min-height: 0; overflow: hidden;">
                <form id="formUploadExcelDinamis" enctype="multipart/form-data" class="d-flex flex-column flex-grow-1" style="min-height: 0; overflow: hidden;">
                    <?= csrf_field(); ?>
                    <input type="hidden" name="id_tabel" value="<?= esc($tabel->id); ?>">
                    <input type="hidden" name="id_tahun_tabel" value="<?= esc($tabel->id); ?>">
                    <input type="hidden" name="tahun_data" value="<?= $thDataOtomatis; ?>">
                    <input type="hidden" name="target_unitkerja" id="uploadTargetUnitkerja" value="<?= esc($sumber_aktif ?? '', 'attr'); ?>">
                
                <div class="modal-body p-4" style="overflow-y: auto; flex: 1 1 auto; min-height: 0;">
                    <!-- Ringkasan Tabel & Unduh Template (1 baris ringkas) -->
                    <div class="p-3 rounded-3 mb-3 border d-flex flex-wrap align-items-center justify-content-between gap-2" style="background: #f8fafc; border-color: #e2e8f0 !important;">
                        <div class="min-w-0">
                            <div class="fw-bold text-dark" style="font-size: 0.9rem; line-height: 1.35;"><?= esc($tabel->judul_ind); ?></div>
                            <div class="text-secondary mt-1" style="font-size: 0.76rem;">
                                Data Tahun <strong class="text-dark"><?= esc($thDataOtomatis); ?></strong>
                                <span class="mx-1">&middot;</span>
                                Publikasi DDA <strong class="text-dark"><?= esc($ta); ?></strong>
                            </div>
                        </div>
                        <a href="<?= base_url('admin/download_template_tabel/' . $tabel->id . '/' . $thDataOtomatis) . ($tplSumberQuery ?? ''); ?>" class="btn btn-sm text-nowrap d-inline-flex align-items-center gap-1 fw-semibold flex-shrink-0 shadow-none" style="font-size: 0.76rem; border-radius: 8px; background: #eef4fb; color: #154679; border: 1px solid #c9dcf0;">
                            <i class="bi bi-download"></i> Unduh Template (<?= esc($thDataOtomatis); ?>)
                        </a>
                    </div>

                    <!-- Hidden File Input -->
                    <input type="file" id="file_excel_input" name="file_excel" accept=".xlsx" style="display: none;">

                    <!-- Drag & Drop Zone -->
                    <div id="dropZoneExcel" class="upload-dropzone p-4 text-center rounded-3 mb-3" style="border: 1.5px dashed #94a3b8; background: #f8fafc; cursor: pointer; transition: all 0.2s ease;">
                        <div id="dropZonePrompt" class="py-1" style="cursor: pointer;">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-2" style="width: 48px; height: 48px; background: #eef4fb; color: #154679; border: 1px solid #c9dcf0;">
                                <i class="bi bi-file-earmark-excel fs-4"></i>
                            </div>
                            <div class="fw-bold text-dark mb-1" style="font-size: 0.92rem;">
                                Pilih berkas Excel atau seret ke sini
                            </div>
                            <div class="text-secondary mb-3" style="font-size: 0.78rem;">
                                Berkas template resmi <strong>.xlsx</strong> (Data Tahun <strong><?= esc($thDataOtomatis); ?></strong>)
                            </div>
                            <button type="button" id="btnBrowseFile" class="btn btn-sm text-white px-3 py-2 fw-semibold shadow-none" style="background: #154679; border-radius: 8px; font-size: 0.78rem; cursor: pointer;">
                                <i class="bi bi-folder2-open me-1"></i> Telusuri Berkas
                            </button>
                        </div>

                        <div id="dropZoneFileInfo" style="display: none;" class="py-1">
                            <div class="p-3 bg-white rounded-3 border d-flex align-items-center justify-content-between gap-3 text-start" style="border-color: #e2e8f0 !important;">
                                <div class="d-flex align-items-center gap-3 min-w-0">
                                    <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;">
                                        <i class="bi bi-file-earmark-spreadsheet-fill fs-5"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="fw-bold text-dark text-truncate" id="selectedFileName" style="max-width: 380px; font-size: 0.86rem;">file.xlsx</div>
                                        <div class="text-secondary" id="selectedFileSize" style="font-size: 0.75rem;">0 KB</div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-danger rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" id="btnRemoveFile" style="width: 30px; height: 30px; padding: 0;" title="Hapus berkas terpilih">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Catatan Pengisian Ringkas -->
                    <div class="text-secondary px-1" style="font-size: 0.75rem; line-height: 1.5;">
                        <i class="bi bi-info-circle me-1" style="color: #154679;"></i>
                        Isi hanya pada sel putih di sheet <strong>Data</strong> &middot; Desimal gunakan koma (<code>,</code>) &middot; Simbol BPS: <code>-</code> (kosong), <code>NA</code> (belum tersedia), <code>e</code> (estimasi) &middot; Jangan ubah struktur template.
                    </div>

                    <!-- Progress Bar / Processing State -->
                    <div id="uploadProgressContainer" class="mt-3" style="display: none;">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="fw-semibold small" id="uploadStatusText" style="color: #154679;"><i class="spinner-border spinner-border-sm me-1"></i> Memeriksa struktur berkas...</span>
                            <span class="badge" id="uploadPercentText" style="background: #eef4fb; color: #154679;">Proses</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 100%; background: #154679;"></div>
                        </div>
                    </div>

                    <!-- Error Alert Inside Modal -->
                    <div id="uploadErrorAlert" class="alert alert-danger d-flex align-items-center gap-2 mt-3 mb-0" style="display: none !important;">
                        <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0"></i>
                        <div id="uploadErrorMessage" style="font-size: 0.82rem;"></div>
                    </div>

                    <!-- Success Alert Inside Modal -->
                    <div id="uploadSuccessAlert" class="alert alert-success d-flex align-items-center gap-2 mt-3 mb-0" style="display: none !important;">
                        <i class="bi bi-check-circle-fill fs-5 flex-shrink-0"></i>
                        <div id="uploadSuccessMessage" style="font-size: 0.82rem;"></div>
                    </div>
                </div>

                    <div class="modal-footer px-4 py-3 bg-white border-top justify-content-between flex-shrink-0" style="border-color: #e2e8f0 !important;">
                        <button type="button" class="btn btn-light btn-sm border px-3 py-2 fw-semibold text-secondary shadow-none" style="border-radius: 8px;" data-bs-dismiss="modal" id="btnCancelUpload">Batal</button>
                        <button type="submit" class="btn btn-sm text-white px-4 py-2 fw-semibold shadow-none d-inline-flex align-items-center gap-2" id="btnSubmitUpload" disabled style="background: #154679; border-radius: 8px;">
                            <i class="bi bi-eye"></i> Lanjut ke Pratinjau
                        </button>
                    </div>
                </form>
            </div>

            <!-- STEP 2: PRATINJAU MATRIKS TABEL DINAMIS (AJAX INJECTED) -->
            <div id="uploadStep2Container" class="flex-column flex-grow-1" style="display: none; min-height: 0; overflow: hidden;"></div>
        </div>
    </div>
</div>
<?php endif; ?>

<script type="text/javascript">
$(document).ready(function() {
    var dropZone = document.getElementById('dropZoneExcel');
    var fileInput = document.getElementById('file_excel_input');
    var currentCsrfToken = '<?= csrf_token(); ?>';
    var currentCsrfHash  = '<?= csrf_hash(); ?>';

    function updateCsrf(token, hash) {
        if (token && hash) {
            currentCsrfToken = token;
            currentCsrfHash = hash;
            $('input[name="' + token + '"]').val(hash);
        }
    }

    // Klik tombol "Telusuri Berkas"
    $(document).on('click', '#btnBrowseFile', function(e) {
        e.preventDefault();
        e.stopPropagation();
        if (fileInput) {
            fileInput.value = '';
            fileInput.click();
        }
    });

    // Klik seluruh area dropzone (kecuali tombol di dalamnya)
    $(document).on('click', '#dropZoneExcel', function(e) {
        if ($(e.target).closest('#btnRemoveFile').length || $(e.target).closest('#btnBrowseFile').length) {
            return;
        }
        if (fileInput) {
            fileInput.value = '';
            fileInput.click();
        }
    });

    if (dropZone) {
        ['dragenter', 'dragover'].forEach(function(eventName) {
            dropZone.addEventListener(eventName, function(e) {
                e.preventDefault();
                e.stopPropagation();
                dropZone.style.borderColor = '#10b981';
                dropZone.style.backgroundColor = '#ecfdf5';
            }, false);
        });

        ['dragleave', 'drop'].forEach(function(eventName) {
            dropZone.addEventListener(eventName, function(e) {
                e.preventDefault();
                e.stopPropagation();
                dropZone.style.borderColor = '#94a3b8';
                dropZone.style.backgroundColor = '#f8fafc';
            }, false);
        });

        dropZone.addEventListener('drop', function(e) {
            var dt = e.dataTransfer;
            var files = dt ? dt.files : null;
            if (files && files.length > 0) {
                if (fileInput) {
                    try {
                        fileInput.files = files;
                    } catch(err) {}
                }
                window.handleSelectedFile(files[0]);
            }
        });
    }

    if (fileInput) {
        fileInput.addEventListener('change', function() {
            if (this.files && this.files.length > 0) {
                window.handleSelectedFile(this.files[0]);
            }
        });
    }

    $(document).on('click', '#btnRemoveFile', function(e) {
        e.stopPropagation();
        if (fileInput) fileInput.value = '';
        $('#dropZonePrompt').show();
        $('#dropZoneFileInfo').hide();
        $('#btnSubmitUpload').prop('disabled', true);
    });

    window.handleSelectedFile = function(file) {
        if (!file) return;

        var ext = file.name.split('.').pop().toLowerCase();
        if (ext !== 'xlsx') {
            $('#uploadErrorMessage').text('Berkas yang dipilih harus berekstensi .xlsx');
            $('#uploadErrorAlert').show().addClass('d-flex');
            if (fileInput) fileInput.value = '';
            $('#btnSubmitUpload').prop('disabled', true);
            return;
        }

        $('#uploadErrorAlert').hide().removeClass('d-flex');
        $('#selectedFileName').text(file.name);
        var sizeKb = (file.size / 1024).toFixed(1);
        $('#selectedFileSize').text(sizeKb > 1024 ? (sizeKb / 1024).toFixed(2) + ' MB' : sizeKb + ' KB');
        $('#dropZonePrompt').hide();
        $('#dropZoneFileInfo').show();
        $('#btnSubmitUpload').prop('disabled', false);
    };

    // Modal reset saat dibuka
    var uploadModalEl = document.getElementById('ModalUploadExcelDinamis');
    if (uploadModalEl) {
        uploadModalEl.addEventListener('show.bs.modal', function() {
            if (fileInput) fileInput.value = '';
            $('#dropZonePrompt').show();
            $('#dropZoneFileInfo').hide();
            $('#uploadProgressContainer').hide();
            $('#uploadErrorAlert').hide().removeClass('d-flex');
            $('#uploadSuccessAlert').hide().removeClass('d-flex');
            $('#uploadStep2Container').hide().removeClass('d-flex').empty();
            $('#uploadStep1Container').addClass('d-flex').show();
            $('#modalDialogUploadDinamis').removeClass('modal-xl').addClass('modal-lg');
            $('#modalUploadTitle').text('Upload Berkas Excel');
            $('#modalUploadSubtitle').text('').addClass('d-none');
            $('#btnSubmitUpload').prop('disabled', true).html('<i class="bi bi-eye"></i> Lanjut ke Pratinjau');
            $('#btnCancelUpload').prop('disabled', false);
        });
    }

    // Step 1: Submit Excel File ke Endpoint Pratinjau
    $('#formUploadExcelDinamis').on('submit', function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        if (fileInput && fileInput.files && fileInput.files[0]) {
            formData.set('file_excel', fileInput.files[0]);
        }
        if (currentCsrfToken && currentCsrfHash) {
            formData.set(currentCsrfToken, currentCsrfHash);
        }
        
        $('#uploadProgressContainer').show();
        $('#uploadStatusText').html('<i class="spinner-border spinner-border-sm me-1"></i> Membaca & memvalidasi integritas struktur berkas...');
        $('#uploadErrorAlert').hide().removeClass('d-flex');
        $('#uploadSuccessAlert').hide().removeClass('d-flex');
        $('#btnSubmitUpload').prop('disabled', true);
        $('#btnCancelUpload').prop('disabled', true);

        $.ajax({
            url: '<?= base_url("admin/preview_upload_excel_dinamis"); ?>',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(res) {
                $('#uploadProgressContainer').hide();
                if (res.csrf_token && res.csrf_hash) {
                    updateCsrf(res.csrf_token, res.csrf_hash);
                }
                if (res.status === 'success') {
                    // Transisi ke Langkah 2: Tampilkan Pratinjau Matriks
                    $('#uploadStep1Container').removeClass('d-flex').hide();
                    $('#uploadStep2Container').html(res.html_preview).addClass('d-flex').show();
                    $('#modalDialogUploadDinamis').removeClass('modal-lg').addClass('modal-xl');
                    $('#modalUploadTitle').text('Pratinjau Impor Data');
                    $('#modalUploadSubtitle').text('Periksa data sebelum disimpan').removeClass('d-none');
                } else {
                    $('#uploadErrorMessage').text(res.message || 'Terjadi kesalahan saat memproses berkas Excel.');
                    $('#uploadErrorAlert').show().addClass('d-flex');
                    $('#btnSubmitUpload').prop('disabled', false);
                    $('#btnCancelUpload').prop('disabled', false);
                }
            },
            error: function(xhr) {
                $('#uploadProgressContainer').hide();
                if (xhr.responseJSON && xhr.responseJSON.csrf_token && xhr.responseJSON.csrf_hash) {
                    updateCsrf(xhr.responseJSON.csrf_token, xhr.responseJSON.csrf_hash);
                }
                var msg = 'Gagal menghubungi server. Pastikan koneksi stabil.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                $('#uploadErrorMessage').text(msg);
                $('#uploadErrorAlert').show().addClass('d-flex');
                $('#btnSubmitUpload').prop('disabled', false);
                $('#btnCancelUpload').prop('disabled', false);
            }
        });
    });

    // Step 2: Tombol Ganti Berkas pada Pratinjau
    $(document).on('click', '#btnPreviewBackToFile', function() {
        $('#uploadStep2Container').removeClass('d-flex').hide().empty();
        $('#uploadStep1Container').addClass('d-flex').show();
        $('#modalDialogUploadDinamis').removeClass('modal-xl').addClass('modal-lg');
        $('#modalUploadTitle').text('Upload Berkas Excel');
        $('#modalUploadSubtitle').text('').addClass('d-none');
        $('#btnSubmitUpload').prop('disabled', false);
        $('#btnCancelUpload').prop('disabled', false);
    });

    // Step 2: Konfirmasi & Simpan ke Database
    $(document).on('click', '#btnPreviewConfirmCommit', function() {
        var btn = $(this);
        var token = btn.data('token');
        var idTabel = $('input[name="id_tahun_tabel"]').val();

        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan data...');
        $('#btnPreviewBackToFile').prop('disabled', true);

        var postData = {
            upload_token: token,
            id_tahun_tabel: idTabel,
            target_unitkerja: $('#uploadTargetUnitkerja').val() || ''
        };
        if (currentCsrfToken && currentCsrfHash) {
            postData[currentCsrfToken] = currentCsrfHash;
        }

        $.ajax({
            url: '<?= base_url("admin/confirm_upload_excel_dinamis"); ?>',
            type: 'POST',
            data: postData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            dataType: 'json',
            success: function(res) {
                if (res.csrf_token && res.csrf_hash) {
                    updateCsrf(res.csrf_token, res.csrf_hash);
                }
                if (res.status === 'success') {
                    var uploadModalEl = document.getElementById('ModalUploadExcelDinamis');
                    if (uploadModalEl) {
                        var modalInst = bootstrap.Modal.getInstance(uploadModalEl);
                        if (modalInst) {
                            modalInst.hide();
                        }
                    }

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            html: `
                                <div class="text-center pt-2 pb-1">
                                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 64px; height: 64px; background: #ecfdf5; color: #10b981; box-shadow: 0 0 0 10px #f0fdf4;">
                                        <i class="bi bi-check-lg" style="font-size: 2.25rem;"></i>
                                    </div>
                                    <h4 class="fw-bold text-dark mb-1" style="font-size: 1.2rem; letter-spacing: -0.01em;">Impor Data Berhasil!</h4>
                                    <p class="text-secondary small mb-3 px-2" style="font-size: 0.85rem; line-height: 1.5;">
                                        Data pengisian tabel dinamis berhasil diverifikasi dan disimpan ke dalam database.
                                    </p>
                                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill mb-1" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; font-size: 0.825rem; font-weight: 600;">
                                        <i class="bi bi-database-check fs-6 text-success"></i>
                                        <span><b>${res.filled_cells || 0} sel data</b> berhasil diperbarui</span>
                                    </div>
                                </div>
                            `,
                            confirmButtonText: '<i class="bi bi-check2 me-1"></i> Selesai',
                            width: '390px',
                            customClass: {
                                popup: 'rounded-4 shadow-lg border-0 p-4',
                                htmlContainer: 'm-0 p-0',
                                actions: 'mt-3 w-100 justify-content-center border-0 p-0',
                                confirmButton: 'btn rounded-pill px-5 py-2 text-xs fw-bold text-white shadow-sm'
                            },
                            buttonsStyling: false,
                            didOpen: (popup) => {
                                const btn = popup.querySelector('.swal2-confirm');
                                if (btn) {
                                    btn.style.background = 'linear-gradient(135deg, #10b981 0%, #059669 100%)';
                                    btn.style.border = 'none';
                                    btn.style.minWidth = '140px';
                                }
                            }
                        }).then(function() {
                            window.location.reload();
                        });
                    } else {
                        setTimeout(function() {
                            window.location.reload();
                        }, 1000);
                    }
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            html: `
                                <div class="text-center pt-2 pb-1">
                                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 60px; height: 60px; background: #fffbeb; color: #d97706; box-shadow: 0 0 0 10px #fefce8;">
                                        <i class="bi bi-exclamation-circle-fill" style="font-size: 2rem;"></i>
                                    </div>
                                    <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">Peringatan</h5>
                                    <p class="text-secondary small mb-3 px-2" style="font-size: 0.85rem; line-height: 1.5;">
                                        ${res.message || 'Gagal menyimpan data ke database.'}
                                    </p>
                                </div>
                            `,
                            confirmButtonText: 'Mengerti',
                            width: '370px',
                            customClass: {
                                popup: 'rounded-4 shadow-lg border-0 p-4',
                                htmlContainer: 'm-0 p-0',
                                actions: 'mt-2 w-100 justify-content-center border-0 p-0',
                                confirmButton: 'btn btn-warning rounded-pill px-4 py-2 text-xs fw-semibold text-dark shadow-xs'
                            },
                            buttonsStyling: false
                        });
                    } else {
                        alert(res.message || 'Gagal menyimpan data ke database.');
                    }
                    btn.prop('disabled', false).text('Simpan ke Database');
                    $('#btnPreviewBackToFile').prop('disabled', false);
                }
            },
            error: function(xhr) {
                if (xhr.responseJSON && xhr.responseJSON.csrf_token && xhr.responseJSON.csrf_hash) {
                    updateCsrf(xhr.responseJSON.csrf_token, xhr.responseJSON.csrf_hash);
                }
                var errMsg = 'Terjadi kesalahan sistem saat menyimpan data.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errMsg = xhr.responseJSON.message;
                }
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        html: `
                            <div class="text-center pt-2 pb-1">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 60px; height: 60px; background: #fef2f2; color: #ef4444; box-shadow: 0 0 0 10px #fff1f2;">
                                    <i class="bi bi-x-circle-fill" style="font-size: 2rem;"></i>
                                </div>
                                <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">Gagal Menyimpan</h5>
                                <p class="text-secondary small mb-3 px-2" style="font-size: 0.85rem; line-height: 1.5;">
                                    ${errMsg}
                                </p>
                            </div>
                        `,
                        confirmButtonText: 'Tutup',
                        width: '370px',
                        customClass: {
                            popup: 'rounded-4 shadow-lg border-0 p-4',
                            htmlContainer: 'm-0 p-0',
                            actions: 'mt-2 w-100 justify-content-center border-0 p-0',
                            confirmButton: 'btn btn-secondary rounded-pill px-4 py-2 text-xs fw-semibold shadow-xs'
                        },
                        buttonsStyling: false
                    });
                } else {
                    alert(errMsg);
                }
                btn.prop('disabled', false).text('Simpan ke Database');
                $('#btnPreviewBackToFile').prop('disabled', false);
            }
        });
    });
});
</script>

<!-- MODAL KONFIGURASI TABEL DINAMIS -->
<?= view('admin/parts/modal_config_dinamis', [
    'tabel'           => $tabel,
    'indikator'       => $indikator,
    'config_tampilan' => $config_tampilan ?? [],
]); ?>

<script>
function changeSumberKontributor(val) {
    var url = new URL(window.location.href);
    url.searchParams.set('sumber', val);
    window.location.href = url.toString();
}

function applyYearFilter() {
    var checked = Array.from(document.querySelectorAll('.year-filter-check:checked')).map(function(cb) { return cb.value; });
    if (!checked.length) {
        alert('Pilih minimal 1 tahun untuk ditampilkan.');
        return;
    }
    var url = new URL(window.location.href);
    url.searchParams.set('tahun', checked.join(','));
    window.location.href = url.toString();
}

function toggleAllYears() {
    var checkboxes = document.querySelectorAll('.year-filter-check');
    var allChecked = Array.from(checkboxes).every(function(cb) { return cb.checked; });
    checkboxes.forEach(function(cb) { cb.checked = !allChecked; });
    applyYearFilter();
}

function resetYearFilter() {
    var url = new URL(window.location.href);
    url.searchParams.delete('tahun');
    url.searchParams.delete('years');
    window.location.href = url.toString();
}

function lockDefaultYears() {
    var checked = Array.from(document.querySelectorAll('.year-filter-check:checked')).map(function(cb) { return cb.value; });
    if (!checked.length) {
        alert('Pilih minimal 1 tahun terlebih dahulu.');
        return;
    }
    var idIndikator = <?= (int)($indikator->id ?? 0); ?>;
    var idTabel = <?= (int)($tabel->id_master_tabel ?? ($tabel->id ?? 0)); ?>;

    var fd = new FormData();
    fd.append('id_indikator', idIndikator);
    fd.append('id_tabel', idTabel);
    fd.append('tahun_tampil', checked.join(','));
    fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

    fetch('<?= base_url("admin/ajax_save_default_tahun_tampil"); ?>', {
        method: 'POST',
        body: fd
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        if (data.status === 'success') {
            alert('Tahun default (' + checked.join(', ') + ') berhasil dikunci untuk publikasi!');
        } else {
            alert('Gagal mengunci: ' + (data.message || 'Terjadi kesalahan'));
        }
    })
    .catch(function(err) {
        alert('Kesalahan jaringan: ' + err);
    });
}
</script>
