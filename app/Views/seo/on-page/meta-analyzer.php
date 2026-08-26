<?php
$pageTitle = "Meta Tags Analyzer - On-Page SEO";

// Helper functions (blijven hetzelfde)
function fetchHTML($url): ?string {
    if (!preg_match('/^https?:\/\//', $url)) {
        $url = "https://" . $url;
    }

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_USERAGENT => 'MetricsDynamicsBot/1.0 (+https://metricsdynamics.com)',
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
    ]);
    $html = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode >= 400 || !$html) {
        return null;
    }

    return $html;
}

function extractMetaTags($html): array {
    $doc = new DOMDocument();
    @$doc->loadHTML($html);
    $xpath = new DOMXPath($doc);

    $metaData = [
        'title' => '',
        'description' => '',
        'keywords' => '',
        'canonical' => '',
        'robots' => '',
        'og:title' => '',
        'og:description' => '',
        'og:image' => '',
        'og:type' => '',
        'twitter:card' => '',
        'twitter:title' => '',
        'twitter:description' => '',
        'twitter:image' => ''
    ];

    // <title>
    $titles = $doc->getElementsByTagName('title');
    if ($titles->length > 0) {
        $metaData['title'] = trim($titles->item(0)->textContent);
    }

    // Canonical
    foreach ($xpath->query('//link[@rel="canonical"]') as $link) {
        $metaData['canonical'] = trim($link->getAttribute('href'));
    }

    // <meta ...>
    foreach ($xpath->query('//meta') as $meta) {
        $name = strtolower($meta->getAttribute('name') ?: $meta->getAttribute('property'));
        $content = $meta->getAttribute('content');

        if (isset($metaData[$name])) {
            $metaData[$name] = trim($content);
        }
    }

    return $metaData;
}

function calculateScore($results): int {
    $score = 0;
    if (!empty($results['title'])) {
        $len = mb_strlen($results['title']);
        $score += ($len >= 30 && $len <= 60) ? 25 : 15;
    }
    if (!empty($results['description'])) {
        $len = mb_strlen($results['description']);
        $score += ($len >= 120 && $len <= 160) ? 25 : 15;
    }
    if (!empty($results['og:title']) && !empty($results['og:description'])) $score += 25;
    if (!empty($results['twitter:card'])) $score += 15;
    if (!empty($results['canonical'])) $score += 10;
    
    return $score;
}
?>

<div class="container mx-auto px-4 py-8 max-w-6xl">
  
  <!-- Breadcrumb -->
  <div class="text-sm breadcrumbs mb-4">
    <ul>
      <li><a href="/seo">SEO Tools</a></li>
      <li><a href="/seo/on-page">On-Page SEO</a></li>
      <li>Meta Tags Analyzer</li>
    </ul>
  </div>

  <!-- Header -->
  <div class="mb-8">
    <h1 class="text-4xl font-bold mb-2">📄 Meta Tags Analyzer</h1>
    <p class="text-base-content/70">Comprehensive analysis of title tags, meta descriptions, Open Graph, Twitter Cards, and other meta data.</p>
  </div>

  <!-- Analyzer Form -->
  <div class="card bg-base-100 shadow-xl mb-8">
    <div class="card-body">
      <form method="POST" action="/seo/on-page/meta-analyzer">
        <div class="form-control">
          <label class="label">
            <span class="label-text font-semibold">Enter URL to Analyze</span>
          </label>
          <div class="join w-full">
            <input 
              type="url" 
              name="url" 
              placeholder="https://www.example.com" 
              class="input input-bordered join-item flex-1"
              value="<?= htmlspecialchars($_POST['url'] ?? '') ?>"
              required>
            <button type="submit" class="btn btn-primary join-item">
              <i class="fas fa-search"></i> Analyze
            </button>
          </div>
          <label class="label">
            <span class="label-text-alt">Enter a full URL including https://</span>
          </label>
        </div>
      </form>
    </div>
  </div>

  <?php if (!empty($_POST['url'])): ?>
    <?php
      $url = trim($_POST['url']);
      $html = fetchHTML($url);

      if (!$html):
    ?>
        <!-- Error Alert -->
        <div class="alert alert-error shadow-lg">
          <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
          <div>
            <h3 class="font-bold">Unable to fetch the page</h3>
            <div class="text-xs">Please check the URL or try again later.</div>
          </div>
        </div>
    <?php else: ?>
        <?php
          $results = extractMetaTags($html);
          $score = calculateScore($results);
          
          // Score badge color
          if ($score >= 80) {
              $scoreBadge = 'badge-success';
              $scoreText = 'Excellent';
          } elseif ($score >= 50) {
              $scoreBadge = 'badge-warning';
              $scoreText = 'Good';
          } else {
              $scoreBadge = 'badge-error';
              $scoreText = 'Needs Work';
          }
        ?>
        
        <!-- Score Card -->
        <div class="stats shadow w-full mb-8">
          <div class="stat place-items-center">
            <div class="stat-title">SEO Score</div>
            <div class="stat-value text-primary"><?= $score ?></div>
            <div class="stat-desc">
              <span class="badge <?= $scoreBadge ?> badge-lg"><?= $scoreText ?></span>
            </div>
          </div>
          
          <div class="stat place-items-center">
            <div class="stat-title">Title Length</div>
            <div class="stat-value text-secondary"><?= mb_strlen($results['title']) ?></div>
            <div class="stat-desc">characters (optimal: 50-60)</div>
          </div>
          
          <div class="stat place-items-center">
            <div class="stat-title">Description Length</div>
            <div class="stat-value text-accent"><?= mb_strlen($results['description']) ?></div>
            <div class="stat-desc">characters (optimal: 150-160)</div>
          </div>
        </div>

        <!-- Results Tabs -->
        <div role="tablist" class="tabs tabs-lifted tabs-lg">
          
          <!-- Tab 1: Basic Meta Tags -->
          <input type="radio" name="meta_tabs" role="tab" class="tab" aria-label="Basic SEO" checked />
          <div role="tabpanel" class="tab-content bg-base-100 border-base-300 rounded-box p-6">
            <h3 class="text-xl font-bold mb-4 flex items-center gap-2">
              🎯 Essential SEO Tags
            </h3>
            
            <div class="overflow-x-auto">
              <table class="table table-zebra">
                <tbody>
                  <tr>
                    <td class="font-semibold w-48">Title Tag</td>
                    <td>
                      <div class="flex items-center gap-2">
                        <?php if ($results['title']): ?>
                          <span class="badge badge-success badge-sm">✓</span>
                        <?php else: ?>
                          <span class="badge badge-error badge-sm">✗</span>
                        <?php endif; ?>
                        <code class="bg-base-200 px-2 py-1 rounded text-sm flex-1">
                          <?= htmlspecialchars($results['title'] ?: '— Not found') ?>
                        </code>
                      </div>
                      <?php if ($results['title']): ?>
                        <?php 
                          $titleLen = mb_strlen($results['title']);
                          if ($titleLen < 30 || $titleLen > 60):
                        ?>
                          <div class="text-xs text-warning mt-1">
                            ⚠️ <?= $titleLen < 30 ? 'Too short' : 'Too long' ?> (<?= $titleLen ?> chars)
                          </div>
                        <?php endif; ?>
                      <?php endif; ?>
                    </td>
                  </tr>
                  
                  <tr>
                    <td class="font-semibold">Meta Description</td>
                    <td>
                      <div class="flex items-center gap-2">
                        <?php if ($results['description']): ?>
                          <span class="badge badge-success badge-sm">✓</span>
                        <?php else: ?>
                          <span class="badge badge-error badge-sm">✗</span>
                        <?php endif; ?>
                        <code class="bg-base-200 px-2 py-1 rounded text-sm flex-1">
                          <?= htmlspecialchars($results['description'] ?: '— Not found') ?>
                        </code>
                      </div>
                      <?php if ($results['description']): ?>
                        <?php 
                          $descLen = mb_strlen($results['description']);
                          if ($descLen < 120 || $descLen > 160):
                        ?>
                          <div class="text-xs text-warning mt-1">
                            ⚠️ <?= $descLen < 120 ? 'Too short' : 'Too long' ?> (<?= $descLen ?> chars)
                          </div>
                        <?php endif; ?>
                      <?php endif; ?>
                    </td>
                  </tr>
                  
                  <tr>
                    <td class="font-semibold">Canonical URL</td>
                    <td>
                      <div class="flex items-center gap-2">
                        <?php if ($results['canonical']): ?>
                          <span class="badge badge-success badge-sm">✓</span>
                        <?php else: ?>
                          <span class="badge badge-warning badge-sm">⚠</span>
                        <?php endif; ?>
                        <code class="bg-base-200 px-2 py-1 rounded text-sm flex-1">
                          <?= htmlspecialchars($results['canonical'] ?: '— Not specified') ?>
                        </code>
                      </div>
                    </td>
                  </tr>
                  
                  <tr>
                    <td class="font-semibold">Robots</td>
                    <td>
                      <code class="bg-base-200 px-2 py-1 rounded text-sm">
                        <?= htmlspecialchars($results['robots'] ?: 'index, follow (default)') ?>
                      </code>
                    </td>
                  </tr>
                  
                  <tr>
                    <td class="font-semibold">Meta Keywords</td>
                    <td>
                      <div class="flex items-center gap-2">
                        <span class="badge badge-info badge-sm">ℹ</span>
                        <code class="bg-base-200 px-2 py-1 rounded text-sm flex-1">
                          <?= htmlspecialchars($results['keywords'] ?: '— Not used') ?>
                        </code>
                      </div>
                      <div class="text-xs text-base-content/60 mt-1">
                        Note: Most search engines ignore meta keywords
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Tab 2: Open Graph -->
          <input type="radio" name="meta_tabs" role="tab" class="tab" aria-label="Open Graph" />
          <div role="tabpanel" class="tab-content bg-base-100 border-base-300 rounded-box p-6">
            <h3 class="text-xl font-bold mb-4 flex items-center gap-2">
              📱 Open Graph (Facebook, LinkedIn)
            </h3>
            
            <?php if ($results['og:title'] || $results['og:description']): ?>
              <div class="overflow-x-auto">
                <table class="table table-zebra">
                  <tbody>
                    <tr>
                      <td class="font-semibold w-48">OG Title</td>
                      <td><code class="bg-base-200 px-2 py-1 rounded text-sm"><?= htmlspecialchars($results['og:title'] ?: '—') ?></code></td>
                    </tr>
                    <tr>
                      <td class="font-semibold">OG Description</td>
                      <td><code class="bg-base-200 px-2 py-1 rounded text-sm"><?= htmlspecialchars($results['og:description'] ?: '—') ?></code></td>
                    </tr>
                    <tr>
                      <td class="font-semibold">OG Image</td>
                      <td>
                        <?php if ($results['og:image']): ?>
                          <a href="<?= htmlspecialchars($results['og:image']) ?>" target="_blank" class="link link-primary">
                            <?= htmlspecialchars($results['og:image']) ?>
                          </a>
                        <?php else: ?>
                          <code class="bg-base-200 px-2 py-1 rounded text-sm">—</code>
                        <?php endif; ?>
                      </td>
                    </tr>
                    <tr>
                      <td class="font-semibold">OG Type</td>
                      <td><code class="bg-base-200 px-2 py-1 rounded text-sm"><?= htmlspecialchars($results['og:type'] ?: 'website (default)') ?></code></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            <?php else: ?>
              <div class="alert alert-warning">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <span>No Open Graph tags found. Add these to improve social media sharing.</span>
              </div>
            <?php endif; ?>
          </div>

          <!-- Tab 3: Twitter Card -->
          <input type="radio" name="meta_tabs" role="tab" class="tab" aria-label="Twitter" />
          <div role="tabpanel" class="tab-content bg-base-100 border-base-300 rounded-box p-6">
            <h3 class="text-xl font-bold mb-4 flex items-center gap-2">
              🐦 Twitter Card
            </h3>
            
            <?php if ($results['twitter:card']): ?>
              <div class="overflow-x-auto">
                <table class="table table-zebra">
                  <tbody>
                    <tr>
                      <td class="font-semibold w-48">Card Type</td>
                      <td><span class="badge badge-primary"><?= htmlspecialchars($results['twitter:card']) ?></span></td>
                    </tr>
                    <tr>
                      <td class="font-semibold">Twitter Title</td>
                      <td><code class="bg-base-200 px-2 py-1 rounded text-sm"><?= htmlspecialchars($results['twitter:title'] ?: $results['og:title'] ?: '—') ?></code></td>
                    </tr>
                    <tr>
                      <td class="font-semibold">Twitter Description</td>
                      <td><code class="bg-base-200 px-2 py-1 rounded text-sm"><?= htmlspecialchars($results['twitter:description'] ?: $results['og:description'] ?: '—') ?></code></td>
                    </tr>
                    <tr>
                      <td class="font-semibold">Twitter Image</td>
                      <td>
                        <?php if ($results['twitter:image']): ?>
                          <a href="<?= htmlspecialchars($results['twitter:image']) ?>" target="_blank" class="link link-primary">
                            <?= htmlspecialchars($results['twitter:image']) ?>
                          </a>
                        <?php else: ?>
                          <code class="bg-base-200 px-2 py-1 rounded text-sm"><?= htmlspecialchars($results['og:image'] ?: '—') ?></code>
                        <?php endif; ?>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            <?php else: ?>
              <div class="alert alert-warning">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <span>No Twitter Card tags found. Twitter will fall back to Open Graph if available.</span>
              </div>
            <?php endif; ?>
          </div>

          <!-- Tab 4: Recommendations -->
          <input type="radio" name="meta_tabs" role="tab" class="tab" aria-label="Tips" />
          <div role="tabpanel" class="tab-content bg-base-100 border-base-300 rounded-box p-6">
            <h3 class="text-xl font-bold mb-4">💡 Recommendations</h3>
            
            <div class="space-y-3">
              <?php if (empty($results['title'])): ?>
                <div class="alert alert-error">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                  <span><strong>Critical:</strong> Add a title tag to your page</span>
                </div>
              <?php endif; ?>
              
              <?php if (empty($results['description'])): ?>
                <div class="alert alert-error">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                  <span><strong>Critical:</strong> Add a meta description</span>
                </div>
              <?php endif; ?>
              
              <?php if (empty($results['canonical'])): ?>
                <div class="alert alert-warning">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                  <span>Add a canonical URL to prevent duplicate content issues</span>
                </div>
              <?php endif; ?>
              
              <?php if (empty($results['og:title'])): ?>
                <div class="alert alert-info">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                  <span>Add Open Graph tags for better social media previews</span>
                </div>
              <?php endif; ?>
              
              <?php if (empty($results['twitter:card'])): ?>
                <div class="alert alert-info">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                  <span>Add Twitter Card tags to optimize Twitter/X sharing</span>
                </div>
              <?php endif; ?>
              
              <?php if ($score >= 80): ?>
                <div class="alert alert-success">
                  <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                  <span><strong>Excellent!</strong> Your meta tags are well optimized</span>
                </div>
              <?php endif; ?>
            </div>
          </div>

        </div>
    <?php endif; ?>
  <?php endif; ?>

</div>