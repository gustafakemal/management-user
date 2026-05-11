<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function index()
    {
        if (session('logged_in')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        if (empty($username) || empty($password)) {
            return redirect()->back()->with('error', 'Username dan password wajib diisi');
        }

        $result = $this->api('POST', '/auth/login', [
            'json' => ['username' => $username, 'password' => $password],
        ]);

        if (!($result['success'] ?? false)) {
            return redirect()->back()->with('error', $result['message'] ?? 'Login gagal');
        }

        session()->set([
            'logged_in' => true,
            'token'     => $result['token'],
            'user'      => $result['user'],
        ]);

        return redirect()->to('/dashboard')->with('success', 'Selamat datang, ' . $result['user']['name']);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Berhasil logout');
    }
}
