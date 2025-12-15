<?php

/**
 * Standalone Migration Script for cPanel
 * Usage: php migrate.php
 */

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

echo "Starting migration process...\n";

try {
    // Run migrations
    $kernel->call('migrate', ['--force' => true]);
    echo "✓ Migrations completed\n";
    
    // Cache config
    $kernel->call('config:cache');
    echo "✓ Config cached\n";
    
    // Cache routes
    $kernel->call('route:cache');
    echo "✓ Routes cached\n";
    
    // Cache views
    $kernel->call('view:cache');
    echo "✓ Views cached\n";
    
    // Create storage link
    $kernel->call('storage:link');
    echo "✓ Storage link created\n";
    
    echo "\n🎉 Migration completed successfully!\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}