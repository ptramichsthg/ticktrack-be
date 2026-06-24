<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin account
        User::updateOrCreate(
            ['email' => 'admin@ticktrack.com'],
            [
                'name' => 'Administrator',
                'email' => 'admin@ticktrack.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Demo user account
        User::updateOrCreate(
            ['email' => 'user@ticktrack.com'],
            [
                'name' => 'Demo User',
                'email' => 'user@ticktrack.com',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        $this->command->info('Admin & Demo User seeded successfully!');
        $this->command->info('Admin  -> admin@ticktrack.com / password');
        $this->command->info('User   -> user@ticktrack.com  / password');
    }
}
