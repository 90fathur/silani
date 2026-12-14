<?php

namespace App\Database\Migrations;

use App\Libraries\SurveyConfig;
use CodeIgniter\Database\Migration;

class CreateSurveyFormsTable extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        // 1. Create survey_forms table
        if (!$db->tableExists('survey_forms')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'slug' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                ],
                'title' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'isp_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                'period_label' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'default'    => 'Desember 2026',
                ],
                'config_json' => [
                    'type' => 'LONGTEXT',
                    'null' => true,
                ],
                'is_active' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                ],
                'is_default' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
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
            $this->forge->addUniqueKey('slug');
            $this->forge->createTable('survey_forms', true);
        }

        // 2. Add survey_form_id column to isp_surveys
        if ($db->tableExists('isp_surveys') && !$db->fieldExists('survey_form_id', 'isp_surveys')) {
            $this->forge->addColumn('isp_surveys', [
                'survey_form_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'id',
                ],
            ]);
            $db->query("CREATE INDEX idx_isp_surveys_form_id ON isp_surveys (survey_form_id)");
        }

        // 3. Seed default survey form from existing SurveyConfig if empty
        if ($db->table('survey_forms')->countAllResults() === 0) {
            $cfg = SurveyConfig::get();
            $now = date('Y-m-d H:i:s');
            $db->table('survey_forms')->insert([
                'slug'         => 'default',
                'title'        => $cfg['survey_title'] ?? 'Survei Kepuasan & Evaluasi Layanan Internet Uji Coba',
                'isp_name'     => $cfg['fixed_isp'] ?? null,
                'period_label' => $cfg['period_label'] ?? 'Desember 2026',
                'config_json'  => json_encode($cfg, JSON_UNESCAPED_UNICODE),
                'is_active'    => 1,
                'is_default'   => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ]);

            $defaultId = (int) $db->insertID();
            if ($defaultId > 0 && $db->tableExists('isp_surveys')) {
                $db->table('isp_surveys')
                    ->where('survey_form_id IS NULL', null, false)
                    ->update(['survey_form_id' => $defaultId]);
            }
        }
    }

    public function down()
    {
        $db = \Config\Database::connect();
        if ($db->tableExists('isp_surveys') && $db->fieldExists('survey_form_id', 'isp_surveys')) {
            try {
                $db->query("DROP INDEX idx_isp_surveys_form_id ON isp_surveys");
            } catch (\Throwable $e) {
                // Ignore
            }
            $this->forge->dropColumn('isp_surveys', 'survey_form_id');
        }
        $this->forge->dropTable('survey_forms', true);
    }
}
