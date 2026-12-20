<!DOCTYPE html>
<html lang="id">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Akun Belum Terdaftar — AKSARA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="utf-8">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" integrity="sha384-XGjxtQfXaH2tnPFa9x+ruJTuLE3Aa6LhHSWRr1XeTyhezb4abCG4ccI5AkVDxqC+" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="<?php echo base_url('aset/images/logo-aksara.png'); ?>?v=1.0">
    <?php
        $guestBgFile = is_file(FCPATH . 'aset/images/hero-home-bg.webp') ? 'aset/images/hero-home-bg.webp' : 'aset/images/hero-home-bg.jpeg';
        $guestBgVer  = is_file(FCPATH . $guestBgFile) ? filemtime(FCPATH . $guestBgFile) : '1';
        $guestBgUrl  = base_url($guestBgFile) . '?v=' . $guestBgVer;
    ?>
    <link rel="preload" as="image" href="<?php echo $guestBgUrl; ?>" fetchpriority="high">

    <style>
        @view-transition {
            navigation: auto;
        }
        ::view-transition-old(root),
        ::view-transition-new(root) {
            animation-duration: 115ms;
            animation-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
        }
        @media (prefers-reduced-motion: reduce) {
            ::view-transition-group(*),
            ::view-transition-old(*),
            ::view-transition-new(*) {
                animation-duration: 0.01ms !important;
            }
        }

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
                url('<?php echo $guestBgUrl; ?>');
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
            font-family: 'Plus Jakarta Sans', sans-serif;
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
            max-width: 410px;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 34px 30px 28px;
            box-shadow: 0 24px 56px -14px rgba(13, 44, 77, 0.16), 0 0 1px rgba(13, 44, 77, 0.1);
            text-align: center;
        }
        .guest-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            max-width: 100%;
            padding: 5px 12px 5px 6px;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 999px;
            margin-bottom: 18px;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }
        .guest-chip:hover {
            background: #eef4fb;
            border-color: #93c5fd;
        }
        .guest-avatar {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
        }
        .guest-avatar-fallback {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: var(--brand-navy);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.72rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .guest-chip-email {
            font-size: 0.8rem;
            font-weight: 600;
            color: #334155;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .guest-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.28rem;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.02em;
            margin-bottom: 10px;
        }
        .guest-desc {
            font-size: 0.85rem;
            color: #475569;
            line-height: 1.6;
            margin-bottom: 24px;
        }
        .btn-google-outline {
            width: 100%;
            height: 44px;
            border-radius: 10px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: var(--text-dark);
            font-size: 0.86rem;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }
        .btn-google-outline:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            color: var(--text-dark);
        }
        .guest-back-link {
            display: inline-block;
            margin-top: 16px;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text-muted);
            text-decoration: none;
            transition: color 0.15s ease;
        }
        .guest-back-link:hover {
            color: var(--brand-navy);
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
                padding: 14px 16px 6px;
            }
            .brand-logo-link {
                gap: 10px;
                max-width: 100%;
                min-width: 0;
            }
            .brand-logo-link > div {
                min-width: 0;
            }
            .brand-logo-icon {
                width: 40px;
                height: 40px;
            }
            .brand-logo-title {
                font-size: 1.2rem;
            }
            .brand-logo-sub {
                font-size: 0.72rem;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                display: block;
            }
            .guest-card {
                padding: 24px 18px;
                border-radius: 16px;
            }
            .page-footer {
                padding: 10px 16px 14px;
                font-size: 0.74rem;
                line-height: 1.55;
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
            <button type="button" id="btnCopyGuestEmail" class="guest-chip" title="Klik untuk menyalin email" data-email="<?php echo esc($gEmail, 'attr'); ?>">
                <?php if ($gPic !== ''): ?>
                    <img src="<?php echo esc($gPic, 'attr'); ?>" alt="Foto Profil" class="guest-avatar"
                         onerror="this.classList.add('d-none'); this.nextElementSibling.classList.remove('d-none');">
                    <span class="guest-avatar-fallback d-none"><?php echo esc($gInit); ?></span>
                <?php else: ?>
                    <span class="guest-avatar-fallback"><?php echo esc($gInit); ?></span>
                <?php endif; ?>
                <span id="guestEmailText" class="guest-chip-email"><?php echo esc($gEmail); ?></span>
                <i id="guestCopyIcon" class="bi bi-copy text-secondary flex-shrink-0" style="font-size: 0.76rem;"></i>
            </button>

            <h1 class="guest-title">Akun belum terdaftar</h1>
            <p class="guest-desc">
                Hubungi Admin untuk mendaftarkan email di atas ke instansi Anda, atau masuk dengan akun lain.
            </p>

            <a href="<?php echo base_url('admin/google_login'); ?>" class="btn-google-outline">
                <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.5c-.3 1.5-1.1 2.7-2.4 3.5v2.9h3.9c2.3-2.1 3.5-5.2 3.5-8.5z"/>
                    <path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-2.9l-3.9-2.9c-1.1.7-2.5 1.2-4.1 1.2-3.1 0-5.8-2.1-6.7-5H1.3v3.1C3.3 21.4 7.3 24 12 24z"/>
                    <path fill="#FBBC05" d="M5.3 14.4c-.2-.7-.4-1.5-.4-2.4s.1-1.7.4-2.4V6.5H1.3C.5 8.2 0 10 0 12s.5 3.8 1.3 5.5l4-3.1z"/>
                    <path fill="#EA4335" d="M12 4.8c1.8 0 3.3.6 4.6 1.8l3.4-3.4C17.9 1.2 15.2 0 12 0 7.3 0 3.3 2.6 1.3 6.5l4 3.1c.9-2.9 3.6-4.8 6.7-4.8z"/>
                </svg>
                <span>Pilih akun Google lain</span>
            </a>

            <div>
                <a href="<?php echo base_url('admin/google_guest?clear=1'); ?>" class="guest-back-link">
                    Kembali ke halaman masuk
                </a>
            </div>
        </section>
    </main>

    <footer class="page-footer">
        AKSARA &copy; <?php echo date('Y'); ?>
        <a href="https://jateng.bps.go.id" target="_blank" rel="noopener noreferrer">BPS Provinsi Jawa Tengah</a>
        <span style="color: #94a3b8; margin: 0 7px;">&middot;</span>
        <a href="<?php echo base_url(); ?>">Beranda</a>
        <span style="color: #94a3b8; margin: 0 7px;">&middot;</span>
        <a href="<?php echo base_url('kebijakan-privasi'); ?>">Kebijakan Privasi</a>
    </footer>

    <script>
        (function () {
            var btn = document.getElementById('btnCopyGuestEmail');
            var emailEl = document.getElementById('guestEmailText');
            var iconEl = document.getElementById('guestCopyIcon');
            if (!btn || !emailEl) return;
            btn.addEventListener('click', function () {
                var email = (btn.getAttribute('data-email') || '').trim();
                if (!email || !navigator.clipboard) return;
                navigator.clipboard.writeText(email).then(function () {
                    emailEl.textContent = 'Email tersalin!';
                    if (iconEl) iconEl.className = 'bi bi-check-lg text-success flex-shrink-0';
                    setTimeout(function () {
                        emailEl.textContent = email;
                        if (iconEl) iconEl.className = 'bi bi-copy text-secondary flex-shrink-0';
                    }, 1600);
                });
            });
        })();
    </script>
</body>

</html>
