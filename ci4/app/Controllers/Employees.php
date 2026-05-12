<?php

namespace App\Controllers;

use App\Models\EmployeeModel;

class Employees extends BaseController
{
    protected EmployeeModel $employeeModel;

    public function __construct()
    {
        $this->employeeModel = new EmployeeModel();
    }

    public function index()
    {
        return view('employees/index', [
            'title'     => 'Manajemen Pegawai',
            'employees' => $this->employeeModel->findAll(),
        ]);
    }

    public function create()
    {
        return view('employees/form', [
            'title'    => 'Tambah Pegawai',
            'action'   => site_url('employees/store'),
            'employee' => null,
        ]);
    }

    public function store()
    {
        $data = [
            'employee_id' => $this->request->getPost('employee_id'),
            'name'        => $this->request->getPost('name'),
            'gender'      => $this->request->getPost('gender'),
            'birth_date'  => $this->request->getPost('birth_date'),
            'address'     => $this->request->getPost('address'),
            'phone'       => $this->request->getPost('phone'),
            'department'  => $this->request->getPost('department'),
            'position'    => $this->request->getPost('position'),
            'join_date'   => $this->request->getPost('join_date'),
        ];

        $photo = $this->request->getFile('photo');
        if ($photo && $photo->isValid() && ! $photo->hasMoved()) {
            $newName = $photo->getRandomName();
            $photo->move(ROOTPATH . 'public/uploads/employees', $newName);
            $data['photo'] = $newName;
        }

        if (! $this->employeeModel->insert($data)) {
            $errors = implode(', ', $this->employeeModel->errors());
            return redirect()->back()->withInput()->with('error', $errors ?: 'Gagal menyimpan pegawai');
        }

        return redirect()->to('/employees')->with('success', 'Pegawai berhasil ditambahkan');
    }

    public function edit(int $id)
    {
        $employee = $this->employeeModel->find($id);
        if (! $employee) {
            return redirect()->to('/employees')->with('error', 'Pegawai tidak ditemukan');
        }

        return view('employees/form', [
            'title'    => 'Edit Pegawai',
            'action'   => site_url('employees/update/' . $id),
            'employee' => $employee,
        ]);
    }

    public function update(int $id)
    {
        $employee = $this->employeeModel->find($id);
        if (! $employee) {
            return redirect()->to('/employees')->with('error', 'Pegawai tidak ditemukan');
        }

        $data = [
            'employee_id' => $this->request->getPost('employee_id'),
            'name'        => $this->request->getPost('name'),
            'gender'      => $this->request->getPost('gender'),
            'birth_date'  => $this->request->getPost('birth_date'),
            'address'     => $this->request->getPost('address'),
            'phone'       => $this->request->getPost('phone'),
            'department'  => $this->request->getPost('department'),
            'position'    => $this->request->getPost('position'),
            'join_date'   => $this->request->getPost('join_date'),
        ];

        $photo = $this->request->getFile('photo');
        if ($photo && $photo->isValid() && ! $photo->hasMoved()) {
            // Hapus foto lama jika ada
            if (! empty($employee['photo'])) {
                $oldPath = ROOTPATH . 'public/uploads/employees/' . $employee['photo'];
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            $newName = $photo->getRandomName();
            $photo->move(ROOTPATH . 'public/uploads/employees', $newName);
            $data['photo'] = $newName;
        }

        if (! $this->employeeModel->update($id, $data)) {
            $errors = implode(', ', $this->employeeModel->errors());
            return redirect()->back()->withInput()->with('error', $errors ?: 'Gagal memperbarui pegawai');
        }

        return redirect()->to('/employees')->with('success', 'Pegawai berhasil diperbarui');
    }

    public function delete(int $id)
    {
        $employee = $this->employeeModel->find($id);
        if (! $employee) {
            return redirect()->to('/employees')->with('error', 'Pegawai tidak ditemukan');
        }

        // Hapus foto jika ada
        if (! empty($employee['photo'])) {
            $photoPath = ROOTPATH . 'public/uploads/employees/' . $employee['photo'];
            if (file_exists($photoPath)) {
                unlink($photoPath);
            }
        }

        $this->employeeModel->delete($id);
        return redirect()->to('/employees')->with('success', 'Pegawai berhasil dihapus');
    }
}
