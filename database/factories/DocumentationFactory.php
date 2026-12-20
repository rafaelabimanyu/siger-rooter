<?php

namespace Database\Factories;

use App\Models\Documentation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Documentation>
 */
class DocumentationFactory extends Factory
{
    /**
     * Define the model's default state (consent disabled by default).
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => 'Penanganan '.fake()->randomElement(['WC Mampet', 'Kitchen Sink', 'Floor Drain']),
            'service_slug' => fake()->randomElement(['jasa-wc-mampet', 'jasa-kitchen-sink-mampet', 'jasa-floor-drain-mampet']),
            'area_slug' => fake()->randomElement(['bandar-lampung', 'metro']),
            'district_label' => fake()->randomElement(['Kedaton, Bandar Lampung', 'Sukarame, Bandar Lampung', 'Metro Pusat, Kota Metro']),
            'media_type' => 'photo',
            'media_path' => 'images/docs/sample-work.webp',
            'media_width' => 1200,
            'media_height' => 900,
            'caption' => 'Pembersihan saluran secara mekanis memakai mesin rooter RIDGID tanpa bongkar lantai.',
            'has_customer_consent' => false,
            'is_ai_illustration' => false,
            'worked_at' => now()->subDays(fake()->numberBetween(1, 30))->toDateString(),
            'is_published' => false,
        ];
    }

    /**
     * Mark documentation as having explicit customer consent and published status.
     */
    public function consentedPublished(): static
    {
        return $this->state(fn (array $attributes): array => [
            'has_customer_consent' => true,
            'is_published' => true,
        ]);
    }
}
