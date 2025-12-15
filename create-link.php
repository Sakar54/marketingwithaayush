<?php
// Temporary script to create storage link on cPanel
require_once 'bootstrap/app.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

try {
    $kernel->call('storage:link');
    echo "Storage link created successfully!";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>