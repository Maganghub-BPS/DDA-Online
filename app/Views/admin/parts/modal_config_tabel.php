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
    /* Config Modal Portal Styles (AKSARA Compact 640px) */
    #configModal .modal-dialog {
        max-width: 640px;
    }

    #configModal .modal-content {
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.16);
        overflow: hidden;
    }

    #configModal .modal-header {
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
        padding: 14px 20px;
    }

    #configModal .cfg-icon-box {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #eef4fb;
        border: 1px solid #c9dcf0;
        color: #154679;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        flex-shrink: 0;
    }

    #configModal .cfg-pill-btn {
        height: 26px;
        padding: 0 10px;
        border-radius: 999px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #475569;
        font-size: 0.72rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
    }

    #configModal .cfg-pill-btn:hover {
        background: #f1f5f9;
        color: #0f172a;
    }

    #configModal .cfg-pill-danger {
        background: #fef2f2;
        border-color: #fecaca;
        color: #b91c1c;
    }

    #configModal .cfg-pill-danger:hover {
        background: #fee2e2;
        color: #991b1b;
    }

    #configModal .modal-body {
        padding: 16px 20px;
    }

    #configModal .nav-pills {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4px;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 10px;
        margin-bottom: 12px;
        border: none;
    }

    #configModal .nav-link {
        border: none;
        border-radius: 7px;
        color: #64748b;
        font-size: 0.8125rem;
        font-weight: 600;
        padding: 7px 12px;
        background: transparent;
        width: 100%;
        transition: all 0.15s ease;
    }

    #configModal .nav-link.active {
        background: #ffffff !important;
        color: #154679 !important;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
    }

    #configModal .cfg-info-bar {
        background: #eef4fb;
        border: 1px solid #c9dcf0;
        color: #154679;
        border-radius: 8px;
        padding: 7px 11px;
        font-size: 0.75rem;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 7px;
    }

    #configModal .col-item {
        background: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 9px !important;
        padding: 7px 10px !important;
        margin-bottom: 7px !important;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    #configModal .col-item:hover {
        border-color: #cbd5e1 !important;
        background: #ffffff !important;
    }

    #configModal .col-fields-grid {
        display: grid;
        grid-template-columns: 1.15fr 1fr 125px;
        gap: 6px;
        align-items: center;
    }

    @media (max-width: 576px) {
        #configModal .col-fields-grid {
            grid-template-columns: 1fr;
        }
    }

    #configModal .col-key-tag {
        font-size: 0.68rem;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 2px;
        display: block;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    }

    #configModal .cfg-input,
    #configModal .cfg-select {
        height: 31px;
        font-size: 0.78rem;
        border: 1px solid #cbd5e1 !important;
        border-radius: 7px !important;
        color: #0f172a;
        background-color: #ffffff;
        padding: 3px 8px;
    }

    #configModal .cfg-input:focus,
    #configModal .cfg-select:focus {
        border-color: #154679 !important;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.1) !important;
    }

    #configModal .cfg-quick-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
    }

    @media (max-width: 576px) {
        #configModal .cfg-quick-grid {
            grid-template-columns: 1fr;
        }
    }

    #configModal .cfg-switch-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 8px 11px;
        display: flex;
        align-items: center;
        gap: 9px;
        cursor: pointer;
    }

    #configModal .cfg-switch-card:hover {
        border-color: #cbd5e1;
    }

    #configModal .form-check-input:checked {
        background-color: #154679;
        border-color: #154679;
    }

    #configModal .modal-footer {
        padding: 12px 20px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
    }

    #configModal .btn-cfg {
        height: 36px;
        padding: 0 14px;
        border-radius: 8px;
        font-size: 0.8125rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s ease;
    }

    #configModal .btn-cfg-close {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #475569;
        font-weight: 500;
    }

    #configModal .btn-cfg-close:hover {
        background: #f1f5f9;
        color: #0f172a;
    }

    #configModal .btn-cfg-preview {
        background: #eef4fb;
        border: 1px solid #c9dcf0;
        color: #154679;
    }

    #configModal .btn-cfg-preview:hover {
        background: #dce9f8;
    }

    #configModal .btn-cfg-save {
        background: #154679;
        border: 1px solid #154679;
        color: #ffffff;
    }

    #configModal .btn-cfg-save:hover {
        background: #0f355c;
        border-color: #0f355c;
    }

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
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="cfg-icon-box"><i class="bi bi-sliders"></i></span>
                    <h5 class="modal-title mb-0" style="font-size: 0.96rem; font-weight: 600; color: #0f172a;">Konfigurasi Tabel</h5>
                    <button type="button" class="cfg-pill-btn cfg-pill-danger ms-1" onclick="resetConfigToDefault()" title="Reset seluruh kolom dan pengaturan pivot kembali ke kolom asli API">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset API
                    </button>
                    <button type="button" class="cfg-pill-btn" onclick="toggleGuide()">
                        <i class="bi bi-question-circle"></i> Panduan
                    </button>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="font-size: 0.78rem;"></button>
            </div>
            
            <div class="modal-body">
                <ul class="nav nav-pills" id="configTabs">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#cols-pane">Kolom &amp; Label</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#pivot-pane">Pivot Mode</button>
                    </li>
                </ul>

                <div id="guide-section" class="mb-3 rounded-3" style="display:none; background: #f8fafc; border: 1px solid #e2e8f0; border-left: 3px solid #154679; padding: 10px 12px;">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <h6 class="mb-0 d-flex align-items-center" style="font-size: 0.8rem; font-weight: 600; color: #154679;">
                            <i class="bi bi-lightbulb me-2"></i>Panduan Singkat
                        </h6>
                        <button type="button" class="btn-close btn-close-sm" onclick="toggleGuide()" style="font-size:10px" aria-label="Tutup panduan"></button>
                    </div>
                    <ul class="mb-0 ps-3 d-flex flex-column gap-1" style="font-size: 0.76rem; color: #475569; line-height: 1.5;">
                        <li><span class="fw-semibold text-dark">Kolom &amp; Label:</span> Gunakan ikon <i class="bi bi-grip-vertical"></i> untuk mengubah urutan kolom, dan gunakan <code class="text-primary">||</code> untuk membuat grouping header otomatis.</li>
                        <li><span class="fw-semibold text-dark">Pivot Mode:</span> Aktifkan untuk memutar data dengan memilih <em>Baris Tetap</em> (misal: Wilayah) dan <em>Kategori Kolom</em> (misal: Tahun).</li>
                        <li><span class="fw-semibold text-dark">Mapping:</span> Tarik &amp; lepaskan (<em>drag-drop</em>) item di area <em>Sesuaikan Hasil Putar</em> untuk mengatur urutan baris/kolom secara manual.</li>
                        <li><span class="fw-semibold text-dark">Terapkan:</span> Klik tombol <span class="fw-semibold text-dark">Terapkan &amp; Simpan</span> untuk memperbarui tampilan tabel di halaman utama.</li>
                    </ul>
                </div>

                <div class="tab-content">
                    <!-- TAB 1: KOLOM & LABEL -->
                    <div class="tab-pane fade show active" id="cols-pane">
                        <div class="cfg-info-bar">
                            <i class="bi bi-info-circle"></i>
                            <span>Tarik ikon <i class="bi bi-grip-vertical"></i> untuk mengubah urutan. Gunakan <strong>||</strong> untuk header bertingkat.</span>
                        </div>
                        <div id="col-list-container">
                            <!-- Kolom di-inject JS -->
                        </div>
                        <div class="cfg-quick-grid">
                            <label class="cfg-switch-card mb-0" for="merge-datasets">
                                <input class="form-check-input m-0 flex-shrink-0" type="checkbox" id="merge-datasets" style="cursor: pointer;">
                                <span style="font-size: 0.78rem; font-weight: 600; color: #1e293b;">Gabungkan Dataset</span>
                            </label>
                            <label class="cfg-switch-card mb-0" for="group-by-region">
                                <input class="form-check-input m-0 flex-shrink-0" type="checkbox" id="group-by-region" style="cursor: pointer;">
                                <span style="font-size: 0.78rem; font-weight: 600; color: #1e293b;">Grup Wilayah (Kab/Kota)</span>
                            </label>
                            <label class="cfg-switch-card mb-0" for="config_show_group_total">
                                <input class="form-check-input m-0 flex-shrink-0" type="checkbox" id="config_show_group_total" style="cursor: pointer;">
                                <span style="font-size: 0.78rem; font-weight: 600; color: #1e293b;">Jumlah per Kelompok Kolom</span>
                            </label>
                            <label class="cfg-switch-card mb-0" for="config_show_total_col">
                                <input class="form-check-input m-0 flex-shrink-0" type="checkbox" id="config_show_total_col" style="cursor: pointer;">
                                <span style="font-size: 0.78rem; font-weight: 600; color: #1e293b;">Tampilkan Total (Baris JT)</span>
                            </label>
                        </div>
                    </div>

                    <!-- TAB 2: PIVOT MODE -->
                    <div class="tab-pane fade" id="pivot-pane">
                        <label class="cfg-switch-card mb-3 w-100" for="pivot-toggle">
                            <input class="form-check-input m-0 flex-shrink-0" type="checkbox" id="pivot-toggle">
                            <span style="font-size: 0.82rem; font-weight: 600; color: #0f172a;">Aktifkan Putar Data (Pivot Mode)</span>
                        </label>

                        <div id="pivot-settings" style="display:none">
                            <!-- 3 Hierarki Checklist Sejajar -->
                            <div class="row g-2 mb-3">
                                <div class="col-md-4">
                                    <label class="d-block mb-1" style="font-size: 0.72rem; font-weight: 600; color: #475569;">Baris Tetap (Hierarki)</label>
                                    <div id="pivot-row-container" class="rounded-3 p-2 overflow-auto" style="height: 112px; background: #f8fafc; border: 1px solid #e2e8f0;">
                                        <!-- Checkboxes -->
                                    </div>
                                    <div id="selected-pivot-row-order" class="mt-2 p-2 border rounded-3 bg-white" style="display:none">
                                        <small class="fw-semibold d-block mb-1" style="font-size: 0.68rem; color: #154679;">Urutan Baris (Tarik):</small>
                                        <div id="pivot-row-order-list" class="d-flex flex-wrap gap-1"></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="d-block mb-1" style="font-size: 0.72rem; font-weight: 600; color: #475569;">Kategori Kolom (Hierarki)</label>
                                    <div id="pivot-col-container" class="rounded-3 p-2 overflow-auto" style="height: 112px; background: #f8fafc; border: 1px solid #e2e8f0;">
                                        <!-- Checkboxes -->
                                    </div>
                                    <div id="selected-pivot-col-order" class="mt-2 p-2 border rounded-3 bg-white" style="display:none">
                                        <small class="fw-semibold d-block mb-1" style="font-size: 0.68rem; color: #154679;">Urutan Kolom (Tarik):</small>
                                        <div id="pivot-col-order-list" class="d-flex flex-wrap gap-1"></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="d-block mb-1" style="font-size: 0.72rem; font-weight: 600; color: #475569;">Kolom Nilai (Metrics)</label>
                                    <div id="pivot-val-container" class="rounded-3 p-2 overflow-auto" style="height: 112px; background: #f8fafc; border: 1px solid #e2e8f0;">
                                        <!-- Checkboxes -->
                                    </div>
                                    <div id="selected-pivot-val-order" class="mt-2 p-2 border rounded-3 bg-white" style="display:none">
                                        <small class="fw-semibold d-block mb-1" style="font-size: 0.68rem; color: #154679;">Urutan Nilai (Tarik):</small>
                                        <div id="pivot-val-order-list" class="d-flex flex-wrap gap-1"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Induk Header ID & EN -->
                            <div class="row g-2 pb-3 mb-2 border-bottom">
                                <div class="col-md-6">
                                    <label class="d-block mb-1" style="font-size: 0.72rem; font-weight: 600; color: #475569;">Induk Header (ID)</label>
                                    <input type="text" id="pivot-prefix" class="form-control cfg-input" placeholder="Contoh: Produksi || ">
                                </div>
                                <div class="col-md-6">
                                    <label class="d-block mb-1" style="font-size: 0.72rem; font-weight: 600; color: #475569;">Induk Header (EN)</label>
                                    <input type="text" id="pivot-prefix-en" class="form-control cfg-input" placeholder="Example: Production || ">
                                </div>
                            </div>

                            <!-- Kalkulasi & Orientasi -->
                            <div class="d-flex flex-column gap-2">
                                <div>
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input" type="checkbox" id="pivot-total-row" onchange="document.getElementById('pivot-only-total-wrapper').style.display = this.checked ? 'block' : 'none'" checked>
                                        <label class="form-check-label fw-semibold" style="font-size: 0.8rem; color: #0f172a;" for="pivot-total-row">Hitung Total Horizontal (Baris)</label>
                                    </div>
                                    <div class="form-check form-switch mt-1 ms-4" id="pivot-only-total-wrapper">
                                        <input class="form-check-input" type="checkbox" id="pivot-only-total">
                                        <label class="form-check-label text-muted" style="font-size: 0.76rem;" for="pivot-only-total">Sembunyikan Rincian (Hanya Tampilkan Total)</label>
                                    </div>
                                </div>

                                <div>
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input" type="checkbox" id="pivot-total-col" onchange="toggleTotalColWrapper()" checked>
                                        <label class="form-check-label fw-semibold" style="font-size: 0.8rem; color: #0f172a;" for="pivot-total-col">Hitung Total Vertikal (Baris Total Bawah)</label>
                                    </div>
                                    <div class="mt-2 ms-4" id="pivot-total-col-wrapper">
                                        <select class="form-select cfg-select mb-2" id="pivot-total-col-mode" onchange="onTotalColModeChange()" style="max-width: 260px;">
                                            <option value="jateng">Jawa Tengah</option>
                                            <option value="jumlah">Jumlah (Jumlah / Total)</option>
                                            <option value="runtun_waktu">Runtun Waktu (Multi-Tahun)</option>
                                            <option value="custom">Kustom (Isi Label Sendiri)</option>
                                        </select>
                                        <div class="mb-2 p-2 rounded-3" id="pivot-total-col-runtun" style="display:none; max-width: 420px; background: #f8fafc; border: 1px solid #e2e8f0;">
                                            <div class="mb-2">
                                                <label class="form-label text-muted mb-1" style="font-size: 0.72rem;">Label Baris Total Kiri:</label>
                                                <select class="form-select cfg-select" id="pivot-total-col-runtun-label" onchange="onTotalColModeChange()" style="max-width: 220px;">
                                                    <option value="jumlah">Jumlah / Total</option>
                                                    <option value="jateng">Jawa Tengah</option>
                                                    <option value="custom">Kustom...</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="form-label text-muted mb-1 d-block" style="font-size: 0.72rem;">Tahun Ditampilkan di Bawah:</label>
                                                <div class="d-flex flex-wrap gap-2" id="pivot-total-col-years-list"></div>
                                            </div>
                                        </div>
                                        <div class="row g-2" id="pivot-total-col-custom" style="display:none; max-width: 420px;">
                                            <div class="col-6">
                                                <input type="text" class="form-control cfg-input" id="pivot-total-col-id" placeholder="Label ID (mis: Jumlah)">
                                            </div>
                                            <div class="col-6">
                                                <input type="text" class="form-control cfg-input" id="pivot-total-col-en" placeholder="Label EN (mis: Total)">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" id="pivot-metric-first">
                                    <label class="form-check-label fw-semibold" style="font-size: 0.8rem; color: #0f172a;" for="pivot-metric-first">Prioritas Metrik (Metrik &raquo; Tahun)</label>
                                </div>
                                <div class="form-check form-switch mb-1">
                                    <input class="form-check-input" type="checkbox" id="pivot-metrics-as-row">
                                    <label class="form-check-label fw-semibold" style="font-size: 0.8rem; color: #0f172a;" for="pivot-metrics-as-row">Jadikan Metrik sebagai Baris (Portrait Mode)</label>
                                </div>
                            </div>
                            
                            <!-- Mapping Area -->
                            <div id="pivot-mapping-area" class="mt-3 pt-3 border-top" style="display:none">
                                <label class="fw-semibold d-block mb-2" style="font-size: 0.78rem; color: #154679;"><i class="bi bi-pencil-square me-1"></i> Sesuaikan Hasil Putar (Mapping)</label>
                                <div id="pivot-mapping-list" class="p-2 rounded-3" style="background: #f8fafc; border: 1px solid #e2e8f0;"></div>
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

            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn-cfg btn-cfg-close" data-bs-dismiss="modal">Tutup</button>
                <div class="d-flex gap-2">
                    <button type="button" onclick="showPreview()" class="btn-cfg btn-cfg-preview"><i class="bi bi-eye"></i> Preview</button>
                    <button type="button" onclick="applyConfiguration()" class="btn-cfg btn-cfg-save"><i class="bi bi-check2-circle"></i> Terapkan &amp; Simpan</button>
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

        // Render Kolom (1 baris ringkas AKSARA)
        currentTableConfig.columns.forEach(col => {
            const div = document.createElement('div');
            div.className = 'col-item';
            div.dataset.key = col.key;
            div.innerHTML = `
                <i class="bi bi-grip-vertical text-muted cursor-move" style="font-size: 0.95rem;"></i>
                <input class="form-check-input visibility-check m-0 flex-shrink-0" type="checkbox" ${col.visible ? 'checked' : ''}>
                <div class="flex-grow-1 min-w-0">
                    <span class="col-key-tag">${col.key}</span>
                    <div class="col-fields-grid">
                        <input type="text" class="form-control cfg-input label-id" value="${col.label_id}" placeholder="Label ID">
                        <input type="text" class="form-control cfg-input label-en" value="${col.label_en}" placeholder="Label EN">
                        <select class="form-select cfg-select col-format">
                            <option value="number" ${col.format === 'number' ? 'selected' : ''}>Angka</option>
                            <option value="decimal" ${col.format === 'decimal' ? 'selected' : ''}>Desimal (0,00)</option>
                            <option value="percent" ${col.format === 'percent' ? 'selected' : ''}>Persentase (%)</option>
                            <option value="currency" ${col.format === 'currency' ? 'selected' : ''}>Mata Uang (Rp)</option>
                            <option value="ribuan" ${col.format === 'ribuan' ? 'selected' : ''}>Ribuan (/1.000)</option>
                            <option value="jutaan" ${col.format === 'jutaan' ? 'selected' : ''}>Jutaan (/1 jt)</option>
                        </select>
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
