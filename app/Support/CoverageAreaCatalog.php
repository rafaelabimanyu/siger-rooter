<?php

namespace App\Support;

use App\Models\CoverageArea;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class CoverageAreaCatalog
{
    /**
     * Return all active Lampung cities (15 Kabupaten/Kota), falling back to master data if unseeded.
     *
     * @return Collection<int, CoverageArea>
     */
    public function cities(): Collection
    {
        $cached = Cache::get('siger:catalog_cities');
        if ($cached instanceof Collection && $cached->isNotEmpty()) {
            return $cached;
        }

        $dbCities = CoverageArea::query()
            ->active()
            ->cities()
            ->orderBy('zone')
            ->orderByDesc('is_base')
            ->orderBy('city_name')
            ->get();

        if ($dbCities->isNotEmpty()) {
            Cache::put('siger:catalog_cities', $dbCities, 600);

            return $dbCities;
        }

        return collect(LampungRegionData::cities())
            ->map(static function (array $city, string $citySlug): CoverageArea {
                return new CoverageArea([
                    'slug_key' => "city:{$citySlug}",
                    'type' => 'city',
                    'city_slug' => $citySlug,
                    'city_name' => $city['name'],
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
                ]);
            })
            ->sortBy([['zone', 'asc'], ['is_base', 'desc'], ['city_name', 'asc']])
            ->values();
    }

    public function findCity(string $citySlug): ?CoverageArea
    {
        $fromDb = CoverageArea::query()
            ->active()
            ->cities()
            ->where('city_slug', $citySlug)
            ->first();

        if ($fromDb !== null) {
            return $fromDb;
        }

        return $this->cities()->firstWhere('city_slug', $citySlug);
    }

    /**
     * Return all active districts belonging to a city.
     *
     * @return Collection<int, CoverageArea>
     */
    public function districtsForCity(string $citySlug): Collection
    {
        $dbDistricts = CoverageArea::query()
            ->active()
            ->districts()
            ->where('city_slug', $citySlug)
            ->orderByDesc('is_base')
            ->orderByDesc('is_indexable')
            ->orderBy('district_name')
            ->get();

        if ($dbDistricts->isNotEmpty()) {
            return $dbDistricts;
        }

        $city = LampungRegionData::cities()[$citySlug] ?? null;

        if ($city === null) {
            return collect();
        }

        $prioritySlugs = $city['priority_districts'] ?? [];

        return collect($city['districts'])
            ->map(static function (string $districtName) use ($city, $citySlug, $prioritySlugs): CoverageArea {
                $districtSlug = LampungRegionData::slug($districtName);
                $isBase = $citySlug === 'metro' && $districtSlug === 'metro-selatan';
                $isPriority = in_array($districtSlug, $prioritySlugs, true) && (int) $city['zone'] <= 2;
                $copy = LampungRegionData::districtCopy($city, $districtName, $isBase);

                return new CoverageArea([
                    'slug_key' => "district:{$citySlug}/{$districtSlug}",
                    'type' => 'district',
                    'city_slug' => $citySlug,
                    'city_name' => $city['name'],
                    'district_slug' => $districtSlug,
                    'district_name' => $districtName,
                    'zone' => $city['zone'],
                    'is_base' => $isBase,
                    'is_active' => true,
                    'is_indexable' => $isPriority,
                    'latitude' => $city['latitude'],
                    'longitude' => $city['longitude'],
                    'summary' => $copy['summary'],
                    'intro' => $copy['intro'],
                    'local_profile' => $copy['local_profile'],
                    'local_challenges' => $copy['local_challenges'],
                    'faqs' => $copy['faqs'],
                ]);
            })
            ->sortBy([['is_base', 'desc'], ['is_indexable', 'desc'], ['district_name', 'asc']])
            ->values();
    }

    public function findDistrict(string $citySlug, string $districtSlug): ?CoverageArea
    {
        $fromDb = CoverageArea::query()
            ->active()
            ->districts()
            ->where('city_slug', $citySlug)
            ->where('district_slug', $districtSlug)
            ->first();

        if ($fromDb !== null) {
            return $fromDb;
        }

        return $this->districtsForCity($citySlug)->firstWhere('district_slug', $districtSlug);
    }

    /**
     * Build lightweight JSON dataset for Quick Consultation & Lampung Area Finder.
     *
     * @return array<int, array<string, mixed>>
     */
    public function finderPayload(): array
    {
        $cached = Cache::get('siger:catalog_finder_payload');
        if (is_array($cached) && $cached !== []) {
            return $cached;
        }

        $cities = $this->cities();
        $districtsByCity = CoverageArea::query()
            ->active()
            ->districts()
            ->orderByDesc('is_base')
            ->orderBy('district_name')
            ->get(['city_slug', 'district_slug', 'district_name', 'is_base', 'is_indexable'])
            ->groupBy('city_slug');

        $payload = [];

        foreach ($cities as $city) {
            $cityDistricts = $districtsByCity->get($city->city_slug);

            if ($cityDistricts === null || $cityDistricts->isEmpty()) {
                $cityDistricts = $this->districtsForCity($city->city_slug);
            }

            $payload[] = [
                'slug' => $city->city_slug,
                'name' => $city->city_name,
                'short_name' => str_replace(['Kabupaten ', 'Kota '], '', $city->city_name),
                'zone' => $city->zone,
                'eta' => $city->resolvedEta(),
                'is_base' => $city->is_base,
                'url' => route('areas.city', ['city' => $city->city_slug]),
                'districts' => $cityDistricts->map(static fn (CoverageArea $district): array => [
                    'slug' => $district->district_slug,
                    'name' => $district->district_name,
                    'is_base' => $district->is_base,
                    'is_indexable' => $district->is_indexable,
                    'url' => route('areas.district', [
                        'city' => $city->city_slug,
                        'district' => $district->district_slug,
                    ]),
                ])->values()->all(),
            ];
        }

        if ($districtsByCity->isNotEmpty()) {
            Cache::put('siger:catalog_finder_payload', $payload, 600);
        }

        return $payload;
    }
}
