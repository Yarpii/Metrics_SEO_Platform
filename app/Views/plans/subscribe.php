<section class="container mx-auto py-12 px-4 max-w-2xl">
  <div class="card bg-base-100 shadow-2xl">
    <div class="card-body text-center">
      <h1 class="text-3xl font-bold text-primary mb-4">
        Confirm Your Subscription
      </h1>

      <h2 class="text-2xl mb-2">
        <?= htmlspecialchars($plan->name) ?> Plan
      </h2>
      <p class="text-base-content/70 mb-4"><?= htmlspecialchars($plan->description) ?></p>

      <div class="mb-4">
        <span class="text-4xl font-bold text-success">€<?= number_format($plan->price_monthly, 2, ',', '.') ?></span>
        <span class="text-sm text-base-content/60"> / month</span>
      </div>

      <ul class="text-left mb-6 mx-auto w-64 space-y-1">
        <?php foreach (($plan->features_json ?? []) as $key => $val): ?>
          <li class="flex items-center gap-2">
            <i class="fa-solid fa-check text-success"></i>
            <span><?= htmlspecialchars($key) ?>: <b><?= htmlspecialchars(is_bool($val) ? ($val ? 'Yes' : 'No') : $val) ?></b></span>
          </li>
        <?php endforeach; ?>
      </ul>

      <form method="POST" action="/plans/subscribe">
        <input type="hidden" name="plan_id" value="<?= $plan->id ?>">
        <div class="flex justify-center gap-3">
          <a href="/plans" class="btn btn-ghost">Cancel</a>
          <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-gem mr-2"></i> Confirm Subscription
          </button>
        </div>
      </form>
    </div>
  </div>
</section>
