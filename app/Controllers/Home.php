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
            'title'         => 'SILANI POLMAN - Sistem Layanan Aduan Internet OPD Kab. Polewali Mandar',
            'opds'          => $opdModel->getActiveForComplaint(),
            'categories'    => $catModel->getActive(),
            'captcha'       => $captcha['question'],
            'captcha_token' => $captcha['token'],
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
            'title'         => 'Formulir Aduan Gangguan Internet OPD - SILANI POLMAN',
            'opds'          => $opdModel->getActiveForComplaint(),
            'categories'    => $catModel->getActive(),
            'captcha'       => $captcha['question'],
            'captcha_token' => $captcha['token'],
            'shareUrl'      => site_url('lapor'),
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
            'description'         => 'required|min_length[3]',
            'incident_date'       => 'permit_empty',
            'incident_time'       => 'permit_empty',
            'captcha_answer'      => 'required',
        ];

        $messages = [
            'opd_id' => [
                'required'           => 'Silakan pilih Instansi / OPD Anda.',
                'is_natural_no_zero' => 'Instansi / OPD yang dipilih tidak valid.',
            ],
            'reporter_name' => [
                'required'   => 'Nama lengkap pelapor wajib diisi.',
                'min_length' => 'Nama pelapor minimal 3 karakter.',
            ],
            'reporter_phone' => [
                'required'   => 'Nomor HP / WhatsApp wajib diisi.',
                'min_length' => 'Nomor HP minimal 8 digit.',
            ],
            'problem_category_id' => [
                'required'           => 'Silakan pilih Jenis Gangguan.',
                'is_natural_no_zero' => 'Jenis gangguan tidak valid.',
            ],
            'location' => [
                'required'   => 'Lokasi / Ruangan wajib diisi.',
                'min_length' => 'Lokasi minimal 3 karakter.',
            ],
            'description' => [
                'required'   => 'Deskripsi kendala wajib diisi.',
                'min_length' => 'Deskripsi kendala minimal 3 karakter.',
            ],
            'captcha_answer' => [
                'required' => 'Jawaban verifikasi keamanan (captcha) wajib diisi.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Verify dynamic math captcha (supports session and stateless HMAC token)
        $userCaptcha  = $this->request->getPost('captcha_answer');
        $captchaToken = $this->request->getPost('captcha_token');
        if (!CaptchaHelper::verify($userCaptcha, $captchaToken)) {
            return redirect()->back()->withInput()->with('error', 'Jawaban verifikasi keamanan tidak sesuai. Silakan hitung ulang hasil penjumlahan.');
        }

        $complaintModel = new ComplaintModel();
        $photoModel     = new ComplaintPhotoModel();
        $historyModel   = new ComplaintHistoryModel();

        $ticketNumber = ComplaintModel::generateTicketNumber();
        $trackingToken = ComplaintModel::generateTrackingToken();

        $incDate = trim((string) $this->request->getPost('incident_date'));
        if (empty($incDate) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $incDate)) {
            $incDate = date('Y-m-d');
        }

        $incTime = trim((string) $this->request->getPost('incident_time'));
        if (empty($incTime)) {
            $incTime = date('H:i:s');
        } elseif (strlen($incTime) === 5) {
            $incTime .= ':00';
        }

        $incidentAt = $incDate . ' ' . $incTime;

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

        // Handle up to 3 photo uploads safely
        try {
            $uploadDir = rtrim(FCPATH, '/\\') . '/uploads/complaints';
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0777, true);
            }
            // Fallback if public folder is in ROOTPATH/public
            if (!is_dir($uploadDir) && is_dir(ROOTPATH . 'public')) {
                $uploadDir = ROOTPATH . 'public/uploads/complaints';
                if (!is_dir($uploadDir)) {
                    @mkdir($uploadDir, 0777, true);
                }
            }
            @chmod($uploadDir, 0777);

            $photoFiles = $this->request->getFileMultiple('photos');
            if (empty($photoFiles)) {
                $allFiles = $this->request->getFiles();
                $photoFiles = $allFiles['photos'] ?? [];
            }
            if ($photoFiles instanceof \CodeIgniter\HTTP\Files\UploadedFile) {
                $photoFiles = [$photoFiles];
            }

            $photoCount = 0;
            if (!empty($photoFiles) && is_array($photoFiles)) {
                foreach ($photoFiles as $file) {
                    if ($file instanceof \CodeIgniter\HTTP\Files\UploadedFile && $file->isValid() && !$file->hasMoved()) {
                        if ($photoCount >= 3) break; // Maximum 3 photos allowed

                        $mime       = strtolower((string) $file->getMimeType());
                        $clientMime = strtolower((string) $file->getClientMimeType());
                        $ext        = strtolower((string) ($file->guessExtension() ?: $file->getClientExtension()));

                        // Broad acceptance for all standard mobile & desktop photo formats
                        $isImage = str_starts_with($mime, 'image/') 
                            || str_starts_with($clientMime, 'image/') 
                            || in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'heic', 'heif', 'bmp']);

                        if ($isImage) {
                            $safeExt = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'heic']) ? $ext : 'jpg';
                            $newName = 'REP_' . $ticketNumber . '_' . uniqid() . '.' . $safeExt;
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
                    } elseif ($file instanceof \CodeIgniter\HTTP\Files\UploadedFile && $file->getError() > 0 && $file->getError() !== UPLOAD_ERR_NO_FILE) {
                        log_message('warning', "Photo upload warning for complaint #{$complaintId}: error code " . $file->getError() . " - " . $file->getErrorString());
                    }
                }
            }
        } catch (\Throwable $e) {
            log_message('error', "Photo upload error for complaint #{$complaintId}: " . $e->getMessage());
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
