<?php
$unitkerjalogin = session()->get('admin_unitkerja');
$isForumPrivileged = ($unitkerjalogin === 'bps' || session()->get('admin_level') === 'kominfo');
$id_unitkerja = $isForumPrivileged ? (string)service('request')->getGet('id') : (string)$unitkerjalogin;
$hariini = tgl_jam_sql(date('Y-m-d'));

$db = \Config\Database::connect();
$query_unitkerja = $db->query("SELECT * FROM m_unitkerja WHERE id_unitkerja = ? LIMIT 1", [$id_unitkerja])->getRow();
$nama_opd = $query_unitkerja ? $query_unitkerja->unitkerja_ind : 'Forum OPD';

$commentCounts = [];
if (!empty($data)) {
    $topikIds = array_values(array_filter(array_map(fn($r) => (int)$r->id_topik, $data)));
    if (!empty($topikIds)) {
        $placeholders = implode(',', array_fill(0, count($topikIds), '?'));
        $rowsCount = $db->query("SELECT id_topik, COUNT(*) AS jml FROM forumcomment WHERE id_topik IN ($placeholders) GROUP BY id_topik", $topikIds)->getResult();
        foreach ($rowsCount as $rc) {
            $commentCounts[(int)$rc->id_topik] = (int)$rc->jml;
        }
    }
}
?>

<style>
    #tableTopik thead th { 
        font-size: 0.75rem; 
        text-transform: uppercase; 
        letter-spacing: 0.05em;
        background-color: #f8fafc !important; 
        color: #6c757d; 
        font-weight: 700; 
        border-top: none;
        padding: 12px 15px;
        position: sticky;
        top: 0;
        z-index: 10;
        box-shadow: inset 0 -2px 0 #e2e8f0;
        vertical-align: middle;
    }
    .topik-judul-cell { min-width: 350px; white-space: normal !important; }
    .table-hover tbody tr:hover { background-color: rgba(21, 70, 121, 0.03); transition: background-color 0.2s ease; }
    .topik-row td { padding: 0.85rem 1rem; border-bottom: 1px solid #f1f3f5; }
    .btn-theme { 
        background-color: #154679; 
        border: none; 
        color: white; 
        font-weight: 600;
        border-radius: 10px;
    }
    .btn-theme:hover {
        background-color: #0d2e53;
        color: white;
        box-shadow: 0 4px 12px rgba(21, 70, 121, 0.2);
    }
    .search-container .input-group-text { border-radius: 10px 0 0 10px; }
    .search-container .form-control { border-radius: 0 10px 10px 0; }

    /* Kontainer scroll internal agar scrollbar ada di dalam dan header tetap terlihat */
    .table-scroll-container {
        max-height: calc(100vh - 235px);
        min-height: 350px;
        height: 100%;
        flex: 1 1 auto;
        overflow-y: auto;
        overflow-x: auto;
        position: relative;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f1f5f9;
    }
    .table-scroll-container::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    .table-scroll-container::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 4px;
    }
    .table-scroll-container::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }
    .table-scroll-container::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
</style>

<div class="card border-0 shadow-sm border-radius-2xl mb-0" style="height: auto; max-height: calc(100vh - 82px); display: flex; flex-direction: column; overflow: hidden; flex-shrink: 0;">
    <div class="card-header pb-2 pt-3 px-4 bg-white border-0 flex-shrink-0">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center">
                <?php if (session()->get('admin_unitkerja') === 'bps' || session()->get('admin_level') === 'kominfo'): ?>
                    <a href="<?php echo base_url(); ?>index.php/admin/forum_diskusi" class="btn btn-sm btn-light border-0 me-3 shadow-none bg-light-subtle d-inline-flex align-items-center justify-content-center" style="border-radius: 8px; width: 34px; height: 34px;" title="Kembali"><i class="bi bi-arrow-left"></i></a>
                <?php endif; ?>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h5 class="fw-bold mb-0 text-dark" style="letter-spacing: -0.02em; font-size: var(--fs-lg);">Forum Diskusi</h5>
                    <span class="badge bg-light text-secondary border fw-semibold px-2.5 py-1" style="font-size: var(--fs-xs); border-radius: 8px;">
                        <i class="bi bi-building me-1"></i><?php echo esc($nama_opd); ?>
                    </span>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <div class="input-group input-group-sm flex-nowrap" style="width: 240px; height: 34px;">
                    <span class="input-group-text bg-light border-0 text-muted px-2.5" style="border-radius: 8px 0 0 8px; font-size: var(--fs-sm);"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control bg-light border-0 ps-0 pe-2" id="searchTopik" placeholder="Cari topik diskusi..." autocomplete="off" style="border-radius: 0 8px 8px 0; font-size: var(--fs-sm); height: 34px;">
                </div>
                <button type="button" class="btn btn-primary btn-sm px-3 mb-0 shadow-none fw-semibold d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#ModalTambahTopik" style="height: 34px; border-radius: 8px; font-size: var(--fs-sm); background-color: #154679; border-color: #154679; white-space: nowrap;">
                    <i class="bi bi-plus-circle"></i> Tambah Topik
                </button>
            </div>
        </div>
    </div>

    <div class="card-body p-0 flex-grow-1 d-flex flex-column" style="min-height: 0; overflow: hidden;">
        <div class="table-responsive table-scroll-container flex-grow-1" style="height: auto; min-height: 0; overflow-y: auto; overflow-x: hidden;">
            <table class="table table-hover align-middle mb-0" id="tableTopik">
                <thead class="table-light">
                    <tr>
                        <th width="8%" class="text-center py-2.5">#</th>
                        <th width="72%" class="py-2.5">TOPIK DISKUSI</th>
                        <th width="20%" class="text-center py-2.5">KOMENTAR</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (empty($data)) {
                        echo "<tr><td colspan='3' class='text-center py-5 text-muted'><i class='bi bi-chat-dots me-2 display-6 d-block mb-3 opacity-25'></i>Belum ada topik diskusi di OPD ini.</td></tr>";
                    } else {
                        $no = 1;
                        foreach ($data as $b) {
                            $jmlhcomment = $commentCounts[(int)$b->id_topik] ?? 0;
                            $topikUrl = base_URL() . 'index.php/admin/forum_diskusi/view_comment?id_unitkerja=' . urlencode((string)$id_unitkerja) . '&id_topik=' . (int)$b->id_topik;
                    ?>
                    <tr class="topik-row" style="cursor: pointer;" onclick="window.location.href='<?php echo esc($topikUrl, 'js'); ?>'">
                        <td class="text-center text-muted fw-bold topik-no" style="font-size: var(--fs-sm);"><?php echo $no;?></td>
                        <td>
                            <div class="d-flex align-items-center py-1">
                                <div class="icon-box me-3 bg-primary-subtle text-primary rounded-4 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; flex-shrink: 0;">
                                    <i class="bi bi-chat-left-text-fill" style="font-size: var(--fs-lg);"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold text-dark" style="font-size: var(--fs-md); line-height: 1.4;"><?php echo esc($b->nama_topik);?></h6>
                                    <span class="text-muted" style="font-size: var(--fs-xs);">Diskusi internal di instansi terkait</span>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            <a href="<?php echo esc($topikUrl, 'attr'); ?>" 
                               onclick="event.stopPropagation();"
                               class="btn btn-sm btn-light border-0 px-3 py-2 text-decoration-none shadow-none bg-light-subtle rounded-pill" 
                               style="font-size: 0.75rem; font-weight: 600;">
                                <i class="bi bi-chat-dots me-1 text-primary"></i> <span class="text-dark"><?php echo $jmlhcomment;?> Komentar</span>
                            </a>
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

<!-- Modal Tambah Topik Diskusi -->
<div class="modal fade" id="ModalTambahTopik" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header bg-white border-bottom py-3 px-4">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-3 d-flex align-items-center justify-content-center text-white" style="width: 34px; height: 34px; background-color: #154679;">
                        <i class="bi bi-chat-square-text"></i>
                    </div>
                    <h6 class="modal-title fw-bold text-dark mb-0">Tambah Topik Diskusi</h6>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo base_URL(); ?>index.php/admin/forum_diskusi/act_add_topik" method="post">
                <?= csrf_field(); ?>
                <input type="hidden" name="id_unitkerja" value="<?php echo esc($id_unitkerja, 'attr'); ?>">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark text-xs mb-1">Instansi</label>
                        <div class="p-2 px-3 bg-light rounded-3 text-dark fw-semibold text-xs"><?php echo esc($nama_opd); ?></div>
                    </div>
                    <div>
                        <label for="inputNamaTopik" class="form-label fw-semibold text-dark text-xs mb-1">Judul / Topik Diskusi</label>
                        <style>#inputNamaTopik::placeholder { color: #64748b; opacity: 0.5; }</style>
                        <textarea id="inputNamaTopik" name="nama_topik" class="form-control form-control-sm" rows="3" required placeholder="Contoh: Konfirmasi data tabel 2.1.3 tahun 2025..." style="border-radius: 10px; font-size: 0.84rem;"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-white border-top px-4 py-2 justify-content-between">
                    <button type="button" class="btn btn-light btn-sm border text-secondary px-3 mb-0 shadow-none" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4 mb-0 shadow-none fw-semibold" style="background-color: #154679; border-color: #154679; border-radius: 8px;">
                        <i class="bi bi-check-lg me-1"></i> Simpan Topik
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
$(document).ready(function() {
    $('#searchTopik').on('input', function() {
        var keyword = $(this).val().toLowerCase().trim();
        var $rows = $('.topik-row');
        var num = 1;
        
        $rows.each(function() {
            var topikName = $(this).find('td:nth-child(2)').text().toLowerCase();
            if (topikName.indexOf(keyword) > -1) {
                $(this).show();
                $(this).find('.topik-no').text(num++);
            } else {
                $(this).hide();
            }
        });
    });
});
</script>
