<header class="navbar bg-base-100 shadow-lg sticky top-0 z-50 border-b border-base-300" itemscope itemtype="https://schema.org/WPHeader">
  <!-- Left: Mobile Menu + Logo -->
  <div class="navbar-start">
    <label for="sidebar-drawer" class="btn btn-ghost btn-circle drawer-button lg:hidden">
      <i class="fa-solid fa-bars"></i>
    </label>

    <a href="/" class="btn btn-ghost normal-case flex items-center gap-3 ml-2" itemprop="url">
      <img src="/images/logo_small.png" alt="Metrics Dynamics logo" class="h-8 w-8" itemprop="logo">
      <div class="hidden md:block text-left">
        <div class="font-bold text-lg" itemprop="headline">Metrics Dynamics</div>
        <div class="text-xs text-base-content/70" itemprop="description">
          Data-driven SEO & GEO solutions
        </div>
      </div>
    </a>
  </div>

  <!-- Center: Page Title -->
  <div class="navbar-center hidden lg:flex">
    <?php if (!empty($pageTitle) && $pageTitle !== 'Metrics Dynamics'): ?>
      <span class="text-sm font-semibold text-base-content/70">
        <?= htmlspecialchars($pageTitle) ?>
      </span>
    <?php endif; ?>
  </div>

  <!-- Right: Tools / Theme / User -->
  <div class="navbar-end gap-2 mr-2">

    <?php if (!empty($_SESSION['user'])): ?>
      <!-- Search -->
      <button class="btn btn-ghost btn-circle hidden lg:flex" title="Search">
        <i class="fa-solid fa-magnifying-glass"></i>
      </button>

      <!-- Notifications -->
      <div class="dropdown dropdown-end hidden lg:block">
        <label tabindex="0" class="btn btn-ghost btn-circle">
          <div class="indicator">
            <i class="fa-regular fa-bell text-lg"></i>
            <span class="badge badge-xs badge-primary indicator-item">3</span>
          </div>
        </label>
        <div tabindex="0" class="mt-3 z-[1] card card-compact dropdown-content w-80 bg-base-100 shadow-xl">
          <div class="card-body">
            <h3 class="font-bold text-lg">Notifications</h3>
            <ul class="space-y-2 text-sm">
              <li class="alert alert-info py-2">New SEO report ready</li>
              <li class="alert py-2">Project updated</li>
              <li class="alert py-2">3 new clients added</li>
            </ul>
            <div class="card-actions">
              <a href="/notifications" class="btn btn-primary btn-block btn-sm">View All</a>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <!-- Theme Switcher -->
    <div class="dropdown dropdown-end">
      <label tabindex="0" class="btn btn-ghost btn-circle" title="Theme">
        <i class="fas fa-palette text-lg"></i>
      </label>
      <ul tabindex="0" class="dropdown-content z-[1] p-2 shadow-2xl bg-base-300 rounded-box w-52 mt-4">
        <li class="menu-title px-4 py-2 text-base-content/70">Choose Theme</li>
        <?php 
        $themes = [
          'light' => 'sun',
          'dark' => 'moon',
          'cupcake' => 'heart',
          'synthwave' => 'star',
          'retro' => 'tv',
          'cyberpunk' => 'robot',
          'forest' => 'tree',
          'aqua' => 'water'
        ];
        foreach ($themes as $theme => $icon): ?>
          <li>
            <button class="btn btn-sm btn-block justify-start gap-2 mt-1" onclick="setTheme('<?= $theme ?>')">
              <i class="fas fa-<?= $icon ?>"></i> <?= ucfirst($theme) ?>
            </button>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <!-- User Menu -->
    <?php if (!empty($_SESSION['user'])): ?>
      <?php 
        $username = $_SESSION['user']['name'] 
          ?? $_SESSION['user']['display_name'] 
          ?? strtok($_SESSION['user']['email'], '@');
      ?>
      <div class="dropdown dropdown-end">
        <label tabindex="0" class="btn btn-ghost btn-circle avatar">
          <div class="w-10 rounded-full bg-primary text-primary-content flex items-center justify-center font-bold">
            <?= strtoupper(substr($username, 0, 1)) ?>
          </div>
        </label>
        <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-[1] p-2 shadow bg-base-100 rounded-box w-52">
          <li class="menu-title">👋 <?= htmlspecialchars($username) ?></li>
          <li><a href="/dashboard/profile"><i class="fas fa-user"></i> Profile</a></li>
          <li><a href="/dashboard/settings"><i class="fas fa-cog"></i> Settings</a></li>
          <li class="border-t border-base-300 mt-2 pt-2">
            <a href="/logout" class="text-error"><i class="fas fa-sign-out-alt"></i> Logout</a>
          </li>
        </ul>
      </div>
    <?php else: ?>
      <!-- Guest Links -->
      <a href="/login" class="btn btn-ghost btn-sm">Login</a>
      <a href="/register" class="btn btn-primary btn-sm">Register</a>
      <a href="/contact" class="btn btn-outline btn-sm hidden md:inline-flex">
        <i class="fas fa-envelope"></i> Contact
      </a>
    <?php endif; ?>
  </div>
</header>

<script>
function setTheme(theme) {
  document.documentElement.setAttribute('data-theme', theme);
  localStorage.setItem('theme', theme);

  document.querySelectorAll('[onclick^="setTheme"]').forEach(btn => btn.classList.remove('btn-active'));
  const btn = event.target.closest('button');
  if (btn) btn.classList.add('btn-active');
}

document.addEventListener('DOMContentLoaded', () => {
  const saved = localStorage.getItem('theme') || 'light';
  document.documentElement.setAttribute('data-theme', saved);
  document.querySelectorAll('[onclick^="setTheme"]').forEach(btn => {
    const theme = btn.getAttribute('onclick').match(/'([^']+)'/)[1];
    if (theme === saved) btn.classList.add('btn-active');
  });
});
</script>

<style>
.btn-active {
  background-color: hsl(var(--p));
  color: hsl(var(--pc));
}
* {
  transition: background-color .3s ease, color .3s ease, border-color .3s ease;
}
.navbar {
  width: 100%;
}
</style>
