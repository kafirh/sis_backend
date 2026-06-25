<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'username' => 'superadmin',
                'name' => 'Super Admin',
                'password' => '12345678',
            ],
            [
                'username' => 'superuser',
                'name' => 'Super User',
                'password' => '12345678',
            ],
            [
                'username' => 'client',
                'name' => 'Client',
                'password' => '12345678',
            ],
            [
                'username' => 'petugas',
                'name' => 'Petugas',
                'password' => '12345678',
            ],
            [
                'username' => 'managersecurity',
                'name' => 'Manager Security',
                'password' => '12345678',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                [
                    'username' => $user['username'],
                ],
                [
                    'name' => $user['name'],
                    'password' => $user['password'],
                ]
            );
        }

    }
}
