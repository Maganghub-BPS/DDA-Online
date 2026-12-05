<style>
    .ls-1 { letter-spacing: 0.8px; }
    .text-xxs { font-size: 0.75rem !important; }
    .text-xs { font-size: 0.82rem !important; }
    .text-sm { font-size: 0.9rem !important; }
    .font-weight-bolder { font-weight: 800 !important; }
    
    .border-radius-2xl { border-radius: 1.25rem !important; }
    .border-radius-lg { border-radius: 0.6rem !important; }
    .border-radius-md { border-radius: 0.4rem !important; }
    
    .bg-gray-50 { background-color: #fcfcfc !important; }
    .bg-gray-100 { background-color: #f8fafc !important; }
    
    .bg-primary-soft { background-color: rgba(21, 70, 121, 0.08) !important; color: #154679 !important; }
    .bg-info-soft { background-color: rgba(17, 205, 239, 0.08) !important; color: #11cdef !important; }
    .border-primary-soft { border: 1px solid rgba(21, 70, 121, 0.15) !important; }
    .border-info-soft { border: 1px solid rgba(17, 205, 239, 0.15) !important; }

    .bg-success-subtle { background-color: #d1fae5 !important; }
    .text-success { color: #059669 !important; }
    .border-success-subtle { border-color: #a7f3d0 !important; }

    .bg-info-subtle { background-color: #e0f2fe !important; }
    .text-info { color: #0284c7 !important; }
    .border-info-subtle { border-color: #bae6fd !important; }

    .table td, .table th { border-color: #f1f1f1 !important; vertical-align: middle !important; font-size: 0.92rem !important; }
    .table thead th { border-bottom: 0 !important; font-size: 0.75rem !important; }
    
    .btn-outline-primary {
        color: #154679 !important;
        border-color: #154679 !important;
    }
    .btn-outline-primary:hover {
        background-color: #154679 !important;
        color: #fff !important;
    }

    .input-group-alternative {
        transition: all 0.2s ease;
    }
    .input-group-alternative:focus-within {
        background-color: #fff !important;
        box-shadow: 0 4px 12px rgba(21, 70, 121, 0.08) !important;
        border-color: #154679 !important;
    }
    
    .btn-icon-only {
        width: 34px;
        height: 34px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .divide-y > * + * { border-top-width: 1px; }
    .divide-gray-100 > * + * { border-color: #f1f1f1; }
    
    .dropdown-item:hover {
        background-color: #f8f9fa;
        color: #154679;
    }

    /* Pastikan flexbox container luar tidak mengompres kartu Master OPD */
    .main-content {
        min-height: auto !important;
        padding-bottom: 12px !important;
    }
    .content-body {
        min-height: auto !important;
        flex: 1 0 auto !important;
    }
    #mainMasterOpdCard {
        height: auto !important;
        max-height: calc(100vh - 82px) !important;
        min-height: 0 !important;
        display: flex;
        flex-direction: column;
        flex-shrink: 0 !important;
    }

    /* Kontainer scroll internal Master OPD */
    .table-scroll-container {
        height: auto !important;
        max-height: calc(100vh - 82px - 65px) !important;
        min-height: 0 !important;
        flex: 1 1 auto;
        overflow-y: auto;
        overflow-x: auto;
        position: relative;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f1f5f9;
    }

    /* Custom Slim Scrollbar */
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
</style>

<?php if (session()->getFlashdata("k")): ?>
<div class="flex-shrink-0">
    <?php echo session()->getFlashdata("k"); ?>
</div>
<?php endif; ?>

<!-- Consolidated Control Card -->
<div class="card border-0 shadow-sm border-radius-2xl mb-0" id="mainMasterOpdCard" style="height: auto; max-height: calc(100vh - 82px); min-height: 0; display: flex; flex-direction: column; overflow: hidden; flex-shrink: 0;">
    <div class="card-header pb-3 pt-3 px-4 bg-white border-0 flex-shrink-0">
        <div class="row align-items-center g-3">
            <div class="col-lg-6">
                <div class="d-flex align-items-center gap-3">
                    <h4 class="mb-0 font-weight-bolder text-dark">Master Instansi</h4>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="d-flex align-items-center gap-2">
                    <form method="post" action="<?php echo base_URL(); ?>index.php/admin/master_opd/cari" class="flex-grow-1" onsubmit="return false;">
                        <?= csrf_field() ?>
                        <div class="input-group input-group-sm flex-nowrap" style="height: 38px;">
                            <span class="input-group-text bg-light border-0 text-muted px-3" style="border-radius: 8px 0 0 8px; font-size: 0.82rem;"><i class="bi bi-search"></i></span>
                            <input type="text" id="inputSearchOPD" class="form-control bg-light border-0 ps-0 pe-2" name="q" placeholder="Cari instansi..." style="border-radius: 0 8px 8px 0; font-size: 0.82rem; height: 38px; box-shadow: none;" autocomplete="off">
                        </div>
                    </form>
                    <button type="button" class="btn btn-primary btn-sm px-3 border-radius-lg mb-0 shadow-none d-inline-flex align-items-center gap-1 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalMasterInstansi" data-mode="add" style="height: 38px; border-radius: 8px; font-size: 0.8rem; white-space: nowrap; background-color: #154679; border-color: #154679;">
                        <i class="bi bi-plus-circle"></i> Tambah Instansi
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card-body px-4 pt-0 pb-3 flex-grow-1 d-flex flex-column" style="min-height: 0; overflow: hidden;">
        <div class="table-responsive table-scroll-container flex-grow-1 rounded-3 border border-light" style="height: auto; min-height: 0; overflow-y: auto; overflow-x: auto;">
            <table class="table table-hover align-middle mb-0 table-sticky-header">
                <thead class="bg-gray-100">
                    <tr>
                        <th width="120" class="text-center py-3 text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ls-1">Kode Instansi</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ls-1">Nama Organisasi (ID)</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ls-1">Organization Name (EN)</th>
                        <th width="140" class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ls-1">Klasifikasi</th>
                        <th width="140" class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ls-1">Walidata</th>
                        <th width="100" class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ls-1">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableOPDBody" class="divide-y divide-gray-100 bg-white">
                    <?php 
                    if (empty($data)) {
                        echo "<tr><td colspan='6' class='text-center py-5 text-secondary font-weight-bold opacity-5'><i class='bi bi-inbox fs-2 d-block mb-2'></i>Data tidak ditemukan</td></tr>";
                    } else {
                        foreach ($data as $b) {
                            $isOpd = (($b->jenis_instansi ?? 'vertikal') === 'opd');
                    ?>
                    <tr class="hover:bg-gray-50 transition-colors opd-row">
                        <td class="text-center">
                            <span class="badge badge-sm bg-gray-100 text-dark font-weight-bold px-3 py-2 border-radius-md border border-light"><?php echo esc($b->id_unitkerja); ?></span>
                        </td>
                        <td class="py-3">
                            <h6 class="mb-0 text-sm font-weight-bold text-dark text-wrap" style="line-height: 1.5;"><?php echo esc($b->unitkerja_ind); ?></h6>
                        </td>
                        <td>
                            <p class="text-xs text-secondary mb-0 font-italic text-wrap" style="line-height: 1.4;"><?php echo esc($b->unitkerja_en); ?></p>
                        </td>
                        <td class="text-center">
                            <?php if ($isOpd): ?>
                                <span class="badge badge-sm bg-success-subtle text-success border border-success-subtle font-weight-bold px-2 py-1 border-radius-md" title="Organisasi Perangkat Daerah">
                                    <i class="bi bi-bank me-1"></i> OPD
                                </span>
                            <?php else: ?>
                                <span class="badge badge-sm bg-info-subtle text-info border border-info-subtle font-weight-bold px-2 py-1 border-radius-md" title="Organisasi Vertikal (Upload Excel Mandiri)">
                                    <i class="bi bi-building me-1"></i> Vertikal
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <span class="badge badge-sm bg-primary-soft text-primary font-weight-bold px-3 py-2 border-radius-md border-primary-soft">
                                <i class="bi bi-person-badge me-1"></i><?php echo esc(strtoupper((string)$b->user_wali)); ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <button type="button"
                                    class="btn btn-icon-only btn-outline-primary btn-sm border-radius-lg shadow-none btn-edit-instansi"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalMasterInstansi"
                                    data-mode="edit"
                                    data-id="<?= esc($b->id_unitkerja, 'attr') ?>"
                                    data-ind="<?= esc($b->unitkerja_ind, 'attr') ?>"
                                    data-en="<?= esc($b->unitkerja_en, 'attr') ?>"
                                    data-jenis="<?= esc($b->jenis_instansi ?? 'vertikal', 'attr') ?>"
                                    data-wali="<?= esc($b->user_wali ?? '', 'attr') ?>"
                                    title="Edit Instansi">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <a href="<?php echo base_URL()?>index.php/admin/master_opd/del/<?php echo esc($b->id_unitkerja, 'url');?>" class="btn btn-icon-only btn-outline-danger btn-sm border-radius-lg shadow-none btn-del-instansi" title="Hapus Instansi" data-name="<?php echo esc($b->unitkerja_ind, 'attr'); ?>" data-kode="<?php echo esc($b->id_unitkerja, 'attr'); ?>">
                                    <i class="bi bi-trash"></i>
                                </a>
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
    </div>
</div>

<script type="text/javascript">
$(document).ready(function () {
    // Instant Client-Side Live Search across all loaded OPD rows
    $("#inputSearchOPD").on("input", function() {
        var value = $(this).val().toLowerCase().trim();
        var $rows = $("#tableOPDBody tr.opd-row");
        var visibleCount = 0;

        $rows.each(function() {
            var text = $(this).text().toLowerCase();
            if (text.indexOf(value) > -1) {
                $(this).show();
                visibleCount++;
            } else {
                $(this).hide();
            }
        });

        if (visibleCount === 0 && value.length > 0) {
            if ($("#noDataRow").length === 0) {
                $("#tableOPDBody").append('<tr id="noDataRow"><td colspan="6" class="text-center py-5 text-secondary font-weight-bold opacity-7"><i class="bi bi-search fs-2 d-block mb-2 text-muted"></i>Tidak ada instansi yang sesuai dengan kata kunci</td></tr>');
            } else {
                $("#noDataRow").show();
            }
        } else {
            $("#noDataRow").hide();
        }
    });
});
</script>

<style>
    .modal-aksara-instansi .modal-content {
        border: 1px solid #eef2f6;
        border-radius: 1rem;
        overflow: hidden;
    }
    .modal-aksara-instansi .rbac-card {
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
    }
    .modal-aksara-instansi .rbac-card.active-rbac {
        border-color: #154679 !important;
        background-color: #f0f6fc !important;
        box-shadow: 0 2px 8px rgba(21, 70, 121, 0.08);
    }
</style>

<div class="modal fade modal-aksara-instansi" id="modalMasterInstansi" tabindex="-1" aria-labelledby="modalMasterInstansiLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form action="<?= base_URL('index.php/admin/master_opd/act_add'); ?>" method="post" accept-charset="utf-8" id="modalMasterInstansiForm" class="modal-content shadow-lg">
            <?= csrf_field() ?>
            <input type="hidden" name="idp" id="modalInstansiIdp" value="">

            <div class="modal-header bg-white border-bottom py-3 px-4" style="border-color: #e2e8f0 !important;">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center border-radius-lg text-white flex-shrink-0" style="width: 38px; height: 38px; background: linear-gradient(135deg, #154679 0%, #1e5b99 100%); box-shadow: 0 4px 12px rgba(21, 70, 121, 0.18);">
                        <i class="bi bi-building fs-5" id="modalInstansiHeaderIcon"></i>
                    </div>
                    <h5 class="modal-title mb-0 font-weight-bolder text-dark" id="modalMasterInstansiLabel">Tambah Instansi</h5>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6 border-end border-light pe-lg-4">
                        <div class="mb-3">
                            <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Kode Instansi / Unit Kerja</label>
                            <input type="text" name="id_unitkerja" id="modalKodeInstansi" required class="form-control border-radius-lg border border-gray-100 py-2 px-3 text-sm bg-white shadow-none" placeholder="Contoh: bkd_jateng">
                            <div class="text-xxs text-secondary mt-1 ps-1">Minimal 4 karakter</div>
                        </div>

                        <div class="mb-0">
                            <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Jenis Instansi</label>
                            <div class="d-flex flex-column gap-2">
                                <label class="rounded-3 p-3 bg-white d-block position-relative rbac-card" id="modalCardOpd" style="cursor: pointer;">
                                    <div class="form-check ps-0 mb-0">
                                        <div class="d-flex align-items-center mb-0">
                                            <input class="form-check-input me-2 mt-0" type="radio" name="jenis_instansi" id="modalJenisOpd" value="opd">
                                            <span class="fw-bold text-dark text-sm"><i class="bi bi-bank me-1" style="color: #154679 !important;"></i> Organisasi Perangkat Daerah</span>
                                        </div>
                                    </div>
                                </label>
                                <label class="rounded-3 p-3 bg-white d-block position-relative rbac-card active-rbac" id="modalCardVertikal" style="cursor: pointer;">
                                    <div class="form-check ps-0 mb-0">
                                        <div class="d-flex align-items-center mb-0">
                                            <input class="form-check-input me-2 mt-0" type="radio" name="jenis_instansi" id="modalJenisVertikal" value="vertikal" checked>
                                            <span class="fw-bold text-dark text-sm"><i class="bi bi-building me-1" style="color: #154679 !important;"></i> Organisasi Vertikal</span>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 ps-lg-4">
                        <div class="mb-3">
                            <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Nama Instansi (Indonesia)</label>
                            <input type="text" name="unitkerja_ind" id="modalNamaInd" required class="form-control border-radius-lg border border-gray-100 py-2 px-3 text-sm bg-white shadow-none" placeholder="Contoh: Badan Kepegawaian Daerah Prov. Jateng">
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Nama Instansi (English)</label>
                            <input type="text" name="unitkerja_en" id="modalNamaEn" required class="form-control border-radius-lg border border-gray-100 py-2 px-3 text-sm bg-white shadow-none" placeholder="e.g. Regional Civil Service Agency">
                        </div>

                        <div class="mb-0">
                            <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Tim Pembina / Wali Data</label>
                            <select name="user_wali" id="modalUserWali" class="form-select border-radius-lg border border-gray-100 py-2 px-3 text-sm bg-white shadow-none">
                                <option value="Kosong">- Pilih Tim Pembina / Walidata -</option>
                                <?php
                                $dbModalInstansi = \Config\Database::connect();
                                if ($dbModalInstansi->tableExists('m_tim')) {
                                    $userWaliModal = $dbModalInstansi->query("SELECT kode_tim as username, nama_tim as nama FROM m_tim ORDER BY kode_tim ASC")->getResultArray();
                                } else {
                                    $userWaliModal = $dbModalInstansi->query("SELECT username, nama FROM t_admin WHERE id_unitkerja = 'bps' ORDER BY nama ASC")->getResultArray();
                                }
                                foreach ($userWaliModal as $p) {
                                    echo "<option value='" . esc($p['username'], 'attr') . "'>" . esc($p['nama']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-white border-top px-4 py-3 justify-content-between" style="border-color: #e2e8f0 !important;">
                <button type="button" class="btn btn-light btn-sm border text-secondary px-3 rounded-3 mb-0 shadow-none" data-bs-dismiss="modal">Batal</button>
                <button type="submit" id="modalInstansiSubmitBtn" class="btn text-white btn-sm border-radius-lg px-4 py-2 mb-0" style="background: linear-gradient(135deg, #154679 0%, #1e5b99 100%); box-shadow: 0 4px 12px rgba(21, 70, 121, 0.2);">
                    <i class="bi bi-check-circle me-1"></i> Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modalEl = document.getElementById('modalMasterInstansi');
    if (!modalEl) return;

    var formEl = document.getElementById('modalMasterInstansiForm');
    var idpIn = document.getElementById('modalInstansiIdp');
    var kodeIn = document.getElementById('modalKodeInstansi');
    var namaIndIn = document.getElementById('modalNamaInd');
    var namaEnIn = document.getElementById('modalNamaEn');
    var waliSel = document.getElementById('modalUserWali');
    var radioOpd = document.getElementById('modalJenisOpd');
    var radioVertikal = document.getElementById('modalJenisVertikal');
    var cardOpd = document.getElementById('modalCardOpd');
    var cardVertikal = document.getElementById('modalCardVertikal');
    var titleEl = document.getElementById('modalMasterInstansiLabel');
    var iconEl = document.getElementById('modalInstansiHeaderIcon');
    var submitBtn = document.getElementById('modalInstansiSubmitBtn');

    var addActionUrl = '<?= base_URL('index.php/admin/master_opd/act_add'); ?>';
    var editActionUrl = '<?= base_URL('index.php/admin/master_opd/act_edt'); ?>';

    function syncRbacCards() {
        var isOpd = radioOpd && radioOpd.checked;
        if (cardOpd) cardOpd.classList.toggle('active-rbac', isOpd);
        if (cardVertikal) cardVertikal.classList.toggle('active-rbac', !isOpd);
    }

    if (radioOpd) radioOpd.addEventListener('change', syncRbacCards);
    if (radioVertikal) radioVertikal.addEventListener('change', syncRbacCards);

    modalEl.addEventListener('show.bs.modal', function (event) {
        var btn = event.relatedTarget;
        var mode = (btn && btn.dataset && btn.dataset.mode === 'edit') ? 'edit' : 'add';

        if (formEl) formEl.reset();
        if (waliSel) {
            Array.prototype.slice.call(waliSel.querySelectorAll('option[data-temp-wali="1"]')).forEach(function (opt) {
                opt.remove();
            });
        }

        if (mode === 'edit' && btn) {
            if (formEl) formEl.action = editActionUrl;
            if (idpIn) idpIn.value = btn.dataset.id || '';
            if (kodeIn) kodeIn.value = btn.dataset.id || '';
            if (namaIndIn) namaIndIn.value = btn.dataset.ind || '';
            if (namaEnIn) namaEnIn.value = btn.dataset.en || '';

            var jenis = (btn.dataset.jenis === 'opd') ? 'opd' : 'vertikal';
            if (radioOpd) radioOpd.checked = (jenis === 'opd');
            if (radioVertikal) radioVertikal.checked = (jenis !== 'opd');
            syncRbacCards();

            if (waliSel) {
                var waliVal = btn.dataset.wali || 'Kosong';
                waliSel.value = waliVal;
                if (waliVal !== '' && waliSel.value !== waliVal) {
                    var tempOpt = document.createElement('option');
                    tempOpt.value = waliVal;
                    tempOpt.textContent = waliVal;
                    tempOpt.setAttribute('data-temp-wali', '1');
                    waliSel.appendChild(tempOpt);
                    waliSel.value = waliVal;
                }
            }

            if (titleEl) titleEl.textContent = 'Edit Instansi';
            if (iconEl) iconEl.className = 'bi bi-pencil-square fs-5';
            if (submitBtn) submitBtn.innerHTML = '<i class="bi bi-check2-circle me-1"></i> Simpan Perubahan';
        } else {
            if (formEl) formEl.action = addActionUrl;
            if (idpIn) idpIn.value = '';
            if (radioVertikal) radioVertikal.checked = true;
            if (radioOpd) radioOpd.checked = false;
            syncRbacCards();
            if (waliSel) waliSel.value = 'Kosong';
            if (titleEl) titleEl.textContent = 'Tambah Instansi';
            if (iconEl) iconEl.className = 'bi bi-building fs-5';
            if (submitBtn) submitBtn.innerHTML = '<i class="bi bi-check-circle me-1"></i> Simpan Data';
        }
    });

    modalEl.addEventListener('shown.bs.modal', function () {
        if (kodeIn) kodeIn.focus();
    });

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.btn-del-instansi');
        if (!btn) return;
        e.preventDefault();
        var url = btn.getAttribute('href');
        var name = btn.getAttribute('data-name') || '';
        var kode = btn.getAttribute('data-kode') || '';

        if (typeof Swal === 'undefined') {
            if (confirm('Hapus instansi ' + name + ' (' + kode + ')?')) {
                window.location.href = url;
            }
            return;
        }

        var safeName = document.createElement('div');
        safeName.textContent = name + (kode ? ' (' + kode + ')' : '');

        Swal.fire({
            title: 'Hapus Instansi?',
            html: 'Apakah Anda yakin ingin menghapus instansi <strong class="text-dark">' + safeName.innerHTML + '</strong>?<br><span class="text-danger d-inline-block mt-2">Tindakan ini tidak dapat dibatalkan.</span>',
            icon: 'warning',
            iconColor: '#e11d48',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            focusCancel: true,
            width: '400px',
            customClass: {
                popup: 'swal2-aksara rounded-4 shadow-lg border-0 p-4',
                title: 'fs-5 fw-bold text-dark mb-1',
                htmlContainer: 'text-muted small m-0 mb-3',
                actions: 'gap-2 mt-2 w-100 justify-content-center',
                confirmButton: 'btn btn-danger px-4 py-2 rounded-3 fw-semibold mb-0',
                cancelButton: 'btn btn-light border px-4 py-2 rounded-3 text-secondary fw-semibold mb-0'
            },
            buttonsStyling: false
        }).then(function (result) {
            if (result.isConfirmed && url) {
                window.location.href = url;
            }
        });
    });
});
</script>
