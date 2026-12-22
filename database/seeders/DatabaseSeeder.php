<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Default admin login — CHANGE THE PASSWORD after first login (or edit here before seeding).
        User::updateOrCreate(
            ['email' => 'admin@castman.com'],
            ['name' => 'Admin', 'password' => 'Admin@12345', 'is_admin' => true]
        );
    }
}
