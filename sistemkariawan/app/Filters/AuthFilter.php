<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    public function before(
        RequestInterface $request,
        $arguments = null
    ) {
        if (!session()->get('is_logged_in')) {
            return redirect()->to(site_url('login'));
        }

        $user = (new \App\Models\UserModel())->find(session()->get('user_id'));
        if (!$user || !(int) $user['is_active']) {
            session()->remove(['user_id', 'nama', 'username', 'role', 'is_logged_in']);
            session()->destroy();
            return redirect()->to(site_url('login'));
        }
        session()->set([
            'nama' => $user['nama'],
            'username' => $user['username'],
            'role' => $user['role'],
        ]);
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        // Tidak ada proses tambahan
    }
}