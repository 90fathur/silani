<?php

namespace App\Models;

use CodeIgniter\Model;

class ComplaintModel extends Model
{
    protected $table            = 'complaints';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'ticket_number',
        'tracking_token',
        'opd_id',
        'reporter_name',
        'reporter_phone',
        'reporter_position',
        'problem_category_id',
        'serial_number',
        'internet_service_id',
        'location',
        'description',
        'incident_at',
        'status',
        'priority',
        'technician_id',
        'assigned_at',
        'verified_at',
        'process_started_at',
        'resolved_at',
        'root_cause',
        'action_taken',
        'solution',
        'admin_notes',
        'technician_notes',
        'reopen_reason',
        'reporter_confirmed',
        'reporter_confirmed_at',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    /**
     * Generate next ticket number (Format: NET-YYYY-000001)
     */
    public static function generateTicketNumber(): string
    {
        $year = date('Y');
        $prefix = "NET-{$year}-";

        $db = \Config\Database::connect();
        $lastTicket = $db->table('complaints')
            ->select('ticket_number')
            ->like('ticket_number', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        $nextNumber = 1;
        if ($lastTicket && !empty($lastTicket['ticket_number'])) {
            $parts = explode('-', $lastTicket['ticket_number']);
            if (isset($parts[2])) {
                $nextNumber = ((int) $parts[2]) + 1;
            }
        }

        return $prefix . str_pad((string) $nextNumber, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Generate secure random tracking token
     */
    public static function generateTrackingToken(): string
    {
        return bin2hex(random_bytes(24));
    }

    /**
     * Get complaints with relations
     */
    public function getWithRelations(?int $id = null, array $filters = [], int $limit = 0, int $offset = 0)
    {
        $builder = $this->db->table($this->table)
            ->select('complaints.*, opds.name as opd_name, opds.code as opd_code, problem_categories.name as category_name, problem_categories.severity_level, technicians.name as technician_name, technicians.phone as technician_phone, internet_services.type as internet_type, internet_services.provider as internet_provider, internet_services.instansi_lokasi as internet_location, internet_services.service_type as internet_service_type, internet_services.nomor_internet, internet_services.nomor_telpon as internet_phone, internet_services.bandwidth as internet_bandwidth, internet_services.sc_number as internet_sc, internet_services.sid as internet_sid, internet_services.sales_order as internet_sales_order, internet_services.status as internet_status, internet_services.notes as internet_notes')
            ->join('opds', 'opds.id = complaints.opd_id', 'left')
            ->join('problem_categories', 'problem_categories.id = complaints.problem_category_id', 'left')
            ->join('technicians', 'technicians.id = complaints.technician_id', 'left')
            ->join('internet_services', 'internet_services.id = complaints.internet_service_id', 'left')
            ->where('complaints.deleted_at IS NULL', null, false);

        if ($id !== null) {
            return $builder->where('complaints.id', $id)->get()->getRowArray();
        }

        if (!empty($filters['status'])) {
            if (is_array($filters['status'])) {
                $builder->whereIn('complaints.status', $filters['status']);
            } else {
                $builder->where('complaints.status', $filters['status']);
            }
        }

        if (!empty($filters['opd_id'])) {
            $builder->where('complaints.opd_id', $filters['opd_id']);
        }

        if (!empty($filters['technician_id'])) {
            $builder->where('complaints.technician_id', $filters['technician_id']);
        }

        if (!empty($filters['problem_category_id'])) {
            $builder->where('complaints.problem_category_id', $filters['problem_category_id']);
        }

        if (!empty($filters['provider'])) {
            $builder->where('internet_services.provider', $filters['provider']);
        }

        if (!empty($filters['search'])) {
            $term = $filters['search'];
            $builder->groupStart()
                ->like('complaints.ticket_number', $term)
                ->orLike('complaints.reporter_name', $term)
                ->orLike('complaints.reporter_phone', $term)
                ->orLike('complaints.location', $term)
                ->orLike('opds.name', $term)
            ->groupEnd();
        }

        if (!empty($filters['start_date'])) {
            $builder->where('complaints.created_at >=', $filters['start_date'] . ' 00:00:00');
        }

        if (!empty($filters['end_date'])) {
            $builder->where('complaints.created_at <=', $filters['end_date'] . ' 23:59:59');
        }

        $builder->orderBy('complaints.id', 'DESC');

        if ($limit > 0) {
            $builder->limit($limit, $offset);
        }

        return $builder->get()->getResultArray();
    }

    /**
     * Find complaint by tracking token
     */
    public function findByToken(string $token): ?array
    {
        return $this->db->table($this->table)
            ->select('complaints.*, opds.name as opd_name, opds.code as opd_code, opds.address as opd_address, problem_categories.name as category_name, problem_categories.severity_level, technicians.name as technician_name, technicians.phone as technician_phone, internet_services.type as internet_type, internet_services.provider as internet_provider, internet_services.instansi_lokasi as internet_location, internet_services.service_type as internet_service_type, internet_services.nomor_internet, internet_services.nomor_telpon as internet_phone, internet_services.bandwidth as internet_bandwidth, internet_services.sc_number as internet_sc, internet_services.sid as internet_sid, internet_services.sales_order as internet_sales_order, internet_services.status as internet_status, internet_services.notes as internet_notes')
            ->join('opds', 'opds.id = complaints.opd_id', 'left')
            ->join('problem_categories', 'problem_categories.id = complaints.problem_category_id', 'left')
            ->join('technicians', 'technicians.id = complaints.technician_id', 'left')
            ->join('internet_services', 'internet_services.id = complaints.internet_service_id', 'left')
            ->where('complaints.tracking_token', $token)
            ->where('complaints.deleted_at IS NULL', null, false)
            ->get()
            ->getRowArray();
    }

    /**
     * Find complaint by ticket and phone
     */
    public function findByTicketAndPhone(string $ticket, string $phone): ?array
    {
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        $localPhone = str_starts_with($cleanPhone, '62') ? ('0' . substr($cleanPhone, 2)) : $cleanPhone;
        $intlPhone  = str_starts_with($cleanPhone, '0') ? ('62' . substr($cleanPhone, 1)) : $cleanPhone;

        return $this->db->table($this->table)
            ->select('complaints.*, opds.name as opd_name, opds.code as opd_code, opds.address as opd_address, problem_categories.name as category_name, problem_categories.severity_level, technicians.name as technician_name, technicians.phone as technician_phone, internet_services.type as internet_type, internet_services.provider as internet_provider, internet_services.instansi_lokasi as internet_location, internet_services.service_type as internet_service_type, internet_services.nomor_internet, internet_services.nomor_telpon as internet_phone, internet_services.bandwidth as internet_bandwidth, internet_services.sc_number as internet_sc, internet_services.sid as internet_sid, internet_services.sales_order as internet_sales_order, internet_services.status as internet_status, internet_services.notes as internet_notes')
            ->join('opds', 'opds.id = complaints.opd_id', 'left')
            ->join('problem_categories', 'problem_categories.id = complaints.problem_category_id', 'left')
            ->join('technicians', 'technicians.id = complaints.technician_id', 'left')
            ->join('internet_services', 'internet_services.id = complaints.internet_service_id', 'left')
            ->where('complaints.ticket_number', strtoupper(trim($ticket)))
            ->groupStart()
                ->where('complaints.reporter_phone', $cleanPhone)
                ->orWhere('complaints.reporter_phone', $localPhone)
                ->orWhere('complaints.reporter_phone', $intlPhone)
            ->groupEnd()
            ->where('complaints.deleted_at IS NULL', null, false)
            ->get()
            ->getRowArray();
    }
}
