<?php

namespace App\Models;

use CodeIgniter\Model;

class WhatsAppSettingModel extends Model
{
    protected $table            = 'whatsapp_settings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'is_enabled',
        'provider',
        'api_url',
        'api_token',
        'instance_id',
        'webhook_url',
        'webhook_secret',
        'gateway_number',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getSettings(): array
    {
        $setting = $this->first();
        if (!$setting) {
            $default = [
                'is_enabled'     => 1,
                'provider'       => 'cloudchat',
                'api_url'        => 'https://api.cloudchat.id/v1',
                'api_token'      => '',
                'instance_id'    => '',
                'webhook_url'    => site_url('api/webhooks/cloudchat'),
                'webhook_secret' => 'silani_secret_key_polman_2026',
                'gateway_number' => '',
            ];
            $this->insert($default);
            return $this->first();
        }
        return $setting;
    }
}
