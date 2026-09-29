<?php

namespace App\Models;

use CodeIgniter\Model;

class WhatsAppMessageModel extends Model
{
    protected $table            = 'whatsapp_messages';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'complaint_id',
        'phone_number',
        'direction',
        'message',
        'provider',
        'provider_message_id',
        'status',
        'retry_count',
        'next_retry_at',
        'sent_at',
        'delivered_at',
        'read_at',
        'failed_at',
        'error_message',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getLogs(array $filters = [], int $limit = 50, int $offset = 0): array
    {
        $builder = $this->select('whatsapp_messages.*, complaints.ticket_number, complaints.reporter_name')
            ->join('complaints', 'complaints.id = whatsapp_messages.complaint_id', 'left');

        if (!empty($filters['status'])) {
            $builder->where('whatsapp_messages.status', $filters['status']);
        }

        if (!empty($filters['direction'])) {
            $builder->where('whatsapp_messages.direction', $filters['direction']);
        }

        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $builder->groupStart()
                ->like('whatsapp_messages.phone_number', $s)
                ->orLike('whatsapp_messages.message', $s)
                ->orLike('complaints.ticket_number', $s)
            ->groupEnd();
        }

        return $builder->orderBy('whatsapp_messages.id', 'DESC')
            ->limit($limit, $offset)
            ->get()
            ->getResultArray();
    }
}
