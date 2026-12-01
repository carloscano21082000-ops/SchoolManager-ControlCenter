<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            [
                'email' => 'admin@schoolmanager.com',
            ],
            [
                'name' => 'Admin Render',
                'password' => Hash::make('12345678'),
            ]
        );

        User::updateOrCreate(
            [
                'email' => 'cnaranjocano@gmail.com',
            ],
            [
                'name' => 'Carlos Cano',
                'password' => Hash::make('12345678'),
            ]
        );
    }
}
