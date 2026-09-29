<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to(site_url('admin/dashboard'));
        }

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'login'    => 'required',
                'password' => 'required',
            ];

            if (!$this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $login    = trim($this->request->getPost('login'));
            $password = $this->request->getPost('password');

            $userModel = new UserModel();
            $user = $userModel->findByUsernameOrEmail($login);

            if (!$user || !password_verify($password, $user['password_hash'])) {
                return redirect()->back()->withInput()->with('error', 'Username atau kata sandi tidak cocok.');
            }

            if ($user['status'] !== 'active') {
                return redirect()->back()->with('error', 'Akun Anda dinonaktifkan. Hubungi Superadmin.');
            }

            // Set session
            session()->set([
                'logged_in' => true,
                'user_id'   => (int) $user['id'],
                'user_name' => $user['name'],
                'username'  => $user['username'],
                'user_role' => $user['role'],
                'user_email'=> $user['email'],
            ]);

            return redirect()->to(site_url('admin/dashboard'))->with('success', 'Selamat datang kembali, ' . $user['name']);
        }

        return view('admin/auth/login', [
            'title' => 'Login Admin - SILANI POLMAN',
        ]);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url('admin/login'))->with('success', 'Anda telah berhasil keluar dari sistem.');
    }
}
