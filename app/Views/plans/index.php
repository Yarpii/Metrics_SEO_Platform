<section class="container mx-auto py-12 px-4">
  <h1 class="text-3xl font-bold text-center mb-10">🚀 Upgrade to Premium</h1>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <?php foreach ($plans as $plan): 
      $features = $plan->features_json ?? [];
    ?>
	<?php
	$highlight = in_array($plan->slug, ['groei-seo','premium-seo','enterprise-seo']);
	?>
	<div class="card bg-base-100 shadow-xl hover:shadow-2xl border border-base-300 <?= $highlight ? 'ring ring-primary/40' : '' ?>">

      <div class="card-body text-center">
        <h2 class="card-title text-primary text-2xl justify-center mb-2">
          <?= htmlspecialchars($plan->name) ?>
        </h2>
        <p class="text-sm text-base-content/70 mb-4">
          <?= htmlspecialchars($plan->description ?? '') ?>
        </p>

        <div class="text-4xl font-bold mb-4">
          €<?= number_format($plan->price_monthly, 2, ',', '.') ?><span class="text-sm text-base-content/60">/mo</span>
        </div>

        <ul class="text-left mx-auto mb-6 space-y-1 w-56">
          <?php foreach ($features as $k => $v): ?>
            <li class="flex items-center gap-2">
              <i class="fa-solid fa-check text-success"></i>
              <span><?= htmlspecialchars($k) ?>: <b><?= htmlspecialchars(is_bool($v) ? ($v ? 'Yes' : 'No') : $v) ?></b></span>
            </li>
          <?php endforeach; ?>
        </ul>

        <div class="card-actions justify-center">
          <a href="/plans/subscribe/<?= $plan->id ?>" class="btn btn-primary btn-block">
            Choose <?= htmlspecialchars($plan->name) ?>
          </a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>

  </div>
</section>
