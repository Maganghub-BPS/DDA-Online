<style>
    .text-md {
        font-size: var(--fs-md) !important;
    }

    .text-lg {
        font-size: var(--fs-lg) !important;
    }

    .ls-1 {
        letter-spacing: 0.8px;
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
        background-color: #eef4fb !important;
        color: #154679 !important;
    }

    .bg-danger-soft {
        background-color: #fef2f2 !important;
        color: #b91c1c !important;
    }

    .bg-success-soft {
        background-color: #ecfdf5 !important;
        color: #047857 !important;
    }

    .bg-info-soft {
        background-color: #eef4fb !important;
        color: #154679 !important;
    }

    .border-primary-soft { border: 1px solid #c9dcf0 !important; }
    .border-danger-soft { border: 1px solid #fecaca !important; }
    .border-success-soft { border: 1px solid #a7f3d0 !important; }
    .border-info-soft { border: 1px solid #c9dcf0 !important; }

    .table td,
    .table th {
        border-color: #f1f5f9 !important;
        vertical-align: middle !important;
    }

    .table thead th {
        border-bottom: 1px solid #e2e8f0 !important;
        font-size: 0.71rem !important;
        font-weight: 600 !important;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b !important;
        background-color: #f8fafc !important;
        padding: 10px 12px !important;
    }

    .table td {
        vertical-align: middle !important;
        padding: 11px 12px !important;
        font-size: 0.83rem !important;
        color: #0f172a !important;
    }

    .btn-export-aksara {
        height: 34px;
        padding: 0 12px;
        border-radius: 8px !important;
        background: #ffffff;
        color: #047857 !important;
        border: 1px solid #a7f3d0 !important;
        font-size: 0.78rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        transition: background-color 0.15s ease;
    }
    .btn-export-aksara:hover {
        background: #ecfdf5;
        color: #065f46 !important;
    }
    .rep-num-pill {
        display: inline-block;
        min-width: 30px;
        padding: 2px 8px;
        border-radius: 6px;
        font-size: 0.76rem;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
        text-align: center;
        border: 1px solid transparent;
    }
    .pill-total { background: #f1f5f9; color: #334155; border-color: #e2e8f0; }
    .pill-belum { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
    .pill-isi { background: #fffbeb; color: #92400e; border-color: #fde68a; }
    .pill-valid { background: #ecfdf5; color: #047857; border-color: #a7f3d0; }
    .pill-data { background: #eef4fb; color: #154679; border-color: #c9dcf0; }
    .rep-prog-track {
        height: 8px;
        background: #e2e8f0;
        border-radius: 999px;
        overflow: hidden;
        display: flex;
        flex: 1 1 auto;
    }
    .rep-prog-valid { background: #059669; }
    .rep-prog-isi { background: #d97706; }
    .rep-prog-meta {
        min-width: 108px;
        text-align: right;
        font-size: 0.71rem;
        line-height: 1.3;
        font-variant-numeric: tabular-nums;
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
    $ta = (int)(session()->get('admin_ta') ?: date('Y'));
    if (isset($rekap_instansi) && is_array($rekap_instansi)) {
        $data = $rekap_instansi;
    } else {
        $mKelola = new \App\Models\M_kelolakegiatan();
        $data = $mKelola->get_dashboard_bundle($ta, null, null, false)['per_opd'];
        usort($data, static fn($x, $y) => strcasecmp((string)$x->unitkerja_ind, (string)$y->unitkerja_ind));
    }
?>
    <div class="row align-items-center mb-3 flex-shrink-0">
        <div class="col">
            <h6 class="fw-semibold mb-0" style="font-size: 0.86rem; color: #334155;">
                Daftar Progres Berdasarkan Instansi
            </h6>
        </div>
        <div class="col-auto">
            <a href="<?php echo base_url(); ?>index.php/admin/export_excel_instansi" target="_blank" class="btn-export-aksara">
                <i class="bi bi-file-earmark-excel"></i> Export Excel
            </a>
        </div>
    </div>

    <div class="table-responsive table-scroll-container flex-grow-1 bg-white rounded-3 border p-0" style="border-color: #e2e8f0 !important; height: 100%; min-height: 0; overflow-y: auto; overflow-x: hidden !important;">
        <table class="table align-items-center mb-0 table-sticky-header w-100" id="tblInstansi" style="table-layout: fixed; width: 100%;">
            <thead>
                <tr>
                    <th class="valign-middle ps-3 text-start" style="width: 36%;">Nama Instansi</th>
                    <th class="valign-middle text-center px-1" style="width: 8%;">Total</th>
                    <th class="valign-middle text-center px-1" style="width: 10%; color: #b91c1c !important;">Belum Diisi</th>
                    <th class="valign-middle text-center px-1" style="width: 10%; color: #92400e !important;">Sudah Diisi</th>
                    <th class="valign-middle text-center px-1" style="width: 10%; color: #047857 !important;">Validasi</th>
                    <th class="valign-middle text-center px-2" style="width: 26%;">Progress</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php
                if (empty($data)) {
                    echo "<tr><td colspan='6' class='text-center py-5 text-secondary fw-medium opacity-75'>-- Belum Ada Data --</td></tr>";
                } else {
                    foreach ($data as $b) {
                        $persen_v = 0; // % Validasi
                        $persen_i = 0; // % Sudah Diisi (Menunggu Validasi)
                        if ($b->jumlah_tabel > 0) {
                            $persen_v = ($b->sudah_validasi / $b->jumlah_tabel) * 100;
                            $persen_i = ($b->menunggu_validasi / $b->jumlah_tabel) * 100;
                        }
                ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="ps-3 text-wrap" style="font-weight: 500; color: #0f172a; line-height: 1.45; word-break: break-word;"><?php echo $b->unitkerja_ind; ?></td>
                            <td class="text-center">
                                <span class="rep-num-pill pill-total"><?php echo $b->jumlah_tabel; ?></span>
                            </td>
                            <td class="text-center">
                                <?php if ($b->belum_isi > 0): ?>
                                    <span class="rep-num-pill pill-belum"><?php echo $b->belum_isi; ?></span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if ($b->menunggu_validasi > 0): ?>
                                    <span class="rep-num-pill pill-isi"><?php echo $b->menunggu_validasi; ?></span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if ($b->sudah_validasi > 0): ?>
                                    <span class="rep-num-pill pill-valid"><?php echo $b->sudah_validasi; ?></span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2 px-1">
                                    <div class="rep-prog-meta">
                                        <div style="color: #047857; font-weight: 600;">Validasi: <?php echo number_format($persen_v, 0); ?>%</div>
                                        <div style="color: #92400e; font-weight: 500;">Diisi: <?php echo number_format($persen_i, 0); ?>%</div>
                                    </div>
                                    <div class="rep-prog-track">
                                        <div class="rep-prog-valid" style="width: <?php echo $persen_v; ?>%" title="Validasi: <?php echo number_format($persen_v, 1); ?>%"></div>
                                        <div class="rep-prog-isi" style="width: <?php echo $persen_i; ?>%" title="Sudah Diisi: <?php echo number_format($persen_i, 1); ?>%"></div>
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
    $ta = (int)(session()->get('admin_ta') ?: date('Y'));
    if (isset($rekap_tim) && is_array($rekap_tim)) {
        $data = $rekap_tim;
    } else {
        $mKelola = new \App\Models\M_kelolakegiatan();
        $data = $mKelola->get_dashboard_bundle($ta, null, null, true)['per_tim'];
    }
?>
    <div class="row align-items-center mb-3 flex-shrink-0">
        <div class="col">
            <h6 class="fw-semibold mb-0" style="font-size: 0.86rem; color: #334155;">
                Daftar Progres Berdasarkan Tim
            </h6>
        </div>
        <div class="col-auto">
            <a href="<?php echo base_url(); ?>index.php/admin/export_excel_tim" target="_blank" class="btn-export-aksara">
                <i class="bi bi-file-earmark-excel"></i> Export Excel
            </a>
        </div>
    </div>

    <div class="table-responsive table-scroll-container flex-grow-1 bg-white rounded-3 border p-0" style="border-color: #e2e8f0 !important; height: 100%; min-height: 0; overflow-y: auto; overflow-x: hidden !important;">
        <table class="table align-items-center mb-0 table-sticky-header w-100" style="table-layout: fixed; width: 100%;">
            <thead>
                <tr>
                    <th class="valign-middle ps-3 text-start" style="width: 36%;">Nama Tim</th>
                    <th class="valign-middle text-center px-1" style="width: 8%;">Total</th>
                    <th class="valign-middle text-center px-1" style="width: 10%; color: #b91c1c !important;">Belum Diisi</th>
                    <th class="valign-middle text-center px-1" style="width: 10%; color: #92400e !important;">Sudah Diisi</th>
                    <th class="valign-middle text-center px-1" style="width: 10%; color: #047857 !important;">Validasi</th>
                    <th class="valign-middle text-center px-2" style="width: 26%;">Progress</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php
                if (empty($data)) {
                    echo "<tr><td colspan='6' class='text-center py-5 text-secondary fw-medium opacity-75'>-- Belum Ada Data --</td></tr>";
                } else {
                    foreach ($data as $b) {
                        $persen_v = 0; // % Validasi
                        $persen_i = 0; // % Sudah Diisi (Menunggu Validasi)
                        if ($b->jumlah_tabel > 0) {
                            $persen_v = ($b->sudah_validasi / $b->jumlah_tabel) * 100;
                            $persen_i = ($b->menunggu_validasi / $b->jumlah_tabel) * 100;
                        }
                ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="ps-3 text-wrap" style="font-weight: 500; color: #0f172a; line-height: 1.45; word-break: break-word;"><?php echo $b->user_wali; ?></td>
                            <td class="text-center">
                                <span class="rep-num-pill pill-total"><?php echo $b->jumlah_tabel; ?></span>
                            </td>
                            <td class="text-center">
                                <?php if ($b->belum_isi > 0): ?>
                                    <span class="rep-num-pill pill-belum"><?php echo $b->belum_isi; ?></span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if ($b->menunggu_validasi > 0): ?>
                                    <span class="rep-num-pill pill-isi"><?php echo $b->menunggu_validasi; ?></span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if ($b->sudah_validasi > 0): ?>
                                    <span class="rep-num-pill pill-valid"><?php echo $b->sudah_validasi; ?></span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2 px-1">
                                    <div class="rep-prog-meta">
                                        <div style="color: #047857; font-weight: 600;">Validasi: <?php echo number_format($persen_v, 0); ?>%</div>
                                        <div style="color: #92400e; font-weight: 500;">Diisi: <?php echo number_format($persen_i, 0); ?>%</div>
                                    </div>
                                    <div class="rep-prog-track">
                                        <div class="rep-prog-valid" style="width: <?php echo $persen_v; ?>%" title="Validasi: <?php echo number_format($persen_v, 1); ?>%"></div>
                                        <div class="rep-prog-isi" style="width: <?php echo $persen_i; ?>%" title="Sudah Diisi: <?php echo number_format($persen_i, 1); ?>%"></div>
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

    $data = $rekap_portal ?? [];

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
            $statusClass = 'rep-num-pill pill-valid';
            $cntTerkonfig++;
        } elseif ($hasDataYear) {
            $statusKey = 'ada_data';
            $statusLabel = 'Ada Data';
            $statusClass = 'rep-num-pill pill-data';
            $statusStyle = '';
            $cntAdaData++;
        } else {
            $statusKey = 'belum_ada';
            $statusLabel = 'Tidak Ada Data';
            $statusStyle = '';
            $statusClass = 'rep-num-pill pill-belum';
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
            <h6 class="fw-semibold mb-0" style="font-size: 0.86rem; color: #334155;">
                Daftar Sinkronisasi Portal Data
            </h6>
            <div class="mt-1" style="font-size: 0.74rem; color: #64748b;">
                <span id="cntPortalTerkonfig" class="fw-semibold" style="color: #047857;"><?= $cntTerkonfig; ?></span> Terkonfigurasi &middot;
                <span id="cntPortalAdaData" class="fw-semibold" style="color: #154679;"><?= $cntAdaData; ?></span> Ada Data &middot;
                <span id="cntPortalBelumAda" class="fw-semibold" style="color: #b91c1c;"><?= $cntBelumAda; ?></span> Tidak Ada Data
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

                <a id="btnExportPortal" href="<?php echo base_url(); ?>index.php/admin/export_excel_portal" target="_blank" class="btn-export-aksara">
                    <i class="bi bi-file-earmark-excel"></i> Export Excel
                </a>
            </div>
        </div>
    </div>

    <div class="table-responsive table-scroll-container flex-grow-1 bg-white rounded-3 border p-0" style="border-color: #e2e8f0 !important; height: 100%; min-height: 0; overflow-y: auto; overflow-x: hidden !important;">
        <table class="table table-hover align-items-center mb-0 table-sticky-header w-100" id="tblPortalSync" style="table-layout: fixed; width: 100%;">
            <thead>
                <tr>
                    <th class="valign-middle ps-3 text-start" style="width: 19%;">Satker</th>
                    <th class="valign-middle px-2 text-start" style="width: 31%;">Judul DDA</th>
                    <th class="valign-middle px-2 text-start" style="width: 28%;">Judul Portal</th>
                    <th class="valign-middle text-center px-1" style="width: 8%;">Tahun <?= esc($thDataStr); ?></th>
                    <th class="valign-middle text-center px-1" style="width: 14%;">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php
                if (empty($portalRows)) {
                    echo "<tr><td colspan='5' class='text-center py-5 text-secondary fw-medium opacity-75'>-- Belum Ada Data --</td></tr>";
                } else {
                    foreach ($portalRows as $b) {
                ?>
                        <tr class="hover:bg-gray-50 transition-colors portal-sync-row" data-opd="<?= esc($b->_uk_key, 'attr'); ?>" data-status="<?= esc($b->_status_key, 'attr'); ?>">
                            <td class="ps-3 pe-2" style="word-break: break-word; line-height: 1.4; font-weight: 500; color: #334155;">
                                <?php echo esc($b->satker); ?>
                            </td>
                            <td class="px-2" style="word-break: break-word; line-height: 1.4;">
                                <?php if (!empty($b->no_tabel)): ?>
                                    <span class="rep-num-pill pill-total me-1" style="font-size: 0.71rem; padding: 1px 6px;"><?php echo esc($b->no_tabel); ?></span>
                                <?php endif; ?>
                                <span style="font-weight: 500; color: #0f172a;"><?php echo esc($b->judul_dda); ?></span>
                            </td>
                            <td class="px-2" style="word-break: break-word; line-height: 1.4; color: #475569;">
                                <div class="d-flex align-items-start gap-1">
                                    <i class="bi bi-link-45deg flex-shrink-0" style="color: #154679;"></i>
                                    <span style="word-break: break-word;"><?php echo esc($b->judul_portal); ?></span>
                                </div>
                            </td>
                            <td class="text-center px-1">
                                <?php if ($b->_has_data_year): ?>
                                    <span class="rep-num-pill pill-valid"><?php echo esc($thDataStr); ?></span>
                                <?php else: ?>
                                    <span class="rep-num-pill pill-total">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center px-1">
                                <span class="<?php echo $b->_status_class; ?>" <?php echo $b->_status_style ? 'style="' . $b->_status_style . '"' : ''; ?>>
                                    <?php echo esc($b->_status_label); ?>
                                </span>
                                <div class="text-muted" style="font-size: 0.68rem; margin-top: 2px;">(<?php echo esc($thDataStr); ?>)</div>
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