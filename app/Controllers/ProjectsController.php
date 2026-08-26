<?php
namespace App\Controllers;

use App\Core\BaseController;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Models\Project;
use Carbon\Carbon;

class ProjectsController extends BaseController
{
    public function index(Request $request, Response $response): Response
    {
        $user = auth();
        
        if (!$user) {
            flash('error', 'Please log in to view your projects.');
            return $this->redirect($response, '/login');
        }

        // Get query parameters for filtering
        $params = $request->getQueryParams();
        $search = $params['search'] ?? '';
        $status = $params['status'] ?? '';
        $priority = $params['priority'] ?? '';

        // Build query with filters
        $query = Project::where('user_id', $user->id);

        if ($search) {
            $query->search($search);
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($priority) {
            $query->priority($priority);
        }

        $projects = $query->orderBy('created_at', 'desc')->get();

        return $this->render($response, 'projects/index.php', [
            'title' => 'Projects - Metrics Dynamics',
            'projects' => $projects
        ]);
    }

    public function create(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();
        
        // 🔐 CSRF Protection
        if (!verify_csrf($data['csrf_token'] ?? '')) {
            flash('error', 'Invalid request. Please try again.');
            return $this->redirect($response, '/projects');
        }

        $user = auth();
        
        if (!$user) {
            flash('error', 'Please log in to create a project.');
            return $this->redirect($response, '/login');
        }

        // 🧹 Save old input for form repopulation
        $_SESSION['old'] = [
            'name' => $data['name'] ?? '',
            'description' => $data['description'] ?? '',
            'priority' => $data['priority'] ?? 'medium'
        ];

        // ✅ Validation
        $errors = validate($data, [
            'name' => 'required|min:3'
        ]);

        if (!empty($errors)) {
            flash('error', implode('<br>', $errors));
            return $this->redirect($response, '/projects');
        }

        $name = trim($data['name'] ?? '');
        $description = trim($data['description'] ?? '');
        $priority = $data['priority'] ?? 'medium';
        $status = $data['status'] ?? 'active';

        // Additional validation
        if (strlen($name) > 150) {
            flash('error', 'Project name must be less than 150 characters.');
            return $this->redirect($response, '/projects');
        }

        // Validate priority
        $validPriorities = ['low', 'medium', 'high', 'urgent'];
        if (!in_array($priority, $validPriorities)) {
            $priority = 'medium';
        }

        // Validate status
        $validStatuses = ['active', 'paused', 'completed', 'archived'];
        if (!in_array($status, $validStatuses)) {
            $status = 'active';
        }

        try {
            // Create project (slug will be auto-generated)
            $project = Project::create([
                'user_id' => $user->id,
                'name' => $name,
                'description' => $description,
                'status' => $status,
                'priority' => $priority,
                'started_at' => $status === 'active' ? Carbon::now() : null
            ]);

            // Clear old input on success
            unset($_SESSION['old']);

            flash('success', "Project '{$name}' created successfully!");
            
            // Redirect to project detail page
            return $this->redirect($response, "/projects/{$project->slug}");

        } catch (\Exception $e) {
            log_error('Failed to create project', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            flash('error', 'Failed to create project. Please try again.');
            return $this->redirect($response, '/projects');
        }
    }

    public function show(Request $request, Response $response, array $args): Response
    {
        $slug = $args['slug'] ?? null;
        $user = auth();

        $project = Project::where('slug', $slug)
            ->where('user_id', $user->id)
            ->first();

        if (!$project) {
            flash('error', 'Project not found.');
            return $this->redirect($response, '/projects');
        }

        return $this->render($response, 'projects/show.php', [
            'title' => $project->name . ' - Metrics Dynamics',
            'project' => $project
        ]);
    }

    public function edit(Request $request, Response $response, array $args): Response
    {
        $slug = $args['slug'] ?? null;
        $user = auth();

        $project = Project::where('slug', $slug)
            ->where('user_id', $user->id)
            ->first();

        if (!$project) {
            flash('error', 'Project not found.');
            return $this->redirect($response, '/projects');
        }

        return $this->render($response, 'projects/edit.php', [
            'title' => 'Edit Project - Metrics Dynamics',
            'project' => $project
        ]);
    }

    public function update(Request $request, Response $response, array $args): Response
    {
        $slug = $args['slug'] ?? null;
        $data = $request->getParsedBody();
        
        // 🔐 CSRF Protection
        if (!verify_csrf($data['csrf_token'] ?? '')) {
            flash('error', 'Invalid request. Please try again.');
            return $this->redirect($response, '/projects');
        }

        $user = auth();

        $project = Project::where('slug', $slug)
            ->where('user_id', $user->id)
            ->first();

        if (!$project) {
            flash('error', 'Project not found.');
            return $this->redirect($response, '/projects');
        }

        // Save old input
        $_SESSION['old'] = [
            'name' => $data['name'] ?? '',
            'description' => $data['description'] ?? ''
        ];

        // Validation
        $errors = validate($data, [
            'name' => 'required|min:3'
        ]);

        if (!empty($errors)) {
            flash('error', implode('<br>', $errors));
            return $this->redirect($response, "/projects/{$slug}/edit");
        }

        try {
            $updateData = [
                'name' => trim($data['name']),
                'description' => trim($data['description'] ?? ''),
                'priority' => $data['priority'] ?? $project->priority,
                'status' => $data['status'] ?? $project->status
            ];

            // Handle status change to completed
            if ($data['status'] === 'completed' && $project->status !== 'completed') {
                $updateData['completed_at'] = Carbon::now();
            }

            $project->update($updateData);

            unset($_SESSION['old']);
            flash('success', 'Project updated successfully!');
            return $this->redirect($response, "/projects/{$project->slug}");

        } catch (\Exception $e) {
            log_error('Failed to update project', [
                'project_slug' => $slug,
                'error' => $e->getMessage()
            ]);

            flash('error', 'Failed to update project. Please try again.');
            return $this->redirect($response, "/projects/{$slug}/edit");
        }
    }

    public function delete(Request $request, Response $response, array $args): Response
    {
        $slug = $args['slug'] ?? null;
        $user = auth();

        $project = Project::where('slug', $slug)
            ->where('user_id', $user->id)
            ->first();

        if (!$project) {
            flash('error', 'Project not found.');
            return $this->redirect($response, '/projects');
        }

        try {
            $projectName = $project->name;
            $project->delete();

            flash('success', "Project '{$projectName}' deleted successfully!");
            return $this->redirect($response, '/projects');

        } catch (\Exception $e) {
            log_error('Failed to delete project', [
                'project_slug' => $slug,
                'error' => $e->getMessage()
            ]);

            flash('error', 'Failed to delete project. Please try again.');
            return $this->redirect($response, '/projects');
        }
    }
    /**
     * Archive a project
     */
    public function archive(Request $request, Response $response, array $args): Response
    {
        $slug = $args['slug'] ?? null;
        $data = $request->getParsedBody();
        
        // 🔐 CSRF Protection
        if (!verify_csrf($data['csrf_token'] ?? '')) {
            flash('error', 'Invalid request. Please try again.');
            return $this->redirect($response, '/projects');
        }

        $user = auth();
        $project = Project::where('slug', $slug)
            ->where('user_id', $user->id)
            ->first();

        if (!$project) {
            flash('error', 'Project not found.');
            return $this->redirect($response, '/projects');
        }

        try {
            $project->update([
                'status' => 'archived'
            ]);

            flash('success', "Project '{$project->name}' archived successfully!");
            return $this->redirect($response, '/projects');

        } catch (\Exception $e) {
            log_error('Failed to archive project', [
                'project_slug' => $slug,
                'error' => $e->getMessage()
            ]);

            flash('error', 'Failed to archive project. Please try again.');
            return $this->redirect($response, "/projects/{$slug}");
        }
    }

    /**
     * Restore an archived project
     */
    public function restore(Request $request, Response $response, array $args): Response
    {
        $slug = $args['slug'] ?? null;
        $data = $request->getParsedBody();
        
        // 🔐 CSRF Protection
        if (!verify_csrf($data['csrf_token'] ?? '')) {
            flash('error', 'Invalid request. Please try again.');
            return $this->redirect($response, '/projects');
        }

        $user = auth();
        $project = Project::where('slug', $slug)
            ->where('user_id', $user->id)
            ->first();

        if (!$project) {
            flash('error', 'Project not found.');
            return $this->redirect($response, '/projects');
        }

        try {
            $project->update([
                'status' => 'active',
                'started_at' => $project->started_at ?? Carbon::now()
            ]);

            flash('success', "Project '{$project->name}' restored successfully!");
            return $this->redirect($response, "/projects/{$slug}");

        } catch (\Exception $e) {
            log_error('Failed to restore project', [
                'project_slug' => $slug,
                'error' => $e->getMessage()
            ]);

            flash('error', 'Failed to restore project. Please try again.');
            return $this->redirect($response, '/projects');
        }
    }

    /**
     * Pause a project
     */
    public function pause(Request $request, Response $response, array $args): Response
    {
        $slug = $args['slug'] ?? null;
        $data = $request->getParsedBody();
        
        // 🔐 CSRF Protection
        if (!verify_csrf($data['csrf_token'] ?? '')) {
            flash('error', 'Invalid request. Please try again.');
            return $this->redirect($response, '/projects');
        }

        $user = auth();
        $project = Project::where('slug', $slug)
            ->where('user_id', $user->id)
            ->first();

        if (!$project) {
            flash('error', 'Project not found.');
            return $this->redirect($response, '/projects');
        }

        if ($project->status === 'paused') {
            flash('error', 'Project is already paused.');
            return $this->redirect($response, "/projects/{$slug}");
        }

        try {
            $project->update([
                'status' => 'paused'
            ]);

            flash('success', "Project '{$project->name}' paused successfully!");
            return $this->redirect($response, "/projects/{$slug}");

        } catch (\Exception $e) {
            log_error('Failed to pause project', [
                'project_slug' => $slug,
                'error' => $e->getMessage()
            ]);

            flash('error', 'Failed to pause project. Please try again.');
            return $this->redirect($response, "/projects/{$slug}");
        }
    }

    /**
     * Resume a paused project
     */
    public function resume(Request $request, Response $response, array $args): Response
    {
        $slug = $args['slug'] ?? null;
        $data = $request->getParsedBody();
        
        // 🔐 CSRF Protection
        if (!verify_csrf($data['csrf_token'] ?? '')) {
            flash('error', 'Invalid request. Please try again.');
            return $this->redirect($response, '/projects');
        }

        $user = auth();
        $project = Project::where('slug', $slug)
            ->where('user_id', $user->id)
            ->first();

        if (!$project) {
            flash('error', 'Project not found.');
            return $this->redirect($response, '/projects');
        }

        if ($project->status !== 'paused') {
            flash('error', 'Project is not paused.');
            return $this->redirect($response, "/projects/{$slug}");
        }

        try {
            $project->update([
                'status' => 'active'
            ]);

            flash('success', "Project '{$project->name}' resumed successfully!");
            return $this->redirect($response, "/projects/{$slug}");

        } catch (\Exception $e) {
            log_error('Failed to resume project', [
                'project_slug' => $slug,
                'error' => $e->getMessage()
            ]);

            flash('error', 'Failed to resume project. Please try again.');
            return $this->redirect($response, "/projects/{$slug}");
        }
    }

    /**
     * Mark project as completed
     */
    public function complete(Request $request, Response $response, array $args): Response
    {
        $slug = $args['slug'] ?? null;
        $data = $request->getParsedBody();
        
        // 🔐 CSRF Protection
        if (!verify_csrf($data['csrf_token'] ?? '')) {
            flash('error', 'Invalid request. Please try again.');
            return $this->redirect($response, '/projects');
        }

        $user = auth();
        $project = Project::where('slug', $slug)
            ->where('user_id', $user->id)
            ->first();

        if (!$project) {
            flash('error', 'Project not found.');
            return $this->redirect($response, '/projects');
        }

        if ($project->status === 'completed') {
            flash('error', 'Project is already completed.');
            return $this->redirect($response, "/projects/{$slug}");
        }

        try {
            $project->update([
                'status' => 'completed',
                'completed_at' => Carbon::now()
            ]);

            flash('success', "Project '{$project->name}' marked as completed! 🎉");
            return $this->redirect($response, "/projects/{$slug}");

        } catch (\Exception $e) {
            log_error('Failed to complete project', [
                'project_slug' => $slug,
                'error' => $e->getMessage()
            ]);

            flash('error', 'Failed to complete project. Please try again.');
            return $this->redirect($response, "/projects/{$slug}");
        }
    }
}