<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Get admin role
        $adminRole = Role::where('name', 'admin')->first();
        
        if (!$adminRole) {
            $this->command->error('Admin role not found. Please run RoleSeeder first.');
            return;
        }

        // Create admin user
        $admin = User::updateOrCreate(
            ['email' => 'admin@fashionstudio.com'],
            [
                'name' => 'Admin User',
                'email' => 'admin@fashionstudio.com',
                'password' => Hash::make('password123'),
                'role_id' => $adminRole->id,
                'phone' => '+381 11 123 4567',
            ]
        );

        // Create manager user
        $managerRole = Role::where('name', 'manager')->first();
        if ($managerRole) {
            $manager = User::updateOrCreate(
                ['email' => 'manager@fashionstudio.com'],
                [
                    'name' => 'Manager User',
                    'email' => 'manager@fashionstudio.com',
                    'password' => Hash::make('password123'),
                    'role_id' => $managerRole->id,
                    'phone' => '+381 11 123 4568',
                ]
            );
        }

        // Create customer user
        $customerRole = Role::where('name', 'customer')->first();
        if ($customerRole) {
            $customer = User::updateOrCreate(
                ['email' => 'customer@fashionstudio.com'],
                [
                    'name' => 'Customer User',
                    'email' => 'customer@fashionstudio.com',
                    'password' => Hash::make('password123'),
                    'role_id' => $customerRole->id,
                    'phone' => '+381 11 123 4569',
                ]
            );
        }

        $this->command->info('Admin users created successfully!');
        $this->command->info('Admin: admin@fashionstudio.com / password123');
        $this->command->info('Manager: manager@fashionstudio.com / password123');
        $this->command->info('Customer: customer@fashionstudio.com / password123');
    }
}
