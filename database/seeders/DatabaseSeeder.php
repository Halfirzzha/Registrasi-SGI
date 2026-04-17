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
        $bootstrapEmail = (string) env('SEED_ADMIN_EMAIL', 'admin@portalpro.local');

        if (! User::query()->where('email', $bootstrapEmail)->exists()) {
            User::factory()->create([
                'username' => (string) env('SEED_ADMIN_USERNAME', 'admin.portalpro'),
                'name' => (string) env('SEED_ADMIN_NAME', 'PT Strategis Global Industri Administrator'),
                'email' => $bootstrapEmail,
                'phone_number' => (string) env('SEED_ADMIN_PHONE', '+620000000000'),
                'position' => (string) env('SEED_ADMIN_POSITION', 'System Administrator'),
                'department' => (string) env('SEED_ADMIN_DEPARTMENT', 'Information Technology'),
                'gender' => (string) env('SEED_ADMIN_GENDER', 'male'),
                'status' => 'active',
            ]);
        }
    }
}
