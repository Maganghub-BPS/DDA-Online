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
            AKSARA — BPS Provinsi Jawa Tengah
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
                        <strong>AKSARA</strong> (Akses Data Provinsi Jawa Tengah Dalam Angka) adalah sistem resmi yang dikelola oleh <strong>Badan Pusat Statistik (BPS) Provinsi Jawa Tengah</strong> untuk penghimpunan, verifikasi, dan publikasi tabel statistik Daerah Dalam Angka bersama instansi pemerintah/walidata terkait.
                    </p>

                    <h2>2. Data yang Dikumpulkan melalui Google Sign-In</h2>
                    <p>
                        Untuk akun <strong>Walidata</strong> yang masuk menggunakan layanan <em>Login dengan Google</em> (OAuth 2.0), AKSARA hanya meminta akses terhadap informasi profil dasar (scope <code>openid</code>, <code>email</code>, dan <code>profile</code>), meliputi:
                    </p>
                    <ul>
                        <li><strong>Alamat Email Google</strong> — digunakan semata-mata untuk mencocokkan akun dengan daftar Walidata terdaftar (<em>whitelist</em>) pada sistem AKSARA.</li>
                        <li><strong>ID Akun Google (<code>sub</code>)</strong> — disimpan untuk menautkan identitas akun secara aman agar mencegah penyalahgunaan akses.</li>
                        <li><strong>Nama &amp; Foto Profil Dasar</strong> — digunakan untuk menampilkan identitas pengguna di antarmuka portal pengelola data.</li>
                    </ul>
                    <p>
                        AKSARA <strong>tidak</strong> mengakses, membaca, mengubah, atau menyimpan data pribadi lain dari akun Google Anda (seperti Gmail, Google Drive, Kalender, atau Kontak).
                    </p>

                    <h2>3. Penggunaan &amp; Keamanan Data</h2>
                    <ul>
                        <li>Data identitas pengguna hanya digunakan untuk autentikasi, penentuan hak akses instansi, dan pencatatan riwayat pengisian/verifikasi tabel DDA.</li>
                        <li>AKSARA tidak melakukan pendaftaran akun otomatis; akun Google yang belum terdaftar oleh Admin BPS Provinsi Jawa Tengah tidak diberikan akses ke data internal.</li>
                        <li>Data pengguna tidak diperjualbelikan atau dibagikan kepada pihak ketiga di luar kebutuhan operasional resmi BPS Provinsi Jawa Tengah.</li>
                    </ul>

                    <h2>4. Perubahan atau Penghapusan Akun</h2>
                    <p>
                        Apabila terjadi pergantian penanggung jawab (PIC) pada instansi Walidata atau Anda ingin meminta pembaruan/penghapusan tautan akun Google, silakan hubungi Admin pengelola AKSARA di <strong>BPS Provinsi Jawa Tengah</strong> melalui alamat kantor Jl. Pahlawan No. 6, Pleburan, Kec. Semarang Selatan, Kota Semarang, Jawa Tengah 50241.
                    </p>

                    <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2" style="border-color: #e2e8f0 !important;">
                        <span class="text-muted" style="font-size: 0.8rem;">Terakhir diperbarui: 6 Desember 2026</span>
                        <a href="<?= base_url() ?>" class="btn btn-sm px-3 py-2 fw-semibold text-white" style="background: #154679; border-radius: 9px;">
                            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
