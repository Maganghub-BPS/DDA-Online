<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('jelajah', 'Home::search');
$routes->get('instansi', 'Home::instansi');
$routes->get('kebijakan-privasi', 'Home::kebijakan_privasi');
$routes->get('sitemap.xml', 'Home::sitemap');
$routes->get('home/suggest', 'Home::suggest');
$routes->setAutoRoute(true);

$routes->get('admin/login', 'Admin::login');
$routes->post('admin/do_login', 'Admin::do_login');
$routes->get('admin/sso/login', 'Admin::sso_login');
$routes->get('admin/sso/callback', 'Admin::sso_callback');
$routes->get('callback', 'Admin::sso_callback');
$routes->get('admin/google_login', 'Admin::google_login');
$routes->get('admin/google_callback', 'Admin::google_callback');
$routes->get('admin/google_guest', 'Admin::google_guest');
$routes->post('admin/save_login_methods', 'Admin::save_login_methods');
$routes->get('admin/ajax_cari_pegawai_sso', 'Admin::ajax_cari_pegawai_sso');
$routes->get('admin/template_bulk_user', 'Admin::template_bulk_user');
$routes->get('admin/template_bulk_user_google', 'Admin::template_bulk_user_google');
$routes->post('admin/ajax_bulk_preview_sso', 'Admin::ajax_bulk_preview_sso');
$routes->post('admin/ajax_bulk_save_sso', 'Admin::ajax_bulk_save_sso');
$routes->post('admin/ajax_bulk_preview_google', 'Admin::ajax_bulk_preview_google');
$routes->post('admin/ajax_bulk_save_google', 'Admin::ajax_bulk_save_google');
$routes->post('admin/ajax_preview_bulk_portal', 'Admin::ajax_preview_bulk_portal');
$routes->get('admin/ajax_detail_master_tabel/(:num)', 'Admin::ajax_detail_master_tabel/$1');
$routes->get('admin', 'Admin::index');
$routes->post('admin/act_toggle_publish', 'Admin::act_toggle_publish');
$routes->post('admin/batal_verif/(:num)', 'Admin::batal_verif/$1');
$routes->post('admin/batal_isi/(:num)', 'Admin::batal_isi/$1');
$routes->post('admin/unlink_generator_tabel/(:num)', 'Admin::unlink_generator_tabel/$1');
$routes->get('admin/download_template_tabel/(:num)', 'Admin::download_template_tabel/$1');
$routes->get('admin/download_template_tabel/(:num)/(:num)', 'Admin::download_template_tabel/$1/$2');
$routes->get('admin/generator_tabel/(:num)', 'Admin::generator_tabel/$1');
$routes->get('admin/view_tabel_dinamis/(:num)', 'Admin::view_tabel_dinamis/$1');
$routes->post('admin/upload_excel_dinamis', 'Admin::upload_excel_dinamis');
$routes->post('admin/simpan_catatan_tabel', 'Admin::simpan_catatan_tabel');
$routes->post('admin/ajax_reset_nilai_tabel', 'Admin::ajax_reset_nilai_tabel');
$routes->post('admin/ajax_hapus_nilai_tahun', 'Admin::ajax_hapus_nilai_tahun');
$routes->post('admin/ajax_save_konfigurasi_tampilan_dinamis', 'Admin::ajax_save_konfigurasi_tampilan_dinamis');
$routes->post('admin/ajax_save_default_tahun_tampil', 'Admin::ajax_save_default_tahun_tampil');
$routes->post('admin/ajax_preview_matrix_dinamis', 'Admin::ajax_preview_matrix_dinamis');
$routes->get('admin/log_aktivitas', 'Admin::log_aktivitas', ['filter' => 'rbac:activity_log']);
$routes->get('admin/log_aktivitas/export', 'Admin::export_log_aktivitas', ['filter' => 'rbac:activity_log']);
$routes->post('admin/log_aktivitas/cleanup', 'Admin::cleanup_log_aktivitas', ['filter' => 'rbac:activity_log']);
$routes->post('admin/sync_status_tahunan', 'Admin::sync_status_tahunan', ['filter' => 'rbac:report']);
$routes->get('admin/master_bab', 'Admin::master_bab', ['filter' => 'rbac:master_bab']);
$routes->post('admin/ajax_save_bab', 'Admin::ajax_save_bab', ['filter' => 'rbac:master_bab']);
$routes->post('admin/ajax_delete_bab', 'Admin::ajax_delete_bab', ['filter' => 'rbac:master_bab']);
$routes->post('admin/ajax_save_sub_bab', 'Admin::ajax_save_sub_bab', ['filter' => 'rbac:master_bab']);
$routes->post('admin/ajax_delete_sub_bab', 'Admin::ajax_delete_sub_bab', ['filter' => 'rbac:master_bab']);
$routes->get('admin/ajax_get_bab_sub_bab', 'Admin::ajax_get_bab_sub_bab');
$routes->get('admin/export_excel', 'Admin::export_excel', ['filter' => 'rbac:export_excel']);
$routes->get('admin/ajax_export_excel_tables', 'Admin::ajax_export_excel_tables', ['filter' => 'rbac:export_excel']);
$routes->post('admin/do_export_excel_multi', 'Admin::do_export_excel_multi', ['filter' => 'rbac:export_excel']);
$routes->get('admin/dokumen_surat', 'Admin::dokumen_surat', ['filter' => 'rbac:dokumen_surat']);
$routes->post('admin/dokumen_surat/simpan_pengaturan', 'Admin::dokumen_surat_simpan_pengaturan', ['filter' => 'rbac:dokumen_surat_manage']);
$routes->post('admin/dokumen_surat/simpan_rujukan', 'Admin::dokumen_surat_simpan_rujukan', ['filter' => 'rbac:dokumen_surat_manage']);
$routes->post('admin/dokumen_surat/simpan_dokumen', 'Admin::dokumen_surat_simpan_dokumen', ['filter' => 'rbac:dokumen_surat_manage']);
$routes->post('admin/dokumen_surat/toggle_dokumen', 'Admin::dokumen_surat_toggle', ['filter' => 'rbac:dokumen_surat_manage']);
$routes->post('admin/dokumen_surat/hapus_dokumen', 'Admin::dokumen_surat_hapus', ['filter' => 'rbac:dokumen_surat_manage']);
$routes->get('admin/dokumen_surat/unduh/(:num)', 'Admin::dokumen_surat_unduh/$1', ['filter' => 'rbac:dokumen_surat']);
$routes->get('admin/dokumen_surat/ajax_preview_tabel', 'Admin::dokumen_surat_ajax_preview_tabel', ['filter' => 'rbac:dokumen_surat']);
$routes->post('admin/dokumen_surat/upload_surat_opd', 'Admin::dokumen_surat_upload_opd', ['filter' => 'rbac:dokumen_surat']);
$routes->get('admin/dokumen_surat/lihat_surat_opd/(:num)', 'Admin::dokumen_surat_lihat_opd/$1', ['filter' => 'rbac:dokumen_surat']);
$routes->get('admin/dokumen_surat/unduh_surat_opd/(:num)', 'Admin::dokumen_surat_unduh_opd/$1', ['filter' => 'rbac:dokumen_surat']);
$routes->get('home/view_dinamis/(:num)', 'Home::view_dinamis/$1');
// Trigger deploy env refresh
