<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Config\Database;

class ImportOpd extends BaseCommand
{
    protected $group       = "Database";
    protected $name        = "silani:import-opd";
    protected $description = "Import 55 official OPDs from opd.xlsx into opds table";

    public function run(array $params)
    {
        CLI::write("==================================================", "yellow");
        CLI::write(" SILANI POLMAN - Import 55 OPD Resmi Pemkab Polman", "yellow");
        CLI::write("==================================================", "yellow");

        $seeder = new \App\Database\Seeds\OpdSeeder(new \Config\Database());
        $seeder->run();

        $db = Database::connect();
        $total = $db->table("opds")->countAllResults();

        CLI::write("Berhasil mengimpor {$total} OPD resmi ke database!", "green");
        CLI::write("Daftar OPD kini otomatis tersedia di halaman lapor dan admin panel.", "cyan");
    }
}
