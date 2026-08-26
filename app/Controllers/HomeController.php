<?php
namespace App\Controllers;

use App\Core\BaseController;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class HomeController extends BaseController
{
    public function index(Request $request, Response $response): Response
    {
        // Hier roep je BaseController::render() aan
        return $this->render($response, 'home/index.php', [
            'title' => 'Welkom bij mijn Slim MVC project!'
        ]);
    }
}
