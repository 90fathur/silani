<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OpdModel;

class Opd extends BaseController
{
    protected OpdModel $opdModel;

    public function __construct()
    {
        $this->opdModel = new OpdModel();
    }

    public function index(): string
    {
        $opds = $this->opdModel->orderBy('name', 'ASC')->findAll();

        return view('admin/opd/index', [
            'title'      => 'Kelola OPD - SILANI POLMAN',
            'activeMenu' => 'opd',
            'opds'       => $opds,
        ]);
    }

    public function save()
    {
        $id = $this->request->getPost('id');
        $rules = [
            'name' => 'required|min_length[3]|max_length[150]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'           => trim($this->request->getPost('name')),
            'code'           => trim($this->request->getPost('code') ?? '') ?: null,
            'contact_person' => trim($this->request->getPost('contact_person') ?? '') ?: null,
            'phone'          => trim($this->request->getPost('phone') ?? '') ?: null,
            'address'        => trim($this->request->getPost('address') ?? '') ?: null,
            'is_active'      => $this->request->getPost('is_active') ? 1 : 0,
        ];

        if ($id) {
            $this->opdModel->update($id, $data);
            $msg = 'Data OPD berhasil diperbarui.';
        } else {
            $this->opdModel->insert($data);
            $msg = 'OPD baru berhasil ditambahkan.';
        }

        return redirect()->to(site_url('admin/opd'))->with('success', $msg);
    }

    public function delete(int $id)
    {
        $this->opdModel->delete($id);
        return redirect()->to(site_url('admin/opd'))->with('success', 'Data OPD berhasil dihapus.');
    }
}
