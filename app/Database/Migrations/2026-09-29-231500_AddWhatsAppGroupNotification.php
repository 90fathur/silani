<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddWhatsAppGroupNotification extends Migration
{
    public function up()
    {
        $fields = [
            'team_group_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'gateway_number',
            ],
            'notify_group_new_complaint' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
                'after'      => 'team_group_id',
            ],
        ];

        $this->forge->addColumn('whatsapp_settings', $fields);

        // Add template for new_complaint_group
        $db = \Config\Database::connect();
        $groupTemplate = "🚨 *NOTIFIKASI ADUAN MASUK - SILANI POLMAN*\n"
            . "Diskominfo SP Kab. Polewali Mandar\n\n"
            . "Telah masuk laporan gangguan internet baru dari OPD:\n\n"
            . "🎫 No Tiket: *{{ticket_number}}*\n"
            . "🏢 OPD: *{{opd}}*\n"
            . "📍 Lokasi/Ruang: {{location}}\n"
            . "👤 Pelapor: *{{nama_pelapor}}*\n"
            . "📱 No HP/WA: *{{phone}}*\n"
            . "🛠️ Kategori: {{problem}}\n"
            . "📝 Kendala:\n_{{description}}_\n\n"
            . "📸 *Foto Kendala dari Pelapor:*\n"
            . "{{photos}}\n\n"
            . "⏰ Waktu: {{created_at}}\n"
            . "🔗 *Lihat Detail Lengkap & Status:*\n"
            . "{{tracking_url}}\n\n"
            . "━━━━━━━━━━━━━━━━━━━━\n"
            . "📲 *PERINTAH CEPAT TEKNISI (Reply WA):*\n"
            . "👉 Ketik: *PROSES_{{ticket_number}}*\n"
            . "_(Untuk langsung klaim & mengerjakan aduan ini)_\n"
            . "━━━━━━━━━━━━━━━━━━━━\n"
            . "_SILANI POLMAN - Layanan Cepat Tanggap Gangguan Jaringan_";

        $db->table('notification_templates')->insert([
            'code'        => 'new_complaint_group',
            'name'        => 'Broadcast Aduan Baru ke Grup WA Tim Teknis',
            'description' => 'Otomatis dibroadcast ke Grup WhatsApp Tim Teknis / Monitoring saat ada aduan baru dari OPD.',
            'template'    => $groupTemplate,
            'is_active'   => 1,
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('whatsapp_settings', ['team_group_id', 'notify_group_new_complaint']);
        $db = \Config\Database::connect();
        $db->table('notification_templates')->where('code', 'new_complaint_group')->delete();
    }
}
