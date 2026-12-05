<?php
$datpil = (object)$datpil;
$isSsoAccount = str_starts_with((string)($datpil->password ?? ''), '!SSO!');
$pwdFlash = session()->getFlashdata('k_passwod');
?>
<div class="card border-0 shadow-sm border-radius-2xl bg-white overflow-hidden">
    <div class="card-header bg-white border-bottom py-3 px-4" style="border-color: #e2e8f0 !important;">
        <div class="d-flex align-items-center gap-3">
            <div class="d-flex align-items-center justify-content-center border-radius-lg text-white flex-shrink-0" style="width: 38px; height: 38px; background: linear-gradient(135deg, #154679 0%, #1e5b99 100%); box-shadow: 0 4px 12px rgba(21, 70, 121, 0.18);">
                <i class="bi bi-person-circle fs-5"></i>
            </div>
            <h5 class="mb-0 fw-bold text-dark" style="font-size: 1.05rem;">Profil Saya</h5>
        </div>
    </div>

    <div class="card-body p-4 bg-white">
        <form action="<?php echo base_URL(); ?>index.php/admin/profil/act_edt" method="post" accept-charset="utf-8">
            <?= csrf_field() ?>
            <input type="hidden" name="idp" value="<?php echo (int)($datpil->id ?? 0); ?>">

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" required value="<?php echo esc($datpil->nama ?? ''); ?>"
                           class="form-control border-radius-lg border py-2 px-3 text-sm bg-white shadow-none"
                           placeholder="Nama lengkap beserta gelar" tabindex="1">
                </div>

                <div class="col-md-6">
                    <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Username</label>
                    <input type="text" name="username" required minlength="4" value="<?php echo esc($datpil->username ?? ''); ?>"
                           class="form-control border-radius-lg border py-2 px-3 text-sm bg-white fw-semibold shadow-none"
                           placeholder="Minimal 4 karakter tanpa spasi" tabindex="2">
                </div>

                <div class="col-md-6">
                    <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">NIP / ID Pegawai</label>
                    <input type="text" name="nip" required value="<?php echo esc($datpil->nip ?? ''); ?>"
                           class="form-control border-radius-lg border py-2 px-3 text-sm bg-white shadow-none"
                           placeholder="18 digit angka tanpa spasi" tabindex="3">
                </div>

                <div class="col-md-6">
                    <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Alamat Email</label>
                    <input type="email" name="email" required value="<?php echo esc($datpil->email ?? ''); ?>"
                           class="form-control border-radius-lg border py-2 px-3 text-sm bg-white shadow-none"
                           placeholder="nama@instansi.go.id" tabindex="4">
                </div>

                <div class="col-12 mt-3">
                    <div class="rounded-3 p-3 border d-flex flex-wrap align-items-center justify-content-between gap-2" style="background-color: #f8fafc; border-color: #e2e8f0 !important;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center justify-content-center rounded-circle bg-white border flex-shrink-0" style="width: 36px; height: 36px; color: #154679;">
                                <i class="bi bi-shield-lock"></i>
                            </div>
                            <div>
                                <div class="text-sm fw-bold text-dark lh-sm">Keamanan Akun</div>
                                <div class="text-xs text-secondary mt-1">
                                    Tingkat Akses: <span class="badge bg-primary-soft text-primary border border-primary-soft py-1 px-2 ms-1"><?php echo esc(strtoupper((string)($datpil->level ?? ''))); ?></span>
                                </div>
                            </div>
                        </div>
                        <?php if (!$isSsoAccount): ?>
                            <button type="button" class="btn btn-outline-primary btn-sm rounded-3 px-3 mb-0 fw-semibold shadow-none" data-bs-toggle="modal" data-bs-target="#modalUbahPassword">
                                <i class="bi bi-key me-1"></i> Ganti Password
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top" style="border-color: #e2e8f0 !important;">
                <a href="<?php echo base_URL(); ?>index.php/admin" class="btn btn-light btn-sm border text-secondary px-3 rounded-3 mb-0 shadow-none">
                    Batal
                </a>
                <button type="submit" class="btn text-white btn-sm border-radius-lg px-4 py-2 mb-0 fw-semibold shadow-none" style="background: linear-gradient(135deg, #154679 0%, #1e5b99 100%);" tabindex="5">
                    <i class="bi bi-check2-circle me-1"></i> Perbarui Profil
                </button>
            </div>
        </form>
    </div>
</div>

<?php if (!$isSsoAccount): ?>
<div class="modal fade" id="modalUbahPassword" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 460px;">
        <form action="<?php echo base_url('admin/password/simpan'); ?>" method="post" accept-charset="utf-8" class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <?= csrf_field() ?>
            <div class="modal-header bg-white border-bottom py-3 px-4" style="border-color: #e2e8f0 !important;">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center border-radius-lg text-white flex-shrink-0" style="width: 38px; height: 38px; background: linear-gradient(135deg, #154679 0%, #1e5b99 100%); box-shadow: 0 4px 12px rgba(21, 70, 121, 0.18);">
                        <i class="bi bi-shield-lock-fill fs-5"></i>
                    </div>
                    <h5 class="modal-title mb-0 fw-bold text-dark" style="font-size: 1.02rem;">Ubah Password</h5>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body p-4 bg-white">
                <?php if (!empty($pwdFlash)) echo $pwdFlash; ?>

                <div class="mb-3">
                    <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Password Saat Ini <span class="text-danger">*</span></label>
                    <div class="input-group border-radius-lg border overflow-hidden bg-white pwd-group">
                        <input type="password" name="p1" id="pwdCurrent" class="form-control border-0 py-2 px-3 text-sm bg-white shadow-none" required placeholder="Masukkan password saat ini">
                        <button type="button" class="btn btn-link text-secondary border-0 px-3 mb-0 shadow-none toggle-pwd" data-target="pwdCurrent" tabindex="-1" title="Tampilkan password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Password Baru <span class="text-danger">*</span></label>
                    <div class="input-group border-radius-lg border overflow-hidden bg-white pwd-group">
                        <input type="password" name="p2" id="pwdNew" class="form-control border-0 py-2 px-3 text-sm bg-white shadow-none" required placeholder="Masukkan password baru">
                        <button type="button" class="btn btn-link text-secondary border-0 px-3 mb-0 shadow-none toggle-pwd" data-target="pwdNew" tabindex="-1" title="Tampilkan password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="mb-0">
                    <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Ulangi Password Baru <span class="text-danger">*</span></label>
                    <div class="input-group border-radius-lg border overflow-hidden bg-white pwd-group">
                        <input type="password" name="p3" id="pwdConfirm" class="form-control border-0 py-2 px-3 text-sm bg-white shadow-none" required placeholder="Ketik ulang password baru">
                        <button type="button" class="btn btn-link text-secondary border-0 px-3 mb-0 shadow-none toggle-pwd" data-target="pwdConfirm" tabindex="-1" title="Tampilkan password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-white border-top px-4 py-3 justify-content-between" style="border-color: #e2e8f0 !important;">
                <button type="button" class="btn btn-light btn-sm border text-secondary px-3 rounded-3 mb-0 shadow-none" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn text-white btn-sm border-radius-lg px-4 py-2 mb-0 fw-semibold shadow-none" style="background: linear-gradient(135deg, #154679 0%, #1e5b99 100%);">
                    <i class="bi bi-check2-circle me-1"></i> Perbarui Password
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.toggle-pwd').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var targetId = btn.getAttribute('data-target');
            var input = document.getElementById(targetId);
            var icon = btn.querySelector('i');
            if (!input) return;
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            if (icon) icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    });

    <?php if (!empty($pwdFlash)): ?>
    var pwdModalEl = document.getElementById('modalUbahPassword');
    if (pwdModalEl && window.bootstrap && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(pwdModalEl).show();
    }
    <?php endif; ?>
});
</script>
<?php endif; ?>

<style>
    .border-radius-2xl { border-radius: 1.25rem !important; }
    .border-radius-lg { border-radius: 0.6rem !important; }
    .text-xs { font-size: 0.82rem !important; }
    .text-sm { font-size: 0.88rem !important; }
    .bg-primary-soft { background-color: rgba(21, 70, 121, 0.08) !important; color: #154679 !important; }
    .border-primary-soft { border: 1px solid rgba(21, 70, 121, 0.2) !important; }
    .form-control:focus {
        border-color: #154679 !important;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.1) !important;
    }
    .pwd-group {
        border-color: #e2e8f0 !important;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .pwd-group:focus-within {
        border-color: #154679 !important;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.1) !important;
    }
</style>
