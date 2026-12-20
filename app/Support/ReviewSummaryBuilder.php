<?php

namespace App\Support;

use App\Models\Review;
use Illuminate\Support\Collection;

class ReviewSummaryBuilder
{
    /**
     * Fetch published real customer reviews and compute honest statistics (zero fabricated ratings).
     *
     * @return array{
     *     average: float|null,
     *     count: int,
     *     distribution: array<int, array{stars: int, count: int, percent: int}>,
     *     reviews: Collection<int, Review>,
     *     scope_label: string,
     *     is_fallback: bool
     * }
     */
    public function forArea(?string $citySlug = null, ?string $districtSlug = null, ?string $locationName = null, int $limit = 6): array
    {
        $isFallback = false;
        $scopeLabel = $locationName ?? 'Provinsi Lampung';
        $reviews = collect();

        if ($citySlug !== null && $districtSlug !== null) {
            $reviews = Review::query()
                ->published()
                ->where('area_city_slug', $citySlug)
                ->where('area_district_slug', $districtSlug)
                ->latest('reviewed_at')
                ->latest('id')
                ->get();
        }

        if ($reviews->isEmpty() && $citySlug !== null) {
            $reviews = Review::query()
                ->published()
                ->where('area_city_slug', $citySlug)
                ->latest('reviewed_at')
                ->latest('id')
                ->get();

            if ($districtSlug !== null && $reviews->isNotEmpty()) {
                $isFallback = true;
                $scopeLabel = (string) (LampungRegionData::cities()[$citySlug]['name'] ?? 'Provinsi Lampung');
            }
        }

        if ($reviews->isEmpty()) {
            $reviews = Review::query()
                ->published()
                ->latest('reviewed_at')
                ->latest('id')
                ->get();

            if (($citySlug !== null || $districtSlug !== null) && $reviews->isNotEmpty()) {
                $isFallback = true;
                $scopeLabel = 'Provinsi Lampung';
            }
        }

        $count = $reviews->count();
        $average = $count > 0 ? round((float) $reviews->avg('rating'), 1) : null;
        $distribution = [];

        for ($stars = 5; $stars >= 1; $stars--) {
            $starCount = $reviews->where('rating', $stars)->count();
            $distribution[] = [
                'stars' => $stars,
                'count' => $starCount,
                'percent' => $count > 0 ? (int) round(($starCount / $count) * 100) : 0,
            ];
        }

        return [
            'average' => $average,
            'count' => $count,
            'distribution' => $distribution,
            'reviews' => $reviews->take($limit)->values(),
            'scope_label' => $scopeLabel,
            'is_fallback' => $isFallback,
        ];
    }
}
