<div class="container mx-auto px-4 py-8 max-w-7xl">
  
  <!-- Page Header -->
  <div class="mb-8">
    <div class="flex items-center gap-3 mb-3">
      <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
        </svg>
      </div>
      <div>
        <h1 class="text-3xl font-bold text-base-content">Projects</h1>
        <p class="text-base-content/60">Manage your SEO, GEO and AI campaigns in one place</p>
      </div>
    </div>
  </div>

  <!-- Flash Messages -->
  <?php if ($success = flash('success')): ?>
    <div class="alert alert-success shadow-lg mb-6">
      <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      <span><?= htmlspecialchars($success) ?></span>
    </div>
  <?php endif; ?>

  <?php if ($error = flash('error')): ?>
    <div class="alert alert-error shadow-lg mb-6">
      <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      <span><?= htmlspecialchars($error) ?></span>
    </div>
  <?php endif; ?>

  <!-- Stats Overview -->
  <?php if (!empty($projects) && $projects->count() > 0): ?>
    <div class="stats stats-vertical lg:stats-horizontal shadow mb-8 w-full">
      <div class="stat">
        <div class="stat-figure text-primary">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
        </div>
        <div class="stat-title">Total Projects</div>
        <div class="stat-value text-primary"><?= $projects->count() ?></div>
        <div class="stat-desc">All campaigns combined</div>
      </div>
      
      <div class="stat">
        <div class="stat-figure text-success">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <div class="stat-title">Active</div>
        <div class="stat-value text-success">
          <?= $projects->where('status', 'active')->count() ?>
        </div>
        <div class="stat-desc">Currently running</div>
      </div>
      
      <div class="stat">
        <div class="stat-figure text-warning">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <div class="stat-title">Pending</div>
        <div class="stat-value text-warning">
          <?= $projects->where('status', 'pending')->count() ?>
        </div>
        <div class="stat-desc">Awaiting start</div>
      </div>
    </div>
  <?php endif; ?>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Create Project Form -->
    <div class="lg:col-span-1">
      <div class="card bg-base-100 shadow-xl sticky top-4">
        <div class="card-body">
          <h2 class="card-title">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Create New Project
          </h2>
          
          <form method="POST" action="<?= url('/projects/create') ?>" class="space-y-4">
            <?= csrf_field() ?>
            
            <!-- Project Name -->
            <div class="form-control">
              <label class="label">
                <span class="label-text font-semibold">Project Name</span>
                <span class="label-text-alt text-error">*</span>
              </label>
              <input 
                type="text" 
                name="name" 
                placeholder="e.g. Scooter SEO Campaign" 
                class="input input-bordered w-full" 
                required
                value="<?= htmlspecialchars(old('name')) ?>"
              />
            </div>

            <!-- Description -->
            <div class="form-control">
              <label class="label">
                <span class="label-text font-semibold">Description</span>
                <span class="label-text-alt">Optional</span>
              </label>
              <textarea 
                name="description" 
                class="textarea textarea-bordered h-24" 
                placeholder="Brief description of your project goals..."
              ><?= htmlspecialchars(old('description')) ?></textarea>
            </div>

            <!-- Project Type (Optional enhancement) -->
            <div class="form-control">
              <label class="label">
                <span class="label-text font-semibold">Project Type</span>
              </label>
              <select name="type" class="select select-bordered w-full">
                <option value="seo">SEO Campaign</option>
                <option value="geo">GEO Campaign</option>
                <option value="ai">AI Campaign</option>
                <option value="mixed">Mixed Campaign</option>
              </select>
            </div>

            <!-- Submit Button -->
            <div class="card-actions justify-end mt-6">
              <button type="submit" class="btn btn-primary btn-block">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Create Project
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Projects List -->
    <div class="lg:col-span-2">
      <?php if (!empty($projects) && $projects->count() > 0): ?>
        
        <!-- Search & Filter Bar -->
        <div class="flex flex-col sm:flex-row gap-4 mb-6">
          <div class="form-control flex-1">
            <div class="input-group">
              <input type="text" id="searchProjects" placeholder="Search projects..." class="input input-bordered w-full" />
              <button class="btn btn-square">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
              </button>
            </div>
          </div>
          
          <select class="select select-bordered" id="filterStatus">
            <option value="">All Status</option>
            <option value="active">Active</option>
            <option value="pending">Pending</option>
            <option value="completed">Completed</option>
            <option value="archived">Archived</option>
          </select>
        </div>

        <h2 class="text-2xl font-bold mb-4">Your Projects</h2>
        
        <div class="space-y-4" id="projectsList">
          <?php foreach ($projects as $project): ?>
            <div class="card bg-base-100 shadow-lg hover:shadow-xl transition-shadow project-card" data-status="<?= htmlspecialchars($project->status) ?>">
              <div class="card-body">
                <div class="flex items-start justify-between">
                  <div class="flex-1">
                    <h3 class="card-title">
                      <?= htmlspecialchars($project->name) ?>
                      <?php
                        $statusColors = [
                          'active' => 'badge-success',
                          'pending' => 'badge-warning',
                          'completed' => 'badge-info',
                          'archived' => 'badge-ghost'
                        ];
                        $badgeClass = $statusColors[$project->status] ?? 'badge-ghost';
                      ?>
                      <span class="badge <?= $badgeClass ?>"><?= ucfirst($project->status) ?></span>
                    </h3>
                    <p class="text-base-content/70 mt-2">
                      <?= htmlspecialchars($project->description ?: 'No description provided.') ?>
                    </p>
                  </div>

                  <!-- Actions Dropdown -->
                  <div class="dropdown dropdown-end">
                    <label tabindex="0" class="btn btn-ghost btn-sm btn-circle">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                      </svg>
                    </label>
                    <ul tabindex="0" class="dropdown-content z-[1] menu p-2 shadow-lg bg-base-100 rounded-box w-52">
                      <li>
                        <a href="<?= url("/projects/{$project->slug}") ?>">
                          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                          </svg>
                          View Details
                        </a>
                      </li>
                      <li>
                        <a href="<?= url("/projects/{$project->slug}/edit") ?>">
                          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                          </svg>
                          Edit Project
                        </a>
                      </li>
                      
                      <li class="divider"></li>
                      
                      <!-- Status Actions -->
                      <?php if ($project->status === 'active'): ?>
                        <li>
                          <form method="POST" action="<?= url("/projects/{$project->slug}/pause") ?>" style="margin: 0;">
                            <?= csrf_field() ?>
                            <button type="submit" class="w-full text-left">
                              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                              </svg>
                              Pause Project
                            </button>
                          </form>
                        </li>
                      <?php elseif ($project->status === 'paused'): ?>
                        <li>
                          <form method="POST" action="<?= url("/projects/{$project->slug}/resume") ?>" style="margin: 0;">
                            <?= csrf_field() ?>
                            <button type="submit" class="w-full text-left">
                              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                              </svg>
                              Resume Project
                            </button>
                          </form>
                        </li>
                      <?php endif; ?>
                      
                      <?php if ($project->status !== 'completed'): ?>
                        <li>
                          <form method="POST" action="<?= url("/projects/{$project->slug}/complete") ?>" style="margin: 0;">
                            <?= csrf_field() ?>
                            <button type="submit" class="w-full text-left text-success">
                              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                              </svg>
                              Mark as Complete
                            </button>
                          </form>
                        </li>
                      <?php endif; ?>
                      
                      <?php if ($project->status !== 'archived'): ?>
                        <li>
                          <form method="POST" action="<?= url("/projects/{$project->slug}/archive") ?>" style="margin: 0;">
                            <?= csrf_field() ?>
                            <button type="submit" class="w-full text-left">
                              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                              </svg>
                              Archive Project
                            </button>
                          </form>
                        </li>
                      <?php else: ?>
                        <li>
                          <form method="POST" action="<?= url("/projects/{$project->slug}/restore") ?>" style="margin: 0;">
                            <?= csrf_field() ?>
                            <button type="submit" class="w-full text-left text-info">
                              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                              </svg>
                              Restore Project
                            </button>
                          </form>
                        </li>
                      <?php endif; ?>
                      
                      <li class="divider"></li>
                      
                      <li>
                        <a href="<?= url("/projects/{$project->slug}/delete") ?>" class="text-error" onclick="return confirm('Are you sure you want to delete this project?')">
                          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                          </svg>
                          Delete
                        </a>
                      </li>
                    </ul>
                  </div>
                </div>

                <div class="flex items-center gap-4 mt-4 text-sm text-base-content/60">
                  <div class="flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span>Created: <?= date('M d, Y', strtotime($project->created_at)) ?></span>
                  </div>
                  <?php if (isset($project->type)): ?>
                    <div class="badge badge-outline"><?= strtoupper($project->type) ?></div>
                  <?php endif; ?>
                </div>

                <!-- Progress bar (optional) -->
                <?php if (isset($project->progress)): ?>
                  <div class="mt-4">
                    <div class="flex justify-between text-xs mb-1">
                      <span>Progress</span>
                      <span><?= $project->progress ?>%</span>
                    </div>
                    <progress class="progress progress-primary w-full" value="<?= $project->progress ?>" max="100"></progress>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

      <?php else: ?>
        
        <!-- Empty State -->
        <div class="card bg-base-100 shadow-xl">
          <div class="card-body items-center text-center py-16">
            <div class="w-24 h-24 rounded-full bg-base-200 flex items-center justify-center mb-4">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-base-content/30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold mb-2">No Projects Yet</h3>
            <p class="text-base-content/60 mb-6">Create your first project to start managing your SEO campaigns</p>
            <button class="btn btn-primary" onclick="document.querySelector('input[name=name]').focus()">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
              </svg>
              Create Your First Project
            </button>
          </div>
        </div>

      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Search & Filter JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  const searchInput = document.getElementById('searchProjects');
  const filterStatus = document.getElementById('filterStatus');
  const projectCards = document.querySelectorAll('.project-card');

  function filterProjects() {
    const searchTerm = searchInput?.value.toLowerCase() || '';
    const statusFilter = filterStatus?.value || '';

    projectCards.forEach(card => {
      const projectName = card.querySelector('.card-title')?.textContent.toLowerCase() || '';
      const projectStatus = card.dataset.status || '';
      
      const matchesSearch = projectName.includes(searchTerm);
      const matchesStatus = !statusFilter || projectStatus === statusFilter;
      
      card.style.display = (matchesSearch && matchesStatus) ? 'block' : 'none';
    });
  }

  searchInput?.addEventListener('input', filterProjects);
  filterStatus?.addEventListener('change', filterProjects);
});
</script>

<style>
@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.project-card {
  animation: fadeIn 0.3s ease-out;
}

.alert {
  animation: fadeIn 0.3s ease-out;
}
</style>