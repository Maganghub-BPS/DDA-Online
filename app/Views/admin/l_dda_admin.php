<?php 
$unitkerjalogin = session()->get('admin_unitkerja');
?>  

<style>
/* Pastikan flexbox container luar tidak mengompres kartu Input Data DDA */
.main-content {
    min-height: auto !important;
    padding-bottom: 12px !important;
}
.content-body {
    min-height: auto !important;
    flex: 1 0 auto !important;
}
#mainDdaAdminCard {
    height: auto !important;
    max-height: calc(100vh - 82px) !important;
    min-height: 0 !important;
    display: flex;
    flex-direction: column;
    flex-shrink: 0 !important;
}

/* Kontainer scroll internal Input Data DDA */
.table-scroll-container {
    height: auto !important;
    max-height: calc(100vh - 82px - 65px) !important;
    min-height: 0 !important;
    flex: 1 1 auto;
    overflow-y: auto;
    overflow-x: hidden !important;
    position: relative;
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 #f1f5f9;
}

/* Custom Slim Scrollbar 6px */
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

/* Sticky Table Header */
.table-sticky-header thead th {
    position: sticky;
    top: 0;
    z-index: 10;
    background-color: #f8fafc !important;
    box-shadow: inset 0 -2px 0 #e2e8f0;
    vertical-align: middle;
    font-size: var(--fs-xs, 0.75rem);
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #64748b;
}
</style>

<div class="card border-0 shadow-sm border-radius-2xl mb-0" id="mainDdaAdminCard" style="height: auto; max-height: calc(100vh - 82px); min-height: 0; display: flex; flex-direction: column; overflow: hidden; flex-shrink: 0;">
    <!-- Header Toolbar: Judul, Search & Filter Jenis Organisasi -->
    <div class="card-header pb-2 pt-3 px-4 bg-white border-0 flex-shrink-0">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <h4 class="mb-0 font-weight-bolder text-dark">Daftar Instansi</h4>
            <div class="d-flex align-items-center gap-2 flex-wrap flex-md-nowrap">
                <div class="input-group input-group-sm flex-nowrap" style="width: 220px; height: 34px;">
                    <span class="input-group-text bg-light border-0 text-muted px-2.5" style="border-radius: 8px 0 0 8px; font-size: var(--fs-sm);"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control bg-light border-0 ps-0 pe-2" id="searchOPD" placeholder="Cari instansi..." autocomplete="off" style="border-radius: 0 8px 8px 0; font-size: var(--fs-sm); height: 34px;">
                </div>
                <form id="formFilterJenisInstansi" method="GET" action="<?php echo base_url(); ?>index.php/admin/dda" class="d-flex align-items-center gap-2 flex-nowrap m-0">
                    <?php if (in_array(session()->get('admin_level'), ['Admin', 'Super Admin'])): ?>
                    <?php
                    $curJenis = $selected_jenis ?? 'all';
                    $jenisLabels = [
                        'all'      => 'Semua Instansi',
                        'opd'      => 'OPD',
                        'vertikal' => 'Vertikal',
                    ];
                    $curJenisLabel = $jenisLabels[$curJenis] ?? 'Semua Instansi';
                    ?>
                    <input type="hidden" name="filter_jenis" id="filterJenisInstansiInput" value="<?php echo esc($curJenis, 'attr'); ?>">
                    <div class="dropdown">
                        <button class="btn btn-sm btn-white border bg-white text-dark fw-semibold d-inline-flex align-items-center gap-2 mb-0 shadow-xs dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="height: 34px; border-radius: 8px; font-size: var(--fs-sm); border-color: #cbd5e1 !important; color: #334155 !important;">
                            <i class="bi bi-funnel text-secondary"></i>
                            <span><?php echo esc($curJenisLabel); ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end p-2 border shadow-lg" style="border-radius: 0.85rem; border-color: #e2e8f0 !important; min-width: 175px;">
                            <?php foreach ($jenisLabels as $jVal => $jText): ?>
                                <?php $isActJ = ($curJenis === $jVal); ?>
                                <li>
                                    <button type="button" class="dropdown-item d-flex align-items-center justify-content-between rounded-2 py-2 px-2" style="font-size: var(--fs-sm); <?php echo $isActJ ? 'background-color: #eef4fb; color: #154679; font-weight: 700;' : 'color: #334155; font-weight: 600;'; ?>" onclick="document.getElementById('filterJenisInstansiInput').value='<?php echo esc($jVal, 'js'); ?>'; document.getElementById('formFilterJenisInstansi').submit();">
                                        <span><?php echo esc($jText); ?></span>
                                        <?php if ($isActJ): ?><i class="bi bi-check-lg" style="color: #154679;"></i><?php endif; ?>
                                    </button>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                    <?php if(isset($selected_jenis) && $selected_jenis != 'all'): ?>
                        <a href="<?php echo base_url(); ?>index.php/admin/dda?action=reset_dda" class="btn btn-sm btn-light border text-danger d-inline-flex align-items-center justify-content-center mb-0" title="Reset Filter" style="height: 31px; width: 31px; border-radius: 8px;">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
    
    <hr class="horizontal dark my-0 flex-shrink-0">
    
    <!-- Body: Tabel Organisasi dengan Scroll Internal -->
    <div class="card-body p-0 flex-grow-1 d-flex flex-column" style="min-height: 0; overflow: hidden;">
        <div class="table-responsive table-scroll-container flex-grow-1" style="height: auto; min-height: 0; overflow-y: auto; overflow-x: hidden;">
            <table class="table table-hover align-middle mb-0 table-sticky-header" id="tableOPD">
                <thead class="table-light">
                    <tr>
                        <th style="width: 64px;" class="text-center">No.</th>
                        <th<?php echo (session()->get('admin_level') != 'lo') ? ' width="65%"' : ''; ?>>Nama Instansi</th>
                        <?php if(session()->get('admin_level') != 'lo'): ?>
                        <th width="30%" class="text-center">Penanggung Jawab (Tim)</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (empty($data)) {
                        echo "<tr><td colspan='3' class='text-center py-5 text-muted'><i class='bi bi-inbox me-2 d-block mb-3 display-6'></i>Data tidak ditemukan</td></tr>";
                    } else {
                        $no = (isset($offset) ? $offset : 0) + 1;
                        foreach ($data as $b) {
                    ?>
                    <tr class="opd-row" data-jenis="<?php echo esc($b->jenis_instansi ?? 'vertikal', 'attr'); ?>">
                        <td class="text-center opd-no" style="font-variant-numeric: tabular-nums;"><?php echo $no;?></td>
                        <td>
                            <a href="<?php echo base_URL()?>index.php/admin/dda/periksa_tabel?id=<?php echo esc($b->id_unitkerja, 'url');?>" class="text-decoration-none fw-medium text-dark d-inline-flex align-items-center">
                                <i class="bi bi-folder-check me-2 text-primary"></i><?php echo esc($b->unitkerja_ind);?>
                            </a>
                        </td>
                        <?php if(session()->get('admin_level') != 'lo'): ?>
                        <td class="text-center text-muted small">
                            <span class="badge bg-light text-dark border"><i class="bi bi-person-badge me-1"></i><?php echo esc($b->user_wali);?></span>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php 
                        $no++;
                        }
                    }
                    ?>
                    <tr class="no-result-row d-none" id="noResultRow">
                        <td colspan="3" class="text-center py-5 text-secondary">
                            <i class="bi bi-search fs-2 d-block mb-2 text-muted"></i>
                            <div class="mb-2">Tidak ada instansi yang cocok dengan pencarian</div>
                            <button type="button" class="btn btn-sm bg-white border fw-semibold shadow-none" id="btnResetDdaSearch" style="border-radius: 8px; border-color: #cbd5e1; color: #154679;">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset pencarian
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <?php if(!empty($pagi)): ?>
    <div class="card-footer bg-white text-center py-2 border-top flex-shrink-0">
        <div class="text-center">
            <?php echo $pagi; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<script type="text/javascript">
$(document).ready(function() {
    function applyDdaFilter() {
        var keyword = $('#searchOPD').val().toLowerCase().trim();
        var selectedJenis = $('#filterJenisInstansi').length ? ($('#filterJenisInstansi').val() || 'all') : 'all';
        var $rows = $('.opd-row');
        var $noResult = $('#noResultRow');
        var visibleCount = 0;
        var num = 1;

        $rows.each(function() {
            var orgText = $(this).find('td:nth-child(2)').text().toLowerCase();
            var jenis = $(this).attr('data-jenis') || 'vertikal';

            var matchKeyword = (keyword === '' || orgText.indexOf(keyword) > -1);
            var matchJenis = (selectedJenis === 'all' || jenis === selectedJenis);

            if (matchKeyword && matchJenis) {
                $(this).removeClass('d-none').show();
                $(this).find('.opd-no').text(num++);
                visibleCount++;
            } else {
                $(this).addClass('d-none').hide();
            }
        });

        if (visibleCount === 0) {
            $noResult.removeClass('d-none').show();
        } else {
            $noResult.addClass('d-none').hide();
        }
    }

    var searchOpdTimer = null;
    $('#searchOPD').on('input', function() {
        clearTimeout(searchOpdTimer);
        searchOpdTimer = setTimeout(applyDdaFilter, 150);
    });

    $('#btnResetDdaSearch').on('click', function() {
        $('#searchOPD').val('').focus();
        applyDdaFilter();
    });

    // Terapkan ?q= dari klik baris instansi di Dashboard
    try {
        var initQ = new URLSearchParams(window.location.search).get('q');
        if (initQ) {
            $('#searchOPD').val(initQ);
            applyDdaFilter();
        }
    } catch (e) {}
});
</script>