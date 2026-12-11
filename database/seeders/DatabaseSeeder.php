<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrator',
                'role' => '1',
                'status' => 1,
                'hp' => '081234567890',
                'password' => bcrypt('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'sopian@admin.com'],
            [
                'name' => 'Sopian Aji Saputra',
                'role' => '0',
                'status' => 1,
                'hp' => '081234567891',
                'password' => bcrypt('password'),
            ]
        );
           User::updateOrCreate(
            ['email' => 'Prian@admin.com'],
            [
                'name' => 'Prian',
                'role' => '0',
                'status' => 1,
                'hp' => '081234567891',
                'password' => bcrypt('Prian_13'),
            ]
        );
    }
}
