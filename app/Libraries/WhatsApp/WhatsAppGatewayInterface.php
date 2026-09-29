<?php

namespace App\Libraries\WhatsApp;

interface WhatsAppGatewayInterface
{
    /**
     * Send a text message to a recipient
     *
     * @param string $phoneNumber Target phone number
     * @param string $message Message body (Markdown/WhatsApp formatting)
     * @param array $options Additional options (e.g., complaint_id, quote_id)
     * @return array [
     *     'success' => bool,
     *     'provider_message_id' => ?string,
     *     'status' => string ('SENT', 'FAILED'),
     *     'error' => ?string,
     *     'raw_response' => mixed
     * ]
     */
    public function sendMessage(string $phoneNumber, string $message, array $options = []): array;

    /**
     * Test connection to the gateway provider
     *
     * @return array ['success' => bool, 'message' => string, 'details' => mixed]
     */
    public function testConnection(): array;

    /**
     * Normalize a phone number to international format (628xxx)
     *
     * @param string $phoneNumber
     * @return string
     */
    public function normalizePhone(string $phoneNumber): string;

    /**
     * Verify incoming webhook authenticity
     *
     * @param string $payload Raw request body
     * @param array $headers Request headers
     * @return bool
     */
    public function verifyWebhook(string $payload, array $headers): bool;
}
