<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoverageArea;
use App\Support\CoverageAreaCatalog;
use App\Support\MediaOptimizer;
use App\Support\SeoCacheManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use InvalidArgumentException;
use Throwable;

class AreaController extends Controller
{
    public function index(Request $request, CoverageAreaCatalog $areaCatalog): View
    {
        $citySlug = trim((string) $request->query('city', ''));
        $type = trim((string) $request->query('type', ''));
        $indexable = trim((string) $request->query('indexable', ''));
        $hero = trim((string) $request->query('hero', ''));
        $search = trim((string) $request->query('q', ''));

        $areas = CoverageArea::query()
            ->when($citySlug !== '', fn ($q) => $q->where('city_slug', $citySlug))
            ->when(in_array($type, ['city', 'district'], true), fn ($q) => $q->where('type', $type))
            ->when($indexable === '1', fn ($q) => $q->where('is_indexable', true))
            ->when($indexable === '0', fn ($q) => $q->where('is_indexable', false))
            ->when($hero === 'custom', fn ($q) => $q->whereNotNull('hero_image_path'))
            ->when($hero === 'missing', fn ($q) => $q->whereNull('hero_image_path'))
            ->when($search !== '', function ($q) use ($search): void {
                $escaped = addcslashes($search, '%_\\');
                $q->where(function ($nested) use ($escaped): void {
                    $nested->where('city_name', 'like', '%'.$escaped.'%')
                        ->orWhere('district_name', 'like', '%'.$escaped.'%');
                });
            })
            ->orderBy('zone')
            ->orderByRaw("CASE WHEN type = 'city' THEN 0 ELSE 1 END")
            ->orderByDesc('is_indexable')
            ->orderBy('city_name')
            ->orderBy('district_name')
            ->paginate(25)
            ->withQueryString();

        return view('admin.areas.index', [
            'areas' => $areas,
            'cities' => $areaCatalog->cities(),
            'filters' => [
                'city' => $citySlug,
                'type' => $type,
                'indexable' => $indexable,
                'hero' => $hero,
                'q' => $search,
            ],
            'stats' => [
                'cities' => CoverageArea::query()->cities()->count(),
                'districts' => CoverageArea::query()->districts()->count(),
                'indexable' => CoverageArea::query()->indexable()->count(),
                'with_hero' => CoverageArea::query()->whereNotNull('hero_image_path')->count(),
            ],
        ]);
    }

    public function edit(CoverageArea $area): View
    {
        $parentCity = $area->isDistrict()
            ? CoverageArea::query()->cities()->where('city_slug', $area->city_slug)->first()
            : null;

        return view('admin.areas.edit', [
            'area' => $area,
            'parentCity' => $parentCity,
            'etaZones' => config('siger.eta_zones', []),
        ]);
    }

    public function update(
        Request $request,
        CoverageArea $area,
        MediaOptimizer $media,
        SeoCacheManager $seoCache,
    ): RedirectResponse {
        $data = $request->validate([
            'zone' => ['required', 'integer', 'in:1,2,3'],
            'eta_label' => ['nullable', 'string', 'max:120'],
            'summary' => ['nullable', 'string', 'max:500'],
            'intro' => ['nullable', 'string', 'max:1200'],
            'local_profile' => ['nullable', 'string', 'max:1600'],
            'local_challenges_text' => ['nullable', 'string', 'max:2000'],
            'faq_questions' => ['nullable', 'array'],
            'faq_questions.*' => ['nullable', 'string', 'max:255'],
            'faq_answers' => ['nullable', 'array'],
            'faq_answers.*' => ['nullable', 'string', 'max:1000'],
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:170'],
            'focus_keyword' => ['nullable', 'string', 'max:120'],
            'hero_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'hero_image_alt' => ['nullable', 'string', 'max:255'],
            'remove_hero_image' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'is_indexable' => ['nullable', 'boolean'],
        ], [
            'hero_image.uploaded' => 'Foto hero gagal diunggah karena melebihi batas ukuran server ('.ini_get('upload_max_filesize').'). Pilih ulang agar dikompresi otomatis atau gunakan file lebih kecil.',
            'hero_image.mimes' => 'Format foto hero harus JPG, PNG, atau WebP.',
            'hero_image.max' => 'Ukuran foto hero maksimal 10 MB.',
        ]);

        $oldPath = $area->hero_image_path;
        $uploadedPath = null;

        if ($request->hasFile('hero_image')) {
            try {
                $stored = $media->storeImage($request->file('hero_image'), 'areas');
                $uploadedPath = $stored['path'];
            } catch (InvalidArgumentException $exception) {
                return back()->withInput()->withErrors(['hero_image' => $exception->getMessage()]);
            }
        }

        $challenges = collect(preg_split('/\r\n|\r|\n/', (string) ($data['local_challenges_text'] ?? '')) ?: [])
            ->map(static fn (string $line): string => trim($line))
            ->filter()
            ->values()
            ->all();

        $faqs = [];
        $questions = $request->input('faq_questions', []);
        $answers = $request->input('faq_answers', []);
        if (is_array($questions) && is_array($answers)) {
            foreach ($questions as $index => $question) {
                $q = trim((string) $question);
                $a = trim((string) ($answers[$index] ?? ''));
                if ($q !== '' && $a !== '') {
                    $faqs[] = ['question' => $q, 'answer' => $a];
                }
            }
        }

        $removeHero = $request->boolean('remove_hero_image');

        try {
            DB::transaction(function () use ($area, $data, $request, $challenges, $faqs, $uploadedPath, $oldPath, $removeHero, $media): void {
                $finalPath = $uploadedPath ?? ($removeHero ? null : $oldPath);

                $area->update([
                    'zone' => (int) $data['zone'],
                    'eta_label' => ($data['eta_label'] ?? null) ?: null,
                    'summary' => ($data['summary'] ?? null) ?: null,
                    'intro' => ($data['intro'] ?? null) ?: null,
                    'local_profile' => ($data['local_profile'] ?? null) ?: null,
                    'local_challenges' => $challenges !== [] ? $challenges : null,
                    'faqs' => $faqs !== [] ? $faqs : null,
                    'meta_title' => ($data['meta_title'] ?? null) ?: null,
                    'meta_description' => ($data['meta_description'] ?? null) ?: null,
                    'focus_keyword' => ($data['focus_keyword'] ?? null) ?: null,
                    'hero_image_path' => $finalPath,
                    'hero_image_alt' => ($data['hero_image_alt'] ?? null) ?: null,
                    'is_active' => $request->boolean('is_active'),
                    'is_indexable' => $request->boolean('is_indexable'),
                ]);

                if ($oldPath !== null && ($uploadedPath !== null || $removeHero) && $oldPath !== $finalPath) {
                    $media->deleteAfterCommit($oldPath);
                }
            });
        } catch (Throwable $exception) {
            if ($uploadedPath !== null) {
                Storage::disk('public')->delete($uploadedPath);
            }
            throw $exception;
        }

        $seoCache->clearAll();

        if ($area->is_indexable) {
            $seoCache->pingIfLive([$area->publicUrl()]);
        }

        return redirect()
            ->route('admin.areas.edit', $area)
            ->with('status', 'Data wilayah '.$area->displayName().' dan pengaturan hero/SEO berhasil disimpan.');
    }

    public function toggleIndexable(CoverageArea $area, SeoCacheManager $seoCache): RedirectResponse
    {
        $area->update([
            'is_indexable' => ! $area->is_indexable,
        ]);

        $seoCache->clearAll();

        if ($area->is_indexable) {
            $seoCache->pingIfLive([$area->publicUrl()]);
        }

        $label = $area->is_indexable ? 'diaktifkan sebagai indexable (masuk sitemap)' : 'diatur noindex, follow';

        return back()->with('status', $area->displayName().' berhasil '.$label.'.');
    }
}
