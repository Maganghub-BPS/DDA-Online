<?php
$data = (object)$data;
$logoUrl = !empty($data->logo) ? base_url('upload/' . $data->logo) : '';
$nipDigits = strlen(preg_replace('/\D/', '', (string)($data->nip_kepsek ?? '')));
?>

<style>
    .pengguna-card {
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }
    .pengguna-banner {
        background: linear-gradient(135deg, #154679 0%, #1e5b99 100%);
        padding: 20px 22px 48px;
        color: #ffffff;
    }
    .pengguna-status-pill {
        background: rgba(255, 255, 255, 0.16);
        color: #ffffff;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 999px;
    }
    .pengguna-logo-row {
        padding: 0 22px;
        margin-top: -36px;
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 12px;
    }
    .pengguna-logo-box {
        position: relative;
        width: 82px;
        height: 82px;
        border-radius: 16px;
        background: #ffffff;
        border: 2px solid #e2e8f0;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        cursor: pointer;
        flex-shrink: 0;
    }
    .pengguna-logo-box img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 6px;
    }
    .pengguna-logo-overlay {
        position: absolute;
        inset: 0;
        background: rgba(13, 44, 77, 0.75);
        color: #ffffff;
        font-size: 0.72rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        opacity: 0;
        transition: opacity 0.15s ease;
    }
    .pengguna-logo-box:hover .pengguna-logo-overlay {
        opacity: 1;
    }
    .pengguna-upload-btn {
        font-size: 0.78rem;
        font-weight: 600;
        color: #154679;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 6px 12px;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease;
        margin-bottom: 4px;
    }
    .pengguna-upload-btn:hover {
        background: #eff6ff;
        border-color: #93c5fd;
    }
    .pengguna-leader-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
    }
    .pengguna-avatar {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #154679;
        color: #ffffff;
        font-size: 0.8rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .pengguna-section-label {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #154679;
        margin-bottom: 10px;
    }
    .pengguna-input {
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 9px 12px;
        font-size: 0.88rem;
        background: #ffffff;
        color: #0f172a;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .pengguna-input:focus {
        border-color: #154679 !important;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.1) !important;
    }
</style>

<form action="<?php echo base_URL(); ?>index.php/admin/pengguna/act_edt" method="post" accept-charset="utf-8" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="idp" value="<?php echo esc($data->id); ?>">

    <div class="row g-4 align-items-stretch">
        <!-- KIRI: Kartu Pratinjau Identitas & Upload Logo -->
        <div class="col-lg-5 d-flex">
            <div class="pengguna-card w-100 d-flex flex-column">
                <div class="pengguna-banner d-flex align-items-center justify-content-between">
                    <span class="d-inline-flex align-items-center gap-2 fw-semibold" style="font-size: 0.78rem;">
                        <span style="width: 8px; height: 8px; border-radius: 99px; background: #F26522; display: inline-block;"></span>
                        Pratinjau Identitas
                    </span>
                    <span class="pengguna-status-pill">Aktif</span>
                </div>

                <div class="pengguna-logo-row">
                    <label for="inputLogoInstansi" class="pengguna-logo-box mb-0" title="Klik untuk ganti logo">
                        <div id="logoPlaceholder" class="text-center p-1 <?php echo $logoUrl ? 'd-none' : ''; ?>">
                            <i class="bi bi-building fs-3 d-block" style="color: #154679;"></i>
                            <span class="text-muted" style="font-size: var(--fs-2xs); font-weight: 600;">Logo</span>
                        </div>
                        <img id="logoPreviewImg" src="<?php echo esc($logoUrl); ?>" alt="Logo Instansi" class="<?php echo $logoUrl ? '' : 'd-none'; ?>">
                        <div class="pengguna-logo-overlay">Ganti Logo</div>
                    </label>
                    <input type="file" id="inputLogoInstansi" name="logo" accept=".png,.jpg,.jpeg" class="d-none" tabindex="5">

                    <label for="inputLogoInstansi" class="pengguna-upload-btn mb-1">
                        <i class="bi bi-image me-1"></i> Unggah Logo (.png/.jpg)
                    </label>
                </div>

                <div class="p-4 pt-3 flex-grow-1 d-flex flex-column justify-content-between gap-3">
                    <div>
                        <h5 id="liveNamaInstansi" class="fw-bold text-dark mb-1" style="font-size: var(--fs-lg); line-height: 1.35;">
                            <?php echo esc($data->nama ?: 'Nama Instansi'); ?>
                        </h5>
                        <p id="liveAlamatInstansi" class="text-secondary mb-0" style="font-size: var(--fs-sm); line-height: 1.55;">
                            <?php echo esc($data->alamat ?: 'Alamat instansi belum diisi'); ?>
                        </p>
                        <div id="logoFileNameInfo" class="text-muted mt-2 d-none" style="font-size: var(--fs-xs);">
                            <i class="bi bi-paperclip me-1"></i><span id="logoFileNameText"></span>
                        </div>
                    </div>

                    <div class="pengguna-leader-box">
                        <div class="text-uppercase text-muted fw-bold mb-2" style="font-size: var(--fs-2xs); letter-spacing: 0.05em;">
                            Pimpinan / Kepala Instansi
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span id="liveLeaderInitials" class="pengguna-avatar">AS</span>
                            <div class="min-w-0">
                                <div id="liveKepsek" class="fw-bold text-dark text-truncate" style="font-size: var(--fs-md);">
                                    <?php echo esc($data->kepsek ?: '-'); ?>
                                </div>
                                <div class="text-secondary" style="font-size: var(--fs-xs); font-family: monospace;">
                                    NIP. <span id="liveNipKepsek"><?php echo esc($data->nip_kepsek ?: '-'); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- KANAN: Form Konfigurasi Terstruktur -->
        <div class="col-lg-7 d-flex">
            <div class="pengguna-card w-100 d-flex flex-column">
                <div class="px-4 py-3 border-bottom d-flex align-items-center gap-3" style="border-color: #f1f5f9 !important;">
                    <div class="d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 38px; height: 38px; border-radius: 10px; background: linear-gradient(135deg, #154679 0%, #1e5b99 100%);">
                        <i class="bi bi-building-gear fs-5"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold text-dark" style="font-size: var(--fs-lg);">Konfigurasi Instansi</h5>
                        <div class="text-muted" style="font-size: var(--fs-xs);">Informasi resmi untuk kop laporan dan identitas portal.</div>
                    </div>
                </div>

                <div class="p-4 flex-grow-1">
                    <div class="mb-4">
                        <div class="pengguna-section-label">1. Identitas &amp; Alamat</div>
                        <div class="mb-3">
                            <label for="inpNamaInstansi" class="form-label fw-semibold text-dark mb-1" style="font-size: var(--fs-sm);">Nama Instansi</label>
                            <input id="inpNamaInstansi" type="text" name="nama" required value="<?php echo esc($data->nama); ?>"
                                   class="form-control pengguna-input shadow-none"
                                   placeholder="Contoh: BPS Provinsi Jawa Tengah" tabindex="1">
                        </div>
                        <div class="mb-0">
                            <label for="inpAlamatInstansi" class="form-label fw-semibold text-dark mb-1" style="font-size: var(--fs-sm);">Alamat Lengkap</label>
                            <textarea id="inpAlamatInstansi" name="alamat" required rows="3"
                                      class="form-control pengguna-input shadow-none"
                                      placeholder="Contoh: Jl. Pahlawan No. 6 Semarang" tabindex="2"><?php echo esc($data->alamat); ?></textarea>
                        </div>
                    </div>

                    <div class="pt-3 border-top" style="border-color: #f1f5f9 !important;">
                        <div class="pengguna-section-label">2. Pimpinan / Penanggung Jawab</div>
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label for="inpKepsek" class="form-label fw-semibold text-dark mb-1" style="font-size: var(--fs-sm);">Nama Pimpinan / Kepala</label>
                                <input id="inpKepsek" type="text" name="kepsek" required value="<?php echo esc($data->kepsek); ?>"
                                       class="form-control pengguna-input shadow-none"
                                       placeholder="Masukkan nama lengkap beserta gelar" tabindex="3">
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <label for="inpNipKepsek" class="form-label fw-semibold text-dark mb-0" style="font-size: var(--fs-sm);">NIP Pimpinan</label>
                                    <span id="nipDigitCounter" class="text-muted" style="font-size: var(--fs-xs); font-family: monospace;"><?php echo $nipDigits; ?>/18 digit</span>
                                </div>
                                <input id="inpNipKepsek" type="text" name="nip_kepsek" required value="<?php echo esc($data->nip_kepsek); ?>"
                                       class="form-control pengguna-input shadow-none" style="font-family: monospace;"
                                       placeholder="18 digit angka tanpa spasi" tabindex="4">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="px-4 py-3 border-top d-flex justify-content-between align-items-center" style="background: #f8fafc; border-color: #f1f5f9 !important;">
                    <a href="<?php echo base_URL(); ?>index.php/admin" class="btn btn-light btn-sm border text-secondary px-3 fw-semibold shadow-none" style="border-radius: 9px; height: 36px; display: inline-flex; align-items: center;">
                        Batal
                    </a>
                    <button type="submit" class="btn text-white btn-sm px-4 fw-semibold shadow-none d-inline-flex align-items-center gap-1" style="border-radius: 9px; height: 36px; background: linear-gradient(135deg, #154679 0%, #1e5b99 100%); border: none;" tabindex="6">
                        <i class="bi bi-check2-circle"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var inpNama = document.getElementById('inpNamaInstansi');
    var inpAlamat = document.getElementById('inpAlamatInstansi');
    var inpKepsek = document.getElementById('inpKepsek');
    var inpNip = document.getElementById('inpNipKepsek');
    var inpLogo = document.getElementById('inputLogoInstansi');

    function getInitials(name) {
        var cleaned = (name || '').replace(/\b(Dr\.?|Prof\.?|Ir\.?|H\.?|Hj\.?|S\.?\w+|M\.?\w+)\b/gi, ' ').trim();
        var parts = (cleaned || name || 'A').split(/\s+/).filter(Boolean);
        if (parts.length >= 2) {
            return (parts[0][0] + parts[1][0]).toUpperCase();
        }
        return (parts[0] || 'A').slice(0, 2).toUpperCase();
    }

    function syncInitials() {
        var el = document.getElementById('liveLeaderInitials');
        if (el && inpKepsek) el.textContent = getInitials(inpKepsek.value);
    }

    if (inpNama) {
        inpNama.addEventListener('input', function () {
            document.getElementById('liveNamaInstansi').textContent = this.value.trim() || 'Nama Instansi';
        });
    }
    if (inpAlamat) {
        inpAlamat.addEventListener('input', function () {
            document.getElementById('liveAlamatInstansi').textContent = this.value.trim() || 'Alamat instansi belum diisi';
        });
    }
    if (inpKepsek) {
        inpKepsek.addEventListener('input', function () {
            document.getElementById('liveKepsek').textContent = this.value.trim() || '-';
            syncInitials();
        });
        syncInitials();
    }
    if (inpNip) {
        inpNip.addEventListener('input', function () {
            var val = this.value.trim();
            document.getElementById('liveNipKepsek').textContent = val || '-';
            document.getElementById('nipDigitCounter').textContent = val.replace(/\D/g, '').length + '/18 digit';
        });
    }
    if (inpLogo) {
        inpLogo.addEventListener('change', function () {
            var file = this.files && this.files[0];
            if (!file) return;
            var infoWrap = document.getElementById('logoFileNameInfo');
            var infoText = document.getElementById('logoFileNameText');
            if (infoWrap && infoText) {
                infoText.textContent = file.name;
                infoWrap.classList.remove('d-none');
            }
            var reader = new FileReader();
            reader.onload = function (e) {
                var img = document.getElementById('logoPreviewImg');
                var ph = document.getElementById('logoPlaceholder');
                if (img) {
                    img.src = e.target.result;
                    img.classList.remove('d-none');
                }
                if (ph) ph.classList.add('d-none');
            };
            reader.readAsDataURL(file);
        });
    }
});
</script>
