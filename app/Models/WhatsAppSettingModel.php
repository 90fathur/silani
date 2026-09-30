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
        'team_group_id',
        'notify_group_new_complaint',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Ensure all required columns exist in whatsapp_settings (Self-healing schema guard)
     */
    public function ensureSchema(): void
    {
        try {
            $db = \Config\Database::connect();
            if ($db->tableExists('whatsapp_settings')) {
                $forge = \Config\Database::forge();
                if (!$db->fieldExists('team_group_id', 'whatsapp_settings')) {
                    $forge->addColumn('whatsapp_settings', [
                        'team_group_id' => [
                            'type'       => 'VARCHAR',
                            'constraint' => 100,
                            'null'       => true,
                            'after'      => 'gateway_number',
                        ],
                    ]);
                }
                if (!$db->fieldExists('notify_group_new_complaint', 'whatsapp_settings')) {
                    $forge->addColumn('whatsapp_settings', [
                        'notify_group_new_complaint' => [
                            'type'       => 'TINYINT',
                            'constraint' => 1,
                            'default'    => 1,
                            'after'      => 'team_group_id',
                        ],
                    ]);
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'WhatsAppSettingModel ensureSchema error: ' . $e->getMessage());
        }
    }

    public function getSettings(): array
    {
        $this->ensureSchema();

        $setting = $this->first();
        if (!$setting) {
            $default = [
                'is_enabled'                 => 1,
                'provider'                   => 'cloudchat',
                'api_url'                    => 'https://app.cloudchat.id/api/public/v1',
                'api_token'                  => '',
                'instance_id'                => '',
                'webhook_url'                => site_url('api/webhooks/cloudchat'),
                'webhook_secret'             => 'silani_secret_key_polman_2026',
                'gateway_number'             => '',
                'team_group_id'              => '',
                'notify_group_new_complaint' => 1,
            ];
            $this->insert($default);
            return $this->first();
        }
        return $setting;
    }
}
