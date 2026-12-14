<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminEmail = env('ADMIN_EMAIL');
        $adminPassword = env('ADMIN_PASSWORD');

        if (! is_string($adminEmail) || trim($adminEmail) === ''
            || ! is_string($adminPassword) || trim($adminPassword) === '') {
            throw new \RuntimeException('Set ADMIN_EMAIL and ADMIN_PASSWORD before running the seeder.');
        }

        User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Radit',
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
            ]
        );
    }
}
