<?php

class EmployeesController
{
    private EmployeeModel $model;

    public function __construct()
    {
        $this->model = new EmployeeModel();
    }

    public function index(): void
    {
        requireAuth();
        view('employees/index', [
            'title'     => 'Manajemen Pegawai',
            'employees' => $this->model->findAll(),
        ]);
    }

    public function create(): void
    {
        requireAuth();
        view('employees/form', [
            'title'    => 'Tambah Pegawai',
            'action'   => url('employees/store'),
            'employee' => null,
        ]);
    }

    public function store(): void
    {
        requireAuth();
        verifyCsrf();

        $input = [
            'employee_id' => trim($_POST['employee_id'] ?? ''),
            'name'        => trim($_POST['name']        ?? ''),
            'gender'      => $_POST['gender']           ?? '',
            'birth_date'  => $_POST['birth_date']       ?? null,
            'address'     => trim($_POST['address']     ?? ''),
            'phone'       => trim($_POST['phone']       ?? ''),
            'department'  => trim($_POST['department']  ?? ''),
            'position'    => trim($_POST['position']    ?? ''),
            'join_date'   => $_POST['join_date']        ?? null,
        ];

        $errors = [];
        if (empty($input['employee_id'])) $errors[] = 'ID Pegawai wajib diisi';
        if (empty($input['name']))        $errors[] = 'Nama wajib diisi';
        if (empty($input['gender']))      $errors[] = 'Jenis kelamin wajib dipilih';
        if ($this->model->employeeIdExists($input['employee_id'])) $errors[] = 'ID Pegawai sudah dipakai';

        // Handle photo upload
        $photoName = null;
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['photo'];
            $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (! in_array($ext, ['jpg', 'jpeg'])) {
                $errors[] = 'Format foto harus JPG/JPEG';
            } elseif ($file['size'] > MAX_UPLOAD_SIZE) {
                $errors[] = 'Ukuran foto maksimal 300KB';
            } else {
                $photoName = uniqid('emp_', true) . '.' . $ext;
            }
        } elseif (empty($errors)) {
            // Photo is required on create only if no other errors
            // (optional — remove this block if photo is truly required)
        }

        if ($errors) {
            setFlash('error', implode(', ', $errors));
            setOld($input);
            redirect('employees/create');
        }

        // Move uploaded file
        if ($photoName) {
            move_uploaded_file($_FILES['photo']['tmp_name'], UPLOAD_PATH . $photoName);
        }

        $data = array_filter($input, fn($v) => $v !== null && $v !== '');
        if ($photoName) $data['photo'] = $photoName;

        $this->model->insert($data);
        setFlash('success', 'Pegawai berhasil ditambahkan');
        redirect('employees');
    }

    public function edit(int $id): void
    {
        requireAuth();
        $employee = $this->model->find($id);
        if (! $employee) {
            setFlash('error', 'Pegawai tidak ditemukan');
            redirect('employees');
        }
        view('employees/form', [
            'title'    => 'Edit Pegawai',
            'action'   => url('employees/update/' . $id),
            'employee' => $employee,
        ]);
    }

    public function update(int $id): void
    {
        requireAuth();
        verifyCsrf();

        $employee = $this->model->find($id);
        if (! $employee) {
            setFlash('error', 'Pegawai tidak ditemukan');
            redirect('employees');
        }

        $input = [
            'employee_id' => trim($_POST['employee_id'] ?? ''),
            'name'        => trim($_POST['name']        ?? ''),
            'gender'      => $_POST['gender']           ?? '',
            'birth_date'  => $_POST['birth_date']       ?: null,
            'address'     => trim($_POST['address']     ?? ''),
            'phone'       => trim($_POST['phone']       ?? ''),
            'department'  => trim($_POST['department']  ?? ''),
            'position'    => trim($_POST['position']    ?? ''),
            'join_date'   => $_POST['join_date']        ?: null,
        ];

        $errors = [];
        if (empty($input['employee_id'])) $errors[] = 'ID Pegawai wajib diisi';
        if (empty($input['name']))        $errors[] = 'Nama wajib diisi';
        if (empty($input['gender']))      $errors[] = 'Jenis kelamin wajib dipilih';
        if ($this->model->employeeIdExists($input['employee_id'], $id)) $errors[] = 'ID Pegawai sudah dipakai';

        // Handle photo upload
        $photoName = null;
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['photo'];
            $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (! in_array($ext, ['jpg', 'jpeg'])) {
                $errors[] = 'Format foto harus JPG/JPEG';
            } elseif ($file['size'] > MAX_UPLOAD_SIZE) {
                $errors[] = 'Ukuran foto maksimal 300KB';
            } else {
                $photoName = uniqid('emp_', true) . '.' . $ext;
            }
        }

        if ($errors) {
            setFlash('error', implode(', ', $errors));
            setOld($input);
            redirect('employees/edit/' . $id);
        }

        // Move new file & delete old
        if ($photoName) {
            if (! empty($employee['photo'])) {
                $old = UPLOAD_PATH . $employee['photo'];
                if (file_exists($old)) unlink($old);
            }
            move_uploaded_file($_FILES['photo']['tmp_name'], UPLOAD_PATH . $photoName);
        }

        $data = $input;
        if ($photoName) $data['photo'] = $photoName;

        $this->model->update($id, $data);
        setFlash('success', 'Pegawai berhasil diperbarui');
        redirect('employees');
    }

    public function delete(int $id): void
    {
        requireAuth();

        $employee = $this->model->find($id);
        if (! $employee) {
            setFlash('error', 'Pegawai tidak ditemukan');
            redirect('employees');
        }

        if (! empty($employee['photo'])) {
            $path = UPLOAD_PATH . $employee['photo'];
            if (file_exists($path)) unlink($path);
        }

        $this->model->delete($id);
        setFlash('success', 'Pegawai berhasil dihapus');
        redirect('employees');
    }
}
