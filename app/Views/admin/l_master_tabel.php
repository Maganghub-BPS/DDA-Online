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
        max-height: calc(100vh - 82px) !important;
        min-height: 0 !important;
        display: flex;
        flex-direction: column;
        flex-shrink: 0 !important;
    }

    /* Kontainer scroll internal Master Tabel */
    .table-scroll-container {
        height: auto !important;
        max-height: calc(100vh - 82px - 65px) !important;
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
        font-size: var(--fs-xs) !important;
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
        border: 1px solid #d2d6da !important;
        color: #344767 !important;
        font-size: 0.85rem !important;
        border-radius: 0.5rem !important;
        padding: 0.45rem 0.75rem !important;
        min-height: 42px;
        height: auto;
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
<div class="card border-0 shadow-sm border-radius-2xl mb-0" id="mainMasterTabelCard" style="height: auto; max-height: calc(100vh - 82px); min-height: 0; display: flex; flex-direction: column; overflow: visible; flex-shrink: 0;">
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
                    <a href="<?php echo base_url('admin/master_bab'); ?>" class="btn btn-sm px-3 mb-0 shadow-none d-inline-flex align-items-center gap-1 fw-semibold" style="background: #eef4fb; color: #154679; border: 1px solid #c9dcf0; height: 35px; border-radius: 8px; font-size: var(--fs-sm);">
                        <i class="bi bi-list-nested"></i>
                        <span>Bab &amp; Sub-Bab</span>
                    </a>
                <?php endif; ?>

                <!-- Menu Aksi Sekunder (Tabel Usulan & Bulk Portal) -->
                <div class="dropdown">
                    <button type="button" class="btn btn-outline-secondary btn-sm border shadow-none px-3 mb-0 fw-semibold d-inline-flex align-items-center gap-1 bg-white text-dark dropdown-toggle" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" style="height: 35px; border-radius: 8px; border-color: #cbd5e1 !important; font-size: var(--fs-sm);">
                        <span>Lainnya</span>
                    </button>
                    <ul class="dropdown-menu shadow-lg border rounded-3 p-1" style="min-width: 175px; border-color: #e2e8f0 !important;">
                        <li>
                            <a href="<?php echo base_URL(); ?>index.php/admin/master_tabel_opd/" class="dropdown-item rounded-2 py-2 px-2 d-flex align-items-center gap-2" style="font-size: var(--fs-sm); color: #334155; font-weight: 500;">
                                <i class="bi bi-patch-question text-secondary"></i>
                                <span>Tabel Usulan</span>
                            </a>
                        </li>
                        <li>
                            <button type="button" class="dropdown-item rounded-2 py-2 px-2 d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#ModalBulkPortal" style="font-size: var(--fs-sm); color: #334155; font-weight: 500;">
                                <i class="bi bi-cloud-upload text-secondary"></i>
                                <span>Bulk Portal</span>
                            </button>
                        </li>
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
                        <a href="<?php echo base_url(); ?>index.php/admin/master_tabel?action=reset" class="btn btn-link text-secondary text-xs mb-0 px-1 fw-bold text-decoration-none" title="Reset filter">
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
                        <th width="45" class="text-center py-2 text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ls-1">No</th>
                        <th width="95" class="valign-middle py-2 text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ls-1" style="white-space: nowrap;">No. Tabel</th>
                        <th class="valign-middle py-2 text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ls-1">Judul Tabel</th>
                        <th width="175" class="valign-middle py-2 text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ls-1">Sumber / Link</th>
                        <th width="220" class="valign-middle py-2 text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ls-1">Instansi / Tim</th>
                        <th width="65" class="valign-middle text-center py-2 text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ls-1">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableMasterBody" class="divide-y divide-gray-100 bg-white">
                    <?php
                    if (empty($data)) {
                        echo "<tr><td colspan='6' class='text-center py-5 text-secondary font-weight-bold opacity-5'><i class='bi bi-inbox fs-2 d-block mb-2'></i>Data tidak ditemukan</td></tr>";
                    } else {
                        $no = (int)($awal ?? 0) + 1;
                        foreach ($data as $b) {
                    ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="text-center">
                                    <span class="text-secondary text-xs"><?php echo $no; ?></span>
                                </td>
                                <td style="white-space: nowrap;">
                                    <span class="fw-semibold text-dark text-xs"><?php echo !empty($b->no_tabel) ? esc($b->no_tabel) : '-'; ?></span>
                                </td>
                                <td class="py-2">
                                    <?php
                                    $rowJudulInd = trim(str_ireplace('[PERIODE]', '', $b->judul_ind ?? ''));
                                    $rowJudulEnRaw = $b->judul_en ?: $b->judul_ind;
                                    $rowJudulEn = trim(str_ireplace('[PERIODE]', '', $rowJudulEnRaw ?? ''));
                                    ?>
                                    <div class="mb-0 fw-semibold text-dark text-wrap" style="max-width:440px; line-height: 1.4; font-size: 0.92rem;"><?php echo esc($rowJudulInd); ?></div>
                                    <div class="text-xxs text-secondary mb-0 fst-italic opacity-75 text-wrap mt-1" style="max-width:440px; line-height: 1.25;"><?php echo esc($rowJudulEn); ?></div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column gap-1">
                                        <?php 
                                        $is_dyn = (($b->jenis_sumber ?? '') === 'dinamis') || (empty($b->jenis_sumber) && !empty($b->is_dynamic));
                                        $id_gen_url = (int)$b->id;
                                        $api_uuid = trim((string)($b->id_api ?? ''));
                                        $api_link = trim((string)($b->link_api ?? ($b->link_tabel ?? '')));
                                        $is_portal = (!empty($api_uuid) || (!empty($api_link) && (stripos($api_link, 'portal') !== false || stripos($api_link, 'satudata') !== false || stripos($api_link, 'view_portal_tabel') !== false)));
                                        $is_sheet = (!empty($api_link) && (stripos($api_link, 'docs.google.com') !== false || stripos($api_link, 'spreadsheet') !== false));
                                        if ($is_dyn): 
                                        ?>
                                            <a href="<?php echo base_url('admin/generator_tabel/' . $id_gen_url); ?>" class="badge rounded-pill border-0 align-self-start fw-semibold text-white text-decoration-none shadow-xs" style="background: linear-gradient(135deg, #4f46e5, #7c3aed); font-size: var(--fs-xs); padding: 4px 10px;" title="Klik untuk mengelola matriks dinamis">
                                                Tabel Dinamis
                                            </a>
                                        <?php elseif ($is_portal): ?>
                                            <?php
                                            $display_api_label = $api_uuid;
                                            if ($display_api_label === '' && preg_match('/[?&]id=([^&]+)/i', $api_link, $mApiId)) {
                                                $display_api_label = trim(urldecode($mApiId[1]));
                                            }
                                            if ($display_api_label === '') {
                                                $display_api_label = str_replace('index.php/admin/', '', $api_link);
                                            }
                                            ?>
                                            <div class="d-inline-flex flex-column align-items-center align-self-start gap-1">
                                                <span class="badge rounded-pill bg-primary-soft text-primary border-primary-soft fw-semibold" style="font-size: var(--fs-xs); padding: 4px 10px;">
                                                    API Satu Data
                                                </span>
                                                <code class="text-xxs text-secondary text-truncate d-block text-center" style="max-width: 165px;" title="<?php echo esc($api_link ?: $api_uuid); ?>"><?php echo esc($display_api_label); ?></code>
                                            </div>
                                        <?php elseif ($is_sheet): ?>
                                            <a href="<?php echo esc($api_link); ?>" target="_blank" class="badge rounded-pill align-self-start fw-semibold text-decoration-none" style="background: #dcfce7; color: #15803d; font-size: var(--fs-xs); padding: 4px 10px;" title="Buka Spreadsheet">
                                                Spreadsheet
                                            </a>
                                        <?php elseif (!empty($api_link)): ?>
                                            <a href="<?php echo esc($api_link); ?>" target="_blank" class="badge rounded-pill align-self-start fw-semibold text-decoration-none" style="background: #eef4fb; color: #154679; font-size: var(--fs-xs); padding: 4px 10px;" title="Buka Link">
                                                Link Eksternal
                                            </a>
                                        <?php else: ?>
                                            <span class="badge rounded-pill align-self-start fw-semibold" style="background: #f1f5f9; color: #64748b; font-size: var(--fs-xs); padding: 4px 10px;">
                                                Belum Dikonfigurasi
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <?php if (!empty($b->kontributor_names) && count($b->kontributor_names) > 1): ?>
                                            <?php foreach ($b->kontributor_names as $kName): ?>
                                                <span class="text-xs fw-medium text-dark lh-sm mb-1"><?php echo esc($kName); ?></span>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <span class="text-xs fw-medium text-dark lh-sm"><?php echo esc($b->unitkerja_ind); ?></span>
                                        <?php endif; ?>
                                        <span class="d-inline-block align-self-start rounded-2 fw-bold mt-1 text-uppercase" style="background: #f1f5f9; color: #475569; font-size: var(--fs-2xs); padding: 2px 7px;"><?php echo esc($b->user_wali ?: 'NASIONAL'); ?></span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="dropdown">
                                        <button class="btn btn-link text-secondary mb-0 shadow-none border-0" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}'>
                                            <i class="bi bi-three-dots-vertical fs-6"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border p-1" style="min-width: 185px; border-radius: 12px; border-color: #e2e8f0 !important;">
                                            <li>
                                                <a href="#" class="dropdown-item rounded-2 py-2 px-2 d-flex align-items-center gap-2 btn-edit-master-tabel" data-id="<?php echo (int)$b->id; ?>" style="font-size: var(--fs-sm); color: #334155; font-weight: 500;">
                                                    <i class="bi bi-pencil text-secondary"></i>
                                                    <span>Edit Master</span>
                                                </a>
                                            </li>
                                            <?php if ($is_dyn): ?>
                                            <li>
                                                <a href="<?php echo base_url('admin/generator_tabel/' . $id_gen_url); ?>" class="dropdown-item rounded-2 py-2 px-2 d-flex align-items-center gap-2" style="font-size: var(--fs-sm); color: #334155; font-weight: 500;">
                                                    <i class="bi bi-grid text-secondary"></i>
                                                    <span>Generator Matriks</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="<?php echo base_url('admin/view_tabel_dinamis/' . $id_gen_url); ?>" class="dropdown-item rounded-2 py-2 px-2 d-flex align-items-center gap-2" style="font-size: var(--fs-sm); color: #334155; font-weight: 500;">
                                                    <i class="bi bi-table text-secondary"></i>
                                                    <span>Lihat Tabel</span>
                                                </a>
                                            </li>
                                            <?php elseif (!empty($api_uuid) || !empty($api_link)): ?>
                                            <li>
                                                <?php 
                                                $target_portal_url = !empty($api_link) 
                                                    ? (stripos($api_link, 'http') === 0 ? $api_link : base_url($api_link)) 
                                                    : base_url('admin/view_portal_tabel?id=' . urlencode($api_uuid));
                                                if (strpos($target_portal_url, 'view_portal_tabel') !== false && strpos($target_portal_url, 'table_id=') === false) {
                                                    $target_portal_url .= (strpos($target_portal_url, '?') !== false ? '&' : '?') . 'table_id=' . $b->id;
                                                }
                                                ?>
                                                <a href="<?php echo $target_portal_url; ?>" class="dropdown-item rounded-2 py-2 px-2 d-flex align-items-center gap-2" style="font-size: var(--fs-sm); color: #334155; font-weight: 500;">
                                                    <i class="bi bi-table text-secondary"></i>
                                                    <span>Lihat Tabel API</span>
                                                </a>
                                            </li>
                                            <?php endif; ?>
                                            <li>
                                                <hr class="dropdown-divider my-1 opacity-50">
                                            </li>
                                            <li>
                                                <a href="#" class="open_modal dropdown-item rounded-2 py-2 px-2 d-flex align-items-center gap-2 text-danger" id="<?php echo $b->id; ?>" style="font-size: var(--fs-sm); font-weight: 500;">
                                                    <i class="bi bi-trash"></i>
                                                    <span>Hapus Tabel</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                    <?php
                            $no++;
                        }
                    }
                    ?>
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
</style>

<!-- Modal Bulk Update Portal (2-Step: Upload CSV -> Preview & Simpan) -->
<div id="ModalBulkPortal" class="modal fade" tabindex="-1" aria-hidden="true">
    <div id="modalBulkPortalDialog" class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 560px; transition: max-width 0.2s ease;">
        <form id="formBulkPortal" action="<?php echo base_url(); ?>index.php/admin/bulk_portal_save" method="post" class="modal-content rounded-4 shadow-lg border-0 overflow-hidden">
            <input type="hidden" name="tahun" id="bulkPortalTahun" value="<?= esc($ta ?? session()->get('admin_ta') ?? date('Y')) ?>">
            <?php echo csrf_field(); ?>

            <div class="modal-header bg-white border-bottom py-3 px-4" style="border-color: #e2e8f0 !important;">
                <div class="d-flex align-items-center">
                    <div class="d-flex align-items-center justify-content-center border-radius-lg me-3 text-white flex-shrink-0" style="width: 38px; height: 38px; background: linear-gradient(135deg, #154679 0%, #1e5b99 100%); box-shadow: 0 4px 12px rgba(21, 70, 121, 0.18);">
                        <i class="bi bi-cloud-upload fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title mb-0 fw-bold text-dark">Bulk Update Portal</h5>
                    </div>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body px-4 py-3">
                <!-- Step 1: Upload CSV -->
                <div id="bulkPortalStep1">
                    <div class="p-3 rounded-3 border bg-light mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <div class="text-xs fw-bold text-dark">Template CSV Mapping Portal</div>
                            <div class="text-xxs text-secondary">DDA Tahun <b><?= esc($ta ?? session()->get('admin_ta') ?? date('Y')) ?></b> — kolom 1: ID/No/Judul Tabel, kolom 2: UUID/Link Portal.</div>
                        </div>
                        <a href="<?php echo base_url(); ?>index.php/admin/download_xlsx_template" class="btn btn-sm btn-outline-primary border-radius-lg mb-0">
                            <i class="bi bi-download me-1"></i> Download Template CSV
                        </a>
                    </div>

                    <div class="mb-2">
                        <label class="form-label text-xs fw-bold text-dark mb-1" for="bulkPortalFile">Pilih File Mapping (.csv)</label>
                        <input type="file" id="bulkPortalFile" name="file_mapping" class="form-control form-control-sm" accept=".csv,.txt">
                    </div>

                    <div id="bulkPortalUploadError" class="alert alert-danger py-2 px-3 text-xs mt-3 mb-0 d-none"></div>
                </div>

                <!-- Step 2: Preview & Konfirmasi -->
                <div id="bulkPortalStep2" class="d-none">
                    <div id="bulkPortalSaveError" class="alert alert-danger py-2 px-3 text-xs d-none mb-3"></div>

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div class="d-flex flex-wrap align-items-center gap-2" id="bulkPortalSummaryBadges"></div>
                        <div class="d-flex align-items-center gap-1">
                            <button type="button" id="btnBulkPortalSelectAll" class="btn btn-light btn-sm border text-xs px-2 py-1 mb-0">Semua</button>
                            <button type="button" id="btnBulkPortalSelectNone" class="btn btn-light btn-sm border text-xs px-2 py-1 mb-0">Batal Pilih</button>
                            <button type="button" id="btnBulkPortalSelectValid" class="btn btn-light btn-sm border text-xs px-2 py-1 mb-0">Hanya Sesuai</button>
                        </div>
                    </div>

                    <div class="table-responsive rounded-3 border" style="max-height: 360px; overflow-y: auto;">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="bg-light sticky-top">
                                <tr>
                                    <th width="40" class="text-center py-2">
                                        <input type="checkbox" class="form-check-input" id="bulkPortalCheckAll" title="Pilih semua">
                                    </th>
                                    <th class="text-xxs text-uppercase text-secondary fw-bold py-2">Judul Tabel (DDA)</th>
                                    <th width="260" class="text-xxs text-uppercase text-secondary fw-bold py-2">ID Portal Data Jateng</th>
                                    <th width="130" class="text-xxs text-uppercase text-secondary fw-bold py-2 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody id="bulkPortalPreviewBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-white border-top px-4 py-2 justify-content-between" style="border-color: #e2e8f0 !important;">
                <div>
                    <button type="button" id="btnBulkPortalCancel" class="btn btn-light btn-sm border text-secondary px-3 mb-0 shadow-none" data-bs-dismiss="modal">Batal</button>
                    <button type="button" id="btnBulkPortalBack" class="btn btn-light btn-sm border text-secondary px-3 mb-0 shadow-none d-none">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </button>
                </div>
                <div>
                    <button type="button" id="btnBulkPortalPreview" class="btn text-white btn-sm border-radius-lg px-4 py-2 mb-0" style="background: linear-gradient(135deg, #154679 0%, #1e5b9e 100%);">
                        <i class="bi bi-search me-1"></i> Tarik Data &amp; Preview
                    </button>
                    <button type="submit" id="btnBulkPortalSave" class="btn text-white btn-sm border-radius-lg px-4 py-2 mb-0 d-none" style="background: linear-gradient(135deg, #154679 0%, #1e5b9e 100%);">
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
            dialogEl.style.maxWidth = isStep2 ? '960px' : '560px';
        }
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
            { cls: 'bg-light text-dark border-light', text: 'Total: ' + total },
            { cls: 'bg-success-subtle text-success border-success-subtle', text: 'Sesuai: ' + matched },
            { cls: 'bg-danger-subtle text-danger border-danger-subtle', text: 'Perlu Dicek: ' + missing },
            { cls: 'bg-primary text-white border-primary', text: 'Terpilih: ' + selected }
        ].forEach(function (b) {
            var sp = document.createElement('span');
            sp.className = 'badge border px-2 py-1 text-xxs fw-semibold ' + b.cls;
            sp.textContent = b.text;
            summaryBadges.appendChild(sp);
        });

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
                tr.className = 'table-danger';
            }

            // Checkbox
            var tdChk = document.createElement('td');
            tdChk.className = 'text-center';
            var chk = document.createElement('input');
            chk.type = 'checkbox';
            chk.name = 'id_selected[]';
            chk.value = String(idx);
            chk.className = 'form-check-input';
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
                bId.className = 'badge bg-light text-dark border text-xxs';
                bId.textContent = 'ID: ' + row.id_tabel;
                meta.appendChild(bId);
                if (row.no_tabel) {
                    var bNo = document.createElement('span');
                    bNo.className = 'badge bg-primary-soft text-primary text-xxs';
                    bNo.textContent = 'No. ' + row.no_tabel;
                    meta.appendChild(bNo);
                }
                var ttl = document.createElement('div');
                ttl.className = 'text-xs fw-semibold text-dark';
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
                warn.className = 'text-xs fw-bold text-danger mb-1';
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
                    renderTable();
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
                st.className = 'badge bg-success-subtle text-success border border-success-subtle text-xxs px-2 py-1';
                st.textContent = 'Ditemukan';
            } else if (row.manual_id) {
                st.className = 'badge bg-info-subtle text-info border border-info-subtle text-xxs px-2 py-1';
                st.textContent = 'Dipilih Manual';
            } else {
                st.className = 'badge bg-danger-subtle text-danger border border-danger-subtle text-xxs px-2 py-1';
                st.textContent = 'Tidak Sesuai';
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
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 820px;">
        <form id="formMasterTabel" action="<?php echo base_url('index.php/admin/master_tabel/act_add'); ?>" method="post" class="modal-content rounded-4 shadow-lg border-0 overflow-hidden">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="idp" id="mt_idp" value="">
            <input type="hidden" name="simpan_lanjut_generator" id="mt_simpan_lanjut_generator" value="0">
            <input type="hidden" name="conflict_resolution" id="mt_conflict_resolution" value="keep">

            <div class="modal-header bg-white border-bottom py-3 px-4" style="border-color: #e2e8f0 !important;">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center border-radius-lg text-white flex-shrink-0" style="width: 38px; height: 38px; background: linear-gradient(135deg, #154679 0%, #1e5b99 100%); box-shadow: 0 4px 12px rgba(21, 70, 121, 0.18);">
                        <i class="bi bi-table fs-5"></i>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <h5 class="modal-title mb-0 font-weight-bolder text-dark" id="mtModalTitle" style="font-size: 1.05rem;">Tambah Master Tabel</h5>
                        <span class="badge bg-light text-secondary border text-xxs d-none" id="mtModalIdBadge">#0</span>
                    </div>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body bg-white px-4 py-3">
                <div id="mtLoadError" class="alert alert-danger py-2 text-xs d-none"></div>

                <input type="hidden" name="no_tabel" id="mt_no_tabel" value="">
                <style>
                    #ModalMasterTabel .select2-container--bootstrap-5 .select2-selection--single {
                        height: 38px !important;
                        min-height: 38px !important;
                        display: flex !important;
                        align-items: center !important;
                        border-radius: 0.6rem !important;
                        border: 1px solid #f1f1f1 !important;
                        font-size: 0.92rem !important;
                    }
                    #ModalMasterTabel .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
                        line-height: 1.4 !important;
                        padding-left: 0.25rem !important;
                    }
                </style>
                <div class="row g-2 mb-2">
                    <div class="col-md-5">
                        <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Bab</label>
                        <select id="mt_bab_select" class="form-select border-radius-lg">
                            <option value="">- Kosong -</option>
                            <?php foreach (($list_bab ?? []) as $babItem): ?>
                                <option value="<?= esc($babItem['kode_bab'], 'attr'); ?>">
                                    <?= $babItem['kode_bab'] === '-' ? '-' : esc($babItem['kode_bab'] . '. ' . $babItem['nama_bab']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Sub-bab</label>
                        <select id="mt_sub_bab_select" class="form-select border-radius-lg" disabled>
                            <option value="">Tidak ada sub-bab</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">No. Urut</label>
                        <input type="text" id="mt_no_urut" class="form-control border-radius-lg border border-gray-100 py-2 px-3 text-sm bg-white shadow-none" style="height: 38px;" placeholder="1">
                    </div>
                </div>
                <div id="mt_no_tabel_suggestion" class="mb-3 d-none"></div>
                <div class="mb-3">
                    <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Instansi Penanggung Jawab</label>
                    <select name="id_unitkerja[]" id="mt_id_unitkerja" class="form-select form-select-sm" multiple="multiple" required>
                        <?php foreach (($list_opd ?? []) as $opdItem): ?>
                            <?php $ukCode = trim((string)($opdItem->id_unitkerja ?? '')); ?>
                            <option value="<?= esc($ukCode, 'attr'); ?>"><?= esc($opdItem->unitkerja_ind ?? $ukCode); ?> (<?= esc($ukCode); ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Judul Tabel (Indonesia)</label>
                        <textarea name="judul_ind" id="mt_judul_ind" required class="form-control border-radius-lg border border-gray-100 py-2 px-3 text-sm bg-white shadow-none" rows="2" placeholder="Masukkan judul tabel (Indonesia)..."></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Judul Tabel (English)</label>
                        <textarea name="judul_en" id="mt_judul_en" required class="form-control border-radius-lg border border-gray-100 py-2 px-3 text-sm bg-white shadow-none" rows="2" placeholder="Enter table title (English)..."></textarea>
                    </div>
                </div>

                <div class="mb-2">
                    <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Sumber Data</label>
                    <div class="mt-mode-pill p-1 d-flex align-items-center gap-1 w-100">
                        <label class="btn btn-sm fw-semibold mt-sumber-pill flex-fill py-2 mb-0 d-flex align-items-center justify-content-center gap-1" data-val="api_kominfo" style="cursor: pointer;">
                            <input class="d-none" type="radio" name="jenis_sumber" id="mt_sumber_api" value="api_kominfo" checked>
                            <i class="bi bi-link-45deg"></i> API Satu Data
                        </label>
                        <label class="btn btn-sm fw-semibold mt-sumber-pill flex-fill py-2 mb-0 d-flex align-items-center justify-content-center gap-1" data-val="dinamis" style="cursor: pointer;">
                            <input class="d-none" type="radio" name="jenis_sumber" id="mt_sumber_dinamis" value="dinamis">
                            <i class="bi bi-boxes"></i> Tabel Dinamis
                        </label>
                    </div>
                </div>

                <!-- Konten API Satu Data -->
                <div id="mt_section_api" class="mt-3">
                    <label class="form-label text-xs fw-bold text-dark ps-1 d-flex align-items-center justify-content-between mb-1">
                        <span>ID / Link API Portal Satu Data Jateng</span>
                        <span id="mt_badge_uuid" class="badge bg-light text-primary border d-none" style="font-size: 11px;">
                            UUID: <span id="mt_text_uuid"></span>
                        </span>
                    </label>
                    <input type="text" name="link_api" id="mt_link_api" class="form-control border-radius-lg border border-gray-100 py-2 px-3 text-sm bg-white shadow-none" style="height: 38px;" placeholder="Tempel UUID dataset atau URL API Satu Data Jateng...">
                </div>

                <!-- Konten Tabel Dinamis -->
                <div id="mt_section_dinamis" class="mt-3 d-none">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                        <span class="text-xs text-dark fw-bold ps-1">Struktur Dimensi Matriks</span>
                        <a href="#" id="mt_generator_link" class="text-decoration-none fw-semibold text-xs d-none align-items-center gap-1" style="color: #154679;">
                            Buka Generator <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <div id="mt_dimensi_summary" class="row g-2 d-none">
                        <div class="col-md-4">
                            <div class="p-2 px-3 rounded-3 border bg-white h-100">
                                <div class="text-muted text-xxs fw-bold text-uppercase">Kolom</div>
                                <div class="fw-semibold text-dark text-xs text-truncate mt-1" id="mt_dim_kolom">-</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-2 px-3 rounded-3 border bg-white h-100">
                                <div class="text-muted text-xxs fw-bold text-uppercase">Baris</div>
                                <div class="fw-semibold text-dark text-xs text-truncate mt-1" id="mt_dim_baris">-</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-2 px-3 rounded-3 border bg-white h-100">
                                <div class="text-muted text-xxs fw-bold text-uppercase">Periode</div>
                                <div class="fw-semibold text-dark text-xs text-truncate mt-1" id="mt_dim_periode">-</div>
                            </div>
                        </div>
                    </div>
                    <div id="mt_dimensi_hint" class="text-muted text-xs ps-1">
                        Dimensi kolom, baris, dan periode dapat dirakit melalui <b>Generator Matriks</b> setelah tabel disimpan.
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-white border-top px-4 py-2 justify-content-between" style="border-color: #e2e8f0 !important;">
                <button type="button" class="btn btn-light btn-sm border text-secondary px-3 mb-0 shadow-none" data-bs-dismiss="modal">Batal</button>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" id="btnMtSaveGenerator" class="btn btn-outline-primary btn-sm border-radius-lg px-3 py-2 mb-0 d-none fw-semibold">
                        <i class="bi bi-boxes me-1"></i> Simpan &amp; Buka Generator
                    </button>
                    <button type="submit" id="btnMtSave" class="btn text-white btn-sm border-radius-lg px-4 py-2 mb-0" style="background: linear-gradient(135deg, #154679 0%, #1e5b9e 100%);">
                        <i class="bi bi-check2-circle me-1"></i> Simpan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    #ModalMasterTabel .select2-container--bootstrap-5 {
        width: 100% !important;
    }
    #ModalMasterTabel .select2-container--bootstrap-5 .select2-selection--multiple {
        min-height: 38px !important;
        height: auto !important;
        font-size: 0.85rem !important;
        border-color: #e2e8f0 !important;
        background-color: #ffffff !important;
        border-radius: 0.5rem !important;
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
        font-size: 0.75rem !important;
        font-weight: 600 !important;
        padding: 2px 8px !important;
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
        height: 24px !important;
        min-height: 24px !important;
        font-size: 0.8rem !important;
    }
    #ModalMasterTabel .select2-container--bootstrap-5 .select2-dropdown {
        z-index: 1065 !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 0.65rem !important;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.14) !important;
        padding: 4px 0 !important;
        overflow: hidden !important;
    }
    #ModalMasterTabel .select2-container--bootstrap-5 .select2-results__options {
        max-height: 220px !important;
        padding: 2px 6px !important;
    }
    #ModalMasterTabel .select2-container--bootstrap-5 .select2-results__option {
        font-size: 0.8rem !important;
        line-height: 1.35 !important;
        padding: 0.42rem 0.75rem !important;
        border-radius: 6px !important;
        margin: 2px 0 !important;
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
    #ModalMasterTabel .form-control::placeholder,
    #ModalMasterTabel .select2-search__field::placeholder {
        color: #94a3b8;
        font-size: 0.8rem;
        opacity: 1;
    }
    #ModalMasterTabel .mt-mode-pill {
        background-color: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }
    #ModalMasterTabel .mt-sumber-pill {
        color: #475569;
        background: transparent;
        border: none;
        border-radius: 9px !important;
        box-shadow: none !important;
        transition: all 0.2s ease;
    }
    #ModalMasterTabel .mt-sumber-pill:hover {
        color: #154679;
    }
    #ModalMasterTabel .mt-sumber-pill.active {
        background: linear-gradient(135deg, #154679 0%, #1e5b99 100%) !important;
        color: #ffffff !important;
        box-shadow: 0 3px 10px rgba(21, 70, 121, 0.22) !important;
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
        $('#mt_bab_select').select2({
            theme: 'bootstrap-5',
            dropdownParent: $(modalEl),
            width: '100%'
        });
        $('#mt_sub_bab_select').select2({
            theme: 'bootstrap-5',
            dropdownParent: $(modalEl),
            width: '100%'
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
                    var lastBadge = document.createElement('span');
                    lastBadge.className = 'badge bg-light text-secondary border px-2 py-1 me-1';
                    lastBadge.style.fontSize = '11px';
                    lastBadge.appendChild(document.createTextNode('Terakhir: '));
                    var boldLast = document.createElement('b');
                    boldLast.textContent = String(res.last_no || '');
                    lastBadge.appendChild(boldLast);
                    noSugEl.appendChild(lastBadge);

                    if (currentVal !== res.next_no) {
                        var applyBtn = document.createElement('button');
                        applyBtn.type = 'button';
                        applyBtn.className = 'btn btn-xs btn-outline-primary py-0 px-2 rounded-pill btn-mt-apply-no';
                        applyBtn.style.fontSize = '11px';
                        applyBtn.setAttribute('data-next', String(res.next_no || ''));
                        applyBtn.textContent = 'Pakai ' + String(res.next_no || '');
                        noSugEl.appendChild(applyBtn);
                    } else {
                        var readyBadge = document.createElement('span');
                        readyBadge.className = 'badge bg-success-subtle text-success border border-success-subtle px-2 py-1';
                        readyBadge.style.fontSize = '11px';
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
            idBadgeEl.classList.add('d-none');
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
        idBadgeEl.textContent = '#' + id;
        idBadgeEl.classList.remove('d-none');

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

