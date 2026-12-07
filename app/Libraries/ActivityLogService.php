<?php

namespace App\Libraries;

/**
 * Fail-safe Activity Log (Audit Trail) service for AKSARA.
 * Never throws into caller flows and strips sensitive keys before storing metadata.
 */
class ActivityLogService
{
    public const MODUL_LABELS = [
        'auth'     => 'Autentikasi',
        'dda'      => 'Data DDA',
        'user'     => 'Manajemen User',
        'master'   => 'Master Data',
        'matching' => 'Matching PDF',
    ];

    public const STATUS_ALLOWED = ['success', 'warning', 'failed'];

    private const SENSITIVE_KEYS = [
        'password', 'pass', 'pwd', 'p1', 'p2', 'p3',
        'token', 'id_token', 'access_token', 'refresh_token',
        'secret', 'client_secret', 'csrf', 'csrf_test_name', 'cookie',
    ];

    /**
     * Record a single activity log entry.
     *
     * @param string $modul     Module code: auth, dda, user, master, matching
     * @param string $aksi      Action label (short human-readable or snake_case)
     * @param string $deskripsi Human-readable description of the event
     * @param array  $options   Optional overrides: status, target_type, target_id, metadata, user_id, username, nama, role, id_unitkerja
     */
    public static function record(string $modul, string $aksi, string $deskripsi, array $options = []): void
    {
        try {
            $session = \Config\Services::session();
            $request = \Config\Services::request();
            $db      = \Config\Database::connect();

            $status = strtolower(trim((string)($options['status'] ?? 'success')));
            if (!in_array($status, self::STATUS_ALLOWED, true)) {
                $status = 'success';
            }

            $userId = array_key_exists('user_id', $options)
                ? ($options['user_id'] !== null ? (int)$options['user_id'] : null)
                : ($session->get('admin_id') ? (int)$session->get('admin_id') : null);

            $username = array_key_exists('username', $options)
                ? trim((string)$options['username'])
                : trim((string)($session->get('admin_user') ?? ''));

            $nama = array_key_exists('nama', $options)
                ? trim((string)$options['nama'])
                : trim((string)($session->get('admin_nama') ?? ''));

            $role = array_key_exists('role', $options)
                ? trim((string)$options['role'])
                : trim((string)($session->get('admin_level') ?? ''));

            $unitkerja = array_key_exists('id_unitkerja', $options)
                ? ($options['id_unitkerja'] !== null ? trim((string)$options['id_unitkerja']) : null)
                : ($session->get('admin_unitkerja') !== null ? trim((string)$session->get('admin_unitkerja')) : null);

            $metadataJson = null;
            if (!empty($options['metadata']) && is_array($options['metadata'])) {
                $cleanMeta = self::sanitizeMetadata($options['metadata']);
                if (!empty($cleanMeta)) {
                    $encoded = json_encode($cleanMeta, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                    if ($encoded !== false) {
                        $metadataJson = mb_substr($encoded, 0, 8000);
                    }
                }
            }

            $ipAddress = '';
            $userAgent = '';
            if (method_exists($request, 'getIPAddress')) {
                $ipAddress = substr((string)$request->getIPAddress(), 0, 45);
            }
            if (method_exists($request, 'getUserAgent')) {
                $uaObj = $request->getUserAgent();
                $userAgent = substr((string)($uaObj ? $uaObj->getAgentString() : ''), 0, 255);
            }

            $db->table('t_activity_log')->insert([
                'created_at'   => date('Y-m-d H:i:s'),
                'user_id'      => $userId,
                'username'     => mb_substr($username, 0, 120),
                'nama'         => mb_substr($nama, 0, 180),
                'role'         => mb_substr(strtoupper($role), 0, 40),
                'id_unitkerja' => $unitkerja !== null ? mb_substr($unitkerja, 0, 50) : null,
                'modul'        => mb_substr(strtolower(trim($modul)), 0, 40),
                'aksi'         => mb_substr(trim($aksi), 0, 60),
                'status'       => $status,
                'target_type'  => isset($options['target_type']) ? mb_substr((string)$options['target_type'], 0, 40) : null,
                'target_id'    => isset($options['target_id']) ? mb_substr((string)$options['target_id'], 0, 80) : null,
                'deskripsi'    => mb_substr(trim($deskripsi), 0, 500),
                'metadata'     => $metadataJson,
                'ip_address'   => $ipAddress !== '' ? $ipAddress : null,
                'user_agent'   => $userAgent !== '' ? $userAgent : null,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'ActivityLogService::record failed: ' . $e->getMessage());
        }
    }

    /**
     * Recursively remove sensitive keys from metadata arrays.
     */
    public static function sanitizeMetadata(array $data): array
    {
        $clean = [];
        foreach ($data as $k => $v) {
            $kLower = strtolower((string)$k);
            $isSensitive = false;
            foreach (self::SENSITIVE_KEYS as $bad) {
                if ($kLower === $bad || str_contains($kLower, $bad)) {
                    $isSensitive = true;
                    break;
                }
            }
            if ($isSensitive) {
                continue;
            }
            if (is_array($v)) {
                $clean[$k] = self::sanitizeMetadata($v);
            } elseif (is_scalar($v) || $v === null) {
                $clean[$k] = $v;
            }
        }
        return $clean;
    }

    public static function getModulLabel(string $modul): string
    {
        return self::MODUL_LABELS[strtolower($modul)] ?? ucfirst($modul);
    }
}
