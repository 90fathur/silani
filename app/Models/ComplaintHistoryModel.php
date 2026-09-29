<?php

namespace App\Models;

use CodeIgniter\Model;

class ComplaintHistoryModel extends Model
{
    protected $table            = 'complaint_histories';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'complaint_id',
        'status_from',
        'status_to',
        'actor_name',
        'actor_role',
        'notes',
        'created_at',
    ];

    protected $useTimestamps = false;

    /**
     * Record a new event in the timeline
     */
    public function log(int $complaintId, ?string $from, string $to, string $actorName, string $actorRole, ?string $notes = null): int
    {
        return $this->insert([
            'complaint_id' => $complaintId,
            'status_from'  => $from,
            'status_to'    => $to,
            'actor_name'   => $actorName,
            'actor_role'   => $actorRole,
            'notes'        => $notes,
            'created_at'   => date('Y-m-d H:i:s'),
        ]);
    }

    public function getByComplaint(int $complaintId): array
    {
        return $this->where('complaint_id', $complaintId)
            ->orderBy('id', 'ASC')
            ->findAll();
    }
}
