<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ComplaintModel;
use App\Models\OpdModel;
use App\Models\ProblemCategoryModel;

class Reports extends BaseController
{
    public function index(): string
    {
        $complaintModel = new ComplaintModel();
        $opdModel       = new OpdModel();
        $catModel       = new ProblemCategoryModel();

        $startDate = $this->request->getGet('start_date') ?: date('Y-m-01');
        $endDate   = $this->request->getGet('end_date') ?: date('Y-m-d');
        $opdId     = $this->request->getGet('opd_id');
        $catId     = $this->request->getGet('problem_category_id');
        $status    = $this->request->getGet('status');

        $filters = array_filter([
            'start_date'          => $startDate,
            'end_date'            => $endDate,
            'opd_id'              => $opdId,
            'problem_category_id' => $catId,
            'status'              => $status,
        ]);

        $complaints = $complaintModel->getWithRelations(null, $filters);

        // Stats summary
        $total    = count($complaints);
        $resolved = 0;
        $process  = 0;
        $rejected = 0;
        foreach ($complaints as $c) {
            if ($c['status'] === 'SELESAI') $resolved++;
            elseif ($c['status'] === 'DITOLAK') $rejected++;
            else $process++;
        }

        $data = [
            'title'       => 'Laporan Rekapitulasi Aduan Internet - SILANI POLMAN',
            'activeMenu'  => 'reports',
            'complaints'  => $complaints,
            'filters'     => [
                'start_date'          => $startDate,
                'end_date'            => $endDate,
                'opd_id'              => $opdId,
                'problem_category_id' => $catId,
                'status'              => $status,
            ],
            'stats'       => [
                'total'    => $total,
                'resolved' => $resolved,
                'process'  => $process,
                'rejected' => $rejected,
            ],
            'opds'        => $opdModel->getActive(),
            'categories'  => $catModel->getActive(),
        ];

        return view('admin/reports/index', $data);
    }

    /**
     * Printable Official Report view with Kop Surat and Signature
     */
    public function printView(): string
    {
        $complaintModel = new ComplaintModel();
        $opdModel       = new OpdModel();
        $catModel       = new ProblemCategoryModel();

        $startDate = $this->request->getGet('start_date') ?: date('Y-m-01');
        $endDate   = $this->request->getGet('end_date') ?: date('Y-m-d');
        $opdId     = $this->request->getGet('opd_id');
        $catId     = $this->request->getGet('problem_category_id');
        $status    = $this->request->getGet('status');

        $filters = array_filter([
            'start_date'          => $startDate,
            'end_date'            => $endDate,
            'opd_id'              => $opdId,
            'problem_category_id' => $catId,
            'status'              => $status,
        ]);

        $complaints = $complaintModel->getWithRelations(null, $filters);

        $selectedOpd = $opdId ? $opdModel->find($opdId) : null;

        $data = [
            'title'        => 'Cetak Rekap Aduan Internet - SILANI POLMAN',
            'complaints'   => $complaints,
            'startDate'    => $startDate,
            'endDate'      => $endDate,
            'selectedOpd'  => $selectedOpd,
            'statusFilter' => $status,
        ];

        return view('admin/reports/print', $data);
    }
}
