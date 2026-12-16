<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', env('ADMIN_EMAIL', 'admin@uri.ac.id'))->first();

        $items = [
            [
                'slug' => 'jadwal-her-registrasi-semester-gasal-2026-2027',
                'title' => 'Jadwal Her-Registrasi Semester Gasal 2026/2027',
                'excerpt' => 'Her-registrasi mahasiswa lama dibuka 1–15 Juli 2026 melalui SIAKAD.',
                'published_at' => '2026-05-10',
                'status' => 'published',
            ],
            [
                'slug' => 'pengumuman-beasiswa-unggulan-republik-2026',
                'title' => 'Pengumuman Beasiswa Unggulan Republik 2026',
                'excerpt' => 'Pendaftaran beasiswa prestasi dibuka bagi mahasiswa aktif semester 2–6.',
                'published_at' => '2026-05-05',
                'status' => 'published',
            ],
            [
                'slug' => 'pemeliharaan-sistem-siakad-terjadwal',
                'title' => 'Pemeliharaan Sistem SIAKAD Terjadwal',
                'excerpt' => 'Layanan SIAKAD tidak dapat diakses pada 2 Mei 2026 pukul 22.00–02.00 WIB.',
                'published_at' => '2026-04-28',
                'status' => 'published',
            ],
        ];

        foreach ($items as $item) {
            Announcement::query()->updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['user_id' => $admin?->id])
            );
        }
    }
}
