<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
public function run(): void
{
    \App\Models\User::create([
        'name' => 'Super Admin',
        'email' => 'admin@salesvision.com',
        'password' => bcrypt('admin123'),
        'role' => 'Super Admin',
    ]);

    \App\Models\User::create([
        'name' => 'Pak Direktur',
        'email' => 'ceo@salesvision.com',
        'password' => bcrypt('admin123'),
        'role' => 'Executive',
    ]);
}
}
