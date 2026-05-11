<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    protected $request;
    protected $helpers = ['url', 'form'];
    protected string $apiUrl;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->apiUrl = getenv('API_URL') ?: 'http://localhost:3000/api';
    }

    protected function api(string $method, string $endpoint, array $options = []): array
    {
        $token = session('token');
        
        if (isset($options['curl_file'])) {

            $postData = $options['data'] ?? [];

            $postData[$options['curl_file']['field']] = new \CURLFile(
                $options['curl_file']['tmp_name'],
                $options['curl_file']['mime'],
                $options['curl_file']['filename']
            );

            $ch = curl_init();

            curl_setopt_array($ch, [
                CURLOPT_URL            => $this->apiUrl . $endpoint,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CUSTOMREQUEST  => $method,
                CURLOPT_POSTFIELDS     => $postData,
                CURLOPT_HTTPHEADER     => [
                    'Authorization: Bearer ' . $token,
                    'Accept: application/json'
                ],
            ]);

            $response = curl_exec($ch);

            if (curl_errno($ch)) {
                return [
                    'success' => false,
                    'message' => curl_error($ch)
                ];
            }

            curl_close($ch);

            $data = json_decode($response, true);

            return $data ?? [
                'success' => false,
                'message' => 'Invalid response from API'
            ];
        }
        
        $client = \Config\Services::curlrequest([
            'verify' => false
        ]);

        $headers = [
            'Authorization' => 'Bearer ' . $token,
            'Accept'        => 'application/json',
        ];

        if (isset($options['headers'])) {
            $headers = array_merge($headers, $options['headers']);
            unset($options['headers']);
        }

        $options['headers'] = $headers;
        $options['http_errors'] = false;

        try {
 
            $response = $client->request(
                $method,
                $this->apiUrl . $endpoint,
                $options
            );

            $data = json_decode($response->getBody(), true);

            return $data ?? [
                'success' => false,
                'message' => 'Invalid response from API'
            ];

    } catch (\Throwable $e) {

        return [
            'success' => false,
            'message' => $e->getMessage()
        ];
    }
}
}
