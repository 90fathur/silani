<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\IspSurveyModel;
use App\Models\OpdModel;

class Surveys extends BaseController
{
    public function index(): string
    {
        $surveyModel = new IspSurveyModel();
        $opdModel    = new OpdModel();

        $filters = [
            'isp_name'       => trim((string) ($this->request->getGet('isp_name') ?? '')),
            'opd_id'         => $this->request->getGet('opd_id'),
            'recommendation' => trim((string) ($this->request->getGet('recommendation') ?? '')),
        ];

        $surveys = $surveyModel->getWithOpd(array_filter($filters));
        $stats   = $surveyModel->computeStats($surveys);

        return view('admin/surveys/index', [
            'title'      => 'Hasil Survei Kepuasan ISP - SILANI POLMAN',
            'activeMenu' => 'surveys',
            'surveys'    => $surveys,
            'stats'      => $stats,
            'filters'    => $filters,
            'isps'       => $surveyModel->getIspList(),
            'opds'       => $opdModel->getActive(),
            'surveyUrl'  => site_url('survei'),
        ]);
    }

    public function exportExcel()
    {
        $surveyModel = new IspSurveyModel();
        $filters = array_filter([
            'isp_name'       => trim((string) ($this->request->getGet('isp_name') ?? '')),
            'opd_id'         => $this->request->getGet('opd_id'),
            'recommendation' => trim((string) ($this->request->getGet('recommendation') ?? '')),
        ]);

        $surveys  = $surveyModel->getWithOpd($filters);
        $filename = 'hasil_survei_isp_silani_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'w');
        fputs($output, "\xEF\xBB\xBF");

        fputcsv($output, [
            'No',
            'Waktu Kirim',
            'OPD / Unit Kerja',
            'ISP Diuji',
            'Nama Responden',
            'Jabatan / Peran',
            'No. HP / WA',
            'Periode Penggunaan',
            'Jumlah Perangkat',
            'Aktivitas Utama',
            'Frekuensi Gangguan',
            'Jam Penurunan Kualitas',
            'Kecepatan Respon ISP',
            'Skor Akses SPBE (1-5)',
            'Skor Rapat Daring (1-5)',
            'Skor Upload/Download (1-5)',
            'Skor Akses Bersamaan (1-5)',
            'Skor Respon Teknisi (1-5)',
            'Skor Kerapian Instalasi (1-5)',
            'Rata-rata Skor',
            'Jangkauan WiFi',
            'Perbandingan ISP Sebelumnya',
            'Speedtest Download (Mbps)',
            'Speedtest Upload (Mbps)',
            'Prioritas Perbaikan',
            'Rekomendasi 2027',
            'Catatan Khusus / Keluhan',
        ]);

        foreach ($surveys as $idx => $s) {
            $acts = json_decode((string) ($s['main_activities'] ?? '[]'), true);
            $actsStr = is_array($acts) ? implode('; ', $acts) : '-';
            $avg = round((
                (int) $s['score_spbe_speed'] +
                (int) $s['score_meeting_stability'] +
                (int) $s['score_upload_download'] +
                (int) $s['score_concurrent_users'] +
                (int) $s['score_tech_response'] +
                (int) $s['score_installation']
            ) / 6, 2);

            fputcsv($output, [
                $idx + 1,
                $s['created_at'] ?? '-',
                $s['opd_name'] ?? $s['opd_name_custom'] ?? '-',
                $s['isp_name'] ?? '-',
                $s['respondent_name'] ?? '-',
                $s['respondent_role'] ?? '-',
                $s['respondent_phone'] ?? '-',
                $s['usage_period'] ?? '-',
                $s['device_count'] ?? '-',
                $actsStr,
                $s['outage_frequency'] ?? '-',
                $s['peak_slow_time'] ?? '-',
                $s['isp_response_speed'] ?? '-',
                $s['score_spbe_speed'],
                $s['score_meeting_stability'],
                $s['score_upload_download'],
                $s['score_concurrent_users'],
                $s['score_tech_response'],
                $s['score_installation'],
                $avg,
                $s['wifi_coverage_area'] ?? '-',
                $s['comparison_prev_isp'] ?? '-',
                $s['speedtest_download_mbps'] ?? '-',
                $s['speedtest_upload_mbps'] ?? '-',
                $s['most_needed_improvement'] ?? '-',
                $s['recommendation'] ?? '-',
                $s['notes'] ?? '-',
            ]);
        }

        fclose($output);
        exit;
    }

    public function delete(int $id)
    {
        $surveyModel = new IspSurveyModel();
        $surveyModel->delete($id);
        return redirect()->to(site_url('admin/surveys'))->with('success', 'Data survei berhasil dihapus.');
    }
}
