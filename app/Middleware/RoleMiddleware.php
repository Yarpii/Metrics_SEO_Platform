<?php
namespace App\Middleware;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as Handler;
use Psr\Http\Message\ResponseInterface as Response;
use App\Helpers\AuthHelper;

class RoleMiddleware
{
    protected array $allowedRoles;

    public function __construct(array $allowedRoles = [])
    {
        $this->allowedRoles = $allowedRoles;
    }

    public function __invoke(Request $request, Handler $handler): Response
    {
        $user = $_SESSION['user'] ?? null;
        if (!$user) {
            // Niet ingelogd
            header('Location: /login');
            exit;
        }

        $role = strtolower($user['role'] ?? '');
        if (!in_array($role, $this->allowedRoles, true)) {
            http_response_code(403);
            echo "🚫 Toegang geweigerd: onvoldoende rechten ({$role}).";
            exit;
        }

        return $handler->handle($request);
    }
}
