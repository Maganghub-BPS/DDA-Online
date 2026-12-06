<?php

namespace App\Libraries;

/**
 * Layanan Integrasi Single Sign-On (SSO) BPS untuk DDA Online (AKSARA).
 *
 * Mendukung dua metode SSO:
 * 1. SSO Baru (accounts.bps.go.id) via OpenID Connect Authorization Code + PKCE S256 + state.
 * 2. SSO Lama (jateng.web.bps.go.id/apiconnect) via REST API autentikasi pegawai.
 */
class BpsSsoService
{
    private array $config;

    public function __construct(?array $config = null)
    {
        $this->config = $config ?? self::loadConfig();
    }

    /**
     * Muat konfigurasi SSO dari environment variables (.env).
     */
    public static function loadConfig(): array
    {
        $scopes = trim((string) env('SSO_SCOPES', 'openid profile email'));
        if ($scopes === '') {
            $scopes = 'openid profile email';
        }

        return [
            'enabled'                  => self::envBool('SSO_ENABLED', false),
            'allow_local_login'        => self::envBool('SSO_ALLOW_LOCAL_LOGIN', true),
            'keycloak_url'             => rtrim((string) env('SSO_KEYCLOAK_URL', 'https://accounts.bps.go.id'), '/'),
            'realm'                    => trim((string) env('SSO_REALM', 'pegawai'), '/'),
            'client_id'                => trim((string) env('SSO_CLIENT_ID', '')),
            'client_secret'            => (string) env('SSO_CLIENT_SECRET', ''),
            'redirect_uri'             => trim((string) env('SSO_REDIRECT_URI', '')),
            'post_logout_redirect_uri' => trim((string) env('SSO_POST_LOGOUT_REDIRECT_URI', '')),
            'scopes'                   => $scopes,
            'allowed_satker_code'      => trim((string) env('SSO_ALLOWED_SATKER_CODE', '')),
            'apiconnect_url'           => trim((string) env('SSO_APICONNECT_URL', 'https://jateng.web.bps.go.id/apiconnect/login')),
            'apiconnect_key'           => (string) env('SSO_APICONNECT_KEY', ''),
            'apiconnect_origin'        => trim((string) env('SSO_APICONNECT_ORIGIN', 'http://localhost:3000')),
        ];
    }

    /**
     * Ambil array konfigurasi aktif.
     */
    public function getConfig(): array
    {
        return $this->config;
    }

    /**
     * Cek apakah SSO Baru (OIDC accounts.bps.go.id) aktif dan lengkap.
     */
    public function isOidcConfigured(): bool
    {
        return !empty($this->config['enabled'])
            && $this->config['keycloak_url'] !== ''
            && $this->config['realm'] !== ''
            && $this->config['client_id'] !== ''
            && $this->config['client_secret'] !== ''
            && $this->config['redirect_uri'] !== '';
    }

    /**
     * Cek apakah SSO Lama (API Connect BPS Jateng) terkonfigurasi.
     */
    public function isApiConnectConfigured(): bool
    {
        return !empty($this->config['apiconnect_url']) && !empty($this->config['apiconnect_key']);
    }

    /**
     * Baca status sakelar metode login dari tabel `t_app_settings`.
     */
    public function getLoginMethods($db): array
    {
        $defaults = [
            'sso_baru' => true,
            'sso_lama' => true,
            'google'   => true,
            'local'    => true,
        ];
        try {
            $row = $db->table('t_app_settings')
                ->select('setting_value')
                ->where('setting_key', 'login_method')
                ->get()
                ->getRow();

            if (!$row || empty($row->setting_value)) {
                return $defaults;
            }

            $decoded = json_decode((string) $row->setting_value, true);
            if (!is_array($decoded)) {
                return $defaults;
            }

            return [
                'sso_baru' => array_key_exists('sso_baru', $decoded) ? (bool) $decoded['sso_baru'] : true,
                'sso_lama' => array_key_exists('sso_lama', $decoded) ? (bool) $decoded['sso_lama'] : true,
                'google'   => array_key_exists('google', $decoded) ? (bool) $decoded['google'] : true,
                'local'    => array_key_exists('local', $decoded) ? (bool) $decoded['local'] : true,
            ];
        } catch (\Throwable $e) {
            return $defaults;
        }
    }

    /**
     * Simpan status sakelar metode login ke tabel `t_app_settings`.
     */
    public function setLoginMethods($db, bool $ssoBaru, bool $ssoLama, bool $google = true, bool $local = true): bool
    {
        $payload = json_encode([
            'sso_baru' => $ssoBaru,
            'sso_lama' => $ssoLama,
            'google'   => $google,
            'local'    => $local,
        ]);

        $sql = 'INSERT INTO t_app_settings (setting_key, setting_value) VALUES (?, ?)
                ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)';

        return (bool) $db->query($sql, ['login_method', $payload]);
    }

    /**
     * Resolusi endpoint OIDC melalui discovery dengan cache session 1 jam dan fallback standar Keycloak.
     */
    public function resolveEndpoints($session = null): array
    {
        $session = $session ?? \Config\Services::session();
        $baseRealmUrl = $this->config['keycloak_url'] . '/realms/' . rawurlencode($this->config['realm']);
        $fallback = [
            'authorization_endpoint' => $baseRealmUrl . '/protocol/openid-connect/auth',
            'token_endpoint'         => $baseRealmUrl . '/protocol/openid-connect/token',
            'userinfo_endpoint'      => $baseRealmUrl . '/protocol/openid-connect/userinfo',
            'end_session_endpoint'   => $baseRealmUrl . '/protocol/openid-connect/logout',
        ];

        $cache = $session->get('sso_discovery_cache');
        if (
            is_array($cache)
            && isset($cache[$baseRealmUrl])
            && is_array($cache[$baseRealmUrl])
            && (time() - (int) ($cache[$baseRealmUrl]['fetched_at'] ?? 0)) < 3600
        ) {
            return $cache[$baseRealmUrl]['endpoints'];
        }

        $res = $this->httpRequest('GET', $baseRealmUrl . '/.well-known/openid-configuration', ['Accept: application/json'], null, 5);
        if ($res['http_code'] === 200 && $res['body'] !== false) {
            $decoded = json_decode($res['body'], true);
            if (is_array($decoded) && !empty($decoded['authorization_endpoint']) && !empty($decoded['token_endpoint'])) {
                $resolved = [
                    'authorization_endpoint' => (string) $decoded['authorization_endpoint'],
                    'token_endpoint'         => (string) $decoded['token_endpoint'],
                    'userinfo_endpoint'      => (string) ($decoded['userinfo_endpoint'] ?? $fallback['userinfo_endpoint']),
                    'end_session_endpoint'   => (string) ($decoded['end_session_endpoint'] ?? $fallback['end_session_endpoint']),
                ];
                $cache = is_array($cache) ? $cache : [];
                $cache[$baseRealmUrl] = [
                    'fetched_at' => time(),
                    'endpoints'  => $resolved,
                ];
                $session->set('sso_discovery_cache', $cache);
                return $resolved;
            }
        }

        return $fallback;
    }

    /**
     * Buat state acak + PKCE S256 verifier/challenge, simpan di session, dan kembalikan URL authorize.
     */
    public function createAuthRequest($session = null): string
    {
        $session = $session ?? \Config\Services::session();
        $state = bin2hex(random_bytes(32));
        $codeVerifier = self::base64UrlEncode(random_bytes(64));
        $codeChallenge = self::base64UrlEncode(hash('sha256', $codeVerifier, true));

        $session->set([
            'sso_state'         => $state,
            'sso_code_verifier' => $codeVerifier,
            'sso_created_at'    => time(),
        ]);

        $endpoints = $this->resolveEndpoints($session);
        $params = [
            'response_type'         => 'code',
            'client_id'             => $this->config['client_id'],
            'redirect_uri'          => $this->config['redirect_uri'],
            'scope'                 => $this->config['scopes'],
            'state'                 => $state,
            'code_challenge'        => $codeChallenge,
            'code_challenge_method' => 'S256',
        ];

        $separator = (strpos($endpoints['authorization_endpoint'], '?') === false) ? '?' : '&';
        return $endpoints['authorization_endpoint'] . $separator . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
    }

    /**
     * Tukar authorization code + PKCE verifier di token endpoint Keycloak.
     */
    public function exchangeCode(string $code, string $codeVerifier, $session = null): array
    {
        $endpoints = $this->resolveEndpoints($session);
        $postFields = http_build_query([
            'grant_type'    => 'authorization_code',
            'client_id'     => $this->config['client_id'],
            'client_secret' => $this->config['client_secret'],
            'code'          => $code,
            'redirect_uri'  => $this->config['redirect_uri'],
            'code_verifier' => $codeVerifier,
        ], '', '&', PHP_QUERY_RFC3986);

        $res = $this->httpRequest('POST', $endpoints['token_endpoint'], [
            'Content-Type: application/x-www-form-urlencoded',
            'Accept: application/json',
        ], $postFields, 15);

        if ($res['body'] === false || $res['http_code'] !== 200) {
            log_message('warning', 'SSO token exchange failed (HTTP {code})', ['code' => $res['http_code']]);
            return ['ok' => false, 'error' => 'token_failed'];
        }

        $decoded = json_decode($res['body'], true);
        if (!is_array($decoded) || empty($decoded['access_token'])) {
            log_message('warning', 'SSO token response missing access_token');
            return ['ok' => false, 'error' => 'token_failed'];
        }

        return [
            'ok'            => true,
            'access_token'  => (string) $decoded['access_token'],
            'id_token'      => isset($decoded['id_token']) ? (string) $decoded['id_token'] : null,
            'refresh_token' => isset($decoded['refresh_token']) ? (string) $decoded['refresh_token'] : null,
        ];
    }

    /**
     * Ambil profil pengguna terautentikasi dari endpoint OIDC userinfo.
     */
    public function fetchUserInfo(string $accessToken, $session = null): array
    {
        $endpoints = $this->resolveEndpoints($session);
        $res = $this->httpRequest('GET', $endpoints['userinfo_endpoint'], [
            'Authorization: Bearer ' . $accessToken,
            'Accept: application/json',
        ], null, 15);

        if ($res['body'] === false || $res['http_code'] !== 200) {
            log_message('warning', 'SSO userinfo fetch failed (HTTP {code})', ['code' => $res['http_code']]);
            return ['ok' => false, 'error' => 'userinfo_failed'];
        }

        $decoded = json_decode($res['body'], true);
        if (!is_array($decoded)) {
            log_message('warning', 'SSO userinfo response invalid JSON');
            return ['ok' => false, 'error' => 'userinfo_failed'];
        }

        return ['ok' => true, 'user' => $decoded];
    }

    /**
     * Bangun URL RP-initiated logout Keycloak.
     */
    public function buildLogoutUrl(?string $idToken, $session = null): ?string
    {
        if ($this->config['keycloak_url'] === '' || $this->config['realm'] === '') {
            return null;
        }

        $endpoints = $this->resolveEndpoints($session);
        $logoutBase = $endpoints['end_session_endpoint'];
        $params = [];

        if ($this->config['post_logout_redirect_uri'] !== '') {
            $params['post_logout_redirect_uri'] = $this->config['post_logout_redirect_uri'];
        }
        if ($idToken !== null && $idToken !== '') {
            $params['id_token_hint'] = $idToken;
        } elseif ($this->config['client_id'] !== '') {
            $params['client_id'] = $this->config['client_id'];
        }

        if (empty($params)) {
            return $logoutBase;
        }

        $separator = (strpos($logoutBase, '?') === false) ? '?' : '&';
        return $logoutBase . $separator . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
    }

    /**
     * Autentikasi username & password ke API Connect BPS Jateng (SSO Lama).
     */
    public function apiConnectLogin(string $username, string $password): array
    {
        if (!$this->isApiConnectConfigured() || !function_exists('curl_init')) {
            return ['ok' => false, 'code' => 'service_unavailable'];
        }

        $payload = json_encode([
            'username' => $username,
            'password' => $password,
        ]);

        $origin = ($this->config['apiconnect_origin'] !== '')
            ? $this->config['apiconnect_origin']
            : 'http://localhost:3000';

        $res = $this->httpRequest('POST', $this->config['apiconnect_url'], [
            'Content-Type: application/json',
            'Accept: application/json',
            'x-api-key: ' . $this->config['apiconnect_key'],
            'Origin: ' . $origin,
        ], $payload, 15);

        if ($res['body'] === false || $res['http_code'] === 0) {
            log_message('warning', 'SSO apiconnect unavailable (HTTP {code})', ['code' => $res['http_code']]);
            return ['ok' => false, 'code' => 'service_unavailable'];
        }

        $decoded = json_decode($res['body'], true);
        $detail = (is_array($decoded) && isset($decoded['detail']) && is_string($decoded['detail']))
            ? $decoded['detail']
            : '';

        if (
            in_array($res['http_code'], [400, 401], true)
            || stripos($detail, 'Incorrect username or password') !== false
            || stripos($detail, '401:') !== false
        ) {
            return ['ok' => false, 'code' => 'invalid_credentials'];
        }

        if ($res['http_code'] === 403) {
            if (stripos($detail, 'Domain') !== false) {
                return ['ok' => false, 'code' => 'domain_mismatch'];
            }
            return ['ok' => false, 'code' => 'invalid_credentials'];
        }

        if ($res['http_code'] >= 500 || $res['http_code'] !== 200 || !is_array($decoded)) {
            log_message('warning', 'SSO apiconnect unexpected response (HTTP {code})', ['code' => $res['http_code']]);
            return ['ok' => false, 'code' => 'service_unavailable'];
        }

        if (isset($decoded['status']) && $decoded['status'] === 'error') {
            return ['ok' => false, 'code' => 'invalid_credentials'];
        }

        $userData = (isset($decoded['data']) && is_array($decoded['data'])) ? $decoded['data'] : $decoded;
        if (empty($userData)) {
            return ['ok' => false, 'code' => 'invalid_credentials'];
        }

        return ['ok' => true, 'user' => $userData];
    }

    /**
     * Ambil access token service account (Client Credentials Grant) untuk REST API Data Pegawai.
     */
    public function getServiceAccountToken($session = null): ?string
    {
        if ($this->config['keycloak_url'] === '' || $this->config['client_id'] === '' || $this->config['client_secret'] === '') {
            return null;
        }

        $session = $session ?? \Config\Services::session();
        $cached = $session->get('sso_service_token_cache');
        if (is_array($cached) && !empty($cached['token']) && (int) ($cached['expires_at'] ?? 0) > time()) {
            return (string) $cached['token'];
        }

        $tokenEndpoint = $this->config['keycloak_url'] . '/realms/pegawai/protocol/openid-connect/token';
        $basic = base64_encode($this->config['client_id'] . ':' . $this->config['client_secret']);

        $res = $this->httpRequest('POST', $tokenEndpoint, [
            'Content-Type: application/x-www-form-urlencoded',
            'Authorization: Basic ' . $basic,
            'Accept: application/json',
        ], 'grant_type=client_credentials', 10);

        if ($res['body'] === false || $res['http_code'] !== 200) {
            log_message('warning', 'SSO service token failed (HTTP {code})', ['code' => $res['http_code']]);
            return null;
        }

        $decoded = json_decode($res['body'], true);
        if (!is_array($decoded) || empty($decoded['access_token'])) {
            return null;
        }

        $ttl = isset($decoded['expires_in']) ? max(15, (int) $decoded['expires_in'] - 30) : 60;
        $session->set('sso_service_token_cache', [
            'token'      => (string) $decoded['access_token'],
            'expires_at' => time() + $ttl,
        ]);

        return (string) $decoded['access_token'];
    }

    /**
     * Cari data pegawai BPS melalui REST API Data Pegawai (username, email, NIP lama 9 digit, atau NIP baru 18 digit).
     */
    public function searchPegawai(string $query, $session = null, string $searchBy = 'auto'): array
    {
        $query = trim($query);
        if ($query === '') {
            return ['status' => 'not_found', 'message' => 'Kata kunci pencarian kosong.'];
        }

        $searchBy = strtolower(trim($searchBy));
        $baseApi = $this->config['keycloak_url'] . '/realms/pegawai/api';
        if ($searchBy === 'email') {
            $path = '/email/' . rawurlencode($query);
        } elseif ($searchBy === 'nip') {
            if (preg_match('/^\d{9}$/', $query)) {
                $path = '/nip/' . rawurlencode($query);
            } elseif (preg_match('/^\d{18}$/', $query)) {
                $path = '/nipbaru/' . rawurlencode($query);
            } else {
                return ['status' => 'not_found', 'message' => 'NIP harus terdiri dari 9 digit (NIP lama) atau 18 digit (NIP baru).'];
            }
        } elseif ($searchBy === 'username') {
            $path = '/username/' . rawurlencode($query);
        } else {
            if (strpos($query, '@') !== false) {
                $path = '/email/' . rawurlencode($query);
            } elseif (preg_match('/^\d{9}$/', $query)) {
                $path = '/nip/' . rawurlencode($query);
            } elseif (preg_match('/^\d{18}$/', $query)) {
                $path = '/nipbaru/' . rawurlencode($query);
            } else {
                $path = '/username/' . rawurlencode($query);
            }
        }

        $token = $this->getServiceAccountToken($session);
        if ($token === null) {
            return ['status' => 'api_unavailable', 'message' => 'REST API Pegawai belum tersedia atau membutuhkan jaringan kantor/VPN.'];
        }

        $res = $this->httpRequest('GET', $baseApi . $path, [
            'Authorization: Bearer ' . $token,
            'Accept: application/json',
        ], null, 10);

        if ($res['body'] === false || $res['http_code'] === 0 || $res['http_code'] >= 500 || in_array($res['http_code'], [401, 403], true)) {
            return ['status' => 'api_unavailable', 'message' => 'REST API Pegawai tidak dapat diakses saat ini (HTTP ' . $res['http_code'] . ').'];
        }

        if ($res['http_code'] !== 200) {
            return ['status' => 'not_found', 'message' => 'Data pegawai tidak ditemukan.'];
        }

        $decoded = json_decode($res['body'], true);
        if (!is_array($decoded) || empty($decoded)) {
            return ['status' => 'not_found', 'message' => 'Pegawai tidak ditemukan di direktori SSO BPS.'];
        }

        $first = isset($decoded[0]) && is_array($decoded[0]) ? $decoded[0] : $decoded;
        $claims = self::flattenClaims($first);

        $firstName = self::pickClaim($claims, ['firstName', 'given_name']);
        $lastName = self::pickClaim($claims, ['lastName', 'family_name']);
        $fullName = self::pickClaim($claims, ['name', 'nama', 'fullName']);
        if ($fullName === '') {
            $fullName = trim($firstName . ' ' . $lastName);
        }

        $username = self::pickClaim($claims, ['username', 'preferred_username']);
        $email = self::pickClaim($claims, ['email']);
        $nip = self::pickClaim($claims, ['employeeNumber', 'employeeID', 'nipp', 'nip']);
        $org = self::pickClaim($claims, ['org']);
        $orgName = self::pickClaim($claims, ['orgName']);
        $jobTitle = self::pickClaim($claims, ['jobTitle']);
        $province = self::pickClaim($claims, ['province']);
        $provinceCode = self::pickClaim($claims, ['provinceCode']);
        $cityCode = self::pickClaim($claims, ['cityCode']);
        $satkerCode = $provinceCode . $cityCode;
        $photo = self::sanitizePhotoUrl(self::pickClaim($claims, ['photo', 'picture']));

        if ($username === '' && $email === '' && $nip === '') {
            return ['status' => 'not_found', 'message' => 'Pegawai tidak ditemukan di direktori SSO BPS.'];
        }

        $allowedSatker = $this->config['allowed_satker_code'] ?? '';
        if ($allowedSatker !== '' && $satkerCode !== $allowedSatker) {
            return [
                'status'  => 'not_allowed',
                'message' => 'Hanya pegawai BPS Provinsi Jawa Tengah yang dapat didaftarkan.',
            ];
        }

        $instansiLabel = ($province !== '') ? ('BPS Provinsi ' . $province) : 'BPS Provinsi Jawa Tengah';

        return [
            'status' => 'ok',
            'data'   => [
                'username'       => $username,
                'nama'           => $fullName,
                'nip'            => $nip,
                'email'          => $email,
                'org'            => $org,
                'org_name'       => $orgName,
                'jabatan'        => $jobTitle,
                'satker_code'    => $satkerCode,
                'instansi_label' => $instansiLabel,
                'foto'           => $photo,
            ],
        ];
    }

    /**
     * Ratakan objek `attributes` Keycloak ke array klaim utama.
     */
    public static function flattenClaims(array $raw): array
    {
        if (isset($raw['attributes']) && is_array($raw['attributes']) && !array_is_list($raw['attributes'])) {
            return array_merge($raw['attributes'], $raw);
        }
        return $raw;
    }

    /**
     * Ambil nilai klaim pertama yang terisi dari daftar kandidat nama klaim.
     */
    public static function pickClaim(array $claims, array $names): string
    {
        foreach ($names as $name) {
            if (!array_key_exists($name, $claims)) {
                continue;
            }
            $value = $claims[$name];
            $first = null;
            if (is_array($value)) {
                foreach ($value as $item) {
                    if ($item !== null && $item !== '') {
                        $first = $item;
                        break;
                    }
                }
            } else {
                $first = $value;
            }

            if (is_string($first) && trim($first) !== '') {
                return trim($first);
            }
            if (is_int($first) || is_float($first)) {
                return (string) $first;
            }
        }
        return '';
    }

    /**
     * Validasi URL foto profil pegawai SSO agar hanya mengizinkan HTTPS dari domain *.bps.go.id.
     */
    public static function sanitizePhotoUrl(?string $url): string
    {
        $url = trim((string) $url);
        if ($url === '' || strlen($url) > 255 || !filter_var($url, FILTER_VALIDATE_URL)) {
            return '';
        }
        $parts = parse_url($url);
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) ($parts['host'] ?? ''));
        if ($scheme !== 'https' || $host === '') {
            return '';
        }
        $allowedHost = ($host === 'bps.go.id' || str_ends_with($host, '.bps.go.id') || $host === 'googleusercontent.com' || str_ends_with($host, '.googleusercontent.com'));
        if (!$allowedHost) {
            return '';
        }
        return $url;
    }

    /**
     * Petakan kode error SSO melalui allowlist statis untuk mencegah Reflected XSS.
     */
    public static function getErrorMessage(?string $code): string
    {
        $map = [
            'not_configured'  => 'Konfigurasi SSO BPS belum lengkap. Hubungi administrator.',
            'invalid_state'   => 'Sesi login SSO tidak valid atau sudah kedaluwarsa. Silakan coba lagi.',
            'cancelled'       => 'Proses login SSO dibatalkan.',
            'token_failed'    => 'Gagal memverifikasi token dengan server SSO BPS.',
            'userinfo_failed' => 'Gagal mengambil profil pengguna dari SSO BPS.',
            'not_registered'  => 'Akun SSO BPS Anda belum terdaftar di DDA Online. Hubungi Superadmin.',
            'sso_disabled'    => 'SSO BPS sedang dinonaktifkan oleh administrator.',
        ];

        return $map[(string) $code] ?? '';
    }

    /**
     * Helper HTTP cURL bersama untuk seluruh permintaan ke server SSO.
     */
    private function httpRequest(string $method, string $url, array $headers = [], ?string $body = null, int $timeout = 15): array
    {
        if (!function_exists('curl_init')) {
            return ['http_code' => 0, 'body' => false];
        }

        $ch = curl_init($url);
        $opts = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => $timeout,
            CURLOPT_CONNECTTIMEOUT => min(5, $timeout),
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_USERAGENT      => 'DDA-Online-AKSARA/1.0',
        ];

        if ($method === 'POST') {
            $opts[CURLOPT_POST] = true;
            $opts[CURLOPT_POSTFIELDS] = (string) $body;
        }

        curl_setopt_array($ch, $opts);
        $raw = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return ['http_code' => $httpCode, 'body' => $raw];
    }

    private static function base64UrlEncode(string $binary): string
    {
        return rtrim(strtr(base64_encode($binary), '+/', '-_'), '=');
    }

    private static function envBool(string $key, bool $default = false): bool
    {
        $val = env($key);
        if ($val === null || $val === '') {
            return $default;
        }
        if (is_bool($val)) {
            return $val;
        }
        return in_array(strtolower(trim((string) $val)), ['1', 'true', 'yes', 'on'], true);
    }
}
