<div class="min-h-screen flex items-center justify-center bg-base-200 px-4">
  <div class="max-w-md w-full">
    
    <!-- Error Icon -->
    <div class="text-center mb-8">
      <div class="flex justify-center mb-4">
        <div class="avatar">
          <div class="w-20 rounded-full bg-error/20">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-error mx-auto mt-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
          </div>
        </div>
      </div>
      <h1 class="text-3xl font-bold text-base-content">Invalid Reset Link</h1>
      <p class="text-base-content/60 mt-2">This password reset link is invalid or has expired</p>
    </div>

    <!-- Error Card -->
    <div class="card bg-base-100 shadow-xl">
      <div class="card-body">
        
        <div class="alert alert-error">
          <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <div>
            <h3 class="font-bold">Link Expired</h3>
            <div class="text-xs">This reset link is no longer valid. Please request a new one.</div>
          </div>
        </div>

        <div class="divider">What next?</div>

        <ul class="space-y-2 text-sm">
          <li class="flex items-center gap-2">
            <span class="badge badge-primary badge-sm">1</span>
            <span>Request a new password reset link</span>
          </li>
          <li class="flex items-center gap-2">
            <span class="badge badge-primary badge-sm">2</span>
            <span>Check your email for the new link</span>
          </li>
          <li class="flex items-center gap-2">
            <span class="badge badge-primary badge-sm">3</span>
            <span>Complete the reset within 1 hour</span>
          </li>
        </ul>

        <div class="form-control mt-6">
          <a href="<?= url('/forgot-password') ?>" class="btn btn-primary btn-block">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            Request New Reset Link
          </a>
        </div>

        <div class="form-control mt-2">
          <a href="<?= url('/login') ?>" class="btn btn-ghost btn-block">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Login
          </a>
        </div>

      </div>
    </div>

  </div>
</div>

<style>
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
.card { animation: fadeIn 0.5s ease-out; }
</style>