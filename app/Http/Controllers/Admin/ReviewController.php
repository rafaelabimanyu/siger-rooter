<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Support\CoverageAreaCatalog;
use App\Support\LampungRegionData;
use App\Support\ServiceCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(ServiceCatalog $serviceCatalog, CoverageAreaCatalog $areaCatalog): View
    {
        $reviews = Review::query()
            ->latest('reviewed_at')
            ->latest('id')
            ->paginate(20);

        return view('admin.reviews.index', [
            'reviews' => $reviews,
            'cities' => $areaCatalog->cities(),
            'services' => $serviceCatalog->services(),
            'stats' => [
                'total' => Review::query()->count(),
                'published' => Review::query()->published()->count(),
                'average' => Review::query()->published()->avg('rating'),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'area_city_slug' => ['nullable', 'string', Rule::in(array_keys(LampungRegionData::cities()))],
            'area_district_slug' => ['nullable', 'string', 'max:120'],
            'area_label' => ['required', 'string', 'max:160'],
            'service_slug' => ['nullable', 'string', Rule::in(array_keys(config('siger.services', [])))],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'max:1000'],
            'source' => ['required', 'string', Rule::in(['google_maps', 'whatsapp', 'langsung'])],
            'reviewed_at' => ['nullable', 'date'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        Review::create([
            'customer_name' => $data['customer_name'],
            'area_city_slug' => ($data['area_city_slug'] ?? null) ?: null,
            'area_district_slug' => ($data['area_district_slug'] ?? null) ?: null,
            'area_label' => $data['area_label'],
            'service_slug' => ($data['service_slug'] ?? null) ?: null,
            'rating' => (int) $data['rating'],
            'comment' => $data['comment'],
            'source' => $data['source'],
            'reviewed_at' => ($data['reviewed_at'] ?? null) ?: now()->toDateString(),
            'is_verified' => true,
            'is_published' => $request->boolean('is_published', true),
        ]);

        return redirect()->route('admin.reviews.index')->with('status', 'Ulasan pelanggan nyata berhasil dicatat.');
    }

    public function edit(Review $review, ServiceCatalog $serviceCatalog, CoverageAreaCatalog $areaCatalog): View
    {
        return view('admin.reviews.edit', [
            'review' => $review,
            'cities' => $areaCatalog->cities(),
            'services' => $serviceCatalog->services(),
        ]);
    }

    public function update(Request $request, Review $review): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'area_city_slug' => ['nullable', 'string', Rule::in(array_keys(LampungRegionData::cities()))],
            'area_district_slug' => ['nullable', 'string', 'max:120'],
            'area_label' => ['required', 'string', 'max:160'],
            'service_slug' => ['nullable', 'string', Rule::in(array_keys(config('siger.services', [])))],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'max:1000'],
            'source' => ['required', 'string', Rule::in(['google_maps', 'whatsapp', 'langsung'])],
            'reviewed_at' => ['nullable', 'date'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $review->update([
            'customer_name' => $data['customer_name'],
            'area_city_slug' => ($data['area_city_slug'] ?? null) ?: null,
            'area_district_slug' => ($data['area_district_slug'] ?? null) ?: null,
            'area_label' => $data['area_label'],
            'service_slug' => ($data['service_slug'] ?? null) ?: null,
            'rating' => (int) $data['rating'],
            'comment' => $data['comment'],
            'source' => $data['source'],
            'reviewed_at' => ($data['reviewed_at'] ?? null) ?: $review->reviewed_at,
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.reviews.index')->with('status', 'Data ulasan pelanggan diperbarui.');
    }

    public function togglePublish(Review $review): RedirectResponse
    {
        $review->update([
            'is_published' => ! $review->is_published,
        ]);

        return back()->with('status', 'Status tayang ulasan diperbarui.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return redirect()->route('admin.reviews.index')->with('status', 'Ulasan dihapus.');
    }
}
