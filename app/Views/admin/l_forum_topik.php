<?php
$unitkerjalogin    = session()->get('admin_unitkerja');
$isForumPrivileged = ($unitkerjalogin === 'bps' || session()->get('admin_level') === 'kominfo');
$id_unitkerja      = $isForumPrivileged ? (string) service('request')->getGet('id') : (string) $unitkerjalogin;

$db              = \Config\Database::connect();
$query_unitkerja = $db->query('SELECT * FROM m_unitkerja WHERE id_unitkerja = ? LIMIT 1', [$id_unitkerja])->getRow();
$nama_opd        = $query_unitkerja ? $query_unitkerja->unitkerja_ind : 'Forum OPD';

$topikList        = is_array($data ?? null) ? $data : [];
$topikCount       = count($topikList);
$currentForumUser = trim((string) (session()->get('admin_user') ?? ''));

$commentCounts = [];
if (!empty($topikList)) {
    $topikIds = array_values(array_filter(array_map(static fn($r) => (int) $r->id_topik, $topikList)));
    if (!empty($topikIds)) {
        $placeholders = implode(',', array_fill(0, count($topikIds), '?'));
        $rowsCount    = $db->query("SELECT id_topik, COUNT(*) AS jml FROM forumcomment WHERE id_topik IN ($placeholders) GROUP BY id_topik", $topikIds)->getResult();
        foreach ($rowsCount as $rc) {
            $commentCounts[(int) $rc->id_topik] = (int) $rc->jml;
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
?>

<style>
    .ft-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        max-height: calc(100vh - 112px);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    .ft-header {
        background: #ffffff;
        border-bottom: 1px solid #f1f5f9;
        padding: 16px 22px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-shrink: 0;
    }
    .ft-back-btn {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        flex-shrink: 0;
        transition: all 0.15s ease;
    }
    .ft-back-btn:hover {
        background: #eef4fb;
        border-color: #c9dcf0;
        color: #154679;
    }
    .ft-title {
        font-size: 1rem;
        font-weight: 600;
        color: #0f172a;
        margin: 0;
        letter-spacing: -0.01em;
        line-height: 1.25;
    }
    .ft-subtitle {
        font-size: 0.76rem;
        font-weight: 500;
        color: #64748b;
        margin-top: 2px;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }
    .ft-count-dot {
        width: 3px;
        height: 3px;
        border-radius: 50%;
        background: #cbd5e1;
        display: inline-block;
    }
    .ft-search-box {
        width: 230px;
        height: 35px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        display: flex;
        align-items: center;
        padding: 0 10px;
        gap: 7px;
        transition: all 0.15s ease;
    }
    .ft-search-box:focus-within {
        background: #ffffff;
        border-color: #154679;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.1);
    }
    .ft-search-box i {
        color: #94a3b8;
        font-size: 0.82rem;
        flex-shrink: 0;
    }
    .ft-search-box input {
        border: none;
        background: transparent;
        outline: none;
        width: 100%;
        font-size: var(--fs-sm, 0.8125rem);
        color: #0f172a;
    }
    .ft-search-box input::placeholder {
        color: #94a3b8;
    }
    .btn-ft-solid {
        height: 35px;
        padding: 0 14px;
        border-radius: 9px;
        background: #154679;
        border: 1px solid #154679;
        color: #ffffff;
        font-size: var(--fs-sm, 0.8125rem);
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        white-space: nowrap;
        transition: background-color 0.15s ease;
    }
    .btn-ft-solid:hover,
    .btn-ft-solid:focus {
        background: #0f355c;
        border-color: #0f355c;
        color: #ffffff;
    }
    .ft-list-scroll {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f1f5f9;
    }
    .ft-list-scroll::-webkit-scrollbar { width: 6px; }
    .ft-list-scroll::-webkit-scrollbar-track { background: #f1f5f9; }
    .ft-list-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
    .ft-empty-wrap {
        padding: 22px;
    }
    .ft-empty-box {
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        padding: 52px 24px;
        text-align: center;
    }
    .ft-empty-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: #eef4fb;
        color: #154679;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        margin-bottom: 14px;
    }
    .ft-empty-title {
        font-size: 0.96rem;
        font-weight: 600;
        color: #0f172a;
        margin-bottom: 6px;
    }
    .ft-empty-desc {
        font-size: var(--fs-sm, 0.8125rem);
        color: #64748b;
        max-width: 400px;
        margin: 0 auto 18px;
        line-height: 1.5;
    }
    .ft-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 14px 22px;
        border-bottom: 1px solid #f1f5f9;
        color: inherit;
        transition: background-color 0.15s ease;
    }
    .ft-item:last-child {
        border-bottom: none;
    }
    .ft-item:hover {
        background-color: #f8fafc;
    }
    .ft-item-main {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
        flex: 1 1 auto;
        text-decoration: none;
        color: inherit;
    }
    .ft-item:hover .ft-item-chevron {
        color: #154679;
        transform: translateX(2px);
    }
    .btn-ft-del {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        border: 1px solid transparent;
        background: transparent;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.86rem;
        cursor: pointer;
        flex-shrink: 0;
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }
    .btn-ft-del:hover,
    .btn-ft-del:focus {
        background: #fef2f2;
        border-color: #fecaca;
        color: #b91c1c;
    }
    .btn-ft-danger {
        height: 34px;
        padding: 0 14px;
        border-radius: 8px;
        background: #dc2626;
        border: 1px solid #dc2626;
        color: #ffffff;
        font-size: var(--fs-sm, 0.8125rem);
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }
    .btn-ft-danger:hover {
        background: #b91c1c;
        border-color: #b91c1c;
    }
    .ft-icon-box {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #eef4fb;
        color: #154679;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 0.95rem;
    }
    .ft-item-title {
        font-size: var(--fs-md, 0.875rem);
        font-weight: 600;
        color: #0f172a;
        line-height: 1.4;
    }
    .ft-item-meta {
        font-size: var(--fs-xs, 0.75rem);
        color: #64748b;
        margin-top: 2px;
    }
    .ft-item-meta strong {
        font-weight: 500;
        color: #334155;
    }
    .ft-count-chip {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: var(--fs-xs, 0.75rem);
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }
    .ft-count-active {
        background: #eef4fb;
        border: 1px solid #c9dcf0;
        color: #154679;
        font-weight: 600;
    }
    .ft-count-zero {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #64748b;
        font-weight: 500;
    }
    .ft-item-chevron {
        color: #94a3b8;
        font-size: 0.78rem;
        transition: all 0.15s ease;
    }
    .ft-modal-content {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
    }
    .ft-modal-header {
        background: #ffffff;
        border-bottom: 1px solid #f1f5f9;
        padding: 16px 20px;
    }
    .ft-modal-title {
        font-size: 0.96rem;
        font-weight: 600;
        color: #0f172a;
        margin: 0;
    }
    .ft-modal-label {
        font-size: 0.76rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
        display: block;
    }
    .ft-readonly-chip {
        padding: 8px 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: var(--fs-sm, 0.8125rem);
        font-weight: 500;
        color: #334155;
    }
    .ft-textarea {
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        padding: 10px 12px;
        font-size: 0.83rem;
        color: #0f172a;
        transition: all 0.15s ease;
    }
    .ft-textarea:focus {
        border-color: #154679;
        box-shadow: 0 0 0 3px rgba(21, 70, 121, 0.12);
    }
    .ft-textarea::placeholder {
        color: #94a3b8;
    }
    .ft-modal-footer {
        background: #f8fafc;
        border-top: 1px solid #f1f5f9;
        padding: 12px 20px;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
    }
    .btn-ft-cancel {
        height: 34px;
        padding: 0 14px;
        border-radius: 8px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #475569;
        font-size: var(--fs-sm, 0.8125rem);
        font-weight: 500;
    }
    .btn-ft-cancel:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
</style>

<div class="ft-card mb-0">
    <!-- Header -->
    <div class="ft-header">
        <div class="d-flex align-items-center gap-3 min-w-0">
            <?php if ($isForumPrivileged): ?>
                <a href="<?= base_url('index.php/admin/forum_diskusi'); ?>" class="ft-back-btn" title="Kembali ke Forum Diskusi">
                    <i class="bi bi-arrow-left"></i>
                </a>
            <?php endif; ?>
            <div class="min-w-0">
                <h5 class="ft-title">Daftar Topik</h5>
                <div class="ft-subtitle">
                    <span class="text-truncate"><?= esc($nama_opd); ?></span>
                    <span class="ft-count-dot" aria-hidden="true"></span>
                    <span><?= $topikCount; ?> topik</span>
                </div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <div class="ft-search-box">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="text" id="searchTopik" placeholder="Cari topik diskusi..." autocomplete="off">
            </div>
            <button type="button" class="btn-ft-solid" data-bs-toggle="modal" data-bs-target="#ModalTambahTopik">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                <span>Tambah Topik</span>
            </button>
        </div>
    </div>

    <!-- Daftar Topik -->
    <div class="ft-list-scroll">
        <?php if (empty($topikList)): ?>
            <div class="ft-empty-wrap">
                <div class="ft-empty-box">
                    <div class="ft-empty-icon" aria-hidden="true">
                        <i class="bi bi-chat-dots"></i>
                    </div>
                    <div class="ft-empty-title">Belum Ada Topik Diskusi</div>
                    <div class="ft-empty-desc">
                        Mulai diskusi baru untuk koordinasi pengisian tabel, verifikasi data, atau konfirmasi catatan dengan instansi terkait.
                    </div>
                    <button type="button" class="btn-ft-solid" data-bs-toggle="modal" data-bs-target="#ModalTambahTopik">
                        <i class="bi bi-plus-lg" aria-hidden="true"></i>
                        <span>Buat Topik Pertama</span>
                    </button>
                </div>
            </div>
        <?php else: ?>
            <div id="topikListContainer">
                <?php foreach ($topikList as $b):
                    $jmlhcomment    = $commentCounts[(int) $b->id_topik] ?? 0;
                    $topikUrl       = base_URL() . 'index.php/admin/forum_diskusi/view_comment?id_unitkerja=' . urlencode((string) $id_unitkerja) . '&id_topik=' . (int) $b->id_topik;
                    $authorUser     = trim((string) ($b->user_id ?? ''));
                    $tglTopik       = $formatIndoDate($b->tgl_buat ?? '');
                    $canDeleteTopik = ($currentForumUser !== '' && $authorUser !== '' && strcasecmp($authorUser, $currentForumUser) === 0);
                ?>
                    <div class="ft-item topik-item" data-search="<?= esc(mb_strtolower(($b->nama_topik ?? '') . ' ' . $authorUser, 'UTF-8'), 'attr'); ?>">
                        <a href="<?= esc($topikUrl, 'attr'); ?>" class="ft-item-main">
                            <div class="ft-icon-box" aria-hidden="true">
                                <i class="bi bi-chat-left-text"></i>
                            </div>
                            <div class="min-w-0">
                                <div class="ft-item-title">
                                    <?= esc($b->nama_topik); ?>
                                </div>
                                <div class="ft-item-meta">
                                    Oleh <strong><?= esc($authorUser !== '' ? $authorUser : '-'); ?></strong> &middot; <?= esc($tglTopik); ?>
                                </div>
                            </div>
                        </a>
                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                            <a href="<?= esc($topikUrl, 'attr'); ?>" class="text-decoration-none">
                                <span class="ft-count-chip <?= $jmlhcomment > 0 ? 'ft-count-active' : 'ft-count-zero'; ?>">
                                    <?= $jmlhcomment; ?> komentar
                                </span>
                            </a>
                            <?php if ($canDeleteTopik): ?>
                                <button type="button"
                                        class="btn-ft-del"
                                        title="Hapus topik ini"
                                        aria-label="Hapus topik"
                                        data-bs-toggle="modal"
                                        data-bs-target="#ModalHapusTopik"
                                        data-id="<?= (int) $b->id_topik; ?>"
                                        data-title="<?= esc($b->nama_topik, 'attr'); ?>"
                                        data-comments="<?= $jmlhcomment; ?>">
                                    <i class="bi bi-trash3" aria-hidden="true"></i>
                                </button>
                            <?php endif; ?>
                            <a href="<?= esc($topikUrl, 'attr'); ?>" class="text-decoration-none d-inline-flex align-items-center ps-1" aria-label="Buka topik">
                                <i class="bi bi-chevron-right ft-item-chevron" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div id="topikNoResult" class="ft-empty-wrap d-none">
                <div class="ft-empty-box" style="padding: 36px 20px;">
                    <div class="ft-empty-icon" style="width: 42px; height: 42px; font-size: 1.1rem; margin-bottom: 10px;" aria-hidden="true">
                        <i class="bi bi-search"></i>
                    </div>
                    <div class="ft-empty-title" style="font-size: 0.9rem;">Topik tidak ditemukan</div>
                    <div class="ft-empty-desc mb-0">Coba kata kunci pencarian lain.</div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Tambah Topik Diskusi -->
<div class="modal fade" id="ModalTambahTopik" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg ft-modal-content">
            <div class="modal-header ft-modal-header">
                <div class="d-flex align-items-center gap-2">
                    <span class="ft-icon-box" style="width: 30px; height: 30px; border-radius: 8px; font-size: 0.85rem;" aria-hidden="true">
                        <i class="bi bi-chat-square-text"></i>
                    </span>
                    <h6 class="ft-modal-title">Tambah Topik Diskusi</h6>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.75rem;"></button>
            </div>
            <form action="<?= base_URL(); ?>index.php/admin/forum_diskusi/act_add_topik" method="post">
                <?= csrf_field(); ?>
                <input type="hidden" name="id_unitkerja" value="<?= esc($id_unitkerja, 'attr'); ?>">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="ft-modal-label">Instansi</label>
                        <div class="ft-readonly-chip"><?= esc($nama_opd); ?></div>
                    </div>
                    <div>
                        <label for="inputNamaTopik" class="ft-modal-label">Judul / Topik Diskusi</label>
                        <textarea id="inputNamaTopik" name="nama_topik" class="form-control ft-textarea" rows="3" required placeholder="Contoh: Konfirmasi data tabel 2.1.3 tahun 2025..."></textarea>
                    </div>
                </div>
                <div class="modal-footer ft-modal-footer">
                    <button type="button" class="btn btn-ft-cancel shadow-none" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-ft-solid" style="height: 34px;">
                        <span>Simpan Topik</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Hapus Topik Diskusi (1 Modal Bersama) -->
<div class="modal fade" id="ModalHapusTopik" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <div class="modal-content shadow-lg ft-modal-content">
            <div class="modal-header ft-modal-header">
                <div class="d-flex align-items-center gap-2">
                    <span class="ft-icon-box" style="width: 30px; height: 30px; border-radius: 8px; font-size: 0.85rem; background: #fef2f2; color: #b91c1c;" aria-hidden="true">
                        <i class="bi bi-trash3"></i>
                    </span>
                    <h6 class="ft-modal-title">Hapus Topik Diskusi</h6>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.75rem;"></button>
            </div>
            <form action="<?= base_URL(); ?>index.php/admin/forum_diskusi/del_topik" method="post">
                <?= csrf_field(); ?>
                <input type="hidden" name="id_unitkerja" value="<?= esc($id_unitkerja, 'attr'); ?>">
                <input type="hidden" name="id_topik" id="hapusIdTopik" value="">
                <div class="modal-body p-4">
                    <p class="mb-2" style="font-size: 0.86rem; color: #334155;">
                        Yakin ingin menghapus topik diskusi berikut?
                    </p>
                    <div id="hapusJudulTopik" class="ft-readonly-chip mb-2" style="color: #0f172a; font-weight: 600;"></div>
                    <p id="hapusInfoKomentar" class="mb-0" style="font-size: 0.78rem; color: #b91c1c;"></p>
                </div>
                <div class="modal-footer ft-modal-footer">
                    <button type="button" class="btn btn-ft-cancel shadow-none" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-ft-danger">
                        <i class="bi bi-trash3" aria-hidden="true"></i>
                        <span>Hapus Topik</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var hapusModal = document.getElementById('ModalHapusTopik');
    if (hapusModal) {
        hapusModal.addEventListener('show.bs.modal', function (event) {
            var btn = event.relatedTarget;
            if (!btn) return;
            var idTopik = btn.getAttribute('data-id') || '';
            var judul = btn.getAttribute('data-title') || '';
            var comments = parseInt(btn.getAttribute('data-comments') || '0', 10);
            document.getElementById('hapusIdTopik').value = idTopik;
            document.getElementById('hapusJudulTopik').textContent = judul;
            var infoEl = document.getElementById('hapusInfoKomentar');
            if (infoEl) {
                infoEl.textContent = comments > 0
                    ? comments + ' komentar di dalam topik ini juga akan ikut terhapus.'
                    : 'Tindakan ini tidak dapat dibatalkan.';
            }
        });
    }

    var searchInput = document.getElementById('searchTopik');
    var items = document.querySelectorAll('.topik-item');
    var noResult = document.getElementById('topikNoResult');
    if (!searchInput) return;

    searchInput.addEventListener('input', function () {
        var keyword = this.value.toLowerCase().trim();
        var visible = 0;
        items.forEach(function (item) {
            var text = item.getAttribute('data-search') || '';
            var match = (keyword === '' || text.indexOf(keyword) !== -1);
            item.style.display = match ? 'flex' : 'none';
            if (match) visible++;
        });
        if (noResult) {
            noResult.classList.toggle('d-none', visible > 0 || items.length === 0);
        }
    });
});
</script>
