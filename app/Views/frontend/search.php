<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" integrity="sha384-OXVF05DQEe311p6ohU11NwlnX08FzMCsyoXzGOaL+83dKAb3qS17yZJxESl8YrJQ" crossorigin="anonymous" />
<style>
    /* Select2 Overrides */
    .select2-container {
        flex: 1;
        width: 100% !important;
        text-align: left !important;
    }
    .select2-container--default .select2-selection--single {
        border: none !important;
        background: transparent !important;
        height: auto !important;
        display: flex !important;
        align-items: center !important;
        text-align: left !important;
        cursor: pointer !important;
        outline: none !important;
        box-shadow: none !important;
    }
    .select2-container--default .select2-selection--single:focus {
        outline: none !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #0f172a !important;
        padding: 0 24px 0 0 !important;
        line-height: normal !important;
        font-size: 0.95rem !important;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif !important;
        font-weight: 600 !important;
        text-align: left !important;
        display: block !important;
        width: 100% !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        display: none !important; /* Hide default arrow, we use fb-group ::after */
    }

    /* Dropdown Options List - Clean, Soft, No Over-Animation */
    .select2-dropdown {
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.04) !important;
        margin-top: 6px !important;
        background: #ffffff !important;
        overflow: hidden !important;
        z-index: 9999 !important;
    }
    .select2-search--dropdown {
        padding: 8px 10px !important;
        background: #ffffff !important;
        border-bottom: 1px solid #f1f5f9 !important;
    }
    .select2-search--dropdown .select2-search__field {
        border-radius: 8px !important;
        border: 1px solid #cbd5e1 !important;
        padding: 7px 12px !important;
        font-size: 0.9rem !important;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif !important;
        color: #0f172a !important;
        outline: none !important;
        box-shadow: none !important;
        background: #f8fafc !important;
        transition: border-color 0.15s ease, background-color 0.15s ease !important;
    }
    .select2-search--dropdown .select2-search__field:focus {
        border-color: var(--bps-blue) !important;
        background: #ffffff !important;
        outline: none !important;
        box-shadow: none !important;
    }
    .select2-results__options {
        max-height: 280px !important;
        padding: 4px 0 !important;
    }
    .select2-results__option {
        padding: 10px 18px !important;
        font-size: 0.92rem !important;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif !important;
        color: #334155 !important;
        font-weight: 500 !important;
        line-height: 1.4 !important;
        border-bottom: 1px solid #f8fafc !important;
        border-left: none !important;
        transition: background-color 0.12s ease, color 0.12s ease !important;
    }
    .select2-results__option:last-child {
        border-bottom: none !important;
    }
    /* Hover / Highlighted State: Lembut, Rata, Tanpa Border Biru Menusuk */
    .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
        background-color: #f1f5f9 !important;
        color: #0f172a !important;
        border-left: none !important;
    }
    /* Selected State: Warna tetap konsisten, tidak jumping font-weight */
    .select2-container--default .select2-results__option--selected {
        background-color: #edf4fc !important;
        color: var(--bps-blue) !important;
        font-weight: 600 !important;
        border-left: none !important;
    }
    .select2-container--default .select2-results__option--highlighted.select2-results__option--selected {
        background-color: #e2e8f0 !important;
        color: var(--bps-blue) !important;
        border-left: none !important;
    }
    .page-header {
        position: relative;
        min-height: 65vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 140px 15px 105px;
        border-bottom: none;
        margin-bottom: 0;
        overflow: hidden;
    }

    /* Hero Background */
    .page-header-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        <?php
            $searchBgFile = is_file(FCPATH . 'aset/images/hero-search-bg.webp') ? 'aset/images/hero-search-bg.webp' : 'aset/images/hero-search-bg.jpeg';
            $searchBgVer  = is_file(FCPATH . $searchBgFile) ? filemtime(FCPATH . $searchBgFile) : '1';
        ?>
        background-color: #eaf3fb;
        background-image: url('<?= base_url($searchBgFile) ?>?v=<?= $searchBgVer ?>');
        background-size: 100% 100%;
        background-position: center bottom;
        background-repeat: no-repeat;
        z-index: 0;
    }
    @media (max-width: 991px) {
        .page-header-bg {
            background-size: cover;
            background-position: center bottom;
        }
    }

    /* Hero Title & Typography matching Beranda */
    .hero-title {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        font-size: clamp(2.1rem, 3.8vw, 3rem);
        font-weight: 800;
        letter-spacing: -0.04em;
        line-height: 1.15;
        max-width: 1000px;
        color: #0d2c4d;
        margin-bottom: 12px;
    }

    /* Orange Gradient matching Hero Beranda */
    .hero-orange-gradient {
        background: linear-gradient(135deg, #F26522 0%, #D65518 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .hero-subtitle {
        font-size: 1.15rem;
        color: #334155;
        max-width: 680px;
        font-weight: 500;
        line-height: 1.65;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        margin: 0 auto 36px;
    }

    /* Modern Unified Search Capsule - Simple & Bersih */
    .filter-bar-horizontal {
        background: #ffffff;
        border-radius: 60px;
        padding: 6px 8px 6px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.08);
        margin: 0 auto;
        position: relative;
        z-index: 10;
        max-width: 1020px;
        width: 100%;
        text-align: left;
        border: 1px solid #e2e8f0;
        transition: border-color 0.15s ease;
    }

    .filter-bar-horizontal:hover {
        border-color: #cbd5e1;
    }

    .filter-bar-horizontal:focus-within,
    .filter-bar-horizontal.is-focused {
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.12);
        border-color: #94a3b8;
        transform: none !important;
    }

    .fb-divider {
        width: 1px;
        height: 32px;
        background: #e2e8f0;
        flex-shrink: 0;
    }

    .fb-group {
        display: flex;
        align-items: center;
        background: transparent;
        border: none;
        padding: 6px 6px;
        flex: 1;
        min-width: 0;
        text-align: left;
    }

    .fb-group.fb-keyword {
        flex: 1.5;
        min-width: 260px;
    }

    .fb-group.fb-opd {
        flex: 1.5;
        min-width: 260px;
    }

    .fb-group i {
        color: #94a3b8;
        font-size: 1rem;
        margin-right: 8px;
        flex-shrink: 0;
    }

    /* Modern Circular Clear (X) Button */
    .btn-clear-q {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        min-width: 24px;
        min-height: 24px;
        border-radius: 50%;
        border: none;
        background: #f1f5f9;
        color: #94a3b8;
        cursor: pointer;
        padding: 0;
        margin: 0 6px 0 4px;
        flex-shrink: 0;
        transition: background-color 0.15s ease, color 0.15s ease;
        outline: none;
        box-shadow: none;
    }

    .btn-clear-q i {
        font-size: 0.75rem !important;
        margin-right: 0 !important;
        margin: 0 !important;
        color: #94a3b8 !important;
        line-height: 1;
        transition: color 0.15s ease;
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

    .fb-group input {
        border: none;
        background: transparent;
        width: 100%;
        outline: none;
        font-size: 0.95rem;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        color: #0f172a;
        font-weight: 500;
    }

    .fb-group input::placeholder {
        color: #94a3b8;
        font-weight: 400;
    }

    .fb-group select {
        border: none;
        background: transparent;
        width: 100%;
        outline: none;
        font-size: 0.95rem;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        color: #0f172a;
        font-weight: 500;
        cursor: pointer;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        padding-right: 25px;
    }
    
    .fb-group.select-group {
        position: relative;
        cursor: pointer;
    }

    .fb-group.select-group * {
        cursor: pointer;
    }

    .fb-group.select-group:hover i,
    .fb-group.select-group:focus-within i,
    .fb-group.select-group.is-active i {
        color: var(--bps-blue);
    }
    
    .fb-group.select-group::after {
        content: "\F282";
        font-family: "bootstrap-icons" !important;
        font-style: normal;
        font-weight: normal;
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
        color: #64748b;
        font-size: 0.78rem;
        line-height: 1;
        transition: color 0.15s ease;
    }

    .fb-group.select-group:hover::after,
    .fb-group.select-group:focus-within::after,
    .fb-group.select-group.is-active::after {
        color: var(--bps-blue);
    }

    .btn-search-bar {
        background: var(--bps-blue);
        color: #ffffff;
        border: none;
        padding: 12px 28px;
        border-radius: 50px;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        font-weight: 700;
        font-size: 0.95rem;
        letter-spacing: 0.3px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: background-color 0.15s ease;
        cursor: pointer;
        flex-shrink: 0;
        height: auto;
    }

    .btn-search-bar:hover {
        background: #113861;
        color: #ffffff;
    }

    .btn-search-bar:focus,
    .btn-search-bar:active {
        background: var(--bps-blue);
        color: #ffffff;
        outline: none;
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
        position: relative;
        overflow: hidden;
        box-shadow: 0 3px 14px rgba(0, 0, 0, 0.03);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        text-decoration: none;
        color: inherit;
    }

    .table-clean-card:hover, .table-modern-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.07);
        border-color: #cbd5e1;
        text-decoration: none;
        color: inherit;
    }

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

    /* Modern List Card */
    .result-list-item {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 15px;
        transition: all 0.2s;
        display: flex;
        flex-direction: column;
    }

    .result-list-item:hover {
        border-color: var(--bps-blue);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transform: translateX(3px);
    }

    .result-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 15px;
    }

    .result-title {
        color: var(--bps-blue);
        font-weight: 700;
        font-size: 1.15rem;
        text-decoration: none;
        line-height: 1.4;
    }

    .result-title:hover { color: var(--bps-blue-light); }

    .result-meta {
        font-size: 0.85rem;
        color: var(--text-muted);
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 15px;
        background: var(--bg-body);
        padding: 10px 15px;
        border-radius: 8px;
    }

    .btn-view {
        background: var(--bg-body);
        color: var(--bps-blue);
        border: 1px solid var(--border-color);
        border-radius: 6px;
        padding: 8px 16px;
        font-size: 0.9rem;
        font-weight: 600;
        transition: all 0.2s;
        white-space: nowrap;
    }

    /* Numbered List Style (Ref Image 3) */
    .list-numbered-item {
        display: flex;
        align-items: flex-start;
        padding: 25px 0;
        border-bottom: 1px solid var(--border-color);
        background: white;
        transition: background-color 0.2s;
    }
    
    .list-numbered-item:hover {
        background-color: var(--bg-body);
    }

    .ln-number {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--text-main);
        width: 60px;
        text-align: center;
        flex-shrink: 0;
        padding-top: 3px;
    }

    .ln-content {
        flex: 1;
        padding-right: 20px;
    }

    .ln-title {
        font-size: 1.05rem;
        font-weight: 600;
        color: var(--bps-blue);
        text-decoration: none;
        line-height: 1.5;
        display: block;
        margin-bottom: 0px;
        transition: color 0.2s ease;
    }
    
    .ln-title:hover {
        color: var(--bps-blue);
    }

    .ln-badges {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .badge-opd {
        color: var(--text-muted);
        font-size: 0.85rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    /* Result Count Text (Pure Text) */
    .result-count-text {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        font-size: 0.95rem;
        color: #475569;
        font-weight: 500;
    }
    .result-count-text .highlight-num {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        font-weight: 700;
        color: var(--bps-blue);
        margin: 0 2px;
        font-size: 1rem;
    }
    
    /* Modern Creative Pagination Capsule */
    .pagination-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-top: 45px;
        margin-bottom: 20px;
    }

    .pagination-capsule {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 50px;
        padding: 6px 8px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.07), 0 0 0 1px rgba(0, 0, 0, 0.02);
        position: relative;
    }

    .pagination-divider {
        width: 1px;
        height: 22px;
        background: #e2e8f0;
        margin: 0 4px;
        flex-shrink: 0;
    }

    .page-btn {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        font-weight: 700;
        font-size: 0.95rem;
        color: #475569;
        background: transparent;
        border: 1px solid transparent;
        transition: background-color 0.15s ease, color 0.15s ease;
        user-select: none;
    }

    .page-btn.page-num:hover:not(.active) {
        background: #f1f5f9;
        color: var(--bps-blue);
    }

    .page-btn.page-num.active {
        background: var(--bps-blue);
        color: #ffffff;
        cursor: default;
    }

    .page-btn.page-control {
        font-size: 0.85rem;
        color: #64748b;
    }

    .page-btn.page-control:hover:not(.disabled) {
        background: #eff6ff;
        color: var(--bps-blue);
        border-color: rgba(21, 70, 121, 0.15);
    }

    .page-btn.disabled {
        opacity: 0.32;
        cursor: not-allowed;
        pointer-events: none;
    }

    .page-ellipsis {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 6px;
        color: #94a3b8;
        font-size: 0.8rem;
        letter-spacing: 2px;
        font-weight: 700;
    }

    @media (max-width: 576px) {
        .pagination-capsule {
            padding: 4px 6px;
            gap: 2px;
            border-radius: 30px;
        }
        .page-btn {
            width: 36px;
            height: 36px;
            font-size: 0.88rem;
        }
        .pagination-divider {
            height: 18px;
            margin: 0 2px;
        }
    }

    .btn-view:hover {
        background: var(--bps-blue);
        color: white;
        border-color: var(--bps-blue);
    }
    #search-results-container {
        position: relative;
        transition: opacity 0.2s ease;
    }
    #search-results-container.is-loading {
        opacity: 0.55;
        pointer-events: none;
    }

    /* Modern Card List Styles */
    .result-cards-container {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    
    .result-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px 24px;
        display: flex;
        align-items: center;
        gap: 22px;
        transition: all 0.25s ease;
        position: relative;
    }
    
    .result-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 4px 10px -2px rgba(0, 0, 0, 0.03);
        transform: translateY(-2px);
    }
    
    .rc-number {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        font-size: 1.45rem;
        font-weight: 800;
        color: #cbd5e1;
        min-width: 38px;
        text-align: center;
        transition: color 0.25s ease;
    }
    
    .result-card:hover .rc-number {
        color: var(--bps-blue);
    }
    
    .rc-content {
        flex: 1;
    }
    
    .rc-title {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        font-size: 1.12rem;
        font-weight: 700;
        color: var(--bps-blue);
        text-decoration: none;
        line-height: 1.5;
        display: block;
        margin-bottom: 12px;
        transition: color 0.2s ease;
    }
    
    .result-card:hover .rc-title,
    .rc-title:hover {
        color: #1d599b;
    }
    
    .rc-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
    }
    
    .rc-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
    }
    
    .rc-badge-opd {
        background-color: transparent;
        color: #475569;
        border: none;
        padding: 2px 0;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }
    
    .rc-badge-opd i {
        color: var(--bps-blue);
    }

    .rc-badge-logo {
        width: 18px;
        height: 18px;
        object-fit: contain;
        flex-shrink: 0;
    }
    
    .rc-badge-tahun {
        background-color: rgba(21, 70, 121, 0.06);
        color: var(--bps-blue);
        border: 1px solid rgba(21, 70, 121, 0.12);
    }
    
    .rc-action {
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .btn-modern-arrow {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background-color: #f8fafc;
        color: var(--bps-blue);
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        border: 1px solid #e2e8f0;
    }
    
    .result-card:hover .btn-modern-arrow,
    .btn-modern-arrow:hover {
        background-color: var(--bps-blue);
        color: #ffffff;
        border-color: var(--bps-blue);
    }
    
    @media (max-width: 768px) {
        .result-card {
            flex-direction: column;
            align-items: stretch;
            padding: 15px 15px 13px;
            gap: 8px;
            border-radius: 14px;
            transition: transform 0.12s ease, background-color 0.12s ease, border-color 0.12s ease;
        }
        .result-card:active {
            transform: scale(0.99);
            background-color: #f8fafc;
            border-color: #cbd5e1;
        }
        .result-card .rc-number {
            display: none;
        }
        .result-card .rc-content {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .result-card .rc-meta {
            order: -1;
            gap: 6px;
        }
        .result-card .rc-title {
            font-size: 0.96rem;
            line-height: 1.42;
            margin-bottom: 2px;
            color: #0d2c4d;
        }
        .result-card .rc-title::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 1;
            border-radius: 14px;
        }
        .rc-badge-opd {
            font-size: 0.76rem;
            max-width: 100%;
        }
        .rc-badge-opd span {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .rc-action {
            display: none;
        }
        .rc-mobile-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 9px;
            margin-top: 2px;
            border-top: 1px solid #f1f5f9;
            font-size: 0.78rem;
        }
        .rc-mobile-num {
            font-variant-numeric: tabular-nums;
            font-weight: 600;
            color: #64748b;
        }
        .rc-mobile-open {
            font-weight: 700;
            color: var(--bps-blue);
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
    }

    @media (max-width: 991px) {
        .page-header {
            padding: 100px 15px 50px;
            min-height: auto;
        }
        .filter-bar-horizontal {
            border-radius: 20px;
            padding: 16px;
            flex-direction: column;
            gap: 12px;
        }
        .fb-divider {
            display: none;
        }
        .fb-group {
            width: 100%;
            min-width: 0 !important;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 10px 14px;
        }
        .fb-group.fb-year {
            max-width: 100%;
        }
        .btn-search-bar {
            width: 100%;
            height: 48px;
            border-radius: 12px;
        }
    }

    @media (max-width: 767.98px) {
        .page-header {
            padding: 92px 14px 26px;
            text-align: left !important;
        }
        .page-header .hero-title {
            font-size: 1.65rem;
            margin-bottom: 6px !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
        }
        .page-header .hero-subtitle {
            font-size: 0.88rem;
            line-height: 1.4;
            margin-bottom: 14px !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
        }
        .filter-bar-horizontal {
            flex-direction: row;
            flex-wrap: wrap;
            border-radius: 16px;
            padding: 10px;
            gap: 8px;
        }
        .fb-group.fb-keyword {
            flex: 1 0 100%;
            width: 100%;
            height: 44px;
            padding: 0 12px;
            border-radius: 11px;
        }
        .fb-group.fb-keyword input {
            font-size: 16px;
        }
        .fb-group.fb-opd {
            flex: 1 1 0;
            width: auto;
            min-width: 0 !important;
            height: 42px;
            padding: 0 10px;
            border-radius: 11px;
        }
        .fb-group.fb-opd .select2-container--default .select2-selection--single .select2-selection__rendered {
            font-size: 0.86rem !important;
            padding-right: 20px !important;
        }
        .fb-group.select-group::after {
            right: 10px;
        }
        .btn-search-bar {
            width: auto;
            height: 42px;
            padding: 0 16px;
            border-radius: 11px;
            font-size: 0.88rem;
            gap: 6px;
        }
        .select2-search--dropdown .select2-search__field {
            font-size: 16px !important;
            padding: 9px 12px !important;
        }
        .select2-results__options {
            max-height: 45vh !important;
        }
        .select2-results__option {
            padding: 12px 16px !important;
            font-size: 0.9rem !important;
        }
        #search-results-container {
            padding-top: 18px !important;
            padding-bottom: 36px !important;
        }
        .active-filters-bar {
            flex-wrap: nowrap;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            padding-bottom: 4px;
            margin-bottom: 12px;
        }
        .active-filters-bar::-webkit-scrollbar {
            display: none;
        }
        .active-filters-label {
            display: none;
        }
        .filter-chip {
            max-width: 270px;
            flex-shrink: 0;
            font-size: 0.78rem;
            padding: 4px 6px 4px 11px;
        }
        .filter-chip-text {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .filter-reset-link {
            white-space: nowrap;
            flex-shrink: 0;
            font-size: 0.8rem;
        }
        .results-toolbar {
            flex-wrap: nowrap !important;
            gap: 10px !important;
            margin-bottom: 14px !important;
        }
        .result-count-text {
            font-size: 0.84rem;
            white-space: nowrap;
        }
        .result-count-text .highlight-num {
            font-size: 0.88rem;
        }
        .view-toggle {
            display: none !important;
        }
        #view-grid {
            display: none !important;
        }
        #view-list {
            display: flex !important;
        }
        .sort-trigger {
            padding: 7px 12px;
            font-size: 0.8rem;
            white-space: nowrap;
        }
        .sort-trigger .sort-label-prefix {
            display: none;
        }
        .sort-backdrop.open {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.42);
            z-index: 1040;
            display: block;
        }
        .sort-menu.open {
            position: fixed;
            top: auto;
            right: 0;
            bottom: 0;
            left: 0;
            min-width: 0;
            width: 100%;
            border-radius: 20px 20px 0 0;
            padding: 12px 16px 22px;
            z-index: 1045;
            box-shadow: 0 -10px 30px rgba(15, 23, 42, 0.18);
        }
        .sort-menu::before {
            content: "";
            display: block;
            width: 38px;
            height: 4px;
            border-radius: 99px;
            background: #cbd5e1;
            margin: 0 auto 12px;
        }
        .sort-option {
            padding: 12px 14px;
            font-size: 0.92rem;
            min-height: 44px;
        }
        .result-cards-container {
            gap: 10px;
        }
        .pagination-container {
            margin-top: 24px;
            margin-bottom: 10px;
        }
        .mobile-pagination {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .mobile-page-btn {
            min-height: 44px;
            min-width: 96px;
            padding: 0 16px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: var(--bps-blue);
            font-size: 0.86rem;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .mobile-page-btn.disabled {
            opacity: 0.4;
            color: #64748b;
            pointer-events: none;
        }
        .mobile-page-info {
            font-size: 0.84rem;
            font-weight: 600;
            color: #475569;
            font-variant-numeric: tabular-nums;
        }
    }
    .sort-backdrop {
        display: none;
    }

    /* Empty State Styling & Spacing */
    .empty-state-container {
        padding: 50px 20px 70px;
        max-width: 580px;
        margin: 0 auto;
        text-align: center;
    }

    .empty-state-img {
        max-width: 190px;
        width: 100%;
        height: auto;
        opacity: 0.95;
        margin-bottom: 22px;
        transition: transform 0.3s ease;
    }

    .empty-state-img:hover {
        transform: translateY(-4px);
    }

    .empty-state-title {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        font-size: 1.35rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 8px;
        letter-spacing: -0.2px;
    }

    .empty-state-subtitle {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        font-size: 0.94rem;
        color: #64748b;
        margin-bottom: 24px;
        line-height: 1.5;
    }

    .btn-reset-search {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 9.5px 26px;
        border-radius: 50px;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        font-size: 0.92rem;
        font-weight: 600;
        color: var(--bps-blue);
        border: 1.5px solid var(--bps-blue);
        background-color: #ffffff;
        text-decoration: none !important;
        transition: all 0.2s ease;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(21, 70, 121, 0.06);
    }

    .btn-reset-search:hover,
    .btn-reset-search:focus,
    .btn-reset-search:active {
        background-color: var(--bps-blue);
        color: #ffffff !important;
        border-color: var(--bps-blue);
        box-shadow: 0 4px 14px rgba(21, 70, 121, 0.2);
        transform: translateY(-1px);
        text-decoration: none !important;
    }

    .btn-reset-search i {
        font-size: 0.88rem;
        color: inherit;
        transition: transform 0.3s ease;
    }

    .btn-reset-search:hover i {
        transform: rotate(-180deg);
    }

    /* Active Filter Chips & Sort Dropdown */
    .active-filters-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
    }
    .active-filters-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: #64748b;
        margin-right: 2px;
    }
    .filter-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #0d2c4d;
        font-size: 0.82rem;
        font-weight: 600;
        padding: 4px 7px 4px 12px;
        border-radius: 999px;
    }
    .filter-chip .chip-key {
        color: #64748b;
        font-weight: 500;
    }
    .filter-chip-remove {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #f1f5f9;
        color: #334155;
        text-decoration: none;
        font-size: 0.85rem;
        line-height: 1;
        transition: background 0.15s ease, color 0.15s ease;
    }
    .filter-chip-remove:hover {
        background: #fee2e2;
        color: #b91c1c;
    }
    .filter-reset-link {
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--bps-blue);
        text-decoration: underline;
        text-underline-offset: 2px;
        padding: 4px 6px;
    }
    .filter-reset-link:hover {
        color: #0d2c4d;
    }
    .sort-dropdown {
        position: relative;
    }
    .sort-trigger {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        padding: 7px 14px;
        font-size: 0.84rem;
        font-weight: 600;
        color: #334155;
        font-family: inherit;
        cursor: pointer;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        transition: border-color 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
    }
    .sort-trigger:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
    }
    .sort-trigger[aria-expanded="true"] {
        border-color: var(--bps-blue);
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.12);
    }
    .sort-trigger .sort-ico {
        color: #64748b;
        font-size: 0.82rem;
    }
    .sort-trigger .sort-label-prefix {
        color: #64748b;
        font-weight: 500;
    }
    .sort-trigger .sort-caret {
        color: #64748b;
        font-size: 0.7rem;
        transition: transform 0.15s ease;
    }
    .sort-trigger[aria-expanded="true"] .sort-caret {
        transform: rotate(180deg);
    }
    .sort-menu {
        position: absolute;
        top: calc(100% + 6px);
        right: 0;
        min-width: 175px;
        background: #ffffff;
        border: 1px solid rgba(226, 232, 240, 0.95);
        border-radius: 14px;
        padding: 5px;
        box-shadow: 0 14px 32px -10px rgba(15, 23, 42, 0.18), 0 2px 6px rgba(15, 23, 42, 0.04);
        z-index: 40;
        display: none;
    }
    .sort-menu.open {
        display: block;
    }
    .sort-option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 8px 11px;
        border-radius: 9px;
        font-size: 0.84rem;
        font-weight: 500;
        color: #334155;
        text-decoration: none;
        transition: background 0.12s ease, color 0.12s ease;
    }
    .sort-option:hover {
        background: #f1f5f9;
        color: #0d2c4d;
    }
    .sort-option.active {
        background: #eff6ff;
        color: #154679;
        font-weight: 600;
    }
    .sort-option i {
        font-size: 0.9rem;
        color: #154679;
    }
</style>

<div class="page-header text-center">
    <!-- Hero Background Container -->
    <div class="page-header-bg"></div>

    <div class="container hero-container position-relative" style="z-index: 2; width: 100%; max-width: 1140px;">
        <!-- JUDUL -->
        <h1 class="hero-title mx-auto mb-3">
            Jelajah <span class="hero-orange-gradient">Data</span>
        </h1>

        <!-- SUB JUDUL -->
        <p class="hero-subtitle mx-auto mb-4">
            Saring dan temukan indikator statistik Daerah Dalam Angka dengan mudah.
        </p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm rounded-4 mx-auto mb-4 text-start" role="alert" style="max-width: 1020px; background-color: #fffbeb; border: 1px solid #fef3c7 !important; color: #92400e;">
                <div class="d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill fs-5 me-3 text-warning"></i>
                    <div class="flex-grow-1 fw-medium small"><?= esc(session()->getFlashdata('error')) ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        <?php endif; ?>

        <!-- SEARCH BAR (Modern Unified Capsule) -->
        <div class="mx-auto" style="max-width: 820px; width: 100%;">
            <form action="<?= base_url('jelajah') ?>" method="GET" id="search-form">
                <input type="hidden" name="sort" id="input-sort" value="<?= esc($sort ?? 'nomor', 'attr') ?>">
                <div class="filter-bar-horizontal">
                    
                    <div class="fb-group fb-keyword">
                        <i class="bi bi-search search-main-icon"></i>
                        <input type="text" name="q" id="search-q" value="<?= htmlspecialchars($q ?? '') ?>" placeholder="Cari judul atau nomor tabel..." autocomplete="off">
                        <button type="button" class="btn-clear-q <?= empty($q) ? 'd-none' : '' ?>" id="btn-clear-q" title="Hapus pencarian">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>

                    <div class="fb-divider d-none d-lg-block"></div>

                    <div class="fb-group select-group fb-opd">
                        <i class="bi bi-bank2"></i>
                        <select name="opd_search" id="select-opd">
                            <option value="">Semua Instansi</option>
                            <?php foreach($unique_units as $u): ?>
                                <?php if (!empty($u->unitkerja_ind)): ?>
                                    <option value="<?= esc($u->unitkerja_ind, 'attr') ?>" <?= (isset($opd_search) && $opd_search === $u->unitkerja_ind) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars(formatInstansiName($u->unitkerja_ind, $u->id_unitkerja ?? '')) ?>
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>



                    <button type="submit" class="btn-search-bar" id="btn-submit-search">
                        <i class="bi bi-search search-btn-icon"></i>
                        <span class="spinner-border spinner-border-sm search-btn-spinner d-none" role="status" aria-hidden="true"></span>
                        <span>Cari Data</span>
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

<div class="container py-5" id="search-results-container">

    <?php
    $current_page = $page_num ?? 1;
    $per_page_count = $per_page ?? 12;
    $total_count = $total_rows ?? count($results);

    if (!empty($results)) {
        $start_item = (($current_page - 1) * $per_page_count) + 1;
        $end_item = min($total_count, $start_item + count($results) - 1);
    } else {
        $start_item = 0;
        $end_item = 0;
    }
    ?>

    <?php
    $activeQ = trim((string)($q ?? ''));
    $activeOpd = trim((string)($opd_search ?? ''));
    $activeUnit = trim((string)($unit ?? ''));
    $currentSort = (string)($sort ?? 'nomor');
    $hasActiveFilter = ($activeQ !== '' || $activeOpd !== '' || $activeUnit !== '');

    $buildFilterUrl = static function (array $overrides) use ($activeQ, $activeOpd, $activeUnit, $currentSort): string {
        $params = [
            'q' => $activeQ,
            'opd_search' => $activeOpd,
            'unit' => $activeUnit,
            'sort' => $currentSort !== 'nomor' ? $currentSort : '',
        ];
        foreach ($overrides as $k => $v) {
            $params[$k] = $v;
        }
        $params = array_filter($params, static fn($v) => $v !== null && $v !== '');
        $qs = http_build_query($params);
        return base_url('jelajah') . ($qs !== '' ? '?' . $qs : '');
    };
    $activeUnitLabel = $activeUnit;
    if ($activeUnit !== '' && !empty($unique_units)) {
        foreach ($unique_units as $uu) {
            if (($uu->id_unitkerja ?? '') === $activeUnit) {
                $activeUnitLabel = formatInstansiName($uu->unitkerja_ind ?? $activeUnit, $activeUnit);
                break;
            }
        }
    }
    ?>

    <?php if ($hasActiveFilter): ?>
    <div class="active-filters-bar" aria-label="Filter aktif">
        <span class="active-filters-label">Filter aktif:</span>
        <?php if ($activeQ !== ''): ?>
            <span class="filter-chip">
                <span class="filter-chip-text"><span class="chip-key">Kata kunci:</span> <?= esc($activeQ) ?></span>
                <a href="<?= esc($buildFilterUrl(['q' => '']), 'attr') ?>" class="filter-chip-remove" title="Hapus filter kata kunci" aria-label="Hapus filter kata kunci">&times;</a>
            </span>
        <?php endif; ?>
        <?php if ($activeOpd !== ''): ?>
            <span class="filter-chip">
                <span class="filter-chip-text"><span class="chip-key">Instansi:</span> <?= esc(formatInstansiName($activeOpd)) ?></span>
                <a href="<?= esc($buildFilterUrl(['opd_search' => '']), 'attr') ?>" class="filter-chip-remove" title="Hapus filter instansi" aria-label="Hapus filter instansi">&times;</a>
            </span>
        <?php endif; ?>
        <?php if ($activeUnit !== ''): ?>
            <span class="filter-chip">
                <span class="filter-chip-text"><span class="chip-key">Instansi:</span> <?= esc($activeUnitLabel) ?></span>
                <a href="<?= esc($buildFilterUrl(['unit' => '']), 'attr') ?>" class="filter-chip-remove" title="Hapus filter instansi" aria-label="Hapus filter instansi">&times;</a>
            </span>
        <?php endif; ?>
        <a href="<?= base_url('jelajah') ?>" class="filter-reset-link">Reset semua</a>
    </div>
    <?php endif; ?>

    <?php if (!empty($results)): ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 results-toolbar">
        <!-- Result Count Text (Pure Text) -->
        <div class="result-count-text">
            <span class="d-none d-md-inline">Menampilkan </span><span class="highlight-num"><?= number_format($start_item, 0, ',', '.') ?>-<?= number_format($end_item, 0, ',', '.') ?></span> dari <span class="highlight-num"><?= number_format($total_count, 0, ',', '.') ?></span> tabel<span class="d-none d-md-inline"> data</span>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <?php
            $sortOptions = [
                'nomor'   => 'Nomor Tabel',
                'terbaru' => 'Terbaru',
                'judul'   => 'Judul A-Z',
            ];
            $currentSortLabel = $sortOptions[$currentSort] ?? 'Nomor Tabel';
            ?>
            <div class="sort-dropdown" id="sort-dropdown">
                <button type="button" class="sort-trigger" id="sort-trigger" aria-haspopup="listbox" aria-expanded="false">
                    <i class="bi bi-arrow-down-up sort-ico" aria-hidden="true"></i>
                    <span><span class="sort-label-prefix">Urutkan:</span> <?= esc($currentSortLabel) ?></span>
                    <i class="bi bi-chevron-down sort-caret" aria-hidden="true"></i>
                </button>
                <div class="sort-backdrop" id="sort-backdrop"></div>
                <div class="sort-menu" id="sort-menu" role="listbox" aria-label="Urutkan tabel">
                    <?php foreach ($sortOptions as $sKey => $sLabel): ?>
                        <a href="<?= esc($buildFilterUrl(['sort' => $sKey === 'nomor' ? '' : $sKey]), 'attr') ?>"
                           class="sort-option <?= $currentSort === $sKey ? 'active' : '' ?>"
                           role="option"
                           aria-selected="<?= $currentSort === $sKey ? 'true' : 'false' ?>">
                            <span><?= esc($sLabel) ?></span>
                            <?php if ($currentSort === $sKey): ?>
                                <i class="bi bi-check2" aria-hidden="true"></i>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- View Toggle Buttons -->
            <div class="view-toggle d-flex bg-white p-1 rounded-pill shadow-sm" style="border: 1px solid #e2e8f0;">
                <button class="btn btn-sm view-btn grid-btn" onclick="switchView('grid')" title="Tampilan Grid" style="border-radius: 50px; width: 36px; height: 32px; background: transparent; color: var(--bps-blue); display: flex; align-items: center; justify-content: center; padding: 0; transition: 0.2s;"><i class="bi bi-grid-3x3"></i></button>
                <button class="btn btn-sm view-btn list-btn" onclick="switchView('list')" title="Tampilan List" style="border-radius: 50px; width: 36px; height: 32px; background: var(--bps-blue); color: white; display: flex; align-items: center; justify-content: center; padding: 0;"><i class="bi bi-list-ul"></i></button>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Main Content List -->
    <div class="row">
        <div class="col-12">
            <?php if (!empty($results)): ?>
                <?php $start_no = (($page_num - 1) * $per_page) + 1; ?>

                <!-- GRID VIEW -->
                <div id="view-grid" class="row g-4 d-none mb-4">
                    <?php foreach ($results as $idx => $row): ?>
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
                            $target = '';

                            $raw_judul = $row->judul_ind ?? '';
                            if (stripos($raw_judul, '[PERIODE]') !== false && function_exists('format_judul_tabel')) {
                                $raw_judul = format_judul_tabel($raw_judul, $row->periode_id ?? '');
                            }
                            $no_tabel_clean = trim((string)($row->no_tabel ?? ''));
                            $display_title = (!empty($no_tabel_clean) && !preg_match('/^' . preg_quote($no_tabel_clean, '/') . '\b/i', $raw_judul) ? $no_tabel_clean . ' ' : '') . $raw_judul;
                        ?>
                        <div class="col-lg-3 col-md-6">
                            <div class="table-clean-card">
                                <!-- 1. Instansi -->
                                <?php
                                    $contributors = !empty($row->contributors) ? $row->contributors : [(object)[
                                        'id_unitkerja' => $row->id_unitkerja ?? '',
                                        'unitkerja_ind' => $row->unitkerja_ind ?? 'Instansi Daerah'
                                    ]];
                                    $agencyNames = array_map(
                                        fn($c) => formatInstansiName($c->unitkerja_ind ?? 'Instansi Daerah', $c->id_unitkerja ?? ''),
                                        $contributors
                                    );
                                    $agencyTitle = implode(' • ', $agencyNames);
                                ?>
                                <div class="tcc-header d-flex flex-column gap-1">
                                    <?php foreach ($contributors as $contrib):
                                        $agencyLabel = formatInstansiName($contrib->unitkerja_ind ?? 'Instansi Daerah', $contrib->id_unitkerja ?? '');
                                        $agencyLogoUrl = getOpdLogoUrl($contrib->id_unitkerja ?? '', $contrib->unitkerja_ind ?? '');
                                    ?>
                                    <span class="tcc-agency" title="<?= htmlspecialchars($agencyTitle) ?>">
                                        <?php if ($agencyLogoUrl !== ''): ?>
                                            <img src="<?= esc($agencyLogoUrl, 'attr') ?>" alt="Logo <?= htmlspecialchars($agencyLabel) ?>" width="20" height="20" loading="lazy" class="tcc-agency-logo">
                                        <?php else: ?>
                                            <i class="bi bi-bank2"></i>
                                        <?php endif; ?>
                                        <span><?= htmlspecialchars($agencyLabel) ?></span>
                                    </span>
                                    <?php endforeach; ?>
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
                    <?php endforeach; ?>
                </div>

                <!-- LIST VIEW -->
                <div id="view-list" class="result-cards-container">
                    <?php 
                    // Calculate starting number for pagination
                    $start_no = (($page_num - 1) * $per_page) + 1;
                    foreach ($results as $idx => $row): 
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
                        $target = '';

                        $raw_judul = $row->judul_ind ?? '';
                        if (stripos($raw_judul, '[PERIODE]') !== false && function_exists('format_judul_tabel')) {
                            $raw_judul = format_judul_tabel($raw_judul, $row->periode_id ?? '');
                        }
                        $no_tabel_clean = trim((string)($row->no_tabel ?? ''));
                        $display_title = (!empty($no_tabel_clean) && !preg_match('/^' . preg_quote($no_tabel_clean, '/') . '\b/i', $raw_judul) ? $no_tabel_clean . ' ' : '') . $raw_judul;
                    ?>
                        <div class="result-card">
                            <div class="rc-number">
                                <?= str_pad($start_no + $idx, 2, '0', STR_PAD_LEFT) ?>
                            </div>
                            
                            <div class="rc-content">
                                <a href="<?= esc($href, 'attr') ?>" <?= $target ?> class="rc-title" title="<?= htmlspecialchars($display_title) ?>">
                                    <?= htmlspecialchars($display_title) ?>
                                </a>
                                
                                <div class="rc-meta d-flex flex-wrap gap-2">
                                    <?php
                                        $contributors = !empty($row->contributors) ? $row->contributors : [(object)[
                                            'id_unitkerja' => $row->id_unitkerja ?? '',
                                            'unitkerja_ind' => $row->unitkerja_ind ?? '-'
                                        ]];
                                        foreach ($contributors as $contrib):
                                            $cLabel = formatInstansiName($contrib->unitkerja_ind ?? '-', $contrib->id_unitkerja ?? '');
                                            $cLogoUrl = getOpdLogoUrl($contrib->id_unitkerja ?? '', $contrib->unitkerja_ind ?? '');
                                    ?>
                                    <span class="rc-badge rc-badge-opd">
                                        <?php if ($cLogoUrl !== ''): ?>
                                            <img src="<?= esc($cLogoUrl, 'attr') ?>" alt="Logo <?= htmlspecialchars($cLabel) ?>" width="18" height="18" loading="lazy" class="rc-badge-logo">
                                        <?php else: ?>
                                            <i class="bi bi-building"></i>
                                        <?php endif; ?>
                                        <span><?= htmlspecialchars($cLabel) ?></span>
                                    </span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            
                            <div class="rc-action">
                                <a href="<?= esc($href, 'attr') ?>" <?= $target ?> class="btn-modern-arrow" aria-label="Lihat Detail">
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>

                            <div class="rc-mobile-foot d-flex d-md-none">
                                <span class="rc-mobile-num">#<?= str_pad($start_no + $idx, 2, '0', STR_PAD_LEFT) ?></span>
                                <span class="rc-mobile-open">Buka tabel <i class="bi bi-arrow-right"></i></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <!-- Modern Creative Pagination Capsule -->
                <?php if (isset($pager) && isset($total_rows) && isset($per_page) && $total_rows > $per_page): ?>
                    <?php
                    $total_pages = ceil($total_rows / $per_page);
                    $current_page = $page_num;

                    // Preserve ONLY whitelisted sanitized query parameters
                    $queryParams = [];
                    if (!empty($q)) {
                        $queryParams['q'] = $q;
                    }
                    if (!empty($opd_search)) {
                        $queryParams['opd_search'] = $opd_search;
                    }
                    if (!empty($unit)) {
                        $queryParams['unit'] = $unit;
                    }
                    if (!empty($sort) && $sort !== 'nomor') {
                        $queryParams['sort'] = $sort;
                    }
                    $makePageUrl = function($p) use ($queryParams) {
                        $params = $queryParams;
                        $params['page'] = (int)$p;
                        return base_url('jelajah') . '?' . http_build_query($params);
                    };
                    ?>
                    <div class="pagination-container">
                        <!-- Mobile Compact Pagination -->
                        <nav aria-label="Navigasi Halaman" class="mobile-pagination d-flex d-sm-none">
                            <?php if ($current_page > 1): ?>
                                <a href="<?= esc($makePageUrl($current_page - 1), 'attr') ?>" class="mobile-page-btn page-btn" aria-label="Halaman Sebelumnya">
                                    <i class="bi bi-arrow-left"></i> Prev
                                </a>
                            <?php else: ?>
                                <span class="mobile-page-btn disabled" aria-disabled="true">
                                    <i class="bi bi-arrow-left"></i> Prev
                                </span>
                            <?php endif; ?>

                            <span class="mobile-page-info">Hal <?= (int)$current_page ?> / <?= (int)$total_pages ?></span>

                            <?php if ($current_page < $total_pages): ?>
                                <a href="<?= esc($makePageUrl($current_page + 1), 'attr') ?>" class="mobile-page-btn page-btn" aria-label="Halaman Berikutnya">
                                    Next <i class="bi bi-arrow-right"></i>
                                </a>
                            <?php else: ?>
                                <span class="mobile-page-btn disabled" aria-disabled="true">
                                    Next <i class="bi bi-arrow-right"></i>
                                </span>
                            <?php endif; ?>
                        </nav>

                        <!-- Floating Capsule Navigation (Desktop/Tablet) -->
                        <nav aria-label="Navigasi Halaman" class="d-none d-sm-block">
                            <div class="pagination-capsule">
                                <!-- First & Prev Controls -->
                                <?php if ($current_page > 1): ?>
                                    <a href="<?= esc($makePageUrl(1), 'attr') ?>" class="page-btn page-control" title="Halaman Pertama" aria-label="First">
                                        <i class="bi bi-chevron-double-left"></i>
                                    </a>
                                    <a href="<?= esc($makePageUrl($current_page - 1), 'attr') ?>" class="page-btn page-control" title="Halaman Sebelumnya" aria-label="Previous">
                                        <i class="bi bi-chevron-left"></i>
                                    </a>
                                    <div class="pagination-divider"></div>
                                <?php else: ?>
                                    <span class="page-btn page-control disabled" aria-disabled="true">
                                        <i class="bi bi-chevron-double-left"></i>
                                    </span>
                                    <span class="page-btn page-control disabled" aria-disabled="true">
                                        <i class="bi bi-chevron-left"></i>
                                    </span>
                                    <div class="pagination-divider"></div>
                                <?php endif; ?>

                                <!-- Page Number Buttons -->
                                <?php 
                                $range = 2; // Show 2 pages before and after
                                $start_p = max(1, $current_page - $range);
                                $end_p = min($total_pages, $current_page + $range);
                                
                                if ($start_p > 1): ?>
                                    <a href="<?= esc($makePageUrl(1), 'attr') ?>" class="page-btn page-num">1</a>
                                    <?php if ($start_p > 2): ?>
                                        <span class="page-ellipsis">•••</span>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <?php for ($i = $start_p; $i <= $end_p; $i++): ?>
                                    <?php if ($i == $current_page): ?>
                                        <span class="page-btn page-num active" aria-current="page"><?= $i ?></span>
                                    <?php else: ?>
                                        <a href="<?= esc($makePageUrl($i), 'attr') ?>" class="page-btn page-num"><?= $i ?></a>
                                    <?php endif; ?>
                                <?php endfor; ?>

                                <?php if ($end_p < $total_pages): ?>
                                    <?php if ($end_p < $total_pages - 1): ?>
                                        <span class="page-ellipsis">•••</span>
                                    <?php endif; ?>
                                    <a href="<?= esc($makePageUrl($total_pages), 'attr') ?>" class="page-btn page-num"><?= $total_pages ?></a>
                                <?php endif; ?>

                                <!-- Next & Last Controls -->
                                <div class="pagination-divider"></div>
                                <?php if ($current_page < $total_pages): ?>
                                    <a href="<?= esc($makePageUrl($current_page + 1), 'attr') ?>" class="page-btn page-control" title="Halaman Berikutnya" aria-label="Next">
                                        <i class="bi bi-chevron-right"></i>
                                    </a>
                                    <a href="<?= esc($makePageUrl($total_pages), 'attr') ?>" class="page-btn page-control" title="Halaman Terakhir" aria-label="Last">
                                        <i class="bi bi-chevron-double-right"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="page-btn page-control disabled" aria-disabled="true">
                                        <i class="bi bi-chevron-right"></i>
                                    </span>
                                    <span class="page-btn page-control disabled" aria-disabled="true">
                                        <i class="bi bi-chevron-double-right"></i>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </nav>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="empty-state-container">
                    <img src="<?= base_url('aset/img/empty-box.svg') ?>" alt="Data tidak ditemukan" class="empty-state-img">
                    <h4 class="empty-state-title">Tidak Ada Data Ditemukan</h4>
                    <p class="empty-state-subtitle">Maaf, tabel dengan kata kunci atau filter tersebut tidak tersedia.</p>
                    <a href="<?= base_url('jelajah') ?>" class="btn-reset-search">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        <span>Tampilkan Semua Data</span>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function switchView(view) {
    const gridEl = document.getElementById('view-grid');
    const listEl = document.getElementById('view-list');
    const gridBtn = document.querySelector('.grid-btn');
    const listBtn = document.querySelector('.list-btn');

    if (view === 'grid') {
        if (gridEl) gridEl.classList.remove('d-none');
        if (listEl) listEl.classList.add('d-none');
        
        if (gridBtn) {
            gridBtn.style.background = 'var(--bps-blue)';
            gridBtn.style.color = 'white';
        }
        if (listBtn) {
            listBtn.style.background = 'transparent';
            listBtn.style.color = 'var(--bps-blue)';
        }
    } else {
        if (gridEl) gridEl.classList.add('d-none');
        if (listEl) listEl.classList.remove('d-none');
        
        if (listBtn) {
            listBtn.style.background = 'var(--bps-blue)';
            listBtn.style.color = 'white';
        }
        if (gridBtn) {
            gridBtn.style.background = 'transparent';
            gridBtn.style.color = 'var(--bps-blue)';
        }
    }
    
    // Save the user's preference in their browser
    localStorage.setItem('dda_view_pref', view);
}

// Automatically apply the saved preference when the page loads
document.addEventListener('DOMContentLoaded', function() {
    const savedView = localStorage.getItem('dda_view_pref');
    if (savedView === 'grid') {
        switchView('grid');
    }

    function closeSortMenu() {
        const sortTrigger = document.getElementById('sort-trigger');
        const sortMenu = document.getElementById('sort-menu');
        const sortBackdrop = document.getElementById('sort-backdrop');
        if (sortMenu) sortMenu.classList.remove('open');
        if (sortBackdrop) sortBackdrop.classList.remove('open');
        if (sortTrigger) sortTrigger.setAttribute('aria-expanded', 'false');
    }

    document.addEventListener('click', function(e) {
        const trigger = e.target.closest('#sort-trigger');
        if (trigger) {
            e.stopPropagation();
            const sortMenu = document.getElementById('sort-menu');
            const sortBackdrop = document.getElementById('sort-backdrop');
            if (!sortMenu) return;
            const isOpen = sortMenu.classList.toggle('open');
            if (sortBackdrop) sortBackdrop.classList.toggle('open', isOpen);
            trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            return;
        }
        if (e.target.closest('#sort-backdrop')) {
            closeSortMenu();
            return;
        }
        if (!e.target.closest('#sort-dropdown')) {
            closeSortMenu();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeSortMenu();
        }
    });
});
</script>

<!-- jQuery and Select2 JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha384-1H217gwSVyLSIfaLxHbE7dRb3v4mYCKbpQvzx0cegeju1MVsGrX5xXxAvs/HgeFs" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js" integrity="sha384-d3UHjPdzJkZuk5H3qKYMLRyWLAQBJbby2yr2Q58hXXtAGF8RSNO9jpLDlKKPv5v3" crossorigin="anonymous"></script>
<script>
$(document).ready(function() {
    const $opdSelect = $('select[name="opd_search"]');
    const $qInput = $('input[name="q"]');
    const $form = $('#search-form');

    $opdSelect.select2({
        width: '100%'
    });

    // Select2 open/close state handling without jumping or shaking
    $('select[name="opd_search"]').on('select2:opening select2:open', function() {
        $('.filter-bar-horizontal').addClass('is-focused');
        $(this).closest('.fb-group').addClass('is-active');
    }).on('select2:closing select2:close', function() {
        $('.filter-bar-horizontal').removeClass('is-focused');
        $(this).closest('.fb-group').removeClass('is-active');
    });

    // Clicking anywhere in the select-group box (including the icon) opens Select2
    $('.fb-group.select-group').on('click', function(e) {
        if (!$(e.target).closest('.select2-container').length) {
            $(this).find('select').select2('open');
        }
    });

    // Fallback: clear focused state if user clicks outside
    $(document).on('mousedown', function(e) {
        if (!$(e.target).closest('.filter-bar-horizontal, .select2-container--open, .select2-dropdown').length) {
            $('.filter-bar-horizontal').removeClass('is-focused');
            $('.fb-group.select-group').removeClass('is-active');
        }
    });

    // Toggle Clear (X) button for keyword input
    function toggleClearBtn() {
        const val = $qInput.val();
        if (val && val.length > 0) {
            $('#btn-clear-q').removeClass('d-none');
        } else {
            $('#btn-clear-q').addClass('d-none');
        }
    }
    toggleClearBtn();

    $('#btn-clear-q').on('click', function() {
        $qInput.val('').focus();
        toggleClearBtn();
        executeLiveSearch(null, false);
    });

    // ==========================================
    // REACTIVE LIVE SEARCH & FILTER ENGINE
    // ==========================================
    let searchDebounceTimer = null;
    let activeAjax = null;
    let lastQVal = $qInput.val().trim();

    function executeLiveSearch(url = null, shouldScroll = false, historyMode = 'push') {
        clearTimeout(searchDebounceTimer);
        
        let targetUrl = url;
        if (!targetUrl) {
            const baseUrl = $form.attr('action') || window.location.pathname;
            const qVal = $qInput.val().trim();
            const opdVal = $opdSelect.val();
            const currentParams = new URLSearchParams(window.location.search);
            const unitVal = currentParams.get('unit');
            
            const params = new URLSearchParams();
            if (qVal) params.set('q', qVal);
            if (opdVal) params.set('opd_search', opdVal);
            if (unitVal && !opdVal) params.set('unit', unitVal);
            
            const qs = params.toString();
            targetUrl = baseUrl + (qs ? '?' + qs : '');
        }

        // Update URL in address bar without full page reload
        if (window.history) {
            if (historyMode === 'push' && window.history.pushState && targetUrl !== window.location.href) {
                window.history.pushState(null, '', targetUrl);
            } else if (historyMode === 'replace' && window.history.replaceState) {
                window.history.replaceState(null, '', targetUrl);
            }
        }

        // Show loading state
        $('#search-results-container').addClass('is-loading');
        $('.search-btn-icon').addClass('d-none');
        $('.search-btn-spinner').removeClass('d-none');

        // Cancel previous request if still in flight
        if (activeAjax && activeAjax.readyState !== 4) {
            activeAjax.abort();
        }

        activeAjax = $.ajax({
            url: targetUrl,
            type: 'GET',
            dataType: 'html',
            success: function(response) {
                // Parse returned HTML and extract only the results section
                let newInner = '';
                try {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(response, 'text/html');
                    const newEl = doc.getElementById('search-results-container');
                    if (newEl) newInner = newEl.innerHTML;
                } catch (err) {}

                if (!newInner) {
                    const $wrap = $('<div>').html(response);
                    const $found = $wrap.find('#search-results-container');
                    if ($found.length) newInner = $found.html();
                }

                if (newInner) {
                    const targetEl = document.getElementById('search-results-container');
                    if (targetEl) {
                        targetEl.innerHTML = newInner;
                    }
                }

                // Re-apply view preference (grid vs list)
                const savedView = localStorage.getItem('dda_view_pref') || 'list';
                switchView(savedView);

                if (shouldScroll) {
                    const el = document.getElementById('search-results-container');
                    if (el) {
                        const topPos = el.getBoundingClientRect().top + window.pageYOffset - 90;
                        window.scrollTo({ top: topPos, behavior: 'smooth' });
                    }
                }
            },
            error: function(xhr, status) {
                if (status !== 'abort') {
                    const targetEl = document.getElementById('search-results-container');
                    if (targetEl) {
                        targetEl.innerHTML = '<div class="alert alert-warning text-center my-4 p-4" style="border-radius:14px;">'
                            + '<div class="fw-semibold mb-1">Gagal memuat hasil pencarian</div>'
                            + '<div class="small text-muted mb-3">Periksa koneksi internet Anda lalu coba muat ulang.</div>'
                            + '<button type="button" class="btn btn-sm btn-primary px-3" onclick="window.location.reload()">Muat Ulang</button>'
                            + '</div>';
                    }
                }
            },
            complete: function() {
                $('#search-results-container').removeClass('is-loading');
                $('.search-btn-icon').removeClass('d-none');
                $('.search-btn-spinner').addClass('d-none');
            }
        });
    }

    // 1. Live search as user types (single 'input' event + change check to prevent duplicate triggers)
    $qInput.on('input', function() {
        toggleClearBtn();
        const curVal = $qInput.val().trim();
        if (curVal === lastQVal) return;
        lastQVal = curVal;
        clearTimeout(searchDebounceTimer);
        searchDebounceTimer = setTimeout(function() {
            executeLiveSearch(null, false, 'replace');
        }, 250);
    });

    // 2. Live filter immediately when OPD dropdown changes (single 'change' event prevents double AJAX)
    $opdSelect.on('change', function() {
        executeLiveSearch(null, false, 'push');
    });

    // 3. Form submission (pressing Enter or clicking Cari Data button)
    $form.on('submit', function(e) {
        e.preventDefault();
        clearTimeout(searchDebounceTimer);
        lastQVal = $qInput.val().trim();
        executeLiveSearch(null, false, 'push');
    });

    // 4. Intercept pagination clicks for seamless AJAX page transitions
    $(document).on('click', '#search-results-container .page-btn:not(.disabled):not(.active)', function(e) {
        e.preventDefault();
        const href = $(this).attr('href');
        if (href && href !== '#') {
            executeLiveSearch(href, true, 'push');
        }
    });

    // 5. Intercept "Tampilkan Semua Data" reset button in empty state
    $(document).on('click', '#search-results-container .btn-reset-search, #search-results-container a.btn-outline-primary', function(e) {
        if ($(this).text().includes('Tampilkan Semua Data')) {
            e.preventDefault();
            $qInput.val('');
            lastQVal = '';
            toggleClearBtn();
            $opdSelect.val('').trigger('change.select2');
            executeLiveSearch($(this).attr('href'), false, 'push');
        }
    });

    // 6. Support browser Back and Forward history buttons
    window.addEventListener('popstate', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const qParam = urlParams.get('q') || '';
        $qInput.val(qParam);
        lastQVal = qParam.trim();
        toggleClearBtn();
        $opdSelect.val(urlParams.get('opd_search') || '').trigger('change.select2');
        executeLiveSearch(window.location.href, false, 'none');
    });
});
</script>
