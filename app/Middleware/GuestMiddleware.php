<?php

namespace App\Middleware;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Psr\Http\Message\ResponseInterface as Response;
use Slim\Psr7\Response as SlimResponse;

/**
 * GuestMiddleware
 * 
 * Prevents authenticated users from accessing guest-only routes
 * Redirects logged-in users to dashboard
 */
class GuestMiddleware
{
    public function __invoke(Request $request, RequestHandler $handler): Response
    {
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Check if user is authenticated
        if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
            // User is logged in, redirect to dashboard
            $response = new SlimResponse();
            return $response
                ->withHeader('Location', '/dashboard')
                ->withStatus(302);
        }

        // User is not logged in, allow access to guest route
        return $handler->handle($request);
    }

    public function process(Request $request, RequestHandler $handler): Response
    {
        return $this($request, $handler);
    }
}