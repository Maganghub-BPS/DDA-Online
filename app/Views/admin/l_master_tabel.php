<style>
    /* Pastikan flexbox container luar tidak mengompres kartu Master Tabel */
    .main-content {
        min-height: auto !important;
        padding-bottom: 12px !important;
    }
    .content-body {
        min-height: auto !important;
        flex: 1 0 auto !important;
    }
    #mainMasterTabelCard {
        height: auto !important;
        max-height: calc(100vh - 112px) !important;
        min-height: 0 !important;
        display: flex;
        flex-direction: column;
        flex-shrink: 0 !important;
    }

    /* Kontainer scroll internal Master Tabel */
    .table-scroll-container {
        height: auto !important;
        max-height: calc(100vh - 182px) !important;
        min-height: 0 !important;
        flex: 1 1 auto;
        overflow-y: auto;
        overflow-x: auto;
        position: relative;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f1f5f9;
    }

    /* Custom Slim Scrollbar */
    .table-scroll-container::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    .table-scroll-container::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 4px;
    }
    .table-scroll-container::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }
    .table-scroll-container::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
        border-radius: 4px;
    }

    /* Sticky Table Header */
    .table-scroll-container thead th {
        position: sticky;
        top: 0;
        z-index: 10;
        background-color: #f8fafc !important;
        box-shadow: inset 0 -2px 0 #e2e8f0;
        vertical-align: middle !important;
    }

    .ls-1 {
        letter-spacing: 0.8px;
    }

    .font-weight-bolder {
        font-weight: 800 !important;
    }

    .border-radius-2xl {
        border-radius: 1.25rem !important;
    }

    .border-radius-xl {
        border-radius: 1rem !important;
    }

    .border-radius-lg {
        border-radius: 0.6rem !important;
    }

    .border-radius-md {
        border-radius: 0.5rem !important;
    }

    .bg-gray-50 {
        background-color: #fcfcfc !important;
    }

    .bg-gray-100 {
        background-color: #f8f9fa !important;
    }

    .bg-primary-soft {
        background-color: rgba(21, 70, 121, 0.08) !important;
        color: #154679 !important;
    }

    .bg-success-soft {
        background-color: rgba(40, 167, 69, 0.08) !important;
        color: #28a745 !important;
    }

    .border-primary-soft {
        border: 1px solid rgba(21, 70, 121, 0.2) !important;
    }

    .border-success-soft {
        border: 1px solid rgba(40, 167, 69, 0.15) !important;
    }

    .table td,
    .table th {
        border-color: #f1f1f1 !important;
        vertical-align: middle !important;
        font-size: var(--fs-md) !important;
    }

    .table thead th {
        border-bottom: 0 !important;
        font-size: var(--fs-xs, 0.75rem) !important;
        font-weight: 700 !important;
        color: #64748b !important;
        letter-spacing: 0.04em;
    }

    .input-group-alternative {
        transition: all 0.2s ease;
    }

    .input-group-alternative:focus-within {
        background-color: #fff !important;
        box-shadow: 0 4px 12px rgba(21, 70, 121, 0.08) !important;
        border-color: #154679 !important;
    }

    .divide-y>*+* {
        border-top-width: 1px;
    }

    .divide-gray-100>*+* {
        border-color: #f1f1f1;
    }

    .dropdown-item:hover {
        background-color: #f8f9fa;
        color: #154679;
    }

    /* ========================================================================= */
    /* CUSTOM FILTER DROPDOWN: SEARCH & CHECKBOX LIST (MIRROR REFERENCE UI)      */
    /* ========================================================================= */
    .custom-filter-dropdown .filter-trigger-btn {
        background-color: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        color: #334155 !important;
        font-size: var(--fs-xs, 0.75rem) !important;
        border-radius: 8px !important;
        padding: 0.35rem 0.65rem !important;
        min-height: 35px;
        height: 35px;
        transition: all 0.2s ease;
    }

    .custom-filter-dropdown .filter-trigger-btn .trigger-label {
        white-space: normal !important;
        line-height: 1.25 !important;
        font-size: 0.825rem !important;
        text-align: left;
        flex-grow: 1;
        word-break: normal;
    }

    .custom-filter-dropdown .filter-trigger-btn:hover,
    .custom-filter-dropdown .filter-trigger-btn:focus {
        border-color: #154679 !important;
        box-shadow: 0 0 0 2px rgba(21, 70, 121, 0.12) !important;
    }

    .custom-filter-dropdown .filter-trigger-btn::after {
        margin-left: auto;
        color: #64748b;
        vertical-align: middle;
        flex-shrink: 0;
    }

    .custom-filter-menu {
        border-radius: 12px !important;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15), 0 8px 10px -6px rgba(0, 0, 0, 0.1) !important;
        border: 1px solid #e2e8f0 !important;
        background-color: #ffffff !important;
    }

    .dropdown-search-box {
        border-radius: 8px !important;
        border: 1.5px solid #cbd5e1 !important;
        font-size: 0.85rem !important;
        padding: 0.45rem 0.75rem !important;
        outline: none !important;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .dropdown-search-box:focus {
        border-color: #154679 !important;
        box-shadow: 0 0 0 2px rgba(21, 70, 121, 0.15) !important;
    }

    .dropdown-checkbox-list {
        max-height: 200px;
        overflow-y: auto;
        overflow-x: hidden;
        padding-right: 3px;
    }

    /* Scrollbar modern minimalis */
    .dropdown-checkbox-list::-webkit-scrollbar {
        width: 6px;
    }

    .dropdown-checkbox-list::-webkit-scrollbar-track {
        background: #f8fafc;
        border-radius: 4px;
    }

    .dropdown-checkbox-list::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }

    .dropdown-checkbox-list::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    .dropdown-item-check {
        transition: background-color 0.15s ease;
    }

    .dropdown-item-check:hover {
        background-color: #f1f5f9;
    }

    .dropdown-item-check .form-check-input {
        width: 1.1rem;
        height: 1.1rem;
        cursor: pointer;
        border-color: #94a3b8;
        border-radius: 4px;
    }

    .dropdown-item-check .form-check-input:checked {
        background-color: #154679;
        border-color: #154679;
    }

    .dropdown-item-check .item-label {
        font-size: 0.835rem;
        user-select: none;
    }

    .dropdown-item-check .item-count {
        font-size: 0.775rem;
        color: #64748b;
        font-variant-numeric: tabular-nums;
    }

    .dropdown-item-check.cascaded-out {
        display: none !important;
    }
    .aksara-lainnya-menu {
        min-width: 210px;
        padding: 8px;
        border-radius: 14px;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.12) !important;
        margin-top: 6px !important;
    }
    .aksara-lainnya-menu .dropdown-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 7px 10px;
        border-radius: 9px;
        font-size: var(--fs-sm);
        font-weight: 600;
        color: #334155;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    .aksara-lainnya-menu .dropdown-item .dd-icon-box {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: #f1f5f9;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        flex-shrink: 0;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    .aksara-lainnya-menu .dropdown-item:hover {
        background-color: #eef4fb;
        color: #154679;
    }
    .aksara-lainnya-menu .dropdown-item:hover .dd-icon-box {
        background-color: rgba(21, 70, 121, 0.12);
        color: #154679;
    }
</style>

<!-- =========================================================================
     HALAMAN MASTER TABEL DDA (Daftar Publikasi Tabel Sektoral)
     Fitur Utama:
     1. Toolbar Pengelolaan: Tambah tabel, Usulan OPD, Bulk Portal, & Menu Pengelolaan Tahun
     2. Filter Data: Bidang/Tim, Instansi (OPD), dan Tahun Terbit
     3. Live Search Realtime via AJAX (tanpa refresh halaman)
     4. Modal Duplikasi Tabel (Clone), Rapikan Urutan (Resequence), dan Kosongkan Tahun (Reset)
========================================================================= -->
<?php
$current_lvl = strtolower(trim((string)(session()->get('admin_level') ?? '')));
$is_super_admin = in_array($current_lvl, ['super admin', 'superadmin']);

$totalAktif = $total_tabel_aktif ?? 585;

// Selected Jenis
$selJenisArr = is_array($selected_jenis ?? null) ? $selected_jenis : ((!empty($selected_jenis) && $selected_jenis !== 'all') ? [$selected_jenis] : []);
$isJenisAll = empty($selJenisArr) || in_array('all', (array)($selected_jenis ?? []));

if ($isJenisAll || count($selJenisArr) === 0) {
    $labelJenisTrigger = "Semua Jenis";
} elseif (count($selJenisArr) === 1) {
    $valJ = $selJenisArr[0];
    $labelJenisTrigger = ($valJ === 'opd') ? 'OPD' : 'Vertikal';
} else {
    $labelJenisTrigger = count($selJenisArr) . " Jenis";
}

// Selected OPD
$selOpdArr = is_array($selected_opd ?? null) 
    ? array_values(array_filter(array_map('trim', $selected_opd), fn($v) => !empty($v) && $v !== 'all')) 
    : ((!empty($selected_opd) && $selected_opd !== 'all') ? [trim((string)$selected_opd)] : []);
$isOpdAll = empty($selOpdArr) || in_array('all', (array)($selected_opd ?? []));

if ($isOpdAll || count($selOpdArr) === 0) {
    $labelOpdTrigger = "Semua Instansi";
} elseif (count($selOpdArr) === 1) {
    $firstOpdId = $selOpdArr[0];
    $foundOpd = null;
    if (isset($list_opd)) {
        foreach ($list_opd as $o) {
            if (trim((string)$o->id_unitkerja) === $firstOpdId) {
                $foundOpd = $o;
                break;
            }
        }
    }
    $labelOpdTrigger = $foundOpd ? $foundOpd->unitkerja_ind : '1 Instansi';
} else {
    $labelOpdTrigger = count($selOpdArr) . " Instansi";
}

// Selected Bidang
$selBidangArr = is_array($selected_bidang ?? null) ? array_map('strtolower', array_map('trim', $selected_bidang)) : ((!empty($selected_bidang) && $selected_bidang !== 'all') ? [strtolower(trim($selected_bidang))] : []);
$isBidangAll = empty($selBidangArr) || in_array('all', (array)($selected_bidang ?? []));

if ($isBidangAll || count($selBidangArr) === 0) {
    $labelBidangTrigger = "Semua Tim";
} elseif (count($selBidangArr) === 1) {
    $tKey = $selBidangArr[0];
    $labelBidangTrigger = strtoupper($tKey);
} else {
    $labelBidangTrigger = count($selBidangArr) . " Tim";
}
?>

<!-- Kartu Kontrol & Aksi Utama (Toolbar Atas Ringkas 1 Baris) -->
<div class="card border-0 shadow-sm border-radius-2xl mb-0" id="mainMasterTabelCard" style="height: auto; max-height: calc(100vh - 112px); min-height: 0; display: flex; flex-direction: column; overflow: visible; flex-shrink: 0;">
    <div class="card-header py-2 px-3 bg-white border-0 flex-shrink-0">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <!-- Sisi Kiri: Tombol Aksi + Form Filter (Menyatu 1 Baris) -->
            <div class="d-flex flex-wrap align-items-center gap-2">
                <!-- Tombol Tambah Tabel Baru Secara Manual (Modal) -->
                <button type="button" id="btnTambahMasterTabel" class="btn btn-primary btn-sm px-3 mb-0 shadow-none fw-semibold d-inline-flex align-items-center gap-1" style="background-color: #154679; border-color: #154679; height: 35px; border-radius: 8px; font-size: var(--fs-sm);">
                    <i class="bi bi-plus-circle"></i>
                    <span>Tambah Data</span>
                </button>

                <?php if (can('master_bab')): ?>
                    <a href="<?php echo base_url('admin/master_bab'); ?>" class="btn btn-sm px-3 mb-0 shadow-none d-inline-flex align-items-center gap-1 fw-semibold bg-white" style="color: #154679; border: 1px solid #cbd5e1; height: 35px; border-radius: 8px; font-size: var(--fs-sm);">
                        <i class="bi bi-list-nested"></i>
                        <span>Bab &amp; Sub-Bab</span>
                    </a>
                <?php endif; ?>

                <!-- Menu Aksi Sekunder (Tabel Usulan & Bulk Portal) -->
                <div class="dropdown">
                    <button type="button" class="btn btn-outline-secondary btn-sm border shadow-none px-3 mb-0 fw-semibold d-inline-flex align-items-center gap-1 bg-white text-dark dropdown-toggle" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" style="height: 35px; border-radius: 8px; border-color: #cbd5e1 !important; font-size: var(--fs-sm);">
                        <span>Lainnya</span>
                    </button>
                    <ul class="dropdown-menu aksara-lainnya-menu">
                        <li>
                            <a href="<?php echo base_URL(); ?>index.php/admin/master_tabel_opd/" class="dropdown-item">
                                <span class="dd-icon-box"><i class="bi bi-patch-question"></i></span>
                                <span>Tabel Usulan</span>
                            </a>
                        </li>
                        <li>
                            <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#ModalBulkPortal">
                                <span class="dd-icon-box"><i class="bi bi-cloud-upload"></i></span>
                                <span>Bulk Portal</span>
                            </button>
                        </li>
                        <?php if (can('export_excel')): ?>
                        <li>
                            <a href="<?php echo base_url('admin/export_excel'); ?>" class="dropdown-item">
                                <span class="dd-icon-box"><i class="bi bi-file-earmark-spreadsheet"></i></span>
                                <span>Export Excel</span>
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Pemisah Vertikal Halus -->
                <div class="vr mx-1 my-auto d-none d-lg-block" style="height: 22px; opacity: 0.2;"></div>

                <!-- Form Filter Terpadu (Inline) -->
                <form id="formFilterMaster" class="d-flex flex-wrap align-items-center gap-2 mb-0" method="GET" action="<?php echo base_url(); ?>index.php/admin/master_tabel">
                    <!-- Filter Instansi -->
                    <div class="dropdown custom-filter-dropdown" data-filter-type="opd">
                        <button type="button" class="btn btn-outline-secondary btn-sm border shadow-none px-2 py-1 d-flex align-items-center gap-1 bg-white text-dark dropdown-toggle filter-trigger-btn" style="height: 35px; border-radius: 8px; border-color: #cbd5e1 !important;" data-bs-toggle="dropdown" data-bs-auto-close="outside" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" title="<?= esc($labelOpdTrigger); ?>">
                            <i class="bi bi-building text-secondary" style="font-size: 13px;"></i>
                            <span class="trigger-label fw-semibold text-xs text-truncate" style="max-width: 160px;"><?= esc($labelOpdTrigger); ?></span>
                        </button>
                        <div class="dropdown-menu shadow-lg border border-light-subtle rounded-4 p-3 mt-1 custom-filter-menu" style="min-width: 420px; max-width: 540px; z-index: 1060;">
                            <!-- Search Box di Atas -->
                            <div class="mb-2">
                                <input type="text" class="form-control dropdown-search-box" placeholder="Cari instansi...">
                            </div>
                            <!-- Checkbox List -->
                            <div class="dropdown-checkbox-list">
                                <!-- Opsi Semua -->
                                <div class="dropdown-item-check item-all py-2 px-2 rounded-2">
                                    <label class="form-check d-flex align-items-center mb-0 w-100 cursor-pointer">
                                        <input type="checkbox" class="form-check-input me-2 mt-0 check-all flex-shrink-0" <?= $isOpdAll ? 'checked' : ''; ?>>
                                        <span class="text-sm item-label text-dark fw-bold">Semua</span>
                                        <span class="text-xs text-secondary ms-auto item-count ps-2 flex-shrink-0">(<?= number_format($totalAktif, 0, ',', '.'); ?>)</span>
                                    </label>
                                </div>
                                <?php
                                if (!empty($list_opd)):
                                    foreach ($list_opd as $opd):
                                        $opdId = trim((string)$opd->id_unitkerja);
                                        $opdJenis = strtolower(trim((string)($opd->jenis_instansi ?? '')));
                                        $opdTim = strtolower(trim((string)($opd->user_wali ?? '')));
                                        $cnt = (int)($count_per_opd[$opdId] ?? 0);
                                        $isChk = $isOpdAll || in_array($opdId, $selOpdArr, true);
                                ?>
                                <div class="dropdown-item-check py-2 px-2 rounded-2" data-jenis="<?= esc($opdJenis, 'attr'); ?>" data-tim="<?= esc($opdTim, 'attr'); ?>">
                                    <label class="form-check d-flex align-items-start mb-0 w-100 cursor-pointer">
                                        <input type="checkbox" name="filter_opd[]" value="<?= esc($opdId, 'attr'); ?>" class="form-check-input me-2 mt-1 check-item flex-shrink-0" <?= $isChk ? 'checked' : ''; ?>>
                                        <span class="text-sm item-label text-dark me-2" style="white-space: normal; line-height: 1.35; flex-grow: 1;" title="<?= esc($opd->unitkerja_ind); ?>"><?= esc($opd->unitkerja_ind); ?></span>
                                        <span class="text-xs text-secondary ms-auto item-count ps-2 flex-shrink-0 mt-1">(<?= number_format($cnt, 0, ',', '.'); ?>)</span>
                                    </label>
                                </div>
                                <?php
                                    endforeach;
                                endif;
                                ?>
                            </div>
                            <!-- Footer Action Buttons -->
                            <div class="dropdown-footer d-flex justify-content-end align-items-center gap-2 pt-2 border-top border-light-subtle mt-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary mb-0 px-3 py-1 btn-dropdown-cancel fw-bold" style="border-radius: 8px; font-size: 12px;">Batal</button>
                                <button type="button" class="btn btn-sm btn-primary mb-0 px-3 py-1 btn-dropdown-apply fw-bold" style="background: #154679; border: none; border-radius: 8px; font-size: 12px;">Terapkan</button>
                            </div>
                        </div>
                    </div>

                    <!-- Filter Bidang / Tim -->
                    <div class="dropdown custom-filter-dropdown" data-filter-type="bidang">
                        <button type="button" class="btn btn-outline-secondary btn-sm border shadow-none px-2 py-1 d-flex align-items-center gap-1 bg-white text-dark dropdown-toggle filter-trigger-btn" style="height: 35px; border-radius: 8px; border-color: #cbd5e1 !important;" data-bs-toggle="dropdown" data-bs-auto-close="outside" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" title="<?= esc($labelBidangTrigger); ?>">
                            <i class="bi bi-diagram-2 text-secondary" style="font-size: 13px;"></i>
                            <span class="trigger-label fw-semibold text-xs text-truncate" style="max-width: 110px;"><?= esc($labelBidangTrigger); ?></span>
                        </button>
                        <div class="dropdown-menu shadow-lg border border-light-subtle rounded-4 p-3 mt-1 custom-filter-menu" style="min-width: 320px; z-index: 1060;">
                            <!-- Search Box di Atas -->
                            <div class="mb-2">
                                <input type="text" class="form-control dropdown-search-box" placeholder="Cari bidang / tim...">
                            </div>
                            <!-- Checkbox List -->
                            <div class="dropdown-checkbox-list">
                                <!-- Opsi Semua -->
                                <div class="dropdown-item-check item-all py-1 px-2 rounded-2">
                                    <label class="form-check d-flex align-items-center mb-0 w-100 cursor-pointer">
                                        <input type="checkbox" class="form-check-input me-2 mt-0 check-all" <?= $isBidangAll ? 'checked' : ''; ?>>
                                        <span class="text-sm item-label text-dark fw-bold">Semua</span>
                                        <span class="text-xs text-secondary ms-auto item-count ps-2">(<?= number_format($totalAktif, 0, ',', '.'); ?>)</span>
                                    </label>
                                </div>
                                <?php
                                if (!empty($list_tim)):
                                    foreach ($list_tim as $tim):
                                        $timKey = strtolower(trim((string)$tim->user_wali));
                                        $timName = strtoupper((string)$tim->user_wali);
                                        $cnt = (int)($count_per_tim[$timKey] ?? 0);
                                        $isChk = $isBidangAll || in_array($timKey, $selBidangArr, true);
                                ?>
                                <div class="dropdown-item-check py-1 px-2 rounded-2">
                                    <label class="form-check d-flex align-items-center mb-0 w-100 cursor-pointer">
                                        <input type="checkbox" name="filter_bidang[]" value="<?= esc($timKey, 'attr'); ?>" class="form-check-input me-2 mt-0 check-item" <?= $isChk ? 'checked' : ''; ?>>
                                        <span class="text-sm item-label text-dark"><?= esc($timName); ?></span>
                                        <span class="text-xs text-secondary ms-auto item-count ps-2">(<?= number_format($cnt, 0, ',', '.'); ?>)</span>
                                    </label>
                                </div>
                                <?php
                                    endforeach;
                                endif;
                                ?>
                            </div>
                            <!-- Footer Action Buttons -->
                            <div class="dropdown-footer d-flex justify-content-end align-items-center gap-2 pt-2 border-top border-light-subtle mt-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary mb-0 px-3 py-1 btn-dropdown-cancel fw-bold" style="border-radius: 8px; font-size: 12px;">Batal</button>
                                <button type="button" class="btn btn-sm btn-primary mb-0 px-3 py-1 btn-dropdown-apply fw-bold" style="background: #154679; border: none; border-radius: 8px; font-size: 12px;">Terapkan</button>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Reset (Jika Filter Aktif) -->
                    <?php if ((isset($selected_opd) && $selected_opd != 'all') || (isset($selected_bidang) && $selected_bidang != 'all') || !empty($cari)): ?>
                        <a href="<?php echo base_url(); ?>index.php/admin/master_tabel?action=reset" class="btn btn-link text-secondary text-xs mb-0 px-1 fw-semibold text-decoration-none" title="Reset filter">
                            <i class="bi bi-x-circle me-1 text-danger"></i> Reset
                        </a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Sisi Kanan: Kotak Pencarian Realtime -->
            <div class="ms-auto" style="min-width: 200px; max-width: 280px; flex-shrink: 0;">
                <form method="post" action="<?php echo base_URL(); ?>index.php/admin/master_tabel/cari" class="mb-0">
                    <?php echo csrf_field(); ?>
                    <div class="input-group input-group-sm input-group-alternative border shadow-none px-2 py-0" style="background: #f8f9fa; height: 35px; border-radius: 8px; border-color: #cbd5e1 !important; align-items: center;">
                        <span class="input-group-text bg-transparent border-0 py-0 ps-0 pe-2"><i class="bi bi-search text-muted" style="font-size: 13px;"></i></span>
                        <input type="text" id="inputSearchTabel" class="form-control bg-transparent border-0 ps-0 text-xs py-1" name="q" placeholder="Ketik untuk mencari tabel..." style="box-shadow: none;" value="<?php echo esc($cari ?? ''); ?>">
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Area Filter dan Tabel Data -->
    <div class="card-body px-3 pt-0 pb-2 flex-grow-1 d-flex flex-column" style="min-height: 0; overflow: visible;">
        <div class="table-responsive table-scroll-container flex-grow-1 rounded-3 border border-light" style="height: auto; min-height: 0; overflow-y: auto; overflow-x: auto;">
            <table class="table table-hover align-items-center mb-0 table-sticky-header">
                <thead class="bg-gray-100">
                    <tr>
                        <th width="45" class="text-center py-2 text-uppercase">No</th>
                        <th width="95" class="valign-middle py-2 text-uppercase" style="white-space: nowrap;">No. Tabel</th>
                        <th class="valign-middle py-2 text-uppercase">Judul Tabel</th>
                        <th width="175" class="valign-middle py-2 text-uppercase">Sumber / Link</th>
                        <th width="220" class="valign-middle py-2 text-uppercase">Instansi / Tim</th>
                        <th width="65" class="valign-middle text-center py-2 text-uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableMasterBody" class="divide-y divide-gray-100 bg-white">
                    <?php echo view('admin/l_master_tabel_partial', ['data' => $data ?? [], 'awal' => $awal ?? 0]); ?>
                </tbody>
            </table>
        </div>

        <?php
        $pg         = $pagination ?? ['page' => 1, 'per_page' => 50, 'total' => count($data ?? []), 'total_pages' => 1];
        $curPage    = (int)$pg['page'];
        $perPage    = (int)$pg['per_page'];
        $totalRows  = (int)$pg['total'];
        $totalPages = max(1, (int)$pg['total_pages']);
        $startRow   = $totalRows > 0 ? (($curPage - 1) * $perPage + 1) : 0;
        $endRow     = min($totalRows, $curPage * $perPage);
        $buildPageUrl = static function (int $p): string {
            $q = $_GET ?? [];
            $q['page'] = $p;
            return base_url('index.php/admin/master_tabel') . '?' . http_build_query($q);
        };
        ?>
        <div class="pagination-container d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 mt-1 border-top" style="border-color: #e2e8f0 !important; font-size: 0.74rem;">
            <div class="text-secondary" id="mtPaginationSummary">
                Menampilkan <strong><?php echo number_format($startRow); ?>–<?php echo number_format($endRow); ?></strong> dari <strong><?php echo number_format($totalRows); ?></strong> tabel
            </div>
            <?php if ($totalPages > 1): ?>
                <nav aria-label="Pagination Master Tabel" id="mtPaginationNav">
                    <ul class="pagination pagination-sm mb-0 gap-1">
                        <li class="page-item <?php echo ($curPage <= 1) ? 'disabled' : ''; ?>">
                            <a class="page-link rounded-2 shadow-none py-1 px-2" style="font-size: 0.72rem;" href="<?php echo esc($buildPageUrl(max(1, $curPage - 1)), 'attr'); ?>">Sebelumnya</a>
                        </li>
                        <?php
                        $pStart = max(1, $curPage - 2);
                        $pEnd   = min($totalPages, $curPage + 2);
                        for ($p = $pStart; $p <= $pEnd; $p++):
                        ?>
                            <li class="page-item <?php echo ($p === $curPage) ? 'active' : ''; ?>">
                                <a class="page-link rounded-2 shadow-none py-1 px-2" style="font-size: 0.72rem; <?php echo ($p === $curPage) ? 'background: #154679; border-color: #154679; color: #fff;' : ''; ?>" href="<?php echo esc($buildPageUrl($p), 'attr'); ?>"><?php echo $p; ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?php echo ($curPage >= $totalPages) ? 'disabled' : ''; ?>">
                            <a class="page-link rounded-2 shadow-none py-1 px-2" style="font-size: 0.72rem;" href="<?php echo esc($buildPageUrl(min($totalPages, $curPage + 1)), 'attr'); ?>">Berikutnya</a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: BULK UPDATE PORTAL DATA (SINKRONISASI MASSAL VIA CSV)              -->
<!-- Fitur ini memungkinkan admin memperbarui tautan (link_tabel) banyak tabel  -->
<!-- sekaligus ke Portal Data Open Data Jawa Tengah menggunakan file CSV mapping.-->
<!-- Alur: Upload CSV -> Pratinjau perubahan link -> Simpan perubahan massal.   -->
<!-- Select2 CSS & JS (Bootstrap 5 Theme) untuk Dropdown Pencarian Padanan Tabel -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" integrity="sha384-OXVF05DQEe311p6ohU11NwlnX08FzMCsyoXzGOaL+83dKAb3qS17yZJxESl8YrJQ" crossorigin="anonymous" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" integrity="sha384-IrMr0LFnIMa9H6HhC5VVqVuWNEIwspnRLKQc0SUyPj4Cy4s02DiWDZEoJOo5WNK6" crossorigin="anonymous" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js" integrity="sha384-d3UHjPdzJkZuk5H3qKYMLRyWLAQBJbby2yr2Q58hXXtAGF8RSNO9jpLDlKKPv5v3" crossorigin="anonymous"></script>

<style>
    #ModalBulkPortal .select2-container--bootstrap-5 {
        width: 100% !important;
        max-width: 100% !important;
    }
    #ModalBulkPortal .select2-container--bootstrap-5 .select2-selection--single {
        min-height: 31px !important;
        padding: 0.2rem 2rem 0.2rem 0.55rem !important;
        font-size: 0.78rem !important;
        border-color: #cbd5e1 !important;
        border-radius: 0.4rem !important;
        display: flex !important;
        align-items: center !important;
    }
    #ModalBulkPortal .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        line-height: 1.3 !important;
        padding-left: 0 !important;
    }
    #ModalBulkPortal .select2-container--bootstrap-5 .select2-dropdown {
        border-color: #cbd5e1 !important;
        border-radius: 0.55rem !important;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.14) !important;
        z-index: 1065 !important;
        overflow: hidden;
    }
    #ModalBulkPortal .select2-container--bootstrap-5 .select2-results__options {
        max-height: 220px !important;
    }
    #ModalBulkPortal .select2-container--bootstrap-5 .select2-results__option {
        font-size: 0.78rem !important;
        line-height: 1.35 !important;
        padding: 0.4rem 0.7rem !important;
        white-space: normal !important;
        word-break: break-word !important;
    }
    #ModalBulkPortal .select2-container--bootstrap-5 .select2-search--dropdown {
        padding: 0.4rem !important;
    }
    #ModalBulkPortal .select2-container--bootstrap-5 .select2-search--dropdown .select2-search__field {
        font-size: 0.8rem !important;
        padding: 0.3rem 0.55rem !important;
        border-radius: 0.4rem !important;
    }
    #ModalBulkPortal .select2-container--bootstrap-5 .select2-results__option--highlighted {
        background-color: #154679 !important;
        color: #fff !important;
    }
    .bp-tpl-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 14px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
    }
    .btn-bp-outline {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #334155;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 500;
        padding: 6px 12px;
        white-space: nowrap;
        text-decoration: none;
        transition: all 0.15s ease;
    }
    .btn-bp-outline:hover {
        background: #f8fafc;
        border-color: #154679;
        color: #154679;
    }
    .bp-dropzone {
        border: 1.5px dashed #cbd5e1;
        border-radius: 12px;
        background: #f8fafc;
        padding: 24px 16px;
        text-align: center;
        cursor: pointer;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .bp-dropzone:hover,
    .bp-dropzone.is-dragover {
        border-color: #154679;
        background: #f4f8fd;
    }
    .bp-dropzone.has-file {
        border-style: solid;
        border-color: #c9dcf0;
        background: #f8fbff;
        padding: 14px 16px;
        text-align: left;
    }
    .bp-drop-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #eef4fb;
        color: #154679;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        margin-bottom: 8px;
    }
    .bp-toolbar {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 14px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 12px;
    }
    .bp-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.73rem;
        font-weight: 500;
        padding: 4px 10px;
        border-radius: 999px;
        border: 1px solid transparent;
    }
    .bp-pill.is-total { background: #ffffff; color: #334155; border-color: #cbd5e1; }
    .bp-pill.is-ok { background: #ecfdf5; color: #047857; border-color: #a7f3d0; }
    .bp-pill.is-manual { background: #eef4fb; color: #154679; border-color: #c9dcf0; }
    .bp-pill.is-err { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
    .bp-pill.is-sel { background: #eef4fb; color: #154679; border-color: #c9dcf0; }
    .bp-table-wrap {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        max-height: 360px;
        overflow-y: auto;
    }
    .bp-table thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        background: #f8fafc;
        font-size: 0.71rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        border-bottom: 1px solid #e2e8f0 !important;
        padding: 10px 12px;
    }
    .bp-table tbody td {
        padding: 10px 12px;
        border-bottom: 1px solid #f1f5f9 !important;
        vertical-align: middle;
        font-size: 0.82rem;
    }
    .bp-table tbody tr:hover { background: #fafcff; }
    .bp-table tbody tr.is-missing { background: #fffafa; }
    .bp-check {
        width: 16px;
        height: 16px;
        border-radius: 4px;
        border: 1.5px solid #cbd5e1;
        cursor: pointer;
    }
    .bp-check:checked {
        background-color: #154679 !important;
        border-color: #154679 !important;
    }
    .bp-meta-chip {
        display: inline-block;
        font-size: 0.7rem;
        font-weight: 600;
        padding: 1px 7px;
        border-radius: 5px;
        font-variant-numeric: tabular-nums;
    }
    .bp-meta-id { background: #f1f5f9; color: #334155; }
    .bp-meta-no { background: #eef4fb; color: #154679; }
</style>

<!-- Modal Bulk Update Portal (2-Step: Upload CSV -> Preview & Simpan) -->
<div id="ModalBulkPortal" class="modal fade" tabindex="-1" aria-hidden="true">
    <div id="modalBulkPortalDialog" class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: min(580px, calc(100vw - 2rem)); transition: max-width 0.25s ease;">
        <form id="formBulkPortal" action="<?php echo base_url(); ?>index.php/admin/bulk_portal_save" method="post" class="modal-content shadow-lg" style="border-radius: 16px; border: 1px solid #e2e8f0; overflow: hidden;">
            <input type="hidden" name="tahun" id="bulkPortalTahun" value="<?= esc($ta ?? session()->get('admin_ta') ?? date('Y')) ?>">
            <?php echo csrf_field(); ?>

            <div class="modal-header bg-white border-bottom py-3 px-4" style="border-color: #f1f5f9 !important;">
                <div>
                    <h5 class="modal-title mb-0 fw-semibold text-dark" style="font-size: 0.96rem;">Bulk Update Portal</h5>
                    <div class="text-muted" style="font-size: 0.75rem;">Sinkronisasi tautan Portal Data Jawa Tengah — DDA Tahun <?= esc($ta ?? session()->get('admin_ta') ?? date('Y')) ?></div>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.78rem;"></button>
            </div>

            <div class="modal-body p-4">
                <!-- Step 1: Upload CSV -->
                <div id="bulkPortalStep1">
                    <div class="bp-tpl-box">
                        <div>
                            <div class="fw-semibold text-dark" style="font-size: 0.82rem;">Template CSV Mapping Portal</div>
                            <div class="text-muted" style="font-size: 0.74rem;">Kolom 1: ID/No/Judul Tabel, Kolom 2: UUID/Link Portal.</div>
                        </div>
                        <a href="<?php echo base_url(); ?>index.php/admin/download_xlsx_template" class="btn-bp-outline d-inline-flex align-items-center gap-1 mb-0">
                            <i class="bi bi-download"></i><span>Download Template</span>
                        </a>
                    </div>

                    <input type="file" id="bulkPortalFile" name="file_mapping" class="d-none" accept=".csv,.txt">
                    <div class="bp-dropzone" id="bpDropzone">
                        <div id="bpDropzoneEmpty">
                            <div class="bp-drop-icon"><i class="bi bi-filetype-csv"></i></div>
                            <div class="fw-medium text-dark" style="font-size: 0.84rem;">Klik untuk memilih file mapping (.csv) atau seret ke sini</div>
                            <div class="text-muted mt-1" style="font-size: 0.74rem;">Format yang didukung: .csv atau .txt</div>
                        </div>
                        <div id="bpDropzoneFilled" class="d-none align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 min-w-0">
                                <div class="bp-drop-icon mb-0" style="width: 36px; height: 36px; font-size: 1rem;"><i class="bi bi-file-earmark-check"></i></div>
                                <div class="min-w-0">
                                    <div class="fw-semibold text-dark text-truncate" style="font-size: 0.83rem;" id="bpFileNameLabel">-</div>
                                    <div class="text-muted" style="font-size: 0.73rem;" id="bpFileSizeLabel">Siap diproses</div>
                                </div>
                            </div>
                            <span class="btn-bp-outline" style="padding: 4px 10px; font-size: 0.74rem;">Ganti File</span>
                        </div>
                    </div>

                    <div id="bulkPortalUploadError" class="alert alert-danger py-2 px-3 text-xs mt-3 mb-0 d-none"></div>
                </div>

                <!-- Step 2: Preview & Konfirmasi -->
                <div id="bulkPortalStep2" class="d-none">
                    <div id="bulkPortalSaveError" class="alert alert-danger py-2 px-3 text-xs d-none mb-3"></div>

                    <div class="bp-toolbar">
                        <div class="d-flex flex-wrap align-items-center gap-2" id="bulkPortalSummaryBadges"></div>
                        <div class="d-flex align-items-center gap-1">
                            <button type="button" id="btnBulkPortalSelectAll" class="btn-bp-outline" style="padding: 4px 10px; font-size: 0.74rem;">Semua</button>
                            <button type="button" id="btnBulkPortalSelectNone" class="btn-bp-outline" style="padding: 4px 10px; font-size: 0.74rem;">Batal Pilih</button>
                            <button type="button" id="btnBulkPortalSelectValid" class="btn-bp-outline" style="padding: 4px 10px; font-size: 0.74rem;">Hanya Sesuai</button>
                        </div>
                    </div>

                    <div class="bp-table-wrap">
                        <table class="table bp-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th width="44" class="text-center">
                                        <input type="checkbox" class="form-check-input bp-check" id="bulkPortalCheckAll" title="Pilih semua">
                                    </th>
                                    <th>Judul Tabel (DDA)</th>
                                    <th width="265">ID Portal Data Jateng</th>
                                    <th width="130" class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody id="bulkPortalPreviewBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-white border-top px-4 py-2 justify-content-between" style="border-color: #f1f5f9 !important;">
                <div>
                    <button type="button" id="btnBulkPortalCancel" class="btn-bp-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="button" id="btnBulkPortalBack" class="btn-bp-outline d-none">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </button>
                </div>
                <div>
                    <button type="button" id="btnBulkPortalPreview" class="btn text-white btn-sm px-4 py-2 mb-0 fw-semibold shadow-none" style="background: #154679; border-color: #154679; border-radius: 8px;">
                        <i class="bi bi-search me-1"></i> Tarik Data &amp; Preview
                    </button>
                    <button type="submit" id="btnBulkPortalSave" class="btn text-white btn-sm px-4 py-2 mb-0 fw-semibold shadow-none d-none" style="background: #154679; border-color: #154679; border-radius: 8px;">
                        <i class="bi bi-check2-circle me-1"></i> Konfirmasi &amp; Update
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modalEl = document.getElementById('ModalBulkPortal');
    if (!modalEl) return;

    var dialogEl = document.getElementById('modalBulkPortalDialog');
    var formEl = document.getElementById('formBulkPortal');
    var tahunIn = document.getElementById('bulkPortalTahun');
    var fileIn = document.getElementById('bulkPortalFile');
    var step1El = document.getElementById('bulkPortalStep1');
    var step2El = document.getElementById('bulkPortalStep2');
    var uploadErr = document.getElementById('bulkPortalUploadError');
    var saveErr = document.getElementById('bulkPortalSaveError');
    var summaryBadges = document.getElementById('bulkPortalSummaryBadges');
    var tbodyEl = document.getElementById('bulkPortalPreviewBody');
    var checkAllBox = document.getElementById('bulkPortalCheckAll');
    var btnCancel = document.getElementById('btnBulkPortalCancel');
    var btnBack = document.getElementById('btnBulkPortalBack');
    var btnPreview = document.getElementById('btnBulkPortalPreview');
    var btnSave = document.getElementById('btnBulkPortalSave');

    var csrfName = '<?= esc(csrf_token(), 'js'); ?>';
    var previewUrl = '<?= base_url('index.php/admin/ajax_preview_bulk_portal'); ?>';
    var bulkRows = [];
    var allTables = [];

    function getCsrfVal() {
        var inp = formEl ? formEl.querySelector('input[name="' + csrfName + '"]') : null;
        return inp ? inp.value : '';
    }

    function updateCsrf(tokenName, tokenHash) {
        if (!tokenName || !tokenHash) return;
        document.querySelectorAll('input[name="' + tokenName + '"]').forEach(function (el) {
            el.value = tokenHash;
        });
    }

    function showStep(step) {
        var isStep2 = (step === 2);
        step1El.classList.toggle('d-none', isStep2);
        step2El.classList.toggle('d-none', !isStep2);
        btnCancel.classList.toggle('d-none', isStep2);
        btnBack.classList.toggle('d-none', !isStep2);
        btnPreview.classList.toggle('d-none', isStep2);
        btnSave.classList.toggle('d-none', !isStep2);
        if (dialogEl) {
            dialogEl.style.maxWidth = isStep2 ? 'min(980px, calc(100vw - 2rem))' : 'min(580px, calc(100vw - 2rem))';
        }
    }

    var bpDropzoneEl = document.getElementById('bpDropzone');
    var bpDropEmptyEl = document.getElementById('bpDropzoneEmpty');
    var bpDropFilledEl = document.getElementById('bpDropzoneFilled');
    var bpFileNameLabelEl = document.getElementById('bpFileNameLabel');
    var bpFileSizeLabelEl = document.getElementById('bpFileSizeLabel');

    function updateBpDropzone() {
        var hasFile = !!(fileIn && fileIn.files && fileIn.files.length > 0);
        if (!bpDropzoneEl) return;
        bpDropzoneEl.classList.toggle('has-file', hasFile);
        if (bpDropEmptyEl) bpDropEmptyEl.classList.toggle('d-none', hasFile);
        if (bpDropFilledEl) {
            bpDropFilledEl.classList.toggle('d-none', !hasFile);
            bpDropFilledEl.classList.toggle('d-flex', hasFile);
        }
        if (hasFile) {
            var f = fileIn.files[0];
            if (bpFileNameLabelEl) bpFileNameLabelEl.textContent = f.name || 'mapping.csv';
            if (bpFileSizeLabelEl) {
                var kb = Math.max(1, Math.round((f.size || 0) / 1024));
                bpFileSizeLabelEl.textContent = kb + ' KB · Siap diproses';
            }
        }
    }

    if (bpDropzoneEl && fileIn) {
        bpDropzoneEl.addEventListener('click', function () { fileIn.click(); });
        fileIn.addEventListener('change', updateBpDropzone);
        bpDropzoneEl.addEventListener('dragover', function (e) {
            e.preventDefault();
            bpDropzoneEl.classList.add('is-dragover');
        });
        bpDropzoneEl.addEventListener('dragleave', function () {
            bpDropzoneEl.classList.remove('is-dragover');
        });
        bpDropzoneEl.addEventListener('drop', function (e) {
            e.preventDefault();
            bpDropzoneEl.classList.remove('is-dragover');
            if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length) {
                fileIn.files = e.dataTransfer.files;
                updateBpDropzone();
            }
        });
    }

    function refreshSummary() {
        var total = bulkRows.length;
        var matched = 0;
        var missing = 0;
        var selected = 0;
        bulkRows.forEach(function (r) {
            if (r.exists || r.manual_id) matched++; else missing++;
            if (r.checked) selected++;
        });

        summaryBadges.innerHTML = '';
        [
            { cls: 'is-total', text: 'Total: ', count: total },
            { cls: 'is-ok', text: 'Sesuai: ', count: matched },
            { cls: 'is-err', text: 'Perlu Dicek: ', count: missing },
            { cls: 'is-sel', text: 'Terpilih: ', count: selected }
        ].forEach(function (b) {
            var sp = document.createElement('span');
            sp.className = 'bp-pill ' + b.cls;
            sp.appendChild(document.createTextNode(b.text));
            var st = document.createElement('strong');
            st.textContent = String(b.count);
            sp.appendChild(st);
            summaryBadges.appendChild(sp);
        });

        if (btnSave) {
            btnSave.innerHTML = '<i class="bi bi-check2-circle me-1"></i> Konfirmasi &amp; Update (' + selected + ')';
            btnSave.disabled = (selected === 0);
        }

        if (checkAllBox) {
            checkAllBox.checked = (total > 0 && selected === total);
        }
    }

    function renderTable() {
        if (window.jQuery && $.fn.select2) {
            $(tbodyEl).find('select.bulk-portal-select').each(function () {
                if ($(this).hasClass('select2-hidden-accessible')) {
                    $(this).select2('destroy');
                }
            });
        }
        tbodyEl.innerHTML = '';
        bulkRows.forEach(function (row, idx) {
            var tr = document.createElement('tr');
            if (!row.exists && !row.manual_id) {
                tr.className = 'is-missing';
            }

            // Checkbox
            var tdChk = document.createElement('td');
            tdChk.className = 'text-center';
            var chk = document.createElement('input');
            chk.type = 'checkbox';
            chk.name = 'id_selected[]';
            chk.value = String(idx);
            chk.className = 'form-check-input bp-check';
            chk.checked = !!row.checked;
            chk.addEventListener('change', function () {
                row.checked = chk.checked;
                refreshSummary();
            });
            tdChk.appendChild(chk);
            tr.appendChild(tdChk);

            // Judul / Manual Select
            var tdJudul = document.createElement('td');
            if (row.exists) {
                var meta = document.createElement('div');
                meta.className = 'd-flex align-items-center gap-1 mb-1';
                var bId = document.createElement('span');
                bId.className = 'bp-meta-chip bp-meta-id';
                bId.textContent = 'ID: ' + row.id_tabel;
                meta.appendChild(bId);
                if (row.no_tabel) {
                    var bNo = document.createElement('span');
                    bNo.className = 'bp-meta-chip bp-meta-no';
                    bNo.textContent = 'No. ' + row.no_tabel;
                    meta.appendChild(bNo);
                }
                var ttl = document.createElement('div');
                ttl.className = 'fw-medium text-dark';
                ttl.style.fontSize = '0.82rem';
                ttl.textContent = row.judul;
                var hid = document.createElement('input');
                hid.type = 'hidden';
                hid.name = 'id_tabel_final[' + idx + ']';
                hid.value = String(row.id_tabel);
                tdJudul.appendChild(meta);
                tdJudul.appendChild(ttl);
                tdJudul.appendChild(hid);
            } else {
                var warn = document.createElement('div');
                warn.className = 'fw-semibold mb-1';
                warn.style.cssText = 'font-size: 0.74rem; color: #b91c1c;';
                warn.textContent = 'Tidak Ditemukan: "' + row.input_key + '"';
                var sel = document.createElement('select');
                sel.name = 'id_tabel_final[' + idx + ']';
                sel.className = 'form-select form-select-sm text-xs bulk-portal-select';
                var optDef = document.createElement('option');
                optDef.value = '';
                optDef.textContent = '- Pilih tabel padanan DDA secara manual -';
                sel.appendChild(optDef);
                allTables.forEach(function (t) {
                    var opt = document.createElement('option');
                    opt.value = String(t.id);
                    opt.textContent = (t.no_tabel ? '[' + t.no_tabel + '] ' : '') + t.judul_ind;
                    if (String(row.manual_id || '') === String(t.id)) opt.selected = true;
                    sel.appendChild(opt);
                });
                var onManualSelectChange = function () {
                    row.manual_id = sel.value;
                    row.checked = (sel.value !== '');
                    chk.checked = row.checked;
                    tr.classList.toggle('is-missing', !row.exists && !row.manual_id);
                    refreshSummary();
                };
                if (window.jQuery && $.fn.select2) {
                    $(sel).on('change', onManualSelectChange);
                } else {
                    sel.addEventListener('change', onManualSelectChange);
                }
                tdJudul.style.maxWidth = '420px';
                tdJudul.appendChild(warn);
                tdJudul.appendChild(sel);
            }
            tr.appendChild(tdJudul);

            // ID Portal
            var tdPortal = document.createElement('td');
            var inp = document.createElement('input');
            inp.type = 'text';
            inp.name = 'portal_ids[' + idx + ']';
            inp.value = row.ids || '';
            inp.className = 'form-control form-control-sm font-monospace text-xs';
            inp.addEventListener('input', function () {
                row.ids = inp.value;
            });
            tdPortal.appendChild(inp);
            tr.appendChild(tdPortal);

            // Status
            var tdStatus = document.createElement('td');
            tdStatus.className = 'text-center';
            var st = document.createElement('span');
            if (row.exists) {
                st.className = 'bp-pill is-ok';
                st.textContent = 'Ditemukan';
            } else if (row.manual_id) {
                st.className = 'bp-pill is-manual';
                st.textContent = 'Dipilih Manual';
            } else {
                st.className = 'bp-pill is-err';
                st.textContent = 'Perlu Dicek';
            }
            tdStatus.appendChild(st);
            tr.appendChild(tdStatus);

            tbodyEl.appendChild(tr);
        });
        if (window.jQuery && $.fn.select2) {
            $(tbodyEl).find('select.bulk-portal-select').each(function () {
                $(this).select2({
                    theme: 'bootstrap-5',
                    dropdownParent: $(modalEl),
                    width: '100%',
                    placeholder: '- Cari nomor atau judul tabel DDA -',
                    allowClear: true
                }).on('select2:open', function () {
                    setTimeout(function () {
                        var sf = document.querySelector('#ModalBulkPortal .select2-search__field');
                        if (sf) sf.focus();
                    }, 10);
                });
            });
        }
        refreshSummary();
    }

    if (btnPreview) {
        btnPreview.addEventListener('click', function () {
            uploadErr.classList.add('d-none');
            if (!fileIn || !fileIn.files || !fileIn.files.length) {
                uploadErr.textContent = 'Pilih file CSV mapping terlebih dahulu.';
                uploadErr.classList.remove('d-none');
                return;
            }

            var fd = new FormData();
            fd.append(csrfName, getCsrfVal());
            fd.append('tahun', tahunIn ? tahunIn.value : '');
            fd.append('file_mapping', fileIn.files[0]);

            btnPreview.disabled = true;
            btnPreview.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Memproses...';

            fetch(previewUrl, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: fd
            })
            .then(function (res) {
                return res.json().then(function (data) { return { ok: res.ok, data: data }; });
            })
            .then(function (result) {
                if (result.data && result.data.csrf_token && result.data.csrf_hash) {
                    updateCsrf(result.data.csrf_token, result.data.csrf_hash);
                }
                if (!result.ok || !result.data || result.data.status !== 'ok') {
                    throw new Error((result.data && result.data.message) || 'Gagal memproses file CSV.');
                }
                allTables = result.data.all_tables || [];
                bulkRows = (result.data.rows || []).map(function (r) {
                    r.manual_id = '';
                    r.checked = !!r.exists;
                    return r;
                });
                saveErr.classList.add('d-none');
                renderTable();
                showStep(2);
            })
            .catch(function (err) {
                uploadErr.textContent = (err && err.message) ? err.message : 'Gagal memproses file.';
                uploadErr.classList.remove('d-none');
            })
            .finally(function () {
                btnPreview.disabled = false;
                btnPreview.innerHTML = '<i class="bi bi-search me-1"></i> Tarik Data &amp; Preview';
            });
        });
    }

    if (btnBack) {
        btnBack.addEventListener('click', function () {
            saveErr.classList.add('d-none');
            showStep(1);
        });
    }

    if (checkAllBox) {
        checkAllBox.addEventListener('change', function () {
            bulkRows.forEach(function (r) { r.checked = checkAllBox.checked; });
            renderTable();
        });
    }

    document.getElementById('btnBulkPortalSelectAll').addEventListener('click', function () {
        bulkRows.forEach(function (r) { r.checked = true; });
        renderTable();
    });
    document.getElementById('btnBulkPortalSelectNone').addEventListener('click', function () {
        bulkRows.forEach(function (r) { r.checked = false; });
        renderTable();
    });
    document.getElementById('btnBulkPortalSelectValid').addEventListener('click', function () {
        bulkRows.forEach(function (r) { r.checked = !!(r.exists || r.manual_id); });
        renderTable();
    });

    if (formEl) {
        formEl.addEventListener('submit', function (ev) {
            saveErr.classList.add('d-none');
            var chosen = bulkRows.filter(function (r) { return r.checked; });
            if (chosen.length === 0) {
                ev.preventDefault();
                saveErr.textContent = 'Centang minimal satu baris untuk diperbarui.';
                saveErr.classList.remove('d-none');
                return;
            }
            var invalid = chosen.some(function (r) {
                return (!r.exists && !r.manual_id) || !String(r.ids || '').trim();
            });
            if (invalid) {
                ev.preventDefault();
                saveErr.textContent = 'Pastikan semua baris yang dicentang sudah memiliki Tabel DDA dan ID Portal.';
                saveErr.classList.remove('d-none');
                return;
            }
            if (fileIn) fileIn.disabled = true;
            btnSave.disabled = true;
            btnSave.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...';
        });
    }

    modalEl.addEventListener('show.bs.modal', function () {
        if (formEl) formEl.reset();
        if (fileIn) fileIn.disabled = false;
        updateBpDropzone();
        bulkRows = [];
        allTables = [];
        if (tbodyEl) tbodyEl.innerHTML = '';
        uploadErr.classList.add('d-none');
        saveErr.classList.add('d-none');
        showStep(1);
    });
});
</script>

<!-- Modal Delete (BS5) -->
<div id="ModalDelete" class="modal fade" tabindex="-1" aria-hidden="true"></div>

<script type="text/javascript">
    $(document).ready(function() {
        // =====================================================================
        // FITUR LIVE SEARCH DENGAN DEBOUNCE (Pencarian Cepat & Ringan)
        // 1. Filter Lokal: Menyaring baris yang sedang tampil secara instan di layar.
        // 2. AJAX Server Search: Mengambil data pencarian tabel lengkap dari database 
        //    (melalui master_tabel/cari) setelah jeda ketik 450ms (debounce) agar tidak membebani server.
        // =====================================================================
        var searchTimer;
        var initialTableHtml = $("#tableMasterBody").html();
        var hasServerCari = <?php echo !empty($cari) ? 'true' : 'false'; ?>;
        var initialSummaryHtml = $("#mtPaginationSummary").html();
        var searchXhr = null;

        $("#inputSearchTabel").on("keyup", function() {
            var value = $(this).val();
            clearTimeout(searchTimer);

            if (value.length === 0) {
                if (searchXhr && searchXhr.readyState !== 4) {
                    searchXhr.abort();
                }
                if (hasServerCari) {
                    window.location.href = "<?php echo base_url('index.php/admin/master_tabel'); ?>";
                    return;
                }
                $("#tableMasterBody").html(initialTableHtml);
                $("#tableMasterBody tr").show();
                $("#mtPaginationSummary").html(initialSummaryHtml);
                $("#mtPaginationNav").removeClass("d-none");
                return;
            }
            
            // Filter Lokal (instant feedback pada halaman yang sedang dibuka)
            var lowerValue = value.toLowerCase();
            $("#tableMasterBody tr").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(lowerValue) > -1)
            });

            // AJAX Global Search ke database jika kata kunci >= 2 karakter
            searchTimer = setTimeout(function() {
                if (value.length >= 2) {
                    if (searchXhr && searchXhr.readyState !== 4) {
                        searchXhr.abort();
                    }
                    searchXhr = $.ajax({
                        url: "<?php echo base_URL(); ?>index.php/admin/master_tabel/cari",
                        type: "POST",
                        data: { q: value },
                        success: function(response) {
                            $("#tableMasterBody").html(response);
                            var rowCount = $("#tableMasterBody tr").filter(function() {
                                return $(this).find("td").length > 1;
                            }).length;
                            $("#mtPaginationSummary").html('Menampilkan <strong>' + rowCount + '</strong> hasil pencarian');
                            $("#mtPaginationNav").addClass("d-none");
                        }
                    });
                }
            }, 450);
        });

        // =====================================================================
        // MODAL KONFIRMASI HAPUS TABEL (AJAX Modal Loader)
        // Memuat konten view konfirmasi penghapusan aman dari controller master_tabel/del/
        // =====================================================================
        $(document).on("click", ".open_modal", function(e) {
            e.preventDefault();
            var m = $(this).attr("id");

            // Tutup dropdown Bootstrap yang aktif agar tidak macet / membeku di layar
            var dropdownBtn = $(this).closest('.dropdown').find('[data-bs-toggle="dropdown"]')[0];
            if (dropdownBtn) {
                var dd = bootstrap.Dropdown.getInstance(dropdownBtn);
                if (dd) {
                    dd.hide();
                }
            }

            // Panggil form dialog konfirmasi hapus via AJAX
            $.ajax({
                url: "<?php echo base_url(); ?>index.php/admin/master_tabel/del/",
                type: "GET",
                data: {
                    delete_id: m
                },
                success: function(ajaxData) {
                    var modalEl = document.getElementById('ModalDelete');
                    $(modalEl).html(ajaxData);
                    var bsModal = bootstrap.Modal.getOrCreateInstance(modalEl);
                    bsModal.show();
                }
            });
        });

        // Bersihkan isi modal dan backdrop sisa agar halaman tidak freeze/blur saat modal ditutup
        $('#ModalDelete').on('hidden.bs.modal', function () {
            $(this).empty();
            $('.modal-backdrop').remove();
            $('body').removeClass('modal-open').css({ overflow: '', paddingRight: '' });
        });

        // =====================================================================
        // CUSTOM FILTER DROPDOWN: SEARCH, CHECKBOX LIST, BATAL & TERAPKAN
        // Mengimplementasikan perilaku filter sesuai referensi gambar:
        // - Live search instan pada daftar item dropdown
        // - Checkbox 'Semua' yang sinkron dengan seluruh opsi aktif
        // - Tombol 'Batal' mengembalikan pilihan ke kondisi awal sebelum dropdown dibuka
        // - Tombol 'Terapkan' memproses filter multi-select & submit form secara rapi
        // - Cascading Filter: Filter Jenis & Bidang secara cerdas menyaring opsi Instansi
        // =====================================================================

        // Fungsi Sinkronisasi Cascading Filter (Jenis & Tim -> Instansi)
        function syncCascadingFilters() {
            var $jenisDropdown = $('.custom-filter-dropdown[data-filter-type="jenis"]');
            var $bidangDropdown = $('.custom-filter-dropdown[data-filter-type="bidang"]');
            var $opdDropdown = $('.custom-filter-dropdown[data-filter-type="opd"]');

            if ($opdDropdown.length === 0) return;

            // Evaluasi pilihan Jenis
            var isJenisAll = $jenisDropdown.find('.check-all').is(':checked') || 
                             $jenisDropdown.find('.check-item:checked').length === 0 || 
                             $jenisDropdown.find('.check-item:checked').length === $jenisDropdown.find('.check-item').length;
            var activeJenis = isJenisAll ? 'all' : $jenisDropdown.find('.check-item:checked').map(function() { return $(this).val(); }).get();

            // Evaluasi pilihan Bidang / Tim
            var isBidangAll = $bidangDropdown.find('.check-all').is(':checked') || 
                              $bidangDropdown.find('.check-item:checked').length === 0 || 
                              $bidangDropdown.find('.check-item:checked').length === $bidangDropdown.find('.check-item').length;
            var activeBidang = isBidangAll ? 'all' : $bidangDropdown.find('.check-item:checked').map(function() { return $(this).val(); }).get();

            var $opdItems = $opdDropdown.find('.dropdown-checkbox-list .dropdown-item-check:not(.item-all)');
            var totalVisibleTables = 0;

            $opdItems.each(function() {
                var itemJenis = $(this).attr('data-jenis');
                var itemTim = $(this).attr('data-tim');

                var matchJenis = (activeJenis === 'all') || (activeJenis.indexOf(itemJenis) > -1);
                var matchBidang = (activeBidang === 'all') || (activeBidang.indexOf(itemTim) > -1);

                if (matchJenis && matchBidang) {
                    $(this).removeClass('cascaded-out').show();
                    var countMatch = $(this).find('.item-count').text().replace(/[^0-9]/g, '');
                    totalVisibleTables += parseInt(countMatch || 0, 10);
                } else {
                    $(this).addClass('cascaded-out').hide();
                    // Uncheck item yang tidak cocok dengan filter Jenis/Tim yang aktif
                    $(this).find('.check-item').prop('checked', false);
                }
            });

            // Update teks total counter pada opsi 'Semua' di dropdown Instansi
            var formattedTotal = new Intl.NumberFormat('id-ID').format(totalVisibleTables);
            $opdDropdown.find('.item-all .item-count').text('(' + formattedTotal + ')');

            // Sinkronisasi status master 'Semua' pada dropdown Instansi
            var visibleItems = $opdItems.not('.cascaded-out').length;
            var visibleChecked = $opdItems.not('.cascaded-out').find('.check-item:checked').length;
            $opdDropdown.find('.check-all').prop('checked', visibleItems > 0 && visibleItems === visibleChecked);
        }

        // Jalankan sinkronisasi cascading filter saat halaman dimuat
        syncCascadingFilters();

        // Hubungkan perubahan pada dropdown Jenis & Bidang ke Cascading Filter
        $(document).on('change', '.custom-filter-dropdown[data-filter-type="jenis"] input[type="checkbox"], .custom-filter-dropdown[data-filter-type="bidang"] input[type="checkbox"]', function() {
            syncCascadingFilters();
        });

        // Cegah tombol Enter pada kotak pencarian dropdown memicu submit form
        $(document).on('keydown', '.dropdown-search-box', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                return false;
            }
        });

        // Simpan status checkbox saat dropdown mulai dibuka agar bisa di-revert saat 'Batal'
        $(document).on('show.bs.dropdown', '.custom-filter-dropdown', function() {
            var $dropdown = $(this);
            var $menu = $dropdown.find('.custom-filter-menu');
            var ddBtn = $dropdown.find('.filter-trigger-btn')[0];

            // Pasang strategi floating 'fixed' dan auto-flip pada Popper instance
            if (ddBtn && typeof bootstrap !== 'undefined') {
                var dd = bootstrap.Dropdown.getInstance(ddBtn);
                if (dd) {
                    dd._config.popperConfig = {
                        strategy: 'fixed',
                        modifiers: [
                            {
                                name: 'flip',
                                options: {
                                    fallbackPlacements: ['top-start', 'top', 'bottom-start']
                                }
                            },
                            {
                                name: 'preventOverflow',
                                options: {
                                    boundary: 'viewport',
                                    padding: 12
                                }
                            }
                        ]
                    };
                }
            }

            var itemStates = [];
            $menu.find('.check-item').each(function() {
                itemStates.push($(this).is(':checked'));
            });

            $dropdown.data('initial-states', {
                all: $menu.find('.check-all').is(':checked'),
                items: itemStates
            });

            // Reset input search dan tampilkan seluruh baris yang lolos cascading filter
            $menu.find('.dropdown-search-box').val('');
            $menu.find('.dropdown-item-check:not(.cascaded-out)').show();
        });

        // Live filter saat mengetik di kotak pencarian dropdown
        $(document).on('input', '.dropdown-search-box', function() {
            var query = $(this).val().toLowerCase().trim();
            var $list = $(this).closest('.custom-filter-menu').find('.dropdown-checkbox-list');

            $list.find('.dropdown-item-check:not(.item-all)').each(function() {
                if ($(this).hasClass('cascaded-out')) {
                    $(this).hide();
                    return;
                }
                var text = $(this).find('.item-label').text().toLowerCase();
                if (query === '' || text.indexOf(query) > -1) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        // Toggle 'Semua' master checkbox
        $(document).on('change', '.check-all', function() {
            var isChecked = $(this).is(':checked');
            var $menu = $(this).closest('.custom-filter-menu');
            $menu.find('.dropdown-item-check:not(.cascaded-out) .check-item').prop('checked', isChecked);
        });

        // Sinkronisasi status 'Semua' jika checkbox individual diubah
        $(document).on('change', '.check-item', function() {
            var $menu = $(this).closest('.custom-filter-menu');
            var totalItems = $menu.find('.dropdown-item-check:not(.cascaded-out) .check-item').length;
            var totalChecked = $menu.find('.dropdown-item-check:not(.cascaded-out) .check-item:checked').length;

            $menu.find('.check-all').prop('checked', totalItems > 0 && totalItems === totalChecked);
        });

        // Tombol Batal: kembalikan state pilihan ke saat dropdown dibuka lalu tutup menu
        $(document).on('click', '.btn-dropdown-cancel', function(e) {
            e.preventDefault();
            var $dropdown = $(this).closest('.custom-filter-dropdown');
            var $menu = $dropdown.find('.custom-filter-menu');

            var initialStates = $dropdown.data('initial-states');
            if (initialStates) {
                $menu.find('.check-item').each(function(idx) {
                    $(this).prop('checked', initialStates.items[idx] !== undefined ? initialStates.items[idx] : true);
                });
                $menu.find('.check-all').prop('checked', initialStates.all);
            }

            // Bersihkan pencarian
            $menu.find('.dropdown-search-box').val('');
            $menu.find('.dropdown-item-check:not(.cascaded-out)').show();

            // Tutup dropdown
            var ddBtn = $dropdown.find('.filter-trigger-btn')[0];
            if (ddBtn) {
                var instance = bootstrap.Dropdown.getInstance(ddBtn);
                if (instance) {
                    instance.hide();
                }
            }

            // Resync jika dropdown jenis atau bidang dibatalkan
            if ($dropdown.data('filter-type') === 'jenis' || $dropdown.data('filter-type') === 'bidang') {
                syncCascadingFilters();
            }
        });

        // Tombol Terapkan: trigger submit pada form filter
        $(document).on('click', '.btn-dropdown-apply', function(e) {
            e.preventDefault();
            $('#formFilterMaster').submit();
        });

        // Normalisasi parameter sebelum form filter disubmit agar URL tetap bersih & efisien
        $('#formFilterMaster').on('submit', function() {
            $('.custom-filter-dropdown').each(function() {
                var $dropdown = $(this);
                var filterType = $dropdown.data('filter-type');
                var $checkAll = $dropdown.find('.check-all');
                var $activeItems = $dropdown.find('.dropdown-item-check:not(.cascaded-out) .check-item');
                var $checkedItems = $activeItems.filter(':checked');

                // Nonaktifkan semua checkbox yang ter-filter keluar (cascaded-out) agar tidak ikut terkirim
                $dropdown.find('.dropdown-item-check.cascaded-out .check-item').prop('disabled', true);

                // Bersihkan fallback hidden input sebelumnya jika ada
                $dropdown.find('input[type="hidden"].fallback-all').remove();

                // Jika 'Semua' dicentang, atau seluruh item aktif tercentang, atau tidak ada yang tercentang:
                // kirim filter_{type}=all dan nonaktifkan individual checkboxes agar tidak membanjiri URL query string
                if ($checkAll.is(':checked') || $checkedItems.length === 0 || $checkedItems.length === $activeItems.length) {
                    $activeItems.prop('disabled', true);
                    $dropdown.append('<input type="hidden" class="fallback-all" name="filter_' + filterType + '" value="all">');
                } else {
                    $activeItems.prop('disabled', false);
                }
            });
        });
    });



</script>

<!-- MODAL TAMBAH / EDIT MASTER TABEL -->
<div id="ModalMasterTabel" class="modal fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 600px;">
        <form id="formMasterTabel" action="<?php echo base_url('index.php/admin/master_tabel/act_add'); ?>" method="post" class="modal-content shadow-lg overflow-hidden" style="border: 1px solid #e2e8f0; border-radius: 14px;">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="idp" id="mt_idp" value="">
            <input type="hidden" name="simpan_lanjut_generator" id="mt_simpan_lanjut_generator" value="0">
            <input type="hidden" name="conflict_resolution" id="mt_conflict_resolution" value="keep">

            <div class="modal-header bg-white" style="border-bottom: 1px solid #f1f5f9; padding: 14px 20px;">
                <div class="d-flex align-items-center gap-2">
                    <div class="d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px; border-radius: 9px; background: #eef4fb; color: #154679; font-size: 0.95rem;">
                        <i class="bi bi-table"></i>
                    </div>
                    <h5 class="modal-title mb-0" id="mtModalTitle" style="font-size: 0.95rem; font-weight: 600; color: #0f172a; letter-spacing: -0.01em;">Tambah Master Tabel</h5>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.72rem;"></button>
            </div>

            <div class="modal-body bg-white" style="padding: 16px 20px;">
                <div id="mtLoadError" class="alert alert-danger py-2 text-xs d-none"></div>

                <input type="hidden" name="no_tabel" id="mt_no_tabel" value="">
                <div class="mb-3">
                    <div class="row g-2">
                        <div class="col-5">
                            <label class="mt-aksara-label">Bab</label>
                            <select id="mt_bab_select" class="form-select">
                                <option value="">- Kosong -</option>
                                <?php foreach (($list_bab ?? []) as $babItem): ?>
                                    <option value="<?= esc($babItem['kode_bab'], 'attr'); ?>">
                                        <?= $babItem['kode_bab'] === '-' ? '-' : esc($babItem['kode_bab'] . '. ' . $babItem['nama_bab']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-5">
                            <label class="mt-aksara-label">Sub-bab</label>
                            <select id="mt_sub_bab_select" class="form-select" disabled>
                                <option value="">Tidak ada sub-bab</option>
                            </select>
                        </div>
                        <div class="col-2">
                            <label class="mt-aksara-label">No. Urut</label>
                            <input type="text" id="mt_no_urut" class="form-control mt-aksara-input text-center" style="font-variant-numeric: tabular-nums;" placeholder="1">
                        </div>
                    </div>
                    <div id="mt_no_tabel_suggestion" class="mt-sug-row d-none"></div>
                </div>
                <div class="mb-3">
                    <label class="mt-aksara-label">Instansi Penanggung Jawab</label>
                    <select name="id_unitkerja[]" id="mt_id_unitkerja" class="form-select form-select-sm" multiple="multiple" required>
                        <?php foreach (($list_opd ?? []) as $opdItem): ?>
                            <?php $ukCode = trim((string)($opdItem->id_unitkerja ?? '')); ?>
                            <option value="<?= esc($ukCode, 'attr'); ?>"><?= esc($opdItem->unitkerja_ind ?? $ukCode); ?> (<?= esc($ukCode); ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="mt-aksara-label">Judul Tabel (Indonesia)</label>
                        <textarea name="judul_ind" id="mt_judul_ind" required class="form-control mt-aksara-textarea" rows="2" placeholder="Masukkan judul tabel (Indonesia)..."></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="mt-aksara-label">Judul Tabel (English)</label>
                        <textarea name="judul_en" id="mt_judul_en" required class="form-control mt-aksara-textarea" rows="2" placeholder="Enter table title (English)..."></textarea>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="mt-aksara-label">Sumber Data</label>
                    <div class="mt-mode-pill">
                        <label class="mt-sumber-pill mb-0" data-val="api_kominfo">
                            <input class="d-none" type="radio" name="jenis_sumber" id="mt_sumber_api" value="api_kominfo" checked>
                            <i class="bi bi-link-45deg"></i> API Satu Data
                        </label>
                        <label class="mt-sumber-pill mb-0" data-val="dinamis">
                            <input class="d-none" type="radio" name="jenis_sumber" id="mt_sumber_dinamis" value="dinamis">
                            <i class="bi bi-boxes"></i> Tabel Dinamis
                        </label>
                    </div>
                </div>

                <!-- Konten API Satu Data -->
                <div id="mt_section_api">
                    <label class="mt-aksara-label d-flex align-items-center justify-content-between">
                        <span>ID / Link API Portal Satu Data Jateng</span>
                        <span id="mt_badge_uuid" class="d-none" style="padding: 2px 7px; border-radius: 6px; background: #eef4fb; border: 1px solid #c9dcf0; color: #154679; font-size: 0.7rem; font-weight: 600;">
                            UUID: <span id="mt_text_uuid"></span>
                        </span>
                    </label>
                    <input type="text" name="link_api" id="mt_link_api" class="form-control mt-aksara-input" placeholder="Tempel UUID dataset atau URL API Satu Data Jateng...">
                </div>

                <!-- Konten Tabel Dinamis -->
                <div id="mt_section_dinamis" class="d-none">
                    <div class="mt-dim-box">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                            <span style="font-size: 0.75rem; font-weight: 600; color: #334155;">Struktur Dimensi Matriks</span>
                            <a href="#" id="mt_generator_link" class="text-decoration-none fw-semibold d-none align-items-center gap-1" style="font-size: 0.75rem; color: #154679;">
                                Buka Generator <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                        <div id="mt_dimensi_summary" class="row g-2 d-none">
                            <div class="col-md-4">
                                <div class="mt-dim-item">
                                    <div class="mt-dim-label">Kolom</div>
                                    <div class="mt-dim-val" id="mt_dim_kolom">-</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mt-dim-item">
                                    <div class="mt-dim-label">Baris</div>
                                    <div class="mt-dim-val" id="mt_dim_baris">-</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mt-dim-item">
                                    <div class="mt-dim-label">Periode</div>
                                    <div class="mt-dim-val" id="mt_dim_periode">-</div>
                                </div>
                            </div>
                        </div>
                        <div id="mt_dimensi_hint" style="font-size: 0.76rem; color: #64748b;">
                            Dimensi kolom, baris, dan periode dapat dirakit melalui <strong>Generator Matriks</strong> setelah tabel disimpan.
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer justify-content-between" style="background: #f8fafc; border-top: 1px solid #f1f5f9; padding: 12px 20px;">
                <button type="button" class="btn mt-btn-cancel mb-0 shadow-none" data-bs-dismiss="modal">Batal</button>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" id="btnMtSaveGenerator" class="btn mt-btn-soft mb-0 d-none">
                        Simpan &amp; Buka Generator
                    </button>
                    <button type="submit" id="btnMtSave" class="btn mt-btn-solid mb-0">
                        Simpan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    #ModalMasterTabel .mt-aksara-label {
        display: block;
        font-size: 0.76rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 5px;
    }
    #ModalMasterTabel .mt-aksara-input {
        height: 35px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        padding: 0 10px !important;
        font-size: 0.8125rem !important;
        color: #0f172a !important;
        background: #ffffff !important;
        box-shadow: none !important;
    }
    #ModalMasterTabel .mt-aksara-input:focus {
        border-color: #154679 !important;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.1) !important;
    }
    #ModalMasterTabel .mt-aksara-input:disabled {
        background: #f8fafc !important;
        color: #94a3b8 !important;
    }
    #ModalMasterTabel .mt-aksara-textarea {
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        padding: 7px 10px !important;
        font-size: 0.8125rem !important;
        line-height: 1.4 !important;
        color: #0f172a !important;
        background: #ffffff !important;
        box-shadow: none !important;
    }
    #ModalMasterTabel .mt-aksara-textarea:focus {
        border-color: #154679 !important;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.1) !important;
    }
    #ModalMasterTabel .mt-sug-row {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        margin-top: 6px;
        font-size: 0.73rem;
        color: #64748b;
        font-variant-numeric: tabular-nums;
    }
    #ModalMasterTabel .mt-sug-last strong {
        color: #334155;
        font-weight: 600;
    }
    #ModalMasterTabel .btn-mt-apply-no {
        border: 1px solid #d5e4f3;
        background: #eef4fb;
        padding: 2px 9px;
        border-radius: 6px;
        color: #154679;
        font-size: 0.72rem;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }
    #ModalMasterTabel .btn-mt-apply-no:hover {
        background: #e1ecf8;
        border-color: #b7d0ea;
    }
    #ModalMasterTabel .mt-sug-ready {
        padding: 2px 8px;
        border-radius: 6px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #047857;
        font-size: 0.72rem;
        font-weight: 600;
    }
    #ModalMasterTabel .select2-container--bootstrap-5 {
        width: 100% !important;
    }
    #ModalMasterTabel .select2-container--bootstrap-5 .select2-selection--single {
        height: 35px !important;
        min-height: 35px !important;
        display: flex !important;
        align-items: center !important;
        border-radius: 8px !important;
        border: 1px solid #cbd5e1 !important;
        font-size: 0.8125rem !important;
        padding: 0 28px 0 10px !important;
        background-color: #ffffff !important;
    }
    #ModalMasterTabel .select2-container--bootstrap-5.select2-container--disabled .select2-selection--single {
        background-color: #f8fafc !important;
        color: #94a3b8 !important;
    }
    #ModalMasterTabel .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        line-height: 1.35 !important;
        padding-left: 0 !important;
        color: #0f172a !important;
        font-weight: 500 !important;
    }
    #ModalMasterTabel .select2-container--bootstrap-5.select2-container--focus .select2-selection,
    #ModalMasterTabel .select2-container--bootstrap-5.select2-container--open .select2-selection {
        border-color: #154679 !important;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.1) !important;
    }
    #ModalMasterTabel .select2-container--bootstrap-5 .select2-selection--multiple {
        min-height: 35px !important;
        height: auto !important;
        font-size: 0.8125rem !important;
        border: 1px solid #cbd5e1 !important;
        background-color: #ffffff !important;
        border-radius: 8px !important;
        padding: 3px 26px 3px 6px !important;
        display: flex !important;
        flex-wrap: wrap !important;
        align-items: center !important;
        gap: 4px !important;
    }
    #ModalMasterTabel .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__rendered {
        display: flex !important;
        flex-wrap: wrap !important;
        align-items: center !important;
        gap: 4px !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    #ModalMasterTabel .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice {
        font-size: 0.74rem !important;
        font-weight: 600 !important;
        padding: 2px 7px !important;
        margin: 0 !important;
        background-color: #eef4fb !important;
        border: 1px solid #c9dcf0 !important;
        color: #154679 !important;
        border-radius: 6px !important;
        line-height: 1.35 !important;
    }
    #ModalMasterTabel .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice__remove {
        color: #154679 !important;
        margin-right: 4px !important;
    }
    #ModalMasterTabel .select2-container--bootstrap-5 .select2-search--inline {
        margin: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
    }
    #ModalMasterTabel .select2-container--bootstrap-5 .select2-search--inline .select2-search__field {
        margin: 0 !important;
        padding: 0 4px !important;
        height: 22px !important;
        min-height: 22px !important;
        font-size: 0.8rem !important;
    }
    #ModalMasterTabel .select2-container--bootstrap-5 .select2-dropdown {
        z-index: 1065 !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.14) !important;
        padding: 0 !important;
        overflow: hidden !important;
    }
    #ModalMasterTabel .select2-container--bootstrap-5 .select2-search--dropdown {
        padding: 7px !important;
        background: #f8fafc !important;
        border-bottom: 1px solid #f1f5f9 !important;
    }
    #ModalMasterTabel .select2-container--bootstrap-5 .select2-search--dropdown .select2-search__field {
        border-radius: 6px !important;
        border: 1px solid #cbd5e1 !important;
        font-size: 0.78rem !important;
        padding: 5px 9px !important;
    }
    #ModalMasterTabel .select2-container--bootstrap-5 .select2-results__options {
        max-height: 200px !important;
        padding: 5px !important;
    }
    #ModalMasterTabel .select2-container--bootstrap-5 .select2-results__option {
        font-size: 0.8rem !important;
        line-height: 1.35 !important;
        padding: 7px 10px !important;
        border-radius: 6px !important;
        margin: 1px 0 !important;
        color: #334155 !important;
    }
    #ModalMasterTabel .select2-container--bootstrap-5 .select2-dropdown .select2-results__options .select2-results__option.select2-results__option--selected,
    #ModalMasterTabel .select2-container--bootstrap-5 .select2-dropdown .select2-results__options .select2-results__option[aria-selected="true"] {
        background-color: #eef4fb !important;
        color: #154679 !important;
        font-weight: 600 !important;
    }
    #ModalMasterTabel .select2-container--bootstrap-5 .select2-dropdown .select2-results__options .select2-results__option.select2-results__option--highlighted {
        background-color: #154679 !important;
        color: #ffffff !important;
    }
    #ModalMasterTabel .mt-dd-item {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
    }
    #ModalMasterTabel .mt-dd-code {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 24px;
        padding: 1px 6px;
        border-radius: 5px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #475569;
        font-size: 0.72rem;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
        flex-shrink: 0;
        line-height: 1.35;
    }
    #ModalMasterTabel .mt-dd-label {
        min-width: 0;
        line-height: 1.35;
    }
    #ModalMasterTabel .select2-selection__rendered .mt-dd-label {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    #ModalMasterTabel .select2-results__option--selected .mt-dd-code,
    #ModalMasterTabel .select2-results__option[aria-selected="true"] .mt-dd-code {
        background: #ffffff;
        border-color: #c9dcf0;
        color: #154679;
    }
    #ModalMasterTabel .select2-results__option--highlighted .mt-dd-code {
        background: rgba(255, 255, 255, 0.16) !important;
        border-color: rgba(255, 255, 255, 0.28) !important;
        color: #ffffff !important;
    }
    #ModalMasterTabel .form-control::placeholder,
    #ModalMasterTabel .select2-search__field::placeholder {
        color: #94a3b8;
        font-size: 0.8rem;
        opacity: 1;
    }
    #ModalMasterTabel .mt-mode-pill {
        display: grid;
        grid-template-columns: 1fr 1fr;
        background-color: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 3px;
        gap: 3px;
    }
    #ModalMasterTabel .mt-sumber-pill {
        height: 31px;
        border: none;
        background: transparent;
        border-radius: 7px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    #ModalMasterTabel .mt-sumber-pill:hover:not(.active) {
        color: #0f172a;
    }
    #ModalMasterTabel .mt-sumber-pill.active {
        background: #ffffff !important;
        color: #154679 !important;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08) !important;
    }
    #ModalMasterTabel .mt-dim-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 10px 12px;
    }
    #ModalMasterTabel .mt-dim-item {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        padding: 6px 9px;
    }
    #ModalMasterTabel .mt-dim-label {
        font-size: 0.67rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #64748b;
    }
    #ModalMasterTabel .mt-dim-val {
        font-size: 0.76rem;
        font-weight: 600;
        color: #0f172a;
        margin-top: 1px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #ModalMasterTabel .mt-btn-cancel {
        height: 34px;
        padding: 0 14px;
        border-radius: 8px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #475569;
        font-size: 0.8125rem;
        font-weight: 500;
    }
    #ModalMasterTabel .mt-btn-cancel:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    #ModalMasterTabel .mt-btn-soft {
        height: 34px;
        padding: 0 12px;
        border-radius: 8px;
        background: #eef4fb;
        border: 1px solid #c9dcf0;
        color: #154679;
        font-size: 0.8rem;
        font-weight: 600;
    }
    #ModalMasterTabel .mt-btn-soft:hover {
        background: #e1ecf8;
    }
    #ModalMasterTabel .mt-btn-solid {
        height: 34px;
        padding: 0 16px;
        border-radius: 8px;
        background: #154679;
        border: 1px solid #154679;
        color: #ffffff;
        font-size: 0.8125rem;
        font-weight: 600;
    }
    #ModalMasterTabel .mt-btn-solid:hover {
        background: #0f355c;
        border-color: #0f355c;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modalEl = document.getElementById('ModalMasterTabel');
    if (!modalEl) return;

    var bsModal = bootstrap.Modal.getOrCreateInstance(modalEl);
    var formEl = document.getElementById('formMasterTabel');
    var titleEl = document.getElementById('mtModalTitle');
    var idBadgeEl = document.getElementById('mtModalIdBadge');
    var errEl = document.getElementById('mtLoadError');
    var idpIn = document.getElementById('mt_idp');
    var noTabelIn = document.getElementById('mt_no_tabel');
    var babSelectEl = document.getElementById('mt_bab_select');
    var subBabSelectEl = document.getElementById('mt_sub_bab_select');
    var noUrutIn = document.getElementById('mt_no_urut');
    var noSugEl = document.getElementById('mt_no_tabel_suggestion');
    var babListData = <?php echo json_encode($list_bab ?? [], JSON_UNESCAPED_UNICODE); ?>;
    var judulIndIn = document.getElementById('mt_judul_ind');
    var judulEnIn = document.getElementById('mt_judul_en');
    var linkApiIn = document.getElementById('mt_link_api');
    var badgeUuidEl = document.getElementById('mt_badge_uuid');
    var textUuidEl = document.getElementById('mt_text_uuid');
    var secApi = document.getElementById('mt_section_api');
    var secDinamis = document.getElementById('mt_section_dinamis');
    var genLinkEl = document.getElementById('mt_generator_link');
    var dimSummaryEl = document.getElementById('mt_dimensi_summary');
    var dimHintEl = document.getElementById('mt_dimensi_hint');
    var btnSaveGen = document.getElementById('btnMtSaveGenerator');
    var simpanGenIn = document.getElementById('mt_simpan_lanjut_generator');

    var addAction = '<?php echo base_url('index.php/admin/master_tabel/act_add'); ?>';
    var editAction = '<?php echo base_url('index.php/admin/master_tabel/act_edt'); ?>';
    var detailBaseUrl = '<?php echo base_url('index.php/admin/ajax_detail_master_tabel'); ?>/';
    var lastNoUrl = '<?php echo base_url('index.php/admin/ajax_get_last_table_number'); ?>';
    var currentTA = '<?php echo esc($ta ?? date('Y'), 'js'); ?>';
    var noTabelTimer = null;

    if (window.jQuery && $.fn.select2) {
        $('#mt_id_unitkerja').select2({
            theme: 'bootstrap-5',
            dropdownParent: $(modalEl),
            width: '100%',
            placeholder: 'Pilih instansi penanggung jawab...',
            allowClear: true
        }).on('select2:open', function () {
            setTimeout(function () {
                var sf = document.querySelector('#ModalMasterTabel .select2-search__field');
                if (sf) sf.focus();
            }, 10);
        });
        function formatBabSubOption(state) {
            if (!state || !state.text) return state ? state.text : '';
            var text = String(state.text).trim();
            var m = text.match(/^([0-9]+(?:\.[0-9]+)*)\.\s+(.+)$/);
            if (!m) return text;
            var wrap = document.createElement('span');
            wrap.className = 'mt-dd-item';
            var codeEl = document.createElement('span');
            codeEl.className = 'mt-dd-code';
            codeEl.textContent = m[1];
            var labelEl = document.createElement('span');
            labelEl.className = 'mt-dd-label';
            labelEl.textContent = m[2];
            wrap.appendChild(codeEl);
            wrap.appendChild(labelEl);
            return wrap;
        }
        $('#mt_bab_select').select2({
            theme: 'bootstrap-5',
            dropdownParent: $(modalEl),
            width: '100%',
            minimumResultsForSearch: Infinity,
            templateResult: formatBabSubOption,
            templateSelection: formatBabSubOption
        });
        $('#mt_sub_bab_select').select2({
            theme: 'bootstrap-5',
            dropdownParent: $(modalEl),
            width: '100%',
            minimumResultsForSearch: Infinity,
            templateResult: formatBabSubOption,
            templateSelection: formatBabSubOption
        });
    }

    function setSumberUI(val) {
        var isDin = (val === 'dinamis');
        document.getElementById('mt_sumber_dinamis').checked = isDin;
        document.getElementById('mt_sumber_api').checked = !isDin;
        document.querySelectorAll('#ModalMasterTabel .mt-sumber-pill').forEach(function (pill) {
            pill.classList.toggle('active', pill.getAttribute('data-val') === val);
        });
        secApi.classList.toggle('d-none', isDin);
        secDinamis.classList.toggle('d-none', !isDin);
        btnSaveGen.classList.toggle('d-none', !isDin);
    }

    function updateUuidPreview() {
        var raw = (linkApiIn.value || '').trim();
        var m = raw.match(/[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}/i);
        if (m) {
            textUuidEl.textContent = m[0];
            badgeUuidEl.classList.remove('d-none');
        } else {
            badgeUuidEl.classList.add('d-none');
        }
    }

    function findBabObj(kodeBab) {
        for (var i = 0; i < babListData.length; i++) {
            if (String(babListData[i].kode_bab) === String(kodeBab)) return babListData[i];
        }
        return null;
    }

    function populateSubBabOptions(kodeBab, selectedSubKode) {
        subBabSelectEl.innerHTML = '';
        var babObj = findBabObj(kodeBab);
        var subs = (babObj && Array.isArray(babObj.sub_babs)) ? babObj.sub_babs : [];

        if (!kodeBab || kodeBab === '-' || subs.length === 0) {
            var emptyOpt = document.createElement('option');
            emptyOpt.value = '';
            emptyOpt.textContent = 'Tidak ada sub-bab';
            subBabSelectEl.appendChild(emptyOpt);
            subBabSelectEl.disabled = true;
            if (window.jQuery && $.fn.select2) {
                $('#mt_sub_bab_select').val('').trigger('change.select2');
            }
            return;
        }

        subs.forEach(function (sub) {
            var opt = document.createElement('option');
            opt.value = sub.kode_sub_bab;
            opt.textContent = sub.kode_sub_bab + '. ' + sub.nama_sub_bab;
            subBabSelectEl.appendChild(opt);
        });
        subBabSelectEl.disabled = false;

        if (selectedSubKode) {
            subBabSelectEl.value = selectedSubKode;
        }
        if (window.jQuery && $.fn.select2) {
            $('#mt_sub_bab_select').trigger('change.select2');
        }
    }

    function syncNoTabelFromPickers() {
        var kodeBab = (babSelectEl.value || '').trim();
        var kodeSub = (!subBabSelectEl.disabled ? (subBabSelectEl.value || '').trim() : '');
        var urut    = (!noUrutIn.disabled ? (noUrutIn.value || '').trim().replace(/^\.+|\.+$/g, '') : '');

        var assembled = '';
        if (kodeBab === '-') {
            assembled = '-';
        } else if (kodeBab !== '') {
            var prefix = (kodeSub !== '') ? kodeSub : kodeBab;
            assembled = (urut !== '') ? (prefix + '.' + urut) : '';
        }

        noTabelIn.value = assembled;
        fetchNoTabelSuggestion();
    }

    function onBabSelectChange(selectedSubKode) {
        var kodeBab = (babSelectEl.value || '').trim();
        populateSubBabOptions(kodeBab, selectedSubKode || '');

        babSelectEl.required = false;
        if (kodeBab === '' || kodeBab === '-') {
            noUrutIn.value = '';
            noUrutIn.disabled = true;
            noUrutIn.required = false;
        } else {
            noUrutIn.disabled = false;
            noUrutIn.required = true;
        }
        if (window.jQuery && $.fn.select2) {
            $('#mt_bab_select').trigger('change.select2');
        }
        syncNoTabelFromPickers();
    }

    function applyNoTabelToPickers(rawNoTabel) {
        var clean = String(rawNoTabel || '').trim().replace(/^\.+|\.+$/g, '');
        if (clean === '') {
            babSelectEl.value = '';
            babSelectEl.required = false;
            if (window.jQuery && $.fn.select2) {
                $('#mt_bab_select').val('').trigger('change.select2');
            }
            populateSubBabOptions('', '');
            noUrutIn.disabled = true;
            noUrutIn.required = false;
            noUrutIn.value = '';
            noTabelIn.value = '';
            return;
        }
        if (clean === '-' || clean === '-.-' || clean.indexOf('-.') === 0) {
            babSelectEl.value = '-';
            onBabSelectChange('');
            return;
        }

        var parts = clean.split('.');
        var babObj = findBabObj(parts[0]);
        if (!babObj) {
            babSelectEl.value = '';
            babSelectEl.required = false;
            if (window.jQuery && $.fn.select2) {
                $('#mt_bab_select').trigger('change.select2');
            }
            populateSubBabOptions('', '');
            noUrutIn.disabled = false;
            noUrutIn.required = false;
            noUrutIn.value = '';
            noTabelIn.value = clean;
            return;
        }

        babSelectEl.value = babObj.kode_bab;
        var subs = Array.isArray(babObj.sub_babs) ? babObj.sub_babs : [];
        if (subs.length > 0 && parts.length >= 3) {
            var candidateSub = parts[0] + '.' + parts[1];
            var hasSub = subs.some(function (s) { return String(s.kode_sub_bab) === candidateSub; });
            if (hasSub) {
                noUrutIn.value = parts.slice(2).join('.');
                onBabSelectChange(candidateSub);
                return;
            }
        }

        noUrutIn.value = parts.length >= 2 ? parts.slice(1).join('.') : '';
        onBabSelectChange('');
    }

    function fetchNoTabelSuggestion() {
        var kodeBab = (babSelectEl.value || '').trim();
        var kodeSub = (!subBabSelectEl.disabled ? (subBabSelectEl.value || '').trim() : '');
        if (!kodeBab || kodeBab === '-') {
            noSugEl.classList.add('d-none');
            noSugEl.textContent = '';
            return;
        }
        var prefix = (kodeSub !== '' ? kodeSub : kodeBab) + '.';
        var currentVal = (noTabelIn.value || '').trim();
        clearTimeout(noTabelTimer);
        noTabelTimer = setTimeout(function () {
            $.getJSON(lastNoUrl, { prefix: prefix, tahun: currentTA }, function (res) {
                noSugEl.textContent = '';
                if (res && res.status && res.has_tables) {
                    var lastSpan = document.createElement('span');
                    lastSpan.className = 'mt-sug-last';
                    lastSpan.appendChild(document.createTextNode('Terakhir '));
                    var boldLast = document.createElement('strong');
                    boldLast.textContent = String(res.last_no || '');
                    lastSpan.appendChild(boldLast);
                    noSugEl.appendChild(lastSpan);

                    if (currentVal !== res.next_no) {
                        var applyBtn = document.createElement('button');
                        applyBtn.type = 'button';
                        applyBtn.className = 'btn-mt-apply-no';
                        applyBtn.setAttribute('data-next', String(res.next_no || ''));
                        applyBtn.textContent = 'Pakai ' + String(res.next_no || '');
                        noSugEl.appendChild(applyBtn);
                    } else {
                        var readyBadge = document.createElement('span');
                        readyBadge.className = 'mt-sug-ready';
                        readyBadge.textContent = 'Siap dipakai';
                        noSugEl.appendChild(readyBadge);
                    }
                    noSugEl.classList.remove('d-none');
                } else {
                    noSugEl.classList.add('d-none');
                }
            });
        }, 250);
    }

    function resetModal(mode) {
        errEl.classList.add('d-none');
        simpanGenIn.value = '0';
        noSugEl.classList.add('d-none');
        noSugEl.innerHTML = '';
        if (mode === 'add') {
            formEl.action = addAction;
            titleEl.textContent = 'Tambah Master Tabel';
            if (idBadgeEl) idBadgeEl.classList.add('d-none');
            idpIn.value = '';
            noTabelIn.value = '';
            babSelectEl.value = '';
            babSelectEl.required = false;
            if (window.jQuery && $.fn.select2) {
                $('#mt_bab_select').val('').trigger('change.select2');
            }
            populateSubBabOptions('', '');
            noUrutIn.value = '';
            noUrutIn.disabled = true;
            noUrutIn.required = false;
            judulIndIn.value = '';
            judulEnIn.value = '';
            linkApiIn.value = '';
            if (window.jQuery && $.fn.select2) {
                $('#mt_id_unitkerja').val([]).trigger('change');
            }
            genLinkEl.classList.add('d-none');
            dimSummaryEl.classList.add('d-none');
            dimHintEl.classList.remove('d-none');
            setSumberUI('api_kominfo');
            updateUuidPreview();
        }
    }

    document.querySelectorAll('#ModalMasterTabel .mt-sumber-pill').forEach(function (pill) {
        pill.addEventListener('click', function () {
            setSumberUI(pill.getAttribute('data-val'));
        });
    });

    linkApiIn.addEventListener('input', updateUuidPreview);
    if (window.jQuery && $.fn.select2) {
        $('#mt_bab_select').on('change', function () {
            onBabSelectChange('');
        });
        $('#mt_sub_bab_select').on('change', syncNoTabelFromPickers);
    } else {
        babSelectEl.addEventListener('change', function () {
            onBabSelectChange('');
        });
        subBabSelectEl.addEventListener('change', syncNoTabelFromPickers);
    }
    noUrutIn.addEventListener('input', syncNoTabelFromPickers);
    $(document).on('click', '.btn-mt-apply-no', function () {
        applyNoTabelToPickers($(this).data('next'));
    });

    btnSaveGen.addEventListener('click', function () {
        simpanGenIn.value = '1';
        if (babSelectEl.value) syncNoTabelFromPickers();
        if (formEl.reportValidity()) formEl.submit();
    });

    formEl.addEventListener('submit', function () {
        if (babSelectEl.value) syncNoTabelFromPickers();
        if (simpanGenIn.value !== '1') simpanGenIn.value = '0';
    });

    var btnTambah = document.getElementById('btnTambahMasterTabel');
    if (btnTambah) {
        btnTambah.addEventListener('click', function () {
            resetModal('add');
            bsModal.show();
        });
    }

    $(document).on('click', '.btn-edit-master-tabel', function (e) {
        e.preventDefault();
        var id = $(this).data('id');
        if (!id) return;
        resetModal('add');
        formEl.action = editAction;
        titleEl.textContent = 'Edit Master Tabel';
        if (idBadgeEl) {
            idBadgeEl.textContent = '#' + id;
            idBadgeEl.classList.remove('d-none');
        }

        fetch(detailBaseUrl + encodeURIComponent(id), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (!res || res.status !== 'ok' || !res.data) {
                    throw new Error((res && res.message) || 'Gagal memuat detail tabel.');
                }
                var d = res.data;
                idpIn.value = d.id;
                applyNoTabelToPickers(d.no_tabel || '');
                judulIndIn.value = d.judul_ind || '';
                judulEnIn.value = d.judul_en || '';
                linkApiIn.value = d.link_api || '';
                if (window.jQuery && $.fn.select2) {
                    $('#mt_id_unitkerja').val(d.unitkerja_list || []).trigger('change');
                }
                setSumberUI(d.jenis_sumber === 'dinamis' ? 'dinamis' : 'api_kominfo');
                updateUuidPreview();

                if (d.generator_url) {
                    genLinkEl.href = d.generator_url;
                    genLinkEl.classList.remove('d-none');
                    genLinkEl.classList.add('d-inline-flex');
                }
                document.getElementById('mt_dim_kolom').textContent = d.nama_karakteristik_ind || 'Belum ditentukan';
                document.getElementById('mt_dim_baris').textContent = d.nama_baris_ind || 'Belum ditentukan';
                document.getElementById('mt_dim_periode').textContent = d.nama_periode_ind || 'Belum ditentukan';
                dimSummaryEl.classList.remove('d-none');
                dimHintEl.classList.add('d-none');

                bsModal.show();
            })
            .catch(function (err) {
                errEl.textContent = err.message || 'Gagal memuat data tabel.';
                errEl.classList.remove('d-none');
                bsModal.show();
            });
    });
});
</script>

