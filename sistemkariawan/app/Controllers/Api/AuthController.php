<?php

namespace App\Controllers\Api;

use App\Models\UserModel;
use CodeIgniter\RESTful\ResourceController;

class AuthController extends ResourceController
{
    protected $format = 'json';

    public function login()
    {
        try {
            $data = $this->request->getJSON(true);
        } catch (\Throwable $e) {
            return $this->respond([
                'status' => false,
                'message' => 'Format JSON tidak valid.'
            ], 400);
        }

        $username = $data['username'] ?? '';
        $password = $data['password'] ?? '';

        // Validasi input
        if (
            !is_string($username) ||
            !is_string($password) ||
            trim($username) === '' ||
            $password === ''
        ) {
            return $this->respond([
                'status' => false,
                'message' => 'Username dan password wajib diisi.'
            ], 400);
        }

        $userModel = new UserModel();

        // Mencari user aktif
        $user = $userModel
            ->where('username', trim($username))
            ->where('is_active', 1)
            ->first();

        // Validasi username dan password
        if (
            !$user ||
            !password_verify($password, $user['password'])
        ) {
            return $this->respond([
                'status' => false,
                'message' => 'Username atau password salah.'
            ], 401);
        }

        // Login berhasil
        return $this->respond([
            'status' => true,
            'message' => 'Login berhasil.',
            'data' => [
                'id' => $user['id'],
                'nama' => $user['nama'],
                'username' => $user['username'],
                'role' => $user['role']
            ]
        ], 200);
    }
}