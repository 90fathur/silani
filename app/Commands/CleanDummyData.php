<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Config\Database;

class CleanDummyData extends BaseCommand
{
    protected $group       = 'Database';
    protected $name        = 'silani:clean-dummy';
    protected $description = 'Clean all dummy/sample complaints and test WhatsApp logs for production ready state';

    public function run(array $params)
    {
        CLI::write("==================================================", 'yellow');
        CLI::write(" SILANI POLMAN - Pembersihan Data Uji Coba (Dummy)", 'yellow');
        CLI::write("==================================================", 'yellow');

        $db = Database::connect();

        // 1. Disable foreign keys temporarily
        $db->disableForeignKeyChecks();

        // 2. Clear transaction tables & dummy OPDs
        $tablesToClean = [
            'complaint_photos',
            'complaint_histories',
            'complaints',
            'whatsapp_messages',
            'opds',
        ];

        foreach ($tablesToClean as $table) {
            $db->table($table)->truncate();
            CLI::write("✓ Tabel [{$table}] berhasil dikosongkan.", 'green');
        }

        // 3. Re-enable foreign keys
        $db->enableForeignKeyChecks();

        CLI::newLine();
        CLI::write("✅ Selesai! Seluruh data dummy (aduan & daftar OPD bawaan) telah dibersihkan.", 'green');
        CLI::write("📌 Data OPD sekarang kosong & siap diinputkan data resmi dari menu Admin > Kelola OPD (/admin/opd).", 'cyan');
        CLI::write("📌 Kategori Gangguan, Template WA, User Admin, & Gateway tetap aman tersimpan.", 'cyan');
        CLI::write("🎫 Tiket aduan baru berikutnya akan mulai dari nomor: NET-2026-000001", 'yellow');
    }
}
