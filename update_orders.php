<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;

echo "Updating existing orders...\n";

// Find all pending orders
$orders = Order::where('status', 'pending')
              ->where('payment_status', 'pending')
              ->get();

echo "Found " . $orders->count() . " pending orders\n";

foreach ($orders as $order) {
    $order->update([
        'status' => 'processing',
        'payment_status' => 'paid'
    ]);
    
    echo "Updated Order #{$order->order_number} to processing/paid\n";
}

echo "All orders updated successfully!\n";
