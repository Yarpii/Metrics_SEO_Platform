<section class="ai-tool container">
  <h1>🤖 AI Tools</h1>
  <p>Generate text, insights, and ideas using Metrics Dynamics’ AI engine.</p>

  <?php if (!empty($error)): ?>
    <div class="alert error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form action="/ai/generate" method="post" class="ai-form">
    <label for="prompt">Enter your prompt:</label>
    <textarea name="prompt" id="prompt" rows="4" placeholder="e.g. Generate a product description for an electric scooter" required><?= htmlspecialchars($prompt ?? '') ?></textarea>
    <button type="submit" class="btn">Generate</button>
  </form>

  <?php if (!empty($generated)): ?>
    <div class="ai-results">
      <h2>AI Generated Output</h2>
      <div class="generated-content">
        <?= nl2br($generated) ?>
      </div>
    </div>
  <?php endif; ?>
</section>
