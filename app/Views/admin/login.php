<!DOCTYPE html>
<html lang="id">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Login Pengelola - AKSARA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="utf-8">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" integrity="sha384-XGjxtQfXaH2tnPFa9x+ruJTuLE3Aa6LhHSWRr1XeTyhezb4abCG4ccI5AkVDxqC+" crossorigin="anonymous">
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo base_url('aset/images/logo-aksara.png'); ?>?v=1.0">
    <link rel="shortcut icon" type="image/png" href="<?php echo base_url('aset/images/logo-aksara.png'); ?>?v=1.0">
    <?php
        $loginBgFile = is_file(FCPATH . 'aset/images/hero-home-bg.webp') ? 'aset/images/hero-home-bg.webp' : 'aset/images/hero-home-bg.jpeg';
        $loginBgVer  = is_file(FCPATH . $loginBgFile) ? filemtime(FCPATH . $loginBgFile) : '1';
        $loginBgUrl  = base_url($loginBgFile) . '?v=' . $loginBgVer;
    ?>
    <link rel="preload" as="image" href="<?php echo $loginBgUrl; ?>" fetchpriority="high">

    <style>
        @view-transition {
            navigation: auto;
        }
        ::view-transition-old(root),
        ::view-transition-new(root) {
            animation-duration: 115ms;
            animation-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
        }
        @media (prefers-reduced-motion: reduce) {
            ::view-transition-group(*),
            ::view-transition-old(*),
            ::view-transition-new(*) {
                animation-duration: 0.01ms !important;
            }
        }

        :root {
            --brand-navy: #154679;
            --brand-navy-dark: #0d2c4d;
            --primary-orange: #F26522;
            --accent-cyan: #0284c7;
            --text-dark: #0f172a;
            --text-slate: #334155;
            --text-muted: #64748b;
            --border-light: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-style: normal !important;
        }

        /* -------------------------------------------------------------
           1. FULLSCREEN TANPA SCROLLBAR DI DESKTOP (100vh, overflow: hidden)
           MENGGUNAKAN GAMBAR ASLI HERO SECTION BERANDA
        ------------------------------------------------------------- */
        html, body {
            min-height: 100vh;
            overflow-x: hidden;
            overflow-y: auto;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-style: normal;
            background-color: #f0f6fc;
            /* Gambar Asli Hero Section Beranda Ditampilkan Terang & Bersih */
            background-image: 
                radial-gradient(ellipse at 50% 50%, rgba(255, 255, 255, 0.45) 0%, rgba(255, 255, 255, 0.15) 60%, transparent 100%),
                url('<?php echo $loginBgUrl; ?>');
            background-size: cover;
            background-position: center bottom;
            background-repeat: no-repeat;
            color: var(--text-dark);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }

        .nav-back-home {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 999px;
            font-size: 0.84rem;
            font-weight: 600;
            color: #154679;
            background: rgba(255, 255, 255, 0.78);
            border: 1px solid rgba(21, 70, 121, 0.16);
            text-decoration: none;
            white-space: nowrap;
            transition: background 0.15s ease, border-color 0.15s ease;
        }
        .nav-back-home:hover {
            background: #ffffff;
            border-color: #154679;
            color: #0d2c4d;
        }
        .btn-login-loading {
            pointer-events: none;
            opacity: 0.78;
        }

        /* -------------------------------------------------------------
           2. TOP HEADER NAVBAR
        ------------------------------------------------------------- */
        .top-navbar {
            position: relative;
            z-index: 3;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 48px;
            width: 100%;
            max-width: 1240px;
            margin: 0 auto;
        }

        .brand-logo-link {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .brand-logo-badge {
            width: 40px;
            height: 40px;
            background: #ffffff;
            border: 1px solid rgba(13, 44, 77, 0.12);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 14px rgba(13, 44, 77, 0.08);
        }

        .brand-logo-icon {
            width: 64px;
            height: 64px;
            object-fit: contain;
            flex-shrink: 0;
            transition: transform 0.2s ease;
        }

        .brand-logo-text {
            display: flex;
            flex-direction: column;
        }

        .brand-logo-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.55rem;
            font-weight: 800;
            color: #154679;
            letter-spacing: -0.5px;
            line-height: 1.1;
        }

        .brand-logo-sub {
            font-size: 0.80rem;
            color: var(--text-muted);
            font-weight: 600;
            letter-spacing: 0.2px;
            line-height: 1.25;
            margin-top: 2px;
        }

        /* -------------------------------------------------------------
           3. MAIN CONTENT (2-Column Split: Bersih Tanpa Garis & Badge)
        ------------------------------------------------------------- */
        .main-content {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1060px;
            margin: auto;
            padding: 0 28px 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 72px;
            flex: 1;
        }

        /* SISI KIRI: Headline & Deskripsi Rapi */
        .hero-left-section {
            flex: 1;
            max-width: 520px;
        }

        .headline-text {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(2.1rem, 3.4vw, 2.75rem);
            font-weight: 800;
            line-height: 1.22;
            letter-spacing: -0.03em;
            color: var(--brand-navy);
            margin-bottom: 20px;
            transform: none !important;
            text-wrap: balance;
        }

        .headline-text span.text-orange {
            background: linear-gradient(135deg, #F26522 0%, #D65518 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
        }

        .headline-description {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.05rem;
            color: var(--text-slate);
            line-height: 1.7;
            margin-bottom: 0;
            font-weight: 500;
            text-align: justify;
            text-justify: inter-word;
            transform: none !important;
        }

        /* -------------------------------------------------------------
           4. SISI KANAN: Card Login Frosted Glass Bersih & Mewah
        ------------------------------------------------------------- */
        .login-card-frosted {
            flex: 0 0 410px;
            background: rgba(255, 255, 255, 0.92); 
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1.5px solid rgba(255, 255, 255, 0.95);
            border-radius: 26px;
            padding: 26px 30px;
            box-shadow: 
                0 25px 60px -10px rgba(13, 44, 77, 0.18),
                0 0 1px rgba(13, 44, 77, 0.12);
            position: relative;
            color: var(--text-dark);
        }

        .card-header-box {
            padding-bottom: 14px;
            margin-bottom: 16px;
            border-bottom: 1px solid #f1f5f9;
        }

        .card-header-box h4 {
            font-size: 1.38rem;
            font-weight: 800;
            color: #154679;
            margin: 0;
            letter-spacing: -0.4px;
        }

        /* Form Controls */
        .form-group-item {
            margin-bottom: 12px;
        }

        .form-label-custom {
            display: block;
            font-size: 0.82rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 5px;
        }

        .input-box {
            display: flex;
            align-items: stretch;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.22s ease;
        }

        .input-box:hover {
            border-color: #cbd5e1;
            background: #ffffff;
        }

        .input-box:focus-within {
            border-color: var(--brand-navy);
            background: #ffffff;
            box-shadow: 0 0 0 3.5px rgba(13, 44, 77, 0.1);
        }

        .input-box-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 14px;
            background: #f1f5f9;
            border-right: 1.5px solid #e2e8f0;
            color: #64748b;
            font-size: 0.95rem;
            transition: color 0.2s;
        }

        .input-box:focus-within .input-box-icon {
            color: var(--brand-navy);
            background: #eff6ff;
        }

        .form-control-custom {
            border: none;
            outline: none;
            padding: 11px 14px;
            font-size: 0.92rem;
            width: 100%;
            color: #0f172a;
            background: transparent;
            font-family: inherit;
            font-weight: 600;
        }

        .form-control-custom::placeholder {
            color: #94a3b8;
            font-size: 0.88rem;
            font-weight: 400;
        }

        .form-select-custom {
            border: none;
            outline: none;
            padding: 11px 14px;
            font-size: 0.92rem;
            width: 100%;
            flex: 1;
            min-width: 0;
            color: #0f172a;
            background: transparent;
            cursor: pointer;
            font-family: inherit;
            font-weight: 700;
            align-items: center;
        }

        .form-select-custom,
        .form-select-custom::picker(select) {
            appearance: base-select;
        }

        .form-select-custom::picker-icon {
            color: #64748b;
            font-size: 0.85rem;
            transition: transform 0.2s ease, color 0.2s ease;
        }

        .form-select-custom:open::picker-icon {
            transform: rotate(180deg);
            color: var(--brand-navy);
        }

        .form-select-custom::picker(select) {
            background-color: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            padding: 6px;
            margin-top: 6px;
            width: anchor-size(width);
            max-height: 236px;
            overflow-y: auto;
            box-shadow: 0 18px 40px -8px rgba(13, 44, 77, 0.22), 0 0 1px rgba(13, 44, 77, 0.12);
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }

        .form-select-custom option {
            background-color: transparent;
            color: #334155;
            padding: 8px 12px;
            border-radius: 9px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.12s ease, color 0.12s ease;
        }

        .form-select-custom option[value=""] {
            color: #94a3b8;
            font-weight: 500;
        }

        .form-select-custom option:hover,
        .form-select-custom option:focus-visible {
            background-color: #f1f5f9;
            color: var(--brand-navy);
        }

        .form-select-custom option:checked {
            background-color: rgba(13, 44, 77, 0.08);
            color: var(--brand-navy);
            font-weight: 700;
        }

        .form-select-custom option::checkmark {
            color: var(--brand-navy);
            font-weight: 700;
            order: 1;
            margin-left: auto;
        }

        /* Password Toggle Button */
        .password-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 14px;
            background: transparent;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            font-size: 1.05rem;
            transition: color 0.2s, transform 0.2s;
        }

        .password-toggle:hover {
            color: var(--brand-navy);
            transform: scale(1.1);
        }

        /* Tombol Masuk */
        .btn-login-navy {
            width: 100%;
            padding: 11px;
            background: linear-gradient(135deg, #0d2c4d 0%, #174275 100%);
            border: none;
            color: #ffffff;
            font-size: 0.94rem;
            font-weight: 700;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 8px 24px rgba(13, 44, 77, 0.25);
            transition: all 0.25s ease;
            margin-top: 14px;
        }

        .btn-login-navy:hover {
            background: linear-gradient(135deg, #10365e 0%, #1e528f 100%);
            box-shadow: 0 10px 28px rgba(13, 44, 77, 0.35);
            transform: translateY(-1.5px);
            color: #ffffff;
        }

        .btn-login-navy:active {
            transform: translateY(1px);
        }

        /* Tombol SSO BPS & Pemisah */
        .btn-sso-bps {
            width: 100%;
            padding: 9.5px 14px;
            background: #eef4fb;
            border: 1.5px solid #bfd4ec;
            color: #154679;
            font-size: 0.92rem;
            font-weight: 700;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(21, 70, 121, 0.06);
            transition: all 0.2s ease;
        }

        .btn-sso-bps:hover {
            background: #e1ecf9;
            border-color: #154679;
            box-shadow: 0 6px 16px rgba(21, 70, 121, 0.14);
            transform: translateY(-1px);
            color: #0d2c4d;
        }

        .tahun-pill-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 0.82rem;
            font-weight: 700;
            color: #154679;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .tahun-pill-btn:hover {
            background: #eef4fb;
            border-color: #bfd4ec;
        }

        .tahun-pill-menu {
            min-width: 112px;
            border-radius: 14px !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 14px 32px rgba(13, 44, 77, 0.14) !important;
            padding: 6px !important;
        }

        .tahun-pill-item {
            border-radius: 8px !important;
            font-size: 0.8rem !important;
            font-weight: 600 !important;
            color: #334155 !important;
            padding: 5px 10px !important;
            display: flex !important;
            align-items: center;
            justify-content: space-between;
        }

        .tahun-pill-item.active {
            background: #eef4fb !important;
            color: #154679 !important;
            font-weight: 700 !important;
        }

        .btn-google-login {
            width: 100%;
            padding: 9.5px 14px;
            background: #ffffff;
            border: 1.5px solid #cbd5e1;
            color: #1e293b;
            font-size: 0.9rem;
            font-weight: 700;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
            transition: background-color 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
        }

        .btn-google-login:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08);
            transform: translateY(-1px);
            color: #0f172a;
        }

        .bps-logo-icon {
            width: 20px;
            height: 20px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .login-audience-label {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #475569;
            margin-bottom: 6px;
            display: block;
        }

        .login-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 12px 0 10px;
            color: var(--text-muted);
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .login-divider::before,
        .login-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border-light);
        }

        /* Alert */
        .alert-custom-danger {
            background-color: #fef2f2;
            border: 1px solid #fee2e2;
            color: #991b1b;
            border-radius: 11px;
            padding: 9px 13px;
            font-size: 0.84rem;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
        }

        .alert-custom-danger .btn-close {
            margin-left: auto;
            padding: 4px;
            font-size: 0.65rem;
        }

        /* -------------------------------------------------------------
           5. BOTTOM FOOTER
        ------------------------------------------------------------- */
        .page-footer {
            position: relative;
            z-index: 3;
            text-align: center;
            padding: 14px 20px;
            font-size: 0.8rem;
            color: #475569;
            font-weight: 600;
        }

        .page-footer a {
            color: var(--brand-navy);
            text-decoration: none;
            font-weight: 700;
            transition: color 0.2s;
        }

        .page-footer a:hover {
            color: var(--primary-orange);
        }

        /* -------------------------------------------------------------
           6. RESPONSIVE BREAKPOINT
        ------------------------------------------------------------- */
        @media (max-width: 991.98px) {
            html, body {
                height: auto;
                min-height: 100vh;
                min-height: 100dvh;
                max-height: none;
                overflow-y: auto;
            }

            .top-navbar {
                padding: 18px 20px;
            }

            .main-content {
                flex-direction: column;
                padding: 16px 20px 32px;
                gap: 32px;
                text-align: center;
                flex: 1 0 auto;
                justify-content: center;
            }

            .hero-left-section {
                flex: none;
                width: 100%;
                max-width: 100%;
            }

            .headline-text {
                font-size: 2.5rem;
                margin-bottom: 16px;
            }

            .login-card-frosted {
                flex: none;
                width: 100%;
                max-width: 410px;
                text-align: left;
                padding: 26px 24px;
            }
        }

        .brand-sub-mobile {
            display: none;
        }

        @media (max-width: 576px) {
            .top-navbar {
                padding: 14px 16px 8px;
                gap: 10px;
            }

            .brand-logo-link {
                gap: 10px;
                max-width: 100%;
                min-width: 0;
            }

            .brand-logo-icon {
                width: 40px;
                height: 40px;
            }

            .brand-logo-text {
                min-width: 0;
            }

            .brand-logo-title {
                font-size: 1.18rem;
            }

            .brand-logo-sub {
                font-size: 0.75rem;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .brand-sub-desktop {
                display: none;
            }

            .brand-sub-mobile {
                display: inline;
            }

            .main-content {
                justify-content: flex-start;
                padding: 20px 16px 24px;
                gap: 16px;
            }

            .headline-text {
                font-size: 1.48rem;
                line-height: 1.22;
                margin-bottom: 0;
            }

            .headline-description {
                display: none;
            }

            .login-card-frosted {
                padding: 20px 18px;
                border-radius: 18px;
            }

            .card-header-box {
                margin-bottom: 14px;
            }

            .card-header-box h4 {
                font-size: 1.08rem;
            }

            .btn-google-login,
            .btn-sso-bps {
                min-height: 44px;
                font-size: 0.875rem;
            }

            .form-control-custom {
                font-size: 16px;
            }

            .footer-beranda-mobile-hide {
                display: none;
            }

            .page-footer {
                background: rgba(255, 255, 255, 0.9);
                backdrop-filter: blur(8px);
                -webkit-backdrop-filter: blur(8px);
                border-top: 1px solid rgba(21, 70, 121, 0.1);
                padding: 11px 16px 14px;
                font-size: 0.75rem;
                line-height: 1.45;
                color: #334155;
            }
        }

    </style>
</head>

<body>

    <!-- 1. TOP HEADER NAVBAR -->
    <header class="top-navbar">
        <a href="<?php echo base_url(); ?>" class="brand-logo-link" title="AKSARA: Akses Data Provinsi Jawa Tengah Dalam Angka">
            <img src="<?php echo base_url('aset/images/logo-aksara.png'); ?>?v=1.0" 
                 alt="Logo AKSARA" 
                 class="brand-logo-icon">
            <div class="brand-logo-text">
                <span class="brand-logo-title">AKSARA</span>
                <span class="brand-logo-sub">
                    <span class="brand-sub-desktop">Akses Data Provinsi Jawa Tengah Dalam Angka</span>
                    <span class="brand-sub-mobile">BPS Provinsi Jawa Tengah</span>
                </span>
            </div>
        </a>
        <a href="<?php echo base_url(); ?>" class="nav-back-home" aria-label="Kembali ke Beranda AKSARA">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            <span>Beranda</span>
        </a>
    </header>

    <!-- 2. MAIN SPLIT CONTENT (Bersih Tanpa Garis Melengkung, Badge, & Stat Pills) -->
    <main class="main-content">
        <!-- SEBELAH KIRI: Headline & Deskripsi Saja -->
        <section class="hero-left-section">
            <!-- Judul Utama -->
            <h1 class="headline-text">
                Satu Data <span class="text-orange">Daerah Dalam Angka</span>
            </h1>

            <!-- Subjudul Deskripsi -->
            <p class="headline-description">
                Sistem pengelolaan Daerah Dalam Angka. Susun, verifikasi, dan publikasikan tabel statistik dalam satu tempat.
            </p>
        </section>

        <!-- SEBELAH KANAN: Card Login Frosted Glass Bersih & Mewah -->
        <section class="login-card-frosted">
            <?php $defaultYear = date('Y'); ?>
            <div class="card-header-box d-flex align-items-center justify-content-between gap-2">
                <h4>Masuk ke AKSARA</h4>
                <div class="dropdown flex-shrink-0">
                    <button type="button" class="tahun-pill-btn" data-bs-toggle="dropdown" aria-expanded="false" title="Pilih Tahun Publikasi">
                        <span id="tahunPillLabel"><?php echo esc($defaultYear); ?></span>
                        <i class="bi bi-chevron-down" style="font-size: 0.68rem;"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end tahun-pill-menu">
                        <?php for ($i = (int)date('Y') + 1; $i >= 2020; $i--): $isCurY = ((int)$defaultYear === $i); ?>
                            <li>
                                <button type="button" class="dropdown-item tahun-pill-item <?php echo $isCurY ? 'active' : ''; ?>" data-year="<?php echo $i; ?>">
                                    <span><?php echo $i; ?></span>
                                    <i class="bi bi-check-lg <?php echo $isCurY ? '' : 'd-none'; ?>" style="color: #154679;"></i>
                                </button>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </div>
            </div>

            <!-- Flashdata / SSO Error Alert -->
            <?php
            $flashMsg = session()->getFlashdata("k");
            $ssoErr   = $ssoErrorMessage ?? '';
            if ($flashMsg || $ssoErr !== ''):
            ?>
                <div class="alert-custom-danger" id="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-6"></i>
                    <div class="flex-grow-1">
                        <?php echo $ssoErr !== '' ? esc($ssoErr) : esc(trim(strip_tags((string) $flashMsg))); ?>
                    </div>
                    <button type="button" class="btn-close" aria-label="Close" onclick="document.getElementById('alert').remove();"></button>
                </div>
            <?php endif; ?>

            <?php
            $showSsoBtn = !empty($ssoBaruEnabled);
            $showGoogleBtn = !empty($googleEnabled);
            $showPasswordForm = !empty($ssoLamaEnabled) || !empty($localLoginEnabled);
            $showBpsGroup = $showSsoBtn || $showPasswordForm;
            ?>

            <?php if ($showGoogleBtn): ?>
                <div>
                    <span class="login-audience-label">Walidata</span>
                    <a href="<?= base_url('admin/google_login'); ?>" id="btnGoogleLogin" class="btn-google-login">
                        <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true">
                            <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                            <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                            <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                            <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                        </svg>
                        <span>Masuk dengan Google</span>
                    </a>
                </div>
            <?php endif; ?>

            <?php if ($showGoogleBtn && $showBpsGroup): ?>
                <hr style="border-color: #cbd5e1; margin: 14px 0;">
            <?php endif; ?>

            <?php if ($showBpsGroup): ?>
                <div>
                    <span class="login-audience-label" style="color: #154679;">Pegawai BPS</span>
                    <?php if ($showSsoBtn): ?>
                        <a href="<?= base_url('admin/sso/login'); ?>" id="btnSsoLogin" class="btn-sso-bps">
                            <img src="<?php echo base_url('aset/images/' . rawurlencode('logo bps transparan.png')); ?>" alt="Logo BPS" class="bps-logo-icon">
                            <span>Masuk dengan SSO BPS</span>
                        </a>
                    <?php endif; ?>

                    <?php if ($showSsoBtn && $showPasswordForm): ?>
                        <div class="login-divider">Atau</div>
                    <?php endif; ?>

                    <?php if ($showPasswordForm): ?>
                        <form action="<?php echo base_url('admin/do_login'); ?>" method="post">
                            <?= csrf_field(); ?>
                            <input type="hidden" name="ta" id="loginTaHidden" value="<?php echo esc($defaultYear); ?>">

                            <div class="form-group-item">
                                <div class="input-box">
                                    <span class="input-box-icon"><i class="bi bi-person"></i></span>
                                    <input type="text"
                                           id="username"
                                           name="u"
                                           class="form-control-custom"
                                           placeholder="Username SSO BPS"
                                           required
                                           autocomplete="username">
                                </div>
                            </div>

                            <div class="form-group-item">
                                <div class="input-box">
                                    <span class="input-box-icon"><i class="bi bi-lock"></i></span>
                                    <input type="password"
                                           id="password"
                                           name="p"
                                           class="form-control-custom"
                                           placeholder="Password SSO BPS"
                                           required
                                           autocomplete="current-password">
                                    <button type="button" class="password-toggle" id="togglePassword" title="Lihat/Sembunyikan password">
                                        <i class="bi bi-eye" id="eyeIcon"></i>
                                    </button>
                                </div>
                            </div>

                            <button type="submit" class="btn-login-navy" style="margin-top: 10px;">
                                <i class="bi bi-box-arrow-in-right"></i>
                                <span>Masuk</span>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <!-- 3. FOOTER -->
    <footer class="page-footer">
        AKSARA &copy; <?php echo date('Y'); ?>
        <a href="https://jateng.bps.go.id" target="_blank" rel="noopener noreferrer">BPS Provinsi Jawa Tengah</a>
        <span class="footer-beranda-mobile-hide">
            <span style="color: #94a3b8; margin: 0 7px;">&middot;</span>
            <a href="<?php echo base_url(); ?>">Beranda</a>
        </span>
        <span style="color: #94a3b8; margin: 0 7px;">&middot;</span>
        <a href="<?php echo base_url('kebijakan-privasi'); ?>">Kebijakan Privasi</a>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Dismiss alert
            const alertEl = document.getElementById('alert');
            if (alertEl) {
                setTimeout(function() {
                    alertEl.remove();
                }, 5000);
            }

            // Password Toggle
            const togglePassword = document.getElementById('togglePassword');
            const password = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (togglePassword && password && eyeIcon) {
                togglePassword.addEventListener('click', function(e) {
                    e.preventDefault();
                    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                    password.setAttribute('type', type);
                    eyeIcon.classList.toggle('bi-eye');
                    eyeIcon.classList.toggle('bi-eye-slash');
                });
            }

            let selectedYear = '<?php echo esc($defaultYear); ?>';
            const yearLabelEl = document.getElementById('tahunPillLabel');
            const loginTaHidden = document.getElementById('loginTaHidden');
            const btnGoogle = document.getElementById('btnGoogleLogin');
            const btnSso = document.getElementById('btnSsoLogin');

            function syncAuthYearLinks() {
                if (!/^\d{4}$/.test(selectedYear)) return;
                [btnGoogle, btnSso].forEach(function(btn) {
                    if (!btn) return;
                    const baseHref = btn.getAttribute('href').split('?')[0];
                    btn.setAttribute('href', baseHref + '?ta=' + encodeURIComponent(selectedYear));
                });
            }
            syncAuthYearLinks();

            document.querySelectorAll('.tahun-pill-item').forEach(function(item) {
                item.addEventListener('click', function() {
                    selectedYear = item.getAttribute('data-year') || selectedYear;
                    if (yearLabelEl) yearLabelEl.textContent = selectedYear;
                    if (loginTaHidden) loginTaHidden.value = selectedYear;
                    syncAuthYearLinks();
                    document.querySelectorAll('.tahun-pill-item').forEach(function(el) {
                        const act = (el === item);
                        el.classList.toggle('active', act);
                        const chk = el.querySelector('i.bi-check-lg');
                        if (chk) chk.classList.toggle('d-none', !act);
                    });
                });
            });

            // Loading state pada tombol login (Google, SSO BPS, dan form password)
            const authTargets = [];
            function attachLinkLoading(el, label) {
                if (!el) return;
                const origHtml = el.innerHTML;
                authTargets.push(function() {
                    el.classList.remove('btn-login-loading');
                    el.removeAttribute('aria-disabled');
                    el.innerHTML = origHtml;
                });
                el.addEventListener('click', function(e) {
                    if (e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0) return;
                    if (el.classList.contains('btn-login-loading')) {
                        e.preventDefault();
                        return;
                    }
                    el.classList.add('btn-login-loading');
                    el.setAttribute('aria-disabled', 'true');
                    el.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span>' + label + '</span>';
                });
            }
            attachLinkLoading(btnGoogle, 'Menghubungkan ke Google...');
            attachLinkLoading(btnSso, 'Menghubungkan ke SSO BPS...');

            const localForm = document.querySelector('.login-card-frosted form');
            if (localForm) {
                const submitBtn = localForm.querySelector('button[type="submit"]');
                if (submitBtn) {
                    const origBtnHtml = submitBtn.innerHTML;
                    authTargets.push(function() {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = origBtnHtml;
                    });
                    localForm.addEventListener('submit', function() {
                        if (typeof localForm.checkValidity === 'function' && !localForm.checkValidity()) return;
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span>Memproses...</span>';
                    });
                }
            }
            window.addEventListener('pageshow', function(e) {
                if (e.persisted) {
                    authTargets.forEach(function(reset) { reset(); });
                }
            });
        });
    </script>
</body>

</html>
