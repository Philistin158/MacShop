<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run()
    {
        $users = [
            // 2 Admins
            [
                'name' => 'Admin One',
                'email' => 'admin1@example.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ],
            [
                'name' => 'Admin Two',
                'email' => 'admin2@example.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ],

            // 2 Clients
            [
                'name' => 'Client One',
                'email' => 'client1@example.com',
                'password' => Hash::make('password'),
                'role' => 'client',
            ],
            [
                'name' => 'Client Two',
                'email' => 'client2@example.com',
                'password' => Hash::make('password'),
                'role' => 'client',
            ]
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']], // Évite doublons
                [
                    'name' => $user['name'],
                    'password' => $user['password'],
                    'role' => $user['role'],
                    'email_verified_at' => now(), // marque l’email comme vérifié
                    'remember_token' => Str::random(10),
                ]
            );
        }
    }
}
