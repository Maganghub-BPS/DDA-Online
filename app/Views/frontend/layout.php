<?php
$uri = uri_string();
$isHome = ($uri == '' || $uri == '/' || strpos($uri, 'search') !== false || strpos($uri, 'jelajah') !== false || strpos($uri, 'instansi') !== false || strpos($uri, 'kebijakan-privasi') !== false);
$isBeranda = ($uri == '' || $uri == '/' || $uri == 'home' || $uri == 'home/index' || current_url() == base_url() || current_url() == base_url('home'));
$isInstansi = (strpos($uri, 'instansi') !== false || strpos(current_url(), 'instansi') !== false);
$isPrivacy = (strpos($uri, 'kebijakan-privasi') !== false || strpos(current_url(), 'kebijakan-privasi') !== false);
$isSearch = (strpos($uri, 'search') !== false || strpos($uri, 'jelajah') !== false || strpos(current_url(), 'search') !== false || strpos(current_url(), 'jelajah') !== false);
$isLogin = (strpos($uri, 'login') !== false || strpos(current_url(), 'login') !== false);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
    if ($isBeranda) {
        $pageTitleFull = 'AKSARA - Portal Data Statistik Jawa Tengah';
    } else {
        $pageTitleFull = (isset($title) && trim((string)$title) !== '' ? trim((string)$title) . ' - ' : '') . 'AKSARA';
    }
    $pageMetaDesc  = isset($meta_description) && trim((string)$meta_description) !== ''
        ? mb_strimwidth(preg_replace('/\s+/', ' ', strip_tags((string)$meta_description)), 0, 160, '...')
        : 'AKSARA (Akses Data Provinsi Jawa Tengah Dalam Angka) - Portal resmi data statistik daerah BPS Provinsi Jawa Tengah.';
    $pageOgUrl     = isset($canonical_url) && trim((string)$canonical_url) !== '' ? trim((string)$canonical_url) : current_url();
    $pageOgImage   = base_url('aset/images/logo-aksara.png');
?>
    <title><?= esc($pageTitleFull) ?></title>
    <meta name="description" content="<?= esc($pageMetaDesc) ?>">
    <link rel="canonical" href="<?= esc($pageOgUrl) ?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="AKSARA - BPS Provinsi Jawa Tengah">
    <meta property="og:title" content="<?= esc($pageTitleFull) ?>">
    <meta property="og:description" content="<?= esc($pageMetaDesc) ?>">
    <meta property="og:url" content="<?= esc($pageOgUrl) ?>">
    <meta property="og:image" content="<?= esc($pageOgImage) ?>">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="<?= esc($pageTitleFull) ?>">
    <meta name="twitter:description" content="<?= esc($pageMetaDesc) ?>">
    <meta name="twitter:image" content="<?= esc($pageOgImage) ?>">
    <?php if (!empty($dataset_schema) && is_array($dataset_schema)): ?>
    <script type="application/ld+json"><?= json_encode($dataset_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
    <?php endif; ?>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= base_url('aset/images/logo-aksara.png') ?>?v=1.0">
    <link rel="shortcut icon" href="<?= base_url('aset/images/logo-aksara.png') ?>?v=1.0">
    <link rel="apple-touch-icon" href="<?= base_url('aset/images/logo-aksara.png') ?>?v=1.0">
    <?php
        $preloadHeroFile = '';
        if ($isBeranda) {
            $preloadHeroFile = is_file(FCPATH . 'aset/images/hero-home-bg.webp') ? 'aset/images/hero-home-bg.webp' : 'aset/images/hero-home-bg.jpeg';
        } elseif ($isSearch || $isInstansi || $isPrivacy) {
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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" integrity="sha384-XGjxtQfXaH2tnPFa9x+ruJTuLE3Aa6LhHSWRr1XeTyhezb4abCG4ccI5AkVDxqC+" crossorigin="anonymous">
    
    <style>
        @view-transition {
            navigation: auto;
        }
        html {
            background-color: #f8fafc;
        }
        ::view-transition {
            background-color: #f8fafc;
        }
        ::view-transition-old(root),
        ::view-transition-new(root) {
            animation-duration: 115ms;
            animation-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
            mix-blend-mode: normal;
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
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: clip;
        }

        /* Headings use Plus Jakarta Sans */
        h1, h2, h3, h4, h5, h6, .navbar-brand {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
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
            padding: 15px 0;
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
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            font-weight: 800;
            font-size: 1.45rem;
            display: flex;
            align-items: center;
            gap: 12px;
            letter-spacing: -0.4px;
            text-decoration: none;
            padding-top: 2px;
            padding-bottom: 2px;
        }
        .navbar-brand-logo-img {
            width: 54px;
            height: 54px;
            object-fit: contain;
            flex-shrink: 0;
            transition: transform 0.2s ease;
        }
        .navbar-brand .brand-title {
            font-weight: 800;
            line-height: 1.1;
            font-size: 1.45rem;
            display: flex;
            align-items: center;
            letter-spacing: -0.4px;
            color: var(--bps-blue);
        }
        .navbar-brand .brand-title .brand-accent {
            color: var(--bps-orange);
        }
        .navbar-brand .brand-subtitle {
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.1px;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            line-height: 1.2;
            margin-top: 2px;
            color: #64748b;
        }

        /* Clean Standard Navbar Navigation */
        .navbar-custom .nav-link {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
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
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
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
                position: relative;
                flex-wrap: nowrap;
                gap: 10px;
            }
            .navbar-custom .navbar-brand {
                flex: 1 1 auto;
                margin-right: 0;
            }
            .navbar-custom .navbar-toggler .icon-close {
                display: none;
            }
            .navbar-custom .navbar-toggler[aria-expanded="true"] .icon-open {
                display: none;
            }
            .navbar-custom .navbar-toggler[aria-expanded="true"] .icon-close {
                display: inline-block;
                font-size: 1.05rem;
            }
            #navbarNav.navbar-collapse {
                position: absolute;
                top: calc(100% + 12px);
                left: 12px;
                right: 12px;
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 16px;
                box-shadow: 0 18px 36px -12px rgba(15, 23, 42, 0.24);
                padding: 10px;
                z-index: 1060;
            }
            #navbarNav .navbar-nav {
                width: 100%;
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
                width: 20px;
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
                margin-top: 6px;
                padding-top: 10px;
                border-top: 1px solid #e2e8f0;
            }
            #navbarNav .btn-nav-login {
                width: 100%;
                min-height: 44px;
                justify-content: center;
                padding: 10px 16px !important;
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
                font-size: 0.75rem !important;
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
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            font-weight: 800;
            font-size: 1.55rem;
            letter-spacing: -0.4px;
            color: #ffffff;
            line-height: 1.15;
        }

        .footer-brand-subtitle {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            font-size: 0.84rem;
            font-weight: 600;
            color: #94a3b8;
            letter-spacing: 0.3px;
            margin-top: 3px;
            line-height: 1.25;
        }

        .footer-desc {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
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
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            font-weight: 700;
            font-size: 1.05rem;
            letter-spacing: -0.2px;
            margin-bottom: 16px;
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
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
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

        /* Inline Contact Row below Social Icons */
        .footer-inline-contact {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px 18px;
            margin-top: 16px;
            font-size: 0.875rem;
            color: #e2e8f0;
        }
        .footer-inline-contact a {
            color: #e2e8f0;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-weight: 500;
            transition: color 0.15s ease;
        }
        .footer-inline-contact a:hover {
            color: #ffffff;
            text-decoration: underline;
        }
        .footer-inline-contact i {
            color: var(--bps-orange);
            font-size: 0.88rem;
            flex-shrink: 0;
        }

        /* Google Maps Card */
        .footer-map-card {
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.16);
            background: #13355c;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.22);
            position: relative;
            width: 100%;
            height: 168px;
        }
        .footer-map-card iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100% !important;
            height: 100% !important;
            min-width: 100%;
            min-height: 100%;
            border: 0;
            display: block;
        }
        .footer-map-address {
            margin: 10px 0 0;
            font-size: 0.82rem;
            color: #cbd5e1;
            line-height: 1.45;
            display: flex;
            align-items: flex-start;
            gap: 7px;
        }
        .footer-map-address i {
            color: var(--bps-orange);
            margin-top: 2px;
            flex-shrink: 0;
        }

        /* Responsive Mobile Footer */
        @media (max-width: 767.98px) {
            .footer-mega {
                padding: 40px 0 24px;
            }
            .footer-link {
                font-size: 0.85rem;
            }
            .footer-title {
                font-size: 0.96rem;
                margin-bottom: 12px;
            }
            .footer-inline-contact {
                font-size: 0.82rem;
                gap: 8px 16px;
                margin-top: 14px;
            }
            .footer-nav-grid {
                display: grid !important;
                grid-template-columns: 1fr 1fr;
                gap: 10px 16px;
            }
            .footer-map-card {
                height: 170px;
            }
            .footer-map-address {
                font-size: 0.8rem;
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
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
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
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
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
            footer {
                padding-bottom: 28px !important;
            }
            footer .footer-link {
                padding: 3px 0;
            }
            footer .footer-section-divider {
                padding-top: 20px;
                border-top: 1px solid rgba(255, 255, 255, 0.08);
            }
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
            <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Buka menu navigasi">
                <i class="bi bi-list icon-open"></i>
                <i class="bi bi-x-lg icon-close"></i>
            </button>
            <div class="collapse navbar-collapse justify-content-lg-end flex-grow-0" id="navbarNav">
                <ul class="navbar-nav align-items-lg-center gap-1 gap-lg-3">
                    <li class="nav-item">
                        <a class="nav-link <?= $isBeranda ? 'active' : '' ?>" id="nav-link-beranda" href="<?= base_url() ?>">
                            <i class="bi bi-house-fill d-lg-none me-1"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $isInstansi ? 'active' : '' ?>" id="nav-link-instansi" href="<?= base_url('instansi') ?>">
                            <i class="bi bi-bank2 d-lg-none me-1"></i> Instansi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $isSearch ? 'active' : '' ?>" id="nav-link-jelajah" href="<?= base_url('jelajah') ?>">
                            <i class="bi bi-compass-fill d-lg-none me-1"></i> Jelajah Data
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
    </nav>

    <main>
        <?= view($page) ?>
    </main>

    <footer class="footer-mega">
        <div class="container footer-content">
            <div class="row gx-3 gx-sm-4 gx-lg-5 gy-4 justify-content-between align-items-start mb-2">
                <!-- Kolom 1: Profil / Brand & Kontak Ringkas -->
                <div class="col-12 col-lg-5 pe-lg-3">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img src="<?= base_url('aset/images/logo-aksara.png') ?>?v=1.0" alt="Logo AKSARA" width="52" height="52" class="footer-logo-img">
                        <div>
                            <div class="footer-brand-title">
                                AKSARA
                            </div>
                            <div class="footer-brand-subtitle" style="color: #cbd5e1;">
                                Akses Data Provinsi Jawa Tengah Dalam Angka
                            </div>
                        </div>
                    </div>

                    <p class="footer-desc mb-3">
                        Basis data tabel statistik daerah resmi Provinsi Jawa Tengah untuk mendukung penelitian dan perumusan kebijakan berbasis data.
                    </p>

                    <div class="social-links">
                        <a href="https://facebook.com/bpsprovjateng" target="_blank" rel="noopener noreferrer" title="Facebook" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="https://twitter.com/bpsprovjateng" target="_blank" rel="noopener noreferrer" title="Twitter / X" aria-label="Twitter / X"><i class="bi bi-twitter-x"></i></a>
                        <a href="https://instagram.com/bpsprovjateng" target="_blank" rel="noopener noreferrer" title="Instagram" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="https://www.youtube.com/@BPSProvinsiJawaTengah" target="_blank" rel="noopener noreferrer" title="YouTube" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                    </div>

                    <div class="footer-inline-contact">
                        <a href="tel:0248412802"><i class="bi bi-telephone-fill"></i> (024) 8412802 / 8412804</a>
                        <a href="mailto:jateng@bps.go.id"><i class="bi bi-envelope-fill"></i> jateng@bps.go.id</a>
                    </div>
                </div>

                <!-- Kolom 2: Navigasi -->
                <div class="col-12 col-md-4 col-lg-3 ps-lg-5 footer-section-divider">
                    <h6 class="footer-title">Navigasi</h6>
                    <div class="footer-links-list footer-nav-grid">
                        <a href="<?= base_url() ?>" class="footer-link">
                            <span>Beranda</span>
                        </a>
                        <a href="<?= base_url('instansi') ?>" class="footer-link">
                            <span>Instansi</span>
                        </a>
                        <a href="<?= base_url('jelajah') ?>" class="footer-link">
                            <span>Jelajah Data</span>
                        </a>
                        <a href="<?= base_url('admin/login') ?>" class="footer-link">
                            <span>Portal Pengelola</span>
                        </a>
                    </div>
                </div>

                <!-- Kolom 3: Lokasi Kami -->
                <div class="col-12 col-md-8 col-lg-4 footer-section-divider">
                    <h6 class="footer-title">Lokasi Kami</h6>
                    <div class="footer-map-card">
                        <iframe
                            title="Peta Lokasi BPS Provinsi Jawa Tengah"
                            src="https://maps.google.com/maps?q=Badan+Pusat+Statistik+Provinsi+Jawa+Tengah,+Jl.+Pahlawan+No.+6,+Semarang&t=&z=16&ie=UTF8&iwloc=&output=embed"
                            width="100%"
                            height="170"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen></iframe>
                    </div>
                    <p class="footer-map-address">
                        <i class="bi bi-geo-alt-fill"></i>
                        <span>Jl. Pahlawan No. 6, Pleburan, Kec. Semarang Selatan, Kota Semarang, Jawa Tengah 50241</span>
                    </p>
                </div>
            </div>
            
            <!-- Bottom Copyright Bar -->
            <div class="footer-bottom">
                <div class="footer-copyright d-flex flex-wrap align-items-center gap-2">
                    <span>&copy; <?= date('Y') ?> <strong>BPS Provinsi Jawa Tengah</strong></span>
                    <span aria-hidden="true" style="opacity: 0.45;">&bull;</span>
                    <a href="<?= base_url('kebijakan-privasi') ?>" style="color: #e2e8f0; text-decoration: none;">Kebijakan Privasi</a>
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
        // Tutup panel dropdown menu mobile saat klik di luar navbar
        document.addEventListener('click', function(e) {
            const navCollapse = document.getElementById('navbarNav');
            const navbar = document.getElementById('mainNavbar');
            if (!navCollapse || !navbar || !navCollapse.classList.contains('show')) return;
            if (!navbar.contains(e.target) && typeof bootstrap !== 'undefined' && bootstrap.Collapse) {
                const instance = bootstrap.Collapse.getInstance(navCollapse);
                if (instance) instance.hide();
            }
        });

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
    </script>
</body>
</html>
