<!-- Custom Styles for Dashboard -->
<style>
    .card-stat {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card-stat:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.12) !important;
    }

    .stat-icon {
        transition: transform 0.25s ease;
    }

    .card-stat:hover .stat-icon {
        transform: scale(1.06);
    }

    .card-stat h3,
    #leaderboardBody td {
        font-variant-numeric: tabular-nums;
    }

    .action-strip {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 16px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }
    .action-strip-label {
        font-size: 0.78rem;
        font-weight: 700;
        color: #475569;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-right: 4px;
    }
    .action-strip-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        color: #0d2c4d;
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        transition: background 0.15s ease, border-color 0.15s ease;
    }
    .action-strip-link:hover {
        background: #eff6ff;
        border-color: #154679;
        color: #154679;
    }
    .action-strip-link .count-num {
        font-variant-numeric: tabular-nums;
        color: #154679;
        font-weight: 800;
    }
</style>

<!-- Info Cards -->
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-5 g-3 mb-4">
    <?php
    $total_tabel = (isset($stat_total) && $stat_total > 0) ? $stat_total : ((isset($stat_diisi) ? $stat_diisi : 0) + (isset($stat_belum_diisi) ? $stat_belum_diisi : 0));
    $val_diisi = isset($stat_diisi) ? $stat_diisi : 0;
    $val_belum_diisi = isset($stat_belum_diisi) ? $stat_belum_diisi : 0;
    $val_sudah_acc = isset($stat_sudah_acc) ? $stat_sudah_acc : 0;
    $val_belum_diverifikasi = isset($stat_diisi_waiting) ? $stat_diisi_waiting : ($val_diisi - $val_sudah_acc);
    ?>
    <div class="col">
        <div class="card card-stat border-0 text-white p-3 h-100" style="background: linear-gradient(135deg, #154679 0%, #1e5b9e 100%); border-radius: 14px; box-shadow: 0 4px 12px rgba(21, 70, 121, 0.18);">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h3 class="fw-bold mb-1"><?php echo number_format($total_tabel); ?></h3>
                    <p class="small mb-0 opacity-75">Total Tabel DDA</p>
                </div>
                <div class="stat-icon rounded-circle d-flex align-items-center justify-content-center" style="width: 46px; height: 46px; background: rgba(255,255,255,0.16);">
                    <i class="bi bi-table" style="font-size: 1.25rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card card-stat border-0 text-white p-3 h-100" style="background: linear-gradient(135deg, #b91c3c 0%, #d94660 100%); border-radius: 14px; box-shadow: 0 4px 12px rgba(185, 28, 60, 0.18);">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h3 class="fw-bold mb-1"><?php echo number_format($val_belum_diisi); ?></h3>
                    <p class="small mb-0 opacity-75">Belum Diisi</p>
                </div>
                <div class="stat-icon rounded-circle d-flex align-items-center justify-content-center" style="width: 46px; height: 46px; background: rgba(255,255,255,0.16);">
                    <i class="bi bi-exclamation-triangle" style="font-size: 1.25rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card card-stat border-0 text-white p-3 h-100" style="background: linear-gradient(135deg, #1d5fa7 0%, #2b77c9 100%); border-radius: 14px; box-shadow: 0 4px 12px rgba(29, 95, 167, 0.18);">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h3 class="fw-bold mb-1"><?php echo number_format($val_diisi); ?></h3>
                    <p class="small mb-0 opacity-75">Sudah Diisi</p>
                </div>
                <div class="stat-icon rounded-circle d-flex align-items-center justify-content-center" style="width: 46px; height: 46px; background: rgba(255,255,255,0.16);">
                    <i class="bi bi-pencil-square" style="font-size: 1.25rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card card-stat border-0 text-white p-3 h-100" style="background: linear-gradient(135deg, #c26a0a 0%, #de861c 100%); border-radius: 14px; box-shadow: 0 4px 12px rgba(194, 106, 10, 0.18);">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h3 class="fw-bold mb-1"><?php echo number_format($val_belum_diverifikasi); ?></h3>
                    <p class="small mb-0 opacity-75">Belum Diverifikasi</p>
                </div>
                <div class="stat-icon rounded-circle d-flex align-items-center justify-content-center" style="width: 46px; height: 46px; background: rgba(255,255,255,0.16);">
                    <i class="bi bi-hourglass-split" style="font-size: 1.25rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card card-stat border-0 text-white p-3 h-100" style="background: linear-gradient(135deg, #047857 0%, #0d9468 100%); border-radius: 14px; box-shadow: 0 4px 12px rgba(4, 120, 87, 0.18);">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h3 class="fw-bold mb-1"><?php echo number_format($val_sudah_acc); ?></h3>
                    <p class="small mb-0 opacity-75">Sudah Diverifikasi</p>
                </div>
                <div class="stat-icon rounded-circle d-flex align-items-center justify-content-center" style="width: 46px; height: 46px; background: rgba(255,255,255,0.16);">
                    <i class="bi bi-check-circle" style="font-size: 1.25rem;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$actionItems = [];
$dashScope = $user_role_scope ?? '';
$pendingUsulan = (int)($pending_usulan_count ?? 0);
if (!empty($can_review_usulan) && $pendingUsulan > 0) {
    $actionItems[] = [
        'count' => $pendingUsulan,
        'label' => 'usulan tabel menunggu telaah',
        'url'   => base_url('admin/master_tabel_opd'),
        'icon'  => 'bi-file-earmark-plus',
    ];
}
if ($dashScope === 'lo' && $val_belum_diverifikasi > 0) {
    $actionItems[] = [
        'count' => $val_belum_diverifikasi,
        'label' => 'tabel instansi binaan menunggu pemeriksaan',
        'url'   => base_url('admin/dda'),
        'icon'  => 'bi-hourglass-split',
    ];
} elseif ($dashScope === 'walidata' && $val_belum_diisi > 0) {
    $actionItems[] = [
        'count' => $val_belum_diisi,
        'label' => 'tabel belum diisi',
        'url'   => base_url('admin/dda'),
        'icon'  => 'bi-exclamation-circle',
    ];
} elseif ($dashScope !== 'walidata' && $val_belum_diverifikasi > 0) {
    $actionItems[] = [
        'count' => $val_belum_diverifikasi,
        'label' => 'tabel menunggu verifikasi',
        'url'   => base_url('admin/dda'),
        'icon'  => 'bi-hourglass-split',
    ];
}
?>
<?php if (!empty($actionItems)): ?>
<div class="action-strip mb-4" aria-label="Perlu tindakan">
    <span class="action-strip-label"><i class="bi bi-bell" style="color: #154679;"></i> Perlu Tindakan:</span>
    <?php foreach ($actionItems as $act): ?>
        <a href="<?php echo esc($act['url'], 'attr'); ?>" class="action-strip-link">
            <i class="bi <?php echo esc($act['icon'], 'attr'); ?>" aria-hidden="true"></i>
            <span class="count-num"><?php echo number_format($act['count']); ?></span>
            <span><?php echo esc($act['label']); ?></span>
            <i class="bi bi-arrow-right" style="font-size: 0.72rem; opacity: 0.7;"></i>
        </a>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Chart Row 1: Pie Charts -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-pie-chart me-2 text-primary"></i>Persentase Pengisian Data</h6>
            </div>
            <div class="card-body">
                <div id="container_pengisian" style="width: 100%; height: 350px;"></div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-pie-chart me-2 text-success"></i>Persentase Verifikasi Data</h6>
            </div>
            <div class="card-body">
                <div id="container_acc" style="width: 100%; height: 350px;"></div>
            </div>
        </div>
    </div>
</div>

<?php if (!isset($user_role_scope) || $user_role_scope !== 'walidata'): ?>
<!-- Section: Progres per Tim Kerja -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-people me-2 text-primary"></i>Progres per Tim Kerja</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th width="25%">Tim Kerja</th>
                                <th width="20%">Progres</th>
                                <th width="12%" class="text-center">Belum Diisi</th>
                                <th width="12%" class="text-center">Belum Diverifikasi</th>
                                <th width="12%" class="text-center">Diverifikasi</th>
                                <th width="12%" class="text-center">Total</th>
                            </tr>
                        </thead>
                        <tbody id="timTableBody">
                            <!-- Data akan diisi via JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Leaderboard OPD -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom py-3">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-graph-up-arrow me-2 text-primary"></i>
                        <?php if (isset($user_role_scope) && $user_role_scope === 'walidata'): ?>
                            Progres Data OPD (<?= esc($scope_label ?? 'Walidata'); ?>)
                        <?php elseif (isset($user_role_scope) && $user_role_scope === 'lo'): ?>
                            Progres OPD Binaan (<?= esc($scope_label ?? 'Tim LO'); ?>)
                        <?php else: ?>
                            Progres per Instansi
                        <?php endif; ?>
                    </h6>
                    <?php if (!isset($user_role_scope) || $user_role_scope !== 'walidata'): ?>
                    <div class="d-flex gap-2">
                            <div class="input-group input-group-sm flex-nowrap" style="width: 220px; height: 34px;">
                                <span class="input-group-text bg-light border-0 text-muted px-2.5" style="border-radius: 8px 0 0 8px; font-size: var(--fs-sm);"><i class="bi bi-search"></i></span>
                                <input type="text" class="form-control bg-light border-0 ps-0 pe-2" id="searchOPD" placeholder="Cari instansi..." autocomplete="off" style="border-radius: 0 8px 8px 0; font-size: var(--fs-sm); height: 34px;">
                            </div>
                            <input type="hidden" id="sortOPD" value="name-asc">
                            <div class="dropdown">
                                <button class="btn btn-sm bg-white border fw-semibold d-inline-flex align-items-center gap-2 mb-0 shadow-xs dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="height: 31px; border-radius: 8px; font-size: var(--fs-sm); border-color: #cbd5e1 !important; color: #154679 !important;">
                                    <i class="bi bi-sort-alpha-down" style="color: #154679;"></i>
                                    <span id="sortOPDLabel">Nama A-Z</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end p-2 border shadow-lg" id="sortOPDMenu" style="border-radius: 0.85rem; border-color: #e2e8f0 !important; min-width: 195px;">
                                    <li><button type="button" class="dropdown-item d-flex align-items-center justify-content-between rounded-2 py-2 px-2 sort-opd-opt" data-val="name-asc" data-label="Nama A-Z" style="font-size: var(--fs-sm); background-color: #eef4fb; color: #154679; font-weight: 700;"><span>Nama A-Z</span><i class="bi bi-check-lg" style="color: #154679;"></i></button></li>
                                    <li><button type="button" class="dropdown-item d-flex align-items-center justify-content-between rounded-2 py-2 px-2 sort-opd-opt" data-val="name-desc" data-label="Nama Z-A" style="font-size: var(--fs-sm); color: #334155; font-weight: 600;"><span>Nama Z-A</span></button></li>
                                    <li><button type="button" class="dropdown-item d-flex align-items-center justify-content-between rounded-2 py-2 px-2 sort-opd-opt" data-val="progress-desc" data-label="Progres Tertinggi" style="font-size: var(--fs-sm); color: #334155; font-weight: 600;"><span>Progres Tertinggi</span></button></li>
                                    <li><button type="button" class="dropdown-item d-flex align-items-center justify-content-between rounded-2 py-2 px-2 sort-opd-opt" data-val="progress-asc" data-label="Progres Terendah" style="font-size: var(--fs-sm); color: #334155; font-weight: 600;"><span>Progres Terendah</span></button></li>
                                </ul>
                            </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th width="25%">Instansi</th>
                                <th width="20%">Progres</th>
                                <th width="12%" class="text-center">Belum Diisi</th>
                                <th width="12%" class="text-center">Belum Diverifikasi</th>
                                <th width="12%" class="text-center">Diverifikasi</th>
                                <th width="12%" class="text-center">Total</th>
                            </tr>
                        </thead>
                        <tbody id="leaderboardBody">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- JAVASCRIPT -->
<script>
    document.addEventListener("DOMContentLoaded", function(event) {

        // --- DATA VARIABLES ---
        var valDiisi = <?php echo (isset($stat_diisi) && $stat_diisi != '') ? $stat_diisi : 0; ?>;
        var valBelumDiisi = <?php echo (isset($stat_belum_diisi) && $stat_belum_diisi != '') ? $stat_belum_diisi : 0; ?>;
        var valSudahAcc = <?php echo (isset($stat_sudah_acc) && $stat_sudah_acc != '') ? $stat_sudah_acc : 0; ?>;
        var valBelumAcc = <?php echo (isset($stat_belum_acc) && $stat_belum_acc != '') ? $stat_belum_acc : 0; ?>;
        var valBelumDiverifikasi = <?php echo (isset($stat_diisi_waiting) && $stat_diisi_waiting != '') ? $stat_diisi_waiting : ((isset($stat_diisi) ? $stat_diisi : 0) - (isset($stat_sudah_acc) ? $stat_sudah_acc : 0)); ?>;

        var listOpd = <?php echo (isset($grafik_opd_nama) && $grafik_opd_nama != '') ? $grafik_opd_nama : '[]'; ?>;
        var dOpdAcc = <?php echo (isset($grafik_opd_acc) && $grafik_opd_acc != '') ? $grafik_opd_acc : '[]'; ?>;
        var dOpdWait = <?php echo (isset($grafik_opd_menunggu) && $grafik_opd_menunggu != '') ? $grafik_opd_menunggu : '[]'; ?>;
        var dOpdBelum = <?php echo (isset($grafik_opd_belum) && $grafik_opd_belum != '') ? $grafik_opd_belum : '[]'; ?>;

        var listTim = <?php echo (isset($grafik_tim_nama) && $grafik_tim_nama != '') ? $grafik_tim_nama : '[]'; ?>;
        var dTimAcc = <?php echo (isset($grafik_tim_acc) && $grafik_tim_acc != '') ? $grafik_tim_acc : '[]'; ?>;
        var dTimWait = <?php echo (isset($grafik_tim_menunggu) && $grafik_tim_menunggu != '') ? $grafik_tim_menunggu : '[]'; ?>;
        var dTimBelum = <?php echo (isset($grafik_tim_belum) && $grafik_tim_belum != '') ? $grafik_tim_belum : '[]'; ?>;

        function escapeHtml(str) {
            return String(str == null ? '' : str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function renderPieChart(containerId, colors, seriesData) {
            Highcharts.chart(containerId, {
                chart: {
                    type: 'pie',
                    backgroundColor: 'transparent',
                    style: { fontFamily: "'Public Sans', sans-serif" },
                    marginTop: 0,
                    spacingTop: 0
                },
                title: { text: null },
                tooltip: { pointFormat: '<b>{point.y}</b> Tabel ({point.percentage:.1f}%)' },
                plotOptions: {
                    pie: {
                        size: '68%',
                        center: ['50%', '46%'],
                        innerSize: '55%',
                        allowPointSelect: true,
                        cursor: 'pointer',
                        dataLabels: {
                            enabled: true,
                            format: '{point.name}: {point.percentage:.1f}%',
                            distance: 12,
                            style: { fontWeight: '500', fontSize: '11px', color: '#64748b', textOutline: 'none' }
                        },
                        showInLegend: true,
                        borderWidth: 2,
                        borderColor: '#fff'
                    }
                },
                legend: {
                    itemStyle: { fontSize: '11px', fontWeight: '500', color: '#64748b' },
                    align: 'center',
                    verticalAlign: 'bottom',
                    layout: 'horizontal'
                },
                colors: colors,
                series: [{ name: 'Status', colorByPoint: true, data: seriesData }],
                exporting: { enabled: false },
                credits: { enabled: false }
            });
        }

        // --- 1. PIE CHART: Pengisian ---
        renderPieChart('container_pengisian', ['#1d5fa7', '#c8374b'], [
            { name: 'Sudah Diisi', y: valDiisi, color: '#1d5fa7' },
            { name: 'Belum Diisi', y: valBelumDiisi, color: '#c8374b' }
        ]);

        // --- 2. PIE CHART: Pemeriksaan ---
        renderPieChart('container_acc', ['#059669', '#d97706'], [
            { name: 'Sudah Diverifikasi', y: valSudahAcc, color: '#059669' },
            { name: 'Belum Diverifikasi', y: valBelumDiverifikasi, color: '#d97706' }
        ]);

        // --- 3. TABEL: Progres Tim Kerja ---
        function renderStatBadge(type, val) {
            var num = Number(val) || 0;
            if (num === 0 && type !== 'total') {
                return '<span style="color: #94a3b8; font-size: var(--fs-xs, 0.75rem); font-weight: 500; font-variant-numeric: tabular-nums;">0</span>';
            }
            var tintMap = {
                belum: { bg: 'rgba(185, 28, 60, 0.08)', fg: '#9f1239' },
                wait:  { bg: 'rgba(194, 106, 10, 0.09)', fg: '#9a3412' },
                acc:   { bg: 'rgba(4, 120, 87, 0.08)', fg: '#065f46' },
                total: { bg: 'rgba(21, 70, 121, 0.08)', fg: '#154679' }
            };
            var t = tintMap[type] || tintMap.total;
            return '<span style="display: inline-block; min-width: 32px; padding: 2px 8px; border-radius: 6px; background: ' + t.bg + '; color: ' + t.fg + '; font-size: var(--fs-xs, 0.75rem); font-weight: 600; font-variant-numeric: tabular-nums;">' + num + '</span>';
        }

        function renderTimTable() {
            var tbody = document.getElementById('timTableBody');
            if (!tbody) return;
            var html = '';
            if (listTim.length === 0) {
                html = '<tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada data tim</td></tr>';
            } else {
                for (var i = 0; i < listTim.length; i++) {
                    var acc = dTimAcc[i] || 0;
                    var wait = dTimWait[i] || 0;
                    var belum = dTimBelum[i] || 0;
                    var total = acc + wait + belum;
                    var progress = total > 0 ? Math.round(((acc + wait) / total) * 100) : 0;

                    var accPct = total > 0 ? ((acc / total) * 100).toFixed(1) : 0;
                    var waitPct = total > 0 ? ((wait / total) * 100).toFixed(1) : 0;
                    var belumPct = total > 0 ? ((belum / total) * 100).toFixed(1) : 0;

                    html += '<tr>';
                    html += '<td class="text-center">' + (i + 1) + '</td>';
                    html += '<td class="fw-medium">' + escapeHtml(listTim[i]) + '</td>';
                    html += '<td>';
                    html += '<div class="progress" style="height: 10px; border-radius: 5px;" data-bs-toggle="tooltip" title="Sudah Diverifikasi: ' + accPct + '% | Belum Diverifikasi: ' + waitPct + '% | Belum Diisi: ' + belumPct + '%">';
                    html += '<div class="progress-bar" style="width: ' + accPct + '%; background: #059669;"></div>';
                    html += '<div class="progress-bar" style="width: ' + waitPct + '%; background: #d97706;"></div>';
                    html += '<div class="progress-bar" style="width: ' + belumPct + '%; background: #c8374b;"></div>';
                    html += '</div>';
                    html += '<small class="text-muted">' + progress + '% terisi</small>';
                    html += '</td>';
                    html += '<td class="text-center">' + renderStatBadge('belum', belum) + '</td>';
                    html += '<td class="text-center">' + renderStatBadge('wait', wait) + '</td>';
                    html += '<td class="text-center">' + renderStatBadge('acc', acc) + '</td>';
                    html += '<td class="text-center">' + renderStatBadge('total', total) + '</td>';
                    html += '</tr>';
                }
            }
            tbody.innerHTML = html;
            // Tooltip init will follow in renderLeaderboard (global init)
        }

        renderTimTable();


        // --- 5. LEADERBOARD ---
        var leaderboardData = [];
        for (var i = 0; i < listOpd.length; i++) {
            var acc = dOpdAcc[i] || 0;
            var wait = dOpdWait[i] || 0;
            var belum = dOpdBelum[i] || 0;
            var total = acc + wait + belum;
            var progress = total > 0 ? Math.round(((acc + wait) / total) * 100) : 0;
            leaderboardData.push({
                name: listOpd[i],
                acc: acc,
                wait: wait,
                belum: belum,
                total: total,
                progress: progress
            });
        }

        function renderLeaderboard(data) {
            var tbody = document.getElementById('leaderboardBody');
            if (!tbody) return;
            var html = '';
            if (data.length === 0) {
                html = '<tr><td colspan="7" class="text-center py-4 text-muted">' +
                    '<i class="bi bi-search me-1"></i> Instansi tidak ditemukan.' +
                    (document.getElementById('searchOPD') ? ' <button type="button" class="btn btn-link btn-sm p-0 ms-1 align-baseline fw-semibold" id="btnResetSearchOPD" style="color: #154679;">Reset</button>' : '') +
                    '</td></tr>';
            } else {
                data.forEach(function(item, idx) {
                    var accPct = item.total > 0 ? ((item.acc / item.total) * 100).toFixed(1) : 0;
                    var waitPct = item.total > 0 ? ((item.wait / item.total) * 100).toFixed(1) : 0;
                    var belumPct = item.total > 0 ? ((item.belum / item.total) * 100).toFixed(1) : 0;
                    html += '<tr>';
                    html += '<td class="text-center">' + (idx + 1) + '</td>';
                    html += '<td class="fw-medium text-uppercase">' + escapeHtml(item.name) + '</td>';
                    html += '<td>';
                    html += '<div class="progress" style="height: 10px; border-radius: 5px;" data-bs-toggle="tooltip" title="Sudah Diverifikasi: ' + accPct + '% | Belum Diverifikasi: ' + waitPct + '% | Belum Diisi: ' + belumPct + '%">';
                    html += '<div class="progress-bar" style="width: ' + accPct + '%; background: #059669;"></div>';
                    html += '<div class="progress-bar" style="width: ' + waitPct + '%; background: #d97706;"></div>';
                    html += '<div class="progress-bar" style="width: ' + belumPct + '%; background: #c8374b;"></div>';
                    html += '</div>';
                    html += '<small class="text-muted">' + item.progress + '% terisi</small>';
                    html += '</td>';
                    html += '<td class="text-center">' + renderStatBadge('belum', item.belum) + '</td>';
                    html += '<td class="text-center">' + renderStatBadge('wait', item.wait) + '</td>';
                    html += '<td class="text-center">' + renderStatBadge('acc', item.acc) + '</td>';
                    html += '<td class="text-center">' + renderStatBadge('total', item.total) + '</td>';
                    html += '</tr>';
                });
            }
            tbody.innerHTML = html;
            var resetBtn = document.getElementById('btnResetSearchOPD');
            if (resetBtn && searchInput) {
                resetBtn.addEventListener('click', function() {
                    searchInput.value = '';
                    filterAndSort();
                    searchInput.focus();
                });
            }
            // Initialize tooltips
            var tooltipList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipList.map(function(el) {
                return new bootstrap.Tooltip(el);
            });
        }

        // Search & Sort
        var searchInput = document.getElementById('searchOPD');
        var sortSelect = document.getElementById('sortOPD');
        var opdSearchTimer = null;

        renderLeaderboard(leaderboardData);

        function filterAndSort() {
            var keyword = searchInput ? searchInput.value.toLowerCase().trim() : '';
            var sortVal = sortSelect ? sortSelect.value : 'name-asc';
            var filtered = leaderboardData.filter(function(item) {
                return item.name.toLowerCase().indexOf(keyword) > -1;
            });
            filtered.sort(function(a, b) {
                if (sortVal === 'name-asc') return a.name.localeCompare(b.name);
                if (sortVal === 'name-desc') return b.name.localeCompare(a.name);
                if (sortVal === 'progress-desc') return b.progress - a.progress;
                if (sortVal === 'progress-asc') return a.progress - b.progress;
                return 0;
            });
            renderLeaderboard(filtered);
        }

        if (searchInput) searchInput.addEventListener('input', function() {
            clearTimeout(opdSearchTimer);
            opdSearchTimer = setTimeout(filterAndSort, 150);
        });
        document.querySelectorAll('.sort-opd-opt').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var val = btn.getAttribute('data-val') || 'name-asc';
                var label = btn.getAttribute('data-label') || 'Nama A-Z';
                if (sortSelect) sortSelect.value = val;
                var lblEl = document.getElementById('sortOPDLabel');
                if (lblEl) lblEl.textContent = label;
                document.querySelectorAll('.sort-opd-opt').forEach(function (other) {
                    var isAct = (other === btn);
                    other.style.backgroundColor = isAct ? '#eef4fb' : '';
                    other.style.color = isAct ? '#154679' : '#334155';
                    other.style.fontWeight = isAct ? '700' : '600';
                    var oldChk = other.querySelector('.bi-check-lg');
                    if (oldChk) oldChk.remove();
                    if (isAct) {
                        var chk = document.createElement('i');
                        chk.className = 'bi bi-check-lg';
                        chk.style.color = '#154679';
                        other.appendChild(chk);
                    }
                });
                filterAndSort();
            });
        });
    });
</script>