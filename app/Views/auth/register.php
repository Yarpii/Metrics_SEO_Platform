<div class="min-h-screen flex items-center justify-center bg-base-200 px-4 py-8">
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
      <h1 class="text-3xl font-bold text-base-content">Create Account</h1>
      <p class="text-base-content/60 mt-2">Start your SEO journey today</p>
    </div>

    <!-- Register Card -->
    <div class="card bg-base-100 shadow-xl">
      <div class="card-body">
        
        <!-- Error Alert -->
        <?php if ($error = flash('error')): ?>
          <div class="alert alert-error mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div><?= $error ?></div>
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

        <form method="POST" action="<?= url('/register') ?>">
          
          <!-- 🔐 CSRF Token -->
          <?= csrf_field() ?>
          
          <!-- Name Field -->
          <div class="form-control">
            <label class="label">
              <span class="label-text font-semibold">Full Name</span>
            </label>
            <label class="input input-bordered flex items-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4 opacity-70">
                <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM12.735 14c.618 0 1.093-.561.872-1.139a6.002 6.002 0 0 0-11.215 0c-.22.578.254 1.139.872 1.139h9.47Z" />
              </svg>
              <input 
                type="text" 
                name="name" 
                class="grow" 
                placeholder="John Doe" 
                required
                autocomplete="name"
                value="<?= htmlspecialchars(old('name')) ?>"
              />
            </label>
          </div>

          <!-- Email Field -->
          <div class="form-control mt-4">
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
            <label class="label">
              <span class="label-text-alt text-base-content/60">Minimum 8 characters</span>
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
                autocomplete="new-password"
              />
            </label>
          </div>

          <!-- Terms & Conditions -->
          <div class="form-control mt-4">
            <label class="label cursor-pointer justify-start gap-2">
              <input type="checkbox" name="terms" class="checkbox checkbox-primary checkbox-sm" required />
              <span class="label-text">
                I agree to the 
                <a href="<?= url('/terms') ?>" class="link link-primary">Terms of Service</a> 
                and 
                <a href="<?= url('/privacy') ?>" class="link link-primary">Privacy Policy</a>
              </span>
            </label>
          </div>

          <!-- Submit Button -->
          <div class="form-control mt-6">
            <button type="submit" class="btn btn-primary btn-block">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
              </svg>
              Create Account
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Footer Links -->
    <div class="text-center mt-6">
      <p class="text-base-content/60">
        Already have an account? 
        <a href="<?= url('/login') ?>" class="link link-primary font-semibold">Sign in</a>
      </p>
    </div>

    <!-- Features -->
    <div class="mt-8">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="card bg-base-100 shadow-sm">
          <div class="card-body p-4 text-center">
            <div class="text-3xl mb-2">🚀</div>
            <h3 class="font-bold text-sm">Free Forever</h3>
            <p class="text-xs text-base-content/60">Start with our free plan</p>
          </div>
        </div>
        <div class="card bg-base-100 shadow-sm">
          <div class="card-body p-4 text-center">
            <div class="text-3xl mb-2">📊</div>
            <h3 class="font-bold text-sm">Advanced Tools</h3>
            <p class="text-xs text-base-content/60">Professional SEO suite</p>
          </div>
        </div>
        <div class="card bg-base-100 shadow-sm">
          <div class="card-body p-4 text-center">
            <div class="text-3xl mb-2">🔒</div>
            <h3 class="font-bold text-sm">Secure & Private</h3>
            <p class="text-xs text-base-content/60">Your data is safe</p>
          </div>
        </div>
      </div>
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