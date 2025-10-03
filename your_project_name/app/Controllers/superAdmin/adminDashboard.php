<?php

namespace App\Controllers\superAdmin;
use App\Controllers\BaseController;

class adminDashboard extends BaseController
{
    public function index(): string
    {
        return view('AdminDashboard/dashboard', [
            'title' => 'Admin Dashboard'
        ]);
    }
}
