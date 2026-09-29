<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        // 1. Seed Users
        $users = [
            [
                'username'      => 'admin',
                'email'         => 'admin@polmankab.go.id',
                'password_hash' => password_hash('password123', PASSWORD_BCRYPT),
                'name'          => 'Administrator Diskominfo',
                'phone'         => '081242334455',
                'role'          => 'superadmin',
                'status'        => 'active',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'username'      => 'petugas',
                'email'         => 'petugas@polmankab.go.id',
                'password_hash' => password_hash('password123', PASSWORD_BCRYPT),
                'name'          => 'Helpdesk Jaringan',
                'phone'         => '081242334456',
                'role'          => 'operator',
                'status'        => 'active',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'username'      => 'ahmad',
                'email'         => 'ahmad@polmankab.go.id',
                'password_hash' => password_hash('password123', PASSWORD_BCRYPT),
                'name'          => 'Ahmad Fauzi',
                'phone'         => '085255443322',
                'role'          => 'technician',
                'status'        => 'active',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'username'      => 'budi',
                'email'         => 'budi@polmankab.go.id',
                'password_hash' => password_hash('password123', PASSWORD_BCRYPT),
                'name'          => 'Budi Santoso',
                'phone'         => '085255443323',
                'role'          => 'technician',
                'status'        => 'active',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];
        $db->table('users')->insertBatch($users);

        // 2. Seed Technicians
        $technicians = [
            [
                'user_id'        => 3,
                'name'           => 'Ahmad Fauzi',
                'phone'          => '085255443322',
                'email'          => 'ahmad@polmankab.go.id',
                'specialization' => 'Backbone FO & Splicing',
                'status'         => 'available',
                'is_active'      => 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'user_id'        => 4,
                'name'           => 'Budi Santoso',
                'phone'          => '085255443323',
                'email'          => 'budi@polmankab.go.id',
                'specialization' => 'Router Mikrotik & Bandwidth Management',
                'status'         => 'available',
                'is_active'      => 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'user_id'        => null,
                'name'           => 'Ilham Pratama',
                'phone'          => '085255443324',
                'email'          => 'ilham@polmankab.go.id',
                'specialization' => 'Access Point & Wireless Radio',
                'status'         => 'available',
                'is_active'      => 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'user_id'        => null,
                'name'           => 'Rahmat Hidayat',
                'phone'          => '085255443325',
                'email'          => 'rahmat@polmankab.go.id',
                'specialization' => 'Kabel LAN, Switch Hub & Server',
                'status'         => 'available',
                'is_active'      => 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ];
        $db->table('technicians')->insertBatch($technicians);

        // 3. Seed OPDs (Organisasi Perangkat Daerah Kabupaten Polewali Mandar)
        $opdNames = [
            ['Dinas Komunikasi, Informatika, Statistik dan Persandian', 'DISKOMINFO-SP', 'Jl. Manunggal No. 11, Pekkabata'],
            ['Dinas Kesehatan', 'DINKES', 'Jl. Tritura No. 12, Polewali'],
            ['Dinas Pendidikan dan Kebudayaan', 'DISDIKBUD', 'Jl. H.A. Depu No. 45, Polewali'],
            ['Badan Perencanaan Pembangunan, Riset dan Inovasi Daerah (Bapperida)', 'BAPPERIDA', 'Kompleks Gabungan Dinas, Polewali'],
            ['Badan Pendapatan Daerah', 'BAPENDA', 'Jl. Manunggal No. 15, Polewali'],
            ['Badan Keuangan dan Aset Daerah', 'BKAD', 'Jl. Manunggal No. 17, Polewali'],
            ['Badan Kepegawaian, Pendidikan dan Pelatihan', 'BKPP', 'Kompleks Gabungan Dinas, Polewali'],
            ['Dinas Kependudukan dan Pencatatan Sipil', 'DISDUKCAPIL', 'Jl. Jenderal Sudirman No. 08, Polewali'],
            ['Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu', 'DPMPTSP', 'Jl. Manunggal No. 05, Polewali'],
            ['Dinas Pekerjaan Umum dan Penataan Ruang', 'PUPR', 'Jl. Kemakmuran No. 20, Polewali'],
            ['Dinas Perumahan, Kawasan Permukiman dan Pertanahan', 'DPKPP', 'Kompleks Gabungan Dinas, Polewali'],
            ['Dinas Lingkungan Hidup dan Kehutanan', 'DLHK', 'Jl. Budi Utomo No. 14, Polewali'],
            ['Dinas Sosial', 'DINSOS', 'Jl. Kartini No. 22, Polewali'],
            ['Dinas Tenaga Kerja dan Transmigrasi', 'DISNAKERTRANS', 'Kompleks Gabungan Dinas, Polewali'],
            ['Dinas Perdagangan, Perindustrian, Koperasi dan UKM', 'DISPERINDAGKOP', 'Jl. Ahmad Yani No. 30, Polewali'],
            ['Dinas Pertanian dan Pangan', 'DISTANPANG', 'Jl. Todilaling No. 10, Manding'],
            ['Dinas Kelautan dan Perikanan', 'DKP', 'Jl. Bahari No. 03, Polewali'],
            ['Dinas Pemuda, Olahraga dan Pariwisata', 'DISPOPAR', 'Stadion Salim Mengga, Polewali'],
            ['Dinas Pemberdayaan Masyarakat dan Desa', 'DPMD', 'Kompleks Gabungan Dinas, Polewali'],
            ['Dinas Perpustakaan dan Kearsipan', 'DISPUSIP', 'Jl. KH. Agus Salim No. 09, Polewali'],
            ['Satuan Polisi Pamong Praja', 'SATPOL-PP', 'Jl. Manunggal No. 02, Polewali'],
            ['Badan Penanggulangan Bencana Daerah', 'BPBD', 'Jl. Kartini No. 04, Polewali'],
            ['Inspektorat Daerah', 'INSPEKTORAT', 'Kompleks Gabungan Dinas, Polewali'],
            ['Sekretariat Daerah Kabupaten Polewali Mandar', 'SETDA', 'Jl. Manunggal No. 11, Polewali'],
            ['Sekretariat DPRD Kabupaten Polewali Mandar', 'SETWAN', 'Jl. Andi Depu No. 10, Polewali'],
            ['RSUD Hj. Andi Depu Polewali', 'RSUD-DEPUS', 'Jl. Dr. Ratulangi No. 50, Polewali'],
            ['Kantor Kecamatan Polewali', 'KEC-POLEWALI', 'Jl. Ahmad Yani No. 01, Polewali'],
            ['Kantor Kecamatan Wonomulyo', 'KEC-WONOMULYO', 'Jl. Jenderal Sudirman No. 10, Wonomulyo'],
            ['Kantor Kecamatan Campalagian', 'KEC-CAMPALAGIAN', 'Jl. Poros Majene-Mamuju, Campalagian'],
            ['Kantor Kecamatan Tinambung', 'KEC-TINAMBUNG', 'Jl. Poros Tinambung, Tinambung'],
        ];

        $opds = [];
        foreach ($opdNames as $item) {
            $opds[] = [
                'name'           => $item[0],
                'code'           => $item[1],
                'address'        => $item[2],
                'contact_person' => 'Operator OPD',
                'phone'          => '082188776655',
                'is_active'      => 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ];
        }
        $db->table('opds')->insertBatch($opds);

        // 4. Seed Problem Categories
        $categories = [
            [
                'name'           => 'Internet Mati Total (Down / FO Putus)',
                'description'    => 'Koneksi internet seluruh kantor atau ruangan padam total, indikator lampu LOS modem berkedip merah atau jaringan unreach.',
                'severity_level' => 'kritis',
                'is_active'      => 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'name'           => 'Bandwidth Lambat / Koneksi Putus-Putus',
                'description'    => 'Kecepatan internet mengalami penurunan drastis, latensi tinggi, atau sering request time out (RTO).',
                'severity_level' => 'sedang',
                'is_active'      => 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'name'           => 'Access Point / WiFi Kantor Tidak Terdeteksi / Tidak Bisa Konek',
                'description'    => 'SSID WiFi OPD hilang, sinyal lemah, atau perangkat gagal mendapatkan IP (Obtaining IP address loop).',
                'severity_level' => 'sedang',
                'is_active'      => 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'name'           => 'Kendala Router / Mikrotik / Switch Hub',
                'description'    => 'Perangkat jaringan mati, hang, lampu port mati, atau looping jaringan lokal ruangan.',
                'severity_level' => 'tinggi',
                'is_active'      => 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'name'           => 'Tidak Bisa Akses Aplikasi Pemkab (SIMDA / SIPD / Web Portal)',
                'description'    => 'Internet umum lancar namun domain atau port aplikasi pemerintahan internal tidak dapat diakses.',
                'severity_level' => 'tinggi',
                'is_active'      => 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'name'           => 'Kabel LAN Lepas / RJ45 Rusak / Jack Wall Bermasalah',
                'description'    => 'Kabel fisik LAN di meja kerja atau ruangan terjepit, konektor pecah, atau lepas dari terminal.',
                'severity_level' => 'rendah',
                'is_active'      => 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ];
        $db->table('problem_categories')->insertBatch($categories);

        // 5. Seed WhatsApp Settings
        $db->table('whatsapp_settings')->insert([
            'is_enabled'     => 1,
            'provider'       => 'cloudchat',
            'api_url'        => 'https://api.cloudchat.id/v1',
            'api_token'      => '',
            'instance_id'    => '',
            'webhook_url'    => site_url('api/webhooks/cloudchat'),
            'webhook_secret' => 'silani_secret_key_polman_2026',
            'gateway_number' => '081242334400',
            'created_at'     => $now,
            'updated_at'     => $now,
        ]);

        // 6. Seed Notification Templates
        $templates = [
            [
                'code'        => 'new_complaint',
                'name'        => 'Notifikasi Aduan Baru (Pelapor)',
                'description' => 'Dikirim ke pelapor saat formulir aduan pertama kali berhasil dikirim.',
                'template'    => "Halo *{{nama_pelapor}}*\n\nAduan internet Anda telah kami terima.\n\n🎫 Tiket: *{{ticket_number}}*\n🏢 OPD: {{opd}}\n🛠️ Kendala: {{problem}}\n📌 Status: *ADUAN BARU*\n\nPantau laporan:\n{{tracking_url}}\n\nUntuk cek melalui WhatsApp ketik:\n\n*STATUS {{ticket_number}}*\n\n_SILANI POLMAN_\nKabupaten Polewali Mandar",
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'code'        => 'verified',
                'name'        => 'Notifikasi Aduan Diverifikasi (Pelapor)',
                'description' => 'Dikirim ke pelapor ketika admin telah memverifikasi laporan aduan.',
                'template'    => "Halo *{{nama_pelapor}}*\n\nAduan Anda dengan nomor tiket *{{ticket_number}}* telah *DIVERIFIKASI* oleh Tim Helpdesk Diskominfo SP Kabupaten Polewali Mandar.\n\n🏢 OPD: {{opd}}\n📍 Lokasi: {{location}}\n📌 Status: *DIVERIFIKASI*\n\nPetugas sedang menyiapkan penugasan teknisi ke lokasi.\n\nPantau laporan:\n{{tracking_url}}\n\n_SILANI POLMAN_\nKabupaten Polewali Mandar",
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'code'        => 'assigned_reporter',
                'name'        => 'Notifikasi Penugasan Teknisi (Pelapor)',
                'description' => 'Dikirim ke pelapor saat teknisi ditugaskan.',
                'template'    => "Halo *{{nama_pelapor}}*\n\nTeknisi telah ditugaskan untuk menangani aduan Anda.\n\n🎫 Tiket: *{{ticket_number}}*\n🏢 OPD: {{opd}}\n👨‍🔧 Teknisi: *{{technician_name}}* ({{technician_phone}})\n📌 Status: *DITUGASKAN*\n\nTeknisi akan segera menuju lokasi atau melakukan pengecekan jaringan.\n\nPantau laporan:\n{{tracking_url}}\n\n_SILANI POLMAN_\nKabupaten Polewali Mandar",
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'code'        => 'assigned_technician',
                'name'        => 'Notifikasi Penugasan Baru (Teknisi)',
                'description' => 'Dikirim ke nomor WhatsApp teknisi yang ditugaskan.',
                'template'    => "🔧 *PENUGASAN BARU*\n\n🎫 {{ticket_number}}\n🏢 {{opd}}\n📍 {{location}}\n👤 {{reporter}}\n📱 {{phone}}\n🛠️ {{problem}}\n\nBuka:\n{{technician_url}}",
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'code'        => 'processing',
                'name'        => 'Notifikasi Sedang Diproses (Pelapor)',
                'description' => 'Dikirim ke pelapor saat teknisi mulai melakukan penanganan.',
                'template'    => "Halo *{{nama_pelapor}}*\n\nAduan nomor *{{ticket_number}}* saat ini *SEDANG DIPROSES* oleh teknisi kami ({{technician_name}}).\n\n🏢 OPD: {{opd}}\n🛠️ Kendala: {{problem}}\n📌 Status: *SEDANG DIPROSES*\n\n📝 Tim teknis sedang melakukan pemeriksaan dan penanganan jaringan.\n\nPantau laporan:\n{{tracking_url}}\n\n_SILANI POLMAN_\nKabupaten Polewali Mandar",
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'code'        => 'waiting',
                'name'        => 'Notifikasi Status Menunggu (Pelapor)',
                'description' => 'Dikirim ke pelapor jika penanganan membutuhkan sparepart/pihak ketiga/koordinasi vendor.',
                'template'    => "Halo *{{nama_pelapor}}*\n\nAduan Anda *{{ticket_number}}* saat ini berstatus *MENUNGGU*.\n\nCatatan:\n{{notes}}\n\nPantau laporan:\n{{tracking_url}}\n\n_SILANI POLMAN_\nKabupaten Polewali Mandar",
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'code'        => 'resolved',
                'name'        => 'Notifikasi Aduan Selesai (Pelapor)',
                'description' => 'Dikirim ke pelapor saat penanganan dinyatakan selesai oleh teknisi/admin.',
                'template'    => "Halo *{{nama_pelapor}}*\n\nAduan internet Anda telah *SELESAI* ditangani! 🎉\n\n🎫 Tiket: *{{ticket_number}}*\n🏢 OPD: {{opd}}\n👨‍🔧 Teknisi: {{technician_name}}\n🛠️ Penanganan: {{action_taken}}\n💡 Solusi: {{solution}}\n📌 Status: *SELESAI*\n\nMohon lakukan konfirmasi apakah kendala sudah normal pada tautan berikut:\n{{tracking_url}}\n\nTerima kasih atas kerja samanya.\n_SILANI POLMAN_\nKabupaten Polewali Mandar",
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'code'        => 'reopened',
                'name'        => 'Notifikasi Aduan Dibuka Kembali (Pelapor/Teknisi)',
                'description' => 'Dikirim saat pelapor melaporkan kendala masih terjadi setelah selesai.',
                'template'    => "⚠️ *ADUAN DIBUKA KEMBALI*\n\n🎫 Tiket: *{{ticket_number}}*\n🏢 OPD: {{opd}}\n👤 Pelapor: {{nama_pelapor}}\nAlasan: {{reopen_reason}}\n📌 Status: *REOPENED*\n\nTim teknisi akan segera meninjau kembali laporan ini.\nDetail: {{tracking_url}}\n\n_SILANI POLMAN_\nKabupaten Polewali Mandar",
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'code'        => 'rejected',
                'name'        => 'Notifikasi Aduan Ditolak (Pelapor)',
                'description' => 'Dikirim jika aduan tidak valid, duplikat, atau di luar kewenangan.',
                'template'    => "Halo *{{nama_pelapor}}*\n\nMohon maaf, aduan internet tiket *{{ticket_number}}* tidak dapat diproses (*DITOLAK*).\n\nAlasan:\n{{notes}}\n\nDetail: {{tracking_url}}\n\n_SILANI POLMAN_\nKabupaten Polewali Mandar",
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'code'        => 'status_reply',
                'name'        => 'Balasan Cek Status WhatsApp',
                'description' => 'Dibalas otomatis ketika pengirim chat mengirim: STATUS <TIKET>',
                'template'    => "🎫 *{{ticket_number}}*\n\n🏢 {{opd}}\n🛠️ {{problem}}\n📌 Status: *{{status}}*\n👨‍🔧 Teknisi: {{technician_name}}\n🕐 Update: {{updated_at}}\n\n📝 {{latest_note}}\n\nDetail:\n{{tracking_url}}",
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'code'        => 'ticket_list_reply',
                'name'        => 'Balasan Command TIKET',
                'description' => 'Dibalas ketika pengguna mengetik TIKET untuk melihat daftar tiket aktifnya.',
                'template'    => "📋 *DAFTAR TIKET ANDA*\nNomor: {{phone}}\n\n{{ticket_list}}\n\nUntuk cek detail perkembangan, ketik:\n*STATUS <NO_TIKET>*\nContoh: *STATUS NET-2026-000001*\n\n_SILANI POLMAN_",
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'code'        => 'help_reply',
                'name'        => 'Balasan Command BANTUAN',
                'description' => 'Dibalas otomatis saat pengguna mengirim command BANTUAN atau HELP.',
                'template'    => "🤖 *LAYANAN ADUAN INTERNET SILANI POLMAN*\nKabupaten Polewali Mandar\n\nPerintah WhatsApp yang tersedia:\n\n1. *STATUS <NO_TIKET>*\n   Cek status & perkembangan tiket aduan.\n   Contoh: STATUS NET-2026-000001\n\n2. *TIKET*\n   Melihat semua tiket aktif yang terdaftar dengan nomor WA Anda.\n\n3. *BANTUAN*\n   Menampilkan petunjuk perintah ini.\n\nUntuk membuat laporan gangguan baru, silakan kunjungi website:\n{{app_url}}\n\n_Diskominfo SP Polewali Mandar_",
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];
        $db->table('notification_templates')->insertBatch($templates);

        // 7. Seed Settings
        $settings = [
            ['setting_key' => 'app_name', 'setting_value' => 'SILANI POLMAN', 'setting_group' => 'general'],
            ['setting_key' => 'app_tagline', 'setting_value' => 'Sistem Layanan Aduan Internet OPD Kabupaten Polewali Mandar', 'setting_group' => 'general'],
            ['setting_key' => 'office_name', 'setting_value' => 'Dinas Komunikasi, Informatika, Statistik dan Persandian Kab. Polewali Mandar', 'setting_group' => 'general'],
            ['setting_key' => 'office_address', 'setting_value' => 'Jl. Manunggal No. 11, Pekkabata, Kec. Polewali, Kabupaten Polewali Mandar, Sulawesi Barat 91311', 'setting_group' => 'general'],
            ['setting_key' => 'helpdesk_phone', 'setting_value' => '081242334400', 'setting_group' => 'contact'],
            ['setting_key' => 'helpdesk_email', 'setting_value' => 'diskominfo@polmankab.go.id', 'setting_group' => 'contact'],
            ['setting_key' => 'ticket_prefix', 'setting_value' => 'NET', 'setting_group' => 'ticket'],
        ];
        foreach ($settings as $setting) {
            $setting['created_at'] = $now;
            $setting['updated_at'] = $now;
            $db->table('settings')->insert($setting);
        }

        // 8. Seed a few sample complaints so the dashboard and tracking have realistic data immediately
        $sampleToken1 = bin2hex(random_bytes(24));
        $sampleToken2 = bin2hex(random_bytes(24));
        $sampleToken3 = bin2hex(random_bytes(24));

        $complaint1 = [
            'ticket_number'        => 'NET-2026-000001',
            'tracking_token'       => $sampleToken1,
            'opd_id'               => 2, // Dinkes
            'reporter_name'        => 'Sri Wahyuni, S.Kep',
            'reporter_phone'       => '081234567801',
            'reporter_position'    => 'Staf Pelayanan Kesehatan',
            'problem_category_id'  => 1, // Internet Mati Total
            'serial_number'        => 'ZTE-F609-POLMAN02',
            'location'             => 'Lantai 2 Ruang Bidang Yankes',
            'description'          => 'Lampu indikator LOS berkedip merah sejak pagi jam 08:00, seluruh PC dan laptop tidak dapat terhubung ke internet.',
            'incident_at'          => date('Y-m-d 08:15:00'),
            'status'               => 'DIPROSES',
            'priority'             => 'HIGH',
            'technician_id'        => 1, // Ahmad Fauzi
            'assigned_at'          => date('Y-m-d 08:45:00'),
            'verified_at'          => date('Y-m-d 08:30:00'),
            'process_started_at'   => date('Y-m-d 09:10:00'),
            'admin_notes'          => 'Laporan terverifikasi. Teknisi Ahmad ditugaskan cek ODP terdekat Dinkes.',
            'technician_notes'     => 'Tim teknis sedang melakukan pengecekan redaman kabel FO di tiang distribusi depan Dinkes.',
            'created_at'           => date('Y-m-d 08:20:00'),
            'updated_at'           => date('Y-m-d 09:10:00'),
        ];
        $db->table('complaints')->insert($complaint1);
        $cid1 = $db->insertID();

        // Histories for sample 1
        $db->table('complaint_histories')->insertBatch([
            [
                'complaint_id' => $cid1,
                'status_from'  => null,
                'status_to'    => 'BARU',
                'actor_name'   => 'Sri Wahyuni, S.Kep',
                'actor_role'   => 'Pelapor',
                'notes'        => 'Aduan berhasil dibuat dari web publik.',
                'created_at'   => date('Y-m-d 08:20:00'),
            ],
            [
                'complaint_id' => $cid1,
                'status_from'  => 'BARU',
                'status_to'    => 'DIVERIFIKASI',
                'actor_name'   => 'Administrator Diskominfo',
                'actor_role'   => 'Helpdesk',
                'notes'        => 'Aduan diverifikasi. Prioritas Tinggi (Jalur Yankes).',
                'created_at'   => date('Y-m-d 08:30:00'),
            ],
            [
                'complaint_id' => $cid1,
                'status_from'  => 'DIVERIFIKASI',
                'status_to'    => 'DITUGASKAN',
                'actor_name'   => 'Administrator Diskominfo',
                'actor_role'   => 'Helpdesk',
                'notes'        => 'Ditugaskan ke teknisi: Ahmad Fauzi.',
                'created_at'   => date('Y-m-d 08:45:00'),
            ],
            [
                'complaint_id' => $cid1,
                'status_from'  => 'DITUGASKAN',
                'status_to'    => 'DIPROSES',
                'actor_name'   => 'Ahmad Fauzi',
                'actor_role'   => 'Teknisi',
                'notes'        => 'Pengecekan redaman optical power meter di lokasi Dinkes.',
                'created_at'   => date('Y-m-d 09:10:00'),
            ],
        ]);

        $complaint2 = [
            'ticket_number'        => 'NET-2026-000002',
            'tracking_token'       => $sampleToken2,
            'opd_id'               => 8, // Disdukcapil
            'reporter_name'        => 'Muhammad Ridwan, S.Kom',
            'reporter_phone'       => '081234567802',
            'reporter_position'    => 'Pranata Komputer',
            'problem_category_id'  => 5, // SIMDA / SIAK
            'serial_number'        => 'RB4011-DUKCAPIL',
            'location'             => 'Ruang Server SIAK Disdukcapil',
            'description'          => 'Aplikasi SIAK Terpusat mengalami latency sangat tinggi dan time-out saat perekaman KTP-el.',
            'incident_at'          => date('Y-m-d 09:30:00'),
            'status'               => 'SELESAI',
            'priority'             => 'CRITICAL',
            'technician_id'        => 2, // Budi Santoso
            'assigned_at'          => date('Y-m-d 09:40:00'),
            'verified_at'          => date('Y-m-d 09:35:00'),
            'process_started_at'   => date('Y-m-d 09:45:00'),
            'resolved_at'          => date('Y-m-d 11:15:00'),
            'root_cause'           => 'Terjadi broadcast storm akibat looping kabel switch unmanaged di ruangan arsip dan port duplex mismatch.',
            'action_taken'         => 'Isolasi port switch looping, reset routing table Mikrotik, dan konfigurasi ulang QoS antrean traffic SIAK.',
            'solution'             => 'Pasang switch managed dengan proteksi loop detect (STP) dan lock bandwidth khusus server pelayanan.',
            'admin_notes'          => 'Penanganan selesai dan diverifikasi normal.',
            'technician_notes'     => 'Traffic kembali stabil, ping SIAK 12ms tanpa packet loss.',
            'reporter_confirmed'   => 1,
            'reporter_confirmed_at'=> date('Y-m-d 11:30:00'),
            'created_at'           => date('Y-m-d 09:32:00'),
            'updated_at'           => date('Y-m-d 11:30:00'),
        ];
        $db->table('complaints')->insert($complaint2);
        $cid2 = $db->insertID();

        $db->table('complaint_histories')->insertBatch([
            [
                'complaint_id' => $cid2,
                'status_from'  => null,
                'status_to'    => 'BARU',
                'actor_name'   => 'Muhammad Ridwan, S.Kom',
                'actor_role'   => 'Pelapor',
                'notes'        => 'Aduan dibuat.',
                'created_at'   => date('Y-m-d 09:32:00'),
            ],
            [
                'complaint_id' => $cid2,
                'status_from'  => 'BARU',
                'status_to'    => 'DITUGASKAN',
                'actor_name'   => 'Administrator Diskominfo',
                'actor_role'   => 'Helpdesk',
                'notes'        => 'Langsung ditugaskan ke Teknisi Jaringan Budi Santoso.',
                'created_at'   => date('Y-m-d 09:40:00'),
            ],
            [
                'complaint_id' => $cid2,
                'status_from'  => 'DITUGASKAN',
                'status_to'    => 'DIPROSES',
                'actor_name'   => 'Budi Santoso',
                'actor_role'   => 'Teknisi',
                'notes'        => 'Analisis port mikrotik dan switch LAN Disdukcapil.',
                'created_at'   => date('Y-m-d 09:45:00'),
            ],
            [
                'complaint_id' => $cid2,
                'status_from'  => 'DIPROSES',
                'status_to'    => 'SELESAI',
                'actor_name'   => 'Budi Santoso',
                'actor_role'   => 'Teknisi',
                'notes'        => 'Masalah loop diatasi. Trafik normal kembali.',
                'created_at'   => date('Y-m-d 11:15:00'),
            ],
            [
                'complaint_id' => $cid2,
                'status_from'  => 'SELESAI',
                'status_to'    => 'SELESAI',
                'actor_name'   => 'Muhammad Ridwan, S.Kom',
                'actor_role'   => 'Pelapor',
                'notes'        => 'Pelapor mengonfirmasi gangguan sudah selesai dan normal.',
                'created_at'   => date('Y-m-d 11:30:00'),
            ],
        ]);

        $complaint3 = [
            'ticket_number'        => 'NET-2026-000003',
            'tracking_token'       => $sampleToken3,
            'opd_id'               => 10, // PUPR
            'reporter_name'        => 'Hasriani, ST',
            'reporter_phone'       => '081234567803',
            'reporter_position'    => 'Staf Bina Marga',
            'problem_category_id'  => 3, // AP WiFi
            'serial_number'        => 'UAP-AC-LR-04',
            'location'             => 'Lantai 1 Aula Pertemuan Dinas PUPR',
            'description'          => 'WiFi aula tidak bisa konek, password selalu ditolak atau status IP configuration failure.',
            'incident_at'          => date('Y-m-d 14:00:00'),
            'status'               => 'BARU',
            'priority'             => 'MEDIUM',
            'technician_id'        => null,
            'created_at'           => date('Y-m-d 14:10:00'),
            'updated_at'           => date('Y-m-d 14:10:00'),
        ];
        $db->table('complaints')->insert($complaint3);
        $cid3 = $db->insertID();

        $db->table('complaint_histories')->insert([
            'complaint_id' => $cid3,
            'status_from'  => null,
            'status_to'    => 'BARU',
            'actor_name'   => 'Hasriani, ST',
            'actor_role'   => 'Pelapor',
            'notes'        => 'Aduan masuk, menunggu verifikasi petugas helpdesk.',
            'created_at'   => date('Y-m-d 14:10:00'),
        ]);
    }
}
