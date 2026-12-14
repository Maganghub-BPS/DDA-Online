<!-- ========================================================================= -->
<!-- MODAL: KONFIGURASI TAMPILAN TABEL DINAMIS (modal_config_dinamis.php)      -->
<!-- 100% Selaras dengan Pola & UX modal_config_tabel.php Milik Tabel API       -->
<!-- ========================================================================= -->
<style>
    /* Config Modal Dinamis Styles (AKSARA Compact 560px) */
    #configModalDinamis .modal-dialog {
        max-width: 560px;
    }

    #configModalDinamis .modal-content {
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.16);
        overflow: hidden;
    }

    #configModalDinamis .modal-header {
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
        padding: 16px 20px;
    }

    #configModalDinamis .cfg-icon-box {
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

    #configModalDinamis .cfg-guide-btn {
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

    #configModalDinamis .cfg-guide-btn:hover {
        background: #f1f5f9;
        color: #0f172a;
    }

    #configModalDinamis .modal-body {
        padding: 16px 20px;
    }

    #configModalDinamis .nav-pills {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4px;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 10px;
        margin-bottom: 14px;
        border: none;
    }

    #configModalDinamis .nav-link {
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

    #configModalDinamis .nav-link.active {
        background: #ffffff !important;
        color: #154679 !important;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
    }

    #configModalDinamis .cfg-quick-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        margin-bottom: 14px;
    }

    @media (max-width: 576px) {
        #configModalDinamis .cfg-quick-grid {
            grid-template-columns: 1fr;
        }
    }

    #configModalDinamis .cfg-switch-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 9px 12px;
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
    }

    #configModalDinamis .cfg-switch-card:hover {
        border-color: #cbd5e1;
    }

    #configModalDinamis .cfg-section-label {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        margin-bottom: 8px;
    }

    #configModalDinamis .cfg-row-block {
        padding: 8px 0;
        border-top: 1px solid #f1f5f9;
    }

    #configModalDinamis .cfg-sub-options {
        margin-top: 8px;
        margin-left: 10px;
        padding-left: 14px;
        border-left: 2px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    #configModalDinamis .cfg-input {
        height: 34px;
        font-size: 0.8rem;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        color: #0f172a;
        background-color: #ffffff;
    }

    #configModalDinamis .cfg-input:focus {
        border-color: #154679;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.1);
    }

    #configModalDinamis .cfg-dd-btn {
        height: 34px;
        padding: 0 10px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #0f172a;
        font-size: 0.8rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        cursor: pointer;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }

    #configModalDinamis .cfg-dd-btn:hover {
        border-color: #94a3b8;
        background: #f8fafc;
    }

    #configModalDinamis .cfg-dd-btn[aria-expanded="true"] {
        border-color: #154679;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.1);
    }

    #configModalDinamis .cfg-dd-chevron {
        font-size: 0.72rem;
        color: #94a3b8;
        transition: transform 0.18s ease, color 0.15s ease;
        flex-shrink: 0;
    }

    #configModalDinamis .cfg-dd-btn[aria-expanded="true"] .cfg-dd-chevron {
        transform: rotate(180deg);
        color: #154679;
    }

    #configModalDinamis .cfg-dd-menu {
        position: fixed;
        display: none;
        z-index: 1090;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.14);
        padding: 5px;
    }

    #configModalDinamis .cfg-dd-menu.is-open {
        display: block;
    }

    #configModalDinamis .cfg-dd-item {
        width: 100%;
        border: none;
        background: transparent;
        text-align: left;
        font-size: 0.8rem;
        font-weight: 500;
        color: #334155;
        border-radius: 7px;
        padding: 7px 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        cursor: pointer;
        transition: background-color 0.12s ease, color 0.12s ease;
    }

    #configModalDinamis .cfg-dd-item:hover:not(.active) {
        background: #f8fafc;
        color: #0f172a;
    }

    #configModalDinamis .cfg-dd-item.active {
        background: #eef4fb;
        color: #154679;
        font-weight: 600;
    }

    #configModalDinamis .cfg-dd-check {
        font-size: 0.85rem;
        color: #154679;
        opacity: 0;
        flex-shrink: 0;
    }

    #configModalDinamis .cfg-dd-item.active .cfg-dd-check {
        opacity: 1;
    }

    #configModalDinamis .modal-footer {
        padding: 12px 20px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
    }

    #configModalDinamis .btn-cfg {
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

    #configModalDinamis .btn-cfg-close {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #475569;
        font-weight: 500;
    }

    #configModalDinamis .btn-cfg-close:hover {
        background: #f1f5f9;
        color: #0f172a;
    }

    #configModalDinamis .btn-cfg-preview {
        background: #eef4fb;
        border: 1px solid #c9dcf0;
        color: #154679;
    }

    #configModalDinamis .btn-cfg-preview:hover {
        background: #dce9f8;
    }

    #configModalDinamis .btn-cfg-save {
        background: #154679;
        border: 1px solid #154679;
        color: #ffffff;
    }

    #configModalDinamis .btn-cfg-save:hover {
        background: #0f355c;
        border-color: #0f355c;
    }

    #configModalDinamis .form-check-input:checked {
        background-color: #154679;
        border-color: #154679;
    }

    /* Preview Cepat Tabel Dinamis - 100% Identik dengan Preview Tabel API */
    #preview-container-dinamis {
        background: #ffffff !important;
    }

    #preview-container-dinamis table,
    #preview-container-dinamis .main-table,
    #preview-container-dinamis .table {
        font-size: 10px !important;
        width: 100% !important;
        border-collapse: collapse !important;
        background: #ffffff !important;
        margin-bottom: 0 !important;
        border: 1px solid #dee2e6 !important;
    }

    #preview-container-dinamis th,
    #preview-container-dinamis td {
        padding: 4px 8px !important;
        font-size: 10px !important;
        border: 1px solid #dee2e6 !important;
        vertical-align: middle !important;
    }

    #preview-container-dinamis thead {
        background: #ffffff !important;
    }

    #preview-container-dinamis thead th {
        background: #ffffff !important;
        color: #212529 !important;
        font-weight: 700 !important;
        text-align: center !important;
        border: 1px solid #dee2e6 !important;
        box-shadow: none !important;
    }

    #preview-container-dinamis thead th div {
        color: #212529 !important;
        font-weight: 700 !important;
    }

    #preview-container-dinamis thead th i,
    #preview-container-dinamis thead th small {
        color: #6c757d !important;
        font-size: 9px !important;
        font-weight: normal !important;
        font-style: italic !important;
    }

    #preview-container-dinamis thead tr.num-row th {
        background: #ffffff !important;
        color: #6c757d !important;
        font-weight: normal !important;
        border: 1px solid #dee2e6 !important;
        font-size: 9px !important;
    }

    #preview-container-dinamis tbody tr {
        background: #ffffff !important;
    }

    #preview-container-dinamis tbody td {
        background: #ffffff !important;
        color: #212529 !important;
        border: 1px solid #dee2e6 !important;
    }

    #preview-container-dinamis .category-row td {
        background: #f8fafc !important;
        color: #334155 !important;
        font-weight: bold !important;
        border: 1px solid #dee2e6 !important;
        padding: 6px 10px !important;
    }

    #preview-container-dinamis .grand-total-row td,
    #preview-container-dinamis tr.total-row td {
        background: #f8fafc !important;
        color: #212529 !important;
        font-weight: bold !important;
        border: 1px solid #dee2e6 !important;
    }

    #preview-container-dinamis .table-responsive-dda {
        border: none !important;
        border-radius: 0 !important;
        margin-bottom: 0 !important;
        background: #ffffff !important;
    }
</style>

<div class="modal fade" id="configModalDinamis" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <span class="cfg-icon-box"><i class="bi bi-sliders"></i></span>
                    <h5 class="modal-title mb-0" style="font-size: 0.96rem; font-weight: 600; color: #0f172a;">
                        Konfigurasi Tabel
                    </h5>
                    <button type="button" class="cfg-guide-btn ms-1" onclick="toggleGuideDinamis()">
                        <i class="bi bi-question-circle"></i> Panduan
                    </button>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.78rem;"></button>
            </div>
            
            <div class="modal-body">
                <ul class="nav nav-pills" id="configTabsDinamis">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-format-dinamis">
                            Kolom &amp; Format
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-pivot-dinamis">
                            Pivot Mode
                        </button>
                    </li>
                </ul>

                <div id="guide-section-dinamis" class="mb-3 rounded-3" style="display:none; background: #f8fafc; border: 1px solid #e2e8f0; border-left: 3px solid #154679; padding: 10px 12px;">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <h6 class="mb-0 d-flex align-items-center" style="font-size: 0.8rem; font-weight: 600; color: #154679;">
                            <i class="bi bi-lightbulb me-2"></i>Panduan Singkat
                        </h6>
                        <button type="button" class="btn-close btn-close-sm" onclick="toggleGuideDinamis()" style="font-size:10px" aria-label="Tutup panduan"></button>
                    </div>
                    <ul class="mb-0 ps-3 d-flex flex-column gap-1" style="font-size: 0.76rem; color: #475569; line-height: 1.5;">
                        <li><span class="fw-semibold text-dark">Grup Wilayah:</span> Mengelompokkan dan memberi sekat pembatas kategori antara Kabupaten dan Kota.</li>
                        <li><span class="fw-semibold text-dark">Total Horizontal:</span> Menambahkan kolom kalkulasi (Jumlah / Rata-rata) di sisi kanan tabel.</li>
                        <li><span class="fw-semibold text-dark">Total Vertikal:</span> Menampilkan baris total di baris terbawah (Jawa Tengah, Total Jumlah, atau runtun waktu).</li>
                        <li><span class="fw-semibold text-dark">Pivot Mode:</span> Memutar orientasi Tahun menjadi baris vertikal (<em>Portrait Mode</em>) atau mengatur prioritas karakteristik.</li>
                        <li><span class="fw-semibold text-dark">Terapkan:</span> Klik tombol <span class="fw-semibold text-dark">Terapkan &amp; Simpan</span> untuk memperbarui tampilan tabel secara langsung.</li>
                    </ul>
                </div>

                <form id="formConfigDinamis">
                    <?= csrf_field(); ?>
                    <input type="hidden" name="id_indikator" value="<?= (int)($indikator->id ?? 0); ?>">
                    <input type="hidden" name="id_tabel" value="<?= (int)($tabel->id_master_tabel ?? ($tabel->id ?? 0)); ?>">

                    <?php
                    $curJenisH = $config_tampilan['jenis_total_horizontal'] ?? 'sum';
                    $curJenisV = $config_tampilan['jenis_total_vertikal'] ?? 'default';
                    $curKolomNomor = $indikator->kolom_nomor ?? 'sembunyikan';
                    $labelMapH = ['sum' => 'Jumlah / SUM', 'avg' => 'Rata-rata / AVERAGE'];
                    $labelMapV = [
                        'default'      => 'Sesuai Master Baris / Otomatis',
                        'jawa_tengah'  => 'Jawa Tengah',
                        'jumlah'       => 'Jumlah',
                        'runtun_waktu' => 'Runtun Waktu Multi-Tahun',
                        'kustom'       => 'Kustom...',
                    ];
                    $labelMapNo = [
                        'sembunyikan' => 'Sembunyikan Nomor',
                        'tampilkan'   => 'Tampilkan Nomor Urut (1, 2, 3..)',
                    ];
                    ?>
                    <input type="hidden" name="jenis_total_horizontal" id="cfg_jenis_total_horizontal" value="<?= esc($curJenisH, 'attr'); ?>">
                    <input type="hidden" name="jenis_total_vertikal" id="cfg_jenis_total_vertikal" value="<?= esc($curJenisV, 'attr'); ?>">
                    <input type="hidden" name="kolom_nomor" id="cfg_kolom_nomor" value="<?= esc($curKolomNomor, 'attr'); ?>">

                    <div class="tab-content">
                        <!-- TAB 1: KOLOM & FORMAT -->
                        <div class="tab-pane fade show active" id="tab-format-dinamis">
                            <div class="cfg-quick-grid">
                                <label class="cfg-switch-card mb-0" for="cfg_group_by_region">
                                    <input class="form-check-input m-0 flex-shrink-0" type="checkbox" id="cfg_group_by_region" name="group_by_region" value="1" <?= (!empty($config_tampilan['group_by_region']) ? 'checked' : ''); ?> style="cursor: pointer;">
                                    <span style="font-size: 0.8rem; font-weight: 600; color: #1e293b; line-height: 1.25;">Grup Wilayah (Kab/Kota)</span>
                                </label>

                                <label class="cfg-switch-card mb-0" for="cfg_group_total_horizontal">
                                    <input class="form-check-input m-0 flex-shrink-0" type="checkbox" id="cfg_group_total_horizontal" name="group_total_horizontal" value="1" <?= (!empty($config_tampilan['group_total_horizontal']) ? 'checked' : ''); ?> style="cursor: pointer;">
                                    <span style="font-size: 0.8rem; font-weight: 600; color: #1e293b; line-height: 1.25;">Jumlah per Kelompok Kolom</span>
                                </label>
                            </div>

                            <div class="cfg-section-label">Kalkulasi Total &amp; Penomoran</div>

                            <!-- OPSI TOTAL HORIZONTAL (BARIS) -->
                            <div class="cfg-row-block">
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" id="cfg_total_horizontal" name="total_horizontal" value="1" <?= (!empty($config_tampilan['total_horizontal']) ? 'checked' : ''); ?> onchange="document.getElementById('sub_total_horizontal_options').style.display = this.checked ? 'flex' : 'none'">
                                    <label class="form-check-label fw-semibold" style="font-size: 0.8125rem; color: #0f172a;" for="cfg_total_horizontal">Hitung Total Horizontal (Baris)</label>
                                </div>

                                <div id="sub_total_horizontal_options" class="cfg-sub-options" style="<?= (!empty($config_tampilan['total_horizontal']) ? 'display:flex;' : 'display:none;'); ?>">
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input" type="checkbox" id="cfg_only_total_horizontal" name="only_total_horizontal" value="1" <?= (!empty($config_tampilan['only_total_horizontal']) ? 'checked' : ''); ?>>
                                        <label class="form-check-label text-muted" style="font-size: 0.78rem;" for="cfg_only_total_horizontal">Sembunyikan Rincian (Hanya Tampilkan Total)</label>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between gap-2">
                                        <span style="font-size: 0.78rem; color: #475569;">Metode Perhitungan</span>
                                        <div style="width: 215px;">
                                            <button type="button" class="cfg-dd-btn w-100" data-cfg-dd="ddMetodeDinamis" aria-expanded="false">
                                                <span class="text-truncate cfg-dd-label"><?= esc($labelMapH[$curJenisH] ?? 'Jumlah / SUM'); ?></span>
                                                <i class="bi bi-chevron-down cfg-dd-chevron"></i>
                                            </button>
                                            <div class="cfg-dd-menu" id="ddMetodeDinamis" data-target-input="cfg_jenis_total_horizontal">
                                                <button type="button" class="cfg-dd-item <?= $curJenisH === 'sum' ? 'active' : ''; ?>" data-val="sum"><span>Jumlah / SUM</span><i class="bi bi-check2 cfg-dd-check"></i></button>
                                                <button type="button" class="cfg-dd-item <?= $curJenisH === 'avg' ? 'active' : ''; ?>" data-val="avg"><span>Rata-rata / AVERAGE</span><i class="bi bi-check2 cfg-dd-check"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- OPSI TOTAL VERTIKAL (KOLOM / JAWA TENGAH) -->
                            <div class="cfg-row-block">
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" id="cfg_total_vertikal" name="total_vertikal" value="1" <?= (!empty($config_tampilan['total_vertikal']) ? 'checked' : ''); ?> onchange="document.getElementById('sub_total_vertikal_options').style.display = this.checked ? 'flex' : 'none'">
                                    <label class="form-check-label fw-semibold" style="font-size: 0.8125rem; color: #0f172a;" for="cfg_total_vertikal">Hitung Total Vertikal (Grand Total)</label>
                                </div>

                                <div id="sub_total_vertikal_options" class="cfg-sub-options" style="<?= (!empty($config_tampilan['total_vertikal']) ? 'display:flex;' : 'display:none;'); ?>">
                                    <div class="d-flex align-items-center justify-content-between gap-2">
                                        <span style="font-size: 0.78rem; color: #475569;">Label Baris Total</span>
                                        <div style="width: 235px;">
                                            <button type="button" class="cfg-dd-btn w-100" data-cfg-dd="ddLabelTotalDinamis" aria-expanded="false">
                                                <span class="text-truncate cfg-dd-label"><?= esc($labelMapV[$curJenisV] ?? 'Sesuai Master Baris / Otomatis'); ?></span>
                                                <i class="bi bi-chevron-down cfg-dd-chevron"></i>
                                            </button>
                                            <div class="cfg-dd-menu" id="ddLabelTotalDinamis" data-target-input="cfg_jenis_total_vertikal">
                                                <?php foreach ($labelMapV as $valKey => $valLbl): ?>
                                                    <button type="button" class="cfg-dd-item <?= $curJenisV === $valKey ? 'active' : ''; ?>" data-val="<?= esc($valKey, 'attr'); ?>">
                                                        <span><?= esc($valLbl); ?></span>
                                                        <i class="bi bi-check2 cfg-dd-check"></i>
                                                    </button>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="wrapper_label_kustom" style="<?= ($curJenisV === 'kustom' ? 'display:block;' : 'display:none;'); ?>">
                                        <input type="text" name="label_total_kustom" id="cfg_label_total_kustom" class="form-control cfg-input" value="<?= esc($config_tampilan['label_total_kustom'] ?? ''); ?>" placeholder="Tulis label baris total...">
                                    </div>

                                    <!-- OPSI KHUSUS RUNTUN WAKTU -->
                                    <div class="pt-2 border-top" id="wrapper_runtun_waktu_tahun" style="<?= ($curJenisV === 'runtun_waktu' ? 'display:block;' : 'display:none;'); ?>">
                                        <label class="form-label fw-semibold text-dark mb-1" style="font-size: 0.75rem;">
                                            <i class="bi bi-clock-history me-1" style="color: #b45309;"></i> Pilih Tahun Total di Bawah:
                                        </label>
                                        <?php 
                                            $curYearVal = (int)($tabel->tahun ?? date('Y'));
                                            $defaultRuntunYears = [
                                                $curYearVal - 1,
                                                $curYearVal - 2,
                                                $curYearVal - 3,
                                                $curYearVal - 4,
                                                $curYearVal - 5,
                                            ];
                                            $savedRuntunYears = !empty($config_tampilan['tahun_runtun_waktu']) ? (array)$config_tampilan['tahun_runtun_waktu'] : $defaultRuntunYears;
                                            $savedRuntunYears = array_values(array_unique(array_filter(array_map('intval', $savedRuntunYears))));
                                            rsort($savedRuntunYears);

                                            $availableChoiceYears = [];
                                            for ($y = $curYearVal; $y >= $curYearVal - 7; $y--) {
                                                $availableChoiceYears[] = $y;
                                            }
                                        ?>
                                        <div class="d-flex flex-wrap gap-1 align-items-center mb-2">
                                            <?php foreach ($availableChoiceYears as $yrOpt): 
                                                $isChk = in_array($yrOpt, $savedRuntunYears, true);
                                            ?>
                                                <label class="btn btn-outline-secondary btn-sm py-0 px-2 rounded-pill d-inline-flex align-items-center gap-1 shadow-none" style="font-size: 11px; cursor: pointer;">
                                                    <input type="checkbox" class="chk-runtun-tahun form-check-input mt-0" value="<?= $yrOpt; ?>" <?= $isChk ? 'checked' : ''; ?> onchange="syncRuntunYearsInput()">
                                                    <span><?= $yrOpt; ?></span>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="text-muted" style="font-size: 11px;">Urutan tahun:</span>
                                            <input type="text" id="cfg_tahun_runtun_waktu_custom" class="form-control cfg-input" style="max-width: 240px; height: 30px; font-size: 0.75rem;" value="<?= implode(',', $savedRuntunYears); ?>" placeholder="2025,2024,2023">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="cfg-row-block d-flex align-items-center justify-content-between gap-2">
                                <label class="mb-0" style="font-size: 0.8125rem; font-weight: 600; color: #1e293b;">Kolom Nomor Urut</label>
                                <div style="width: 235px;">
                                    <button type="button" class="cfg-dd-btn w-100" data-cfg-dd="ddKolomNomorDinamis" aria-expanded="false">
                                        <span class="text-truncate cfg-dd-label"><?= esc($labelMapNo[$curKolomNomor] ?? 'Sembunyikan Nomor'); ?></span>
                                        <i class="bi bi-chevron-down cfg-dd-chevron"></i>
                                    </button>
                                    <div class="cfg-dd-menu" id="ddKolomNomorDinamis" data-target-input="cfg_kolom_nomor">
                                        <?php foreach ($labelMapNo as $noKey => $noLbl): ?>
                                            <button type="button" class="cfg-dd-item <?= $curKolomNomor === $noKey ? 'active' : ''; ?>" data-val="<?= esc($noKey, 'attr'); ?>">
                                                <span><?= esc($noLbl); ?></span>
                                                <i class="bi bi-check2 cfg-dd-check"></i>
                                            </button>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TAB 2: PIVOT MODE -->
                        <div class="tab-pane fade" id="tab-pivot-dinamis">
                            <div class="cfg-row-block pt-0 border-0">
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" id="cfg_prioritas_karakteristik" name="prioritas_karakteristik" value="1" <?= (!empty($config_tampilan['prioritas_karakteristik']) ? 'checked' : ''); ?>>
                                    <label class="form-check-label fw-semibold" style="font-size: 0.8125rem; color: #0f172a;" for="cfg_prioritas_karakteristik">
                                        Prioritas Karakteristik (Karakteristik &raquo; Tahun)
                                    </label>
                                </div>
                                <small class="text-muted d-block ps-4 ms-2 mt-1" style="font-size: 0.75rem;">Default OFF: Tahun di atas Karakteristik. Jika ON: Karakteristik di atas Tahun.</small>
                            </div>

                            <div class="cfg-row-block">
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" id="cfg_portrait_mode" name="portrait_mode" value="1" <?= (!empty($config_tampilan['portrait_mode']) ? 'checked' : ''); ?> onchange="document.getElementById('portrait_options').style.display = this.checked ? 'flex' : 'none'">
                                    <label class="form-check-label fw-semibold" style="font-size: 0.8125rem; color: #0f172a;" for="cfg_portrait_mode">
                                        Jadikan Periode sebagai Baris (Portrait Mode)
                                    </label>
                                </div>
                                <small class="text-muted d-block ps-4 ms-2 mt-1" style="font-size: 0.75rem;">Memutar Tahun/Periode menjadi sub-baris vertikal di sebelah kiri.</small>

                                <div id="portrait_options" class="cfg-sub-options" style="<?= (!empty($config_tampilan['portrait_mode']) ? 'display:flex;' : 'display:none;'); ?>">
                                    <div class="d-flex flex-wrap align-items-center gap-3">
                                        <div class="form-check mb-0">
                                            <input class="form-check-input" type="radio" name="portrait_split_col" id="cfg_split_false" value="0" <?= (empty($config_tampilan['portrait_split_col']) ? 'checked' : ''); ?>>
                                            <label class="form-check-label" for="cfg_split_false" style="font-size: 0.78rem;">Gabung 1 Kolom</label>
                                        </div>
                                        <div class="form-check mb-0">
                                            <input class="form-check-input" type="radio" name="portrait_split_col" id="cfg_split_true" value="1" <?= (!empty($config_tampilan['portrait_split_col']) ? 'checked' : ''); ?>>
                                            <label class="form-check-label" for="cfg_split_true" style="font-size: 0.78rem;">Pisah 2 Kolom (Wilayah | Tahun)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- PREVIEW AREA (Outside Tabs for visibility) -->
                <div id="preview-area-dinamis" class="mt-3 border-top pt-3" style="display:none">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span style="font-size: 0.75rem; font-weight: 600; color: #64748b;">
                            <i class="bi bi-eye me-1"></i> Preview Cepat (5 Baris)
                        </span>
                        <button type="button" onclick="document.getElementById('preview-area-dinamis').style.display='none'" class="btn btn-sm btn-link text-muted text-decoration-none p-0" style="font-size: 0.73rem;">
                            Sembunyikan Preview
                        </button>
                    </div>
                    <div id="preview-container-dinamis" class="bg-white border rounded-3 overflow-auto" style="max-height: 210px; font-size: 10px;"></div>
                </div>
            </div>

            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn-cfg btn-cfg-close" data-bs-dismiss="modal">Tutup</button>
                <div class="d-flex gap-2">
                    <button type="button" onclick="previewConfigDinamis()" class="btn-cfg btn-cfg-preview">
                        <i class="bi bi-eye"></i> Preview
                    </button>
                    <button type="button" onclick="submitConfigDinamis(this)" class="btn-cfg btn-cfg-save">
                        <i class="bi bi-check2-circle"></i> Terapkan &amp; Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleGuideDinamis() {
    var g = document.getElementById('guide-section-dinamis');
    if (g) {
        g.style.display = (g.style.display === 'none' || g.style.display === '') ? 'block' : 'none';
    }
}

function syncRuntunYearsInput() {
    var yrs = [];
    document.querySelectorAll('.chk-runtun-tahun:checked').forEach(function(el) {
        var v = parseInt(el.value, 10);
        if (!isNaN(v) && v > 0) yrs.push(v);
    });
    yrs.sort(function(a, b) { return b - a; });
    var customInp = document.getElementById('cfg_tahun_runtun_waktu_custom');
    if (customInp) customInp.value = yrs.join(',');
}

function buildConfigDinamisPayload() {
    var form = document.getElementById('formConfigDinamis');
    var splitRadio = form.querySelector('input[name="portrait_split_col"]:checked');

    var runtunYears = [];
    var customInp = document.getElementById('cfg_tahun_runtun_waktu_custom');
    if (customInp && customInp.value.trim() !== '') {
        runtunYears = customInp.value.split(',').map(function(y) {
            return parseInt(y.trim(), 10);
        }).filter(function(y) {
            return !isNaN(y) && y > 0;
        });
    }
    if (runtunYears.length === 0) {
        document.querySelectorAll('.chk-runtun-tahun:checked').forEach(function(el) {
            var v = parseInt(el.value, 10);
            if (!isNaN(v) && v > 0) runtunYears.push(v);
        });
    }
    runtunYears = Array.from(new Set(runtunYears));
    runtunYears.sort(function(a, b) { return b - a; });

    return {
        total_horizontal: document.getElementById('cfg_total_horizontal').checked,
        jenis_total_horizontal: document.getElementById('cfg_jenis_total_horizontal').value || 'sum',
        only_total_horizontal: document.getElementById('cfg_only_total_horizontal').checked,
        group_total_horizontal: document.getElementById('cfg_group_total_horizontal').checked,
        total_vertikal: document.getElementById('cfg_total_vertikal').checked,
        jenis_total_vertikal: document.getElementById('cfg_jenis_total_vertikal').value || 'default',
        label_total_kustom: document.getElementById('cfg_label_total_kustom').value || '',
        tahun_runtun_waktu: runtunYears,
        group_by_region: document.getElementById('cfg_group_by_region').checked,
        prioritas_karakteristik: document.getElementById('cfg_prioritas_karakteristik').checked,
        portrait_mode: document.getElementById('cfg_portrait_mode').checked,
        portrait_split_col: splitRadio ? (splitRadio.value === '1') : false,

        kolom_nomor: (document.getElementById('cfg_kolom_nomor') ? document.getElementById('cfg_kolom_nomor').value : 'sembunyikan')
    };
}

(function initConfigDinamisDropdowns() {
    var modalEl = document.getElementById('configModalDinamis');
    if (!modalEl) return;

    function closeAllCfgDds() {
        modalEl.querySelectorAll('.cfg-dd-menu').forEach(function (m) { m.classList.remove('is-open'); });
        modalEl.querySelectorAll('[data-cfg-dd]').forEach(function (b) { b.setAttribute('aria-expanded', 'false'); });
    }

    modalEl.querySelectorAll('[data-cfg-dd]').forEach(function (btn) {
        var menu = document.getElementById(btn.getAttribute('data-cfg-dd'));
        if (!menu) return;

        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            var willOpen = !menu.classList.contains('is-open');
            closeAllCfgDds();
            if (willOpen) {
                var rect = btn.getBoundingClientRect();
                menu.style.width = rect.width + 'px';
                menu.style.top = (rect.bottom + 5) + 'px';
                menu.style.left = rect.left + 'px';
                menu.classList.add('is-open');
                btn.setAttribute('aria-expanded', 'true');
            }
        });

        menu.addEventListener('click', function (e) {
            e.stopPropagation();
            var item = e.target.closest('.cfg-dd-item');
            if (!item) return;
            var val = item.getAttribute('data-val') || '';
            menu.querySelectorAll('.cfg-dd-item').forEach(function (i) { i.classList.remove('active'); });
            item.classList.add('active');
            var lblSpan = btn.querySelector('.cfg-dd-label');
            var itemSpan = item.querySelector('span');
            if (lblSpan && itemSpan) lblSpan.textContent = itemSpan.textContent;

            var targetId = menu.getAttribute('data-target-input');
            var targetInput = targetId ? document.getElementById(targetId) : null;
            if (targetInput) targetInput.value = val;

            if (targetId === 'cfg_jenis_total_vertikal') {
                var wrapKustom = document.getElementById('wrapper_label_kustom');
                var wrapRuntun = document.getElementById('wrapper_runtun_waktu_tahun');
                if (wrapKustom) wrapKustom.style.display = (val === 'kustom') ? 'block' : 'none';
                if (wrapRuntun) wrapRuntun.style.display = (val === 'runtun_waktu') ? 'block' : 'none';
            }
            closeAllCfgDds();
        });
    });

    document.addEventListener('click', closeAllCfgDds);
    var bodyEl = modalEl.querySelector('.modal-body');
    if (bodyEl) bodyEl.addEventListener('scroll', closeAllCfgDds);
    modalEl.addEventListener('hidden.bs.modal', closeAllCfgDds);
})();

function previewConfigDinamis() {
    var form = document.getElementById('formConfigDinamis');
    var formData = new FormData(form);
    var payload = buildConfigDinamisPayload();
    formData.set('config_json', JSON.stringify(payload));

    // Sertakan pilihan tahun aktif jika ada di URL
    var currentUrl = new URL(window.location.href);
    var urlYears = currentUrl.searchParams.get('tahun') || currentUrl.searchParams.get('years');
    if (urlYears) {
        formData.set('tahun', urlYears);
    }

    var area = document.getElementById('preview-area-dinamis');
    var container = document.getElementById('preview-container-dinamis');
    if (!area || !container) return;

    area.style.display = 'block';
    container.innerHTML = '<div class="text-center p-4 text-muted small"><div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div> Menyiapkan preview...</div>';

    // Smooth scroll ke area preview di dalam modal
    setTimeout(function() {
        area.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }, 100);

    fetch('<?= base_url("admin/ajax_preview_matrix_dinamis"); ?>', {
        method: 'POST',
        body: formData
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        if (data.status === 'success' && data.html) {
            container.innerHTML = data.html;
        } else {
            container.innerHTML = '<div class="alert alert-warning m-2 p-2 small"><i class="bi bi-exclamation-triangle me-1"></i> Gagal memuat preview: ' + (data.message || 'Respons tidak valid') + '</div>';
        }
    })
    .catch(function(err) {
        container.innerHTML = '<div class="alert alert-danger m-2 p-2 small"><i class="bi bi-x-circle me-1"></i> Terjadi kesalahan koneksi server: ' + err + '</div>';
    });
}

function submitConfigDinamis(btn) {
    var form = document.getElementById('formConfigDinamis');
    var formData = new FormData(form);
    var payload = buildConfigDinamisPayload();
    formData.set('config_json', JSON.stringify(payload));

    if (btn) btn.disabled = true;

    fetch('<?= base_url("admin/ajax_save_konfigurasi_tampilan_dinamis"); ?>', {
        method: 'POST',
        body: formData
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        if (data.status === 'success') {
            var url = new URL(window.location.href);
            url.searchParams.delete('preview_config');
            window.location.href = url.toString();
        } else {
            alert('Gagal menyimpan konfigurasi: ' + (data.message || 'Terjadi kesalahan'));
            if (btn) btn.disabled = false;
        }
    })
    .catch(function(err) {
        alert('Terjadi kesalahan koneksi server: ' + err);
        if (btn) btn.disabled = false;
    });
}
</script>
