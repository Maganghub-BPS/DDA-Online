<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BabSubBabSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $babs = [
            ['kode_bab' => '-',  'nama_bab' => 'Statistik Kunci', 'urutan' => 0],
            ['kode_bab' => '1',  'nama_bab' => 'Geografi dan Iklim', 'urutan' => 1],
            ['kode_bab' => '2',  'nama_bab' => 'Pemerintahan', 'urutan' => 2],
            ['kode_bab' => '3',  'nama_bab' => 'Penduduk dan Ketenagakerjaan', 'urutan' => 3],
            ['kode_bab' => '4',  'nama_bab' => 'Sosial dan Kesejahteraan Rakyat', 'urutan' => 4],
            ['kode_bab' => '5',  'nama_bab' => 'Pertanian, Kehutanan, Peternakan, dan Perikanan', 'urutan' => 5],
            ['kode_bab' => '6',  'nama_bab' => 'Pertambangan dan Energi', 'urutan' => 6],
            ['kode_bab' => '7',  'nama_bab' => 'Industri Manufaktur', 'urutan' => 7],
            ['kode_bab' => '8',  'nama_bab' => 'Pariwisata', 'urutan' => 8],
            ['kode_bab' => '9',  'nama_bab' => 'Transportasi dan Komunikasi', 'urutan' => 9],
            ['kode_bab' => '10', 'nama_bab' => 'Investasi dan Harga-Harga', 'urutan' => 10],
            ['kode_bab' => '11', 'nama_bab' => 'Pengeluaran Penduduk', 'urutan' => 11],
            ['kode_bab' => '12', 'nama_bab' => 'Perdagangan Luar Negeri', 'urutan' => 12],
            ['kode_bab' => '13', 'nama_bab' => 'Sistem Neraca Regional', 'urutan' => 13],
            ['kode_bab' => '14', 'nama_bab' => 'Perbandingan Antarprovinsi', 'urutan' => 14],
        ];

        $subBabs = [
            '1' => [
                ['kode_sub_bab' => '1.1', 'nama_sub_bab' => 'Keadaan Geografi', 'urutan' => 1],
                ['kode_sub_bab' => '1.2', 'nama_sub_bab' => 'Keadaan Iklim', 'urutan' => 2],
            ],
            '2' => [
                ['kode_sub_bab' => '2.1', 'nama_sub_bab' => 'Wilayah Administratif', 'urutan' => 1],
                ['kode_sub_bab' => '2.2', 'nama_sub_bab' => 'Dewan Perwakilan Rakyat Daerah', 'urutan' => 2],
                ['kode_sub_bab' => '2.3', 'nama_sub_bab' => 'Sumber Daya Manusia', 'urutan' => 3],
                ['kode_sub_bab' => '2.4', 'nama_sub_bab' => 'Keuangan Daerah', 'urutan' => 4],
                ['kode_sub_bab' => '2.5', 'nama_sub_bab' => 'Lainnya', 'urutan' => 5],
            ],
            '3' => [
                ['kode_sub_bab' => '3.1', 'nama_sub_bab' => 'Penduduk', 'urutan' => 1],
                ['kode_sub_bab' => '3.2', 'nama_sub_bab' => 'Ketenagakerjaan', 'urutan' => 2],
                ['kode_sub_bab' => '3.3', 'nama_sub_bab' => 'Lainnya', 'urutan' => 3],
            ],
            '4' => [
                ['kode_sub_bab' => '4.1', 'nama_sub_bab' => 'Pendidikan', 'urutan' => 1],
                ['kode_sub_bab' => '4.2', 'nama_sub_bab' => 'Kesehatan', 'urutan' => 2],
                ['kode_sub_bab' => '4.3', 'nama_sub_bab' => 'Perumahan dan Lingkungan', 'urutan' => 3],
                ['kode_sub_bab' => '4.4', 'nama_sub_bab' => 'Kriminalitas', 'urutan' => 4],
                ['kode_sub_bab' => '4.5', 'nama_sub_bab' => 'Agama dan Sosial Lainnya', 'urutan' => 5],
                ['kode_sub_bab' => '4.6', 'nama_sub_bab' => 'Kemiskinan dan Pembangunan Manusia', 'urutan' => 6],
            ],
            '5' => [
                ['kode_sub_bab' => '5.1', 'nama_sub_bab' => 'Tanaman Pangan', 'urutan' => 1],
                ['kode_sub_bab' => '5.2', 'nama_sub_bab' => 'Hortikultura', 'urutan' => 2],
                ['kode_sub_bab' => '5.3', 'nama_sub_bab' => 'Perkebunan', 'urutan' => 3],
                ['kode_sub_bab' => '5.4', 'nama_sub_bab' => 'Kehutanan', 'urutan' => 4],
                ['kode_sub_bab' => '5.5', 'nama_sub_bab' => 'Peternakan', 'urutan' => 5],
                ['kode_sub_bab' => '5.6', 'nama_sub_bab' => 'Perikanan', 'urutan' => 6],
            ],
            '6' => [
                ['kode_sub_bab' => '6.1', 'nama_sub_bab' => 'Energi', 'urutan' => 1],
                ['kode_sub_bab' => '6.2', 'nama_sub_bab' => 'Pertambangan', 'urutan' => 2],
                ['kode_sub_bab' => '6.3', 'nama_sub_bab' => 'Konstruksi', 'urutan' => 3],
            ],
            '7' => [
                ['kode_sub_bab' => '7.1', 'nama_sub_bab' => 'Industri Besar dan Sedang', 'urutan' => 1],
                ['kode_sub_bab' => '7.2', 'nama_sub_bab' => 'Industri Mikro dan Kecil', 'urutan' => 2],
                ['kode_sub_bab' => '7.3', 'nama_sub_bab' => 'Konstruksi', 'urutan' => 3],
                ['kode_sub_bab' => '7.4', 'nama_sub_bab' => 'Industri Lainnya', 'urutan' => 4],
            ],
            '9' => [
                ['kode_sub_bab' => '9.1', 'nama_sub_bab' => 'Transportasi', 'urutan' => 1],
                ['kode_sub_bab' => '9.2', 'nama_sub_bab' => 'Pos dan Telekomunikasi', 'urutan' => 2],
            ],
            '10' => [
                ['kode_sub_bab' => '10.1', 'nama_sub_bab' => 'Investasi', 'urutan' => 1],
                ['kode_sub_bab' => '10.2', 'nama_sub_bab' => 'Harga-Harga', 'urutan' => 2],
                ['kode_sub_bab' => '10.3', 'nama_sub_bab' => 'Perbankan', 'urutan' => 3],
            ],
            '12' => [
                ['kode_sub_bab' => '12.1', 'nama_sub_bab' => 'Ekspor', 'urutan' => 1],
                ['kode_sub_bab' => '12.2', 'nama_sub_bab' => 'Impor', 'urutan' => 2],
            ],
            '13' => [
                ['kode_sub_bab' => '13.1', 'nama_sub_bab' => 'Produk Domestik Regional Bruto Provinsi', 'urutan' => 1],
                ['kode_sub_bab' => '13.2', 'nama_sub_bab' => 'Produk Domestik Regional Bruto Kabupaten/Kota', 'urutan' => 2],
            ],
        ];

        $babTable    = $this->db->table('m_bab');
        $subBabTable = $this->db->table('m_sub_bab');

        foreach ($babs as $bab) {
            $existingBab = $babTable->where('kode_bab', $bab['kode_bab'])->get()->getRowArray();
            if ($existingBab) {
                $idBab = (int) $existingBab['id_bab'];
            } else {
                $babTable->insert([
                    'kode_bab'   => $bab['kode_bab'],
                    'nama_bab'   => $bab['nama_bab'],
                    'urutan'     => $bab['urutan'],
                    'is_active'  => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $idBab = (int) $this->db->insertID();
            }

            if (isset($subBabs[$bab['kode_bab']])) {
                foreach ($subBabs[$bab['kode_bab']] as $sub) {
                    $existingSub = $subBabTable->where('kode_sub_bab', $sub['kode_sub_bab'])->get()->getRowArray();
                    if (!$existingSub) {
                        $subBabTable->insert([
                            'id_bab'       => $idBab,
                            'kode_sub_bab' => $sub['kode_sub_bab'],
                            'nama_sub_bab' => $sub['nama_sub_bab'],
                            'urutan'       => $sub['urutan'],
                            'is_active'    => 1,
                            'created_at'   => $now,
                            'updated_at'   => $now,
                        ]);
                    }
                }
            }
        }

        echo "BabSubBabSeeder selesai dijalankan.\n";
    }
}
