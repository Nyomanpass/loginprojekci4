<?php

namespace App\Controllers;

class DashboardController extends BaseController
{
    public function index()
    {
        $data = [
            'nama' => session()->get('nama'),
            'username' => session()->get('username'),
            'role' => session()->get('role')
        ];

        return view('dashboard', $data);
    }
}