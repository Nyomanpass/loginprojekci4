<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UserModel;

class UserSeeder extends Seeder
{
    public function run()
    {
        $userModel = new UserModel();

        $data = [
            [
                'nama' => 'Administrator',
                'username' => 'admin',
                'password' => password_hash(
                    'Admin123!', PASSWORD_DEFAULT
                ),
                'role' => 'admin',
                'is_active' => 1
            ],
            [
                'nama' => 'Staff Karyawan',
                'username' => 'staff',
                'password' => password_hash(
                    'Staff123!', PASSWORD_DEFAULT
                ),
                'role' => 'staff',
                'is_active' => 1
            ]
        ];

        foreach ($data as $user) {
            $existing = $userModel
                ->where('username', $user['username'])
                ->first();

            if (!$existing) {
                $userModel->insert($user);
            }
        }
    }
}