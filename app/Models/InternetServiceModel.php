<?php

namespace App\Models;

use CodeIgniter\Model;

class InternetServiceModel extends Model
{
    protected $table            = 'internet_services';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'type',
        'provider',
        'opd_id',
        'instansi_lokasi',
        'service_type',
        'nomor_internet',
        'nomor_telpon',
        'bandwidth',
        'sc_number',
        'sid',
        'sales_order',
        'status',
        'notes',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Get services with OPD information
     */
    public function getWithOpd(?string $type = null, ?string $keyword = null, ?int $opdId = null, int $limit = 0, int $offset = 0, ?string $provider = null)
    {
        $builder = $this->select('internet_services.*, opds.name as opd_name, opds.code as opd_code')
            ->join('opds', 'opds.id = internet_services.opd_id', 'left');

        if (!empty($type)) {
            $upperType = strtoupper($type);
            if ($upperType === 'OTHER') {
                $builder->whereNotIn('internet_services.type', ['HSI', 'WMS']);
            } elseif ($upperType !== 'ALL') {
                $builder->where('internet_services.type', $upperType);
            }
        }

        if (!empty($provider)) {
            $builder->where('internet_services.provider', $provider);
        }

        if (!empty($opdId)) {
            $builder->where('internet_services.opd_id', $opdId);
        }

        if (!empty($keyword)) {
            $builder->groupStart()
                ->like('internet_services.provider', $keyword)
                ->orLike('internet_services.type', $keyword)
                ->orLike('internet_services.instansi_lokasi', $keyword)
                ->orLike('internet_services.service_type', $keyword)
                ->orLike('internet_services.nomor_internet', $keyword)
                ->orLike('internet_services.nomor_telpon', $keyword)
                ->orLike('internet_services.sid', $keyword)
                ->orLike('internet_services.sc_number', $keyword)
                ->orLike('internet_services.sales_order', $keyword)
                ->orLike('internet_services.notes', $keyword)
                ->orLike('opds.name', $keyword)
                ->orLike('opds.code', $keyword)
                ->groupEnd();
        }

        $builder->orderBy('internet_services.instansi_lokasi', 'ASC');

        if ($limit > 0) {
            $builder->limit($limit, $offset);
        }

        return $builder->get()->getResultArray();
    }

    /**
     * Get distinct ISP/provider names ordered alphabetically
     */
    public function getProviders(): array
    {
        $rows = $this->db->table($this->table)
            ->select('provider')
            ->where('provider IS NOT NULL', null, false)
            ->where('provider !=', '')
            ->groupBy('provider')
            ->orderBy('provider', 'ASC')
            ->get()
            ->getResultArray();

        return array_values(array_filter(array_column($rows, 'provider')));
    }

    /**
     * Get summary counts and statistics
     */
    public function getStats(): array
    {
        $db = $this->db;
        $totalAll   = $db->table($this->table)->countAllResults();
        $totalHsi   = $db->table($this->table)->where('type', 'HSI')->countAllResults();
        $totalWms   = $db->table($this->table)->where('type', 'WMS')->countAllResults();
        $totalOther = $db->table($this->table)->whereNotIn('type', ['HSI', 'WMS'])->countAllResults();

        return [
            'total_all'   => $totalAll,
            'total_hsi'   => $totalHsi,
            'total_wms'   => $totalWms,
            'total_other' => $totalOther,
        ];
    }

    /**
     * Get suggested active lines for a complaint based on its OPD and/or text
     */
    public function getSuggestedForComplaint(int $opdId, ?string $searchQuery = null): array
    {
        $builder = $this->select('internet_services.*, opds.name as opd_name, opds.code as opd_code')
            ->join('opds', 'opds.id = internet_services.opd_id', 'left')
            ->groupStart()
                ->where('internet_services.status IS NULL', null, false)
                ->orWhereNotIn('internet_services.status', ['INACTIVE', 'NONAKTIF', 'TERMINATED', 'DISCONNECTED'])
            ->groupEnd();

        if (!empty($searchQuery)) {
            $builder->groupStart()
                ->like('internet_services.provider', $searchQuery)
                ->orLike('internet_services.instansi_lokasi', $searchQuery)
                ->orLike('internet_services.nomor_internet', $searchQuery)
                ->orLike('internet_services.sid', $searchQuery)
                ->orLike('internet_services.nomor_telpon', $searchQuery)
                ->orLike('internet_services.sc_number', $searchQuery)
                ->groupEnd();
        } elseif ($opdId > 0) {
            $builder->where('internet_services.opd_id', $opdId);
        }

        return $builder->orderBy('internet_services.provider', 'ASC')
            ->orderBy('internet_services.type', 'ASC')
            ->orderBy('internet_services.instansi_lokasi', 'ASC')
            ->limit(50)
            ->get()
            ->getResultArray();
    }
}
