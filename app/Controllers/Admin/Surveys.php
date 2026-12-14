<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\SurveyConfig;
use App\Models\IspSurveyModel;
use App\Models\OpdModel;
use App\Models\SurveyFormModel;

class Surveys extends BaseController
{
    public function index(): string
    {
        $surveyModel = new IspSurveyModel();
        $opdModel    = new OpdModel();
        $formModel   = new SurveyFormModel();

        $filters = [
            'survey_form_id' => $this->request->getGet('survey_form_id'),
            'isp_name'       => trim((string) ($this->request->getGet('isp_name') ?? '')),
            'opd_id'         => $this->request->getGet('opd_id'),
            'recommendation' => trim((string) ($this->request->getGet('recommendation') ?? '')),
        ];

        $surveys = $surveyModel->getWithOpd(array_filter($filters));
        $stats   = $surveyModel->computeStats($surveys);

        $forms = [];
        try {
            $forms = $formModel->orderBy('is_default', 'DESC')->orderBy('id', 'DESC')->findAll();
        } catch (\Throwable $e) {
            $forms = [];
        }

        return view('admin/surveys/index', [
            'title'      => 'Hasil Survei Kepuasan ISP - SILANI POLMAN',
            'activeMenu' => 'surveys',
            'surveys'    => $surveys,
            'stats'      => $stats,
            'filters'    => $filters,
            'isps'       => $surveyModel->getIspList(),
            'opds'       => $opdModel->getActive(),
            'forms'      => $forms,
            'surveyUrl'  => site_url('survei'),
        ]);
    }

    public function exportExcel()
    {
        $surveyModel = new IspSurveyModel();
        $filters = array_filter([
            'survey_form_id' => $this->request->getGet('survey_form_id'),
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
            'Jawaban Pertanyaan Kustom',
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

            $extraDecoded = json_decode((string) ($s['extra_answers'] ?? '[]'), true);
            $extraStr = '-';
            if (is_array($extraDecoded) && !empty($extraDecoded)) {
                $extraStr = implode(' | ', array_map(
                    static fn($item) => ($item['label'] ?? 'Tanya') . ': ' . ($item['answer'] ?? '-'),
                    $extraDecoded
                ));
            }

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
                $extraStr,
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

    /**
     * Multi-Survey Management List
     */
    public function forms(): string
    {
        $formModel = new SurveyFormModel();
        return view('admin/surveys/forms', [
            'title'      => 'Kelola Daftar Survei (Multi-Survei) - SILANI POLMAN',
            'activeMenu' => 'surveys',
            'forms'      => $formModel->getWithResponseCount(),
        ]);
    }

    /**
     * Create a new survey form (optionally cloning an existing form)
     */
    public function createForm()
    {
        $title       = trim((string) $this->request->getPost('title'));
        $ispName     = trim((string) $this->request->getPost('isp_name'));
        $periodLabel = trim((string) $this->request->getPost('period_label')) ?: 'Desember 2026';
        $cloneFromId = (int) ($this->request->getPost('clone_from_id') ?? 0);

        if ($title === '') {
            return redirect()->back()->with('error', 'Judul survei wajib diisi.');
        }

        $formModel = new SurveyFormModel();
        $baseSlug  = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '-', $title), '-')) ?: 'survei';
        $slug      = $baseSlug;
        $counter   = 2;
        while ($formModel->findBySlug($slug) !== null) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $baseConfig = SurveyConfig::defaults();
        if ($cloneFromId > 0) {
            $source = $formModel->find($cloneFromId);
            if ($source) {
                $baseConfig = SurveyConfig::getForForm($source);
            }
        }

        $baseConfig['survey_title'] = $title;
        $baseConfig['period_label'] = $periodLabel;
        $baseConfig['fixed_isp']    = $ispName;

        $newId = $formModel->insert([
            'slug'         => $slug,
            'title'        => $title,
            'isp_name'     => $ispName !== '' ? $ispName : null,
            'period_label' => $periodLabel,
            'config_json'  => json_encode($baseConfig, JSON_UNESCAPED_UNICODE),
            'is_active'    => 1,
            'is_default'   => 0,
        ]);

        return redirect()->to(site_url('admin/surveys/config/' . $newId))
            ->with('success', 'Survei baru berhasil dibuat! Silakan sesuaikan pertanyaannya di bawah.');
    }

    /**
     * Set a survey form as the default for /survei
     */
    public function setDefaultForm(int $id)
    {
        $formModel = new SurveyFormModel();
        $form      = $formModel->find($id);
        if (!$form) {
            return redirect()->back()->with('error', 'Survei tidak ditemukan.');
        }

        $formModel->builder()->update(['is_default' => 0]);
        $formModel->update($id, ['is_default' => 1, 'is_active' => 1]);
        SurveyConfig::save(SurveyConfig::getForForm($form));

        return redirect()->to(site_url('admin/surveys/forms'))
            ->with('success', 'Survei "' . $form['title'] . '" dijadikan default untuk link /survei.');
    }

    /**
     * Toggle active/inactive status of a survey form
     */
    public function toggleForm(int $id)
    {
        $formModel = new SurveyFormModel();
        $form      = $formModel->find($id);
        if (!$form) {
            return redirect()->back()->with('error', 'Survei tidak ditemukan.');
        }

        $formModel->update($id, ['is_active' => empty($form['is_active']) ? 1 : 0]);
        return redirect()->to(site_url('admin/surveys/forms'))->with('success', 'Status survei berhasil diperbarui.');
    }

    /**
     * Delete a non-default survey form
     */
    public function deleteForm(int $id)
    {
        $formModel = new SurveyFormModel();
        $form      = $formModel->find($id);
        if (!$form) {
            return redirect()->back()->with('error', 'Survei tidak ditemukan.');
        }
        if (!empty($form['is_default'])) {
            return redirect()->back()->with('error', 'Survei default tidak boleh dihapus. Jadikan survei lain sebagai default terlebih dahulu.');
        }

        $formModel->delete($id);
        return redirect()->to(site_url('admin/surveys/forms'))->with('success', 'Survei berhasil dihapus.');
    }

    /**
     * Visual Survey Form Configurator (per-form or default)
     */
    public function config(?int $formId = null): string
    {
        $formModel = new SurveyFormModel();
        $form      = null;
        try {
            $form = $formId ? $formModel->find($formId) : $formModel->getDefault();
        } catch (\Throwable $e) {
            $form = null;
        }

        $cfg       = SurveyConfig::getForForm($form);
        $surveyUrl = ($form && empty($form['is_default'])) ? site_url('survei/f/' . $form['slug']) : site_url('survei');

        return view('admin/surveys/config', [
            'title'      => 'Konfigurasi Form Survei ISP - SILANI POLMAN',
            'activeMenu' => 'surveys',
            'cfg'        => $cfg,
            'surveyForm' => $form,
            'surveyUrl'  => $surveyUrl,
        ]);
    }

    /**
     * Save Survey Form Configuration
     */
    public function saveConfig()
    {
        $parseLines = static function (?string $raw): array {
            if ($raw === null) {
                return [];
            }
            $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
            return array_values(array_filter(array_map('trim', $lines), static fn($v) => $v !== ''));
        };

        $defaults = SurveyConfig::defaults();

        $aspects = [];
        $postedAspects = $this->request->getPost('aspects') ?? [];
        foreach ($defaults['aspects'] as $key => $defaultText) {
            $val = trim((string) ($postedAspects[$key] ?? ''));
            $aspects[$key] = $val !== '' ? $val : $defaultText;
        }

        $scaleLabels = [];
        $postedScales = $this->request->getPost('scale_labels') ?? [];
        for ($i = 1; $i <= 5; $i++) {
            $val = trim((string) ($postedScales[$i] ?? ''));
            $scaleLabels[$i] = $val !== '' ? $val : $defaults['scale_labels'][$i];
        }

        // Parse custom dynamic questions
        $customQuestions = [];
        $cqLabels     = $this->request->getPost('cq_label') ?? [];
        $cqTypes      = $this->request->getPost('cq_type') ?? [];
        $cqOptions    = $this->request->getPost('cq_options') ?? [];
        $cqConditions = $this->request->getPost('cq_condition') ?? [];
        $cqRequired   = $this->request->getPost('cq_required') ?? [];
        $cqIds        = $this->request->getPost('cq_id') ?? [];

        if (is_array($cqLabels)) {
            foreach ($cqLabels as $idx => $label) {
                $label = trim((string) $label);
                if ($label === '') {
                    continue;
                }
                $id = preg_replace('/[^a-z0-9_]/i', '_', trim((string) ($cqIds[$idx] ?? '')));
                if ($id === '') {
                    $id = 'q_' . substr(md5($label . $idx), 0, 8);
                }
                $type = (string) ($cqTypes[$idx] ?? 'text');
                if (!in_array($type, ['text', 'textarea', 'radio', 'checkbox', 'rating'], true)) {
                    $type = 'text';
                }
                $cond = (string) ($cqConditions[$idx] ?? 'always');
                if (!in_array($cond, ['always', 'if_outage', 'if_low_score', 'if_not_recommended'], true)) {
                    $cond = 'always';
                }
                $optsRaw = (string) ($cqOptions[$idx] ?? '');
                $opts = array_values(array_filter(array_map('trim', explode(',', $optsRaw)), static fn($v) => $v !== ''));

                $customQuestions[] = [
                    'id'        => $id,
                    'label'     => $label,
                    'type'      => $type,
                    'options'   => $opts,
                    'required'  => !empty($cqRequired[$idx]),
                    'condition' => $cond,
                ];
            }
        }

        $config = [
            'survey_title'             => trim((string) $this->request->getPost('survey_title')) ?: $defaults['survey_title'],
            'survey_subtitle'          => trim((string) $this->request->getPost('survey_subtitle')) ?: $defaults['survey_subtitle'],
            'period_label'             => trim((string) $this->request->getPost('period_label')) ?: $defaults['period_label'],
            'fixed_isp'                => trim((string) $this->request->getPost('fixed_isp')),
            'isp_chips'                => $parseLines($this->request->getPost('isp_chips')) ?: $defaults['isp_chips'],
            'role_options'             => $parseLines($this->request->getPost('role_options')) ?: $defaults['role_options'],
            'q_device_label'           => trim((string) $this->request->getPost('q_device_label')) ?: $defaults['q_device_label'],
            'device_options'           => $parseLines($this->request->getPost('device_options')) ?: $defaults['device_options'],
            'q_activity_label'         => trim((string) $this->request->getPost('q_activity_label')) ?: $defaults['q_activity_label'],
            'activity_options'         => $parseLines($this->request->getPost('activity_options')) ?: $defaults['activity_options'],
            'q_outage_label'           => trim((string) $this->request->getPost('q_outage_label')) ?: $defaults['q_outage_label'],
            'outage_options'           => $parseLines($this->request->getPost('outage_options')) ?: $defaults['outage_options'],
            'q_slow_label'             => trim((string) $this->request->getPost('q_slow_label')) ?: $defaults['q_slow_label'],
            'slow_options'             => $parseLines($this->request->getPost('slow_options')) ?: $defaults['slow_options'],
            'q_response_label'         => trim((string) $this->request->getPost('q_response_label')) ?: $defaults['q_response_label'],
            'response_options'         => $parseLines($this->request->getPost('response_options')) ?: $defaults['response_options'],
            'aspects'                  => $aspects,
            'scale_labels'             => $scaleLabels,
            'show_wifi_coverage'       => (bool) $this->request->getPost('show_wifi_coverage'),
            'wifi_options'             => $parseLines($this->request->getPost('wifi_options')) ?: $defaults['wifi_options'],
            'show_comparison_prev'     => (bool) $this->request->getPost('show_comparison_prev'),
            'comparison_options'       => $parseLines($this->request->getPost('comparison_options')) ?: $defaults['comparison_options'],
            'show_speedtest'           => (bool) $this->request->getPost('show_speedtest'),
            'show_dynamic_improvement' => (bool) $this->request->getPost('show_dynamic_improvement'),
            'improvement_chips'        => $parseLines($this->request->getPost('improvement_chips')) ?: $defaults['improvement_chips'],
            'rec_question'             => trim((string) $this->request->getPost('rec_question')) ?: $defaults['rec_question'],
            'custom_questions'         => $customQuestions,
        ];

        $formId = (int) ($this->request->getPost('survey_form_id') ?? 0);
        if ($formId > 0) {
            SurveyConfig::saveForForm($formId, $config);
            return redirect()->to(site_url('admin/surveys/config/' . $formId))->with('success', 'Konfigurasi form survei berhasil disimpan dan langsung aktif!');
        }

        SurveyConfig::save($config);

        return redirect()->to(site_url('admin/surveys/config'))->with('success', 'Konfigurasi form survei berhasil disimpan dan langsung aktif di halaman publik!');
    }

    /**
     * Reset Survey Config to Official Defaults
     */
    public function resetConfig()
    {
        $formId = (int) ($this->request->getPost('survey_form_id') ?? 0);
        if ($formId > 0) {
            SurveyConfig::saveForForm($formId, SurveyConfig::defaults());
            return redirect()->to(site_url('admin/surveys/config/' . $formId))->with('success', 'Konfigurasi form survei telah dikembalikan ke pengaturan awal dokumen resmi.');
        }

        SurveyConfig::reset();
        return redirect()->to(site_url('admin/surveys/config'))->with('success', 'Konfigurasi form survei telah dikembalikan ke pengaturan awal dokumen resmi.');
    }
}
