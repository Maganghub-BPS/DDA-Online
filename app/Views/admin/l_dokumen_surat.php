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
                style="height: 34px; min-width: 132px; border-radius: 8px; font-size: var(--fs-sm, 0.8125rem); border-color: #cbd5e1 !important; color: #334155 !important;">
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
                            style="font-size: var(--fs-sm, 0.8125rem); <?= $isFirst ? 'background-color: #eef4fb; color: #154679; font-weight: 700;' : 'color: #334155; font-weight: 600;' ?>">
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
.ds-btn-navy {
    background-color: #154679;
    border: 0;
    color: #ffffff;
    font-weight: 600;
    font-size: var(--fs-sm, 0.8125rem);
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
    font-size: var(--fs-sm, 0.8125rem);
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
    font-size: var(--fs-sm, 0.8125rem);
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
    font-size: var(--fs-sm, 0.8125rem);
    pointer-events: none;
}
.ds-search-box input {
    width: 100%;
    height: 34px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 6px 12px 6px 32px;
    font-size: var(--fs-sm, 0.8125rem);
    background-color: #f8fafc;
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
    font-size: var(--fs-md, 0.875rem);
    padding: 8px 12px;
}
.ds-input:focus {
    border-color: #154679;
    box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.08);
}
.ds-input::placeholder,
.ds-search-box input::placeholder {
    color: #64748b;
    opacity: 0.45;
}
.ds-table thead th {
    font-size: var(--fs-xs, 0.75rem);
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
    font-size: var(--fs-md, 0.875rem);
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
    font-size: var(--fs-xs, 0.75rem);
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
    font-size: var(--fs-xs, 0.75rem);
    color: #64748b;
}
<?php if ($scope_role === 'admin' || $scope_role === 'lo'): ?>
#mainSuratCard {
    height: auto;
    max-height: calc(100vh - 106px);
    min-height: 0;
    display: flex;
    flex-direction: column;
    flex-shrink: 0;
}
.table-scroll-container {
    height: auto;
    min-height: 0;
    flex: 1 1 auto;
    overflow-y: auto;
    overflow-x: hidden !important;
    position: relative;
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 #f1f5f9;
}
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
.table-sticky-header thead th {
    position: sticky;
    top: 0;
    z-index: 10;
    background-color: #f8fafc !important;
    box-shadow: inset 0 -2px 0 #e2e8f0;
    vertical-align: middle;
    font-size: var(--fs-xs, 0.75rem);
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #64748b;
}
#tableMonitoringSuratOpd {
    --bs-table-hover-bg: rgba(21, 70, 121, 0.025);
}
<?php endif; ?>
</style>

<div class="container-fluid px-0">
    <?php
    $flash = session()->getFlashdata('k');
    if (!empty($flash)) {
        echo '<div class="mb-3">' . $flash . '</div>';
    }
    ?>

    <?php if ($scope_role === 'admin' || $scope_role === 'lo'): ?>
        <!-- ================= ADMIN & LO: MONITORING SURAT PENGANTAR (SERAGAM FORUM DISKUSI) ================= -->
        <div class="card border-0 shadow-sm border-radius-2xl mb-0" id="mainSuratCard" style="height: auto; max-height: calc(100vh - 106px); min-height: 0; display: flex; flex-direction: column; overflow: hidden; flex-shrink: 0;">
            <div class="card-header pb-2 pt-3 px-4 bg-white border-0 flex-shrink-0">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <h4 class="mb-0 font-weight-bolder text-dark">Monitoring Surat Pengantar</h4>
                        <span class="px-2 py-0.5 rounded-pill fw-semibold" style="font-size: var(--fs-xs, 0.75rem); background: #eef4fb; color: #154679;">
                            <?= $total_sudah_unggah ?> / <?= $total_opd_scope ?> (<?= number_format($progressPct, 1, ',', '.') ?>%)
                        </span>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2" id="dsToolbarMon">
                        <div class="input-group input-group-sm flex-nowrap" style="width: 220px; height: 34px;">
                            <span class="input-group-text bg-light border-0 text-muted px-2.5" style="border-radius: 8px 0 0 8px; font-size: var(--fs-sm);"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control bg-light border-0 ps-0 pe-2" id="searchSuratOpd" placeholder="Cari instansi..." autocomplete="off" style="border-radius: 0 8px 8px 0; font-size: var(--fs-sm); height: 34px;">
                        </div>
                        <?= $renderStatusFilterDropdown() ?>
                        <?php if ($scope_role === 'admin'): ?>
                            <?php $rujukanBelumLengkap = empty($template_doc->teks_rujukan_opd) || empty($template_doc->teks_rujukan_vertikal); ?>
                            <button type="button"
                                    class="ds-btn-navy position-relative"
                                    style="height: 34px; padding: 0 14px;"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalPengaturanTemplate"
                                    title="<?= $rujukanBelumLengkap ? 'Kalimat rujukan belum lengkap' : 'Pengaturan Template' ?>">
                                <i class="bi bi-sliders"></i> Pengaturan Template
                                <?php if ($rujukanBelumLengkap): ?>
                                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-warning border border-light rounded-circle" aria-label="Kalimat rujukan belum lengkap"></span>
                                <?php endif; ?>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <hr class="horizontal dark my-0 flex-shrink-0">

            <div class="card-body p-0 flex-grow-1 d-flex flex-column" style="min-height: 0; overflow: hidden;">
                <div class="table-responsive table-scroll-container flex-grow-1" style="height: auto; min-height: 0; overflow-y: auto; overflow-x: hidden;">
                    <table class="table table-hover align-middle mb-0 table-sticky-header" id="tableMonitoringSuratOpd">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 64px;" class="text-center">No.</th>
                                <th>Nama Instansi</th>
                                <th style="width: 155px;">Status</th>
                                <th>Berkas</th>
                                <th class="text-end pe-4" style="width: 155px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($monitoring_opd)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <i class="bi bi-inbox me-2"></i><?= $scope_role === 'admin' ? 'Belum ada data instansi.' : 'Belum ada instansi binaan yang terdaftar pada tim Anda.' ?>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($monitoring_opd as $idx => $opd): ?>
                                    <?php $isUploaded = !empty($opd->id_surat); ?>
                                    <tr data-status="<?= $isUploaded ? 'uploaded' : 'pending' ?>"
                                        data-nama="<?= esc(strtolower((string) $opd->unitkerja_ind), 'attr') ?>">
                                        <td class="text-center ds-row-no"><?= $idx + 1 ?></td>
                                        <td class="fw-medium text-dark"><?= esc($opd->unitkerja_ind) ?></td>
                                        <td>
                                            <?php if ($isUploaded): ?>
                                                <span class="ds-status-pill ok">Sudah Unggah</span>
                                            <?php else: ?>
                                                <span class="ds-status-pill wait">Belum Unggah</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($isUploaded): ?>
                                                <div class="fw-medium text-dark" style="font-size: var(--fs-sm, 0.8125rem);"><?= esc($opd->nama_file_asli) ?></div>
                                                <div class="ds-meta" style="font-size: var(--fs-2xs, 0.6875rem);">
                                                    <?= $formatBytes((int) $opd->ukuran_file) ?> &middot;
                                                    <?= esc(date('d M Y H:i', strtotime((string) $opd->uploaded_at))) ?>
                                                    <?php if (!empty($opd->catatan)): ?>
                                                        &middot; <?= esc($opd->catatan) ?>
                                                    <?php endif; ?>
                                                </div>
                                            <?php else: ?>
                                                <span class="ds-meta" style="font-size: var(--fs-xs, 0.75rem);">Belum ada berkas</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end pe-4">
                                            <?php if ($isUploaded): ?>
                                                <div class="d-inline-flex gap-1">
                                                    <a href="<?= base_url('admin/dokumen_surat/lihat_surat_opd/' . (int) $opd->id_surat) ?>"
                                                       target="_blank" rel="noopener"
                                                       class="ds-btn-ghost js-preview-surat"
                                                       data-pdf-url="<?= esc(base_url('admin/dokumen_surat/lihat_surat_opd/' . (int) $opd->id_surat), 'attr') ?>"
                                                       data-download-url="<?= esc(base_url('admin/dokumen_surat/unduh_surat_opd/' . (int) $opd->id_surat), 'attr') ?>"
                                                       data-title="<?= esc($opd->nama_file_asli, 'attr') ?>">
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
                                <tr class="d-none" id="noResultSuratRow">
                                    <td colspan="5" class="text-center py-5 text-secondary font-weight-bold opacity-7"><i class="bi bi-search fs-2 d-block mb-2 text-muted"></i>Tidak ada instansi yang cocok dengan pencarian</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($scope_role === 'admin'): ?>

        <!-- Modal Pengaturan Template & Kalimat Rujukan -->
        <div class="modal fade" id="modalPengaturanTemplate" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                    <form action="<?= base_url('admin/dokumen_surat/simpan_pengaturan') ?>"
                          method="post"
                          enctype="multipart/form-data"
                          id="formPengaturanTemplate">
                        <?= csrf_field() ?>
                        <div class="modal-header border-bottom px-4 py-3">
                            <div>
                                <h5 class="modal-title fw-bold mb-0">Pengaturan Template &amp; Kalimat Rujukan</h5>
                                <div class="ds-meta">Atur file template .docx dan kalimat rujukan untuk tahun <?= $ta ?></div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>

                        <div class="modal-body p-4">
                            <div class="row g-4">
                                <div class="col-lg-6">
                                    <div class="fw-bold mb-2" style="font-size: var(--fs-md, 0.875rem);">File Template Surat (.docx)</div>
                                    <?php if ($template_doc): ?>
                                        <div class="p-3 rounded-3 border bg-light mb-3 d-flex align-items-center justify-content-between gap-2">
                                            <div class="text-truncate">
                                                <div class="fw-semibold text-dark text-truncate" style="font-size: var(--fs-sm, 0.8125rem);">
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
                                    <label for="fileTemplateDocx" class="form-label fw-semibold mb-1" style="font-size: var(--fs-sm, 0.8125rem);">
                                        Ganti File Template (Opsional, .docx)
                                    </label>
                                    <input type="file"
                                           class="form-control ds-input"
                                           id="fileTemplateDocx"
                                           name="file_template"
                                           accept=".docx">
                                    <div id="fileTemplateDocxError" class="text-danger mt-1 d-none" style="font-size: var(--fs-xs, 0.75rem);"></div>
                                    <div class="mt-3 p-3 rounded-3 border bg-light" style="font-size: var(--fs-xs, 0.75rem); color: #475569;">
                                        <div class="fw-semibold text-dark mb-1">Penanda otomatis di dalam file template:</div>
                                        <div><code>[Kop Instansi Dinamis]</code> &amp; <code>[Nama Satuan Kerja Dinamis]</code> &rarr; otomatis nama instansi</div>
                                        <div class="mt-1"><code>[Surat Rujukan]</code> &rarr; diisi dari form kanan</div>
                                        <div class="mt-1">Tabel daftar tabel &rarr; otomatis terisi tabel bernomor yang Sudah Diisi</div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="fw-bold mb-2" style="font-size: var(--fs-md, 0.875rem);">Kalimat Rujukan Surat</div>
                                    <div class="mb-3">
                                        <label for="teksRujukanOpd" class="form-label fw-semibold mb-1" style="font-size: var(--fs-sm, 0.8125rem);">OPD</label>
                                        <textarea class="form-control ds-input"
                                                  id="teksRujukanOpd"
                                                  name="teks_rujukan_opd"
                                                  rows="2"
                                                  maxlength="255"
                                                  placeholder="Kepala Diskominfo Prov. Jateng No. ..."><?= esc((string) ($template_doc->teks_rujukan_opd ?? '')) ?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="teksRujukanVertikal" class="form-label fw-semibold mb-1" style="font-size: var(--fs-sm, 0.8125rem);">Instansi Vertikal</label>
                                        <textarea class="form-control ds-input"
                                                  id="teksRujukanVertikal"
                                                  name="teks_rujukan_vertikal"
                                                  rows="2"
                                                  maxlength="255"
                                                  placeholder="Kepala BPS Prov. Jateng No. ..."><?= esc((string) ($template_doc->teks_rujukan_vertikal ?? '')) ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer border-top px-4 py-3">
                            <button type="button" class="ds-btn-ghost" data-bs-dismiss="modal">Tutup</button>
                            <button type="submit" class="ds-btn-navy" id="btnSimpanPengaturanTemplate">
                                <i class="bi bi-check2-circle"></i> Simpan Pengaturan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($scope_role === 'walidata'): ?>
        <!-- ================= WALIDATA: 1 KARTU AKSI ATAS + TABEL BAWAH ================= -->
        <div class="ds-card mb-3">
            <div class="ds-card-top">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h6 class="mb-0 fw-bold text-dark">Unggah Surat Final</h6>
                    <?php if ($surat_saya): ?>
                        <span class="ds-status-pill ok">Sudah Diunggah</span>
                    <?php else: ?>
                        <span class="ds-status-pill wait">Belum Diunggah</span>
                    <?php endif; ?>
                </div>
                <div>
                    <?php if ($template_doc): ?>
                        <button type="button"
                                class="ds-btn-navy btn-preview-surat"
                                data-doc-id="<?= (int) $template_doc->id ?>">
                            <i class="bi bi-file-earmark-word"></i> Pratinjau &amp; Unduh (.docx)
                        </button>
                    <?php else: ?>
                        <span class="ds-meta">Template surat belum tersedia untuk tahun <?= $ta ?>.</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="ds-card-body">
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
                                       class="ds-btn-ghost js-preview-surat"
                                       data-pdf-url="<?= esc(base_url('admin/dokumen_surat/lihat_surat_opd/' . (int) $surat_saya->id), 'attr') ?>"
                                       data-download-url="<?= esc(base_url('admin/dokumen_surat/unduh_surat_opd/' . (int) $surat_saya->id), 'attr') ?>"
                                       data-title="<?= esc($surat_saya->nama_file_asli, 'attr') ?>">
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
                                    <i class="bi bi-upload"></i> <?= $surat_saya ? 'Perbarui' : 'Unggah' ?>
                                </button>
                            </div>
                        </form>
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
            <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                <table class="table ds-table mb-0 table-sticky-header" id="waliTblPreview">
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
                                    <td class="text-muted wali-row-no"><?= $idx + 1 ?>.</td>
                                    <td class="fw-semibold text-dark"><?= esc($tblRow['no_tabel'] ?? '') ?></td>
                                    <td><?= esc($tblRow['judul'] ?? '') ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr class="d-none" id="waliNoResultRow">
                                <td colspan="3" class="text-center py-5 text-secondary font-weight-bold opacity-7"><i class="bi bi-search fs-2 d-block mb-2 text-muted"></i>Tidak ada tabel yang cocok dengan pencarian</td>
                            </tr>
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

<!-- Modal Pratinjau PDF Surat Pengantar (PDF.js, 1 Modal Bersama, Khusus Desktop) -->
<style>
    #modalPreviewSuratPdf {
        overflow: hidden !important;
    }
    .pdf-prev-modal {
        max-width: 900px;
        margin: 24px auto;
    }
    .pdf-prev-content {
        border-radius: 16px;
        overflow: hidden;
        height: calc(100vh - 48px);
        max-height: 860px;
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        display: flex;
        flex-direction: column;
    }
    .pdf-prev-header {
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
        padding: 12px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-shrink: 0;
    }
    .pdf-prev-icon {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: #fef2f2;
        color: #dc2626;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .pdf-prev-act {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        border: 1px solid transparent;
        background: transparent;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.96rem;
        text-decoration: none;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    .pdf-prev-act:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .pdf-prev-divider {
        width: 1px;
        height: 20px;
        background: #e2e8f0;
        margin: 0 2px;
    }
    .pdf-prev-toolbar {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 7px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        font-size: 0.8rem;
        color: #334155;
        flex-shrink: 0;
    }
    .pdf-tool-btn {
        width: 28px;
        height: 28px;
        border-radius: 7px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        cursor: pointer;
    }
    .pdf-tool-btn:hover:not(:disabled) {
        background: #eef4fb;
        border-color: #94a3b8;
    }
    .pdf-tool-btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }
    .pdf-page-pill {
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        padding: 0 6px;
        color: #0f172a;
        min-width: 48px;
        text-align: center;
    }
    .pdf-canvas-area {
        flex: 1 1 auto;
        min-height: 0;
        overflow: auto;
        padding: 24px 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 16px;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 transparent;
    }
    .pdf-paper-canvas {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 4px;
        box-shadow: 0 6px 20px -8px rgba(15, 23, 42, 0.14);
        display: block;
    }
</style>

<div class="modal fade" id="modalPreviewSuratPdf" tabindex="-1" aria-labelledby="modalPreviewSuratPdfLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered pdf-prev-modal">
        <div class="modal-content shadow-lg pdf-prev-content">
            <div class="pdf-prev-header">
                <div class="d-flex align-items-center gap-2 min-w-0 me-2">
                    <span class="pdf-prev-icon"><i class="bi bi-file-earmark-pdf-fill"></i></span>
                    <div class="min-w-0">
                        <h6 class="fw-bold text-dark text-truncate mb-0" id="modalPreviewSuratPdfLabel" style="font-size: 0.88rem;">Pratinjau Surat Pengantar</h6>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-1 flex-shrink-0">
                    <button type="button" id="btnPreviewPrint" class="pdf-prev-act" title="Cetak PDF" aria-label="Cetak PDF">
                        <i class="bi bi-printer"></i>
                    </button>
                    <a href="#" id="btnPreviewOpenTab" target="_blank" rel="noopener" class="pdf-prev-act" title="Buka di tab baru" aria-label="Buka di tab baru">
                        <i class="bi bi-box-arrow-up-right"></i>
                    </a>
                    <a href="#" id="btnPreviewDownload" class="pdf-prev-act" title="Unduh PDF" aria-label="Unduh PDF">
                        <i class="bi bi-download"></i>
                    </a>
                    <span class="pdf-prev-divider" aria-hidden="true"></span>
                    <button type="button" class="pdf-prev-act" data-bs-dismiss="modal" title="Tutup" aria-label="Tutup">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>
            <div class="pdf-prev-toolbar">
                <div class="d-inline-flex align-items-center gap-1">
                    <button type="button" class="pdf-tool-btn" id="pdfPrevPage" title="Halaman sebelumnya" aria-label="Halaman sebelumnya">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                    <span class="pdf-page-pill" id="pdfPageInfo">- / -</span>
                    <button type="button" class="pdf-tool-btn" id="pdfNextPage" title="Halaman berikutnya" aria-label="Halaman berikutnya">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </div>
                <div class="d-inline-flex align-items-center gap-1">
                    <button type="button" class="pdf-tool-btn" id="pdfZoomOut" title="Perkecil" aria-label="Perkecil">
                        <i class="bi bi-dash"></i>
                    </button>
                    <span class="pdf-page-pill" id="pdfZoomInfo">100%</span>
                    <button type="button" class="pdf-tool-btn" id="pdfZoomIn" title="Perbesar" aria-label="Perbesar">
                        <i class="bi bi-plus"></i>
                    </button>
                </div>
            </div>
            <div class="pdf-canvas-area" id="pdfCanvasArea">
                <div id="pdfPreviewState" class="text-center text-muted py-5" style="font-size: 0.86rem;"></div>
                <canvas id="pdfPreviewCanvas" class="pdf-paper-canvas d-none"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Hybrid PDF.js Preview: desktop pakai modal kertas putih, mobile (< 768px) tetap tab baru
    var previewModalEl = document.getElementById('modalPreviewSuratPdf');
    var previewTitle = document.getElementById('modalPreviewSuratPdfLabel');
    var previewOpenTab = document.getElementById('btnPreviewOpenTab');
    var previewDownload = document.getElementById('btnPreviewDownload');
    var previewPrint = document.getElementById('btnPreviewPrint');
    var currentPdfUrl = '';
    var pdfCanvas = document.getElementById('pdfPreviewCanvas');
    var pdfState = document.getElementById('pdfPreviewState');
    var pdfPageInfo = document.getElementById('pdfPageInfo');
    var pdfZoomInfo = document.getElementById('pdfZoomInfo');
    var btnPrevPage = document.getElementById('pdfPrevPage');
    var btnNextPage = document.getElementById('pdfNextPage');
    var btnZoomOut = document.getElementById('pdfZoomOut');
    var btnZoomIn = document.getElementById('pdfZoomIn');

    var pdfjsPromise = null;
    var currentPdfDoc = null;
    var currentPageNum = 1;
    var currentScale = 1.15;
    var currentRenderTask = null;

    function loadPdfJs() {
        if (window.pdfjsLib) return Promise.resolve(window.pdfjsLib);
        if (pdfjsPromise) return pdfjsPromise;
        pdfjsPromise = new Promise(function (resolve, reject) {
            var s = document.createElement('script');
            s.src = 'https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.min.js';
            s.crossOrigin = 'anonymous';
            s.onload = function () {
                if (window.pdfjsLib) {
                    window.pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.worker.min.js';
                    resolve(window.pdfjsLib);
                } else {
                    reject(new Error('PDF.js gagal dimuat'));
                }
            };
            s.onerror = function () {
                pdfjsPromise = null;
                reject(new Error('Gagal memuat pustaka PDF.js'));
            };
            document.head.appendChild(s);
        });
        return pdfjsPromise;
    }

    function updateControls() {
        var total = currentPdfDoc ? currentPdfDoc.numPages : 0;
        if (pdfPageInfo) pdfPageInfo.textContent = total > 0 ? (currentPageNum + ' / ' + total) : '- / -';
        if (pdfZoomInfo) pdfZoomInfo.textContent = Math.round((currentScale / 1.15) * 100) + '%';
        if (btnPrevPage) btnPrevPage.disabled = (currentPageNum <= 1);
        if (btnNextPage) btnNextPage.disabled = (total === 0 || currentPageNum >= total);
        if (btnZoomOut) btnZoomOut.disabled = (!currentPdfDoc || currentScale <= 0.7);
        if (btnZoomIn) btnZoomIn.disabled = (!currentPdfDoc || currentScale >= 2.3);
    }

    function renderPdfPage(num) {
        if (!currentPdfDoc || !pdfCanvas) return;
        if (currentRenderTask) {
            try { currentRenderTask.cancel(); } catch (e) {}
            currentRenderTask = null;
        }
        currentPdfDoc.getPage(num).then(function (page) {
            var dpr = Math.min(window.devicePixelRatio || 1, 2);
            var viewport = page.getViewport({ scale: currentScale });
            pdfCanvas.width = Math.floor(viewport.width * dpr);
            pdfCanvas.height = Math.floor(viewport.height * dpr);
            pdfCanvas.style.width = Math.floor(viewport.width) + 'px';
            pdfCanvas.style.height = Math.floor(viewport.height) + 'px';
            var ctx = pdfCanvas.getContext('2d');
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            if (pdfState) pdfState.classList.add('d-none');
            pdfCanvas.classList.remove('d-none');
            currentRenderTask = page.render({ canvasContext: ctx, viewport: viewport });
            return currentRenderTask.promise;
        }).then(function () {
            currentRenderTask = null;
            updateControls();
        }).catch(function (err) {
            if (err && err.name === 'RenderingCancelledException') return;
        });
        updateControls();
    }

    if (previewModalEl && pdfCanvas) {
        if (previewPrint) previewPrint.addEventListener('click', function () {
            if (!currentPdfUrl) return;
            var printFrame = document.getElementById('hiddenPdfPrintFrame');
            if (printFrame) printFrame.remove();
            printFrame = document.createElement('iframe');
            printFrame.id = 'hiddenPdfPrintFrame';
            printFrame.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;visibility:hidden;';
            printFrame.src = currentPdfUrl;
            printFrame.onload = function () {
                try {
                    printFrame.contentWindow.focus();
                    printFrame.contentWindow.print();
                } catch (err) {
                    window.open(currentPdfUrl, '_blank', 'noopener');
                }
            };
            document.body.appendChild(printFrame);
        });
        if (btnPrevPage) btnPrevPage.addEventListener('click', function () {
            if (currentPdfDoc && currentPageNum > 1) {
                currentPageNum--;
                renderPdfPage(currentPageNum);
            }
        });
        if (btnNextPage) btnNextPage.addEventListener('click', function () {
            if (currentPdfDoc && currentPageNum < currentPdfDoc.numPages) {
                currentPageNum++;
                renderPdfPage(currentPageNum);
            }
        });
        if (btnZoomOut) btnZoomOut.addEventListener('click', function () {
            if (currentPdfDoc && currentScale > 0.7) {
                currentScale = Math.max(0.7, +(currentScale - 0.2).toFixed(2));
                renderPdfPage(currentPageNum);
            }
        });
        if (btnZoomIn) btnZoomIn.addEventListener('click', function () {
            if (currentPdfDoc && currentScale < 2.3) {
                currentScale = Math.min(2.3, +(currentScale + 0.2).toFixed(2));
                renderPdfPage(currentPageNum);
            }
        });

        previewModalEl.addEventListener('hidden.bs.modal', function () {
            if (currentRenderTask) {
                try { currentRenderTask.cancel(); } catch (e) {}
                currentRenderTask = null;
            }
            if (currentPdfDoc) {
                try { currentPdfDoc.destroy(); } catch (e) {}
                currentPdfDoc = null;
            }
            pdfCanvas.classList.add('d-none');
            var ctx = pdfCanvas.getContext('2d');
            if (ctx) ctx.clearRect(0, 0, pdfCanvas.width, pdfCanvas.height);
            updateControls();
        });

        document.addEventListener('click', function (e) {
            var trigger = e.target.closest('.js-preview-surat');
            if (!trigger) return;
            if (window.innerWidth < 768 || e.ctrlKey || e.metaKey || e.shiftKey || e.button !== 0) {
                return;
            }
            e.preventDefault();
            var pdfUrl = trigger.getAttribute('data-pdf-url') || trigger.getAttribute('href') || '';
            var dlUrl = trigger.getAttribute('data-download-url') || pdfUrl;
            var docTitle = trigger.getAttribute('data-title') || 'Pratinjau Surat Pengantar';
            currentPdfUrl = pdfUrl;
            if (previewTitle) previewTitle.textContent = docTitle;
            if (previewOpenTab) previewOpenTab.href = pdfUrl;
            if (previewDownload) previewDownload.href = dlUrl;

            currentPageNum = 1;
            currentScale = 1.15;
            pdfCanvas.classList.add('d-none');
            if (pdfState) {
                pdfState.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Memuat pratinjau PDF...';
                pdfState.classList.remove('d-none');
            }
            updateControls();

            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                bootstrap.Modal.getOrCreateInstance(previewModalEl).show();
            }

            loadPdfJs().then(function (pdfjs) {
                return pdfjs.getDocument({ url: pdfUrl, withCredentials: true }).promise;
            }).then(function (doc) {
                currentPdfDoc = doc;
                renderPdfPage(1);
            }).catch(function () {
                if (pdfState) {
                    pdfState.innerHTML = '<div class="mb-2">Gagal menampilkan pratinjau PDF.</div>'
                        + '<a href="' + pdfUrl.replace(/"/g, '&quot;') + '" target="_blank" rel="noopener" class="ds-btn-ghost">Buka di Tab Baru</a>';
                    pdfState.classList.remove('d-none');
                }
            });
        });
    }
    // Admin & LO: Filter Monitoring Surat OPD
    var searchOpd = document.getElementById('searchSuratOpd');
    var filterStatus = document.getElementById('filterStatusSuratOpd');
    var tblMonitoring = document.getElementById('tableMonitoringSuratOpd');
    if (tblMonitoring && (searchOpd || filterStatus)) {
        var noResultRow = document.getElementById('noResultSuratRow');
        var applyMonitoringFilter = function () {
            var q = searchOpd ? searchOpd.value.trim().toLowerCase() : '';
            var st = filterStatus ? filterStatus.value : 'all';
            var num = 1;
            var visibleCount = 0;
            tblMonitoring.querySelectorAll('tbody tr[data-status]').forEach(function (tr) {
                var rowStatus = tr.getAttribute('data-status') || '';
                var rowNama = tr.getAttribute('data-nama') || '';
                var matchStatus = (st === 'all') || (rowStatus === st);
                var matchText = (q === '') || rowNama.indexOf(q) !== -1;
                var show = matchStatus && matchText;
                tr.style.display = show ? '' : 'none';
                if (show) {
                    var noCell = tr.querySelector('.ds-row-no');
                    if (noCell) noCell.textContent = num++;
                    visibleCount++;
                }
            });
            if (noResultRow) {
                noResultRow.classList.toggle('d-none', visibleCount > 0);
            }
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

    // Admin: validasi .docx & loading state saat simpan pengaturan
    var fileTemplateDocx = document.getElementById('fileTemplateDocx');
    var fileTemplateErr = document.getElementById('fileTemplateDocxError');
    var formPengaturan = document.getElementById('formPengaturanTemplate');
    var btnSimpanPengaturan = document.getElementById('btnSimpanPengaturanTemplate');
    if (formPengaturan) {
        var validateTemplateDocx = function () {
            if (!fileTemplateDocx || !fileTemplateErr) return true;
            var f = fileTemplateDocx.files && fileTemplateDocx.files[0];
            if (!f) {
                fileTemplateErr.classList.add('d-none');
                return true;
            }
            if (!f.name.toLowerCase().endsWith('.docx')) {
                fileTemplateErr.textContent = 'File template harus berformat Word (.docx).';
                fileTemplateErr.classList.remove('d-none');
                return false;
            }
            if (f.size > 5242880) {
                fileTemplateErr.textContent = 'Ukuran file melebihi batas maksimal 5 MB (' + (f.size / 1048576).toFixed(2) + ' MB).';
                fileTemplateErr.classList.remove('d-none');
                return false;
            }
            fileTemplateErr.classList.add('d-none');
            return true;
        };
        if (fileTemplateDocx) fileTemplateDocx.addEventListener('change', validateTemplateDocx);
        formPengaturan.addEventListener('submit', function (e) {
            if (!validateTemplateDocx()) {
                e.preventDefault();
                return;
            }
            if (btnSimpanPengaturan) {
                btnSimpanPengaturan.disabled = true;
                btnSimpanPengaturan.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Menyimpan...';
            }
        });
    }

    // Walidata: search tabel di bawah
    var waliSearchTbl = document.getElementById('waliSearchTbl');
    var waliTblPreview = document.getElementById('waliTblPreview');
    var waliNoResult = document.getElementById('waliNoResultRow');
    if (waliSearchTbl && waliTblPreview) {
        waliSearchTbl.addEventListener('input', function () {
            var q = waliSearchTbl.value.trim().toLowerCase();
            var num = 1;
            var visibleCount = 0;
            waliTblPreview.querySelectorAll('tbody tr[data-tbl]').forEach(function (tr) {
                var blob = tr.getAttribute('data-tbl') || '';
                var show = (q === '' || blob.indexOf(q) !== -1);
                tr.style.display = show ? '' : 'none';
                if (show) {
                    var noCell = tr.querySelector('.wali-row-no');
                    if (noCell) noCell.textContent = (num++) + '.';
                    visibleCount++;
                }
            });
            if (waliNoResult) {
                waliNoResult.classList.toggle('d-none', visibleCount > 0);
            }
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
