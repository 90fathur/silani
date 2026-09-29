<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Libraries\WhatsApp\CloudChatService;
use App\Libraries\WhatsApp\WhatsAppNotificationService;
use App\Models\ComplaintHistoryModel;
use CodeIgniter\HTTP\ResponseInterface;

class CloudChatWebhook extends BaseController
{
    protected CloudChatService $gateway;
    protected WhatsAppNotificationService $notifier;
    protected ComplaintHistoryModel $historyModel;
    protected $db;

    public function __construct()
    {
        $this->gateway      = new CloudChatService();
        $this->notifier     = new WhatsAppNotificationService();
        $this->historyModel = new ComplaintHistoryModel();
        $this->db           = \Config\Database::connect();
    }

    /**
     * Webhook entrypoint: POST /api/webhooks/cloudchat
     */
    public function index(): ResponseInterface
    {
        $rawPayload = (string) $this->request->getBody();
        $headers = [];
        foreach ($this->request->headers() as $name => $header) {
            $headers[strtolower($name)] = $header->getValueLine();
        }

        // 1. Verify webhook
        if (!$this->gateway->verifyWebhook($rawPayload, $headers)) {
            return $this->response->setStatusCode(401)->setJSON([
                'status'  => 'error',
                'message' => 'Invalid webhook secret/signature',
            ]);
        }

        $data = json_decode($rawPayload, true) ?: $this->request->getPost();

        if (empty($data)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Empty payload received',
            ]);
        }

        // 2. Identify event type (Message vs Status Receipt)
        $event = strtolower($data['event'] ?? $data['type'] ?? '');

        // Delivery receipt updates (Sent / Delivered / Read / Failed)
        if (
            str_contains($event, 'status') ||
            str_contains($event, 'delivery') ||
            str_contains($event, 'receipt') ||
            isset($data['status']) && (isset($data['message_id']) || isset($data['provider_message_id']) || isset($data['id']))
        ) {
            $this->handleStatusUpdate($data);
            return $this->response->setJSON(['status' => 'success', 'event' => 'receipt_processed']);
        }

        // Incoming message
        $this->handleIncomingMessage($data);

        return $this->response->setJSON(['status' => 'success', 'event' => 'message_processed']);
    }

    /**
     * Process message delivery receipts
     */
    protected function handleStatusUpdate(array $data): void
    {
        $providerMsgId = $data['message_id'] ?? $data['id'] ?? $data['provider_message_id'] ?? $data['data']['id'] ?? null;
        $statusStr = strtoupper($data['status'] ?? $data['data']['status'] ?? '');

        if (!$providerMsgId) {
            return;
        }

        $mappedStatus = match ($statusStr) {
            'SENT' => 'SENT',
            'DELIVERED', 'ACKNOWLEDGED' => 'DELIVERED',
            'READ', 'OPENED' => 'READ',
            'FAILED', 'UNDELIVERED', 'ERROR' => 'FAILED',
            default => null,
        };

        if (!$mappedStatus) {
            return;
        }

        $msg = $this->db->table('whatsapp_messages')->where('provider_message_id', $providerMsgId)->get()->getRowArray();
        if (!$msg) {
            return;
        }

        $updateData = [
            'status'     => $mappedStatus,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $now = date('Y-m-d H:i:s');
        if ($mappedStatus === 'SENT' && empty($msg['sent_at'])) {
            $updateData['sent_at'] = $now;
        } elseif ($mappedStatus === 'DELIVERED') {
            $updateData['delivered_at'] = $now;
        } elseif ($mappedStatus === 'READ') {
            $updateData['read_at'] = $now;
        } elseif ($mappedStatus === 'FAILED') {
            $updateData['failed_at'] = $now;
            $updateData['error_message'] = $data['error'] ?? $data['reason'] ?? 'Delivery failed reported by provider';
        }

        $this->db->table('whatsapp_messages')->where('id', $msg['id'])->update($updateData);
    }

    /**
     * Process incoming message
     */
    protected function handleIncomingMessage(array $payload): void
    {
        // Detect if message is sent inside a WhatsApp Group
        $rawFrom = (string) ($payload['from'] ?? $payload['chatId'] ?? $payload['data']['from'] ?? $payload['data']['chatId'] ?? '');
        $isGroup = str_contains($rawFrom, '@g.us');
        $groupJid = $isGroup ? $rawFrom : null;

        // Extract individual sender phone (in groups, participant holds the sender's phone)
        $rawSender = $payload['participant'] ?? $payload['data']['participant'] ?? $payload['from'] ?? $payload['sender'] ?? $payload['phone'] ?? $payload['data']['from'] ?? $payload['data']['sender'] ?? null;
        if (!$rawSender) {
            return;
        }

        // Clean sender (e.g. 6281234567890:1@s.whatsapp.net -> 6281234567890)
        $cleanSender = explode(':', explode('@', (string) $rawSender)[0])[0];
        $normalizedSender = $this->gateway->normalizePhone($cleanSender);

        // Extract message body
        $body = trim($payload['message'] ?? $payload['text'] ?? $payload['body'] ?? $payload['data']['message'] ?? $payload['data']['text'] ?? '');
        if (empty($body)) {
            return;
        }

        // Store inbound message into database
        $now = date('Y-m-d H:i:s');
        $this->db->table('whatsapp_messages')->insert([
            'complaint_id'        => null,
            'phone_number'        => $isGroup ? $groupJid : $normalizedSender,
            'direction'           => 'INBOUND',
            'message'             => ($isGroup ? "[Grup: {$normalizedSender}] " : "") . $body,
            'provider'            => 'cloudchat',
            'provider_message_id' => $payload['id'] ?? $payload['data']['id'] ?? ('IN-' . uniqid()),
            'status'              => 'DELIVERED',
            'sent_at'             => $now,
            'delivered_at'        => $now,
            'created_at'          => $now,
            'updated_at'          => $now,
        ]);

        $upperBody = strtoupper($body);

        // =========================================================================
        // A. PERINTAH TEKNISI LAPANGAN VIA WHATSAPP (MURNI TANPA LOGIN WEB)
        // =========================================================================

        // 1. PROSES / KERJAKAN (Contoh: PROSES_NET-2026-000001 atau PROSES NET-2026-000001)
        if (
            preg_match('/^(?:PROSES|KERJAKAN|DIKERJAKAN|KERJA|MULAI)[_\s\-]+(NET-\d{4}-\d{6})/i', $body, $m) ||
            preg_match('/^(NET-\d{4}-\d{6})[_\s\-]+(?:PROSES|KERJAKAN|DIKERJAKAN|KERJA|MULAI)/i', $body, $m)
        ) {
            $ticketNumber = strtoupper($m[1]);
            $this->handleTechnicianProcess($ticketNumber, $normalizedSender, $groupJid);
            return;
        }

        // 2. SELESAI / BERES (Contoh: SELESAI_NET-2026-000001 ganti kabel lan atau SELESAI NET-2026-000001)
        if (
            preg_match('/^(?:SELESAI|BERES|DONE)[_\s\-]+(NET-\d{4}-\d{6})(?:[\s\-_:]*(.*))?$/is', $body, $m) ||
            preg_match('/^(NET-\d{4}-\d{6})[_\s\-]+(?:SELESAI|BERES|DONE)(?:[\s\-_:]*(.*))?$/is', $body, $m)
        ) {
            $ticketNumber = strtoupper($m[1]);
            $notes = isset($m[2]) ? trim($m[2]) : '';
            $this->handleTechnicianSelesai($ticketNumber, $notes, $normalizedSender, $groupJid);
            return;
        }

        // 3. MENUNGGU / PENDING (Contoh: MENUNGGU_NET-2026-000001 butuh switch hub baru)
        if (preg_match('/^(?:MENUNGGU|PENDING|TUNDA)[_\s\-]+(NET-\d{4}-\d{6})(?:[\s\-_:]*(.*))?$/is', $body, $m)) {
            $ticketNumber = strtoupper($m[1]);
            $notes = isset($m[2]) ? trim($m[2]) : '';
            $this->handleTechnicianMenunggu($ticketNumber, $notes, $normalizedSender, $groupJid);
            return;
        }

        // 4. TUGAS / DAFTAR TUGAS (Melihat daftar tiket aktif teknisi)
        if (in_array($upperBody, ['TUGAS', 'DAFTAR TUGAS', 'CEK TUGAS', 'KERJAAN', 'MY TASK', 'TUGAS SAYA'])) {
            $tech = $this->getTechnicianByPhone($normalizedSender);
            if ($tech) {
                $this->handleTechnicianTaskList($normalizedSender, $tech);
                return;
            } else {
                // If not technician, fallback to checking reporter's complaints
                $this->processTicketListCommand($normalizedSender);
                return;
            }
        }

        // =========================================================================
        // B. PERINTAH UMUM & PELAPOR OPD
        // =========================================================================

        // 5. STATUS NET-XXXX-XXXXXX
        if (str_starts_with($upperBody, 'STATUS')) {
            $this->processStatusCommand($upperBody, $normalizedSender);
            return;
        }

        // 6. TIKET
        if ($upperBody === 'TIKET' || $upperBody === 'CEK TIKET' || $upperBody === 'DAFTAR TIKET') {
            $this->processTicketListCommand($normalizedSender);
            return;
        }

        // 7. BANTUAN / HELP / MENU
        if (in_array($upperBody, ['BANTUAN', 'HELP', 'MENU', 'INFO', 'HALO', 'HAI', 'P', 'ASSALAMUALAIKUM', 'START', '/START'])) {
            $this->processHelpCommand($normalizedSender);
            return;
        }

        // 8. Langsung ketik nomor tiket saja (misal: NET-2026-000001)
        if (preg_match('/NET-\d{4}-\d{6}/i', $upperBody, $matches)) {
            $this->processStatusCommand('STATUS ' . $matches[0], $normalizedSender);
            return;
        }

        // Jika pesan berasal dari dalam grup WhatsApp dan bukan perintah resmi, JANGAN balas untuk menghindari spamming grup
        if ($isGroup) {
            return;
        }

        // Default auto-reply untuk percakapan langsung (DM)
        $tech = $this->getTechnicianByPhone($normalizedSender);
        if ($tech) {
            $reply = "Halo *{$tech['name']}* (Tim Teknisi Diskominfo SP Polman)!\n\n"
                   . "📱 *Perintah WhatsApp Teknisi:*\n"
                   . "• *TUGAS* (Lihat pekerjaan aktif Anda)\n"
                   . "• *PROSES_<NO_TIKET>* (Mulai pengerjaan di lokasi)\n"
                   . "• *SELESAI_<NO_TIKET> <catatan>* (Selesai penanganan)\n"
                   . "• *MENUNGGU_<NO_TIKET> <alasan>* (Pending alat/vendor)\n"
                   . "• *BANTUAN* (Panduan lengkap)\n\n"
                   . "Contoh: *PROSES_NET-2026-000001*";
        } else {
            $reply = "Halo! Terima kasih telah menghubungi *Layanan Aduan Internet SILANI POLMAN*.\n\n"
                   . "Perintah yang dikenali:\n"
                   . "• *STATUS <NO_TIKET>* (Contoh: STATUS NET-2026-000001)\n"
                   . "• *TIKET* (Melihat tiket aktif nomor Anda)\n"
                   . "• *BANTUAN* (Petunjuk lengkap)\n\n"
                   . "Silakan ketik perintah di atas untuk melanjutkan.";
        }
        $this->notifier->enqueueMessage(null, $normalizedSender, $reply);
    }

    /**
     * Handler: Teknisi Mengirim PROSES_NOMORTIKET
     */
    protected function handleTechnicianProcess(string $ticketNumber, string $senderPhone, ?string $groupJid = null): void
    {
        $technician = $this->getTechnicianByPhone($senderPhone);
        if (!$technician) {
            $reply = "⚠️ Nomor WhatsApp Anda (*{$senderPhone}*) belum terdaftar sebagai Tim Teknisi Diskominfo SP Kab. Polewali Mandar.\n\n"
                   . "Perintah *PROSES* hanya dapat dijalankan oleh Tim Teknisi resmi.";
            $this->notifier->enqueueMessage(null, $senderPhone, $reply);
            return;
        }

        $complaint = $this->db->table('complaints')
            ->select('complaints.*, opds.name as opd_name, problem_categories.name as category_name')
            ->join('opds', 'opds.id = complaints.opd_id', 'left')
            ->join('problem_categories', 'problem_categories.id = complaints.problem_category_id', 'left')
            ->where('complaints.ticket_number', $ticketNumber)
            ->get()
            ->getRowArray();

        if (!$complaint) {
            $reply = "❌ Tiket *{$ticketNumber}* tidak ditemukan di sistem SILANI POLMAN. Mohon periksa kembali nomor tiket.";
            $this->notifier->enqueueMessage(null, $senderPhone, $reply);
            return;
        }

        // Check if already SELESAI or DITOLAK
        if ($complaint['status'] === 'SELESAI') {
            $reply = "ℹ️ Tiket *{$ticketNumber}* sudah berstatus *SELESAI* pada " . date('d/m/Y H:i', strtotime($complaint['resolved_at'] ?? $complaint['updated_at'])) . " WITA.";
            $this->notifier->enqueueMessage($complaint['id'], $senderPhone, $reply);
            return;
        }

        if ($complaint['status'] === 'DITOLAK') {
            $reply = "⚠️ Tiket *{$ticketNumber}* berstatus *DITOLAK* oleh Admin Helpdesk.";
            $this->notifier->enqueueMessage($complaint['id'], $senderPhone, $reply);
            return;
        }

        $now = date('Y-m-d H:i:s');
        $oldStatus = $complaint['status'];

        // Update complaint
        $updateData = [
            'status'             => 'DIPROSES',
            'process_started_at' => $complaint['process_started_at'] ?: $now,
            'technician_id'      => $complaint['technician_id'] ?: $technician['id'],
            'updated_at'         => $now,
        ];
        $this->db->table('complaints')->where('id', $complaint['id'])->update($updateData);

        // Update technician status to busy
        $this->db->table('technicians')->where('id', $technician['id'])->update([
            'status'     => 'busy',
            'updated_at' => $now,
        ]);

        // Insert complaint history
        $this->historyModel->log(
            (int) $complaint['id'],
            $oldStatus,
            'DIPROSES',
            $technician['name'],
            'Teknisi Lapangan',
            "Teknisi {$technician['name']} telah memulai pengerjaan/proses penanganan di lokasi (via WhatsApp)."
        );

        // Kirim notifikasi WhatsApp ke Pelapor OPD bahwa teknisi mulai mengerjakan
        try {
            $this->notifier->sendProcessingNotification((int) $complaint['id']);
        } catch (\Throwable $e) {
            log_message('error', 'Notification processing error: ' . $e->getMessage());
        }

        // Balasan konfirmasi ke WhatsApp Teknisi
        $timeStr = date('H:i');
        $replyTech = "✅ *STATUS TIKET BERHASIL DIUBAH*\n\n"
                   . "🎫 Tiket: *{$ticketNumber}*\n"
                   . "🏢 OPD: *{$complaint['opd_name']}*\n"
                   . "📍 Lokasi: {$complaint['location']}\n"
                   . "📌 Status: *DIPROSES / SEDANG DIKERJAKAN* 🔨\n"
                   . "🕐 Mulai: {$timeStr} WITA\n\n"
                   . "Pelapor (*{$complaint['reporter_name']}*) telah otomatis diinfokan via WhatsApp bahwa Anda sedang melakukan pengerjaan.\n\n"
                   . "━━━━━━━━━━━━━━━━━━━━\n"
                   . "Jika pekerjaan sudah selesai di lokasi, balas:\n"
                   . "👉 *SELESAI_{$ticketNumber} <catatan/solusi>*\n\n"
                   . "Contoh:\n"
                   . "*SELESAI_{$ticketNumber} Perbaikan kabel FO putus & redaman normal -20dBm*\n"
                   . "━━━━━━━━━━━━━━━━━━━━\n"
                   . "_SILANI POLMAN_";

        $this->notifier->enqueueMessage($complaint['id'], $senderPhone, $replyTech);

        // Jika perintah dikirim dari dalam Grup WhatsApp, berikan update singkat ke grup
        if (!empty($groupJid)) {
            $groupBroadcast = "📢 *TIKET DIKLAIM (SEDANG DIPROSES)*\n"
                . "🎫 Tiket: *{$ticketNumber}*\n"
                . "🏢 OPD: {$complaint['opd_name']}\n"
                . "👨‍🔧 Teknisi: *{$technician['name']}*\n"
                . "Status laporan OPD telah otomatis diperbarui.";
            $this->notifier->enqueueMessage($complaint['id'], $groupJid, $groupBroadcast);
        }
    }

    /**
     * Handler: Teknisi Mengirim SELESAI_NOMORTIKET <catatan>
     */
    protected function handleTechnicianSelesai(string $ticketNumber, string $notes, string $senderPhone, ?string $groupJid = null): void
    {
        $technician = $this->getTechnicianByPhone($senderPhone);
        if (!$technician) {
            $reply = "⚠️ Nomor WhatsApp Anda (*{$senderPhone}*) belum terdaftar sebagai Tim Teknisi Diskominfo SP Kab. Polewali Mandar.\n\n"
                   . "Perintah *SELESAI* hanya dapat dijalankan oleh Tim Teknisi resmi.";
            $this->notifier->enqueueMessage(null, $senderPhone, $reply);
            return;
        }

        $complaint = $this->db->table('complaints')
            ->select('complaints.*, opds.name as opd_name, problem_categories.name as category_name')
            ->join('opds', 'opds.id = complaints.opd_id', 'left')
            ->join('problem_categories', 'problem_categories.id = complaints.problem_category_id', 'left')
            ->where('complaints.ticket_number', $ticketNumber)
            ->get()
            ->getRowArray();

        if (!$complaint) {
            $reply = "❌ Tiket *{$ticketNumber}* tidak ditemukan di sistem SILANI POLMAN.";
            $this->notifier->enqueueMessage(null, $senderPhone, $reply);
            return;
        }

        $now = date('Y-m-d H:i:s');
        $oldStatus = $complaint['status'];

        $actionTaken = !empty($notes) ? $notes : 'Kendala jaringan internet telah berhasil diperbaiki dan ditangani oleh tim teknisi di lokasi.';
        $solution    = !empty($notes) ? $notes : 'Perangkat dan koneksi internet kembali normal.';

        // Update complaint
        $updateData = [
            'status'             => 'SELESAI',
            'action_taken'       => $actionTaken,
            'solution'           => $solution,
            'resolved_at'        => $now,
            'process_started_at' => $complaint['process_started_at'] ?: $now,
            'technician_id'      => $complaint['technician_id'] ?: $technician['id'],
            'updated_at'         => $now,
        ];
        $this->db->table('complaints')->where('id', $complaint['id'])->update($updateData);

        // Check if technician has other active tasks
        $activeCount = $this->db->table('complaints')
            ->where('technician_id', $technician['id'])
            ->whereIn('status', ['DITUGASKAN', 'DIPROSES'])
            ->countAllResults();

        if ($activeCount === 0) {
            $this->db->table('technicians')->where('id', $technician['id'])->update([
                'status'     => 'available',
                'updated_at' => $now,
            ]);
        }

        // Insert complaint history
        $this->historyModel->log(
            (int) $complaint['id'],
            $oldStatus,
            'SELESAI',
            $technician['name'],
            'Teknisi Lapangan',
            "Penanganan selesai oleh Teknisi {$technician['name']} (via WhatsApp). Tindakan: {$actionTaken}"
        );

        // Kirim notifikasi WhatsApp ke Pelapor OPD bahwa gangguan telah SELESAI + Link Konfirmasi
        try {
            $this->notifier->sendResolvedNotification((int) $complaint['id']);
        } catch (\Throwable $e) {
            log_message('error', 'Notification resolved error: ' . $e->getMessage());
        }

        // Balasan konfirmasi ke WhatsApp Teknisi
        $timeStr = date('H:i');
        $replyTech = "🎉 *TIKET BERHASIL DITANDAI SELESAI*\n\n"
                   . "🎫 Tiket: *{$ticketNumber}*\n"
                   . "🏢 OPD: *{$complaint['opd_name']}*\n"
                   . "📌 Status: *SELESAI* ✅\n"
                   . "📝 Tindakan: {$actionTaken}\n"
                   . "🕐 Waktu Selesai: {$timeStr} WITA\n\n"
                   . "Laporan penyelesaian beserta tautan konfirmasi kepuasan telah otomatis dikirimkan ke nomor WhatsApp Pelapor (*{$complaint['reporter_name']}*).\n\n"
                   . "Terima kasih atas kerja keras Tim Teknis Diskominfo Polewali Mandar! 👏\n\n"
                   . "_SILANI POLMAN_";

        $this->notifier->enqueueMessage($complaint['id'], $senderPhone, $replyTech);

        // Jika perintah dikirim dari dalam Grup WhatsApp, berikan update singkat ke grup
        if (!empty($groupJid)) {
            $groupBroadcast = "🎉 *TIKET TELAH SELESAI*\n"
                . "🎫 Tiket: *{$ticketNumber}*\n"
                . "🏢 OPD: {$complaint['opd_name']}\n"
                . "👨‍🔧 Teknisi: *{$technician['name']}*\n"
                . "📝 Penanganan: {$actionTaken}\n"
                . "Status laporan OPD telah ditandai SELESAI.";
            $this->notifier->enqueueMessage($complaint['id'], $groupJid, $groupBroadcast);
        }
    }

    /**
     * Handler: Teknisi Mengirim MENUNGGU_NOMORTIKET <alasan>
     */
    protected function handleTechnicianMenunggu(string $ticketNumber, string $notes, string $senderPhone, ?string $groupJid = null): void
    {
        $technician = $this->getTechnicianByPhone($senderPhone);
        if (!$technician) {
            $reply = "⚠️ Nomor WhatsApp Anda (*{$senderPhone}*) belum terdaftar sebagai Tim Teknisi Diskominfo SP Kab. Polewali Mandar.";
            $this->notifier->enqueueMessage(null, $senderPhone, $reply);
            return;
        }

        $complaint = $this->db->table('complaints')
            ->select('complaints.*, opds.name as opd_name')
            ->join('opds', 'opds.id = complaints.opd_id', 'left')
            ->where('complaints.ticket_number', $ticketNumber)
            ->get()
            ->getRowArray();

        if (!$complaint) {
            $reply = "❌ Tiket *{$ticketNumber}* tidak ditemukan di sistem SILANI POLMAN.";
            $this->notifier->enqueueMessage(null, $senderPhone, $reply);
            return;
        }

        $now = date('Y-m-d H:i:s');
        $reason = !empty($notes) ? $notes : 'Menunggu ketersediaan suku cadang/komponen perangkat atau koordinasi vendor.';

        $this->db->table('complaints')->where('id', $complaint['id'])->update([
            'status'      => 'MENUNGGU',
            'admin_notes' => $reason,
            'updated_at'  => $now,
        ]);

        $this->historyModel->log(
            (int) $complaint['id'],
            $complaint['status'],
            'MENUNGGU',
            $technician['name'],
            'Teknisi Lapangan',
            "Status diubah menjadi MENUNGGU oleh Teknisi {$technician['name']} (via WhatsApp). Alasan: {$reason}"
        );

        // Send waiting notification to reporter
        try {
            $this->notifier->sendWaitingNotification((int) $complaint['id'], $reason);
        } catch (\Throwable $e) {
            log_message('error', 'Notification waiting error: ' . $e->getMessage());
        }

        $replyTech = "⏳ *STATUS TIKET DIUBAH: MENUNGGU*\n\n"
                   . "🎫 Tiket: *{$ticketNumber}*\n"
                   . "🏢 OPD: *{$complaint['opd_name']}*\n"
                   . "📌 Status: *MENUNGGU*\n"
                   . "📝 Alasan: {$reason}\n\n"
                   . "Pelapor telah diinfokan via WhatsApp mengenai penundaan ini.\n\n"
                   . "Jika pengerjaan dilanjutkan, ketik:\n"
                   . "👉 *PROSES_{$ticketNumber}*\n\n"
                   . "_SILANI POLMAN_";

        $this->notifier->enqueueMessage($complaint['id'], $senderPhone, $replyTech);

        // Jika perintah dikirim dari dalam Grup WhatsApp, berikan update singkat ke grup
        if (!empty($groupJid)) {
            $groupBroadcast = "⏳ *TIKET PENDING / MENUNGGU*\n"
                . "🎫 Tiket: *{$ticketNumber}*\n"
                . "🏢 OPD: {$complaint['opd_name']}\n"
                . "👨‍🔧 Teknisi: *{$technician['name']}*\n"
                . "📝 Alasan: {$reason}";
            $this->notifier->enqueueMessage($complaint['id'], $groupJid, $groupBroadcast);
        }
    }

    /**
     * Handler: Teknisi Mengecek Daftar Tugas (TUGAS)
     */
    protected function handleTechnicianTaskList(string $senderPhone, ?array $technician = null): void
    {
        if (!$technician) {
            $technician = $this->getTechnicianByPhone($senderPhone);
        }

        if (!$technician) {
            $reply = "⚠️ Nomor WhatsApp Anda (*{$senderPhone}*) belum terdaftar sebagai Tim Teknisi Diskominfo SP Kab. Polewali Mandar.";
            $this->notifier->enqueueMessage(null, $senderPhone, $reply);
            return;
        }

        $complaints = $this->db->table('complaints')
            ->select('complaints.*, opds.name as opd_name, problem_categories.name as category_name')
            ->join('opds', 'opds.id = complaints.opd_id', 'left')
            ->join('problem_categories', 'problem_categories.id = complaints.problem_category_id', 'left')
            ->where('complaints.technician_id', $technician['id'])
            ->whereIn('complaints.status', ['DITUGASKAN', 'DIPROSES', 'MENUNGGU'])
            ->orderBy('complaints.id', 'ASC')
            ->get()
            ->getResultArray();

        if (empty($complaints)) {
            $reply = "📋 *DAFTAR TUGAS LAPANGAN*\n"
                   . "Teknisi: *{$technician['name']}*\n\n"
                   . "👏 Saat ini tidak ada tiket gangguan aktif yang ditugaskan kepada Anda. Tetap standby!\n\n"
                   . "_SILANI POLMAN_";
            $this->notifier->enqueueMessage(null, $senderPhone, $reply);
            return;
        }

        $list = "";
        foreach ($complaints as $i => $c) {
            $idx = $i + 1;
            $statusEmoji = match ($c['status']) {
                'DITUGASKAN' => '🟡',
                'DIPROSES'   => '🔨',
                'MENUNGGU'   => '⏳',
                default      => '📌',
            };

            $list .= "{$idx}. *{$c['ticket_number']}* {$statusEmoji} [{$c['status']}]\n"
                   . "   🏢 OPD: *{$c['opd_name']}*\n"
                   . "   📍 Ruang: {$c['location']}\n"
                   . "   🛠️ Kendala: {$c['category_name']}\n"
                   . "   👤 Pelapor: {$c['reporter_name']} ({$c['reporter_phone']})\n";

            if ($c['status'] === 'DITUGASKAN') {
                $list .= "   👉 Ketik: *PROSES_{$c['ticket_number']}*\n\n";
            } elseif ($c['status'] === 'DIPROSES') {
                $list .= "   👉 Ketik: *SELESAI_{$c['ticket_number']} <catatan>*\n\n";
            } else {
                $list .= "   👉 Ketik: *PROSES_{$c['ticket_number']}* (lanjutkan)\n\n";
            }
        }

        $reply = "📋 *DAFTAR TUGAS LAPANGAN*\n"
           . "Teknisi: *{$technician['name']}* ({$senderPhone})\n"
           . "Total Aktif: *" . count($complaints) . " Tiket*\n"
           . "━━━━━━━━━━━━━━━━━━━━\n\n"
           . $list
           . "Ketik perintah di atas untuk mengupdate status pekerjaan Anda di lapangan secara langsung.\n\n"
           . "_SILANI POLMAN_";

        $this->notifier->enqueueMessage(null, $senderPhone, $reply);
    }

    /**
     * Handle: STATUS <TIKET>
     */
    protected function processStatusCommand(string $fullText, string $senderPhone): void
    {
        // Extract ticket number pattern NET-YYYY-XXXXXX
        if (!preg_match('/NET-\d{4}-\d{6}/i', $fullText, $matches)) {
            $reply = "Format nomor tiket tidak valid. Contoh yang benar:\n*STATUS NET-2026-000001*";
            $this->notifier->enqueueMessage(null, $senderPhone, $reply);
            return;
        }

        $ticketNumber = strtoupper($matches[0]);

        $complaint = $this->db->table('complaints')
            ->select('complaints.*, opds.name as opd_name, problem_categories.name as category_name, technicians.name as technician_name, technicians.phone as technician_phone')
            ->join('opds', 'opds.id = complaints.opd_id', 'left')
            ->join('problem_categories', 'problem_categories.id = complaints.problem_category_id', 'left')
            ->join('technicians', 'technicians.id = complaints.technician_id', 'left')
            ->where('complaints.ticket_number', $ticketNumber)
            ->get()
            ->getRowArray();

        if (!$complaint) {
            $reply = "❌ Tiket *{$ticketNumber}* tidak ditemukan di sistem SILANI POLMAN. Mohon periksa kembali nomor tiket Anda.";
            $this->notifier->enqueueMessage(null, $senderPhone, $reply);
            return;
        }

        // Verify access: reporter phone OR staff/technician
        $normalizedReporterPhone = $this->gateway->normalizePhone($complaint['reporter_phone']);
        $isStaff = $this->isStaffPhone($senderPhone);

        if ($normalizedReporterPhone !== $senderPhone && !$isStaff) {
            $reply = "⚠️ Nomor WhatsApp Anda (*{$senderPhone}*) tidak terdaftar sebagai pelapor tiket *{$ticketNumber}*.\n\nUntuk menjaga privasi data laporan, status hanya dapat dicek oleh nomor pelapor asli atau link tracking tiket.";
            $this->notifier->enqueueMessage($complaint['id'], $senderPhone, $reply);
            return;
        }

        // Get latest note from history
        $latestHistory = $this->db->table('complaint_histories')
            ->where('complaint_id', $complaint['id'])
            ->orderBy('id', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        $note = $latestHistory['notes'] ?? $complaint['description'];
        $trackingUrl = site_url('tracking/' . $complaint['tracking_token']);
        $updateTime = date('d F Y H:i', strtotime($complaint['updated_at'] ?? $complaint['created_at']));

        $tech = $this->getTechnicianByPhone($senderPhone);

        $reply = "🎫 *{$complaint['ticket_number']}*\n\n"
               . "🏢 {$complaint['opd_name']}\n"
               . "🛠️ {$complaint['category_name']}\n"
               . "📌 Status: *{$complaint['status']}*\n"
               . "👨‍🔧 Teknisi: " . ($complaint['technician_name'] ?: 'Belum ditugaskan') . "\n"
               . "🕐 Update: {$updateTime} WITA\n\n"
               . "📝 {$note}\n\n";

        // If caller is technician, attach quick response hint
        if ($tech) {
            if ($complaint['status'] === 'DITUGASKAN') {
                $reply .= "📲 *Perintah Cepat Teknisi:*\n👉 Ketik *PROSES_{$complaint['ticket_number']}* untuk mulai kerja.\n\n";
            } elseif ($complaint['status'] === 'DIPROSES') {
                $reply .= "📲 *Perintah Cepat Teknisi:*\n👉 Ketik *SELESAI_{$complaint['ticket_number']} <catatan>* saat beres.\n\n";
            }
        }

        $reply .= "Detail & Foto:\n{$trackingUrl}\n\n"
               . "_SILANI POLMAN_";

        $this->notifier->enqueueMessage($complaint['id'], $senderPhone, $reply);
    }

    /**
     * Handle: TIKET (Pelapor OPD)
     */
    protected function processTicketListCommand(string $senderPhone): void
    {
        // Search active complaints matching sender's phone
        $complaints = $this->db->table('complaints')
            ->select('complaints.*, opds.name as opd_name, problem_categories.name as category_name')
            ->join('opds', 'opds.id = complaints.opd_id', 'left')
            ->join('problem_categories', 'problem_categories.id = complaints.problem_category_id', 'left')
            ->groupStart()
                ->where('reporter_phone', $senderPhone)
                ->orWhere('reporter_phone', '0' . substr($senderPhone, 2))
            ->groupEnd()
            ->orderBy('id', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        if (empty($complaints)) {
            $reply = "📋 *DAFTAR TIKET*\n\nTidak ditemukan tiket aduan aktif yang terdaftar dengan nomor WhatsApp Anda (*{$senderPhone}*).\n\nUntuk membuat aduan baru silakan kunjungi:\n" . site_url();
            $this->notifier->enqueueMessage(null, $senderPhone, $reply);
            return;
        }

        $list = "";
        foreach ($complaints as $i => $c) {
            $idx = $i + 1;
            $list .= "{$idx}. *{$c['ticket_number']}*\n   🏢 {$c['opd_name']}\n   📌 Status: *{$c['status']}*\n   📅 " . date('d/m/Y H:i', strtotime($c['created_at'])) . "\n\n";
        }

        $reply = "📋 *DAFTAR TIKET ADUAN ANDA*\nNomor: {$senderPhone}\n\n"
               . $list
               . "Ketik *STATUS <NO_TIKET>* untuk melihat rincian progres penanganan.\nContoh: *STATUS {$complaints[0]['ticket_number']}*\n\n"
               . "_SILANI POLMAN_";

        $this->notifier->enqueueMessage(null, $senderPhone, $reply);
    }

    /**
     * Handle: BANTUAN
     */
    protected function processHelpCommand(string $senderPhone): void
    {
        $technician = $this->getTechnicianByPhone($senderPhone);

        if ($technician) {
            $reply = "👨‍🔧 *PANDUAN TEKNISI LAPANGAN SILANI POLMAN*\n"
                   . "Halo *{$technician['name']}*!\n\n"
                   . "Anda dapat mengelola tiket gangguan via WhatsApp tanpa perlu login ke sistem web:\n\n"
                   . "1️⃣ *TUGAS*\n"
                   . "   Melihat daftar aduan aktif yang ditugaskan kepada Anda.\n\n"
                   . "2️⃣ *PROSES_<NO_TIKET>*\n"
                   . "   Mulai mengerjakan di lokasi (status berubah ke DIPROSES).\n"
                   . "   Contoh: *PROSES_NET-2026-000001*\n\n"
                   . "3️⃣ *SELESAI_<NO_TIKET> <catatan/solusi>*\n"
                   . "   Menandai selesai & otomatis kirim notifikasi ke pelapor OPD.\n"
                   . "   Contoh: *SELESAI_NET-2026-000001 Ganti konektor RJ45 & restart AP*\n\n"
                   . "4️⃣ *MENUNGGU_<NO_TIKET> <alasan>*\n"
                   . "   Jika kendala tertunda butuh alat / pihak ketiga.\n"
                   . "   Contoh: *MENUNGGU_NET-2026-000001 Menunggu pengadaan switch*\n\n"
                   . "5️⃣ *STATUS <NO_TIKET>*\n"
                   . "   Cek riwayat & detail tiket gangguan.\n\n"
                   . "_Diskominfo SP Kab. Polewali Mandar_";

            $this->notifier->enqueueMessage(null, $senderPhone, $reply);
            return;
        }

        $appUrl = site_url();
        $reply = "🤖 *LAYANAN ADUAN INTERNET SILANI POLMAN*\nKabupaten Polewali Mandar\n\n"
               . "Perintah WhatsApp yang tersedia:\n\n"
               . "1. *STATUS <NO_TIKET>*\n"
               . "   Mengecek status & perkembangan tiket aduan Anda.\n"
               . "   Contoh: *STATUS NET-2026-000001*\n\n"
               . "2. *TIKET*\n"
               . "   Melihat daftar tiket yang terdaftar pada nomor WhatsApp Anda.\n\n"
               . "3. *BANTUAN*\n"
               . "   Menampilkan panduan perintah ini.\n\n"
               . "Untuk membuat laporan gangguan baru, silakan kunjungi website kami di:\n{$appUrl}\n\n"
               . "_Diskominfo SP Kabupaten Polewali Mandar_";

        $this->notifier->enqueueMessage(null, $senderPhone, $reply);
    }

    /**
     * Look up technician by normalized sender phone
     */
    protected function getTechnicianByPhone(string $phone): ?array
    {
        $normalized = $this->gateway->normalizePhone($phone);
        $local = '0' . substr($normalized, 2);

        $tech = $this->db->table('technicians')
            ->groupStart()
                ->where('phone', $normalized)
                ->orWhere('phone', $local)
                ->orWhere('phone', '+' . $normalized)
                ->orWhere('phone', $phone)
            ->groupEnd()
            ->where('is_active', 1)
            ->get()
            ->getRowArray();

        if ($tech) {
            return $tech;
        }

        // Resilient lookup with last 9 digits
        $lastDigits = substr($normalized, -9);
        if (strlen($lastDigits) >= 9) {
            $tech = $this->db->table('technicians')
                ->like('phone', $lastDigits)
                ->where('is_active', 1)
                ->get()
                ->getRowArray();
        }

        return $tech ?: null;
    }

    /**
     * Helper to verify if phone number belongs to staff/admin/technician
     */
    protected function isStaffPhone(string $phone): bool
    {
        if ($this->getTechnicianByPhone($phone)) {
            return true;
        }

        $cleaned = $this->gateway->normalizePhone($phone);
        $local = '0' . substr($cleaned, 2);

        $isAdmin = $this->db->table('users')
            ->groupStart()
                ->where('phone', $cleaned)
                ->orWhere('phone', $local)
                ->orWhere('phone', '+' . $cleaned)
                ->orWhere('phone', $phone)
            ->groupEnd()
            ->countAllResults();

        return $isAdmin > 0;
    }
}
