<?php

namespace App\Models;

use CodeIgniter\Model;

class M_frontend extends Model
{
    protected $table = 'm_list_tabel';
    protected $primaryKey = 'id';
    protected $returnType = 'object';

    /**
     * Base select untuk kartu & daftar tabel di Frontend Publik.
     * Entitas utama adalah m_list_tabel (1 baris = 1 tabel master unik),
     * di-join dengan status publikasi terbaru (atau tahun tertentu) dari t_status_tahunan.
     */
    private function getBaseTableSelect()
    {
        return "m_list_tabel.id,
                m_list_tabel.id as id_tabel,
                s.tahun,
                m_list_tabel.no_tabel,
                COALESCE(NULLIF(mi.tahun_tampil, ''), NULLIF(ka.tahun_tersedia, ''), CAST((s.tahun - 1) AS CHAR)) as periode_id,
                COALESCE(ka.link_api, '') as link_tabel,
                ka.config_tabel,
                s.is_confirm,
                s.is_publish,
                s.published_at,
                (CASE WHEN m_list_tabel.jenis_sumber = 'api_kominfo' THEN 0 WHEN m_list_tabel.jenis_sumber = 'dinamis' THEN 1 WHEN mi.id IS NOT NULL THEN 1 ELSE 0 END) as is_dynamic,
                m_list_tabel.id_unitkerja,
                m_list_tabel.kondef,
                m_list_tabel.jenis_sumber,
                m_list_tabel.judul_ind,
                m_list_tabel.judul_en,
                m_unitkerja.unitkerja_ind,
                m_unitkerja.unitkerja_en";
    }

    /**
     * Subquery status publikasi per tabel:
     * Jika $tahun diberikan, ambil status sah pada tahun tersebut.
     * Jika $tahun kosong, ambil baris status publikasi dari tahun DDA sah terbaru (is_publish=1, is_periksa=1, is_confirm='1').
     */
    private function applyPublishedStatusJoin($builder, $tahun = null)
    {
        if (!empty($tahun)) {
            $tahunEsc = $this->db->escape((int)$tahun);
            $builder->join(
                "t_status_tahunan s",
                "s.id_tabel = m_list_tabel.id AND s.tahun = {$tahunEsc} AND s.is_publish = 1 AND s.is_periksa = 1 AND s.is_confirm = '1'",
                "inner"
            );
        } else {
            $subSql = "(SELECT s1.* FROM t_status_tahunan s1
                        INNER JOIN (
                            SELECT id_tabel, MAX(tahun) AS max_tahun
                            FROM t_status_tahunan
                            WHERE is_publish = 1
                              AND is_periksa = 1
                              AND is_confirm = '1'
                            GROUP BY id_tabel
                        ) s2 ON s1.id_tabel = s2.id_tabel AND s1.tahun = s2.max_tahun
                        WHERE s1.is_publish = 1
                          AND s1.is_periksa = 1
                          AND s1.is_confirm = '1') s";
            $builder->join($subSql, 's.id_tabel = m_list_tabel.id', 'inner');
        }

        $builder->join('m_unitkerja', 'm_list_tabel.id_unitkerja = m_unitkerja.id_unitkerja', 'left')
                ->join('m_konfigurasi_api ka', 'ka.id_tabel = m_list_tabel.id', 'left')
                ->join('m_indikator_tabel mi', 'mi.id_tabel = m_list_tabel.id', 'left')
                ->where('m_list_tabel.is_active', 1)
                ->where("(m_list_tabel.jenis_sumber = 'dinamis' OR (m_list_tabel.jenis_sumber = 'api_kominfo' AND (ka.link_api LIKE '%view_portal_tabel%' OR ka.link_api LIKE '%portal%' OR ka.link_api LIKE '%satudata%' OR (ka.id_api IS NOT NULL AND ka.id_api != ''))))");

        return $builder;
    }

    public function getRecentTables($limit = 5, $tahun = null)
    {
        $builder = $this->db->table('m_list_tabel')->select($this->getBaseTableSelect());
        $this->applyPublishedStatusJoin($builder, $tahun);

        $results = $builder->orderBy('s.published_at', 'DESC')
                       ->orderBy('s.tahun', 'DESC')
                       ->orderBy('m_list_tabel.id', 'DESC')
                       ->limit($limit)
                       ->get()
                       ->getResult();

        if (!empty($results)) {
            foreach ($results as $r) {
                if (!empty($r->judul_ind)) {
                    $r->judul_ind = preg_replace('/,\s*\d{4}(\s*[-–\/]\s*\d{4})?$/u', '', $r->judul_ind);
                }
                if (!empty($r->judul_en)) {
                    $r->judul_en = preg_replace('/,\s*\d{4}(\s*[-–\/]\s*\d{4})?$/u', '', $r->judul_en);
                }
            }
        }

        $results = $this->attachContributors($results ?: []);

        return $results;
    }

    /**
     * Melampirkan daftar instansi kontributor (tabel gabungan/kolaborasi) ke setiap hasil tabel.
     */
    private function attachContributors(array $results): array
    {
        if (empty($results) || !$this->db->tableExists('t_tabel_kontributor')) {
            return $results;
        }
        $tableIds = array_values(array_unique(array_filter(array_map(fn($r) => (int)($r->id ?? 0), $results))));
        if (empty($tableIds)) {
            return $results;
        }

        $rows = $this->db->table('t_tabel_kontributor tk')
            ->select('tk.id_tabel, tk.id_unitkerja, tk.urutan, u.unitkerja_ind, u.unitkerja_en')
            ->join('m_unitkerja u', 'u.id_unitkerja = tk.id_unitkerja', 'left')
            ->whereIn('tk.id_tabel', $tableIds)
            ->orderBy('tk.urutan', 'ASC')
            ->orderBy('tk.id', 'ASC')
            ->get()
            ->getResult();

        $byTable = [];
        foreach ($rows as $row) {
            $byTable[(int)$row->id_tabel][] = $row;
        }

        foreach ($results as $r) {
            $tid = (int)($r->id ?? 0);
            if (!empty($byTable[$tid])) {
                $r->contributors = $byTable[$tid];
            } else {
                $r->contributors = [(object)[
                    'id_tabel'      => $tid,
                    'id_unitkerja'  => $r->id_unitkerja ?? '',
                    'unitkerja_ind' => $r->unitkerja_ind ?? '',
                    'unitkerja_en'  => $r->unitkerja_en ?? '',
                    'urutan'        => 1,
                ]];
            }
        }

        return $results;
    }

    public function getTopOpdList($limit = null, $tahun = null)
    {
        $builder = $this->db->table('m_list_tabel')
                        ->select('m_unitkerja.id_unitkerja as id, m_unitkerja.id_unitkerja, m_unitkerja.unitkerja_ind, m_unitkerja.unitkerja_en, COUNT(DISTINCT m_list_tabel.id) as total_tabel');
        $this->applyPublishedStatusJoin($builder, $tahun);

        $builder->where('m_unitkerja.id_unitkerja IS NOT NULL')
                ->groupBy('m_unitkerja.id_unitkerja, m_unitkerja.unitkerja_ind, m_unitkerja.unitkerja_en')
                ->orderBy('total_tabel', 'DESC')
                ->orderBy('m_unitkerja.unitkerja_ind', 'ASC');

        if (!empty($limit)) {
            $builder->limit($limit);
        }

        return $builder->get()->getResult();
    }

    public function getPortalStats($tahun = null)
    {
        $db = \Config\Database::connect();

        $tabelBuilder = $db->table('m_list_tabel')->select('COUNT(DISTINCT m_list_tabel.id) as total');
        $this->applyPublishedStatusJoin($tabelBuilder, $tahun);
        $rowTabel = $tabelBuilder->get()->getRow();
        $totalTabel = $rowTabel ? (int)$rowTabel->total : 0;

        $opdBuilder = $db->table('m_list_tabel')->select('COUNT(DISTINCT m_unitkerja.id_unitkerja) as total_opd');
        $this->applyPublishedStatusJoin($opdBuilder, $tahun);
        $opdBuilder->where('m_unitkerja.id_unitkerja IS NOT NULL');
        $opdRow = $opdBuilder->get()->getRow();
        $totalOpd = $opdRow ? (int)$opdRow->total_opd : 0;

        $tahunRow = $db->table('t_status_tahunan')
                       ->select('MAX(tahun) as max_tahun, MIN(tahun) as min_tahun')
                       ->where('is_publish', 1)
                       ->where('is_periksa', 1)
                       ->where('is_confirm', '1')
                       ->get()
                       ->getRow();

        return (object)[
            'total_tabel' => $totalTabel,
            'total_opd'   => $totalOpd,
            'max_tahun'   => $tahunRow->max_tahun ?? date('Y'),
            'min_tahun'   => $tahunRow->min_tahun ?? date('Y')
        ];
    }

    public function getAvailableYears()
    {
        return $this->db->table('t_status_tahunan')
                        ->select('DISTINCT(tahun) as tahun')
                        ->where('is_publish', 1)
                        ->where('is_periksa', 1)
                        ->where('is_confirm', '1')
                        ->orderBy('tahun', 'DESC')
                        ->get()
                        ->getResult();
    }

    public function getUniqueUnits($tahun = null)
    {
        $builder = $this->db->table('m_list_tabel')
                        ->select('m_list_tabel.id, m_list_tabel.id_unitkerja');
        $this->applyPublishedStatusJoin($builder, $tahun);
        $publishedRows = $builder->get()->getResult();

        if (empty($publishedRows)) {
            return [];
        }

        $unitIds = [];
        $tableIds = [];
        foreach ($publishedRows as $r) {
            if (!empty($r->id)) {
                $tableIds[] = (int)$r->id;
            }
            if (!empty($r->id_unitkerja)) {
                $unitIds[$r->id_unitkerja] = true;
            }
        }

        if (!empty($tableIds) && $this->db->tableExists('t_tabel_kontributor')) {
            $contribRows = $this->db->table('t_tabel_kontributor')
                ->select('DISTINCT(id_unitkerja) as id_unitkerja')
                ->whereIn('id_tabel', $tableIds)
                ->get()
                ->getResult();
            foreach ($contribRows as $c) {
                if (!empty($c->id_unitkerja)) {
                    $unitIds[$c->id_unitkerja] = true;
                }
            }
        }

        if (empty($unitIds)) {
            return [];
        }

        return $this->db->table('m_unitkerja')
                        ->select('unitkerja_ind, unitkerja_en, id_unitkerja as id, id_unitkerja')
                        ->whereIn('id_unitkerja', array_keys($unitIds))
                        ->where('unitkerja_ind IS NOT NULL')
                        ->where('unitkerja_ind !=', '')
                        ->orderBy('unitkerja_ind', 'ASC')
                        ->get()
                        ->getResult();
    }

    /**
     * Pencarian tabel dengan filter keyword, unit/instansi, OPD, dan tahun beserta paginasi
     * Mendukung pemanggilan via array filter (Home::search) maupun parameter skalar
     */
    public function searchTables($filters = [], int $page = 1, int $perPage = 12): array
    {
        // Normalisasi parameter jika dipanggil dengan parameter skalar (legacy / direct call)
        if (!is_array($filters)) {
            $filters = [
                'q'     => (string)$filters,
                'tahun' => is_numeric($page) && $page > 1900 ? (string)$page : '',
                'opd'   => is_string($perPage) ? $perPage : '',
                'bab'   => func_num_args() > 3 ? func_get_arg(3) : ''
            ];
            $page = 1;
            $perPage = 12;
        }

        $q          = $filters['q'] ?? ($filters['keyword'] ?? '');
        $unit       = $filters['unit'] ?? ($filters['id_unitkerja'] ?? '');
        $opd_search = $filters['opd_search'] ?? ($filters['opd'] ?? '');
        $tahun      = $filters['tahun'] ?? '';
        $bab        = $filters['bab'] ?? '';

        $builder = $this->db->table('m_list_tabel')->select($this->getBaseTableSelect());
        $this->applyPublishedStatusJoin($builder, $tahun);

        $hasKontributorTable = $this->db->tableExists('t_tabel_kontributor');

        if (!empty($q)) {
            $q_clean = trim(preg_replace('/\s+/', ' ', (string)$q));
            $q_normalized = preg_replace('/^(nomor|no\.?|tabel)\s+/i', '', $q_clean);
            $tokens = array_filter(explode(' ', $q_normalized), fn($t) => trim($t) !== '');

            if (!empty($tokens)) {
                $builder->groupStart();
                foreach ($tokens as $token) {
                    $builder->groupStart();
                    $builder->like('m_list_tabel.judul_ind', $token);
                    $builder->orLike('m_list_tabel.judul_en', $token);
                    $builder->orLike('m_list_tabel.no_tabel', $token);
                    $builder->orLike('m_unitkerja.unitkerja_ind', $token);
                    if ($hasKontributorTable) {
                        $likeEsc = $this->db->escapeLikeString($token);
                        $builder->orWhere("EXISTS (SELECT 1 FROM t_tabel_kontributor tk INNER JOIN m_unitkerja uk ON uk.id_unitkerja = tk.id_unitkerja WHERE tk.id_tabel = m_list_tabel.id AND uk.unitkerja_ind LIKE '%{$likeEsc}%')", null, false);
                    }
                    $builder->groupEnd();
                }
                $builder->groupEnd();
            }
        }

        if (!empty($unit)) {
            if ($hasKontributorTable) {
                $unitEsc = $this->db->escape($unit);
                $builder->groupStart()
                        ->where('m_list_tabel.id_unitkerja', $unit)
                        ->orWhere("EXISTS (SELECT 1 FROM t_tabel_kontributor tk WHERE tk.id_tabel = m_list_tabel.id AND tk.id_unitkerja = {$unitEsc})", null, false)
                        ->groupEnd();
            } else {
                $builder->where('m_list_tabel.id_unitkerja', $unit);
            }
        }

        if (!empty($opd_search)) {
            if ($hasKontributorTable) {
                $opdEsc = $this->db->escapeLikeString($opd_search);
                $builder->groupStart()
                        ->like('m_unitkerja.unitkerja_ind', $opd_search)
                        ->orWhere("EXISTS (SELECT 1 FROM t_tabel_kontributor tk INNER JOIN m_unitkerja uk ON uk.id_unitkerja = tk.id_unitkerja WHERE tk.id_tabel = m_list_tabel.id AND uk.unitkerja_ind LIKE '%{$opdEsc}%')", null, false)
                        ->groupEnd();
            } else {
                $builder->like('m_unitkerja.unitkerja_ind', $opd_search);
            }
        }

        if (!empty($bab)) {
            $builder->groupStart()
                    ->like('m_list_tabel.no_tabel', $bab . '.', 'after')
                    ->orWhere('m_list_tabel.no_tabel', $bab)
                    ->groupEnd();
        }

        $builder->orderBy("CAST(SUBSTRING_INDEX(COALESCE(m_list_tabel.no_tabel, '999'), '.', 1) AS UNSIGNED)", 'ASC', false)
               ->orderBy("CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(CONCAT(COALESCE(m_list_tabel.no_tabel, '999'),'.0'), '.', 2), '.', -1) AS UNSIGNED)", 'ASC', false)
               ->orderBy("CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(CONCAT(COALESCE(m_list_tabel.no_tabel, '999'),'.0.0'), '.', 3), '.', -1) AS UNSIGNED)", 'ASC', false)
               ->orderBy("CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(CONCAT(COALESCE(m_list_tabel.no_tabel, '999'),'.0.0.0'), '.', 4), '.', -1) AS UNSIGNED)", 'ASC', false)
               ->orderBy('m_list_tabel.id', 'ASC');

        // Hitung total data sebelum limit untuk paginasi
        $total = $builder->countAllResults(false);

        // Terapkan limit dan offset
        $builder->limit($perPage, ($page - 1) * $perPage);
        $results = $builder->get()->getResult();

        if (!empty($results)) {
            foreach ($results as $r) {
                if (!empty($r->judul_ind)) {
                    $r->judul_ind = preg_replace('/,\s*\d{4}(\s*[-–\/]\s*\d{4})?$/u', '', $r->judul_ind);
                }
                if (!empty($r->judul_en)) {
                    $r->judul_en = preg_replace('/,\s*\d{4}(\s*[-–\/]\s*\d{4})?$/u', '', $r->judul_en);
                }
            }
        }

        $results = $this->attachContributors($results ?: []);

        return [
            'results' => $results,
            'total'   => (int)$total
        ];
    }

    public function getInstansiList($q = null, $tahun = null)
    {
        if (is_numeric($q) && (int)$q > 1900 && (int)$q < 2100 && empty($tahun)) {
            $tahun = (int)$q;
            $q = null;
        }

        $builder = $this->db->table('m_list_tabel')
                        ->select('m_list_tabel.id, m_list_tabel.id_unitkerja');
        $this->applyPublishedStatusJoin($builder, $tahun);
        $publishedRows = $builder->get()->getResult();

        if (empty($publishedRows)) {
            return [];
        }

        $tableUnits = [];
        $tableIds = [];
        foreach ($publishedRows as $r) {
            $tid = (int)($r->id ?? 0);
            if ($tid <= 0) {
                continue;
            }
            $tableIds[] = $tid;
            if (!empty($r->id_unitkerja)) {
                $tableUnits[$tid][$r->id_unitkerja] = true;
            }
        }

        if (!empty($tableIds) && $this->db->tableExists('t_tabel_kontributor')) {
            $contribRows = $this->db->table('t_tabel_kontributor')
                ->select('id_tabel, id_unitkerja')
                ->whereIn('id_tabel', $tableIds)
                ->get()
                ->getResult();
            foreach ($contribRows as $c) {
                $tid = (int)($c->id_tabel ?? 0);
                if ($tid > 0 && !empty($c->id_unitkerja)) {
                    $tableUnits[$tid][$c->id_unitkerja] = true;
                }
            }
        }

        $unitCounts = [];
        foreach ($tableUnits as $units) {
            foreach (array_keys($units) as $uk) {
                $unitCounts[$uk] = ($unitCounts[$uk] ?? 0) + 1;
            }
        }

        if (empty($unitCounts)) {
            return [];
        }

        $unitBuilder = $this->db->table('m_unitkerja')
            ->select('id_unitkerja as id, id_unitkerja, unitkerja_ind, unitkerja_en')
            ->whereIn('id_unitkerja', array_keys($unitCounts))
            ->where('id_unitkerja IS NOT NULL');

        if (!empty($q)) {
            $unitBuilder->like('unitkerja_ind', trim($q));
        }

        $units = $unitBuilder->get()->getResult();
        foreach ($units as $u) {
            $u->total_tabel = (int)($unitCounts[$u->id_unitkerja] ?? 0);
        }

        usort($units, static function ($a, $b) {
            if ($b->total_tabel !== $a->total_tabel) {
                return $b->total_tabel <=> $a->total_tabel;
            }
            return strcmp((string)($a->unitkerja_ind ?? ''), (string)($b->unitkerja_ind ?? ''));
        });

        return $units;
    }

    private function buildMetadataRow($table_id)
    {
        $table_id = (int)$table_id;
        $row = $this->db->table('m_list_tabel')
                        ->select("
                            m_list_tabel.id,
                            m_list_tabel.id as id_tabel,
                            COALESCE(s.tahun, " . (int)date('Y') . ") as tahun,
                            m_list_tabel.no_tabel,
                            COALESCE(NULLIF(mi.tahun_tampil, ''), NULLIF(ka.tahun_tersedia, ''), CAST((COALESCE(s.tahun, " . (int)date('Y') . ") - 1) AS CHAR)) as periode_id,
                            COALESCE(ka.link_api, '') as link_tabel,
                            ka.config_tabel,
                            COALESCE(s.is_confirm, '0') as is_confirm,
                            COALESCE(s.is_publish, 0) as is_publish,
                            s.published_at,
                            (CASE WHEN m_list_tabel.jenis_sumber = 'api_kominfo' THEN 0 WHEN m_list_tabel.jenis_sumber = 'dinamis' THEN 1 WHEN mi.id IS NOT NULL THEN 1 ELSE 0 END) as is_dynamic,
                            m_list_tabel.id_unitkerja,
                            m_list_tabel.kondef,
                            m_list_tabel.jenis_sumber,
                            m_list_tabel.judul_ind,
                            m_list_tabel.judul_en,
                            m_unitkerja.unitkerja_ind,
                            m_unitkerja.unitkerja_en
                        ")
                        ->join('m_unitkerja', 'm_list_tabel.id_unitkerja = m_unitkerja.id_unitkerja', 'left')
                        ->join('m_konfigurasi_api ka', 'ka.id_tabel = m_list_tabel.id', 'left')
                        ->join('m_indikator_tabel mi', 'mi.id_tabel = m_list_tabel.id', 'left')
                        ->join(
                            '(SELECT s1.* FROM t_status_tahunan s1 INNER JOIN (SELECT id_tabel, MAX(tahun) as max_tahun FROM t_status_tahunan WHERE is_publish = 1 AND is_periksa = 1 AND is_confirm = \'1\' GROUP BY id_tabel) s2 ON s1.id_tabel = s2.id_tabel AND s1.tahun = s2.max_tahun WHERE s1.is_publish = 1 AND s1.is_periksa = 1 AND s1.is_confirm = \'1\') s',
                            's.id_tabel = m_list_tabel.id',
                            'left'
                        )
                        ->where('m_list_tabel.id', $table_id)
                        ->get()
                        ->getRow();

        if ($row) {
            if (!empty($row->judul_ind)) {
                $row->judul_ind = preg_replace('/,\s*\d{4}(\s*[-–\/]\s*\d{4})?$/u', '', $row->judul_ind);
            }
            if (!empty($row->judul_en)) {
                $row->judul_en = preg_replace('/,\s*\d{4}(\s*[-–\/]\s*\d{4})?$/u', '', $row->judul_en);
            }
        }

        return $row;
    }

    public function getMatchMapping(array $ids): array
    {
        if (empty($ids)) {
            return [];
        }

        $cleanIds = array_values(array_filter(array_map('trim', $ids)));
        if (empty($cleanIds)) {
            return [];
        }

        if ($this->db->tableExists('t_tabel_match')) {
            $rows = $this->db->table('t_tabel_match')
                             ->select('id_api, id_api_new')
                             ->whereIn('id_api', $cleanIds)
                             ->get()
                             ->getResultArray();
            if (!empty($rows)) {
                return $rows;
            }
        }

        if ($this->db->tableExists('m_konfigurasi_api')) {
            return $this->db->table('m_konfigurasi_api')
                            ->select('id_api, id_api as id_api_new')
                            ->whereIn('id_api', $cleanIds)
                            ->get()
                            ->getResultArray();
        }

        return [];
    }

    public function getTableMetadata($table_id = null, $id_api = null)
    {
        if (!empty($table_id) && is_numeric($table_id)) {
            $row = $this->buildMetadataRow((int)$table_id);
            if ($row) {
                return $row;
            }
        }

        if (!empty($id_api)) {
            $idClean = trim((string)$id_api);
            if (strpos($idClean, '?') !== false) {
                $idClean = explode('?', $idClean)[0];
            }
            if (strpos($idClean, 'data/') !== false) {
                $idClean = explode('data/', $idClean)[1];
            }
            $idClean = trim($idClean, '/ ');

            $builder = $this->db->table('m_list_tabel')
                                ->select('m_list_tabel.id')
                                ->join('m_konfigurasi_api ka', 'ka.id_tabel = m_list_tabel.id', 'left')
                                ->groupStart()
                                    ->where('ka.id_api', $idClean)
                                    ->orLike('ka.link_api', 'id=' . $idClean)
                                    ->orLike('ka.link_api', 'data/' . $idClean)
                                ->groupEnd()
                                ->limit(1);
            $found = $builder->get()->getRow();
            if ($found && !empty($found->id)) {
                return $this->buildMetadataRow((int)$found->id);
            }
        }

        return null;
    }

    public function getSheetMetadata($table_id)
    {
        $row = $this->buildMetadataRow($table_id);
        if ($row && !empty($row->link_tabel) && strpos($row->link_tabel, 'docs.google.com/spreadsheets') !== false) {
            return $row;
        }
        return null;
    }

    public function getDynamicTableMetadata($table_id)
    {
        $row = $this->buildMetadataRow($table_id);
        if (!$row) {
            return null;
        }
        if ((int)$row->is_dynamic === 1 || ($row->jenis_sumber ?? '') === 'dinamis' || strpos($row->link_tabel ?? '', 'view_portal_tabel') === false) {
            return $row;
        }
        return null;
    }
}
