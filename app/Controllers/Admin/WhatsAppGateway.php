<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Jobs\SendWhatsAppNotificationJob;
use App\Libraries\WhatsApp\CloudChatService;
use App\Models\WhatsAppMessageModel;
use App\Models\WhatsAppSettingModel;

class WhatsAppGateway extends BaseController
{
    protected WhatsAppSettingModel $settingModel;
    protected WhatsAppMessageModel $messageModel;
    protected CloudChatService $gateway;

    public function __construct()
    {
        $this->settingModel = new WhatsAppSettingModel();
        $this->messageModel = new WhatsAppMessageModel();
        $this->gateway      = new CloudChatService();
    }

    /**
     * WhatsApp Gateway Dashboard & Management
     */
    public function index(): string
    {
        $db = \Config\Database::connect();
        $today = date('Y-m-d');

        // Statistics
        $totalToday   = $db->table('whatsapp_messages')->where('DATE(created_at)', $today)->countAllResults();
        $successCount = $db->table('whatsapp_messages')->where('DATE(created_at)', $today)->whereIn('status', ['SENT', 'DELIVERED', 'READ'])->countAllResults();
        $failedCount  = $db->table('whatsapp_messages')->where('DATE(created_at)', $today)->where('status', 'FAILED')->countAllResults();
        $inboundCount = $db->table('whatsapp_messages')->where('DATE(created_at)', $today)->where('direction', 'INBOUND')->countAllResults();
        $outboundCount= $db->table('whatsapp_messages')->where('DATE(created_at)', $today)->where('direction', 'OUTBOUND')->countAllResults();
        $pendingQueue = $db->table('whatsapp_messages')->where('status', 'PENDING')->countAllResults();

        // Message Logs with filters
        $statusFilter    = $this->request->getGet('status');
        $directionFilter = $this->request->getGet('direction');
        $searchFilter    = $this->request->getGet('search');

        $filters = array_filter([
            'status'    => $statusFilter,
            'direction' => $directionFilter,
            'search'    => $searchFilter,
        ]);

        $logs = $this->messageModel->getLogs($filters, 50, 0);
        $settings = $this->settingModel->getSettings();

        // Decrypt token for display and editing
        $decryptedToken = '';
        if (!empty($settings['api_token'])) {
            $decryptedToken = $this->gateway->decryptToken($settings['api_token']);
        }

        $data = [
            'title'          => 'WhatsApp Gateway - SILANI POLMAN',
            'activeMenu'     => 'whatsapp_gateway',
            'settings'       => $settings,
            'decryptedToken' => $decryptedToken,
            'stats'          => [
                'total_today' => $totalToday,
                'success'     => $successCount,
                'failed'      => $failedCount,
                'inbound'     => $inboundCount,
                'outbound'    => $outboundCount,
                'pending'     => $pendingQueue,
            ],
            'logs'          => $logs,
            'filters'       => $filters,
            'gatewayNumber' => $this->gateway->getGatewayNumber(),
            'isEnabled'     => $this->gateway->isEnabled(),
        ];

        return view('admin/whatsapp/index', $data);
    }

    /**
     * Update Gateway Configuration
     */
    public function updateSettings()
    {
        $this->settingModel->ensureSchema();
        $settings  = $this->settingModel->getSettings();
        $settingId = (int) ($settings['id'] ?? 1);

        $apiUrl        = trim((string) $this->request->getPost('api_url'));
        $apiToken      = trim((string) $this->request->getPost('api_token'));
        $instanceId    = trim((string) $this->request->getPost('instance_id'));
        $webhookSecret = trim((string) $this->request->getPost('webhook_secret'));
        $gatewayNumber = trim((string) $this->request->getPost('gateway_number'));
        $teamGroupId   = trim((string) $this->request->getPost('team_group_id'));
        if (str_starts_with($teamGroupId, '128363')) {
            $teamGroupId = '120363' . substr($teamGroupId, 6);
        }
        if (!empty($teamGroupId) && !str_contains($teamGroupId, '@')) {
            $teamGroupId .= '@g.us';
        }

        $notifyGroup   = $this->request->getPost('notify_group_new_complaint') ? 1 : 0;
        $isEnabled     = $this->request->getPost('is_enabled') ? 1 : 0;

        // Auto-correct api.cloudchat.id to official app.cloudchat.id/api/public/v1
        if (str_contains($apiUrl, 'api.cloudchat.id')) {
            $apiUrl = str_replace('api.cloudchat.id/v1', 'app.cloudchat.id/api/public/v1', $apiUrl);
            $apiUrl = str_replace('api.cloudchat.id', 'app.cloudchat.id/api/public/v1', $apiUrl);
        }

        $adminPhone   = trim((string) $this->request->getPost('admin_phone'));
        $notifyAdmin  = $this->request->getPost('notify_admin_new_complaint') ? 1 : 0;

        $updateData = [
            'is_enabled'                 => $isEnabled,
            'api_url'                    => $apiUrl,
            'instance_id'                => $instanceId,
            'webhook_secret'             => $webhookSecret,
            'gateway_number'             => $gatewayNumber,
            'team_group_id'              => $teamGroupId,
            'notify_group_new_complaint' => $notifyGroup,
            'admin_phone'                => $adminPhone ?: '08124148559',
            'notify_admin_new_complaint' => $notifyAdmin,
            'webhook_url'                => site_url('api/webhooks/cloudchat'),
            'updated_at'                 => date('Y-m-d H:i:s'),
        ];

        // Encrypt new token if provided
        if (!empty($apiToken)) {
            $updateData['api_token'] = CloudChatService::encryptToken($apiToken);
        }

        // Direct DB update to guarantee 100% success without model interceptors
        $db = \Config\Database::connect();
        $db->table('whatsapp_settings')->where('id', $settingId)->update($updateData);

        return redirect()->to(site_url('admin/whatsapp'))->with('success', 'Konfigurasi WhatsApp Gateway & Grup Tim Teknis berhasil disimpan.');
    }

    /**
     * Send test broadcast message to WhatsApp Group
     */
    public function sendTestGroupMessage()
    {
        $settings = $this->settingModel->getSettings();
        $groupId  = trim($this->request->getPost('team_group_id') ?? ($settings['team_group_id'] ?? ''));

        if (str_starts_with($groupId, '128363')) {
            $groupId = '120363' . substr($groupId, 6);
        }
        if (!empty($groupId) && !str_contains($groupId, '@')) {
            $groupId .= '@g.us';
        }

        if (empty($groupId)) {
            return redirect()->back()->with('error', 'ID / JID Grup WhatsApp belum diisi. Masukkan ID Grup terlebih dahulu.');
        }

        $now = date('Y-m-d H:i:s');
        $normalizedGroup = $this->gateway->normalizePhone($groupId);

        $testContent = "🚨 *TES BROADCAST GRUP - SILANI POLMAN*\n"
            . "Diskominfo SP Kab. Polewali Mandar\n\n"
            . "Halo Tim Teknis! Ini adalah pesan pengujian koneksi bot WhatsApp Gateway ke Grup Tim Teknis.\n\n"
            . "✅ Bot Gateway telah terhubung ke grup ini.\n"
            . "📌 Setiap ada laporan aduan jaringan baru dari OPD, sistem akan otomatis membroadcast tiket dan detailnya ke grup ini.\n\n"
            . "Waktu Tes: " . date('d/m/Y H:i:s') . " WITA\n"
            . "_SILANI POLMAN_";

        $insertedId = $this->messageModel->insert([
            'complaint_id' => null,
            'phone_number' => $normalizedGroup,
            'direction'    => 'OUTBOUND',
            'message'      => $testContent,
            'provider'     => 'cloudchat',
            'status'       => 'PENDING',
            'retry_count'  => 0,
            'next_retry_at'=> $now,
            'created_at'   => $now,
            'updated_at'   => $now,
        ]);

        $res = SendWhatsAppNotificationJob::processSingle((int) $insertedId);

        if ($res['status'] === 'SENT') {
            return redirect()->to(site_url('admin/whatsapp'))->with('success', "Pesan tes grup berhasil dikirim ke grup {$normalizedGroup}!");
        }

        return redirect()->to(site_url('admin/whatsapp'))->with('error', "Gagal mengirim pesan tes ke grup: " . ($res['error'] ?? 'Terjadi kesalahan'));
    }

    /**
     * Test connection to CloudChat API
     */
    public function testConnection()
    {
        $result = $this->gateway->testConnection();

        if ($result['success']) {
            return redirect()->to(site_url('admin/whatsapp'))->with('success', '✅ ' . $result['message']);
        }

        return redirect()->to(site_url('admin/whatsapp'))->with('error', '❌ ' . $result['message']);
    }

    /**
     * Send test message
     */
    public function sendTestMessage()
    {
        $phone   = trim($this->request->getPost('test_phone') ?? '');
        $message = trim($this->request->getPost('test_message') ?? '');

        if (empty($phone) || empty($message)) {
            return redirect()->back()->with('error', 'Nomor WhatsApp dan isi pesan tes wajib diisi.');
        }

        $now = date('Y-m-d H:i:s');
        $normalizedPhone = $this->gateway->normalizePhone($phone);

        $insertedId = $this->messageModel->insert([
            'complaint_id' => null,
            'phone_number' => $normalizedPhone,
            'direction'    => 'OUTBOUND',
            'message'      => $message,
            'provider'     => 'cloudchat',
            'status'       => 'PENDING',
            'retry_count'  => 0,
            'next_retry_at'=> $now,
            'created_at'   => $now,
            'updated_at'   => $now,
        ]);

        $res = SendWhatsAppNotificationJob::processSingle((int) $insertedId);

        if ($res['status'] === 'SENT') {
            return redirect()->to(site_url('admin/whatsapp'))->with('success', "Pesan tes berhasil dikirim ke {$normalizedPhone}!");
        }

        return redirect()->to(site_url('admin/whatsapp'))->with('error', "Gagal mengirim pesan tes: " . ($res['error'] ?? 'Terjadi kesalahan'));
    }

    /**
     * Resend a failed or pending message
     */
    public function resend(int $id)
    {
        $msg = $this->messageModel->find($id);
        if (!$msg) {
            return redirect()->back()->with('error', 'Pesan tidak ditemukan.');
        }

        $this->messageModel->update($id, [
            'status'        => 'PENDING',
            'retry_count'   => 0,
            'next_retry_at' => date('Y-m-d H:i:s'),
            'error_message' => null,
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);

        $res = SendWhatsAppNotificationJob::processSingle($id);

        if ($res['status'] === 'SENT') {
            return redirect()->back()->with('success', "Pesan #{$id} berhasil dikirim ulang ke {$msg['phone_number']}!");
        }

        return redirect()->back()->with('error', "Pengiriman ulang gagal: " . ($res['error'] ?? 'Error provider'));
    }

    /**
     * Process WhatsApp Queue manually
     */
    public function processQueue()
    {
        $res = SendWhatsAppNotificationJob::processQueue(25);
        return redirect()->back()->with('success', "Antrean diproses: {$res['total']} diambil, {$res['success']} berhasil, {$res['retrying']} dijadwalkan ulang, {$res['failed']} gagal.");
    }
}
