<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CoverageArea;
use App\Models\Documentation;
use App\Models\Equipment;
use App\Models\Lead;
use App\Models\Review;
use App\Models\Service;
use App\Models\WhatsappClick;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $todayStart = now()->startOfDay();
        $last7Days = now()->subDays(7);
        $last30Days = now()->subDays(30);

        $indexingEnabled = (bool) config('siger.indexing_enabled');
        $indexNowConfigured = trim((string) config('siger.indexnow_key', '')) !== '';
        $analyticsConfigured = filled(config('siger.analytics.ga4_id')) || filled(config('siger.analytics.gtm_id'));
        $leadNotifyEmail = trim((string) config('siger.contact.lead_notify_email', ''));
        $mailMailer = (string) config('mail.default', 'log');
        $appUrl = (string) config('app.url', '');
        $isHttpsPublicUrl = str_starts_with($appUrl, 'https://') && ! str_contains($appUrl, 'localhost') && ! str_contains($appUrl, '127.0.0.1');

        $seoStats = [
            'cities' => CoverageArea::query()->cities()->count(),
            'districts' => CoverageArea::query()->districts()->count(),
            'indexable_areas' => CoverageArea::query()->indexable()->count(),
            'areas_with_hero' => CoverageArea::query()->whereNotNull('hero_image_path')->count(),
            'areas_without_hero' => CoverageArea::query()->whereNull('hero_image_path')->count(),
            'services_with_photo' => Service::query()->whereNotNull('image_path')->count(),
            'services_total' => Service::query()->count(),
            'equipments_total' => Equipment::query()->active()->count(),
        ];

        $contentStats = [
            'articles_published' => Article::published()->count(),
            'articles_draft' => Article::query()->where('is_published', false)->count(),
            'docs_published' => Documentation::publiclyVisible()->count(),
            'docs_internal' => Documentation::query()->where(fn ($q) => $q->where('is_published', false)->orWhere('has_customer_consent', false))->count(),
            'reviews_published' => Review::query()->published()->count(),
            'reviews_avg' => Review::query()->published()->avg('rating'),
        ];

        $waStats = [
            'last_7_days' => WhatsappClick::query()->where('clicked_at', '>=', $last7Days)->count(),
            'last_30_days' => WhatsappClick::query()->where('clicked_at', '>=', $last30Days)->count(),
            'total' => WhatsappClick::query()->count(),
            'top_pages' => WhatsappClick::query()
                ->select('page_path', DB::raw('COUNT(*) as clicks'))
                ->where('clicked_at', '>=', $last30Days)
                ->groupBy('page_path')
                ->orderByDesc('clicks')
                ->limit(5)
                ->get(),
            'top_services' => WhatsappClick::query()
                ->select('service_slug', DB::raw('COUNT(*) as clicks'))
                ->whereNotNull('service_slug')
                ->where('clicked_at', '>=', $last30Days)
                ->groupBy('service_slug')
                ->orderByDesc('clicks')
                ->limit(5)
                ->get(),
        ];

        $readinessChecklist = [
            [
                'label' => 'Domain HTTPS Produksi (APP_URL)',
                'ready' => $isHttpsPublicUrl,
                'detail' => $isHttpsPublicUrl ? $appUrl : 'Saat ini masih '.($appUrl ?: 'kosong'),
            ],
            [
                'label' => 'Mode Debug Nonaktif (APP_DEBUG=false)',
                'ready' => ! (bool) config('app.debug'),
                'detail' => config('app.debug') ? 'Masih aktif (true) - matikan saat deploy' : 'Aman (false)',
            ],
            [
                'label' => 'Indexing Publik Aktif (SIGER_INDEXING_ENABLED)',
                'ready' => $indexingEnabled,
                'detail' => $indexingEnabled ? 'Aktif (index, follow)' : 'Pre-launch (noindex, nofollow)',
            ],
            [
                'label' => 'Analitik GA4 / GTM',
                'ready' => $analyticsConfigured,
                'detail' => $analyticsConfigured ? 'Terpasang di .env' : 'SIGER_GA4_ID / SIGER_GTM_ID belum diisi',
            ],
            [
                'label' => 'IndexNow Key (Bing & ChatGPT Search)',
                'ready' => $indexNowConfigured,
                'detail' => $indexNowConfigured ? 'Key siap ping otomatis' : 'SIGER_INDEXNOW_KEY belum diisi',
            ],
            [
                'label' => 'Notifikasi Email Lead Masuk',
                'ready' => $leadNotifyEmail !== '' && ! in_array($mailMailer, ['log', 'array'], true),
                'detail' => $leadNotifyEmail !== ''
                    ? "{$leadNotifyEmail} (mailer: {$mailMailer})"
                    : 'Isi SIGER_LEAD_NOTIFY_EMAIL & SMTP di .env',
            ],
            [
                'label' => 'Foto Layanan & Hero Wilayah',
                'ready' => $seoStats['services_with_photo'] > 0 && $seoStats['areas_with_hero'] > 0,
                'detail' => "{$seoStats['services_with_photo']}/{$seoStats['services_total']} layanan · {$seoStats['areas_with_hero']} area",
            ],
            [
                'label' => 'Bukti Nyata (Dokumentasi / Ulasan)',
                'ready' => $contentStats['docs_published'] > 0 || $contentStats['reviews_published'] > 0,
                'detail' => "{$contentStats['docs_published']} foto berizin · {$contentStats['reviews_published']} ulasan",
            ],
        ];

        $readinessReadyCount = collect($readinessChecklist)->where('ready', true)->count();

        return view('admin.dashboard', [
            'indexingEnabled' => $indexingEnabled,
            'indexNowConfigured' => $indexNowConfigured,
            'leadStats' => [
                'today' => Lead::query()->where('received_at', '>=', $todayStart)->count(),
                'waiting' => Lead::query()->where('status', 'menunggu_estimasi')->count(),
                'scheduled' => Lead::query()->where('status', 'terjadwal')->count(),
                'total' => Lead::query()->count(),
            ],
            'seoStats' => $seoStats,
            'contentStats' => $contentStats,
            'waStats' => $waStats,
            'readinessChecklist' => $readinessChecklist,
            'readinessReadyCount' => $readinessReadyCount,
            'recentLeads' => Lead::query()->orderByDesc('received_at')->orderByDesc('id')->limit(5)->get(),
        ]);
    }
}
