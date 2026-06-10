<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds - Create test admin account
     * 
     * Role ENUM values: '0' = customer, '1' = admin, '2' = superadmin
     */
    public function run(): void
    {
        DB::table('user')->insert([
            [
                'nama' => 'Admin ShokuX',
                'email' => 'admin@shokux.com',
                'password' => Hash::make('password123'),
                'role' => '1',  // admin
                'status' => 1,
                'hp' => '081234567890',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Customer Test',
                'email' => 'customer@shokux.com',
                'password' => Hash::make('password123'),
                'role' => '0',  // customer
                'status' => 1,
                'hp' => '082345678901',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Inactive Admin',
                'email' => 'inactive@shokux.com',
                'password' => Hash::make('password123'),
                'role' => '1',  // admin (but inactive)
                'status' => 0,
                'hp' => '083456789012',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        echo "✓ Admin accounts created:\n";
        echo "  • admin@shokux.com (password: password123) - ACTIVE ADMIN\n";
        echo "  • customer@shokux.com (password: password123) - ACTIVE CUSTOMER\n";
        echo "  • inactive@shokux.com (password: password123) - INACTIVE (for testing)\n";
    }
}

