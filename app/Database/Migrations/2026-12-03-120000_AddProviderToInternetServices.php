<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddProviderToInternetServices extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        // 1. Add provider column (default 'Telkom' for existing records)
        if (!$db->fieldExists('provider', 'internet_services')) {
            $this->forge->addColumn('internet_services', [
                'provider' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'default'    => 'Telkom',
                    'null'       => false,
                    'after'      => 'type',
                ],
            ]);

            $db->query("CREATE INDEX idx_internet_services_provider ON internet_services (provider)");
        }

        // Backfill existing rows just in case
        $db->table('internet_services')
            ->groupStart()
                ->where('provider IS NULL', null, false)
                ->orWhere('provider', '')
            ->groupEnd()
            ->update(['provider' => 'Telkom']);

        // 2. Widen `type` from ENUM('HSI', 'WMS') to VARCHAR(50) so new ISP service types work seamlessly
        $this->forge->modifyColumn('internet_services', [
            'type' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'HSI',
                'null'       => false,
            ],
        ]);
    }

    public function down()
    {
        $db = \Config\Database::connect();

        if ($db->fieldExists('provider', 'internet_services')) {
            try {
                $db->query("DROP INDEX idx_internet_services_provider ON internet_services");
            } catch (\Throwable $e) {
                // Ignore if index does not exist
            }
            $this->forge->dropColumn('internet_services', 'provider');
        }
    }
}
