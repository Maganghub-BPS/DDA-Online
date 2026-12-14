<?php
$logs         = $logs ?? [];
$kpi          = $kpi ?? ['today' => 0, 'auth' => 0, 'dda' => 0, 'failed' => 0];
$filters      = $filters ?? ['q' => '', 'modul' => 'all', 'status' => 'all', 'date_from' => '', 'date_to' => ''];
$pagination   = $pagination ?? ['page' => 1, 'per_page' => 25, 'total' => 0, 'total_pages' => 1];
$isSuperAdmin = !empty($is_superadmin);

$modulLabels = \App\Libraries\ActivityLogService::MODUL_LABELS;
$modulBadgeClasses = [
    'auth'     => 'log-badge-auth',
    'dda'      => 'log-badge-dda',
    'user'     => 'log-badge-user',
    'master'   => 'log-badge-master',
    'matching' => 'log-badge-matching',
];

$cleanParams = static function (array $params): array {
    $out = [];
    foreach ($params as $k => $v) {
        if ($v !== '' && $v !== null && $v !== 'all') {
            $out[$k] = $v;
        }
    }
    return $out;
};

$activeFilterParams = $cleanParams($filters);
$hasActiveFilter    = !empty($activeFilterParams);

$buildUrl = static function (array $overrides = []) use ($filters, $cleanParams): string {
    $params = $cleanParams(array_merge($filters, $overrides));
    return base_url('admin/log_aktivitas') . (!empty($params) ? ('?' . http_build_query($params)) : '');
};

$exportUrl = base_url('admin/log_aktivitas/export') . (!empty($activeFilterParams) ? ('?' . http_build_query($activeFilterParams)) : '');

$curPage    = (int)$pagination['page'];
$perPage    = (int)$pagination['per_page'];
$totalRows  = (int)$pagination['total'];
$totalPages = max(1, (int)$pagination['total_pages']);
$startRow   = $totalRows > 0 ? (($curPage - 1) * $perPage + 1) : 0;
$endRow     = min($totalRows, $curPage * $perPage);
?>

<style>
    .log-border { border-color: #e2e8f0 !important; }

    .log-modul-meta {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.72rem;
        font-weight: 400;
        color: #64748b;
        margin-top: 0.14rem;
    }
    .log-modul-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        flex-shrink: 0;
    }
    .log-badge-auth     .log-modul-dot { background: #154679; }
    .log-badge-dda      .log-modul-dot { background: #047857; }
    .log-badge-user     .log-modul-dot { background: #475569; }
    .log-badge-master   .log-modul-dot { background: #64748b; }
    .log-badge-matching .log-modul-dot { background: #b45309; }

    .log-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.2rem 0.65rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 500;
        border: 1px solid transparent;
        white-space: nowrap;
    }
    .log-status-dot { width: 5px; height: 5px; border-radius: 50%; }
    .log-status-success { background: #ecfdf5; color: #047857; border-color: #a7f3d0; }
    .log-status-success .log-status-dot { background: #047857; }
    .log-status-warning { background: #fffbeb; color: #b45309; border-color: #fde68a; }
    .log-status-warning .log-status-dot { background: #b45309; }
    .log-status-failed  { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
    .log-status-failed  .log-status-dot { background: #b91c1c; }

    .log-btn-export {
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 500;
        background: #ffffff;
        color: #334155;
        border: 1px solid #e2e8f0;
    }
    .log-btn-export:hover { background: #eef4fb; border-color: #c9dcf0; color: #154679; }
    .log-btn-cleanup {
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 500;
        background: #ffffff;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }
    .log-btn-cleanup:hover { background: #fef2f2; color: #991b1b; border-color: #fca5a5; }
    .log-btn-detail {
        font-size: 0.74rem;
        font-weight: 500;
        border-radius: 7px;
        background: #ffffff;
        color: #334155;
        border: 1px solid #e2e8f0;
    }
    .log-btn-detail:hover { background: #eef4fb; border-color: #c9dcf0; color: #154679; }

    .log-filter-control {
        height: 36px;
        border-radius: 0.55rem !important;
        border: 1px solid #cbd5e1 !important;
        font-size: 0.8rem !important;
        box-shadow: none !important;
    }
    .log-filter-control:focus {
        border-color: #154679 !important;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.1) !important;
    }
    .log-dropdown-btn {
        height: 36px;
        border-radius: 0.55rem !important;
        border: 1px solid #cbd5e1 !important;
        background: #ffffff;
        color: #334155;
        font-size: 0.8rem;
        font-weight: 500;
        padding: 0 0.75rem;
        transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
    }
    .log-dropdown-btn:hover,
    .log-dropdown-btn:focus {
        border-color: #154679 !important;
        background: #ffffff;
        color: #154679;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.08) !important;
    }
    .log-dropdown-btn.is-filtered {
        background: #eef4fb;
        border-color: #c9dcf0 !important;
        color: #154679;
        font-weight: 600;
    }
    .log-dropdown-menu {
        border-radius: 0.85rem !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12) !important;
        padding: 6px !important;
    }
    .log-dropdown-item {
        border-radius: 0.5rem !important;
        font-size: 0.8rem !important;
        padding: 0.48rem 0.7rem !important;
        font-weight: 500 !important;
        color: #334155 !important;
        display: flex !important;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
    }
    .log-dropdown-item:hover {
        background-color: #f1f5f9 !important;
        color: #154679 !important;
    }
    .log-dropdown-item.is-active {
        background-color: #eef4fb !important;
        color: #154679 !important;
        font-weight: 600 !important;
    }
    .log-date-range {
        height: 36px;
        border-radius: 0.55rem;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        padding: 0 0.55rem;
        display: flex;
        align-items: center;
        gap: 0.35rem;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .log-date-range:focus-within {
        border-color: #154679;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.1);
    }
    .log-date-range.is-filtered {
        border-color: #93b7db;
        background: #f8fbff;
    }
    .log-date-input {
        border: 0;
        outline: none;
        background: transparent;
        font-size: 0.77rem;
        font-weight: 600;
        color: #1e293b;
        accent-color: #154679;
        color-scheme: light;
        width: 100%;
        min-width: 0;
        padding: 0;
    }
    .log-date-input::-webkit-calendar-picker-indicator {
        cursor: pointer;
        opacity: 0.65;
        filter: invert(22%) sepia(56%) saturate(1350%) hue-rotate(192deg) brightness(92%) contrast(92%);
    }
    .log-date-input::-webkit-calendar-picker-indicator:hover {
        opacity: 1;
    }
    .log-table thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #64748b;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 0.7rem 0.9rem;
        white-space: nowrap;
    }
    .log-table tbody td {
        padding: 0.72rem 0.9rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.82rem;
    }
    .log-table tbody tr:hover { background-color: #f8fafc; }
    .log-pagination .page-link {
        padding: 0.2rem 0.52rem;
        font-size: 0.73rem;
        line-height: 1.35;
    }
</style>

<!-- Main Card: Riwayat Aktivitas -->
<div class="card border-0 shadow-sm bg-white" id="mainLogAktivitasCard" style="border-radius: 1rem; height: calc(100vh - 94px); min-height: 440px; display: flex; flex-direction: column; overflow: hidden;">
    <div class="card-header bg-white border-bottom log-border py-2 px-3 flex-shrink-0">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <h5 class="mb-0 fw-semibold text-dark" style="font-size: 0.95rem;">Riwayat Aktivitas</h5>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="<?php echo esc($exportUrl, 'attr'); ?>" class="btn btn-sm px-3 py-2 mb-0 d-inline-flex align-items-center gap-2 shadow-none log-btn-export">
                    <i class="bi bi-download"></i> Export CSV
                </a>
                <?php if ($isSuperAdmin): ?>
                    <button type="button" class="btn btn-sm px-3 py-2 mb-0 d-inline-flex align-items-center gap-2 shadow-none log-btn-cleanup" data-bs-toggle="modal" data-bs-target="#modalCleanupLog">
                        <i class="bi bi-trash3"></i> Bersihkan Log Lama
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="px-3 py-2 border-bottom log-border flex-shrink-0" style="background: #f8fafc;">
        <?php
        $curModulLabel  = $filters['modul'] === 'all' ? 'Semua Modul' : ($modulLabels[$filters['modul']] ?? 'Semua Modul');
        $statusMap      = ['all' => 'Semua Status', 'success' => 'Berhasil', 'warning' => 'Peringatan', 'failed' => 'Gagal / Ditolak'];
        $curStatusLabel = $statusMap[$filters['status']] ?? 'Semua Status';
        $hasDateFilter  = ($filters['date_from'] !== '' || $filters['date_to'] !== '');
        ?>
        <form id="formFilterLog" method="GET" action="<?php echo base_url('admin/log_aktivitas'); ?>" class="row g-2 align-items-center">
            <div class="col-12 col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-secondary" style="border-radius: 0.55rem 0 0 0.55rem; border-color: #cbd5e1; height: 36px;">
                        <i class="bi bi-search" style="font-size: 0.8rem;"></i>
                    </span>
                    <input type="text" name="q" value="<?php echo esc($filters['q'], 'attr'); ?>" class="form-control border-start-0 ps-1 log-filter-control" style="border-radius: 0 0.55rem 0.55rem 0 !important;" placeholder="Cari user, deskripsi, atau IP...">
                </div>
            </div>
            <div class="col-6 col-md-2">
                <input type="hidden" name="modul" id="filterModulInput" value="<?php echo esc($filters['modul'], 'attr'); ?>">
                <div class="dropdown">
                    <button class="btn btn-sm log-dropdown-btn w-100 d-inline-flex align-items-center justify-content-between gap-1 mb-0 shadow-none dropdown-toggle <?php echo ($filters['modul'] !== 'all') ? 'is-filtered' : ''; ?>" type="button" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false">
                        <span class="text-truncate"><i class="bi bi-layers me-1 <?php echo ($filters['modul'] !== 'all') ? '' : 'text-muted'; ?>"></i><?php echo esc($curModulLabel); ?></span>
                    </button>
                    <ul class="dropdown-menu log-dropdown-menu" style="min-width: 210px;">
                        <li>
                            <button type="button" class="dropdown-item log-dropdown-item <?php echo ($filters['modul'] === 'all') ? 'is-active' : ''; ?>" onclick="document.getElementById('filterModulInput').value='all'; document.getElementById('formFilterLog').submit();">
                                <span>Semua Modul</span>
                                <?php if ($filters['modul'] === 'all'): ?><i class="bi bi-check-lg" style="color: #154679;"></i><?php endif; ?>
                            </button>
                        </li>
                        <?php foreach ($modulLabels as $mKey => $mLabel): $isActM = ($filters['modul'] === $mKey); ?>
                            <li>
                                <button type="button" class="dropdown-item log-dropdown-item <?php echo $isActM ? 'is-active' : ''; ?>" onclick="document.getElementById('filterModulInput').value='<?php echo esc($mKey, 'js'); ?>'; document.getElementById('formFilterLog').submit();">
                                    <span><?php echo esc($mLabel); ?></span>
                                    <?php if ($isActM): ?><i class="bi bi-check-lg" style="color: #154679;"></i><?php endif; ?>
                                </button>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <input type="hidden" name="status" id="filterStatusInput" value="<?php echo esc($filters['status'], 'attr'); ?>">
                <div class="dropdown">
                    <button class="btn btn-sm log-dropdown-btn w-100 d-inline-flex align-items-center justify-content-between gap-1 mb-0 shadow-none dropdown-toggle <?php echo ($filters['status'] !== 'all') ? 'is-filtered' : ''; ?>" type="button" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false">
                        <span class="text-truncate"><i class="bi bi-funnel me-1 <?php echo ($filters['status'] !== 'all') ? '' : 'text-muted'; ?>"></i><?php echo esc($curStatusLabel); ?></span>
                    </button>
                    <ul class="dropdown-menu log-dropdown-menu" style="min-width: 195px;">
                        <?php foreach ($statusMap as $sKey => $sLabel): $isActS = ($filters['status'] === $sKey); ?>
                            <li>
                                <button type="button" class="dropdown-item log-dropdown-item <?php echo $isActS ? 'is-active' : ''; ?>" onclick="document.getElementById('filterStatusInput').value='<?php echo esc($sKey, 'js'); ?>'; document.getElementById('formFilterLog').submit();">
                                    <span><?php echo esc($sLabel); ?></span>
                                    <?php if ($isActS): ?><i class="bi bi-check-lg" style="color: #154679;"></i><?php endif; ?>
                                </button>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="log-date-range <?php echo $hasDateFilter ? 'is-filtered' : ''; ?>">
                    <i class="bi bi-calendar3 flex-shrink-0" style="color: #154679; font-size: 0.8rem;"></i>
                    <input type="date" name="date_from" value="<?php echo esc($filters['date_from'], 'attr'); ?>" class="log-date-input" title="Dari tanggal" onchange="this.form.submit()">
                    <span class="text-secondary flex-shrink-0" style="font-size: 0.72rem;">&rarr;</span>
                    <input type="date" name="date_to" value="<?php echo esc($filters['date_to'], 'attr'); ?>" class="log-date-input" title="Sampai tanggal" onchange="this.form.submit()">
                </div>
            </div>
            <div class="col-12 col-md-1 d-flex gap-1 justify-content-md-end">
                <button type="submit" class="btn btn-sm text-white fw-bold px-3 shadow-none" style="height: 36px; border-radius: 0.55rem; background: #154679; font-size: 0.78rem;" title="Cari">
                    <i class="bi bi-search"></i>
                </button>
                <?php if ($hasActiveFilter): ?>
                    <a href="<?php echo base_url('admin/log_aktivitas'); ?>" class="btn btn-sm btn-white border text-secondary d-inline-flex align-items-center justify-content-center shadow-none" style="height: 36px; width: 36px; border-radius: 0.55rem; border-color: #cbd5e1 !important;" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="table-responsive table-scroll-container flex-grow-1" style="min-height: 0; overflow-y: auto; overflow-x: auto;">
        <table class="table log-table table-sticky-header mb-0">
            <thead>
                <tr>
                    <th style="width: 125px;">Waktu</th>
                    <th style="width: 210px;">Pengguna</th>
                    <th style="width: 155px;">Aksi &amp; Modul</th>
                    <th>Deskripsi Aktivitas</th>
                    <th class="text-center" style="width: 112px;">Status</th>
                    <th class="text-center" style="width: 82px;">Detail</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($logs)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-secondary">
                            <i class="bi bi-inbox fs-3 d-block mb-2 opacity-50"></i>
                            Belum ada log aktivitas yang sesuai dengan filter.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($logs as $row):
                        $rowNama     = trim((string)($row->nama ?? ''));
                        $rowUser     = trim((string)($row->username ?? ''));
                        $displayNama = $rowNama !== '' ? $rowNama : ($rowUser !== '' ? $rowUser : 'Sistem');

                        $modKey   = strtolower((string)($row->modul ?? ''));
                        $modLabel = $modulLabels[$modKey] ?? ucfirst($modKey);
                        $modClass = $modulBadgeClasses[$modKey] ?? 'log-badge-user';

                        $stKey   = strtolower((string)($row->status ?? 'success'));
                        $stLabel = $stKey === 'failed' ? 'Gagal' : ($stKey === 'warning' ? 'Peringatan' : 'Berhasil');
                        $stClass = $stKey === 'failed' ? 'log-status-failed' : ($stKey === 'warning' ? 'log-status-warning' : 'log-status-success');

                        $ts            = strtotime((string)($row->created_at ?? ''));
                        $datePart      = $ts ? date('d M Y', $ts) : (string)($row->created_at ?? '-');
                        $timePart      = $ts ? date('H:i:s', $ts) : '';
                        $timeFormatted = $ts ? date('d M Y, H:i:s', $ts) : (string)($row->created_at ?? '-');

                        $instansiLabel = !empty($row->nama_instansi)
                            ? (string)$row->nama_instansi
                            : ((string)($row->id_unitkerja ?? '') === 'bps' ? 'BPS Provinsi Jawa Tengah' : ((string)($row->id_unitkerja ?? '') ?: '-'));

                        $detailPayload = [
                            'time'     => $timeFormatted,
                            'user'     => $displayNama . ($rowUser !== '' ? ' (@' . $rowUser . ')' : ''),
                            'role'     => ((string)($row->role ?? '') ?: '-') . ' • ' . $instansiLabel,
                            'modul'    => $modLabel . ' — ' . (string)($row->aksi ?? ''),
                            'status'   => $stLabel,
                            'ip'       => (string)($row->ip_address ?? '-'),
                            'ua'       => (string)($row->user_agent ?? '-'),
                            'desc'     => (string)($row->deskripsi ?? ''),
                            'metadata' => !empty($row->metadata) ? json_decode((string)$row->metadata, true) : null,
                        ];
                    ?>
                    <tr>
                        <td class="text-nowrap" style="font-variant-numeric: tabular-nums;">
                            <div class="text-dark fw-medium"><?php echo esc($datePart); ?></div>
                            <?php if ($timePart !== ''): ?>
                                <div class="text-secondary" style="font-size: 0.72rem;"><?php echo esc($timePart); ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="text-dark fw-medium text-truncate" style="max-width: 195px;" title="<?php echo esc($displayNama, 'attr'); ?>">
                                <?php echo esc($displayNama); ?>
                            </div>
                            <div class="text-secondary" style="font-size: 0.72rem;">
                                <?php echo $rowUser !== '' ? ('@' . esc($rowUser)) : ''; ?>
                                <?php if (!empty($row->role)): ?>
                                    <span class="ms-1 text-uppercase fw-medium" style="color: #64748b; font-size: 0.67rem;">· <?php echo esc((string)$row->role); ?></span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <div class="text-dark fw-medium"><?php echo esc((string)($row->aksi ?? '-')); ?></div>
                            <div class="log-modul-meta <?php echo esc($modClass, 'attr'); ?>">
                                <span class="log-modul-dot"></span>
                                <span><?php echo esc($modLabel); ?></span>
                            </div>
                        </td>
                        <td style="color: #334155; line-height: 1.45;">
                            <?php echo esc((string)($row->deskripsi ?? '-')); ?>
                        </td>
                        <td class="text-center">
                            <span class="log-status-pill <?php echo esc($stClass, 'attr'); ?>">
                                <span class="log-status-dot"></span><?php echo esc($stLabel); ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <button type="button"
                                    class="btn btn-sm px-2 py-1 mb-0 shadow-none log-btn-detail btn-log-detail"
                                    data-log="<?php echo esc(json_encode($detailPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'attr'); ?>">
                                Detail
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination Footer -->
    <div class="card-footer bg-white border-top log-border px-3 py-2 d-flex flex-wrap align-items-center justify-content-between gap-2 flex-shrink-0" style="font-size: 0.74rem;">
        <div class="text-secondary">
            Menampilkan <strong><?php echo number_format($startRow); ?>–<?php echo number_format($endRow); ?></strong> dari <strong><?php echo number_format($totalRows); ?></strong> aktivitas
        </div>
        <?php if ($totalPages > 1): ?>
            <nav aria-label="Pagination Log Aktivitas">
                <ul class="pagination pagination-sm log-pagination mb-0 gap-1">
                    <li class="page-item <?php echo ($curPage <= 1) ? 'disabled' : ''; ?>">
                        <a class="page-link rounded-2 shadow-none" href="<?php echo esc($buildUrl(['page' => max(1, $curPage - 1)]), 'attr'); ?>">Sebelumnya</a>
                    </li>
                    <?php
                    $pStart = max(1, $curPage - 2);
                    $pEnd   = min($totalPages, $curPage + 2);
                    for ($p = $pStart; $p <= $pEnd; $p++):
                    ?>
                        <li class="page-item <?php echo ($p === $curPage) ? 'active' : ''; ?>">
                            <a class="page-link rounded-2 shadow-none" style="<?php echo ($p === $curPage) ? 'background: #154679; border-color: #154679; color: #fff;' : ''; ?>" href="<?php echo esc($buildUrl(['page' => $p]), 'attr'); ?>"><?php echo $p; ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?php echo ($curPage >= $totalPages) ? 'disabled' : ''; ?>">
                        <a class="page-link rounded-2 shadow-none" href="<?php echo esc($buildUrl(['page' => min($totalPages, $curPage + 1)]), 'attr'); ?>">Berikutnya</a>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Detail Log -->
<div class="modal fade" id="modalDetailLog" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 520px;">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-white border-bottom log-border py-3 px-4">
                <div>
                    <h5 class="modal-title mb-0 fw-semibold text-dark" style="font-size: 0.95rem;">Detail Log Aktivitas</h5>
                    <div id="dlTime" class="text-secondary" style="font-size: 0.74rem;"></div>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4 bg-white" style="font-size: 0.82rem;">
                <div class="row g-3 rounded-3 p-3 border log-border mb-3" style="background: #f8fafc;">
                    <div class="col-6">
                        <div class="text-secondary" style="font-size: 0.72rem;">Pengguna</div>
                        <div id="dlUser" class="fw-medium text-dark mt-1"></div>
                    </div>
                    <div class="col-6">
                        <div class="text-secondary" style="font-size: 0.72rem;">Role &amp; Instansi</div>
                        <div id="dlRole" class="fw-medium text-dark mt-1"></div>
                    </div>
                    <div class="col-6">
                        <div class="text-secondary" style="font-size: 0.72rem;">Modul / Aksi</div>
                        <div id="dlModul" class="fw-medium text-dark mt-1"></div>
                    </div>
                    <div class="col-6">
                        <div class="text-secondary" style="font-size: 0.72rem;">Alamat IP</div>
                        <div id="dlIp" class="fw-medium text-dark font-monospace mt-1"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="text-uppercase fw-semibold text-secondary mb-1" style="font-size: 0.7rem; letter-spacing: 0.04em;">Deskripsi</div>
                    <div id="dlDesc" style="color: #334155; line-height: 1.5;"></div>
                </div>

                <div id="dlMetaWrap" class="mb-3 d-none">
                    <div class="text-uppercase fw-semibold text-secondary mb-1" style="font-size: 0.7rem; letter-spacing: 0.04em;">Metadata / Perubahan</div>
                    <div id="dlMeta" class="rounded-3 border log-border overflow-hidden"></div>
                </div>

                <div class="d-flex align-items-center justify-content-between text-secondary pt-2 border-top" style="border-color: #f1f5f9 !important; font-size: 0.74rem;">
                    <span>Perangkat</span>
                    <span id="dlUa" class="fw-medium text-dark text-truncate ms-2" style="max-width: 340px;"></span>
                </div>
            </div>
            <div class="modal-footer bg-white border-top log-border px-4 py-2">
                <button type="button" class="btn btn-sm bg-white border px-3 rounded-3 fw-medium shadow-none" style="border-color: #e2e8f0 !important; color: #334155;" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<?php if ($isSuperAdmin): ?>
<!-- Modal Bersihkan Log Lama -->
<div class="modal fade" id="modalCleanupLog" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <form action="<?php echo base_url('admin/log_aktivitas/cleanup'); ?>" method="post" class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <?= csrf_field() ?>
            <div class="modal-header bg-white border-bottom log-border py-3 px-4">
                <h5 class="modal-title mb-0 fw-semibold text-dark" style="font-size: 0.95rem;">Bersihkan Log Lama</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4 bg-white" style="font-size: 0.82rem;">
                <div class="mb-3">
                    <label class="form-label fw-semibold mb-1" style="font-size: 0.78rem; color: #475569;">Hapus log yang lebih lama dari:</label>
                    <input type="hidden" name="retention_days" id="cleanupRetentionInput" value="90">
                    <div class="dropdown">
                        <button class="btn btn-sm log-dropdown-btn w-100 d-inline-flex align-items-center justify-content-between mb-0 shadow-none dropdown-toggle" type="button" id="cleanupRetentionBtn" data-bs-toggle="dropdown" aria-expanded="false">
                            <span id="cleanupRetentionLabel">90 Hari terakhir (simpan 3 bulan)</span>
                        </button>
                        <ul class="dropdown-menu log-dropdown-menu w-100">
                            <?php
                            $retOpts = [
                                '30'  => '30 Hari terakhir (simpan 1 bulan)',
                                '90'  => '90 Hari terakhir (simpan 3 bulan)',
                                '180' => '180 Hari terakhir (simpan 6 bulan)',
                                '365' => '365 Hari terakhir (simpan 1 tahun)',
                            ];
                            foreach ($retOpts as $rVal => $rText):
                                $isDef = ($rVal === '90');
                            ?>
                                <li>
                                    <button type="button" class="dropdown-item log-dropdown-item cleanup-ret-opt <?php echo $isDef ? 'is-active' : ''; ?>" data-val="<?php echo $rVal; ?>" data-label="<?php echo esc($rText, 'attr'); ?>">
                                        <span><?php echo esc($rText); ?></span>
                                        <i class="bi bi-check-lg <?php echo $isDef ? '' : 'd-none'; ?>" style="color: #154679;"></i>
                                    </button>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <div class="rounded-3 p-3 border" style="background: #fffbeb; border-color: #fde68a !important; color: #92400e; font-size: 0.76rem; line-height: 1.5;">
                    Log yang dihapus tidak dapat dikembalikan—ekspor CSV terlebih dahulu bila diperlukan; aksi pembersihan ini tetap tercatat di log.
                </div>
            </div>
            <div class="modal-footer bg-white border-top log-border px-4 py-3 justify-content-between">
                <button type="button" class="btn btn-light btn-sm border text-secondary px-3 rounded-3 mb-0 shadow-none" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm px-4 py-2 rounded-3 mb-0 fw-medium text-white shadow-none" style="background: #b91c1c; border-color: #b91c1c;">
                    <i class="bi bi-trash3 me-1"></i> Hapus Log Lama
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.cleanup-ret-opt').forEach(function (opt) {
        opt.addEventListener('click', function () {
            var val = opt.getAttribute('data-val');
            var lbl = opt.getAttribute('data-label');
            var inp = document.getElementById('cleanupRetentionInput');
            var lblEl = document.getElementById('cleanupRetentionLabel');
            if (inp) inp.value = val;
            if (lblEl) lblEl.textContent = lbl;
            document.querySelectorAll('.cleanup-ret-opt').forEach(function (o) {
                var act = (o === opt);
                o.classList.toggle('is-active', act);
                var ico = o.querySelector('i.bi-check-lg');
                if (ico) ico.classList.toggle('d-none', !act);
            });
        });
    });

    var modalEl = document.getElementById('modalDetailLog');
    if (!modalEl) return;

    function escHtml(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function parseUserAgent(ua) {
        if (!ua || ua === '-') return '-';
        var browser = 'Browser';
        if (/Edg\//i.test(ua)) browser = 'Edge';
        else if (/OPR\//i.test(ua)) browser = 'Opera';
        else if (/Chrome\//i.test(ua)) browser = 'Chrome';
        else if (/Firefox\//i.test(ua)) browser = 'Firefox';
        else if (/Safari\//i.test(ua)) browser = 'Safari';

        var os = 'Lainnya';
        if (/Windows NT/i.test(ua)) os = 'Windows';
        else if (/Android/i.test(ua)) os = 'Android';
        else if (/iPhone|iPad/i.test(ua)) os = 'iOS';
        else if (/Mac OS X/i.test(ua)) os = 'macOS';
        else if (/Linux/i.test(ua)) os = 'Linux';

        return browser + ' · ' + os;
    }

    document.querySelectorAll('.btn-log-detail').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var raw = btn.getAttribute('data-log') || '{}';
            var d = {};
            try { d = JSON.parse(raw); } catch (e) { d = {}; }

            document.getElementById('dlTime').textContent  = d.time || '-';
            document.getElementById('dlUser').textContent  = d.user || '-';
            document.getElementById('dlRole').textContent  = d.role || '-';
            document.getElementById('dlModul').textContent = d.modul || '-';
            document.getElementById('dlIp').textContent    = d.ip || '-';
            document.getElementById('dlDesc').textContent  = d.desc || '-';
            var uaEl = document.getElementById('dlUa');
            uaEl.textContent = parseUserAgent(d.ua || '-');
            uaEl.title = d.ua || '';

            var metaWrap = document.getElementById('dlMetaWrap');
            var metaBox  = document.getElementById('dlMeta');
            if (d.metadata && typeof d.metadata === 'object' && Object.keys(d.metadata).length > 0) {
                var html = '';
                Object.keys(d.metadata).forEach(function (k, idx) {
                    var val = d.metadata[k];
                    if (typeof val === 'object' && val !== null) val = JSON.stringify(val);
                    html += '<div class="d-flex align-items-center justify-content-between gap-3 px-3 py-2' + (idx > 0 ? ' border-top' : '') + '" style="border-color: #f1f5f9 !important;">'
                          + '<span class="text-secondary">' + escHtml(k) + '</span>'
                          + '<span class="fw-semibold text-dark text-end">' + escHtml(val) + '</span>'
                          + '</div>';
                });
                metaBox.innerHTML = html;
                metaWrap.classList.remove('d-none');
            } else {
                metaBox.innerHTML = '';
                metaWrap.classList.add('d-none');
            }

            if (window.bootstrap && bootstrap.Modal) {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        });
    });
});
</script>
