<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class SeoCacheManager
{
    /**
     * @var array<int, string>
     */
    public const CACHE_KEYS = [
        'siger:sitemap_xml',
        'siger:llms_txt',
        'siger:llms_full_txt',
        'siger:ai_catalog_json',
        'siger:areas_index_json',
        'siger:catalog_services',
        'siger:catalog_equipments',
        'siger:catalog_cities',
        'siger:catalog_finder_payload',
        'siger:site_settings',
    ];

    public function clearAll(): void
    {
        foreach (self::CACHE_KEYS as $key) {
            Cache::forget($key);
        }
    }

    /**
     * Auto-submit URLs to IndexNow only when live indexing, key, and public domain are configured.
     *
     * @param  array<int, string>  $urls
     */
    public function pingIfLive(array $urls): void
    {
        if (! config('siger.indexing_enabled')) {
            return;
        }

        $key = trim((string) config('siger.indexnow_key', ''));
        $host = parse_url((string) config('app.url'), PHP_URL_HOST);

        if ($key === '' || strlen($key) < 8 || ! is_string($host) || $host === '' || in_array($host, ['localhost', '127.0.0.1'], true)) {
            return;
        }

        $this->pingIndexNow($urls);
    }

    /**
     * Submit indexable URLs to IndexNow (Bing & ChatGPT Search) only when indexing is enabled.
     *
     * @param  array<int, string>  $urls
     * @return array{ok: bool, message: string}
     */
    public function pingIndexNow(array $urls): array
    {
        if (! config('siger.indexing_enabled')) {
            return [
                'ok' => false,
                'message' => 'IndexNow dilewati karena SIGER_INDEXING_ENABLED masih false (mode pre-launch).',
            ];
        }

        $key = trim((string) config('siger.indexnow_key', ''));

        if ($key === '' || strlen($key) < 8) {
            return [
                'ok' => false,
                'message' => 'SIGER_INDEXNOW_KEY belum diisi di .env (minimal 8 karakter alfanumerik).',
            ];
        }

        $host = parse_url((string) config('app.url'), PHP_URL_HOST);

        if (! is_string($host) || $host === '' || in_array($host, ['localhost', '127.0.0.1'], true)) {
            return [
                'ok' => false,
                'message' => 'APP_URL masih host lokal; ping IndexNow hanya berjalan untuk domain publik.',
            ];
        }

        $cleanUrls = array_values(array_unique(array_filter($urls)));

        if ($cleanUrls === []) {
            return [
                'ok' => false,
                'message' => 'Tidak ada URL indexable yang siap dikirim ke IndexNow.',
            ];
        }

        try {
            $response = Http::timeout(8)->post('https://api.indexnow.org/indexnow', [
                'host' => $host,
                'key' => $key,
                'keyLocation' => rtrim((string) config('app.url'), '/').'/'.$key.'.txt',
                'urlList' => array_slice($cleanUrls, 0, 100),
            ]);

            if ($response->successful()) {
                return [
                    'ok' => true,
                    'message' => 'IndexNow menerima '.count(array_slice($cleanUrls, 0, 100)).' URL (HTTP '.$response->status().').',
                ];
            }

            return [
                'ok' => false,
                'message' => 'IndexNow merespons HTTP '.$response->status().'.',
            ];
        } catch (\Throwable $exception) {
            return [
                'ok' => false,
                'message' => 'Gagal menghubungi IndexNow: '.$exception->getMessage(),
            ];
        }
    }
}
