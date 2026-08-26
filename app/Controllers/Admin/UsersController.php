<?php

namespace App\Controllers\Admin;

use App\Core\BaseController;
use App\Models\User;
use App\Models\Role;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class UsersController extends BaseController
{
    public function index(Request $request, Response $response)
    {
        $users = User::with(['role', 'profile'])->get();
        
        return $this->render($response, 'admin/users/index.php', [
            'users' => $users
        ]);
    }

    public function create(Request $request, Response $response)
    {
        $roles = Role::where('is_active', 1)->get();
        
        return $this->render($response, 'admin/users/create.php', [
            'roles' => $roles
        ]);
    }

    public function store(Request $request, Response $response)
    {
        $data = $request->getParsedBody();
        
        // Validation
        $errors = [];
        
        if (empty($data['email'])) {
            $errors['email'] = 'Email is verplicht';
        } elseif (User::where('email', $data['email'])->exists()) {
            $errors['email'] = 'Email is al in gebruik';
        }
        
        if (empty($data['password']) || strlen($data['password']) < 6) {
            $errors['password'] = 'Wachtwoord moet minimaal 6 karakters zijn';
        }
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $data;
            return $response->withHeader('Location', '/admin/users/create')->withStatus(302);
        }
        
        // Create user
        $user = User::create([
            'email' => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_BCRYPT),
            'role_id' => $data['role_id'] ?? null,
            'status' => $data['status'] ?? 'active',
            'email_verified' => isset($data['email_verified']) ? 1 : 0,
        ]);
        
        // Create profile
        $user->profile()->create([
            'first_name' => $data['first_name'] ?? null,
            'last_name' => $data['last_name'] ?? null,
            'display_name' => $data['display_name'] ?? $data['email'],
        ]);
        
        $_SESSION['flash_success'] = 'Gebruiker succesvol aangemaakt!';
        return $response->withHeader('Location', '/admin/users')->withStatus(302);
    }

    public function edit(Request $request, Response $response, array $args)
    {
        $userId = $args['id'];
        $user = User::with(['role', 'profile'])->findOrFail($userId);
        $roles = Role::where('is_active', 1)->get();
        
        return $this->render($response, 'admin/users/edit.php', [
            'user' => $user,
            'roles' => $roles
        ]);
    }

    public function update(Request $request, Response $response, array $args)
    {
        $userId = $args['id'];
        $user = User::findOrFail($userId);
        $data = $request->getParsedBody();
        
        // Validation
        $errors = [];
        
        if (empty($data['email'])) {
            $errors['email'] = 'Email is verplicht';
        } elseif (User::where('email', $data['email'])->where('id', '!=', $userId)->exists()) {
            $errors['email'] = 'Email is al in gebruik';
        }
        
        // Only validate password if provided
        if (!empty($data['password']) && strlen($data['password']) < 6) {
            $errors['password'] = 'Wachtwoord moet minimaal 6 karakters zijn';
        }
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $data;
            return $response->withHeader('Location', "/admin/users/edit/{$userId}")->withStatus(302);
        }
        
        // Update user
        $updateData = [
            'email' => $data['email'],
            'role_id' => $data['role_id'] ?? null,
            'status' => $data['status'] ?? 'active',
        ];
        
        // Only update password if provided
        if (!empty($data['password'])) {
            $updateData['password_hash'] = password_hash($data['password'], PASSWORD_BCRYPT);
        }
        
        $user->update($updateData);
        
        // Update or create profile
        $user->profile()->updateOrCreate(
            ['user_id' => $userId],
            [
                'first_name' => $data['first_name'] ?? null,
                'last_name' => $data['last_name'] ?? null,
                'display_name' => $data['display_name'] ?? $data['email'],
            ]
        );
        
        $_SESSION['flash_success'] = 'Gebruiker succesvol bijgewerkt!';
        return $response->withHeader('Location', '/admin/users')->withStatus(302);
    }

    public function ban(Request $request, Response $response, array $args)
    {
        $user = User::findOrFail($args['id']);
        $user->update(['status' => 'banned']);
        
        $_SESSION['flash_success'] = 'Gebruiker is gedeactiveerd';
        return $response->withHeader('Location', '/admin/users')->withStatus(302);
    }

    public function unban(Request $request, Response $response, array $args)
    {
        $user = User::findOrFail($args['id']);
        $user->update(['status' => 'active']);
        
        $_SESSION['flash_success'] = 'Gebruiker is geactiveerd';
        return $response->withHeader('Location', '/admin/users')->withStatus(302);
    }

    public function delete(Request $request, Response $response, array $args)
    {
        $user = User::findOrFail($args['id']);
        
        // Prevent deleting yourself
        if ($user->id == $_SESSION['user_id']) {
            $_SESSION['flash_error'] = 'Je kunt jezelf niet verwijderen!';
            return $response->withHeader('Location', '/admin/users')->withStatus(302);
        }
        
        $user->delete();
        
        $_SESSION['flash_success'] = 'Gebruiker succesvol verwijderd';
        return $response->withHeader('Location', '/admin/users')->withStatus(302);
    }
}