<?php
// app/Views/admin/projects/user-projects.php
?>
<div class="p-6 max-w-7xl mx-auto">
  <!-- Header -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
      <div class="breadcrumbs text-sm mb-2">
        <ul>
          <li><a href="/admin/dashboard"><i class="fas fa-home"></i></a></li>
          <li><a href="/admin/users">Gebruikers</a></li>
          <li><?= htmlspecialchars($user->profile->display_name ?? $user->email) ?></li>
          <li>Projecten</li>
        </ul>
      </div>
      <h1 class="text-3xl font-bold flex items-center gap-2">
        <i class="fas fa-project-diagram text-primary"></i>
        Projecten van <?= htmlspecialchars($user->profile->display_name ?? $user->email) ?>
      </h1>
      <p class="text-sm text-base-content/60 mt-1">
        Beheer alle projecten van deze gebruiker
      </p>
    </div>
    <div class="flex gap-2">
      <a href="/admin/users/edit/<?= $user->id ?>" class="btn btn-ghost gap-2">
        <i class="fas fa-arrow-left"></i>
        Terug naar gebruiker
      </a>
      <a href="/admin/users/<?= $user->id ?>/projects/create" class="btn btn-primary gap-2">
        <i class="fas fa-plus"></i>
        Nieuw project
      </a>
    </div>
  </div>

  <!-- User Info Card -->
  <div class="bg-base-100 shadow-lg rounded-lg p-4 mb-6">
    <div class="flex items-center gap-4">
      <div class="avatar placeholder">
        <div class="bg-primary text-primary-content rounded-full w-16">
          <span class="text-2xl">
            <?= strtoupper(substr($user->email, 0, 2)) ?>
          </span>
        </div>
      </div>
      <div class="flex-1">
        <h3 class="text-xl font-bold"><?= htmlspecialchars($user->profile->display_name ?? $user->email) ?></h3>
        <p class="text-sm opacity-60"><?= htmlspecialchars($user->email) ?></p>
      </div>
      <div class="stats shadow">
        <div class="stat place-items-center">
          <div class="stat-title">Totaal projecten</div>
          <div class="stat-value text-primary"><?= $projects->count() ?></div>
        </div>
        <div class="stat place-items-center">
          <div class="stat-title">Actief</div>
          <div class="stat-value text-success"><?= $projects->where('status', 'active')->count() ?></div>
        </div>
        <div class="stat place-items-center">
          <div class="stat-title">Voltooid</div>
          <div class="stat-value text-info"><?= $projects->where('status', 'completed')->count() ?></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Filters -->
  <div class="bg-base-100 shadow-lg rounded-lg p-4 mb-6">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
      <!-- Search -->
      <div class="form-control">
        <label class="label">
          <span class="label-text">Zoeken</span>
        </label>
        <input 
          type="text" 
          name="search" 
          placeholder="Projectnaam..." 
          class="input input-bordered"
          value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
        />
      </div>

      <!-- Status Filter -->
      <div class="form-control">
        <label class="label">
          <span class="label-text">Status</span>
        </label>
        <select name="status" class="select select-bordered">
          <option value="">Alle statussen</option>
          <option value="active" <?= ($_GET['status'] ?? '') === 'active' ? 'selected' : '' ?>>Actief</option>
          <option value="paused" <?= ($_GET['status'] ?? '') === 'paused' ? 'selected' : '' ?>>Gepauzeerd</option>
          <option value="completed" <?= ($_GET['status'] ?? '') === 'completed' ? 'selected' : '' ?>>Voltooid</option>
          <option value="archived" <?= ($_GET['status'] ?? '') === 'archived' ? 'selected' : '' ?>>Gearchiveerd</option>
        </select>
      </div>

      <!-- Priority Filter -->
      <div class="form-control">
        <label class="label">
          <span class="label-text">Prioriteit</span>
        </label>
        <select name="priority" class="select select-bordered">
          <option value="">Alle prioriteiten</option>
          <option value="urgent" <?= ($_GET['priority'] ?? '') === 'urgent' ? 'selected' : '' ?>>Urgent</option>
          <option value="high" <?= ($_GET['priority'] ?? '') === 'high' ? 'selected' : '' ?>>Hoog</option>
          <option value="medium" <?= ($_GET['priority'] ?? '') === 'medium' ? 'selected' : '' ?>>Gemiddeld</option>
          <option value="low" <?= ($_GET['priority'] ?? '') === 'low' ? 'selected' : '' ?>>Laag</option>
        </select>
      </div>

      <!-- Sort -->
      <div class="form-control">
        <label class="label">
          <span class="label-text">Sorteer op</span>
        </label>
        <div class="flex gap-2">
          <select name="sort" class="select select-bordered flex-1">
            <option value="created_desc">Nieuwste eerst</option>
            <option value="created_asc">Oudste eerst</option>
            <option value="name_asc">Naam (A-Z)</option>
            <option value="name_desc">Naam (Z-A)</option>
          </select>
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-filter"></i>
          </button>
        </div>
      </div>
    </form>
  </div>

  <!-- Projects Grid -->
  <?php if ($projects->isEmpty()): ?>
    <div class="bg-base-100 shadow-lg rounded-lg p-12 text-center">
      <i class="fas fa-folder-open text-6xl text-base-content/20 mb-4"></i>
      <h3 class="text-xl font-bold mb-2">Nog geen projecten</h3>
      <p class="text-base-content/60 mb-4">Deze gebruiker heeft nog geen projecten aangemaakt.</p>
      <a href="/admin/users/<?= $user->id ?>/projects/create" class="btn btn-primary gap-2">
        <i class="fas fa-plus"></i>
        Eerste project aanmaken
      </a>
    </div>
  <?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
      <?php foreach ($projects as $project): ?>
        <div class="card bg-base-100 shadow-lg hover:shadow-xl transition-shadow">
          <div class="card-body">
            <!-- Project Header -->
            <div class="flex justify-between items-start mb-2">
              <h3 class="card-title text-lg">
                <?= htmlspecialchars($project->name) ?>
              </h3>
              <div class="dropdown dropdown-end">
                <label tabindex="0" class="btn btn-ghost btn-xs btn-circle">
                  <i class="fas fa-ellipsis-v"></i>
                </label>
                <ul tabindex="0" class="dropdown-content z-[1] menu p-2 shadow bg-base-100 rounded-box w-52">
                  <li><a href="/admin/projects/edit/<?= $project->id ?>"><i class="fas fa-edit"></i> Bewerken</a></li>
                  <li><a onclick="deleteProject(<?= $project->id ?>)" class="text-error"><i class="fas fa-trash"></i> Verwijderen</a></li>
                </ul>
              </div>
            </div>

            <!-- Status & Priority Badges -->
            <div class="flex gap-2 mb-3">
              <span class="badge <?= $project->getStatusBadgeClass() ?>">
                <?= ucfirst($project->status) ?>
              </span>
              <span class="badge <?= $project->getPriorityBadgeClass() ?>">
                <?= ucfirst($project->priority) ?>
              </span>
            </div>

            <!-- Description -->
            <?php if ($project->description): ?>
              <p class="text-sm text-base-content/70 mb-4 line-clamp-2">
                <?= htmlspecialchars($project->description) ?>
              </p>
            <?php endif; ?>

            <!-- Dates -->
            <div class="space-y-1 text-xs text-base-content/60">
              <?php if ($project->started_at): ?>
                <div class="flex items-center gap-2">
                  <i class="fas fa-play-circle w-4"></i>
                  <span>Gestart: <?= $project->started_at->format('d-m-Y') ?></span>
                </div>
              <?php endif; ?>
              
              <?php if ($project->completed_at): ?>
                <div class="flex items-center gap-2">
                  <i class="fas fa-check-circle w-4"></i>
                  <span>Voltooid: <?= $project->completed_at->format('d-m-Y') ?></span>
                </div>
              <?php endif; ?>

              <?php if ($project->started_at): ?>
                <div class="flex items-center gap-2">
                  <i class="fas fa-clock w-4"></i>
                  <span>Duur: <?= $project->getDuration() ?></span>
                </div>
              <?php endif; ?>
            </div>

            <!-- Actions -->
            <div class="card-actions justify-end mt-4">
              <a href="/admin/projects/edit/<?= $project->id ?>" class="btn btn-sm btn-primary gap-2">
                <i class="fas fa-edit"></i>
                Bewerken
              </a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Bulk Actions (if needed) -->
    <div class="bg-base-100 shadow-lg rounded-lg p-4">
      <div class="flex justify-between items-center">
        <span class="text-sm font-medium">Bulk acties:</span>
        <div class="flex gap-2">
          <button onclick="bulkChangeStatus('active')" class="btn btn-sm btn-success gap-2">
            <i class="fas fa-play"></i> Activeren
          </button>
          <button onclick="bulkChangeStatus('paused')" class="btn btn-sm btn-warning gap-2">
            <i class="fas fa-pause"></i> Pauzeren
          </button>
          <button onclick="bulkChangeStatus('completed')" class="btn btn-sm btn-info gap-2">
            <i class="fas fa-check"></i> Voltooien
          </button>
        </div>
      </div>
    </div>
  <?php endif; ?>
</div>

<script>
function deleteProject(projectId) {
  if (!confirm('Weet je zeker dat je dit project wilt verwijderen?')) return;
  
  fetch(`/admin/projects/delete/${projectId}`, {
    method: 'DELETE',
    headers: {'Content-Type': 'application/json'}
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      location.reload();
    } else {
      alert('Er ging iets mis: ' + data.message);
    }
  });
}

function bulkChangeStatus(status) {
  // Implementation for bulk actions
  console.log('Bulk change to:', status);
}
</script>