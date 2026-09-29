<?php

namespace App\Controllers;

use App\Libraries\CaptchaHelper;
use App\Libraries\WhatsApp\WhatsAppNotificationService;
use App\Models\ComplaintHistoryModel;
use App\Models\ComplaintModel;
use App\Models\ComplaintPhotoModel;
use App\Models\OpdModel;
use App\Models\ProblemCategoryModel;

class Home extends BaseController
{
    public function index(): string
    {
        $opdModel = new OpdModel();
        $catModel = new ProblemCategoryModel();

        $captcha = CaptchaHelper::generateQuestion();

        $data = [
            'title'      => 'SILANI POLMAN - Sistem Layanan Aduan Internet OPD Kab. Polewali Mandar',
            'opds'       => $opdModel->getActive(),
            'categories' => $catModel->getActive(),
            'captcha'    => $captcha['question'],
        ];

        return view('public/home', $data);
    }

    /**
     * Dedicated Standalone Complaint Link: /lapor or /aduan
     * Link khusus yang dibagikan ke OPD untuk langsung mengisi formulir aduan.
     */
    public function lapor(): string
    {
        $opdModel = new OpdModel();
        $catModel = new ProblemCategoryModel();

        $captcha = CaptchaHelper::generateQuestion();

        $data = [
            'title'       => 'Formulir Aduan Gangguan Internet OPD - SILANI POLMAN',
            'opds'        => $opdModel->getActive(),
            'categories'  => $catModel->getActive(),
            'captcha'     => $captcha['question'],
            'shareUrl'    => site_url('lapor'),
        ];

        return view('public/lapor', $data);
    }

    /**
     * Submit complaint form handler
     */
    public function submitComplaint()
    {
        $rules = [
            'opd_id'              => 'required|is_natural_no_zero',
            'reporter_name'       => 'required|min_length[3]|max_length[100]',
            'reporter_phone'      => 'required|min_length[8]|max_length[20]',
            'reporter_position'   => 'permit_empty|max_length[100]',
            'problem_category_id' => 'required|is_natural_no_zero',
            'serial_number'       => 'permit_empty|max_length[100]',
            'location'            => 'required|min_length[3]|max_length[150]',
            'description'         => 'required|min_length[10]',
            'incident_date'       => 'required|valid_date[Y-m-d]',
            'incident_time'       => 'required',
            'captcha_answer'      => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Verify dynamic math captcha
        $userCaptcha = $this->request->getPost('captcha_answer');
        if (!CaptchaHelper::verify($userCaptcha)) {
            return redirect()->back()->withInput()->with('error', 'Jawaban perhitungan captcha tidak sesuai. Silakan hitung ulang.');
        }

        $complaintModel = new ComplaintModel();
        $photoModel     = new ComplaintPhotoModel();
        $historyModel   = new ComplaintHistoryModel();

        $ticketNumber = ComplaintModel::generateTicketNumber();
        $trackingToken = ComplaintModel::generateTrackingToken();

        $incidentAt = $this->request->getPost('incident_date') . ' ' . $this->request->getPost('incident_time') . ':00';

        $complaintData = [
            'ticket_number'        => $ticketNumber,
            'tracking_token'       => $trackingToken,
            'opd_id'               => (int) $this->request->getPost('opd_id'),
            'reporter_name'        => trim($this->request->getPost('reporter_name')),
            'reporter_phone'       => trim($this->request->getPost('reporter_phone')),
            'reporter_position'    => trim($this->request->getPost('reporter_position')) ?: null,
            'problem_category_id'  => (int) $this->request->getPost('problem_category_id'),
            'serial_number'        => trim($this->request->getPost('serial_number')) ?: null,
            'location'             => trim($this->request->getPost('location')),
            'description'          => trim($this->request->getPost('description')),
            'incident_at'          => $incidentAt,
            'status'               => 'BARU',
            'priority'             => 'MEDIUM',
        ];

        $complaintId = $complaintModel->insert($complaintData);

        if (!$complaintId) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan aduan. Silakan coba beberapa saat lagi.');
        }

        // Record Initial Timeline History
        $historyModel->log(
            $complaintId,
            null,
            'BARU',
            $complaintData['reporter_name'],
            'Pelapor',
            'Aduan berhasil dikirimkan melalui portal SILANI POLMAN.'
        );

        // Handle up to 3 photo uploads
        $photos = $this->request->getFiles();
        if (isset($photos['photos'])) {
            $photoCount = 0;
            $uploadDir = ROOTPATH . 'public/uploads/complaints';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            foreach ($photos['photos'] as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    if ($photoCount >= 3) break; // Maximum 3 photos allowed

                    $validTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'];
                    if (in_array($file->getMimeType(), $validTypes)) {
                        $newName = 'REP_' . $ticketNumber . '_' . uniqid() . '.' . $file->getExtension();
                        $file->move($uploadDir, $newName);

                        $photoModel->insert([
                            'complaint_id' => $complaintId,
                            'type'         => 'reporter',
                            'file_path'    => 'uploads/complaints/' . $newName,
                            'file_name'    => $file->getClientName(),
                            'file_size'    => $file->getSize(),
                            'caption'      => 'Foto kendala dilaporkan oleh ' . $complaintData['reporter_name'],
                            'created_at'   => date('Y-m-d H:i:s'),
                        ]);
                        $photoCount++;
                    }
                }
            }
        }

        // Send WhatsApp Notification to Reporter via Queue
        try {
            $notifier = new WhatsAppNotificationService();
            $notifier->sendNewComplaintNotification($complaintId);
        } catch (\Throwable $e) {
            log_message('error', "WhatsApp notification error for complaint #{$complaintId}: " . $e->getMessage());
        }

        session()->setFlashdata('new_submission', [
            'ticket_number' => $ticketNumber,
            'token'         => $trackingToken,
            'reporter_name' => $complaintData['reporter_name'],
        ]);

        return redirect()->to(site_url('tracking/' . $trackingToken));
    }
}
