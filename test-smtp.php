<?php
require __DIR__ . '/vendor/autoload.php';

// Load environment - FIX voor Windows/XAMPP
$dotenvFile = __DIR__ . '/.env';
if (!file_exists($dotenvFile)) {
    die("ERROR: .env file niet gevonden op: $dotenvFile\n");
}

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

use App\Core\Mailer;

echo "=== SMTP Email Test ===\n\n";
echo ".env file locatie: $dotenvFile\n";
echo "MAIL_HOST: " . ($_ENV['MAIL_HOST'] ?? getenv('MAIL_HOST') ?? 'NOT SET') . "\n";
echo "MAIL_PORT: " . ($_ENV['MAIL_PORT'] ?? getenv('MAIL_PORT') ?? 'NOT SET') . "\n";
echo "MAIL_USERNAME: " . ($_ENV['MAIL_USERNAME'] ?? getenv('MAIL_USERNAME') ?? 'NOT SET') . "\n";
echo "MAIL_FROM_ADDRESS: " . ($_ENV['MAIL_FROM_ADDRESS'] ?? getenv('MAIL_FROM_ADDRESS') ?? 'NOT SET') . "\n\n";

// Stop als geen config
if (empty($_ENV['MAIL_HOST']) && empty(getenv('MAIL_HOST'))) {
    die("ERROR: MAIL_HOST is niet ingesteld in .env\n");
}

$testEmail = 'stendertbeatz@gmail.com';

$html = "
<html>
<body style='font-family:Arial,sans-serif;background:#f6f6f6;padding:20px;'>
    <div style='max-width:600px;margin:auto;background:#fff;padding:20px;border-radius:8px;'>
        <h2 style='color:#2563eb;'>Test Email</h2>
        <p>Dit is een test email van Metrics Dynamics.</p>
        <p>Als je dit ontvangt, werkt de SMTP configuratie!</p>
        <hr>
        <p style='font-size:12px;color:#999;'>Metrics Dynamics © " . date('Y') . "</p>
    </div>
</body>
</html>
";

$result = Mailer::send(
    $testEmail,
    'SMTP Test - Metrics Dynamics',
    $html
);

echo "\n" . ($result ? "✅ Email succesvol verstuurd!" : "❌ Email versturen mislukt") . "\n";