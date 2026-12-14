<?php
/**
 * PARTIAL VIEW: MODAL KONFIRMASI HAPUS (f_del_master.php)
 * Dimuat secara asinkron (AJAX) ke dalam container #ModalDelete saat tombol hapus diklik.
 * Bersifat reusable (dapat digunakan kembali) untuk:
 * 1. Hapus Master Tabel: mengirim POST ke master_tabel/act_del/
 * 2. Tolak/Hapus Usulan OPD: mengirim POST ke master_tabel_opd/act_del/ (diatur melalui variabel $act_url)
 */

if (empty($datpil)) {
?>
<div class="modal-dialog modal-dialog-centered" style="max-width: 396px;">
    <div class="modal-content text-center" style="border: 1px solid #e2e8f0; border-radius: 14px; padding: 24px; box-shadow: 0 18px 40px rgba(15, 23, 42, 0.16);">
        <div class="aksara-del-icon" style="background: #eef4fb; border-color: #c9dcf0; color: #154679;" aria-hidden="true">
            <i class="bi bi-info-circle"></i>
        </div>
        <h5 class="aksara-del-title">Data Tidak Ditemukan</h5>
        <p class="aksara-del-desc">Data tabel tidak ditemukan atau sudah dihapus dari sistem.</p>
        <div class="mt-3">
            <button type="button" class="btn-aksara-del-cancel w-100" data-bs-dismiss="modal">Tutup</button>
        </div>
    </div>
</div>
<?php
    return;
}

$id         = $datpil->id;
$judul_ind  = $datpil->judul_ind ?? '';
$judul_en   = $datpil->judul_en ?? '';
?>

<div class="modal-dialog modal-dialog-centered" style="max-width: 396px;">
    <div class="modal-content text-center" style="border: 1px solid #e2e8f0; border-radius: 14px; padding: 24px; box-shadow: 0 18px 40px rgba(15, 23, 42, 0.16);">
        <form action="<?php echo !empty($act_url) ? $act_url : base_url('index.php/admin/master_tabel/act_del/'); ?>" name="modal_popup" method="POST">
            <?= csrf_field(); ?>
            <input type="hidden" name="id" value="<?php echo (int)$id; ?>" />
            <input type="hidden" name="scope" value="all" />

            <div class="aksara-del-icon" aria-hidden="true">
                <i class="bi bi-trash3"></i>
            </div>

            <h5 class="aksara-del-title">Hapus Master Tabel?</h5>

            <p class="aksara-del-desc">
                Apakah Anda yakin ingin menghapus tabel <strong><?php echo esc($judul_ind ?: $judul_en); ?></strong>?
            </p>

            <?php if (!empty($all_years)): ?>
                <div class="aksara-del-impact">
                    <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
                    <div>
                        <div class="fw-semibold mb-1">Data &amp; konfigurasi yang ikut terhapus permanen:</div>
                        <ul class="mb-0 ps-3">
                            <?php foreach ($all_years as $y): ?>
                                <li>Tahun <strong><?= esc((string)$y->tahun); ?></strong></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php else: ?>
                <div class="aksara-del-note">Tindakan ini permanen dan tidak dapat dibatalkan.</div>
            <?php endif; ?>

            <div class="aksara-del-actions">
                <button type="button" class="btn-aksara-del-cancel" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn-aksara-del-confirm">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>
