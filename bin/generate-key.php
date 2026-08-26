<?php

/**
 * Generate a secure APP_KEY for .env file
 */

$key = 'base64:' . base64_encode(random_bytes(32));

echo "🔑 Generated APP_KEY:\n";
echo "-------------------\n";
echo $key . "\n";
echo "-------------------\n\n";

// Optionally update .env file automatically
$envFile = __DIR__ . '/../.env';

if (file_exists($envFile)) {
    $envContent = file_get_contents($envFile);
    
    if (strpos($envContent, 'APP_KEY=') !== false) {
        // Replace existing key
        $updated = preg_replace(
            '/^APP_KEY=.*$/m',
            'APP_KEY=' . $key,
            $envContent
        );
        
        file_put_contents($envFile, $updated);
        echo "✅ Updated APP_KEY in .env file\n\n";
    } else {
        // Append if doesn't exist
        file_put_contents($envFile, "\nAPP_KEY=" . $key . "\n", FILE_APPEND);
        echo "✅ Added APP_KEY to .env file\n\n";
    }
} else {
    echo "⚠️  .env file not found. Please add this key manually:\n";
    echo "APP_KEY=" . $key . "\n";
}