<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@smean.cup'],
            [
                'name' => 'Admin SMEAN Cup',
                'password' => Hash::make('root1234'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );
    }
}
