<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class RoleFilter implements FilterInterface
{
    public function before(
        RequestInterface $request,
        $arguments = null
    ) {
        if (!session()->get('is_logged_in')) {
            return redirect()->to(site_url('login'));
        }

        $role = session()->get('role');

        if (!in_array($role, $arguments ?? [], true)) {
            return service('response')
                ->setStatusCode(403)
                ->setBody('403 - Anda tidak memiliki hak akses.');
        }
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        // Tidak ada proses tambahan
    }
}