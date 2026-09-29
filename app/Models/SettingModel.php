<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table            = 'settings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'setting_key',
        'setting_value',
        'setting_group',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public static function getSetting(string $key, $default = null)
    {
        $db = \Config\Database::connect();
        $row = $db->table('settings')->where('setting_key', $key)->get()->getRowArray();
        return $row ? $row['setting_value'] : $default;
    }

    public static function setSetting(string $key, $value, string $group = 'general'): void
    {
        $db = \Config\Database::connect();
        $existing = $db->table('settings')->where('setting_key', $key)->get()->getRowArray();
        $now = date('Y-m-d H:i:s');
        if ($existing) {
            $db->table('settings')->where('setting_key', $key)->update([
                'setting_value' => $value,
                'updated_at'    => $now,
            ]);
        } else {
            $db->table('settings')->insert([
                'setting_key'   => $key,
                'setting_value' => $value,
                'setting_group' => $group,
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
        }
    }
}
