<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Users extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index(): string
    {
        $users = $this->userModel->orderBy('id', 'ASC')->findAll();

        return view('admin/users/index', [
            'title'      => 'Kelola Pengguna Sistem - SILANI POLMAN',
            'activeMenu' => 'users',
            'users'      => $users,
        ]);
    }

    public function save()
    {
        $id = $this->request->getPost('id');

        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'username' => 'required|min_length[3]|max_length[50]',
            'email'    => 'required|valid_email',
            'role'     => 'required|in_list[superadmin,admin,operator,technician]',
        ];

        if (!$id) {
            $rules['password'] = 'required|min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'     => trim($this->request->getPost('name')),
            'username' => trim($this->request->getPost('username')),
            'email'    => trim($this->request->getPost('email')),
            'phone'    => trim($this->request->getPost('phone') ?? '') ?: null,
            'role'     => $this->request->getPost('role'),
            'status'   => $this->request->getPost('status') ?: 'active',
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password_hash'] = password_hash($password, PASSWORD_BCRYPT);
        }

        if ($id) {
            $this->userModel->update($id, $data);
            $msg = 'Pengguna berhasil diperbarui.';
        } else {
            $this->userModel->insert($data);
            $msg = 'Pengguna baru berhasil ditambahkan.';
        }

        return redirect()->to(site_url('admin/users'))->with('success', $msg);
    }

    public function delete(int $id)
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang login.');
        }

        $this->userModel->delete($id);
        return redirect()->to(site_url('admin/users'))->with('success', 'Pengguna berhasil dihapus.');
    }
}
