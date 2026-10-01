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
     * Display Internet Services separated by WMS and HSI tabs
     */
    public function index(): string
    {
        $currentTab = strtolower($this->request->getGet('tab') ?? 'wms');
        if (!in_array($currentTab, ['wms', 'hsi', 'all'])) {
            $currentTab = 'wms';
        }

        $keyword = trim($this->request->getGet('q') ?? '');
        $opdId   = (int) ($this->request->getGet('opd_id') ?? 0);

        $filterType = match ($currentTab) {
            'wms'   => 'WMS',
            'hsi'   => 'HSI',
            default => null,
        };

        $services = $this->serviceModel->getWithOpd($filterType, $keyword ?: null, $opdId ?: null);
        $opds     = $this->opdModel->orderBy('name', 'ASC')->findAll();
        $stats    = $this->serviceModel->getStats();

        return view('admin/internet_services/index', [
            'title'       => 'Data Jaringan Internet (WMS & HSI) - SILANI POLMAN',
            'activeMenu'  => 'internet_services',
            'currentTab'  => $currentTab,
            'services'    => $services,
            'opds'        => $opds,
            'stats'       => $stats,
            'keyword'     => $keyword,
            'selectedOpd' => $opdId,
        ]);
    }

    /**
     * Add or edit an Internet Service line
     */
    public function save()
    {
        $id = $this->request->getPost('id');
        $rules = [
            'type'            => 'required|in_list[HSI,WMS]',
            'instansi_lokasi' => 'required|min_length[3]|max_length[255]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $type = strtoupper($this->request->getPost('type'));
        $data = [
            'type'            => $type,
            'opd_id'          => $this->request->getPost('opd_id') ? (int) $this->request->getPost('opd_id') : null,
            'instansi_lokasi' => trim($this->request->getPost('instansi_lokasi')),
            'service_type'    => trim($this->request->getPost('service_type') ?? '') ?: ($type === 'HSI' ? 'INDIHOME 2P' : 'Renewal Agreement'),
            'nomor_internet'  => trim($this->request->getPost('nomor_internet') ?? '') ?: null,
            'nomor_telpon'    => trim($this->request->getPost('nomor_telpon') ?? '') ?: null,
            'bandwidth'       => trim($this->request->getPost('bandwidth') ?? '') ?: '20 Mbps',
            'sc_number'       => trim($this->request->getPost('sc_number') ?? '') ?: null,
            'sid'             => trim($this->request->getPost('sid') ?? '') ?: null,
            'sales_order'     => trim($this->request->getPost('sales_order') ?? '') ?: null,
            'status'          => trim($this->request->getPost('status') ?? '') ?: ($type === 'HSI' ? 'COMPLETED' : 'BILL COMP'),
            'notes'           => trim($this->request->getPost('notes') ?? '') ?: null,
        ];

        if ($id) {
            $this->serviceModel->update($id, $data);
            $msg = 'Data titik layanan internet berhasil diperbarui.';
        } else {
            $this->serviceModel->insert($data);
            $msg = 'Titik layanan internet baru berhasil ditambahkan.';
        }

        $tab = strtolower($type);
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
            $this->serviceModel->delete($id);
            return redirect()->to(base_url("admin/internet-services?tab={$type}"))->with('success', 'Titik layanan internet berhasil dihapus.');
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

        $complaintModel->update($complaintId, [
            'internet_service_id' => $serviceId,
        ]);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Berhasil mencocokkan data layanan internet dengan tiket aduan!',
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
