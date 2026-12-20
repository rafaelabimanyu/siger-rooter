<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Layanan '.fake()->unique()->words(2, true);

        return [
            'slug' => Str::slug($name),
            'name' => $name,
            'short_name' => $name,
            'summary' => 'Penanganan saluran mampet memakai mesin rooter RIDGID tanpa bongkar.',
            'ideal_for' => 'Rumah tinggal, kos, ruko, dan usaha kuliner.',
            'process_summary' => 'Pembersihan mekanis menggunakan kabel spiral fleksibel hingga aliran lancar.',
            'symptoms' => [
                'Air menggenang lambat surut.',
                'Bau saluran naik ke ruangan.',
            ],
            'related_slugs' => [],
            'is_ai_illustration' => false,
            'sort_order' => 1,
            'is_active' => true,
        ];
    }
}
