<?php
$id_topik = (int)service('request')->getGet('id_topik');
$id_unitkerja = (string)service('request')->getGet('id_unitkerja');

$db = \Config\Database::connect();
$query_topik = $db->query("SELECT * FROM m_forumtopic WHERE id_topik = ? LIMIT 1", [$id_topik])->getRow();
$nama_topik = $query_topik ? $query_topik->nama_topik : 'Komentar Forum';
$backUrl = base_URL() . 'index.php/admin/forum_diskusi/view_topik?id=' . urlencode($id_unitkerja);
?>

<div class="card border-0 shadow-sm border-radius-2xl mb-3">
    <div class="card-body py-3 px-4">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="<?= esc($backUrl, 'attr'); ?>" class="btn btn-sm btn-light border-0 me-1 shadow-none bg-light-subtle d-inline-flex align-items-center justify-content-center" style="border-radius: 8px; width: 34px; height: 34px;" title="Kembali">
                <i class="bi bi-arrow-left"></i>
            </a>
            <span class="fw-bold text-dark" style="font-size: var(--fs-md);">
                <i class="bi bi-chat-dots me-1" style="color: #154679;"></i>Komentar:
            </span>
            <span class="text-secondary fw-semibold" style="font-size: var(--fs-sm);"><?= esc($nama_topik); ?></span>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8 col-md-12">
        <div class="card border-0 shadow-sm border-radius-2xl h-100 overflow-hidden">
            <div class="card-header bg-white py-3 px-4 border-bottom">
                <h6 class="fw-bold mb-0 text-dark" style="font-size: var(--fs-md);">
                    <i class="bi bi-chat-left-text me-2" style="color: #154679;"></i>Daftar Komentar
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="10%" class="text-center text-xxs text-uppercase text-secondary fw-bold py-2">No.</th>
                                <th width="68%" class="text-xxs text-uppercase text-secondary fw-bold py-2">Komentar</th>
                                <th width="22%" class="text-center text-xxs text-uppercase text-secondary fw-bold py-2">Pengguna</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (empty($data)) {
                                echo "<tr><td colspan='3' class='text-center py-5 text-muted text-xs'><i class='bi bi-chat-square-dots me-2 d-block mb-2 fs-4 opacity-50'></i>Belum ada komentar</td></tr>";
                            } else {
                                $no = (isset($offset) ? $offset : 0) + 1;
                                foreach ($data as $b) {
                            ?>
                            <tr>
                                <td class="text-center text-muted fw-semibold text-xs"><?= $no; ?></td>
                                <td class="py-2">
                                    <div class="text-dark text-xs py-2 px-3 rounded-3 bg-light"><?= nl2br(esc($b->comment)); ?></div>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                        <span class="badge bg-light text-secondary border px-2.5 py-1 text-xxs fw-semibold">
                                            <i class="bi bi-person me-1"></i><?= esc($b->user_id); ?>
                                        </span>
                                        <?php if (strcasecmp(trim((string)($b->user_id ?? '')), trim((string)(session()->get('admin_user') ?? ''))) === 0): ?>
                                            <form action="<?= base_URL() ?>index.php/admin/forum_diskusi/del_comment" method="post" class="d-inline m-0 form-del-comment">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id_comment" value="<?= (int)$b->id; ?>">
                                                <input type="hidden" name="id_topik" value="<?= (int)$id_topik; ?>">
                                                <input type="hidden" name="id_unitkerja" value="<?= esc($id_unitkerja, 'attr'); ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger border-0 p-1 mb-0 shadow-none d-inline-flex align-items-center justify-content-center" style="width: 26px; height: 26px; border-radius: 6px;" title="Hapus komentar saya">
                                                    <i class="bi bi-trash" style="font-size: 0.78rem;"></i>
                                                </button>
                                            </form>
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
    </div>

    <div class="col-lg-4 col-md-12">
        <div class="card border-0 shadow-sm border-radius-2xl sticky-top overflow-hidden" style="top: 20px;">
            <div class="card-header bg-white py-3 px-4 border-bottom">
                <h6 class="fw-bold mb-0 text-dark" style="font-size: var(--fs-md);">
                    <i class="bi bi-plus-circle me-2" style="color: #154679;"></i>Tambah Komentar
                </h6>
            </div>
            <div class="card-body p-4">
                <form action="<?php echo base_URL() ?>index.php/admin/forum_diskusi/add_comment" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_topik" value="<?= esc($id_topik, 'attr'); ?>">
                    <input type="hidden" name="id_unitkerja" value="<?= esc($id_unitkerja, 'attr'); ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark text-xs mb-1">Tanggapan / Komentar</label>
                        <textarea name="comment" class="form-control form-control-sm" rows="4" required style="border-radius: 10px; font-size: var(--fs-sm);"></textarea>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-sm px-3 mb-0 shadow-none fw-semibold d-inline-flex align-items-center justify-content-center gap-1" style="height: 36px; border-radius: 8px; font-size: var(--fs-sm); background-color: #154679; border-color: #154679;">
                            <i class="bi bi-send"></i> Simpan Komentar
                        </button>
                        <a href="<?= esc($backUrl, 'attr'); ?>" class="btn btn-outline-danger btn-sm px-3 mb-0 shadow-none fw-semibold d-inline-flex align-items-center justify-content-center gap-1" style="height: 36px; border-radius: 8px; font-size: var(--fs-sm); border-color: #ef4444; color: #dc2626;">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.form-del-comment').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (typeof Swal === 'undefined') {
                if (!confirm('Hapus komentar ini?')) e.preventDefault();
                return;
            }
            e.preventDefault();
            Swal.fire({
                title: 'Hapus Komentar?',
                text: 'Komentar yang dihapus tidak dapat dikembalikan.',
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
    });
});
</script>
