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
                'role' => 'superadmin',
            ],
            [
                'username' => 'supersite',
                'name' => 'Super Site',
                'password' => '12345678',
                'role' => 'supersite',
            ],
            [
                'username' => 'client',
                'name' => 'Client',
                'password' => '12345678',
                'role' => 'client',
            ],
            [
                'username' => 'petugas',
                'name' => 'Petugas',
                'password' => '12345678',
                'role' => 'petugas',
            ],
            [
                'username' => 'manager_security',
                'name' => 'Manager Security',
                'password' => '12345678',
                'role' => 'manager_security',
            ],
        ];

        foreach ($users as $user) {

            $userModel = User::updateOrCreate(
                [
                    'username' => $user['username'],
                ],
                [
                    'name' => $user['name'],
                    'password' => $user['password'],
                ]
            );

            // Assign hanya satu role
            $userModel->syncRoles($user['role']);
        }

    }
}
