<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Support\MediaOptimizer;
use App\Support\SeoCacheManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use InvalidArgumentException;
use Throwable;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::query()->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.services.index', [
            'services' => $services,
        ]);
    }

    public function edit(Service $service): View
    {
        return view('admin.services.edit', [
            'service' => $service,
        ]);
    }

    public function update(
        Request $request,
        Service $service,
        MediaOptimizer $media,
        SeoCacheManager $seoCache,
    ): RedirectResponse {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'short_name' => ['required', 'string', 'max:100'],
            'summary' => ['required', 'string', 'max:600'],
            'ideal_for' => ['required', 'string', 'max:255'],
            'process_summary' => ['required', 'string', 'max:800'],
            'symptoms_text' => ['required', 'string', 'max:2000'],
            'image_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'remove_image' => ['nullable', 'boolean'],
            'is_ai_illustration' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'image_file.uploaded' => 'Foto gagal diunggah karena melebihi batas ukuran server ('.ini_get('upload_max_filesize').'). Pilih ulang agar dikompresi otomatis atau gunakan file lebih kecil.',
            'image_file.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'image_file.max' => 'Ukuran foto maksimal 10 MB.',
        ]);

        $oldPath = $service->image_path;
        $uploadedPath = null;

        if ($request->hasFile('image_file')) {
            try {
                $stored = $media->storeImage($request->file('image_file'), 'services');
                $uploadedPath = $stored['path'];
            } catch (InvalidArgumentException $exception) {
                return back()->withInput()->withErrors(['image_file' => $exception->getMessage()]);
            }
        }

        $symptoms = collect(preg_split('/\r\n|\r|\n/', (string) $data['symptoms_text']) ?: [])
            ->map(static fn (string $line): string => trim($line))
            ->filter()
            ->values()
            ->all();

        $removeImage = $request->boolean('remove_image');

        try {
            DB::transaction(function () use ($service, $data, $request, $symptoms, $uploadedPath, $oldPath, $removeImage, $media): void {
                $finalPath = $uploadedPath ?? ($removeImage ? null : $oldPath);

                $service->update([
                    'name' => $data['name'],
                    'short_name' => $data['short_name'],
                    'summary' => $data['summary'],
                    'ideal_for' => $data['ideal_for'],
                    'process_summary' => $data['process_summary'],
                    'symptoms' => $symptoms,
                    'image_path' => $finalPath,
                    'image_alt' => ($data['image_alt'] ?? null) ?: null,
                    'is_ai_illustration' => $request->boolean('is_ai_illustration'),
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

        return redirect()
            ->route('admin.services.index')
            ->with('status', 'Layanan '.$service->name.' dan fotonya berhasil diperbarui.');
    }
}
