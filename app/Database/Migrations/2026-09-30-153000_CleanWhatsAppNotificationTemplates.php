<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CleanWhatsAppNotificationTemplates extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        $templates = [
            'new_complaint' => [
                'name'        => 'Notifikasi Aduan Baru (Pelapor)',
                'template'    => "Halo *{{nama_pelapor}}*,\n\nLaporan aduan gangguan internet Anda telah berhasil diterima oleh Tim Helpdesk SILANI POLMAN.\n\n* No. Tiket: *{{ticket_number}}*\n* Instansi/OPD: {{opd}}\n* Kendala: {{problem}}\n* Status: *ADUAN BARU*\n\nPantau perkembangan perbaikan pada tautan berikut:\n{{tracking_url}}\n\nUntuk cek status via WhatsApp, ketik:\n*STATUS {{ticket_number}}*\n\nTerima kasih atas laporan Anda.\n_Diskominfo SP Kabupaten Polewali Mandar_",
            ],
            'new_complaint_group' => [
                'name'        => 'Broadcast Aduan Baru ke Grup WA Tim Teknis',
                'template'    => "*[ NOTIFIKASI ADUAN MASUK - SILANI POLMAN ]*\nDiskominfo SP Kab. Polewali Mandar\n\nTelah masuk laporan gangguan internet baru dari OPD:\n\n* No. Tiket: *{{ticket_number}}*\n* OPD: *{{opd}}*\n* Lokasi/Ruangan: {{location}}\n* Pelapor: *{{nama_pelapor}}*\n* Kontak WhatsApp: *{{phone}}*\n* Kategori Kendala: {{problem}}\n* Waktu Laporan: {{created_at}}\n\n* Deskripsi Kendala:\n_{{description}}_\n\n* Foto Kendala dari Pelapor:\n{{photos}}\n\n* Pantau Detail Lengkap & Status:\n{{tracking_url}}\n\n----------------------------------------\n* PERINTAH CEPAT TEKNISI (Reply WA):\nKetik: *PROSES_{{ticket_number}}*\n_(Untuk langsung klaim & mengerjakan aduan ini)_\n----------------------------------------\n_SILANI POLMAN - Layanan Cepat Tanggap Gangguan Jaringan_",
            ],
            'verified' => [
                'name'        => 'Notifikasi Aduan Diverifikasi (Pelapor)',
                'template'    => "Halo *{{nama_pelapor}}*,\n\nAduan nomor tiket *{{ticket_number}}* telah *DIVERIFIKASI* oleh helpdesk Diskominfo SP Polman.\nPetugas sedang menyiapkan penugasan teknisi ke lokasi.\n\nPantau status:\n{{tracking_url}}\n\n_SILANI POLMAN - Diskominfo SP Kab. Polewali Mandar_",
            ],
            'assigned_reporter' => [
                'name'        => 'Notifikasi Penugasan Teknisi (Pelapor)',
                'template'    => "Halo *{{nama_pelapor}}*,\n\nTeknisi telah ditugaskan untuk menangani aduan internet Anda:\n\n* No. Tiket: *{{ticket_number}}*\n* OPD: {{opd}}\n* Nama Teknisi: *{{technician_name}}* ({{technician_phone}})\n* Status: *DITUGASKAN*\n\nPantau laporan penanganan:\n{{tracking_url}}\n\n_SILANI POLMAN - Diskominfo SP Kab. Polewali Mandar_",
            ],
            'assigned_technician' => [
                'name'        => 'Notifikasi Surat Tugas (Teknisi)',
                'template'    => "*[ PENUGASAN PENANGANAN GANGGUAN INTERNET ]*\nDiskominfo SP Kab. Polewali Mandar\n\nAnda ditugaskan untuk menangani aduan berikut:\n\n* No. Tiket: *{{ticket_number}}*\n* OPD: *{{opd}}*\n* Lokasi: {{location}}\n* Pelapor: {{reporter}} ({{phone}})\n* Kendala: {{problem}}\n* Keterangan: {{description}}\n\n----------------------------------------\n* PERINTAH RESPON CEPAT TEKNISI:\n\n1. Mulai Kerjakan di Lokasi:\nBalas chat ini:\n*PROSES_{{ticket_number}}*\n_(atau: PROSES {{ticket_number}})_\n\n2. Selesai Penanganan:\nBalas chat ini:\n*SELESAI_{{ticket_number}} <catatan/solusi>*\n\n3. Menunggu Alat / Pihak Ketiga:\n*MENUNGGU_{{ticket_number}} <alasan>*\n\n4. Cek Semua Tugas Aktif:\nKetik: *TUGAS*\n\nFoto Kendala & Tracking:\n{{tracking_url}}\n----------------------------------------\n_SILANI POLMAN_",
            ],
            'processing' => [
                'name'        => 'Notifikasi Sedang Diproses (Pelapor)',
                'template'    => "Halo *{{nama_pelapor}}*,\n\nAduan *{{ticket_number}}* saat ini *SEDANG DIPROSES* oleh teknisi *{{technician_name}}*.\nTim teknisi sedang melakukan pemeriksaan dan perbaikan jaringan di lokasi.\n\nPantau laporan:\n{{tracking_url}}\n\n_SILANI POLMAN - Diskominfo SP Kab. Polewali Mandar_",
            ],
            'waiting' => [
                'name'        => 'Notifikasi Menunggu Sparepart/Vendor (Pelapor)',
                'template'    => "Halo *{{nama_pelapor}}*,\n\nPemberitahuan terkait penanganan aduan tiket *{{ticket_number}}* ({{opd}}):\nStatus saat ini: *MENUNGGU SPAREPART / PIHAK KETIGA*.\n\nKeterangan:\n_{{notes}}_\n\nTim akan segera melanjutkan perbaikan setelah komponen tersedia.\nPantau status:\n{{tracking_url}}\n\n_SILANI POLMAN - Diskominfo SP Kab. Polewali Mandar_",
            ],
            'resolved' => [
                'name'        => 'Notifikasi Aduan Selesai (Pelapor)',
                'template'    => "Halo *{{nama_pelapor}}*,\n\nAduan internet Anda tiket *{{ticket_number}}* telah *SELESAI* ditangani.\n\n* Teknisi: {{technician_name}}\n* Tindakan: {{action_taken}}\n* Solusi: {{solution}}\n* Status: *SELESAI*\n\nMohon lakukan konfirmasi apakah kendala sudah normal pada tautan berikut:\n{{tracking_url}}\n\nTerima kasih atas kerja samanya.\n_Diskominfo SP Kabupaten Polewali Mandar_",
            ],
            'reopened' => [
                'name'        => 'Notifikasi Aduan Dibuka Kembali (Pelapor/Teknisi)',
                'template'    => "*[ PEMBERITAHUAN ADUAN DIBUKA KEMBALI ]*\n\n* No. Tiket: *{{ticket_number}}*\n* OPD: {{opd}}\n* Pelapor: {{nama_pelapor}}\n* Alasan: {{reopen_reason}}\n* Status: *DIBUKA KEMBALI (REOPENED)*\n\nTim teknisi akan segera meninjau kembali laporan ini.\nDetail: {{tracking_url}}\n\n_SILANI POLMAN - Diskominfo SP Kab. Polewali Mandar_",
            ],
            'rejected' => [
                'name'        => 'Notifikasi Aduan Ditolak (Pelapor)',
                'template'    => "Halo *{{nama_pelapor}}*,\n\nMohon maaf, aduan internet tiket *{{ticket_number}}* tidak dapat diproses (*DITOLAK*).\n\nAlasan:\n_{{notes}}_\n\nDetail: {{tracking_url}}\n\n_Diskominfo SP Kabupaten Polewali Mandar_",
            ],
            'status_reply' => [
                'name'        => 'Balasan Cek Status WhatsApp',
                'template'    => "*[ STATUS TIKET {{ticket_number}} ]*\n\n* OPD: {{opd}}\n* Kendala: {{problem}}\n* Status: *{{status}}*\n* Teknisi: {{technician_name}}\n* Update: {{updated_at}}\n\nCatatan Terkini:\n_{{latest_note}}_\n\nDetail:\n{{tracking_url}}",
            ],
            'ticket_list_reply' => [
                'name'        => 'Balasan Command TIKET',
                'template'    => "*[ DAFTAR TIKET ANDA ]*\nNomor: {{phone}}\n\n{{ticket_list}}\n\nUntuk cek detail perkembangan, ketik:\n*STATUS <NO_TIKET>*\nContoh: *STATUS NET-2026-000001*\n\n_SILANI POLMAN - Diskominfo SP Kab. Polewali Mandar_",
            ],
            'help_reply' => [
                'name'        => 'Balasan Command BANTUAN',
                'template'    => "*[ LAYANAN ADUAN INTERNET SILANI POLMAN ]*\nKabupaten Polewali Mandar\n\nPerintah WhatsApp yang tersedia:\n\n1. *STATUS <NO_TIKET>*\n   Cek status & perkembangan tiket aduan.\n   Contoh: STATUS NET-2026-000001\n\n2. *TIKET*\n   Melihat semua tiket aktif yang terdaftar dengan nomor WA Anda.\n\n3. *BANTUAN*\n   Menampilkan petunjuk perintah ini.\n\nUntuk membuat laporan gangguan baru, silakan kunjungi website:\n{{app_url}}\n\n_Diskominfo SP Kabupaten Polewali Mandar_",
            ],
        ];

        foreach ($templates as $code => $data) {
            $existing = $db->table('notification_templates')->where('code', $code)->get()->getRowArray();
            if ($existing) {
                $db->table('notification_templates')->where('code', $code)->update([
                    'template'   => $data['template'],
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            } else {
                $db->table('notification_templates')->insert([
                    'code'        => $code,
                    'name'        => $data['name'],
                    'description' => 'Template notifikasi ' . $data['name'],
                    'template'    => $data['template'],
                    'is_active'   => 1,
                    'created_at'  => date('Y-m-d H:i:s'),
                    'updated_at'  => date('Y-m-d H:i:s'),
                ]);
            }
        }
    }

    public function down()
    {
        // No action needed
    }
}
