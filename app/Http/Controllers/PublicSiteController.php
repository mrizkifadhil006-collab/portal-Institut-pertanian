<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PublicSiteController extends Controller
{
    public function home(): View
    {
        $news = $this->newsItems();
        return view('pages.home', [
            'slides' => $this->heroSlides(),
            'stats' => $this->stats(),
            'leader' => $this->leader(),
            'announcements' => $this->announcements(),
            'latestNews' => array_slice($news, 0, 4),
            'achievements' => array_slice($this->achievementItems(), 0, 3),
            'faculties' => array_slice($this->faculties(), 0, 6),
            'facilities' => array_slice($this->facilityItems(), 0, 4),
            'testimonials' => $this->testimonials(),
        ]);
    }

    public function profile(): View
    {
        return view('pages.profile', [
            'stats' => $this->stats(),
            'leader' => $this->leader(),
            'values' => [
                ['icon' => 'verified', 'title' => 'Integritas', 'desc' => 'Menjunjung tinggi etika, kejujuran, dan tanggung jawab dalam seluruh kegiatan akademik.'],
                ['icon' => 'lightbulb', 'title' => 'Inovasi', 'desc' => 'Mendorong gagasan baru, riset berdampak, dan solusi kreatif bagi masyarakat.'],
                ['icon' => 'public', 'title' => 'Keunggulan', 'desc' => 'Berkomitmen pada mutu pendidikan, penelitian, dan pengabdian bertaraf nasional-global.'],
                ['icon' => 'diversity_3', 'title' => 'Kebangsaan', 'desc' => 'Mengabdi pada kepentingan bangsa dengan semangat inklusif dan berkeadaban.'],
            ],
            'missions' => [
                'Menyelenggarakan pendidikan tinggi yang bermutu, inklusif, dan relevan dengan kebutuhan bangsa.',
                'Mengembangkan riset dan inovasi yang berkontribusi pada kemajuan ilmu pengetahuan dan kesejahteraan masyarakat.',
                'Melaksanakan pengabdian kepada masyarakat berbasis kebutuhan dan potensi daerah.',
                'Membangun tata kelola universitas yang transparan, akuntabel, dan berkelanjutan.',
                'Memperluas jejaring kerja sama nasional dan internasional untuk penguatan tridarma perguruan tinggi.',
            ],
        ]);
    }

    public function programs(): View
    {
        return view('pages.programs', [
            'faculties' => $this->faculties(),
        ]);
    }

    public function facilities(): View
    {
        return view('pages.facilities', [
            'facilities' => $this->facilityItems(),
        ]);
    }

    public function newsIndex(): View
    {
        $category = request('kategori');
        $q = trim((string) request('q', ''));
        $items = $this->newsItems();
        $categories = array_values(array_unique(array_map(fn ($n) => $n['category'], $items)));

        $filtered = array_values(array_filter($items, function ($n) use ($category, $q) {
            $matchCat = !$category || $category === 'Semua' || $n['category'] === $category;
            $hay = mb_strtolower($n['title'] . ' ' . $n['excerpt']);
            $matchQ = $q === '' || str_contains($hay, mb_strtolower($q));
            return $matchCat && $matchQ;
        }));

        $featured = $filtered[0] ?? ($items[0] ?? null);
        $rest = $featured ? array_values(array_filter($filtered, fn ($n) => $n['slug'] !== $featured['slug'])) : $filtered;

        return view('pages.news.index', [
            'featured' => $featured,
            'news' => $rest,
            'categories' => $categories,
            'activeCategory' => $category ?: 'Semua',
            'q' => $q,
        ]);
    }

    public function newsShow(string $slug): View
    {
        $items = $this->newsItems();
        $article = collect($items)->firstWhere('slug', $slug);
        abort_unless($article, 404);
        $related = array_values(array_filter($items, fn ($n) => $n['slug'] !== $slug));
        $related = array_slice($related, 0, 3);

        return view('pages.news.show', [
            'article' => $article,
            'related' => $related,
        ]);
    }

    public function achievements(): View
    {
        $level = request('tingkat');
        $q = trim((string) request('q', ''));
        $items = $this->achievementItems();
        $levels = ['Semua', 'Internasional', 'Nasional', 'Wilayah'];

        $filtered = array_values(array_filter($items, function ($a) use ($level, $q) {
            $matchLevel = !$level || $level === 'Semua' || $a['level'] === $level;
            $hay = mb_strtolower($a['title'] . ' ' . $a['name'] . ' ' . $a['unit']);
            $matchQ = $q === '' || str_contains($hay, mb_strtolower($q));
            return $matchLevel && $matchQ;
        }));

        return view('pages.achievements', [
            'achievements' => $filtered,
            'levels' => $levels,
            'activeLevel' => $level ?: 'Semua',
            'q' => $q,
        ]);
    }

    private function heroSlides(): array
    {
        return [
            [
                'eyebrow' => 'Penerimaan Mahasiswa Baru',
                'title' => 'Membentuk Pemimpin Bangsa Berintegritas dan Berdaya Saing Global',
                'desc' => 'Universitas Republik Indonesia berkomitmen menyelenggarakan pendidikan tinggi bermutu yang mengintegrasikan riset, pengabdian, dan nilai kebangsaan dalam 12 fakultas terakreditasi Unggul.',
                'image' => asset('images/hero-campus.svg'),
                'primary' => ['label' => 'Jelajahi Program Studi', 'url' => route('programs')],
                'secondary' => ['label' => 'Profil Universitas', 'url' => route('profile')],
            ],
            [
                'eyebrow' => 'Riset & Inovasi',
                'title' => 'Riset Berdampak untuk Kemajuan Ilmu Pengetahuan dan Bangsa',
                'desc' => 'Pusat riset dan laboratorium terpadu URI mendorong kolaborasi lintas disiplin untuk menghasilkan inovasi yang bermanfaat bagi masyarakat dan industri nasional.',
                'image' => asset('images/campus-lab.svg'),
                'primary' => ['label' => 'Lihat Fasilitas', 'url' => route('facilities')],
                'secondary' => ['label' => 'Berita Terkini', 'url' => route('news.index')],
            ],
            [
                'eyebrow' => 'Prestasi Mahasiswa',
                'title' => 'Mahasiswa URI Mengukir Prestasi di Tingkat Nasional dan Dunia',
                'desc' => 'Dukungan pembinaan dan ekosistem akademik yang kuat mengantarkan mahasiswa URI meraih penghargaan bergengsi di berbagai kompetisi.',
                'image' => asset('images/campus-auditorium.svg'),
                'primary' => ['label' => 'Lihat Prestasi', 'url' => route('achievements')],
                'secondary' => ['label' => 'Baca Berita', 'url' => route('news.index')],
            ],
        ];
    }

    private function stats(): array
    {
        return [
            ['value' => '12', 'label' => 'Fakultas', 'note' => 'Lintas disiplin ilmu'],
            ['value' => '86', 'label' => 'Program Studi', 'note' => 'Terakreditasi BAN-PT'],
            ['value' => '24.800+', 'label' => 'Mahasiswa', 'note' => 'Aktif & berprestasi'],
            ['value' => '1.200+', 'label' => 'Dosen & Tendik', 'note' => 'Berdedikasi tinggi'],
        ];
    }

    private function leader(): array
    {
        return [
            'name' => 'Prof. Dr. H. Suryaman Pratama, M.Si.',
            'role' => 'Rektor Universitas Republik Indonesia',
            'photo' => asset('images/leader-rector.svg'),
            'quote' => 'Universitas Republik Indonesia hadir untuk mencetak generasi yang tidak hanya unggul secara intelektual, tetapi juga berkarakter, berintegritas, dan siap mengabdi bagi kemajuan bangsa. Kami berkomitmen menjadikan kampus ini sebagai ruang tumbuhnya pemimpin masa depan yang berdaya saing global.',
            'message' => 'Melalui penguatan tridarma perguruan tinggi, kami terus bertransformasi membangun ekosistem pembelajaran yang adaptif, riset yang berdampak, serta pengabdian yang menyentuh kebutuhan nyata masyarakat.',
        ];
    }

    private function announcements(): array
    {
        return [
            ['date' => '10 Mei 2026', 'title' => 'Jadwal Her-Registrasi Semester Gasal 2026/2027', 'desc' => 'Her-registrasi mahasiswa lama dibuka 1–15 Juli 2026 melalui SIAKAD.'],
            ['date' => '5 Mei 2026', 'title' => 'Pengumuman Beasiswa Unggulan Republik 2026', 'desc' => 'Pendaftaran beasiswa prestasi dibuka bagi mahasiswa aktif semester 2–6.'],
            ['date' => '28 Apr 2026', 'title' => 'Pemeliharaan Sistem SIAKAD Terjadwal', 'desc' => 'Layanan SIAKAD tidak dapat diakses pada 2 Mei 2026 pukul 22.00–02.00 WIB.'],
        ];
    }

    private function testimonials(): array
    {
        return [
            ['name' => 'Raka Aditya', 'role' => 'Alumni Fakultas Teknik, 2022', 'quote' => 'Dukungan laboratorium riset dan bimbingan dosen di Fakultas Teknik membekali tim kami hingga menjuarai kompetisi robotika di Tokyo.', 'avatar' => 'RA'],
            ['name' => 'Nadia Larasati', 'role' => 'Mahasiswa Fakultas Hukum, 2023', 'quote' => 'Ekosistem akademik URI mendorong saya berani bersaing di level internasional. Fasilitas moot court dan dosen pembimbing sangat membantu.', 'avatar' => 'NL'],
            ['name' => 'Dr. Bambang Wicaksono', 'role' => 'Mitra Industri', 'quote' => 'Kolaborasi riset dengan URI menghasilkan solusi nyata bagi industri. Lulusannya adaptif, kompeten, dan memiliki etos kerja yang kuat.', 'avatar' => 'BW'],
        ];
    }

    private function faculties(): array
    {
        return [
            ['icon' => 'engineering', 'name' => 'Fakultas Teknik & Rekayasa', 'slug' => 'teknik', 'count' => 12, 'desc' => 'Mencetak insinyur inovatif di bidang sipil, mesin, elektro, industri, dan teknologi manufaktur.', 'programs' => ['Teknik Sipil', 'Teknik Mesin', 'Teknik Elektro', 'Teknik Industri', 'Teknik Lingkungan', 'Arsitektur', 'Teknik Kimia', 'Perencanaan Wilayah dan Kota', 'Teknik Geologi', 'Teknik Metalurgi', 'Teknik Perkapalan', 'Program Profesi Insinyur']],
            ['icon' => 'computer', 'name' => 'Fakultas Ilmu Komputer', 'slug' => 'ilmu-komputer', 'count' => 6, 'desc' => 'Pusat pengembangan talenta digital, kecerdasan buatan, dan rekayasa perangkat lunak.', 'programs' => ['Informatika', 'Sistem Informasi', 'Sains Data', 'Teknologi Informasi', 'Keamanan Siber', 'Magister Ilmu Komputer']],
            ['icon' => 'account_balance', 'name' => 'Fakultas Ekonomi & Bisnis', 'slug' => 'ekonomi-bisnis', 'count' => 8, 'desc' => 'Membangun pemimpin bisnis yang beretika dengan wawasan ekonomi global dan kewirausahaan.', 'programs' => ['Manajemen', 'Akuntansi', 'Ekonomi Pembangunan', 'Bisnis Digital', 'Kewirausahaan', 'Keuangan dan Perbankan', 'Magister Manajemen', 'Magister Akuntansi']],
            ['icon' => 'gavel', 'name' => 'Fakultas Hukum', 'slug' => 'hukum', 'count' => 4, 'desc' => 'Mendidik sarjana hukum yang menjunjung keadilan, supremasi hukum, dan hak asasi manusia.', 'programs' => ['Ilmu Hukum', 'Hukum Bisnis', 'Magister Hukum', 'Program Profesi Advokat']],
            ['icon' => 'medical_services', 'name' => 'Fakultas Kedokteran', 'slug' => 'kedokteran', 'count' => 14, 'desc' => 'Menghasilkan tenaga kesehatan profesional yang humanis, kompeten, dan berorientasi layanan.', 'programs' => ['Pendidikan Dokter', 'Kedokteran Gigi', 'Keperawatan', 'Farmasi', 'Kesehatan Masyarakat', 'Gizi', 'Kebidanan', 'Fisioterapi', 'Profesi Dokter', 'Profesi Ners', 'Profesi Apoteker', 'Spesialis Penyakit Dalam', 'Spesialis Bedah', 'Magister Kesehatan Masyarakat']],
            ['icon' => 'groups', 'name' => 'Fakultas Ilmu Sosial & Politik', 'slug' => 'fisip', 'count' => 9, 'desc' => 'Mengembangkan kajian sosial-politik untuk tata kelola publik dan masyarakat yang demokratis.', 'programs' => ['Ilmu Administrasi Negara', 'Ilmu Komunikasi', 'Hubungan Internasional', 'Sosiologi', 'Ilmu Politik', 'Ilmu Pemerintahan', 'Kesejahteraan Sosial', 'Magister Administrasi Publik', 'Magister Ilmu Komunikasi']],
            ['icon' => 'school', 'name' => 'Fakultas Keguruan & Ilmu Pendidikan', 'slug' => 'fkip', 'count' => 10, 'desc' => 'Menyiapkan pendidik profesional yang inspiratif dan berkontribusi bagi kemajuan pendidikan nasional.', 'programs' => ['Pendidikan Bahasa Indonesia', 'Pendidikan Bahasa Inggris', 'Pendidikan Matematika', 'Pendidikan Biologi', 'Pendidikan Sejarah', 'Pendidikan Guru SD', 'Pendidikan Anak Usia Dini', 'Bimbingan Konseling', 'Pendidikan Ekonomi', 'Magister Pendidikan']],
            ['icon' => 'agriculture', 'name' => 'Fakultas Pertanian', 'slug' => 'pertanian', 'count' => 5, 'desc' => 'Mengembangkan ilmu pertanian berkelanjutan untuk ketahanan pangan dan kesejahteraan petani.', 'programs' => ['Agroteknologi', 'Agribisnis', 'Ilmu Tanah', 'Teknologi Pangan', 'Magister Agribisnis']],
            ['icon' => 'menu_book', 'name' => 'Fakultas Ilmu Budaya', 'slug' => 'ilmu-budaya', 'count' => 5, 'desc' => 'Melestarikan dan mengembangkan kajian bahasa, sastra, dan budaya nusantara serta global.', 'programs' => ['Sastra Indonesia', 'Sastra Inggris', 'Sastra Jepang', 'Ilmu Sejarah', 'Pariwisata']],
            ['icon' => 'mosque', 'name' => 'Fakultas Agama Islam', 'slug' => 'fai', 'count' => 4, 'desc' => 'Membina pemahaman keislaman yang moderat, berakhlak, dan relevan dengan tantangan zaman.', 'programs' => ['Pendidikan Agama Islam', 'Ekonomi Syariah', 'Hukum Keluarga Islam', 'Komunikasi Penyiaran Islam']],
            ['icon' => 'science', 'name' => 'Fakultas Matematika & Ilmu Pengetahuan Alam', 'slug' => 'fmipa', 'count' => 5, 'desc' => 'Menguatkan fondasi sains dasar untuk mendukung riset dan inovasi lintas bidang.', 'programs' => ['Matematika', 'Fisika', 'Kimia', 'Biologi', 'Statistika']],
            ['icon' => 'palette', 'name' => 'Fakultas Seni & Desain', 'slug' => 'seni-desain', 'count' => 4, 'desc' => 'Mengembangkan kreativitas seni dan desain yang berakar pada budaya dan kebutuhan industri kreatif.', 'programs' => ['Desain Komunikasi Visual', 'Seni Rupa Murni', 'Desain Produk', 'Film dan Televisi']],
        ];
    }

    private function facilityItems(): array
    {
        return [
            ['name' => 'Perpustakaan Pusat', 'desc' => 'Koleksi lebih dari 120.000 judul buku dan jurnal digital dengan ruang baca modern dan nyaman.', 'image' => asset('images/campus-library.svg'), 'icon' => 'local_library', 'tag' => 'Akademik'],
            ['name' => 'Laboratorium Riset Terpadu', 'desc' => 'Fasilitas riset multidisiplin untuk mendukung inovasi mahasiswa dan dosen lintas fakultas.', 'image' => asset('images/campus-lab.svg'), 'icon' => 'science', 'tag' => 'Riset'],
            ['name' => 'Balairung & Pusat Konvensi', 'desc' => 'Ruang serbaguna berkapasitas besar untuk wisuda, simposium, dan kegiatan kemahasiswaan.', 'image' => asset('images/campus-auditorium.svg'), 'icon' => 'apartment', 'tag' => 'Kegiatan'],
            ['name' => 'Kompleks Olahraga Mahasiswa', 'desc' => 'Fasilitas olahraga lengkap meliputi stadion mini, gor, dan lapangan untuk pembinaan atlet kampus.', 'image' => asset('images/campus-sports.svg'), 'icon' => 'fitness_center', 'tag' => 'Olahraga'],
            ['name' => 'Gedung Rektorat & Layanan Terpadu', 'desc' => 'Pusat layanan administrasi akademik dan kemahasiswaan yang terintegrasi dan ramah mahasiswa.', 'image' => asset('images/campus-building.svg'), 'icon' => 'domain', 'tag' => 'Layanan'],
            ['name' => 'Asrama Mahasiswa', 'desc' => 'Hunian kampus yang aman dan nyaman untuk mendukung kehidupan belajar mahasiswa dari berbagai daerah.', 'image' => asset('images/campus-dorm.svg'), 'icon' => 'home_work', 'tag' => 'Hunian'],
        ];
    }

    private function newsItems(): array
    {
        return [
            ['slug' => 'uri-resmikan-pusat-riset-ai-robotika', 'category' => 'Riset & Inovasi', 'title' => 'URI Resmikan Pusat Riset Kecerdasan Buatan & Robotika Nasional', 'excerpt' => 'Pusat riset baru ini menjadi wadah kolaborasi peneliti lintas fakultas dan mitra industri untuk pengembangan AI dan robotika yang berdampak bagi bangsa.', 'date' => '12 Mei 2026', 'date_iso' => '2026-05-12', 'author' => 'Humas URI', 'image' => asset('images/news-research.svg'), 'featured' => true, 'body' => [
                'Universitas Republik Indonesia secara resmi meresmikan Pusat Riset Kecerdasan Buatan dan Robotika Nasional sebagai langkah strategis memperkuat ekosistem inovasi kampus. Fasilitas ini diharapkan menjadi pusat kolaborasi antara peneliti, mahasiswa, dan mitra industri dalam mengembangkan solusi teknologi yang relevan dengan kebutuhan nasional.',
                'Peresmian ditandai dengan penandatanganan nota kerja sama bersama sejumlah mitra industri teknologi dan lembaga riset nasional. Dalam sambutannya, Rektor menyampaikan bahwa pusat riset ini akan fokus pada pengembangan kecerdasan buatan yang etis, robotika terapan, serta penguatan talenta digital Indonesia.',
                'Pusat riset ini dilengkapi laboratorium komputasi performa tinggi, ruang kolaborasi, serta area pengujian robot otonom. Selain mendukung kegiatan riset, fasilitas ini juga akan menjadi ruang pembelajaran mahasiswa dari berbagai fakultas untuk terlibat dalam proyek nyata berbasis teknologi.'
            ]],
            ['slug' => 'simposium-asean-ketahanan-energi-transisi-hijau', 'category' => 'Akademik', 'title' => 'Simposium ASEAN: Ketahanan Energi & Transisi Hijau', 'excerpt' => 'URI menjadi tuan rumah simposium internasional yang menghadirkan akademisi dan pemangku kebijakan dari 10 negara anggota ASEAN.', 'date' => '8 Mei 2026', 'date_iso' => '2026-05-08', 'author' => 'Fakultas Teknik', 'image' => asset('images/news-symposium.svg'), 'featured' => false, 'body' => [
                'Universitas Republik Indonesia menyelenggarakan Simposium ASEAN tentang Ketahanan Energi dan Transisi Hijau yang menghadirkan 42 akademisi terkemuka dari 10 negara anggota ASEAN. Forum ini membahas strategi transisi energi yang adil dan berkelanjutan di kawasan Asia Tenggara.',
                'Kegiatan ini menjadi ruang pertukaran pengetahuan antara perguruan tinggi, pemerintah, dan industri dalam merespons tantangan perubahan iklim. Para peserta menekankan pentingnya kolaborasi riset lintas negara untuk mempercepat pengembangan energi bersih.'
            ]],
            ['slug' => 'akses-terbuka-120-ribu-jurnal-ilmiah', 'category' => 'Layanan Kampus', 'title' => 'Akses Terbuka 120.000 Jurnal Ilmiah Internasional', 'excerpt' => 'Perpustakaan Pusat URI memperluas akses jurnal digital untuk mendukung riset mahasiswa dan dosen di seluruh fakultas.', 'date' => '5 Mei 2026', 'date_iso' => '2026-05-05', 'author' => 'Perpustakaan Pusat', 'image' => asset('images/news-library.svg'), 'featured' => false, 'body' => [
                'Perpustakaan Pusat Universitas Republik Indonesia meluncurkan layanan akses terbuka ke lebih dari 120.000 jurnal ilmiah internasional. Langkah ini diambil untuk memperkuat budaya riset dan memudahkan sivitas akademika dalam menemukan referensi ilmiah berkualitas.',
                'Layanan ini dapat diakses melalui akun SIAKAD bagi seluruh mahasiswa dan dosen. Perpustakaan juga menyediakan pendampingan literasi informasi untuk membantu pengguna memaksimalkan pemanfaatan sumber daya digital.'
            ]],
            ['slug' => 'inovasi-rover-otonom-mahasiswa-teknik', 'category' => 'Kemahasiswaan', 'title' => 'Inovasi Rover Otonom Karya Mahasiswa Fakultas Teknik', 'excerpt' => 'Tim mahasiswa URI berhasil mengembangkan rover otonom untuk misi pencarian dan penyelamatan di medan bencana.', 'date' => '1 Mei 2026', 'date_iso' => '2026-05-01', 'author' => 'Fakultas Teknik', 'image' => asset('images/news-robotics.svg'), 'featured' => false, 'body' => [
                'Tim robotika Fakultas Teknik Universitas Republik Indonesia memperkenalkan rover otonom karya mahasiswa yang dirancang untuk membantu misi pencarian dan penyelamatan di medan bencana. Rover ini mampu memetakan area, mendeteksi hambatan, dan mengirimkan data visual secara real-time.',
                'Pengembangan rover melibatkan kolaborasi mahasiswa lintas program studi, mulai dari teknik elektro, informatika, hingga teknik mesin. Inovasi ini menjadi bukti nyata kemampuan mahasiswa URI dalam menghadirkan teknologi yang bermanfaat bagi kemanusiaan.'
            ]],
            ['slug' => 'wisuda-semester-gasal-3420-lulusan', 'category' => 'Wisuda', 'title' => 'URI Kukuhkan 3.420 Lulusan Pada Wisuda Semester Gasal', 'excerpt' => 'Wisuda semester gasal ini meneguhkan komitmen URI dalam mencetak lulusan yang kompeten, berkarakter, dan siap berkontribusi.', 'date' => '25 Apr 2026', 'date_iso' => '2026-04-25', 'author' => 'Biro Akademik', 'image' => asset('images/news-graduation.svg'), 'featured' => false, 'body' => [
                'Universitas Republik Indonesia menggelar wisuda semester gasal dengan mengukuhkan 3.420 lulusan dari berbagai fakultas. Acara berlangsung khidmat di Balairung dan Pusat Konvensi URI dengan dihadiri oleh pimpinan universitas, dosen, serta keluarga wisudawan.',
                'Rektor dalam pidatonya mengajak para lulusan untuk terus belajar, menjaga integritas, dan memberikan kontribusi nyata bagi masyarakat. URI juga menekankan pentingnya jejaring alumni untuk memperkuat dampak lulusan di berbagai bidang.'
            ]],
            ['slug' => 'kerja-sama-riset-kyoto-university', 'category' => 'Kerja Sama', 'title' => 'Penandatanganan Nota Kesepahaman Riset Bersama Kyoto University', 'excerpt' => 'Kolaborasi ini mencakup pertukaran peneliti, publikasi bersama, dan pengembangan program riset strategis.', 'date' => '20 Apr 2026', 'date_iso' => '2026-04-20', 'author' => 'Kantor Urusan Internasional', 'image' => asset('images/news-partnership.svg'), 'featured' => false, 'body' => [
                'Universitas Republik Indonesia menandatangani nota kesepahaman riset dengan Kyoto University, Jepang. Kerja sama ini meliputi pertukaran peneliti, publikasi ilmiah bersama, serta pengembangan program riset strategis di bidang ketahanan lingkungan dan teknologi berkelanjutan.',
                'Melalui kemitraan ini, URI memperluas jejaring internasional sekaligus membuka peluang bagi mahasiswa dan dosen untuk terlibat dalam kolaborasi global yang berdampak.'
            ]],
        ];
    }

    private function achievementItems(): array
    {
        return [
            ['name' => 'Tim Garuda-URI', 'unit' => 'Fakultas Teknik & Rekayasa', 'title' => 'Medali Emas Asia-Pacific Autonomous Robotics 2026', 'level' => 'Internasional', 'year' => '2026', 'category' => 'Robotika', 'image' => asset('images/achievement-robotics.svg'), 'desc' => 'Meraih medali emas melalui inovasi rover otonom untuk misi pencarian dan penyelamatan.'],
            ['name' => 'Nadia Larasati & Tim', 'unit' => 'Fakultas Hukum', 'title' => 'Best Oralist Jessup International Law Moot Court', 'level' => 'Internasional', 'year' => '2026', 'category' => 'Hukum', 'image' => asset('images/achievement-mootcourt.svg'), 'desc' => 'Penghargaan Best Oralist pada kompetisi peradilan semu hukum internasional bergengsi.'],
            ['name' => 'Aldo Prasetyo', 'unit' => 'Fakultas Ilmu Komputer', 'title' => 'Silver Medal ICPC Asia Regional Programming Contest', 'level' => 'Internasional', 'year' => '2025', 'category' => 'Teknologi', 'image' => asset('images/achievement-coding.svg'), 'desc' => 'Medali perak pada kontes pemrograman ICPC tingkat regional Asia.'],
            ['name' => 'Tim PKM-Center URI', 'unit' => 'Pusat Kemahasiswaan', 'title' => 'Juara Umum Pekan Ilmiah Mahasiswa Nasional (PIMNAS) ke-39', 'level' => 'Nasional', 'year' => '2026', 'category' => 'Riset', 'image' => asset('images/achievement-research.svg'), 'desc' => 'Juara umum berkat kontribusi medali emas terbanyak dari berbagai bidang PKM.'],
            ['name' => 'Sinta Maharani', 'unit' => 'Fakultas Ekonomi & Bisnis', 'title' => 'Juara 1 Kompetisi Pasar Modal & Analisis Keuangan Nasional', 'level' => 'Nasional', 'year' => '2026', 'category' => 'Bisnis', 'image' => asset('images/achievement-business.svg'), 'desc' => 'Juara pertama analisis investasi pada kompetisi pasar modal tingkat nasional.'],
            ['name' => 'Tim KKN Desa Mandiri', 'unit' => 'Fakultas Kedokteran & FISIP', 'title' => 'Penghargaan Inovasi Kesehatan Masyarakat Kemendikbudristek', 'level' => 'Nasional', 'year' => '2025', 'category' => 'Pengabdian', 'image' => asset('images/achievement-community.svg'), 'desc' => 'Penghargaan atas program inovasi kesehatan masyarakat berbasis pemberdayaan desa.'],
            ['name' => 'Dewi Anggraini', 'unit' => 'Fakultas Ilmu Budaya', 'title' => 'Juara 1 Duta Bahasa Tingkat Provinsi', 'level' => 'Wilayah', 'year' => '2026', 'category' => 'Budaya', 'image' => asset('images/achievement-culture.svg'), 'desc' => 'Terpilih sebagai Duta Bahasa tingkat provinsi atas kontribusi pelestarian bahasa Indonesia.'],
            ['name' => 'Rizky Ramadhan', 'unit' => 'Fakultas Pertanian', 'title' => 'Inovator Muda Agroteknologi Wilayah Barat', 'level' => 'Wilayah', 'year' => '2025', 'category' => 'Pertanian', 'image' => asset('images/achievement-agri.svg'), 'desc' => 'Inovasi teknologi tepat guna untuk peningkatan produktivitas pertanian berkelanjutan.'],
        ];
    }
}
