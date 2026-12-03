<?php

namespace App\Libraries\WhatsApp;

use App\Jobs\SendWhatsAppNotificationJob;

class WhatsAppNotificationService
{
    protected $db;
    protected CloudChatService $gateway;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->gateway = new CloudChatService();
    }

    /**
     * Enqueue a notification message and trigger sending job
     */
    public function enqueueMessage(?int $complaintId, string $phone, string $message): int
    {
        $message = CloudChatService::cleanWhatsAppText($message);
        $now = date('Y-m-d H:i:s');
        $normalizedPhone = $this->gateway->normalizePhone($phone);

        $this->db->table('whatsapp_messages')->insert([
            'complaint_id'   => $complaintId,
            'phone_number'   => $normalizedPhone,
            'direction'      => 'OUTBOUND',
            'message'        => $message,
            'provider'       => 'cloudchat',
            'status'         => 'PENDING',
            'retry_count'    => 0,
            'next_retry_at'  => $now,
            'created_at'     => $now,
            'updated_at'     => $now,
        ]);

        $messageId = (int) $this->db->insertID();

        // Attempt immediate dispatch via Job
        try {
            SendWhatsAppNotificationJob::processSingle($messageId);
        } catch (\Throwable $e) {
            log_message('error', "WhatsApp queue immediate processing error (Message #{$messageId}): " . $e->getMessage());
        }

        return $messageId;
    }

    /**
     * Get template content and replace placeholders
     */
    protected function renderTemplate(string $templateCode, array $variables): ?string
    {
        $templateRow = $this->db->table('notification_templates')
            ->where('code', $templateCode)
            ->where('is_active', 1)
            ->get()
            ->getRowArray();

        if (!$templateRow) {
            return null;
        }

        $content = $templateRow['template'];
        foreach ($variables as $key => $val) {
            $content = str_replace('{{' . $key . '}}', (string) $val, $content);
        }

        return $content;
    }

    /**
     * Fetch complete complaint dataset
     */
    public function getComplaintData(int $complaintId): ?array
    {
        return $this->db->table('complaints')
            ->select('complaints.*, opds.name as opd_name, problem_categories.name as category_name, technicians.name as technician_name, technicians.phone as technician_phone, internet_services.type as internet_type, internet_services.provider as internet_provider, internet_services.instansi_lokasi as internet_location, internet_services.service_type as internet_service_type, internet_services.nomor_internet, internet_services.nomor_telpon as internet_phone, internet_services.bandwidth as internet_bandwidth, internet_services.sc_number as internet_sc, internet_services.sid as internet_sid, internet_services.sales_order as internet_sales_order, internet_services.status as internet_status, internet_services.notes as internet_notes')
            ->join('opds', 'opds.id = complaints.opd_id', 'left')
            ->join('problem_categories', 'problem_categories.id = complaints.problem_category_id', 'left')
            ->join('technicians', 'technicians.id = complaints.technician_id', 'left')
            ->join('internet_services', 'internet_services.id = complaints.internet_service_id', 'left')
            ->where('complaints.id', $complaintId)
            ->get()
            ->getRowArray();
    }

    /**
     * 1. Send notification for New Complaint
     */
    public function sendNewComplaintNotification(int $complaintId): ?int
    {
        $c = $this->getComplaintData($complaintId);
        if (!$c) return null;

        $trackingUrl = site_url('tracking/' . $c['tracking_token']);

        $message = $this->renderTemplate('new_complaint', [
            'nama_pelapor'   => $c['reporter_name'],
            'ticket_number'  => $c['ticket_number'],
            'opd'            => $c['opd_name'] ?? 'OPD Pemkab Polman',
            'problem'        => $c['category_name'] ?? 'Gangguan Jaringan',
            'status'         => 'ADUAN BARU',
            'tracking_url'   => $trackingUrl,
        ]);

        if (!$message) {
            $message = "Halo *{$c['reporter_name']}*,\n\nLaporan aduan gangguan internet Anda telah kami terima.\n\n* No. Tiket: *{$c['ticket_number']}*\n* OPD: {$c['opd_name']}\n* Kendala: {$c['category_name']}\n* Status: *ADUAN BARU*\n\nPantau laporan:\n{$trackingUrl}\n\nUntuk cek melalui WhatsApp, ketik:\n*STATUS {$c['ticket_number']}*\n\n_SILANI POLMAN - Diskominfo SP Kab. Polewali Mandar_";
        }

        $res = $this->enqueueMessage($c['id'], $c['reporter_phone'], $message);

        // Kirim aduan baru ke Nomor HP Admin terlebih dahulu untuk diverifikasi & ditautkan data internet
        try {
            $this->sendNewComplaintToAdminNotification($complaintId);
        } catch (\Throwable $e) {
            log_message('error', "Failed sending new complaint #{$complaintId} alert to admin WA: " . $e->getMessage());
        }

        return $res;
    }

    /**
     * 1a. Send alert notification to Admin's WhatsApp number for verification & internet linking
     */
    public function sendNewComplaintToAdminNotification(int $complaintId): ?int
    {
        $setting = $this->db->table('whatsapp_settings')->get()->getRowArray();
        if (!$setting || empty($setting['is_enabled'])) {
            return null;
        }

        $adminPhone = !empty($setting['admin_phone']) ? $setting['admin_phone'] : '08124148559';
        if (empty($adminPhone) || empty($setting['notify_admin_new_complaint'])) {
            return null;
        }

        $c = $this->getComplaintData($complaintId);
        if (!$c) return null;

        $adminDetailUrl = site_url('admin/complaints/detail/' . $c['id']);
        $createdAtFormatted = date('d/m/Y H:i', strtotime($c['created_at'])) . ' WITA';

        $photos = $this->db->table('complaint_photos')
            ->where('complaint_id', $complaintId)
            ->where('type', 'reporter')
            ->get()
            ->getResultArray();

        $photoCount = count($photos);

        $message = "*[ NOTIFIKASI LAPORAN BARU MASUK - PERLU VERIFIKASI ]*\n"
            . "Diskominfo SP Kab. Polewali Mandar\n\n"
            . "Halo Admin, telah masuk aduan kendala baru dari OPD:\n\n"
            . "* No. Tiket: *{$c['ticket_number']}*\n"
            . "* OPD: *{$c['opd_name']}*\n"
            . "* Lokasi/Ruang: {$c['location']}\n"
            . "* Pelapor: *{$c['reporter_name']}* ({$c['reporter_phone']})\n"
            . "* Kendala: {$c['category_name']}\n"
            . "* Waktu: {$createdAtFormatted}\n"
            . "* Foto Terlampir: " . ($photoCount > 0 ? "Ada ({$photoCount} foto)" : "Tidak ada foto") . "\n\n"
            . "* Deskripsi Kendala:\n_{$c['description']}_\n\n"
            . "----------------------------------------\n"
            . "👉 *Buka Tiket untuk Verifikasi & Tautkan Data Internet:*\n"
            . "{$adminDetailUrl}\n"
            . "----------------------------------------\n"
            . "_Setelah Anda verifikasi dan tautkan data internet (SID/No. Internet) di atas, tiket ini akan otomatis diteruskan ke Grup WhatsApp Teknisi._";

        return $this->enqueueMessage($c['id'], $adminPhone, $message);
    }

    /**
     * 1b. Broadcast Verified Complaint directly to WhatsApp Technical Group
     */
    public function sendNewComplaintToGroupNotification(int $complaintId, bool $forceResend = false): ?int
    {
        $setting = $this->db->table('whatsapp_settings')->get()->getRowArray();
        if (!$setting || empty($setting['is_enabled']) || empty($setting['team_group_id']) || empty($setting['notify_group_new_complaint'])) {
            return null;
        }

        // Prevent duplicate broadcast unless forceResend is true
        if (!$forceResend) {
            $alreadySent = $this->db->table('whatsapp_messages')
                ->where('complaint_id', $complaintId)
                ->where('phone_number', $setting['team_group_id'])
                ->where('direction', 'OUTBOUND')
                ->whereIn('status', ['SUCCESS', 'SENT', 'PENDING'])
                ->countAllResults();

            if ($alreadySent > 0) {
                log_message('notice', "Complaint #{$complaintId} already broadcasted to WA group, skipping duplicate.");
                return null;
            }
        }

        $c = $this->getComplaintData($complaintId);
        if (!$c) return null;

        $trackingUrl = site_url('tracking/' . $c['tracking_token']);
        $createdAtFormatted = date('d/m/Y H:i', strtotime($c['created_at'])) . ' WITA';

        $photos = $this->db->table('complaint_photos')
            ->where('complaint_id', $complaintId)
            ->where('type', 'reporter')
            ->get()
            ->getResultArray();

        $photoLines = [];
        if (!empty($photos)) {
            foreach ($photos as $idx => $p) {
                $photoLines[] = '* [Foto ' . ($idx + 1) . ']: ' . base_url($p['file_path']);
            }
            $photosText = implode("\n", $photoLines);
        } else {
            $photosText = '-(Tidak ada foto kendala yang dilampirkan)-';
        }

        $internetInfo = $this->formatInternetInfo($c);

        $message = $this->renderTemplate('new_complaint_group', [
            'ticket_number' => $c['ticket_number'],
            'opd'           => $c['opd_name'] ?? 'OPD Pemkab Polman',
            'location'      => $c['location'] ?: '-',
            'nama_pelapor'  => $c['reporter_name'],
            'phone'         => $c['reporter_phone'],
            'problem'       => $c['category_name'] ?? 'Gangguan Jaringan',
            'description'   => $c['description'] ?: '-',
            'created_at'    => $createdAtFormatted,
            'photos'        => $photosText,
            'tracking_url'  => $trackingUrl,
            'internet_info' => $internetInfo,
            'sid'           => $c['internet_sid'] ?? '-',
            'nomor_internet'=> $c['nomor_internet'] ?? '-',
        ]);

        if ($message) {
            if (!empty($internetInfo)) {
                if (str_contains($message, '{{internet_info}}')) {
                    $message = str_replace('{{internet_info}}', $internetInfo, $message);
                } elseif (!str_contains($message, 'Titik Jaringan')) {
                    if (str_contains($message, '* Deskripsi Kendala:')) {
                        $message = str_replace('* Deskripsi Kendala:', $internetInfo . "* Deskripsi Kendala:", $message);
                    } else {
                        $message .= "\n\n" . $internetInfo;
                    }
                }
            }
        } else {
            $message = "*[ NOTIFIKASI ADUAN MASUK - SILANI POLMAN ]*\n"
                . "Diskominfo SP Kab. Polewali Mandar\n\n"
                . "Telah masuk laporan gangguan internet baru dari OPD:\n\n"
                . "* No. Tiket: *{$c['ticket_number']}*\n"
                . "* OPD: *{$c['opd_name']}*\n"
                . "* Lokasi/Ruang: {$c['location']}\n"
                . "* Pelapor: *{$c['reporter_name']}*\n"
                . "* Kontak WhatsApp: *{$c['reporter_phone']}*\n"
                . "* Kategori Kendala: {$c['category_name']}\n"
                . "* Waktu Laporan: {$createdAtFormatted}\n\n"
                . $internetInfo
                . "* Deskripsi Kendala:\n_{$c['description']}_\n\n"
                . "* Foto Kendala dari Pelapor:\n"
                . "{$photosText}\n\n"
                . "* Pantau Detail Lengkap & Status:\n"
                . "{$trackingUrl}\n\n"
                . "----------------------------------------\n"
                . "* PERINTAH CEPAT TEKNISI (Reply WA):\n"
                . "Ketik: *PROSES_{$c['ticket_number']}*\n"
                . "_(Untuk langsung klaim & mengerjakan aduan ini)_\n"
                . "----------------------------------------\n"
                . "_SILANI POLMAN - Layanan Cepat Tanggap Gangguan Jaringan_";
        }

        return $this->enqueueMessage($c['id'], $setting['team_group_id'], $message);
    }

    /**
     * 2. Send notification for Verified Complaint
     */
    public function sendVerifiedNotification(int $complaintId): ?int
    {
        $c = $this->getComplaintData($complaintId);
        if (!$c) return null;

        $trackingUrl = site_url('tracking/' . $c['tracking_token']);

        $message = $this->renderTemplate('verified', [
            'nama_pelapor'   => $c['reporter_name'],
            'ticket_number'  => $c['ticket_number'],
            'opd'            => $c['opd_name'] ?? 'OPD',
            'location'       => $c['location'],
            'status'         => 'DIVERIFIKASI',
            'tracking_url'   => $trackingUrl,
        ]);

        if (!$message) {
            $message = "Halo *{$c['reporter_name']}*\n\nAduan tiket *{$c['ticket_number']}* telah *DIVERIFIKASI* oleh helpdesk Diskominfo SP Polman.\nPetugas sedang menyiapkan penugasan teknisi ke lokasi.\n\nPantau status:\n{$trackingUrl}\n\n_SILANI POLMAN_";
        }

        return $this->enqueueMessage($c['id'], $c['reporter_phone'], $message);
    }

    /**
     * 3. Send notification for Technician Assigned
     * (Sends to Reporter AND sends to Technician)
     */
    public function sendAssignedNotification(int $complaintId): array
    {
        $c = $this->getComplaintData($complaintId);
        if (!$c) return [];

        $trackingUrl = site_url('tracking/' . $c['tracking_token']);
        $technicianUrl = site_url('admin/complaints/detail/' . $c['id']);

        $resultIds = [];

        // Notification to Reporter
        $msgReporter = $this->renderTemplate('assigned_reporter', [
            'nama_pelapor'     => $c['reporter_name'],
            'ticket_number'    => $c['ticket_number'],
            'opd'              => $c['opd_name'] ?? 'OPD',
            'technician_name'  => $c['technician_name'] ?? 'Teknisi Helpdesk',
            'technician_phone' => $c['technician_phone'] ?? '-',
            'status'           => 'DITUGASKAN',
            'tracking_url'     => $trackingUrl,
        ]);

        if (!$msgReporter) {
            $msgReporter = "Halo *{$c['reporter_name']}*,\n\nTeknisi telah ditugaskan untuk menangani aduan Anda.\n\n* No. Tiket: *{$c['ticket_number']}*\n* OPD: {$c['opd_name']}\n* Nama Teknisi: *{$c['technician_name']}* ({$c['technician_phone']})\n* Status: *DITUGASKAN*\n\nPantau laporan:\n{$trackingUrl}\n\n_SILANI POLMAN - Diskominfo SP Kab. Polewali Mandar_";
        }

        $resultIds['reporter'] = $this->enqueueMessage($c['id'], $c['reporter_phone'], $msgReporter);

        // Notification to Technician (if phone available)
        if (!empty($c['technician_phone'])) {
            $internetInfo = $this->formatInternetInfo($c);

            $msgTechnician = $this->renderTemplate('assigned_technician', [
                'ticket_number'  => $c['ticket_number'],
                'opd'            => $c['opd_name'] ?? 'OPD',
                'location'       => $c['location'],
                'reporter'       => $c['reporter_name'],
                'phone'          => $c['reporter_phone'],
                'problem'        => $c['category_name'] ?? 'Gangguan Internet',
                'description'    => $c['description'],
                'sid'            => $c['internet_sid'] ?? '-',
                'nomor_internet' => $c['nomor_internet'] ?? '-',
                'internet_info'  => $internetInfo,
                'tracking_url'   => $trackingUrl,
                'technician_url' => $trackingUrl,
            ]);

            if ($msgTechnician) {
                if (!empty($internetInfo)) {
                    if (str_contains($msgTechnician, '{{internet_info}}')) {
                        $msgTechnician = str_replace('{{internet_info}}', $internetInfo, $msgTechnician);
                    } elseif (!str_contains($msgTechnician, 'Titik Jaringan')) {
                        if (str_contains($msgTechnician, '----------------------------------------')) {
                            $msgTechnician = preg_replace('/----------------------------------------/', $internetInfo . "----------------------------------------", $msgTechnician, 1);
                        } else {
                            $msgTechnician .= "\n\n" . $internetInfo;
                        }
                    }
                }
            } else {
                $msgTechnician = "*[ PENUGASAN PENANGANAN GANGGUAN INTERNET ]*\n"
                    . "Diskominfo SP Kab. Polewali Mandar\n\n"
                    . "* No. Tiket: *{$c['ticket_number']}*\n"
                    . "* OPD: *{$c['opd_name']}*\n"
                    . "* Lokasi: {$c['location']}\n"
                    . "* Pelapor: {$c['reporter_name']} ({$c['reporter_phone']})\n"
                    . "* Kendala: " . ($c['category_name'] ?? 'Gangguan Jaringan') . "\n"
                    . "* Keterangan: {$c['description']}\n\n"
                    . $internetInfo
                    . "----------------------------------------\n"
                    . "* PERINTAH RESPON CEPAT TEKNISI:\n\n"
                    . "1. Mulai Kerjakan di Lokasi:\n"
                    . "Balas chat ini:\n"
                    . "*PROSES_{$c['ticket_number']}*\n"
                    . "_(atau: PROSES {$c['ticket_number']})_\n\n"
                    . "2. Selesai Penanganan:\n"
                    . "Balas chat ini:\n"
                    . "*SELESAI_{$c['ticket_number']} <catatan/solusi>*\n\n"
                    . "3. Menunggu Alat / Pihak Ketiga:\n"
                    . "*MENUNGGU_{$c['ticket_number']} <alasan>*\n\n"
                    . "4. Cek Semua Tugas Aktif:\n"
                    . "Ketik: *TUGAS*\n\n"
                    . "Foto Aduan & Tracking Publik:\n"
                    . "{$trackingUrl}\n"
                    . "----------------------------------------\n"
                    . "_SILANI POLMAN_";
            }

            $resultIds['technician'] = $this->enqueueMessage($c['id'], $c['technician_phone'], $msgTechnician);
        }

        return $resultIds;
    }

    /**
     * 4. Send notification for Status Processing
     */
    public function sendProcessingNotification(int $complaintId): ?int
    {
        $c = $this->getComplaintData($complaintId);
        if (!$c) return null;

        $trackingUrl = site_url('tracking/' . $c['tracking_token']);

        $message = $this->renderTemplate('processing', [
            'nama_pelapor'    => $c['reporter_name'],
            'ticket_number'   => $c['ticket_number'],
            'opd'             => $c['opd_name'] ?? 'OPD',
            'problem'         => $c['category_name'] ?? 'Kendala Internet',
            'technician_name' => $c['technician_name'] ?? 'Tim Teknisi Diskominfo',
            'tracking_url'    => $trackingUrl,
        ]);

        if (!$message) {
            $message = "Halo *{$c['reporter_name']}*\n\nAduan *{$c['ticket_number']}* saat ini *SEDANG DIPROSES* oleh teknisi {$c['technician_name']}.\nTim sedang melakukan perbaikan di lokasi/jaringan.\n\nPantau laporan:\n{$trackingUrl}\n\n_SILANI POLMAN_";
        }

        return $this->enqueueMessage($c['id'], $c['reporter_phone'], $message);
    }

    /**
     * 5. Send notification for Status Waiting (Pending components/vendor)
     */
    public function sendWaitingNotification(int $complaintId, string $notes = ''): ?int
    {
        $c = $this->getComplaintData($complaintId);
        if (!$c) return null;

        $trackingUrl = site_url('tracking/' . $c['tracking_token']);

        $message = $this->renderTemplate('waiting', [
            'nama_pelapor'  => $c['reporter_name'],
            'ticket_number' => $c['ticket_number'],
            'opd'           => $c['opd_name'] ?? 'OPD',
            'notes'         => $notes ?: ($c['admin_notes'] ?? 'Menunggu ketersediaan suku cadang/koordinasi vendor.'),
            'tracking_url'  => $trackingUrl,
        ]);

        return $this->enqueueMessage($c['id'], $c['reporter_phone'], $message);
    }

    /**
     * 6. Send notification for Status Resolved
     */
    public function sendResolvedNotification(int $complaintId): ?int
    {
        $c = $this->getComplaintData($complaintId);
        if (!$c) return null;

        $trackingUrl = site_url('tracking/' . $c['tracking_token']);

        $message = $this->renderTemplate('resolved', [
            'nama_pelapor'    => $c['reporter_name'],
            'ticket_number'   => $c['ticket_number'],
            'opd'             => $c['opd_name'] ?? 'OPD',
            'technician_name' => $c['technician_name'] ?? 'Tim Teknisi Diskominfo',
            'action_taken'    => $c['action_taken'] ?? 'Pemeriksaan dan perbaikan koneksi',
            'solution'        => $c['solution'] ?? 'Jaringan kembali normal',
            'tracking_url'    => $trackingUrl,
        ]);

        if (!$message) {
            $message = "Halo *{$c['reporter_name']}*,\n\nAduan internet Anda *{$c['ticket_number']}* telah *SELESAI* ditangani.\n\n* Teknisi: {$c['technician_name']}\n* Penanganan: {$c['action_taken']}\n* Solusi: {$c['solution']}\n\nMohon lakukan konfirmasi penyelesaian pada link tracking di bawah ini:\n{$trackingUrl}\n\nTerima kasih.\n_SILANI POLMAN - Diskominfo SP Kab. Polewali Mandar_";
        }

        return $this->enqueueMessage($c['id'], $c['reporter_phone'], $message);
    }

    /**
     * 7. Send notification for Reopened Complaint
     */
    public function sendReopenedNotification(int $complaintId, string $reason = ''): ?int
    {
        $c = $this->getComplaintData($complaintId);
        if (!$c) return null;

        $trackingUrl = site_url('tracking/' . $c['tracking_token']);

        $message = $this->renderTemplate('reopened', [
            'nama_pelapor'   => $c['reporter_name'],
            'ticket_number'  => $c['ticket_number'],
            'opd'            => $c['opd_name'] ?? 'OPD',
            'reopen_reason'  => $reason ?: ($c['reopen_reason'] ?? 'Pelapor melaporkan kendala masih terjadi.'),
            'tracking_url'   => $trackingUrl,
        ]);

        // Send to reporter
        $this->enqueueMessage($c['id'], $c['reporter_phone'], $message);

        // Also notify technician if assigned
        if (!empty($c['technician_phone'])) {
            $adminAlert = "*[ PEMBERITAHUAN ADUAN DIBUKA KEMBALI ]*\n\n* No. Tiket: *{$c['ticket_number']}*\n* OPD: {$c['opd_name']}\n* Pelapor: {$c['reporter_name']} ({$c['reporter_phone']})\n* Alasan: {$reason}\n\nDetail:\n" . site_url('admin/complaints/detail/' . $c['id']);
            $this->enqueueMessage($c['id'], $c['technician_phone'], $adminAlert);
        }

        return $c['id'];
    }

    /**
     * 8. Send notification for Rejected Complaint
     */
    public function sendRejectedNotification(int $complaintId, string $reason = ''): ?int
    {
        $c = $this->getComplaintData($complaintId);
        if (!$c) return null;

        $trackingUrl = site_url('tracking/' . $c['tracking_token']);

        $message = $this->renderTemplate('rejected', [
            'nama_pelapor'  => $c['reporter_name'],
            'ticket_number' => $c['ticket_number'],
            'opd'           => $c['opd_name'] ?? 'OPD',
            'notes'         => $reason ?: ($c['admin_notes'] ?? 'Laporan tidak sesuai ketentuan atau di luar wewenang.'),
            'tracking_url'  => $trackingUrl,
        ]);

        return $this->enqueueMessage($c['id'], $c['reporter_phone'], $message);
    }

    /**
     * Format linked internet circuit information for WhatsApp messages (supports Telkom WMS/HSI and other ISPs)
     */
    private function formatInternetInfo(array $c): string
    {
        $type     = strtoupper(trim($c['internet_type'] ?? ''));
        $provider = trim($c['internet_provider'] ?? '');

        if (empty($c['internet_service_id']) && empty($type) && empty($c['internet_sid']) && empty($c['nomor_internet'])) {
            return '';
        }

        $isTelkom = ($provider === '' || strcasecmp($provider, 'Telkom') === 0);

        if ($isTelkom && ($type === 'WMS' || (!empty($c['internet_sid']) && empty($c['nomor_internet'])))) {
            return "* Titik Jaringan WMS Terdaftar:\n"
                . "  • Lokasi: " . ($c['internet_location'] ?: ($c['opd_name'] ?? '-')) . "\n"
                . "  • SID: *" . ($c['internet_sid'] ?: '-') . "*\n"
                . "  • Bandwidth: " . ($c['internet_bandwidth'] ?: '-') . "\n\n";
        }

        if ($isTelkom && $type === 'HSI') {
            return "* Titik Jaringan HSI Terdaftar:\n"
                . "  • Instansi: " . ($c['internet_location'] ?: ($c['opd_name'] ?? '-')) . "\n"
                . "  • No. Internet: *" . ($c['nomor_internet'] ?: '-') . "*\n"
                . "  • No. Telpon: " . ($c['internet_phone'] ?: '-') . "\n"
                . "  • SC: " . ($c['internet_sc'] ?: '-') . "\n\n";
        }

        // Generic / Multi-ISP format
        $label = trim($provider . ($type ? " - {$type}" : '')) ?: 'Internet';
        $lines = [
            "* Titik Jaringan ({$label}) Terdaftar:",
            "  • Lokasi: " . ($c['internet_location'] ?: ($c['opd_name'] ?? '-')),
        ];
        if (!empty($c['nomor_internet'])) {
            $lines[] = "  • ID Pelanggan / No. Internet: *" . $c['nomor_internet'] . "*";
        }
        if (!empty($c['internet_sid'])) {
            $lines[] = "  • SID / Circuit ID: *" . $c['internet_sid'] . "*";
        }
        if (!empty($c['internet_bandwidth'])) {
            $lines[] = "  • Bandwidth: " . $c['internet_bandwidth'];
        }
        if (!empty($c['internet_phone'])) {
            $lines[] = "  • No. Telpon: " . $c['internet_phone'];
        }

        return implode("\n", $lines) . "\n\n";
    }
}
