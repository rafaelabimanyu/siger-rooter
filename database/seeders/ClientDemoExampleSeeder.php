<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\CoverageArea;
use App\Models\Documentation;
use App\Models\Equipment;
use App\Models\Lead;
use App\Models\Review;
use App\Models\Service;
use App\Support\SeoCacheManager;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Example seeder for local development and client staging previews.
 *
 * Automatically invoked by DatabaseSeeder when APP_ENV is `local` or `staging`,
 * and skipped in `production` so live deploys start clean (zero placeholder reviews).
 * Can also be run directly via:
 *   php artisan db:seed --class=ClientDemoExampleSeeder
 */
class ClientDemoExampleSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            LampungCoverageSeeder::class,
            ServiceAndEquipmentSeeder::class,
            ArticleTaxonomySeeder::class,
            PillarArticleSeeder::class,
        ]);

        $this->seedServicePhotos();
        $this->seedEquipmentPhotos();
        $this->seedAreaHeroPhotos();
        $this->seedArticleCovers();
        $this->seedExampleDocumentations();
        $this->seedExampleLeads();
        $this->seedExampleReviews();

        app(SeoCacheManager::class)->clearAll();
    }

    private function copyDemoAsset(string $sourceRelPath, string $targetDiskPath): ?string
    {
        $sourceAbs = database_path('seeders/demo-assets/'.ltrim($sourceRelPath, '/'));

        if (! is_file($sourceAbs)) {
            return null;
        }

        $bytes = file_get_contents($sourceAbs);

        if ($bytes === false) {
            return null;
        }

        Storage::disk('public')->put($targetDiskPath, $bytes);

        return $targetDiskPath;
    }

    private function seedServicePhotos(): void
    {
        $map = [
            'jasa-saluran-mampet' => [
                'src' => 'services/saluran-umum.webp',
                'alt' => 'Ilustrasi saluran pembuangan rumah bersih setelah pelancaran pipa mekanis',
            ],
            'jasa-wc-mampet' => [
                'src' => 'services/wc-mampet.webp',
                'alt' => 'Ilustrasi kamar mandi dan kloset bersih tanpa bongkar keramik',
            ],
            'jasa-kitchen-sink-mampet' => [
                'src' => 'services/kitchen-sink.webp',
                'alt' => 'Ilustrasi bak cuci piring dapur mengalir lancar bebas sumbatan lemak',
            ],
            'jasa-floor-drain-mampet' => [
                'src' => 'services/floor-drain.webp',
                'alt' => 'Ilustrasi floor drain kamar mandi stainless bersih dan lancar',
            ],
            'jasa-grease-trap' => [
                'src' => 'services/grease-trap.webp',
                'alt' => 'Ilustrasi grease trap dapur usaha kuliner terawat bersih',
            ],
            'jasa-instalasi-plumbing' => [
                'src' => 'services/instalasi-plumbing.webp',
                'alt' => 'Ilustrasi instalasi sambungan pipa PVC rapi dan bebas rembes',
            ],
        ];

        foreach ($map as $slug => $meta) {
            $service = Service::query()->where('slug', $slug)->first();
            if ($service === null) {
                continue;
            }

            $storedPath = $this->copyDemoAsset($meta['src'], 'demo/'.$meta['src']);
            if ($storedPath === null) {
                continue;
            }

            $service->update([
                'image_path' => $storedPath,
                'image_alt' => $meta['alt'],
                'is_ai_illustration' => true,
            ]);
        }
    }

    private function seedEquipmentPhotos(): void
    {
        $map = [
            'mesin-rooter-spiral-ridgid' => [
                'src' => 'equipments/mesin-rooter-ridgid.webp',
                'alt' => 'Ilustrasi unit mesin rooter drum kabel spiral mekanis',
            ],
            'paket-auger-dan-mata-pisau-spiral-ridgid' => [
                'src' => 'equipments/kabel-spiral-auger.webp',
                'alt' => 'Ilustrasi kabel spiral baja fleksibel dan pilihan mata auger pembersih pipa',
            ],
            'perlengkapan-uji-aliran-dan-kebersihan-lapangan' => [
                'src' => 'equipments/uji-aliran-finishing.webp',
                'alt' => 'Ilustrasi area kamar mandi bersih setelah uji aliran dan finishing kerja',
            ],
        ];

        foreach ($map as $slug => $meta) {
            $equipment = Equipment::query()->where('slug', $slug)->first();
            if ($equipment === null) {
                continue;
            }

            $storedPath = $this->copyDemoAsset($meta['src'], 'demo/'.$meta['src']);
            if ($storedPath === null) {
                continue;
            }

            $equipment->update([
                'image_path' => $storedPath,
                'image_alt' => $meta['alt'],
            ]);
        }
    }

    private function seedAreaHeroPhotos(): void
    {
        $map = [
            'bandar-lampung' => [
                'src' => 'areas/bandar-lampung.webp',
                'alt' => 'Layanan jasa pelancaran pipa Kota Bandar Lampung 24/7',
            ],
            'metro' => [
                'src' => 'areas/metro.webp',
                'alt' => 'Layanan jasa pelancaran pipa Kota Metro dari basis Margodadi Metro Selatan',
            ],
            'lampung-selatan' => [
                'src' => 'areas/lampung-selatan.webp',
                'alt' => 'Layanan jasa pelancaran pipa Kabupaten Lampung Selatan dan Kalianda',
            ],
        ];

        foreach ($map as $citySlug => $meta) {
            $city = CoverageArea::query()->cities()->where('city_slug', $citySlug)->first();
            if ($city === null) {
                continue;
            }

            $storedPath = $this->copyDemoAsset($meta['src'], 'demo/'.$meta['src']);
            if ($storedPath === null) {
                continue;
            }

            $city->update([
                'hero_image_path' => $storedPath,
                'hero_image_alt' => $meta['alt'],
            ]);
        }
    }

    private function seedArticleCovers(): void
    {
        $coverPool = [
            'dapur' => ['src' => 'articles/cover-kitchen-sink.webp', 'alt' => 'Ilustrasi pencegahan kerak lemak di saluran bak cuci piring'],
            'lemak' => ['src' => 'articles/cover-kitchen-sink.webp', 'alt' => 'Ilustrasi pengumpulan minyak goreng agar tidak menyumbat pipa dapur'],
            'grease' => ['src' => 'services/grease-trap.webp', 'alt' => 'Ilustrasi perawatan grease trap dapur kafe dan restoran'],
            'wc' => ['src' => 'articles/cover-wc-mampet.webp', 'alt' => 'Ilustrasi penanganan WC mampet tanpa membongkar keramik'],
            'floor' => ['src' => 'articles/cover-floor-drain.webp', 'alt' => 'Ilustrasi floor drain kamar mandi lancar bebas genangan'],
            'ridgid' => ['src' => 'equipments/mesin-rooter-ridgid.webp', 'alt' => 'Ilustrasi mesin rooter kabel spiral mekanis untuk pipa PVC'],
            'soda' => ['src' => 'services/instalasi-plumbing.webp', 'alt' => 'Ilustrasi pipa PVC aman tanpa paparan bahan kimia keras'],
        ];

        $defaultCover = ['src' => 'services/saluran-umum.webp', 'alt' => 'Ilustrasi edukasi perawatan saluran pembuangan rumah'];

        foreach (Article::query()->get() as $article) {
            $needle = strtolower($article->slug.' '.$article->title);
            $chosen = $defaultCover;

            foreach ($coverPool as $keyword => $candidate) {
                if (str_contains($needle, $keyword)) {
                    $chosen = $candidate;
                    break;
                }
            }

            $storedPath = $this->copyDemoAsset($chosen['src'], 'demo/'.$chosen['src']);
            if ($storedPath === null) {
                continue;
            }

            $article->update([
                'cover_image_path' => $storedPath,
                'cover_alt' => $chosen['alt'],
                'is_ai_illustration' => true,
            ]);
        }
    }

    private function seedExampleDocumentations(): void
    {
        $kitchenPath = $this->copyDemoAsset('documentations/doc-kitchen-sink.webp', 'demo/documentations/doc-kitchen-sink.webp');
        $floorPath = $this->copyDemoAsset('documentations/doc-floor-drain.webp', 'demo/documentations/doc-floor-drain.webp');
        $generalPath = $this->copyDemoAsset('services/saluran-umum.webp', 'demo/services/saluran-umum.webp');

        if ($kitchenPath !== null) {
            Documentation::updateOrCreate(
                ['title' => 'Contoh Pelancaran Pipa Kitchen Sink Dapur Ruko'],
                [
                    'service_slug' => 'jasa-kitchen-sink-mampet',
                    'area_slug' => 'bandar-lampung',
                    'district_label' => 'Kedaton, Bandar Lampung',
                    'media_type' => 'photo',
                    'media_path' => $kitchenPath,
                    'media_width' => 1280,
                    'media_height' => 800,
                    'caption' => 'Contoh tampilan dokumentasi berizin: pembersihan kerak lemak pipa bak cuci piring dengan kabel spiral mekanis RIDGID hingga aliran lancar tanpa bongkar.',
                    'has_customer_consent' => true,
                    'is_ai_illustration' => true,
                    'worked_at' => now()->subDays(5)->toDateString(),
                    'is_published' => true,
                ],
            );
        }

        if ($floorPath !== null) {
            Documentation::updateOrCreate(
                ['title' => 'Contoh Pelancaran Floor Drain Kamar Mandi Rumah'],
                [
                    'service_slug' => 'jasa-floor-drain-mampet',
                    'area_slug' => 'metro',
                    'district_label' => 'Metro Selatan, Kota Metro',
                    'media_type' => 'photo',
                    'media_path' => $floorPath,
                    'media_width' => 1280,
                    'media_height' => 800,
                    'caption' => 'Contoh tampilan dokumentasi berizin: penguraian tumpukan rambut dan kerak sabun di saluran floor drain serta uji aliran bersama pemilik rumah.',
                    'has_customer_consent' => true,
                    'is_ai_illustration' => true,
                    'worked_at' => now()->subDays(3)->toDateString(),
                    'is_published' => true,
                ],
            );
        }

        if ($generalPath !== null) {
            Documentation::updateOrCreate(
                ['title' => 'Arsip Draft Contoh Penanganan Saluran Metro Pusat'],
                [
                    'service_slug' => 'jasa-saluran-mampet',
                    'area_slug' => 'metro',
                    'district_label' => 'Metro Pusat, Kota Metro',
                    'media_type' => 'photo',
                    'media_path' => $generalPath,
                    'media_width' => 1280,
                    'media_height' => 800,
                    'caption' => 'Contoh rekaman Arsip Internal sebelum pelanggan memberi persetujuan tayang. Klik Edit untuk mencoba Consent Gate dan menerbitkan ke halaman publik.',
                    'has_customer_consent' => false,
                    'is_ai_illustration' => true,
                    'worked_at' => now()->subDay()->toDateString(),
                    'is_published' => false,
                ],
            );
        }
    }

    private function seedExampleLeads(): void
    {
        $samples = [
            [
                'customer_name' => 'Contoh Lead - Pak Rudi',
                'customer_phone' => '081200001001',
                'area' => 'Kedaton, Bandar Lampung',
                'problem_type' => 'Kitchen Sink / Saluran Dapur',
                'problem_notes' => 'Air bak cuci piring menggenang, minta survei gratis sore ini.',
                'lead_source' => 'website_wa',
                'source_page' => '/',
                'status' => 'baru',
                'received_at' => now()->subHours(2),
            ],
            [
                'customer_name' => 'Contoh Lead - Ibu Sari',
                'customer_phone' => '081200001002',
                'area' => 'Metro Pusat, Kota Metro',
                'problem_type' => 'WC / Kloset Mampet',
                'problem_notes' => 'Kloset duduk lantai 1 turun pelan sejak pagi.',
                'lead_source' => 'website_form',
                'source_page' => '/kontak',
                'status' => 'menunggu_estimasi',
                'received_at' => now()->subHours(5),
            ],
            [
                'customer_name' => 'Contoh Lead - Dapur Kopi Natar',
                'customer_phone' => '081200001003',
                'area' => 'Natar, Lampung Selatan',
                'problem_type' => 'Pembersihan Grease Trap',
                'problem_notes' => 'Jadwal kuras grease trap rutin sebelum buka jam 10 pagi.',
                'lead_source' => 'google_maps',
                'source_page' => '/area/lampung-selatan/natar',
                'status' => 'terjadwal',
                'received_at' => now()->subDay(),
            ],
        ];

        foreach ($samples as $sample) {
            Lead::firstOrCreate(
                ['customer_phone' => $sample['customer_phone']],
                $sample,
            );
        }
    }

    /**
     * Seed clearly marked demo placeholder reviews strictly inside this opt-in client demo seeder.
     * Production deploys run DatabaseSeeder (zero placeholder reviews).
     */
    private function seedExampleReviews(): void
    {
        $samples = [
            [
                'customer_name' => 'Contoh Ulasan - Pak Hendra',
                'area_city_slug' => 'bandar-lampung',
                'area_label' => 'Kedaton, Bandar Lampung',
                'service_slug' => 'jasa-kitchen-sink-mampet',
                'rating' => 5,
                'comment' => '[Placeholder Demo] Dua teknisi datang cepat sesuai estimasi, kerak lemak pipa dapur langsung tuntas memakai mesin RIDGID tanpa bongkar keramik.',
                'source' => 'google_maps',
                'reviewed_at' => now()->subDays(6)->toDateString(),
                'is_verified' => true,
                'is_published' => true,
            ],
            [
                'customer_name' => 'Contoh Ulasan - Ibu Rina',
                'area_city_slug' => 'metro',
                'area_label' => 'Metro Selatan, Kota Metro',
                'service_slug' => 'jasa-floor-drain-mampet',
                'rating' => 5,
                'comment' => '[Placeholder Demo] Survei gratis dan estimasi all-in disampaikan jelas di awal. Aliran kamar mandi diuji bersama sampai lancar dan lantai tetap rapi.',
                'source' => 'whatsapp',
                'reviewed_at' => now()->subDays(4)->toDateString(),
                'is_verified' => true,
                'is_published' => true,
            ],
            [
                'customer_name' => 'Contoh Ulasan - Pengelola Kafe Natar',
                'area_city_slug' => 'lampung-selatan',
                'area_label' => 'Natar, Lampung Selatan',
                'service_slug' => 'jasa-grease-trap',
                'rating' => 5,
                'comment' => '[Placeholder Demo] Pembersihan grease trap dan pipa buangan dapur usaha beres bersih sebelum jam operasional buka, disertai garansi pengecekan 30 hari.',
                'source' => 'google_maps',
                'reviewed_at' => now()->subDays(2)->toDateString(),
                'is_verified' => true,
                'is_published' => true,
            ],
        ];

        foreach ($samples as $sample) {
            Review::updateOrCreate(
                ['customer_name' => $sample['customer_name']],
                $sample,
            );
        }
    }
}
