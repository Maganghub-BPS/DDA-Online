<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12.1.2/swiper-bundle.min.css" integrity="sha384-aA9/9f+9pk384YIQGQEi8EcU945NUJptUsdtffcit9wU/Z083tFDBRQn80B/NdoB" crossorigin="anonymous" />
<style>
    /* 3D Isometric Video-like Hero Section */
    .hero-airy {
        position: relative;
        padding: 80px 0 120px;
        background: var(--bps-blue);
        display: flex;
        align-items: center;
        min-height: 100vh; /* Changed from 70vh to 100vh */
        overflow: hidden;
    }

    .hero-content-left {
        position: relative;
        z-index: 10;
        padding-right: 40px;
    }

    .hero-title-airy {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        font-size: 3.8rem;
        font-weight: 800;
        color: white;
        line-height: 1.15;
        letter-spacing: -1.5px;
        margin-bottom: 20px;
    }

    .hero-title-airy span {
        color: var(--bps-orange);
    }

    .hero-desc-airy {
        font-size: 1.1rem;
        color: rgba(255, 255, 255, 0.85);
        line-height: 1.7;
        margin-bottom: 35px;
        max-width: 550px;
    }

    /* ===== BENTO STAT CARDS & STATS OVERVIEW SECTION ===== */
    .stats-overview-section {
        padding: 55px 0 40px;
        background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
        position: relative;
        z-index: 10;
        border-bottom: 1px solid rgba(226, 232, 240, 0.6);
    }

    .stats-pill-badge {
        display: inline-flex;
        align-items: center;
        background: rgba(21, 70, 121, 0.08);
        color: var(--bps-blue);
        font-size: 0.82rem;
        font-weight: 700;
        padding: 5px 16px;
        border-radius: 50px;
        border: 1px solid rgba(21, 70, 121, 0.14);
        letter-spacing: 0.3px;
        margin-bottom: 12px;
    }

    .stats-section-title {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        font-size: 2rem;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.03em;
        margin-bottom: 8px;
    }

    .stats-section-subtitle {
        font-size: 0.95rem;
        color: #64748b;
        max-width: 620px;
        margin: 0 auto;
        line-height: 1.6;
    }

    /* Unified Metric Strip (Opsi 1 - Portal Data Resmi) */
    .stats-metric-strip {
        max-width: 960px;
        margin: 0 auto;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        overflow: hidden;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
    }

    .stats-metric-cell {
        padding: 24px 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        text-decoration: none;
        color: inherit;
        transition: background-color 0.15s ease;
    }

    .stats-metric-cell:first-child {
        border-right: 1px solid #e2e8f0;
    }

    .stats-metric-cell:hover {
        background: #f8fafc;
        color: inherit;
    }

    .stats-metric-left {
        display: flex;
        align-items: baseline;
        gap: 18px;
        min-width: 0;
    }

    .stats-metric-num {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        font-size: 2.6rem;
        font-weight: 800;
        letter-spacing: -0.04em;
        line-height: 1;
        font-variant-numeric: tabular-nums;
        color: #154679;
        flex-shrink: 0;
    }

    .stats-metric-num.is-orange {
        color: #d95516;
    }

    .stats-metric-meta h3 {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        font-size: 0.98rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 3px;
    }

    .stats-metric-meta p {
        font-size: 0.82rem;
        color: #64748b;
        line-height: 1.45;
        margin-bottom: 0;
    }

    .stats-metric-link {
        font-size: 0.82rem;
        font-weight: 700;
        color: #154679;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        flex-shrink: 0;
    }

    .stats-metric-link i {
        transition: transform 0.15s ease;
    }

    .stats-metric-cell:hover .stats-metric-link i {
        transform: translateX(3px);
    }

    @media (max-width: 767.98px) {
        .stats-metric-strip {
            grid-template-columns: 1fr;
            border-radius: 14px;
        }
        .stats-metric-cell {
            padding: 18px 20px;
            gap: 14px;
        }
        .stats-metric-cell:first-child {
            border-right: none;
            border-bottom: 1px solid #e2e8f0;
        }
        .stats-metric-left {
            flex-direction: column;
            gap: 6px;
        }
        .stats-metric-num {
            font-size: 2.15rem;
        }
    }


    /* Hero Search Tab Box */
    .search-tabs-wrapper {
        margin-top: -44px; /* Centered without tabs */
        position: relative;
        z-index: 40;
        margin-bottom: 20px;
    }
    
    .tab-content-search {
        background: white;
        border-radius: 12px;
        box-shadow: 0 20px 40px -10px rgba(15, 23, 42, 0.15);
    }
    
    .search-tabs-wrapper .form-label {
        font-size: 0.8rem;
        letter-spacing: 1px;
        color: var(--bps-orange);
        margin-bottom: 5px;
    }
    .search-tabs-wrapper .input-group {
        border: 1px solid #e2e8f0 !important;
        border-radius: 8px !important;
        background: #f8fafc;
        transition: 0.3s;
    }
    .search-tabs-wrapper .input-group:focus-within {
        border-color: var(--bps-blue) !important;
        background: #ffffff;
        box-shadow: 0 0 0 0.25rem rgba(21, 70, 121, 0.1);
    }
    .search-tabs-wrapper .input-group-text {
        background: transparent;
        padding-left: 12px;
        color: #64748b;
        border: none;
        font-size: 0.95rem; /* Matched with Jelajah Data */
    }
    .search-tabs-wrapper .form-control, .search-tabs-wrapper .form-select {
        background: transparent;
        border: none;
        padding-left: 8px;
        padding-top: 10px;
        padding-bottom: 10px;
        font-weight: 500;
        color: #0f172a;
        box-shadow: none !important;
        font-size: 0.95rem; /* Matched with Jelajah Data */
    }
    .search-tabs-wrapper .form-control::placeholder {
        color: #94a3b8;
        font-weight: 400;
    }
    .search-tabs-wrapper .btn-search {
        background: var(--bps-blue);
        color: white;
        border-radius: 8px;
        font-weight: 700;
        transition: background-color 0.15s ease;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        letter-spacing: 0.5px;
        font-size: 1.1rem;
        padding: 12px 24px;
        min-height: 48px;
        border: none;
    }
    .search-tabs-wrapper .btn-search:hover {
        background: #113861;
    }

    @media (max-width: 576px) {
        .custom-tabs { display: flex; width: 100%; }
        .custom-tabs .nav-item { flex: 1; }
        .custom-tabs .nav-link { padding: 12px 10px; font-size: 0.95rem; text-align: center; }
        .custom-tabs .nav-item:first-child .nav-link { border-radius: 12px 0 0 0; }
        .custom-tabs .nav-item:last-child .nav-link { border-radius: 0 12px 0 0; }
        .tab-content-search { border-radius: 0 0 12px 12px; padding: 25px !important; }
    }

    @media (max-width: 991px) {
        .stats-bar-wrapper { flex-direction: column; border-radius: 24px; gap: 20px; padding: 25px; }
        .stat-divider { width: 100%; height: 1px; margin: 5px 0; }
        .hero-title-airy { font-size: 2.5rem; }
        .hero-airy { padding: 100px 0 180px; }
        .scene-container { right: -50%; opacity: 0.4; }
    }

    /* Compact Features / Layanan Kami */
    .feature-compact {
        background: white;
        border-radius: 24px;
        padding: 40px 30px;
        border: none;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        height: 100%;
        text-align: center;
        box-shadow: 0 10px 40px rgba(0,0,0,0.03);
        position: relative;
        overflow: hidden;
    }
    .feature-compact:hover { 
        box-shadow: 0 20px 50px rgba(21, 70, 121, 0.08); 
        transform: translateY(-8px);
    }

    .fc-icon {
        width: 70px; height: 70px;
        margin: 0 auto 20px;
        background: rgba(21, 70, 121, 0.05);
        color: var(--bps-blue);
        border-radius: 20px;
        display: flex; align-items: center; justify-content: center;
        font-size: 2rem;
        transition: 0.3s;
    }

    .feature-compact h5 { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; font-weight: 700; font-size: 1.3rem; color: var(--text-main); margin-bottom: 12px; }
    .feature-compact p { font-size: 0.95rem; color: var(--text-muted); margin: 0; line-height: 1.6; }

    /* ===== CREATIVE MODERN INSTANSI DIRECTORY (SIDEBAR + SLIM HORIZONTAL CARDS) ===== */
    .instansi-section {
        background: #f8fafc;
        position: relative;
        border-top: 1px solid rgba(226, 232, 240, 0.6);
        border-bottom: 1px solid rgba(226, 232, 240, 0.6);
        scroll-margin-top: 85px;
    }

    /* Elongated Horizontal Cards */
    .opd-strip-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 13px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        height: 100%;
        min-height: 72px;
        text-decoration: none;
        color: #1e293b;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.025);
        transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
    }

    .opd-strip-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
        border-color: #cbd5e1;
        text-decoration: none;
        color: #1e293b;
    }

    .opd-strip-icon {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
        background: #eef5ff;
        color: var(--bps-blue);
        transition: transform 0.2s ease;
    }

    .opd-strip-card:hover .opd-strip-icon {
        transform: scale(1.06);
    }

    /* Warna seragam untuk seluruh ikon instansi */
    .opd-strip-icon,
    .opd-strip-icon[class*="opd-icon-"] {
        background: #eef5ff;
        color: var(--bps-blue);
    }

    .opd-strip-icon.has-logo {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 6px;
        overflow: hidden;
    }

    .opd-strip-logo-img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .opd-strip-info {
        flex: 1;
        min-width: 0;
    }

    .opd-strip-name {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        font-weight: 700;
        font-size: 0.92rem;
        color: #0f172a;
        margin: 0 0 3px 0;
        line-height: 1.35;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        transition: color 0.2s ease;
    }

    .opd-strip-card:hover .opd-strip-name {
        color: var(--bps-blue);
    }

    .opd-strip-meta {
        font-size: 0.8rem;
        color: #64748b;
        font-weight: 500;
        display: block;
    }

    .opd-strip-arrow {
        color: #94a3b8;
        font-size: 0.85rem;
        transition: transform 0.2s ease, color 0.2s ease;
        flex-shrink: 0;
    }

    .opd-strip-card:hover .opd-strip-arrow {
        transform: translateX(3px);
        color: var(--bps-blue);
    }

    /* Button from Image 2 */
    .btn-opd-expand {
        background: var(--bps-blue);
        color: #ffffff !important;
        border: none;
        border-radius: 50px;
        padding: 12px 36px;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        font-weight: 700;
        font-size: 0.96rem;
        letter-spacing: 0.3px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: background-color 0.15s ease;
        cursor: pointer;
        text-decoration: none !important;
    }

    a.btn-opd-expand,
    a.btn-opd-expand:hover,
    a.btn-opd-expand:focus,
    a.btn-opd-expand:active,
    a.btn-opd-expand:visited,
    .btn-opd-expand,
    .btn-opd-expand:hover,
    .btn-opd-expand:focus,
    .btn-opd-expand:active,
    .btn-opd-expand *,
    .btn-opd-expand:hover * {
        text-decoration: none !important;
        text-decoration-line: none !important;
        border-bottom: none !important;
    }

    .btn-opd-expand:hover {
        background: #113861;
        color: #ffffff !important;
        text-decoration: none !important;
    }

    .btn-opd-expand:active {
        opacity: 0.9;
    }

    /* Gaya outline ringan khusus tombol expand daftar instansi */
    #btn-load-more-opd.btn-opd-expand {
        background: #ffffff;
        color: var(--bps-blue) !important;
        border: 1.5px solid #cbd5e1 !important;
        padding: 10px 26px;
        font-size: 0.9rem;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    #btn-load-more-opd.btn-opd-expand:hover,
    #btn-load-more-opd.btn-opd-expand:focus {
        background: #eef5ff;
        border: 1.5px solid var(--bps-blue) !important;
        color: var(--bps-blue) !important;
    }

    .btn-opd-collapse {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
        border-radius: 50px;
        padding: 12px 34px;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        font-weight: 700;
        font-size: 0.95rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        cursor: pointer;
    }

    .btn-opd-collapse:hover {
        background: #e2e8f0;
        color: #0f172a;
        border-color: #cbd5e1;
    }

    /* ===== MODERN TABEL TERBARU SECTION & CLEAN CARDS ===== */
    .tabel-terbaru-section {
        background: #ffffff;
        position: relative;
        border-top: 1px solid rgba(226, 232, 240, 0.7);
        border-bottom: 1px solid rgba(226, 232, 240, 0.7);
    }

    /* Floating Swiper Side Arrows */
    .tt-swiper-wrap {
        position: relative;
    }

    .tabel-terbaru-swiper {
        padding-top: 18px !important;
        padding-bottom: 24px !important;
        padding-left: 6px !important;
        padding-right: 6px !important;
        margin-top: -12px !important;
        margin-bottom: -10px !important;
        overflow: hidden !important;
    }

    .tabel-terbaru-swiper .swiper-wrapper {
        align-items: stretch;
    }

    .tabel-terbaru-swiper .swiper-slide {
        height: auto;
        display: flex;
        box-sizing: border-box;
    }

    .tt-nav-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #334155;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
        cursor: pointer;
        z-index: 10;
        transition: all 0.22s ease;
    }

    .tt-nav-arrow:hover {
        background: #ffffff;
        border-color: var(--bps-blue);
        color: var(--bps-blue);
        box-shadow: 0 6px 20px rgba(21, 70, 121, 0.18);
        transform: translateY(-50%) scale(1.06);
    }

    .tt-nav-arrow.tt-prev {
        left: -22px;
    }

    .tt-nav-arrow.tt-next {
        right: -22px;
    }

    @media (max-width: 991px) {
        .tt-nav-arrow {
            display: none;
        }
    }

    /* Clean Minimalist Table Card (Only 4 Elements: Instansi, Judul, Tahun, Button Buka) */
    .table-clean-card, .table-modern-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 24px 22px 20px;
        display: flex;
        flex-direction: column;
        height: 100%;
        width: 100%;
        position: relative;
        overflow: hidden;
        box-shadow: 0 3px 14px rgba(0, 0, 0, 0.03);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        text-decoration: none;
        color: inherit;
    }

    .table-clean-card:hover, .table-modern-card:hover,
    .table-clean-card:focus-within, .table-modern-card:focus-within {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.07);
        border-color: #cbd5e1;
        text-decoration: none;
        color: inherit;
    }

    /* 1. Instansi (Agency pill) */
    .tcc-header {
        margin-bottom: 12px;
    }

    .tcc-agency {
        color: #475569;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        font-size: 0.78rem;
        font-weight: 600;
        line-height: 1.35;
        display: flex;
        align-items: center;
        gap: 8px;
        max-width: 100%;
    }

    .tcc-agency-logo {
        width: 20px;
        height: 20px;
        object-fit: contain;
        flex-shrink: 0;
    }

    .tcc-agency i {
        font-size: 0.88rem;
        color: var(--bps-blue);
        flex-shrink: 0;
    }

    .tcc-agency span {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* 2. Judul (Title) */
    .tcc-title {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        font-size: 1.05rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.5;
        margin-bottom: 18px;
        text-decoration: none;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 72px;
        transition: color 0.2s ease;
    }

    .table-clean-card:hover .tcc-title,
    .table-modern-card:hover .tcc-title,
    .tcc-title:hover {
        color: var(--bps-blue);
    }

    /* Footer: 3. Tahun & 4. Button Buka */
    .tcc-footer {
        margin-top: auto;
        padding-top: 16px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .tcc-year {
        font-size: 0.86rem;
        color: #64748b;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .tcc-year i {
        font-size: 0.9rem;
        color: var(--bps-blue);
    }

    .tcc-btn {
        background: #eef5ff;
        color: var(--bps-blue);
        border: 1px solid rgba(21, 70, 121, 0.12);
        border-radius: 50px;
        padding: 7px 18px;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        font-size: 0.84rem;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        box-shadow: none !important;
    }

    .table-clean-card:hover .tcc-btn,
    .table-modern-card:hover .tcc-btn,
    .tcc-btn:hover,
    .tcc-btn:focus,
    .tcc-btn:active {
        background: var(--bps-blue);
        color: #ffffff;
        border-color: var(--bps-blue);
        box-shadow: none !important;
        outline: none;
    }

    .tcc-btn i {
        font-size: 0.78rem;
    }

    /* Custom Swiper Pagination Dots */
    .swiper-pagination-custom {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .swiper-pagination-custom .swiper-pagination-bullet {
        background: #cbd5e1;
        opacity: 0.7;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin: 0;
        transition: all 0.25s ease;
        cursor: pointer;
    }

    .swiper-pagination-custom .swiper-pagination-bullet-active {
        background: var(--bps-blue);
        opacity: 1;
        width: 24px;
        border-radius: 10px;
    }

    .section-title h3 { font-size: 2.2rem; font-weight: 800; color: var(--bps-blue); margin-bottom: 8px; font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;}
    .section-title p { color: var(--text-muted); font-size: 0.9rem; }

    @media (max-width: 991px) {
        .hero-pill-shape { display: none; }
        .hero-airy { min-height: auto; text-align: center; padding-top: 100px; }
        .hero-content-left { padding-right: 0; }
        .badge-float { display: none; }
    }

    @media (max-width: 768px) {
        .hero-section {
            padding: 110px 16px 60px !important;
            min-height: auto;
        }
    }

    /* Hero Illustration Background */
    .hero-illustration-bg {
        <?php
            $heroBgFile = is_file(FCPATH . 'aset/images/hero-home-bg.webp') ? 'aset/images/hero-home-bg.webp' : 'aset/images/hero-home-bg.jpeg';
            $heroBgVer  = is_file(FCPATH . $heroBgFile) ? filemtime(FCPATH . $heroBgFile) : '1';
        ?>
        background-color: #eaf3fb;
        background-image: url('<?= base_url($heroBgFile) ?>?v=<?= $heroBgVer ?>');
        background-size: cover;
        background-position: center bottom;
        background-repeat: no-repeat;
    }
    @media (max-width: 991px) {
        .hero-illustration-bg {
            background-size: cover;
            background-position: center bottom;
        }
    }

    /* Hero Search Bar - Simple, Bersih, Tanpa Efek Lompat/Animasi Berlebih */
    .hero-search-single {
        background: #ffffff;
        border-radius: 50px;
        padding: 6px 8px 6px 24px;
        display: flex;
        align-items: center;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.08);
        margin: 0 auto;
        width: 100%;
        min-height: 56px;
        position: relative;
        border: 1px solid #e2e8f0;
        transition: border-color 0.15s ease;
    }
    .hero-search-single:hover {
        border-color: #cbd5e1;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.1);
        transform: none;
    }
    .hero-search-single:focus-within {
        border-color: #94a3b8;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.12);
        transform: none;
    }
    .hero-search-single .search-icon {
        color: #94a3b8;
        font-size: 1.15rem;
        margin-right: 14px;
        flex-shrink: 0;
    }
    .hero-search-single input {
        border: none;
        background: transparent;
        outline: none;
        font-size: 1.02rem;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        color: #0f172a;
        flex: 1;
        min-width: 0;
        padding: 9px 0;
        font-weight: 500;
        line-height: 1.4;
    }
    .hero-search-single input::placeholder {
        color: #94a3b8;
        font-weight: 400;
        font-size: 1rem;
    }
    /* Circular Clear (X) Button */
    .btn-clear-q {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        min-width: 26px;
        min-height: 26px;
        border-radius: 50%;
        border: none;
        background: #f1f5f9;
        color: #94a3b8;
        cursor: pointer;
        padding: 0;
        margin: 0 10px 0 4px;
        flex-shrink: 0;
        outline: none;
        box-shadow: none;
        transition: background-color 0.15s ease;
    }
    .btn-clear-q i {
        font-size: 0.78rem !important;
        margin: 0 !important;
        color: #94a3b8 !important;
        line-height: 1;
    }
    .btn-clear-q:hover {
        background: #fee2e2;
    }
    .btn-clear-q:hover i {
        color: #ef4444 !important;
    }
    .btn-clear-q:active {
        background: #fecaca;
    }
    .btn-hero-search {
        background: var(--bps-blue);
        color: #ffffff;
        border: none;
        height: 44px;
        padding: 0 32px;
        border-radius: 50px;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        font-weight: 700;
        font-size: 0.98rem;
        letter-spacing: 0.2px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        flex-shrink: 0;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }
    .btn-hero-search:hover {
        background: #113861;
        color: #ffffff;
    }
    .btn-hero-search:focus,
    .btn-hero-search:active {
        background: var(--bps-blue);
        color: #ffffff;
        outline: none;
    }
    @media (max-width: 767.98px) {
        .hero-section {
            padding: 96px 14px 44px !important;
            min-height: auto !important;
        }
        .hero-section .hero-title {
            font-size: 2.1rem !important;
            line-height: 1.14 !important;
            margin-bottom: 10px !important;
        }
        .hero-section .hero-desc {
            font-size: 0.94rem !important;
            line-height: 1.48 !important;
            margin-bottom: 18px !important;
            padding-bottom: 0 !important;
        }
        .hero-search-single {
            border-radius: 14px;
            padding: 5px 5px 5px 13px;
            min-height: 50px;
            height: 50px;
        }
        .hero-search-single .search-icon {
            font-size: 1rem;
            margin-right: 9px;
        }
        .hero-search-single input {
            font-size: 16px;
            padding: 0;
        }
        .hero-search-single input::placeholder {
            font-size: 0.92rem;
        }
        .btn-hero-search {
            height: 40px;
            padding: 0 18px;
            border-radius: 10px;
            font-size: 0.88rem;
        }
        .hero-quick-chips {
            display: none !important;
        }
        .hero-ac-dropdown {
            max-height: 50vh;
            overflow-y: auto;
            border-radius: 14px;
        }
        .stats-overview-section {
            padding: 32px 0 26px;
        }
        .stats-section-title {
            font-size: 1.45rem;
            margin-bottom: 6px;
        }
        .stats-section-subtitle {
            font-size: 0.84rem;
            line-height: 1.45;
        }
        .stats-metric-cell {
            padding: 15px 16px;
            gap: 12px;
        }
        .stats-metric-left {
            flex-direction: row;
            align-items: center;
            gap: 13px;
        }
        .stats-metric-num {
            font-size: 1.9rem;
            min-width: 72px;
        }
        .stats-metric-meta h3 {
            font-size: 0.9rem;
            margin-bottom: 2px;
        }
        .stats-metric-meta p {
            font-size: 0.78rem;
            line-height: 1.35;
        }
        .stats-metric-link {
            font-size: 0;
            gap: 0;
        }
        .stats-metric-link i {
            font-size: 1rem;
        }
        .instansi-section,
        .tabel-terbaru-section,
        .portal-features-section {
            padding-top: 32px !important;
            padding-bottom: 32px !important;
        }
        .opd-strip-card {
            padding: 11px 13px;
            min-height: 62px;
            gap: 11px;
            border-radius: 13px;
            transition: transform 0.12s ease, background-color 0.12s ease, border-color 0.12s ease;
        }
        .opd-strip-card:active {
            transform: scale(0.99);
            background-color: #f8fafc;
            border-color: #cbd5e1;
        }
        .opd-strip-icon,
        .opd-strip-icon.has-logo {
            width: 40px;
            height: 40px;
            border-radius: 10px;
        }
        .opd-strip-name {
            font-size: 0.86rem;
        }
        .opd-strip-meta {
            font-size: 0.76rem;
            font-variant-numeric: tabular-nums;
        }
        .tabel-terbaru-swiper .table-clean-card {
            padding: 16px 15px 14px;
            border-radius: 14px;
        }
        .tabel-terbaru-swiper .tcc-title {
            font-size: 0.94rem;
            line-height: 1.42;
            min-height: 0;
            margin-bottom: 12px;
        }
        .tabel-terbaru-swiper .tcc-footer {
            padding-top: 11px;
        }
        .portal-features-section .row > [class*="col-"] {
            flex: 0 0 50%;
            max-width: 50%;
        }
        .portal-feat-card {
            padding: 15px 13px;
            border-radius: 13px;
        }
        .portal-feat-icon {
            width: 36px;
            height: 36px;
            margin-bottom: 10px;
            font-size: 0.95rem;
        }
        .portal-feat-title {
            font-size: 0.84rem;
            line-height: 1.3;
            margin-bottom: 5px;
        }
        .portal-feat-desc {
            font-size: 0.75rem;
            line-height: 1.42;
        }
    }

    @media (max-width: 576px) {
        .hero-search-single {
            padding: 5px 5px 5px 13px;
            min-height: 50px;
        }
        .btn-hero-search {
            height: 40px;
            padding: 0 18px;
            font-size: 0.88rem;
        }
    }
</style>

<!-- ===== HERO SECTION (Dedicated Illustration Background) ===== -->
<section class="hero-section text-center position-relative d-flex align-items-center justify-content-center" style="min-height: 100vh; padding: 120px 20px 80px; z-index: 20;">
    
    <!-- Hero Illustration Background Container -->
    <div class="position-absolute top-0 start-0 w-100 h-100 hero-illustration-bg overflow-hidden" style="z-index: 0;">
        <!-- Soft light radial glow in the center so the title & search box pop crisply while leaving map & Lawang Sewu vibrant -->
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: radial-gradient(ellipse at 50% 50%, rgba(255, 255, 255, 0.55) 0%, rgba(255, 255, 255, 0.12) 50%, transparent 75%); pointer-events: none;"></div>
    </div>

    <div class="container hero-container position-relative" style="z-index: 2; width: 100%; max-width: 960px;">
        <!-- JUDUL -->
        <h1 class="hero-title mx-auto mb-3" style="font-size: clamp(2.9rem, 5.4vw, 4.4rem); font-weight: 800; letter-spacing: -0.04em; line-height: 1.14; max-width: 920px; color: #0d2c4d;">
            Satu Data <br>
            <span style="background: linear-gradient(135deg, #F26522 0%, #D65518 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Daerah Dalam Angka</span>
        </h1>
        
        <!-- SUB JUDUL -->
        <p class="hero-desc mx-auto mb-4 pb-2" style="font-size: 1.22rem; color: #334155; max-width: 760px; font-weight: 500; line-height: 1.65;">
            Platform terpadu untuk menelusuri dan mengunduh data statistik dari seluruh Organisasi Perangkat Daerah dan Instansi Vertikal di Jawa Tengah.
        </p>

        <!-- SEARCH BAR -->
        <div class="search-hero-box mx-auto" id="hero-search-wrap" style="max-width: 860px; width: 100%;">
            <div class="position-relative w-100">
                <!-- Search Content -->
                <form action="<?= base_url('jelajah') ?>" method="GET" class="w-100" id="hero-search-form">
                    <div class="hero-search-single">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" name="q" id="hero-search-q" value="<?= htmlspecialchars($q ?? '') ?>" placeholder="Cari judul tabel..." autocomplete="off" aria-autocomplete="list" aria-controls="hero-ac-dropdown" aria-expanded="false">
                        <button type="button" class="btn-clear-q <?= empty($q) ? 'd-none' : '' ?>" id="btn-clear-hero" title="Hapus pencarian">
                            <i class="bi bi-x-lg"></i>
                        </button>
                        <button type="submit" class="btn-hero-search">
                            <i class="bi bi-search" aria-hidden="true"></i>
                            <span>Cari</span>
                        </button>
                    </div>
                </form>
                <div class="hero-ac-dropdown" id="hero-ac-dropdown" role="listbox" aria-label="Saran tabel"></div>
            </div>
            <div class="hero-quick-chips" aria-label="Pencarian cepat">
                <span class="hero-quick-label">Coba cari:</span>
                <?php foreach (['Penduduk', 'Pendidikan', 'Kesehatan', 'Pertanian', 'Pariwisata'] as $chip): ?>
                    <a href="<?= base_url('jelajah?q=' . rawurlencode($chip)) ?>" class="hero-quick-chip"><?= esc($chip) ?></a>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</section>

<!-- ===== STATS OVERVIEW SECTION ===== -->
<section class="stats-overview-section">
    <div class="container">
        <!-- Section Header to fill the top nicely -->
        <div class="text-center stats-header-wrap mb-4 pb-1">
            <h2 class="stats-section-title">Statistik Terpadu Jawa Tengah</h2>
            <p class="stats-section-subtitle">
                Akses terbuka dan terintegrasi ke seluruh indikator data statistik sektoral yang dikelola secara resmi oleh Instansi Pemerintah Provinsi Jawa Tengah.
            </p>
        </div>

        <div class="stats-metric-strip">
            <a href="<?= base_url('jelajah') ?>" class="stats-metric-cell">
                <div class="stats-metric-left">
                    <div class="stats-metric-num">
                        <?= isset($total_tabel) ? number_format($total_tabel, 0, ',', '.') : '0' ?>
                    </div>
                    <div class="stats-metric-meta">
                        <h3>Tabel Data Statistik</h3>
                        <p>Tabel terpublikasi lintas bidang di Jawa Tengah.</p>
                    </div>
                </div>
                <span class="stats-metric-link">Jelajahi <i class="bi bi-arrow-right"></i></span>
            </a>

            <a href="<?= base_url('instansi') ?>" class="stats-metric-cell">
                <div class="stats-metric-left">
                    <div class="stats-metric-num is-orange">
                        <?= isset($total_opd) ? number_format($total_opd, 0, ',', '.') : '0' ?>
                    </div>
                    <div class="stats-metric-meta">
                        <h3>OPD &amp; Instansi Vertikal</h3>
                        <p>Walidata resmi penyedia data daerah.</p>
                    </div>
                </div>
                <span class="stats-metric-link">Lihat daftar <i class="bi bi-arrow-right"></i></span>
            </a>
        </div>

        <?php if (!empty($last_updated)): ?>
            <div class="stats-updated-note">
                <i class="bi bi-clock-history" aria-hidden="true"></i>
                <span>Pembaruan data terakhir: <strong><?= esc($last_updated) ?></strong></span>
            </div>
        <?php endif; ?>
    </div>
</section>


<!-- ===== CUPLIKAN INSTANSI PENYEDIA DATA ===== -->
<section id="instansi" class="instansi-section py-5">
    <div class="container py-2">
        <div class="text-center mb-4 pb-1">
            <h2 class="stats-section-title">Instansi Penyedia Data</h2>
            <p class="stats-section-subtitle">
                Berbagai OPD, Instansi Vertikal, dan Tim Kerja BPS penyedia tabel statistik resmi di Jawa Tengah.
            </p>
        </div>

        <?php $previewInstansi = !empty($opd_list) ? array_slice($opd_list, 0, 8) : []; ?>
        <div>
            <div class="row g-3">
                <?php if (!empty($previewInstansi)) { ?>
                    <?php foreach ($previewInstansi as $index => $opd) {
                        $meta = getOpdDirectoryMeta($opd->unitkerja_ind, $index, $opd->id_unitkerja ?? '');
                        $displayName = formatInstansiName($opd->unitkerja_ind, $opd->id_unitkerja ?? '');
                        $logoFile = getOpdLogoFile($opd->id_unitkerja ?? '', $meta['catSlug']);
                    ?>
                        <div class="col-md-6 col-12">
                            <a href="<?= base_url('jelajah?opd_search=' . urlencode($opd->unitkerja_ind)) ?>" class="opd-strip-card" title="<?= esc($displayName) ?>">
                                <div class="opd-strip-icon <?= $logoFile !== '' ? 'has-logo' : '' ?>">
                                    <?php if ($logoFile !== ''): ?>
                                        <img src="<?= base_url('aset/images/instansi/' . $logoFile) ?>?v=1.0" alt="Logo <?= esc($displayName) ?>" width="34" height="34" loading="lazy" class="opd-strip-logo-img">
                                    <?php else: ?>
                                        <i class="<?= esc($meta['icon']) ?>"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="opd-strip-info">
                                    <h6 class="opd-strip-name"><?= esc($displayName) ?></h6>
                                    <span class="opd-strip-meta"><?= (int)$opd->total_tabel ?> Tabel Data</span>
                                </div>
                                <div class="opd-strip-arrow">
                                    <i class="bi bi-chevron-right"></i>
                                </div>
                            </a>
                        </div>
                    <?php } ?>
                <?php } else { ?>
                    <div class="col-12 text-center text-muted py-5 bg-white rounded-4 border">Belum ada data Instansi.</div>
                <?php } ?>
            </div>

            <?php if (!empty($opd_list)) { ?>
                <div class="text-center mt-4 pt-2">
                    <a href="<?= base_url('instansi') ?>" id="btn-load-more-opd" class="btn-opd-expand text-decoration-none">
                        <span>Lihat Semua <?= count($opd_list) ?> Instansi</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

<!-- ===== DATASET TABULAR TERBARU ===== -->
<section class="tabel-terbaru-section py-5">
    <div class="container py-2">
        <!-- Section Header matching Gambar 2 (Centered) -->
        <div class="text-center mb-4 pb-2">
            <h2 class="stats-section-title">Tabel Terbaru</h2>
            <p class="stats-section-subtitle">
                Rilis dataset tabular statistik sektoral teraktual dari berbagai instansi di Jawa Tengah.
            </p>
        </div>

        <!-- Carousel with Floating Side Navigation Arrows -->
        <div class="tt-swiper-wrap">
            <button type="button" class="tt-nav-arrow tt-prev swiper-prev-custom" aria-label="Sebelumnya" title="Geser ke kiri">
                <i class="bi bi-chevron-left"></i>
            </button>

            <!-- Swiper Carousel -->
            <div class="swiper tabel-terbaru-swiper">
                <div class="swiper-wrapper">
                    <?php if (!empty($recent_tables)) { ?>
                        <?php foreach ($recent_tables as $idx => $row) { ?>
                            <?php 
                                if (strpos($row->link_tabel ?? '', 'view_portal_tabel') !== false) {
                                    $portal_id = $row->link_tabel;
                                    if (preg_match('/[?&]id=([^&]+)/', $row->link_tabel, $m_id)) {
                                        $portal_id = $m_id[1];
                                    }
                                    $href = base_url('home/view_tabel?id=' . urlencode($portal_id) . '&table_id=' . (int)$row->id);
                                    $source_type = 'portal';
                                } else {
                                    $href = base_url('home/view_dinamis/' . (int)$row->id);
                                    $source_type = 'dinamis';
                                }

                                $raw_judul = $row->judul_ind ?? '';
                                if (stripos($raw_judul, '[PERIODE]') !== false && function_exists('format_judul_tabel')) {
                                    $raw_judul = format_judul_tabel($raw_judul, $row->periode_id ?? '');
                                }
                                $no_tabel_clean = trim((string)($row->no_tabel ?? ''));
                                $display_title = (!empty($no_tabel_clean) && !preg_match('/^' . preg_quote($no_tabel_clean, '/') . '\b/i', $raw_judul) ? $no_tabel_clean . ' ' : '') . $raw_judul;
                            ?>
                            <div class="swiper-slide" style="height: auto;">
                                <div class="table-clean-card">
                                    <!-- 1. Instansi -->
                                    <?php
                                        $instLabel = formatInstansiName($row->unitkerja_ind ?? 'Instansi Daerah', $row->id_unitkerja ?? '');
                                        $instLogoUrl = getOpdLogoUrl($row->id_unitkerja ?? '', $row->unitkerja_ind ?? '');
                                    ?>
                                    <div class="tcc-header d-flex align-items-center">
                                        <span class="tcc-agency" title="<?= htmlspecialchars($instLabel) ?>">
                                            <?php if ($instLogoUrl !== ''): ?>
                                                <img src="<?= esc($instLogoUrl, 'attr') ?>" alt="Logo <?= htmlspecialchars($instLabel) ?>" width="20" height="20" loading="lazy" class="tcc-agency-logo">
                                            <?php else: ?>
                                                <i class="bi bi-bank2"></i>
                                            <?php endif; ?>
                                            <span><?= htmlspecialchars($instLabel) ?></span>
                                        </span>
                                    </div>

                                    <!-- 2. Judul -->
                                    <a href="<?= esc($href, 'attr') ?>" class="tcc-title" title="<?= htmlspecialchars($display_title) ?>">
                                        <?= htmlspecialchars($display_title) ?>
                                    </a>

                                    <!-- Button Buka -->
                                    <div class="tcc-footer justify-content-end">
                                        <a href="<?= esc($href, 'attr') ?>" class="tcc-btn">
                                            <span>Buka</span>
                                            <i class="bi bi-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    <?php } else { ?>
                        <div class="col-12 text-center py-5 bg-white rounded-4 border">
                            <i class="bi bi-table fs-3 text-muted mb-2"></i>
                            <p class="text-muted mb-0 fw-semibold">Belum ada dataset yang dipublikasikan.</p>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <button type="button" class="tt-nav-arrow tt-next swiper-next-custom" aria-label="Selanjutnya" title="Geser ke kanan">
                <i class="bi bi-chevron-right"></i>
            </button>
        </div>

        <!-- Custom Pagination Bullets -->
        <div class="swiper-pagination-custom mt-3"></div>

        <!-- Centered "Lihat Semua" Button -->
        <div class="text-center mt-4 pt-1">
            <a href="<?= base_url('jelajah') ?>" class="btn-opd-expand text-decoration-none" style="text-decoration: none !important; border-bottom: none !important;">
                <span style="text-decoration: none !important; border-bottom: none !important;">Lihat Semua</span>
                <i class="bi bi-arrow-right" style="text-decoration: none !important; border-bottom: none !important;"></i>
            </a>
        </div>
    </div>
</section>


<!-- KEUNGGULAN (Kenali Fitur Portal) -->
<section class="portal-features-section py-5" style="background-color: #f8fafc;">
    <div class="container py-3">
        <div class="text-center mb-4 pb-1">
            <h2 class="stats-section-title">Kenali Fitur Portal</h2>
            <p class="stats-section-subtitle">
                Fasilitas utama AKSARA untuk mencari, memeriksa, dan mengunduh tabel statistik Jawa Tengah Dalam Angka.
            </p>
        </div>

        <div class="row g-3 g-lg-4">
            <div class="col-md-6 col-lg-3">
                <div class="portal-feat-card">
                    <div class="portal-feat-icon"><i class="bi bi-search"></i></div>
                    <h3 class="portal-feat-title">Pencarian &amp; Filter Instansi</h3>
                    <p class="portal-feat-desc">Cari tabel berdasarkan judul, nomor tabel, atau saring langsung menurut OPD, Instansi Vertikal, dan Tim BPS.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="portal-feat-card">
                    <div class="portal-feat-icon"><i class="bi bi-shield-shaded"></i></div>
                    <h3 class="portal-feat-title">Terverifikasi BPS</h3>
                    <p class="portal-feat-desc">Setiap tabel melalui pemeriksaan walidata dan tim pemeriksa BPS sebelum dipublikasikan untuk umum.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="portal-feat-card">
                    <div class="portal-feat-icon"><i class="bi bi-file-earmark-arrow-down-fill"></i></div>
                    <h3 class="portal-feat-title">Unduh Excel &amp; PDF</h3>
                    <p class="portal-feat-desc">Ekspor tabel langsung ke format Excel (.xlsx) untuk olah data atau PDF (.pdf) siap cetak sesuai tata letak resmi.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="portal-feat-card">
                    <div class="portal-feat-icon"><i class="bi bi-calendar3"></i></div>
                    <h3 class="portal-feat-title">Filter Multi-Tahun</h3>
                    <p class="portal-feat-desc">Pilih satu atau beberapa tahun data sekaligus pada tabel runtun waktu dan bandingkan antarperiode di layar.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .portal-feat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 24px 22px;
        height: 100%;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .portal-feat-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.05);
    }
    .portal-feat-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: #eff6ff;
        color: #154679;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
        margin-bottom: 16px;
    }
    .portal-feat-title {
        font-size: 1rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 8px;
    }
    .portal-feat-desc {
        font-size: 0.875rem;
        color: #475569;
        line-height: 1.6;
        margin-bottom: 0;
    }

    /* Quick Search Chips di bawah Hero Search Bar */
    .hero-quick-chips {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 14px;
    }
    .hero-quick-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: #475569;
        margin-right: 2px;
    }
    .hero-quick-chip {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.84);
        border: 1px solid #cbd5e1;
        color: #154679;
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }
    .hero-quick-chip:hover {
        background: #154679;
        border-color: #154679;
        color: #ffffff;
    }

    /* Scroll-reveal ringan (300ms, tanpa library) */
    .aksara-reveal {
        opacity: 0;
        transform: translateY(14px);
        transition: opacity 320ms cubic-bezier(0.22, 1, 0.36, 1), transform 320ms cubic-bezier(0.22, 1, 0.36, 1);
    }
    .aksara-reveal.is-visible {
        opacity: 1;
        transform: translateY(0);
    }
    @media (prefers-reduced-motion: reduce) {
        .aksara-reveal,
        .aksara-reveal.is-visible {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }
    }

    /* Info pembaruan data terakhir di bawah metric strip */
    .stats-updated-note {
        text-align: center;
        margin-top: 14px;
        font-size: 0.82rem;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    .stats-updated-note strong {
        color: #334155;
        font-weight: 600;
    }

    /* Autocomplete dropdown di kotak pencarian Hero */
    .hero-ac-dropdown {
        position: absolute;
        top: calc(100% + 10px);
        left: 0;
        right: 0;
        background: #ffffff;
        border: 1px solid rgba(226, 232, 240, 0.95);
        border-radius: 18px;
        box-shadow: 0 18px 40px -14px rgba(15, 23, 42, 0.18), 0 2px 6px rgba(15, 23, 42, 0.04);
        text-align: left;
        overflow: hidden;
        z-index: 60;
        display: none;
    }
    .hero-ac-dropdown.open {
        display: block;
    }
    .hero-ac-list {
        padding: 6px;
    }
    .hero-ac-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 9px 12px;
        border-radius: 12px;
        text-decoration: none;
        color: inherit;
        transition: background 0.12s ease;
    }
    .hero-ac-item:hover,
    .hero-ac-item.active {
        background: #f1f5f9;
        color: inherit;
    }
    .hero-ac-logo {
        width: 24px;
        height: 24px;
        object-fit: contain;
        flex-shrink: 0;
    }
    .hero-ac-ico {
        width: 24px;
        text-align: center;
        color: #64748b;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .hero-ac-text {
        min-width: 0;
        flex: 1;
    }
    .hero-ac-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: #0f172a;
        line-height: 1.35;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .hero-ac-title mark {
        background: transparent;
        color: #d65518;
        padding: 0;
        font-weight: 700;
    }
    .hero-ac-meta {
        font-size: 0.76rem;
        color: #64748b;
        margin-top: 1px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .hero-ac-empty {
        padding: 16px 18px;
        font-size: 0.88rem;
        color: #64748b;
        text-align: center;
    }
    .hero-ac-footer {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 16px;
        background: #f8fafc;
        border-top: 1px solid #eef2f6;
        font-size: 0.84rem;
        font-weight: 600;
        color: #154679;
        text-decoration: none;
        transition: background 0.12s ease;
    }
    .hero-ac-footer:hover {
        background: #eff6ff;
        color: #0d2c4d;
    }
</style>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@12.1.2/swiper-bundle.min.js" integrity="sha384-XBt9wZlqV7TZ2Yv+sr6KBngDWjf3ZKfi4bFXmIDpeuyhbhRBDsaLJnqhU4O7avkB" crossorigin="anonymous"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var swiperEl = document.querySelector('.tabel-terbaru-swiper');
    if (swiperEl) {
        swiperEl.addEventListener('scroll', function() {
            if (this.scrollTop !== 0) {
                this.scrollTop = 0;
            }
        });
        swiperEl.addEventListener('focusin', function() {
            swiperEl.scrollTop = 0;
        });

        var slideCount = swiperEl.querySelectorAll('.swiper-slide').length;
        if (slideCount > 0) {
            new Swiper('.tabel-terbaru-swiper', {
                slidesPerView: 1.15,
                spaceBetween: 12,
                loop: slideCount > 4,
                autoplay: slideCount > 1 ? {
                    delay: 3500,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true,
                } : false,
                navigation: {
                    nextEl: '.swiper-next-custom',
                    prevEl: '.swiper-prev-custom',
                },
                pagination: {
                    el: '.swiper-pagination-custom',
                    clickable: true,
                },
                breakpoints: {
                    640: { slidesPerView: 2, spaceBetween: 18 },
                    992: { slidesPerView: 3, spaceBetween: 20 },
                    1200: { slidesPerView: 4, spaceBetween: 22 }
                }
            });
        }
    }

    // Hero search clear (X) button & live autocomplete logic (vanilla JS)
    var heroWrap = document.getElementById('hero-search-wrap');
    var heroQ = document.getElementById('hero-search-q');
    var heroClear = document.getElementById('btn-clear-hero');
    var heroDropdown = document.getElementById('hero-ac-dropdown');
    var suggestUrl = <?= json_encode(base_url('home/suggest')) ?>;
    var searchBaseUrl = <?= json_encode(base_url('jelajah')) ?>;
    var acTimer = null;
    var acController = null;
    var acActiveIdx = -1;
    var acCache = {};

    function escapeAcHtml(str) {
        return String(str || '').replace(/[&<>"']/g, function(s) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[s];
        });
    }
    function highlightAcText(text, term) {
        var safe = escapeAcHtml(text);
        if (!term) return safe;
        var escTerm = term.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        return safe.replace(new RegExp('(' + escTerm + ')', 'ig'), '<mark>$1</mark>');
    }
    function closeAcDropdown() {
        if (!heroDropdown || !heroQ) return;
        heroDropdown.classList.remove('open');
        heroQ.setAttribute('aria-expanded', 'false');
        acActiveIdx = -1;
    }
    function renderAcItems(items, term) {
        if (!heroDropdown || !heroQ) return;
        acActiveIdx = -1;
        if (!items || !items.length) {
            heroDropdown.innerHTML = '<div class="hero-ac-empty">Tidak ada saran cepat untuk "<strong>' + escapeAcHtml(term) + '</strong>". Tekan Enter untuk pencarian lengkap.</div>';
            heroDropdown.classList.add('open');
            heroQ.setAttribute('aria-expanded', 'true');
            return;
        }
        var html = '<div class="hero-ac-list">';
        items.forEach(function(item) {
            var iconHtml = item.logo
                ? '<img src="' + escapeAcHtml(item.logo) + '" alt="" width="24" height="24" class="hero-ac-logo" loading="lazy">'
                : '<i class="bi bi-bank2 hero-ac-ico" aria-hidden="true"></i>';
            html += '<a class="hero-ac-item" href="' + escapeAcHtml(item.url) + '" role="option" title="' + escapeAcHtml(item.title) + '">' +
                iconHtml +
                '<div class="hero-ac-text">' +
                    '<div class="hero-ac-title">' + highlightAcText(item.title, term) + '</div>' +
                    '<div class="hero-ac-meta">' + escapeAcHtml(item.agency) + '</div>' +
                '</div>' +
            '</a>';
        });
        html += '</div>';
        html += '<a class="hero-ac-footer" href="' + escapeAcHtml(searchBaseUrl + '?q=' + encodeURIComponent(term)) + '">' +
            '<span>Lihat semua hasil untuk "' + escapeAcHtml(term) + '"</span>' +
            '<i class="bi bi-arrow-right" aria-hidden="true"></i>' +
        '</a>';
        heroDropdown.innerHTML = html;
        heroDropdown.classList.add('open');
        heroQ.setAttribute('aria-expanded', 'true');
    }
    function fetchAcSuggestions(term) {
        var key = term.toLowerCase();
        if (Object.prototype.hasOwnProperty.call(acCache, key)) {
            renderAcItems(acCache[key], term);
            return;
        }
        if (acController && typeof acController.abort === 'function') {
            acController.abort();
        }
        acController = typeof AbortController !== 'undefined' ? new AbortController() : null;
        fetch(suggestUrl + '?q=' + encodeURIComponent(term), acController ? { signal: acController.signal } : {})
            .then(function(res) { return res.ok ? res.json() : { items: [] }; })
            .then(function(data) {
                var items = (data && Array.isArray(data.items)) ? data.items : [];
                acCache[key] = items;
                if (heroQ && heroQ.value.trim().toLowerCase() === key) {
                    renderAcItems(items, term);
                }
            })
            .catch(function() {
                // Abaikan request yang dibatalkan atau gagal ringan
            });
    }
    function toggleHeroClear() {
        if (!heroQ || !heroClear) return;
        heroClear.classList.toggle('d-none', !heroQ.value.length);
    }
    if (heroQ && heroClear) {
        heroQ.addEventListener('input', function() {
            toggleHeroClear();
            if (acTimer) clearTimeout(acTimer);
            var term = heroQ.value.trim();
            if (term.length < 2) {
                closeAcDropdown();
                return;
            }
            acTimer = setTimeout(function() {
                fetchAcSuggestions(term);
            }, 250);
        });
        heroQ.addEventListener('focus', function() {
            var term = heroQ.value.trim();
            if (term.length >= 2) {
                fetchAcSuggestions(term);
            }
        });
        heroQ.addEventListener('keydown', function(e) {
            if (!heroDropdown || !heroDropdown.classList.contains('open')) return;
            var items = heroDropdown.querySelectorAll('.hero-ac-item');
            if (!items.length) return;
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                acActiveIdx = (acActiveIdx + 1) % items.length;
                items.forEach(function(el, i) { el.classList.toggle('active', i === acActiveIdx); });
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                acActiveIdx = (acActiveIdx - 1 + items.length) % items.length;
                items.forEach(function(el, i) { el.classList.toggle('active', i === acActiveIdx); });
            } else if (e.key === 'Enter' && acActiveIdx >= 0 && items[acActiveIdx]) {
                e.preventDefault();
                window.location.href = items[acActiveIdx].getAttribute('href');
            } else if (e.key === 'Escape') {
                closeAcDropdown();
            }
        });
        heroClear.addEventListener('click', function() {
            heroQ.value = '';
            heroQ.focus();
            toggleHeroClear();
            closeAcDropdown();
        });
        document.addEventListener('click', function(e) {
            if (heroWrap && !heroWrap.contains(e.target)) {
                closeAcDropdown();
            }
        });
        toggleHeroClear();
    }

    // Scroll-reveal ringan 320ms (IntersectionObserver, 1x tampil)
    var revealTargets = document.querySelectorAll('.stats-overview-section, .instansi-section, .tabel-terbaru-section, .portal-features-section');
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (revealTargets.length > 0 && !reduceMotion && 'IntersectionObserver' in window) {
        revealTargets.forEach(function(el) {
            el.classList.add('aksara-reveal');
        });
        var revealObserver = new IntersectionObserver(function(entries, obs) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.06, rootMargin: '0px 0px -30px 0px' });
        revealTargets.forEach(function(el) {
            revealObserver.observe(el);
        });
    }
});
</script>

