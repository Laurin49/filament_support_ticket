<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'admin',
            'email' => 'admin@hsv.de',
            'email_verified_at' => now(),
            'password' => bcrypt('hsv1887tv'),
            'remember_token' => Str::random(10),
        ]);

        User::create([
            'name' => 'elfadli',
            'email' => 'elfadli@hsv.de',
            'email_verified_at' => now(),
            'password' => bcrypt('hsv1887tv'),
            'remember_token' => Str::random(10),
        ]);
    }
}
