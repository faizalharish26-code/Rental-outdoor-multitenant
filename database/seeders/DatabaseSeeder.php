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
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Test User',
                'email_verified_at' => now(),
                'password' => Hash::make('admin1234'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'pelanggan@gmail.com'],
            [
                'name' => 'pelanggan',
                'email_verified_at' => now(),
                'password' => Hash::make('pelanggan1234'),
            ]
        );

        if (app()->environment('local', 'testing')) {
            $this->call([
                DemoCatalogSeeder::class,
                CustomerCatalogSeeder::class,
            ]);
        }
    }
}
