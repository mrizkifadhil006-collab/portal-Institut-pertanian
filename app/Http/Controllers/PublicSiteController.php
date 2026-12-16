<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Announcement;
use App\Models\NewsPost;
use App\Support\ContentImage;
use Illuminate\View\View;

class PublicSiteController extends Controller
{
    public function home(): View
    {
        $latestNews = NewsPost::query()
            ->published()
            ->latest('published_at')
            ->latest()
            ->limit(4)
            ->get()
            ->map(fn (NewsPost $post): array => $this->newsToArray($post))
            ->all();

        $achievements = Achievement::query()
            ->published()
            ->latest('published_at')
            ->latest()
            ->limit(3)
            ->get()
            ->map(fn (Achievement $achievement): array => $this->achievementToArray($achievement))
            ->all();

        $announcements = Announcement::query()
            ->published()
            ->latest('published_at')
            ->latest()
            ->limit(3)
            ->get()
            ->map(fn (Announcement $announcement): array => $this->announcementToArray($announcement))
            ->all();

        return view('pages.home', [
            'slides' => $this->heroSlides(),
            'stats' => $this->stats(),
            'leader' => $this->leader(),
            'announcements' => $announcements,
            'latestNews' => $latestNews,
            'achievements' => $achievements,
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

        $query = NewsPost::query()
            ->published()
            ->when($category && $category !== 'Semua', fn ($builder) => $builder->where('category', $category))
            ->searchLike($q, ['title', 'excerpt', 'author_name', 'category'])
            ->latest('published_at')
            ->latest();

        $featured = (clone $query)->featured()->first() ?? (clone $query)->first();
        $news = (clone $query)
            ->when($featured, fn ($builder) => $builder->whereKeyNot($featured->getKey()))
            ->paginate(12)
            ->withQueryString();

        $news->setCollection($news->getCollection()->map(
            fn (NewsPost $post): array => $this->newsToArray($post)
        ));

        return view('pages.news.index', [
            'featured' => $featured ? $this->newsToArray($featured) : null,
            'news' => $news,
            'categories' => NewsPost::query()->published()->distinct()->orderBy('category')->pluck('category')->all(),
            'activeCategory' => $category ?: 'Semua',
            'q' => $q,
        ]);
    }

    public function newsShow(string $slug): View
    {
        $article = NewsPost::query()->published()->where('slug', $slug)->firstOrFail();

        $related = NewsPost::query()
            ->published()
            ->whereKeyNot($article->getKey())
            ->latest('published_at')
            ->latest()
            ->limit(3)
            ->get()
            ->map(fn (NewsPost $post): array => $this->newsToArray($post))
            ->all();

        return view('pages.news.show', [
            'article' => $this->newsToArray($article),
            'related' => $related,
        ]);
    }

    public function achievements(): View
    {
        $level = request('tingkat');
        $q = trim((string) request('q', ''));
        $levels = ['Semua', 'Internasional', 'Nasional', 'Wilayah'];

        $achievements = Achievement::query()
            ->published()
            ->when($level && $level !== 'Semua', fn ($builder) => $builder->where('level', $level))
            ->searchLike($q, ['title', 'name', 'unit', 'category'])
            ->latest('published_at')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $achievements->setCollection($achievements->getCollection()->map(
            fn (Achievement $achievement): array => $this->achievementToArray($achievement)
        ));

        return view('pages.achievements', [
            'achievements' => $achievements,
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

    /** @return array<string, mixed> */
    private function announcementToArray(Announcement $announcement): array
    {
        return [
            'date' => optional($announcement->published_at)->translatedFormat('d M Y') ?? '-',
            'title' => $announcement->title,
            'desc' => $announcement->excerpt,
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

    /** @return array<string, mixed> */
    private function newsToArray(NewsPost $post): array
    {
        return [
            'slug' => $post->slug,
            'category' => $post->category,
            'title' => $post->title,
            'excerpt' => $post->excerpt,
            'date' => optional($post->published_at)->translatedFormat('d M Y') ?? '-',
            'date_iso' => optional($post->published_at)->toDateString(),
            'author' => $post->author_name,
            'image' => ContentImage::url($post->image_path, 'images/news-research.svg'),
            'featured' => (bool) $post->is_featured,
            'body' => is_array($post->body) ? array_values($post->body) : [],
        ];
    }

    /** @return array<string, mixed> */
    private function achievementToArray(Achievement $achievement): array
    {
        return [
            'name' => $achievement->name,
            'unit' => $achievement->unit,
            'title' => $achievement->title,
            'level' => $achievement->level,
            'year' => (string) $achievement->year,
            'category' => $achievement->category,
            'image' => ContentImage::url($achievement->image_path, 'images/achievement-research.svg'),
            'desc' => $achievement->description,
        ];
    }
}
