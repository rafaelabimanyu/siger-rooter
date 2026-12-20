<?php

namespace Database\Factories;

use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'customer_name' => fake()->name(),
            'area_city_slug' => 'bandar-lampung',
            'area_district_slug' => 'kedaton',
            'area_label' => 'Kedaton, Bandar Lampung',
            'service_slug' => 'jasa-kitchen-sink-mampet',
            'rating' => 5,
            'comment' => 'Penanganan rapi, dua teknisi cekatan, saluran dapur langsung lancar tanpa bongkar keramik.',
            'source' => 'google_maps',
            'reviewed_at' => now()->subDays(fake()->numberBetween(1, 30))->toDateString(),
            'is_verified' => true,
            'is_published' => true,
        ];
    }
}
