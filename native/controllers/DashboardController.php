<?php

class DashboardController
{
    public function index(): void
    {
        requireAuth();

        $userModel     = new UserModel();
        $employeeModel = new EmployeeModel();

        view('dashboard', [
            'title'           => 'Dashboard',
            'total_users'     => $userModel->countAll(),
            'total_employees' => $employeeModel->countAll(),
        ]);
    }
}
