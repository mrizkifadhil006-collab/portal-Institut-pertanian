<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\Announcement;
use App\Models\NewsPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $editor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->editor = User::factory()->editor()->create();
    }

    public function test_admin_can_create_news_post_with_uploaded_image(): void
    {
        Storage::fake(config('filesystems.default'));

        $response = $this->actingAs($this->admin)->post(route('admin.news.store'), [
            'title' => 'Berita Ujang 2026',
            'category' => 'Akademik',
            'author_name' => 'Humas URI',
            'excerpt' => 'Ringkasan berita ujian.',
            'body' => "Paragraf pertama.\n\nParagraf kedua.",
            'status' => 'published',
            'published_at' => '2026-12-10',
            'image' => $this->fakeImage('berita-ujian.png'),
        ]);

        $response->assertRedirect(route('admin.news.index'));

        $post = NewsPost::query()->where('slug', 'berita-ujang-2026')->firstOrFail();
        $this->assertSame(['Paragraf pertama.', 'Paragraf kedua.'], $post->body);
        $this->assertNotNull($post->image_path);
        Storage::disk(config('filesystems.default'))->assertExists($post->image_path);
    }

    public function test_news_post_slug_must_be_unique(): void
    {
        NewsPost::factory()->create(['slug' => 'judul-yang-sama']);

        $this->actingAs($this->admin)->post(route('admin.news.store'), [
            'title' => 'Judul Yang Sama',
            'category' => 'Akademik',
            'author_name' => 'Humas URI',
            'excerpt' => 'Ringkasan.',
            'body' => 'Isi berita.',
            'status' => 'draft',
        ])->assertSessionHasErrors('slug');
    }

    public function test_news_list_is_paginated_and_searchable(): void
    {
        NewsPost::factory()->count(12)->create();
        NewsPost::factory()->create(['title' => 'Penemuan Unik Kampus']);

        $this->actingAs($this->admin)->get(route('admin.news.index'))
            ->assertOk()
            ->assertViewHas('newsPosts', fn ($paginator) => $paginator->total() === 13 && $paginator->perPage() === 10);

        $this->actingAs($this->admin)->get(route('admin.news.index', ['q' => 'Unik Kampus']))
            ->assertOk()
            ->assertSee('Penemuan Unik Kampus');
    }

    public function test_editor_can_update_but_cannot_delete_news_post(): void
    {
        $post = NewsPost::factory()->create(['title' => 'Berita Lama']);

        $this->actingAs($this->editor)->get(route('admin.news.edit', $post))->assertOk();

        $this->actingAs($this->editor)->put(route('admin.news.update', $post), [
            'title' => 'Berita Diperbarui Editor',
            'category' => 'Akademik',
            'author_name' => 'Humas URI',
            'excerpt' => 'Ringkasan.',
            'body' => 'Isi berita.',
            'status' => 'draft',
        ])->assertRedirect(route('admin.news.index'));

        $this->assertDatabaseHas('news_posts', ['id' => $post->id, 'title' => 'Berita Diperbarui Editor']);

        $this->actingAs($this->editor)->delete(route('admin.news.destroy', $post))->assertForbidden();
        $this->actingAs($this->admin)->delete(route('admin.news.destroy', $post))->assertRedirect(route('admin.news.index'));
        $this->assertDatabaseMissing('news_posts', ['id' => $post->id]);
    }

    public function test_admin_has_full_achievement_crud_and_editor_cannot_delete(): void
    {
        Storage::fake(config('filesystems.default'));

        $this->actingAs($this->admin)->post(route('admin.achievements.store'), [
            'title' => 'Medali Ujian Prestasi',
            'name' => 'Tim Ujian',
            'unit' => 'Fakultas Teknik',
            'level' => 'Nasional',
            'year' => '2026',
            'category' => 'Robotika',
            'description' => 'Deskripsi prestasi ujian.',
            'status' => 'published',
            'published_at' => '2026-12-01',
            'image' => $this->fakeImage('prestasi.png'),
        ])->assertRedirect(route('admin.achievements.index'));

        $achievement = Achievement::query()->where('title', 'Medali Ujian Prestasi')->firstOrFail();
        $this->assertNotNull($achievement->slug);
        Storage::disk(config('filesystems.default'))->assertExists($achievement->image_path);

        $this->actingAs($this->editor)->put(route('admin.achievements.update', $achievement), [
            'title' => 'Medali Ujian Prestasi Revisi',
            'name' => 'Tim Ujian',
            'unit' => 'Fakultas Teknik',
            'level' => 'Nasional',
            'year' => '2026',
            'category' => 'Robotika',
            'description' => 'Deskripsi revisi.',
            'status' => 'published',
            'published_at' => '2026-12-01',
        ])->assertRedirect(route('admin.achievements.index'));

        $this->assertDatabaseHas('achievements', ['id' => $achievement->id, 'title' => 'Medali Ujian Prestasi Revisi']);
        $this->actingAs($this->editor)->delete(route('admin.achievements.destroy', $achievement))->assertForbidden();
        $this->actingAs($this->admin)->delete(route('admin.achievements.destroy', $achievement))->assertRedirect(route('admin.achievements.index'));
    }

    public function test_admin_has_full_announcement_crud_and_editor_cannot_delete(): void
    {
        $this->actingAs($this->editor)->post(route('admin.announcements.store'), [
            'title' => 'Pengumuman Ujian Editor',
            'excerpt' => 'Isi pengumuman ujian.',
            'status' => 'published',
            'published_at' => '2026-12-02',
        ])->assertRedirect(route('admin.announcements.index'));

        $announcement = Announcement::query()->where('slug', 'pengumuman-ujian-editor')->firstOrFail();

        $this->actingAs($this->admin)->put(route('admin.announcements.update', $announcement), [
            'title' => 'Pengumuman Ujian Revisi',
            'excerpt' => 'Isi revisi.',
            'status' => 'draft',
        ])->assertRedirect(route('admin.announcements.index'));

        $this->assertDatabaseHas('announcements', ['id' => $announcement->id, 'title' => 'Pengumuman Ujian Revisi']);
        $this->actingAs($this->editor)->delete(route('admin.announcements.destroy', $announcement))->assertForbidden();
        $this->actingAs($this->admin)->delete(route('admin.announcements.destroy', $announcement))->assertRedirect(route('admin.announcements.index'));
    }

    public function test_only_admin_can_manage_users_and_cannot_delete_self(): void
    {
        $this->actingAs($this->editor)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($this->editor)->post(route('admin.users.store'), [])->assertForbidden();

        $this->actingAs($this->admin)->post(route('admin.users.store'), [
            'name' => 'Staf Baru',
            'email' => 'staf@uri.ac.id',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'editor',
        ])->assertRedirect(route('admin.users.index'));

        $staf = User::query()->where('email', 'staf@uri.ac.id')->firstOrFail();
        $this->assertTrue($staf->isEditor());

        $this->actingAs($this->admin)->put(route('admin.users.update', $staf), [
            'name' => 'Staf Diubah',
            'email' => 'staf@uri.ac.id',
            'role' => 'admin',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', ['id' => $staf->id, 'name' => 'Staf Diubah', 'role' => 'admin']);

        $this->actingAs($this->admin)->delete(route('admin.users.destroy', $this->admin))->assertForbidden();
        $this->actingAs($this->admin)->delete(route('admin.users.destroy', $staf))->assertRedirect(route('admin.users.index'));
    }

    public function test_all_admin_crud_forms_render_for_authorized_users(): void
    {
        $post = NewsPost::factory()->create();
        $achievement = Achievement::factory()->create();
        $announcement = Announcement::factory()->create();

        $this->actingAs($this->admin)->get(route('admin.news.create'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.news.edit', $post))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.achievements.create'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.achievements.edit', $achievement))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.announcements.create'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.announcements.edit', $announcement))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.users.create'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.users.edit', $this->editor))->assertOk();

        $this->actingAs($this->editor)->get(route('admin.news.create'))->assertOk();
        $this->actingAs($this->editor)->get(route('admin.achievements.create'))->assertOk();
        $this->actingAs($this->editor)->get(route('admin.announcements.create'))->assertOk();
        $this->actingAs($this->editor)->get(route('admin.users.create'))->assertForbidden();
    }

    public function test_guest_is_redirected_from_all_admin_crud_routes(): void
    {
        $post = NewsPost::factory()->create();
        $achievement = Achievement::factory()->create();
        $announcement = Announcement::factory()->create();

        $this->get(route('admin.news.index'))->assertRedirect(route('login'));
        $this->get(route('admin.news.edit', $post))->assertRedirect(route('login'));
        $this->get(route('admin.achievements.index'))->assertRedirect(route('login'));
        $this->get(route('admin.achievements.edit', $achievement))->assertRedirect(route('login'));
        $this->get(route('admin.announcements.index'))->assertRedirect(route('login'));
        $this->get(route('admin.announcements.edit', $announcement))->assertRedirect(route('login'));
    }

    /**
     * GD is not available in every test environment, so use a valid 1x1 PNG payload.
     */
    private function fakeImage(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $name,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/l9kAAAAASUVORK5CYII='),
        );
    }
}
