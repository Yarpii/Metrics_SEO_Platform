<?php
namespace App\Controllers;

use App\Core\BaseController;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class GeoController extends BaseController
{
    public function index(Request $request, Response $response): Response
    {
        return $this->render($response, 'geo/index.php', [
            'title' => 'GEO Analytics - Metrics Dynamics'
        ]);
    }

    public function lookup(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();
        $target = trim($data['target'] ?? '');

        if (empty($target)) {
            return $this->render($response, 'geo/index.php', [
                'title' => 'GEO Analytics - Metrics Dynamics',
                'error' => 'Please enter an IP address or domain name.'
            ]);
        }

        // Voor nu dummy data – later koppelen aan echte IP API
        $results = [
            'ip' => $target,
            'country' => 'Netherlands',
            'city' => 'Amsterdam',
            'timezone' => 'Europe/Amsterdam',
            'latitude' => '52.3676',
            'longitude' => '4.9041',
            'isp' => 'Example ISP B.V.'
        ];

        return $this->render($response, 'geo/index.php', [
            'title' => 'GEO Analytics - Metrics Dynamics',
            'target' => $target,
            'results' => $results
        ]);
    }
}
