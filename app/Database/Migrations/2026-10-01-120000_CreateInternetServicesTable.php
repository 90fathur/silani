<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInternetServicesTable extends Migration
{
    public function up()
    {
        // 1. Create internet_services table
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'type' => [
                'type'       => 'ENUM',
                'constraint' => ['HSI', 'WMS'],
                'default'    => 'HSI',
            ],
            'opd_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'instansi_lokasi' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'service_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'nomor_internet' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
            ],
            'nomor_telpon' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
            ],
            'bandwidth' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
            ],
            'sc_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
            ],
            'sid' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
            ],
            'sales_order' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'ACTIVE',
            ],
            'notes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('type');
        $this->forge->addKey('opd_id');
        $this->forge->addKey('nomor_internet');
        $this->forge->addKey('sid');
        $this->forge->createTable('internet_services', true);

        // 2. Add internet_service_id to complaints table
        $db = \Config\Database::connect();
        if (!$db->fieldExists('internet_service_id', 'complaints')) {
            $this->forge->addColumn('complaints', [
                'internet_service_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'serial_number',
                ],
            ]);
        }
    }

    public function down()
    {
        $db = \Config\Database::connect();
        if ($db->fieldExists('internet_service_id', 'complaints')) {
            $this->forge->dropColumn('complaints', 'internet_service_id');
        }
        $this->forge->dropTable('internet_services', true);
    }
}
