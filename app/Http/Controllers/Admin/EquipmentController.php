<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Support\MediaOptimizer;
use App\Support\SeoCacheManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use InvalidArgumentException;
use Throwable;

class EquipmentController extends Controller
{
    public function index(): View
    {
        return view('admin.equipments.index', [
            'equipments' => Equipment::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request, MediaOptimizer $media, SeoCacheManager $seoCache): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'category' => ['required', 'string', 'max:100'],
            'short_description' => ['required', 'string', 'max:600'],
            'specs_text' => ['nullable', 'string', 'max:1500'],
            'image_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'image_file.uploaded' => 'Foto gagal diunggah karena melebihi batas ukuran server ('.ini_get('upload_max_filesize').'). Pilih ulang agar dikompresi otomatis atau gunakan file lebih kecil.',
            'image_file.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'image_file.max' => 'Ukuran foto maksimal 10 MB.',
        ]);

        $uploadedPath = null;
        if ($request->hasFile('image_file')) {
            try {
                $stored = $media->storeImage($request->file('image_file'), 'equipments');
                $uploadedPath = $stored['path'];
            } catch (InvalidArgumentException $exception) {
                return back()->withInput()->withErrors(['image_file' => $exception->getMessage()]);
            }
        }

        $specs = collect(preg_split('/\r\n|\r|\n/', (string) ($data['specs_text'] ?? '')) ?: [])
            ->map(static fn (string $line): string => trim($line))
            ->filter()
            ->values()
            ->all();

        $baseSlug = Str::slug($data['name']) ?: 'peralatan';
        $slug = $baseSlug;
        $counter = 2;
        while (Equipment::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        try {
            Equipment::create([
                'slug' => $slug,
                'name' => $data['name'],
                'category' => $data['category'],
                'short_description' => $data['short_description'],
                'specs' => $specs !== [] ? $specs : null,
                'image_path' => $uploadedPath,
                'image_alt' => ($data['image_alt'] ?? null) ?: null,
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => $request->boolean('is_active', true),
            ]);
        } catch (Throwable $exception) {
            if ($uploadedPath !== null) {
                Storage::disk('public')->delete($uploadedPath);
            }
            throw $exception;
        }

        $seoCache->clearAll();

        return redirect()->route('admin.equipments.index')->with('status', 'Peralatan berhasil ditambahkan.');
    }

    public function edit(Equipment $equipment): View
    {
        return view('admin.equipments.edit', [
            'equipment' => $equipment,
        ]);
    }

    public function update(
        Request $request,
        Equipment $equipment,
        MediaOptimizer $media,
        SeoCacheManager $seoCache,
    ): RedirectResponse {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'category' => ['required', 'string', 'max:100'],
            'short_description' => ['required', 'string', 'max:600'],
            'specs_text' => ['nullable', 'string', 'max:1500'],
            'image_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'remove_image' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'image_file.uploaded' => 'Foto gagal diunggah karena melebihi batas ukuran server ('.ini_get('upload_max_filesize').'). Pilih ulang agar dikompresi otomatis atau gunakan file lebih kecil.',
            'image_file.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'image_file.max' => 'Ukuran foto maksimal 10 MB.',
        ]);

        $oldPath = $equipment->image_path;
        $uploadedPath = null;

        if ($request->hasFile('image_file')) {
            try {
                $stored = $media->storeImage($request->file('image_file'), 'equipments');
                $uploadedPath = $stored['path'];
            } catch (InvalidArgumentException $exception) {
                return back()->withInput()->withErrors(['image_file' => $exception->getMessage()]);
            }
        }

        $specs = collect(preg_split('/\r\n|\r|\n/', (string) ($data['specs_text'] ?? '')) ?: [])
            ->map(static fn (string $line): string => trim($line))
            ->filter()
            ->values()
            ->all();

        $removeImage = $request->boolean('remove_image');

        try {
            DB::transaction(function () use ($equipment, $data, $request, $specs, $uploadedPath, $oldPath, $removeImage, $media): void {
                $finalPath = $uploadedPath ?? ($removeImage ? null : $oldPath);

                $equipment->update([
                    'name' => $data['name'],
                    'category' => $data['category'],
                    'short_description' => $data['short_description'],
                    'specs' => $specs !== [] ? $specs : null,
                    'image_path' => $finalPath,
                    'image_alt' => ($data['image_alt'] ?? null) ?: null,
                    'sort_order' => (int) ($data['sort_order'] ?? 0),
                    'is_active' => $request->boolean('is_active'),
                ]);

                if ($oldPath !== null && ($uploadedPath !== null || $removeImage) && $oldPath !== $finalPath) {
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

        return redirect()->route('admin.equipments.index')->with('status', 'Data peralatan diperbarui.');
    }

    public function destroy(Equipment $equipment, MediaOptimizer $media, SeoCacheManager $seoCache): RedirectResponse
    {
        $path = $equipment->image_path;

        DB::transaction(function () use ($equipment, $path, $media): void {
            $equipment->delete();
            $media->deleteAfterCommit($path);
        });

        $seoCache->clearAll();

        return redirect()->route('admin.equipments.index')->with('status', 'Peralatan dihapus.');
    }
}
