<?php

class AuthController
{
    public function index(): void
    {
        if (isLoggedIn()) {
            redirect('dashboard');
        }
        view('auth/login', [], false);
    }

    public function login(): void
    {
        verifyCsrf();

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            setFlash('error', 'Username dan password wajib diisi');
            setOld(['username' => $username]);
            redirect('login');
        }

        $userModel = new UserModel();
        $user      = $userModel->findByUsername($username);

        if (! $user || ! password_verify($password, $user['password'])) {
            setFlash('error', 'Username atau password salah');
            setOld(['username' => $username]);
            redirect('login');
        }

        if (! $user['is_active']) {
            setFlash('error', 'Akun Anda tidak aktif');
            redirect('login');
        }

        $_SESSION['logged_in'] = true;
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user']      = [
            'id'       => $user['id'],
            'name'     => $user['name'],
            'username' => $user['username'],
            'email'    => $user['email'],
            'role'     => $user['role'],
        ];

        session_regenerate_id(true);
        setFlash('success', 'Selamat datang, ' . $user['name']);
        redirect('dashboard');
    }

    public function logout(): void
    {
        session_destroy();
        redirect('login');
    }
}
