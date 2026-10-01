<?php

namespace App\Jobs;

use App\Libraries\WhatsApp\CloudChatService;
use CodeIgniter\I18n\Time;

class SendWhatsAppNotificationJob
{
    /**
     * Process all eligible pending messages in the queue
     *
     * @param int $limit Maximum messages to process in one batch
     * @return array Summary of processed items
     */
    public static function processQueue(int $limit = 20): array
    {
        $db = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        $pendingMessages = $db->table('whatsapp_messages')
            ->where('status', 'PENDING')
            ->where('direction', 'OUTBOUND')
            ->groupStart()
                ->where('next_retry_at IS NULL', null, false)
                ->orWhere('next_retry_at <=', $now)
            ->groupEnd()
            ->where('retry_count <', 4)
            ->orderBy('id', 'ASC')
            ->limit($limit)
            ->get()
            ->getResultArray();

        $results = [
            'total'     => count($pendingMessages),
            'success'   => 0,
            'failed'    => 0,
            'retrying'  => 0,
            'items'     => [],
        ];

        foreach ($pendingMessages as $msg) {
            $status = self::processSingle((int) $msg['id']);
            $results['items'][] = [
                'id'     => $msg['id'],
                'phone'  => $msg['phone_number'],
                'status' => $status['status'],
                'error'  => $status['error'] ?? null,
            ];

            if ($status['status'] === 'SENT') {
                $results['success']++;
            } elseif ($status['status'] === 'PENDING') {
                $results['retrying']++;
            } else {
                $results['failed']++;
            }
        }

        return $results;
    }

    /**
     * Process a single queued message by ID
     *
     * @param int $messageId
     * @return array
     */
    public static function processSingle(int $messageId): array
    {
        $db = \Config\Database::connect();
        $msg = $db->table('whatsapp_messages')->where('id', $messageId)->get()->getRowArray();

        if (!$msg) {
            return ['status' => 'NOT_FOUND', 'error' => 'Message not found'];
        }

        $options = [
            'complaint_id' => $msg['complaint_id'],
        ];

        // Attach first complaint photo if available and sending to technical group
        if (!empty($msg['complaint_id'])) {
            $firstPhoto = $db->table('complaint_photos')
                ->where('complaint_id', $msg['complaint_id'])
                ->where('type', 'reporter')
                ->orderBy('id', 'ASC')
                ->get()
                ->getRowArray();

            if (!empty($firstPhoto) && !empty($firstPhoto['file_path'])) {
                $options['media_url'] = base_url($firstPhoto['file_path']);
                $options['type']      = 'image';
            }
        }

        $service = new CloudChatService();
        $response = $service->sendMessage($msg['phone_number'], $msg['message'], $options);

        $now = date('Y-m-d H:i:s');

        if ($response['success']) {
            $db->table('whatsapp_messages')->where('id', $messageId)->update([
                'status'              => 'SENT',
                'provider_message_id' => $response['provider_message_id'],
                'sent_at'             => $now,
                'error_message'       => null,
                'updated_at'          => $now,
            ]);

            return [
                'status'              => 'SENT',
                'provider_message_id' => $response['provider_message_id'],
            ];
        }

        // Retry schedule:
        // Attempt 0: initial -> next retry in 1 minute
        // Attempt 1: next in 5 minutes
        // Attempt 2: next in 15 minutes
        // Attempt 3: mark FAILED
        $newRetryCount = ((int) $msg['retry_count']) + 1;
        $nextRetryAt = null;
        $newStatus = 'PENDING';

        if ($newRetryCount === 1) {
            $nextRetryAt = date('Y-m-d H:i:s', strtotime('+1 minute'));
        } elseif ($newRetryCount === 2) {
            $nextRetryAt = date('Y-m-d H:i:s', strtotime('+5 minutes'));
        } elseif ($newRetryCount === 3) {
            $nextRetryAt = date('Y-m-d H:i:s', strtotime('+15 minutes'));
        } else {
            $newStatus = 'FAILED';
            $nextRetryAt = null;
        }

        $db->table('whatsapp_messages')->where('id', $messageId)->update([
            'status'        => $newStatus,
            'retry_count'   => $newRetryCount,
            'next_retry_at' => $nextRetryAt,
            'failed_at'     => ($newStatus === 'FAILED') ? $now : null,
            'error_message' => $response['error'] ?? 'Gagal mengirim pesan',
            'updated_at'    => $now,
        ]);

        return [
            'status'        => $newStatus,
            'retry_count'   => $newRetryCount,
            'next_retry_at' => $nextRetryAt,
            'error'         => $response['error'],
        ];
    }
}
