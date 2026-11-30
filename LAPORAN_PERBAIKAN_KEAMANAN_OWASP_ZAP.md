# Laporan Perbaikan Keamanan Aplikasi DDA Online (AKSARA) — Uji OWASP ZAP

- **Aplikasi:** DDA Online / AKSARA (CodeIgniter 4)
- **Repositori / Commit:** `origin/main` — Commit `7b21c73` (`security: harden CI4 app and fix OWASP ZAP findings (public & admin)`)
- **Tanggal Laporan:** 27 November 2026
- **Tujuan:** Persiapan rilis subdomain `*.bps.go.id` sesuai arahan uji keamanan OWASP ZAP (Mas Hanief)
- **Sumber Verifikasi Terbaru:** `2026-11-27-ZAP-Report-AKSARA-ADMIN.html` (scan target lokal `http://127.0.0.1:8081`, cakupan publik & admin)

---

## 1. Ringkasan Eksekutif

Perbaikan keamanan (hardening) pada aplikasi **DDA Online (AKSARA)** telah selesai dilakukan di sisi kode aplikasi, konfigurasi framework CodeIgniter 4, proteksi direktori web server (`.htaccess`), serta pembaruan pustaka JavaScript sisi klien (49 berkas terdampak pada commit `7b21c73`, tanpa mengubah `.env` sehingga aman untuk deployment server aaPanel AlmaLinux).

Berdasarkan hasil pemindaian terbaru **OWASP ZAP** (`2026-11-27-ZAP-Report-AKSARA-ADMIN.html`) pada target `http://127.0.0.1:8081`:
- **Temuan High:** **0**
- **Vulnerable JS Library:** **0** (jQuery diperbarui ke `3.7.1`, jQuery UI ke `1.14.1`)
- **Absence of Anti-CSRF Tokens:** **0** (seluruh 24 form POST admin + form login & AJAX dilindungi token `csrf_token`)
- **Validasi Sintaks (`php -l`) & Uji Live Browser (`http://127.0.0.1:8081/`):** **0 error**

---

## 2. Perbandingan Sebelum vs Sesudah Perbaikan

| Aspek / Kategori Temuan | Kondisi Sebelum Perbaikan | Perbaikan yang Diterapkan (`7b21c73`) | Kondisi Sesudah (ZAP 27 Nov 2026) |
| :--- | :--- | :--- | :--- |
| **Temuan Risiko Tinggi (High)** | Terdapat celah/risiko tinggi pada validasi input, upload, dan proteksi endpoint | Hardening controller, validasi upload MIME & ekstensi, RBAC route `mail/*`, hapus `Web_model.php` & token hardcoded | **0 High** (0.0%) |
| **Vulnerable JS Library** | Menggunakan `jQuery v2.0.3` dan `jQuery UI v1.10.3` | Upgrade ke `jQuery v3.7.1` dan `jQuery UI v1.14.1` (`public/aset/js/`) | **0 temuan** |
| **Absence of Anti-CSRF Tokens** | Form POST pada panel admin belum menyertakan token CSRF CI4 | Penyeragaman `tokenName = 'csrf_token'` di `app/Config/Security.php` dan penambahan token CSRF di **24 form POST admin** serta halaman login | **0 temuan** |
| **Missing Security Headers & Server Leakage** | Header pelindung belum lengkap; `X-Powered-By` berpotensi terekspos | Penambahan `app/Filters/SecurityHeadersFilter.php` (CSP, `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, `Permissions-Policy`, `X-Permitted-Cross-Domain-Policies: none`), serta penghapusan `X-Powered-By` di `public/index.php` & `public/.htaccess` | **Teratasi** (Header aktif di seluruh respons, termasuk 404 & redirect) |
| **Proteksi Direktori Upload & File Sensitif** | Direktori `public/upload` dan file konfigurasi/backup belum dibatasi secara eksplisit | Penambahan `public/upload/.htaccess` (`Options -Indexes -ExecCGI`, `php_flag engine off`, blokir eksekusi `.php/.phtml/.phar/.sh/dll.`) dan blokir `.env`, `.bak`, `.sql`, `.log`, `composer.*` di `public/.htaccess` | **Teratasi** |
| **Cookie & Transport Security (HTTPS)** | Flag `Secure` cookie dan HSTS belum otomatis menyesuaikan protokol HTTPS | `app/Config/Cookie.php` otomatis mengaktifkan `$secure = true` saat HTTPS; `SecurityHeadersFilter` otomatis mengirim `Strict-Transport-Security` (`max-age=31536000; includeSubDomains`) saat HTTPS | **Aktif otomatis di HTTPS** (pada scan lokal HTTP `127.0.0.1:8081` tercatat wajar sebagai *Low: HSTS Not Set*) |
| **Validasi Input, URL & Kebocoran Trace** | Parameter `id_api`, `table_id`, `view_sheet`, dan query pencarian kurang ketat; stack trace berpotensi memuat kredensial | Validasi regex `id_api`, validasi numerik `table_id`, whitelist `https://docs.google.com/spreadsheets/` di `Home.php`, sanitasi input pencarian, serta masking `$sensitiveDataInTrace` di `app/Config/Exceptions.php` | **Teratasi** |

---

## 3. Rincian Hasil Pemindaian ZAP Terbaru (`http://127.0.0.1:8081`)

Berdasarkan `2026-11-27-ZAP-Report-AKSARA-ADMIN.html` (ringkasan *Alert Counts by Site and Risk* khusus target aplikasi `http://127.0.0.1:8081`):

- **High:** `0`
- **Medium:** `3` jenis alert pada `http://127.0.0.1:8081` *(total 4 pada laporan gabungan termasuk 1 temuan pada situs eksternal `https://fonts.googleapis.com`)*:
  1. `CSP: script-src unsafe-inline` — diperlukan sementara karena beberapa script inline pada view legacy/admin.
  2. `CSP: style-src unsafe-inline` — diperlukan sementara karena style inline pada komponen UI/template.
  3. `Sub Resource Integrity Attribute Missing` — pemuatan aset CDN eksternal (`cdn.jsdelivr.net`, `cdnjs.cloudflare.com`, dll.).
  *(Catatan: `Cross-Domain Misconfiguration` pada laporan berasal dari resource eksternal pihak ketiga.)*
- **Low:** `1` jenis alert utama pada `http://127.0.0.1:8081` (*total 4 pada laporan gabungan*):
  1. `Strict-Transport-Security Header Not Set` — muncul karena pemindaian dilakukan di lingkungan lokal **HTTP** (`http://127.0.0.1:8081`). Di server produksi **HTTPS** (`*.bps.go.id`), header HSTS otomatis dikirim oleh `SecurityHeadersFilter.php`.
  *(Temuan Low lain pada laporan gabungan seperti `Server Leaks Version Information` berasal dari host eksternal `clientservices.googleapis.com`, serta `X-Content-Type-Options` / `Timestamp Disclosure` pada aset/cache tertentu.)*
- **Informational:** `7` jenis alert pada `http://127.0.0.1:8081` (antara lain *Authentication Request Identified*, *Session Management Response Identified*, *Modern Web Application*, *Information Disclosure - Suspicious Comments*, *GET for POST*, *Retrieved from Cache*, *User Agent Fuzzer*).

---

## 4. Daftar Perubahan Utama (49 Berkas pada Commit `7b21c73`)

1. **Konfigurasi & Filter Keamanan:**
   - `app/Filters/SecurityHeadersFilter.php` *(baru)*
   - `app/Config/Filters.php` (registrasi `secheaders` global & perluasan `rbac` ke `mail`, `mail/*`)
   - `app/Config/Security.php` (`$tokenName = 'csrf_token'`)
   - `app/Config/Cookie.php` (auto-`Secure` pada HTTPS)
   - `app/Config/Exceptions.php` (masking variabel sensitif pada trace)
2. **Proteksi Web Server & Entry Point:**
   - `public/.htaccess`, `public/upload/.htaccess` *(baru)*, `public/index.php`
3. **Controller & Model:**
   - `app/Controllers/Home.php`, `app/Controllers/Admin.php`, `app/Controllers/BaseController.php`, `app/Controllers/Mail.php`
   - Penghapusan `app/Models/Web_model.php`
4. **View Admin & Frontend (CSRF Token & Sanitasi):**
   - 24 berkas form/view admin (`app/Views/admin/*.php`) dan 5 berkas frontend (`app/Views/frontend/*.php`)
5. **Pembaruan Pustaka JavaScript:**
   - `public/aset/js/jquery.min.js` (`v3.7.1`)
   - `public/aset/js/jquery/jquery-ui.js` & `jquery-ui.css` (`v1.14.1`)

---

## 5. Pemindaian Penuh Terautentikasi Terbaru (`30 November 2026`)

Berdasarkan pemindaian penuh terautentikasi (*Manual Explore* Superadmin + *Spider* + *AJAX Spider* + *Active Scan*) menggunakan **OWASP ZAP 2.17.0** pada `30 November 2026` (`2026-11-30-ZAP-Report-127.0.0.1.html`, cakupan **3.041 endpoint** publik & admin):

### A. Verifikasi & Penanganan Temuan High (`SQL Injection` — 2 Instance, *False Positive*)
1. **`GET /admin/ajax_preview_dimensi` (`param=id_baris`, `attack=2-2`):**
   - **Klarifikasi:** *False Positive*. Kode sudah memakai `(int)` casting dan Query Builder (`->where('id', $id_baris)`). Karena PHP mengonversi `(int) "2-2"` menjadi `2`, responsnya identik dengan `id_baris=2` sehingga memicu heuristik SQLi ZAP.
   - **Hardening Tambahan:** Ditambahkan validasi ketat `/^\d+$/` untuk `id_karakteristik`, `id_baris`, `id_periode`, whitelist `tipe_periode`, dan regex `tingkat_kolom` di `Admin::ajax_preview_dimensi()` (mengembalikan HTTP `400 Bad Request` jika tidak valid).
2. **`POST /index.php/admin/do_login` (`param=u`, `attack=ZAP AND 1=1 --`):**
   - **Klarifikasi:** *False Positive*. Query login sudah menggunakan *parameterized binding* (`WHERE username = ? AND password = ?`); perbedaan respons dipicu oleh *rate limiter* (`$throttler->check(..., 5, MINUTE)`).
   - **Hardening Tambahan:** Ditambahkan validasi format username (`/^[a-zA-Z0-9._@-]+$/`, maks. 100 karakter) dan validasi tahun anggaran (`^\d{4}$`) sebelum throttler dan query database di `Admin::do_login()` (mengembalikan HTTP `400 Bad Request`). Seluruh **109 akun** di `t_admin` telah diverifikasi lolos format ini.

### B. Penanganan Temuan High Eksternal (`Vulnerable JS Library` — `CVE-2026-27212`)
- **Temuan ZAP:** `https://cdn.jsdelivr.net/npm/swiper@10.3.1/swiper-bundle.min.js` (dimuat oleh `app/Views/frontend/home.php`) terdeteksi rentan terhadap `CVE-2026-27212` (*Prototype Pollution*).
- **Perbaikan:** Versi `swiper` pada `app/Views/frontend/home.php` telah diperbarui ke **`swiper@12.1.2`** (versi patched resmi) lengkap dengan hash SRI `integrity="sha384-..."` yang baru untuk CSS dan JS.

### C. Klarifikasi Temuan Medium (4 Jenis) & Low (2 Jenis)
- **Medium (`CSP: script-src unsafe-inline`, `CSP: style-src unsafe-inline`):** Kebutuhan teknis sementara untuk script/style inline pada view legacy & admin (sudah dimitigasi dengan token CSRF, proteksi input/output, `X-Content-Type-Options: nosniff`, dan `X-Frame-Options: SAMEORIGIN`).
- **Medium (`Sub Resource Integrity Attribute Missing`):** Pemuatan library CDN eksternal (`cdn.jsdelivr.net`, `cdnjs.cloudflare.com`, dll.).
- **Medium (`Content Security Policy (CSP) Header Not Set`) & Low (`X-Content-Type-Options Header Missing`):** Muncul pada aset/direktori statis (`/aset/...`, `/upload/`) karena server dev lokal `php spark serve` tidak memproses `public/.htaccess` maupun `SecurityHeadersFilter.php`. Pada `public/.htaccess` telah ditambahkan fallback `Header always setifempty Content-Security-Policy` dan `Header always setifempty X-Frame-Options "SAMEORIGIN"` untuk server produksi Apache.
- **Low (`Timestamp Disclosure - Unix`):** *False Positive* pada konstanta/komentar internal pustaka `exceljs.min.js` dan `xlsx.full.min.js`.

### D. Verifikasi RBAC, Anti-IDOR, dan Duplikat URL `/index.php/...`
- **Duplikat `/index.php/...` vs tanpa `index.php`:** Terverifikasi aman; `app/Filters/RbacFilter.php` memotong awalan `index.php/` sebelum memeriksa permission, dan `Filters.php` menerapkan `rbac`, `csrf`, serta `secheaders` secara konsisten pada kedua bentuk URL.
- **Anti-IDOR Endpoint Ber-ID:** Akses `master_tabel` dilindungi `can('master_tabel')`, `generator_tabel()` dikunci oleh `isAdminBps()`, dan `view_tabel_dinamis()` memverifikasi kepemilikan instansi lewat `canManageTable($tabel)`.

---

## 6. Catatan Tindak Lanjut (Tahap Berikutnya / OTS)

- **Integrasi Akses SSO BPS:** Dicatat sebagai agenda tugas berikutnya (OTS/tahap lanjutan) setelah rilis awal atau sesuai jadwal integrasi autentikasi internal BPS. Jalur login reguler (`do_login()`) tetap kompatibel untuk akun Walidata/OPD maupun NIP/email pegawai BPS.
- **Perapihan Link `/index.php/` (Non-Keamanan):** Penyeragaman penulisan URL di view/controller agar tidak memakai `index.php/` dijadwalkan sebagai task terpisah.
- **Pengecekan Pasca-Deploy di Server Produksi (`*.bps.go.id`):** Pastikan modul `mod_headers` dan `mod_rewrite` Apache aktif serta akses HTTPS berjalan normal sehingga header `Strict-Transport-Security`, CSP statis, dan flag cookie `Secure` aktif otomatis.
