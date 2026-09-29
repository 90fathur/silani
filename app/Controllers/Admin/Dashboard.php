<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ComplaintModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $db = \Config\Database::connect();
        $today = date('Y-m-d');

        // Counters
        $totalComplaints = $db->table('complaints')->where('deleted_at IS NULL', null, false)->countAllResults();
        $todayComplaints = $db->table('complaints')->where('deleted_at IS NULL', null, false)->where('DATE(created_at)', $today)->countAllResults();
        $newComplaints   = $db->table('complaints')->where('deleted_at IS NULL', null, false)->where('status', 'BARU')->countAllResults();
        $processComplaints = $db->table('complaints')->where('deleted_at IS NULL', null, false)->whereIn('status', ['DIVERIFIKASI', 'DITUGASKAN', 'DIPROSES', 'MENUNGGU'])->countAllResults();
        $doneComplaints  = $db->table('complaints')->where('deleted_at IS NULL', null, false)->where('status', 'SELESAI')->countAllResults();
        $reopenedComplaints = $db->table('complaints')->where('deleted_at IS NULL', null, false)->where('status', 'REOPENED')->countAllResults();

        // 30 Days chart data
        $chartLabels = [];
        $chartData = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $chartLabels[] = date('d M', strtotime($date));
            $count = $db->table('complaints')
                ->where('deleted_at IS NULL', null, false)
                ->where('DATE(created_at)', $date)
                ->countAllResults();
            $chartData[] = $count;
        }

        // Complaints by OPD (top 7)
        $opdStats = $db->table('complaints')
            ->select('opds.name as opd_name, COUNT(complaints.id) as total')
            ->join('opds', 'opds.id = complaints.opd_id', 'left')
            ->where('complaints.deleted_at IS NULL', null, false)
            ->groupBy('complaints.opd_id')
            ->orderBy('total', 'DESC')
            ->limit(7)
            ->get()
            ->getResultArray();

        // Complaints by Problem Category (top 6)
        $categoryStats = $db->table('complaints')
            ->select('problem_categories.name as cat_name, COUNT(complaints.id) as total')
            ->join('problem_categories', 'problem_categories.id = complaints.problem_category_id', 'left')
            ->where('complaints.deleted_at IS NULL', null, false)
            ->groupBy('complaints.problem_category_id')
            ->orderBy('total', 'DESC')
            ->limit(6)
            ->get()
            ->getResultArray();

        // Recent Complaints (latest 8)
        $complaintModel = new ComplaintModel();
        $recentComplaints = $complaintModel->getWithRelations(null, [], 8, 0);

        // WhatsApp Gateway stats today
        $waSentToday = $db->table('whatsapp_messages')->where('DATE(created_at)', $today)->where('status', 'SENT')->countAllResults();
        $waPending = $db->table('whatsapp_messages')->where('status', 'PENDING')->countAllResults();

        $data = [
            'title'              => 'Dashboard - SILANI POLMAN',
            'activeMenu'         => 'dashboard',
            'totalComplaints'    => $totalComplaints,
            'todayComplaints'    => $todayComplaints,
            'newComplaints'      => $newComplaints,
            'processComplaints'  => $processComplaints,
            'doneComplaints'     => $doneComplaints,
            'reopenedComplaints' => $reopenedComplaints,
            'chartLabels'        => $chartLabels,
            'chartData'          => $chartData,
            'opdStats'           => $opdStats,
            'categoryStats'      => $categoryStats,
            'recentComplaints'   => $recentComplaints,
            'waSentToday'        => $waSentToday,
            'waPending'          => $waPending,
        ];

        return view('admin/dashboard/index', $data);
    }
}
