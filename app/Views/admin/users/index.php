<div class="p-6 max-w-7xl mx-auto">
  <!-- Header Section -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
      <h1 class="text-3xl font-bold flex items-center gap-2">
        <i class="fas fa-users text-primary"></i>
        Gebruikersbeheer
      </h1>
      <p class="text-sm text-base-content/60 mt-1">
        Beheer alle gebruikers en hun rechten
      </p>
    </div>
    <a href="/admin/users/create" class="btn btn-primary gap-2">
      <i class="fas fa-user-plus"></i>
      Nieuwe gebruiker
    </a>
  </div>

  <!-- Stats Cards -->
  <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="stat bg-base-100 rounded-lg shadow">
      <div class="stat-figure text-primary">
        <i class="fas fa-users text-3xl"></i>
      </div>
      <div class="stat-title">Totaal gebruikers</div>
      <div class="stat-value text-primary"><?= $users->count() ?></div>
    </div>
    
    <div class="stat bg-base-100 rounded-lg shadow">
      <div class="stat-figure text-success">
        <i class="fas fa-check-circle text-3xl"></i>
      </div>
      <div class="stat-title">Actief</div>
      <div class="stat-value text-success">
        <?= $users->where('status', 'active')->count() ?>
      </div>
    </div>
    
    <div class="stat bg-base-100 rounded-lg shadow">
      <div class="stat-figure text-warning">
        <i class="fas fa-clock text-3xl"></i>
      </div>
      <div class="stat-title">Pending</div>
      <div class="stat-value text-warning">
        <?= $users->where('status', 'pending')->count() ?>
      </div>
    </div>
    
    <div class="stat bg-base-100 rounded-lg shadow">
      <div class="stat-figure text-error">
        <i class="fas fa-ban text-3xl"></i>
      </div>
      <div class="stat-title">Geblokkeerd</div>
      <div class="stat-value text-error">
        <?= $users->where('status', 'banned')->count() ?>
      </div>
    </div>
  </div>

  <!-- Filters & Search -->
  <div class="bg-base-100 shadow-lg rounded-lg p-4 mb-6">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
      <!-- Search -->
      <div class="form-control">
        <label class="label">
          <span class="label-text">Zoeken</span>
        </label>
        <div class="input-group">
          <input 
            type="text" 
            name="search" 
            placeholder="Email of naam..." 
            class="input input-bordered w-full"
            value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
          />
          <button type="submit" class="btn btn-square btn-primary">
            <i class="fas fa-search"></i>
          </button>
        </div>
      </div>

      <!-- Role Filter -->
      <div class="form-control">
        <label class="label">
          <span class="label-text">Rol</span>
        </label>
        <select name="role" class="select select-bordered w-full">
          <option value="">Alle rollen</option>
          <option value="admin" <?= ($_GET['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Administrator</option>
          <option value="dev" <?= ($_GET['role'] ?? '') === 'dev' ? 'selected' : '' ?>>Developer</option>
          <option value="support" <?= ($_GET['role'] ?? '') === 'support' ? 'selected' : '' ?>>Support</option>
          <option value="user" <?= ($_GET['role'] ?? '') === 'user' ? 'selected' : '' ?>>Gebruiker</option>
        </select>
      </div>

      <!-- Status Filter -->
      <div class="form-control">
        <label class="label">
          <span class="label-text">Status</span>
        </label>
        <select name="status" class="select select-bordered w-full">
          <option value="">Alle statussen</option>
          <option value="active" <?= ($_GET['status'] ?? '') === 'active' ? 'selected' : '' ?>>Actief</option>
          <option value="pending" <?= ($_GET['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
          <option value="inactive" <?= ($_GET['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactief</option>
          <option value="banned" <?= ($_GET['status'] ?? '') === 'banned' ? 'selected' : '' ?>>Geblokkeerd</option>
        </select>
      </div>

      <!-- Sort -->
      <div class="form-control">
        <label class="label">
          <span class="label-text">Sorteer op</span>
        </label>
        <select name="sort" class="select select-bordered w-full">
          <option value="created_desc" <?= ($_GET['sort'] ?? '') === 'created_desc' ? 'selected' : '' ?>>Nieuwste eerst</option>
          <option value="created_asc" <?= ($_GET['sort'] ?? '') === 'created_asc' ? 'selected' : '' ?>>Oudste eerst</option>
          <option value="email_asc" <?= ($_GET['sort'] ?? '') === 'email_asc' ? 'selected' : '' ?>>Email (A-Z)</option>
          <option value="email_desc" <?= ($_GET['sort'] ?? '') === 'email_desc' ? 'selected' : '' ?>>Email (Z-A)</option>
        </select>
      </div>
    </form>
  </div>

  <!-- Users Table -->
  <div class="overflow-x-auto bg-base-100 shadow-lg rounded-lg">
    <table class="table table-zebra w-full">
      <thead>
        <tr class="bg-base-200">
          <th class="w-16">
            <label>
              <input type="checkbox" class="checkbox checkbox-sm" id="select-all" />
            </label>
          </th>
          <th>Gebruiker</th>
          <th>Rol</th>
          <th>Status</th>
          <th>Email verificatie</th>
          <th>Laatste login</th>
          <th>Aangemaakt</th>
          <th class="text-right">Acties</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($users->isEmpty()): ?>
          <tr>
            <td colspan="8" class="text-center py-8 text-base-content/60">
              <i class="fas fa-inbox text-4xl mb-2 block"></i>
              Geen gebruikers gevonden
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($users as $u): ?>
            <tr class="hover">
              <td>
                <label>
                  <input type="checkbox" class="checkbox checkbox-sm user-checkbox" value="<?= $u->id ?>" />
                </label>
              </td>
              <td>
                <div class="flex items-center gap-3">
                  <div class="avatar placeholder">
                    <div class="bg-primary text-primary-content rounded-full w-10">
                      <span class="text-sm">
                        <?= strtoupper(substr($u->email, 0, 2)) ?>
                      </span>
                    </div>
                  </div>
                  <div>
                    <div class="font-bold"><?= htmlspecialchars($u->profile->display_name ?? $u->email) ?></div>
                    <div class="text-sm opacity-60"><?= htmlspecialchars($u->email) ?></div>
                  </div>
                </div>
              </td>
              <td>
                <?php
                $roleBadgeClass = match($u->role?->slug ?? 'user') {
                  'admin' => 'badge-primary',
                  'dev' => 'badge-secondary',
                  'support' => 'badge-accent',
                  default => 'badge-ghost'
                };
                ?>
                <span class="badge <?= $roleBadgeClass ?> gap-2">
                  <i class="fas fa-shield-alt text-xs"></i>
                  <?= htmlspecialchars($u->role?->name ?? 'Gebruiker') ?>
                </span>
              </td>
              <td>
                <?php
                $statusConfig = [
                  'active' => ['class' => 'badge-success', 'icon' => 'check-circle', 'text' => 'Actief'],
                  'pending' => ['class' => 'badge-warning', 'icon' => 'clock', 'text' => 'Wacht op verificatie'],
                  'inactive' => ['class' => 'badge-ghost', 'icon' => 'pause-circle', 'text' => 'Inactief'],
                  'banned' => ['class' => 'badge-error', 'icon' => 'ban', 'text' => 'Geblokkeerd']
                ];
                $config = $statusConfig[$u->status] ?? $statusConfig['inactive'];
                ?>
                <span class="badge <?= $config['class'] ?> gap-2">
                  <i class="fas fa-<?= $config['icon'] ?> text-xs"></i>
                  <?= $config['text'] ?>
                </span>
              </td>
              <td>
                <?php if ($u->email_verified ?? false): ?>
                  <div class="tooltip" data-tip="Geverifieerd op <?= isset($u->email_verified_at) ? date('d-m-Y', strtotime($u->email_verified_at)) : 'N/A' ?>">
                    <span class="badge badge-success gap-2">
                      <i class="fas fa-check"></i>
                      Verified
                    </span>
                  </div>
                <?php else: ?>
                  <span class="badge badge-warning gap-2">
                    <i class="fas fa-exclamation-triangle"></i>
                    Niet geverifieerd
                  </span>
                <?php endif; ?>
              </td>
              <td>
                <?php if (isset($u->profile->last_login_at) && $u->profile->last_login_at): ?>
                  <div class="tooltip" data-tip="IP: <?= htmlspecialchars($u->profile->last_login_ip ?? 'N/A') ?>">
                    <span class="text-sm">
                      <i class="fas fa-clock text-xs mr-1"></i>
                      <?= date('d-m-Y H:i', strtotime($u->profile->last_login_at)) ?>
                    </span>
                  </div>
                <?php else: ?>
                  <span class="text-sm text-base-content/40">Nooit ingelogd</span>
                <?php endif; ?>
              </td>
              <td>
                <span class="text-sm">
                  <?= date('d-m-Y', strtotime($u->created_at)) ?>
                </span>
              </td>
              <td>
                <div class="flex justify-end gap-1">
                  <!-- View Profile -->
                  <div class="tooltip" data-tip="Profiel bekijken">
                    <a href="/admin/users/view/<?= $u->id ?>" class="btn btn-xs btn-ghost">
                      <i class="fas fa-eye"></i>
                    </a>
                  </div>

                  <!-- Edit -->
                  <div class="tooltip" data-tip="Bewerken">
                    <a href="/admin/users/edit/<?= $u->id ?>" class="btn btn-xs btn-primary">
                      <i class="fas fa-edit"></i>
                    </a>
                  </div>

                  <!-- Toggle Status -->
                  <?php if ($u->status === 'active'): ?>
                    <div class="tooltip" data-tip="Deactiveren">
                      <button 
                        onclick="toggleUserStatus(<?= $u->id ?>, 'banned')" 
                        class="btn btn-xs btn-warning">
                        <i class="fas fa-lock"></i>
                      </button>
                    </div>
                  <?php elseif ($u->status === 'banned'): ?>
                    <div class="tooltip" data-tip="Activeren">
                      <button 
                        onclick="toggleUserStatus(<?= $u->id ?>, 'active')" 
                        class="btn btn-xs btn-success">
                        <i class="fas fa-unlock"></i>
                      </button>
                    </div>
                  <?php endif; ?>

                  <!-- Resend Verification -->
                  <?php if (!($u->email_verified ?? false)): ?>
                    <div class="tooltip" data-tip="Verificatie opnieuw sturen">
                      <button 
                        onclick="resendVerification(<?= $u->id ?>)" 
                        class="btn btn-xs btn-info">
                        <i class="fas fa-envelope"></i>
                      </button>
                    </div>
                  <?php endif; ?>

                  <!-- More Actions Dropdown -->
                  <div class="dropdown dropdown-end">
                    <label tabindex="0" class="btn btn-xs btn-ghost">
                      <i class="fas fa-ellipsis-v"></i>
                    </label>
                    <ul tabindex="0" class="dropdown-content z-[1] menu p-2 shadow bg-base-100 rounded-box w-52">
                      <li>
                        <a href="/admin/users/permissions/<?= $u->id ?>">
                          <i class="fas fa-key"></i>
                          Rechten beheren
                        </a>
                      </li>
                      <li>
                        <a href="/admin/users/activity/<?= $u->id ?>">
                          <i class="fas fa-history"></i>
                          Activiteit
                        </a>
                      </li>
                      <li>
                        <a onclick="loginAsUser(<?= $u->id ?>)">
                          <i class="fas fa-user-secret"></i>
                          Login als gebruiker
                        </a>
                      </li>
                      <li class="border-t mt-1 pt-1">
                        <a onclick="deleteUser(<?= $u->id ?>)" class="text-error">
                          <i class="fas fa-trash"></i>
                          Verwijderen
                        </a>
                      </li>
                    </ul>
                  </div>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Bulk Actions Bar (shown when items selected) -->
  <div id="bulk-actions" class="hidden fixed bottom-6 left-1/2 -translate-x-1/2 bg-base-300 shadow-2xl rounded-box p-4 z-50">
    <div class="flex items-center gap-4">
      <span class="text-sm font-medium">
        <span id="selected-count">0</span> geselecteerd
      </span>
      <div class="divider divider-horizontal"></div>
      <button onclick="bulkAction('activate')" class="btn btn-sm btn-success gap-2">
        <i class="fas fa-check"></i>
        Activeren
      </button>
      <button onclick="bulkAction('deactivate')" class="btn btn-sm btn-warning gap-2">
        <i class="fas fa-ban"></i>
        Deactiveren
      </button>
      <button onclick="bulkAction('delete')" class="btn btn-sm btn-error gap-2">
        <i class="fas fa-trash"></i>
        Verwijderen
      </button>
      <button onclick="clearSelection()" class="btn btn-sm btn-ghost">
        <i class="fas fa-times"></i>
      </button>
    </div>
  </div>

  <!-- Pagination -->
  <?php if (isset($pagination) && $pagination['total_pages'] > 1): ?>
    <div class="flex justify-center mt-6">
      <div class="join">
        <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
          <a 
            href="?page=<?= $i ?>" 
            class="join-item btn <?= $pagination['current_page'] == $i ? 'btn-active' : '' ?>">
            <?= $i ?>
          </a>
        <?php endfor; ?>
      </div>
    </div>
  <?php endif; ?>
</div>

<script>
// Select all checkbox
document.getElementById('select-all')?.addEventListener('change', function(e) {
  const checkboxes = document.querySelectorAll('.user-checkbox');
  checkboxes.forEach(cb => cb.checked = e.target.checked);
  updateBulkActions();
});

// Update bulk actions visibility
document.querySelectorAll('.user-checkbox').forEach(checkbox => {
  checkbox.addEventListener('change', updateBulkActions);
});

function updateBulkActions() {
  const checked = document.querySelectorAll('.user-checkbox:checked');
  const bulkActions = document.getElementById('bulk-actions');
  const selectedCount = document.getElementById('selected-count');
  
  if (checked.length > 0) {
    bulkActions.classList.remove('hidden');
    selectedCount.textContent = checked.length;
  } else {
    bulkActions.classList.add('hidden');
  }
}

function clearSelection() {
  document.querySelectorAll('.user-checkbox').forEach(cb => cb.checked = false);
  document.getElementById('select-all').checked = false;
  updateBulkActions();
}

function toggleUserStatus(userId, newStatus) {
  const action = newStatus === 'banned' ? 'deactiveren' : 'activeren';
  if (!confirm(`Weet je zeker dat je deze gebruiker wilt ${action}?`)) return;
  
  fetch(`/admin/users/status/${userId}`, {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({ status: newStatus })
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

function deleteUser(userId) {
  if (!confirm('Weet je zeker dat je deze gebruiker permanent wilt verwijderen?\n\nDeze actie kan niet ongedaan worden gemaakt.')) return;
  
  fetch(`/admin/users/delete/${userId}`, {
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

function resendVerification(userId) {
  fetch(`/admin/users/resend-verification/${userId}`, {
    method: 'POST',
    headers: {'Content-Type': 'application/json'}
  })
  .then(res => res.json())
  .then(data => {
    alert(data.message);
  });
}

function loginAsUser(userId) {
  if (!confirm('Je gaat nu inloggen als deze gebruiker. Weet je het zeker?')) return;
  
  window.location.href = `/admin/users/login-as/${userId}`;
}

function bulkAction(action) {
  const selected = Array.from(document.querySelectorAll('.user-checkbox:checked')).map(cb => cb.value);
  if (selected.length === 0) return;
  
  const messages = {
    activate: 'activeren',
    deactivate: 'deactiveren',
    delete: 'verwijderen'
  };
  
  if (!confirm(`Weet je zeker dat je ${selected.length} gebruikers wilt ${messages[action]}?`)) return;
  
  fetch(`/admin/users/bulk/${action}`, {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({ users: selected })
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
</script>