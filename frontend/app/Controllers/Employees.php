<?php

namespace App\Controllers;

class Employees extends BaseController
{
    public function index()
    {
        $result = $this->api('GET', '/employees');
        return view('employees/index', [
            'title'     => 'Manajemen Pegawai',
            'employees' => $result['data'] ?? [],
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
        $photo = $this->request->getFile('photo');

        $options = [
            'data' => [
                'employee_id' => $this->request->getPost('employee_id'),
                'name'        => $this->request->getPost('name'),
                'gender'      => $this->request->getPost('gender'),
                'birth_date'  => $this->request->getPost('birth_date'),
                'address'     => $this->request->getPost('address'),
                'phone'       => $this->request->getPost('phone'),
                'department'  => $this->request->getPost('department'),
                'position'    => $this->request->getPost('position'),
                'join_date'   => $this->request->getPost('join_date'),
            ]
        ];

        if ($photo && $photo->isValid()) {
            $options['curl_file'] = [
                'field'    => 'photo',
                'tmp_name' => $photo->getTempName(),
                'mime'     => $photo->getMimeType(),
                'filename' => $photo->getClientName(),
            ];
        }

        $result = $this->api('POST', '/employees', $options);

        if (!($result['success'] ?? false)) {
            return redirect()->back()->withInput()->with(
                'error',
                $result['message'] ?? 'Gagal menyimpan pegawai'
            );
        }

        return redirect()->to('/employees')->with(
            'success',
            'Pegawai berhasil ditambahkan'
        );
    }

    public function edit(int $id)
    {
        $result = $this->api('GET', '/employees/' . $id);
        if (!($result['success'] ?? false)) {
            return redirect()->to('/employees')->with('error', 'Pegawai tidak ditemukan');
        }

        return view('employees/form', [
            'title'    => 'Edit Pegawai',
            'action'   => site_url('employees/update/' . $id),
            'employee' => $result['data'],
        ]);
    }

   public function update(int $id)
    {
        $photo = $this->request->getFile('photo');

        $options = [
            'data' => [
                'employee_id' => $this->request->getPost('employee_id'),
                'name'        => $this->request->getPost('name'),
                'gender'      => $this->request->getPost('gender'),
                'birth_date'  => $this->request->getPost('birth_date'),
                'address'     => $this->request->getPost('address'),
                'phone'       => $this->request->getPost('phone'),
                'department'  => $this->request->getPost('department'),
                'position'    => $this->request->getPost('position'),
                'join_date'   => $this->request->getPost('join_date'),
            ]
        ];

        if ($photo && $photo->isValid()) {
            $options['curl_file'] = [
                'field'    => 'photo',
                'tmp_name' => $photo->getTempName(),
                'mime'     => $photo->getMimeType(),
                'filename' => $photo->getClientName(),
            ];
        }

        $result = $this->api('PUT', '/employees/' . $id, $options);

        if (!($result['success'] ?? false)) {
            return redirect()->back()->withInput()->with(
                'error',
                $result['message'] ?? 'Gagal memperbarui pegawai'
            );
        }

        return redirect()->to('/employees')->with(
            'success',
            'Pegawai berhasil diperbarui'
        );
    }

    public function delete(int $id)
    {
        $result = $this->api('DELETE', '/employees/' . $id);

        if (!($result['success'] ?? false)) {
            return redirect()->to('/employees')->with('error', $result['message'] ?? 'Gagal menghapus pegawai');
        }

        return redirect()->to('/employees')->with('success', 'Pegawai berhasil dihapus');
    }
}
