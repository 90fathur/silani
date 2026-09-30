<?php

namespace App\Libraries\WhatsApp;

use CodeIgniter\Config\Services;
use CodeIgniter\Encryption\Exceptions\EncryptionException;

class CloudChatService implements WhatsAppGatewayInterface
{
    protected string $apiUrl;
    protected string $apiToken;
    protected string $instanceId;
    protected string $webhookSecret;
    protected bool $isEnabled = true;
    protected ?string $gatewayNumber = null;

    public function __construct()
    {
        $this->loadConfiguration();
    }

    /**
     * Load configuration from database with fallback to environment variables
     */
    protected function loadConfiguration(): void
    {
        $db = \Config\Database::connect();
        $dbSetting = $db->table('whatsapp_settings')->get()->getRowArray();

        $envUrl    = env('CLOUDCHAT_API_URL', 'https://api.cloudchat.id/v1');
        $envToken  = env('CLOUDCHAT_API_TOKEN', '');
        $envInst   = env('CLOUDCHAT_INSTANCE_ID', '');
        $envSecret = env('CLOUDCHAT_WEBHOOK_SECRET', '');

        if ($dbSetting) {
            $this->isEnabled     = (bool) ($dbSetting['is_enabled'] ?? 1);
            $this->apiUrl        = !empty($dbSetting['api_url']) ? rtrim($dbSetting['api_url'], '/') : rtrim($envUrl, '/');
            $this->instanceId    = !empty($dbSetting['instance_id']) ? $dbSetting['instance_id'] : $envInst;
            $this->webhookSecret = !empty($dbSetting['webhook_secret']) ? $dbSetting['webhook_secret'] : $envSecret;
            $this->gatewayNumber = $dbSetting['gateway_number'] ?? null;

            // Decrypt token if encrypted
            if (!empty($dbSetting['api_token'])) {
                $this->apiToken = $this->decryptToken($dbSetting['api_token']);
            } else {
                $this->apiToken = $envToken;
            }
        } else {
            $this->apiUrl        = rtrim($envUrl, '/');
            $this->apiToken      = $envToken;
            $this->instanceId    = $envInst;
            $this->webhookSecret = $envSecret;
        }
    }

    /**
     * Decrypt token with error safety
     */
    public function decryptToken(string $raw): string
    {
        if (str_starts_with($raw, 'ENC:')) {
            $cipher = substr($raw, 4);
            try {
                $encrypter = Services::encrypter();
                return $encrypter->decrypt(hex2bin($cipher));
            } catch (\Throwable $e) {
                log_message('error', 'Token decryption failed: ' . $e->getMessage());
                return '';
            }
        }
        return $raw;
    }

    /**
     * Encrypt token for database storage
     */
    public static function encryptToken(string $plain): string
    {
        if (empty($plain)) {
            return '';
        }
        try {
            $encrypter = Services::encrypter();
            return 'ENC:' . bin2hex($encrypter->encrypt($plain));
        } catch (\Throwable $e) {
            return $plain;
        }
    }

    /**
     * Normalize Indonesian phone number to international format (628xxx) or preserve WhatsApp Group JID
     */
    public function normalizePhone(string $phoneNumber): string
    {
        $phoneNumber = trim($phoneNumber);
        if (empty($phoneNumber)) {
            return '';
        }

        // WhatsApp Group JIDs (e.g. 120363028392819284@g.us or 62812345678-1612345678@g.us)
        if (str_contains($phoneNumber, '@g.us') || str_contains($phoneNumber, '@broadcast')) {
            return $phoneNumber;
        }

        // WhatsApp Group ID starting with 120363 (standard WhatsApp group format)
        if (str_starts_with($phoneNumber, '120363')) {
            return $phoneNumber . '@g.us';
        }

        // Old WhatsApp group format with dash e.g. 62812345678-1612345678
        if (str_contains($phoneNumber, '-')) {
            return $phoneNumber . '@g.us';
        }

        $cleaned = preg_replace('/[^0-9]/', '', $phoneNumber);

        if (str_starts_with($cleaned, '08')) {
            return '62' . substr($cleaned, 1);
        }
        if (str_starts_with($cleaned, '8')) {
            return '62' . $cleaned;
        }
        if (str_starts_with($cleaned, '62')) {
            return $cleaned;
        }

        return $cleaned;
    }

    /**
     * Send WhatsApp Message via CloudChat API
     */
    public function sendMessage(string $phoneNumber, string $message, array $options = []): array
    {
        $normalizedPhone = $this->normalizePhone($phoneNumber);
        $message         = self::cleanWhatsAppText($message);

        if (!$this->isEnabled) {
            return [
                'success'             => false,
                'provider_message_id' => null,
                'status'              => 'FAILED',
                'error'               => 'WhatsApp Gateway is currently disabled in system settings.',
                'raw_response'        => null,
            ];
        }

        // If no API credentials provided, simulate successful delivery in local dev/demo environment
        if (empty($this->apiToken) || empty($this->apiUrl)) {
            $simulatedId = 'SIM-' . strtoupper(uniqid());
            log_message('info', "CloudChat Simulator: Message sent to {$normalizedPhone}: {$message}");
            return [
                'success'             => true,
                'provider_message_id' => $simulatedId,
                'status'              => 'SENT',
                'error'               => null,
                'raw_response'        => [
                    'simulation' => true,
                    'note'       => 'CloudChat API Token is empty. Running in simulation mode. Configure credentials in Admin Panel to deliver real messages.',
                    'message_id' => $simulatedId,
                ],
            ];
        }

        $rawUrl = trim($this->apiUrl);
        // Auto-correct api.cloudchat.id to official app.cloudchat.id/api/public/v1
        if (str_contains($rawUrl, 'api.cloudchat.id')) {
            $rawUrl = str_replace('api.cloudchat.id/v1', 'app.cloudchat.id/api/public/v1', $rawUrl);
            $rawUrl = str_replace('api.cloudchat.id', 'app.cloudchat.id/api/public/v1', $rawUrl);
        }
        $rawUrl = rtrim($rawUrl, '/');

        if (str_ends_with($rawUrl, '/messages') || str_ends_with($rawUrl, '/send-message')) {
            $targetUrl = $rawUrl;
        } else {
            $targetUrl = $rawUrl . '/messages';
        }

        $client = Services::curlrequest([
            'timeout'         => 6,
            'connect_timeout' => 4,
            'http_errors'     => false,
            'verify'          => false,
        ]);

        $payload = [
            'channel'     => 'whatsapp',
            'type'        => 'text',
            'to'          => $normalizedPhone,
            'receiver'    => $normalizedPhone,
            'phone'       => $normalizedPhone,
            'message'     => $message,
            'content'     => [
                'text' => $message,
            ],
            'instance_id' => $this->instanceId,
        ];

        $jsonPayload = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $headers = [
            'Authorization' => 'Bearer ' . $this->apiToken,
            'token'         => $this->apiToken,
            'Content-Type'  => 'application/json; charset=utf-8',
            'Accept'        => 'application/json',
        ];

        try {
            $response = $client->post($targetUrl, [
                'headers' => $headers,
                'body'    => $jsonPayload,
            ]);

            $statusCode = $response->getStatusCode();
            $body = $response->getBody();
            $data = json_decode($body, true);

            // If 404 on /messages, fallback to /send-message for legacy providers
            if ($statusCode === 404 && str_ends_with($targetUrl, '/messages')) {
                $altUrl = substr($targetUrl, 0, -9) . '/send-message';
                $altResponse = $client->post($altUrl, [
                    'headers' => $headers,
                    'body'    => $jsonPayload,
                ]);
                if ($altResponse->getStatusCode() < 400) {
                    $response = $altResponse;
                    $statusCode = $response->getStatusCode();
                    $body = $response->getBody();
                    $data = json_decode($body, true);
                }
            }

            if ($statusCode >= 200 && $statusCode < 300) {
                $providerId = $data['id'] ?? $data['message_id'] ?? $data['data']['id'] ?? ('CC-' . uniqid());
                return [
                    'success'             => true,
                    'provider_message_id' => (string) $providerId,
                    'status'              => 'SENT',
                    'error'               => null,
                    'raw_response'        => $data ?? $body,
                ];
            }

            $errorMsg = $data['message'] ?? $data['error'] ?? "HTTP error {$statusCode}: " . substr($body, 0, 150);
            return [
                'success'             => false,
                'provider_message_id' => null,
                'status'              => 'FAILED',
                'error'               => $errorMsg,
                'raw_response'        => $data ?? $body,
            ];
        } catch (\Throwable $e) {
            log_message('error', 'CloudChat API request failed: ' . $e->getMessage());
            return [
                'success'             => false,
                'provider_message_id' => null,
                'status'              => 'FAILED',
                'error'               => $e->getMessage(),
                'raw_response'        => null,
            ];
        }
    }

    /**
     * Test connection to CloudChat API
     */
    public function testConnection(): array
    {
        if (empty($this->apiUrl)) {
            return [
                'success' => false,
                'message' => 'API URL belum dikonfigurasi.',
                'details' => null,
            ];
        }

        if (empty($this->apiToken)) {
            return [
                'success' => true,
                'message' => 'Mode Simulator Aktif (API Token masih kosong, pesan akan disimulasikan).',
                'details' => ['simulation_mode' => true],
            ];
        }

        $rawUrl = trim($this->apiUrl);
        if (str_contains($rawUrl, 'api.cloudchat.id')) {
            $rawUrl = str_replace('api.cloudchat.id/v1', 'app.cloudchat.id/api/public/v1', $rawUrl);
            $rawUrl = str_replace('api.cloudchat.id', 'app.cloudchat.id/api/public/v1', $rawUrl);
        }
        $rawUrl = rtrim($rawUrl, '/');

        $client = Services::curlrequest([
            'timeout'     => 10,
            'http_errors' => false,
            'verify'      => false,
        ]);

        $headers = [
            'Authorization' => 'Bearer ' . $this->apiToken,
            'token'         => $this->apiToken,
            'Accept'        => 'application/json',
        ];

        $pingUrl = $rawUrl . '/messages';

        try {
            $response = $client->get($pingUrl, [
                'headers' => $headers,
            ]);

            $statusCode = $response->getStatusCode();
            $body = $response->getBody();
            $data = json_decode($body, true);

            if ($statusCode >= 200 && $statusCode < 300) {
                return [
                    'success' => true,
                    'message' => 'Koneksi ke CloudChat API Berhasil (HTTP ' . $statusCode . ')',
                    'details' => $data ?? $body,
                ];
            }

            // 405 Method Not Allowed or 400 on GET /messages means the API endpoint is active and listening!
            if ($statusCode === 405 || $statusCode === 400) {
                return [
                    'success' => true,
                    'message' => 'Koneksi ke CloudChat API Berhasil dan Siap Digunakan (Endpoint Active)!',
                    'details' => $data ?? $body,
                ];
            }

            if ($statusCode === 401) {
                return [
                    'success' => false,
                    'message' => 'Koneksi terhubung ke CloudChat, tetapi Token API ditolak (401 Unauthorized). Silakan periksa kembali Token API Anda di dashboard CloudChat.',
                    'details' => $data ?? $body,
                ];
            }

            return [
                'success' => false,
                'message' => "CloudChat merespons kode HTTP {$statusCode}: " . ($data['message'] ?? substr($body, 0, 150)),
                'details' => $data ?? $body,
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => 'Koneksi gagal: ' . $e->getMessage(),
                'details' => null,
            ];
        }
    }

    /**
     * Verify incoming webhook authenticity
     */
    public function verifyWebhook(string $payload, array $headers): bool
    {
        if (empty($this->webhookSecret)) {
            return true; // Secret not enforced if not set
        }

        // Check header signature / token
        $signatureHeader = $headers['x-webhook-secret'] ?? $headers['x-cloudchat-signature'] ?? $headers['token'] ?? null;
        if ($signatureHeader && hash_equals($this->webhookSecret, $signatureHeader)) {
            return true;
        }

        // HMAC verification if header is hash
        if ($signatureHeader) {
            $computed = hash_hmac('sha256', $payload, $this->webhookSecret);
            if (hash_equals($computed, $signatureHeader)) {
                return true;
            }
        }

        // Allow query param token or json token as fallback
        $json = json_decode($payload, true);
        if (isset($json['secret']) && hash_equals($this->webhookSecret, $json['secret'])) {
            return true;
        }

        return false;
    }

    // Getters
    public function getApiUrl(): string { return $this->apiUrl; }
    public function getInstanceId(): string { return $this->instanceId; }
    public function isEnabled(): bool { return $this->isEnabled; }
    public function getGatewayNumber(): ?string { return $this->gatewayNumber; }

    /**
     * Clean WhatsApp text to remove fragile multibyte emojis, box drawings,
     * and corrupted sequences that get broken into symbols by SMS/WA gateways.
     */
    public static function cleanWhatsAppText(string $text): string
    {
        // 1. Replacements for emojis and decorative box-drawings
        $replacements = [
            // Emojis -> Clean ASCII labels or bullets
            '🚨' => '[NOTIFIKASI]',
            '🎫' => '*',
            '🏢' => '*',
            '📍' => '*',
            '👤' => '*',
            '📱' => '*',
            '🛠️' => '*',
            '🛠' => '*',
            '📝' => '*',
            '📸' => '*',
            '📷' => '*',
            '⏰' => '*',
            '🔗' => '*',
            '📲' => '*',
            '👉' => '>',
            '💡' => '*',
            '👨‍🔧' => '*',
            '🎉' => '',
            '⚠️' => '[PERHATIAN]',
            '🤖' => '',
            '📋' => '*',
            '🕐' => '*',
            '🔧' => '*',
            '✅' => '[BERHASIL]',
            '❌' => '[GAGAL]',
            '1️⃣' => '1.',
            '2️⃣' => '2.',
            '3️⃣' => '3.',
            '4️⃣' => '4.',
            '•'  => '-',
            // Common corrupted mojibake sequences
            'ðŸš¨' => '[NOTIFIKASI]',
            'ðŸŽ«' => '*',
            'ðŸ¢' => '*',
            'ðŸ“' => '*',
            'ðŸ‘¤' => '*',
            'ðŸ“±' => '*',
            'ðŸ›ï¸' => '*',
            'ðŸ›' => '*',
            'ðŸ“' => '*',
            'ðŸ“,' => '*',
            'ðŸ”' => '*',
            'ðŸ“²' => '*',
            'ðŸ“' => '>',
            'â°' => '*',
            'â”' => '-',
            // Box drawings and decorative lines -> standard hyphens
            '━━━━━━━━━━━━━━━━━━━━' => '----------------------------------------',
            '━━━━━━━━━━━━━━━━━━━' => '----------------------------------------',
            '━━━━━━━━━━━━━━━━'    => '----------------------------------------',
            '━━━━━━━━'            => '----------------------------------------',
            '━━━━'                => '----------------',
            '━━━'                 => '------------',
            '━━'                  => '--------',
            '━'                   => '-',
            '─'                   => '-',
            '—'                   => '-',
            '–'                   => '-',
        ];

        $cleaned = str_replace(array_keys($replacements), array_values($replacements), $text);

        // 2. Strip any remaining 4-byte UTF-8 characters (astral plane: emojis, rare symbols)
        $cleaned = preg_replace('/[\x{10000}-\x{10FFFF}]/u', '', $cleaned);

        return trim($cleaned);
    }
}
