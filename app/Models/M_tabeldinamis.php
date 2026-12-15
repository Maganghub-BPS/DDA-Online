<?php

namespace App\Models;

use CodeIgniter\Model;

class M_tabeldinamis extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'm_indikator_tabel';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $allowedFields    = [
        'id_tabel',
        'no_tabel',
        'judul_ind',
        'judul_en',
        'id_unitkerja',
        'id_karakteristik_kelompok',
        'id_baris_kelompok',
        'tipe_periode',
        'id_periode_kelompok',
        'tahun_tampil',
        'posisi_hirarki',
        'tingkat_kolom',
        'konfigurasi_total',
        'label_total_kustom',
        'format_nomor_baris',
        'tampilan_baris',
        'kolom_nomor',
        'satuan',
        'desimal',
        'config_tampilan',
        'catatan',
        'created_at',
        'updated_at'
    ];
    protected $useTimestamps    = true;

    /**
     * Upsert status operasional tahunan ke t_status_tahunan berdasarkan (id_tabel, tahun, id_unitkerja).
     */
    public function upsertStatusTahunan(int $idTabel, int $tahun, array $data, string $idUnitkerja = ''): bool
    {
        if ($idTabel <= 0 || $tahun <= 0) {
            return false;
        }

        $idUnitkerja = trim($idUnitkerja);
        $existing = $this->db->table('t_status_tahunan')
            ->where('id_tabel', $idTabel)
            ->where('tahun', $tahun)
            ->where('id_unitkerja', $idUnitkerja)
            ->get()
            ->getRowArray();

        $now = date('Y-m-d H:i:s');
        if ($existing) {
            $data['updated_at'] = $now;
            return (bool)$this->db->table('t_status_tahunan')
                ->where('id', $existing['id'])
                ->update($data);
        }

        $insertData = array_merge([
            'id_tabel'        => $idTabel,
            'tahun'           => $tahun,
            'id_unitkerja'    => $idUnitkerja,
            'is_periksa'      => 0,
            'catatan_periksa' => null,
            'is_confirm'      => '0',
            'catatan'         => '-',
            'is_publish'      => 0,
            'published_at'    => null,
            'updated_at'      => $now,
        ], $data);

        return (bool)$this->db->table('t_status_tahunan')->insert($insertData);
    }

    /**
     * Ambil daftar kode id_unitkerja kontributor untuk 1 tabel (jika multi-instansi).
     */
    public function getKontributorTabel(int $idTabel): array
    {
        if ($idTabel <= 0 || !$this->db->tableExists('t_tabel_kontributor')) {
            return [];
        }

        $rows = $this->db->table('t_tabel_kontributor')
            ->select('id_unitkerja')
            ->where('id_tabel', $idTabel)
            ->orderBy('urutan', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        return array_values(array_filter(array_map(function ($r) {
            return trim((string)($r['id_unitkerja'] ?? ''));
        }, $rows)));
    }

    /**
     * Batch ambil peta kontributor [id_tabel => [id_unitkerja, ...]].
     */
    public function getKontributorMap(array $idTabels): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $idTabels))));
        if (empty($ids) || !$this->db->tableExists('t_tabel_kontributor')) {
            return [];
        }

        $rows = $this->db->table('t_tabel_kontributor')
            ->select('id_tabel, id_unitkerja')
            ->whereIn('id_tabel', $ids)
            ->orderBy('urutan', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $map = [];
        foreach ($rows as $r) {
            $tid = (int)$r['id_tabel'];
            $uk = trim((string)($r['id_unitkerja'] ?? ''));
            if ($tid > 0 && $uk !== '') {
                $map[$tid][] = $uk;
            }
        }
        return $map;
    }

    /**
     * Sinkronisasi daftar kontributor tabel. Hanya menyimpan jika > 1 instansi.
     */
    public function syncKontributorTabel(int $idTabel, array $unitkerjaList): void
    {
        if ($idTabel <= 0 || !$this->db->tableExists('t_tabel_kontributor')) {
            return;
        }

        $clean = [];
        foreach ($unitkerjaList as $uk) {
            $uk = trim((string)$uk);
            if ($uk !== '' && !in_array($uk, $clean, true)) {
                $clean[] = $uk;
            }
        }

        $this->db->table('t_tabel_kontributor')->where('id_tabel', $idTabel)->delete();
        if (count($clean) > 1) {
            $now = date('Y-m-d H:i:s');
            $batch = [];
            foreach ($clean as $idx => $uk) {
                $batch[] = [
                    'id_tabel'     => $idTabel,
                    'id_unitkerja' => $uk,
                    'urutan'       => $idx + 1,
                    'created_at'   => $now,
                ];
            }
            $this->db->table('t_tabel_kontributor')->insertBatch($batch);
        }
    }

    // =========================================================================
    // 1. DIMENSI KARAKTERISTIK (KOLOM & SUB-KOLOM ASIMETRIS)
    // =========================================================================

    public function getKarakteristikKelompokAll(): array
    {
        return $this->db->table('m_karakteristik_kelompok k')
            ->select('k.*, COUNT(i.id) AS total_items')
            ->join('m_karakteristik_item i', 'k.id = i.id_kelompok', 'left')
            ->groupBy('k.id')
            ->orderBy('k.id', 'DESC')
            ->get()
            ->getResult();
    }

    public function getKarakteristikKelompok(int $id): ?object
    {
        return $this->db->table('m_karakteristik_kelompok')
            ->where('id', $id)
            ->get()
            ->getRow();
    }

    public function saveKarakteristikKelompok(array $data, ?int $id = null): int
    {
        $now = date('Y-m-d H:i:s');
        $builder = $this->db->table('m_karakteristik_kelompok');

        if (!empty($id)) {
            $data['updated_at'] = $now;
            $builder->where('id', $id)->update($data);
            return $id;
        } else {
            $data['created_at'] = $now;
            $data['updated_at'] = $now;
            $builder->insert($data);
            return (int)$this->db->insertID();
        }
    }

    public function deleteKarakteristikKelompok(int $id): bool
    {
        $this->db->transStart();
        $this->db->table('m_karakteristik_item')->where('id_kelompok', $id)->delete();
        $this->db->table('m_karakteristik_kelompok')->where('id', $id)->delete();
        $this->db->transComplete();
        return $this->db->transStatus();
    }

    public function getKarakteristikItems(int $id_kelompok): array
    {
        $items = $this->db->table('m_karakteristik_item')
            ->where('id_kelompok', $id_kelompok)
            ->orderBy('no_urut', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResult();

        foreach ($items as $item) {
            $item->is_standalone = (int)($item->is_standalone ?? 0);
        }

        return $items;
    }

    public function getKarakteristikCounts(): array
    {
        $rows = $this->db->table('m_karakteristik_item')
            ->select('id_kelompok, COUNT(*) as total')
            ->groupBy('id_kelompok')
            ->get()
            ->getResult();
        $map = [];
        foreach ($rows as $r) {
            $map[(int)$r->id_kelompok] = (int)$r->total;
        }
        return $map;
    }

    /**
     * Sinkronisasi item karakteristik (kolom) dari array tree builder
     * Mempertahankan db_id dari node leaf agar relasi t_nilai_dinamis tetap utuh saat edit teks/typo
     */
    public function syncKarakteristikFromTreeItems(int $id_kelompok, array $treeItems): bool
    {
        if (empty($treeItems)) {
            return $this->syncKarakteristikItems($id_kelompok, []);
        }

        // 1. Petakan parentId untuk mencari node anak vs node induk
        $hasChildren = [];
        $nodeMap = [];
        foreach ($treeItems as $it) {
            $nodeId = $it['id'] ?? '';
            if ($nodeId !== '') {
                $nodeMap[$nodeId] = $it;
            }
            $pId = $it['parentId'] ?? null;
            if (!empty($pId)) {
                $hasChildren[$pId] = true;
            }
        }

        $items = [];
        $no = 1;

        foreach ($treeItems as $it) {
            $nodeId = $it['id'] ?? '';
            // Hanya node daun (leaf) yang disimpan sebagai item kolom di m_karakteristik_item
            if (isset($hasChildren[$nodeId])) {
                continue;
            }

            $chain = [$it];
            $curr = $it;
            while (!empty($curr['parentId']) && isset($nodeMap[$curr['parentId']])) {
                $curr = $nodeMap[$curr['parentId']];
                array_unshift($chain, $curr);
            }

            $grup_induk_ind = null;
            $grup_induk_en  = null;
            $grup_sub_ind   = null;
            $grup_sub_en    = null;
            $item_ind = '';
            $item_en  = null;

            $totalSegs = count($chain);
            if ($totalSegs >= 3) {
                $grup_induk_ind = trim($chain[0]['ind'] ?? '');
                $grup_induk_en  = !empty($chain[0]['en']) ? trim($chain[0]['en']) : null;
                $grup_sub_ind   = trim($chain[1]['ind'] ?? '');
                $grup_sub_en    = !empty($chain[1]['en']) ? trim($chain[1]['en']) : null;
                $leafPartsInd   = [];
                $leafPartsEn    = [];
                for ($k = 2; $k < $totalSegs; $k++) {
                    $leafPartsInd[] = trim($chain[$k]['ind'] ?? '');
                    if (!empty($chain[$k]['en'])) {
                        $leafPartsEn[] = trim($chain[$k]['en']);
                    }
                }
                $item_ind = implode(' || ', $leafPartsInd);
                $item_en  = !empty($leafPartsEn) ? implode(' || ', $leafPartsEn) : null;
            } elseif ($totalSegs === 2) {
                $grup_induk_ind = trim($chain[0]['ind'] ?? '');
                $grup_induk_en  = !empty($chain[0]['en']) ? trim($chain[0]['en']) : null;
                $item_ind       = trim($chain[1]['ind'] ?? '');
                $item_en        = !empty($chain[1]['en']) ? trim($chain[1]['en']) : null;
            } else {
                $item_ind = trim($chain[0]['ind'] ?? '');
                $item_en  = !empty($chain[0]['en']) ? trim($chain[0]['en']) : null;
            }

            if ($item_ind === '') {
                continue;
            }

            $is_standalone = 0;
            if ($totalSegs === 1) {
                $lower_ind = strtolower($item_ind);
                $lower_en  = strtolower($item_en ?? '');
                if ($lower_ind === 'total' || $lower_ind === 'jumlah' || $lower_en === 'total') {
                    $is_standalone = 1;
                }
            }

            $items[] = [
                'db_id'          => !empty($it['db_id']) ? (int)$it['db_id'] : null,
                'grup_induk_ind' => $grup_induk_ind ?: null,
                'grup_induk_en'  => $grup_induk_en ?: null,
                'grup_sub_ind'   => $grup_sub_ind ?: null,
                'grup_sub_en'    => $grup_sub_en ?: null,
                'item_ind'       => $item_ind,
                'item_en'        => $item_en ?: null,
                'is_standalone'  => $is_standalone,
                'no_urut'        => $no++,
            ];
        }

        return $this->syncKarakteristikItems($id_kelompok, $items);
    }

    public function syncKarakteristikItems(int $id_kelompok, array $items): bool
    {
        $this->db->transStart();

        $existingRows = $this->db->table('m_karakteristik_item')
            ->where('id_kelompok', $id_kelompok)
            ->orderBy('no_urut', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $existingById = [];
        foreach ($existingRows as $row) {
            $existingById[(int)$row['id']] = $row;
        }

        // Kumpulkan ID existing yang sudah diklaim secara eksplisit oleh item yang memiliki db_id / id
        $explicitClaimedIds = [];
        foreach ($items as $item) {
            $candId = (int)($item['db_id'] ?? ($item['id'] ?? 0));
            if ($candId > 0 && isset($existingById[$candId])) {
                $explicitClaimedIds[$candId] = true;
            }
        }

        // Siapkan pool ID existing yang BELUM diklaim untuk pencocokan fallback compKey
        $availableByComp = [];
        foreach ($existingRows as $row) {
            $rowId = (int)$row['id'];
            if (!isset($explicitClaimedIds[$rowId])) {
                $compKey = mb_strtolower(trim($row['grup_induk_ind'] ?? '')) . '|' . mb_strtolower(trim($row['grup_sub_ind'] ?? '')) . '|' . mb_strtolower(trim($row['item_ind']));
                $availableByComp[$compKey][] = $rowId;
            }
        }

        if (empty($items)) {
            if (!empty($existingById)) {
                $deleteIds = array_keys($existingById);
                $hasDataCount = $this->db->table('t_nilai_dinamis')
                    ->whereIn('id_karakteristik_item', $deleteIds)
                    ->where('(nilai IS NOT NULL OR simbol IS NOT NULL)', null, false)
                    ->countAllResults();

                if ($hasDataCount > 0) {
                    $this->db->transRollback();
                    throw new \RuntimeException("Gagal mengosongkan item kolom: Terdapat {$hasDataCount} data nilai pada tabel dinamis yang menggunakan kolom ini. Kosongkan nilai tabel terlebih dahulu.");
                }

                $this->db->table('m_karakteristik_item')->whereIn('id', $deleteIds)->delete();
                $this->db->table('t_nilai_dinamis')->whereIn('id_karakteristik_item', $deleteIds)->delete();
            }
            $this->db->transComplete();
            return $this->db->transStatus();
        }

        $now = date('Y-m-d H:i:s');
        $keptIds = [];
        $no = 1;

        foreach ($items as $item) {
            $raw_ind = trim($item['item_ind'] ?? '');
            $raw_en  = trim($item['item_en'] ?? '');

            // Bersihkan jika raw_en hanya berupa '||' atau spasi tanpa karakter teks
            if (preg_replace('/[\s\|]/', '', $raw_en) === '') {
                $raw_en = '';
            }

            if ($raw_ind === '') {
                continue;
            }

            // Jika teks Indonesia mengandung pembatas dwibahasa '//'
            if (strpos($raw_ind, '//') !== false && empty($raw_en)) {
                $parts_lang = array_map('trim', explode('//', $raw_ind, 2));
                $raw_ind = $parts_lang[0];
                $raw_en  = $parts_lang[1] ?? '';
            }

            // Ekstraksi notasi Induk || Anak hingga 3 tingkatan (Tingkat 1 || Tingkat 2 || Tingkat 3)
            $grup_induk_ind = $item['grup_induk_ind'] ?? null;
            $grup_induk_en  = $item['grup_induk_en'] ?? null;
            $grup_sub_ind   = $item['grup_sub_ind'] ?? null;
            $grup_sub_en    = $item['grup_sub_en'] ?? null;
            $item_ind       = $item['item_ind'] ?? $raw_ind;
            $item_en        = ($raw_en !== '') ? $raw_en : ($item['item_en'] ?? null);
            $is_standalone  = (int)($item['is_standalone'] ?? 0);

            if (empty($grup_induk_ind) && strpos($raw_ind, '||') !== false) {
                $parts_ind = array_map('trim', explode('||', $raw_ind));
                $parts_en  = (!empty($raw_en) && strpos($raw_en, '||') !== false) 
                    ? array_map('trim', explode('||', $raw_en)) 
                    : [];

                if (count($parts_ind) >= 3) {
                    $grup_induk_ind = $parts_ind[0];
                    $grup_sub_ind   = $parts_ind[1];
                    $item_ind       = implode(' || ', array_slice($parts_ind, 2));

                    $grup_induk_en  = (!empty($parts_en[0])) ? $parts_en[0] : null;
                    $grup_sub_en    = (!empty($parts_en[1])) ? $parts_en[1] : null;
                    $item_en        = (!empty($parts_en) && count($parts_en) >= 3)
                        ? implode(' || ', array_slice($parts_en, 2))
                        : ((isset($parts_en[2]) && $parts_en[2] !== '') ? $parts_en[2] : null);
                } elseif (count($parts_ind) === 2) {
                    $grup_induk_ind = $parts_ind[0];
                    $grup_sub_ind   = null;
                    $item_ind       = $parts_ind[1];

                    $grup_induk_en  = (!empty($parts_en[0])) ? $parts_en[0] : null;
                    $grup_sub_en    = null;
                    $item_en        = (isset($parts_en[1]) && $parts_en[1] !== '') ? $parts_en[1] : null;
                } else {
                    $item_ind       = $parts_ind[0];
                    $item_en        = (isset($parts_en[0]) && $parts_en[0] !== '') ? $parts_en[0] : null;
                }
            }

            if (empty($is_standalone) && empty($grup_induk_ind) && empty($grup_sub_ind)) {
                $lower_ind = strtolower($item_ind);
                $lower_en  = strtolower($item_en ?? '');
                if ($lower_ind === 'total' || $lower_ind === 'jumlah' || $lower_en === 'total') {
                    $is_standalone = 1;
                }
            }

            // Matching item existing
            $matchedId = null;
            $candidateId = (int)($item['db_id'] ?? ($item['id'] ?? 0));
            if ($candidateId > 0 && isset($existingById[$candidateId]) && !in_array($candidateId, $keptIds, true)) {
                $matchedId = $candidateId;
            } else {
                $compKey = mb_strtolower(trim($grup_induk_ind ?? '')) . '|' . mb_strtolower(trim($grup_sub_ind ?? '')) . '|' . mb_strtolower(trim($item_ind));
                if (!empty($availableByComp[$compKey])) {
                    $matchedId = array_shift($availableByComp[$compKey]);
                }
            }

            $payload = [
                'id_kelompok'    => $id_kelompok,
                'grup_induk_ind' => $grup_induk_ind,
                'grup_induk_en'  => $grup_induk_en,
                'grup_sub_ind'   => $grup_sub_ind,
                'grup_sub_en'    => $grup_sub_en,
                'item_ind'       => $item_ind,
                'item_en'        => $item_en,
                'no_urut'        => (int)($item['no_urut'] ?? $no),
                'is_standalone'  => $is_standalone,
                'updated_at'     => $now,
            ];

            if ($matchedId !== null && isset($existingById[$matchedId])) {
                $this->db->table('m_karakteristik_item')->where('id', $matchedId)->update($payload);
                $keptIds[] = $matchedId;
            } else {
                $payload['created_at'] = $now;
                $this->db->table('m_karakteristik_item')->insert($payload);
                $keptIds[] = (int)$this->db->insertID();
            }

            $no++;
        }

        $deleteIds = array_diff(array_keys($existingById), $keptIds);
        if (!empty($deleteIds)) {
            $hasDataCount = $this->db->table('t_nilai_dinamis')
                ->whereIn('id_karakteristik_item', $deleteIds)
                ->where('(nilai IS NOT NULL OR simbol IS NOT NULL)', null, false)
                ->countAllResults();

            if ($hasDataCount > 0) {
                $this->db->transRollback();
                throw new \RuntimeException("Gagal menyimpan perubahan: Terdapat {$hasDataCount} data nilai pada tabel dinamis yang menggunakan item kolom yang dihapus. Kosongkan nilai tabel terlebih dahulu sebelum menghapus item kolom ini.");
            }

            $this->db->table('m_karakteristik_item')->whereIn('id', $deleteIds)->delete();
            $this->db->table('t_nilai_dinamis')->whereIn('id_karakteristik_item', $deleteIds)->delete();
        }

        $this->db->transComplete();
        return $this->db->transStatus();
    }

    public function buildColumnStructure(array $items): array
    {
        $hasGroupHeaders = false;
        $maxDepth = 1;

        // 1. Ekstraksi segmen hirarki untuk setiap kolom daun (leaf)
        $parsedItems = [];
        foreach ($items as $colIdx => $item) {
            $segments_ind = [];
            $segments_en  = [];

            if (!empty($item->grup_induk_ind) && empty($item->is_standalone)) {
                $segments_ind[] = trim($item->grup_induk_ind);
                $segments_en[]  = !empty($item->grup_induk_en) ? trim($item->grup_induk_en) : '';
            }

            if (!empty($item->grup_sub_ind)) {
                $segments_ind[] = trim($item->grup_sub_ind);
                $segments_en[]  = !empty($item->grup_sub_en) ? trim($item->grup_sub_en) : '';
            }

            $raw_ind = trim($item->item_ind ?? '');
            $raw_en  = trim($item->item_en ?? '');

            if (strpos($raw_ind, '||') !== false) {
                $parts_ind = array_map('trim', explode('||', $raw_ind));
                $parts_en  = (strpos($raw_en, '||') !== false) ? array_map('trim', explode('||', $raw_en)) : [];
                foreach ($parts_ind as $k => $p) {
                    $segments_ind[] = $p;
                    $segments_en[]  = isset($parts_en[$k]) ? $parts_en[$k] : '';
                }
            } else {
                $segments_ind[] = $raw_ind;
                $segments_en[]  = $raw_en;
            }

            $depth = count($segments_ind);
            if ($depth > $maxDepth) {
                $maxDepth = $depth;
            }

            // Simpan label daun (leaf) murni tanpa rantai induknya
            $item->leaf_ind = end($segments_ind);
            $item->leaf_en  = !empty($segments_en) ? end($segments_en) : '';
            reset($segments_ind);

            $parsedItems[] = [
                'item'         => $item,
                'col_idx'      => $colIdx,
                'segments_ind' => $segments_ind,
                'segments_en'  => $segments_en,
                'depth'        => $depth,
            ];
        }

        if ($maxDepth > 1) {
            $hasGroupHeaders = true;
        }

        // 2. Bangun Prefix Trie Hirarki Kolom
        $root = [
            'title_ind' => '',
            'title_en'  => '',
            'children'  => [],
            'leaf_cols' => [],
        ];

        foreach ($parsedItems as $pItem) {
            $curr = &$root;
            $currPath = '';
            $depth = $pItem['depth'];

            foreach ($pItem['segments_ind'] as $sIdx => $seg) {
                $currPath .= ($currPath === '' ? '' : ' > ') . $seg;
                $en = $pItem['segments_en'][$sIdx] ?? '';
                $isLeaf = ($sIdx === $depth - 1);

                if (!isset($curr['children'][$currPath])) {
                    $curr['children'][$currPath] = [
                        'key'       => $currPath,
                        'title_ind' => $seg,
                        'title_en'  => $en,
                        'level'     => $sIdx + 1,
                        'is_leaf'   => $isLeaf,
                        'item'      => $isLeaf ? $pItem['item'] : null,
                        'children'  => [],
                        'leaf_cols' => [],
                    ];
                }
                $curr['children'][$currPath]['leaf_cols'][] = $pItem['col_idx'];
                $curr = &$curr['children'][$currPath];
            }
            unset($curr);
        }

        // 3. Hitung row_start, row_end, rowspan, dan colspan secara universal
        $assignRows = function(&$node, int $rowStart, int $targetDepth) use (&$assignRows) {
            $node['row_start'] = $rowStart;
            if (empty($node['children'])) {
                // Node daun (leaf): membentang vertikal sampai baris terbawah
                $node['row_end'] = $targetDepth;
                $node['rowspan'] = $node['row_end'] - $node['row_start'] + 1;
                $node['colspan'] = count($node['leaf_cols']);
                return;
            }

            // Cek apakah seluruh anak langsungnya adalah node daun
            $allChildrenLeaves = true;
            foreach ($node['children'] as $child) {
                if (!empty($child['children'])) {
                    $allChildrenLeaves = false;
                    break;
                }
            }

            if ($allChildrenLeaves) {
                // Node induk langsung dari daun: membentang sampai baris (targetDepth - 1)
                $node['row_end'] = $targetDepth - 1;
                $node['rowspan'] = $node['row_end'] - $node['row_start'] + 1;
                $node['colspan'] = count($node['leaf_cols']);

                foreach ($node['children'] as &$child) {
                    $child['row_start'] = $targetDepth;
                    $child['row_end']   = $targetDepth;
                    $child['rowspan']   = 1;
                    $child['colspan']   = count($child['leaf_cols']);
                }
                unset($child);
            } else {
                // Node induk perantara: menempati 1 baris di tingkatannya
                $node['row_end'] = $rowStart;
                $node['rowspan'] = 1;
                $node['colspan'] = count($node['leaf_cols']);

                foreach ($node['children'] as &$child) {
                    $assignRows($child, $rowStart + 1, $targetDepth);
                }
                unset($child);
            }
        };

        foreach ($root['children'] as &$topNode) {
            $assignRows($topNode, 1, $maxDepth);
        }
        unset($topNode);

        // 4. Kumpulkan sel per baris header (1..maxDepth) dalam urutan kolom teratur
        $headerRows = [];
        for ($r = 1; $r <= $maxDepth; $r++) {
            $headerRows[$r] = [];
        }

        $collectCells = function($node) use (&$collectCells, &$headerRows) {
            if (isset($node['row_start'])) {
                $headerRows[$node['row_start']][] = [
                    'ind'       => $node['title_ind'],
                    'en'        => $node['title_en'],
                    'title_ind' => $node['title_ind'],
                    'title_en'  => $node['title_en'],
                    'row'       => $node['row_start'],
                    'rowspan'   => $node['rowspan'],
                    'colspan'   => $node['colspan'],
                    'col_start' => !empty($node['leaf_cols']) ? min($node['leaf_cols']) : 0,
                    'is_leaf'   => $node['is_leaf'],
                    'item_id'   => $node['item'] ? (int)$node['item']->id : null,
                    'is_sub'    => false,
                ];
            }
            foreach ($node['children'] as $child) {
                $collectCells($child);
            }
        };

        foreach ($root['children'] as $topNode) {
            $collectCells($topNode);
        }

        // 5. Bangun struktur kelompok warisan ($groups) untuk backward-compatibility 1..3 tingkat
        $groups = [];
        if ($maxDepth >= 3) {
            foreach ($items as $item) {
                $l1 = $item->grup_induk_ind;
                $l2 = $item->grup_sub_ind;

                if (!empty($l1)) {
                    if (!isset($groups[$l1])) {
                        $groups[$l1] = [
                            'type'      => 'group',
                            'title_ind' => $l1,
                            'title_en'  => $item->grup_induk_en ?? null,
                            'subgroups' => [],
                            'children'  => [],
                        ];
                    }
                    $groups[$l1]['children'][] = $item;

                    $subKey = !empty($l2) ? $l2 : '__standalone_' . $item->id;
                    if (!isset($groups[$l1]['subgroups'][$subKey])) {
                        $groups[$l1]['subgroups'][$subKey] = [
                            'type'      => !empty($l2) ? 'subgroup' : 'standalone',
                            'title_ind' => !empty($l2) ? $l2 : $item->item_ind,
                            'title_en'  => !empty($l2) ? ($item->grup_sub_en ?? null) : ($item->item_en ?? null),
                            'children'  => [],
                        ];
                    }
                    $groups[$l1]['subgroups'][$subKey]['children'][] = $item;
                } else {
                    $groups['__standalone_' . $item->id] = [
                        'type'      => 'standalone',
                        'title_ind' => $item->item_ind,
                        'title_en'  => $item->item_en ?? null,
                        'subgroups' => [],
                        'children'  => [$item],
                    ];
                }
            }

            foreach ($groups as &$grp) {
                if (!empty($grp['subgroups'])) {
                    $grp['subgroups'] = array_values($grp['subgroups']);
                }
            }
            unset($grp);
        } else {
            // maxDepth 1 atau 2
            foreach ($items as $item) {
                $parentName = $item->grup_induk_ind ?: ($item->is_standalone ? '' : null);

                if (!empty($parentName)) {
                    if (!isset($groups[$parentName])) {
                        $groups[$parentName] = [
                            'type'      => 'group',
                            'title_ind' => $parentName,
                            'title_en'  => $item->grup_induk_en ?? null,
                            'children'  => [],
                        ];
                    }
                    $groups[$parentName]['children'][] = $item;
                } else {
                    $groups['__standalone_' . $item->id] = [
                        'type'      => 'standalone',
                        'title_ind' => $item->item_ind,
                        'title_en'  => $item->item_en ?? null,
                        'item'      => $item,
                        'children'  => [$item],
                    ];
                }
            }
        }

        return [
            'max_depth'   => $maxDepth,
            'has_groups'  => $hasGroupHeaders,
            'header_rows' => $headerRows,
            'groups'      => array_values($groups),
            'flat_items'  => $items,
        ];
    }

    // =========================================================================
    // 2. DIMENSI BARIS (BARIS BERTINGKAT / HIERARKIS & INDENTASI)
    // =========================================================================

    public function getBarisKelompokAll(): array
    {
        return $this->db->table('m_baris_kelompok k')
            ->select('k.*, COUNT(i.id) AS total_items')
            ->join('m_baris_item i', 'k.id = i.id_kelompok', 'left')
            ->groupBy('k.id')
            ->orderBy('k.id', 'DESC')
            ->get()
            ->getResult();
    }

    public function getBarisKelompok(int $id): ?object
    {
        return $this->db->table('m_baris_kelompok')
            ->where('id', $id)
            ->get()
            ->getRow();
    }

    public function saveBarisKelompok(array $data, ?int $id = null): int
    {
        $now = date('Y-m-d H:i:s');
        $builder = $this->db->table('m_baris_kelompok');

        if (!empty($id)) {
            $data['updated_at'] = $now;
            $builder->where('id', $id)->update($data);
            return $id;
        } else {
            $data['created_at'] = $now;
            $data['updated_at'] = $now;
            $builder->insert($data);
            return (int)$this->db->insertID();
        }
    }

    public function deleteBarisKelompok(int $id): bool
    {
        $this->db->transStart();
        $this->db->table('m_baris_item')->where('id_kelompok', $id)->delete();
        $this->db->table('m_baris_kelompok')->where('id', $id)->delete();
        $this->db->transComplete();
        return $this->db->transStatus();
    }

    public function getBarisItems(int $id_kelompok): array
    {
        return $this->db->table('m_baris_item')
            ->where('id_kelompok', $id_kelompok)
            ->orderBy('no_urut', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResult();
    }

    public function getBarisCounts(): array
    {
        $rows = $this->db->table('m_baris_item')
            ->select('id_kelompok, COUNT(*) as total')
            ->groupBy('id_kelompok')
            ->get()
            ->getResult();
        $map = [];
        foreach ($rows as $r) {
            $map[(int)$r->id_kelompok] = (int)$r->total;
        }
        return $map;
    }

    public function getBarisPipeCounts(): array
    {
        $rows = $this->db->table('m_baris_item')
            ->select('id_kelompok, COUNT(*) as total_pipe')
            ->like('nama_baris_ind', '||')
            ->groupBy('id_kelompok')
            ->get()
            ->getResult();
        $map = [];
        foreach ($rows as $r) {
            $map[(int)$r->id_kelompok] = (int)$r->total_pipe;
        }
        return $map;
    }

    public function getBarisTree(int $id_kelompok): array
    {
        return $this->getBarisItems($id_kelompok);
    }

    public function syncBarisItems(int $id_kelompok, array $items): bool
    {
        $this->db->transStart();

        $builder = $this->db->table('m_baris_item');

        // 1. Ambil seluruh data baris existing untuk kelompok ini
        $existingRows = $builder->where('id_kelompok', $id_kelompok)
            ->orderBy('no_urut', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $existingById = [];
        foreach ($existingRows as $row) {
            $existingById[(int)$row['id']] = $row;
        }

        // Kumpulkan ID existing yang sudah diklaim secara eksplisit oleh item yang membawa db_id / id
        $explicitClaimedIds = [];
        foreach ($items as $item) {
            $candId = (int)($item['db_id'] ?? ($item['id'] ?? 0));
            if ($candId > 0 && isset($existingById[$candId])) {
                $explicitClaimedIds[$candId] = true;
            }
        }

        // Siapkan pool ID existing yang BELUM diklaim untuk pencocokan fallback nama
        $availableByName = [];
        foreach ($existingRows as $row) {
            $rowId = (int)$row['id'];
            if (!isset($explicitClaimedIds[$rowId])) {
                $norm = mb_strtolower(trim($row['nama_baris_ind']));
                $availableByName[$norm][] = $rowId;
            }
        }

        if (empty($items)) {
            if (!empty($existingById)) {
                $deleteIds = array_keys($existingById);
                $hasDataCount = $this->db->table('t_nilai_dinamis')
                    ->whereIn('id_baris_item', $deleteIds)
                    ->where('(nilai IS NOT NULL OR simbol IS NOT NULL)', null, false)
                    ->countAllResults();

                if ($hasDataCount > 0) {
                    $this->db->transRollback();
                    throw new \RuntimeException("Gagal mengosongkan kelompok baris: Terdapat {$hasDataCount} data nilai pada tabel dinamis yang menggunakan baris ini. Kosongkan nilai tabel terlebih dahulu.");
                }

                $this->db->table('m_baris_item')->whereIn('id', $deleteIds)->delete();
                $this->db->table('t_nilai_dinamis')->whereIn('id_baris_item', $deleteIds)->delete();
            }
            $this->db->transComplete();
            return $this->db->transStatus();
        }

        $now = date('Y-m-d H:i:s');
        $keptIds = [];
        $no = 1;

        foreach ($items as $item) {
            $nama_ind = trim($item['nama_baris_ind'] ?? '');
            $nama_en  = trim($item['nama_baris_en'] ?? '');

            if ($nama_ind === '') {
                continue;
            }

            $level_indentasi = (int)($item['level_indentasi'] ?? ($item['level'] ?? 0));
            $tipe_baris = $item['tipe_baris'] ?? '';
            $validTypes = ['kategori', 'data', 'subtotal', 'total'];
            
            // Evaluasi tipe baris cerdas & hormati penandaan is_total / tipe_baris dari pengguna
            $is_user_total = (!empty($item['is_total']) || $tipe_baris === 'total');
            $detectedTipe  = $this->detectTipeBaris($nama_ind, $level_indentasi);

            if (!empty($tipe_baris) && in_array($tipe_baris, $validTypes, true)) {
                // Prioritas tertinggi: pertahankan tipe fungsional yang eksplisit dipilih pengguna
                if (!empty($item['is_total']) && $tipe_baris !== 'data' && $tipe_baris !== 'kategori') {
                    $tipe_baris = 'total';
                }
            } elseif ($is_user_total || $detectedTipe === 'total') {
                $tipe_baris = 'total';
            } else {
                $tipe_baris = $detectedTipe;
            }

            $is_bold = !empty($item['is_bold']) ? 1 : ($tipe_baris === 'total' || $tipe_baris === 'kategori' ? 1 : 0);
            $noUrut  = (int)($item['no_urut'] ?? $no);

            // Deteksi pencocokan item existing agar ID baris TIDAK BERUBAH:
            // Prioritas 1: Kecocokan eksplisit db_id / id dari client (dan belum digunakan di batch ini)
            // Prioritas 2: Kecocokan nama_baris_ind dari pool ID yang belum terpakai
            $matchedId = null;
            $candidateId = (int)($item['db_id'] ?? ($item['id'] ?? 0));
            if ($candidateId > 0 && isset($existingById[$candidateId]) && !in_array($candidateId, $keptIds, true)) {
                $matchedId = $candidateId;
            } else {
                $norm = mb_strtolower($nama_ind);
                if (!empty($availableByName[$norm])) {
                    $matchedId = array_shift($availableByName[$norm]);
                }
            }

            $rowPayload = [
                'id_kelompok'     => $id_kelompok,
                'no_urut'         => $noUrut,
                'nama_baris_ind'  => $nama_ind,
                'nama_baris_en'   => $nama_en !== '' ? $nama_en : null,
                'tipe_baris'      => $tipe_baris,
                'level_indentasi' => $level_indentasi,
                'is_bold'         => $is_bold,
                'updated_at'      => $now,
            ];

            if ($matchedId !== null && isset($existingById[$matchedId])) {
                // UPDATE baris yang sudah ada (Pertahankan ID agar t_nilai_dinamis TIDAK PUTUS!)
                $this->db->table('m_baris_item')->where('id', $matchedId)->update($rowPayload);
                $keptIds[] = $matchedId;
            } else {
                // INSERT baris baru (Dapat ID baru)
                $rowPayload['created_at'] = $now;
                $this->db->table('m_baris_item')->insert($rowPayload);
                $newId = (int)$this->db->insertID();
                $keptIds[] = $newId;
            }

            $no++;
        }

        // Hapus HANYA baris-baris yang memang dibuang oleh pengguna
        $deleteIds = array_diff(array_keys($existingById), $keptIds);
        if (!empty($deleteIds)) {
            $hasDataCount = $this->db->table('t_nilai_dinamis')
                ->whereIn('id_baris_item', $deleteIds)
                ->where('(nilai IS NOT NULL OR simbol IS NOT NULL)', null, false)
                ->countAllResults();

            if ($hasDataCount > 0) {
                $this->db->transRollback();
                throw new \RuntimeException("Gagal menyimpan perubahan: Terdapat {$hasDataCount} data nilai pada tabel dinamis yang menggunakan item baris yang dihapus. Kosongkan nilai tabel terlebih dahulu sebelum menghapus item baris ini.");
            }

            $this->db->table('m_baris_item')->whereIn('id', $deleteIds)->delete();
            $this->db->table('t_nilai_dinamis')->whereIn('id_baris_item', $deleteIds)->delete();
        }

        $this->db->transComplete();
        return $this->db->transStatus();
    }

    public function detectTipeBaris(string $namaInd, int $indent = 0, bool $hasChildren = false): string
    {
        $clean = trim(preg_replace('/^(\(?[A-Za-z0-9]+\)[\.\)]?|[A-Za-z0-9]+[\.\)]|[IVXLCDMivxlcdm]+[\.\)]|[–\-\•])\s+/', '', $namaInd));
        $lower = strtolower($clean);

        // 1. Cek pengecualian nama indikator/variabel statistik: "jumlah curah hujan", "jumlah hari hujan", dsb.
        if (strpos($lower, 'curah hujan') !== false || strpos($lower, 'hari hujan') !== false) {
            return 'data';
        }
        if (preg_match('/^jumlah\s+(curah|hari|penduduk|kasus|sekolah|guru|murid|jiwa|balita|kk|desa|kelurahan|sarana|penerima|armada|tindak|kejadian|korban|kelahiran|kematian|pasien|peserta|tenaga)/i', $lower)) {
            return 'data';
        }

        // 2. Grand Total: Jawa Tengah, Produk Domestik Regional Bruto (PDRB), Jumlah, Total, dsb.
        $totalTerms = [
            'jumlah', 'total', 'grand total', 'grandtotal', 
            'jumlah total', 'jumlah seluruhnya', 'total seluruhnya', 
            'produk domestik regional bruto', 'pdrb', 
            'gross regional domestic product', 'grdp', 'all'
        ];
        $base = trim(explode('/', explode('(', $lower)[0])[0]);

        if (
            $lower === 'jawa tengah' || 
            strpos($lower, 'jawa tengah') === 0 || 
            $lower === 'provinsi jawa tengah' || 
            $lower === 'prov. jawa tengah' || 
            $lower === 'central java' ||
            strpos($lower, 'produk domestik regional bruto') === 0 ||
            strpos($lower, 'pdrb') === 0 ||
            strpos($lower, 'gross regional domestic product') === 0 ||
            strpos($lower, 'grdp') === 0 ||
            in_array($lower, $totalTerms, true) || 
            in_array($base, $totalTerms, true) ||
            preg_match('/^(jumlah|total|grand\s*total)\s*(\/|\/\/)\s*(total|grand\s*total|jumlah)$/i', $lower)
        ) {
            return 'total';
        }

        // 3. Subtotal
        if (
            $base === 'subtotal' || $base === 'sub total' || $base === 'sub-total' || 
            strpos($lower, 'subtotal') === 0 || strpos($lower, 'sub total') === 0 ||
            strpos($lower, 'sub jumlah') === 0 || strpos($lower, 'sub-jumlah') === 0 ||
            strpos($base, 'jumlah ') === 0 || strpos($base, 'total ') === 0
        ) {
            return 'subtotal';
        }

        // 4. Kategori (Pembatas Bab/Kategori - khusus pembatas wilayah Kabupaten/Kota atau banner judul murni)
        if ($lower === 'kabupaten' || $lower === 'kota') {
            return 'kategori';
        }

        return 'data';
    }

    /**
     * Sinkronisasi item baris dari array tree manager (menjaga flag is_total yang dipilih pengguna)
     */
    public function syncBarisFromTreeItems(int $id_kelompok, array $treeItems): bool
    {
        $items = [];
        $no = 1;
        $hasSub = false;

        foreach ($treeItems as $it) {
            $nama_ind = trim($it['ind'] ?? ($it['nama_baris_ind'] ?? ''));
            $nama_en  = trim($it['en'] ?? ($it['nama_baris_en'] ?? ''));
            if ($nama_ind === '') {
                continue;
            }

            $lvl = (int)($it['level'] ?? ($it['level_indentasi'] ?? 0));
            if ($lvl > 0) {
                $hasSub = true;
            }
            $is_total = !empty($it['is_total']) || (($it['tipe_baris'] ?? '') === 'total');

            $items[] = [
                'db_id'           => !empty($it['db_id']) ? (int)$it['db_id'] : null,
                'nama_baris_ind'  => $nama_ind,
                'nama_baris_en'   => !empty($nama_en) ? $nama_en : null,
                'level_indentasi' => $lvl,
                'tipe_baris'      => $is_total ? 'total' : ($it['tipe_baris'] ?? 'data'),
                'is_total'        => $is_total ? 1 : 0,
                'no_urut'         => $no++,
            ];
        }

        $res = $this->syncBarisItems($id_kelompok, $items);

        // Jika memiliki sub-baris (hierarki level > 0), pastikan judul_sub_baris_ind terisi
        if ($res && $hasSub) {
            $kelompok = $this->db->table('m_baris_kelompok')->where('id', $id_kelompok)->get()->getRow();
            if ($kelompok && empty(trim((string)$kelompok->judul_sub_baris_ind))) {
                $this->db->table('m_baris_kelompok')->where('id', $id_kelompok)->update([
                    'judul_sub_baris_ind' => 'Satuan',
                    'judul_sub_baris_en'  => 'Unit',
                    'updated_at'          => date('Y-m-d H:i:s')
                ]);
            }
        }

        return $res;
    }

    public function parseBarisFromText(int $id_kelompok, string $text, string $text_en = ''): bool
    {
        $lines_ind = preg_split('/\r\n|\r|\n/', trim($text));
        $lines_en  = !empty($text_en) ? preg_split('/\r\n|\r|\n/', trim($text_en)) : [];
        $items = [];
        $no = 1;

        foreach ($lines_ind as $idx => $line) {
            $trimmed_ind = trim($line);
            if ($trimmed_ind === '') {
                continue;
            }

            $trimmed_en = isset($lines_en[$idx]) ? trim($lines_en[$idx]) : '';

            // Jika baris Indonesia mengandung separator '//'
            if (strpos($trimmed_ind, '//') !== false && empty($trimmed_en)) {
                $parts = array_map('trim', explode('//', $trimmed_ind, 2));
                $trimmed_ind = $parts[0];
                $trimmed_en  = $parts[1] ?? '';
            }

            $indent = 0;
            $nama_ind = $trimmed_ind;
            $nama_en  = $trimmed_en;

            // Hitung indentasi pada teks Indonesia
            if (strpos($trimmed_ind, '----') === 0) {
                $indent = 2;
                $nama_ind = trim(substr($trimmed_ind, 4));
            } elseif (strpos($trimmed_ind, '--') === 0) {
                $indent = 1;
                $nama_ind = trim(substr($trimmed_ind, 2));
            } elseif (preg_match('/^(\s+)/', $line, $matches)) {
                $spaceCount = strlen($matches[1]);
                $indent = $spaceCount >= 4 ? 2 : 1;
            }

            // Bersihkan indentasi pada teks English jika ada
            if (strpos($nama_en, '----') === 0) {
                $nama_en = trim(substr($nama_en, 4));
            } elseif (strpos($nama_en, '--') === 0) {
                $nama_en = trim(substr($nama_en, 2));
            }

            $items[] = [
                'nama_baris_ind'  => $nama_ind,
                'nama_baris_en'   => !empty($nama_en) ? $nama_en : null,
                'level_indentasi' => $indent,
                'no_urut'         => $no++,
            ];
        }

        return $this->syncBarisItems($id_kelompok, $items);
    }

    // =========================================================================
    // 3. DIMENSI PERIODE WAKTU (TAHUN / BULAN)
    // =========================================================================

    public function getPeriodeKelompokAll(): array
    {
        return $this->db->table('m_periode_kelompok k')
            ->select('k.*, COUNT(i.id) AS total_items')
            ->join('m_periode_item i', 'k.id = i.id_kelompok', 'left')
            ->whereIn('k.kategori_periode', ['standar', 'kustom'])
            ->groupBy('k.id')
            ->orderBy("FIELD(k.kategori_periode, 'standar', 'kustom')", '', false)
            ->orderBy('k.id', 'ASC')
            ->get()
            ->getResult();
    }

    public function getPeriodeKelompokWithItems(): array
    {
        $kelompoks = $this->getPeriodeKelompokAll();
        if (empty($kelompoks)) {
            return [];
        }
        $ids = array_map(fn($k) => (int)$k->id, $kelompoks);
        $allItems = $this->db->table('m_periode_item')
            ->whereIn('id_kelompok', $ids)
            ->orderBy('no_urut', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResult();
        $grouped = [];
        foreach ($allItems as $item) {
            $grouped[(int)$item->id_kelompok][] = $item;
        }
        foreach ($kelompoks as $k) {
            $k->items = $grouped[(int)$k->id] ?? [];
        }
        return $kelompoks;
    }

    public function getPeriodeKelompok(int $id): ?object
    {
        return $this->db->table('m_periode_kelompok')
            ->where('id', $id)
            ->get()
            ->getRow();
    }

    public function savePeriodeKelompok(array $data, ?int $id = null): int
    {
        $now = date('Y-m-d H:i:s');
        $builder = $this->db->table('m_periode_kelompok');

        if (!empty($id)) {
            $data['updated_at'] = $now;
            $builder->where('id', $id)->update($data);
            return $id;
        } else {
            $data['created_at'] = $now;
            $data['updated_at'] = $now;
            $builder->insert($data);
            return (int)$this->db->insertID();
        }
    }

    public function deletePeriodeKelompok(int $id): bool
    {
        $row = $this->getPeriodeKelompok($id);
        if ($row && isset($row->kategori_periode) && $row->kategori_periode === 'standar') {
            return false;
        }

        $this->db->transStart();
        $this->db->table('m_periode_item')->where('id_kelompok', $id)->delete();
        $this->db->table('m_periode_kelompok')->where('id', $id)->delete();
        $this->db->transComplete();
        return $this->db->transStatus();
    }

    public function getPeriodeItems(int $id_kelompok): array
    {
        return $this->db->table('m_periode_item')
            ->where('id_kelompok', $id_kelompok)
            ->orderBy('no_urut', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResult();
    }

    public function getPeriodeCounts(): array
    {
        $rows = $this->db->table('m_periode_item')
            ->select('id_kelompok, COUNT(*) as total')
            ->groupBy('id_kelompok')
            ->get()
            ->getResult();
        $map = [];
        foreach ($rows as $r) {
            $map[(int)$r->id_kelompok] = (int)$r->total;
        }
        return $map;
    }

    /**
     * Sinkronisasi item periode dari array tree builder
     * Mempertahankan db_id agar relasi t_nilai_dinamis tetap utuh saat edit teks/typo periode
     */
    public function syncPeriodeFromTreeItems(int $id_kelompok, array $treeItems): bool
    {
        $items = [];
        $no = 1;
        foreach ($treeItems as $it) {
            $nama_ind = trim($it['ind'] ?? ($it['nama_periode_ind'] ?? ''));
            $nama_en  = trim($it['en'] ?? ($it['nama_periode_en'] ?? ''));
            if ($nama_ind === '') {
                continue;
            }

            $items[] = [
                'db_id'            => !empty($it['db_id']) ? (int)$it['db_id'] : null,
                'nama_periode_ind' => $nama_ind,
                'nama_periode_en'  => $nama_en !== '' ? $nama_en : null,
                'no_urut'          => $no++,
            ];
        }

        return $this->syncPeriodeItems($id_kelompok, $items);
    }

    public function syncPeriodeItems(int $id_kelompok, array $items): bool
    {
        $this->db->transStart();

        $existingRows = $this->db->table('m_periode_item')
            ->where('id_kelompok', $id_kelompok)
            ->orderBy('no_urut', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $existingById = [];
        foreach ($existingRows as $row) {
            $existingById[(int)$row['id']] = $row;
        }

        // Kumpulkan ID existing yang sudah diklaim secara eksplisit oleh item yang memiliki db_id / id
        $explicitClaimedIds = [];
        foreach ($items as $item) {
            $candId = (int)($item['db_id'] ?? ($item['id'] ?? 0));
            if ($candId > 0 && isset($existingById[$candId])) {
                $explicitClaimedIds[$candId] = true;
            }
        }

        // Siapkan pool ID existing yang BELUM diklaim untuk pencocokan fallback nama
        $availableByName = [];
        foreach ($existingRows as $row) {
            $rowId = (int)$row['id'];
            if (!isset($explicitClaimedIds[$rowId])) {
                $norm = mb_strtolower(trim($row['nama_periode_ind']));
                $availableByName[$norm][] = $rowId;
            }
        }

        if (empty($items)) {
            if (!empty($existingById)) {
                $deleteIds = array_keys($existingById);
                $hasDataCount = $this->db->table('t_nilai_dinamis')
                    ->whereIn('id_periode_item', $deleteIds)
                    ->where('(nilai IS NOT NULL OR simbol IS NOT NULL)', null, false)
                    ->countAllResults();

                if ($hasDataCount > 0) {
                    $this->db->transRollback();
                    throw new \RuntimeException("Gagal mengosongkan kelompok periode: Terdapat {$hasDataCount} data nilai pada tabel dinamis yang menggunakan kelompok periode ini. Kosongkan nilai tabel terlebih dahulu.");
                }

                $this->db->table('m_periode_item')->whereIn('id', $deleteIds)->delete();
                $this->db->table('t_nilai_dinamis')->whereIn('id_periode_item', $deleteIds)->delete();
            }
            $this->db->transComplete();
            return $this->db->transStatus();
        }

        $now = date('Y-m-d H:i:s');
        $keptIds = [];
        $no = 1;

        foreach ($items as $item) {
            $nama_ind = trim($item['nama_periode_ind'] ?? '');
            $nama_en  = trim($item['nama_periode_en'] ?? '');

            if ($nama_ind === '') {
                continue;
            }

            $matchedId = null;
            $candidateId = (int)($item['db_id'] ?? ($item['id'] ?? 0));
            if ($candidateId > 0 && isset($existingById[$candidateId]) && !in_array($candidateId, $keptIds, true)) {
                $matchedId = $candidateId;
            } else {
                $norm = mb_strtolower($nama_ind);
                if (!empty($availableByName[$norm])) {
                    $matchedId = array_shift($availableByName[$norm]);
                }
            }

            $payload = [
                'id_kelompok'      => $id_kelompok,
                'nama_periode_ind' => $nama_ind,
                'nama_periode_en'  => $nama_en !== '' ? $nama_en : null,
                'no_urut'          => (int)($item['no_urut'] ?? $no),
                'updated_at'       => $now,
            ];

            if ($matchedId !== null && isset($existingById[$matchedId])) {
                $this->db->table('m_periode_item')->where('id', $matchedId)->update($payload);
                $keptIds[] = $matchedId;
            } else {
                $payload['created_at'] = $now;
                $this->db->table('m_periode_item')->insert($payload);
                $keptIds[] = (int)$this->db->insertID();
            }

            $no++;
        }

        $deleteIds = array_diff(array_keys($existingById), $keptIds);
        if (!empty($deleteIds)) {
            $hasDataCount = $this->db->table('t_nilai_dinamis')
                ->whereIn('id_periode_item', $deleteIds)
                ->where('(nilai IS NOT NULL OR simbol IS NOT NULL)', null, false)
                ->countAllResults();

            if ($hasDataCount > 0) {
                $this->db->transRollback();
                throw new \RuntimeException("Gagal menyimpan perubahan: Terdapat {$hasDataCount} data nilai pada tabel dinamis yang menggunakan item periode yang dihapus. Kosongkan nilai tabel terlebih dahulu sebelum menghapus item periode ini.");
            }

            $this->db->table('m_periode_item')->whereIn('id', $deleteIds)->delete();
            $this->db->table('t_nilai_dinamis')->whereIn('id_periode_item', $deleteIds)->delete();
        }

        $this->db->transComplete();
        return $this->db->transStatus();
    }

    public function generatePeriodeYearRange(int $id_kelompok, int $startYear, int $endYear, string $order = 'ASC'): bool
    {
        $years = range($startYear, $endYear);
        if (strtoupper($order) === 'DESC') {
            rsort($years);
        } else {
            sort($years);
        }

        $items = [];
        $no = 1;
        foreach ($years as $year) {
            $items[] = [
                'nama_periode_ind' => (string)$year,
                'nama_periode_en'  => null,
                'no_urut'          => $no++,
            ];
        }

        return $this->syncPeriodeItems($id_kelompok, $items);
    }

    public function parsePeriodeFromText(int $id_kelompok, string $text_ind, string $text_en = ''): bool
    {
        $splitPattern = '/\r\n|\r|\n/';
        if (strpos($text_ind, "\n") === false && strpos($text_ind, ',') !== false) {
            $splitPattern = '/,/';
        }

        $lines_ind = preg_split($splitPattern, trim($text_ind));
        $lines_en  = !empty($text_en) ? preg_split($splitPattern, trim($text_en)) : [];
        $items = [];
        $no = 1;

        foreach ($lines_ind as $idx => $part) {
            $trimmed_ind = trim($part);
            if ($trimmed_ind === '') {
                continue;
            }

            $trimmed_en = isset($lines_en[$idx]) ? trim($lines_en[$idx]) : '';

            // Cek jika teks Indonesia mengandung pemisah dwibahasa '//'
            if (strpos($trimmed_ind, '//') !== false && empty($trimmed_en)) {
                $parts_lang = array_map('trim', explode('//', $trimmed_ind, 2));
                $trimmed_ind = $parts_lang[0];
                $trimmed_en  = $parts_lang[1] ?? '';
            }

            $items[] = [
                'nama_periode_ind' => $trimmed_ind,
                'nama_periode_en'  => $trimmed_en !== '' ? $trimmed_en : null,
                'no_urut'          => $no++,
            ];
        }

        return $this->syncPeriodeItems($id_kelompok, $items);
    }

    // =========================================================================
    // 4. PERAKITAN INDIKATOR TABEL (GENERATOR UTAMA)
    // =========================================================================

    public function getIndikatorAll(): array
    {
        return $this->db->table('m_indikator_tabel')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResult();
    }

    public function getIndikator(int $id): ?object
    {
        return $this->find($id);
    }

    public function getTableFullConfig(int $id_indikator): ?object
    {
        $indikator = $this->find($id_indikator);
        if (!$indikator) {
            return null;
        }

        // 1. Dimensi Kolom (Karakteristik)
        $indikator->karakteristik_kelompok = $this->getKarakteristikKelompok((int)$indikator->id_karakteristik_kelompok);
        $indikator->kolom_items = $this->getKarakteristikItems((int)$indikator->id_karakteristik_kelompok);
        $indikator->kolom_structure = $this->buildColumnStructure($indikator->kolom_items);

        // 2. Dimensi Baris
        $indikator->baris_kelompok = $this->getBarisKelompok((int)$indikator->id_baris_kelompok);
        $indikator->baris_items = $this->getBarisItems((int)$indikator->id_baris_kelompok);

        // 3. Dimensi Periode
        $indikator->periode_kelompok = $this->getPeriodeKelompok((int)$indikator->id_periode_kelompok);
        $indikator->periode_items = $this->getPeriodeItems((int)$indikator->id_periode_kelompok);

        // 4. Detail relasi tabel DDA (m_list_tabel)
        $indikator->tahun_tabel = null;
        if (!empty($indikator->id_tabel)) {
            $indikator->tahun_tabel = $this->db->table('m_list_tabel')
                ->where('id', $indikator->id_tabel)
                ->get()
                ->getRow();
        }

        return $indikator;
    }

    public function getByTahunTabel(int $id_tabel): ?object
    {
        $indikator = $this->where('id_tabel', $id_tabel)->first();
        if ($indikator) {
            return $this->getTableFullConfig((int)$indikator->id);
        }
        return null;
    }

    public function linkToTahunTabel(int $id_indikator, int $id_tabel): bool
    {
        $id_tabel = (int)$id_tabel;
        $this->update($id_indikator, ['id_tabel' => $id_tabel]);
        $this->db->table('m_list_tabel')
            ->where('id', $id_tabel)
            ->update(['jenis_sumber' => 'dinamis']);

        return true;
    }

    // =========================================================================
    // 5. NILAI DATA MATRIKS DINAMIS (t_nilai_dinamis)
    // =========================================================================

    public function getMatrixLookup(int $id_indikator, ?int $maxDataYear = null, ?string $unitkerjaFilter = null): array
    {
        $builder = $this->db->table('t_nilai_dinamis')
            ->where('id_indikator', $id_indikator);

        $filterMode = trim((string)$unitkerjaFilter);
        $isSpecificUnitkerja = ($filterMode !== '' && strtoupper($filterMode) !== 'SUM');
        if ($isSpecificUnitkerja) {
            $builder->where('id_unitkerja', $filterMode);
        }

        $rows = $builder
            ->orderBy('tahun_data', 'ASC')
            ->orderBy("COALESCE(updated_at, created_at, '1970-01-01 00:00:00')", 'ASC', false)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResult();

        // Agregasi per koordinat (tahun_data, baris, karakteristik, periode) agar mendukung penjumlahan multi-instansi
        $grouped = [];
        foreach ($rows as $row) {
            $pItem = (int)$row->id_periode_item;
            $thData = (int)$row->tahun_data;
            if ($maxDataYear !== null && $thData > 0 && $thData > $maxDataYear) {
                continue;
            }
            $coordKey = "{$thData}_{$row->id_baris_item}_{$row->id_karakteristik_item}_{$pItem}";
            if (!isset($grouped[$coordKey])) {
                $grouped[$coordKey] = [
                    'id'          => $row->id,
                    'tahun_data'  => $thData,
                    'b'           => (int)$row->id_baris_item,
                    'c'           => (int)$row->id_karakteristik_item,
                    'p'           => $pItem,
                    'has_numeric' => false,
                    'sum'         => 0.0,
                    'simbol'      => null,
                ];
            }

            if ($row->nilai !== null && $row->nilai !== '') {
                $grouped[$coordKey]['sum'] += (float)$row->nilai;
                $grouped[$coordKey]['has_numeric'] = true;
                $grouped[$coordKey]['simbol'] = null;
            } elseif (!$grouped[$coordKey]['has_numeric']) {
                $sym = trim((string)($row->simbol ?? ''));
                if ($sym !== '') {
                    $grouped[$coordKey]['simbol'] = $sym;
                }
            }
        }

        $lookup = [];
        foreach ($grouped as $g) {
            $pItem = $g['p'];
            $thData = $g['tahun_data'];
            $cellData = [
                'id'         => $g['id'],
                'tahun_data' => $thData,
                'nilai'      => $g['has_numeric'] ? $g['sum'] : null,
                'simbol'     => $g['has_numeric'] ? null : $g['simbol'],
            ];
            $key = "{$g['b']}_{$g['c']}_{$pItem}";
            $lookup[$key] = $cellData;

            if ($pItem === 0 && $thData > 0) {
                $keyYear = "{$g['b']}_{$g['c']}_{$thData}";
                $lookup[$keyYear] = $cellData;
            } elseif ($pItem > 0 && $thData > 0) {
                $compP = ($thData * 100000) + $pItem;
                $keyComp = "{$g['b']}_{$g['c']}_{$compP}";
                $lookup[$keyComp] = $cellData;
            }
        }

        return $lookup;
    }

    public function batchUpsertNilai(int $id_indikator, array $cells, ?int $tahun_data = null, string $idUnitkerja = '', bool $skipShadowCleanup = false): int
    {
        if (empty($cells)) {
            return 0;
        }

        $idUnitkerja = trim($idUnitkerja);
        $defaultTahun = $tahun_data ?: (int)(session()->get('admin_ta') ?: session()->get('tahun') ?: date('Y'));
        $now = date('Y-m-d H:i:s');
        $chunks = array_chunk($cells, 500);
        $totalAffected = 0;

        $this->db->transStart();

        foreach ($chunks as $chunk) {
            $values = [];
            $params = [];

            foreach ($chunk as $c) {
                $tahunCell = isset($c['tahun_data']) && (int)$c['tahun_data'] > 0 ? (int)$c['tahun_data'] : $defaultTahun;
                $idBaris = (int)($c['id_baris_item'] ?? 0);
                $idKarakteristik = (int)($c['id_karakteristik_item'] ?? 0);
                $idPeriode = (int)($c['id_periode_item'] ?? 0);

                $nilai = isset($c['nilai']) && $c['nilai'] !== '' && $c['nilai'] !== null ? (float)$c['nilai'] : null;
                $simbol = !empty($c['simbol']) ? trim($c['simbol']) : null;
                $desimal = isset($c['jumlah_desimal']) && $c['jumlah_desimal'] !== null ? (int)$c['jumlah_desimal'] : null;

                $values[] = "(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $params[] = $id_indikator;
                $params[] = $tahunCell;
                $params[] = $idBaris;
                $params[] = $idKarakteristik;
                $params[] = $idPeriode;
                $params[] = $idUnitkerja;
                $params[] = $nilai;
                $params[] = $simbol;
                $params[] = $desimal;
                $params[] = $now;
                $params[] = $now;
            }

            $sql = "INSERT INTO t_nilai_dinamis 
                    (id_indikator, tahun_data, id_baris_item, id_karakteristik_item, id_periode_item, id_unitkerja, nilai, simbol, jumlah_desimal, created_at, updated_at)
                    VALUES " . implode(', ', $values) . "
                    ON DUPLICATE KEY UPDATE 
                        nilai = VALUES(nilai),
                        simbol = VALUES(simbol),
                        jumlah_desimal = VALUES(jumlah_desimal),
                        updated_at = VALUES(updated_at)";

            $this->db->query($sql, $params);
            $totalAffected += count($chunk);

            // Bersihkan baris kembar bayangan secara bulk per chunk (dilewati jika saveNilaiBatch sudah menghapus tahun terkait)
            if (!$skipShadowCleanup) {
                $shadowByTahunZero = [];
                $shadowByTahunSelf = [];
                foreach ($chunk as $c) {
                    $tahunCell = isset($c['tahun_data']) && (int)$c['tahun_data'] > 0 ? (int)$c['tahun_data'] : $defaultTahun;
                    $idBaris = (int)($c['id_baris_item'] ?? 0);
                    $idKarakteristik = (int)($c['id_karakteristik_item'] ?? 0);
                    $idPeriode = (int)($c['id_periode_item'] ?? 0);
                    if ($tahunCell >= 1900 && $tahunCell <= 2100) {
                        if ($idPeriode === 0) {
                            $shadowByTahunSelf[$tahunCell][] = [$idBaris, $idKarakteristik];
                        } elseif ($idPeriode === $tahunCell) {
                            $shadowByTahunZero[$tahunCell][] = [$idBaris, $idKarakteristik];
                        }
                    }
                }
                foreach ($shadowByTahunSelf as $tCell => $pairs) {
                    $placeholders = implode(', ', array_fill(0, count($pairs), '(?, ?)'));
                    $delParams = [$id_indikator, $tCell, $tCell, $idUnitkerja];
                    foreach ($pairs as $pair) {
                        $delParams[] = $pair[0];
                        $delParams[] = $pair[1];
                    }
                    $this->db->query(
                        "DELETE FROM t_nilai_dinamis WHERE id_indikator = ? AND tahun_data = ? AND id_periode_item = ? AND id_unitkerja = ? AND (id_baris_item, id_karakteristik_item) IN ({$placeholders})",
                        $delParams
                    );
                }
                foreach ($shadowByTahunZero as $tCell => $pairs) {
                    $placeholders = implode(', ', array_fill(0, count($pairs), '(?, ?)'));
                    $delParams = [$id_indikator, $tCell, $idUnitkerja];
                    foreach ($pairs as $pair) {
                        $delParams[] = $pair[0];
                        $delParams[] = $pair[1];
                    }
                    $this->db->query(
                        "DELETE FROM t_nilai_dinamis WHERE id_indikator = ? AND tahun_data = ? AND id_periode_item = 0 AND id_unitkerja = ? AND (id_baris_item, id_karakteristik_item) IN ({$placeholders})",
                        $delParams
                    );
                }
            }
        }

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            throw new \RuntimeException("Gagal menyimpan data nilai sel ke database. Transaksi dibatalkan (rollback).");
        }

        return $totalAffected;
    }

    /**
     * Simpan data nilai per tahun input secara aman:
     * 1. Hanya menghapus/menimpa data pada (id_indikator, tahun_data, id_unitkerja) tertentu
     * 2. Menjaga data tahun historis dan kontributor lain tetap 100% utuh
     * 3. Otomatis memperbarui tahun_tampil di m_indikator_tabel
     * 4. Otomatis upsert t_status_tahunan dengan status is_periksa = 1
     */
    public function saveNilaiBatch(int $id_indikator, array $cells, ?int $tahun_data = null, string $idUnitkerja = ''): int
    {
        if (empty($cells)) {
            return 0;
        }

        $idUnitkerja = trim($idUnitkerja);

        // Filter sel yang benar-benar memiliki nilai numerik atau simbol statistik BPS
        $filledCells = array_filter($cells, function ($c) {
            return (isset($c['nilai']) && $c['nilai'] !== '' && $c['nilai'] !== null) || (!empty($c['simbol']));
        });

        // Jika seluruh sel kosong (0 data), batalkan penyimpanan agar tidak menghapus data lama dan tidak menyimpan null
        if (empty($filledCells)) {
            return 0;
        }

        if ($tahun_data === null || $tahun_data <= 0) {
            $tahun_data = isset($cells[0]['tahun_data']) ? (int)$cells[0]['tahun_data'] : (int)(session()->get('admin_ta') ?: session()->get('tahun') ?: date('Y'));
        }

        $this->db->transStart();

        // 1. Hapus hanya data sel untuk (tahun_data, id_unitkerja) ini saja
        $this->db->table('t_nilai_dinamis')
            ->where('id_indikator', $id_indikator)
            ->where('tahun_data', $tahun_data)
            ->where('id_unitkerja', $idUnitkerja)
            ->delete();

        // 2. Insert sel baru (skip shadow cleanup per sel karena data tahun & unitkerja ini baru saja dibersihkan di langkah 1)
        $affected = $this->batchUpsertNilai($id_indikator, $cells, $tahun_data, $idUnitkerja, true);

        // 3. Mutakhirkan tahun_tampil pada m_indikator_tabel
        $indRow = $this->db->table('m_indikator_tabel')
            ->select('id, id_tabel, tahun_tampil')
            ->where('id', $id_indikator)
            ->get()->getRow();

        if ($indRow) {
            $curTahunList = [];
            if (!empty($indRow->tahun_tampil)) {
                $curTahunList = array_filter(array_map('intval', explode(',', $indRow->tahun_tampil)));
            }
            if (!in_array($tahun_data, $curTahunList, true)) {
                $curTahunList[] = $tahun_data;
                sort($curTahunList);
                $this->db->table('m_indikator_tabel')
                    ->where('id', $id_indikator)
                    ->update(['tahun_tampil' => implode(',', $curTahunList)]);
            }

            // 4. Upsert ke t_status_tahunan untuk (id_tabel, tahun DDA, id_unitkerja)
            if (!empty($indRow->id_tabel)) {
                $uploaderName = (PHP_SAPI !== 'cli' && function_exists('session')) 
                    ? (session()->get('admin_nama') ?: (session()->get('admin_user') ?: 'Walidata'))
                    : 'Walidata';
                $catatan = "Diunggah via Excel oleh {$uploaderName} pada " . date('d/m/Y H:i');

                $activeTa = (PHP_SAPI !== 'cli' && function_exists('session')) ? (int)(session()->get('admin_ta') ?: 0) : 0;
                $tahunDda = ($activeTa > 0 && $activeTa === ((int)$tahun_data + 1)) ? $activeTa : ((int)$tahun_data + 1);

                $this->upsertStatusTahunan((int)$indRow->id_tabel, $tahunDda, [
                    'is_periksa'      => 1,
                    'is_confirm'      => '2',
                    'catatan_periksa' => $catatan,
                ], $idUnitkerja);
            }
        }

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            throw new \RuntimeException("Gagal menyimpan data nilai batch ke database. Transaksi dibatalkan (rollback).");
        }

        return $affected;
    }

    public function clearNilai(int $id_indikator): bool
    {
        return $this->db->table('t_nilai_dinamis')
            ->where('id_indikator', $id_indikator)
            ->delete();
    }

    // =========================================================================
    // 6. EKSPOR MATRIKS 2D UNTUK ENGINE MATCHING & VERIFIKASI PDF
    // =========================================================================

    /**
     * Mengekspor satu tabel dinamis berdasarkan id_tahun_tabel ke format grid 2D
     * yang langsung kompatibel dengan compare_table.py.
     */
    public function exportSingleDynamicTable(int $id_tahun_tabel, ?int $tahunAktif = null): ?array
    {
        $ctx = $this->resolveTableContext($id_tahun_tabel, $tahunAktif);
        $indikator = $ctx['indikator'] ?? null;
        if (!$indikator) {
            return null;
        }
        if (!empty($ctx['tahun_tabel'])) {
            $indikator->tahun = $ctx['tahun_tabel']->tahun;
            $indikator->no_tabel = $ctx['tahun_tabel']->no_tabel ?: $indikator->no_tabel;
            $indikator->master_judul_ind = $ctx['tahun_tabel']->judul_ind ?? ($indikator->judul_ind ?? '');
            $indikator->has_status_row_for_pub_year = !empty($ctx['tahun_tabel']->id_status_tahunan) ? 1 : 0;
            $indikator->has_status_for_pub_year = (
                (int)($ctx['tahun_tabel']->is_periksa ?? 0) === 1
                || (string)($ctx['tahun_tabel']->is_confirm ?? '0') !== '0'
                || (int)($ctx['tahun_tabel']->is_publish ?? 0) === 1
            ) ? 1 : 0;
        }
        if ($tahunAktif !== null) {
            $indikator->tahun = $tahunAktif;
        }

        return $this->buildDynamicTableExport($indikator);
    }

    /**
     * Mengekspor satu tabel dinamis untuk rentang tahun tertentu (dipakai oleh Export Excel Multi-Tabel).
     */
    public function exportDynamicTableForYearRange(int $idTabel, int $dariTahun, int $sampaiTahun): ?array
    {
        $ctx = $this->resolveTableContext($idTabel, $sampaiTahun + 1, true);
        $indikator = $ctx['indikator'] ?? null;
        if (!$indikator) {
            return null;
        }

        if ($dariTahun > $sampaiTahun) {
            [$dariTahun, $sampaiTahun] = [$sampaiTahun, $dariTahun];
        }

        $indikator->tahun = $sampaiTahun + 1;
        $indikator->tahun_tampil = implode(',', range($dariTahun, $sampaiTahun));
        $indikator->has_status_for_pub_year = 1;

        return $this->buildDynamicTableExport($indikator);
    }

    /**
     * Mengekspor seluruh tabel dinamis pada tahun tertentu sekaligus (keyed by id_tabel & id_tahun_tabel).
     */
    public function exportDynamicTablesForMatching(int $tahun): array
    {
        $indikators = $this->db->table('m_indikator_tabel i')
            ->select('i.*, m.id as id_tahun_tabel_resolved, COALESCE(t.tahun, ' . (int)$tahun . ') as tahun, CASE WHEN t.id IS NOT NULL THEN 1 ELSE 0 END as has_status_row_for_pub_year, CASE WHEN t.id IS NOT NULL AND (t.is_periksa = 1 OR t.is_confirm != \'0\' OR t.is_publish = 1) THEN 1 ELSE 0 END as has_status_for_pub_year, m.no_tabel as no_tabel, m.judul_ind as master_judul_ind, m.id as master_tabel_id', false)
            ->join('m_list_tabel m', 'm.id = i.id_tabel', 'inner')
            ->join('t_status_tahunan t', 't.id_tabel = m.id AND t.tahun = ' . (int)$tahun, 'left')
            ->where('(m.is_active = 1 OR m.is_active IS NULL)')
            ->where("(m.jenis_sumber IS NULL OR m.jenis_sumber != 'api_kominfo')", null, false)
            ->get()
            ->getResult();

        if (empty($indikators)) {
            return [];
        }

        $indIds = [];
        $karIds = [];
        $barIds = [];
        $perIds = [];
        foreach ($indikators as $ind) {
            $indIds[] = (int)$ind->id;
            if (!empty($ind->id_karakteristik_kelompok)) $karIds[] = (int)$ind->id_karakteristik_kelompok;
            if (!empty($ind->id_baris_kelompok)) $barIds[] = (int)$ind->id_baris_kelompok;
            if (!empty($ind->id_periode_kelompok)) $perIds[] = (int)$ind->id_periode_kelompok;
        }
        $indIds = array_values(array_unique($indIds));
        $karIds = array_values(array_unique($karIds));
        $barIds = array_values(array_unique($barIds));
        $perIds = array_values(array_unique($perIds));

        $cache = [
            'kar_items'  => [],
            'bar_kel'    => [],
            'bar_items'  => [],
            'per_kel'    => [],
            'per_items'  => [],
            'nilai'      => [],
            'data_years' => [],
        ];

        if (!empty($karIds)) {
            $rows = $this->db->table('m_karakteristik_item')->whereIn('id_kelompok', $karIds)->orderBy('no_urut', 'ASC')->orderBy('id', 'ASC')->get()->getResult();
            foreach ($rows as $r) {
                $cache['kar_items'][(int)$r->id_kelompok][] = $r;
            }
        }
        if (!empty($barIds)) {
            $rows = $this->db->table('m_baris_kelompok')->whereIn('id', $barIds)->get()->getResult();
            foreach ($rows as $r) {
                $cache['bar_kel'][(int)$r->id] = $r;
            }
            $rows = $this->db->table('m_baris_item')->whereIn('id_kelompok', $barIds)->orderBy('no_urut', 'ASC')->orderBy('id', 'ASC')->get()->getResult();
            foreach ($rows as $r) {
                $cache['bar_items'][(int)$r->id_kelompok][] = $r;
            }
        }
        if (!empty($perIds)) {
            $rows = $this->db->table('m_periode_kelompok')->whereIn('id', $perIds)->get()->getResult();
            foreach ($rows as $r) {
                $cache['per_kel'][(int)$r->id] = $r;
            }
            $rows = $this->db->table('m_periode_item')->whereIn('id_kelompok', $perIds)->orderBy('no_urut', 'ASC')->orderBy('id', 'ASC')->get()->getResult();
            foreach ($rows as $r) {
                $cache['per_items'][(int)$r->id_kelompok][] = $r;
            }
        }
        if (!empty($indIds)) {
            $targetDataYear = ($tahun >= 1900 && $tahun <= 2100) ? $tahun : null;
            $rows = $this->db->table('t_nilai_dinamis')
                ->whereIn('id_indikator', $indIds)
                ->orderBy('tahun_data', 'ASC')
                ->orderBy("COALESCE(updated_at, created_at, '1970-01-01 00:00:00')", 'ASC', false)
                ->orderBy('id', 'ASC')
                ->get()->getResult();
            foreach ($rows as $row) {
                $idInd = (int)$row->id_indikator;
                $pItem = (int)$row->id_periode_item;
                $thData = (int)$row->tahun_data;
                if ($targetDataYear !== null && $thData > 0 && $thData > $targetDataYear) {
                    continue;
                }
                if ($thData > 0 && ($row->nilai !== null || (!empty($row->simbol) && trim((string)$row->simbol) !== ''))) {
                    $cache['data_years'][$idInd][$thData] = true;
                }
                $cellData = [
                    'id'         => $row->id,
                    'tahun_data' => $thData,
                    'nilai'      => $row->nilai !== null ? (float)$row->nilai : null,
                    'simbol'     => $row->simbol,
                ];
                $key = "{$row->id_baris_item}_{$row->id_karakteristik_item}_{$pItem}";
                $cache['nilai'][$idInd][$key] = $cellData;

                if ($pItem === 0 && $thData > 0) {
                    $keyYear = "{$row->id_baris_item}_{$row->id_karakteristik_item}_{$thData}";
                    $cache['nilai'][$idInd][$keyYear] = $cellData;
                } elseif ($pItem > 0 && $thData > 0) {
                    $compP = ($thData * 100000) + $pItem;
                    $keyComp = "{$row->id_baris_item}_{$row->id_karakteristik_item}_{$compP}";
                    $cache['nilai'][$idInd][$keyComp] = $cellData;
                }
            }
        }

        $exports = [];
        foreach ($indikators as $ind) {
            $idTabel = (int)($ind->master_tabel_id ?: $ind->id_tabel);
            $idTahunTabel = (int)($ind->id_tahun_tabel_resolved ?: $ind->id_tahun_tabel);
            $built = $this->buildDynamicTableExport($ind, $cache);
            if ($built) {
                if ($idTabel > 0) {
                    $exports[$idTabel] = $built;
                }
                if ($idTahunTabel > 0) {
                    $exports[$idTahunTabel] = $built;
                }
            }
        }

        return $exports;
    }

    /**
     * Merakit grid 2D dari konfigurasi m_indikator_tabel dan isi t_nilai_dinamis.
     */
    protected function buildDynamicTableExport(object $indikator, ?array $cache = null): array
    {
        $idIndikator      = (int)$indikator->id;
        $idKarakteristik  = (int)($indikator->id_karakteristik_kelompok ?? 0);
        $idBaris          = (int)($indikator->id_baris_kelompok ?? 0);
        $idPeriode        = (int)($indikator->id_periode_kelompok ?? 0);
        $posisiHirarki    = $indikator->posisi_hirarki ?? 'kolom_atas';
        $cfgTotal         = $indikator->konfigurasi_total ?? 'default';
        $cfgTampilanRaw   = $indikator->config_tampilan ?? '';
        $cfgTampilan      = is_string($cfgTampilanRaw) ? json_decode($cfgTampilanRaw, true) : (is_array($cfgTampilanRaw) ? $cfgTampilanRaw : []);
        $isRuntunWaktu    = ($cfgTotal === 'runtun_waktu' || ($cfgTampilan['jenis_total_vertikal'] ?? '') === 'runtun_waktu');
        $tingkatKolom     = $indikator->tingkat_kolom ?? 'semua';

        if ($cache !== null) {
            $itemsKolom      = $idKarakteristik > 0 ? ($cache['kar_items'][$idKarakteristik] ?? []) : [];
            $kelompokBaris   = $idBaris > 0 ? ($cache['bar_kel'][$idBaris] ?? null) : null;
            $itemsBaris      = $idBaris > 0 ? ($cache['bar_items'][$idBaris] ?? []) : [];
            $kelompokPeriode = $idPeriode > 0 ? ($cache['per_kel'][$idPeriode] ?? null) : null;
            $itemsPeriode    = $idPeriode > 0 ? ($cache['per_items'][$idPeriode] ?? []) : [];
            $dataYears       = array_keys($cache['data_years'][$idIndikator] ?? []);
        } else {
            $itemsKolom      = $idKarakteristik > 0 ? $this->getKarakteristikItems($idKarakteristik) : [];
            $kelompokBaris   = $idBaris > 0 ? $this->getBarisKelompok($idBaris) : null;
            $itemsBaris      = $idBaris > 0 ? $this->getBarisItems($idBaris) : [];
            $kelompokPeriode = $idPeriode > 0 ? $this->getPeriodeKelompok($idPeriode) : null;
            $itemsPeriode    = $idPeriode > 0 ? $this->getPeriodeItems($idPeriode) : [];
            $dataYears       = $this->getAvailableYears($idIndikator);
        }

        $pubYear = (int)($indikator->tahun ?? 0);

        // Resolusi tahun aktif untuk tabel tahunan/multi-tahun (dengan aturan N-1 terhadap tahun publikasi $pubYear)
        $tahunTampil = [];
        if (!empty($indikator->tahun_tampil)) {
            foreach (explode(',', (string)$indikator->tahun_tampil) as $ty) {
                $tyInt = (int)trim($ty);
                if ($tyInt >= 1900 && $tyInt <= 2100) {
                    $tahunTampil[] = $tyInt;
                }
            }
        }
        $dataYearsInt = array_values(array_filter(array_map('intval', $dataYears), function ($y) {
            return $y >= 1900 && $y <= 2100;
        }));
        $rawYears = array_values(array_unique(array_merge($tahunTampil, $dataYearsInt)));
        sort($rawYears);

        $filledEligible = [];
        $hasStatusForPubYear = !empty($indikator->has_status_for_pub_year);
        $hasStatusRowForPubYear = !empty($indikator->has_status_row_for_pub_year);
        if ($pubYear >= 1900 && $pubYear <= 2100) {
            // Aturan adaptif batas tahun data terhadap tahun publikasi $pubYear:
            // Default N-1 (mis. 2025 untuk DDA 2026), tetapi izinkan tahun berjalan N (mis. 2026 untuk
            // tabel anggaran seperti 10.1.10 PAGU DIPA 2026) jika data tahun N tersedia dan judul
            // eksplisit menyebut $pubYear atau hanya tahun $pubYear yang terisi (tanpa N-1).
            $maxDataYear = $pubYear - 1;
            $judulForYear = trim((string)($indikator->master_judul_ind ?? ($indikator->judul_ind ?? '')));
            $titleMentionsPubYear = ($judulForYear !== '' && preg_match('/\b' . $pubYear . '\b/', $judulForYear) === 1);
            $hasPubYearDataOnly = in_array($pubYear, $dataYearsInt, true)
                && !in_array($pubYear - 1, $dataYearsInt, true)
                && (empty($tahunTampil) || in_array($pubYear, $tahunTampil, true));
            if (in_array($pubYear, $dataYearsInt, true) && ($titleMentionsPubYear || $hasPubYearDataOnly)) {
                $maxDataYear = $pubYear;
            }

            $filledEligible = array_values(array_filter($dataYearsInt, function ($y) use ($maxDataYear) {
                return $y <= $maxDataYear;
            }));
            $isMultiYear = $isRuntunWaktu || (count($tahunTampil) > 1);
            if ($isMultiYear) {
                $eligible = array_values(array_filter($rawYears, function ($y) use ($maxDataYear) {
                    return $y <= $maxDataYear;
                }));
                if (!empty($filledEligible)) {
                    $activeYears = array_values(array_unique(array_merge($filledEligible, $eligible)));
                } else {
                    $activeYears = !empty($eligible) ? $eligible : [$maxDataYear];
                }
                // Expanding Window untuk tahun publikasi baru (mis. DDA 2027 saat data baru s.d. 2025 dan belum ada status 2027):
                // sertakan $maxDataYear agar template_grid & cell_coords siap menerima pengisian tahun depan.
                if (!$hasStatusForPubYear && !$hasStatusRowForPubYear && !empty($rawYears) && $maxDataYear > max($rawYears) && !in_array($maxDataYear, $activeYears, true)) {
                    $activeYears[] = $maxDataYear;
                }
                sort($activeYears);
            } else {
                // Tabel 1 Tahun:
                // 1) Jika $maxDataYear sudah terisi, gunakan [$maxDataYear].
                // 2) Jika $maxDataYear belum ada tetapi tabel ini memang sudah terdaftar/diperiksa untuk buku $pubYear
                //    dengan data tahun periodik/sensus sebelumnya (mis. Pemilu 2024 atau Industri 2022 di DDA 2026),
                //    pertahankan tahun data terakhir yang valid di $filledEligible.
                // 3) Selain itu (mis. buku tahun depan DDA 2027 yang datanya belum diisi), kunci ke [$maxDataYear]
                //    agar tidak membocorkan data tahun sebelumnya (2025) dan siap di-autofill untuk tahun 2026.
                $explicitPinnedLagYear = $hasStatusRowForPubYear
                    && !empty($tahunTampil)
                    && !empty($filledEligible)
                    && in_array((int)end($filledEligible), $tahunTampil, true);
                if (in_array($maxDataYear, $filledEligible, true)) {
                    $activeYears = [$maxDataYear];
                } elseif (($hasStatusForPubYear || $explicitPinnedLagYear) && !empty($filledEligible)) {
                    $activeYears = [(int)end($filledEligible)];
                } else {
                    $activeYears = [$maxDataYear];
                }
            }
        } else {
            $activeYears = !empty($rawYears) ? $rawYears : [(int)date('Y') - 1];
        }
        sort($activeYears);

        $runtunYears = [];
        if ($isRuntunWaktu) {
            if (!empty($cfgTampilan['tahun_runtun_waktu']) && is_array($cfgTampilan['tahun_runtun_waktu'])) {
                $runtunYears = array_values(array_unique(array_filter(array_map('intval', $cfgTampilan['tahun_runtun_waktu']))));
            }
            if (empty($runtunYears) && !empty($tahunTampil) && count($tahunTampil) > 1) {
                $runtunYears = array_values(array_map('intval', $tahunTampil));
            }
            if (empty($runtunYears) && !empty($dataYearsInt) && count($dataYearsInt) > 1) {
                $runtunYears = $dataYearsInt;
            }
            if (empty($runtunYears)) {
                $baseY = !empty($activeYears) ? (int)end($activeYears) : (($pubYear >= 1900) ? ($pubYear - 1) : (int)date('Y'));
                $runtunYears = [$baseY, $baseY - 1, $baseY - 2, $baseY - 3, $baseY - 4];
            }
            if ($pubYear >= 1900 && $pubYear <= 2100) {
                $filteredRuntun = array_values(array_filter($runtunYears, function ($y) use ($maxDataYear) {
                    return $y <= $maxDataYear;
                }));
                if (!empty($filteredRuntun)) {
                    $runtunYears = $filteredRuntun;
                }
                if (!empty($filledEligible)) {
                    $filledRuntun = array_values(array_filter($runtunYears, function ($y) use ($filledEligible) {
                        return in_array($y, $filledEligible, true);
                    }));
                    if (!empty($filledRuntun)) {
                        $runtunYears = $filledRuntun;
                    }
                }
            }
            rsort($runtunYears);
        }

        $tipePeriode = strtolower(trim($indikator->tipe_periode ?? 'tahunan'));
        if (empty($itemsPeriode)) {
            foreach ($activeYears as $idx => $yr) {
                $yrInt = (int)$yr;
                $lbl = ($tipePeriode === 'tahun_ajaran') ? ($yrInt . '/' . ($yrInt + 1)) : (string)$yrInt;
                $itemsPeriode[] = (object)[
                    'id'               => $yrInt,
                    'nama_periode_ind' => $lbl,
                    'nama_periode_en'  => $lbl,
                    'tipe_item'        => 'periode',
                    'no_urut'          => $idx + 1,
                ];
            }
            if (!$kelompokPeriode) {
                $kelompokPeriode = (object)[
                    'id'                => 0,
                    'nama_kelompok_ind' => 'Tahunan',
                    'judul_periode_ind' => ($tipePeriode === 'tahun_ajaran') ? 'Tahun Ajaran' : 'Tahun',
                    'judul_periode_en'  => ($tipePeriode === 'tahun_ajaran') ? 'Academic Year' : 'Year',
                ];
            }
        } elseif (count($activeYears) > 1 || (empty($itemsBaris) && !empty($activeYears) && !preg_match('/\b(19|20)\d{2}\b/', (string)($itemsPeriode[0]->nama_periode_ind ?? '')))) {
            $expandedPeriode = [];
            $u = 1;
            foreach ($activeYears as $yr) {
                $yrInt = (int)$yr;
                foreach ($itemsPeriode as $pOrig) {
                    $expandedPeriode[] = (object)[
                        'id'               => ($yrInt * 100000) + (int)$pOrig->id,
                        'nama_periode_ind' => $yrInt . ' ' . trim((string)$pOrig->nama_periode_ind),
                        'nama_periode_en'  => $yrInt . ' ' . trim((string)($pOrig->nama_periode_en ?? $pOrig->nama_periode_ind)),
                        'tipe_item'        => $pOrig->tipe_item ?? 'periode',
                        'no_urut'          => $u++,
                    ];
                }
            }
            $itemsPeriode = $expandedPeriode;
        }
        $kolomStructure = $this->buildColumnStructure($itemsKolom);

        if (empty($itemsBaris)) {
            $posisiHirarki = 'kolom_atas';
        }

        // Resolusi tingkat kolom aktif
        $maxDepth = !empty($kolomStructure['max_depth']) ? (int)$kolomStructure['max_depth'] : (!empty($kolomStructure['has_groups']) ? 2 : 1);
        $activeLevels = range(1, max(1, $maxDepth));
        if (!empty($tingkatKolom) && $tingkatKolom !== 'semua') {
            if ($tingkatKolom === 'sub_bab') {
                $activeLevels = ($maxDepth >= 3) ? range(2, $maxDepth) : [2];
            } elseif ($tingkatKolom === 'bab') {
                $activeLevels = [1];
            } else {
                $parts = array_values(array_filter(array_map('intval', explode(',', $tingkatKolom)), function ($l) use ($maxDepth) {
                    return $l >= 1 && $l <= $maxDepth;
                }));
                if (!empty($parts)) {
                    $activeLevels = $parts;
                }
            }
        }
        sort($activeLevels);

        $groups       = $kolomStructure['groups'] ?? [];
        $rawFlatKolom = $kolomStructure['flat_items'] ?? $itemsKolom;
        $flatKolom    = $rawFlatKolom;

        if (!empty($kolomStructure) && $maxDepth === 3) {
            if (in_array(3, $activeLevels)) {
                $flatKolom = $rawFlatKolom;
            } elseif (in_array(2, $activeLevels)) {
                $flatKolom = [];
                foreach ($groups as $grp) {
                    if (!empty($grp['subgroups'])) {
                        foreach ($grp['subgroups'] as $sub) {
                            $firstChild = !empty($sub['children']) ? $sub['children'][0] : null;
                            $flatKolom[] = (object)[
                                'id'              => $firstChild ? (int)$firstChild->id : 0,
                                'item_ind'        => $sub['title_ind'],
                                'item_en'         => $sub['title_en'] ?? $sub['title_ind'],
                                'group_title_ind' => $grp['title_ind'],
                            ];
                        }
                    } else {
                        $firstChild = !empty($grp['children']) ? $grp['children'][0] : ($grp['item'] ?? null);
                        $flatKolom[] = (object)[
                            'id'              => $firstChild ? (int)$firstChild->id : 0,
                            'item_ind'        => $grp['title_ind'],
                            'item_en'         => $grp['title_en'] ?? $grp['title_ind'],
                            'group_title_ind' => null,
                        ];
                    }
                }
            } else {
                $flatKolom = [];
                foreach ($groups as $grp) {
                    $firstChild = !empty($grp['children']) ? $grp['children'][0] : ($grp['item'] ?? null);
                    $flatKolom[] = (object)[
                        'id'              => $firstChild ? (int)$firstChild->id : 0,
                        'item_ind'        => $grp['title_ind'],
                        'item_en'         => $grp['title_en'] ?? $grp['title_ind'],
                        'group_title_ind' => null,
                    ];
                }
            }
        } elseif (!empty($kolomStructure) && $maxDepth === 2 && !in_array(2, $activeLevels)) {
            $flatKolom = [];
            foreach ($groups as $grp) {
                $firstChild = !empty($grp['children']) ? $grp['children'][0] : ($grp['item'] ?? null);
                $flatKolom[] = (object)[
                    'id'              => $firstChild ? (int)$firstChild->id : 0,
                    'item_ind'        => $grp['title_ind'],
                    'item_en'         => $grp['title_en'] ?? $grp['title_ind'],
                    'group_title_ind' => null,
                ];
            }
        }

        $hasKolom   = !empty($flatKolom);
        $hasPeriode = !empty($itemsPeriode);
        $hasBaris   = !empty($itemsBaris);

        $makeFullColLabel = function($child): string {
            $parts = [];
            $grpInduk = trim((string)($child->grup_induk_ind ?? ($child->group_title_ind ?? '')));
            if ($grpInduk !== '') {
                $parts[] = $grpInduk;
            }
            $grpSub = trim((string)($child->grup_sub_ind ?? ''));
            if ($grpSub !== '') {
                $parts[] = $grpSub;
            }
            $rawItem = (string)($child->item_ind ?? '');
            $itemParts = array_filter(array_map('trim', explode('||', $rawItem)));
            foreach ($itemParts as $ip) {
                if ($ip !== '') {
                    $parts[] = $ip;
                }
            }
            return !empty($parts) ? implode(' - ', $parts) : $rawItem;
        };

        $leafColumns = [];
        if (!$hasBaris && $hasKolom && $hasPeriode) {
            foreach ($flatKolom as $child) {
                $label = $makeFullColLabel($child);
                $leafColumns[] = [
                    'item_id'    => (int)$child->id,
                    'periode_id' => 0,
                    'label'      => trim((string)$label),
                ];
            }
        } elseif (!$hasKolom && $hasPeriode) {
            foreach ($itemsPeriode as $p) {
                $leafColumns[] = [
                    'item_id'    => 0,
                    'periode_id' => (int)$p->id,
                    'label'      => trim((string)$p->nama_periode_ind),
                ];
            }
        } elseif ($hasKolom && !$hasPeriode) {
            foreach ($flatKolom as $child) {
                $label = $makeFullColLabel($child);
                $leafColumns[] = [
                    'item_id'    => (int)$child->id,
                    'periode_id' => 0,
                    'label'      => trim((string)$label),
                ];
            }
        } elseif (!$hasKolom && !$hasPeriode) {
            $leafColumns[] = [
                'item_id'    => 0,
                'periode_id' => 0,
                'label'      => (string)(!empty($activeYears) ? end($activeYears) : (($pubYear >= 1900) ? ($pubYear - 1) : date('Y'))),
            ];
        } elseif ($hasKolom && $hasPeriode) {
            if ($isRuntunWaktu || $posisiHirarki === 'periode_baris') {
                foreach ($flatKolom as $child) {
                    $label = $makeFullColLabel($child);
                    $leafColumns[] = [
                        'item_id'    => (int)$child->id,
                        'periode_id' => 0,
                        'label'      => trim((string)$label),
                    ];
                }
            } elseif ($posisiHirarki === 'periode_atas') {
                $maxDataYr = ($pubYear >= 1900 && $pubYear <= 2100) ? ($pubYear - 1) : 0;
                foreach ($itemsPeriode as $p) {
                    $pName = trim((string)$p->nama_periode_ind);
                    $includePeriodInLabel = (count($itemsPeriode) > 1)
                        || ($tipePeriode === 'tahun_ajaran')
                        || ($maxDataYr > 0 && (int)$p->id >= 1900 && (int)$p->id <= 2100 && (int)$p->id !== $maxDataYr);
                    foreach ($flatKolom as $child) {
                        $colName = $makeFullColLabel($child);
                        $leafColumns[] = [
                            'item_id'    => (int)$child->id,
                            'periode_id' => (int)$p->id,
                            'label'      => $includePeriodInLabel ? trim($pName . ' ' . $colName) : trim((string)$colName),
                        ];
                    }
                }
            } else {
                $maxDataYr = ($pubYear >= 1900 && $pubYear <= 2100) ? ($pubYear - 1) : 0;
                foreach ($flatKolom as $child) {
                    $colName = $makeFullColLabel($child);
                    foreach ($itemsPeriode as $p) {
                        $pName = trim((string)$p->nama_periode_ind);
                        $includePeriodInLabel = (count($itemsPeriode) > 1)
                            || ($tipePeriode === 'tahun_ajaran')
                            || ($maxDataYr > 0 && (int)$p->id >= 1900 && (int)$p->id <= 2100 && (int)$p->id !== $maxDataYr);
                        $leafColumns[] = [
                            'item_id'    => (int)$child->id,
                            'periode_id' => (int)$p->id,
                            'label'      => $includePeriodInLabel ? trim($colName . ' (' . $pName . ')') : trim((string)$colName),
                        ];
                    }
                }
            }
        }

        // Ambil nilai sel dari t_nilai_dinamis (ikuti $maxDataYear adaptif, bukan hardcode $pubYear - 1)
        $maxDataYrLookup = isset($maxDataYear) ? $maxDataYear : (($pubYear >= 1900 && $pubYear <= 2100) ? ($pubYear - 1) : null);
        $lookup = ($cache !== null) ? ($cache['nilai'][$idIndikator] ?? []) : $this->getMatrixLookup($idIndikator, $maxDataYrLookup);
        $filledCellCount = 0;
        $countedIds = [];
        foreach ($lookup as $cell) {
            $cIdRow = $cell['id'] ?? null;
            if ($cIdRow !== null && isset($countedIds[$cIdRow])) {
                continue;
            }
            if ($cell['nilai'] !== null || (!empty($cell['simbol']) && trim((string)$cell['simbol']) !== '')) {
                $filledCellCount++;
                if ($cIdRow !== null) {
                    $countedIds[$cIdRow] = true;
                }
            }
        }

        $titleBaris = 'Rincian';
        if (!$hasBaris && $kelompokPeriode) {
            $titleBaris = $kelompokPeriode->judul_periode_ind ?: ($kelompokPeriode->nama_kelompok_ind ?? 'Tahun');
        } elseif ($kelompokBaris) {
            $titleBaris = $kelompokBaris->judul_baris_ind ?: ($kelompokBaris->nama_kelompok_ind ?? 'Rincian');
            $titleBaris = preg_replace('/^\d+\s+/', '', $titleBaris);
        }

        $headerRow = [$titleBaris];
        foreach ($leafColumns as $lc) {
            $headerRow[] = $lc['label'];
        }

        $numRow = ['(1)'];
        for ($i = 0; $i < count($leafColumns); $i++) {
            $numRow[] = '(' . ($i + 2) . ')';
        }

        $grid = [$headerRow, $numRow];
        $templateGrid = [$headerRow, $numRow];
        $cellCoords = [];
        $seq = 0;

        $formatCellValue = function (?array $cell) {
            if (!$cell) {
                return null;
            }
            $sym = isset($cell['simbol']) ? trim((string)$cell['simbol']) : '';
            if ($sym !== '') {
                $symLower = strtolower($sym);
                if (in_array($symLower, ['...', '…', 'na', 'n.a', 'n.a.', 'n/a'], true) && ($cell['nilai'] === null || abs((float)$cell['nilai']) < 0.0000001)) {
                    return '...';
                }
                if ($cell['nilai'] === null) {
                    return $sym;
                }
            }
            if ($cell['nilai'] !== null) {
                $v = (float)$cell['nilai'];
                return (floor($v) == $v) ? (int)$v : $v;
            }
            return $sym !== '' ? $sym : null;
        };

        $defaultTahunCoord = !empty($activeYears) ? (int)end($activeYears) : (($pubYear >= 1900) ? ($pubYear - 1) : (int)date('Y'));
        $singleTargetYear = (count($activeYears) === 1 && (int)$activeYears[0] >= 1900) ? (int)$activeYears[0] : 0;
        $renderedFilledCount = 0;

        $resolveLookupCell = function (int $bId, int $cId, int $pId) use (&$lookup, $singleTargetYear) {
            if ($pId > 190000000 || ($pId >= 1900 && $pId <= 2100)) {
                return $lookup["{$bId}_{$cId}_{$pId}"] ?? null;
            }
            if ($singleTargetYear > 0) {
                if ($pId === 0) {
                    $yrKey = "{$bId}_{$cId}_{$singleTargetYear}";
                    if (isset($lookup[$yrKey])) {
                        return $lookup[$yrKey];
                    }
                    $plainCell = $lookup["{$bId}_{$cId}_0"] ?? null;
                    if ($plainCell && ((int)($plainCell['tahun_data'] ?? 0) === 0 || (int)$plainCell['tahun_data'] === $singleTargetYear)) {
                        return $plainCell;
                    }
                    return null;
                }
                $compKey = "{$bId}_{$cId}_" . (($singleTargetYear * 100000) + $pId);
                if (isset($lookup[$compKey])) {
                    return $lookup[$compKey];
                }
                $plainCell = $lookup["{$bId}_{$cId}_{$pId}"] ?? null;
                if ($plainCell && ((int)($plainCell['tahun_data'] ?? 0) === 0 || (int)$plainCell['tahun_data'] === $singleTargetYear)) {
                    return $plainCell;
                }
                return null;
            }
            return $lookup["{$bId}_{$cId}_{$pId}"] ?? null;
        };

        $pushCellWithCoord = function (array &$valRow, array &$tplRow, int $bId, int $cId, int $pId, ?array $cell) use (&$seq, &$cellCoords, &$renderedFilledCount, $formatCellValue, $defaultTahunCoord) {
            $valRow[] = $formatCellValue($cell);
            if ($cell && ($cell['nilai'] !== null || (!empty($cell['simbol']) && trim((string)$cell['simbol']) !== ''))) {
                $renderedFilledCount++;
            }
            $seq++;
            $tplRow[] = -900000 - $seq;
            $tCoord = !empty($cell['tahun_data']) ? (int)$cell['tahun_data'] : $defaultTahunCoord;
            if ($pId > 190000000) {
                $tCoord = intdiv($pId, 100000);
            } elseif ($pId >= 1900 && $pId <= 2100) {
                $tCoord = $pId;
            }
            $cellCoords[(string)$seq] = [
                'b' => $bId,
                'k' => $cId,
                'p' => $pId,
                't' => $tCoord,
            ];
        };

        $formatCategoryLabel = function (string $namaBaris): string {
            $lower = strtolower(trim($namaBaris));
            if ($lower === 'kabupaten') {
                return 'Kabupaten/Regency';
            }
            if ($lower === 'kota') {
                return 'Kota/Municipality';
            }
            return $namaBaris;
        };

        if (!$hasBaris && $hasKolom && $hasPeriode) {
            foreach ($itemsPeriode as $p) {
                $row = [trim((string)$p->nama_periode_ind)];
                $tRow = [trim((string)$p->nama_periode_ind)];
                foreach ($leafColumns as $lc) {
                    $cId = (int)$lc['item_id'];
                    $pId = (int)$p->id;
                    $pushCellWithCoord($row, $tRow, 0, $cId, $pId, $resolveLookupCell(0, $cId, $pId));
                }
                $grid[] = $row;
                $templateGrid[] = $tRow;
            }
        } else {
            $idPeriodeAktif = 0;
            if (!empty($itemsPeriode)) {
                $targetTahun = !empty($activeYears) ? (string)end($activeYears) : (($pubYear >= 1900) ? (string)($pubYear - 1) : '');
                foreach ($itemsPeriode as $p) {
                    if ($targetTahun !== '' && trim((string)$p->nama_periode_ind) === $targetTahun) {
                        $idPeriodeAktif = (int)$p->id;
                        break;
                    }
                }
                if (!$idPeriodeAktif) {
                    $idPeriodeAktif = $isRuntunWaktu ? (int)end($itemsPeriode)->id : (int)$itemsPeriode[0]->id;
                }
            }

            $hasRenderedTotal = false;
            $isTwoColBaris = (($indikator->tampilan_baris ?? '1_kolom') === '2_kolom');
            $subBarisTitleLower = strtolower(trim((string)($kelompokBaris->judul_sub_baris_ind ?? '')));
            $isSubRowUnit = $isTwoColBaris && in_array($subBarisTitleLower, ['', 'satuan', 'unit'], true);
            $isSubRowHierarchy = $isTwoColBaris && !$isSubRowUnit;
            $parentHasChildren = [];
            if ($isSubRowHierarchy || $isSubRowUnit) {
                $curPId = null;
                foreach ($itemsBaris as $bItem) {
                    $bLvl = (int)($bItem->level_indentasi ?? 0);
                    if ($bLvl === 0) {
                        $curPId = (int)$bItem->id;
                        $parentHasChildren[$curPId] = false;
                    } elseif ($curPId !== null) {
                        $parentHasChildren[$curPId] = true;
                    }
                }
            }
            $currentParentBaris = '';
            $currentParentBarisId = 0;

            foreach ($itemsBaris as $baris) {
                $idB = (int)$baris->id;
                $tipeBaris = strtolower(trim($baris->tipe_baris ?? ''));
                $namaBaris = trim((string)($baris->nama_baris_ind ?? ($baris->item_ind ?? '')));
                $fallbackParentId = 0;
                if ($isSubRowHierarchy || $isSubRowUnit) {
                    $lvlBaris = (int)($baris->level_indentasi ?? 0);
                    if ($lvlBaris === 0) {
                        if (!empty($parentHasChildren[$idB])) {
                            $currentParentBaris = $namaBaris;
                            $currentParentBarisId = $idB;
                            continue;
                        }
                        $currentParentBaris = '';
                        $currentParentBarisId = 0;
                    } else {
                        $tipeBaris = 'data';
                        if ($currentParentBaris !== '') {
                            $namaBaris = $isSubRowUnit
                                ? $currentParentBaris
                                : ($currentParentBaris . ' - ' . $namaBaris);
                            if ($isSubRowUnit && $currentParentBarisId > 0) {
                                $fallbackParentId = $currentParentBarisId;
                            }
                        }
                    }
                }
                $lowerBaris = strtolower($namaBaris);

                if (!$tipeBaris) {
                    if ($lowerBaris === 'kabupaten' || $lowerBaris === 'kota') {
                        $tipeBaris = 'kategori';
                    } elseif ($lowerBaris === 'jumlah' || $lowerBaris === 'total' || strpos($lowerBaris, 'jawa tengah') !== false) {
                        $tipeBaris = 'total';
                    } else {
                        $tipeBaris = 'data';
                    }
                }

                if ($tipeBaris === 'total') {
                    if ($cfgTotal === 'none') {
                        continue;
                    }
                    // Hanya timpa label baris total pada level_indentasi = 0 agar sub-baris total berindentasi
                    // (mis. rincian kelompok umur di bawah Jumlah seperti 15-24, 15-59, 60+) tidak berubah semua jadi 'Jumlah'.
                    if ((int)($baris->level_indentasi ?? 0) === 0) {
                        if ($cfgTotal === 'jawa_tengah') {
                            $namaBaris = 'Jawa Tengah';
                        } elseif ($cfgTotal === 'jumlah' || $cfgTotal === 'runtun_waktu') {
                            $namaBaris = 'Jumlah';
                        } elseif ($cfgTotal === 'kustom' && !empty($indikator->label_total_kustom)) {
                            $namaBaris = $indikator->label_total_kustom;
                        }
                    }
                }

                if (strpos($namaBaris, '||') !== false) {
                    $parts = array_map('trim', explode('||', $namaBaris));
                    $namaBaris = implode(' ', array_filter($parts));
                }

                if ($tipeBaris === 'kategori') {
                    $catRow = [$formatCategoryLabel($namaBaris)];
                    for ($i = 0; $i < count($leafColumns); $i++) {
                        $catRow[] = null;
                    }
                    $grid[] = $catRow;
                    $templateGrid[] = $catRow;
                    continue;
                }

                if ($isRuntunWaktu) {
                    if ($tipeBaris === 'total') {
                        $hasRenderedTotal = true;
                        $yearsForTotal = !empty($runtunYears) ? $runtunYears : array_map(function($p) { return (int)$p->id; }, $itemsPeriode);
                        foreach ($yearsForTotal as $rYr) {
                            $row = [$namaBaris . ' ' . $rYr];
                            $tRow = [$namaBaris . ' ' . $rYr];
                            foreach ($leafColumns as $lc) {
                                $val = $resolveLookupCell($idB, (int)$lc['item_id'], (int)$rYr);
                                if ($val === null) {
                                    $val = $resolveLookupCell(0, (int)$lc['item_id'], (int)$rYr);
                                }
                                $pushCellWithCoord($row, $tRow, $idB ?: 0, (int)$lc['item_id'], (int)$rYr, $val);
                            }
                            $grid[] = $row;
                            $templateGrid[] = $tRow;
                        }
                    } else {
                        $row = [$namaBaris];
                        $tRow = [$namaBaris];
                        foreach ($leafColumns as $lc) {
                            $cId = (int)$lc['item_id'];
                            $val = $resolveLookupCell($idB, $cId, (int)$idPeriodeAktif);
                            $coordB = $idB;
                            if (($val === null || ($val['nilai'] === null && trim((string)($val['simbol'] ?? '')) === '-')) && $fallbackParentId > 0) {
                                $pVal = $resolveLookupCell($fallbackParentId, $cId, (int)$idPeriodeAktif);
                                if ($pVal !== null && ($val === null || $pVal['nilai'] !== null)) {
                                    $val = $pVal;
                                    $coordB = $fallbackParentId;
                                }
                            }
                            $pushCellWithCoord($row, $tRow, $coordB, $cId, (int)$idPeriodeAktif, $val);
                        }
                        $grid[] = $row;
                        $templateGrid[] = $tRow;
                    }
                } elseif ($posisiHirarki === 'periode_baris' && !empty($itemsPeriode)) {
                    foreach ($itemsPeriode as $p) {
                        $row = [$namaBaris . ' ' . trim((string)$p->nama_periode_ind)];
                        $tRow = [$namaBaris . ' ' . trim((string)$p->nama_periode_ind)];
                        foreach ($leafColumns as $lc) {
                            $cId = (int)$lc['item_id'];
                            $pId = (int)$p->id;
                            $val = $resolveLookupCell($idB, $cId, $pId);
                            $coordB = $idB;
                            if (($val === null || ($val['nilai'] === null && trim((string)($val['simbol'] ?? '')) === '-')) && $fallbackParentId > 0) {
                                $pVal = $resolveLookupCell($fallbackParentId, $cId, $pId);
                                if ($pVal !== null && ($val === null || $pVal['nilai'] !== null)) {
                                    $val = $pVal;
                                    $coordB = $fallbackParentId;
                                }
                            }
                            $pushCellWithCoord($row, $tRow, $coordB, $cId, $pId, $val);
                        }
                        $grid[] = $row;
                        $templateGrid[] = $tRow;
                    }
                } else {
                    $row = [$namaBaris];
                    $tRow = [$namaBaris];
                    foreach ($leafColumns as $lc) {
                        $pId = (int)$lc['periode_id'];
                        $cId = (int)$lc['item_id'];
                        $val = $resolveLookupCell($idB, $cId, $pId);
                        $coordB = $idB;
                        if ($val === null && $fallbackParentId > 0) {
                            $pVal = $resolveLookupCell($fallbackParentId, $cId, $pId);
                            if ($pVal !== null) {
                                $val = $pVal;
                                $coordB = $fallbackParentId;
                            }
                        }
                        $pushCellWithCoord($row, $tRow, $coordB, $cId, $pId, $val);
                    }
                    $grid[] = $row;
                    $templateGrid[] = $tRow;
                }
            }

            if ($isRuntunWaktu && !$hasRenderedTotal) {
                $yearsForTotal = !empty($runtunYears) ? $runtunYears : array_map(function($p) { return (int)$p->id; }, $itemsPeriode);
                if (!empty($yearsForTotal)) {
                    foreach ($yearsForTotal as $rYr) {
                        $row = ['Jumlah ' . $rYr];
                        $tRow = ['Jumlah ' . $rYr];
                        foreach ($leafColumns as $lc) {
                            $cId = (int)$lc['item_id'];
                            $pushCellWithCoord($row, $tRow, 0, $cId, (int)$rYr, $resolveLookupCell(0, $cId, (int)$rYr));
                        }
                        $grid[] = $row;
                        $templateGrid[] = $tRow;
                    }
                }
            }
        }

        $effectiveFilled = ($seq > 0) ? $renderedFilledCount : $filledCellCount;
        return [
            'id_indikator'  => $idIndikator,
            'is_dynamic'    => 1,
            'dynamic_empty' => ($effectiveFilled === 0),
            'cell_count'    => $effectiveFilled,
            'dynamic_grid'  => ($effectiveFilled === 0) ? [] : $grid,
            'template_grid' => $templateGrid,
            'cell_coords'   => $cellCoords,
        ];
    }

    /**
     * Resolusi daftar tahun yang ditampilkan untuk tabel dinamis berdasarkan tahun aktif DDA:
     * - Tabel 1 Tahun (<= 1 tahun terdaftar di konfigurasi): Otomatis menampilkan tahun data aktif ($ta - 1)
     * - Tabel Runtun Waktu (> 1 tahun terdaftar): Pilihan B (Expanding Window: pertahankan tahun lama + tambahkan tahun data aktif di kanan)
     *
     * @param string|array|null $tahunTampilConfig String tahun_tampil dari m_indikator_tabel (misal '2025' atau '2021,2022,2023,2024,2025')
     * @param int $tahunAktifDda Tahun aktif sesi DDA (misal 2027)
     * @param array $requestedYears Pilihan tahun manual dari user via URL/checkbox jika ada
     * @return array Daftar tahun terurut (misal [2026] atau [2021, 2022, 2023, 2024, 2025, 2026])
     */
    public function resolveDisplayYears($tahunTampilConfig, int $tahunAktifDda, array $requestedYears = [], $indikatorContext = null): array
    {
        $thDataDefault = $tahunAktifDda - 1;

        // 1. Jika pengguna secara eksplisit memilih tahun via URL/Filter:
        if (!empty($requestedYears)) {
            $parsed = array_values(array_filter(array_map('intval', $requestedYears)));
            if (!empty($parsed)) {
                // Jika URL mengirimkan tahun publikasi ($ta) saja, arahkan ke tahun data aktif ($thDataDefault)
                if (count($parsed) === 1 && $parsed[0] === $tahunAktifDda) {
                    return [$thDataDefault];
                }
                sort($parsed);
                return $parsed;
            }
        }

        // 2. Tentukan apakah tabel ini adalah Tabel Runtun Waktu (Time Series) atau Tabel 1 Tahun (Single Year)
        $isRuntunWaktu = null;
        if (is_bool($indikatorContext)) {
            $isRuntunWaktu = $indikatorContext;
        } elseif (is_object($indikatorContext) || is_array($indikatorContext)) {
            $cfgTotal = is_object($indikatorContext) ? ($indikatorContext->konfigurasi_total ?? '') : ($indikatorContext['konfigurasi_total'] ?? '');
            $cfgTampilanRaw = is_object($indikatorContext) ? ($indikatorContext->config_tampilan ?? '') : ($indikatorContext['config_tampilan'] ?? '');
            $cfgTampilan = is_string($cfgTampilanRaw) ? json_decode($cfgTampilanRaw, true) : (is_array($cfgTampilanRaw) ? $cfgTampilanRaw : []);
            $idKar = (int)(is_object($indikatorContext) ? ($indikatorContext->id_karakteristik_kelompok ?? 0) : ($indikatorContext['id_karakteristik_kelompok'] ?? 0));
            $idPer = (int)(is_object($indikatorContext) ? ($indikatorContext->id_periode_kelompok ?? 0) : ($indikatorContext['id_periode_kelompok'] ?? 0));

            if ($cfgTotal === 'runtun_waktu' || !empty($cfgTampilan['tahun_runtun_waktu']) || (empty($idKar) && empty($idPer))) {
                $isRuntunWaktu = true;
            } else {
                $isRuntunWaktu = false;
            }
        }

        // 3. Parse tahun yang tersimpan di konfigurasi tabel
        $savedYears = [];
        if (is_array($tahunTampilConfig)) {
            $savedYears = array_values(array_filter(array_map('intval', $tahunTampilConfig)));
        } elseif (!empty($tahunTampilConfig)) {
            $savedYears = array_values(array_filter(array_map('intval', explode(',', (string)$tahunTampilConfig))));
        }

        // 4. Evaluasi tipe tabel:
        // Jika diketahui sebagai Tabel 1 Tahun (bukan runtun waktu), atau jika savedYears <= 1:
        if ($isRuntunWaktu === false || ($isRuntunWaktu === null && count($savedYears) <= 1)) {
            // Tabel 1 Tahun (Single Year):
            // Otomatis langsung membuka Tahun Data Aktif ($ta - 1, misal DDA 2027 -> 2026 saja)
            $result = [$thDataDefault];
        } else {
            // Tabel Runtun Waktu (Multi-Tahun):
            // Pilihan B (Expanding Window): Pertahankan tahun lama dan tambahkan tahun data aktif di kanan jika belum ada
            $result = $savedYears;
            if (!in_array($thDataDefault, $result, true)) {
                $result[] = $thDataDefault;
            }
        }

        if (empty($result)) {
            $result = [$thDataDefault];
        }

        sort($result);
        return $result;
    }

    /**
     * Menyelesaikan konteks tabel dinamis secara terpusat berdasarkan ID Master Tabel (m_list_tabel.id).
     * Mengembalikan array:
     * - id_tabel: int ID master tabel
     * - tabel: object baris m_list_tabel (+ unitkerja_ind, unitkerja_en)
     * - tahun_tabel / tahunTabel: object kompatibilitas (id = m_list_tabel.id, status dari t_status_tahunan, link dari m_konfigurasi_api)
     * - indikator: object baris m_indikator_tabel (jika sudah dikonfigurasi)
     */
    public function resolveTableContext($idParam, $tahunAktif = null, bool $preferMaster = false): array
    {
        $idParam = (int)$idParam;
        if ($idParam <= 0) {
            return ['id_tabel' => 0, 'tabel' => null, 'tahun_tabel' => null, 'tahunTabel' => null, 'indikator' => null];
        }

        if (!$tahunAktif) {
            $tahunAktif = (PHP_SAPI !== 'cli' && function_exists('session'))
                ? (session()->get('admin_ta') ?: (session()->get('tahun') ?: date('Y')))
                : date('Y');
        }
        $tahunAktifInt = (int)$tahunAktif;

        // 1. Cari di m_list_tabel berdasarkan Primary Key m_list_tabel.id
        $tabel = $this->db->table('m_list_tabel m')
            ->select('m.*, u.unitkerja_ind, u.unitkerja_en')
            ->join('m_unitkerja u', 'u.id_unitkerja = m.id_unitkerja', 'left')
            ->where('m.id', $idParam)
            ->get()
            ->getRow();

        // Fallback aman: jika $idParam kebetulan adalah m_indikator_tabel.id
        if (!$tabel) {
            $indByPk = $this->where('id', $idParam)->first();
            if ($indByPk && !empty($indByPk->id_tabel)) {
                $tabel = $this->db->table('m_list_tabel m')
                    ->select('m.*, u.unitkerja_ind, u.unitkerja_en')
                    ->join('m_unitkerja u', 'u.id_unitkerja = m.id_unitkerja', 'left')
                    ->where('m.id', (int)$indByPk->id_tabel)
                    ->get()
                    ->getRow();
            }
        }

        if (!$tabel) {
            return ['id_tabel' => 0, 'tabel' => null, 'tahun_tabel' => null, 'tahunTabel' => null, 'indikator' => null];
        }

        $idMaster = (int)$tabel->id;

        $kontributors = $this->getKontributorTabel($idMaster);
        if (count($kontributors) > 1) {
            $ukRows = $this->db->table('m_unitkerja')
                ->select('id_unitkerja, unitkerja_ind, unitkerja_en')
                ->whereIn('id_unitkerja', $kontributors)
                ->get()
                ->getResult();
            $ukByCode = [];
            foreach ($ukRows as $ur) {
                $ukByCode[trim((string)$ur->id_unitkerja)] = $ur;
            }
            $namesInd = [];
            $namesEn  = [];
            foreach ($kontributors as $kode) {
                if (isset($ukByCode[$kode])) {
                    $indName = trim((string)($ukByCode[$kode]->unitkerja_ind ?? ''));
                    $enName  = trim((string)($ukByCode[$kode]->unitkerja_en ?? ''));
                    if ($indName !== '') $namesInd[] = $indName;
                    if ($enName !== '')  $namesEn[]  = $enName;
                    elseif ($indName !== '') $namesEn[] = $indName;
                }
            }
            if (!empty($namesInd)) {
                $tabel->unitkerja_ind = implode('; ', $namesInd);
            }
            if (!empty($namesEn)) {
                $tabel->unitkerja_en = implode('; ', $namesEn);
            }
        }

        // 2. Ambil konfigurasi m_indikator_tabel (1:1 dengan m_list_tabel.id)
        $indikator = $this->where('id_tabel', $idMaster)->first();
        if (($tabel->jenis_sumber ?? '') === 'api_kominfo') {
            // Jangan hapus fisik m_indikator_tabel di fungsi read agar tidak memicu cascade delete t_nilai_dinamis
            $indikator = null;
        }

        // Self-healing: jika karakteristik memiliki grup bertingkat (max_depth >= 2) namun tingkat_kolom di DB tersimpan '1',
        // pulihkan otomatis ke seluruh tingkat aktif ('1,2' dsb) agar tidak terjadi kolom buntung di tampilan
        if ($indikator && !empty($indikator->id_karakteristik_kelompok)) {
            $rawTingkat = trim((string)($indikator->tingkat_kolom ?? ''));
            if ($rawTingkat === '1') {
                $kItems = $this->getKarakteristikItems((int)$indikator->id_karakteristik_kelompok);
                $kStruct = $this->buildColumnStructure($kItems);
                if (!empty($kStruct['max_depth']) && (int)$kStruct['max_depth'] >= 2) {
                    $allLevels = range(1, (int)$kStruct['max_depth']);
                    $indikator->tingkat_kolom = implode(',', $allLevels);
                    $this->update($indikator->id, ['tingkat_kolom' => $indikator->tingkat_kolom]);
                }
            }
        }

        // 3. Ambil status tahunan dari t_status_tahunan khusus untuk tahun aktif (tanpa fallback lintas tahun)
        $statusRow = null;
        if ($this->db->tableExists('t_status_tahunan')) {
            $statusRow = $this->db->table('t_status_tahunan')
                ->where('id_tabel', $idMaster)
                ->where('tahun', $tahunAktifInt)
                ->where('id_unitkerja', '')
                ->get()
                ->getRow();
        }

        // 4. Ambil konfigurasi API/Spreadsheet dari m_konfigurasi_api
        $apiRow = null;
        if ($this->db->tableExists('m_konfigurasi_api')) {
            $apiRow = $this->db->table('m_konfigurasi_api')
                ->where('id_tabel', $idMaster)
                ->get()
                ->getRow();
        }

        // Resolusi periode_id dinamis berdasarkan tahun aktif DDA (Tabel 1 Tahun -> $ta - 1, Runtun Waktu -> Expanding)
        $resolvedDisplayYears = $this->resolveDisplayYears($indikator->tahun_tampil ?? null, $tahunAktifInt, [], $indikator);
        $resolvedPeriodeId    = !empty($resolvedDisplayYears) ? implode(',', $resolvedDisplayYears) : ($apiRow->tahun_tersedia ?? (string)($tahunAktifInt - 1));

        // 5. Bentuk objek kompatibilitas $tahunTabel dengan id = m_list_tabel.id
        $tahunTabel = (object)[
            'id'              => $idMaster,
            'id_tabel'        => $idMaster,
            'tahun'           => $statusRow ? (string)$statusRow->tahun : (string)$tahunAktifInt,
            'periode_id'      => $resolvedPeriodeId,
            'no_tabel'        => $tabel->no_tabel,
            'link_tabel'      => $apiRow->link_api ?? '',
            'id_api'          => $apiRow->id_api ?? null,
            'tahun_tersedia'  => $apiRow->tahun_tersedia ?? null,
            'config_tabel'    => $apiRow->config_tabel ?? null,
            'is_dynamic'      => (($tabel->jenis_sumber ?? '') === 'api_kominfo') ? 0 : ((($tabel->jenis_sumber ?? '') === 'dinamis' || $indikator !== null) ? 1 : 0),
            'is_periksa'      => $statusRow ? (int)$statusRow->is_periksa : 0,
            'catatan_periksa' => $statusRow ? $statusRow->catatan_periksa : null,
            'is_confirm'      => $statusRow ? (string)$statusRow->is_confirm : '0',
            'catatan'         => $statusRow ? ($statusRow->catatan ?? '-') : '-',
            'is_publish'      => $statusRow ? (int)$statusRow->is_publish : 0,
            'published_at'    => $statusRow ? $statusRow->published_at : null,
        ];

        // Lengkapi properti di $tabel agar view yang mengakses $tabel->catatan_periksa atau $tabel->tahun tetap berjalan mulus
        $tabel->tahun           = $tahunTabel->tahun;
        $tabel->periode_id      = $tahunTabel->periode_id;
        $tabel->link_tabel      = $tahunTabel->link_tabel;
        $tabel->is_dynamic      = $tahunTabel->is_dynamic;
        $tabel->is_periksa      = $tahunTabel->is_periksa;
        $tabel->catatan_periksa = $tahunTabel->catatan_periksa;
        $tabel->is_confirm      = $tahunTabel->is_confirm;
        $tabel->catatan         = $tahunTabel->catatan;
        $tabel->is_publish      = $tahunTabel->is_publish;
        $tabel->published_at    = $tahunTabel->published_at;

        return [
            'id_tabel'    => $idMaster,
            'tabel'       => $tabel,
            'indikator'   => $indikator,
            'tahun_tabel' => $tahunTabel,
            'tahunTabel'  => $tahunTabel,
            'api'         => $apiRow,
        ];
    }

    /**
     * Mengambil daftar tahun yang tersedia di t_nilai_dinamis untuk suatu indikator
     * Terurut ASC (misal [2021, 2022, 2023, 2024, 2025])
     */
    public function getAvailableYears(int $id_indikator, ?string $idUnitkerja = null): array
    {
        $builder = $this->db->table('t_nilai_dinamis')
            ->select('DISTINCT(tahun_data) AS tahun_data')
            ->where('id_indikator', $id_indikator);
        if ($idUnitkerja !== null && $idUnitkerja !== '' && strtoupper($idUnitkerja) !== 'SUM') {
            $builder->where('id_unitkerja', trim($idUnitkerja));
        }
        $rows = $builder->orderBy('tahun_data', 'ASC')
            ->get()
            ->getResultArray();

        return array_values(array_map(function ($r) {
            return (int)$r['tahun_data'];
        }, $rows));
    }

    /**
     * Menghapus nilai t_nilai_dinamis untuk 1 tahun_data tertentu (opsional per id_unitkerja)
     */
    public function deleteNilaiByTahun(int $id_indikator, int $tahun_data, ?string $idUnitkerja = null): bool
    {
        $builder = $this->db->table('t_nilai_dinamis')
            ->where('id_indikator', $id_indikator)
            ->where('tahun_data', $tahun_data);
        if ($idUnitkerja !== null) {
            $builder->where('id_unitkerja', trim($idUnitkerja));
        }
        return (bool)$builder->delete();
    }
}
