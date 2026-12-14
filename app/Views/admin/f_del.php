<?php

	$id			= $datpil->id;

	$kepentingan_kel		= $datpil->kepentingan_kel;

	$kepentingan_uraian		= $datpil->kepentingan_uraian;

?>

<div class="modal-dialog modal-dialog-centered" style="max-width: 396px;">
    <div class="modal-content text-center" style="border: 1px solid #e2e8f0; border-radius: 14px; padding: 24px; box-shadow: 0 18px 40px rgba(15, 23, 42, 0.16);">
        <form action="<?php echo base_URL()?>index.php/admin/oi/act_del/" name="modal_popup" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?php echo $id; ?>" />

            <div class="aksara-del-icon" aria-hidden="true">
                <i class="bi bi-trash3"></i>
            </div>

            <h5 class="aksara-del-title">Hapus Data?</h5>

            <p class="aksara-del-desc">
                Apakah Anda yakin ingin menghapus data <strong><?php echo htmlspecialchars($kepentingan_kel . ' : ' . $kepentingan_uraian); ?></strong>?
            </p>
            <div class="aksara-del-note">Tindakan ini permanen dan tidak dapat dibatalkan.</div>

            <div class="aksara-del-actions">
                <button type="button" class="btn-aksara-del-cancel" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn-aksara-del-confirm">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>
