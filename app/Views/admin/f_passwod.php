<div class="card border-0 shadow-sm border-radius-2xl bg-white overflow-hidden">
    <div class="card-header bg-white border-bottom py-3 px-4" style="border-color: #e2e8f0 !important;">
        <div class="d-flex align-items-center gap-3">
            <div class="d-flex align-items-center justify-content-center border-radius-lg text-white flex-shrink-0" style="width: 38px; height: 38px; background: linear-gradient(135deg, #154679 0%, #1e5b99 100%); box-shadow: 0 4px 12px rgba(21, 70, 121, 0.18);">
                <i class="bi bi-shield-lock-fill fs-5"></i>
            </div>
            <h5 class="mb-0 fw-bold text-dark" style="font-size: 1.05rem;">Ubah Password</h5>
        </div>
    </div>

    <div class="card-body p-4 bg-white">
        <?php echo session()->getFlashdata("k_passwod"); ?>

        <form action="<?php echo base_url('admin/password/simpan'); ?>" method="post" accept-charset="utf-8">
            <?= csrf_field() ?>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Username</label>
                        <input type="text" name="username" class="form-control border-radius-lg border py-2 px-3 text-sm bg-light fw-semibold text-secondary shadow-none"
                               readonly value="<?php echo esc((string)session()->get('admin_user'), 'attr'); ?>">
                    </div>

                    <div class="mb-0">
                        <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Password Saat Ini <span class="text-danger">*</span></label>
                        <div class="input-group border-radius-lg border overflow-hidden bg-white pwd-group">
                            <input type="password" name="p1" id="pwdCurrent" class="form-control border-0 py-2 px-3 text-sm bg-white shadow-none"
                                   autofocus required placeholder="Masukkan password saat ini">
                            <button type="button" class="btn btn-link text-secondary border-0 px-3 mb-0 shadow-none toggle-pwd" data-target="pwdCurrent" tabindex="-1" title="Tampilkan password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Password Baru <span class="text-danger">*</span></label>
                        <div class="input-group border-radius-lg border overflow-hidden bg-white pwd-group">
                            <input type="password" name="p2" id="pwdNew" class="form-control border-0 py-2 px-3 text-sm bg-white shadow-none"
                                   required placeholder="Masukkan password baru">
                            <button type="button" class="btn btn-link text-secondary border-0 px-3 mb-0 shadow-none toggle-pwd" data-target="pwdNew" tabindex="-1" title="Tampilkan password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Ulangi Password Baru <span class="text-danger">*</span></label>
                        <div class="input-group border-radius-lg border overflow-hidden bg-white pwd-group">
                            <input type="password" name="p3" id="pwdConfirm" class="form-control border-0 py-2 px-3 text-sm bg-white shadow-none"
                                   required placeholder="Ketik ulang password baru">
                            <button type="button" class="btn btn-link text-secondary border-0 px-3 mb-0 shadow-none toggle-pwd" data-target="pwdConfirm" tabindex="-1" title="Tampilkan password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top" style="border-color: #e2e8f0 !important;">
                <a href="<?php echo base_URL()?>index.php/admin" class="btn btn-light btn-sm border text-secondary px-3 rounded-3 mb-0 shadow-none">
                    Batal
                </a>
                <button type="submit" class="btn text-white btn-sm border-radius-lg px-4 py-2 mb-0 fw-semibold shadow-none" style="background: linear-gradient(135deg, #154679 0%, #1e5b99 100%);">
                    <i class="bi bi-check2-circle me-1"></i> Perbarui Password
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    .border-radius-2xl { border-radius: 1.25rem !important; }
    .border-radius-lg { border-radius: 0.6rem !important; }
    .text-xs { font-size: 0.82rem !important; }
    .text-sm { font-size: 0.88rem !important; }
    .pwd-group {
        border-color: #e2e8f0 !important;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .pwd-group:focus-within {
        border-color: #154679 !important;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.1) !important;
    }
</style>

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
});
</script>
