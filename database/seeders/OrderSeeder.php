<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 50 orders
        $orders = \App\Models\Order::factory(50)->create();
        
        // Create order items for each order
        foreach ($orders as $order) {
            $itemCount = rand(1, 5); // 1-5 items per order
            \App\Models\OrderItem::factory($itemCount)->create([
                'order_id' => $order->id,
            ]);
        }
    }
}
