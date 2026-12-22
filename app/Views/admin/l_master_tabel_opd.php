<?php
/**
 * VIEW: DAFTAR USULAN TABEL DARI DINAS/OPD (l_master_tabel_opd.php)
 * Menampilkan draf tabel baru yang diajukan oleh OPD/produsen data.
 * - Mode Admin BPS: Meninjau seluruh usulan, mengunduh file, dan menyetujui (ACC).
 * - Mode Instansi (OPD/Vertikal): Menampilkan usulan milik instansi sendiri + status telaah + tombol tambah usulan.
 */
$is_bps = isset($is_bps) ? (bool)$is_bps : (session()->get('admin_unitkerja') === 'bps');
?>

<style>
    /* Pastikan flexbox container luar tidak mengompres kartu Master Tabel OPD */
    .main-content {
        min-height: auto !important;
        padding-bottom: 12px !important;
    }
    .content-body {
        min-height: auto !important;
        flex: 1 0 auto !important;
    }
    #mainMasterTabelOpdCard {
        height: auto !important;
        max-height: calc(100vh - 82px) !important;
        min-height: 0 !important;
        display: flex;
        flex-direction: column;
        flex-shrink: 0 !important;
        overflow: hidden;
    }

    /* Kontainer scroll internal adaptif */
    .table-scroll-container {
        height: auto !important;
        max-height: calc(100vh - 82px - 130px) !important;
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
        box-shadow: inset 0 -2px 0 #e2e8f0;
        vertical-align: middle !important;
    }

    .ls-1 { letter-spacing: 0.8px; }
    .font-weight-bolder { font-weight: 800 !important; }
    
    .border-radius-2xl { border-radius: 1.25rem !important; }
    .border-radius-lg { border-radius: 0.6rem !important; }
    .border-radius-md { border-radius: 0.4rem !important; }
    
    .bg-gray-100 { background-color: #f8f9fa !important; }
    .bg-primary-soft { background-color: rgba(21, 70, 121, 0.08) !important; color: #154679 !important; }
    .border-primary-soft { border: 1px solid rgba(21, 70, 121, 0.2) !important; }
    .bg-success-soft { background-color: rgba(25, 135, 84, 0.1) !important; color: #198754 !important; }
    .border-success-soft { border: 1px solid rgba(25, 135, 84, 0.25) !important; }
    .bg-warning-soft { background-color: rgba(245, 158, 11, 0.12) !important; color: #b45309 !important; }
    .border-warning-soft { border: 1px solid rgba(245, 158, 11, 0.28) !important; }
    .text-primary-orange { color: #154679 !important; }

    .table td, .table th { border-color: #f1f1f1 !important; vertical-align: middle !important; font-size: 0.92rem !important; }
    .table thead th { border-bottom: 0 !important; font-size: 0.75rem !important; }
    
    .input-group-alternative {
        transition: all 0.2s ease;
    }
    .input-group-alternative:focus-within {
        background-color: #fff !important;
        box-shadow: 0 4px 12px rgba(21, 70, 121, 0.08) !important;
        border-color: #154679 !important;
    }
    
    .btn-icon-only {
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .divide-y > * + * { border-top-width: 1px; }
    .divide-gray-100 > * + * { border-color: #f1f1f1; }

    /* Tombol Usulkan Tabel Baru */
    .btn-usulan-baru {
        height: 36px;
        padding: 0 14px;
        border-radius: 10px;
        font-size: 0.82rem;
        font-weight: 600;
        background-color: #154679;
        border: 1px solid #154679;
        color: #fff;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.15s ease, box-shadow 0.15s ease, transform 0.15s ease;
        white-space: nowrap;
    }
    .btn-usulan-baru:hover,
    .btn-usulan-baru:focus-visible {
        background-color: #0f355c;
        border-color: #0f355c;
        color: #fff;
        box-shadow: 0 3px 10px rgba(21, 70, 121, 0.22);
    }
    .btn-usulan-baru:active {
        transform: translateY(1px);
    }

    /* Native Modal Dialog: Usulan Tabel Baru */
    dialog.usulan-dialog {
        margin: auto;
        padding: 0;
        width: min(560px, calc(100vw - 2rem));
        max-height: calc(100vh - 2rem);
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #ffffff;
        color: #0f172a;
        box-shadow: 0 22px 48px -12px rgba(15, 23, 42, 0.22);
        overflow: hidden;
    }
    dialog.usulan-dialog[open] {
        display: flex;
        flex-direction: column;
    }
    dialog.usulan-dialog:modal {
        overscroll-behavior: contain;
    }
    dialog.usulan-dialog::backdrop {
        background: rgba(15, 23, 42, 0.45);
        overflow: hidden;
        overscroll-behavior: contain;
    }
    dialog.usulan-dialog > form {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
    }
    .usulan-dialog-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 22px;
        border-bottom: 1px solid #f1f5f9;
        background: #ffffff;
        flex-shrink: 0;
    }
    .usulan-dialog-title {
        font-size: 0.98rem;
        font-weight: 600;
        color: #0f172a;
        margin: 0;
        line-height: 1.3;
    }
    .usulan-dialog-subtitle {
        font-size: 0.76rem;
        color: #64748b;
        margin: 2px 0 0;
    }
    .usulan-dialog-close {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 0;
        background: transparent;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    .usulan-dialog-close:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .usulan-dialog-body {
        padding: 20px 22px;
        overflow-y: auto;
        flex: 1 1 auto;
        min-height: 0;
    }
    .usulan-dialog-label {
        display: block;
        font-size: 0.75rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 5px;
    }
    .usulan-dialog-input {
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        padding: 8px 11px;
        font-size: 0.83rem;
        color: #0f172a;
        background: #ffffff;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    textarea.usulan-dialog-input {
        resize: none;
    }
    .usulan-dialog-input::placeholder {
        color: #64748b;
    }
    .usulan-dialog-input:focus {
        outline: none !important;
        border-color: #154679;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.14);
    }
    .usulan-dialog-input.is-invalid {
        border-color: #dc2626 !important;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1) !important;
    }
    .usulan-field-error {
        display: none;
        align-items: center;
        gap: 5px;
        font-size: 0.75rem;
        font-weight: 600;
        color: #b91c1c;
        margin-top: 5px;
    }
    .usulan-field-error.show {
        display: flex;
    }
    .usulan-series-note {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        background: #f1f6fc;
        border: 1px solid #d7e5f5;
        border-radius: 9px;
        padding: 9px 12px;
        font-size: 0.78rem;
        color: #154679;
        line-height: 1.45;
        margin-bottom: 10px;
    }
    .usulan-series-note i {
        margin-top: 2px;
        flex-shrink: 0;
    }
    .usulan-file-drop {
        position: relative;
        border: 1.5px dashed #cbd5e1;
        border-radius: 10px;
        background: #f8fafc;
        padding: 12px 14px;
        text-align: left;
        transition: border-color 0.15s ease, background-color 0.15s ease;
        cursor: pointer;
    }
    .usulan-file-drop.is-invalid {
        border-color: #dc2626;
        background: #fef2f2;
    }
    .usulan-upload-row {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .usulan-upload-icon {
        width: 38px;
        height: 38px;
        border-radius: 9px;
        background: #e8f0fa;
        color: #154679;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .usulan-upload-btn {
        padding: 6px 12px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #1e293b;
        font-size: 0.78rem;
        font-weight: 600;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .usulan-file-drop:hover,
    .usulan-file-drop.is-dragover {
        border-color: #154679;
        background: #eff6ff;
    }
    .usulan-file-drop.has-file {
        border-style: solid;
        border-color: #bbf7d0;
        background: #f0fdf4;
        padding: 12px 14px;
        text-align: left;
    }
    .btn-act-detail {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #154679;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        cursor: pointer;
        transition: background 0.15s ease, border-color 0.15s ease;
    }
    .btn-act-detail:hover {
        background: #eff6ff;
        border-color: #154679;
    }
    .opd-status-btn {
        border: 0;
        cursor: pointer;
        transition: filter 0.15s ease;
    }
    .opd-status-btn:hover {
        filter: brightness(0.96);
    }
    .detail-tl-item {
        display: flex;
        gap: 12px;
        position: relative;
        padding-bottom: 16px;
    }
    .detail-tl-item:last-child { padding-bottom: 0; }
    .detail-tl-item:not(:last-child)::before {
        content: '';
        position: absolute;
        left: 11px;
        top: 24px;
        bottom: 0;
        width: 1.5px;
        background: #e2e8f0;
    }
    .detail-tl-dot {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        flex-shrink: 0;
        margin-top: 1px;
    }
    .detail-tl-dot.info { background: #eff6ff; color: #154679; border: 1px solid #bfdbfe; }
    .detail-tl-dot.wait { background: #fef9c3; color: #854d0e; border: 1px solid #facc15; }
    .detail-tl-dot.done { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
    .detail-note-box {
        border: 1px solid #cbd5e1;
        border-left: 3px solid #154679;
        background: #f8fafc;
        border-radius: 8px;
        padding: 10px 13px;
        font-size: 0.82rem;
        color: #334155;
    }
    .usulan-file-input {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }
    .usulan-dialog-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        padding: 14px 22px;
        background: #f8fafc;
        border-top: 1px solid #f1f5f9;
        flex-shrink: 0;
    }
    .usulan-btn-cancel {
        height: 36px;
        padding: 0 16px;
        border-radius: 9px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-size: 0.83rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }
    .usulan-btn-cancel:hover {
        background: #f1f5f9;
    }
    .usulan-btn-submit {
        height: 36px;
        padding: 0 18px;
        border-radius: 9px;
        border: 1px solid #154679;
        background: #154679;
        color: #ffffff;
        font-size: 0.83rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }
    .usulan-btn-submit:hover {
        background: #0f355c;
        border-color: #0f355c;
    }
    .usulan-btn-submit:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }
    dialog.usulan-dialog.usulan-dialog-lg {
        width: min(740px, calc(100vw - 2rem));
    }
    .usulan-info-banner {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px 14px;
        border-radius: 10px;
        background: rgba(21, 70, 121, 0.06);
        border: 1px solid rgba(21, 70, 121, 0.14);
        color: #154679;
        font-size: 0.82rem;
    }
    .usulan-info-banner.is-success {
        background: rgba(25, 135, 84, 0.08);
        border-color: rgba(25, 135, 84, 0.22);
        color: #146c43;
    }
    .conflict-card-option {
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        background: #ffffff;
        padding: 14px;
        cursor: pointer;
        transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
    }
    .conflict-card-option:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
    }
    .conflict-card-option.active {
        border-color: #154679;
        background: rgba(21, 70, 121, 0.04);
        box-shadow: 0 3px 10px rgba(21, 70, 121, 0.1);
    }
    .conflict-card-option .form-check-input:checked {
        background-color: #154679;
        border-color: #154679;
    }
    .opd-dl-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #eef4fb;
        color: #154679;
        border: 1px solid #c9dcf0;
        border-radius: 7px;
        padding: 4px 10px;
        font-size: 0.75rem;
        font-weight: 500;
        text-decoration: none;
        transition: background-color 0.15s ease;
    }
    .opd-dl-btn:hover { background: #dce9f8; color: #0f355c; }
    .opd-user-chip {
        display: inline-block;
        background: #f1f5f9;
        color: #334155;
        font-size: 0.73rem;
        font-weight: 500;
        padding: 3px 9px;
        border-radius: 6px;
    }
    .opd-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.74rem;
        font-weight: 500;
        padding: 4px 10px;
        border-radius: 999px;
        border: 1px solid transparent;
    }
    .opd-status-ok { background: #ecfdf5; color: #047857; border-color: #a7f3d0; }
    .opd-status-wait { background: #fffbeb; color: #92400e; border-color: #fde68a; }
    .btn-act-acc {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1px solid #a7f3d0;
        background: #ecfdf5;
        color: #047857;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.15s ease;
    }
    .btn-act-acc:hover { background: #d1fae5; color: #047857; }
    .btn-act-acc.is-new {
        background: #154679;
        border-color: #154679;
        color: #ffffff;
    }
    .btn-act-acc.is-new:hover { background: #0f355c; color: #ffffff; }
    .btn-act-del {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1px solid #fecaca;
        background: #fef2f2;
        color: #b91c1c;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.15s ease;
    }
    .btn-act-del:hover { background: #fee2e2; color: #b91c1c; }
    .opd-search-box {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        height: 36px;
        width: 240px;
        padding: 0 10px;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .opd-search-box:focus-within {
        border-color: #154679;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.1);
    }
</style>

<div class="card border-0 shadow-sm mb-0" id="mainMasterTabelOpdCard" style="border-radius: 14px; border: 1px solid #e2e8f0 !important; height: auto; max-height: calc(100vh - 82px); min-height: 0; display: flex; flex-direction: column; overflow: hidden; flex-shrink: 0;">
    <div class="card-header py-3 px-4 bg-white border-bottom flex-shrink-0" style="border-color: #e2e8f0 !important;">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center gap-3">
                <?php if ($is_bps): ?>
                <a href="<?php echo base_url(); ?>index.php/admin/master_tabel/" class="btn btn-sm border shadow-none bg-white d-inline-flex align-items-center justify-content-center" style="border-color: #cbd5e1 !important; color: #334155; border-radius: 8px; width: 34px; height: 34px;" title="Kembali">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h5 class="fw-semibold mb-0" style="font-size: 1rem; color: #0f172a;">Daftar Tabel Usulan</h5>
                <?php else: ?>
                <h5 class="fw-semibold mb-0" style="font-size: 1rem; color: #0f172a;">Daftar Usulan Tabel</h5>
                <?php endif; ?>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <!-- Input Pencarian Cepat Usulan (Real-time Filter) -->
                <form method="post" action="<?php echo base_URL(); ?>index.php/admin/master_tabel_opd/cari" onsubmit="return false;" class="mb-0">
                    <?= csrf_field() ?>
                    <div class="opd-search-box">
                        <i class="bi bi-search text-muted" style="font-size: 0.8rem;"></i>
                        <input type="text" id="inputSearchUsulan" class="border-0 bg-transparent w-100" name="q" placeholder="Cari usulan..." autocomplete="off" style="outline: none; font-size: 0.81rem; color: #0f172a;">
                    </div>
                </form>
                <?php if (!$is_bps): ?>
                <button type="button" id="btnOpenUsulanModal" command="show-modal" commandfor="modalUsulanTabel" class="btn-usulan-baru">
                    <i class="bi bi-plus-lg"></i>
                    <span>Usulkan Tabel Baru</span>
                </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="card-body p-0 flex-grow-1 d-flex flex-column" style="min-height: 0; overflow: hidden;">
        <div class="table-responsive table-scroll-container flex-grow-1" style="height: auto; min-height: 0; overflow-y: auto; overflow-x: auto;">
            <table class="table table-hover align-middle mb-0 table-sticky-header">
                <thead style="background: #f8fafc;">
                    <tr>
                        <th width="45" class="text-center py-3 fw-semibold text-uppercase" style="font-size: 0.71rem; color: #64748b;">No</th>
                        <th class="py-3 fw-semibold text-uppercase" style="font-size: 0.71rem; color: #64748b;">Judul Indonesia (Draft)</th>
                        <th class="py-3 fw-semibold text-uppercase" style="font-size: 0.71rem; color: #64748b;">Judul Inggris</th>
                        <th width="120" class="text-center py-3 fw-semibold text-uppercase" style="font-size: 0.71rem; color: #64748b;">Dokumen</th>
                        <?php if ($is_bps): ?>
                        <th width="210" class="py-3 fw-semibold text-uppercase" style="font-size: 0.71rem; color: #64748b;">Instansi Pengusul</th>
                        <th width="105" class="text-center py-3 fw-semibold text-uppercase" style="font-size: 0.71rem; color: #64748b;">Aksi</th>
                        <?php else: ?>
                        <th width="155" class="text-center py-3 fw-semibold text-uppercase" style="font-size: 0.71rem; color: #64748b;">Status Usulan</th>
                        <th width="100" class="text-center py-3 fw-semibold text-uppercase" style="font-size: 0.71rem; color: #64748b;">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody id="tableUsulanBody" class="divide-y divide-gray-100 bg-white">
                    <?php 
                    if (empty($data)) {
                        $colspan = 6;
                        echo "<tr id='emptyInitialRow'><td colspan='{$colspan}' class='text-center py-5 text-secondary font-weight-bold opacity-5'><i class='bi bi-inbox fs-2 d-block mb-2'></i>Belum ada usulan baru</td></tr>";
                    } else {
                        $no = 1;
                        foreach ($data as $b) {
                    ?>
                    <tr class="hover:bg-gray-50 transition-colors usulan-row">
                        <td class="text-center">
                            <span class="text-secondary text-sm"><?php echo $no; ?></span>
                        </td>
                        <td class="py-3">
                            <div class="fw-medium text-wrap" style="max-width:340px; line-height: 1.42; font-size: 0.84rem; color: #0f172a;"><?php echo (!empty($b->no_tabel) ? $b->no_tabel . ' ' : '') . format_judul_tabel($b->judul_ind, $b->periode_id ?? $b->periode ?? ''); ?></div>
                        </td>
                        <td>
                            <div class="fst-italic text-wrap" style="max-width:340px; line-height: 1.4; font-size: 0.79rem; color: #64748b;"><?php echo (!empty($b->no_tabel) ? $b->no_tabel . ' ' : '') . format_judul_tabel($b->judul_en, $b->periode_en ?? $b->periode_id ?? $b->periode ?? ''); ?></div>
                        </td>
                        <td class="text-center">
                            <a href="<?php echo base_URL()?>upload/tabel_usulan/<?php echo $b->file_tabel; ?>" target='_blank' class="opd-dl-btn">
                                <i class="bi bi-file-earmark-arrow-down"></i> Unduh
                            </a>
                        </td>
                        <?php
                        $fmtDt = static function ($raw): string {
                            if (empty($raw)) return '';
                            $ts = strtotime((string) $raw);
                            if ($ts === false) return '';
                            $bulan = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
                            return date('j', $ts) . ' ' . ($bulan[(int) date('n', $ts)] ?? date('F', $ts)) . ' ' . date('Y, H:i', $ts) . ' WIB';
                        };
                        $detailJudulInd = (!empty($b->no_tabel) ? $b->no_tabel . ' ' : '') . format_judul_tabel($b->judul_ind, $b->periode_id ?? $b->periode ?? '');
                        $detailJudulEn  = trim((string)($b->judul_en ?? '')) !== '' ? ((!empty($b->no_tabel) ? $b->no_tabel . ' ' : '') . format_judul_tabel($b->judul_en, $b->periode_en ?? $b->periode_id ?? $b->periode ?? '')) : '';
                        $masterTblId    = isset($b->id_master_tabel) ? (int)$b->id_master_tabel : 0;
                        $detailPayload  = json_encode([
                            'is_setujui'  => (string)($b->is_setujui ?? '0'),
                            'judul_ind'   => $detailJudulInd,
                            'judul_en'    => $detailJudulEn,
                            'unitkerja'   => (string)($b->unitkerja_ind ?? ''),
                            'addby'       => (string)($b->addby ?? '-'),
                            'created_at'  => $fmtDt($b->created_at ?? null),
                            'approved_by' => (string)($b->approved_by ?? ''),
                            'approved_at' => $fmtDt($b->approved_at ?? null),
                            'catatan'     => (string)($b->catatan_telaah ?? ''),
                            'file_url'    => !empty($b->file_tabel) ? base_URL() . 'upload/tabel_usulan/' . $b->file_tabel : '',
                            'table_url'   => $masterTblId > 0 ? base_url('admin/view_tabel_dinamis/' . $masterTblId) : '',
                        ], JSON_UNESCAPED_UNICODE);
                        ?>
                        <?php if ($is_bps): ?>
                        <td>
                            <span style="font-size: 0.81rem; font-weight: 500; color: #334155; line-height: 1.35;"><?php echo $b->unitkerja_ind; ?></span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center align-items-center">
                                <button type="button" class="btn-act-detail btn-open-detail-usulan" data-detail="<?php echo esc($detailPayload, 'attr'); ?>" title="Lihat Detail Usulan" aria-label="Lihat Detail Usulan">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button" class="btn-review-usulan btn-act-acc <?php echo ($b->is_setujui == '1') ? '' : 'is-new'; ?>" data-id="<?php echo $b->id; ?>" title="<?php echo ($b->is_setujui == '1') ? 'Perbarui / Daftarkan Ulang' : 'Terima Usulan (ACC)'; ?>">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                                <a href="#" class="open_modal btn-act-del" id="<?php echo $b->id; ?>" title="Tolak / Hapus">
                                    <i class="bi bi-trash3"></i>
                                </a>
                            </div>  
                        </td>
                        <?php else: ?>
                        <td class="text-center">
                            <?php if ($b->is_setujui == '1'): ?>
                                <button type="button" class="opd-status-pill opd-status-ok opd-status-btn btn-open-detail-usulan" data-detail="<?php echo esc($detailPayload, 'attr'); ?>" title="Lihat riwayat persetujuan">
                                    <i class="bi bi-check-circle"></i> Disetujui
                                </button>
                            <?php else: ?>
                                <button type="button" class="opd-status-pill opd-status-wait opd-status-btn btn-open-detail-usulan" data-detail="<?php echo esc($detailPayload, 'attr'); ?>" title="Lihat detail usulan">
                                    <i class="bi bi-clock"></i> Menunggu Telaah
                                </button>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center align-items-center">
                                <button type="button" class="btn-act-detail btn-open-detail-usulan" data-detail="<?php echo esc($detailPayload, 'attr'); ?>" title="Lihat Detail Usulan" aria-label="Lihat Detail Usulan">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <?php if ($b->is_setujui == '0'): ?>
                                <a href="#" class="open_modal btn-act-del" id="<?php echo $b->id; ?>" title="Batalkan / Hapus Usulan">
                                    <i class="bi bi-trash3"></i>
                                </a>
                                <?php endif; ?>
                            </div>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php 
                            $no++;
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <?php if(!empty($pagi)): ?>
        <div class="mt-4">
            <?php echo $pagi; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Delete (BS5) -->
<div id="ModalDelete" class="modal fade" tabindex="-1" aria-hidden="true"></div>

<?php if ($is_bps): ?>
<!-- Modal Konfirmasi & ACC Usulan Tabel Baru (Admin BPS) -->
<dialog id="modalReviewUsulan" class="usulan-dialog usulan-dialog-lg" aria-labelledby="modalReviewTitle">
    <div class="usulan-dialog-header">
        <div>
            <h1 id="modalReviewTitle" class="usulan-dialog-title">Konfirmasi Usulan Tabel Baru</h1>
            <p class="usulan-dialog-subtitle" id="modalReviewSubtitle">Periksa dan lengkapi rincian sebelum menyetujui usulan masuk ke Master Tabel DDA.</p>
        </div>
        <button type="button" class="usulan-dialog-close" data-close-review command="close" commandfor="modalReviewUsulan" aria-label="Tutup modal">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <form id="formReviewUsulan" action="<?php echo base_url('index.php/admin/master_tabel_opd/act_edt'); ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="idp" id="review_idp" value="">
        <input type="hidden" name="conflict_resolution" id="review_conflict_resolution" value="">
        <input type="hidden" name="ta_target" id="review_ta_target" value="">
        <input type="hidden" name="exclude_id" id="review_exclude_id" value="">
        <input type="hidden" name="exclude_id_tabel" id="review_exclude_id_tabel" value="">

        <div class="usulan-dialog-body">
            <div id="reviewLinkedBanner" class="usulan-info-banner is-success mb-3 d-none">
                <i class="bi bi-check-circle-fill fs-5 flex-shrink-0"></i>
                <div>
                    <div class="fw-bold" id="reviewLinkedTitle">Tabel Telah Terdaftar di DDA</div>
                    <div class="small text-secondary">Usulan ini sudah memiliki entri di master tabel. Anda dapat memperbarui data tanpa bentrok nomor dengan dirinya sendiri.</div>
                </div>
            </div>

            <div class="mb-3">
                <label for="review_judul_ind" class="usulan-dialog-label">Judul Bahasa Indonesia <span class="text-danger">*</span></label>
                <textarea id="review_judul_ind" name="judul_ind" rows="2" required autofocus class="usulan-dialog-input"></textarea>
                <div class="text-muted mt-1" style="font-size: 0.74rem;">Periode akan otomatis digabungkan di akhir judul.</div>
            </div>

            <div class="mb-3">
                <label for="review_judul_en" class="usulan-dialog-label">Judul Bahasa Inggris</label>
                <textarea id="review_judul_en" name="judul_en" rows="2" class="usulan-dialog-input"></textarea>
            </div>

            <div class="mb-3">
                <label for="review_id_unitkerja" class="usulan-dialog-label">Instansi Pengusul / Penanggung Jawab</label>
                <select id="review_id_unitkerja" name="id_unitkerja" class="form-select usulan-dialog-input"></select>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label for="review_no_tabel" class="usulan-dialog-label">Nomor Tabel (Opsional)</label>
                    <input type="text" id="review_no_tabel" name="no_tabel" class="usulan-dialog-input" placeholder="Misal: 1.1.4">
                    <div id="review_no_tabel_suggestion" style="display: none;"></div>
                    <div class="text-muted mt-1" style="font-size: 0.72rem;">Bisa dikosongkan untuk diratakan nanti.</div>
                </div>
                <div class="col-md-3">
                    <label for="review_periode_id" class="usulan-dialog-label">Periode (ID)</label>
                    <input type="text" id="review_periode_id" name="periode_id" class="usulan-dialog-input">
                </div>
                <div class="col-md-3">
                    <label for="review_periode_en" class="usulan-dialog-label">Period (EN)</label>
                    <input type="text" id="review_periode_en" name="periode_en" class="usulan-dialog-input">
                </div>
                <div class="col-md-2">
                    <label for="review_ta_display" class="usulan-dialog-label">Tahun DDA</label>
                    <input type="text" id="review_ta_display" class="usulan-dialog-input bg-light fw-semibold text-center px-2" style="color: #154679;" readonly>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="review_link_tabel" class="usulan-dialog-label">Link Tabel Portal (Opsional)</label>
                    <input type="text" id="review_link_tabel" name="link_tabel" class="usulan-dialog-input" placeholder="https://...">
                </div>
                <div class="col-md-6">
                    <label for="review_link_sebelumnya" class="usulan-dialog-label">Link Tabel Sebelumnya (Opsional)</label>
                    <input type="text" id="review_link_sebelumnya" name="link_sebelumnya" class="usulan-dialog-input" placeholder="https://...">
                </div>
            </div>

            <div>
                <label for="review_file_tabel" class="usulan-dialog-label">File Tabel Pendukung</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border" style="border-color: #cbd5e1 !important; border-radius: 10px 0 0 10px;"><i class="bi bi-file-earmark-arrow-up"></i></span>
                    <input type="file" id="review_file_tabel" name="file_tabel" class="form-control border" accept=".xls,.xlsx,.doc,.docx" style="border-color: #cbd5e1 !important; border-radius: 0 10px 10px 0;">
                </div>
                <div id="reviewExistingFileWrap" class="mt-2 d-none">
                    <span class="text-muted me-2" style="font-size: 0.76rem;">File Usulan OPD:</span>
                    <a id="reviewExistingFileLink" href="#" target="_blank" class="opd-dl-btn">
                        <i class="bi bi-file-earmark-text"></i> <span id="reviewExistingFileName"></span>
                    </a>
                </div>
            </div>

            <div class="mt-3">
                <label for="review_catatan_telaah" class="usulan-dialog-label">Catatan Tim BPS <span class="text-muted fw-normal">(Opsional)</span></label>
                <textarea id="review_catatan_telaah" name="catatan_telaah" rows="2" class="usulan-dialog-input" placeholder="Misal: Judul disesuaikan dengan standar penamaan DDA."></textarea>
            </div>
        </div>

        <div class="usulan-dialog-footer">
            <button type="button" class="usulan-btn-cancel" data-close-review command="close" commandfor="modalReviewUsulan">Batal</button>
            <button type="submit" id="btnSubmitReviewUsulan" class="usulan-btn-submit">
                <i class="bi bi-check-lg"></i>
                <span>Setujui & Daftarkan ke Master Tabel</span>
            </button>
        </div>
    </form>
</dialog>

<!-- Modal Resolusi Konflik Nomor Tabel (Native Top-Layer Dialog) -->
<dialog id="modalConflictResolution" class="usulan-dialog" aria-labelledby="modalConflictTitle">
    <div class="usulan-dialog-header">
        <div>
            <h1 id="modalConflictTitle" class="usulan-dialog-title">Nomor Tabel Sudah Digunakan</h1>
            <p class="usulan-dialog-subtitle">Pilih solusi penanganan bentrok nomor tabel untuk DDA tahun target ini.</p>
        </div>
        <button type="button" class="usulan-dialog-close" data-close-conflict command="close" commandfor="modalConflictResolution" aria-label="Tutup modal">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="usulan-dialog-body">
        <div class="p-3 mb-3 rounded-3 border" style="background-color: #fffaf5; border-color: rgba(245, 158, 11, 0.3) !important;">
            <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
                <span class="badge px-2 py-1 fw-bold" style="background: rgba(245, 158, 11, 0.15); color: #b45309; font-size: 0.78rem; border-radius: 6px;">
                    <i class="bi bi-hash me-1"></i>No. Tabel: <span id="conflict_modal_no"></span>
                </span>
                <span class="badge bg-light text-secondary border px-2 py-1" style="font-size: 0.74rem;">
                    <i class="bi bi-calendar3 me-1"></i>Tahun <span id="conflict_modal_ta"></span>
                </span>
            </div>
            <div class="fw-bold text-dark mb-1" id="conflict_modal_existing_judul" style="font-size: 0.88rem; line-height: 1.4;">-</div>
            <div class="text-secondary" style="font-size: 0.78rem;">
                <i class="bi bi-building me-1" style="color: #154679;"></i>Instansi Pemilik: <span id="conflict_modal_existing_opd" class="fw-semibold text-dark">-</span>
            </div>
        </div>

        <div class="usulan-dialog-label mb-2">Pilih Solusi Nomor Tabel</div>
        <div class="d-flex flex-column gap-2">
            <div class="conflict-card-option active" id="card_opt_shift">
                <div class="d-flex align-items-start gap-3">
                    <input class="form-check-input mt-1" type="radio" name="conflict_choice" id="radio_opt_shift" value="shift" checked>
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <label for="radio_opt_shift" class="fw-bold text-dark mb-0" style="cursor: pointer; font-size: 0.88rem;">Geser Tabel ke Bawah (Shift Otomatis)</label>
                            <span class="badge bg-primary-soft text-primary fw-semibold" style="font-size: 0.72rem;">Sisipkan</span>
                        </div>
                        <p class="text-secondary mb-0" style="font-size: 0.78rem; line-height: 1.45;">
                            Tabel baru memakai nomor <strong class="conflict-no-target" style="color: #154679;"></strong>; tabel eksisting dan setelahnya pada bab ini digeser otomatis.
                        </p>
                    </div>
                </div>
            </div>
            <div class="conflict-card-option" id="card_opt_collab">
                <div class="d-flex align-items-start gap-3">
                    <input class="form-check-input mt-1" type="radio" name="conflict_choice" id="radio_opt_collab" value="collab">
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <label for="radio_opt_collab" class="fw-bold text-dark mb-0" style="cursor: pointer; font-size: 0.88rem;">Gunakan Nomor Kembar (Kolaborasi OPD)</label>
                            <span class="badge bg-primary-soft text-primary fw-semibold" style="font-size: 0.72rem;">Kolaborasi</span>
                        </div>
                        <p class="text-secondary mb-0" style="font-size: 0.78rem; line-height: 1.45;">
                            Simpan dengan nomor <strong class="conflict-no-target" style="color: #154679;"></strong> yang sama tanpa menggeser tabel lain.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="usulan-dialog-footer">
        <button type="button" class="usulan-btn-cancel" data-close-conflict command="close" commandfor="modalConflictResolution">Batal</button>
        <button type="button" id="btn_confirm_conflict" class="usulan-btn-submit">
            <i class="bi bi-check2-circle"></i>
            <span>Terapkan & Simpan</span>
        </button>
    </div>
</dialog>
<?php endif; ?>

<?php if (!$is_bps): ?>
<!-- Modal Usulan Tabel Baru (Native Top-Layer Dialog) -->
<dialog id="modalUsulanTabel" class="usulan-dialog" aria-labelledby="modalUsulanTitle">
    <div class="usulan-dialog-header" style="align-items: center;">
        <h1 id="modalUsulanTitle" class="usulan-dialog-title">Usulkan Tabel Baru</h1>
        <button type="button" class="usulan-dialog-close" data-close-usulan command="close" commandfor="modalUsulanTabel" aria-label="Tutup modal">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <form id="formUsulanTabel" action="<?php echo base_url('index.php/admin/master_tabel_opd/act_add'); ?>" method="post" enctype="multipart/form-data" novalidate>
        <?= csrf_field() ?>
        <div class="usulan-dialog-body">
            <div class="mb-3">
                <label for="usulanJudulInd" class="usulan-dialog-label">
                    Judul Bahasa Indonesia <span class="text-danger">*</span>
                </label>
                <textarea id="usulanJudulInd" name="judul_ind" rows="2" required autofocus class="usulan-dialog-input" placeholder="Contoh: Jumlah Penduduk Menurut Kabupaten/Kota di Provinsi Jawa Tengah"></textarea>
                <div class="text-muted mt-1" style="font-size: 0.75rem;">Tulis judul tanpa tahun periode.</div>
                <div id="usulanJudulError" class="usulan-field-error">
                    <i class="bi bi-exclamation-circle"></i>
                    <span>Judul Bahasa Indonesia wajib diisi.</span>
                </div>
            </div>

            <div class="mb-3">
                <label for="usulanJudulEn" class="usulan-dialog-label">Judul Bahasa Inggris <span class="text-muted fw-normal">(Opsional)</span></label>
                <textarea id="usulanJudulEn" name="judul_en" rows="2" class="usulan-dialog-input" placeholder="Contoh: Population by Regency/Municipality in Jawa Tengah Province"></textarea>
            </div>

            <div>
                <label for="usulanFileTabel" class="usulan-dialog-label">
                    Berkas Draf Tabel <span class="text-danger">*</span>
                </label>
                <div class="usulan-series-note">
                    <i class="bi bi-info-circle-fill"></i>
                    <span>Data pada berkas usulan wajib tersedia dalam format <strong>series minimal 5 tahun</strong> secara berturut-turut.</span>
                </div>
                <div id="usulanFileDrop" class="usulan-file-drop">
                    <input type="file" id="usulanFileTabel" name="file_tabel" class="usulan-file-input" accept=".xls,.xlsx,.doc,.docx" required>
                    <div id="usulanFileIdle" class="usulan-upload-row">
                        <div class="usulan-upload-icon">
                            <i class="bi bi-file-earmark-arrow-up"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold text-dark" style="font-size: 0.84rem;">Seret atau pilih berkas draf</div>
                            <div style="font-size: 0.75rem; color: #64748b;">.xls, .xlsx, .doc, .docx (Maks. 10 MB)</div>
                        </div>
                        <span class="usulan-upload-btn">Pilih Berkas</span>
                    </div>
                    <div id="usulanFileSelected" class="d-none">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 min-w-0">
                                <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px; background: #dcfce7; color: #166534;">
                                    <i class="bi bi-file-earmark-excel-fill fs-6"></i>
                                </div>
                                <div class="min-w-0">
                                    <div id="usulanFileName" class="fw-bold text-dark text-truncate" style="font-size: 0.84rem;"></div>
                                    <div id="usulanFileMeta" style="font-size: 0.75rem; color: #166534; font-weight: 500;"></div>
                                </div>
                            </div>
                            <span class="btn btn-sm bg-white border fw-semibold flex-shrink-0" style="font-size: 0.76rem; border-radius: 7px; border-color: #cbd5e1; color: #334155;">Ganti</span>
                        </div>
                    </div>
                </div>
                <div id="usulanFileError" class="usulan-field-error">
                    <i class="bi bi-exclamation-circle"></i>
                    <span>Berkas draf tabel wajib dipilih.</span>
                </div>
            </div>
        </div>

        <div class="usulan-dialog-footer">
            <button type="button" class="usulan-btn-cancel" data-close-usulan command="close" commandfor="modalUsulanTabel">Batal</button>
            <button type="submit" id="btnSubmitUsulan" class="usulan-btn-submit">
                <i class="bi bi-send"></i>
                <span>Kirim Usulan</span>
            </button>
        </div>
    </form>
</dialog>
<?php endif; ?>

<!-- Modal Detail Usulan Tabel (Shared 1 Dialog) -->
<dialog id="modalDetailUsulan" class="usulan-dialog" aria-labelledby="modalDetailUsulanTitle">
    <div class="usulan-dialog-header">
        <div>
            <h1 id="modalDetailUsulanTitle" class="usulan-dialog-title">Detail Usulan Tabel</h1>
            <p id="detailUsulanUnit" class="usulan-dialog-subtitle"></p>
        </div>
        <button type="button" class="usulan-dialog-close" data-close-detail aria-label="Tutup modal">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
    <div class="usulan-dialog-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <span id="detailUsulanBadge" class="opd-status-pill opd-status-wait"></span>
            <a id="detailUsulanTableLink" href="#" class="opd-dl-btn d-none">
                <i class="bi bi-table"></i> Lihat Tabel
            </a>
        </div>

        <div class="p-3 rounded-3 border mb-3" style="background: #f8fafc; border-color: #e2e8f0 !important;">
            <div style="font-size: 0.75rem; font-weight: 600; color: #64748b; margin-bottom: 3px;">Judul Tabel</div>
            <div id="detailUsulanJudulInd" class="fw-bold text-dark" style="font-size: 0.9rem; line-height: 1.4;"></div>
            <div id="detailUsulanJudulEn" class="fst-italic mt-1 d-none" style="font-size: 0.82rem; color: #475569;"></div>
        </div>

        <div class="mb-3">
            <div style="font-size: 0.75rem; font-weight: 600; color: #64748b; margin-bottom: 10px;">Riwayat Status</div>
            <div>
                <div class="detail-tl-item">
                    <div class="detail-tl-dot info"><i class="bi bi-upload"></i></div>
                    <div>
                        <div class="fw-bold text-dark" style="font-size: 0.84rem;">Diajukan oleh Walidata</div>
                        <div id="detailUsulanSubmitMeta" style="font-size: 0.78rem; color: #475569; margin-top: 2px;"></div>
                    </div>
                </div>
                <div class="detail-tl-item">
                    <div id="detailUsulanStatusDot" class="detail-tl-dot wait"><i class="bi bi-clock"></i></div>
                    <div>
                        <div id="detailUsulanStatusTitle" class="fw-bold text-dark" style="font-size: 0.84rem;">Menunggu Telaah Tim BPS</div>
                        <div id="detailUsulanApproveMeta" style="font-size: 0.78rem; color: #475569; margin-top: 2px;"></div>
                    </div>
                </div>
            </div>
        </div>

        <div id="detailUsulanNoteWrap" class="detail-note-box mb-3 d-none">
            <strong class="d-block text-dark mb-1" style="font-size: 0.76rem;">Catatan Tim BPS</strong>
            <span id="detailUsulanNote"></span>
        </div>

        <div id="detailUsulanFileWrap" class="d-none">
            <a id="detailUsulanFileLink" href="#" target="_blank" rel="noopener" class="opd-dl-btn">
                <i class="bi bi-download"></i> Unduh Berkas Draf
            </a>
        </div>
    </div>
    <div class="usulan-dialog-footer">
        <button type="button" class="usulan-btn-cancel" data-close-detail>Tutup</button>
    </div>
</dialog>

<script type="text/javascript">
$(document).ready(function () {
    // =========================================================================
    // FITUR PENCARIAN REAL-TIME CLIENT-SIDE DENGAN TINGGI ADAPTIF
    // Menyaring baris usulan OPD secara instan.
    // Tinggi kartu dan kontainer tabel otomatis menyusut mengikuti jumlah data yang tampak.
    // =========================================================================
    $("#inputSearchUsulan").on("input keyup", function() {
        var value = $(this).val().toLowerCase().trim();
        var $rows = $("#tableUsulanBody tr.usulan-row");
        var visibleCount = 0;

        $rows.each(function() {
            var text = $(this).text().toLowerCase();
            if (text.indexOf(value) > -1) {
                $(this).show();
                visibleCount++;
            } else {
                $(this).hide();
            }
        });
        
        // Handle state jika tidak ada baris yang cocok
        if (visibleCount === 0 && value.length > 0) {
            if ($("#emptySearchState").length === 0) {
                $("#tableUsulanBody").append('<tr id="emptySearchState"><td colspan="6" class="text-center py-5 text-secondary font-weight-bold opacity-7"><i class="bi bi-search fs-2 d-block mb-2 text-muted"></i>Tidak ada usulan yang cocok dengan kata kunci</td></tr>');
            } else {
                $("#emptySearchState").show();
            }
        } else {
            $("#emptySearchState").hide();
        }

        // Jika baris yang tampak sedikit, kembalikan posisi scroll luar ke atas agar tidak ada ruang kosong
        if (visibleCount <= 4 && $('#content').scrollTop() > 0) {
            $('#content').scrollTop(0);
        }
    });

    // =========================================================================
    // MODAL DIALOG TOLAK / HAPUS USULAN TABEL OPD
    // Memuat view konfirmasi hapus aman dari endpoint master_tabel_opd/del/
    // =========================================================================
    $(document).on("click", ".open_modal", function(e) {
        e.preventDefault();
        var m = $(this).attr("id");

        // Tutup dropdown Bootstrap yang aktif
        var dropdownBtn = $(this).closest('.dropdown').find('[data-bs-toggle="dropdown"]')[0];
        if (dropdownBtn) {
            var dd = bootstrap.Dropdown.getInstance(dropdownBtn);
            if (dd) dd.hide();
        }

        // Muat konten konfirmasi via AJAX
        $.ajax({
            url: "<?php echo base_url(); ?>index.php/admin/master_tabel_opd/del/",
            type: "GET",
            data: {delete_id: m},
            success: function (ajaxData) {
                var modalEl = document.getElementById('ModalDelete');
                $(modalEl).html(ajaxData);
                var bsModal = bootstrap.Modal.getOrCreateInstance(modalEl);
                bsModal.show();
            }
        });
    });

    // Bersihkan isi modal dan backdrop saat modal ditutup agar layar tidak terkunci
    $('#ModalDelete').on('hidden.bs.modal', function () {
        $(this).empty();
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open').css({ overflow: '', paddingRight: '' });
    });

    // =========================================================================
    // MODAL DIALOG USULAN TABEL BARU (Native <dialog> + Progressive Fallback)
    // =========================================================================
    var usulanDialog = document.getElementById('modalUsulanTabel');
    if (usulanDialog) {
        if (!('commandForElement' in HTMLButtonElement.prototype)) {
            var btnOpenUsulan = document.getElementById('btnOpenUsulanModal');
            if (btnOpenUsulan) {
                btnOpenUsulan.addEventListener('click', function () {
                    usulanDialog.showModal();
                });
            }
            usulanDialog.querySelectorAll('[data-close-usulan]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    usulanDialog.close();
                });
            });
        }

        var usulanForm = document.getElementById('formUsulanTabel');
        var fileInput = document.getElementById('usulanFileTabel');
        var fileDrop = document.getElementById('usulanFileDrop');
        var fileIdle = document.getElementById('usulanFileIdle');
        var fileSelected = document.getElementById('usulanFileSelected');
        var fileNameEl = document.getElementById('usulanFileName');
        var fileMetaEl = document.getElementById('usulanFileMeta');
        var btnSubmit = document.getElementById('btnSubmitUsulan');

        function updateFilePreview(file) {
            if (file) {
                var sizeKB = file.size / 1024;
                var sizeText = sizeKB >= 1024
                    ? (sizeKB / 1024).toFixed(2) + ' MB'
                    : Math.max(1, Math.round(sizeKB)) + ' KB';
                fileNameEl.textContent = file.name;
                fileMetaEl.textContent = sizeText + ' · Siap dikirim';
                fileIdle.classList.add('d-none');
                fileSelected.classList.remove('d-none');
                fileDrop.classList.add('has-file');
            } else {
                fileIdle.classList.remove('d-none');
                fileSelected.classList.add('d-none');
                fileDrop.classList.remove('has-file');
            }
        }

        if (fileInput && fileDrop) {
            fileInput.addEventListener('change', function () {
                updateFilePreview(this.files && this.files[0] ? this.files[0] : null);
            });
            ['dragenter', 'dragover'].forEach(function (evt) {
                fileDrop.addEventListener(evt, function () { fileDrop.classList.add('is-dragover'); });
            });
            ['dragleave', 'drop'].forEach(function (evt) {
                fileDrop.addEventListener(evt, function () { fileDrop.classList.remove('is-dragover'); });
            });
        }

        if (usulanForm && btnSubmit) {
            var usulanJudulInput = document.getElementById('usulanJudulInd');
            var usulanJudulError = document.getElementById('usulanJudulError');
            var usulanFileInput = document.getElementById('usulanFileTabel');
            var usulanFileDropEl = document.getElementById('usulanFileDrop');
            var usulanFileError = document.getElementById('usulanFileError');

            if (usulanJudulInput) {
                usulanJudulInput.addEventListener('input', function () {
                    if (usulanJudulInput.value.trim() !== '') {
                        usulanJudulInput.classList.remove('is-invalid');
                        if (usulanJudulError) usulanJudulError.classList.remove('show');
                    }
                });
            }
            if (usulanFileInput) {
                usulanFileInput.addEventListener('change', function () {
                    if (usulanFileInput.files && usulanFileInput.files.length > 0) {
                        if (usulanFileDropEl) usulanFileDropEl.classList.remove('is-invalid');
                        if (usulanFileError) usulanFileError.classList.remove('show');
                    }
                });
            }

            usulanForm.addEventListener('submit', function (e) {
                var valid = true;
                if (usulanJudulInput && usulanJudulInput.value.trim() === '') {
                    usulanJudulInput.classList.add('is-invalid');
                    if (usulanJudulError) usulanJudulError.classList.add('show');
                    usulanJudulInput.focus();
                    valid = false;
                }
                if (usulanFileInput && (!usulanFileInput.files || usulanFileInput.files.length === 0)) {
                    if (usulanFileDropEl) usulanFileDropEl.classList.add('is-invalid');
                    if (usulanFileError) usulanFileError.classList.add('show');
                    valid = false;
                }
                if (!valid) {
                    e.preventDefault();
                    return;
                }
                btnSubmit.disabled = true;
                btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span>Mengirim...</span>';
            });
        }

        usulanDialog.addEventListener('close', function () {
            usulanDialog.returnValue = '';
            if (usulanForm) usulanForm.reset();
            var jIn = document.getElementById('usulanJudulInd');
            var jErr = document.getElementById('usulanJudulError');
            var fDrop = document.getElementById('usulanFileDrop');
            var fErr = document.getElementById('usulanFileError');
            if (jIn) jIn.classList.remove('is-invalid');
            if (jErr) jErr.classList.remove('show');
            if (fDrop) fDrop.classList.remove('is-invalid');
            if (fErr) fErr.classList.remove('show');
            updateFilePreview(null);
            if (btnSubmit) {
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = '<i class="bi bi-send"></i><span>Kirim Usulan</span>';
            }
        });
    }

    // =========================================================================
    // MODAL KONFIRMASI & ACC USULAN TABEL (ADMIN BPS - Native <dialog>)
    // =========================================================================
    var reviewDialog = document.getElementById('modalReviewUsulan');
    var conflictDialog = document.getElementById('modalConflictResolution');
    if (reviewDialog) {
        if (!('commandForElement' in HTMLButtonElement.prototype)) {
            reviewDialog.querySelectorAll('[data-close-review]').forEach(function (btn) {
                btn.addEventListener('click', function () { reviewDialog.close(); });
            });
            if (conflictDialog) {
                conflictDialog.querySelectorAll('[data-close-conflict]').forEach(function (btn) {
                    btn.addEventListener('click', function () { conflictDialog.close(); });
                });
            }
        }

        var reviewForm = document.getElementById('formReviewUsulan');
        var noTabelInput = document.getElementById('review_no_tabel');
        var noTabelSuggestion = document.getElementById('review_no_tabel_suggestion');
        var noTabelTimer = null;

        function fetchReviewNoTabelSuggestion() {
            var val = (noTabelInput.value || '').trim();
            var taVal = document.getElementById('review_ta_target').value || '<?= date('Y') ?>';
            if (!val || val.length < 2 || !/^\d+(\.\d*)?/.test(val)) {
                noTabelSuggestion.style.display = 'none';
                noTabelSuggestion.innerHTML = '';
                return;
            }
            clearTimeout(noTabelTimer);
            noTabelTimer = setTimeout(function () {
                var url = "<?= base_url('index.php/admin/ajax_get_last_table_number') ?>?prefix=" + encodeURIComponent(val) + "&tahun=" + encodeURIComponent(taVal);
                fetch(url)
                    .then(function (r) { return r.json(); })
                    .then(function (res) {
                        if (res && res.status) {
                            var isAlreadyNext = (val === res.next_no);
                            var html = '<div class="d-flex align-items-center justify-content-between p-1 ps-2 pe-1 rounded-pill bg-light border mt-2" style="font-size: 11px;">';
                            if (res.has_tables) {
                                html += '<span class="text-secondary"><i class="bi bi-info-circle text-primary me-1"></i>Terakhir <strong class="text-dark">' + res.last_no + '</strong></span>';
                                html += isAlreadyNext
                                    ? '<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1" style="font-size: 10px;">Siap</span>'
                                    : '<button type="button" class="btn btn-xs rounded-pill mb-0 py-1 px-2 btn-apply-no-tabel-opd text-white fw-bold shadow-none" data-next="' + res.next_no + '" style="font-size: 10px; background: #154679; border: none;">Gunakan ' + res.next_no + '</button>';
                            } else {
                                html += '<span class="text-muted"><i class="bi bi-plus-circle text-success me-1"></i>Sub-bab baru</span>';
                                html += '<button type="button" class="btn btn-xs rounded-pill mb-0 py-1 px-2 btn-apply-no-tabel-opd text-white fw-bold shadow-none" data-next="' + res.next_no + '" style="font-size: 10px; background: #198754; border: none;">Gunakan ' + res.next_no + '</button>';
                            }
                            html += '</div>';
                            noTabelSuggestion.innerHTML = html;
                            noTabelSuggestion.style.display = 'block';
                        } else {
                            noTabelSuggestion.style.display = 'none';
                            noTabelSuggestion.innerHTML = '';
                        }
                    })
                    .catch(function () {
                        noTabelSuggestion.style.display = 'none';
                        noTabelSuggestion.innerHTML = '';
                    });
            }, 220);
        }

        noTabelInput.addEventListener('input', fetchReviewNoTabelSuggestion);
        noTabelInput.addEventListener('keyup', fetchReviewNoTabelSuggestion);
        noTabelSuggestion.addEventListener('click', function (e) {
            var btn = e.target.closest('.btn-apply-no-tabel-opd');
            if (btn) {
                e.preventDefault();
                noTabelInput.value = btn.getAttribute('data-next') || '';
                fetchReviewNoTabelSuggestion();
            }
        });

        $(document).on('click', '.btn-review-usulan', function () {
            var id = $(this).data('id');
            var $btn = $(this);
            var origHtml = $btn.html();
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');

            fetch("<?= base_url('index.php/admin/master_tabel_opd/edt') ?>/" + encodeURIComponent(id) + "?format=json", {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                $btn.prop('disabled', false).html(origHtml);
                if (!res || !res.status || !res.datpil) {
                    alert((res && res.message) || 'Gagal memuat detail usulan.');
                    return;
                }
                var d = res.datpil;
                var linkedM = res.linked_m || null;
                var linkedT = res.linked_t || null;
                var ta = res.ta || '<?= date('Y') ?>';
                var defPer = res.default_periode || ta;

                document.getElementById('review_idp').value = d.id || '';
                document.getElementById('review_conflict_resolution').value = '';
                document.getElementById('review_ta_target').value = ta;
                document.getElementById('review_ta_display').value = 'Tahun ' + ta;
                document.getElementById('modalReviewSubtitle').textContent = 'Periksa dan lengkapi rincian sebelum menyetujui usulan masuk ke Master Tabel DDA Tahun ' + ta + '.';

                document.getElementById('review_exclude_id').value = (linkedM && linkedM.id) ? linkedM.id : '';
                document.getElementById('review_exclude_id_tabel').value = (linkedM && linkedM.id) ? linkedM.id : '';
                document.getElementById('review_judul_ind').value = d.judul_ind || '';
                document.getElementById('review_judul_en').value = d.judul_en || '';
                document.getElementById('review_no_tabel').value = (linkedM && linkedM.no_tabel) ? linkedM.no_tabel : '';
                document.getElementById('review_periode_id').value = defPer;
                document.getElementById('review_periode_en').value = defPer;
                document.getElementById('review_link_tabel').value = '';
                document.getElementById('review_link_sebelumnya').value = '';
                document.getElementById('review_file_tabel').value = '';

                var selOpd = document.getElementById('review_id_unitkerja');
                selOpd.innerHTML = '';
                var targetUnit = (d.id_unitkerja || '').trim().toLowerCase();
                (res.list_opd || []).forEach(function (opd) {
                    var opt = document.createElement('option');
                    opt.value = opd.id_unitkerja;
                    opt.textContent = opd.unitkerja_ind + ' (' + opd.id_unitkerja + ')';
                    if ((opd.id_unitkerja || '').trim().toLowerCase() === targetUnit) {
                        opt.selected = true;
                    }
                    selOpd.appendChild(opt);
                });

                var banner = document.getElementById('reviewLinkedBanner');
                if (linkedT) {
                    document.getElementById('reviewLinkedTitle').textContent = 'Tabel Telah Terdaftar di DDA Tahun ' + ta + ' (Nomor: ' + ((linkedM && linkedM.no_tabel) || '-') + ')';
                    banner.classList.remove('d-none');
                } else {
                    banner.classList.add('d-none');
                }

                var fileWrap = document.getElementById('reviewExistingFileWrap');
                if (d.file_tabel) {
                    document.getElementById('reviewExistingFileLink').href = "<?= base_url('upload/tabel_usulan') ?>/" + encodeURIComponent(d.file_tabel);
                    document.getElementById('reviewExistingFileName').textContent = d.file_tabel;
                    fileWrap.classList.remove('d-none');
                } else {
                    fileWrap.classList.add('d-none');
                }

                fetchReviewNoTabelSuggestion();
                reviewDialog.showModal();
            })
            .catch(function () {
                $btn.prop('disabled', false).html(origHtml);
                alert('Terjadi kesalahan saat memuat data usulan.');
            });
        });

        reviewForm.addEventListener('submit', function () {
            var conflictRes = document.getElementById('review_conflict_resolution');
            if (conflictRes) {
                conflictRes.value = 'none';
            }
            return true;
        });

        if (conflictDialog) {
            var cardShift = document.getElementById('card_opt_shift');
            var cardCollab = document.getElementById('card_opt_collab');
            var radioShift = document.getElementById('radio_opt_shift');
            var radioCollab = document.getElementById('radio_opt_collab');
            cardShift.addEventListener('click', function () {
                radioShift.checked = true;
                cardShift.classList.add('active');
                cardCollab.classList.remove('active');
            });
            cardCollab.addEventListener('click', function () {
                radioCollab.checked = true;
                cardCollab.classList.add('active');
                cardShift.classList.remove('active');
            });
            document.getElementById('btn_confirm_conflict').addEventListener('click', function () {
                var selected = conflictDialog.querySelector('input[name="conflict_choice"]:checked');
                document.getElementById('review_conflict_resolution').value = selected ? selected.value : 'shift';
                conflictDialog.close();
                reviewForm.submit();
            });
            conflictDialog.addEventListener('close', function () {
                conflictDialog.returnValue = '';
            });
        }

        reviewDialog.addEventListener('close', function () {
            reviewDialog.returnValue = '';
            noTabelSuggestion.style.display = 'none';
            noTabelSuggestion.innerHTML = '';
        });
    }

    // Modal Detail Usulan (shared 1 dialog)
    var detailDialog = document.getElementById('modalDetailUsulan');
    if (detailDialog) {
        document.addEventListener('click', function (e) {
            var trigger = e.target.closest('.btn-open-detail-usulan');
            if (!trigger) return;
            var raw = trigger.getAttribute('data-detail') || '{}';
            var d = {};
            try { d = JSON.parse(raw); } catch (err) { return; }

            var isApproved = String(d.is_setujui) === '1';
            document.getElementById('detailUsulanUnit').textContent = d.unitkerja || '';
            document.getElementById('detailUsulanJudulInd').textContent = d.judul_ind || '-';

            var enEl = document.getElementById('detailUsulanJudulEn');
            if (d.judul_en) {
                enEl.textContent = d.judul_en;
                enEl.classList.remove('d-none');
            } else {
                enEl.textContent = '';
                enEl.classList.add('d-none');
            }

            var badgeEl = document.getElementById('detailUsulanBadge');
            var statusDot = document.getElementById('detailUsulanStatusDot');
            var statusTitle = document.getElementById('detailUsulanStatusTitle');
            var approveMeta = document.getElementById('detailUsulanApproveMeta');
            var tableLink = document.getElementById('detailUsulanTableLink');

            if (isApproved) {
                badgeEl.className = 'opd-status-pill opd-status-ok';
                badgeEl.innerHTML = '<i class="bi bi-check-circle-fill"></i> Disetujui';
                statusDot.className = 'detail-tl-dot done';
                statusDot.innerHTML = '<i class="bi bi-check-lg"></i>';
                statusTitle.textContent = 'Disetujui oleh Tim BPS';
                var appParts = [];
                if (d.approved_by) appParts.push(d.approved_by);
                if (d.approved_at) appParts.push(d.approved_at);
                approveMeta.textContent = appParts.length ? appParts.join(' · ') : 'Tanggal persetujuan belum tercatat.';
                if (d.table_url) {
                    tableLink.setAttribute('href', d.table_url);
                    tableLink.classList.remove('d-none');
                } else {
                    tableLink.classList.add('d-none');
                }
            } else {
                badgeEl.className = 'opd-status-pill opd-status-wait';
                badgeEl.innerHTML = '<i class="bi bi-clock"></i> Menunggu Telaah';
                statusDot.className = 'detail-tl-dot wait';
                statusDot.innerHTML = '<i class="bi bi-clock"></i>';
                statusTitle.textContent = 'Menunggu Telaah Tim BPS';
                approveMeta.textContent = 'Belum ada tanggal persetujuan.';
                tableLink.classList.add('d-none');
            }

            var subParts = [];
            if (d.addby) subParts.push(d.addby);
            if (d.created_at) subParts.push(d.created_at);
            document.getElementById('detailUsulanSubmitMeta').textContent = subParts.length ? subParts.join(' · ') : '-';

            var noteWrap = document.getElementById('detailUsulanNoteWrap');
            var noteEl = document.getElementById('detailUsulanNote');
            if (d.catatan) {
                noteEl.textContent = d.catatan;
                noteWrap.classList.remove('d-none');
            } else {
                noteEl.textContent = '';
                noteWrap.classList.add('d-none');
            }

            var fileWrap = document.getElementById('detailUsulanFileWrap');
            var fileLink = document.getElementById('detailUsulanFileLink');
            if (d.file_url) {
                fileLink.setAttribute('href', d.file_url);
                fileWrap.classList.remove('d-none');
            } else {
                fileWrap.classList.add('d-none');
            }

            if (typeof detailDialog.showModal === 'function') {
                detailDialog.showModal();
            }
        });

        detailDialog.querySelectorAll('[data-close-detail]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                detailDialog.close();
            });
        });
        detailDialog.addEventListener('click', function (e) {
            if (e.target === detailDialog) {
                detailDialog.close();
            }
        });
    }
});
</script>
