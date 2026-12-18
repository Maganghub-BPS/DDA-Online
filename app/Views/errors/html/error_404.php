<?php
$homeUrl   = function_exists('base_url') ? base_url('/') : '/';
$searchUrl = function_exists('base_url') ? base_url('search') : '/search';
$logoUrl   = function_exists('base_url') ? base_url('aset/images/logo-aksara.png') . '?v=1.0' : '/aset/images/logo-aksara.png?v=1.0';
$escFn     = static fn(string $v): string => function_exists('esc') ? esc($v) : htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$rawMsg    = isset($message) ? trim((string) $message) : '';
$isCustomTableMsg = ($rawMsg === 'Tabel data tidak ditemukan.');
$heading   = $isCustomTableMsg ? 'Tabel data tidak ditemukan' : 'Halaman tidak ditemukan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - <?= $escFn($heading) ?> | AKSARA Jawa Tengah</title>
    <link rel="icon" type="image/png" href="<?= $escFn($logoUrl) ?>">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            min-height: 100vh;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(180deg, #f8fafc 0%, #eef5fc 100%);
            color: #0f172a;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 24px 20px 20px;
            -webkit-font-smoothing: antialiased;
        }
        .topbar {
            max-width: 1120px;
            width: 100%;
            margin: 0 auto;
            display: flex;
            align-items: center;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .brand-logo {
            width: 40px;
            height: 40px;
            object-fit: contain;
            flex-shrink: 0;
        }
        .brand-name {
            font-size: 1.2rem;
            font-weight: 800;
            color: #154679;
            line-height: 1.1;
            letter-spacing: -0.3px;
        }
        .brand-sub {
            font-size: 0.74rem;
            color: #64748b;
            font-weight: 500;
            margin-top: 2px;
        }
        .card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 40px 32px;
            max-width: 480px;
            width: 100%;
            margin: 32px auto;
            text-align: center;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.06);
        }
        .code-pill {
            display: inline-block;
            font-size: 0.78rem;
            font-weight: 700;
            color: #154679;
            background: #eef5fc;
            border: 1px solid #d2e4f7;
            padding: 4px 12px;
            border-radius: 999px;
            margin-bottom: 14px;
            letter-spacing: 0.4px;
        }
        h1 {
            font-size: 1.45rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 10px;
            letter-spacing: -0.3px;
            line-height: 1.3;
        }
        .desc {
            font-size: 0.92rem;
            color: #475569;
            line-height: 1.65;
            margin-bottom: 24px;
        }
        .dev-detail {
            font-size: 0.78rem;
            color: #64748b;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px 12px;
            margin-bottom: 20px;
            word-break: break-word;
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        }
        .btn-row {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 0.88rem;
            font-weight: 600;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }
        .btn-primary {
            background: #154679;
            color: #ffffff;
            border: 1px solid #154679;
        }
        .btn-primary:hover {
            background: #0f355c;
            border-color: #0f355c;
        }
        .btn-outline {
            background: #ffffff;
            color: #154679;
            border: 1px solid #cbd5e1;
        }
        .btn-outline:hover {
            border-color: #154679;
            background: #f8fafc;
        }
        .footer {
            text-align: center;
            font-size: 0.78rem;
            color: #64748b;
        }
        @media (max-width: 480px) {
            .card {
                padding: 30px 20px;
            }
            .btn-row {
                flex-direction: column;
            }
            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <a href="<?= $escFn($homeUrl) ?>" class="brand">
            <img src="<?= $escFn($logoUrl) ?>" alt="Logo AKSARA" class="brand-logo">
            <div>
                <div class="brand-name">AKSARA</div>
                <div class="brand-sub">Akses Data Provinsi Jawa Tengah Dalam Angka</div>
            </div>
        </a>
    </header>

    <main class="card">
        <span class="code-pill">ERROR 404</span>
        <h1><?= $escFn($heading) ?></h1>
        <p class="desc">
            Tabel atau halaman yang Anda tuju mungkin sudah dipindahkan, belum dipublikasikan, atau alamat tautannya keliru.
        </p>
        <?php if (defined('ENVIRONMENT') && ENVIRONMENT !== 'production' && $rawMsg !== '' && !$isCustomTableMsg) : ?>
            <div class="dev-detail"><?= nl2br($escFn($rawMsg)) ?></div>
        <?php endif; ?>
        <div class="btn-row">
            <a href="<?= $escFn($homeUrl) ?>" class="btn btn-primary">Kembali ke Beranda</a>
            <a href="<?= $escFn($searchUrl) ?>" class="btn btn-outline">Jelajah Data</a>
        </div>
    </main>

    <footer class="footer">
        AKSARA &copy; <?= date('Y') ?> BPS Provinsi Jawa Tengah
    </footer>
</body>
</html>
