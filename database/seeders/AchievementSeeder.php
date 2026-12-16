<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AchievementSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', env('ADMIN_EMAIL', 'admin@uri.ac.id'))->first();

        $items = [
            [
                'name' => 'Tim Garuda-URI',
                'unit' => 'Fakultas Teknik & Rekayasa',
                'title' => 'Medali Emas Asia-Pacific Autonomous Robotics 2026',
                'level' => 'Internasional',
                'year' => '2026',
                'category' => 'Robotika',
                'image_path' => 'images/achievement-robotics.svg',
                'description' => 'Meraih medali emas melalui inovasi rover otonom untuk misi pencarian dan penyelamatan.',
                'published_at' => '2026-05-01',
                'status' => 'published',
            ],
            [
                'name' => 'Nadia Larasati & Tim',
                'unit' => 'Fakultas Hukum',
                'title' => 'Best Oralist Jessup International Law Moot Court',
                'level' => 'Internasional',
                'year' => '2026',
                'category' => 'Hukum',
                'image_path' => 'images/achievement-mootcourt.svg',
                'description' => 'Penghargaan Best Oralist pada kompetisi peradilan semu hukum internasional bergengsi.',
                'published_at' => '2026-04-20',
                'status' => 'published',
            ],
            [
                'name' => 'Aldo Prasetyo',
                'unit' => 'Fakultas Ilmu Komputer',
                'title' => 'Silver Medal ICPC Asia Regional Programming Contest',
                'level' => 'Internasional',
                'year' => '2025',
                'category' => 'Teknologi',
                'image_path' => 'images/achievement-coding.svg',
                'description' => 'Medali perak pada kontes pemrograman ICPC tingkat regional Asia.',
                'published_at' => '2025-11-15',
                'status' => 'published',
            ],
            [
                'name' => 'Tim PKM-Center URI',
                'unit' => 'Pusat Kemahasiswaan',
                'title' => 'Juara Umum Pekan Ilmiah Mahasiswa Nasional (PIMNAS) ke-39',
                'level' => 'Nasional',
                'year' => '2026',
                'category' => 'Riset',
                'image_path' => 'images/achievement-research.svg',
                'description' => 'Juara umum berkat kontribusi medali emas terbanyak dari berbagai bidang PKM.',
                'published_at' => '2026-03-10',
                'status' => 'published',
            ],
            [
                'name' => 'Sinta Maharani',
                'unit' => 'Fakultas Ekonomi & Bisnis',
                'title' => 'Juara 1 Kompetisi Pasar Modal & Analisis Keuangan Nasional',
                'level' => 'Nasional',
                'year' => '2026',
                'category' => 'Bisnis',
                'image_path' => 'images/achievement-business.svg',
                'description' => 'Juara pertama analisis investasi pada kompetisi pasar modal tingkat nasional.',
                'published_at' => '2026-02-18',
                'status' => 'published',
            ],
            [
                'name' => 'Tim KKN Desa Mandiri',
                'unit' => 'Fakultas Kedokteran & FISIP',
                'title' => 'Penghargaan Inovasi Kesehatan Masyarakat Kemendikbudristek',
                'level' => 'Nasional',
                'year' => '2025',
                'category' => 'Pengabdian',
                'image_path' => 'images/achievement-community.svg',
                'description' => 'Penghargaan atas program inovasi kesehatan masyarakat berbasis pemberdayaan desa.',
                'published_at' => '2025-09-05',
                'status' => 'published',
            ],
            [
                'name' => 'Dewi Anggraini',
                'unit' => 'Fakultas Ilmu Budaya',
                'title' => 'Juara 1 Duta Bahasa Tingkat Provinsi',
                'level' => 'Wilayah',
                'year' => '2026',
                'category' => 'Budaya',
                'image_path' => 'images/achievement-culture.svg',
                'description' => 'Terpilih sebagai Duta Bahasa tingkat provinsi atas kontribusi pelestarian bahasa Indonesia.',
                'published_at' => '2026-01-22',
                'status' => 'published',
            ],
            [
                'name' => 'Rizky Ramadhan',
                'unit' => 'Fakultas Pertanian',
                'title' => 'Inovator Muda Agroteknologi Wilayah Barat',
                'level' => 'Wilayah',
                'year' => '2025',
                'category' => 'Pertanian',
                'image_path' => 'images/achievement-agri.svg',
                'description' => 'Inovasi teknologi tepat guna untuk peningkatan produktivitas pertanian berkelanjutan.',
                'published_at' => '2025-08-12',
                'status' => 'published',
            ],
        ];

        foreach ($items as $item) {
            Achievement::query()->updateOrCreate(
                [
                    'title' => $item['title'],
                    'name' => $item['name'],
                    'year' => $item['year'],
                ],
                array_merge($item, [
                    'user_id' => $admin?->id,
                    'slug' => Str::slug($item['title']).'-'.$item['year'],
                ])
            );
        }
    }
}
