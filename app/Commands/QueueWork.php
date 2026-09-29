<?php

namespace App\Commands;

use App\Jobs\SendWhatsAppNotificationJob;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class QueueWork extends BaseCommand
{
    protected $group       = 'Queue';
    protected $name        = 'queue:work';
    protected $description = 'Process pending WhatsApp notification messages from queue';
    protected $usage       = 'queue:work [options]';
    protected $arguments   = [];
    protected $options     = [
        '--limit' => 'Maximum messages to process per batch (default: 20)',
    ];

    public function run(array $params)
    {
        $limit = (int) ($params['limit'] ?? CLI::getOption('limit') ?? 20);
        CLI::write("Running WhatsApp Notification Queue (Limit: {$limit})...", 'yellow');

        $result = SendWhatsAppNotificationJob::processQueue($limit);

        CLI::write("Queue execution finished.", 'green');
        CLI::write("Total Picked: {$result['total']}");
        CLI::write("Sent: {$result['success']}", 'green');
        CLI::write("Retrying (Pending): {$result['retrying']}", 'yellow');
        CLI::write("Failed: {$result['failed']}", 'red');
    }
}
