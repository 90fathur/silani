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

    /**
     * Export Complaints Report to Excel-compatible CSV format
     */
    public function exportExcel()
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

        $filename = 'rekap_aduan_silani_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'w');

        // Output UTF-8 BOM so Excel opens special characters correctly
        fputs($output, "\xEF\xBB\xBF");

        // Headers
        fputcsv($output, [
            'No',
            'No. Tiket',
            'Tgl Masuk',
            'Tgl Selesai',
            'Instansi / OPD',
            'Lokasi / Ruang',
            'Tipe Jaringan',
            'SID / No. Internet',
            'Bandwidth',
            'Nama Pelapor',
            'No. Telpon / WA',
            'Jabatan Pelapor',
            'Kategori Gangguan',
            'Deskripsi Gangguan',
            'Teknisi Bertugas',
            'Status',
            'Tindakan Penanganan',
            'Catatan Admin',
        ]);

        foreach ($complaints as $idx => $c) {
            $circuitId = '-';
            if (!empty($c['internet_type'])) {
                if ($c['internet_type'] === 'WMS') {
                    $circuitId = $c['internet_sid'] ? 'SID: ' . $c['internet_sid'] : '-';
                } else {
                    $circuitId = $c['nomor_internet'] ? 'No. Int: ' . $c['nomor_internet'] : '-';
                }
            }

            fputcsv($output, [
                $idx + 1,
                $c['ticket_number'],
                $c['created_at'],
                $c['resolved_at'] ?: '-',
                $c['opd_name'] ?? '-',
                $c['location'] ?? '-',
                $c['internet_type'] ?? '-',
                $circuitId,
                $c['internet_bandwidth'] ?? '-',
                $c['reporter_name'] ?? '-',
                $c['reporter_phone'] ?? '-',
                $c['reporter_position'] ?? '-',
                $c['category_name'] ?? '-',
                $c['description'] ?? '-',
                $c['technician_name'] ?? '-',
                $c['status'] ?? '-',
                $c['action_taken'] ?? '-',
                $c['admin_notes'] ?? '-',
            ]);
        }

        fclose($output);
        exit;
    }
}
