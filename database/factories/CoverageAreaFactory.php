<?php

namespace Database\Factories;

use App\Models\CoverageArea;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CoverageArea>
 */
class CoverageAreaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $cityName = 'Kota Bandar Lampung';
        $citySlug = 'bandar-lampung';
        $districtName = fake()->unique()->city();
        $districtSlug = Str::slug($districtName);

        return [
            'slug_key' => "district:{$citySlug}/{$districtSlug}",
            'type' => 'district',
            'city_slug' => $citySlug,
            'city_name' => $cityName,
            'district_slug' => $districtSlug,
            'district_name' => $districtName,
            'zone' => 1,
            'eta_label' => null,
            'is_base' => false,
            'is_active' => true,
            'is_indexable' => false,
            'latitude' => -5.4292,
            'longitude' => 105.2610,
            'summary' => 'Penanganan saluran air mampet mekanis tanpa bongkar.',
            'intro' => 'Layanan pelancaran pipa mampet memakai mesin rooter RIDGID tanpa bongkar keramik.',
            'local_challenges' => [
                'Penumpukan lemak dapur rumah tangga dan ruko.',
                'Floor drain kamar mandi dan saluran WC tersumbat.',
            ],
        ];
    }

    public function city(string $citySlug = 'bandar-lampung', string $cityName = 'Kota Bandar Lampung'): static
    {
        return $this->state(fn (): array => [
            'slug_key' => "city:{$citySlug}",
            'type' => 'city',
            'city_slug' => $citySlug,
            'city_name' => $cityName,
            'district_slug' => null,
            'district_name' => null,
            'is_indexable' => true,
        ]);
    }

    public function indexable(): static
    {
        return $this->state(fn (): array => [
            'is_indexable' => true,
        ]);
    }
}
