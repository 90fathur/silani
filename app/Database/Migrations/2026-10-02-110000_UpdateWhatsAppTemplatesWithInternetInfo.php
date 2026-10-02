<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateWhatsAppTemplatesWithInternetInfo extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        // 1. Update new_complaint_group template
        $groupTemplate = "*[ NOTIFIKASI ADUAN MASUK - SILANI POLMAN ]*\n"
            . "Diskominfo SP Kab. Polewali Mandar\n\n"
            . "Telah masuk laporan gangguan internet baru dari OPD:\n\n"
            . "* No. Tiket: *{{ticket_number}}*\n"
            . "* OPD: *{{opd}}*\n"
            . "* Lokasi/Ruang: {{location}}\n"
            . "* Pelapor: *{{nama_pelapor}}*\n"
            . "* Kontak WhatsApp: *{{phone}}*\n"
            . "* Kategori Kendala: {{problem}}\n"
            . "* Waktu Laporan: {{created_at}}\n\n"
            . "{{internet_info}}"
            . "* Deskripsi Kendala:\n_{{description}}_\n\n"
            . "* Foto Kendala dari Pelapor:\n"
            . "{{photos}}\n\n"
            . "* Pantau Detail Lengkap & Status:\n"
            . "{{tracking_url}}\n\n"
            . "----------------------------------------\n"
            . "* PERINTAH CEPAT TEKNISI (Reply WA):\n"
            . "Ketik: *PROSES_{{ticket_number}}*\n"
            . "_(Untuk langsung klaim & mengerjakan aduan ini)_\n"
            . "----------------------------------------\n"
            . "_SILANI POLMAN - Layanan Cepat Tanggap Gangguan Jaringan_";

        $db->table('notification_templates')
            ->where('code', 'new_complaint_group')
            ->update(['template' => $groupTemplate]);

        // 2. Update assigned_technician template
        $techTemplate = "*[ PENUGASAN PENANGANAN GANGGUAN INTERNET ]*\n"
            . "Diskominfo SP Kab. Polewali Mandar\n\n"
            . "Anda ditugaskan untuk menangani aduan berikut:\n\n"
            . "* No. Tiket: *{{ticket_number}}*\n"
            . "* OPD: *{{opd}}*\n"
            . "* Lokasi: {{location}}\n"
            . "* Pelapor: {{reporter}} ({{phone}})\n"
            . "* Kendala: {{problem}}\n"
            . "* Keterangan: {{description}}\n\n"
            . "{{internet_info}}"
            . "----------------------------------------\n"
            . "* PERINTAH RESPON CEPAT TEKNISI:\n\n"
            . "1. Mulai Kerjakan di Lokasi:\n"
            . "Balas chat ini:\n"
            . "*PROSES_{{ticket_number}}*\n"
            . "_(atau: PROSES {{ticket_number}})_\n\n"
            . "2. Selesai Penanganan:\n"
            . "Balas chat ini:\n"
            . "*SELESAI_{{ticket_number}} <catatan/solusi>*\n\n"
            . "3. Menunggu Alat / Pihak Ketiga:\n"
            . "*MENUNGGU_{{ticket_number}} <alasan>*\n\n"
            . "4. Cek Semua Tugas Aktif:\n"
            . "Ketik: *TUGAS*\n\n"
            . "Foto Kendala & Tracking:\n"
            . "{{tracking_url}}\n"
            . "----------------------------------------\n"
            . "_SILANI POLMAN_";

        $db->table('notification_templates')
            ->where('code', 'assigned_technician')
            ->update(['template' => $techTemplate]);
    }

    public function down()
    {
        // No down needed
    }
}
