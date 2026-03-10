<?php
// update_exchange_rates.php
// Place this file in your Laravel root directory (same level as composer.json)

require_once __DIR__ . '/vendor/autoload.php';

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

try {
    // Fetch latest rates from Exchange Rates API (free)
    $apiUrl = 'https://api.exchangerate-api.com/v4/latest/NGN';
    $response = file_get_contents($apiUrl);
    
    if ($response === false) {
        throw new Exception('Failed to fetch exchange rates from API');
    }
    
    $data = json_decode($response, true);
    
    if (!$data || !isset($data['rates'])) {
        throw new Exception('Invalid API response');
    }
    
    $rates = $data['rates'];
    
    // Update each currency in your database
    $updates = [
        'USD' => $rates['USD'] ?? null,
        'GBP' => $rates['GBP'] ?? null,
        'GHS' => $rates['GHS'] ?? null,
        'XAF' => $rates['XAF'] ?? null,
        'KES' => $rates['KES'] ?? null
    ];
    
    foreach ($updates as $currencyCode => $rate) {
        if ($rate !== null) {
            DB::table('currencies')
                ->where('code', $currencyCode)
                ->update([
                    'exchange_rate' => $rate,
                    'updated_at' => now()
                ]);
            
            echo "✓ Updated $currencyCode: $rate\n";
        } else {
            echo "✗ No rate found for $currencyCode\n";
        }
    }
    
    echo "\n--- Exchange rates updated at " . date('Y-m-d H:i:s') . " ---\n";
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "Time: " . date('Y-m-d H:i:s') . "\n";
}