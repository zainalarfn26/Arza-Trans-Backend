<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin ARZA',
            'email' => 'admin@arza.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'User ARZA',
            'email' => 'user@arza.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);
    }
}
