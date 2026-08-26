<section class="geo-tool container">
  <h1>🌍 GEO Analytics</h1>
  <p>Discover detailed location and network information for any IP or domain.</p>

  <?php if (!empty($error)): ?>
    <div class="alert error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form action="/geo/lookup" method="post" class="geo-form">
    <label for="target">Enter IP or Domain:</label>
    <input type="text" name="target" id="target" 
           value="<?= htmlspecialchars($target ?? '') ?>" 
           placeholder="8.8.8.8 or example.com" required>
    <button type="submit" class="btn">Lookup</button>
  </form>

  <?php if (!empty($results)): ?>
    <div class="geo-results">
      <h2>Results for <?= htmlspecialchars($target) ?></h2>
      <ul>
        <li><strong>IP:</strong> <?= htmlspecialchars($results['ip']) ?></li>
        <li><strong>Country:</strong> <?= htmlspecialchars($results['country']) ?></li>
        <li><strong>City:</strong> <?= htmlspecialchars($results['city']) ?></li>
        <li><strong>Timezone:</strong> <?= htmlspecialchars($results['timezone']) ?></li>
        <li><strong>Latitude:</strong> <?= htmlspecialchars($results['latitude']) ?></li>
        <li><strong>Longitude:</strong> <?= htmlspecialchars($results['longitude']) ?></li>
        <li><strong>ISP:</strong> <?= htmlspecialchars($results['isp']) ?></li>
      </ul>
    </div>
  <?php endif; ?>
</section>
