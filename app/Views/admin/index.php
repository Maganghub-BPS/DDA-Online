<?php
$docRoleKey = function_exists('current_user_role') ? current_user_role() : '';
$docPageKey = isset($page) && is_scalar($page) ? (string) $page : 'dashboard';
$docTitleMap = [
    'dashboard'          => 'Dashboard',
    'd_amain'            => 'Dashboard',
    'l_dda'              => ($docRoleKey === 'walidata_opd') ? 'Lihat Data DDA' : 'Input Data DDA',
    'l_dda_admin'        => ($docRoleKey === 'lo') ? 'Pemeriksaan Data DDA' : 'Input Data DDA',
    'l_dda_new'          => 'Input Data DDA Baru',
    'l_dda_periksa'      => ($docRoleKey === 'walidata_opd') ? 'Lihat Data DDA' : (($docRoleKey === 'walidata_vertikal') ? 'Input Data DDA' : 'Pemeriksaan Data DDA'),
    'l_master_tabel'     => 'Master Tabel DDA',
    'l_master_bab'       => 'Master Bab & Sub-Bab',
    'f_master_tabel'     => 'Form Master Tabel',
    'l_master_dimensi'   => 'Master Dimensi Tabel',
    'l_master_tabel_opd' => (session()->get('admin_unitkerja') !== 'bps') ? 'Usulan Tabel Baru' : 'Review Usulan Tabel',
    'l_unitkerja'        => 'Master Instansi',
    'f_unitkerja'        => 'Form Master Instansi',
    'l_manage_admin'     => 'Manajemen User',
    'f_manage_admin'     => 'Form Manajemen User',
    'l_master_tim'       => 'Master Tim',
    'f_pengguna'         => 'Instansi Pengguna',
    'l_forum'            => 'Forum Diskusi',
    'l_forum_topik'      => in_array($docRoleKey, ['walidata_opd', 'walidata_vertikal'], true) ? 'Forum Diskusi' : 'Forum Topik',
    'l_forum_komen'      => 'Forum Komentar',
    'l_oi'               => 'Organization Info',
    'report'             => 'Laporan Rekap',
    'v_export_excel'     => 'Export Excel Multi-Tabel',
    'matching_pdf'       => 'Matching PDF',
    'f_passwod'          => 'Ganti Password',
    'f_profil'           => 'Profil Saya',
    'v_portal_tabel'     => 'View Portal Tabel',
    'v_preview_bulk'     => 'Preview Bulk Update',
    'f_generator_tabel'  => 'Generator Tabel Dinamis',
    'v_tabel_dinamis'    => 'View Tabel Dinamis',
    'l_log_aktivitas'    => 'Log Aktivitas',
    'l_dokumen_surat'    => 'Surat Pengantar',
];
$docPageTitle = $docTitleMap[$docPageKey] ?? ucfirst(str_replace('_', ' ', $docPageKey));
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title><?= esc($docPageTitle) ?> — AKSARA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="utf-8">
    <meta name="<?= csrf_token() ?>" content="<?= csrf_hash() ?>" id="meta-csrf">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" integrity="sha384-XGjxtQfXaH2tnPFa9x+ruJTuLE3Aa6LhHSWRr1XeTyhezb4abCG4ccI5AkVDxqC+" crossorigin="anonymous">
    <!-- Google Fonts Preconnect & Stylesheet -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo base_url('aset/images/logo-aksara.png'); ?>?v=1.0">
    <link rel="shortcut icon" type="image/png" href="<?php echo base_url('aset/images/logo-aksara.png'); ?>?v=1.0">

    <!-- jQuery (dan jQuery UI hanya dimuat di halaman Master Dimensi yang membutuhkan .sortable) -->
    <script src="<?php echo base_url(); ?>aset/js/jquery.min.js?v=3.7.1"></script>
    <?php if (strpos((string) ($page ?? ''), 'dimensi') !== false): ?>
        <link rel="stylesheet" href="<?php echo base_url(); ?>aset/js/jquery/jquery-ui.css?v=1.14.1" />
        <script src="<?php echo base_url(); ?>aset/js/jquery/jquery-ui.js?v=1.14.1"></script>
    <?php endif; ?>
    <script>
        // Registrasi global CSRF X-CSRF-TOKEN seketika setelah jQuery termuat
        // agar AJAX di $(document).ready() view anak (mis. trigger_export=1) selalu membawa token valid.
        (function() {
            var csrfName = '<?= csrf_token() ?>';
            var csrfFallback = '<?= csrf_hash() ?>';
            window.getLatestCsrfHash = function() {
                var metaEl = document.getElementById('meta-csrf');
                return (metaEl && metaEl.getAttribute('content')) ? metaEl.getAttribute('content') : csrfFallback;
            };
            if (window.jQuery) {
                jQuery.ajaxSetup({
                    beforeSend: function(xhr, settings) {
                        if (!/^(GET|HEAD|OPTIONS|TRACE)$/i.test(settings.type) && !this.crossDomain) {
                            xhr.setRequestHeader('X-CSRF-TOKEN', window.getLatestCsrfHash());
                        }
                    }
                });
            }
        })();
    </script>

    <!-- Chart Libraries - Conditional Load (Hanya di Dashboard) -->
    <?php if ($page == 'd_amain' || $page == 'dashboard'): ?>
        <script src="<?php echo base_url(); ?>aset/js/highcharts.js"></script>
        <script src="<?php echo base_url(); ?>aset/js/highcharts-3d.js"></script>
        <script src="<?php echo base_url(); ?>aset/js/exporting.js"></script>
        <script src="<?php echo base_url(); ?>aset/js/solid-gauge.js"></script>
    <?php endif; ?>

    <!-- Bootstrap 5 JS Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js" integrity="sha384-YB/DdIkloKoRpclWB8bNcYXWakt57USgtQPDzvnIDHYU0lasD5eWlXVo1S4ODukY" crossorigin="anonymous"></script>

    <?php if (($page ?? '') !== 'matching_pdf'): ?>
    <style>
        @view-transition {
            navigation: auto;
        }
        ::view-transition-old(root),
        ::view-transition-new(root) {
            animation-duration: 115ms;
            animation-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
        }
        @media (min-width: 992px) {
            aside#sidebar {
                view-transition-name: admin-sidebar;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            ::view-transition-group(*),
            ::view-transition-old(*),
            ::view-transition-new(*) {
                animation-duration: 0.01ms !important;
            }
        }
    </style>
    <?php endif; ?>

    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 85px;
            --sidebar-bg: #ffffff;
            --sidebar-hover: rgba(21, 70, 121, 0.06);
            --primary-color: #154679;
            --content-bg: #f5f7f9;
            --bs-primary: #154679;
            --bs-primary-rgb: 21, 70, 121;
            --bs-link-color: #154679;
            --bs-link-hover-color: #0f355c;
            /* AKSARA Type Scale (6 tingkat baku) */
            --fs-2xs: 0.6875rem; /* 11px — micro label, badge kecil, section label */
            --fs-xs:  0.75rem;   /* 12px — label form, thead, metadata, caption */
            --fs-sm:  0.8125rem; /* 13px — isi tabel kompak, tombol sm, dropdown filter */
            --fs-md:  0.875rem;  /* 14px — body standar, input form, menu sidebar */
            --fs-lg:  1.05rem;   /* 17px — subjudul kartu, modal title */
            --fs-xl:  1.25rem;   /* 20px — judul halaman / kartu utama */
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: var(--content-bg);
        }

        /* ===== OVERRIDE BOOTSTRAP PRIMARY ===== */
        .text-primary {
            color: #154679 !important;
        }

        .text-primary-orange {
            color: #154679 !important;
        }

        .bg-primary {
            background-color: #154679 !important;
        }

        .bg-primary-orange {
            background-color: #154679 !important;
        }

        .bg-primary-subtle,
        .bg-primary-soft {
            background-color: rgba(21, 70, 121, 0.08) !important;
        }

        .border-primary-subtle,
        .border-primary-soft {
            border-color: rgba(21, 70, 121, 0.2) !important;
        }

        .shadow-primary {
            box-shadow: 0 4px 6px rgba(21, 70, 121, 0.11), 0 1px 3px rgba(21, 70, 121, 0.08) !important;
        }

        .btn-primary {
            background-color: #154679 !important;
            border-color: #154679 !important;
        }

        .btn-primary:hover {
            background-color: #0f355c !important;
            border-color: #0b2847 !important;
        }

        .btn-outline-primary {
            color: #154679 !important;
            border-color: #154679 !important;
        }

        .btn-outline-primary:hover {
            background-color: #154679 !important;
            border-color: #154679 !important;
            color: #fff !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #154679;
            box-shadow: 0 0 0 0.25rem rgba(21, 70, 121, 0.15);
        }

        a {
            color: #154679;
        }

        a:hover {
            color: #0f355c;
        }

        /* ===== PAGINATION ORANGE OVERRIDE ===== */
        .pagination .page-link {
            transition: all 0.2s;
            color: #64748b;
            border-radius: 6px;
        }

        .pagination .page-item.active .page-link {
            background-color: #154679 !important;
            border-color: #154679 !important;
            color: #fff !important;
            box-shadow: 0 4px 6px rgba(21, 70, 121, 0.2) !important;
        }

        .pagination .page-link:hover {
            background-color: #f8f9fa;
            color: #154679;
        }

        .pagination .page-link:focus {
            box-shadow: 0 0 0 0.25rem rgba(21, 70, 121, 0.1) !important;
        }

        /* ===== CORE ADMIN TYPOGRAPHY & TABLE UTILITIES (MENCEGAH FOUC / LAYOUT JUMP) ===== */
        .ls-1 { letter-spacing: 0.8px; }
        .text-xxs { font-size: var(--fs-xs) !important; }
        .text-xs { font-size: var(--fs-sm) !important; }
        .text-sm { font-size: var(--fs-md) !important; }
        .font-weight-bolder { font-weight: 800 !important; }

        .border-radius-2xl { border-radius: 1.25rem !important; }
        .border-radius-lg { border-radius: 0.6rem !important; }
        .border-radius-md { border-radius: 0.4rem !important; }

        /* Global Sticky Header & Slim Scrollbar untuk Tabel Admin */
        .table-scroll-container {
            flex: 1 1 auto;
            overflow-y: auto;
            overflow-x: auto;
            position: relative;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 #f1f5f9;
        }

        .table-scroll-container thead th,
        .table-sticky-header thead th {
            position: sticky;
            top: 0;
            z-index: 10;
            background-color: #f8fafc !important;
            box-shadow: inset 0 -2px 0 #e2e8f0;
            vertical-align: middle !important;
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

        /* ===== WRAPPER LAYOUT ===== */
        #wrapper {
            display: flex;
            height: 100vh;
            width: 100%;
            max-width: 100vw;
            overflow: hidden;
        }

        /* ===== SIDEBAR (FIXED / TIDAK IKUT TERSCROLL) ===== */
        #sidebar {
            min-width: var(--sidebar-width);
            max-width: var(--sidebar-width);
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            border-right: 1px solid #e2e8f0;
            box-shadow: 2px 0 8px rgba(0, 0, 0, 0.03);
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            height: 100vh;
            flex-shrink: 0;
            position: relative;
            z-index: 1000;
        }

        .sidebar-header {
            height: 70px;
            padding: 0 20px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .sidebar-header img {
            height: 42px;
            width: auto;
            object-fit: contain;
            flex-shrink: 0;
        }

        .sidebar-header .brand-text {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 1.55rem;
            color: #154679;
            letter-spacing: -0.5px;
            line-height: 1.1;
        }

        .sidebar-menu {
            flex-grow: 1;
            overflow-y: auto;
            padding: 14px 12px 18px;
        }

        .sidebar-menu::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-menu::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 4px;
        }

        .menu-label {
            padding: 16px 12px 8px;
            font-size: var(--fs-2xs);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #94a3b8;
        }

        .menu-label:first-child {
            padding-top: 6px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 12px;
            color: #475569;
            text-decoration: none;
            font-size: var(--fs-md);
            font-weight: 600;
            transition: background-color 0.18s ease, color 0.18s ease;
            border-radius: 10px;
            margin: 3px 0;
        }

        .sidebar-link:hover {
            background: #f1f5f9;
            color: var(--primary-color);
            text-decoration: none;
        }

        .sidebar-link.active {
            background: rgba(21, 70, 121, 0.10);
            color: var(--primary-color);
            font-weight: 700;
        }

        .sidebar-link svg.sidebar-icon {
            width: 20px;
            height: 20px;
            stroke-width: 2.2;
            flex-shrink: 0;
        }

        .sidebar-link.active svg.sidebar-icon {
            stroke-width: 2.5;
        }

        .sidebar-footer {
            padding: 10px 20px;
            border-top: 1px solid #f1f5f9;
        }

        .sidebar-footer-text {
            font-size: 0.75rem;
            color: #94a3b8;
        }

        .sidebar-footer .badge {
            background: rgba(21, 70, 121, 0.1);
            color: var(--primary-color);
            font-weight: 600;
            font-size: 0.7rem;
            padding: 4px 10px;
            border-radius: 6px;
        }

        .sidebar-copyright {
            font-size: 0.72rem;
            color: #94a3b8;
            line-height: 1.35;
        }

        /* ===== MAIN CONTENT AREA (HANYA SECTION INI YANG SCROLLABLE) ===== */
        #content {
            flex: 1 1 0%;
            display: flex;
            flex-direction: column;
            height: 100vh;
            min-width: 0;
            max-width: 100%;
            overflow-y: auto;
            overflow-x: hidden;
            transition: all 0.35s ease;
            position: relative;
        }

        #content::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        #content::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        #content::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        #content::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .form-control::placeholder,
        input::placeholder,
        textarea::placeholder {
            color: #64748b !important;
            opacity: 0.45 !important;
        }

        /* ===== TOP NAVBAR ===== */
        .top-navbar {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 30px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            position: sticky;
            top: 0;
            z-index: 999;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            flex-shrink: 0;
        }

        .sidebar-toggle {
            position: absolute;
            right: -14px;
            top: 21px;
            width: 28px;
            height: 28px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 50%;
            padding: 0;
            color: #64748b;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
            z-index: 1010;
        }

        .sidebar-toggle:hover {
            background: #eef4fb;
            color: var(--primary-color);
            border-color: var(--primary-color);
            box-shadow: 0 3px 10px rgba(21, 70, 121, 0.16);
        }

        .sidebar-toggle i {
            font-size: 0.78rem;
            line-height: 1;
            transition: transform 0.25s ease;
        }

        .navbar-greeting {
            font-size: 0.9rem;
            color: #64748b;
            margin-left: 0;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--primary-color);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
            box-shadow: 0 4px 6px rgba(21, 70, 121, 0.25);
        }

        .user-info {
            text-align: right;
            margin-right: 10px;
        }

        .user-info .user-name {
            font-weight: 600;
            color: #1e293b;
            font-size: var(--fs-md);
            line-height: 1.25;
        }

        .user-info .user-role {
            font-size: var(--fs-2xs);
            font-weight: 600;
            letter-spacing: 0.4px;
            color: #64748b;
            line-height: 1.1;
        }

        .btn-year-switcher {
            height: 38px;
            padding: 0 12px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #1e293b;
            font-size: var(--fs-sm);
            font-weight: 600;
            font-variant-numeric: tabular-nums;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: all 0.15s ease;
        }

        .btn-year-switcher:hover,
        .btn-year-switcher[aria-expanded="true"] {
            background: #eef4fb;
            border-color: #cbd5e1;
            color: var(--primary-color);
        }

        .btn-year-switcher::after,
        .user-trigger::after {
            display: none !important;
        }

        .year-dropdown-menu {
            min-width: 170px;
            padding: 6px;
            border-radius: 12px;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12) !important;
            margin-top: 8px !important;
        }

        .year-dropdown-menu .dropdown-header {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            padding: 6px 10px;
        }

        .year-dropdown-menu .dropdown-item {
            border-radius: 8px;
            padding: 7px 10px;
            font-size: 0.85rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .navbar-divider {
            width: 1px;
            height: 24px;
            background: #e2e8f0;
            margin: 0 10px;
        }

        .user-trigger {
            padding: 4px 10px 4px 12px;
            border-radius: 12px;
            border: 1px solid transparent;
            transition: all 0.15s ease;
        }

        .user-trigger:hover,
        .user-trigger[aria-expanded="true"] {
            background: #f8fafc;
            border-color: #e2e8f0;
        }

        .user-dropdown-menu {
            min-width: 240px;
            padding: 8px;
            border-radius: 14px;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.12) !important;
            margin-top: 10px !important;
        }

        .user-dropdown-header {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            margin-bottom: 6px;
            background: #f8fafc;
            border-radius: 10px;
        }

        .user-dropdown-header .user-avatar-sm {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: var(--primary-color);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
            flex-shrink: 0;
        }

        .user-dropdown-menu .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            border-radius: 8px;
            font-size: 0.86rem;
            font-weight: 500;
            color: #334155;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .user-dropdown-menu .dropdown-item:hover {
            background-color: #f1f5f9;
            color: #0f172a;
        }

        .user-dropdown-menu .dropdown-icon {
            width: 28px;
            height: 28px;
            border-radius: 7px;
            background: #eef4fb;
            color: var(--primary-color);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.88rem;
            flex-shrink: 0;
        }

        .user-dropdown-menu .dropdown-item.logout-item {
            color: #dc3545;
        }

        .user-dropdown-menu .dropdown-item.logout-item:hover {
            background-color: rgba(220, 53, 69, 0.08);
            color: #b02a37;
        }

        .user-dropdown-menu .dropdown-item.logout-item .dropdown-icon {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }

        .user-dropdown-menu .dropdown-divider {
            margin: 6px 4px;
            border-color: #f1f5f9;
        }

        .user-info .user-role {
            font-size: 0.72rem;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            flex-grow: 1;
            padding: 20px 24px;
            min-width: 0;
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
            min-height: 0;
            display: flex;
            flex-direction: column;
        }

        .content-body {
            min-width: 0;
            width: 100%;
            max-width: 100%;
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        /* Penyesuaian tinggi kartu tabel agar pas dengan viewport tanpa memicu scroll luar (specificity > inline view <style>) */
        body #wrapper #content .main-content {
            padding: 16px 24px !important;
        }
        body #wrapper #content #mainDdaAdminCard,
        body #wrapper #content #mainDdaPeriksaCard,
        body #wrapper #content #mainForumCard,
        body #wrapper #content #mainManageAdminCard,
        body #wrapper #content #mainMasterTabelCard,
        body #wrapper #content #mainMasterTabelOpdCard,
        body #wrapper #content #mainMasterTimCard,
        body #wrapper #content #mainMasterOpdCard,
        body #wrapper #content #mainReportCard,
        body #wrapper #content #mainSuratCard {
            max-height: calc(100vh - 106px) !important;
        }
        body #wrapper #content #mainReportCard {
            height: calc(100vh - 106px) !important;
            min-height: 0 !important;
        }
        body #wrapper #content #mainDdaAdminCard > .card-body,
        body #wrapper #content #mainDdaPeriksaCard > .card-body,
        body #wrapper #content #mainForumCard > .card-body,
        body #wrapper #content #mainManageAdminCard > .card-body,
        body #wrapper #content #mainMasterTabelCard > .card-body,
        body #wrapper #content #mainMasterTabelOpdCard > .card-body,
        body #wrapper #content #mainMasterTimCard > .card-body,
        body #wrapper #content #mainMasterOpdCard > .card-body,
        body #wrapper #content #mainReportCard > .card-body,
        body #wrapper #content #mainSuratCard > .card-body {
            min-height: 0 !important;
            overflow: hidden !important;
            display: flex !important;
            flex-direction: column !important;
        }
        body #wrapper #content #mainDdaAdminCard .table-scroll-container,
        body #wrapper #content #mainDdaPeriksaCard .table-scroll-container,
        body #wrapper #content #mainForumCard .table-scroll-container,
        body #wrapper #content #mainManageAdminCard .table-scroll-container,
        body #wrapper #content #mainMasterTabelCard .table-scroll-container,
        body #wrapper #content #mainMasterTabelOpdCard .table-scroll-container,
        body #wrapper #content #mainMasterTimCard .table-scroll-container,
        body #wrapper #content #mainMasterOpdCard .table-scroll-container,
        body #wrapper #content #mainReportCard .table-scroll-container,
        body #wrapper #content #mainSuratCard .table-scroll-container {
            max-height: none !important;
            flex: 1 1 auto !important;
            min-height: 0 !important;
        }

        .breadcrumb-container {
            margin-bottom: 16px;
        }

        .breadcrumb-container .page-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            color: #1e293b;
            font-size: 1.5rem;
            margin-bottom: 4px;
        }

        .breadcrumb-container .breadcrumb {
            background: none;
            padding: 0;
            margin: 0;
            font-size: 0.82rem;
        }

        .breadcrumb-container .breadcrumb-item a {
            color: #94a3b8;
            text-decoration: none;
        }

        .breadcrumb-container .breadcrumb-item.active {
            color: var(--primary-color);
        }

        /* ===== DESKTOP SIDEBAR COLLAPSE ===== */
        @media (min-width: 769px) {
            html.sidebar-precollapsed #sidebar,
            html.sidebar-precollapsed #content,
            html.sidebar-precollapsed .sidebar-toggle,
            html.sidebar-precollapsed #sidebar * {
                transition: none !important;
            }

            #sidebar.active,
            html.sidebar-precollapsed #sidebar {
                min-width: var(--sidebar-collapsed-width);
                max-width: var(--sidebar-collapsed-width);
                width: var(--sidebar-collapsed-width);
            }

            #sidebar.active .link-text,
            #sidebar.active .menu-label,
            #sidebar.active .sidebar-footer-text,
            #sidebar.active .sidebar-copyright,
            #sidebar.active .brand-text,
            html.sidebar-precollapsed #sidebar .link-text,
            html.sidebar-precollapsed #sidebar .menu-label,
            html.sidebar-precollapsed #sidebar .sidebar-footer-text,
            html.sidebar-precollapsed #sidebar .sidebar-copyright,
            html.sidebar-precollapsed #sidebar .brand-text {
                display: none;
            }

            #sidebar.active .sidebar-header,
            html.sidebar-precollapsed #sidebar .sidebar-header {
                justify-content: center;
                padding: 0 10px;
            }

            #sidebar.active .sidebar-link,
            html.sidebar-precollapsed #sidebar .sidebar-link {
                justify-content: center;
                padding: 10px;
            }

            #sidebar.active .sidebar-link svg.sidebar-icon,
            html.sidebar-precollapsed #sidebar .sidebar-link svg.sidebar-icon {
                width: 23px;
                height: 23px;
                stroke-width: 2.3;
            }

            #sidebar.active .sidebar-link.active svg.sidebar-icon,
            html.sidebar-precollapsed #sidebar .sidebar-link.active svg.sidebar-icon {
                stroke-width: 2.6;
            }

            #sidebar.active .sidebar-footer,
            html.sidebar-precollapsed #sidebar .sidebar-footer {
                text-align: center;
            }
        }

        /* ===== MOBILE SIDEBAR ===== */
        @media (max-width: 768px) {
            #sidebar {
                margin-left: calc(-1 * var(--sidebar-width));
                position: fixed;
                height: 100vh;
            }

            #sidebar.active {
                margin-left: 0;
            }

            #sidebar .sidebar-toggle {
                right: -38px;
            }

            #sidebar.active .sidebar-toggle {
                right: -14px;
            }

            .top-navbar {
                padding: 0 16px 0 48px;
            }

            .main-content {
                padding: 20px 16px;
            }

            .navbar-greeting {
                display: none;
            }
        }

        /* ===== GLOBAL CARD STYLES ===== */
        .card {
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }

        /* Year switcher button */
        .btn-white {
            background: #ffffff;
            color: #334155;
            border: 1px solid #e2e8f0;
        }

        .btn-white:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        /* Hilangkan focus ring saat kotak pencarian bg-light border-0 diklik */
        .input-group .form-control.bg-light.border-0:focus {
            box-shadow: none !important;
            outline: none !important;
        }

        /* SweetAlert2 Konfirmasi Ringkas Tema AKSARA */
        .swal2-aksara .swal2-icon {
            transform: scale(0.68);
            margin: 0.1rem auto 0.1rem !important;
        }
        .swal2-aksara .swal2-title {
            font-size: 1rem !important;
            font-weight: 700 !important;
            color: #1e293b !important;
            padding: 0.2rem 0 0 !important;
        }
        .swal2-aksara .swal2-html-container {
            font-size: 0.8rem !important;
            color: #64748b !important;
            line-height: 1.45 !important;
            margin: 0.35rem 0 0.9rem !important;
            padding: 0 !important;
        }
        .swal2-aksara .swal2-actions {
            margin: 0 !important;
            gap: 0.5rem !important;
        }
        .swal2-aksara .btn {
            font-size: 0.8rem !important;
            padding: 0.42rem 1rem !important;
            border-radius: 8px !important;
        }
        /* Palet kalem tanpa warna neon untuk seluruh SweetAlert2 & Alert Bootstrap */
        .swal2-popup .btn-danger,
        .swal2-popup .swal2-confirm[style*="dc3545"],
        .swal2-popup .swal2-confirm[style*="ef4444"] {
            background-color: #b91c3c !important;
            border-color: #b91c3c !important;
            color: #ffffff !important;
        }
        .swal2-popup .btn-danger:hover {
            background-color: #9f1239 !important;
            border-color: #9f1239 !important;
        }
        .swal2-popup .btn-success {
            background-color: #047857 !important;
            border-color: #047857 !important;
            color: #ffffff !important;
        }
        .swal2-popup .btn-warning {
            background-color: #b45309 !important;
            border-color: #b45309 !important;
            color: #ffffff !important;
        }
        .swal2-popup .btn-light,
        .swal2-popup .swal2-cancel {
            background-color: #f1f5f9 !important;
            border-color: #e2e8f0 !important;
            color: #334155 !important;
        }
        .swal2-popup .swal2-icon.swal2-warning {
            border-color: #b45309 !important;
            color: #b45309 !important;
        }
        .swal2-popup .swal2-icon.swal2-error {
            border-color: #b91c3c !important;
            color: #b91c3c !important;
        }
        .swal2-popup .swal2-icon.swal2-error [class^="swal2-x-mark-line"] {
            background-color: #b91c3c !important;
        }
        .swal2-popup .swal2-icon.swal2-success {
            border-color: #047857 !important;
            color: #047857 !important;
        }
        .swal2-popup .swal2-icon.swal2-success [class^="swal2-success-line"] {
            background-color: #047857 !important;
        }
        .swal2-popup .swal2-icon.swal2-info {
            border-color: #154679 !important;
            color: #154679 !important;
        }
        .swal2-popup .swal2-icon.swal2-question {
            border-color: #475569 !important;
            color: #475569 !important;
        }
        .content-body .alert-success {
            background-color: #ecfdf5 !important;
            border-color: #a7f3d0 !important;
            color: #065f46 !important;
        }
        .content-body .alert-danger {
            background-color: #fef2f2 !important;
            border-color: #fecaca !important;
            color: #9f1239 !important;
        }
        .content-body .alert-warning {
            background-color: #fef3c7 !important;
            border-color: #fde68a !important;
            color: #92400e !important;
        }
        .content-body .alert-info {
            background-color: #eef4fb !important;
            border-color: #bfdbfe !important;
            color: #154679 !important;
        }
        .aksara-toast.swal2-popup {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px !important;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12) !important;
            padding: 0.65rem 1rem !important;
            width: auto !important;
            max-width: 560px !important;
            display: flex !important;
            align-items: center !important;
        }
        .aksara-toast .swal2-icon {
            width: 1.6rem !important;
            height: 1.6rem !important;
            min-width: 1.6rem !important;
            margin: 0 0.6rem 0 0 !important;
            border-width: 2px !important;
        }
        .aksara-toast .swal2-icon .swal2-icon-content {
            font-size: 0.95rem !important;
        }
        .aksara-toast .swal2-success-ring,
        .aksara-toast .swal2-success-fix {
            display: none !important;
        }
        .aksara-toast .swal2-title {
            font-size: 0.84rem !important;
            font-weight: 600 !important;
            color: #0f172a !important;
            line-height: 1.35 !important;
            margin: 0 0.5rem 0 0 !important;
            text-align: left !important;
        }
        .aksara-toast .swal2-close {
            color: #94a3b8 !important;
            box-shadow: none !important;
            font-size: 1.1rem !important;
            width: 1.5rem !important;
            height: 1.5rem !important;
        }
        .aksara-toast .swal2-close:hover {
            color: #0f172a !important;
        }
        /* Sembunyikan alert flashdata mentah sebelum dikonversi ke toast agar tidak berkedip */
        #aksaraFlashPool,
        .content-body > .alert,
        .content-body #alert {
            display: none !important;
        }

        /* Backdrop gelap bersih seragam untuk seluruh modal (ringan tanpa blur GPU) */
        .modal-backdrop {
            --bs-backdrop-bg: rgba(15, 23, 42, 0.45);
            background-color: rgba(15, 23, 42, 0.45) !important;
        }
        .modal-backdrop.show {
            opacity: 1 !important;
        }
        dialog::backdrop {
            background: rgba(15, 23, 42, 0.45);
        }
        .swal2-container.swal2-center.swal2-backdrop-show {
            background: rgba(15, 23, 42, 0.45) !important;
        }

        /* Header Judul & Breadcrumb Top Navbar (Tema AKSARA) */
        .top-page-header {
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-width: 0;
        }
        .top-page-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: var(--fs-xl, 1.25rem);
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.02em;
            line-height: 1.2;
            margin: 0;
        }
        .content-body .card-header h4,
        .content-body .card-header h5 {
            font-size: var(--fs-lg, 1.05rem) !important;
            font-weight: 700 !important;
            letter-spacing: -0.015em;
            line-height: 1.3;
        }
        .top-breadcrumb {
            margin-top: 4px;
            min-width: 0;
        }
        .top-breadcrumb .breadcrumb {
            background: none;
            padding: 0;
            margin: 0;
            font-size: var(--fs-xs, 0.75rem);
            display: flex;
            align-items: center;
            flex-wrap: nowrap;
            gap: 5px;
            min-width: 0;
        }
        .top-breadcrumb .breadcrumb-item {
            display: inline-flex;
            align-items: center;
            padding-left: 0;
            white-space: nowrap;
            flex-shrink: 0;
            line-height: 1.2;
        }
        .top-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
            content: "\F285";
            font-family: "bootstrap-icons";
            font-size: 0.62rem;
            color: #cbd5e1;
            padding-right: 5px;
            line-height: 1;
            flex-shrink: 0;
        }
        .top-breadcrumb .breadcrumb-item a {
            color: #64748b;
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: color 0.15s ease;
        }
        .top-breadcrumb .breadcrumb-item a:hover {
            color: #154679;
        }
        .top-breadcrumb .breadcrumb-item.bc-mid {
            flex: 0 1 auto;
            min-width: 0;
            max-width: 240px;
        }
        .top-breadcrumb .breadcrumb-item.bc-mid a {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 100%;
        }
        .top-breadcrumb .breadcrumb-item.active {
            flex: 1 1 auto;
            min-width: 0;
            color: #154679;
            opacity: 0.85;
            font-weight: 600;
            font-size: var(--fs-xs, 0.75rem);
        }
        .top-breadcrumb .breadcrumb-item.active .bc-active-text {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            min-width: 0;
        }
        @media (min-width: 769px) and (max-width: 1366px) {
            .top-navbar {
                padding: 0 20px;
                gap: 16px;
            }
        }
        @media (max-width: 1366px) {
            .top-breadcrumb .breadcrumb-item.bc-home .bc-home-text {
                display: none;
            }
            .top-breadcrumb .breadcrumb-item.bc-mid {
                max-width: 170px;
            }
        }
        @media (max-width: 1080px) {
            .top-breadcrumb .breadcrumb-item.bc-mid {
                max-width: 120px;
            }
        }

        /* ===== UNIFIED AKSARA DELETE & REVERT MODALS ===== */
        .aksara-del-popup {
            border-radius: 14px !important;
            border: 1px solid #e2e8f0 !important;
            padding: 24px !important;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.16) !important;
        }
        .aksara-del-popup .swal2-html-container {
            margin: 0 !important;
            padding: 0 !important;
            overflow: visible !important;
        }
        .aksara-del-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.18rem;
            margin: 0 auto 14px;
        }
        .aksara-del-icon.is-warn {
            background: #fffbeb;
            border-color: #fde68a;
            color: #b45309;
        }
        .aksara-del-icon.is-success {
            background: #ecfdf5;
            border-color: #a7f3d0;
            color: #047857;
        }
        .aksara-del-title {
            font-size: 1rem;
            font-weight: 600;
            color: #0f172a;
            margin: 0 0 8px;
            letter-spacing: -0.01em;
            line-height: 1.3;
        }
        .aksara-del-desc {
            font-size: 0.825rem;
            color: #64748b;
            line-height: 1.55;
            margin: 0;
        }
        .aksara-del-desc strong {
            font-weight: 600;
            color: #0f172a;
        }
        .aksara-del-note {
            margin-top: 8px;
            font-size: 0.75rem;
            font-weight: 500;
            color: #94a3b8;
        }
        .aksara-del-impact {
            margin-top: 14px;
            padding: 10px 12px;
            border-radius: 9px;
            background: #fffbeb;
            border: 1px solid #fde68a;
            color: #92400e;
            font-size: 0.76rem;
            line-height: 1.45;
            text-align: left;
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }
        .aksara-del-impact i {
            color: #b45309;
            font-size: 0.9rem;
            margin-top: 1px;
            flex-shrink: 0;
        }
        .aksara-del-keyword {
            margin-top: 14px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 0.76rem;
            color: #64748b;
            text-align: center;
        }
        .aksara-del-keyword code {
            background: #ffffff;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 1px 6px;
            border-radius: 5px;
            font-weight: 600;
            font-size: 0.75rem;
            user-select: all;
        }
        .aksara-del-input {
            width: 100% !important;
            height: 36px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
            padding: 0 12px !important;
            margin: 10px 0 0 !important;
            text-align: center !important;
            font-size: 0.825rem !important;
            font-weight: 600 !important;
            color: #0f172a !important;
            box-shadow: none !important;
        }
        .aksara-del-input:focus {
            border-color: #b91c1c !important;
            box-shadow: 0 0 0 3px rgba(185, 28, 28, 0.12) !important;
        }
        .aksara-del-actions {
            margin-top: 20px !important;
            display: grid !important;
            grid-template-columns: 1fr 1fr;
            gap: 8px !important;
            width: 100% !important;
            padding: 0 !important;
        }
        .btn-aksara-del-cancel {
            height: 36px;
            border-radius: 8px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #475569;
            font-size: 0.8125rem;
            font-weight: 500;
            transition: all 0.15s ease;
        }
        .btn-aksara-del-cancel:hover {
            background: #f8fafc;
            color: #0f172a;
        }
        .btn-aksara-del-confirm {
            height: 36px;
            border-radius: 8px;
            background: #b91c1c;
            border: 1px solid #b91c1c;
            color: #ffffff;
            font-size: 0.8125rem;
            font-weight: 600;
            transition: all 0.15s ease;
        }
        .btn-aksara-del-confirm:hover {
            background: #991b1b;
            border-color: #991b1b;
        }
        .btn-aksara-del-warn {
            height: 36px;
            border-radius: 8px;
            background: #b45309;
            border: 1px solid #b45309;
            color: #ffffff;
            font-size: 0.8125rem;
            font-weight: 600;
            transition: all 0.15s ease;
        }
        .btn-aksara-del-warn:hover {
            background: #92400e;
            border-color: #92400e;
        }
        .aksara-del-spinner {
            width: 20px;
            height: 20px;
            border: 2px solid #fecaca;
            border-top-color: #b91c1c;
            border-radius: 50%;
            animation: aksaraDelSpin 0.7s linear infinite;
            display: inline-block;
        }
        @keyframes aksaraDelSpin {
            to { transform: rotate(360deg); }
        }
    </style>
    <script>
        try {
            if (window.innerWidth > 768 && localStorage.getItem('aksara_sidebar_collapsed') === '1') {
                document.documentElement.classList.add('sidebar-precollapsed');
            }
        } catch (e) {}
    </script>
    <style>
        #aksaraTopProgress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 3px;
            background: linear-gradient(90deg, #154679 0%, #2563eb 75%, #F26522 100%);
            z-index: 2050;
            pointer-events: none;
            opacity: 0;
            transition: width 0.35s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease;
        }
        #aksaraTopProgress.is-active {
            opacity: 1;
        }
        @media (prefers-reduced-motion: reduce) {
            #aksaraTopProgress {
                transition: none;
            }
        }
    </style>
</head>

<body>
    <?php
    $q_instansi = $GLOBALS['instansi_config'] ?? null;
    $level = session()->get('admin_level');
    $user = session()->get('admin_user');
    $nama = session()->get('admin_nama');
    $unitkerja = session()->get('admin_unitkerja');
    $tahun = session()->get('admin_ta');
    $page = $page ?? 'dashboard';
    
    $currentRoleKey = function_exists('current_user_role') ? current_user_role() : '';
    $ddaMenuLabel = 'Input Data DDA';
    $ddaMenuIcon  = 'file-pen-line';
    if ($currentRoleKey === 'walidata_opd') {
        $ddaMenuLabel = 'Lihat Data DDA';
        $ddaMenuIcon  = 'table-2';
    } elseif ($currentRoleKey === 'lo') {
        $ddaMenuLabel = 'Pemeriksaan Data DDA';
        $ddaMenuIcon  = 'clipboard-check';
    }

    $sidebarIcons = [
        'layout-dashboard' => '<rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>',
        'file-pen-line'    => '<path d="m18 5-2.414-2.414A2 2 0 0 0 14.172 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2"/><path d="M21.378 12.626a1 1 0 0 0-3.004-3.004l-4.01 4.012a2 2 0 0 0-.506.854l-.837 2.87a.5.5 0 0 0 .62.62l2.87-.837a2 2 0 0 0 .854-.506z"/><path d="M8 18h1"/>',
        'clipboard-check'  => '<rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/>',
        'file-plus-2'      => '<path d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M3 15h6"/><path d="M6 12v6"/>',
        'messages-square'  => '<path d="M14 9a2 2 0 0 1-2 2H6l-4 4V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2z"/><path d="M18 9h2a2 2 0 0 1 2 2v11l-4-4h-6a2 2 0 0 1-2-2v-1"/>',
        'file-search'      => '<path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M4.268 21a2 2 0 0 0 1.727 1H18a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v3"/><path d="m9 18-1.5-1.5"/><circle cx="5" cy="14" r="3"/>',
        'bar-chart-3'      => '<path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/>',
        'file-spreadsheet' => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M8 13h2"/><path d="M14 13h2"/><path d="M8 17h2"/><path d="M14 17h2"/>',
        'table-2'          => '<path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2V9M9 21H5a2 2 0 0 1-2-2V9m0 0h18"/>',
        'columns-3'        => '<rect width="18" height="18" x="3" y="3" rx="2"/><path d="M9 3v18"/><path d="M15 3v18"/>',
        'building-2'       => '<path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><path d="M10 6h4"/><path d="M10 10h4"/><path d="M10 14h4"/><path d="M10 18h4"/>',
        'contact'          => '<path d="M16 2v2"/><path d="M7 22v-2a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2"/><path d="M8 2v2"/><circle cx="12" cy="11" r="3"/><rect x="3" y="4" width="18" height="18" rx="2"/>',
        'user-cog'         => '<circle cx="18" cy="15" r="3"/><circle cx="9" cy="7" r="4"/><path d="M10 15H6a4 4 0 0 0-4 4v2"/><path d="m21.7 16.4-.9-.3"/><path d="m15.2 13.9-.9-.3"/><path d="m16.6 18.7.3-.9"/><path d="m19.1 12.2.3-.9"/><path d="m19.6 18.7-.4-1"/><path d="m16.8 12.3-.4-1"/><path d="m14.3 16.6 1-.4"/><path d="m20.7 13.8 1-.4"/>',
        'network'          => '<rect x="16" y="16" width="6" height="6" rx="1"/><rect x="2" y="16" width="6" height="6" rx="1"/><rect x="9" y="2" width="6" height="6" rx="1"/><path d="M5 16v-3a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3"/><path d="M12 12V8"/>',
        'history'          => '<path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l4 2"/>',
        'file-text'        => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/>',
    ];
    $renderSidebarIcon = static function (string $name) use ($sidebarIcons): string {
        $paths = $sidebarIcons[$name] ?? $sidebarIcons['layout-dashboard'];
        return '<svg class="sidebar-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths . '</svg>';
    };

    // Page title mapping
    $title_map = [
        'dashboard'      => 'Dashboard Overview',
        'd_amain'        => 'Dashboard Utama',
        'l_dda'          => $ddaMenuLabel,
        'l_dda_admin'    => ($currentRoleKey === 'lo') ? 'Pemeriksaan Data DDA' : 'Input Data DDA',
        'l_dda_new'      => 'Input Data DDA Baru',
        'l_dda_periksa'  => ($currentRoleKey === 'walidata_opd')
            ? 'Lihat Data DDA'
            : (($currentRoleKey === 'walidata_vertikal') ? 'Input Data DDA' : 'Pemeriksaan Data DDA'),
        'l_master_tabel' => 'Master Tabel DDA',
        'l_master_bab'   => 'Master Bab & Sub-Bab',
        'f_master_tabel' => 'Form Master Tabel',
        'l_master_dimensi' => 'Master Dimensi Tabel Dinamis',
        'l_master_tabel_opd' => (session()->get('admin_unitkerja') !== 'bps') ? 'Usulan Tabel Baru' : 'Review Tabel Usulan OPD',
        'l_unitkerja'    => 'Master Instansi',
        'f_unitkerja'    => 'Form Master Instansi',
        'l_manage_admin' => 'Manajemen User',
        'f_manage_admin' => 'Form Manajemen Admin',
        'l_master_tim'   => 'Master Tim',
        'f_pengguna'     => 'Instansi Pengguna',
        'l_forum'        => 'Forum Diskusi',
        'l_forum_topik'  => in_array($currentRoleKey, ['walidata_opd', 'walidata_vertikal'], true) ? 'Forum Diskusi' : 'Forum Topik',
        'l_forum_komen'  => 'Forum Komentar',
        'l_oi'           => 'Organization Info',
        'report'         => 'Laporan Rekap',
        'v_export_excel' => 'Export Excel Multi-Tabel',
        'matching_pdf'   => 'Matching PDF',
        'f_passwod'      => 'Ganti Password',
        'f_profil'       => 'Profil Saya',
        'v_portal_tabel' => 'View Portal Tabel',
        'v_preview_bulk' => 'Preview Bulk Update',
        'f_generator_tabel' => 'Generator Indikator Tabel & Matriks Dinamis',
        'v_tabel_dinamis' => 'View Tabel Dinamis',
        'l_log_aktivitas' => 'Log Aktivitas',
        'l_dokumen_surat' => 'Surat Pengantar',
    ];

    $page_key = is_scalar($page) ? $page : 'dashboard';
    $page_title = isset($title_map[$page_key]) ? $title_map[$page_key] : ucfirst(str_replace('_', ' ', (string)$page_key));
    $initial = strtoupper(substr((string)$nama, 0, 1));

    // Dynamic hierarchical breadcrumb trail per route/page
    $breadcrumb_trail = [];
    if (!in_array($page_key, ['dashboard', 'd_amain'], true)) {
        $req = service('request');
        $ukParam = (string)($req->getGet('id_unitkerja') ?? $req->getGet('id') ?? '');
        $parent_map = [
            'l_dda_periksa'      => in_array($currentRoleKey, ['walidata_opd', 'walidata_vertikal'], true) ? [] : [['label' => $ddaMenuLabel, 'url' => base_url('admin/dda')]],
            'v_portal_tabel'     => [['label' => $ddaMenuLabel, 'url' => base_url('admin/dda')]],
            'v_tabel_dinamis'    => [['label' => $ddaMenuLabel, 'url' => base_url('admin/dda')]],
            'l_master_tabel_opd' => in_array($currentRoleKey, ['walidata_opd', 'walidata_vertikal'], true) ? [] : [['label' => 'Master Tabel DDA', 'url' => base_url('admin/master_tabel')]],
            'l_master_bab'       => [['label' => 'Master Tabel DDA', 'url' => base_url('admin/master_tabel')]],
            'v_export_excel'     => [['label' => 'Master Tabel DDA', 'url' => base_url('admin/master_tabel')]],
            'f_generator_tabel'  => [['label' => 'Master Tabel DDA', 'url' => base_url('admin/master_tabel')]],
            'v_preview_bulk'     => [['label' => 'Master Tabel DDA', 'url' => base_url('admin/master_tabel')]],
            'l_forum_topik'      => in_array($currentRoleKey, ['walidata_opd', 'walidata_vertikal'], true) ? [] : [['label' => 'Forum Diskusi', 'url' => base_url('admin/forum_diskusi')]],
            'l_forum_komen'      => [['label' => 'Forum Diskusi', 'url' => base_url('admin/forum_diskusi')]],
        ];
        if (isset($parent_map[$page_key])) {
            $breadcrumb_trail = $parent_map[$page_key];
        }
        $currentLabel = $page_title;
        if (in_array($page_key, ['l_dda_periksa', 'l_forum_topik'], true) && $ukParam !== '' && ($unitkerja === 'bps' || $level === 'kominfo')) {
            $ukBreadcrumbRow = \Config\Database::connect()->query("SELECT unitkerja_ind FROM m_unitkerja WHERE id_unitkerja = ? LIMIT 1", [$ukParam])->getRow();
            if ($ukBreadcrumbRow && !empty($ukBreadcrumbRow->unitkerja_ind)) {
                $currentLabel = $ukBreadcrumbRow->unitkerja_ind;
            }
        } elseif (in_array($page_key, ['v_portal_tabel', 'v_tabel_dinamis'], true)) {
            $dbBc = \Config\Database::connect();
            $bcTableId = ($page_key === 'v_tabel_dinamis')
                ? (int)service('uri')->getSegment(3)
                : (int)$req->getGet('table_id');
            $tblBcRow = null;
            if ($bcTableId > 0) {
                $tblBcRow = $dbBc->query("SELECT ml.no_tabel, ml.judul_ind, ml.id_unitkerja, u.unitkerja_ind FROM m_list_tabel ml LEFT JOIN m_unitkerja u ON u.id_unitkerja = ml.id_unitkerja WHERE ml.id = ? LIMIT 1", [$bcTableId])->getRow();
            } elseif ($page_key === 'v_portal_tabel' && $ukParam !== '') {
                $tblBcRow = $dbBc->query("SELECT ml.no_tabel, ml.judul_ind, ml.id_unitkerja, u.unitkerja_ind FROM m_konfigurasi_api ka INNER JOIN m_list_tabel ml ON ml.id = ka.id_tabel LEFT JOIN m_unitkerja u ON u.id_unitkerja = ml.id_unitkerja WHERE ka.id_api = ? LIMIT 1", [$ukParam])->getRow();
            }
            if ($tblBcRow) {
                if (($unitkerja === 'bps' || $level === 'kominfo') && !empty($tblBcRow->id_unitkerja)) {
                    $ukBcLabel = !empty($tblBcRow->unitkerja_ind) ? $tblBcRow->unitkerja_ind : $tblBcRow->id_unitkerja;
                    $breadcrumb_trail[] = [
                        'label' => (string)$ukBcLabel,
                        'url'   => base_url('admin/dda/periksa_tabel?id=' . urlencode((string)$tblBcRow->id_unitkerja)),
                    ];
                }
                $cleanJudulBc = trim(str_ireplace('[PERIODE]', '', (string)($tblBcRow->judul_ind ?? '')));
                $fullTblBc = trim((!empty($tblBcRow->no_tabel) ? $tblBcRow->no_tabel . ' ' : '') . $cleanJudulBc);
                if ($fullTblBc !== '') {
                    $currentLabel = $fullTblBc;
                }
            }
        } elseif ($page_key === 'l_forum_komen') {
            $idTopikBc = (int)$req->getGet('id_topik');
            if ($idTopikBc > 0 && ($unitkerja === 'bps' || $level === 'kominfo')) {
                $ftBcRow = \Config\Database::connect()->query("SELECT ft.id_unitkerja, u.unitkerja_ind FROM m_forumtopic ft LEFT JOIN m_unitkerja u ON u.id_unitkerja = ft.id_unitkerja WHERE ft.id_topik = ? LIMIT 1", [$idTopikBc])->getRow();
                if ($ftBcRow && !empty($ftBcRow->id_unitkerja)) {
                    $ukFtLabel = !empty($ftBcRow->unitkerja_ind) ? $ftBcRow->unitkerja_ind : $ftBcRow->id_unitkerja;
                    $breadcrumb_trail[] = [
                        'label' => (string)$ukFtLabel,
                        'url'   => base_url('admin/forum_diskusi/view_topik?id=' . urlencode((string)$ftBcRow->id_unitkerja)),
                    ];
                }
            }
        }
        if ($page_key === 'l_master_dimensi') {
            $dimTab = (string)($req->getGet('tab') ?? 'karakteristik');
            $tabLabels = ['karakteristik' => 'Kolom', 'baris' => 'Baris', 'periode' => 'Periode'];
            $breadcrumb_trail[] = ['label' => 'Master Dimensi Tabel', 'url' => base_url('admin/master_dimensi')];
            $currentLabel = $tabLabels[$dimTab] ?? 'Kolom';
        }
        $breadcrumb_trail[] = ['label' => $currentLabel, 'url' => null];
    } else {
        $breadcrumb_trail[] = ['label' => $page_title, 'url' => null];
    }
    ?>

    <div id="wrapper">
        <!-- ===== SIDEBAR ===== -->
        <aside id="sidebar">
            <button class="sidebar-toggle" id="sidebarCollapse" type="button" title="Tutup / Buka Sidebar">
                <i class="bi bi-chevron-left"></i>
            </button>
            <div class="sidebar-header">
                <img src="<?php echo base_url(); ?>aset/images/logo-aksara.png?v=1.0" alt="Logo AKSARA">
                <div class="brand-text" title="Akses Data Provinsi Jawa Tengah Dalam Angka">AKSARA</div>
            </div>

            <div class="sidebar-menu">
                <!-- MAIN NAVIGATION -->
                <div class="menu-label">Main Navigation</div>

                <?php if (can('dashboard')): ?>
                    <a href="<?php echo base_url(); ?>admin/" class="sidebar-link <?php echo ($page == 'd_amain' || $page == 'dashboard') ? 'active' : ''; ?>">
                        <?php echo $renderSidebarIcon('layout-dashboard'); ?>
                        <span class="link-text">Dashboard</span>
                    </a>
                <?php endif; ?>

                <?php if (can('input_dda_input') || can('view_dda')): ?>
                    <a href="<?php echo base_url(); ?>admin/dda" class="sidebar-link <?php echo (strpos($page, 'l_dda') !== false) ? 'active' : ''; ?>">
                        <?php echo $renderSidebarIcon($ddaMenuIcon); ?>
                        <span class="link-text"><?php echo esc($ddaMenuLabel); ?></span>
                    </a>

                    <?php if (session()->get('admin_unitkerja') !== 'bps'): ?>
                    <a href="<?php echo base_url(); ?>admin/master_tabel_opd" class="sidebar-link <?php echo (strpos($page, 'master_tabel_opd') !== false || $page === 'f_add_opd') ? 'active' : ''; ?>">
                        <?php echo $renderSidebarIcon('file-plus-2'); ?>
                        <span class="link-text">Usulan Tabel Baru</span>
                    </a>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if (can('forum_diskusi')): ?>
                    <a href="<?php echo base_url(); ?>admin/forum_diskusi/" class="sidebar-link <?php echo (strpos($page, 'forum') !== false) ? 'active' : ''; ?>">
                        <?php echo $renderSidebarIcon('messages-square'); ?>
                        <span class="link-text">Forum Diskusi</span>
                    </a>
                <?php endif; ?>

                <?php if (can('dokumen_surat')): ?>
                    <a href="<?php echo base_url(); ?>admin/dokumen_surat" class="sidebar-link <?php echo ($page === 'l_dokumen_surat') ? 'active' : ''; ?>">
                        <?php echo $renderSidebarIcon('file-text'); ?>
                        <span class="link-text">Surat Pengantar</span>
                    </a>
                <?php endif; ?>

                <?php if (can('matching_pdf') || can('report') || can('export_excel') || can('master_tabel') || can('master_dimensi') || can('master_opd') || can('pengguna') || can('manage_admin') || can('master_tim') || can('activity_log')): ?>
                    <!-- SYSTEM ADMIN -->
                    <div class="menu-label">System Admin</div>

                    <!-- [Penambahan Fitur Matching PDF]: Navigasi Menu Sidebar ke modul Matching PDF DDA (Python Engine) -->
                    <?php if (can('matching_pdf')): ?>
                        <a href="<?php echo base_url(); ?>admin/matching_pdf/" class="sidebar-link <?php echo ($page == 'matching_pdf') ? 'active' : ''; ?>">
                            <?php echo $renderSidebarIcon('file-search'); ?>
                            <span class="link-text">Matching PDF</span>
                        </a>
                    <?php endif; ?>

                    <?php if (can('report')): ?>
                        <a href="<?php echo base_url(); ?>admin/report/" class="sidebar-link <?php echo ($page == 'report') ? 'active' : ''; ?>">
                            <?php echo $renderSidebarIcon('bar-chart-3'); ?>
                            <span class="link-text">Laporan Rekap</span>
                        </a>
                    <?php endif; ?>

                    <?php if (can('master_tabel')): ?>
                        <a href="<?php echo base_url(); ?>admin/master_tabel/" class="sidebar-link <?php echo (strpos($page, 'master_tabel') !== false || $page === 'l_master_bab' || $page === 'v_export_excel') ? 'active' : ''; ?>">
                            <?php echo $renderSidebarIcon('table-2'); ?>
                            <span class="link-text">Master Tabel</span>
                        </a>
                    <?php endif; ?>

                    <?php if (can('master_dimensi')): ?>
                        <a href="<?php echo base_url(); ?>admin/master_dimensi/" class="sidebar-link <?php echo (strpos($page, 'dimensi') !== false) ? 'active' : ''; ?>">
                            <?php echo $renderSidebarIcon('columns-3'); ?>
                            <span class="link-text">Master Dimensi Tabel</span>
                        </a>
                    <?php endif; ?>

                    <?php if (can('master_opd')): ?>
                        <a href="<?php echo base_url(); ?>admin/master_opd/" class="sidebar-link <?php echo ($page == 'l_unitkerja') ? 'active' : ''; ?>">
                            <?php echo $renderSidebarIcon('building-2'); ?>
                            <span class="link-text">Master Instansi</span>
                        </a>
                    <?php endif; ?>

                    <?php if (can('pengguna')): ?>
                        <a href="<?php echo base_url(); ?>admin/pengguna" class="sidebar-link <?php echo (strpos($page, 'pengguna') !== false) ? 'active' : ''; ?>">
                            <?php echo $renderSidebarIcon('contact'); ?>
                            <span class="link-text">Instansi Pengguna</span>
                        </a>
                    <?php endif; ?>

                    <?php if (can('manage_admin')): ?>
                        <a href="<?php echo base_url(); ?>admin/manage_admin/" class="sidebar-link <?php echo (strpos($page, 'manage_admin') !== false) ? 'active' : ''; ?>">
                            <?php echo $renderSidebarIcon('user-cog'); ?>
                            <span class="link-text">Manajemen User</span>
                        </a>
                    <?php endif; ?>

                    <?php if (can('master_tim')): ?>
                        <a href="<?php echo base_url(); ?>admin/master_tim/" class="sidebar-link <?php echo ($page == 'l_master_tim') ? 'active' : ''; ?>">
                            <?php echo $renderSidebarIcon('network'); ?>
                            <span class="link-text">Master Tim</span>
                        </a>
                    <?php endif; ?>

                    <?php if (can('activity_log')): ?>
                        <a href="<?php echo base_url(); ?>admin/log_aktivitas" class="sidebar-link <?php echo ($page == 'l_log_aktivitas') ? 'active' : ''; ?>">
                            <?php echo $renderSidebarIcon('history'); ?>
                            <span class="link-text">Log Aktivitas</span>
                        </a>
                    <?php endif; ?>
                <?php endif; ?>

            </div>

            <div class="sidebar-footer">
                <div class="sidebar-copyright">
                    <span>BPS Provinsi Jawa Tengah — AKSARA</span>
                </div>
            </div>
        </aside>

        <!-- ===== MAIN CONTENT ===== -->
        <main id="content">
            <!-- Top Navbar -->
            <nav class="top-navbar">
                <div class="top-page-header">
                    <h2 class="top-page-title text-truncate"><?php echo esc($page_title); ?></h2>
                    <nav aria-label="breadcrumb" class="top-breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item bc-home"><a href="<?php echo base_url('admin/'); ?>" title="Home"><i class="bi bi-house-door"></i><span class="bc-home-text">Home</span></a></li>
                            <?php foreach ($breadcrumb_trail as $bc): ?>
                                <?php if (!empty($bc['url'])): ?>
                                    <li class="breadcrumb-item bc-mid"><a href="<?php echo esc($bc['url'], 'attr'); ?>" title="<?php echo esc($bc['label'], 'attr'); ?>"><?php echo esc($bc['label']); ?></a></li>
                                <?php else: ?>
                                    <li class="breadcrumb-item active" aria-current="page"><span class="bc-active-text" title="<?php echo esc($bc['label'], 'attr'); ?>"><?php echo esc($bc['label']); ?></span></li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ol>
                    </nav>
                </div>

                <div class="d-flex align-items-center flex-shrink-0">
                    <!-- Year Switcher -->
                    <div class="dropdown">
                        <button class="btn-year-switcher dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Ganti Tahun Data Aktif">
                            <i class="bi bi-calendar-event text-primary"></i>
                            <span><?= $tahun ?: date('Y') ?></span>
                            <i class="bi bi-chevron-down text-muted" style="font-size: 0.72rem;"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end year-dropdown-menu">
                            <li>
                                <h6 class="dropdown-header">Tahun Data</h6>
                            </li>
                            <?php 
                            $currentUri = uri_string();
                            $queryString = $_SERVER['QUERY_STRING'] ?? '';
                            $returnTarget = $currentUri . ($queryString !== '' ? '?' . $queryString : '');
                            ?>
                            <?php for ($i = 2020; $i <= (date('Y') + 1); $i++): ?>
                                <li>
                                    <a class="dropdown-item <?= ($tahun == $i) ? 'active' : '' ?>" href="<?php echo base_url(); ?>admin/set_tahun/<?= $i ?>/?redirect_to=<?= urlencode($returnTarget); ?>">
                                        <i class="bi bi-calendar3"></i>
                                        <span><?= $i ?></span>
                                    </a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </div>

                    <div class="navbar-divider d-none d-sm-block"></div>

                    <!-- User Dropdown -->
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle user-trigger" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="user-info d-none d-md-block">
                                <div class="user-name"><?php echo esc($nama); ?></div>
                                <div class="user-role"><?php echo esc(function_exists('current_user_role_label') ? current_user_role_label() : $level); ?></div>
                            </div>
                            <?php
                            if (!session()->has('admin_foto') && session()->get('admin_id')) {
                                $fotoRow = \Config\Database::connect()->query("SELECT foto FROM t_admin WHERE id = ? LIMIT 1", [(int) session()->get('admin_id')])->getRow();
                                session()->set('admin_foto', $fotoRow->foto ?? '');
                            }
                            $adminFoto = (string) (session()->get('admin_foto') ?? '');
                            ?>
                            <div class="user-avatar overflow-hidden">
                                <?php if ($adminFoto !== ''): ?>
                                    <img src="<?= esc($adminFoto, 'attr'); ?>" alt="" class="w-100 h-100" style="object-fit: cover;" onerror="this.style.display='none';this.nextElementSibling.style.display='inline';">
                                    <span style="display: none;"><?php echo esc($initial); ?></span>
                                <?php else: ?>
                                    <?php echo esc($initial); ?>
                                <?php endif; ?>
                            </div>
                            <i class="bi bi-chevron-down text-muted ms-2" style="font-size: 0.72rem;"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end user-dropdown-menu">
                            <li>
                                <div class="user-dropdown-header">
                                    <div class="user-avatar-sm overflow-hidden">
                                        <?php if ($adminFoto !== ''): ?>
                                            <img src="<?= esc($adminFoto, 'attr'); ?>" alt="" class="w-100 h-100" style="object-fit: cover;" onerror="this.style.display='none';this.nextElementSibling.style.display='inline';">
                                            <span style="display: none;"><?php echo esc($initial); ?></span>
                                        <?php else: ?>
                                            <?php echo esc($initial); ?>
                                        <?php endif; ?>
                                    </div>
                                    <div class="overflow-hidden">
                                        <div class="fw-semibold text-dark text-truncate" style="font-size: 0.86rem; line-height: 1.25;"><?php echo esc($nama); ?></div>
                                        <div class="text-muted text-truncate" style="font-size: 0.72rem; letter-spacing: 0.3px;"><?php echo esc(function_exists('current_user_role_label') ? current_user_role_label() : $level); ?></div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?php echo base_url(); ?>admin/profil">
                                    <span class="dropdown-icon"><i class="bi bi-person-circle"></i></span>
                                    <span>Profil Saya</span>
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item logout-item" href="<?php echo base_url(); ?>admin/logout">
                                    <span class="dropdown-icon"><i class="bi bi-box-arrow-right"></i></span>
                                    <span>Logout</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <div class="main-content" style="padding-top: 20px;">
                <!-- Content Body -->
                <div class="content-body">
                    <?php if (session()->getFlashdata('k')): ?>
                        <div id="aksaraFlashPool" class="d-none"><?= session()->getFlashdata('k') ?></div>
                    <?php endif; ?>

                    <?php echo view('admin/' . $page); ?>
                </div>
            </div>
        </main>
    </div>

    <!-- Sidebar Toggle & Global UI Handler Script -->
    <script>
        // Nonaktifkan pemulihan scroll otomatis bawaan browser agar saat refresh (F5) selalu mulai dari paling atas
        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'manual';
        }

        $(document).ready(function() {
            var content = document.getElementById('content');
            if (content) {
                content.scrollTop = 0;
            }
            $('.table-scroll-container').scrollTop(0);

            // Global CSRF Protection Setup for AJAX & Forms (memakai window.getLatestCsrfHash dari <head>)
            var csrfTokenName = '<?= csrf_token() ?>';
            var getLatestCsrfHash = window.getLatestCsrfHash || function() {
                return $('#meta-csrf').attr('content') || '<?= csrf_hash() ?>';
            };

            // Pastikan $.ajaxSetup juga aktif bila ada plugin menimpa jQuery
            $.ajaxSetup({
                beforeSend: function(xhr, settings) {
                    if (!/^(GET|HEAD|OPTIONS|TRACE)$/i.test(settings.type) && !this.crossDomain) {
                        xhr.setRequestHeader('X-CSRF-TOKEN', getLatestCsrfHash());
                    }
                }
            });

            // Injeksi otomatis input hidden CSRF pada semua form POST yang belum memilikinya
            function injectCsrfToForms() {
                var curHash = getLatestCsrfHash();
                $('form').each(function() {
                    var method = ($(this).attr('method') || '').toUpperCase();
                    if (method === 'POST') {
                        var $input = $(this).find('input[name="' + csrfTokenName + '"]');
                        if ($input.length === 0) {
                            $(this).prepend('<input type="hidden" name="' + csrfTokenName + '" value="' + curHash + '">');
                        } else if (!$input.val()) {
                            $input.val(curHash);
                        }
                    }
                });
            }
            injectCsrfToForms();

            // Tangani form dinamis / modal saat submit
            $(document).on('submit', 'form', function() {
                var method = ($(this).attr('method') || '').toUpperCase();
                if (method === 'POST') {
                    var curHash = getLatestCsrfHash();
                    var $input = $(this).find('input[name="' + csrfTokenName + '"]');
                    if ($input.length === 0) {
                        $(this).prepend('<input type="hidden" name="' + csrfTokenName + '" value="' + curHash + '">');
                    } else if (!$input.val()) {
                        $input.val(curHash);
                    }
                }
            });

            if (document.documentElement.classList.contains('sidebar-precollapsed')) {
                $('#sidebar').addClass('active');
                $('#sidebarCollapse i').removeClass('bi-chevron-left').addClass('bi-chevron-right');
                setTimeout(function() {
                    document.documentElement.classList.remove('sidebar-precollapsed');
                }, 60);
            }

            $('#sidebarCollapse').on('click', function() {
                $('#sidebar').toggleClass('active');
                var isCollapsed = $('#sidebar').hasClass('active');
                $(this).find('i').toggleClass('bi-chevron-left', !isCollapsed).toggleClass('bi-chevron-right', isCollapsed);
                try {
                    if (window.innerWidth > 768) {
                        localStorage.setItem('aksara_sidebar_collapsed', isCollapsed ? '1' : '0');
                    }
                } catch (e) {}
            });

            // Modernisasi flashdata alert menjadi AKSARA Toast
            (function () {
                var alertEls = document.querySelectorAll('#aksaraFlashPool .alert, #aksaraFlashPool > div, .content-body > .alert, .content-body #alert');
                if (!alertEls.length) return;
                if (typeof Swal === 'undefined') {
                    var pool = document.getElementById('aksaraFlashPool');
                    if (pool) pool.classList.remove('d-none');
                    alertEls.forEach(function (el) { el.style.setProperty('display', 'block', 'important'); });
                    setTimeout(function () { $('#alert').fadeOut(800); }, 5000);
                    return;
                }
                var shownMessages = {};
                alertEls.forEach(function (el) {
                    if (el.classList.contains('d-none')) return;
                    var msg = (el.textContent || '').replace(/\s+/g, ' ').trim();
                    var cls = el.className || '';
                    el.remove();
                    if (!msg || shownMessages[msg]) return;
                    shownMessages[msg] = true;

                    var iconType = 'success';
                    var iconColor = '#16a34a';
                    if (cls.indexOf('alert-danger') !== -1 || cls.indexOf('alert-error') !== -1) {
                        iconType = 'error';
                        iconColor = '#dc2626';
                    } else if (cls.indexOf('alert-warning') !== -1) {
                        iconType = 'warning';
                        iconColor = '#d97706';
                    } else if (cls.indexOf('alert-info') !== -1) {
                        iconType = 'info';
                        iconColor = '#154679';
                    }

                    Swal.fire({
                        position: 'center',
                        icon: iconType,
                        iconColor: iconColor,
                        title: msg,
                        showConfirmButton: false,
                        timer: 1800,
                        returnFocus: false,
                        heightAuto: false,
                        width: '380px',
                        backdrop: 'rgba(15, 23, 42, 0.22)',
                        customClass: {
                            popup: 'swal2-aksara rounded-4 shadow-lg border-0 p-4',
                            title: 'fs-6 fw-bold text-dark mb-0'
                        }
                    });
                });
            })();

            // Global Helper AksaraModal: Konfirmasi Hapus, Batalkan Status, Loading, Success, Error
            window.AksaraModal = {
                confirmDelete: function (opts) {
                    opts = opts || {};
                    var iconCls = opts.iconClass || 'bi-trash3';
                    var title = opts.title || 'Konfirmasi Hapus?';
                    var bodyHtml = opts.bodyHtml || '';
                    var noteText = (opts.note !== undefined) ? opts.note : 'Tindakan ini permanen dan tidak dapat dibatalkan.';
                    var html = '' +
                        '<div class="text-center">' +
                            '<div class="aksara-del-icon" aria-hidden="true"><i class="bi ' + iconCls + '"></i></div>' +
                            '<h5 class="aksara-del-title">' + title + '</h5>' +
                            '<div class="aksara-del-desc">' + bodyHtml + '</div>' +
                            (noteText ? '<div class="aksara-del-note">' + noteText + '</div>' : '') +
                        '</div>';
                    return Swal.fire({
                        html: html,
                        showCancelButton: true,
                        confirmButtonText: opts.confirmText || 'Ya, Hapus',
                        cancelButtonText: opts.cancelText || 'Batal',
                        reverseButtons: true,
                        focusCancel: true,
                        width: '396px',
                        backdrop: 'rgba(15, 23, 42, 0.35)',
                        customClass: {
                            popup: 'aksara-del-popup',
                            actions: 'aksara-del-actions',
                            confirmButton: 'btn-aksara-del-confirm',
                            cancelButton: 'btn-aksara-del-cancel'
                        },
                        buttonsStyling: false
                    });
                },
                confirmRevert: function (opts) {
                    opts = opts || {};
                    var iconCls = opts.iconClass || 'bi-arrow-counterclockwise';
                    var title = opts.title || 'Batalkan Status?';
                    var bodyHtml = opts.bodyHtml || '';
                    var html = '' +
                        '<div class="text-center">' +
                            '<div class="aksara-del-icon is-warn" aria-hidden="true"><i class="bi ' + iconCls + '"></i></div>' +
                            '<h5 class="aksara-del-title">' + title + '</h5>' +
                            '<div class="aksara-del-desc">' + bodyHtml + '</div>' +
                        '</div>';
                    return Swal.fire({
                        html: html,
                        showCancelButton: true,
                        confirmButtonText: opts.confirmText || 'Ya, Batalkan',
                        cancelButtonText: opts.cancelText || 'Kembali',
                        reverseButtons: true,
                        focusCancel: true,
                        width: '396px',
                        backdrop: 'rgba(15, 23, 42, 0.35)',
                        customClass: {
                            popup: 'aksara-del-popup',
                            actions: 'aksara-del-actions',
                            confirmButton: 'btn-aksara-del-warn',
                            cancelButton: 'btn-aksara-del-cancel'
                        },
                        buttonsStyling: false
                    });
                },
                loading: function (title, desc) {
                    return Swal.fire({
                        html: '' +
                            '<div class="text-center">' +
                                '<div class="aksara-del-icon" aria-hidden="true"><span class="aksara-del-spinner"></span></div>' +
                                '<h5 class="aksara-del-title">' + (title || 'Menghapus Data...') + '</h5>' +
                                '<p class="aksara-del-desc">' + (desc || 'Mohon tunggu, perubahan sedang diproses.') + '</p>' +
                            '</div>',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        width: '396px',
                        backdrop: 'rgba(15, 23, 42, 0.35)',
                        customClass: { popup: 'aksara-del-popup' }
                    });
                },
                success: function (title, desc, timerMs) {
                    return Swal.fire({
                        html: '' +
                            '<div class="text-center">' +
                                '<div class="aksara-del-icon is-success" aria-hidden="true"><i class="bi bi-check-lg"></i></div>' +
                                '<h5 class="aksara-del-title">' + (title || 'Berhasil Dihapus') + '</h5>' +
                                '<p class="aksara-del-desc">' + (desc || 'Data telah dihapus secara permanen.') + '</p>' +
                            '</div>',
                        timer: timerMs || 1500,
                        showConfirmButton: false,
                        width: '396px',
                        backdrop: 'rgba(15, 23, 42, 0.35)',
                        customClass: { popup: 'aksara-del-popup' }
                    });
                },
                error: function (title, desc) {
                    return Swal.fire({
                        html: '' +
                            '<div class="text-center">' +
                                '<div class="aksara-del-icon" aria-hidden="true"><i class="bi bi-x-lg"></i></div>' +
                                '<h5 class="aksara-del-title">' + (title || 'Gagal Menghapus') + '</h5>' +
                                '<p class="aksara-del-desc">' + (desc || 'Terjadi kesalahan saat menghubungi server. Silakan coba kembali.') + '</p>' +
                            '</div>',
                        confirmButtonText: 'Tutup',
                        width: '396px',
                        backdrop: 'rgba(15, 23, 42, 0.35)',
                        customClass: {
                            popup: 'aksara-del-popup',
                            actions: 'mt-3 w-100',
                            confirmButton: 'btn-aksara-del-cancel w-100'
                        },
                        buttonsStyling: false
                    });
                }
            };

            // Helper POST + CSRF untuk aksi mutasi state dari tombol link konfirmasi
            window.aksaraSubmitPost = function(url) {
                var form = document.createElement('form');
                form.method = 'POST';
                form.action = url;
                form.style.display = 'none';
                var csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '<?= csrf_token() ?>';
                csrfInput.value = (typeof window.getLatestCsrfHash === 'function')
                    ? window.getLatestCsrfHash()
                    : '<?= csrf_hash() ?>';
                form.appendChild(csrfInput);
                document.body.appendChild(form);
                form.submit();
            };

            // Global Handler: SweetAlert2 Konfirmasi Batal Verifikasi
            $(document).on('click', '.btn-batal-verif', function(e) {
                e.preventDefault();
                var url = $(this).attr('href');

                window.AksaraModal.confirmRevert({
                    title: 'Batalkan Verifikasi?',
                    bodyHtml: 'Status data akan kembali ke <strong>Menunggu Cek</strong> dan publikasi tabel otomatis kembali ke <strong>Draft</strong>.',
                    confirmText: 'Ya, Batalkan',
                    cancelText: 'Kembali'
                }).then(function (result) {
                    if (result.isConfirmed) {
                        window.aksaraSubmitPost(url);
                    }
                });
            });

            // Global Handler: SweetAlert2 Konfirmasi Batal Status Pengisian
            $(document).on('click', '.btn-batal-isi', function(e) {
                e.preventDefault();
                var url = $(this).attr('href');

                window.AksaraModal.confirmRevert({
                    title: 'Batalkan Pengisian?',
                    bodyHtml: 'Status pengisian OPD untuk tabel ini akan dikembalikan ke <strong>Belum Diisi</strong>.',
                    confirmText: 'Ya, Batalkan',
                    cancelText: 'Kembali'
                }).then(function (result) {
                    if (result.isConfirmed) {
                        window.aksaraSubmitPost(url);
                    }
                });
            });

            // Global Dropdown Safety: Pastikan dropdown di dalam .table-responsive menggunakan strategy 'fixed'
            // agar menu tidak terpotong (clipped) oleh overflow kontainer tabel
            document.addEventListener('show.bs.dropdown', function(e) {
                var toggleBtn = e.target;
                if (toggleBtn && (toggleBtn.closest('.table-responsive') || toggleBtn.closest('table'))) {
                    var dd = bootstrap.Dropdown.getInstance(toggleBtn);
                    if (dd && (!dd._config.popperConfig || dd._config.popperConfig.strategy !== 'fixed')) {
                        dd._config.popperConfig = { strategy: 'fixed' };
                    }
                }
            });

            // Shortcut keyboard '/' untuk langsung fokus ke kotak pencarian halaman aktif
            document.addEventListener('keydown', function(e) {
                if (e.key !== '/' || e.ctrlKey || e.metaKey || e.altKey) return;
                var active = document.activeElement;
                if (active && (active.tagName === 'INPUT' || active.tagName === 'TEXTAREA' || active.tagName === 'SELECT' || active.isContentEditable)) return;
                var candidates = document.querySelectorAll('#searchOPD, #inputSearchUsulan, input[type="search"], input[placeholder*="Cari" i]');
                for (var i = 0; i < candidates.length; i++) {
                    var el = candidates[i];
                    if (el.offsetParent !== null && !el.disabled && !el.readOnly) {
                        e.preventDefault();
                        el.focus();
                        el.select();
                        break;
                    }
                }
            });

            // Top Progress Bar tipis dengan delay 150ms (tidak berkedip pada navigasi cepat)
            (function() {
                var bar = document.getElementById('aksaraTopProgress');
                if (!bar) {
                    bar = document.createElement('div');
                    bar.id = 'aksaraTopProgress';
                    bar.setAttribute('aria-hidden', 'true');
                    document.body.appendChild(bar);
                }
                var showTimer = null;
                var trickleTimer = null;
                var safetyTimer = null;
                var width = 0;

                function startProgress(delayMs) {
                    clearTimeout(showTimer);
                    clearTimeout(safetyTimer);
                    showTimer = setTimeout(function() {
                        width = 18;
                        bar.classList.add('is-active');
                        bar.style.width = width + '%';
                        clearInterval(trickleTimer);
                        trickleTimer = setInterval(function() {
                            if (width < 88) {
                                width += Math.max(1, (90 - width) * 0.14);
                                bar.style.width = width.toFixed(1) + '%';
                            }
                        }, 220);
                        safetyTimer = setTimeout(finishProgress, 12000);
                    }, typeof delayMs === 'number' ? delayMs : 150);
                }

                function finishProgress() {
                    clearTimeout(showTimer);
                    clearTimeout(safetyTimer);
                    clearInterval(trickleTimer);
                    if (!bar.classList.contains('is-active')) return;
                    bar.style.width = '100%';
                    setTimeout(function() {
                        bar.classList.remove('is-active');
                        setTimeout(function() { bar.style.width = '0%'; }, 200);
                    }, 120);
                }

                function isDownloadOrExternalLink(a) {
                    if (!a) return true;
                    var rawHref = (a.getAttribute('href') || '').trim();
                    if (!rawHref || rawHref === '#' || rawHref.charAt(0) === '#') return true;
                    if (/^(javascript:|mailto:|tel:)/i.test(rawHref)) return true;
                    if (a.hasAttribute('download')) return true;
                    if ((a.getAttribute('target') || '').toLowerCase() === '_blank') return true;
                    if (a.hasAttribute('data-bs-toggle') || a.hasAttribute('data-bs-dismiss')) return true;
                    if (/download_template|export_excel|export_log|do_export|\.(xlsx|xls|pdf|docx|doc|csv|zip)(\?|$)/i.test(rawHref)) return true;
                    try {
                        var url = new URL(a.href, window.location.href);
                        if (url.origin !== window.location.origin) return true;
                        if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) return true;
                    } catch (err) {
                        return true;
                    }
                    return false;
                }

                document.addEventListener('click', function(e) {
                    if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
                    var a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
                    if (!a || isDownloadOrExternalLink(a)) return;
                    startProgress(150);
                });

                window.addEventListener('pageshow', finishProgress);

                if (window.jQuery) {
                    jQuery(document).on('ajaxStart', function() { startProgress(250); });
                    jQuery(document).on('ajaxStop ajaxError', finishProgress);
                }
            })();
        });
    </script>
</body>
</html>