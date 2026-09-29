<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TechnicianModel;
use App\Models\UserModel;

class Technicians extends BaseController
{
    protected TechnicianModel $techModel;

    public function __construct()
    {
        $this->techModel = new TechnicianModel();
    }

    public function index(): string
    {
        $technicians = $this->techModel->orderBy('name', 'ASC')->findAll();
        $userModel = new UserModel();
        $users = $userModel->where('role', 'technician')->findAll();

        return view('admin/technicians/index', [
            'title'       => 'Kelola Teknisi Jaringan - SILANI POLMAN',
            'activeMenu'  => 'technicians',
            'technicians' => $technicians,
            'users'       => $users,
        ]);
    }

    public function save()
    {
        $id = $this->request->getPost('id');
        $rules = [
            'name'  => 'required|min_length[3]|max_length[100]',
            'phone' => 'required|min_length[8]|max_length[25]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'           => trim($this->request->getPost('name')),
            'phone'          => trim($this->request->getPost('phone')),
            'email'          => trim($this->request->getPost('email') ?? '') ?: null,
            'specialization' => trim($this->request->getPost('specialization') ?? '') ?: null,
            'status'         => $this->request->getPost('status') ?: 'available',
            'is_active'      => $this->request->getPost('is_active') ? 1 : 0,
            'user_id'        => $this->request->getPost('user_id') ? (int) $this->request->getPost('user_id') : null,
        ];

        if ($id) {
            $this->techModel->update($id, $data);
            $msg = 'Data teknisi berhasil diperbarui.';
        } else {
            $this->techModel->insert($data);
            $msg = 'Teknisi baru berhasil ditambahkan.';
        }

        return redirect()->to(site_url('admin/technicians'))->with('success', $msg);
    }

    public function delete(int $id)
    {
        $this->techModel->delete($id);
        return redirect()->to(site_url('admin/technicians'))->with('success', 'Data teknisi berhasil dihapus.');
    }
}
