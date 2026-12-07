<?php
$ta = session()->get('admin_ta');
if (empty($ta)) $ta = date('Y');
$jenis_rekap = $jenis_rekap ?? service('request')->getPost('jenis_rekap') ?? '0';
?>

<style>
    /* Pastikan flexbox container luar tidak mengompres kartu Laporan Rekap */
    .main-content {
        min-height: auto !important;
        padding-bottom: 12px !important;
    }
    .content-body {
        min-height: auto !important;
        flex: 1 0 auto !important;
    }
    #mainReportCard {
        height: calc(100vh - 82px) !important;
        min-height: 580px !important;
        flex-shrink: 0 !important;
    }

    /* Kontainer scroll internal Laporan Rekap */
    .table-scroll-container {
        height: 100%;
        min-height: 0;
        flex: 1 1 auto;
        overflow-y: auto;
        overflow-x: hidden !important;
    }

    /* Badge Portal Status Kompak & Bebas Overflow */
    .badge-portal-status {
        font-size: 0.72rem !important;
        padding: 3px 8px !important;
        white-space: nowrap !important;
        display: inline-block;
        border-radius: 6px !important;
        letter-spacing: 0.3px;
    }

    /* Custom Slim Scrollbar 6px */
    .table-scroll-container::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    .table-scroll-container::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 4px;
    }
    .table-scroll-container::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }
    .table-scroll-container::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
        border-radius: 4px;
    }

    /* Sticky Table Header */
    .table-scroll-container thead th {
        position: sticky;
        top: 0;
        z-index: 10;
        background-color: #f8fafc !important;
        box-shadow: inset 0 -2px 0 #e2e8f0;
        vertical-align: middle !important;
    }

    :root {
        --primary-orange: #FF6D1F;
        --secondary-orange: #ff8f52;
    }

    .text-primary-orange {
        color: var(--primary-orange) !important;
    }

    .bg-primary-orange {
        background-color: var(--primary-orange) !important;
    }

    .card-header {
        background: #fff !important;
    }

    .border-radius-2xl {
        border-radius: 1.25rem !important;
    }

    .border-radius-lg {
        border-radius: 0.6rem !important;
    }

    .font-weight-bolder {
        font-weight: 800 !important;
    }

    .input-group-alternative {
        background-color: #fff;
        transition: box-shadow .15s ease;
    }

    .input-group-alternative:focus-within {
        box-shadow: 0 4px 6px rgba(50, 50, 93, .1), 0 1px 3px rgba(0, 0, 0, .08);
    }

    .form-select:focus {
        box-shadow: none;
    }

    .hover-translate-y {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .hover-translate-y:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
    }

    .bg-gradient-light {
        background: linear-gradient(310deg, #fbfbfb 0%, #ffffff 100%);
        border: 1px solid #e9ecef;
    }

    .report-container {
        min-height: 0;
        flex: 1 1 auto;
        display: flex;
        flex-direction: column;
    }

    .horizontal.dark {
        background-image: linear-gradient(90deg, transparent, rgba(0, 0, 0, 0.1), transparent);
    }

    @media (max-width: 991.98px) {
        .justify-content-lg-end {
            justify-content: flex-start !important;
        }
    }
</style>

<div class="card border-0 shadow-sm border-radius-2xl mb-0" id="mainReportCard" style="height: calc(100vh - 82px); min-height: 580px; display: flex; flex-direction: column; overflow: hidden; flex-shrink: 0;">
    <div class="card-header pb-2 pt-3 px-4 bg-white border-0 flex-shrink-0">
        <div class="row align-items-center g-3">
            <div class="col-lg-5">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h5 class="fw-bold mb-0 text-primary">
                        <i class="bi bi-bar-chart-line me-2"></i>Laporan Rekap
                    </h5>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="d-flex flex-wrap justify-content-lg-end align-items-center gap-2">
                    <?php if (!empty($is_superadmin)): ?>
                        <form method="post" action="<?php echo base_url('admin/sync_status_tahunan'); ?>" class="m-0">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm fw-semibold d-inline-flex align-items-center gap-1 mb-0 shadow-none" style="border-radius: 10px; background: #eef4fb; color: #154679; border: 1px solid #c9dcf0; padding: 0.5rem 0.85rem; font-size: 0.82rem;" title="Sinkronkan ulang status pengisian dari data aktual untuk tahun aktif">
                                <i class="bi bi-arrow-repeat"></i> Sinkronkan Status
                            </button>
                        </form>
                    <?php endif; ?>
                    <form id="formRekap" method="post" action="<?php echo site_url('admin/report'); ?>" class="m-0">
                        <?= csrf_field() ?>
                        <div class="d-flex flex-wrap align-items-center gap-3">
                            <!-- Jenis Rekap Dropdown -->
                            <?php
                            $l_jenis_rekap = array('Berdasarkan Instansi', 'Berdasarkan Tim', 'Progress Portal');
                            $curRekapIdx = isset($jenis_rekap) ? (int)$jenis_rekap : 0;
                            $curRekapLabel = $l_jenis_rekap[$curRekapIdx] ?? $l_jenis_rekap[0];
                            ?>
                            <input type="hidden" name="jenis_rekap" id="jenisRekapInput" value="<?php echo $curRekapIdx; ?>">
                            <div class="dropdown">
                                <button class="btn btn-sm bg-white border text-dark fw-bold d-inline-flex align-items-center gap-2 mb-0 shadow-xs dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="border-radius: 10px; border-color: #cbd5e1 !important; color: #154679 !important; padding: 0.5rem 0.95rem; font-size: 0.85rem;">
                                    <i class="bi bi-filter text-primary-orange"></i>
                                    <span><?php echo esc($curRekapLabel); ?></span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end p-2 border shadow-lg" style="border-radius: 0.85rem; border-color: #e2e8f0 !important; min-width: 225px;">
                                    <?php foreach ($l_jenis_rekap as $i => $label): ?>
                                        <?php $isActR = ($curRekapIdx === (int)$i); ?>
                                        <li>
                                            <button type="button" class="dropdown-item d-flex align-items-center justify-content-between rounded-2 py-2 px-2" style="font-size: 0.82rem; <?php echo $isActR ? 'background-color: #eef4fb; color: #154679; font-weight: 700;' : 'color: #334155; font-weight: 600;'; ?>" onclick="document.getElementById('jenisRekapInput').value='<?php echo (int)$i; ?>'; document.getElementById('formRekap').submit();">
                                                <span><?php echo esc($label); ?></span>
                                                <?php if ($isActR): ?><i class="bi bi-check-lg" style="color: #154679;"></i><?php endif; ?>
                                            </button>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <hr class="horizontal dark my-0 flex-shrink-0">

    <div class="card-body px-3 px-md-4 pt-3 pb-3 flex-grow-1 d-flex flex-column" style="min-height: 0; overflow: visible;">
        <?php echo session()->getFlashdata("k"); ?>

        <div class="report-container flex-grow-1 d-flex flex-column" style="min-height: 0;">
            <?php require "view_report.php"; ?>
        </div>
    </div>
</div>