<?php

namespace App\Models;

use CodeIgniter\Model;

class M_bab extends Model
{
    protected $table         = 'm_bab';
    protected $primaryKey    = 'id_bab';
    protected $returnType    = 'array';
    protected $allowedFields = ['kode_bab', 'nama_bab', 'urutan', 'is_active', 'created_at', 'updated_at'];

    /**
     * Ambil seluruh Bab beserta daftar Sub-bab masing-masing tanpa N+1 query.
     */
    public function getAllBabWithSubBab(bool $onlyActive = true): array
    {
        $babBuilder = $this->db->table('m_bab')
            ->orderBy('urutan', 'ASC')
            ->orderBy('id_bab', 'ASC');

        $subBuilder = $this->db->table('m_sub_bab')
            ->orderBy('urutan', 'ASC')
            ->orderBy('id_sub_bab', 'ASC');

        if ($onlyActive) {
            $babBuilder->where('is_active', 1);
            $subBuilder->where('is_active', 1);
        }

        $babs    = $babBuilder->get()->getResultArray();
        $subRows = $subBuilder->get()->getResultArray();

        $subByBab = [];
        foreach ($subRows as $sub) {
            $subByBab[(int) $sub['id_bab']][] = $sub;
        }

        foreach ($babs as &$bab) {
            $bab['sub_babs'] = $subByBab[(int) $bab['id_bab']] ?? [];
        }
        unset($bab);

        return $babs;
    }

    public function getBabById(int $idBab): ?array
    {
        $row = $this->db->table('m_bab')->where('id_bab', $idBab)->get()->getRowArray();
        return $row ?: null;
    }

    public function getSubBabById(int $idSubBab): ?array
    {
        $row = $this->db->table('m_sub_bab')->where('id_sub_bab', $idSubBab)->get()->getRowArray();
        return $row ?: null;
    }

    /**
     * Simpan atau perbarui Bab. Jika kode_bab berubah dan $syncNoTabel = true,
     * prefix no_tabel di m_list_tabel dan kode_sub_bab di m_sub_bab ikut disinkronkan.
     */
    public function saveBab(array $data, ?int $idBab = null, bool $syncNoTabel = true): array
    {
        $kodeBab  = trim((string) ($data['kode_bab'] ?? ''));
        $namaBab  = trim((string) ($data['nama_bab'] ?? ''));
        $urutan   = (int) ($data['urutan'] ?? 0);
        $isActive = isset($data['is_active']) ? (int) (bool) $data['is_active'] : 1;

        if ($kodeBab === '' || $namaBab === '') {
            return ['status' => false, 'message' => 'Kode Bab dan Nama Bab wajib diisi.'];
        }
        if (strlen($kodeBab) > 20 || !preg_match('/^(?:-|[A-Za-z0-9]+)$/', $kodeBab)) {
            return ['status' => false, 'message' => 'Kode Bab hanya boleh "-" atau huruf/angka tanpa spasi (maks. 20 karakter).'];
        }
        if (mb_strlen($namaBab) > 255) {
            return ['status' => false, 'message' => 'Nama Bab maksimal 255 karakter.'];
        }

        $dupBuilder = $this->db->table('m_bab')->where('kode_bab', $kodeBab);
        if ($idBab !== null && $idBab > 0) {
            $dupBuilder->where('id_bab !=', $idBab);
        }
        if ($dupBuilder->countAllResults() > 0) {
            return ['status' => false, 'message' => 'Kode Bab "' . $kodeBab . '" sudah digunakan.'];
        }

        $now = date('Y-m-d H:i:s');
        $this->db->transStart();

        if ($idBab !== null && $idBab > 0) {
            $existing = $this->getBabById($idBab);
            if (!$existing) {
                $this->db->transRollback();
                return ['status' => false, 'message' => 'Data Bab tidak ditemukan.'];
            }

            $oldKode = (string) $existing['kode_bab'];
            $this->db->table('m_bab')->where('id_bab', $idBab)->update([
                'kode_bab'   => $kodeBab,
                'nama_bab'   => $namaBab,
                'urutan'     => $urutan,
                'is_active'  => $isActive,
                'updated_at' => $now,
            ]);

            if ($syncNoTabel && $oldKode !== $kodeBab && $oldKode !== '-' && $kodeBab !== '-') {
                $this->syncBabPrefixChange($idBab, $oldKode, $kodeBab, $now);
            }
        } else {
            $this->db->table('m_bab')->insert([
                'kode_bab'   => $kodeBab,
                'nama_bab'   => $namaBab,
                'urutan'     => $urutan,
                'is_active'  => $isActive,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $idBab = (int) $this->db->insertID();
        }

        $this->db->transComplete();
        if (!$this->db->transStatus()) {
            return ['status' => false, 'message' => 'Gagal menyimpan data Bab.'];
        }

        return ['status' => true, 'id_bab' => $idBab];
    }

    /**
     * Simpan atau perbarui Sub-bab. Jika kode_sub_bab berubah dan $syncNoTabel = true,
     * prefix no_tabel di m_list_tabel ikut disinkronkan.
     */
    public function saveSubBab(array $data, ?int $idSubBab = null, bool $syncNoTabel = true): array
    {
        $idBab      = (int) ($data['id_bab'] ?? 0);
        $kodeSubBab = trim((string) ($data['kode_sub_bab'] ?? ''));
        $namaSubBab = trim((string) ($data['nama_sub_bab'] ?? ''));
        $urutan     = (int) ($data['urutan'] ?? 0);
        $isActive   = isset($data['is_active']) ? (int) (bool) $data['is_active'] : 1;

        if ($idBab <= 0 || $kodeSubBab === '' || $namaSubBab === '') {
            return ['status' => false, 'message' => 'Bab, Kode Sub-bab, dan Nama Sub-bab wajib diisi.'];
        }
        if (strlen($kodeSubBab) > 30 || !preg_match('/^[A-Za-z0-9]+(?:\.[A-Za-z0-9]+)*$/', $kodeSubBab)) {
            return ['status' => false, 'message' => 'Format Kode Sub-bab tidak valid (contoh: 1.1, maks. 30 karakter).'];
        }
        if (mb_strlen($namaSubBab) > 255) {
            return ['status' => false, 'message' => 'Nama Sub-bab maksimal 255 karakter.'];
        }

        if (!$this->getBabById($idBab)) {
            return ['status' => false, 'message' => 'Bab induk tidak ditemukan.'];
        }

        $dupBuilder = $this->db->table('m_sub_bab')->where('kode_sub_bab', $kodeSubBab);
        if ($idSubBab !== null && $idSubBab > 0) {
            $dupBuilder->where('id_sub_bab !=', $idSubBab);
        }
        if ($dupBuilder->countAllResults() > 0) {
            return ['status' => false, 'message' => 'Kode Sub-bab "' . $kodeSubBab . '" sudah digunakan.'];
        }

        $now = date('Y-m-d H:i:s');
        $this->db->transStart();

        if ($idSubBab !== null && $idSubBab > 0) {
            $existing = $this->getSubBabById($idSubBab);
            if (!$existing) {
                $this->db->transRollback();
                return ['status' => false, 'message' => 'Data Sub-bab tidak ditemukan.'];
            }

            $oldKode = (string) $existing['kode_sub_bab'];
            $this->db->table('m_sub_bab')->where('id_sub_bab', $idSubBab)->update([
                'id_bab'       => $idBab,
                'kode_sub_bab' => $kodeSubBab,
                'nama_sub_bab' => $namaSubBab,
                'urutan'       => $urutan,
                'is_active'    => $isActive,
                'updated_at'   => $now,
            ]);

            if ($syncNoTabel && $oldKode !== $kodeSubBab) {
                $this->syncSubBabPrefixChange($oldKode, $kodeSubBab);
            }
        } else {
            $this->db->table('m_sub_bab')->insert([
                'id_bab'       => $idBab,
                'kode_sub_bab' => $kodeSubBab,
                'nama_sub_bab' => $namaSubBab,
                'urutan'       => $urutan,
                'is_active'    => $isActive,
                'created_at'   => $now,
                'updated_at'   => $now,
            ]);
            $idSubBab = (int) $this->db->insertID();
        }

        $this->db->transComplete();
        if (!$this->db->transStatus()) {
            return ['status' => false, 'message' => 'Gagal menyimpan data Sub-bab.'];
        }

        return ['status' => true, 'id_sub_bab' => $idSubBab];
    }

    public function deleteBab(int $idBab): array
    {
        $bab = $this->getBabById($idBab);
        if (!$bab) {
            return ['status' => false, 'message' => 'Data Bab tidak ditemukan.'];
        }

        $this->db->table('m_bab')->where('id_bab', $idBab)->delete();
        return ['status' => true];
    }

    public function deleteSubBab(int $idSubBab): array
    {
        $sub = $this->getSubBabById($idSubBab);
        if (!$sub) {
            return ['status' => false, 'message' => 'Data Sub-bab tidak ditemukan.'];
        }

        $this->db->table('m_sub_bab')->where('id_sub_bab', $idSubBab)->delete();
        return ['status' => true];
    }

    /**
     * Memecah no_tabel (misal "1.1.10", "8.1", atau "") menjadi komponen Bab, Sub-bab, dan No. Urut.
     */
    public function parseNoTabel(?string $noTabel): array
    {
        $clean = trim((string) $noTabel, " \t\n\r\0\x0B.");
        if ($clean === '') {
            return ['kode_bab' => '', 'kode_sub_bab' => '', 'no_urut' => ''];
        }
        if ($clean === '-' || $clean === '-.-' || str_starts_with($clean, '-.')) {
            return ['kode_bab' => '-', 'kode_sub_bab' => '', 'no_urut' => '-'];
        }

        $parts = explode('.', $clean);
        if (count($parts) === 2) {
            return [
                'kode_bab'     => $parts[0],
                'kode_sub_bab' => '',
                'no_urut'      => $parts[1],
            ];
        }

        if (count($parts) >= 3) {
            $kodeSub = $parts[0] . '.' . $parts[1];
            $noUrut  = implode('.', array_slice($parts, 2));
            return [
                'kode_bab'     => $parts[0],
                'kode_sub_bab' => $kodeSub,
                'no_urut'      => $noUrut,
            ];
        }

        return [
            'kode_bab'     => $parts[0],
            'kode_sub_bab' => '',
            'no_urut'      => '',
        ];
    }

    /**
     * Merangkai no_tabel dari kode Bab, Sub-bab (opsional), dan No. Urut.
     */
    public function buildNoTabel(string $kodeBab, string $kodeSubBab = '', string $noUrut = ''): string
    {
        $kodeBab    = trim($kodeBab);
        $kodeSubBab = trim($kodeSubBab);
        $noUrut     = trim($noUrut, " \t\n\r\0\x0B.");

        if ($kodeBab === '') {
            return '';
        }
        if ($kodeBab === '-') {
            return '-';
        }

        if ($noUrut === '') {
            return '';
        }

        if ($kodeSubBab !== '') {
            return $kodeSubBab . '.' . $noUrut;
        }

        return $kodeBab . '.' . $noUrut;
    }

    /**
     * Mengusulkan nomor urut integer berikutnya yang belum terpakai di m_list_tabel.
     */
    public function getNextUrut(string $kodeBab, string $kodeSubBab = ''): int
    {
        $kodeBab    = trim($kodeBab);
        $kodeSubBab = trim($kodeSubBab);

        if ($kodeBab === '' || $kodeBab === '-') {
            return 0;
        }

        $prefix = ($kodeSubBab !== '' ? $kodeSubBab : $kodeBab) . '.';
        $rows   = $this->db->table('m_list_tabel')
            ->select('no_tabel')
            ->like('no_tabel', $prefix, 'after')
            ->get()
            ->getResultArray();

        $maxUrut = 0;
        $prefixLen = strlen($prefix);
        foreach ($rows as $row) {
            $rest = substr((string) ($row['no_tabel'] ?? ''), $prefixLen);
            // Untuk Bab tanpa sub-bab (2-level), abaikan jika ternyata mengandung titik lain
            if ($kodeSubBab === '' && strpos($rest, '.') !== false) {
                continue;
            }
            if (ctype_digit($rest)) {
                $val = (int) $rest;
                if ($val > $maxUrut) {
                    $maxUrut = $val;
                }
            }
        }

        return $maxUrut + 1;
    }

    private function syncBabPrefixChange(int $idBab, string $oldKode, string $newKode, string $now): void
    {
        $oldPrefix = $oldKode . '.';
        $newPrefix = $newKode . '.';

        $subs = $this->db->table('m_sub_bab')->where('id_bab', $idBab)->get()->getResultArray();
        foreach ($subs as $sub) {
            $subKode = (string) $sub['kode_sub_bab'];
            if (strpos($subKode, $oldPrefix) === 0) {
                $updatedSubKode = $newPrefix . substr($subKode, strlen($oldPrefix));
                $this->db->table('m_sub_bab')
                    ->where('id_sub_bab', (int) $sub['id_sub_bab'])
                    ->update(['kode_sub_bab' => $updatedSubKode, 'updated_at' => $now]);
            }
        }

        $this->db->query(
            "UPDATE m_list_tabel SET no_tabel = CONCAT(?, SUBSTRING(no_tabel, ?)) WHERE no_tabel LIKE ?",
            [$newPrefix, strlen($oldPrefix) + 1, $this->db->escapeLikeString($oldPrefix) . '%']
        );
    }

    private function syncSubBabPrefixChange(string $oldKode, string $newKode): void
    {
        $oldPrefix = $oldKode . '.';
        $newPrefix = $newKode . '.';

        $this->db->query(
            "UPDATE m_list_tabel SET no_tabel = CONCAT(?, SUBSTRING(no_tabel, ?)) WHERE no_tabel LIKE ?",
            [$newPrefix, strlen($oldPrefix) + 1, $this->db->escapeLikeString($oldPrefix) . '%']
        );
    }
}
