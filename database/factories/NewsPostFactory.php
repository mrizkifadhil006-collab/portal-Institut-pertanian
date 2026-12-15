<?php

namespace Database\Factories;

use App\Models\NewsPost;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<NewsPost>
 */
class NewsPostFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(6);
        $publishedAt = fake()->dateTimeBetween('-1 year', 'now');

        return [
            'user_id' => User::factory(),
            'slug' => Str::slug($title),
            'category' => fake()->randomElement(['Riset & Inovasi', 'Akademik', 'Kemahasiswaan', 'Kerja Sama', 'Layanan Kampus']),
            'title' => rtrim($title, '.'),
            'excerpt' => fake()->paragraph(),
            'body' => [
                fake()->paragraph(),
                fake()->paragraph(),
                fake()->paragraph(),
            ],
            'image_path' => 'images/news-research.svg',
            'author_name' => 'Humas URI',
            'published_at' => $publishedAt->format('Y-m-d'),
            'is_featured' => false,
            'status' => 'published',
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => [
            'status' => 'draft',
            'published_at' => null,
            'is_featured' => false,
        ]);
    }

    public function archived(): static
    {
        return $this->state(fn () => [
            'status' => 'archived',
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn () => [
            'status' => 'published',
            'is_featured' => true,
        ]);
    }
}
