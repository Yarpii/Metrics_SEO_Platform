<?php
// app/Views/admin/projects/create.php
?>
<div class="p-6 max-w-4xl mx-auto">
  <div class="breadcrumbs text-sm mb-4">
    <ul>
      <li><a href="/admin/dashboard"><i class="fas fa-home"></i></a></li>
      <li><a href="/admin/users">Gebruikers</a></li>
      <li><a href="/admin/users/<?= $user->id ?>/projects"><?= htmlspecialchars($user->profile->display_name ?? $user->email) ?></a></li>
      <li>Nieuw project</li>
    </ul>
  </div>

  <div class="bg-base-100 shadow-xl rounded-lg p-6">
    <h1 class="text-2xl font-bold mb-6">
      <i class="fas fa-plus-circle text-primary"></i>
      Nieuw project aanmaken
    </h1>

    <form method="POST" action="/admin/users/<?= $user->id ?>/projects/store">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Project Name -->
        <div class="form-control md:col-span-2">
          <label class="label">
            <span class="label-text font-medium">Projectnaam *</span>
          </label>
          <input 
            type="text" 
            name="name" 
            class="input input-bordered <?= isset($_SESSION['errors']['name']) ? 'input-error' : '' ?>" 
            value="<?= htmlspecialchars($_SESSION['old']['name'] ?? '') ?>"
            required
          />
          <?php if (isset($_SESSION['errors']['name'])): ?>
            <label class="label">
              <span class="label-text-alt text-error"><?= $_SESSION['errors']['name'] ?></span>
            </label>
          <?php endif; ?>
        </div>

        <!-- Description -->
        <div class="form-control md:col-span-2">
          <label class="label">
            <span class="label-text font-medium">Beschrijving</span>
          </label>
          <textarea 
            name="description" 
            class="textarea textarea-bordered h-24" 
            placeholder="Geef een korte beschrijving van het project..."
          ><?= htmlspecialchars($_SESSION['old']['description'] ?? '') ?></textarea>
        </div>

        <!-- Status -->
        <div class="form-control">
          <label class="label">
            <span class="label-text font-medium">Status</span>
          </label>
          <select name="status" class="select select-bordered">
            <option value="active">Actief</option>
            <option value="paused">Gepauzeerd</option>
            <option value="completed">Voltooid</option>
            <option value="archived">Gearchiveerd</option>
          </select>
        </div>

        <!-- Priority -->
        <div class="form-control">
          <label class="label">
            <span class="label-text font-medium">Prioriteit</span>
          </label>
          <select name="priority" class="select select-bordered">
            <option value="low">Laag</option>
            <option value="medium" selected>Gemiddeld</option>
            <option value="high">Hoog</option>
            <option value="urgent">Urgent</option>
          </select>
        </div>

        <!-- Started At -->
        <div class="form-control">
          <label class="label">
            <span class="label-text font-medium">Startdatum</span>
          </label>
          <input 
            type="datetime-local" 
            name="started_at" 
            class="input input-bordered"
            value="<?= $_SESSION['old']['started_at'] ?? '' ?>"
          />
        </div>

        <!-- Completed At -->
        <div class="form-control">
          <label class="label">
            <span class="label-text font-medium">Voltooiingsdatum</span>
          </label>
          <input 
            type="datetime-local" 
            name="completed_at" 
            class="input input-bordered"
            value="<?= $_SESSION['old']['completed_at'] ?? '' ?>"
          />
        </div>
      </div>

      <!-- Actions -->
      <div class="flex justify-end gap-2 mt-6">
        <a href="/admin/users/<?= $user->id ?>/projects" class="btn btn-ghost">
          Annuleren
        </a>
        <button type="submit" class="btn btn-primary gap-2">
          <i class="fas fa-save"></i>
          Project aanmaken
        </button>
      </div>
    </form>
  </div>
</div>

<?php
unset($_SESSION['errors']);
unset($_SESSION['old']);
?>