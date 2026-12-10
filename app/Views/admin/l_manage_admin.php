<style>
    .ls-1 { letter-spacing: 0.8px; }
    .font-weight-bolder { font-weight: 800 !important; }
    
    .border-radius-2xl { border-radius: 1.25rem !important; }
    .border-radius-lg { border-radius: 0.6rem !important; }
    .border-radius-md { border-radius: 0.4rem !important; }
    
    .bg-gray-100 { background-color: #f8fafc !important; }
    .bg-primary-soft { background-color: rgba(21, 70, 121, 0.08) !important; color: #154679 !important; }
    .bg-danger-soft { background-color: rgba(234, 6, 6, 0.08) !important; color: #ea0606 !important; }
    .bg-success-soft { background-color: rgba(45, 206, 137, 0.08) !important; color: #2dce89 !important; }
    .bg-info-soft { background-color: rgba(17, 205, 239, 0.08) !important; color: #11cdef !important; }
    
    .border-primary-soft { border: 1px solid rgba(21, 70, 121, 0.15) !important; }
    .border-danger-soft { border: 1px solid rgba(234, 6, 6, 0.15) !important; }
    .border-success-soft { border: 1px solid rgba(45, 206, 137, 0.15) !important; }
    .border-info-soft { border: 1px solid rgba(17, 205, 239, 0.15) !important; }

    .table td, .table th { border-color: #f1f1f1 !important; vertical-align: middle !important; font-size: var(--fs-md) !important; }
    .table thead th { border-bottom: 0 !important; font-size: var(--fs-xs) !important; }
    
    .avatar-sm {
        width: 32px;
        height: 32px;
    }
    
    .btn-icon-only {
        width: 34px;
        height: 34px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    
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
        background-color: #fff;
    }
    .input-group-alternative:focus-within {
        border-color: #154679 !important;
        box-shadow: 0 4px 12px rgba(21, 70, 121, 0.08) !important;
    }
    
    .divide-y > * + * { border-top-width: 1px; }
    .divide-gray-100 > * + * { border-color: #f1f1f1; }

    /* Alert Status Pencarian SSO Pegawai */
    .sso-status-alert {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        border-radius: 10px;
        font-size: 0.78rem;
        font-weight: 600;
        line-height: 1.4;
        margin-top: 8px;
    }
    .sso-status-alert.is-danger {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
    }
    .sso-status-alert.is-warning {
        background: #fffbeb;
        border: 1px solid #fde68a;
        color: #b45309;
    }
    .sso-status-alert.is-info {
        background: rgba(21, 70, 121, 0.06);
        border: 1px solid rgba(21, 70, 121, 0.16);
        color: #154679;
    }
    .sso-status-alert.is-success {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #15803d;
    }

    /* Pengaturan Metode Login (Pill Switch Tema AKSARA) */
    .login-method-pill {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 7px 12px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        cursor: pointer;
        user-select: none;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }
    .login-method-pill:hover {
        border-color: #cbd5e1;
        background: #ffffff;
    }
    .login-method-pill.is-active {
        background: rgba(21, 70, 121, 0.06);
        border-color: rgba(21, 70, 121, 0.25);
    }
    .login-method-pill .form-check-input {
        width: 2rem;
        height: 1.05rem;
        margin: 0;
        cursor: pointer;
        box-shadow: none !important;
    }
    .login-method-pill .form-check-input:checked {
        background-color: #154679;
        border-color: #154679;
    }
    .login-method-title {
        font-size: 0.8rem;
        font-weight: 700;
        color: #475569;
        line-height: 1.2;
    }
    .login-method-pill.is-active .login-method-title {
        color: #154679;
    }
    .login-method-sub {
        font-size: 0.7rem;
        font-weight: 500;
        color: #94a3b8;
        margin-left: 2px;
    }

    /* Pastikan flexbox container luar tidak mengompres kartu Manajemen Admin */
    .main-content {
        min-height: auto !important;
        padding-bottom: 12px !important;
    }
    .content-body {
        min-height: auto !important;
        flex: 1 0 auto !important;
    }
    body #wrapper #content #mainManageAdminCard {
        height: auto !important;
        max-height: calc(100vh - 90px) !important;
        min-height: 0 !important;
        display: flex;
        flex-direction: column;
        flex-shrink: 0 !important;
    }

    /* Kontainer scroll internal Manajemen Admin */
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

<?php if (!empty($is_superadmin)): ?>
<?php
    $isSsoBaruActive = !empty($login_methods['sso_baru']);
    $isSsoLamaActive = !empty($login_methods['sso_lama']);
    $isGoogleActive  = !empty($login_methods['google']);
    $isLocalActive   = !empty($login_methods['local']);
?>
<div class="card border-0 shadow-sm border-radius-2xl mb-3 flex-shrink-0">
    <div class="card-body py-2 px-4">
        <form id="formSsoMethods" action="<?= base_url('admin/save_login_methods'); ?>" method="post" class="d-flex align-items-center justify-content-between gap-3 flex-wrap py-1" onsubmit="return false;">
            <?= csrf_field(); ?>
            <div class="d-flex align-items-center gap-2">
                <span class="d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 30px; border-radius: 8px; background: rgba(21, 70, 121, 0.08); color: #154679;">
                    <i class="bi bi-shield-lock"></i>
                </span>
                <h6 class="mb-0 font-weight-bolder text-dark" style="font-size: 0.88rem;">Metode Login</h6>
                <span id="ssoSaveStatus" class="text-xs fw-semibold text-secondary ms-2"></span>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <label class="login-method-pill form-switch m-0 <?= $isSsoBaruActive ? 'is-active' : ''; ?>" for="chkSsoBaru">
                    <input class="form-check-input" type="checkbox" role="switch" id="chkSsoBaru" name="sso_baru" value="1" <?= $isSsoBaruActive ? 'checked' : ''; ?>>
                    <span id="labelSsoBaru">
                        <span class="login-method-title">SSO Baru</span><span class="login-method-sub">(accounts.bps.go.id)</span>
                    </span>
                </label>

                <label class="login-method-pill form-switch m-0 <?= $isSsoLamaActive ? 'is-active' : ''; ?>" for="chkSsoLama">
                    <input class="form-check-input" type="checkbox" role="switch" id="chkSsoLama" name="sso_lama" value="1" <?= $isSsoLamaActive ? 'checked' : ''; ?>>
                    <span id="labelSsoLama">
                        <span class="login-method-title">SSO Jateng</span><span class="login-method-sub">(apiconnect)</span>
                    </span>
                </label>

                <label class="login-method-pill form-switch m-0 <?= $isGoogleActive ? 'is-active' : ''; ?>" for="chkGoogleLogin">
                    <input class="form-check-input" type="checkbox" role="switch" id="chkGoogleLogin" name="google_login" value="1" <?= $isGoogleActive ? 'checked' : ''; ?>>
                    <span id="labelGoogleLogin">
                        <span class="login-method-title">Login Google</span>
                    </span>
                </label>

                <label class="login-method-pill form-switch m-0 <?= $isLocalActive ? 'is-active' : ''; ?>" for="chkLocalLogin">
                    <input class="form-check-input" type="checkbox" role="switch" id="chkLocalLogin" name="local_login" value="1" <?= $isLocalActive ? 'checked' : ''; ?>>
                    <span id="labelLocalLogin">
                        <span class="login-method-title">Login Lokal</span>
                    </span>
                </label>
            </div>
        </form>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('formSsoMethods');
    var chkBaru = document.getElementById('chkSsoBaru');
    var chkLama = document.getElementById('chkSsoLama');
    var chkGoogle = document.getElementById('chkGoogleLogin');
    var chkLocal = document.getElementById('chkLocalLogin');
    var lBaru = document.getElementById('labelSsoBaru');
    var lLama = document.getElementById('labelSsoLama');
    var lGoogle = document.getElementById('labelGoogleLogin');
    var lLocal = document.getElementById('labelLocalLogin');
    var statusEl = document.getElementById('ssoSaveStatus');
    var hideTimer = null;

    if (!form || !chkBaru || !chkLama || !chkGoogle || !chkLocal) return;

    var lastSaved = {
        baru: chkBaru.checked,
        lama: chkLama.checked,
        google: chkGoogle.checked,
        local: chkLocal.checked
    };

    function syncLabels() {
        [
            [chkBaru, lBaru],
            [chkLama, lLama],
            [chkGoogle, lGoogle],
            [chkLocal, lLocal]
        ].forEach(function (pair) {
            var pill = pair[0] ? pair[0].closest('.login-method-pill') : null;
            if (pill) {
                pill.classList.toggle('is-active', pair[0].checked);
            }
        });
    }

    function setChecksDisabled(disabled) {
        chkBaru.disabled = disabled;
        chkLama.disabled = disabled;
        chkGoogle.disabled = disabled;
        chkLocal.disabled = disabled;
    }

    function saveSsoCheckboxes() {
        syncLabels();

        if (hideTimer) {
            clearTimeout(hideTimer);
            hideTimer = null;
        }

        setChecksDisabled(true);
        if (statusEl) {
            statusEl.className = 'text-xs fw-semibold text-primary';
            statusEl.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Menyimpan...';
        }

        var fd = new FormData();
        var csrfName = '<?= esc(csrf_token(), 'js'); ?>';
        var csrfInput = form.querySelector('input[name="' + csrfName + '"]');
        if (csrfInput) {
            fd.append(csrfName, csrfInput.value);
        }
        fd.append('sso_baru', chkBaru.checked ? '1' : '');
        fd.append('sso_lama', chkLama.checked ? '1' : '');
        fd.append('google_login', chkGoogle.checked ? '1' : '');
        fd.append('local_login', chkLocal.checked ? '1' : '');

        fetch(form.action, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: fd
        })
        .then(function (res) {
            return res.json().then(function (data) {
                return { ok: res.ok, data: data };
            });
        })
        .then(function (result) {
            if (!result.ok || !result.data || result.data.status !== 'ok') {
                throw new Error((result.data && result.data.message) || 'Gagal menyimpan');
            }
            lastSaved.baru = chkBaru.checked;
            lastSaved.lama = chkLama.checked;
            lastSaved.google = chkGoogle.checked;
            lastSaved.local = chkLocal.checked;
            if (result.data.csrf_token && result.data.csrf_hash) {
                document.querySelectorAll('input[name="' + result.data.csrf_token + '"]').forEach(function (el) {
                    el.value = result.data.csrf_hash;
                });
            }
            if (statusEl) {
                statusEl.className = 'text-xs fw-semibold text-success';
                statusEl.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Tersimpan';
                hideTimer = setTimeout(function () {
                    statusEl.textContent = '';
                }, 2500);
            }
        })
        .catch(function (err) {
            chkBaru.checked = lastSaved.baru;
            chkLama.checked = lastSaved.lama;
            chkGoogle.checked = lastSaved.google;
            chkLocal.checked = lastSaved.local;
            syncLabels();
            if (statusEl) {
                statusEl.className = 'text-xs fw-semibold text-danger';
                statusEl.innerHTML = '<i class="bi bi-exclamation-circle-fill me-1"></i><span></span>';
                statusEl.lastChild.textContent = (err && err.message) ? err.message : 'Gagal menyimpan';
            }
        })
        .finally(function () {
            setChecksDisabled(false);
        });
    }

    chkBaru.addEventListener('change', saveSsoCheckboxes);
    chkLama.addEventListener('change', saveSsoCheckboxes);
    chkGoogle.addEventListener('change', saveSsoCheckboxes);
    chkLocal.addEventListener('change', saveSsoCheckboxes);
});
</script>
<?php endif; ?>

<!-- Consolidated Control Card -->
<div class="card border-0 shadow-sm border-radius-2xl mb-0" id="mainManageAdminCard" style="height: auto; max-height: calc(100vh - 90px); min-height: 0; display: flex; flex-direction: column; overflow: hidden; flex-shrink: 0;">
    <div class="card-header pb-3 pt-3 px-4 bg-white border-0 flex-shrink-0">
        <div class="row align-items-center g-3">
            <div class="col-lg-6">
                <div class="d-flex align-items-center gap-3">
                    <h4 class="mb-0 font-weight-bolder text-dark">Manajemen User</h4>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="d-flex align-items-center gap-2">
                    <form method="post" action="<?php echo base_URL(); ?>index.php/admin/manage_admin/cari" onsubmit="return false;" class="flex-grow-1">
                        <?= csrf_field() ?>
                        <div class="input-group input-group-sm flex-nowrap" style="height: 38px;">
                            <span class="input-group-text bg-light border-0 text-muted px-3" style="border-radius: 8px 0 0 8px; font-size: 0.82rem;"><i class="bi bi-search"></i></span>
                            <input type="text" id="inputSearchAdmin" class="form-control bg-light border-0 ps-0 pe-2" name="q" placeholder="Cari user..." style="border-radius: 0 8px 8px 0; font-size: 0.82rem; height: 38px; box-shadow: none;" autocomplete="off">
                        </div>
                    </form>
                    <button type="button" class="btn btn-sm px-3 mb-0 shadow-none d-inline-flex align-items-center justify-content-center gap-2 fw-bold" data-bs-toggle="modal" data-bs-target="#modalBulkUser" style="height: 38px; min-width: 132px; border-radius: 8px; font-size: 0.8rem; white-space: nowrap; background: #eef4fb; color: #154679; border: 1px solid #c9dcf0;">
                        <i class="bi bi-cloud-upload"></i> Bulk User
                    </button>
                    <button type="button" class="btn btn-primary btn-sm px-3 mb-0 shadow-none d-inline-flex align-items-center justify-content-center gap-2 fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambahPengguna" data-mode="add" style="height: 38px; min-width: 132px; border-radius: 8px; font-size: 0.8rem; white-space: nowrap; background-color: #154679; border: 1px solid #154679;">
                        <i class="bi bi-person-plus"></i> Tambah User
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card-body px-4 pt-0 pb-2 flex-grow-1 d-flex flex-column" style="min-height: 0; overflow: hidden;">
        <div class="table-responsive table-scroll-container flex-grow-1 rounded-3 border border-light" style="height: auto; min-height: 0; overflow-y: auto; overflow-x: auto;">
            <table class="table table-hover align-middle mb-0 table-sticky-header">
                <thead class="bg-gray-100">
                    <tr>
                        <th width="45" class="text-center py-3 text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ls-1">No</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ls-1">Informasi Akun</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ls-1">Nama & Identitas</th>
                        <th width="150" class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ls-1">Level Akses</th>
                        <th width="100" class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ls-1">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableAdminBody" class="divide-y divide-gray-100 bg-white">
                    <?php 
                    if (empty($data)) {
                        echo "<tr><td colspan='5' class='text-center py-5 text-secondary font-weight-bold opacity-5'><i class='bi bi-inbox fs-2 d-block mb-2'></i>Data admin tidak ditemukan</td></tr>";
                    } else {
                        $no = 1;
                        foreach ($data as $b) {
                    ?>
                    <tr class="hover:bg-gray-50 transition-colors admin-row">
                        <td class="text-center">
                            <span class="text-secondary text-sm admin-no"><?php echo $no; ?></span>
                        </td>
                        <td class="py-3">
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-sm bg-gray-100 rounded-circle overflow-hidden me-3 d-flex align-items-center justify-content-center flex-shrink-0">
                                    <?php if (!empty($b->foto)): ?>
                                        <img src="<?= esc($b->foto, 'attr'); ?>" alt="" class="w-100 h-100" style="object-fit: cover;" onerror="this.style.display='none';this.nextElementSibling.style.display='inline-block';">
                                        <i class="bi bi-person text-secondary" style="display: none;"></i>
                                    <?php else: ?>
                                        <i class="bi bi-person text-secondary"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="d-flex flex-column">
                                    <h6 class="mb-0 text-sm font-weight-bold text-dark"><?php echo esc($b->username); ?></h6>
                                    <p class="text-xxs text-secondary mb-0"><?php echo esc($b->email ?: '-'); ?></p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex flex-column">
                                <span class="text-sm font-weight-bold text-dark lh-sm"><?php echo esc($b->nama); ?></span>
                                <span class="text-xxs text-secondary mt-1 font-italic">NIP: <?php echo esc($b->nip ?: '-'); ?></span>
                            </div>
                        </td>
                        <td class="text-center">
                            <?php 
                                if($b->level == 'Super Admin') {
                                    $badge = 'bg-danger-soft text-danger border-danger-soft';
                                } else if($b->level == 'Admin') {
                                    $badge = 'bg-primary-soft text-primary border-primary-soft';
                                } else if($b->level == 'lo') {
                                    $badge = 'bg-success-soft text-success border-success-soft';
                                } else if($b->level == 'spv') {
                                    $badge = 'bg-info-soft text-info border-info-soft';
                                } else {
                                    $badge = 'bg-gray-100 text-secondary border-light';
                                }
                            ?>
                            <span class="badge badge-sm <?php echo $badge; ?> font-weight-bold px-3 py-2 border-radius-md border">
                                <?php echo strtoupper($b->level); ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <?php
                                $currentAdminId = (int) session()->get('admin_id');
                                $isSelf = ((int) $b->id === $currentAdminId);
                                $isTargetSuperAdmin = in_array(strtolower(trim((string) $b->level)), ['super admin', 'superadmin'], true);
                                $canEditTarget = !$isTargetSuperAdmin || $isSelf;
                                $canDeleteTarget = !$isTargetSuperAdmin && !$isSelf;
                            ?>
                            <div class="d-flex gap-1 justify-content-center">
                                <?php if ($canEditTarget): ?>
                                    <button type="button"
                                        class="btn btn-icon-only btn-outline-primary btn-sm border-radius-lg shadow-none btn-edit-admin"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalTambahPengguna"
                                        data-mode="edit"
                                        data-id="<?= (int) $b->id ?>"
                                        data-username="<?= esc($b->username, 'attr') ?>"
                                        data-nama="<?= esc($b->nama, 'attr') ?>"
                                        data-nip="<?= esc($b->nip ?? '', 'attr') ?>"
                                        data-email="<?= esc($b->email ?? '', 'attr') ?>"
                                        data-foto="<?= esc($b->foto ?? '', 'attr') ?>"
                                        data-unitkerja="<?= esc($b->id_unitkerja ?? '', 'attr') ?>"
                                        data-level="<?= esc($b->level ?? '', 'attr') ?>"
                                        data-self="<?= $isSelf ? '1' : '0' ?>"
                                        title="Edit Admin">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                <?php else: ?>
                                    <button type="button" class="btn btn-icon-only btn-outline-secondary btn-sm border-radius-lg shadow-none" disabled title="Akun sesama Super Admin dilindungi">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                <?php endif; ?>

                                <?php if ($canDeleteTarget): ?>
                                    <form method="post" action="<?= base_URL('index.php/admin/manage_admin/del/' . (int) $b->id) ?>" class="d-inline form-del-admin" data-name="<?= esc(($b->nama ?? '') !== '' ? $b->nama . ' (' . $b->username . ')' : ($b->username ?? 'user ini'), 'attr') ?>">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= (int) $b->id ?>">
                                        <button type="submit" class="btn btn-icon-only btn-outline-danger btn-sm border-radius-lg shadow-none" title="Hapus Admin">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <button type="button" class="btn btn-icon-only btn-outline-secondary btn-sm border-radius-lg shadow-none" disabled title="<?= $isSelf ? 'Akun sendiri tidak dapat dihapus' : 'Akun Super Admin tidak dapat dihapus' ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php 
                        $no++;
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
    // Instant Client-side Live Search across all loaded admin rows
    $("#inputSearchAdmin").on("input", function() {
        var value = $(this).val().toLowerCase().trim();
        var $rows = $("#tableAdminBody tr.admin-row");
        var visibleCount = 0;
        var num = 1;

        $rows.each(function() {
            var text = $(this).text().toLowerCase();
            if (text.indexOf(value) > -1) {
                $(this).show();
                $(this).find('.admin-no').text(num++);
                visibleCount++;
            } else {
                $(this).hide();
            }
        });
        
        // Show empty state if no matches
        if (visibleCount === 0 && value.length > 0) {
            if ($("#emptySearchState").length === 0) {
                $("#tableAdminBody").append('<tr id="emptySearchState"><td colspan="5" class="text-center py-5 text-secondary font-weight-bold opacity-7"><i class="bi bi-search fs-2 d-block mb-2 text-muted"></i>Tidak ada admin yang cocok dengan kata kunci</td></tr>');
            } else {
                $("#emptySearchState").show();
            }
        } else {
            $("#emptySearchState").hide();
        }
    });
});
</script>

<!-- Modal Pop-Up Tambah Pengguna (SSO BPS & Non-SSO) -->
<style>
    .modal-aksara .modal-content {
        border: 1px solid #eef2f6;
        border-radius: 1.25rem;
        overflow: hidden;
    }
    .modal-aksara .account-mode-pill {
        background-color: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }
    .modal-aksara .account-type-tab {
        color: #475569;
        background: transparent;
        border: none;
        border-radius: 9px !important;
        padding: 6px 14px;
        box-shadow: none !important;
        transition: all 0.2s ease;
    }
    .modal-aksara .account-type-tab:hover {
        color: #154679;
    }
    .modal-aksara .account-type-tab.active {
        background: linear-gradient(135deg, #154679 0%, #1e5b99 100%) !important;
        color: #ffffff !important;
        box-shadow: 0 3px 10px rgba(21, 70, 121, 0.22) !important;
    }
    .modal-aksara .sso-search-panel {
        background: linear-gradient(135deg, #f4f8fd 0%, #eef5fc 100%);
        border: 1px solid #d6e4f5;
        border-radius: 0.9rem;
    }
    .modal-aksara .sso-unified-bar {
        background-color: #ffffff;
        border: 1px solid #cbdcf0;
        border-radius: 12px;
        padding: 4px 5px 4px 8px;
        box-shadow: 0 2px 8px rgba(21, 70, 121, 0.05);
    }
    .modal-aksara .sso-unified-bar:focus-within {
        border-color: #154679;
        box-shadow: 0 4px 14px rgba(21, 70, 121, 0.1);
    }
    .modal-aksara .sso-by-select {
        width: auto;
        min-width: 118px;
        max-width: 130px;
        font-size: 0.85rem;
        cursor: pointer;
        padding-right: 1.75rem;
    }
    .modal-aksara .sso-bar-divider {
        width: 1px;
        height: 24px;
        background-color: #e2e8f0;
        flex-shrink: 0;
    }
    .modal-aksara #modalSsoPreview:hover {
        background-color: #f8fafc !important;
    }
    @media (min-width: 576px) {
        .modal-aksara .modal-dialog {
            max-width: 640px;
        }
    }
    .modal-aksara .role-card {
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
        background-color: #fff;
        padding: 0.6rem 0.75rem;
        text-align: left;
        transition: all 0.18s ease;
        cursor: pointer;
    }
    .modal-aksara .role-card:hover:not(:disabled) {
        border-color: #154679;
    }
    .modal-aksara .role-card.active {
        border: 2px solid #154679 !important;
        background-color: rgba(21, 70, 121, 0.05) !important;
    }
    .modal-aksara .role-card:disabled {
        opacity: 0.45;
        cursor: not-allowed;
        background-color: #f8fafc !important;
    }
    .modal-aksara .role-dot {
        width: 14px;
        height: 14px;
        border-radius: 50%;
        border: 1.5px solid #cbd5e1;
        background: #fff;
        flex-shrink: 0;
        transition: all 0.15s ease;
    }
    .modal-aksara .role-card.active .role-dot {
        border: 4px solid #154679;
    }
    #modalUnitkerjaWrap .select2-container--bootstrap-5 {
        width: 100% !important;
    }
    #modalUnitkerjaWrap .select2-container--bootstrap-5 .select2-selection {
        border: 0 !important;
        min-height: 38px !important;
        height: 38px !important;
        display: flex !important;
        align-items: center !important;
        font-size: 0.875rem !important;
        padding-left: 0.75rem !important;
        box-shadow: none !important;
    }
    #modalTambahPengguna .select2-container--bootstrap-5 .select2-dropdown {
        border-color: #cbd5e1 !important;
        border-radius: 0.6rem !important;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12) !important;
        overflow: hidden;
    }
    #modalTambahPengguna .select2-container--bootstrap-5 .select2-results__options {
        max-height: 220px !important;
    }
    #modalTambahPengguna .select2-container--bootstrap-5 .select2-results__option {
        font-size: 0.8rem !important;
        line-height: 1.35 !important;
        padding: 0.42rem 0.75rem !important;
    }
    #modalTambahPengguna .select2-container--bootstrap-5 .select2-search--dropdown {
        padding: 0.45rem !important;
    }
    #modalTambahPengguna .select2-container--bootstrap-5 .select2-search--dropdown .select2-search__field {
        font-size: 0.82rem !important;
        padding: 0.32rem 0.6rem !important;
        border-radius: 0.45rem !important;
    }
    #modalTambahPengguna .select2-container--bootstrap-5 .select2-results__option--highlighted,
    #modalBulkUser .select2-container--bootstrap-5 .select2-results__option--highlighted {
        background-color: #154679 !important;
        color: #fff !important;
    }
    #modalBulkUser .select2-container--bootstrap-5 {
        width: 100% !important;
        max-width: 100% !important;
    }
    #modalBulkUser .select2-container--bootstrap-5 .select2-selection--single {
        min-height: 32px !important;
        padding: 0.25rem 0.6rem !important;
        font-size: 0.78rem !important;
        border-radius: 8px !important;
        border-color: #cbd5e1 !important;
        background-color: #ffffff !important;
        overflow: hidden;
    }
    #modalBulkUser .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        font-size: 0.78rem !important;
        line-height: 1.4 !important;
        color: #0f172a !important;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        padding-right: 1.4rem !important;
    }
    #modalBulkUser .select2-container--bootstrap-5 .select2-results__option {
        font-size: 0.78rem !important;
        padding: 0.38rem 0.65rem !important;
    }
    #modalBulkUser .select2-container--bootstrap-5 .select2-search--dropdown .select2-search__field {
        font-size: 0.78rem !important;
        padding: 0.3rem 0.55rem !important;
        border-radius: 6px !important;
    }
    .aksara-select,
    .aksara-select::picker(select) {
        appearance: base-select;
    }
    .aksara-select {
        height: 32px;
        padding: 0 10px;
        border-radius: 8px;
        background-color: #ffffff;
        background-image: none;
        border: 1px solid #cbd5e1;
        font-size: 0.78rem;
        font-weight: 600;
        color: #0f172a;
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        cursor: pointer;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .aksara-select:hover {
        border-color: #94a3b8;
    }
    .aksara-select:focus-visible,
    .aksara-select:open {
        outline: none;
        border-color: #154679;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.12);
    }
    .aksara-select::picker-icon {
        color: #64748b;
        font-size: 0.72rem;
        transition: transform 0.2s ease, color 0.2s ease;
    }
    .aksara-select:open::picker-icon {
        transform: rotate(180deg);
        color: #154679;
    }
    .aksara-select::picker(select) {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 4px;
        margin-top: 4px;
        min-width: anchor-size(width);
        box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.18);
    }
    .aksara-select option {
        padding: 6px 10px;
        border-radius: 7px;
        font-size: 0.78rem;
        font-weight: 600;
        color: #334155;
        gap: 10px;
        cursor: pointer;
    }
    .aksara-select option:hover,
    .aksara-select option:focus-visible {
        background-color: #f1f5f9;
        color: #154679;
    }
    .aksara-select option:checked {
        background-color: rgba(21, 70, 121, 0.08);
        color: #154679;
        font-weight: 700;
    }
    .aksara-select option::checkmark {
        color: #154679;
        order: 1;
        margin-left: auto;
        font-size: 0.74rem;
    }
</style>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" integrity="sha384-OXVF05DQEe311p6ohU11NwlnX08FzMCsyoXzGOaL+83dKAb3qS17yZJxESl8YrJQ" crossorigin="anonymous" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" integrity="sha384-IrMr0LFnIMa9H6HhC5VVqVuWNEIwspnRLKQc0SUyPj4Cy4s02DiWDZEoJOo5WNK6" crossorigin="anonymous" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js" integrity="sha384-d3UHjPdzJkZuk5H3qKYMLRyWLAQBJbby2yr2Q58hXXtAGF8RSNO9jpLDlKKPv5v3" crossorigin="anonymous"></script>

<div class="modal fade modal-aksara" id="modalTambahPengguna" tabindex="-1" aria-labelledby="modalTambahPenggunaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <form action="<?= base_URL('index.php/admin/manage_admin/act_add'); ?>" method="post" accept-charset="utf-8" id="modalTambahUserForm" class="modal-content shadow-lg">
            <?= csrf_field() ?>
            <input type="hidden" name="idp" id="modalIdp" value="">
            <input type="hidden" name="account_type" id="modalAccountType" value="sso">
            <input type="hidden" name="foto" id="modalFoto" value="">

            <div class="modal-header bg-white border-bottom py-3 px-4" style="border-color: #e2e8f0 !important;">
                <div class="d-flex align-items-center">
                    <div class="d-flex align-items-center justify-content-center border-radius-lg me-3 text-white flex-shrink-0" style="width: 38px; height: 38px; background: linear-gradient(135deg, #154679 0%, #1e5b99 100%); box-shadow: 0 4px 12px rgba(21, 70, 121, 0.18);">
                        <i class="bi bi-person-plus-fill fs-5" id="modalHeaderIcon"></i>
                    </div>
                    <div>
                        <h5 class="modal-title mb-0 font-weight-bolder text-dark" id="modalTambahPenggunaLabel">Tambah User</h5>
                    </div>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body px-4 py-3">
                    <!-- Segmented Pill Switcher -->
                    <div class="account-mode-pill p-1 d-flex align-items-center gap-1 w-100 mb-3" id="modalAccountModePill" role="tablist" aria-label="Tipe Akun User">
                        <button type="button" id="modalTabSso" class="btn btn-sm fw-semibold account-type-tab flex-fill py-2 active">
                            SSO BPS
                        </button>
                        <button type="button" id="modalTabLocal" class="btn btn-sm fw-semibold account-type-tab flex-fill py-2">
                            Google
                        </button>
                    </div>

                    <!-- Pencarian Pegawai via REST API SSO BPS -->
                    <div id="modalSsoSearchBox" class="sso-search-panel p-3 mb-3">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-1 mb-2">
                            <span class="text-xs fw-bold text-dark">Tarik Data Pegawai BPS</span>
                            <span class="text-xxs text-secondary">Cari berdasarkan Username, NIP, atau Email</span>
                        </div>
                        <div id="modalSsoSearchAnchor" class="position-relative">
                            <div class="sso-unified-bar d-flex align-items-center">
                                <select id="modalSsoSearchBy" class="form-select border-0 bg-transparent fw-semibold text-dark sso-by-select" aria-label="Cari berdasarkan">
                                    <option value="username" selected>Username</option>
                                    <option value="nip">NIP</option>
                                    <option value="email">Email</option>
                                </select>
                                <div class="sso-bar-divider"></div>
                                <input type="text" id="modalSsoSearchInput" class="form-control border-0 bg-transparent shadow-none px-3 text-sm" placeholder="Masukkan username...">
                                <button type="button" id="modalBtnCariSso" class="btn btn-sm text-white px-3 fw-semibold border-radius-lg flex-shrink-0" style="background: linear-gradient(135deg, #154679 0%, #1e5b99 100%); height: 34px; font-size: 0.8rem;">
                                    <i class="bi bi-search me-1"></i> Tarik Data
                                </button>
                            </div>
                            <div id="modalSsoPreview" role="button" tabindex="0" class="d-none align-items-center justify-content-between gap-3 p-2 px-3 bg-white rounded-3 border shadow-lg" style="position: absolute; top: calc(100% + 6px); left: 0; right: 0; z-index: 1060; border-color: #cbd5e1 !important; cursor: pointer; transition: background-color 0.15s ease;">
                                <div class="d-flex align-items-center gap-3 overflow-hidden">
                                    <img id="modalSsoPreviewImg" src="" alt="Foto Pegawai" class="rounded-circle border flex-shrink-0" style="width: 42px; height: 42px; object-fit: cover; display: none;">
                                    <div id="modalSsoPreviewFallback" class="rounded-circle bg-light border d-flex align-items-center justify-content-center flex-shrink-0 text-secondary" style="width: 42px; height: 42px;">
                                        <i class="bi bi-person-fill"></i>
                                    </div>
                                    <div class="overflow-hidden">
                                        <div class="text-xs fw-bold text-dark text-truncate" id="modalSsoPreviewName"></div>
                                        <div class="text-xxs text-secondary text-truncate" id="modalSsoPreviewJob"></div>
                                        <div class="text-xxs text-muted text-truncate" id="modalSsoPreviewMeta"></div>
                                    </div>
                                </div>
                                <i class="bi bi-chevron-right text-muted flex-shrink-0"></i>
                            </div>
                        </div>
                        <div id="modalSsoSearchStatus" class="text-xxs mt-1 px-1"></div>
                        <div class="text-xxs text-secondary mt-2 px-1">Hanya pegawai BPS Prov. Jawa Tengah yang didaftarkan di sini yang dapat login menggunakan SSO.</div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Email</label>
                            <div class="input-group input-group-alternative border-radius-lg border border-gray-100 overflow-hidden shadow-none">
                                <span class="input-group-text bg-white border-0"><i class="bi bi-envelope" style="color: #154679 !important;"></i></span>
                                <input type="email" name="email" id="modalEmail" required class="form-control border-0 py-2 ps-1 text-sm bg-white" placeholder="nama@instansi.go.id">
                            </div>
                            <div id="modalGoogleBpsWarn" class="text-danger fw-semibold mt-1 ps-1 d-none" style="font-size: 0.72rem;">
                                Email @bps.go.id harus didaftarkan melalui tab SSO BPS.
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Asal Instansi</label>
                            <div id="modalUnitkerjaWrap" class="input-group input-group-alternative border-radius-lg border border-gray-100 overflow-hidden shadow-none bg-white">
                                <select name="unitkerja" id="modalUnitkerja" class="form-select border-0 py-2 text-sm" required>
                                    <option value="">- Pilih Instansi -</option>
                                    <?php
                                    $dbModal = \Config\Database::connect();
                                    $unitkerjaModal = $dbModal->query("SELECT * FROM m_unitkerja ORDER BY unitkerja_ind")->getResultArray();
                                    $hasBpsModal = false;
                                    foreach ($unitkerjaModal as $ukRow) {
                                        if (strtolower((string) $ukRow['id_unitkerja']) === 'bps') {
                                            $hasBpsModal = true;
                                        }
                                        echo "<option value='" . esc($ukRow['id_unitkerja'], 'attr') . "'>" . esc($ukRow['unitkerja_ind']) . "</option>";
                                    }
                                    if (!$hasBpsModal) {
                                        echo "<option value='bps' selected>BPS Provinsi Jawa Tengah</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div id="modalUnitkerjaSsoWrap" class="input-group input-group-alternative border-radius-lg border border-gray-100 overflow-hidden shadow-none bg-light" style="display: none;">
                                <input type="text" id="modalUnitkerjaSsoText" class="form-control border-0 py-2 px-3 text-sm bg-light text-dark fw-semibold" value="" readonly>
                                <input type="hidden" name="unitkerja" id="modalUnitkerjaSsoVal" value="bps" disabled>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="d-flex align-items-center justify-content-between ps-1 mb-1">
                                <label class="form-label text-xs fw-bold text-dark mb-0">Nama Lengkap</label>
                                <span id="modalNamaAutoSyncBadge" class="badge bg-primary-soft text-primary d-none" style="font-size: 0.68rem;">Auto-Sync</span>
                            </div>
                            <div class="input-group input-group-alternative border-radius-lg border border-gray-100 overflow-hidden shadow-none">
                                <span class="input-group-text bg-white border-0"><i class="bi bi-person" style="color: #154679 !important;"></i></span>
                                <input type="text" name="nama" id="modalNama" required class="form-control border-0 py-2 ps-1 text-sm bg-white" placeholder="Masukkan nama lengkap...">
                            </div>
                            <div id="modalNamaAutoSyncHint" class="d-none mt-2 d-flex align-items-start gap-2 rounded-3 border px-3 py-2 text-secondary" style="background: #f8fafc; border-color: #e2e8f0 !important; font-size: 0.74rem; line-height: 1.45;">
                                <i class="bi bi-info-circle flex-shrink-0" style="color: #154679; font-size: 0.9rem; margin-top: 1px;"></i>
                                <span>Jika Nama Lengkap dikosongkan, sistem otomatis mengisi nama &amp; foto profil dari akun Google saat login pertama kali.</span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Username</label>
                            <div class="input-group input-group-alternative border-radius-lg border border-gray-100 overflow-hidden shadow-none">
                                <span class="input-group-text bg-white border-0"><i class="bi bi-at" style="color: #154679 !important;"></i></span>
                                <input type="text" name="username" id="modalUsername" required class="form-control border-0 py-2 ps-1 text-sm bg-white" placeholder="Masukkan username...">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">NIP <span id="modalNipOptLabel" class="text-muted fw-normal d-none">(Opsional)</span></label>
                            <div class="input-group input-group-alternative border-radius-lg border border-gray-100 overflow-hidden shadow-none">
                                <span class="input-group-text bg-white border-0"><i class="bi bi-upc" style="color: #154679 !important;"></i></span>
                                <input type="text" name="nip" id="modalNip" required class="form-control border-0 py-2 ps-1 text-sm bg-white" placeholder="Masukkan NIP...">
                            </div>
                        </div>

                        <div class="col-12" id="modalPasswordRow" style="display: none;">
                            <div class="row g-3 w-100 m-0">
                                <div class="col-md-6 ps-0">
                                    <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Password <span class="text-muted fw-normal">(Opsional)</span></label>
                                    <div class="input-group input-group-alternative border-radius-lg border border-gray-100 overflow-hidden shadow-none">
                                        <span class="input-group-text bg-white border-0"><i class="bi bi-key" style="color: #154679 !important;"></i></span>
                                        <input type="password" name="password" id="modalPassword" class="form-control border-0 py-2 ps-1 text-sm bg-white" placeholder="Kosongkan untuk login Google">
                                    </div>
                                </div>
                                <div class="col-md-6 pe-0">
                                    <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Confirm Password</label>
                                    <div class="input-group input-group-alternative border-radius-lg border border-gray-100 overflow-hidden shadow-none">
                                        <span class="input-group-text bg-white border-0"><i class="bi bi-shield-check" style="color: #154679 !important;"></i></span>
                                        <input type="password" name="password2" id="modalPassword2" class="form-control border-0 py-2 ps-1 text-sm bg-white" placeholder="Ulangi jika isi password">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12" id="modalEditPassHint" style="display: none;">
                            <div class="alert bg-gray-50 border-0 py-1 px-2 border-radius-lg mb-0">
                                <span class="text-xxs text-secondary"><i class="bi bi-info-circle-fill text-warning me-1"></i>Biarkan <strong>'-'</strong> jika tidak ingin mengubah password lama.</span>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Level Akses</label>
                            <input type="hidden" name="level" id="modalLevel" value="lo">
                            <div class="row g-2" id="modalRoleCards">
                                <?php
                                $roleCardDefs = [
                                    'Super Admin' => 'Akses penuh sistem, kelola user, SSO & Matching PDF.',
                                    'Admin'       => 'Kelola master tabel, instansi, verifikasi & publish DDA.',
                                    'lo'          => 'Verifikasi (ACC) data DDA dan pantau instansi binaan.',
                                    'walidata'    => 'Input/lihat data DDA dan ajukan usulan tabel instansi.',
                                ];
                                foreach ($roleCardDefs as $rVal => $rDesc):
                                    $rTitle = ($rVal === 'lo') ? 'LO' : (($rVal === 'walidata') ? 'Walidata' : $rVal);
                                ?>
                                    <div class="col-sm-6">
                                        <button type="button" class="role-card w-100 h-100<?= $rVal === 'lo' ? ' active' : '' ?>" data-role="<?= esc($rVal, 'attr') ?>">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <span class="text-xs fw-bold text-dark"><?= esc($rTitle) ?></span>
                                                <span class="role-dot"></span>
                                            </div>
                                            <div class="text-xxs text-secondary mt-1 lh-sm"><?= esc($rDesc) ?></div>
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-white border-top px-4 py-2 justify-content-between" style="border-color: #f1f5f9 !important;">
                    <button type="button" class="btn btn-light btn-sm border text-secondary px-3 mb-0 shadow-none" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" id="modalSubmitBtn" class="btn text-white btn-sm border-radius-lg px-4 py-2 mb-0" style="background: linear-gradient(135deg, #154679 0%, #1e5b99 100%); box-shadow: 0 4px 12px rgba(21, 70, 121, 0.2);">
                        <i class="bi bi-check2-circle me-1"></i> Simpan User
                    </button>
                </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modalEl = document.getElementById('modalTambahPengguna');
    if (!modalEl) return;

    var formEl = document.getElementById('modalTambahUserForm');
    var accountType = document.getElementById('modalAccountType');
    var tabSso = document.getElementById('modalTabSso');
    var tabLocal = document.getElementById('modalTabLocal');
    var searchBox = document.getElementById('modalSsoSearchBox');
    var searchBy = document.getElementById('modalSsoSearchBy');
    var searchInput = document.getElementById('modalSsoSearchInput');
    var searchBtn = document.getElementById('modalBtnCariSso');
    var searchStatus = document.getElementById('modalSsoSearchStatus');
    var passRow = document.getElementById('modalPasswordRow');
    var passIn = document.getElementById('modalPassword');
    var pass2In = document.getElementById('modalPassword2');
    var editPassHint = document.getElementById('modalEditPassHint');
    var unitWrap = document.getElementById('modalUnitkerjaWrap');
    var unitSsoWrap = document.getElementById('modalUnitkerjaSsoWrap');
    var unitSsoText = document.getElementById('modalUnitkerjaSsoText');
    var unitSsoVal = document.getElementById('modalUnitkerjaSsoVal');
    var unitSel = document.getElementById('modalUnitkerja');
    var levelSel = document.getElementById('modalLevel');
    var nipIn = document.getElementById('modalNip');
    var usernameIn = document.getElementById('modalUsername');
    var namaIn = document.getElementById('modalNama');
    var emailIn = document.getElementById('modalEmail');
    var fotoIn = document.getElementById('modalFoto');
    var previewBox = document.getElementById('modalSsoPreview');
    var previewImg = document.getElementById('modalSsoPreviewImg');
    var previewFallback = document.getElementById('modalSsoPreviewFallback');
    var previewName = document.getElementById('modalSsoPreviewName');
    var previewJob = document.getElementById('modalSsoPreviewJob');
    var previewMeta = document.getElementById('modalSsoPreviewMeta');
    var pendingSsoData = null;
    var idpIn = document.getElementById('modalIdp');
    var titleEl = document.getElementById('modalTambahPenggunaLabel');
    var headerIcon = document.getElementById('modalHeaderIcon');
    var modePill = document.getElementById('modalAccountModePill');
    var submitBtn = document.getElementById('modalSubmitBtn');
    var currentModalMode = 'add';
    var addActionUrl = '<?= base_URL('index.php/admin/manage_admin/act_add'); ?>';
    var editActionUrl = '<?= base_URL('index.php/admin/manage_admin/act_edt'); ?>';

    if (window.jQuery && $.fn.select2 && unitSel) {
        $(unitSel).select2({
            theme: 'bootstrap-5',
            dropdownParent: $(modalEl),
            width: '100%',
            placeholder: '- Pilih Instansi -',
            allowClear: false
        }).on('select2:open', function () {
            var sf = document.querySelector('#modalTambahPengguna .select2-search__field');
            if (sf) sf.focus();
        });
    }

    function syncUnitSelect2() {
        if (window.jQuery && $.fn.select2 && unitSel) {
            $(unitSel).trigger('change.select2');
        }
    }

    function updateModalPlaceholder() {
        if (!searchInput || !searchBy) return;
        var map = {
            username: 'Masukkan username...',
            nip: 'Masukkan NIP...',
            email: 'Masukkan email...'
        };
        searchInput.placeholder = map[searchBy.value] || map.username;
    }

    function renderRoleCards(selectedVal, onlyWalidata, lockSelf) {
        if (!levelSel) return;
        levelSel.value = selectedVal || 'lo';
        var roleCardsWrap = document.getElementById('modalRoleCards');
        if (roleCardsWrap) {
            roleCardsWrap.querySelectorAll('.role-card').forEach(function (card) {
                var rVal = card.getAttribute('data-role');
                var isSelected = (rVal === levelSel.value);
                var isDisabled = (onlyWalidata && rVal !== 'walidata') || (lockSelf && !isSelected);
                card.disabled = isDisabled;
                card.classList.toggle('active', isSelected);
                card.title = lockSelf ? 'Level akun sendiri tidak dapat diubah' : '';
            });
        }
    }

    var roleCardsWrapEl = document.getElementById('modalRoleCards');
    if (roleCardsWrapEl && !roleCardsWrapEl.dataset.bound) {
        roleCardsWrapEl.dataset.bound = '1';
        roleCardsWrapEl.addEventListener('click', function (ev) {
            var card = ev.target.closest('.role-card');
            if (!card || card.disabled) return;
            var rVal = card.getAttribute('data-role');
            renderRoleCards(rVal, false, false);
        });
    }

    function setModalMode(mode) {
        var isSso = (mode === 'sso');
        if (accountType) accountType.value = isSso ? 'sso' : 'local';
        if (tabSso) tabSso.classList.toggle('active', isSso);
        if (tabLocal) tabLocal.classList.toggle('active', !isSso);
        if (searchBox) searchBox.style.display = isSso ? 'block' : 'none';
        if (passRow) passRow.style.display = (currentModalMode === 'edit' && !isSso) ? 'flex' : 'none';
        if (passIn) passIn.required = false;
        if (pass2In) pass2In.required = false;
        if (emailIn) {
            emailIn.required = !isSso;
            emailIn.placeholder = '';
        }
        if (nipIn) nipIn.required = isSso;
        if (namaIn) namaIn.required = isSso;
        var namaAutoBadge = document.getElementById('modalNamaAutoSyncBadge');
        var namaAutoHint = document.getElementById('modalNamaAutoSyncHint');
        var nipOptLabel = document.getElementById('modalNipOptLabel');
        var bpsWarnEl = document.getElementById('modalGoogleBpsWarn');
        if (namaAutoBadge) namaAutoBadge.classList.toggle('d-none', isSso || currentModalMode !== 'add');
        if (namaAutoHint) namaAutoHint.classList.toggle('d-none', isSso || currentModalMode !== 'add');
        if (nipOptLabel) nipOptLabel.classList.toggle('d-none', isSso);
        if (bpsWarnEl && isSso) bpsWarnEl.classList.add('d-none');

        if (unitWrap && unitSsoWrap && unitSel && unitSsoVal) {
            if (isSso) {
                unitWrap.style.display = 'none';
                unitSel.disabled = true;
                unitSel.required = false;
                unitSsoWrap.style.display = 'flex';
                unitSsoVal.disabled = false;
            } else {
                unitWrap.style.display = 'flex';
                unitSel.disabled = false;
                unitSel.required = true;
                unitSsoWrap.style.display = 'none';
                unitSsoVal.disabled = true;
                if (unitSel.value === 'bps') {
                    unitSel.value = '';
                }
                syncUnitSelect2();
                if (fotoIn) fotoIn.value = '';
                if (previewBox) {
                    previewBox.classList.add('d-none');
                    previewBox.classList.remove('d-flex');
                }
            }
        }
        if (levelSel) {
            var targetRole = isSso ? ((levelSel.value === '' || levelSel.value === 'walidata') ? 'lo' : levelSel.value) : (levelSel.value || 'walidata');
            renderRoleCards(targetRole, false, false);
        }
    }

    if (searchBy) searchBy.addEventListener('change', updateModalPlaceholder);
    if (tabSso) tabSso.addEventListener('click', function () { setModalMode('sso'); });
    if (tabLocal) tabLocal.addEventListener('click', function () { setModalMode('local'); });

    var userEditedModalUsername = false;
    if (usernameIn) {
        usernameIn.addEventListener('input', function () {
            userEditedModalUsername = usernameIn.value.trim() !== '';
        });
    }
    if (emailIn) {
        emailIn.addEventListener('input', function () {
            var isGoogleMode = accountType && accountType.value !== 'sso';
            var val = emailIn.value.trim().toLowerCase();
            var bpsWarnEl = document.getElementById('modalGoogleBpsWarn');
            if (bpsWarnEl) {
                bpsWarnEl.classList.toggle('d-none', !(isGoogleMode && val.endsWith('@bps.go.id')));
            }
            if (isGoogleMode && currentModalMode === 'add' && usernameIn && !userEditedModalUsername) {
                usernameIn.value = val.split('@')[0].replace(/[^a-z0-9._-]/g, '');
            }
        });
    }

    function setSearchStatus(type, text) {
        if (!searchStatus) return;
        if (!type || !text) {
            searchStatus.innerHTML = '';
            return;
        }
        var icons = {
            danger: 'bi-exclamation-octagon-fill',
            warning: 'bi-exclamation-triangle-fill',
            info: 'bi-hourglass-split',
            success: 'bi-check-circle-fill'
        };
        var box = document.createElement('div');
        box.className = 'sso-status-alert is-' + type;
        var ic = document.createElement('i');
        ic.className = 'bi ' + (icons[type] || icons.info) + ' flex-shrink-0';
        var span = document.createElement('span');
        span.textContent = text;
        box.appendChild(ic);
        box.appendChild(span);
        searchStatus.innerHTML = '';
        searchStatus.appendChild(box);
    }

    function doModalSearch() {
        var q = searchInput ? searchInput.value.trim() : '';
        var by = searchBy ? searchBy.value : 'auto';
        if (!q) {
            setSearchStatus('danger', 'Masukkan kata kunci pencarian terlebih dahulu.');
            return;
        }
        if (searchBtn) searchBtn.disabled = true;
        setSearchStatus('info', 'Mencari data pegawai di SSO BPS...');

        fetch('<?= base_url('admin/ajax_cari_pegawai_sso'); ?>?q=' + encodeURIComponent(q) + '&by=' + encodeURIComponent(by), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (res) { return res.json(); })
        .then(function (json) {
            if (json && json.status === 'ok' && json.data) {
                var d = json.data;
                pendingSsoData = d;
                if (previewBox) {
                    previewBox.classList.remove('d-none');
                    previewBox.classList.add('d-flex');
                    if (previewName) previewName.textContent = d.nama || d.username || '';
                    if (previewJob) {
                        previewJob.textContent = d.jabatan || '';
                        previewJob.style.display = d.jabatan ? 'block' : 'none';
                    }
                    if (previewMeta) {
                        var metaParts = [];
                        if (d.nip) metaParts.push(d.nip);
                        if (d.email) metaParts.push(d.email);
                        previewMeta.textContent = metaParts.join(' · ');
                    }
                    if (previewImg && previewFallback) {
                        if (d.foto) {
                            var showPhoto = function () {
                                previewImg.style.display = 'block';
                                previewFallback.classList.remove('d-flex');
                                previewFallback.classList.add('d-none');
                            };
                            var showFallback = function () {
                                previewImg.style.display = 'none';
                                previewFallback.classList.remove('d-none');
                                previewFallback.classList.add('d-flex');
                            };
                            previewImg.onload = showPhoto;
                            previewImg.onerror = showFallback;
                            previewImg.src = d.foto;
                            if (previewImg.complete && previewImg.naturalWidth > 0) {
                                showPhoto();
                            }
                        } else {
                            previewImg.src = '';
                            previewImg.style.display = 'none';
                            previewFallback.classList.remove('d-none');
                            previewFallback.classList.add('d-flex');
                        }
                    }
                }
                if (searchStatus) searchStatus.innerHTML = '';
            } else {
                pendingSsoData = null;
                var msg = (json && json.message) ? json.message : 'Pegawai tidak ditemukan.';
                if (fotoIn) fotoIn.value = '';
                if (previewBox) {
                    previewBox.classList.add('d-none');
                    previewBox.classList.remove('d-flex');
                }
                if (json && json.status === 'not_allowed') {
                    setSearchStatus('danger', msg);
                } else {
                    setSearchStatus('warning', msg + ' Kolom tetap dapat diisi manual.');
                }
            }
        })
        .catch(function () {
            setSearchStatus('warning', 'Gagal menghubungi API SSO. Silakan isi data secara manual.');
        })
        .finally(function () {
            if (searchBtn) searchBtn.disabled = false;
        });
    }

    function applyPendingSsoData() {
        if (!pendingSsoData) return;
        var d = pendingSsoData;
        if (usernameIn && d.username) usernameIn.value = d.username;
        if (namaIn && d.nama) namaIn.value = d.nama;
        if (nipIn && d.nip) nipIn.value = d.nip;
        if (emailIn && d.email) emailIn.value = d.email;
        if (fotoIn) fotoIn.value = d.foto || '';
        if (unitSsoText && d.instansi_label) {
            unitSsoText.value = d.instansi_label;
        }
        if (previewBox) {
            previewBox.classList.add('d-none');
            previewBox.classList.remove('d-flex');
        }
        setSearchStatus('success', 'Data pegawai terpilih dan diisikan ke form.');
        pendingSsoData = null;
    }

    if (previewBox) {
        previewBox.addEventListener('click', applyPendingSsoData);
        previewBox.addEventListener('keydown', function (ev) {
            if (ev.key === 'Enter' || ev.key === ' ') {
                ev.preventDefault();
                applyPendingSsoData();
            }
        });
    }

    var searchAnchor = document.getElementById('modalSsoSearchAnchor');
    document.addEventListener('click', function (ev) {
        if (previewBox && searchAnchor && !searchAnchor.contains(ev.target)) {
            previewBox.classList.add('d-none');
            previewBox.classList.remove('d-flex');
        }
    });

    if (searchBtn) searchBtn.addEventListener('click', doModalSearch);
    if (searchInput) {
        searchInput.addEventListener('keydown', function (ev) {
            if (ev.key === 'Enter') {
                ev.preventDefault();
                doModalSearch();
            }
        });
    }

    modalEl.addEventListener('show.bs.modal', function (event) {
        var btn = event.relatedTarget;
        currentModalMode = (btn && btn.dataset && btn.dataset.mode === 'edit') ? 'edit' : 'add';

        if (formEl) formEl.reset();
        userEditedModalUsername = false;
        pendingSsoData = null;
        if (fotoIn) fotoIn.value = '';
        if (previewBox) {
            previewBox.classList.add('d-none');
            previewBox.classList.remove('d-flex');
        }
        if (unitSsoText) unitSsoText.value = '';
        if (searchInput) searchInput.value = '';
        if (searchStatus) searchStatus.innerHTML = '';
        if (searchBy) searchBy.value = 'username';
        if (unitSel) {
            Array.prototype.slice.call(unitSel.querySelectorAll('option[data-temp-unitkerja="1"]')).forEach(function (opt) {
                opt.remove();
            });
        }
        if (levelSel) {
            levelSel.value = 'lo';
            document.querySelectorAll('#modalRoleCards .role-card').forEach(function (card) {
                card.disabled = false;
                card.title = '';
                card.classList.toggle('active', card.getAttribute('data-role') === 'lo');
            });
        }

        if (currentModalMode === 'edit' && btn) {
            if (formEl) formEl.action = editActionUrl;
            if (idpIn) idpIn.value = btn.dataset.id || '';
            if (titleEl) titleEl.textContent = 'Edit User';
            if (headerIcon) headerIcon.className = 'bi bi-pencil-square fs-5';
            if (modePill) modePill.style.setProperty('display', 'none', 'important');
            if (searchBox) searchBox.style.display = 'none';
            var namaAutoBadge = document.getElementById('modalNamaAutoSyncBadge');
            var namaAutoHint = document.getElementById('modalNamaAutoSyncHint');
            var bpsWarnEl = document.getElementById('modalGoogleBpsWarn');
            if (namaAutoBadge) namaAutoBadge.classList.add('d-none');
            if (namaAutoHint) namaAutoHint.classList.add('d-none');
            if (bpsWarnEl) bpsWarnEl.classList.add('d-none');
            if (passRow) passRow.style.display = 'flex';
            if (editPassHint) editPassHint.style.display = 'block';
            if (passIn) {
                passIn.value = '-';
                passIn.required = true;
            }
            if (pass2In) {
                pass2In.value = '-';
                pass2In.required = true;
            }
            if (nipIn) {
                nipIn.value = btn.dataset.nip || '';
                nipIn.required = false;
            }
            if (usernameIn) usernameIn.value = btn.dataset.username || '';
            if (namaIn) namaIn.value = btn.dataset.nama || '';
            if (emailIn) emailIn.value = btn.dataset.email || '';
            if (fotoIn) fotoIn.value = btn.dataset.foto || '';

            if (unitWrap && unitSsoWrap && unitSel && unitSsoVal) {
                unitWrap.style.display = 'flex';
                unitSel.disabled = false;
                unitSel.required = true;
                unitSsoWrap.style.display = 'none';
                unitSsoVal.disabled = true;
            }

            if (unitSel) {
                var ukVal = btn.dataset.unitkerja || '';
                unitSel.value = ukVal;
                if (ukVal !== '' && unitSel.value !== ukVal) {
                    var tempOpt = document.createElement('option');
                    tempOpt.value = ukVal;
                    tempOpt.textContent = 'Instansi Tidak Ditemukan (' + ukVal + ')';
                    tempOpt.setAttribute('data-temp-unitkerja', '1');
                    unitSel.appendChild(tempOpt);
                    unitSel.value = ukVal;
                }
                syncUnitSelect2();
            }
            if (levelSel) {
                var editRole = btn.dataset.level || 'lo';
                var lockSelf = (btn.dataset.self === '1');
                renderRoleCards(editRole, false, lockSelf);
            }
            if (submitBtn) submitBtn.innerHTML = '<i class="bi bi-check2-circle me-2"></i> Simpan Perubahan';
        } else {
            if (formEl) formEl.action = addActionUrl;
            if (idpIn) idpIn.value = '';
            if (titleEl) titleEl.textContent = 'Tambah User';
            if (headerIcon) headerIcon.className = 'bi bi-person-plus-fill fs-5';
            if (modePill) modePill.style.removeProperty('display');
            if (editPassHint) editPassHint.style.display = 'none';
            if (submitBtn) submitBtn.innerHTML = '<i class="bi bi-check2-circle me-1"></i> Simpan User';
            updateModalPlaceholder();
            setModalMode('sso');
        }
    });

    modalEl.addEventListener('shown.bs.modal', function () {
        if (currentModalMode === 'add' && searchInput) {
            searchInput.focus();
        } else if (usernameIn) {
            usernameIn.focus();
        }
    });
});
</script>

<!-- Modal Bulk Tambah User SSO -->
<div class="modal fade modal-aksara" id="modalBulkUser" tabindex="-1" aria-labelledby="modalBulkUserLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" style="max-width: min(1140px, calc(100vw - 2rem));">
        <form id="modalBulkUserForm" class="modal-content shadow-lg" onsubmit="return false;">
            <?= csrf_field() ?>
            <div class="modal-header bg-white border-bottom py-3 px-4" style="border-color: #e2e8f0 !important;">
                <div class="d-flex align-items-center">
                    <div class="d-flex align-items-center justify-content-center border-radius-lg me-3 text-white flex-shrink-0" style="width: 38px; height: 38px; background: linear-gradient(135deg, #154679 0%, #1e5b99 100%); box-shadow: 0 4px 12px rgba(21, 70, 121, 0.18);">
                        <i class="bi bi-file-earmark-spreadsheet fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title mb-0 font-weight-bolder text-dark" id="modalBulkUserLabel">Bulk Tambah User</h5>
                    </div>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body px-4 py-3">
                <!-- Step 1: Upload Excel -->
                <div id="bulkStep1">
                    <div class="account-mode-pill p-1 d-flex align-items-center gap-1 w-100 mb-3" role="tablist" aria-label="Tipe Bulk User">
                        <button type="button" id="bulkTabSso" class="btn btn-sm fw-semibold account-type-tab flex-fill py-2 active">
                            SSO BPS
                        </button>
                        <button type="button" id="bulkTabGoogle" class="btn btn-sm fw-semibold account-type-tab flex-fill py-2">
                            Google
                        </button>
                    </div>

                    <div class="p-3 rounded-3 border bg-light mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <div class="text-xs fw-bold text-dark" id="bulkTemplateTitle">Template Excel Daftar NIP</div>
                            <div class="text-xxs text-secondary" id="bulkTemplateDesc">Kolom A berisi NIP pegawai (9 atau 18 digit), maksimal 50 baris per proses.</div>
                        </div>
                        <a id="bulkTemplateLink" href="<?= base_url('admin/template_bulk_user'); ?>" class="btn btn-sm btn-outline-primary border-radius-lg mb-0">
                            <i class="bi bi-download me-1"></i> Download Template (.xlsx)
                        </a>
                    </div>

                    <div class="mb-2">
                        <label class="form-label text-xs fw-bold text-dark mb-1" for="bulkExcelFile">Pilih File Excel (.xlsx)</label>
                        <input type="file" id="bulkExcelFile" name="file_excel" accept=".xlsx" class="form-control form-control-sm">
                    </div>

                    <div class="text-xxs text-secondary" id="bulkStep1Hint">
                        Hanya pegawai BPS Prov. Jawa Tengah yang terdaftar di direktori SSO yang akan diproses pada tahap preview.
                    </div>

                    <div id="bulkUploadError" class="alert alert-danger py-2 px-3 text-xs mt-3 mb-0 d-none"></div>
                </div>

                <!-- Step 2: Preview & Atur Role -->
                <div id="bulkStep2" class="d-none">
                    <div id="bulkRoleChangeAlert" class="d-none align-items-center gap-2 py-2 px-3 mb-3 text-xs" style="background: #fffbeb; border: 1px solid #fde68a; color: #92400e; border-radius: 10px;" role="alert">
                        <i class="bi bi-exclamation-circle flex-shrink-0" style="color: #d97706;"></i>
                        <span id="bulkRoleChangeAlertText"></span>
                    </div>

                    <div id="bulkSaveError" class="alert alert-danger py-2 px-3 text-xs d-none mb-3"></div>

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div class="d-flex flex-wrap align-items-center gap-2" id="bulkSummaryBadges"></div>
                        <div class="d-flex align-items-center gap-2">
                            <label class="text-xs fw-bold text-dark mb-0 text-nowrap" for="bulkApplyAllRole">Terapkan Role ke Semua:</label>
                            <select id="bulkApplyAllRole" class="aksara-select" style="width: 170px;">
                                <button type="button"><selectedcontent></selectedcontent></button>
                                <option value="">- Pilih Role -</option>
                                <option value="Super Admin">SUPER ADMIN</option>
                                <option value="Admin">ADMIN</option>
                                <option value="lo">LO</option>
                                <option value="walidata">WALIDATA</option>
                            </select>
                        </div>
                    </div>

                    <div class="table-responsive rounded-3 border" style="max-height: 360px; overflow-y: auto; overflow-x: hidden;">
                        <table class="table table-sm table-hover align-middle mb-0" style="table-layout: fixed; width: 100%;">
                            <thead class="bg-light sticky-top">
                                <tr>
                                    <th class="text-center py-2" style="width: 44px;">
                                        <input type="checkbox" class="form-check-input" id="bulkCheckAll" title="Pilih semua baris yang dapat disimpan">
                                    </th>
                                    <th class="text-xxs text-uppercase text-secondary fw-bold py-2" id="bulkColUserTh" style="width: auto;">Pegawai</th>
                                    <th class="text-xxs text-uppercase text-secondary fw-bold py-2 d-none" id="bulkColInstansiTh" style="width: auto;">Asal Instansi</th>
                                    <th class="text-xxs text-uppercase text-secondary fw-bold py-2" style="width: 175px;">Status</th>
                                    <th class="text-xxs text-uppercase text-secondary fw-bold py-2" style="width: 175px;">Level Akses</th>
                                </tr>
                            </thead>
                            <tbody id="bulkPreviewBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-white border-top px-4 py-2 justify-content-between" style="border-color: #e2e8f0 !important;">
                <div>
                    <button type="button" id="btnBulkCancel" class="btn btn-light btn-sm border text-secondary px-3 mb-0 shadow-none" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="button" id="btnBulkBack" class="btn btn-light btn-sm border text-secondary px-3 mb-0 shadow-none d-none">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </button>
                </div>
                <div>
                    <button type="button" id="btnBulkPreview" class="btn text-white btn-sm border-radius-lg px-4 py-2 mb-0" style="background: linear-gradient(135deg, #154679 0%, #1e5b99 100%);">
                        <i class="bi bi-search me-1"></i> Tarik Data &amp; Preview
                    </button>
                    <button type="button" id="btnBulkSave" class="btn text-white btn-sm border-radius-lg px-4 py-2 mb-0 d-none" style="background: linear-gradient(135deg, #154679 0%, #1e5b99 100%);">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Terpilih
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var bulkModalEl = document.getElementById('modalBulkUser');
    if (!bulkModalEl) return;

    var bulkForm = document.getElementById('modalBulkUserForm');
    var step1El = document.getElementById('bulkStep1');
    var step2El = document.getElementById('bulkStep2');
    var fileIn = document.getElementById('bulkExcelFile');
    var uploadErr = document.getElementById('bulkUploadError');
    var saveErr = document.getElementById('bulkSaveError');
    var roleChangeAlert = document.getElementById('bulkRoleChangeAlert');
    var roleChangeAlertText = document.getElementById('bulkRoleChangeAlertText');
    var summaryBadges = document.getElementById('bulkSummaryBadges');
    var applyAllSel = document.getElementById('bulkApplyAllRole');
    var checkAllBox = document.getElementById('bulkCheckAll');
    var tbodyEl = document.getElementById('bulkPreviewBody');
    var btnCancel = document.getElementById('btnBulkCancel');
    var btnBack = document.getElementById('btnBulkBack');
    var btnPreview = document.getElementById('btnBulkPreview');
    var btnSave = document.getElementById('btnBulkSave');

    var bulkRows = [];
    var bulkMode = 'sso';
    var csrfName = '<?= esc(csrf_token(), 'js'); ?>';
    var previewUrlSso = '<?= base_url('admin/ajax_bulk_preview_sso'); ?>';
    var saveUrlSso = '<?= base_url('admin/ajax_bulk_save_sso'); ?>';
    var previewUrlGoogle = '<?= base_url('admin/ajax_bulk_preview_google'); ?>';
    var saveUrlGoogle = '<?= base_url('admin/ajax_bulk_save_google'); ?>';
    var tplUrlSso = '<?= base_url('admin/template_bulk_user'); ?>';
    var tplUrlGoogle = '<?= base_url('admin/template_bulk_user_google'); ?>';
    var bulkTabSso = document.getElementById('bulkTabSso');
    var bulkTabGoogle = document.getElementById('bulkTabGoogle');
    var bulkTemplateTitle = document.getElementById('bulkTemplateTitle');
    var bulkTemplateDesc = document.getElementById('bulkTemplateDesc');
    var bulkTemplateLink = document.getElementById('bulkTemplateLink');
    var bulkStep1Hint = document.getElementById('bulkStep1Hint');
    var bulkColUserTh = document.getElementById('bulkColUserTh');
    var bulkColInstansiTh = document.getElementById('bulkColInstansiTh');
    var bulkUnitOptions = <?= json_encode(array_map(static function ($u) {
        return ['id' => (string) $u['id_unitkerja'], 'name' => (string) $u['unitkerja_ind']];
    }, $unitkerjaModal ?? [])); ?>;

    function setBulkMode(mode) {
        bulkMode = (mode === 'google') ? 'google' : 'sso';
        var isGoogle = (bulkMode === 'google');
        if (bulkTabSso) bulkTabSso.classList.toggle('active', !isGoogle);
        if (bulkTabGoogle) bulkTabGoogle.classList.toggle('active', isGoogle);
        if (bulkTemplateTitle) bulkTemplateTitle.textContent = isGoogle ? 'Template Excel Daftar Email Google' : 'Template Excel Daftar NIP';
        if (bulkTemplateDesc) bulkTemplateDesc.textContent = isGoogle
            ? 'Kolom A berisi Email Google dan kolom B berisi Asal Instansi (kode/nama sesuai sheet Referensi), maks. 50 baris.'
            : 'Kolom A berisi NIP pegawai (9 atau 18 digit), maksimal 50 baris per proses.';
        if (bulkTemplateLink) bulkTemplateLink.href = isGoogle ? tplUrlGoogle : tplUrlSso;
        if (bulkStep1Hint) bulkStep1Hint.textContent = isGoogle
            ? 'Asal instansi dan level akses tetap dapat diedit pada tabel pratinjau sebelum disimpan.'
            : 'Hanya pegawai BPS Prov. Jawa Tengah yang terdaftar di direktori SSO yang akan diproses pada tahap preview.';
        if (btnPreview) {
            btnPreview.innerHTML = isGoogle
                ? '<i class="bi bi-search me-1"></i> Proses &amp; Preview'
                : '<i class="bi bi-search me-1"></i> Tarik Data &amp; Preview';
        }
        if (bulkColUserTh) {
            bulkColUserTh.textContent = isGoogle ? 'Akun Google' : 'Pegawai';
            bulkColUserTh.style.width = isGoogle ? '28%' : 'auto';
        }
        if (bulkColInstansiTh) bulkColInstansiTh.classList.toggle('d-none', !isGoogle);
    }

    if (bulkTabSso) bulkTabSso.addEventListener('click', function () { setBulkMode('sso'); });
    if (bulkTabGoogle) bulkTabGoogle.addEventListener('click', function () { setBulkMode('google'); });

    function getCsrfValue() {
        var inp = bulkForm ? bulkForm.querySelector('input[name="' + csrfName + '"]') : null;
        return inp ? inp.value : '';
    }

    function updateCsrfAll(tokenName, tokenHash) {
        if (!tokenName || !tokenHash) return;
        document.querySelectorAll('input[name="' + tokenName + '"]').forEach(function (el) {
            el.value = tokenHash;
        });
    }

    function showBulkStep(step) {
        var isStep2 = (step === 2);
        step1El.classList.toggle('d-none', isStep2);
        step2El.classList.toggle('d-none', !isStep2);
        btnCancel.classList.toggle('d-none', isStep2);
        btnBack.classList.toggle('d-none', !isStep2);
        btnPreview.classList.toggle('d-none', isStep2);
        btnSave.classList.toggle('d-none', !isStep2);
    }

    function formatRoleLabel(val) {
        if (!val) return '-';
        if (val.toLowerCase() === 'lo') return 'LO';
        if (val.toLowerCase() === 'walidata') return 'WALIDATA';
        return val.toUpperCase();
    }

    function isRowEligible(row) {
        return row.row_status === 'new' || row.row_status === 'existing';
    }

    function isRoleChanged(row) {
        return row.row_status === 'existing'
            && row.selected_level !== ''
            && row.selected_level.toLowerCase() !== (row.existing_level || '').toLowerCase();
    }

    function refreshSummaryAndAlerts() {
        var countNew = 0;
        var countSame = 0;
        var countChanged = 0;
        var countError = 0;
        var countEligible = 0;
        var countChecked = 0;

        bulkRows.forEach(function (row) {
            if (row.row_status === 'error' || row.row_status === 'protected') {
                countError++;
                return;
            }
            countEligible++;
            if (row.checked) countChecked++;
            if (row.row_status === 'new') {
                countNew++;
            } else if (isRoleChanged(row)) {
                countChanged++;
            } else {
                countSame++;
            }
        });

        summaryBadges.innerHTML = '';
        var badges = [
            { cls: 'bg-success-soft text-success border-success-soft', text: 'Baru: ' + countNew },
            { cls: 'bg-primary-soft text-primary border-primary-soft', text: 'Timpa / Sama: ' + countSame },
            { cls: 'bg-warning-subtle text-warning-emphasis border-warning-subtle', text: 'Ubah Role: ' + countChanged },
            { cls: 'bg-danger-soft text-danger border-danger-soft', text: 'Gagal/Dilindungi: ' + countError }
        ];
        badges.forEach(function (b) {
            var sp = document.createElement('span');
            sp.className = 'badge border px-2 py-1 text-xxs fw-semibold ' + b.cls;
            sp.textContent = b.text;
            summaryBadges.appendChild(sp);
        });

        if (countChanged > 0) {
            roleChangeAlert.classList.remove('d-none');
            roleChangeAlert.classList.add('d-flex');
            roleChangeAlertText.textContent = countChanged + ' user mengalami perubahan role dan tidak dicentang otomatis. Centang manual jika ingin menyimpan perubahan.';
        } else {
            roleChangeAlert.classList.add('d-none');
            roleChangeAlert.classList.remove('d-flex');
        }

        if (checkAllBox) {
            checkAllBox.disabled = (countEligible === 0);
            checkAllBox.checked = (countEligible > 0 && countChecked === countEligible);
        }
    }

    function buildStatusBadge(row) {
        var span = document.createElement('span');
        span.className = 'badge border text-xxs fw-semibold px-2 py-1 text-wrap text-start lh-sm ';
        if (row.row_status === 'error') {
            span.className += 'bg-danger-soft text-danger border-danger-soft';
            span.textContent = 'Gagal';
            var errNote = document.createElement('div');
            errNote.className = 'text-xxs text-danger mt-1';
            errNote.textContent = row.message || '';
            return [span, errNote];
        }
        if (row.row_status === 'protected') {
            span.className += 'bg-gray-100 text-secondary border-light';
            span.textContent = 'Dilindungi';
            var pNote = document.createElement('div');
            pNote.className = 'text-xxs text-secondary mt-1';
            pNote.textContent = row.message || '';
            return [span, pNote];
        }
        if (row.row_status === 'new') {
            span.className += 'bg-success-soft text-success border-success-soft';
            span.textContent = 'Baru';
            return [span];
        }
        if (!row.selected_level) {
            span.className += 'bg-info-soft text-info border-info-soft';
            span.textContent = 'Sudah Ada (' + formatRoleLabel(row.existing_level) + ')';
            return [span];
        }
        if (isRoleChanged(row)) {
            span.className += 'bg-warning-subtle text-warning-emphasis border-warning-subtle';
            span.textContent = 'Ubah Role: ' + formatRoleLabel(row.existing_level) + ' → ' + formatRoleLabel(row.selected_level);
            return [span];
        }
        span.className += 'bg-primary-soft text-primary border-primary-soft';
        span.textContent = 'Timpa (Role Sama)';
        return [span];
    }

    function renderBulkTable() {
        tbodyEl.innerHTML = '';
        bulkRows.forEach(function (row, idx) {
            var tr = document.createElement('tr');
            if (isRoleChanged(row)) {
                tr.style.backgroundColor = '#fffdf5';
            }

            // Col 1: Checkbox
            var tdChk = document.createElement('td');
            tdChk.className = 'text-center';
            var chk = document.createElement('input');
            chk.type = 'checkbox';
            chk.className = 'form-check-input';
            chk.disabled = !isRowEligible(row);
            chk.checked = !!row.checked;
            chk.addEventListener('change', function () {
                row.checked = chk.checked;
                if (window.jQuery && $.fn.select2) {
            $(tbodyEl).find('.bulk-instansi-select').each(function () {
                var el = this;
                var rowRef = el._rowRef;
                $(el).select2({
                    theme: 'bootstrap-5',
                    dropdownParent: $(bulkModalEl),
                    width: '100%',
                    placeholder: '- Pilih Instansi -'
                }).on('change', function () {
                    if (!rowRef) return;
                    rowRef.id_unitkerja = $(el).val() || '';
                    if (rowRef.id_unitkerja === '') {
                        rowRef.checked = false;
                    } else if (rowRef.selected_level !== '') {
                        rowRef.checked = true;
                    }
                    refreshSummaryAndAlerts();
                    var tr = el.closest('tr');
                    var chk = tr ? tr.querySelector('input[type="checkbox"]') : null;
                    if (chk) chk.checked = !!rowRef.checked;
                });
            });
        }
        refreshSummaryAndAlerts();
            });
            tdChk.appendChild(chk);
            tr.appendChild(tdChk);

            // Col 2: Pegawai info + Foto
            var tdInfo = document.createElement('td');
            var wrap = document.createElement('div');
            wrap.className = 'd-flex align-items-center gap-2';

            var avWrap = document.createElement('div');
            avWrap.className = 'rounded-circle bg-light border d-flex align-items-center justify-content-center overflow-hidden flex-shrink-0';
            avWrap.style.width = '34px';
            avWrap.style.height = '34px';
            if (row.foto) {
                var img = document.createElement('img');
                img.src = row.foto;
                img.alt = '';
                img.className = 'w-100 h-100';
                img.style.objectFit = 'cover';
                img.onerror = function () {
                    avWrap.innerHTML = '<i class="bi bi-person text-secondary"></i>';
                };
                avWrap.appendChild(img);
            } else {
                avWrap.innerHTML = '<i class="bi bi-person text-secondary"></i>';
            }

            var txtBox = document.createElement('div');
            txtBox.className = 'overflow-hidden';
            var nm = document.createElement('div');
            nm.className = 'text-xs fw-bold text-dark text-truncate';
            nm.textContent = bulkMode === 'google' ? (row.email || '-') : (row.nama || ('NIP: ' + (row.input_nip || '')));
            var sub = document.createElement('div');
            sub.className = 'text-xxs text-secondary text-truncate';
            sub.textContent = bulkMode === 'google'
                ? (row.username ? ('Username: ' + row.username) : '')
                : [row.username, row.nip, row.email].filter(Boolean).join(' · ');
            txtBox.appendChild(nm);
            txtBox.appendChild(sub);

            wrap.appendChild(avWrap);
            wrap.appendChild(txtBox);
            tdInfo.appendChild(wrap);
            tr.appendChild(tdInfo);

            // Col 2b (Khusus Google): Dropdown Asal Instansi yang bisa diedit
            if (bulkMode === 'google') {
                var tdInst = document.createElement('td');
                if (isRowEligible(row)) {
                    var selInst = document.createElement('select');
                    selInst.className = 'form-select form-select-sm text-xs bulk-instansi-select';
                    var defOpt = document.createElement('option');
                    defOpt.value = '';
                    defOpt.textContent = '- Pilih Instansi -';
                    selInst.appendChild(defOpt);
                    bulkUnitOptions.forEach(function (u) {
                        var uo = document.createElement('option');
                        uo.value = u.id;
                        uo.textContent = u.name;
                        if (u.id === row.id_unitkerja) uo.selected = true;
                        selInst.appendChild(uo);
                    });
                    selInst._rowRef = row;
                    tdInst.appendChild(selInst);
                } else {
                    tdInst.innerHTML = '<span class="text-xxs text-muted">-</span>';
                }
                tr.appendChild(tdInst);
            }

            // Col 3: Status
            var tdStatus = document.createElement('td');
            buildStatusBadge(row).forEach(function (el) {
                tdStatus.appendChild(el);
            });
            tr.appendChild(tdStatus);

            // Col 4: Role dropdown
            var tdRole = document.createElement('td');
            if (isRowEligible(row)) {
                var sel = document.createElement('select');
                sel.className = 'aksara-select w-100';
                var selBtn = document.createElement('button');
                selBtn.type = 'button';
                selBtn.appendChild(document.createElement('selectedcontent'));
                sel.appendChild(selBtn);
                [
                    { v: '', t: '- Pilih Role -' },
                    { v: 'Super Admin', t: 'SUPER ADMIN' },
                    { v: 'Admin', t: 'ADMIN' },
                    { v: 'lo', t: 'LO' },
                    { v: 'walidata', t: 'WALIDATA' }
                ].forEach(function (o) {
                    var opt = document.createElement('option');
                    opt.value = o.v;
                    opt.textContent = o.t;
                    if (o.v === row.selected_level) opt.selected = true;
                    sel.appendChild(opt);
                });
                sel.addEventListener('change', function () {
                    row.selected_level = sel.value;
                    if (row.selected_level === '') {
                        row.checked = false;
                    } else if (row.row_status === 'new' || !isRoleChanged(row)) {
                        row.checked = true;
                    } else {
                        row.checked = false;
                    }
                    renderBulkTable();
                });
                tdRole.appendChild(sel);
            } else {
                tdRole.innerHTML = '<span class="text-xxs text-muted">-</span>';
            }
            tr.appendChild(tdRole);

            tbodyEl.appendChild(tr);
        });
        if (window.jQuery && $.fn.select2) {
            $(tbodyEl).find('.bulk-instansi-select').each(function () {
                var el = this;
                var rowRef = el._rowRef;
                $(el).select2({
                    theme: 'bootstrap-5',
                    dropdownParent: $(bulkModalEl),
                    width: '100%',
                    placeholder: '- Pilih Instansi -'
                }).on('change', function () {
                    if (!rowRef) return;
                    rowRef.id_unitkerja = $(el).val() || '';
                    if (rowRef.id_unitkerja === '') {
                        rowRef.checked = false;
                    } else if (rowRef.selected_level !== '') {
                        rowRef.checked = true;
                    }
                    refreshSummaryAndAlerts();
                    var tr = el.closest('tr');
                    var chk = tr ? tr.querySelector('input[type="checkbox"]') : null;
                    if (chk) chk.checked = !!rowRef.checked;
                });
            });
        }
        refreshSummaryAndAlerts();
    }

    if (applyAllSel) {
        applyAllSel.addEventListener('change', function () {
            var val = applyAllSel.value;
            bulkRows.forEach(function (row) {
                if (!isRowEligible(row)) return;
                row.selected_level = val;
                if (val === '') {
                    row.checked = false;
                } else if (row.row_status === 'new' || !isRoleChanged(row)) {
                    row.checked = true;
                } else {
                    row.checked = false;
                }
            });
            renderBulkTable();
        });
    }

    if (checkAllBox) {
        checkAllBox.addEventListener('change', function () {
            var chk = checkAllBox.checked;
            bulkRows.forEach(function (row) {
                if (isRowEligible(row)) {
                    row.checked = chk;
                }
            });
            renderBulkTable();
        });
    }

    if (btnBack) {
        btnBack.addEventListener('click', function () {
            saveErr.classList.add('d-none');
            showBulkStep(1);
        });
    }

    if (btnPreview) {
        btnPreview.addEventListener('click', function () {
            uploadErr.classList.add('d-none');
            if (!fileIn || !fileIn.files || !fileIn.files.length) {
                uploadErr.textContent = 'Pilih file Excel (.xlsx) terlebih dahulu.';
                uploadErr.classList.remove('d-none');
                return;
            }

            var fd = new FormData();
            fd.append(csrfName, getCsrfValue());
            fd.append('file_excel', fileIn.files[0]);

            btnPreview.disabled = true;
            btnPreview.innerHTML = bulkMode === 'google'
                ? '<span class="spinner-border spinner-border-sm me-1"></span> Memproses...'
                : '<span class="spinner-border spinner-border-sm me-1"></span> Menarik Data...';

            fetch(bulkMode === 'google' ? previewUrlGoogle : previewUrlSso, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: fd
            })
            .then(function (res) {
                return res.json().then(function (data) { return { ok: res.ok, data: data }; });
            })
            .then(function (result) {
                if (result.data && result.data.csrf_token && result.data.csrf_hash) {
                    updateCsrfAll(result.data.csrf_token, result.data.csrf_hash);
                }
                if (!result.ok || !result.data || result.data.status !== 'ok') {
                    throw new Error((result.data && result.data.message) || 'Gagal memproses file Excel.');
                }
                bulkRows = (result.data.rows || []).map(function (r) {
                    if (bulkMode !== 'google') {
                        r.selected_level = '';
                        r.checked = false;
                    }
                    return r;
                });
                if (applyAllSel) applyAllSel.value = '';
                saveErr.classList.add('d-none');
                renderBulkTable();
                showBulkStep(2);
            })
            .catch(function (err) {
                uploadErr.textContent = (err && err.message) ? err.message : 'Gagal memproses file.';
                uploadErr.classList.remove('d-none');
            })
            .finally(function () {
                btnPreview.disabled = false;
                btnPreview.innerHTML = bulkMode === 'google'
                    ? '<i class="bi bi-search me-1"></i> Proses &amp; Preview'
                    : '<i class="bi bi-search me-1"></i> Tarik Data &amp; Preview';
            });
        });
    }

    if (btnSave) {
        btnSave.addEventListener('click', function () {
            saveErr.classList.add('d-none');
            var selected = bulkRows.filter(function (r) { return isRowEligible(r) && r.checked; });
            if (selected.length === 0) {
                saveErr.textContent = 'Centang minimal satu user untuk disimpan.';
                saveErr.classList.remove('d-none');
                return;
            }
            var missingRole = selected.some(function (r) { return !r.selected_level; });
            if (missingRole) {
                saveErr.textContent = 'Pilih Level Akses untuk semua baris yang dicentang.';
                saveErr.classList.remove('d-none');
                return;
            }
            if (bulkMode === 'google' && selected.some(function (r) { return !r.id_unitkerja; })) {
                saveErr.textContent = 'Pilih Asal Instansi untuk semua baris yang dicentang.';
                saveErr.classList.remove('d-none');
                return;
            }

            btnSave.disabled = true;
            btnSave.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...';

            fetch(bulkMode === 'google' ? saveUrlGoogle : saveUrlSso, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': getCsrfValue()
                },
                body: JSON.stringify({
                    rows: selected.map(function (r) {
                        if (bulkMode === 'google') {
                            return {
                                email: r.email,
                                username: r.username,
                                id_unitkerja: r.id_unitkerja,
                                level: r.selected_level
                            };
                        }
                        return {
                            username: r.username,
                            nama: r.nama,
                            nip: r.nip,
                            email: r.email,
                            foto: r.foto,
                            level: r.selected_level
                        };
                    })
                })
            })
            .then(function (res) {
                return res.json().then(function (data) { return { ok: res.ok, data: data }; });
            })
            .then(function (result) {
                if (result.data && result.data.csrf_token && result.data.csrf_hash) {
                    updateCsrfAll(result.data.csrf_token, result.data.csrf_hash);
                }
                if (!result.ok || !result.data || result.data.status !== 'ok') {
                    throw new Error((result.data && result.data.message) || 'Gagal menyimpan user.');
                }
                window.location.reload();
            })
            .catch(function (err) {
                saveErr.textContent = (err && err.message) ? err.message : 'Gagal menyimpan user.';
                saveErr.classList.remove('d-none');
                btnSave.disabled = false;
                btnSave.innerHTML = '<i class="bi bi-check2-circle me-1"></i> Simpan Terpilih';
            });
        });
    }

    bulkModalEl.addEventListener('show.bs.modal', function () {
        if (bulkForm) bulkForm.reset();
        bulkRows = [];
        if (tbodyEl) tbodyEl.innerHTML = '';
        if (applyAllSel) applyAllSel.value = '';
        uploadErr.classList.add('d-none');
        saveErr.classList.add('d-none');
        setBulkMode('sso');
        showBulkStep(1);
    });
});

document.addEventListener('submit', function (e) {
    var form = e.target.closest('.form-del-admin');
    if (!form) return;
    if (typeof Swal === 'undefined') {
        if (!confirm('Anda yakin ingin menghapus user ini?')) e.preventDefault();
        return;
    }
    e.preventDefault();
    var userName = form.getAttribute('data-name') || 'user ini';
    var safeDiv = document.createElement('div');
    safeDiv.textContent = userName;

    Swal.fire({
        title: 'Hapus User?',
        html: 'Apakah Anda yakin ingin menghapus akun <strong class="text-dark">' + safeDiv.innerHTML + '</strong>?<br><span class="text-danger d-inline-block mt-2">Tindakan ini tidak dapat dibatalkan.</span>',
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
        if (result.isConfirmed) {
            form.submit();
        }
    });
});
</script>
