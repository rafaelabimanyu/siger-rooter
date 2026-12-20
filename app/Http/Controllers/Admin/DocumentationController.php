<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDocumentationRequest;
use App\Http\Requests\Admin\UpdateDocumentationRequest;
use App\Models\Documentation;
use App\Support\CoverageAreaCatalog;
use App\Support\MediaOptimizer;
use App\Support\SeoCacheManager;
use App\Support\ServiceCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use InvalidArgumentException;
use Throwable;

class DocumentationController extends Controller
{
    public function index(ServiceCatalog $serviceCatalog, CoverageAreaCatalog $areaCatalog): View
    {
        $documentations = Documentation::query()
            ->orderByDesc('id')
            ->paginate(12);

        return view('admin.documentations.index', [
            'documentations' => $documentations,
            'services' => $serviceCatalog->services(),
            'cities' => $areaCatalog->cities(),
        ]);
    }

    public function store(StoreDocumentationRequest $request, MediaOptimizer $media, SeoCacheManager $seoCache): RedirectResponse
    {
        $data = $request->validated();

        try {
            $stored = $media->storeImage($request->file('media'), 'documentations');
        } catch (InvalidArgumentException $exception) {
            return back()->withInput()->withErrors(['media' => $exception->getMessage()]);
        }

        $hasConsent = $request->boolean('has_customer_consent');
        $shouldPublish = $data['publish_action'] === 'publish' && $hasConsent;

        try {
            DB::transaction(function () use ($data, $stored, $request, $hasConsent, $shouldPublish): void {
                Documentation::create([
                    'title' => $data['title'],
                    'service_slug' => $data['service_slug'],
                    'area_slug' => $data['area_slug'],
                    'district_label' => $data['district_label'],
                    'media_type' => 'photo',
                    'media_path' => $stored['path'],
                    'media_width' => $stored['width'],
                    'media_height' => $stored['height'],
                    'caption' => $data['caption'],
                    'has_customer_consent' => $hasConsent,
                    'is_ai_illustration' => $request->boolean('is_ai_illustration'),
                    'worked_at' => ($data['worked_at'] ?? null) ?: null,
                    'is_published' => $shouldPublish,
                ]);
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($stored['path']);
            throw $exception;
        }

        $seoCache->clearAll();

        return redirect()
            ->route('admin.documentations.index')
            ->with('status', $shouldPublish
                ? 'Dokumentasi berizin disimpan dan diterbitkan ke galeri publik.'
                : 'Dokumentasi disimpan sebagai Arsip Internal (belum tayang ke publik).');
    }

    public function edit(
        Documentation $documentation,
        ServiceCatalog $serviceCatalog,
        CoverageAreaCatalog $areaCatalog,
    ): View {
        return view('admin.documentations.edit', [
            'documentation' => $documentation,
            'services' => $serviceCatalog->services(),
            'cities' => $areaCatalog->cities(),
        ]);
    }

    public function update(
        UpdateDocumentationRequest $request,
        Documentation $documentation,
        MediaOptimizer $media,
        SeoCacheManager $seoCache,
    ): RedirectResponse {
        $data = $request->validated();
        $oldPath = $documentation->media_path;
        $stored = null;

        if ($request->hasFile('media')) {
            try {
                $stored = $media->storeImage($request->file('media'), 'documentations');
            } catch (InvalidArgumentException $exception) {
                return back()->withInput()->withErrors(['media' => $exception->getMessage()]);
            }
        }

        $hasConsent = $request->boolean('has_customer_consent');
        $shouldPublish = $data['publish_action'] === 'publish' && $hasConsent;

        try {
            DB::transaction(function () use ($documentation, $data, $stored, $oldPath, $request, $hasConsent, $shouldPublish, $media): void {
                $payload = [
                    'title' => $data['title'],
                    'service_slug' => $data['service_slug'],
                    'area_slug' => $data['area_slug'],
                    'district_label' => $data['district_label'],
                    'caption' => $data['caption'],
                    'has_customer_consent' => $hasConsent,
                    'is_ai_illustration' => $request->boolean('is_ai_illustration'),
                    'worked_at' => ($data['worked_at'] ?? null) ?: null,
                    'is_published' => $shouldPublish,
                ];

                if ($stored !== null) {
                    $payload['media_path'] = $stored['path'];
                    $payload['media_width'] = $stored['width'];
                    $payload['media_height'] = $stored['height'];
                }

                $documentation->update($payload);

                if ($stored !== null && $oldPath !== '' && $oldPath !== $stored['path']) {
                    $media->deleteAfterCommit($oldPath);
                }
            });
        } catch (Throwable $exception) {
            if ($stored !== null) {
                Storage::disk('public')->delete($stored['path']);
            }
            throw $exception;
        }

        $seoCache->clearAll();

        return redirect()
            ->route('admin.documentations.index')
            ->with('status', $shouldPublish
                ? 'Dokumentasi diperbarui dan diterbitkan ke galeri publik.'
                : 'Perubahan dokumentasi disimpan sebagai Arsip Internal.');
    }

    public function publish(Documentation $documentation, SeoCacheManager $seoCache): RedirectResponse
    {
        if (! $documentation->has_customer_consent) {
            return back()->with('error', 'Tidak dapat menerbitkan dokumentasi sebelum pelanggan memberi persetujuan.');
        }

        $documentation->update(['is_published' => true]);
        $seoCache->clearAll();

        return back()->with('status', 'Dokumentasi berizin diterbitkan ke halaman publik.');
    }

    public function revoke(Documentation $documentation, SeoCacheManager $seoCache): RedirectResponse
    {
        $documentation->update([
            'has_customer_consent' => false,
            'is_published' => false,
        ]);
        $seoCache->clearAll();

        return back()->with('status', 'Izin dokumentasi dicabut. Foto langsung ditarik dari halaman publik.');
    }

    public function destroy(Documentation $documentation, MediaOptimizer $media, SeoCacheManager $seoCache): RedirectResponse
    {
        $path = $documentation->media_path;

        DB::transaction(function () use ($documentation, $path, $media): void {
            $documentation->delete();
            $media->deleteAfterCommit($path);
        });

        $seoCache->clearAll();

        return back()->with('status', 'Rekaman dokumentasi dan berkas foto berhasil dihapus.');
    }
}
