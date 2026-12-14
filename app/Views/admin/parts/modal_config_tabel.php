<!-- ========================================================================= -->
<!-- MODAL: KONFIGURASI TAMPILAN TABEL DINAMIS (modal_config_tabel.php)        -->
<!-- Fitur canggih untuk memanipulasi struktur dan penyajian tabel portal data:-->
<!-- 1. Kolom & Label : Mengatur visibilitas kolom, label kustom, hierarki      -->
<!--    header bertingkat (menggunakan delimiter '||'), dan urutan kolom.      -->
<!-- 2. Pivot Mode     : Memutar matriks data (mentransformasikan baris/kolom) -->
<!--    dengan hierarki multi-level dan drag-drop custom ordering.              -->
<!-- 3. Agregasi Data  : Toggle hitung total per kelompok & grand total Jawa Tengah.-->
<!-- ========================================================================= -->
<style>
    /* Preview Cepat Tabel API - Selaras Minimalis & Elegan dengan Preview Tabel Dinamis */
    #preview-container {
        background: #ffffff !important;
        border: 1px solid #dee2e6 !important;
        border-radius: 8px !important;
    }

    #preview-container table,
    #preview-container .main-table,
    #preview-container .table {
        font-size: 11px !important;
        width: 100% !important;
        border-collapse: collapse !important;
        background: #ffffff !important;
        margin-bottom: 0 !important;
        border: 1px solid #dee2e6 !important;
    }

    #preview-container th,
    #preview-container td {
        padding: 5px 8px !important;
        font-size: 11px !important;
        border: 1px solid #dee2e6 !important;
        vertical-align: middle !important;
    }

    #preview-container thead {
        background: #ffffff !important;
    }

    #preview-container thead th {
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

    #preview-container thead th div {
        color: #212529 !important;
        font-weight: 700 !important;
    }

    #preview-container thead th i,
    #preview-container thead th small,
    #preview-container thead th .header-subtitle {
        color: #6c757d !important;
        font-size: 9.5px !important;
        font-weight: normal !important;
        font-style: italic !important;
    }

    #preview-container thead tr.num-row th {
        background: #ffffff !important;
        color: #6c757d !important;
        font-weight: normal !important;
        border: 1px solid #dee2e6 !important;
        font-size: 9.5px !important;
        padding: 3px 6px !important;
    }

    #preview-container tbody tr {
        background: #ffffff !important;
    }

    #preview-container tbody td {
        background: #ffffff !important;
        color: #212529 !important;
        border: 1px solid #dee2e6 !important;
    }

    #preview-container .category-row td,
    #preview-container tr.row-category td {
        background: #f8fafc !important;
        color: #334155 !important;
        font-weight: bold !important;
        border: 1px solid #dee2e6 !important;
        padding: 6px 10px !important;
    }

    #preview-container .total-row td,
    #preview-container .grand-total-row td,
    #preview-container tr.row-total td {
        background: #f8fafc !important;
        color: #212529 !important;
        font-weight: bold !important;
        border: 1px solid #dee2e6 !important;
    }

    #preview-container .table-responsive-dda {
        border: none !important;
        border-radius: 0 !important;
        margin-bottom: 0 !important;
        background: #ffffff !important;
    }
</style>
<!-- Modal Konfigurasi Tabel Dinamis -->
<div class="modal fade" id="configModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1.25rem;">
            <div class="modal-header border-0 pb-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h5 class="modal-title fw-bold text-dark mb-0"><i class="bi bi-sliders me-2 text-primary"></i> KONFIGURASI TABEL</h5>
                    <button type="button" class="btn btn-sm bg-white border rounded-3 px-3 fw-semibold shadow-none" onclick="resetConfigToDefault()" style="font-size: 11.5px; border-color: #fecaca; color: #b91c1c;" title="Reset seluruh kolom dan pengaturan pivot kembali ke kolom asli API">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset ke Default API
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-bold" onclick="toggleGuide()" style="font-size: 11px;">
                        <i class="bi bi-question-circle me-1"></i> PANDUAN PENGGUNA
                    </button>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body p-4">
                <ul class="nav nav-pills mb-4 gap-2 bg-light p-2 rounded-3" id="configTabs">
                    <li class="nav-item flex-fill">
                        <button class="nav-link active w-100 fw-bold py-2 rounded-3" data-bs-toggle="tab" data-bs-target="#cols-pane">Kolom & Label</button>
                    </li>
                    <li class="nav-item flex-fill">
                        <button class="nav-link w-100 fw-bold py-2 rounded-3" data-bs-toggle="tab" data-bs-target="#pivot-pane">Pivot Mode</button>
                    </li>
                </ul>

                <div id="guide-section" class="mb-3 rounded-3" style="display:none; background: #f8fafc; border: 1px solid #e2e8f0; border-left: 3px solid #154679; padding: 14px 16px;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0 d-flex align-items-center" style="font-size: 0.84rem; font-weight: 600; color: #154679;">
                            <i class="bi bi-lightbulb me-2"></i>Panduan Singkat
                        </h6>
                        <button type="button" class="btn-close btn-close-sm" onclick="toggleGuide()" style="font-size:10px" aria-label="Tutup panduan"></button>
                    </div>
                    <ul class="mb-0 ps-3 d-flex flex-column gap-1" style="font-size: 0.78rem; color: #475569; line-height: 1.5;">
                        <li><span class="fw-semibold text-dark">Kolom &amp; Label:</span> Gunakan ikon <i class="bi bi-grip-vertical"></i> untuk mengubah urutan kolom, dan gunakan <code class="text-primary">||</code> untuk membuat grouping header otomatis.</li>
                        <li><span class="fw-semibold text-dark">Pivot Mode:</span> Aktifkan untuk memutar data dengan memilih <em>Baris Tetap</em> (misal: Wilayah) dan <em>Kategori Kolom</em> (misal: Tahun).</li>
                        <li><span class="fw-semibold text-dark">Mapping:</span> Tarik &amp; lepaskan (<em>drag-drop</em>) item di area <em>Sesuaikan Hasil Putar</em> untuk mengatur urutan baris/kolom secara manual.</li>
                        <li><span class="fw-semibold text-dark">Terapkan:</span> Klik tombol <span class="fw-semibold text-dark">Terapkan &amp; Simpan</span> untuk memperbarui tampilan tabel di halaman utama.</li>
                    </ul>
                </div>

                <div class="tab-content border rounded-4 bg-white p-3 shadow-sm" style="min-height: 400px;">
                    <!-- TAB 1: KOLOM & LABEL -->
                    <div class="tab-pane fade show active" id="cols-pane">
                        <div class="py-2 px-3 mb-3 rounded-3" style="background: #eef4fb; color: #154679; border: 1px solid #c9dcf0; font-size: 11.5px;">
                            <i class="bi bi-info-circle me-1"></i> Tarik ikon <i class="bi bi-grip-vertical"></i> untuk merubah urutan. Gunakan <b>||</b> untuk header bertingkat.
                        </div>
                        <div id="col-list-container">
                            <!-- Kolom di-inject JS -->
                        </div>
                        <hr>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-check form-switch bg-light p-3 rounded-3 h-100 d-flex align-items-center">
                                    <input class="form-check-input ms-0 me-3" type="checkbox" id="merge-datasets" style="cursor: pointer;">
                                    <label class="form-check-label fw-bold small text-dark mb-0" for="merge-datasets" style="cursor: pointer;">Gabungkan Dataset</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check form-switch bg-light p-3 rounded-3 h-100 d-flex align-items-center">
                                    <input class="form-check-input ms-0 me-3" type="checkbox" id="group-by-region" style="cursor: pointer;">
                                    <label class="form-check-label fw-bold small text-dark mb-0" for="group-by-region" style="cursor: pointer;">Grup Wilayah (Kab/Kota)</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check form-switch bg-light p-3 rounded-3 h-100 d-flex align-items-center">
                                    <input class="form-check-input ms-0 me-3" type="checkbox" id="config_show_group_total" style="cursor: pointer;">
                                    <label class="form-check-label fw-bold small text-dark mb-0" for="config_show_group_total" style="cursor: pointer;">Jumlah per Kelompok Kolom</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check form-switch bg-light p-3 rounded-3 h-100 d-flex align-items-center">
                                    <input class="form-check-input ms-0 me-3" type="checkbox" id="config_show_total_col" style="cursor: pointer;">
                                    <label class="form-check-label fw-bold small text-dark mb-0" for="config_show_total_col" style="cursor: pointer;">Tampilkan Total (Baris JT)</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 2: PIVOT MODE -->
                    <div class="tab-pane fade" id="pivot-pane">
                        <div class="form-check form-switch mb-3 p-3 bg-light rounded-3">
                            <input class="form-check-input ms-0 me-2" type="checkbox" id="pivot-toggle">
                            <label class="form-check-label fw-bold" for="pivot-toggle">Aktifkan Putar Data (Pivot Mode)</label>
                        </div>
                        <div id="pivot-settings" style="display:none" class="p-2">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="small fw-bold text-muted mb-1">Baris Tetap (Hierarki)</label>
                                    <div id="pivot-row-container" class="bg-light rounded-3 p-2 overflow-auto" style="height: 120px; border: 1px solid #eef2f7;">
                                        <!-- Checkboxes -->
                                    </div>
                                    <div id="selected-pivot-row-order" class="mt-2 p-2 border rounded-3 bg-white" style="display:none">
                                        <small class="text-primary fw-bold d-block mb-1" style="font-size:9px">Urutan Baris (Tarik untuk atur):</small>
                                        <div id="pivot-row-order-list" class="d-flex flex-wrap gap-1"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="small fw-bold text-muted mb-1 d-block">Kategori Kolom (Hierarki)</label>
                                    <div id="pivot-col-container" class="bg-light rounded-3 p-2 overflow-auto" style="height: 120px; border: 1px solid #eef2f7;">
                                        <!-- Checkboxes -->
                                    </div>
                                    <div id="selected-pivot-col-order" class="mt-2 p-2 border rounded-3 bg-white" style="display:none">
                                        <small class="text-primary fw-bold d-block mb-1" style="font-size:9px">Urutan Kolom (Tarik untuk atur):</small>
                                        <div id="pivot-col-order-list" class="d-flex flex-wrap gap-1"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="small fw-bold text-muted mb-1">Kolom Nilai (Metrics)</label>
                                    <div id="pivot-val-container" class="bg-light rounded-3 p-2 overflow-auto" style="height: 120px; border: 1px solid #eef2f7;">
                                        <!-- Checkboxes -->
                                    </div>
                                    <div id="selected-pivot-val-order" class="mt-2 p-2 border rounded-3 bg-white" style="display:none">
                                        <small class="text-primary fw-bold d-block mb-1" style="font-size:9px">Urutan Nilai (Tarik untuk atur):</small>
                                        <div id="pivot-val-order-list" class="d-flex flex-wrap gap-1"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="small fw-bold text-muted mb-1">Induk Header (ID)</label>
                                    <input type="text" id="pivot-prefix" class="form-control form-control-sm border-0 bg-light rounded-3" placeholder="Contoh: Produksi || ">
                                </div>
                                <div class="col-md-6">
                                    <label class="small fw-bold text-muted mb-1">Induk Header (EN)</label>
                                    <input type="text" id="pivot-prefix-en" class="form-control form-control-sm border-0 bg-light rounded-3" placeholder="Example: Production || ">
                                </div>
                            </div>
                            <div class="form-check form-switch mt-3 mb-1">
                                <input class="form-check-input" type="checkbox" id="pivot-total-row" onchange="document.getElementById('pivot-only-total-wrapper').style.display = this.checked ? 'block' : 'none'" checked>
                                <label class="form-check-label small fw-bold" for="pivot-total-row">Hitung Total Horizontal (Baris)</label>
                            </div>
                            <div class="form-check form-switch mb-2 ms-4" id="pivot-only-total-wrapper">
                                <input class="form-check-input" type="checkbox" id="pivot-only-total">
                                <label class="form-check-label small text-muted" for="pivot-only-total">Sembunyikan Rincian (Hanya Tampilkan Total)</label>
                            </div>
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" id="pivot-total-col" onchange="toggleTotalColWrapper()" checked>
                                <label class="form-check-label small fw-bold" for="pivot-total-col">Hitung Total Vertikal (Baris Total Bawah)</label>
                            </div>
                            <div class="mb-2 ms-4" id="pivot-total-col-wrapper">
                                <select class="form-select form-select-sm mb-2" id="pivot-total-col-mode" onchange="onTotalColModeChange()" style="max-width: 280px;">
                                    <option value="jateng">Jawa Tengah</option>
                                    <option value="jumlah">Jumlah (Jumlah / Total)</option>
                                    <option value="runtun_waktu">Runtun Waktu (Multi-Tahun)</option>
                                    <option value="custom">Kustom (Isi Label Sendiri)</option>
                                </select>
                                <div class="mb-2 p-2 bg-light rounded-3 border" id="pivot-total-col-runtun" style="display:none; max-width: 420px;">
                                    <div class="mb-2">
                                        <label class="form-label text-muted mb-1" style="font-size: 11px;">Label Baris Total Kiri:</label>
                                        <select class="form-select form-select-sm" id="pivot-total-col-runtun-label" onchange="onTotalColModeChange()" style="max-width: 240px;">
                                            <option value="jumlah">Jumlah / Total</option>
                                            <option value="jateng">Jawa Tengah</option>
                                            <option value="custom">Kustom...</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="form-label text-muted mb-1 d-block" style="font-size: 11px;">Tahun Ditampilkan di Bawah:</label>
                                        <div class="d-flex flex-wrap gap-2" id="pivot-total-col-years-list"></div>
                                    </div>
                                </div>
                                <div class="row g-2" id="pivot-total-col-custom" style="display:none; max-width: 420px;">
                                    <div class="col-6">
                                        <input type="text" class="form-control form-control-sm" id="pivot-total-col-id" placeholder="Label ID (mis: Jumlah)">
                                    </div>
                                    <div class="col-6">
                                        <input type="text" class="form-control form-control-sm" id="pivot-total-col-en" placeholder="Label EN (mis: Total)">
                                    </div>
                                </div>
                            </div>
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" id="pivot-metric-first">
                                <label class="form-check-label small fw-bold text-primary" for="pivot-metric-first"><i class="bi bi-diagram-3-fill me-1"></i> Prioritas Metrik (Metrik &raquo; Tahun)</label>
                            </div>
                            <div class="form-check form-switch mb-4">
                                <input class="form-check-input" type="checkbox" id="pivot-metrics-as-row">
                                <label class="form-check-label small fw-bold text-success" for="pivot-metrics-as-row"><i class="bi bi-layout-text-sidebar-reverse me-1"></i> Jadikan Metrik sebagai Baris (Portrait Mode)</label>
                            </div>
                            
                            <!-- Mapping Area -->
                            <div id="pivot-mapping-area" style="display:none">
                                <label class="fw-bold small text-primary mb-2 border-top pt-3 w-100"><i class="bi bi-pencil-square me-1"></i> Sesuaikan Hasil Putar (Mapping)</label>
                                <div id="pivot-mapping-list" class="bg-light p-3 rounded-3"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PREVIEW AREA (Outside Tabs for visibility) -->
                <div id="preview-area" class="mt-4 border-top pt-3" style="display:none">
                    <h6 class="fw-bold small text-muted mb-2 ps-1"><i class="bi bi-eye me-1"></i> Preview Cepat (5 Baris)</h6>
                    <div id="preview-container" class="bg-white overflow-auto" style="max-height: 320px; font-size: 11px;"></div>
                    <div class="text-center mt-2">
                        <button type="button" onclick="document.getElementById('preview-area').style.display='none'" class="btn btn-sm btn-link text-muted text-decoration-none">Sembunyikan Preview</button>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-0 p-4 pt-2 d-flex justify-content-between">
                <button type="button" class="btn btn-light px-4 fw-bold rounded-3 text-muted" data-bs-dismiss="modal">Tutup</button>
                <div class="d-flex gap-2">
                    <button type="button" onclick="showPreview()" class="btn btn-info text-white px-4 fw-bold rounded-pill"><i class="bi bi-eye me-1"></i> Preview</button>
                    <button type="button" onclick="applyConfiguration()" class="btn btn-primary px-4 fw-bold rounded-pill shadow-primary"><i class="bi bi-check-circle me-1"></i> Terapkan & Simpan</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleTotalColWrapper() {
        const checked = document.getElementById('pivot-total-col')?.checked;
        const wrapper = document.getElementById('pivot-total-col-wrapper');
        if (wrapper) wrapper.style.display = checked ? 'block' : 'none';
    }

    function onTotalColModeChange() {
        const mode = document.getElementById('pivot-total-col-mode')?.value || 'jateng';
        const runtunBox = document.getElementById('pivot-total-col-runtun');
        const customBox = document.getElementById('pivot-total-col-custom');
        const runtunLabelMode = document.getElementById('pivot-total-col-runtun-label')?.value || 'jumlah';
        if (runtunBox) runtunBox.style.display = (mode === 'runtun_waktu') ? 'block' : 'none';
        if (customBox) {
            const showCustom = (mode === 'custom') || (mode === 'runtun_waktu' && runtunLabelMode === 'custom');
            customBox.style.display = showCustom ? 'flex' : 'none';
        }
    }

    function getAvailableApiYears() {
        const allRows = (typeof rawApiResults !== 'undefined' && Array.isArray(rawApiResults))
            ? rawApiResults.flatMap(r => (typeof getRowsFromApiResult === 'function' ? getRowsFromApiResult(r) : []))
            : [];
        const years = [...new Set(allRows.map(item => String(item.tahun || item.tahun_data || item.year || '').trim()).filter(y => /^\d{4}$/.test(y)))];
        years.sort((a, b) => b.localeCompare(a, undefined, { numeric: true }));
        return years;
    }

    function renderTotalColYearsList(selectedYears = null) {
        const container = document.getElementById('pivot-total-col-years-list');
        if (!container) return;
        const years = getAvailableApiYears();
        if (years.length === 0) {
            container.innerHTML = '<span class="text-muted fst-italic" style="font-size: 11px;">Data API tidak memiliki kolom tahun multi-tahun.</span>';
            return;
        }
        const activeSet = Array.isArray(selectedYears) && selectedYears.length > 0
            ? new Set(selectedYears.map(String))
            : new Set(years);
        container.innerHTML = years.map(y => `
            <div class="form-check form-check-inline mb-0">
                <input class="form-check-input pivot-runtun-year-check" type="checkbox" id="runtun_yr_${y}" value="${y}" ${activeSet.has(y) ? 'checked' : ''}>
                <label class="form-check-label small" for="runtun_yr_${y}" style="font-size: 11.5px;">${y}</label>
            </div>
        `).join('');
    }

    function getTotalColLabelConfig() {
        const mode = document.getElementById('pivot-total-col-mode')?.value || 'jateng';
        if (mode === 'jumlah') {
            return { mode: 'jumlah', label_id: 'Jumlah', label_en: 'Total' };
        }
        if (mode === 'runtun_waktu') {
            const labelMode = document.getElementById('pivot-total-col-runtun-label')?.value || 'jumlah';
            const checkedYears = Array.from(document.querySelectorAll('.pivot-runtun-year-check:checked')).map(cb => cb.value);
            let labelId = 'Jumlah';
            let labelEn = 'Total';
            if (labelMode === 'jateng') {
                labelId = 'Jawa Tengah';
                labelEn = '';
            } else if (labelMode === 'custom') {
                labelId = (document.getElementById('pivot-total-col-id')?.value || '').trim() || 'Jumlah';
                labelEn = (document.getElementById('pivot-total-col-en')?.value || '').trim();
            }
            return {
                mode: 'runtun_waktu',
                label_mode: labelMode,
                label_id: labelId,
                label_en: labelEn,
                years: checkedYears
            };
        }
        if (mode === 'custom') {
            return {
                mode: 'custom',
                label_id: (document.getElementById('pivot-total-col-id')?.value || '').trim() || 'Jumlah',
                label_en: (document.getElementById('pivot-total-col-en')?.value || '').trim()
            };
        }
        return { mode: 'jateng', label_id: 'Jawa Tengah', label_en: '' };
    }

    function applyTotalColConfigToUI(pivotCfg) {
        const saved = pivotCfg?.total_col_label;
        const legacyJt = pivotCfg?.mappings?.['Jawa Tengah'];
        let mode = 'jateng';
        let labelMode = 'jumlah';
        let labelId = 'Jawa Tengah';
        let labelEn = '';
        let savedYears = null;

        if (saved && saved.mode) {
            mode = saved.mode;
            labelMode = saved.label_mode || 'jumlah';
            labelId = saved.label_id || labelId;
            labelEn = saved.label_en ?? '';
            savedYears = Array.isArray(saved.years) ? saved.years : null;
        } else if (legacyJt && (legacyJt.label_id !== 'Jawa Tengah' || (legacyJt.label_en && legacyJt.label_en !== 'Central Java'))) {
            if (legacyJt.label_id === 'Jumlah' && (legacyJt.label_en || 'Total') === 'Total') {
                mode = 'jumlah';
            } else {
                mode = 'custom';
            }
            labelId = legacyJt.label_id || 'Jawa Tengah';
            labelEn = legacyJt.label_en ?? '';
        }

        const modeEl = document.getElementById('pivot-total-col-mode');
        const runtunLabelEl = document.getElementById('pivot-total-col-runtun-label');
        const idEl = document.getElementById('pivot-total-col-id');
        const enEl = document.getElementById('pivot-total-col-en');
        if (modeEl) modeEl.value = mode;
        if (runtunLabelEl) runtunLabelEl.value = labelMode;
        if (idEl) idEl.value = labelId;
        if (enEl) enEl.value = labelEn;

        renderTotalColYearsList(savedYears);
        toggleTotalColWrapper();
        onTotalColModeChange();
    }

    function getConfigFromModal() {
        const colItems = document.querySelectorAll('.col-item');
        const config = {
            columns: [],
            pivot: {
                enabled: document.getElementById('pivot-toggle').checked,
                row: Array.from(document.querySelectorAll('.pivot-row-order-item')).map(div => div.dataset.key),
                col: Array.from(document.querySelectorAll('.pivot-col-order-item')).map(div => div.dataset.key),
                val: Array.from(document.querySelectorAll('.pivot-val-order-item')).map(div => div.dataset.key), 
                total_row: document.getElementById('pivot-total-row').checked,
                only_total: document.getElementById('pivot-only-total').checked,
                total_col: document.getElementById('pivot-total-col').checked,
                total_col_label: getTotalColLabelConfig(),
                metric_first: document.getElementById('pivot-metric-first').checked,
                metrics_as_row: document.getElementById('pivot-metrics-as-row').checked,
                prefix: document.getElementById('pivot-prefix').value,
                prefix_en: document.getElementById('pivot-prefix-en').value,
                mappings: {}
            },
            merge_datasets: document.getElementById('merge-datasets').checked,
            show_total_col: document.getElementById('config_show_total_col').checked,
            show_group_total: document.getElementById('config_show_group_total').checked,
            group_by_region: document.getElementById('group-by-region').checked
        };

        document.querySelectorAll('.pivot-map-id').forEach((input, idx) => {
            const cat = input.dataset.cat;
            config.pivot.mappings[cat] = {
                label_id: input.value || cat,
                label_en: document.querySelectorAll('.pivot-map-en')[idx].value || ''
            };
        });
        
        // Capture Mapping Order
        config.pivot.mapping_order = Array.from(document.querySelectorAll('.mapping-item')).map(div => div.dataset.key);

        colItems.forEach(item => {
            config.columns.push({
                key: item.dataset.key,
                label_id: item.querySelector('.label-id').value,
                label_en: item.querySelector('.label-en').value,
                visible: item.querySelector('.visibility-check').checked,
                format: item.querySelector('.col-format').value || 'number'
            });
        });
        return config;
    }


    function openConfigModal() {
      try {
        const modalEl = document.getElementById('configModal');
        let bootstrapModal = bootstrap.Modal.getInstance(modalEl);
        if (!bootstrapModal) bootstrapModal = new bootstrap.Modal(modalEl);
        
        const container = document.getElementById('col-list-container');
        container.innerHTML = '';

        const firstTable = rawApiResults[0]; 
        const dataRows = getRowsFromApiResult(firstTable);
        const baseKeys = (dataRows.length > 0) ? Object.keys(dataRows[0]) : [];

        // AMBIL CONFIG YANG ADA ATAU DEFAULT (STATEFUL)
        if (typeof currentTableConfig === 'string') {
            try {
                currentTableConfig = JSON.parse(currentTableConfig);
                if (typeof currentTableConfig === 'string') currentTableConfig = JSON.parse(currentTableConfig); // In case double encoded
            } catch(e) {}
        }

        // AUTO-SCHEMA RECONCILIATION:
        // Cek apakah kolom di currentTableConfig masih cocok dengan kolom asli API baru (baseKeys).
        // Jika tabel baru punya skema kolom berbeda (misal clone tahun lalu atau ganti link API),
        // otomatis reset currentTableConfig agar kolom terbaru API langsung muncul tanpa inspect console!
        if (currentTableConfig && typeof currentTableConfig === 'object' && Array.isArray(currentTableConfig.columns) && baseKeys.length > 0) {
            const cfgKeys = currentTableConfig.columns.map(c => c.key);
            const commonKeys = baseKeys.filter(k => cfgKeys.includes(k));
            if (commonKeys.length === 0) {
                console.warn("Skema kolom API berbeda dengan config lama. Mereset config ke kolom default API...");
                currentTableConfig = null;
            }
        }

        const hasIndicatorPattern = baseKeys.some(k => k.toLowerCase() === 'indikator') && baseKeys.some(k => k.toLowerCase() === 'nilai') && baseKeys.length >= 4;

        if (!currentTableConfig || typeof currentTableConfig !== 'object') {
            if (hasIndicatorPattern) {
                currentTableConfig = buildSmartPivotConfig(baseKeys, dataRows);
            } else {
                currentTableConfig = {
                    columns: baseKeys.map(k => ({ key: k, label_id: k, label_en: '', visible: true, format: 'number' })),
                    pivot: { enabled: false, row: [], col: [], val: [], total_row: true, total_col: true, prefix: '', prefix_en: '', mappings: {} },
                    merge_datasets: false,
                    show_total_col: false,
                    show_group_total: false,
                    group_by_region: true
                };
            }
        } else if (hasIndicatorPattern && (!currentTableConfig.pivot || (!currentTableConfig.pivot.enabled && (!currentTableConfig.pivot.col || currentTableConfig.pivot.col.length === 0)))) {
            currentTableConfig = buildSmartPivotConfig(baseKeys, dataRows);
        }
        
        // MIGRASI/NORMALISASI CONFIG LAMA
        if (!currentTableConfig.columns || !Array.isArray(currentTableConfig.columns)) {
            if (currentTableConfig.columns && typeof currentTableConfig.columns === 'object' && currentTableConfig.columns !== null) {
                currentTableConfig.columns = Object.values(currentTableConfig.columns);
            } else {
                currentTableConfig.columns = baseKeys.map(k => ({ key: k, label_id: k, label_en: '', visible: true, format: 'number' }));
            }
        }
        if (!currentTableConfig.pivot) {
            currentTableConfig.pivot = { enabled: false, row: [], col: [], val: [], total_row: true, total_col: true, prefix: '', prefix_en: '', mappings: {} };
        }
        ['row', 'col', 'val'].forEach(t => {
            if (currentTableConfig.pivot[t] && !Array.isArray(currentTableConfig.pivot[t])) {
                if (typeof currentTableConfig.pivot[t] === 'object') {
                    currentTableConfig.pivot[t] = Object.values(currentTableConfig.pivot[t]);
                } else {
                    currentTableConfig.pivot[t] = [currentTableConfig.pivot[t]];
                }
            } else if (!currentTableConfig.pivot[t]) {
                currentTableConfig.pivot[t] = [];
            }
        });
        if (currentTableConfig.pivot.total_col === undefined) currentTableConfig.pivot.total_col = true;

        // Render Kolom
        currentTableConfig.columns.forEach(col => {
            const div = document.createElement('div');
            div.className = 'col-item d-flex align-items-center gap-3 bg-light p-2 rounded-3 mb-2 border border-light';
            div.dataset.key = col.key;
            div.innerHTML = `
                <i class="bi bi-grip-vertical text-muted fs-5 cursor-move"></i>
                <input class="form-check-input visibility-check ms-0" type="checkbox" ${col.visible ? 'checked' : ''}>
                <div class="flex-grow-1">
                    <div class="row g-2 align-items-center">
                        <div class="col-12 d-flex justify-content-between align-items-center">
                            <small class="font-monospace fw-bold text-primary">${col.key}</small>
                            <select class="form-select form-select-sm col-format border-0 bg-white py-0 pe-4" style="width:auto; font-size:9px;">
                                <option value="number" ${col.format === 'number' ? 'selected' : ''}>Angka</option>
                                <option value="decimal" ${col.format === 'decimal' ? 'selected' : ''}>Desimal (0,00)</option>
                                <option value="percent" ${col.format === 'percent' ? 'selected' : ''}>Persentase (%)</option>
                                <option value="currency" ${col.format === 'currency' ? 'selected' : ''}>Mata Uang (Rp)</option>
                                <option value="ribuan" ${col.format === 'ribuan' ? 'selected' : ''}>Ribuan (Val / 1.000)</option>
                                <option value="jutaan" ${col.format === 'jutaan' ? 'selected' : ''}>Jutaan (Val / 1.000.000)</option>
                            </select>
                        </div>
                        <div class="col-6"><input type="text" class="form-control form-control-sm label-id border-0 shadow-sm" value="${col.label_id}" placeholder="Label ID"></div>
                        <div class="col-6"><input type="text" class="form-control form-control-sm label-en border-0 shadow-sm" value="${col.label_en}" placeholder="Label EN"></div>
                    </div>
                </div>
            `;
            container.appendChild(div);
        });

        try { new Sortable(container, { animation: 150, handle: '.cursor-move' }); } catch(e) { console.warn('SortableJS not loaded'); }

        // Restore Pivot Checklists (Row, Col, Val)
        ['row', 'col', 'val'].forEach(type => {
            const container = document.getElementById(`pivot-${type}-container`);
            container.innerHTML = '';
            baseKeys.forEach(key => {
                const isChecked = Array.isArray(currentTableConfig.pivot[type]) && currentTableConfig.pivot[type].includes(key) ? 'checked' : '';
                const div = document.createElement('div');
                div.className = 'form-check small mb-1';
                div.innerHTML = `
                    <input class="form-check-input pivot-${type}-check" type="checkbox" value="${key}" id="chk-${type}-${key}" ${isChecked} onchange="refreshPivotOrderList('${type}')">
                    <label class="form-check-label fw-bold text-dark" for="chk-${type}-${key}" style="font-size:11px;">${key}</label>
                `;
                container.appendChild(div);
            });

            refreshPivotOrderList(type);
            try {
                new Sortable(document.getElementById(`pivot-${type}-order-list`), { 
                    animation: 100, 
                    onEnd: () => { updatePivotMappingUI(); } 
                });
            } catch(e) { console.warn('SortableJS not loaded'); }
        });

        // Restore Switch & Values
        document.getElementById('pivot-toggle').checked = currentTableConfig.pivot.enabled;
        document.getElementById('pivot-settings').style.display = currentTableConfig.pivot.enabled ? 'block' : 'none';
        document.getElementById('pivot-prefix').value = currentTableConfig.pivot.prefix || '';
        document.getElementById('pivot-prefix-en').value = currentTableConfig.pivot.prefix_en || '';
        document.getElementById('pivot-total-row').checked = currentTableConfig.pivot.total_row !== false;
        document.getElementById('pivot-only-total').checked = currentTableConfig.pivot.only_total || false;
        document.getElementById('pivot-only-total-wrapper').style.display = document.getElementById('pivot-total-row').checked ? 'block' : 'none';
        document.getElementById('pivot-total-col').checked = currentTableConfig.pivot.total_col !== false;
        applyTotalColConfigToUI(currentTableConfig.pivot);
        document.getElementById('pivot-metric-first').checked = currentTableConfig.pivot.metric_first || false;
        document.getElementById('pivot-metrics-as-row').checked = currentTableConfig.pivot.metrics_as_row || false;
        document.getElementById('merge-datasets').checked = currentTableConfig.merge_datasets;
        document.getElementById('config_show_total_col').checked = currentTableConfig.show_total_col || false;
        document.getElementById('config_show_group_total').checked = currentTableConfig.show_group_total || false;
        document.getElementById('group-by-region').checked = currentTableConfig.group_by_region !== false;

        if (currentTableConfig.pivot.enabled && currentTableConfig.pivot.col) {
            updatePivotMappingUI();
        }

        const toggle = document.getElementById('pivot-toggle');
        if (!toggle.dataset.hasListener) {
            toggle.addEventListener('change', function() {
                document.getElementById('pivot-settings').style.display = this.checked ? 'block' : 'none';
                if (this.checked) updatePivotMappingUI();
            });
            document.getElementById('pivot-total-row').addEventListener('change', updatePivotMappingUI);
            document.getElementById('pivot-total-col').addEventListener('change', updatePivotMappingUI);
            document.getElementById('pivot-metrics-as-row').addEventListener('change', updatePivotMappingUI);
            toggle.dataset.hasListener = "true";
        }

        // Initialize Sortable for Mapping List
        const mappingList = document.getElementById('pivot-mapping-list');
        if (mappingList && !mappingList.dataset.sortableInitialized) {
            try {
                new Sortable(mappingList, { 
                    animation: 150, 
                    handle: '.cursor-move',
                    ghostClass: 'sortable-ghost'
                });
            } catch(e) { console.warn('SortableJS not loaded'); }
            mappingList.dataset.sortableInitialized = "true";
        }

        bootstrapModal.show();
      } catch (err) {
        console.error("Error opening config modal:", err);
        alert("Gagal membuka konfigurasi: " + err.message + "\n\nStack:\n" + err.stack);
      }
    }
    
    function buildSmartPivotConfig(baseKeys, dataRows) {
        const ignoreCols = ['id', 'tahun', 'tahun_data', 'year', 'periode', 'satuan', 'unit', 'kode_wilayah', 'kode_kabupatenkota'];
        const valCandidates = baseKeys.filter(k => ['nilai', 'jumlah', 'total', 'value', 'realisasi'].includes(k.toLowerCase()));
        const valCol = valCandidates.length > 0 ? valCandidates[0] : baseKeys[baseKeys.length - 1];
        const catCandidates = baseKeys.filter(k => !ignoreCols.includes(k.toLowerCase()) && k !== valCol);

        let rowCol = catCandidates[0] || baseKeys[0];
        let colCol = catCandidates.find(k => ['indikator', 'jenis_kelamin', 'gender', 'kategori', 'sub_kategori'].includes(k.toLowerCase())) || catCandidates[1] || 'tahun_data';

        if (catCandidates.length >= 2 && dataRows && dataRows.length > 0) {
            const cardA = new Set(dataRows.map(r => r[catCandidates[0]])).size;
            const cardB = new Set(dataRows.map(r => r[catCandidates[1]])).size;
            if (cardA >= cardB) {
                rowCol = catCandidates[0];
                colCol = catCandidates[1];
            } else {
                rowCol = catCandidates[1];
                colCol = catCandidates[0];
            }
        }

        return {
            columns: baseKeys.map(k => ({ key: k, label_id: k, label_en: '', visible: true, format: 'number' })),
            pivot: {
                enabled: true,
                row: rowCol ? [rowCol] : [],
                col: colCol ? [colCol] : [],
                val: valCol ? [valCol] : [],
                total_row: true,
                only_total: false,
                total_col: true,
                metric_first: false,
                metrics_as_row: false,
                prefix: '',
                prefix_en: '',
                mappings: {},
                mapping_order: []
            },
            merge_datasets: false,
            show_total_col: false,
            show_group_total: false,
            group_by_region: true
        };
    }

    function autoPivotConfig() {
        const firstTable = rawApiResults[0];
        const dataRows = getRowsFromApiResult(firstTable);
        const baseKeys = (dataRows.length > 0) ? Object.keys(dataRows[0]) : [];
        if (baseKeys.length === 0) return;
        currentTableConfig = buildSmartPivotConfig(baseKeys, dataRows);
        openConfigModal();
        const pivotTabBtn = document.querySelector('button[data-bs-target="#pivot-pane"]');
        if (pivotTabBtn) bootstrap.Tab.getOrCreateInstance(pivotTabBtn).show();
    }

    function resetConfigToDefault() {
        if (!confirm("Reset semua pengaturan kolom dan pivot kembali ke format default API saat ini?")) return;
        currentTableConfig = null;
        if (Array.isArray(rawApiResults)) {
            rawApiResults.forEach(r => { r.config_tabel = null; });
        }
        openConfigModal();
    }

    function toggleGuide() {
        const guide = document.getElementById('guide-section');
        guide.style.display = (guide.style.display === 'none') ? 'block' : 'none';
    }

    function refreshPivotOrderList(type = 'col') {
        const checked = Array.from(document.querySelectorAll(`.pivot-${type}-check:checked`)).map(cb => cb.value);
        const orderContainer = document.getElementById(`selected-pivot-${type}-order`);
        const list = document.getElementById(`pivot-${type}-order-list`);
        
        // Use saved order if current UI list is empty (first time opening modal)
        let currentOrder = Array.from(document.querySelectorAll(`.pivot-${type}-order-item`)).map(d => d.dataset.key);
        if (currentOrder.length === 0 && currentTableConfig?.pivot?.[type]) {
            currentOrder = currentTableConfig.pivot[type];
        }
        
        const finalOrder = currentOrder.filter(k => checked.includes(k));
        checked.forEach(k => { if(!finalOrder.includes(k)) finalOrder.push(k); });

        list.innerHTML = '';
        if (finalOrder.length > 0) {
            orderContainer.style.display = 'block';
            finalOrder.forEach(key => {
                const badge = document.createElement('div');
                badge.className = `pivot-${type}-order-item badge bg-primary cursor-move p-2`;
                badge.dataset.key = key;
                badge.innerHTML = `<i class="bi bi-grip-vertical me-1"></i>${key}`;
                list.appendChild(badge);
            });
        } else {
            orderContainer.style.display = 'none';
        }
        updatePivotMappingUI();
    }

    function updatePivotMappingUI() {
        const pivotRow = Array.from(document.querySelectorAll('.pivot-row-order-item')).map(div => div.dataset.key);
        const pivotCol = Array.from(document.querySelectorAll('.pivot-col-order-item')).map(div => div.dataset.key);
        const pivotVal = Array.from(document.querySelectorAll('.pivot-val-order-item')).map(div => div.dataset.key);
        const hasTotalRow = document.getElementById('pivot-total-row').checked;
        const hasTotalCol = document.getElementById('pivot-total-col').checked;
        const mappingArea = document.getElementById('pivot-mapping-area');
        const mappingList = document.getElementById('pivot-mapping-list');
        
        if ((pivotCol.length === 0 && pivotRow.length === 0) || !document.getElementById('pivot-toggle').checked) {
            mappingArea.style.display = 'none';
            return;
        }

        const data = getRowsFromApiResult(rawApiResults[0]);
        const allTargetKeys = new Set();
        const allTargetCols = [];

        const addKey = (key, type) => {
            if (!key || allTargetKeys.has(key)) return;
            allTargetKeys.add(key);
            allTargetCols.push({ key, type });
        };

        // 1. Baris Tetap (Row headers)
        pivotRow.forEach(rk => {
            addKey(rk, 'Nama Baris: ' + rk);
            const rowValues = [...new Set(data.map(item => String(item[rk] || 'N/A')))].sort();
            rowValues.forEach(rv => addKey(rv, 'Isi Baris: ' + rk));
        });

        // 2. Kategori Kolom (Col headers)
        pivotCol.forEach(ck => {
            const colValues = [...new Set(data.map(item => String(item[ck] || 'N/A')))].sort();
            colValues.forEach(cv => addKey(cv, 'Isi Kolom: ' + ck));
        });
        
        const generateCatKey = (item) => pivotCol.map(k => String(item[k] || 'N/A')).join(' || ');
        const categories = [...new Set(data.map(item => generateCatKey(item)))].sort();
        categories.forEach(cat => addKey(cat, 'Gabungan Kolom (Hierarki)'));

        // 3. Kolom Nilai (Metrics)
        pivotVal.forEach(vk => addKey(vk, 'Metric / Nilai'));

        // 4. Total Horizontal
        if (hasTotalRow) addKey('Jumlah', 'Total Horizontal');

        // Apply saved order if exists
        if (currentTableConfig?.pivot?.mapping_order) {
            const savedOrder = currentTableConfig.pivot.mapping_order;
            allTargetCols.sort((a, b) => {
                let idxA = savedOrder.indexOf(a.key);
                let idxB = savedOrder.indexOf(b.key);
                if (idxA === -1) idxA = 999;
                if (idxB === -1) idxB = 999;
                return idxA - idxB;
            });
        }

        mappingArea.style.display = 'block';
        mappingList.innerHTML = '';
        
        allTargetCols.forEach(col => {
            let saved = currentTableConfig?.pivot?.mappings?.[col.key] || { label_id: col.key, label_en: '' };
            const div = document.createElement('div');
            div.className = 'mapping-item mb-3 pb-3 border-bottom border-white';
            div.dataset.key = col.key;
            div.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-grip-vertical text-muted cursor-move" style="font-size: 16px;"></i>
                        <span class="small fw-bold text-muted font-monospace">Key: ${col.key}</span>
                    </div>
                    <span class="badge bg-white text-primary border" style="font-size:9px">${col.type}</span>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="d-block" style="font-size:9px; color:#aaa">Label ID (Indonesia)</label>
                        <input type="text" class="form-control form-control-sm pivot-map-id border-0 bg-white" data-cat="${col.key}" value="${saved.label_id}" placeholder="Label ID">
                    </div>
                    <div class="col-6">
                        <label class="d-block" style="font-size:9px; color:#aaa">Label EN (English)</label>
                        <input type="text" class="form-control form-control-sm pivot-map-en border-0 bg-white" value="${saved.label_en}" placeholder="Label EN">
                    </div>
                </div>
            `;
            mappingList.appendChild(div);
        });
    }

    function applyConfiguration() {
        const config = getConfigFromModal();
        currentTableConfig = config;
        renderCustomTable(0, currentTableConfig);
        
        // Simpan ke SEMUA ID yang ada di hasil saat ini agar sinkron
        const idsToUpdate = rawApiResults.map(res => res.res_id || res.id).filter(id => id && id !== 0);

        if (idsToUpdate.length > 0) {
            const btn = document.querySelector('button[onclick="applyConfiguration()"]');
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...';
            btn.disabled = true;

            const updatePromises = idsToUpdate.map(idDatabase => {
                const formData = new FormData();
                formData.append('id', idDatabase);
                formData.append('config', JSON.stringify(currentTableConfig));
                
                const csrfInput = document.querySelector('input[name="<?= csrf_token() ?>"]');
                if (csrfInput) formData.append('<?= csrf_token() ?>', csrfInput.value);

                return fetch('<?= site_url('admin/simpan_config_tabel') ?>', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                }).then(response => response.json());
            });

            Promise.all(updatePromises)
            .then(results => {
                const allSuccess = results.every(r => r.status === 'success');
                if (allSuccess) {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('configModal'));
                    if(modal) modal.hide();
                } else {
                    const errors = results.filter(r => r.status !== 'success').map(r => r.message || 'Unknown error').join(', ');
                    alert("⚠️ Beberapa gagal disimpan: " + errors);
                }
                btn.innerHTML = originalHTML;
                btn.disabled = false;
            })
            .catch(err => {
                console.error(err);
                alert("❌ Terjadi kesalahan jaringan saat menyimpan konfigurasi.");
                btn.innerHTML = originalHTML;
                btn.disabled = false;
            });
        } else {
             const modal = bootstrap.Modal.getInstance(document.getElementById('configModal'));
             if(modal) modal.hide();
        }
    }

    function showPreview() {
        const config = getConfigFromModal();
        const area = document.getElementById('preview-area');
        const container = document.getElementById('preview-container');
        
        area.style.display = 'block';
        container.innerHTML = '<div class="text-center p-3 text-muted" style="font-size:11px;"><span class="spinner-border spinner-border-sm me-1"></span> Menyiapkan preview...</div>';
        
        setTimeout(() => {
            const tempDiv = document.createElement('div');
            renderCustomTable(0, config, tempDiv, 5); // Hanya 5 baris
            container.innerHTML = tempDiv.innerHTML;
            area.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 200);
    }
</script>
