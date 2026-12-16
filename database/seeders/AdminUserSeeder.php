<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');
        $usedFallback = false;

        if (! is_string($email) || trim($email) === '') {
            $email = 'admin@uri.ac.id';
            $usedFallback = true;
        }

        if (! is_string($password) || trim($password) === '') {
            $password = 'ChangeMeNow!123';
            $usedFallback = true;
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Administrator URI',
                'role' => User::ROLE_ADMIN,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );

        $editorEmail = env('EDITOR_EMAIL', 'editor@uri.ac.id');
        $editorPassword = env('EDITOR_PASSWORD', $password);

        User::query()->updateOrCreate(
            ['email' => $editorEmail],
            [
                'name' => 'Editor Konten URI',
                'role' => User::ROLE_EDITOR,
                'password' => Hash::make($editorPassword),
                'email_verified_at' => now(),
            ]
        );

        if ($usedFallback) {
            $this->command?->warn('ADMIN_EMAIL/ADMIN_PASSWORD belum diset lengkap di .env. Seeder memakai fallback lokal. Segera set kredensial admin yang aman di .env.');
        }
    }
}
