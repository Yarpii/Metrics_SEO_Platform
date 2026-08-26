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
      <h1 class="text-3xl font-bold text-base-content">Reset Password</h1>
      <p class="text-base-content/60 mt-2">Enter your email to receive a reset link</p>
    </div>

    <!-- Forgot Password Card -->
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
            <div>
              <h3 class="font-bold">Email Sent!</h3>
              <div class="text-xs"><?= htmlspecialchars($success) ?></div>
            </div>
          </div>
        <?php endif; ?>

        <!-- Info Alert -->
        <div class="alert alert-info mb-4">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 w-6 h-6">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
          <span class="text-sm">We'll send you a password reset link to your email address.</span>
        </div>

        <form method="POST" action="<?= url('/forgot-password') ?>">
          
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

          <!-- Submit Button -->
          <div class="form-control mt-6">
            <button type="submit" class="btn btn-primary btn-block">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
              </svg>
              Send Reset Link
            </button>
          </div>

          <!-- Back to Login -->
          <div class="form-control mt-4">
            <a href="<?= url('/login') ?>" class="btn btn-ghost btn-block">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
              </svg>
              Back to Login
            </a>
          </div>
        </form>

      </div>
    </div>

    <!-- Help Card -->
    <div class="card bg-base-100 shadow-sm mt-6">
      <div class="card-body p-4">
        <h3 class="font-bold text-sm mb-2">Need help?</h3>
        <ul class="text-xs space-y-1 text-base-content/70">
          <li>🔹 Check your spam folder</li>
          <li>🔹 Reset link expires in 1 hour</li>
          <li>🔹 Contact <a href="<?= url('/contact') ?>" class="link link-primary">support</a> if you need assistance</li>
        </ul>
      </div>
    </div>

    <!-- Footer Links -->
    <div class="text-center mt-6">
      <p class="text-base-content/60 text-sm">
        Remember your password? 
        <a href="<?= url('/login') ?>" class="link link-primary font-semibold">Sign in</a>
      </p>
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