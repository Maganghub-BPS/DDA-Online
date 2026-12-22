<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Libraries\ActivityLogService;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;



class Admin extends BaseController
{
	public $m_kelolakegiatan;
	public $upload;

	private function isSuperAdminLevel(?string $level): bool
	{
		$lvl = strtolower(trim((string) $level));
		return in_array($lvl, ['super admin', 'superadmin'], true);
	}

	/**
	 * Validasi ekstensi, ukuran, MIME asli, dan magic bytes berkas unggahan langsung.
	 */
	private function validateUploadedAsset(
		\CodeIgniter\HTTP\Files\UploadedFile $file,
		array $allowedExts,
		array $allowedMimes,
		int $maxBytes,
		string $magicPrefix = ''
	): ?string {
		$ext = strtolower((string) ($file->getClientExtension() ?: $file->getExtension()));
		if (!in_array($ext, $allowedExts, true)) {
			return 'Ekstensi berkas tidak valid! Hanya diizinkan: .' . implode(', .', $allowedExts) . '.';
		}

		if ($file->getSize() > $maxBytes) {
			$maxMb = round($maxBytes / (1024 * 1024), 1);
			return "Ukuran berkas melebihi batas maksimal ({$maxMb} MB).";
		}

		$realMime = strtolower((string) $file->getMimeType());
		if (!in_array($realMime, $allowedMimes, true)) {
			return 'Tipe konten berkas tidak sesuai dengan format yang diizinkan.';
		}

		if ($magicPrefix !== '') {
			$head = (string) @file_get_contents($file->getTempName(), false, null, 0, strlen($magicPrefix));
			if ($head !== $magicPrefix) {
				return 'Isi berkas tidak sesuai dengan format dokumen yang diharapkan.';
			}
		}

		return null;
	}

	public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
	{
		parent::initController($request, $response, $logger);
		date_default_timezone_set('Asia/Jakarta');
		//$this->load->library('encryption'); //in controller
		$this->load->library('MyPHPMailer');
		$this->load->helper('url');
	}

	public function index()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}


		$ta = $this->session->get('admin_ta');
		if (empty($ta)) {
			$ta = date('Y');
		}

		$unitkerjalogin = $this->session->get('admin_unitkerja');
		$user_level     = strtolower(trim((string)$this->session->get('admin_level')));
		$user_id        = (int)$this->session->get('admin_id');
		$username       = $this->session->get('admin_user');

		$filter_unitkerja = null;
		$filter_teams     = null;
		$user_role_scope  = 'admin';
		$scope_label      = 'Provinsi Jawa Tengah';

		// 1. Walidata (OPD di luar BPS / bukan level admin/kominfo)
		if ($unitkerjalogin != 'bps' && !in_array($user_level, ['admin', 'super admin', 'superadmin', 'kominfo'])) {
			$user_role_scope  = 'walidata';
			$filter_unitkerja = [$unitkerjalogin];
			$filter_teams     = ['__NONE__'];
			$unit_row = $this->db->table('m_unitkerja')->where('id_unitkerja', $unitkerjalogin)->get()->getRow();
			$scope_label = $unit_row->unitkerja_ind ?? strtoupper((string)$unitkerjalogin);
		}
		// 2. LO (Liaison Officer BPS)
		else if ($user_level == 'lo') {
			$user_role_scope = 'lo';
			$user_teams = $this->db->query("SELECT kode_tim FROM t_tim_anggota WHERE id_admin = ?", [$user_id])->getResultArray();
			$team_codes = array_filter(array_column($user_teams, 'kode_tim'));
			if (!empty($username) && !in_array($username, $team_codes)) {
				$is_wali = $this->db->query("SELECT 1 FROM m_unitkerja WHERE user_wali = ? LIMIT 1", [$username])->getNumRows();
				if ($is_wali > 0) {
					$team_codes[] = $username;
				}
			}

			if (!empty($team_codes)) {
				$filter_teams = $team_codes;
				$in_clause = implode(',', array_fill(0, count($team_codes), '?'));
				$opd_binaan = $this->db->query("SELECT id_unitkerja FROM m_unitkerja WHERE user_wali IN ($in_clause)", $team_codes)->getResultArray();
				$filter_unitkerja = !empty($opd_binaan) ? array_column($opd_binaan, 'id_unitkerja') : ['__NONE__'];
				$scope_label = 'OPD Binaan Tim ' . strtoupper(implode(', ', $team_codes));
			} else {
				$filter_unitkerja = ['__NONE__'];
				$filter_teams     = ['__NONE__'];
				$scope_label      = 'Belum memiliki tim binaan';
			}
		}
		// 3. Supervisor (SPV BPS)
		else if ($user_level == 'spv') {
			$user_role_scope = 'spv';
			$opd_spv = $this->db->query("SELECT id_unitkerja FROM m_unitkerja WHERE user_spv = ?", [$username])->getResultArray();
			$filter_unitkerja = !empty($opd_spv) ? array_column($opd_spv, 'id_unitkerja') : ['__NONE__'];
			$filter_teams     = null;
			$scope_label      = 'OPD Binaan SPV ' . $username;
		}
		// 4. Admin / Super Admin / Kominfo (Default: Akses Seluruh Data)
		else {
			$user_role_scope  = 'admin';
			$filter_unitkerja = null;
			$filter_teams     = null;
			$scope_label      = 'Provinsi Jawa Tengah';
		}

		$this->load->model('m_kelolakegiatan');
		$bundle = $this->m_kelolakegiatan->get_dashboard_bundle(
			$ta,
			$filter_unitkerja,
			$filter_teams,
			$user_role_scope !== 'walidata'
		);
		$stats    = $bundle['stats'];
		$data_opd = $bundle['per_opd'];
		$data_tim = $bundle['per_tim'];

		$a['stat_diisi']         = (int) ($stats->diisi ?? 0);
		$a['stat_belum_diisi']   = (int) ($stats->belum_diisi ?? 0);
		$a['stat_sudah_acc']     = (int) ($stats->sudah_acc ?? 0);
		$a['stat_belum_acc']     = (int) ($stats->belum_acc ?? 0);
		$a['stat_diisi_waiting'] = (int) ($stats->diisi_waiting ?? 0);
		$a['stat_total']         = (int) ($stats->total_tabel ?? 0);

		$nama_opd = array();
		$opd_acc = array();
		$opd_menunggu = array();
		$opd_belum = array();

		if (!empty($data_opd)) {
			foreach ($data_opd as $row) {
				$nama_opd[]     = $row->nama_opd;
				$opd_acc[]      = (int) $row->total_acc;
				$opd_menunggu[] = (int) $row->total_menunggu;
				$opd_belum[]    = (int) $row->total_belum;
			}
		}

		$a['grafik_opd_nama']     = json_encode($nama_opd);
		$a['grafik_opd_acc']      = json_encode($opd_acc);
		$a['grafik_opd_menunggu'] = json_encode($opd_menunggu);
		$a['grafik_opd_belum']    = json_encode($opd_belum);

		$nama_tim = array();
		$tim_acc = array();
		$tim_menunggu = array();
		$tim_belum = array();

		if (!empty($data_tim)) {
			foreach ($data_tim as $row) {
				$nama_tim[]     = strtoupper($row->nama_tim);
				$tim_acc[]      = (int) $row->total_acc;
				$tim_menunggu[] = (int) $row->total_menunggu;
				$tim_belum[]    = (int) $row->total_belum;
			}
		}
		$a['grafik_tim_nama']     = json_encode($nama_tim);
		$a['grafik_tim_acc']      = json_encode($tim_acc);
		$a['grafik_tim_menunggu'] = json_encode($tim_menunggu);
		$a['grafik_tim_belum']    = json_encode($tim_belum);

		$a['user_role_scope']      = $user_role_scope;
		$a['scope_label']          = $scope_label;
		$a['is_bps']               = ($unitkerjalogin == 'bps');
		$a['can_review_usulan']    = can('master_tabel');
		$a['pending_usulan_count'] = 0;
		if ($a['can_review_usulan'] && $this->db->tableExists('m_master_tabel_usulan')) {
			$a['pending_usulan_count'] = (int) ($this->db->table('m_master_tabel_usulan')->where('is_setujui', '0')->countAllResults() ?? 0);
		}

		$a['page']	= "d_amain";
		return view('admin/index', $a);
	}

	public function kalender()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}


		$a['page']	= "f_kalender";

		return view('admin/index', $a);
	}

	public function pengguna()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}

		if (!can('pengguna')) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert"><i class="bi bi-shield-x me-2"></i>Akses ditolak: Menu Instansi Pengguna hanya untuk Super Admin.</div>');
			return redirect()->to('admin');
		}


		//ambil variabel URL
		$mau_ke					= $this->uri->segment(3);

		//ambil variabel Postingan
		$idp					= $this->input->post('idp');
		$nama					= trim((string) ($this->input->post('nama') ?? ''));
		$alamat					= $this->input->post('alamat');
		$kepsek					= $this->input->post('kepsek');
		$nip_kepsek				= $this->input->post('nip_kepsek');

		$cari					= $this->input->post('q');

		//upload config 
		$config['upload_path'] 		= './upload';
		$config['allowed_types'] 	= 'gif|jpg|png|pdf|doc|docx';
		$config['max_size']			= '2000';
		$config['max_width']  		= '3000';
		$config['max_height'] 		= '3000';

		$this->load->library('upload', $config);

		if ($mau_ke == "act_edt") {
			if ($this->upload->do_upload('logo')) {
				$up_data	 	= $this->upload->data();

				$this->db->query("UPDATE tr_instansi SET nama = ?, alamat = ?, kepsek = ?, nip_kepsek = ?, logo = ? WHERE id = ?", [$nama, $alamat, $kepsek, $nip_kepsek, $up_data['file_name'], $idp]);
			} else {
				$this->db->query("UPDATE tr_instansi SET nama = ?, alamat = ?, kepsek = ?, nip_kepsek = ? WHERE id = ?", [$nama, $alamat, $kepsek, $nip_kepsek, $idp]);
			}

			$this->session->remove('cached_instansi_config');
			$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Data has been updated</div>");
			return redirect()->to('admin/pengguna');
		} else {
			$a['data']		= $this->db->query("SELECT * FROM tr_instansi WHERE id = '1' LIMIT 1")->getRow();
			$a['page']		= "f_pengguna";
		}

		return view('admin/index', $a);
	}

	public function manage_admin()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}

		if (!can('manage_admin')) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert"><i class="bi bi-shield-x me-2"></i>Akses ditolak: Menu Manajemen Admin hanya untuk Super Admin.</div>');
			return redirect()->to('admin');
		}


		/* pagination dinonaktifkan: seluruh data admin ditampilkan dan di-scroll di dalam kontainer */
		$a['pagi'] = '';

		//ambil variabel URL
		$mau_ke					= $this->uri->segment(3);
		$idu					= $this->uri->segment(4);

		$cari					= $this->input->post('q');

		//ambil variabel Postingan
		$idp					= $this->input->post('idp');
		$username				= trim((string) ($this->input->post('username') ?? ''));
		$rawPass				= (string) ($this->input->post('password') ?? '');
		$rawPass2				= (string) ($this->input->post('password2') ?? '');
		$password				= md5($rawPass);
		$nama					= trim((string) ($this->input->post('nama') ?? ''));
		$nip					= $this->input->post('nip');
		$level					= $this->input->post('level');
		$unitkerja				= $this->input->post('unitkerja');
		$email					= strtolower(trim((string) ($this->input->post('email') ?? '')));
		$foto					= \App\Libraries\BpsSsoService::sanitizePhotoUrl((string) ($this->input->post('foto') ?? ''));
		$cari					= $this->input->post('q');
		$currentAdminId			= (int) $this->session->get('admin_id');


		if ($mau_ke == "del") {
			if (strtolower($this->request->getMethod()) !== 'post') {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Permintaan hapus admin harus melalui tombol Hapus yang sah.</div>");
				return redirect()->to('admin/manage_admin');
			}

			$targetId = (int) ($this->request->getPost('id') ?: $idu);
			$target = $this->db->query("SELECT id, username, nama, level, email FROM t_admin WHERE id = ? LIMIT 1", [$targetId])->getRow();
			if (!$target) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Akun admin tidak ditemukan.</div>");
				return redirect()->to('admin/manage_admin');
			}
			if ($targetId === $currentAdminId) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Anda tidak dapat menghapus akun Anda sendiri.</div>");
				return redirect()->to('admin/manage_admin');
			}
			if ($this->isSuperAdminLevel($target->level)) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Sesama akun Super Admin tidak dapat dihapus.</div>");
				return redirect()->to('admin/manage_admin');
			}

			$this->db->query("DELETE FROM t_admin WHERE id = ?", [$targetId]);
			ActivityLogService::record('user', 'Hapus User', 'Menghapus akun user ' . ($target->nama ?: $target->username) . ' (@' . $target->username . ')', [
				'status'      => 'warning',
				'target_type' => 'user',
				'target_id'   => (string)$targetId,
				'metadata'    => [
					'Username' => (string)$target->username,
					'Nama'     => (string)$target->nama,
					'Role'     => (string)$target->level,
					'Email'    => (string)($target->email ?? ''),
				],
			]);
			$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Data has been deleted </div>");
			return redirect()->to('admin/manage_admin');
		} else if ($mau_ke == "cari") {
			$a['data']		= $this->db->query("SELECT id, username, nama, nip, email, foto, id_unitkerja, level FROM t_admin WHERE nama LIKE ? ORDER BY id DESC", ['%' . $cari . '%'])->getResult();
			$a['page']		= "l_manage_admin";
		} else if ($mau_ke == "add" || $mau_ke == "edt") {
			return redirect()->to('admin/manage_admin');
		} else if ($mau_ke == "act_add") {
			$accountType = ($this->input->post('account_type') === 'sso') ? 'sso' : 'local';
			$cek_user_exist = $this->db->query("SELECT username FROM t_admin WHERE username = ?", [$username])->getNumRows();

			if (strlen($username) < 4 || strlen($username) > 100 || !preg_match('/^[a-zA-Z0-9._@-]+$/', $username)) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Username minimal 4 karakter dan hanya boleh huruf, angka, titik, garis bawah, @, atau strip.</div>");
				return redirect()->to('admin/manage_admin');
			} else if ($accountType === 'local' && ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL))) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Email Google yang valid wajib diisi.</div>");
				return redirect()->to('admin/manage_admin');
			} else if ($accountType === 'local' && str_ends_with($email, '@bps.go.id')) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Email @bps.go.id harus didaftarkan melalui tab SSO BPS.</div>");
				return redirect()->to('admin/manage_admin');
			} else if ($accountType === 'local' && $rawPass !== '' && $rawPass !== $rawPass2) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Konfirmasi password tidak cocok.</div>");
				return redirect()->to('admin/manage_admin');
			} else if ($cek_user_exist > 0) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Username telah dipakai. Ganti yang lain..!</div>");
				return redirect()->to('admin/manage_admin');
			} else {
				if ($accountType === 'sso') {
					// Akun SSO tidak memakai password lokal MD5 (panjang > 32 char agar tidak bisa login lokal)
					$password = '!SSO!' . bin2hex(random_bytes(24));
					$unitkerja = 'bps';
				} else {
					if ($nama === '') {
						$nama = $username;
					}
					if (empty($level)) {
						$level = 'walidata';
					}
					if (!str_ends_with($email, '@bps.go.id')) {
						$dupEmail = $this->db->query("SELECT id FROM t_admin WHERE LOWER(TRIM(email)) = ? LIMIT 1", [$email])->getNumRows();
						if ($dupEmail > 0) {
							$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Email Google tersebut sudah terdaftar pada akun lain.</div>");
							return redirect()->to('admin/manage_admin');
						}
					}
					if ($rawPass === '') {
						// Akun Google tanpa password lokal MD5
						$password = '!GOOGLE!' . bin2hex(random_bytes(24));
					}
				}
				$this->db->query("INSERT INTO t_admin (username, password, nama, nip, level, id_unitkerja, email, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?)", [$username, $password, $nama, $nip, $level, $unitkerja, $email, $foto !== '' ? $foto : null]);
				$newUserId = (int)$this->db->insertID();
				$jenisAkun = $accountType === 'sso' ? 'SSO BPS' : ($rawPass === '' ? 'Google' : 'Lokal');
				ActivityLogService::record('user', 'Tambah User', "Menambahkan user baru {$nama} (@{$username}) dengan role {$level}", [
					'target_type' => 'user',
					'target_id'   => (string)$newUserId,
					'metadata'    => [
						'Jenis Akun' => $jenisAkun,
						'Username'   => $username,
						'Role'       => $level,
						'Instansi'   => (string)$unitkerja,
						'Email'      => $email,
					],
				]);
				$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Data has been added</div>");
			}

			return redirect()->to('admin/manage_admin');
		} else if ($mau_ke == "act_edt") {
			$target = $this->db->query("SELECT * FROM t_admin WHERE id = ? LIMIT 1", [(int) $idp])->getRow();
			if (!$target) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Akun admin tidak ditemukan.</div>");
				return redirect()->to('admin/manage_admin');
			}
			if ($this->isSuperAdminLevel($target->level) && (int) $target->id !== $currentAdminId) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Anda tidak memiliki izin mengubah akun Super Admin lain.</div>");
				return redirect()->to('admin/manage_admin');
			}
			if ((int) $target->id === $currentAdminId) {
				$level = $target->level;
			}

			if (strlen($username) < 4) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Username minimal 4 huruf</div>");
				return redirect()->to('admin/manage_admin');
			}

			$fotoToSave = ($foto !== '') ? $foto : ($target->foto ?? null);
			$oldEmail = strtolower(trim((string) ($target->email ?? '')));
			$emailChanged = ($email !== $oldEmail);

			if ($email !== '' && $emailChanged && !str_ends_with($email, '@bps.go.id')) {
				$dupEmail = $this->db->query("SELECT id FROM t_admin WHERE LOWER(TRIM(email)) = ? AND id != ? LIMIT 1", [$email, (int) $idp])->getNumRows();
				if ($dupEmail > 0) {
					$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Email Google tersebut sudah dipakai oleh akun lain.</div>");
					return redirect()->to('admin/manage_admin');
				}
			}

			// Reset google_id saat email diganti agar PIC pengganti dapat menautkan akun Google barunya
			$googleIdToSave = $emailChanged ? null : ($target->google_id ?? null);

			if ($rawPass === '-' || $rawPass === '') {
				$this->db->query("UPDATE t_admin SET username = ?, nama = ?, nip = ?, level = ?, email = ?, google_id = ?, id_unitkerja = ?, foto = ? WHERE id = ?", [$username, $nama, $nip, $level, $email, $googleIdToSave, $unitkerja, $fotoToSave, $idp]);
			} else {
				if ($rawPass !== $rawPass2) {
					$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Konfirmasi password baru tidak cocok.</div>");
					return redirect()->to('admin/manage_admin');
				}
				$this->db->query("UPDATE t_admin SET username = ?, password = ?, nama = ?, nip = ?, level = ?, email = ?, google_id = ?, id_unitkerja = ?, foto = ? WHERE id = ?", [$username, $password, $nama, $nip, $level, $email, $googleIdToSave, $unitkerja, $fotoToSave, $idp]);
			}

			$roleChanged = strtolower((string)$target->level) !== strtolower((string)$level);
			$aksiUser    = $roleChanged ? 'Ubah Role' : 'Edit User';
			$descUser    = $roleChanged
				? "Mengubah level akses user {$nama} (@{$username}) dari {$target->level} menjadi {$level}"
				: "Memperbarui data akun user {$nama} (@{$username})";
			ActivityLogService::record('user', $aksiUser, $descUser, [
				'target_type' => 'user',
				'target_id'   => (string)$idp,
				'metadata'    => [
					'Target User'  => "{$nama} (@{$username})",
					'Role Sebelum' => (string)$target->level,
					'Role Sesudah' => (string)$level,
					'Email Diubah' => $emailChanged ? 'Ya' : 'Tidak',
				],
			]);

			$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Data has been updated </div>");
			return redirect()->to('admin/manage_admin');
		} else {
			$sso = new \App\Libraries\BpsSsoService();
			$googleAuth = new \App\Libraries\GoogleAuthService();
			$a['data']                      = $this->db->query("SELECT id, username, nama, nip, email, foto, id_unitkerja, level FROM t_admin ORDER BY id ASC")->getResult();
			$a['page']                      = "l_manage_admin";
			$a['login_methods']             = $sso->getLoginMethods($this->db);
			$a['sso_oidc_configured']       = $sso->isOidcConfigured();
			$a['sso_apiconnect_configured'] = $sso->isApiConnectConfigured();
			$a['google_oauth_configured']   = $googleAuth->isConfigured();
			$a['is_superadmin']             = $this->isSuperAdminLevel($this->session->get('admin_level'));
		}

		return view('admin/index', $a);
	}

	/**
	 * Simpan pengaturan sakelar metode login SSO (khusus Super Admin).
	 */
	public function save_login_methods()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			if ($this->request->isAJAX()) {
				return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Sesi login berakhir.']);
			}
			return redirect()->to("admin/login");
		}

		if (!$this->isSuperAdminLevel($this->session->get('admin_level'))) {
			if ($this->request->isAJAX()) {
				return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Akses ditolak: Hanya Super Admin yang dapat mengubah metode login.']);
			}
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert"><i class="bi bi-shield-x me-2"></i>Akses ditolak: Hanya Super Admin yang dapat mengubah metode login.</div>');
			return redirect()->to('admin');
		}

		$sso = new \App\Libraries\BpsSsoService();
		$currentMethods = $sso->getLoginMethods($this->db);

		$ssoMode = $this->input->post('sso_mode');
		if ($ssoMode === 'sso_lama') {
			$ssoBaru = false;
			$ssoLama = true;
			$googleLogin = !empty($currentMethods['google']);
			$localLogin = !empty($currentMethods['local']);
		} elseif ($ssoMode === 'sso_baru') {
			$ssoBaru = true;
			$ssoLama = false;
			$googleLogin = !empty($currentMethods['google']);
			$localLogin = !empty($currentMethods['local']);
		} else {
			$ssoBaru = !empty($this->input->post('sso_baru'));
			$ssoLama = !empty($this->input->post('sso_lama'));
			$googleLogin = !empty($this->input->post('google_login'));
			$localLogin = !empty($this->input->post('local_login'));
		}

		if (!$ssoBaru && !$ssoLama && !$googleLogin && !$localLogin) {
			if ($this->request->isAJAX()) {
				return $this->response->setStatusCode(422)->setJSON([
					'status'     => 'error',
					'csrf_token' => csrf_token(),
					'csrf_hash'  => csrf_hash(),
					'message'    => 'Minimal satu metode login harus tetap aktif.',
				]);
			}
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">Minimal satu metode login harus tetap aktif.</div>');
			return redirect()->to('admin/manage_admin');
		}

		$sso->setLoginMethods($this->db, $ssoBaru, $ssoLama, $googleLogin, $localLogin);

		ActivityLogService::record('auth', 'Ubah Metode Login', 'Memperbarui pengaturan metode login halaman admin', [
			'status'   => 'warning',
			'metadata' => [
				'SSO Baru'    => $ssoBaru ? 'Aktif' : 'Nonaktif',
				'SSO Jateng'  => $ssoLama ? 'Aktif' : 'Nonaktif',
				'Login Google' => $googleLogin ? 'Aktif' : 'Nonaktif',
				'Login Lokal' => $localLogin ? 'Aktif' : 'Nonaktif',
			],
		]);

		if ($this->request->isAJAX()) {
			return $this->response->setJSON([
				'status'       => 'ok',
				'sso_baru'     => $ssoBaru,
				'sso_lama'     => $ssoLama,
				'google_login' => $googleLogin,
				'local_login'  => $localLogin,
				'csrf_token'   => csrf_token(),
				'csrf_hash'    => csrf_hash(),
				'message'      => 'Pengaturan metode login diperbarui.',
			]);
		}

		$this->session->setFlashdata('k', '<div class="alert alert-success" id="alert"><i class="bi bi-check-circle me-2"></i>Pengaturan metode login berhasil diperbarui.</div>');
		return redirect()->to('admin/manage_admin');
	}

	/**
	 * AJAX: Cari data pegawai BPS dari REST API Data Pegawai SSO (khusus Super Admin).
	 */
	public function ajax_cari_pegawai_sso()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Unauthorized']);
		}

		if (!$this->isSuperAdminLevel($this->session->get('admin_level'))) {
			return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Forbidden']);
		}

		$q = trim((string) ($this->request->getGet('q') ?? ''));
		$by = strtolower(trim((string) ($this->request->getGet('by') ?? 'auto')));
		if (!in_array($by, ['auto', 'username', 'nip', 'email'], true)) {
			$by = 'auto';
		}
		if ($q === '' || strlen($q) > 100 || !preg_match('/^[a-zA-Z0-9._@-]+$/', $q)) {
			return $this->response->setStatusCode(400)->setJSON([
				'status'  => 'error',
				'message' => 'Masukkan username, email, atau NIP yang valid.'
			]);
		}

		$sso = new \App\Libraries\BpsSsoService();
		return $this->response->setJSON($sso->searchPegawai($q, $this->session, $by));
	}

	/**
	 * Unduh template Excel (.xlsx) untuk fitur Bulk Tambah User SSO berdasarkan NIP.
	 */
	public function template_bulk_user()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}
		if (!$this->isSuperAdminLevel($this->session->get('admin_level'))) {
			return redirect()->to('admin');
		}

		$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('Template Bulk User');
		$sheet->setCellValue('A1', 'NIP');
		$sheet->getStyle('A1')->applyFromArray([
			'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
			'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '154679']],
		]);
		$sheet->getStyle('A2:A100')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);
		$sheet->getColumnDimension('A')->setWidth(26);

		$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
		ob_start();
		$writer->save('php://output');
		$binary = ob_get_clean();

		return $this->response
			->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
			->setHeader('Content-Disposition', 'attachment; filename="template_bulk_user_sso.xlsx"')
			->setHeader('Cache-Control', 'max-age=0')
			->setBody($binary);
	}

	/**
	 * AJAX: Parse Excel NIP, tarik data pegawai SSO BPS, dan deteksi status user eksisting.
	 */
	public function ajax_bulk_preview_sso()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Sesi login berakhir.']);
		}
		if (!$this->isSuperAdminLevel($this->session->get('admin_level'))) {
			return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Akses ditolak.']);
		}

		$file = $this->request->getFile('file_excel');
		if (!$file || !$file->isValid()) {
			return $this->response->setStatusCode(400)->setJSON([
				'status'     => 'error',
				'message'    => 'Berkas Excel belum dipilih atau tidak valid.',
				'csrf_token' => csrf_token(),
				'csrf_hash'  => csrf_hash(),
			]);
		}

		$uploadErr = $this->validateUploadedAsset(
			$file,
			['xlsx'],
			['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip', 'application/octet-stream'],
			2 * 1024 * 1024,
			'PK'
		);
		if ($uploadErr !== null) {
			return $this->response->setStatusCode(400)->setJSON([
				'status'     => 'error',
				'message'    => $uploadErr,
				'csrf_token' => csrf_token(),
				'csrf_hash'  => csrf_hash(),
			]);
		}

		try {
			$reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($file->getTempName());
			if (method_exists($reader, 'setReadDataOnly')) {
				$reader->setReadDataOnly(true);
			}
			$spreadsheet = $reader->load($file->getTempName());
			$sheetRows = $spreadsheet->getActiveSheet()->toArray(null, false, false, false);
			$spreadsheet->disconnectWorksheets();
			unset($spreadsheet, $reader);
		} catch (\Throwable $e) {
			return $this->response->setStatusCode(400)->setJSON([
				'status'     => 'error',
				'message'    => 'Gagal membaca file Excel. Pastikan format .xlsx valid.',
				'csrf_token' => csrf_token(),
				'csrf_hash'  => csrf_hash(),
			]);
		}

		$nips = [];
		$seen = [];
		foreach ($sheetRows as $idx => $cols) {
			$rawVal = $cols[0] ?? '';
			$raw = trim((string) $rawVal);
			if ($raw === '' || ($idx === 0 && strtolower($raw) === 'nip')) {
				continue;
			}
			if (is_float($rawVal) || stripos($raw, 'e+') !== false) {
				$cleanNip = $raw;
			} else {
				$cleanNip = preg_replace('/\D+/', '', $raw);
			}
			if ($cleanNip === '') {
				continue;
			}
			if (!isset($seen[$cleanNip])) {
				$seen[$cleanNip] = true;
				$nips[] = $cleanNip;
			}
		}

		if (empty($nips)) {
			return $this->response->setStatusCode(422)->setJSON([
				'status'     => 'error',
				'message'    => 'Tidak ada NIP valid yang ditemukan pada kolom A.',
				'csrf_token' => csrf_token(),
				'csrf_hash'  => csrf_hash(),
			]);
		}

		if (count($nips) > 50) {
			return $this->response->setStatusCode(422)->setJSON([
				'status'     => 'error',
				'message'    => 'Maksimal 50 NIP per proses upload (ditemukan ' . count($nips) . ' NIP).',
				'csrf_token' => csrf_token(),
				'csrf_hash'  => csrf_hash(),
			]);
		}

		$existingRows = $this->db->query("SELECT id, username, nip, email, level FROM t_admin")->getResult();
		$byUser = [];
		$byNip = [];
		$byEmail = [];
		foreach ($existingRows as $er) {
			$uKey = strtolower(trim((string) $er->username));
			$nKey = preg_replace('/\D+/', '', (string) $er->nip);
			$eKey = strtolower(trim((string) $er->email));
			if ($uKey !== '') $byUser[$uKey] = $er;
			if ($nKey !== '') $byNip[$nKey] = $er;
			if ($eKey !== '') $byEmail[$eKey] = $er;
		}

		$currentAdminId = (int) $this->session->get('admin_id');
		$sso = new \App\Libraries\BpsSsoService();
		$previewRows = [];

		foreach ($nips as $nipInput) {
			if (stripos($nipInput, 'e+') !== false || strpos($nipInput, '.') !== false || strpos($nipInput, ',') !== false) {
				$previewRows[] = [
					'input_nip'      => $nipInput,
					'row_status'     => 'error',
					'message'        => 'NIP terubah ke format ilmiah Excel (E+17). Paste sebagai Text atau awali tanda petik (\').',
					'username'       => '',
					'nama'           => '',
					'nip'            => $nipInput,
					'email'          => '',
					'jabatan'        => '',
					'foto'           => '',
					'existing_level' => '',
				];
				continue;
			}
			if (!preg_match('/^(\d{9}|\d{18})$/', $nipInput)) {
				$previewRows[] = [
					'input_nip'      => $nipInput,
					'row_status'     => 'error',
					'message'        => 'Format NIP harus 9 atau 18 digit.',
					'username'       => '',
					'nama'           => '',
					'nip'            => $nipInput,
					'email'          => '',
					'jabatan'        => '',
					'foto'           => '',
					'existing_level' => '',
				];
				continue;
			}

			$res = $sso->searchPegawai($nipInput, $this->session, 'nip');
			if (($res['status'] ?? '') !== 'ok' || empty($res['data'])) {
				$previewRows[] = [
					'input_nip'      => $nipInput,
					'row_status'     => 'error',
					'message'        => $res['message'] ?? 'Pegawai tidak ditemukan.',
					'username'       => '',
					'nama'           => '',
					'nip'            => $nipInput,
					'email'          => '',
					'jabatan'        => '',
					'foto'           => '',
					'existing_level' => '',
				];
				continue;
			}

			$d = $res['data'];
			$uKey = strtolower(trim((string) ($d['username'] ?? '')));
			$nKey = preg_replace('/\D+/', '', (string) ($d['nip'] ?? ''));
			$eKey = strtolower(trim((string) ($d['email'] ?? '')));
			$existing = $byUser[$uKey] ?? ($byNip[$nKey] ?? ($byEmail[$eKey] ?? null));

			$rowStatus = 'new';
			$existingLevel = '';
			$msg = 'User baru';
			if ($existing) {
				$existingLevel = (string) $existing->level;
				$isSelf = ((int) $existing->id === $currentAdminId);
				$isSuper = $this->isSuperAdminLevel($existingLevel);
				if ($isSelf || $isSuper) {
					$rowStatus = 'protected';
					$msg = $isSelf ? 'Akun sendiri dilindungi' : 'Sesama Super Admin dilindungi';
				} else {
					$rowStatus = 'existing';
					$msg = 'Sudah terdaftar (' . strtoupper($existingLevel) . ')';
				}
			}

			$previewRows[] = [
				'input_nip'      => $nipInput,
				'row_status'     => $rowStatus,
				'message'        => $msg,
				'username'       => (string) ($d['username'] ?? ''),
				'nama'           => (string) ($d['nama'] ?? ''),
				'nip'            => (string) ($d['nip'] ?? $nipInput),
				'email'          => (string) ($d['email'] ?? ''),
				'jabatan'        => (string) ($d['jabatan'] ?? ''),
				'foto'           => (string) ($d['foto'] ?? ''),
				'existing_level' => $existingLevel,
			];
		}

		return $this->response->setJSON([
			'status'     => 'ok',
			'rows'       => $previewRows,
			'csrf_token' => csrf_token(),
			'csrf_hash'  => csrf_hash(),
		]);
	}

	/**
	 * AJAX: Simpan hasil Bulk Tambah/Update User SSO dari modal preview.
	 */
	public function ajax_bulk_save_sso()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Sesi login berakhir.']);
		}
		if (!$this->isSuperAdminLevel($this->session->get('admin_level'))) {
			return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Akses ditolak.']);
		}

		$json = $this->request->getJSON(true);
		$rows = is_array($json['rows'] ?? null) ? $json['rows'] : [];
		if (empty($rows) || count($rows) > 50) {
			return $this->response->setStatusCode(422)->setJSON([
				'status'     => 'error',
				'message'    => 'Daftar user yang dipilih tidak valid atau melebihi 50 baris.',
				'csrf_token' => csrf_token(),
				'csrf_hash'  => csrf_hash(),
			]);
		}

		$allowedLevels = ['Super Admin', 'Admin', 'lo', 'walidata'];
		$currentAdminId = (int) $this->session->get('admin_id');
		$inserted = 0;
		$updated = 0;
		$skipped = 0;

		$this->db->transStart();
		foreach ($rows as $row) {
			$username = trim((string) ($row['username'] ?? ''));
			$nama = trim((string) ($row['nama'] ?? ''));
			$nip = trim((string) ($row['nip'] ?? ''));
			$email = trim((string) ($row['email'] ?? ''));
			$level = trim((string) ($row['level'] ?? ''));
			$foto = \App\Libraries\BpsSsoService::sanitizePhotoUrl((string) ($row['foto'] ?? ''));

			if (
				$username === ''
				|| strlen($username) < 4
				|| strlen($username) > 100
				|| !preg_match('/^[a-zA-Z0-9._@-]+$/', $username)
				|| $nama === ''
				|| !in_array($level, $allowedLevels, true)
			) {
				$skipped++;
				continue;
			}

			$existing = $this->db->query(
				"SELECT id, level, foto FROM t_admin WHERE LOWER(username) = ? OR nip = ? OR LOWER(email) = ? LIMIT 1",
				[strtolower($username), $nip, strtolower($email)]
			)->getRow();

			if ($existing) {
				if ((int) $existing->id === $currentAdminId || $this->isSuperAdminLevel($existing->level)) {
					$skipped++;
					continue;
				}
				$fotoToSave = ($foto !== '') ? $foto : ($existing->foto ?? null);
				$this->db->query(
					"UPDATE t_admin SET nama = ?, nip = ?, level = ?, email = ?, id_unitkerja = 'bps', foto = ? WHERE id = ?",
					[$nama, $nip, $level, $email, $fotoToSave, (int) $existing->id]
				);
				$updated++;
			} else {
				$password = '!SSO!' . bin2hex(random_bytes(24));
				$this->db->query(
					"INSERT INTO t_admin (username, password, nama, nip, level, id_unitkerja, email, foto) VALUES (?, ?, ?, ?, ?, 'bps', ?, ?)",
					[$username, $password, $nama, $nip, $level, $email, $foto !== '' ? $foto : null]
				);
				$inserted++;
			}
		}
		$this->db->transComplete();

		if ($this->db->transStatus() === false) {
			return $this->response->setStatusCode(500)->setJSON([
				'status'     => 'error',
				'message'    => 'Gagal menyimpan data ke database.',
				'csrf_token' => csrf_token(),
				'csrf_hash'  => csrf_hash(),
			]);
		}

		ActivityLogService::record('user', 'Bulk Import SSO', "Bulk import user SSO BPS: {$inserted} baru, {$updated} diperbarui, {$skipped} dilewati", [
			'metadata' => [
				'Metode'     => 'Bulk SSO BPS',
				'Ditambahkan' => $inserted,
				'Diperbarui' => $updated,
				'Dilewati'   => $skipped,
			],
		]);

		$this->session->setFlashdata(
			'k',
			'<div class="alert alert-success" id="alert"><i class="bi bi-check-circle me-2"></i>Bulk user selesai: ' . $inserted . ' ditambahkan, ' . $updated . ' diperbarui' . ($skipped > 0 ? ', ' . $skipped . ' dilewati' : '') . '.</div>'
		);

		return $this->response->setJSON([
			'status'     => 'ok',
			'inserted'   => $inserted,
			'updated'    => $updated,
			'skipped'    => $skipped,
			'csrf_token' => csrf_token(),
			'csrf_hash'  => csrf_hash(),
		]);
	}

	/**
	 * Unduh template Excel Bulk User Google (kolom Email & Asal Instansi + sheet referensi instansi).
	 */
	public function template_bulk_user_google()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}
		if (!$this->isSuperAdminLevel($this->session->get('admin_level'))) {
			return redirect()->to('admin');
		}

		$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('Template');
		$sheet->setCellValue('A1', 'email');
		$sheet->setCellValue('B1', 'asal_instansi');
		$sheet->getStyle('A1:B1')->applyFromArray([
			'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
			'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '154679']],
		]);
		$sheet->getColumnDimension('A')->setWidth(36);
		$sheet->getColumnDimension('B')->setWidth(42);

		$refSheet = $spreadsheet->createSheet();
		$refSheet->setTitle('Referensi Instansi');
		$refSheet->setCellValue('A1', 'id_unitkerja');
		$refSheet->setCellValue('B1', 'nama_instansi');
		$refSheet->getStyle('A1:B1')->applyFromArray([
			'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
			'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '154679']],
		]);
		$refSheet->getColumnDimension('A')->setWidth(24);
		$refSheet->getColumnDimension('B')->setWidth(56);

		$units = $this->db->query("SELECT id_unitkerja, unitkerja_ind FROM m_unitkerja ORDER BY unitkerja_ind ASC")->getResult();
		$rIdx = 2;
		foreach ($units as $u) {
			$refSheet->setCellValue('A' . $rIdx, (string) $u->id_unitkerja);
			$refSheet->setCellValue('B' . $rIdx, (string) $u->unitkerja_ind);
			$rIdx++;
		}

		$spreadsheet->setActiveSheetIndex(0);

		$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
		ob_start();
		$writer->save('php://output');
		$binary = ob_get_clean();

		return $this->response
			->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
			->setHeader('Content-Disposition', 'attachment; filename="template_bulk_user_google.xlsx"')
			->setHeader('Cache-Control', 'max-age=0')
			->setBody($binary);
	}

	/**
	 * AJAX: Parse Excel Email & Asal Instansi untuk preview Bulk User Google.
	 */
	public function ajax_bulk_preview_google()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Sesi login berakhir.']);
		}
		if (!$this->isSuperAdminLevel($this->session->get('admin_level'))) {
			return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Akses ditolak.']);
		}

		$file = $this->request->getFile('file_excel');
		if (!$file || !$file->isValid()) {
			return $this->response->setStatusCode(400)->setJSON([
				'status'     => 'error',
				'message'    => 'Berkas Excel belum dipilih atau tidak valid.',
				'csrf_token' => csrf_token(),
				'csrf_hash'  => csrf_hash(),
			]);
		}

		$uploadErr = $this->validateUploadedAsset(
			$file,
			['xlsx'],
			['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip', 'application/octet-stream'],
			2 * 1024 * 1024,
			'PK'
		);
		if ($uploadErr !== null) {
			return $this->response->setStatusCode(400)->setJSON([
				'status'     => 'error',
				'message'    => $uploadErr,
				'csrf_token' => csrf_token(),
				'csrf_hash'  => csrf_hash(),
			]);
		}

		try {
			$reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($file->getTempName());
			if (method_exists($reader, 'setReadDataOnly')) {
				$reader->setReadDataOnly(true);
			}
			$spreadsheet = $reader->load($file->getTempName());
			$sheetRows = $spreadsheet->getActiveSheet()->toArray(null, false, false, false);
			$spreadsheet->disconnectWorksheets();
			unset($spreadsheet, $reader);
		} catch (\Throwable $e) {
			return $this->response->setStatusCode(400)->setJSON([
				'status'     => 'error',
				'message'    => 'Gagal membaca file Excel. Pastikan format .xlsx valid.',
				'csrf_token' => csrf_token(),
				'csrf_hash'  => csrf_hash(),
			]);
		}

		$unitRows = $this->db->query("SELECT id_unitkerja, unitkerja_ind FROM m_unitkerja")->getResult();
		$unitById = [];
		$unitByName = [];
		foreach ($unitRows as $ur) {
			$idKey = strtolower(trim((string) $ur->id_unitkerja));
			$nameKey = strtolower(preg_replace('/\s+/', ' ', trim((string) $ur->unitkerja_ind)));
			if ($idKey !== '') $unitById[$idKey] = (string) $ur->id_unitkerja;
			if ($nameKey !== '') $unitByName[$nameKey] = (string) $ur->id_unitkerja;
		}

		$parsedInputs = [];
		foreach ($sheetRows as $idx => $r) {
			$rawEmail = strtolower(trim((string) ($r[0] ?? '')));
			$rawUnit  = trim((string) ($r[1] ?? ''));
			if ($rawEmail === '' && $rawUnit === '') {
				continue;
			}
			if ($idx === 0 && str_contains($rawEmail, 'email') && !filter_var($rawEmail, FILTER_VALIDATE_EMAIL)) {
				continue;
			}
			$parsedInputs[] = ['email' => $rawEmail, 'instansi' => $rawUnit];
			if (count($parsedInputs) >= 50) {
				break;
			}
		}

		if (empty($parsedInputs)) {
			return $this->response->setStatusCode(422)->setJSON([
				'status'     => 'error',
				'message'    => 'Tidak ada data email yang ditemukan di kolom A.',
				'csrf_token' => csrf_token(),
				'csrf_hash'  => csrf_hash(),
			]);
		}

		$currentAdminId = (int) $this->session->get('admin_id');
		$seenEmails = [];
		$rows = [];

		foreach ($parsedInputs as $item) {
			$email = $item['email'];
			$rawInstansi = $item['instansi'];

			if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
				$rows[] = [
					'email'          => $email,
					'username'       => '',
					'nama'           => $email ?: '-',
					'id_unitkerja'   => '',
					'row_status'     => 'error',
					'error_message'  => 'Format email tidak valid.',
					'existing_level' => '',
					'selected_level' => '',
					'checked'        => false,
				];
				continue;
			}

			if (str_ends_with($email, '@bps.go.id')) {
				$rows[] = [
					'email'          => $email,
					'username'       => '',
					'nama'           => $email,
					'id_unitkerja'   => '',
					'row_status'     => 'error',
					'error_message'  => 'Email @bps.go.id wajib lewat tab SSO BPS.',
					'existing_level' => '',
					'selected_level' => '',
					'checked'        => false,
				];
				continue;
			}

			if (isset($seenEmails[$email])) {
				$rows[] = [
					'email'          => $email,
					'username'       => '',
					'nama'           => $email,
					'id_unitkerja'   => '',
					'row_status'     => 'error',
					'error_message'  => 'Email duplikat di dalam file Excel.',
					'existing_level' => '',
					'selected_level' => '',
					'checked'        => false,
				];
				continue;
			}
			$seenEmails[$email] = true;

			// Cocokkan instansi berdasarkan kode atau nama
			$matchedUnitId = '';
			if ($rawInstansi !== '') {
				$normCode = strtolower($rawInstansi);
				$normName = strtolower(preg_replace('/\s+/', ' ', $rawInstansi));
				if (isset($unitById[$normCode])) {
					$matchedUnitId = $unitById[$normCode];
				} elseif (isset($unitByName[$normName])) {
					$matchedUnitId = $unitByName[$normName];
				}
			}

			$baseUsername = preg_replace('/[^a-zA-Z0-9._-]/', '', explode('@', $email)[0] ?? '');
			if (strlen($baseUsername) < 4) {
				$baseUsername = str_pad($baseUsername, 4, '0');
			}
			$baseUsername = substr($baseUsername, 0, 20);

			$existing = $this->db->query(
				"SELECT id, username, nama, level, id_unitkerja FROM t_admin WHERE LOWER(TRIM(email)) = ? LIMIT 1",
				[$email]
			)->getRow();

			if ($existing) {
				$isProtected = ((int) $existing->id === $currentAdminId) || $this->isSuperAdminLevel($existing->level);
				$rows[] = [
					'email'          => $email,
					'username'       => (string) $existing->username,
					'nama'           => (string) $existing->nama,
					'id_unitkerja'   => $matchedUnitId !== '' ? $matchedUnitId : (string) ($existing->id_unitkerja ?? ''),
					'row_status'     => $isProtected ? 'protected' : 'existing',
					'error_message'  => $isProtected ? 'Akun Super Admin / diri sendiri tidak dapat diubah massal.' : '',
					'existing_level' => (string) $existing->level,
					'selected_level' => (string) $existing->level,
					'checked'        => false,
				];
			} else {
				// Pastikan username unik jika sudah dipakai user lain
				$uCandidate = $baseUsername;
				$suffix = 1;
				while ($this->db->query("SELECT id FROM t_admin WHERE LOWER(username) = ? LIMIT 1", [strtolower($uCandidate)])->getNumRows() > 0) {
					$uCandidate = substr($baseUsername, 0, 17) . $suffix;
					$suffix++;
				}

				$rows[] = [
					'email'          => $email,
					'username'       => $uCandidate,
					'nama'           => $uCandidate,
					'id_unitkerja'   => $matchedUnitId,
					'row_status'     => 'new',
					'error_message'  => '',
					'existing_level' => '',
					'selected_level' => 'walidata',
					'checked'        => ($matchedUnitId !== ''),
				];
			}
		}

		return $this->response->setJSON([
			'status'     => 'ok',
			'rows'       => $rows,
			'csrf_token' => csrf_token(),
			'csrf_hash'  => csrf_hash(),
		]);
	}

	/**
	 * AJAX: Simpan hasil preview Bulk User Google ke t_admin.
	 */
	public function ajax_bulk_save_google()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Sesi login berakhir.']);
		}
		if (!$this->isSuperAdminLevel($this->session->get('admin_level'))) {
			return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Akses ditolak.']);
		}

		$json = $this->request->getJSON(true);
		$rows = is_array($json['rows'] ?? null) ? $json['rows'] : [];
		if (empty($rows) || count($rows) > 50) {
			return $this->response->setStatusCode(422)->setJSON([
				'status'     => 'error',
				'message'    => 'Daftar user yang dipilih tidak valid atau melebihi 50 baris.',
				'csrf_token' => csrf_token(),
				'csrf_hash'  => csrf_hash(),
			]);
		}

		$allowedLevels = ['Super Admin', 'Admin', 'lo', 'walidata'];
		$validUnits = [];
		foreach ($this->db->query("SELECT id_unitkerja FROM m_unitkerja")->getResult() as $ur) {
			$validUnits[(string) $ur->id_unitkerja] = true;
		}

		$currentAdminId = (int) $this->session->get('admin_id');
		$inserted = 0;
		$updated = 0;
		$skipped = 0;

		$this->db->transStart();
		foreach ($rows as $row) {
			$email = strtolower(trim((string) ($row['email'] ?? '')));
			$username = trim((string) ($row['username'] ?? ''));
			$unitkerja = trim((string) ($row['id_unitkerja'] ?? ''));
			$level = trim((string) ($row['level'] ?? ''));

			if (
				$email === ''
				|| !filter_var($email, FILTER_VALIDATE_EMAIL)
				|| str_ends_with($email, '@bps.go.id')
				|| $username === ''
				|| strlen($username) < 4
				|| strlen($username) > 20
				|| !preg_match('/^[a-zA-Z0-9._-]+$/', $username)
				|| !isset($validUnits[$unitkerja])
				|| !in_array($level, $allowedLevels, true)
			) {
				$skipped++;
				continue;
			}

			$existing = $this->db->query(
				"SELECT id, level FROM t_admin WHERE LOWER(TRIM(email)) = ? LIMIT 1",
				[$email]
			)->getRow();

			if ($existing) {
				if ((int) $existing->id === $currentAdminId || $this->isSuperAdminLevel($existing->level)) {
					$skipped++;
					continue;
				}
				$this->db->query(
					"UPDATE t_admin SET level = ?, id_unitkerja = ? WHERE id = ?",
					[$level, $unitkerja, (int) $existing->id]
				);
				$updated++;
			} else {
				$uCandidate = $username;
				$suffix = 1;
				while ($this->db->query("SELECT id FROM t_admin WHERE LOWER(username) = ? LIMIT 1", [strtolower($uCandidate)])->getNumRows() > 0) {
					$uCandidate = substr($username, 0, 17) . $suffix;
					$suffix++;
				}
				$password = '!GOOGLE!' . bin2hex(random_bytes(24));
				$this->db->query(
					"INSERT INTO t_admin (username, password, nama, nip, level, id_unitkerja, email, foto) VALUES (?, ?, ?, '-', ?, ?, ?, NULL)",
					[$uCandidate, $password, $uCandidate, $level, $unitkerja, $email]
				);
				$inserted++;
			}
		}
		$this->db->transComplete();

		if ($this->db->transStatus() === false) {
			return $this->response->setStatusCode(500)->setJSON([
				'status'     => 'error',
				'message'    => 'Gagal menyimpan data ke database.',
				'csrf_token' => csrf_token(),
				'csrf_hash'  => csrf_hash(),
			]);
		}

		ActivityLogService::record('user', 'Bulk Import Google', "Bulk import akun Google: {$inserted} baru, {$updated} diperbarui, {$skipped} dilewati", [
			'metadata' => [
				'Metode'     => 'Bulk Google',
				'Ditambahkan' => $inserted,
				'Diperbarui' => $updated,
				'Dilewati'   => $skipped,
			],
		]);

		$this->session->setFlashdata(
			'k',
			'<div class="alert alert-success" id="alert"><i class="bi bi-check-circle me-2"></i>Bulk user Google selesai: ' . $inserted . ' ditambahkan, ' . $updated . ' diperbarui' . ($skipped > 0 ? ', ' . $skipped . ' dilewati' : '') . '.</div>'
		);

		return $this->response->setJSON([
			'status'     => 'ok',
			'inserted'   => $inserted,
			'updated'    => $updated,
			'skipped'    => $skipped,
			'csrf_token' => csrf_token(),
			'csrf_hash'  => csrf_hash(),
		]);
	}


	public function profil()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}


		$idu					= (int)$this->session->get('admin_id');
		$mau_ke					= $this->uri->segment(3);

		//ambil variabel Postingan
		$nama					= trim((string)($this->input->post('nama') ?? ''));
		$nip					= trim((string)($this->input->post('nip') ?? ''));
		$email					= trim((string)($this->input->post('email') ?? ''));
		$username				= trim((string)($this->input->post('username') ?? ''));

		if ($mau_ke == "act_edt") {
			$existingUser = $this->db->query("SELECT password, email FROM t_admin WHERE id = ? LIMIT 1", [$idu])->getRow();
			$existingPwd  = (string)($existingUser->password ?? '');
			if (str_starts_with($existingPwd, '!SSO!')) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-warning\" id=\"alert\">Profil akun SSO BPS hanya dapat dilihat dan tidak dapat diubah.</div>");
				return redirect()->to('admin/profil');
			}
			if (str_starts_with($existingPwd, '!GOOGLE!')) {
				// Email akun Google dikunci agar tidak memutus/mengubah identitas Google
				$email = (string)($existingUser->email ?? '');
			}

			if (strlen($username) < 4) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Username minimal 4 karakter.</div>");
				return redirect()->to('admin/profil');
			}
			$dup = $this->db->query("SELECT id FROM t_admin WHERE username = ? AND id != ? LIMIT 1", [$username, $idu])->getRow();
			if ($dup) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Username sudah digunakan oleh akun lain.</div>");
				return redirect()->to('admin/profil');
			}

			if (str_starts_with($existingPwd, '!GOOGLE!')) {
				$this->db->query("UPDATE t_admin SET nama = ?, nip = ?, username = ? WHERE id = ?", [$nama, $nip, $username, $idu]);
			} else {
				$this->db->query("UPDATE t_admin SET nama = ?, nip = ?, email = ?, username = ? WHERE id = ?", [$nama, $nip, $email, $username, $idu]);
			}
			// Sync session data
			$this->session->set('admin_nama', $nama);
			$this->session->set('admin_user', $username);

			ActivityLogService::record('user', 'Update Profil', "Memperbarui profil akun sendiri (@{$username})", [
				'target_type' => 'user',
				'target_id'   => (string)$idu,
				'metadata'    => [
					'Nama'     => $nama,
					'Username' => $username,
					'Email'    => $email,
				],
			]);

			$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Profil berhasil diperbarui</div>");
			return redirect()->to('admin/profil');
		} else {
			$a['datpil']	= $this->db->query(
				"SELECT a.*, u.unitkerja_ind AS nama_instansi FROM t_admin a LEFT JOIN m_unitkerja u ON u.id_unitkerja = a.id_unitkerja WHERE a.id = ?",
				[$idu]
			)->getRow();
			$a['page']		= "f_profil";
		}

		return view('admin/index', $a);
	}

	public function passwod()
	{
		return $this->password();
	}

	public function password()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}


		$ke				= $this->uri->segment(3);
		$id_user		= $this->session->get('admin_id');

		//var post
		$rawP1			= (string) ($this->input->post('p1') ?? '');
		$rawP2			= (string) ($this->input->post('p2') ?? '');
		$rawP3			= (string) ($this->input->post('p3') ?? '');

		if ($ke == "simpan") {
			$cek_password_lama	= $this->db->query("SELECT password FROM t_admin WHERE id = ?", [$id_user])->getRow();

			$pwdMarker = (string)($cek_password_lama->password ?? '');
			if (!$cek_password_lama || str_starts_with($pwdMarker, '!SSO!') || str_starts_with($pwdMarker, '!GOOGLE!')) {
				$this->session->setFlashdata('k', '<div id="alert" class="alert alert-danger">Akun SSO / Google tidak menggunakan password lokal.</div>');
				return redirect()->to('admin/profil');
			}

			if (!hash_equals((string) $cek_password_lama->password, md5($rawP1))) {
				$this->session->setFlashdata('k_passwod', '<div class="alert alert-danger py-2 text-xs mb-3">Password saat ini tidak sesuai.</div>');
				return redirect()->to('admin/profil');
			} elseif (strlen($rawP2) < 8) {
				$this->session->setFlashdata('k_passwod', '<div class="alert alert-danger py-2 text-xs mb-3">Password baru minimal 8 karakter.</div>');
				return redirect()->to('admin/profil');
			} elseif (!hash_equals($rawP2, $rawP3)) {
				$this->session->setFlashdata('k_passwod', '<div class="alert alert-danger py-2 text-xs mb-3">Konfirmasi password baru tidak cocok.</div>');
				return redirect()->to('admin/profil');
			} else {
				$this->db->query("UPDATE t_admin SET password = ? WHERE id = ?", [md5($rawP3), $id_user]);
				ActivityLogService::record('auth', 'Ganti Password', 'Mengubah password lokal akun sendiri', [
					'status'      => 'warning',
					'target_type' => 'user',
					'target_id'   => (string)$id_user,
				]);
				$this->session->setFlashdata('k', '<div id="alert" class="alert alert-success">Password berhasil diperbarui.</div>');
				return redirect()->to('admin/profil');
			}
		}

		return redirect()->to('admin/profil');
	}

	/**
	 * Render halaman login beserta status sakelar SSO dan pesan error allowlist.
	 */
	private function renderLoginView(int $statusCode = 200, ?string $ssoErrorCode = null, ?string $googleErrorCode = null)
	{
		$sso = new \App\Libraries\BpsSsoService();
		$googleAuth = new \App\Libraries\GoogleAuthService();
		$ssoConfig = $sso->getConfig();
		$methods = $sso->getLoginMethods($this->db);

		$errMessage = \App\Libraries\BpsSsoService::getErrorMessage($ssoErrorCode);
		if ($errMessage === '' && $googleErrorCode !== null) {
			$errMessage = \App\Libraries\GoogleAuthService::getErrorMessage($googleErrorCode);
		}

		$this->response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate');
		$body = view('admin/login', [
			'ssoBaruEnabled'    => !empty($methods['sso_baru']) && $sso->isOidcConfigured(),
			'ssoLamaEnabled'    => !empty($methods['sso_lama']),
			'googleEnabled'     => !empty($methods['google']) && $googleAuth->isConfigured(),
			'localLoginEnabled' => !empty($methods['local']) && !empty($ssoConfig['allow_local_login']),
			'ssoErrorMessage'   => $errMessage,
		]);

		return ($statusCode === 200)
			? $body
			: $this->response->setStatusCode($statusCode)->setBody($body);
	}

	/**
	 * Tetapkan session admin terautentikasi dan resolve role RBAC.
	 */
	private function establishAdminSession(object $user, string $ta, string $provider = 'local', ?string $idToken = null): void
	{
		$this->session->regenerate(true);
		$data = [
			'admin_id'        => $user->id,
			'admin_user'      => $user->username,
			'admin_nama'      => $user->nama,
			'admin_ta'        => $ta,
			'admin_level'     => $user->level,
			'admin_nip'       => $user->nip,
			'admin_unitkerja' => $user->id_unitkerja,
			'admin_eselon'    => $user->id_eselon,
			'admin_email'     => $user->email,
			'admin_foto'      => $user->foto ?? '',
			'admin_valid'     => true,
			'auth_provider'   => $provider,
		];
		if ($idToken !== null && $idToken !== '') {
			$data['sso_id_token'] = $idToken;
		}
		$this->session->set($data);
		\App\Libraries\RbacService::resolveRole($this->session);

		$providerNames = [
			'local'      => 'Login Lokal',
			'keycloak'   => 'SSO BPS (accounts.bps.go.id)',
			'apiconnect' => 'SSO Jateng (apiconnect)',
			'google'     => 'Google OAuth',
		];
		$provLabel = $providerNames[$provider] ?? $provider;
		ActivityLogService::record('auth', 'Login', "Berhasil masuk ke sistem melalui {$provLabel}", [
			'metadata' => [
				'Provider'    => $provLabel,
				'Tahun Aktif' => $ta,
			],
		]);
	}

	/**
	 * Cari akun terdaftar di `t_admin` berdasarkan klaim SSO (username, email, atau NIP).
	 */
	private function findAdminBySsoClaims(string $username, string $email, array $nips = []): ?object
	{
		$builder = $this->db->table('t_admin');
		$builder->groupStart();
		$hasCond = false;

		if ($username !== '') {
			$builder->where('LOWER(username)', strtolower($username));
			$hasCond = true;
		}
		if ($email !== '') {
			$hasCond ? $builder->orWhere('LOWER(email)', strtolower($email)) : $builder->where('LOWER(email)', strtolower($email));
			$hasCond = true;
		}
		$cleanNips = array_values(array_unique(array_filter(array_map('trim', $nips), static fn($n) => $n !== '')));
		if (!empty($cleanNips)) {
			$hasCond ? $builder->orWhereIn('nip', $cleanNips) : $builder->whereIn('nip', $cleanNips);
			$hasCond = true;
		}

		if (!$hasCond) {
			return null;
		}

		$builder->groupEnd();
		$row = $builder->limit(1)->get()->getRow();
		return $row ?: null;
	}

	//login
	public function login()
	{
		if ($this->session->get('admin_valid') == TRUE && $this->session->get('admin_id') != '') {
			return redirect()->to('admin');
		}

		$ssoError = $this->request->getGet('sso_error');
		$googleError = $this->request->getGet('google_error');
		return $this->renderLoginView(
			200,
			is_string($ssoError) ? $ssoError : null,
			is_string($googleError) ? $googleError : null
		);
	}

	public function do_login()
	{
		$u 		= trim((string) ($this->input->post('u') ?? ''));
		$taRaw 	= trim((string) ($this->input->post('ta') ?? ''));
		$ta 	= preg_match('/^\d{4}$/', $taRaw) ? $taRaw : date('Y');

		if ($u === '' || strlen($u) > 100 || !preg_match('/^[a-zA-Z0-9._@-]+$/', $u)) {
			$this->session->setFlashdata("k", "<div id=\"alert\" class=\"alert alert-danger\">Format username tidak valid.</div>");
			return $this->renderLoginView(400);
		}

		$throttler = \Config\Services::throttler();
		$throttleKey = 'login_' . md5((string) $this->request->getIPAddress() . '|' . strtolower($u));
		if ($throttler->check($throttleKey, 5, MINUTE) === false) {
			$this->session->setFlashdata("k", "<div id=\"alert\" class=\"alert alert-danger\">Terlalu banyak percobaan login. Silakan coba lagi dalam 1 menit.</div>");
			return redirect()->to('admin/login');
		}

		$rawPassword = (string) ($this->input->post('p') ?? '');
		if ($rawPassword === '' || strlen($rawPassword) > 100) {
			$this->session->setFlashdata("k", "<div id=\"alert\" class=\"alert alert-danger\">Username atau password tidak valid.</div>");
			return redirect()->to('admin/login');
		}

		$sso = new \App\Libraries\BpsSsoService();
		$ssoConfig = $sso->getConfig();
		$methods = $sso->getLoginMethods($this->db);

		// 1. Autentikasi via SSO Lama (BPS Jateng API Connect) jika sakelar aktif
		$apiconnectCode = null;
		if (!empty($methods['sso_lama']) && $sso->isApiConnectConfigured()) {
			$apiRes = $sso->apiConnectLogin($u, $rawPassword);
			if (!empty($apiRes['ok'])) {
				$claims = is_array($apiRes['user']) ? \App\Libraries\BpsSsoService::flattenClaims($apiRes['user']) : [];
				$apiUsername = \App\Libraries\BpsSsoService::pickClaim($claims, ['username', 'preferred_username']) ?: $u;
				$apiEmail = \App\Libraries\BpsSsoService::pickClaim($claims, ['email']);
				$apiNipLama = \App\Libraries\BpsSsoService::pickClaim($claims, ['nip', 'employeeID']);
				$apiNipBaru = \App\Libraries\BpsSsoService::pickClaim($claims, ['nipp', 'employeeNumber', 'nip_baru']);

				$matched = $this->findAdminBySsoClaims($apiUsername, $apiEmail, [$apiNipLama, $apiNipBaru]);
				if (!$matched) {
					$matched = $this->findAdminBySsoClaims($u, '', []);
				}

				if (!$matched) {
					$this->session->setFlashdata("k", "<div id=\"alert\" class=\"alert alert-danger\">Akun SSO BPS Anda belum terdaftar di DDA Online. Hubungi Superadmin.</div>");
					return redirect()->to('admin/login');
				}

				$this->establishAdminSession($matched, $ta, 'apiconnect');
				return redirect()->to('admin');
			}
			$apiconnectCode = $apiRes['code'] ?? 'service_unavailable';
		}

		// 2. Fallback login lokal `t_admin` jika sakelar Login Lokal aktif
		if (!empty($methods['local']) && !empty($ssoConfig['allow_local_login'])) {
			$p = md5($rawPassword);
			$q_cek = $this->db->query("SELECT * FROM t_admin WHERE username = ? AND password = ?", [$u, $p]);
			if ($q_cek->getNumRows() == 1) {
				$localUser = $q_cek->getRow();
				if (isset($localUser->is_active) && (int) $localUser->is_active !== 1) {
					$this->session->setFlashdata("k", "<div id=\"alert\" class=\"alert alert-danger\">Akun Anda sedang dinonaktifkan. Hubungi Admin BPS Provinsi Jawa Tengah.</div>");
					return redirect()->to('admin/login');
				}
				$this->establishAdminSession($localUser, $ta, 'local');
				return redirect()->to('admin');
			}
		} elseif (empty($methods['sso_lama'])) {
			$this->session->setFlashdata("k", "<div id=\"alert\" class=\"alert alert-warning\">Login dengan password sedang dinonaktifkan. Gunakan SSO BPS atau Login Google.</div>");
			return redirect()->to('admin/login');
		}

		if ($apiconnectCode === 'domain_mismatch') {
			$this->session->setFlashdata("k", "<div id=\"alert\" class=\"alert alert-danger\">Domain Origin tidak cocok dengan API Key API Connect. Periksa SSO_APICONNECT_ORIGIN.</div>");
			return redirect()->to('admin/login');
		}

		if ($apiconnectCode === 'service_unavailable') {
			$this->session->setFlashdata("k", "<div id=\"alert\" class=\"alert alert-warning\">Server SSO Jateng (apiconnect) tidak dapat dihubungi (butuh jaringan kantor/VPN) dan kredensial lokal tidak cocok.</div>");
			return redirect()->to('admin/login');
		}

		ActivityLogService::record('auth', 'Login Gagal', "Percobaan login gagal untuk username '{$u}'", [
			'status'   => 'failed',
			'user_id'  => null,
			'username' => $u,
			'nama'     => $u,
			'role'     => 'GUEST',
			'metadata' => [
				'Alasan' => 'Username atau password tidak valid',
			],
		]);

		$this->session->setFlashdata("k", "<div id=\"alert\" class=\"alert alert-danger\">Username atau password tidak valid.</div>");
		return redirect()->to('admin/login');
	}

	/**
	 * Mulai login SSO BPS Baru (accounts.bps.go.id) dengan state + PKCE S256.
	 */
	public function sso_login()
	{
		$sso = new \App\Libraries\BpsSsoService();
		$methods = $sso->getLoginMethods($this->db);
		if (empty($methods['sso_baru'])) {
			return redirect()->to('admin/login?sso_error=sso_disabled');
		}
		if (!$sso->isOidcConfigured()) {
			return redirect()->to('admin/login?sso_error=not_configured');
		}

		$taParam = trim((string)($this->request->getGet('ta') ?? ''));
		if (preg_match('/^\d{4}$/', $taParam)) {
			$this->session->set('sso_selected_ta', $taParam);
		} else {
			$this->session->remove('sso_selected_ta');
		}

		return redirect()->to($sso->createAuthRequest($this->session));
	}

	/**
	 * Callback OIDC dari accounts.bps.go.id (diakses via /admin/sso/callback atau /callback).
	 */
	public function sso_callback()
	{
		$sso = new \App\Libraries\BpsSsoService();
		$methods = $sso->getLoginMethods($this->db);
		if (empty($methods['sso_baru'])) {
			return redirect()->to('admin/login?sso_error=sso_disabled');
		}
		if (!$sso->isOidcConfigured()) {
			return redirect()->to('admin/login?sso_error=not_configured');
		}

		if (!empty($this->request->getGet('error'))) {
			return redirect()->to('admin/login?sso_error=cancelled');
		}

		$code = trim((string) ($this->request->getGet('code') ?? ''));
		$state = trim((string) ($this->request->getGet('state') ?? ''));

		$expectedState = (string) ($this->session->get('sso_state') ?? '');
		$codeVerifier = (string) ($this->session->get('sso_code_verifier') ?? '');
		$createdAt = (int) ($this->session->get('sso_created_at') ?? 0);

		$this->session->remove(['sso_state', 'sso_code_verifier', 'sso_created_at']);

		if (
			$code === ''
			|| $state === ''
			|| $expectedState === ''
			|| $codeVerifier === ''
			|| !hash_equals($expectedState, $state)
			|| (time() - $createdAt) > 600
		) {
			return redirect()->to('admin/login?sso_error=invalid_state');
		}

		$tokenRes = $sso->exchangeCode($code, $codeVerifier, $this->session);
		if (empty($tokenRes['ok'])) {
			return redirect()->to('admin/login?sso_error=token_failed');
		}

		$userRes = $sso->fetchUserInfo((string) $tokenRes['access_token'], $this->session);
		if (empty($userRes['ok']) || !is_array($userRes['user'])) {
			return redirect()->to('admin/login?sso_error=userinfo_failed');
		}

		$claims = \App\Libraries\BpsSsoService::flattenClaims($userRes['user']);
		$username = \App\Libraries\BpsSsoService::pickClaim($claims, ['preferred_username', 'username']);
		$email = \App\Libraries\BpsSsoService::pickClaim($claims, ['email']);
		$nipLama = \App\Libraries\BpsSsoService::pickClaim($claims, ['employeeID', 'nip']);
		$nipBaru = \App\Libraries\BpsSsoService::pickClaim($claims, ['employeeNumber', 'nipp', 'nip_baru']);

		$matched = $this->findAdminBySsoClaims($username, $email, [$nipLama, $nipBaru]);
		if (!$matched) {
			ActivityLogService::record('auth', 'Login SSO Ditolak', "Percobaan login SSO BPS ditolak (belum terdaftar): " . ($username ?: $email), [
				'status'   => 'failed',
				'user_id'  => null,
				'username' => (string)($username ?: $email),
				'nama'     => (string)($username ?: 'Pengguna SSO'),
				'role'     => 'GUEST',
				'metadata' => [
					'Provider' => 'SSO BPS',
					'Email'    => (string)$email,
					'Alasan'   => 'Belum terdaftar di t_admin',
				],
			]);
			return redirect()->to('admin/login?sso_error=not_registered');
		}

		$photo = \App\Libraries\BpsSsoService::sanitizePhotoUrl(\App\Libraries\BpsSsoService::pickClaim($claims, ['photo', 'picture']));
		if ($photo !== '' && $photo !== (string) ($matched->foto ?? '')) {
			$this->db->query("UPDATE t_admin SET foto = ? WHERE id = ?", [$photo, $matched->id]);
			$matched->foto = $photo;
		}

		$selectedTa = (string)($this->session->get('sso_selected_ta') ?? '');
		$this->session->remove('sso_selected_ta');
		$loginTa = preg_match('/^\d{4}$/', $selectedTa) ? $selectedTa : date('Y');

		$this->establishAdminSession($matched, $loginTa, 'keycloak', $tokenRes['id_token'] ?? null);
		return redirect()->to('admin');
	}

	/**
	 * Mulai login Google OAuth 2.0 untuk akun Walidata yang terdaftar di t_admin.
	 */
	public function google_login()
	{
		$sso = new \App\Libraries\BpsSsoService();
		$googleAuth = new \App\Libraries\GoogleAuthService();
		$methods = $sso->getLoginMethods($this->db);

		if (empty($methods['google'])) {
			return redirect()->to('admin/login?google_error=google_disabled');
		}
		if (!$googleAuth->isConfigured()) {
			return redirect()->to('admin/login?google_error=not_configured');
		}

		$taRaw = trim((string) ($this->request->getGet('ta') ?? ''));
		$ta = preg_match('/^\d{4}$/', $taRaw) ? $taRaw : date('Y');

		return redirect()->to($googleAuth->createAuthRequest($this->session, $ta));
	}

	/**
	 * Callback Google OAuth 2.0 dengan whitelist strict di t_admin (khusus Walidata) & binding google_id.
	 */
	public function google_callback()
	{
		$sso = new \App\Libraries\BpsSsoService();
		$googleAuth = new \App\Libraries\GoogleAuthService();
		$methods = $sso->getLoginMethods($this->db);

		if (empty($methods['google'])) {
			return redirect()->to('admin/login?google_error=google_disabled');
		}
		if (!$googleAuth->isConfigured()) {
			return redirect()->to('admin/login?google_error=not_configured');
		}

		if (!empty($this->request->getGet('error'))) {
			return redirect()->to('admin/login?google_error=cancelled');
		}

		$code = trim((string) ($this->request->getGet('code') ?? ''));
		$state = trim((string) ($this->request->getGet('state') ?? ''));

		$expectedState = (string) ($this->session->get('google_oauth_state') ?? '');
		$createdAt = (int) ($this->session->get('google_oauth_created_at') ?? 0);
		$ta = (string) ($this->session->get('google_oauth_ta') ?? date('Y'));
		if (!preg_match('/^\d{4}$/', $ta)) {
			$ta = date('Y');
		}

		$this->session->remove(['google_oauth_state', 'google_oauth_created_at', 'google_oauth_ta']);

		if (
			$code === ''
			|| $state === ''
			|| $expectedState === ''
			|| !hash_equals($expectedState, $state)
			|| (time() - $createdAt) > 600
		) {
			return redirect()->to('admin/login?google_error=invalid_state');
		}

		$tokenRes = $googleAuth->exchangeCode($code);
		if (empty($tokenRes['ok'])) {
			return redirect()->to('admin/login?google_error=token_failed');
		}

		$userRes = $googleAuth->fetchUserInfo((string) $tokenRes['access_token']);
		if (empty($userRes['ok']) || !is_array($userRes['user'])) {
			return redirect()->to('admin/login?google_error=userinfo_failed');
		}

		$gUser = $userRes['user'];
		$email = strtolower(trim((string) ($gUser['email'] ?? '')));
		$googleId = trim((string) ($gUser['sub'] ?? ''));
		$emailVerified = filter_var($gUser['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN);

		if (!$emailVerified || $email === '' || $googleId === '') {
			return redirect()->to('admin/login?google_error=unverified_email');
		}

		// Blokir domain @bps.go.id pada jalur Google: pegawai BPS wajib masuk melalui SSO BPS
		if (str_ends_with($email, '@bps.go.id')) {
			return redirect()->to('admin/login?google_error=bps_account_blocked');
		}

		// Whitelist check: cocokkan email pada seluruh akun terdaftar di t_admin (mengikuti role di Manajemen User)
		$matches = $this->db->query(
			"SELECT * FROM t_admin WHERE LOWER(TRIM(email)) = ?",
			[$email]
		)->getResult();

		if (count($matches) > 1) {
			return redirect()->to('admin/login?google_error=duplicate_email');
		}

		if (count($matches) === 0) {
			$gGuestName = trim((string) ($gUser['name'] ?? ''));
			ActivityLogService::record('auth', 'Login Google Ditolak', "Percobaan login Google belum terdaftar di sistem: {$email}", [
				'status'   => 'failed',
				'user_id'  => null,
				'username' => $email,
				'nama'     => $gGuestName !== '' ? $gGuestName : 'Tamu Google',
				'role'     => 'GUEST',
				'metadata' => [
					'Provider' => 'Google OAuth',
					'Email'    => $email,
					'Alasan'   => 'Email belum terdaftar di t_admin (diarahkan ke halaman tamu)',
				],
			]);
			$this->session->set('google_guest_info', [
				'name'    => $gGuestName,
				'email'   => $email,
				'picture' => \App\Libraries\BpsSsoService::sanitizePhotoUrl((string) ($gUser['picture'] ?? '')),
			]);
			return redirect()->to('admin/google_guest');
		}

		$matched = $matches[0];
		if (isset($matched->is_active) && (int) $matched->is_active !== 1) {
			return redirect()->to('admin/login?google_error=account_inactive');
		}

		// Account binding google_id pada login pertama & auto-sync nama/foto jika nama belum diisi
		$existingGoogleId = trim((string) ($matched->google_id ?? ''));
		$gName = trim((string) ($gUser['name'] ?? ''));
		if ($existingGoogleId === '') {
			if ($gName !== '' && ($matched->nama === '' || $matched->nama === $matched->username)) {
				$this->db->query("UPDATE t_admin SET google_id = ?, nama = ? WHERE id = ?", [$googleId, $gName, $matched->id]);
				$matched->nama = $gName;
			} else {
				$this->db->query("UPDATE t_admin SET google_id = ? WHERE id = ?", [$googleId, $matched->id]);
			}
			$matched->google_id = $googleId;
		} elseif (!hash_equals($existingGoogleId, $googleId)) {
			return redirect()->to('admin/login?google_error=google_mismatch');
		}

		$picture = \App\Libraries\BpsSsoService::sanitizePhotoUrl((string) ($gUser['picture'] ?? ''));
		if ($picture !== '' && $picture !== (string) ($matched->foto ?? '')) {
			$this->db->query("UPDATE t_admin SET foto = ? WHERE id = ?", [$picture, $matched->id]);
			$matched->foto = $picture;
		}

		$this->establishAdminSession($matched, $ta, 'google');
		return redirect()->to('admin');
	}

	/**
	 * Halaman guest informatif untuk akun Google yang berhasil login namun belum terdaftar di t_admin.
	 */
	public function google_guest()
	{
		if ($this->session->get('admin_valid') == TRUE && $this->session->get('admin_id') != '') {
			return redirect()->to('admin');
		}

		$guest = $this->session->get('google_guest_info');
		if (!is_array($guest) || empty($guest['email'])) {
			return redirect()->to('admin/login');
		}

		if ($this->request->getGet('clear') === '1') {
			$this->session->remove('google_guest_info');
			return redirect()->to('admin/login');
		}

		$this->response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate');
		return view('admin/google_guest', [
			'guest' => $guest,
		]);
	}

	public function logout()
	{
		$provider = (string) ($this->session->get('auth_provider') ?? 'local');
		$idToken = $this->session->get('sso_id_token');
		if ($this->session->get('admin_id')) {
			ActivityLogService::record('auth', 'Logout', 'Keluar dari sistem AKSARA', [
				'metadata' => ['Provider' => $provider],
			]);
		}
		session()->destroy();

		if ($provider === 'keycloak') {
			$sso = new \App\Libraries\BpsSsoService();
			$logoutUrl = $sso->buildLogoutUrl(is_string($idToken) ? $idToken : null);
			if ($logoutUrl !== null) {
				return redirect()->to($logoutUrl);
			}
		}

		return redirect()->to('admin/login');
	}







	//dda
	public function dda()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}


		$ta = $this->session->get('admin_ta');
		if (empty($ta)) {
			$ta = date('Y');
		}

		$thDda = (string)$ta;
		$thData = ((int)$ta) - 1;
		$thDataStr = (string)$thData;

		/* pagination */
		$total_row		= (int)($this->db->query("SELECT COUNT(*) as total FROM m_list_tabel WHERE is_active = 1")->getRow()->total ?? 0);
		$per_page		= 150;

		$awal	= $this->uri->segment(4);
		$awal	= (empty($awal) || $awal == 1) ? 0 : $awal;

		if (empty($awal) || $awal == 1) {
			$awal = 0;
		}
		$akhir	= $per_page;

		$a['pagi']	= _page($total_row, $per_page, 4, base_url() . "admin/dda/p");

		//ambil variabel URL
		$mau_ke					= $this->uri->segment(3);
		$idu					= $this->uri->segment(4);
		$cari					= addslashes($this->input->post('q') ?? '');

		//ambil variabel post

		$idp					= $this->input->post('idp');
		$nip					= $this->input->post('nip');
		//$tgl					= $this->input->post('tgl');
		//$jam_keluar			= $this->input->post('jam_keluar');
		//$jam_masuk			= $this->input->post('jam_masuk');
		$status					= $this->input->post('status');
		$kepentingan_kel		= $this->input->post('kepentingan_kel');
		$kepentingan_uraian		= $this->input->post('kepentingan_uraian');

		$cari					= $this->input->post('q');
		$nippegawai = $this->session->get('admin_nip');

		//upload config 
		$config['upload_path'] 		= './upload/surat_masuk';
		$config['allowed_types'] 	= 'gif|jpg|png|pdf|doc|docx';
		$config['max_size']			= '2000';
		$config['max_width']  		= '3000';
		$config['max_height'] 		= '3000';

		$this->load->library('upload', $config);

		if ($mau_ke == "konfirmasi") {
			if (!can('input_dda_verif')) {
				return redirect()->back()->with('k', '<div class="alert alert-danger" id="alert">Akses ditolak.</div>');
			}
			$id_konfirmasi = (int)$this->input->get('konfirmasi_id');
			$datpil = $this->db->query("
				SELECT m_t.id, m_t.id as id_tabel, ? as tahun, m_t.no_tabel,
					   COALESCE(ka.link_api, '') as link_tabel,
					   COALESCE(t.is_periksa, 0) as is_periksa,
					   t.catatan_periksa,
					   COALESCE(t.is_confirm, '0') as is_confirm,
					   COALESCE(t.catatan, '-') as catatan,
					   m_t.judul_ind, m_t.judul_en, m_t.id_unitkerja, m.unitkerja_ind, m_t.kondef, m_t.sumber_data
				FROM m_list_tabel m_t
				LEFT JOIN t_status_tahunan t ON t.id_tabel = m_t.id AND t.tahun = ?
				LEFT JOIN m_konfigurasi_api ka ON ka.id_tabel = m_t.id
				LEFT JOIN m_unitkerja m ON m_t.id_unitkerja = m.id_unitkerja
				WHERE m_t.id = ?
			", [(int)$ta, (int)$ta, $id_konfirmasi])->getRow();
			if (!$datpil || !$this->canManageTable($datpil)) {
				return redirect()->to('admin/dda')->with('k', '<div class="alert alert-danger" id="alert">Akses ditolak atau tabel tidak ditemukan.</div>');
			}
			$a['datpil'] = $datpil;
			$a['page']   = "f_konfirmasi";
		} else if ($mau_ke == "act_konfirmasi") {
			if (!can('input_dda_verif')) {
				return redirect()->back()->with('k', '<div class="alert alert-danger" id="alert"><i class="bi bi-shield-x me-2"></i>Akses ditolak: Anda tidak memiliki izin untuk memverifikasi/meng-ACC data.</div>');
			}
			$id_data = (int)$this->input->post('id');
			$tabelRow = $this->db->table('m_list_tabel')->select('id, id_unitkerja')->where('id', $id_data)->get()->getRow();
			if (!$tabelRow || !$this->canManageTable($tabelRow)) {
				return redirect()->back()->with('k', '<div class="alert alert-danger" id="alert">Akses ditolak: Tabel ini berada di luar cakupan tim/unit kerja Anda.</div>');
			}
			$catatan = $this->input->post('catatan');
			$mTabelDinamis = new \App\Models\M_tabeldinamis();
			$mTabelDinamis->upsertStatusTahunan($id_data, (int)$ta, [
				'is_confirm' => '1',
				'catatan'    => $catatan,
			]);
			return redirect()->back()->with('k', '<div class="alert alert-success" id="alert">Data has been updated</div>');
		} else if ($mau_ke == "periksa") {
			$id_konfirmasi = (int)$this->input->get('konfirmasi_id');
			$target_uk = trim((string)($this->request->getGet('unitkerja') ?: ''));
			$datpil = $this->db->query("
				SELECT m_t.id, m_t.id as id_tabel, ? as tahun, m_t.no_tabel,
					   COALESCE(ka.link_api, '') as link_tabel,
					   COALESCE(t.is_periksa, 0) as is_periksa,
					   t.catatan_periksa,
					   COALESCE(t.is_confirm, '0') as is_confirm,
					   COALESCE(t.catatan, '-') as catatan,
					   m_t.judul_ind, m_t.judul_en, m_t.id_unitkerja, m.unitkerja_ind, m_t.kondef, m_t.sumber_data
				FROM m_list_tabel m_t
				LEFT JOIN t_status_tahunan t ON t.id_tabel = m_t.id AND t.tahun = ? AND t.id_unitkerja = ''
				LEFT JOIN m_konfigurasi_api ka ON ka.id_tabel = m_t.id
				LEFT JOIN m_unitkerja m ON m_t.id_unitkerja = m.id_unitkerja
				WHERE m_t.id = ?
			", [(int)$ta, (int)$ta, $id_konfirmasi])->getRow();
			if (!$datpil || !$this->canManageTable($datpil)) {
				return $this->response->setStatusCode(403)->setBody('<div class="alert alert-danger m-3">Akses ditolak: Anda tidak memiliki izin untuk memeriksa tabel ini.</div>');
			}
			$datpil->target_unitkerja = $target_uk;
			if ($target_uk !== '') {
				$ukRow = $this->db->table('m_unitkerja')->where('id_unitkerja', $target_uk)->get()->getRow();
				if ($ukRow) {
					$datpil->unitkerja_ind = $ukRow->unitkerja_ind . ' (' . $target_uk . ')';
				}
			}
			$a['datpil'] = $datpil;
			return view('admin/f_periksa', $a);
		} else if ($mau_ke == "act_periksa") {
			if (!can('input_dda_verif')) {
				return redirect()->back()->with('k', '<div class="alert alert-danger" id="alert"><i class="bi bi-shield-x me-2"></i>Akses ditolak: Anda tidak memiliki izin untuk memverifikasi/meng-ACC data.</div>');
			}
			$id_data = (int)($this->request->getPost('id') ?: $this->input->post('id'));
			$tabelRow = $this->db->table('m_list_tabel')->select('id, id_unitkerja, no_tabel, judul_ind')->where('id', $id_data)->get()->getRow();
			if (!$tabelRow || !$this->canManageTable($tabelRow)) {
				return redirect()->back()->with('k', '<div class="alert alert-danger" id="alert">Akses ditolak: Tabel ini berada di luar cakupan tim/unit kerja Anda.</div>');
			}
			$catatan_verif = trim((string)($this->request->getPost('catatan') ?: ($this->request->getPost('catatan_periksa') ?: ($this->input->post('catatan') ?: $this->input->post('catatan_periksa')))));
			$target_uk = trim((string)($this->request->getPost('unitkerja') ?: ''));
			$mTabelDinamis = new \App\Models\M_tabeldinamis();
			$kontributors = $mTabelDinamis->getKontributorTabel($id_data);
			$statusUk = (count($kontributors) > 1 && $target_uk !== '' && in_array($target_uk, $kontributors, true)) ? $target_uk : '';
			$mTabelDinamis->upsertStatusTahunan($id_data, (int)$ta, [
				'is_confirm' => '1',
				'catatan'    => $catatan_verif,
			], $statusUk);
			$tblLabel = !empty($tabelRow->no_tabel) ? ('Tabel ' . $tabelRow->no_tabel . ' ' . $tabelRow->judul_ind) : (string)($tabelRow->judul_ind ?? ('ID ' . $id_data));
			ActivityLogService::record('dda', 'Verifikasi ACC', 'Memverifikasi (ACC) ' . mb_strimwidth($tblLabel, 0, 220, '...') . " (Tahun {$ta})", [
				'target_type' => 'tabel',
				'target_id'   => (string)$id_data,
				'metadata'    => [
					'ID Tabel'   => $id_data,
					'Tahun DDA'  => (int)$ta,
					'Kontributor' => $statusUk !== '' ? $statusUk : (string)$tabelRow->id_unitkerja,
					'Catatan'    => $catatan_verif !== '' ? $catatan_verif : '-',
				],
			]);
			return redirect()->back()->with('k', '<div class="alert alert-success" id="alert">Data berhasil diverifikasi</div>');
		} else if ($mau_ke == "kondef") {
			$id_tabel = (int)$this->input->get('id');
			$datpil = $this->db->query("SELECT m.id, m.id as id_tabel, m.no_tabel, m.judul_ind, m.judul_en, m.kondef, m.id_unitkerja, m.sumber_data FROM m_list_tabel m WHERE m.id = ?", [$id_tabel])->getRow();
			if (!$datpil || !$this->canManageTable($datpil)) {
				return redirect()->to('admin/dda')->with('k', '<div class="alert alert-danger" id="alert">Akses ditolak atau tabel tidak ditemukan.</div>');
			}
			$a['datpil'] = $datpil;
			$a['page']   = "f_kondef";
		} else if ($mau_ke == "kondef_update") {
			if (!can('input_dda_input')) {
				return redirect()->to('admin/dda')->with('k', '<div class="alert alert-danger" id="alert">Akses ditolak: Role Anda hanya dapat melihat Konsep & Definisi (Read-Only).</div>');
			}
			$idp      = (int)$this->input->post('idp');
			$tabelRow = $this->db->table('m_list_tabel')->select('id, id_unitkerja')->where('id', $idp)->get()->getRow();
			if (!$tabelRow || !$this->canManageTable($tabelRow)) {
				return redirect()->to('admin/dda')->with('k', '<div class="alert alert-danger" id="alert">Akses ditolak: Anda tidak berwenang memperbarui Kondef tabel instansi lain.</div>');
			}
			$kondef = $this->input->post('kondef');
			$this->db->query("UPDATE m_list_tabel SET kondef = ? WHERE id = ?", [$kondef, $idp]);
			ActivityLogService::record('dda', 'Edit Kondef', "Memperbarui Konsep & Definisi tabel ID {$idp}", [
				'target_type' => 'tabel',
				'target_id'   => (string)$idp,
			]);
			$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Konsep & Definisi berhasil diperbarui.</div>");
			return redirect()->back();
		} else if ($mau_ke == "view_tabel") {
			$id_unitkerja = trim((string)$this->input->get('id'));
			$unit_row = $this->db->table('m_unitkerja')->where('id_unitkerja', $id_unitkerja)->get()->getRow();
			$a['nama_unitkerja']   = $unit_row->unitkerja_ind ?? strtoupper($id_unitkerja);
			$a['target_unitkerja'] = $id_unitkerja;
			$a['is_bps']           = ($this->session->get('admin_unitkerja') == 'bps');
			$a['ta']               = $ta;
			$a['data'] = $this->db->query("
				SELECT 
					m.id as id,
					m.id as id_master,
					m.no_tabel as no_tabel,
					m.judul_ind, m.judul_en, m.kondef, m.id_unitkerja, m.jenis_sumber,
					m.id as id_tahun_tabel,
					COALESCE(t.tahun, ?) as tahun,
					COALESCE(t.is_confirm, '0') as is_confirm,
					COALESCE(tp.is_publish, 0) as is_publish,
					CASE 
						WHEN (m.jenis_sumber = 'dinamis' OR mi.id IS NOT NULL) THEN 
							CASE WHEN EXISTS (
								SELECT 1 FROM t_nilai_dinamis nd
								WHERE nd.id_indikator = mi.id
								  AND nd.tahun_data = ?
								  AND nd.id_unitkerja = (CASE WHEN tk.id_unitkerja IS NOT NULL THEN ? ELSE '' END)
								  AND (nd.nilai IS NOT NULL OR (nd.simbol IS NOT NULL AND nd.simbol != ''))
							) THEN 1 ELSE 0 END
						WHEN m.jenis_sumber = 'api_kominfo' AND (ka.link_api LIKE '%view_portal_tabel%' OR (ka.id_api IS NOT NULL AND ka.id_api != '')) THEN
							CASE WHEN ka.tahun_tersedia IS NOT NULL AND ka.tahun_tersedia != '' AND (FIND_IN_SET(?, ka.tahun_tersedia) > 0 OR ka.tahun_tersedia LIKE ?) THEN 1 ELSE 0 END
						WHEN t.is_periksa = 1 THEN 1
						ELSE 0
					END as is_periksa,
					t.catatan_periksa, t.catatan,
					COALESCE(ka.link_api, '') as link_tabel,
					CASE 
						WHEN m.jenis_sumber = 'api_kominfo' THEN 0 
						WHEN m.jenis_sumber = 'dinamis' THEN 1 
						WHEN mi.id IS NOT NULL THEN 1 
						ELSE 0 
					END as is_dynamic,
					ka.id_api,
					ka.tahun_tersedia,
					(CASE WHEN tk.id_unitkerja IS NOT NULL THEN 1 ELSE 0 END) as is_multi_kontributor
				FROM m_list_tabel m
				LEFT JOIN t_tabel_kontributor tk ON tk.id_tabel = m.id AND tk.id_unitkerja = ?
				LEFT JOIN t_status_tahunan tp ON m.id = tp.id_tabel AND tp.tahun = ? AND tp.id_unitkerja = ''
				LEFT JOIN t_status_tahunan t ON m.id = t.id_tabel AND t.tahun = ? AND t.id_unitkerja = (CASE WHEN tk.id_unitkerja IS NOT NULL THEN ? ELSE '' END)
				LEFT JOIN m_indikator_tabel mi ON mi.id_tabel = m.id
				LEFT JOIN m_konfigurasi_api ka ON ka.id_tabel = m.id
				WHERE (m.id_unitkerja = ? OR tk.id_unitkerja = ?) AND m.is_active = 1
				ORDER BY m.no_tabel ASC, m.id ASC
			", [$thDda, $thData, $id_unitkerja, $thDataStr, "%$thDataStr%", $id_unitkerja, $thDda, $thDda, $id_unitkerja, $id_unitkerja, $id_unitkerja])->getResult();
			$this->sortPeriksaRowsByNoTabel($a['data']);
			$a['page'] = "l_dda_periksa";
		} else if ($mau_ke == "periksa_tabel") {
			$id_unitkerja = trim((string)$this->input->get('id'));
			$unit_row = $this->db->table('m_unitkerja')->where('id_unitkerja', $id_unitkerja)->get()->getRow();
			$a['nama_unitkerja']   = $unit_row->unitkerja_ind ?? strtoupper($id_unitkerja);
			$a['target_unitkerja'] = $id_unitkerja;
			$a['is_bps']           = ($this->session->get('admin_unitkerja') == 'bps');
			$a['ta']               = $ta;
			$a['data'] = $this->db->query("
				SELECT 
					m.id as id,
					m.id as id_master,
					m.no_tabel as no_tabel,
					m.judul_ind, m.judul_en, m.kondef, m.id_unitkerja, m.jenis_sumber,
					m.id as id_tahun_tabel,
					COALESCE(t.tahun, ?) as tahun,
					COALESCE(t.is_confirm, '0') as is_confirm,
					COALESCE(tp.is_publish, 0) as is_publish,
					CASE 
						WHEN (m.jenis_sumber = 'dinamis' OR mi.id IS NOT NULL) THEN 
							CASE WHEN EXISTS (
								SELECT 1 FROM t_nilai_dinamis nd
								WHERE nd.id_indikator = mi.id
								  AND nd.tahun_data = ?
								  AND nd.id_unitkerja = (CASE WHEN tk.id_unitkerja IS NOT NULL THEN ? ELSE '' END)
								  AND (nd.nilai IS NOT NULL OR (nd.simbol IS NOT NULL AND nd.simbol != ''))
							) THEN 1 ELSE 0 END
						WHEN m.jenis_sumber = 'api_kominfo' AND (ka.link_api LIKE '%view_portal_tabel%' OR (ka.id_api IS NOT NULL AND ka.id_api != '')) THEN
							CASE WHEN ka.tahun_tersedia IS NOT NULL AND ka.tahun_tersedia != '' AND (FIND_IN_SET(?, ka.tahun_tersedia) > 0 OR ka.tahun_tersedia LIKE ?) THEN 1 ELSE 0 END
						WHEN t.is_periksa = 1 THEN 1
						ELSE 0
					END as is_periksa,
					t.catatan_periksa, t.catatan,
					COALESCE(ka.link_api, '') as link_tabel,
					CASE 
						WHEN m.jenis_sumber = 'api_kominfo' THEN 0 
						WHEN m.jenis_sumber = 'dinamis' THEN 1 
						WHEN mi.id IS NOT NULL THEN 1 
						ELSE 0 
					END as is_dynamic,
					ka.id_api,
					ka.tahun_tersedia,
					(CASE WHEN tk.id_unitkerja IS NOT NULL THEN 1 ELSE 0 END) as is_multi_kontributor
				FROM m_list_tabel m
				LEFT JOIN t_tabel_kontributor tk ON tk.id_tabel = m.id AND tk.id_unitkerja = ?
				LEFT JOIN t_status_tahunan tp ON m.id = tp.id_tabel AND tp.tahun = ? AND tp.id_unitkerja = ''
				LEFT JOIN t_status_tahunan t ON m.id = t.id_tabel AND t.tahun = ? AND t.id_unitkerja = (CASE WHEN tk.id_unitkerja IS NOT NULL THEN ? ELSE '' END)
				LEFT JOIN m_indikator_tabel mi ON mi.id_tabel = m.id
				LEFT JOIN m_konfigurasi_api ka ON ka.id_tabel = m.id
				WHERE (m.id_unitkerja = ? OR tk.id_unitkerja = ?) AND m.is_active = 1
				ORDER BY m.no_tabel ASC, m.id ASC
				LIMIT ?, ?
			", [$thDda, $thData, $id_unitkerja, $thDataStr, "%$thDataStr%", $id_unitkerja, $thDda, $thDda, $id_unitkerja, $id_unitkerja, $id_unitkerja, (int)$awal, (int)$akhir])->getResult();
			$this->sortPeriksaRowsByNoTabel($a['data']);
			$a['page'] = "l_dda_periksa";
		} else {
			$unitkerjalogin = $this->session->get('admin_unitkerja');

			if ($unitkerjalogin == 'bps') {
				/* pagination */
				$total_row		= (int)($this->db->query("SELECT COUNT(*) as total FROM m_unitkerja")->getRow()->total ?? 0);
				$per_page		= 150;

				$awal	= $this->uri->segment(4);
				$awal	= (empty($awal) || $awal == 1) ? 0 : $awal;

				if (empty($awal) || $awal == 1) {
					$awal = 0;
				}
				$akhir	= $per_page;

				$a['pagi']	= _page($total_row, $per_page, 4, base_url() . "admin/dda/p");

				$level = $this->session->get('admin_level');
				if ($level == 'Admin' || $level == 'Super Admin') {
					if ($this->request->getGet('action') === 'reset_dda') {
						$this->session->remove('sess_dda_filter_jenis');
					}

					$filter_jenis = $this->request->getGet('filter_jenis');
					if ($filter_jenis !== null) {
						$this->session->set('sess_dda_filter_jenis', $filter_jenis);
					} else {
						$filter_jenis = $this->session->get('sess_dda_filter_jenis') ?? 'all';
					}
					$a['selected_jenis'] = $filter_jenis;

					$where_sql = "";
					$params = [];
					if ($filter_jenis !== 'all' && in_array($filter_jenis, ['opd', 'vertikal'])) {
						$where_sql = "WHERE jenis_instansi = ?";
						$params[] = $filter_jenis;
					}

					$count_sql = "SELECT COUNT(*) as total FROM m_unitkerja $where_sql";
					$total_row = (int)($this->db->query($count_sql, $params)->getRow()->total ?? 0);
					$a['pagi'] = _page($total_row, $per_page, 4, base_url() . "admin/dda/p");

					$params[] = (int)$awal;
					$params[] = (int)$akhir;
					$a['data'] = $this->db->query("SELECT * FROM m_unitkerja $where_sql ORDER BY unitkerja_ind LIMIT ?, ?", $params)->getResult();
				} else {
					$user_wali = $this->session->get('admin_user');
					$user_level = strtolower(trim((string)$this->session->get('admin_level')));
					if ($user_level == 'lo') {
						$user_id = (int)$this->session->get('admin_id');
						$user_teams = $this->db->query("SELECT kode_tim FROM t_tim_anggota WHERE id_admin = ?", [$user_id])->getResultArray();
						$team_codes = array_filter(array_column($user_teams, 'kode_tim'));
						if (!empty($user_wali) && !in_array($user_wali, $team_codes)) {
							$team_codes[] = $user_wali;
						}
						if (!empty($team_codes)) {
							$in_clause = implode(',', array_fill(0, count($team_codes), '?'));
							$a['data'] = $this->db->query("SELECT * FROM m_unitkerja WHERE user_wali IN ($in_clause) ORDER BY unitkerja_ind ASC", $team_codes)->getResult();
						} else {
							$a['data'] = [];
						}
					} else if ($user_level == 'spv') {
						$a['data'] = $this->db->query("SELECT * FROM m_unitkerja where user_spv=? ORDER BY unitkerja_ind ASC", [$user_wali])->getResult();
					}
				}

				$a['page']		= "l_dda_admin";
			} else {
				$unit_row = $this->db->table('m_unitkerja')->where('id_unitkerja', $unitkerjalogin)->get()->getRow();
				$a['nama_unitkerja']   = $unit_row->unitkerja_ind ?? strtoupper((string)$unitkerjalogin);
				$a['target_unitkerja'] = $unitkerjalogin;
				$a['is_bps']           = false;
				$a['ta']               = $ta;
				$a['data'] = $this->db->query("
					SELECT 
						m.id as id,
						m.id as id_master,
						m.no_tabel as no_tabel,
						m.judul_ind, m.judul_en, m.kondef, m.id_unitkerja, m.jenis_sumber,
						m.id as id_tahun_tabel,
						COALESCE(t.tahun, ?) as tahun,
						COALESCE(t.is_confirm, '0') as is_confirm,
						COALESCE(tp.is_publish, 0) as is_publish,
						CASE 
							WHEN (m.jenis_sumber = 'dinamis' OR mi.id IS NOT NULL) THEN 
								CASE WHEN EXISTS (
									SELECT 1 FROM t_nilai_dinamis nd
									WHERE nd.id_indikator = mi.id
									  AND nd.tahun_data = ?
									  AND nd.id_unitkerja = (CASE WHEN tk.id_unitkerja IS NOT NULL THEN ? ELSE '' END)
									  AND (nd.nilai IS NOT NULL OR (nd.simbol IS NOT NULL AND nd.simbol != ''))
								) THEN 1 ELSE 0 END
							WHEN m.jenis_sumber = 'api_kominfo' AND (ka.link_api LIKE '%view_portal_tabel%' OR (ka.id_api IS NOT NULL AND ka.id_api != '')) THEN
								CASE WHEN ka.tahun_tersedia IS NOT NULL AND ka.tahun_tersedia != '' AND (FIND_IN_SET(?, ka.tahun_tersedia) > 0 OR ka.tahun_tersedia LIKE ?) THEN 1 ELSE 0 END
							WHEN t.is_periksa = 1 THEN 1
							ELSE 0
						END as is_periksa,
						t.catatan_periksa, t.catatan,
						COALESCE(ka.link_api, '') as link_tabel,
						CASE 
						WHEN m.jenis_sumber = 'api_kominfo' THEN 0 
						WHEN m.jenis_sumber = 'dinamis' THEN 1 
						WHEN mi.id IS NOT NULL THEN 1 
						ELSE 0 
					END as is_dynamic,
						ka.id_api,
						ka.tahun_tersedia,
						(CASE WHEN tk.id_unitkerja IS NOT NULL THEN 1 ELSE 0 END) as is_multi_kontributor
					FROM m_list_tabel m
					LEFT JOIN t_tabel_kontributor tk ON tk.id_tabel = m.id AND tk.id_unitkerja = ?
					LEFT JOIN t_status_tahunan tp ON m.id = tp.id_tabel AND tp.tahun = ? AND tp.id_unitkerja = ''
					LEFT JOIN t_status_tahunan t ON m.id = t.id_tabel AND t.tahun = ? AND t.id_unitkerja = (CASE WHEN tk.id_unitkerja IS NOT NULL THEN ? ELSE '' END)
					LEFT JOIN m_indikator_tabel mi ON mi.id_tabel = m.id
					LEFT JOIN m_konfigurasi_api ka ON ka.id_tabel = m.id
					WHERE (m.id_unitkerja = ? OR tk.id_unitkerja = ?) AND m.is_active = 1
					ORDER BY m.no_tabel ASC, m.id ASC
				", [$thDda, $thData, $unitkerjalogin, $thDataStr, "%$thDataStr%", $unitkerjalogin, $thDda, $thDda, $unitkerjalogin, $unitkerjalogin, $unitkerjalogin])->getResult();
				$this->sortPeriksaRowsByNoTabel($a['data']);
				$a['page'] = "l_dda_periksa";
			}
		}

		return view('admin/index', $a);
	}

	/**
	 * Urutkan daftar tabel berdasarkan no_tabel secara natural (mis. 2.3.2 sebelum 2.3.10);
	 * baris tanpa no_tabel ditempatkan di bagian akhir.
	 */
	private function sortPeriksaRowsByNoTabel(array &$rows): void
	{
		usort($rows, static function ($x, $y) {
			$nx = trim((string) ($x->no_tabel ?? ''));
			$ny = trim((string) ($y->no_tabel ?? ''));
			if ($nx === '' && $ny === '') {
				return ((int) $x->id) <=> ((int) $y->id);
			}
			if ($nx === '') {
				return 1;
			}
			if ($ny === '') {
				return -1;
			}
			$cmp = strnatcasecmp($nx, $ny);
			return ($cmp !== 0) ? $cmp : (((int) $x->id) <=> ((int) $y->id));
		});
	}



	public function forum_diskusi()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}


		// Email settings moved to actions

		$ta = $this->session->get('admin_ta');

		/* pagination dinonaktifkan: semua OPD langsung ditampilkan dan di-scroll di dalam kontainer */
		$a['pagi'] = '';

		//ambil variabel URL
		$mau_ke					= $this->uri->segment(3);
		$idu					= $this->uri->segment(4);
		$cari					= addslashes($this->input->post('q') ?? '');
		$unitkerjalogin			= $this->session->get('admin_unitkerja');
		$email 					= $this->session->get('admin_email');
		$nama 					= $this->session->get('admin_nama');

		if ($mau_ke == 'view_topik') {
			$id_unitkerja = (string)$this->input->get('id');
			if ($unitkerjalogin == 'bps' || $this->session->get('admin_level') == 'kominfo') {
				$a['data']		= $this->db->query("SELECT * FROM m_forumtopic where id_unitkerja=? ORDER BY id_topik DESC", [$id_unitkerja])->getResult();
				$a['page']		= "l_forum_topik";
			} else {
				if ($id_unitkerja !== (string)$unitkerjalogin) {
					return redirect()->to('admin/forum_diskusi/view_topik?id=' . urlencode((string)$unitkerjalogin));
				}
				$a['data']		= $this->db->query("SELECT * FROM m_forumtopic where id_unitkerja=? ORDER BY id_topik DESC", [$unitkerjalogin])->getResult();
				$a['page']		= "l_forum_topik";
			}
		} else if ($mau_ke == 'add_topik') {
			return redirect()->to('admin/forum_diskusi');
		} else if ($mau_ke == 'act_add_topik') {
			$hariini      = date('Y-m-d');
			$nama_topik   = trim((string)$this->input->post('nama_topik'));
			$id_unitkerja = ($unitkerjalogin == 'bps' || $this->session->get('admin_level') == 'kominfo')
				? $this->input->post('id_unitkerja')
				: $unitkerjalogin;
			$user_id      = $this->session->get('admin_user');

			$this->db->query("INSERT INTO m_forumtopic VALUES (NULL, ?, ?, ?, ?)", [$id_unitkerja, $nama_topik, $user_id, $hariini]);

			$dataemail    = $this->db->query("select * from t_admin where id_unitkerja=?", [$id_unitkerja])->getRow();
			$emailtopik   = $dataemail->email ?? '';
			$namatopik    = $dataemail->nama ?? '';

			$data_lo      = $this->db->query("select * from m_unitkerja where id_unitkerja=?", [$id_unitkerja])->getRow();
			$lo           = $data_lo->user_wali ?? '';
			$dataemail_lo = $lo !== '' ? $this->db->query("select * from t_admin where username=?", [$lo])->getRow() : null;
			$email_lo     = $dataemail_lo->email ?? '';

			$smtpEnabled = filter_var(env('SMTP_ENABLED', false), FILTER_VALIDATE_BOOLEAN);
			if ($smtpEnabled && !empty($emailtopik) && filter_var($emailtopik, FILTER_VALIDATE_EMAIL) && class_exists('\PHPMailer')) {
				try {
					$mail = new \PHPMailer();
					$mail->IsSMTP();
					$mail->Timeout    = 5;
					$mail->SMTPAuth   = true;
					$mail->SMTPSecure = "ssl";
					$mail->Host       = env('SMTP_HOST', 'ssl://smtp.bps.go.id');
					$mail->Port       = (int)env('SMTP_PORT', 465);
					$mail->Username   = env('SMTP_USER', 'ipds3300@bps.go.id');
					$mail->Password   = env('SMTP_PASS', '');
					$mail->SetFrom(env('SMTP_USER', 'ipds3300@bps.go.id'), 'Bidang IPDS BPS. Prov Jawa Tengah');
					$mail->Subject    = "Forum Diskusi Jawa Tengah Dalam Angka";
					$mail->Body       = $nama_topik . " telah ditambahkan";
					$mail->AddAddress($emailtopik, $namatopik);
					if (!empty($email_lo) && filter_var($email_lo, FILTER_VALIDATE_EMAIL)) {
						$mail->AddCC($email_lo);
					}
					$mail->Send();
				} catch (\Throwable $e) {
					// Ignore email failure so forum post succeeds
				}
			}

			$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Topik Telah Ditambahkan</div>");
			return redirect()->to('admin/forum_diskusi/view_topik?id=' . urlencode((string)$id_unitkerja));
		} else if ($mau_ke == 'view_comment') {
			$id_unitkerja = ($unitkerjalogin == 'bps' || $this->session->get('admin_level') == 'kominfo')
				? $this->input->get('id_unitkerja')
				: $unitkerjalogin;
			$id_topik     = (int)$this->input->get('id_topik');
			$topikRow     = $this->db->query("SELECT * FROM m_forumtopic WHERE id_topik = ? LIMIT 1", [$id_topik])->getRow();
			if (!$topikRow || ($unitkerjalogin != 'bps' && $this->session->get('admin_level') != 'kominfo' && $topikRow->id_unitkerja !== $unitkerjalogin)) {
				return redirect()->to('admin/forum_diskusi');
			}
			$a['data']    = $this->db->query("SELECT * FROM forumcomment WHERE id_topik = ? ORDER BY id ASC", [$id_topik])->getResult();
			$a['page']    = "l_forum_komen";
		} else if ($mau_ke == 'add_comment') {
			$hariini      = date('Y-m-d');
			$comment      = trim((string)$this->input->post('comment'));
			$id_topik     = (int)$this->input->post('id_topik');
			$id_unitkerja = ($unitkerjalogin == 'bps' || $this->session->get('admin_level') == 'kominfo')
				? $this->input->post('id_unitkerja')
				: $unitkerjalogin;
			$user_id      = $this->session->get('admin_user');

			$this->db->query("INSERT INTO forumcomment VALUES (NULL, ?, ?, ?, ?)", [$id_topik, $comment, $user_id, $hariini]);

			$dataemail    = $this->db->query("select * from t_admin where id_unitkerja=?", [$id_unitkerja])->getRow();
			$emailcomment = $dataemail->email ?? '';
			$namacomment  = $dataemail->nama ?? '';

			$data_lo      = $this->db->query("select * from m_unitkerja where id_unitkerja=?", [$id_unitkerja])->getRow();
			$lo           = $data_lo->user_wali ?? '';
			$dataemail_lo = $lo !== '' ? $this->db->query("select * from t_admin where username=?", [$lo])->getRow() : null;
			$email_lo     = $dataemail_lo->email ?? '';

			$smtpEnabled = filter_var(env('SMTP_ENABLED', false), FILTER_VALIDATE_BOOLEAN);
			if ($smtpEnabled && !empty($emailcomment) && filter_var($emailcomment, FILTER_VALIDATE_EMAIL) && class_exists('\PHPMailer')) {
				try {
					$mail = new \PHPMailer();
					$mail->IsSMTP();
					$mail->Timeout    = 5;
					$mail->SMTPAuth   = true;
					$mail->SMTPSecure = "ssl";
					$mail->Host       = env('SMTP_HOST', 'ssl://smtp.bps.go.id');
					$mail->Port       = (int)env('SMTP_PORT', 465);
					$mail->Username   = env('SMTP_USER', 'ipds3300@bps.go.id');
					$mail->Password   = env('SMTP_PASS', '');
					$mail->SetFrom(env('SMTP_USER', 'ipds3300@bps.go.id'), 'Bidang IPDS BPS. Prov Jawa Tengah');
					$mail->Subject    = "Forum Diskusi Jawa Tengah Dalam Angka";
					$mail->Body       = $comment . " telah ditambahkan";
					$mail->AddAddress($emailcomment, $namacomment);
					if (!empty($email_lo) && filter_var($email_lo, FILTER_VALIDATE_EMAIL)) {
						$mail->AddCC($email_lo);
					}
					$mail->Send();
				} catch (\Throwable $e) {
					// Ignore email failure
				}
			}
			$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Komentar Telah Ditambahkan</div>");
			return redirect()->to('admin/forum_diskusi/view_comment?id_unitkerja=' . urlencode((string)$id_unitkerja) . '&id_topik=' . $id_topik);
		} else if ($mau_ke == 'del_comment') {
			$id_comment   = (int)$this->input->post('id_comment');
			$id_topik     = (int)$this->input->post('id_topik');
			$id_unitkerja = ($unitkerjalogin == 'bps' || $this->session->get('admin_level') == 'kominfo')
				? $this->input->post('id_unitkerja')
				: $unitkerjalogin;
			$currentUser  = trim((string)($this->session->get('admin_user') ?? ''));

			$commentRow = $id_comment > 0
				? $this->db->query("SELECT id, id_topik, user_id FROM forumcomment WHERE id = ? LIMIT 1", [$id_comment])->getRow()
				: null;

			if (!$commentRow) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Komentar tidak ditemukan.</div>");
			} elseif ($currentUser === '' || strcasecmp(trim((string)$commentRow->user_id), $currentUser) !== 0) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Akses ditolak: Anda hanya dapat menghapus komentar milik sendiri.</div>");
			} else {
				$this->db->query("DELETE FROM forumcomment WHERE id = ? AND user_id = ?", [$id_comment, $commentRow->user_id]);
				$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Komentar berhasil dihapus.</div>");
				$id_topik = (int)$commentRow->id_topik;
			}

			return redirect()->to('admin/forum_diskusi/view_comment?id_unitkerja=' . urlencode((string)$id_unitkerja) . '&id_topik=' . $id_topik);
		} else if ($mau_ke == 'del_topik') {
			$id_topik     = (int)$this->input->post('id_topik');
			$id_unitkerja = ($unitkerjalogin == 'bps' || $this->session->get('admin_level') == 'kominfo')
				? trim((string)$this->input->post('id_unitkerja'))
				: (string)$unitkerjalogin;
			$currentUser  = trim((string)($this->session->get('admin_user') ?? ''));

			$topikRow = $id_topik > 0
				? $this->db->query("SELECT id_topik, id_unitkerja, user_id FROM m_forumtopic WHERE id_topik = ? LIMIT 1", [$id_topik])->getRow()
				: null;

			if (!$topikRow) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Topik diskusi tidak ditemukan.</div>");
			} elseif ($unitkerjalogin != 'bps' && $this->session->get('admin_level') != 'kominfo' && $topikRow->id_unitkerja != $unitkerjalogin) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Akses ditolak: Anda tidak memiliki izin pada topik ini.</div>");
			} elseif ($currentUser === '' || strcasecmp(trim((string)$topikRow->user_id), $currentUser) !== 0) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Akses ditolak: Anda hanya dapat menghapus topik milik sendiri.</div>");
			} else {
				$this->db->query("DELETE FROM forumcomment WHERE id_topik = ?", [$id_topik]);
				$this->db->query("DELETE FROM m_forumtopic WHERE id_topik = ? AND user_id = ?", [$id_topik, $topikRow->user_id]);
				$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Topik diskusi berhasil dihapus.</div>");
				$id_unitkerja = (string)$topikRow->id_unitkerja;
			}

			return redirect()->to('admin/forum_diskusi/view_topik?id=' . urlencode((string)$id_unitkerja));
		} else {
			if ($unitkerjalogin == 'bps') {
				$level = $this->session->get('admin_level');
				if ($this->session->get('admin_user') == 'diseminasi' || $level == 'Admin' || $level == 'Super Admin') {
					$a['data']		= $this->db->query("SELECT * FROM m_unitkerja ORDER BY unitkerja_ind ASC")->getResult();
				} else {
					$user_wali = $this->session->get('admin_user');
					$user_level = strtolower(trim((string)$this->session->get('admin_level')));
					if ($user_level == 'lo') {
						$user_id = (int)$this->session->get('admin_id');
						$user_teams = $this->db->query("SELECT kode_tim FROM t_tim_anggota WHERE id_admin = ?", [$user_id])->getResultArray();
						$team_codes = array_filter(array_column($user_teams, 'kode_tim'));
						if (!empty($user_wali) && !in_array($user_wali, $team_codes)) {
							$team_codes[] = $user_wali;
						}
						if (!empty($team_codes)) {
							$in_clause = implode(',', array_fill(0, count($team_codes), '?'));
							$a['data'] = $this->db->query("SELECT * FROM m_unitkerja WHERE user_wali IN ($in_clause) ORDER BY unitkerja_ind ASC", $team_codes)->getResult();
						} else {
							$a['data'] = [];
						}
					} else if ($user_level == 'spv') {
						$a['data'] = $this->db->query("SELECT * FROM m_unitkerja where user_spv=? ORDER BY unitkerja_ind ASC", [$user_wali])->getResult();
					}
				}
				$a['page']		= "l_forum";
			} else if ($this->session->get('admin_level') == 'kominfo') {
				$a['data']		= $this->db->query("SELECT * FROM m_unitkerja ORDER BY unitkerja_ind ASC")->getResult();
				$a['page']		= "l_forum";
			} else {
				return redirect()->to('admin/forum_diskusi/view_topik?id=' . urlencode((string)$unitkerjalogin));
			}
		}
		return view('admin/index', $a);
	}

	//master_tabel
	// =========================================================================
	// FUNGSI CEK KONFLIK NOMOR TABEL (AJAX)
	// Memeriksa secara realtime apakah nomor tabel sudah terpakai
	// =========================================================================
	public function check_new_table_conflict() {
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setStatusCode(401)->setJSON(["conflict" => false, "message" => "Unauthorized"]);
		}
		if (!can('master_tabel')) {
			return $this->response->setStatusCode(403)->setJSON(["conflict" => false, "message" => "Forbidden"]);
		}
		// Ambil dan bersihkan nomor tabel dari spasi
		$no_tabel = trim(preg_replace('/\s+/', '', (string)$this->request->getPost("no_tabel")));
		$ta = $this->request->getPost("tahun") ?: ($this->session->get("admin_ta") ?: ($this->session->get("sess_tahun") ?: date("Y")));
		$exclude_id_tabel = $this->request->getPost("exclude_id_tabel") ?: $this->request->getPost("exclude_id");
		
		if (!$no_tabel) {
			return $this->response->setJSON(["conflict" => false]);
		}
		
		// Query cek apakah nomor tabel sudah ada di m_list_tabel
		$sql = "
			SELECT m.id, m.no_tabel, m.judul_ind, COALESCE(u.unitkerja_ind, m.id_unitkerja) as unitkerja_ind
			FROM m_list_tabel m
			LEFT JOIN m_unitkerja u ON m.id_unitkerja = u.id_unitkerja
			WHERE m.no_tabel = ? AND m.is_active = 1
		";
		$params = [$no_tabel];
		
		// Kecualikan ID tabel tertentu (jika sedang dalam mode edit)
		if (!empty($exclude_id_tabel)) {
			$sql .= " AND m.id != ? ";
			$params[] = (int)$exclude_id_tabel;
		}
		$sql .= " LIMIT 1 ";
		
		$exists = $this->db->query($sql, $params)->getRow();
		
		// Jika ditemukan nomor kembar/konflik, kembalikan data tabel yang sudah memakai nomor tersebut
		if ($exists) {
			return $this->response->setJSON([
				"conflict"       => true, 
				"no_tabel"       => $no_tabel,
				"existing_judul" => $exists->judul_ind,
				"existing_opd"   => $exists->unitkerja_ind ?: '-'
			]);
		}
		return $this->response->setJSON(["conflict" => false]);
	}

	// =========================================================================
	// FUNGSI CARI NOMOR TABEL TERAKHIR DI SUB-BAB (AJAX LIVE SUGGESTION)
	// Mendeteksi nomor terakhir secara adaptif:
	// - Bab 2-tingkat (Bab.Nomor, misal Bab 8, 11, 14): ketik "11" atau "11." -> "11.10"
	// - Bab 3-tingkat (Bab.Subbab.Nomor, misal Bab 1, 4): ketik "1.1" -> "1.1.9"
	// =========================================================================
	public function ajax_get_last_table_number()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setStatusCode(401)->setJSON(['status' => false, 'message' => 'Unauthorized']);
		}
		if (!can('master_tabel')) {
			return $this->response->setStatusCode(403)->setJSON(['status' => false, 'message' => 'Forbidden']);
		}
		// Ambil variabel GET: prefix dan tahun
		$prefix = trim((string)$this->request->getGet('prefix'));
		$tahun  = $this->request->getGet('tahun') ?: ($this->session->get('admin_ta') ?: date('Y'));

		// Bersihkan spasi
		$prefix = preg_replace('/\s+/', '', $prefix);

		if (empty($prefix)) {
			return $this->response->setJSON(['status' => false]);
		}

		// 1. Ekstrak nomor bab pertama (misal dari "11", "11.", "1.1", "4.1.22")
		if (!preg_match('/^(\d+)(\.|$)/', $prefix, $bm)) {
			return $this->response->setJSON(['status' => false]);
		}
		$bab = $bm[1];

		// 2. Periksa apakah bab ini merupakan Bab 2-Tingkat (Bab.Nomor) atau Bab 3-Tingkat (Bab.Subbab.Nomor)
		$all_bab_tables = $this->db->query(
			"SELECT no_tabel FROM m_list_tabel WHERE is_active = 1 AND no_tabel LIKE ? ORDER BY id ASC",
			[$bab . '.%']
		)->getResult();

		$is_pure_2tier = false;
		if (!empty($all_bab_tables)) {
			$count_2tier = 0;
			$count_3tier = 0;
			foreach ($all_bab_tables as $tb) {
				$dots = substr_count(trim((string)$tb->no_tabel), '.');
				if ($dots === 1) {
					$count_2tier++;
				} else if ($dots >= 2) {
					$count_3tier++;
				}
			}
			// Bab 2-tingkat murni (seperti Bab 8, 11, 14)
			if ($count_2tier > 0 && $count_3tier === 0) {
				$is_pure_2tier = true;
			}
		}

		// 3. Tentukan Target Prefix Berdasarkan Pola Bab:
		$target_prefix = null;
		$is_2tier_mode = false;

		if ($is_pure_2tier) {
			// KASUS A: BAB 2-TINGKAT (Misal Bab 8, 11, 14)
			// Mengetik "11", "11.", atau "11.1" merujuk ke prefix bab "11."
			$target_prefix = $bab . '.';
			$is_2tier_mode = true;
		} else {
			// KASUS B: BAB 3-TINGKAT (Misal Bab 1, 2, 3, 4, dst.)
			// Membutuhkan minimal sub-bab (misal "1.1" atau "1.1.")
			if (preg_match('/^(\d+\.\d+)(\.|$)/', $prefix, $m)) {
				$target_prefix = $m[1] . '.';
			} else {
				// User baru mengetik bab saja (misal "1" atau "1.") pada bab 3-tingkat.
				// Tahan dan jangan beri saran prematur, tunggu sampai sub-bab diketik.
				return $this->response->setJSON(['status' => false]);
			}
		}

		// 4. Query seluruh tabel dengan prefix target
		$tables = $this->db->query(
			"SELECT no_tabel FROM m_list_tabel WHERE is_active = 1 AND no_tabel LIKE ? ORDER BY id ASC",
			[$target_prefix . '%']
		)->getResult();

		if (empty($tables)) {
			$clean_prefix = rtrim($target_prefix, '.');
			return $this->response->setJSON([
				'status'     => true,
				'has_tables' => false,
				'prefix'     => $clean_prefix,
				'last_no'    => null,
				'next_no'    => $target_prefix . '1',
				'badge_text' => $is_2tier_mode ? 'Bab baru' : 'Sub-bab baru'
			]);
		}

		$max_num = 0;
		$last_no = null;

		foreach ($tables as $t) {
			$clean = trim(preg_replace('/\s+/', '', (string)$t->no_tabel));
			// Ekstrak digit angka setelah prefix
			if (preg_match('/^' . preg_quote($target_prefix, '/') . '(\d+)/', $clean, $num_match)) {
				$val = (int)$num_match[1];
				if ($val > $max_num) {
					$max_num = $val;
					$last_no = $clean;
				}
			}
		}

		if ($max_num === 0) {
			return $this->response->setJSON(['status' => false]);
		}

		$next_no = $target_prefix . ($max_num + 1);

		return $this->response->setJSON([
			'status'     => true,
			'has_tables' => true,
			'prefix'     => rtrim($target_prefix, '.'),
			'last_no'    => $last_no ?: ($target_prefix . $max_num),
			'next_no'    => $next_no,
			'badge_text' => 'Nomor terakhir ' . ($last_no ?: ($target_prefix . $max_num))
		]);
	}

	// =========================================================================
	// FUNGSI GESER NOMOR TABEL OTOMATIS (SHIFT TABLE NUMBERS)
	// Menggeser naik (+1) nomor-nomor tabel yang berada di bawah posisi tabel baru
	// Contoh: jika menyisipkan tabel di 1.2, maka 1.2 lama -> 1.3, 1.3 lama -> 1.4, dst.
	// =========================================================================
	private function shift_table_numbers($start_no_tabel, $tahun = null, $exclude_id = null) {
		$clean_no = trim(preg_replace('/\s+/', '', (string)$start_no_tabel));
		
		// Pisahkan prefix (awalan misal "1."), angka terakhir (misal "2"), dan suffix huruf jika ada (misal "a")
		if (preg_match('/^(.*[\.])?(\d+)([a-zA-Z]*)$/', $clean_no, $m)) {
			$prefix = $m[1] ?? '';
			$num    = (int)$m[2];
			$suffix = $m[3] ?? '';
		} else {
			return false;
		}

		// Cari semua tabel dengan awalan prefix yang sama
		$tables = $this->db->query("SELECT id, no_tabel FROM m_list_tabel WHERE is_active = 1 AND no_tabel LIKE ?", [$prefix . '%'])->getResult();
		
		$updates = [];
		foreach ($tables as $t) {
			if ($exclude_id && $t->id == $exclude_id) continue;
			$t_clean = trim(preg_replace('/\s+/', '', (string)$t->no_tabel));
			if (preg_match('/^' . preg_quote($prefix, '/') . '(\d+)([a-zA-Z]*)$/', $t_clean, $tm)) {
				$t_num = (int)$tm[1];
				$t_suffix = $tm[2];
				// Jika nomor urut tabel >= nomor yang disisipkan, naikkan angkanya (+1)
				if ($t_num >= $num) {
					$new_num = $t_num + 1;
					$new_no_tabel = $prefix . $new_num . $t_suffix;
					$updates[] = ['id' => $t->id, 'new_no_tabel' => $new_no_tabel, 'old_num' => $t_num];
				}
			}
		}
		
		// Urutkan dari angka terbesar ke terkecil agar tidak terjadi benturan nomor saat UPDATE di database
		usort($updates, function($a, $b) { return $b['old_num'] - $a['old_num']; });
		
		// Eksekusi pembaruan nomor tabel pada m_list_tabel dan m_indikator_tabel
		foreach ($updates as $u) {
			$this->db->table('m_list_tabel')->where('id', $u['id'])->update(['no_tabel' => $u['new_no_tabel']]);
			$this->db->table('m_indikator_tabel')->where('id_tabel', $u['id'])->update(['no_tabel' => $u['new_no_tabel']]);
		}
		return count($updates);
	}


	// =========================================================================
	// FUNGSI PENCARIAN MASTER TABEL VIA AJAX (AUTOCOMPLETE / LIVE SEARCH)
	// Digunakan pada form tambah/edit tabel untuk mencari master tabel yang sudah ada
	// =========================================================================
	public function ajax_search_master_tabel()
	{
		// Cek otentikasi login admin
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
		}

		// Ambil kata kunci pencarian dan tahun aktif
		$q = trim($this->request->getVar('q') ?? '');
		$ta = (int)($this->session->get('admin_ta') ?: ($this->session->get('sess_tahun') ?: date('Y')));

		// Batasi pencarian minimal 2 karakter
		if (mb_strlen($q) < 2) {
			return $this->response->setJSON([]);
		}

		$term = '%' . $q . '%';
		
		// Query mencari data master tabel (m_list_tabel)
		$sql = "
			SELECT m.id, m.no_tabel, m.judul_ind, m.judul_en, m.id_unitkerja, u.unitkerja_ind,
			       GROUP_CONCAT(DISTINCT s.tahun ORDER BY s.tahun DESC SEPARATOR ', ') as tahun_terbit,
			       m.no_tabel as no_tabel_aktif,
			       MAX(CASE WHEN s.tahun = ? THEN 1 ELSE 0 END) as is_in_ta,
			       ka.link_api as latest_link,
			       m.no_tabel as prev_no_tabel
			FROM m_list_tabel m
			LEFT JOIN m_unitkerja u ON m.id_unitkerja = u.id_unitkerja
			LEFT JOIN t_status_tahunan s ON m.id = s.id_tabel
			LEFT JOIN m_konfigurasi_api ka ON m.id = ka.id_tabel
			WHERE m.is_active = 1 AND (m.judul_ind LIKE ? OR m.judul_en LIKE ? OR m.no_tabel LIKE ?)
			GROUP BY m.id, m.no_tabel, m.judul_ind, m.judul_en, m.id_unitkerja, u.unitkerja_ind, ka.link_api
			ORDER BY is_in_ta ASC, m.judul_ind ASC
			LIMIT 12
		";

		$results = $this->db->query($sql, [$ta, $term, $term, $term])->getResult();
		return $this->response->setJSON($results);
	}



	/**
	 * Endpoint JSON detail Master Tabel untuk modal Edit di l_master_tabel.php
	 */
	public function ajax_detail_master_tabel($id = null)
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Sesi login telah berakhir.']);
		}
		if (!can('master_tabel')) {
			return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Akses ditolak.']);
		}

		$idParam = (int)$id;
		$ta = (int)($this->session->get('admin_ta') ?: date('Y'));
		$mTabelDinamis = new \App\Models\M_tabeldinamis();
		$ctx = $mTabelDinamis->resolveTableContext($idParam, $ta, true);
		if (!$ctx['tabel']) {
			return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Data tabel tidak ditemukan.']);
		}

		$idMaster = (int)$ctx['id_tabel'];
		$tRow = $ctx['tabel'];
		$indRow = $ctx['indikator'];
		$apiRow = $this->db->table('m_konfigurasi_api')->where('id_tabel', $idMaster)->get()->getRow();

		$kontributors = $mTabelDinamis->getKontributorTabel($idMaster);
		$unitkerjaList = !empty($kontributors)
			? $kontributors
			: (!empty($tRow->id_unitkerja) ? [trim((string)$tRow->id_unitkerja)] : []);

		$namaKarakteristik = '';
		$namaBaris = '';
		$namaPeriode = '';
		if ($indRow) {
			if (!empty($indRow->id_karakteristik_kelompok)) {
				$kk = $this->db->table('m_karakteristik_kelompok')->select('nama_kelompok_ind')->where('id', $indRow->id_karakteristik_kelompok)->get()->getRow();
				$namaKarakteristik = $kk->nama_kelompok_ind ?? '';
			}
			if (!empty($indRow->id_baris_kelompok)) {
				$bk = $this->db->table('m_baris_kelompok')->select('nama_kelompok_ind')->where('id', $indRow->id_baris_kelompok)->get()->getRow();
				$namaBaris = $bk->nama_kelompok_ind ?? '';
			}
			if (!empty($indRow->id_periode_kelompok)) {
				$pk = $this->db->table('m_periode_kelompok')->select('nama_kelompok_ind')->where('id', $indRow->id_periode_kelompok)->get()->getRow();
				$namaPeriode = $pk->nama_kelompok_ind ?? '';
			} elseif (!empty($indRow->tipe_periode)) {
				$namaPeriode = ucfirst(str_replace('_', ' ', $indRow->tipe_periode));
			}
		}

		return $this->response->setJSON([
			'status' => 'ok',
			'data'   => [
				'id'                     => $idMaster,
				'no_tabel'               => $tRow->no_tabel ?? '',
				'judul_ind'              => $tRow->judul_ind ?? '',
				'judul_en'               => $tRow->judul_en ?? '',
				'unitkerja_list'         => $unitkerjaList,
				'jenis_sumber'           => $tRow->jenis_sumber ?? 'api_kominfo',
				'link_api'               => $apiRow->link_api ?? ($apiRow->id_api ?? ''),
				'id_api'                 => $apiRow->id_api ?? '',
				'id_indikator'           => (int)($indRow->id ?? 0),
				'nama_karakteristik_ind' => $namaKarakteristik,
				'nama_baris_ind'         => $namaBaris,
				'nama_periode_ind'       => $namaPeriode,
				'generator_url'          => base_url('admin/generator_tabel/' . $idMaster),
			],
		]);
	}

	/**
	 * Lampirkan daftar nama instansi kontributor pada setiap baris Master Tabel (tanpa N+1 query).
	 */
	private function attachKontributorToMasterRows(array $rows, \App\Models\M_tabeldinamis $mTabelDinamis): void
	{
		if (empty($rows)) {
			return;
		}
		$ids = array_map(static fn($r) => (int)($r->id ?? 0), $rows);
		$kMap = $mTabelDinamis->getKontributorMap($ids);
		if (empty($kMap)) {
			return;
		}
		$allCodes = [];
		foreach ($kMap as $codes) {
			foreach ($codes as $c) {
				$allCodes[$c] = true;
			}
		}
		$ukRows = $this->db->table('m_unitkerja')
			->select('id_unitkerja, unitkerja_ind')
			->whereIn('id_unitkerja', array_keys($allCodes))
			->get()
			->getResult();
		$nameByCode = [];
		foreach ($ukRows as $ur) {
			$nameByCode[trim((string)$ur->id_unitkerja)] = trim((string)$ur->unitkerja_ind);
		}
		foreach ($rows as $r) {
			$tid = (int)($r->id ?? 0);
			if (!empty($kMap[$tid]) && count($kMap[$tid]) > 1) {
				$names = [];
				foreach ($kMap[$tid] as $code) {
					$names[] = $nameByCode[$code] ?? $code;
				}
				$r->kontributor_names = $names;
			}
		}
	}

	public function master_tabel()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}

		if (!can('master_tabel')) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert"><i class="bi bi-shield-x me-2"></i>Akses ditolak: Anda tidak memiliki izin untuk mengelola Master Tabel.</div>');
			return redirect()->to('admin');
		}


		$ta = $this->session->get('admin_ta') ?: date('Y');
		$a['ta'] = $ta;

		$loadFilterMetadata = function () use (&$a) {
			$a['list_bab'] = (new \App\Models\M_bab())->getAllBabWithSubBab(true);
			$listOpd = $this->db->query("SELECT * FROM m_unitkerja ORDER BY unitkerja_ind ASC")->getResult();
			$a['list_opd'] = $listOpd;

			$timSeen = [];
			$listTim = [];
			foreach ($listOpd as $u) {
				$wali = trim((string)($u->user_wali ?? ''));
				if ($wali !== '' && $wali !== '-' && !isset($timSeen[$wali])) {
					$timSeen[$wali] = true;
					$listTim[] = (object)['user_wali' => $wali];
				}
			}
			usort($listTim, static function ($x, $y) {
				return strcmp($x->user_wali, $y->user_wali);
			});
			$a['list_tim'] = $listTim;

			$countsRaw = $this->db->query("
				SELECT
					ml.id_unitkerja,
					u.user_wali,
					u.jenis_instansi,
					COUNT(ml.id) as cnt
				FROM m_list_tabel ml
				LEFT JOIN m_unitkerja u ON ml.id_unitkerja = u.id_unitkerja
				WHERE ml.is_active = 1
				GROUP BY ml.id_unitkerja, u.user_wali, u.jenis_instansi
			")->getResult();

			$totalAktif = 0;
			$opdMap     = [];
			$timMap     = [];
			$jenisMap   = [];

			foreach ($countsRaw as $r) {
				$cnt        = (int)$r->cnt;
				$totalAktif += $cnt;

				$opdKey = trim((string)$r->id_unitkerja);
				$opdMap[$opdKey] = ($opdMap[$opdKey] ?? 0) + $cnt;

				if ($r->user_wali !== null) {
					$timKey = strtolower(trim((string)$r->user_wali));
					$timMap[$timKey] = ($timMap[$timKey] ?? 0) + $cnt;
				}

				if ($r->jenis_instansi !== null) {
					$jenisKey = strtolower(trim((string)$r->jenis_instansi));
					$jenisMap[$jenisKey] = ($jenisMap[$jenisKey] ?? 0) + $cnt;
				}
			}

			// Tambahkan hitungan dari t_tabel_kontributor untuk instansi ke-2 dst. (tanpa menduplikasi instansi utama)
			if ($this->db->tableExists('t_tabel_kontributor')) {
				$extraOpdCounts = $this->db->query("
					SELECT tk.id_unitkerja, COUNT(DISTINCT tk.id_tabel) as cnt
					FROM t_tabel_kontributor tk
					INNER JOIN m_list_tabel ml ON ml.id = tk.id_tabel
					WHERE ml.is_active = 1 AND tk.id_unitkerja != COALESCE(ml.id_unitkerja, '')
					GROUP BY tk.id_unitkerja
				")->getResult();
				foreach ($extraOpdCounts as $er) {
					$opdKey = trim((string)$er->id_unitkerja);
					if ($opdKey !== '') {
						$opdMap[$opdKey] = ($opdMap[$opdKey] ?? 0) + (int)$er->cnt;
					}
				}
			}

			$a['total_tabel_aktif'] = $totalAktif;
			$a['count_per_opd']     = $opdMap;
			$a['count_per_tim']     = $timMap;
			$a['count_per_jenis']   = $jenisMap;
		};

		$mTabelDinamis = new \App\Models\M_tabeldinamis();

		//ambil variabel URL
		$mau_ke = $this->uri->segment(3);
		$idu    = $this->uri->segment(4);

		//ambil variabel post
		$idp             = $this->input->post('idp');
		$judul_ind       = $this->input->post('judul_ind');
		$judul_en        = $this->input->post('judul_en');
		$link_tabel      = $this->input->post('link_tabel');
		$link_api        = $this->input->post('link_api');
		$id_unitkerja    = $this->input->post('id_unitkerja');

		$is_confirm      = '2';
		$catatan         = '-';
		$is_periksa      = '0';
		$catatan_periksa = '-';
		$kondef          = '-';

		if ($mau_ke == "del") {
			$id_delete = (int)$this->input->get('delete_id');
			$ctx = $mTabelDinamis->resolveTableContext($id_delete, $ta, true);
			$datpil = null;
			if ($ctx['tabel']) {
				$datpil = (object)[
					'id'           => $ctx['id_tabel'],
					'id_tabel'     => $ctx['id_tabel'],
					'judul_ind'    => $ctx['tabel']->judul_ind,
					'judul_en'     => $ctx['tabel']->judul_en,
					'kondef'       => $ctx['tabel']->kondef,
					'id_unitkerja' => $ctx['tabel']->id_unitkerja,
					'tahun'        => $ctx['tahun_tabel']->tahun ?? $ta,
					'no_tabel'     => $ctx['tabel']->no_tabel ?? ($ctx['tahun_tabel']->no_tabel ?? ''),
				];
			}
			$a['datpil'] = $datpil;
			$a['act_url'] = base_url('index.php/admin/master_tabel/act_del/');

			$all_years = [];
			if ($datpil && !empty($datpil->id_tabel)) {
				$all_years = $this->db->query("SELECT id, tahun FROM t_status_tahunan WHERE id_tabel = ? ORDER BY tahun DESC", [$datpil->id_tabel])->getResult();
			}
			$a['all_years'] = $all_years;

			return view('admin/f_del_master', $a);
		} else if ($mau_ke == "act_del") {
			$id_oi = (int)$this->input->post('id');
			$scope = $this->input->post('scope') ?: 'all';

			$ctx = $mTabelDinamis->resolveTableContext($id_oi, $ta, true);
			$id_master = $ctx['id_tabel'];

			if ($id_master) {
				$this->db->transStart();

				if ($scope === 'all') {
					// Hapus secara global
					if ($ctx['indikator']) {
						$this->db->table('t_nilai_dinamis')->where('id_indikator', $ctx['indikator']->id)->delete();
						$this->db->table('m_indikator_tabel')->where('id', $ctx['indikator']->id)->delete();
					}
					$this->db->table('m_konfigurasi_api')->where('id_tabel', $id_master)->delete();
					$this->db->table('t_status_tahunan')->where('id_tabel', $id_master)->delete();
					$this->db->table('m_list_tabel')->where('id', $id_master)->delete();
					$msg = "Master tabel beserta seluruh data nilai dan konfigurasi berhasil dihapus.";
				} else {
					// Hapus untuk tahun aktif saja
					$tahunDataTarget = (int)$ta - 1;
					if ($ctx['indikator']) {
						$this->db->table('t_nilai_dinamis')
							->where('id_indikator', $ctx['indikator']->id)
							->where('tahun_data', $tahunDataTarget)
							->delete();
					}
					$this->db->table('t_status_tahunan')
						->where('id_tabel', $id_master)
						->where('tahun', (int)$ta)
						->delete();
					$msg = "Data tabel untuk tahun " . $ta . " berhasil dihapus.";
				}

				$this->db->transComplete();

				if ($this->db->transStatus() === false) {
					$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Gagal menghapus data tabel. Transaksi dibatalkan.</div>");
				} else {
					$tblDelLabel = trim((string)($ctx['tabel']->no_tabel ?? '')) !== ''
						? ('Tabel ' . $ctx['tabel']->no_tabel . ' ' . ($ctx['tabel']->judul_ind ?? ''))
						: (string)($ctx['tabel']->judul_ind ?? ("Tabel ID {$id_master}"));
					ActivityLogService::record('master', 'Hapus Master Tabel', 'Menghapus ' . mb_strimwidth($tblDelLabel, 0, 220, '...') . ($scope === 'all' ? ' (Global)' : " (Tahun {$ta})"), [
						'status'      => 'warning',
						'target_type' => 'tabel',
						'target_id'   => (string)$id_master,
						'metadata'    => [
							'ID Tabel' => (int)$id_master,
							'Cakupan'  => $scope === 'all' ? 'Semua Tahun (Global)' : "Tahun {$ta}",
						],
					]);
					$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">" . $msg . "</div>");
				}
			} else {
				$this->session->setFlashdata("k", "<div class=\"alert alert-warning\" id=\"alert\">Data tabel tidak ditemukan atau sudah dihapus.</div>");
			}

			return redirect()->to('admin/master_tabel');
		} else if ($mau_ke == "cari") {
			$filter_opd    = $this->session->get('sess_f_opd') ?? 'all';
			$filter_bidang = $this->session->get('sess_f_bidang') ?? 'all';
			$filter_jenis  = $this->session->get('sess_f_jenis') ?? 'all';

			$cari = $this->request->getPost('q');

			$sql_base = "FROM m_list_tabel ml 
			             LEFT JOIN m_unitkerja u ON ml.id_unitkerja = u.id_unitkerja 
			             LEFT JOIN m_konfigurasi_api api ON api.id_tabel = ml.id 
			             LEFT JOIN m_indikator_tabel ind ON ind.id_tabel = ml.id";
			$sql_where = "WHERE ml.is_active = 1";

			$params = [];
			$cleanJenis = is_array($filter_jenis) ? array_values(array_filter($filter_jenis, fn($v) => !empty($v) && $v !== 'all')) : ($filter_jenis !== 'all' ? [$filter_jenis] : []);
			if (!empty($cleanJenis)) {
				$sql_where .= " AND u.jenis_instansi IN (" . implode(',', array_fill(0, count($cleanJenis), '?')) . ") ";
				foreach ($cleanJenis as $cj) $params[] = $cj;
			}

			$cleanOpd = is_array($filter_opd) 
				? array_values(array_filter(array_map('trim', $filter_opd), fn($v) => !empty($v) && $v !== 'all')) 
				: (($filter_opd !== 'all' && !empty($filter_opd)) ? [trim((string)$filter_opd)] : []);
			if (!empty($cleanOpd)) {
				$sql_where .= " AND ml.id_unitkerja IN (" . implode(',', array_fill(0, count($cleanOpd), '?')) . ") ";
				foreach ($cleanOpd as $co) $params[] = (string)$co;
			}

			$cleanBidang = is_array($filter_bidang) ? array_values(array_filter($filter_bidang, fn($v) => !empty($v) && $v !== 'all')) : ($filter_bidang !== 'all' ? [$filter_bidang] : []);
			if (!empty($cleanBidang)) {
				$sql_where .= " AND u.user_wali IN (" . implode(',', array_fill(0, count($cleanBidang), '?')) . ") ";
				foreach ($cleanBidang as $cb) $params[] = $cb;
			}

			$sql_where .= " AND (ml.judul_ind LIKE ? OR u.unitkerja_ind LIKE ? OR ml.no_tabel LIKE ?) ";
			$params[] = '%' . $cari . '%';
			$params[] = '%' . $cari . '%';
			$params[] = '%' . $cari . '%';

			$a['data'] = $this->db->query("
				SELECT ml.id, ml.id as id_master, ml.no_tabel, ml.judul_ind, ml.judul_en, ml.id_unitkerja, ml.jenis_sumber,
				       u.unitkerja_ind, u.user_wali, u.jenis_instansi,
				       api.id_api, api.link_api, api.tahun_tersedia,
				       ind.id as id_indikator, ind.tahun_tampil,
				       ml.id as id_tahun_tabel,
				       (CASE WHEN ml.jenis_sumber = 'api_kominfo' THEN 0 WHEN ml.jenis_sumber = 'dinamis' THEN 1 WHEN ind.id IS NOT NULL THEN 1 ELSE 0 END) as is_dynamic
				$sql_base 
				$sql_where 
				ORDER BY CAST(SUBSTRING_INDEX(COALESCE(ml.no_tabel, '999'), '.', 1) AS UNSIGNED) ASC, 
				         CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(CONCAT(COALESCE(ml.no_tabel, '999'),'.0'), '.', 2), '.', -1) AS UNSIGNED) ASC, 
				         CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(CONCAT(COALESCE(ml.no_tabel, '999'),'.0.0'), '.', 3), '.', -1) AS UNSIGNED) ASC, 
				         ml.judul_ind ASC
			", $params)->getResult();
			$this->attachKontributorToMasterRows($a['data'], $mTabelDinamis);

			if ($this->request->isAJAX()) {
				return view('admin/l_master_tabel_partial', $a);
			}

			$loadFilterMetadata();
			$a['selected_jenis']  = $filter_jenis;
			$a['selected_opd']    = $filter_opd;
			$a['selected_bidang'] = $filter_bidang;
			$a['opd']             = $a['list_opd'];
			$a['awal']            = 0;
			$a['cari']            = $cari;

			$a['pagi'] = "";
			$a['page'] = "l_master_tabel";
		} else if ($mau_ke == "add" || $mau_ke == "edt") {
			return redirect()->to('admin/master_tabel');
		} else if ($mau_ke == "act_add") {
			$hariini             = date('Y-m-d');
			$no_tabel            = trim(preg_replace('/\s+/', '', (string)$this->input->post("no_tabel"))) ?: null;
			$judul_ind_raw       = trim($this->input->post('judul_ind') ?? '');
			$judul_en_raw        = trim($this->input->post('judul_en') ?? '');
			$parsedUk            = $this->parseUnitkerjaSelection($this->input->post('id_unitkerja'));
			$id_unitkerja        = $parsedUk['primary'];
			$all_unitkerja       = $parsedUk['all'];
			$master_id           = $this->input->post("master_id");
			$conflict_resolution = $this->input->post("conflict_resolution");

			// Bersihkan akhiran tahun statis pada judul
			$clean_judul_ind = trim(preg_replace('/,?\s*(Tahun\s+|Year\s+)?(19|20)\d{2}(\s*[-–\/]\s*(19|20)\d{2})?\s*$/i', '', $judul_ind_raw));
			$clean_judul_en  = trim(preg_replace('/,?\s*(Tahun\s+|Year\s+)?(19|20)\d{2}(\s*[-–\/]\s*(19|20)\d{2})?\s*$/i', '', $judul_en_raw));
			if (empty($clean_judul_en)) {
				$clean_judul_en = $clean_judul_ind;
			}

			// Tentukan jenis_sumber
			$jenis_sumber = $this->input->post('jenis_sumber');
			if (empty($jenis_sumber)) {
				$is_dyn_post = $this->input->post('is_dynamic');
				$jenis_sumber = (!empty($is_dyn_post) && (int)$is_dyn_post === 1) ? 'dinamis' : 'api_kominfo';
			}

			$link_input = trim((string)($this->input->post('link_api') ?: $this->input->post('link_tabel')));
			$id_api = null;
			if (preg_match('/[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}/i', $link_input, $matches)) {
				$id_api = $matches[0];
			} elseif (preg_match('/[?&]id=([^&]+)/i', $link_input, $matches)) {
				$id_api = $matches[1];
			} elseif (!empty($link_input) && strlen($link_input) <= 100 && !filter_var($link_input, FILTER_VALIDATE_URL)) {
				$id_api = $link_input;
			}

			$m_id = null;

			if (!empty($master_id)) {
				$check_m = $this->db->query("SELECT id FROM m_list_tabel WHERE id = ?", [$master_id])->getRow();
				if ($check_m) {
					$m_id = $check_m->id;
					$this->db->table('m_list_tabel')->where('id', $m_id)->update([
						'no_tabel'     => $no_tabel,
						'judul_en'     => $clean_judul_en,
						'id_unitkerja' => $id_unitkerja,
						'jenis_sumber' => $jenis_sumber,
					]);
				}
			}

			if (empty($m_id)) {
				$check_m = $this->db->query("SELECT id FROM m_list_tabel WHERE id_unitkerja = ? AND LOWER(TRIM(judul_ind)) = LOWER(TRIM(?)) LIMIT 1", [$id_unitkerja, $clean_judul_ind])->getRow();
				if ($check_m) {
					$m_id = $check_m->id;
					$this->db->table('m_list_tabel')->where('id', $m_id)->update([
						'no_tabel'     => $no_tabel,
						'judul_en'     => $clean_judul_en,
						'jenis_sumber' => $jenis_sumber,
					]);
				} else {
					$this->db->table('m_list_tabel')->insert([
						'no_tabel'     => $no_tabel,
						'judul_ind'    => $clean_judul_ind,
						'judul_en'     => $clean_judul_en,
						'id_unitkerja' => $id_unitkerja,
						'jenis_sumber' => $jenis_sumber,
						'kondef'       => $kondef,
						'is_active'    => 1,
					]);
					$m_id = $this->db->insertID();
				}
			}

			// Sinkronisasi m_konfigurasi_api jika api_kominfo
			if ($jenis_sumber === 'api_kominfo') {
				// Hanya bersihkan kerangka indikator dinamis jika belum memiliki data nilai historis di t_nilai_dinamis
				$cekInd = $this->db->table('m_indikator_tabel')->select('id')->where('id_tabel', $m_id)->get()->getRow();
				if ($cekInd) {
					$hasNilai = $this->db->table('t_nilai_dinamis')->where('id_indikator', (int)$cekInd->id)->countAllResults();
					if ($hasNilai === 0) {
						$this->db->table('m_indikator_tabel')->where('id', (int)$cekInd->id)->delete();
					}
				}

				$cekApi = $this->db->table('m_konfigurasi_api')->where('id_tabel', $m_id)->get()->getRow();
				if ($cekApi) {
					$this->db->table('m_konfigurasi_api')->where('id', $cekApi->id)->update([
						'id_api'     => $id_api ?: $cekApi->id_api,
						'link_api'   => $link_input ?: $cekApi->link_api,
						'updated_at' => date('Y-m-d H:i:s'),
					]);
				} else {
					$this->db->table('m_konfigurasi_api')->insert([
						'id_tabel'   => $m_id,
						'id_api'     => $id_api,
						'link_api'   => $link_input,
						'created_at' => date('Y-m-d H:i:s'),
						'updated_at' => date('Y-m-d H:i:s'),
					]);
				}
			}

			// Sinkronisasi m_indikator_tabel jika dinamis
			if ($jenis_sumber === 'dinamis') {
				// Bersihkan konfigurasi API jika tabel diatur ke dinamis
				$this->db->table('m_konfigurasi_api')->where('id_tabel', $m_id)->delete();

				$cekInd = $this->db->table('m_indikator_tabel')->where('id_tabel', $m_id)->get()->getRow();
				if ($cekInd) {
					$this->db->table('m_indikator_tabel')->where('id', $cekInd->id)->update([
						'no_tabel'     => $no_tabel,
						'judul_ind'    => $clean_judul_ind,
						'judul_en'     => $clean_judul_en,
						'id_unitkerja' => $id_unitkerja,
						'updated_at'   => date('Y-m-d H:i:s'),
					]);
				} else {
					$this->db->table('m_indikator_tabel')->insert([
						'id_tabel'        => $m_id,
						'no_tabel'        => $no_tabel,
						'judul_ind'       => $clean_judul_ind,
						'judul_en'        => $clean_judul_en,
						'id_unitkerja'    => $id_unitkerja,
						'tipe_periode'    => 'tahunan',
						'desimal'         => -1,
						'satuan'          => null,
						'config_tampilan' => json_encode([
							'total_horizontal' => false,
							'jenis_total_horizontal' => 'sum',
							'only_total_horizontal' => false,
							'group_total_horizontal' => false,
							'total_vertikal' => true,
							'jenis_total_vertikal' => 'default',
							'label_total_kustom' => '',
							'group_by_region' => true,
							'prioritas_karakteristik' => false,
							'portrait_mode' => false,
							'portrait_split_col' => false
						]),
						'created_at'      => date('Y-m-d H:i:s'),
						'updated_at'      => date('Y-m-d H:i:s'),
					]);
				}
			}

			if ($conflict_resolution == "shift" && $no_tabel) {
				$this->shift_table_numbers($no_tabel, $ta);
			}

			$mTabelDinamis->syncKontributorTabel((int)$m_id, $all_unitkerja);

			// Inisialisasi t_status_tahunan untuk $ta
			$mTabelDinamis->upsertStatusTahunan((int)$m_id, (int)$ta, [
				'is_periksa' => ($jenis_sumber !== 'dinamis' && !empty($link_input) && $link_input !== '-') ? 1 : 0,
				'catatan'    => '-',
			]);

			ActivityLogService::record('master', 'Tambah Master Tabel', 'Menambahkan Master Tabel ' . ($no_tabel ? "No. {$no_tabel} " : '') . mb_strimwidth((string)($clean_judul_ind ?? ''), 0, 200, '...'), [
				'target_type' => 'tabel',
				'target_id'   => (string)$m_id,
				'metadata'    => [
					'ID Tabel'     => (int)$m_id,
					'No Tabel'     => $no_tabel ?: '-',
					'Jenis Sumber' => (string)$jenis_sumber,
					'Instansi'     => (string)$id_unitkerja,
				],
			]);

			$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Master Tabel berhasil ditambahkan (ID #{$m_id})</div>");

			// Jika admin memilih "Simpan & Lanjut ke Generator Tabel"
			if ($this->input->post('simpan_lanjut_generator') == '1' || ($jenis_sumber === 'dinamis' && $this->input->post('buka_generator') == '1')) {
				return redirect()->to('admin/generator_tabel/' . $m_id);
			}

			return redirect()->to('admin/master_tabel');
		} else if ($mau_ke == "act_edt") {
			$ctx = $mTabelDinamis->resolveTableContext($idp, $ta, true);
			if (!$ctx['tabel']) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-warning\" id=\"alert\">Master tabel tidak ditemukan.</div>");
				return redirect()->to('admin/master_tabel');
			}
			$m_id = $ctx['id_tabel'];

			$no_tabel      = trim(preg_replace('/\s+/', '', (string)$this->input->post('no_tabel'))) ?: null;
			$judul_ind_raw = trim($this->input->post('judul_ind') ?? '');
			$judul_en_raw  = trim($this->input->post('judul_en') ?? '');
			$parsedUk      = $this->parseUnitkerjaSelection($this->input->post('id_unitkerja'));
			$id_unitkerja  = $parsedUk['primary'];
			$all_unitkerja = $parsedUk['all'];

			$clean_judul_ind = trim(preg_replace('/,?\s*(Tahun\s+|Year\s+)?(19|20)\d{2}(\s*[-–\/]\s*(19|20)\d{2})?\s*$/i', '', $judul_ind_raw));
			$clean_judul_en  = trim(preg_replace('/,?\s*(Tahun\s+|Year\s+)?(19|20)\d{2}(\s*[-–\/]\s*(19|20)\d{2})?\s*$/i', '', $judul_en_raw));
			if (empty($clean_judul_en)) {
				$clean_judul_en = $clean_judul_ind;
			}

			$jenis_sumber = $this->input->post('jenis_sumber');
			if (empty($jenis_sumber)) {
				$is_dyn_post = $this->input->post('is_dynamic');
				$jenis_sumber = (!empty($is_dyn_post) && (int)$is_dyn_post === 1) ? 'dinamis' : 'api_kominfo';
			}

			$link_input = trim((string)($this->input->post('link_api') ?: $this->input->post('link_tabel')));
			$id_api = null;
			if (preg_match('/[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}/i', $link_input, $matches)) {
				$id_api = $matches[0];
			} elseif (preg_match('/[?&]id=([^&]+)/i', $link_input, $matches)) {
				$id_api = $matches[1];
			} elseif (!empty($link_input) && strlen($link_input) <= 100 && !filter_var($link_input, FILTER_VALIDATE_URL)) {
				$id_api = $link_input;
			}

			// Update m_list_tabel
			$this->db->table('m_list_tabel')->where('id', $m_id)->update([
				'no_tabel'     => $no_tabel,
				'judul_ind'    => $clean_judul_ind,
				'judul_en'     => $clean_judul_en,
				'id_unitkerja' => $id_unitkerja,
				'jenis_sumber' => $jenis_sumber,
			]);
			$mTabelDinamis->syncKontributorTabel((int)$m_id, $all_unitkerja);

			// Sinkronisasi m_konfigurasi_api jika api_kominfo
			if ($jenis_sumber === 'api_kominfo') {
				// Hanya bersihkan kerangka indikator dinamis jika belum memiliki data nilai historis di t_nilai_dinamis
				$cekInd = $this->db->table('m_indikator_tabel')->select('id')->where('id_tabel', $m_id)->get()->getRow();
				if ($cekInd) {
					$hasNilai = $this->db->table('t_nilai_dinamis')->where('id_indikator', (int)$cekInd->id)->countAllResults();
					if ($hasNilai === 0) {
						$this->db->table('m_indikator_tabel')->where('id', (int)$cekInd->id)->delete();
					}
				}

				$cekApi = $this->db->table('m_konfigurasi_api')->where('id_tabel', $m_id)->get()->getRow();
				if ($cekApi) {
					$this->db->table('m_konfigurasi_api')->where('id', $cekApi->id)->update([
						'id_api'     => $id_api ?: $cekApi->id_api,
						'link_api'   => $link_input ?: $cekApi->link_api,
						'updated_at' => date('Y-m-d H:i:s'),
					]);
				} else {
					$this->db->table('m_konfigurasi_api')->insert([
						'id_tabel'   => $m_id,
						'id_api'     => $id_api,
						'link_api'   => $link_input,
						'created_at' => date('Y-m-d H:i:s'),
						'updated_at' => date('Y-m-d H:i:s'),
					]);
				}
			}

			// Sinkronisasi m_indikator_tabel jika dinamis
			if ($jenis_sumber === 'dinamis') {
				// Bersihkan konfigurasi API jika tabel diatur ke dinamis
				$this->db->table('m_konfigurasi_api')->where('id_tabel', $m_id)->delete();

				$cekInd = $this->db->table('m_indikator_tabel')->where('id_tabel', $m_id)->get()->getRow();
				if ($cekInd) {
					$this->db->table('m_indikator_tabel')->where('id', $cekInd->id)->update([
						'no_tabel'     => $no_tabel,
						'judul_ind'    => $clean_judul_ind,
						'judul_en'     => $clean_judul_en,
						'id_unitkerja' => $id_unitkerja,
						'updated_at'   => date('Y-m-d H:i:s'),
					]);
				} else {
					$this->db->table('m_indikator_tabel')->insert([
						'id_tabel'        => $m_id,
						'no_tabel'        => $no_tabel,
						'judul_ind'       => $clean_judul_ind,
						'judul_en'        => $clean_judul_en,
						'id_unitkerja'    => $id_unitkerja,
						'tipe_periode'    => 'tahunan',
						'desimal'         => -1,
						'satuan'          => null,
						'config_tampilan' => json_encode([
							'total_horizontal' => false,
							'jenis_total_horizontal' => 'sum',
							'only_total_horizontal' => false,
							'group_total_horizontal' => false,
							'total_vertikal' => true,
							'jenis_total_vertikal' => 'default',
							'label_total_kustom' => '',
							'group_by_region' => true,
							'prioritas_karakteristik' => false,
							'portrait_mode' => false,
							'portrait_split_col' => false
						]),
						'created_at'      => date('Y-m-d H:i:s'),
						'updated_at'      => date('Y-m-d H:i:s'),
					]);
				}
			}

			// Inisialisasi/update t_status_tahunan untuk $ta
			$mTabelDinamis->upsertStatusTahunan((int)$m_id, (int)$ta, []);

			ActivityLogService::record('master', 'Edit Master Tabel', 'Memperbarui Master Tabel ' . ($no_tabel ? "No. {$no_tabel} " : '') . mb_strimwidth((string)($clean_judul_ind ?? ''), 0, 200, '...'), [
				'target_type' => 'tabel',
				'target_id'   => (string)$m_id,
				'metadata'    => [
					'ID Tabel'     => (int)$m_id,
					'No Tabel'     => $no_tabel ?: '-',
					'Jenis Sumber' => (string)$jenis_sumber,
					'Instansi'     => (string)$id_unitkerja,
				],
			]);

			$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Master Tabel berhasil diperbarui</div>");

			if ($this->input->post('simpan_lanjut_generator') == '1' || ($jenis_sumber === 'dinamis' && $this->input->post('buka_generator') == '1')) {
				return redirect()->to('admin/generator_tabel/' . $m_id);
			}

			return redirect()->to('admin/master_tabel');
		} else {
			if (isset($_GET['action']) && $_GET['action'] == 'reset') {
				session()->remove('sess_f_opd');
				session()->remove('sess_f_bidang');
				session()->remove('sess_f_jenis');
				return redirect()->to('admin/master_tabel');
			}

			if (isset($_GET['filter_jenis'])) {
				$val = $_GET['filter_jenis'];
				$this->session->set('sess_f_jenis', $val);
			}

			if (isset($_GET['filter_opd'])) {
				$val = $_GET['filter_opd'];
				$this->session->set('sess_f_opd', $val);
			}

			if (isset($_GET['filter_bidang'])) {
				$val = $_GET['filter_bidang'];
				$this->session->set('sess_f_bidang', $val);
			}

			$filter_jenis  = $this->session->get('sess_f_jenis');
			$filter_opd    = $this->session->get('sess_f_opd');
			$filter_bidang = $this->session->get('sess_f_bidang');

			if (empty($filter_jenis)) $filter_jenis = 'all';
			if (empty($filter_opd)) $filter_opd = 'all';
			if (empty($filter_bidang)) $filter_bidang = 'all';

			$a['selected_jenis']  = $filter_jenis;
			$a['selected_opd']    = $filter_opd;
			$a['selected_bidang'] = $filter_bidang;

			$sql_base  = "FROM m_list_tabel ml 
			             LEFT JOIN m_unitkerja u ON ml.id_unitkerja = u.id_unitkerja 
			             LEFT JOIN m_konfigurasi_api api ON api.id_tabel = ml.id 
			             LEFT JOIN m_indikator_tabel ind ON ind.id_tabel = ml.id";
			$sql_where = "WHERE ml.is_active = 1";

			$params_count = [];

			$cleanJenis = is_array($filter_jenis) ? array_values(array_filter($filter_jenis, fn($v) => !empty($v) && $v !== 'all')) : ($filter_jenis !== 'all' ? [$filter_jenis] : []);
			if (!empty($cleanJenis)) {
				$sql_where .= " AND u.jenis_instansi IN (" . implode(',', array_fill(0, count($cleanJenis), '?')) . ")";
				foreach ($cleanJenis as $cj) $params_count[] = $cj;
			}

			$cleanOpd = is_array($filter_opd) 
				? array_values(array_filter(array_map('trim', $filter_opd), fn($v) => !empty($v) && $v !== 'all')) 
				: (($filter_opd !== 'all' && !empty($filter_opd)) ? [trim((string)$filter_opd)] : []);
			if (!empty($cleanOpd)) {
				$opdPlaceholders = implode(',', array_fill(0, count($cleanOpd), '?'));
				$sql_where .= " AND (ml.id_unitkerja IN ({$opdPlaceholders}) OR EXISTS (SELECT 1 FROM t_tabel_kontributor tk WHERE tk.id_tabel = ml.id AND tk.id_unitkerja IN ({$opdPlaceholders})))";
				foreach ($cleanOpd as $co) $params_count[] = (string)$co;
				foreach ($cleanOpd as $co) $params_count[] = (string)$co;
			}

			$cleanBidang = is_array($filter_bidang) ? array_values(array_filter($filter_bidang, fn($v) => !empty($v) && $v !== 'all')) : ($filter_bidang !== 'all' ? [$filter_bidang] : []);
			if (!empty($cleanBidang)) {
				$sql_where .= " AND u.user_wali IN (" . implode(',', array_fill(0, count($cleanBidang), '?')) . ")";
				foreach ($cleanBidang as $cb) $params_count[] = $cb;
			}

			$perPage    = 50;
			$curPage    = max(1, (int)($this->request->getGet('page') ?? 1));
			$totalRow   = $this->db->query("SELECT COUNT(*) AS cnt {$sql_base} {$sql_where}", $params_count)->getRow();
			$totalRows  = (int)($totalRow->cnt ?? 0);
			$totalPages = max(1, (int)ceil($totalRows / $perPage));
			if ($curPage > $totalPages) {
				$curPage = $totalPages;
			}
			$offset       = ($curPage - 1) * $perPage;
			$params_list  = array_merge($params_count, [$perPage, $offset]);

			$a['pagi'] = '';
			$a['pagination'] = [
				'page'        => $curPage,
				'per_page'    => $perPage,
				'total'       => $totalRows,
				'total_pages' => $totalPages,
			];

			$a['data'] = $this->db->query("
				SELECT ml.id, ml.id as id_master, ml.no_tabel, ml.judul_ind, ml.judul_en, ml.id_unitkerja, ml.jenis_sumber,
				       u.unitkerja_ind, u.user_wali, u.jenis_instansi,
				       api.id_api, api.link_api, api.tahun_tersedia,
				       ind.id as id_indikator, ind.tahun_tampil,
				       ml.id as id_tahun_tabel,
				       (CASE WHEN ml.jenis_sumber = 'api_kominfo' THEN 0 WHEN ml.jenis_sumber = 'dinamis' THEN 1 WHEN ind.id IS NOT NULL THEN 1 ELSE 0 END) as is_dynamic
				$sql_base 
				$sql_where 
				ORDER BY CAST(SUBSTRING_INDEX(COALESCE(ml.no_tabel, '999'), '.', 1) AS UNSIGNED) ASC, 
				         CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(CONCAT(COALESCE(ml.no_tabel, '999'),'.0'), '.', 2), '.', -1) AS UNSIGNED) ASC, 
				         CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(CONCAT(COALESCE(ml.no_tabel, '999'),'.0.0'), '.', 3), '.', -1) AS UNSIGNED) ASC, 
				         ml.judul_ind ASC
				LIMIT ? OFFSET ?
			", $params_list)->getResult();
			$this->attachKontributorToMasterRows($a['data'], $mTabelDinamis);

			$loadFilterMetadata();
			$a['awal'] = $offset;
			$a['cari'] = '';
			$a['page'] = "l_master_tabel";
		}
		return view('admin/index', $a);
	}


	//REPORT
	public function report()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}

		if (!can('report')) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert"><i class="bi bi-shield-x me-2"></i>Akses ditolak: Anda tidak memiliki izin untuk melihat Laporan Rekap.</div>');
			return redirect()->to('admin');
		}

		$ta = (int)($this->session->get('admin_ta') ?: date('Y'));
		$jenis_rekap = $this->request->getPost('jenis_rekap') ?? $this->request->getGet('jenis_rekap') ?? '0';

		$a['rekap_instansi'] = [];
		$a['rekap_tim']      = [];
		$a['rekap_portal']   = [];
		if ($jenis_rekap == '0' || $jenis_rekap == '1') {
			$this->load->model('m_kelolakegiatan');
			$bundle = $this->m_kelolakegiatan->get_dashboard_bundle($ta, null, null, true);
			$rekapInstansi = $bundle['per_opd'];
			usort($rekapInstansi, static fn($x, $y) => strcasecmp((string)$x->unitkerja_ind, (string)$y->unitkerja_ind));
			$a['rekap_instansi'] = $rekapInstansi;
			$a['rekap_tim']      = $bundle['per_tim'];
		} elseif ($jenis_rekap == '2') {
			$hasTahunTabel = $this->db->tableExists('t_tahun_tabel');
			$selectTt = $hasTahunTabel ? ", tt.config_tabel as tt_config" : ", NULL as tt_config";
			$joinTt   = $hasTahunTabel ? "LEFT JOIN t_tahun_tabel tt ON tt.id_tabel = mt.id AND tt.tahun = ?" : "";
			$portalParams = $hasTahunTabel ? [(string)$ta] : [];

			$a['rekap_portal'] = $this->db->query("
				SELECT 
					mt.id,
					mt.id_unitkerja,
					COALESCE(u.unitkerja_ind, mt.id_unitkerja) as satker, 
					mt.no_tabel,
					mt.judul_ind as judul_dda, 
					COALESCE(NULLIF(TRIM(ka.id_api), ''), mt.judul_ind) as judul_portal, 
					ka.tahun_tersedia,
					ka.config_tabel as ka_config
					{$selectTt}
				FROM m_list_tabel mt
				JOIN m_konfigurasi_api ka ON mt.id = ka.id_tabel
				JOIN m_unitkerja u ON mt.id_unitkerja = u.id_unitkerja
				{$joinTt}
				WHERE mt.is_active = 1
					AND LOWER(TRIM(COALESCE(u.jenis_instansi, ''))) = 'opd'
					AND mt.no_tabel IS NOT NULL
					AND TRIM(mt.no_tabel) != ''
					AND TRIM(mt.no_tabel) != '-'
				ORDER BY satker ASC, mt.no_tabel ASC
			", $portalParams)->getResult();
		}

		$a['is_superadmin'] = (\App\Libraries\RbacService::resolveRole($this->session) === 'superadmin');
		$a['jenis_rekap']   = $jenis_rekap;
		$a['page']          = "report";
		return view('admin/index', $a);
	}

	/**
	 * Sinkronisasi ulang t_status_tahunan.is_periksa untuk tahun aktif (Khusus Super Admin).
	 */
	public function sync_status_tahunan()
	{
		if (!$this->request->is('post')) {
			return redirect()->to('admin/report');
		}
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to('admin/login');
		}
		if (\App\Libraries\RbacService::resolveRole($this->session) !== 'superadmin') {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">Akses ditolak: Hanya Super Admin yang dapat menyinkronkan status tahunan.</div>');
			return redirect()->to('admin/report');
		}

		$ta = (int)($this->session->get('admin_ta') ?: date('Y'));
		$this->load->model('m_kelolakegiatan');
		$affected = $this->m_kelolakegiatan->sync_status_tahunan_for_year($ta);

		ActivityLogService::record('dda', 'Sinkronkan Status', "Menyinkronkan status pengisian (is_periksa) DDA Tahun {$ta}", [
			'metadata' => [
				'Tahun DDA'     => $ta,
				'Baris Diproses' => $affected,
			],
		]);

		$this->session->setFlashdata('k', '<div class="alert alert-success" id="alert"><i class="bi bi-check-circle me-2"></i>Status pengisian DDA Tahun ' . $ta . ' berhasil disinkronkan dengan data aktual.</div>');
		return redirect()->to('admin/report');
	}


	public function master_tabel_opd()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}

		if (!can('master_tabel') && !can('usulan_tabel') && !can('input_dda_input') && !can('view_dda')) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert"><i class="bi bi-shield-x me-2"></i>Akses ditolak: Anda tidak memiliki izin untuk mengakses menu Usulan Tabel.</div>');
			return redirect()->to('admin/dda');
		}

		$ta = $this->session->get('admin_ta') ?: date('Y');

		/* pagination dinonaktifkan: seluruh data usulan ditampilkan sekaligus dan di-scroll di dalam kontainer */
		$a['pagi'] = '';

		//ambil variabel URL
		$mau_ke					= $this->uri->segment(3);
		$idu					= $this->uri->segment(4);
		$cari					= $this->input->post('q') ?? '';

		//ambil variabel post
		$idp					= $this->input->post('idp');
		$judul_ind				= $this->input->post('judul_ind');
		$judul_en				= $this->input->post('judul_en');
		$unitkerja				= $this->session->get('admin_unitkerja');
		$addby					= $this->session->get('admin_user');
		$is_setujui				= '0';

		$cari					= $this->input->post('q');

		//upload config 
		$config['upload_path'] 		= './upload/tabel_usulan/';
		$config['allowed_types'] 	= 'xls|xlsx|doc|docx';
		$config['max_size']			= '10000';
		$config['max_width']  		= '3000';
		$config['max_height'] 		= '3000';
		$kode						= rand(1, 1000);
		$safe_unit					= substr(preg_replace('/[^a-zA-Z0-9_-]/', '', (string)$unitkerja), 0, 15);
		$safe_user					= substr(preg_replace('/[^a-zA-Z0-9_-]/', '', (string)$addby), 0, 15);
		$config['file_name'] 		= $kode . '_' . $safe_unit . '_' . $safe_user;

		$this->load->library('upload', $config);

		if ($mau_ke == "del") {
			$id_delete   = $this->input->get('delete_id');
			$rowDel      = $this->db->query("select * from m_master_tabel_usulan where id=?", [$id_delete])->getRow();
			if (!$rowDel || (!$this->isAdminBps() && $rowDel->id_unitkerja !== $unitkerja)) {
				return redirect()->to('admin/master_tabel_opd');
			}
			$a['datpil']  = $rowDel;
			$a['act_url'] = base_url('index.php/admin/master_tabel_opd/act_del/');
			return view('admin/f_del_master', $a);
		} else if ($mau_ke == "act_del") {
			$id = $this->input->post('id');
			$rowDel = $this->db->query("select * from m_master_tabel_usulan where id=?", [$id])->getRow();
			if ($rowDel && ($this->isAdminBps() || $rowDel->id_unitkerja === $unitkerja)) {
				$this->db->query("DELETE FROM m_master_tabel_usulan WHERE id = ?", [$id]);
				$this->deleteUsulanFile($rowDel->file_tabel ?? null);
				ActivityLogService::record('master', 'Hapus Usulan Tabel', 'Menghapus usulan tabel: ' . mb_strimwidth((string)($rowDel->judul_ind ?? ''), 0, 220, '...'), [
					'status'      => 'warning',
					'target_type' => 'usulan_tabel',
					'target_id'   => (string)$id,
				]);
				$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Data has been deleted </div>");
			}
			return redirect()->to('admin/master_tabel_opd');
		} else if ($mau_ke == "cari") {
			$is_bps = $this->isAdminBps();
			$unitkerja = $this->session->get('admin_unitkerja');
			$cari = $this->input->post('q') ?: ($this->input->post('cari') ?: '');
			if ($is_bps) {
				$a['data'] = $this->db->query("SELECT l.*, u.unitkerja_ind FROM m_master_tabel_usulan l LEFT JOIN m_unitkerja u ON l.id_unitkerja = u.id_unitkerja WHERE l.judul_ind LIKE ? OR l.judul_en LIKE ? OR u.unitkerja_ind LIKE ? ORDER BY l.is_setujui ASC, l.id DESC", ['%' . $cari . '%', '%' . $cari . '%', '%' . $cari . '%'])->getResult();
			} else {
				$a['data'] = $this->db->query("SELECT l.*, u.unitkerja_ind FROM m_master_tabel_usulan l LEFT JOIN m_unitkerja u ON l.id_unitkerja = u.id_unitkerja WHERE l.id_unitkerja = ? AND (l.judul_ind LIKE ? OR l.judul_en LIKE ? OR u.unitkerja_ind LIKE ?) ORDER BY l.is_setujui ASC, l.id DESC", [$unitkerja, '%' . $cari . '%', '%' . $cari . '%', '%' . $cari . '%'])->getResult();
			}
			$a['offset'] = 0;
			$a['pagi'] = "";
			$a['is_bps'] = $is_bps;
			$a['page'] = "l_master_tabel_opd";
		} else if ($mau_ke == "add") {
			$a['is_bps'] = $this->isAdminBps();
			$a['page']		= "f_add_opd";
		} else if ($mau_ke == "edt") {
			if (!$this->isAdminBps()) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Akses ditolak! Hanya Admin BPS yang berwenang menelaah dan menyetujui usulan tabel.</div>");
				return redirect()->to('admin/master_tabel_opd');
			}

			$datpil = $this->db->query("SELECT * from m_master_tabel_usulan WHERE id = ?", [$idu])->getRow();
			$a['datpil']   = $datpil;
			$a['list_opd'] = $this->db->query("SELECT id_unitkerja, unitkerja_ind FROM m_unitkerja ORDER BY unitkerja_ind ASC")->getResult();
			$a['ta']       = $ta;

			$linked_m = null;
			$linked_t = null;
			if ($datpil) {
				$linked_m = $this->db->query("SELECT id, no_tabel FROM m_list_tabel WHERE id_unitkerja = ? AND LOWER(TRIM(judul_ind)) = LOWER(TRIM(?)) LIMIT 1", [$datpil->id_unitkerja, $datpil->judul_ind])->getRow();
				if ($linked_m) {
					$linked_t = $this->db->query("SELECT * FROM t_status_tahunan WHERE id_tabel = ? AND tahun = ? LIMIT 1", [$linked_m->id, (int)$ta])->getRow();
				}
			}
			$a['linked_m'] = $linked_m;
			$a['linked_t'] = $linked_t;

			if ($this->request->isAJAX() || $this->input->get('format') === 'json') {
				if (!$datpil) {
					return $this->response->setJSON(['status' => false, 'message' => 'Data usulan tidak ditemukan.']);
				}
				return $this->response->setJSON([
					'status'          => true,
					'datpil'          => $datpil,
					'list_opd'        => $a['list_opd'],
					'ta'              => $ta,
					'default_periode' => is_numeric($ta) ? ((int)$ta - 1) : $ta,
					'linked_m'        => $linked_m,
					'linked_t'        => $linked_t,
				]);
			}

			$a['page']     = "f_add_opd";
		} else if ($mau_ke == "act_add") {
			$hariini = date('Y-m-d');
			date_default_timezone_set("Asia/Jakarta");
			$waktusekarang = date("H:i");
			if ($this->upload->do_upload('file_tabel')) {
				$up_data = $this->upload->data();
				$insertData = [
					'judul_ind'    => $judul_ind,
					'judul_en'     => $judul_en,
					'file_tabel'   => $up_data['file_name'],
					'is_setujui'   => $is_setujui,
					'id_unitkerja' => $unitkerja,
					'addby'        => $addby,
				];
				if ($this->db->fieldExists('created_at', 'm_master_tabel_usulan')) {
					$insertData['created_at'] = date('Y-m-d H:i:s');
				}
				$this->db->table('m_master_tabel_usulan')->insert($insertData);
				$newUsulanId = (int)$this->db->insertID();
				ActivityLogService::record('master', 'Ajukan Usulan Tabel', 'Mengajukan usulan tabel baru: ' . mb_strimwidth((string)$judul_ind, 0, 220, '...'), [
					'target_type' => 'usulan_tabel',
					'target_id'   => (string)$newUsulanId,
					'metadata'    => [
						'Instansi' => (string)$unitkerja,
						'Lampiran' => (string)($up_data['file_name'] ?? '-'),
					],
				]);
				$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Tabel usulan berhasil dikirim ke BPS untuk ditelaah.</div>");
			} else {
				$errMsg = $this->upload->display_errors() ?: 'Gagal mengunggah berkas tabel pendukung.';
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Gagal mengirim usulan: " . esc($errMsg) . "</div>");
			}
			return redirect()->to('admin/master_tabel_opd');
		} else if ($mau_ke == "act_edt") {
			if (!can('master_tabel')) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Akses ditolak! Hanya Admin BPS yang berwenang menyetujui usulan tabel.</div>");
				return redirect()->to('admin/master_tabel_opd');
			}
			// =================================================================
			// PROSES PERSETUJUAN (ACC) USULAN TABEL DARI OPD
			// Mengubah usulan menjadi tabel resmi di master tabel & tahunan
			// =================================================================
			// Ambil input form persetujuan
			$idp             = $this->input->post('idp');
			$judul_ind       = trim($this->input->post('judul_ind') ?? '');
			$judul_en        = trim($this->input->post('judul_en') ?? '');
			$id_unitkerja    = $this->input->post('id_unitkerja') ?: $this->session->get('admin_unitkerja');
			$no_tabel        = trim(preg_replace('/\s+/', '', (string)$this->input->post('no_tabel'))) ?: null;
			$periode_id      = trim($this->input->post('periode_id') ?? '') ?: (trim($this->input->post('periode') ?? '') ?: null);
			$periode_en      = trim($this->input->post('periode_en') ?? '') ?: $periode_id;
			$link_tabel      = $this->input->post('link_tabel') ?: '';
			$link_sebelumnya = $this->input->post('link_sebelumnya') ?: '';
			$ta_target       = trim((string)($this->input->post('ta_target') ?? ''));
			$ta              = !empty($ta_target) ? (int)$ta_target : (int)($this->session->get('admin_ta') ?: date('Y'));

			// Langkah 1: Cek apakah ada file lampiran baru yang diunggah
			if ($this->upload->do_upload('file_tabel')) {
				$oldUsulan = $this->db->query("SELECT file_tabel FROM m_master_tabel_usulan WHERE id = ? LIMIT 1", [$idp])->getRow();
				$up_data = $this->upload->data();
				$newFileName = (string)($up_data['file_name'] ?? '');
				$this->db->query("UPDATE m_master_tabel_usulan SET file_tabel = ? WHERE id = ?", [$newFileName, $idp]);
				if ($oldUsulan && !empty($oldUsulan->file_tabel) && $oldUsulan->file_tabel !== $newFileName) {
					$this->deleteUsulanFile($oldUsulan->file_tabel);
				}
			}

			// Langkah 2: Daftarkan atau Tautkan ke Induk Master Tabel (m_list_tabel)
			$conflict_resolution = $this->input->post("conflict_resolution");

			$m_id = null;
			$check_m = $this->db->query("SELECT id FROM m_list_tabel WHERE id_unitkerja = ? AND LOWER(TRIM(judul_ind)) = LOWER(TRIM(?)) LIMIT 1", [$id_unitkerja, $judul_ind])->getRow();
			if ($check_m) {
				$m_id = $check_m->id;
				$this->db->query("UPDATE m_list_tabel SET no_tabel = COALESCE(?, no_tabel), judul_en = COALESCE(NULLIF(judul_en, ''), ?) WHERE id = ?", [$no_tabel, $judul_en, $m_id]);
			} else {
				$this->db->query("INSERT INTO m_list_tabel (no_tabel, judul_ind, judul_en, id_unitkerja, kondef, is_active) VALUES (?, ?, ?, ?, '-', 1)", [$no_tabel, $judul_ind, $judul_en, $id_unitkerja]);
				$m_id = $this->db->insertID();
			}

			// Simpan link_api ke m_konfigurasi_api jika ada
			if (!empty($link_tabel)) {
				$existKa = $this->db->table('m_konfigurasi_api')->where('id_tabel', $m_id)->get()->getRow();
				if ($existKa) {
					$this->db->table('m_konfigurasi_api')->where('id', $existKa->id)->update([
						'link_api'   => $link_tabel,
						'updated_at' => date('Y-m-d H:i:s'),
					]);
				} else {
					$this->db->table('m_konfigurasi_api')->insert([
						'id_tabel'   => $m_id,
						'link_api'   => $link_tabel,
						'created_at' => date('Y-m-d H:i:s'),
						'updated_at' => date('Y-m-d H:i:s'),
					]);
				}
			}

			// Jika user memilih resolusi 'shift', geser nomor tabel yang beririsan (+1)
			if ($conflict_resolution == "shift" && $no_tabel) {
				$this->shift_table_numbers($no_tabel, $ta, $m_id);
			}

			// Langkah 3: Daftarkan ke t_status_tahunan untuk tahun aktif ($ta)
			$mTabelDinamis = new \App\Models\M_tabeldinamis();
			$mTabelDinamis->upsertStatusTahunan((int)$m_id, (int)$ta, [
				'catatan' => '-',
			]);

			// Langkah 4: Tandai tabel usulan sebagai telah disetujui (is_setujui = '1')
			$updateUsulan = [
				'is_setujui'   => '1',
				'judul_ind'    => $judul_ind,
				'judul_en'     => $judul_en,
				'id_unitkerja' => $id_unitkerja,
			];
			$usulanFields = $this->db->getFieldNames('m_master_tabel_usulan');
			if (in_array('approved_at', $usulanFields, true)) {
				$updateUsulan['approved_at'] = date('Y-m-d H:i:s');
			}
			if (in_array('approved_by', $usulanFields, true)) {
				$updateUsulan['approved_by'] = (string) ($this->session->get('admin_nama') ?: $this->session->get('admin_user') ?: 'Admin BPS');
			}
			if (in_array('id_master_tabel', $usulanFields, true)) {
				$updateUsulan['id_master_tabel'] = (int) $m_id;
			}
			if (in_array('catatan_telaah', $usulanFields, true)) {
				$catatanTelaah = trim((string) $this->request->getPost('catatan_telaah'));
				$updateUsulan['catatan_telaah'] = $catatanTelaah !== '' ? $catatanTelaah : null;
			}
			$this->db->table('m_master_tabel_usulan')->where('id', (int)$idp)->update($updateUsulan);

			ActivityLogService::record('master', 'Setujui Usulan Tabel', 'Menyetujui usulan tabel OPD dan menautkan ke Master Tabel #' . $m_id . ': ' . mb_strimwidth((string)$judul_ind, 0, 180, '...'), [
				'target_type' => 'usulan_tabel',
				'target_id'   => (string)$idp,
				'metadata'    => [
					'ID Usulan'       => (int)$idp,
					'ID Master Tabel' => (int)$m_id,
					'Instansi'        => (string)$id_unitkerja,
					'Tahun DDA'       => (int)$ta,
				],
			]);

			$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Tabel usulan berhasil disetujui (ACC) dan ditautkan ke Master Tabel #{$m_id} untuk DDA Tahun {$ta}</div>");
			return redirect()->to('admin/master_tabel_opd');
		} else {
			$is_bps = $this->isAdminBps();
			$unitkerja = $this->session->get('admin_unitkerja');
			if ($is_bps) {
				$a['data'] = $this->db->query("SELECT l.*,u.unitkerja_ind FROM m_master_tabel_usulan l left join m_unitkerja u on l.id_unitkerja=u.id_unitkerja ORDER BY l.is_setujui ASC, l.id DESC")->getResult();
			} else {
				$a['data'] = $this->db->query("SELECT l.*,u.unitkerja_ind FROM m_master_tabel_usulan l left join m_unitkerja u on l.id_unitkerja=u.id_unitkerja WHERE l.id_unitkerja = ? ORDER BY l.is_setujui ASC, l.id DESC", [$unitkerja])->getResult();
			}
			$a['offset']	= 0;
			$a['is_bps']	= $is_bps;
			$a['page']		= "l_master_tabel_opd";
		}
		return view('admin/index', $a);
	}


	public function master_opd()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}

		if (!can('master_opd')) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert"><i class="bi bi-shield-x me-2"></i>Akses ditolak: Anda tidak memiliki izin untuk mengelola Master OPD.</div>');
			return redirect()->to('admin');
		}


		/* pagination dinonaktifkan: semua OPD langsung ditampilkan dan di-scroll di dalam kontainer */
		$a['pagi'] = '';

		//ambil variabel URL
		$mau_ke					= $this->uri->segment(3);
		$idu					= $this->uri->segment(4);

		$cari					= $this->input->post('q');

		//ambil variabel Postingan
		$idp			= $this->input->post('idp');
		$id_unitkerja	= $this->input->post('id_unitkerja');
		$unitkerja_ind	= $this->input->post('unitkerja_ind');
		$unitkerja_en	= $this->input->post('unitkerja_en');
		$jenis_instansi = $this->input->post('jenis_instansi') ?: 'vertikal';
		$user_wali		= $this->input->post('user_wali');
		$user_spv		= trim((string)($this->input->post('user_spv') ?? '')) ?: '-';


		if ($mau_ke == "del") {
			$ukDel = $this->db->query("SELECT id_unitkerja, unitkerja_ind FROM m_unitkerja WHERE id_unitkerja = ? LIMIT 1", [$idu])->getRow();
			$this->db->query("DELETE FROM m_unitkerja WHERE id_unitkerja = ?", [$idu]);
			$this->deleteInstansiCustomLogo((string)$idu);
			ActivityLogService::record('master', 'Hapus Instansi', 'Menghapus Master Instansi: ' . ($ukDel->unitkerja_ind ?? $idu), [
				'status'      => 'warning',
				'target_type' => 'instansi',
				'target_id'   => (string)$idu,
			]);
			$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Data has been deleted </div>");
			return redirect()->to('admin/master_opd');
		} else if ($mau_ke == "cari") {
			$a['data']		= $this->db->query("SELECT * FROM m_unitkerja WHERE unitkerja_ind LIKE ? OR id_unitkerja LIKE ? ORDER BY id_unitkerja DESC", ['%' . $cari . '%', '%' . $cari . '%'])->getResult();

			if ($this->request->isAJAX()) {
				return view('admin/l_unitkerja_partial', $a);
			}

			$a['page']		= "l_unitkerja";
		} else if ($mau_ke == "add" || $mau_ke == "edt") {
			return redirect()->to('admin/master_opd');
		} else if ($mau_ke == "act_add") {
			$cek_user_exist = $this->db->query("SELECT id_unitkerja FROM m_unitkerja WHERE id_unitkerja = ?", [$id_unitkerja])->getNumRows();

			if (strlen($id_unitkerja) < 4) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">ID Unitkerja minimal 4 huruf</div>");
				return redirect()->to('admin/master_opd');
			} else if ($cek_user_exist > 0) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">OPD telah ditambahkan. Ganti yang lain..!</div>");
				return redirect()->to('admin/master_opd');
			} else {
				$this->db->query("INSERT INTO m_unitkerja (id_unitkerja, unitkerja_ind, unitkerja_en, jenis_instansi, user_wali, user_spv) VALUES (?, ?, ?, ?, ?, ?)", [$id_unitkerja, $unitkerja_ind, $unitkerja_en, $jenis_instansi, $user_wali, $user_spv]);
				$logoErr = $this->saveInstansiLogo((string)$id_unitkerja);
				ActivityLogService::record('master', 'Tambah Instansi', "Menambahkan Master Instansi {$unitkerja_ind} ({$id_unitkerja})", [
					'target_type' => 'instansi',
					'target_id'   => (string)$id_unitkerja,
					'metadata'    => [
						'Kode Instansi' => (string)$id_unitkerja,
						'Jenis'         => (string)$jenis_instansi,
					],
				]);
				if ($logoErr !== null) {
					$this->session->setFlashdata("k", "<div class=\"alert alert-warning\" id=\"alert\">Data instansi berhasil ditambahkan, namun logo gagal disimpan: " . esc($logoErr) . "</div>");
				} else {
					$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Data has been added</div>");
				}
				return redirect()->to('admin/master_opd');
			}
		} else if ($mau_ke == "act_edt") {
			$this->db->query("UPDATE m_unitkerja SET id_unitkerja = ?, unitkerja_ind = ?, unitkerja_en = ?, jenis_instansi = ?, user_wali = ?, user_spv = ? WHERE id_unitkerja = ?", [$id_unitkerja, $unitkerja_ind, $unitkerja_en, $jenis_instansi, $user_wali, $user_spv, $idp]);
			if ($this->input->post('hapus_logo') === '1') {
				$this->deleteInstansiCustomLogo((string)$idp);
				$this->deleteInstansiCustomLogo((string)$id_unitkerja);
			}
			$logoErr = $this->saveInstansiLogo((string)$id_unitkerja);
			// Jika kode instansi berubah & tidak hapus/upload logo baru, pindahkan berkas logo lama
			$oldSafeKey = preg_replace('/[^a-z0-9_-]/', '', strtolower(trim((string)$idp)));
			$newSafeKey = preg_replace('/[^a-z0-9_-]/', '', strtolower(trim((string)$id_unitkerja)));
			if ($oldSafeKey !== '' && $newSafeKey !== '' && $oldSafeKey !== $newSafeKey) {
				$baseLogoDir = FCPATH . 'aset/images/instansi/';
				foreach (['.webp', '.png'] as $lExt) {
					$oldLogoPath = $baseLogoDir . $oldSafeKey . $lExt;
					$newLogoPath = $baseLogoDir . $newSafeKey . $lExt;
					if (is_file($oldLogoPath)) {
						if (!is_file($newLogoPath) && $this->input->post('hapus_logo') !== '1') {
							@rename($oldLogoPath, $newLogoPath);
						} else {
							@unlink($oldLogoPath);
						}
					}
				}
			}
			ActivityLogService::record('master', 'Edit Instansi', "Memperbarui Master Instansi {$unitkerja_ind} ({$id_unitkerja})", [
				'target_type' => 'instansi',
				'target_id'   => (string)$id_unitkerja,
				'metadata'    => [
					'Kode Instansi' => (string)$id_unitkerja,
					'Jenis'         => (string)$jenis_instansi,
				],
			]);

			if ($logoErr !== null) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-warning\" id=\"alert\">Data instansi diperbarui, namun logo gagal disimpan: " . esc($logoErr) . "</div>");
			} else {
				$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Data has been updated </div>");
			}
			return redirect()->to('admin/master_opd');
		} else {
			$a['data']		= $this->db->query("SELECT * FROM m_unitkerja ORDER BY unitkerja_ind ASC")->getResult();
			$a['page']		= "l_unitkerja";
		}

		return view('admin/index', $a);
	}

	private function deleteUsulanFile(?string $fileName): void
	{
		$safeName = basename(trim((string)$fileName));
		if ($safeName === '' || $safeName === '.' || $safeName === '..') {
			return;
		}
		$path = FCPATH . 'upload/tabel_usulan/' . $safeName;
		if (is_file($path)) {
			@unlink($path);
		}
	}

	private function deleteInstansiCustomLogo(string $idUnitKerja): void
	{
		$safeKey = preg_replace('/[^a-z0-9_-]/', '', strtolower(trim($idUnitKerja)));
		if ($safeKey === '') {
			return;
		}
		$baseDir = FCPATH . 'aset/images/instansi/';
		foreach (['.webp', '.png'] as $ext) {
			$path = $baseDir . $safeKey . $ext;
			if (is_file($path)) {
				@unlink($path);
			}
		}
	}

	private function saveInstansiLogo(string $idUnitKerja): ?string
	{
		$file = $this->request->getFile('logo_instansi');
		if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) {
			return null;
		}
		if (!$file->isValid()) {
			return 'Berkas logo tidak valid.';
		}
		if ($file->getSize() > 1048576) {
			return 'Ukuran logo maksimal 1 MB.';
		}
		$ext = strtolower($file->getClientExtension());
		if (!in_array($ext, ['png', 'jpg', 'jpeg', 'webp'], true)) {
			return 'Format logo harus PNG, JPG, atau WebP.';
		}
		$safeKey = preg_replace('/[^a-z0-9_-]/', '', strtolower(trim($idUnitKerja)));
		if ($safeKey === '') {
			return 'Kode instansi tidak valid untuk nama berkas logo.';
		}

		$tmpPath = $file->getTempName();
		$imgInfo = @getimagesize($tmpPath);
		if (!$imgInfo || !in_array($imgInfo['mime'] ?? '', ['image/png', 'image/jpeg', 'image/webp'], true)) {
			return 'Isi berkas bukan gambar PNG/JPG/WebP yang valid.';
		}

		$src = match ($imgInfo['mime']) {
			'image/png'  => @imagecreatefrompng($tmpPath),
			'image/jpeg' => @imagecreatefromjpeg($tmpPath),
			'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($tmpPath) : false,
			default      => false,
		};
		if (!$src) {
			return 'Gagal membaca berkas gambar logo.';
		}

		$srcW = imagesx($src);
		$srcH = imagesy($src);
		$maxDim = 128;
		$scale = min($maxDim / max(1, $srcW), $maxDim / max(1, $srcH), 1.0);
		$dstW = max(1, (int) round($srcW * $scale));
		$dstH = max(1, (int) round($srcH * $scale));

		$dst = imagecreatetruecolor($dstW, $dstH);
		imagealphablending($dst, false);
		imagesavealpha($dst, true);
		$transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
		imagefilledrectangle($dst, 0, 0, $dstW, $dstH, $transparent);
		imagecopyresampled($dst, $src, 0, 0, 0, 0, $dstW, $dstH, $srcW, $srcH);

		$baseDir = FCPATH . 'aset/images/instansi/';
		if (!is_dir($baseDir)) {
			@mkdir($baseDir, 0755, true);
		}
		$this->deleteInstansiCustomLogo($safeKey);

		$saved = false;
		if (function_exists('imagewebp')) {
			$saved = @imagewebp($dst, $baseDir . $safeKey . '.webp', 88);
		} else {
			$saved = @imagepng($dst, $baseDir . $safeKey . '.png', 6);
		}
		imagedestroy($src);
		imagedestroy($dst);

		return $saved ? null : 'Gagal menyimpan berkas logo ke server.';
	}

	public function set_tahun($tahun = null)
	{
		if (!$tahun) {
			$tahun = date('Y');
		}

		$this->session->set('admin_ta', (int)$tahun);

		// 1. Cek parameter query redirect_to yang dikirim secara eksplisit oleh UI navbar
		$redirectTo = $this->request->getGet('redirect_to');
		if (!empty($redirectTo)) {
			$cleanPath = ltrim(urldecode($redirectTo), '/');
			// Sinkronkan query param ta= atau tahun= pada URL tujuan agar tidak menimpa balik session admin_ta
			$cleanPath = preg_replace('/([?&])(ta|tahun)=20\d{2}\b/', '$1$2=' . (int)$tahun, $cleanPath);
			// Keamanan: Pastikan internal path (bukan external url) dan bukan loop ke set_tahun/login
			if (!preg_match('#^(https?://|//)#i', $cleanPath) && 
				!str_contains($cleanPath, 'set_tahun') && 
				!str_contains($cleanPath, 'login')) {
				return redirect()->to(base_url($cleanPath));
			}
		}

		// 2. Fallback: Gunakan HTTP_REFERER bawaan browser
		$referer = $this->request->getServer('HTTP_REFERER');
		if (!empty($referer)) {
			$parsedPath = parse_url($referer, PHP_URL_PATH) ?? '';
			if (!str_contains($parsedPath, 'set_tahun') && !str_contains($parsedPath, 'login')) {
				return redirect()->to($referer);
			}
		}

		// 3. Fallback terakhir jika dibuka manual langsung dari address bar
		return redirect()->to('admin/index');
	}

	/**
	 * Cek apakah user yang login memiliki hak istimewa Admin BPS / Super Admin
	 */
	private function isAdminBps(): bool
	{
		if (!$this->session->get('admin_valid')) {
			return false;
		}
		$unitkerja = (string)$this->session->get('admin_unitkerja');
		$level = strtolower((string)$this->session->get('admin_level'));
		return ($unitkerja === 'bps' || in_array($level, ['admin', 'super admin', 'superadmin'], true));
	}

	private function parseUnitkerjaSelection($raw): array
	{
		$list = is_array($raw) ? $raw : [$raw];
		$clean = [];
		foreach ($list as $item) {
			$code = trim((string)$item);
			if ($code !== '' && !in_array($code, $clean, true)) {
				$clean[] = $code;
			}
		}
		return [
			'primary' => $clean[0] ?? '',
			'all'     => $clean,
		];
	}

	/**
	 * Cek apakah user berwenang mengelola tabel tertentu (Admin BPS, pemilik utama, atau kontributor multi-instansi)
	 */
	private function canManageTable($tabel): bool
	{
		if (!$this->session->get('admin_valid')) {
			return false;
		}
		if ($this->isAdminBps()) {
			return true;
		}
		$unitkerja = trim((string)$this->session->get('admin_unitkerja'));
		if ($unitkerja === '') {
			return false;
		}
		$tableUnitkerja = trim((string)(is_object($tabel) ? ($tabel->id_unitkerja ?? '') : ($tabel['id_unitkerja'] ?? '')));
		if ($tableUnitkerja !== '' && $tableUnitkerja === $unitkerja) {
			return true;
		}
		$tableId = (int)(is_object($tabel) ? ($tabel->id_tabel ?? ($tabel->id ?? 0)) : ($tabel['id_tabel'] ?? ($tabel['id'] ?? 0)));
		if ($tableId > 0 && $this->db->tableExists('t_tabel_kontributor')) {
			return $this->db->table('t_tabel_kontributor')
				->where('id_tabel', $tableId)
				->where('id_unitkerja', $unitkerja)
				->countAllResults() > 0;
		}
		return false;
	}

	public function act_update_isi()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}

		$id_tabel = (int)$this->input->post('id_tabel');
		$catatan  = $this->input->post('catatan_periksa');
		$ta       = (int)($this->session->get('admin_ta') ?: date('Y'));

		$mTabelDinamis = new \App\Models\M_tabeldinamis();
		$ctx = $mTabelDinamis->resolveTableContext($id_tabel, $ta);
		$id_master = $ctx['id_tabel'] ?: $id_tabel;

		if (!$ctx['tabel'] || !$this->canManageTable($ctx['tabel'])) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">Akses ditolak! Anda hanya berwenang mengubah status tabel instansi Anda sendiri.</div>');
			return redirect()->back();
		}

		if ($id_master > 0) {
			$mTabelDinamis->upsertStatusTahunan($id_master, $ta, [
				'is_periksa'      => 1,
				'catatan_periksa' => $catatan
			]);
		}

		return redirect()->back()->with('k', '<div class="alert alert-success">Status berhasil diperbarui!</div>');
	}

	public function batal_isi($id)
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}
		if (!$this->request->is('post')) {
			return $this->response->setStatusCode(405, 'Method Not Allowed');
		}

		$id_tabel = (int)$id;
		$ta       = (int)($this->session->get('admin_ta') ?: date('Y'));
		$mTabelDinamis = new \App\Models\M_tabeldinamis();
		$ctx = $mTabelDinamis->resolveTableContext($id_tabel, $ta);
		$id_master = $ctx['id_tabel'] ?: $id_tabel;

		if (!$ctx['tabel'] || !$this->canManageTable($ctx['tabel'])) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">Akses ditolak! Anda hanya berwenang membatalkan pengisian tabel instansi Anda sendiri.</div>');
			return redirect()->back();
		}

		if ($ctx['tabel']) {
			$link_tabel = $ctx['tahun_tabel']->link_tabel ?? '';
			$is_portal = (stripos($link_tabel, 'portal') !== false || 
			              stripos($link_tabel, 'satudata') !== false || 
			              !empty($ctx['tahun_tabel']->id_api));
			if (!empty($ctx['tabel']->is_dynamic) || $ctx['indikator'] !== null || $is_portal) {
				$this->session->setFlashdata('k', '<div class="alert alert-warning border-0 shadow-sm rounded-3 mb-3" id="alert"><i class="bi bi-exclamation-triangle-fill me-2"></i>Status pengisian Tabel Dinamis dan API Portal tidak dapat dibatalkan secara manual.</div>');
				return redirect()->back();
			}
		}

		$mTabelDinamis->upsertStatusTahunan($id_master, $ta, [
			'is_periksa'      => 0,
			'catatan_periksa' => '-'
		]);
		return redirect()->back();
	}

	public function batal_verif($id)
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}
		if (!$this->request->is('post')) {
			return $this->response->setStatusCode(405, 'Method Not Allowed');
		}

		// Keamanan RBAC: Hanya akun dengan hak verifikasi (Super Admin, Admin, LO) yang berwenang membatalkan verifikasi
		if (!can('input_dda_verif')) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">Akses ditolak! Anda tidak memiliki izin untuk membatalkan verifikasi data.</div>');
			return redirect()->back();
		}

		$id_tabel = (int)$id;
		$ta       = (int)($this->session->get('admin_ta') ?: date('Y'));
		$target_uk = trim((string)($this->request->getPost('unitkerja') ?: ($this->request->getGet('unitkerja') ?: '')));
		$mTabelDinamis = new \App\Models\M_tabeldinamis();
		$ctx = $mTabelDinamis->resolveTableContext($id_tabel, $ta);
		$id_master = $ctx['id_tabel'] ?: $id_tabel;

		$kontributors = $mTabelDinamis->getKontributorTabel($id_master);
		$statusUk = (count($kontributors) > 1 && $target_uk !== '' && in_array($target_uk, $kontributors, true)) ? $target_uk : '';

		$mTabelDinamis->upsertStatusTahunan($id_master, $ta, [
			'is_confirm'   => '0',
			'catatan'      => '-',
			'is_publish'   => 0,
			'published_at' => null
		], $statusUk);

		if ($statusUk !== '') {
			$mTabelDinamis->upsertStatusTahunan($id_master, $ta, [
				'is_publish'   => 0,
				'published_at' => null
			], '');
		}

		$tblInfo  = $ctx['tabel'] ?? null;
		$tblNo    = trim((string)($tblInfo->no_tabel ?? ''));
		$tblJudul = trim((string)($tblInfo->judul_ind ?? ''));
		$tblLabel = $tblNo !== '' ? trim('Tabel ' . $tblNo . ' ' . $tblJudul) : ($tblJudul !== '' ? $tblJudul : ("Tabel ID {$id_master}"));
		ActivityLogService::record('dda', 'Batal Verifikasi', 'Membatalkan verifikasi ' . mb_strimwidth($tblLabel, 0, 220, '...') . " (Tahun {$ta})", [
			'status'      => 'warning',
			'target_type' => 'tabel',
			'target_id'   => (string)$id_master,
			'metadata'    => [
				'ID Tabel'    => $id_master,
				'Tahun DDA'   => $ta,
				'Kontributor' => $statusUk !== '' ? $statusUk : 'Semua',
			],
		]);

		$this->session->setFlashdata('k', '<div class="alert alert-warning border-0 shadow-sm rounded-3 d-flex align-items-center mb-3" id="alert" style="background-color: #fff3cd; color: #664d03;"><i class="bi bi-exclamation-triangle-fill fs-5 me-2 flex-shrink-0 text-warning"></i><div><strong>Status Diperbarui:</strong> Verifikasi data berhasil dibatalkan. Tabel otomatis dikembalikan ke status <b>Draft</b>.</div></div>');
		return redirect()->back();
	}

	/**
	 * AJAX endpoint to toggle publish status of a table to the public frontend
	 */
	public function act_toggle_publish()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setJSON([
				'status' => 'error',
				'message' => 'Sesi login telah berakhir. Silakan login kembali.'
			])->setStatusCode(401);
		}

		// Keamanan RBAC: Hanya akun Admin dan Super Admin yang berwenang mempublikasikan tabel ke publik
		if (!can('input_dda_publish')) {
			return $this->response->setJSON([
				'status' => 'error',
				'message' => 'Akses ditolak! Hanya Admin dan Super Admin yang berwenang mengubah status publikasi tabel.'
			])->setStatusCode(403);
		}

		$id = (int)$this->request->getPost('id');
		$is_publish = (int)$this->request->getPost('is_publish');

		if ($id <= 0 || !in_array($is_publish, [0, 1])) {
			return $this->response->setJSON([
				'status' => 'error',
				'message' => 'Parameter tidak valid.'
			])->setStatusCode(400);
		}

		$ta = (int)($this->session->get('admin_ta') ?: date('Y'));
		$mTabelDinamis = new \App\Models\M_tabeldinamis();
		$ctx = $mTabelDinamis->resolveTableContext($id, $ta);
		$tabel = $ctx['tabel'];
		$id_master = $ctx['id_tabel'] ?: $id;

		if (!$tabel) {
			return $this->response->setJSON([
				'status' => 'error',
				'message' => 'Data tabel tidak ditemukan.'
			])->setStatusCode(404);
		}

		$statusTahunan = $ctx['tahun_tabel'];

		// Validasi persyaratan tampil (hanya saat mengaktifkan publikasi / is_publish = 1)
		if ($is_publish === 1) {
			$is_dynamic = (($tabel->jenis_sumber ?? '') === 'api_kominfo') 
				? false 
				: (((!empty($tabel->jenis_sumber) && $tabel->jenis_sumber === 'dinamis') || ($ctx['indikator'] !== null)));

			// 1. Syarat Link: Harus memiliki tautan data (jika bukan tabel dinamis)
			if (!$is_dynamic && empty(trim($statusTahunan->link_tabel ?? ''))) {
				return $this->response->setJSON([
					'status' => 'error',
					'message' => 'Tabel belum memiliki tautan data (link kosong). Silakan lengkapi link terlebih dahulu sebelum mempublish.'
				])->setStatusCode(422);
			}

			// 2. Syarat Pengisian: Harus sudah diisi pada tahun target ($ta - 1, atau $ta untuk tabel Anggaran/Pagu)
			$isAnggaranPagu = (bool)preg_match('/(pagu|dipa|apbd|anggaran)/i', (string)($tabel->judul_ind ?? ''));
			$thDataCheck = (int)$ta - 1;
			$allowedCheckYears = $isAnggaranPagu ? [(int)$ta, $thDataCheck] : [$thDataCheck];
			$thDataStr = (string)$thDataCheck;
			$is_portal = (stripos($statusTahunan->link_tabel ?? '', 'portal') !== false || 
			              stripos($statusTahunan->link_tabel ?? '', 'satudata') !== false ||
			              !empty($ctx['api']->id_api));
			if ($is_dynamic) {
				$is_filled = false;
				if ($ctx['indikator']) {
					$has_nilai = ($this->db->table('t_nilai_dinamis')
						->where('id_indikator', (int)$ctx['indikator']->id)
						->whereIn('tahun_data', $allowedCheckYears)
						->groupStart()
							->where('nilai IS NOT NULL')
							->orGroupStart()
								->where('simbol IS NOT NULL')
								->where('simbol !=', '')
							->groupEnd()
						->groupEnd()
						->countAllResults() > 0);
					if ($has_nilai) {
						$is_filled = true;
					}
				}
			} elseif ($is_portal) {
				$tahunTersedia = (string)($ctx['api']->tahun_tersedia ?? '');
				$is_filled = ($tahunTersedia !== '' && (in_array($thDataStr, array_map('trim', explode(',', $tahunTersedia)), true) || strpos($tahunTersedia, $thDataStr) !== false));
			} else {
				$is_filled = ($statusTahunan->is_periksa == 1);
			}
			if (!$is_filled) {
				return $this->response->setJSON([
					'status' => 'error',
					'message' => 'Tabel belum dapat dipublish karena status pengisian masih Belum Diisi.'
				])->setStatusCode(422);
			}

			// 3. Syarat Verifikasi: Harus sudah diverifikasi oleh BPS (is_confirm == 1)
			$kontributors = $mTabelDinamis->getKontributorTabel($id_master);
			$isVerifiedAll = ($statusTahunan->is_confirm == '1');
			if (!$isVerifiedAll && count($kontributors) > 1) {
				$verifCount = $this->db->table('t_status_tahunan')
					->where('id_tabel', $id_master)
					->where('tahun', $ta)
					->whereIn('id_unitkerja', $kontributors)
					->where('is_confirm', '1')
					->countAllResults();
				$isVerifiedAll = ($verifCount >= count($kontributors));
			}
			if (!$isVerifiedAll) {
				return $this->response->setJSON([
					'status' => 'error',
					'message' => 'Tabel belum dapat dipublish karena belum diverifikasi oleh BPS (status masih Menunggu Cek).'
				])->setStatusCode(422);
			}
		}

		$now = date('Y-m-d H:i:s');
		$updatePayload = [
			'is_publish'   => $is_publish,
			'published_at' => ($is_publish === 1) ? $now : null
		];
		if ($is_publish === 1) {
			if (!empty($is_filled)) {
				$updatePayload['is_periksa'] = 1;
			}
			if (!empty($isVerifiedAll)) {
				$updatePayload['is_confirm'] = '1';
			}
		}
		$mTabelDinamis->upsertStatusTahunan($id_master, $ta, $updatePayload);
		\App\Models\M_frontend::clearPublicCache();

		$judul_singkat = !empty($tabel->no_tabel) ? 'Tabel ' . trim($tabel->no_tabel) : mb_strimwidth($tabel->judul_ind, 0, 30, '...');

		ActivityLogService::record('dda', $is_publish === 1 ? 'Publish Tabel' : 'Tarik Publikasi', ($is_publish === 1 ? 'Mempublikasikan ' : 'Menarik publikasi ') . "{$judul_singkat} (Tahun {$ta})", [
			'status'      => $is_publish === 1 ? 'success' : 'warning',
			'target_type' => 'tabel',
			'target_id'   => (string)$id_master,
			'metadata'    => [
				'ID Tabel'  => $id_master,
				'Tahun DDA' => $ta,
				'Status'    => $is_publish === 1 ? 'Published' : 'Draft',
			],
		]);

		return $this->response->setJSON([
			'status' => 'success',
			'id' => $id,
			'is_publish' => $is_publish,
			'message' => $is_publish === 1 
				? "{$judul_singkat} berhasil dipublish ke frontend!" 
				: "{$judul_singkat} ditarik dari frontend (Draft)."
		]);
	}

	public function export_excel_instansi()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}

		if (!can('report')) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert"><i class="bi bi-shield-x me-2"></i>Akses ditolak: Anda tidak memiliki izin untuk mengunduh Laporan Rekap.</div>');
			return redirect()->to('admin');
		}

		error_reporting(0);
		ini_set('display_errors', 0);

		$ta = $this->session->get('admin_ta');
		if (empty($ta)) $ta = date('Y');
		$thDda = (string)$ta;
		$thData = ((int)$ta) - 1;
		$thDataStr = (string)$thData;

		header("Content-type: application/vnd-ms-excel");
		header("Content-Disposition: attachment; filename=Laporan_Instansi_$ta.xls");

		$data = $this->db->query("
        SELECT 
            m.unitkerja_ind,
            COUNT(mt.id) as jumlah_tabel,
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
            END) as belum_isi,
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
            END) as menunggu_validasi,
            SUM(CASE 
                WHEN tt.is_confirm = '1' THEN 1 
                ELSE 0 
            END) as sudah_validasi
        FROM m_list_tabel mt
        JOIN m_unitkerja m ON mt.id_unitkerja = m.id_unitkerja 
        LEFT JOIN t_status_tahunan tt ON tt.id_tabel = mt.id AND tt.tahun = ?
        LEFT JOIN m_indikator_tabel mi ON mi.id_tabel = mt.id
        LEFT JOIN (
            SELECT DISTINCT id_indikator FROM t_nilai_dinamis WHERE tahun_data = ? AND (nilai IS NOT NULL OR (simbol IS NOT NULL AND simbol != ''))
        ) nd ON nd.id_indikator = mi.id
        LEFT JOIN m_konfigurasi_api ka ON ka.id_tabel = mt.id
        WHERE mt.is_active = 1
        GROUP BY m.id_unitkerja 
        ORDER BY m.unitkerja_ind ASC
    ", [$thDataStr, "%$thDataStr%", $thDataStr, "%$thDataStr%", $thDda, $thData])->getResult();

		echo "<table border='1'>";
		echo "<tr>
            <th>Nama Instansi</th>
            <th>Total Tabel</th>
            <th>Belum Diisi</th>
            <th>Menunggu Validasi</th>
            <th>Sudah Validasi</th>
          </tr>";

		foreach ($data as $b) {
			echo "<tr>";
			echo "<td>" . $b->unitkerja_ind . "</td>";
			echo "<td>" . $b->jumlah_tabel . "</td>";
			echo "<td>" . $b->belum_isi . "</td>";
			echo "<td>" . $b->menunggu_validasi . "</td>";
			echo "<td>" . $b->sudah_validasi . "</td>";
			echo "</tr>";
		}
		echo "</table>";
	}
	public function export_excel_tim()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}

		if (!can('report')) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert"><i class="bi bi-shield-x me-2"></i>Akses ditolak: Anda tidak memiliki izin untuk mengunduh Laporan Rekap.</div>');
			return redirect()->to('admin');
		}

		error_reporting(0);
		ini_set('display_errors', 0);

		$ta = $this->session->get('admin_ta');
		if (empty($ta)) $ta = date('Y');
		$thDda = (string)$ta;
		$thData = ((int)$ta) - 1;
		$thDataStr = (string)$thData;

		header("Content-type: application/vnd-ms-excel");
		header("Content-Disposition: attachment; filename=Laporan_Tim_$ta.xls");

		$data = $this->db->query("
            SELECT 
                u.user_wali,
                COUNT(mt.id) as jumlah_tabel,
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
                END) as belum_isi,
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
                END) as menunggu_validasi,
                SUM(CASE 
                    WHEN tt.is_confirm = '1' THEN 1 
                    ELSE 0 
                END) as sudah_validasi
            FROM m_unitkerja u
            JOIN m_list_tabel mt ON u.id_unitkerja = mt.id_unitkerja 
            LEFT JOIN t_status_tahunan tt ON tt.id_tabel = mt.id AND tt.tahun = ?
            LEFT JOIN m_indikator_tabel mi ON mi.id_tabel = mt.id
            LEFT JOIN (
                SELECT DISTINCT id_indikator FROM t_nilai_dinamis WHERE tahun_data = ? AND (nilai IS NOT NULL OR (simbol IS NOT NULL AND simbol != ''))
            ) nd ON nd.id_indikator = mi.id
            LEFT JOIN m_konfigurasi_api ka ON ka.id_tabel = mt.id
            WHERE mt.is_active = 1
              AND u.user_wali IS NOT NULL AND u.user_wali != '' AND u.user_wali != '-'
            GROUP BY u.user_wali 
            ORDER BY u.user_wali ASC
        ", [$thDataStr, "%$thDataStr%", $thDataStr, "%$thDataStr%", $thDda, $thData])->getResult();

		echo "<table border='1'>";
		echo "<tr>
                <th>Nama Tim</th>
                <th>Total Tabel</th>
                <th>Belum Diisi</th>
                <th>Menunggu Validasi</th>
                <th>Sudah Validasi</th>
              </tr>";

		foreach ($data as $b) {
			echo "<tr>";
			echo "<td>" . strtoupper($b->user_wali) . "</td>";
			echo "<td>" . $b->jumlah_tabel . "</td>";
			echo "<td>" . $b->belum_isi . "</td>";
			echo "<td>" . $b->menunggu_validasi . "</td>";
			echo "<td>" . $b->sudah_validasi . "</td>";
			echo "</tr>";
		}
		echo "</table>";
	}

	public function export_excel_portal()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}

		if (!can('report')) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert"><i class="bi bi-shield-x me-2"></i>Akses ditolak: Anda tidak memiliki izin untuk mengunduh Laporan Rekap.</div>');
			return redirect()->to('admin');
		}

		error_reporting(0);
		ini_set('display_errors', 0);

		$ta = $this->session->get('admin_ta');
		if (empty($ta)) $ta = date('Y');
		$thData = ((int)$ta) - 1;
		$thDataStr = (string)$thData;

		$filterOpd = trim((string)($this->request->getGet('opd') ?? ''));
		$filterStatus = trim((string)($this->request->getGet('status') ?? ''));

		header("Content-type: application/vnd-ms-excel");
		header("Content-Disposition: attachment; filename=Laporan_Progress_Portal_{$ta}.xls");

		$hasTahunTabel = $this->db->tableExists('t_tahun_tabel');
		$selectTt = $hasTahunTabel ? ", tt.config_tabel as tt_config" : ", NULL as tt_config";
		$joinTt   = $hasTahunTabel ? "LEFT JOIN t_tahun_tabel tt ON tt.id_tabel = mt.id AND tt.tahun = " . $this->db->escape((string)$ta) : "";

		$whereOpd = '';
		$params = [];
		if ($filterOpd !== '') {
			$whereOpd = " AND mt.id_unitkerja = ? ";
			$params[] = $filterOpd;
		}

		$data = $this->db->query("
			SELECT 
				mt.id,
				mt.id_unitkerja,
				COALESCE(u.unitkerja_ind, mt.id_unitkerja) as satker, 
				mt.no_tabel,
				mt.judul_ind as judul_dda, 
				COALESCE(NULLIF(TRIM(ka.id_api), ''), mt.judul_ind) as judul_portal, 
				ka.tahun_tersedia,
				ka.config_tabel as ka_config
				{$selectTt}
			FROM m_list_tabel mt
			JOIN m_konfigurasi_api ka ON mt.id = ka.id_tabel
			LEFT JOIN m_unitkerja u ON mt.id_unitkerja = u.id_unitkerja
			{$joinTt}
			WHERE mt.is_active = 1 {$whereOpd}
				AND mt.no_tabel IS NOT NULL
				AND TRIM(mt.no_tabel) != ''
				AND TRIM(mt.no_tabel) != '-'
			ORDER BY satker ASC, mt.no_tabel ASC
		", $params)->getResult();

		echo "<table border='1'>";
		echo "<tr>
			<th>No</th>
			<th>Satker</th>
			<th>No. Tabel</th>
			<th>Judul DDA</th>
			<th>Judul Portal</th>
			<th>Data Tahun {$thDataStr}</th>
			<th>Status (DDA {$ta})</th>
		</tr>";

		$isPortalTableConfigured = static function ($rawCfg): bool {
			$raw = trim((string)$rawCfg);
			if ($raw === '' || $raw === '{}' || $raw === '[]' || strtolower($raw) === 'null') {
				return false;
			}
			$cfg = json_decode($raw, true);
			if (is_string($cfg)) {
				$cfg = json_decode($cfg, true);
			}
			if (!is_array($cfg) || empty($cfg)) {
				return false;
			}
			if (!empty($cfg['pivot']['enabled']) || !empty($cfg['pivot']['row']) || !empty($cfg['pivot']['col']) || !empty($cfg['pivot']['val'])) {
				return true;
			}
			foreach (($cfg['columns'] ?? []) as $c) {
				if (!is_array($c)) continue;
				$k = (string)($c['key'] ?? '');
				$lid = (string)($c['label_id'] ?? '');
				$len = trim((string)($c['label_en'] ?? ''));
				if (($lid !== '' && $lid !== $k) || $len !== '' || (isset($c['visible']) && $c['visible'] === false) || (isset($c['format']) && $c['format'] !== 'number')) {
					return true;
				}
			}
			foreach (($cfg['pivot']['mappings'] ?? []) as $mk => $mv) {
				if (!is_array($mv)) continue;
				$lid = (string)($mv['label_id'] ?? '');
				$len = trim((string)($mv['label_en'] ?? ''));
				if (($lid !== '' && $lid !== (string)$mk) || $len !== '') {
					return true;
				}
			}
			return false;
		};

		$no = 1;
		foreach ($data as $b) {
			$yearsArr = array_filter(array_map('trim', explode(',', (string)($b->tahun_tersedia ?? ''))));
			$hasDataYear = in_array($thDataStr, $yearsArr, true);

			$hasConfig = $isPortalTableConfigured($b->tt_config ?? '') || $isPortalTableConfigured($b->ka_config ?? '');

			if ($hasDataYear && $hasConfig) {
				$statusKey = 'terkonfigurasi';
				$statusLabel = 'Terkonfigurasi';
			} elseif ($hasDataYear) {
				$statusKey = 'ada_data';
				$statusLabel = 'Ada Data';
			} else {
				$statusKey = 'belum_ada';
				$statusLabel = 'Tidak Ada Data';
			}

			if ($filterStatus !== '' && $statusKey !== $filterStatus) {
				continue;
			}

			echo "<tr>";
			echo "<td>" . $no++ . "</td>";
			echo "<td>" . esc($b->satker) . "</td>";
			echo "<td>" . esc($b->no_tabel) . "</td>";
			echo "<td>" . esc($b->judul_dda) . "</td>";
			echo "<td>" . esc($b->judul_portal) . "</td>";
			echo "<td>" . ($hasDataYear ? esc($thDataStr) : '-') . "</td>";
			echo "<td>" . esc($statusLabel) . "</td>";
			echo "</tr>";
		}
		echo "</table>";
	}
	// --- FITUR MASTER TIM (PENGELOLAAN TIM & ANGGOTA + OPD BINAAN) ---
	public function master_tim()
	{
		// Cek otentikasi login
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}

		if (!can('master_tim')) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert"><i class="bi bi-shield-x me-2"></i>Akses ditolak: Anda tidak memiliki izin untuk mengelola Master Tim.</div>');
			return redirect()->to('admin');
		}


		// Batasi hak akses hanya untuk Super Admin dan Admin (Diseminasi)
		$user_lvl = strtolower(trim((string)($this->session->get('admin_level') ?? '')));
		$admin_user = strtolower(trim((string)($this->session->get('admin_user') ?? '')));
		if (!in_array($user_lvl, ['super admin', 'superadmin', 'admin']) && $admin_user != 'diseminasi') {
			$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Akses ditolak! Menu Master Tim hanya dapat diakses oleh Admin dan Super Admin.</div>");
			return redirect()->to('admin');
		}

		$mau_ke = $this->uri->segment(3);
		$idu = $this->uri->segment(4);

		// AKSI 1: TAMBAH TIM BARU
		if ($mau_ke == "act_add_tim") {
			$nama_tim = trim((string)$this->input->post('nama_tim'));
			$kode_tim = strtolower(trim(preg_replace('/\s+/', '', (string)$this->input->post('kode_tim'))));

			if (empty($nama_tim) || empty($kode_tim)) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Nama Tim dan Kode Tim tidak boleh kosong!</div>");
				return redirect()->to('admin/master_tim');
			}

			if (!preg_match('/^[a-z0-9._-]{2,50}$/', $kode_tim)) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Kode Tim hanya boleh huruf kecil, angka, titik, strip, atau underscore (2-50 karakter).</div>");
				return redirect()->to('admin/master_tim');
			}

			// Cek apakah kode tim sudah ada di m_tim
			$cek = $this->db->query("SELECT id FROM m_tim WHERE kode_tim = ?", [$kode_tim])->getNumRows();
			if ($cek > 0) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Kode Tim '<strong>" . esc($kode_tim) . "</strong>' sudah digunakan! Gunakan kode lain.</div>");
				return redirect()->to('admin/master_tim');
			}

			$this->db->query("INSERT INTO m_tim (kode_tim, nama_tim) VALUES (?, ?)", [
				$kode_tim,
				$nama_tim
			]);
			ActivityLogService::record('master', 'Tambah Tim', "Menambahkan Master Tim {$nama_tim} ({$kode_tim})", [
				'target_type' => 'tim',
				'target_id'   => $kode_tim,
			]);

			$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Tim baru <strong>" . esc($nama_tim) . "</strong> (" . esc($kode_tim) . ") berhasil ditambahkan.</div>");
			return redirect()->to('admin/master_tim');
		}

		// AKSI 2: HAPUS TIM
		else if ($mau_ke == "act_del_tim") {
			$id_tim = (int)$idu;
			$tim_row = $this->db->query("SELECT id, kode_tim, nama_tim FROM m_tim WHERE id = ?", [$id_tim])->getRow();

			if (!$tim_row) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Data Tim tidak ditemukan!</div>");
				return redirect()->to('admin/master_tim');
			}

			// Validasi Keamanan: Cek apakah tim masih membina OPD di m_unitkerja
			$count_opd = (int)($this->db->query("SELECT COUNT(*) as c FROM m_unitkerja WHERE user_wali = ?", [$tim_row->kode_tim])->getRow()->c ?? 0);
			if ($count_opd > 0) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Gagal menghapus! Tim <strong>" . esc($tim_row->nama_tim) . "</strong> masih memiliki <strong>{$count_opd} OPD Binaan</strong>. Pindahkan penugasan OPD terlebih dahulu sebelum menghapus tim.</div>");
				return redirect()->to('admin/master_tim');
			}

			// Hapus keanggotaan di t_tim_anggota
			$this->db->query("DELETE FROM t_tim_anggota WHERE kode_tim = ?", [$tim_row->kode_tim]);
			// Hapus entitas tim di m_tim (akun lama di t_admin tetap dipertahankan)
			$this->db->query("DELETE FROM m_tim WHERE id = ?", [$id_tim]);
			ActivityLogService::record('master', 'Hapus Tim', "Menghapus Master Tim {$tim_row->nama_tim} ({$tim_row->kode_tim})", [
				'status'      => 'warning',
				'target_type' => 'tim',
				'target_id'   => (string)$tim_row->kode_tim,
			]);

			$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Tim <strong>" . esc($tim_row->nama_tim) . "</strong> berhasil dihapus.</div>");
			return redirect()->to('admin/master_tim');
		}

		// AKSI 3: TAMBAH ANGGOTA KE TIM
		else if ($mau_ke == "act_add_anggota") {
			$kode_tim = trim((string)$this->input->post('kode_tim'));
			$id_admin = (int)$this->input->post('id_admin');

			if (empty($kode_tim) || empty($id_admin)) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Pilih tim dan pegawai dengan benar!</div>");
				return redirect()->to('admin/master_tim');
			}

			// Validasi ketat: Hanya user dengan level LO yang dapat ditambahkan ke tim
			$pegawai = $this->db->query("SELECT id, nama, level FROM t_admin WHERE id = ?", [$id_admin])->getRow();
			if (!$pegawai || strtolower(trim((string)$pegawai->level)) !== 'lo') {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Gagal! Hanya pegawai dengan peran <strong>LO</strong> yang dapat ditambahkan ke dalam tim. Akun Administrator tidak dapat dimasukkan ke tim.</div>");
				return redirect()->to('admin/master_tim');
			}

			// Validasi Opsi B (Strict): 1 Personil LO hanya boleh bertugas di 1 tim
			$cek_existing = $this->db->query("SELECT ta.kode_tim, u.nama, t.nama_tim as nama_tim 
				FROM t_tim_anggota ta 
				JOIN t_admin u ON ta.id_admin = u.id 
				LEFT JOIN m_tim t ON ta.kode_tim = t.kode_tim 
				WHERE ta.id_admin = ?", [$id_admin])->getRow();

			if ($cek_existing) {
				$nama_tim_asal = !empty($cek_existing->nama_tim) ? $cek_existing->nama_tim : strtoupper($cek_existing->kode_tim);
				if ($cek_existing->kode_tim == $kode_tim) {
					$this->session->setFlashdata("k", "<div class=\"alert alert-warning\" id=\"alert\"><strong>" . esc($cek_existing->nama) . "</strong> sudah menjadi anggota tim ini!</div>");
				} else {
					$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Gagal! <strong>" . esc($cek_existing->nama) . "</strong> sudah terdaftar di <strong>" . esc($nama_tim_asal) . "</strong>. Sesuai aturan, 1 LO hanya dapat bertugas di 1 tim. Silakan keluarkan dari tim sebelumnya terlebih dahulu jika ingin memindahkannya.</div>");
				}
				return redirect()->to('admin/master_tim');
			}

			$this->db->query("INSERT INTO t_tim_anggota (kode_tim, id_admin) VALUES (?, ?)", [$kode_tim, $id_admin]);
			$pegawai_nama = $this->db->query("SELECT nama FROM t_admin WHERE id = ?", [$id_admin])->getRow()->nama ?? 'Pegawai';
			ActivityLogService::record('master', 'Tambah Anggota Tim', "Menambahkan {$pegawai_nama} ke tim {$kode_tim}", [
				'target_type' => 'tim',
				'target_id'   => $kode_tim,
				'metadata'    => ['Pegawai' => (string)$pegawai_nama, 'Kode Tim' => $kode_tim],
			]);

			$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\"><strong>" . esc($pegawai_nama) . "</strong> berhasil ditambahkan ke tim <strong>" . esc($kode_tim) . "</strong>.</div>");
			return redirect()->to('admin/master_tim');
		}

		// AKSI 4: KELUARKAN / HAPUS ANGGOTA DARI TIM
		else if ($mau_ke == "act_del_anggota") {
			$rel_id = (int)$idu;
			$rel_row = $this->db->query("SELECT ta.id, ta.kode_tim, u.nama FROM t_tim_anggota ta JOIN t_admin u ON ta.id_admin = u.id WHERE ta.id = ?", [$rel_id])->getRow();

			if ($rel_row) {
				$this->db->query("DELETE FROM t_tim_anggota WHERE id = ?", [$rel_id]);
				ActivityLogService::record('master', 'Hapus Anggota Tim', "Mengeluarkan {$rel_row->nama} dari tim {$rel_row->kode_tim}", [
					'status'      => 'warning',
					'target_type' => 'tim',
					'target_id'   => (string)$rel_row->kode_tim,
				]);
				$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\"><strong>" . esc($rel_row->nama) . "</strong> berhasil dikeluarkan dari " . esc($rel_row->kode_tim) . ". Akun pegawai tetap aman.</div>");
			} else {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Data anggota tidak ditemukan!</div>");
			}
			return redirect()->to('admin/master_tim');
		}

		// TAMPILAN UTAMA: MASTER TIM (OPSI B: TAB ANGGOTA & OPD BINAAN)
		else {
			// 1. Ambil seluruh Tim terdaftar di tabel khusus m_tim
			$teams_raw = $this->db->query("SELECT id, kode_tim, nama_tim FROM m_tim ORDER BY id ASC")->getResult();

			$teams_data = [];
			$total_anggota_count = 0;
			$total_opd_count = 0;

			$membersByTim = [];
			$opdsByTim    = [];
			$kodeTimList  = array_values(array_filter(array_map(fn($r) => $r->kode_tim, $teams_raw)));

			if (!empty($kodeTimList)) {
				$placeholders = implode(',', array_fill(0, count($kodeTimList), '?'));

				$allMembers = $this->db->query("SELECT ta.kode_tim, ta.id as rel_id, ta.created_at, u.id as admin_id, u.nama, u.nip, u.username, u.email 
					FROM t_tim_anggota ta 
					JOIN t_admin u ON ta.id_admin = u.id 
					WHERE ta.kode_tim IN ($placeholders) 
					ORDER BY u.nama ASC", $kodeTimList)->getResult();
				foreach ($allMembers as $m) {
					$membersByTim[$m->kode_tim][] = $m;
				}

				$allOpds = $this->db->query("SELECT user_wali, id_unitkerja, unitkerja_ind, unitkerja_en, user_spv 
					FROM m_unitkerja 
					WHERE user_wali IN ($placeholders) 
					ORDER BY unitkerja_ind ASC", $kodeTimList)->getResult();
				foreach ($allOpds as $o) {
					$opdsByTim[$o->user_wali][] = $o;
				}
			}

			foreach ($teams_raw as $t) {
				$members = $membersByTim[$t->kode_tim] ?? [];
				$opds    = $opdsByTim[$t->kode_tim] ?? [];

				$total_anggota_count += count($members);
				$total_opd_count += count($opds);
				$spv_arr = array_unique(array_filter(array_map(function($o) {
					return (!empty($o->user_spv) && $o->user_spv !== '-') ? strtoupper($o->user_spv) : null;
				}, $opds)));
				$spv_text = !empty($spv_arr) ? implode(', ', $spv_arr) : '-';

				$teams_data[] = (object)[
					'id'        => $t->id,
					'kode_tim'  => $t->kode_tim,
					'nama'      => $t->nama_tim,
					'members'   => $members,
					'opds'      => $opds,
					'spv'       => $spv_text,
				];
			}

			// 2. Ambil staf BPS yang berstatus LO saja, serta status penugasan timnya
			$staff_bps = $this->db->query("SELECT u.id, u.nama, u.nip, u.username, u.level, ta.kode_tim as assigned_tim, t.nama_tim as assigned_tim_nama 
				FROM t_admin u 
				LEFT JOIN t_tim_anggota ta ON u.id = ta.id_admin 
				LEFT JOIN m_tim t ON ta.kode_tim = t.kode_tim 
				WHERE u.id_unitkerja = 'bps' 
				  AND LOWER(u.level) = 'lo' 
				  AND u.username NOT IN (SELECT kode_tim FROM m_tim)
				  AND NOT (u.username LIKE 'tim%' OR u.nama LIKE 'Tim %') 
				ORDER BY (ta.kode_tim IS NOT NULL) ASC, u.nama ASC")->getResult();

			$a['teams']         = $teams_data;
			$a['staff_bps']     = $staff_bps;
			$a['total_tim']     = count($teams_data);
			$a['total_anggota'] = $total_anggota_count;
			$a['total_opd']     = $total_opd_count;
			$a['page']          = "l_master_tim";

			return view('admin/index', $a);
		}
	}


	private function callApi2($url)
	{
		$token = (string)env('SATUDATA_TOKEN', '');
		if ($token === '') {
			return ['error' => 'MISSING_TOKEN: SATUDATA_TOKEN belum dikonfigurasi di .env'];
		}

		$ch = curl_init($url);
		curl_setopt_array($ch, [
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_TIMEOUT => 18,
			CURLOPT_CONNECTTIMEOUT => 6,
			CURLOPT_SSL_VERIFYPEER => false, // Bypass SSL for local/gov compatibility
			CURLOPT_SSL_VERIFYHOST => 0,     // Bypass Hostname mismatch (penting jika domain backup pakai sertifikat domain utama)
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_ENCODING => "", // Handle GZIP/Deflate
			CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4, // Force IPv4 to avoid slow DNS
			CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
			CURLOPT_HTTPHEADER => [
				'Authorization: Bearer ' . $token,
				'Accept: application/json',
				'Cache-Control: no-cache'
			]
		]);

		$response = curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

		if ($response === false) {
			return ['error' => 'CURL_FAIL: ' . curl_error($ch)];
		}

		if ($httpCode >= 400) {
			return ['error' => "HTTP_ERROR_{$httpCode}: " . substr($response, 0, 200)];
		}

		$json = json_decode($response, true);
		if (json_last_error() !== JSON_ERROR_NONE) {
			return ['error' => 'JSON_PARSE_ERROR: ' . substr($response, 0, 100)];
		}

		return $json;
	}


	/**
	 * Menampilkan tabel data dari Portal Data Jawa Tengah via API
	 * URL: admin/view_portal_tabel?id={id_api}
	 */
	/**
	 * Menampilkan tabel data dari Portal Data Jawa Tengah via API
	 * URL: admin/view_portal_tabel?id={id_api}
	 * Mendukung Multiple ID dipisahkan koma (misal: ?id=uuid1,uuid2)
	 */
	public function view_portal_tabel($seg_id = null)
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}

		$ta = $this->session->get('admin_ta');
		if (empty($ta)) {
			$ta = date('Y');
		}
		$thDda = (int)$ta;
		$thTargetData = $thDda - 1;
		$id_api = $this->request->getGet('id') ?: $this->request->getGet('id_api');
		if (empty($id_api) && !empty($seg_id)) {
			$id_api = $seg_id;
		}
		if (empty($id_api)) {
			$uri = service('uri');
			$seg3 = $uri->getTotalSegments() >= 3 ? $uri->getSegment(3) : null;
			$seg4 = $uri->getTotalSegments() >= 4 ? $uri->getSegment(4) : null;
			$id_api = (!empty($seg3) && $seg3 !== 'view_portal_tabel') ? $seg3 : (!empty($seg4) ? $seg4 : null);
		}
		$rawTableId = $this->request->getGet('table_id');
		if ($rawTableId === null || $rawTableId === '') {
			$rawTableId = $this->request->getGet('id_db');
		}
		if ($rawTableId !== null && $rawTableId !== '' && !ctype_digit((string) $rawTableId)) {
			$this->session->setFlashdata("k", '<div class="alert alert-danger" id="alert">Parameter table_id tidak valid.</div>');
			return redirect()->to('admin/dda');
		}
		$table_id = ($rawTableId !== null && $rawTableId !== '') ? (int) $rawTableId : 0;
		if (empty($id_api)) {
			$a['page'] = "d_amain";
			$this->session->setFlashdata("k", '<div class="alert alert-danger" id="alert">ID Portal Data tidak ditemukan</div>');
			return view('admin/index', $a);
		}

		// Support multiple IDs (comma separated)
		$ids = explode(',', $id_api);

		// Map id_api_new jika ID berupa UUID lama
		$cleaned_ids = [];
		foreach ($ids as $id_val) {
			$id_val = trim($id_val);
			if (empty($id_val)) continue;

			if (!is_numeric($id_val)) {
				$match = null;
				if ($this->db->tableExists('t_tabel_match')) {
					$match = $this->db->table('t_tabel_match')
						->select('id_api_new')
						->where('id_api', $id_val)
						->get()
						->getRowArray();
				}
				$cleaned_ids[] = (!empty($match['id_api_new'])) ? (string)$match['id_api_new'] : $id_val;
			} else {
				$cleaned_ids[] = $id_val;
			}
		}
		if (!empty($cleaned_ids)) {
			$ids = $cleaned_ids;
		}
		$new_ids_str = implode(',', $ids);

		// Redirect jika ada ID UUID lama yang dikonversi
		if ($new_ids_str !== trim($id_api) && !empty($new_ids_str)) {
			$redir = "admin/view_portal_tabel?id=" . $new_ids_str;
			if ($table_id > 0) $redir .= "&table_id=" . $table_id;
			return redirect()->to($redir);
		}

		// Sekarang $ids sudah berisi id_api_new, langsung proses (1x request/ID + cache 10 menit)
		$all_results    = [];
		$api_error_msgs = [];
		$forceRefresh   = ($this->request->getGet('refresh') === '1');
		$cache          = \Config\Services::cache();
		$cacheTtl       = 600;

		foreach ($ids as $id_p) {
			$id_p = trim($id_p);
			if (empty($id_p)) continue;

			// --- CLEANING ID ---
			if (strpos($id_p, '?') !== false) {
				$id_p = explode('?', $id_p)[0];
			}
			if (strpos($id_p, 'data/') !== false) {
				$id_p = explode('data/', $id_p)[1];
			}
			$id_p = trim($id_p, '/ ');
			if (!preg_match('/^[a-zA-Z0-9_-]{1,64}$/', $id_p)) {
				continue;
			}

			$all_rows   = [];
			$meta_info  = null;
			$fromCache  = false;
			$cacheKey   = 'portal_api_' . md5($id_p);
			if ($forceRefresh) {
				// Sinkronkan invalidasi cache publik saat Admin melakukan refresh manual
				$publicCacheKey = 'satudata_api_' . preg_replace('/[^a-zA-Z0-9_]/', '_', $id_p);
				$cache->delete($publicCacheKey);
			}

			$res = !$forceRefresh ? $cache->get($cacheKey) : null;
			if (is_array($res) && !isset($res['error'])) {
				$fromCache = true;
			} else {
				$url = "https://satudata.jatengprov.go.id/api/v1/data/" . rawurlencode($id_p) . "?peruntukan=DDA";
				$res = $this->callApi2($url);
			}

			if ($res && !isset($res['error'])) {
				$rows = [];
				if (isset($res['data']) && is_array($res['data'])) {
					$rows = $res['data'];
				} elseif (is_array($res) && isset($res[0])) {
					$rows = $res;
				}

				if (!empty($rows)) {
					$all_rows  = $rows;
					$meta_info = $res;
					if (!$fromCache) {
						$cache->save($cacheKey, $res, $cacheTtl);
					}
				}
			} elseif (isset($res['error'])) {
				$api_error_msgs[] = "ID [{$id_p}]: " . $res['error'];
			}

			if (!empty($all_rows)) {
				// Auto-sync available years to m_konfigurasi_api if changed or empty
				$extracted_years = [];
				foreach ($all_rows as $row_item) {
					$y = $row_item['tahun_data'] ?? $row_item['tahun'] ?? $row_item['year'] ?? $row_item['periode'] ?? null;
					if (!empty($y) && is_numeric($y) && strlen((string)$y) === 4) {
						$extracted_years[(int)$y] = true;
					}
				}
				if (!empty($extracted_years)) {
					ksort($extracted_years);
					$tahun_str = implode(',', array_keys($extracted_years));
					$this->db->query("
						UPDATE m_konfigurasi_api 
						SET tahun_tersedia = ?, last_sync_at = NOW() 
						WHERE (link_api REGEXP ? OR id_api = ?) AND (tahun_tersedia IS NULL OR tahun_tersedia != ?)
					", [$tahun_str, 'id=' . $id_p . '([^0-9]|$)', $id_p, $tahun_str]);

					// Sinkronkan is_periksa pada t_status_tahunan untuk tahun aktif bila data tahun target tersedia
					if (isset($extracted_years[$thTargetData])) {
						$linkedTables = $this->db->query(
							"SELECT id_tabel FROM m_konfigurasi_api WHERE link_api REGEXP ? OR id_api = ?",
							['id=' . $id_p . '([^0-9]|$)', $id_p]
						)->getResult();
						if (!empty($linkedTables)) {
							$mTdSync = new \App\Models\M_tabeldinamis();
							foreach ($linkedTables as $lt) {
								if (!empty($lt->id_tabel)) {
									$mTdSync->upsertStatusTahunan((int)$lt->id_tabel, $thDda, ['is_periksa' => 1]);
								}
							}
						}
					}
				}

				$dda_info = null;
				if ($table_id > 0 && $this->db->tableExists('t_tahun_tabel')) {
					$dda_info = $this->db->query("
						SELECT t.id, t.no_tabel, t.periode_id, t.periode_en, m.judul_ind, m.judul_en, t.config_tabel, u.unitkerja_ind, u.unitkerja_en
						FROM t_tahun_tabel t JOIN m_list_tabel m ON t.id_tabel = m.id 
						LEFT JOIN m_unitkerja u ON m.id_unitkerja = u.id_unitkerja
						WHERE t.id = ?
						LIMIT 1
					", [$table_id])->getRow();
				}
				if (!$dda_info && $this->db->tableExists('t_tahun_tabel')) {
					$dda_info = $this->db->query("
						SELECT t.id, t.no_tabel, t.periode_id, t.periode_en, m.judul_ind, m.judul_en, t.config_tabel, u.unitkerja_ind, u.unitkerja_en
						FROM t_tahun_tabel t JOIN m_list_tabel m ON t.id_tabel = m.id 
						LEFT JOIN m_unitkerja u ON m.id_unitkerja = u.id_unitkerja
						WHERE t.link_tabel REGEXP ?
						LIMIT 1
					", ['id=' . $id_p . '([^0-9]|$)'])->getRow();
				}
				if (!$dda_info && $this->db->tableExists('m_konfigurasi_api')) {
					if ($table_id > 0) {
						$dda_info = $this->db->query("
							SELECT m.id, m.no_tabel, COALESCE(ka.tahun_tersedia, '') as periode_id, '' as periode_en, m.judul_ind, m.judul_en, ka.config_tabel, u.unitkerja_ind, u.unitkerja_en
							FROM m_list_tabel m 
							LEFT JOIN m_konfigurasi_api ka ON ka.id_tabel = m.id
							LEFT JOIN m_unitkerja u ON m.id_unitkerja = u.id_unitkerja
							WHERE m.id = ?
							LIMIT 1
						", [$table_id])->getRow();
					}
					if (!$dda_info) {
						$dda_info = $this->db->query("
							SELECT m.id, m.no_tabel, COALESCE(ka.tahun_tersedia, '') as periode_id, '' as periode_en, m.judul_ind, m.judul_en, ka.config_tabel, u.unitkerja_ind, u.unitkerja_en
							FROM m_list_tabel m 
							LEFT JOIN m_konfigurasi_api ka ON ka.id_tabel = m.id
							LEFT JOIN m_unitkerja u ON m.id_unitkerja = u.id_unitkerja
							WHERE ka.link_api REGEXP ? OR ka.id_api = ?
							LIMIT 1
						", ['id=' . $id_p . '([^0-9]|$)', $id_p])->getRow();
					}
				}

				$final_res = $meta_info;
				$final_res['data']           = $all_rows;
				$final_res['res_id']         = $dda_info->id ?? 0;
				$final_res['no_tabel']       = $dda_info->no_tabel ?? '';
				$years_portal = !empty($extracted_years)
					? array_keys($extracted_years)
					: array_filter(array_map('trim', explode(',', $dda_info->periode_id ?? '')));

				$title_ind_base = $dda_info->judul_ind ?? '';
				$title_en_base  = !empty($dda_info->judul_en) ? $dda_info->judul_en : $title_ind_base;

				if (function_exists('formatDynamicTableTitle') && !empty($years_portal)) {
					$final_res['dda_title']    = formatDynamicTableTitle($title_ind_base, $years_portal, 'id');
					$final_res['dda_title_en'] = formatDynamicTableTitle($title_en_base, $years_portal, 'en');
				} else {
					$final_res['dda_title']    = format_judul_tabel($title_ind_base, $dda_info->periode_id ?? '', 'id');
					$final_res['dda_title_en'] = format_judul_tabel($title_en_base, !empty($dda_info->periode_en) ? $dda_info->periode_en : ($dda_info->periode_id ?? ''), 'en');
				}

				$final_res['base_title_ind'] = $title_ind_base;
				$final_res['base_title_en']  = $title_en_base;
				$final_res['config_tabel']   = $dda_info->config_tabel ?? null;
				$final_res['unitkerja_ind']  = $dda_info->unitkerja_ind ?? '-';
				$final_res['unitkerja_en']   = $dda_info->unitkerja_en ?? '-';
				$final_res['id_api']         = $id_p;

				$all_results[] = $final_res;
			}
		}

		$a['api_results']    = $all_results;
		$a['api_errors']     = $api_error_msgs;
		$a['id_api']         = $id_api;
		$a['table_id']       = $table_id ?? null;
		$a['ta']             = $thDda;
		$a['th_target_data'] = $thTargetData;
		$a['page']           = "v_portal_tabel";

		return view('admin/index', $a);
	}

	/**
	 * Fitur Bulk Update Link Portal dari file CSV mapping
	 * Format CSV (semicolon): Judul;ID_Portal1,ID_Portal2
	 */

	/**
	 * Download Template untuk Bulk Portal Update (Format CSV untuk Excel)
	 */
	public function download_xlsx_template()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}
		if (!can('master_tabel')) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">Akses ditolak!</div>');
			return redirect()->to('admin');
		}

		$filename = "template_bulk_portal.csv";

		// Add BOM for Excel UTF-8 support
		$csv  = "\xEF\xBB\xBF";
		$csv .= "No Tabel / Judul / ID DDA;ID_Portal_Data\n";
		$csv .= "1.1.1;0f918215-695c-4167-9e09-9d79e01f918d\n";
		$csv .= "Contoh Nama Judul Tabel;uuid-data-1,uuid-data-2,uuid-data-3\n";

		return $this->response->setBody($csv)
			->setHeader('Content-Type', 'text/csv')
			->setHeader('Content-Disposition', 'attachment; filename=' . $filename);
	}

	/**
	 * Preview Bulk Portal Update dari File CSV (Separator Titik Koma atau Koma)
	/**
	 * Redirect akses langsung preview_bulk_portal ke Master Tabel (kini ditangani via modal).
	 */
	public function preview_bulk_portal()
	{
		return redirect()->to('admin/master_tabel');
	}

	/**
	 * AJAX: Parse CSV mapping Portal Data & kembalikan daftar preview untuk modal Bulk Portal.
	 */
	public function ajax_preview_bulk_portal()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Sesi login berakhir.']);
		}
		if (!can('master_tabel')) {
			return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Akses ditolak.']);
		}

		$ta_input = trim((string) ($this->request->getPost('tahun') ?? ''));
		$ta       = !empty($ta_input) ? $ta_input : ($this->session->get('admin_ta') ?: date('Y'));

		$file = $this->request->getFile('file_mapping');
		if (!$file || !$file->isValid()) {
			return $this->response->setStatusCode(400)->setJSON([
				'status'     => 'error',
				'message'    => 'File tidak valid atau belum dipilih.',
				'csrf_token' => csrf_token(),
				'csrf_hash'  => csrf_hash(),
			]);
		}

		$uploadErr = $this->validateUploadedAsset(
			$file,
			['csv', 'txt'],
			['text/csv', 'text/plain', 'application/csv', 'application/vnd.ms-excel', 'application/octet-stream'],
			5 * 1024 * 1024
		);
		if ($uploadErr !== null) {
			return $this->response->setStatusCode(400)->setJSON([
				'status'     => 'error',
				'message'    => $uploadErr,
				'csrf_token' => csrf_token(),
				'csrf_hash'  => csrf_hash(),
			]);
		}

		$handle = fopen($file->getTempName(), "r");
		if (!$handle) {
			return $this->response->setStatusCode(400)->setJSON([
				'status'     => 'error',
				'message'    => 'Gagal membuka file CSV.',
				'csrf_token' => csrf_token(),
				'csrf_hash'  => csrf_hash(),
			]);
		}

		$first_line = fgets($handle);
		$delimiter  = (substr_count((string) $first_line, ';') >= substr_count((string) $first_line, ',')) ? ';' : ',';
		rewind($handle);
		fgetcsv($handle, 2000, $delimiter);

		$list_data = [];
		$hasMissing = false;
		while (($row = fgetcsv($handle, 2000, $delimiter)) !== FALSE) {
			$input_key = trim((string) ($row[0] ?? ''));
			$ids       = trim((string) ($row[1] ?? ''));
			if ($input_key === '') {
				continue;
			}

			$check = $this->db->query("
				SELECT m.id, m.judul_ind, m.no_tabel
				FROM m_list_tabel m
				WHERE m.is_active = 1 AND (m.id = ? OR TRIM(m.no_tabel) = TRIM(?) OR LOWER(TRIM(m.judul_ind)) = LOWER(TRIM(?)))
				ORDER BY (m.id = ?) DESC, (TRIM(m.no_tabel) = TRIM(?)) DESC, m.id ASC
				LIMIT 1
			", [$input_key, $input_key, $input_key, $input_key, $input_key])->getRow();

			if (!$check) {
				$hasMissing = true;
			}

			$list_data[] = [
				'input_key' => $input_key,
				'judul'     => $check ? (string) $check->judul_ind : $input_key,
				'no_tabel'  => $check ? (string) ($check->no_tabel ?? '') : '',
				'id_tabel'  => $check ? (int) $check->id : null,
				'ids'       => $ids,
				'exists'    => (bool) $check,
			];
		}
		fclose($handle);

		if (empty($list_data)) {
			return $this->response->setStatusCode(422)->setJSON([
				'status'     => 'error',
				'message'    => 'Tidak ada baris data yang ditemukan di file CSV.',
				'csrf_token' => csrf_token(),
				'csrf_hash'  => csrf_hash(),
			]);
		}

		$all_tables = [];
		if ($hasMissing) {
			$all_tables = $this->db->query("
				SELECT m.id, m.no_tabel, m.judul_ind
				FROM m_list_tabel m
				WHERE m.is_active = 1
				ORDER BY CAST(SUBSTRING_INDEX(m.no_tabel, '.', 1) AS UNSIGNED) ASC,
				         CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(CONCAT(m.no_tabel,'.0'), '.', 2), '.', -1) AS UNSIGNED) ASC,
				         CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(CONCAT(m.no_tabel,'.0.0'), '.', 3), '.', -1) AS UNSIGNED) ASC,
				         m.judul_ind ASC
			")->getResultArray();
		}

		return $this->response->setJSON([
			'status'     => 'ok',
			'ta'         => $ta,
			'rows'       => $list_data,
			'all_tables' => $all_tables,
			'csrf_token' => csrf_token(),
			'csrf_hash'  => csrf_hash(),
		]);
	}

	/**
	 * Simpan hasil Bulk Update setelah dikonfirmasi dari Preview
	 */
	public function bulk_portal_save()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}
		if (!can('master_tabel')) {
			return redirect()->to('admin')->with('k', '<div class="alert alert-danger">Akses ditolak!</div>');
		}

		$selected_indices = $this->request->getPost('id_selected'); // Ini array index (0, 1, 2...)
		$id_tabels        = $this->request->getPost('id_tabel_final'); // Array [index => id_tabel]
		$portal_ids_list  = $this->request->getPost('portal_ids'); // Array [index => portal_ids]

		if (empty($selected_indices)) {
			return redirect()->to('admin/master_tabel')->with('k', '<div class="alert alert-danger">Tidak ada data yang dipilih untuk diupdate.</div>');
		}

		$ta = (int)($this->session->get('admin_ta') ?: date('Y'));
		$mTabelDinamis = new \App\Models\M_tabeldinamis();
		$count = 0;

		foreach ($selected_indices as $index) {
			$id_tabel   = (int)($id_tabels[$index] ?? 0);
			$raw_portal = trim((string)($portal_ids_list[$index] ?? ''));

			if (empty($id_tabel) || empty($raw_portal)) continue;

			// Bersihkan portal ID jika user memasukkan link lengkap atau ada spasi/kutip
			if (preg_match('/view_portal_tabel\?id=([^&]+)/i', $raw_portal, $match)) {
				$clean_ids = trim($match[1]);
			} else {
				$clean_ids = trim($raw_portal, " \t\n\r\0\x0B/\"'");
			}

			if (empty($clean_ids)) continue;

			$new_link = "index.php/admin/view_portal_tabel?id=" . $clean_ids;

			$existKa = $this->db->table('m_konfigurasi_api')->where('id_tabel', $id_tabel)->get()->getRow();
			if ($existKa) {
				$this->db->table('m_konfigurasi_api')->where('id', $existKa->id)->update([
					'id_api'     => $clean_ids,
					'link_api'   => $new_link,
					'updated_at' => date('Y-m-d H:i:s'),
				]);
			} else {
				$this->db->table('m_konfigurasi_api')->insert([
					'id_tabel'   => $id_tabel,
					'id_api'     => $clean_ids,
					'link_api'   => $new_link,
					'created_at' => date('Y-m-d H:i:s'),
					'updated_at' => date('Y-m-d H:i:s'),
				]);
			}

			$thDataStr = (string)($ta - 1);
			$tahunTersedia = (string)($existKa->tahun_tersedia ?? '');
			$hasYear = ($tahunTersedia !== '' && (in_array($thDataStr, array_map('trim', explode(',', $tahunTersedia)), true) || strpos($tahunTersedia, $thDataStr) !== false));
			$mTabelDinamis->upsertStatusTahunan($id_tabel, $ta, ['is_periksa' => $hasYear ? 1 : 0]);
			$count++;
		}

		return redirect()->to('admin/master_tabel')->with('k', '<div class="alert alert-success">Berhasil memperbarui ' . $count . ' tabel ke Portal Data.</div>');
	}

	public function simpan_config_tabel()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized'])->setStatusCode(401);
		}
		if (in_array(\App\Libraries\RbacService::resolveRole(), ['walidata_opd', 'walidata_vertikal'], true)) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Akses ditolak! Walidata tidak berwenang mengubah konfigurasi tabel.'])->setStatusCode(403);
		}

		if ($this->request->isAJAX()) {
			$id = (int)$this->request->getPost('id');
			$config = $this->request->getPost('config');

			if (!$id || !$config) {
				return $this->response->setJSON(['status' => 'error', 'message' => 'Data tidak lengkap']);
			}

			$tabelRow = null;
			if ($this->db->tableExists('m_list_tabel')) {
				$tabelRow = $this->db->table('m_list_tabel')->where('id', $id)->get()->getRow();
			}
			if (!$tabelRow && $this->db->tableExists('t_tahun_tabel')) {
				$tt = $this->db->table('t_tahun_tabel')->where('id', $id)->get()->getRow();
				if ($tt && !empty($tt->id_tabel)) {
					$tabelRow = $this->db->table('m_list_tabel')->where('id', $tt->id_tabel)->get()->getRow();
				}
			}
			if ($tabelRow && method_exists($this, 'canManageTable') && !$this->canManageTable($tabelRow)) {
				return $this->response->setJSON(['status' => 'error', 'message' => 'Akses ditolak'])->setStatusCode(403);
			}

			// Simpan ke m_konfigurasi_api jika tabel ada
			if ($this->db->tableExists('m_konfigurasi_api')) {
				$existKa = $this->db->table('m_konfigurasi_api')->where('id_tabel', $id)->get()->getRow();
				if ($existKa) {
					$this->db->table('m_konfigurasi_api')->where('id', $existKa->id)->update([
						'config_tabel' => $config,
						'updated_at'   => date('Y-m-d H:i:s'),
					]);
				} else {
					$this->db->table('m_konfigurasi_api')->insert([
						'id_tabel'     => $id,
						'config_tabel' => $config,
						'created_at'   => date('Y-m-d H:i:s'),
						'updated_at'   => date('Y-m-d H:i:s'),
					]);
				}
			}

			// Simpan ke t_tahun_tabel jika tabel ada
			if ($this->db->tableExists('t_tahun_tabel')) {
				$this->db->table('t_tahun_tabel')->where('id', $id)->update(['config_tabel' => $config]);
			}

			// Dapatkan nomor tabel dan tahun aktif
			$ta = (string)($this->session->get('admin_ta') ?: '2026');
			$no_tabel = '';

			if ($this->db->tableExists('t_tahun_tabel')) {
				$ttRow = $this->db->table('t_tahun_tabel')->select('id_tabel, tahun, no_tabel')->where('id', $id)->get()->getRowArray();
				if ($ttRow) {
					if (!empty($ttRow['tahun'])) $ta = (string)$ttRow['tahun'];
					if (!empty($ttRow['no_tabel'])) $no_tabel = (string)$ttRow['no_tabel'];
					if ($this->db->tableExists('m_konfigurasi_api') && !empty($ttRow['id_tabel'])) {
						$this->db->table('m_konfigurasi_api')->where('id_tabel', $ttRow['id_tabel'])->update(['config_tabel' => $config]);
					}
				}
			} elseif ($this->db->tableExists('m_list_tabel')) {
				$mRow = $this->db->table('m_list_tabel')->select('no_tabel')->where('id', $id)->get()->getRowArray();
				if ($mRow && !empty($mRow['no_tabel'])) {
					$no_tabel = (string)$mRow['no_tabel'];
				}
			}

			// Sinkronkan ke dda_db_{ta}.json jika ada
			$uploadPath = WRITEPATH . 'uploads/';
			$dbJson = $uploadPath . "dda_db_{$ta}.json";
			if (file_exists($dbJson)) {
				$dbList = json_decode(@file_get_contents($dbJson), true);
				if (is_array($dbList)) {
					$changed = false;
					foreach ($dbList as &$row) {
						if ((int)($row['id_db'] ?? 0) === (int)$id) {
							$row['config_tabel'] = $config;
							$row['has_config'] = 1;
							$changed = true;
							break;
						}
					}
					unset($row);
					if ($changed) {
						@file_put_contents($dbJson, json_encode($dbList, JSON_UNESCAPED_UNICODE));
					}
				}
			}

			// Sinkronkan juga ke dda_matched_{ta}.json has_config
			$matchedJson = $uploadPath . "dda_matched_{$ta}.json";
			if (file_exists($matchedJson)) {
				$matchedData = json_decode(@file_get_contents($matchedJson), true);
				if (is_array($matchedData)) {
					$listKey = isset($matchedData['matched_in_pdf']) ? 'matched_in_pdf' : 'matched_tables';
					if (isset($matchedData[$listKey]) && is_array($matchedData[$listKey])) {
						$mChanged = false;
						foreach ($matchedData[$listKey] as &$mRow) {
							if ((int)($mRow['id_db'] ?? 0) === (int)$id) {
								$mRow['has_config'] = 1;
								$mRow['config_tabel'] = $config;
								$mChanged = true;
								break;
							}
						}
						unset($mRow);
						if ($mChanged) {
							@file_put_contents($matchedJson, json_encode($matchedData, JSON_UNESCAPED_UNICODE));
						}
					}
				}
			}

			// Invalidate state cache untuk tabel ini agar bisa divalidasi ulang dengan config terbaru
			$stateJson = $uploadPath . "dda_state_{$ta}.json";
			if (file_exists($stateJson) && !empty($no_tabel)) {
				$stateData = json_decode(@file_get_contents($stateJson), true);
				if (is_array($stateData) && isset($stateData[$no_tabel])) {
					unset($stateData[$no_tabel]);
					@file_put_contents($stateJson, json_encode($stateData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
				}
			}

			return $this->response->setJSON(['status' => 'success', 'message' => 'Konfigurasi berhasil disimpan']);
		}
		return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'Invalid request']);
	}



	// =========================================================================
	// FUNGSI RESET / KOSONGKAN TABEL PADA TAHUN TERTENTU
	// Menghapus data status dan nilai pada tahun target tanpa menghapus kamus master m_list_tabel & dimensi
	// =========================================================================
	public function reset_tahun()
	{
		// Cek otentikasi login admin
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}


		// Keamanan tingkat 1: Hak akses dibatasi hanya untuk Super Admin
		$user_lvl = strtolower(trim($this->session->get('admin_level') ?? ''));
		if (!in_array($user_lvl, ['super admin', 'superadmin'])) {
			$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Akses ditolak! Hanya Super Admin yang berhak mengosongkan tabel tahunan.</div>");
			return redirect()->to('admin/master_tabel');
		}

		// Ambil variabel post dari form modal konfirmasi
		$target_tahun = trim($this->input->post('target_tahun') ?? '');
		$confirm_text = trim($this->input->post('confirm_text') ?? '');

		// Validasi target tahun
		if (empty($target_tahun)) {
			$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Tahun target tidak valid!</div>");
			return redirect()->to('admin/master_tabel');
		}

		// Keamanan tingkat 2: Type-to-Confirm (User wajib mengetik kata 'HAPUS <TAHUN>')
		// Mencegah klik tombol hapus yang tidak disengaja
		$expected = "HAPUS " . $target_tahun;
		if (strtoupper($confirm_text) !== strtoupper($expected)) {
			$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Teks konfirmasi tidak cocok! Anda mengetik '{$confirm_text}', seharusnya '{$expected}'. Tindakan dibatalkan demi keamanan data.</div>");
			return redirect()->to('admin/master_tabel');
		}

		// Hitung jumlah data tabel pada status tahunan tersebut
		$count = $this->db->query("SELECT COUNT(*) as c FROM t_status_tahunan WHERE tahun = ?", [$target_tahun])->getRow()->c ?? 0;

		if ($count == 0) {
			$this->session->setFlashdata("k", "<div class=\"alert alert-warning\" id=\"alert\">Tidak ada status tabel yang terdaftar pada Tahun {$target_tahun}.</div>");
			return redirect()->to('admin/master_tabel');
		}

		// Eksekusi pembersihan status operasional tahunan di dalam database transaction
		// Master tabel pada m_list_tabel dan konfigurasi perakitan m_indikator_tabel tetap aman dan tidak terhapus
		$this->db->transStart();

		// 1. Hapus nilai dinamis HANYA untuk tahun data publikasi ini (tahun_data = target_tahun - 1)
		$tahunDataTarget = (int)$target_tahun - 1;
		$this->db->query("DELETE FROM t_nilai_dinamis WHERE tahun_data = ?", [$tahunDataTarget]);

		// 2. Hapus entri data status tabel tahunan untuk tahun tersebut
		$this->db->query("DELETE FROM t_status_tahunan WHERE tahun = ?", [$target_tahun]);

		$this->db->transComplete();

		if ($this->db->transStatus() === false) {
			$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Gagal mengosongkan status tabel pada Tahun {$target_tahun} karena terjadi kesalahan transaksi database.</div>");
		} else {
			// Berikan notifikasi sukses
			$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\"><strong>Berhasil!</strong> Sebanyak {$count} status operasional tabel pada DDA Tahun {$target_tahun} telah berhasil dikosongkan. Kamus tabel master dan konfigurasi matriks tetap utuh.</div>");
		}
		return redirect()->to('admin/master_tabel');
	}

	// =========================================================================
	// FUNGSI RESEQUENCE (PENOMORAN ULANG OTOMATIS)
	// Merapikan urutan nomor tabel pada bab tertentu agar berurutan (misal: 1.1.1, 1.1.2, dst.)
	// =========================================================================
	public function resequence_tabel()
	{
		// Cek otentikasi login admin
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}


		// Keamanan: Hak akses dibatasi hanya untuk Super Admin
		$user_lvl = strtolower(trim($this->session->get('admin_level') ?? ''));
		if (!in_array($user_lvl, ['super admin', 'superadmin'])) {
			$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Akses ditolak! Fitur Rapikan Urutan (Resequence) hanya dapat diakses oleh Super Admin.</div>");
			return redirect()->to('admin/master_tabel');
		}

		// Ambil variabel post: prefix bab dan tahun target
		$prefix = trim((string)($this->input->post('prefix') ?? ''));
		$target_tahun = trim((string)($this->input->post('tahun') ?? ''));
		$tahun = !empty($target_tahun) ? $target_tahun : ($this->session->get("admin_ta") ?: date("Y"));

		// Validasi: prefix tidak boleh kosong
		if (empty($prefix)) {
			$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Awalan Bab tidak boleh kosong!</div>");
			return redirect()->back();
		}

		// Validasi format awalan:
		// 1. Jika mencakup Bab dan Subbab (misal 1.2 atau 4.1): diizinkan langsung
		// 2. Jika hanya Bab (misal 8 atau 11): diizinkan untuk Bab 2-tingkat murni (Bab.Nomor)
		$prefix_clean = trim($prefix, '.');
		if (preg_match('/^\d+(\.\d+)+$/', $prefix_clean)) {
			// Format subbab valid (misal 1.1, 4.2)
			$prefix = $prefix_clean . '.';
		} else if (preg_match('/^\d+$/', $prefix_clean)) {
			// User hanya memasukkan angka Bab (misal 8 atau 11)
			// Cek apakah bab ini merupakan Bab 2-tingkat murni atau 3-tingkat
			$all_bab_tables = $this->db->query(
				"SELECT no_tabel FROM m_list_tabel WHERE is_active = 1 AND no_tabel LIKE ? ORDER BY id ASC",
				[$prefix_clean . '.%']
			)->getResult();

			if (empty($all_bab_tables)) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-warning\" id=\"alert\">Tidak ditemukan tabel berawalan Bab $prefix_clean pada master tabel.</div>");
				return redirect()->back();
			}

			$count_3tier = 0;
			foreach ($all_bab_tables as $tb) {
				if (substr_count(trim((string)$tb->no_tabel), '.') >= 2) {
					$count_3tier++;
				}
			}

			if ($count_3tier > 0) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Bab {$prefix_clean} memiliki subbab (contoh: {$prefix_clean}.1.1). Silakan masukkan awalan hingga subbab (Contoh: {$prefix_clean}.1 atau {$prefix_clean}.2).</div>");
				return redirect()->back();
			}

			$prefix = $prefix_clean . '.';
		} else {
			$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Format Awalan Bab tidak valid! Gunakan angka (Contoh: 1.2 untuk Bab 3-tingkat atau 8/11 untuk Bab 2-tingkat).</div>");
			return redirect()->back();
		}

		// Ambil semua tabel yang memiliki prefix tersebut pada master tabel,
		// diurutkan secara hirarki numerik agar urutan asli tetap terjaga
		$tables = $this->db->query("SELECT id, no_tabel FROM m_list_tabel WHERE is_active = 1 AND no_tabel LIKE ? ORDER BY CAST(SUBSTRING_INDEX(no_tabel, '.', 1) AS UNSIGNED) ASC, CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(CONCAT(no_tabel,'.0'), '.', 2), '.', -1) AS UNSIGNED) ASC, CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(CONCAT(no_tabel,'.0.0'), '.', 3), '.', -1) AS UNSIGNED) ASC, CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(CONCAT(no_tabel,'.0.0.0'), '.', 4), '.', -1) AS UNSIGNED) ASC, id ASC", [$prefix . '%'])->getResult();
		
		if (empty($tables)) {
			$this->session->setFlashdata("k", "<div class=\"alert alert-warning\" id=\"alert\">Tidak ditemukan tabel berawalan $prefix pada master tabel.</div>");
			return redirect()->back();
		}

		$updates = 0;
		$current_num = 1;
		$last_orig_no  = null;

		// Looping untuk memperbarui nomor tabel secara berurutan di dalam transaksi database
		$this->db->transStart();
		foreach ($tables as $t) {
			$curr_orig_no = trim((string)$t->no_tabel);

			// Jika tabel kolaborasi (memiliki nomor tabel asli yang sama persis),
			// pertahankan status nomor kembar dengan nomor yang sama seperti baris sebelumnya
			$is_twin = ($last_orig_no !== null && $curr_orig_no === $last_orig_no);

			if ($is_twin) {
				$new_no = $prefix . ($current_num - 1);
			} else {
				// Jika tabel independen/baru, gunakan nomor urut berikutnya
				$new_no = $prefix . $current_num;
				$current_num++;
			}
			
			// Update nomor tabel jika berbeda dengan nomor sebelumnya
			if ($curr_orig_no !== $new_no) {
				$this->db->query("UPDATE m_list_tabel SET no_tabel = ? WHERE id = ?", [$new_no, $t->id]);
				$this->db->query("UPDATE m_indikator_tabel SET no_tabel = ? WHERE id_tabel = ?", [$new_no, $t->id]);
				$updates++;
			}
			$last_orig_no = $curr_orig_no;
		}
		$this->db->transComplete();

		if ($this->db->transStatus() === false) {
			$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Gagal merapikan urutan tabel karena terjadi kesalahan transaksi database.</div>");
		} else {
			$prefix_msg = rtrim($prefix, '.');
			$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Berhasil merapikan urutan (Resequence) pada $updates tabel untuk bab $prefix_msg di Master Tabel.</div>");
		}
		return redirect()->to('admin/master_tabel');
	}

	// =========================================================================
	// MODUL DATA VERIFIER AI (MATCHING & AUDIT PDF DDA)
	// =========================================================================

	/**
	 * Mendeteksi binary Python yang valid secara lintas-OS (Windows: python, Linux: python3/python)
	 */
	private function getPythonBin(): string
	{
		$custom = env('PYTHON_BIN') ?: getenv('PYTHON_BIN');
		if (!empty($custom) && is_string($custom)) {
			return trim($custom);
		}

		if (PHP_OS_FAMILY === 'Windows') {
			return 'python';
		}

		// Cache detection pada request yang sama agar tidak exec berulang
		static $detected = null;
		if ($detected !== null) {
			return $detected;
		}

		if (function_exists('shell_exec')) {
			$whichPy3 = @shell_exec('which python3 2>/dev/null');
			if (!empty(trim((string)$whichPy3))) {
				$detected = 'python3';
				return $detected;
			}
			$whichPy = @shell_exec('which python 2>/dev/null');
			if (!empty(trim((string)$whichPy))) {
				$detected = 'python';
				return $detected;
			}
		}

		$detected = 'python3';
		return $detected;
	}

	/**
	 * Menjalankan background worker Python secara asinkron lintas OS (Windows / Linux)
	 */
	private function runBackgroundPython(string $scriptPath, array $args = [], string $errLog = ''): bool
	{
		$pyBin = $this->getPythonBin();
		$escapedArgs = array_map('escapeshellarg', $args);
		$argsStr = implode(' ', $escapedArgs);
		$scriptEscaped = escapeshellarg($scriptPath);

		if (PHP_OS_FAMILY === 'Windows') {
			$redirectErr = !empty($errLog) ? ' 2>' . escapeshellarg($errLog) : '';
			$cmd = "start \"DDA_Worker\" /B {$pyBin} {$scriptEscaped} {$argsStr} > NUL{$redirectErr}";
			if (function_exists('popen')) {
				$p = @popen($cmd, 'r');
				if ($p) {
					@pclose($p);
					return true;
				}
			}
			if (function_exists('shell_exec')) {
				@shell_exec($cmd);
				return true;
			}
			if (function_exists('exec')) {
				@exec($cmd);
				return true;
			}
		} else {
			// Linux / Unix (aaPanel, Ubuntu, CentOS, Debian, dll)
			$redirectErr = !empty($errLog) ? ' 2>' . escapeshellarg($errLog) : ' 2>&1';
			$cmd = "nohup {$pyBin} {$scriptEscaped} {$argsStr} > /dev/null{$redirectErr} &";
			if (function_exists('exec')) {
				@exec($cmd);
				return true;
			}
			if (function_exists('shell_exec')) {
				@shell_exec($cmd);
				return true;
			}
			if (function_exists('popen')) {
				$p = @popen($cmd, 'r');
				if ($p) {
					@pclose($p);
					return true;
				}
			}
		}
		return false;
	}

	/**
	 * Merakit snapshot tabel DB untuk tahun $ta, lengkap dengan klasifikasi source_type
	 * ('dinamis', 'api', 'spreadsheet') serta matriks 2D dari Tabel Dinamis.
	 */
	private function buildDbTablesForMatching(string $ta): array
	{
		$mDinamis = new \App\Models\M_tabeldinamis();
		$dynamicMap = $mDinamis->exportDynamicTablesForMatching((int)$ta);
		$db_tables = [];

		if ($this->db->tableExists('m_list_tabel')) {
			$query = $this->db->query("
				SELECT 
					m.id as id_db,
					COALESCE(m.no_tabel, '') as nomor_tabel, 
					m.judul_ind as raw_judul, 
					'Tahunan' as periode_id,
					ka.link_api as link_tabel,
					CASE 
					WHEN m.jenis_sumber = 'api_kominfo' THEN 0 
					WHEN m.jenis_sumber = 'dinamis' THEN 1 
					WHEN mi.id IS NOT NULL THEN 1 
					ELSE 0 
				END as is_dynamic,
					ka.config_tabel,
					m.jenis_sumber,
					u.unitkerja_ind,
					u.jenis_instansi
				FROM m_list_tabel m
				LEFT JOIN m_konfigurasi_api ka ON ka.id_tabel = m.id
				LEFT JOIN m_indikator_tabel mi ON mi.id_tabel = m.id
				LEFT JOIN m_unitkerja u ON m.id_unitkerja = u.id_unitkerja
				WHERE m.is_active = 1
				ORDER BY m.id ASC
			");
			$raw_tables = $query->getResultArray();
			foreach ($raw_tables as $r) {
				$idDb = (int)$r['id_db'];
				$formatted_judul = function_exists('format_judul_tabel')
					? format_judul_tabel($r['raw_judul'], $r['periode_id'])
					: $r['raw_judul'];

				$dynInfo = $dynamicMap[$idDb] ?? null;
				$isDyn = ((int)$r['is_dynamic'] === 1 || $dynInfo !== null) ? 1 : 0;
				$linkLower = strtolower(trim($r['link_tabel'] ?? ''));

				if ($isDyn === 1) {
					$sourceType = 'dinamis';
				} elseif (($r['jenis_sumber'] ?? '') === 'api_kominfo' || strpos($linkLower, 'view_portal_tabel') !== false || strpos($linkLower, 'satudata') !== false) {
					$sourceType = 'api';
				} else {
					$sourceType = 'spreadsheet';
				}

				$db_tables[] = [
					'id_db'         => $idDb,
					'id_indikator'  => $dynInfo ? (int)($dynInfo['id_indikator'] ?? 0) : 0,
					'nomor_tabel'   => $r['nomor_tabel'],
					'judul_tabel'   => $formatted_judul,
					'link_tabel'    => $r['link_tabel'],
					'is_dynamic'    => $isDyn,
					'source_type'   => $sourceType,
					'instansi'      => $r['unitkerja_ind'] ?? '',
					'jenis_instansi'=> $r['jenis_instansi'] ?? '',
					'config_tabel'  => $r['config_tabel'] ?? null,
					'dynamic_empty' => $dynInfo ? (bool)$dynInfo['dynamic_empty'] : ($isDyn === 1),
					'dynamic_grid'  => $dynInfo ? ($dynInfo['dynamic_grid'] ?? []) : [],
					'template_grid' => $dynInfo ? ($dynInfo['template_grid'] ?? []) : [],
					'cell_coords'   => $dynInfo ? ($dynInfo['cell_coords'] ?? []) : [],
				];
			}
		}

		foreach ($db_tables as &$row) {
			if (empty(trim($row['nomor_tabel']))) {
				if (preg_match("/(?:Tabel|Table)?\s*(\d+\.\d+(?:\.\d+[a-zA-Z]*)?)/i", $row['judul_tabel'], $matches)) {
					$row['nomor_tabel'] = trim($matches[1]);
				}
			}
		}
		unset($row);

		return $db_tables;
	}

	/**
	 * Hitung signature ringan (< 10ms) dari status konfigurasi Tabel Dinamis & API di database
	 * untuk mendeteksi secara instan apabila ada tabel yang baru dikonfigurasi.
	 */
	private function getDynamicConfigSignature(string $ta): string
	{
		$sigRow = $this->db->query("
			SELECT COUNT(*) as total_dyn,
			       GROUP_CONCAT(m.id ORDER BY m.id SEPARATOR ',') as dyn_ids,
			       (SELECT COUNT(*) FROM m_indikator_tabel) as ind_cnt,
			       (SELECT MAX(updated_at) FROM m_indikator_tabel) as ind_max_upd,
			       (SELECT COUNT(*) FROM t_nilai_dinamis) as nilai_cnt,
			       (SELECT MAX(updated_at) FROM t_nilai_dinamis) as nilai_max_upd,
			       (SELECT MAX(created_at) FROM t_nilai_dinamis) as nilai_max_crd
			FROM m_list_tabel m
			JOIN m_indikator_tabel i ON i.id_tabel = m.id
			WHERE m.is_active = 1
		")->getRowArray();

		$stSig = '';
		if ($this->db->tableExists('t_status_tahunan')) {
			$stRow = $this->db->query("
				SELECT COUNT(*) as cnt,
				       SUM(CASE WHEN is_periksa = 1 OR is_confirm != '0' OR is_publish = 1 THEN 1 ELSE 0 END) as ver_cnt,
				       MAX(updated_at) as max_upd
				FROM t_status_tahunan
				WHERE tahun = ?
			", [(int)$ta])->getRowArray();
			$stSig = json_encode($stRow);
		}

		$kaSig = '';
		if ($this->db->tableExists('m_konfigurasi_api')) {
			$kaRow = $this->db->query("
				SELECT COUNT(*) as cnt,
				       MAX(updated_at) as max_upd,
				       MD5(GROUP_CONCAT(CONCAT(id_tabel, ':', COALESCE(link_api,''), ':', MD5(COALESCE(config_tabel,''))) ORDER BY id_tabel SEPARATOR '|')) as ka_hash
				FROM m_konfigurasi_api
			")->getRowArray();
			$kaSig = json_encode($kaRow);
		}

		$mlSig = '';
		if ($this->db->tableExists('m_list_tabel')) {
			$mlRow = $this->db->query("
				SELECT COUNT(*) as cnt,
				       MD5(GROUP_CONCAT(CONCAT(id, ':', COALESCE(no_tabel,'')) ORDER BY id SEPARATOR '|')) as ml_hash
				FROM m_list_tabel
				WHERE is_active = 1
			")->getRowArray();
			$mlSig = json_encode($mlRow);
		}

		$codeSig = @filemtime(APPPATH . 'Models/M_tabeldinamis.php') . '_' . @filemtime(APPPATH . 'Controllers/Admin.php');

		return md5(json_encode($sigRow) . '_' . $stSig . '_' . $kaSig . '_' . $mlSig . '_' . $codeSig . '_' . $ta);
	}

	/**
	 * Sinkronisasi Delta Real-Time Cepat (< 1 detik) status data Tabel Dinamis dari Cloud MySQL
	 * ke snapshot lokal dda_matched_{ta}.json, dda_db_{ta}.json, dan dda_state_{ta}.json.
	 *
	 * Tanpa re-index PDF (match_pdf.py) yang memakan waktu belasan detik!
	 * Langsung mendeteksi tabel mana saja yang baru diisi nilainya oleh operator/teman di Cloud DB,
	 * memperbarui grid data 2D tabel tersebut, dan mengubah statusnya menjadi 'unverified' agar
	 * siap diverifikasi instan secara parsial.
	 *
	 * @param string $ta Tahun aktif (misal '2026')
	 * @param bool $forceReexport Paksa periksa dan sinkronkan tanpa cek signature
	 * @return array Ringkasan perubahan ['changed_to_filled' => [...], 'changed_to_empty' => [...], 'db_sig' => ...]
	 */
	protected function syncDynamicTablesRealtime(string $ta, bool $forceReexport = false): array
	{
		$uploadPath = WRITEPATH . 'uploads/';
		$matchedJson = $uploadPath . "dda_matched_{$ta}.json";
		$dbJson = $uploadPath . "dda_db_{$ta}.json";
		$stateJson = $uploadPath . "dda_state_{$ta}.json";

		if (!file_exists($matchedJson) || !file_exists($dbJson)) {
			return ['status' => 'error', 'message' => 'File matched atau db JSON belum tersedia', 'changed_to_filled' => []];
		}

		$currentDbSig = $this->getDynamicConfigSignature($ta);
		$masterData = json_decode(@file_get_contents($matchedJson), true);
		if (!is_array($masterData) || (!isset($masterData['matched_in_pdf']) && !isset($masterData['matched_tables']))) {
			return ['status' => 'error', 'message' => 'Format file matched JSON tidak valid', 'changed_to_filled' => []];
		}

		if (!$forceReexport && !empty($masterData['db_sig']) && $masterData['db_sig'] === $currentDbSig) {
			return [
				'status'            => 'success',
				'message'           => 'Data sudah up-to-date dengan Cloud Aiven.',
				'changed_to_filled' => [],
				'changed_to_empty'  => [],
				'db_sig'            => $currentDbSig
			];
		}

		$maxDataYr = ((int)$ta >= 1900 && (int)$ta <= 2100) ? ((int)$ta - 1) : (int)date('Y');
		$sql = "
			SELECT 
				i.id as id_indikator,
				i.id_tabel as id_master,
				m.no_tabel,
				COUNT(n.id) as filled_cnt,
				SUM(CASE WHEN n.tahun_data = ? THEN 1 ELSE 0 END) as filled_target_cnt,
				MAX(CASE WHEN st.id IS NOT NULL AND (st.is_periksa = 1 OR st.is_confirm != '0' OR st.is_publish = 1) THEN 1 ELSE 0 END) as has_status_ta
			FROM m_indikator_tabel i
			JOIN m_list_tabel m ON m.id = i.id_tabel
			LEFT JOIN t_status_tahunan st ON st.id_tabel = m.id AND st.tahun = ?
			LEFT JOIN t_nilai_dinamis n ON n.id_indikator = i.id
				AND (n.tahun_data IS NULL OR n.tahun_data = 0 OR n.tahun_data <= ?)
				AND (
					(n.nilai IS NOT NULL AND n.nilai != '') OR 
					(n.simbol IS NOT NULL AND n.simbol != '')
				)
			WHERE m.is_active = 1
			GROUP BY i.id, i.id_tabel, m.no_tabel
		";
		$rows = $this->db->query($sql, [$maxDataYr, (int)$ta, $maxDataYr])->getResultArray();

		$dbFillById = [];
		foreach ($rows as $r) {
			$idM = (string)($r['id_master'] ?? '');
			$cnt = (int)($r['filled_cnt'] ?? 0);
			$targetCnt = (int)($r['filled_target_cnt'] ?? 0);
			$hasSt = (int)($r['has_status_ta'] ?? 0) === 1;
			// Untuk tahun buku $ta: dianggap terisi jika ada data di tahun N-1 ($maxDataYr) ATAU sudah terverifikasi di t_status_tahunan untuk $ta
			if ($targetCnt > 0 || ($cnt > 0 && $hasSt)) {
				$dbFillById[$idM] = true;
			} elseif (!isset($dbFillById[$idM])) {
				$dbFillById[$idM] = false;
			}
		}

		$mDinamis = new \App\Models\M_tabeldinamis();
		$dynamicMap = $mDinamis->exportDynamicTablesForMatching((int)$ta);
		$metaRows = $this->db->query("
			SELECT m.id as id_db,
			       ka.link_api as link_tabel,
			       ka.config_tabel,
			       m.jenis_sumber,
			       CASE WHEN mi.id IS NOT NULL THEN 1 ELSE 0 END as has_indikator
			FROM m_list_tabel m
			LEFT JOIN m_konfigurasi_api ka ON ka.id_tabel = m.id
			LEFT JOIN m_indikator_tabel mi ON mi.id_tabel = m.id
			WHERE m.is_active = 1
		")->getResultArray();
		$metaById = [];
		foreach ($metaRows as $mr) {
			$metaById[(string)$mr['id_db']] = $mr;
		}

		$dbList = json_decode(@file_get_contents($dbJson), true) ?? [];
		$stateData = file_exists($stateJson) ? (json_decode(@file_get_contents($stateJson), true) ?? []) : [];

		$listKey = isset($masterData['matched_in_pdf']) ? 'matched_in_pdf' : 'matched_tables';
		$changedToFilled = [];
		$changedToEmpty = [];
		$dbUpdated = false;
		$stateUpdated = false;

		$dbIndexMap = [];
		foreach ($dbList as $idx => $dbItem) {
			$idDbStr = (string)($dbItem['id_db'] ?? '');
			if ($idDbStr !== '') {
				$dbIndexMap[$idDbStr] = $idx;
			}
		}

		foreach ($masterData[$listKey] as &$mItem) {
			$tNo = trim((string)($mItem['nomor_tabel'] ?? ''));
			$idDb = (string)($mItem['id_db'] ?? '');
			if ($idDb === '') {
				continue;
			}

			$meta = $metaById[$idDb] ?? null;
			if ($meta && isset($dbIndexMap[$idDb])) {
				$idx = $dbIndexMap[$idDb];
				$freshLink = $meta['link_tabel'] ?? null;
				$freshCfg = $meta['config_tabel'] ?? null;
				$freshLinkLower = strtolower(trim((string)$freshLink));
				$isDynMeta = (($meta['jenis_sumber'] ?? '') === 'dinamis')
					|| ((int)($meta['has_indikator'] ?? 0) === 1 && ($meta['jenis_sumber'] ?? '') !== 'api_kominfo')
					|| isset($dynamicMap[(int)$idDb]);
				$freshSrcType = $isDynMeta ? 'dinamis' : ((($meta['jenis_sumber'] ?? '') === 'api_kominfo' || strpos($freshLinkLower, 'view_portal_tabel') !== false || strpos($freshLinkLower, 'satudata') !== false) ? 'api' : 'spreadsheet');

				if (($dbList[$idx]['link_tabel'] ?? null) !== $freshLink
					|| ($dbList[$idx]['config_tabel'] ?? null) !== $freshCfg
					|| ($dbList[$idx]['source_type'] ?? '') !== $freshSrcType
					|| ($mItem['source_type'] ?? '') !== $freshSrcType
					|| (int)($mItem['is_dynamic'] ?? 0) !== ($isDynMeta ? 1 : 0)) {
					$dbList[$idx]['link_tabel'] = $freshLink;
					$dbList[$idx]['config_tabel'] = $freshCfg;
					$dbList[$idx]['is_dynamic'] = $isDynMeta ? 1 : 0;
					$dbList[$idx]['source_type'] = $freshSrcType;
					$mItem['link_tabel'] = $freshLink;
					$mItem['is_dynamic'] = $isDynMeta ? 1 : 0;
					$mItem['source_type'] = $freshSrcType;
					$dbUpdated = true;
				}
			}

			$isDyn = ($mItem['source_type'] ?? '') === 'dinamis' || ((int)($mItem['is_dynamic'] ?? 0)) === 1;
			if (!$isDyn) {
				continue;
			}

			$currEmpty = !empty($mItem['dynamic_empty']);
			$hasDataInDb = $dbFillById[$idDb] ?? false;
			$dynExport = $dynamicMap[(int)$idDb] ?? null;
			$actualEmpty = $dynExport ? (bool)($dynExport['dynamic_empty'] ?? true) : !$hasDataInDb;
			$freshGrid = $dynExport ? ($dynExport['dynamic_grid'] ?? []) : [];
			$freshTpl = $dynExport ? ($dynExport['template_grid'] ?? []) : [];
			$freshCoords = $dynExport ? ($dynExport['cell_coords'] ?? []) : [];

			$existingGrid = isset($dbIndexMap[$idDb]) ? ($dbList[$dbIndexMap[$idDb]]['dynamic_grid'] ?? []) : [];
			$existingTpl = isset($dbIndexMap[$idDb]) ? ($dbList[$dbIndexMap[$idDb]]['template_grid'] ?? []) : [];
			$gridChanged = ($freshGrid !== $existingGrid) || ($freshTpl !== $existingTpl);

			if ($currEmpty && !$actualEmpty) {
				$mItem['dynamic_empty'] = false;
				$changedToFilled[] = $tNo;

				if ($dynExport && isset($dbIndexMap[$idDb])) {
					$idx = $dbIndexMap[$idDb];
					$dbList[$idx]['dynamic_empty'] = false;
					$dbList[$idx]['dynamic_grid'] = $freshGrid;
					$dbList[$idx]['template_grid'] = $freshTpl;
					$dbList[$idx]['cell_coords'] = $freshCoords;
					$dbUpdated = true;
				}

				if ($tNo !== '') {
					$stateData[$tNo] = [
						'status'      => 'unverified',
						'match_count' => 0,
						'diff_count'  => 0,
						'reason'      => 'Data telah terisi di database, siap diverifikasi.',
						'updated_at'  => date('Y-m-d H:i:s'),
					];
					$stateUpdated = true;
				}
			} elseif (!$currEmpty && $actualEmpty) {
				$mItem['dynamic_empty'] = true;
				$changedToEmpty[] = $tNo;

				if (isset($dbIndexMap[$idDb])) {
					$idx = $dbIndexMap[$idDb];
					$dbList[$idx]['dynamic_empty'] = true;
					$dbList[$idx]['dynamic_grid'] = [];
					if (!empty($freshTpl)) {
						$dbList[$idx]['template_grid'] = $freshTpl;
						$dbList[$idx]['cell_coords'] = $freshCoords;
					}
					$dbUpdated = true;
				}

				if ($tNo !== '') {
					$stateData[$tNo] = [
						'status'      => 'api_empty',
						'match_count' => 0,
						'diff_count'  => 0,
						'reason'      => 'Data nilai Tabel Dinamis belum diisi di database.',
						'updated_at'  => date('Y-m-d H:i:s'),
					];
					$stateUpdated = true;
				}
			} elseif ($gridChanged && isset($dbIndexMap[$idDb])) {
				// Data nilai / simbol / template berubah pada tabel yang tetap terisi -> perbarui snapshot JSON agar Batch Scan selalu memakai data terbaru!
				$idx = $dbIndexMap[$idDb];
				$dbList[$idx]['dynamic_empty'] = $actualEmpty;
				$dbList[$idx]['dynamic_grid'] = $freshGrid;
				$dbList[$idx]['template_grid'] = $freshTpl;
				$dbList[$idx]['cell_coords'] = $freshCoords;
				$dbUpdated = true;

				if ($tNo !== '' && isset($stateData[$tNo])) {
					$stateData[$tNo]['status'] = 'unverified';
					$stateData[$tNo]['updated_at'] = date('Y-m-d H:i:s');
					$stateUpdated = true;
				}
			}
		}
		unset($mItem);

		$masterData['db_sig'] = $currentDbSig;
		$this->writeJsonAtomic($matchedJson, $masterData, JSON_UNESCAPED_UNICODE);

		if ($dbUpdated) {
			$this->writeJsonAtomic($dbJson, $dbList, JSON_UNESCAPED_UNICODE);
		}

		if ($stateUpdated) {
			$this->writeJsonAtomic($stateJson, $stateData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
		}

		return [
			'status'            => 'success',
			'message'           => count($changedToFilled) > 0 
				? 'Ditemukan ' . count($changedToFilled) . ' tabel baru yang telah terisi data dari Cloud Aiven!' 
				: 'Sinkronisasi berhasil! Status data tabel dinamis telah up-to-date.',
			'changed_to_filled' => $changedToFilled,
			'changed_to_empty'  => $changedToEmpty,
			'db_sig'            => $currentDbSig,
			'matched_in_pdf'    => $masterData[$listKey],
			'batch_status'      => $stateData
		];
	}

	private function syncMasterMatchingFiles(string $ta, string $pdfMaster, string $dbJson, string $matchedJson, bool $forceRebuild = false): ?array
	{
		if (!file_exists($matchedJson)) {
			return null;
		}

		$masterData = json_decode(@file_get_contents($matchedJson), true);
		if (!is_array($masterData) || (!isset($masterData['matched_in_pdf']) && !isset($masterData['matched_tables']))) {
			return $masterData;
		}

		$listKey = isset($masterData['matched_in_pdf']) ? 'matched_in_pdf' : 'matched_tables';
		$currentMatched = $masterData[$listKey] ?? [];
		$currentDbSig = $this->getDynamicConfigSignature($ta);

		if (!$forceRebuild && file_exists($dbJson)) {
			$hasLegacyFormat = false;
			foreach ($currentMatched as $mItem) {
				$st = $mItem['source_type'] ?? '';
				if ($st === '' || $st === 'spreadsheet') {
					$hasLegacyFormat = true;
					break;
				}
			}
			if (!$hasLegacyFormat && !empty($masterData['db_sig']) && $masterData['db_sig'] === $currentDbSig) {
				return $masterData;
			}

			// Signature berubah tapi file PDF sudah ada: jalankan Fast Delta Sync (< 1 detik)
			// Alih-alih menjalankan match_pdf.py yang memakan waktu belasan detik
			$this->syncDynamicTablesRealtime($ta);
			$reloaded = json_decode(@file_get_contents($matchedJson), true);
			return is_array($reloaded) ? $reloaded : $masterData;
		}

		$dbList = $this->buildDbTablesForMatching($ta);
		@file_put_contents($dbJson, json_encode($dbList, JSON_UNESCAPED_UNICODE));

		if (file_exists($pdfMaster)) {
			$pythonScript = FCPATH . '../python_engine/match_pdf.py';
			$pyBin = $this->getPythonBin();
			$command = "{$pyBin} " . escapeshellarg($pythonScript) . " " . escapeshellarg($pdfMaster) . " " . escapeshellarg($dbJson) . " " . escapeshellarg($ta) . " 2>&1";
			@shell_exec($command);
			$reloaded = json_decode(@file_get_contents($matchedJson), true);
			if (is_array($reloaded) && isset($reloaded['matched_in_pdf'])) {
				$reloaded['db_sig'] = $currentDbSig;
				@file_put_contents($matchedJson, json_encode($reloaded, JSON_UNESCAPED_UNICODE));

				// Pastikan tabel dinamis baru yang masih kosong otomatis berstatus 'api_empty' (Data Kosong) di dda_state_{ta}.json
				$statePath = WRITEPATH . "uploads/dda_state_{$ta}.json";
				$stateData = file_exists($statePath) ? (json_decode(@file_get_contents($statePath), true) ?? []) : [];
				$stateChanged = false;
				foreach ($reloaded['matched_in_pdf'] as $mRow) {
					$tNo = $mRow['nomor_tabel'] ?? '';
					if ($tNo !== '' && ($mRow['source_type'] ?? '') === 'dinamis') {
						$isEmpty = !empty($mRow['dynamic_empty']);
						$currSt = $stateData[$tNo]['status'] ?? 'unverified';
						if ($isEmpty && $currSt !== 'api_empty') {
							$stateData[$tNo] = [
								'status'      => 'api_empty',
								'match_count' => 0,
								'diff_count'  => 0,
								'reason'      => 'Data nilai Tabel Dinamis belum diisi di database.',
								'updated_at'  => date('Y-m-d H:i:s'),
							];
							$stateChanged = true;
						} elseif (!$isEmpty && $currSt === 'api_empty') {
							$stateData[$tNo] = [
								'status'      => 'unverified',
								'match_count' => 0,
								'diff_count'  => 0,
								'reason'      => 'Data telah terisi di database, siap diverifikasi.',
								'updated_at'  => date('Y-m-d H:i:s'),
							];
							$stateChanged = true;
						}
					}
				}
				if ($stateChanged) {
					@file_put_contents($statePath, json_encode($stateData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
				}

				return $reloaded;
			}
		}

		return $masterData;
	}

	public function matching_pdf()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}

		if (!can('matching_pdf')) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert"><i class="bi bi-shield-x me-2"></i>Akses ditolak: Menu Matching PDF hanya untuk Super Admin.</div>');
			return redirect()->to('admin');
		}


		$uploadPath = WRITEPATH . 'uploads/';
		$reqTa = preg_replace('/[^0-9]/', '', (string)($this->request->getGet('ta') ?? ''));
		if ($reqTa !== '' && preg_match('/^20\d{2}$/', $reqTa)) {
			$ta = $reqTa;
			$this->session->set('admin_ta', (int)$ta);
		} else {
			$ta = (string)($this->session->get('admin_ta') ?: date('Y'));
		}

		$availableMasterYears = [];
		foreach (glob($uploadPath . 'dda_master_*.pdf') ?: [] as $mpFile) {
			if (preg_match('/dda_master_(20\d{2})\.pdf$/', basename($mpFile), $mY)) {
				$yr = $mY[1];
				$availableMasterYears[] = $yr;
			}
		}
		$nextYrStr = (string)((int)date('Y') + 1);
		foreach ([(string)date('Y'), $nextYrStr, (string)$ta] as $candYr) {
			if (preg_match('/^20\d{2}$/', $candYr) && !in_array($candYr, $availableMasterYears, true)) {
				$availableMasterYears[] = $candYr;
			}
		}
		if (!empty($availableMasterYears)) {
			rsort($availableMasterYears);
		}

		$pdfMaster = $uploadPath . "dda_master_{$ta}.pdf";
		$matchedJson = $uploadPath . "dda_matched_{$ta}.json";
		$dbJson = $uploadPath . "dda_db_{$ta}.json";
		$stateJson = $uploadPath . "dda_state_{$ta}.json";
		$progressJson = $uploadPath . "dda_progress_{$ta}.json";

		$hasMaster = false;
		$masterData = null;
		$batchStatus = [];
		$isBatchRunning = false;

		// 1. Cek ketersediaan file master PDF dan file hasil scan tabel
		if (file_exists($pdfMaster) && file_exists($matchedJson)) {
			$masterData = $this->syncMasterMatchingFiles((string)$ta, $pdfMaster, $dbJson, $matchedJson);
			if ($masterData && (isset($masterData['matched_in_pdf']) || isset($masterData['matched_tables']))) {
				$hasMaster = true;
				$masterData['pdf_path'] = $pdfMaster;
				$masterData['db_json_path'] = $dbJson;
				$masterData['pdf_mtime'] = @filemtime($pdfMaster) ?: time();
				$masterData['upload_time'] = date('d M Y H:i', filemtime($pdfMaster));
				$masterData['file_size_mb'] = round(filesize($pdfMaster) / (1024 * 1024), 1);
			}

			// 1a. Auto-heal status state jika ada tabel dinamis yang di state masih 'api_empty' padahal di master data sudah ada nilainya
			if ($masterData && !empty($masterData['matched_in_pdf']) && file_exists($stateJson)) {
				$stData = json_decode(@file_get_contents($stateJson), true) ?? [];
				$stChanged = false;
				foreach ($masterData['matched_in_pdf'] as $mItem) {
					$tNo = $mItem['nomor_tabel'] ?? '';
					$isDyn = ($mItem['source_type'] ?? '') === 'dinamis' || ((int)($mItem['is_dynamic'] ?? 0)) === 1;
					if ($isDyn && $tNo !== '' && empty($mItem['dynamic_empty'])) {
						if (($stData[$tNo]['status'] ?? '') === 'api_empty') {
							$stData[$tNo] = [
								'status'      => 'unverified',
								'match_count' => 0,
								'diff_count'  => 0,
								'reason'      => 'Data telah terisi di database, siap diverifikasi.',
								'updated_at'  => date('Y-m-d H:i:s'),
							];
							$stChanged = true;
						}
					}
				}
				if ($stChanged) {
					@file_put_contents($stateJson, json_encode($stData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
				}
			}
		}

		// 1b. Populasikan has_config pada setiap tabel matched API
		if ($masterData && (isset($masterData['matched_in_pdf']) || isset($masterData['matched_tables']))) {
			$dbMapConfig = [];
			if (file_exists($dbJson)) {
				$dbArr = json_decode(@file_get_contents($dbJson), true) ?? [];
				foreach ($dbArr as $dbItem) {
					$dId = (int)($dbItem['id_db'] ?? 0);
					if ($dId > 0) {
						$hasCfg = (!empty($dbItem['config_tabel']) && trim((string)$dbItem['config_tabel']) !== '' && trim((string)$dbItem['config_tabel']) !== '{}' && trim((string)$dbItem['config_tabel']) !== 'null') ? 1 : 0;
						$dbMapConfig[$dId] = $hasCfg;
					}
				}
			}
			$listKey = isset($masterData['matched_in_pdf']) ? 'matched_in_pdf' : 'matched_tables';
			foreach ($masterData[$listKey] as &$mItem) {
				$mId = (int)($mItem['id_db'] ?? 0);
				if (isset($dbMapConfig[$mId])) {
					$mItem['has_config'] = $dbMapConfig[$mId];
				} elseif (!isset($mItem['has_config'])) {
					$mItem['has_config'] = (!empty($mItem['config_tabel']) && trim((string)$mItem['config_tabel']) !== '' && trim((string)$mItem['config_tabel']) !== '{}' && trim((string)$mItem['config_tabel']) !== 'null') ? 1 : 0;
				}
			}
			unset($mItem);
		}

		// 2. Muat status validasi terakhir dari file state JSON
		if (file_exists($stateJson)) {
			$batchStatus = json_decode(@file_get_contents($stateJson), true) ?? [];
		}

		// 3. Cek apakah background batch worker masih aktif berjalan
		if (file_exists($progressJson)) {
			$prog = json_decode(@file_get_contents($progressJson), true);
			if ($prog && !empty($prog['is_running'])) {
				if (isset($prog['updated_at']) && (time() - $prog['updated_at']) < 45) {
					$isBatchRunning = true;
				}
			}
		}

		$a['page'] = "matching_pdf";
		$a['ta'] = $ta;
		$a['available_master_years'] = $availableMasterYears;
		$a['has_master'] = $hasMaster;
		$a['master_data'] = $masterData;
		$a['batch_status'] = $batchStatus;
		$a['is_batch_running'] = $isBatchRunning;
		$a['allow_pdf_sync_to_db'] = $this->isPdfSyncToDbEnabled();

		return view('admin/index', $a);
	}

	/**
	 * Feature flag .env untuk mengizinkan/mengunci fitur "Samakan Semua Selisih ke Tabel Dinamis".
	 * Default aman = false (terkunci di produksi); set DDA_ALLOW_PDF_SYNC_TO_DB = true di .env lokal bila diperlukan.
	 */
	private function isPdfSyncToDbEnabled(): bool
	{
		$raw = env('DDA_ALLOW_PDF_SYNC_TO_DB', false);
		if (is_bool($raw)) {
			return $raw;
		}
		$s = strtolower(trim((string)$raw));
		return !in_array($s, ['false', '0', 'off', 'no', ''], true);
	}

	/**
	 * Memastikan path file input Matching PDF selalu berada di dalam direktori resmi WRITEPATH/uploads.
	 */
	private function resolveSafeMatchingUploadPath(?string $inputPath, string $expectedExt = ''): ?string
	{
		$raw = trim((string)($inputPath ?? ''));
		if ($raw === '' || strpos($raw, "\0") !== false) {
			return null;
		}
		$uploadsDir = realpath(WRITEPATH . 'uploads');
		if ($uploadsDir === false) {
			return null;
		}
		$normBase = rtrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $uploadsDir), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;

		$real = realpath($raw);
		if ($real === false) {
			$cand = $normBase . basename(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $raw));
			$real = realpath($cand);
		}
		if ($real === false) {
			return null;
		}
		$normReal = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $real);
		$startsOk = (DIRECTORY_SEPARATOR === '\\')
			? (stripos($normReal, $normBase) === 0)
			: (strpos($normReal, $normBase) === 0);
		if (!$startsOk) {
			return null;
		}
		if ($expectedExt !== '' && strtolower(pathinfo($normReal, PATHINFO_EXTENSION)) !== strtolower($expectedExt)) {
			return null;
		}
		return $normReal;
	}

	/**
	 * Membersihkan seluruh cache validasi, progress, rekap Excel, dan render gambar halaman PNG
	 * untuk slot tahun tertentu saat PDF baru/revisi diunggah (mencegah state lama nyangkut).
	 */
	private function clearMatchingYearCache(string $ta): void
	{
		$uploadPath = WRITEPATH . 'uploads/';
		$exactTargets = [
			$uploadPath . "dda_master_{$ta}.pdf",
			$uploadPath . "dda_master_{$ta}.pdf.index.json",
			$uploadPath . "dda_matched_{$ta}.json",
			$uploadPath . "dda_state_{$ta}.json",
			$uploadPath . "dda_progress_{$ta}.json",
			$uploadPath . "dda_progress_{$ta}.json.stop",
			$uploadPath . "dda_db_sig_{$ta}.txt",
		];
		foreach ($exactTargets as $target) {
			if (is_file($target)) {
				@unlink($target);
			}
		}

		$globPatterns = [
			$uploadPath . "dda_export_progress_{$ta}*.json*",
			$uploadPath . "Rekap_Tabel_Selisih_DDA_{$ta}*.xlsx",
			WRITEPATH . "cache/pdf_pages/dda_{$ta}_*.png",
		];
		foreach ($globPatterns as $pattern) {
			$matches = glob($pattern) ?: [];
			foreach ($matches as $mFile) {
				if (is_file($mFile)) {
					@unlink($mFile);
				}
			}
		}
	}

	/**
	 * Memproses unggahan publikasi PDF buku DDA (Initial Upload maupun Revisi).
	 *
	 * Menggunakan arsitektur "Deterministic Slot Master per Tahun" (Opsi A):
	 * 1. Mendeteksi tahun publikasi asli dari cover PDF (--detect-year) agar PDF 2025/2026/2027 masuk ke slot masing-masing.
	 * 2. Membersihkan cache state, progress, PNG halaman, & rekap Excel lama pada slot tahun tersebut.
	 * 3. Mengambil metadata & matriks DB (dengan aturan N-1 terhadap tahun publikasi) lalu menjalankan match_pdf.py.
	 */
	public function process_matching_pdf()
	{
		set_time_limit(300);

		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized']);
		}

		$uploadPath = WRITEPATH . 'uploads/';
		if (!is_dir($uploadPath)) {
			mkdir($uploadPath, 0755, true);
		}

		$pythonScript = FCPATH . '../python_engine/match_pdf.py';
		$pyBin = $this->getPythonBin();
		$reuseExisting = ((string)$this->request->getPost('reuse_existing_pdf') === '1');

		if ($reuseExisting) {
			$ta = $this->request->getPost('ta') ?: ($this->session->get('admin_ta') ?: (string)date('Y'));
			$ta = preg_replace('/[^0-9]/', '', (string)$ta) ?: (string)date('Y');
			$this->session->set('admin_ta', $ta);

			$pdfMasterName = "dda_master_{$ta}.pdf";
			$pdfPath = $uploadPath . $pdfMasterName;
			$dbJsonPath = $uploadPath . "dda_db_{$ta}.json";
			$matchedJsonPath = $uploadPath . "dda_matched_{$ta}.json";

			if (!file_exists($pdfPath)) {
				return $this->response->setJSON(['status' => 'error', 'message' => "File PDF master tahun {$ta} belum tersedia di server. Silakan unggah PDF terlebih dahulu."]);
			}

			// Simpan sementara PDF master sebelum membersihkan cache JSON/PNG/state lama, lalu kembalikan lagi
			$tmpKeepPath = $uploadPath . 'tmp_reindex_' . str_replace('.', '', uniqid('', true)) . '.pdf';
			if (!@copy($pdfPath, $tmpKeepPath)) {
				return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menyiapkan file PDF master untuk re-index.']);
			}
			$this->clearMatchingYearCache((string)$ta);
			if (!@rename($tmpKeepPath, $pdfPath)) {
				@copy($tmpKeepPath, $pdfPath);
				@unlink($tmpKeepPath);
			}
		} else {
			$file = $this->request->getFile('pdf_file');

			if (!$file || !$file->isValid()) {
				$err = $file ? $file->getErrorString() : 'File kosong';
				return $this->response->setJSON(['status' => 'error', 'message' => 'File PDF tidak valid atau gagal diunggah: ' . $err]);
			}

			$uploadErr = $this->validateUploadedAsset(
				$file,
				['pdf'],
				['application/pdf'],
				50 * 1024 * 1024,
				'%PDF-'
			);
			if ($uploadErr !== null) {
				return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => $uploadErr]);
			}

			// Pindahkan dulu ke file temporer unik agar file asli 2026/tahun lain tidak langsung tertimpa sebelum deteksi tahun cover PDF
			$origClientName = (string)($file->getClientName() ?: '');
			$tmpPdfName = 'tmp_upload_' . str_replace('.', '', uniqid('', true)) . '.pdf';
			$tmpPdfPath = $uploadPath . $tmpPdfName;

			try {
				$file->move($uploadPath, $tmpPdfName, true);
			} catch (\Exception $e) {
				return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal memindahkan file PDF: ' . $e->getMessage()]);
			}

			// Deteksi tahun publikasi dari cover PDF (Opsi A: pisahkan slot otomatis per tahun buku PDF)
			$detectedYear = null;
			$detectCmd = "{$pyBin} " . escapeshellarg($pythonScript) . " --detect-year " . escapeshellarg($tmpPdfPath) . " " . escapeshellarg($origClientName) . " 2>&1";
			$detectOut = @shell_exec($detectCmd);
			if (!empty($detectOut)) {
				$jsonStart = strpos($detectOut, '{');
				$jsonEnd = strrpos($detectOut, '}');
				if ($jsonStart !== false && $jsonEnd !== false && $jsonEnd >= $jsonStart) {
					$detData = json_decode(substr($detectOut, $jsonStart, $jsonEnd - $jsonStart + 1), true);
					if (!empty($detData['year']) && preg_match('/^(20\d{2})$/', (string)$detData['year'])) {
						$detectedYear = (string)$detData['year'];
					}
				}
			}

			$ta = $detectedYear ?: ($this->session->get('admin_ta') ?: (string)date('Y'));
			$ta = preg_replace('/[^0-9]/', '', (string)$ta) ?: (string)date('Y');
			$this->session->set('admin_ta', $ta);

			// Master file paths for detected/active year $ta
			$pdfMasterName = "dda_master_{$ta}.pdf";
			$pdfPath = $uploadPath . $pdfMasterName;
			$dbJsonPath = $uploadPath . "dda_db_{$ta}.json";
			$matchedJsonPath = $uploadPath . "dda_matched_{$ta}.json";

			// Bersihkan master & seluruh cache validasi/PNG/rekap lama untuk tahun $ta agar tidak pernah nyangkut
			$this->clearMatchingYearCache((string)$ta);

			if (!@rename($tmpPdfPath, $pdfPath)) {
				@copy($tmpPdfPath, $pdfPath);
				@unlink($tmpPdfPath);
			}
			if (!file_exists($pdfPath)) {
				if (file_exists($tmpPdfPath)) {
					@unlink($tmpPdfPath);
				}
				return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menyimpan file PDF master ke slot tahun ' . $ta]);
			}
		}

		// Ambil data database (termasuk Tabel Dinamis & API Satu Data sesuai aturan N-1 untuk $ta)
		$db_tables = $this->buildDbTablesForMatching((string)$ta);

		// Save array DB ke master JSON file untuk tahun $ta secara atomik
		$this->writeJsonAtomic($dbJsonPath, $db_tables, JSON_UNESCAPED_UNICODE);

		// Run Python lewat shell_exec (operkan $ta eksplisit)
		$command = "{$pyBin} " . escapeshellarg($pythonScript) . " " . escapeshellarg($pdfPath) . " " . escapeshellarg($dbJsonPath) . " " . escapeshellarg((string)$ta) . " 2>&1";
		$output = shell_exec($command);

		// Prioritaskan membaca hasil yang disimpan langsung oleh Python ke dda_matched_{ta}.json
		$result = null;
		if (file_exists($matchedJsonPath)) {
			$rawMatchedJson = @file_get_contents($matchedJsonPath);
			if ($rawMatchedJson !== false && !empty(trim($rawMatchedJson))) {
				$result = json_decode($rawMatchedJson, true);
			}
		}

		// Fallback membaca stdout jika file belum terbaca
		if (!$result && !empty($output)) {
			$cleanOutput = mb_convert_encoding($output, 'UTF-8', 'UTF-8');
			$result = json_decode($cleanOutput, true);
		}

		if (!$result) {
			$safeMsg = mb_convert_encoding($output ?? 'Tidak ada output dari Python engine.', 'UTF-8', 'UTF-8');
			log_message('error', 'Error parsing Python output: ' . $safeMsg);
			return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal memproses berkas PDF. Silakan periksa format dokumen atau hubungi administrator.']);
		}

		$result['db_sig'] = $this->getDynamicConfigSignature((string)$ta);

		// Pastikan file dda_matched_{ta}.json tersimpan atomik (lengkap dengan db_sig)
		$this->writeJsonAtomic($matchedJsonPath, $result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

		// Rekam pemetaan nomor & judul tabel per tahun publikasi ke t_mapping_tabel_tahunan (isolasi lintas tahun 2026/2027+)
		$this->saveYearlyTableMapping((int)$ta, $result);

		// Lazy Garbage Collection: Hapus file sampah lama (>24 jam) yang bukan master
		$now = time();
		$files = glob($uploadPath . '*');
		foreach ($files as $f) {
			if (is_file($f)) {
				$basename = basename($f);
				if (strpos($basename, 'dda_master_') === 0 || 
					strpos($basename, 'dda_matched_') === 0 || 
					strpos($basename, 'dda_state_') === 0 || 
					strpos($basename, 'dda_progress_') === 0 || 
					strpos($basename, 'dda_db_') === 0 ||
					$basename === 'index.html') {
					continue;
				}
				if (($now - filemtime($f)) > 86400) {
					@unlink($f);
				}
			}
		}

		$result['pdf_path'] = $pdfPath;
		$result['db_json_path'] = $dbJsonPath;
		$result['active_year'] = (string)$ta;
		$result['detected_pub_year'] = $detectedYear ?: (string)$ta;
		$result['pdf_mtime'] = @filemtime($pdfPath) ?: time();
		$result['upload_time'] = date('d M Y H:i');
		$result['file_size_mb'] = round(filesize($pdfPath) / (1024 * 1024), 1);

		$matchedCount   = is_array($result['matched_in_pdf'] ?? null) ? count($result['matched_in_pdf']) : 0;
		$unmatchedCount = is_array($result['unmatched_in_pdf'] ?? null) ? count($result['unmatched_in_pdf']) : 0;
		ActivityLogService::record('matching', 'Proses Matching PDF', "Menjalankan Matching PDF DDA Tahun {$ta} ({$matchedCount} cocok, {$unmatchedCount} belum cocok)", [
			'target_type' => 'matching_pdf',
			'target_id'   => (string)$ta,
			'metadata'    => [
				'Tahun DDA'     => (string)$ta,
				'Cocok'         => $matchedCount,
				'Belum Cocok'   => $unmatchedCount,
				'Ukuran PDF MB' => $result['file_size_mb'],
			],
		]);

		return $this->response->setJSON($result);
	}

	/**
	 * Menulis payload JSON ke disk secara atomik (.tmp + rename) dengan retry singkat
	 * agar tidak bentrok atau terbaca setengah saat diakses paralel oleh Python worker.
	 */
	private function writeJsonAtomic(string $path, array $data, int $flags = JSON_UNESCAPED_UNICODE): bool
	{
		$json = json_encode($data, $flags);
		if ($json === false) {
			return false;
		}
		$tmpPath = $path . '.tmp_' . uniqid((string)getmypid() . '_', true);
		if (@file_put_contents($tmpPath, $json, LOCK_EX) === false) {
			@unlink($tmpPath);
			return @file_put_contents($path, $json, LOCK_EX) !== false;
		}
		for ($attempt = 0; $attempt < 6; $attempt++) {
			if (@rename($tmpPath, $path)) {
				return true;
			}
			usleep(30000 * ($attempt + 1));
		}
		$copied = @copy($tmpPath, $path);
		@unlink($tmpPath);
		return $copied || (@file_put_contents($path, $json, LOCK_EX) !== false);
	}

	/**
	 * Mengekstrak JSON hasil eksekusi CLI script Python meskipun ada peringatan stderr.
	 */
	private function decodePythonJsonOutput(?string $output): ?array
	{
		if (!$output) {
			return null;
		}
		$res = json_decode($output, true);
		if (!$res) {
			$jsonStart = strpos($output, '{');
			$jsonEnd = strrpos($output, '}');
			if ($jsonStart !== false && $jsonEnd !== false && $jsonEnd >= $jsonStart) {
				$res = json_decode(substr($output, $jsonStart, $jsonEnd - $jsonStart + 1), true);
			}
			if (!$res) {
				$cleanOutput = mb_convert_encoding($output, 'UTF-8', 'UTF-8');
				$res = json_decode($cleanOutput, true);
			}
		}
		return is_array($res) ? $res : null;
	}

	/**
	 * Menyimpan pemetaan permanen (id_tabel, tahun_publikasi) -> nomor & judul PDF ke t_mapping_tabel_tahunan.
	 * Menjaga identitas abadi tabel DB (m_list_tabel.id) meskipun nomor tabel PDF bergeser di tahun publikasi berikutnya.
	 */
	private function saveYearlyTableMapping(int $tahunPublikasi, array $matchResult): void
	{
		if ($tahunPublikasi < 1900 || $tahunPublikasi > 2100) {
			return;
		}
		try {
			if (!$this->db->tableExists('t_mapping_tabel_tahunan')) {
				try {
					$this->db->query("CREATE TABLE IF NOT EXISTS `t_mapping_tabel_tahunan` (
						`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
						`id_tabel` INT NOT NULL,
						`tahun_publikasi` SMALLINT UNSIGNED NOT NULL,
						`no_tabel_pdf` VARCHAR(50) NOT NULL,
						`judul_pdf` VARCHAR(1000) NULL,
						`halaman_pdf` VARCHAR(100) NULL,
						`skor_judul` DECIMAL(5,2) NULL,
						`status_match` ENUM('matched','unmatched') NOT NULL DEFAULT 'matched',
						`created_at` DATETIME NULL,
						`updated_at` DATETIME NULL,
						PRIMARY KEY (`id`),
						UNIQUE KEY `uk_mapping_tabel_tahun` (`id_tabel`, `tahun_publikasi`),
						KEY `idx_tahun_no_pdf` (`tahun_publikasi`, `no_tabel_pdf`)
					) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
				} catch (\Throwable $eCreate) {
					log_message('warning', '[DDA] Auto-create t_mapping_tabel_tahunan dilewati: ' . $eCreate->getMessage());
					return;
				}
				if (!$this->db->tableExists('t_mapping_tabel_tahunan')) {
					return;
				}
			}
			$now = date('Y-m-d H:i:s');
			$rows = [];
			$seenIds = [];

			foreach (($matchResult['matched_in_pdf'] ?? []) as $item) {
				$idTabel = (int)($item['id_db'] ?? 0);
				$noPdf = trim((string)($item['nomor_tabel'] ?? ''));
				if ($idTabel <= 0 || $noPdf === '' || isset($seenIds[$idTabel])) {
					continue;
				}
				$seenIds[$idTabel] = true;
				$pagesArr = is_array($item['pages'] ?? null) ? $item['pages'] : [];
				$rows[] = [
					'id_tabel'        => $idTabel,
					'tahun_publikasi' => $tahunPublikasi,
					'no_tabel_pdf'    => mb_substr($noPdf, 0, 50),
					'judul_pdf'       => isset($item['judul_pdf']) ? mb_substr((string)$item['judul_pdf'], 0, 1000) : null,
					'halaman_pdf'     => !empty($pagesArr) ? mb_substr(implode(',', $pagesArr), 0, 100) : null,
					'skor_judul'      => isset($item['similarity']) && is_numeric($item['similarity']) ? round((float)$item['similarity'], 2) : null,
					'status_match'    => 'matched',
					'created_at'      => $now,
					'updated_at'      => $now,
				];
			}

			foreach (($matchResult['missing_in_pdf'] ?? []) as $item) {
				$idTabel = (int)($item['id_db'] ?? 0);
				if ($idTabel <= 0 || isset($seenIds[$idTabel])) {
					continue;
				}
				$seenIds[$idTabel] = true;
				$noDb = trim((string)($item['nomor_tabel'] ?? '-'));
				$rows[] = [
					'id_tabel'        => $idTabel,
					'tahun_publikasi' => $tahunPublikasi,
					'no_tabel_pdf'    => mb_substr($noDb !== '' ? $noDb : '-', 0, 50),
					'judul_pdf'       => null,
					'halaman_pdf'     => null,
					'skor_judul'      => 0.00,
					'status_match'    => 'unmatched',
					'created_at'      => $now,
					'updated_at'      => $now,
				];
			}

			if (empty($rows)) {
				return;
			}

			foreach (array_chunk($rows, 200) as $chunk) {
				$placeholders = [];
				$params = [];
				foreach ($chunk as $r) {
					$placeholders[] = '(?, ?, ?, ?, ?, ?, ?, ?, ?)';
					$params[] = $r['id_tabel'];
					$params[] = $r['tahun_publikasi'];
					$params[] = $r['no_tabel_pdf'];
					$params[] = $r['judul_pdf'];
					$params[] = $r['halaman_pdf'];
					$params[] = $r['skor_judul'];
					$params[] = $r['status_match'];
					$params[] = $r['created_at'];
					$params[] = $r['updated_at'];
				}
				$sql = "INSERT INTO t_mapping_tabel_tahunan
						(id_tabel, tahun_publikasi, no_tabel_pdf, judul_pdf, halaman_pdf, skor_judul, status_match, created_at, updated_at)
						VALUES " . implode(', ', $placeholders) . "
						ON DUPLICATE KEY UPDATE
							no_tabel_pdf = VALUES(no_tabel_pdf),
							judul_pdf = VALUES(judul_pdf),
							halaman_pdf = VALUES(halaman_pdf),
							skor_judul = VALUES(skor_judul),
							status_match = VALUES(status_match),
							updated_at = VALUES(updated_at)";
				$this->db->query($sql, $params);
			}
		} catch (\Throwable $e) {
			log_message('warning', '[saveYearlyTableMapping] Gagal menyimpan mapping tahunan: ' . $e->getMessage());
		}
	}

	/**
	 * Membentuk entri `dda_state_{ta}.json` kanonik dari output `compare_table.py`.
	 */
	private function buildStateEntryFromVerifyResult(string $tableNo, array $res, string $idDb = ''): array
	{
		$status = 'diff';
		$diff_count = 0;
		$match_count = 0;

		if (isset($res['status']) && $res['status'] === 'success') {
			$totalDiffs = $res['summary']['total_diffs'] ?? (isset($res['diffs']) ? count($res['diffs']) : 0);
			$totalMatches = $res['summary']['total_matches'] ?? (isset($res['matches']) ? count($res['matches']) : 0);
			$totalPdfOnly = $res['summary']['total_pdf_only'] ?? (isset($res['pdf_only']) ? count($res['pdf_only']) : 0);
			if ($totalDiffs > 0) {
				$status = 'diff';
				$diff_count = $totalDiffs;
				$match_count = $totalMatches;
			} elseif ($totalMatches == 0) {
				if ($totalPdfOnly > 0) {
					$status = 'pdf_only';
					$diff_count = $totalPdfOnly;
				} elseif (!empty($res['is_api_empty'])) {
					$status = 'api_empty';
					$diff_count = 0;
				} else {
					$status = 'diff';
					$diff_count = '!';
				}
				$match_count = 0;
			} else {
				$status = 'match';
				$diff_count = 0;
				$match_count = $totalMatches;
			}
		} elseif (!empty($res['is_year_unavailable']) || ($res['error_kind'] ?? '') === 'year_unavailable') {
			$status = 'api_year_mismatch';
		} elseif (!empty($res['is_api_empty'])) {
			$status = 'api_empty';
		} else {
			$status = 'diff';
			$diff_count = '!';
		}

		$resolvedIdDb = $idDb !== '' ? $idDb : (string)($res['id_db'] ?? '');
		$stateEntry = [
			'nomor_tabel'   => $tableNo,
			'id_db'         => $resolvedIdDb,
			'status'        => $status,
			'diff_count'    => $diff_count,
			'match_count'   => $match_count,
			'updated_at'    => date('Y-m-d H:i:s'),
			'updated_epoch' => round(microtime(true), 4),
		];
		if (!empty($res['message']) && in_array($status, ['api_year_mismatch', 'api_empty'], true)) {
			$stateEntry['message'] = $res['message'];
		}
		return $stateEntry;
	}

	/**
	 * Melakukan verifikasi dan rekonsiliasi head-to-head untuk 1 tabel spesifik.
	 *
	 * Menjalankan Python engine `compare_table.py` untuk mengunduh data live terbaru
	 * dari Google Spreadsheet / Satu Data API, lalu mencocokkannya dengan tabel di PDF.
	 * Hasil perbandingan langsung disimpan ke `dda_state_{ta}.json` secara real-time,
	 * sehingga saat data yang salah dibetulkan di spreadsheet dan dicek ulang, status
	 * otomatis berubah menjadi "Cocok 100%" dan persisten.
	 *
	 * @return \CodeIgniter\HTTP\ResponseInterface Detail perbandingan sel angka (diffs, matches, pdf_only)
	 */
	public function verify_tabel_pdf()
	{
		$nomor_tabel = $this->request->getPost("nomor_tabel");
		$pdfPath = $this->resolveSafeMatchingUploadPath($this->request->getPost("pdf_path"), 'pdf');
		$dbJsonPath = $this->resolveSafeMatchingUploadPath($this->request->getPost("db_json_path"), 'json');
		$tolerance = $this->request->getPost("tolerance") ?? "0.0";
		$postedIdDb = (int)($this->request->getPost("id_db") ?? 0);

		if (empty($nomor_tabel) || empty($pdfPath) || empty($dbJsonPath)) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Nomor tabel atau path file tidak valid']);
		}

		// AUTO-SYNC: Selalu perbarui link_tabel & matriks Tabel Dinamis untuk tabel ini dari database ke file JSON snapshot
		$ta = $this->session->get('admin_ta') ?? (string)date('Y');
		if (preg_match('/dda_master_(\d{4})\.pdf/i', $pdfPath, $mYear)) {
			$ta = $mYear[1];
		}

		if ($postedIdDb <= 0) {
			$matchedJsonPath = WRITEPATH . "uploads/dda_matched_{$ta}.json";
			if (file_exists($matchedJsonPath)) {
				$mData = json_decode(@file_get_contents($matchedJsonPath), true);
				$mList = $mData['matched_in_pdf'] ?? ($mData['matched_tables'] ?? []);
				foreach ($mList as $mItem) {
					if (trim((string)($mItem['nomor_tabel'] ?? '')) === trim((string)$nomor_tabel) && !empty($mItem['id_db'])) {
						$postedIdDb = (int)$mItem['id_db'];
						break;
					}
				}
			}
		}

		if (file_exists($dbJsonPath)) {
			$cleanNo = trim(preg_replace('/^(?:tabel|table)\s*/i', '', $nomor_tabel));
			$cleanNo = rtrim($cleanNo, '.');

			$selectPart = "
				SELECT m.id as id_db, ka.link_api as link_tabel, ka.config_tabel,
				CASE 
					WHEN m.jenis_sumber = 'api_kominfo' THEN 0 
					WHEN m.jenis_sumber = 'dinamis' THEN 1 
					WHEN mi.id IS NOT NULL THEN 1 
					ELSE 0 
				END as is_dynamic
				FROM m_list_tabel m
				LEFT JOIN m_konfigurasi_api ka ON ka.id_tabel = m.id
				LEFT JOIN m_indikator_tabel mi ON mi.id_tabel = m.id
			";
			$rowDb = null;
			if ($postedIdDb > 0) {
				$rowDb = $this->db->query($selectPart . " WHERE m.id = ? LIMIT 1", [$postedIdDb])->getRow();
			}
			if (!$rowDb) {
				$rowDb = $this->db->query($selectPart . "
					WHERE (
						TRIM(m.no_tabel) = ? OR 
						TRIM(m.no_tabel) = ? OR 
						TRIM(REPLACE(m.no_tabel, 'Tabel ', '')) = ?
					)
					ORDER BY CASE WHEN mi.id IS NOT NULL THEN 1 ELSE 0 END DESC, m.id DESC
					LIMIT 1
				", [$nomor_tabel, $cleanNo, $cleanNo])->getRow();
			}

			if ($rowDb) {
				$mDinamis = new \App\Models\M_tabeldinamis();
				$dynInfo = $mDinamis->exportSingleDynamicTable((int)$rowDb->id_db, (int)$ta);
				$isDyn = ((int)$rowDb->is_dynamic === 1 || $dynInfo !== null) ? 1 : 0;
				$linkLower = strtolower(trim($rowDb->link_tabel ?? ''));
				$srcType = $isDyn === 1 ? 'dinamis' : ((strpos($linkLower, 'view_portal_tabel') !== false || strpos($linkLower, 'satudata') !== false) ? 'api' : 'spreadsheet');

				$rawJson = @file_get_contents($dbJsonPath);
				$listTables = json_decode($rawJson, true);
				if (is_array($listTables)) {
					$updated = false;
					foreach ($listTables as &$item) {
						$curClean = trim(preg_replace('/^(?:tabel|table)\s*/i', '', $item['nomor_tabel'] ?? ''));
						$curClean = rtrim($curClean, '.');
						$isMatch = ((int)($item['id_db'] ?? 0) === (int)$rowDb->id_db)
							|| ($postedIdDb <= 0 && ($curClean === $cleanNo || trim((string)($item['nomor_tabel'] ?? '')) === trim((string)$nomor_tabel)));

						if ($isMatch) {
							$item['id_db']         = (int)$rowDb->id_db;
							$item['id_indikator']  = $dynInfo ? ($dynInfo['id_indikator'] ?? null) : null;
							$item['link_tabel']    = $rowDb->link_tabel;
							$item['config_tabel']  = $rowDb->config_tabel ?? ($item['config_tabel'] ?? null);
							$item['is_dynamic']    = $isDyn;
							$item['source_type']   = $srcType;
							$item['dynamic_empty'] = $dynInfo ? (bool)$dynInfo['dynamic_empty'] : ($isDyn === 1);
							$item['dynamic_grid']  = $dynInfo ? ($dynInfo['dynamic_grid'] ?? []) : [];
							$item['template_grid'] = $dynInfo ? ($dynInfo['template_grid'] ?? []) : [];
							$item['cell_coords']   = $dynInfo ? ($dynInfo['cell_coords'] ?? []) : [];
							$updated = true;
							break;
						}
					}
					unset($item);
					if ($updated) {
						$this->writeJsonAtomic($dbJsonPath, $listTables, JSON_UNESCAPED_UNICODE);
					}
				}
				if ($postedIdDb <= 0) {
					$postedIdDb = (int)$rowDb->id_db;
				}
			}
		}

		$pythonScript = FCPATH . "../python_engine/compare_table.py";
		$pyBin = $this->getPythonBin();
		$idDbArg = $postedIdDb > 0 ? (" " . escapeshellarg((string)$postedIdDb)) : "";
		$command = "{$pyBin} " . escapeshellarg($pythonScript) . " " . escapeshellarg($pdfPath) . " " . escapeshellarg($dbJsonPath) . " " . escapeshellarg($nomor_tabel) . " " . escapeshellarg($tolerance) . $idDbArg . " 2>&1";
		$output = shell_exec($command);

		if (!$output) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal mengeksekusi script Python']);
		}

		$res = $this->decodePythonJsonOutput($output);
		if (!$res) {
			$cleanOutput = mb_convert_encoding($output ?? 'Gagal membaca respon python.', 'UTF-8', 'UTF-8');
			return $this->response->setJSON(['status' => 'error', 'message' => $cleanOutput]);
		}

		if ($res) {
			// Update state file secara otomatis & persisten
			$ta = $this->session->get('admin_ta') ?? (string)date('Y');
			if (preg_match('/dda_master_(\d{4})\.pdf/i', $pdfPath, $mYear)) {
				$ta = $mYear[1];
			}
			$statePath = WRITEPATH . "uploads/dda_state_{$ta}.json";
			$stateData = file_exists($statePath) ? (json_decode(@file_get_contents($statePath), true) ?? []) : [];
			$stateData[$nomor_tabel] = $this->buildStateEntryFromVerifyResult((string)$nomor_tabel, $res, $postedIdDb > 0 ? (string)$postedIdDb : '');
			$this->writeJsonAtomic($statePath, $stateData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
		}

		return $this->response->setJSON($res);
	}

	/**
	 * Menyalakan Background Worker untuk validasi semua tabel secara massal (Batch Validation).
	 *
	 * Solusi beban berat: Alih-alih browser menembakkan ratusan AJAX bolak-balik menyalakan
	 * proses Python, server menyalakan 1 background worker Python (`batch_verify.py`)
	 * dengan multi-threading internal. Browser user tetap ringan, adem, dan responsif.
	 *
	 * @return \CodeIgniter\HTTP\ResponseInterface Status keberhasilan inisiasi background task
	 */
	public function start_batch_worker()
	{
		$ta = $this->request->getPost('ta') ?? $this->session->get('admin_ta') ?? (string)date('Y');
		$tolerance = $this->request->getPost('tolerance') ?? "0.0";
		$sourceFilter = strtolower(trim((string)($this->request->getPost('source_filter') ?? 'all')));
		if (!in_array($sourceFilter, ['all', 'dinamis', 'api', 'unverified'], true)) {
			$sourceFilter = 'all';
		}

		$uploadPath = WRITEPATH . 'uploads/';
		$pdfPath = $uploadPath . "dda_master_{$ta}.pdf";
		$matchedJson = $uploadPath . "dda_matched_{$ta}.json";
		$dbJson = $uploadPath . "dda_db_{$ta}.json";
		$stateJson = $uploadPath . "dda_state_{$ta}.json";
		$progressJson = $uploadPath . "dda_progress_{$ta}.json";

		if (!file_exists($pdfPath) || !file_exists($matchedJson) || !file_exists($dbJson)) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'File master PDF atau data tabel belum tersedia']);
		}

		// AUTO-SYNC TABEL DINAMIS: Sinkronkan seluruh data terbaru dari MySQL secara real-time delta sync (< 1 detik)
		$this->syncDynamicTablesRealtime((string)$ta);

		// Bersihkan stop file jika ada
		$stopFile = $progressJson . '.stop';
		if (file_exists($stopFile)) {
			@unlink($stopFile);
		}

		// Jika validasi semua, reset state file. Jika filter parsial (misal 'unverified', 'dinamis', 'api'), pertahankan state yang sudah ada!
		if ($sourceFilter === 'all' || !file_exists($stateJson)) {
			@file_put_contents($stateJson, json_encode(new \stdClass(), JSON_FORCE_OBJECT));
		}

		// Initial progress marker
		$progData = [
			'is_running' => true,
			'completed' => 0,
			'total' => 0,
			'percent' => 0,
			'source_filter' => $sourceFilter,
			'updated_at' => time()
		];
		@file_put_contents($progressJson, json_encode($progData));

		$pyScript = FCPATH . '../python_engine/batch_verify.py';
		$errLog = $uploadPath . "dda_batch_stderr_{$ta}.log";
		$this->runBackgroundPython($pyScript, [
			$pdfPath,
			$matchedJson,
			$dbJson,
			$stateJson,
			$progressJson,
			$tolerance,
			$sourceFilter
		], $errLog);

		return $this->response->setJSON(['status' => 'success', 'message' => 'Batch worker berhasil dimulai', 'source_filter' => $sourceFilter]);
	}

	/**
	 * AJAX endpoint: Sinkronkan seluruh data Tabel Dinamis dari Cloud MySQL ke snapshot lokal dda_db_{ta}.json & dda_matched_{ta}.json
	 */
	public function ajax_sync_cloud()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized']);
		}

		$ta = $this->request->getPost('ta') ?? $this->session->get('admin_ta') ?? '2026';
		$uploadPath = WRITEPATH . 'uploads/';
		$pdfPath = $uploadPath . "dda_master_{$ta}.pdf";
		$matchedJson = $uploadPath . "dda_matched_{$ta}.json";
		$dbJson = $uploadPath . "dda_db_{$ta}.json";
		$stateJson = $uploadPath . "dda_state_{$ta}.json";

		if (!file_exists($pdfPath) || !file_exists($matchedJson) || !file_exists($dbJson)) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'File master PDF atau data tabel belum tersedia']);
		}

		// Jalankan Real-Time Delta Sync super cepat (< 1 detik)
		$syncResult = $this->syncDynamicTablesRealtime((string)$ta, true);
		$stateData = file_exists($stateJson) ? (json_decode(@file_get_contents($stateJson), true) ?? []) : [];
		$masterData = file_exists($matchedJson) ? (json_decode(@file_get_contents($matchedJson), true) ?? []) : [];
		$listKey = isset($masterData['matched_in_pdf']) ? 'matched_in_pdf' : 'matched_tables';

		return $this->response->setJSON([
			'status'            => 'success',
			'message'           => $syncResult['message'] ?? 'Data dari Cloud Aiven berhasil disinkronkan!',
			'changed_to_filled' => $syncResult['changed_to_filled'] ?? [],
			'changed_to_empty'  => $syncResult['changed_to_empty'] ?? [],
			'matched_in_pdf'    => $masterData[$listKey] ?? [],
			'batch_status'      => $stateData,
			'db_sig'            => $syncResult['db_sig'] ?? ''
		]);
	}

	/**
	 * Menyimpan hasil ekstraksi nilai dari PDF langsung ke t_nilai_dinamis (One-Click Auto-Fill / Sync).
	 */
	public function sync_pdf_to_dinamis()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized']);
		}
		if (!$this->isPdfSyncToDbEnabled()) {
			return $this->response->setStatusCode(403)->setJSON([
				'status'  => 'error',
				'message' => 'Fitur sinkronisasi nilai PDF ke Tabel Dinamis dinonaktifkan pada lingkungan ini (DDA_ALLOW_PDF_SYNC_TO_DB=false).'
			]);
		}

		$idIndikator = (int)($this->request->getPost('id_indikator') ?? 0);
		$cellsRaw = $this->request->getPost('cells');
		$cells = is_string($cellsRaw) ? json_decode($cellsRaw, true) : $cellsRaw;

		if ($idIndikator <= 0 || empty($cells) || !is_array($cells)) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Data sel atau ID Indikator Tabel Dinamis tidak valid']);
		}

		$mDinamis = new \App\Models\M_tabeldinamis();
		$indObj = $this->db->table('m_indikator_tabel')->where('id', $idIndikator)->get()->getRow();
		if (!$indObj || empty($indObj->id_tabel)) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Indikator Tabel Dinamis tidak ditemukan.']);
		}
		// Guard ketat: Samakan data dari PDF HANYA diperbolehkan untuk Tabel Dinamis, bukan API Satu Data!
		$masterTblRow = $this->db->table('m_list_tabel')->select('id, jenis_sumber, no_tabel')->where('id', (int)$indObj->id_tabel)->get()->getRow();
		if (!$masterTblRow || strtolower((string)($masterTblRow->jenis_sumber ?? '')) !== 'dinamis') {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Sinkronisasi nilai dari PDF hanya diperbolehkan untuk Tabel Dinamis, bukan tabel API Satu Data.']);
		}

		$postedTa = preg_replace('/[^0-9]/', '', (string)($this->request->getPost('ta') ?? ''));
		$postedPdf = (string)($this->request->getPost('pdf_path') ?? '');
		if ($postedTa === '' && preg_match('/dda_master_(\d{4})\.pdf/i', $postedPdf, $mYr)) {
			$postedTa = $mYr[1];
		}
		$adminTa = (int)($postedTa ?: ($this->session->get('admin_ta') ?: date('Y')));
		// Default tahun_data sel yang disinkronkan dari buku PDF tahun $adminTa adalah N-1 ($adminTa - 1)
		$taDefault = ($adminTa >= 1900 && $adminTa <= 2100) ? ($adminTa - 1) : (int)date('Y');

		$payload = [];
		$skippedEmptyCount = 0;
		foreach ($cells as $c) {
			$idB = (int)($c['id_baris_item'] ?? ($c['b'] ?? 0));
			$idK = (int)($c['id_karakteristik_item'] ?? ($c['k'] ?? 0));
			$idP = (int)($c['id_periode_item'] ?? ($c['p'] ?? 0));
			$rawVal = $c['nilai'] ?? null;
			$simbol = $c['simbol'] ?? null;
			$cTahun = (int)($c['tahun_data'] ?? ($c['t'] ?? ($this->request->getPost('tahun_data') ?: 0)));
			$tahunData = ($cTahun >= 1900 && $cTahun <= 2100) ? $cTahun : $taDefault;

			if ($idP > 190000000) {
				$tahunData = intdiv($idP, 100000);
				$idP       = $idP % 100000;
			} elseif ($idP >= 1900 && $idP <= 2100) {
				$tahunData = $idP;
				$idP       = 0;
			}

			// Guard anti-hapus data: jika nilai dari PDF null/kosong (ekstraksi PDF gagal), JANGAN menimpa angka di DB!
			if ($rawVal === null || (is_string($rawVal) && trim($rawVal) === '')) {
				$skippedEmptyCount++;
				continue;
			}

			$rawStr = is_string($rawVal) ? trim($rawVal) : (is_numeric($rawVal) ? (string)$rawVal : '');
			$rawStrLower = strtolower($rawStr);
			$dashTokens = ['-', '–', '—', '−', "\u{2212}", "\u{2011}", "\u{2015}"];
			$dotTokens  = ['...', '…', "\u{2026}", 'na', 'n.a', 'n.a.', 'n/a'];

			if (in_array($rawStr, $dashTokens, true)) {
				// Simbol BPS '-' (Nihil / Nol) -> simpan nilai = 0.0, simbol = '-'
				$nilai = 0.0;
				$simbol = '-';
				$jmlDesimal = 0;
			} elseif (in_array($rawStrLower, $dotTokens, true)) {
				// Simbol BPS '...' / 'NA' (Data belum tersedia) -> simpan nilai = null, simbol = '...'
				$nilai = null;
				$simbol = '...';
				$jmlDesimal = null;
			} else {
				// Cek format angka riil
				$cleanRaw = $rawStr;
				if (preg_match('/^-?\d{1,3}(?:\.\d{3})+(?:,\d+)?$/', $cleanRaw)) {
					$cleanRaw = str_replace('.', '', $cleanRaw);
					$cleanRaw = str_replace(',', '.', $cleanRaw);
				} elseif (preg_match('/^-?\d+,\d+$/', $cleanRaw)) {
					$cleanRaw = str_replace(',', '.', $cleanRaw);
				} elseif (preg_match('/^-?\d{1,3}(?:,\d{3})+(?:\.\d+)?$/', $cleanRaw)) {
					$cleanRaw = str_replace(',', '', $cleanRaw);
				}

				if (is_numeric($cleanRaw)) {
					$nilai = (float)$cleanRaw;
					if (abs($nilai) < 0.0000001) {
						// Angka riil 0 -> Simbol BPS '-'
						$nilai = 0.0;
						$simbol = '-';
						$jmlDesimal = 0;
					} else {
						// Angka riil non-nol -> simbol dibersihkan (null)
						$simbol = null;
						if (abs($nilai - round($nilai)) > 0.00001) {
							$vStr = (string)$nilai;
							$jmlDesimal = (strpos($vStr, '.') !== false) ? min(4, strlen(rtrim(explode('.', $vStr)[1], '0'))) : 2;
						} else {
							$jmlDesimal = 0;
						}
					}
				} else {
					$nilai = null;
					$simbol = $rawStr !== '' ? $rawStr : null;
					$jmlDesimal = null;
				}
			}

			$payload[] = [
				'id_baris_item'         => $idB,
				'id_karakteristik_item' => $idK,
				'id_periode_item'       => $idP,
				'tahun_data'            => $tahunData,
				'nilai'                 => $nilai,
				'simbol'                => $simbol,
				'jumlah_desimal'        => $jmlDesimal,
			];
		}

		if (empty($payload)) {
			return $this->response->setJSON([
				'status'              => 'error',
				'saved_count'         => 0,
				'skipped_empty_count' => $skippedEmptyCount,
				'message'             => 'Tidak ada nilai valid dari PDF untuk disimpan (sel PDF kosong dilewati agar tidak menimpa data database).'
			]);
		}

		// Deteksi presisi desimal jika ada data desimal pecahan
		$maxDetectedDec = 0;
		foreach ($payload as $pItem) {
			if (!empty($pItem['jumlah_desimal']) && (int)$pItem['jumlah_desimal'] > $maxDetectedDec) {
				$maxDetectedDec = (int)$pItem['jumlah_desimal'];
			}
		}
		if ($maxDetectedDec > 0 && $indObj) {
			if ((int)$indObj->desimal === 0 || (int)$indObj->desimal === -1) {
				$this->db->table('m_indikator_tabel')->where('id', $idIndikator)->update(['desimal' => $maxDetectedDec]);
			}
		}

		$affected = $mDinamis->batchUpsertNilai($idIndikator, $payload, $taDefault);

		$savedYearsInPayload = array_values(array_unique(array_filter(array_map(function ($p) {
			return (int)($p['tahun_data'] ?? 0);
		}, $payload), function ($y) {
			return $y >= 1900 && $y <= 2100;
		})));

		// Verifikasi read-back langsung dari MySQL untuk memastikan data benar-benar ter-commit permanen
		$verifiedDbCount = 0;
		if (!empty($savedYearsInPayload)) {
			$verifiedDbCount = (int)$this->db->table('t_nilai_dinamis')
				->where('id_indikator', $idIndikator)
				->whereIn('tahun_data', $savedYearsInPayload)
				->where('(nilai IS NOT NULL OR (simbol IS NOT NULL AND simbol != \'\'))', null, false)
				->countAllResults();
		}

		if ($affected > 0) {
			$uploaderName = $this->session->get('admin_nama') ?: ($this->session->get('admin_user') ?: 'Administrator');
			$catatan = "Diunggah oleh {$uploaderName} pada " . date('d/m/Y H:i');

			$indRow = $mDinamis->find($idIndikator);
			if ($indRow && !empty($indRow->id_tabel)) {
				$idMasterTabel = (int)$indRow->id_tabel;
				// Pastikan seluruh tahun_data yang baru disimpan selalu terdaftar di tahun_tampil (termasuk saat awalnya baru 1 tahun)
				if (!empty($savedYearsInPayload)) {
					$curTampil = !empty($indRow->tahun_tampil)
						? array_values(array_filter(array_map('intval', explode(',', (string)$indRow->tahun_tampil))))
						: [];
					$mergedTampil = array_values(array_unique(array_merge($curTampil, $savedYearsInPayload)));
					sort($mergedTampil);
					$newTampilStr = implode(',', $mergedTampil);
					if ($newTampilStr !== (string)($indRow->tahun_tampil ?? '')) {
						$this->db->table('m_indikator_tabel')->where('id', $idIndikator)->update(['tahun_tampil' => $newTampilStr]);
					}
				}

				// Catat status pemeriksaan pada tahun buku publikasi ($adminTa), bukan tahun data ($taDefault), agar terisolasi per tahun buku!
				$mDinamis->upsertStatusTahunan($idMasterTabel, $adminTa, [
					'is_periksa'      => 1,
					'catatan_periksa' => $catatan
				]);

				// Perbarui HANYA snapshot dda_db_{$adminTa}.json, dda_matched_{$adminTa}.json & dda_state_{$adminTa}.json milik tahun buku yang sedang aktif
				$dynInfoAfter = $mDinamis->exportSingleDynamicTable($idMasterTabel, $adminTa);
				$rawNoStr = (string)(($indRow->no_tabel ?? '') !== '' ? $indRow->no_tabel : ($masterTblRow->no_tabel ?? ''));
				$cleanNo = trim(preg_replace('/^(?:tabel|table)\s*/i', '', $rawNoStr));
				$cleanNo = rtrim($cleanNo, '.');

				$dbJsonPath = WRITEPATH . "uploads/dda_db_{$adminTa}.json";
				if (file_exists($dbJsonPath)) {
					$rawJson = @file_get_contents($dbJsonPath);
					$dbList = json_decode($rawJson, true);
					if (is_array($dbList) && $dynInfoAfter) {
						$updated = false;
						foreach ($dbList as &$dbItem) {
							$curClean = trim(preg_replace('/^(?:tabel|table)\s*/i', '', $dbItem['nomor_tabel'] ?? ''));
							$curClean = rtrim($curClean, '.');
							if ((int)($dbItem['id_db'] ?? 0) === $idMasterTabel || ($cleanNo !== '' && $curClean === $cleanNo)) {
								$dbItem['dynamic_empty'] = false;
								$dbItem['dynamic_grid']  = $dynInfoAfter['dynamic_grid'] ?? [];
								$dbItem['template_grid'] = $dynInfoAfter['template_grid'] ?? [];
								$dbItem['cell_coords']   = $dynInfoAfter['cell_coords'] ?? [];
								$dbItem['cell_count']    = $dynInfoAfter['cell_count'] ?? count($dynInfoAfter['cell_coords'] ?? []);
								$updated = true;
								break;
							}
						}
						unset($dbItem);
						if ($updated) {
							$this->writeJsonAtomic($dbJsonPath, $dbList, JSON_UNESCAPED_UNICODE);
						}
					}
				}

				// Sinkronkan juga db_sig & dynamic_empty pada dda_matched_{$adminTa}.json agar refresh halaman tidak me-reset status menjadi 'unverified'
				$matchedJsonPath = WRITEPATH . "uploads/dda_matched_{$adminTa}.json";
				if (file_exists($matchedJsonPath)) {
					$masterData = json_decode((string)@file_get_contents($matchedJsonPath), true);
					if (is_array($masterData)) {
						$listKey = isset($masterData['matched_in_pdf']) ? 'matched_in_pdf' : (isset($masterData['matched_tables']) ? 'matched_tables' : null);
						if ($listKey !== null && is_array($masterData[$listKey])) {
							foreach ($masterData[$listKey] as &$mItem) {
								$mIdDb = (int)($mItem['id_db'] ?? 0);
								$mClean = rtrim(trim(preg_replace('/^(?:tabel|table)\s*/i', '', (string)($mItem['nomor_tabel'] ?? ''))), '.');
								if ($mIdDb === $idMasterTabel || ($cleanNo !== '' && $mClean === $cleanNo)) {
									$mItem['dynamic_empty'] = false;
									break;
								}
							}
							unset($mItem);
						}
						$masterData['db_sig'] = $this->getDynamicConfigSignature((string)$adminTa);
						$this->writeJsonAtomic($matchedJsonPath, $masterData, JSON_UNESCAPED_UNICODE);
					}
				}

				$stateJsonPath = WRITEPATH . "uploads/dda_state_{$adminTa}.json";
				$pdfVerifyPath = ($postedPdf !== '' && file_exists($postedPdf)) ? $postedPdf : (WRITEPATH . "uploads/dda_master_{$adminTa}.pdf");
				if (!empty($cleanNo)) {
					$verifiedEntry = null;
					if (file_exists($pdfVerifyPath) && file_exists($dbJsonPath)) {
						$compareScript = FCPATH . '../python_engine/compare_table.py';
						$pyBin = $this->getPythonBin();
						$cmdVerify = "{$pyBin} " . escapeshellarg($compareScript) . " " . escapeshellarg($pdfVerifyPath) . " " . escapeshellarg($dbJsonPath) . " " . escapeshellarg($cleanNo) . " 0.0 " . escapeshellarg((string)$idMasterTabel) . " 2>&1";
						$verRes = $this->decodePythonJsonOutput(@shell_exec($cmdVerify));
						if ($verRes !== null) {
							$verifiedEntry = $this->buildStateEntryFromVerifyResult($cleanNo, $verRes, (string)$idMasterTabel);
						}
					}

					$stateData = file_exists($stateJsonPath) ? (json_decode(@file_get_contents($stateJsonPath), true) ?? []) : [];
					if ($verifiedEntry !== null) {
						$stateData[$cleanNo] = $verifiedEntry;
						$this->writeJsonAtomic($stateJsonPath, $stateData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
					} elseif (isset($stateData[$cleanNo]) && is_array($stateData[$cleanNo])) {
						$stateData[$cleanNo]['id_db'] = (string)$idMasterTabel;
						$stateData[$cleanNo]['updated_at'] = date('Y-m-d H:i:s');
						$stateData[$cleanNo]['updated_epoch'] = round(microtime(true), 4);
						$this->writeJsonAtomic($stateJsonPath, $stateData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
					}
				}
			}
		}

		return $this->response->setJSON([
			'status'              => 'success',
			'saved_count'         => $affected,
			'verified_db_count'   => $verifiedDbCount,
			'skipped_empty_count' => $skippedEmptyCount,
			'message'             => "Berhasil menyinkronkan {$affected} sel angka dari PDF ke Tabel Dinamis (terverifikasi {$verifiedDbCount} sel tersimpan permanen di database)."
		]);
	}

	/**
	 * Mengonfigurasi Tabel Dinamis secara otomatis (One-Click Auto-Config) dari struktur tabel di PDF Buku DDA.
	 * Mencocokkan atau membuat Master Dimensi (Baris, Karakteristik Kolom, Periode) secara cerdas,
	 * merakit m_indikator_tabel, mengaktifkan is_dynamic = 1, dan opsional langsung mengisi nilai sel dari PDF.
	 */
	/**
	 * Menghasilkan konfigurasi layout otomatis untuk tabel API Satudata berdasarkan standar layout PDF.
	 * Menyembunyikan kolom metadata (tahun, kode wilayah), memformat kolom wilayah (Kabupaten/Kota),
	 * mengubah kolom metrik menjadi Title Case yang rapi, dan menyusun pivot jika berdimensi waktu.
	 */
	public function get_auto_layout_config()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Unauthorized']);
		}
		if (!$this->isPdfSyncToDbEnabled()) {
			return $this->response->setStatusCode(403)->setJSON([
				'status'  => 'error',
				'message' => 'Fitur Auto-Layout dinonaktifkan pada lingkungan ini (DDA_ALLOW_PDF_SYNC_TO_DB=false).'
			]);
		}

		$idDb = (int)$this->request->getPost('id_db');
		$nomorTabel = trim((string)$this->request->getPost('nomor_tabel'));
		$ta = (string)($this->request->getPost('ta') ?: ($this->session->get('admin_ta') ?: '2026'));

		$row = null;
		if ($this->db->tableExists('m_list_tabel')) {
			if ($idDb > 0) {
				$row = $this->db->query("
					SELECT m.id, m.id as id_tabel, m.no_tabel, ka.link_api as link_tabel, ka.config_tabel, m.judul_ind, m.judul_en
					FROM m_list_tabel m
					LEFT JOIN m_konfigurasi_api ka ON ka.id_tabel = m.id
					WHERE m.id = ?
					LIMIT 1
				", [$idDb])->getRowArray();
			}
			if (!$row && $nomorTabel !== '') {
				$cleanNo = trim(preg_replace('/^(?:tabel|table)\s*/i', '', $nomorTabel));
				$row = $this->db->query("
					SELECT m.id, m.id as id_tabel, m.no_tabel, ka.link_api as link_tabel, ka.config_tabel, m.judul_ind, m.judul_en
					FROM m_list_tabel m
					LEFT JOIN m_konfigurasi_api ka ON ka.id_tabel = m.id
					WHERE TRIM(m.no_tabel) = ? OR TRIM(REPLACE(m.no_tabel, 'Tabel ', '')) = ?
					LIMIT 1
				", [$cleanNo, $cleanNo])->getRowArray();
			}
		}

		if (!$row) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Data tabel tidak ditemukan di database.']);
		}

		$linkTabel = (string)($row['link_tabel'] ?? '');
		if (empty($linkTabel) || (strpos($linkTabel, 'view_portal_tabel') === false && strpos($linkTabel, 'satudata') === false)) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Tabel ini bukan merupakan tabel sumber API Satudata.']);
		}

		// Extract API ID
		preg_match('/id=([^&]+)/i', $linkTabel, $matches);
		$idApi = isset($matches[1]) ? trim($matches[1]) : '';
		if (empty($idApi)) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'ID API tidak ditemukan pada link tabel.']);
		}

		// Call live API
		$apiIds = explode(',', $idApi);
		$firstId = trim($apiIds[0]);
		if (strpos($firstId, '?') !== false) $firstId = explode('?', $firstId)[0];
		if (strpos($firstId, 'data/') !== false) $firstId = explode('data/', $firstId)[1];
		$firstId = trim($firstId, '/ ');

		$url = "https://satudata.jatengprov.go.id/api/v1/data/{$firstId}?peruntukan=DDA";
		$apiRes = $this->callApi2($url);

		$rows = [];
		if (isset($apiRes['data']) && is_array($apiRes['data'])) {
			$rows = $apiRes['data'];
		} elseif (is_array($apiRes) && isset($apiRes[0])) {
			$rows = $apiRes;
		}

		if (empty($rows)) {
			return $this->response->setJSON([
				'status'      => 'empty',
				'nomor_tabel' => $row['no_tabel'],
				'judul_tabel' => $row['judul_ind'],
				'id_db'       => (int)$row['id'],
				'id_api'      => $idApi,
				'message'     => 'API Satu Data mengembalikan 0 baris data dari server provinsi (data masih kosong).'
			]);
		}

		$firstRow = $rows[0];
		$baseKeys = array_keys($firstRow);

		// Build smart config
		$ignoreCols = ['id', 'tahun', 'tahun_data', 'year', 'periode', 'kode_wilayah', 'kode_kabupatenkota', 'kode_bps', 'kode_kemendagri', 'urutan'];
		$lowerKeys = array_map('strtolower', $baseKeys);
		$hasIndicator = in_array('indikator', $lowerKeys) || in_array('jenis_koperasi', $lowerKeys) || in_array('jenis_usaha', $lowerKeys);
		$hasNilai = in_array('nilai', $lowerKeys) || in_array('jumlah', $lowerKeys) || in_array('jmlh', $lowerKeys);
		$hasWilayah = in_array('nama_wilayah', $lowerKeys) || in_array('nama_kabupatenkota', $lowerKeys) || in_array('kabupaten_kota', $lowerKeys);

		$columns = [];
		$pivot = [
			'enabled' => false,
			'row' => [],
			'col' => [],
			'val' => [],
			'total_row' => true,
			'only_total' => false,
			'total_col' => false,
			'metric_first' => false,
			'metrics_as_row' => false,
			'prefix' => '',
			'prefix_en' => '',
			'mappings' => new \stdClass(),
			'mapping_order' => []
		];

		$groupByRegion = $hasWilayah;

		if ($hasIndicator && $hasNilai && !$hasWilayah) {
			$valCandidates = ['nilai', 'jumlah', 'jmlh', 'total', 'volume_usaha', 'modal_sendiri', 'modal_luar'];
			$valCols = array_values(array_filter($baseKeys, function($k) use ($valCandidates) {
				return in_array(strtolower($k), $valCandidates);
			}));
			if (empty($valCols)) $valCols = [end($baseKeys)];

			$catCandidates = array_values(array_filter($baseKeys, function($k) use ($ignoreCols, $valCols) {
				return !in_array(strtolower($k), $ignoreCols) && !in_array($k, $valCols);
			}));

			$rowCol = $catCandidates[0] ?? $baseKeys[0];
			$colCol = in_array('tahun_data', $baseKeys) ? 'tahun_data' : ($catCandidates[1] ?? 'tahun_data');

			$pivot['enabled'] = true;
			$pivot['row'] = [$rowCol];
			$pivot['col'] = [$colCol];
			$pivot['val'] = $valCols;

			foreach ($baseKeys as $k) {
				$columns[] = [
					'key' => $k,
					'label_id' => $this->formatTitleLabel($k),
					'label_en' => '',
					'visible' => true,
					'format' => in_array($k, $valCols) ? 'number' : 'text'
				];
			}
		} else {
			// Cek apakah tabel ini memiliki mapping otomatis dari PDF buku DDA
			$matchedJsonPath = WRITEPATH . "uploads/dda_matched_{$ta}.json";
			$pdfPath = WRITEPATH . "uploads/dda_master_{$ta}.pdf";
			$matchedPages = [];
			$cleanNo = trim(preg_replace('/^(?:tabel|table)\s*/i', '', $row['no_tabel'] ?? ''));

			if (file_exists($matchedJsonPath)) {
				$mJson = @file_get_contents($matchedJsonPath);
				$mData = json_decode($mJson, true);
				$matchedList = $mData['matched_in_pdf'] ?? $mData['matched_tables'] ?? [];
				foreach ($matchedList as $mItem) {
					if (trim($mItem['nomor_tabel'] ?? '') === $cleanNo) {
						$matchedPages = $mItem['pages'] ?? [];
						break;
					}
				}
			}

			$pdfMappedColumns = null;
			if (!empty($matchedPages) && file_exists($pdfPath)) {
				$pythonScript = FCPATH . '../python_engine/auto_config_pdf.py';
				$pyBin = $this->getPythonBin();
				$b64Pages = base64_encode(json_encode(array_values($matchedPages)));
				$b64Keys  = base64_encode(json_encode(array_values($baseKeys)));
				$targetYearArg = escapeshellarg((string)((int)$ta - 1));
				$cmd = "{$pyBin} " . escapeshellarg($pythonScript) . " " . escapeshellarg($pdfPath) . " " . escapeshellarg($b64Pages) . " " . escapeshellarg($b64Keys) . " " . $targetYearArg . " 2>&1";
				$rawOut = (string)@shell_exec($cmd);
				if (preg_match('/===JSON_START===(.*?)===JSON_END===/s', $rawOut, $mJson)) {
					$decoded = json_decode($mJson[1], true);
					if (is_array($decoded) && !empty($decoded)) {
						$pdfMappedColumns = $decoded;
					}
				}
			}

			if (!empty($pdfMappedColumns)) {
				$columns = $pdfMappedColumns;
			} else {
				foreach ($baseKeys as $k) {
					$kLower = strtolower($k);
					if (in_array($kLower, $ignoreCols)) {
						$columns[] = [
							'key' => $k,
							'label_id' => $k,
							'label_en' => '',
							'visible' => false,
							'format' => 'number'
						];
					} elseif (in_array($kLower, ['nama_wilayah', 'nama_kabupatenkota', 'kabupaten_kota', 'wilayah'])) {
						$columns[] = [
							'key' => $k,
							'label_id' => 'Kabupaten/Kota',
							'label_en' => 'Regency/Municipality',
							'visible' => true,
						'format' => 'text'
						];
					} else {
						$fmtTitle = $this->formatTitleLabel($k);
						$columns[] = [
							'key' => $k,
							'label_id' => $fmtTitle,
							'label_en' => $this->translateLabelEn($fmtTitle),
							'visible' => true,
							'format' => 'number'
						];
					}
				}
			}
		}

		$smartConfig = [
			'columns' => $columns,
			'pivot' => $pivot,
			'merge_datasets' => false,
			'show_total_col' => false,
			'show_group_total' => false,
			'group_by_region' => $groupByRegion
		];

		// Take first 6 rows for preview
		$previewRows = array_slice($rows, 0, 6);

		return $this->response->setJSON([
			'status'         => 'success',
			'nomor_tabel'    => $row['no_tabel'],
			'judul_tabel'    => $row['judul_ind'],
			'id_db'          => (int)$row['id'],
			'id_api'         => $idApi,
			'total_api_rows' => count($rows),
			'config'         => $smartConfig,
			'preview_rows'   => $previewRows
		]);
	}

	private function translateLabelEn(string $labelId): string
	{
		if (strpos($labelId, ' || ') !== false) {
			$parts = explode(' || ', $labelId);
			$enParts = array_map([$this, 'translateLabelEn'], $parts);
			return implode(' || ', $enParts);
		}

		$dict = [
			'Kabupaten/Kota' => 'Regency/Municipality',
			'Tenaga Medis' => 'Medical Personnel',
			'Psikologi Klinis' => 'Clinical Psychologists',
			'Tenaga Keperawatan' => 'Nursing Personnel',
			'Tenaga Kebidanan' => 'Midwifery Personnel',
			'Tenaga Kefarmasian' => 'Pharmaceutical Personnel',
			'Tenaga Kesehatan Masyarakat' => 'Public Health Personnel',
			'Tenaga Kesehatan Lingkungan' => 'Environmental Health Personnel',
			'Tenaga Gizi' => 'Nutritionists',
			'Tenaga Keterapisan Fisik' => 'Physical Therapists',
			'Tenaga Keteknisian Medis' => 'Medical Technicians',
			'Tenaga Teknik Biomedika' => 'Biomedical Engineering Personnel',
			'Tenaga Kesehatan Tradisional' => 'Traditional Health Personnel',
			'Jumlah Rusak Berat' => 'Number of Heavily Damaged',
			'Jumlah Rusak Sedang' => 'Number of Moderately Damaged',
			'Jumlah Rusak Ringan' => 'Number of Lightly Damaged',
			'Milik Pemerintah' => 'Government Owned',
			'Kementerian Kesehatan' => 'Ministry of Health',
			'Pemerintah Provinsi' => 'Provincial Government',
			'Provinsi' => 'Province',
			'Pemerintah Kabupaten/Kota' => 'Regency/Municipality Government',
			'Polri' => 'Indonesian Police',
			'Kementerian Lain' => 'Other Ministry',
			'Kementrian Lain' => 'Other Ministry',
			'Swasta' => 'Non Government / Private',
			'Bukan Milik Pemerintah' => 'Non Government',
			'Tempat Tidur' => 'Beds',
			'Rumah Sakit' => 'Hospital',
			'Puskesmas' => 'Public Health Center',
			'Klinik' => 'Clinic',
			'Dokter' => 'Doctor',
			'Perawat' => 'Nurse',
			'Bidan' => 'Midwife',
			'Jumlah' => 'Total',
			'Sub Jumlah' => 'Sub Total',
			'Total' => 'Total',
			'Laki-Laki' => 'Male',
			'Perempuan' => 'Female',
			'Luas Panen' => 'Harvested Area',
			'Produksi' => 'Production',
			'Produktivitas' => 'Productivity',
			'Nilai' => 'Value',
			'Volume Usaha' => 'Business Volume',
			'Modal Sendiri' => 'Own Capital',
			'Modal Luar' => 'External Capital',
			'Persentase' => 'Percentage',
			'Panti Asuhan' => 'Orphanage',
			'Anak Yang Diasuh' => 'Children Under Care',
			'Jumlah Panti Asuhan' => 'Number of Orphanages',
			'Jumlah Anak Yang Diasuh' => 'Number of Children Under Care'
		];

		$trimmed = trim($labelId);
		if (isset($dict[$trimmed])) return $dict[$trimmed];

		// Case-insensitive lookup
		foreach ($dict as $k => $v) {
			if (strcasecmp($trimmed, $k) === 0) return $v;
		}

		// Pattern heuristics
		if (preg_match('/^Tenaga\s+(.*)$/i', $trimmed, $m)) {
			return trim($m[1]) . ' Personnel';
		}
		if (preg_match('/^Jumlah\s+(.*)$/i', $trimmed, $m)) {
			return 'Number of ' . trim($m[1]);
		}

		return '';
	}

	private function formatTitleLabel(string $key): string
	{
		$k = str_replace('_', ' ', $key);
		$k = preg_replace('/\bribu rupiah\b/i', '(Ribu Rupiah)', $k);
		$k = preg_replace('/\bjuta rupiah\b/i', '(Juta Rupiah)', $k);
		$k = preg_replace('/\brs\b/i', 'Rumah Sakit', $k);
		$words = explode(' ', $k);
		$titleWords = array_map(function($w) {
			if (preg_match('/^\(.*\)$/', $w)) return $w;
			return ucfirst(strtolower($w));
		}, $words);
		return implode(' ', $titleWords);
	}

	public function auto_config_tabel_pdf()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Unauthorized']);
		}
		if (!$this->isPdfSyncToDbEnabled()) {
			return $this->response->setStatusCode(403)->setJSON([
				'status'  => 'error',
				'message' => 'Fitur Auto-Konfigurasi & Isi Data PDF dinonaktifkan pada lingkungan ini (DDA_ALLOW_PDF_SYNC_TO_DB=false).'
			]);
		}

		$nomorTabel = trim((string)$this->request->getPost('nomor_tabel'));
		$idDb       = (int)$this->request->getPost('id_db');
		$pagesRaw   = $this->request->getPost('pages');
		$judulPdf   = trim((string)$this->request->getPost('judul_pdf'));
		$autoFill   = (int)$this->request->getPost('auto_fill');
		$ta         = (string)($this->request->getPost('ta') ?: ($this->session->get('admin_ta') ?: date('Y')));

		if ($nomorTabel === '') {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Nomor tabel wajib diisi.']);
		}

		$pages = is_array($pagesRaw) ? $pagesRaw : (json_decode((string)$pagesRaw, true) ?? []);
		$pdfPath = WRITEPATH . "uploads/dda_master_{$ta}.pdf";
		if (!file_exists($pdfPath)) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'File Master PDF belum tersedia.']);
		}

		// 1. Cari entri tabel di master tabel m_list_tabel (atau buat otomatis jika belum ada)
		$cleanNo = trim(preg_replace('/^(?:tabel|table)\s*/i', '', $nomorTabel));
		$cleanNo = rtrim($cleanNo, '.');

		$tabelRow = null;
		if ($idDb > 0) {
			$tabelRow = $this->db->query("
				SELECT m.id, m.no_tabel, m.judul_ind, m.judul_en, m.id_unitkerja
				FROM m_list_tabel m
				WHERE m.id = ?
			", [$idDb])->getRow();
		}
		if (!$tabelRow) {
			$candidates = $this->db->query("
				SELECT m.id, m.no_tabel, m.judul_ind, m.judul_en, m.id_unitkerja
				FROM m_list_tabel m
				WHERE (TRIM(m.no_tabel) = ? OR TRIM(REPLACE(m.no_tabel, 'Tabel ', '')) = ?)
			", [$cleanNo, $cleanNo])->getResult();

			if ($judulPdf !== '' && !empty($candidates)) {
				$normTitle = function (string $t): string {
					$t = mb_strtolower($t, 'UTF-8');
					$t = preg_replace('/\b(19|20)\d{2}\b/', ' ', $t);
					$t = preg_replace('/\b(tabel|table|di|provinsi|jawa|tengah|dan|serta|atau|menurut|tahunan|bulanan)\b/u', ' ', $t);
					$t = preg_replace('/[^a-z0-9\s]/', ' ', $t);
					return trim(preg_replace('/\s+/', ' ', $t));
				};
				$pdfNorm = $normTitle($judulPdf);
				$pdfToks = array_values(array_filter(explode(' ', $pdfNorm), function ($w) {
					return strlen($w) >= 3;
				}));
				$bestCand = null;
				$bestScore = 0.0;
				foreach ($candidates as $cand) {
					$dbNorm = $normTitle((string)$cand->judul_ind);
					$dbToks = array_values(array_filter(explode(' ', $dbNorm), function ($w) {
						return strlen($w) >= 3;
					}));
					$pct = 0.0;
					if ($pdfNorm !== '' && $dbNorm !== '') {
						similar_text($pdfNorm, $dbNorm, $pct);
					}
					$union = array_unique(array_merge($pdfToks, $dbToks));
					$inter = array_intersect($pdfToks, $dbToks);
					$jaccard = !empty($union) ? (count($inter) / count($union)) * 100.0 : 0.0;
					$score = max($pct, $jaccard);
					if ($score > $bestScore) {
						$bestScore = $score;
						$bestCand = $cand;
					}
				}
				// Hanya pakai ulang entri m_list_tabel jika topiknya memang sama (>= 50%); cegah tabrakan nomor tabel bergeser lintas tahun
				if ($bestScore >= 50.0) {
					$tabelRow = $bestCand;
				}
			} elseif (!empty($candidates)) {
				$tabelRow = $candidates[0];
			}
		}

		if (!$tabelRow) {
			// Tabel belum terdaftar di m_list_tabel -> Daftarkan otomatis
			$titleInd = $judulPdf !== '' ? $judulPdf : "Tabel {$cleanNo}";
			$this->db->table('m_list_tabel')->insert([
				'no_tabel'     => $cleanNo,
				'judul_ind'    => $titleInd,
				'judul_en'     => $titleInd,
				'id_unitkerja' => 'bps',
				'kondef'       => '-',
				'jenis_sumber' => 'dinamis',
			]);
			$newMasterId = (int)$this->db->insertID();
			$tabelRow = (object)[
				'id'           => $newMasterId,
				'no_tabel'     => $cleanNo,
				'judul_ind'    => $titleInd,
				'judul_en'     => $titleInd,
				'id_unitkerja' => 'bps',
			];
		}

		$idMasterTabel = (int)$tabelRow->id;

		// Jika pages kosong, ambil dari dda_matched_{ta}.json
		if (empty($pages)) {
			$matchedPath = WRITEPATH . "uploads/dda_matched_{$ta}.json";
			if (file_exists($matchedPath)) {
				$mData = json_decode(@file_get_contents($matchedPath), true);
				foreach (($mData['unregistered_in_db'] ?? []) as $uRow) {
					if (($uRow['nomor_tabel'] ?? '') === $cleanNo && !empty($uRow['pages'])) {
						$pages = $uRow['pages'];
						break;
					}
				}
			}
		}

		if (empty($pages)) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Halaman PDF untuk tabel ini tidak ditemukan.']);
		}

		// 2. Jalankan Python extractor auto_config_pdf.py
		$pythonScript = FCPATH . '../python_engine/auto_config_pdf.py';
		$pyBin = $this->getPythonBin();
		$cmd = "{$pyBin} " . escapeshellarg($pythonScript) . " " . escapeshellarg($pdfPath) . " " . escapeshellarg(json_encode(array_values($pages))) . " 2>&1";
		$rawOut = (string)@shell_exec($cmd);

		$ext = null;
		if (preg_match('/===JSON_START===(.*?)===JSON_END===/s', $rawOut, $mJson)) {
			$ext = json_decode($mJson[1], true);
		}
		if (!is_array($ext) || ($ext['status'] ?? '') !== 'success') {
			$errMsg = $ext['message'] ?? 'Gagal mengekstrak struktur tabel dari PDF.';
			return $this->response->setJSON(['status' => 'error', 'message' => $errMsg]);
		}

		$mDinamis = new \App\Models\M_tabeldinamis();

		// 3. Resolusi Dimensi Baris (Kabupaten/Kota vs Kustom)
		$idBarisKelompok = null;
		$konfigurasiTotal = $ext['konfigurasi_total'] ?? 'default';

		if (!empty($ext['is_kabkota'])) {
			$idBarisKelompok = 1; // Master Kabupaten/Kota Jawa Tengah
		} elseif (!empty($ext['rows'])) {
			$rawRows = $ext['rows'];
			// Jika baris terakhir adalah baris total yang sudah ditangani konfigurasi_total, jangan duplikasi di item
			if ($konfigurasiTotal !== 'default' && count($rawRows) > 1) {
				$lastInd = strtolower(trim($rawRows[count($rawRows) - 1]['ind'] ?? ''));
				if (strpos($lastInd, 'jawa tengah') !== false || in_array($lastInd, ['jumlah', 'total', 'jumlah/total'], true)) {
					array_pop($rawRows);
				}
			}

			// Cek apakah sudah ada kelompok baris dengan daftar item yang sama
			$targetRowNorms = array_map(function ($r) {
				return mb_strtolower(trim(preg_replace('/^\d+\.\s*/', '', $r['ind'] ?? '')));
			}, $rawRows);

			$allBarisItems = $this->db->query("SELECT id_kelompok, nama_baris_ind FROM m_baris_item ORDER BY id_kelompok ASC, no_urut ASC")->getResultArray();
			$barisByKel = [];
			foreach ($allBarisItems as $bi) {
				$barisByKel[(int)$bi['id_kelompok']][] = mb_strtolower(trim(preg_replace('/^\d+\.\s*/', '', $bi['nama_baris_ind'])));
			}
			foreach ($barisByKel as $kid => $kNorms) {
				if (count($kNorms) === count($targetRowNorms) && count($kNorms) > 0) {
					$matches = 0;
					foreach ($kNorms as $idx => $kn) {
						if ($kn === $targetRowNorms[$idx]) {
							$matches++;
						}
					}
					if (($matches / count($kNorms)) >= 0.85) {
						$idBarisKelompok = $kid;
						break;
					}
				}
			}

			if (!$idBarisKelompok) {
				$rhInd = trim($ext['row_header']['ind'] ?? 'Rincian');
				$rhEn  = trim($ext['row_header']['en'] ?? 'Description');
				$namaKelBaris = mb_substr("{$rhInd} (Tabel {$cleanNo})", 0, 190);
				$idBarisKelompok = $mDinamis->saveBarisKelompok([
					'nama_kelompok_ind' => $namaKelBaris,
					'nama_kelompok_en'  => mb_substr("{$rhEn} (Table {$cleanNo})", 0, 190),
					'judul_baris_ind'   => mb_substr($rhInd, 0, 190),
					'judul_baris_en'    => mb_substr($rhEn, 0, 190),
				]);
				$barisPayload = [];
				foreach ($rawRows as $idx => $rItem) {
					$barisPayload[] = [
						'nama_baris_ind'  => $rItem['ind'],
						'nama_baris_en'   => $rItem['en'] ?: $rItem['ind'],
						'level_indentasi' => 0,
						'no_urut'         => $idx + 1,
					];
				}
				$mDinamis->syncBarisItems($idBarisKelompok, $barisPayload);
			}
		}

		// 4. Resolusi Dimensi Periode
		$idPeriodeKelompok = null;
		$tipePeriode = 'tahunan';
		$periods = $ext['periods'] ?? [];
		$isAllYearNumbers = !empty($periods) && empty(array_filter($periods, function($p) {
			return !preg_match('/^\d{4}$/', trim((string)$p));
		}));
		$isAllAcademicYears = !empty($periods) && empty(array_filter($periods, function($p) {
			return !preg_match('/^(\d{4})\s*\/\s*(\d{4})$/', trim((string)$p));
		}));
		$tahunTampilPdf = null;

		if ($isAllYearNumbers) {
			$tipePeriode = 'tahunan';
			$idPeriodeKelompok = null;
			$tahunTampilPdf = implode(',', array_map('intval', $periods));
		} elseif ($isAllAcademicYears) {
			$tipePeriode = 'tahun_ajaran';
			$idPeriodeKelompok = null;
			$startYrs = array_map(function($p) {
				return (int)substr(trim((string)$p), 0, 4);
			}, $periods);
			$tahunTampilPdf = implode(',', $startYrs);
		} elseif (!empty($periods)) {
			$targetPerNorm = array_map(function ($p) {
				return mb_strtolower(trim((string)$p));
			}, $periods);

			$allPerItems = $this->db->query("SELECT id_kelompok, nama_periode_ind FROM m_periode_item ORDER BY id_kelompok ASC, no_urut ASC")->getResultArray();
			$perByKel = [];
			foreach ($allPerItems as $pi) {
				$perByKel[(int)$pi['id_kelompok']][] = mb_strtolower(trim($pi['nama_periode_ind']));
			}
			foreach ($perByKel as $pid => $pNorms) {
				if ($pNorms === $targetPerNorm) {
					$idPeriodeKelompok = $pid;
					break;
				}
			}

			if (!$idPeriodeKelompok) {
				$namaKelPer = mb_substr('Periode ' . implode(', ', $periods) . " (Tabel {$cleanNo})", 0, 190);
				$idPeriodeKelompok = $mDinamis->savePeriodeKelompok([
					'nama_kelompok_ind' => $namaKelPer,
					'nama_kelompok_en'  => $namaKelPer,
					'judul_periode_ind' => 'Periode',
					'judul_periode_en'  => 'Period',
				]);
				$perPayload = [];
				foreach ($periods as $idx => $pVal) {
					$perPayload[] = [
						'nama_periode_ind' => (string)$pVal,
						'nama_periode_en'  => (string)$pVal,
						'no_urut'          => $idx + 1,
					];
				}
				$mDinamis->syncPeriodeItems($idPeriodeKelompok, $perPayload);
			}
			$tipePeriode = 'custom';
		}

		// 5. Resolusi Dimensi Karakteristik (Kolom)
		$idKarakteristikKelompok = null;
		$karItems = $ext['karakteristik'] ?? [];
		if (!empty($karItems)) {
			$targetKarNorms = array_map(function ($k) {
				$parts = array_map('trim', explode('||', mb_strtolower($k['item_ind'] ?? '')));
				return implode('|', $parts);
			}, $karItems);

			$allKarItems = $this->db->query("SELECT id_kelompok, grup_induk_ind, grup_sub_ind, item_ind FROM m_karakteristik_item ORDER BY id_kelompok ASC, no_urut ASC")->getResultArray();
			$karByKel = [];
			foreach ($allKarItems as $ki) {
				$pParts = array_filter([
					trim(mb_strtolower($ki['grup_induk_ind'] ?? '')),
					trim(mb_strtolower($ki['grup_sub_ind'] ?? '')),
					trim(mb_strtolower($ki['item_ind'] ?? '')),
				], function ($v) { return $v !== ''; });
				$karByKel[(int)$ki['id_kelompok']][] = implode('|', $pParts);
			}
			foreach ($karByKel as $kid => $kNorms) {
				if (count($kNorms) === count($targetKarNorms) && count($kNorms) > 0) {
					$matches = 0;
					foreach ($kNorms as $idx => $kn) {
						$tn = $targetKarNorms[$idx] ?? '';
						$isMatch = ($kn === $tn);
						if (!$isMatch) {
							$knIsTotal = (strpos($kn, 'jumlah') !== false || strpos($kn, 'total') !== false);
							$tnHasPlus = (strpos($tn, '+') !== false);
							$knHasPlus = (strpos($kn, '+') !== false);
							$tnIsTotal = (strpos($tn, 'jumlah') !== false || strpos($tn, 'total') !== false);
							if (($knIsTotal && $tnHasPlus) || ($knHasPlus && $tnIsTotal)) {
								$isMatch = true;
							}
						}
						if ($isMatch) {
							$matches++;
						}
					}
					if (($matches / count($kNorms)) >= 0.85) {
						$idKarakteristikKelompok = $kid;
						break;
					}
				}
			}

			if (!$idKarakteristikKelompok) {
				$sampleLabels = array_slice(array_map(function ($k) {
					return str_replace(' || ', ' - ', $k['item_ind']);
				}, $karItems), 0, 3);
				$namaKelKar = mb_substr(implode(', ', $sampleLabels) . " (Tabel {$cleanNo})", 0, 190);
				$idKarakteristikKelompok = $mDinamis->saveKarakteristikKelompok([
					'nama_kelompok_ind' => $namaKelKar,
					'nama_kelompok_en'  => $namaKelKar,
				]);
				$karPayload = [];
				foreach ($karItems as $idx => $kItem) {
					$karPayload[] = [
						'item_ind' => $kItem['item_ind'],
						'item_en'  => $kItem['item_en'] ?: $kItem['item_ind'],
						'no_urut'  => $idx + 1,
					];
				}
				$mDinamis->syncKarakteristikItems($idKarakteristikKelompok, $karPayload);
			}
		}

		$dimCount = ($idBarisKelompok ? 1 : 0) + ($idKarakteristikKelompok ? 1 : 0) + (($idPeriodeKelompok || $tipePeriode === 'tahunan' || $tipePeriode === 'tahun_ajaran') ? 1 : 0);
		if ($dimCount < 2) {
			return $this->response->setJSON([
				'status'  => 'error',
				'message' => 'Struktur tabel PDF tidak memiliki minimal 2 dimensi (Baris & Kolom/Periode). Silakan gunakan Konfigurasi Manual.'
			]);
		}

		// 6. Simpan m_indikator_tabel & aktifkan jenis_sumber = dinamis di m_list_tabel
		$now = date('Y-m-d H:i:s');
		$idMasterTabel = (int)$tabelRow->id;
		$idTahunTabel  = $idDb > 0 ? $idDb : $idMasterTabel;
		$existingInd = $mDinamis->where('id_tabel', $idMasterTabel)->first();
		$mergedTahunTampil = $tahunTampilPdf;
		if ($existingInd && !empty($existingInd->tahun_tampil)) {
			$oldYears = array_values(array_filter(array_map('trim', explode(',', (string)$existingInd->tahun_tampil)), function ($y) {
				return (bool)preg_match('/^\d{4}$/', $y);
			}));
			$newYears = !empty($tahunTampilPdf)
				? array_values(array_filter(array_map('trim', explode(',', (string)$tahunTampilPdf)), function ($y) {
					return (bool)preg_match('/^\d{4}$/', $y);
				}))
				: [];
			if (count($oldYears) > 1 || count($newYears) > 1) {
				$combined = array_values(array_unique(array_merge($oldYears, $newYears)));
				sort($combined, SORT_NUMERIC);
				if (!empty($combined)) {
					$mergedTahunTampil = implode(',', $combined);
				}
			} else {
				// Tabel 1 tahun: pertahankan tahun tertinggi agar tidak berubah menjadi multi-tahun
				$combined = array_values(array_unique(array_merge($oldYears, $newYears)));
				if (!empty($combined)) {
					rsort($combined, SORT_NUMERIC);
					$mergedTahunTampil = (string)$combined[0];
				}
			}
		}
		$indPayload = [
			'id_tabel'                  => $idMasterTabel,
			'no_tabel'                  => $tabelRow->no_tabel ?: $cleanNo,
			'judul_ind'                 => $tabelRow->judul_ind,
			'judul_en'                  => $tabelRow->judul_en,
			'id_unitkerja'              => $tabelRow->id_unitkerja ?: 'bps',
			'id_karakteristik_kelompok' => $idKarakteristikKelompok,
			'id_baris_kelompok'         => $idBarisKelompok,
			'tipe_periode'              => $tipePeriode ?? 'tahunan',
			'id_periode_kelompok'       => $idPeriodeKelompok,
			'posisi_hirarki'            => $ext['posisi_hirarki'] ?? 'kolom_atas',
			'tingkat_kolom'             => 'semua',
			'konfigurasi_total'         => $konfigurasiTotal,
			'format_nomor_baris'        => 'none',
			'desimal'                   => isset($ext['desimal']) ? (int)$ext['desimal'] : 0,
			'tahun_tampil'              => $mergedTahunTampil,
			'updated_at'                => $now,
		];

		if ($existingInd) {
			$idIndikator = (int)$existingInd->id;
			$mDinamis->update($idIndikator, $indPayload);
		} else {
			$indPayload['created_at'] = $now;
			$mDinamis->insert($indPayload);
			$idIndikator = (int)$this->db->insertID();
		}

		$this->db->table('m_list_tabel')->where('id', $idMasterTabel)->update(['jenis_sumber' => 'dinamis']);
		$mDinamis->upsertStatusTahunan($idMasterTabel, (int)$ta, []);

		// 7. Update dda_db_{ta}.json, dda_matched_{ta}.json, dan dda_state_{ta}.json secara langsung
		$dbJsonPath      = WRITEPATH . "uploads/dda_db_{$ta}.json";
		$matchedJsonPath = WRITEPATH . "uploads/dda_matched_{$ta}.json";
		$stateJsonPath   = WRITEPATH . "uploads/dda_state_{$ta}.json";

		$dynInfo = $mDinamis->exportSingleDynamicTable($idMasterTabel, (int)$ta);
		$formattedJudul = function_exists('format_judul_tabel')
			? format_judul_tabel($tabelRow->judul_ind, $ta)
			: $tabelRow->judul_ind;

		if (file_exists($dbJsonPath)) {
			$dbList = json_decode(@file_get_contents($dbJsonPath), true) ?? [];
			$foundInDbJson = false;
			foreach ($dbList as &$dbItem) {
				if ((int)($dbItem['id_db'] ?? 0) === $idTahunTabel || trim($dbItem['nomor_tabel'] ?? '') === $cleanNo) {
					$dbItem['id_db']         = $idTahunTabel;
					$dbItem['id_indikator']  = $idIndikator;
					$dbItem['nomor_tabel']   = $cleanNo;
					$dbItem['judul_tabel']   = $formattedJudul;
					$dbItem['is_dynamic']    = 1;
					$dbItem['source_type']   = 'dinamis';
					$dbItem['dynamic_empty'] = $dynInfo ? (bool)$dynInfo['dynamic_empty'] : true;
					$dbItem['dynamic_grid']  = $dynInfo ? ($dynInfo['dynamic_grid'] ?? []) : [];
					$dbItem['template_grid'] = $dynInfo ? ($dynInfo['template_grid'] ?? []) : [];
					$dbItem['cell_coords']   = $dynInfo ? ($dynInfo['cell_coords'] ?? []) : [];
					$foundInDbJson = true;
					break;
				}
			}
			unset($dbItem);
			if (!$foundInDbJson) {
				$dbList[] = [
					'id_db'         => $idTahunTabel,
					'id_indikator'  => $idIndikator,
					'nomor_tabel'   => $cleanNo,
					'judul_tabel'   => $formattedJudul,
					'link_tabel'    => '-',
					'is_dynamic'    => 1,
					'source_type'   => 'dinamis',
					'dynamic_empty' => $dynInfo ? (bool)$dynInfo['dynamic_empty'] : true,
					'dynamic_grid'  => $dynInfo ? ($dynInfo['dynamic_grid'] ?? []) : [],
					'template_grid' => $dynInfo ? ($dynInfo['template_grid'] ?? []) : [],
					'cell_coords'   => $dynInfo ? ($dynInfo['cell_coords'] ?? []) : [],
				];
			}
			@file_put_contents($dbJsonPath, json_encode($dbList, JSON_UNESCAPED_UNICODE));
		}

		$newMatchedEntry = [
			'nomor_tabel'   => $cleanNo,
			'id_db'         => (string)$idTahunTabel,
			'judul_db'      => $formattedJudul,
			'judul_pdf'     => $judulPdf ?: $formattedJudul,
			'pages'         => array_values($pages),
			'similarity'    => 100.0,
			'link_tabel'    => '-',
			'source_type'   => 'dinamis',
			'is_dynamic'    => 1,
			'dynamic_empty' => true,
		];

		$stateEntry = [
			'status'      => 'api_empty',
			'match_count' => 0,
			'diff_count'  => 0,
			'reason'      => 'Data nilai Tabel Dinamis belum diisi di database.',
			'updated_at'  => date('Y-m-d H:i:s'),
		];

		$filledCellsCount = 0;

		// 8. Jika auto_fill = 1, langsung ekstrak angka dari PDF dan simpan ke t_nilai_dinamis
		if ($autoFill === 1 && file_exists($dbJsonPath)) {
			$compareScript = FCPATH . '../python_engine/compare_table.py';
			$pyBin = $this->getPythonBin();
			$cmdVerify = "{$pyBin} " . escapeshellarg($compareScript) . " " . escapeshellarg($pdfPath) . " " . escapeshellarg($dbJsonPath) . " " . escapeshellarg($cleanNo) . " 0.0 2>&1";
			$outVerify = @shell_exec($cmdVerify);
			$verRes = $outVerify ? json_decode(mb_convert_encoding($outVerify, 'UTF-8', 'UTF-8'), true) : null;

			if (is_array($verRes) && !empty($verRes['autofill_cells'])) {
				$taDataFallback = ((int)$ta >= 1901) ? ((int)$ta - 1) : (int)$ta;
				$upsertCells = [];
				foreach ($verRes['autofill_cells'] as $ac) {
					$bId = (int)($ac['id_baris_item'] ?? 0);
					$kId = (int)($ac['id_karakteristik_item'] ?? 0);
					$pId = (int)($ac['id_periode_item'] ?? 0);
					$tahunDataCell = (int)($ac['tahun_data'] ?? $taDataFallback);
					if ($pId > 190000000) {
						$tahunDataCell = intdiv($pId, 100000);
						$pId           = $pId % 100000;
					} elseif ($pId >= 1900 && $pId <= 2100) {
						$tahunDataCell = $pId;
						$pId           = 0;
					}
					if ($bId >= 0 && $kId >= 0) {
						$cRaw = $ac['nilai'] ?? null;
						$cRawStr = is_string($cRaw) ? trim($cRaw) : (is_numeric($cRaw) ? (string)$cRaw : '');
						$dashTokens = ['-', '–', '—', '−', "\u{2212}", "\u{2011}", "\u{2015}"];
						$dotTokens  = ['...', '…', "\u{2026}", 'na', 'n.a', 'n.a.', 'n/a'];

						if (in_array($cRawStr, $dashTokens, true)) {
							$cVal = 0.0;
							$cSimb = '-';
						} elseif (in_array($cRawStr, $dotTokens, true) || $cRawStr === '') {
							$cVal = null;
							$cSimb = '...';
						} elseif (is_numeric($cRaw)) {
							$cNum = (float)$cRaw;
							if (abs($cNum) < 0.0000001) {
								$cVal = 0.0;
								$cSimb = '-';
							} else {
								$cVal = $cNum;
								$cSimb = null;
							}
						} else {
							$cVal = null;
							$cSimb = $cRawStr !== '' ? $cRawStr : null;
						}

						$upsertCells[] = [
							'id_baris_item'         => $bId,
							'id_karakteristik_item' => $kId,
							'id_periode_item'       => $pId > 0 ? $pId : 0,
							'tahun_data'            => $tahunDataCell,
							'nilai'                 => $cVal,
							'simbol'                => $cSimb,
						];
					}
				}
				if (!empty($upsertCells)) {
					$filledCellsCount = $mDinamis->batchUpsertNilai($idIndikator, $upsertCells, $taDataFallback);
					if ($filledCellsCount > 0) {
						$uploaderName = $this->session->get('admin_nama') ?: ($this->session->get('admin_user') ?: 'Administrator');
						$catatan = "Diunggah oleh {$uploaderName} pada " . date('d/m/Y H:i');
						$mDinamis->upsertStatusTahunan($idMasterTabel, (int)$ta, [
							'is_periksa'      => 1,
							'catatan_periksa' => $catatan
						]);
					}
					// Perbarui snapshot dda_db_{ta}.json dengan nilai yang baru diisi
					$dynInfoAfter = $mDinamis->exportSingleDynamicTable($idMasterTabel, (int)$ta);
					$dbList = json_decode(@file_get_contents($dbJsonPath), true) ?? [];
					foreach ($dbList as &$dbItem) {
						if ((int)($dbItem['id_db'] ?? 0) === $idMasterTabel || trim($dbItem['nomor_tabel'] ?? '') === $cleanNo) {
							$dbItem['dynamic_empty'] = false;
							$dbItem['dynamic_grid']  = $dynInfoAfter['dynamic_grid'] ?? [];
							break;
						}
					}
					unset($dbItem);
					$this->writeJsonAtomic($dbJsonPath, $dbList, JSON_UNESCAPED_UNICODE);

					$newMatchedEntry['dynamic_empty'] = false;

					// Verifikasi ulang untuk mendapatkan status match resmi
					$outVerify2 = @shell_exec($cmdVerify);
					$verRes2 = $this->decodePythonJsonOutput($outVerify2);
					if ($verRes2 !== null) {
						$stateEntry = $this->buildStateEntryFromVerifyResult($cleanNo, $verRes2, (string)$idMasterTabel);
					}
				}
			}
		}

		// Update dda_matched_{ta}.json (pindahkan dari unregistered_in_db ke matched_in_pdf)
		if (file_exists($matchedJsonPath)) {
			$mData = json_decode(@file_get_contents($matchedJsonPath), true) ?? [];
			if (isset($mData['unregistered_in_db']) && is_array($mData['unregistered_in_db'])) {
				$mData['unregistered_in_db'] = array_values(array_filter($mData['unregistered_in_db'], function ($u) use ($cleanNo) {
					return trim($u['nomor_tabel'] ?? '') !== $cleanNo;
				}));
				$mData['unregistered_count'] = count($mData['unregistered_in_db']);
			}
			$listKey = isset($mData['matched_in_pdf']) ? 'matched_in_pdf' : 'matched_tables';
			$mList = $mData[$listKey] ?? [];
			$alreadyInMatched = false;
			foreach ($mList as &$mItem) {
				if (trim($mItem['nomor_tabel'] ?? '') === $cleanNo) {
					$mItem = $newMatchedEntry;
					$alreadyInMatched = true;
					break;
				}
			}
			unset($mItem);
			if (!$alreadyInMatched) {
				$mList[] = $newMatchedEntry;
			}
			$mData[$listKey] = $mList;
			$mData['matched_count'] = count($mList);
			$mData['db_sig'] = $this->getDynamicConfigSignature($ta);
			$this->writeJsonAtomic($matchedJsonPath, $mData, JSON_UNESCAPED_UNICODE);
		}

		// Update dda_state_{ta}.json
		if (!isset($stateEntry['updated_epoch'])) {
			$stateEntry['updated_epoch'] = round(microtime(true), 4);
		}
		$stateData = file_exists($stateJsonPath) ? (json_decode(@file_get_contents($stateJsonPath), true) ?? []) : [];
		$stateData[$cleanNo] = $stateEntry;
		$this->writeJsonAtomic($stateJsonPath, $stateData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

		$msg = $filledCellsCount > 0
			? "Tabel {$cleanNo} berhasil dikonfigurasi otomatis dari PDF dan {$filledCellsCount} sel angka langsung terisi!"
			: "Tabel {$cleanNo} berhasil dikonfigurasi otomatis menjadi Tabel Dinamis (Status: Data Kosong)!";

		return $this->response->setJSON([
			'status'        => 'success',
			'message'       => $msg,
			'matched_entry' => $newMatchedEntry,
			'state_entry'   => $stateEntry,
			'filled_cells'  => $filledCellsCount,
		]);
	}

	/**
	 * Menampilkan berkas PDF Master secara inline untuk fitur Split-View di Modal Audit.
	 */
	public function serve_master_pdf()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setStatusCode(403)->setBody('Unauthorized');
		}

		$ta = $this->request->getGet('ta') ?? $this->session->get('admin_ta') ?? date('Y');
		$ta = preg_replace('/[^0-9]/', '', (string)$ta) ?: date('Y');
		$pdfPath = WRITEPATH . "uploads/dda_master_{$ta}.pdf";

		if (!file_exists($pdfPath)) {
			return $this->response->setStatusCode(404)->setBody('File PDF Master tidak ditemukan.');
		}

		$size = filesize($pdfPath);
		return $this->response
			->setHeader('Content-Type', 'application/pdf')
			->setHeader('Content-Disposition', 'inline; filename="dda_master_' . $ta . '.pdf"')
			->setHeader('Accept-Ranges', 'bytes')
			->setHeader('Content-Length', (string)$size)
			->setBody(file_get_contents($pdfPath));
	}

	/**
	 * Merender dan menyajikan halaman spesifik dari PDF Master sebagai gambar PNG resolusi tinggi.
	 * Sangat andal untuk Split-View / Preview di browser tanpa memicu forced download atau kendala plugin browser.
	 */
	public function serve_pdf_page()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setStatusCode(403)->setBody('Unauthorized');
		}

		$ta = $this->request->getGet('ta') ?? $this->session->get('admin_ta') ?? date('Y');
		$ta = preg_replace('/[^0-9]/', '', (string)$ta) ?: date('Y');
		$page = (int)($this->request->getGet('page') ?? 1);
		if ($page < 1) $page = 1;
		$dpi = (int)($this->request->getGet('dpi') ?? 150);
		if ($dpi < 72 || $dpi > 300) $dpi = 150;

		$pdfPath = WRITEPATH . "uploads/dda_master_{$ta}.pdf";
		if (!file_exists($pdfPath)) {
			return $this->response->setStatusCode(404)->setBody('File PDF Master tidak ditemukan.');
		}

		$cacheDir = WRITEPATH . 'cache/pdf_pages/';
		if (!is_dir($cacheDir)) {
			mkdir($cacheDir, 0777, true);
		}
		$cacheFile = $cacheDir . "dda_{$ta}_p{$page}_{$dpi}.png";

		$pdfMtime = @filemtime($pdfPath) ?: 0;
		$needRender = !file_exists($cacheFile) || filesize($cacheFile) === 0 || (filemtime($cacheFile) < $pdfMtime);
		if ($needRender) {
			$pythonScript = FCPATH . '../python_engine/render_pdf_page.py';
			$pyBin = $this->getPythonBin();
			$cmd = "{$pyBin} " . escapeshellarg($pythonScript) . " --pdf " . escapeshellarg($pdfPath) . " --page " . (int)$page . " --output " . escapeshellarg($cacheFile) . " --dpi " . (int)$dpi . " 2>&1";
			$out = shell_exec($cmd);

			clearstatcache(true, $cacheFile);
			if (!file_exists($cacheFile) || filesize($cacheFile) === 0) {
				log_message('error', 'Gagal render halaman PDF: ' . ($out ?? ''));
				return $this->response->setStatusCode(500)->setBody('Gagal merender halaman PDF.');
			}
		}

		return $this->response
			->setHeader('Content-Type', 'image/png')
			->setHeader('Cache-Control', 'public, max-age=86400')
			->setBody(file_get_contents($cacheFile));
	}

	/**
	 * Mengekspor Laporan Rekapitulasi Global hasil pencocokan & verifikasi seluruh tabel ke Excel (.xls).
	 */
	public function export_rekap_matching()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}

		$ta = $this->request->getGet('ta') ?? $this->session->get('admin_ta') ?? '2026';
		$ta = preg_replace('/[^0-9]/', '', (string)$ta) ?: '2026';
		$source = strtolower(trim((string)($this->request->getGet('source') ?? 'all')));
		if (!in_array($source, ['api', 'dinamis', 'all'], true)) {
			$source = 'all';
		}
		$suffix = '';
		if ($source === 'api') {
			$suffix = '_API';
		} elseif ($source === 'dinamis') {
			$suffix = '_Dinamis';
		}

		$uploadPath = WRITEPATH . 'uploads/';
		$canonicalExcel = $uploadPath . "Rekap_Tabel_Selisih_DDA_{$ta}{$suffix}.xlsx";
		if (file_exists($canonicalExcel) && filesize($canonicalExcel) > 5000) {
			return $this->response->download($canonicalExcel, null)->setFileName("Rekap_Tabel_Selisih_DDA_{$ta}{$suffix}.xlsx");
		}

		// Cek jika ada file generate sebelumnya dengan timestamp
		$recentFiles = glob($uploadPath . "Rekap_Tabel_Selisih_DDA_{$ta}{$suffix}_*.xlsx");
		if (!empty($recentFiles)) {
			usort($recentFiles, function($a, $b) {
				return filemtime($b) - filemtime($a);
			});
			$latest = $recentFiles[0];
			if (file_exists($latest) && filesize($latest) > 5000) {
				@copy($latest, $canonicalExcel);
				return $this->response->download($latest, null)->setFileName("Rekap_Tabel_Selisih_DDA_{$ta}{$suffix}.xlsx");
			}
		}

		// Jika belum ada file, arahkan ke halaman matching_pdf dengan trigger untuk generate di modal
		return redirect()->to("admin/matching_pdf?ta={$ta}&source={$source}&trigger_export=1");
	}

	/**
	 * Mengecek status ketersediaan file Rekap Global Excel (.xlsx) dan status worker background
	 */
	public function ajax_check_rekap_excel()
	{
		$ta = $this->request->getGetPost('ta') ?? $this->session->get('admin_ta') ?? '2026';
		$ta = preg_replace('/[^0-9]/', '', (string)$ta) ?: '2026';
		$source = strtolower(trim((string)($this->request->getGetPost('source') ?? 'all')));
		if (!in_array($source, ['api', 'dinamis', 'all'], true)) {
			$source = 'all';
		}
		$suffix = '';
		if ($source === 'api') {
			$suffix = '_API';
		} elseif ($source === 'dinamis') {
			$suffix = '_Dinamis';
		}

		$uploadPath = WRITEPATH . 'uploads/';
		$canonicalExcel = $uploadPath . "Rekap_Tabel_Selisih_DDA_{$ta}{$suffix}.xlsx";
		$progressJson = $uploadPath . "dda_export_progress_{$ta}" . ($suffix ? strtolower($suffix) : '') . ".json";

		$exists = file_exists($canonicalExcel) && filesize($canonicalExcel) > 5000;
		$mtimeStr = $exists ? date('d M Y H:i', filemtime($canonicalExcel)) : null;
		$fileSizeKb = $exists ? round(filesize($canonicalExcel) / 1024, 1) : 0;

		$isRunning = false;
		$percent = 0;
		$curTable = '';
		if (file_exists($progressJson)) {
			$pData = json_decode(@file_get_contents($progressJson), true) ?? [];
			$isRunning = !empty($pData['is_running']);
			$percent = $pData['percent'] ?? 0;
			$curTable = $pData['current_table'] ?? '';
			if ($isRunning && !empty($pData['updated_at']) && (time() - $pData['updated_at'] > 600)) {
				$isRunning = false;
			}
		}

		return $this->response->setJSON([
			'status' => 'success',
			'source' => $source,
			'file_exists' => $exists,
			'filesize_kb' => $fileSizeKb,
			'updated_at' => $mtimeStr,
			'is_running' => $isRunning,
			'percent' => $percent,
			'current_table' => $curTable,
			'download_url' => base_url("admin/export_rekap_matching?ta={$ta}&source={$source}")
		]);
	}

	/**
	 * Memulai background worker untuk menyusun Rekap Global Excel Multi-Sheet
	 */
	public function start_export_rekap()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized']);
		}

		$ta = $this->request->getPost('ta') ?? $this->session->get('admin_ta') ?? '2026';
		$ta = preg_replace('/[^0-9]/', '', (string)$ta) ?: '2026';
		$source = strtolower(trim((string)($this->request->getPost('source') ?? 'all')));
		if (!in_array($source, ['api', 'dinamis', 'all'], true)) {
			$source = 'all';
		}
		$suffix = '';
		if ($source === 'api') {
			$suffix = '_API';
		} elseif ($source === 'dinamis') {
			$suffix = '_Dinamis';
		}

		$uploadPath = WRITEPATH . 'uploads/';
		$pdfMaster = $uploadPath . "dda_master_{$ta}.pdf";
		$matchedJson = $uploadPath . "dda_matched_{$ta}.json";
		$dbJson = $uploadPath . "dda_db_{$ta}.json";
		$stateJson = $uploadPath . "dda_state_{$ta}.json";
		$canonicalExcel = $uploadPath . "Rekap_Tabel_Selisih_DDA_{$ta}{$suffix}.xlsx";
		$progressJson = $uploadPath . "dda_export_progress_{$ta}" . ($suffix ? strtolower($suffix) : '') . ".json";
		$stopFile = $progressJson . '.stop';

		if (file_exists($stopFile)) {
			@unlink($stopFile);
		}

		if (!file_exists($pdfMaster) || !file_exists($matchedJson) || !file_exists($dbJson) || !file_exists($stateJson)) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'File master PDF atau data hasil verifikasi belum lengkap']);
		}

		// Pastikan tidak ada worker duplikat yang sedang berjalan untuk sumber ini
		if (file_exists($progressJson)) {
			$pData = json_decode(@file_get_contents($progressJson), true) ?? [];
			if (!empty($pData['is_running']) && !empty($pData['updated_at']) && (time() - $pData['updated_at'] < 180)) {
				return $this->response->setJSON(['status' => 'success', 'message' => 'Worker rekap sudah berjalan', 'already_running' => true]);
			}
		}

		// Inisialisasi status progress
		$initProg = [
			'status' => 'running',
			'source' => $source,
			'is_running' => true,
			'completed' => 0,
			'total' => 0,
			'percent' => 0,
			'current_table' => 'Menyiapkan proses...',
			'updated_at' => time()
		];
		@file_put_contents($progressJson, json_encode($initProg));

		$pyScript = FCPATH . "../python_engine/export_global_excel.py";
		$errLog = $uploadPath . "dda_export_stderr_{$ta}" . ($suffix ? strtolower($suffix) : '') . ".log";
		$this->runBackgroundPython($pyScript, [
			$pdfMaster,
			$matchedJson,
			$dbJson,
			$stateJson,
			$canonicalExcel,
			'0.0',
			$progressJson,
			$source
		], $errLog);

		return $this->response->setJSON(['status' => 'success', 'message' => 'Background worker rekap excel berhasil dimulai', 'source' => $source]);
	}

	/**
	 * Mengambil progres terkini dari background worker Rekap Global Excel
	 */
	public function get_export_progress()
	{
		$ta = $this->request->getGetPost('ta') ?? $this->session->get('admin_ta') ?? '2026';
		$ta = preg_replace('/[^0-9]/', '', (string)$ta) ?: '2026';
		$source = strtolower(trim((string)($this->request->getGetPost('source') ?? 'all')));
		if (!in_array($source, ['api', 'dinamis', 'all'], true)) {
			$source = 'all';
		}
		$suffix = '';
		if ($source === 'api') {
			$suffix = '_API';
		} elseif ($source === 'dinamis') {
			$suffix = '_Dinamis';
		}

		$uploadPath = WRITEPATH . 'uploads/';
		$progressJson = $uploadPath . "dda_export_progress_{$ta}" . ($suffix ? strtolower($suffix) : '') . ".json";
		$canonicalExcel = $uploadPath . "Rekap_Tabel_Selisih_DDA_{$ta}{$suffix}.xlsx";

		$prog = [
			'status' => 'idle',
			'source' => $source,
			'is_running' => false,
			'completed' => 0,
			'total' => 0,
			'percent' => 0,
			'current_table' => '',
			'file_ready' => false
		];

		if (file_exists($progressJson)) {
			$raw = @file_get_contents($progressJson);
			if (!empty($raw)) {
				$parsed = json_decode($raw, true);
				if (is_array($parsed)) {
					$prog = array_merge($prog, $parsed);
				}
			}
		}

		if (file_exists($canonicalExcel) && filesize($canonicalExcel) > 5000) {
			$prog['file_ready'] = true;
			$prog['download_url'] = base_url("admin/export_rekap_matching?ta={$ta}&source={$source}");
			$prog['filesize_kb'] = round(filesize($canonicalExcel) / 1024, 1);
			$prog['updated_at'] = date('d M Y H:i', filemtime($canonicalExcel));
		}

		return $this->response->setJSON($prog);
	}

	/**
	 * Menghentikan proses background worker Rekap Global Excel
	 */
	public function stop_export_rekap()
	{
		$ta = $this->request->getPost('ta') ?? $this->session->get('admin_ta') ?? '2026';
		$ta = preg_replace('/[^0-9]/', '', (string)$ta) ?: '2026';
		$source = strtolower(trim((string)($this->request->getPost('source') ?? 'all')));
		if (!in_array($source, ['api', 'dinamis', 'all'], true)) {
			$source = 'all';
		}
		$suffix = '';
		if ($source === 'api') {
			$suffix = '_API';
		} elseif ($source === 'dinamis') {
			$suffix = '_Dinamis';
		}

		$uploadPath = WRITEPATH . 'uploads/';
		$progressJson = $uploadPath . "dda_export_progress_{$ta}" . ($suffix ? strtolower($suffix) : '') . ".json";
		$stopFile = $progressJson . '.stop';
		@file_put_contents($stopFile, '1');

		if (file_exists($progressJson)) {
			$pData = json_decode(@file_get_contents($progressJson), true) ?? [];
			$pData['is_running'] = false;
			$pData['status'] = 'stopped';
			$pData['current_table'] = 'Dibatalkan oleh pengguna';
			@file_put_contents($progressJson, json_encode($pData));
		}

		return $this->response->setJSON(['status' => 'success', 'message' => 'Proses rekap excel berhasil dihentikan']);
	}

	/**
	 * Mengambil progres terkini dan update status tabel dari Background Worker.
	 *
	 * Dipanggil secara ringan (polling) oleh browser setiap 1.5 detik untuk memperbarui
	 * progress bar dan badge tabel secara real-time tanpa membebani server maupun klien.
	 *
	 * @return \CodeIgniter\HTTP\ResponseInterface Data progres (%) dan kumpulan status tabel
	 */
	public function get_batch_progress()
	{
		$ta = $this->request->getGetPost('ta') ?? $this->session->get('admin_ta') ?? date('Y');
		$uploadPath = WRITEPATH . 'uploads/';
		$progressJson = $uploadPath . "dda_progress_{$ta}.json";
		$stateJson = $uploadPath . "dda_state_{$ta}.json";

		$prog = [
			'is_running' => false,
			'completed' => 0,
			'total' => 0,
			'percent' => 0
		];

		if (file_exists($progressJson)) {
			$parsed = null;
			for ($attempt = 0; $attempt < 4; $attempt++) {
				$raw = @file_get_contents($progressJson);
				if (!empty($raw)) {
					$decoded = json_decode($raw, true);
					if (is_array($decoded) && isset($decoded['is_running'])) {
						$parsed = $decoded;
						break;
					}
				}
				usleep(40000); // 40ms backoff
			}

			if ($parsed) {
				$prog = $parsed;
				// Safety timeout: jika tidak ada pembaruan > 180 detik, anggap proses telah selesai
				// (diperbesar karena beberapa tabel butuh waktu lama untuk fetch API eksternal)
				if (!empty($prog['is_running']) && isset($prog['updated_at']) && (time() - $prog['updated_at']) > 180) {
					$prog['is_running'] = false;
				}
			} else {
				// File ada tapi sesaat sedang di-lock/ditulis oleh Python, pertahankan is_running true
				$prog['is_running'] = true;
			}
		}

		$stateData = [];
		if (file_exists($stateJson)) {
			for ($attempt = 0; $attempt < 3; $attempt++) {
				$rawState = @file_get_contents($stateJson);
				if (!empty($rawState)) {
					$decodedState = json_decode($rawState, true);
					if (is_array($decodedState)) {
						$stateData = $decodedState;
						break;
					}
				}
				usleep(40000);
			}
		}

		return $this->response->setJSON([
			'status' => 'success',
			'progress' => $prog,
			'batch_status' => $stateData
		]);
	}

	/**
	 * Menghentikan proses Background Batch Worker secara graceful.
	 *
	 * Membuat file sinyal `.stop` yang akan dideteksi oleh script Python untuk membatalkan
	 * antrean task yang belum dieksekusi dan menutup thread pool dengan aman.
	 *
	 * @return \CodeIgniter\HTTP\ResponseInterface Konfirmasi penghentian worker
	 */
	public function stop_batch_worker()
	{
		$ta = $this->request->getPost('ta') ?? $this->session->get('admin_ta') ?? date('Y');
		$uploadPath = WRITEPATH . 'uploads/';
		$progressJson = $uploadPath . "dda_progress_{$ta}.json";
		$stopFile = $progressJson . '.stop';

		@file_put_contents($stopFile, 'STOP');

		if (file_exists($progressJson)) {
			$raw = @file_get_contents($progressJson);
			$parsed = json_decode($raw, true);
			if ($parsed) {
				$parsed['is_running'] = false;
				@file_put_contents($progressJson, json_encode($parsed));
			}
		}

		return $this->response->setJSON(['status' => 'success', 'message' => 'Proses batch dihentikan']);
	}

	/**
	 * Mengekspor Laporan Validasi Data Tabel ke file Excel (.xlsx).
	 *
	 * Menggunakan Python script `export_excel.py` dengan format lembar kerja resmi:
	 * memuat ringkasan KPI, tabel perbandingan nilai, selisih data, serta status validasi.
	 *
	 * @return \CodeIgniter\HTTP\ResponseInterface Download stream berkas Excel
	 */
	public function export_tabel_excel()
	{
		$nomor_tabel = $this->request->getGet("nomor_tabel");
		$pdfPath = $this->resolveSafeMatchingUploadPath($this->request->getGet("pdf_path"), 'pdf');
		$dbJsonPath = $this->resolveSafeMatchingUploadPath($this->request->getGet("db_json_path"), 'json');
		$tolerance = $this->request->getGet("tolerance") ?? "0.0";
		$idDb = trim((string)($this->request->getGet("id_db") ?? ""));

		if (empty($nomor_tabel) || empty($pdfPath) || empty($dbJsonPath)) {
			return $this->response->setStatusCode(400)->setBody("Parameter tidak valid");
		}

		$ta = (string)($this->session->get('admin_ta') ?: date('Y'));
		if (preg_match('/dda_master_(\d{4})\.pdf/i', $pdfPath, $mYear)) {
			$ta = $mYear[1];
		}

		// Auto-sync matriks Tabel Dinamis untuk tahun $ta sebelum ekspor agar hasil Excel selalu akurat & sinkron dengan modal Detail
		if (file_exists($dbJsonPath)) {
			$cleanNo = rtrim(trim(preg_replace('/^(?:tabel|table)\s*/i', '', $nomor_tabel)), '.');
			$postedIdDb = (int)$idDb;
			if ($postedIdDb <= 0) {
				$matchedJsonPath = WRITEPATH . "uploads/dda_matched_{$ta}.json";
				if (file_exists($matchedJsonPath)) {
					$mData = json_decode(@file_get_contents($matchedJsonPath), true);
					foreach (($mData['matched_in_pdf'] ?? ($mData['matched_tables'] ?? [])) as $mItem) {
						if (trim((string)($mItem['nomor_tabel'] ?? '')) === trim((string)$nomor_tabel) && !empty($mItem['id_db'])) {
							$postedIdDb = (int)$mItem['id_db'];
							$idDb = (string)$postedIdDb;
							break;
						}
					}
				}
			}
			if ($postedIdDb > 0) {
				$mDinamis = new \App\Models\M_tabeldinamis();
				$dynInfo = $mDinamis->exportSingleDynamicTable($postedIdDb, (int)$ta);
				if ($dynInfo) {
					$listTables = json_decode(@file_get_contents($dbJsonPath), true);
					if (is_array($listTables)) {
						foreach ($listTables as &$item) {
							if ((int)($item['id_db'] ?? 0) === $postedIdDb) {
								$item['id_indikator']  = $dynInfo['id_indikator'] ?? null;
								$item['dynamic_empty'] = (bool)$dynInfo['dynamic_empty'];
								$item['dynamic_grid']  = $dynInfo['dynamic_grid'] ?? [];
								$item['template_grid'] = $dynInfo['template_grid'] ?? [];
								$item['cell_coords']   = $dynInfo['cell_coords'] ?? [];
								@file_put_contents($dbJsonPath, json_encode($listTables, JSON_UNESCAPED_UNICODE));
								break;
							}
						}
						unset($item);
					}
				}
			}
		}

		$cleanTable = preg_replace('/[^a-zA-Z0-9_\.]/', '_', $nomor_tabel);
		$outputFileName = "Laporan_Validasi_DDA_{$ta}_Tabel_" . $cleanTable . "_" . time() . ".xlsx";
		$outputPath = WRITEPATH . "uploads/" . $outputFileName;

		$pythonScript = FCPATH . "../python_engine/export_excel.py";
		$pyBin = $this->getPythonBin();
		$idDbArg = $idDb !== '' ? (" " . escapeshellarg($idDb)) : "";
		$command = "{$pyBin} " . escapeshellarg($pythonScript) . " " . escapeshellarg($pdfPath) . " " . escapeshellarg($dbJsonPath) . " " . escapeshellarg($nomor_tabel) . " " . escapeshellarg($outputPath) . " " . escapeshellarg($tolerance) . $idDbArg . " 2>&1";
		$output = shell_exec($command);

		if (file_exists($outputPath)) {
			return $this->response->download($outputPath, null)->setFileName("Laporan_Validasi_DDA_{$ta}_Tabel_" . $cleanTable . ".xlsx");
		} else {
			return $this->response->setStatusCode(500)->setBody("Gagal membuat file Excel: " . $output);
		}
	}

	/**
	 * Menyimpan status verifikasi batch tabel ke file state JSON.
	 *
	 * @return \CodeIgniter\HTTP\ResponseInterface Status penyimpanan
	 */
	public function save_batch_status()
	{
		$pdfPath = $this->resolveSafeMatchingUploadPath($this->request->getPost("pdf_path"), 'pdf');
		$batchData = $this->request->getPost("batch_data");

		if (empty($pdfPath) || empty($batchData)) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Parameter tidak lengkap']);
		}

		$ta = $this->session->get('admin_ta') ?? date('Y');
		if (preg_match('/dda_master_(\d{4})\.pdf/i', $pdfPath, $mYear)) {
			$ta = $mYear[1];
		}
		$statePath = WRITEPATH . "uploads/dda_state_{$ta}.json";
		$decodedIncoming = is_string($batchData) ? json_decode($batchData, true) : $batchData;
		if (!is_array($decodedIncoming)) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Format state batch tidak valid']);
		}
		$existingState = file_exists($statePath) ? (json_decode(@file_get_contents($statePath), true) ?? []) : [];
		if (!is_array($existingState)) {
			$existingState = [];
		}
		// Gabungkan state agar tidak menimpa balik hasil sinkronisasi server yang lebih baru
		$mergedState = array_merge($existingState, $decodedIncoming);
		file_put_contents($statePath, json_encode($mergedState, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);

		return $this->response->setJSON(['status' => 'success', 'message' => 'Status batch berhasil disimpan']);
	}

	/**
	 * Mengambil riwayat verifikasi batch dari file state JSON tahun aktif.
	 *
	 * @return \CodeIgniter\HTTP\ResponseInterface JSON array riwayat status tabel
	 */
	public function get_batch_status()
	{
		$ta = $this->request->getGetPost("ta") ?? $this->session->get('admin_ta') ?? date('Y');
		$statePath = WRITEPATH . "uploads/dda_state_{$ta}.json";
		if (file_exists($statePath)) {
			$data = json_decode(@file_get_contents($statePath), true);
			return $this->response->setJSON(['status' => 'success', 'data' => $data]);
		}

		return $this->response->setJSON(['status' => 'empty', 'data' => []]);
	}

	/**
	 * Normalisasi judul dimensi untuk deteksi variasi spasi, strip, garis miring, tanda kurung, dan multi-spasi.
	 * Contoh: "Tahunan 2020 - 2024" == "Tahunan 2020-2024" == "Tahunan  2020   –  2024"
	 */
	private function normalizeDimensiTitle(string $str): string
	{
		$str = mb_strtolower(trim($str), 'UTF-8');
		// Samakan semua jenis tanda hubung (en-dash, em-dash, minus) ke regular hyphen '-'
		$str = str_replace(['–', '—', '−'], '-', $str);
		// Hilangkan spasi di sekitar pemisah seperti '-', '/', '(', ')', '&'
		// Contoh: "2020 - 2024" -> "2020-2024", "Kabupaten / Kota" -> "Kabupaten/Kota"
		$str = preg_replace('/\s*([-\/\(\)&])\s*/', '$1', $str);
		// Rampingkan spasi berlebih menjadi 1 spasi
		$str = preg_replace('/\s+/', ' ', $str);
		return trim($str);
	}

	/**
	 * Pengecekan cerdas duplikasi judul dimensi pada tabel target (Karakteristik, Baris, Periode)
	 */
	private function checkDuplicateDimensi(string $table, string $nama, int $excludeId = 0): ?array
	{
		$nama = trim($nama);
		if ($nama === '') {
			return null;
		}

		$inputNorm  = $this->normalizeDimensiTitle($nama);
		$inputAlnum = preg_replace('/[^a-z0-9]/', '', $inputNorm);

		$builder = $this->db->table($table)->select('id, nama_kelompok_ind');
		if ($excludeId > 0) {
			$builder->where('id !=', $excludeId);
		}
		$rows = $builder->get()->getResult();

		foreach ($rows as $row) {
			$dbName = (string)$row->nama_kelompok_ind;
			$dbNorm = $this->normalizeDimensiTitle($dbName);

			// 1. Cek Exact Normalized (variasi spasi di sekitar strip, garis miring, simbol)
			if ($inputNorm === $dbNorm) {
				return [
					'id'            => (int)$row->id,
					'existing_name' => $dbName
				];
			}

			// 2. Cek Alphanumeric (jika tanda kurung/simbol diabaikan dan menghasilkan karakter sama)
			$dbAlnum = preg_replace('/[^a-z0-9]/', '', $dbNorm);
			if ($inputAlnum !== '' && $inputAlnum === $dbAlnum) {
				return [
					'id'            => (int)$row->id,
					'existing_name' => $dbName
				];
			}
		}

		return null;
	}

	/**
	 * =========================================================================
	 * MODUL TABEL DINAMIS: MASTER DIMENSI (SPRINT 2)
	 * Mengelola Master Karakteristik (Kolom Asimetris), Baris Bertingkat, dan Periode
	 * =========================================================================
	 */
	public function master_dimensi()
	{
		// Cek otentikasi login
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}

		if (!can('master_dimensi')) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert"><i class="bi bi-shield-x me-2"></i>Akses ditolak: Anda tidak memiliki izin untuk mengelola Master Dimensi.</div>');
			return redirect()->to('admin');
		}


		// Hak akses: hanya untuk akun BPS (Super Admin, Admin, LO, Supervisor)
		$unitkerjalogin = $this->session->get('admin_unitkerja');
		if ($unitkerjalogin != 'bps') {
			$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Akses ditolak! Menu Master Dimensi hanya dapat diakses oleh Admin dan LO BPS.</div>");
			return redirect()->to('admin');
		}

		$mTabelDinamis = new \App\Models\M_tabeldinamis();
		$action = $this->uri->segment(3);
		$param1 = $this->uri->segment(4);

		// ---------------------------------------------------------------------
		// AKSI: AJAX CHECK DUPLICATE NAMA KELOMPOK DIMENSI (REAL-TIME NORMALIZED)
		// ---------------------------------------------------------------------
		if ($action === 'ajax_check_duplicate') {
			$type = (string)$this->request->getVar('type'); // 'karakteristik' | 'baris' | 'periode'
			$nama = trim((string)$this->request->getVar('nama'));
			$id   = (int)$this->request->getVar('id');

			$tableMap = [
				'karakteristik' => 'm_karakteristik_kelompok',
				'baris'         => 'm_baris_kelompok',
				'periode'       => 'm_periode_kelompok'
			];

			if (!isset($tableMap[$type]) || $nama === '') {
				return $this->response->setJSON([
					'status' => 'success',
					'exists' => false
				]);
			}

			$duplicate = $this->checkDuplicateDimensi($tableMap[$type], $nama, $id);

			return $this->response->setJSON([
				'status'        => 'success',
				'exists'        => ($duplicate !== null),
				'existing_name' => $duplicate ? $duplicate['existing_name'] : null,
				'nama'          => $nama,
				'type'          => $type
			]);
		}

		// ---------------------------------------------------------------------
		// AKSI: KARAKTERISTIK (KOLOM & SUB-KOLOM ASIMETRIS)
		// ---------------------------------------------------------------------
		if ($action === 'add_karakteristik') {
			$nama_ind   = trim((string)$this->request->getPost('nama_kelompok_ind'));
			$nama_en    = trim((string)$this->request->getPost('nama_kelompok_en'));
			$items_ind  = trim((string)($this->request->getPost('items_text_ind') ?: $this->request->getPost('items_text')));
			$items_en   = trim((string)$this->request->getPost('items_text_en'));

			if (empty($nama_ind)) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Nama Kelompok Karakteristik wajib diisi!</div>");
				return redirect()->to('admin/master_dimensi?tab=karakteristik');
			}

			// Cek duplikasi cerdas (variasi spasi, strip, garis miring)
			$duplicate = $this->checkDuplicateDimensi('m_karakteristik_kelompok', $nama_ind);
			if ($duplicate) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Gagal: Kelompok Karakteristik '<strong>" . esc($nama_ind) . "</strong>' sudah ada / serupa dengan '<strong>" . esc($duplicate['existing_name']) . "</strong>'! Silakan gunakan kelompok yang sudah ada atau gunakan nama lain.</div>");
				return redirect()->to('admin/master_dimensi?tab=karakteristik');
			}

			$idKelompok = $mTabelDinamis->saveKarakteristikKelompok([
				'nama_kelompok_ind' => $nama_ind,
				'nama_kelompok_en'  => !empty($nama_en) ? $nama_en : null,
			]);

			if (!empty($items_ind)) {
				$lines_ind = preg_split('/\r\n|\r|\n/', $items_ind);
				$lines_en  = ($items_en !== '') ? preg_split('/\r\n|\r|\n/', $items_en) : [];
				$items = [];
				$no = 1;

				foreach ($lines_ind as $idx => $l_ind) {
					$l_ind = trim($l_ind);
					if ($l_ind === '') continue;
					$l_en = isset($lines_en[$idx]) ? trim($lines_en[$idx]) : '';
					if (preg_replace('/[\s\|]/', '', $l_en) === '') {
						$l_en = '';
					}
					$items[] = [
						'item_ind' => $l_ind,
						'item_en'  => $l_en,
						'no_urut'  => $no++,
					];
				}
				$mTabelDinamis->syncKarakteristikItems($idKelompok, $items);
			}

			ActivityLogService::record('master', 'Tambah Dimensi', "Menambahkan Kelompok Karakteristik Kolom: {$nama_ind}", [
				'target_type' => 'dimensi_karakteristik',
				'target_id'   => (string)$idKelompok,
			]);

			$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Kelompok Karakteristik Kolom '<strong>" . esc($nama_ind) . "</strong>' berhasil ditambahkan!</div>");
			return redirect()->to('admin/master_dimensi?tab=karakteristik');
		}

		if ($action === 'edt_karakteristik') {
			$id = (int)$this->request->getPost('id');
			$nama_ind = trim((string)$this->request->getPost('nama_kelompok_ind'));
			$nama_en  = trim((string)$this->request->getPost('nama_kelompok_en'));

			if (empty($id) || empty($nama_ind)) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">ID dan Nama Kelompok wajib diisi!</div>");
				return redirect()->to('admin/master_dimensi?tab=karakteristik');
			}

			// Cek duplikasi cerdas pada ID lain
			$duplicate = $this->checkDuplicateDimensi('m_karakteristik_kelompok', $nama_ind, $id);
			if ($duplicate) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Gagal: Nama Kelompok '<strong>" . esc($nama_ind) . "</strong>' serupa dengan '<strong>" . esc($duplicate['existing_name']) . "</strong>' yang sudah digunakan kelompok lain!</div>");
				return redirect()->to('admin/master_dimensi?tab=karakteristik');
			}

			$mTabelDinamis->saveKarakteristikKelompok([
				'nama_kelompok_ind' => $nama_ind,
				'nama_kelompok_en'  => !empty($nama_en) ? $nama_en : null,
			], $id);

			ActivityLogService::record('master', 'Edit Dimensi', "Memperbarui Kelompok Karakteristik Kolom: {$nama_ind}", [
				'target_type' => 'dimensi_karakteristik',
				'target_id'   => (string)$id,
			]);

			$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Kelompok Karakteristik berhasil diperbarui!</div>");
			return redirect()->to('admin/master_dimensi?tab=karakteristik');
		}

		if ($action === 'del_karakteristik') {
			$id = (int)($param1 ?: $this->request->getPost('id'));
			if ($id > 0) {
				// Cek integritas relasi: apakah dimensi ini sedang digunakan oleh tabel dinamis aktif?
				$usedCount = $this->db->table('m_indikator_tabel')
					->where('id_karakteristik_kelompok', $id)
					->countAllResults();

				if ($usedCount > 0) {
					$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Gagal: Kelompok Karakteristik ini sedang digunakan oleh <strong>{$usedCount}</strong> tabel dinamis aktif! Silakan ubah konfigurasi tabel terkait terlebih dahulu sebelum menghapus.</div>");
					return redirect()->to('admin/master_dimensi?tab=karakteristik');
				}

				$mTabelDinamis->deleteKarakteristikKelompok($id);
				ActivityLogService::record('master', 'Hapus Dimensi', "Menghapus Kelompok Karakteristik Kolom ID {$id}", [
					'status'      => 'warning',
					'target_type' => 'dimensi_karakteristik',
					'target_id'   => (string)$id,
				]);
				$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Kelompok Karakteristik berhasil dihapus!</div>");
			}
			return redirect()->to('admin/master_dimensi?tab=karakteristik');
		}

		if ($action === 'sync_karakteristik_items') {
			$idKelompok = (int)$this->request->getPost('id_kelompok');
			$items_ind  = (string)($this->request->getPost('items_text_ind') ?: $this->request->getPost('items_text'));
			$items_en   = (string)$this->request->getPost('items_text_en');
			$items_json = $this->request->getPost('items_json');

			if (empty($idKelompok)) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">ID Kelompok tidak valid!</div>");
				return redirect()->to('admin/master_dimensi?tab=karakteristik');
			}

			try {
				if (!empty($items_json)) {
					$decoded = json_decode($items_json, true);
					if (is_array($decoded) && !empty($decoded)) {
						$mTabelDinamis->syncKarakteristikFromTreeItems($idKelompok, $decoded);
						$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Item kolom karakteristik berhasil disimpan!</div>");
						return redirect()->to('admin/master_dimensi?tab=karakteristik');
					}
				}

				// Fallback jika hanya input teks biasa
				$lines_ind = preg_split('/\r\n|\r|\n/', $items_ind);
				$lines_en  = ($items_en !== '') ? preg_split('/\r\n|\r|\n/', $items_en) : [];
				$items = [];
				$no = 1;

				foreach ($lines_ind as $idx => $l_ind) {
					$l_ind = trim($l_ind);
					if ($l_ind === '') continue;
					$l_en = isset($lines_en[$idx]) ? trim($lines_en[$idx]) : '';
					if (preg_replace('/[\s\|]/', '', $l_en) === '') {
						$l_en = '';
					}
					$items[] = [
						'item_ind' => $l_ind,
						'item_en'  => $l_en,
						'no_urut'  => $no++,
					];
				}

				$mTabelDinamis->syncKarakteristikItems($idKelompok, $items);
				$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Item kolom karakteristik berhasil disimpan! (" . count($items) . " kolom)</div>");
			} catch (\Throwable $e) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">" . esc($e->getMessage()) . "</div>");
			}
			return redirect()->to('admin/master_dimensi?tab=karakteristik');
		}

		if ($action === 'get_karakteristik_items') {
			$id = (int)$param1;
			$kelompok = $mTabelDinamis->getKarakteristikKelompok($id);
			$items = $mTabelDinamis->getKarakteristikItems($id);
			$structure = $mTabelDinamis->buildColumnStructure($items);
			return $this->response->setJSON([
				'status'    => 'success',
				'kelompok'  => $kelompok,
				'items'     => $items,
				'structure' => $structure
			]);
		}

		// ---------------------------------------------------------------------
		// AKSI: BARIS BERTINGKAT (HIERARCHICAL ROWS)
		// ---------------------------------------------------------------------
		if ($action === 'add_baris') {
			$nama_ind      = trim((string)$this->request->getPost('nama_kelompok_ind'));
			$nama_en       = trim((string)$this->request->getPost('nama_kelompok_en'));
			$judul_ind     = trim((string)$this->request->getPost('judul_baris_ind'));
			$judul_en      = trim((string)$this->request->getPost('judul_baris_en'));
			$judul_sub_ind = trim((string)$this->request->getPost('judul_sub_baris_ind'));
			$judul_sub_en  = trim((string)$this->request->getPost('judul_sub_baris_en'));
			$items_ind     = trim((string)($this->request->getPost('items_text_ind') ?: $this->request->getPost('items_text')));
			$items_en      = trim((string)$this->request->getPost('items_text_en'));

			if (empty($nama_ind)) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Nama Kelompok Baris wajib diisi!</div>");
				return redirect()->to('admin/master_dimensi?tab=baris');
			}

			// Cek duplikasi cerdas (variasi spasi, strip, garis miring) pada nama pilihan master
			$duplicate = $this->checkDuplicateDimensi('m_baris_kelompok', $nama_ind);
			if ($duplicate) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Gagal: Kelompok Baris '<strong>" . esc($nama_ind) . "</strong>' sudah ada / serupa dengan '<strong>" . esc($duplicate['existing_name']) . "</strong>'! Silakan gunakan kelompok yang sudah ada atau gunakan nama lain.</div>");
				return redirect()->to('admin/master_dimensi?tab=baris');
			}

			// Fallback judul header baris jika kosong
			if (empty($judul_ind)) {
				$judul_ind = $nama_ind;
			}
			if (empty($judul_en)) {
				$judul_en = !empty($nama_en) ? $nama_en : null;
			}

			$idKelompok = $mTabelDinamis->saveBarisKelompok([
				'nama_kelompok_ind'   => $nama_ind,
				'nama_kelompok_en'    => !empty($nama_en) ? $nama_en : null,
				'judul_baris_ind'     => $judul_ind,
				'judul_baris_en'      => $judul_en,
				'judul_sub_baris_ind' => !empty($judul_sub_ind) ? $judul_sub_ind : null,
				'judul_sub_baris_en'  => !empty($judul_sub_en) ? $judul_sub_en : null,
			]);

			$items_json = $this->request->getPost('items_json');
			if (!empty($items_json)) {
				$decoded = json_decode($items_json, true);
				if (is_array($decoded) && !empty($decoded)) {
					$mTabelDinamis->syncBarisFromTreeItems($idKelompok, $decoded);
				} elseif (!empty($items_ind)) {
					$mTabelDinamis->parseBarisFromText($idKelompok, $items_ind, $items_en);
				}
			} elseif (!empty($items_ind)) {
				$mTabelDinamis->parseBarisFromText($idKelompok, $items_ind, $items_en);
			}

			ActivityLogService::record('master', 'Tambah Dimensi', "Menambahkan Kelompok Baris: {$nama_ind}", [
				'target_type' => 'dimensi_baris',
				'target_id'   => (string)$idKelompok,
			]);

			$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Kelompok Baris '<strong>" . esc($nama_ind) . "</strong>' berhasil ditambahkan!</div>");
			return redirect()->to('admin/master_dimensi?tab=baris');
		}

		if ($action === 'edt_baris') {
			$id            = (int)$this->request->getPost('id');
			$nama_ind      = trim((string)$this->request->getPost('nama_kelompok_ind'));
			$nama_en       = trim((string)$this->request->getPost('nama_kelompok_en'));
			$judul_ind     = trim((string)$this->request->getPost('judul_baris_ind'));
			$judul_en      = trim((string)$this->request->getPost('judul_baris_en'));
			$judul_sub_ind = trim((string)$this->request->getPost('judul_sub_baris_ind'));
			$judul_sub_en  = trim((string)$this->request->getPost('judul_sub_baris_en'));

			if (empty($id) || empty($nama_ind)) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">ID dan Nama Kelompok wajib diisi!</div>");
				return redirect()->to('admin/master_dimensi?tab=baris');
			}

			// Cek duplikasi cerdas pada ID lain (nama pilihan master)
			$duplicate = $this->checkDuplicateDimensi('m_baris_kelompok', $nama_ind, $id);
			if ($duplicate) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Gagal: Nama Kelompok '<strong>" . esc($nama_ind) . "</strong>' serupa dengan '<strong>" . esc($duplicate['existing_name']) . "</strong>' yang sudah digunakan kelompok lain!</div>");
				return redirect()->to('admin/master_dimensi?tab=baris');
			}

			// Fallback judul header baris jika kosong
			if (empty($judul_ind)) {
				$judul_ind = $nama_ind;
			}
			if (empty($judul_en)) {
				$judul_en = !empty($nama_en) ? $nama_en : null;
			}

			$mTabelDinamis->saveBarisKelompok([
				'nama_kelompok_ind'   => $nama_ind,
				'nama_kelompok_en'    => !empty($nama_en) ? $nama_en : null,
				'judul_baris_ind'     => $judul_ind,
				'judul_baris_en'      => $judul_en,
				'judul_sub_baris_ind' => !empty($judul_sub_ind) ? $judul_sub_ind : null,
				'judul_sub_baris_en'  => !empty($judul_sub_en) ? $judul_sub_en : null,
			], $id);

			ActivityLogService::record('master', 'Edit Dimensi', "Memperbarui Kelompok Baris: {$nama_ind}", [
				'target_type' => 'dimensi_baris',
				'target_id'   => (string)$id,
			]);

			$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Kelompok Baris berhasil diperbarui!</div>");
			return redirect()->to('admin/master_dimensi?tab=baris');
		}

		if ($action === 'del_baris') {
			$id = (int)($param1 ?: $this->request->getPost('id'));
			if ($id > 0) {
				// Cek integritas relasi: apakah dimensi ini sedang digunakan oleh tabel dinamis aktif?
				$usedCount = $this->db->table('m_indikator_tabel')
					->where('id_baris_kelompok', $id)
					->countAllResults();

				if ($usedCount > 0) {
					$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Gagal: Kelompok Baris ini sedang digunakan oleh <strong>{$usedCount}</strong> tabel dinamis aktif! Silakan ubah konfigurasi tabel terkait terlebih dahulu sebelum menghapus.</div>");
					return redirect()->to('admin/master_dimensi?tab=baris');
				}

				$mTabelDinamis->deleteBarisKelompok($id);
				ActivityLogService::record('master', 'Hapus Dimensi', "Menghapus Kelompok Baris ID {$id}", [
					'status'      => 'warning',
					'target_type' => 'dimensi_baris',
					'target_id'   => (string)$id,
				]);
				$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Kelompok Baris berhasil dihapus!</div>");
			}
			return redirect()->to('admin/master_dimensi?tab=baris');
		}

		if ($action === 'sync_baris_items') {
			$idKelompok = (int)$this->request->getPost('id_kelompok');
			$items_ind  = trim((string)($this->request->getPost('items_text_ind') ?: $this->request->getPost('items_text')));
			$items_en   = trim((string)$this->request->getPost('items_text_en'));
			$items_json = $this->request->getPost('items_json');

			if (empty($idKelompok)) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">ID Kelompok tidak valid!</div>");
				return redirect()->to('admin/master_dimensi?tab=baris');
			}

			try {
				if (!empty($items_json)) {
					$decoded = json_decode($items_json, true);
					if (is_array($decoded) && !empty($decoded)) {
						$mTabelDinamis->syncBarisFromTreeItems($idKelompok, $decoded);
						$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Item baris bertingkat berhasil disimpan!</div>");
						return redirect()->to('admin/master_dimensi?tab=baris');
					}
				}

				$mTabelDinamis->parseBarisFromText($idKelompok, $items_ind, $items_en);
				$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Item baris bertingkat berhasil disimpan!</div>");
			} catch (\Throwable $e) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">" . esc($e->getMessage()) . "</div>");
			}
			return redirect()->to('admin/master_dimensi?tab=baris');
		}

		if ($action === 'get_baris_items') {
			$id = (int)$param1;
			$kelompok = $mTabelDinamis->getBarisKelompok($id);
			$items = $mTabelDinamis->getBarisItems($id);
			$tree = $mTabelDinamis->getBarisTree($id);
			return $this->response->setJSON([
				'status'   => 'success',
				'kelompok' => $kelompok,
				'items'    => $items,
				'tree'     => $tree
			]);
		}

		// ---------------------------------------------------------------------
		// AKSI: PERIODE WAKTU
		// ---------------------------------------------------------------------
		if ($action === 'add_periode') {
			$nama_ind   = trim((string)$this->request->getPost('nama_kelompok_ind'));
			$nama_en    = trim((string)$this->request->getPost('nama_kelompok_en'));
			$items_ind  = trim((string)($this->request->getPost('items_text_ind') ?: $this->request->getPost('items_text')));
			$items_en   = trim((string)$this->request->getPost('items_text_en'));
			$year_start = (int)$this->request->getPost('year_start');
			$year_end   = (int)$this->request->getPost('year_end');
			$year_order = $this->request->getPost('year_order') ?: 'ASC';

			if (empty($nama_ind)) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Nama Kelompok Periode wajib diisi!</div>");
				return redirect()->to('admin/master_dimensi?tab=periode');
			}

			// Cek duplikasi cerdas (variasi spasi, strip, garis miring)
			$duplicate = $this->checkDuplicateDimensi('m_periode_kelompok', $nama_ind);
			if ($duplicate) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Gagal: Kelompok Periode '<strong>" . esc($nama_ind) . "</strong>' sudah ada / serupa dengan '<strong>" . esc($duplicate['existing_name']) . "</strong>'! Silakan gunakan kelompok yang sudah ada atau gunakan nama lain.</div>");
				return redirect()->to('admin/master_dimensi?tab=periode');
			}

			$judul_ind  = trim((string)$this->request->getPost('judul_periode_ind'));
			$judul_en   = trim((string)$this->request->getPost('judul_periode_en'));
			if (empty($judul_ind)) {
				$judul_ind = 'Tahun';
			}
			if (empty($judul_en)) {
				$judul_en = !empty($nama_en) ? $nama_en : 'Year';
			}

			$idKelompok = $mTabelDinamis->savePeriodeKelompok([
				'nama_kelompok_ind' => $nama_ind,
				'nama_kelompok_en'  => !empty($nama_en) ? $nama_en : null,
				'judul_periode_ind' => $judul_ind,
				'judul_periode_en'  => $judul_en,
			]);

			if (!empty($items_ind)) {
				$mTabelDinamis->parsePeriodeFromText($idKelompok, $items_ind, $items_en);
			} elseif (!empty($year_start) && !empty($year_end) && $year_end >= $year_start) {
				$mTabelDinamis->generatePeriodeYearRange($idKelompok, $year_start, $year_end, $year_order);
			}

			ActivityLogService::record('master', 'Tambah Dimensi', "Menambahkan Kelompok Periode: {$nama_ind}", [
				'target_type' => 'dimensi_periode',
				'target_id'   => (string)$idKelompok,
			]);

			$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Kelompok Periode '<strong>" . esc($nama_ind) . "</strong>' berhasil ditambahkan!</div>");
			return redirect()->to('admin/master_dimensi?tab=periode');
		}

		if ($action === 'edt_periode') {
			$id = (int)$this->request->getPost('id');
			$nama_ind = trim((string)$this->request->getPost('nama_kelompok_ind'));
			$nama_en  = trim((string)$this->request->getPost('nama_kelompok_en'));

			if (empty($id) || empty($nama_ind)) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">ID dan Nama Kelompok wajib diisi!</div>");
				return redirect()->to('admin/master_dimensi?tab=periode');
			}

			// Cek duplikasi cerdas pada ID lain
			$duplicate = $this->checkDuplicateDimensi('m_periode_kelompok', $nama_ind, $id);
			if ($duplicate) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Gagal: Nama Kelompok '<strong>" . esc($nama_ind) . "</strong>' serupa dengan '<strong>" . esc($duplicate['existing_name']) . "</strong>' yang sudah digunakan kelompok lain!</div>");
				return redirect()->to('admin/master_dimensi?tab=periode');
			}

			$judul_ind = trim((string)$this->request->getPost('judul_periode_ind'));
			$judul_en  = trim((string)$this->request->getPost('judul_periode_en'));
			if (empty($judul_ind)) {
				$judul_ind = 'Tahun';
			}
			if (empty($judul_en)) {
				$judul_en = 'Year';
			}

			$mTabelDinamis->savePeriodeKelompok([
				'nama_kelompok_ind' => $nama_ind,
				'nama_kelompok_en'  => !empty($nama_en) ? $nama_en : null,
				'judul_periode_ind' => $judul_ind,
				'judul_periode_en'  => $judul_en,
			], $id);

			ActivityLogService::record('master', 'Edit Dimensi', "Memperbarui Kelompok Periode: {$nama_ind}", [
				'target_type' => 'dimensi_periode',
				'target_id'   => (string)$id,
			]);

			$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Kelompok Periode berhasil diperbarui!</div>");
			return redirect()->to('admin/master_dimensi?tab=periode');
		}

		if ($action === 'del_periode') {
			$id = (int)($param1 ?: $this->request->getPost('id'));
			if ($id > 0) {
				$pk = $mTabelDinamis->getPeriodeKelompok($id);
				if ($pk && isset($pk->kategori_periode) && $pk->kategori_periode === 'standar') {
					$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Gagal: Kelompok Periode Standar BPS tidak dapat dihapus!</div>");
					return redirect()->to('admin/master_dimensi?tab=periode');
				}
				// Cek integritas relasi: apakah dimensi ini sedang digunakan oleh tabel dinamis aktif?
				$usedCount = $this->db->table('m_indikator_tabel')
					->where('id_periode_kelompok', $id)
					->countAllResults();

				if ($usedCount > 0) {
					$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Gagal: Kelompok Periode ini sedang digunakan oleh <strong>{$usedCount}</strong> tabel dinamis aktif! Silakan ubah konfigurasi tabel terkait terlebih dahulu sebelum menghapus.</div>");
					return redirect()->to('admin/master_dimensi?tab=periode');
				}

				$mTabelDinamis->deletePeriodeKelompok($id);
				ActivityLogService::record('master', 'Hapus Dimensi', "Menghapus Kelompok Periode ID {$id}", [
					'status'      => 'warning',
					'target_type' => 'dimensi_periode',
					'target_id'   => (string)$id,
				]);
				$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Kelompok Periode berhasil dihapus!</div>");
			}
			return redirect()->to('admin/master_dimensi?tab=periode');
		}

		if ($action === 'generate_periode_years') {
			$idKelompok = (int)$this->request->getPost('id_kelompok');
			$year_start = (int)$this->request->getPost('year_start');
			$year_end   = (int)$this->request->getPost('year_end');
			$year_order = $this->request->getPost('year_order') ?: 'ASC';

			if (empty($idKelompok) || empty($year_start) || empty($year_end)) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Rentang tahun tidak valid!</div>");
				return redirect()->to('admin/master_dimensi?tab=periode');
			}

			try {
				$mTabelDinamis->generatePeriodeYearRange($idKelompok, $year_start, $year_end, $year_order);
				$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Rentang tahun {$year_start}-{$year_end} berhasil di-generate!</div>");
			} catch (\Throwable $e) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">" . esc($e->getMessage()) . "</div>");
			}
			return redirect()->to('admin/master_dimensi?tab=periode');
		}

		if ($action === 'sync_periode_items') {
			$idKelompok = (int)$this->request->getPost('id_kelompok');
			$items_ind  = trim((string)($this->request->getPost('items_text_ind') ?: $this->request->getPost('items_text')));
			$items_en   = trim((string)$this->request->getPost('items_text_en'));
			$items_json = $this->request->getPost('items_json');

			if (empty($idKelompok)) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">ID Kelompok tidak valid!</div>");
				return redirect()->to('admin/master_dimensi?tab=periode');
			}

			try {
				if (!empty($items_json)) {
					$decoded = json_decode($items_json, true);
					if (is_array($decoded) && !empty($decoded)) {
						$mTabelDinamis->syncPeriodeFromTreeItems($idKelompok, $decoded);
						$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Item periode waktu berhasil disimpan!</div>");
						return redirect()->to('admin/master_dimensi?tab=periode');
					}
				}

				$mTabelDinamis->parsePeriodeFromText($idKelompok, $items_ind, $items_en);
				$this->session->setFlashdata("k", "<div class=\"alert alert-success\" id=\"alert\">Item periode waktu berhasil disimpan!</div>");
			} catch (\Throwable $e) {
				$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">" . esc($e->getMessage()) . "</div>");
			}
			return redirect()->to('admin/master_dimensi?tab=periode');
		}

		if ($action === 'get_periode_items') {
			$id = (int)$param1;
			$kelompok = $mTabelDinamis->getPeriodeKelompok($id);
			$items = $mTabelDinamis->getPeriodeItems($id);
			return $this->response->setJSON([
				'status'   => 'success',
				'kelompok' => $kelompok,
				'items'    => $items
			]);
		}

		// ---------------------------------------------------------------------
		// DEFAULT VIEW: LIST MASTER DIMENSI (MUAT TAB AKTIF SAJA)
		// ---------------------------------------------------------------------
		$tab = $this->request->getGet('tab') ?? 'karakteristik';
		$a['active_tab'] = in_array($tab, ['karakteristik', 'baris', 'periode'], true) ? $tab : 'karakteristik';

		$a['list_karakteristik']    = [];
		$a['list_baris']            = [];
		$a['list_periode']          = [];
		$a['total_baris_with_pipe'] = 0;

		// Hitung jumlah kelompok untuk 3 kartu statistik secara ringan tanpa memuat seluruh item tab non-aktif
		$dimensiCounts = $this->db->query("
			SELECT
				(SELECT COUNT(*) FROM m_karakteristik_kelompok) AS total_karakteristik,
				(SELECT COUNT(*) FROM m_baris_kelompok) AS total_baris,
				(SELECT COUNT(*) FROM m_periode_kelompok WHERE kategori_periode IN ('standar', 'kustom')) AS total_periode
		")->getRow();

		$a['count_karakteristik'] = (int)($dimensiCounts->total_karakteristik ?? 0);
		$a['count_baris']         = (int)($dimensiCounts->total_baris ?? 0);
		$a['count_periode']       = (int)($dimensiCounts->total_periode ?? 0);

		if ($a['active_tab'] === 'karakteristik') {
			// Sudah menyertakan total_items via LEFT JOIN COUNT
			$a['list_karakteristik']  = $mTabelDinamis->getKarakteristikKelompokAll();
			$a['count_karakteristik'] = count($a['list_karakteristik']);
		} elseif ($a['active_tab'] === 'baris') {
			// Sudah menyertakan total_items via LEFT JOIN COUNT
			$a['list_baris'] = $mTabelDinamis->getBarisKelompokAll();
			$bPipeCounts     = $mTabelDinamis->getBarisPipeCounts();
			$totalGroupsWithPipe = 0;
			foreach ($a['list_baris'] as $b) {
				$b->total_pipe = $bPipeCounts[(int)$b->id] ?? 0;
				if ($b->total_pipe > 0) {
					$totalGroupsWithPipe++;
				}
			}
			$a['total_baris_with_pipe'] = $totalGroupsWithPipe;
			$a['count_baris']           = count($a['list_baris']);
		} else {
			// Sudah menyertakan total_items via LEFT JOIN COUNT
			$a['list_periode']  = $mTabelDinamis->getPeriodeKelompokAll();
			$a['count_periode'] = count($a['list_periode']);
		}

		$a['page'] = 'l_master_dimensi';
		return view('admin/index', $a);
	}

	// =========================================================================
	// MODUL TABEL DINAMIS: GENERATOR INDIKATOR TABEL (SPRINT 3)
	// Merakit Dimensi (Kolom, Baris, Periode) dengan Tabel DDA & Live Preview
	// =========================================================================

	/**
	 * Halaman Generator Indikator Tabel & Live Matrix Preview
	 */
	public function generator_tabel($id_param = null)
	{
		// Cek otentikasi login
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}

		// Hak akses: khusus Admin BPS / Super Admin (LO tidak berwenang)
		if (!can('master_tabel')) {
			$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Akses ditolak! Generator Tabel Dinamis hanya dapat diakses oleh Admin BPS dan Super Admin.</div>");
			return redirect()->to('admin');
		}

		if (empty($id_param)) {
			return redirect()->to('admin/master_tabel');
		}

		$ta = $this->session->get('admin_ta') ?: date('Y');
		$mTabelDinamis = new \App\Models\M_tabeldinamis();
		$ctx = $mTabelDinamis->resolveTableContext($id_param, $ta);

		if (!$ctx['tabel']) {
			$this->session->setFlashdata("k", "<div class=\"alert alert-warning\" id=\"alert\">Data tabel tidak ditemukan.</div>");
			return redirect()->to('admin/master_tabel');
		}

		$tabel = $ctx['tabel'];
		$indikator = $ctx['indikator'];
		$tahunTabel = $ctx['tahun_tabel'];
		$id_master = $ctx['id_tabel'];

		// Jika indikator belum ada, buat entri kerangka default di m_indikator_tabel
		if (!$indikator) {
			$now = date('Y-m-d H:i:s');
			$mTabelDinamis->insert([
				'id_tabel'        => $id_master,
				'no_tabel'        => $tabel->no_tabel ?? ($tahunTabel->no_tabel ?? ''),
				'judul_ind'       => $tabel->judul_ind,
				'judul_en'        => $tabel->judul_en,
				'id_unitkerja'    => $tabel->id_unitkerja,
				'tipe_periode'    => 'tahunan',
				'desimal'         => -1,
				'satuan'          => null,
				'config_tampilan' => json_encode([
					'total_horizontal' => false,
					'jenis_total_horizontal' => 'sum',
					'only_total_horizontal' => false,
					'group_total_horizontal' => false,
					'total_vertikal' => true,
					'jenis_total_vertikal' => 'default',
					'label_total_kustom' => '',
					'group_by_region' => true,
					'prioritas_karakteristik' => false,
					'portrait_mode' => false,
					'portrait_split_col' => false
				]),
				'created_at'      => $now,
				'updated_at'      => $now
			]);
			$indikator = $mTabelDinamis->where('id_tabel', $id_master)->first();
		}

		// Properti kompatibilitas untuk view
		$tabelView = (object)[
			'id'              => $id_master,
			'id_master_tabel' => $id_master,
			'id_tahun_tabel'  => $tahunTabel ? $tahunTabel->id : $id_master,
			'tahun'           => $tahunTabel ? $tahunTabel->tahun : $ta,
			'no_tabel'        => $indikator->no_tabel ?? ($tabel->no_tabel ?? ($tahunTabel->no_tabel ?? '')),
			'judul_ind'       => $tabel->judul_ind,
			'judul_en'        => $tabel->judul_en,
			'id_unitkerja'    => $tabel->id_unitkerja,
			'kondef'          => $tabel->kondef ?? '',
			'is_dynamic'      => 1,
			'link_tabel'      => $tahunTabel ? ($tahunTabel->link_tabel ?? '') : '',
			'link_sebelumnya' => $tahunTabel ? ($tahunTabel->link_sebelumnya ?? '') : '',
		];

		// Ambil unitkerja
		$ukRow = $this->db->table('m_unitkerja')->where('id_unitkerja', $tabel->id_unitkerja)->get()->getRow();
		$tabelView->unitkerja_ind = $ukRow->unitkerja_ind ?? '-';
		$tabelView->user_wali = $ukRow->user_wali ?? '-';

		// Hitung total nilai
		$total_nilai = 0;
		if ($indikator) {
			$total_nilai = (int)$this->db->table('t_nilai_dinamis')
				->where('id_indikator', (int)$indikator->id)
				->countAllResults();
		}

		// Ambil tahun yang sudah terisi data
		$available_years = $indikator ? $mTabelDinamis->getAvailableYears((int)$indikator->id) : [];

		// Master dimensi
		$a['tabel']              = $tabelView;
		$a['indikator']          = $indikator;
		$a['total_nilai']        = $total_nilai;
		$a['available_years']    = $available_years;
		$a['list_karakteristik'] = $mTabelDinamis->getKarakteristikKelompokAll();
		$a['list_baris']         = $mTabelDinamis->getBarisKelompokAll();
		$a['list_periode']       = $mTabelDinamis->getPeriodeKelompokAll(); // sudah menyertakan total_items

		$init_max_depth = 1;
		if (!empty($indikator->id_karakteristik_kelompok)) {
			$kItems = $mTabelDinamis->getKarakteristikItems((int)$indikator->id_karakteristik_kelompok);
			$kStruct = $mTabelDinamis->buildColumnStructure($kItems);
			$init_max_depth = $kStruct['max_depth'] ?? 1;
		}
		$a['init_max_depth'] = $init_max_depth;

		$a['page'] = 'f_generator_tabel';
		return view('admin/index', $a);
	}

	/**
	 * AJAX Endpoint: Mengambil struktur dimensi untuk Live Matrix Preview
	 */
	public function ajax_preview_dimensi()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Unauthorized']);
		}

		$rawKarakteristik = trim((string)($this->request->getVar('id_karakteristik') ?? ''));
		$rawBaris         = trim((string)($this->request->getVar('id_baris') ?? ''));
		$rawPeriode       = trim((string)($this->request->getVar('id_periode') ?? ''));
		$tipe_periode     = trim((string)($this->request->getVar('tipe_periode') ?? ''));
		$tingkat_kolom    = trim((string)($this->request->getVar('tingkat_kolom') ?? 'semua'));

		foreach ([$rawKarakteristik, $rawBaris, $rawPeriode] as $numVal) {
			if ($numVal !== '' && !preg_match('/^\d+$/', $numVal)) {
				return $this->response->setStatusCode(400)->setJSON([
					'status'  => 'error',
					'message' => 'Parameter numerik tidak valid.'
				]);
			}
		}

		$allowedTipePeriode = ['', 'tahunan', 'tahun_ajaran', 'bulanan', 'triwulanan', 'semesteran'];
		if (!in_array($tipe_periode, $allowedTipePeriode, true) && !preg_match('/^custom:\d+$/', $tipe_periode)) {
			return $this->response->setStatusCode(400)->setJSON([
				'status'  => 'error',
				'message' => 'Parameter tipe_periode tidak valid.'
			]);
		}

		if ($tingkat_kolom !== '' && $tingkat_kolom !== 'semua' && !preg_match('/^\d+(,\d+)*$/', $tingkat_kolom)) {
			return $this->response->setStatusCode(400)->setJSON([
				'status'  => 'error',
				'message' => 'Parameter tingkat_kolom tidak valid.'
			]);
		}

		$id_karakteristik = ($rawKarakteristik !== '') ? (int)$rawKarakteristik : 0;
		$id_baris         = ($rawBaris !== '') ? (int)$rawBaris : 0;
		$id_periode       = ($rawPeriode !== '') ? (int)$rawPeriode : 0;

		$mTabelDinamis = new \App\Models\M_tabeldinamis();

		$structureKolom = null;
		$itemsKolom     = [];
		if ($id_karakteristik > 0) {
			$itemsKolom     = $mTabelDinamis->getKarakteristikItems($id_karakteristik);
			$structureKolom = $mTabelDinamis->buildColumnStructure($itemsKolom);
		}

		$itemsBaris    = [];
		$kelompokBaris = null;
		if ($id_baris > 0) {
			$kelompokBaris = $this->db->table('m_baris_kelompok')->where('id', $id_baris)->get()->getRow();
			$itemsBaris    = $mTabelDinamis->getBarisItems($id_baris);
		}

		$itemsPeriode    = [];
		$kelompokPeriode = null;

		// Default ke tahunan jika tidak ada spesifikasi periode
		if ($id_periode <= 0 && empty($tipe_periode)) {
			$tipe_periode = 'tahunan';
		}

		// Jika ada id_periode spesifik
		if ($id_periode > 0) {
			$kelompokPeriode = $this->db->table('m_periode_kelompok')->where('id', $id_periode)->get()->getRow();
			$itemsPeriode    = $mTabelDinamis->getPeriodeItems($id_periode);
		} elseif (!empty($tipe_periode)) {
			// Jika tipe_periode dipilih dari dropdown baru (tahunan/tahun_ajaran/bulanan/triwulanan/semesteran/custom)
			if ($tipe_periode === 'tahunan') {
				$currentYear = (int)date('Y');
				$itemsPeriode = [];
				for ($y = $currentYear - 4; $y <= $currentYear; $y++) {
					$itemsPeriode[] = (object)[
						'id'               => $y,
						'id_kelompok'      => 0,
						'nama_periode_ind' => (string)$y,
						'nama_periode_en'  => (string)$y,
						'nama_item_id'     => (string)$y,
						'nama_item_en'     => (string)$y,
						'no_urut'          => $y,
						'is_subtotal'      => 0
					];
				}
				$kelompokPeriode = (object)[
					'id'                => 0,
					'nama_kelompok_ind' => 'Tahunan',
					'nama_kelompok_en'  => 'Annual',
					'judul_periode_ind' => 'Tahun',
					'judul_periode_en'  => 'Year'
				];
			} elseif ($tipe_periode === 'tahun_ajaran') {
				$currentYear = (int)date('Y');
				$itemsPeriode = [];
				for ($y = $currentYear - 2; $y <= $currentYear; $y++) {
					$label = $y . '/' . ($y + 1);
					$itemsPeriode[] = (object)[
						'id'               => $y,
						'id_kelompok'      => 0,
						'nama_periode_ind' => $label,
						'nama_periode_en'  => $label,
						'nama_item_id'     => $label,
						'nama_item_en'     => $label,
						'no_urut'          => $y,
						'is_subtotal'      => 0
					];
				}
				$kelompokPeriode = (object)[
					'id'                => 0,
					'nama_kelompok_ind' => 'Tahun Ajaran',
					'nama_kelompok_en'  => 'Academic Year',
					'judul_periode_ind' => 'Tahun Ajaran',
					'judul_periode_en'  => 'Academic Year'
				];
			} elseif ($tipe_periode === 'bulanan' || $tipe_periode === 'triwulanan' || $tipe_periode === 'semesteran') {
				$pGroup = $this->db->table('m_periode_kelompok')->where('kode_standar', $tipe_periode)->get()->getRow();
				if ($pGroup) {
					$kelompokPeriode = $pGroup;
					$itemsPeriode = $mTabelDinamis->getPeriodeItems((int)$pGroup->id);
				}
			} elseif (strpos($tipe_periode, 'custom:') === 0) {
				$customId = (int)substr($tipe_periode, 7);
				if ($customId > 0) {
					$kelompokPeriode = $this->db->table('m_periode_kelompok')->where('id', $customId)->get()->getRow();
					$itemsPeriode = $mTabelDinamis->getPeriodeItems($customId);
				}
			}
		}

		return $this->response->setJSON([
			'status'           => 'success',
			'kolom'            => $structureKolom,
			'kolom_raw'        => $itemsKolom,
			'baris'            => $itemsBaris,
			'baris_kelompok'   => $kelompokBaris,
			'periode'          => $itemsPeriode,
			'periode_kelompok' => $kelompokPeriode,
			'tipe_periode'     => $tipe_periode,
			'tingkat_kolom'    => $tingkat_kolom
		]);
	}

	/**
	 * AJAX Endpoint: Reset/Hapus seluruh nilai matriks dinamis (t_nilai_dinamis)
	 * untuk membuka kunci konfigurasi dimensi tabel
	 */
	public function ajax_reset_nilai_tabel()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Unauthorized']);
		}

		// Hak akses: khusus Admin BPS / Super Admin
		if (!can('master_tabel')) {
			return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Akses ditolak! Fitur ini hanya untuk Admin BPS dan Super Admin.']);
		}

		$ta = $this->session->get('admin_ta') ?: date('Y');
		$id_param = (int)($this->request->getPost('id_indikator') ?: ($this->request->getPost('id_tabel') ?: $this->request->getPost('id_tahun_tabel')));
		if (empty($id_param)) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'ID Tabel tidak valid.']);
		}

		$mTabelDinamis = new \App\Models\M_tabeldinamis();
		$indikator = null;
		$id_indikator = (int)$this->request->getPost('id_indikator');
		if ($id_indikator > 0) {
			$indikator = $mTabelDinamis->find($id_indikator);
		}
		if (!$indikator) {
			$ctx = $mTabelDinamis->resolveTableContext($id_param, $ta);
			$indikator = $ctx['indikator'];
		}

		if (!$indikator) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Konfigurasi indikator tabel tidak ditemukan.']);
		}

		$countDeleted = (int)$this->db->table('t_nilai_dinamis')->where('id_indikator', (int)$indikator->id)->countAllResults();
		$this->db->transStart();
		$mTabelDinamis->clearNilai((int)$indikator->id);

		if (!empty($indikator->id_tabel)) {
			$this->db->table('t_status_tahunan')
				->where('id_tabel', $indikator->id_tabel)
				->update([
					'is_periksa'      => 0,
					'catatan_periksa' => '-',
					'is_confirm'      => '0',
					'is_publish'      => 0,
					'published_at'    => null
				]);
		}

		$this->db->transComplete();

		if ($this->db->transStatus() === false) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal mereset data nilai. Transaksi dibatalkan (rollback).']);
		}

		ActivityLogService::record('dda', 'Reset Nilai Tabel', "Mereset seluruh nilai ({$countDeleted} sel) pada indikator ID {$indikator->id}", [
			'status'      => 'warning',
			'target_type' => 'tabel',
			'target_id'   => (string)($indikator->id_tabel ?? $indikator->id),
			'metadata'    => [
				'ID Indikator' => (int)$indikator->id,
				'Sel Dihapus'  => $countDeleted,
			],
		]);

		return $this->response->setJSON([
			'status'       => 'success',
			'message'      => 'Berhasil menghapus ' . number_format($countDeleted, 0, ',', '.') . ' data nilai sel dari seluruh tahun. Kunci dimensi telah dibuka.',
			'deleted_rows' => $countDeleted
		]);
	}

	/**
	 * AJAX Endpoint: Menghapus nilai t_nilai_dinamis untuk 1 tahun_data tertentu
	 */
	public function ajax_hapus_nilai_tahun()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Unauthorized']);
		}

		if (!can('master_tabel')) {
			return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Akses ditolak! Fitur ini hanya untuk Admin BPS dan Super Admin.']);
		}

		$id_indikator = (int)$this->request->getPost('id_indikator');
		$tahun_data   = (int)$this->request->getPost('tahun_data');

		if (empty($id_indikator) || empty($tahun_data)) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Parameter tidak valid.']);
		}

		$mTabelDinamis = new \App\Models\M_tabeldinamis();
		$countDeleted = (int)$this->db->table('t_nilai_dinamis')
			->where('id_indikator', $id_indikator)
			->where('tahun_data', $tahun_data)
			->countAllResults();

		$this->db->transStart();
		$mTabelDinamis->deleteNilaiByTahun($id_indikator, $tahun_data);

		// Ambil indikator untuk tahu id_tabel
		$ind = $this->db->table('m_indikator_tabel')->where('id', $id_indikator)->get()->getRow();
		if ($ind && !empty($ind->id_tabel)) {
			$targetDdaYear = (int)$tahun_data + 1;
			$mTabelDinamis->upsertStatusTahunan((int)$ind->id_tabel, $targetDdaYear, [
				'is_periksa'      => 0,
				'catatan_periksa' => 'Data tahun ' . $tahun_data . ' dihapus via Generator Tabel',
				'is_confirm'      => '0',
				'is_publish'      => 0,
				'published_at'    => null,
			]);
		}

		$this->db->transComplete();

		if ($this->db->transStatus() === false) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menghapus data nilai tahun ' . $tahun_data]);
		}

		ActivityLogService::record('dda', 'Hapus Nilai Tahun', "Menghapus {$countDeleted} sel nilai tahun {$tahun_data} pada indikator ID {$id_indikator}", [
			'status'      => 'warning',
			'target_type' => 'tabel',
			'target_id'   => (string)($ind->id_tabel ?? $id_indikator),
			'metadata'    => [
				'ID Indikator' => $id_indikator,
				'Tahun Data'   => $tahun_data,
				'Sel Dihapus'  => $countDeleted,
			],
		]);

		return $this->response->setJSON([
			'status'       => 'success',
			'message'      => 'Berhasil menghapus ' . number_format($countDeleted, 0, ',', '.') . ' data nilai sel untuk Tahun ' . $tahun_data . '.',
			'deleted_rows' => $countDeleted,
			'tahun_data'   => $tahun_data
		]);
	}

	/**
	 * Simpan / Update Konfigurasi Perakitan Indikator Tabel
	 */
	public function save_generator_tabel()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}
		if (!can('master_tabel')) {
			$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Akses ditolak! Generator Tabel Dinamis hanya dapat diakses oleh Admin BPS dan Super Admin.</div>");
			return redirect()->to('admin');
		}

		$ta = $this->session->get('admin_ta') ?: date('Y');
		$id_tahun_tabel   = (int)$this->request->getPost('id_tahun_tabel');
		$id_tabel_post    = (int)$this->request->getPost('id_tabel');
		$id_tabel_param   = $id_tabel_post ?: $id_tahun_tabel;

		$mTabelDinamis = new \App\Models\M_tabeldinamis();
		$ctx = $mTabelDinamis->resolveTableContext($id_tabel_param, $ta, $id_tabel_post > 0);
		if (!$ctx['tabel']) {
			$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Tabel tidak ditemukan!</div>");
			return redirect()->to('admin/master_tabel');
		}

		$id_master = $ctx['id_tabel'];
		$existing = $ctx['indikator'];

		$tipe_periode_raw = trim((string)$this->request->getPost('tipe_periode'));
		$id_periode_kelompok = null;
		$tipe_periode = 'tahunan';

		if ($tipe_periode_raw === 'tahun_ajaran') {
			$tipe_periode = 'tahun_ajaran';
			$id_periode_kelompok = null;
		} elseif ($tipe_periode_raw === 'bulanan') {
			$tipe_periode = 'bulanan';
			$pRow = $this->db->table('m_periode_kelompok')->where('kode_standar', 'bulanan')->get()->getRow();
			$id_periode_kelompok = $pRow ? (int)$pRow->id : null;
		} elseif ($tipe_periode_raw === 'triwulanan') {
			$tipe_periode = 'triwulanan';
			$pRow = $this->db->table('m_periode_kelompok')->where('kode_standar', 'triwulanan')->get()->getRow();
			$id_periode_kelompok = $pRow ? (int)$pRow->id : null;
		} elseif ($tipe_periode_raw === 'semesteran') {
			$tipe_periode = 'semesteran';
			$pRow = $this->db->table('m_periode_kelompok')->where('kode_standar', 'semesteran')->get()->getRow();
			$id_periode_kelompok = $pRow ? (int)$pRow->id : null;
		} elseif (strpos($tipe_periode_raw, 'custom:') === 0) {
			$tipe_periode = 'custom';
			$id_periode_kelompok = (int)substr($tipe_periode_raw, 7);
		} elseif (is_numeric($tipe_periode_raw) && (int)$tipe_periode_raw > 0) {
			$tipe_periode = 'custom';
			$id_periode_kelompok = (int)$tipe_periode_raw;
		} else {
			$tipe_periode = 'tahunan';
			$id_periode_kelompok = null;
		}

		$id_baris = (int)$this->request->getPost('id_baris_kelompok');
		$id_karakteristik = (int)($this->request->getPost('id_karakteristik_kelompok') ?: 0);
		$satuan = trim((string)$this->request->getPost('satuan'));
		$satuan = ($satuan !== '') ? $satuan : null;
		$desimal = (int)$this->request->getPost('desimal');
		if (!in_array($desimal, [-1, 0, 1, 2, 3], true)) {
			$desimal = -1;
		}

		// Tata letak default selalu standard: periode_atas
		$posisi_hirarki = 'periode_atas';

		$tingkat_kolom = trim((string)$this->request->getPost('tingkat_kolom')) ?: 'semua';
		$konfigurasi_total = trim((string)$this->request->getPost('konfigurasi_total'));
		if (!in_array($konfigurasi_total, ['default', 'grand_total', 'jawa_tengah', 'jumlah', 'none', 'kustom', 'runtun_waktu'], true)) {
			$konfigurasi_total = ($existing && !empty($existing->konfigurasi_total)) ? $existing->konfigurasi_total : 'default';
		}
		$label_total_kustom = trim((string)$this->request->getPost('label_total_kustom'));
		if ($konfigurasi_total !== 'kustom' || empty($label_total_kustom)) {
			$label_total_kustom = null;
		}
		$tampilan_baris = trim((string)$this->request->getPost('tampilan_baris'));
		if (!in_array($tampilan_baris, ['1_kolom', '2_kolom'], true)) {
			$tampilan_baris = ($existing && !empty($existing->tampilan_baris)) ? $existing->tampilan_baris : '1_kolom';
		}
		$kolom_nomor = trim((string)$this->request->getPost('kolom_nomor'));
		if (!in_array($kolom_nomor, ['tampilkan', 'sembunyikan'], true)) {
			$kolom_nomor = ($existing && !empty($existing->kolom_nomor)) ? $existing->kolom_nomor : 'sembunyikan';
		}

		// Smart Locking: jika tabel sudah memiliki nilai data
		if ($existing) {
			$total_nilai = (int)$this->db->table('t_nilai_dinamis')
				->where('id_indikator', (int)$existing->id)
				->countAllResults();

			if ($total_nilai > 0) {
				// Dimensi baris dan kolom dikunci
				$id_baris = !empty($existing->id_baris_kelompok) ? (int)$existing->id_baris_kelompok : $id_baris;
				$id_karakteristik = !empty($existing->id_karakteristik_kelompok) ? (int)$existing->id_karakteristik_kelompok : $id_karakteristik;
				// Jika perpindahan antara tahunan <-> tahun_ajaran, diperbolehkan
				$isAnnualExisting = in_array($existing->tipe_periode, ['tahunan', 'tahunan_jumlah', 'tahunan_rata', 'tahun_ajaran'], true);
				$isAnnualNew = in_array($tipe_periode, ['tahunan', 'tahun_ajaran'], true);
				if ($isAnnualExisting && $isAnnualNew) {
					// Diperbolehkan berganti antara tahunan dan tahun ajaran
				} else {
					$tipe_periode = $existing->tipe_periode;
					$id_periode_kelompok = $existing->id_periode_kelompok;
				}
			}
		}

		$now = date('Y-m-d H:i:s');
		$payload = [
			'id_tabel'                  => $id_master,
			'no_tabel'                  => $ctx['tabel']->no_tabel ?? '',
			'judul_ind'                 => $ctx['tabel']->judul_ind,
			'judul_en'                  => $ctx['tabel']->judul_en,
			'id_unitkerja'              => $ctx['tabel']->id_unitkerja,
			'id_karakteristik_kelompok' => !empty($id_karakteristik) ? $id_karakteristik : null,
			'id_baris_kelompok'         => !empty($id_baris) ? $id_baris : null,
			'tipe_periode'              => $tipe_periode,
			'id_periode_kelompok'       => !empty($id_periode_kelompok) ? $id_periode_kelompok : null,
			'posisi_hirarki'            => $posisi_hirarki,
			'tingkat_kolom'             => $tingkat_kolom,
			'konfigurasi_total'         => $konfigurasi_total,
			'label_total_kustom'        => $label_total_kustom,
			'tampilan_baris'            => $tampilan_baris,
			'kolom_nomor'               => $kolom_nomor,
			'satuan'                    => $satuan,
			'desimal'                   => $desimal,
			'updated_at'                => $now,
		];

		if ($existing) {
			$mTabelDinamis->update($existing->id, $payload);
		} else {
			$payload['created_at'] = $now;
			$mTabelDinamis->insert($payload);
		}

		$genTblNo = trim((string)($ctx['tabel']->no_tabel ?? ''));
		$genTblJd = trim((string)($ctx['tabel']->judul_ind ?? ''));
		$genLabel = $genTblNo !== '' ? trim("Tabel {$genTblNo} {$genTblJd}") : ($genTblJd !== '' ? $genTblJd : "Tabel ID {$id_master}");
		ActivityLogService::record('master', 'Simpan Generator Tabel', 'Menyimpan konfigurasi dimensi ' . mb_strimwidth($genLabel, 0, 200, '...'), [
			'target_type' => 'tabel',
			'target_id'   => (string)$id_master,
			'metadata'    => [
				'ID Tabel'     => (int)$id_master,
				'Tipe Periode' => (string)$tipe_periode,
			],
		]);

		// Set m_list_tabel.jenis_sumber = 'dinamis'
		$this->db->table('m_list_tabel')->where('id', $id_master)->update(['jenis_sumber' => 'dinamis']);

		// Upsert t_status_tahunan untuk tahun aktif saat ini
		$mTabelDinamis->upsertStatusTahunan($id_master, (int)$ta, [
			'is_confirm' => '2',
			'catatan'    => '-',
		]);


		$this->session->setFlashdata("k", "<div class=\"alert alert-success d-flex align-items-center gap-2\" id=\"alert\"><i class=\"bi bi-check-circle-fill fs-5\"></i><div><b>Berhasil!</b> Konfigurasi Tabel Dinamis berhasil dirakit dan disimpan.</div></div>");
		return redirect()->to('admin/generator_tabel/' . $id_master . '?master=1');
	}

	/**
	 * Lepas Status Tabel Dinamis (Kembalikan ke Non-Dinamis)
	 */
	public function unlink_generator_tabel($id_param = null)
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}
		if (!$this->request->is('post')) {
			return $this->response->setStatusCode(405, 'Method Not Allowed');
		}

		if (!can('master_tabel')) {
			$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">Akses ditolak! Pelepasan Tabel Dinamis hanya dapat dilakukan oleh Admin BPS dan Super Admin.</div>");
			return redirect()->to('admin');
		}

		$ta = $this->session->get('admin_ta') ?: date('Y');
		$mTabelDinamis = new \App\Models\M_tabeldinamis();
		$ctx = $mTabelDinamis->resolveTableContext($id_param, $ta);
		if (!$ctx['tabel']) {
			return redirect()->to('admin/master_tabel');
		}

		$id_master = $ctx['id_tabel'];

		$this->db->transStart();
		if ($ctx['indikator']) {
			$mTabelDinamis->clearNilai((int)$ctx['indikator']->id);
			$mTabelDinamis->delete($ctx['indikator']->id);
		}

		$this->db->table('m_list_tabel')->where('id', $id_master)->update(['jenis_sumber' => 'api_kominfo']);

		$this->db->table('t_status_tahunan')
			->where('id_tabel', $id_master)
			->update([
				'is_periksa'      => 0,
				'catatan_periksa' => '-',
				'is_confirm'      => '0',
				'is_publish'      => 0,
				'published_at'    => null
			]);
		$this->db->transComplete();

		if ($this->db->transStatus() === false) {
			$this->session->setFlashdata("k", "<div class=\"alert alert-danger d-flex align-items-center gap-2\" id=\"alert\"><i class=\"bi bi-exclamation-triangle-fill fs-5\"></i><div>Gagal mengembalikan tabel. Transaksi dibatalkan (rollback).</div></div>");
			return redirect()->to('admin/generator_tabel/' . $id_master . '?master=1');
		}

		$this->session->setFlashdata("k", "<div class=\"alert alert-info d-flex align-items-center gap-2\" id=\"alert\"><i class=\"bi bi-info-circle-fill fs-5\"></i><div>Tabel berhasil dikembalikan ke format biasa (Non-Dinamis). Seluruh konfigurasi dan sel data matriks telah dibersihkan.</div></div>");
		return redirect()->to('admin/master_tabel');
	}


	// =========================================================================
	// MODUL TABEL DINAMIS: SERVICE GENERATOR TEMPLATE EXCEL (SPRINT 4)
	// =========================================================================

	public function download_template_tabel($id_param = null, $tahun_param = null)
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}
		if (!can('input_dda_input')) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">Akses ditolak! Anda tidak memiliki izin untuk mengunduh template tabel.</div>');
			return redirect()->back();
		}

		$id_param = (int)$id_param;
		if (empty($id_param)) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">ID Tabel tidak valid!</div>');
			return redirect()->to('admin/master_tabel');
		}

		$ta = (int)($this->session->get('admin_ta') ?: ($this->session->get('tahun') ?: date('Y')));
		$defaultTahunData = $ta - 1;
		$tahunInput = (int)($tahun_param ?: ($this->request->getGet('tahun_data') ?: ($this->request->getGet('tahun') ?: $defaultTahunData)));

		$mTabelDinamis = new \App\Models\M_tabeldinamis();
		$context = $mTabelDinamis->resolveTableContext($id_param, $ta);
		$tabel = $context['tabel'];

		if (!$tabel || !$this->canManageTable($tabel)) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">Akses ditolak! Anda tidak memiliki izin untuk mengunduh template tabel instansi lain.</div>');
			return redirect()->back();
		}

		try {
			$kontributors = $mTabelDinamis->getKontributorTabel((int)$tabel->id);
			$templateUk = '';
			if (count($kontributors) > 1) {
				if (!$this->isAdminBps()) {
					$templateUk = trim((string)$this->session->get('admin_unitkerja'));
				} else {
					$reqSumber = trim((string)($this->request->getGet('sumber') ?: 'SUM'));
					$templateUk = ($reqSumber !== 'SUM' && in_array($reqSumber, $kontributors, true)) ? $reqSumber : 'SUM';
				}
			}
			$generator = new \App\Libraries\ExcelTemplateGenerator();
			$generator->download($id_param, $tahunInput, $templateUk);
			exit;
		} catch (\Throwable $e) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger d-flex align-items-center gap-2" id="alert"><i class="bi bi-exclamation-triangle-fill fs-5"></i><div>Gagal mengunduh template Excel: ' . htmlspecialchars($e->getMessage()) . '</div></div>');
			return redirect()->back();
		}
	}

	/**
	 * Halaman Viewer Tabel Dinamis Publikasi Resmi BPS Jawa Tengah
	 * Multi-tahun dengan Checklist Tahun, Modal Konfigurasi Tabel, & Judul Dinamis
	 * URL: admin/view_tabel_dinamis/{id_param}
	 */
	public function view_tabel_dinamis($id_param = null)
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to("admin/login");
		}

		$id_param = (int)$id_param;
		if (empty($id_param)) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">ID Tabel tidak valid!</div>');
			return redirect()->to('admin/master_tabel');
		}

		$ta = (int)($this->session->get('admin_ta') ?: ($this->session->get('tahun') ?: date('Y')));
		$thDataDefault = (int)$ta - 1;
		$mTabelDinamis = new \App\Models\M_tabeldinamis();
		$context = $mTabelDinamis->resolveTableContext($id_param, $ta);
		$tabel = $context['tabel'];
		$indikator = $context['indikator'];
		$tahunTabel = $context['tahun_tabel'];
		$id_tabel = $context['id_tabel'];

		if (!$tabel) {
			$this->session->setFlashdata('k', '<div class="alert alert-warning" id="alert">Data tabel tidak ditemukan.</div>');
			return redirect()->to('admin/master_tabel');
		}

		if (!$this->canManageTable($tabel)) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">Akses ditolak! Anda tidak memiliki izin untuk melihat tabel instansi lain.</div>');
			return redirect()->to('admin/dda');
		}

		// Lengkapi objek tabel
		$tabel->id_tahun_tabel = (int)$tabel->id;
		$tabel->id_master_tabel = (int)$tabel->id;

		if (empty($tabel->unitkerja_ind) && !empty($tabel->id_unitkerja)) {
			$uk = $this->db->table('m_unitkerja')->where('id_unitkerja', $tabel->id_unitkerja)->get()->getRow();
			$tabel->unitkerja_ind = $uk->unitkerja_ind ?? 'BPS Provinsi Jawa Tengah';
			$tabel->unitkerja_en  = $uk->unitkerja_en ?? 'BPS-Statistics of Jawa Tengah Province';
		} else {
			$tabel->unitkerja_ind = $tabel->unitkerja_ind ?? 'BPS Provinsi Jawa Tengah';
			$tabel->unitkerja_en  = $tabel->unitkerja_en ?? 'BPS-Statistics of Jawa Tengah Province';
		}

		// Resolusi Back URL (Retensi Session agar riwayat halaman asal tidak hilang saat reload halaman / setelah input data)
		$referer = $this->request->getServer('HTTP_REFERER');
		if ($referer && strpos($referer, 'view_tabel_dinamis') === false && strpos($referer, base_url()) !== false) {
			$this->session->set('dda_back_url_' . $id_param, $referer);
		}

		$smartFallback = (!empty($tabel->id_unitkerja))
			? base_url('admin/dda/view_tabel?id=' . $tabel->id_unitkerja)
			: base_url('admin/dda');

		$back_url = $this->session->get('dda_back_url_' . $id_param) ?: $smartFallback;

		$structureKolom  = null;
		$itemsKolom      = [];
		$itemsBaris      = [];
		$kelompokBaris   = null;
		$itemsPeriode    = [];
		$kelompokPeriode = null;
		$nilaiMap        = [];
		$available_years = [];
		$selected_years  = [];
		$configTampilan  = [
			'total_horizontal'        => false,
			'jenis_total_horizontal'  => 'sum',
			'only_total_horizontal'   => false,
			'group_total_horizontal'  => false,
			'total_vertikal'          => true,
			'jenis_total_vertikal'    => 'default',
			'label_total_kustom'      => '',
			'group_by_region'         => true,
			'prioritas_karakteristik' => false,
			'portrait_mode'           => false,
			'portrait_split_col'      => false,
		];

		if ($indikator) {
			// Parse config_tampilan JSON jika ada
			$hasSavedCfgJson = false;
			if (!empty($indikator->config_tampilan)) {
				$decodedCfg = json_decode($indikator->config_tampilan, true);
				if (is_array($decodedCfg)) {
					$configTampilan = array_merge($configTampilan, $decodedCfg);
					$hasSavedCfgJson = true;
				}
			}

			// Sinkronisasi dengan setting kolom jika config_tampilan belum terisi
			if (!$hasSavedCfgJson) {
				if (!empty($indikator->posisi_hirarki)) {
					if ($indikator->posisi_hirarki === 'periode_baris') {
						$configTampilan['portrait_mode'] = true;
						$configTampilan['portrait_split_col'] = false;
					} elseif ($indikator->posisi_hirarki === 'periode_baris_pisah') {
						$configTampilan['portrait_mode'] = true;
						$configTampilan['portrait_split_col'] = true;
					} elseif ($indikator->posisi_hirarki === 'kolom_atas') {
						$configTampilan['prioritas_karakteristik'] = true;
					}
				}
				if (isset($indikator->konfigurasi_total)) {
					if ($indikator->konfigurasi_total === 'none') {
						$configTampilan['total_vertikal'] = false;
					} else {
						$configTampilan['total_vertikal'] = true;
						$configTampilan['jenis_total_vertikal'] = $indikator->konfigurasi_total;
					}
				}
				if (($indikator->tipe_periode ?? '') === 'tahunan_jumlah') {
					$configTampilan['total_horizontal'] = true;
				}
			}
			if (!empty($indikator->label_total_kustom) && empty($configTampilan['label_total_kustom'])) {
				$configTampilan['label_total_kustom'] = $indikator->label_total_kustom;
			}

			// Dukungan Live Preview dari Modal Konfigurasi tanpa simpan permanen
			$previewRaw = $this->request->getGet('preview_config');
			if (!empty($previewRaw)) {
				$prevCfg = json_decode($previewRaw, true);
				if (is_array($prevCfg)) {
					$configTampilan = array_merge($configTampilan, $prevCfg);
					if (isset($prevCfg['satuan'])) $indikator->satuan = $prevCfg['satuan'];
					if (isset($prevCfg['desimal'])) $indikator->desimal = (int)$prevCfg['desimal'];
					if (isset($prevCfg['tampilan_baris'])) $indikator->tampilan_baris = $prevCfg['tampilan_baris'];
					if (isset($prevCfg['kolom_nomor'])) $indikator->kolom_nomor = $prevCfg['kolom_nomor'];
					if (isset($prevCfg['tingkat_kolom'])) $indikator->tingkat_kolom = $prevCfg['tingkat_kolom'];
				}
			}

			if (!empty($indikator->id_karakteristik_kelompok)) {
				$itemsKolom     = $mTabelDinamis->getKarakteristikItems((int)$indikator->id_karakteristik_kelompok);
				$structureKolom = $mTabelDinamis->buildColumnStructure($itemsKolom);
			}

			if (!empty($indikator->id_baris_kelompok)) {
				$kelompokBaris = $mTabelDinamis->getBarisKelompok((int)$indikator->id_baris_kelompok);
				$itemsBaris    = $mTabelDinamis->getBarisItems((int)$indikator->id_baris_kelompok);
			}

			if (!empty($indikator->id_periode_kelompok)) {
				$kelompokPeriode = $mTabelDinamis->getPeriodeKelompok((int)$indikator->id_periode_kelompok);
				$itemsPeriode    = $mTabelDinamis->getPeriodeItems((int)$indikator->id_periode_kelompok);
			}

			// Resolusi mode multi-instansi (kontributor)
			$kontributors = $mTabelDinamis->getKontributorTabel((int)$tabel->id);
			$isMultiKontributor = count($kontributors) > 1;
			$sumberAktif = '';
			if ($isMultiKontributor) {
				if (!$this->isAdminBps()) {
					$sumberAktif = trim((string)$this->session->get('admin_unitkerja'));
				} else {
					$reqSumber = trim((string)($this->request->getGet('sumber') ?: 'SUM'));
					$sumberAktif = ($reqSumber !== 'SUM' && in_array($reqSumber, $kontributors, true)) ? $reqSumber : 'SUM';
				}
			}

			// Daftar tahun yang ada datanya di t_nilai_dinamis
			$yearFilterUk = ($isMultiKontributor && $sumberAktif !== 'SUM' && $sumberAktif !== '') ? $sumberAktif : null;
			$available_years = $mTabelDinamis->getAvailableYears((int)$indikator->id, $yearFilterUk);

			// Pastikan tahun aktif data ($thDataDefault = $ta - 1) selalu masuk daftar pilihan tahun di dropdown
			$thDataDefault = $ta - 1;
			$allSelectableYears = $available_years;
			if (!in_array($thDataDefault, $allSelectableYears, true)) {
				$allSelectableYears[] = $thDataDefault;
			}

			// Resolusi tahun terpilih:
			// - Jika ada parameter URL (?tahun= / ?years=), gunakan pilihan manual user
			// - Jika default:
			//   * Tabel 1 Tahun (<= 1 tahun): Otomatis menampilkan tahun data aktif ($thDataDefault)
			//   * Tabel Runtun Waktu (> 1 tahun): Pilihan B (Expanding Window: tahun lama + tahun data aktif)
			$reqYears = $this->request->getGet('tahun') ?: $this->request->getGet('years');
			$rawReqList = [];
			if (!empty($reqYears)) {
				$rawReqList = is_array($reqYears) ? $reqYears : explode(',', (string)$reqYears);
			}

			$selected_years = $mTabelDinamis->resolveDisplayYears($indikator->tahun_tampil ?? null, (int)$ta, $rawReqList, $indikator);

			// Pastikan seluruh tahun terpilih masuk dalam daftar pilihan checkbox dropdown
			foreach ($selected_years as $sy) {
				if (!in_array($sy, $allSelectableYears, true)) {
					$allSelectableYears[] = $sy;
				}
			}
			sort($allSelectableYears);
			sort($selected_years);

			// Ambil semua sel nilai dari t_nilai_dinamis untuk indikator ini (Optimasi Index Seek)
			$cleanYears = array_values(array_filter(array_map('intval', $selected_years)));
			$nilaiBuilder = $this->db->table('t_nilai_dinamis')
				->where('id_indikator', (int)$indikator->id);
			if ($isMultiKontributor && $sumberAktif !== 'SUM' && $sumberAktif !== '') {
				$nilaiBuilder->where('id_unitkerja', $sumberAktif);
			}
			if (!empty($cleanYears)) {
				$nilaiBuilder->whereIn('tahun_data', $cleanYears);
			}
			$nilaiRows = $nilaiBuilder->get()->getResult();

			// 4D Map: [$tahun_data][$id_baris_item][$id_karakteristik_item][$id_periode_item] (mendukung penjumlahan multi-instansi)
			foreach ($nilaiRows as $nr) {
				$th = (int)$nr->tahun_data;
				$bId = (int)$nr->id_baris_item;
				$kId = (int)$nr->id_karakteristik_item;
				$pId = (int)($nr->id_periode_item ?? 0);

				if (!isset($nilaiMap[$th][$bId][$kId][$pId])) {
					$nilaiMap[$th][$bId][$kId][$pId] = [
						'nilai'          => $nr->nilai !== null ? (float)$nr->nilai : null,
						'simbol'         => $nr->simbol ?: null,
						'jumlah_desimal' => $nr->jumlah_desimal !== null ? (int)$nr->jumlah_desimal : null,
					];
				} else {
					$existingCell = &$nilaiMap[$th][$bId][$kId][$pId];
					if ($nr->nilai !== null) {
						$existingCell['nilai'] = ($existingCell['nilai'] !== null ? (float)$existingCell['nilai'] : 0.0) + (float)$nr->nilai;
						$existingCell['simbol'] = null;
					} elseif ($existingCell['nilai'] === null && !empty($nr->simbol) && empty($existingCell['simbol'])) {
						$existingCell['simbol'] = $nr->simbol;
					}
					if ($nr->jumlah_desimal !== null && ($existingCell['jumlah_desimal'] === null || (int)$nr->jumlah_desimal > (int)$existingCell['jumlah_desimal'])) {
						$existingCell['jumlah_desimal'] = (int)$nr->jumlah_desimal;
					}
					unset($existingCell);
				}
			}
		} else {
			$allSelectableYears = [$ta];
			$selected_years = [$ta];
			$kontributors = $mTabelDinamis->getKontributorTabel((int)$tabel->id);
			$isMultiKontributor = count($kontributors) > 1;
			$sumberAktif = $isMultiKontributor ? (!$this->isAdminBps() ? trim((string)$this->session->get('admin_unitkerja')) : 'SUM') : '';
		}

		// Judul Tabel Dinamis Berdasarkan Tahun yang Dipilih
		$tipePeriodeTabel = $indikator->tipe_periode ?? 'tahunan';
		$display_title_ind = function_exists('formatDynamicTableTitle')
			? formatDynamicTableTitle($tabel->judul_ind, $selected_years, 'id', $tipePeriodeTabel)
			: $tabel->judul_ind . ', ' . implode(', ', $selected_years);
		$display_title_en  = function_exists('formatDynamicTableTitle')
			? formatDynamicTableTitle($tabel->judul_en ?? $tabel->judul_ind, $selected_years, 'en', $tipePeriodeTabel)
			: ($tabel->judul_en ?? $tabel->judul_ind) . ', ' . implode(', ', $selected_years);

		// Fallback notice jika tahun data aktif belum punya data
		$fallbackNotice = null;
		if ($indikator && !empty($available_years) && !in_array($thDataDefault, $available_years, true) && in_array(end($available_years), $selected_years, true)) {
			$lastYr = end($available_years);
			$fallbackNotice = "Menampilkan data tahun {$lastYr} (Data {$thDataDefault} belum tersedia)";
		}

		$a['page']                 = 'v_tabel_dinamis';
		$a['page_title']           = 'Pratinjau Tabel Dinamis';
		$a['tabel']                = $tabel;
		$a['indikator']            = $indikator;
		$a['structureKolom']       = $structureKolom;
		$a['itemsKolom']           = $itemsKolom;
		$a['itemsBaris']           = $itemsBaris;
		$a['kelompokBaris']        = $kelompokBaris;
		$a['itemsPeriode']         = $itemsPeriode;
		$a['kelompokPeriode']      = $kelompokPeriode ?? null;
		$a['nilaiMap']             = $nilaiMap;
		$a['available_years']      = $available_years;
		$a['selectable_years']     = $allSelectableYears;
		$a['selected_years']       = $selected_years;
		$a['config_tampilan']      = $configTampilan;
		$a['display_title_ind']    = $display_title_ind;
		$a['display_title_en']     = $display_title_en;
		$a['fallback_notice']      = $fallbackNotice;
		$a['ta']                   = $ta;
		$a['kontributors']         = $kontributors ?? [];
		$a['is_multi_kontributor'] = $isMultiKontributor ?? false;
		$a['sumber_aktif']         = $sumberAktif ?? '';
		$a['is_bps_admin']         = $this->isAdminBps();
		$a['is_admin_bps']         = ($this->session->get('admin_unitkerja') == 'bps' || in_array(strtolower((string)$this->session->get('admin_level')), ['admin', 'super admin', 'superadmin']));
		$a['back_url']             = $back_url;

		return view('admin/index', $a);
	}

	/**
	 * Endpoint Pratinjau Unggahan Excel Tabel Dinamis
	 * Memvalidasi integritas struktur (anchor validation), parsing nilai,
	 * menyimpan ke session cache sementara, dan mengembalikan HTML preview tabel matriks.
	 */
	public function preview_upload_excel_dinamis()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setStatusCode(401)->setJSON([
				'status'  => 'error',
				'message' => 'Sesi login telah berakhir. Silakan login kembali.'
			]);
		}

		if (!can('input_dda_input')) {
			return $this->response->setStatusCode(403)->setJSON([
				'status'  => 'error',
				'message' => 'Akses ditolak! Akun Anda (Walidata OPD) tidak berwenang mengunggah berkas Excel. Data OPD terhubung secara otomatis via Portal Satu Data Pemprov Jateng.'
			]);
		}

		$id_tahun_tabel = (int)$this->request->getPost('id_tahun_tabel');
		if (empty($id_tahun_tabel)) {
			return $this->response->setStatusCode(400)->setJSON([
				'status'  => 'error',
				'message' => 'ID Tabel tidak valid.'
			]);
		}

		// Proteksi IDOR
		$tabel = $this->db->table('m_list_tabel')
			->select('id, id_unitkerja, no_tabel, judul_ind, judul_en')
			->where('id', $id_tahun_tabel)
			->get()->getRow();

		if (!$tabel) {
			return $this->response->setStatusCode(404)->setJSON([
				'status'  => 'error',
				'message' => 'Data tabel tidak ditemukan.'
			]);
		}

		if (!$this->canManageTable($tabel)) {
			return $this->response->setStatusCode(403)->setJSON([
				'status'  => 'error',
				'message' => 'Akses ditolak! Anda tidak memiliki izin untuk mengunggah data pada tabel milik OPD/instansi lain.'
			]);
		}

		$file = $this->request->getFile('file_excel');
		if (!$file || !$file->isValid()) {
			return $this->response->setStatusCode(400)->setJSON([
				'status'  => 'error',
				'message' => 'Berkas Excel tidak valid atau belum dipilih.'
			]);
		}

		$uploadErr = $this->validateUploadedAsset(
			$file,
			['xlsx'],
			['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip', 'application/octet-stream'],
			15 * 1024 * 1024,
			'PK'
		);
		if ($uploadErr !== null) {
			return $this->response->setStatusCode(400)->setJSON([
				'status'  => 'error',
				'message' => $uploadErr
			]);
		}

		try {
			$ta = (int)($this->session->get('admin_ta') ?: ($this->session->get('tahun') ?: date('Y')));
			$defaultTahunData = $ta - 1;
			$tahun_data_post = (int)$this->request->getPost('tahun_data') ?: $defaultTahunData;

			$parser = new \App\Libraries\ExcelDataParser();
			$parseResult = $parser->parse($file->getTempName(), $id_tahun_tabel, $tahun_data_post);

			// Tolak jika berkas 100% kosong (0 sel terisi)
			if ((int)($parseResult['filled_cells'] ?? 0) === 0) {
				return $this->response->setStatusCode(422)->setJSON([
					'status'  => 'error',
					'message' => 'Berkas Excel yang diunggah masih kosong (0 sel terisi). Harap lengkapi nilai atau simbol statistik BPS sebelum mengunggah.'
				]);
			}

			// Simpan hasil parse ke session cache sementara
			$uploadToken = bin2hex(random_bytes(16));
			$this->session->set('upload_preview_' . $uploadToken, [
				'id_tahun_tabel' => (int)$tabel->id,
				'id_indikator'   => (int)$parseResult['id_indikator'],
				'tahun_data'     => (int)$parseResult['tahun_data'],
				'total_cells'    => (int)$parseResult['total_cells'],
				'filled_cells'   => (int)$parseResult['filled_cells'],
				'empty_cells'    => (int)$parseResult['empty_cells'],
				'symbol_cells'   => (int)($parseResult['symbol_cells'] ?? 0),
				'cells_data'     => $parseResult['cells_data'],
				'file_name'      => $file->getClientName(),
				'file_size'      => $file->getSize(),
				'created_at'     => time(),
			]);

			// Siapkan data matriks untuk rendering pratinjau
			$mTabelDinamis = new \App\Models\M_tabeldinamis();
			$indikator = $mTabelDinamis->getIndikator((int)$parseResult['id_indikator']);
			$id_baris = (int)($indikator->id_baris_kelompok ?? 0);
			$itemsBaris = $id_baris > 0 ? $mTabelDinamis->getBarisItems($id_baris) : [];
			$kelompokBaris = $id_baris > 0 ? $mTabelDinamis->getBarisKelompok($id_baris) : null;
			$id_karakteristik = (int)($indikator->id_karakteristik_kelompok ?? 0);
			$itemsKolom = $id_karakteristik > 0 ? $mTabelDinamis->getKarakteristikItems($id_karakteristik) : [];
			$structureKolom = !empty($itemsKolom) ? $mTabelDinamis->buildColumnStructure($itemsKolom) : [];
			$id_periode = (int)($indikator->id_periode_kelompok ?? 0);
			$itemsPeriode = $id_periode > 0 ? $mTabelDinamis->getPeriodeItems($id_periode) : [];
			$kelompokPeriode = $id_periode > 0 ? $mTabelDinamis->getPeriodeKelompok($id_periode) : null;
			$configTampilan = !empty($indikator->config_tampilan) ? json_decode($indikator->config_tampilan, true) : [];

			// Ambil data eksisting dari database untuk tahun_data ini (jika ada)
			$targetTahun  = (int)$parseResult['tahun_data'];
			$existingRows = $this->db->table('t_nilai_dinamis')
				->select('id_baris_item, id_karakteristik_item, id_periode_item, nilai, simbol, jumlah_desimal')
				->where('id_indikator', (int)$parseResult['id_indikator'])
				->where('tahun_data', $targetTahun)
				->get()->getResult();

			$existingMap = [];
			$existingFilledCount = 0;
			foreach ($existingRows as $er) {
				$ebId = (int)$er->id_baris_item;
				$ekId = (int)$er->id_karakteristik_item;
				$epId = (int)($er->id_periode_item ?? 0);
				$isErFilled = ($er->nilai !== null && $er->nilai !== '') || !empty($er->simbol);
				if ($isErFilled) {
					$existingFilledCount++;
				}
				$existingMap[$ebId][$ekId][$epId] = [
					'nilai'          => $er->nilai !== null ? (float)$er->nilai : null,
					'simbol'         => $er->simbol ?: null,
					'jumlah_desimal' => $er->jumlah_desimal !== null ? (int)$er->jumlah_desimal : null,
					'is_filled'      => $isErFilled,
				];
			}

			$hasExistingData = ($existingFilledCount > 0);
			$modifiedCount   = 0;
			$sameCount       = 0;
			$newCount        = 0;

			// Bentuk 4D map untuk tabel matriks dengan deteksi visual diffing
			$previewNilaiMap = [];
			foreach ($parseResult['cells_data'] as $c) {
				$th  = (int)$c['tahun_data'];
				$bId = (int)$c['id_baris_item'];
				$kId = (int)$c['id_karakteristik_item'];
				$pId = (int)($c['id_periode_item'] ?? 0);

				$newVal  = $c['nilai'] !== null ? (float)$c['nilai'] : null;
				$newSimb = !empty($c['simbol']) ? trim((string)$c['simbol']) : null;
				$newDec  = $c['jumlah_desimal'] !== null ? (int)$c['jumlah_desimal'] : null;
				$isNewFilled = ($newVal !== null) || (!empty($newSimb));

				$statusDiff = 'empty';
				$oldVal     = null;
				$oldSimb    = null;

				if ($hasExistingData) {
					$oldCell = $existingMap[$bId][$kId][$pId] ?? null;
					$isOldFilled = !empty($oldCell['is_filled']);
					$oldVal      = $oldCell['nilai'] ?? null;
					$oldSimb     = $oldCell['simbol'] ?? null;

					if ($isNewFilled && $isOldFilled) {
						$isValSame = true;
						if ($newVal !== null && $oldVal !== null) {
							$isValSame = (abs($newVal - $oldVal) < 0.00001);
						} elseif ($newVal !== null || $oldVal !== null) {
							$isValSame = false;
						}

						$isSimbSame = ($newSimb === $oldSimb);

						if ($isValSame && $isSimbSame) {
							$statusDiff = 'same';
							$sameCount++;
						} else {
							$statusDiff = 'modified';
							$modifiedCount++;
						}
					} elseif ($isNewFilled && !$isOldFilled) {
						$statusDiff = 'new';
						$newCount++;
					} elseif (!$isNewFilled && $isOldFilled) {
						$statusDiff = 'removed';
						$modifiedCount++;
					} else {
						$statusDiff = 'empty';
					}
				} else {
					$statusDiff = $isNewFilled ? 'new' : 'empty';
				}

				$previewNilaiMap[$th][$bId][$kId][$pId] = [
					'nilai'          => $newVal,
					'simbol'         => $newSimb,
					'jumlah_desimal' => $newDec,
					'status_diff'    => $statusDiff,
					'old_nilai'      => $oldVal,
					'old_simbol'     => $oldSimb,
				];
			}

			$summaryData = [
				'total_cells'        => (int)$parseResult['total_cells'],
				'filled_cells'       => (int)$parseResult['filled_cells'],
				'empty_cells'        => (int)$parseResult['empty_cells'],
				'has_existing_data'  => $hasExistingData,
				'modified_cells'     => $modifiedCount,
				'same_cells'         => $sameCount,
				'new_cells'          => $newCount,
			];

			$htmlPreview = view('admin/parts/preview_upload_dinamis', [
				'tabel'           => $tabel,
				'indikator'       => $indikator,
				'tahun_data'      => $targetTahun,
				'file_name'       => $file->getClientName(),
				'file_size'       => $file->getSize(),
				'summary'         => $summaryData,
				'hasExistingData' => $hasExistingData,
				'upload_token'    => $uploadToken,
				'structureKolom'  => $structureKolom,
				'itemsKolom'      => $itemsKolom,
				'itemsBaris'      => $itemsBaris,
				'kelompokBaris'   => $kelompokBaris,
				'itemsPeriode'    => $itemsPeriode,
				'kelompokPeriode' => $kelompokPeriode,
				'nilaiMap'        => $previewNilaiMap,
				'config_tampilan' => $configTampilan,
			]);

			return $this->response->setJSON([
				'status'       => 'success',
				'upload_token' => $uploadToken,
				'summary'      => $summaryData,
				'html_preview' => $htmlPreview,
				'csrf_token'   => csrf_token(),
				'csrf_hash'    => csrf_hash(),
			]);
		} catch (\Throwable $e) {
			log_message('error', 'Error preview_upload_excel_dinamis: ' . $e->getMessage());
			return $this->response->setStatusCode(422)->setJSON([
				'status'     => 'error',
				'message'    => $e->getMessage(),
				'csrf_token' => csrf_token(),
				'csrf_hash'  => csrf_hash(),
			]);
		}
	}

	/**
	 * Endpoint Konfirmasi Impor Data Excel ke Database
	 * Mengambil data dari session staging token, melakukan transaksi batch upsert ke t_nilai_dinamis,
	 * memperbarui t_status_tahunan, dan menyinkronkan snapshot cache JSON DDA.
	 */
	public function confirm_upload_excel_dinamis()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setStatusCode(401)->setJSON([
				'status'  => 'error',
				'message' => 'Sesi login telah berakhir. Silakan login kembali.'
			]);
		}

		if (!can('input_dda_input')) {
			return $this->response->setStatusCode(403)->setJSON([
				'status'  => 'error',
				'message' => 'Akses ditolak! Akun Anda (Walidata OPD) tidak berwenang menyimpan data Excel. Data OPD terhubung secara otomatis via Portal Satu Data Pemprov Jateng.'
			]);
		}

		$uploadToken    = trim((string)$this->request->getPost('upload_token'));
		$id_tahun_tabel = (int)$this->request->getPost('id_tahun_tabel');

		if (empty($uploadToken)) {
			return $this->response->setStatusCode(400)->setJSON([
				'status'  => 'error',
				'message' => 'Token unggahan tidak valid atau telah kadaluarsa.'
			]);
		}

		$sessionKey = 'upload_preview_' . $uploadToken;
		$stagedData = $this->session->get($sessionKey);

		if (empty($stagedData) || !is_array($stagedData)) {
			return $this->response->setStatusCode(410)->setJSON([
				'status'  => 'error',
				'message' => 'Sesi pratinjau telah berakhir atau berkas telah kedaluwarsa. Silakan pilih dan unggah kembali berkas Anda.'
			]);
		}

		// Validasi IDOR
		$tabel = $this->db->table('m_list_tabel')
			->select('id, id_unitkerja, no_tabel')
			->where('id', (int)$stagedData['id_tahun_tabel'])
			->get()->getRow();

		if (!$tabel) {
			return $this->response->setStatusCode(404)->setJSON([
				'status'  => 'error',
				'message' => 'Data tabel tidak ditemukan.'
			]);
		}

		if (!$this->canManageTable($tabel)) {
			return $this->response->setStatusCode(403)->setJSON([
				'status'     => 'error',
				'message'    => 'Akses ditolak! Anda tidak memiliki izin untuk mengunggah data pada tabel milik OPD/instansi lain.',
				'csrf_token' => csrf_token(),
				'csrf_hash'  => csrf_hash(),
			]);
		}

		$filledCount = (int)($stagedData['filled_cells'] ?? 0);
		if ($filledCount === 0) {
			return $this->response->setStatusCode(422)->setJSON([
				'status'     => 'error',
				'message'    => 'Tidak ada data yang dapat disimpan karena seluruh sel data dalam berkas Excel masih kosong (0 sel terisi). Silakan isi angka pada kolom data berkas template terlebih dahulu.',
				'csrf_token' => csrf_token(),
				'csrf_hash'  => csrf_hash(),
			]);
		}

		try {
			$this->db->transStart();

			$mTabelDinamis   = new \App\Models\M_tabeldinamis();
			$tahunDataTarget = (int)$stagedData['tahun_data'];
			$cellsData       = $stagedData['cells_data'] ?? [];
			$reqUk           = trim((string)($this->request->getPost('target_unitkerja') ?: ($stagedData['target_unitkerja'] ?? '')));
			$kontributors    = $mTabelDinamis->getKontributorTabel((int)$tabel->id);
			$uploadUk        = '';
			if (count($kontributors) > 1) {
				if (!$this->isAdminBps()) {
					$uploadUk = trim((string)$this->session->get('admin_unitkerja'));
				} elseif ($reqUk !== '' && in_array($reqUk, $kontributors, true)) {
					$uploadUk = $reqUk;
				} else {
					throw new \Exception("Pilih kode instansi pada dropdown terlebih dahulu sebelum mengunggah data untuk tabel multi-instansi.");
				}
			}

			$affected = $mTabelDinamis->saveNilaiBatch((int)$stagedData['id_indikator'], $cellsData, $tahunDataTarget, $uploadUk);

			// Update status pengisian di t_status_tahunan
			$ta           = (int)($this->session->get('admin_ta') ?: ($this->session->get('tahun') ?: date('Y')));
			$uploaderName = $this->session->get('admin_nama') ?: ($this->session->get('admin_user') ?: 'Walidata');
			$catatan      = "Diunggah oleh {$uploaderName} pada " . date('d/m/Y H:i');

			$tahunTargetDda = !empty($tahunDataTarget) ? ($tahunDataTarget + 1) : (int)$ta;
			$mTabelDinamis->upsertStatusTahunan((int)$tabel->id, (int)$tahunTargetDda, [
				'is_periksa'      => 1,
				'is_confirm'      => '2',
				'catatan_periksa' => $catatan
			], $uploadUk);

			$this->db->transComplete();

			if ($this->db->transStatus() === false) {
				throw new \Exception("Gagal menyimpan data ke database. Seluruh transaksi dibatalkan (rollback).");
			}

			// Hapus session staging token setelah berhasil commit
			$this->session->remove($sessionKey);

			// Sinkronisasi Cache Snapshot DDA (Matching PDF & Live Validation)
			try {
				$tahunTabel = (string)$ta;
				$cleanNo    = trim(preg_replace('/^(?:tabel|table)\s*/i', '', $tabel->no_tabel ?? ''));
				$cleanNo    = rtrim($cleanNo, '.');

				$dbJsonPath = WRITEPATH . "uploads/dda_db_{$tahunTabel}.json";
				if (file_exists($dbJsonPath)) {
					$dynInfoAfter = $mTabelDinamis->exportSingleDynamicTable((int)$tabel->id);
					$dbList       = json_decode(@file_get_contents($dbJsonPath), true) ?? [];
					foreach ($dbList as &$dbItem) {
						if ((int)($dbItem['id_db'] ?? 0) === (int)$tabel->id || trim($dbItem['nomor_tabel'] ?? '') === $cleanNo) {
							$dbItem['dynamic_empty'] = false;
							if (!empty($dynInfoAfter['dynamic_grid'])) {
								$dbItem['dynamic_grid'] = $dynInfoAfter['dynamic_grid'];
							}
							$dbItem['cell_count'] = $dynInfoAfter['cell_count'] ?? $filledCount;
							break;
						}
					}
					unset($dbItem);
					@file_put_contents($dbJsonPath, json_encode($dbList, JSON_UNESCAPED_UNICODE));
				}
			} catch (\Throwable $eSnap) {
				log_message('error', 'Gagal update snapshot JSON: ' . $eSnap->getMessage());
			}

			$tblNo    = trim((string)($tabel->no_tabel ?? ''));
			$tblJudul = trim((string)($tabel->judul_ind ?? ''));
			$tblLabel = $tblNo !== '' ? trim('Tabel ' . $tblNo . ' ' . $tblJudul) : ($tblJudul !== '' ? $tblJudul : ('Tabel ID ' . (int)($tabel->id ?? 0)));
			ActivityLogService::record('dda', 'Upload Excel', 'Mengunggah Excel ' . mb_strimwidth($tblLabel, 0, 220, '...') . " ({$filledCount} sel terisi, Tahun {$ta})", [
				'target_type' => 'tabel',
				'target_id'   => (string)($tabel->id ?? ''),
				'metadata'    => [
					'ID Tabel'    => (int)($tabel->id ?? 0),
					'Tahun DDA'   => (int)$ta,
					'Sel Terisi'  => (int)$filledCount,
					'Kontributor' => $uploadUk !== '' ? $uploadUk : (string)($tabel->id_unitkerja ?? ''),
				],
			]);

			return $this->response->setJSON([
				'status'       => 'success',
				'message'      => 'Data pengisian tabel dinamis berhasil diverifikasi dan disimpan ke database.',
				'filled_cells' => $filledCount,
				'csrf_token'   => csrf_token(),
				'csrf_hash'    => csrf_hash(),
			]);
		} catch (\Throwable $e) {
			$this->db->transRollback();
			log_message('error', 'Error confirm_upload_excel_dinamis: ' . $e->getMessage());
			return $this->response->setStatusCode(500)->setJSON([
				'status'     => 'error',
				'message'    => 'Terjadi kesalahan sistem saat menyimpan data: ' . $e->getMessage(),
				'csrf_token' => csrf_token(),
				'csrf_hash'  => csrf_hash(),
			]);
		}
	}
	public function upload_excel_dinamis()
	{
		// Cek otentikasi login
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			if ($this->request->isAJAX()) {
				return $this->response->setStatusCode(401)->setJSON([
					'status'  => 'error',
					'message' => 'Sesi login telah berakhir. Silakan login kembali.'
				]);
			}
			return redirect()->to("admin/login");
		}

		if (!can('input_dda_input')) {
			if ($this->request->isAJAX()) {
				return $this->response->setStatusCode(403)->setJSON([
					'status'  => 'error',
					'message' => 'Akses ditolak: Walidata OPD tidak berwenang mengunggah berkas Excel.'
				]);
			}
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">Akses ditolak: Walidata OPD tidak berwenang mengunggah berkas Excel.</div>');
			return redirect()->back();
		}

		$id_tahun_tabel = (int)$this->request->getPost('id_tahun_tabel');
		if (empty($id_tahun_tabel)) {
			$errMsg = 'ID Tabel tidak valid.';
			if ($this->request->isAJAX()) {
				return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => $errMsg]);
			}
			$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">{$errMsg}</div>");
			return redirect()->back();
		}

		// Proteksi IDOR: Validasi keberadaan tabel & otorisasi kepemilikan OPD
		$tabel = $this->db->table('m_list_tabel')
			->select('id, id_unitkerja, no_tabel')
			->where('id', $id_tahun_tabel)
			->get()->getRow();

		if (!$tabel) {
			$errMsg = 'Data tabel tidak ditemukan.';
			if ($this->request->isAJAX()) {
				return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => $errMsg]);
			}
			$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">{$errMsg}</div>");
			return redirect()->back();
		}

		if (!$this->canManageTable($tabel)) {
			$errMsg = 'Akses ditolak! Anda tidak memiliki izin untuk mengunggah data pada tabel milik OPD/instansi lain.';
			if ($this->request->isAJAX()) {
				return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => $errMsg]);
			}
			$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">{$errMsg}</div>");
			return redirect()->back();
		}

		$file = $this->request->getFile('file_excel');
		if (!$file || !$file->isValid()) {
			$errMsg = 'Berkas Excel tidak valid atau belum dipilih.';
			if ($this->request->isAJAX()) {
				return $this->response->setJSON(['status' => 'error', 'message' => $errMsg]);
			}
			$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">{$errMsg}</div>");
			return redirect()->back();
		}

		$uploadErr = $this->validateUploadedAsset(
			$file,
			['xlsx'],
			['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip', 'application/octet-stream'],
			15 * 1024 * 1024,
			'PK'
		);
		if ($uploadErr !== null) {
			if ($this->request->isAJAX()) {
				return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => $uploadErr]);
			}
			$this->session->setFlashdata("k", "<div class=\"alert alert-danger\" id=\"alert\">" . esc($uploadErr) . "</div>");
			return redirect()->back();
		}

		try {
			$this->db->transStart();

			$ta = (int)($this->session->get('admin_ta') ?: ($this->session->get('tahun') ?: date('Y')));
			$defaultTahunData = $ta - 1;
			$tahun_data_post = (int)$this->request->getPost('tahun_data') ?: $defaultTahunData;
			$parser = new \App\Libraries\ExcelDataParser();
			$parseResult = $parser->parse($file->getTempName(), $id_tahun_tabel, $tahun_data_post);

			// Validasi Opsi A: Tolak jika berkas template 100% kosong (0 sel terisi)
			if ((int)($parseResult['filled_cells'] ?? 0) === 0) {
				$this->db->transRollback();
				$errMsg = 'Berkas Excel yang diunggah masih kosong (0 sel terisi). Harap lengkapi nilai atau simbol statistik BPS (misal: "-" atau "...") sebelum mengunggah.';
				if ($this->request->isAJAX()) {
					return $this->response->setStatusCode(422)->setJSON([
						'status'  => 'error',
						'message' => $errMsg
					]);
				}
				$this->session->setFlashdata("k", "<div class=\"alert alert-warning d-flex align-items-center gap-2\" id=\"alert\"><i class=\"bi bi-exclamation-triangle-fill fs-5\"></i><div>{$errMsg}</div></div>");
				return redirect()->back();
			}

			$mTabelDinamis = new \App\Models\M_tabeldinamis();
			$tahunDataTarget = (int)($parseResult['tahun_data'] ?? $defaultTahunData);
			$reqUk           = trim((string)($this->request->getPost('target_unitkerja') ?: ''));
			$kontributors    = $mTabelDinamis->getKontributorTabel((int)$tabel->id);
			$uploadUk        = '';
			if (count($kontributors) > 1) {
				if (!$this->isAdminBps()) {
					$uploadUk = trim((string)$this->session->get('admin_unitkerja'));
				} elseif ($reqUk !== '' && in_array($reqUk, $kontributors, true)) {
					$uploadUk = $reqUk;
				} else {
					throw new \Exception("Pilih kode instansi pada dropdown terlebih dahulu sebelum mengunggah data untuk tabel multi-instansi.");
				}
			}

			$affected = $mTabelDinamis->saveNilaiBatch((int)$parseResult['id_indikator'], $parseResult['cells_data'], $tahunDataTarget, $uploadUk);

			// Update status pengisian di t_status_tahunan
			$uploaderName = $this->session->get('admin_nama') ?: ($this->session->get('admin_user') ?: 'Walidata');
			$catatan = "Diunggah oleh {$uploaderName} pada " . date('d/m/Y H:i');

			$tahunTargetDda = !empty($tahunDataTarget) ? ($tahunDataTarget + 1) : (int)$ta;
			$mTabelDinamis->upsertStatusTahunan((int)$tabel->id, (int)$tahunTargetDda, [
				'is_periksa'      => 1,
				'is_confirm'      => '2',
				'catatan_periksa' => $catatan
			], $uploadUk);

			$this->db->transComplete();

			if ($this->db->transStatus() === false) {
				throw new \Exception("Gagal menyimpan data ke database. Seluruh transaksi dibatalkan (rollback).");
			}

			// Sinkronisasi Cache Snapshot DDA (Matching PDF & Live Validation)
			try {
				$tahunTabel = (string)$ta;
				$cleanNo = trim(preg_replace('/^(?:tabel|table)\s*/i', '', $tabel->no_tabel ?? ''));
				$cleanNo = rtrim($cleanNo, '.');

				$dbJsonPath = WRITEPATH . "uploads/dda_db_{$tahunTabel}.json";
				if (file_exists($dbJsonPath)) {
					$dynInfoAfter = $mTabelDinamis->exportSingleDynamicTable((int)$tabel->id);
					$dbList = json_decode(@file_get_contents($dbJsonPath), true) ?? [];
					foreach ($dbList as &$dbItem) {
						if ((int)($dbItem['id_db'] ?? 0) === (int)$tabel->id || trim($dbItem['nomor_tabel'] ?? '') === $cleanNo) {
							$dbItem['dynamic_empty'] = false;
							if (!empty($dynInfoAfter['dynamic_grid'])) {
								$dbItem['dynamic_grid'] = $dynInfoAfter['dynamic_grid'];
							}
							$dbItem['cell_count'] = $dynInfoAfter['cell_count'] ?? (int)$parseResult['filled_cells'];
							break;
						}
					}
					unset($dbItem);
					@file_put_contents($dbJsonPath, json_encode($dbList, JSON_UNESCAPED_UNICODE));
				}

				// Perbarui status 'api_empty' di dda_state_{ta}.json agar tidak tertinggal sebagai Data Kosong
				$statePath = WRITEPATH . "uploads/dda_state_{$tahunTabel}.json";
				if (file_exists($statePath) && !empty($cleanNo)) {
					$stateData = json_decode(@file_get_contents($statePath), true) ?? [];
					if (isset($stateData[$cleanNo]) && ($stateData[$cleanNo]['status'] ?? '') === 'api_empty') {
						unset($stateData[$cleanNo]);
						@file_put_contents($statePath, json_encode($stateData, JSON_PRETTY_PRINT));
					}
				}
			} catch (\Throwable $eSync) {
				log_message('error', 'Gagal sinkronisasi cache dda_db setelah upload excel: ' . $eSync->getMessage());
			}

			ActivityLogService::record('dda', 'Upload Excel', "Mengunggah Excel tabel dinamis ID {$id_tabel} ({$parseResult['filled_cells']} sel terisi)", [
				'target_type' => 'tabel',
				'target_id'   => (string)$id_tabel,
				'metadata'    => [
					'ID Tabel'     => $id_tabel,
					'Tahun DDA'    => $tahunTabel ?? '',
					'Sel Terisi'   => (int)$parseResult['filled_cells'],
					'Total Sel'    => (int)$parseResult['total_cells'],
				],
			]);

			$successMsg = "Data tabel dinamis berhasil diimpor! Total <b>{$parseResult['filled_cells']}</b> sel data berhasil disimpan.";
			$this->session->setFlashdata("k", "<div class=\"alert alert-success d-flex align-items-center gap-2\" id=\"alert\"><i class=\"bi bi-check-circle-fill fs-5\"></i><div>{$successMsg}</div></div>");

			if ($this->request->isAJAX()) {
				return $this->response->setJSON([
					'status'       => 'success',
					'message'      => $successMsg,
					'total_cells'  => $parseResult['total_cells'],
					'filled_cells' => $parseResult['filled_cells'],
					'empty_cells'  => $parseResult['empty_cells'],
					'symbol_cells' => $parseResult['symbol_cells']
				]);
			}

			return redirect()->back();
		} catch (\Throwable $e) {
			$this->db->transRollback();
			$errMsg = $e->getMessage();
			if ($this->request->isAJAX()) {
				return $this->response->setStatusCode(422)->setJSON([
					'status'  => 'error',
					'message' => $errMsg
				]);
			}
			$this->session->setFlashdata("k", "<div class=\"alert alert-danger d-flex align-items-center gap-2\" id=\"alert\"><i class=\"bi bi-exclamation-triangle-fill fs-5\"></i><div>Gagal mengunggah Excel: " . htmlspecialchars($errMsg) . "</div></div>");
			return redirect()->back();
		}
	}

	/**
	 * Endpoint AJAX untuk Admin/LO menyimpan catatan bagi Walidata
	 */
	public function simpan_catatan_tabel()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Sesi login telah berakhir']);
		}

		$id = (int)$this->request->getPost('id');
		$catatan = trim((string)$this->request->getPost('catatan'));

		if (empty($id)) {
			return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'ID tabel tidak valid']);
		}

		// Proteksi IDOR: Cek keberadaan tabel & otorisasi kepemilikan OPD
		$ta = (int)($this->session->get('admin_ta') ?: date('Y'));
		$tabel = $this->db->table('m_list_tabel')
			->select('id, id_unitkerja')
			->where('id', $id)
			->get()->getRow();

		if (!$tabel) {
			return $this->response->setStatusCode(404)->setJSON([
				'status'  => 'error',
				'message' => 'Data tabel tidak ditemukan'
			]);
		}

		if (!$this->canManageTable($tabel)) {
			return $this->response->setStatusCode(403)->setJSON([
				'status'  => 'error',
				'message' => 'Akses ditolak! Anda tidak memiliki izin untuk memperbarui catatan tabel instansi lain.'
			]);
		}

		$target_uk = trim((string)$this->request->getPost('unitkerja'));
		$mTabelDinamis = new \App\Models\M_tabeldinamis();
		$kontributors = $mTabelDinamis->getKontributorTabel((int)$id);
		$statusUk = (count($kontributors) > 1 && $target_uk !== '' && in_array($target_uk, $kontributors, true)) ? $target_uk : '';
		$mTabelDinamis->upsertStatusTahunan((int)$id, $ta, ['catatan' => $catatan], $statusUk);

		ActivityLogService::record('dda', 'Simpan Catatan', "Menyimpan catatan pemeriksaan untuk tabel ID {$id} (Tahun {$ta})", [
			'target_type' => 'tabel',
			'target_id'   => (string)$id,
			'metadata'    => [
				'ID Tabel'  => (int)$id,
				'Tahun DDA' => $ta,
				'Catatan'   => $catatan !== '' ? mb_strimwidth($catatan, 0, 200, '...') : '-',
			],
		]);

		return $this->response->setJSON([
			'status'  => 'success',
			'message' => 'Catatan berhasil disimpan!',
			'catatan' => $catatan
		]);
	}

	/**
	 * Endpoint AJAX: Simpan Konfigurasi Tampilan Tabel Dinamis
	 * Menyimpan ke m_indikator_tabel.config_tampilan serta sinkronisasi posisi_hirarki & konfigurasi_total
	 */
	public function ajax_save_konfigurasi_tampilan_dinamis()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Sesi berakhir']);
		}
		if (in_array(\App\Libraries\RbacService::resolveRole(), ['walidata_opd', 'walidata_vertikal'], true)) {
			return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Akses ditolak! Walidata tidak berwenang mengubah konfigurasi tabel.']);
		}

		$id_indikator = (int)$this->request->getPost('id_indikator');
		if (!$id_indikator) {
			$id_tabel = (int)$this->request->getPost('id_tabel');
			if ($id_tabel > 0) {
				$ind = $this->db->table('m_indikator_tabel')->where('id_tabel', $id_tabel)->get()->getRow();
				if ($ind) $id_indikator = (int)$ind->id;
			}
		}

		if (!$id_indikator) {
			return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'ID Indikator tidak valid']);
		}

		$indRow = $this->db->table('m_indikator_tabel')->where('id', $id_indikator)->get()->getRow();
		if (!$indRow) {
			return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Indikator tabel tidak ditemukan']);
		}

		if (!empty($indRow->id_tabel)) {
			$tabelRow = $this->db->table('m_list_tabel')->where('id', (int)$indRow->id_tabel)->get()->getRow();
			if ($tabelRow && !$this->canManageTable($tabelRow)) {
				return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Akses ditolak! Anda tidak berwenang mengubah konfigurasi tabel instansi lain.']);
			}
		}

		$configRaw = $this->request->getPost('config_json');
		$cfg = [];
		if (!empty($configRaw)) {
			$cfg = json_decode($configRaw, true) ?: [];
		}

		$mergedConfig = [
			'total_horizontal'        => isset($cfg['total_horizontal']) ? (bool)$cfg['total_horizontal'] : ($this->request->getPost('total_horizontal') === '1' || $this->request->getPost('total_horizontal') === 'true'),
			'jenis_total_horizontal'  => $cfg['jenis_total_horizontal'] ?? ($this->request->getPost('jenis_total_horizontal') ?: 'sum'),
			'only_total_horizontal'   => isset($cfg['only_total_horizontal']) ? (bool)$cfg['only_total_horizontal'] : ($this->request->getPost('only_total_horizontal') === '1' || $this->request->getPost('only_total_horizontal') === 'true'),
			'group_total_horizontal'  => isset($cfg['group_total_horizontal']) ? (bool)$cfg['group_total_horizontal'] : ($this->request->getPost('group_total_horizontal') === '1' || $this->request->getPost('group_total_horizontal') === 'true'),
			'total_vertikal'          => isset($cfg['total_vertikal']) ? (bool)$cfg['total_vertikal'] : ($this->request->getPost('total_vertikal') === '1' || $this->request->getPost('total_vertikal') === 'true'),
			'jenis_total_vertikal'    => $cfg['jenis_total_vertikal'] ?? ($this->request->getPost('jenis_total_vertikal') ?: 'default'),
			'label_total_kustom'      => $cfg['label_total_kustom'] ?? ($this->request->getPost('label_total_kustom') ?: ''),
			'tahun_runtun_waktu'      => $cfg['tahun_runtun_waktu'] ?? ($this->request->getPost('tahun_runtun_waktu') ?: []),
			'group_by_region'         => isset($cfg['group_by_region']) ? (bool)$cfg['group_by_region'] : ($this->request->getPost('group_by_region') === '1' || $this->request->getPost('group_by_region') === 'true'),
			'prioritas_karakteristik' => isset($cfg['prioritas_karakteristik']) ? (bool)$cfg['prioritas_karakteristik'] : ($this->request->getPost('prioritas_karakteristik') === '1' || $this->request->getPost('prioritas_karakteristik') === 'true'),
			'portrait_mode'           => isset($cfg['portrait_mode']) ? (bool)$cfg['portrait_mode'] : ($this->request->getPost('portrait_mode') === '1' || $this->request->getPost('portrait_mode') === 'true'),
			'portrait_split_col'      => isset($cfg['portrait_split_col']) ? (bool)$cfg['portrait_split_col'] : ($this->request->getPost('portrait_split_col') === '1' || $this->request->getPost('portrait_split_col') === 'true'),
		];

		// Sinkronisasi posisi_hirarki
		$posisi_hirarki = 'periode_atas';
		if ($mergedConfig['portrait_mode']) {
			$posisi_hirarki = $mergedConfig['portrait_split_col'] ? 'periode_baris_pisah' : 'periode_baris';
		} elseif ($mergedConfig['prioritas_karakteristik']) {
			$posisi_hirarki = 'kolom_atas';
		}

		// Sinkronisasi konfigurasi_total
		$konfigurasi_total = 'default';
		if (!$mergedConfig['total_vertikal']) {
			$konfigurasi_total = 'none';
		} else {
			$konfigurasi_total = $mergedConfig['jenis_total_vertikal'] ?: 'default';
		}

		$updateData = [
			'config_tampilan'    => json_encode($mergedConfig),
			'posisi_hirarki'     => $posisi_hirarki,
			'konfigurasi_total'  => $konfigurasi_total,
			'label_total_kustom' => !empty($mergedConfig['label_total_kustom']) ? $mergedConfig['label_total_kustom'] : null,
			'updated_at'         => date('Y-m-d H:i:s'),
		];

		if ($this->request->getPost('satuan') !== null) {
			$updateData['satuan'] = trim((string)$this->request->getPost('satuan'));
		}
		if ($this->request->getPost('desimal') !== null) {
			$updateData['desimal'] = (int)$this->request->getPost('desimal');
		}
		if ($this->request->getPost('tampilan_baris') !== null) {
			$updateData['tampilan_baris'] = trim((string)$this->request->getPost('tampilan_baris'));
		}
		if ($this->request->getPost('kolom_nomor') !== null) {
			$updateData['kolom_nomor'] = trim((string)$this->request->getPost('kolom_nomor'));
		}

		$this->db->table('m_indikator_tabel')->where('id', $id_indikator)->update($updateData);

		return $this->response->setJSON([
			'status'  => 'success',
			'message' => 'Konfigurasi tampilan tabel berhasil disimpan.',
			'config'  => $mergedConfig,
		]);
	}

	/**
	 * Endpoint AJAX: Kunci Pilihan Tahun Ini Sebagai Default Tampil
	 */
	public function ajax_save_default_tahun_tampil()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Sesi berakhir']);
		}
		if (!can('master_tabel')) {
			return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Akses ditolak! Hanya Admin BPS dan Super Admin yang berwenang mengunci tahun default publikasi.']);
		}

		$id_indikator = (int)$this->request->getPost('id_indikator');
		if (!$id_indikator) {
			$id_tabel = (int)$this->request->getPost('id_tabel');
			if ($id_tabel > 0) {
				$ind = $this->db->table('m_indikator_tabel')->where('id_tabel', $id_tabel)->get()->getRow();
				if ($ind) $id_indikator = (int)$ind->id;
			}
		}

		if (!$id_indikator) {
			return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'ID Indikator tidak valid']);
		}

		$indRow = $this->db->table('m_indikator_tabel')->where('id', $id_indikator)->get()->getRow();
		if (!$indRow) {
			return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Indikator tabel tidak ditemukan']);
		}

		if (!empty($indRow->id_tabel)) {
			$tabelRow = $this->db->table('m_list_tabel')->where('id', (int)$indRow->id_tabel)->get()->getRow();
			if ($tabelRow && !$this->canManageTable($tabelRow)) {
				return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Akses ditolak! Anda tidak berwenang mengubah konfigurasi tabel instansi lain.']);
			}
		}

		$tahun_tampil_raw = $this->request->getPost('tahun_tampil');
		$years = [];
		if (is_array($tahun_tampil_raw)) {
			$years = $tahun_tampil_raw;
		} elseif (!empty($tahun_tampil_raw)) {
			$years = explode(',', (string)$tahun_tampil_raw);
		}

		$cleanYears = array_values(array_unique(array_filter(array_map('intval', $years))));
		sort($cleanYears);
		$tahunStr = implode(',', $cleanYears);

		$this->db->table('m_indikator_tabel')
			->where('id', $id_indikator)
			->update([
				'tahun_tampil' => $tahunStr ?: null,
				'updated_at'   => date('Y-m-d H:i:s'),
			]);

		return $this->response->setJSON([
			'status'       => 'success',
			'message'      => 'Tahun tampil default berhasil dikunci.',
			'tahun_tampil' => $tahunStr,
		]);
	}

	/**
	 * Endpoint AJAX: Preview Cepat 5 Baris Matriks Tabel Dinamis
	 * Menghasilkan cuplikan HTML 5 baris table_matrix_dinamis tanpa menyimpan ke database.
	 */
	public function ajax_preview_matrix_dinamis()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Sesi berakhir']);
		}

		$id_tabel = (int)$this->request->getPost('id_tabel');
		$id_indikator = (int)$this->request->getPost('id_indikator');
		if (!$id_tabel && !$id_indikator) {
			return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'ID Tabel atau Indikator tidak valid']);
		}

		$ta = (int)($this->session->get('admin_ta') ?: ($this->session->get('tahun') ?: date('Y')));
		$thDataDefault = (int)$ta - 1;
		$mTabelDinamis = new \App\Models\M_tabeldinamis();
		$context = $mTabelDinamis->resolveTableContext($id_tabel ?: $id_indikator, $ta);
		$tabel = $context['tabel'] ?? null;
		$indikator = $context['indikator'] ?? null;

		if (!$tabel) {
			return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Data tabel tidak ditemukan']);
		}

		// Lengkapi objek tabel
		$tabel->id_tahun_tabel = (int)$tabel->id;
		$tabel->id_master_tabel = (int)$tabel->id;

		$structureKolom  = null;
		$itemsKolom      = [];
		$itemsBaris      = [];
		$kelompokBaris   = null;
		$itemsPeriode    = [];
		$kelompokPeriode = null;
		$nilaiMap        = [];
		$available_years = [];
		$selected_years  = [];
		$configTampilan  = [
			'total_horizontal'        => false,
			'jenis_total_horizontal'  => 'sum',
			'only_total_horizontal'   => false,
			'group_total_horizontal'  => false,
			'total_vertikal'          => true,
			'jenis_total_vertikal'    => 'default',
			'label_total_kustom'      => '',
			'group_by_region'         => true,
			'prioritas_karakteristik' => false,
			'portrait_mode'           => false,
			'portrait_split_col'      => false,
		];

		if ($indikator) {
			if (!empty($indikator->config_tampilan)) {
				$decodedCfg = json_decode($indikator->config_tampilan, true);
				if (is_array($decodedCfg)) {
					$configTampilan = array_merge($configTampilan, $decodedCfg);
				}
			}

			// Timpa konfigurasi dari payload preview
			$configRaw = $this->request->getPost('config_json');
			if (!empty($configRaw)) {
				$prevCfg = is_array($configRaw) ? $configRaw : json_decode($configRaw, true);
				if (is_array($prevCfg)) {
					$configTampilan = array_merge($configTampilan, $prevCfg);
					if (isset($prevCfg['satuan'])) $indikator->satuan = $prevCfg['satuan'];
					if (isset($prevCfg['desimal'])) $indikator->desimal = (int)$prevCfg['desimal'];
					if (isset($prevCfg['tampilan_baris'])) $indikator->tampilan_baris = $prevCfg['tampilan_baris'];
					if (isset($prevCfg['kolom_nomor'])) $indikator->kolom_nomor = $prevCfg['kolom_nomor'];
					if (isset($prevCfg['tingkat_kolom'])) $indikator->tingkat_kolom = $prevCfg['tingkat_kolom'];
				}
			}

			if (!empty($indikator->id_karakteristik_kelompok)) {
				$itemsKolom     = $mTabelDinamis->getKarakteristikItems((int)$indikator->id_karakteristik_kelompok);
				$structureKolom = $mTabelDinamis->buildColumnStructure($itemsKolom);
			}

			if (!empty($indikator->id_baris_kelompok)) {
				$kelompokBaris = $mTabelDinamis->getBarisKelompok((int)$indikator->id_baris_kelompok);
				$itemsBaris    = $mTabelDinamis->getBarisItems((int)$indikator->id_baris_kelompok);
			}

			if (!empty($indikator->id_periode_kelompok)) {
				$kelompokPeriode = $mTabelDinamis->getPeriodeKelompok((int)$indikator->id_periode_kelompok);
				$itemsPeriode    = $mTabelDinamis->getPeriodeItems((int)$indikator->id_periode_kelompok);
			}

			$available_years = $mTabelDinamis->getAvailableYears((int)$indikator->id);

			$reqYears = $this->request->getPost('tahun') ?: $this->request->getPost('years') ?: $this->request->getGet('tahun');
			$rawReqList = [];
			if (!empty($reqYears)) {
				$rawReqList = is_array($reqYears) ? $reqYears : explode(',', (string)$reqYears);
			}

			$selected_years = $mTabelDinamis->resolveDisplayYears($indikator->tahun_tampil ?? null, (int)$ta, $rawReqList, $indikator);
			sort($selected_years);

			// Ambil nilai dari t_nilai_dinamis (Optimasi Index Seek)
			$cleanYears = array_values(array_filter(array_map('intval', $selected_years)));
			$nilaiBuilder = $this->db->table('t_nilai_dinamis')
				->where('id_indikator', (int)$indikator->id);
			if (!empty($cleanYears)) {
				$nilaiBuilder->whereIn('tahun_data', $cleanYears);
			}
			$nilaiRows = $nilaiBuilder->get()->getResult();

			foreach ($nilaiRows as $nr) {
				$th = (int)$nr->tahun_data;
				$bId = (int)$nr->id_baris_item;
				$kId = (int)$nr->id_karakteristik_item;
				$pId = (int)($nr->id_periode_item ?? 0);

				$nilaiMap[$th][$bId][$kId][$pId] = [
					'nilai'          => $nr->nilai !== null ? (float)$nr->nilai : null,
					'simbol'         => $nr->simbol ?: null,
					'jumlah_desimal' => $nr->jumlah_desimal !== null ? (int)$nr->jumlah_desimal : null,
				];
			}
		} else {
			$available_years = [$ta];
			$selected_years = [$ta];
		}

		// Batasi hanya 5 baris data pertama untuk preview cepat (dengan menyertakan header kategori jika ada)
		$previewItemsBaris = [];
		$dataRowCount = 0;
		foreach ($itemsBaris as $b) {
			$previewItemsBaris[] = $b;
			$tipeBaris = strtolower(trim($b->tipe_baris ?? 'data'));
			$lowerBaris = strtolower(trim($b->nama_baris_ind ?? ''));
			$isHeader = ($tipeBaris === 'kategori' || $lowerBaris === 'kabupaten' || $lowerBaris === 'kota');
			if (!$isHeader) {
				$dataRowCount++;
				if ($dataRowCount >= 5) {
					break;
				}
			}
		}
		if (empty($previewItemsBaris)) {
			$previewItemsBaris = array_slice($itemsBaris, 0, 5);
		}

		$viewData = [
			'tabel'            => $tabel,
			'indikator'        => $indikator,
			'structureKolom'   => $structureKolom,
			'itemsKolom'       => $itemsKolom,
			'itemsBaris'       => $previewItemsBaris,
			'kelompokBaris'    => $kelompokBaris,
			'itemsPeriode'     => $itemsPeriode,
			'kelompokPeriode'  => $kelompokPeriode,
			'nilaiMap'         => $nilaiMap,
			'available_years'  => $available_years,
			'selected_years'   => $selected_years,
			'config_tampilan'  => $configTampilan,
			'matrix_dom_id'    => 'table-dinamis-matrix-preview',
			'isPreview'        => true,
		];

		$html = view('admin/parts/table_matrix_dinamis', $viewData);

		return $this->response->setJSON([
			'status' => 'success',
			'html'   => $html,
		]);
	}

	/**
	 * Helper: parse & sanitize query filters for Log Aktivitas.
	 */
	private function parseActivityLogFilters(): array
	{
		$q        = trim((string)($this->request->getGet('q') ?? ''));
		$modul    = strtolower(trim((string)($this->request->getGet('modul') ?? 'all')));
		$status   = strtolower(trim((string)($this->request->getGet('status') ?? 'all')));
		$dateFrom = trim((string)($this->request->getGet('date_from') ?? ''));
		$dateTo   = trim((string)($this->request->getGet('date_to') ?? ''));

		if ($modul !== 'all' && !array_key_exists($modul, ActivityLogService::MODUL_LABELS)) {
			$modul = 'all';
		}
		if ($status !== 'all' && !in_array($status, ActivityLogService::STATUS_ALLOWED, true)) {
			$status = 'all';
		}
		if ($dateFrom !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) {
			$dateFrom = '';
		}
		if ($dateTo !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
			$dateTo = '';
		}

		return [
			'q'         => $q,
			'modul'     => $modul,
			'status'    => $status,
			'date_from' => $dateFrom,
			'date_to'   => $dateTo,
		];
	}

	/**
	 * Helper: build parameterized WHERE clause for t_activity_log.
	 */
	private function buildActivityLogWhere(array $filters): array
	{
		$where  = [];
		$params = [];

		if ($filters['modul'] !== 'all') {
			$where[]  = 'l.modul = ?';
			$params[] = $filters['modul'];
		}
		if ($filters['status'] !== 'all') {
			$where[]  = 'l.status = ?';
			$params[] = $filters['status'];
		}
		if ($filters['date_from'] !== '') {
			$where[]  = 'l.created_at >= ?';
			$params[] = $filters['date_from'] . ' 00:00:00';
		}
		if ($filters['date_to'] !== '') {
			$where[]  = 'l.created_at <= ?';
			$params[] = $filters['date_to'] . ' 23:59:59';
		}
		if ($filters['q'] !== '') {
			$like     = '%' . $filters['q'] . '%';
			$where[]  = '(l.nama LIKE ? OR l.username LIKE ? OR l.deskripsi LIKE ? OR l.aksi LIKE ? OR l.ip_address LIKE ?)';
			$params[] = $like;
			$params[] = $like;
			$params[] = $like;
			$params[] = $like;
			$params[] = $like;
		}

		$whereSql = !empty($where) ? ('WHERE ' . implode(' AND ', $where)) : '';
		return [$whereSql, $params];
	}

	/**
	 * Halaman Log Aktivitas (Super Admin & Admin).
	 */
	public function log_aktivitas()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to('admin/login');
		}
		if (!\App\Libraries\RbacService::can('activity_log', $this->session)) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">Akses ditolak.</div>');
			return redirect()->to('admin');
		}

		$filters = $this->parseActivityLogFilters();
		$perPage = 25;
		$curPage = max(1, (int)($this->request->getGet('page') ?? 1));

		[$whereSql, $params] = $this->buildActivityLogWhere($filters);

		$totalRow   = $this->db->query("SELECT COUNT(*) AS cnt FROM t_activity_log l {$whereSql}", $params)->getRow();
		$totalRows  = (int)($totalRow->cnt ?? 0);
		$totalPages = max(1, (int)ceil($totalRows / $perPage));
		if ($curPage > $totalPages) {
			$curPage = $totalPages;
		}
		$offset = ($curPage - 1) * $perPage;

		$listParams   = array_merge($params, [$perPage, $offset]);
		$logs = $this->db->query(
			"SELECT l.*, u.unitkerja_ind AS nama_instansi
			 FROM t_activity_log l
			 LEFT JOIN m_unitkerja u ON u.id_unitkerja = l.id_unitkerja
			 {$whereSql}
			 ORDER BY l.id DESC
			 LIMIT ? OFFSET ?",
			$listParams
		)->getResult();

		$todayStart = date('Y-m-d 00:00:00');
		$kpiRow = $this->db->query(
			"SELECT
				COUNT(*) AS total_today,
				SUM(CASE WHEN modul = 'auth' THEN 1 ELSE 0 END) AS auth_today,
				SUM(CASE WHEN modul = 'dda' THEN 1 ELSE 0 END) AS dda_today,
				SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) AS failed_today
			 FROM t_activity_log
			 WHERE created_at >= ?",
			[$todayStart]
		)->getRow();

		$a['logs']          = $logs;
		$a['filters']       = $filters;
		$a['kpi']           = [
			'today'  => (int)($kpiRow->total_today ?? 0),
			'auth'   => (int)($kpiRow->auth_today ?? 0),
			'dda'    => (int)($kpiRow->dda_today ?? 0),
			'failed' => (int)($kpiRow->failed_today ?? 0),
		];
		$a['pagination']    = [
			'page'        => $curPage,
			'per_page'    => $perPage,
			'total'       => $totalRows,
			'total_pages' => $totalPages,
		];
		$a['is_superadmin'] = (\App\Libraries\RbacService::resolveRole($this->session) === 'superadmin');
		$a['page']          = 'l_log_aktivitas';

		return view('admin/index', $a);
	}

	/**
	 * Export CSV Log Aktivitas sesuai filter aktif (maks 10.000 baris).
	 */
	public function export_log_aktivitas()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to('admin/login');
		}
		if (!\App\Libraries\RbacService::can('activity_log', $this->session)) {
			return redirect()->to('admin');
		}

		$filters = $this->parseActivityLogFilters();
		[$whereSql, $params] = $this->buildActivityLogWhere($filters);

		$rows = $this->db->query(
			"SELECT l.created_at, l.nama, l.username, l.role, COALESCE(u.unitkerja_ind, l.id_unitkerja, '-') AS instansi,
			        l.modul, l.aksi, l.status, l.deskripsi, l.ip_address
			 FROM t_activity_log l
			 LEFT JOIN m_unitkerja u ON u.id_unitkerja = l.id_unitkerja
			 {$whereSql}
			 ORDER BY l.id DESC
			 LIMIT 10000",
			$params
		)->getResultArray();

		ActivityLogService::record('user', 'Export Log', 'Mengekspor ' . count($rows) . ' baris log aktivitas ke CSV', [
			'metadata' => [
				'Jumlah Baris' => count($rows),
				'Filter Modul' => $filters['modul'],
				'Filter Status' => $filters['status'],
			],
		]);

		$safeCsvCell = static function ($val): string {
			$str = (string)($val ?? '');
			if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
				return "'" . $str;
			}
			return $str;
		};

		$fh = fopen('php://temp', 'r+');
		fwrite($fh, "\xEF\xBB\xBF");
		fputcsv($fh, ['Waktu', 'Nama', 'Username', 'Role', 'Instansi', 'Modul', 'Aksi', 'Status', 'Deskripsi', 'IP Address']);
		foreach ($rows as $r) {
			fputcsv($fh, [
				$safeCsvCell($r['created_at']),
				$safeCsvCell($r['nama']),
				$safeCsvCell($r['username']),
				$safeCsvCell($r['role']),
				$safeCsvCell($r['instansi']),
				$safeCsvCell(ActivityLogService::getModulLabel((string)$r['modul'])),
				$safeCsvCell($r['aksi']),
				$safeCsvCell($r['status']),
				$safeCsvCell($r['deskripsi']),
				$safeCsvCell($r['ip_address']),
			]);
		}
		rewind($fh);
		$csv = stream_get_contents($fh);
		fclose($fh);

		$filename = 'log_aktivitas_aksara_' . date('Ymd_His') . '.csv';
		return $this->response
			->setHeader('Content-Type', 'text/csv; charset=UTF-8')
			->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
			->setBody($csv);
	}

	/**
	 * Bersihkan log aktivitas yang lebih lama dari N hari (Khusus Super Admin).
	 */
	public function cleanup_log_aktivitas()
	{
		if (!$this->request->is('post')) {
			return redirect()->to('admin/log_aktivitas');
		}
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to('admin/login');
		}
		if (\App\Libraries\RbacService::resolveRole($this->session) !== 'superadmin') {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">Akses ditolak: Hanya Super Admin yang dapat membersihkan log lama.</div>');
			return redirect()->to('admin/log_aktivitas');
		}

		$days = (int)($this->request->getPost('retention_days') ?? 0);
		if (!in_array($days, [30, 90, 180, 365], true)) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">Rentang retensi tidak valid.</div>');
			return redirect()->to('admin/log_aktivitas');
		}

		$cutoff = date('Y-m-d H:i:s', strtotime('-' . $days . ' days'));
		$this->db->query("DELETE FROM t_activity_log WHERE created_at < ?", [$cutoff]);
		$deleted = (int)$this->db->affectedRows();

		ActivityLogService::record('user', 'Bersihkan Log Lama', "Membersihkan {$deleted} log aktivitas yang lebih lama dari {$days} hari", [
			'status'   => 'warning',
			'metadata' => [
				'Retensi'       => $days . ' hari',
				'Batas Tanggal' => $cutoff,
				'Baris Dihapus' => $deleted,
			],
		]);

		$this->session->setFlashdata('k', '<div class="alert alert-success" id="alert">Berhasil membersihkan ' . number_format($deleted) . ' log aktivitas yang lebih lama dari ' . $days . ' hari.</div>');
		return redirect()->to('admin/log_aktivitas');
	}

	/**
	 * Halaman Master Bab & Sub-Bab DDA (Khusus Super Admin & Admin).
	 */
	public function master_bab()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to('admin/login');
		}
		if (!can('master_bab')) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert"><i class="bi bi-shield-x me-2"></i>Akses ditolak: Anda tidak memiliki izin untuk mengelola Master Bab & Sub-Bab.</div>');
			return redirect()->to('admin');
		}

		$mBab = new \App\Models\M_bab();
		$a = [
			'page'     => 'l_master_bab',
			'title'    => 'Master Bab & Sub-Bab',
			'ta'       => $this->session->get('admin_ta') ?: date('Y'),
			'list_bab' => $mBab->getAllBabWithSubBab(false),
		];

		return view('admin/index', $a);
	}

	public function ajax_get_bab_sub_bab()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Sesi berakhir.'])->setStatusCode(401);
		}

		$mBab = new \App\Models\M_bab();
		return $this->response->setJSON([
			'status' => 'success',
			'data'   => $mBab->getAllBabWithSubBab(true),
		]);
	}

	public function ajax_save_bab()
	{
		if (!$this->request->is('post')) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Metode tidak diizinkan.'])->setStatusCode(405);
		}
		if (!can('master_bab')) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Akses ditolak.'])->setStatusCode(403);
		}

		$idBab      = (int) ($this->request->getPost('id_bab') ?? 0);
		$syncKode   = (string) ($this->request->getPost('sync_no_tabel') ?? '1') === '1';
		$mBab       = new \App\Models\M_bab();
		$res        = $mBab->saveBab([
			'kode_bab'  => $this->request->getPost('kode_bab'),
			'nama_bab'  => $this->request->getPost('nama_bab'),
			'urutan'    => $this->request->getPost('urutan'),
			'is_active' => $this->request->getPost('is_active') ?? 1,
		], $idBab > 0 ? $idBab : null, $syncKode);

		return $this->response->setJSON([
			'status'     => $res['status'] ? 'success' : 'error',
			'message'    => $res['status'] ? 'Data Bab berhasil disimpan.' : ($res['message'] ?? 'Gagal menyimpan Bab.'),
			'csrf_token' => csrf_token(),
			'csrf_hash'  => csrf_hash(),
		]);
	}

	public function ajax_delete_bab()
	{
		if (!$this->request->is('post')) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Metode tidak diizinkan.'])->setStatusCode(405);
		}
		if (!can('master_bab')) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Akses ditolak.'])->setStatusCode(403);
		}

		$idBab = (int) ($this->request->getPost('id_bab') ?? 0);
		$mBab  = new \App\Models\M_bab();
		$res   = $mBab->deleteBab($idBab);

		return $this->response->setJSON([
			'status'     => $res['status'] ? 'success' : 'error',
			'message'    => $res['status'] ? 'Data Bab berhasil dihapus.' : ($res['message'] ?? 'Gagal menghapus Bab.'),
			'csrf_token' => csrf_token(),
			'csrf_hash'  => csrf_hash(),
		]);
	}

	public function ajax_save_sub_bab()
	{
		if (!$this->request->is('post')) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Metode tidak diizinkan.'])->setStatusCode(405);
		}
		if (!can('master_bab')) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Akses ditolak.'])->setStatusCode(403);
		}

		$idSubBab = (int) ($this->request->getPost('id_sub_bab') ?? 0);
		$syncKode = (string) ($this->request->getPost('sync_no_tabel') ?? '1') === '1';
		$mBab     = new \App\Models\M_bab();
		$res      = $mBab->saveSubBab([
			'id_bab'       => $this->request->getPost('id_bab'),
			'kode_sub_bab' => $this->request->getPost('kode_sub_bab'),
			'nama_sub_bab' => $this->request->getPost('nama_sub_bab'),
			'urutan'       => $this->request->getPost('urutan'),
			'is_active'    => $this->request->getPost('is_active') ?? 1,
		], $idSubBab > 0 ? $idSubBab : null, $syncKode);

		return $this->response->setJSON([
			'status'     => $res['status'] ? 'success' : 'error',
			'message'    => $res['status'] ? 'Data Sub-bab berhasil disimpan.' : ($res['message'] ?? 'Gagal menyimpan Sub-bab.'),
			'csrf_token' => csrf_token(),
			'csrf_hash'  => csrf_hash(),
		]);
	}

	public function ajax_delete_sub_bab()
	{
		if (!$this->request->is('post')) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Metode tidak diizinkan.'])->setStatusCode(405);
		}
		if (!can('master_bab')) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Akses ditolak.'])->setStatusCode(403);
		}

		$idSubBab = (int) ($this->request->getPost('id_sub_bab') ?? 0);
		$mBab     = new \App\Models\M_bab();
		$res      = $mBab->deleteSubBab($idSubBab);

		return $this->response->setJSON([
			'status'     => $res['status'] ? 'success' : 'error',
			'message'    => $res['status'] ? 'Data Sub-bab berhasil dihapus.' : ($res['message'] ?? 'Gagal menghapus Sub-bab.'),
			'csrf_token' => csrf_token(),
			'csrf_hash'  => csrf_hash(),
		]);
	}

	/**
	 * Halaman Export Excel Multi-Tabel (Tabel Dinamis & API Satu Data).
	 */
	public function export_excel()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to('admin/login');
		}
		if (!can('export_excel')) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert"><i class="bi bi-shield-x me-2"></i>Akses ditolak: Anda tidak memiliki izin untuk mengakses Export Excel.</div>');
			return redirect()->to('admin');
		}

		$mBab = new \App\Models\M_bab();
		$ta   = (int) ($this->session->get('admin_ta') ?: date('Y'));
		$a    = [
			'page'          => 'v_export_excel',
			'title'         => 'Export Excel Multi-Tabel',
			'ta'            => $ta,
			'list_bab'      => $mBab->getAllBabWithSubBab(true),
			'default_sampai'=> $ta > 2000 ? ($ta - 1) : ((int) date('Y') - 1),
		];
		$a['default_dari'] = max(2018, $a['default_sampai'] - 2);

		return view('admin/index', $a);
	}

	/**
	 * Endpoint AJAX mengambil daftar tabel aktif terfilter berdasarkan Bab, Sub-bab, Sumber Data, & pencarian.
	 */
	public function ajax_export_excel_tables()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Sesi berakhir.'])->setStatusCode(401);
		}
		if (!can('export_excel')) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Akses ditolak.'])->setStatusCode(403);
		}

		$kodeBab    = trim((string) ($this->request->getGet('kode_bab') ?? ''));
		$kodeSubBab = trim((string) ($this->request->getGet('kode_sub_bab') ?? ''));
		$sumber     = trim((string) ($this->request->getGet('sumber') ?? 'all'));
		$q          = trim((string) ($this->request->getGet('q') ?? ''));

		$builder = $this->db->table('m_list_tabel ml')
			->select("ml.id, ml.no_tabel, ml.judul_ind, (CASE WHEN ml.jenis_sumber = 'api_kominfo' THEN 0 WHEN ml.jenis_sumber = 'dinamis' THEN 1 WHEN mi.id IS NOT NULL THEN 1 ELSE 0 END) AS is_dynamic, COALESCE(u.unitkerja_ind, ml.id_unitkerja) AS unitkerja_ind", false)
			->join('m_unitkerja u', 'u.id_unitkerja = ml.id_unitkerja', 'left')
			->join('m_indikator_tabel mi', 'mi.id_tabel = ml.id', 'left')
			->where('ml.is_active', 1)
			->where('ml.no_tabel IS NOT NULL', null, false)
			->where("TRIM(ml.no_tabel) !=", '');

		if ($sumber === 'dinamis') {
			$builder->groupStart()
				->where('ml.jenis_sumber', 'dinamis')
				->orGroupStart()
					->where('ml.jenis_sumber !=', 'api_kominfo')
					->where('mi.id IS NOT NULL', null, false)
				->groupEnd()
			->groupEnd();
		} elseif ($sumber === 'api') {
			$builder->where('ml.jenis_sumber', 'api_kominfo');
		}

		if ($kodeSubBab !== '' && preg_match('/^[A-Za-z0-9]+(?:\.[A-Za-z0-9]+)*$/', $kodeSubBab)) {
			$builder->like('ml.no_tabel', $kodeSubBab . '.', 'after');
		} elseif ($kodeBab === '-') {
			$builder->groupStart()
				->where('ml.no_tabel', '-')
				->orWhere('ml.no_tabel', '-.-')
				->orLike('ml.no_tabel', '-.', 'after')
				->groupEnd();
		} elseif ($kodeBab !== '' && preg_match('/^[A-Za-z0-9]+$/', $kodeBab)) {
			$builder->like('ml.no_tabel', $kodeBab . '.', 'after');
		}

		if ($q !== '') {
			$builder->groupStart()
				->like('ml.no_tabel', $q)
				->orLike('ml.judul_ind', $q)
				->orLike('u.unitkerja_ind', $q)
				->groupEnd();
		}

		$rows = $builder->get()->getResultArray();

		usort($rows, static function ($a, $b) {
			$na = trim((string) ($a['no_tabel'] ?? ''));
			$nb = trim((string) ($b['no_tabel'] ?? ''));
			if ($na === '' && $nb !== '') {
				return -1;
			}
			if ($na !== '' && $nb === '') {
				return 1;
			}
			return strnatcasecmp($na, $nb);
		});

		return $this->response->setJSON([
			'status' => 'success',
			'data'   => $rows,
		]);
	}

	/**
	 * Generate & unduh file Excel (.xlsx) multi-sheet untuk tabel-tabel terpilih.
	 */
	public function do_export_excel_multi()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to('admin/login');
		}
		if (!can('export_excel')) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">Akses ditolak.</div>');
			return redirect()->to('admin');
		}

		$tableIds    = $this->request->getPost('table_ids');
		$dariTahun   = (int) ($this->request->getPost('dari_tahun') ?? (date('Y') - 3));
		$sampaiTahun = (int) ($this->request->getPost('sampai_tahun') ?? (date('Y') - 1));
		$customName  = trim((string) ($this->request->getPost('file_name') ?? ''));

		if (!is_array($tableIds) || empty($tableIds)) {
			if ($this->request->isAJAX()) {
				return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'Pilih minimal 1 tabel untuk diekspor.']);
			}
			$this->session->setFlashdata('k', '<div class="alert alert-warning" id="alert">Pilih minimal 1 tabel untuk diekspor.</div>');
			return redirect()->to('admin/export_excel');
		}
		if ($dariTahun < 1990 || $dariTahun > 2100 || $sampaiTahun < 1990 || $sampaiTahun > 2100) {
			if ($this->request->isAJAX()) {
				return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'Rentang tahun tidak valid.']);
			}
			$this->session->setFlashdata('k', '<div class="alert alert-warning" id="alert">Rentang tahun tidak valid.</div>');
			return redirect()->to('admin/export_excel');
		}

		// Lepas lock file session sebelum proses berat agar tab/AJAX lain tidak ikut terblokir
		if (session_status() === PHP_SESSION_ACTIVE) {
			session_write_close();
		}

		$exporter = new \App\Libraries\MultiExcelExporter();
		$result   = $exporter->generate($tableIds, $dariTahun, $sampaiTahun, $customName);

		if (empty($result['status'])) {
			$errMsg = (string) ($result['message'] ?? 'Gagal membuat file Excel.');
			if ($this->request->isAJAX()) {
				return $this->response->setStatusCode(500)->setJSON(['status' => 'error', 'message' => $errMsg]);
			}
			return redirect()->to('admin/export_excel');
		}

		// Sapu bersih file sisa ekspor yang berusia > 1 jam agar disk tidak menumpuk
		$exportDir = rtrim(WRITEPATH, '/\\') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'export_multi';
		if (is_dir($exportDir)) {
			$cutoff = time() - 3600;
			foreach (glob($exportDir . DIRECTORY_SEPARATOR . '*.xlsx') ?: [] as $staleFile) {
				if (is_file($staleFile) && @filemtime($staleFile) < $cutoff) {
					@unlink($staleFile);
				}
			}
		}

		$filePath = (string) ($result['file_path'] ?? '');
		$fileName = (string) ($result['file_name'] ?? 'export_dda.xlsx');
		$binary   = is_file($filePath) ? @file_get_contents($filePath) : false;
		if (is_file($filePath)) {
			@unlink($filePath);
		}
		if ($binary === false) {
			if ($this->request->isAJAX()) {
				return $this->response->setStatusCode(500)->setJSON(['status' => 'error', 'message' => 'Gagal membaca file hasil ekspor Excel.']);
			}
			return redirect()->to('admin/export_excel');
		}

		return $this->response
			->setHeader('X-Export-Filename', $fileName)
			->download($fileName, $binary);
	}

	/**
	 * Pastikan tabel fitur Dokumen & Surat tersedia dan seed template bawaan per tahun.
	 */
	private function ensureDokumenSuratTables(int $ta): void
	{
		$cache = \Config\Services::cache();
		$schemaCacheKey = 'dokumen_surat_schema_v1_' . $ta;
		if ($cache->get($schemaCacheKey)) {
			return;
		}

		$this->db->query("
			CREATE TABLE IF NOT EXISTS `t_surat_pengaturan` (
				`tahun` INT(4) NOT NULL,
				`teks_surat_bps` VARCHAR(255) NOT NULL DEFAULT '',
				`updated_by` VARCHAR(100) DEFAULT NULL,
				`updated_at` DATETIME DEFAULT NULL,
				PRIMARY KEY (`tahun`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
		");

		$this->db->query("
			CREATE TABLE IF NOT EXISTS `m_dokumen_surat` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`tahun` INT(4) NOT NULL,
				`judul` VARCHAR(255) NOT NULL,
				`keterangan` TEXT DEFAULT NULL,
				`jenis_dokumen` ENUM('umum','template_surat') NOT NULL DEFAULT 'umum',
				`target_instansi` ENUM('semua','opd','vertikal') NOT NULL DEFAULT 'semua',
				`teks_rujukan_opd` VARCHAR(255) DEFAULT NULL,
				`teks_rujukan_vertikal` VARCHAR(255) DEFAULT NULL,
				`nama_file_asli` VARCHAR(255) NOT NULL,
				`nama_file_simpan` VARCHAR(255) NOT NULL,
				`ukuran_file` INT(11) NOT NULL DEFAULT 0,
				`is_active` TINYINT(1) NOT NULL DEFAULT 1,
				`created_by` VARCHAR(100) DEFAULT NULL,
				`created_at` DATETIME DEFAULT NULL,
				`updated_at` DATETIME DEFAULT NULL,
				PRIMARY KEY (`id`),
				KEY `idx_dokumen_tahun_active` (`tahun`, `is_active`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
		");

		$this->db->query("
			CREATE TABLE IF NOT EXISTS `t_surat_opd` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`tahun` INT(4) NOT NULL,
				`id_unitkerja` VARCHAR(50) NOT NULL,
				`nama_file_asli` VARCHAR(255) NOT NULL,
				`nama_file_simpan` VARCHAR(255) NOT NULL,
				`ukuran_file` INT(11) NOT NULL DEFAULT 0,
				`catatan` VARCHAR(255) DEFAULT NULL,
				`uploaded_by` VARCHAR(100) DEFAULT NULL,
				`uploaded_at` DATETIME DEFAULT NULL,
				`updated_at` DATETIME DEFAULT NULL,
				PRIMARY KEY (`id`),
				UNIQUE KEY `uniq_surat_opd_tahun` (`tahun`, `id_unitkerja`),
				KEY `idx_surat_opd_tahun` (`tahun`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
		");

		// Tambahkan kolom baru bila tabel m_dokumen_surat sudah dibuat sebelumnya
		$dokCols = array_column($this->db->query("SHOW COLUMNS FROM m_dokumen_surat")->getResultArray(), 'Field');
		if (!in_array('target_instansi', $dokCols, true)) {
			$this->db->query("ALTER TABLE m_dokumen_surat ADD COLUMN `target_instansi` ENUM('semua','opd','vertikal') NOT NULL DEFAULT 'semua' AFTER `jenis_dokumen`");
		}
		if (!in_array('teks_rujukan_opd', $dokCols, true)) {
			$this->db->query("ALTER TABLE m_dokumen_surat ADD COLUMN `teks_rujukan_opd` VARCHAR(255) DEFAULT NULL AFTER `target_instansi`");
		}
		if (!in_array('teks_rujukan_vertikal', $dokCols, true)) {
			$this->db->query("ALTER TABLE m_dokumen_surat ADD COLUMN `teks_rujukan_vertikal` VARCHAR(255) DEFAULT NULL AFTER `teks_rujukan_opd`");
		}

		// Seed default template surat pengantar untuk tahun aktif jika belum ada sama sekali
		$hasTemplate = (int) ($this->db->query(
			"SELECT COUNT(*) AS jml FROM m_dokumen_surat WHERE tahun = ? AND jenis_dokumen = 'template_surat'",
			[$ta]
		)->getRow()->jml ?? 0);

		$defaultTemplateSrc = APPPATH . 'Templates/surat_pengantar_template.docx';
		if ($hasTemplate === 0 && is_file($defaultTemplateSrc)) {
			$dir = WRITEPATH . 'uploads/dokumen_surat/';
			if (!is_dir($dir)) {
				@mkdir($dir, 0755, true);
			}
			$savedName = 'template_surat_pengantar_' . $ta . '_' . bin2hex(random_bytes(4)) . '.docx';
			if (@copy($defaultTemplateSrc, $dir . $savedName)) {
				$now = date('Y-m-d H:i:s');
				$this->db->table('m_dokumen_surat')->insert([
					'tahun'            => $ta,
					'judul'            => 'Template Surat Pengantar Data DDA ' . $ta,
					'keterangan'       => 'Template otomatis terisi nama instansi, kalimat rujukan surat BPS, dan daftar tabel bernomor yang berstatus Sudah Diisi.',
					'jenis_dokumen'    => 'template_surat',
					'nama_file_asli'   => 'Surat_Pengantar_Data_DDA_' . $ta . '.docx',
					'nama_file_simpan' => $savedName,
					'ukuran_file'      => (int) filesize($dir . $savedName),
					'is_active'        => 1,
					'created_by'       => 'system',
					'created_at'       => $now,
					'updated_at'       => $now,
				]);
			}
		}

		$cache->save($schemaCacheKey, 1, 86400);
	}

	/**
	 * Tentukan scope akses fitur Dokumen & Surat berdasarkan role pengguna.
	 *
	 * @return array{role:string,allowed_opd:?array<int,string>,unitkerja:string}
	 */
	private function getDokumenSuratScope(): array
	{
		$role = \App\Libraries\RbacService::resolveRole($this->session);
		$unitkerja = trim((string) $this->session->get('admin_unitkerja'));
		$userId = (int) $this->session->get('admin_id');
		$username = trim((string) $this->session->get('admin_user'));

		if (in_array($role, ['superadmin', 'admin'], true)) {
			return [
				'role'        => 'admin',
				'allowed_opd' => null,
				'unitkerja'   => $unitkerja,
			];
		}

		if ($role === 'lo') {
			$userTeams = $this->db->query("SELECT kode_tim FROM t_tim_anggota WHERE id_admin = ?", [$userId])->getResultArray();
			$teamCodes = array_values(array_filter(array_column($userTeams, 'kode_tim')));
			if ($username !== '' && !in_array($username, $teamCodes, true)) {
				$isWali = $this->db->query("SELECT 1 FROM m_unitkerja WHERE user_wali = ? LIMIT 1", [$username])->getNumRows();
				if ($isWali > 0) {
					$teamCodes[] = $username;
				}
			}

			$allowed = [];
			if (!empty($teamCodes)) {
				$inClause = implode(',', array_fill(0, count($teamCodes), '?'));
				$rows = $this->db->query("SELECT id_unitkerja FROM m_unitkerja WHERE user_wali IN ($inClause)", $teamCodes)->getResultArray();
				$allowed = array_merge($allowed, array_column($rows, 'id_unitkerja'));
			}
			if ($username !== '') {
				$spvRows = $this->db->query("SELECT id_unitkerja FROM m_unitkerja WHERE user_spv = ?", [$username])->getResultArray();
				$allowed = array_merge($allowed, array_column($spvRows, 'id_unitkerja'));
			}
			$allowed = array_values(array_unique(array_filter($allowed)));

			return [
				'role'        => 'lo',
				'allowed_opd' => $allowed,
				'unitkerja'   => $unitkerja,
			];
		}

		return [
			'role'        => 'walidata',
			'allowed_opd' => $unitkerja !== '' ? [$unitkerja] : [],
			'unitkerja'   => $unitkerja,
		];
	}

	/**
	 * Ambil daftar tabel aktif milik OPD yang sudah bernomor dan berstatus SUDAH DIISI.
	 *
	 * @return array<int,array{no_tabel:string,judul:string}>
	 */
	private function getFilledNumberedTablesForOpd(string $idUnitkerja, int $ta): array
	{
		if ($idUnitkerja === '') {
			return [];
		}

		$thDda = $ta;
		$thData = $ta - 1;
		$thDataStr = (string) $thData;

		$rows = $this->db->query("
			SELECT
				m.id,
				m.no_tabel,
				m.judul_ind,
				MAX(CASE
					WHEN (m.jenis_sumber = 'dinamis' OR mi.id IS NOT NULL) THEN
						CASE WHEN EXISTS (
							SELECT 1 FROM t_nilai_dinamis nd
							WHERE nd.id_indikator = mi.id
							  AND nd.tahun_data = ?
							  AND nd.id_unitkerja = (CASE WHEN tk.id_unitkerja IS NOT NULL THEN ? ELSE '' END)
							  AND (nd.nilai IS NOT NULL OR (nd.simbol IS NOT NULL AND nd.simbol != ''))
						) THEN 1 ELSE 0 END
					WHEN m.jenis_sumber = 'api_kominfo' AND (ka.link_api LIKE '%view_portal_tabel%' OR (ka.id_api IS NOT NULL AND ka.id_api != '')) THEN
						CASE WHEN ka.tahun_tersedia IS NOT NULL AND ka.tahun_tersedia != '' AND (FIND_IN_SET(?, ka.tahun_tersedia) > 0 OR ka.tahun_tersedia LIKE ?) THEN 1 ELSE 0 END
					WHEN t.is_periksa = 1 THEN 1
					ELSE 0
				END) AS is_periksa
			FROM m_list_tabel m
			LEFT JOIN t_tabel_kontributor tk ON tk.id_tabel = m.id AND tk.id_unitkerja = ?
			LEFT JOIN t_status_tahunan t ON m.id = t.id_tabel AND t.tahun = ? AND t.id_unitkerja = (CASE WHEN tk.id_unitkerja IS NOT NULL THEN ? ELSE '' END)
			LEFT JOIN m_indikator_tabel mi ON mi.id_tabel = m.id
			LEFT JOIN m_konfigurasi_api ka ON ka.id_tabel = m.id
			WHERE (m.id_unitkerja = ? OR tk.id_unitkerja = ?)
			  AND m.is_active = 1
			  AND TRIM(COALESCE(m.no_tabel, '')) != ''
			  AND TRIM(COALESCE(m.no_tabel, '')) != '-'
			GROUP BY m.id, m.no_tabel, m.judul_ind
			HAVING is_periksa = 1
			ORDER BY m.no_tabel ASC, m.id ASC
		", [$thData, $idUnitkerja, $thDataStr, "%$thDataStr%", $idUnitkerja, $thDda, $idUnitkerja, $idUnitkerja, $idUnitkerja])->getResult();

		$this->sortPeriksaRowsByNoTabel($rows);

		$result = [];
		foreach ($rows as $r) {
			$noTabel = trim((string) ($r->no_tabel ?? ''));
			$judul = trim((string) ($r->judul_ind ?? ''));
			if ($noTabel !== '' && stripos($judul, $noTabel) === 0) {
				$judul = ltrim(substr($judul, strlen($noTabel)), " \t.-:");
			}
			$result[] = [
				'no_tabel' => $noTabel,
				'judul'    => $judul !== '' ? $judul : trim((string) ($r->judul_ind ?? '')),
			];
		}

		return $result;
	}

	/**
	 * Resolusi kalimat rujukan surat pada sebuah dokumen berdasarkan jenis instansi (opd / vertikal).
	 */
	private function resolveDocRujukanText(?object $doc, string $jenisInstansi): string
	{
		$jenis = strtolower(trim($jenisInstansi)) === 'opd' ? 'opd' : 'vertikal';
		$opdText = trim((string) ($doc->teks_rujukan_opd ?? ''));
		$verText = trim((string) ($doc->teks_rujukan_vertikal ?? ''));

		if ($jenis === 'opd') {
			if ($opdText !== '') {
				return $opdText;
			}
			if ($verText !== '') {
				return $verText;
			}
		} else {
			if ($verText !== '') {
				return $verText;
			}
			if ($opdText !== '') {
				return $opdText;
			}
		}

		return 'Kepala BPS Provinsi Jawa Tengah No. ................';
	}

	/**
	 * Halaman utama Dokumen & Surat Pengantar untuk Admin, LO, dan Walidata.
	 */
	public function dokumen_surat()
	{
		if ($this->session->get('admin_valid') == FALSE && $this->session->get('admin_id') == "") {
			return redirect()->to('admin/login');
		}
		if (!can('dokumen_surat')) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">Akses ditolak.</div>');
			return redirect()->to('admin');
		}

		$ta = (int) ($this->session->get('admin_ta') ?: date('Y'));
		$this->ensureDokumenSuratTables($ta);

		$scope = $this->getDokumenSuratScope();
		$jenisInstansiSaya = '';

		if ($scope['role'] === 'admin') {
			$dokumenList = $this->db->query(
				"SELECT * FROM m_dokumen_surat WHERE tahun = ? ORDER BY jenis_dokumen DESC, id DESC",
				[$ta]
			)->getResult();
		} elseif ($scope['role'] === 'walidata') {
			$jenisInstansiSaya = \App\Libraries\RbacService::getJenisInstansi($scope['unitkerja'], $this->session);
			$dokumenList = $this->db->query(
				"SELECT * FROM m_dokumen_surat WHERE tahun = ? AND is_active = 1 AND (target_instansi = 'semua' OR target_instansi = ?) ORDER BY jenis_dokumen DESC, id DESC",
				[$ta, $jenisInstansiSaya]
			)->getResult();
		} else {
			$dokumenList = $this->db->query(
				"SELECT * FROM m_dokumen_surat WHERE tahun = ? AND is_active = 1 ORDER BY jenis_dokumen DESC, id DESC",
				[$ta]
			)->getResult();
		}

		$monitoringOpd = [];
		$totalOpdScope = 0;
		$totalSudahUnggah = 0;
		$suratSaya = null;
		$filledTables = [];
		$filledTablesCount = 0;
		$namaOpdSaya = '';

		if ($scope['role'] === 'admin') {
			$monitoringOpd = $this->db->query("
				SELECT
					u.id_unitkerja,
					u.unitkerja_ind,
					u.jenis_instansi,
					s.id AS id_surat,
					s.nama_file_asli,
					s.ukuran_file,
					s.catatan,
					s.uploaded_by,
					s.uploaded_at,
					s.updated_at
				FROM m_unitkerja u
				LEFT JOIN t_surat_opd s ON s.id_unitkerja = u.id_unitkerja AND s.tahun = ?
				WHERE LOWER(u.id_unitkerja) != 'bps'
				ORDER BY (s.id IS NULL) ASC, u.unitkerja_ind ASC
			", [$ta])->getResult();
		} elseif ($scope['role'] === 'lo') {
			if (!empty($scope['allowed_opd'])) {
				$inClause = implode(',', array_fill(0, count($scope['allowed_opd']), '?'));
				$params = array_merge([$ta], $scope['allowed_opd']);
				$monitoringOpd = $this->db->query("
					SELECT
						u.id_unitkerja,
						u.unitkerja_ind,
						u.jenis_instansi,
						s.id AS id_surat,
						s.nama_file_asli,
						s.ukuran_file,
						s.catatan,
						s.uploaded_by,
						s.uploaded_at,
						s.updated_at
					FROM m_unitkerja u
					LEFT JOIN t_surat_opd s ON s.id_unitkerja = u.id_unitkerja AND s.tahun = ?
					WHERE u.id_unitkerja IN ($inClause)
					ORDER BY (s.id IS NULL) ASC, u.unitkerja_ind ASC
				", $params)->getResult();
			}
		} else {
			$unitId = $scope['unitkerja'];
			$uRow = $this->db->table('m_unitkerja')->where('id_unitkerja', $unitId)->get()->getRow();
			$namaOpdSaya = $uRow->unitkerja_ind ?? strtoupper($unitId);
			$suratSaya = $this->db->table('t_surat_opd')
				->where('tahun', $ta)
				->where('id_unitkerja', $unitId)
				->get()
				->getRow();
			$filledTables = $this->getFilledNumberedTablesForOpd($unitId, $ta);
			$filledTablesCount = count($filledTables);
		}

		if ($scope['role'] === 'admin' || $scope['role'] === 'lo') {
			$totalOpdScope = count($monitoringOpd);
			foreach ($monitoringOpd as $m) {
				if (!empty($m->id_surat)) {
					$totalSudahUnggah++;
				}
			}
		}

		$templateDoc = $this->db->query(
			"SELECT * FROM m_dokumen_surat WHERE tahun = ? AND jenis_dokumen = 'template_surat' ORDER BY id DESC LIMIT 1",
			[$ta]
		)->getRow();

		$a['ta']                  = $ta;
		$a['scope_role']          = $scope['role'];
		$a['jenis_instansi_saya'] = $jenisInstansiSaya;
		$a['template_doc']        = $templateDoc;
		$a['dokumen_list']        = $dokumenList;
		$a['monitoring_opd']     = $monitoringOpd;
		$a['total_opd_scope']    = $totalOpdScope;
		$a['total_sudah_unggah'] = $totalSudahUnggah;
		$a['surat_saya']         = $suratSaya;
		$a['filled_tables']      = $filledTables;
		$a['filled_count']       = $filledTablesCount;
		$a['nama_opd_saya']      = $namaOpdSaya;
		$a['page']               = 'l_dokumen_surat';

		return view('admin/index', $a);
	}

	/**
	 * Simpan pengaturan 1 Template Surat (.docx opsional) + rujukan OPD & Instansi Vertikal per tahun aktif.
	 */
	public function dokumen_surat_simpan_pengaturan()
	{
		if (!$this->request->is('post')) {
			return redirect()->to('admin/dokumen_surat');
		}
		if (!can('dokumen_surat_manage')) {
			return redirect()->to('admin');
		}

		$ta = (int) ($this->session->get('admin_ta') ?: date('Y'));
		$this->ensureDokumenSuratTables($ta);

		$templateDoc = $this->db->query(
			"SELECT * FROM m_dokumen_surat WHERE tahun = ? AND jenis_dokumen = 'template_surat' ORDER BY id DESC LIMIT 1",
			[$ta]
		)->getRow();

		$teksOpd = mb_substr(trim((string) $this->request->getPost('teks_rujukan_opd')), 0, 255, 'UTF-8');
		$teksVertikal = mb_substr(trim((string) $this->request->getPost('teks_rujukan_vertikal')), 0, 255, 'UTF-8');

		$file = $this->request->getFile('file_template');
		$hasNewFile = ($file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE);

		$savedName = $templateDoc ? (string) $templateDoc->nama_file_simpan : '';
		$origName  = $templateDoc ? (string) $templateDoc->nama_file_asli : ('Surat_Pengantar_Data_DDA_' . $ta . '.docx');
		$fileSize  = $templateDoc ? (int) $templateDoc->ukuran_file : 0;

		if ($hasNewFile) {
			if (!$file->isValid()) {
				$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">Upload template gagal: ' . esc($file->getErrorString()) . '</div>');
				return redirect()->to('admin/dokumen_surat');
			}
			if ($file->getSize() > 5 * 1024 * 1024) {
				$this->session->setFlashdata('k', '<div class="alert alert-warning" id="alert">Ukuran file template maksimal 5 MB.</div>');
				return redirect()->to('admin/dokumen_surat');
			}
			$ext = strtolower($file->getClientExtension());
			if ($ext !== 'docx') {
				$this->session->setFlashdata('k', '<div class="alert alert-warning" id="alert">File template wajib berformat .docx.</div>');
				return redirect()->to('admin/dokumen_surat');
			}

			$tmpPath = $file->getTempName();
			$head = @file_get_contents($tmpPath, false, null, 0, 4);
			if ($head !== "PK\x03\x04") {
				$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">File bukan dokumen .docx yang valid.</div>');
				return redirect()->to('admin/dokumen_surat');
			}
			if (class_exists(\ZipArchive::class)) {
				$z = new \ZipArchive();
				if ($z->open($tmpPath) !== true || $z->locateName('word/document.xml') === false) {
					if ($z->numFiles >= 0) {
						@$z->close();
					}
					$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">Struktur file .docx tidak valid.</div>');
					return redirect()->to('admin/dokumen_surat');
				}
				$z->close();
			}

			$missingMarkers = \App\Libraries\SuratPengantarDocxService::validateTemplate($tmpPath);
			if (!empty($missingMarkers)) {
				$this->session->setFlashdata(
					'k',
					'<div class="alert alert-warning" id="alert">Upload template ditolak karena penanda wajib tidak ditemukan: <strong>' . esc(implode(', ', $missingMarkers)) . '</strong>. Template sebelumnya tetap digunakan.</div>'
				);
				return redirect()->to('admin/dokumen_surat');
			}

			$dir = WRITEPATH . 'uploads/dokumen_surat/';
			if (!is_dir($dir)) {
				@mkdir($dir, 0755, true);
			}
			$newSavedName = 'tpl_' . $ta . '_' . bin2hex(random_bytes(8)) . '.docx';
			$file->move($dir, $newSavedName);

			if ($templateDoc && !empty($templateDoc->nama_file_simpan)) {
				$oldPath = $dir . basename((string) $templateDoc->nama_file_simpan);
				if (is_file($oldPath)) {
					@unlink($oldPath);
				}
			}

			$savedName = $newSavedName;
			$origName  = $file->getClientName();
			$fileSize  = (int) filesize($dir . $newSavedName);
		}

		$now = date('Y-m-d H:i:s');
		if ($templateDoc) {
			$this->db->table('m_dokumen_surat')->where('id', (int) $templateDoc->id)->update([
				'target_instansi'       => 'semua',
				'teks_rujukan_opd'      => $teksOpd,
				'teks_rujukan_vertikal' => $teksVertikal,
				'nama_file_asli'        => $origName,
				'nama_file_simpan'      => $savedName,
				'ukuran_file'           => $fileSize,
				'is_active'             => 1,
				'updated_at'            => $now,
			]);
		} else {
			$this->db->table('m_dokumen_surat')->insert([
				'tahun'                 => $ta,
				'judul'                 => 'Template Surat Pengantar Data DDA ' . $ta,
				'keterangan'            => 'Template surat pengantar resmi OPD/Walidata.',
				'jenis_dokumen'         => 'template_surat',
				'target_instansi'       => 'semua',
				'teks_rujukan_opd'      => $teksOpd,
				'teks_rujukan_vertikal' => $teksVertikal,
				'nama_file_asli'        => $origName,
				'nama_file_simpan'      => $savedName,
				'ukuran_file'           => $fileSize,
				'is_active'             => 1,
				'created_by'            => (string) $this->session->get('admin_user'),
				'created_at'            => $now,
				'updated_at'            => $now,
			]);
		}

		$this->session->setFlashdata('k', '<div class="alert alert-success" id="alert">Pengaturan template &amp; rujukan surat tahun ' . $ta . ' berhasil disimpan.</div>');
		return redirect()->to('admin/dokumen_surat');
	}

	/**
	 * Simpan 1 kalimat rujukan surat BPS per tahun aktif (Superadmin & Admin).
	 */
	public function dokumen_surat_simpan_rujukan()
	{
		if (!$this->request->is('post')) {
			return redirect()->to('admin/dokumen_surat');
		}
		if (!can('dokumen_surat_manage')) {
			return redirect()->to('admin');
		}

		$ta = (int) ($this->session->get('admin_ta') ?: date('Y'));
		$this->ensureDokumenSuratTables($ta);

		$teks = trim((string) $this->request->getPost('teks_surat_bps'));
		if (mb_strlen($teks, 'UTF-8') > 255) {
			$this->session->setFlashdata('k', '<div class="alert alert-warning" id="alert">Kalimat rujukan maksimal 255 karakter.</div>');
			return redirect()->to('admin/dokumen_surat');
		}

		$exists = $this->db->table('t_surat_pengaturan')->where('tahun', $ta)->countAllResults() > 0;
		$payload = [
			'teks_surat_bps' => $teks,
			'updated_by'     => (string) $this->session->get('admin_user'),
			'updated_at'     => date('Y-m-d H:i:s'),
		];

		if ($exists) {
			$this->db->table('t_surat_pengaturan')->where('tahun', $ta)->update($payload);
		} else {
			$payload['tahun'] = $ta;
			$this->db->table('t_surat_pengaturan')->insert($payload);
		}

		$this->session->setFlashdata('k', '<div class="alert alert-success" id="alert">Kalimat rujukan surat BPS tahun ' . $ta . ' berhasil disimpan.</div>');
		return redirect()->to('admin/dokumen_surat');
	}

	/**
	 * Tambah atau perbarui dokumen / template surat (Superadmin & Admin).
	 */
	public function dokumen_surat_simpan_dokumen()
	{
		if (!$this->request->is('post')) {
			return redirect()->to('admin/dokumen_surat');
		}
		if (!can('dokumen_surat_manage')) {
			return redirect()->to('admin');
		}

		$ta = (int) ($this->session->get('admin_ta') ?: date('Y'));
		$this->ensureDokumenSuratTables($ta);

		$id = (int) $this->request->getPost('id');
		$judul = trim((string) $this->request->getPost('judul'));
		$keterangan = trim((string) $this->request->getPost('keterangan'));
		$jenis = 'template_surat';
		$targetInstansi = trim((string) $this->request->getPost('target_instansi'));
		if (!in_array($targetInstansi, ['semua', 'opd', 'vertikal'], true)) {
			$targetInstansi = 'semua';
		}
		$teksRujukanOpd = mb_substr(trim((string) $this->request->getPost('teks_rujukan_opd')), 0, 255, 'UTF-8');
		$teksRujukanVertikal = mb_substr(trim((string) $this->request->getPost('teks_rujukan_vertikal')), 0, 255, 'UTF-8');
		if ($targetInstansi === 'opd') {
			$teksRujukanVertikal = null;
		} elseif ($targetInstansi === 'vertikal') {
			$teksRujukanOpd = null;
		}

		if ($judul === '') {
			$this->session->setFlashdata('k', '<div class="alert alert-warning" id="alert">Judul dokumen wajib diisi.</div>');
			return redirect()->to('admin/dokumen_surat');
		}

		$existing = null;
		if ($id > 0) {
			$existing = $this->db->table('m_dokumen_surat')->where('id', $id)->where('tahun', $ta)->get()->getRow();
			if (!$existing) {
				$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">Dokumen tidak ditemukan.</div>');
				return redirect()->to('admin/dokumen_surat');
			}
		}

		$file = $this->request->getFile('file_dokumen');
		$hasNewFile = ($file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE);

		if (!$existing && !$hasNewFile) {
			$this->session->setFlashdata('k', '<div class="alert alert-warning" id="alert">Silakan pilih file dokumen yang akan diunggah.</div>');
			return redirect()->to('admin/dokumen_surat');
		}

		$savedName = $existing ? $existing->nama_file_simpan : '';
		$origName  = $existing ? $existing->nama_file_asli : '';
		$fileSize  = $existing ? (int) $existing->ukuran_file : 0;

		if ($hasNewFile) {
			if (!$file->isValid()) {
				$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">Upload file gagal: ' . esc($file->getErrorString()) . '</div>');
				return redirect()->to('admin/dokumen_surat');
			}

			$maxAdminBytes = 5 * 1024 * 1024;
			if ($file->getSize() > $maxAdminBytes) {
				$this->session->setFlashdata('k', '<div class="alert alert-warning" id="alert">Ukuran file dokumen admin maksimal 5 MB.</div>');
				return redirect()->to('admin/dokumen_surat');
			}

			$ext = strtolower($file->getClientExtension());
			if ($ext !== 'docx') {
				$this->session->setFlashdata('k', '<div class="alert alert-warning" id="alert">Template Surat Pengantar wajib berformat .docx.</div>');
				return redirect()->to('admin/dokumen_surat');
			}

			// Magic bytes validation (.docx = ZIP PK\x03\x04)
			$tmpPath = $file->getTempName();
			$head = @file_get_contents($tmpPath, false, null, 0, 8);
			if ($head === false || !str_starts_with($head, "PK\x03\x04")) {
				$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">File tidak valid sebagai dokumen Word (.docx).</div>');
				return redirect()->to('admin/dokumen_surat');
			}

			if ($jenis === 'template_surat' && class_exists(\ZipArchive::class)) {
				$z = new \ZipArchive();
				if ($z->open($tmpPath) !== true || $z->locateName('word/document.xml') === false) {
					if ($z->numFiles >= 0) {
						@$z->close();
					}
					$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">Struktur file .docx tidak valid.</div>');
					return redirect()->to('admin/dokumen_surat');
				}
				$z->close();
			}

			$missingMarkers = \App\Libraries\SuratPengantarDocxService::validateTemplate($tmpPath);
			if (!empty($missingMarkers)) {
				$this->session->setFlashdata(
					'k',
					'<div class="alert alert-warning" id="alert">Upload template ditolak karena penanda wajib tidak ditemukan: <strong>' . esc(implode(', ', $missingMarkers)) . '</strong>. Template sebelumnya tetap digunakan.</div>'
				);
				return redirect()->to('admin/dokumen_surat');
			}

			$dir = WRITEPATH . 'uploads/dokumen_surat/';
			if (!is_dir($dir)) {
				@mkdir($dir, 0755, true);
			}

			$newSavedName = 'dok_' . $ta . '_' . bin2hex(random_bytes(10)) . '.' . $ext;
			$file->move($dir, $newSavedName);

			if ($existing && !empty($existing->nama_file_simpan)) {
				$oldPath = $dir . basename($existing->nama_file_simpan);
				if (is_file($oldPath)) {
					@unlink($oldPath);
				}
			}

			$savedName = $newSavedName;
			$origName  = $file->getClientName();
			$fileSize  = (int) filesize($dir . $newSavedName);
		} elseif ($existing && $jenis === 'template_surat') {
			$extExisting = strtolower(pathinfo((string) $existing->nama_file_asli, PATHINFO_EXTENSION));
			if ($extExisting !== 'docx') {
				$this->session->setFlashdata('k', '<div class="alert alert-warning" id="alert">Untuk mengubah tipe menjadi Template Surat Pengantar, unggah file berformat .docx.</div>');
				return redirect()->to('admin/dokumen_surat');
			}
		}

		$now = date('Y-m-d H:i:s');
		if ($existing) {
			$this->db->table('m_dokumen_surat')->where('id', $id)->update([
				'judul'                 => $judul,
				'keterangan'            => $keterangan,
				'jenis_dokumen'         => $jenis,
				'target_instansi'       => $targetInstansi,
				'teks_rujukan_opd'      => $teksRujukanOpd,
				'teks_rujukan_vertikal' => $teksRujukanVertikal,
				'nama_file_asli'        => $origName,
				'nama_file_simpan'      => $savedName,
				'ukuran_file'           => $fileSize,
				'updated_at'            => $now,
			]);
			$this->session->setFlashdata('k', '<div class="alert alert-success" id="alert">Dokumen berhasil diperbarui.</div>');
		} else {
			$this->db->table('m_dokumen_surat')->insert([
				'tahun'                 => $ta,
				'judul'                 => $judul,
				'keterangan'            => $keterangan,
				'jenis_dokumen'         => $jenis,
				'target_instansi'       => $targetInstansi,
				'teks_rujukan_opd'      => $teksRujukanOpd,
				'teks_rujukan_vertikal' => $teksRujukanVertikal,
				'nama_file_asli'        => $origName,
				'nama_file_simpan'      => $savedName,
				'ukuran_file'           => $fileSize,
				'is_active'             => 1,
				'created_by'            => (string) $this->session->get('admin_user'),
				'created_at'            => $now,
				'updated_at'            => $now,
			]);
			$this->session->setFlashdata('k', '<div class="alert alert-success" id="alert">Dokumen baru berhasil diunggah.</div>');
		}

		return redirect()->to('admin/dokumen_surat');
	}

	/**
	 * Aktifkan / nonaktifkan dokumen (Superadmin & Admin).
	 */
	public function dokumen_surat_toggle()
	{
		if (!$this->request->is('post')) {
			return redirect()->to('admin/dokumen_surat');
		}
		if (!can('dokumen_surat_manage')) {
			return redirect()->to('admin');
		}

		$id = (int) $this->request->getPost('id');
		$row = $this->db->table('m_dokumen_surat')->where('id', $id)->get()->getRow();
		if ($row) {
			$newState = ((int) $row->is_active === 1) ? 0 : 1;
			$this->db->table('m_dokumen_surat')->where('id', $id)->update([
				'is_active'  => $newState,
				'updated_at' => date('Y-m-d H:i:s'),
			]);
			$this->session->setFlashdata('k', '<div class="alert alert-success" id="alert">Status dokumen berhasil diubah.</div>');
		}

		return redirect()->to('admin/dokumen_surat');
	}

	/**
	 * Hapus dokumen dari daftar & hapus file fisiknya (Superadmin & Admin).
	 */
	public function dokumen_surat_hapus()
	{
		if (!$this->request->is('post')) {
			return redirect()->to('admin/dokumen_surat');
		}
		if (!can('dokumen_surat_manage')) {
			return redirect()->to('admin');
		}

		$id = (int) $this->request->getPost('id');
		$row = $this->db->table('m_dokumen_surat')->where('id', $id)->get()->getRow();
		if ($row) {
			$filePath = WRITEPATH . 'uploads/dokumen_surat/' . basename((string) $row->nama_file_simpan);
			if (is_file($filePath)) {
				@unlink($filePath);
			}
			$this->db->table('m_dokumen_surat')->where('id', $id)->delete();
			$this->session->setFlashdata('k', '<div class="alert alert-success" id="alert">Dokumen berhasil dihapus.</div>');
		}

		return redirect()->to('admin/dokumen_surat');
	}

	/**
	 * AJAX preview daftar tabel bernomor yang berstatus Sudah Diisi untuk modal Walidata.
	 */
	public function dokumen_surat_ajax_preview_tabel()
	{
		if (!can('dokumen_surat')) {
			return $this->response->setJSON(['status' => 'error', 'message' => 'Akses ditolak.'])->setStatusCode(403);
		}

		$ta = (int) ($this->session->get('admin_ta') ?: date('Y'));
		$this->ensureDokumenSuratTables($ta);

		$scope = $this->getDokumenSuratScope();
		$targetOpd = $scope['unitkerja'];
		if ($scope['role'] === 'admin') {
			$reqOpd = trim((string) $this->request->getGet('id_unitkerja'));
			if ($reqOpd !== '') {
				$targetOpd = $reqOpd;
			}
		}

		$uRow = $this->db->table('m_unitkerja')->where('id_unitkerja', $targetOpd)->get()->getRow();
		$namaOpd = $uRow->unitkerja_ind ?? strtoupper($targetOpd);
		$jenisInstansi = !empty($uRow->jenis_instansi) ? strtolower(trim((string) $uRow->jenis_instansi)) : 'vertikal';

		$docId = (int) $this->request->getGet('doc_id');
		$doc = ($docId > 0) ? $this->db->table('m_dokumen_surat')->where('id', $docId)->get()->getRow() : null;
		$teksSuratBps = $this->resolveDocRujukanText($doc, $jenisInstansi);
		$tables = $this->getFilledNumberedTablesForOpd($targetOpd, $ta);

		$htmlPreview = '';
		if ($doc && !empty($doc->nama_file_simpan)) {
			$tplPath = WRITEPATH . 'uploads/dokumen_surat/' . basename((string) $doc->nama_file_simpan);
			if (is_file($tplPath)) {
				try {
					$htmlPreview = \App\Libraries\SuratPengantarDocxService::renderHtmlPreview($tplPath, [
						'nama_opd'       => $namaOpd,
						'teks_surat_bps' => $teksSuratBps,
						'tahun'          => $ta,
						'tables'         => $tables,
					]);
				} catch (\Throwable $e) {
					$htmlPreview = '';
				}
			}
		}

		return $this->response->setJSON([
			'status'         => 'ok',
			'tahun'          => $ta,
			'nama_opd'       => $namaOpd,
			'jenis_instansi' => $jenisInstansi,
			'teks_surat_bps' => $teksSuratBps,
			'total'          => count($tables),
			'tables'         => $tables,
			'html_preview'   => $htmlPreview,
		]);
	}

	/**
	 * Unduh dokumen umum atau generate on-the-fly Template Surat Pengantar (.docx).
	 */
	public function dokumen_surat_unduh($id = 0)
	{
		if (!can('dokumen_surat')) {
			return redirect()->to('admin');
		}

		$id = (int) $id;
		$scope = $this->getDokumenSuratScope();
		$builder = $this->db->table('m_dokumen_surat')->where('id', $id);
		if ($scope['role'] !== 'admin') {
			$builder->where('is_active', 1);
		}
		$doc = $builder->get()->getRow();
		if (!$doc) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">Dokumen tidak ditemukan.</div>');
			return redirect()->to('admin/dokumen_surat');
		}

		$filePath = WRITEPATH . 'uploads/dokumen_surat/' . basename((string) $doc->nama_file_simpan);
		if (!is_file($filePath)) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">File dokumen tidak tersedia di server.</div>');
			return redirect()->to('admin/dokumen_surat');
		}

		$reqOpd = trim((string) $this->request->getGet('id_unitkerja'));
		// Admin mengunduh file template mentah agar marker/placeholder tetap utuh untuk diedit & diunggah ulang
		if ($doc->jenis_dokumen === 'template_surat' && !($scope['role'] === 'admin' && $reqOpd === '')) {
			$ta = (int) $doc->tahun;
			$targetOpd = ($scope['role'] === 'admin' && $reqOpd !== '') ? $reqOpd : $scope['unitkerja'];

			$uRow = $this->db->table('m_unitkerja')->where('id_unitkerja', $targetOpd)->get()->getRow();
			$namaOpd = $uRow->unitkerja_ind ?? strtoupper($targetOpd);
			$jenisInstansi = !empty($uRow->jenis_instansi) ? strtolower(trim((string) $uRow->jenis_instansi)) : 'vertikal';

			if ($scope['role'] === 'walidata' && ($doc->target_instansi ?? 'semua') !== 'semua' && $doc->target_instansi !== $jenisInstansi) {
				$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">Dokumen ini tidak ditujukan untuk jenis instansi Anda.</div>');
				return redirect()->to('admin/dokumen_surat');
			}

			$teksSuratBps = $this->resolveDocRujukanText($doc, $jenisInstansi);
			$tables = $this->getFilledNumberedTablesForOpd($targetOpd, $ta);

			try {
				$binary = \App\Libraries\SuratPengantarDocxService::generate($filePath, [
					'nama_opd'       => $namaOpd,
					'teks_surat_bps' => $teksSuratBps,
					'tahun'          => $ta,
					'tables'         => $tables,
				]);
			} catch (\Throwable $e) {
				$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">Gagal membuat surat pengantar: ' . esc($e->getMessage()) . '</div>');
				return redirect()->to('admin/dokumen_surat');
			}

			$slugOpd = preg_replace('/[^A-Za-z0-9]+/', '_', $targetOpd);
			$downloadName = 'Surat_Pengantar_DDA_' . $ta . '_' . trim((string) $slugOpd, '_') . '.docx';

			return $this->response
				->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document')
				->setHeader('Content-Disposition', 'attachment; filename="' . $downloadName . '"')
				->setHeader('X-Content-Type-Options', 'nosniff')
				->setBody($binary);
		}

		return $this->response->download($filePath, null)->setFileName((string) $doc->nama_file_asli);
	}

	/**
	 * Walidata mengunggah Surat Pengantar final (PDF, maksimal 1 MB).
	 * File lama di tahun yang sama otomatis dihapus agar tidak menumpuk.
	 */
	public function dokumen_surat_upload_opd()
	{
		if (!$this->request->is('post')) {
			return redirect()->to('admin/dokumen_surat');
		}
		if (!can('dokumen_surat')) {
			return redirect()->to('admin');
		}

		$scope = $this->getDokumenSuratScope();
		if ($scope['role'] !== 'walidata' || $scope['unitkerja'] === '') {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">Hanya akun Walidata/OPD yang dapat mengunggah surat pengantar instansi.</div>');
			return redirect()->to('admin/dokumen_surat');
		}

		$ta = (int) ($this->session->get('admin_ta') ?: date('Y'));
		$this->ensureDokumenSuratTables($ta);

		$file = $this->request->getFile('file_surat_opd');
		if ($file === null || !$file->isValid()) {
			$this->session->setFlashdata('k', '<div class="alert alert-warning" id="alert">Pilih file PDF surat pengantar terlebih dahulu.</div>');
			return redirect()->to('admin/dokumen_surat');
		}

		// Batas ketat 1 MB
		$maxBytes = 1024 * 1024;
		if ($file->getSize() > $maxBytes) {
			$this->session->setFlashdata('k', '<div class="alert alert-warning" id="alert">Ukuran file melebihi batas maksimal 1 MB. Silakan kompres PDF terlebih dahulu.</div>');
			return redirect()->to('admin/dokumen_surat');
		}

		$ext = strtolower($file->getClientExtension());
		if ($ext !== 'pdf') {
			$this->session->setFlashdata('k', '<div class="alert alert-warning" id="alert">Surat pengantar final wajib berformat PDF (.pdf).</div>');
			return redirect()->to('admin/dokumen_surat');
		}

		$tmpPath = $file->getTempName();
		$head = @file_get_contents($tmpPath, false, null, 0, 5);
		$mime = '';
		if (function_exists('finfo_open')) {
			$finfo = @finfo_open(FILEINFO_MIME_TYPE);
			if ($finfo) {
				$mime = (string) @finfo_file($finfo, $tmpPath);
				@finfo_close($finfo);
			}
		}
		if ($head !== '%PDF-' || ($mime !== '' && !in_array($mime, ['application/pdf', 'application/x-pdf'], true))) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">File yang diunggah bukan berkas PDF yang valid.</div>');
			return redirect()->to('admin/dokumen_surat');
		}

		$dir = WRITEPATH . 'uploads/surat_opd/' . $ta . '/';
		if (!is_dir($dir)) {
			@mkdir($dir, 0755, true);
		}

		$unitId = $scope['unitkerja'];
		$safeUnit = preg_replace('/[^A-Za-z0-9_-]+/', '', $unitId);
		$savedName = 'surat_' . $ta . '_' . ($safeUnit !== '' ? $safeUnit : 'opd') . '_' . bin2hex(random_bytes(8)) . '.pdf';
		$file->move($dir, $savedName);

		$existing = $this->db->table('t_surat_opd')
			->where('tahun', $ta)
			->where('id_unitkerja', $unitId)
			->get()
			->getRow();

		if ($existing && !empty($existing->nama_file_simpan)) {
			$oldPath = $dir . basename((string) $existing->nama_file_simpan);
			if (is_file($oldPath)) {
				@unlink($oldPath);
			}
		}

		$catatan = trim((string) $this->request->getPost('catatan'));
		if (mb_strlen($catatan, 'UTF-8') > 255) {
			$catatan = mb_substr($catatan, 0, 255, 'UTF-8');
		}
		$now = date('Y-m-d H:i:s');
		$payload = [
			'nama_file_asli'   => $file->getClientName(),
			'nama_file_simpan' => $savedName,
			'ukuran_file'      => (int) filesize($dir . $savedName),
			'catatan'          => $catatan,
			'uploaded_by'      => (string) $this->session->get('admin_user'),
			'uploaded_at'      => $now,
			'updated_at'       => $now,
		];

		if ($existing) {
			$this->db->table('t_surat_opd')->where('id', (int) $existing->id)->update($payload);
		} else {
			$payload['tahun'] = $ta;
			$payload['id_unitkerja'] = $unitId;
			$this->db->table('t_surat_opd')->insert($payload);
		}

		$this->session->setFlashdata('k', '<div class="alert alert-success" id="alert">Surat pengantar final berhasil diunggah.</div>');
		return redirect()->to('admin/dokumen_surat');
	}

	/**
	 * Helper otorisasi & pengiriman file PDF surat OPD (inline atau attachment).
	 */
	private function serveSuratOpdFile(int $id, bool $inline)
	{
		if (!can('dokumen_surat')) {
			return redirect()->to('admin');
		}

		$row = $this->db->table('t_surat_opd')->where('id', $id)->get()->getRow();
		if (!$row) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">Surat pengantar tidak ditemukan.</div>');
			return redirect()->to('admin/dokumen_surat');
		}

		$scope = $this->getDokumenSuratScope();
		if ($scope['role'] !== 'admin') {
			$allowed = $scope['allowed_opd'] ?? [];
			if (!in_array((string) $row->id_unitkerja, $allowed, true)) {
				$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">Akses ditolak: Anda tidak memiliki izin melihat surat instansi ini.</div>');
				return redirect()->to('admin/dokumen_surat');
			}
		}

		$filePath = WRITEPATH . 'uploads/surat_opd/' . (int) $row->tahun . '/' . basename((string) $row->nama_file_simpan);
		if (!is_file($filePath)) {
			$this->session->setFlashdata('k', '<div class="alert alert-danger" id="alert">File surat tidak ditemukan di server.</div>');
			return redirect()->to('admin/dokumen_surat');
		}

		$safeName = preg_replace('/[^A-Za-z0-9._-]+/', '_', (string) $row->nama_file_asli);
		if ($safeName === '' || !str_ends_with(strtolower($safeName), '.pdf')) {
			$safeName = 'Surat_Pengantar_' . $row->id_unitkerja . '_' . $row->tahun . '.pdf';
		}

		if ($inline) {
			return $this->response
				->setHeader('Content-Type', 'application/pdf')
				->setHeader('Content-Disposition', 'inline; filename="' . $safeName . '"')
				->setHeader('X-Content-Type-Options', 'nosniff')
				->setBody((string) file_get_contents($filePath));
		}

		return $this->response->download($filePath, null)->setFileName($safeName);
	}

	public function dokumen_surat_lihat_opd($id = 0)
	{
		return $this->serveSuratOpdFile((int) $id, true);
	}

	public function dokumen_surat_unduh_opd($id = 0)
	{
		return $this->serveSuratOpdFile((int) $id, false);
	}

}
