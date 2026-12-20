<?php

namespace Database\Seeders;

use App\Models\CoverageArea;
use App\Support\LampungRegionData;
use Illuminate\Database\Seeder;

class LampungCoverageSeeder extends Seeder
{
    public function run(): void
    {
        $cities = LampungRegionData::cities();

        foreach ($cities as $citySlug => $city) {
            CoverageArea::updateOrCreate(
                ['slug_key' => "city:{$citySlug}"],
                [
                    'type' => 'city',
                    'city_slug' => $citySlug,
                    'city_name' => $city['name'],
                    'district_slug' => null,
                    'district_name' => null,
                    'zone' => $city['zone'],
                    'is_base' => (bool) $city['is_base'],
                    'is_active' => true,
                    'is_indexable' => true,
                    'latitude' => $city['latitude'],
                    'longitude' => $city['longitude'],
                    'summary' => $city['summary'],
                    'intro' => $city['intro'],
                    'local_profile' => $city['local_profile'],
                    'local_challenges' => $city['local_challenges'],
                    'focus_keyword' => 'jasa saluran mampet '.strtolower((string) $city['short_name']),
                ],
            );

            $prioritySlugs = $city['priority_districts'] ?? [];

            foreach ($city['districts'] as $districtName) {
                $districtSlug = LampungRegionData::slug($districtName);
                $isBaseDistrict = $citySlug === 'metro' && $districtSlug === 'metro-selatan';
                $isPriority = in_array($districtSlug, $prioritySlugs, true) && (int) $city['zone'] <= 2;
                $copy = LampungRegionData::districtCopy($city, $districtName, $isBaseDistrict);

                CoverageArea::firstOrCreate(
                    ['slug_key' => "district:{$citySlug}/{$districtSlug}"],
                    [
                        'type' => 'district',
                        'city_slug' => $citySlug,
                        'city_name' => $city['name'],
                        'district_slug' => $districtSlug,
                        'district_name' => $districtName,
                        'zone' => $city['zone'],
                        'is_base' => $isBaseDistrict,
                        'is_active' => true,
                        'is_indexable' => $isPriority,
                        'latitude' => $city['latitude'],
                        'longitude' => $city['longitude'],
                        'summary' => $copy['summary'],
                        'intro' => $copy['intro'],
                        'local_profile' => $copy['local_profile'],
                        'local_challenges' => $copy['local_challenges'],
                        'faqs' => $copy['faqs'],
                        'focus_keyword' => 'jasa saluran mampet '.strtolower($districtName).' '.strtolower((string) $city['short_name']),
                    ],
                );
            }
        }
    }
}
