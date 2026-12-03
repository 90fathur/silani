<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\InternetServiceModel;
use App\Models\OpdModel;
use App\Models\ComplaintModel;

class InternetServices extends BaseController
{
    protected InternetServiceModel $serviceModel;
    protected OpdModel $opdModel;

    public function __construct()
    {
        $this->serviceModel = new InternetServiceModel();
        $this->opdModel     = new OpdModel();
    }

    /**
     * Display Internet Services separated by tabs (WMS, HSI, ISP Lain / All)
     */
    public function index(): string
    {
        $currentTab = strtolower($this->request->getGet('tab') ?? 'wms');
        if (!in_array($currentTab, ['wms', 'hsi', 'other', 'all'])) {
            $currentTab = 'wms';
        }

        $keyword  = trim($this->request->getGet('q') ?? '');
        $opdId    = (int) ($this->request->getGet('opd_id') ?? 0);
        $provider = trim($this->request->getGet('provider') ?? '');

        $filterType = match ($currentTab) {
            'wms'   => 'WMS',
            'hsi'   => 'HSI',
            'other' => 'OTHER',
            default => null,
        };

        $services  = $this->serviceModel->getWithOpd($filterType, $keyword ?: null, $opdId ?: null, 0, 0, $provider ?: null);
        $opds      = $this->opdModel->orderBy('name', 'ASC')->findAll();
        $stats     = $this->serviceModel->getStats();
        $providers = $this->serviceModel->getProviders();

        return view('admin/internet_services/index', [
            'title'            => 'Data Jaringan Internet Multi-ISP - SILANI POLMAN',
            'activeMenu'       => 'internet_services',
            'currentTab'       => $currentTab,
            'services'         => $services,
            'opds'             => $opds,
            'stats'            => $stats,
            'providers'        => $providers,
            'keyword'          => $keyword,
            'selectedOpd'      => $opdId,
            'selectedProvider' => $provider,
        ]);
    }

    /**
     * Add or edit an Internet Service line
     */
    public function save()
    {
        $id = $this->request->getPost('id');
        $rules = [
            'type'            => 'required|max_length[50]',
            'provider'        => 'permit_empty|max_length[100]',
            'instansi_lokasi' => 'required|min_length[3]|max_length[255]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $type     = strtoupper(trim($this->request->getPost('type')));
        $provider = trim($this->request->getPost('provider') ?? '') ?: 'Telkom';
        $defaultServiceType = match ($type) {
            'HSI'   => 'INDIHOME 2P',
            'WMS'   => 'Renewal Agreement',
            default => $type,
        };
        $defaultStatus = match ($type) {
            'HSI'   => 'COMPLETED',
            'WMS'   => 'BILL COMP',
            default => 'ACTIVE',
        };

        $data = [
            'type'            => $type,
            'provider'        => $provider,
            'opd_id'          => $this->request->getPost('opd_id') ? (int) $this->request->getPost('opd_id') : null,
            'instansi_lokasi' => trim($this->request->getPost('instansi_lokasi')),
            'service_type'    => trim($this->request->getPost('service_type') ?? '') ?: $defaultServiceType,
            'nomor_internet'  => trim($this->request->getPost('nomor_internet') ?? '') ?: null,
            'nomor_telpon'    => trim($this->request->getPost('nomor_telpon') ?? '') ?: null,
            'bandwidth'       => trim($this->request->getPost('bandwidth') ?? '') ?: '20 Mbps',
            'sc_number'       => trim($this->request->getPost('sc_number') ?? '') ?: null,
            'sid'             => trim($this->request->getPost('sid') ?? '') ?: null,
            'sales_order'     => trim($this->request->getPost('sales_order') ?? '') ?: null,
            'status'          => trim($this->request->getPost('status') ?? '') ?: $defaultStatus,
            'notes'           => trim($this->request->getPost('notes') ?? '') ?: null,
        ];

        if ($id) {
            $this->serviceModel->update($id, $data);
            $msg = 'Data titik layanan internet berhasil diperbarui.';
        } else {
            $this->serviceModel->insert($data);
            $msg = 'Titik layanan internet baru berhasil ditambahkan.';
        }

        $tab = in_array(strtolower($type), ['wms', 'hsi']) ? strtolower($type) : 'other';
        return redirect()->to(base_url("admin/internet-services?tab={$tab}"))->with('success', $msg);
    }

    /**
     * Delete an internet service record
     */
    public function delete($id)
    {
        $service = $this->serviceModel->find($id);
        if ($service) {
            $type = strtolower($service['type']);
            $tab  = in_array($type, ['wms', 'hsi']) ? $type : 'other';
            $this->serviceModel->delete($id);
            return redirect()->to(base_url("admin/internet-services?tab={$tab}"))->with('success', 'Titik layanan internet berhasil dihapus.');
        }

        return redirect()->to(base_url('admin/internet-services'))->with('error', 'Data tidak ditemukan.');
    }

    /**
     * AJAX search endpoint for modal matching in complaint detail
     */
    public function ajaxSearch()
    {
        $q     = trim($this->request->getGet('q') ?? '');
        $opdId = (int) ($this->request->getGet('opd_id') ?? 0);

        $results = $this->serviceModel->getSuggestedForComplaint($opdId, $q ?: null);

        return $this->response->setJSON([
            'status'  => 'success',
            'count'   => count($results),
            'results' => $results,
        ]);
    }

    /**
     * Link an internet service to a complaint
     */
    public function linkComplaint()
    {
        $complaintId = (int) $this->request->getPost('complaint_id');
        $serviceId   = (int) $this->request->getPost('internet_service_id');

        if (!$complaintId || !$serviceId) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Parameter tidak lengkap.',
            ]);
        }

        $complaintModel = new ComplaintModel();
        $complaint = $complaintModel->find($complaintId);
        if (!$complaint) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Tiket aduan tidak ditemukan.',
            ]);
        }

        $service = $this->serviceModel->find($serviceId);
        if (!$service) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Data layanan internet tidak ditemukan.',
            ]);
        }

        $updateFields = [
            'internet_service_id' => $serviceId,
        ];

        // Jika status masih BARU, otomatis ubah status menjadi DIVERIFIKASI
        $isNewlyVerified = false;
        if ($complaint['status'] === 'BARU') {
            $updateFields['status']      = 'DIVERIFIKASI';
            $updateFields['verified_at']  = date('Y-m-d H:i:s');
            $isNewlyVerified = true;
        }

        $complaintModel->update($complaintId, $updateFields);

        // Siarkan ke Grup WhatsApp Teknisi karena nomor internet sudah ditautkan & tiket sudah diverifikasi!
        try {
            $notifier = new \App\Libraries\WhatsApp\WhatsAppNotificationService();
            $notifier->sendNewComplaintToGroupNotification($complaintId);

            // Jika baru diverifikasi, kirim juga notifikasi diverifikasi ke pelapor
            if ($isNewlyVerified) {
                $notifier->sendVerifiedNotification($complaintId);
            }
        } catch (\Throwable $e) {
            log_message('error', "Auto-broadcast to group after linking internet service failed: " . $e->getMessage());
        }

        $msg = 'Berhasil mencocokkan data internet! Tiket telah diverifikasi dan disiarkan ke Grup WhatsApp Teknisi.';

        if (!$this->request->isAJAX()) {
            return redirect()->back()->with('success', $msg);
        }

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => $msg,
            'service' => $service,
        ]);
    }

    /**
     * Unlink internet service from a complaint
     */
    public function unlinkComplaint($complaintId)
    {
        $complaintModel = new ComplaintModel();
        $complaint = $complaintModel->find($complaintId);
        if ($complaint) {
            $complaintModel->update($complaintId, [
                'internet_service_id' => null,
            ]);
            return redirect()->back()->with('success', 'Tautan data internet berhasil dilepas.');
        }

        return redirect()->back()->with('error', 'Tiket aduan tidak ditemukan.');
    }
}
