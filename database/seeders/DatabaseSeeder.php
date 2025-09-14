<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed roles and order statuses first
        $this->call([
            RoleSeeder::class,
            OrderStatusSeeder::class,
        ]);

        // Create test users
        User::factory(10)->create();
        
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Seed fashion studio data
        $this->call([
            DesignerSeeder::class,
            SeasonalCollectionsSeeder::class,
            SeasonalProductsSeeder::class,
            OrderSeeder::class,
        ]);
    }
}
