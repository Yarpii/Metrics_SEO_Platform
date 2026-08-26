<?php 
use App\Models\User;
// Als je een globale can() in bootstrap.php hebt: function can(string $s): bool { return \App\Helpers\AuthHelper::can($s); }

$user = null;
$username = 'Guest';
$roleLabel = 'Guest';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$active = fn(string $uri) => $path === $uri;
$starts = fn(string $prefix) => str_starts_with($path, $prefix);

if (!empty($_SESSION['user']['id'])) {
  $user = User::with(['profile','role'])->find($_SESSION['user']['id']);
  $username  = $user?->profile?->display_name ?: ($user?->email ? strtok($user->email, '@') : 'User');
  $roleLabel = ucfirst($user?->role?->slug ?? 'user');
}
?>

<div class="h-screen overflow-y-auto overflow-x-hidden">
  <?php if (!empty($_SESSION['user'])): ?>
    <!-- 🧍 USER CARD -->
    <div class="card bg-gradient-to-br from-primary to-secondary text-primary-content shadow-xl mb-4 sticky top-0 z-10">
      <div class="card-body items-center text-center p-4">
        <h3 class="card-title text-lg">👋 <?= htmlspecialchars($username) ?></h3>
        <div class="badge badge-ghost badge-sm"><?= htmlspecialchars($roleLabel) ?></div>
      </div>
    </div>

    <!-- 📋 MAIN MENU (klant) -->
    <ul class="menu bg-base-100 rounded-box w-full mb-4">
      <li class="menu-title"><span>Main Navigation</span></li>
      <li><a href="/dashboard" class="<?= $active('/dashboard') ? 'active' : '' ?>"><i class="fas fa-home"></i> Dashboard</a></li>
      <li><a href="/projects"  class="<?= $starts('/projects') ? 'active' : '' ?>"><i class="fas fa-folder"></i> Projects</a></li>
      <li><a href="/reports"   class="<?= $starts('/reports')  ? 'active' : '' ?>"><i class="fas fa-chart-bar"></i> Reports</a></li>
      <li><a href="/plans"     class="<?= $active('/plans')    ? 'active' : '' ?>"><i class="fas fa-gem"></i> Plans</a></li>
      <li><a href="/dashboard/profile"  class="<?= $active('/dashboard/profile') ? 'active' : '' ?>"><i class="fas fa-user"></i> Profile</a></li>
      <li><a href="/settings"  class="<?= $starts('/settings') ? 'active' : '' ?>"><i class="fas fa-cog"></i> Settings</a></li>
      <li><a href="/logout" class="text-error"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>

    <!-- 🧠 DEV / ADMIN TOOLS -->
    <?php if (function_exists('can') ? (can('view_dev_tools') || can('view_analytics') || can('manage_users')) : (\App\Helpers\AuthHelper::can('view_dev_tools') || \App\Helpers\AuthHelper::can('view_analytics') || \App\Helpers\AuthHelper::can('manage_users'))): ?>
      <ul class="menu bg-base-100 rounded-box w-full mb-4">
        <li class="menu-title mt-4"><span>Developer & Admin Tools</span></li>

        <?php if (function_exists('can') ? can('view_dev_tools') : \App\Helpers\AuthHelper::can('view_dev_tools')): ?>
        <li>
          <details <?= $starts('/ai') ? 'open' : '' ?>>
            <summary><i class="fas fa-robot"></i> AI Integrations</summary>
            <ul>
              <li><a href="/ai"          class="<?= $active('/ai') ? 'active' : '' ?>">AI Dashboard</a></li>
              <li><a href="/ai/content"  class="<?= $active('/ai/content') ? 'active' : '' ?>">Content Generator</a></li>
              <li><a href="/ai/analysis" class="<?= $active('/ai/analysis') ? 'active' : '' ?>">SEO Analysis</a></li>
            </ul>
          </details>
        </li>
        <?php endif; ?>

        <?php if (function_exists('can') ? can('view_analytics') : \App\Helpers\AuthHelper::can('view_analytics')): ?>
        <li>
          <details <?= $starts('/seo') ? 'open' : '' ?>>
            <summary><i class="fas fa-chart-line"></i> SEO Tools</summary>
            <ul>
              <li><a href="/seo"               class="<?= $active('/seo') ? 'active' : '' ?>">Overview</a></li>
              <li><a href="/seo/on-page"       class="<?= $active('/seo/on-page') ? 'active' : '' ?>">On-Page SEO</a></li>
              <li><a href="/seo/technical"     class="<?= $active('/seo/technical') ? 'active' : '' ?>">Technical SEO</a></li>
              <li><a href="/seo/keywords"      class="<?= $active('/seo/keywords') ? 'active' : '' ?>">Keywords</a></li>
              <li><a href="/seo/analytics"     class="<?= $active('/seo/analytics') ? 'active' : '' ?>">Analytics</a></li>
            </ul>
          </details>
        </li>
        <?php endif; ?>

        <?php if (function_exists('can') ? can('manage_users') : \App\Helpers\AuthHelper::can('manage_users')): ?>
        <li>
          <details <?= $starts('/admin') ? 'open' : '' ?>>
            <summary><i class="fas fa-user-shield"></i> Admin Panel</summary>
            <ul>
              <li><a href="/admin/users" class="<?= $active('/admin/users') ? 'active' : '' ?>">Manage Users</a></li>


              <li><a href="/admin/projects" class="<?= $active('/admin/projects') ? 'active' : '' ?>">user projects</a></li>
              <li><a href="/admin/roles" class="<?= $active('/admin/roles') ? 'active' : '' ?>">Manage Roles</a></li>
              <li><a href="/admin/logs"  class="<?= $active('/admin/logs')  ? 'active' : '' ?>">Activity Logs</a></li>
            </ul>
          </details>
        </li>
        <?php endif; ?>
      </ul>
    <?php endif; ?>

    <!-- 📊 QUICK STATS -->
    <div class="stats stats-vertical shadow w-full mt-2">
      <div class="stat p-3">
        <div class="stat-title text-xs">Active Projects</div>
        <div class="stat-value text-2xl text-primary">12</div>
        <div class="stat-desc">↗︎ 2 new this week</div>
      </div>
      <div class="stat p-3">
        <div class="stat-title text-xs">SEO Score Avg</div>
        <div class="stat-value text-2xl text-secondary">84%</div>
        <div class="stat-desc">↗︎ 4% improvement</div>
      </div>
    </div>

  <?php else: ?>
    <!-- 🚪 GUEST SIDEBAR -->
    <div class="card bg-base-100 shadow-xl">
      <div class="card-body text-center">
        <div class="text-6xl mb-4">🔒</div>
        <h2 class="card-title justify-center">Access Required</h2>
        <p class="text-sm text-base-content/70">Log in to access your dashboard and tools.</p>
        <div class="card-actions justify-center mt-4">
          <a href="/login" class="btn btn-primary btn-block"><i class="fas fa-sign-in-alt"></i> Login</a>
          <a href="/register" class="btn btn-outline btn-block"><i class="fas fa-user-plus"></i> Register</a>
        </div>
      </div>
    </div>

    <div class="card bg-base-200 shadow mt-4">
      <div class="card-body p-4">
        <h3 class="font-bold text-sm mb-2">Why Metrics Dynamics?</h3>
        <ul class="text-xs space-y-1 text-base-content/70">
          <li>✅ Advanced SEO Analytics</li>
          <li>✅ Real-time GEO Insights</li>
          <li>✅ AI-Powered Tools</li>
          <li>✅ Detailed Reports</li>
        </ul>
      </div>
    </div>
  <?php endif; ?>
</div>

<style>
.menu li > a.active {
  background-color: hsl(var(--p));
  color: hsl(var(--pc));
  font-weight: 600;
}
.menu li > a { transition: all 0.2s ease; }
.overflow-y-auto { scrollbar-width: none; -ms-overflow-style: none; scroll-behavior: smooth; }
.overflow-y-auto::-webkit-scrollbar { display: none; }
.overflow-x-hidden { overflow-x: hidden !important; }
</style>
