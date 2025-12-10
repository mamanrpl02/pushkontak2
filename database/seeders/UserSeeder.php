<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ✅ ADMIN
        User::create([
            'name' => 'Admin PushWA',
            'email' => 'admin@pushwa.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'limit_push' => 0,
            'status_aktif' => true,
            'expired_at' => null,
        ]);

        // ✅ USER CONTOH
        User::create([
            'name' => 'User Demo',
            'email' => 'user@pushwa.test',
            'password' => Hash::make('password'),
            'role' => 'user',
            'limit_push' => 100,
            'status_aktif' => true,
            'expired_at' => now()->addDays(30),
        ]);
    }
}
