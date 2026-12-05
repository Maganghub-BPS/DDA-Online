<style>
    .text-sm {
        font-size: 0.875rem !important;
    }

    .text-md {
        font-size: 1rem !important;
    }

    .text-lg {
        font-size: 1.125rem !important;
    }

    .ls-1 {
        letter-spacing: 0.8px;
    }

    .text-xxs {
        font-size: 0.75rem !important;
    }

    .text-xs {
        font-size: 0.82rem !important;
    }

    .text-sm {
        font-size: 0.92rem !important;
    }

    .font-weight-bolder {
        font-weight: 800 !important;
    }

    .border-radius-2xl {
        border-radius: 1.25rem !important;
    }

    .border-radius-lg {
        border-radius: 0.6rem !important;
    }

    .border-radius-md {
        border-radius: 0.4rem !important;
    }

    .bg-gray-100 {
        background-color: #f8f9fa !important;
    }

    .bg-primary-soft {
        background-color: rgba(255, 109, 31, 0.08) !important;
        color: #FF6D1F !important;
    }

    .bg-danger-soft {
        background-color: rgba(234, 6, 6, 0.08) !important;
        color: #ea0606 !important;
    }

    .bg-success-soft {
        background-color: rgba(45, 206, 137, 0.08) !important;
        color: #2dce89 !important;
    }

    .bg-info-soft {
        background-color: rgba(17, 205, 239, 0.08) !important;
        color: #11cdef !important;
    }

    .border-primary-soft {
        border: 1px solid rgba(255, 109, 31, 0.15) !important;
    }

    .border-danger-soft {
        border: 1px solid rgba(234, 6, 6, 0.15) !important;
    }

    .border-success-soft {
        border: 1px solid rgba(45, 206, 137, 0.15) !important;
    }

    .border-info-soft {
        border: 1px solid rgba(17, 205, 239, 0.15) !important;
    }

    .table td,
    .table th {
        border-color: #f1f1f1 !important;
        vertical-align: middle !important;
        font-size: 0.95rem !important;
    }

    .table thead th {
        border-bottom: 0 !important;
        font-size: 0.75rem !important;
    }

    .table th {
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        font-size: 0.85rem !important;
        color: #344767 !important;
        background-color: #f8f9fa !important;
    }

    .table td {
        vertical-align: middle !important;
        padding-top: 1.25rem !important;
        padding-bottom: 1.25rem !important;
        font-size: 1rem !important;
        color: #444 !important;
    }

    .progress-wrapper {
        min-width: 130px;
    }

    .badge {
        font-size: 0.85rem !important;
        font-weight: 700 !important;
        padding: 0.55em 1em !important;
        border-radius: 6px !important;
    }

    .bg-gray-100 {
        background-color: #f8f9fa !important;
    }

    .divide-y>*+* {
        border-top-width: 1px;
    }

    .divide-gray-100>*+* {
        border-color: #f1f1f1;
    }

    .hover\:bg-gray-50:hover {
        background-color: #fafafa;
    }

    .transition-colors {
        transition: background-color 0.2s ease;
    }

    .bg-danger-soft {
        background-color: rgba(234, 6, 6, 0.05) !important;
    }

    .bg-warning-soft {
        background-color: rgba(251, 207, 51, 0.1) !important;
    }

    .bg-success-soft {
        background-color: rgba(45, 206, 137, 0.1) !important;
    }

    .progress-bar.bg-info {
        background-color: #11cdef !important;
    }

    .progress-bar.bg-danger {
        background: linear-gradient(310deg, #ea0606 0%, #ff667c 100%) !important;
    }

    .progress-bar.bg-warning {
        background: linear-gradient(310deg, #fbcf33 0%, #fbe07d 100%) !important;
    }

    .progress-bar.bg-success {
        background: linear-gradient(310deg, #2dce89 0%, #2dcecc 100%) !important;
    }

    .badge {
        font-weight: 500;
        letter-spacing: 0.02em;
        padding: 0.35em 0.65em;
    }

    .border-radius-lg {
        border-radius: 0.5rem;
    }

    .opacity-3 {
        opacity: 0.3;
    }

    .opacity-5 {
        opacity: 0.5;
    }
</style>

<?php
$jenis_rekap = $jenis_rekap ?? service('request')->getPost('jenis_rekap') ?? '0';

// REPORT BERDASARKAN INSTANSI
if ($jenis_rekap == '0') {
    $ta = session()->get('admin_ta');
    if (empty($ta)) $ta = date('Y');
    $thDda = (string)$ta;
    $thData = ((int)$ta) - 1;
    $thDataStr = (string)$thData;

    // Ambil data progres pengisian tabel berdasarkan instansi (selaras 100% dengan Dashboard)
    $data = \Config\Database::connect()->query("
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
        LEFT JOIN (
            SELECT id_tabel, MAX(is_confirm) as is_confirm, MAX(is_periksa) as is_periksa 
            FROM t_status_tahunan WHERE tahun = ? GROUP BY id_tabel
        ) tt ON tt.id_tabel = mt.id
        LEFT JOIN m_indikator_tabel mi ON mi.id_tabel = mt.id
        LEFT JOIN (
            SELECT DISTINCT id_indikator FROM t_nilai_dinamis WHERE tahun_data = ? AND (nilai IS NOT NULL OR (simbol IS NOT NULL AND simbol != ''))
        ) nd ON nd.id_indikator = mi.id
        LEFT JOIN m_konfigurasi_api ka ON ka.id_tabel = mt.id
        WHERE mt.is_active = 1
        GROUP BY m.id_unitkerja 
        ORDER BY m.unitkerja_ind ASC
    ", [$thDataStr, "%$thDataStr%", $thDataStr, "%$thDataStr%", $thDda, $thData])->getResult();
?>
    <div class="row align-items-center mb-3 flex-shrink-0">
        <div class="col">
            <h6 class="text-uppercase text-secondary font-weight-bold mb-0" style="letter-spacing: 1px; font-size: 0.85rem;">
                Daftar Progres Berdasarkan Instansi
            </h6>
        </div>
        <div class="col-auto">
            <a href="<?php echo base_url(); ?>index.php/admin/export_excel_instansi" target="_blank" class="btn btn-sm btn-outline-success border-radius-lg px-3 py-2 mb-0 fw-bold">
                <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
            </a>
        </div>
    </div>

    <div class="table-responsive table-scroll-container flex-grow-1 bg-white rounded-3 shadow-sm border border-light p-0" style="height: 100%; min-height: 0; overflow-y: auto; overflow-x: hidden !important;">
        <table class="table align-items-center mb-0 table-sticky-header w-100" id="tblInstansi" style="table-layout: fixed; width: 100%;">
            <thead class="bg-gray-100">
                <tr>
                    <th class="valign-middle py-3 ps-3 text-start" style="width: 36%;">Nama Instansi</th>
                    <th class="valign-middle text-center py-3 px-1" style="width: 8%;">Total</th>
                    <th class="valign-middle text-center text-danger py-3 px-1" style="width: 9%;">Belum Diisi</th>
                    <th class="valign-middle text-center text-warning py-3 px-1" style="width: 9%;">Sudah Diisi</th>
                    <th class="valign-middle text-center text-success py-3 px-1" style="width: 9%;">Validasi</th>
                    <th class="valign-middle text-center py-3 px-2" style="width: 29%;">Progress</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php
                if (empty($data)) {
                    echo "<tr><td colspan='6' class='text-center py-5 text-secondary font-weight-bold opacity-5'>-- Belum Ada Data --</td></tr>";
                } else {
                    foreach ($data as $b) {
                        $persen_v = 0; // % Validasi
                        $persen_i = 0; // % Sudah Diisi (Menunggu Validasi)
                        if ($b->jumlah_tabel > 0) {
                            $persen_v = ($b->sudah_validasi / $b->jumlah_tabel) * 100;
                            $persen_i = ($b->menunggu_validasi / $b->jumlah_tabel) * 100;
                        }
                        $persen_total = $persen_v + $persen_i;
                ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="font-weight-bold ps-3 text-wrap" style="line-height: 1.5; word-break: break-word;"><?php echo $b->unitkerja_ind; ?></td>
                            <td class="text-center font-weight-bold">
                                <span class="badge bg-light text-dark"><?php echo $b->jumlah_tabel; ?></span>
                            </td>
                            <td class="text-center">
                                <?php if ($b->belum_isi > 0): ?>
                                    <span class="badge border border-danger text-danger bg-danger-soft px-2 py-1" style="min-width: 25px;"><?php echo $b->belum_isi; ?></span>
                                <?php else: ?>
                                    <span class="text-light opacity-5">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center text-xs">
                                <?php if ($b->menunggu_validasi > 0): ?>
                                    <span class="badge border border-warning text-warning bg-warning-soft px-2 py-1" style="min-width: 25px;"><?php echo $b->menunggu_validasi; ?></span>
                                <?php else: ?>
                                    <span class="text-light opacity-5">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center text-xs">
                                <?php if ($b->sudah_validasi > 0): ?>
                                    <span class="badge border border-success text-success bg-success-soft px-2 py-1 font-weight-bolder" style="min-width: 25px;"><?php echo $b->sudah_validasi; ?></span>
                                <?php else: ?>
                                    <span class="text-light opacity-5">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="d-flex align-items-center px-2">
                                    <div class="me-2 text-end" style="min-width: 100px; line-height: 1.2;">
                                        <div class="text-success font-weight-bolder" style="font-size: 10px;">Sudah Validasi: <?php echo number_format($persen_v, 0); ?>%</div>
                                        <div class="text-warning font-weight-bolder" style="font-size: 10px;">Sudah Diisi: <?php echo number_format($persen_i, 0); ?>%</div>
                                    </div>
                                    <div class="progress w-100 shadow-none border-0 rounded-pill" style="height: 10px; background-color: #ededed;">
                                        <div class="progress-bar bg-success shadow-none" role="progressbar" style="width: <?php echo $persen_v; ?>%" title="Validasi: <?php echo number_format($persen_v, 1); ?>%"></div>
                                        <div class="progress-bar bg-warning shadow-none" role="progressbar" style="width: <?php echo $persen_i; ?>%" title="Sudah Diisi: <?php echo number_format($persen_i, 1); ?>%"></div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                <?php
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
<?php
}

// REPORT BERDASARKAN TIM 
if ($jenis_rekap == '1') {
    $ta = session()->get('admin_ta');
    if (empty($ta)) $ta = date('Y');
    $thDda = (string)$ta;
    $thData = ((int)$ta) - 1;
    $thDataStr = (string)$thData;

    // Ambil data progres pengisian tabel berdasarkan tim (selaras 100% dengan Dashboard)
    $data = \Config\Database::connect()->query("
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
        LEFT JOIN (
            SELECT id_tabel, MAX(is_confirm) as is_confirm, MAX(is_periksa) as is_periksa 
            FROM t_status_tahunan WHERE tahun = ? GROUP BY id_tabel
        ) tt ON tt.id_tabel = mt.id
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
?>
    <div class="row align-items-center mb-3 flex-shrink-0">
        <div class="col">
            <h6 class="text-uppercase text-secondary font-weight-bold mb-0" style="letter-spacing: 1px; font-size: 0.85rem;">
                Daftar Progres Berdasarkan Tim
            </h6>
        </div>
        <div class="col-auto">
            <a href="<?php echo base_url(); ?>index.php/admin/export_excel_tim" target="_blank" class="btn btn-sm btn-outline-success border-radius-lg px-3 py-2 mb-0 fw-bold">
                <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
            </a>
        </div>
    </div>

    <div class="table-responsive table-scroll-container flex-grow-1 bg-white rounded-3 shadow-sm border border-light p-0" style="height: 100%; min-height: 0; overflow-y: auto; overflow-x: hidden !important;">
        <table class="table align-items-center mb-0 table-sticky-header w-100" style="table-layout: fixed; width: 100%;">
            <thead class="bg-gray-100">
                <tr>
                    <th class="valign-middle py-3 ps-3 text-start" style="width: 36%;">Nama Tim</th>
                    <th class="valign-middle text-center py-3 px-1" style="width: 8%;">Total</th>
                    <th class="valign-middle text-center text-danger py-3 px-1" style="width: 9%;">Belum Diisi</th>
                    <th class="valign-middle text-center text-warning py-3 px-1" style="width: 9%;">Sudah Diisi</th>
                    <th class="valign-middle text-center text-success py-3 px-1" style="width: 9%;">Validasi</th>
                    <th class="valign-middle text-center py-3 px-2" style="width: 29%;">Progress</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php
                if (empty($data)) {
                    echo "<tr><td colspan='6' class='text-center py-5 text-secondary font-weight-bold opacity-5'>-- Belum Ada Data --</td></tr>";
                } else {
                    foreach ($data as $b) {
                        $persen_v = 0; // % Validasi
                        $persen_i = 0; // % Sudah Diisi (Menunggu Validasi)
                        if ($b->jumlah_tabel > 0) {
                            $persen_v = ($b->sudah_validasi / $b->jumlah_tabel) * 100;
                            $persen_i = ($b->menunggu_validasi / $b->jumlah_tabel) * 100;
                        }
                        $persen_total = $persen_v + $persen_i;
                ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="font-weight-bold text-uppercase ps-3 text-dark text-wrap" style="line-height: 1.5; word-break: break-word;"><?php echo $b->user_wali; ?></td>
                            <td class="text-center font-weight-bold">
                                <span class="badge bg-light text-dark"><?php echo $b->jumlah_tabel; ?></span>
                            </td>
                            <td class="text-center">
                                <?php if ($b->belum_isi > 0): ?>
                                    <span class="badge border border-danger text-danger bg-danger-soft px-2 py-1" style="min-width: 25px;"><?php echo $b->belum_isi; ?></span>
                                <?php else: ?>
                                    <span class="text-light opacity-5">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center text-xs">
                                <?php if ($b->menunggu_validasi > 0): ?>
                                    <span class="badge border border-warning text-warning bg-warning-soft px-2 py-1" style="min-width: 25px;"><?php echo $b->menunggu_validasi; ?></span>
                                <?php else: ?>
                                    <span class="text-light opacity-5">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center text-xs">
                                <?php if ($b->sudah_validasi > 0): ?>
                                    <span class="badge border border-success text-success bg-success-soft px-2 py-1 font-weight-bolder" style="min-width: 25px;"><?php echo $b->sudah_validasi; ?></span>
                                <?php else: ?>
                                    <span class="text-light opacity-5">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="d-flex align-items-center px-2">
                                    <div class="me-2 text-end" style="min-width: 100px; line-height: 1.2;">
                                        <div class="text-success font-weight-bolder" style="font-size: 10px;">Sudah Validasi: <?php echo number_format($persen_v, 0); ?>%</div>
                                        <div class="text-warning font-weight-bolder" style="font-size: 10px;">Sudah Diisi: <?php echo number_format($persen_i, 0); ?>%</div>
                                    </div>
                                    <div class="progress w-100 shadow-none border-0 rounded-pill" style="height: 10px; background-color: #ededed;">
                                        <div class="progress-bar bg-success shadow-none" role="progressbar" style="width: <?php echo $persen_v; ?>%" title="Validasi: <?php echo number_format($persen_v, 1); ?>%"></div>
                                        <div class="progress-bar bg-warning shadow-none" role="progressbar" style="width: <?php echo $persen_i; ?>%" title="Sudah Diisi: <?php echo number_format($persen_i, 1); ?>%"></div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                <?php
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
<?php
}

// REPORT PORTAL 
if ($jenis_rekap == '2') {
    $ta = session()->get('admin_ta');
    if (empty($ta)) $ta = date('Y');
    $thData = ((int)$ta) - 1;
    $thDataStr = (string)$thData;

    $dbPortal = \Config\Database::connect();
    $hasTahunTabel = $dbPortal->tableExists('t_tahun_tabel');
    $selectTt = $hasTahunTabel ? ", tt.config_tabel as tt_config" : ", NULL as tt_config";
    $joinTt   = $hasTahunTabel ? "LEFT JOIN t_tahun_tabel tt ON tt.id_tabel = mt.id AND tt.tahun = " . $dbPortal->escape((string)$ta) : "";

    $data = $dbPortal->query("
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
        WHERE mt.is_active = 1
            AND mt.no_tabel IS NOT NULL
            AND TRIM(mt.no_tabel) != ''
            AND TRIM(mt.no_tabel) != '-'
        ORDER BY satker ASC, mt.no_tabel ASC
    ")->getResult();

    $portalOpdList = [];
    $portalRows = [];
    $cntTerkonfig = 0;
    $cntAdaData = 0;
    $cntBelumAda = 0;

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

    foreach ($data as $b) {
        $ukKey = trim((string)($b->id_unitkerja ?? ''));
        $ukLabel = trim((string)($b->satker ?? $ukKey));
        if ($ukKey !== '' && !isset($portalOpdList[$ukKey])) {
            $portalOpdList[$ukKey] = $ukLabel;
        }

        $yearsArr = array_filter(array_map('trim', explode(',', (string)($b->tahun_tersedia ?? ''))));
        $hasDataYear = in_array($thDataStr, $yearsArr, true);

        $hasConfig = $isPortalTableConfigured($b->tt_config ?? '') || $isPortalTableConfigured($b->ka_config ?? '');

        if ($hasDataYear && $hasConfig) {
            $statusKey = 'terkonfigurasi';
            $statusLabel = 'Terkonfigurasi';
            $statusStyle = '';
            $statusClass = 'bg-success-soft text-success border-success';
            $cntTerkonfig++;
        } elseif ($hasDataYear) {
            $statusKey = 'ada_data';
            $statusLabel = 'Ada Data';
            $statusClass = '';
            $statusStyle = 'background-color: #eef4fb; color: #154679; border-color: #93c5fd !important;';
            $cntAdaData++;
        } else {
            $statusKey = 'belum_ada';
            $statusLabel = 'Tidak Ada Data';
            $statusStyle = '';
            $statusClass = 'bg-danger-soft text-danger border-danger';
            $cntBelumAda++;
        }

        $b->_uk_key = $ukKey;
        $b->_has_data_year = $hasDataYear;
        $b->_status_key = $statusKey;
        $b->_status_label = $statusLabel;
        $b->_status_class = $statusClass;
        $b->_status_style = $statusStyle;
        $portalRows[] = $b;
    }
    asort($portalOpdList);
?>
    <div class="row align-items-center mb-3 g-2 flex-shrink-0">
        <div class="col-lg-4">
            <h6 class="text-uppercase text-secondary font-weight-bold mb-0" style="letter-spacing: 1px; font-size: 0.85rem;">
                Daftar Sinkronisasi Portal Data
            </h6>
            <div class="text-xxs text-secondary mt-1">
                <span id="cntPortalTerkonfig" class="fw-bold text-success"><?= $cntTerkonfig; ?></span> Terkonfigurasi &middot;
                <span id="cntPortalAdaData" class="fw-bold" style="color: #154679;"><?= $cntAdaData; ?></span> Ada Data &middot;
                <span id="cntPortalBelumAda" class="fw-bold text-danger"><?= $cntBelumAda; ?></span> Tidak Ada Data
            </div>
        </div>
        <div class="col-lg-8">
            <div class="d-flex flex-wrap justify-content-lg-end align-items-center gap-2">
                <input type="hidden" id="portalFilterOpd" value="">
                <input type="hidden" id="portalFilterStatus" value="">

                <!-- Filter OPD (Searchable Dropdown) -->
                <div class="dropdown" id="portalOpdDropdown">
                    <button id="portalOpdDropdownBtn" class="btn btn-sm bg-white border fw-semibold d-inline-flex align-items-center justify-content-between gap-2 mb-0 shadow-xs dropdown-toggle" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" style="border-radius: 10px; border-color: #cbd5e1 !important; color: #154679 !important; padding: 0.42rem 0.85rem; font-size: 0.8rem; min-width: 210px; max-width: 270px; height: 34px;">
                        <span class="d-inline-flex align-items-center gap-2 text-truncate">
                            <i class="bi bi-building flex-shrink-0"></i>
                            <span id="portalOpdLabel" class="text-truncate">Semua Instansi (<?= count($portalOpdList); ?>)</span>
                        </span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end p-2 border shadow-lg" style="border-radius: 0.85rem; border-color: #e2e8f0 !important; width: 320px; z-index: 1055;">
                        <div class="input-group input-group-sm mb-2">
                            <span class="input-group-text bg-light border-0 text-muted px-2.5" style="border-radius: 8px 0 0 8px;"><i class="bi bi-search"></i></span>
                            <input type="text" id="portalOpdSearchInput" class="form-control bg-light border-0 ps-0 shadow-none" placeholder="Cari instansi..." autocomplete="off" style="border-radius: 0 8px 8px 0; font-size: 0.8rem; height: 32px;">
                        </div>
                        <div id="portalOpdListWrap" style="max-height: 250px; overflow-y: auto;">
                            <button type="button" class="dropdown-item portal-opd-option d-flex align-items-center justify-content-between rounded-2 py-2 px-2 active-opd" data-value="" data-label="Semua Instansi (<?= count($portalOpdList); ?>)" style="font-size: 0.8rem; background-color: #eef4fb; color: #154679; font-weight: 700;">
                                <span class="text-truncate">Semua Instansi (<?= count($portalOpdList); ?>)</span>
                                <i class="bi bi-check-lg flex-shrink-0 ms-2" style="color: #154679;"></i>
                            </button>
                            <?php foreach ($portalOpdList as $ukCode => $ukName): ?>
                                <button type="button" class="dropdown-item portal-opd-option d-flex align-items-center justify-content-between rounded-2 py-2 px-2" data-value="<?= esc($ukCode, 'attr'); ?>" data-label="<?= esc($ukName, 'attr'); ?>" style="font-size: 0.8rem; color: #334155; font-weight: 600;">
                                    <span class="text-truncate" title="<?= esc($ukName, 'attr'); ?>"><?= esc($ukName); ?></span>
                                    <i class="bi bi-check-lg flex-shrink-0 ms-2 d-none" style="color: #154679;"></i>
                                </button>
                            <?php endforeach; ?>
                            <div id="portalOpdNoMatch" class="text-center text-muted py-3 d-none" style="font-size: 0.78rem;">OPD tidak ditemukan</div>
                        </div>
                    </div>
                </div>

                <!-- Filter Status (Styled Dropdown) -->
                <div class="dropdown" id="portalStatusDropdown">
                    <button id="portalStatusDropdownBtn" class="btn btn-sm bg-white border fw-semibold d-inline-flex align-items-center justify-content-between gap-2 mb-0 shadow-xs dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="border-radius: 10px; border-color: #cbd5e1 !important; color: #154679 !important; padding: 0.42rem 0.85rem; font-size: 0.8rem; min-width: 170px; height: 34px;">
                        <span class="d-inline-flex align-items-center gap-2">
                            <i class="bi bi-funnel"></i>
                            <span id="portalStatusLabel">Semua Status</span>
                        </span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end p-2 border shadow-lg" style="border-radius: 0.85rem; border-color: #e2e8f0 !important; min-width: 225px; z-index: 1055;">
                        <?php
                        $portalStatusOptions = [
                            ['val' => '',               'label' => 'Semua Status',             'dot' => '#64748b'],
                            ['val' => 'terkonfigurasi', 'label' => 'Terkonfigurasi',           'dot' => '#16a34a'],
                            ['val' => 'ada_data',       'label' => 'Ada Data (Belum Config)',  'dot' => '#154679'],
                            ['val' => 'belum_ada',      'label' => 'Tidak Ada Data',           'dot' => '#dc2626'],
                        ];
                        foreach ($portalStatusOptions as $opt):
                            $isDef = ($opt['val'] === '');
                        ?>
                            <li>
                                <button type="button" class="dropdown-item portal-status-option d-flex align-items-center justify-content-between rounded-2 py-2 px-2" data-value="<?= esc($opt['val'], 'attr'); ?>" data-label="<?= esc($opt['label'], 'attr'); ?>" style="font-size: 0.8rem; <?= $isDef ? 'background-color: #eef4fb; color: #154679; font-weight: 700;' : 'color: #334155; font-weight: 600;'; ?>">
                                    <span class="d-inline-flex align-items-center gap-2">
                                        <span class="rounded-circle d-inline-block flex-shrink-0" style="width: 7px; height: 7px; background-color: <?= $opt['dot']; ?>;"></span>
                                        <span><?= esc($opt['label']); ?></span>
                                    </span>
                                    <i class="bi bi-check-lg flex-shrink-0 ms-2 <?= $isDef ? '' : 'd-none'; ?>" style="color: #154679;"></i>
                                </button>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <a id="btnExportPortal" href="<?php echo base_url(); ?>index.php/admin/export_excel_portal" target="_blank" class="btn btn-sm btn-outline-success border-radius-lg px-3 py-1.5 mb-0 fw-bold d-inline-flex align-items-center gap-1" style="height: 34px; border-radius: 10px !important;">
                    <i class="bi bi-file-earmark-excel"></i> Export Excel
                </a>
            </div>
        </div>
    </div>

    <div class="table-responsive table-scroll-container flex-grow-1 bg-white rounded-3 shadow-sm border border-light p-0" style="height: 100%; min-height: 0; overflow-y: auto; overflow-x: hidden !important;">
        <table class="table table-hover align-items-center mb-0 table-sticky-header w-100" id="tblPortalSync" style="table-layout: fixed; width: 100%;">
            <thead class="bg-gray-100">
                <tr>
                    <th class="valign-middle py-3 ps-3 text-start" style="width: 19%; font-size: 0.78rem;">Satker</th>
                    <th class="valign-middle py-3 px-2 text-start" style="width: 31%; font-size: 0.78rem;">Judul DDA</th>
                    <th class="valign-middle py-3 px-2 text-start" style="width: 28%; font-size: 0.78rem;">Judul Portal</th>
                    <th class="valign-middle text-center py-3 px-1" style="width: 8%; font-size: 0.78rem;">Tahun <?= esc($thDataStr); ?></th>
                    <th class="valign-middle text-center py-3 px-1" style="width: 14%; font-size: 0.78rem;">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php
                if (empty($portalRows)) {
                    echo "<tr><td colspan='5' class='text-center py-5 text-secondary font-weight-bold opacity-5'>-- Belum Ada Data --</td></tr>";
                } else {
                    foreach ($portalRows as $b) {
                ?>
                        <tr class="hover:bg-gray-50 transition-colors portal-sync-row" data-opd="<?= esc($b->_uk_key, 'attr'); ?>" data-status="<?= esc($b->_status_key, 'attr'); ?>">
                            <td class="ps-3 pe-2 py-2.5" style="word-break: break-word; line-height: 1.4;">
                                <span class="fw-bold text-dark text-xs"><?php echo esc($b->satker); ?></span>
                            </td>
                            <td class="px-2 py-2.5" style="word-break: break-word; line-height: 1.4;">
                                <?php if (!empty($b->no_tabel)): ?>
                                    <span class="badge bg-light text-secondary border text-xxs me-1"><?php echo esc($b->no_tabel); ?></span>
                                <?php endif; ?>
                                <span class="fw-bold text-dark text-xs"><?php echo esc($b->judul_dda); ?></span>
                            </td>
                            <td class="px-2 py-2.5" style="word-break: break-word; line-height: 1.4;">
                                <div class="d-flex align-items-start gap-1">
                                    <i class="bi bi-link-45deg me-1 text-primary opacity-6 small flex-shrink-0 mt-0.5"></i>
                                    <span class="text-secondary text-xs" style="word-break: break-word;"><?php echo esc($b->judul_portal); ?></span>
                                </div>
                            </td>
                            <td class="text-center px-1 py-2.5">
                                <?php if ($b->_has_data_year): ?>
                                    <span class="badge bg-success-soft text-success font-weight-bold text-xxs px-2 py-1"><?php echo esc($thDataStr); ?></span>
                                <?php else: ?>
                                    <span class="badge bg-light text-secondary font-weight-bold text-xxs px-2 py-1">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center px-1 py-2.5">
                                <span class="badge border <?php echo $b->_status_class; ?> text-uppercase fw-bold badge-portal-status" <?php echo $b->_status_style ? 'style="' . $b->_status_style . '"' : ''; ?>>
                                    <?php echo esc($b->_status_label); ?>
                                </span>
                                <div class="text-secondary" style="font-size: 9px; margin-top: 2px;">(<?php echo esc($thDataStr); ?>)</div>
                            </td>
                        </tr>
                <?php
                    }
                }
                ?>
                <tr id="portalEmptyFiltered" class="d-none">
                    <td colspan="5" class="text-center py-5 text-secondary font-weight-bold opacity-5">
                        -- Tidak ada tabel yang sesuai dengan filter --
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <script>
    (function () {
        var selOpd = document.getElementById('portalFilterOpd');
        var selStatus = document.getElementById('portalFilterStatus');
        var opdLabel = document.getElementById('portalOpdLabel');
        var statusLabel = document.getElementById('portalStatusLabel');
        var opdSearchInput = document.getElementById('portalOpdSearchInput');
        var opdNoMatch = document.getElementById('portalOpdNoMatch');
        var opdDropdownBtn = document.getElementById('portalOpdDropdownBtn');
        var statusDropdownBtn = document.getElementById('portalStatusDropdownBtn');
        var btnExport = document.getElementById('btnExportPortal');
        var emptyRow = document.getElementById('portalEmptyFiltered');
        var baseExportUrl = '<?php echo base_url(); ?>index.php/admin/export_excel_portal';

        var cntTerkonfigEl = document.getElementById('cntPortalTerkonfig');
        var cntAdaDataEl = document.getElementById('cntPortalAdaData');
        var cntBelumAdaEl = document.getElementById('cntPortalBelumAda');

        function applyPortalFilters() {
            var opdVal = selOpd ? selOpd.value : '';
            var statusVal = selStatus ? selStatus.value : '';
            var rows = document.querySelectorAll('#tblPortalSync tbody tr.portal-sync-row');
            var visibleCount = 0;
            var cntTerkonfig = 0;
            var cntAdaData = 0;
            var cntBelumAda = 0;

            rows.forEach(function (tr) {
                var rowOpd = tr.getAttribute('data-opd') || '';
                var rowStatus = tr.getAttribute('data-status') || '';
                var matchOpd = (!opdVal || rowOpd === opdVal);
                var matchStatus = (!statusVal || rowStatus === statusVal);
                if (matchOpd && matchStatus) {
                    tr.classList.remove('d-none');
                    visibleCount++;
                    if (rowStatus === 'terkonfigurasi') cntTerkonfig++;
                    else if (rowStatus === 'ada_data') cntAdaData++;
                    else cntBelumAda++;
                } else {
                    tr.classList.add('d-none');
                }
            });

            if (cntTerkonfigEl) cntTerkonfigEl.textContent = cntTerkonfig;
            if (cntAdaDataEl) cntAdaDataEl.textContent = cntAdaData;
            if (cntBelumAdaEl) cntBelumAdaEl.textContent = cntBelumAda;

            if (emptyRow) {
                emptyRow.classList.toggle('d-none', visibleCount > 0 || rows.length === 0);
            }

            if (btnExport) {
                var params = [];
                if (opdVal) params.push('opd=' + encodeURIComponent(opdVal));
                if (statusVal) params.push('status=' + encodeURIComponent(statusVal));
                btnExport.href = baseExportUrl + (params.length ? ('?' + params.join('&')) : '');
            }
        }

        function setActiveOption(selector, selectedVal) {
            document.querySelectorAll(selector).forEach(function (btn) {
                var isAct = (btn.getAttribute('data-value') || '') === selectedVal;
                btn.style.backgroundColor = isAct ? '#eef4fb' : '';
                btn.style.color = isAct ? '#154679' : '#334155';
                btn.style.fontWeight = isAct ? '700' : '600';
                var check = btn.querySelector('.bi-check-lg');
                if (check) check.classList.toggle('d-none', !isAct);
            });
        }

        document.querySelectorAll('.portal-opd-option').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var val = btn.getAttribute('data-value') || '';
                var lbl = btn.getAttribute('data-label') || 'Semua Instansi';
                if (selOpd) selOpd.value = val;
                if (opdLabel) opdLabel.textContent = lbl;
                setActiveOption('.portal-opd-option', val);
                applyPortalFilters();
                if (opdDropdownBtn && window.bootstrap && bootstrap.Dropdown) {
                    var inst = bootstrap.Dropdown.getInstance(opdDropdownBtn);
                    if (inst) inst.hide();
                }
            });
        });

        document.querySelectorAll('.portal-status-option').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var val = btn.getAttribute('data-value') || '';
                var lbl = btn.getAttribute('data-label') || 'Semua Status';
                if (selStatus) selStatus.value = val;
                if (statusLabel) statusLabel.textContent = lbl;
                setActiveOption('.portal-status-option', val);
                applyPortalFilters();
            });
        });

        if (opdSearchInput) {
            opdSearchInput.addEventListener('input', function () {
                var q = (opdSearchInput.value || '').toLowerCase().trim();
                var matches = 0;
                document.querySelectorAll('.portal-opd-option').forEach(function (btn) {
                    var lbl = (btn.getAttribute('data-label') || '').toLowerCase();
                    var show = (!q || lbl.indexOf(q) !== -1);
                    btn.classList.toggle('d-none', !show);
                    if (show) matches++;
                });
                if (opdNoMatch) opdNoMatch.classList.toggle('d-none', matches > 0);
            });
        }

        if (opdDropdownBtn) {
            opdDropdownBtn.addEventListener('shown.bs.dropdown', function () {
                if (opdSearchInput) {
                    opdSearchInput.value = '';
                    opdSearchInput.dispatchEvent(new Event('input'));
                    setTimeout(function () { opdSearchInput.focus(); }, 20);
                }
            });
        }
    })();
    </script>
<?php
}
?>