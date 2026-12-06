<?php

namespace App\Libraries;

/**
 * Layanan autentikasi Google OAuth 2.0 / OIDC untuk akun Walidata AKSARA.
 * Menggunakan cURL murni tanpa dependensi tambahan, dengan proteksi state CSRF
 * dan verifikasi email_verified sebelum pencocokan whitelist di tabel t_admin.
 */
class GoogleAuthService
{
    private array $config;

    public function __construct()
    {
        $redirectUri = trim((string) env('GOOGLE_REDIRECT_URI', ''));
        if ($redirectUri === '' && function_exists('base_url')) {
            $redirectUri = base_url('admin/google_callback');
        }

        $this->config = [
            'client_id'     => trim((string) env('GOOGLE_CLIENT_ID', '')),
            'client_secret' => trim((string) env('GOOGLE_CLIENT_SECRET', '')),
            'redirect_uri'  => $redirectUri,
            'ssl_verify'    => filter_var(env('GOOGLE_SSL_VERIFY', 'true'), FILTER_VALIDATE_BOOLEAN),
        ];
    }

    public function getConfig(): array
    {
        return $this->config;
    }

    public function isConfigured(): bool
    {
        return $this->config['client_id'] !== ''
            && $this->config['client_secret'] !== ''
            && $this->config['redirect_uri'] !== '';
    }

    /**
     * Buat state acak anti-CSRF, simpan di session beserta pilihan tahun DDA,
     * lalu kembalikan URL otorisasi Google OAuth 2.0.
     */
    public function createAuthRequest($session = null, string $ta = ''): string
    {
        $session = $session ?? \Config\Services::session();
        $state = bin2hex(random_bytes(32));

        $session->set([
            'google_oauth_state'      => $state,
            'google_oauth_created_at' => time(),
            'google_oauth_ta'         => preg_match('/^\d{4}$/', $ta) ? $ta : date('Y'),
        ]);

        $params = [
            'client_id'     => $this->config['client_id'],
            'redirect_uri'  => $this->config['redirect_uri'],
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'state'         => $state,
            'prompt'        => 'select_account',
            'access_type'   => 'online',
        ];

        return 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
    }

    /**
     * Tukar authorization code dari Google dengan access_token.
     */
    public function exchangeCode(string $code): array
    {
        $body = http_build_query([
            'code'          => $code,
            'client_id'     => $this->config['client_id'],
            'client_secret' => $this->config['client_secret'],
            'redirect_uri'  => $this->config['redirect_uri'],
            'grant_type'    => 'authorization_code',
        ]);

        $res = $this->httpRequest('POST', 'https://oauth2.googleapis.com/token', [
            'Content-Type: application/x-www-form-urlencoded',
            'Accept: application/json',
        ], $body, 12);

        if ($res['body'] === false || $res['http_code'] !== 200) {
            log_message('warning', 'Google OAuth token exchange failed (HTTP {code})', ['code' => $res['http_code']]);
            return ['ok' => false, 'code' => 'token_failed'];
        }

        $decoded = json_decode($res['body'], true);
        if (!is_array($decoded) || empty($decoded['access_token'])) {
            return ['ok' => false, 'code' => 'token_failed'];
        }

        return [
            'ok'           => true,
            'access_token' => (string) $decoded['access_token'],
        ];
    }

    /**
     * Ambil profil dasar user Google (sub, email, email_verified, name, picture).
     */
    public function fetchUserInfo(string $accessToken): array
    {
        $res = $this->httpRequest('GET', 'https://openidconnect.googleapis.com/v1/userinfo', [
            'Authorization: Bearer ' . $accessToken,
            'Accept: application/json',
        ], null, 12);

        if ($res['body'] === false || $res['http_code'] !== 200) {
            log_message('warning', 'Google OAuth userinfo failed (HTTP {code})', ['code' => $res['http_code']]);
            return ['ok' => false, 'code' => 'userinfo_failed'];
        }

        $decoded = json_decode($res['body'], true);
        if (!is_array($decoded) || empty($decoded['sub'])) {
            return ['ok' => false, 'code' => 'userinfo_failed'];
        }

        return [
            'ok'   => true,
            'user' => $decoded,
        ];
    }

    public static function getErrorMessage(?string $errorCode): string
    {
        $map = [
            'google_disabled'     => 'Login Google saat ini sedang dinonaktifkan oleh Super Admin.',
            'not_configured'      => 'Konfigurasi Google OAuth belum lengkap di server. Hubungi Super Admin.',
            'cancelled'           => 'Proses login Google dibatalkan.',
            'invalid_state'       => 'Sesi autentikasi Google tidak valid atau kedaluwarsa. Silakan coba lagi.',
            'token_failed'        => 'Gagal memverifikasi sesi login ke server Google. Silakan coba lagi.',
            'userinfo_failed'     => 'Gagal mengambil informasi profil akun Google Anda.',
            'unverified_email'    => 'Email pada akun Google Anda belum terverifikasi.',
            'not_registered'      => 'Akun Google Anda belum terdaftar di AKSARA. Hubungi Admin BPS Provinsi Jawa Tengah.',
            'bps_account_blocked' => 'Akun pegawai BPS (@bps.go.id) wajib masuk menggunakan SSO BPS.',
            'duplicate_email'     => 'Email Google ini terdaftar pada lebih dari satu akun. Hubungi Admin BPS untuk merapikan data akun.',
            'account_inactive'    => 'Akun Anda sedang dinonaktifkan. Hubungi Admin BPS Provinsi Jawa Tengah.',
            'google_mismatch'     => 'Identitas akun Google tidak sesuai dengan akun yang tertaut. Hubungi Admin BPS.',
        ];

        return $map[(string) $errorCode] ?? '';
    }

    private function httpRequest(string $method, string $url, array $headers = [], ?string $body = null, int $timeout = 10): array
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, min(8, $timeout));
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $this->config['ssl_verify']);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, $this->config['ssl_verify'] ? 2 : 0);

        if (strtoupper($method) === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body ?? '');
        }
        if (!empty($headers)) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        }

        $response = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        return [
            'body'      => $response,
            'http_code' => $httpCode,
            'error'     => $curlErr,
        ];
    }
}
