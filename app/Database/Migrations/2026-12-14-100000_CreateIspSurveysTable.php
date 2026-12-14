<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateIspSurveysTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            // I. Identitas OPD & Responden
            'opd_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'opd_name_custom' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'isp_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'respondent_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'respondent_role' => [
                'type'       => 'VARCHAR',
                'constraint' => 80,
            ],
            'respondent_phone' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
            ],
            'usage_period' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            // II. Pola Penggunaan & Riwayat Gangguan
            'device_count' => [
                'type'       => 'VARCHAR',
                'constraint' => 60,
            ],
            'main_activities' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'outage_frequency' => [
                'type'       => 'VARCHAR',
                'constraint' => 60,
            ],
            'peak_slow_time' => [
                'type'       => 'VARCHAR',
                'constraint' => 80,
            ],
            'isp_response_speed' => [
                'type'       => 'VARCHAR',
                'constraint' => 80,
            ],
            // III. Penilaian Kualitas Layanan (1-5)
            'score_spbe_speed' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'unsigned'   => true,
            ],
            'score_meeting_stability' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'unsigned'   => true,
            ],
            'score_upload_download' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'unsigned'   => true,
            ],
            'score_concurrent_users' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'unsigned'   => true,
            ],
            'score_tech_response' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'unsigned'   => true,
            ],
            'score_installation' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'unsigned'   => true,
            ],
            // Pertanyaan Tambahan Dinamis
            'wifi_coverage_area' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'comparison_prev_isp' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'speedtest_download_mbps' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
                'null'       => true,
            ],
            'speedtest_upload_mbps' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
                'null'       => true,
            ],
            'most_needed_improvement' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            // IV. Rekomendasi OPD & Catatan
            'recommendation' => [
                'type'       => 'VARCHAR',
                'constraint' => 80,
            ],
            'notes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'ip_address' => [
                'type'       => 'VARCHAR',
                'constraint' => 45,
                'null'       => true,
            ],
            'user_agent' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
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

        $this->forge->addKey('id', true);
        $this->forge->addKey('opd_id');
        $this->forge->addKey('isp_name');
        $this->forge->addKey('recommendation');
        $this->forge->createTable('isp_surveys', true);
    }

    public function down()
    {
        $this->forge->dropTable('isp_surveys', true);
    }
}
