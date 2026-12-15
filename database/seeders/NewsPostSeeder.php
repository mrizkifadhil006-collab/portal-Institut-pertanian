<?php

namespace Database\Seeders;

use App\Models\NewsPost;
use App\Models\User;
use Illuminate\Database\Seeder;

class NewsPostSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', env('ADMIN_EMAIL', 'admin@uri.ac.id'))->first();

        $items = [
            [
                'slug' => 'uri-resmikan-pusat-riset-ai-robotika',
                'category' => 'Riset & Inovasi',
                'title' => 'URI Resmikan Pusat Riset Kecerdasan Buatan & Robotika Nasional',
                'excerpt' => 'Pusat riset baru ini menjadi wadah kolaborasi peneliti lintas fakultas dan mitra industri untuk pengembangan AI dan robotika yang berdampak bagi bangsa.',
                'published_at' => '2026-05-12',
                'author_name' => 'Humas URI',
                'image_path' => 'images/news-research.svg',
                'is_featured' => true,
                'status' => 'published',
                'body' => [
                    'Universitas Republik Indonesia secara resmi meresmikan Pusat Riset Kecerdasan Buatan dan Robotika Nasional sebagai langkah strategis memperkuat ekosistem inovasi kampus. Fasilitas ini diharapkan menjadi pusat kolaborasi antara peneliti, mahasiswa, dan mitra industri dalam mengembangkan solusi teknologi yang relevan dengan kebutuhan nasional.',
                    'Peresmian ditandai dengan penandatanganan nota kerja sama bersama sejumlah mitra industri teknologi dan lembaga riset nasional. Dalam sambutannya, Rektor menyampaikan bahwa pusat riset ini akan fokus pada pengembangan kecerdasan buatan yang etis, robotika terapan, serta penguatan talenta digital Indonesia.',
                    'Pusat riset ini dilengkapi laboratorium komputasi performa tinggi, ruang kolaborasi, serta area pengujian robot otonom. Selain mendukung kegiatan riset, fasilitas ini juga akan menjadi ruang pembelajaran mahasiswa dari berbagai fakultas untuk terlibat dalam proyek nyata berbasis teknologi.',
                ],
            ],
            [
                'slug' => 'simposium-asean-ketahanan-energi-transisi-hijau',
                'category' => 'Akademik',
                'title' => 'Simposium ASEAN: Ketahanan Energi & Transisi Hijau',
                'excerpt' => 'URI menjadi tuan rumah simposium internasional yang menghadirkan akademisi dan pemangku kebijakan dari 10 negara anggota ASEAN.',
                'published_at' => '2026-05-08',
                'author_name' => 'Fakultas Teknik',
                'image_path' => 'images/news-symposium.svg',
                'is_featured' => false,
                'status' => 'published',
                'body' => [
                    'Universitas Republik Indonesia menyelenggarakan Simposium ASEAN tentang Ketahanan Energi dan Transisi Hijau yang menghadirkan 42 akademisi terkemuka dari 10 negara anggota ASEAN. Forum ini membahas strategi transisi energi yang adil dan berkelanjutan di kawasan Asia Tenggara.',
                    'Kegiatan ini menjadi ruang pertukaran pengetahuan antara perguruan tinggi, pemerintah, dan industri dalam merespons tantangan perubahan iklim. Para peserta menekankan pentingnya kolaborasi riset lintas negara untuk mempercepat pengembangan energi bersih.',
                ],
            ],
            [
                'slug' => 'akses-terbuka-120-ribu-jurnal-ilmiah',
                'category' => 'Layanan Kampus',
                'title' => 'Akses Terbuka 120.000 Jurnal Ilmiah Internasional',
                'excerpt' => 'Perpustakaan Pusat URI memperluas akses jurnal digital untuk mendukung riset mahasiswa dan dosen di seluruh fakultas.',
                'published_at' => '2026-05-05',
                'author_name' => 'Perpustakaan Pusat',
                'image_path' => 'images/news-library.svg',
                'is_featured' => false,
                'status' => 'published',
                'body' => [
                    'Perpustakaan Pusat Universitas Republik Indonesia meluncurkan layanan akses terbuka ke lebih dari 120.000 jurnal ilmiah internasional. Langkah ini diambil untuk memperkuat budaya riset dan memudahkan sivitas akademika dalam menemukan referensi ilmiah berkualitas.',
                    'Layanan ini dapat diakses melalui akun SIAKAD bagi seluruh mahasiswa dan dosen. Perpustakaan juga menyediakan pendampingan literasi informasi untuk membantu pengguna memaksimalkan pemanfaatan sumber daya digital.',
                ],
            ],
            [
                'slug' => 'inovasi-rover-otonom-mahasiswa-teknik',
                'category' => 'Kemahasiswaan',
                'title' => 'Inovasi Rover Otonom Karya Mahasiswa Fakultas Teknik',
                'excerpt' => 'Tim mahasiswa URI berhasil mengembangkan rover otonom untuk misi pencarian dan penyelamatan di medan bencana.',
                'published_at' => '2026-05-01',
                'author_name' => 'Fakultas Teknik',
                'image_path' => 'images/news-robotics.svg',
                'is_featured' => false,
                'status' => 'published',
                'body' => [
                    'Tim robotika Fakultas Teknik Universitas Republik Indonesia memperkenalkan rover otonom karya mahasiswa yang dirancang untuk membantu misi pencarian dan penyelamatan di medan bencana. Rover ini mampu memetakan area, mendeteksi hambatan, dan mengirimkan data visual secara real-time.',
                    'Pengembangan rover melibatkan kolaborasi mahasiswa lintas program studi, mulai dari teknik elektro, informatika, hingga teknik mesin. Inovasi ini menjadi bukti nyata kemampuan mahasiswa URI dalam menghadirkan teknologi yang bermanfaat bagi kemanusiaan.',
                ],
            ],
            [
                'slug' => 'wisuda-semester-gasal-3420-lulusan',
                'category' => 'Wisuda',
                'title' => 'URI Kukuhkan 3.420 Lulusan Pada Wisuda Semester Gasal',
                'excerpt' => 'Wisuda semester gasal ini meneguhkan komitmen URI dalam mencetak lulusan yang kompeten, berkarakter, dan siap berkontribusi.',
                'published_at' => '2026-04-25',
                'author_name' => 'Biro Akademik',
                'image_path' => 'images/news-graduation.svg',
                'is_featured' => false,
                'status' => 'published',
                'body' => [
                    'Universitas Republik Indonesia menggelar wisuda semester gasal dengan mengukuhkan 3.420 lulusan dari berbagai fakultas. Acara berlangsung khidmat di Balairung dan Pusat Konvensi URI dengan dihadiri oleh pimpinan universitas, dosen, serta keluarga wisudawan.',
                    'Rektor dalam pidatonya mengajak para lulusan untuk terus belajar, menjaga integritas, dan memberikan kontribusi nyata bagi masyarakat. URI juga menekankan pentingnya jejaring alumni untuk memperkuat dampak lulusan di berbagai bidang.',
                ],
            ],
            [
                'slug' => 'kerja-sama-riset-kyoto-university',
                'category' => 'Kerja Sama',
                'title' => 'Penandatanganan Nota Kesepahaman Riset Bersama Kyoto University',
                'excerpt' => 'Kolaborasi ini mencakup pertukaran peneliti, publikasi bersama, dan pengembangan program riset strategis.',
                'published_at' => '2026-04-20',
                'author_name' => 'Kantor Urusan Internasional',
                'image_path' => 'images/news-partnership.svg',
                'is_featured' => false,
                'status' => 'published',
                'body' => [
                    'Universitas Republik Indonesia menandatangani nota kesepahaman riset dengan Kyoto University, Jepang. Kerja sama ini meliputi pertukaran peneliti, publikasi ilmiah bersama, serta pengembangan program riset strategis di bidang ketahanan lingkungan dan teknologi berkelanjutan.',
                    'Melalui kemitraan ini, URI memperluas jejaring internasional sekaligus membuka peluang bagi mahasiswa dan dosen untuk terlibat dalam kolaborasi global yang berdampak.',
                ],
            ],
        ];

        foreach ($items as $item) {
            NewsPost::query()->updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['user_id' => $admin?->id])
            );
        }
    }
}
