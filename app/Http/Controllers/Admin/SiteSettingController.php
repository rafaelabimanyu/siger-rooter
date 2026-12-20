<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\MediaOptimizer;
use App\Support\SeoCacheManager;
use App\Support\SiteSettingsManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use InvalidArgumentException;
use Throwable;

class SiteSettingController extends Controller
{
    public function edit(SiteSettingsManager $settings): View
    {
        return view('admin.settings.edit', [
            'values' => [
                'brand_name' => (string) config('siger.brand.name'),
                'brand_tagline' => (string) config('siger.brand.tagline'),
                'brand_hours' => (string) config('siger.brand.hours'),
                'phone_display' => (string) config('siger.contact.phone_display'),
                'whatsapp_number' => (string) config('siger.contact.whatsapp_number'),
                'address' => (string) config('siger.contact.address'),
                'maps_url' => (string) config('siger.contact.maps_url'),
                'maps_caption' => (string) config('siger.contact.maps_caption'),
                'social_instagram' => (string) config('siger.social.instagram', ''),
                'social_tiktok' => (string) config('siger.social.tiktok', ''),
                'social_facebook' => (string) config('siger.social.facebook', ''),
            ],
            'logoUrl' => $settings->logoUrl(),
            'hasCustomLogo' => trim((string) config('siger.brand.logo_path', '')) !== '',
            'heroBgUrl' => $settings->heroBgUrl(),
            'hasCustomHeroBg' => trim((string) config('siger.brand.hero_bg_path', '')) !== '',
        ]);
    }

    public function update(
        Request $request,
        SiteSettingsManager $settings,
        MediaOptimizer $media,
        SeoCacheManager $seoCache,
    ): RedirectResponse {
        $data = $request->validate([
            'brand_name' => ['required', 'string', 'max:80'],
            'brand_tagline' => ['required', 'string', 'max:140'],
            'brand_hours' => ['required', 'string', 'max:100'],
            'phone_display' => ['required', 'string', 'max:40'],
            'whatsapp_number' => ['required', 'string', 'max:25'],
            'address' => ['required', 'string', 'max:255'],
            'maps_url' => ['required', 'url', 'max:300'],
            'maps_caption' => ['nullable', 'string', 'max:120'],
            'social_instagram' => ['nullable', 'url', 'max:255'],
            'social_tiktok' => ['nullable', 'url', 'max:255'],
            'social_facebook' => ['nullable', 'url', 'max:255'],
            'brand_logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'remove_brand_logo' => ['nullable', 'boolean'],
            'hero_bg_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'remove_hero_bg_image' => ['nullable', 'boolean'],
        ], [
            'brand_logo.uploaded' => 'Logo gagal diunggah karena melebihi batas ukuran server ('.ini_get('upload_max_filesize').').',
            'brand_logo.mimes' => 'Format logo harus JPG, PNG, atau WebP.',
            'hero_bg_image.uploaded' => 'Background hero gagal diunggah karena melebihi batas ukuran server ('.ini_get('upload_max_filesize').').',
            'hero_bg_image.mimes' => 'Format background hero harus JPG, PNG, atau WebP.',
        ]);

        $oldLogoPath = trim((string) config('siger.brand.logo_path', ''));
        $oldHeroPath = trim((string) config('siger.brand.hero_bg_path', ''));
        $newLogoPath = null;
        $newHeroPath = null;

        if ($request->hasFile('brand_logo')) {
            try {
                $newLogoPath = $media->storeImage($request->file('brand_logo'), 'brand')['path'];
            } catch (InvalidArgumentException $exception) {
                return back()->withInput()->withErrors(['brand_logo' => $exception->getMessage()]);
            }
        }

        if ($request->hasFile('hero_bg_image')) {
            try {
                $newHeroPath = $media->storeImage($request->file('hero_bg_image'), 'brand')['path'];
            } catch (InvalidArgumentException $exception) {
                if ($newLogoPath !== null) {
                    Storage::disk('public')->delete($newLogoPath);
                }

                return back()->withInput()->withErrors(['hero_bg_image' => $exception->getMessage()]);
            }
        }

        $removeLogo = $request->boolean('remove_brand_logo');
        $removeHero = $request->boolean('remove_hero_bg_image');

        $finalLogoPath = $newLogoPath ?? ($removeLogo ? '' : $oldLogoPath);
        $finalHeroPath = $newHeroPath ?? ($removeHero ? '' : $oldHeroPath);

        try {
            $settings->putMany([
                'brand_name' => $data['brand_name'],
                'brand_tagline' => $data['brand_tagline'],
                'brand_hours' => $data['brand_hours'],
                'phone_display' => $data['phone_display'],
                'whatsapp_number' => $data['whatsapp_number'],
                'address' => $data['address'],
                'maps_url' => $data['maps_url'],
                'maps_caption' => $data['maps_caption'] ?? '',
                'social_instagram' => $data['social_instagram'] ?? '',
                'social_tiktok' => $data['social_tiktok'] ?? '',
                'social_facebook' => $data['social_facebook'] ?? '',
                'brand_logo_path' => $finalLogoPath,
                'hero_bg_path' => $finalHeroPath,
            ]);
        } catch (Throwable $exception) {
            if ($newLogoPath !== null) {
                Storage::disk('public')->delete($newLogoPath);
            }
            if ($newHeroPath !== null) {
                Storage::disk('public')->delete($newHeroPath);
            }
            throw $exception;
        }

        if ($oldLogoPath !== '' && $oldLogoPath !== $finalLogoPath) {
            Storage::disk('public')->delete($oldLogoPath);
        }

        if ($oldHeroPath !== '' && $oldHeroPath !== $finalHeroPath) {
            Storage::disk('public')->delete($oldHeroPath);
        }

        $seoCache->clearAll();

        return redirect()
            ->route('admin.settings.edit')
            ->with('status', 'Pengaturan situs, branding, dan media sosial berhasil diperbarui.');
    }
}
