<?php

namespace App\Models;

use CodeIgniter\Model;


class M_kelolakegiatan extends Model{
    protected $table="t_data";
    
    function cek($id,$data){
        return $this->db->table("t_data")
                        ->where("id",$id)
                        ->where("data",$data)
                        ->get();
    }
    
    function semua($limit=10,$offset=0,$order_column='',$order_type='asc'){
        $builder = $this->builder();
	    if(empty($order_column) || empty($order_type))
            $builder->orderBy($this->primaryKey,'asc');
        else
            $builder->orderBy($order_column,$order_type);
        return $builder->get($limit,$offset);
    }
    
	function semuabyskpd($limit=10,$offset=0,$order_column='',$order_type='asc'){
	   $skpd = session()->get('level');
       $builder = $this->builder();
	    if(empty($order_column) || empty($order_type))
			{$builder->where("skpd1",$skpd);
			$builder->orWhere("skpd2",$skpd);
            $builder->orderBy($this->primaryKey,'asc');}
        else
			{$builder->where("skpd1",$skpd);
			$builder->orWhere("skpd2",$skpd);
            $builder->orderBy($order_column,$order_type);}
        return $builder->get($limit,$offset);
    }
	
	function jumlah(){
        return $this->db->table($this->table)->countAllResults();
    }
	
    function cekKode($kode){
        return $this->db->table("m_indikator")
                        ->where("kode_indikator",$kode)
                        ->get();
    }
	
	function viewdata($kode){
        $builder = $this->db->table('t_data as d');
        $builder->select('d.data,d.id_kab,k.nama_kab,i.nama_indikator,t.tahun,d.kode_indikator,d.flag,d.id,d.username,d.level');
		$builder->join('m_indikator as i', 'd.kode_indikator = i.kode_indikator');
		$builder->join('m_tahun as t', 'd.tahun = t.id');
		$builder->join('m_kab as k', 'd.id_kab = k.id_kab');	
		$builder->where("d.kode_indikator",$kode);
        return $builder->get();
    }
	
	
	function viewdataringkas($kode){
        $builder = $this->db->table('t_data as d');
        $builder->select('distinct(d.kode_indikator),d.data, i.nama_indikator,t.tahun,d.flag,d.id,d.username,d.level');
		$builder->join('m_indikator as i', 'd.kode_indikator = i.kode_indikator');
		$builder->join('m_tahun as t', 'd.tahun = t.id');
		$builder->where("d.kode_indikator",$kode);
		$builder->where("d.id_kab",'3301');
        return $builder->get();
    }
	
	function viewsdata($kode,$level){
        $builder = $this->db->table('t_data as d');
        $builder->select('d.data,d.id_kab,k.nama_kab,i.nama_indikator,t.tahun,d.kode_indikator,d.flag,d.id,d.username,d.level');
		$builder->join('m_indikator as i', 'd.kode_indikator = i.kode_indikator');
		$builder->join('m_tahun as t', 'd.tahun = t.id');
		$builder->join('m_kab as k', 'd.id_kab = k.id_kab');	
		$builder->where("d.kode_indikator",$kode);
		$builder->where("d.level",$level);
        return $builder->get();
    }
	
	function cekDataEdit($tahun, $kode_indikator){
        $builder = $this->db->table('t_data as d');
        $builder->select('d.data, i.nama_indikator,h.tahun,d.kode_indikator,d.kode_goal,d.kode_target,d.flag,t.nama_target, g.nama_goal,d.id');
		$builder->join('m_indikator as i', 'd.kode_indikator = i.kode_indikator');
		$builder->join('m_tahun as h', 'd.tahun = h.id');
		$builder->join('m_target as t', 'd.kode_target = t.kode_target');
		$builder->join('m_goal as g', 'd.kode_goal = g.kode_goal');
		$builder->where("h.tahun",$tahun);
		$builder->where("d.kode_indikator",$kode_indikator);
		$builder->where("d.id_kab",'3301');
        return $builder->get();
    }
	
	function cekDataEditLengkap($tahun, $kode_indikator){
           return $this->db->query("select d.*,k.nama_kab from t_data as d inner join m_kab as k on d.id_kab=k.id_kab inner join m_tahun as t on d.tahun=t.id where d.kode_indikator=? and t.tahun=?", [$kode_indikator, $tahun]);
    }
	
	function cekData($tahun,$kode_goal,$kode_target,$kode_indikator){
        return $this->db->table('t_data')
                        ->where("tahun",$tahun)
		                ->where("kode_goal",$kode_goal)
		                ->where("kode_target",$kode_target)
		                ->where("kode_indikator",$kode_indikator)
		                ->where("id_kab",'3301')
                        ->get();
    }
    
    function cekId($kode){
        $builder = $this->db->table('m_indikator as i');
		$builder->select('i.*, t.nama_target, g.nama_goal');
		$builder->join('m_target as t', 'i.kode_target = t.kode_target');
		$builder->join('m_goal as g', 'i.kode_goal = g.kode_goal');
		$builder->where("i.kode_indikator",$kode);
		return $builder->get();
    }
    
    function update_record($id,$info){
        $this->db->table("m_indikator")
                 ->where("kode_indikator",$id)
                 ->update($info);
    }
    
	function updatedata($id,$info){
        $this->db->table("t_data")
                 ->where("id",$id)
                 ->update($info);
    }
	
    function inputdata($info){
        $this->db->table("t_data")->insert($info);
    }
    
    function hapus($tahunbeneran,$kode_indikator){
        $this->db->table("t_data")
                 ->where("tahun",$tahunbeneran)
		         ->where("kode_indikator",$kode_indikator)
                 ->delete();
    }
	
	 function verifikasi($kode_indikator,$tahunbeneran,$info){
		$this->db->table("t_data")
                 ->where("tahun",$tahunbeneran)
                 ->where("kode_indikator",$kode_indikator)
                 ->update($info);
    }
	
	function getIndikator($kode){
		$row = $this->db->table('t_data')
                        ->select('kode_indikator')
		                ->where("id",$kode)
                        ->get()
                        ->getRow();
        return $row ? $row->kode_indikator : null;
	}
	
	function getTahun($idtahun)
	{
		$row = $this->db->table('m_tahun')
                        ->select('id')
		                ->where("tahun",$idtahun)
                        ->get()
                        ->getRow();
        return $row ? $row->id : null;
	}

    /**
     * Ambil statistik global, per OPD, dan per Tim untuk Dashboard & Laporan Rekap dalam 1 query ringan
     * dari m_list_tabel + m_unitkerja + agregasi t_status_tahunan per id_tabel (tanpa scan t_nilai_dinamis).
     */
    public function get_dashboard_bundle($th, $filter_unitkerja = null, $filter_teams = null, bool $includeTeams = true): array
    {
        $thDda = (int)$th;

        $whereUnit  = '';
        $unitParams = [];
        if (!empty($filter_unitkerja)) {
            if (is_array($filter_unitkerja)) {
                $cleanUnits = array_values(array_filter($filter_unitkerja));
                if (!empty($cleanUnits)) {
                    $placeholders = implode(',', array_fill(0, count($cleanUnits), '?'));
                    $whereUnit    = " AND mt.id_unitkerja IN ($placeholders) ";
                    $unitParams   = $cleanUnits;
                } else {
                    $whereUnit = ' AND 1=0 ';
                }
            } else {
                $whereUnit  = ' AND mt.id_unitkerja = ? ';
                $unitParams = [$filter_unitkerja];
            }
        }

        $sql = "
            SELECT
                mt.id_unitkerja AS nama_opd,
                m.id_unitkerja AS matched_opd,
                m.unitkerja_ind AS unitkerja_ind,
                m.user_wali AS nama_tim,
                COUNT(mt.id) AS total_tabel,
                SUM(CASE WHEN tt.is_confirm = 1 THEN 1 ELSE 0 END) AS total_acc,
                SUM(CASE WHEN COALESCE(tt.is_confirm, 0) != 1 AND COALESCE(tt.is_periksa, 0) = 1 THEN 1 ELSE 0 END) AS total_menunggu,
                SUM(CASE WHEN COALESCE(tt.is_confirm, 0) = 1 OR COALESCE(tt.is_periksa, 0) = 1 THEN 0 ELSE 1 END) AS total_belum,
                SUM(CASE WHEN COALESCE(tt.is_confirm, 0) = 1 OR COALESCE(tt.is_periksa, 0) = 1 THEN 1 ELSE 0 END) AS total_diisi,
                SUM(CASE WHEN COALESCE(tt.is_confirm, 0) != 1 THEN 1 ELSE 0 END) AS total_belum_acc
            FROM m_list_tabel mt
            LEFT JOIN (
                SELECT
                    id_tabel,
                    MAX(CASE WHEN is_confirm = '1' THEN 1 ELSE 0 END) AS is_confirm,
                    MAX(CASE WHEN is_periksa = 1 THEN 1 ELSE 0 END) AS is_periksa
                FROM t_status_tahunan
                WHERE tahun = ?
                GROUP BY id_tabel
            ) tt ON tt.id_tabel = mt.id
            LEFT JOIN m_unitkerja m ON mt.id_unitkerja = m.id_unitkerja
            WHERE mt.is_active = 1
            {$whereUnit}
            GROUP BY mt.id_unitkerja, m.id_unitkerja, m.unitkerja_ind, m.user_wali
            ORDER BY mt.id_unitkerja ASC
        ";

        $params = array_merge([$thDda], $unitParams);
        $rows   = $this->db->query($sql, $params)->getResult();

        $stats = (object)[
            'total_tabel'   => 0,
            'sudah_acc'     => 0,
            'diisi'         => 0,
            'diisi_waiting' => 0,
            'belum_diisi'   => 0,
            'belum_acc'     => 0,
        ];

        $perOpd       = [];
        $timMap       = [];
        $allowedTeams = null;
        if (is_array($filter_teams)) {
            $allowedTeams = array_values(array_filter($filter_teams));
        } elseif (!empty($filter_teams)) {
            $allowedTeams = [(string)$filter_teams];
        }

        foreach ($rows as $r) {
            $tTotal    = (int)$r->total_tabel;
            $tAcc      = (int)$r->total_acc;
            $tMenunggu = (int)$r->total_menunggu;
            $tBelum    = (int)$r->total_belum;
            $tDiisi    = (int)$r->total_diisi;
            $tBelumAcc = (int)$r->total_belum_acc;

            $stats->total_tabel   += $tTotal;
            $stats->sudah_acc     += $tAcc;
            $stats->diisi         += $tDiisi;
            $stats->diisi_waiting += $tMenunggu;
            $stats->belum_diisi   += $tBelum;
            $stats->belum_acc     += $tBelumAcc;

            if ($r->matched_opd !== null) {
                $perOpd[] = (object)[
                    'nama_opd'          => $r->nama_opd,
                    'unitkerja_ind'     => $r->unitkerja_ind ?: $r->nama_opd,
                    'jumlah_tabel'      => $tTotal,
                    'total_tabel'       => $tTotal,
                    'total_acc'         => $tAcc,
                    'sudah_validasi'    => $tAcc,
                    'total_menunggu'    => $tMenunggu,
                    'menunggu_validasi' => $tMenunggu,
                    'total_belum'       => $tBelum,
                    'belum_isi'         => $tBelum,
                ];

                $timCode = trim((string)($r->nama_tim ?? ''));
                if ($includeTeams && $timCode !== '' && $timCode !== '-') {
                    if ($allowedTeams === null || in_array($timCode, $allowedTeams, true)) {
                        if (!isset($timMap[$timCode])) {
                            $timMap[$timCode] = (object)[
                                'nama_tim'          => $timCode,
                                'user_wali'         => $timCode,
                                'jumlah_tabel'      => 0,
                                'total_tabel'       => 0,
                                'total_acc'         => 0,
                                'sudah_validasi'    => 0,
                                'total_menunggu'    => 0,
                                'menunggu_validasi' => 0,
                                'total_belum'       => 0,
                                'belum_isi'         => 0,
                            ];
                        }
                        $timMap[$timCode]->jumlah_tabel      += $tTotal;
                        $timMap[$timCode]->total_tabel       += $tTotal;
                        $timMap[$timCode]->total_acc         += $tAcc;
                        $timMap[$timCode]->sudah_validasi    += $tAcc;
                        $timMap[$timCode]->total_menunggu    += $tMenunggu;
                        $timMap[$timCode]->menunggu_validasi += $tMenunggu;
                        $timMap[$timCode]->total_belum       += $tBelum;
                        $timMap[$timCode]->belum_isi         += $tBelum;
                    }
                }
            }
        }

        if ($includeTeams && !empty($filter_unitkerja) && $filter_teams === null) {
            $allBundle = $this->get_dashboard_bundle($th, null, null, true);
            $perTim    = $allBundle['per_tim'];
        } elseif ($includeTeams) {
            ksort($timMap, SORT_STRING);
            $perTim = array_values($timMap);
        } else {
            $perTim = [];
        }

        return [
            'stats'   => $stats,
            'per_opd' => $perOpd,
            'per_tim' => $perTim,
        ];
    }

    /**
     * Sinkronisasi ulang t_status_tahunan.is_periksa untuk 1 tahun DDA
     * berdasarkan keberadaan data aktual di t_nilai_dinamis & m_konfigurasi_api.tahun_tersedia.
     */
    public function sync_status_tahunan_for_year(int $ta): int
    {
        $thData    = $ta - 1;
        $thDataStr = (string)$thData;
        $likeYear  = '%' . $thDataStr . '%';

        $this->db->query("
            INSERT INTO t_status_tahunan (id_tabel, tahun, id_unitkerja, is_periksa, is_confirm, catatan)
            SELECT
                mt.id,
                ?,
                '',
                CASE
                    WHEN (mt.jenis_sumber = 'dinamis' OR mi.id IS NOT NULL) THEN
                        CASE WHEN EXISTS (
                            SELECT 1 FROM t_nilai_dinamis nd
                            WHERE nd.id_indikator = mi.id
                              AND nd.tahun_data = ?
                              AND (nd.nilai IS NOT NULL OR (nd.simbol IS NOT NULL AND nd.simbol != ''))
                        ) THEN 1 ELSE 0 END
                    WHEN mt.jenis_sumber = 'api_kominfo' AND (ka.link_api LIKE '%view_portal_tabel%' OR (ka.id_api IS NOT NULL AND ka.id_api != '')) THEN
                        CASE WHEN ka.tahun_tersedia IS NOT NULL AND ka.tahun_tersedia != '' AND (FIND_IN_SET(?, ka.tahun_tersedia) > 0 OR ka.tahun_tersedia LIKE ?) THEN 1 ELSE 0 END
                    ELSE 0
                END AS computed_periksa,
                '0',
                '-'
            FROM m_list_tabel mt
            LEFT JOIN m_indikator_tabel mi ON mi.id_tabel = mt.id
            LEFT JOIN m_konfigurasi_api ka ON ka.id_tabel = mt.id
            WHERE mt.is_active = 1
              AND (
                  (mt.jenis_sumber = 'dinamis' OR mi.id IS NOT NULL)
                  OR (mt.jenis_sumber = 'api_kominfo' AND (ka.link_api LIKE '%view_portal_tabel%' OR (ka.id_api IS NOT NULL AND ka.id_api != '')))
              )
            ON DUPLICATE KEY UPDATE
                is_periksa = VALUES(is_periksa)
        ", [$ta, $thData, $thDataStr, $likeYear]);

        return (int)$this->db->affectedRows();
    }

    public function get_statistik_dashboard($th, $filter_unitkerja = null)
    {
        $thDda = (string)$th;
        $thData = ((int)$th) - 1;
        $thDataStr = (string)$thData;

        $whereUnit = "";
        $unitParams = [];
        if (!empty($filter_unitkerja)) {
            if (is_array($filter_unitkerja)) {
                $cleanUnits = array_values(array_filter($filter_unitkerja));
                if (!empty($cleanUnits)) {
                    $placeholders = implode(',', array_fill(0, count($cleanUnits), '?'));
                    $whereUnit = " AND mt.id_unitkerja IN ($placeholders) ";
                    $unitParams = $cleanUnits;
                } else {
                    $whereUnit = " AND 1=0 ";
                }
            } else {
                $whereUnit = " AND mt.id_unitkerja = ? ";
                $unitParams = [$filter_unitkerja];
            }
        }

        $sql = "
            SELECT 
                COUNT(mt.id) as total_tabel,
                SUM(CASE 
                    WHEN tt.is_confirm = '1' THEN 1 
                    ELSE 0 
                END) as sudah_acc,
                SUM(CASE 
                    WHEN (tt.is_confirm = '1') OR (
                        CASE 
                            WHEN (mt.jenis_sumber = 'dinamis' OR mi.id IS NOT NULL) THEN 
                                CASE WHEN nd.id_indikator IS NOT NULL THEN 1 ELSE 0 END
                            WHEN mt.jenis_sumber = 'api_kominfo' AND (ka.link_api LIKE '%view_portal_tabel%' OR (ka.id_api IS NOT NULL AND ka.id_api != '')) THEN
                                CASE WHEN ka.tahun_tersedia IS NOT NULL AND ka.tahun_tersedia != '' AND (FIND_IN_SET(?, ka.tahun_tersedia) > 0 OR ka.tahun_tersedia LIKE ?) THEN 1 ELSE 0 END
                            WHEN tt.is_periksa = 1 THEN 1
                            ELSE 0
                        END = 1
                    ) THEN 1 
                    ELSE 0 
                END) as diisi,
                SUM(CASE 
                    WHEN (tt.is_confirm IS NULL OR tt.is_confirm != '1') AND (
                        CASE 
                            WHEN (mt.jenis_sumber = 'dinamis' OR mi.id IS NOT NULL) THEN 
                                CASE WHEN nd.id_indikator IS NOT NULL THEN 1 ELSE 0 END
                            WHEN mt.jenis_sumber = 'api_kominfo' AND (ka.link_api LIKE '%view_portal_tabel%' OR (ka.id_api IS NOT NULL AND ka.id_api != '')) THEN
                                CASE WHEN ka.tahun_tersedia IS NOT NULL AND ka.tahun_tersedia != '' AND (FIND_IN_SET(?, ka.tahun_tersedia) > 0 OR ka.tahun_tersedia LIKE ?) THEN 1 ELSE 0 END
                            WHEN tt.is_periksa = 1 THEN 1
                            ELSE 0
                        END = 1
                    ) THEN 1 
                    ELSE 0 
                END) as diisi_waiting,
                SUM(CASE 
                    WHEN (tt.is_confirm = '1') OR (
                        CASE 
                            WHEN (mt.jenis_sumber = 'dinamis' OR mi.id IS NOT NULL) THEN 
                                CASE WHEN nd.id_indikator IS NOT NULL THEN 1 ELSE 0 END
                            WHEN mt.jenis_sumber = 'api_kominfo' AND (ka.link_api LIKE '%view_portal_tabel%' OR (ka.id_api IS NOT NULL AND ka.id_api != '')) THEN
                                CASE WHEN ka.tahun_tersedia IS NOT NULL AND ka.tahun_tersedia != '' AND (FIND_IN_SET(?, ka.tahun_tersedia) > 0 OR ka.tahun_tersedia LIKE ?) THEN 1 ELSE 0 END
                            WHEN tt.is_periksa = 1 THEN 1
                            ELSE 0
                        END = 1
                    ) THEN 0 
                    ELSE 1 
                END) as belum_diisi,
                SUM(CASE 
                    WHEN tt.is_confirm IS NULL OR tt.is_confirm != '1' THEN 1 
                    ELSE 0 
                END) as belum_acc
            FROM m_list_tabel mt
            LEFT JOIN t_status_tahunan tt ON tt.id_tabel = mt.id AND tt.tahun = ?
            LEFT JOIN m_indikator_tabel mi ON mi.id_tabel = mt.id
            LEFT JOIN (
                SELECT DISTINCT id_indikator 
                FROM t_nilai_dinamis 
                WHERE tahun_data = ? AND (nilai IS NOT NULL OR (simbol IS NOT NULL AND simbol != ''))
            ) nd ON nd.id_indikator = mi.id
            LEFT JOIN m_konfigurasi_api ka ON ka.id_tabel = mt.id
            WHERE mt.is_active = 1
            $whereUnit
        ";

        $baseParams = [
            $thDataStr, "%$thDataStr%",
            $thDataStr, "%$thDataStr%",
            $thDataStr, "%$thDataStr%",
            $thDda, $thData
        ];
        $params = array_merge($baseParams, $unitParams);

        return $this->db->query($sql, $params)->getRow();
    }

    public function get_statistik_per_opd($th, $filter_unitkerja = null)
    {
        $thDda = (string)$th;
        $thData = ((int)$th) - 1;
        $thDataStr = (string)$thData;

        $whereUnit = "";
        $unitParams = [];
        if (!empty($filter_unitkerja)) {
            if (is_array($filter_unitkerja)) {
                $cleanUnits = array_values(array_filter($filter_unitkerja));
                if (!empty($cleanUnits)) {
                    $placeholders = implode(',', array_fill(0, count($cleanUnits), '?'));
                    $whereUnit = " AND m.id_unitkerja IN ($placeholders) ";
                    $unitParams = $cleanUnits;
                } else {
                    $whereUnit = " AND 1=0 ";
                }
            } else {
                $whereUnit = " AND m.id_unitkerja = ? ";
                $unitParams = [$filter_unitkerja];
            }
        }

        $sql = "
            SELECT 
                m.id_unitkerja as nama_opd,
                COUNT(mt.id) as total_tabel,
                SUM(CASE 
                    WHEN tt.is_confirm = '1' THEN 1 
                    ELSE 0 
                END) as total_acc,
                SUM(CASE 
                    WHEN (tt.is_confirm IS NULL OR tt.is_confirm != '1') AND (
                        CASE 
                            WHEN (mt.jenis_sumber = 'dinamis' OR mi.id IS NOT NULL) THEN 
                                CASE WHEN nd.id_indikator IS NOT NULL THEN 1 ELSE 0 END
                            WHEN mt.jenis_sumber = 'api_kominfo' AND (ka.link_api LIKE '%view_portal_tabel%' OR (ka.id_api IS NOT NULL AND ka.id_api != '')) THEN
                                CASE WHEN ka.tahun_tersedia IS NOT NULL AND ka.tahun_tersedia != '' AND (FIND_IN_SET(?, ka.tahun_tersedia) > 0 OR ka.tahun_tersedia LIKE ?) THEN 1 ELSE 0 END
                            WHEN tt.is_periksa = 1 THEN 1
                            ELSE 0
                        END = 1
                    ) THEN 1 
                    ELSE 0 
                END) as total_menunggu,
                SUM(CASE 
                    WHEN (tt.is_confirm = '1') OR (
                        CASE 
                            WHEN (mt.jenis_sumber = 'dinamis' OR mi.id IS NOT NULL) THEN 
                                CASE WHEN nd.id_indikator IS NOT NULL THEN 1 ELSE 0 END
                            WHEN mt.jenis_sumber = 'api_kominfo' AND (ka.link_api LIKE '%view_portal_tabel%' OR (ka.id_api IS NOT NULL AND ka.id_api != '')) THEN
                                CASE WHEN ka.tahun_tersedia IS NOT NULL AND ka.tahun_tersedia != '' AND (FIND_IN_SET(?, ka.tahun_tersedia) > 0 OR ka.tahun_tersedia LIKE ?) THEN 1 ELSE 0 END
                            WHEN tt.is_periksa = 1 THEN 1
                            ELSE 0
                        END = 1
                    ) THEN 0 
                    ELSE 1 
                END) as total_belum
            FROM m_list_tabel mt
            JOIN m_unitkerja m ON mt.id_unitkerja = m.id_unitkerja
            LEFT JOIN t_status_tahunan tt ON tt.id_tabel = mt.id AND tt.tahun = ?
            LEFT JOIN m_indikator_tabel mi ON mi.id_tabel = mt.id
            LEFT JOIN (
                SELECT DISTINCT id_indikator 
                FROM t_nilai_dinamis 
                WHERE tahun_data = ? AND (nilai IS NOT NULL OR (simbol IS NOT NULL AND simbol != ''))
            ) nd ON nd.id_indikator = mi.id
            LEFT JOIN m_konfigurasi_api ka ON ka.id_tabel = mt.id
            WHERE mt.is_active = 1
            $whereUnit
            GROUP BY m.id_unitkerja
            ORDER BY m.id_unitkerja ASC
        ";

        $baseParams = [
            $thDataStr, "%$thDataStr%",
            $thDataStr, "%$thDataStr%",
            $thDda, $thData
        ];
        $params = array_merge($baseParams, $unitParams);

        return $this->db->query($sql, $params)->getResult();
    }

    public function get_statistik_per_tim($th, $filter_teams = null)
    {
        $thDda = (string)$th;
        $thData = ((int)$th) - 1;
        $thDataStr = (string)$thData;

        $whereTim = "";
        $timParams = [];
        if (!empty($filter_teams)) {
            if (is_array($filter_teams)) {
                $cleanTeams = array_values(array_filter($filter_teams));
                if (!empty($cleanTeams)) {
                    $placeholders = implode(',', array_fill(0, count($cleanTeams), '?'));
                    $whereTim = " AND m.user_wali IN ($placeholders) ";
                    $timParams = $cleanTeams;
                } else {
                    $whereTim = " AND 1=0 ";
                }
            } else {
                $whereTim = " AND m.user_wali = ? ";
                $timParams = [$filter_teams];
            }
        }

        $sql = "
            SELECT 
                m.user_wali as nama_tim,
                COUNT(mt.id) as total_tabel,
                SUM(CASE 
                    WHEN tt.is_confirm = '1' THEN 1 
                    ELSE 0 
                END) as total_acc,
                SUM(CASE 
                    WHEN (tt.is_confirm IS NULL OR tt.is_confirm != '1') AND (
                        CASE 
                            WHEN (mt.jenis_sumber = 'dinamis' OR mi.id IS NOT NULL) THEN 
                                CASE WHEN nd.id_indikator IS NOT NULL THEN 1 ELSE 0 END
                            WHEN mt.jenis_sumber = 'api_kominfo' AND (ka.link_api LIKE '%view_portal_tabel%' OR (ka.id_api IS NOT NULL AND ka.id_api != '')) THEN
                                CASE WHEN ka.tahun_tersedia IS NOT NULL AND ka.tahun_tersedia != '' AND (FIND_IN_SET(?, ka.tahun_tersedia) > 0 OR ka.tahun_tersedia LIKE ?) THEN 1 ELSE 0 END
                            WHEN tt.is_periksa = 1 THEN 1
                            ELSE 0
                        END = 1
                    ) THEN 1 
                    ELSE 0 
                END) as total_menunggu,
                SUM(CASE 
                    WHEN (tt.is_confirm = '1') OR (
                        CASE 
                            WHEN (mt.jenis_sumber = 'dinamis' OR mi.id IS NOT NULL) THEN 
                                CASE WHEN nd.id_indikator IS NOT NULL THEN 1 ELSE 0 END
                            WHEN mt.jenis_sumber = 'api_kominfo' AND (ka.link_api LIKE '%view_portal_tabel%' OR (ka.id_api IS NOT NULL AND ka.id_api != '')) THEN
                                CASE WHEN ka.tahun_tersedia IS NOT NULL AND ka.tahun_tersedia != '' AND (FIND_IN_SET(?, ka.tahun_tersedia) > 0 OR ka.tahun_tersedia LIKE ?) THEN 1 ELSE 0 END
                            WHEN tt.is_periksa = 1 THEN 1
                            ELSE 0
                        END = 1
                    ) THEN 0 
                    ELSE 1 
                END) as total_belum
            FROM m_unitkerja m
            JOIN m_list_tabel mt ON m.id_unitkerja = mt.id_unitkerja
            LEFT JOIN t_status_tahunan tt ON tt.id_tabel = mt.id AND tt.tahun = ?
            LEFT JOIN m_indikator_tabel mi ON mi.id_tabel = mt.id
            LEFT JOIN (
                SELECT DISTINCT id_indikator 
                FROM t_nilai_dinamis 
                WHERE tahun_data = ? AND (nilai IS NOT NULL OR (simbol IS NOT NULL AND simbol != ''))
            ) nd ON nd.id_indikator = mi.id
            LEFT JOIN m_konfigurasi_api ka ON ka.id_tabel = mt.id
            WHERE mt.is_active = 1
              AND m.user_wali IS NOT NULL AND m.user_wali != '' AND m.user_wali != '-'
            $whereTim
            GROUP BY m.user_wali
            ORDER BY m.user_wali ASC
        ";

        $baseParams = [
            $thDataStr, "%$thDataStr%",
            $thDataStr, "%$thDataStr%",
            $thDda, $thData
        ];
        $params = array_merge($baseParams, $timParams);

        return $this->db->query($sql, $params)->getResult();
    }

    public function get_progress($ta, $id_unitkerja = null)
    {
        $thDda = (string)$ta;
        $thData = ((int)$ta) - 1;
        $thDataStr = (string)$thData;
        $whereOpd = '';
        $params = [
            $thDataStr, "%$thDataStr%",
            $thDataStr, "%$thDataStr%",
            $thDataStr, "%$thDataStr%",
            $thDda, $thData
        ];
        if (!empty($id_unitkerja)) {
            $whereOpd = " AND mt.id_unitkerja = ? ";
            $params[] = $id_unitkerja;
        }

        $sql = "
            SELECT 
                COUNT(mt.id) as total_tabel,
                SUM(CASE 
                    WHEN tt.is_confirm = '1' THEN 1 
                    ELSE 0 
                END) as sudah_acc,
                SUM(CASE 
                    WHEN (tt.is_confirm = '1') OR (
                        CASE 
                            WHEN (mt.jenis_sumber = 'dinamis' OR mi.id IS NOT NULL) THEN 
                                CASE WHEN nd.id_indikator IS NOT NULL THEN 1 ELSE 0 END
                            WHEN mt.jenis_sumber = 'api_kominfo' AND (ka.link_api LIKE '%view_portal_tabel%' OR (ka.id_api IS NOT NULL AND ka.id_api != '')) THEN
                                CASE WHEN ka.tahun_tersedia IS NOT NULL AND ka.tahun_tersedia != '' AND (FIND_IN_SET(?, ka.tahun_tersedia) > 0 OR ka.tahun_tersedia LIKE ?) THEN 1 ELSE 0 END
                            WHEN tt.is_periksa = 1 THEN 1
                            ELSE 0
                        END = 1
                    ) THEN 1 
                    ELSE 0 
                END) as diisi,
                SUM(CASE 
                    WHEN (tt.is_confirm IS NULL OR tt.is_confirm != '1') AND (
                        CASE 
                            WHEN (mt.jenis_sumber = 'dinamis' OR mi.id IS NOT NULL) THEN 
                                CASE WHEN nd.id_indikator IS NOT NULL THEN 1 ELSE 0 END
                            WHEN mt.jenis_sumber = 'api_kominfo' AND (ka.link_api LIKE '%view_portal_tabel%' OR (ka.id_api IS NOT NULL AND ka.id_api != '')) THEN
                                CASE WHEN ka.tahun_tersedia IS NOT NULL AND ka.tahun_tersedia != '' AND (FIND_IN_SET(?, ka.tahun_tersedia) > 0 OR ka.tahun_tersedia LIKE ?) THEN 1 ELSE 0 END
                            WHEN tt.is_periksa = 1 THEN 1
                            ELSE 0
                        END = 1
                    ) THEN 1 
                    ELSE 0 
                END) as diisi_waiting,
                SUM(CASE 
                    WHEN (tt.is_confirm = '1') OR (
                        CASE 
                            WHEN (mt.jenis_sumber = 'dinamis' OR mi.id IS NOT NULL) THEN 
                                CASE WHEN nd.id_indikator IS NOT NULL THEN 1 ELSE 0 END
                            WHEN mt.jenis_sumber = 'api_kominfo' AND (ka.link_api LIKE '%view_portal_tabel%' OR (ka.id_api IS NOT NULL AND ka.id_api != '')) THEN
                                CASE WHEN ka.tahun_tersedia IS NOT NULL AND ka.tahun_tersedia != '' AND (FIND_IN_SET(?, ka.tahun_tersedia) > 0 OR ka.tahun_tersedia LIKE ?) THEN 1 ELSE 0 END
                            WHEN tt.is_periksa = 1 THEN 1
                            ELSE 0
                        END = 1
                    ) THEN 0 
                    ELSE 1 
                END) as belum_diisi
            FROM m_list_tabel mt
            LEFT JOIN t_status_tahunan tt ON tt.id_tabel = mt.id AND tt.tahun = ?
            LEFT JOIN m_indikator_tabel mi ON mi.id_tabel = mt.id
            LEFT JOIN (
                SELECT DISTINCT id_indikator 
                FROM t_nilai_dinamis 
                WHERE tahun_data = ? AND (nilai IS NOT NULL OR (simbol IS NOT NULL AND simbol != ''))
            ) nd ON nd.id_indikator = mi.id
            LEFT JOIN m_konfigurasi_api ka ON ka.id_tabel = mt.id
            WHERE mt.is_active = 1
            $whereOpd
        ";

        return $this->db->query($sql, $params)->getRow();
    }
}