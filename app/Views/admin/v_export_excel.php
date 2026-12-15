<style>
    .aksara-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        overflow: hidden;
        height: calc(100vh - 118px);
        min-height: 500px;
        display: flex;
        flex-direction: column;
    }
    .exp-toolbar {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
        background: #ffffff;
    }
    .aksara-search-group {
        background: #f8fafc;
        height: 36px;
        border-radius: 8px;
        border: 1px solid #cbd5e1 !important;
        align-items: center;
        transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
    }
    .aksara-search-group:focus-within {
        border-color: #154679 !important;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.1) !important;
    }
    .aksara-search-group .form-control {
        font-size: var(--fs-sm);
        color: #0f172a;
        box-shadow: none !important;
    }
    .aksara-search-group .form-control::placeholder {
        color: #94a3b8;
    }
    .btn-aksara-primary {
        background-color: #154679 !important;
        border: none !important;
        color: #ffffff !important;
        height: 40px;
        border-radius: 9px !important;
        font-size: var(--fs-md) !important;
        font-weight: 600 !important;
        box-shadow: none !important;
        transition: background-color 0.15s ease;
    }
    .btn-aksara-primary:hover:not(:disabled) {
        background-color: #0f355c !important;
        color: #ffffff !important;
    }
    .btn-aksara-primary:disabled {
        background-color: #cbd5e1 !important;
        color: #64748b !important;
        opacity: 1;
        cursor: not-allowed;
    }
    .btn-aksara-outline {
        background: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        color: #334155 !important;
        height: 36px;
        border-radius: 8px !important;
        font-size: var(--fs-sm) !important;
        font-weight: 500 !important;
        white-space: nowrap;
        box-shadow: none !important;
        transition: all 0.15s ease;
    }
    .btn-aksara-outline:hover {
        background: #f8fafc !important;
        border-color: #94a3b8 !important;
        color: #0f172a !important;
    }
    .exp-dd-btn {
        height: 36px;
        border-radius: 8px;
        border: 1px solid #cbd5e1 !important;
        background: #ffffff !important;
        color: #334155 !important;
        font-size: var(--fs-sm);
        font-weight: 500;
        padding: 0 10px;
        gap: 8px;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .exp-dd-btn::after {
        display: none !important;
    }
    .exp-dd-chevron {
        font-size: 0.72rem;
        color: #94a3b8;
        transition: transform 0.18s ease, color 0.15s ease;
        flex-shrink: 0;
    }
    .exp-dd-btn[aria-expanded="true"] .exp-dd-chevron {
        transform: rotate(180deg);
        color: #154679;
    }
    .exp-dd-btn:hover:not(:disabled) {
        border-color: #94a3b8 !important;
        background: #f8fafc !important;
    }
    .exp-dd-btn:focus,
    .exp-dd-btn[aria-expanded="true"] {
        border-color: #154679 !important;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.1) !important;
    }
    .exp-dd-btn:disabled {
        background-color: #f8fafc !important;
        color: #94a3b8 !important;
        border-color: #e2e8f0 !important;
        cursor: not-allowed;
    }
    .exp-dd-menu {
        min-width: 240px;
        z-index: 1060;
        border: 1px solid #e2e8f0 !important;
        border-radius: 10px !important;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.1) !important;
        padding: 6px !important;
        overflow: hidden;
    }
    .exp-dd-search-wrap {
        padding: 2px 2px 6px;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 4px;
    }
    .exp-dd-search {
        width: 100%;
        height: 31px;
        padding: 4px 10px 4px 28px;
        font-size: 0.79rem;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: #f8fafc;
        color: #0f172a;
        outline: none;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .exp-dd-search:focus {
        border-color: #154679;
        background: #ffffff;
    }
    .exp-dd-search-icon {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 0.75rem;
        color: #94a3b8;
        pointer-events: none;
    }
    .exp-dd-list {
        max-height: 230px;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f8fafc;
    }
    .exp-dd-menu .dropdown-item {
        font-size: var(--fs-sm);
        font-weight: 500;
        color: #334155;
        border-radius: 7px;
        padding: 7px 10px;
        white-space: normal;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        transition: background-color 0.12s ease, color 0.12s ease;
    }
    .exp-dd-menu .dropdown-item:hover:not(.active) {
        background-color: #f8fafc;
        color: #0f172a;
    }
    .exp-dd-menu .dropdown-item.active,
    .exp-dd-menu .dropdown-item:active {
        background-color: #eef4fb;
        color: #154679;
        font-weight: 600;
    }
    .exp-dd-check {
        font-size: 0.85rem;
        color: #154679;
        opacity: 0;
        flex-shrink: 0;
    }
    .exp-dd-menu .dropdown-item.active .exp-dd-check {
        opacity: 1;
    }
    .exp-kode-badge {
        min-width: 28px;
        padding: 2px 6px;
        border-radius: 5px;
        background: #f1f5f9;
        color: #475569;
        font-size: 0.72rem;
        font-weight: 600;
        text-align: center;
        font-variant-numeric: tabular-nums;
        flex-shrink: 0;
    }
    .exp-dd-menu .dropdown-item.active .exp-kode-badge,
    .exp-dd-menu .dropdown-item:active .exp-kode-badge {
        background: #dce9f8;
        color: #154679;
    }
    .exp-check {
        width: 16px;
        height: 16px;
        border-radius: 4px;
        border: 1.5px solid #cbd5e1;
        cursor: pointer;
        margin-top: 0;
    }
    .exp-check:checked,
    .exp-check:indeterminate {
        background-color: #154679 !important;
        border-color: #154679 !important;
    }
    .exp-check:focus {
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.15) !important;
    }
    .exp-table-scroll {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        overflow-x: auto;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f8fafc;
    }
    .exp-table thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        background: #f8fafc;
        font-size: 0.72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        border-bottom: 1px solid #e2e8f0 !important;
        padding: 10px 12px;
    }
    .exp-table tbody td {
        padding: 10px 12px;
        border-bottom: 1px solid #f1f5f9 !important;
        vertical-align: middle;
        font-size: var(--fs-sm);
    }
    .exp-table tbody tr {
        cursor: pointer;
        transition: background-color 0.12s ease;
    }
    .exp-table tbody tr:hover {
        background-color: #f8fafc;
    }
    .exp-table tbody tr.is-selected {
        background-color: #f4f8fd;
    }
    .exp-no-cell {
        font-variant-numeric: tabular-nums;
        font-weight: 600;
        font-size: 0.8rem;
        color: #154679;
        white-space: nowrap;
    }
    .exp-title-text {
        font-weight: 500;
        color: #0f172a;
        line-height: 1.38;
    }
    .exp-table tbody tr.is-selected .exp-title-text {
        font-weight: 600;
    }
    .exp-inst-text {
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 2px;
    }
    .exp-src-badge {
        display: inline-block;
        font-size: 0.72rem;
        font-weight: 500;
        padding: 3px 9px;
        border-radius: 6px;
        white-space: nowrap;
    }
    .exp-src-dinamis {
        background: #eef4fb;
        color: #154679;
        border: 1px solid #dbeafe;
    }
    .exp-src-api {
        background: #f8fafc;
        color: #475569;
        border: 1px solid #e2e8f0;
    }
    .exp-config-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px;
        margin-bottom: 12px;
    }
    .exp-field-label {
        font-size: 0.74rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 4px;
        display: block;
    }
    .exp-count-pill {
        background: #eef4fb;
        color: #154679;
        font-size: 0.73rem;
        font-weight: 600;
        padding: 2px 9px;
        border-radius: 999px;
        font-variant-numeric: tabular-nums;
    }
    .exp-count-pill.is-full {
        background: #fef2f2;
        color: #b91c1c;
    }
    .exp-selected-scroll {
        flex: 1 1 auto;
        min-height: 120px;
        overflow-y: auto;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f8fafc;
    }
    .exp-sel-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 9px 11px;
        background: #ffffff;
        border-bottom: 1px solid #f1f5f9;
    }
    .exp-sel-item:last-child {
        border-bottom: none;
    }
    .exp-sel-code {
        background: #eef4fb;
        color: #154679;
        font-size: 0.72rem;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
        padding: 2px 7px;
        border-radius: 5px;
        flex-shrink: 0;
    }
    .exp-sel-title {
        font-size: 0.81rem;
        font-weight: 500;
        color: #0f172a;
        line-height: 1.3;
    }
    .btn-icon-aksara {
        width: 26px;
        height: 26px;
        padding: 0;
        border: none;
        border-radius: 6px;
        background: transparent;
        color: #94a3b8;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: all 0.12s ease;
    }
    .btn-icon-aksara:hover {
        background: #fef2f2;
        color: #b91c1c;
    }
    .btn-clear-aksara {
        font-size: 0.75rem;
        font-weight: 500;
        color: #b91c1c;
        background: transparent;
        border: none;
        padding: 2px 6px;
        border-radius: 6px;
        transition: background-color 0.12s ease;
    }
    .btn-clear-aksara:hover {
        background: #fef2f2;
    }
    .exp-limit-alert {
        background: #fffbeb;
        border: 1px solid #fde68a;
        color: #92400e;
        border-radius: 8px;
        padding: 7px 10px;
        font-size: 0.76rem;
        font-weight: 500;
    }
    .btn-filter-active {
        background: #eef4fb !important;
        border-color: #93c5fd !important;
        color: #154679 !important;
        font-weight: 600 !important;
    }
    .exp-filter-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 18px;
        height: 18px;
        padding: 0 5px;
        border-radius: 999px;
        background: #154679;
        color: #ffffff;
        font-size: 0.68rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }
    .exp-filter-popover {
        position: fixed;
        display: none;
        width: 340px;
        max-width: calc(100vw - 24px);
        z-index: 1080;
        padding: 14px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.14);
    }
    .exp-filter-popover.is-open {
        display: block;
    }
    .exp-nested-dd {
        position: relative;
    }
    .exp-nested-dd .exp-dd-menu {
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        min-width: 100%;
        display: none;
        z-index: 1090;
    }
    .exp-nested-dd .exp-dd-menu.is-open {
        display: block;
    }
    .exp-src-pills {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 4px;
        background: #f1f5f9;
        padding: 3px;
        border-radius: 8px;
    }
    .exp-src-pill-btn {
        border: none;
        background: transparent;
        color: #475569;
        font-size: 0.74rem;
        font-weight: 600;
        padding: 6px 4px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.12s ease;
    }
    .exp-src-pill-btn.active {
        background: #ffffff;
        color: #154679;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
    }
    .exp-active-strip {
        padding: 7px 14px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        font-size: 0.75rem;
    }
    .exp-active-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #eef4fb;
        color: #154679;
        border: 1px solid #c9dcf0;
        border-radius: 6px;
        padding: 2px 8px;
        font-weight: 500;
    }
    .exp-active-chip button {
        border: none;
        background: transparent;
        color: #154679;
        padding: 0;
        line-height: 1;
        font-size: 0.85rem;
        cursor: pointer;
    }
</style>

<div class="container-fluid p-0">
    <div class="row g-3">
        <!-- Panel Kiri: Filter & Tabel Data -->
        <div class="col-lg-8">
            <div class="aksara-card">
                <div class="exp-toolbar">
                    <div class="d-flex align-items-center gap-2">
                        <a href="<?= base_url('admin/master_tabel'); ?>" class="btn btn-aksara-outline px-2 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px;" title="Kembali ke Master Tabel">
                            <i class="bi bi-arrow-left"></i>
                        </a>

                        <!-- Search Box -->
                        <div class="input-group input-group-sm aksara-search-group px-2 py-0 flex-grow-1 min-w-0">
                            <span class="input-group-text bg-transparent border-0 py-0 ps-0 pe-2">
                                <i class="bi bi-search" style="font-size: var(--fs-sm); color: #94a3b8;"></i>
                            </span>
                            <input type="text" id="expSearchInput" class="form-control bg-transparent border-0 ps-0 py-1" placeholder="Cari nomor atau judul tabel...">
                        </div>

                        <!-- Popover Filter -->
                        <div class="position-relative flex-shrink-0">
                            <button type="button" id="btnExpFilter" class="btn btn-aksara-outline px-3 d-inline-flex align-items-center gap-2" aria-expanded="false">
                                <i class="bi bi-sliders2"></i>
                                <span>Filter</span>
                                <span class="exp-filter-badge d-none" id="expFilterCount">0</span>
                                <i class="bi bi-chevron-down" style="font-size: 0.7rem; color: #94a3b8;"></i>
                            </button>

                            <div class="exp-filter-popover" id="expFilterPopover">
                                <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom">
                                    <span style="font-size: 0.84rem; font-weight: 700; color: #0f172a;">Filter Daftar Tabel</span>
                                    <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" id="btnResetExpFilter" style="font-size: 0.76rem; color: #64748b;">Reset</button>
                                </div>

                                <!-- Dropdown Bab -->
                                <div class="mb-2">
                                    <label class="exp-field-label">Bab</label>
                                    <div class="exp-nested-dd">
                                        <button type="button" id="btnDdBab" class="btn btn-sm d-flex align-items-center justify-content-between w-100 exp-dd-btn" aria-expanded="false">
                                            <span class="text-truncate" id="labelDdBab">Semua Bab</span>
                                            <i class="bi bi-chevron-down exp-dd-chevron"></i>
                                        </button>
                                        <div class="dropdown-menu exp-dd-menu" id="menuDdBab">
                                            <div class="exp-dd-search-wrap">
                                                <div class="position-relative">
                                                    <i class="bi bi-search exp-dd-search-icon"></i>
                                                    <input type="text" class="exp-dd-search" placeholder="Cari bab..." data-dd-search="menuDdBab">
                                                </div>
                                            </div>
                                            <div class="exp-dd-list">
                                                <button type="button" class="dropdown-item active" data-val="" data-label="Semua Bab">
                                                    <span>Semua Bab</span>
                                                    <i class="bi bi-check2 exp-dd-check"></i>
                                                </button>
                                                <?php foreach (($list_bab ?? []) as $bab): ?>
                                                    <?php
                                                    $kodeBab = (string) ($bab['kode_bab'] ?? '');
                                                    $namaBab = $kodeBab === '-' ? 'Tanpa Bab' : (string) ($bab['nama_bab'] ?? '');
                                                    $lbl     = $kodeBab === '-' ? 'Tanpa Bab' : ($kodeBab . '. ' . $namaBab);
                                                    ?>
                                                    <button type="button" class="dropdown-item" data-val="<?= esc($kodeBab, 'attr'); ?>" data-label="<?= esc($lbl, 'attr'); ?>">
                                                        <span class="d-flex align-items-center gap-2 min-w-0">
                                                            <span class="exp-kode-badge"><?= esc($kodeBab); ?></span>
                                                            <span class="text-truncate"><?= esc($namaBab); ?></span>
                                                        </span>
                                                        <i class="bi bi-check2 exp-dd-check"></i>
                                                    </button>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Dropdown Sub-bab -->
                                <div class="mb-3">
                                    <label class="exp-field-label">Sub-bab</label>
                                    <div class="exp-nested-dd">
                                        <button type="button" id="btnDdSubBab" class="btn btn-sm d-flex align-items-center justify-content-between w-100 exp-dd-btn" aria-expanded="false" disabled>
                                            <span class="text-truncate" id="labelDdSubBab">Semua Sub-bab</span>
                                            <i class="bi bi-chevron-down exp-dd-chevron"></i>
                                        </button>
                                        <div class="dropdown-menu exp-dd-menu" id="menuDdSubBab">
                                            <div class="exp-dd-search-wrap">
                                                <div class="position-relative">
                                                    <i class="bi bi-search exp-dd-search-icon"></i>
                                                    <input type="text" class="exp-dd-search" placeholder="Cari sub-bab..." data-dd-search="menuDdSubBab">
                                                </div>
                                            </div>
                                            <div class="exp-dd-list">
                                                <button type="button" class="dropdown-item active" data-val="" data-label="Semua Sub-bab">
                                                    <span>Semua Sub-bab</span>
                                                    <i class="bi bi-check2 exp-dd-check"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sumber Data -->
                                <div>
                                    <label class="exp-field-label">Sumber Data</label>
                                    <div class="exp-src-pills" id="expSrcPills">
                                        <button type="button" class="exp-src-pill-btn active" data-val="all" data-label="Semua Sumber">Semua</button>
                                        <button type="button" class="exp-src-pill-btn" data-val="dinamis" data-label="Tabel Dinamis">Dinamis</button>
                                        <button type="button" class="exp-src-pill-btn" data-val="api" data-label="API Satu Data">API Portal</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="button" class="btn btn-aksara-outline px-2 px-xl-3 d-inline-flex align-items-center gap-1 flex-shrink-0" id="btnSelectVisible">
                            <i class="bi bi-check2-all" style="color: #154679;"></i><span>Pilih Semua</span>
                        </button>
                    </div>
                </div>

                <div class="exp-active-strip d-none" id="expActiveFilterStrip"></div>

                <div class="exp-table-scroll">
                    <table class="table mb-0 exp-table">
                        <thead>
                            <tr>
                                <th style="width: 44px;" class="text-center">
                                    <input type="checkbox" class="form-check-input exp-check" id="cbMasterVisible" title="Pilih semua yang tampil">
                                </th>
                                <th style="width: 96px; white-space: nowrap;">No. Tabel</th>
                                <th>Judul Tabel</th>
                                <th style="width: 125px;">Sumber</th>
                            </tr>
                        </thead>
                        <tbody id="expTableBody">
                            <tr>
                                <td colspan="4" class="p-4 text-center text-muted small">
                                    <div class="spinner-border spinner-border-sm me-2" style="color: #154679;" role="status"></div>Memuat data tabel...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="px-3 py-2 border-top bg-white d-flex align-items-center justify-content-between" style="font-size: var(--fs-xs); color: #64748b;">
                    <span id="expListCount">Memuat daftar tabel...</span>
                    <span>Maksimal 50 tabel per ekspor</span>
                </div>
            </div>
        </div>

        <!-- Panel Kanan: Rentang Tahun & Daftar Terpilih -->
        <div class="col-lg-4">
            <div class="aksara-card p-3">
                <form id="formExportMulti" action="<?= base_url('admin/do_export_excel_multi'); ?>" method="post" class="d-flex flex-column h-100">
                    <?= csrf_field(); ?>
                    <input type="hidden" name="dari_tahun" id="expDariTahun" value="<?= (int) ($default_dari ?? 2023); ?>">
                    <input type="hidden" name="sampai_tahun" id="expSampaiTahun" value="<?= (int) ($default_sampai ?? 2025); ?>">
                    <div id="expHiddenInputs"></div>

                    <div class="exp-config-box flex-shrink-0">
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="exp-field-label">Dari Tahun</label>
                                <div class="dropdown">
                                    <button type="button" id="btnDdDari" class="btn btn-sm d-flex align-items-center justify-content-between w-100 dropdown-toggle exp-dd-btn" data-bs-toggle="dropdown" data-bs-auto-close="outside" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false">
                                        <span id="labelDdDari" style="font-variant-numeric: tabular-nums;"><?= (int) ($default_dari ?? 2023); ?></span>
                                        <i class="bi bi-chevron-down exp-dd-chevron"></i>
                                    </button>
                                    <div class="dropdown-menu exp-dd-menu" id="menuDdDari" style="min-width: 145px;">
                                        <div class="exp-dd-search-wrap">
                                            <div class="position-relative">
                                                <i class="bi bi-search exp-dd-search-icon"></i>
                                                <input type="text" class="exp-dd-search" placeholder="Tahun..." data-dd-search="menuDdDari">
                                            </div>
                                        </div>
                                        <div class="exp-dd-list">
                                            <?php for ($y = 2015; $y <= ((int) date('Y') + 1); $y++): ?>
                                                <button type="button" class="dropdown-item <?= ($y === (int) ($default_dari ?? 2023)) ? 'active' : ''; ?>" data-val="<?= $y; ?>" data-label="<?= $y; ?>">
                                                    <span><?= $y; ?></span>
                                                    <i class="bi bi-check2 exp-dd-check"></i>
                                                </button>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="exp-field-label">Sampai Tahun</label>
                                <div class="dropdown">
                                    <button type="button" id="btnDdSampai" class="btn btn-sm d-flex align-items-center justify-content-between w-100 dropdown-toggle exp-dd-btn" data-bs-toggle="dropdown" data-bs-auto-close="outside" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false">
                                        <span id="labelDdSampai" style="font-variant-numeric: tabular-nums;"><?= (int) ($default_sampai ?? 2025); ?></span>
                                        <i class="bi bi-chevron-down exp-dd-chevron"></i>
                                    </button>
                                    <div class="dropdown-menu exp-dd-menu" id="menuDdSampai" style="min-width: 145px;">
                                        <div class="exp-dd-search-wrap">
                                            <div class="position-relative">
                                                <i class="bi bi-search exp-dd-search-icon"></i>
                                                <input type="text" class="exp-dd-search" placeholder="Tahun..." data-dd-search="menuDdSampai">
                                            </div>
                                        </div>
                                        <div class="exp-dd-list">
                                            <?php for ($y = 2015; $y <= ((int) date('Y') + 1); $y++): ?>
                                                <button type="button" class="dropdown-item <?= ($y === (int) ($default_sampai ?? 2025)) ? 'active' : ''; ?>" data-val="<?= $y; ?>" data-label="<?= $y; ?>">
                                                    <span><?= $y; ?></span>
                                                    <i class="bi bi-check2 exp-dd-check"></i>
                                                </button>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="exp-field-label">Nama File</label>
                                <div class="input-group input-group-sm aksara-search-group px-2 py-0" style="background: #ffffff;">
                                    <input type="text" name="file_name" id="expFileName" class="form-control bg-transparent border-0 ps-0 py-1" placeholder="Contoh: tabel_utk_kabkot_2025" maxlength="100">
                                    <span class="input-group-text bg-transparent border-0 py-0 pe-0" style="font-size: var(--fs-xs); font-weight: 600; color: #64748b;">.xlsx</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between mb-2 flex-shrink-0">
                        <div class="d-flex align-items-center gap-2">
                            <span style="font-size: var(--fs-sm); font-weight: 600; color: #0f172a;">Tabel Terpilih</span>
                            <span class="exp-count-pill" id="expSelectedCount">0 / 50</span>
                        </div>
                        <button type="button" class="btn-clear-aksara d-none align-items-center gap-1" id="btnClearSelection">
                            <i class="bi bi-trash3"></i><span>Kosongkan</span>
                        </button>
                    </div>

                    <div id="expSelectedList" class="mb-2 exp-selected-scroll">
                        <div class="h-100 d-flex align-items-center justify-content-center text-muted text-center p-3" style="font-size: 0.8rem;">Pilih tabel di panel kiri untuk ditambahkan ke daftar ekspor.</div>
                    </div>

                    <div id="expLimitWarn" class="exp-limit-alert d-none mb-2 flex-shrink-0">
                        Maksimal 50 tabel dalam satu kali ekspor.
                    </div>

                    <button type="submit" id="btnDownloadMultiExcel" class="btn btn-aksara-primary w-100 d-inline-flex align-items-center justify-content-center gap-2 flex-shrink-0" disabled>
                        <i class="bi bi-file-earmark-excel"></i><span>Download Excel (.xlsx)</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var babData  = <?= json_encode($list_bab ?? [], JSON_UNESCAPED_UNICODE); ?>;
    var fetchUrl = '<?= base_url('admin/ajax_export_excel_tables'); ?>';

    var selectedBab    = '';
    var selectedSubBab = '';
    var selectedSumber = 'all';

    var searchEl    = document.getElementById('expSearchInput');
    var tbodyEl     = document.getElementById('expTableBody');
    var masterCbEl  = document.getElementById('cbMasterVisible');
    var countEl     = document.getElementById('expListCount');
    var selListEl   = document.getElementById('expSelectedList');
    var selCountEl  = document.getElementById('expSelectedCount');
    var hiddenEl    = document.getElementById('expHiddenInputs');
    var btnExport   = document.getElementById('btnDownloadMultiExcel');
    var warnEl      = document.getElementById('expLimitWarn');

    var currentRows = [];
    var selectedMap = new Map();
    var searchTimer = null;

    function bindDropdownMenu(btnId, menuId, labelId, onSelect) {
        var btnEl   = document.getElementById(btnId);
        var menuEl  = document.getElementById(menuId);
        var labelEl = document.getElementById(labelId);

        btnEl.addEventListener('shown.bs.dropdown', function () {
            var searchInput = menuEl.querySelector('.exp-dd-search');
            if (searchInput) {
                searchInput.value = '';
                menuEl.querySelectorAll('.dropdown-item').forEach(function (el) { el.classList.remove('d-none'); });
                setTimeout(function () { searchInput.focus(); }, 10);
            }
        });

        menuEl.addEventListener('click', function (e) {
            var item = e.target.closest('.dropdown-item');
            if (!item) return;
            menuEl.querySelectorAll('.dropdown-item').forEach(function (el) { el.classList.remove('active'); });
            item.classList.add('active');
            labelEl.textContent = item.getAttribute('data-label') || item.textContent.trim();
            if (window.bootstrap && bootstrap.Dropdown) {
                bootstrap.Dropdown.getOrCreateInstance(btnEl).hide();
            }
            onSelect(item.getAttribute('data-val') || '');
        });
    }

    document.querySelectorAll('[data-dd-search]').forEach(function (input) {
        input.addEventListener('click', function (e) { e.stopPropagation(); });
        input.addEventListener('input', function () {
            var q = input.value.trim().toLowerCase();
            var menu = document.getElementById(input.getAttribute('data-dd-search'));
            if (!menu) return;
            menu.querySelectorAll('.dropdown-item').forEach(function (item) {
                var text = item.textContent.toLowerCase();
                item.classList.toggle('d-none', q !== '' && text.indexOf(q) === -1);
            });
        });
    });

    function populateSubBabMenu(kodeBab) {
        var btnSub   = document.getElementById('btnDdSubBab');
        var labelSub = document.getElementById('labelDdSubBab');
        var listSub  = document.querySelector('#menuDdSubBab .exp-dd-list');

        selectedSubBab = '';
        labelSub.textContent = 'Semua Sub-bab';
        listSub.innerHTML = '';

        var optAll = document.createElement('button');
        optAll.type = 'button';
        optAll.className = 'dropdown-item active';
        optAll.setAttribute('data-val', '');
        optAll.setAttribute('data-label', 'Semua Sub-bab');
        var allSpan = document.createElement('span');
        allSpan.textContent = 'Semua Sub-bab';
        var allCheck = document.createElement('i');
        allCheck.className = 'bi bi-check2 exp-dd-check';
        optAll.appendChild(allSpan);
        optAll.appendChild(allCheck);
        listSub.appendChild(optAll);

        if (!kodeBab || kodeBab === '-') {
            btnSub.disabled = true;
            return;
        }

        var found = babData.find(function (b) { return String(b.kode_bab) === String(kodeBab); });
        var subs = (found && Array.isArray(found.sub_babs)) ? found.sub_babs : [];
        if (subs.length === 0) {
            btnSub.disabled = true;
            return;
        }

        subs.forEach(function (s) {
            var opt = document.createElement('button');
            opt.type = 'button';
            opt.className = 'dropdown-item';
            var lbl = s.kode_sub_bab + '. ' + s.nama_sub_bab;
            opt.setAttribute('data-val', s.kode_sub_bab);
            opt.setAttribute('data-label', lbl);

            var leftWrap = document.createElement('span');
            leftWrap.className = 'd-flex align-items-center gap-2 min-w-0';

            var badge = document.createElement('span');
            badge.className = 'exp-kode-badge';
            badge.textContent = s.kode_sub_bab;

            var nameSpan = document.createElement('span');
            nameSpan.className = 'text-truncate';
            nameSpan.textContent = s.nama_sub_bab;

            leftWrap.appendChild(badge);
            leftWrap.appendChild(nameSpan);

            var chk = document.createElement('i');
            chk.className = 'bi bi-check2 exp-dd-check';

            opt.appendChild(leftWrap);
            opt.appendChild(chk);
            listSub.appendChild(opt);
        });
        btnSub.disabled = false;
    }

    var btnFilterEl   = document.getElementById('btnExpFilter');
    var popoverEl     = document.getElementById('expFilterPopover');
    var filterCountEl = document.getElementById('expFilterCount');
    var activeStripEl = document.getElementById('expActiveFilterStrip');

    function closeNestedDropdowns() {
        document.querySelectorAll('.exp-nested-dd .exp-dd-menu').forEach(function (m) { m.classList.remove('is-open'); });
        document.querySelectorAll('.exp-nested-dd .exp-dd-btn').forEach(function (b) { b.setAttribute('aria-expanded', 'false'); });
    }

    function positionFilterPopover() {
        var rect = btnFilterEl.getBoundingClientRect();
        var popW = Math.min(340, window.innerWidth - 24);
        popoverEl.style.top  = (rect.bottom + 6) + 'px';
        popoverEl.style.left = Math.max(12, rect.right - popW) + 'px';
    }

    function toggleFilterPopover(force) {
        var open = typeof force === 'boolean' ? force : !popoverEl.classList.contains('is-open');
        if (open) {
            positionFilterPopover();
            popoverEl.classList.add('is-open');
            btnFilterEl.setAttribute('aria-expanded', 'true');
        } else {
            closeNestedDropdowns();
            popoverEl.classList.remove('is-open');
            btnFilterEl.setAttribute('aria-expanded', 'false');
        }
    }

    btnFilterEl.addEventListener('click', function (e) {
        e.stopPropagation();
        toggleFilterPopover();
    });
    popoverEl.addEventListener('click', function (e) {
        e.stopPropagation();
        if (!e.target.closest('.exp-nested-dd')) closeNestedDropdowns();
    });
    document.addEventListener('click', function () {
        closeNestedDropdowns();
        toggleFilterPopover(false);
    });
    window.addEventListener('resize', function () {
        if (popoverEl.classList.contains('is-open')) positionFilterPopover();
    });

    function updateFilterIndicators() {
        var count = 0;
        var chips = [];
        if (selectedBab) {
            count++;
            chips.push({ key: 'bab', text: 'Bab: ' + document.getElementById('labelDdBab').textContent });
        }
        if (selectedSubBab) {
            count++;
            chips.push({ key: 'sub', text: 'Sub-bab: ' + document.getElementById('labelDdSubBab').textContent });
        }
        if (selectedSumber !== 'all') {
            count++;
            chips.push({ key: 'src', text: 'Sumber: ' + (selectedSumber === 'dinamis' ? 'Tabel Dinamis' : 'API Satu Data') });
        }

        filterCountEl.textContent = String(count);
        filterCountEl.classList.toggle('d-none', count === 0);
        btnFilterEl.classList.toggle('btn-filter-active', count > 0);

        activeStripEl.innerHTML = '';
        if (count === 0) {
            activeStripEl.classList.add('d-none');
            return;
        }
        var prefix = document.createElement('span');
        prefix.className = 'text-muted me-1';
        prefix.textContent = 'Filter aktif:';
        activeStripEl.appendChild(prefix);

        chips.forEach(function (c) {
            var chip = document.createElement('span');
            chip.className = 'exp-active-chip';
            var txt = document.createElement('span');
            txt.textContent = c.text;
            var rm = document.createElement('button');
            rm.type = 'button';
            rm.innerHTML = '&times;';
            rm.title = 'Hapus filter';
            rm.addEventListener('click', function () {
                if (c.key === 'bab') {
                    selectedBab = '';
                    document.getElementById('labelDdBab').textContent = 'Semua Bab';
                    document.querySelectorAll('#menuDdBab .dropdown-item').forEach(function (el) {
                        el.classList.toggle('active', (el.getAttribute('data-val') || '') === '');
                    });
                    populateSubBabMenu('');
                } else if (c.key === 'sub') {
                    selectedSubBab = '';
                    document.getElementById('labelDdSubBab').textContent = 'Semua Sub-bab';
                    document.querySelectorAll('#menuDdSubBab .dropdown-item').forEach(function (el) {
                        el.classList.toggle('active', (el.getAttribute('data-val') || '') === '');
                    });
                } else if (c.key === 'src') {
                    selectedSumber = 'all';
                    document.querySelectorAll('#expSrcPills .exp-src-pill-btn').forEach(function (b) {
                        b.classList.toggle('active', b.getAttribute('data-val') === 'all');
                    });
                }
                updateFilterIndicators();
                loadTables();
            });
            chip.appendChild(txt);
            chip.appendChild(rm);
            activeStripEl.appendChild(chip);
        });
        activeStripEl.classList.remove('d-none');
    }

    function bindNestedDropdown(btnId, menuId, labelId, onSelect) {
        var btnEl   = document.getElementById(btnId);
        var menuEl  = document.getElementById(menuId);
        var labelEl = document.getElementById(labelId);

        btnEl.addEventListener('click', function (e) {
            e.stopPropagation();
            if (btnEl.disabled) return;
            var willOpen = !menuEl.classList.contains('is-open');
            closeNestedDropdowns();
            if (willOpen) {
                menuEl.classList.add('is-open');
                btnEl.setAttribute('aria-expanded', 'true');
                var searchInput = menuEl.querySelector('.exp-dd-search');
                if (searchInput) {
                    searchInput.value = '';
                    menuEl.querySelectorAll('.dropdown-item').forEach(function (el) { el.classList.remove('d-none'); });
                    setTimeout(function () { searchInput.focus(); }, 10);
                }
            }
        });

        menuEl.addEventListener('click', function (e) {
            var item = e.target.closest('.dropdown-item');
            if (!item) return;
            menuEl.querySelectorAll('.dropdown-item').forEach(function (el) { el.classList.remove('active'); });
            item.classList.add('active');
            labelEl.textContent = item.getAttribute('data-label') || item.textContent.trim();
            closeNestedDropdowns();
            onSelect(item.getAttribute('data-val') || '');
        });
    }

    bindNestedDropdown('btnDdBab', 'menuDdBab', 'labelDdBab', function (val) {
        selectedBab = val;
        populateSubBabMenu(val);
        updateFilterIndicators();
        loadTables();
    });
    bindNestedDropdown('btnDdSubBab', 'menuDdSubBab', 'labelDdSubBab', function (val) {
        selectedSubBab = val;
        updateFilterIndicators();
        loadTables();
    });

    document.querySelectorAll('#expSrcPills .exp-src-pill-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('#expSrcPills .exp-src-pill-btn').forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            selectedSumber = btn.getAttribute('data-val') || 'all';
            updateFilterIndicators();
            loadTables();
        });
    });

    document.getElementById('btnResetExpFilter').addEventListener('click', function () {
        selectedBab = '';
        document.getElementById('labelDdBab').textContent = 'Semua Bab';
        document.querySelectorAll('#menuDdBab .dropdown-item').forEach(function (el) {
            el.classList.toggle('active', (el.getAttribute('data-val') || '') === '');
        });
        populateSubBabMenu('');
        selectedSumber = 'all';
        document.querySelectorAll('#expSrcPills .exp-src-pill-btn').forEach(function (b) {
            b.classList.toggle('active', b.getAttribute('data-val') === 'all');
        });
        updateFilterIndicators();
        loadTables();
    });

    bindDropdownMenu('btnDdDari', 'menuDdDari', 'labelDdDari', function (val) {
        document.getElementById('expDariTahun').value = val;
    });
    bindDropdownMenu('btnDdSampai', 'menuDdSampai', 'labelDdSampai', function (val) {
        document.getElementById('expSampaiTahun').value = val;
    });

    function renderSelectedPanel() {
        var total = selectedMap.size;
        selCountEl.textContent = total + ' / 50';
        selCountEl.classList.toggle('is-full', total >= 50);
        btnExport.disabled = (total === 0);
        warnEl.classList.toggle('d-none', total < 50);
        var btnClear = document.getElementById('btnClearSelection');
        if (btnClear) {
            btnClear.classList.toggle('d-none', total === 0);
            btnClear.classList.toggle('d-inline-flex', total > 0);
        }

        hiddenEl.innerHTML = '';
        selListEl.innerHTML = '';

        if (total === 0) {
            var emptyDiv = document.createElement('div');
            emptyDiv.className = 'h-100 d-flex align-items-center justify-content-center text-muted text-center p-3';
            emptyDiv.style.fontSize = '0.8rem';
            emptyDiv.textContent = 'Pilih tabel di panel kiri untuk ditambahkan ke daftar ekspor.';
            selListEl.appendChild(emptyDiv);
            return;
        }

        selectedMap.forEach(function (item, id) {
            var hid = document.createElement('input');
            hid.type = 'hidden';
            hid.name = 'table_ids[]';
            hid.value = id;
            hiddenEl.appendChild(hid);

            var row = document.createElement('div');
            row.className = 'exp-sel-item';

            var leftWrap = document.createElement('div');
            leftWrap.className = 'd-flex align-items-center gap-2 min-w-0';

            var codeSpan = document.createElement('span');
            codeSpan.className = 'exp-sel-code';
            codeSpan.textContent = (item.no_tabel === '-.-' || item.no_tabel === '-') ? '-' : item.no_tabel;

            var textWrap = document.createElement('span');
            textWrap.className = 'exp-sel-title text-truncate';
            textWrap.textContent = item.judul_ind || '';
            textWrap.title = item.judul_ind || '';

            leftWrap.appendChild(codeSpan);
            leftWrap.appendChild(textWrap);

            var rmBtn = document.createElement('button');
            rmBtn.type = 'button';
            rmBtn.className = 'btn-icon-aksara';
            rmBtn.title = 'Hapus dari daftar';
            rmBtn.innerHTML = '<i class="bi bi-x-lg" style="font-size: 0.78rem;"></i>';
            rmBtn.addEventListener('click', function () {
                selectedMap.delete(id);
                renderSelectedPanel();
                syncTableSelectionUI();
            });

            row.appendChild(leftWrap);
            row.appendChild(rmBtn);
            selListEl.appendChild(row);
        });
    }

    function syncMasterCheckbox() {
        if (currentRows.length === 0) {
            masterCbEl.checked = false;
            masterCbEl.indeterminate = false;
            return;
        }
        var checkedInView = 0;
        currentRows.forEach(function (r) {
            if (selectedMap.has(String(r.id))) checkedInView++;
        });
        masterCbEl.checked = (checkedInView === currentRows.length);
        masterCbEl.indeterminate = (checkedInView > 0 && checkedInView < currentRows.length);
    }

    function syncTableSelectionUI() {
        var rows = tbodyEl.querySelectorAll('tr[data-table-id]');
        for (var i = 0; i < rows.length; i++) {
            var tr = rows[i];
            var isSel = selectedMap.has(tr.getAttribute('data-table-id'));
            tr.classList.toggle('is-selected', isSel);
            var cb = tr.querySelector('.exp-check');
            if (cb) cb.checked = isSel;
        }
        syncMasterCheckbox();
    }

    function renderTableList() {
        tbodyEl.innerHTML = '';
        countEl.textContent = 'Menampilkan ' + currentRows.length + ' tabel';

        if (currentRows.length === 0) {
            var trEmpty = document.createElement('tr');
            var tdEmpty = document.createElement('td');
            tdEmpty.colSpan = 4;
            tdEmpty.className = 'p-4 text-center text-muted small';
            tdEmpty.textContent = 'Tidak ada tabel aktif yang sesuai filter.';
            trEmpty.appendChild(tdEmpty);
            tbodyEl.appendChild(trEmpty);
            syncMasterCheckbox();
            return;
        }

        var frag = document.createDocumentFragment();
        currentRows.forEach(function (row) {
            var idStr = String(row.id);
            var isChecked = selectedMap.has(idStr);

            var tr = document.createElement('tr');
            tr.setAttribute('data-table-id', idStr);
            if (isChecked) tr.className = 'is-selected';

            var tdCb = document.createElement('td');
            tdCb.className = 'text-center';
            var cb = document.createElement('input');
            cb.type = 'checkbox';
            cb.className = 'form-check-input exp-check';
            cb.checked = isChecked;
            tdCb.appendChild(cb);

            var tdNo = document.createElement('td');
            tdNo.className = 'exp-no-cell';
            tdNo.textContent = (row.no_tabel === '-.-' || row.no_tabel === '-') ? '-' : row.no_tabel;

            var tdJudul = document.createElement('td');
            var judulDiv = document.createElement('div');
            judulDiv.className = 'exp-title-text';
            judulDiv.textContent = row.judul_ind || '';
            var instDiv = document.createElement('div');
            instDiv.className = 'exp-inst-text';
            instDiv.textContent = row.unitkerja_ind || '-';
            tdJudul.appendChild(judulDiv);
            tdJudul.appendChild(instDiv);

            var tdSrc = document.createElement('td');
            var srcBadge = document.createElement('span');
            var isDyn = Number(row.is_dynamic) === 1;
            srcBadge.className = 'exp-src-badge ' + (isDyn ? 'exp-src-dinamis' : 'exp-src-api');
            srcBadge.textContent = isDyn ? 'Dinamis' : 'API Satu Data';
            tdSrc.appendChild(srcBadge);

            function toggleRow(checked) {
                if (checked) {
                    if (selectedMap.size >= 50) {
                        cb.checked = false;
                        warnEl.classList.remove('d-none');
                        return;
                    }
                    selectedMap.set(idStr, row);
                } else {
                    selectedMap.delete(idStr);
                }
                tr.classList.toggle('is-selected', cb.checked);
                renderSelectedPanel();
                syncMasterCheckbox();
            }

            cb.addEventListener('click', function (e) { e.stopPropagation(); });
            cb.addEventListener('change', function () { toggleRow(cb.checked); });
            tr.addEventListener('click', function () {
                cb.checked = !cb.checked;
                toggleRow(cb.checked);
            });

            tr.appendChild(tdCb);
            tr.appendChild(tdNo);
            tr.appendChild(tdJudul);
            tr.appendChild(tdSrc);
            frag.appendChild(tr);
        });

        tbodyEl.appendChild(frag);
        syncMasterCheckbox();
    }

    function loadTables() {
        tbodyEl.innerHTML = '<tr><td colspan="4" class="p-4 text-center text-muted small"><div class="spinner-border spinner-border-sm me-2" style="color: #154679;"></div>Memuat data tabel...</td></tr>';
        var params = new URLSearchParams({
            kode_bab: selectedBab,
            kode_sub_bab: selectedSubBab,
            sumber: selectedSumber,
            q: searchEl.value.trim()
        });

        fetch(fetchUrl + '?' + params.toString(), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (r) { return r.json(); })
        .then(function (res) {
            if (res && res.status === 'success' && Array.isArray(res.data)) {
                currentRows = res.data;
                renderTableList();
            } else {
                tbodyEl.innerHTML = '<tr><td colspan="4" class="p-4 text-center text-danger small">Gagal memuat daftar tabel.</td></tr>';
            }
        })
        .catch(function () {
            tbodyEl.innerHTML = '<tr><td colspan="4" class="p-4 text-center text-danger small">Gagal menghubungi server.</td></tr>';
        });
    }

    searchEl.addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(loadTables, 250);
    });

    masterCbEl.addEventListener('change', function () {
        if (masterCbEl.checked) {
            for (var i = 0; i < currentRows.length; i++) {
                if (selectedMap.size >= 50) {
                    warnEl.classList.remove('d-none');
                    break;
                }
                selectedMap.set(String(currentRows[i].id), currentRows[i]);
            }
        } else {
            currentRows.forEach(function (r) { selectedMap.delete(String(r.id)); });
        }
        renderSelectedPanel();
        syncTableSelectionUI();
    });

    document.getElementById('btnSelectVisible').addEventListener('click', function () {
        for (var i = 0; i < currentRows.length; i++) {
            if (selectedMap.size >= 50) {
                warnEl.classList.remove('d-none');
                break;
            }
            selectedMap.set(String(currentRows[i].id), currentRows[i]);
        }
        renderSelectedPanel();
        syncTableSelectionUI();
    });

    document.getElementById('btnClearSelection').addEventListener('click', function () {
        selectedMap.clear();
        renderSelectedPanel();
        syncTableSelectionUI();
    });

    // Overlay modal loading saat proses generate & unduh Excel multi-tabel via fetch + Blob
    var exportFormEl = document.getElementById('formExportMulti');
    if (exportFormEl) {
        exportFormEl.addEventListener('submit', function (e) {
            e.preventDefault();
            if (selectedMap.size === 0) return;

            if (window.AksaraModal && typeof window.AksaraModal.loading === 'function') {
                window.AksaraModal.loading(
                    'Menyiapkan File Excel...',
                    'Sedang merangkai ' + selectedMap.size + ' tabel terpilih.'
                );
            }

            var fd = new FormData(exportFormEl);
            fetch(exportFormEl.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': (typeof window.getLatestCsrfHash === 'function') ? window.getLatestCsrfHash() : ''
                },
                body: fd
            })
            .then(function (res) {
                var ct = (res.headers.get('Content-Type') || '').toLowerCase();
                if (!res.ok || ct.indexOf('application/json') !== -1) {
                    return res.json().catch(function () { return {}; }).then(function (errData) {
                        throw new Error((errData && errData.message) ? errData.message : 'Gagal membuat file Excel.');
                    });
                }
                var fname = res.headers.get('X-Export-Filename') || 'Export_DDA.xlsx';
                return res.blob().then(function (blob) { return { blob: blob, fname: fname }; });
            })
            .then(function (out) {
                if (typeof Swal !== 'undefined') Swal.close();
                var dlUrl = URL.createObjectURL(out.blob);
                var a = document.createElement('a');
                a.href = dlUrl;
                a.download = out.fname;
                document.body.appendChild(a);
                a.click();
                a.remove();
                setTimeout(function () { URL.revokeObjectURL(dlUrl); }, 2000);
            })
            .catch(function (err) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Ekspor Gagal',
                        text: err && err.message ? err.message : 'Terjadi kesalahan saat menyiapkan file Excel.',
                        confirmButtonColor: '#154679'
                    });
                } else {
                    alert(err && err.message ? err.message : 'Gagal membuat file Excel.');
                }
            });
        });
    }

    loadTables();
});
</script>
