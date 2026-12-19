<style>
    .ls-1 { letter-spacing: 0.8px; }
    .font-weight-bolder { font-weight: 800 !important; }
    
    .border-radius-2xl { border-radius: 1.25rem !important; }
    .border-radius-lg { border-radius: 0.6rem !important; }
    .border-radius-md { border-radius: 0.4rem !important; }
    
    .bg-gray-50 { background-color: #fcfcfc !important; }
    .bg-gray-100 { background-color: #f8fafc !important; }
    
    .bg-primary-soft { background-color: #f8fafc !important; color: #334155 !important; }
    .bg-info-soft { background-color: #eef4fb !important; color: #154679 !important; }
    .border-primary-soft { border: 1px solid #e2e8f0 !important; }
    .border-info-soft { border: 1px solid #c9dcf0 !important; }

    .bg-success-subtle { background-color: #ecfdf5 !important; }
    .text-success { color: #047857 !important; }
    .border-success-subtle { border-color: #a7f3d0 !important; }

    .bg-info-subtle { background-color: #eef4fb !important; }
    .text-info { color: #154679 !important; }
    .border-info-subtle { border-color: #c9dcf0 !important; }

    .table td, .table th { border-color: #f1f1f1 !important; vertical-align: middle !important; font-size: var(--fs-md) !important; }
    .table thead th { border-bottom: 0 !important; font-size: var(--fs-xs) !important; }
    
    .btn-outline-primary {
        color: #154679 !important;
        border-color: #154679 !important;
    }
    .btn-outline-primary:hover {
        background-color: #154679 !important;
        color: #fff !important;
    }

    .input-group-alternative {
        transition: all 0.2s ease;
    }
    .input-group-alternative:focus-within {
        background-color: #fff !important;
        box-shadow: 0 4px 12px rgba(21, 70, 121, 0.08) !important;
        border-color: #154679 !important;
    }
    
    .btn-icon-only {
        width: 34px;
        height: 34px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .divide-y > * + * { border-top-width: 1px; }
    .divide-gray-100 > * + * { border-color: #f1f1f1; }
    
    .dropdown-item:hover {
        background-color: #f8f9fa;
        color: #154679;
    }

    /* Pastikan flexbox container luar tidak mengompres kartu Master OPD */
    .main-content {
        min-height: auto !important;
        padding-bottom: 12px !important;
    }
    .content-body {
        min-height: auto !important;
        flex: 1 0 auto !important;
    }
    #mainMasterOpdCard {
        height: auto !important;
        max-height: calc(100vh - 82px) !important;
        min-height: 0 !important;
        display: flex;
        flex-direction: column;
        flex-shrink: 0 !important;
    }

    /* Kontainer scroll internal Master OPD */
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
    }

    /* Sticky Table Header */
    .table-scroll-container thead th {
        position: sticky;
        top: 0;
        z-index: 10;
        background-color: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
        font-size: 0.71rem !important;
        font-weight: 600 !important;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b !important;
        padding: 11px 14px !important;
        vertical-align: middle !important;
    }
    #mainMasterOpdCard .table tbody td {
        padding: 12px 14px !important;
        border-color: #f1f5f9 !important;
        font-size: 0.83rem !important;
        vertical-align: middle !important;
    }

    /* Toolbar & Komponen Tabel Master Instansi (AKSARA) */
    .opd-search-box {
        display: flex;
        align-items: center;
        gap: 8px;
        height: 35px;
        width: 240px;
        padding: 0 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
        transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
    }
    .opd-search-box:focus-within {
        border-color: #154679;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.08);
    }
    .opd-search-box input {
        border: none;
        outline: none;
        background: transparent;
        width: 100%;
        font-size: 0.8rem;
        color: #0f172a;
    }
    .opd-search-box input::placeholder {
        color: #94a3b8;
    }
    .btn-klas-filter {
        height: 35px;
        padding: 0 11px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-size: 0.78rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        white-space: nowrap;
    }
    .btn-klas-filter:hover {
        background: #f8fafc;
        border-color: #94a3b8;
    }
    .klas-dd-menu {
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.1);
        padding: 6px;
        min-width: 175px;
    }
    .klas-dd-menu .dropdown-item {
        font-size: 0.78rem;
        font-weight: 500;
        color: #334155;
        border-radius: 6px;
        padding: 6px 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .klas-dd-menu .dropdown-item:hover { background: #f8fafc; }
    .klas-dd-menu .dropdown-item.active {
        background: #eef4fb;
        color: #154679;
        font-weight: 600;
    }
    .btn-aksara-solid {
        height: 35px;
        padding: 0 14px;
        border-radius: 8px;
        border: 1px solid #154679;
        background: #154679;
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        transition: background-color 0.15s ease;
    }
    .btn-aksara-solid:hover {
        background: #0f355c;
        color: #ffffff;
    }
    .instansi-code-chip {
        display: inline-block;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 0.73rem;
        font-weight: 500;
        color: #334155;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 3px 9px;
        white-space: nowrap;
    }
    .instansi-name-id {
        font-size: 0.84rem;
        font-weight: 500;
        color: #0f172a;
        line-height: 1.45;
    }
    .instansi-name-en {
        font-size: 0.78rem;
        font-weight: 400;
        color: #64748b;
        line-height: 1.4;
    }
    .instansi-klas-pill {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 6px;
        font-size: 0.72rem;
        font-weight: 500;
        border: 1px solid transparent;
        white-space: nowrap;
    }
    .instansi-klas-pill.is-opd {
        background: #ecfdf5;
        color: #047857;
        border-color: #a7f3d0;
    }
    .instansi-klas-pill.is-vertikal {
        background: #eef4fb;
        color: #154679;
        border-color: #c9dcf0;
    }
    .instansi-wali-chip {
        display: inline-block;
        background: #f8fafc;
        color: #334155;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 3px 9px;
        font-size: 0.72rem;
        font-weight: 500;
        white-space: nowrap;
    }
    .instansi-wali-chip.is-empty {
        color: #94a3b8;
        border-color: #f1f5f9;
    }
    .btn-instansi-act {
        width: 30px;
        height: 30px;
        padding: 0;
        border-radius: 7px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #475569;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.15s ease;
    }
    .btn-instansi-act.is-edit:hover {
        background: #eef4fb;
        border-color: #c9dcf0;
        color: #154679;
    }
    .btn-instansi-act.is-del:hover {
        background: #fef2f2;
        border-color: #fecaca;
        color: #b91c1c;
    }
</style>

<?php if (session()->getFlashdata("k")): ?>
<div class="flex-shrink-0">
    <?php echo session()->getFlashdata("k"); ?>
</div>
<?php endif; ?>

<!-- Consolidated Control Card -->
<div class="card border-0 shadow-sm mb-0" id="mainMasterOpdCard" style="border-radius: 14px; border: 1px solid #e2e8f0 !important; height: auto; max-height: calc(100vh - 82px); min-height: 0; display: flex; flex-direction: column; overflow: hidden; flex-shrink: 0;">
    <div class="card-header py-3 px-4 bg-white border-bottom flex-shrink-0" style="border-color: #e2e8f0 !important;">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <h5 class="mb-0 fw-semibold" style="font-size: 1rem; color: #0f172a;">Daftar Instansi</h5>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <form method="post" action="<?php echo base_URL(); ?>index.php/admin/master_opd/cari" class="m-0" onsubmit="return false;">
                    <?= csrf_field() ?>
                    <div class="opd-search-box">
                        <i class="bi bi-search text-muted" style="font-size: 0.78rem;"></i>
                        <input type="text" id="inputSearchOPD" name="q" placeholder="Cari instansi..." autocomplete="off">
                    </div>
                </form>

                <div class="dropdown">
                    <button type="button" class="btn-klas-filter" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-funnel" style="color: #154679; font-size: 0.78rem;"></i>
                        <span id="klasFilterLabel">Semua Klasifikasi</span>
                        <i class="bi bi-chevron-down text-muted" style="font-size: 0.68rem;"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end klas-dd-menu" id="klasFilterMenu">
                        <li><button type="button" class="dropdown-item active" data-klas=""><span>Semua Klasifikasi</span><i class="bi bi-check2"></i></button></li>
                        <li><button type="button" class="dropdown-item" data-klas="opd"><span>OPD</span></button></li>
                        <li><button type="button" class="dropdown-item" data-klas="vertikal"><span>Vertikal</span></button></li>
                    </ul>
                </div>

                <button type="button" class="btn-aksara-solid" data-bs-toggle="modal" data-bs-target="#modalMasterInstansi" data-mode="add">
                    <i class="bi bi-plus-circle"></i><span>Tambah Instansi</span>
                </button>
            </div>
        </div>
    </div>
    
    <div class="card-body p-0 flex-grow-1 d-flex flex-column" style="min-height: 0; overflow: hidden;">
        <div class="table-responsive table-scroll-container flex-grow-1" style="height: auto; min-height: 0; overflow-y: auto; overflow-x: auto;">
            <table class="table table-hover align-middle mb-0 table-sticky-header">
                <thead>
                    <tr>
                        <th width="145" class="text-center">Kode Instansi</th>
                        <th>Nama Instansi (ID)</th>
                        <th>Institution Name (EN)</th>
                        <th width="125" class="text-center">Klasifikasi</th>
                        <th width="130" class="text-center">Walidata</th>
                        <th width="100" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableOPDBody" class="divide-y divide-gray-100 bg-white">
                    <?php 
                    if (empty($data)) {
                        echo "<tr><td colspan='6' class='text-center py-5 text-secondary fw-medium opacity-75'><i class='bi bi-inbox fs-2 d-block mb-2'></i>Data tidak ditemukan</td></tr>";
                    } else {
                        foreach ($data as $b) {
                            $isOpd = (($b->jenis_instansi ?? 'vertikal') === 'opd');
                            $waliUpper = strtoupper(trim((string) ($b->user_wali ?? '')));
                            $isWaliEmpty = ($waliUpper === '' || $waliUpper === 'KOSONG');
                            $logoUrl = function_exists('getOpdLogoUrl') ? getOpdLogoUrl($b->id_unitkerja ?? '', $b->unitkerja_ind ?? '') : '';
                            $safeLogoKey = preg_replace('/[^a-z0-9_-]/', '', strtolower(trim((string) ($b->id_unitkerja ?? ''))));
                            $hasCustomLogo = ($safeLogoKey !== '' && (is_file(FCPATH . 'aset/images/instansi/' . $safeLogoKey . '.webp') || is_file(FCPATH . 'aset/images/instansi/' . $safeLogoKey . '.png')));
                    ?>
                    <tr class="hover:bg-gray-50 transition-colors opd-row" data-klas="<?= $isOpd ? 'opd' : 'vertikal' ?>">
                        <td class="text-center">
                            <span class="instansi-code-chip"><?php echo esc($b->id_unitkerja); ?></span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <?php if ($logoUrl !== ''): ?>
                                    <img src="<?= esc($logoUrl, 'attr') ?>" alt="" width="26" height="26" loading="lazy" style="width: 26px; height: 26px; object-fit: contain; border-radius: 6px; border: 1px solid #e2e8f0; background: #fff; padding: 2px; flex-shrink: 0;">
                                <?php else: ?>
                                    <span class="d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 26px; height: 26px; border-radius: 6px; border: 1px solid #e2e8f0; background: #f8fafc; color: #64748b; font-size: 0.78rem;"><i class="bi bi-bank2"></i></span>
                                <?php endif; ?>
                                <div class="instansi-name-id text-wrap"><?php echo esc($b->unitkerja_ind); ?></div>
                            </div>
                        </td>
                        <td>
                            <div class="instansi-name-en text-wrap"><?php echo esc($b->unitkerja_en); ?></div>
                        </td>
                        <td class="text-center">
                            <?php if ($isOpd): ?>
                                <span class="instansi-klas-pill is-opd" title="Organisasi Perangkat Daerah">OPD</span>
                            <?php else: ?>
                                <span class="instansi-klas-pill is-vertikal" title="Organisasi Vertikal (Upload Excel Mandiri)">Vertikal</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <span class="instansi-wali-chip <?= $isWaliEmpty ? 'is-empty' : '' ?>">
                                <?php echo esc($waliUpper ?: 'KOSONG'); ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1 justify-content-center">
                                <button type="button"
                                    class="btn-instansi-act is-edit btn-edit-instansi"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalMasterInstansi"
                                    data-mode="edit"
                                    data-id="<?= esc($b->id_unitkerja, 'attr') ?>"
                                    data-ind="<?= esc($b->unitkerja_ind, 'attr') ?>"
                                    data-en="<?= esc($b->unitkerja_en, 'attr') ?>"
                                    data-jenis="<?= esc($b->jenis_instansi ?? 'vertikal', 'attr') ?>"
                                    data-wali="<?= esc($b->user_wali ?? '', 'attr') ?>"
                                    data-logo="<?= esc($logoUrl, 'attr') ?>"
                                    data-has-custom-logo="<?= $hasCustomLogo ? '1' : '0' ?>"
                                    title="Edit Instansi">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <a href="<?php echo base_URL()?>index.php/admin/master_opd/del/<?php echo esc($b->id_unitkerja, 'url');?>" class="btn-instansi-act is-del btn-del-instansi" title="Hapus Instansi" data-name="<?php echo esc($b->unitkerja_ind, 'attr'); ?>" data-kode="<?php echo esc($b->id_unitkerja, 'attr'); ?>">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script type="text/javascript">
$(document).ready(function () {
    var currentKlasFilter = '';

    function applyOpdFilters() {
        var value = ($("#inputSearchOPD").val() || '').toLowerCase().trim();
        var $rows = $("#tableOPDBody tr.opd-row");
        var visibleCount = 0;

        $rows.each(function() {
            var $tr = $(this);
            var klasVal = String($tr.attr('data-klas') || '');
            var text = $tr.text().toLowerCase();
            var okKlas = !currentKlasFilter || klasVal === currentKlasFilter;
            var okSearch = !value || text.indexOf(value) > -1;
            if (okKlas && okSearch) {
                $tr.show();
                visibleCount++;
            } else {
                $tr.hide();
            }
        });

        if (visibleCount === 0 && (value.length > 0 || currentKlasFilter !== '')) {
            if ($("#noDataRow").length === 0) {
                $("#tableOPDBody").append('<tr id="noDataRow"><td colspan="6" class="text-center py-5 text-secondary fw-medium opacity-75"><i class="bi bi-search fs-2 d-block mb-2 text-muted"></i>Tidak ada instansi yang sesuai dengan filter</td></tr>');
            } else {
                $("#noDataRow").show();
            }
        } else {
            $("#noDataRow").hide();
        }
    }

    $("#inputSearchOPD").on("input", applyOpdFilters);

    $("#klasFilterMenu").on("click", ".dropdown-item", function() {
        var $btn = $(this);
        currentKlasFilter = String($btn.attr("data-klas") || "");
        $("#klasFilterLabel").text($btn.find("span").text());
        $("#klasFilterMenu .dropdown-item").removeClass("active").find(".bi-check2").remove();
        $btn.addClass("active").append('<i class="bi bi-check2"></i>');
        applyOpdFilters();
    });
});
</script>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" integrity="sha384-OXVF05DQEe311p6ohU11NwlnX08FzMCsyoXzGOaL+83dKAb3qS17yZJxESl8YrJQ" crossorigin="anonymous" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" integrity="sha384-IrMr0LFnIMa9H6HhC5VVqVuWNEIwspnRLKQc0SUyPj4Cy4s02DiWDZEoJOo5WNK6" crossorigin="anonymous" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js" integrity="sha384-d3UHjPdzJkZuk5H3qKYMLRyWLAQBJbby2yr2Q58hXXtAGF8RSNO9jpLDlKKPv5v3" crossorigin="anonymous"></script>

<style>
    .modal-aksara-instansi .modal-content {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
    }
    .modal-aksara-instansi .aksara-label {
        display: block;
        font-size: 0.76rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 5px;
    }
    .modal-aksara-instansi .aksara-input {
        width: 100%;
        height: 36px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 0 11px;
        font-size: 0.83rem;
        color: #0f172a;
        background: #ffffff;
        box-shadow: none !important;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .modal-aksara-instansi .aksara-input:focus {
        border-color: #154679 !important;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.08) !important;
    }
    .modal-aksara-instansi .rbac-card {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        background: #ffffff;
        cursor: pointer;
        position: relative;
        transition: all 0.15s ease;
    }
    .modal-aksara-instansi .rbac-card:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
    }
    .modal-aksara-instansi .rbac-card.active-rbac {
        border-color: #154679 !important;
        background-color: #eef4fb !important;
        box-shadow: none !important;
    }
    .modal-aksara-instansi .rbac-card input[type="radio"] {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }
    .modal-aksara-instansi .jenis-dot {
        width: 15px;
        height: 15px;
        border-radius: 50%;
        border: 1.5px solid #cbd5e1;
        background: #ffffff;
        flex-shrink: 0;
        transition: all 0.15s ease;
    }
    .modal-aksara-instansi .rbac-card.active-rbac .jenis-dot {
        border: 4.5px solid #154679;
        background: #ffffff;
    }
    .modal-aksara-instansi .jenis-card-title {
        font-size: 0.82rem;
        font-weight: 500;
        color: #334155;
    }
    .modal-aksara-instansi .rbac-card.active-rbac .jenis-card-title {
        font-weight: 600;
        color: #154679;
    }
    .modal-aksara-instansi .btn-aksara-cancel {
        height: 34px;
        padding: 0 14px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-size: 0.78rem;
        font-weight: 500;
    }
    .modal-aksara-instansi .btn-aksara-cancel:hover {
        background: #f8fafc;
    }
    .modal-aksara-instansi .select2-container--bootstrap-5 {
        width: 100% !important;
    }
    .modal-aksara-instansi .select2-container--bootstrap-5 .select2-selection--single {
        height: 36px !important;
        min-height: 36px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        background-color: #ffffff !important;
        display: flex !important;
        align-items: center !important;
        padding: 0 2rem 0 11px !important;
        font-size: 0.83rem !important;
        box-shadow: none !important;
    }
    .modal-aksara-instansi .select2-container--bootstrap-5.select2-container--focus .select2-selection--single,
    .modal-aksara-instansi .select2-container--bootstrap-5.select2-container--open .select2-selection--single {
        border-color: #154679 !important;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.08) !important;
    }
    .modal-aksara-instansi .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        color: #0f172a !important;
        padding-left: 0 !important;
    }
    .modal-aksara-instansi .select2-container--bootstrap-5 .select2-dropdown {
        z-index: 1065 !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12) !important;
        overflow: hidden !important;
        padding: 4px !important;
    }
    .modal-aksara-instansi .select2-container--bootstrap-5 .select2-results__option {
        font-size: 0.83rem !important;
        padding: 7px 10px !important;
        border-radius: 7px !important;
        margin: 1px 0 !important;
    }
    .modal-aksara-instansi .select2-container--bootstrap-5 .select2-results__option--selected {
        background-color: #eef4fb !important;
        color: #154679 !important;
        font-weight: 600 !important;
    }
    .modal-aksara-instansi .select2-container--bootstrap-5 .select2-results__option--highlighted.select2-results__option--selectable {
        background-color: #eef4fb !important;
        color: #154679 !important;
    }
</style>

<div class="modal fade modal-aksara-instansi" id="modalMasterInstansi" tabindex="-1" aria-labelledby="modalMasterInstansiLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form action="<?= base_URL('index.php/admin/master_opd/act_add'); ?>" method="post" enctype="multipart/form-data" accept-charset="utf-8" id="modalMasterInstansiForm" class="modal-content shadow-lg">
            <?= csrf_field() ?>
            <input type="hidden" name="idp" id="modalInstansiIdp" value="">
            <input type="hidden" name="hapus_logo" id="modalHapusLogo" value="0">

            <div class="modal-header bg-white border-bottom py-3 px-4" style="border-color: #e2e8f0 !important;">
                <h5 class="modal-title mb-0 fw-semibold text-dark" id="modalMasterInstansiLabel" style="font-size: 0.95rem;">Tambah Instansi</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6 border-end border-light pe-lg-4">
                        <div class="mb-3">
                            <label class="aksara-label">Kode Instansi / Unit Kerja</label>
                            <input type="text" name="id_unitkerja" id="modalKodeInstansi" required class="form-control aksara-input" placeholder="Contoh: bkd_jateng">
                            <div style="font-size: 0.71rem; color: #94a3b8; margin-top: 4px;">Minimal 4 karakter</div>
                        </div>

                        <div class="mb-0">
                            <label class="aksara-label">Jenis Instansi</label>
                            <div class="d-flex flex-column gap-2">
                                <label class="rbac-card" id="modalCardOpd">
                                    <input type="radio" name="jenis_instansi" id="modalJenisOpd" value="opd">
                                    <span class="jenis-dot"></span>
                                    <i class="bi bi-bank" style="color: #154679; font-size: 0.88rem;"></i>
                                    <span class="jenis-card-title">Organisasi Perangkat Daerah</span>
                                </label>
                                <label class="rbac-card active-rbac" id="modalCardVertikal">
                                    <input type="radio" name="jenis_instansi" id="modalJenisVertikal" value="vertikal" checked>
                                    <span class="jenis-dot"></span>
                                    <i class="bi bi-building" style="color: #154679; font-size: 0.88rem;"></i>
                                    <span class="jenis-card-title">Organisasi Vertikal</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 ps-lg-4">
                        <div class="mb-3">
                            <label class="aksara-label">Nama Instansi (Indonesia)</label>
                            <input type="text" name="unitkerja_ind" id="modalNamaInd" required class="form-control aksara-input" placeholder="Contoh: Badan Kepegawaian Daerah Prov. Jateng">
                        </div>

                        <div class="mb-3">
                            <label class="aksara-label">Nama Instansi (English)</label>
                            <input type="text" name="unitkerja_en" id="modalNamaEn" required class="form-control aksara-input" placeholder="e.g. Regional Civil Service Agency">
                        </div>

                        <div class="mb-0">
                            <label class="aksara-label">Tim Pembina / Wali Data</label>
                            <select name="user_wali" id="modalUserWali" class="form-select aksara-input">
                                <option value="Kosong">- Pilih Tim Pembina / Walidata -</option>
                                <?php
                                $dbModalInstansi = \Config\Database::connect();
                                if ($dbModalInstansi->tableExists('m_tim')) {
                                    $userWaliModal = $dbModalInstansi->query("SELECT kode_tim as username, nama_tim as nama FROM m_tim ORDER BY kode_tim ASC")->getResultArray();
                                } else {
                                    $userWaliModal = $dbModalInstansi->query("SELECT username, nama FROM t_admin WHERE id_unitkerja = 'bps' ORDER BY nama ASC")->getResultArray();
                                }
                                foreach ($userWaliModal as $p) {
                                    echo "<option value='" . esc($p['username'], 'attr') . "'>" . esc($p['nama']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="mt-3">
                            <label class="aksara-label">Logo Instansi <span class="text-muted fw-normal">(Opsional)</span></label>
                            <div class="d-flex align-items-center gap-3 p-2 rounded-3" style="border: 1px dashed #cbd5e1; background: #f8fafc;">
                                <div class="d-flex align-items-center justify-content-center flex-shrink-0 overflow-hidden bg-white border" style="width: 48px; height: 48px; border-radius: 10px; border-color: #e2e8f0 !important; color: #64748b;">
                                    <i class="bi bi-bank2 fs-5" id="modalLogoFallback"></i>
                                    <img id="modalLogoPreview" src="" alt="Preview logo" style="width: 100%; height: 100%; object-fit: contain; padding: 3px; display: none;">
                                </div>
                                <div class="min-w-0 flex-grow-1">
                                    <input type="file" name="logo_instansi" id="modalLogoInput" accept=".png,.jpg,.jpeg,.webp" class="d-none">
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        <button type="button" id="btnPickInstansiLogo" class="btn btn-sm bg-white border fw-semibold shadow-none" style="font-size: 0.76rem; border-radius: 7px; border-color: #cbd5e1 !important; color: #154679;">
                                            <i class="bi bi-upload me-1"></i>Pilih Logo
                                        </button>
                                        <button type="button" id="btnRemoveInstansiLogo" class="btn btn-sm btn-link text-danger text-decoration-none p-0 fw-semibold d-none" style="font-size: 0.75rem;">
                                            <i class="bi bi-trash3 me-1"></i>Hapus logo khusus
                                        </button>
                                    </div>
                                    <div style="font-size: 0.72rem; color: #64748b; line-height: 1.3;">PNG/JPG/WebP, maks. 1 MB (otomatis 128px WebP)</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-white border-top px-4 py-3 justify-content-between" style="border-color: #e2e8f0 !important;">
                <button type="button" class="btn-aksara-cancel" data-bs-dismiss="modal">Batal</button>
                <button type="submit" id="modalInstansiSubmitBtn" class="btn-aksara-solid">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modalEl = document.getElementById('modalMasterInstansi');
    if (!modalEl) return;

    var formEl = document.getElementById('modalMasterInstansiForm');
    var idpIn = document.getElementById('modalInstansiIdp');
    var kodeIn = document.getElementById('modalKodeInstansi');
    var namaIndIn = document.getElementById('modalNamaInd');
    var namaEnIn = document.getElementById('modalNamaEn');
    var waliSel = document.getElementById('modalUserWali');
    var radioOpd = document.getElementById('modalJenisOpd');
    var radioVertikal = document.getElementById('modalJenisVertikal');
    var cardOpd = document.getElementById('modalCardOpd');
    var cardVertikal = document.getElementById('modalCardVertikal');
    var titleEl = document.getElementById('modalMasterInstansiLabel');
    var iconEl = document.getElementById('modalInstansiHeaderIcon');
    var submitBtn = document.getElementById('modalInstansiSubmitBtn');
    var logoInput = document.getElementById('modalLogoInput');
    var logoPreview = document.getElementById('modalLogoPreview');
    var logoFallback = document.getElementById('modalLogoFallback');
    var btnPickLogo = document.getElementById('btnPickInstansiLogo');
    var btnRemoveLogo = document.getElementById('btnRemoveInstansiLogo');
    var hapusLogoIn = document.getElementById('modalHapusLogo');

    function setLogoPreview(url, canRemove) {
        if (url) {
            logoPreview.src = url;
            logoPreview.style.display = 'block';
            logoFallback.style.display = 'none';
        } else {
            logoPreview.src = '';
            logoPreview.style.display = 'none';
            logoFallback.style.display = 'block';
        }
        if (btnRemoveLogo) {
            btnRemoveLogo.classList.toggle('d-none', !canRemove);
        }
    }

    if (btnPickLogo && logoInput) {
        btnPickLogo.addEventListener('click', function () {
            logoInput.click();
        });
    }
    if (logoInput) {
        logoInput.addEventListener('change', function () {
            var file = this.files && this.files[0] ? this.files[0] : null;
            if (!file) return;
            if (hapusLogoIn) hapusLogoIn.value = '0';
            var reader = new FileReader();
            reader.onload = function (ev) {
                setLogoPreview(ev.target.result, true);
            };
            reader.readAsDataURL(file);
        });
    }
    if (btnRemoveLogo) {
        btnRemoveLogo.addEventListener('click', function () {
            if (logoInput) logoInput.value = '';
            if (hapusLogoIn) hapusLogoIn.value = '1';
            setLogoPreview('', false);
        });
    }

    var addActionUrl = '<?= base_URL('index.php/admin/master_opd/act_add'); ?>';
    var editActionUrl = '<?= base_URL('index.php/admin/master_opd/act_edt'); ?>';

    if (window.jQuery && $.fn.select2 && waliSel) {
        $(waliSel).select2({
            theme: 'bootstrap-5',
            dropdownParent: $(modalEl),
            width: '100%',
            minimumResultsForSearch: Infinity
        });
    }

    function syncRbacCards() {
        var isOpd = radioOpd && radioOpd.checked;
        if (cardOpd) cardOpd.classList.toggle('active-rbac', isOpd);
        if (cardVertikal) cardVertikal.classList.toggle('active-rbac', !isOpd);
    }

    if (radioOpd) radioOpd.addEventListener('change', syncRbacCards);
    if (radioVertikal) radioVertikal.addEventListener('change', syncRbacCards);

    modalEl.addEventListener('show.bs.modal', function (event) {
        var btn = event.relatedTarget;
        var mode = (btn && btn.dataset && btn.dataset.mode === 'edit') ? 'edit' : 'add';

        if (formEl) formEl.reset();
        if (hapusLogoIn) hapusLogoIn.value = '0';
        if (logoInput) logoInput.value = '';
        setLogoPreview('', false);
        if (waliSel) {
            Array.prototype.slice.call(waliSel.querySelectorAll('option[data-temp-wali="1"]')).forEach(function (opt) {
                opt.remove();
            });
        }

        if (mode === 'edit' && btn) {
            if (formEl) formEl.action = editActionUrl;
            if (idpIn) idpIn.value = btn.dataset.id || '';
            if (kodeIn) kodeIn.value = btn.dataset.id || '';
            if (namaIndIn) namaIndIn.value = btn.dataset.ind || '';
            if (namaEnIn) namaEnIn.value = btn.dataset.en || '';
            setLogoPreview(btn.dataset.logo || '', btn.dataset.hasCustomLogo === '1');

            var jenis = (btn.dataset.jenis === 'opd') ? 'opd' : 'vertikal';
            if (radioOpd) radioOpd.checked = (jenis === 'opd');
            if (radioVertikal) radioVertikal.checked = (jenis !== 'opd');
            syncRbacCards();

            if (waliSel) {
                var waliVal = btn.dataset.wali || 'Kosong';
                waliSel.value = waliVal;
                if (waliVal !== '' && waliSel.value !== waliVal) {
                    var tempOpt = document.createElement('option');
                    tempOpt.value = waliVal;
                    tempOpt.textContent = waliVal;
                    tempOpt.setAttribute('data-temp-wali', '1');
                    waliSel.appendChild(tempOpt);
                    waliSel.value = waliVal;
                }
                if (window.jQuery && $.fn.select2) {
                    $(waliSel).trigger('change.select2');
                }
            }

            if (titleEl) titleEl.textContent = 'Edit Instansi';
            if (iconEl) iconEl.className = 'bi bi-pencil-square fs-5';
            if (submitBtn) submitBtn.innerHTML = '<i class="bi bi-check2-circle me-1"></i> Simpan Perubahan';
        } else {
            if (formEl) formEl.action = addActionUrl;
            if (idpIn) idpIn.value = '';
            if (radioVertikal) radioVertikal.checked = true;
            if (radioOpd) radioOpd.checked = false;
            syncRbacCards();
            if (waliSel) {
                waliSel.value = 'Kosong';
                if (window.jQuery && $.fn.select2) {
                    $(waliSel).trigger('change.select2');
                }
            }
            if (titleEl) titleEl.textContent = 'Tambah Instansi';
            if (iconEl) iconEl.className = 'bi bi-building fs-5';
            if (submitBtn) submitBtn.innerHTML = '<i class="bi bi-check-circle me-1"></i> Simpan Data';
        }
    });

    modalEl.addEventListener('shown.bs.modal', function () {
        if (kodeIn) kodeIn.focus();
    });

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.btn-del-instansi');
        if (!btn) return;
        e.preventDefault();
        var url = btn.getAttribute('href');
        var name = btn.getAttribute('data-name') || '';
        var kode = btn.getAttribute('data-kode') || '';

        if (typeof Swal === 'undefined') {
            if (confirm('Hapus instansi ' + name + ' (' + kode + ')?')) {
                window.location.href = url;
            }
            return;
        }

        var safeName = document.createElement('div');
        safeName.textContent = name + (kode ? ' (' + kode + ')' : '');

        window.AksaraModal.confirmDelete({
            title: 'Hapus Instansi?',
            bodyHtml: 'Apakah Anda yakin ingin menghapus instansi <strong>' + safeName.innerHTML + '</strong>?',
            confirmText: 'Ya, Hapus'
        }).then(function (result) {
            if (result.isConfirmed && url) {
                window.location.href = url;
            }
        });
    });
});
</script>
