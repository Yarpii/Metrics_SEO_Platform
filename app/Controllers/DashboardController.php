<?php
namespace App\Controllers;

use App\Core\BaseController;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class DashboardController extends BaseController
{
    public function index(Request $request, Response $response): Response
    {
        if (empty($_SESSION['user'])) {
            return $this->redirect($response, '/login');
        }

        return $this->render($response, 'dashboard/index.php', [
            'title' => 'Dashboard - Metrics Dynamics',
            'user'  => $_SESSION['user']
        ]);
    }
}
