<?php

namespace App\Models;

use CodeIgniter\Model;

class ComplaintPhotoModel extends Model
{
    protected $table            = 'complaint_photos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'complaint_id',
        'type',
        'file_path',
        'file_name',
        'file_size',
        'caption',
        'created_at',
    ];

    protected $useTimestamps = false;

    public function getByComplaint(int $complaintId, ?string $type = null): array
    {
        $builder = $this->where('complaint_id', $complaintId);
        if ($type !== null) {
            $builder->where('type', $type);
        }
        return $builder->orderBy('id', 'ASC')->findAll();
    }
}
