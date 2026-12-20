<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\CoverageArea;
use App\Models\Documentation;
use App\Models\Equipment;
use App\Models\Lead;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\ArticleTaxonomySeeder;
use Database\Seeders\ClientDemoExampleSeeder;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\LampungCoverageSeeder;
use Database\Seeders\PillarArticleSeeder;
use Database\Seeders\ServiceAndEquipmentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiteSettingsSeoAndDemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seo_geo_json_ld_keywords_and_dynamic_robots_are_properly_configured(): void
    {
        $this->seed([
            LampungCoverageSeeder::class,
            ServiceAndEquipmentSeeder::class,
            ArticleTaxonomySeeder::class,
            PillarArticleSeeder::class,
        ]);

        // Static public/robots.txt must not exist so dynamic route serves cleanly
        $this->assertFileDoesNotExist(public_path('robots.txt'));

        // All 25 Zone 1 districts (20 Bandar Lampung + 5 Metro) are indexable
        $this->assertSame(
            25,
            CoverageArea::query()->districts()->where('zone', 1)->where('is_indexable', true)->count()
        );

        // Home SEO/GEO/JSON-LD verification
        $home = $this->get(route('home'));
        $home->assertOk();
        $home->assertSee('Jasa Pelancaran Pipa Lampung 24/7 | Siger Rooter', false);
        $home->assertSee('hreflang="id-ID"', false);
        $home->assertSee('geo.region', false);
        $home->assertSee('"GeoCircle"', false);
        $home->assertSee('"SpeakableSpecification"', false);
        $home->assertSee('"ContactPoint"', false);
        $home->assertSee('Jasa Pelancaran Pipa Mampet Seluruh Lampung', false);

        // Services & Areas indexes emit ItemList + Lampung Geo tags
        $this->get(route('services.index'))
            ->assertOk()
            ->assertSee('"ItemList"', false)
            ->assertSee('geo.region', false);

        $this->get(route('areas.index'))
            ->assertOk()
            ->assertSee('"ItemList"', false)
            ->assertSee('Area Jasa Pelancaran Pipa Lampung', false);

        // Article detail emits OpenGraph article timestamps
        $article = Article::published()->firstOrFail();
        $this->get(route('articles.show', $article->slug))
            ->assertOk()
            ->assertSee('article:published_time', false)
            ->assertSee('article:modified_time', false);
    }

    public function test_admin_site_settings_updates_logo_hero_bg_contact_and_social_links(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        $this->actingAs($admin);

        $this->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('Pengaturan Situs, Logo', false)
            ->assertSee('data-image-uploader', false);

        $this->put(route('admin.settings.update'), [
            'brand_name' => 'Siger Rooter',
            'brand_tagline' => 'Jasa Pelancaran Pipa Mekanis RIDGID 24/7',
            'brand_hours' => 'Buka Setiap Hari · 24 Jam (24/7)',
            'phone_display' => '+62 813-7011-973',
            'whatsapp_number' => '628137011973',
            'address' => 'Jl. Pingled, Margodadi, Kec. Metro Selatan, Kota Metro, Lampung 34121',
            'maps_url' => 'https://maps.app.goo.gl/DLoCyEpz1ML5ZoJPA',
            'maps_caption' => 'Margodadi, Metro Selatan · Buka 24/7',
            'social_instagram' => 'https://instagram.com/sigerrooter',
            'social_tiktok' => 'https://www.tiktok.com/@sigerrooter',
            'social_facebook' => '',
            'brand_logo' => UploadedFile::fake()->image('logo-siger.png', 400, 400),
            'hero_bg_image' => UploadedFile::fake()->image('hero-custom.jpg', 1600, 900),
        ])->assertRedirect(route('admin.settings.edit'));

        $logoPath = (string) config('siger.brand.logo_path');
        $heroPath = (string) config('siger.brand.hero_bg_path');
        $this->assertNotSame('', $logoPath);
        $this->assertNotSame('', $heroPath);
        Storage::disk('public')->assertExists($logoPath);
        Storage::disk('public')->assertExists($heroPath);

        // Public home renders custom logo, hero BG, and social links in footer + JSON-LD sameAs
        $home = $this->get(route('home'));
        $home->assertOk();
        $home->assertSee($logoPath, false);
        $home->assertSee($heroPath, false);
        $home->assertSee('https://instagram.com/sigerrooter', false);
        $home->assertSee('https://www.tiktok.com/@sigerrooter', false);

        // Remove logo & custom hero BG cleanly
        $this->put(route('admin.settings.update'), [
            'brand_name' => 'Siger Rooter',
            'brand_tagline' => 'Jasa Pelancaran Pipa Mekanis RIDGID 24/7',
            'brand_hours' => 'Buka Setiap Hari · 24 Jam (24/7)',
            'phone_display' => '+62 813-7011-973',
            'whatsapp_number' => '628137011973',
            'address' => 'Jl. Pingled, Margodadi, Kec. Metro Selatan, Kota Metro, Lampung 34121',
            'maps_url' => 'https://maps.app.goo.gl/DLoCyEpz1ML5ZoJPA',
            'maps_caption' => 'Margodadi, Metro Selatan · Buka 24/7',
            'remove_brand_logo' => '1',
            'remove_hero_bg_image' => '1',
        ])->assertRedirect(route('admin.settings.edit'));

        Storage::disk('public')->assertMissing($logoPath);
        Storage::disk('public')->assertMissing($heroPath);
    }

    public function test_admin_article_filters_and_review_editing_work(): void
    {
        $this->seed([
            LampungCoverageSeeder::class,
            ServiceAndEquipmentSeeder::class,
            ArticleTaxonomySeeder::class,
            PillarArticleSeeder::class,
        ]);

        $admin = User::factory()->create();
        $this->actingAs($admin);

        $category = ArticleCategory::query()->firstOrFail();
        $draft = Article::factory()->create([
            'title' => 'Artikel Draf Khusus Filter',
            'category_id' => $category->id,
            'is_published' => false,
            'published_at' => null,
        ]);

        $this->get(route('admin.articles.index', ['q' => 'Khusus Filter', 'status' => 'draft', 'category' => $category->id]))
            ->assertOk()
            ->assertSee($draft->title);

        $review = Review::create([
            'customer_name' => 'Pak Budi Awal',
            'area_city_slug' => 'metro',
            'area_label' => 'Metro Pusat, Kota Metro',
            'service_slug' => 'jasa-wc-mampet',
            'rating' => 5,
            'comment' => 'Pekerjaan cepat dan bersih.',
            'source' => 'whatsapp',
            'reviewed_at' => now()->toDateString(),
            'is_verified' => true,
            'is_published' => true,
        ]);

        $this->get(route('admin.reviews.edit', $review))
            ->assertOk()
            ->assertSee('Edit Ulasan Pelanggan');

        $this->put(route('admin.reviews.update', $review), [
            'customer_name' => 'Pak Budi Santoso',
            'area_city_slug' => 'metro',
            'area_label' => 'Metro Selatan, Kota Metro',
            'service_slug' => 'jasa-wc-mampet',
            'rating' => 5,
            'comment' => 'Saluran WC langsung lancar tanpa bongkar lantai.',
            'source' => 'google_maps',
            'is_published' => '1',
        ])->assertRedirect(route('admin.reviews.index'));

        $this->assertDatabaseHas('reviews', [
            'id' => $review->id,
            'customer_name' => 'Pak Budi Santoso',
            'source' => 'google_maps',
        ]);
    }

    public function test_client_demo_example_seeder_populates_photos_idempotently_without_fake_reviews(): void
    {
        Storage::fake('public');

        $this->seed(ClientDemoExampleSeeder::class);
        $this->seed(ClientDemoExampleSeeder::class);

        $this->assertSame(6, Service::query()->whereNotNull('image_path')->count());
        $this->assertSame(3, Equipment::query()->whereNotNull('image_path')->count());
        $this->assertSame(3, CoverageArea::query()->whereNotNull('hero_image_path')->count());
        $this->assertSame(9, Article::published()->whereNotNull('cover_image_path')->count());
        $this->assertSame(2, Documentation::publiclyVisible()->count());
        $this->assertSame(3, Documentation::query()->count());
        $this->assertSame(3, Lead::query()->count());
        $this->assertSame(3, Review::query()->published()->count());

        // Demo documentations are honestly marked as illustrations
        $this->assertSame(
            3,
            Documentation::query()->where('is_ai_illustration', true)->count()
        );

        foreach (Service::query()->get() as $service) {
            Storage::disk('public')->assertExists((string) $service->image_path);
        }

        // Verify Home displays regional landmark silhouettes and placeholder demo rating summary
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('5.0')
            ->assertSee('Contoh Ulasan - Pak Hendra')
            ->assertSee('Tugu Adipura &amp; Teluk Lampung', false);
    }

    public function test_database_seeder_includes_demo_placeholders_in_local_and_skips_them_in_production(): void
    {
        Storage::fake('public');

        $previousEnv = $this->app->environment();

        try {
            $this->app->detectEnvironment(fn (): string => 'production');
            $this->seed(DatabaseSeeder::class);

            $this->assertSame(0, Service::query()->whereNotNull('image_path')->count());
            $this->assertSame(0, Review::query()->count());
            $this->assertSame(0, Documentation::query()->count());
            $this->assertSame(0, Lead::query()->count());

            $this->app->detectEnvironment(fn (): string => 'local');
            $this->seed(DatabaseSeeder::class);

            $this->assertSame(6, Service::query()->whereNotNull('image_path')->count());
            $this->assertSame(3, Review::query()->published()->count());
            $this->assertSame(3, Documentation::query()->count());
            $this->assertSame(3, Lead::query()->count());
        } finally {
            $this->app->detectEnvironment(fn (): string => $previousEnv);
        }
    }
}
