<style>
    .ls-1 { letter-spacing: 0.8px; }
    .font-weight-bolder { font-weight: 800 !important; }
    
    .border-radius-2xl { border-radius: 1.25rem !important; }
    .border-radius-lg { border-radius: 0.6rem !important; }
    .border-radius-md { border-radius: 0.4rem !important; }
    
    .bg-gray-100 { background-color: #f8f9fa !important; }
    .bg-primary-soft { background-color: rgba(21, 70, 121, 0.08) !important; color: #154679 !important; }
    .border-primary-soft { border: 1px solid rgba(21, 70, 121, 0.2) !important; }
    .bg-info-soft { background-color: rgba(13, 202, 240, 0.08) !important; color: #0dcaf0 !important; }
    .border-info-soft { border: 1px solid rgba(13, 202, 240, 0.2) !important; }

    .table td, .table th { border-color: #f1f1f1 !important; vertical-align: middle !important; font-size: var(--fs-md) !important; }
    .table thead th { border-bottom: 0 !important; font-size: var(--fs-xs) !important; }
    
    .input-group-alternative {
        transition: all 0.2s ease;
        background-color: #fff;
    }
    .input-group-alternative:focus-within {
        border-color: #154679 !important;
        box-shadow: 0 4px 12px rgba(21, 70, 121, 0.08) !important;
    }
    
    .btn-icon-only {
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .divide-y > * + * { border-top-width: 1px; }
    .divide-gray-100 > * + * { border-color: #f1f1f1; }

    /* Pastikan flexbox container luar tidak mengompres kartu Master Tim */
    .main-content {
        min-height: auto !important;
        padding-bottom: 12px !important;
    }
    .content-body {
        min-height: auto !important;
        flex: 1 0 auto !important;
    }
    #mainMasterTimCard {
        height: auto !important;
        max-height: calc(100vh - 82px) !important;
        min-height: 0 !important;
        display: flex;
        flex-direction: column;
        flex-shrink: 0 !important;
    }

    /* Kontainer scroll internal Master Tim */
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

<!-- Consolidated Control Card (Format 1: Serasi dengan Master OPD) -->
<div class="card border-0 shadow-sm border-radius-2xl mb-0" id="mainMasterTimCard" style="height: auto; max-height: calc(100vh - 82px); min-height: 0; display: flex; flex-direction: column; overflow: hidden; flex-shrink: 0;">
    <div class="card-header pb-3 pt-3 px-4 bg-white border-0 flex-shrink-0">
        <div class="row align-items-center g-3">
            <div class="col-lg-6">
                <div class="d-flex align-items-center gap-3">
                    <h4 class="mb-0 font-weight-bolder text-dark">Daftar Tim</h4>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="d-flex align-items-center gap-2">
                    <div class="flex-grow-1">
                        <div class="input-group input-group-sm flex-nowrap" style="height: 38px;">
                            <span class="input-group-text bg-light border-0 text-muted px-3" style="border-radius: 8px 0 0 8px; font-size: 0.82rem;"><i class="bi bi-search"></i></span>
                            <input type="text" id="inputSearchTim" class="form-control bg-light border-0 ps-0 pe-2" placeholder="Cari tim, anggota..." style="border-radius: 0 8px 8px 0; font-size: 0.82rem; height: 38px; box-shadow: none;" autocomplete="off">
                        </div>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm px-3 mb-0 shadow-none d-inline-flex align-items-center gap-1 fw-semibold" 
                            data-bs-toggle="modal" data-bs-target="#modalTambahTim" style="height: 38px; border-radius: 8px; font-size: 0.8rem; white-space: nowrap; background-color: #154679; border-color: #154679;">
                        <i class="bi bi-plus-circle"></i> Tambah Tim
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
                        <th width="60" class="text-center py-3 text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ls-1">No</th>
                        <th width="120" class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ls-1">Kode Tim</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ls-1">Nama Tim</th>
                        <th width="130" class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ls-1">OPD Binaan</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ls-1 ps-3" style="min-width: 280px;">Anggota Tim (LO BPS)</th>
                        <th width="150" class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ls-1">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableTimBody" class="divide-y divide-gray-100 bg-white">
                    <?php 
                    if (empty($teams)) {
                        echo "<tr><td colspan='6' class='text-center py-5 text-secondary font-weight-bold opacity-5'><i class='bi bi-inbox fs-2 d-block mb-2'></i>Belum ada data tim terdaftar</td></tr>";
                    } else {
                        $no = 1;
                        foreach ($teams as $b) {
                            $count_members = count($b->members);
                            $count_opds = count($b->opds);
                    ?>
                    <tr class="hover:bg-gray-50 transition-colors tim-row">
                        <td class="text-center font-weight-bold text-secondary text-sm">
                            <?php echo $no++; ?>
                        </td>
                        <td class="text-center">
                            <span class="badge badge-sm bg-gray-100 text-dark font-weight-bold px-3 py-2 border-radius-md border border-light">
                                <?php echo strtoupper($b->kode_tim); ?>
                            </span>
                        </td>
                        <td class="py-3">
                            <h6 class="mb-0 text-sm font-weight-bold text-dark text-wrap" style="line-height: 1.5;">
                                <?php echo htmlspecialchars($b->nama); ?>
                            </h6>
                        </td>
                        <td class="text-center">
                            <span class="badge badge-sm bg-light text-muted border font-weight-bold px-2.5 py-1.5 border-radius-md">
                                <i class="bi bi-building me-1"></i><?php echo $count_opds; ?> OPD
                            </span>
                        </td>
                        <td class="ps-3 py-2">
                            <?php if (empty($b->members)): ?>
                                <span class="text-muted text-xs fst-italic">Belum ada anggota</span>
                            <?php else: ?>
                                <div class="d-flex flex-wrap gap-1">
                                    <?php foreach ($b->members as $m): ?>
                                        <span class="badge badge-sm bg-primary-soft text-primary font-weight-bold px-2.5 py-1.5 border-radius-md border-primary-soft d-inline-flex align-items-center" style="font-size: 11px;">
                                            <i class="bi bi-person-fill me-1"></i><?php echo htmlspecialchars($m->nama); ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <div class="d-flex gap-1.5 justify-content-center align-items-center">
                                <!-- Tombol Kelola Anggota -->
                                <button type="button" class="btn btn-outline-primary btn-sm px-2.5 py-1.5 border-radius-lg shadow-none d-flex align-items-center gap-1 btn-kelola-anggota"
                                        data-bs-toggle="modal" data-bs-target="#modalKelolaAnggota"
                                        data-team-id="<?php echo (int)$b->id; ?>"
                                        data-team-kode="<?php echo esc($b->kode_tim, 'attr'); ?>"
                                        data-team-nama="<?php echo esc($b->nama, 'attr'); ?>"
                                        title="Kelola Anggota Tim">
                                    <i class="bi bi-people-fill"></i>
                                    <span style="font-size: 11.5px; font-weight: 600;">Kelola (<?php echo $count_members; ?>)</span>
                                </button>

                                <!-- Tombol Hapus Tim -->
                                <?php if ($count_opds > 0): ?>
                                    <button type="button" class="btn btn-icon-only btn-outline-secondary btn-sm border-radius-lg shadow-none" 
                                            data-bs-toggle="tooltip" title="Tim membina <?php echo $count_opds; ?> OPD, tidak dapat dihapus"
                                            style="cursor: not-allowed; opacity: 0.5;">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                <?php else: ?>
                                    <a href="<?php echo base_url('admin/master_tim/act_del_tim/' . $b->id); ?>" 
                                       class="btn btn-icon-only btn-outline-danger btn-sm border-radius-lg shadow-none btn-confirm-tim-action" 
                                       title="Hapus Tim" 
                                       data-title="Hapus Tim?"
                                       data-message="Apakah Anda yakin ingin menghapus tim <?= esc($b->nama, 'attr'); ?>?"
                                       data-confirm-text="Ya, Hapus">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                <?php endif; ?>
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

<!-- ======================================================== -->
<!-- MODAL KELOLA ANGGOTA (1 Modal Bersama)                   -->
<!-- ======================================================== -->
<?php
$timMembersMap = [];
if (!empty($teams)) {
    foreach ($teams as $tRow) {
        $mList = [];
        foreach (($tRow->members ?? []) as $mItem) {
            $mList[] = [
                'rel_id'   => (int)$mItem->rel_id,
                'nama'     => (string)$mItem->nama,
                'nip'      => (string)($mItem->nip ?: '-'),
                'username' => (string)$mItem->username,
            ];
        }
        $timMembersMap[(int)$tRow->id] = $mList;
    }
}
?>
<div class="modal fade" id="modalKelolaAnggota" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg border-radius-2xl overflow-hidden">
            <div class="modal-header bg-white border-0 pt-4 px-4 pb-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-shape bg-primary-soft text-primary d-flex align-items-center justify-content-center border-radius-md" style="width: 42px; height: 42px;">
                        <i class="bi bi-people-fill fs-5"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 font-weight-bolder text-dark" id="kelolaTimTitle">Kelola Anggota</h5>
                        <span class="badge bg-gray-100 text-dark border px-2 py-1 text-xs mt-2 d-inline-block" id="kelolaTimKode">Kode: -</span>
                    </div>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4 pt-2">
                <div class="card bg-gray-100 border-0 border-radius-lg p-3 mb-4">
                    <label class="form-label text-xs fw-bold text-dark mb-2" for="kelolaStaffSelect">
                        <i class="bi bi-person-plus-fill text-primary me-1"></i> Tambah Pegawai ke Tim Ini:
                    </label>
                    <form action="<?php echo base_url('admin/master_tim/act_add_anggota'); ?>" method="post" class="row g-2 align-items-center">
                        <?= csrf_field() ?>
                        <input type="hidden" name="kode_tim" id="kelolaTimKodeInput" value="">
                        <div class="col-sm-9">
                            <select name="id_admin" id="kelolaStaffSelect" class="form-select border-0 text-sm py-2 px-3 bg-white border-radius-md shadow-none select2-staff-lo" required>
                                <option value="">-- Pilih Pegawai BPS --</option>
                                <?php if (!empty($staff_bps)): ?>
                                    <?php foreach ($staff_bps as $s): ?>
                                        <?php
                                        $is_assigned = !empty($s->assigned_tim);
                                        $tim_label = !empty($s->assigned_tim_nama) ? $s->assigned_tim_nama : strtoupper($s->assigned_tim ?? '');
                                        ?>
                                        <option value="<?php echo (int)$s->id; ?>" <?php echo $is_assigned ? 'disabled class="text-muted bg-light"' : ''; ?>>
                                            <?php echo htmlspecialchars($s->nama); ?>
                                            <?php if ($is_assigned): ?>
                                                — [Sudah di <?php echo htmlspecialchars($tim_label); ?>]
                                            <?php else: ?>
                                                — [Tersedia]
                                            <?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <button type="submit" class="btn btn-primary btn-sm w-100 py-2 border-radius-md shadow-none mb-0">
                                <i class="bi bi-plus-lg me-1"></i> Tambahkan
                            </button>
                        </div>
                    </form>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="text-xs text-uppercase font-weight-bolder text-secondary ls-1 mb-0" id="kelolaAnggotaCount">
                        Daftar Anggota Tim (0)
                    </h6>
                </div>

                <div class="table-responsive rounded-3 border border-light overflow-hidden" style="max-height: 280px; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0" style="font-size: var(--fs-sm);">
                        <thead class="bg-gray-100 sticky-top" style="z-index: 1;">
                            <tr>
                                <th width="40" class="text-center py-2 text-secondary text-xxs font-weight-bolder">No</th>
                                <th class="py-2 text-secondary text-xxs font-weight-bolder">Nama Pegawai</th>
                                <th width="180" class="py-2 text-secondary text-xxs font-weight-bolder">NIP / Username</th>
                                <th width="80" class="text-center py-2 text-secondary text-xxs font-weight-bolder">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="kelolaAnggotaBody"></tbody>
                    </table>
                </div>
            </div>

            <div class="modal-footer border-0 p-4 pt-0 d-flex justify-content-end">
                <button type="button" class="btn btn-link text-secondary text-sm mb-0 px-0 shadow-none font-weight-bold" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL TAMBAH TIM BARU                                   -->
<!-- ======================================================== -->
<div class="modal fade" id="modalTambahTim" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg border-radius-2xl overflow-hidden">
            <div class="modal-header bg-white border-bottom py-3 px-4" style="border-color: #e2e8f0 !important;">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center border-radius-lg text-white flex-shrink-0" style="width: 38px; height: 38px; background: linear-gradient(135deg, #154679 0%, #1e5b99 100%); box-shadow: 0 4px 12px rgba(21, 70, 121, 0.18);">
                        <i class="bi bi-people-fill fs-5"></i>
                    </div>
                    <h5 class="mb-0 font-weight-bolder text-dark">Buat Tim Baru</h5>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="<?php echo base_url('admin/master_tim/act_add_tim'); ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Nama Tim</label>
                        <input type="text" name="nama_tim" required class="form-control border-radius-lg border border-gray-100 py-2 px-3 text-sm bg-white shadow-none" placeholder="Contoh: Tim 7 Jawa Tengah Dalam Angka" autofocus>
                    </div>

                    <div class="mb-0">
                        <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Kode Tim (Username)</label>
                        <input type="text" name="kode_tim" required class="form-control border-radius-lg border border-gray-100 py-2 px-3 text-sm bg-white shadow-none" placeholder="Contoh: tim7">
                        <div class="form-text text-xxs text-secondary mt-1 ps-1">
                            Kode unik tanpa spasi untuk penugasan di Master Instansi.
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-white border-top px-4 py-3 d-flex justify-content-between align-items-center" style="border-color: #e2e8f0 !important;">
                    <button type="button" class="btn btn-light btn-sm border text-secondary px-3 rounded-3 mb-0 shadow-none" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn text-white btn-sm px-4 py-2 border-radius-lg mb-0 shadow-none fw-semibold" style="background: linear-gradient(135deg, #154679 0%, #1e5b99 100%);">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Tim Baru
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
$(document).ready(function() {
    // Inisialisasi Tooltip Bootstrap 5
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Instant Client-Side Live Search untuk Tabel Tim (Adaptif & Otomatis Menciut)
    $('#inputSearchTim').on('input', function() {
        var keyword = $(this).val().toLowerCase().trim();
        var $rows = $('#tableTimBody tr.tim-row');
        var visibleCount = 0;

        $rows.each(function() {
            var rowText = $(this).text().toLowerCase();
            if (keyword === '' || rowText.indexOf(keyword) > -1) {
                $(this).removeClass('d-none').show();
                visibleCount++;
            } else {
                $(this).addClass('d-none').hide();
            }
        });

        if (visibleCount === 0 && keyword.length > 0) {
            if ($("#noDataRowTim").length === 0) {
                $("#tableTimBody").append('<tr id="noDataRowTim"><td colspan="6" class="text-center py-5 text-secondary font-weight-bold opacity-7"><i class="bi bi-search fs-2 d-block mb-2 text-muted"></i>Tidak ada tim yang sesuai dengan kata kunci</td></tr>');
            } else {
                $("#noDataRowTim").show();
            }
        } else {
            $("#noDataRowTim").hide();
        }
    });

    if (window.jQuery && $.fn.select2) {
        $('.select2-staff-lo').each(function () {
            var $sel = $(this);
            var $modalParent = $sel.closest('.modal');
            $sel.select2({
                theme: 'bootstrap-5',
                dropdownParent: $modalParent.length ? $modalParent : $(document.body),
                width: '100%',
                placeholder: '-- Pilih Pegawai BPS --',
                allowClear: true
            }).on('select2:open', function () {
                setTimeout(function () {
                    var sf = document.querySelector('.select2-container--open .select2-search__field');
                    if (sf) sf.focus();
                }, 10);
            });
        });
    }
});
</script>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" integrity="sha384-OXVF05DQEe311p6ohU11NwlnX08FzMCsyoXzGOaL+83dKAb3qS17yZJxESl8YrJQ" crossorigin="anonymous" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" integrity="sha384-IrMr0LFnIMa9H6HhC5VVqVuWNEIwspnRLKQc0SUyPj4Cy4s02DiWDZEoJOo5WNK6" crossorigin="anonymous" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js" integrity="sha384-d3UHjPdzJkZuk5H3qKYMLRyWLAQBJbby2yr2Q58hXXtAGF8RSNO9jpLDlKKPv5v3" crossorigin="anonymous"></script>

<style>
    .modal .select2-container--bootstrap-5 {
        width: 100% !important;
    }
    .modal .select2-container--bootstrap-5 .select2-selection--single {
        min-height: 38px !important;
        padding: 0.35rem 2rem 0.35rem 0.75rem !important;
        font-size: 0.82rem !important;
        border-color: #cbd5e1 !important;
        border-radius: 0.5rem !important;
        display: flex !important;
        align-items: center !important;
        background-color: #ffffff !important;
    }
    .modal .select2-container--bootstrap-5 .select2-dropdown {
        z-index: 1065 !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 0.65rem !important;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.14) !important;
        overflow: hidden !important;
    }
    .modal .select2-container--bootstrap-5 .select2-results__options {
        max-height: 220px !important;
        padding: 4px 6px !important;
    }
    .modal .select2-container--bootstrap-5 .select2-results__option {
        font-size: 0.8rem !important;
        line-height: 1.35 !important;
        padding: 0.42rem 0.7rem !important;
        border-radius: 6px !important;
        margin: 2px 0 !important;
    }
    .modal .select2-container--bootstrap-5 .select2-dropdown .select2-results__options .select2-results__option.select2-results__option--selected {
        background-color: #eef4fb !important;
        color: #154679 !important;
        font-weight: 600 !important;
    }
    .modal .select2-container--bootstrap-5 .select2-dropdown .select2-results__options .select2-results__option.select2-results__option--highlighted {
        background-color: #154679 !important;
        color: #ffffff !important;
    }
    .modal .select2-container--bootstrap-5 .select2-search--dropdown {
        padding: 0.45rem !important;
    }
    .modal .select2-container--bootstrap-5 .select2-search--dropdown .select2-search__field {
        font-size: 0.8rem !important;
        padding: 0.32rem 0.6rem !important;
        border-radius: 0.45rem !important;
    }
</style>

<script>
window.timMembersMap = <?= json_encode($timMembersMap, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

document.addEventListener('click', function (e) {
    var btnKelola = e.target.closest('.btn-kelola-anggota');
    if (btnKelola) {
        var teamId = btnKelola.getAttribute('data-team-id') || '';
        var kode = btnKelola.getAttribute('data-team-kode') || '';
        var nama = btnKelola.getAttribute('data-team-nama') || '';
        var members = (window.timMembersMap && window.timMembersMap[teamId]) ? window.timMembersMap[teamId] : [];

        document.getElementById('kelolaTimTitle').textContent = 'Kelola Anggota: ' + nama;
        document.getElementById('kelolaTimKode').textContent = 'Kode: ' + kode;
        document.getElementById('kelolaTimKodeInput').value = kode;
        document.getElementById('kelolaAnggotaCount').textContent = 'Daftar Anggota Tim (' + members.length + ')';

        var tbody = document.getElementById('kelolaAnggotaBody');
        tbody.innerHTML = '';
        if (!members.length) {
            var emptyTr = document.createElement('tr');
            var emptyTd = document.createElement('td');
            emptyTd.colSpan = 4;
            emptyTd.className = 'text-center py-4 text-muted small fst-italic';
            emptyTd.textContent = 'Belum ada anggota terdaftar di tim ini. Gunakan form di atas untuk menambahkan.';
            emptyTr.appendChild(emptyTd);
            tbody.appendChild(emptyTr);
        } else {
            var baseDelUrl = <?= json_encode(base_url('admin/master_tim/act_del_anggota/'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
            members.forEach(function (m, idx) {
                var tr = document.createElement('tr');

                var tdNo = document.createElement('td');
                tdNo.className = 'text-center text-muted fw-semibold';
                tdNo.textContent = String(idx + 1);
                tr.appendChild(tdNo);

                var tdName = document.createElement('td');
                var wrap = document.createElement('div');
                wrap.className = 'd-flex align-items-center';
                var av = document.createElement('div');
                av.className = 'rounded-circle bg-primary-soft text-primary d-flex align-items-center justify-content-center fw-bold me-2';
                av.style.cssText = 'width: 28px; height: 28px; font-size: 11px;';
                av.textContent = (m.nama || '?').trim().charAt(0).toUpperCase();
                var nm = document.createElement('div');
                nm.className = 'fw-bold text-dark lh-sm';
                nm.textContent = m.nama || '';
                wrap.appendChild(av);
                wrap.appendChild(nm);
                tdName.appendChild(wrap);
                tr.appendChild(tdName);

                var tdNip = document.createElement('td');
                var nipDiv = document.createElement('div');
                nipDiv.className = 'text-secondary small font-monospace';
                nipDiv.textContent = m.nip || '-';
                var usrBadge = document.createElement('span');
                usrBadge.className = 'badge bg-light text-muted border px-1.5 py-0';
                usrBadge.style.fontSize = '10px';
                usrBadge.textContent = '@' + (m.username || '');
                tdNip.appendChild(nipDiv);
                tdNip.appendChild(usrBadge);
                tr.appendChild(tdNip);

                var tdAct = document.createElement('td');
                tdAct.className = 'text-center';
                var delA = document.createElement('a');
                delA.href = baseDelUrl + encodeURIComponent(String(m.rel_id));
                delA.className = 'btn btn-icon-only btn-outline-danger btn-sm border-radius-lg p-1 shadow-none btn-confirm-tim-action';
                delA.setAttribute('data-title', 'Keluarkan Anggota?');
                delA.setAttribute('data-message', 'Keluarkan ' + (m.nama || '') + ' dari tim ' + kode + '?');
                delA.setAttribute('data-confirm-text', 'Ya, Keluarkan');
                delA.title = 'Keluarkan dari Tim';
                delA.innerHTML = '<i class="bi bi-x-circle fs-6"></i>';
                tdAct.appendChild(delA);
                tr.appendChild(tdAct);

                tbody.appendChild(tr);
            });
        }
        return;
    }

    var btn = e.target.closest('.btn-confirm-tim-action');
    if (!btn) return;
    e.preventDefault();
    var url = btn.getAttribute('href');
    var title = btn.getAttribute('data-title') || 'Konfirmasi Hapus?';
    var msg = btn.getAttribute('data-message') || 'Tindakan ini tidak dapat dibatalkan.';
    var confirmText = btn.getAttribute('data-confirm-text') || 'Ya, Hapus';

    if (typeof Swal === 'undefined') {
        if (confirm(msg)) window.location.href = url;
        return;
    }

    var safeDiv = document.createElement('div');
    safeDiv.textContent = msg;

    Swal.fire({
        title: title,
        html: safeDiv.innerHTML + '<br><span class="text-danger d-inline-block mt-2">Tindakan ini tidak dapat dibatalkan.</span>',
        icon: 'warning',
        iconColor: '#e11d48',
        showCancelButton: true,
        confirmButtonText: confirmText,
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
</script>
