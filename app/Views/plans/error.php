<div class="flex flex-col items-center justify-center h-[70vh] text-center">
  <h1 class="text-4xl font-bold text-error mb-4">⚠️ <?= htmlspecialchars($title ?? 'Error') ?></h1>
  <p class="text-base-content/70 mb-6"><?= htmlspecialchars($error ?? 'Something went wrong.') ?></p>
  <a href="/plans" class="btn btn-primary">Back to Plans</a>
</div>
