<?php

namespace App\Controllers;

class Users extends BaseController
{
    public function index()
    {
        $result = $this->api('GET', '/users');
        return view('users/index', [
            'title' => 'Manajemen User',
            'users' => $result['data'] ?? [],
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
        $data = [
            'name'      => $this->request->getPost('name'),
            'username'  => $this->request->getPost('username'),
            'email'     => $this->request->getPost('email'),
            'password'  => $this->request->getPost('password'),
            'role'      => $this->request->getPost('role'),
        ];

        $result = $this->api('POST', '/users', ['json' => $data]);

        if (!($result['success'] ?? false)) {
            return redirect()->back()->withInput()->with('error', $result['message'] ?? 'Gagal menyimpan user');
        }

        return redirect()->to('/users')->with('success', 'User berhasil ditambahkan');
    }

    public function edit(int $id)
    {
        $result = $this->api('GET', '/users/' . $id);
        if (!($result['success'] ?? false)) {
            return redirect()->to('/users')->with('error', 'User tidak ditemukan');
        }

        return view('users/form', [
            'title'  => 'Edit User',
            'action' => site_url('users/update/' . $id),
            'user'   => $result['data'],
        ]);
    }

    public function update(int $id)
    {
        $data = [
            'name'      => $this->request->getPost('name'),
            'username'  => $this->request->getPost('username'),
            'email'     => $this->request->getPost('email'),
            'role'      => $this->request->getPost('role'),
            'is_active' => $this->request->getPost('is_active') ?? 1,
        ];

        $password = $this->request->getPost('password');
        if ($password) $data['password'] = $password;

        $result = $this->api('PUT', '/users/' . $id, ['json' => $data]);

        if (!($result['success'] ?? false)) {
            return redirect()->back()->withInput()->with('error', $result['message'] ?? 'Gagal memperbarui user');
        }

        return redirect()->to('/users')->with('success', 'User berhasil diperbarui');
    }

    public function delete(int $id)
    {
        $result = $this->api('DELETE', '/users/' . $id);

        if (!($result['success'] ?? false)) {
            return redirect()->to('/users')->with('error', $result['message'] ?? 'Gagal menghapus user');
        }

        return redirect()->to('/users')->with('success', 'User berhasil dihapus');
    }
}
