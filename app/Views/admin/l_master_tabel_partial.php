<?php
if (empty($data)) {
    echo "<tr><td colspan='6' class='text-center py-5 text-secondary font-weight-bold opacity-5'><i class='bi bi-inbox fs-2 d-block mb-2'></i>Data tidak ditemukan</td></tr>";
} else {
    $no = (int)($awal ?? 0) + 1;
    foreach ($data as $b) {
        $rowJudulInd   = trim(str_ireplace('[PERIODE]', '', $b->judul_ind ?? ''));
        $rowJudulEnRaw = $b->judul_en ?: $b->judul_ind;
        $rowJudulEn    = trim(str_ireplace('[PERIODE]', '', $rowJudulEnRaw ?? ''));

        $is_dyn    = (($b->jenis_sumber ?? '') === 'dinamis') || (empty($b->jenis_sumber) && !empty($b->is_dynamic));
        $id_gen_url = (int)$b->id;
        $api_uuid  = trim((string)($b->id_api ?? ''));
        $api_link  = trim((string)($b->link_api ?? ($b->link_tabel ?? '')));
        $is_portal = (!empty($api_uuid) || (!empty($api_link) && (stripos($api_link, 'portal') !== false || stripos($api_link, 'satudata') !== false || stripos($api_link, 'view_portal_tabel') !== false)));
        $is_sheet  = (!empty($api_link) && (stripos($api_link, 'docs.google.com') !== false || stripos($api_link, 'spreadsheet') !== false));
?>
        <tr class="hover:bg-gray-50 transition-colors">
            <td class="text-center">
                <span class="text-secondary text-xs" style="font-variant-numeric: tabular-nums;"><?php echo $no; ?></span>
            </td>
            <td style="white-space: nowrap;">
                <span class="fw-semibold text-xs" style="color: #154679; font-variant-numeric: tabular-nums;"><?php echo !empty($b->no_tabel) ? esc($b->no_tabel) : '-'; ?></span>
            </td>
            <td class="py-2">
                <div class="mb-0 text-wrap" style="max-width:440px; line-height: 1.4; font-size: var(--fs-md, 0.875rem); font-weight: 500; color: #0f172a;"><?php echo esc($rowJudulInd); ?></div>
                <div class="mb-0 text-wrap mt-1" style="max-width:440px; line-height: 1.35; font-size: var(--fs-xs, 0.75rem); color: #64748b;"><?php echo esc($rowJudulEn); ?></div>
            </td>
            <td>
                <div class="d-flex flex-column align-items-start gap-1">
                    <?php if ($is_dyn): ?>
                        <a href="<?php echo base_url('admin/generator_tabel/' . $id_gen_url); ?>" class="text-decoration-none fw-semibold" style="background: #eef4fb; color: #154679; border-radius: 6px; font-size: var(--fs-xs, 0.75rem); padding: 3px 9px;" title="Klik untuk mengelola matriks dinamis">
                            Tabel Dinamis
                        </a>
                    <?php elseif ($is_portal): ?>
                        <?php
                        $display_api_label = $api_uuid;
                        if ($display_api_label === '' && preg_match('/[?&]id=([^&]+)/i', $api_link, $mApiId)) {
                            $display_api_label = trim(urldecode($mApiId[1]));
                        }
                        if ($display_api_label === '') {
                            $display_api_label = str_replace('index.php/admin/', '', $api_link);
                        }
                        ?>
                        <div class="d-inline-flex flex-column align-items-center gap-1">
                            <span class="fw-semibold" style="background: #f8fafc; color: #334155; border: 1px solid #e2e8f0; border-radius: 6px; font-size: var(--fs-xs, 0.75rem); padding: 3px 9px;">
                                API Satu Data
                            </span>
                            <code class="text-xxs text-secondary text-truncate d-block text-center" style="max-width: 165px;" title="<?php echo esc($api_link ?: $api_uuid); ?>"><?php echo esc($display_api_label); ?></code>
                        </div>
                    <?php elseif ($is_sheet): ?>
                        <a href="<?php echo esc($api_link); ?>" target="_blank" class="text-decoration-none fw-semibold" style="background: #ecfdf5; color: #047857; border-radius: 6px; font-size: var(--fs-xs, 0.75rem); padding: 3px 9px;" title="Buka Spreadsheet">
                            Spreadsheet
                        </a>
                    <?php elseif (!empty($api_link)): ?>
                        <a href="<?php echo esc($api_link); ?>" target="_blank" class="text-decoration-none fw-semibold" style="background: #eef4fb; color: #154679; border-radius: 6px; font-size: var(--fs-xs, 0.75rem); padding: 3px 9px;" title="Buka Link">
                            Link Eksternal
                        </a>
                    <?php else: ?>
                        <span class="fw-medium" style="background: #f1f5f9; color: #64748b; border-radius: 6px; font-size: var(--fs-xs, 0.75rem); padding: 3px 9px;">
                            Belum Dikonfigurasi
                        </span>
                    <?php endif; ?>
                </div>
            </td>
            <td>
                <div class="d-flex flex-column">
                    <?php if (!empty($b->kontributor_names) && count($b->kontributor_names) > 1): ?>
                        <?php foreach ($b->kontributor_names as $kName): ?>
                            <span class="text-xs fw-medium text-dark lh-sm mb-1"><?php echo esc($kName); ?></span>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <span class="text-xs fw-medium text-dark lh-sm"><?php echo esc($b->unitkerja_ind); ?></span>
                    <?php endif; ?>
                    <span class="d-inline-block align-self-start rounded-2 fw-semibold mt-1 text-uppercase" style="background: #f1f5f9; border: 1px solid #e2e8f0; color: #475569; font-size: var(--fs-2xs, 0.7rem); padding: 2px 7px;"><?php echo esc($b->user_wali ?: 'NASIONAL'); ?></span>
                </div>
            </td>
            <td class="text-center">
                <div class="dropdown">
                    <button class="btn btn-link text-secondary mb-0 shadow-none border-0" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}'>
                        <i class="bi bi-three-dots-vertical fs-6"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border p-1" style="min-width: 185px; border-radius: 12px; border-color: #e2e8f0 !important;">
                        <li>
                            <a href="#" class="dropdown-item rounded-2 py-2 px-2 d-flex align-items-center gap-2 btn-edit-master-tabel" data-id="<?php echo (int)$b->id; ?>" style="font-size: var(--fs-sm); color: #334155; font-weight: 500;">
                                <i class="bi bi-pencil text-secondary"></i>
                                <span>Edit Master</span>
                            </a>
                        </li>
                        <?php if ($is_dyn): ?>
                            <li>
                                <a href="<?php echo base_url('admin/generator_tabel/' . $id_gen_url); ?>" class="dropdown-item rounded-2 py-2 px-2 d-flex align-items-center gap-2" style="font-size: var(--fs-sm); color: #334155; font-weight: 500;">
                                    <i class="bi bi-grid text-secondary"></i>
                                    <span>Generator Matriks</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url('admin/view_tabel_dinamis/' . $id_gen_url); ?>" class="dropdown-item rounded-2 py-2 px-2 d-flex align-items-center gap-2" style="font-size: var(--fs-sm); color: #334155; font-weight: 500;">
                                    <i class="bi bi-table text-secondary"></i>
                                    <span>Lihat Tabel</span>
                                </a>
                            </li>
                        <?php elseif (!empty($api_uuid) || !empty($api_link)): ?>
                            <li>
                                <?php
                                $target_portal_url = !empty($api_link)
                                    ? (stripos($api_link, 'http') === 0 ? $api_link : base_url($api_link))
                                    : base_url('admin/view_portal_tabel?id=' . urlencode($api_uuid));
                                if (strpos($target_portal_url, 'view_portal_tabel') !== false && strpos($target_portal_url, 'table_id=') === false) {
                                    $target_portal_url .= (strpos($target_portal_url, '?') !== false ? '&' : '?') . 'table_id=' . $b->id;
                                }
                                ?>
                                <a href="<?php echo $target_portal_url; ?>" class="dropdown-item rounded-2 py-2 px-2 d-flex align-items-center gap-2" style="font-size: var(--fs-sm); color: #334155; font-weight: 500;">
                                    <i class="bi bi-table text-secondary"></i>
                                    <span>Lihat Tabel API</span>
                                </a>
                            </li>
                        <?php endif; ?>
                        <li>
                            <hr class="dropdown-divider my-1 opacity-50">
                        </li>
                        <li>
                            <a href="#" class="open_modal dropdown-item rounded-2 py-2 px-2 d-flex align-items-center gap-2 text-danger" id="<?php echo $b->id; ?>" style="font-size: var(--fs-sm); font-weight: 500;">
                                <i class="bi bi-trash"></i>
                                <span>Hapus Tabel</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </td>
        </tr>
<?php
        $no++;
    }
}
?>
