<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\EmployeeModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $userModel     = new UserModel();
        $employeeModel = new EmployeeModel();

        return view('dashboard', [
            'title'           => 'Dashboard',
            'total_users'     => $userModel->countAll(),
            'total_employees' => $employeeModel->countAll(),
        ]);
    }
}
