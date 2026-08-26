<div class="flex flex-col items-center justify-center h-[70vh] text-center">
  <h1 class="text-4xl font-bold text-success mb-4">🎉 Subscription Activated!</h1>
  <p class="text-base-content/70 mb-6">
    You are now subscribed to the <b><?= htmlspecialchars($plan->name) ?></b> plan.
  </p>
  <a href="/dashboard" class="btn btn-primary">Go to Dashboard</a>
</div>
