<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Config\Database;

class ImportInternetServices extends BaseCommand
{
    protected $group       = "Database";
    protected $name        = "silani:import-internet";
    protected $description = "Import 161 Internet Services (107 HSI & 54 WMS) from datainternet.xlsx";

    public function run(array $params)
    {
        CLI::write("==================================================", "yellow");
        CLI::write(" SILANI POLMAN - Import Data Internet (HSI & WMS) ", "yellow");
        CLI::write("==================================================", "yellow");

        $seeder = new \App\Database\Seeds\InternetServiceSeeder(new \Config\Database());
        $seeder->run();

        $db = Database::connect();
        $totalHsi = $db->table("internet_services")->where("type", "HSI")->countAllResults();
        $totalWms = $db->table("internet_services")->where("type", "WMS")->countAllResults();
        $totalAll = $db->table("internet_services")->countAllResults();

        CLI::write("Berhasil mengimpor data internet ke database!", "green");
        CLI::write("- HSI (IndiHome): {$stats['total_hsi']} titik layanan", "cyan");
        CLI::write("- WMS (Wifi Managed Service): {$stats['total_wms']} titik layanan", "cyan");
        CLI::write("- Total Layanan Terdaftar: {$stats['total_all']} titik layanan", "green");
    }
}
