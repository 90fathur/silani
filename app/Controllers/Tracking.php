<?php

namespace App\Controllers;

use App\Libraries\WhatsApp\WhatsAppNotificationService;
use App\Models\ComplaintHistoryModel;
use App\Models\ComplaintModel;
use App\Models\ComplaintPhotoModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Tracking extends BaseController
{
    /**
     * Show tracking search page
     */
    public function index(): string
    {
        return view('public/tracking_search', [
            'title' => 'Lacak Status Tiket Aduan - SILANI POLMAN',
        ]);
    }

    /**
     * Search by ticket number and phone number
     */
    public function search()
    {
        $rules = [
            'ticket_number' => 'required',
            'phone'         => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $ticket = trim($this->request->getPost('ticket_number'));
        $phone  = trim($this->request->getPost('phone'));

        $complaintModel = new ComplaintModel();
        $complaint = $complaintModel->findByTicketAndPhone($ticket, $phone);

        if (!$complaint) {
            return redirect()->back()->withInput()->with('error', "Aduan dengan tiket '{$ticket}' dan nomor WhatsApp tersebut tidak ditemukan. Mohon pastikan data yang dimasukkan benar.");
        }

        return redirect()->to(site_url('tracking/' . $complaint['tracking_token']));
    }

    /**
     * View tracking detail page with secure token
     */
    public function detail(string $token)
    {
        $complaintModel = new ComplaintModel();
        $complaint = $complaintModel->findByToken($token);

        if (!$complaint) {
            return redirect()->to(site_url('tracking'))->with('error', 'Tiket aduan tidak ditemukan atau tautan pelacakan tidak valid. Silakan masukkan nomor tiket & nomor WhatsApp Anda pada form pencarian di bawah.');
        }

        $photoModel   = new ComplaintPhotoModel();
        $historyModel = new ComplaintHistoryModel();

        $reporterPhotos   = $photoModel->getByComplaint((int) $complaint['id'], 'reporter');
        $resolutionPhotos = $photoModel->getByComplaint((int) $complaint['id'], 'resolution');
        $histories        = $historyModel->getByComplaint((int) $complaint['id']);

        $data = [
            'title'            => 'Status Tiket ' . $complaint['ticket_number'] . ' - SILANI POLMAN',
            'complaint'        => $complaint,
            'reporterPhotos'   => $reporterPhotos,
            'resolutionPhotos' => $resolutionPhotos,
            'histories'        => $histories,
        ];

        return view('public/tracking_detail', $data);
    }

    /**
     * Handle reporter confirmation when status is SELESAI
     */
    public function confirm(string $token)
    {
        $complaintModel = new ComplaintModel();
        $complaint = $complaintModel->findByToken($token);

        if (!$complaint) {
            return redirect()->to(site_url('tracking'))->with('error', 'Tiket aduan tidak ditemukan.');
        }

        if ($complaint['status'] !== 'SELESAI') {
            return redirect()->back()->with('error', 'Konfirmasi hanya dapat dilakukan saat status aduan sudah SELESAI.');
        }

        $action = $this->request->getPost('action'); // 'confirm_solved' or 'reopen'
        $historyModel = new ComplaintHistoryModel();
        $now = date('Y-m-d H:i:s');

        if ($action === 'confirm_solved') {
            $complaintModel->update($complaint['id'], [
                'reporter_confirmed'    => 1,
                'reporter_confirmed_at' => $now,
            ]);

            $historyModel->log(
                (int) $complaint['id'],
                'SELESAI',
                'SELESAI',
                $complaint['reporter_name'],
                'Pelapor',
                'Pelapor mengonfirmasi gangguan telah selesai dan jaringan kembali normal.'
            );

            return redirect()->back()->with('success', 'Terima kasih atas konfirmasi Anda. Kami senang jaringan internet di kantor Anda telah kembali normal.');
        }

        if ($action === 'reopen') {
            $reason = trim($this->request->getPost('reopen_reason') ?? '');
            if (empty($reason)) {
                return redirect()->back()->with('error', 'Harap isi keterangan kendala yang masih terjadi.');
            }

            $complaintModel->update($complaint['id'], [
                'status'             => 'REOPENED',
                'reopen_reason'      => $reason,
                'reporter_confirmed' => 0,
            ]);

            $historyModel->log(
                (int) $complaint['id'],
                'SELESAI',
                'REOPENED',
                $complaint['reporter_name'],
                'Pelapor',
                'Pelapor membuka kembali aduan. Keterangan: ' . $reason
            );

            // Send notification to Admin & Technician
            try {
                $notifier = new WhatsAppNotificationService();
                $notifier->sendReopenedNotification((int) $complaint['id'], $reason);
            } catch (\Throwable $e) {
                log_message('error', 'Reopen notification error: ' . $e->getMessage());
            }

            return redirect()->back()->with('warning', 'Laporan aduan Anda telah dibuka kembali (REOPENED). Tim teknis Diskominfo SP telah diberitahu untuk pemeriksaan ulang.');
        }

        return redirect()->back();
    }
}
