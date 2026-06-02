<?php
// database/seeders/AdminUserSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'ادمین',
            'family' => 'سیستم',
            'email' => 'admin@example.com',
            'phone' => '09123456789',
            'role' => 'admin',
            'password' => Hash::make('12345678'),
        ]);

        // ایجاد کاربر عادی نمونه
        User::create([
            'name' => 'کاربر',
            'family' => 'نمونه',
            'email' => 'user@example.com',
            'phone' => '09129876543',
            'role' => 'user',
            'password' => Hash::make('12345678'),
        ]);
    }
}
