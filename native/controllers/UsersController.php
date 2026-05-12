<?php

class UsersController
{
    private UserModel $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    public function index(): void
    {
        requireAuth();
        view('users/index', [
            'title' => 'Manajemen User',
            'users' => $this->model->findAll(),
        ]);
    }

    public function create(): void
    {
        requireAuth();
        view('users/form', [
            'title'  => 'Tambah User',
            'action' => url('users/store'),
            'user'   => null,
        ]);
    }

    public function store(): void
    {
        requireAuth();
        verifyCsrf();

        $input = [
            'name'     => trim($_POST['name']     ?? ''),
            'username' => trim($_POST['username'] ?? ''),
            'email'    => trim($_POST['email']    ?? ''),
            'role'     => $_POST['role']          ?? 'user',
            'password' => $_POST['password']      ?? '',
        ];

        // Validation
        $errors = [];
        if (empty($input['name']))     $errors[] = 'Nama wajib diisi';
        if (empty($input['username'])) $errors[] = 'Username wajib diisi';
        if (empty($input['email']) || ! filter_var($input['email'], FILTER_VALIDATE_EMAIL))
            $errors[] = 'Email tidak valid';
        if (strlen($input['password']) < 6) $errors[] = 'Password minimal 6 karakter';
        if ($this->model->usernameExists($input['username'])) $errors[] = 'Username sudah dipakai';
        if ($this->model->emailExists($input['email']))       $errors[] = 'Email sudah dipakai';

        if ($errors) {
            setFlash('error', implode(', ', $errors));
            setOld($input);
            redirect('users/create');
        }

        $this->model->insert([
            'name'      => $input['name'],
            'username'  => $input['username'],
            'email'     => $input['email'],
            'password'  => password_hash($input['password'], PASSWORD_BCRYPT),
            'role'      => $input['role'],
            'is_active' => 1,
        ]);

        setFlash('success', 'User berhasil ditambahkan');
        redirect('users');
    }

    public function edit(int $id): void
    {
        requireAuth();
        $user = $this->model->find($id);
        if (! $user) {
            setFlash('error', 'User tidak ditemukan');
            redirect('users');
        }
        view('users/form', [
            'title'  => 'Edit User',
            'action' => url('users/update/' . $id),
            'user'   => $user,
        ]);
    }

    public function update(int $id): void
    {
        requireAuth();
        verifyCsrf();

        $user = $this->model->find($id);
        if (! $user) {
            setFlash('error', 'User tidak ditemukan');
            redirect('users');
        }

        $input = [
            'name'      => trim($_POST['name']     ?? ''),
            'username'  => trim($_POST['username'] ?? ''),
            'email'     => trim($_POST['email']    ?? ''),
            'role'      => $_POST['role']          ?? $user['role'],
            'is_active' => isset($_POST['is_active']) ? (int)$_POST['is_active'] : 1,
            'password'  => $_POST['password']      ?? '',
        ];

        $errors = [];
        if (empty($input['name']))     $errors[] = 'Nama wajib diisi';
        if (empty($input['username'])) $errors[] = 'Username wajib diisi';
        if (empty($input['email']) || ! filter_var($input['email'], FILTER_VALIDATE_EMAIL))
            $errors[] = 'Email tidak valid';
        if (! empty($input['password']) && strlen($input['password']) < 6)
            $errors[] = 'Password minimal 6 karakter';
        if ($this->model->usernameExists($input['username'], $id)) $errors[] = 'Username sudah dipakai';
        if ($this->model->emailExists($input['email'], $id))       $errors[] = 'Email sudah dipakai';

        if ($errors) {
            setFlash('error', implode(', ', $errors));
            setOld($input);
            redirect('users/edit/' . $id);
        }

        $data = [
            'name'      => $input['name'],
            'username'  => $input['username'],
            'email'     => $input['email'],
            'role'      => $input['role'],
            'is_active' => $input['is_active'],
        ];
        if (! empty($input['password'])) {
            $data['password'] = password_hash($input['password'], PASSWORD_BCRYPT);
        }

        $this->model->update($id, $data);
        setFlash('success', 'User berhasil diperbarui');
        redirect('users');
    }

    public function delete(int $id): void
    {
        requireAuth();

        $user = $this->model->find($id);
        if (! $user) {
            setFlash('error', 'User tidak ditemukan');
            redirect('users');
        }

        $this->model->delete($id);
        setFlash('success', 'User berhasil dihapus');
        redirect('users');
    }
}
