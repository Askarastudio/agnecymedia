<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'admin@insiamedia.com',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'is_active' => true,
                'role' => 'super-admin',
            ],
            [
                'name' => 'HRD Manager',
                'email' => 'hrd@insiamedia.com',
                'username' => 'hrd',
                'password' => Hash::make('password'),
                'is_active' => true,
                'role' => 'hrd',
            ],
            [
                'name' => 'Finance Manager',
                'email' => 'finance@insiamedia.com',
                'username' => 'finance',
                'password' => Hash::make('password'),
                'is_active' => true,
                'role' => 'finance',
            ],
            [
                'name' => 'Department Manager',
                'email' => 'manager@insiamedia.com',
                'username' => 'manager',
                'password' => Hash::make('password'),
                'is_active' => true,
                'role' => 'manager',
            ],
            [
                'name' => 'Staff Member',
                'email' => 'staff@insiamedia.com',
                'username' => 'staff',
                'password' => Hash::make('password'),
                'is_active' => true,
                'role' => 'staff',
            ],
        ];

        foreach ($users as $userData) {
            $role = Role::where('code', $userData['role'])->first();
            unset($userData['role']);
            
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                $userData
            );
            $user->roles()->syncWithoutDetaching([$role->id]);
        }
    }
}
