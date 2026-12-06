<!DOCTYPE html>
<html lang="id">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>AKSARA — Akun Belum Terdaftar</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="utf-8">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" integrity="sha384-XGjxtQfXaH2tnPFa9x+ruJTuLE3Aa6LhHSWRr1XeTyhezb4abCG4ccI5AkVDxqC+" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="<?php echo base_url('aset/images/logo-aksara.png'); ?>?v=1.0">

    <style>
        :root {
            --brand-navy: #154679;
            --brand-navy-dark: #0d2c4d;
            --primary-orange: #F26522;
            --text-dark: #0f172a;
            --text-muted: #64748b;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        html, body {
            min-height: 100vh;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f0f6fc;
            background-image:
                radial-gradient(ellipse at 50% 50%, rgba(255, 255, 255, 0.55) 0%, rgba(255, 255, 255, 0.2) 60%, transparent 100%),
                url('<?php echo base_url('aset/images/hero-home-bg.jpeg'); ?>');
            background-size: cover;
            background-position: center bottom;
            background-repeat: no-repeat;
            color: var(--text-dark);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .top-navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 22px 44px;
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
        .brand-logo-icon {
            width: 56px;
            height: 56px;
            object-fit: contain;
        }
        .brand-logo-title {
            font-family: 'Inter', sans-serif;
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--brand-navy);
            letter-spacing: -0.5px;
            line-height: 1.1;
            display: block;
        }
        .brand-logo-sub {
            font-size: 0.78rem;
            color: var(--text-muted);
            font-weight: 600;
            display: block;
            margin-top: 2px;
        }
        .guest-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px 20px;
        }
        .guest-card {
            width: 100%;
            max-width: 450px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1.5px solid rgba(255, 255, 255, 0.95);
            border-radius: 24px;
            padding: 34px 30px 30px;
            box-shadow: 0 24px 56px -12px rgba(13, 44, 77, 0.18), 0 0 1px rgba(13, 44, 77, 0.12);
            text-align: center;
        }
        .guest-icon-wrap {
            width: 52px;
            height: 52px;
            border-radius: 15px;
            background: rgba(21, 70, 121, 0.08);
            color: var(--brand-navy);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.45rem;
            margin-bottom: 16px;
        }
        .guest-title {
            font-family: 'Inter', sans-serif;
            font-size: 1.32rem;
            font-weight: 800;
            color: var(--brand-navy-dark);
            letter-spacing: -0.02em;
            margin-bottom: 10px;
        }
        .guest-desc {
            font-size: 0.88rem;
            color: #475569;
            line-height: 1.65;
            margin-bottom: 0;
        }
        .guest-account-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            width: 100%;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 12px 14px;
            margin: 20px 0 22px;
            text-align: left;
        }
        .guest-avatar {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            object-fit: cover;
            flex-shrink: 0;
        }
        .guest-avatar-fallback {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            background: var(--brand-navy);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .btn-copy-email {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            border-radius: 9px;
            padding: 6px 10px;
            font-size: 0.76rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            flex-shrink: 0;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }
        .btn-copy-email:hover {
            background: #eef4fb;
            border-color: #93c5fd;
            color: var(--brand-navy);
        }
        .guest-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .btn-guest-primary {
            width: 100%;
            padding: 11px 16px;
            border-radius: 11px;
            background: linear-gradient(135deg, #154679 0%, #1e5b99 100%);
            color: #ffffff;
            font-size: 0.88rem;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .btn-guest-primary:hover {
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(21, 70, 121, 0.24);
        }
        .btn-guest-secondary {
            width: 100%;
            padding: 10.5px 16px;
            border-radius: 11px;
            background: #ffffff;
            border: 1.5px solid #cbd5e1;
            color: #334155;
            font-size: 0.86rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }
        .btn-guest-secondary:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            color: #0f172a;
        }
        .page-footer {
            text-align: center;
            padding: 14px 20px;
            font-size: 0.8rem;
            color: #475569;
            font-weight: 600;
        }
        .page-footer a {
            color: var(--brand-navy-dark);
            text-decoration: none;
            font-weight: 700;
        }
        @media (max-width: 576px) {
            .top-navbar {
                padding: 16px 20px;
            }
            .guest-card {
                padding: 26px 20px;
            }
        }
    </style>
</head>

<body>
    <?php
    $gName  = (string) ($guest['name'] ?? '');
    $gEmail = (string) ($guest['email'] ?? '');
    $gPic   = (string) ($guest['picture'] ?? '');
    $gInit  = strtoupper(substr($gName !== '' ? $gName : $gEmail, 0, 1) ?: 'G');
    ?>

    <header class="top-navbar">
        <a href="<?php echo base_url(); ?>" class="brand-logo-link">
            <img src="<?php echo base_url('aset/images/logo-aksara.png'); ?>?v=1.0" alt="Logo AKSARA" class="brand-logo-icon">
            <div>
                <span class="brand-logo-title">AKSARA</span>
                <span class="brand-logo-sub">Akses Data Provinsi Jawa Tengah Dalam Angka</span>
            </div>
        </a>
    </header>

    <main class="guest-wrapper">
        <section class="guest-card">
            <div class="guest-icon-wrap" aria-hidden="true">
                <i class="bi bi-person-lock"></i>
            </div>

            <h1 class="guest-title">Akun Google Belum Terdaftar</h1>
            <p class="guest-desc">
                Akun Google Anda berhasil diverifikasi, namun belum terdaftar di sistem <strong>AKSARA</strong>. Silakan hubungi Admin untuk mendaftarkan alamat email di bawah ini agar dapat mengakses sistem.
            </p>

            <div class="guest-account-card">
                <div class="d-flex align-items-center gap-3 min-w-0">
                    <?php if ($gPic !== ''): ?>
                        <img src="<?php echo esc($gPic, 'attr'); ?>" alt="Foto Profil" class="guest-avatar"
                             onerror="this.classList.add('d-none'); this.nextElementSibling.classList.remove('d-none');">
                        <span class="guest-avatar-fallback d-none"><?php echo esc($gInit); ?></span>
                    <?php else: ?>
                        <span class="guest-avatar-fallback"><?php echo esc($gInit); ?></span>
                    <?php endif; ?>
                    <div class="min-w-0">
                        <?php if ($gName !== ''): ?>
                            <div class="fw-bold text-dark text-truncate" style="font-size: 0.9rem;"><?php echo esc($gName); ?></div>
                        <?php endif; ?>
                        <div id="guestEmailText" class="text-secondary text-truncate" style="font-size: 0.8rem;"><?php echo esc($gEmail); ?></div>
                    </div>
                </div>
                <button type="button" id="btnCopyGuestEmail" class="btn-copy-email" title="Salin alamat email">
                    <i class="bi bi-copy"></i>
                    <span>Salin</span>
                </button>
            </div>

            <div class="guest-actions">
                <a href="<?php echo base_url('admin/google_login'); ?>" class="btn-guest-primary">
                    <i class="bi bi-arrow-repeat"></i>
                    <span>Coba Akun Google Lain</span>
                </a>
                <a href="<?php echo base_url('admin/google_guest?clear=1'); ?>" class="btn-guest-secondary">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali ke Halaman Login</span>
                </a>
            </div>
        </section>
    </main>

    <footer class="page-footer">
        AKSARA &copy; <?php echo date('Y'); ?>
        <a href="https://jateng.bps.go.id" target="_blank" rel="noopener">BPS Provinsi Jawa Tengah</a>
    </footer>

    <script>
        (function () {
            var btn = document.getElementById('btnCopyGuestEmail');
            var emailEl = document.getElementById('guestEmailText');
            if (!btn || !emailEl) return;
            btn.addEventListener('click', function () {
                var text = (emailEl.textContent || '').trim();
                if (!text || !navigator.clipboard) return;
                navigator.clipboard.writeText(text).then(function () {
                    btn.innerHTML = '<i class="bi bi-check-lg text-success"></i><span>Tersalin</span>';
                    setTimeout(function () {
                        btn.innerHTML = '<i class="bi bi-copy"></i><span>Salin</span>';
                    }, 2000);
                });
            });
        })();
    </script>
</body>

</html>
