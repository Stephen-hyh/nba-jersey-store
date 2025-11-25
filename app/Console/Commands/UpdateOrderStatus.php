<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;

class UpdateOrderStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:update-status {--all : Update all pending orders}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update order status for existing orders';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if ($this->option('all')) {
            // Update all pending orders to processing and paid
            $orders = Order::where('status', 'pending')
                          ->where('payment_status', 'pending')
                          ->get();

            foreach ($orders as $order) {
                $order->update([
                    'status' => 'processing',
                    'payment_status' => 'paid'
                ]);
            }

            $this->info("Updated {$orders->count()} orders to processing/paid status.");
        } else {
            $this->info('Use --all flag to update all pending orders');
        }

        return 0;
    }
}
