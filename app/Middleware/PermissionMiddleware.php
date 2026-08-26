<?php
namespace App\Middleware;

use App\Models\User;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Slim\Psr7\Response;

class PermissionMiddleware implements MiddlewareInterface
{
    protected array $requiredPermissions;

    public function __construct($permissions = [])
    {
        // Accepteer string of array
        $this->requiredPermissions = is_array($permissions) ? $permissions : [$permissions];
    }

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        // 🧩 Controleer of user is ingelogd
        if (empty($_SESSION['user']['id'])) {
            $response = new Response();
            return $response
                ->withHeader('Location', '/login')
                ->withStatus(302);
        }

        $userId = $_SESSION['user']['id'];
        $user = User::with(['role.permissions', 'permissions'])->find($userId);

        if (!$user) {
            session_destroy();
            $response = new Response();
            return $response
                ->withHeader('Location', '/login')
                ->withStatus(302);
        }

        // ✅ Admins en Developers krijgen volledige toegang
        $roleSlug = strtolower($user->role->slug ?? 'user');
        if (in_array($roleSlug, ['admin', 'dev'])) {
            return $handler->handle($request);
        }

        // 🧠 Verzamel permissies van role en user (user overrides)
        $rolePermissions = $user->role ? $user->role->permissions->pluck('slug')->toArray() : [];
        $userPermissions = $user->permissions->pluck('slug')->toArray();

        $combinedPermissions = array_unique(array_merge($rolePermissions, $userPermissions));

        // 🕵️ Controleer of alle vereiste permissies aanwezig zijn
        $missing = array_diff($this->requiredPermissions, $combinedPermissions);

        if (!empty($missing)) {
            $html = "
                <div style='padding:40px;text-align:center;font-family:sans-serif;'>
                    <h2>🚫 Toegang geweigerd</h2>
                    <p>Je hebt geen toestemming om deze pagina te bekijken.</p>
                    <p><small>Ontbrekende permissies: <code>" . implode(', ', $missing) . "</code></small></p>
                    <a href='/dashboard' style='display:inline-block;margin-top:20px;color:#007bff;'>Terug naar dashboard</a>
                </div>
            ";

            $response = new Response();
            $response->getBody()->write($html);
            return $response->withStatus(403);
        }

        // ✅ Toegang toegestaan
        return $handler->handle($request);
    }
}
