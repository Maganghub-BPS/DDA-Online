<?php
$uri = uri_string();
$isHome = ($uri == '' || $uri == '/' || strpos($uri, 'search') !== false || strpos($uri, 'instansi') !== false);
$isBeranda = ($uri == '' || $uri == '/' || $uri == 'home' || $uri == 'home/index' || current_url() == base_url() || current_url() == base_url('home'));
$isSearch = (strpos($uri, 'search') !== false || strpos(current_url(), 'search') !== false);
$isLogin = (strpos($uri, 'login') !== false || strpos(current_url(), 'login') !== false);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
    $pageTitleFull = (isset($title) && trim((string)$title) !== '' ? trim((string)$title) . ' - ' : '') . 'AKSARA Jawa Tengah';
    $pageMetaDesc  = isset($meta_description) && trim((string)$meta_description) !== ''
        ? mb_strimwidth(preg_replace('/\s+/', ' ', strip_tags((string)$meta_description)), 0, 160, '...')
        : 'AKSARA (Akses Data Provinsi Jawa Tengah Dalam Angka) — Portal resmi data statistik daerah BPS Provinsi Jawa Tengah.';
    $pageOgUrl     = current_url();
    $pageOgImage   = base_url('aset/images/logo-aksara.png');
?>
    <title><?= esc($pageTitleFull) ?></title>
    <meta name="description" content="<?= esc($pageMetaDesc) ?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="AKSARA – BPS Provinsi Jawa Tengah">
    <meta property="og:title" content="<?= esc($pageTitleFull) ?>">
    <meta property="og:description" content="<?= esc($pageMetaDesc) ?>">
    <meta property="og:url" content="<?= esc($pageOgUrl) ?>">
    <meta property="og:image" content="<?= esc($pageOgImage) ?>">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="<?= esc($pageTitleFull) ?>">
    <meta name="twitter:description" content="<?= esc($pageMetaDesc) ?>">
    <meta name="twitter:image" content="<?= esc($pageOgImage) ?>">
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= base_url('aset/images/logo-aksara.png') ?>?v=1.0">
    <link rel="shortcut icon" href="<?= base_url('aset/images/logo-aksara.png') ?>?v=1.0">
    <link rel="apple-touch-icon" href="<?= base_url('aset/images/logo-aksara.png') ?>?v=1.0">
    <?php
        $preloadHeroFile = '';
        if ($isBeranda) {
            $preloadHeroFile = is_file(FCPATH . 'aset/images/hero-home-bg.webp') ? 'aset/images/hero-home-bg.webp' : 'aset/images/hero-home-bg.jpeg';
        } elseif ($isSearch) {
            $preloadHeroFile = is_file(FCPATH . 'aset/images/hero-search-bg.webp') ? 'aset/images/hero-search-bg.webp' : 'aset/images/hero-search-bg.jpeg';
        }
        if ($preloadHeroFile !== '' && is_file(FCPATH . $preloadHeroFile)):
            $preloadHeroVer = filemtime(FCPATH . $preloadHeroFile);
    ?>
    <link rel="preload" as="image" href="<?= base_url($preloadHeroFile) ?>?v=<?= $preloadHeroVer ?>" fetchpriority="high">
    <?php endif; ?>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" integrity="sha384-XGjxtQfXaH2tnPFa9x+ruJTuLE3Aa6LhHSWRr1XeTyhezb4abCG4ccI5AkVDxqC+" crossorigin="anonymous">
    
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
            .navbar-custom {
                view-transition-name: site-navbar;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            ::view-transition-group(*),
            ::view-transition-old(*),
            ::view-transition-new(*) {
                animation-duration: 0.01ms !important;
            }
        }

        :root {
            /* BPS Colors - Lighter and more vibrant */
            --bps-blue: #154679;      
            --bps-blue-light: #245c94;
            --bps-orange: #F26522;    
            --bps-orange-hover: #D65518;
            --bps-green: #10B981; /* Accent green for Pojok Statistik feel */
            
            --bg-body: #F8FAFC;
            --surface: #FFFFFF;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-color: #E2E8F0;
        }

        html {
            scroll-behavior: smooth;
        }

        #instansi, .instansi-section {
            scroll-margin-top: 85px;
        }

        *, body, button, input, select, textarea, h1, h2, h3, h4, h5, h6, .navbar-brand, .nav-link {
            font-family: 'Inter', "Inter Fallback", sans-serif;
        }

        body {
            font-family: 'Inter', "Inter Fallback", sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: clip;
        }

        /* Headings use Inter */
        h1, h2, h3, h4, h5, h6, .navbar-brand {
            font-family: 'Inter', "Inter Fallback", sans-serif;
        }

        h1, h2, .stats-section-title, .judul-tabel-ind {
            text-wrap: balance;
        }

        /* Angka tabel sejajar presisi (standar publikasi statistik) */
        table td, table th {
            font-variant-numeric: tabular-nums;
        }

        /* Standardized Simple Button System (No Over-the-Top Bouncing/Shadows) */
        .btn, button:not(.tt-nav-arrow), .btn-search-bar, .btn-hero-search, .btn-opd-expand, .tcc-btn, .btn-modern-arrow, .btn-rounded-modern, .btn-export {
            transform: none !important;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease, opacity 0.15s ease !important;
        }
        .btn:hover, button:not(.tt-nav-arrow):hover, .btn-search-bar:hover, .btn-hero-search:hover, .btn-opd-expand:hover, .tcc-btn:hover, .btn-modern-arrow:hover, .btn-rounded-modern:hover, .btn-export:hover {
            transform: none !important;
        }
        .btn:active, button:not(.tt-nav-arrow):active, .btn-search-bar:active, .btn-hero-search:active, .btn-opd-expand:active, .tcc-btn:active {
            transform: none !important;
            opacity: 0.9 !important;
        }

        /* Modern Sleek Navbar - Transparent & Seamless over Hero Section */
        .navbar-custom {
            padding: 18px 0;
            position: fixed;
            top: 0; 
            left: 0; 
            right: 0;
            z-index: 1050;
            background: transparent !important;
            border-bottom: 1px solid transparent !important;
            box-shadow: none !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            transition: background 0.3s cubic-bezier(0.4, 0, 0.2, 1), 
                        padding 0.3s cubic-bezier(0.4, 0, 0.2, 1), 
                        box-shadow 0.3s cubic-bezier(0.4, 0, 0.2, 1), 
                        border-color 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Scrolled State: Crisp Pure White with Soft Elevation */
        .navbar-custom.scrolled {
            padding: 12px 0;
            background: #ffffff !important;
            border-bottom: 1px solid rgba(226, 232, 240, 0.95) !important;
            box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08) !important;
        }

        /* Brand Logo Typography & Modern Logo Mark */
        .navbar-brand {
            font-family: 'Inter', "Inter Fallback", sans-serif;
            font-weight: 800;
            font-size: 1.55rem;
            display: flex;
            align-items: center;
            gap: 12px;
            letter-spacing: -0.4px;
            text-decoration: none;
        }
        .navbar-brand-logo-img {
            width: 64px;
            height: 64px;
            object-fit: contain;
            flex-shrink: 0;
            transition: transform 0.2s ease;
        }
        .navbar-brand .brand-title {
            font-weight: 800;
            line-height: 1.1;
            font-size: 1.55rem;
            display: flex;
            align-items: center;
            letter-spacing: -0.5px;
            color: var(--bps-blue);
        }
        .navbar-brand .brand-title .brand-accent {
            color: var(--bps-orange);
        }
        .navbar-brand .brand-subtitle {
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 0.2px;
            font-family: 'Inter', "Inter Fallback", sans-serif;
            line-height: 1.2;
            margin-top: 2px;
            color: #64748b;
        }

        /* Clean Standard Navbar Navigation */
        .navbar-custom .nav-link {
            font-family: 'Inter', "Inter Fallback", sans-serif;
            font-weight: 600;
            font-size: 0.98rem;
            padding: 8px 16px !important;
            transition: color 0.2s ease;
            display: inline-flex;
            align-items: center;
            position: relative;
            color: #334155 !important;
            text-shadow: none !important;
        }

        .navbar-custom .nav-link i {
            font-size: 0.94rem;
            transition: color 0.2s ease;
            color: #64748b;
            text-shadow: none !important;
            filter: none !important;
        }

        .navbar-custom .nav-link:hover {
            color: var(--bps-blue) !important;
        }
        .navbar-custom .nav-link:hover i {
            color: var(--bps-blue);
        }

        .navbar-custom .nav-link.active {
            color: var(--bps-orange) !important;
            font-weight: 700 !important;
            text-shadow: none !important;
        }
        .navbar-custom .nav-link.active i {
            color: var(--bps-orange) !important;
            text-shadow: none !important;
            filter: none !important;
        }

        /* Orange Underline Indicator strictly on Active Navbar Link */
        .navbar-custom .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 14px;
            right: 14px;
            height: 3px;
            background: var(--bps-orange);
            border-radius: 4px;
            transform: scaleX(0);
            transform-origin: center;
            transition: transform 0.22s ease, opacity 0.22s ease;
        }
        .navbar-custom .nav-link.active::after {
            transform: scaleX(1);
        }
        .navbar-custom .nav-link:hover::after {
            transform: scaleX(1);
            opacity: 0.5;
        }
        .navbar-custom .nav-link.active:hover::after {
            opacity: 1;
        }

        /* ===== SOLID NAVY BLUE LOGIN CTA BUTTON (SIMPLE & CLEAN) ===== */
        .navbar-custom .btn-nav-login {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 8px 22px !important;
            font-family: 'Inter', "Inter Fallback", sans-serif;
            font-weight: 700;
            font-size: 0.93rem;
            line-height: 1.2;
            color: #ffffff !important;
            text-decoration: none;
            background: var(--bps-blue) !important;
            border: none !important;
            border-radius: 50px;
            box-shadow: 0 2px 6px rgba(21, 70, 121, 0.2);
            transition: background-color 0.15s ease, opacity 0.15s ease !important;
            cursor: pointer;
            transform: none !important;
        }

        .navbar-custom .btn-nav-login i {
            font-size: 0.92rem;
            color: #ffffff !important;
            transform: none !important;
        }

        .navbar-custom .btn-nav-login span {
            font-weight: 700;
            letter-spacing: 0.2px;
            color: #ffffff !important;
        }

        .navbar-custom .btn-nav-login:hover {
            background: #113861 !important;
            color: #ffffff !important;
            box-shadow: 0 2px 6px rgba(21, 70, 121, 0.25) !important;
            transform: none !important;
        }

        .navbar-custom .btn-nav-login:active {
            opacity: 0.9 !important;
            transform: none !important;
        }

        .navbar-custom .btn-nav-login.active {
            background: #113861 !important;
        }

        .navbar-custom.scrolled .btn-nav-login {
            background: var(--bps-blue) !important;
        }

        .navbar-custom.scrolled .btn-nav-login:hover {
            background: #113861 !important;
        }

        /* Mobile Navbar & Slide-Over Drawer (Opsi 2) */
        .navbar-custom .navbar-toggler {
            width: 38px;
            height: 38px;
            padding: 0;
            border: 1px solid #e2e8f0 !important;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.85);
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        @media (max-width: 991.98px) {
            .navbar-custom .navbar-toggler {
                display: inline-flex;
            }
        }
        .navbar-custom .navbar-toggler i {
            color: var(--bps-blue) !important;
            font-size: 1rem;
        }
        .navbar-custom .navbar-brand {
            min-width: 0;
        }
        .navbar-custom .navbar-brand > div {
            min-width: 0;
        }
        .navbar-custom .navbar-brand .brand-subtitle {
            display: block;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        @media (max-width: 991.98px) {
            .navbar-custom > .container {
                flex-wrap: nowrap;
                gap: 10px;
            }
            .navbar-custom .navbar-brand {
                flex: 1 1 auto;
                margin-right: 0;
            }
            #navbarNav.offcanvas-lg {
                width: 280px;
                max-width: 84vw;
                border-left: 1px solid #e2e8f0;
                box-shadow: -8px 0 28px rgba(15, 23, 42, 0.14);
            }
            #navbarNav .offcanvas-header {
                height: 64px;
                padding: 0 16px;
                border-bottom: 1px solid #e2e8f0;
            }
            #navbarNav .offcanvas-title {
                font-size: 0.95rem;
                font-weight: 800;
                color: var(--bps-blue);
            }
            #navbarNav .btn-drawer-close {
                width: 34px;
                height: 34px;
                border-radius: 8px;
                border: 1px solid #e2e8f0;
                background: #f8fafc;
                color: #475569;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
            #navbarNav .offcanvas-body {
                padding: 14px;
                display: flex;
                flex-direction: column;
            }
            #navbarNav .navbar-nav {
                width: 100%;
                flex: 1;
                align-items: stretch !important;
                gap: 4px !important;
            }
            #navbarNav .nav-item {
                width: 100%;
            }
            #navbarNav .nav-link {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 11px 12px !important;
                border-radius: 10px;
                color: #334155 !important;
                font-size: 0.92rem;
            }
            #navbarNav .nav-link i {
                width: 18px;
                text-align: center;
                color: #64748b;
            }
            #navbarNav .nav-link.active {
                background: #eff6ff;
                color: var(--bps-blue) !important;
            }
            #navbarNav .nav-link.active i {
                color: var(--bps-blue) !important;
            }
            #navbarNav .nav-link::after {
                display: none !important;
            }
            #navbarNav .nav-item-login {
                margin-top: auto;
                padding-top: 14px;
                border-top: 1px solid #e2e8f0;
            }
            #navbarNav .btn-nav-login {
                width: 100%;
                justify-content: center;
                padding: 11px 16px !important;
                border-radius: 10px;
            }
        }

        body.has-fixed-navbar {
            padding-top: 108px;
        }

        @media (max-width: 576px) {
            body.has-fixed-navbar {
                padding-top: 68px;
            }
            .navbar-custom {
                padding: 10px 0 !important;
            }
            .navbar-brand-logo-img {
                width: 38px !important;
                height: 38px !important;
            }
            .navbar-brand .brand-title {
                font-size: 1.12rem !important;
                line-height: 1.1;
            }
            .navbar-brand .brand-subtitle {
                font-size: 0.67rem !important;
                margin-top: 2px;
            }
        }

        html, body {
            max-width: 100%;
            overflow-x: clip;
        }

        main {
            flex: 1;
            padding-top: 0;
            width: 100%;
            max-width: 100%;
            overflow-x: clip;
        }

        /* Mega Footer Modern & Elegant */
        .footer-mega {
            background: linear-gradient(180deg, #0e2a4a 0%, #0a1f36 100%);
            color: rgba(255, 255, 255, 0.85);
            padding: 68px 0 28px;
            position: relative;
            overflow: hidden;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.05);
        }

        .footer-content {
            position: relative;
            z-index: 10;
        }

        .footer-logo-img {
            object-fit: contain;
            flex-shrink: 0;
        }

        .footer-brand-title {
            font-family: 'Inter', "Inter Fallback", sans-serif;
            font-weight: 800;
            font-size: 1.55rem;
            letter-spacing: -0.4px;
            color: #ffffff;
            line-height: 1.15;
        }

        .footer-brand-subtitle {
            font-family: 'Inter', "Inter Fallback", sans-serif;
            font-size: 0.84rem;
            font-weight: 600;
            color: #94a3b8;
            letter-spacing: 0.3px;
            margin-top: 3px;
            line-height: 1.25;
        }

        .footer-desc {
            font-family: 'Inter', "Inter Fallback", sans-serif;
            font-size: 0.92rem;
            color: #cbd5e1;
            line-height: 1.65;
            max-width: 430px;
        }

        .social-links {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            font-size: 0.92rem;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #cbd5e1;
            border-radius: 10px;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
        }
        .social-links a:hover {
            background: var(--bps-orange);
            color: #ffffff;
            border-color: var(--bps-orange);
            transform: translateY(-3px);
            box-shadow: 0 6px 18px rgba(242, 101, 34, 0.35);
        }

        /* Headings */
        .footer-title {
            color: #ffffff;
            font-family: 'Inter', "Inter Fallback", sans-serif;
            font-weight: 700;
            font-size: 1.1rem;
            letter-spacing: -0.2px;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }
        .footer-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 28px;
            height: 3px;
            border-radius: 3px;
            background: var(--bps-orange);
        }

        /* Navigation Links */
        .footer-links-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .footer-link {
            color: #cbd5e1;
            text-decoration: none;
            display: flex;
            align-items: flex-start;
            font-size: 0.92rem;
            font-weight: 500;
            font-family: 'Inter', "Inter Fallback", sans-serif;
            transition: all 0.22s ease;
            width: fit-content;
            line-height: 1.4;
        }

        .footer-link-icon {
            font-size: 0.72rem;
            color: #94a3b8;
            transition: all 0.22s ease;
            margin-right: 8px;
            margin-top: 3px;
            flex-shrink: 0;
        }

        .footer-link:hover {
            color: #ffffff;
            transform: translateX(4px);
        }
        .footer-link:hover .footer-link-icon {
            color: var(--bps-orange);
            transform: translateX(2px);
        }

        /* Contact Details */
        .footer-contact-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .footer-contact-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            text-decoration: none;
            color: inherit;
            transition: all 0.22s ease;
        }

        .footer-contact-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: var(--bps-orange);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            flex-shrink: 0;
            transition: all 0.22s ease;
        }

        .footer-contact-label {
            display: block;
            font-size: 0.74rem;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #94a3b8;
            font-weight: 700;
            margin-bottom: 2px;
            font-family: 'Inter', "Inter Fallback", sans-serif;
        }

        .footer-contact-val {
            font-size: 0.9rem;
            color: #f1f5f9;
            line-height: 1.5;
            font-family: 'Inter', "Inter Fallback", sans-serif;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .footer-contact-link:hover .footer-contact-icon {
            background: rgba(242, 101, 34, 0.18);
            border-color: rgba(242, 101, 34, 0.4);
            transform: scale(1.05);
        }
        .footer-contact-link:hover .footer-contact-val {
            color: #ffffff;
        }

        /* Responsive Mobile Footer: Kolom Navigasi & Hubungi Kami Bersebelahan */
        @media (max-width: 767.98px) {
            .footer-mega {
                padding: 45px 0 24px;
            }
            .footer-contact-item {
                gap: 10px;
            }
            .footer-contact-icon {
                width: 30px;
                height: 30px;
                font-size: 0.8rem;
                border-radius: 8px;
            }
            .footer-contact-label {
                font-size: 0.65rem;
                letter-spacing: 0.4px;
                margin-bottom: 1px;
            }
            .footer-contact-val {
                font-size: 0.8rem;
                line-height: 1.35;
                word-break: break-word;
            }
            .footer-link {
                font-size: 0.82rem;
            }
            .footer-title {
                font-size: 0.96rem;
                margin-bottom: 14px;
                padding-bottom: 8px;
            }
            .latifa-widget {
                bottom: 14px;
                right: 14px;
            }
            .latifa-btn {
                width: 44px;
                height: 44px;
                border-width: 2px;
            }
            .footer-links-list {
                gap: 10px;
            }
            .footer-contact-list {
                gap: 12px;
            }
        }

        /* Bottom Copyright & Status Bar */
        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 48px;
            padding-top: 24px;
        }

        .footer-copyright {
            font-size: 0.88rem;
            color: #94a3b8;
            font-family: 'Inter', "Inter Fallback", sans-serif;
        }
        .footer-copyright strong {
            color: #e2e8f0;
        }

        /* Floating LATIFA Button */
        .latifa-widget {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 1030;
        }
        .latifa-btn {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background-color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.18), 0 2px 6px rgba(0, 0, 0, 0.08);
            border: 3px solid #ffffff;
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s ease;
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }
        .latifa-btn:hover {
            transform: scale(1.12);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
            border-color: #ffffff;
        }
        .latifa-btn-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            display: block;
        }
        .latifa-tooltip {
            position: absolute;
            right: 68px;
            top: 50%;
            transform: translateY(-50%) translateX(10px);
            background: #1e293b;
            color: #ffffff;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 600;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: all 0.25s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            font-family: 'Inter', "Inter Fallback", sans-serif;
        }
        .latifa-tooltip::after {
            content: '';
            position: absolute;
            right: -5px;
            top: 50%;
            transform: translateY(-50%);
            border-width: 5px 0 5px 5px;
            border-style: solid;
            border-color: transparent transparent transparent #1e293b;
        }
        .latifa-widget:hover .latifa-tooltip {
            opacity: 1;
            transform: translateY(-50%) translateX(0);
        }
        @media (max-width: 576px) {
            .latifa-widget {
                bottom: 14px;
                right: 14px;
            }
            .latifa-btn {
                width: 44px;
                height: 44px;
                border-width: 2px;
            }
            .latifa-tooltip {
                display: none;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .latifa-widget {
                animation: none;
            }
        }

        /* Aksen blur backdrop seragam untuk seluruh modal */
        .modal-backdrop {
            --bs-backdrop-bg: rgba(15, 23, 42, 0.45);
            background-color: rgba(15, 23, 42, 0.45) !important;
            backdrop-filter: blur(2px);
            -webkit-backdrop-filter: blur(2px);
        }
        .modal-backdrop.show {
            opacity: 1 !important;
        }
        dialog::backdrop {
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(2px);
            -webkit-backdrop-filter: blur(2px);
        }

        .footer-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .footer-back-top {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #e2e8f0;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 999px;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }
        .footer-back-top:hover {
            background: rgba(255, 255, 255, 0.16);
            border-color: rgba(255, 255, 255, 0.3);
            color: #ffffff;
        }
        @media (max-width: 767.98px) {
            .footer-bottom {
                justify-content: center;
                text-align: center;
            }
        }

        /* Tampilan Cetak Bersih (Ctrl+P) */
        @media print {
            @page {
                margin: 12mm;
            }
            body,
            body.has-fixed-navbar {
                padding-top: 0 !important;
                background: #ffffff !important;
                color: #000000 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .navbar-custom,
            .offcanvas,
            .offcanvas-backdrop,
            .latifa-widget,
            footer,
            .site-footer,
            .table-top-bar,
            .table-actions,
            .mobile-scroll-hint,
            .no-print {
                display: none !important;
            }
            .container {
                max-width: 100% !important;
                width: 100% !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
            }
            .header-modern-v2 {
                background: #ffffff !important;
                box-shadow: none !important;
                border-bottom: 1.5px solid #cbd5e1 !important;
                padding: 0 0 10px !important;
                margin-bottom: 12px !important;
            }
            .table-responsive,
            .table-card,
            .card-table,
            .data-card {
                overflow: visible !important;
                max-height: none !important;
                box-shadow: none !important;
                border-color: #cbd5e1 !important;
            }
            table {
                font-size: 9.5pt !important;
            }
            thead {
                display: table-header-group;
            }
            tr {
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }

    </style>
</head>
<body <?= !$isHome ? 'class="has-fixed-navbar"' : '' ?>>

    <nav class="navbar navbar-expand-lg navbar-custom <?= !$isHome ? 'scrolled' : '' ?>" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="<?= base_url() ?>" title="AKSARA: Akses Data Provinsi Jawa Tengah Dalam Angka">
                <img src="<?= base_url('aset/images/logo-aksara.png') ?>?v=1.0" alt="Logo AKSARA" class="navbar-brand-logo-img me-2">
                <div class="d-flex flex-column">
                    <div class="brand-title">AKSARA</div>
                    <span class="brand-subtitle">Akses Data Provinsi Jawa Tengah Dalam Angka</span>
                </div>
            </a>
            <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-label="Buka menu navigasi">
                <i class="bi bi-list"></i>
            </button>
            <div class="offcanvas-lg offcanvas-end flex-grow-0" tabindex="-1" id="navbarNav" aria-labelledby="navbarDrawerLabel">
                <div class="offcanvas-header d-lg-none">
                    <span class="offcanvas-title" id="navbarDrawerLabel">Menu AKSARA</span>
                    <button type="button" class="btn-drawer-close" data-bs-dismiss="offcanvas" data-bs-target="#navbarNav" aria-label="Tutup menu">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <div class="offcanvas-body justify-content-lg-end">
                    <ul class="navbar-nav align-items-lg-center gap-1 gap-lg-3">
                        <li class="nav-item">
                            <a class="nav-link <?= $isBeranda ? 'active' : '' ?>" id="nav-link-beranda" href="<?= base_url() ?>">
                                <i class="bi bi-house-fill me-1"></i> Beranda
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="nav-link-instansi" href="<?= base_url('#instansi') ?>">
                                <i class="bi bi-bank2 me-1"></i> Instansi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $isSearch ? 'active' : '' ?>" id="nav-link-jelajah" href="<?= base_url('home/search') ?>">
                                <i class="bi bi-compass-fill me-1"></i> Jelajah Data
                            </a>
                        </li>
                        <li class="nav-item nav-item-login ms-lg-2">
                            <?php if (!empty(session()->get('admin_valid'))): ?>
                            <a class="btn-nav-login" id="nav-link-login" href="<?= base_url('admin') ?>" title="Masuk ke Dashboard Pengelola">
                                <i class="bi bi-speedometer2"></i>
                                <span>Dashboard</span>
                            </a>
                            <?php else: ?>
                            <a class="btn-nav-login <?= $isLogin ? 'active' : '' ?>" id="nav-link-login" href="<?= base_url('admin/login') ?>" title="Login Portal Pengelola">
                                <i class="bi bi-box-arrow-in-right"></i>
                                <span>Login</span>
                            </a>
                            <?php endif; ?>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <main>
        <?= view($page) ?>
    </main>

    <footer class="footer-mega">
        <div class="container footer-content">
            <div class="row gx-3 gx-sm-4 gx-lg-5 gy-4 justify-content-between mb-2">
                <!-- Kolom 1: Profil / Brand -->
                <div class="col-12 col-lg-5 pe-lg-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img src="<?= base_url('aset/images/logo-aksara.png') ?>?v=1.0" alt="Logo AKSARA" width="64" height="64" class="footer-logo-img">
                        <div>
                            <div class="footer-brand-title">
                                AKSARA
                            </div>
                            <div class="footer-brand-subtitle" style="color: #cbd5e1;">
                                Akses Data Provinsi Jawa Tengah Dalam Angka
                            </div>
                        </div>
                    </div>
                    
                    <p class="footer-desc mb-4">
                        Portal resmi AKSARA (Akses Data Provinsi Jawa Tengah Dalam Angka) yang menyediakan akses cepat, akurat, dan terstruktur ke basis data indikator statistik se-Jawa Tengah untuk mendukung perumusan kebijakan berbasis data.
                    </p>
                    
                    <div class="social-links">
                        <a href="https://facebook.com/bpsprovjateng" target="_blank" rel="noopener noreferrer" title="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="https://twitter.com/bpsprovjateng" target="_blank" rel="noopener noreferrer" title="Twitter / X"><i class="bi bi-twitter-x"></i></a>
                        <a href="https://instagram.com/bpsprovjateng" target="_blank" rel="noopener noreferrer" title="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="https://www.youtube.com/@BPSProvinsiJawaTengah" target="_blank" rel="noopener noreferrer" title="YouTube"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
                
                <!-- Kolom 2: Navigasi Cepat -->
                <div class="col-5 col-sm-5 col-md-5 col-lg-3 ps-lg-4">
                    <h6 class="footer-title">Navigasi Portal</h6>
                    <div class="footer-links-list">
                        <a href="<?= base_url() ?>" class="footer-link">
                            <i class="bi bi-chevron-right footer-link-icon"></i>
                            <span>Beranda Utama</span>
                        </a>
                        <a href="<?= base_url('#instansi') ?>" class="footer-link">
                            <i class="bi bi-chevron-right footer-link-icon"></i>
                            <span>Jelajah Instansi</span>
                        </a>
                        <a href="<?= base_url('home/search') ?>" class="footer-link">
                            <i class="bi bi-chevron-right footer-link-icon"></i>
                            <span>Jelajah Data</span>
                        </a>
                        <a href="<?= base_url('admin/login') ?>" class="footer-link">
                            <i class="bi bi-chevron-right footer-link-icon"></i>
                            <span>Portal Pengelola Data</span>
                        </a>
                        <a href="<?= base_url('kebijakan-privasi') ?>" class="footer-link">
                            <i class="bi bi-chevron-right footer-link-icon"></i>
                            <span>Kebijakan Privasi</span>
                        </a>
                    </div>
                </div>
                
                <!-- Kolom 3: Hubungi Kami -->
                <div class="col-7 col-sm-7 col-md-7 col-lg-4 ps-lg-3">
                    <h6 class="footer-title">Hubungi Kami</h6>
                    <div class="footer-contact-list">
                        <a href="https://maps.google.com/?q=BPS+Provinsi+Jawa+Tengah" target="_blank" rel="noopener noreferrer" class="footer-contact-item footer-contact-link">
                            <div class="footer-contact-icon">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                            <div>
                                <span class="footer-contact-label">Alamat Kantor</span>
                                <span class="footer-contact-val">Jl. Pahlawan No. 6, Pleburan, Kec. Semarang Selatan, Kota Semarang, Jawa Tengah 50241</span>
                            </div>
                        </a>

                        <a href="tel:0248412802" class="footer-contact-item footer-contact-link">
                            <div class="footer-contact-icon">
                                <i class="bi bi-telephone-fill"></i>
                            </div>
                            <div>
                                <span class="footer-contact-label">Telepon Kantor</span>
                                <span class="footer-contact-val">(024) 8412802 / 8412804</span>
                            </div>
                        </a>

                        <a href="mailto:jateng@bps.go.id" class="footer-contact-item footer-contact-link">
                            <div class="footer-contact-icon">
                                <i class="bi bi-envelope-fill"></i>
                            </div>
                            <div>
                                <span class="footer-contact-label">Email Pelayanan</span>
                                <span class="footer-contact-val">jateng@bps.go.id</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Bottom Copyright Bar -->
            <div class="footer-bottom">
                <div class="footer-copyright">
                    &copy; <?= date('Y') ?> <strong>Badan Pusat Statistik Provinsi Jawa Tengah</strong>. Hak Cipta Dilindungi.
                </div>
                <button type="button" class="footer-back-top" onclick="window.scrollTo({ top: 0, behavior: 'smooth' });" aria-label="Kembali ke atas">
                    <span>Kembali ke atas</span>
                    <i class="bi bi-arrow-up"></i>
                </button>
            </div>
        </div>
    </footer>

    <!-- Floating LATIFA Button -->
    <div class="latifa-widget">
        <span class="latifa-tooltip">Kunjungi LATIFA</span>
        <a href="https://latifa.jateng.pro/" target="_blank" rel="noopener noreferrer" class="latifa-btn" title="LATIFA - Layanan Terpadu Informasi Statistik & Konsultasi BPS Jateng" aria-label="LATIFA BPS Jawa Tengah">
            <img src="<?= base_url('aset/images/latifa.svg') ?>?v=1.0" alt="Logo LATIFA" width="52" height="52" class="latifa-btn-img">
        </a>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>

        // Sticky Navbar: Seamless over Hero, Clean Pure White on Scroll
        <?php if ($isHome): ?>
        function handleNavbarScroll() {
            const navbar = document.getElementById('mainNavbar');
            if (!navbar) return;
            if (window.scrollY > 20) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        }
        window.addEventListener('scroll', handleNavbarScroll, { passive: true });
        window.addEventListener('DOMContentLoaded', handleNavbarScroll);
        handleNavbarScroll();
        <?php else: ?>
        function syncFixedNavbarOffset() {
            const navbar = document.getElementById('mainNavbar');
            const navCollapse = document.getElementById('navbarNav');
            if (!navbar) return;
            if (navCollapse && navCollapse.classList.contains('show')) return;
            document.body.style.paddingTop = (navbar.offsetHeight + 8) + 'px';
        }
        window.addEventListener('DOMContentLoaded', syncFixedNavbarOffset);
        window.addEventListener('load', syncFixedNavbarOffset);
        window.addEventListener('resize', syncFixedNavbarOffset);
        syncFixedNavbarOffset();
        <?php endif; ?>

        // Navigasi Cerdas & ScrollSpy untuk Beranda dan Instansi
        (function() {
            const navLinkBeranda = document.getElementById('nav-link-beranda');
            const navLinkInstansi = document.getElementById('nav-link-instansi');
            const instansiSection = document.getElementById('instansi');

            function setActiveNav(target) {
                if (!navLinkBeranda || !navLinkInstansi) return;
                if (target === 'instansi') {
                    navLinkInstansi.classList.add('active');
                    navLinkBeranda.classList.remove('active');
                } else if (target === 'beranda') {
                    navLinkBeranda.classList.add('active');
                    navLinkInstansi.classList.remove('active');
                }
            }

            // Jalankan logika ScrollSpy hanya jika section #instansi ada di halaman saat ini (Beranda)
            if (instansiSection) {
                let scrollTimeout;
                let isAutoScrolling = false;

                function scrollToInstansi() {
                    const navHeight = document.getElementById('mainNavbar')?.offsetHeight || 75;
                    const targetY = instansiSection.getBoundingClientRect().top + window.pageYOffset - (navHeight + 10);
                    window.scrollTo({ top: Math.max(0, targetY), behavior: 'smooth' });
                }

                function checkScrollSpy() {
                    if (isAutoScrolling) return;
                    const rect = instansiSection.getBoundingClientRect();
                    const navHeight = document.getElementById('mainNavbar')?.offsetHeight || 75;

                    // Section #instansi dianggap aktif HANYA ketika area Jelajahi Instansi sedang berada di fokus layar utama
                    // (rect.top telah mendekati navbar dan rect.bottom belum terlewati ke atas)
                    const isInInstansiView = (rect.top <= navHeight + 70 && rect.bottom >= navHeight + 70);

                    if (isInInstansiView) {
                        setActiveNav('instansi');
                    } else {
                        // Di luar section #instansi (baik di atasnya seperti Hero maupun di bawahnya seperti Tabel Terbaru & Kenali Fitur Portal), status nav bar adalah Beranda!
                        setActiveNav('beranda');
                        // Jika hash #instansi masih tersisa di URL, bersihkan secara halus
                        if (window.location.hash === '#instansi' && history.replaceState) {
                            history.replaceState(null, null, window.location.pathname + window.location.search);
                        }
                    }
                }

                // 1. Sinkronisasi status saat halaman dimuat jika terdapat hash #instansi
                if (window.location.hash === '#instansi') {
                    setActiveNav('instansi');
                    isAutoScrolling = true;
                    setTimeout(function() {
                        scrollToInstansi();
                        clearTimeout(scrollTimeout);
                        scrollTimeout = setTimeout(function() {
                            isAutoScrolling = false;
                            checkScrollSpy();
                        }, 800);
                    }, 300);
                } else {
                    checkScrollSpy();
                }

                function closeMobileDrawer() {
                    const navDrawer = document.getElementById('navbarNav');
                    if (navDrawer && navDrawer.classList.contains('show') && window.bootstrap && bootstrap.Offcanvas) {
                        const bsOffcanvas = bootstrap.Offcanvas.getInstance(navDrawer) || new bootstrap.Offcanvas(navDrawer);
                        bsOffcanvas.hide();
                    }
                }

                // 2. Klik menu Beranda saat berada di halaman Beranda
                if (navLinkBeranda) {
                    navLinkBeranda.addEventListener('click', function(e) {
                        e.preventDefault();
                        closeMobileDrawer();
                        setActiveNav('beranda');
                        isAutoScrolling = true;
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                        if (history.replaceState) {
                            history.replaceState(null, null, '<?= base_url() ?>');
                        }
                        clearTimeout(scrollTimeout);
                        scrollTimeout = setTimeout(function() {
                            isAutoScrolling = false;
                            checkScrollSpy();
                        }, 800);
                    });
                }

                // 3. Smooth scroll ke #instansi saat tautan #instansi diklik
                document.querySelectorAll('a[href*="#instansi"]').forEach(function(anchor) {
                    anchor.addEventListener('click', function(e) {
                        e.preventDefault();
                        closeMobileDrawer();
                        setActiveNav('instansi');
                        isAutoScrolling = true;
                        scrollToInstansi();
                        if (history.pushState) {
                            history.pushState(null, null, '<?= base_url('#instansi') ?>');
                        }
                        clearTimeout(scrollTimeout);
                        scrollTimeout = setTimeout(function() {
                            isAutoScrolling = false;
                            checkScrollSpy();
                        }, 800);
                    });
                });

                // 4. ScrollSpy dinamis saat pengguna scroll manual di halaman Beranda
                let isTicking = false;
                window.addEventListener('scroll', function() {
                    if (!isTicking) {
                        window.requestAnimationFrame(function() {
                            checkScrollSpy();
                            isTicking = false;
                        });
                        isTicking = true;
                    }
                }, { passive: true });

                // 5. Listener saat pengguna menekan tombol Back / Forward pada browser
                window.addEventListener('hashchange', function() {
                    if (window.location.hash === '#instansi') {
                        setActiveNav('instansi');
                        isAutoScrolling = true;
                        scrollToInstansi();
                        clearTimeout(scrollTimeout);
                        scrollTimeout = setTimeout(function() {
                            isAutoScrolling = false;
                            checkScrollSpy();
                        }, 800);
                    } else {
                        checkScrollSpy();
                    }
                });
            }
        })();
    </script>
</body>
</html>
