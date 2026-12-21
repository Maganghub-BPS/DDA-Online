<?php
$opd_list = $opd_list ?? [];
$cat_counts = [
    'all'      => count($opd_list),
    'opd'      => 0,
    'vertikal' => 0,
    'bps'      => 0,
];
foreach ($opd_list as $opd_item) {
    $slug = getInstansiCategorySlug($opd_item->id_unitkerja ?? '', $opd_item->unitkerja_ind ?? '');
    if (isset($cat_counts[$slug])) {
        $cat_counts[$slug]++;
    }
}
$heroSearchBg = is_file(FCPATH . 'aset/images/hero-search-bg.webp')
    ? base_url('aset/images/hero-search-bg.webp') . '?v=' . filemtime(FCPATH . 'aset/images/hero-search-bg.webp')
    : base_url('aset/images/hero-search-bg.jpeg');
?>
<style>
    .instansi-hero {
        position: relative;
        min-height: 65vh;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        padding: 140px 15px 105px;
        text-align: center;
        background-color: #eaf3fb;
        background-image: url('<?= $heroSearchBg ?>');
        background-size: 100% 100%;
        background-position: center bottom;
        background-repeat: no-repeat;
        border-bottom: none;
    }
    @media (max-width: 991px) {
        .instansi-hero {
            background-size: cover;
            background-position: center bottom;
        }
    }

    .instansi-hero-inner {
        position: relative;
        z-index: 2;
        max-width: 920px;
        width: 100%;
        margin: 0 auto;
    }

    .instansi-hero h1 {
        font-size: clamp(2.1rem, 3.8vw, 3rem);
        font-weight: 800;
        color: #0d2c4d;
        letter-spacing: -0.04em;
        line-height: 1.15;
        margin-bottom: 12px;
    }

    .hero-orange-gradient {
        background: linear-gradient(135deg, #F26522 0%, #D65518 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .instansi-hero p {
        font-size: 1.15rem;
        color: #334155;
        line-height: 1.65;
        max-width: 820px;
        margin: 0 auto 36px;
        font-weight: 500;
    }

    .inst-search-bar {
        max-width: 560px;
        margin: 0 auto;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 999px;
        padding: 6px 10px 6px 18px;
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .inst-search-bar:focus-within {
        border-color: var(--bps-blue);
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.12);
    }

    .inst-search-bar > i {
        color: #64748b;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .inst-search-bar input {
        border: none;
        outline: none;
        background: transparent;
        flex: 1;
        min-width: 0;
        font-size: 0.94rem;
        font-weight: 500;
        color: #0f172a;
        padding: 6px 0;
    }

    .inst-search-bar input::placeholder {
        color: #94a3b8;
    }

    .inst-clear-btn {
        border: none;
        background: #f1f5f9;
        color: #475569;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: none;
        align-items: center;
        justify-content: center;
        font-size: 0.78rem;
        cursor: pointer;
        flex-shrink: 0;
    }

    .inst-clear-btn:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    .instansi-directory-body {
        padding: 32px 0 64px;
        background: #f8fafc;
    }

    .inst-filter-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 22px;
        border-bottom: 1px solid #e2e8f0;
    }

    .inst-cat-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }

    .inst-cat-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 2px;
        border: none;
        border-bottom: 2px solid transparent;
        margin-bottom: -1px;
        background: transparent;
        color: #64748b;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        transition: color 0.15s ease, border-color 0.15s ease;
    }

    .inst-cat-pill:hover {
        color: #0f172a;
    }

    .inst-cat-pill.active {
        color: var(--bps-blue);
        font-weight: 700;
        border-bottom-color: var(--bps-orange);
    }

    .inst-cat-pill .cnt {
        font-size: 0.82rem;
        font-weight: 600;
        color: #64748b;
        font-variant-numeric: tabular-nums;
    }

    .inst-cat-pill.active .cnt {
        color: #d95516;
    }

    .inst-result-count {
        font-size: 0.84rem;
        color: #64748b;
        font-weight: 500;
        padding-bottom: 8px;
    }

    .inst-dir-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }

    .inst-dir-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 16px;
        display: flex;
        align-items: center;
        gap: 13px;
        text-decoration: none;
        color: #0f172a;
        transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
    }

    .inst-dir-card:hover {
        transform: translateY(-2px);
        border-color: #94a3b8;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
        color: #0f172a;
    }

    .inst-dir-logo {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: #eef5ff;
        color: var(--bps-blue);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
        overflow: hidden;
    }

    .inst-dir-logo.has-logo {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 6px;
    }

    .inst-dir-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .inst-dir-info {
        flex: 1;
        min-width: 0;
    }

    .inst-dir-name {
        font-size: 0.9rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.35;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-bottom: 4px;
        transition: color 0.15s ease;
    }

    .inst-dir-card:hover .inst-dir-name {
        color: var(--bps-blue);
    }

    .inst-dir-meta {
        font-size: 0.8rem;
        color: #64748b;
        font-weight: 500;
    }

    .inst-dir-arrow {
        color: #94a3b8;
        font-size: 0.85rem;
        flex-shrink: 0;
        transition: transform 0.15s ease, color 0.15s ease;
    }

    .inst-dir-card:hover .inst-dir-arrow {
        color: var(--bps-blue);
        transform: translateX(2px);
    }

    @media (max-width: 991.98px) {
        .inst-dir-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .instansi-hero {
            min-height: auto;
            padding: 92px 14px 22px;
            text-align: left;
        }
        .instansi-hero h1 {
            font-size: 1.65rem;
            margin-bottom: 6px;
        }
        .instansi-hero p {
            font-size: 0.88rem;
            line-height: 1.4;
            margin: 0 0 14px;
        }
        .inst-search-bar {
            max-width: 100%;
            border-radius: 14px;
            padding: 0 10px 0 14px;
            height: 46px;
        }
        .inst-search-bar input {
            font-size: 16px;
            padding: 0;
        }
        .instansi-directory-body {
            padding: 14px 0 42px;
        }
        .inst-filter-toolbar {
            flex-direction: column;
            align-items: stretch;
            gap: 8px;
            margin-bottom: 12px;
            border-bottom: none;
        }
        .inst-cat-pills {
            flex-wrap: nowrap;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            gap: 18px;
            border-bottom: 1px solid #e2e8f0;
        }
        .inst-cat-pills::-webkit-scrollbar {
            display: none;
        }
        .inst-cat-pill {
            white-space: nowrap;
            flex-shrink: 0;
            font-size: 0.86rem;
            padding: 8px 2px 10px;
        }
        .inst-result-count {
            font-size: 0.8rem;
            padding-bottom: 0;
        }
        .inst-dir-grid {
            gap: 9px;
        }
        .inst-dir-card {
            padding: 12px 13px;
            gap: 12px;
            border-radius: 13px;
            transition: transform 0.12s ease, background-color 0.12s ease, border-color 0.12s ease;
        }
        .inst-dir-card:active {
            transform: scale(0.99);
            background-color: #f8fafc;
            border-color: #cbd5e1;
        }
        .inst-dir-logo {
            width: 42px;
            height: 42px;
            border-radius: 11px;
        }
        .inst-dir-name {
            font-size: 0.88rem;
        }
        .inst-dir-meta {
            font-size: 0.79rem;
            font-variant-numeric: tabular-nums;
        }
    }

    @media (max-width: 575.98px) {
        .inst-dir-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class="instansi-hero">
    <div class="instansi-hero-inner">
        <h1>Direktori <span class="hero-orange-gradient">Instansi</span></h1>
        <p>Telusuri tabel statistik resmi dari OPD, Instansi Vertikal, dan Tim Kerja BPS Jawa Tengah.</p>
        <div class="inst-search-bar">
            <i class="bi bi-search"></i>
            <input type="text" id="instDirSearch" placeholder="Cari nama instansi atau dinas..." autocomplete="off">
            <button type="button" id="instDirClear" class="inst-clear-btn" aria-label="Hapus pencarian">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    </div>
</section>

<section class="instansi-directory-body">
    <div class="container">
        <div class="inst-filter-toolbar">
            <div class="inst-cat-pills" role="tablist" aria-label="Filter kategori instansi">
                <button type="button" class="inst-cat-pill active" data-filter="all">
                    <span>Semua</span>
                    <span class="cnt"><?= $cat_counts['all'] ?></span>
                </button>
                <button type="button" class="inst-cat-pill" data-filter="opd">
                    <span>OPD</span>
                    <span class="cnt"><?= $cat_counts['opd'] ?></span>
                </button>
                <button type="button" class="inst-cat-pill" data-filter="vertikal">
                    <span>Instansi Vertikal</span>
                    <span class="cnt"><?= $cat_counts['vertikal'] ?></span>
                </button>
                <button type="button" class="inst-cat-pill" data-filter="bps">
                    <span>BPS</span>
                    <span class="cnt"><?= $cat_counts['bps'] ?></span>
                </button>
            </div>
            <div class="inst-result-count" id="instDirCount">
                Menampilkan <?= count($opd_list) ?> instansi
            </div>
        </div>

        <?php if (!empty($opd_list)): ?>
            <div class="inst-dir-grid" id="instDirGrid">
                <?php foreach ($opd_list as $index => $opd):
                    $meta = getOpdDirectoryMeta($opd->unitkerja_ind, $index, $opd->id_unitkerja ?? '');
                    $displayName = formatInstansiName($opd->unitkerja_ind, $opd->id_unitkerja ?? '');
                    $logoFile = getOpdLogoFile($opd->id_unitkerja ?? '', $meta['catSlug']);
                    $searchText = strtolower($displayName . ' ' . $opd->unitkerja_ind);
                ?>
                    <a href="<?= base_url('jelajah?opd_search=' . urlencode($opd->unitkerja_ind)) ?>"
                       class="inst-dir-card inst-dir-item"
                       data-category="<?= esc($meta['catSlug']) ?>"
                       data-name="<?= esc($searchText) ?>"
                       title="<?= esc($displayName) ?>">
                        <div class="inst-dir-logo <?= $logoFile !== '' ? 'has-logo' : '' ?>">
                            <?php if ($logoFile !== ''): ?>
                                <img src="<?= base_url('aset/images/instansi/' . $logoFile) ?>?v=1.0"
                                     alt="Logo <?= esc($displayName) ?>"
                                     width="34"
                                     height="34"
                                     loading="lazy">
                            <?php else: ?>
                                <i class="<?= esc($meta['icon']) ?>"></i>
                            <?php endif; ?>
                        </div>
                        <div class="inst-dir-info">
                            <div class="inst-dir-name"><?= esc($displayName) ?></div>
                            <div class="inst-dir-meta"><?= (int)$opd->total_tabel ?> Tabel Data</div>
                        </div>
                        <i class="bi bi-chevron-right inst-dir-arrow"></i>
                    </a>
                <?php endforeach; ?>
            </div>

            <div id="instDirEmpty" class="text-center py-5 bg-white rounded-4 border mt-3" style="display: none;">
                <i class="bi bi-search fs-3 text-muted mb-2 d-block"></i>
                <p class="text-muted mb-0 fw-semibold">Tidak ditemukan instansi yang cocok dengan kata kunci atau kategori tersebut.</p>
            </div>
        <?php else: ?>
            <div class="text-center text-muted py-5 bg-white rounded-4 border">Belum ada data Instansi yang dipublikasikan.</div>
        <?php endif; ?>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var items = Array.from(document.querySelectorAll('.inst-dir-item'));
    var pills = document.querySelectorAll('.inst-cat-pill');
    var searchInput = document.getElementById('instDirSearch');
    var clearBtn = document.getElementById('instDirClear');
    var countEl = document.getElementById('instDirCount');
    var emptyEl = document.getElementById('instDirEmpty');

    var activeCat = 'all';
    var query = '';

    function applyFilter() {
        var visible = 0;
        items.forEach(function(item) {
            var cat = item.getAttribute('data-category');
            var name = item.getAttribute('data-name') || '';
            var matchCat = (activeCat === 'all' || cat === activeCat);
            var matchQ = (query === '' || name.indexOf(query) !== -1);
            if (matchCat && matchQ) {
                item.style.display = 'flex';
                visible++;
            } else {
                item.style.display = 'none';
            }
        });

        if (countEl) {
            countEl.textContent = 'Menampilkan ' + visible + ' instansi';
        }
        if (emptyEl) {
            emptyEl.style.display = visible === 0 ? 'block' : 'none';
        }
    }

    pills.forEach(function(btn) {
        btn.addEventListener('click', function() {
            pills.forEach(function(b) { b.classList.remove('active'); });
            this.classList.add('active');
            activeCat = this.getAttribute('data-filter') || 'all';
            applyFilter();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            query = this.value.trim().toLowerCase();
            if (clearBtn) {
                clearBtn.style.display = query !== '' ? 'inline-flex' : 'none';
            }
            applyFilter();
        });
    }

    if (clearBtn && searchInput) {
        clearBtn.addEventListener('click', function() {
            searchInput.value = '';
            query = '';
            this.style.display = 'none';
            applyFilter();
            searchInput.focus();
        });
    }
});
</script>
