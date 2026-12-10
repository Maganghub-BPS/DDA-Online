<?php
$ta = (int) ($ta ?? date('Y'));
$scope_role = $scope_role ?? 'walidata';
$template_doc = $template_doc ?? null;
$monitoring_opd = $monitoring_opd ?? [];
$total_opd_scope = (int) ($total_opd_scope ?? 0);
$total_sudah_unggah = (int) ($total_sudah_unggah ?? 0);
$surat_saya = $surat_saya ?? null;
$filled_tables = $filled_tables ?? [];
$filled_count = (int) ($filled_count ?? count($filled_tables));
$nama_opd_saya = (string) ($nama_opd_saya ?? '');

$progressPct = ($total_opd_scope > 0) ? round(($total_sudah_unggah / $total_opd_scope) * 100, 1) : 0;

$formatBytes = static function (int $bytes): string {
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    }
    if ($bytes >= 1024) {
        return number_format($bytes / 1024, 1) . ' KB';
    }
    return $bytes . ' B';
};

$renderStatusFilterDropdown = static function (): string {
    $opts = [
        'all'      => 'Semua',
        'uploaded' => 'Sudah Unggah',
        'pending'  => 'Belum Unggah',
    ];
    ob_start();
    ?>
    <input type="hidden" id="filterStatusSuratOpd" value="all">
    <div class="dropdown">
        <button class="btn btn-sm btn-white border bg-white fw-semibold d-inline-flex align-items-center justify-content-between gap-2 mb-0 shadow-xs dropdown-toggle"
                type="button"
                id="btnFilterStatusSuratOpd"
                data-bs-toggle="dropdown"
                aria-expanded="false"
                style="height: 34px; min-width: 132px; border-radius: 8px; font-size: var(--fs-xs, 0.8125rem); border-color: #cbd5e1 !important; color: #334155 !important;">
            <span id="labelFilterStatusSuratOpd">Semua</span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end p-2 border shadow-lg" style="border-radius: 0.85rem; border-color: #e2e8f0 !important; min-width: 175px;">
            <?php foreach ($opts as $val => $label): ?>
                <?php $isFirst = ($val === 'all'); ?>
                <li>
                    <button type="button"
                            class="dropdown-item d-flex align-items-center justify-content-between rounded-2 py-2 px-2 ds-status-opt"
                            data-value="<?= esc($val, 'attr') ?>"
                            data-label="<?= esc($label, 'attr') ?>"
                            style="font-size: var(--fs-xs, 0.8125rem); <?= $isFirst ? 'background-color: #eef4fb; color: #154679; font-weight: 700;' : 'color: #334155; font-weight: 600;' ?>">
                        <span><?= esc($label) ?></span>
                        <i class="bi bi-check-lg ds-status-check <?= $isFirst ? '' : 'd-none' ?>" style="color: #154679;"></i>
                    </button>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php
    return (string) ob_get_clean();
};
?>

<style>
.ds-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
}
.ds-card-top {
    padding: 16px 20px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}
.ds-card-body {
    padding: 20px;
}
.ds-nav-pills {
    display: inline-flex;
    background: #f1f5f9;
    padding: 4px;
    border-radius: 10px;
    gap: 4px;
}
.ds-nav-pills button {
    border: 0;
    background: transparent;
    color: #64748b;
    font-size: var(--fs-xs, 0.8125rem);
    font-weight: 600;
    padding: 6px 14px;
    border-radius: 8px;
    transition: all 0.15s ease;
}
.ds-nav-pills button.active {
    background: #ffffff;
    color: #154679;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
}
.ds-tab-count {
    font-size: var(--fs-2xs, 0.72rem);
    font-weight: 700;
    padding: 1px 7px;
    border-radius: 999px;
    background: #e2e8f0;
    color: #334155;
    margin-left: 4px;
}
.ds-nav-pills button.active .ds-tab-count {
    background: #e0edff;
    color: #154679;
}
.ds-btn-navy {
    background-color: #154679;
    border: 0;
    color: #ffffff;
    font-weight: 600;
    font-size: var(--fs-xs, 0.8125rem);
    border-radius: 9px;
    padding: 8px 15px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
}
.ds-btn-navy:hover {
    background-color: #103760;
    color: #ffffff;
}
.ds-btn-ghost {
    border: 1px solid #e2e8f0;
    background: #ffffff;
    color: #334155;
    font-size: var(--fs-xs, 0.8rem);
    font-weight: 600;
    border-radius: 8px;
    padding: 6px 11px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    text-decoration: none;
}
.ds-btn-ghost:hover {
    background: #f8fafc;
    color: #154679;
    border-color: #cbd5e1;
}
.ds-select {
    border: 1px solid #e2e8f0;
    border-radius: 9px;
    font-size: var(--fs-xs, 0.8125rem);
    font-weight: 500;
    color: #334155;
    padding: 6px 2.1rem 6px 12px;
    background-color: #ffffff;
    width: auto !important;
    flex: 0 0 auto;
}
.ds-select:focus {
    border-color: #154679;
    box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.08);
}
.ds-search-box {
    position: relative;
    width: 220px;
    flex: 0 0 auto;
}
.ds-search-box i {
    position: absolute;
    left: 11px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 0.82rem;
    pointer-events: none;
}
.ds-search-box input {
    width: 100%;
    border: 1px solid #e2e8f0;
    border-radius: 9px;
    padding: 6px 12px 6px 32px;
    font-size: var(--fs-xs, 0.8125rem);
    background-color: #ffffff;
    color: #0f172a;
    outline: none;
}
.ds-search-box input:focus {
    border-color: #154679;
    box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.08);
}
.ds-input {
    border: 1px solid #e2e8f0;
    border-radius: 9px;
    font-size: var(--fs-sm, 0.84rem);
    padding: 8px 12px;
}
.ds-input:focus {
    border-color: #154679;
    box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.08);
}
.ds-input::placeholder,
.ds-search-box input::placeholder {
    color: #64748b;
    opacity: 0.5;
}
.ds-progress-strip {
    padding: 10px 20px;
    background: #fafcff;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    gap: 14px;
    font-size: var(--fs-xs, 0.78rem);
    color: #64748b;
}
.ds-progress-track {
    flex: 1;
    max-width: 260px;
    height: 6px;
    background: #e2e8f0;
    border-radius: 999px;
    overflow: hidden;
}
.ds-progress-fill {
    height: 100%;
    background: #154679;
    border-radius: 999px;
}
.ds-table thead th {
    font-size: var(--fs-2xs, 0.72rem);
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #64748b;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    padding: 10px 16px;
    white-space: nowrap;
}
.ds-table tbody td {
    padding: 13px 16px;
    vertical-align: middle;
    border-bottom: 1px solid #f1f5f9;
    font-size: var(--fs-sm, 0.86rem);
    color: #0f172a;
}
.ds-table tbody tr:last-child td {
    border-bottom: 0;
}
.ds-table tbody tr:hover {
    background: #fafcff;
}
.ds-status-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: var(--fs-2xs, 0.75rem);
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 999px;
}
.ds-status-pill.ok {
    background: #ecfdf5;
    color: #047857;
}
.ds-status-pill.wait {
    background: #f1f5f9;
    color: #64748b;
}
.ds-meta {
    font-size: var(--fs-2xs, 0.77rem);
    color: #64748b;
}
</style>

<div class="container-fluid px-0">
    <?php
    $flash = session()->getFlashdata('k');
    if (!empty($flash)) {
        echo '<div class="mb-3">' . $flash . '</div>';
    }
    ?>

    <?php if ($scope_role === 'admin'): ?>
        <!-- ================= ADMIN BPS: 2 TAB ================= -->
        <div class="ds-card mb-4">
            <div class="ds-card-top">
                <div class="ds-nav-pills" role="tablist">
                    <button type="button" class="active" data-ds-tab="mon">
                        Monitoring Surat OPD <span class="ds-tab-count"><?= $total_sudah_unggah ?>/<?= $total_opd_scope ?></span>
                    </button>
                    <button type="button" data-ds-tab="tpl">
                        Template &amp; Rujukan
                    </button>
                </div>

                <div class="d-flex flex-nowrap align-items-center gap-2" id="dsToolbarMon">
                    <?= $renderStatusFilterDropdown() ?>
                    <div class="ds-search-box">
                        <i class="bi bi-search"></i>
                        <input type="text" id="searchSuratOpd" placeholder="Cari instansi...">
                    </div>
                </div>
            </div>

            <!-- Tab 1: Monitoring -->
            <div id="dsPaneMon">
                <div class="ds-progress-strip">
                    <span>Progres unggah: <strong class="text-dark"><?= $total_sudah_unggah ?> / <?= $total_opd_scope ?> instansi</strong> (<?= number_format($progressPct, 1, ',', '.') ?>%)</span>
                    <div class="ds-progress-track">
                        <div class="ds-progress-fill" style="width: <?= $progressPct ?>%;"></div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table ds-table mb-0" id="tableMonitoringSuratOpd">
                        <thead>
                            <tr>
                                <th style="width: 52px;">No.</th>
                                <th>Instansi</th>
                                <th style="width: 155px;">Status</th>
                                <th>Surat Pengantar Final</th>
                                <th class="text-end" style="width: 165px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($monitoring_opd)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Belum ada data instansi.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($monitoring_opd as $idx => $opd): ?>
                                    <?php $isUploaded = !empty($opd->id_surat); ?>
                                    <tr data-status="<?= $isUploaded ? 'uploaded' : 'pending' ?>"
                                        data-nama="<?= esc(strtolower((string) $opd->unitkerja_ind), 'attr') ?>">
                                        <td class="text-muted"><?= $idx + 1 ?></td>
                                        <td class="fw-semibold"><?= esc($opd->unitkerja_ind) ?></td>
                                        <td>
                                            <?php if ($isUploaded): ?>
                                                <span class="ds-status-pill ok"><i class="bi bi-check-circle-fill"></i> Sudah Unggah</span>
                                            <?php else: ?>
                                                <span class="ds-status-pill wait">Belum Unggah</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($isUploaded): ?>
                                                <div class="fw-medium"><?= esc($opd->nama_file_asli) ?></div>
                                                <div class="ds-meta">
                                                    <?= $formatBytes((int) $opd->ukuran_file) ?> &middot;
                                                    <?= esc(date('d M Y H:i', strtotime((string) $opd->uploaded_at))) ?>
                                                    <?php if (!empty($opd->catatan)): ?>
                                                        &middot; <?= esc($opd->catatan) ?>
                                                    <?php endif; ?>
                                                </div>
                                            <?php else: ?>
                                                <span class="ds-meta">Belum ada berkas</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <?php if ($isUploaded): ?>
                                                <div class="d-inline-flex gap-1">
                                                    <a href="<?= base_url('admin/dokumen_surat/lihat_surat_opd/' . (int) $opd->id_surat) ?>"
                                                       target="_blank" rel="noopener"
                                                       class="ds-btn-ghost">
                                                        <i class="bi bi-eye"></i> Lihat
                                                    </a>
                                                    <a href="<?= base_url('admin/dokumen_surat/unduh_surat_opd/' . (int) $opd->id_surat) ?>"
                                                       class="ds-btn-ghost" title="Unduh PDF">
                                                        <i class="bi bi-download"></i>
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab 2: Template & Rujukan (1 Form Pengaturan) -->
            <div id="dsPaneTpl" class="d-none">
                <div class="ds-card-body">
                    <form action="<?= base_url('admin/dokumen_surat/simpan_pengaturan') ?>"
                          method="post"
                          enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <div class="row g-4">
                            <div class="col-lg-6">
                                <div class="fw-bold mb-2" style="font-size: 0.92rem;">File Template Surat (.docx)</div>
                                <?php if ($template_doc): ?>
                                    <div class="p-3 rounded-3 border bg-light mb-3 d-flex align-items-center justify-content-between gap-2">
                                        <div class="text-truncate">
                                            <div class="fw-semibold text-dark text-truncate" style="font-size: 0.84rem;">
                                                <i class="bi bi-file-earmark-word text-primary me-1"></i> <?= esc($template_doc->nama_file_asli) ?>
                                            </div>
                                            <div class="ds-meta mt-1">
                                                <?= $formatBytes((int) $template_doc->ukuran_file) ?> &middot; Template aktif tahun <?= $ta ?>
                                            </div>
                                        </div>
                                        <a href="<?= base_url('admin/dokumen_surat/unduh/' . (int) $template_doc->id) ?>"
                                           class="ds-btn-ghost flex-shrink-0">
                                            <i class="bi bi-download"></i> Unduh
                                        </a>
                                    </div>
                                <?php endif; ?>
                                <label for="fileTemplateDocx" class="form-label fw-semibold mb-1" style="font-size: var(--fs-xs, 0.8rem);">
                                    Ganti File Template (Opsional, .docx)
                                </label>
                                <input type="file"
                                       class="form-control ds-input"
                                       id="fileTemplateDocx"
                                       name="file_template"
                                       accept=".docx">
                                <div class="mt-3 p-3 rounded-3 border bg-light" style="font-size: var(--fs-2xs, 0.76rem); color: #475569;">
                                    <div class="fw-semibold text-dark mb-1">Penanda otomatis di dalam file template:</div>
                                    <div><code>[Kop Instansi Dinamis]</code> &amp; <code>[Nama Satuan Kerja Dinamis]</code> &rarr; otomatis nama instansi</div>
                                    <div class="mt-1"><code>[Surat Rujukan]</code> &rarr; diisi dari form kanan</div>
                                    <div class="mt-1">Tabel daftar tabel &rarr; otomatis terisi tabel bernomor yang Sudah Diisi</div>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="fw-bold mb-2" style="font-size: 0.92rem;">Kalimat Rujukan Surat</div>
                                <div class="mb-3">
                                    <label for="teksRujukanOpd" class="form-label fw-semibold mb-1" style="font-size: var(--fs-xs, 0.8rem);">OPD</label>
                                    <input type="text"
                                           class="form-control ds-input"
                                           id="teksRujukanOpd"
                                           name="teks_rujukan_opd"
                                           maxlength="255"
                                           value="<?= esc((string) ($template_doc->teks_rujukan_opd ?? ''), 'attr') ?>"
                                           placeholder="Kepala Diskominfo Prov. Jateng No. ...">
                                </div>
                                <div class="mb-3">
                                    <label for="teksRujukanVertikal" class="form-label fw-semibold mb-1" style="font-size: var(--fs-xs, 0.8rem);">Instansi Vertikal</label>
                                    <input type="text"
                                           class="form-control ds-input"
                                           id="teksRujukanVertikal"
                                           name="teks_rujukan_vertikal"
                                           maxlength="255"
                                           value="<?= esc((string) ($template_doc->teks_rujukan_vertikal ?? ''), 'attr') ?>"
                                           placeholder="Kepala BPS Prov. Jateng No. ...">
                                </div>
                                <div class="text-end">
                                    <button type="submit" class="ds-btn-navy">
                                        <i class="bi bi-check2-circle"></i> Simpan Pengaturan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($scope_role === 'lo'): ?>
        <!-- ================= LO: MONITORING OPD BINAAN ================= -->
        <div class="ds-card mb-4">
            <div class="ds-card-top">
                <div>
                    <h4 class="mb-0 font-weight-bolder text-dark">Monitoring Surat OPD Binaan Tahun <?= $ta ?></h4>
                    <div class="ds-meta mt-1">
                        Sudah mengunggah: <strong class="text-dark"><?= $total_sudah_unggah ?> / <?= $total_opd_scope ?> instansi</strong> (<?= number_format($progressPct, 1, ',', '.') ?>%)
                    </div>
                </div>
                <div class="d-flex flex-nowrap align-items-center gap-2">
                    <?= $renderStatusFilterDropdown() ?>
                    <div class="ds-search-box">
                        <i class="bi bi-search"></i>
                        <input type="text" id="searchSuratOpd" placeholder="Cari instansi...">
                    </div>
                </div>
            </div>
            <div class="ds-progress-strip">
                <span>Progres binaan: <strong class="text-dark"><?= $total_sudah_unggah ?> / <?= $total_opd_scope ?> instansi</strong></span>
                <div class="ds-progress-track">
                    <div class="ds-progress-fill" style="width: <?= $progressPct ?>%;"></div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table ds-table mb-0" id="tableMonitoringSuratOpd">
                    <thead>
                        <tr>
                            <th style="width: 52px;">No.</th>
                            <th>Instansi Binaan</th>
                            <th style="width: 155px;">Status</th>
                            <th>Surat Pengantar Final</th>
                            <th class="text-end" style="width: 165px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($monitoring_opd)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada instansi binaan yang terdaftar pada tim Anda.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($monitoring_opd as $idx => $opd): ?>
                                <?php $isUploaded = !empty($opd->id_surat); ?>
                                <tr data-status="<?= $isUploaded ? 'uploaded' : 'pending' ?>"
                                    data-nama="<?= esc(strtolower((string) $opd->unitkerja_ind), 'attr') ?>">
                                    <td class="text-muted"><?= $idx + 1 ?></td>
                                    <td class="fw-semibold"><?= esc($opd->unitkerja_ind) ?></td>
                                    <td>
                                        <?php if ($isUploaded): ?>
                                            <span class="ds-status-pill ok"><i class="bi bi-check-circle-fill"></i> Sudah Unggah</span>
                                        <?php else: ?>
                                            <span class="ds-status-pill wait">Belum Unggah</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($isUploaded): ?>
                                            <div class="fw-medium"><?= esc($opd->nama_file_asli) ?></div>
                                            <div class="ds-meta">
                                                <?= $formatBytes((int) $opd->ukuran_file) ?> &middot;
                                                <?= esc(date('d M Y H:i', strtotime((string) $opd->uploaded_at))) ?>
                                                <?php if (!empty($opd->catatan)): ?>
                                                    &middot; <?= esc($opd->catatan) ?>
                                                <?php endif; ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="ds-meta">Belum ada berkas</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <?php if ($isUploaded): ?>
                                            <div class="d-inline-flex gap-1">
                                                <a href="<?= base_url('admin/dokumen_surat/lihat_surat_opd/' . (int) $opd->id_surat) ?>"
                                                   target="_blank" rel="noopener"
                                                   class="ds-btn-ghost">
                                                    <i class="bi bi-eye"></i> Lihat
                                                </a>
                                                <a href="<?= base_url('admin/dokumen_surat/unduh_surat_opd/' . (int) $opd->id_surat) ?>"
                                                   class="ds-btn-ghost" title="Unduh PDF">
                                                    <i class="bi bi-download"></i>
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($scope_role === 'walidata'): ?>
        <!-- ================= WALIDATA: KIRI-KANAN + TABEL BAWAH ================= -->
        <div class="row g-3 mb-3">
            <!-- Kiri: Unduh Surat (.docx) -->
            <div class="col-lg-3">
                <div class="ds-card h-100 d-flex flex-column">
                    <div class="ds-card-top">
                        <h6 class="mb-0 fw-bold text-dark">Unduh Surat (.docx)</h6>
                    </div>
                    <div class="ds-card-body flex-grow-1 d-flex align-items-center justify-content-center">
                        <?php if ($template_doc): ?>
                            <button type="button"
                                    class="ds-btn-navy w-100 justify-content-center btn-preview-surat"
                                    data-doc-id="<?= (int) $template_doc->id ?>">
                                <i class="bi bi-file-earmark-word"></i> Pratinjau &amp; Unduh (.docx)
                            </button>
                        <?php else: ?>
                            <div class="ds-meta text-center">Template surat belum tersedia untuk tahun <?= $ta ?>.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Kanan: Unggah Surat Final (PDF) -->
            <div class="col-lg-9">
                <div class="ds-card h-100 d-flex flex-column">
                    <div class="ds-card-top">
                        <h6 class="mb-0 fw-bold text-dark">Unggah Surat Final (PDF)</h6>
                        <?php if ($surat_saya): ?>
                            <span class="ds-status-pill ok"><i class="bi bi-check-circle-fill"></i> Sudah Diunggah</span>
                        <?php else: ?>
                            <span class="ds-status-pill wait"><i class="bi bi-clock"></i> Belum Diunggah</span>
                        <?php endif; ?>
                    </div>
                    <div class="ds-card-body flex-grow-1 d-flex flex-column justify-content-center">
                        <?php if ($surat_saya): ?>
                            <div class="p-3 rounded-3 border bg-light mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <div>
                                    <div class="fw-semibold" style="font-size: 0.85rem;">
                                        <i class="bi bi-file-earmark-pdf text-danger me-1"></i> <?= esc($surat_saya->nama_file_asli) ?>
                                    </div>
                                    <div class="ds-meta mt-1">
                                        <?= $formatBytes((int) $surat_saya->ukuran_file) ?> &middot;
                                        Diunggah <?= esc(date('d M Y H:i', strtotime((string) $surat_saya->uploaded_at))) ?>
                                        <?php if (!empty($surat_saya->catatan)): ?>
                                            &middot; <?= esc($surat_saya->catatan) ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="d-flex gap-1">
                                    <a href="<?= base_url('admin/dokumen_surat/lihat_surat_opd/' . (int) $surat_saya->id) ?>"
                                       target="_blank" rel="noopener"
                                       class="ds-btn-ghost">
                                        <i class="bi bi-eye"></i> Lihat
                                    </a>
                                    <a href="<?= base_url('admin/dokumen_surat/unduh_surat_opd/' . (int) $surat_saya->id) ?>"
                                       class="ds-btn-ghost">
                                        <i class="bi bi-download"></i> Unduh
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>

                        <form action="<?= base_url('admin/dokumen_surat/upload_surat_opd') ?>"
                              method="post"
                              enctype="multipart/form-data"
                              id="formUploadSuratOpd"
                              class="row g-2 align-items-end">
                            <?= csrf_field() ?>
                            <div class="col-md-5">
                                <label for="fileSuratOpd" class="form-label fw-semibold mb-1" style="font-size: var(--fs-xs, 0.8rem);">
                                    <?= $surat_saya ? 'Ganti File Surat (PDF, maks. 1 MB)' : 'File Surat (PDF, maks. 1 MB)' ?>
                                </label>
                                <input type="file"
                                       class="form-control ds-input"
                                       id="fileSuratOpd"
                                       name="file_surat_opd"
                                       accept="application/pdf,.pdf"
                                       required>
                                <div id="fileSuratOpdError" class="text-danger mt-1 d-none" style="font-size: var(--fs-2xs, 0.72rem);"></div>
                            </div>
                            <div class="col-md-5">
                                <label for="catatanSuratOpd" class="form-label fw-semibold mb-1" style="font-size: var(--fs-xs, 0.8rem);">
                                    Catatan (Opsional)
                                </label>
                                <input type="text"
                                       class="form-control ds-input"
                                       id="catatanSuratOpd"
                                       name="catatan"
                                       maxlength="255"
                                       value="<?= esc((string) ($surat_saya->catatan ?? ''), 'attr') ?>"
                                       placeholder="No. surat / keterangan">
                            </div>
                            <div class="col-md-2 d-grid">
                                <button type="submit" class="ds-btn-navy justify-content-center">
                                    <i class="bi bi-upload"></i> <?= $surat_saya ? 'Unggah' : 'Unggah' ?>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bawah: Daftar Tabel pada Surat Pengantar -->
        <div class="ds-card mb-4">
            <div class="ds-card-top">
                <div>
                    <h6 class="mb-0 fw-bold text-dark">Daftar Tabel pada Surat Pengantar</h6>
                    <div class="ds-meta mt-1">Menampilkan <strong class="text-dark"><?= $filled_count ?> tabel</strong> bernomor berstatus Sudah Diisi</div>
                </div>
                <div class="ds-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" id="waliSearchTbl" placeholder="Cari tabel...">
                </div>
            </div>
            <div class="table-responsive">
                <table class="table ds-table mb-0" id="waliTblPreview">
                    <thead>
                        <tr>
                            <th style="width: 56px;">No.</th>
                            <th style="width: 115px;">No Tabel</th>
                            <th>Data/Tabel yang Dikirim</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($filled_tables)): ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    Belum ada tabel bernomor dengan status <strong>Sudah Diisi</strong> untuk tahun <?= $ta ?>.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($filled_tables as $idx => $tblRow): ?>
                                <?php $tblBlob = strtolower(trim(($tblRow['no_tabel'] ?? '') . ' ' . ($tblRow['judul'] ?? ''))); ?>
                                <tr data-tbl="<?= esc($tblBlob, 'attr') ?>">
                                    <td class="text-muted"><?= $idx + 1 ?>.</td>
                                    <td class="fw-semibold text-dark"><?= esc($tblRow['no_tabel'] ?? '') ?></td>
                                    <td><?= esc($tblRow['judul'] ?? '') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php if ($scope_role === 'walidata'): ?>
<!-- Shared Modal: Pratinjau Lembar Surat Pengantar (.docx) -->
<div class="modal fade" id="modalPreviewSurat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow" style="border-radius: 14px;">
            <div class="modal-header border-bottom px-4 py-3">
                <h6 class="modal-title fw-bold text-dark mb-0">Pratinjau Surat Pengantar</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4" style="background: #f1f5f9;">
                <div id="previewLoading" class="text-center py-5 text-muted" style="font-size: var(--fs-sm, 0.875rem);">
                    <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                    Menyiapkan pratinjau surat...
                </div>

                <div id="previewLetterWrap" class="d-none"></div>

                <div id="previewEmptyAlert" class="alert alert-warning mb-0 d-none" style="font-size: var(--fs-xs, 0.8125rem);">
                    Gagal memuat pratinjau surat. Anda tetap dapat langsung mengunduh file .docx.
                </div>
            </div>
            <div class="modal-footer border-top px-4 py-3">
                <button type="button" class="ds-btn-ghost" data-bs-dismiss="modal">Tutup</button>
                <a href="#" id="btnConfirmDownloadSurat" class="ds-btn-navy">
                    <i class="bi bi-download"></i> Unduh Surat (.docx)
                </a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Admin: Tab switcher (Monitoring vs Template & Rujukan)
    var tabBtns = document.querySelectorAll('[data-ds-tab]');
    var paneMon = document.getElementById('dsPaneMon');
    var paneTpl = document.getElementById('dsPaneTpl');
    var tbMon = document.getElementById('dsToolbarMon');
    if (tabBtns.length && paneMon && paneTpl) {
        tabBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                tabBtns.forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                var isMon = btn.getAttribute('data-ds-tab') === 'mon';
                paneMon.classList.toggle('d-none', !isMon);
                if (tbMon) tbMon.classList.toggle('d-none', !isMon);
                paneTpl.classList.toggle('d-none', isMon);
            });
        });
    }

    // Admin & LO: Filter Monitoring Surat OPD
    var searchOpd = document.getElementById('searchSuratOpd');
    var filterStatus = document.getElementById('filterStatusSuratOpd');
    var tblMonitoring = document.getElementById('tableMonitoringSuratOpd');
    if (tblMonitoring && (searchOpd || filterStatus)) {
        var applyMonitoringFilter = function () {
            var q = searchOpd ? searchOpd.value.trim().toLowerCase() : '';
            var st = filterStatus ? filterStatus.value : 'all';
            tblMonitoring.querySelectorAll('tbody tr[data-status]').forEach(function (tr) {
                var rowStatus = tr.getAttribute('data-status') || '';
                var rowNama = tr.getAttribute('data-nama') || '';
                var matchStatus = (st === 'all') || (rowStatus === st);
                var matchText = (q === '') || rowNama.indexOf(q) !== -1;
                tr.style.display = (matchStatus && matchText) ? '' : 'none';
            });
        };
        if (searchOpd) searchOpd.addEventListener('input', applyMonitoringFilter);
        if (filterStatus) filterStatus.addEventListener('change', applyMonitoringFilter);
        var labelFilterStatus = document.getElementById('labelFilterStatusSuratOpd');
        document.querySelectorAll('.ds-status-opt').forEach(function (optBtn) {
            optBtn.addEventListener('click', function () {
                var val = this.getAttribute('data-value') || 'all';
                var lbl = this.getAttribute('data-label') || 'Semua';
                if (filterStatus) filterStatus.value = val;
                if (labelFilterStatus) labelFilterStatus.textContent = lbl;
                document.querySelectorAll('.ds-status-opt').forEach(function (b) {
                    var active = (b === optBtn);
                    b.style.backgroundColor = active ? '#eef4fb' : '';
                    b.style.color = active ? '#154679' : '#334155';
                    b.style.fontWeight = active ? '700' : '600';
                    var chk = b.querySelector('.ds-status-check');
                    if (chk) chk.classList.toggle('d-none', !active);
                });
                applyMonitoringFilter();
            });
        });
    }

    // Walidata: validasi PDF maks 1 MB sebelum upload
    var fileSuratOpd = document.getElementById('fileSuratOpd');
    var fileSuratErr = document.getElementById('fileSuratOpdError');
    var formUploadOpd = document.getElementById('formUploadSuratOpd');
    if (fileSuratOpd && formUploadOpd) {
        var validateOpdPdf = function () {
            var f = fileSuratOpd.files && fileSuratOpd.files[0];
            if (!f) {
                fileSuratErr.classList.add('d-none');
                return true;
            }
            var isPdf = f.name.toLowerCase().endsWith('.pdf') || f.type === 'application/pdf';
            if (!isPdf) {
                fileSuratErr.textContent = 'File harus berformat PDF (.pdf).';
                fileSuratErr.classList.remove('d-none');
                return false;
            }
            if (f.size > 1048576) {
                fileSuratErr.textContent = 'Ukuran file melebihi batas maksimal 1 MB (' + (f.size / 1048576).toFixed(2) + ' MB).';
                fileSuratErr.classList.remove('d-none');
                return false;
            }
            fileSuratErr.classList.add('d-none');
            return true;
        };
        fileSuratOpd.addEventListener('change', validateOpdPdf);
        formUploadOpd.addEventListener('submit', function (e) {
            if (!validateOpdPdf()) {
                e.preventDefault();
            }
        });
    }

    // Walidata: search tabel di bawah
    var waliSearchTbl = document.getElementById('waliSearchTbl');
    var waliTblPreview = document.getElementById('waliTblPreview');
    if (waliSearchTbl && waliTblPreview) {
        waliSearchTbl.addEventListener('input', function () {
            var q = waliSearchTbl.value.trim().toLowerCase();
            waliTblPreview.querySelectorAll('tbody tr[data-tbl]').forEach(function (tr) {
                var blob = tr.getAttribute('data-tbl') || '';
                tr.style.display = (q === '' || blob.indexOf(q) !== -1) ? '' : 'none';
            });
        });
    }

    // Walidata: modal pratinjau lembar surat sebelum download .docx
    var modalPreviewEl = document.getElementById('modalPreviewSurat');
    if (modalPreviewEl && typeof bootstrap !== 'undefined') {
        var modalPreview = new bootstrap.Modal(modalPreviewEl);
        var prevLoading = document.getElementById('previewLoading');
        var prevLetterWrap = document.getElementById('previewLetterWrap');
        var prevEmpty = document.getElementById('previewEmptyAlert');
        var btnConfirm = document.getElementById('btnConfirmDownloadSurat');

        document.querySelectorAll('.btn-preview-surat').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var docId = this.getAttribute('data-doc-id');
                prevLetterWrap.innerHTML = '';
                prevLoading.classList.remove('d-none');
                prevLetterWrap.classList.add('d-none');
                prevEmpty.classList.add('d-none');
                btnConfirm.href = '<?= base_url('admin/dokumen_surat/unduh/') ?>' + encodeURIComponent(docId);

                modalPreview.show();

                fetch('<?= base_url('admin/dokumen_surat/ajax_preview_tabel') ?>?doc_id=' + encodeURIComponent(docId), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    prevLoading.classList.add('d-none');
                    if (res && res.status === 'ok' && res.html_preview) {
                        prevLetterWrap.innerHTML = res.html_preview;
                        prevLetterWrap.classList.remove('d-none');
                    } else {
                        prevEmpty.classList.remove('d-none');
                    }
                })
                .catch(function () {
                    prevLoading.classList.add('d-none');
                    prevEmpty.classList.remove('d-none');
                });
            });
        });
    }
});
</script>
