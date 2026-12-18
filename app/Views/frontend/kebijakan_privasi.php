<style>
    .privacy-hero {
        background: linear-gradient(135deg, #0d2c4d 0%, #154679 100%);
        color: #ffffff;
        padding: 48px 0 40px;
    }
    .privacy-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 32px 36px;
        box-shadow: 0 8px 28px rgba(15, 23, 42, 0.05);
    }
    .privacy-card h2 {
        font-size: 1.08rem;
        font-weight: 700;
        color: #0d2c4d;
        margin-top: 24px;
        margin-bottom: 8px;
    }
    .privacy-card h2:first-child {
        margin-top: 0;
    }
    .privacy-card p,
    .privacy-card li {
        font-size: 0.92rem;
        color: #475569;
        line-height: 1.7;
    }
    @media (max-width: 576px) {
        .privacy-card {
            padding: 22px 20px;
        }
    }
</style>

<section class="privacy-hero">
    <div class="container">
        <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(255,255,255,0.14); font-weight: 600; font-size: 0.78rem;">
            AKSARA – BPS Provinsi Jawa Tengah
        </span>
        <h1 class="fw-bold mb-2" style="font-size: clamp(1.6rem, 3vw, 2.2rem); letter-spacing: -0.02em;">
            Kebijakan Privasi
        </h1>
        <p class="mb-0" style="color: rgba(255,255,255,0.82); font-size: 0.94rem; max-width: 680px;">
            Penjelasan mengenai pengumpulan, penggunaan, dan perlindungan data pengguna pada portal Akses Data Provinsi Jawa Tengah Dalam Angka (AKSARA).
        </p>
    </div>
</section>

<section class="py-5" style="background: #f8fafc;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="privacy-card">
                    <h2>1. Tentang AKSARA</h2>
                    <p>
                        <strong>AKSARA</strong> (Akses Data Provinsi Jawa Tengah Dalam Angka) di alamat resmi <a href="https://aksara.jateng.pro" class="fw-semibold text-decoration-none" style="color: #154679;">https://aksara.jateng.pro</a> adalah sistem resmi yang dikelola oleh <strong>Badan Pusat Statistik (BPS) Provinsi Jawa Tengah</strong> untuk penghimpunan, verifikasi, dan publikasi tabel statistik Provinsi Jawa Tengah Dalam Angka bersama instansi pemerintah/walidata terkait.
                    </p>

                    <h2>2. Data yang Dikumpulkan melalui Google Sign-In</h2>
                    <p>
                        Untuk akun <strong>Walidata</strong> yang masuk menggunakan layanan <em>Login dengan Google</em> (OAuth 2.0), AKSARA hanya meminta akses terhadap informasi profil dasar (scope <code>openid</code>, <code>email</code>, dan <code>profile</code>), meliputi:
                    </p>
                    <ul>
                        <li><strong>Alamat Email Google</strong> – digunakan semata-mata untuk mencocokkan akun dengan daftar Walidata terdaftar (<em>whitelist</em>) pada sistem AKSARA.</li>
                        <li><strong>ID Akun Google (<code>sub</code>)</strong> – disimpan untuk menautkan identitas akun secara aman agar mencegah penyalahgunaan akses.</li>
                        <li><strong>Nama &amp; Foto Profil Dasar</strong> – digunakan untuk menampilkan identitas pengguna di antarmuka portal pengelola data.</li>
                    </ul>
                    <p>
                        AKSARA <strong>tidak</strong> mengakses, membaca, mengubah, atau menyimpan data pribadi lain dari akun Google Anda (seperti Gmail, Google Drive, Kalender, atau Kontak). Penggunaan informasi yang diterima dari Google API mematuhi <em>Google API Services User Data Policy</em>, termasuk ketentuan <em>Limited Use</em>.
                    </p>

                    <h2>3. Penggunaan, Penyimpanan, &amp; Keamanan Data</h2>
                    <ul>
                        <li>Data identitas pengguna hanya digunakan untuk autentikasi, penentuan hak akses instansi, dan pencatatan riwayat pengisian/verifikasi tabel DDA.</li>
                        <li>AKSARA tidak melakukan pendaftaran akun otomatis; akun Google yang belum terdaftar oleh Admin BPS Provinsi Jawa Tengah tidak diberikan akses ke data internal.</li>
                        <li>Data akun disimpan selama pengguna masih aktif sebagai penanggung jawab (PIC) Walidata instansi dan dihapus atau dinonaktifkan apabila sudah tidak bertugas atau atas permintaan resmi.</li>
                        <li>Data pengguna tidak diperjualbelikan atau dibagikan kepada pihak ketiga di luar kebutuhan operasional resmi BPS Provinsi Jawa Tengah.</li>
                    </ul>

                    <h2>4. Pencabutan Akses, Perubahan, atau Penghapusan Akun</h2>
                    <p>
                        Anda dapat mencabut izin akses AKSARA terhadap akun Google Anda kapan saja melalui halaman <a href="https://myaccount.google.com/permissions" target="_blank" rel="noopener noreferrer" style="color: #154679;">Pengaturan Keamanan Akun Google</a>. Apabila terjadi pergantian penanggung jawab (PIC) pada instansi Walidata atau Anda ingin meminta pembaruan/penghapusan data tautan akun Google, silakan hubungi Admin pengelola AKSARA di <strong>BPS Provinsi Jawa Tengah</strong> melalui:
                    </p>
                    <ul>
                        <li><strong>Email resmi:</strong> <a href="mailto:jateng@bps.go.id" style="color: #154679;">jateng@bps.go.id</a></li>
                        <li><strong>Telepon:</strong> (024) 8412802 / 8412804</li>
                        <li><strong>Alamat kantor:</strong> Jl. Pahlawan No. 6, Pleburan, Kec. Semarang Selatan, Kota Semarang, Jawa Tengah 50241</li>
                    </ul>

                    <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2" style="border-color: #e2e8f0 !important;">
                        <span class="text-muted" style="font-size: 0.8rem;">Terakhir diperbarui: 18 Desember 2026</span>
                        <a href="<?= base_url() ?>" class="btn btn-sm px-3 py-2 fw-semibold text-white" style="background: #154679; border-radius: 9px;">
                            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
