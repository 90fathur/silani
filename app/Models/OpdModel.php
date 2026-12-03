<?php

namespace App\Models;

use CodeIgniter\Model;

class OpdModel extends Model
{
    protected $table            = 'opds';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'name',
        'code',
        'contact_person',
        'phone',
        'address',
        'is_active',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getActive(): array
    {
        return $this->where('is_active', 1)->orderBy('name', 'ASC')->findAll();
    }

    /**
     * Get active OPDs that have at least one active internet service.
     * Falls back to getActive() if no OPDs are linked to active services yet.
     */
    public function getActiveForComplaint(): array
    {
        $opds = $this->db->table($this->table)
            ->select('opds.*')
            ->where('opds.is_active', 1)
            ->where(
                "EXISTS (SELECT 1 FROM internet_services s WHERE s.opd_id = opds.id AND s.deleted_at IS NULL AND (s.status IS NULL OR UPPER(s.status) NOT IN ('INACTIVE', 'NONAKTIF', 'TERMINATED', 'DISCONNECTED')))",
                null,
                false
            )
            ->orderBy('opds.name', 'ASC')
            ->get()
            ->getResultArray();

        return !empty($opds) ? $opds : $this->getActive();
    }
}
