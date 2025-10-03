<?php

namespace App\Controllers\userProfile;
use App\Controllers\BaseController;

class Profile extends BaseController
{
    public function index(): string
    {
        return view('userProfile/Profile', [
            'title' => 'Profile'
        ]);
    }
}


