<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Super Admin
        User::create([
            'name' => 'Super Administrator',
            'email' => 'unggul@gmail.com',
            'password' => Hash::make('superadmin123'),
            'role' => 'super_admin',
            'email_verified_at' => now(),
        ]);

        // Admin biasa
        User::create([
            'name' => 'Administrator',
            'email' => 'nova@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // User tambahan
        User::create([
            'name' => 'Manager',
            'email' => 'andregultom599@gmail.com',
            'password' => Hash::make('ultah110322'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
    }
}