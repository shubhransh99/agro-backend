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
        $adminPassword = (string) config('admin.password', '');

        if ($adminPassword === '') {
            $this->command?->warn('Admin user was not seeded because ADMIN_PASSWORD is empty.');

            return;
        }

        User::query()->updateOrCreate(
            ['email' => config('admin.email', 'admin@agro.com')],
            [
                'name' => config('admin.name', 'Agro Pharma Admin'),
                'password' => $adminPassword,
                'email_verified_at' => now(),
            ],
        );
    }
}
