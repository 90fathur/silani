<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class EnsureWhatsAppGroupColumns extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        $fields = [];

        if (!$db->fieldExists('team_group_id', 'whatsapp_settings')) {
            $fields['team_group_id'] = [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'gateway_number',
            ];
        }

        if (!$db->fieldExists('notify_group_new_complaint', 'whatsapp_settings')) {
            $fields['notify_group_new_complaint'] = [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
                'after'      => 'team_group_id',
            ];
        }

        if (!empty($fields)) {
            $this->forge->addColumn('whatsapp_settings', $fields);
        }
    }

    public function down()
    {
        // No action needed
    }
}
