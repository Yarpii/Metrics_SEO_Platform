<section class="container mx-auto px-6 py-12">
  <h1 class="text-3xl font-bold mb-2">
    👋 Welcome, <span class="text-primary"><?= htmlspecialchars($user['name'] ?? '') ?></span>!
  </h1>
  <p class="text-gray-400 mb-10">Your Metrics Dynamics overview</p>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- SEO Card -->
    <div class="card bg-base-200 shadow-xl hover:shadow-2xl transition-all">
      <div class="card-body">
        <h3 class="card-title text-lg font-semibold">
          <i class="fa-solid fa-chart-line text-primary"></i>
          SEO Performance
        </h3>
        <p class="text-sm text-gray-400">
          Monitor organic reach and keyword growth.
        </p>
        <div class="card-actions justify-end mt-4">
          <a href="/seo" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-arrow-right mr-2"></i> View Details
          </a>
        </div>
      </div>
    </div>

    <!-- GEO Card -->
    <div class="card bg-base-200 shadow-xl hover:shadow-2xl transition-all">
      <div class="card-body">
        <h3 class="card-title text-lg font-semibold">
          <i class="fa-solid fa-globe text-secondary"></i>
          GEO Targeting
        </h3>
        <p class="text-sm text-gray-400">
          Analyze regional visibility and user locations.
        </p>
        <div class="card-actions justify-end mt-4">
          <a href="/geo" class="btn btn-secondary btn-sm">
            <i class="fa-solid fa-map-location-dot mr-2"></i> View Map
          </a>
        </div>
      </div>
    </div>

    <!-- Projects Card -->
    <div class="card bg-base-200 shadow-xl hover:shadow-2xl transition-all">
      <div class="card-body">
        <h3 class="card-title text-lg font-semibold">
          <i class="fa-solid fa-briefcase text-accent"></i>
          Projects
        </h3>
        <p class="text-sm text-gray-400">
          Manage client projects and performance metrics.
        </p>
        <div class="card-actions justify-end mt-4">
          <a href="/projects" class="btn btn-accent btn-sm">
            <i class="fa-solid fa-folder-open mr-2"></i> Open Projects
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
