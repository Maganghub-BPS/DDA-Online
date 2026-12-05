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
<div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
    <div class="modal-content border-0 shadow-lg rounded-4 p-4 text-center">
        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle" style="width: 56px; height: 56px; background-color: #eef4fb; color: #154679;">
            <i class="bi bi-info-circle fs-3"></i>
        </div>
        <h5 class="fs-5 fw-bold text-dark mb-1">Data Tidak Ditemukan</h5>
        <p class="text-muted small mb-4">Data tabel tidak ditemukan atau sudah dihapus dari sistem.</p>
        <div class="d-flex justify-content-center">
            <button type="button" class="btn btn-light border px-4 py-2 rounded-3 text-secondary fw-semibold mb-0 shadow-none" data-bs-dismiss="modal">Tutup</button>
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

<div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
    <div class="modal-content border-0 shadow-lg rounded-4 p-4 text-center">
        <form action="<?php echo !empty($act_url) ? $act_url : base_url('index.php/admin/master_tabel/act_del/'); ?>" name="modal_popup" method="POST">
            <?= csrf_field(); ?>
            <input type="hidden" name="id" value="<?php echo (int)$id; ?>" />
            <input type="hidden" name="scope" value="all" />

            <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle" style="width: 60px; height: 60px; border: 3px solid rgba(225, 29, 72, 0.25); color: #e11d48;">
                <i class="bi bi-exclamation-lg fs-2"></i>
            </div>

            <h5 class="fs-5 fw-bold text-dark mb-2">Hapus Master Tabel?</h5>

            <p class="text-muted small mb-2" style="line-height: 1.55;">
                Apakah Anda yakin ingin menghapus tabel <strong class="text-dark"><?php echo esc($judul_ind ?: $judul_en); ?></strong>?
            </p>

            <?php if (!empty($all_years)): ?>
                <div class="text-start bg-light rounded-3 px-3 py-2 mb-3 small">
                    <div class="text-danger fw-semibold mb-1">Data &amp; konfigurasi yang ikut terhapus permanen:</div>
                    <ul class="mb-0 ps-3 text-dark">
                        <?php foreach ($all_years as $y): ?>
                            <li>Tahun <strong><?= esc((string)$y->tahun); ?></strong></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php else: ?>
                <p class="text-danger small mb-3">Tindakan ini tidak dapat dibatalkan.</p>
            <?php endif; ?>

            <div class="d-flex align-items-center justify-content-center gap-2 mt-3">
                <button type="button" class="btn btn-light border px-4 py-2 rounded-3 text-secondary fw-semibold mb-0 shadow-none" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger px-4 py-2 rounded-3 fw-semibold mb-0 shadow-none">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>
