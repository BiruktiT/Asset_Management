<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run()
    {
        // First, check if users already exist and update them
        $admin = User::where('email', 'admin@jimma.edu.et')->first();
        if ($admin) {
            // Update existing admin
            $admin->update([
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]);
        } else {
            // Create new admin user
            User::create([
                'name' => 'Admin User',
                'email' => 'admin@jimma.edu.et',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]);
        }

        $user = User::where('email', 'user@jimma.edu.et')->first();
        if ($user) {
            // Update existing user
            $user->update([
                'name' => 'Regular User',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]);
        } else {
            // Create new regular user
            User::create([
                'name' => 'Regular User',
                'email' => 'user@jimma.edu.et',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]);
        }

        // Create additional test users if they don't exist
        $testEmails = [
            'staff1@jimma.edu.et',
            'staff2@jimma.edu.et',
            'staff3@jimma.edu.et',
        ];

        foreach ($testEmails as $email) {
            $existingUser = User::where('email', $email)->first();
            if (!$existingUser) {
                User::create([
                    'name' => 'Staff ' . substr($email, 0, 5),
                    'email' => $email,
                    'password' => Hash::make('password'),
                    'role' => 'user',
                ]);
            }
        }

        $this->command->info('Users seeded successfully!');
    }
}