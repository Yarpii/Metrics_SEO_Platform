<?php
// app/Controllers/Admin/ProjectsController.php

namespace App\Controllers\Admin;

use App\Core\BaseController;
use App\Models\User;
use App\Models\Project;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class ProjectsController extends BaseController
{
    // List all projects for a specific user
    public function userProjects(Request $request, Response $response, array $args)
    {
        $userId = $args['user_id'];
        $user = User::with(['profile', 'role'])->findOrFail($userId);
        $projects = Project::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return $this->render($response, 'admin/projects/user-projects.php', [
            'user' => $user,
            'projects' => $projects
        ]);
    }

    // Show all projects (admin overview)
    public function index(Request $request, Response $response)
    {
        $query = Project::with(['user.profile']);
        
        // Search
        if (!empty($_GET['search'])) {
            $search = $_GET['search'];
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }
        
        // Filter by status
        if (!empty($_GET['status'])) {
            $query->where('status', $_GET['status']);
        }
        
        // Filter by priority
        if (!empty($_GET['priority'])) {
            $query->where('priority', $_GET['priority']);
        }
        
        // Sorting
        $sort = $_GET['sort'] ?? 'created_desc';
        switch ($sort) {
            case 'created_asc':
                $query->orderBy('created_at', 'asc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }
        
        $projects = $query->get();
        
        return $this->render($response, 'admin/projects/index.php', [
            'projects' => $projects
        ]);
    }

    // Create new project for user
    public function create(Request $request, Response $response, array $args)
    {
        $userId = $args['user_id'];
        $user = User::with('profile')->findOrFail($userId);
        
        return $this->render($response, 'admin/projects/create.php', [
            'user' => $user
        ]);
    }

    // Store new project
    public function store(Request $request, Response $response, array $args)
    {
        $userId = $args['user_id'];
        $data = $request->getParsedBody();
        
        // Validation
        $errors = [];
        
        if (empty($data['name'])) {
            $errors['name'] = 'Projectnaam is verplicht';
        }
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $data;
            return $response->withHeader('Location', "/admin/users/{$userId}/projects/create")->withStatus(302);
        }
        
        // Create slug from name
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $data['name'])));
        
        // Create project
        $project = Project::create([
            'user_id' => $userId,
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'status' => $data['status'] ?? 'active',
            'priority' => $data['priority'] ?? 'medium',
            'started_at' => !empty($data['started_at']) ? $data['started_at'] : null,
            'completed_at' => !empty($data['completed_at']) ? $data['completed_at'] : null,
        ]);
        
        $_SESSION['flash_success'] = 'Project succesvol aangemaakt!';
        return $response->withHeader('Location', "/admin/users/{$userId}/projects")->withStatus(302);
    }

    // Edit project
    public function edit(Request $request, Response $response, array $args)
    {
        $projectId = $args['id'];
        $project = Project::with(['user.profile'])->findOrFail($projectId);
        
        return $this->render($response, 'admin/projects/edit.php', [
            'project' => $project
        ]);
    }

    // Update project
    public function update(Request $request, Response $response, array $args)
    {
        $projectId = $args['id'];
        $project = Project::findOrFail($projectId);
        $data = $request->getParsedBody();
        
        // Validation
        $errors = [];
        
        if (empty($data['name'])) {
            $errors['name'] = 'Projectnaam is verplicht';
        }
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $data;
            return $response->withHeader('Location', "/admin/projects/edit/{$projectId}")->withStatus(302);
        }
        
        // Update slug if name changed
        $slug = $project->slug;
        if ($data['name'] !== $project->name) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $data['name'])));
        }
        
        // Handle completion date
        $completedAt = null;
        if ($data['status'] === 'completed' && empty($data['completed_at'])) {
            $completedAt = date('Y-m-d H:i:s');
        } elseif (!empty($data['completed_at'])) {
            $completedAt = $data['completed_at'];
        }
        
        // Update project
        $project->update([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'status' => $data['status'] ?? 'active',
            'priority' => $data['priority'] ?? 'medium',
            'started_at' => !empty($data['started_at']) ? $data['started_at'] : null,
            'completed_at' => $completedAt,
        ]);
        
        $_SESSION['flash_success'] = 'Project succesvol bijgewerkt!';
        return $response->withHeader('Location', "/admin/users/{$project->user_id}/projects")->withStatus(302);
    }

    // Delete project
    public function delete(Request $request, Response $response, array $args)
    {
        $projectId = $args['id'];
        $project = Project::findOrFail($projectId);
        $userId = $project->user_id;
        
        $project->delete();
        
        $_SESSION['flash_success'] = 'Project succesvol verwijderd';
        return $response->withHeader('Location', "/admin/users/{$userId}/projects")->withStatus(302);
    }

    // Bulk actions
    public function bulkAction(Request $request, Response $response, array $args)
    {
        $action = $args['action'];
        $data = $request->getParsedBody();
        $projectIds = $data['projects'] ?? [];
        
        if (empty($projectIds)) {
            return $this->json($response, [
                'success' => false,
                'message' => 'Geen projecten geselecteerd'
            ]);
        }
        
        try {
            switch ($action) {
                case 'activate':
                    Project::whereIn('id', $projectIds)->update(['status' => 'active']);
                    $message = count($projectIds) . ' projecten geactiveerd';
                    break;
                    
                case 'pause':
                    Project::whereIn('id', $projectIds)->update(['status' => 'paused']);
                    $message = count($projectIds) . ' projecten gepauzeerd';
                    break;
                    
                case 'complete':
                    Project::whereIn('id', $projectIds)->update([
                        'status' => 'completed',
                        'completed_at' => date('Y-m-d H:i:s')
                    ]);
                    $message = count($projectIds) . ' projecten voltooid';
                    break;
                    
                case 'archive':
                    Project::whereIn('id', $projectIds)->update(['status' => 'archived']);
                    $message = count($projectIds) . ' projecten gearchiveerd';
                    break;
                    
                case 'delete':
                    Project::whereIn('id', $projectIds)->delete();
                    $message = count($projectIds) . ' projecten verwijderd';
                    break;
                    
                default:
                    throw new \Exception('Ongeldige actie');
            }
            
            return $this->json($response, [
                'success' => true,
                'message' => $message
            ]);
            
        } catch (\Exception $e) {
            return $this->json($response, [
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}