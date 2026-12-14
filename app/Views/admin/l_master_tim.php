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

<div class="card border-0 shadow-sm mb-0" id="mainMasterTimCard" style="border-radius: 14px; border: 1px solid #e2e8f0 !important; height: auto; max-height: calc(100vh - 82px); min-height: 0; display: flex; flex-direction: column; overflow: hidden; flex-shrink: 0;">
    <div class="card-header py-3 px-4 bg-white border-bottom flex-shrink-0" style="border-color: #e2e8f0 !important;">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h5 class="mb-0 fw-semibold" style="font-size: 1rem; color: #0f172a;">Daftar Tim</h5>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="tim-search-box">
                    <i class="bi bi-search text-muted" style="font-size: 0.8rem;"></i>
                    <input type="text" id="inputSearchTim" placeholder="Cari tim atau anggota..." autocomplete="off">
                </div>
                <button type="button" class="btn-tim-add" data-bs-toggle="modal" data-bs-target="#modalTambahTim">
                    <i class="bi bi-plus-lg"></i><span>Tambah Tim</span>
                </button>
            </div>
        </div>
    </div>
    
    <div class="card-body p-0 flex-grow-1 d-flex flex-column" style="min-height: 0; overflow: hidden;">
        <div class="table-responsive table-scroll-container flex-grow-1" style="height: auto; min-height: 0; overflow-y: auto; overflow-x: auto;">
            <table class="table table-hover align-middle mb-0 table-sticky-header">
                <thead style="background: #f8fafc;">
                    <tr>
                        <th width="55" class="text-center py-3 text-uppercase fw-semibold" style="font-size: 0.71rem; color: #64748b;">No</th>
                        <th width="105" class="text-center text-uppercase fw-semibold" style="font-size: 0.71rem; color: #64748b;">Kode Tim</th>
                        <th width="245" class="text-uppercase fw-semibold" style="font-size: 0.71rem; color: #64748b;">Nama Tim</th>
                        <th width="130" class="text-center text-uppercase fw-semibold" style="font-size: 0.71rem; color: #64748b;">OPD Binaan</th>
                        <th class="text-uppercase fw-semibold ps-3" style="min-width: 280px; font-size: 0.71rem; color: #64748b;">Anggota Tim</th>
                        <th width="170" class="text-center text-uppercase fw-semibold" style="font-size: 0.71rem; color: #64748b;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableTimBody" class="divide-y divide-gray-100 bg-white">
                    <?php 
                    if (empty($teams)) {
                        echo "<tr><td colspan='6' class='text-center py-5 text-secondary fw-medium opacity-75'><i class='bi bi-inbox fs-2 d-block mb-2'></i>Belum ada data tim terdaftar</td></tr>";
                    } else {
                        $no = 1;
                        foreach ($teams as $b) {
                            $count_members = count($b->members);
                            $count_opds = count($b->opds);
                    ?>
                    <tr class="hover:bg-gray-50 transition-colors tim-row">
                        <td class="text-center" style="color: #94a3b8; font-variant-numeric: tabular-nums; font-size: 0.84rem;">
                            <?php echo $no++; ?>
                        </td>
                        <td class="text-center">
                            <span class="tim-code-chip">
                                <?php echo strtoupper($b->kode_tim); ?>
                            </span>
                        </td>
                        <td class="py-3">
                            <div class="text-wrap" style="font-weight: 500; color: #0f172a; font-size: 0.84rem; line-height: 1.45;">
                                <?php echo htmlspecialchars($b->nama); ?>
                            </div>
                        </td>
                        <td class="text-center">
                            <?php if ($count_opds > 0): ?>
                                <button type="button" class="btn-opd-badge btn-open-opd-modal"
                                        data-bs-toggle="modal" data-bs-target="#modalDaftarOpd"
                                        data-team-id="<?php echo (int)$b->id; ?>"
                                        data-team-kode="<?php echo esc(strtoupper($b->kode_tim), 'attr'); ?>"
                                        data-team-nama="<?php echo esc($b->nama, 'attr'); ?>"
                                        title="Klik untuk melihat daftar instansi binaan">
                                    <i class="bi bi-building"></i><span><?php echo $count_opds; ?> OPD</span>
                                </button>
                            <?php else: ?>
                                <span class="btn-opd-badge is-empty">
                                    <i class="bi bi-building"></i><span>0 OPD</span>
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="ps-3 py-2">
                            <?php if (empty($b->members)): ?>
                                <span class="text-muted fst-italic" style="font-size: 0.78rem;">Belum ada anggota</span>
                            <?php else: ?>
                                <ul class="tim-member-list">
                                    <?php foreach ($b->members as $m):
                                        $mNama = (string)($m->nama ?? '');
                                        $mInit = strtoupper(mb_substr(trim($mNama), 0, 1)) ?: '?';
                                    ?>
                                        <li class="tim-member-row">
                                            <span class="tim-member-init"><?php echo htmlspecialchars($mInit); ?></span>
                                            <span><?php echo htmlspecialchars($mNama); ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1 justify-content-center align-items-center flex-nowrap">
                                <!-- Tombol Kelola Anggota -->
                                <button type="button" class="btn-tim-kelola btn-kelola-anggota"
                                        data-bs-toggle="modal" data-bs-target="#modalKelolaAnggota"
                                        data-team-id="<?php echo (int)$b->id; ?>"
                                        data-team-kode="<?php echo esc($b->kode_tim, 'attr'); ?>"
                                        data-team-nama="<?php echo esc($b->nama, 'attr'); ?>"
                                        title="Kelola Anggota Tim">
                                    <i class="bi bi-people"></i>
                                    <span>Kelola (<?php echo $count_members; ?>)</span>
                                </button>

                                <!-- Tombol Hapus Tim -->
                                <?php if ($count_opds > 0): ?>
                                    <button type="button" class="btn-tim-del is-locked" 
                                            data-bs-toggle="tooltip" title="Tim membina <?php echo $count_opds; ?> OPD, tidak dapat dihapus">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                <?php else: ?>
                                    <a href="<?php echo base_url('admin/master_tim/act_del_tim/' . $b->id); ?>" 
                                       class="btn-tim-del btn-confirm-tim-action" 
                                       title="Hapus Tim" 
                                       data-title="Hapus Tim?"
                                       data-message="Apakah Anda yakin ingin menghapus tim <?= esc($b->nama, 'attr'); ?>?"
                                       data-confirm-text="Ya, Hapus">
                                        <i class="bi bi-trash3"></i>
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

        $oList = [];
        foreach (($tRow->opds ?? []) as $oItem) {
            $oList[] = [
                'nama' => (string)($oItem->unitkerja_ind ?? ''),
            ];
        }
        $timOpdsMap[(int)$tRow->id] = $oList;
    }
}
?>
<!-- Modal Daftar OPD Binaan -->
<div class="modal fade" id="modalDaftarOpd" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 540px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px; border: 1px solid #e2e8f0 !important; overflow: hidden;">
            <div class="modal-header bg-white py-3 px-4 align-items-start" style="border-bottom: 1px solid #f1f5f9;">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                        <h5 class="mb-0 fw-semibold text-dark" style="font-size: 0.98rem;" id="opdModalTitle">Daftar Instansi</h5>
                        <span class="kelola-code-chip" id="opdModalKode">-</span>
                    </div>
                    <div id="opdModalSub" style="font-size: 0.78rem; color: #64748b;">Total 0 instansi</div>
                </div>
                <button type="button" class="btn-close shadow-none mt-1" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.78rem;"></button>
            </div>
            <div class="modal-body p-3">
                <div class="opd-search-wrap">
                    <i class="bi bi-search"></i>
                    <input type="text" id="opdSearchInput" class="opd-search-input" placeholder="Cari nama instansi...">
                </div>
                <div id="opdListContainer" class="opd-list-box"></div>
            </div>
            <div class="modal-footer border-top py-2 px-3 bg-light-subtle">
                <button type="button" class="btn btn-sm btn-outline-secondary px-3 rounded-2 shadow-none" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalKelolaAnggota" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px; border: 1px solid #e2e8f0 !important; overflow: hidden;">
            <div class="modal-header bg-white py-3 px-4 align-items-start" style="border-bottom: 1px solid #e2e8f0;">
                <div>
                    <h5 class="mb-1 fw-semibold text-dark" style="font-size: 0.98rem;" id="kelolaTimTitle">Kelola Anggota Tim</h5>
                    <div class="d-flex align-items-center gap-2 flex-wrap" style="font-size: 0.78rem; color: #64748b;">
                        <span id="kelolaTimNama">-</span>
                        <span class="kelola-code-chip" id="kelolaTimKode">-</span>
                    </div>
                </div>
                <button type="button" class="btn-close shadow-none mt-1" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.78rem;"></button>
            </div>

            <div class="modal-body p-4">
                <div class="mb-4" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px 14px;">
                    <label class="form-label fw-semibold mb-2 d-block" for="kelolaStaffSelect" style="font-size: 0.75rem; color: #475569;">
                        Tambah Pegawai ke Tim Ini
                    </label>
                    <form action="<?php echo base_url('admin/master_tim/act_add_anggota'); ?>" method="post" class="d-flex align-items-center gap-2">
                        <?= csrf_field() ?>
                        <input type="hidden" name="kode_tim" id="kelolaTimKodeInput" value="">
                        <div class="flex-grow-1 min-w-0">
                            <select name="id_admin" id="kelolaStaffSelect" class="form-select select2-staff-lo" required>
                                <option value=""></option>
                                <?php if (!empty($staff_bps)): ?>
                                    <?php foreach ($staff_bps as $s): ?>
                                        <?php
                                        $is_assigned = !empty($s->assigned_tim);
                                        $tim_label = !empty($s->assigned_tim_nama) ? $s->assigned_tim_nama : strtoupper($s->assigned_tim ?? '');
                                        ?>
                                        <option value="<?php echo (int)$s->id; ?>"
                                            data-nama="<?= esc($s->nama, 'attr'); ?>"
                                            data-username="<?= esc($s->username ?? '', 'attr'); ?>"
                                            data-tim="<?= $is_assigned ? esc($tim_label, 'attr') : ''; ?>"
                                            <?php echo $is_assigned ? 'disabled' : ''; ?>>
                                            <?php echo htmlspecialchars($s->nama); ?> (@<?php echo htmlspecialchars($s->username ?? ''); ?>)<?php echo $is_assigned ? ' — ' . htmlspecialchars($tim_label) : ''; ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-sm text-white fw-semibold px-3 shadow-none flex-shrink-0" style="height: 36px; border-radius: 8px; background: #154679; border-color: #154679; font-size: 0.8rem;">
                            Tambahkan
                        </button>
                    </form>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-semibold" style="font-size: 0.78rem; color: #475569;">Daftar Anggota Tim</span>
                    <span class="kelola-count-pill" id="kelolaAnggotaCount">0 orang</span>
                </div>

                <div class="kelola-member-list" id="kelolaAnggotaList"></div>
            </div>

            <div class="modal-footer bg-white px-4 py-3 d-flex justify-content-end" style="border-top: 1px solid #e2e8f0;">
                <button type="button" class="btn btn-sm bg-white border px-3 fw-medium shadow-none" data-bs-dismiss="modal" style="height: 34px; border-radius: 8px; border-color: #e2e8f0 !important; color: #475569; font-size: 0.8rem;">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL TAMBAH TIM BARU                                   -->
<!-- ======================================================== -->
<div class="modal fade" id="modalTambahTim" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px; border: 1px solid #e2e8f0 !important; overflow: hidden;">
            <div class="modal-header bg-white border-bottom py-3 px-4" style="border-color: #e2e8f0 !important;">
                <h5 class="mb-0 fw-semibold text-dark" style="font-size: 0.95rem;">Buat Tim Baru</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="<?php echo base_url('admin/master_tim/act_add_tim'); ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold mb-1" style="font-size: 0.78rem; color: #475569;">Nama Tim</label>
                        <input type="text" name="nama_tim" required class="form-control py-2 px-3 text-sm bg-white shadow-none" style="border-radius: 8px; border-color: #cbd5e1;" placeholder="Contoh: Tim 7 Jawa Tengah Dalam Angka" autofocus>
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-semibold mb-1" style="font-size: 0.78rem; color: #475569;">Kode Tim (Username)</label>
                        <input type="text" name="kode_tim" required class="form-control py-2 px-3 text-sm bg-white shadow-none" style="border-radius: 8px; border-color: #cbd5e1;" placeholder="Contoh: tim7">
                        <div class="form-text text-xxs text-secondary mt-1">
                            Kode unik tanpa spasi untuk penugasan di Master Instansi.
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-white border-top px-4 py-3 d-flex justify-content-between align-items-center" style="border-color: #e2e8f0 !important;">
                    <button type="button" class="btn btn-light btn-sm border text-secondary px-3 rounded-3 mb-0 shadow-none" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn text-white btn-sm px-4 py-2 rounded-3 mb-0 shadow-none fw-semibold" style="background: #154679; border-color: #154679;">
                        Simpan Tim Baru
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
        function formatStaffOption(state) {
            if (!state.id || !state.element) return state.text;
            var el = state.element;
            var nama = el.getAttribute('data-nama') || state.text;
            var username = el.getAttribute('data-username') || '';
            var tim = el.getAttribute('data-tim') || '';

            var wrap = document.createElement('div');
            wrap.className = 'd-flex align-items-center justify-content-between gap-2 w-100';

            var left = document.createElement('div');
            left.className = 'text-truncate';
            var nameSpan = document.createElement('span');
            nameSpan.textContent = nama;
            left.appendChild(nameSpan);
            if (username) {
                var usrSpan = document.createElement('span');
                usrSpan.className = 'staff-opt-sub';
                usrSpan.textContent = '@' + username;
                left.appendChild(usrSpan);
            }
            wrap.appendChild(left);

            var badge = document.createElement('span');
            if (tim) {
                badge.className = 'staff-badge-used';
                badge.textContent = tim;
            } else {
                badge.className = 'staff-badge-ok';
                badge.textContent = 'Tersedia';
            }
            wrap.appendChild(badge);
            return wrap;
        }

        function formatStaffSelection(state) {
            if (!state.id || !state.element) return state.text;
            return state.element.getAttribute('data-nama') || state.text;
        }

        $('.select2-staff-lo').each(function () {
            var $sel = $(this);
            var $modalParent = $sel.closest('.modal');
            $sel.select2({
                theme: 'bootstrap-5',
                dropdownParent: $modalParent.length ? $modalParent : $(document.body),
                width: '100%',
                placeholder: 'Cari atau pilih Pegawai BPS...',
                allowClear: true,
                templateResult: formatStaffOption,
                templateSelection: formatStaffSelection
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
    .kelola-code-chip {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 0.71rem;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 6px;
        background: #eef4fb;
        color: #154679;
        border: 1px solid #c9dcf0;
    }
    .kelola-count-pill {
        font-size: 0.72rem;
        font-weight: 600;
        padding: 2px 9px;
        border-radius: 999px;
        background: #eef4fb;
        color: #154679;
        border: 1px solid #c9dcf0;
    }
    .kelola-member-list {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow-y: auto;
        max-height: 270px;
        background: #ffffff;
    }
    .kelola-member-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 14px;
        border-bottom: 1px solid #f1f5f9;
        transition: background-color 0.12s ease;
    }
    .kelola-member-item:last-child { border-bottom: none; }
    .kelola-member-item:hover { background: #f8fafc; }
    .kelola-member-no {
        width: 18px;
        font-size: 0.76rem;
        color: #94a3b8;
        text-align: center;
        flex-shrink: 0;
    }
    .kelola-avatar-init {
        width: 34px;
        height: 34px;
        border-radius: 999px;
        background: #eef4fb;
        color: #154679;
        border: 1px solid #d5e3f5;
        font-size: 0.8rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .kelola-member-name {
        font-size: 0.86rem;
        font-weight: 500;
        color: #0f172a;
        line-height: 1.3;
    }
    .kelola-member-meta {
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 2px;
    }
    .kelola-member-meta code {
        font-size: 0.73rem;
        color: #475569;
        background: #f1f5f9;
        padding: 1px 5px;
        border-radius: 4px;
    }
    .kelola-btn-remove {
        height: 30px;
        padding: 0 10px;
        border-radius: 7px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #64748b;
        font-size: 0.75rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        text-decoration: none;
        flex-shrink: 0;
        transition: all 0.15s ease;
    }
    .kelola-btn-remove:hover {
        background: #fef2f2;
        border-color: #fecaca;
        color: #b91c1c;
    }
    .staff-opt-sub {
        font-size: 0.72rem;
        color: #64748b;
        margin-left: 6px;
    }
    .staff-badge-ok {
        font-size: 0.7rem;
        font-weight: 500;
        padding: 2px 8px;
        border-radius: 999px;
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
        flex-shrink: 0;
    }
    .staff-badge-used {
        font-size: 0.7rem;
        font-weight: 500;
        padding: 2px 8px;
        border-radius: 999px;
        background: #f1f5f9;
        color: #64748b;
        border: 1px solid #e2e8f0;
        flex-shrink: 0;
    }
    .modal .select2-container--bootstrap-5 {
        width: 100% !important;
    }
    .modal .select2-container--bootstrap-5 .select2-selection--single {
        height: 36px !important;
        min-height: 36px !important;
        padding: 0 2rem 0 12px !important;
        font-size: 0.83rem !important;
        border-color: #cbd5e1 !important;
        border-radius: 8px !important;
        display: flex !important;
        align-items: center !important;
        background-color: #ffffff !important;
    }
    .modal .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        color: #0f172a !important;
        padding-left: 0 !important;
    }
    .modal .select2-container--bootstrap-5 .select2-dropdown {
        z-index: 1065 !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12) !important;
        overflow: hidden !important;
    }
    .modal .select2-container--bootstrap-5 .select2-results__options {
        max-height: 220px !important;
        padding: 4px !important;
    }
    .modal .select2-container--bootstrap-5 .select2-results__option {
        font-size: 0.82rem !important;
        line-height: 1.35 !important;
        padding: 7px 10px !important;
        border-radius: 7px !important;
        margin: 1px 0 !important;
    }
    .modal .select2-container--bootstrap-5 .select2-dropdown .select2-results__options .select2-results__option.select2-results__option--selected {
        background-color: #eef4fb !important;
        color: #154679 !important;
        font-weight: 600 !important;
    }
    .modal .select2-container--bootstrap-5 .select2-dropdown .select2-results__options .select2-results__option.select2-results__option--highlighted {
        background-color: #eef4fb !important;
        color: #154679 !important;
    }
    .modal .select2-container--bootstrap-5 .select2-search--dropdown {
        padding: 8px !important;
        background: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }
    .modal .select2-container--bootstrap-5 .select2-search--dropdown .select2-search__field {
        font-size: 0.81rem !important;
        padding: 5px 10px !important;
        border-radius: 7px !important;
        border: 1px solid #cbd5e1 !important;
    }
    .btn-opd-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #f8fafc;
        color: #154679;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 3px 8px;
        font-size: 0.72rem;
        font-weight: 500;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .btn-opd-badge:hover {
        background: #eef4fb;
        border-color: #c9dcf0;
        color: #0f355c;
    }
    .btn-opd-badge.is-empty {
        background: #f8fafc;
        color: #94a3b8;
        border-color: #e2e8f0;
        font-weight: 500;
        cursor: default;
    }
    .tim-search-box {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        height: 36px;
        width: 240px;
        padding: 0 10px;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .tim-search-box:focus-within {
        border-color: #154679;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.1);
    }
    .tim-search-box input {
        border: none;
        background: transparent;
        outline: none;
        font-size: 0.81rem;
        width: 100%;
        color: #0f172a;
    }
    .btn-tim-add {
        height: 36px;
        padding: 0 14px;
        border-radius: 8px;
        border: none;
        background: #154679;
        color: #ffffff;
        font-size: 0.81rem;
        font-weight: 600;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.15s ease;
    }
    .btn-tim-add:hover { background: #0f355c; }
    .tim-code-chip {
        display: inline-block;
        background: #eef4fb;
        color: #154679;
        border: 1px solid #c9dcf0;
        font-size: 0.73rem;
        font-weight: 600;
        padding: 3px 9px;
        border-radius: 6px;
        letter-spacing: 0.3px;
    }
    .btn-tim-kelola {
        height: 30px;
        padding: 0 10px;
        border-radius: 7px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-size: 0.75rem;
        font-weight: 500;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.15s ease;
    }
    .btn-tim-kelola:hover {
        background: #eef4fb;
        border-color: #c9dcf0;
        color: #154679;
    }
    .btn-tim-del {
        width: 30px;
        height: 30px;
        border-radius: 7px;
        border: 1px solid #fecaca;
        background: #fef2f2;
        color: #b91c1c;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        text-decoration: none;
        transition: background-color 0.15s ease;
    }
    .btn-tim-del:hover { background: #fee2e2; color: #b91c1c; }
    .btn-tim-del.is-locked {
        background: #f8fafc;
        border-color: #e2e8f0;
        color: #cbd5e1;
        cursor: not-allowed;
    }
    .opd-search-wrap {
        position: relative;
        margin-bottom: 12px;
    }
    .opd-search-wrap i {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 0.82rem;
        pointer-events: none;
    }
    .opd-search-input {
        width: 100%;
        height: 36px;
        padding: 6px 12px 6px 32px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #f8fafc;
        font-size: 0.82rem;
        color: #0f172a;
        outline: none;
        transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
    }
    .opd-search-input:focus {
        border-color: #154679;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.1);
    }
    .opd-list-box {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        max-height: 330px;
        overflow-y: auto;
        background: #ffffff;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f8fafc;
    }
    .opd-list-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 14px;
        border-bottom: 1px solid #f1f5f9;
    }
    .opd-list-item:last-child {
        border-bottom: none;
    }
    .opd-list-item:hover {
        background: #f8fafc;
    }
    .opd-num {
        width: 24px;
        font-size: 0.76rem;
        font-weight: 600;
        color: #94a3b8;
        font-variant-numeric: tabular-nums;
        flex-shrink: 0;
    }
    .opd-name {
        font-size: 0.84rem;
        font-weight: 500;
        color: #0f172a;
        line-height: 1.35;
    }
    .tim-member-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, max-content));
        gap: 6px 20px;
        margin: 0;
        padding: 0;
        list-style: none;
    }
    .tim-member-row {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 0.81rem;
        font-weight: 500;
        color: #1e293b;
        line-height: 1.35;
    }
    .tim-member-init {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: #eef4fb;
        color: #154679;
        font-size: 0.69rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
</style>

<script>
window.timMembersMap = <?= json_encode($timMembersMap, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
window.timOpdsMap = <?= json_encode($timOpdsMap ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

document.addEventListener('click', function (e) {
    var opdBtn = e.target.closest('.btn-open-opd-modal');
    if (opdBtn) {
        var oTid = opdBtn.getAttribute('data-team-id') || '';
        var oKode = opdBtn.getAttribute('data-team-kode') || '-';
        var oNama = opdBtn.getAttribute('data-team-nama') || 'Daftar Instansi';
        var opds = (window.timOpdsMap && window.timOpdsMap[oTid]) ? window.timOpdsMap[oTid] : [];
        window.__currentTeamOpds = opds;

        document.getElementById('opdModalTitle').textContent = oNama;
        document.getElementById('opdModalKode').textContent = oKode;
        document.getElementById('opdModalSub').textContent = 'Total ' + opds.length + ' instansi';
        var opdSearchEl = document.getElementById('opdSearchInput');
        if (opdSearchEl) opdSearchEl.value = '';
        if (typeof window.__renderOpdList === 'function') window.__renderOpdList('');
        return;
    }

    var btnKelola = e.target.closest('.btn-kelola-anggota');
    if (btnKelola) {
        var teamId = btnKelola.getAttribute('data-team-id') || '';
        var kode = btnKelola.getAttribute('data-team-kode') || '';
        var nama = btnKelola.getAttribute('data-team-nama') || '';
        var members = (window.timMembersMap && window.timMembersMap[teamId]) ? window.timMembersMap[teamId] : [];

        document.getElementById('kelolaTimNama').textContent = nama || '-';
        document.getElementById('kelolaTimKode').textContent = kode || '-';
        document.getElementById('kelolaTimKodeInput').value = kode;
        document.getElementById('kelolaAnggotaCount').textContent = members.length + ' orang';

        var listEl = document.getElementById('kelolaAnggotaList');
        listEl.innerHTML = '';
        if (!members.length) {
            var emptyDiv = document.createElement('div');
            emptyDiv.className = 'text-center py-4 text-muted small fst-italic';
            emptyDiv.textContent = 'Belum ada anggota terdaftar di tim ini. Gunakan form di atas untuk menambahkan.';
            listEl.appendChild(emptyDiv);
        } else {
            var baseDelUrl = <?= json_encode(base_url('admin/master_tim/act_del_anggota/'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
            members.forEach(function (m, idx) {
                var item = document.createElement('div');
                item.className = 'kelola-member-item';

                var left = document.createElement('div');
                left.className = 'd-flex align-items-center gap-2 min-w-0';

                var noSpan = document.createElement('span');
                noSpan.className = 'kelola-member-no';
                noSpan.textContent = String(idx + 1);
                left.appendChild(noSpan);

                var av = document.createElement('div');
                av.className = 'kelola-avatar-init';
                av.textContent = (m.nama || '?').trim().charAt(0).toUpperCase();
                left.appendChild(av);

                var info = document.createElement('div');
                info.className = 'min-w-0';

                var nm = document.createElement('div');
                nm.className = 'kelola-member-name text-truncate';
                nm.textContent = m.nama || '';
                info.appendChild(nm);

                var meta = document.createElement('div');
                meta.className = 'kelola-member-meta';
                var usrCode = document.createElement('code');
                usrCode.textContent = '@' + (m.username || '');
                meta.appendChild(usrCode);
                if (m.nip && String(m.nip).trim() !== '' && String(m.nip).trim() !== '-') {
                    meta.appendChild(document.createTextNode(' \u00b7 NIP ' + String(m.nip).trim()));
                }
                info.appendChild(meta);

                left.appendChild(info);
                item.appendChild(left);

                var delA = document.createElement('a');
                delA.href = baseDelUrl + encodeURIComponent(String(m.rel_id));
                delA.className = 'kelola-btn-remove btn-confirm-tim-action';
                delA.setAttribute('data-title', 'Keluarkan Anggota?');
                delA.setAttribute('data-message', 'Keluarkan ' + (m.nama || '') + ' dari tim ' + kode + '?');
                delA.setAttribute('data-confirm-text', 'Ya, Keluarkan');
                delA.title = 'Keluarkan dari Tim';
                delA.innerHTML = '<i class="bi bi-x-lg"></i> Keluarkan';
                item.appendChild(delA);

                listEl.appendChild(item);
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

    window.AksaraModal.confirmDelete({
        title: title,
        bodyHtml: safeDiv.innerHTML,
        confirmText: confirmText
    }).then(function (result) {
        if (result.isConfirmed && url) {
            window.location.href = url;
        }
    });
});

window.__renderOpdList = function (filter) {
    var listEl = document.getElementById('opdListContainer');
    if (!listEl) return;
    var q = (filter || '').trim().toLowerCase();
    var opds = window.__currentTeamOpds || [];
    var filtered = opds.filter(function (o) {
        return !q || (o.nama || '').toLowerCase().indexOf(q) !== -1;
    });

    listEl.innerHTML = '';
    if (!filtered.length) {
        var emptyDiv = document.createElement('div');
        emptyDiv.className = 'p-4 text-center text-muted';
        emptyDiv.style.fontSize = '0.82rem';
        emptyDiv.textContent = 'Tidak ada instansi yang cocok dengan pencarian.';
        listEl.appendChild(emptyDiv);
        return;
    }

    filtered.forEach(function (o, idx) {
        var item = document.createElement('div');
        item.className = 'opd-list-item';

        var num = document.createElement('span');
        num.className = 'opd-num';
        num.textContent = (idx + 1) + '.';

        var nameSpan = document.createElement('span');
        nameSpan.className = 'opd-name text-truncate';
        nameSpan.textContent = o.nama || '-';
        nameSpan.title = o.nama || '';

        item.appendChild(num);
        item.appendChild(nameSpan);
        listEl.appendChild(item);
    });
};

var opdSearchInputEl = document.getElementById('opdSearchInput');
if (opdSearchInputEl) {
    opdSearchInputEl.addEventListener('input', function () {
        window.__renderOpdList(opdSearchInputEl.value);
    });
}
</script>
