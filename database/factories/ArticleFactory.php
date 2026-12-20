<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(6);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 9999),
            'excerpt' => fake()->paragraph(2),
            'body_markdown' => "## Ringkasan Penanganan\n\n".fake()->paragraph(3),
            'topic_goal' => fake()->randomElement(['edukasi', 'layanan', 'lokal', 'segmen', 'konversi', 'kepercayaan']),
            'related_service_slug' => 'jasa-wc-mampet',
            'related_area_slug' => 'bandar-lampung',
            'cover_image_path' => null,
            'cover_alt' => null,
            'is_ai_illustration' => true,
            'meta_title' => Str::limit($title, 58, ''),
            'meta_description' => Str::limit(fake()->sentence(18), 155, ''),
            'is_published' => false,
            'published_at' => null,
        ];
    }

    /**
     * Mark the article as published immediately.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);
    }

    /**
     * Mark the article as scheduled for future publication.
     */
    public function scheduled(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_published' => true,
            'published_at' => now()->addDays(2),
        ]);
    }
}
