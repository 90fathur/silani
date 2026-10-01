<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAdminPhoneToWhatsAppSettings extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        $fields = [];

        if (!$db->fieldExists('admin_phone', 'whatsapp_settings')) {
            $fields['admin_phone'] = [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => '08124148559',
                'null'       => true,
                'after'      => 'team_group_id',
            ];
        }

        if (!$db->fieldExists('notify_admin_new_complaint', 'whatsapp_settings')) {
            $fields['notify_admin_new_complaint'] = [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
                'after'      => 'admin_phone',
            ];
        }

        if (!empty($fields)) {
            $this->forge->addColumn('whatsapp_settings', $fields);
        }

        // Set default value for existing row
        $db->table('whatsapp_settings')->where('id', 1)->update([
            'admin_phone'                => '08124148559',
            'notify_admin_new_complaint' => 1,
        ]);
    }

    public function down()
    {
        $db = \Config\Database::connect();
        if ($db->fieldExists('admin_phone', 'whatsapp_settings')) {
            $this->forge->dropColumn('whatsapp_settings', 'admin_phone');
        }
        if ($db->fieldExists('notify_admin_new_complaint', 'whatsapp_settings')) {
            $this->forge->dropColumn('whatsapp_settings', 'notify_admin_new_complaint');
        }
    }
}
