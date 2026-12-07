<?php
$id            = $datpil->id;
$judul_ind     = $datpil->judul_ind;
$unitkerja_ind = $datpil->unitkerja_ind;
?>

<div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
        <div class="modal-header bg-white border-bottom py-3 px-4">
            <div class="d-flex align-items-center gap-2">
                <div class="rounded-3 d-flex align-items-center justify-content-center text-white" style="width: 34px; height: 34px; background-color: #154679;">
                    <i class="bi bi-clipboard-check"></i>
                </div>
                <h6 class="modal-title fw-bold text-dark mb-0" id="myModalLabel">Verifikasi Pemeriksaan Data</h6>
            </div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <form action="<?php echo site_url('admin/dda/act_periksa'); ?>" name="modal_popup" method="POST">
            <?= csrf_field(); ?>
            <input type="hidden" name="id" value="<?php echo $id; ?>" />
            <input type="hidden" name="unitkerja" value="<?php echo esc($datpil->target_unitkerja ?? ''); ?>" />

            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold text-dark text-xs mb-1">Instansi</label>
                    <div class="p-2 px-3 bg-light rounded-3 text-dark fw-semibold text-xs"><?php echo esc($unitkerja_ind); ?></div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold text-dark text-xs mb-1">Judul Tabel</label>
                    <div class="p-2 px-3 bg-light rounded-3 text-dark fw-semibold text-xs"><?php echo esc($judul_ind); ?></div>
                </div>

                <div>
                    <label class="form-label fw-semibold text-dark text-xs mb-1">Catatan Pemeriksaan</label>
                    <textarea name="catatan" class="form-control form-control-sm" rows="3" style="border-radius: 10px; font-size: 0.84rem;"></textarea>
                </div>
            </div>

            <div class="modal-footer bg-white border-top px-4 py-2 justify-content-between">
                <button type="button" class="btn btn-light btn-sm border text-secondary px-3 mb-0 shadow-none" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm px-4 mb-0 shadow-none fw-semibold" style="background-color: #154679; border-color: #154679; border-radius: 8px;">
                    <i class="bi bi-check-lg me-1"></i> Konfirmasi Selesai
                </button>
            </div>
        </form>
    </div>
</div>
