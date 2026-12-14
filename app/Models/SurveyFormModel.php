<?php

namespace App\Models;

use CodeIgniter\Model;

class SurveyFormModel extends Model
{
    protected $table            = 'survey_forms';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'slug',
        'title',
        'isp_name',
        'period_label',
        'config_json',
        'is_active',
        'is_default',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function findBySlug(string $slug): ?array
    {
        $row = $this->where('slug', $slug)->first();
        return $row ?: null;
    }

    public function getDefault(): ?array
    {
        $row = $this->where('is_default', 1)->where('is_active', 1)->first();
        if ($row) {
            return $row;
        }

        $fallback = $this->where('is_active', 1)->orderBy('id', 'ASC')->first();
        return $fallback ?: null;
    }

    public function getWithResponseCount(): array
    {
        return $this->db->table($this->table . ' sf')
            ->select('sf.*, COUNT(s.id) as response_count')
            ->join('isp_surveys s', 's.survey_form_id = sf.id', 'left')
            ->groupBy('sf.id')
            ->orderBy('sf.is_default', 'DESC')
            ->orderBy('sf.id', 'DESC')
            ->get()
            ->getResultArray();
    }
}
