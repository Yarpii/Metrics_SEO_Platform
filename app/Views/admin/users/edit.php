<div class="p-6 max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold">Gebruiker bewerken</h1>
        <a href="/admin/users" class="btn btn-ghost gap-2">
            <i class="fas fa-arrow-left"></i>
            Terug
        </a>
    </div>

    <?php if (isset($_SESSION['flash_success'])): ?>
        <div class="alert alert-success mb-4">
            <i class="fas fa-check-circle"></i>
            <span><?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?></span>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['flash_error'])): ?>
        <div class="alert alert-error mb-4">
            <i class="fas fa-exclamation-circle"></i>
            <span><?= $_SESSION['flash_error']; unset($_SESSION['flash_error']); ?></span>
        </div>
    <?php endif; ?>

    <form method="POST" action="/admin/users/edit/<?= $user->id ?>" class="card bg-base-100 shadow-xl">
        <div class="card-body">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Email -->
                <div class="form-control">
                    <label class="label">
                        <span class="label-text">Email <span class="text-error">*</span></span>
                    </label>
                    <input 
                        type="email" 
                        name="email" 
                        value="<?= htmlspecialchars($user->email) ?>"
                        class="input input-bordered <?= isset($_SESSION['errors']['email']) ? 'input-error' : '' ?>" 
                        required
                    />
                    <?php if (isset($_SESSION['errors']['email'])): ?>
                        <label class="label">
                            <span class="label-text-alt text-error"><?= $_SESSION['errors']['email'] ?></span>
                        </label>
                    <?php endif; ?>
                </div>

                <!-- Role -->
                <div class="form-control">
                    <label class="label">
                        <span class="label-text">Rol</span>
                    </label>
                    <select name="role_id" class="select select-bordered">
                        <option value="">Geen rol</option>
                        <?php foreach ($roles as $role): ?>
                            <option value="<?= $role->id ?>" <?= $user->role_id == $role->id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($role->name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- First Name -->
                <div class="form-control">
                    <label class="label">
                        <span class="label-text">Voornaam</span>
                    </label>
                    <input 
                        type="text" 
                        name="first_name" 
                        value="<?= htmlspecialchars($user->profile->first_name ?? '') ?>"
                        class="input input-bordered"
                    />
                </div>

                <!-- Last Name -->
                <div class="form-control">
                    <label class="label">
                        <span class="label-text">Achternaam</span>
                    </label>
                    <input 
                        type="text" 
                        name="last_name" 
                        value="<?= htmlspecialchars($user->profile->last_name ?? '') ?>"
                        class="input input-bordered"
                    />
                </div>

                <!-- Display Name -->
                <div class="form-control">
                    <label class="label">
                        <span class="label-text">Weergavenaam</span>
                    </label>
                    <input 
                        type="text" 
                        name="display_name" 
                        value="<?= htmlspecialchars($user->profile->display_name ?? '') ?>"
                        class="input input-bordered"
                    />
                </div>

                <!-- Status -->
                <div class="form-control">
                    <label class="label">
                        <span class="label-text">Status</span>
                    </label>
                    <select name="status" class="select select-bordered">
                        <option value="active" <?= $user->status === 'active' ? 'selected' : '' ?>>Actief</option>
                        <option value="inactive" <?= $user->status === 'inactive' ? 'selected' : '' ?>>Inactief</option>
                        <option value="pending" <?= $user->status === 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="banned" <?= $user->status === 'banned' ? 'selected' : '' ?>>Geblokkeerd</option>
                    </select>
                </div>

                <!-- New Password (optional) -->
                <div class="form-control md:col-span-2">
                    <label class="label">
                        <span class="label-text">Nieuw wachtwoord (optioneel)</span>
                    </label>
                    <input 
                        type="password" 
                        name="password" 
                        placeholder="Laat leeg om niet te wijzigen"
                        class="input input-bordered <?= isset($_SESSION['errors']['password']) ? 'input-error' : '' ?>"
                    />
                    <?php if (isset($_SESSION['errors']['password'])): ?>
                        <label class="label">
                            <span class="label-text-alt text-error"><?= $_SESSION['errors']['password'] ?></span>
                        </label>
                    <?php endif; ?>
                    <label class="label">
                        <span class="label-text-alt">Minimaal 6 karakters</span>
                    </label>
                </div>
            </div>

            <div class="card-actions justify-end mt-6">
                <a href="/admin/users" class="btn btn-ghost">Annuleren</a>
                <button type="submit" class="btn btn-primary gap-2">
                    <i class="fas fa-save"></i>
                    Opslaan
                </button>
            </div>
        </div>
    </form>
</div>

<?php 
// Clear errors after displaying
unset($_SESSION['errors']);
unset($_SESSION['old']);
?>