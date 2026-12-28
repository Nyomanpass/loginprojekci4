<?php

namespace App\Controllers;

class AuthController extends BaseController
{
    public function index()
    {
        if (session()->get('is_logged_in')) {
            return redirect()->to(site_url('dashboard'));
        }

        return view('auth/login');
    }

    public function login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        if (empty($username) || empty($password)) {
            return redirect()->back()
                ->with('error', 'Username dan password wajib diisi.');
        }

        try {

            $client = \Config\Services::curlrequest();

            $response = $client->post(
                env('AUTH_API_URL'),
                [
                    'headers' => [
                        'X-API-KEY' => env('AUTH_API_KEY'),
                        'Accept' => 'application/json'
                    ],

                    'json' => [
                        'username' => $username,
                        'password' => $password
                    ],

                    'http_errors' => false,
                    'allow_redirects' => false,
                    'connect_timeout' => 5,
                    'timeout' => 10
                ]
            );

            $result = json_decode(
                $response->getBody(),
                true
            );

            if (
                $response->getStatusCode() !== 200 ||
                ($result['status'] ?? false) !== true
            ) {
                return redirect()->back()
                    ->with('error', 'Login gagal. Periksa akun atau konfigurasi API.');
            }

            $user = $result['data'] ?? [];

            if (
                !isset($user['id'], $user['nama'], $user['username'], $user['role']) ||
                !in_array($user['role'], ['admin', 'staff'], true)
            ) {
                return redirect()->back()
                    ->with('error', 'Response API tidak valid.');
            }

            session()->regenerate(true);

            session()->set([
                'user_id' => $user['id'],
                'nama' => $user['nama'],
                'username' => $user['username'],
                'role' => $user['role'],
                'is_logged_in' => true
            ]);

            return redirect()->to(site_url('dashboard'));

        } catch (\Throwable $e) {

            log_message('error', 'Autentikasi Project A gagal.');

            return redirect()->back()
                ->with('error', 'Tidak dapat terhubung ke Project A.');
        }
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('login'));
    }
}
