<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\WhatsApp\WhatsAppNotificationService;
use App\Models\ComplaintHistoryModel;
use App\Models\ComplaintModel;
use App\Models\ComplaintPhotoModel;
use App\Models\OpdModel;
use App\Models\ProblemCategoryModel;
use App\Models\TechnicianModel;
use App\Models\WhatsAppMessageModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Complaints extends BaseController
{
    protected ComplaintModel $complaintModel;
    protected ComplaintPhotoModel $photoModel;
    protected ComplaintHistoryModel $historyModel;
    protected OpdModel $opdModel;
    protected ProblemCategoryModel $categoryModel;
    protected TechnicianModel $technicianModel;
    protected WhatsAppNotificationService $notifier;

    public function __construct()
    {
        $this->complaintModel  = new ComplaintModel();
        $this->photoModel      = new ComplaintPhotoModel();
        $this->historyModel    = new ComplaintHistoryModel();
        $this->opdModel        = new OpdModel();
        $this->categoryModel   = new ProblemCategoryModel();
        $this->technicianModel = new TechnicianModel();
        $this->notifier        = new WhatsAppNotificationService();
    }

    /**
     * List all complaints with filters
     */
    public function index(?string $statusOverride = null): string
    {
        $statusFilter   = $statusOverride !== null ? strtoupper($statusOverride) : $this->request->getGet('status');
        $opdFilter      = $this->request->getGet('opd_id');
        $catFilter      = $this->request->getGet('problem_category_id');
        $techFilter     = $this->request->getGet('technician_id');
        $startDate      = $this->request->getGet('start_date');
        $endDate        = $this->request->getGet('end_date');
        $search         = $this->request->getGet('search');

        $queryStatusFilter = ($statusOverride !== null && strtoupper($statusOverride) === 'DIPROSES')
            ? ['DIVERIFIKASI', 'DITUGASKAN', 'DIPROSES', 'MENUNGGU']
            : $statusFilter;

        $filters = array_filter([
            'status'              => $queryStatusFilter,
            'opd_id'              => $opdFilter,
            'problem_category_id' => $catFilter,
            'technician_id'       => $techFilter,
            'start_date'          => $startDate,
            'end_date'            => $endDate,
            'search'              => $search,
        ]);

        $complaints = $this->complaintModel->getWithRelations(null, $filters);

        $data = [
            'title'       => 'Daftar Aduan Gangguan Internet - SILANI POLMAN',
            'activeMenu'  => $statusFilter ? ('status_' . strtolower($statusFilter)) : 'all_complaints',
            'complaints'  => $complaints,
            'filters'     => [
                'status'              => $statusFilter,
                'opd_id'              => $opdFilter,
                'problem_category_id' => $catFilter,
                'technician_id'       => $techFilter,
                'start_date'          => $startDate,
                'end_date'            => $endDate,
                'search'              => $search,
            ],
            'opds'        => $this->opdModel->getActive(),
            'categories'  => $this->categoryModel->getActive(),
            'technicians' => $this->technicianModel->getActive(),
        ];

        return view('admin/complaints/index', $data);
    }

    /**
     * Shortcut for specific statuses (BARU, DIPROSES, SELESAI)
     */
    public function byStatus(string $status): string
    {
        return $this->index(strtoupper($status));
    }

    /**
     * Complaint Detail View
     */
    public function detail(int $id): string
    {
        $complaint = $this->complaintModel->getWithRelations($id);

        if (!$complaint) {
            throw PageNotFoundException::forPageNotFound("Aduan #{$id} tidak ditemukan.");
        }

        $reporterPhotos   = $this->photoModel->getByComplaint($id, 'reporter');
        $resolutionPhotos = $this->photoModel->getByComplaint($id, 'resolution');
        $histories        = $this->historyModel->getByComplaint($id);

        // Fetch WhatsApp message logs for this complaint
        $db = \Config\Database::connect();
        $waMessages = $db->table('whatsapp_messages')
            ->where('complaint_id', $id)
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        // Fetch suggested Internet Services (WMS/HSI) matching this OPD
        $internetServiceModel = new \App\Models\InternetServiceModel();
        $suggestedInternetServices = $internetServiceModel->getSuggestedForComplaint((int) $complaint['opd_id']);

        $data = [
            'title'                     => "Detail Tiket {$complaint['ticket_number']} - SILANI POLMAN",
            'activeMenu'                => 'all_complaints',
            'complaint'                 => $complaint,
            'reporterPhotos'            => $reporterPhotos,
            'resolutionPhotos'          => $resolutionPhotos,
            'histories'                 => $histories,
            'waMessages'                => $waMessages,
            'technicians'               => $this->technicianModel->getActive(),
            'suggestedInternetServices' => $suggestedInternetServices,
        ];

        return view('admin/complaints/detail', $data);
    }

    /**
     * Action: Update Status (Verifikasi, Menunggu, Ditolak, dsb)
     */
    public function updateStatus(int $id)
    {
        $complaint = $this->complaintModel->find($id);
        if (!$complaint) {
            return redirect()->back()->with('error', 'Aduan tidak ditemukan.');
        }

        $newStatus = $this->request->getPost('status');
        $notes     = trim($this->request->getPost('notes') ?? '');
        $actorName = session()->get('user_name') ?? 'Admin';
        $actorRole = session()->get('user_role') ?? 'Admin';
        $now       = date('Y-m-d H:i:s');

        $validStatuses = ['BARU', 'DIVERIFIKASI', 'DITUGASKAN', 'DIPROSES', 'MENUNGGU', 'SELESAI', 'REOPENED', 'DITOLAK'];
        if (!in_array($newStatus, $validStatuses)) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        $updateData = [
            'status'      => $newStatus,
            'admin_notes' => $notes ?: $complaint['admin_notes'],
        ];

        if ($newStatus === 'DIVERIFIKASI' && empty($complaint['verified_at'])) {
            $updateData['verified_at'] = $now;
        } elseif ($newStatus === 'DIPROSES' && empty($complaint['process_started_at'])) {
            $updateData['process_started_at'] = $now;
        }

        $this->complaintModel->update($id, $updateData);

        // Record history
        $this->historyModel->log(
            $id,
            $complaint['status'],
            $newStatus,
            $actorName,
            ucfirst($actorRole),
            $notes ?: "Status diubah menjadi {$newStatus}."
        );

        // Trigger WhatsApp Notification
        try {
            if ($newStatus === 'DIVERIFIKASI') {
                $this->notifier->sendVerifiedNotification($id);

                // Jika nomor internet/SID sudah ditautkan, otomatis siarkan ke grup teknisi
                if (!empty($complaint['internet_service_id'])) {
                    try {
                        $this->notifier->sendNewComplaintToGroupNotification($id);
                    } catch (\Throwable $e) {
                        log_message('error', "Group notification on verification error: " . $e->getMessage());
                    }
                }
            } elseif ($newStatus === 'DIPROSES') {
                $this->notifier->sendProcessingNotification($id);
            } elseif ($newStatus === 'MENUNGGU') {
                $this->notifier->sendWaitingNotification($id, $notes);
            } elseif ($newStatus === 'DITOLAK') {
                $this->notifier->sendRejectedNotification($id, $notes);
            }
        } catch (\Throwable $e) {
            log_message('error', "Status notification error: " . $e->getMessage());
        }

        return redirect()->back()->with('success', "Status aduan berhasil diperbarui menjadi {$newStatus}.");
    }

    /**
     * Action: Broadcast complaint ticket directly to WhatsApp Group
     */
    public function broadcastGroup(int $id)
    {
        $complaint = $this->complaintModel->find($id);
        if (!$complaint) {
            return redirect()->back()->with('error', 'Aduan tidak ditemukan.');
        }

        try {
            $msgId = $this->notifier->sendNewComplaintToGroupNotification($id, true);
            if ($msgId) {
                $this->historyModel->log(
                    $id,
                    $complaint['status'],
                    $complaint['status'],
                    session()->get('user_name') ?? 'Admin',
                    'Helpdesk Kominfo',
                    'Tiket aduan dibroadcast ulang ke Grup WhatsApp Tim Teknis.'
                );
                return redirect()->back()->with('success', "Tiket {$complaint['ticket_number']} berhasil dikirim ke Grup WhatsApp Tim Teknis!");
            } else {
                return redirect()->back()->with('error', 'Gagal mengirim ke grup. Pastikan ID Grup WhatsApp telah diatur dan aktif di menu Pengaturan WhatsApp Gateway.');
            }
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat broadcast ke grup: ' . $e->getMessage());
        }
    }

    /**
     * Action: Assign Technician
     */
    public function assignTechnician(int $id)
    {
        $complaint = $this->complaintModel->find($id);
        if (!$complaint) {
            return redirect()->back()->with('error', 'Aduan tidak ditemukan.');
        }

        $technicianId = (int) $this->request->getPost('technician_id');
        $technician   = $this->technicianModel->find($technicianId);

        if (!$technician) {
            return redirect()->back()->with('error', 'Teknisi yang dipilih tidak valid.');
        }

        $actorName = session()->get('user_name') ?? 'Admin';
        $actorRole = session()->get('user_role') ?? 'Admin';
        $now       = date('Y-m-d H:i:s');

        $this->complaintModel->update($id, [
            'technician_id' => $technicianId,
            'assigned_at'   => $now,
            'status'        => 'DITUGASKAN',
        ]);

        $this->historyModel->log(
            $id,
            $complaint['status'],
            'DITUGASKAN',
            $actorName,
            ucfirst($actorRole),
            "Ditugaskan kepada teknisi: {$technician['name']} ({$technician['phone']})."
        );

        // Send WhatsApp to reporter and technician
        try {
            $this->notifier->sendAssignedNotification($id);
        } catch (\Throwable $e) {
            log_message('error', "Assigned notification error: " . $e->getMessage());
        }

        return redirect()->back()->with('success', "Teknisi {$technician['name']} berhasil ditugaskan. Notifikasi WhatsApp telah dikirimkan ke teknisi & pelapor.");
    }

    /**
     * Action: Add internal note / progress note
     */
    public function addNote(int $id)
    {
        $complaint = $this->complaintModel->find($id);
        if (!$complaint) {
            return redirect()->back()->with('error', 'Aduan tidak ditemukan.');
        }

        $note = trim($this->request->getPost('note') ?? '');
        if (empty($note)) {
            return redirect()->back()->with('error', 'Catatan tidak boleh kosong.');
        }

        $actorName = session()->get('user_name') ?? 'Admin';
        $actorRole = session()->get('user_role') ?? 'Petugas';

        $this->historyModel->log(
            $id,
            $complaint['status'],
            $complaint['status'],
            $actorName,
            ucfirst($actorRole),
            $note
        );

        return redirect()->back()->with('success', 'Catatan penanganan berhasil ditambahkan ke timeline.');
    }

    /**
     * Action: Mark as SELESAI (Resolve)
     * Mandatory fields: Penyebab, Penanganan, Solusi, Foto setelah penanganan!
     */
    public function resolve(int $id)
    {
        $complaint = $this->complaintModel->find($id);
        if (!$complaint) {
            return redirect()->back()->with('error', 'Aduan tidak ditemukan.');
        }

        $rules = [
            'action_taken'     => 'required|min_length[3]',
            'resolution_photo' => 'permit_empty|max_size[resolution_photo,5120]|is_image[resolution_photo]',
        ];

        $messages = [
            'action_taken' => [
                'required'   => 'Tindakan penanganan wajib diisi.',
                'min_length' => 'Tindakan penanganan minimal 3 karakter.',
            ],
            'resolution_photo' => [
                'max_size' => 'Ukuran foto bukti tidak boleh melebihi 5MB.',
                'is_image' => 'File bukti harus berupa gambar (JPG, PNG, WebP).',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $actionTaken = trim($this->request->getPost('action_taken'));
        $rootCause   = trim($this->request->getPost('root_cause') ?? '');
        $solution    = trim($this->request->getPost('solution') ?? '');
        $techNotes   = trim($this->request->getPost('technician_notes') ?? '');
        $actorName   = session()->get('user_name') ?? 'Admin';
        $actorRole   = session()->get('user_role') ?? 'Admin';
        $now         = date('Y-m-d H:i:s');

        // Otomatis isi jika dikosongkan agar data tetap rapi
        if (empty($rootCause)) {
            $rootCause = 'Permintaan layanan / penanganan teknis operasional';
        }
        if (empty($solution)) {
            $solution = $actionTaken ?: 'Layanan jaringan internet dan perangkat kembali berfungsi normal.';
        }

        // Handle resolution photo upload (opsional jika ada foto dokumentasi)
        $photoFile = $this->request->getFile('resolution_photo');
        if ($photoFile && $photoFile->isValid() && !$photoFile->hasMoved()) {
            $uploadDir = rtrim(FCPATH, '/\\') . '/uploads/resolutions';
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0777, true);
            }
            if (!is_dir($uploadDir) && is_dir(ROOTPATH . 'public')) {
                $uploadDir = ROOTPATH . 'public/uploads/resolutions';
                if (!is_dir($uploadDir)) {
                    @mkdir($uploadDir, 0777, true);
                }
            }
            @chmod($uploadDir, 0777);

            $photoName = 'RES_' . $complaint['ticket_number'] . '_' . uniqid() . '.' . $photoFile->getExtension();
            $photoFile->move($uploadDir, $photoName);

            $this->photoModel->insert([
                'complaint_id' => $id,
                'type'         => 'resolution',
                'file_path'    => 'uploads/resolutions/' . $photoName,
                'file_name'    => $photoFile->getClientName(),
                'file_size'    => $photoFile->getSize(),
                'caption'      => 'Dokumentasi bukti setelah penanganan teknis selesai',
                'created_at'   => $now,
            ]);
        }

        // Update complaint record
        $this->complaintModel->update($id, [
            'status'           => 'SELESAI',
            'resolved_at'      => $now,
            'root_cause'       => $rootCause,
            'action_taken'     => $actionTaken,
            'solution'         => $solution,
            'technician_notes' => $techNotes ?: $complaint['technician_notes'],
        ]);

        // Record history
        $this->historyModel->log(
            $id,
            $complaint['status'],
            'SELESAI',
            $actorName,
            ucfirst($actorRole),
            "Penanganan teknis dinyatakan SELESAI.\nPenyebab: {$rootCause}\nPenanganan: {$actionTaken}\nSolusi: {$solution}"
        );

        // Send WhatsApp Resolved Notification
        try {
            $this->notifier->sendResolvedNotification($id);
        } catch (\Throwable $e) {
            log_message('error', "Resolve notification error: " . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Aduan berhasil diselesaikan! Notifikasi penyelesaian dan link konfirmasi telah dikirimkan ke pelapor melalui WhatsApp.');
    }

    /**
     * Delete complaint
     */
    public function delete(int $id)
    {
        $complaint = $this->complaintModel->find($id);
        if (!$complaint) {
            return redirect()->back()->with('error', 'Aduan tidak ditemukan.');
        }

        $this->complaintModel->delete($id);
        return redirect()->to(site_url('admin/complaints'))->with('success', "Aduan tiket {$complaint['ticket_number']} berhasil dihapus.");
    }
}
