<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'customer',
                'display_name' => 'Customer',
                'description' => 'Regular customer who can browse and purchase products',
            ],
            [
                'name' => 'manager',
                'display_name' => 'Manager',
                'description' => 'Manager who can view and manage orders',
            ],
            [
                'name' => 'admin',
                'display_name' => 'Administrator',
                'description' => 'Full system administrator with all permissions',
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
