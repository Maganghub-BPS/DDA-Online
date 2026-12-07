<?php
$datpil          = (object)($datpil ?? []);
$pwdRaw          = (string)($datpil->password ?? '');
$isSsoAccount    = str_starts_with($pwdRaw, '!SSO!');
$isGoogleAccount = str_starts_with($pwdRaw, '!GOOGLE!');
$isLocalAccount  = !$isSsoAccount && !$isGoogleAccount;
$pwdFlash        = session()->getFlashdata('k_passwod');

$namaDisplay     = trim((string)($datpil->nama ?? ''));
$usernameDisplay = trim((string)($datpil->username ?? ''));
$nipDisplay      = trim((string)($datpil->nip ?? ''));
$emailDisplay    = trim((string)($datpil->email ?? ''));
$levelDisplay    = strtoupper((string)($datpil->level ?? ''));
$fotoDisplay     = trim((string)($datpil->foto ?? session()->get('admin_foto') ?? ''));

$unitKode        = trim((string)($datpil->id_unitkerja ?? ''));
$instansiDisplay = ($unitKode === '' || strtolower($unitKode) === 'bps')
    ? 'BPS Provinsi Jawa Tengah'
    : (trim((string)($datpil->nama_instansi ?? '')) ?: strtoupper($unitKode));

$words = preg_split('/\s+/', $namaDisplay ?: $usernameDisplay, -1, PREG_SPLIT_NO_EMPTY);
$initials = '';
if (!empty($words)) {
    $initials .= strtoupper(substr($words[0], 0, 1));
    if (count($words) > 1) {
        $initials .= strtoupper(substr(end($words), 0, 1));
    }
}
if ($initials === '') {
    $initials = 'U';
}

if ($isGoogleAccount) {
    $authPill      = 'Google Account';
    $authIcon      = 'bi-google';
    $secMethodText = 'Login via Google';
    $syncNoteText  = 'Autentikasi &amp; foto profil dikelola melalui akun Google Anda (tanpa password lokal).';
} elseif ($isSsoAccount) {
    $authPill      = 'SSO BPS';
    $authIcon      = 'bi-shield-check';
    $secMethodText = 'Autentikasi SSO BPS';
    $syncNoteText  = 'Autentikasi dan password dikelola terpusat oleh sistem SSO BPS.';
} else {
    $authPill      = 'Akun Lokal';
    $authIcon      = 'bi-person-badge';
    $secMethodText = 'Password Lokal';
    $syncNoteText  = 'Gunakan password yang kuat dan perbarui secara berkala untuk menjaga keamanan akun.';
}
?>

<div class="aksara-profile-shell">
<div class="row g-4 align-items-stretch">
    <!-- Kolom Kiri: Kartu Identitas -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm border-radius-2xl bg-white overflow-hidden h-100 d-flex flex-column">
            <div class="aksara-profile-banner position-relative overflow-hidden px-4 pt-3 pb-4">
                <div class="aksara-banner-orb aksara-banner-orb-1"></div>
                <div class="aksara-banner-orb aksara-banner-orb-2"></div>
                <div class="d-flex align-items-center justify-content-between position-relative" style="z-index: 1;">
                    <span class="text-uppercase fw-bold" style="font-size: 0.68rem; letter-spacing: 0.08em; color: rgba(219, 234, 254, 0.92);">Profile</span>
                    <span class="badge rounded-pill d-inline-flex align-items-center gap-1 fw-semibold px-2 py-1" style="background: rgba(255,255,255,0.16); color: #ffffff; border: 1px solid rgba(255,255,255,0.24); font-size: 0.7rem; backdrop-filter: blur(4px);">
                        <i class="bi <?php echo esc($authIcon, 'attr'); ?>"></i>
                        <?php echo esc($authPill); ?>
                    </span>
                </div>
            </div>

            <div class="card-body px-4 pb-4 pt-0 d-flex flex-column flex-grow-1">
                <div class="d-flex align-items-end justify-content-between mb-3" style="margin-top: -38px; position: relative; z-index: 2;">
                    <div class="position-relative">
                        <div class="aksara-profile-avatar rounded-4 border border-3 border-white shadow-sm d-flex align-items-center justify-content-center text-white fw-bolder overflow-hidden">
                            <?php if ($fotoDisplay !== ''): ?>
                                <img src="<?php echo esc($fotoDisplay, 'attr'); ?>" alt="Foto Profil" class="w-100 h-100" style="object-fit: cover;" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                                <span style="display: none; width: 100%; height: 100%; align-items: center; justify-content: center;"><?php echo esc($initials); ?></span>
                            <?php else: ?>
                                <span><?php echo esc($initials); ?></span>
                            <?php endif; ?>
                        </div>
                        <span class="position-absolute rounded-circle bg-success border border-2 border-white" style="width: 14px; height: 14px; bottom: -2px; right: -2px;" title="Akun Aktif"></span>
                    </div>

                    <?php if ($levelDisplay !== ''): ?>
                        <span class="badge bg-primary-soft border-primary-soft rounded-3 px-2 py-1 d-inline-flex align-items-center gap-1 fw-bold" style="font-size: 0.7rem;">
                            <i class="bi bi-shield-fill-check"></i>
                            <?php echo esc($levelDisplay); ?>
                        </span>
                    <?php endif; ?>
                </div>

                <h6 class="fw-bolder text-dark mb-0" style="font-size: 1rem; line-height: 1.35;">
                    <?php echo esc($namaDisplay !== '' ? $namaDisplay : $usernameDisplay); ?>
                </h6>
                <div class="text-secondary fw-semibold mt-1" style="font-size: 0.78rem;">
                    @<?php echo esc($usernameDisplay); ?>
                </div>

                <div class="mt-3 pt-3 border-top d-flex flex-column gap-2" style="border-color: #f1f5f9 !important; font-size: 0.78rem;">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <span class="text-secondary">Email</span>
                        <span class="fw-semibold text-dark text-truncate" style="max-width: 195px;" title="<?php echo esc($emailDisplay, 'attr'); ?>">
                            <?php echo esc($emailDisplay !== '' ? $emailDisplay : '-'); ?>
                        </span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <span class="text-secondary">NIP / ID</span>
                        <span class="fw-semibold text-dark font-monospace">
                            <?php echo esc($nipDisplay !== '' ? $nipDisplay : '-'); ?>
                        </span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <span class="text-secondary">Instansi</span>
                        <span class="fw-semibold text-dark text-end text-truncate" style="max-width: 195px;" title="<?php echo esc($instansiDisplay, 'attr'); ?>">
                            <?php echo esc($instansiDisplay); ?>
                        </span>
                    </div>
                </div>

                <div class="mt-auto pt-3">
                    <div class="rounded-3 p-3 border d-flex align-items-start gap-2" style="background-color: #f8fafc; border-color: #e2e8f0 !important;">
                        <i class="bi bi-info-circle flex-shrink-0 mt-1" style="color: #154679; font-size: 0.9rem;"></i>
                        <div class="text-secondary" style="font-size: 0.75rem; line-height: 1.45;">
                            <?php echo $syncNoteText; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Form Informasi Profil -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm border-radius-2xl bg-white overflow-hidden h-100 d-flex flex-column">
            <div class="card-header bg-white border-bottom py-3 px-4" style="border-color: #e2e8f0 !important;">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center border-radius-lg text-white flex-shrink-0" style="width: 40px; height: 40px; background: linear-gradient(135deg, #154679 0%, #1e5b99 100%); box-shadow: 0 4px 12px rgba(21, 70, 121, 0.18);">
                        <i class="bi bi-person-circle fs-5"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold text-dark" style="font-size: 1.02rem;">Informasi Profil</h5>
                        <p class="mb-0 text-secondary" style="font-size: 0.78rem;">Perbarui data identitas dan pengaturan keamanan akun Anda</p>
                    </div>
                </div>
            </div>

            <div class="card-body p-4 bg-white d-flex flex-column flex-grow-1">
                <form action="<?php echo base_URL(); ?>index.php/admin/profil/act_edt" method="post" accept-charset="utf-8" class="d-flex flex-column flex-grow-1">
                    <?= csrf_field() ?>
                    <input type="hidden" name="idp" value="<?php echo (int)($datpil->id ?? 0); ?>">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Nama Lengkap</label>
                            <div class="input-group aksara-input-group border-radius-lg border bg-white overflow-hidden">
                                <span class="input-group-text bg-white border-0 text-secondary pe-1">
                                    <i class="bi bi-person"></i>
                                </span>
                                <input type="text" name="nama" required value="<?php echo esc($datpil->nama ?? ''); ?>"
                                       class="form-control border-0 py-2 pe-3 ps-2 text-sm bg-white shadow-none"
                                       placeholder="Nama lengkap beserta gelar" tabindex="1">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Username</label>
                            <div class="input-group aksara-input-group border-radius-lg border bg-white overflow-hidden">
                                <span class="input-group-text bg-white border-0 text-secondary fw-bold pe-1">@</span>
                                <input type="text" name="username" required minlength="4" value="<?php echo esc($datpil->username ?? ''); ?>"
                                       class="form-control border-0 py-2 pe-3 ps-1 text-sm bg-white fw-semibold shadow-none"
                                       placeholder="Minimal 4 karakter tanpa spasi" tabindex="2">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">NIP / ID Pegawai</label>
                            <div class="input-group aksara-input-group border-radius-lg border bg-white overflow-hidden">
                                <span class="input-group-text bg-white border-0 text-secondary pe-1">
                                    <i class="bi bi-person-badge"></i>
                                </span>
                                <input type="text" name="nip" value="<?php echo esc($nipDisplay !== '' ? $nipDisplay : '-'); ?>"
                                       class="form-control border-0 py-2 pe-3 ps-2 text-sm bg-white shadow-none"
                                       placeholder="-" tabindex="3">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-xs fw-bold text-dark ps-1 mb-1">Alamat Email</label>
                            <div class="input-group aksara-input-group border-radius-lg border bg-white overflow-hidden">
                                <span class="input-group-text bg-white border-0 text-secondary pe-1">
                                    <i class="bi bi-envelope"></i>
                                </span>
                                <input type="email" name="email" required value="<?php echo esc($datpil->email ?? ''); ?>"
                                       class="form-control border-0 py-2 pe-3 ps-2 text-sm bg-white shadow-none"
                                       placeholder="nama@instansi.go.id" tabindex="4">
                            </div>
                        </div>

                        <div class="col-12 mt-3">
                            <div class="rounded-3 p-3 border d-flex flex-wrap align-items-center justify-content-between gap-3" style="background-color: #f8fafc; border-color: #e2e8f0 !important;">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="d-flex align-items-center justify-content-center rounded-3 bg-white border flex-shrink-0" style="width: 40px; height: 40px; color: #154679; border-color: #e2e8f0 !important;">
                                        <i class="bi bi-shield-lock fs-6"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm fw-bold text-dark lh-sm">Keamanan &amp; Autentikasi</div>
                                        <div class="text-xs text-secondary mt-1 d-flex flex-wrap align-items-center gap-2">
                                            <span>Tingkat Akses:</span>
                                            <span class="badge bg-primary-soft border-primary-soft py-1 px-2"><?php echo esc($levelDisplay); ?></span>
                                            <span class="text-muted">•</span>
                                            <span class="fw-semibold text-dark"><?php echo esc($secMethodText); ?></span>
                                        </div>
                                    </div>
                                </div>
                                <?php if ($isLocalAccount): ?>
                                    <button type="button" class="btn btn-outline-primary btn-sm rounded-3 px-3 py-2 mb-0 fw-semibold shadow-none" data-bs-toggle="modal" data-bs-target="#modalUbahPassword">
                                        <i class="bi bi-key me-1"></i> Ganti Password
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-auto pt-4 border-top" style="border-color: #e2e8f0 !important;">
                        <a href="<?php echo base_URL(); ?>index.php/admin" class="btn btn-light btn-sm border text-secondary px-3 py-2 rounded-3 mb-0 shadow-none">
                            Batal
                        </a>
                        <button type="submit" class="btn text-white btn-sm border-radius-lg px-4 py-2 mb-0 fw-semibold shadow-none" style="background: linear-gradient(135deg, #154679 0%, #1e5b99 100%);" tabindex="5">
                            <i class="bi bi-check2-circle me-1"></i> Perbarui Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>

<?php if ($isLocalAccount): ?>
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
    .border-radius-lg { border-radius: 0.65rem !important; }
    .text-xs { font-size: 0.8rem !important; }
    .text-sm { font-size: 0.88rem !important; }
    .bg-primary-soft { background-color: rgba(21, 70, 121, 0.08) !important; color: #154679 !important; }
    .border-primary-soft { border: 1px solid rgba(21, 70, 121, 0.2) !important; }
    .aksara-profile-banner {
        height: 108px;
        background: linear-gradient(125deg, #0f355e 0%, #154679 52%, #1e64a8 100%);
    }
    .aksara-banner-orb {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }
    .aksara-banner-orb-1 {
        width: 120px;
        height: 120px;
        right: -28px;
        top: -32px;
        background: rgba(255, 255, 255, 0.1);
    }
    .aksara-banner-orb-2 {
        width: 64px;
        height: 64px;
        right: 26px;
        bottom: 6px;
        background: rgba(255, 255, 255, 0.06);
    }
    .aksara-profile-avatar {
        width: 78px;
        height: 78px;
        font-size: 1.45rem;
        background: linear-gradient(135deg, #154679 0%, #2b74be 100%);
    }
    .aksara-input-group,
    .pwd-group {
        border-color: #e2e8f0 !important;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .aksara-input-group:focus-within,
    .pwd-group:focus-within {
        border-color: #154679 !important;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.12) !important;
    }
    .aksara-input-group .form-control:focus {
        box-shadow: none !important;
    }
    @media (min-width: 992px) {
        .aksara-profile-shell {
            min-height: calc(100vh - 180px);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .aksara-profile-shell > .row {
            width: 100%;
            max-width: 1120px;
        }
    }
</style>
