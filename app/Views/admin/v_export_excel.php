<style>
    .aksara-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        overflow: hidden;
        height: calc(100vh - 118px);
        min-height: 500px;
        display: flex;
        flex-direction: column;
    }
    .aksara-search-group {
        background: #f8f9fa;
        height: 35px;
        border-radius: 8px;
        border: 1px solid #cbd5e1 !important;
        align-items: center;
        transition: all 0.2s ease;
    }
    .aksara-search-group:focus-within {
        border-color: #154679 !important;
        background: #ffffff;
        box-shadow: 0 4px 12px rgba(21, 70, 121, 0.08) !important;
    }
    .btn-aksara-primary {
        background-color: #154679 !important;
        border: none !important;
        color: #ffffff !important;
        height: 38px;
        border-radius: 8px !important;
        font-size: var(--fs-md) !important;
        font-weight: 700 !important;
        box-shadow: none !important;
    }
    .btn-aksara-primary:hover:not(:disabled) {
        background-color: #10365e !important;
        color: #ffffff !important;
    }
    .btn-aksara-primary:disabled {
        background-color: #94a3b8 !important;
        opacity: 1;
    }
    .btn-aksara-outline {
        background: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        color: #1e293b !important;
        height: 35px;
        border-radius: 8px !important;
        font-size: var(--fs-sm) !important;
        font-weight: 600 !important;
        white-space: nowrap;
        box-shadow: none !important;
    }
    .btn-aksara-outline:hover {
        background: #f8fafc !important;
        border-color: #94a3b8 !important;
    }
    .exp-dd-btn {
        height: 35px;
        border-radius: 8px;
        border-color: #cbd5e1 !important;
        font-size: var(--fs-sm);
    }
    .exp-dd-btn:disabled {
        background-color: #f1f5f9 !important;
        color: #64748b !important;
        opacity: 0.85;
    }
    .exp-dd-menu {
        min-width: 240px;
        max-height: 290px;
        overflow-y: auto;
        z-index: 1060;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f8fafc;
    }
    .exp-dd-menu .dropdown-item {
        font-size: var(--fs-sm);
        border-radius: 6px;
        padding: 6px 10px;
        white-space: normal;
    }
    .exp-dd-menu .dropdown-item.active,
    .exp-dd-menu .dropdown-item:active {
        background-color: #154679;
        color: #ffffff;
    }
    .exp-table-scroll {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        overflow-x: hidden;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f8fafc;
    }
    .exp-selected-scroll {
        flex: 1 1 auto;
        min-height: 120px;
        overflow-y: auto;
        background: #f8fafc;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f8fafc;
    }
    .exp-table thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        background: #f8f9fa;
        font-size: var(--fs-xs);
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #64748b;
        border-bottom: 1px solid #e2e8f0 !important;
        padding: 8px 10px;
    }
    .exp-table tbody td {
        padding: 8px 10px;
        border-bottom: 1px solid #f1f5f9 !important;
        vertical-align: middle;
        font-size: var(--fs-sm);
    }
    .exp-table tbody tr {
        cursor: pointer;
    }
    .exp-table tbody tr.is-selected {
        background: rgba(21, 70, 121, 0.06);
    }
    .no-pill {
        display: inline-block;
        background: #eef2f7;
        color: #154679;
        font-weight: 700;
        font-size: var(--fs-xs);
        padding: 3px 8px;
        border-radius: 6px;
        white-space: nowrap;
    }
    .btn-icon-aksara {
        width: 26px;
        height: 26px;
        padding: 0;
        border: none;
        border-radius: 6px;
        background: transparent;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .btn-icon-aksara:hover {
        background: #fee2e2;
        color: #dc2626;
    }
</style>

<div class="container-fluid p-0">
    <div class="row g-2">
        <!-- Panel Kiri: Filter & Tabel Data -->
        <div class="col-lg-8">
            <div class="aksara-card">
                <div class="p-2 border-bottom">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <a href="<?= base_url('admin/master_tabel'); ?>" class="btn btn-aksara-outline px-2 d-inline-flex align-items-center justify-content-center" style="width: 35px;" title="Kembali ke Master Tabel">
                            <i class="bi bi-arrow-left"></i>
                        </a>
                        <!-- Dropdown Bab -->
                        <div class="dropdown">
                            <button type="button" id="btnDdBab" class="btn btn-outline-secondary btn-sm border shadow-none px-2 py-1 d-flex align-items-center gap-2 bg-white text-dark dropdown-toggle exp-dd-btn" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false">
                                <span class="fw-semibold text-truncate" id="labelDdBab" style="max-width: 140px;">Semua Bab</span>
                            </button>
                            <div class="dropdown-menu shadow-lg border border-light-subtle rounded-4 p-2 mt-1 exp-dd-menu" id="menuDdBab" style="min-width: 310px;">
                                <button type="button" class="dropdown-item active" data-val="" data-label="Semua Bab">Semua Bab</button>
                                <?php foreach (($list_bab ?? []) as $bab): ?>
                                    <?php $lbl = $bab['kode_bab'] === '-' ? '-' : ($bab['kode_bab'] . '. ' . $bab['nama_bab']); ?>
                                    <button type="button" class="dropdown-item" data-val="<?= esc($bab['kode_bab'], 'attr'); ?>" data-label="<?= esc($lbl, 'attr'); ?>"><?= esc($lbl); ?></button>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Dropdown Sub-bab -->
                        <div class="dropdown">
                            <button type="button" id="btnDdSubBab" class="btn btn-outline-secondary btn-sm border shadow-none px-2 py-1 d-flex align-items-center gap-2 bg-white text-dark dropdown-toggle exp-dd-btn" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" disabled>
                                <span class="fw-semibold text-truncate" id="labelDdSubBab" style="max-width: 140px;">Semua Sub-bab</span>
                            </button>
                            <div class="dropdown-menu shadow-lg border border-light-subtle rounded-4 p-2 mt-1 exp-dd-menu" id="menuDdSubBab" style="min-width: 290px;">
                                <button type="button" class="dropdown-item active" data-val="" data-label="Semua Sub-bab">Semua Sub-bab</button>
                            </div>
                        </div>

                        <!-- Dropdown Sumber -->
                        <div class="dropdown">
                            <button type="button" id="btnDdSumber" class="btn btn-outline-secondary btn-sm border shadow-none px-2 py-1 d-flex align-items-center gap-2 bg-white text-dark dropdown-toggle exp-dd-btn" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false">
                                <span class="fw-semibold text-truncate" id="labelDdSumber" style="max-width: 120px;">Semua Sumber</span>
                            </button>
                            <div class="dropdown-menu shadow-lg border border-light-subtle rounded-4 p-2 mt-1 exp-dd-menu" id="menuDdSumber" style="min-width: 180px;">
                                <button type="button" class="dropdown-item active" data-val="all" data-label="Semua Sumber">Semua Sumber</button>
                                <button type="button" class="dropdown-item" data-val="dinamis" data-label="Tabel Dinamis">Tabel Dinamis</button>
                                <button type="button" class="dropdown-item" data-val="api" data-label="API Satu Data">API Satu Data</button>
                            </div>
                        </div>

                        <!-- Search Box & Pilih Semua -->
                        <div class="ms-auto d-flex align-items-center gap-2 flex-grow-1 justify-content-end" style="min-width: 210px;">
                            <div class="input-group input-group-sm aksara-search-group px-2 py-0" style="max-width: 220px;">
                                <span class="input-group-text bg-transparent border-0 py-0 ps-0 pe-2">
                                    <i class="bi bi-search text-muted" style="font-size: var(--fs-sm);"></i>
                                </span>
                                <input type="text" id="expSearchInput" class="form-control bg-transparent border-0 ps-0 py-1" placeholder="Cari tabel..." style="box-shadow: none; font-size: var(--fs-sm);">
                            </div>
                            <button type="button" class="btn btn-aksara-outline px-2 d-inline-flex align-items-center gap-1" id="btnSelectVisible">
                                <i class="bi bi-check2-all text-primary"></i><span>Pilih Semua</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="exp-table-scroll">
                    <table class="table table-hover mb-0 exp-table">
                        <thead>
                            <tr>
                                <th style="width: 40px;" class="text-center">
                                    <input type="checkbox" class="form-check-input" id="cbMasterVisible" title="Pilih semua yang tampil">
                                </th>
                                <th style="width: 100px; white-space: nowrap;">No. Tabel</th>
                                <th>Judul Tabel</th>
                                <th style="width: 120px;">Sumber</th>
                            </tr>
                        </thead>
                        <tbody id="expTableBody">
                            <tr>
                                <td colspan="4" class="p-4 text-center text-muted small">
                                    <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Memuat data tabel...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="px-3 py-2 border-top bg-white text-muted d-flex align-items-center justify-content-between" style="font-size: var(--fs-xs);">
                    <span id="expListCount">Memuat daftar tabel...</span>
                    <span>Maks. 50 tabel per ekspor</span>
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

                    <div class="row g-2 mb-2 flex-shrink-0">
                        <div class="col-6">
                            <label class="form-label fw-semibold text-dark mb-1" style="font-size: var(--fs-xs);">Dari Tahun</label>
                            <div class="dropdown">
                                <button type="button" id="btnDdDari" class="btn btn-outline-secondary btn-sm border shadow-none px-2 py-1 d-flex align-items-center justify-content-between w-100 bg-white text-dark dropdown-toggle exp-dd-btn" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="fw-semibold" id="labelDdDari"><?= (int) ($default_dari ?? 2023); ?></span>
                                </button>
                                <div class="dropdown-menu shadow-lg border border-light-subtle rounded-4 p-2 mt-1 exp-dd-menu w-100" id="menuDdDari" style="min-width: 120px;">
                                    <?php for ($y = 2015; $y <= ((int) date('Y') + 1); $y++): ?>
                                        <button type="button" class="dropdown-item <?= ($y === (int) ($default_dari ?? 2023)) ? 'active' : ''; ?>" data-val="<?= $y; ?>" data-label="<?= $y; ?>"><?= $y; ?></button>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold text-dark mb-1" style="font-size: var(--fs-xs);">Sampai Tahun</label>
                            <div class="dropdown">
                                <button type="button" id="btnDdSampai" class="btn btn-outline-secondary btn-sm border shadow-none px-2 py-1 d-flex align-items-center justify-content-between w-100 bg-white text-dark dropdown-toggle exp-dd-btn" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="fw-semibold" id="labelDdSampai"><?= (int) ($default_sampai ?? 2025); ?></span>
                                </button>
                                <div class="dropdown-menu shadow-lg border border-light-subtle rounded-4 p-2 mt-1 exp-dd-menu w-100" id="menuDdSampai" style="min-width: 120px;">
                                    <?php for ($y = 2015; $y <= ((int) date('Y') + 1); $y++): ?>
                                        <button type="button" class="dropdown-item <?= ($y === (int) ($default_sampai ?? 2025)) ? 'active' : ''; ?>" data-val="<?= $y; ?>" data-label="<?= $y; ?>"><?= $y; ?></button>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark mb-1" style="font-size: var(--fs-xs);">Nama File</label>
                            <div class="input-group input-group-sm aksara-search-group px-2 py-0" style="background: #ffffff;">
                                <input type="text" name="file_name" id="expFileName" class="form-control bg-transparent border-0 ps-0 py-1" placeholder="Contoh: tabel_utk_kabkot_2025" maxlength="100" style="box-shadow: none; font-size: var(--fs-sm);">
                                <span class="input-group-text bg-transparent border-0 text-muted py-0 pe-0 fw-semibold" style="font-size: var(--fs-xs);">.xlsx</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between mb-2 pt-1 flex-shrink-0">
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-semibold text-dark" style="font-size: var(--fs-sm);">Tabel Terpilih</span>
                            <span class="badge bg-primary-subtle text-primary" id="expSelectedCount">0 / 50</span>
                        </div>
                        <button type="button" class="btn btn-link text-secondary shadow-none p-0 fw-bold text-decoration-none d-none align-items-center gap-1" id="btnClearSelection" style="font-size: var(--fs-xs);">
                            <i class="bi bi-x-circle text-danger"></i><span>Kosongkan</span>
                        </button>
                    </div>

                    <div id="expSelectedList" class="border rounded-3 mb-2 exp-selected-scroll">
                        <div class="h-100 d-flex align-items-center justify-content-center text-muted small p-3">Belum ada tabel dipilih.</div>
                    </div>

                    <div id="expLimitWarn" class="alert alert-warning py-2 px-2 small d-none mb-2 flex-shrink-0">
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

    function bindDropdownMenu(menuId, labelId, onSelect) {
        var menuEl  = document.getElementById(menuId);
        var labelEl = document.getElementById(labelId);
        menuEl.addEventListener('click', function (e) {
            var item = e.target.closest('.dropdown-item');
            if (!item) return;
            menuEl.querySelectorAll('.dropdown-item').forEach(function (el) { el.classList.remove('active'); });
            item.classList.add('active');
            labelEl.textContent = item.getAttribute('data-label') || item.textContent;
            onSelect(item.getAttribute('data-val') || '');
        });
    }

    function populateSubBabMenu(kodeBab) {
        var btnSub   = document.getElementById('btnDdSubBab');
        var labelSub = document.getElementById('labelDdSubBab');
        var menuSub  = document.getElementById('menuDdSubBab');

        selectedSubBab = '';
        labelSub.textContent = 'Semua Sub-bab';
        menuSub.innerHTML = '';

        var optAll = document.createElement('button');
        optAll.type = 'button';
        optAll.className = 'dropdown-item active';
        optAll.setAttribute('data-val', '');
        optAll.setAttribute('data-label', 'Semua Sub-bab');
        optAll.textContent = 'Semua Sub-bab';
        menuSub.appendChild(optAll);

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
            opt.textContent = lbl;
            menuSub.appendChild(opt);
        });
        btnSub.disabled = false;
    }

    bindDropdownMenu('menuDdBab', 'labelDdBab', function (val) {
        selectedBab = val;
        populateSubBabMenu(val);
        loadTables();
    });
    bindDropdownMenu('menuDdSubBab', 'labelDdSubBab', function (val) {
        selectedSubBab = val;
        loadTables();
    });
    bindDropdownMenu('menuDdSumber', 'labelDdSumber', function (val) {
        selectedSumber = val || 'all';
        loadTables();
    });
    bindDropdownMenu('menuDdDari', 'labelDdDari', function (val) {
        document.getElementById('expDariTahun').value = val;
    });
    bindDropdownMenu('menuDdSampai', 'labelDdSampai', function (val) {
        document.getElementById('expSampaiTahun').value = val;
    });

    function renderSelectedPanel() {
        var total = selectedMap.size;
        selCountEl.textContent = total + ' / 50';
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
            emptyDiv.className = 'p-3 text-center text-muted small';
            emptyDiv.textContent = 'Belum ada tabel dipilih.';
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
            row.className = 'd-flex align-items-center justify-content-between gap-2 px-2 py-2 bg-white border-bottom';
            row.style.fontSize = '0.82rem';

            var textWrap = document.createElement('div');
            textWrap.className = 'text-truncate';
            var prefix = '[' + item.no_tabel + '] ';
            textWrap.textContent = prefix + item.judul_ind;
            textWrap.title = prefix + item.judul_ind;

            var rmBtn = document.createElement('button');
            rmBtn.type = 'button';
            rmBtn.className = 'btn-icon-aksara';
            rmBtn.innerHTML = '<i class="bi bi-x-lg"></i>';
            rmBtn.addEventListener('click', function () {
                selectedMap.delete(id);
                renderSelectedPanel();
                renderTableList();
            });

            row.appendChild(textWrap);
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

        currentRows.forEach(function (row) {
            var idStr = String(row.id);
            var isChecked = selectedMap.has(idStr);

            var tr = document.createElement('tr');
            if (isChecked) tr.className = 'is-selected';

            var tdCb = document.createElement('td');
            tdCb.className = 'text-center';
            var cb = document.createElement('input');
            cb.type = 'checkbox';
            cb.className = 'form-check-input';
            cb.checked = isChecked;
            tdCb.appendChild(cb);

            var tdNo = document.createElement('td');
            tdNo.className = 'fw-semibold';
            tdNo.style.color = '#154679';
            tdNo.style.whiteSpace = 'nowrap';
            tdNo.textContent = (row.no_tabel === '-.-' || row.no_tabel === '-') ? '-' : row.no_tabel;

            var tdJudul = document.createElement('td');
            var judulDiv = document.createElement('div');
            judulDiv.className = 'fw-semibold text-dark';
            judulDiv.textContent = row.judul_ind || '';
            var instDiv = document.createElement('div');
            instDiv.className = 'text-muted';
            instDiv.style.fontSize = '0.75rem';
            instDiv.textContent = row.unitkerja_ind || '-';
            tdJudul.appendChild(judulDiv);
            tdJudul.appendChild(instDiv);

            var tdSrc = document.createElement('td');
            var srcBadge = document.createElement('span');
            var isDyn = Number(row.is_dynamic) === 1;
            srcBadge.className = isDyn ? 'badge bg-success-subtle text-success' : 'badge bg-info-subtle text-info';
            srcBadge.style.fontSize = '0.72rem';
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
            tbodyEl.appendChild(tr);
        });

        syncMasterCheckbox();
    }

    function loadTables() {
        tbodyEl.innerHTML = '<tr><td colspan="4" class="p-4 text-center text-muted small"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Memuat data tabel...</td></tr>';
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
        renderTableList();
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
        renderTableList();
    });

    document.getElementById('btnClearSelection').addEventListener('click', function () {
        selectedMap.clear();
        renderSelectedPanel();
        renderTableList();
    });

    loadTables();
});
</script>
