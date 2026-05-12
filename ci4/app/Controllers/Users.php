<?php

namespace App\Controllers;

use App\Models\UserModel;

class Users extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        return view('users/index', [
            'title' => 'Manajemen User',
            'users' => $this->userModel->findAll(),
        ]);
    }

    public function create()
    {
        return view('users/form', [
            'title'  => 'Tambah User',
            'action' => site_url('users/store'),
            'user'   => null,
        ]);
    }

    public function store()
    {
        $password = $this->request->getPost('password');

        if (empty($password)) {
            return redirect()->back()->withInput()->with('error', 'Password wajib diisi');
        }

        $data = [
            'name'      => $this->request->getPost('name'),
            'username'  => $this->request->getPost('username'),
            'email'     => $this->request->getPost('email'),
            'password'  => password_hash($password, PASSWORD_BCRYPT),
            'role'      => $this->request->getPost('role') ?: 'user',
            'is_active' => 1,
        ];

        if (! $this->userModel->insert($data)) {
            $errors = implode(', ', $this->userModel->errors());
            return redirect()->back()->withInput()->with('error', $errors ?: 'Gagal menyimpan user');
        }

        return redirect()->to('/users')->with('success', 'User berhasil ditambahkan');
    }

    public function edit(int $id)
    {
        $user = $this->userModel->find($id);
        if (! $user) {
            return redirect()->to('/users')->with('error', 'User tidak ditemukan');
        }

        return view('users/form', [
            'title'  => 'Edit User',
            'action' => site_url('users/update/' . $id),
            'user'   => $user,
        ]);
    }

    public function update(int $id)
    {
        $user = $this->userModel->find($id);
        if (! $user) {
            return redirect()->to('/users')->with('error', 'User tidak ditemukan');
        }

        $data = [
            'name'      => $this->request->getPost('name'),
            'username'  => $this->request->getPost('username'),
            'email'     => $this->request->getPost('email'),
            'role'      => $this->request->getPost('role') ?: $user['role'],
            'is_active' => $this->request->getPost('is_active') ?? 1,
        ];

        $password = $this->request->getPost('password');
        if (! empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        if (! $this->userModel->update($id, $data)) {
            $errors = implode(', ', $this->userModel->errors());
            return redirect()->back()->withInput()->with('error', $errors ?: 'Gagal memperbarui user');
        }

        return redirect()->to('/users')->with('success', 'User berhasil diperbarui');
    }

    public function delete(int $id)
    {
        $user = $this->userModel->find($id);
        if (! $user) {
            return redirect()->to('/users')->with('error', 'User tidak ditemukan');
        }

        $this->userModel->delete($id);
        return redirect()->to('/users')->with('success', 'User berhasil dihapus');
    }
}
