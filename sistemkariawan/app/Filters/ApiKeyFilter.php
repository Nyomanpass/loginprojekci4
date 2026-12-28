<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class ApiKeyFilter implements FilterInterface
{
    public function before(
        RequestInterface $request,
        $arguments = null
    ) {
        $apiKey = $request->getHeaderLine('X-API-KEY');

        $secretKey = (string) env('API_SECRET_KEY', '');

        log_message('error', 'DEBUG API KEY: ' . json_encode([
            'panjang_key_diterima' => strlen($apiKey),
            'panjang_key_server' => strlen($secretKey),
            'key_cocok' => hash_equals($secretKey, $apiKey)
        ]));

        if (
            $secretKey === '' ||
            $apiKey === '' ||
            !hash_equals($secretKey, $apiKey)
        ) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON([
                    'status' => false,
                    'message' => 'API Key tidak valid.'
                ]);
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