<?php
$heroSearchBg = is_file(FCPATH . 'aset/images/hero-search-bg.webp')
    ? base_url('aset/images/hero-search-bg.webp') . '?v=' . filemtime(FCPATH . 'aset/images/hero-search-bg.webp')
    : base_url('aset/images/hero-search-bg.jpeg');
?>
<style>
    .privacy-hero {
        position: relative;
        min-height: 46vh;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        padding: 132px 20px 88px;
        text-align: center;
        background-color: #eaf3fb;
        background-image: url('<?= $heroSearchBg ?>');
        background-size: 100% 100%;
        background-position: center bottom;
        background-repeat: no-repeat;
        border-bottom: none;
    }
    @media (max-width: 991px) {
        .privacy-hero {
            min-height: auto;
            padding: 112px 16px 64px;
            background-size: cover;
            background-position: center bottom;
        }
    }
    .privacy-hero-inner {
        position: relative;
        z-index: 2;
        max-width: 780px;
        margin: 0 auto;
    }
    .privacy-hero h1 {
        font-size: clamp(2.1rem, 3.8vw, 3rem);
        font-weight: 800;
        letter-spacing: -0.03em;
        line-height: 1.15;
        margin: 0 0 12px;
        color: #0d2c4d;
        text-wrap: balance;
    }
    .privacy-hero h1 span {
        background: linear-gradient(135deg, #F26522 0%, #D65518 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .privacy-hero p {
        font-size: 1rem;
        color: #334155;
        line-height: 1.65;
        margin: 0 auto 14px;
        max-width: 640px;
        font-weight: 500;
    }
    .privacy-updated {
        font-size: 0.82rem;
        color: #475569;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-weight: 500;
    }

    .privacy-wrap {
        padding: 40px 0 64px;
        display: grid;
        grid-template-columns: 240px 1fr;
        gap: 36px;
        align-items: start;
    }
    .privacy-toc {
        position: sticky;
        top: 100px;
        padding: 4px 0;
    }
    .privacy-toc-title {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        margin: 0 0 12px 12px;
    }
    .privacy-toc-list {
        display: flex;
        flex-direction: column;
        border-left: 2px solid #e2e8f0;
    }
    .privacy-toc-list a {
        padding: 8px 14px;
        font-size: 0.84rem;
        font-weight: 500;
        color: #475569;
        text-decoration: none;
        border-left: 2px solid transparent;
        margin-left: -2px;
        line-height: 1.4;
        transition: color 0.15s ease, border-color 0.15s ease;
    }
    .privacy-toc-list a:hover {
        color: #0d2c4d;
    }
    .privacy-toc-list a.active {
        color: #154679;
        font-weight: 600;
        border-left-color: #154679;
    }

    .privacy-doc {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 36px 40px;
        box-shadow: 0 4px 20px -12px rgba(15, 23, 42, 0.08);
    }
    .privacy-section {
        scroll-margin-top: 104px;
        padding-bottom: 28px;
        margin-bottom: 28px;
        border-bottom: 1px solid #f1f5f9;
    }
    .privacy-section:last-of-type {
        padding-bottom: 0;
        margin-bottom: 0;
        border-bottom: 0;
    }
    .privacy-section h2 {
        font-size: 1.16rem;
        font-weight: 700;
        color: #0d2c4d;
        margin: 0 0 12px;
        letter-spacing: -0.015em;
        display: flex;
        align-items: baseline;
        gap: 8px;
    }
    .privacy-num {
        color: #154679;
        font-variant-numeric: tabular-nums;
        font-weight: 800;
    }
    .privacy-section p {
        font-size: 0.94rem;
        color: #334155;
        line-height: 1.75;
        margin: 0 0 12px;
    }
    .privacy-section p:last-child {
        margin-bottom: 0;
    }
    .privacy-section ul {
        margin: 8px 0 14px;
        padding-left: 20px;
    }
    .privacy-section li {
        font-size: 0.93rem;
        color: #334155;
        line-height: 1.7;
        margin-bottom: 6px;
    }
    .privacy-section a {
        color: #154679;
        font-weight: 600;
        text-decoration: none;
    }
    .privacy-section a:hover {
        text-decoration: underline;
    }
    .privacy-section code {
        background: #f1f5f9;
        color: #0d2c4d;
        padding: 1px 6px;
        border-radius: 5px;
        font-size: 0.85em;
    }

    .privacy-callout {
        margin-top: 14px;
        padding: 14px 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 3px solid #154679;
        border-radius: 8px;
        font-size: 0.88rem;
        color: #334155;
        line-height: 1.65;
    }

    .privacy-contact-grid {
        margin-top: 14px;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }
    .privacy-contact-item {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 13px 15px;
        background: #f8fafc;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        text-decoration: none;
        color: inherit;
        transition: border-color 0.15s ease;
    }
    a.privacy-contact-item:hover {
        border-color: #154679;
        text-decoration: none;
    }
    .privacy-contact-item i {
        color: #154679;
        font-size: 1rem;
        margin-top: 2px;
        flex-shrink: 0;
    }
    .privacy-contact-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #64748b;
        display: block;
        margin-bottom: 2px;
    }
    .privacy-contact-val {
        font-size: 0.86rem;
        font-weight: 600;
        color: #0f172a;
        line-height: 1.4;
    }
    .privacy-contact-item.span-2 {
        grid-column: span 2;
    }

    .privacy-doc-footer {
        margin-top: 28px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }
    .btn-privacy-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 18px;
        border-radius: 999px;
        background: #154679;
        color: #ffffff !important;
        font-size: 0.86rem;
        font-weight: 600;
        text-decoration: none !important;
        transition: background 0.15s ease;
    }
    .btn-privacy-back:hover {
        background: #0d2c4d;
    }

    @media (max-width: 900px) {
        .privacy-wrap {
            grid-template-columns: 1fr;
            gap: 20px;
            padding: 24px 0 48px;
        }
        .privacy-toc {
            position: static;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 16px;
        }
        .privacy-toc-title {
            margin: 0 0 8px 0;
        }
        .privacy-toc-list {
            border-left: 0;
            flex-direction: row;
            flex-wrap: wrap;
            gap: 6px;
        }
        .privacy-toc-list a {
            border-left: 0;
            margin-left: 0;
            padding: 5px 10px;
            border-radius: 8px;
            background: #f8fafc;
            font-size: 0.8rem;
        }
        .privacy-toc-list a.active {
            background: #eff6ff;
            color: #154679;
        }
        .privacy-doc {
            padding: 24px 20px;
        }
        .privacy-contact-grid {
            grid-template-columns: 1fr;
        }
        .privacy-contact-item.span-2 {
            grid-column: span 1;
        }
    }

    @media (max-width: 767.98px) {
        .privacy-hero {
            padding: 92px 14px 52px;
            text-align: left;
        }
        .privacy-hero h1 {
            font-size: 1.65rem;
            margin-bottom: 6px;
        }
        .privacy-hero p {
            font-size: 0.88rem;
            line-height: 1.48;
            margin: 0 0 12px;
        }
        .privacy-updated {
            font-size: 0.78rem;
            background: rgba(255, 255, 255, 0.88);
            color: #334155;
            padding: 4px 10px;
            border-radius: 999px;
            border: 1px solid rgba(203, 213, 225, 0.75);
        }
        .privacy-wrap {
            grid-template-columns: minmax(0, 1fr);
            gap: 14px;
            padding: 0 0 36px;
        }
        .privacy-toc {
            position: sticky;
            top: 64px;
            z-index: 15;
            min-width: 0;
            max-width: 100%;
            margin: 0 -12px;
            border-radius: 0;
            border-left: 0;
            border-right: 0;
            border-top: 0;
            background: rgba(248, 250, 252, 0.96);
            backdrop-filter: blur(8px);
            padding: 10px 12px;
            overflow: hidden;
        }
        .privacy-toc-title {
            display: none;
        }
        .privacy-toc-list {
            flex-wrap: nowrap;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            gap: 8px;
            max-width: 100%;
        }
        .privacy-toc-list::-webkit-scrollbar {
            display: none;
        }
        .privacy-toc-list a {
            white-space: nowrap;
            flex-shrink: 0;
            padding: 6px 12px;
            border-radius: 999px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            font-size: 0.78rem;
            font-weight: 600;
        }
        .privacy-toc-list a.active {
            background: #eff6ff;
            border-color: rgba(21, 70, 121, 0.28);
            color: #154679;
        }
        .privacy-doc {
            min-width: 0;
            max-width: 100%;
            padding: 20px 16px;
            border-radius: 14px;
        }
        .privacy-section {
            scroll-margin-top: 126px;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .privacy-section h2 {
            font-size: 1.04rem;
        }
        .privacy-section p,
        .privacy-section li {
            font-size: 0.9rem;
            line-height: 1.66;
            overflow-wrap: anywhere;
        }
        .privacy-doc-footer {
            flex-direction: column;
            align-items: stretch;
            text-align: center;
            gap: 10px;
            margin-top: 22px;
            padding-top: 16px;
        }
        .btn-privacy-back {
            width: 100%;
            min-height: 44px;
            justify-content: center;
            border-radius: 12px;
        }
    }
</style>

<section class="privacy-hero">
    <div class="privacy-hero-inner">
        <h1>Kebijakan <span>Privasi</span></h1>
        <p>Penjelasan mengenai pengumpulan, penggunaan, dan perlindungan data pengguna pada portal Akses Data Provinsi Jawa Tengah Dalam Angka (AKSARA).</p>
        <div class="privacy-updated">
            <i class="bi bi-clock-history" aria-hidden="true"></i>
            <span>Terakhir diperbarui: 18 Desember 2026</span>
        </div>
    </div>
</section>

<section style="background: #f8fafc;">
    <div class="container">
        <div class="privacy-wrap">
            <aside class="privacy-toc" aria-label="Daftar isi kebijakan privasi">
                <p class="privacy-toc-title">Daftar Isi</p>
                <nav class="privacy-toc-list">
                    <a href="#priv-1" class="active">1. Tentang AKSARA</a>
                    <a href="#priv-2">2. Data Google Sign-In</a>
                    <a href="#priv-3">3. Penggunaan &amp; Keamanan</a>
                    <a href="#priv-4">4. Pencabutan &amp; Kontak</a>
                </nav>
            </aside>

            <article class="privacy-doc">
                <section id="priv-1" class="privacy-section">
                    <h2><span class="privacy-num">1.</span> Tentang AKSARA</h2>
                    <p>
                        <strong>AKSARA</strong> (Akses Data Provinsi Jawa Tengah Dalam Angka) di alamat resmi <a href="https://aksara.jateng.pro">https://aksara.jateng.pro</a> adalah sistem resmi yang dikelola oleh <strong>Badan Pusat Statistik (BPS) Provinsi Jawa Tengah</strong> untuk penghimpunan, verifikasi, dan publikasi tabel statistik Provinsi Jawa Tengah Dalam Angka bersama instansi pemerintah dan walidata terkait.
                    </p>
                </section>

                <section id="priv-2" class="privacy-section">
                    <h2><span class="privacy-num">2.</span> Data yang Dikumpulkan melalui Google Sign-In</h2>
                    <p>
                        Untuk akun <strong>Walidata</strong> yang masuk menggunakan layanan <em>Login dengan Google</em> (OAuth 2.0), AKSARA hanya meminta informasi profil dasar (scope <code>openid</code>, <code>email</code>, dan <code>profile</code>), meliputi:
                    </p>
                    <ul>
                        <li><strong>Alamat Email Google:</strong> digunakan untuk mencocokkan akun dengan daftar Walidata terdaftar (<em>whitelist</em>) pada sistem AKSARA.</li>
                        <li><strong>ID Akun Google (<code>sub</code>):</strong> disimpan untuk menautkan identitas akun secara aman agar mencegah penyalahgunaan akses.</li>
                        <li><strong>Nama &amp; Foto Profil Dasar:</strong> digunakan untuk menampilkan identitas pengguna di antarmuka portal pengelola data.</li>
                    </ul>
                    <div class="privacy-callout">
                        AKSARA <strong>tidak</strong> mengakses, membaca, mengubah, atau menyimpan data pribadi lain dari akun Google Anda (seperti Gmail, Google Drive, Kalender, atau Kontak). Penggunaan informasi yang diterima dari Google API mematuhi <em>Google API Services User Data Policy</em>, termasuk ketentuan <em>Limited Use</em>.
                    </div>
                </section>

                <section id="priv-3" class="privacy-section">
                    <h2><span class="privacy-num">3.</span> Penggunaan, Penyimpanan, &amp; Keamanan Data</h2>
                    <ul>
                        <li>Data identitas pengguna hanya digunakan untuk autentikasi, penentuan hak akses instansi, dan pencatatan riwayat pengisian atau verifikasi tabel DDA.</li>
                        <li>AKSARA tidak melakukan pendaftaran akun otomatis; akun Google yang belum terdaftar oleh Admin BPS Provinsi Jawa Tengah tidak diberikan akses ke data internal.</li>
                        <li>Data akun disimpan selama pengguna aktif sebagai penanggung jawab (PIC) Walidata instansi dan dihapus atau dinonaktifkan apabila sudah tidak bertugas atau atas permintaan resmi.</li>
                        <li>Data pengguna tidak diperjualbelikan atau dibagikan kepada pihak ketiga di luar kebutuhan operasional resmi BPS Provinsi Jawa Tengah.</li>
                    </ul>
                </section>

                <section id="priv-4" class="privacy-section">
                    <h2><span class="privacy-num">4.</span> Pencabutan Akses, Perubahan, atau Penghapusan Akun</h2>
                    <p>
                        Anda dapat mencabut izin akses AKSARA terhadap akun Google Anda kapan saja melalui halaman <a href="https://myaccount.google.com/permissions" target="_blank" rel="noopener noreferrer">Pengaturan Keamanan Akun Google</a>. Apabila terjadi pergantian PIC pada instansi Walidata atau Anda ingin meminta pembaruan/penghapusan data tautan akun Google, silakan hubungi Admin pengelola AKSARA di <strong>BPS Provinsi Jawa Tengah</strong>:
                    </p>
                    <div class="privacy-contact-grid">
                        <a href="mailto:jateng@bps.go.id" class="privacy-contact-item">
                            <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                            <div>
                                <span class="privacy-contact-label">Email Resmi</span>
                                <span class="privacy-contact-val">jateng@bps.go.id</span>
                            </div>
                        </a>
                        <a href="tel:0248412802" class="privacy-contact-item">
                            <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                            <div>
                                <span class="privacy-contact-label">Telepon</span>
                                <span class="privacy-contact-val">(024) 8412802 / 8412804</span>
                            </div>
                        </a>
                        <div class="privacy-contact-item span-2">
                            <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                            <div>
                                <span class="privacy-contact-label">Alamat Kantor</span>
                                <span class="privacy-contact-val">Jl. Pahlawan No. 6, Pleburan, Kec. Semarang Selatan, Kota Semarang, Jawa Tengah 50241</span>
                            </div>
                        </div>
                    </div>
                </section>

                <div class="privacy-doc-footer">
                    <span style="font-size: 0.82rem; color: #64748b;">Badan Pusat Statistik Provinsi Jawa Tengah</span>
                    <a href="<?= base_url() ?>" class="btn-privacy-back">
                        <i class="bi bi-arrow-left" aria-hidden="true"></i>
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>
            </article>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var links = document.querySelectorAll('.privacy-toc-list a');
    var sections = document.querySelectorAll('.privacy-section');
    if (links.length && sections.length && 'IntersectionObserver' in window) {
        var obs = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    var id = '#' + entry.target.id;
                    links.forEach(function(a) {
                        a.classList.toggle('active', a.getAttribute('href') === id);
                    });
                }
            });
        }, { rootMargin: '-20% 0px -65% 0px' });
        sections.forEach(function(sec) { obs.observe(sec); });
    }
});
</script>
