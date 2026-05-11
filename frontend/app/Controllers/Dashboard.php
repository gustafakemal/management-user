<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $users     = $this->api('GET', '/users');
        $employees = $this->api('GET', '/employees');

        $data = [
            'title'          => 'Dashboard',
            'total_users'    => count($users['data'] ?? []),
            'total_employees'=> count($employees['data'] ?? []),
        ];

        return view('dashboard', $data);
    }
}
