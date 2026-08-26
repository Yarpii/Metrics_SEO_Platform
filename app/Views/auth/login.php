<div class="min-h-screen flex items-center justify-center bg-base-200 px-4">
  <div class="max-w-md w-full">
    
    <!-- Logo & Header -->
    <div class="text-center mb-8">
      <div class="flex justify-center mb-4">
        <div class="avatar">
          <div class="w-20 rounded-full">
            <img src="<?= asset('images/logo_small.png') ?>" alt="Metrics Dynamics" />
          </div>
        </div>
      </div>
      <h1 class="text-3xl font-bold text-base-content">Welcome Back</h1>
      <p class="text-base-content/60 mt-2">Sign in to access your dashboard</p>
    </div>

    <!-- Login Card -->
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

        <!-- Success Alert -->
        <?php if ($success = flash('success')): ?>
          <div class="alert alert-success mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span><?= htmlspecialchars($success) ?></span>
          </div>
        <?php endif; ?>

        <form method="POST" action="<?= url('/login') ?>">
          
          <!-- 🔐 CSRF Token -->
          <?= csrf_field() ?>
          
          <!-- Email Field -->
          <div class="form-control">
            <label class="label">
              <span class="label-text font-semibold">Email address</span>
            </label>
            <label class="input input-bordered flex items-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4 opacity-70">
                <path d="M2.5 3A1.5 1.5 0 0 0 1 4.5v.793c.026.009.051.02.076.032L7.674 8.51c.206.1.446.1.652 0l6.598-3.185A.755.755 0 0 1 15 5.293V4.5A1.5 1.5 0 0 0 13.5 3h-11Z" />
                <path d="M15 6.954 8.978 9.86a2.25 2.25 0 0 1-1.956 0L1 6.954V11.5A1.5 1.5 0 0 0 2.5 13h11a1.5 1.5 0 0 0 1.5-1.5V6.954Z" />
              </svg>
              <input 
                type="email" 
                name="email" 
                class="grow" 
                placeholder="you@example.com" 
                required 
                autocomplete="email"
                value="<?= htmlspecialchars(old('email')) ?>"
              />
            </label>
          </div>

          <!-- Password Field -->
          <div class="form-control mt-4">
            <label class="label">
              <span class="label-text font-semibold">Password</span>
              <a href="<?= url('/forgot-password') ?>" class="label-text-alt link link-hover">Forgot password?</a>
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
                autocomplete="current-password"
              />
            </label>
          </div>

          <!-- Remember Me -->
          <div class="form-control mt-4">
            <label class="label cursor-pointer justify-start gap-2">
              <input type="checkbox" name="remember" class="checkbox checkbox-primary checkbox-sm" />
              <span class="label-text">Remember me for 30 days</span>
            </label>
          </div>

          <!-- Submit Button -->
          <div class="form-control mt-6">
            <button type="submit" class="btn btn-primary btn-block">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
              </svg>
              Sign In
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Footer Links -->
    <div class="text-center mt-6">
      <p class="text-base-content/60">
        Don't have an account? 
        <a href="<?= url('/register') ?>" class="link link-primary font-semibold">Sign up for free</a>
      </p>
    </div>

    <!-- Extra Info -->
    <div class="mt-8 text-center">
      <div class="stats stats-horizontal shadow bg-base-100">
        <div class="stat place-items-center py-3">
          <div class="stat-value text-primary text-2xl">1000+</div>
          <div class="stat-desc">Active Users</div>
        </div>
        <div class="stat place-items-center py-3">
          <div class="stat-value text-secondary text-2xl">50K+</div>
          <div class="stat-desc">SEO Reports</div>
        </div>
        <div class="stat place-items-center py-3">
          <div class="stat-value text-accent text-2xl">99.9%</div>
          <div class="stat-desc">Uptime</div>
        </div>
      </div>
    </div>

  </div>
</div>

<style>
/* Add smooth fade-in animation */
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

/* Custom focus states */
.input:focus {
  outline: 2px solid hsl(var(--p));
  outline-offset: 2px;
}

/* Alert auto-dismiss animation */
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