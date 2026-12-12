<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('site.admin.email');
        $password = config('site.admin.password');

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Site administrator',
                'password' => Hash::make($password),
                'is_admin' => true,
                'email_verified_at' => now(),
            ],
        );

        $this->command?->warn("Admin account: {$email} — change ADMIN_PASSWORD in .env before deploying.");
    }
}
