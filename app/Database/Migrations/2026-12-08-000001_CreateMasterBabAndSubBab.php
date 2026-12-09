<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMasterBabAndSubBab extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('m_bab')) {
            $this->forge->addField([
                'id_bab' => [
                    'type'           => 'INT',
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'kode_bab' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => false,
                ],
                'nama_bab' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => false,
                ],
                'urutan' => [
                    'type'    => 'INT',
                    'default' => 0,
                    'null'    => false,
                ],
                'is_active' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                    'null'       => false,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);

            $this->forge->addKey('id_bab', true);
            $this->forge->addUniqueKey('kode_bab', 'uk_m_bab_kode');
            $this->forge->addKey(['is_active', 'urutan'], false, false, 'idx_m_bab_active_urutan');
            $this->forge->createTable('m_bab', true);
        }

        if (!$this->db->tableExists('m_sub_bab')) {
            $this->forge->addField([
                'id_sub_bab' => [
                    'type'           => 'INT',
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'id_bab' => [
                    'type'     => 'INT',
                    'unsigned' => true,
                    'null'     => false,
                ],
                'kode_sub_bab' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 30,
                    'null'       => false,
                ],
                'nama_sub_bab' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => false,
                ],
                'urutan' => [
                    'type'    => 'INT',
                    'default' => 0,
                    'null'    => false,
                ],
                'is_active' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                    'null'       => false,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);

            $this->forge->addKey('id_sub_bab', true);
            $this->forge->addUniqueKey('kode_sub_bab', 'uk_m_sub_bab_kode');
            $this->forge->addKey(['id_bab', 'is_active', 'urutan'], false, false, 'idx_m_sub_bab_parent');
            $this->forge->addForeignKey('id_bab', 'm_bab', 'id_bab', 'CASCADE', 'CASCADE', 'fk_m_sub_bab_bab');
            $this->forge->createTable('m_sub_bab', true);
        }
    }

    public function down()
    {
        $this->forge->dropTable('m_sub_bab', true);
        $this->forge->dropTable('m_bab', true);
    }
}
