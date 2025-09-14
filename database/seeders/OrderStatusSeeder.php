<?php

namespace Database\Seeders;

use App\Models\OrderStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            [
                'name' => 'pending',
                'display_name' => 'Pending',
                'description' => 'Order is pending confirmation',
                'color' => '#F59E0B',
            ],
            [
                'name' => 'confirmed',
                'display_name' => 'Confirmed',
                'description' => 'Order has been confirmed',
                'color' => '#3B82F6',
            ],
            [
                'name' => 'processing',
                'display_name' => 'Processing',
                'description' => 'Order is being processed',
                'color' => '#8B5CF6',
            ],
            [
                'name' => 'shipped',
                'display_name' => 'Shipped',
                'description' => 'Order has been shipped',
                'color' => '#10B981',
            ],
            [
                'name' => 'delivered',
                'display_name' => 'Delivered',
                'description' => 'Order has been delivered',
                'color' => '#059669',
            ],
            [
                'name' => 'cancelled',
                'display_name' => 'Cancelled',
                'description' => 'Order has been cancelled',
                'color' => '#EF4444',
            ],
        ];

        foreach ($statuses as $status) {
            OrderStatus::create($status);
        }
    }
}
