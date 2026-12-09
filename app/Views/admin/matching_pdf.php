<?php
/**
 * =============================================================================
 * VIEW: DATA VERIFIER AI - MODUL MATCHING & AUDIT PDF DDA
 * =============================================================================
 * Antarmuka pengguna untuk memverifikasi dokumen PDF Publikasi Daerah Dalam Angka
 * (BPS) melawan sumber data primer (Google Spreadsheet / API Satu Data Jawa Tengah).
 * 
 * Komponen & Fitur Antarmuka:
 * 1. Panel Upload & Master PDF Status:
 * 2. Background Batch Verification Worker:
 * 3. Filter Bar & Quick Filters:
 * 4. Modal Detail Komparasi (Head-to-Head):
 * =============================================================================
 */
?>
<style>
    .sync-card { border-radius: 12px; border: 1px solid rgba(0,0,0,0.05); }
    .btn-sync-action { border-radius: 8px; font-weight: 700; padding: 10px 12px; width: 100%; transition: all 0.2s ease; font-size: 0.9rem; }
    .btn-sync-action:hover { transform: translateY(-2px); box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    
    .result-section { display: none; }
    .list-group-item { border-left: 4px solid transparent; }
    .list-group-item.matched { border-left-color: #198754; }
    .list-group-item.missing { border-left-color: #fd7e14; }
    .list-group-item.unreg { border-left-color: #dc3545; }

    .diff-box {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 15px;
        border: 1px solid #dee2e6;
    }
    .diff-title { font-size: 0.85rem; font-weight: bold; color: #6c757d; text-transform: uppercase; margin-bottom: 10px; }
    .diff-val { font-size: 1.1rem; font-weight: bold; padding: 5px 10px; border-radius: 6px; display: inline-block; }
    .val-pdf { background: #ffe6e6; color: #dc3545; border: 1px dashed #dc3545; }
    .val-src { background: #e6f8f0; color: #198754; border: 1px dashed #198754; }
    
    .section-title { font-size: 0.75rem; font-weight: 800; color: #adb5bd; text-transform: uppercase; letter-spacing: 0.1em; display: block; margin-bottom: 12px; }
    
    #listMatched li.matched.d-filtered-out {
        display: none !important;
    }

    /* Adaptive Layout for Difference Cards */
    .diff-full-layout { display: block; }
    .diff-split-layout { display: none; }

    /* When Split-View is active (#modalSplitWrapper.is-split-active) */
    .is-split-active .diff-full-layout { display: none !important; }
    .is-split-active .diff-split-layout { display: block !important; }

    /* Opsi 2 Matrix Coordinates Styling (Approved by Bos Anas) */
    .diff-card,
    .match-card,
    .pdfonly-card {
        border-radius: 14px !important;
        overflow: hidden;
        transition: all 0.2s ease;
    }
    .diff-card:hover {
        box-shadow: 0 6px 20px rgba(239, 68, 68, 0.08) !important;
        border-color: #fca5a5 !important;
    }
    .match-card:hover {
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.08) !important;
        border-color: #6ee7b7 !important;
    }
    .pdfonly-card:hover {
        box-shadow: 0 6px 20px rgba(245, 158, 11, 0.09) !important;
        border-color: #fcd34d !important;
    }
    .split-matrix-left {
        background: #f8fafc;
        border-right: 1px solid #f1f5f9;
        padding: 18px 20px;
    }
    .split-matrix-right {
        background: #ffffff;
        padding: 18px 20px;
    }
    .s2-grid {
        display: grid;
        grid-template-columns: 78px 1fr;
        row-gap: 8px;
        margin-top: 8px;
        margin-bottom: 10px;
    }
    .s2-label {
        color: #64748b;
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding-top: 3px;
    }
    .s2-val {
        color: #0f172a;
        font-size: 1.02rem;
        font-weight: 600;
        line-height: 1.4;
        word-break: break-word;
    }

    /* Drag & Drop Upload PDF Zone */
    .pdf-drop-zone {
        border: 2px dashed #cbd5e1 !important;
        background: #f8fafc !important;
        cursor: pointer;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        position: relative;
    }
    .pdf-drop-zone:hover {
        border-color: #3b82f6 !important;
        background: #f0f7ff !important;
    }
    .pdf-drop-zone.is-dragover {
        border-color: #0d6efd !important;
        background: #eff6ff !important;
        box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.12);
        transform: translateY(-1px);
    }
    .pdf-drop-zone.is-dragover .drop-zone-icon {
        color: #0d6efd !important;
        transform: translateY(-3px) scale(1.06);
    }
    .pdf-drop-zone .drop-zone-icon {
        transition: transform 0.2s ease, color 0.2s ease;
    }
    .pdf-file-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        max-width: 100%;
        background: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
        border-radius: 999px;
        padding: 4px 12px;
        font-size: 0.76rem;
        font-weight: 600;
    }
</style>

<div class="row mb-3 mt-2">
    <div class="col-lg-12">
        <div class="d-flex align-items-center mb-2">
            <div class="bg-primary-subtle text-primary p-3 rounded-3 me-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                <i class="bi bi-file-earmark-pdf-fill" style="font-size: 1.5rem;"></i>
            </div>
            <div>
                <h4 class="fw-bold text-dark mb-0" style="letter-spacing: -0.02em;">Sistem Verifikasi Data DDA</h4>
                <p class="text-muted" style="font-size: 0.85rem; margin-top: 0; margin-bottom: 0;">Sistem Deteksi Anomali & Sinkronisasi PDF vs Sumber Data (Tabel Dinamis & API Satu Data)</p>
            </div>
        </div>
        <hr class="opacity-10 my-3">
    </div>
</div>

<div class="row g-4">
    <!-- PANEL UPLOAD -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm sync-card bg-white h-100">
            <div class="card-body p-4">
                <?php $curTaInt = (int)($ta ?? date('Y')); $targetDataYr = $curTaInt - 1; ?>
                <?php if (!empty($available_master_years)): ?>
                <div class="mb-3 p-2 rounded-3 bg-light border">
                    <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap mb-1">
                        <span class="small fw-bold text-secondary" style="font-size: 0.75rem;"><i class="bi bi-calendar3 me-1 text-primary"></i> Slot Tahun Buku PDF:</span>
                        <div class="btn-group btn-group-sm" role="group">
                            <?php foreach ($available_master_years as $yrOpt): ?>
                                <a href="<?= base_url('admin/matching_pdf?ta=' . urlencode((string)$yrOpt)) ?>"
                                   class="btn <?= ((string)$yrOpt === (string)($ta ?? '')) ? 'btn-primary fw-bold' : 'btn-outline-secondary' ?>"
                                   style="font-size: 0.74rem;"
                                   title="Buka slot komparasi Buku DDA <?= esc($yrOpt) ?> (Data Target N-1: <?= (int)$yrOpt - 1 ?>)">
                                    <?= esc($yrOpt) ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="small text-muted border-top pt-1 mt-1 d-flex align-items-center justify-content-between" style="font-size: 0.72rem;">
                        <span><i class="bi bi-book me-1 text-primary"></i>Buku PDF: <strong class="text-dark">DDA <?= esc($curTaInt) ?></strong></span>
                        <span><i class="bi bi-arrow-left-right mx-1"></i></span>
                        <span><i class="bi bi-database me-1 text-success"></i>Data DB (N-1): <strong class="text-success"><?= esc($targetDataYr) ?></strong></span>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($has_master)): ?>
                <!-- Master PDF Active Card -->
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="section-title mb-0">Publikasi Master Aktif</span>
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill fw-bold" style="font-size:0.75rem;">
                        <i class="bi bi-check-circle-fill me-1"></i> Standby
                    </span>
                </div>
                
                <div class="p-3 rounded-3 mb-3" style="background: linear-gradient(135deg, #f0fdf4, #dcfce7); border: 1px solid #bbf7d0;">
                    <div class="d-flex align-items-center mb-2">
                        <div class="bg-success text-white rounded-3 p-2 me-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                            <i class="bi bi-book-half fs-5"></i>
                        </div>
                        <div>
                            <h6 id="masterTitle" class="fw-bold text-success-emphasis mb-0" style="font-size: 0.95rem;">DDA Jawa Tengah <?= esc($ta ?? date('Y')) ?></h6>
                            <span id="masterFileSize" class="text-secondary small" style="font-size: 0.78rem;">Ukuran: <?= esc($master_data['file_size_mb'] ?? '12.4') ?> MB</span>
                        </div>
                    </div>
                    <div class="text-muted small pt-2 border-top border-success-subtle" style="font-size: 0.75rem;">
                        <i class="bi bi-clock-history me-1"></i> Diunggah: <strong id="masterUploadTime"><?= esc($master_data['upload_time'] ?? '-') ?></strong>
                    </div>
                </div>

                <div class="d-grid gap-2 mb-2">
                    <button type="button" id="btnReindexPdf" class="btn btn-outline-success btn-sync-action" onclick="reindexExistingPdf()" title="Pindai ulang file PDF yang sudah ada di server tanpa upload ulang">
                        <i class="bi bi-arrow-clockwise me-1"></i> Re-index PDF (Tanpa Upload Ulang)
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-sync-action" onclick="$('#formUploadContainer').slideToggle(200);">
                        <i class="bi bi-arrow-repeat me-1"></i> Unggah Revisi PDF
                    </button>
                </div>

                <div id="formUploadContainer" style="display: none;" class="mt-3 pt-3 border-top">
                    <form id="formUploadPDF" onsubmit="return startMatching(event)">
                        <div class="mb-3 text-center p-3 rounded-3 pdf-drop-zone">
                            <i class="bi bi-cloud-arrow-up text-secondary mb-1 drop-zone-icon" style="font-size: 2rem; display: block;"></i>
                            <label for="pdf_file" class="form-label fw-bold mb-0 small drop-zone-title" style="cursor:pointer;">Tarik &amp; Lepas PDF Revisi ke Sini</label>
                            <div class="text-muted mb-2 drop-zone-hint" style="font-size: 0.72rem;">atau klik untuk memilih file (.pdf)</div>
                            <div class="pdf-selected-info d-none mb-2"></div>
                            <input class="form-control form-control-sm mt-1" type="file" id="pdf_file" name="pdf_file" accept=".pdf,application/pdf" required>
                        </div>
                        <button type="submit" id="btnScan" class="btn btn-primary btn-sync-action text-white" style="background: linear-gradient(135deg, #0d6efd, #0b5ed7); border: none;">
                            <i class="bi bi-cpu-fill me-2"></i> PERBARUI MASTER PDF
                        </button>
                    </form>
                </div>

                <div class="mt-4 pt-3 border-top">
                    <span class="section-title mb-2">Informasi Siklus</span>
                    <p class="text-muted small mb-0" style="font-size: 0.75rem; line-height: 1.4;">
                        File master tersimpan permanen di server untuk Tahun Publikasi <strong><?= esc($ta ?? date('Y')) ?></strong>. Hasil pengecekan tersimpan abadi dan tidak akan hilang saat browser di-refresh.
                    </p>
                </div>

                <?php else: ?>
                <!-- Fresh Upload Form (Belum ada master) -->
                <span class="section-title mb-3">Pindai Publikasi PDF</span>
                
                <form id="formUploadPDF" onsubmit="return startMatching(event)">
                    <div class="mb-4 text-center p-4 rounded-3 pdf-drop-zone">
                        <i class="bi bi-cloud-arrow-up-fill text-secondary mb-2 drop-zone-icon" style="font-size: 2.5rem; display: block;"></i>
                        <label for="pdf_file" class="form-label fw-bold mb-0 drop-zone-title" style="cursor:pointer;">Pilih atau Tarik File PDF ke Sini</label>
                        <div class="text-muted mb-2 drop-zone-hint" style="font-size: 0.75rem;">Drag &amp; drop publikasi PDF atau klik tombol di bawah</div>
                        <div class="pdf-selected-info d-none mb-2"></div>
                        <input class="form-control form-control-sm mt-2" type="file" id="pdf_file" name="pdf_file" accept=".pdf,application/pdf" required>
                    </div>
                    
                    <button type="submit" id="btnScan" class="btn btn-primary btn-sync-action text-white" style="background: linear-gradient(135deg, #0d6efd, #0b5ed7); border: none;">
                        <i class="bi bi-cpu-fill me-2"></i> JALANKAN ANALISA AI
                    </button>
                    <p class="text-muted mt-3" style="font-size: 0.75rem; line-height: 1.4;">
                        Sistem akan meng-ekstrak teks dari PDF, mencocokkan struktur tabel dengan database, lalu memverifikasi data numerik secara mendalam.
                    </p>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- PANEL HASIL -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm sync-card p-4 bg-white h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="section-title mb-0"><i class="bi bi-clipboard2-data-fill me-2 text-dark"></i> Hasil Pemindaian Tabel</span>
                <span id="badgeStatus" class="badge bg-secondary text-white shadow-none px-3 py-2 rounded-3" style="font-size: 10px; font-weight: 800; letter-spacing: 1px;">MENUNGGU FILE</span>
            </div>

            <!-- Loader / Empty State -->
            <div id="loaderArea" class="text-center py-5">
                <div id="idleState" class="opacity-50 text-muted">
                    <i class="bi bi-inbox d-block mb-3" style="font-size: 3rem;"></i>
                    <span class="small fw-bold">Belum ada file yang dianalisa.<br>Upload PDF di samping untuk memulai.</span>
                </div>
                <div id="loadingState" class="d-none">
                    <div class="spinner-border text-primary mb-3" style="width: 3rem; height: 3rem;" role="status"></div>
                    <h6 class="fw-bold text-dark mb-1">AI sedang bekerja...</h6>
                    <p class="text-muted small">Membaca PDF dan mencocokkan dengan Database.</p>
                </div>
            </div>

            <!-- Dashboard Hasil -->
            <div id="resultArea" class="result-section">
                <!-- KPI Cards Interaktif (Klik untuk Filter Cepat) & Export Global -->
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                    <span class="small fw-bold text-secondary"><i class="bi bi-speedometer2 me-1 text-primary"></i>Ringkasan Audit (Klik kartu untuk memfilter):</span>

                    <div class="d-flex align-items-center gap-1">
                        <a href="<?= base_url('admin/export_rekap_matching?ta=' . ($ta ?? '2026')) ?>" id="btnDownloadRekapGlobal" onclick="event.preventDefault(); triggerGenerateRekapModal(false);" class="btn btn-xs btn-success text-white fw-bold px-3 py-1 rounded-pill shadow-xs" style="font-size:0.75rem;" title="Unduh langsung Rekap Excel Multi-Sheet">
                            <i class="bi bi-file-earmark-spreadsheet-fill me-1"></i> Unduh Rekap Global (.xlsx)
                        </a>
                        <button type="button" class="btn btn-xs btn-outline-secondary fw-bold px-2 py-1 rounded-pill shadow-xs" style="font-size:0.75rem;" onclick="triggerGenerateRekapModal(true)" title="Generate Ulang Rekap Excel di Background">
                            <i class="bi bi-arrow-repeat me-1"></i> Buat Ulang
                        </button>
                    </div>

                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6 col-md-3">
                        <div class="p-2 px-3 rounded-3 border bg-light d-flex align-items-center justify-content-between shadow-xs" style="cursor:pointer;" onclick="quickKpiFilter('all')" title="Tampilkan Semua Tabel Aktif">
                            <div>
                                <div class="text-muted fw-bold" style="font-size:0.7rem;">TOTAL AKTIF</div>
                                <div class="fw-black fs-5 text-dark" id="kpiTotalCard">0</div>
                            </div>
                            <i class="bi bi-layers-fill text-primary fs-4 opacity-75"></i>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-2 px-3 rounded-3 border bg-success-subtle border-success-subtle d-flex align-items-center justify-content-between shadow-xs" style="cursor:pointer;" onclick="quickKpiFilter('match')" title="Filter Tabel yang 100% Cocok">
                            <div>
                                <div class="text-success-emphasis fw-bold" style="font-size:0.7rem;">DATA SAMA</div>
                                <div class="fw-black fs-5 text-success" id="kpiMatchCard">0</div>
                            </div>
                            <i class="bi bi-check-circle-fill text-success fs-4 opacity-75"></i>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-2 px-3 rounded-3 border bg-danger-subtle border-danger-subtle d-flex align-items-center justify-content-between shadow-xs" style="cursor:pointer;" onclick="quickKpiFilter('diff')" title="Filter Tabel yang Ada Selisih">
                            <div>
                                <div class="text-danger-emphasis fw-bold" style="font-size:0.7rem;">DATA BERBEDA</div>
                                <div class="fw-black fs-5 text-danger" id="kpiDiffCard">0</div>
                            </div>
                            <i class="bi bi-exclamation-octagon-fill text-danger fs-4 opacity-75"></i>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-2 px-3 rounded-3 border bg-warning-subtle border-warning-subtle d-flex align-items-center justify-content-between shadow-xs" style="cursor:pointer;" onclick="quickKpiFilter('api_empty')" title="Filter Tabel yang Datanya Masih Kosong">
                            <div>
                                <div class="text-warning-emphasis fw-bold" style="font-size:0.7rem;">DATA KOSONG</div>
                                <div class="fw-black fs-5 text-warning-emphasis" id="kpiEmptyCard">0</div>
                            </div>
                            <i class="bi bi-database-slash text-warning-emphasis fs-4 opacity-75"></i>
                        </div>
                    </div>
                </div>

                <!-- Accordion untuk merapikan hasil -->
                <div class="accordion" id="accordionResult">
                    
                    <!-- MATCHED -->
                    <div class="accordion-item border-0 mb-3 shadow-sm rounded">
                        <h2 class="accordion-header" id="headingMatched">
                        <button class="accordion-button bg-success-subtle text-success fw-bold rounded" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMatched" aria-expanded="true" aria-controls="collapseMatched">
                            <i class="bi bi-check-circle-fill me-2"></i> Tabel Ditemukan (<span id="countMatched">0</span>)
                        </button>
                        </h2>
                        <div id="collapseMatched" class="accordion-collapse collapse show" aria-labelledby="headingMatched" data-bs-parent="#accordionResult">
                        <div class="accordion-body p-0">
                            <!-- 1. TABS SUMBER DATA (Clean & Modern) -->
                            <div class="bg-white border-bottom px-3 pt-2">
                                <ul class="nav nav-tabs border-bottom-0 gap-1" id="sourceTabs" role="tablist">
                                    <li class="nav-item">
                                        <button type="button" id="tabSourceAll" class="nav-link active fw-bold text-dark border-0 border-bottom border-3 border-primary pb-2 px-3 bg-transparent" style="font-size:0.83rem;" onclick="filterMatchedSource('all', this)">
                                            <i class="bi bi-collection-fill text-primary me-1"></i> Semua Data (<span id="cntSourceAll">0</span>)
                                        </button>
                                    </li>
                                    <li class="nav-item">
                                        <button type="button" id="tabSourceDinamis" class="nav-link fw-semibold text-secondary border-0 pb-2 px-3 bg-transparent" style="font-size:0.83rem;" onclick="filterMatchedSource('dinamis', this)">
                                            <i class="bi bi-grid-3x3-gap-fill text-success me-1"></i> Tabel Dinamis (<span id="cntSourceDinamis">0</span>)
                                        </button>
                                    </li>
                                    <li class="nav-item">
                                        <button type="button" id="tabSourceApi" class="nav-link fw-semibold text-secondary border-0 pb-2 px-3 bg-transparent" style="font-size:0.83rem;" onclick="filterMatchedSource('api', this)">
                                            <i class="bi bi-hdd-network-fill text-info me-1"></i> API Satudata (<span id="cntSourceApi">0</span>)
                                        </button>
                                    </li>
                                </ul>
                            </div>

                            <!-- 2. STATUS FILTER & ACTION TOOLBAR (Hanya 1 Baris Rapi) -->
                            <div class="p-3 bg-light border-bottom">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                    <!-- Status Pills -->
                                    <div class="d-flex align-items-center gap-1 flex-wrap" id="batchFilters">
                                        <button type="button" id="btnFilterAll" class="btn btn-xs btn-secondary active fw-bold px-2 py-1 rounded-pill text-white" style="font-size:0.75rem;" onclick="filterMatchedStatus('all', this)">
                                            Semua (<span id="cntAll">0</span>)
                                        </button>
                                        <button type="button" id="btnFilterDiff" class="btn btn-xs btn-outline-danger fw-bold px-2 py-1 rounded-pill" style="font-size:0.75rem;" onclick="filterMatchedStatus('diff', this)">
                                            <i class="bi bi-exclamation-octagon-fill me-1"></i>Ada Beda (<span id="cntDiff">0</span>)
                                        </button>
                                        <button type="button" id="btnFilterMatch" class="btn btn-xs btn-outline-success fw-bold px-2 py-1 rounded-pill" style="font-size:0.75rem;" onclick="filterMatchedStatus('match', this)">
                                            <i class="bi bi-check-circle-fill me-1"></i>Cocok (<span id="cntMatch">0</span>)
                                        </button>
                                        <button type="button" id="btnFilterEmpty" class="btn btn-xs btn-outline-warning fw-bold px-2 py-1 rounded-pill" style="font-size:0.75rem;" onclick="filterMatchedStatus('api_empty', this)">
                                            <i class="bi bi-database-slash me-1"></i>Data Kosong (<span id="cntEmpty">0</span>)
                                        </button>
                                        <button type="button" id="btnFilterYearMismatch" class="btn btn-xs btn-outline-info fw-bold px-2 py-1 rounded-pill" style="font-size:0.75rem;" onclick="filterMatchedStatus('api_year_mismatch', this)" title="Data ada di API, namun tahun target cetak PDF belum tersedia di API">
                                            <i class="bi bi-calendar-x me-1"></i>Beda Tahun (<span id="cntYearMismatch">0</span>)
                                        </button>
                                        <button type="button" id="btnFilterPdfOnly" class="btn btn-xs btn-outline-secondary fw-bold px-2 py-1 rounded-pill" style="font-size:0.75rem;" onclick="filterMatchedStatus('pdf_only', this)">
                                            <i class="bi bi-journal-bookmark me-1"></i>Hanya di PDF (<span id="cntPdfOnly">0</span>)
                                        </button>
                                    </div>

                                    <!-- Action & Search -->
                                    <div class="d-flex align-items-center gap-1 flex-wrap">
                                        <button id="btnBatchVerifyDinamis" onclick="startBatchValidation('dinamis')" class="btn btn-sm btn-outline-success fw-bold px-2 py-1 rounded-pill shadow-xs" style="font-size:0.73rem;" title="Scan Cepat: Memvalidasi semua Tabel Dinamis">
                                            <i class="bi bi-grid-3x3-gap-fill me-1"></i> Scan Dinamis
                                        </button>
                                        <button id="btnBatchVerifyApi" onclick="startBatchValidation('api')" class="btn btn-sm btn-outline-info fw-bold px-2 py-1 rounded-pill shadow-xs" style="font-size:0.73rem;" title="Scan Khusus API: Hanya memvalidasi seluruh tabel dari API Satu Data lewat konfigurasi layout terbaru">
                                            <i class="bi bi-hdd-network-fill me-1"></i> Scan API
                                        </button>
                                        <button id="btnBatchVerify" onclick="startBatchValidation('all')" class="btn btn-sm btn-success fw-bold px-3 py-1 rounded-pill shadow-xs" style="font-size:0.75rem; background: linear-gradient(135deg, #10b981, #059669); border:none;" title="Validasi seluruh tabel (Tabel Dinamis & API Satu Data)">
                                            <i class="bi bi-lightning-charge-fill me-1"></i> Validasi Semua
                                        </button>
                                        <button id="btnStopBatch" onclick="stopBatchValidation()" class="btn btn-sm btn-outline-danger fw-bold px-3 py-1 rounded-pill d-none" style="font-size:0.75rem;">
                                            <i class="bi bi-stop-circle me-1"></i> Hentikan
                                        </button>
                                        <div class="input-group input-group-sm flex-nowrap" style="max-width: 190px; height: 32px;">
                                            <span class="input-group-text bg-light border-0 text-muted px-2" style="border-radius: 8px 0 0 8px; font-size: 0.75rem;"><i class="bi bi-search"></i></span>
                                            <input type="text" id="searchMatchedInput" class="form-control bg-light border-0 ps-0 pe-2" placeholder="Cari tabel..." style="border-radius: 0 8px 8px 0; font-size: 0.75rem; height: 32px;" onkeyup="applyMatchedFilters()">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- BATCH PROGRESS BAR -->
                            <div id="batchProgressBox" class="p-3 bg-white border-bottom d-none">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="small fw-bold text-dark" id="batchProgressLabel"><i class="bi bi-cpu-fill text-primary me-1"></i> Memvalidasi data tabel...</span>
                                    <span class="badge bg-primary rounded-pill fw-bold" id="batchProgressPercent">0%</span>
                                </div>
                                <div class="progress" style="height: 8px; border-radius: 4px;">
                                    <div id="batchProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: 0%"></div>
                                </div>
                            </div>

                            <ul class="list-group list-group-flush" id="listMatched"></ul>
                        </div>
                        </div>
                    </div>

                    <!-- MISSING -->
                    <div class="accordion-item border-0 mb-3 shadow-sm rounded">
                        <h2 class="accordion-header" id="headingMissing">
                        <button class="accordion-button collapsed bg-warning-subtle text-warning-emphasis fw-bold rounded" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMissing" aria-expanded="false" aria-controls="collapseMissing">
                            <i class="bi bi-exclamation-circle-fill me-2"></i> Tabel Tidak Ada di PDF (<span id="countMissing">0</span>)
                        </button>
                        </h2>
                        <div id="collapseMissing" class="accordion-collapse collapse" aria-labelledby="headingMissing" data-bs-parent="#accordionResult">
                        <div class="accordion-body p-0">
                            <ul class="list-group list-group-flush" id="listMissing"></ul>
                        </div>
                        </div>
                    </div>

                    <!-- UNREGISTERED / BELUM DIKONFIGURASI TABEL DINAMIS -->
                    <div class="accordion-item border-0 mb-3 shadow-sm rounded">
                        <h2 class="accordion-header" id="headingUnreg">
                        <button class="accordion-button collapsed bg-danger-subtle text-danger fw-bold rounded" type="button" data-bs-toggle="collapse" data-bs-target="#collapseUnreg" aria-expanded="false" aria-controls="collapseUnreg">
                            <i class="bi bi-sliders2-vertical me-2"></i> Belum Dikonfigurasi Tabel Dinamis (<span id="countUnreg">0</span>)
                        </button>
                        </h2>
                        <div id="collapseUnreg" class="accordion-collapse collapse" aria-labelledby="headingUnreg" data-bs-parent="#accordionResult">
                        <div class="accordion-body p-0">
                            <div class="p-2 px-3 bg-light border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <span class="text-muted small"><i class="bi bi-info-circle me-1"></i>Klik <strong>Konfigurasi Tabel Dinamis</strong> untuk mulai menyusun struktur tabel dari daftar ini.</span>
                                <div class="input-group input-group-sm flex-nowrap" style="max-width: 220px; height: 32px;">
                                    <span class="input-group-text bg-light border-0 text-muted px-2" style="border-radius: 8px 0 0 8px; font-size: 0.75rem;"><i class="bi bi-search"></i></span>
                                    <input type="text" id="searchUnregInput" class="form-control bg-light border-0 ps-0 pe-2" placeholder="Cari tabel belum dikonfigurasi..." style="border-radius: 0 8px 8px 0; font-size: 0.75rem; height: 32px;" onkeyup="filterUnregList()">
                                </div>
                            </div>
                            <ul class="list-group list-group-flush" id="listUnreg"></ul>
                        </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- Modal Visual Diff / Verifikasi Angka -->
<div class="modal fade" id="modalDiff" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" style="max-width: 94%;">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-light pb-3 border-bottom">
        <div>
            <h5 class="modal-title fw-bold text-dark"><i class="bi bi-file-earmark-diff-fill text-primary me-2"></i> Verifikasi Akurasi Angka</h5>
            <p class="text-muted small mb-0 mt-1">Kami membandingkan isi angka secara mendetail dari kiri-kanan, atas-bawah.</p>
        </div>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4 bg-white">
        <div id="diffContent">
            <!-- Content will be injected here -->
        </div>
      </div>
      <div class="modal-footer border-top bg-light">
        <button type="button" class="btn btn-secondary btn-sm rounded-3 fw-bold px-4 py-2" data-bs-dismiss="modal">Tutup Laporan</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Generate Rekap Global Excel (Background Worker) -->
<div class="modal fade" id="modalExportRekap" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
      <div class="modal-header bg-light border-bottom py-3">
        <div class="d-flex align-items-center gap-2">
          <div class="rounded-circle bg-success-subtle text-success p-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
            <i class="bi bi-file-earmark-spreadsheet-fill fs-5"></i>
          </div>
          <div>
            <h6 class="modal-title fw-bold text-dark mb-0" id="modalExportRekapTitle">Penyusunan Rekap Global Excel</h6>
            <div class="text-muted" style="font-size: 0.75rem;">Multi-Sheet: 1 Sheet Per Tabel (Khusus Data Selisih)</div>
          </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="btnCloseExportModal"></button>
      </div>
      <div class="modal-body p-4 text-center">
        <!-- Running state -->
        <div id="exportRunningState">
          <div class="spinner-border text-success mb-3" style="width: 2.5rem; height: 2.5rem;" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
          <h6 class="fw-bold text-dark mb-1" id="exportProgressTitle">Memulai Background Worker...</h6>
          <p class="text-muted small mb-3" id="exportProgressSubtitle">Mengekstrak data selisih dan menyusun format matriks berdampingan (PDF vs Database).</p>
          
          <div class="progress mb-2 rounded-pill" style="height: 12px; background-color: #e2e8f0;">
            <div id="exportProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-success rounded-pill" role="progressbar" style="width: 0%;"></div>
          </div>
          <div class="d-flex justify-content-between small text-muted px-1 mb-3">
            <span id="exportProgressTable" class="fw-semibold text-primary">Tabel -</span>
            <span id="exportProgressPercent" class="fw-bold text-dark">0%</span>
          </div>

          <div class="alert alert-light border small text-start py-2 px-3 text-secondary mb-3">
            <i class="bi bi-info-circle-fill text-primary me-1"></i> <strong>Zero Freeze:</strong> Proses ini berjalan di background thread Python. Localhost dan halaman lain tetap dapat digunakan dengan lancar tanpa lag.
          </div>

          <button type="button" class="btn btn-sm btn-outline-danger px-3 rounded-pill" onclick="cancelExportWorker()">
            <i class="bi bi-x-circle me-1"></i> Batalkan Proses
          </button>
        </div>

        <!-- Completed state -->
        <div id="exportCompletedState" style="display: none;">
          <div class="rounded-circle bg-success-subtle text-success mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px;">
            <i class="bi bi-check-circle-fill fs-2"></i>
          </div>
          <h6 class="fw-bold text-dark mb-1">Rekap Global Excel Berhasil Dibuat!</h6>
          <p class="text-muted small mb-3" id="exportCompletedInfo">File multi-sheet siap diunduh dan dibuka di Microsoft Excel.</p>
          <div class="d-grid gap-2">
            <a href="<?= base_url('admin/export_rekap_matching?ta=' . ($ta ?? '2026')) ?>" id="btnDownloadFinishedExcel" class="btn btn-success fw-bold py-2 rounded-pill shadow-xs">
              <i class="bi bi-download me-1"></i> Unduh File Rekap (.xlsx)
            </a>
            <button type="button" class="btn btn-light text-secondary rounded-pill py-1 small" data-bs-dismiss="modal">
              Tutup
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Auto-Layout API Satudata (Review & Cek Manual) -->
<div class="modal fade" id="modalAutoLayoutApi" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" style="max-width: 92%;">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 1rem;">
      <div class="modal-header bg-light pb-3 border-bottom">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-primary text-white px-2 py-1 rounded-pill fw-bold" id="autoLayoutTableNum">Tabel -</span>
                <span class="badge bg-info-subtle text-primary border border-info-subtle rounded-pill font-monospace" style="font-size:0.72rem;"><i class="bi bi-hdd-network-fill me-1"></i>API Satudata</span>
                <span class="badge bg-warning-subtle text-dark border border-warning-subtle rounded-pill fw-bold" style="font-size:0.72rem;" id="autoLayoutTypeBadge">Format Wilayah</span>
            </div>
            <h5 class="modal-title fw-bold text-dark mb-0" id="autoLayoutTableTitle">Konfigurasi & Layout API Satudata</h5>
            <p class="text-muted small mb-0 mt-1" id="autoLayoutTableSubtitle">Periksa dan sesuaikan nama kolom cetakan sebelum disimpan ke database.</p>
        </div>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4 bg-white" id="autoLayoutModalBody">
        <!-- Injected dynamically -->
      </div>
      <div class="modal-footer border-top bg-light d-flex justify-content-between align-items-center">
        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 py-1 fw-semibold" data-bs-dismiss="modal">Batal</button>
        <div class="d-flex gap-2 align-items-center">
            <button type="button" id="btnPreviewAutoLayout" onclick="refreshAutoLayoutPreview()" class="btn btn-outline-primary btn-sm rounded-pill px-3 py-1 fw-bold">
                <i class="bi bi-eye me-1"></i> Refresh Preview
            </button>
            <button type="button" id="btnSaveAutoLayout" onclick="saveAutoLayoutConfig()" class="btn btn-success btn-sm rounded-pill px-4 py-2 fw-bold shadow-sm" style="background: linear-gradient(135deg, #10b981, #059669); border:none;">
                <i class="bi bi-cloud-check-fill me-1"></i> Simpan & Terapkan Layout
            </button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
    let currentPdfPath = <?= json_encode($master_data['pdf_path'] ?? '') ?>;
    let currentDbJsonPath = <?= json_encode($master_data['db_json_path'] ?? '') ?>;
    let activeYear = '<?= esc($ta ?? date('Y')) ?>';
    let masterPdfVersion = <?= json_encode($master_data['pdf_mtime'] ?? time()) ?>;
    let hasMasterInitial = <?= !empty($has_master) ? 'true' : 'false' ?>;
    let isBatchRunningInitial = <?= !empty($is_batch_running) ? 'true' : 'false' ?>;
    const ALLOW_PDF_SYNC_TO_DB = <?= !empty($allow_pdf_sync_to_db) ? 'true' : 'false' ?>;
    window.currentMatchedTables = <?= json_encode($master_data['matched_in_pdf'] ?? $master_data['matched_tables'] ?? []) ?>;
    window.batchStatusMap = <?= json_encode($batch_status ?? []) ?>;

    function initPdfDropZones() {
        document.querySelectorAll('.pdf-drop-zone').forEach(function(zone) {
            const fileInput = zone.querySelector('input[type="file"]');
            const infoBox = zone.querySelector('.pdf-selected-info');
            const hintBox = zone.querySelector('.drop-zone-hint');
            if (!fileInput) return;

            function renderSelectedFile(file) {
                if (!infoBox) return;
                if (!file) {
                    infoBox.classList.add('d-none');
                    infoBox.innerHTML = '';
                    if (hintBox) hintBox.classList.remove('d-none');
                    return;
                }
                const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
                const safeName = String(file.name || 'dokumen.pdf')
                    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                infoBox.innerHTML = `<span class="pdf-file-badge text-truncate" title="${safeName}"><i class="bi bi-check-circle-fill text-success"></i><span class="text-truncate" style="max-width:190px;">${safeName}</span><span class="text-secondary fw-normal">(${sizeMb} MB)</span></span>`;
                infoBox.classList.remove('d-none');
                if (hintBox) hintBox.classList.add('d-none');
            }

            zone.addEventListener('click', function(ev) {
                if (ev.target === fileInput || ev.target.closest('input[type="file"]') || ev.target.closest('label')) {
                    return;
                }
                fileInput.click();
            });

            fileInput.addEventListener('change', function() {
                const f = (fileInput.files && fileInput.files[0]) ? fileInput.files[0] : null;
                renderSelectedFile(f);
            });

            ['dragenter', 'dragover'].forEach(function(evtName) {
                zone.addEventListener(evtName, function(ev) {
                    ev.preventDefault();
                    ev.stopPropagation();
                    zone.classList.add('is-dragover');
                });
            });

            ['dragleave', 'dragend'].forEach(function(evtName) {
                zone.addEventListener(evtName, function(ev) {
                    ev.preventDefault();
                    ev.stopPropagation();
                    if (!zone.contains(ev.relatedTarget)) {
                        zone.classList.remove('is-dragover');
                    }
                });
            });

            zone.addEventListener('drop', function(ev) {
                ev.preventDefault();
                ev.stopPropagation();
                zone.classList.remove('is-dragover');

                const files = ev.dataTransfer && ev.dataTransfer.files ? ev.dataTransfer.files : null;
                if (!files || files.length === 0) return;

                const droppedFile = files[0];
                const isPdf = (droppedFile.type === 'application/pdf') || /\.pdf$/i.test(droppedFile.name || '');
                if (!isPdf) {
                    alert('Format file tidak didukung. Harap tarik & lepas file berformat .PDF!');
                    return;
                }

                try {
                    const dt = new DataTransfer();
                    dt.items.add(droppedFile);
                    fileInput.files = dt.files;
                } catch (err) {
                    // Fallback untuk browser lama bila DataTransfer dibatasi
                    window._droppedPdfFile = droppedFile;
                }
                renderSelectedFile(droppedFile);
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initPdfDropZones);
    } else {
        initPdfDropZones();
    }

    function reindexExistingPdf() {
        if (!confirm('Pindai ulang file PDF tahun ' + activeYear + ' yang sudah tersimpan di server (tanpa upload ulang)?')) {
            return false;
        }
        return startMatching(null, true);
    }

    function startMatching(e, reuseExisting = false) {
        if (e && typeof e.preventDefault === 'function') {
            e.preventDefault();
        }
        
        let formData = new FormData();
        if (reuseExisting) {
            formData.append('reuse_existing_pdf', '1');
            formData.append('ta', activeYear);
        } else {
            let fileInput = document.getElementById('pdf_file');
            let chosenFile = (fileInput && fileInput.files && fileInput.files.length > 0)
                ? fileInput.files[0]
                : (window._droppedPdfFile || null);
            if (!chosenFile) {
                alert('Pilih atau tarik file PDF terlebih dahulu!');
                return false;
            }
            formData.append('pdf_file', chosenFile);
        }

        // UI Loading State
        $('#btnScan').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> MEMPROSES...');
        $('#btnReindexPdf').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Memindai Ulang...');
        $('#badgeStatus').removeClass('bg-secondary bg-success bg-danger').addClass('bg-primary text-white').text('MEMINDAI...');
        
        $('#loaderArea').show();
        $('#idleState').addClass('d-none');
        $('#loadingState').removeClass('d-none');
        $('#resultArea').hide();
        
        // Reset lists
        $('#listMatched, #listMissing, #listUnreg').empty();

        $.ajax({
            url: "<?= site_url('admin/process_matching_pdf') ?>",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(res) {
                $('#btnScan').prop('disabled', false).html('<i class="bi bi-cpu-fill me-2"></i> JALANKAN ANALISA AI');
                $('#btnReindexPdf').prop('disabled', false).html('<i class="bi bi-arrow-clockwise me-1"></i> Re-index PDF (Tanpa Upload Ulang)');
                $('#loadingState').addClass('d-none');
                
                if(res.status === 'error') {
                    $('#badgeStatus').removeClass('bg-primary').addClass('bg-danger text-white').text('GAGAL');
                    $('#loaderArea').show();
                    $('#idleState').removeClass('d-none').html(`<div class="text-danger"><i class="bi bi-x-octagon-fill d-block mb-2" style="font-size: 2.5rem;"></i><span class="fw-bold">Error: ${res.message}</span></div>`);
                    return;
                }

                $('#badgeStatus').removeClass('bg-primary').addClass('bg-success text-white').text('SELESAI');
                $('#loaderArea').hide();
                $('#resultArea').fadeIn();

                let prevActiveYear = activeYear;
                if (res.active_year) {
                    activeYear = String(res.active_year);
                }
                if (res.pdf_mtime) {
                    masterPdfVersion = res.pdf_mtime;
                } else {
                    masterPdfVersion = Date.now();
                }

                if (res.pdf_path && res.db_json_path) {
                    currentPdfPath = res.pdf_path;
                    currentDbJsonPath = res.db_json_path;
                }

                // Jika sistem mendeteksi tahun buku PDF berbeda dari sesi sebelumnya (Opsi A),
                // atau ini upload pertama kali, reload halaman agar sidebar, dropdown tahun, & tombol download sinkron 100% ke slot baru.
                if (!hasMasterInitial || (prevActiveYear && activeYear !== prevActiveYear)) {
                    window.location.href = "<?= base_url('admin/matching_pdf') ?>?ta=" + encodeURIComponent(activeYear);
                    return;
                }

                // Update master card info & link download sesuai tahun aktif
                $('#masterTitle').text('DDA Jawa Tengah ' + activeYear);
                $('#masterUploadTime').text(res.upload_time || 'Baru Saja');
                $('#masterFileSize').text((res.file_size_mb || '12.4') + ' MB');
                $('#btnDownloadRekapGlobal').attr('href', "<?= base_url('admin/export_rekap_matching') ?>?ta=" + encodeURIComponent(activeYear))
                    .removeClass('btn-success text-white').addClass('btn-outline-success');
                $('#formUploadContainer').slideUp(200);

                // Populate Matched (upload baru selalu reset status validasi ke kondisi bersih)
                let matchedList = res.matched_in_pdf || res.matched_tables || [];
                $('#countMatched').text(matchedList.length);
                window.currentMatchedTables = matchedList;
                window.batchStatusMap = {};

                renderAllMatchedRows();
                updateBatchCounters();
                checkRekapAvailability();

                // Populate Missing
                $('#countMissing').text(res.missing_in_pdf.length);
                if(res.missing_in_pdf.length === 0) {
                    $('#listMissing').append(`<li class="list-group-item text-muted text-center py-4">Semua tabel dari database ditemukan di PDF!</li>`);
                } else {
                    res.missing_in_pdf.forEach(item => {
                        let html = `
                            <li class="list-group-item missing py-3">
                                <span class="badge bg-warning text-dark mb-1">Tabel ${item.nomor_tabel}</span>
                                <h6 class="mb-1 fw-bold text-dark" style="font-size: 0.9rem;">${item.judul_db}</h6>
                                <p class="mb-0 text-muted small"><i class="bi bi-info-circle me-1"></i> ${item.reason}</p>
                            </li>`;
                        $('#listMissing').append(html);
                    });
                }

                // Populate Unregistered
                renderUnregList(res.unregistered_in_db || []);

            },
            error: function(xhr, status, error) {
                $('#btnScan').prop('disabled', false).html('<i class="bi bi-cpu-fill me-2"></i> JALANKAN ANALISA AI');
                $('#btnReindexPdf').prop('disabled', false).html('<i class="bi bi-arrow-clockwise me-1"></i> Re-index PDF (Tanpa Upload Ulang)');
                $('#badgeStatus').removeClass('bg-primary').addClass('bg-danger text-white').text('GAGAL');
                $('#loadingState').addClass('d-none');
                let errText = 'Koneksi Terputus / Server Error';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errText = xhr.responseJSON.message;
                }
                $('#idleState').removeClass('d-none').html(`<div class="text-danger"><i class="bi bi-wifi-off d-block mb-2" style="font-size: 2.5rem;"></i><span class="fw-bold">${errText}</span></div>`);
            }
        });

        return false;
    }

    function getSafeId(t_num) {
        return 't_' + String(t_num).replace(/[^a-zA-Z0-9]/g, '_');
    }

    function renderAllMatchedRows() {
        $('#listMatched').empty();
        if (!window.currentMatchedTables || window.currentMatchedTables.length === 0) {
            $('#listMatched').append(`<li class="list-group-item text-muted text-center py-4">Tidak ada tabel yang cocok.</li>`);
            return;
        }

        window.currentMatchedTables.forEach(item => {
            let cleanId = getSafeId(item.nomor_tabel);
            let srcType = (item.source_type === 'dinamis' || parseInt(item.is_dynamic || 0) === 1) ? 'dinamis' : 'api';
            let info = window.batchStatusMap[item.nomor_tabel];
            if (srcType === 'dinamis' && item.dynamic_empty) {
                info = { status: 'api_empty', reason: 'Data nilai Tabel Dinamis belum diisi di database.' };
                window.batchStatusMap[item.nomor_tabel] = info;
            }
            if (!info) info = { status: 'unverified' };
            let srcBadge = srcType === 'dinamis'
                ? `<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill font-monospace shadow-xs" style="font-size:0.68rem;" title="Sumber Data: Tabel Dinamis"><i class="bi bi-grid-3x3-gap-fill me-1"></i>Tabel Dinamis</span>`
                : `<span class="badge bg-info-subtle text-primary border border-info-subtle rounded-pill font-monospace shadow-xs" style="font-size:0.68rem;" title="Sumber Data: API Satudata"><i class="bi bi-hdd-network-fill me-1"></i>API Satudata</span>`;

            let hasCfg = parseInt(item.has_config || 0);
            let unconfWithData = ['2.4.3', '4.2.4', '4.2.20', '4.2.33', '4.3.12', '4.3.13', '4.3.14', '4.5.11', '4.6.9', '5.1.6', '10.3.21'];
            let isUnconfWithData = (srcType === 'api' && hasCfg === 0 && unconfWithData.includes(item.nomor_tabel));
            let cfgBadge = '';
            if (srcType === 'api') {
                if (hasCfg === 1) {
                    cfgBadge = `<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill font-monospace shadow-xs cfg-status-badge" style="font-size:0.68rem;" title="Layout Tabel Sudah Dikonfigurasi"><i class="bi bi-check-circle-fill me-1"></i>Terkonfigurasi</span>`;
                } else if (isUnconfWithData) {
                    cfgBadge = `<span class="badge bg-warning text-dark border border-warning rounded-pill font-monospace shadow-xs fw-bold cfg-status-badge" style="font-size:0.68rem;" title="Ada Data di API, tapi Layout Belum Dikonfigurasi"><i class="bi bi-magic me-1"></i>Belum Konfigurasi</span>`;
                }
            }

            let html = `
                <li class="list-group-item matched py-3 d-flex justify-content-between align-items-center" data-status="${info.status}" data-source="${srcType}" data-has-config="${hasCfg}" data-unconf-data="${isUnconfWithData ? 1 : 0}" data-tnum="${item.nomor_tabel}" id="matched_row_${cleanId}">
                    <div class="pe-3">
                        <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                            <span class="badge bg-secondary mb-0 fw-bold">Tabel ${item.nomor_tabel}</span>
                            ${srcBadge}
                            ${cfgBadge}
                            <div id="badge_${cleanId}" class="d-inline-block badge-container"></div>
                        </div>
                        <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.9rem;">${item.judul_db}</h6>
                    </div>
                    <div id="action_${cleanId}" class="d-flex align-items-center gap-2 flex-shrink-0 action-container"></div>
                </li>`;
            $('#listMatched').append(html);
            renderRowBadge(item, info);
        });
    }

    function renderRowBadge(item, info) {
        let cleanId = getSafeId(item.nomor_tabel);
        let $rows = $(`li.matched[data-tnum="${item.nomor_tabel}"]`);
        if ($rows.length === 0) return;

        let status = info ? info.status : 'unverified';
        $rows.attr('data-status', status);

        let badgeHtml = '';
        let btnHtml = '';
        let isDyn = (item.source_type === 'dinamis' || parseInt(item.is_dynamic || 0) === 1);
        let hasCfg = parseInt(item.has_config || 0);
        let dynLinkBtn = (isDyn && item.id_db)
            ? `<a href="<?= base_url('admin/view_tabel_dinamis') ?>/${item.id_db}" target="_blank" class="btn btn-xs btn-outline-primary rounded-pill px-2 py-1 shadow-xs" title="Buka & Edit Isi Tabel Dinamis" style="font-size:0.75rem;"><i class="bi bi-pencil-square"></i></a>`
            : '';

        let apiBtns = '';
        if (!isDyn) {
            let portalLink = (item.link_tabel || '').trim();
            let base = '<?= rtrim(base_url(), '/') ?>';
            let cleanLink = portalLink.replace(/^\/+/, '').replace(/^index\.php\//, '');
            let portalUrl = portalLink.startsWith('http') ? portalLink : (base + '/admin/' + cleanLink.replace(/^admin\//, ''));
            if (item.id_db) {
                portalUrl += (portalUrl.includes('?') ? '&' : '?') + 'table_id=' + item.id_db;
            }
            let safeTnum = (item.nomor_tabel || '').replace(/'/g, "\\'");
            let unconfWithData = ['2.4.3', '4.2.4', '4.2.20', '4.2.33', '4.3.12', '4.3.13', '4.3.14', '4.5.11', '4.6.9', '5.1.6', '10.3.21'];
            let isUnconfWithData = (hasCfg === 0 && unconfWithData.includes(item.nomor_tabel));
            let autoLayoutBtn = '';
            if (ALLOW_PDF_SYNC_TO_DB) {
                if (hasCfg === 1) {
                    autoLayoutBtn = `<button onclick="openAutoLayoutModal('${safeTnum}', ${item.id_db || 0})" class="btn btn-xs btn-outline-info rounded-pill px-2 py-1 shadow-xs" title="Lihat / Sesuaikan Layout Kolom API" style="font-size:0.75rem;"><i class="bi bi-sliders me-1"></i>Layout</button>`;
                } else if (isUnconfWithData) {
                    autoLayoutBtn = `<button onclick="openAutoLayoutModal('${safeTnum}', ${item.id_db || 0})" class="btn btn-xs btn-warning text-dark fw-bold rounded-pill px-2 py-1 shadow-xs" title="⚡ Auto-Layout: Format kolom & pivot otomatis sesuai standar PDF" style="font-size:0.75rem;"><i class="bi bi-magic me-1"></i>Auto-Layout</button>`;
                }
            }
            let openPortalBtn = `<a href="${portalUrl}" target="_blank" class="btn btn-xs btn-outline-secondary rounded-pill px-2 py-1 shadow-xs" title="Buka Halaman View Portal Tabel" style="font-size:0.75rem;"><i class="bi bi-box-arrow-up-right"></i></a>`;
            apiBtns = `${autoLayoutBtn} ${openPortalBtn}`;
        }

        if (status === 'match') {
            badgeHtml = `<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill fw-bold shadow-xs" style="font-size:0.75rem;"><i class="bi bi-check-circle-fill me-1"></i>Cocok 100% (${info.match_count ? info.match_count + ' Data' : 'OK'})</span>`;
            btnHtml = `
                ${dynLinkBtn}
                ${apiBtns}
                <a href="<?= base_url('admin/export_tabel_excel') ?>?nomor_tabel=${encodeURIComponent(item.nomor_tabel)}&pdf_path=${encodeURIComponent(currentPdfPath)}&db_json_path=${encodeURIComponent(currentDbJsonPath)}&tolerance=0.0" target="_blank" class="btn btn-xs btn-outline-success rounded-pill px-2 py-1 shadow-xs" title="Unduh Laporan Validasi Data Excel (.xlsx)" style="font-size:0.75rem;">
                    <i class="bi bi-file-earmark-excel"></i>
                </a>
                <button onclick="verify_tabel('${item.nomor_tabel}')" class="btn btn-sm btn-outline-success fw-bold px-3 py-1 rounded-pill shadow-xs" style="font-size:0.75rem;" title="Klik untuk scan ulang & lihat detail tabel ini saja">
                    <i class="bi bi-search me-1"></i> Detail
                </button>`;
        } else if (status === 'diff') {
            let diffNum = (typeof info.diff_count === 'number') ? info.diff_count : (parseInt(info.diff_count) || null);
            let diffLabel = (diffNum !== null) ? `${diffNum} Selisih` : 'Ada Beda';
            let matchText = (info.match_count && info.match_count > 0) ? ` <span class="opacity-75 font-monospace" style="font-size:0.7rem;">(${info.match_count} Cocok)</span>` : '';
            badgeHtml = `<span class="badge bg-danger text-white px-2 py-1 rounded-pill fw-bold shadow-xs" style="font-size:0.75rem;"><i class="bi bi-exclamation-octagon-fill me-1"></i>${diffLabel}${matchText}</span>`;
            btnHtml = `
                ${dynLinkBtn}
                ${apiBtns}
                <a href="<?= base_url('admin/export_tabel_excel') ?>?nomor_tabel=${encodeURIComponent(item.nomor_tabel)}&pdf_path=${encodeURIComponent(currentPdfPath)}&db_json_path=${encodeURIComponent(currentDbJsonPath)}&tolerance=0.0" target="_blank" class="btn btn-xs btn-outline-danger rounded-pill px-2 py-1 shadow-xs" title="Unduh Laporan Validasi Data Excel (.xlsx)" style="font-size:0.75rem;">
                    <i class="bi bi-file-earmark-excel"></i>
                </a>
                <button onclick="verify_tabel('${item.nomor_tabel}')" class="btn btn-sm btn-danger fw-bold px-3 py-1 rounded-pill shadow-xs" style="font-size:0.75rem;" title="Klik untuk scan ulang & periksa selisih tabel ini saja">
                    <i class="bi bi-search me-1"></i> Cek Beda
                </button>`;
        } else if (status === 'api_year_mismatch') {
            let ymTitle = (info && info.message) ? String(info.message).replace(/"/g, '&quot;') : 'Data ada di API, namun tahun target cetakan PDF belum tersedia di API';
            badgeHtml = `<span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-1 rounded-pill fw-bold shadow-xs" style="font-size:0.75rem;" title="${ymTitle}"><i class="bi bi-calendar-x me-1"></i>Beda Tahun API</span>`;
            btnHtml = `
                ${dynLinkBtn}
                ${apiBtns}
                <button onclick="verify_tabel('${item.nomor_tabel}')" class="btn btn-sm btn-outline-info fw-semibold px-3 py-1 rounded-pill shadow-xs" style="font-size:0.75rem;" title="Lihat rincian perbedaan tahun antara PDF dan API">
                    <i class="bi bi-search me-1"></i> Detail
                </button>`;
        } else if (status === 'api_empty') {
            badgeHtml = `<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1 rounded-pill fw-bold shadow-xs" style="font-size:0.75rem;"><i class="bi bi-database-slash me-1"></i>Data Kosong</span>`;
            btnHtml = `
                ${dynLinkBtn}
                ${apiBtns}
                <button onclick="verify_tabel('${item.nomor_tabel}')" class="btn btn-sm ${isDyn ? 'btn-warning text-dark fw-bold' : 'btn-outline-secondary fw-semibold'} px-3 py-1 rounded-pill shadow-xs" style="font-size:0.75rem;" title="${isDyn ? 'Klik untuk tarik nilai otomatis dari PDF atau scan ulang tabel ini' : 'Klik untuk cek ulang tabel ini'}">
                    <i class="bi ${isDyn ? 'bi-magic' : 'bi-search'} me-1"></i> ${isDyn ? 'Isi / Detail' : 'Detail'}
                </button>`;
        } else if (status === 'pdf_only') {
            badgeHtml = `<span class="badge bg-secondary-subtle text-secondary-emphasis border border-secondary px-2 py-1 rounded-pill fw-bold shadow-xs" style="font-size:0.75rem;"><i class="bi bi-journal-bookmark me-1"></i>Hanya di PDF</span>`;
            btnHtml = `
                ${dynLinkBtn}
                <button onclick="verify_tabel('${item.nomor_tabel}')" class="btn btn-sm btn-outline-secondary fw-semibold px-3 py-1 rounded-pill shadow-xs" style="font-size:0.75rem;" title="Lihat rincian data cetakan PDF">
                    <i class="bi bi-search me-1"></i> Detail
                </button>`;
        } else if (status === 'checking') {
            badgeHtml = `<span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 rounded-pill fw-semibold shadow-xs" style="font-size:0.75rem;"><span class="spinner-border spinner-border-sm me-1" style="width:0.65rem; height:0.65rem;"></span> Memeriksa...</span>`;
            btnHtml = `
                <button disabled class="btn btn-sm btn-light text-muted fw-semibold px-3 py-1 rounded-pill shadow-xs" style="font-size:0.75rem;">
                    <span class="spinner-border spinner-border-sm" style="width:0.75rem; height:0.75rem;"></span>
                </button>`;
        } else if (status === 'error') {
            badgeHtml = `<span class="badge bg-warning-subtle text-dark border border-warning px-2 py-1 rounded-pill fw-bold shadow-xs" style="font-size:0.75rem;"><i class="bi bi-exclamation-circle me-1"></i>Belum Cek (Link/Format)</span>`;
            btnHtml = `
                ${dynLinkBtn}
                <button onclick="verify_tabel('${item.nomor_tabel}')" class="btn btn-sm btn-outline-warning text-dark fw-bold px-3 py-1 rounded-pill shadow-xs" style="font-size:0.75rem;">
                    <i class="bi bi-search me-1"></i> Cek Angka
                </button>`;
        } else {
            badgeHtml = `<span class="badge bg-light text-muted border px-2 py-1 rounded-pill fw-normal" style="font-size:0.75rem;"><i class="bi bi-clock me-1"></i>Belum Dicek</span>`;
            btnHtml = `
                ${dynLinkBtn}
                <button onclick="verify_tabel('${item.nomor_tabel}')" class="btn btn-sm btn-primary fw-bold px-3 py-1 rounded-pill shadow-xs" style="font-size:0.75rem;">
                    <i class="bi bi-search me-1"></i> Cek Angka
                </button>`;
        }

        $rows.find('.badge-container').html(badgeHtml);
        $rows.find('.action-container').html(btnHtml);
        $(`#badge_${cleanId}`).html(badgeHtml);
        $(`#action_${cleanId}`).html(btnHtml);

        applyMatchedFilters();
    }

    function updateBatchCounters() {
        if (!window.currentMatchedTables) return;

        let srcFilter = window.currentSourceFilter || 'all';

        let stats = {
            all: { all: 0, diff: 0, match: 0, api_empty: 0, api_year_mismatch: 0, pdf_only: 0, unverified: 0, unconfigured: 0 },
            dinamis: { all: 0, diff: 0, match: 0, api_empty: 0, api_year_mismatch: 0, pdf_only: 0, unverified: 0, unconfigured: 0 },
            api: { all: 0, diff: 0, match: 0, api_empty: 0, api_year_mismatch: 0, pdf_only: 0, unverified: 0, unconfigured: 0 }
        };

        window.currentMatchedTables.forEach(item => {
            let srcType = (item.source_type === 'dinamis' || parseInt(item.is_dynamic || 0) === 1) ? 'dinamis' : 'api';
            let info = window.batchStatusMap[item.nomor_tabel];
            if (srcType === 'dinamis') {
                if (item.dynamic_empty) {
                    info = { status: 'api_empty', reason: 'Data nilai Tabel Dinamis belum diisi di database.' };
                    window.batchStatusMap[item.nomor_tabel] = info;
                } else if (info && info.status === 'api_empty') {
                    // Data di database sudah diisi (dynamic_empty = false), ubah status lama dari api_empty menjadi unverified
                    info = { status: 'unverified', match_count: 0, diff_count: 0, reason: 'Data telah terisi di database.' };
                    window.batchStatusMap[item.nomor_tabel] = info;
                }
            }
            let status = info ? info.status : 'unverified';
            if (status !== 'diff' && status !== 'match' && status !== 'api_empty' && status !== 'api_year_mismatch' && status !== 'pdf_only') {
                status = 'unverified';
            }

            let hasCfg = parseInt(item.has_config || 0);
            let unconfWithData = ['2.4.3', '4.2.4', '4.2.20', '4.2.33', '4.3.12', '4.3.13', '4.3.14', '4.5.11', '4.6.9', '5.1.6', '10.3.21'];
            if (srcType === 'api' && hasCfg === 0 && unconfWithData.includes(item.nomor_tabel)) {
                stats.all.unconfigured++;
                stats.api.unconfigured++;
            }

            stats.all.all++;
            stats.all[status]++;

            if (stats[srcType]) {
                stats[srcType].all++;
                stats[srcType][status]++;
            }
        });

        // 1. Update Tab Counters
        $('#cntSourceAll').text(stats.all.all);
        $('#cntSourceDinamis').text(stats.dinamis.all);
        $('#cntSourceApi').text(stats.api.all);

        // 2. Update Status Pills (Dinamis sesuai Tab Sumber yang sedang aktif)
        let activeStats = stats[srcFilter] || stats.all;
        $('#cntAll').text(activeStats.all);
        $('#cntDiff').text(activeStats.diff);
        $('#cntMatch').text(activeStats.match);
        $('#cntEmpty').text(activeStats.api_empty);
        $('#cntYearMismatch').text(activeStats.api_year_mismatch || 0);
        $('#cntPdfOnly').text(activeStats.pdf_only || 0);
        $('#cntUnverified').text(activeStats.unverified);
        $('#cntUnconfigured').text(activeStats.unconfigured || 0);
        if (srcFilter === 'dinamis') {
            $('#btnFilterUnconfigured, #btnFilterYearMismatch').addClass('d-none');
        } else {
            $('#btnFilterUnconfigured, #btnFilterYearMismatch').removeClass('d-none');
        }

        // 3. Update Top Interactive KPI Cards
        $('#kpiTotalCard').text(activeStats.all);
        $('#kpiMatchCard').text(activeStats.match);
        $('#kpiDiffCard').text(activeStats.diff);
        $('#kpiEmptyCard').text(activeStats.api_empty);
    }

    function quickKpiFilter(statusType) {
        let collapseEl = document.getElementById('collapseMatched');
        if (collapseEl && !collapseEl.classList.contains('show')) {
            new bootstrap.Collapse(collapseEl, { show: true });
        }
        let btnMap = {
            'all': '#btnFilterAll',
            'match': '#btnFilterMatch',
            'diff': '#btnFilterDiff',
            'api_empty': '#btnFilterEmpty',
            'api_year_mismatch': '#btnFilterYearMismatch',
            'pdf_only': '#btnFilterPdfOnly',
            'unverified': '#btnFilterUnverified'
        };
        let targetBtn = document.querySelector(btnMap[statusType] || '#btnFilterAll');
        if (targetBtn) {
            filterMatchedStatus(statusType, targetBtn);
        }
    }

    function renderUnregList(unregList) {
        window.currentUnregTables = unregList || [];
        $('#countUnreg').text(window.currentUnregTables.length);
        if (window.currentUnregTables.length === 0) {
            $('#listUnreg').html('<li class="list-group-item text-muted text-center py-4">Semua tabel di PDF sudah dikonfigurasi ke Tabel Dinamis atau API Satu Data!</li>');
            return;
        }
        $('#listUnreg').empty();
        window.currentUnregTables.forEach(item => {
            let pagesTxt = (item.pages && item.pages.length > 0) ? `Hal. PDF: ${item.pages.join(', ')}` : '';
            let safeNo = (item.nomor_tabel || '').replace(/'/g, "\\'");
            let manualBtn = item.id_db
                ? `<a href="<?= base_url('admin/generator_tabel') ?>/${item.id_db}" target="_blank" class="btn btn-xs btn-outline-secondary fw-semibold rounded-pill px-2 py-1 shadow-xs" style="font-size:0.72rem;" title="Buka Generator Tabel Dinamis (Konfigurasi Manual)"><i class="bi bi-sliders2-vertical me-1"></i>Manual</a>`
                : `<a href="<?= base_url('admin/master_tabel') ?>?q=${encodeURIComponent(item.nomor_tabel)}" target="_blank" class="btn btn-xs btn-outline-secondary fw-semibold rounded-pill px-2 py-1 shadow-xs" style="font-size:0.72rem;" title="Cari di Master Tabel"><i class="bi bi-plus-circle me-1"></i>Master</a>`;

            let autoCfgBtns = ALLOW_PDF_SYNC_TO_DB ? `
                    <button type="button" onclick="autoConfigFromPdf('${safeNo}', 0, this)" class="btn btn-sm btn-warning text-dark fw-bold rounded-pill px-3 py-1 shadow-xs" style="font-size:0.74rem;" title="Deteksi otomatis baris, kolom & periode dari PDF lalu pindahkan ke Data Kosong">
                        <i class="bi bi-Cpu-fill bi-magic me-1"></i>Auto-Konfigurasi PDF
                    </button>
                    <button type="button" onclick="autoConfigFromPdf('${safeNo}', 1, this)" class="btn btn-sm btn-success text-white fw-bold rounded-pill px-3 py-1 shadow-xs" style="font-size:0.74rem;" title="Konfigurasi struktur otomatis dari PDF sekaligus langsung isi angka ke Tabel Dinamis">
                        <i class="bi bi-lightning-charge-fill me-1"></i>Auto-Konfig + Isi Data
                    </button>` : '';
            let actionGroup = `
                <div class="d-flex align-items-center gap-1 flex-shrink-0 flex-wrap justify-content-end">${autoCfgBtns}
                    ${manualBtn}
                </div>`;

            $('#listUnreg').append(`
                <li class="list-group-item unreg py-3 d-flex justify-content-between align-items-center gap-3 unreg-row" id="unreg_row_${getSafeId(item.nomor_tabel)}" data-tnum="${(item.nomor_tabel || '').toLowerCase()}" data-title="${(item.judul_pdf || '').toLowerCase()}">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                            <span class="badge bg-danger">Tabel ${item.nomor_tabel}</span>
                            ${pagesTxt ? `<span class="badge bg-light text-secondary border font-monospace" style="font-size:0.7rem;"><i class="bi bi-file-earmark-pdf me-1"></i>${pagesTxt}</span>` : ''}
                        </div>
                        <h6 class="mb-1 fw-bold text-dark" style="font-size: 0.9rem;">${item.judul_pdf}</h6>
                        <p class="mb-0 text-muted small"><i class="bi bi-info-circle me-1"></i> ${item.reason}</p>
                    </div>
                    ${actionGroup}
                </li>`);
        });
    }

    // Setelah klik "Manual" (tab baru), muat ulang halaman begitu tab ini difokuskan lagi
    // agar tabel yang baru dikonfigurasi langsung pindah dari daftar "Belum Dikonfigurasi".
    let pendingManualConfig = false;
    $(document).on('click', '#listUnreg a[target="_blank"]', function() {
        pendingManualConfig = true;
    });
    window.addEventListener('focus', function() {
        if (pendingManualConfig) {
            pendingManualConfig = false;
            window.location.reload();
        }
    });
    function autoConfigFromPdf(nomorTabel, autoFill, btnEl) {
        if (!ALLOW_PDF_SYNC_TO_DB) return;
        let item = (window.currentUnregTables || []).find(u => u.nomor_tabel === nomorTabel);
        if (!item) return;

        let $btn = $(btnEl);
        let $row = $btn.closest('li.unreg-row');
        let origHtml = $btn.html();
        $row.find('button, a').addClass('disabled').prop('disabled', true);
        $btn.html(`<span class="spinner-border spinner-border-sm me-1" style="width:0.7rem;height:0.7rem;"></span>${autoFill ? 'Merakit & Mengisi...' : 'Merakit Struktur...'}`);

        $.ajax({
            url: "<?= base_url('admin/auto_config_tabel_pdf') ?>",
            type: "POST",
            data: {
                nomor_tabel: item.nomor_tabel,
                id_db: item.id_db || 0,
                pages: JSON.stringify(item.pages || []),
                judul_pdf: item.judul_pdf || '',
                auto_fill: autoFill ? 1 : 0,
                ta: activeYear
            },
            dataType: "json",
            success: function(res) {
                if (res.status === 'success') {
                    // 1. Hapus dari daftar Belum Dikonfigurasi
                    window.currentUnregTables = (window.currentUnregTables || []).filter(u => u.nomor_tabel !== nomorTabel);
                    $('#countUnreg').text(window.currentUnregTables.length);
                    $row.fadeOut(250, function() {
                        $(this).remove();
                        if (window.currentUnregTables.length === 0) {
                            renderUnregList([]);
                        }
                    });

                    // 2. Masukkan ke daftar Tabel Ditemukan (Matched) dan set statusnya (Data Kosong / Match)
                    if (res.matched_entry) {
                        let mEntry = res.matched_entry;
                        let stEntry = res.state_entry || { status: 'api_empty' };
                        window.batchStatusMap[mEntry.nomor_tabel] = stEntry;

                        let existingIdx = (window.currentMatchedTables || []).findIndex(m => m.nomor_tabel === mEntry.nomor_tabel);
                        if (existingIdx >= 0) {
                            window.currentMatchedTables[existingIdx] = mEntry;
                        } else {
                            window.currentMatchedTables.unshift(mEntry);
                        }
                        $('#countMatched').text(window.currentMatchedTables.length);
                        renderAllMatchedRows();
                        updateBatchCounters();
                        applyMatchedFilters();
                    }
                } else {
                    alert("Gagal Auto-Konfigurasi: " + (res.message || "Terjadi kesalahan."));
                    $row.find('button, a').removeClass('disabled').prop('disabled', false);
                    $btn.html(origHtml);
                }
            },
            error: function() {
                alert("Gagal menghubungi server saat melakukan Auto-Konfigurasi PDF.");
                $row.find('button, a').removeClass('disabled').prop('disabled', false);
                $btn.html(origHtml);
            }
        });
    }

    function filterUnregList() {
        let q = ($('#searchUnregInput').val() || '').toLowerCase().trim();
        $('#listUnreg li.unreg-row').each(function() {
            let tnum = $(this).attr('data-tnum') || '';
            let title = $(this).attr('data-title') || '';
            if (!q || tnum.includes(q) || title.includes(q)) {
                $(this).removeClass('d-none').addClass('d-flex');
            } else {
                $(this).addClass('d-none').removeClass('d-flex');
            }
        });
    }

    window.currentBatchFilter = 'all';
    window.currentSourceFilter = 'all';

    function filterMatchedStatus(type, btn) {
        window.currentBatchFilter = type;
        $('#batchFilters button').removeClass('active btn-secondary btn-danger btn-success btn-warning btn-info btn-dark text-white text-dark').addClass('btn-outline-secondary');
        if (type === 'all') $(btn).removeClass('btn-outline-secondary').addClass('active btn-secondary text-white');
        else if (type === 'diff') $(btn).removeClass('btn-outline-secondary').addClass('active btn-danger text-white');
        else if (type === 'match') $(btn).removeClass('btn-outline-secondary').addClass('active btn-success text-white');
        else if (type === 'api_empty') $(btn).removeClass('btn-outline-secondary').addClass('active btn-warning text-dark');
        else if (type === 'api_year_mismatch') $(btn).removeClass('btn-outline-secondary').addClass('active btn-info text-dark');
        else if (type === 'unconfigured') $(btn).removeClass('btn-outline-secondary').addClass('active btn-warning text-dark');
        else if (type === 'pdf_only') $(btn).removeClass('btn-outline-secondary').addClass('active btn-dark text-white');
        else if (type === 'unverified') $(btn).removeClass('btn-outline-secondary').addClass('active btn-secondary text-white');

        applyMatchedFilters();
    }

    function filterMatchedSource(src, btn) {
        window.currentSourceFilter = src;
        
        // Tab indicator active style
        $('#sourceTabs button').removeClass('active fw-bold text-dark border-bottom border-3 border-primary border-success border-info')
                               .addClass('fw-semibold text-secondary');
        
        if (src === 'all') {
            $(btn).removeClass('fw-semibold text-secondary').addClass('active fw-bold text-dark border-bottom border-3 border-primary');
        } else if (src === 'dinamis') {
            $(btn).removeClass('fw-semibold text-secondary').addClass('active fw-bold text-dark border-bottom border-3 border-success');
        } else if (src === 'api') {
            $(btn).removeClass('fw-semibold text-secondary').addClass('active fw-bold text-dark border-bottom border-3 border-info');
        }

        applyMatchedFilters();
        updateBatchCounters();

        // Update tombol unduh & cache ketersediaan sesuai konteks tab aktif
        let dlBtnText = '<i class="bi bi-file-earmark-spreadsheet-fill me-1"></i> Unduh Rekap Global (.xlsx)';
        if (src === 'api') {
            dlBtnText = '<i class="bi bi-file-earmark-spreadsheet-fill me-1"></i> Unduh Rekap API (.xlsx)';
        } else if (src === 'dinamis') {
            dlBtnText = '<i class="bi bi-file-earmark-spreadsheet-fill me-1"></i> Unduh Rekap Dinamis (.xlsx)';
        }
        $('#btnDownloadRekapGlobal').html(dlBtnText);
        $('#btnDownloadRekapGlobal').attr('href', "<?= base_url('admin/export_rekap_matching?ta=' . ($ta ?? '2026')) ?>&source=" + src);
        checkRekapAvailability(src);
    }

    function applyMatchedFilters() {
        let statusFilter = window.currentBatchFilter || 'all';
        let sourceFilter = window.currentSourceFilter || 'all';
        let searchQuery = ($('#searchMatchedInput').val() || '').toLowerCase().trim();

        $('#listMatched li.matched').each(function() {
            let rowStatus = $(this).attr('data-status') || 'unverified';
            let rowSource = $(this).attr('data-source') || 'api';
            let tnum = ($(this).attr('data-tnum') || '').toLowerCase();
            let title = $(this).find('h6').text().toLowerCase();

            // Status Filter Check
            let matchesStatus = (statusFilter === 'all');
            if (!matchesStatus) {
                if (statusFilter === 'unverified') {
                    matchesStatus = (rowStatus !== 'match' && rowStatus !== 'diff' && rowStatus !== 'api_empty' && rowStatus !== 'api_year_mismatch' && rowStatus !== 'pdf_only');
                } else if (statusFilter === 'unconfigured') {
                    let isUnconfData = parseInt($(this).attr('data-unconf-data') || 0);
                    let rowSrc = $(this).attr('data-source') || '';
                    matchesStatus = (rowSrc === 'api' && isUnconfData === 1);
                } else {
                    matchesStatus = (rowStatus === statusFilter);
                }
            }

            // Source Filter Check (Spreadsheet vs API)
            let matchesSource = (sourceFilter === 'all') || (rowSource === sourceFilter);

            // Search Text Check
            let matchesSearch = (!searchQuery || tnum.includes(searchQuery) || title.includes(searchQuery));

            if (matchesStatus && matchesSource && matchesSearch) {
                $(this).removeClass('d-filtered-out').addClass('d-flex');
            } else {
                $(this).addClass('d-filtered-out').removeClass('d-flex');
            }
        });
    }

    let batchPollTimer = null;

    function syncCloudData() {
        if (window.isBatchRunning) {
            alert("Harap tunggu proses validasi batch selesai terlebih dahulu.");
            return;
        }
        let btn = $('#btnSyncCloud');
        let origHtml = btn.html();
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true" style="width:0.65rem; height:0.65rem;"></span> Sinkronisasi Cloud...');

        $('#batchProgressBox').removeClass('d-none');
        $('#batchProgressBar').css('width', '100%').addClass('progress-bar-striped progress-bar-animated bg-primary');
        $('#batchProgressPercent').text('...');
        $('#batchProgressLabel').html('<i class="bi bi-cloud-arrow-down-fill text-primary me-1"></i> Mengunduh dan menyinkronkan data terbaru dari Cloud Aiven...');

        $.ajax({
            url: "<?= base_url('admin/ajax_sync_cloud') ?>",
            type: "POST",
            data: { ta: activeYear },
            dataType: "json",
            success: function(res) {
                btn.prop('disabled', false).html(origHtml);
                $('#batchProgressBar').removeClass('progress-bar-striped progress-bar-animated bg-primary');
                if (res.status === 'success') {
                    if (res.matched_in_pdf && res.matched_in_pdf.length > 0) {
                        window.currentMatchedTables = res.matched_in_pdf;
                    }
                    if (res.batch_status) {
                        window.batchStatusMap = res.batch_status;
                    }
                    updateBatchCounters();
                    applyMatchedFilters();

                    if (res.changed_to_filled && res.changed_to_filled.length > 0) {
                        $('#batchProgressLabel').html('<i class="bi bi-check-circle-fill text-success me-1"></i> ' + res.message + ' Memvalidasi ' + res.changed_to_filled.length + ' tabel baru...');
                        setTimeout(function() {
                            startBatchValidation('unverified');
                        }, 600);
                    } else {
                        $('#batchProgressLabel').html('<i class="bi bi-check-circle-fill text-success me-1"></i> ' + res.message);
                        setTimeout(() => {
                            if (!window.isBatchRunning) $('#batchProgressBox').addClass('d-none');
                        }, 3500);
                    }
                } else {
                    alert("Gagal sinkronisasi data cloud: " + res.message);
                    $('#batchProgressBox').addClass('d-none');
                }
            },
            error: function() {
                btn.prop('disabled', false).html(origHtml);
                $('#batchProgressBar').removeClass('progress-bar-striped progress-bar-animated bg-primary');
                $('#batchProgressBox').addClass('d-none');
                alert("Gagal menghubungi server saat sinkronisasi cloud.");
            }
        });
    }

    function startBatchValidation(sourceFilter = 'all') {
        if (window.isBatchRunning) return;
        if (!window.currentMatchedTables || window.currentMatchedTables.length === 0) {
            alert("Tidak ada tabel yang siap divalidasi.");
            return;
        }

        window.isBatchRunning = true;
        consecutiveStopCount = 0;
        if (sourceFilter === 'all') {
            window.batchStatusMap = {};
            renderAllMatchedRows();
            updateBatchCounters();
        }
        $('#btnBatchVerify, #btnBatchVerifyDinamis, #btnBatchVerifyApi, #btnBatchVerifyUnverified').prop('disabled', true).addClass('opacity-50');
        $('#btnStopBatch').removeClass('d-none');
        $('#batchProgressBox').removeClass('d-none');
        $('#batchProgressPercent').text('0%');
        $('#batchProgressBar').css('width', '0%');
        let labelMode = sourceFilter === 'dinamis' ? 'Tabel Dinamis' : (sourceFilter === 'api' ? 'API Satudata' : (sourceFilter === 'unverified' ? 'Tabel Belum Cek' : 'Semua Tabel'));
        $('#batchProgressLabel').html(`<i class="bi bi-cpu-fill text-primary me-1"></i> Memulai validasi (${labelMode})...`);

        $.ajax({
            url: "<?= base_url('admin/start_batch_worker') ?>",
            type: "POST",
            data: {
                ta: activeYear,
                tolerance: "0.0",
                source_filter: sourceFilter
            },
            dataType: "json",
            success: function(res) {
                if (res.status === 'success') {
                    pollBatchProgress();
                } else {
                    alert("Gagal memulai proses batch: " + res.message);
                    finishBatch();
                }
            },
            error: function() {
                alert("Gagal terhubung ke server.");
                finishBatch();
            }
        });
    }

    let consecutiveStopCount = 0;

    function pollBatchProgress() {
        if (batchPollTimer) clearTimeout(batchPollTimer);

        $.ajax({
            url: "<?= base_url('admin/get_batch_progress') ?>",
            type: "GET",
            data: { ta: activeYear },
            dataType: "json",
            success: function(res) {
                if (res.status === 'success') {
                    let prog = res.progress || {};
                    let completed = prog.completed || 0;
                    let total = prog.total || (window.currentMatchedTables ? window.currentMatchedTables.length : 0);
                    let pct = prog.percent !== undefined ? prog.percent : (total > 0 ? Math.round((completed / total) * 100) : 0);

                    window.lastBatchCompleted = completed;
                    window.lastBatchTotal = total;
                    // Hanya update progress bar jika nilainya valid dan bergerak maju
                    if (completed > 0 || pct > 0) {
                        $('#batchProgressPercent').text(pct + '%');
                        $('#batchProgressBar').css('width', pct + '%');
                        $('#batchProgressLabel').html(`<i class="bi bi-cpu-fill text-primary me-1"></i> Background Worker AI: Selesai ${completed} dari ${total} tabel (${pct}%)`);
                    }

                    // Update local status map and UI badges incrementally
                    if (res.batch_status && Object.keys(res.batch_status).length > 0) {
                        let hasChanges = false;
                        for (let t_num in res.batch_status) {
                            let old = window.batchStatusMap[t_num];
                            let curr = res.batch_status[t_num];
                            if (!old || old.status !== curr.status || old.diff_count !== curr.diff_count || old.match_count !== curr.match_count || (old.message || '') !== (curr.message || '')) {
                                window.batchStatusMap[t_num] = curr;
                                hasChanges = true;
                                let foundItem = window.currentMatchedTables ? window.currentMatchedTables.find(t => t.nomor_tabel === t_num) : null;
                                if (foundItem) {
                                    renderRowBadge(foundItem, curr);
                                }
                            }
                        }
                        if (hasChanges) {
                            updateBatchCounters();
                        }
                    }

                    let isTrulyDone = (total > 0 && completed >= total);
                    if (prog.is_running && window.isBatchRunning) {
                        consecutiveStopCount = 0;
                        batchPollTimer = setTimeout(pollBatchProgress, 1500);
                    } else if (isTrulyDone) {
                        finishBatch(true, completed, total);
                    } else {
                        // Toleransi jika worker sesaat tidak update (misal sedang fetch API lambat / lock file)
                        consecutiveStopCount++;
                        if (consecutiveStopCount < 4 && window.isBatchRunning) {
                            batchPollTimer = setTimeout(pollBatchProgress, 1500);
                        } else {
                            finishBatch(false, completed, total);
                        }
                    }
                } else {
                    finishBatch(false);
                }
            },
            error: function() {
                if (window.isBatchRunning) {
                    batchPollTimer = setTimeout(pollBatchProgress, 3000);
                }
            }
        });
    }

    function stopBatchValidation() {
        $.post("<?= base_url('admin/stop_batch_worker') ?>", { ta: activeYear }, function() {
            finishBatch(false, window.lastBatchCompleted || 0, window.lastBatchTotal || 0);
        });
    }

    function finishBatch(isSuccess = true, completed = 0, total = 0) {
        if (!completed && window.lastBatchCompleted) completed = window.lastBatchCompleted;
        if (!total && window.lastBatchTotal) total = window.lastBatchTotal;
        if (!total && window.currentMatchedTables) total = window.currentMatchedTables.length;
        if (!completed && window.batchStatusMap) {
            completed = Object.keys(window.batchStatusMap).length;
        }
        window.isBatchRunning = false;
        if (batchPollTimer) clearTimeout(batchPollTimer);
        $('#btnBatchVerify, #btnBatchVerifyDinamis, #btnBatchVerifyApi, #btnBatchVerifyUnverified').prop('disabled', false).removeClass('opacity-50');
        $('#btnStopBatch').addClass('d-none');

        renderAllMatchedRows();
        updateBatchCounters();

        let diffCount = parseInt($('#cntDiff').text()) || 0;
        let matchCount = parseInt($('#cntMatch').text()) || 0;

        if (isSuccess || (total > 0 && completed >= total)) {
            $('#batchProgressBar').css('width', '100%');
            $('#batchProgressPercent').text('100%');
            if (diffCount > 0) {
                $('#batchProgressLabel').html(`<i class="bi bi-exclamation-triangle-fill text-danger me-1"></i> Validasi selesai! Ditemukan <strong>${diffCount} tabel dengan selisih angka</strong>. <a href="javascript:void(0)" onclick="$('#btnFilterDiff').click()" class="text-danger fw-bold text-decoration-underline ms-1">Klik untuk lihat tabel beda nilai &raquo;</a>`);
            } else {
                $('#batchProgressLabel').html(`<i class="bi bi-check-circle-fill text-success me-1"></i> Validasi selesai! Seluruh tabel yang diperiksa 100% cocok.`);
            }
        } else {
            let pct = total > 0 ? Math.round((completed / total) * 100) : 0;
            if (pct > 0) {
                $('#batchProgressBar').css('width', pct + '%');
                $('#batchProgressPercent').text(pct + '%');
            }
            $('#batchProgressLabel').html(`<i class="bi bi-pause-circle-fill text-warning me-1"></i> Proses validasi terhenti di <strong>${completed} dari ${total} tabel</strong> (${pct}%). Data yang telah diperiksa tetap tersimpan.`);
        }
    }

    window.currentDiffFilter = 'diff';

    window.setDiffType = function(type, btn) {
        window.currentDiffFilter = type;
        $('.btn-filter-type')
            .removeClass('active btn-danger btn-success btn-warning btn-dark text-white text-dark shadow-xs')
            .addClass('btn-outline-secondary');
        if (type === 'diff') $(btn).removeClass('btn-outline-secondary').addClass('btn-danger active text-white shadow-xs');
        else if (type === 'match') $(btn).removeClass('btn-outline-secondary').addClass('btn-success active text-white shadow-xs');
        else if (type === 'pdf_only') $(btn).removeClass('btn-outline-secondary').addClass('btn-warning active text-dark shadow-xs');
        else $(btn).removeClass('btn-outline-secondary').addClass('btn-dark active text-white shadow-xs');
        applyDiffFilters();
    };

    window.switchDiffFilter = function(type) {
        let btn = document.querySelector(`.btn-filter-type[data-filter="${type}"]`);
        if (btn) {
            window.setDiffType(type, btn);
        }
    };

    window.applyDiffFilters = function() {
        let activeType = window.currentDiffFilter || 'diff';
        let kw = String($('#diffSearchInput').val() || '').trim().toLowerCase();
        let sec = String($('#diffSectionSelect').val() || 'all').toLowerCase();

        let visibleCount = 0;
        $('.item-row').each(function() {
            let rowType = String($(this).attr('data-type') || '');
            let rowWilayah = String($(this).attr('data-wilayah') ?? '').toLowerCase();
            let rowMetric = String($(this).attr('data-metric') ?? '').toLowerCase();
            let rowSec = String($(this).attr('data-section') ?? '').toLowerCase();

            let matchType = (activeType === 'all') || (rowType === activeType);
            let matchKw = !kw || rowWilayah.includes(kw) || rowMetric.includes(kw) || rowSec.includes(kw);
            let matchSec = (sec === 'all') || (rowSec === sec);

            if (matchType && matchKw && matchSec) {
                $(this).show();
                visibleCount++;
            } else {
                $(this).hide();
            }
        });

        if (visibleCount === 0) {
            $('#noResultsMessage').removeClass('d-none');
        } else {
            $('#noResultsMessage').addClass('d-none');
        }
    };


    window.pdfViewerCurrentZoom = 1.0;
    window.pdfViewerPages = [1];

    function getPdfSplitPaneHtml(pagesLabel) {
        return `
            <div class="col-lg-6 d-none" id="pdfSplitPane" style="position: sticky; top: 0; align-self: flex-start; z-index: 1050; height: clamp(320px, calc(100vh - 230px), 780px); min-height: 0; max-height: calc(100vh - 200px);">
                <div class="card border shadow-sm h-100 d-flex flex-column overflow-hidden">
                    <div class="card-header bg-dark text-white py-2 px-3 d-flex justify-content-between align-items-center flex-wrap gap-2 flex-shrink-0" style="border-bottom: 2px solid #334155;">
                        <div class="d-flex align-items-center gap-2">
                            <span class="small fw-bold"><i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i> Cetakan PDF Asli</span>
                            <span class="badge bg-secondary small">${pagesLabel || ''}</span>
                        </div>
                        <div class="d-flex align-items-center gap-1">
                            <div class="btn-group btn-group-sm me-1" id="pdfPageNav" role="group"></div>
                            <div class="btn-group btn-group-sm me-1" role="group">
                                <button type="button" class="btn btn-xs btn-outline-light py-0 px-2" onclick="pdfViewerZoom(-0.2)" title="Perkecil"><i class="bi bi-zoom-out"></i></button>
                                <button type="button" class="btn btn-xs btn-outline-light py-0 px-2" onclick="pdfViewerResetZoom()" title="Reset Ukuran (Fit)"><span id="pdfZoomText" style="font-size:0.75rem;">Fit</span></button>
                                <button type="button" class="btn btn-xs btn-outline-light py-0 px-2" onclick="pdfViewerZoom(0.2)" title="Perbesar"><i class="bi bi-zoom-in"></i></button>
                            </div>
                            <a id="btnPdfOpenNewTab" href="#" target="_blank" class="btn btn-xs btn-outline-light py-0 px-2 me-1" title="Buka PDF Master (.pdf) di tab baru">
                                <i class="bi bi-box-arrow-up-right"></i>
                            </a>
                            <button type="button" class="btn btn-xs btn-outline-light py-0 px-2" onclick="togglePdfSplitView()" title="Tutup Preview"><i class="bi bi-x-lg"></i></button>
                        </div>
                    </div>
                    <div class="card-body p-0 position-relative flex-grow-1" style="background:#374151; overflow-y:auto; overflow-x:auto; overscroll-behavior:contain;" id="pdfViewerScrollArea">
                        <div id="pdfViewerSpinner" class="text-white text-center py-5 d-none">
                            <div class="spinner-border spinner-border-sm text-light me-2" role="status"></div>
                            <span class="small">Merender halaman PDF cetakan buku...</span>
                        </div>
                        <div id="pdfViewerCanvasWrapper" class="text-center p-3"></div>
                    </div>
                </div>
            </div>
        `;
    }

    window.togglePdfSplitView = function(pageArg) {
        let $pane = $('#pdfSplitPane');
        let $main = $('#auditMainPane');
        if ($pane.length === 0) return;

        if ($pane.hasClass('d-none')) {
            let pages = [];
            if (Array.isArray(pageArg) && pageArg.length > 0) {
                pages = pageArg;
            } else if (typeof pageArg === 'number') {
                pages = [pageArg];
            } else if (window.lastVerifyResult && Array.isArray(window.lastVerifyResult.pages) && window.lastVerifyResult.pages.length > 0) {
                pages = window.lastVerifyResult.pages;
            } else {
                pages = [1];
            }

            window.pdfViewerPages = pages;
            window.pdfViewerCurrentZoom = 1.0;
            initPdfViewer(pages);

            $pane.removeClass('d-none');
            $main.removeClass('col-lg-12').addClass('col-lg-6');
            $('#modalSplitWrapper').addClass('is-split-active');
            $('.btn-toggle-split-pdf').addClass('btn-primary text-white').removeClass('btn-outline-primary');

            // Scroll modal-body ke atas agar viewer langsung terlihat sempurna dari baris pertama
            $('#modalDiff .modal-body').animate({ scrollTop: 0 }, 200);
        } else {
            $pane.addClass('d-none');
            $main.removeClass('col-lg-6').addClass('col-lg-12');
            $('#modalSplitWrapper').removeClass('is-split-active');
            $('.btn-toggle-split-pdf').removeClass('btn-primary text-white').addClass('btn-outline-primary');
        }
    };

    window.initPdfViewer = function(pages) {
        let $nav = $('#pdfPageNav');
        $nav.empty();

        if (pages.length > 1) {
            pages.forEach((p, idx) => {
                let activeCls = (idx === 0) ? 'btn-primary text-white' : 'btn-outline-light';
                $nav.append(`<button type="button" class="btn btn-xs ${activeCls} py-0 px-2 fw-semibold btn-page-sel" data-page="${p}" onclick="switchPdfViewerPage(${p})">Hal. ${p}</button>`);
            });
            $nav.append(`<button type="button" class="btn btn-xs btn-outline-light py-0 px-2 fw-semibold btn-page-sel" data-page="all" onclick="switchPdfViewerPage('all')" title="Tampilkan seluruh halaman secara bersusun (stacked)"><i class="bi bi-stack me-1"></i>Semua</button>`);
        }

        let firstPage = pages[0] || 1;
        let newTabUrl = `<?= base_url('admin/serve_master_pdf') ?>?ta=${encodeURIComponent(activeYear)}&v=${encodeURIComponent(masterPdfVersion)}#page=${firstPage}`;
        $('#btnPdfOpenNewTab').attr('href', newTabUrl);

        switchPdfViewerPage(firstPage);
    };

    window.switchPdfViewerPage = function(targetPage) {
        let $nav = $('#pdfPageNav');
        $nav.find('.btn-page-sel').removeClass('btn-primary text-white').addClass('btn-outline-light');
        $nav.find(`.btn-page-sel[data-page="${targetPage}"]`).removeClass('btn-outline-light').addClass('btn-primary text-white');

        let $wrapper = $('#pdfViewerCanvasWrapper');
        let $spinner = $('#pdfViewerSpinner');
        $wrapper.empty();
        $spinner.removeClass('d-none');

        let pagesToRender = (targetPage === 'all') ? window.pdfViewerPages : [targetPage];
        let loadedCount = 0;
        let totalToLoad = pagesToRender.length;

        pagesToRender.forEach((p, idx) => {
            let container = $('<div>').addClass('mb-3 text-center position-relative');
            if (pagesToRender.length > 1) {
                container.append(`<div class="badge bg-dark bg-opacity-75 text-white border border-secondary mb-2 px-3 py-1 shadow-xs"><i class="bi bi-book me-1"></i> Halaman ${p}</div>`);
            }
            let imgUrl = `<?= base_url('admin/serve_pdf_page') ?>?ta=${encodeURIComponent(activeYear)}&page=${p}&dpi=150&v=${encodeURIComponent(masterPdfVersion)}`;
            let $img = $('<img>')
                .addClass('pdf-page-img img-fluid rounded shadow bg-white d-none')
                .css({
                    'max-width': '100%',
                    'width': (window.pdfViewerCurrentZoom * 100) + '%',
                    'height': 'auto',
                    'margin': '0 auto',
                    'display': 'block',
                    'border': '1px solid #475569'
                })
                .attr('src', imgUrl)
                .on('load', function() {
                    loadedCount++;
                    $(this).removeClass('d-none');
                    if (loadedCount >= totalToLoad) {
                        $spinner.addClass('d-none');
                    }
                })
                .on('error', function() {
                    loadedCount++;
                    if (loadedCount >= totalToLoad) {
                        $spinner.addClass('d-none');
                    }
                    $(this).replaceWith(`
                        <div class="alert alert-warning p-3 m-2 text-start small text-dark">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> Gagal merender Halaman ${p}. 
                            <a href="<?= base_url('admin/serve_master_pdf') ?>?ta=${encodeURIComponent(activeYear)}#page=${p}" target="_blank" class="alert-link">Buka PDF Master secara manual</a>.
                        </div>
                    `);
                });

            container.append($img);
            $wrapper.append(container);
        });

        if (targetPage !== 'all') {
            let newTabUrl = `<?= base_url('admin/serve_master_pdf') ?>?ta=${encodeURIComponent(activeYear)}#page=${targetPage}`;
            $('#btnPdfOpenNewTab').attr('href', newTabUrl);
        }
    };

    window.pdfViewerZoom = function(delta) {
        window.pdfViewerCurrentZoom = Math.min(2.5, Math.max(0.6, (window.pdfViewerCurrentZoom || 1.0) + delta));
        let pct = Math.round(window.pdfViewerCurrentZoom * 100);
        $('#pdfZoomText').text(pct + '%');
        $('.pdf-page-img').css({
            'width': pct + '%',
            'max-width': (pct <= 100 ? '100%' : 'none')
        });
    };

    window.pdfViewerResetZoom = function() {
        window.pdfViewerCurrentZoom = 1.0;
        $('#pdfZoomText').text('Fit');
        $('.pdf-page-img').css({
            'width': '100%',
            'max-width': '100%'
        });
    };

    window.syncAutofillFromPdf = function() {
        let res = window.lastVerifyResult;
        if (!res || !res.id_indikator || !res.autofill_cells || res.autofill_cells.length === 0) return;
        if (!confirm(`Isi otomatis ${res.autofill_cells.length} sel angka dari PDF ke Tabel Dinamis untuk Tabel ${window.currentTableNumber}?`)) return;

        let $btn = $('#btnAutofillFromPdf');
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan ke Tabel Dinamis...');

        let postPayload = {
            id_indikator: res.id_indikator,
            ta: activeYear,
            pdf_path: currentPdfPath,
            cells: JSON.stringify(res.autofill_cells)
        };
        if (typeof window.getLatestCsrfHash === 'function') {
            postPayload['<?= csrf_token() ?>'] = window.getLatestCsrfHash();
        }

        $.ajax({
            url: "<?= base_url('admin/sync_pdf_to_dinamis') ?>",
            type: "POST",
            data: postPayload,
            dataType: "json",
            success: function(syncRes) {
                if (syncRes && syncRes.status === 'success') {
                    verify_tabel(window.currentTableNumber, window.currentTolerance || 0);
                } else {
                    alert("Gagal menyimpan nilai: " + (syncRes.message || 'Unknown error'));
                    $btn.prop('disabled', false).html('<i class="bi bi-cloud-download-fill me-1"></i> Isi Otomatis ke Tabel Dinamis');
                }
            },
            error: function(xhr) {
                let msg = (xhr && xhr.status === 403)
                    ? "Sesi keamanan (CSRF) kadaluwarsa. Silakan refresh halaman lalu coba lagi."
                    : "Gagal menghubungi server saat menyimpan nilai Tabel Dinamis.";
                alert(msg);
                $btn.prop('disabled', false).html('<i class="bi bi-cloud-download-fill me-1"></i> Isi Otomatis ke Tabel Dinamis');
            }
        });
    };

    window.syncAllDiffsToDinamis = function(btnEl) {
        let res = window.lastVerifyResult;
        if (!res || !res.id_indikator) {
            alert("Data indikator tabel dinamis tidak ditemukan.");
            return;
        }
        if (res.source_type && res.source_type !== 'Tabel Dinamis') {
            alert("Fitur samakan selisih hanya tersedia untuk Tabel Dinamis, bukan tabel API Satu Data.");
            return;
        }

        let allDiffItems = [];
        if (res.diffs && Array.isArray(res.diffs)) allDiffItems.push(...res.diffs);
        if (res.pdf_only && Array.isArray(res.pdf_only)) {
            res.pdf_only.forEach(p => {
                if (p.coord && p.coord.id_baris_item !== undefined && p.coord.id_karakteristik_item !== undefined) {
                    allDiffItems.push(p);
                }
            });
        }

        let cells = [];
        let missingCoordCount = 0;
        let skippedEmptyPdfCount = 0;
        let seenKeys = new Set();

        allDiffItems.forEach(d => {
            if (d.coord && d.coord.id_baris_item !== undefined && d.coord.id_karakteristik_item !== undefined) {
                let cellKey = `${d.coord.id_baris_item}_${d.coord.id_karakteristik_item}_${d.coord.id_periode_item}_${d.coord.tahun_data || ''}`;
                if (!seenKeys.has(cellKey)) {
                    let valToUse = d.pdf_val;
                    if (valToUse === undefined && d.values && d.values.length > 0) {
                        valToUse = d.values[0];
                    }
                    // Guard anti-hapus: jangan kirim sel PDF yang gagal terbaca (null/kosong) agar tidak menimpa data DB!
                    if (valToUse === null || valToUse === undefined || String(valToUse).trim() === '') {
                        skippedEmptyPdfCount++;
                        return;
                    }
                    seenKeys.add(cellKey);
                    cells.push({
                        id_baris_item: d.coord.id_baris_item,
                        id_karakteristik_item: d.coord.id_karakteristik_item,
                        id_periode_item: d.coord.id_periode_item,
                        tahun_data: d.coord.tahun_data || null,
                        nilai: valToUse
                    });
                }
            } else {
                missingCoordCount++;
            }
        });

        if (cells.length === 0) {
            alert(`Tidak ada sel valid yang dapat disamakan otomatis (${missingCoordCount} belum terpetakan, ${skippedEmptyPdfCount} sel PDF kosong/gagal terbaca dilewati demi keamanan data DB).`);
            return;
        }

        let confirmMsg = `Perbarui ${cells.length} sel yang selisih pada Tabel ${window.currentTableNumber} agar sama dengan angka di buku PDF?`;
        if (missingCoordCount > 0 || skippedEmptyPdfCount > 0) {
            let notes = [];
            if (missingCoordCount > 0) notes.push(`${missingCoordCount} item belum memiliki pemetaan sel`);
            if (skippedEmptyPdfCount > 0) notes.push(`${skippedEmptyPdfCount} sel PDF kosong dilewati agar tidak menghapus data DB`);
            confirmMsg += `\n\n(Catatan: ${notes.join('; ')}).`;
        }
        if (!confirm(confirmMsg)) return;

        let $btn = btnEl ? $(btnEl) : $('.btn-sync-all-diffs');
        let originalHtml = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');

        let postPayload = {
            id_indikator: res.id_indikator,
            ta: activeYear,
            pdf_path: currentPdfPath,
            cells: JSON.stringify(cells)
        };
        if (typeof window.getLatestCsrfHash === 'function') {
            postPayload['<?= csrf_token() ?>'] = window.getLatestCsrfHash();
        }

        $.ajax({
            url: "<?= base_url('admin/sync_pdf_to_dinamis') ?>",
            type: "POST",
            data: postPayload,
            dataType: "json",
            success: function(syncRes) {
                if (syncRes && syncRes.status === 'success') {
                    $btn.html('<i class="bi bi-check-lg me-1"></i> Tersimpan!');
                    setTimeout(() => {
                        verify_tabel(window.currentTableNumber, window.currentTolerance || 0);
                    }, 400);
                } else {
                    alert("Gagal menyinkronkan selisih: " + (syncRes.message || 'Unknown error'));
                    $btn.prop('disabled', false).html(originalHtml);
                }
            },
            error: function(xhr, status, error) {
                let errMsg = (xhr && xhr.status === 403)
                    ? "Sesi keamanan (CSRF) kadaluwarsa. Silakan refresh halaman lalu coba lagi."
                    : ((xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : (error || 'Terjadi kesalahan pada server'));
                alert("Gagal menghubungi server (" + xhr.status + "): " + errMsg);
                $btn.prop('disabled', false).html(originalHtml);
            }
        });
    };

    window.syncSingleDiffCell = function(idIndikator, coord, pdfVal, btnEl) {
        if (pdfVal === null || pdfVal === undefined || String(pdfVal).trim() === '') {
            alert("Nilai PDF pada sel ini kosong/gagal terbaca, dilewati agar tidak menimpa data database.");
            return;
        }
        let $btn = $(btnEl);
        let origHtml = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');

        let postPayload = {
            id_indikator: idIndikator,
            ta: activeYear,
            pdf_path: currentPdfPath,
            cells: JSON.stringify([{
                id_baris_item: coord.id_baris_item,
                id_karakteristik_item: coord.id_karakteristik_item,
                id_periode_item: coord.id_periode_item,
                tahun_data: coord.tahun_data || null,
                nilai: pdfVal
            }])
        };
        if (typeof window.getLatestCsrfHash === 'function') {
            postPayload['<?= csrf_token() ?>'] = window.getLatestCsrfHash();
        }

        $.ajax({
            url: "<?= base_url('admin/sync_pdf_to_dinamis') ?>",
            type: "POST",
            data: postPayload,
            dataType: "json",
            success: function(syncRes) {
                if (syncRes && syncRes.status === 'success') {
                    verify_tabel(window.currentTableNumber, window.currentTolerance || 0);
                } else {
                    alert("Gagal menyimpan sel: " + (syncRes.message || 'Unknown error'));
                    $btn.prop('disabled', false).html(origHtml);
                }
            },
            error: function(xhr, status, error) {
                let errMsg = (xhr && xhr.status === 403)
                    ? "Sesi keamanan (CSRF) kadaluwarsa. Silakan refresh halaman lalu coba lagi."
                    : ((xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : (error || 'Terjadi kesalahan'));
                alert("Gagal menyimpan sel (" + xhr.status + "): " + errMsg);
                $btn.prop('disabled', false).html(origHtml);
            }
        });
    };

    function formatAngkaDisplay(val) {
        if (val === null || val === undefined || val === '') return '-';
        if (typeof val === 'number') {
            return val.toLocaleString('id-ID', { maximumFractionDigits: 4 });
        }
        let strVal = String(val).trim();
        let num = Number(strVal);
        if (!isNaN(num) && strVal !== '' && (!strVal.startsWith('0') || strVal === '0' || strVal.startsWith('0.'))) {
            return num.toLocaleString('id-ID', { maximumFractionDigits: 4 });
        }
        return val;
    }

    function verify_tabel(nomor_tabel, tolerance = 0) {
        window.currentTableNumber = nomor_tabel;
        window.currentTolerance = tolerance;

        let modalEl = document.getElementById('modalDiff');
        let modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
        if (!modalEl.classList.contains('show')) {
            modal.show();
        }
        let foundItemInitial = window.currentMatchedTables ? window.currentMatchedTables.find(t => t.nomor_tabel === nomor_tabel) : null;
        let tTitleInitial = foundItemInitial ? (foundItemInitial.judul_db || foundItemInitial.judul_pdf || '') : '';

        $('#diffContent').html(`
            <div class="text-center py-5">
                <div class="spinner-border text-primary mb-3" style="width:2.5rem; height:2.5rem;" role="status"></div>
                <h6 class="text-dark fw-bold mb-1">Menganalisa & Membandingkan Data Tabel ${nomor_tabel}...</h6>
                ${tTitleInitial ? `<div class="text-primary fw-semibold small mb-2" style="font-size:0.95rem;">${tTitleInitial}</div>` : ''}
                <p class="text-muted small">Sedang mengunduh sumber data terbaru dan mencocokkan setiap sel angka ${tolerance > 0 ? `(Toleransi: ±${tolerance})` : ''}.</p>
            </div>
        `);

        let foundIdDb = foundItemInitial ? (foundItemInitial.id_db || '') : '';
        let exportUrl = `<?= base_url('admin/export_tabel_excel') ?>?nomor_tabel=${encodeURIComponent(nomor_tabel)}&id_db=${encodeURIComponent(foundIdDb)}&pdf_path=${encodeURIComponent(currentPdfPath)}&db_json_path=${encodeURIComponent(currentDbJsonPath)}&tolerance=${tolerance}`;

        $.ajax({
            url: "<?= base_url('admin/verify_tabel_pdf') ?>",
            type: "POST",
            data: { 
                nomor_tabel: nomor_tabel,
                id_db: foundItemInitial ? (foundItemInitial.id_db || '') : '',
                pdf_path: currentPdfPath,
                db_json_path: currentDbJsonPath,
                tolerance: tolerance
            },
            dataType: "json",
            success: function(res) {
                if (res.status === 'success') {
                    let totalDiffs = res.summary ? res.summary.total_diffs : (res.diffs ? res.diffs.length : 0);
                    let totalMatches = res.summary ? res.summary.total_matches : (res.matches ? res.matches.length : 0);
                    let totalPdfOnly = res.summary ? res.summary.total_pdf_only : (res.pdf_only ? res.pdf_only.length : 0);
                    let totalAll = totalDiffs + totalMatches + totalPdfOnly;

                    window.currentDiffFilter = totalDiffs > 0 ? 'diff' : (totalMatches > 0 ? 'match' : (totalPdfOnly > 0 ? 'pdf_only' : 'all'));

                    // Update main list badge & counters
                    let status = (totalDiffs > 0) ? 'diff' : (totalMatches > 0 ? 'match' : (res.is_year_unavailable ? 'api_year_mismatch' : (res.is_api_empty ? 'api_empty' : (totalPdfOnly > 0 ? 'pdf_only' : 'match'))));
                    let diffCount = totalDiffs > 0 ? totalDiffs : (totalPdfOnly > 0 ? totalPdfOnly : 0);
                    window.batchStatusMap[nomor_tabel] = {
                        status: status,
                        diff_count: diffCount,
                        match_count: totalMatches,
                        message: res.message || ''
                    };
                    let foundItem = window.currentMatchedTables ? window.currentMatchedTables.find(t => t.nomor_tabel === nomor_tabel) : null;
                    if (foundItem) {
                        renderRowBadge(foundItem, window.batchStatusMap[nomor_tabel]);
                        updateBatchCounters();
                    }
                    if (currentPdfPath) {
                        $.post("<?= base_url('admin/save_batch_status') ?>", {
                            pdf_path: currentPdfPath,
                            batch_data: JSON.stringify(window.batchStatusMap)
                        });
                    }

                    // Collect categories / sections if any (exclude page numbers like "Halaman 778")
                    let cleanSecFn = s => (s || '').replace(/^(?:Halaman|Hal\.)\s+[\d\-\(\)\s\w]+/i, '').replace(/^(?:Tahun\s+)?(?:19|20)\d{2}(?:\s*[-–—]\s*(?:19|20)\d{2})?$/i, '').trim();
                    let sectionSet = new Set();
                    if (res.diffs) res.diffs.forEach(d => { let cs = cleanSecFn(d.section); if (cs) sectionSet.add(cs); });
                    if (res.matches) res.matches.forEach(m => { let cs = cleanSecFn(m.section); if (cs) sectionSet.add(cs); });
                    if (res.pdf_only) res.pdf_only.forEach(p => { let cs = cleanSecFn(p.section); if (cs) sectionSet.add(cs); });

                    window.lastVerifyResult = res;
                    let firstPage = (res.pages && res.pages.length > 0) ? res.pages[0] : 1;
                    let pagesLabel = (res.pages && res.pages.length > 0) ? `Hal. ${res.pages.join(', ')}` : '';
                    let syncAllDiffsBtn = '';
                    let hasAnyCoord = (res.diffs && res.diffs.some(d => d.coord)) || (res.pdf_only && res.pdf_only.some(p => p.coord));
                    if (ALLOW_PDF_SYNC_TO_DB && res.source_type === 'Tabel Dinamis' && res.id_indikator && hasAnyCoord) {
                        syncAllDiffsBtn = `
                            <button type="button" onclick="syncAllDiffsToDinamis(this)" class="btn btn-sm btn-warning text-dark fw-bold rounded-pill px-3 py-2 shadow-xs btn-sync-all-diffs" title="Perbarui seluruh sel yang selisih di Tabel Dinamis menggunakan angka dari PDF">
                                <i class="bi bi-magic me-1"></i> Samakan Semua Selisih ke Tabel Dinamis
                            </button>`;
                    }

                    let html = `
                        <!-- Header Box -->
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 pb-3 border-bottom">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                    <span class="badge bg-primary px-2.5 py-1 fw-bold fs-6">
                                        <i class="bi bi-table me-1"></i>Tabel ${nomor_tabel}
                                    </span>
                                    ${(foundItem && foundItem.nomor_bergeser && foundItem.nomor_tabel_db && String(foundItem.nomor_tabel_db) !== String(nomor_tabel)) ? `<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1 rounded-pill fw-semibold" style="font-size:0.75rem;" title="Nomor tabel di buku PDF bergeser dari nomor di Database, dicocokkan otomatis berdasarkan judul"><i class="bi bi-arrow-left-right me-1"></i>PDF ${nomor_tabel} ↔ DB ${foundItem.nomor_tabel_db}</span>` : ''}
                                    ${pagesLabel ? `<span class="badge bg-light text-secondary border fw-normal" style="font-size:0.78rem;"><i class="bi bi-book me-1"></i>PDF ${pagesLabel}</span>` : ''}
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 rounded-pill fw-semibold" style="font-size:0.75rem;">
                                        <i class="bi bi-cloud-arrow-down-fill me-1"></i> Sumber: ${res.source_type}
                                    </span>
                                </div>
                                ${((foundItem && (foundItem.judul_db || foundItem.judul_pdf)) || res.judul_tabel) ? `<h5 class="fw-bold text-dark mb-1" style="font-size:1.12rem; line-height:1.4;">${(foundItem ? (foundItem.judul_db || foundItem.judul_pdf) : '') || res.judul_tabel}</h5>` : `<h5 class="fw-bold text-dark mb-1">Tabel ${nomor_tabel}</h5>`}
                                <div class="text-muted small">
                                    Hasil pemindaian langsung (live scan) antara cetakan buku PDF dengan database resmi.
                                </div>
                            </div>
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <button type="button" onclick="togglePdfSplitView()" class="btn btn-sm btn-outline-primary fw-bold rounded-pill px-3 py-2 shadow-xs btn-toggle-split-pdf">
                                    <i class="bi bi-layout-split me-1"></i> Sandingkan PDF Asli (${pagesLabel || 'PDF'})
                                </button>
                                ${syncAllDiffsBtn}
                                <a href="${exportUrl}" target="_blank" class="btn btn-sm btn-success fw-bold rounded-pill px-3 py-2 shadow-xs">
                                    <i class="bi bi-file-earmark-excel-fill me-1"></i> Unduh Laporan Validasi (.xlsx)
                                </a>
                            </div>
                        </div>
                        <div class="row g-3" id="modalSplitWrapper">
${getPdfSplitPaneHtml(pagesLabel)}
                            <div class="col-lg-12" id="auditMainPane">
                    `;
                    
                    // Banner Verifikasi Bersih Ringkas (Jika 100% Cocok Sempurna)
                    // Banner Verifikasi Bersih Ringkas (Jika 100% Cocok Sempurna)
                    if (totalMatches > 0 && totalDiffs === 0 && totalPdfOnly === 0) {
                        html += `
                            <div class="alert alert-success border-success-subtle bg-success-subtle rounded-3 p-3 mb-3 shadow-xs d-flex align-items-center justify-content-between flex-wrap gap-2" style="border-left: 5px solid #10b981 !important;">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center me-3 shadow-xs flex-shrink-0" style="width: 40px; height: 40px;">
                                        <i class="bi bi-check-lg fw-bold" style="font-size: 1.4rem;"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-success-emphasis mb-0" style="font-size: 0.95rem;">100% Cocok Sempurna</h6>
                                        <div class="text-secondary small">
                                            Seluruh data (<strong>${totalMatches} angka</strong>) pada cetakan PDF sama persis dengan database resmi tanpa selisih.
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-white text-success border border-success-subtle px-3 py-1-5 rounded-pill fw-semibold shadow-xs" style="font-size: 0.78rem;">
                                        <i class="bi bi-shield-check me-1"></i> Terverifikasi Bersih
                                    </span>
                                </div>
                            </div>
                        `;
                    } else if (totalMatches === 0 && totalPdfOnly > 0) {
                        html += `
                            <div class="alert alert-warning border-warning-subtle bg-warning-subtle rounded-3 p-3 mb-3 shadow-xs d-flex align-items-center justify-content-between flex-wrap gap-2" style="border-left: 5px solid #f59e0b !important;">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-warning text-dark d-inline-flex align-items-center justify-content-center me-3 shadow-xs flex-shrink-0" style="width: 40px; height: 40px;">
                                        <i class="bi bi-exclamation-triangle-fill fw-bold" style="font-size: 1.3rem;"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-warning-emphasis mb-0" style="font-size: 0.95rem;">Perbedaan Struktur Data (Khusus Cetakan PDF)</h6>
                                        <div class="text-secondary small">
                                            Tercetak <strong>${totalPdfOnly} data</strong> pada cetakan PDF, namun barisnya tidak ditemukan di database resmi.
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-white text-dark border border-warning-subtle px-3 py-1-5 rounded-pill fw-semibold shadow-xs" style="font-size: 0.78rem;">
                                        <i class="bi bi-journal-bookmark me-1"></i> ${totalPdfOnly} Cuma di PDF
                                    </span>
                                </div>
                            </div>
                        `;
                    }

                    // 1. KPI Cards (Selalu ditampilkan untuk status cocok maupun beda nilai)
                    let isPerfectMatch = (totalMatches > 0 && totalDiffs === 0 && totalPdfOnly === 0);
                    html += `
                        <div class="row g-3 mb-4">
                            <!-- KPI: Beda Nilai -->
                            <div class="col-xl-4 col-sm-6 col-12">
                                <div class="p-3 rounded-3 border ${totalDiffs > 0 ? 'bg-danger-subtle border-danger' : 'bg-light'} d-flex align-items-center shadow-xs" 
                                     ${totalDiffs > 0 ? `onclick="switchDiffFilter('diff')" style="cursor:pointer;" title="Klik untuk menyaring data yang beda"` : 'style="opacity: 0.75;"'}>
                                    <div class="rounded-circle p-2 ${totalDiffs > 0 ? 'bg-danger text-white' : 'bg-secondary text-white'} me-3 d-flex align-items-center justify-content-center" style="width:48px; height:48px;">
                                        <i class="bi ${totalDiffs > 0 ? 'bi-exclamation-octagon-fill' : 'bi-dash-circle'} fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="fw-black fs-4 ${totalDiffs > 0 ? 'text-danger' : 'text-muted'} mb-0">${totalDiffs} Angka</div>
                                        <div class="small fw-semibold ${totalDiffs > 0 ? 'text-danger' : 'text-muted'}">Beda Nilai ${totalDiffs > 0 ? '(Perlu Dicek)' : '(Nihil)'}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- KPI: Cocok Sempurna (Highlight Spesial Saat 100% Cocok) -->
                            <div class="col-xl-4 col-sm-6 col-12">
                                <div class="p-3 rounded-3 border d-flex align-items-center shadow-xs ${isPerfectMatch ? 'border-success' : (totalMatches > 0 ? 'border-success bg-success-subtle' : 'bg-light border-secondary-subtle')}" 
                                     ${totalMatches > 0 ? `onclick="switchDiffFilter('match')" style="cursor:pointer;"` : 'style="opacity: 0.75;"'}
                                     ${isPerfectMatch ? 'style="cursor:pointer; border: 2px solid #10b981 !important; background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%) !important; box-shadow: 0 4px 14px 0 rgba(16, 185, 129, 0.25) !important;"' : ''} 
                                     title="Klik untuk menyaring data yang cocok">
                                    <div class="rounded-circle p-2 ${totalMatches > 0 ? 'bg-success text-white' : 'bg-secondary text-white'} me-3 d-flex align-items-center justify-content-center shadow-xs" style="width:48px; height:48px;">
                                        <i class="bi bi-check-lg fs-3 fw-bold"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="fw-black fs-4 ${totalMatches > 0 ? 'text-success' : 'text-muted'} mb-0">${totalMatches} Angka</div>
                                            ${isPerfectMatch ? `<span class="badge bg-success text-white px-2 py-1 rounded-pill fw-bold shadow-xs" style="font-size:0.68rem;"><i class="bi bi-stars me-1"></i>Cocok</span>` : ''}
                                        </div>
                                        <div class="small ${totalMatches > 0 ? 'text-success' : 'text-muted'} fw-semibold">Cocok Sempurna ${isPerfectMatch ? '(100%)' : ''}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- KPI: Khusus PDF -->
                            <div class="col-xl-4 col-sm-6 col-12">
                                <div class="p-3 rounded-3 border ${totalPdfOnly > 0 ? 'bg-warning-subtle border-warning' : 'bg-light'} d-flex align-items-center shadow-xs" 
                                     ${totalPdfOnly > 0 ? `onclick="switchDiffFilter('pdf_only')" style="cursor:pointer;" title="Klik untuk menyaring data khusus cetakan PDF"` : 'style="opacity: 0.75;"'}>
                                    <div class="rounded-circle p-2 ${totalPdfOnly > 0 ? 'bg-warning-emphasis text-white' : 'bg-secondary text-white'} me-3 d-flex align-items-center justify-content-center" style="width:48px; height:48px;">
                                        <i class="bi bi-journal-bookmark-fill fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="fw-black fs-4 ${totalPdfOnly > 0 ? 'text-warning-emphasis' : 'text-muted'} mb-0">${totalPdfOnly} Info</div>
                                        <div class="small ${totalPdfOnly > 0 ? 'text-warning-emphasis' : 'text-muted'} fw-semibold">Khusus Cetakan PDF</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;

                    // Info Alert if Multi-Year / Karakteristik Ekstra di PDF
                    if (totalPdfOnly > 0) {
                        let hasYearInPdfOnly = (res.pdf_only || []).some(p => /\b(19\d{2}|20\d{2})\b/.test(p.metric || ''));
                        let extraColNames = Array.from(new Set((res.pdf_only || []).map(p => p.pdf_header || p.metric))).filter(Boolean).slice(0, 3).join(', ');

                        let alertTitle = hasYearInPdfOnly ? 'Penyelarasan Multi-Tahun' : 'Pemisahan Karakteristik Ekstra PDF';
                        let fallbackTargetYear = (activeYear && /^\d{4}$/.test(String(activeYear))) ? String(parseInt(activeYear, 10) - 1) : '<?= (int)($ta ?? date('Y')) - 1 ?>';
                        let displayTargetYear = res.target_year || fallbackTargetYear;
                        let alertDesc = hasYearInPdfOnly
                            ? `Sumber data (${res.source_type}) memuat data tahun aktif (<strong>${displayTargetYear}</strong>). Kolom tahun-tahun lainnya yang tercetak di buku PDF dipisahkan ke tab <em>'Cuma di PDF'</em> agar perbandingan tetap presisi dan tidak dianggap selisih data.`
                            : `Cetakan buku PDF memuat kolom rincian tambahan ${extraColNames ? `(<strong>${extraColNames}</strong>)` : ''} yang tidak tersedia di endpoint database sumber (${res.source_type}). Kolom-kolom ini dipisahkan ke tab <em>'Cuma di PDF'</em> agar perbandingan kolom utama tetap presisi.`;

                        html += `
                            <div class="alert alert-info border-info-subtle py-2 px-3 mb-3 rounded-3 d-flex align-items-center shadow-xs" style="font-size: 0.82rem;">
                                <i class="bi bi-info-circle-fill text-info fs-5 me-2 flex-shrink-0"></i>
                                <div>
                                    <strong>${alertTitle}:</strong> ${alertDesc}
                                </div>
                            </div>
                        `;
                    }

                    // 2. Control Toolbar (Filters & Search)
                    html += `
                        <div class="card bg-light border p-3 rounded-3 mb-3 shadow-xs">
                            <div class="row g-2 align-items-center justify-content-between">
                                <div class="col-md-7 d-flex align-items-center flex-wrap gap-2">
                                    <span class="small fw-bold text-dark me-1"><i class="bi bi-funnel-fill text-secondary me-1"></i>Filter:</span>
                                    <div class="btn-group btn-group-sm" role="group">
                                        ${totalDiffs > 0 ? `<button type="button" class="btn btn-danger active btn-filter-type fw-bold px-3 py-1" data-filter="diff" onclick="setDiffType('diff', this)"><i class="bi bi-exclamation-octagon-fill me-1"></i> Beda Nilai (${totalDiffs})</button>` : ''}
                                        <button type="button" class="btn ${totalDiffs === 0 && totalMatches > 0 ? 'btn-success active text-white shadow-xs' : 'btn-outline-secondary'} btn-filter-type fw-bold px-3 py-1" data-filter="match" onclick="setDiffType('match', this)"><i class="bi bi-check-circle-fill me-1"></i> Cocok (${totalMatches})</button>
                                        ${totalPdfOnly > 0 ? `<button type="button" class="btn ${totalDiffs === 0 && totalMatches === 0 ? 'btn-warning active text-dark fw-bold shadow-xs' : 'btn-outline-secondary'} btn-filter-type px-3 py-1" data-filter="pdf_only" onclick="setDiffType('pdf_only', this)"><i class="bi bi-journal-bookmark me-1"></i> Cuma di PDF (${totalPdfOnly})</button>` : ''}
                                        <button type="button" class="btn btn-outline-secondary btn-filter-type fw-bold px-3 py-1" data-filter="all" onclick="setDiffType('all', this)">Semua (${totalAll})</button>
                                    </div>
                                </div>
                                    
                                    <div class="col-md-5 d-flex align-items-center justify-content-md-end gap-2 flex-wrap">
                                        <div class="d-flex align-items-center gap-1 bg-white border px-2 py-1 rounded-2 shadow-xs">
                                            <span class="small fw-bold text-secondary text-nowrap" style="font-size:0.75rem;"><i class="bi bi-sliders me-1"></i>Toleransi:</span>
                                            <select class="form-select form-select-sm border-0 p-0 fw-semibold text-primary" style="width: auto; font-size: 0.78rem;" onchange="verify_tabel('${nomor_tabel}', this.value)">
                                                <option value="0" ${tolerance == 0 ? 'selected' : ''}>Persis (0.0)</option>
                                                <option value="0.05" ${tolerance == 0.05 ? 'selected' : ''}>± 0.05</option>
                                                <option value="0.1" ${tolerance == 0.1 ? 'selected' : ''}>± 0.1 (BPS)</option>
                                                <option value="0.5" ${tolerance == 0.5 ? 'selected' : ''}>± 0.5</option>
                                                <option value="1.0" ${tolerance == 1.0 ? 'selected' : ''}>± 1.0</option>
                                            </select>
                                        </div>
                                        ${sectionSet.size > 0 ? `
                                            <select id="diffSectionSelect" class="form-select form-select-sm" onchange="applyDiffFilters()" style="max-width: 130px;">
                                                <option value="all">Semua Bagian</option>
                                                ${Array.from(sectionSet).map(s => `<option value="${s}">${s}</option>`).join('')}
                                            </select>
                                        ` : ''}
                                        <div class="input-group input-group-sm flex-fill flex-nowrap" style="min-width: 140px; height: 34px;">
                                            <span class="input-group-text bg-light border-0 text-muted px-2.5" style="border-radius: 8px 0 0 8px; font-size: 0.8rem;"><i class="bi bi-search"></i></span>
                                            <input type="text" id="diffSearchInput" class="form-control bg-light border-0 ps-0 pe-2" placeholder="Cari nama Kab/Kota..." style="border-radius: 0 8px 8px 0; font-size: 0.8rem; height: 34px;" onkeyup="applyDiffFilters()">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;

                        // 3. Card Comparison Container
                        html += `<div id="comparisonList" class="mb-3">`;

                        // Helper Ekstraksi Tahun Presisi (mendukung field eksplisit item.tahun & tahun ajaran 2024/2025)
                        function resolveItemYear(item, targetYear) {
                            if (item && item.tahun && String(item.tahun).trim() !== '') {
                                return String(item.tahun).trim();
                            }
                            let yrRe = /\b((?:19|20)\d{2}(?:\/(?:19|20)\d{2})?)\b/;
                            let m = (item.metric || '').match(yrRe)
                                || (item.src_header || '').match(yrRe)
                                || (item.pdf_header || '').match(yrRe)
                                || (item.wilayah || '').match(yrRe);
                            if (m) return m[1];
                            if (item && item.coord && item.coord.tahun_data) {
                                return String(item.coord.tahun_data);
                            }
                            return targetYear || '-';
                        }

                        // Helper Pembuat Jalur Kolom & Kolom Tingkat (Hierarki Bersih & Rapi)
                        function buildColHierarchyHtml(item, targetYear) {
                            let year = resolveItemYear(item, targetYear);
                            let segments = [];

                            // Prioritaskan field kanonik kolom_hierarki dari Python engine (menjaga istilah '/' seperti 'Bahan Baku/Bakar')
                            if (Array.isArray(item.kolom_hierarki) && item.kolom_hierarki.length > 0) {
                                segments = item.kolom_hierarki.map(s => String(s || '').trim()).filter(Boolean);
                            } else {
                                let rawSec = (item.section || '').replace(/^(?:Halaman|Hal\.)\s+[\d\-\(\)\s\w]+/i, '').replace(/^(?:Tahun\s+)?(?:19|20)\d{2}(?:[\/\-–—](?:19|20)\d{2})?$/i, '').trim();
                                let rawMetric = item.metric || '';
                                let rawPdf = item.pdf_header || '';
                                let rawSrc = item.src_header || '';

                                let stripYear = str => {
                                    if (!str) return '';
                                    let s = str.replace(/\s*\(\s*(?:19|20)\d{2}(?:\/(?:19|20)\d{2})?\s*\)\s*/g, ' ');
                                    s = s.replace(/^(?:tahun\s+)?(?:19|20)\d{2}(?:\/(?:19|20)\d{2})?\s*[-–—:]*\s*/i, ' ');
                                    s = s.replace(/\s*[-–—:]*\s*(?:19|20)\d{2}(?:\/(?:19|20)\d{2})?$/g, ' ');
                                    return s.replace(/\s+/g, ' ').trim();
                                };

                                let cleanMetric = stripYear(rawMetric);
                                let cleanPdf = stripYear(rawPdf);
                                let cleanSrc = stripYear(rawSrc);

                                let isRowDataLeak = str => (str && (str.match(/\d+[\.,]\d+/g) || []).length >= 2);
                                if (isRowDataLeak(cleanPdf)) cleanPdf = '';
                                if (isRowDataLeak(cleanMetric)) cleanMetric = '';

                                if (rawSec) {
                                    let secParts = rawSec.split(/\s*(?:>|›|\|\||\s[-–—]\s)\s*/).filter(Boolean);
                                    segments.push(...secParts);
                                }

                                let colText = '';
                                if (cleanSrc && (cleanSrc.includes(' - ') || cleanSrc.includes(' > ') || cleanSrc.includes(' › '))) {
                                    colText = cleanSrc;
                                } else if (cleanPdf && (cleanPdf.includes(' - ') || cleanPdf.includes(' > ') || cleanPdf.includes(' › '))) {
                                    colText = cleanPdf;
                                } else if (cleanMetric && (cleanMetric.includes(' - ') || cleanMetric.includes(' > ') || cleanMetric.includes(' › '))) {
                                    colText = cleanMetric;
                                } else {
                                    colText = cleanPdf || cleanMetric || cleanSrc || '-';
                                }

                                let colParts = colText.split(/\s*(?:>|›|\|\||\s[-–—]\s)\s*/).map(p => p.trim()).filter(Boolean);
                                if (colParts.length > 0) {
                                    if (segments.length > 0 && segments[segments.length - 1].toLowerCase() === colParts[0].toLowerCase()) {
                                        colParts.shift();
                                    }
                                    segments.push(...colParts);
                                }

                                if (segments.length === 0) {
                                    segments = [stripYear(rawSrc) || rawSrc || 'Metrik'];
                                }
                            }

                            let leaf = segments.pop() || '';
                            if (!leaf || leaf.toLowerCase() === 'tahun') {
                                leaf = (year && year !== '-') ? year : (item.metric || item.src_header || 'Data');
                            }

                            let parentLevels = segments;
                            if (parentLevels.length > 0) {
                                return `<span class="text-secondary">${parentLevels.join(' <i class="bi bi-chevron-right text-muted mx-1" style="font-size:0.75rem;"></i> ')} <i class="bi bi-chevron-right text-muted mx-1" style="font-size:0.75rem;"></i></span><strong class="text-dark">${leaf}</strong>`;
                            } else {
                                return `<strong class="text-dark">${leaf}</strong>`;
                            }
                        }

                        function escAttrLower(val) {
                            return String(val ?? '').toLowerCase().replace(/&/g, '&amp;').replace(/"/g, '&quot;');
                        }

                        // Render Diffs (Default Active)
                        if (res.diffs && res.diffs.length > 0) {
                            res.diffs.forEach(d => {
                                let rawNumDiff = (typeof d.pdf_val === 'number' && typeof d.src_val === 'number')
                                    ? Math.abs(d.pdf_val - d.src_val)
                                    : (typeof d.diff === 'number' && !isNaN(d.diff) && d.pdf_val !== '...' && d.src_val !== '...' ? Math.abs(d.diff) : null);
                                let absDiff = (rawNumDiff !== null && !isNaN(rawNumDiff)) ? formatAngkaDisplay(rawNumDiff) : 'Simbol Berbeda';

                                // 1. Ekstraksi Tahun Presisi
                                let yearText = resolveItemYear(d, res.target_year);

                                // 2. Bangun Kolom & Kolom Tingkat Bersih
                                let colHierarchyHtml = buildColHierarchyHtml(d, res.target_year);
                                let cleanSection = (d.section || '').replace(/^(?:Halaman|Hal\.)\s+[\d\-\(\)\s\w]+/i, '').trim();

                                // 3. Halaman PDF Info
                                let pageInfo = d.pages ? (Array.isArray(d.pages) ? d.pages.join(', ') : d.pages) : (d.page || (res.target_pages ? (Array.isArray(res.target_pages) ? res.target_pages.join(', ') : res.target_pages) : ''));
                                let pageBadge = pageInfo ? `<span class="text-muted small" style="font-size:0.75rem;"><i class="bi bi-book me-1"></i>Hal. ${pageInfo}</span>` : '';

                                html += `
                                    <div class="card mb-3 border border-danger-subtle shadow-xs item-row diff-card" data-type="diff" style="border-left: 4px solid #ef4444 !important;" data-wilayah="${escAttrLower(d.wilayah)}" data-metric="${escAttrLower((d.metric || '') + ' ' + (d.src_header || '') + ' ' + (d.pdf_header || '') + ' ' + (d.kolom_path || '') + ' ' + yearText)}" data-section="${escAttrLower(cleanSection)}">
                                        <div class="card-body p-0">
                                            <!-- 1. FULL WIDTH MODE (Opsi 2: Matrix Coordinates - Lega, Elegan & On-Point) -->
                                            <div class="diff-full-layout">
                                                <div class="row g-0 align-items-stretch">
                                                    <!-- Panel Kiri: Matrix Coordinates -->
                                                    <div class="col-md-5 split-matrix-left d-flex flex-column justify-content-between">
                                                        <div>
                                                            <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-2">
                                                                <span class="fw-bold text-dark small"><i class="bi bi-grid-3x3 me-1 text-primary"></i>Koordinat Sel Tabel:</span>
                                                                ${pageBadge}
                                                            </div>

                                                            <div class="s2-grid">
                                                                <div class="s2-label">Baris:</div>
                                                                <div class="s2-val">
                                                                    <span class="fw-bold text-dark"><i class="bi bi-geo-alt-fill text-primary me-1" style="font-size:0.9rem;"></i>${d.wilayah}</span>
                                                                </div>

                                                                <div class="s2-label">Kolom:</div>
                                                                <div class="s2-val">
                                                                    ${colHierarchyHtml}
                                                                </div>

                                                                <div class="s2-label">Tahun:</div>
                                                                <div class="s2-val">
                                                                    ${yearText !== '-' ? `<span class="fw-bold text-primary"><i class="bi bi-calendar3 me-1" style="font-size:0.85rem;"></i>${yearText}</span>` : `<span class="text-muted">-</span>`}
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="pt-2 border-top border-light-subtle d-flex align-items-center justify-content-between">
                                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-pill small fw-bold">
                                                                <i class="bi bi-exclamation-circle-fill me-1"></i>Selisih: ${absDiff}
                                                            </span>
                                                            ${d.unit ? `<span class="text-muted small" style="font-size:0.72rem;">${d.unit}</span>` : ''}
                                                        </div>
                                                    </div>

                                                    <!-- Panel Kanan: Perbandingan Angka Lega & Tombol Aksi Nyaman -->
                                                    <div class="col-md-7 split-matrix-right d-flex flex-column justify-content-between">
                                                        <div>
                                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                                <span class="small text-muted fw-semibold">Nilai Perbandingan:</span>
                                                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-0-5 rounded-pill small fw-bold">
                                                                    Berbeda
                                                                </span>
                                                            </div>

                                                            <div class="row g-2 align-items-center">
                                                                <!-- PDF Box -->
                                                                <div class="col-5">
                                                                    <div class="p-2-5 rounded-3 bg-white border border-danger shadow-xs text-center h-100">
                                                                        <div class="small text-danger fw-bold text-uppercase mb-1" style="font-size:0.7rem; letter-spacing:0.02em;">
                                                                            <i class="bi bi-file-earmark-pdf-fill me-1"></i>Di Buku PDF
                                                                        </div>
                                                                        <div class="fs-4 fw-black text-danger font-monospace text-truncate">${formatAngkaDisplay(d.pdf_val)}</div>
                                                                    </div>
                                                                </div>

                                                                <!-- Separator -->
                                                                <div class="col-2 text-center">
                                                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-circle p-2 fw-bold" style="width:32px; height:32px; display:inline-flex; align-items:center; justify-content:center;">≠</span>
                                                                </div>

                                                                <!-- DB Box -->
                                                                <div class="col-5">
                                                                    <div class="p-2-5 rounded-3 bg-white border border-success shadow-xs text-center h-100">
                                                                        <div class="small text-success fw-bold text-uppercase mb-1" style="font-size:0.7rem; letter-spacing:0.02em;">
                                                                            <i class="bi bi-database-fill me-1"></i>Di Database
                                                                        </div>
                                                                        <div class="fs-4 fw-black text-success font-monospace text-truncate">${formatAngkaDisplay(d.src_val)}</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="pt-3 mt-3 border-top border-light-subtle">
                                                            ${(ALLOW_PDF_SYNC_TO_DB && res.source_type === 'Tabel Dinamis' && res.id_indikator && d.coord) ? `
                                                                <button type="button" onclick='syncSingleDiffCell(${res.id_indikator}, ${JSON.stringify(d.coord)}, ${JSON.stringify(d.pdf_val)}, this)' class="btn btn-danger w-100 py-2 fw-bold shadow-xs d-flex align-items-center justify-content-center gap-2 rounded-3">
                                                                    <i class="bi bi-magic"></i>
                                                                    <span>Gunakan Angka PDF (${formatAngkaDisplay(d.pdf_val)}) ke Database</span>
                                                                </button>
                                                            ` : `
                                                                <div class="text-muted small text-center py-1">
                                                                    <i class="bi bi-info-circle me-1"></i>Di PDF <strong>${formatAngkaDisplay(d.pdf_val)}</strong> &bull; Di Database <strong>${formatAngkaDisplay(d.src_val)}</strong>
                                                                </div>
                                                            `}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- 2. SPLIT VIEW MODE (Auto-activates when Sandingkan PDF is ON: Stacked, Collision-Free) -->
                                            <div class="diff-split-layout p-3">
                                                <!-- Header: Wilayah + Metric + Selisih -->
                                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2 pb-2 border-bottom border-light">
                                                    <div class="d-flex align-items-center flex-wrap gap-2">
                                                        <span class="badge bg-primary text-white px-2 py-1 fs-6 fw-bold shadow-xs">
                                                            <i class="bi bi-geo-alt-fill me-1"></i>${d.wilayah}
                                                        </span>
                                                        <span class="text-secondary fw-semibold small">${colHierarchyHtml}</span>
                                                        ${yearText !== '-' && !colHierarchyHtml.includes(yearText) ? `<span class="badge bg-light text-primary border fw-bold">${yearText}</span>` : ''}
                                                    </div>
                                                    <span class="badge bg-danger text-white px-3 py-1 rounded-pill fw-bold shadow-xs">
                                                        <i class="bi bi-exclamation-octagon-fill me-1"></i> Selisih: ${absDiff}
                                                    </span>
                                                </div>

                                                <!-- Numbers Comparison: Full Width Grid -->
                                                <div class="row g-2 align-items-stretch mb-2">
                                                    <div class="col-sm-5 col-12">
                                                        <div class="p-2 rounded-3 bg-white border border-danger shadow-xs text-center h-100 d-flex flex-column justify-content-center">
                                                            <div class="small text-danger fw-bold mb-1 text-uppercase" style="font-size:0.72rem; letter-spacing:0.02em;">
                                                                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Di Buku PDF
                                                            </div>
                                                            <div class="fs-4 fw-black text-danger font-monospace text-break">
                                                                ${formatAngkaDisplay(d.pdf_val)}
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-2 col-12 d-flex align-items-center justify-content-center py-1">
                                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle fw-bold fs-6 rounded-circle p-2 shadow-xs" style="width:34px; height:34px; display:inline-flex; align-items:center; justify-content:center;">≠</span>
                                                    </div>
                                                    <div class="col-sm-5 col-12">
                                                        <div class="p-2 rounded-3 bg-white border border-success shadow-xs text-center h-100 d-flex flex-column justify-content-center">
                                                            <div class="small text-success fw-bold mb-1 text-uppercase" style="font-size:0.72rem; letter-spacing:0.02em;">
                                                                <i class="bi bi-database-fill me-1"></i> Di Database Sumber
                                                            </div>
                                                            <div class="fs-4 fw-black text-success font-monospace text-break">
                                                                ${formatAngkaDisplay(d.src_val)}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Action & Explanation Footer -->
                                                <div class="p-2-5 rounded-3 bg-danger-subtle bg-opacity-50 border border-danger-subtle text-danger d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                    <div class="small" style="line-height:1.35;">
                                                        <i class="bi bi-info-circle-fill me-1"></i>
                                                        Di cetakan PDF tertulis <strong class="font-monospace">${formatAngkaDisplay(d.pdf_val)}</strong>, tetapi di database tertulis <strong class="font-monospace">${formatAngkaDisplay(d.src_val)}</strong>.
                                                    </div>
                                                    ${(ALLOW_PDF_SYNC_TO_DB && res.source_type === 'Tabel Dinamis' && res.id_indikator && d.coord) ? `
                                                        <button type="button" onclick='syncSingleDiffCell(${res.id_indikator}, ${JSON.stringify(d.coord)}, ${JSON.stringify(d.pdf_val)}, this)' class="btn btn-sm btn-danger text-white fw-bold rounded-pill px-3 py-1 shadow-xs flex-shrink-0">
                                                            <i class="bi bi-magic me-1"></i> Gunakan Angka PDF (${formatAngkaDisplay(d.pdf_val)})
                                                        </button>
                                                    ` : ''}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                `;
                            });
                        }

                        // Render Matches (Hidden by default if diffs > 0) - Seragam Matrix Coordinates
                        if (res.matches && res.matches.length > 0) {
                            let defaultDisplay = totalDiffs > 0 ? 'display: none;' : '';
                            res.matches.forEach(m => {
                                let colHierarchyHtml = buildColHierarchyHtml(m, res.target_year);
                                let yearText = resolveItemYear(m, res.target_year);
                                let cleanSection = (m.section || '').replace(/^(?:Halaman|Hal\.)\s+[\d\-\(\)\s\w]+/i, '').trim();
                                let isTol = Boolean(m.is_tolerance_match);
                                let isApiSym = Boolean(m.is_symbol_equiv || m.is_api_symbol_equiv);
                                let matchBadgeLabel = isTol
                                    ? 'Cocok (Toleransi ' + (m.tolerance_diff > 0 ? '+' : '') + m.tolerance_diff + ')'
                                    : (isApiSym ? 'Cocok (Simbol ... ≡ 0)' : 'Sama Persis (Cocok)');
                                let matchShortBadge = isTol ? 'Toleransi' : (isApiSym ? 'Simbol ≡ 0' : 'Cocok');
                                let accentHex = isTol ? '#0ea5e9' : '#10b981';
                                let borderSubtle = isTol ? 'border-info-subtle' : 'border-success-subtle';
                                let pillCls = isTol ? 'bg-info-subtle text-info-emphasis border-info-subtle' : 'bg-success-subtle text-success border-success-subtle';
                                let splitBadgeCls = isTol ? 'bg-info text-white' : 'bg-success text-white';
                                let boxBorderCls = isTol ? 'border-info' : 'border-success';
                                let valTextCls = isTol ? 'text-info-emphasis' : 'text-success';
                                let opSym = (isTol || isApiSym) ? '≈' : '=';
                                let pdfValDisp = formatAngkaDisplay(m.pdf_val !== undefined ? m.pdf_val : m.val);
                                let srcValDisp = formatAngkaDisplay(m.src_val !== undefined ? m.src_val : m.val);
                                let pageInfo = m.pages ? (Array.isArray(m.pages) ? m.pages.join(', ') : m.pages) : (m.page || (res.target_pages ? (Array.isArray(res.target_pages) ? res.target_pages.join(', ') : res.target_pages) : ''));
                                let pageBadge = pageInfo ? `<span class="text-muted small" style="font-size:0.75rem;"><i class="bi bi-book me-1"></i>Hal. ${pageInfo}</span>` : '';

                                html += `
                                    <div class="card mb-3 border ${borderSubtle} shadow-xs item-row match-card" data-type="match" style="${defaultDisplay} border-left: 4px solid ${accentHex} !important;" data-wilayah="${escAttrLower(m.wilayah)}" data-metric="${escAttrLower((m.metric || '') + ' ' + (m.src_header || '') + ' ' + (m.pdf_header || '') + ' ' + (m.kolom_path || '') + ' ' + yearText)}" data-section="${escAttrLower(cleanSection)}">
                                        <div class="card-body p-0">
                                            <!-- 1. FULL WIDTH MODE (Matrix Coordinates - Seragam dengan Beda Nilai) -->
                                            <div class="diff-full-layout">
                                                <div class="row g-0 align-items-stretch">
                                                    <!-- Panel Kiri: Matrix Coordinates -->
                                                    <div class="col-md-5 split-matrix-left d-flex flex-column justify-content-between">
                                                        <div>
                                                            <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-2">
                                                                <span class="fw-bold text-dark small"><i class="bi bi-grid-3x3 me-1 text-primary"></i>Koordinat Sel Tabel:</span>
                                                                ${pageBadge}
                                                            </div>

                                                            <div class="s2-grid">
                                                                <div class="s2-label">Baris:</div>
                                                                <div class="s2-val">
                                                                    <span class="fw-bold text-dark"><i class="bi bi-geo-alt-fill text-primary me-1" style="font-size:0.9rem;"></i>${m.wilayah}</span>
                                                                </div>

                                                                <div class="s2-label">Kolom:</div>
                                                                <div class="s2-val">
                                                                    ${colHierarchyHtml}
                                                                </div>

                                                                <div class="s2-label">Tahun:</div>
                                                                <div class="s2-val">
                                                                    ${yearText !== '-' ? `<span class="fw-bold text-primary"><i class="bi bi-calendar3 me-1" style="font-size:0.85rem;"></i>${yearText}</span>` : `<span class="text-muted">-</span>`}
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="pt-2 border-top border-light-subtle d-flex align-items-center justify-content-between">
                                                            <span class="badge ${pillCls} border px-2 py-1 rounded-pill small fw-bold">
                                                                <i class="bi ${isTol ? 'bi-sliders' : 'bi-check-circle-fill'} me-1"></i>${matchBadgeLabel}
                                                            </span>
                                                            ${m.unit ? `<span class="text-muted small" style="font-size:0.72rem;">${m.unit}</span>` : ''}
                                                        </div>
                                                    </div>

                                                    <!-- Panel Kanan: Perbandingan Angka Lega -->
                                                    <div class="col-md-7 split-matrix-right d-flex flex-column justify-content-between">
                                                        <div>
                                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                                <span class="small text-muted fw-semibold">Nilai Perbandingan:</span>
                                                                <span class="badge ${pillCls} border px-2 py-0-5 rounded-pill small fw-bold">
                                                                    ${matchShortBadge}
                                                                </span>
                                                            </div>

                                                            <div class="row g-2 align-items-center">
                                                                <!-- PDF Box -->
                                                                <div class="col-5">
                                                                    <div class="p-2-5 rounded-3 bg-white border ${boxBorderCls} shadow-xs text-center h-100">
                                                                        <div class="small ${valTextCls} fw-bold text-uppercase mb-1" style="font-size:0.7rem; letter-spacing:0.02em;">
                                                                            <i class="bi bi-file-earmark-pdf-fill me-1"></i>Di Buku PDF
                                                                        </div>
                                                                        <div class="fs-4 fw-black ${valTextCls} font-monospace text-truncate">${pdfValDisp}</div>
                                                                    </div>
                                                                </div>

                                                                <!-- Separator -->
                                                                <div class="col-2 text-center">
                                                                    <span class="badge ${pillCls} border rounded-circle p-2 fw-bold" style="width:32px; height:32px; display:inline-flex; align-items:center; justify-content:center;">${opSym}</span>
                                                                </div>

                                                                <!-- DB Box -->
                                                                <div class="col-5">
                                                                    <div class="p-2-5 rounded-3 bg-white border ${boxBorderCls} shadow-xs text-center h-100">
                                                                        <div class="small ${valTextCls} fw-bold text-uppercase mb-1" style="font-size:0.7rem; letter-spacing:0.02em;">
                                                                            <i class="bi bi-database-fill me-1"></i>Di Database
                                                                        </div>
                                                                        <div class="fs-4 fw-black ${valTextCls} font-monospace text-truncate">${srcValDisp}</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="pt-3 mt-3 border-top border-light-subtle">
                                                            <div class="text-muted small text-center py-1">
                                                                <i class="bi ${isTol ? 'bi-sliders' : 'bi-check-circle-fill'} ${valTextCls} me-1"></i>Di PDF <strong>${pdfValDisp}</strong> &bull; Di Database <strong>${srcValDisp}</strong> (${matchBadgeLabel})
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- 2. SPLIT VIEW MODE (Auto-activates when Sandingkan PDF is ON) -->
                                            <div class="diff-split-layout p-3">
                                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2 pb-2 border-bottom border-light">
                                                    <div class="d-flex align-items-center flex-wrap gap-2">
                                                        <span class="badge bg-primary text-white px-2 py-1 fs-6 fw-bold shadow-xs">
                                                            <i class="bi bi-geo-alt-fill me-1"></i>${m.wilayah}
                                                        </span>
                                                        <span class="text-secondary fw-semibold small">${colHierarchyHtml}</span>
                                                        ${yearText !== '-' && !colHierarchyHtml.includes(yearText) ? `<span class="badge bg-light text-primary border fw-bold">${yearText}</span>` : ''}
                                                    </div>
                                                    <span class="badge ${splitBadgeCls} px-3 py-1 rounded-pill fw-bold shadow-xs">
                                                        <i class="bi ${isTol ? 'bi-sliders' : 'bi-check-circle-fill'} me-1"></i>${matchBadgeLabel}
                                                    </span>
                                                </div>

                                                <div class="row g-2 align-items-stretch mb-2">
                                                    <div class="col-sm-5 col-12">
                                                        <div class="p-2 rounded-3 bg-white border ${boxBorderCls} shadow-xs text-center h-100 d-flex flex-column justify-content-center">
                                                            <div class="small ${valTextCls} fw-bold mb-1 text-uppercase" style="font-size:0.72rem; letter-spacing:0.02em;">
                                                                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Di Buku PDF
                                                            </div>
                                                            <div class="fs-4 fw-black ${valTextCls} font-monospace text-break">${pdfValDisp}</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-2 col-12 d-flex align-items-center justify-content-center py-1">
                                                        <span class="badge ${pillCls} border fw-bold fs-6 rounded-circle p-2 shadow-xs" style="width:34px; height:34px; display:inline-flex; align-items:center; justify-content:center;">${opSym}</span>
                                                    </div>
                                                    <div class="col-sm-5 col-12">
                                                        <div class="p-2 rounded-3 bg-white border ${boxBorderCls} shadow-xs text-center h-100 d-flex flex-column justify-content-center">
                                                            <div class="small ${valTextCls} fw-bold mb-1 text-uppercase" style="font-size:0.72rem; letter-spacing:0.02em;">
                                                                <i class="bi bi-database-fill me-1"></i> Di Database Sumber
                                                            </div>
                                                            <div class="fs-4 fw-black ${valTextCls} font-monospace text-break">${srcValDisp}</div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="p-2-5 rounded-3 ${pillCls} bg-opacity-50 border small" style="line-height:1.35;">
                                                    <i class="bi ${isTol ? 'bi-sliders' : 'bi-check-circle-fill'} me-1"></i>
                                                    Nilai di buku PDF (<strong class="font-monospace">${pdfValDisp}</strong>) sesuai dengan database sumber (<strong class="font-monospace">${srcValDisp}</strong>).
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                `;
                            });
                        }

                        // Render PDF Only (Hidden by default) - Seragam Matrix Coordinates
                        if (res.pdf_only && res.pdf_only.length > 0) {
                            res.pdf_only.forEach(p => {
                                let colHierarchyHtml = buildColHierarchyHtml(p, res.target_year);
                                let yearText = resolveItemYear(p, res.target_year);
                                let cleanSection = (p.section || '').replace(/^(?:Halaman|Hal\.)\s+[\d\-\(\)\s\w]+/i, '').trim();

                                let valList = ((p.values && p.values.length > 0) ? p.values : [p.val !== undefined ? p.val : 0]);
                                let pdfValDisp = valList.map(v => formatAngkaDisplay(v)).join(' | ');
                                let pageInfo = p.pages ? (Array.isArray(p.pages) ? p.pages.join(', ') : p.pages) : (p.page || (res.target_pages ? (Array.isArray(res.target_pages) ? res.target_pages.join(', ') : res.target_pages) : ''));
                                let pageBadge = pageInfo ? `<span class="text-muted small" style="font-size:0.75rem;"><i class="bi bi-book me-1"></i>Hal. ${pageInfo}</span>` : '';

                                html += `
                                    <div class="card mb-3 border border-warning-subtle shadow-xs item-row pdfonly-card" data-type="pdf_only" style="display: none; border-left: 4px solid #f59e0b !important;" data-wilayah="${escAttrLower(p.wilayah)}" data-metric="${escAttrLower((p.metric || '') + ' ' + (p.pdf_header || '') + ' ' + (p.kolom_path || '') + ' ' + yearText)}" data-section="${escAttrLower(cleanSection)}">
                                        <div class="card-body p-0">
                                            <!-- 1. FULL WIDTH MODE (Matrix Coordinates - Seragam dengan Beda Nilai) -->
                                            <div class="diff-full-layout">
                                                <div class="row g-0 align-items-stretch">
                                                    <!-- Panel Kiri: Matrix Coordinates -->
                                                    <div class="col-md-5 split-matrix-left d-flex flex-column justify-content-between">
                                                        <div>
                                                            <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-2">
                                                                <span class="fw-bold text-dark small"><i class="bi bi-grid-3x3 me-1 text-primary"></i>Koordinat Sel Tabel:</span>
                                                                ${pageBadge}
                                                            </div>

                                                            <div class="s2-grid">
                                                                <div class="s2-label">Baris:</div>
                                                                <div class="s2-val">
                                                                    <span class="fw-bold text-dark"><i class="bi bi-geo-alt-fill text-primary me-1" style="font-size:0.9rem;"></i>${p.wilayah}</span>
                                                                </div>

                                                                <div class="s2-label">Kolom:</div>
                                                                <div class="s2-val">
                                                                    ${colHierarchyHtml}
                                                                </div>

                                                                <div class="s2-label">Tahun:</div>
                                                                <div class="s2-val">
                                                                    ${yearText !== '-' ? `<span class="fw-bold text-primary"><i class="bi bi-calendar3 me-1" style="font-size:0.85rem;"></i>${yearText}</span>` : `<span class="text-muted">-</span>`}
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="pt-2 border-top border-light-subtle d-flex align-items-center justify-content-between">
                                                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1 rounded-pill small fw-bold">
                                                                <i class="bi bi-journal-bookmark me-1"></i>Cuma Ada di Cetakan PDF
                                                            </span>
                                                            ${p.unit ? `<span class="text-muted small" style="font-size:0.72rem;">${p.unit}</span>` : ''}
                                                        </div>
                                                    </div>

                                                    <!-- Panel Kanan: Perbandingan Nilai PDF vs Sumber -->
                                                    <div class="col-md-7 split-matrix-right d-flex flex-column justify-content-between">
                                                        <div>
                                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                                <span class="small text-muted fw-semibold">Nilai Perbandingan:</span>
                                                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-0-5 rounded-pill small fw-bold">
                                                                    Ekstra PDF
                                                                </span>
                                                            </div>

                                                            <div class="row g-2 align-items-center">
                                                                <!-- PDF Box -->
                                                                <div class="col-5">
                                                                    <div class="p-2-5 rounded-3 bg-white border border-warning shadow-xs text-center h-100">
                                                                        <div class="small text-warning-emphasis fw-bold text-uppercase mb-1" style="font-size:0.7rem; letter-spacing:0.02em;">
                                                                            <i class="bi bi-file-earmark-pdf-fill me-1"></i>Di Buku PDF
                                                                        </div>
                                                                        <div class="fs-4 fw-black text-dark font-monospace text-truncate" title="${escAttrLower(pdfValDisp)}">${pdfValDisp}</div>
                                                                    </div>
                                                                </div>

                                                                <!-- Separator -->
                                                                <div class="col-2 text-center">
                                                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-circle p-2 fw-bold" style="width:32px; height:32px; display:inline-flex; align-items:center; justify-content:center;">—</span>
                                                                </div>

                                                                <!-- DB Box (Not available) -->
                                                                <div class="col-5">
                                                                    <div class="p-2-5 rounded-3 bg-light border border-secondary-subtle text-center h-100">
                                                                        <div class="small text-secondary fw-bold text-uppercase mb-1" style="font-size:0.7rem; letter-spacing:0.02em;">
                                                                            <i class="bi bi-database me-1"></i>Di Database
                                                                        </div>
                                                                        <div class="fs-5 fw-bold text-muted font-monospace text-truncate">Tidak Ada</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="pt-3 mt-3 border-top border-light-subtle">
                                                            <div class="text-muted small text-center py-1">
                                                                <i class="bi bi-info-circle me-1"></i>${p.note ? p.note : `Kolom/baris ini hanya tercatat di buku PDF (<strong>${pdfValDisp}</strong>) dan tidak tersedia di sumber database.`}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- 2. SPLIT VIEW MODE (Auto-activates when Sandingkan PDF is ON) -->
                                            <div class="diff-split-layout p-3">
                                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2 pb-2 border-bottom border-light">
                                                    <div class="d-flex align-items-center flex-wrap gap-2">
                                                        <span class="badge bg-primary text-white px-2 py-1 fs-6 fw-bold shadow-xs">
                                                            <i class="bi bi-geo-alt-fill me-1"></i>${p.wilayah}
                                                        </span>
                                                        <span class="text-secondary fw-semibold small">${colHierarchyHtml}</span>
                                                        ${yearText !== '-' && !colHierarchyHtml.includes(yearText) ? `<span class="badge bg-light text-primary border fw-bold">${yearText}</span>` : ''}
                                                    </div>
                                                    <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold shadow-xs">
                                                        <i class="bi bi-journal-bookmark me-1"></i>Cuma di PDF
                                                    </span>
                                                </div>

                                                <div class="row g-2 align-items-stretch mb-2">
                                                    <div class="col-sm-5 col-12">
                                                        <div class="p-2 rounded-3 bg-white border border-warning shadow-xs text-center h-100 d-flex flex-column justify-content-center">
                                                            <div class="small text-warning-emphasis fw-bold mb-1 text-uppercase" style="font-size:0.72rem; letter-spacing:0.02em;">
                                                                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Di Buku PDF
                                                            </div>
                                                            <div class="fs-4 fw-black text-dark font-monospace text-break">${pdfValDisp}</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-2 col-12 d-flex align-items-center justify-content-center py-1">
                                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle fw-bold fs-6 rounded-circle p-2 shadow-xs" style="width:34px; height:34px; display:inline-flex; align-items:center; justify-content:center;">—</span>
                                                    </div>
                                                    <div class="col-sm-5 col-12">
                                                        <div class="p-2 rounded-3 bg-light border border-secondary-subtle text-center h-100 d-flex flex-column justify-content-center">
                                                            <div class="small text-secondary fw-bold mb-1 text-uppercase" style="font-size:0.72rem; letter-spacing:0.02em;">
                                                                <i class="bi bi-database me-1"></i> Di Database Sumber
                                                            </div>
                                                            <div class="fs-5 fw-bold text-muted font-monospace">Tidak Ada</div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="p-2-5 rounded-3 bg-warning-subtle bg-opacity-50 border border-warning-subtle text-warning-emphasis small" style="line-height:1.35;">
                                                    <i class="bi bi-info-circle-fill me-1"></i>
                                                    ${p.note ? p.note : `Nilai <strong class="font-monospace">${pdfValDisp}</strong> hanya tercatat di buku PDF dan tidak tersedia di database sumber.`}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                `;
                            });
                        }

                        // Empty State for search
                        html += `
                            <div id="noResultsMessage" class="d-none text-center py-5">
                                <i class="bi bi-search text-muted d-block mb-2" style="font-size: 2.5rem;"></i>
                                <h6 class="text-muted fw-bold">Tidak ada data yang cocok dengan pencarian / filter ini.</h6>
                            </div>
                        `;

                        html += `</div></div></div>`; // Close comparisonList, auditMainPane, modalSplitWrapper
                    window.currentDiffFilter = totalDiffs > 0 ? 'diff' : (totalMatches > 0 ? 'match' : (totalPdfOnly > 0 ? 'pdf_only' : 'all'));
                    $('#diffContent').html(html);
                    applyDiffFilters();
                } else {
                    let msg = res.message || 'Terjadi kesalahan saat memproses data';
                    let isYearUnavailable = Boolean(res.is_year_unavailable || res.error_kind === 'year_unavailable');
                    let isApiEmpty = isYearUnavailable || msg.toLowerCase().includes('tidak ada data dalam api') || msg.toLowerCase().includes('belum diisi') || res.is_api_empty;
                    
                    let status = isYearUnavailable ? 'api_year_mismatch' : (isApiEmpty ? 'api_empty' : 'diff');
                    window.batchStatusMap[nomor_tabel] = {
                        status: status,
                        diff_count: (isYearUnavailable || isApiEmpty) ? 0 : '!',
                        match_count: 0,
                        message: msg
                    };
                    let foundItem = window.currentMatchedTables ? window.currentMatchedTables.find(t => t.nomor_tabel === nomor_tabel) : null;
                    if (foundItem) {
                        renderRowBadge(foundItem, window.batchStatusMap[nomor_tabel]);
                        updateBatchCounters();
                    }
                    if (currentPdfPath) {
                        $.post("<?= base_url('admin/save_batch_status') ?>", {
                            pdf_path: currentPdfPath,
                            batch_data: JSON.stringify(window.batchStatusMap)
                        });
                    }
                    
                    if (isApiEmpty) {
                        window.lastVerifyResult = res;
                        let firstPage = (res.pages && res.pages.length > 0) ? res.pages[0] : 1;
                        let pagesLabel = (res.pages && res.pages.length > 0) ? `Hal. ${res.pages.join(', ')}` : '';
                        let autofillBox = '';

                        if (ALLOW_PDF_SYNC_TO_DB && res.can_autofill && res.autofill_cells && res.autofill_cells.length > 0 && res.id_indikator) {
                            let sampleRows = res.autofill_cells.slice(0, 12).map(c => `
                                <tr>
                                    <td class="fw-semibold text-dark">${c.wilayah || '-'}</td>
                                    <td class="text-secondary">${c.metric || '-'}</td>
                                    <td class="text-end fw-bold font-monospace text-success">${c.nilai}</td>
                                </tr>
                            `).join('');
                            autofillBox = `
                                <div class="card border-success bg-success-subtle bg-opacity-25 text-start mx-auto mt-4 shadow-sm" style="max-width: 780px;">
                                    <div class="card-body p-4">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                            <div>
                                                <span class="badge bg-success text-white rounded-pill px-3 py-1 fw-bold mb-1"><i class="bi bi-stars me-1"></i>AI Auto-Fill Tersedia</span>
                                                <h6 class="fw-bold text-dark mb-0">Ditemukan <strong>${res.autofill_count} sel angka</strong> di buku PDF (${pagesLabel}) yang cocok dengan struktur Tabel Dinamis ini!</h6>
                                            </div>
                                            <div class="d-flex gap-2">
                                                ${res.pages && res.pages.length > 0 ? `
                                                    <button type="button" onclick="togglePdfSplitView()" class="btn btn-sm btn-outline-primary fw-bold rounded-pill px-3 btn-toggle-split-pdf">
                                                        <i class="bi bi-layout-split me-1"></i> Lihat PDF (${pagesLabel})
                                                    </button>
                                                ` : ''}
                                                <button type="button" id="btnAutofillFromPdf" onclick="syncAutofillFromPdf()" class="btn btn-sm btn-success fw-bold rounded-pill px-4 py-2 shadow-sm">
                                                    <i class="bi bi-cloud-download-fill me-1"></i> Isi Otomatis ke Tabel Dinamis (${res.autofill_count} Sel)
                                                </button>
                                            </div>
                                        </div>
                                        <div class="table-responsive bg-white rounded-3 border" style="max-height: 220px;">
                                            <table class="table table-sm table-hover mb-0 small">
                                                <thead class="table-light sticky-top">
                                                    <tr>
                                                        <th>Baris / Wilayah</th>
                                                        <th>Kolom / Karakteristik</th>
                                                        <th class="text-end">Nilai di PDF</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    ${sampleRows}
                                                    ${res.autofill_cells.length > 12 ? `<tr><td colspan="3" class="text-center text-muted py-2">... dan ${res.autofill_cells.length - 12} sel angka lainnya siap disimpan</td></tr>` : ''}
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            `;
                        } else if (res.id_db && res.source_type === 'Tabel Dinamis') {
                            let diagMsg = (res.pages && res.pages.length > 0)
                                ? `<div class="alert alert-warning bg-warning-subtle border-warning-subtle text-warning-emphasis small py-2 px-3 mx-auto mb-3 rounded-3" style="max-width: 560px;"><i class="bi bi-info-circle-fill me-1"></i> Tabel ditemukan di <strong>${pagesLabel}</strong>, namun format baris/kolom pada cetakan PDF belum cocok secara otomatis dengan struktur Tabel Dinamis ini. Silakan periksa konfigurasi atau isi manual.</div>`
                                : `<div class="alert alert-secondary bg-light border text-secondary small py-2 px-3 mx-auto mb-3 rounded-3" style="max-width: 560px;"><i class="bi bi-info-circle-fill me-1"></i> Halaman untuk tabel ini tidak ditemukan pada cetakan buku PDF tahun ini, sehingga pengisian otomatis tidak tersedia. Silakan isi data secara manual.</div>`;
                            autofillBox = `
                                ${diagMsg}
                                <div class="mt-3 d-flex justify-content-center gap-2">
                                    ${res.pages && res.pages.length > 0 ? `
                                        <button type="button" onclick="togglePdfSplitView()" class="btn btn-sm btn-outline-primary fw-bold rounded-pill px-3 btn-toggle-split-pdf">
                                            <i class="bi bi-layout-split me-1"></i> Lihat PDF Asli (${pagesLabel})
                                        </button>
                                    ` : ''}
                                    <a href="<?= base_url('admin/view_tabel_dinamis') ?>/${res.id_db}" target="_blank" class="btn btn-sm btn-primary fw-bold rounded-pill px-3">
                                        <i class="bi bi-pencil-square me-1"></i> Buka Input Tabel Dinamis
                                    </a>
                                    <a href="<?= base_url('admin/generator_tabel') ?>/${res.id_db}" target="_blank" class="btn btn-sm btn-outline-secondary fw-bold rounded-pill px-3">
                                        <i class="bi bi-sliders2-vertical me-1"></i> Cek Konfigurasi Baris/Kolom
                                    </a>
                                </div>
                            `;
                        }

                        $('#diffContent').html(`
                            <div class="row g-3" id="modalSplitWrapper">
${getPdfSplitPaneHtml(pagesLabel)}
                                <div class="col-lg-12" id="auditMainPane">
                                    <div class="text-center py-4">
                                        <div class="d-inline-flex align-items-center justify-content-center ${isYearUnavailable ? 'bg-info-subtle text-info-emphasis' : 'bg-warning-subtle text-warning'} rounded-circle mb-3 shadow-xs" style="width: 68px; height: 68px;">
                                            <i class="bi ${isYearUnavailable ? 'bi-calendar-x' : 'bi-database-slash'}" style="font-size: 2rem;"></i>
                                        </div>
                                        <h5 class="fw-bold text-dark mb-1">${isYearUnavailable ? `Tahun Target Belum Tersedia (${res.source_type || 'API Satudata'})` : `Data Kosong (${res.source_type || 'Database'})`}</h5>
                                        <p class="text-muted small mx-auto mb-2" style="max-width: 520px;">
                                            ${res.message || 'Sumber database belum memuat nilai untuk tabel ini.'}
                                        </p>
                                        ${autofillBox}
                                    </div>
                                </div>
                            </div>
                        `);
                    } else {
                        $('#diffContent').html(`
                            <div class="alert alert-danger d-flex align-items-center p-3 rounded-3 shadow-xs">
                                <i class="bi bi-x-circle-fill fs-4 me-3"></i>
                                <div>
                                    <div class="fw-bold">${res.message}</div>
                                    ${res.detail ? `<div class="small mt-1 text-danger-emphasis">${res.detail}</div>` : ''}
                                </div>
                            </div>
                        `);
                    }
                }
            },
            error: function(xhr, status, error) {
                $('#diffContent').html(`<div class="alert alert-danger d-flex align-items-center"><i class="bi bi-bug-fill fs-4 me-3"></i> Terjadi kesalahan internal server: ${error}</div>`);
            }
        });
    }

    // Auto-load master data if already available on server
    $(document).ready(function() {
        if (hasMasterInitial && window.currentMatchedTables && window.currentMatchedTables.length > 0) {
            $('#badgeStatus').removeClass('bg-secondary bg-primary').addClass('bg-success text-white').text('SIAP DIVALIDASI');
            $('#loaderArea').hide();
            $('#resultArea').show();

            $('#countMatched').text(window.currentMatchedTables.length);

            let missingList = <?= json_encode($master_data['missing_in_pdf'] ?? []) ?>;
            let unregList = <?= json_encode($master_data['unregistered_in_db'] ?? []) ?>;

            $('#countMissing').text(missingList.length);
            if (missingList.length === 0) {
                $('#listMissing').html('<li class="list-group-item text-muted text-center py-4">Semua tabel dari database ditemukan di PDF!</li>');
            } else {
                $('#listMissing').empty();
                missingList.forEach(item => {
                    $('#listMissing').append(`
                        <li class="list-group-item missing py-3">
                            <span class="badge bg-warning text-dark mb-1">Tabel ${item.nomor_tabel}</span>
                            <h6 class="mb-1 fw-bold text-dark" style="font-size: 0.9rem;">${item.judul_db}</h6>
                            <p class="mb-0 text-muted small"><i class="bi bi-info-circle me-1"></i> ${item.reason}</p>
                        </li>`);
                });
            }

            renderUnregList(unregList || []);

            renderAllMatchedRows();
            updateBatchCounters();

            const urlParams = new URLSearchParams(window.location.search);
            const urlSource = (urlParams.get('source') || '').toLowerCase();
            if (urlSource === 'api' || urlSource === 'dinamis' || urlSource === 'all') {
                const tabMap = { all: '#tabSourceAll', dinamis: '#tabSourceDinamis', api: '#tabSourceApi' };
                filterMatchedSource(urlSource, $(tabMap[urlSource])[0]);
            } else {
                checkRekapAvailability();
            }
            if (urlParams.get('trigger_export') === '1') {
                triggerGenerateRekapModal(true);
            }

            if (isBatchRunningInitial) {
                window.isBatchRunning = true;
                $('#btnBatchVerify').prop('disabled', true).addClass('opacity-50');
                $('#btnStopBatch').removeClass('d-none');
                $('#batchProgressBox').removeClass('d-none');
                pollBatchProgress();
            }
        }
    });


    // =========================================================================
    // MODAL AUTO-LAYOUT API SATUDATA (CEK MANUAL & AUTO-CONFIG DARI PDF)
    // =========================================================================
    let currentAutoLayoutData = null;

    function openAutoLayoutModal(nomor_tabel, id_db) {
        if (!ALLOW_PDF_SYNC_TO_DB) return;
        let modalEl = document.getElementById('modalAutoLayoutApi');
        let modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);

        $('#autoLayoutTableNum').text('Tabel ' + nomor_tabel);
        $('#autoLayoutTableTitle').text('Memuat Konfigurasi...');
        $('#autoLayoutTableSubtitle').text('Sedang memindai struktur API dari Satu Data Jawa Tengah...');
        $('#btnSaveAutoLayout').prop('disabled', true);
        $('#btnPreviewAutoLayout').prop('disabled', true);

        $('#autoLayoutModalBody').html(`
            <div class="text-center py-5">
                <div class="spinner-border text-primary mb-3" style="width:2.5rem; height:2.5rem;" role="status"></div>
                <h6 class="text-dark fw-bold mb-1">Menganalisa Struktur API Tabel ${nomor_tabel}...</h6>
                <p class="text-muted small">Menghubungi server Satu Data Jateng dan merakit layout standar cetakan PDF.</p>
            </div>
        `);

        modal.show();

        $.ajax({
            url: "<?= base_url('admin/get_auto_layout_config') ?>",
            type: "POST",
            data: {
                nomor_tabel: nomor_tabel,
                id_db: id_db || 0,
                ta: activeYear
            },
            dataType: "json",
            success: function(res) {
                if (res.status === 'success') {
                    currentAutoLayoutData = res;
                    $('#autoLayoutTableTitle').text(res.judul_tabel);
                    $('#autoLayoutTableSubtitle').html(`Total <strong>${res.total_api_rows} baris data</strong> ditemukan di API. Kolom metadata otomatis disembunyikan dan kolom wilayah/metrik siap ditata.`);
                    let isPivot = res.config && res.config.pivot && res.config.pivot.enabled;
                    $('#autoLayoutTypeBadge').text(isPivot ? 'Format Pivot Waktu' : 'Format Wilayah (35 Kab/Kota)');
                    $('#btnSaveAutoLayout').prop('disabled', false);
                    $('#btnPreviewAutoLayout').prop('disabled', false);
                    renderAutoLayoutForm(res);
                } else if (res.status === 'empty') {
                    $('#autoLayoutTableTitle').text(res.judul_tabel || ('Tabel ' + nomor_tabel));
                    $('#autoLayoutTableSubtitle').text('Status API: Data Kosong');
                    $('#autoLayoutTypeBadge').text('API Kosong');
                    $('#btnSaveAutoLayout').prop('disabled', true);
                    $('#btnPreviewAutoLayout').prop('disabled', true);
                    $('#autoLayoutModalBody').html(`
                        <div class="text-center py-4">
                            <div class="d-inline-flex align-items-center justify-content-center bg-warning-subtle text-warning rounded-circle mb-3 shadow-xs" style="width: 64px; height: 64px;">
                                <i class="bi bi-database-slash" style="font-size: 2rem;"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-1">Data Kosong dari Server API</h5>
                            <p class="text-muted small mx-auto mb-3" style="max-width: 480px;">
                                ${res.message || 'API Satu Data mengembalikan 0 baris data dari dinas terkait. Konfigurasi belum dapat dirakit karena kolom dan datanya belum tersedia di server provinsi.'}
                            </p>
                            <a href="<?= base_url('admin/view_portal_tabel') ?>?id=${res.id_api || ''}&table_id=${res.id_db || ''}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                <i class="bi bi-box-arrow-up-right me-1"></i> Buka Endpoint Portal
                            </a>
                        </div>
                    `);
                } else {
                    alert("Gagal memuat layout: " + (res.message || 'Terjadi kesalahan'));
                    modal.hide();
                }
            },
            error: function() {
                alert("Gagal menghubungi server saat mengambil konfigurasi otomatis.");
                modal.hide();
            }
        });
    }

    function renderAutoLayoutForm(res) {
        let cols = res.config.columns || [];
        let rowsHtml = '';
        cols.forEach(c => {
            let isHide = !c.visible;
            rowsHtml += `
                <tr class="align-middle ${isHide ? 'opacity-75 bg-light' : ''}" id="col_row_${c.key}">
                    <td class="text-center" style="width: 45px;">
                        <input type="checkbox" class="form-check-input col-vis-toggle" data-key="${c.key}" ${c.visible ? 'checked' : ''} onchange="toggleColVis('${c.key}', this)">
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-1 mb-1">
                            <span class="font-monospace text-primary fw-bold" style="font-size: 0.75rem;">${c.key}</span>
                            ${isHide ? '<span class="badge bg-secondary-subtle text-secondary py-0 px-1 font-monospace" style="font-size:0.62rem;">Hidden</span>' : ''}
                        </div>
                        <input type="text" class="form-control form-control-sm py-1 px-2 col-label-input shadow-none mb-1" data-key="${c.key}" value="${escapeHtml(c.label_id || c.key)}" placeholder="Label ID (Gunakan || utk bertingkat)" style="font-size: 0.78rem;" oninput="refreshAutoLayoutPreview()">
                        <input type="text" class="form-control form-control-sm py-1 px-2 col-label-en-input shadow-none" data-key="${c.key}" value="${escapeHtml(c.label_en || '')}" placeholder="Label EN (Gunakan || utk bertingkat)" style="font-size: 0.75rem; font-style: italic;" oninput="refreshAutoLayoutPreview()">
                    </td>
                    <td style="width: 95px;">
                        <select class="form-select form-select-sm py-1 px-2 col-format-select" data-key="${c.key}" style="font-size: 0.75rem;">
                            <option value="number" ${c.format === 'number' ? 'selected' : ''}>Angka</option>
                            <option value="text" ${c.format === 'text' ? 'selected' : ''}>Teks</option>
                        </select>
                    </td>
                </tr>
            `;
        });

        let bodyHtml = `
            <div class="row g-3">
                <div class="col-lg-5">
                    <div class="card border bg-light bg-opacity-50 rounded-4 p-3 shadow-xs h-100 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <h6 class="fw-bold text-dark mb-0"><i class="bi bi-layout-three-columns me-1 text-primary"></i> Penataan Kolom & Hierarki</h6>
                            <span class="badge bg-white text-secondary border rounded-pill small">${cols.length} Kolom</span>
                        </div>
                        <p class="text-muted small mb-2" style="font-size: 0.73rem;">
                            Centang kolom untuk ditampilkan. Gunakan <code class="text-danger fw-bold">||</code> untuk membuat kolom bertingkat (contoh: <em>Milik Pemerintah || Kemenkes || Jumlah</em>).
                        </p>
                        <div class="table-responsive border bg-white rounded-3 flex-grow-1" style="max-height: 420px; overflow-y: auto;">
                            <table class="table table-sm table-hover mb-0" style="font-size: 0.8rem;">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th style="width: 45px;" class="text-center">Tampil</th>
                                        <th>Label ID & EN (Grup || Kolom)</th>
                                        <th style="width: 95px;">Format</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${rowsHtml}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="card border rounded-4 p-3 shadow-xs h-100 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold text-dark mb-0"><i class="bi bi-table me-1 text-success"></i> Live Preview Tabel Bertingkat</h6>
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill font-monospace" style="font-size: 0.72rem;"><i class="bi bi-check2-circle me-1"></i>Sesuai Layout Cetak</span>
                        </div>
                        <div class="table-responsive bg-white rounded-3 border flex-grow-1" style="max-height: 420px; overflow: auto;" id="autoLayoutPreviewContainer">
                            <!-- Preview injected -->
                        </div>
                    </div>
                </div>
            </div>
        `;
        $('#autoLayoutModalBody').html(bodyHtml);
        refreshAutoLayoutPreview();
    }

    function toggleColVis(key, checkbox) {
        let isChecked = $(checkbox).is(':checked');
        let $row = $(`#col_row_${key}`);
        if (isChecked) {
            $row.removeClass('opacity-75 bg-light');
        } else {
            $row.addClass('opacity-75 bg-light');
        }
        refreshAutoLayoutPreview();
    }

    function getActiveAutoLayoutConfig() {
        if (!currentAutoLayoutData || !currentAutoLayoutData.config) return null;
        let config = JSON.parse(JSON.stringify(currentAutoLayoutData.config));
        
        // Read form inputs
        config.columns.forEach(c => {
            let $vis = $(`.col-vis-toggle[data-key="${c.key}"]`);
            let $lbl = $(`.col-label-input[data-key="${c.key}"]`);
            let $lblEn = $(`.col-label-en-input[data-key="${c.key}"]`);
            let $fmt = $(`.col-format-select[data-key="${c.key}"]`);
            if ($vis.length) c.visible = $vis.is(':checked');
            if ($lbl.length) c.label_id = $lbl.val().trim() || c.key;
            if ($lblEn.length) c.label_en = $lblEn.val().trim();
            if ($fmt.length) c.format = $fmt.val();
        });
        return config;
    }

    function refreshAutoLayoutPreview() {
        let config = getActiveAutoLayoutConfig();
        if (!config || !currentAutoLayoutData) return;

        let visibleCols = (config.columns || []).filter(c => c.visible);
        let previewRows = currentAutoLayoutData.preview_rows || [];

        if (visibleCols.length === 0) {
            $('#autoLayoutPreviewContainer').html('<div class="p-4 text-center text-muted small">Semua kolom disembunyikan. Silakan centang minimal 1 kolom di sebelah kiri.</div>');
            return;
        }

        // Multi-level Header Tree parser
        const tree = [];
        visibleCols.forEach(col => {
            const idParts = (col.label_id || col.key).split(' || ');
            const enParts = (col.label_en || '').split(' || ');
            let currentNode = tree;
            idParts.forEach((part, depth) => {
                let node = currentNode.find(n => n.label === part);
                if (!node) {
                    node = {
                        label: part,
                        label_en: enParts[depth] || '',
                        children: [],
                        depth: depth,
                        key: col.key
                    };
                    currentNode.push(node);
                }
                currentNode = node.children;
            });
        });

        const getMaxDepth = (nodes) => Math.max(0, ...nodes.map(n => n.children.length > 0 ? 1 + getMaxDepth(n.children) : 1));
        const maxHeaderRows = getMaxDepth(tree) || 1;

        const calculateColspan = (node) => {
            if (node.children.length === 0) return 1;
            node.colspan = node.children.reduce((sum, child) => sum + calculateColspan(child), 0);
            return node.colspan;
        };
        tree.forEach(calculateColspan);

        const headerRows = Array.from({ length: maxHeaderRows }, () => []);
        const fillHeaderRows = (nodes, currentRow) => {
            nodes.forEach(node => {
                if (node.children.length > 0) {
                    headerRows[currentRow].push({
                        label: node.label,
                        label_en: node.label_en,
                        colspan: node.colspan,
                        rowspan: 1
                    });
                    fillHeaderRows(node.children, currentRow + 1);
                } else {
                    headerRows[currentRow].push({
                        label: node.label,
                        label_en: node.label_en,
                        colspan: 1,
                        rowspan: maxHeaderRows - currentRow
                    });
                }
            });
        };
        fillHeaderRows(tree, 0);

        let theadHtml = '';
        headerRows.forEach((rowCells) => {
            let trTh = rowCells.map(cell => {
                let isEnDiff = cell.label_en && cell.label_en.trim() !== '';
                let enHtml = isEnDiff ? `<br><i class="fw-normal text-light opacity-75" style="font-size:0.75rem;">${escapeHtml(cell.label_en)}</i>` : '';
                return `<th colspan="${cell.colspan}" rowspan="${cell.rowspan}" class="bg-primary text-white text-center py-2 px-3 fw-semibold small text-nowrap" style="border: 1px solid rgba(255,255,255,0.25); vertical-align:middle;">${escapeHtml(cell.label)}${enHtml}</th>`;
            }).join('');
            theadHtml += `<tr>${trTh}</tr>`;
        });

        let trHtml = '';
        if (previewRows.length === 0) {
            trHtml = `<tr><td colspan="${visibleCols.length}" class="text-center text-muted py-4">Data API kosong</td></tr>`;
        } else {
            previewRows.forEach((r, idx) => {
                let tds = visibleCols.map(c => {
                    let rawVal = r[c.key];
                    let displayVal = rawVal !== null && rawVal !== undefined ? rawVal : '-';
                    if (c.format === 'number' && typeof rawVal === 'number') {
                        displayVal = rawVal.toLocaleString('id-ID');
                    }
                    let isRegion = c.key.toLowerCase().includes('wilayah') || c.key.toLowerCase().includes('kabupaten');
                    return `<td class="${isRegion ? 'fw-bold text-dark' : 'text-end font-monospace'} text-nowrap px-3 py-2 small">${escapeHtml(String(displayVal))}</td>`;
                }).join('');
                trHtml += `<tr class="${idx % 2 === 1 ? 'bg-light bg-opacity-25' : ''}">${tds}</tr>`;
            });
        }

        let tableHtml = `
            <table class="table table-sm table-bordered table-hover mb-0" style="font-size: 0.8rem;">
                <thead class="sticky-top">
                    ${theadHtml}
                </thead>
                <tbody>
                    ${trHtml}
                </tbody>
            </table>
        `;
        $('#autoLayoutPreviewContainer').html(tableHtml);
    }

    function saveAutoLayoutConfig() {
        if (!ALLOW_PDF_SYNC_TO_DB) return;
        let config = getActiveAutoLayoutConfig();
        if (!config || !currentAutoLayoutData) return;

        let $btn = $('#btnSaveAutoLayout');
        let origHtml = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');

        $.ajax({
            url: "<?= base_url('admin/simpan_config_tabel') ?>",
            type: "POST",
            data: {
                id: currentAutoLayoutData.id_db,
                config: JSON.stringify(config)
            },
            dataType: "json",
            success: function(res) {
                $btn.prop('disabled', false).html(origHtml);
                if (res.status === 'success') {
                    // Update current item in window.currentMatchedTables
                    let tItem = window.currentMatchedTables ? window.currentMatchedTables.find(t => t.nomor_tabel === currentAutoLayoutData.nomor_tabel) : null;
                    if (tItem) {
                        tItem.has_config = 1;
                        tItem.config_tabel = JSON.stringify(config);
                        
                        let cleanId = getSafeId(tItem.nomor_tabel);
                        let $row = $(`#matched_row_${cleanId}`);
                        $row.attr('data-has-config', '1');
                        
                        // Update badge directly in DOM
                        $row.find('.cfg-status-badge').replaceWith(`
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill font-monospace shadow-xs cfg-status-badge" style="font-size:0.68rem;" title="Layout Tabel Sudah Dikonfigurasi"><i class="bi bi-check-circle-fill me-1"></i>Terkonfigurasi</span>
                        `);
                        
                        renderRowBadge(tItem, window.batchStatusMap[tItem.nomor_tabel]);
                        updateBatchCounters();
                        applyMatchedFilters();
                    }

                    // Hide modal
                    let modal = bootstrap.Modal.getInstance(document.getElementById('modalAutoLayoutApi'));
                    if (modal) modal.hide();

                    // Trigger instant verify to update accuracy and match status
                    verify_tabel(currentAutoLayoutData.nomor_tabel);
                } else {
                    alert("Gagal menyimpan konfigurasi: " + (res.message || "Terjadi kesalahan"));
                }
            },
            error: function() {
                $btn.prop('disabled', false).html(origHtml);
                alert("Gagal menghubungi server saat menyimpan konfigurasi.");
            }
        });
    }

    function escapeHtml(text) {
        if (!text) return '';
        return String(text).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
    }

    // ==========================================
    // REKAP GLOBAL EXCEL (BACKGROUND WORKER & CACHE)
    // ==========================================
    let exportPollTimer = null;

    function checkRekapAvailability(customSource = null) {
        let src = customSource || window.currentSourceFilter || 'all';
        $.ajax({
            url: "<?= base_url('admin/ajax_check_rekap_excel') ?>",
            type: "GET",
            data: { ta: activeYear, source: src },
            dataType: "json",
            success: function(res) {
                if (res.is_running) {
                    openExportModal(src);
                    pollExportProgress(src);
                } else if (res.file_exists) {
                    $('#btnDownloadRekapGlobal').removeClass('btn-outline-success').addClass('btn-success text-white');
                    $('#btnDownloadRekapGlobal').attr('title', `Ukuran: ${res.filesize_kb} KB | Dibuat: ${res.updated_at}`);
                } else {
                    $('#btnDownloadRekapGlobal').removeClass('btn-success text-white').addClass('btn-outline-success');
                    $('#btnDownloadRekapGlobal').attr('title', 'Belum disusun. Klik Buat Ulang untuk menyusun file.');
                }
            }
        });
    }

    function triggerGenerateRekapModal(forceRebuild = false) {
        let src = window.currentSourceFilter || 'all';
        if (!forceRebuild) {
            $.ajax({
                url: "<?= base_url('admin/ajax_check_rekap_excel') ?>",
                type: "GET",
                data: { ta: activeYear, source: src },
                dataType: "json",
                success: function(res) {
                    if (res.file_exists && !res.is_running) {
                        window.location.href = res.download_url;
                        return;
                    }
                    openExportModal(src);
                    startExportWorker(src);
                }
            });
            return;
        }
        openExportModal(src);
        startExportWorker(src);
    }

    function openExportModal(customSource = null) {
        let src = customSource || window.currentSourceFilter || 'all';
        let modalTitle = 'Penyusunan Rekap Global Excel (Semua Data)';
        if (src === 'api') modalTitle = 'Penyusunan Rekap Excel (Sumber: API Satudata)';
        else if (src === 'dinamis') modalTitle = 'Penyusunan Rekap Excel (Sumber: Tabel Dinamis)';
        $('#modalExportRekapTitle').text(modalTitle);
        $('#btnDownloadFinishedExcel').attr('href', "<?= base_url('admin/export_rekap_matching?ta=' . ($ta ?? '2026')) ?>&source=" + encodeURIComponent(src));

        $('#exportRunningState').show();
        $('#exportCompletedState').hide();
        $('#exportProgressBar').css('width', '0%');
        $('#exportProgressPercent').text('0%');
        $('#exportProgressTable').text('Menyiapkan...');
        let myModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalExportRekap'));
        myModal.show();
    }

    function startExportWorker(customSource = null) {
        let src = customSource || window.currentSourceFilter || 'all';
        let postData = { ta: activeYear, source: src };
        if (typeof window.getLatestCsrfHash === 'function') {
            postData['<?= csrf_token() ?>'] = window.getLatestCsrfHash();
        }
        $.ajax({
            url: "<?= base_url('admin/start_export_rekap') ?>",
            type: "POST",
            data: postData,
            dataType: "json",
            success: function(res) {
                if (res && res.status === 'success') {
                    pollExportProgress(src, 0);
                } else {
                    let myModal = bootstrap.Modal.getInstance(document.getElementById('modalExportRekap'));
                    if (myModal) myModal.hide();
                    alert("Gagal memulai export: " + ((res && res.message) ? res.message : 'Error'));
                }
            },
            error: function(xhr) {
                let errMsg = "Gagal terhubung ke server untuk memulai export.";
                if (xhr && xhr.status === 403) {
                    errMsg = "Sesi keamanan (CSRF) kadaluwarsa. Silakan refresh halaman lalu coba lagi.";
                } else if (xhr && xhr.responseJSON && xhr.responseJSON.message) {
                    errMsg = xhr.responseJSON.message;
                }
                let myModal = bootstrap.Modal.getInstance(document.getElementById('modalExportRekap'));
                if (myModal) myModal.hide();
                alert(errMsg);
            }
        });
    }

    function pollExportProgress(customSource = null, errStreak = 0) {
        let src = customSource || window.currentSourceFilter || 'all';
        if (exportPollTimer) clearTimeout(exportPollTimer);
        $.ajax({
            url: "<?= base_url('admin/get_export_progress') ?>",
            type: "GET",
            data: { ta: activeYear, source: src },
            dataType: "json",
            success: function(res) {
                let pct = res.percent || 0;
                let cur = res.current_table || 'Sedang memproses...';
                $('#exportProgressBar').css('width', pct + '%');
                $('#exportProgressPercent').text(pct + '%');
                $('#exportProgressTable').text(cur);

                if (res.file_ready && !res.is_running) {
                    $('#exportRunningState').hide();
                    $('#exportCompletedState').show();
                    if (res.download_url) {
                        $('#btnDownloadFinishedExcel').attr('href', res.download_url);
                    }
                    $('#btnDownloadRekapGlobal').removeClass('btn-outline-success').addClass('btn-success text-white');
                    return;
                }

                if (res.status === 'stopped') {
                    let myModal = bootstrap.Modal.getInstance(document.getElementById('modalExportRekap'));
                    if (myModal) myModal.hide();
                    alert("Proses rekap dibatalkan.");
                    return;
                }

                exportPollTimer = setTimeout(function() { pollExportProgress(src, 0); }, 1200);
            },
            error: function() {
                let nextErr = (errStreak || 0) + 1;
                if (nextErr >= 6) {
                    let myModal = bootstrap.Modal.getInstance(document.getElementById('modalExportRekap'));
                    if (myModal) myModal.hide();
                    alert("Koneksi pemantauan progres export terputus.");
                    return;
                }
                exportPollTimer = setTimeout(function() { pollExportProgress(src, nextErr); }, 2500);
            }
        });
    }

    function cancelExportWorker() {
        let src = window.currentSourceFilter || 'all';
        $.ajax({
            url: "<?= base_url('admin/stop_export_rekap') ?>",
            type: "POST",
            data: { ta: activeYear, source: src },
            dataType: "json",
            success: function() {
                if (exportPollTimer) clearTimeout(exportPollTimer);
                let myModal = bootstrap.Modal.getInstance(document.getElementById('modalExportRekap'));
                if (myModal) myModal.hide();
            }
        });
    }
</script>
