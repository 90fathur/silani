<?php

namespace App\Controllers;

use App\Libraries\SurveyConfig;
use App\Models\InternetServiceModel;
use App\Models\IspSurveyModel;
use App\Models\OpdModel;
use App\Models\SurveyFormModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Survey extends BaseController
{
    public function index(?string $slug = null): string
    {
        $opdModel     = new OpdModel();
        $serviceModel = new InternetServiceModel();
        $formModel    = new SurveyFormModel();

        $form = null;
        try {
            if ($slug !== null && $slug !== '') {
                $form = $formModel->findBySlug($slug);
                if (!$form || empty($form['is_active'])) {
                    throw PageNotFoundException::forPageNotFound('Survei tidak ditemukan atau sudah ditutup.');
                }
            } else {
                $form = $formModel->getDefault();
            }
        } catch (PageNotFoundException $e) {
            throw $e;
        } catch (\Throwable $e) {
            $form = null;
        }

        $cfg            = SurveyConfig::getForForm($form);
        $providers      = $serviceModel->getProviders();
        $preselectedIsp = trim((string) ($this->request->getGet('isp') ?? ''));
        $shareUrl       = ($slug !== null && $slug !== '') ? site_url('survei/f/' . $slug) : site_url('survei');

        return view('public/survey', [
            'title'          => $cfg['survey_title'] . ' - SILANI POLMAN',
            'opds'           => $opdModel->getActive(),
            'providers'      => $providers,
            'preselectedIsp' => $preselectedIsp,
            'shareUrl'       => $shareUrl,
            'cfg'            => $cfg,
            'surveyForm'     => $form,
        ]);
    }

    public function submit()
    {
        $rules = [
            'opd_id'                  => 'required|integer',
            'isp_name'                => 'required|min_length[2]|max_length[100]',
            'respondent_name'         => 'required|min_length[3]|max_length[150]',
            'respondent_role'         => 'permit_empty|max_length[80]',
            'respondent_phone'        => 'required|min_length[8]|max_length[30]',
            'device_count'            => 'required|max_length[60]',
            'outage_frequency'        => 'required|max_length[60]',
            'peak_slow_time'          => 'required|max_length[80]',
            'isp_response_speed'      => 'required|max_length[80]',
            'score_spbe_speed'        => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
            'score_meeting_stability' => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
            'score_upload_download'   => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
            'score_concurrent_users'  => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
            'score_tech_response'     => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
            'score_installation'      => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
            'recommendation'          => 'required|in_list[YA, LAYAK DIGUNAKAN,TIDAK LAYAK,LAYAK DENGAN CATATAN PERBAIKAN,TIDAK DIREKOMENDASIKAN]',
        ];

        $recommendation = trim((string) $this->request->getPost('recommendation'));
        $notes          = trim((string) $this->request->getPost('notes'));

        if (in_array($recommendation, ['TIDAK LAYAK', 'LAYAK DENGAN CATATAN PERBAIKAN', 'TIDAK DIREKOMENDASIKAN'], true)) {
            $rules['notes'] = 'required|min_length[5]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $activities = $this->request->getPost('main_activities');
        if (!is_array($activities)) {
            $activities = [];
        }
        $otherActivity = trim((string) $this->request->getPost('main_activities_other'));
        if ($otherActivity !== '') {
            $activities[] = 'Lainnya: ' . $otherActivity;
        }

        $formModel = new SurveyFormModel();
        $formId    = (int) ($this->request->getPost('survey_form_id') ?? 0);
        $form      = null;
        try {
            $form = $formId > 0 ? $formModel->find($formId) : $formModel->getDefault();
        } catch (\Throwable $e) {
            $form = null;
        }

        $cfg         = SurveyConfig::getForForm($form);
        $periodLabel = $cfg['period_label'] ?? 'Desember 2026';
        $periodStart = trim((string) $this->request->getPost('period_start'));
        $periodEnd   = trim((string) $this->request->getPost('period_end'));
        $usagePeriod = ($periodStart !== '' && $periodEnd !== '')
            ? "{$periodStart} s.d. {$periodEnd} {$periodLabel}"
            : (trim((string) $this->request->getPost('usage_period')) ?: $periodLabel);

        $customPosted = $this->request->getPost('custom_answers') ?? [];
        $extraAnswers = [];
        foreach ($cfg['custom_questions'] ?? [] as $cq) {
            $qid = $cq['id'] ?? '';
            if ($qid === '' || !isset($customPosted[$qid])) {
                continue;
            }
            $ans = $customPosted[$qid];
            if (is_array($ans)) {
                $ans = implode(', ', array_filter(array_map('trim', $ans), static fn($v) => $v !== ''));
            } else {
                $ans = trim((string) $ans);
            }
            if ($ans !== '') {
                $extraAnswers[] = [
                    'id'     => $qid,
                    'label'  => $cq['label'] ?? $qid,
                    'answer' => $ans,
                ];
            }
        }

        $dl = $this->request->getPost('speedtest_download_mbps');
        $ul = $this->request->getPost('speedtest_upload_mbps');

        $scores = [
            (int) $this->request->getPost('score_spbe_speed'),
            (int) $this->request->getPost('score_meeting_stability'),
            (int) $this->request->getPost('score_upload_download'),
            (int) $this->request->getPost('score_concurrent_users'),
            (int) $this->request->getPost('score_tech_response'),
            (int) $this->request->getPost('score_installation'),
        ];

        $surveyModel = new IspSurveyModel();
        $insertId = $surveyModel->insert([
            'survey_form_id'          => $form['id'] ?? null,
            'opd_id'                  => (int) $this->request->getPost('opd_id'),
            'isp_name'                => trim((string) $this->request->getPost('isp_name')),
            'respondent_name'         => trim((string) $this->request->getPost('respondent_name')),
            'respondent_role'         => trim((string) $this->request->getPost('respondent_role')) ?: '-',
            'respondent_phone'        => trim((string) $this->request->getPost('respondent_phone')),
            'usage_period'            => $usagePeriod ?: 'Desember 2026',
            'device_count'            => trim((string) $this->request->getPost('device_count')),
            'main_activities'         => json_encode(array_values($activities), JSON_UNESCAPED_UNICODE),
            'outage_frequency'        => trim((string) $this->request->getPost('outage_frequency')),
            'peak_slow_time'          => trim((string) $this->request->getPost('peak_slow_time')),
            'isp_response_speed'      => trim((string) $this->request->getPost('isp_response_speed')),
            'score_spbe_speed'        => $scores[0],
            'score_meeting_stability' => $scores[1],
            'score_upload_download'   => $scores[2],
            'score_concurrent_users'  => $scores[3],
            'score_tech_response'     => $scores[4],
            'score_installation'      => $scores[5],
            'wifi_coverage_area'      => trim((string) $this->request->getPost('wifi_coverage_area')) ?: null,
            'comparison_prev_isp'     => trim((string) $this->request->getPost('comparison_prev_isp')) ?: null,
            'speedtest_download_mbps' => is_numeric($dl) ? (float) $dl : null,
            'speedtest_upload_mbps'   => is_numeric($ul) ? (float) $ul : null,
            'most_needed_improvement' => trim((string) $this->request->getPost('most_needed_improvement')) ?: null,
            'extra_answers'           => !empty($extraAnswers) ? json_encode($extraAnswers, JSON_UNESCAPED_UNICODE) : null,
            'recommendation'          => $recommendation,
            'notes'                   => $notes ?: null,
            'ip_address'              => $this->request->getIPAddress(),
            'user_agent'              => substr((string) $this->request->getUserAgent()->getAgentString(), 0, 250),
        ]);

        $opdModel = new OpdModel();
        $opd      = $opdModel->find((int) $this->request->getPost('opd_id'));

        $returnUrl = (!empty($form['slug']) && empty($form['is_default']))
            ? site_url('survei/f/' . $form['slug'])
            : site_url('survei');

        return redirect()->to(site_url('survei/sukses'))->with('survey_result', [
            'id'             => $insertId,
            'isp_name'       => trim((string) $this->request->getPost('isp_name')),
            'opd_name'       => $opd['name'] ?? 'OPD',
            'avg_score'      => round(array_sum($scores) / 6, 2),
            'recommendation' => $recommendation,
            'return_url'     => $returnUrl,
        ]);
    }

    public function success()
    {
        $result = session()->getFlashdata('survey_result');
        if (!$result) {
            return redirect()->to(site_url('survei'));
        }

        return view('public/survey_success', [
            'title'  => 'Terima Kasih - Survei ISP SILANI POLMAN',
            'result' => $result,
        ]);
    }
}
