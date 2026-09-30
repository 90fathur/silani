<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class OpdSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();
        $now = date("Y-m-d H:i:s");

        // Bersihkan OPD lama
        $db->disableForeignKeyChecks();
        $db->table("opds")->truncate();
        $db->enableForeignKeyChecks();

        $opds = array (
  0 => 
  array (
    'name' => 'Kabupaten Polewali Mandar',
    'code' => 'PEMKAB POLMAN',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Kabupaten Polewali Mandar',
    'is_active' => 1,
  ),
  1 => 
  array (
    'name' => 'Sekretariat DPRD Kab Polewali Mandar',
    'code' => 'Sekretariat DPRD',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => NULL,
    'is_active' => 1,
  ),
  2 => 
  array (
    'name' => 'Inspektorat',
    'code' => 'Inspektorat',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jl. Pameran Lingkungan Batu-Batu Kelurahan Darma',
    'is_active' => 1,
  ),
  3 => 
  array (
    'name' => 'Badan Penelitian Pengembangan dan Perencanaan',
    'code' => 'Balitbangren',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jl. Manunggal Nomor 11 Pekkabata Kec. Polewali, Kab. Polewali Mandar',
    'is_active' => 1,
  ),
  4 => 
  array (
    'name' => 'Badan Keuangan',
    'code' => 'Bakeu',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jalan Manunggal Nomor 11, Kelurahan Madatte, Kecamatan Polewali, Kabupaten Polewali Mandar',
    'is_active' => 1,
  ),
  5 => 
  array (
    'name' => 'Badan Pendapatan',
    'code' => 'Bapen',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jl. Manunggal No.11 Pekkabata',
    'is_active' => 1,
  ),
  6 => 
  array (
    'name' => 'Badan Kepegawaian Pendidikan dan Pelatihan',
    'code' => 'BKPP',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jl.Haji Andi Depu',
    'is_active' => 1,
  ),
  7 => 
  array (
    'name' => 'Badan Kesatuan Bangsa dan Politik',
    'code' => 'Bakesbangpol',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jalan Dr. Ratulangi, Darma Kec. Polewali Kabupaten Polewali Mandar 91311',
    'is_active' => 1,
  ),
  8 => 
  array (
    'name' => 'Badan Penanggulangan Bencana Daerah',
    'code' => 'BPBD',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'jl. pameran, Darma, Polewali, Darma, Kec. Polewali, Kabupaten Polewali Mandar, Sulawesi Barat 91314',
    'is_active' => 1,
  ),
  9 => 
  array (
    'name' => 'Dinas Pendidikan dan Kebudayaan',
    'code' => 'Dinas Dikbud',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jl Pameran Darma Polewali',
    'is_active' => 1,
  ),
  10 => 
  array (
    'name' => 'Dinas Kesehatan',
    'code' => 'DINKES',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jl. Hj. Andi Depu No.2 Polewali Mandar',
    'is_active' => 1,
  ),
  11 => 
  array (
    'name' => 'Dinas Perumahan, Permukiman dan Pertanahan',
    'code' => 'Dinas Rumkimtan',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jalan K.H Wahid Hasyim No. 6 Darma, Polewali, Polewali Mandar',
    'is_active' => 1,
  ),
  12 => 
  array (
    'name' => 'Dinas Perhubungan',
    'code' => 'Dinas Perhubungan',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jln Mr Muh Yamin No 7 Pekkabata',
    'is_active' => 1,
  ),
  13 => 
  array (
    'name' => 'Satuan Polisi Pamong Praja',
    'code' => 'Satpol PP',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jl. Manunggal No. 11 Pekkabata, Kec. Polewali, Kab. Polewali Mandar',
    'is_active' => 1,
  ),
  14 => 
  array (
    'name' => 'Dinas Pertanian dan Pangan',
    'code' => 'Dinas Pertanian dan Pangan',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => NULL,
    'is_active' => 1,
  ),
  15 => 
  array (
    'name' => 'Dinas Kelautan dan Perikanan',
    'code' => 'DKP',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jl. Bahari Barat  No. 01 Tlp./Fax (0428) 2411263 Kab.Polewali Mandar Provinsi Sulawesi Barat',
    'is_active' => 1,
  ),
  16 => 
  array (
    'name' => 'Dinas Perindustrian Koperasi dan Usaha Kecil Menengah',
    'code' => 'DisperindagkopUMKM',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => NULL,
    'is_active' => 1,
  ),
  17 => 
  array (
    'name' => 'Dinas Tenaga Kerja Transmigrasi dan Ketenagakerjaan',
    'code' => 'Distransnaker',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'H8V6+975, Jl. Budi Utomo, Pekkabata, Kec. Polewali, Kabupaten Polewali Mandar, Sulawesi Barat 91311',
    'is_active' => 1,
  ),
  18 => 
  array (
    'name' => 'Dinas Pemuda, Olahraga dan Pariwisata',
    'code' => 'Dispop',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jalan Pancasila Pekkabata No.1 Gedung Gadis',
    'is_active' => 1,
  ),
  19 => 
  array (
    'name' => 'Dinas Lingkungan Hidup dan Kehutanan',
    'code' => 'DLHK',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jl. R.A Kartini No. 1  Kel. Darma Kec. Polewali Kab. Polewali Mandar',
    'is_active' => 1,
  ),
  20 => 
  array (
    'name' => 'Dinas Penanaman Modal dan Perizinan Terpadu Satu Pintu',
    'code' => 'DPMPTSP',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => NULL,
    'is_active' => 1,
  ),
  21 => 
  array (
    'name' => 'Dinas Komunikasi Informatika Statistik dan Persandian',
    'code' => 'Dinas Kominfo-SP',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jalan Gatot Subroto 17 Kode 91314, Kel. Madatte, Kec. Polewali, Kabupaten Polewali Mandar, Provinsi Sulawesi Barat',
    'is_active' => 1,
  ),
  22 => 
  array (
    'name' => 'Dinas Pengendalian Penduduk, Keluarga Berencana, Pemberdayaan Perempuan dan Perlindunan Anak',
    'code' => 'DP2KBP3A',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jalan Hj. Andi Depu No. 177, Kelurahan Takkatidung, Polewali',
    'is_active' => 1,
  ),
  23 => 
  array (
    'name' => 'Dinas Pemberdayaan Masyarakat dan Desa',
    'code' => 'Dinas PMD',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jalan Hj. Andi Depu Nomor 168 Polewali, Mandar',
    'is_active' => 1,
  ),
  24 => 
  array (
    'name' => 'Dinas Sosial',
    'code' => 'Dinas Sosial',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jl. H. Andi Depu No.147 Polewali',
    'is_active' => 1,
  ),
  25 => 
  array (
    'name' => 'Dinas Perpustakaan dan Kearsipan Daerah',
    'code' => 'DPK',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jl. HOS COKROAMINOTO - AREA GOR S.MENGGA MANDING',
    'is_active' => 1,
  ),
  26 => 
  array (
    'name' => 'Dinas Kependudukan dan Pencatatan Sipil',
    'code' => 'DISDUKCAPIL',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jl. Pancasila No. 3 Pekkabata, Kel. Pekkabata, Kec. Polewali, Polewali Mandar',
    'is_active' => 1,
  ),
  27 => 
  array (
    'name' => 'Dinas Pekerjaan Umum dan Penataan Ruang',
    'code' => 'DPUPR',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jl. Gatot Subroto No. 58 Madatte, Kecamatan Polewali, Kabupaten Polewali Mandar, Provinsi Sulawesi Barat',
    'is_active' => 1,
  ),
  28 => 
  array (
    'name' => 'Rumah Sakit Umum Daerah Hajjah Andi Depu',
    'code' => 'RSUD HAD',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jl. Dr. Ratulangi No 50 Kel. Darma Kec. Polewali Kab. Polewali Mandar',
    'is_active' => 1,
  ),
  29 => 
  array (
    'name' => 'Rumah Sakit Umum Pratama',
    'code' => 'RSUD PRATAMA',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => NULL,
    'is_active' => 1,
  ),
  30 => 
  array (
    'name' => 'Bagian Tata Pemerintahan',
    'code' => 'TAPEM',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jalan Manunggal Nomor 11 Pekkabata Polewali, Kode Pos 91315',
    'is_active' => 1,
  ),
  31 => 
  array (
    'name' => 'Bagian Kesejahteraan Rakyat',
    'code' => 'KESRA',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => NULL,
    'is_active' => 1,
  ),
  32 => 
  array (
    'name' => 'Bagian Hukum',
    'code' => 'BAG. HUKUM',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jl. Manunggal No. 11, Kel. Pekkabata, Kec. Polewali',
    'is_active' => 1,
  ),
  33 => 
  array (
    'name' => 'Bagian Administrasi Pembangunan',
    'code' => 'ADPEMB',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => NULL,
    'is_active' => 1,
  ),
  34 => 
  array (
    'name' => 'Bagian Pengadaan Barang Dan Jasa',
    'code' => 'PBJ',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => NULL,
    'is_active' => 1,
  ),
  35 => 
  array (
    'name' => 'Bagian Organisasi',
    'code' => 'ORGANISASI',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jalan Manunggal Nomor 11 Kelurahan Pekkabata Kecamatan Polewali Kabupaten Polewali Mandar',
    'is_active' => 1,
  ),
  36 => 
  array (
    'name' => 'Bagian Bagian Protokol Dan Komunikasi Pimpinan',
    'code' => 'PROKOPI',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => NULL,
    'is_active' => 1,
  ),
  37 => 
  array (
    'name' => 'Bagian Umum Dan Perlengkapan',
    'code' => 'UMUM',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => NULL,
    'is_active' => 1,
  ),
  38 => 
  array (
    'name' => 'Bagian Perekonomian Dan Sumber Daya Alam',
    'code' => 'EKONOMI SDA',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => NULL,
    'is_active' => 1,
  ),
  39 => 
  array (
    'name' => 'Kecamatan Polewali',
    'code' => 'Kec. Polewali',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jl. Tritura No.09  Kel.Madatte  Kec.Polewali  Kab.Polewali Mandar  Prov.Sulawesi Barat',
    'is_active' => 1,
  ),
  40 => 
  array (
    'name' => 'Kecamatan Alu',
    'code' => 'Kec. Alu',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jalan Pendidikan No 7 Petoosang Kecamatan Alu Kab. Polewali Mandar',
    'is_active' => 1,
  ),
  41 => 
  array (
    'name' => 'Kecamatan Anreapi',
    'code' => 'Kec. Anreapi',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => NULL,
    'is_active' => 1,
  ),
  42 => 
  array (
    'name' => 'Kecamatan Binuang',
    'code' => 'Kec. Binuang',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => NULL,
    'is_active' => 1,
  ),
  43 => 
  array (
    'name' => 'Kecamatan Balanipa',
    'code' => 'Kec. Balanipa',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jl. Poros Majene Kec. Balanipa',
    'is_active' => 1,
  ),
  44 => 
  array (
    'name' => 'Kecamatan Bulo',
    'code' => 'Kec. Bulo',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => NULL,
    'is_active' => 1,
  ),
  45 => 
  array (
    'name' => 'Kecamatan Campalagian',
    'code' => 'Kec. Campalagian',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => NULL,
    'is_active' => 1,
  ),
  46 => 
  array (
    'name' => 'Kecamatan Limboro',
    'code' => 'Kec. Limboro',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jl. Manunggal Rakyat Kel. Limboro',
    'is_active' => 1,
  ),
  47 => 
  array (
    'name' => 'Kecamatan Luyo',
    'code' => 'Kec. Luyo',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => NULL,
    'is_active' => 1,
  ),
  48 => 
  array (
    'name' => 'Kecamatan Mapilli',
    'code' => 'Kec. Mapilli',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jl.olahraga Kel.Mapilli',
    'is_active' => 1,
  ),
  49 => 
  array (
    'name' => 'Kecamatan Matakali',
    'code' => 'Kec. Matakali',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jl.Poros Salurebong Kel.Matakali.Kec.Matakali',
    'is_active' => 1,
  ),
  50 => 
  array (
    'name' => 'Kecamatan Matangnga',
    'code' => 'Kec. Matangnga',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => NULL,
    'is_active' => 1,
  ),
  51 => 
  array (
    'name' => 'Kecamatan Tapango',
    'code' => 'Kec. Tapango',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => NULL,
    'is_active' => 1,
  ),
  52 => 
  array (
    'name' => 'Kecamatan Tinambung',
    'code' => 'Kec. Tinambung',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jl. Poros Majene - Mamuju',
    'is_active' => 1,
  ),
  53 => 
  array (
    'name' => 'Kecamatan Tubbi Taramanu',
    'code' => 'Kec. Tubbi Taramanu',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Kantor Camat',
    'is_active' => 1,
  ),
  54 => 
  array (
    'name' => 'Kecamatan Wonomulyo',
    'code' => 'Kec. Wonomulyo',
    'contact_person' => NULL,
    'phone' => NULL,
    'address' => 'Jl. Basuki Rahmat No. 01 Kel.Sidodadi',
    'is_active' => 1,
  ),
);

        foreach ($opds as &$opd) {
            $opd["created_at"] = $now;
            $opd["updated_at"] = $now;
        }

        $db->table("opds")->insertBatch($opds);
    }
}
