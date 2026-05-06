<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function __construct()
    {
        helper(['form', 'url']);
    }

    public function login()
    {
        if (is_admin_logged_in()) {
            return redirect()->to(site_url('admin/makanan'));
        }

        return view('auth/login', [
            'title'      => 'Login Admin',
            'activePage' => 'login',
            'errors'     => session('errors') ?? [],
        ]);
    }

    public function authenticate()
    {
        if (is_admin_logged_in()) {
            return redirect()->to(site_url('admin/makanan'));
        }

        $rules = [
            'username' => [
                'label' => 'Username',
                'rules' => 'required',
            ],
            'password' => [
                'label' => 'Password',
                'rules' => 'required',
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $usernameInput = trim((string) $this->request->getPost('username'));
        $passwordInput = (string) $this->request->getPost('password');
        $adminUsername = (string) env('admin.username', 'admin');
        $adminPassword = (string) env('admin.password', 'admin123');

        if ($usernameInput !== $adminUsername || $passwordInput !== $adminPassword) {
            return redirect()->back()->withInput()->with('error', 'Username atau password admin salah.');
        }

        session()->regenerate();
        session()->set([
            'isAdminLoggedIn' => true,
            'adminUsername'   => $adminUsername,
        ]);

        return redirect()->to(site_url('admin/makanan'))
            ->with('success', 'Login berhasil. Selamat datang di dashboard admin.');
    }

    public function logout()
    {
        session()->remove(['isAdminLoggedIn', 'adminUsername']);
        session()->regenerate();

        return redirect()->to(site_url('login'))
            ->with('success', 'Logout berhasil.');
    }
}
