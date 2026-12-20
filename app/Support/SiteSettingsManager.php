<?php

namespace App\Support;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

class SiteSettingsManager
{
    public const CACHE_KEY = 'siger:site_settings';

    /**
     * @return array<string, string>
     */
    public function all(): array
    {
        try {
            /** @var array<string, string> $values */
            $values = Cache::remember(self::CACHE_KEY, 600, static function (): array {
                if (! Schema::hasTable('site_settings')) {
                    return [];
                }

                return SiteSetting::query()
                    ->pluck('value', 'key')
                    ->map(static fn ($value): string => trim((string) $value))
                    ->filter(static fn (string $value): bool => $value !== '')
                    ->all();
            });

            return $values;
        } catch (Throwable) {
            return [];
        }
    }

    public function get(string $key, ?string $default = null): ?string
    {
        $all = $this->all();

        return $all[$key] ?? $default;
    }

    /**
     * Merge persisted settings into runtime config('siger.*') so every view, controller,
     * WhatsApp link, JSON-LD schema, and LLMs endpoint stays consistent.
     */
    public function applyToConfig(): void
    {
        $settings = $this->all();

        if ($settings === []) {
            return;
        }

        $overrides = [];

        if (isset($settings['brand_name'])) {
            $overrides['siger.brand.name'] = $settings['brand_name'];
            $overrides['siger.brand.display_name'] = $settings['brand_name'].' | Jasa Pelancaran Pipa & Saluran Mampet Lampung';
        }

        if (isset($settings['brand_tagline'])) {
            $overrides['siger.brand.tagline'] = $settings['brand_tagline'];
        }

        if (isset($settings['brand_hours'])) {
            $overrides['siger.brand.hours'] = $settings['brand_hours'];
        }

        if (isset($settings['brand_logo_path'])) {
            $overrides['siger.brand.logo_path'] = $settings['brand_logo_path'];
        }

        if (isset($settings['hero_bg_path'])) {
            $overrides['siger.brand.hero_bg_path'] = $settings['hero_bg_path'];
        }

        if (isset($settings['phone_display'])) {
            $overrides['siger.contact.phone_display'] = $settings['phone_display'];
        }

        if (isset($settings['whatsapp_number'])) {
            $digits = preg_replace('/[^0-9]/', '', $settings['whatsapp_number']) ?? '';
            if (str_starts_with($digits, '0')) {
                $digits = '62'.substr($digits, 1);
            }
            if ($digits !== '') {
                $overrides['siger.contact.whatsapp_number'] = $digits;
                $overrides['siger.contact.tel_href'] = 'tel:+'.$digits;
                $overrides['siger.contact.whatsapp_url'] = 'https://wa.me/'.$digits;
            }
        }

        if (isset($settings['address'])) {
            $overrides['siger.contact.address'] = $settings['address'];
        }

        if (isset($settings['maps_url'])) {
            $overrides['siger.contact.maps_url'] = $settings['maps_url'];
        }

        if (isset($settings['maps_caption'])) {
            $overrides['siger.contact.maps_caption'] = $settings['maps_caption'];
        }

        foreach (['instagram', 'tiktok', 'facebook'] as $network) {
            if (isset($settings['social_'.$network])) {
                $overrides['siger.social.'.$network] = $settings['social_'.$network];
            }
        }

        if ($overrides !== []) {
            config($overrides);
        }
    }

    /**
     * @param  array<string, string|null>  $pairs
     */
    public function putMany(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            $clean = trim((string) ($value ?? ''));

            if ($clean === '') {
                SiteSetting::query()->where('key', $key)->delete();
            } else {
                SiteSetting::query()->updateOrCreate(
                    ['key' => $key],
                    ['value' => $clean],
                );
            }
        }

        Cache::forget(self::CACHE_KEY);
        $this->applyToConfig();
    }

    public function logoUrl(): ?string
    {
        $path = trim((string) config('siger.brand.logo_path', ''));

        if ($path === '') {
            return null;
        }

        return asset('storage/'.ltrim($path, '/'));
    }

    public function heroBgUrl(): ?string
    {
        $custom = trim((string) config('siger.brand.hero_bg_path', ''));

        if ($custom !== '') {
            return asset('storage/'.ltrim($custom, '/'));
        }

        if (file_exists(public_path('images/brand/hero-bg.webp'))) {
            return asset('images/brand/hero-bg.webp');
        }

        return null;
    }

    /**
     * @return array<string, array{label: string, url: string}>
     */
    public function socialLinks(): array
    {
        $labels = [
            'instagram' => 'Instagram',
            'tiktok' => 'TikTok',
            'facebook' => 'Facebook',
        ];

        $links = [];
        foreach ($labels as $key => $label) {
            $url = trim((string) config("siger.social.{$key}", ''));
            if ($url !== '' && str_starts_with($url, 'http')) {
                $links[$key] = ['label' => $label, 'url' => $url];
            }
        }

        return $links;
    }
}
