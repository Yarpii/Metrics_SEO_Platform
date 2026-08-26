<div class="min-h-screen flex items-center justify-center bg-base-200 px-4">
  <div class="max-w-md w-full">
    
    <!-- Logo & Header -->
    <div class="text-center mb-8">
      <div class="flex justify-center mb-4">
        <div class="avatar">
          <div class="w-20 rounded-full bg-primary">
            <img src="<?= asset('images/logo_small.png') ?>" alt="Metrics Dynamics" />
          </div>
        </div>
      </div>
      <h1 class="text-3xl font-bold text-base-content">Create New Password</h1>
      <p class="text-base-content/60 mt-2">Choose a strong password for your account</p>
    </div>

    <!-- Reset Password Card -->
    <div class="card bg-base-100 shadow-xl">
      <div class="card-body">
        
        <!-- Error Alert -->
        <?php if ($error = flash('error')): ?>
          <div class="alert alert-error mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span><?= htmlspecialchars($error) ?></span>
          </div>
        <?php endif; ?>

        <!-- Password Requirements Info -->
        <div class="alert alert-info mb-4">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 w-6 h-6">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
          <div class="text-sm">
            <span class="font-semibold">Password must be:</span>
            <ul class="mt-1 space-y-1 text-xs">
              <li>✓ At least 8 characters long</li>
              <li>✓ Include uppercase & lowercase letters</li>
              <li>✓ Include numbers or special characters</li>
            </ul>
          </div>
        </div>

        <form method="POST" action="<?= url('/reset') ?>">
          
          <!-- 🔐 CSRF Token -->
          <?= csrf_field() ?>
          
          <!-- Hidden Token Field -->
          <input type="hidden" name="token" value="<?= htmlspecialchars($token ?? '') ?>">
          
          <!-- New Password Field -->
          <div class="form-control">
            <label class="label">
              <span class="label-text font-semibold">New Password</span>
            </label>
            <label class="input input-bordered flex items-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4 opacity-70">
                <path fill-rule="evenodd" d="M14 6a4 4 0 0 1-4.899 3.899l-1.955 1.955a.5.5 0 0 1-.353.146H5v1.5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-2.293a.5.5 0 0 1 .146-.353l3.955-3.955A4 4 0 1 1 14 6Zm-4-2a.75.75 0 0 0 0 1.5.5.5 0 0 1 .5.5.75.75 0 0 0 1.5 0 2 2 0 0 0-2-2Z" clip-rule="evenodd" />
              </svg>
              <input 
                type="password" 
                name="password" 
                class="grow" 
                placeholder="••••••••" 
                required
                minlength="8"
                autocomplete="new-password"
              />
            </label>
          </div>

          <!-- Confirm Password Field -->
          <div class="form-control mt-4">
            <label class="label">
              <span class="label-text font-semibold">Confirm Password</span>
            </label>
            <label class="input input-bordered flex items-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4 opacity-70">
                <path fill-rule="evenodd" d="M14 6a4 4 0 0 1-4.899 3.899l-1.955 1.955a.5.5 0 0 1-.353.146H5v1.5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-2.293a.5.5 0 0 1 .146-.353l3.955-3.955A4 4 0 1 1 14 6Zm-4-2a.75.75 0 0 0 0 1.5.5.5 0 0 1 .5.5.75.75 0 0 0 1.5 0 2 2 0 0 0-2-2Z" clip-rule="evenodd" />
              </svg>
              <input 
                type="password" 
                name="password_confirm" 
                class="grow" 
                placeholder="••••••••" 
                required
                minlength="8"
                autocomplete="new-password"
              />
            </label>
          </div>

          <!-- Submit Button -->
          <div class="form-control mt-6">
            <button type="submit" class="btn btn-primary btn-block">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              Reset Password
            </button>
          </div>
        </form>

      </div>
    </div>

    <!-- Security Note -->
    <div class="alert alert-warning mt-6">
      <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
      </svg>
      <span class="text-sm">After resetting, you'll be logged out of all devices for security.</span>
    </div>

  </div>
</div>

<style>
@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.card {
  animation: fadeIn 0.5s ease-out;
}

.input:focus {
  outline: 2px solid hsl(var(--p));
  outline-offset: 2px;
}

@keyframes slideDown {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.alert {
  animation: slideDown 0.3s ease-out;
}
</style>