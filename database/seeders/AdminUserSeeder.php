<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@novacom.com'],
            [
                'name' => 'Administrateur',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // Ensure the admin has a profile
        if (!$admin->profile) {
            $admin->profile()->create([
                'first_name' => 'Admin',
                'last_name' => 'NovaCom',
                'role' => 'client', // Default role for profile as 'admin' is not in the enum
            ]);
        }
    }
}
