<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin SDN 6 Tubanan',
            'email' => 'admin@sdn6tubanan.sch.id',
            'password' => Hash::make('password123'),
            'email_verified_at' => now()
        ]);

        echo "✓ Admin user created successfully!\n";
        echo "  Email: admin@sdn6tubanan.sch.id\n";
        echo "  Password: password123\n\n";
    }
}