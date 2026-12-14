<?php

namespace App\Libraries;

use App\Models\SettingModel;

class SurveyConfig
{
    public const SETTING_KEY = 'isp_survey_config';

    /**
     * Default survey configuration matching the official Diskominfo SP document
     * plus smart mobile-friendly defaults.
     */
    public static function defaults(): array
    {
        return [
            'survey_title'    => 'Kuesioner Survei Kepuasan & Evaluasi Layanan Internet Uji Coba',
            'survey_subtitle' => 'Evaluasi objektif kualitas layanan internet penyedia selama masa uji coba sebelum penetapan penyedia Tahun Anggaran 2027.',
            'period_label'    => 'Desember 2026',
            'fixed_isp'       => '',
            'isp_chips'       => ['Iconnet', 'Biznet', 'MyRepublic', 'Starlink', 'Telkom'],
            'role_options'    => ['Admin IT OPD', 'Staf / Pengguna'],

            // Section II
            'q_device_label'   => '1. Perkiraan jumlah perangkat/komputer aktif terhubung bersamaan di kantor OPD Anda',
            'device_options'   => ['< 15 perangkat', '15 - 30 perangkat', '31 - 50 perangkat', '> 50 perangkat'],
            'q_activity_label' => '2. Aktivitas utama yang paling sering menggunakan koneksi internet di OPD (boleh pilih lebih dari satu)',
            'activity_options' => [
                'Aplikasi SPBE / Sistem Pemerintahan (SIPD, SRIKANDI, E-Kinerja, dll)',
                'Rapat Daring (Zoom / Google Meet / Video Conference)',
                'Layanan Publik Loket / Pelayanan Masyarakat',
                'Pengiriman / Unggah-Unduh Dokumen Kerja & Email',
            ],
            'q_outage_label'   => '3. Berapa kali terjadi gangguan koneksi (putus total / melambat parah) selama masa uji coba?',
            'outage_options'   => ['Tidak pernah (0 kali)', '1 - 2 kali', '3 - 5 kali', 'Lebih dari 5 kali'],
            'q_slow_label'     => '4. Pada jam berapa penurunan kualitas internet paling sering dirasakan di kantor OPD?',
            'slow_options'     => ['Pagi (08.00 - 11.00)', 'Siang (11.00 - 14.00)', 'Sore (14.00 - 16.30)', 'Stabil sepanjang hari'],
            'q_response_label' => '5. Jika pernah melapor gangguan ke penyedia (ISP), bagaimana kecepatan respon dan penanganannya?',
            'response_options' => ['Sangat cepat (< 1 jam)', 'Cukup cepat (1 - 4 jam)', 'Lambat (> 4 jam / keesokan hari)', 'Tidak pernah melapor'],

            // Section III
            'aspects' => [
                'score_spbe_speed'        => 'Kecepatan akses internet saat membuka aplikasi pemerintahan (SPBE) dan web pada jam sibuk kerja.',
                'score_meeting_stability' => 'Kestabilan koneksi (tidak sering terputus/buffering) saat mengikuti rapat daring (Zoom/Google Meet).',
                'score_upload_download'   => 'Kecepatan unggah (upload) dan unduh (download) file/dokumen kerja berukuran besar.',
                'score_concurrent_users'  => 'Kualitas koneksi saat digunakan secara bersamaan oleh seluruh pegawai di kantor OPD.',
                'score_tech_response'     => 'Kecepatan respon admin/teknisi penyedia saat dihubungi ketika terjadi kendala jaringan.',
                'score_installation'      => 'Kerapian instalasi kabel dan perangkat jaringan yang dipasang penyedia di lingkungan kantor OPD.',
            ],
            'scale_labels' => [
                1 => 'Sangat Buruk',
                2 => 'Kurang',
                3 => 'Cukup',
                4 => 'Baik',
                5 => 'Sangat Baik',
            ],

            // Dynamic / Extra built-in toggles
            'show_wifi_coverage'       => true,
            'wifi_options'             => ['Merata di seluruh ruangan', 'Sebagian ruangan sinyalnya lemah', 'Banyak titik blank spot / perlu tambahan AP'],
            'show_comparison_prev'     => true,
            'comparison_options'       => ['Jauh lebih baik', 'Lebih baik', 'Sama saja', 'Lebih buruk'],
            'show_speedtest'           => true,
            'show_dynamic_improvement' => true,
            'improvement_chips'        => [
                'Bandwidth kurang saat jam sibuk',
                'Sering putus / RTO',
                'Jangkauan WiFi belum merata',
                'Respon teknisi lambat',
                'Kerapian kabel & perangkat',
            ],

            // Section IV
            'rec_question' => 'Apakah OPD Anda merekomendasikan penyedia ini untuk digunakan pada Tahun Anggaran 2027?',

            // Custom dynamic questions defined by admin
            // Each item: {id, label, type (text|textarea|radio|checkbox|rating), options:[], required:bool, condition (always|if_outage|if_low_score|if_not_recommended)}
            'custom_questions' => [
                [
                    'id'        => 'q_hotspot_fallback',
                    'label'     => 'Selama masa uji coba, seberapa sering pegawai terpaksa menggunakan hotspot HP pribadi karena internet kantor lambat/putus?',
                    'type'      => 'radio',
                    'options'   => ['Tidak pernah', 'Sesekali (1-2 hari)', 'Cukup sering (3-5 hari)', 'Hampir setiap hari'],
                    'required'  => true,
                    'condition' => 'always',
                ],
                [
                    'id'        => 'q_spbe_routing',
                    'label'     => 'Bagaimana kelancaran akses ke aplikasi pemerintah (SIPD, SRIKANDI, E-Kinerja, domain .go.id) dibanding buka YouTube/web biasa?',
                    'type'      => 'radio',
                    'options'   => ['Semua lancar', 'Web biasa lancar tapi aplikasi .go.id/SIPD lambat', 'Sering gagal buka / DNS error'],
                    'required'  => true,
                    'condition' => 'always',
                ],
                [
                    'id'        => 'q_peak_hour_load',
                    'label'     => 'Saat seluruh pegawai login absensi/SPBE atau kirim laporan serentak di jam sibuk, bagaimana kondisi jaringan?',
                    'type'      => 'radio',
                    'options'   => ['Lancar tanpa hambatan', 'Sedikit melambat tapi masih bisa kerja', 'Sering loading lama / timeout', 'Macet total di jam sibuk'],
                    'required'  => true,
                    'condition' => 'always',
                ],
                [
                    'id'        => 'q_device_hang',
                    'label'     => 'Apakah perangkat (modem/router/WiFi) yang dipasang penyedia pernah hang atau harus sering di-restart manual agar internet jalan lagi?',
                    'type'      => 'radio',
                    'options'   => ['Stabil tanpa perlu restart', 'Pernah perlu restart 1-2 kali', 'Sering hang & harus sering di-restart'],
                    'required'  => true,
                    'condition' => 'always',
                ],
                [
                    'id'        => 'q_bandwidth_promise',
                    'label'     => 'Menurut pengalaman/hasil cek di kantor, apakah kecepatan internet sesuai dengan kapasitas yang dijanjikan penyedia?',
                    'type'      => 'radio',
                    'options'   => ['Sesuai / melebihi janji', 'Mendekati (70-90%)', 'Jauh di bawah janji (< 70%)', 'Belum pernah dicek'],
                    'required'  => false,
                    'condition' => 'always',
                ],
                [
                    'id'        => 'q_upload_zoom_load',
                    'label'     => 'Bagaimana kestabilan saat upload dokumen besar (SPJ/laporan) bersamaan dengan rapat Zoom/Meet?',
                    'type'      => 'rating',
                    'options'   => [],
                    'required'  => true,
                    'condition' => 'always',
                ],
                [
                    'id'        => 'q_service_impact',
                    'label'     => 'Ketika terjadi gangguan selama uji coba, seberapa besar dampaknya terhadap pelayanan loket / operasional kantor?',
                    'type'      => 'radio',
                    'options'   => ['Tidak mengganggu layanan', 'Layanan sempat tertunda < 1 jam', 'Layanan terhenti > 1 jam'],
                    'required'  => true,
                    'condition' => 'if_outage',
                ],
                [
                    'id'        => 'q_tech_followup',
                    'label'     => 'Saat terjadi kendala, bagaimana ketuntasan penanganan dari tim teknis penyedia?',
                    'type'      => 'radio',
                    'options'   => ['Proaktif memberi info & cepat tuntas', 'Cepat respon tapi perbaikan lambat', 'Sulit dihubungi / lambat ditangani', 'Masalah berulang setelah diperbaiki'],
                    'required'  => true,
                    'condition' => 'if_outage',
                ],
            ],
        ];
    }

    /**
     * Merge a decoded config array with official defaults.
     */
    public static function mergeWithDefaults(array $decoded): array
    {
        $defaults = self::defaults();
        foreach ($decoded as $k => $v) {
            if (array_key_exists($k, $defaults)) {
                $defaults[$k] = $v;
            }
        }
        return $defaults;
    }

    /**
     * Get merged survey configuration (saved overrides + defaults).
     */
    public static function get(): array
    {
        $defaults = self::defaults();
        try {
            $raw = SettingModel::getSetting(self::SETTING_KEY, '');
            if (!empty($raw)) {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    return self::mergeWithDefaults($decoded);
                }
            }
        } catch (\Throwable $e) {
            // Fallback silently to defaults if DB/settings table is unavailable
        }

        return $defaults;
    }

    /**
     * Get configuration for a specific survey_forms row (or fallback to global get()).
     */
    public static function getForForm(?array $form): array
    {
        if (!$form) {
            return self::get();
        }

        $decoded = [];
        if (!empty($form['config_json'])) {
            $parsed = json_decode((string) $form['config_json'], true);
            if (is_array($parsed)) {
                $decoded = $parsed;
            }
        }

        $merged = self::mergeWithDefaults($decoded);
        if (!empty($form['title'])) {
            $merged['survey_title'] = $form['title'];
        }
        if (!empty($form['period_label'])) {
            $merged['period_label'] = $form['period_label'];
        }
        if (array_key_exists('isp_name', $form)) {
            $merged['fixed_isp'] = (string) ($form['isp_name'] ?? '');
        }

        return $merged;
    }

    /**
     * Persist survey configuration JSON into a specific survey_forms row.
     */
    public static function saveForForm(int $formId, array $config): bool
    {
        $formModel = new \App\Models\SurveyFormModel();
        $form      = $formModel->find($formId);
        if (!$form) {
            return false;
        }

        $formModel->update($formId, [
            'title'        => $config['survey_title'] ?? $form['title'],
            'isp_name'     => ($config['fixed_isp'] ?? '') !== '' ? $config['fixed_isp'] : null,
            'period_label' => $config['period_label'] ?? $form['period_label'],
            'config_json'  => json_encode($config, JSON_UNESCAPED_UNICODE),
        ]);

        if (!empty($form['is_default'])) {
            self::save($config);
        }

        return true;
    }

    /**
     * Persist survey configuration JSON into settings table.
     */
    public static function save(array $config): bool
    {
        SettingModel::setSetting(
            self::SETTING_KEY,
            json_encode($config, JSON_UNESCAPED_UNICODE),
            'survey'
        );

        return true;
    }

    /**
     * Reset configuration back to official defaults.
     */
    public static function reset(): bool
    {
        return self::save(self::defaults());
    }
}
