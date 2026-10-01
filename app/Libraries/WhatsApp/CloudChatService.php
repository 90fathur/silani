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

        // Auto-correct common typo 128363... -> 120363...
        if (str_starts_with($phoneNumber, '128363')) {
            $phoneNumber = '120363' . substr($phoneNumber, 6);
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
     * Perform HTTP request via cURL with built-in DNS fallback for app.cloudchat.id
     */
    protected function executeHttp(string $url, string $method = 'GET', array $headers = [], $body = null, int $timeout = 10): array
    {
        $ch = curl_init($url);

        $formattedHeaders = [];
        foreach ($headers as $k => $v) {
            $formattedHeaders[] = is_numeric($k) ? $v : "{$k}: {$v}";
        }

        $opts = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER         => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_TIMEOUT        => $timeout,
            CURLOPT_CONNECTTIMEOUT => min(5, $timeout),
            CURLOPT_HTTPHEADER     => $formattedHeaders,
        ];

        // DNS Fallback: if server OS / DNS resolver cannot resolve app.cloudchat.id,
        // provide the known IP 217.216.108.172 directly to libcurl via CURLOPT_RESOLVE.
        $host = parse_url($url, PHP_URL_HOST);
        if ($host === 'app.cloudchat.id') {
            $opts[CURLOPT_RESOLVE] = [
                'app.cloudchat.id:443:217.216.108.172',
                'app.cloudchat.id:80:217.216.108.172',
            ];
        }

        if (strtoupper($method) === 'POST') {
            $opts[CURLOPT_POST] = true;
            if ($body !== null) {
                $opts[CURLOPT_POSTFIELDS] = is_array($body) ? json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : $body;
            }
        }

        curl_setopt_array($ch, $opts);
        $raw = curl_exec($ch);
        $errNo = curl_errno($ch);
        $errMsg = curl_error($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $headerSize = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        curl_close($ch);

        if ($errNo !== 0) {
            return [
                'statusCode' => 0,
                'body'       => '',
                'data'       => null,
                'error'      => "{$errNo} : {$errMsg}",
            ];
        }

        $responseBody = substr($raw, $headerSize);
        $data = json_decode($responseBody, true);

        return [
            'statusCode' => $httpCode,
            'body'       => $responseBody,
            'data'       => $data,
            'error'      => null,
        ];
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

        $type     = $options['type'] ?? 'text';
        $mediaUrl = $options['media_url'] ?? $options['url'] ?? null;

        $payload = [
            'channel'     => 'whatsapp',
            'type'        => $type,
            'to'          => $normalizedPhone,
            'receiver'    => $normalizedPhone,
            'phone'       => $normalizedPhone,
            'message'     => $message,
            'content'     => $message,
            'instance_id' => $this->instanceId,
        ];

        if (!empty($mediaUrl)) {
            $payload['type']      = 'image';
            $payload['url']       = $mediaUrl;
            $payload['media_url'] = $mediaUrl;
        }

        $jsonPayload = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $headers = [
            'Authorization' => 'Bearer ' . $this->apiToken,
            'token'         => $this->apiToken,
            'Content-Type'  => 'application/json; charset=utf-8',
            'Accept'        => 'application/json',
        ];

        try {
            $res = $this->executeHttp($targetUrl, 'POST', $headers, $jsonPayload, 8);
            $statusCode = $res['statusCode'];
            $body = $res['body'];
            $data = $res['data'];

            // If 404 on /messages, fallback to /send-message for legacy providers
            if ($statusCode === 404 && str_ends_with($targetUrl, '/messages')) {
                $altUrl = substr($targetUrl, 0, -9) . '/send-message';
                $altRes = $this->executeHttp($altUrl, 'POST', $headers, $jsonPayload, 8);
                if ($altRes['statusCode'] < 400 && $altRes['statusCode'] > 0) {
                    $res = $altRes;
                    $statusCode = $res['statusCode'];
                    $body = $res['body'];
                    $data = $res['data'];
                }
            }

            // If sending as image failed (e.g. localhost URL or unreachable image stream),
            // fallback immediately to standard text message so notification is never lost!
            if ($statusCode >= 400 && isset($payload['type']) && $payload['type'] === 'image') {
                log_message('notice', 'Image delivery failed (HTTP ' . $statusCode . '), falling back to text delivery.');
                $textPayload = $payload;
                $textPayload['type'] = 'text';
                unset($textPayload['url'], $textPayload['media_url']);
                $textJson = json_encode($textPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                $fallbackRes = $this->executeHttp($targetUrl, 'POST', $headers, $textJson, 8);
                if ($fallbackRes['statusCode'] >= 200 && $fallbackRes['statusCode'] < 300) {
                    $res = $fallbackRes;
                    $statusCode = $res['statusCode'];
                    $body = $res['body'];
                    $data = $res['data'];
                }
            }

            if ($res['error'] !== null && $statusCode === 0) {
                log_message('error', 'CloudChat API request failed: ' . $res['error']);
                return [
                    'success'             => false,
                    'provider_message_id' => null,
                    'status'              => 'FAILED',
                    'error'               => $res['error'],
                    'raw_response'        => null,
                ];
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

        $headers = [
            'Authorization' => 'Bearer ' . $this->apiToken,
            'token'         => $this->apiToken,
            'Content-Type'  => 'application/json',
            'Accept'        => 'application/json',
        ];

        $pingUrl = $rawUrl . '/messages';

        try {
            // Test connection using POST with empty payload to test API Key validation
            $res = $this->executeHttp($pingUrl, 'POST', $headers, '{}', 10);

            if ($res['error'] !== null && $res['statusCode'] === 0) {
                return [
                    'success' => false,
                    'message' => 'Koneksi gagal: ' . $res['error'],
                    'details' => null,
                ];
            }

            $statusCode = $res['statusCode'];
            $body = $res['body'];
            $data = $res['data'];

            if ($statusCode >= 200 && $statusCode < 300) {
                return [
                    'success' => true,
                    'message' => 'Koneksi ke CloudChat API Berhasil (HTTP ' . $statusCode . ')',
                    'details' => $data ?? $body,
                ];
            }

            // HTTP 400 with "Missing required fields" means Token API is authorized & validated by CloudChat!
            if ($statusCode === 400 && (isset($data['error']) && str_contains((string) $data['error'], 'Missing required fields'))) {
                return [
                    'success' => true,
                    'message' => 'Koneksi ke CloudChat API Berhasil & Token API Valid (Endpoint Aktif)!',
                    'details' => $data ?? $body,
                ];
            }

            if ($statusCode === 401 || $statusCode === 403) {
                $errDetail = $data['error'] ?? $data['message'] ?? 'Token API tidak valid atau belum diaktifkan di dashboard CloudChat.';
                return [
                    'success' => false,
                    'message' => 'Koneksi terhubung ke CloudChat, tetapi Token ditolak (HTTP ' . $statusCode . '): ' . $errDetail,
                    'details' => $data ?? $body,
                ];
            }

            return [
                'success' => false,
                'message' => "CloudChat merespons kode HTTP {$statusCode}: " . ($data['message'] ?? $data['error'] ?? substr($body, 0, 150)),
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
