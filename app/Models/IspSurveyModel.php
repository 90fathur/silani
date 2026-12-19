<?php

namespace App\Models;

use CodeIgniter\Model;

class IspSurveyModel extends Model
{
    protected $table            = 'isp_surveys';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'survey_form_id',
        'opd_id',
        'opd_name_custom',
        'isp_name',
        'respondent_name',
        'respondent_role',
        'respondent_phone',
        'usage_period',
        'device_count',
        'main_activities',
        'outage_frequency',
        'peak_slow_time',
        'isp_response_speed',
        'score_spbe_speed',
        'score_meeting_stability',
        'score_upload_download',
        'score_concurrent_users',
        'score_tech_response',
        'score_installation',
        'wifi_coverage_area',
        'comparison_prev_isp',
        'speedtest_download_mbps',
        'speedtest_upload_mbps',
        'most_needed_improvement',
        'extra_answers',
        'recommendation',
        'notes',
        'ip_address',
        'user_agent',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Get survey responses joined with OPD info and optional filters.
     */
    public function getWithOpd(array $filters = []): array
    {
        $builder = $this->db->table($this->table)
            ->select('isp_surveys.*, opds.name as opd_name, opds.code as opd_code, survey_forms.title as survey_form_title, survey_forms.slug as survey_form_slug')
            ->join('opds', 'opds.id = isp_surveys.opd_id', 'left')
            ->join('survey_forms', 'survey_forms.id = isp_surveys.survey_form_id', 'left');

        if (!empty($filters['survey_form_id'])) {
            $builder->where('isp_surveys.survey_form_id', (int) $filters['survey_form_id']);
        }

        if (!empty($filters['isp_name'])) {
            $builder->where('isp_surveys.isp_name', $filters['isp_name']);
        }

        if (!empty($filters['opd_id'])) {
            $builder->where('isp_surveys.opd_id', (int) $filters['opd_id']);
        }

        if (!empty($filters['recommendation'])) {
            if ($filters['recommendation'] === 'TIDAK LAYAK') {
                $builder->whereIn('isp_surveys.recommendation', ['TIDAK LAYAK', 'LAYAK DENGAN CATATAN PERBAIKAN']);
            } else {
                $builder->where('isp_surveys.recommendation', $filters['recommendation']);
            }
        }

        return $builder->orderBy('isp_surveys.id', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Get distinct ISP names submitted in surveys.
     */
    public function getIspList(): array
    {
        $rows = $this->db->table($this->table)
            ->select('isp_name')
            ->where('isp_name !=', '')
            ->groupBy('isp_name')
            ->orderBy('isp_name', 'ASC')
            ->get()
            ->getResultArray();

        return array_values(array_filter(array_column($rows, 'isp_name')));
    }

    /**
     * Compute aggregate statistics and per-aspect average scores for a list of surveys.
     */
    public function computeStats(array $surveys): array
    {
        $total = count($surveys);
        $recYes = 0;
        $recNote = 0;
        $recNo = 0;
        $sums = [
            'spbe'       => 0,
            'meeting'    => 0,
            'updown'     => 0,
            'concurrent' => 0,
            'response'   => 0,
            'install'    => 0,
        ];

        foreach ($surveys as $s) {
            $rec = strtoupper($s['recommendation'] ?? '');
            if ($rec === 'YA, LAYAK DIGUNAKAN') {
                $recYes++;
            } elseif ($rec === 'TIDAK LAYAK' || $rec === 'LAYAK DENGAN CATATAN PERBAIKAN') {
                $recNote++;
            } elseif ($rec === 'TIDAK DIREKOMENDASIKAN') {
                $recNo++;
            }

            $sums['spbe']       += (int) $s['score_spbe_speed'];
            $sums['meeting']    += (int) $s['score_meeting_stability'];
            $sums['updown']     += (int) $s['score_upload_download'];
            $sums['concurrent'] += (int) $s['score_concurrent_users'];
            $sums['response']   += (int) $s['score_tech_response'];
            $sums['install']    += (int) $s['score_installation'];
        }

        $avgAspects = [];
        $overallSum = 0;
        foreach ($sums as $k => $v) {
            $avg = $total > 0 ? round($v / $total, 2) : 0;
            $avgAspects[$k] = $avg;
            $overallSum += $avg;
        }

        return [
            'total'          => $total,
            'rec_yes'        => $recYes,
            'rec_note'       => $recNote,
            'rec_no'         => $recNo,
            'overall_avg'    => $total > 0 ? round($overallSum / 6, 2) : 0,
            'aspect_avgs'    => $avgAspects,
        ];
    }
}
