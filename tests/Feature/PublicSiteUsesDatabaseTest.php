<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\Announcement;
use App\Models\NewsPost;
use App\Support\ContentImage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicSiteUsesDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_news_index_reads_published_posts_from_database(): void
    {
        NewsPost::factory()->create([
            'title' => 'Berita Database Unik',
            'slug' => 'berita-database-unik',
            'status' => 'published',
            'published_at' => '2026-12-01',
        ]);
        NewsPost::factory()->draft()->create([
            'title' => 'Berita Draf Rahasia',
            'slug' => 'berita-draf-rahasia',
        ]);
        NewsPost::factory()->create(['title' => 'Berita Lain Saja']);

        $this->get(route('news.index'))
            ->assertOk()
            ->assertSee('Berita Database Unik')
            ->assertDontSee('Berita Draf Rahasia');

        $this->get(route('news.index', ['q' => 'Database Unik']))
            ->assertOk()
            ->assertSee('Berita Database Unik')
            ->assertDontSee('Berita Lain Saja');
    }

    public function test_news_detail_uses_database_slug_and_hides_drafts(): void
    {
        $post = NewsPost::factory()->create([
            'title' => 'Detail Berita Database',
            'slug' => 'detail-berita-database',
            'status' => 'published',
            'published_at' => '2026-12-01',
            'body' => ['Paragraf khusus detail berita database.'],
        ]);
        NewsPost::factory()->draft()->create(['slug' => 'berita-draf-tidak-terbit']);

        $this->get(route('news.show', $post->slug))
            ->assertOk()
            ->assertSee('Detail Berita Database')
            ->assertSee('Paragraf khusus detail berita database.');

        $this->get(route('news.show', 'berita-draf-tidak-terbit'))->assertNotFound();
    }

    public function test_achievements_page_reads_published_database_records_and_filters_level(): void
    {
        Achievement::factory()->create([
            'title' => 'Prestasi Database Unik',
            'level' => 'Nasional',
            'published_at' => '2026-12-01',
        ]);
        Achievement::factory()->draft()->create(['title' => 'Prestasi Draf Rahasia']);

        $this->get(route('achievements'))
            ->assertOk()
            ->assertSee('Prestasi Database Unik')
            ->assertDontSee('Prestasi Draf Rahasia');

        $this->get(route('achievements', ['tingkat' => 'Wilayah']))
            ->assertOk()
            ->assertDontSee('Prestasi Database Unik');
    }

    public function test_homepage_reads_news_achievements_and_announcements_from_database(): void
    {
        NewsPost::factory()->create([
            'title' => 'Berita Beranda Database',
            'status' => 'published',
            'published_at' => '2026-12-01',
        ]);
        Achievement::factory()->create([
            'title' => 'Prestasi Beranda Database',
            'status' => 'published',
            'published_at' => '2026-12-01',
        ]);
        Announcement::factory()->create([
            'title' => 'Pengumuman Beranda Database',
            'status' => 'published',
            'published_at' => '2026-12-02',
        ]);
        Announcement::factory()->draft()->create(['title' => 'Pengumuman Draf Rahasia']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Berita Beranda Database')
            ->assertSee('Prestasi Beranda Database')
            ->assertSee('Pengumuman Beranda Database')
            ->assertDontSee('Pengumuman Draf Rahasia');
    }

    public function test_uploaded_image_url_is_rendered_on_public_news_detail(): void
    {
        Storage::fake(config('filesystems.default'));
        Storage::disk(config('filesystems.default'))->put('news/gambar-uji.jpg', 'dummy');

        $post = NewsPost::factory()->create([
            'slug' => 'berita-gambar-uji',
            'image_path' => 'news/gambar-uji.jpg',
            'status' => 'published',
            'published_at' => '2026-12-01',
        ]);

        $url = ContentImage::url($post->image_path);

        $this->get(route('news.show', $post->slug))
            ->assertOk()
            ->assertSee($url, false);
    }
}
