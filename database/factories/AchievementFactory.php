<?php

namespace Database\Factories;

use App\Models\Achievement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Achievement>
 */
class AchievementFactory extends Factory
{
    public function definition(): array
    {
        $publishedAt = fake()->dateTimeBetween('-2 years', 'now');

        return [
            'user_id' => User::factory(),
            'name' => fake()->name(),
            'unit' => fake()->randomElement([
                'Fakultas Teknik & Rekayasa',
                'Fakultas Ilmu Komputer',
                'Fakultas Hukum',
                'Fakultas Ekonomi & Bisnis',
            ]),
            'title' => rtrim(fake()->sentence(6), '.'),
            'level' => fake()->randomElement(['Internasional', 'Nasional', 'Wilayah']),
            'year' => (string) $publishedAt->format('Y'),
            'category' => fake()->randomElement(['Riset', 'Teknologi', 'Hukum', 'Bisnis', 'Budaya']),
            'image_path' => 'images/achievement-research.svg',
            'description' => fake()->paragraph(),
            'published_at' => $publishedAt->format('Y-m-d'),
            'status' => 'published',
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => [
            'status' => 'draft',
            'published_at' => null,
        ]);
    }

    public function archived(): static
    {
        return $this->state(fn () => [
            'status' => 'archived',
        ]);
    }

    public function international(): static
    {
        return $this->state(fn () => [
            'level' => 'Internasional',
        ]);
    }
}
