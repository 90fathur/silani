<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateTechnicianWorkflow extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        $techTemplate = "🔧 *PENUGASAN ADUAN GANGGUAN INTERNET*\n"
            . "Diskominfo SP Kab. Polewali Mandar\n\n"
            . "🎫 No Tiket: *{{ticket_number}}*\n"
            . "🏢 OPD: *{{opd}}*\n"
            . "📍 Lokasi: {{location}}\n"
            . "👤 Pelapor: {{reporter}} ({{phone}})\n"
            . "🛠️ Kendala: {{problem}}\n"
            . "📝 Keterangan: {{description}}\n\n"
            . "━━━━━━━━━━━━━━━━━━━━\n"
            . "📲 *PERINTAH RESPON CEPAT TEKNISI:*\n\n"
            . "1️⃣ *Mulai Kerjakan di Lokasi:*\n"
            . "Balas chat ini:\n"
            . "👉 *PROSES_{{ticket_number}}*\n"
            . "_(atau: PROSES {{ticket_number}})_\n\n"
            . "2️⃣ *Selesai Penanganan:*\n"
            . "Balas chat ini:\n"
            . "👉 *SELESAI_{{ticket_number}} <catatan/solusi>*\n"
            . "Contoh: *SELESAI_{{ticket_number}} Perbaikan koneksi LAN & reset access point normal*\n\n"
            . "3️⃣ *Menunggu Alat / Pihak Ketiga:*\n"
            . "👉 *MENUNGGU_{{ticket_number}} <alasan>*\n\n"
            . "4️⃣ *Cek Semua Tugas Aktif Anda:*\n"
            . "👉 Ketik: *TUGAS*\n\n"
            . "🔗 Foto Aduan & Tracking Publik:\n"
            . "{{tracking_url}}\n"
            . "━━━━━━━━━━━━━━━━━━━━\n"
            . "_SILANI POLMAN - Respons Cepat Aduan Jaringan OPD_";

        $db->table('notification_templates')
            ->where('code', 'assigned_technician')
            ->update([
                'template'    => $techTemplate,
                'description' => 'Dikirim ke WhatsApp teknisi berisi detail laporan dan format balasan cepat (PROSES / SELESAI).',
                'updated_at'  => date('Y-m-d H:i:s'),
            ]);
    }

    public function down()
    {
        // Revert to basic template if needed
    }
}
