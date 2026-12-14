<style>
    .aksara-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        overflow: hidden;
        height: calc(100vh - 118px);
        min-height: 480px;
        display: flex;
        flex-direction: column;
    }
    .aksara-search-group {
        background: #ffffff;
        height: 35px;
        border-radius: 8px;
        border: 1px solid #cbd5e1 !important;
        align-items: center;
    }
    .aksara-search-group:focus-within {
        border-color: #154679 !important;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.08);
    }
    .btn-aksara-primary {
        background-color: #154679 !important;
        border: none !important;
        color: #ffffff !important;
        height: 35px;
        border-radius: 8px !important;
        font-size: var(--fs-sm) !important;
        font-weight: 500 !important;
        white-space: nowrap;
    }
    .btn-aksara-primary:hover {
        background-color: #0f355c !important;
        color: #ffffff !important;
    }
    .btn-aksara-outline {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        color: #334155 !important;
        height: 35px;
        border-radius: 8px !important;
        font-size: var(--fs-sm) !important;
        font-weight: 500 !important;
        white-space: nowrap;
    }
    .btn-aksara-outline:hover {
        background: #f8fafc !important;
    }
    .bab-list-scroll {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        overflow-x: hidden;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f8fafc;
    }
    .sub-list-scroll {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f8fafc;
    }
    .bab-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 9px 12px;
        border-bottom: 1px solid #f1f5f9;
        cursor: pointer;
        transition: background-color 0.12s ease;
    }
    .bab-item:last-child { border-bottom: none; }
    .bab-item:hover { background: #f8fafc; }
    .bab-item.active {
        background: #eef4fb;
    }
    .kode-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 28px;
        height: 25px;
        padding: 0 7px;
        border-radius: 7px;
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
        font-weight: 600;
        font-size: 0.76rem;
        flex-shrink: 0;
    }
    .bab-item.active .kode-pill {
        background: #154679;
        border-color: #154679;
        color: #ffffff;
    }
    .btn-icon-aksara {
        width: 28px;
        height: 28px;
        padding: 0;
        border: none;
        border-radius: 7px;
        background: transparent;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .btn-icon-aksara:hover { background: #eef4fb; color: #154679; }
    .btn-icon-aksara.danger:hover { background: #fef2f2; color: #b91c1c; }
    .sub-table th {
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0 !important;
        padding: 10px 14px;
    }
    .sub-table td {
        padding: 11px 14px;
        border-bottom: 1px solid #f1f5f9 !important;
        font-size: 0.84rem;
        vertical-align: middle;
    }
    .sub-status-ok {
        display: inline-block;
        font-size: 0.72rem;
        font-weight: 500;
        padding: 2px 9px;
        border-radius: 999px;
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }
    .sub-status-off {
        display: inline-block;
        font-size: 0.72rem;
        font-weight: 500;
        padding: 2px 9px;
        border-radius: 999px;
        background: #f8fafc;
        color: #64748b;
        border: 1px solid #e2e8f0;
    }
    .sub-table tr:last-child td { border-bottom: none !important; }
    #modalBab .modal-title,
    #modalSubBab .modal-title {
        font-size: var(--fs-md, 0.875rem);
    }
    #modalBab .form-label,
    #modalSubBab .form-label {
        font-size: var(--fs-xs, 0.75rem);
        margin-bottom: 4px;
    }
    #modalBab .form-control,
    #modalBab .form-select,
    #modalSubBab .form-control,
    #modalSubBab .form-select {
        font-size: var(--fs-sm, 0.8125rem);
        padding: 0.42rem 0.68rem;
        border-radius: 8px;
    }
    #modalBab .form-check-label,
    #modalSubBab .form-check-label {
        font-size: var(--fs-xs, 0.75rem);
    }
</style>

<div class="container-fluid p-0">
    <div id="babAlertContainer"></div>

    <div class="row g-2">
        <!-- Panel Kiri: Daftar Bab -->
        <div class="col-lg-5">
            <div class="aksara-card">
                <div class="p-2 border-bottom d-flex align-items-center gap-2 flex-shrink-0">
                    <a href="<?= base_url('admin/master_tabel'); ?>" class="btn btn-sm btn-aksara-outline px-2 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 35px;" title="Kembali ke Master Tabel">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                    <div class="input-group input-group-sm aksara-search-group px-2 py-0 flex-grow-1">
                        <span class="input-group-text bg-transparent border-0 py-0 ps-0 pe-2">
                            <i class="bi bi-search text-muted" style="font-size: var(--fs-sm);"></i>
                        </span>
                        <input type="text" id="searchBabInput" class="form-control bg-transparent border-0 ps-0 py-1" placeholder="Ketik untuk mencari Bab atau Sub-bab..." style="box-shadow: none; font-size: var(--fs-sm);">
                    </div>
                    <button type="button" class="btn btn-sm btn-aksara-primary px-3 d-inline-flex align-items-center gap-1" id="btnAddBab">
                        <i class="bi bi-plus-lg"></i><span>Tambah Bab</span>
                    </button>
                </div>
                <div class="bab-list-scroll" id="babListContainer"></div>
            </div>
        </div>

        <!-- Panel Kanan: Detail Sub-bab -->
        <div class="col-lg-7">
            <div class="aksara-card">
                <div class="p-2 px-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2 flex-shrink-0">
                    <div class="d-flex align-items-center gap-2 min-w-0">
                        <span class="kode-pill" id="detailKode" style="background: #eef4fb; color: #154679; border-color: #c9dcf0;">-</span>
                        <div class="min-w-0">
                            <div class="fw-semibold text-dark text-truncate" style="font-size: 0.92rem;" id="detailNama">Pilih Bab</div>
                            <div class="text-muted" style="font-size: 0.74rem;" id="detailMeta">-</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-sm btn-aksara-primary px-3 d-inline-flex align-items-center gap-1" id="btnDetailAddSub">
                            <i class="bi bi-plus-lg"></i><span>Tambah Sub-bab</span>
                        </button>
                    </div>
                </div>
                <div id="subTableWrap" class="sub-list-scroll"></div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Bab -->
<div class="modal fade" id="modalBab" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
            <form id="formBab">
                <div class="modal-header border-bottom">
                    <h6 class="modal-title fw-semibold" id="modalBabTitle">Tambah Bab</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="bab_id" name="id_bab" value="">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Kode Bab</label>
                            <input type="text" class="form-control" id="bab_kode" name="kode_bab" placeholder="Misal: 1 atau -" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Urutan</label>
                            <input type="number" class="form-control" id="bab_urutan" name="urutan" value="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Status</label>
                            <select class="form-select" id="bab_active" name="is_active">
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Nama Bab</label>
                            <input type="text" class="form-control" id="bab_nama" name="nama_bab" placeholder="Contoh: Geografi dan Iklim" required>
                        </div>
                        <div class="col-12 d-none" id="babSyncWrap">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="bab_sync" name="sync_no_tabel" value="1" checked>
                                <label class="form-check-label small text-muted" for="bab_sync">
                                    Sinkronkan awalan nomor tabel di Master Tabel jika kode Bab berubah
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-sm btn-aksara-outline px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-aksara-primary px-3" id="btnSaveBab">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Sub-Bab -->
<div class="modal fade" id="modalSubBab" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
            <form id="formSubBab">
                <div class="modal-header border-bottom">
                    <h6 class="modal-title fw-semibold" id="modalSubBabTitle">Tambah Sub-Bab</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="sub_id" name="id_sub_bab" value="">
                    <input type="hidden" id="sub_id_bab" name="id_bab" value="">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Bab Induk</label>
                        <input type="text" class="form-control bg-light" id="sub_bab_label" readonly>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Kode Sub-Bab</label>
                            <input type="text" class="form-control" id="sub_kode" name="kode_sub_bab" placeholder="Misal: 1.1" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Urutan</label>
                            <input type="number" class="form-control" id="sub_urutan" name="urutan" value="1" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Status</label>
                            <select class="form-select" id="sub_active" name="is_active">
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Nama Sub-Bab</label>
                            <input type="text" class="form-control" id="sub_nama" name="nama_sub_bab" placeholder="Contoh: Keadaan Geografi" required>
                        </div>
                        <div class="col-12 d-none" id="subSyncWrap">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="sub_sync" name="sync_no_tabel" value="1" checked>
                                <label class="form-check-label small text-muted" for="sub_sync">
                                    Sinkronkan awalan nomor tabel di Master Tabel jika kode Sub-bab berubah
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-sm btn-aksara-outline px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-aksara-primary px-3" id="btnSaveSubBab">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var babData  = <?= json_encode($list_bab ?? [], JSON_UNESCAPED_UNICODE); ?>;
    var csrfName = '<?= esc(csrf_token(), 'js'); ?>';
    var csrfHash = '<?= esc(csrf_hash(), 'js'); ?>';

    var modalBab = new bootstrap.Modal(document.getElementById('modalBab'));
    var modalSub = new bootstrap.Modal(document.getElementById('modalSubBab'));

    var activeBabId = babData.length > 0 ? Number(babData[0].id_bab) : 0;
    var searchEl    = document.getElementById('searchBabInput');
    var listEl      = document.getElementById('babListContainer');
    var subWrapEl   = document.getElementById('subTableWrap');

    function showAlert(type, message) {
        var wrap = document.getElementById('babAlertContainer');
        wrap.innerHTML = '';
        var alertEl = document.createElement('div');
        alertEl.className = 'alert alert-' + type + ' alert-dismissible fade show py-2 px-3 mb-3';
        alertEl.setAttribute('role', 'alert');
        var msgSpan = document.createElement('span');
        msgSpan.textContent = message;
        var closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'btn-close';
        closeBtn.setAttribute('data-bs-dismiss', 'alert');
        closeBtn.setAttribute('aria-label', 'Tutup');
        alertEl.appendChild(msgSpan);
        alertEl.appendChild(closeBtn);
        wrap.appendChild(alertEl);
    }

    function postForm(url, formData, btn, onSuccess) {
        formData.append(csrfName, csrfHash);
        var origHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...';

        fetch(url, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: formData
        })
        .then(function (r) { return r.json(); })
        .then(function (res) {
            if (res.csrf_token && res.csrf_hash) {
                csrfName = res.csrf_token;
                csrfHash = res.csrf_hash;
            }
            if (res.status === 'success') {
                onSuccess(res);
            } else {
                showAlert('danger', res.message || 'Terjadi kesalahan.');
            }
        })
        .catch(function () {
            showAlert('danger', 'Gagal menghubungi server.');
        })
        .finally(function () {
            btn.disabled = false;
            btn.innerHTML = origHtml;
        });
    }

    function openEditBabModal(bab) {
        document.getElementById('modalBabTitle').textContent = 'Edit Bab';
        document.getElementById('bab_id').value = bab.id_bab;
        document.getElementById('bab_kode').value = bab.kode_bab;
        document.getElementById('bab_nama').value = bab.nama_bab;
        document.getElementById('bab_urutan').value = bab.urutan;
        document.getElementById('bab_active').value = bab.is_active;
        document.getElementById('babSyncWrap').classList.remove('d-none');
        modalBab.show();
    }

    function openAddSubModal(bab) {
        var subs = Array.isArray(bab.sub_babs) ? bab.sub_babs : [];
        var nextUrutan = subs.length + 1;
        document.getElementById('modalSubBabTitle').textContent = 'Tambah Sub-Bab';
        document.getElementById('sub_id').value = '';
        document.getElementById('sub_id_bab').value = bab.id_bab;
        document.getElementById('sub_bab_label').value = bab.kode_bab + '. ' + bab.nama_bab;
        document.getElementById('sub_kode').value = bab.kode_bab + '.' + nextUrutan;
        document.getElementById('sub_nama').value = '';
        document.getElementById('sub_urutan').value = nextUrutan;
        document.getElementById('sub_active').value = '1';
        document.getElementById('subSyncWrap').classList.add('d-none');
        modalSub.show();
    }

    function openEditSubModal(bab, sub) {
        document.getElementById('modalSubBabTitle').textContent = 'Edit Sub-Bab';
        document.getElementById('sub_id').value = sub.id_sub_bab;
        document.getElementById('sub_id_bab').value = bab.id_bab;
        document.getElementById('sub_bab_label').value = bab.kode_bab + '. ' + bab.nama_bab;
        document.getElementById('sub_kode').value = sub.kode_sub_bab;
        document.getElementById('sub_nama').value = sub.nama_sub_bab;
        document.getElementById('sub_urutan').value = sub.urutan;
        document.getElementById('sub_active').value = sub.is_active;
        document.getElementById('subSyncWrap').classList.remove('d-none');
        modalSub.show();
    }

    function renderBabList() {
        var q = (searchEl.value || '').trim().toLowerCase();
        listEl.innerHTML = '';

        var filtered = babData.filter(function (b) {
            if (!q) return true;
            if ((String(b.kode_bab) + ' ' + String(b.nama_bab)).toLowerCase().indexOf(q) !== -1) return true;
            var subs = Array.isArray(b.sub_babs) ? b.sub_babs : [];
            return subs.some(function (s) {
                return (String(s.kode_sub_bab) + ' ' + String(s.nama_sub_bab)).toLowerCase().indexOf(q) !== -1;
            });
        });

        if (filtered.length === 0) {
            var emptyDiv = document.createElement('div');
            emptyDiv.className = 'p-4 text-center text-muted small';
            emptyDiv.textContent = 'Tidak ada Bab atau Sub-bab yang sesuai.';
            listEl.appendChild(emptyDiv);
            return;
        }

        filtered.forEach(function (bab) {
            var subs = Array.isArray(bab.sub_babs) ? bab.sub_babs : [];
            var isAct = Number(bab.id_bab) === activeBabId;

            var row = document.createElement('div');
            row.className = 'bab-item' + (isAct ? ' active' : '');

            var left = document.createElement('div');
            left.className = 'd-flex align-items-center gap-2 flex-grow-1';
            left.style.minWidth = '0';
            left.style.overflow = 'hidden';

            var pill = document.createElement('span');
            pill.className = 'kode-pill';
            pill.textContent = bab.kode_bab;

            var title = document.createElement('div');
            title.className = (isAct ? 'fw-semibold' : 'fw-medium') + ' text-truncate';
            title.style.fontSize = '0.84rem';
            title.style.color = isAct ? '#154679' : '#0f172a';
            title.style.minWidth = '0';
            title.title = bab.nama_bab;
            title.textContent = bab.nama_bab;

            left.appendChild(pill);
            left.appendChild(title);

            var right = document.createElement('div');
            right.className = 'd-flex align-items-center gap-1 flex-shrink-0';

            var countSpan = document.createElement('span');
            countSpan.className = 'text-muted me-1';
            countSpan.style.fontSize = '0.75rem';
            countSpan.textContent = subs.length > 0 ? (subs.length + ' sub') : '—';

            var btnEdit = document.createElement('button');
            btnEdit.type = 'button';
            btnEdit.className = 'btn-icon-aksara';
            btnEdit.title = 'Edit Bab';
            btnEdit.innerHTML = '<i class="bi bi-pencil-square"></i>';
            btnEdit.addEventListener('click', function (e) {
                e.stopPropagation();
                openEditBabModal(bab);
            });

            var btnDel = document.createElement('button');
            btnDel.type = 'button';
            btnDel.className = 'btn-icon-aksara danger';
            btnDel.title = 'Hapus Bab';
            btnDel.innerHTML = '<i class="bi bi-trash"></i>';
            btnDel.addEventListener('click', function (e) {
                e.stopPropagation();
                if (!confirm('Hapus Bab "' + bab.kode_bab + '. ' + bab.nama_bab + '" beserta sub-bab di dalamnya?')) return;
                var fd = new FormData();
                fd.append('id_bab', bab.id_bab);
                postForm('<?= base_url('admin/ajax_delete_bab'); ?>', fd, btnDel, function () {
                    window.location.reload();
                });
            });

            right.appendChild(countSpan);
            right.appendChild(btnEdit);
            right.appendChild(btnDel);

            row.appendChild(left);
            row.appendChild(right);
            row.addEventListener('click', function () {
                activeBabId = Number(bab.id_bab);
                renderBabList();
                renderDetail();
            });

            listEl.appendChild(row);
        });
    }

    function renderDetail() {
        var bab = babData.find(function (b) { return Number(b.id_bab) === activeBabId; }) || babData[0];
        var btnAddSub = document.getElementById('btnDetailAddSub');

        if (!bab) {
            document.getElementById('detailKode').textContent = '-';
            document.getElementById('detailNama').textContent = 'Belum ada data Bab';
            document.getElementById('detailMeta').textContent = '';
            btnAddSub.classList.add('d-none');
            subWrapEl.innerHTML = '<div class="p-5 text-center text-muted small">Silakan tambah Bab terlebih dahulu.</div>';
            return;
        }

        var subs = Array.isArray(bab.sub_babs) ? bab.sub_babs : [];
        document.getElementById('detailKode').textContent = bab.kode_bab;
        document.getElementById('detailNama').textContent = bab.nama_bab;
        document.getElementById('detailMeta').textContent = subs.length > 0 ? (subs.length + ' sub-bab') : 'Penomoran langsung tanpa sub-bab';

        if (bab.kode_bab === '-') {
            btnAddSub.classList.add('d-none');
        } else {
            btnAddSub.classList.remove('d-none');
            btnAddSub.onclick = function () { openAddSubModal(bab); };
        }

        subWrapEl.innerHTML = '';
        if (subs.length === 0) {
            var emptySub = document.createElement('div');
            emptySub.className = 'p-5 text-center text-muted small';
            emptySub.textContent = 'Bab ini tidak memiliki sub-bab.';
            subWrapEl.appendChild(emptySub);
            return;
        }

        var table = document.createElement('table');
        table.className = 'table mb-0 sub-table';
        table.innerHTML = '<thead><tr><th style="width:90px;">Kode</th><th>Nama Sub-Bab</th><th style="width:90px;">Status</th><th style="width:95px;" class="text-end">Aksi</th></tr></thead>';

        var tbody = document.createElement('tbody');
        subs.forEach(function (sub) {
            var tr = document.createElement('tr');

            var tdKode = document.createElement('td');
            tdKode.className = 'fw-semibold';
            tdKode.style.color = '#154679';
            tdKode.textContent = sub.kode_sub_bab;

            var tdNama = document.createElement('td');
            tdNama.style.color = '#0f172a';
            tdNama.textContent = sub.nama_sub_bab;

            var tdStatus = document.createElement('td');
            var badge = document.createElement('span');
            if (Number(sub.is_active) === 1) {
                badge.className = 'sub-status-ok';
                badge.textContent = 'Aktif';
            } else {
                badge.className = 'sub-status-off';
                badge.textContent = 'Nonaktif';
            }
            tdStatus.appendChild(badge);

            var tdAksi = document.createElement('td');
            tdAksi.className = 'text-end';

            var bEdit = document.createElement('button');
            bEdit.type = 'button';
            bEdit.className = 'btn-icon-aksara';
            bEdit.title = 'Edit Sub-bab';
            bEdit.innerHTML = '<i class="bi bi-pencil-square"></i>';
            bEdit.addEventListener('click', function () { openEditSubModal(bab, sub); });

            var bDel = document.createElement('button');
            bDel.type = 'button';
            bDel.className = 'btn-icon-aksara danger';
            bDel.title = 'Hapus Sub-bab';
            bDel.innerHTML = '<i class="bi bi-trash"></i>';
            bDel.addEventListener('click', function () {
                if (!confirm('Hapus Sub-bab "' + sub.kode_sub_bab + '. ' + sub.nama_sub_bab + '"?')) return;
                var fd = new FormData();
                fd.append('id_sub_bab', sub.id_sub_bab);
                postForm('<?= base_url('admin/ajax_delete_sub_bab'); ?>', fd, bDel, function () {
                    window.location.reload();
                });
            });

            tdAksi.appendChild(bEdit);
            tdAksi.appendChild(bDel);

            tr.appendChild(tdKode);
            tr.appendChild(tdNama);
            tr.appendChild(tdStatus);
            tr.appendChild(tdAksi);
            tbody.appendChild(tr);
        });

        table.appendChild(tbody);
        subWrapEl.appendChild(table);
    }

    searchEl.addEventListener('input', renderBabList);

    document.getElementById('btnAddBab').addEventListener('click', function () {
        document.getElementById('modalBabTitle').textContent = 'Tambah Bab';
        document.getElementById('bab_id').value = '';
        document.getElementById('bab_kode').value = '';
        document.getElementById('bab_nama').value = '';
        document.getElementById('bab_urutan').value = babData.length;
        document.getElementById('bab_active').value = '1';
        document.getElementById('babSyncWrap').classList.add('d-none');
        modalBab.show();
    });

    document.getElementById('formBab').addEventListener('submit', function (e) {
        e.preventDefault();
        postForm('<?= base_url('admin/ajax_save_bab'); ?>', new FormData(this), document.getElementById('btnSaveBab'), function () {
            modalBab.hide();
            window.location.reload();
        });
    });

    document.getElementById('formSubBab').addEventListener('submit', function (e) {
        e.preventDefault();
        postForm('<?= base_url('admin/ajax_save_sub_bab'); ?>', new FormData(this), document.getElementById('btnSaveSubBab'), function () {
            modalSub.hide();
            window.location.reload();
        });
    });

    renderBabList();
    renderDetail();
});
</script>
