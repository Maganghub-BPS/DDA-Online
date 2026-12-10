<?php
	if(segment_safe(3) == null) {
		$tab = 1;
	} else {
		$tab = segment_safe(3);
	}
?>

<style>
    /* Pastikan flexbox container luar tidak mengompres kartu Pemeriksaan Tabel DDA */
    .main-content {
        min-height: auto !important;
        padding-bottom: 12px !important;
    }
    .content-body {
        min-height: auto !important;
        flex: 1 0 auto !important;
    }
    #mainDdaPeriksaCard {
        height: auto !important;
        max-height: calc(100vh - 82px) !important;
        min-height: 0 !important;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        flex-shrink: 0 !important;
    }

    #tableTabelPeriksa thead th { 
        font-size: 0.75rem; 
        text-transform: uppercase; 
        letter-spacing: 0.04em;
        background-color: #f8fafc !important; 
        color: #475569; 
        font-weight: 700; 
        border-top: none;
        padding: 10px 14px;
        position: sticky;
        top: 0;
        z-index: 10;
        box-shadow: inset 0 -2px 0 #e2e8f0;
        vertical-align: middle;
    }
    /* Kontainer scroll internal agar scrollbar ada di dalam dan header tetap terlihat */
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
    .tabel-pemeriksaan-container { overflow-x: auto; }
    .tabel-judul-cell { min-width: 320px; white-space: normal !important; }
    .tabel-judul-link { font-size: 0.92rem !important; font-weight: 600; line-height: 1.4 !important; }
    .status-badge { font-size: 0.72rem !important; font-weight: 700; padding: 3px 10px !important; border-radius: 50rem; }
    .btn-action-sm { padding: 4px 10px !important; font-size: 0.75rem !important; font-weight: 600; border-radius: 6px; }
    .status-container { display: flex; flex-direction: column; gap: 4px; }
    .note-text { font-size: 0.78rem !important; color: #64748b; line-height: 1.35 !important; }
    .table-hover tbody tr:hover { background-color: rgba(255, 109, 31, 0.03); transition: background-color 0.2s ease; }
    .tabel-periksa-row td { padding: 0.85rem 1rem !important; border-bottom: 1px solid #f1f3f5; }
    .action-group { margin-top: 6px !important; display: flex; align-items: center; gap: 6px; }
    .catatan-preview-box { padding: 6px 10px !important; font-size: 0.75rem !important; line-height: 1.35 !important; }
    .hover-primary:hover { color: #FF6D1F !important; }
    .badge { letter-spacing: 0.02em; }
    .form-check-input.publish-switch {
        transition: background-color 0.25s ease, border-color 0.25s ease, transform 0.15s ease;
    }
    .form-check-input.publish-switch:checked {
        background-color: #10b981 !important;
        border-color: #10b981 !important;
    }
    .form-check-input.publish-switch:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 0.25rem rgba(16, 185, 129, 0.2);
    }
    .filter-publish-btn {
        transition: all 0.2s ease;
    }
    .filter-publish-btn.active {
        background-color: #ffffff !important;
        color: #0f172a !important;
        box-shadow: 0 2px 5px rgba(0,0,0,0.08) !important;
    }
    .btn-soft-navy {
        background-color: rgba(21, 70, 121, 0.08);
        color: #154679;
        border: 1px solid rgba(21, 70, 121, 0.2);
        border-radius: 10px;
        padding: 8px 16px;
        font-size: 0.82rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }
    .btn-soft-navy:hover,
    .btn-soft-navy:focus-visible {
        background-color: #154679;
        border-color: #154679;
        color: #ffffff;
    }
    /* Branded Select (Tema AKSARA) */
    .aksara-select,
    .aksara-select::picker(select) {
        appearance: base-select;
    }
    .aksara-select {
        height: 34px;
        min-width: 108px;
        padding: 0 12px;
        border-radius: 8px;
        background-color: #f8fafc;
        background-image: none;
        border: 1px solid #e2e8f0;
        font-size: 0.8rem;
        font-weight: 600;
        color: #0f172a;
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        cursor: pointer;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
    }
    .aksara-select:hover {
        background-color: #ffffff;
        border-color: #cbd5e1;
    }
    .aksara-select:focus-visible,
    .aksara-select:open {
        outline: none;
        background-color: #ffffff;
        border-color: #154679;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.12);
    }
    .aksara-select::picker-icon {
        color: #64748b;
        font-size: 0.72rem;
        transition: transform 0.2s ease, color 0.2s ease;
    }
    .aksara-select:open::picker-icon {
        transform: rotate(180deg);
        color: #154679;
    }
    .aksara-select::picker(select) {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 4px;
        margin-top: 4px;
        min-width: anchor-size(width);
        box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.16);
    }
    .aksara-select option {
        padding: 6px 10px;
        border-radius: 7px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #334155;
        gap: 10px;
        cursor: pointer;
        transition: background-color 0.12s ease, color 0.12s ease;
    }
    .aksara-select option:hover,
    .aksara-select option:focus-visible {
        background-color: #f1f5f9;
        color: #154679;
    }
    .aksara-select option:checked {
        background-color: rgba(21, 70, 121, 0.08);
        color: #154679;
        font-weight: 700;
    }
    .aksara-select option::checkmark {
        color: #154679;
        order: 1;
        margin-left: auto;
        font-size: 0.76rem;
    }
    .toast-container-custom {
        position: fixed;
        bottom: 24px;
        right: 24px;
        z-index: 99999;
    }
    /* Minimalist Tooltip for Locked Switch */
    .tooltip.tooltip-publish-lock.show {
        opacity: 1 !important;
    }
    .tooltip-publish-lock .tooltip-inner {
        max-width: 320px !important;
        padding: 5px 11px !important;
        color: #ffffff !important;
        background: #1e293b !important;
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        border-radius: 6px !important;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.25) !important;
        font-size: 11px !important;
        font-weight: 500 !important;
        white-space: nowrap !important;
        text-align: center !important;
        letter-spacing: 0.01em !important;
    }
    .tooltip-publish-lock.bs-tooltip-top .tooltip-arrow::before,
    .tooltip-publish-lock.bs-tooltip-auto[data-popper-placement^="top"] .tooltip-arrow::before {
        border-top-color: #1e293b !important;
    }
    .tooltip-publish-lock.bs-tooltip-bottom .tooltip-arrow::before,
    .tooltip-publish-lock.bs-tooltip-auto[data-popper-placement^="bottom"] .tooltip-arrow::before {
        border-bottom-color: #1e293b !important;
    }
    .tooltip-publish-lock.bs-tooltip-start .tooltip-arrow::before,
    .tooltip-publish-lock.bs-tooltip-auto[data-popper-placement^="left"] .tooltip-arrow::before {
        border-left-color: #1e293b !important;
    }
    .tooltip-publish-lock.bs-tooltip-end .tooltip-arrow::before,
    .tooltip-publish-lock.bs-tooltip-auto[data-popper-placement^="right"] .tooltip-arrow::before {
        border-right-color: #1e293b !important;
    }
    @media (max-width: 991.98px) { .tabel-judul-cell { min-width: 260px; } }
    @media (max-width: 575.98px) {
        .filter-search-container { flex-wrap: wrap !important; width: 100%; }
        .filter-search-container .input-group { width: 100% !important; }
    }
</style>

<div class="card border-0 shadow-sm border-radius-2xl mb-0" id="mainDdaPeriksaCard" style="height: auto; max-height: calc(100vh - 82px); display: flex; flex-direction: column; overflow: hidden; flex-shrink: 0;">
    <!-- Header Toolbar: Tombol Kembali, Judul, Filter Publish Pills & Search Input -->
    <div class="card-header pb-2 pt-3 px-4 bg-white border-0 flex-shrink-0">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <?php
                $is_bps_user = (session()->get('admin_unitkerja') == 'bps') || (!empty($is_bps));
                $back_url = base_url('admin/dda');
                $periksaRoleKey = function_exists('current_user_role') ? current_user_role() : '';
                $periksaTitle = 'Pemeriksaan Tabel DDA';
                if ($periksaRoleKey === 'walidata_vertikal') {
                    $periksaTitle = 'Input Data';
                } elseif ($periksaRoleKey === 'walidata_opd') {
                    $periksaTitle = 'Lihat Data';
                }
            ?>
            <div class="d-flex align-items-center">
                <?php if ($is_bps_user): ?>
                    <a href="<?= $back_url; ?>" class="btn btn-sm btn-light border-0 me-3 shadow-none bg-light-subtle d-inline-flex align-items-center justify-content-center" style="border-radius: 8px; width: 34px; height: 34px;" title="Kembali"><i class="bi bi-arrow-left"></i></a>
                <?php endif; ?>
                <div>
                    <h5 class="fw-bold mb-0 text-dark" style="letter-spacing: -0.02em; font-size: var(--fs-lg);">
                        <?= esc($periksaTitle); ?>
                    </h5>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 flex-nowrap filter-search-container">
                <?php if (can('input_dda_publish')): ?>
                    <!-- Filter Publish Pill Buttons -->
                    <div class="btn-group btn-group-sm bg-light p-1 rounded-3 flex-shrink-0 d-inline-flex align-items-center" role="group" id="filterPublishGroup" style="border: 1px solid #e9ecef; height: 34px;">
                        <button type="button" class="btn btn-sm active fw-semibold filter-publish-btn h-100 d-inline-flex align-items-center" data-filter="all" style="border-radius: 6px; font-size: 0.75rem; padding: 0 0.75rem;">
                            Semua
                        </button>
                        <button type="button" class="btn btn-sm text-secondary fw-semibold filter-publish-btn h-100 d-inline-flex align-items-center" data-filter="published" style="border-radius: 6px; font-size: 0.75rem; padding: 0 0.75rem;">
                            <i class="bi bi-eye-fill text-success me-1"></i> Publik
                        </button>
                        <button type="button" class="btn btn-sm text-secondary fw-semibold filter-publish-btn h-100 d-inline-flex align-items-center" data-filter="draft" style="border-radius: 6px; font-size: 0.75rem; padding: 0 0.75rem;">
                            <i class="bi bi-eye-slash-fill text-secondary me-1"></i> Draft
                        </button>
                    </div>
                <?php endif; ?>

                <!-- Filter No. Tabel (Tampil di Semua Role) -->
                <select id="filterNoTabel" class="aksara-select flex-shrink-0" aria-label="Filter No. Tabel">
                    <button type="button"><selectedcontent></selectedcontent></button>
                    <option value="aktif" selected>Aktif</option>
                    <option value="all">Semua</option>
                </select>

                <!-- Search Input -->
                <div class="input-group input-group-sm flex-nowrap flex-shrink-0" style="width: 230px; height: 34px;">
                    <span class="input-group-text bg-light border-0 text-muted px-2.5" style="border-radius: 8px 0 0 8px; font-size: 0.8rem;"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control bg-light border-0 ps-0 pe-2" id="searchTabelPeriksa" placeholder="Cari judul tabel..." autocomplete="off" style="border-radius: 0 8px 8px 0; font-size: 0.8rem; height: 34px;">
                </div>
            </div>
        </div>
    </div>

    <hr class="horizontal dark my-0 flex-shrink-0">

    <!-- Body: Table Container with Internal Scroll -->
    <div class="card-body p-0 flex-grow-1 d-flex flex-column" style="min-height: 0; overflow: hidden;">
        <div class="table-responsive table-scroll-container flex-grow-1" style="height: auto; min-height: 0; overflow-y: auto; overflow-x: auto;">
            <table class="table table-hover align-middle mb-0" id="tableTabelPeriksa">
                <thead>
                    <tr>
                        <th width="4%" class="text-center">#</th>
                        <th width="<?= can('input_dda_publish') ? '40%' : '48%'; ?>">Informasi Tabel</th>
                        <th width="<?= can('input_dda_publish') ? '21%' : '24%'; ?>">Status Pengisian</th>
                        <th width="<?= can('input_dda_publish') ? '21%' : '24%'; ?>">Status Verifikasi</th>
                        <?php if (can('input_dda_publish')): ?>
                            <th width="14%" class="text-center">Status Tampil</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (empty($data)) {
                        echo "<tr><td colspan='" . (can('input_dda_publish') ? 5 : 4) . "' class='text-center py-5 text-muted'><i class='bi bi-info-circle me-2 d-block mb-3 display-6 opacity-25'></i>Tabel tidak ditemukan</td></tr>";
                    } else {
                        $no = (isset($offset) ? $offset : 0) + 1;
                        foreach ($data as $b) {
                            $thPeriodeDda = $b->periode_id ?? $b->periode ?? (!empty($b->tahun) ? (int)$b->tahun - 1 : ((int)$ta - 1));
                            $judul_bersih = preg_replace("/\r|\n/", " ", (!empty($b->no_tabel) ? $b->no_tabel . " " : "") . format_judul_tabel($b->judul_ind, (string)$thPeriodeDda));
                            $is_dynamic = !empty($b->is_dynamic);
                            $is_portal = (stripos($b->link_tabel, 'portal') !== false || 
                                          stripos($b->link_tabel, 'satudata') !== false || 
                                          (isset($b->id_api) && !empty($b->id_api)));
                            $is_published = ((int)($b->is_publish ?? 0) === 1);
                            $has_real_link = !empty(trim($b->link_tabel ?? ''));
                            $has_link = $has_real_link || $is_dynamic;
                            $is_sheet = $has_real_link && (stripos($b->link_tabel, 'docs.google.com') !== false || stripos($b->link_tabel, 'spreadsheet') !== false);
                            $has_no_tabel = !empty(trim((string)($b->no_tabel ?? '')));
                    ?>
                    <tr class="tabel-periksa-row" id="row-<?php echo $b->id; ?>" data-published="<?= $is_published ? '1' : '0' ?>" data-has-link="<?= $has_link ? '1' : '0' ?>" data-has-no="<?= $has_no_tabel ? '1' : '0' ?>">
                        <td class="text-center text-muted fw-bold row-no" style="font-size: 0.78rem;"><?php echo $no++; ?></td>
                        <td class="tabel-judul-cell">
                            <?php 
                            if ($is_dynamic) {
                                $thTargetView = !empty($thPeriodeDda) ? $thPeriodeDda : (!empty($ta) ? ((int)$ta - 1) : (date('Y') - 1));
                                $tabel_url = base_url('admin/view_tabel_dinamis/' . $b->id) . '?tahun=' . $thTargetView;
                                $link_title = "Klik untuk membuka dan mengisi tabel dinamis";
                            } elseif ($is_portal) {
                                $tabel_url = $b->link_tabel;
                                if (stripos($tabel_url, 'http') !== 0 && !empty($tabel_url)) {
                                    $clean_tabel = preg_replace('#^/?(index\.php/)?#', '', $tabel_url);
                                    $tabel_url = base_url($clean_tabel);
                                }
                                if (!empty($b->id) && (stripos($tabel_url, 'portal') !== false || stripos($tabel_url, 'satudata') !== false)) {
                                    $tabel_url .= (strpos($tabel_url, '?') !== false ? '&' : '?') . 'table_id=' . $b->id;
                                }
                                $link_title = "Klik untuk membuka dan memeriksa data portal";
                            } elseif ($has_real_link) {
                                $tabel_url = $b->link_tabel;
                                if (stripos($tabel_url, 'http') !== 0 && !empty($tabel_url)) {
                                    $clean_tabel = preg_replace('#^/?(index\.php/)?#', '', $tabel_url);
                                    $tabel_url = base_url($clean_tabel);
                                }
                                $link_title = "Klik untuk membuka tautan tabel";
                            } else {
                                if ($is_bps_user) {
                                    $tabel_url = base_url('admin/master_tabel/edt/' . $b->id);
                                    $link_title = "Tabel belum dikonfigurasi. Klik untuk mengatur sumber data di Master Tabel";
                                } else {
                                    $tabel_url = "javascript:void(0);";
                                    $link_title = "Sumber data tabel ini belum dikonfigurasi oleh Admin BPS";
                                }
                            }
                            ?>
                            <div class="d-flex flex-column gap-1">
                                <a href="<?php echo $tabel_url; ?>" class="text-decoration-none fw-bold text-dark hover-primary tabel-judul-link" title="<?php echo esc($link_title); ?>">
                                    <?php echo htmlspecialchars($judul_bersih); ?>
                                </a>
                                <div class="d-flex align-items-center gap-1 mt-1 flex-wrap">
                                    <?php if($is_dynamic): ?>
                                        <a href="<?php echo $tabel_url; ?>" 
                                           class="badge text-white border-0 text-decoration-none shadow-xs d-inline-flex align-items-center" 
                                           style="background: linear-gradient(135deg, #4f46e5, #7c3aed); font-size: 10px; font-weight: 600; padding: 3px 8px; border-radius: 6px; transition: all 0.2s ease;"
                                           title="Buka Viewer Tabel Dinamis">
                                            <i class="bi bi-boxes me-1"></i> TABEL DINAMIS
                                        </a>
                                    <?php elseif($is_portal): ?>
                                        <a href="<?php echo $tabel_url; ?>" 
                                           class="badge bg-info-subtle text-info border-0 text-decoration-none d-inline-flex align-items-center" 
                                           style="font-size: 10px; font-weight: 600; padding: 3px 8px; border-radius: 6px;"
                                           title="Buka Data Portal">
                                            <i class="bi bi-cloud-check-fill me-1"></i> PORTAL DATA
                                        </a>
                                    <?php elseif($has_real_link): ?>
                                        <a href="<?php echo $tabel_url; ?>" 
                                           target="_blank"
                                           class="badge bg-success-subtle text-success border-0 text-decoration-none d-inline-flex align-items-center" 
                                           style="font-size: 10px; font-weight: 600; padding: 3px 8px; border-radius: 6px;"
                                           title="Buka Tautan Tabel">
                                            <i class="bi <?= $is_sheet ? 'bi-file-spreadsheet' : 'bi-link-45deg'; ?> me-1"></i> <?= $is_sheet ? 'GOOGLE SHEET' : 'LINK EKSTERNAL'; ?>
                                        </a>
                                    <?php else: ?>
                                        <?php if ($is_bps_user): ?>
                                            <a href="<?php echo $tabel_url; ?>" 
                                               class="badge bg-secondary-subtle text-secondary border border-secondary-subtle text-decoration-none d-inline-flex align-items-center" 
                                               style="font-size: 10px; font-weight: 600; padding: 3px 8px; border-radius: 6px;"
                                               title="Klik untuk mengatur sumber data di Master Tabel">
                                                <i class="bi bi-gear me-1"></i> BELUM DIKONFIGURASI
                                            </a>
                                        <?php else: ?>
                                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle d-inline-flex align-items-center" 
                                                  style="font-size: 10px; font-weight: 600; padding: 3px 8px; border-radius: 6px;"
                                                  title="Sumber data tabel ini belum dikonfigurasi oleh Admin BPS">
                                                <i class="bi bi-gear me-1"></i> BELUM DIKONFIGURASI
                                            </span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    <a href="#" 
                                       class="badge bg-secondary-subtle text-secondary border border-secondary-subtle text-decoration-none shadow-xs d-inline-flex align-items-center btn-kondef-modal" 
                                       data-id="<?= (int)$b->id; ?>"
                                       data-judul="<?= esc($judul_bersih, 'attr'); ?>"
                                       data-kondef="<?= esc($b->kondef ?? '', 'attr'); ?>"
                                       style="font-size: 10px; font-weight: 600; padding: 3px 8px; border-radius: 6px;" 
                                       title="Lihat Konsep & Definisi">
                                        <i class="bi bi-info-circle me-1"></i> KONDEF
                                    </a>
                                </div>
                            </div>
                        </td>
                        
                        <!-- STATUS PENGISIAN -->
                        <td>
                            <div class="status-container">
                                <?php 
                                $is_dynamic_uploaded = ($is_dynamic && !empty($b->catatan_periksa) && preg_match('/Diunggah(?:\s+via\s+Excel)?\s+oleh\s+(.+?)\s+pada\s+([^\r\n]+)/iu', $b->catatan_periksa, $m));
                                $is_sudah_diisi = ((int)($b->is_periksa ?? 0) === 1);
                                ?>
                                <?php if($is_sudah_diisi): ?>
                                    <span class="badge bg-success-subtle text-success border-0 align-self-start status-badge">
                                        <i class="bi bi-check-circle-fill me-1"></i> SUDAH DIISI
                                    </span>
                                    <div class="note-text">
                                        <?php if($is_portal): ?>
                                            Tersinkronisasi otomatis dengan Portal Data
                                        <?php elseif($is_dynamic && $is_dynamic_uploaded): ?>
                                            <?php
                                             $uploader = trim($m[1]);
                                             $waktu    = trim($m[2]);
                                            ?>
                                            <div class="text-dark fw-semibold" style="font-size: 0.78rem; line-height: 1.35;">
                                                <i class="bi bi-file-earmark-excel-fill text-success me-1"></i>Diunggah oleh <?= htmlspecialchars($uploader); ?>
                                            </div>
                                            <div class="text-muted mt-0.5" style="font-size: 0.72rem;">
                                                <i class="bi bi-clock me-1 text-secondary"></i>pada <?= htmlspecialchars($waktu); ?><?= (!str_ends_with($waktu, 'WIB') ? ' WIB' : ''); ?>
                                            </div>
                                        <?php else: ?>
                                            <?php echo (!empty($b->catatan_periksa) && $b->catatan_periksa != '-') ? htmlspecialchars($b->catatan_periksa) : ($is_dynamic ? 'Data telah terisi di sistem' : 'Diinput melalui sheet manual'); ?>
                                        <?php endif; ?>
                                    </div>
                                    <?php if($is_dynamic): ?>
                                        <?php if ($is_bps_user): ?>
                                            <div class="action-group d-flex align-items-center gap-1 flex-wrap mt-2">
                                                <button type="button" class="btn btn-action-sm btn-catatan-admin shadow-none d-inline-flex align-items-center gap-1" 
                                                        style="background: #fffbeb; color: #b45309; border: 1px solid #fde68a; border-radius: 8px; font-weight: 600;"
                                                        data-id="<?php echo $b->id; ?>" 
                                                        data-judul="<?php echo htmlspecialchars($judul_bersih, ENT_QUOTES); ?>"
                                                        data-catatan="<?php echo htmlspecialchars($b->catatan ?? '', ENT_QUOTES); ?>"
                                                        title="Tambahkan atau Ubah Catatan untuk Walidata">
                                                    <i class="bi bi-chat-square-text me-1"></i> <?php echo (!empty($b->catatan) && $b->catatan != '-') ? 'Ubah Catatan' : 'Tambah Catatan'; ?>
                                                </button>
                                            </div>
                                        <?php else: ?>
                                            <?php if (!empty($b->catatan) && $b->catatan != '-'): ?>
                                                <div class="action-group mt-1">
                                                    <button type="button" class="btn btn-action-sm btn-lihat-catatan shadow-none d-inline-flex align-items-center gap-1"
                                                            style="background: #fffbeb; color: #b45309; border: 1px solid #fde68a; border-radius: 8px; font-weight: 600;"
                                                            data-judul="<?= esc($judul_bersih, 'attr'); ?>"
                                                            data-label="Catatan"
                                                            data-catatan="<?= esc($b->catatan, 'attr'); ?>">
                                                        <i class="bi bi-chat-left-text"></i> Lihat Catatan
                                                    </button>
                                                </div>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    <?php elseif(!$is_portal && $is_bps_user): ?>
                                        <div class="action-group">
                                            <a href="<?php echo base_url(); ?>admin/batal_isi/<?php echo $b->id; ?>" 
                                               class="btn btn-action-sm btn-outline-danger border-0 bg-danger-subtle text-danger btn-batal-isi" 
                                               data-judul="<?php echo htmlspecialchars($judul_bersih, ENT_QUOTES); ?>"
                                               title="Batalkan Status">
                                                <i class="bi bi-arrow-counterclockwise me-1"></i> Batal
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger border-0 align-self-start status-badge">
                                        <i class="bi bi-dash-circle-fill me-1"></i> BELUM DIISI
                                    </span>
                                    <?php if($is_portal): ?>
                                        <div class="note-text text-danger mt-1" style="font-size: 0.73rem;">
                                            <i class="bi bi-exclamation-triangle-fill me-1"></i> Tahun data (<?= $thPeriodeDda; ?>) belum tersedia di Portal Data
                                            <?php if(!empty($b->tahun_tersedia)): ?>
                                                <div class="text-muted" style="font-size: 0.70rem;">(Tersedia: <?= htmlspecialchars($b->tahun_tersedia); ?>)</div>
                                            <?php endif; ?>
                                        </div>
                                    <?php elseif($is_dynamic): ?>
                                        <?php if ($is_bps_user): ?>
                                            <div class="action-group d-flex align-items-center gap-1 flex-wrap mt-1">
                                                <button type="button" class="btn btn-action-sm btn-catatan-admin shadow-none d-inline-flex align-items-center gap-1" 
                                                        style="background: #fffbeb; color: #b45309; border: 1px solid #fde68a; border-radius: 8px; font-weight: 600;"
                                                        data-id="<?php echo $b->id; ?>" 
                                                        data-judul="<?php echo htmlspecialchars($judul_bersih, ENT_QUOTES); ?>"
                                                        data-catatan="<?php echo htmlspecialchars($b->catatan ?? '', ENT_QUOTES); ?>"
                                                        title="Tambahkan atau Ubah Catatan untuk Walidata">
                                                    <i class="bi bi-chat-square-text me-1"></i> <?php echo (!empty($b->catatan) && $b->catatan != '-') ? 'Ubah Catatan' : 'Tambah Catatan'; ?>
                                                </button>
                                            </div>
                                        <?php endif; ?>
                                    <?php elseif(!$has_real_link): ?>
                                        <div class="note-text text-muted mt-1" style="font-size: 0.73rem;">
                                            <i class="bi bi-info-circle me-1"></i> Sumber data belum diatur
                                        </div>
                                        <?php if ($is_bps_user): ?>
                                            <div class="action-group d-flex align-items-center gap-1 flex-wrap mt-1">
                                                <a href="<?= base_url('admin/master_tabel/edt/' . $b->id); ?>"
                                                   class="btn btn-action-sm btn-outline-secondary border shadow-xs"
                                                   title="Atur format/sumber data di Master Tabel">
                                                    <i class="bi bi-gear me-1"></i> Konfigurasi Sumber
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <div class="action-group d-flex align-items-center gap-1 flex-wrap mt-1">
                                            <a href="javascript:;"
                                               class="btn btn-action-sm btn-warning text-white btn-isi-data shadow-sm"
                                               data-id="<?php echo $b->id; ?>"
                                               data-judul="<?php echo htmlspecialchars($judul_bersih, ENT_QUOTES); ?>"
                                               data-unit="<?php echo htmlspecialchars($b->id_unitkerja, ENT_QUOTES); ?>">
                                                <i class="bi bi-plus-circle me-1"></i> Update Status
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (!($is_bps_user && $is_dynamic) && !empty($b->catatan) && $b->catatan != '-'): ?>
                                        <div class="action-group mt-1">
                                            <button type="button" class="btn btn-action-sm btn-lihat-catatan shadow-none d-inline-flex align-items-center gap-1"
                                                    style="background: #fffbeb; color: #b45309; border: 1px solid #fde68a; border-radius: 8px; font-weight: 600;"
                                                    data-judul="<?= esc($judul_bersih, 'attr'); ?>"
                                                    data-label="<?= $is_bps_user ? 'Catatan untuk Walidata' : 'Catatan'; ?>"
                                                    data-catatan="<?= esc($b->catatan, 'attr'); ?>">
                                                <i class="bi bi-chat-left-text"></i> Lihat Catatan
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </td>

                        <!-- STATUS VERIFIKASI BPS -->
                        <td>
                            <div class="status-container">
                                <?php if ($b->is_confirm == '1'): ?>
                                    <span class="badge bg-primary-subtle text-primary border-0 align-self-start status-badge">
                                        <i class="bi bi-patch-check-fill me-1"></i> TERVERIFIKASI
                                    </span>
                                    <?php $hasVerifCatatan = (!empty($b->catatan) && trim((string)$b->catatan) !== '-' && trim((string)$b->catatan) !== ''); ?>
                                    <?php if ($hasVerifCatatan): ?>
                                        <div class="action-group mt-1">
                                            <button type="button" class="btn btn-action-sm btn-lihat-catatan shadow-none d-inline-flex align-items-center gap-1"
                                                    style="background: #fffbeb; color: #b45309; border: 1px solid #fde68a; border-radius: 8px; font-weight: 600;"
                                                    data-judul="<?= esc($judul_bersih, 'attr'); ?>"
                                                    data-label="Catatan Pemeriksaan"
                                                    data-catatan="<?= esc($b->catatan, 'attr'); ?>">
                                                <i class="bi bi-chat-left-text"></i> Lihat Catatan
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <div class="note-text text-muted" style="font-size: 0.72rem;">Tanpa catatan</div>
                                    <?php endif; ?>
                                    <?php if($is_bps_user): ?>
                                        <div class="action-group">
                                            <a href="<?php echo base_url(); ?>admin/batal_verif/<?php echo $b->id; ?><?php echo !empty($target_unitkerja) ? '?unitkerja=' . urlencode($target_unitkerja) : ''; ?>" 
                                               class="btn btn-action-sm btn-outline-danger border-0 bg-danger-subtle text-danger btn-batal-verif" 
                                               data-judul="<?php echo htmlspecialchars($judul_bersih, ENT_QUOTES); ?>"
                                               title="Batalkan Verifikasi">
                                                <i class="bi bi-arrow-counterclockwise me-1"></i> Batal Verif
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge bg-warning-subtle text-warning border-0 align-self-start status-badge">
                                        <i class="bi bi-clock-history me-1"></i> MENUNGGU CEK
                                    </span>
                                    <?php if($is_bps_user && !empty($is_sudah_diisi)): ?>
                                        <div class="action-group">
                                            <button class="btn btn-action-sm btn-info text-white konfirmasi_modal shadow-sm" id="<?php echo $b->id;?>">
                                                <i class="bi bi-shield-check me-1"></i> Verifikasi Data
                                            </button>
                                        </div>
                                    <?php elseif($is_bps_user): ?>
                                        <div class="note-text text-muted mt-1" style="font-size: 0.72rem;">
                                            <i class="bi bi-info-circle me-1"></i>Menunggu data diisi
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </td>

                    <?php if (can('input_dda_publish')): ?>
                        <!-- STATUS TAMPIL (PUBLISH SWITCH) -->
                        <?php
                            $user_lvl_sess = strtolower(trim(session()->get('admin_level') ?? ''));
                            $is_admin_or_super = in_array($user_lvl_sess, ['admin', 'super admin', 'superadmin']);
                            $is_filled = $is_sudah_diisi;
                            $is_verified = ($b->is_confirm == '1');
                            $is_eligible = ($has_link && $is_filled && $is_verified);

                            if (!$is_admin_or_super) {
                                $switch_disabled = true;
                                $switch_title = '<i class="bi bi-shield-x text-danger me-1"></i>Hanya Admin yang berwenang mengubah status publikasi';
                                $switch_cursor = 'not-allowed';
                            } elseif ($is_published) {
                                // Jika tabel saat ini sedang aktif (Publik), admin dapat mematikan ke Draft kapan saja (tanpa tooltip)
                                $switch_disabled = false;
                                $switch_title = '';
                                $switch_cursor = 'pointer';
                            } elseif ($is_eligible) {
                                // Jika Draft dan ketiga syarat terpenuhi, switch aktif (tanpa tooltip)
                                $switch_disabled = false;
                                $switch_title = '';
                                $switch_cursor = 'pointer';
                            } else {
                                // Jika Draft tapi belum memenuhi syarat, kunci switch dengan pesan ringkas
                                $switch_disabled = true;
                                $switch_cursor = 'not-allowed';
                                
                                if (!$is_filled && !$is_verified && !$has_link) {
                                    $reason_text = 'Tabel belum diisi & belum diverifikasi';
                                } elseif (!$is_filled && !$is_verified) {
                                    $reason_text = 'Belum diisi & belum diverifikasi';
                                } elseif (!$is_filled) {
                                    $reason_text = 'Data tabel belum diisi';
                                } elseif (!$is_verified) {
                                    $reason_text = 'Menunggu verifikasi BPS';
                                } elseif (!$has_link) {
                                    $reason_text = 'Link tabel belum tersedia';
                                } else {
                                    $reason_text = 'Syarat publikasi belum lengkap';
                                }

                                $switch_title = '<i class="bi bi-lock-fill text-warning me-1"></i> ' . $reason_text;
                            }
                        ?>
                        <td class="text-center" style="vertical-align: middle;">
                            <div class="d-flex flex-column align-items-center justify-content-center gap-1">
                                <?php if ($switch_disabled): ?>
                                    <div class="switch-wrapper d-inline-block" style="cursor: not-allowed;">
                                        <div class="form-check form-switch m-0" style="min-height: 22px; pointer-events: none;">
                                            <input class="form-check-input publish-switch" 
                                                   type="checkbox" 
                                                   role="switch" 
                                                   id="switch-pub-<?= $b->id ?>" 
                                                   data-id="<?= $b->id ?>"
                                                   <?= $is_published ? 'checked' : '' ?>
                                                   disabled
                                                   style="width: 2.6em; height: 1.35em; cursor: not-allowed;">
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="form-check form-switch m-0" style="min-height: 22px;">
                                        <input class="form-check-input publish-switch" 
                                               type="checkbox" 
                                               role="switch" 
                                               id="switch-pub-<?= $b->id ?>" 
                                               data-id="<?= $b->id ?>"
                                               <?= $is_published ? 'checked' : '' ?>
                                               style="width: 2.6em; height: 1.35em; cursor: pointer;">
                                    </div>
                                <?php endif; ?>
                                <div id="pub-status-label-<?= $b->id ?>" class="mt-1">
                                    <?php if (!$has_link): ?>
                                        <span class="badge bg-light text-muted border px-2 py-0.5" style="font-size: 10px; font-weight: 600;">
                                             <i class="bi bi-link-45deg me-0.5"></i> Tanpa Link
                                        </span>
                                    <?php elseif ($is_published): ?>
                                        <span class="badge bg-success-subtle text-success border-0 px-2 py-0.5" style="font-size: 10px; font-weight: 700;">
                                            <i class="bi bi-eye-fill me-0.5"></i> Publik
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-secondary border-0 px-2 py-0.5" style="font-size: 10px; font-weight: 700;">
                                            <i class="bi <?= $is_eligible ? 'bi-eye-slash-fill' : 'bi-lock-fill' ?> me-0.5"></i> Draft
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                    <?php endif; ?>
                    </tr>
                    <?php 
                        }
                    }
                    ?>
                    <tr class="no-result-row d-none" id="noResultRow">
                        <td colspan="<?= can('input_dda_publish') ? 5 : 4; ?>" class="text-center py-5" style="background: #fff !important;">
                            <i class="bi bi-funnel display-5 text-muted opacity-25 d-block mb-3"></i>
                            <div class="text-secondary fw-medium mb-2" id="noResultText">Tidak ada tabel yang sesuai dengan kata kunci Anda</div>
                            <button type="button" id="btnShowAllNoTabel" class="btn-soft-navy mt-1 d-none">
                                <i class="bi bi-eye"></i>
                                <span>Tampilkan Semua Tabel</span>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL FORM PENGISIAN -->
<div class="modal fade" id="ModalIsiData" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header border-0 bg-white pt-4 px-4 pb-0">
                <h5 class="modal-title fw-bold text-dark"><i class="bi bi-pencil-square me-2 text-warning"></i>Update Status Pengisian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo site_url('admin/act_update_isi'); ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body p-4">
                    <input type="hidden" name="id_tabel" id="id_tabel_modal">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark small mb-1">ID UNIT KERJA</label>
                        <input type="text" class="form-control bg-light border-0 py-2 px-3 fw-medium" id="asal_data_modal" readonly style="border-radius: 10px;">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark small mb-1">JUDUL TABEL</label>
                        <textarea class="form-control bg-light border-0 py-2 px-3 fw-medium" id="judul_tabel_modal" readonly rows="3" style="border-radius: 10px; resize: none;"></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold text-dark small mb-1">CATATAN PENGISIAN</label>
                        <textarea name="catatan_periksa" class="form-control border-1 py-2 px-3" rows="3" placeholder="Misal: Sudah diupdate melalui sheet manual atau script sinkronisasi..." style="border-radius: 10px;"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light px-4 py-2 border-0 fw-bold text-muted" data-bs-dismiss="modal" style="border-radius: 10px;">Batal</button>
                    <button type="submit" class="btn btn-warning px-4 py-2 text-white fw-bold shadow-sm" style="border-radius: 10px; background: linear-gradient(45deg, #FF6D1F, #ff8c42); border: none;">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Status
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Verifikasi -->
<div class="modal fade" id="ModalKonfirmasi" tabindex="-1" aria-hidden="true"></div>

<!-- Modal Lihat Catatan (Read-Only) -->
<div class="modal fade" id="ModalLihatCatatan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header bg-white border-bottom py-3 px-4">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background-color: #fff8e1; color: #b45309;">
                        <i class="bi bi-chat-left-quote-fill"></i>
                    </div>
                    <h6 class="modal-title fw-bold text-dark mb-0" id="lihatCatatanTitle">Catatan</h6>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold text-dark text-xs mb-1">Judul Tabel</label>
                    <div class="p-2 px-3 bg-light rounded-3 text-dark fw-semibold text-xs" id="lihatCatatanJudul">-</div>
                </div>
                <div>
                    <label class="form-label fw-semibold text-dark text-xs mb-1">Isi Catatan</label>
                    <div class="p-3 rounded-3 border-start border-3 border-warning text-dark text-xs" id="lihatCatatanIsi" style="background: #fff8e1; white-space: pre-wrap; max-height: 280px; overflow-y: auto;"></div>
                </div>
            </div>
            <div class="modal-footer bg-white border-top px-4 py-2">
                <button type="button" class="btn btn-light btn-sm border text-secondary px-3 mb-0 shadow-none" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konsep & Definisi (KONDEF) -->
<div class="modal fade" id="ModalKondef" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header bg-white border-bottom py-3 px-4">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-3 d-flex align-items-center justify-content-center text-white" style="width: 34px; height: 34px; background-color: #154679;">
                        <i class="bi bi-info-circle"></i>
                    </div>
                    <h6 class="modal-title fw-bold text-dark mb-0">Konsep &amp; Definisi</h6>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('index.php/admin/dda/kondef_update'); ?>" method="post">
                <?= csrf_field(); ?>
                <input type="hidden" name="idp" id="kondef_modal_idp" value="">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark text-xs mb-1">Judul Tabel</label>
                        <div class="p-2 px-3 bg-light rounded-3 text-dark fw-semibold text-xs" id="kondef_modal_judul">-</div>
                    </div>
                    <div>
                        <label class="form-label fw-semibold text-dark text-xs mb-1">Konsep &amp; Definisi</label>
                        <textarea name="kondef" id="kondef_modal_text" class="form-control form-control-sm" rows="6" <?= !can('input_dda_input') ? 'readonly' : ''; ?> style="border-radius: 10px;"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-white border-top px-4 py-2 justify-content-between">
                    <button type="button" class="btn btn-light btn-sm border text-secondary px-3 mb-0 shadow-none" data-bs-dismiss="modal">Tutup</button>
                    <?php if (can('input_dda_input')): ?>
                        <button type="submit" class="btn btn-primary btn-sm px-4 mb-0 shadow-none fw-semibold" style="background-color: #154679; border-color: #154679; border-radius: 8px;">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Kondef
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Catatan Admin/LO untuk Walidata -->
<div class="modal fade" id="ModalCatatanAdmin" tabindex="-1" aria-labelledby="modalCatatanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header bg-white border-bottom py-3 px-4">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background-color: #fff8e1; color: #b45309;">
                        <i class="bi bi-chat-square-text-fill"></i>
                    </div>
                    <h6 class="modal-title fw-bold text-dark mb-0" id="modalCatatanLabel">Catatan untuk Walidata</h6>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formCatatanAdmin">
                <input type="hidden" name="id" id="catatan_admin_id" value="">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark text-xs mb-1">Judul Tabel</label>
                        <div id="catatan_admin_judul" class="p-2 px-3 bg-light rounded-3 text-dark fw-semibold text-xs"></div>
                    </div>
                    <div>
                        <label for="catatan_admin_text" class="form-label fw-semibold text-dark text-xs mb-1">Isi Catatan</label>
                        <textarea class="form-control form-control-sm" id="catatan_admin_text" name="catatan" rows="4" style="border-radius: 10px; font-size: 0.84rem;"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-white border-top px-4 py-2 justify-content-between">
                    <button type="button" class="btn btn-light btn-sm border text-secondary px-3 mb-0 shadow-none" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4 mb-0 shadow-none fw-semibold" id="btnSimpanCatatanAdmin" style="background-color: #154679; border-color: #154679; border-radius: 8px;">
                        <i class="bi bi-check-lg me-1"></i> Simpan Catatan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Toast Container for Notifications -->
<div class="toast-container toast-container-custom position-fixed bottom-0 end-0 p-3" id="toastContainer" style="z-index: 99999;"></div>

<script type="text/javascript">
$(document).ready(function() {
    // Inisialisasi Tooltip Bootstrap 5
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Current Active Publish Filter ('all', 'published', 'draft')
    var currentPublishFilter = 'all';

    // Unified Filter Function (Keyword Search + Publish Filter + No. Tabel Filter)
    function applyFilters() {
        var keyword = $('#searchTabelPeriksa').val().toLowerCase().trim();
        var noTabelFilter = $('#filterNoTabel').val() || 'aktif';
        var $rows = $('.tabel-periksa-row');
        var $noResult = $('#noResultRow');
        var visibleCount = 0;
        var num = 1;

        $rows.each(function() {
            var $r = $(this);
            var judul = $r.find('.tabel-judul-cell').text().toLowerCase();
            var isPublished = $r.attr('data-published') === '1';
            var hasNoTabel = $r.attr('data-has-no') === '1';

            var matchSearch = (keyword === '' || judul.indexOf(keyword) > -1);
            var matchPublish = (
                currentPublishFilter === 'all' ||
                (currentPublishFilter === 'published' && isPublished) ||
                (currentPublishFilter === 'draft' && !isPublished)
            );
            var matchNoTabel = (noTabelFilter === 'all' || hasNoTabel);

            if (matchSearch && matchPublish && matchNoTabel) {
                $r.removeClass('d-none').show();
                $r.find('.row-no').text(num++);
                visibleCount++;
            } else {
                $r.addClass('d-none').hide();
            }
        });

        if ($rows.length === 0) {
            $noResult.addClass('d-none').hide();
            return;
        }

        if (visibleCount === 0) {
            if (keyword === '' && noTabelFilter === 'aktif') {
                $('#noResultText').text('Belum ada tabel aktif pada instansi ini.');
                $('#btnShowAllNoTabel').removeClass('d-none');
            } else {
                $('#noResultText').text('Tidak ada tabel yang sesuai dengan filter atau kata kunci Anda.');
                $('#btnShowAllNoTabel').addClass('d-none');
            }
            $noResult.removeClass('d-none').show();
        } else {
            $noResult.addClass('d-none').hide();
        }
    }

    // Filter No. Tabel Dropdown Event
    $('#filterNoTabel').on('change', function() {
        applyFilters();
    });

    $('#btnShowAllNoTabel').on('click', function() {
        $('#filterNoTabel').val('all').trigger('change');
    });

    // Terapkan filter default (Aktif) saat halaman dimuat
    applyFilters();

    // Search Input Event
    $('#searchTabelPeriksa').on('input', function() {
        applyFilters();
    });

    // Publish Filter Pill Buttons
    $('.filter-publish-btn').on('click', function() {
        $('.filter-publish-btn').removeClass('active').addClass('text-secondary');
        $(this).addClass('active').removeClass('text-secondary');
        currentPublishFilter = $(this).data('filter');
        applyFilters();
    });

    // Toast Notification Helper (selaras dengan AKSARA Swal flash di index.php)
    function showToastNotification(type, message) {
        if (typeof Swal !== 'undefined') {
            var iconType = 'success';
            var iconColor = '#16a34a';
            if (type === 'danger' || type === 'error') {
                iconType = 'error';
                iconColor = '#dc2626';
            } else if (type === 'warning') {
                iconType = 'warning';
                iconColor = '#d97706';
            } else if (type === 'info') {
                iconType = 'info';
                iconColor = '#154679';
            }
            Swal.fire({
                position: 'center',
                icon: iconType,
                iconColor: iconColor,
                title: message,
                showConfirmButton: false,
                timer: 1800,
                width: '380px',
                backdrop: 'rgba(15, 23, 42, 0.22)',
                customClass: {
                    popup: 'swal2-aksara rounded-4 shadow-lg border-0 p-4',
                    title: 'fs-6 fw-bold text-dark mb-0'
                }
            });
            return;
        }
        var icon = type === 'success' ? 'bi-check-circle-fill text-success' : (type === 'danger' ? 'bi-exclamation-octagon-fill text-danger' : 'bi-info-circle-fill text-info');
        var toastHtml = `
            <div class="toast align-items-center border-0 shadow-lg text-dark bg-white show mb-2" role="alert" aria-live="assertive" aria-atomic="true" style="border-radius: 12px; min-width: 290px; box-shadow: 0 10px 30px rgba(0,0,0,0.12) !important;">
                <div class="d-flex align-items-center p-3">
                    <i class="bi ${icon} fs-5 me-2.5"></i>
                    <div class="toast-body p-0 flex-grow-1 small fw-medium text-dark">${message}</div>
                    <button type="button" class="btn-close ms-2 me-0" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>`;
        var $toast = $(toastHtml);
        $('#toastContainer').append($toast);
        setTimeout(function() {
            $toast.fadeOut(400, function() { $(this).remove(); });
        }, 3200);
    }

    // Publish Switch Toggle Event (AJAX)
    $(document).on('change', '.publish-switch', function() {
        var $switch = $(this);
        var id = $switch.data('id');
        var isChecked = $switch.is(':checked');
        var newPublishVal = isChecked ? 1 : 0;
        var $row = $('#row-' + id);
        var $labelContainer = $('#pub-status-label-' + id);

        // Disable temporarily while request is in flight
        $switch.prop('disabled', true);

        $.ajax({
            url: "<?= base_url('admin/act_toggle_publish') ?>",
            type: "POST",
            dataType: "json",
            data: {
                id: id,
                is_publish: newPublishVal
            },
            success: function(res) {
                $switch.prop('disabled', false);
                if (res.status === 'success') {
                    $row.attr('data-published', newPublishVal);
                    if (newPublishVal === 1) {
                        $labelContainer.html('<span class="badge bg-success-subtle text-success border-0 px-2 py-0.5" style="font-size: 10px; font-weight: 700;"><i class="bi bi-eye-fill me-0.5"></i> Publik</span>');
                        showToastNotification('success', res.message);
                    } else {
                        $labelContainer.html('<span class="badge bg-secondary-subtle text-secondary border-0 px-2 py-0.5" style="font-size: 10px; font-weight: 700;"><i class="bi bi-eye-slash-fill me-0.5"></i> Draft</span>');
                        showToastNotification('info', res.message);
                    }
                    applyFilters();
                } else {
                    // Revert switch on error
                    $switch.prop('checked', !isChecked);
                    showToastNotification('danger', res.message || 'Gagal mengubah status publish.');
                }
            },
            error: function(xhr) {
                $switch.prop('disabled', false);
                $switch.prop('checked', !isChecked);
                var err = 'Terjadi kesalahan sistem.';
                try {
                    var r = JSON.parse(xhr.responseText);
                    if (r && r.message) err = r.message;
                } catch(e) {}
                showToastNotification('danger', err);
            }
        });
    });

    // Modal Trigger
    $(document).on('click', '.btn-isi-data', function () {
        $('#id_tabel_modal').val(this.dataset.id);
        $('#judul_tabel_modal').val(this.dataset.judul);
        $('#asal_data_modal').val(this.dataset.unit);
        var modalEl = document.getElementById('ModalIsiData');
        var myModal = bootstrap.Modal.getOrCreateInstance(modalEl);
        myModal.show();
    });

    $(document).on('click', '.konfirmasi_modal', function(e) {
        e.preventDefault();
        var m = $(this).attr("id");
        var modalEl = document.getElementById('ModalKonfirmasi');
        $.ajax({
            url: "<?php echo site_url('admin/dda/periksa'); ?>",
            type: "GET",
            data : {konfirmasi_id: m, unitkerja: "<?php echo esc($target_unitkerja ?? '', 'js'); ?>"},
            success: function (ajaxData){
                $(modalEl).html(ajaxData);
                var myModal = bootstrap.Modal.getOrCreateInstance(modalEl);
                myModal.show();
            }
        });
    });

    $('#ModalKonfirmasi').on('hidden.bs.modal', function () {
        $(this).empty();
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open').css({ overflow: '', paddingRight: '' });
    });

    $(document).on('click', '.btn-lihat-catatan', function (e) {
        e.preventDefault();
        $('#lihatCatatanTitle').text($(this).data('label') || 'Catatan');
        $('#lihatCatatanJudul').text($(this).data('judul') || '-');
        $('#lihatCatatanIsi').text($(this).attr('data-catatan') || '-');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('ModalLihatCatatan')).show();
    });

    $(document).on('click', '.btn-kondef-modal', function (e) {
        e.preventDefault();
        var id = $(this).data('id');
        var judul = $(this).data('judul') || '-';
        var kondef = $(this).attr('data-kondef') || '';
        $('#kondef_modal_idp').val(id);
        $('#kondef_modal_judul').text(judul);
        $('#kondef_modal_text').val(kondef);
        bootstrap.Modal.getOrCreateInstance(document.getElementById('ModalKondef')).show();
    });

    // Trigger Modal Catatan Admin/LO
    $(document).on('click', '.btn-catatan-admin', function () {
        var id = $(this).attr('data-id');
        var judul = $(this).attr('data-judul') || '';
        var catatan = $(this).attr('data-catatan') || '';
        if (catatan.trim() === '-') catatan = '';

        $('#catatan_admin_id').val(id);
        $('#catatan_admin_judul').text(judul);
        $('#catatan_admin_text').val(catatan);

        var modalEl = document.getElementById('ModalCatatanAdmin');
        var myModal = bootstrap.Modal.getOrCreateInstance(modalEl);
        myModal.show();
    });

    // Submit Catatan Admin/LO via AJAX
    $('#formCatatanAdmin').on('submit', function (e) {
        e.preventDefault();
        var id = $('#catatan_admin_id').val();
        var catatan = $('#catatan_admin_text').val();
        var $btn = $('#btnSimpanCatatanAdmin');

        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...');

        $.ajax({
            url: "<?= base_url('admin/simpan_catatan_tabel'); ?>",
            type: "POST",
            dataType: "json",
            data: {
                id: id,
                catatan: catatan,
                unitkerja: "<?php echo esc($target_unitkerja ?? '', 'js'); ?>"
            },
            success: function (res) {
                $btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i> Simpan Catatan');
                if (res.status === 'success') {
                    var modalEl = document.getElementById('ModalCatatanAdmin');
                    var myModal = bootstrap.Modal.getInstance(modalEl);
                    if (myModal) myModal.hide();

                    showToastNotification('success', res.message);

                    // Update tombol dan data-catatan pada baris tabel
                    var $rowBtn = $('.btn-catatan-admin[data-id="' + id + '"]');
                    $rowBtn.attr('data-catatan', catatan);
                    if (catatan.trim() !== '') {
                        $rowBtn.html('<i class="bi bi-chat-square-text me-1"></i> Ubah Catatan');
                    } else {
                        $rowBtn.html('<i class="bi bi-chat-square-text me-1"></i> Tambah Catatan');
                    }
                } else {
                    showToastNotification('danger', res.message || 'Gagal menyimpan catatan');
                }
            },
            error: function () {
                $btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i> Simpan Catatan');
                showToastNotification('danger', 'Terjadi kesalahan sistem saat menyimpan catatan.');
            }
        });
    });
});
</script>
