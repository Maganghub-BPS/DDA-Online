<?php
$id_topik     = (int) service('request')->getGet('id_topik');
$id_unitkerja = (string) service('request')->getGet('id_unitkerja');

$db          = \Config\Database::connect();
$query_topik = $db->query('SELECT * FROM m_forumtopic WHERE id_topik = ? LIMIT 1', [$id_topik])->getRow();
$nama_topik  = $query_topik ? $query_topik->nama_topik : 'Komentar Forum';

$unitRow        = $id_unitkerja !== '' ? $db->query('SELECT unitkerja_ind FROM m_unitkerja WHERE id_unitkerja = ? LIMIT 1', [$id_unitkerja])->getRow() : null;
$nama_unitkerja = ($unitRow && !empty($unitRow->unitkerja_ind)) ? $unitRow->unitkerja_ind : strtoupper($id_unitkerja);

$backUrl     = base_URL() . 'index.php/admin/forum_diskusi/view_topik?id=' . urlencode($id_unitkerja);
$currentUser = trim((string) (session()->get('admin_user') ?? ''));
$currentNama = trim((string) (session()->get('admin_nama') ?? $currentUser));
$currentFoto = trim((string) (session()->get('admin_foto') ?? ''));

$commentList  = is_array($data ?? null) ? $data : [];
$commentCount = count($commentList);

// Ambil metadata pengirim & nama instansi dalam 1 query agar tidak terjadi N+1 query
$userMetaMap = [];
if (!empty($commentList)) {
    $usernames = [];
    foreach ($commentList as $cRow) {
        $uKey = strtolower(trim((string) ($cRow->user_id ?? '')));
        if ($uKey !== '') {
            $usernames[$uKey] = trim((string) $cRow->user_id);
        }
    }
    if (!empty($usernames)) {
        $adminRows = $db->table('t_admin a')
            ->select('a.username, a.nama, a.level, a.foto, u.unitkerja_ind')
            ->join('m_unitkerja u', 'u.id_unitkerja = a.id_unitkerja', 'left')
            ->whereIn('a.username', array_values($usernames))
            ->get()
            ->getResult();
        foreach ($adminRows as $ar) {
            $userMetaMap[strtolower(trim((string) $ar->username))] = $ar;
        }
    }
}

$formatIndoDate = static function (?string $rawDate): string {
    $rawDate = trim((string) $rawDate);
    if ($rawDate === '' || $rawDate === '0000-00-00') {
        return '-';
    }
    $ts = strtotime($rawDate);
    if ($ts === false) {
        return $rawDate;
    }
    $bulan = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];
    return date('j', $ts) . ' ' . ($bulan[(int) date('n', $ts)] ?? date('M', $ts)) . ' ' . date('Y', $ts);
};

$resolveRoleMeta = static function (string $username, bool $isSelf, array $userMetaMap, string $fallbackInstansi): array {
    $meta  = $userMetaMap[strtolower($username)] ?? null;
    $level = strtolower(trim((string) ($meta->level ?? '')));
    $foto  = trim((string) ($meta->foto ?? ''));
    if ($isSelf) {
        return ['label' => 'Anda', 'cls' => 'fk-role-self', 'avatar_cls' => 'fk-av-self', 'foto' => $foto, 'is_instansi' => false];
    }
    if ($level === 'lo') {
        return ['label' => 'LO', 'cls' => 'fk-role-bps', 'avatar_cls' => 'fk-av-bps', 'foto' => $foto, 'is_instansi' => false];
    }
    if (in_array($level, ['super admin', 'superadmin', 'admin', 'spv'], true)) {
        return ['label' => 'Admin BPS', 'cls' => 'fk-role-bps', 'avatar_cls' => 'fk-av-bps', 'foto' => $foto, 'is_instansi' => false];
    }
    $instansiLabel = trim((string) ($meta->unitkerja_ind ?? ''));
    if ($instansiLabel === '') {
        $instansiLabel = trim((string) ($meta->nama ?? ''));
    }
    if ($instansiLabel === '') {
        $instansiLabel = $fallbackInstansi !== '' ? $fallbackInstansi : 'Instansi';
    }
    return ['label' => $instansiLabel, 'cls' => 'fk-role-instansi', 'avatar_cls' => 'fk-av-instansi', 'foto' => $foto, 'is_instansi' => true];
};
?>

<style>
    .fk-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    }
    .fk-back-btn {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        flex-shrink: 0;
        transition: all 0.15s ease;
    }
    .fk-back-btn:hover {
        background: #eef4fb;
        border-color: #cbd5e1;
        color: #154679;
    }
    .fk-thread-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }
    .fk-avatar {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        font-weight: 700;
        flex-shrink: 0;
        margin-top: 2px;
        text-transform: uppercase;
    }
    .fk-av-self { background: #154679; color: #ffffff; }
    .fk-av-instansi { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
    .fk-av-bps { background: #f1f5f9; color: #334155; border: 1px solid #e2e8f0; }

    .fk-bubble {
        flex: 1;
        min-width: 0;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        padding: 10px 14px;
    }
    .fk-bubble-instansi {
        background: #ffffff;
    }
    .fk-bubble-self {
        background: #eff6ff;
        border-color: #bfdbfe;
    }
    .fk-role-badge {
        font-size: 0.65rem;
        font-weight: 600;
        padding: 2px 7px;
        border-radius: 5px;
        line-height: 1.2;
    }
    .fk-role-self { background: #154679; color: #ffffff; }
    .fk-role-instansi { background: #ecfdf5; color: #047857; }
    .fk-role-bps { background: #ffffff; color: #64748b; border: 1px solid #e2e8f0; }

    .fk-del-btn {
        background: transparent;
        border: 1px solid transparent;
        color: #64748b;
        font-size: 0.72rem;
        font-weight: 500;
        padding: 2px 7px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.15s ease;
    }
    .fk-del-btn:hover {
        background: #fef2f2;
        border-color: #fecaca;
        color: #b91c3c;
    }
    .fk-reply-box {
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: var(--fs-sm, 0.8125rem);
        color: #0f172a;
    }
    .fk-reply-box:focus {
        border-color: #154679;
        box-shadow: 0 0 0 0.2rem rgba(21, 70, 121, 0.12);
    }
</style>

<!-- Header Topik Diskusi -->
<div class="fk-card mb-3 px-4 py-3">
    <div class="d-flex align-items-center gap-3">
        <a href="<?= esc($backUrl, 'attr'); ?>" class="fk-back-btn" title="Kembali ke Daftar Topik">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div class="min-w-0 flex-grow-1">
            <div class="fw-semibold text-dark" style="font-size: var(--fs-md, 0.875rem); line-height: 1.4;">
                <?= esc($nama_topik); ?>
            </div>
            <div class="text-secondary mt-1" style="font-size: var(--fs-xs, 0.75rem);">
                <?= $commentCount; ?> tanggapan
            </div>
        </div>
    </div>
</div>

<div class="row g-3 align-items-start">
    <!-- Kiri: Riwayat Percakapan -->
    <div class="col-lg-8 col-md-12">
        <div class="fk-card overflow-hidden">
            <div class="px-4 py-3 border-bottom" style="background: #f8fafc;">
                <h6 class="fw-bold mb-0 text-dark" style="font-size: var(--fs-md, 0.875rem);">
                    Riwayat Percakapan
                </h6>
            </div>
            <div class="p-3 p-md-4">
                <?php if (empty($commentList)): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-chat-square-dots d-block mb-2 fs-3 opacity-50"></i>
                        <div class="fw-semibold text-dark" style="font-size: var(--fs-sm, 0.8125rem);">Belum ada komentar</div>
                        <div style="font-size: var(--fs-xs, 0.75rem);">Tulis tanggapan pertama melalui panel di sebelah kanan.</div>
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($commentList as $b):
                            $authorUser = trim((string) ($b->user_id ?? ''));
                            $isSelf     = ($currentUser !== '' && strcasecmp($authorUser, $currentUser) === 0);
                            $roleMeta   = $resolveRoleMeta($authorUser, $isSelf, $userMetaMap, $nama_unitkerja);
                            $authorFoto = $isSelf && $roleMeta['foto'] === '' ? $currentFoto : $roleMeta['foto'];
                            $initial    = $authorUser !== '' ? strtoupper(substr($authorUser, 0, 1)) : '?';
                            $bubbleCls  = $isSelf
                                ? 'fk-bubble-self'
                                : (!empty($roleMeta['is_instansi']) ? 'fk-bubble-instansi' : '');
                        ?>
                            <div class="fk-thread-item">
                                <div class="fk-avatar <?= $roleMeta['avatar_cls']; ?> overflow-hidden" aria-hidden="true">
                                    <?php if ($authorFoto !== ''): ?>
                                        <img src="<?= esc($authorFoto, 'attr'); ?>" alt="" class="w-100 h-100" style="object-fit: cover;" onerror="this.style.display='none';this.nextElementSibling.style.display='inline';">
                                        <span style="display: none;"><?= esc($initial); ?></span>
                                    <?php else: ?>
                                        <?= esc($initial); ?>
                                    <?php endif; ?>
                                </div>
                                <div class="fk-bubble <?= $bubbleCls; ?>">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
                                        <div class="d-flex align-items-center gap-2 min-w-0">
                                            <span class="fw-semibold <?= $isSelf ? 'text-primary' : 'text-dark'; ?>" style="font-size: var(--fs-xs, 0.75rem); <?= $isSelf ? 'color: #154679 !important;' : ''; ?>">
                                                <?= esc($authorUser); ?>
                                            </span>
                                            <span class="fk-role-badge <?= $roleMeta['cls']; ?>">
                                                <?= esc($roleMeta['label']); ?>
                                            </span>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="text-secondary" style="font-size: 0.7rem;">
                                                <?= esc($formatIndoDate($b->tgl_comment ?? '')); ?>
                                            </span>
                                            <?php if ($isSelf): ?>
                                                <form action="<?= base_URL() ?>index.php/admin/forum_diskusi/del_comment" method="post" class="d-inline m-0 form-del-comment">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="id_comment" value="<?= (int) $b->id; ?>">
                                                    <input type="hidden" name="id_topik" value="<?= (int) $id_topik; ?>">
                                                    <input type="hidden" name="id_unitkerja" value="<?= esc($id_unitkerja, 'attr'); ?>">
                                                    <button type="submit" class="fk-del-btn" title="Hapus komentar saya">
                                                        <i class="bi bi-trash"></i><span>Hapus</span>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="text-dark" style="font-size: var(--fs-sm, 0.8125rem); line-height: 1.5; word-break: break-word;">
                                        <?= nl2br(esc($b->comment)); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Kanan: Balas Diskusi -->
    <div class="col-lg-4 col-md-12">
        <div class="fk-card sticky-top overflow-hidden" style="top: 20px;">
            <div class="px-4 py-3 border-bottom" style="background: #f8fafc;">
                <h6 class="fw-bold mb-0 text-dark" style="font-size: var(--fs-md, 0.875rem);">
                    Balas Diskusi
                </h6>
            </div>
            <div class="p-4">
                <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 border mb-3" style="background: #f8fafc; border-color: #e2e8f0 !important;">
                    <div class="fk-avatar fk-av-self m-0 overflow-hidden" style="width: 28px; height: 28px; font-size: 0.68rem;">
                        <?php $selfInit = $currentNama !== '' ? strtoupper(substr($currentNama, 0, 1)) : 'U'; ?>
                        <?php if ($currentFoto !== ''): ?>
                            <img src="<?= esc($currentFoto, 'attr'); ?>" alt="" class="w-100 h-100" style="object-fit: cover;" onerror="this.style.display='none';this.nextElementSibling.style.display='inline';">
                            <span style="display: none;"><?= esc($selfInit); ?></span>
                        <?php else: ?>
                            <?= esc($selfInit); ?>
                        <?php endif; ?>
                    </div>
                    <div class="min-w-0">
                        <div class="fw-semibold text-dark text-truncate" style="font-size: var(--fs-xs, 0.75rem); line-height: 1.25;">
                            <?= esc($currentNama); ?>
                        </div>
                    </div>
                </div>

                <form action="<?= base_URL() ?>index.php/admin/forum_diskusi/add_comment" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_topik" value="<?= esc($id_topik, 'attr'); ?>">
                    <input type="hidden" name="id_unitkerja" value="<?= esc($id_unitkerja, 'attr'); ?>">
                    <div class="mb-3">
                        <label for="forumCommentInput" class="form-label fw-semibold text-dark mb-1" style="font-size: var(--fs-xs, 0.75rem);">
                            Tanggapan
                        </label>
                        <textarea id="forumCommentInput" name="comment" class="form-control form-control-sm fk-reply-box" rows="4" required placeholder="Tulis tanggapan atau arahan untuk instansi..."></textarea>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-sm px-3 mb-0 shadow-none fw-semibold d-inline-flex align-items-center justify-content-center gap-2" style="height: 36px; border-radius: 8px; font-size: var(--fs-sm, 0.8125rem); background-color: #154679; border-color: #154679;">
                            <i class="bi bi-send"></i><span>Kirim Komentar</span>
                        </button>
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
            window.AksaraModal.confirmDelete({
                title: 'Hapus Komentar?',
                bodyHtml: 'Komentar yang dihapus tidak dapat dikembalikan.',
                note: '',
                confirmText: 'Ya, Hapus'
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>
