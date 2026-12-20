<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\ArticleSubcategory;
use App\Models\CoverageArea;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\ArticleTaxonomySeeder;
use Database\Seeders\LampungCoverageSeeder;
use Database\Seeders\PillarArticleSeeder;
use Database\Seeders\ServiceAndEquipmentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LampungExpansionAndGeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_lampung_seeder_populates_all_15_cities_and_229_districts_with_honest_eta_zones(): void
    {
        $this->seed(LampungCoverageSeeder::class);

        $this->assertSame(15, CoverageArea::query()->cities()->count());
        $this->assertSame(229, CoverageArea::query()->districts()->count());

        $this->get(route('areas.index'))
            ->assertOk()
            ->assertSee('Kota Bandar Lampung')
            ->assertSee('Kota Metro')
            ->assertSee('Kabupaten Pesisir Barat')
            ->assertSee('Kabupaten Mesuji');

        // Zone 1 vs Zone 3 honest ETA check
        $this->get(route('areas.city', 'metro'))
            ->assertOk()
            ->assertSee('30-60 menit')
            ->assertSee('Peralatan yang Digunakan')
            ->assertSee('Standar Operasional (SOP)')
            ->assertSee('Perbandingan Siger Rooter vs Cara Lainnya');

        $this->get(route('areas.district', ['city' => 'pesisir-barat', 'district' => 'pesisir-tengah']))
            ->assertOk()
            ->assertSee('Penjadwalan hari sama / terdekat via WA')
            ->assertSee('geo.region');
    }

    public function test_admin_can_replace_area_hero_image_and_district_inherits_parent_city_hero(): void
    {
        Storage::fake('public');
        $this->seed(LampungCoverageSeeder::class);

        $admin = User::factory()->create();
        $city = CoverageArea::query()->cities()->where('city_slug', 'bandar-lampung')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.areas.update', $city), [
                'zone' => 1,
                'summary' => $city->summary,
                'intro' => $city->intro,
                'hero_image' => UploadedFile::fake()->image('bandar-lampung-hero.jpg', 1200, 675),
                'hero_image_alt' => 'Layanan saluran mampet Bandar Lampung',
                'is_active' => '1',
                'is_indexable' => '1',
            ])
            ->assertRedirect(route('admin.areas.edit', $city));

        $city->refresh();
        $this->assertNotNull($city->hero_image_path);
        Storage::disk('public')->assertExists($city->hero_image_path);

        // City and child district both display the uploaded hero image
        $this->get(route('areas.city', 'bandar-lampung'))
            ->assertOk()
            ->assertSee($city->hero_image_path);

        $this->get(route('areas.district', ['city' => 'bandar-lampung', 'district' => 'kedaton']))
            ->assertOk()
            ->assertSee($city->hero_image_path);
    }

    public function test_admin_can_upload_service_photo_and_render_it_on_public_cards(): void
    {
        Storage::fake('public');
        $this->seed(ServiceAndEquipmentSeeder::class);

        $admin = User::factory()->create();
        $service = Service::query()->where('slug', 'jasa-wc-mampet')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.services.update', $service), [
                'name' => $service->name,
                'short_name' => $service->short_name,
                'summary' => $service->summary,
                'ideal_for' => $service->ideal_for,
                'process_summary' => $service->process_summary,
                'symptoms_text' => implode("\n", $service->symptoms),
                'image_file' => UploadedFile::fake()->image('wc-service.jpg', 800, 500),
                'image_alt' => 'Penanganan WC mampet mekanis',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.services.index'));

        $service->refresh();
        $this->assertNotNull($service->image_path);
        Storage::disk('public')->assertExists($service->image_path);

        $this->get(route('services.index'))
            ->assertOk()
            ->assertSee($service->image_path);
    }

    public function test_reviews_emit_no_fake_rating_when_empty_and_emit_real_aggregate_rating_when_present(): void
    {
        $this->seed(LampungCoverageSeeder::class);

        // Empty DB: must NOT emit fabricated AggregateRating
        $emptyResponse = $this->get(route('areas.city', 'bandar-lampung'));
        $emptyResponse->assertOk();
        $emptyResponse->assertDontSee('"AggregateRating"', false);
        $emptyResponse->assertSee('Kebijakan Ulasan Jujur');

        // Add real review via Admin
        $admin = User::factory()->create();
        $this->actingAs($admin)
            ->post(route('admin.reviews.store'), [
                'customer_name' => 'Pak Hendra',
                'area_city_slug' => 'bandar-lampung',
                'area_label' => 'Kedaton, Bandar Lampung',
                'service_slug' => 'jasa-kitchen-sink-mampet',
                'rating' => 5,
                'comment' => 'Dua teknisi datang tepat waktu, saluran dapur lancar kembali tanpa bongkar.',
                'source' => 'google_maps',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.reviews.index'));

        $this->assertSame(1, Review::query()->published()->count());

        $populatedResponse = $this->get(route('areas.city', 'bandar-lampung'));
        $populatedResponse->assertOk();
        $populatedResponse->assertSee('"AggregateRating"', false);
        $populatedResponse->assertSee('Pak Hendra');
        $populatedResponse->assertSee('5.0');
    }

    public function test_tinymce_articles_topics_subtopics_sanitization_toc_shortcodes_and_speakable_schema(): void
    {
        $this->seed(ArticleTaxonomySeeder::class);
        $admin = User::factory()->create();

        $category = ArticleCategory::query()->where('slug', 'edukasi-saluran')->firstOrFail();
        $subcategory = ArticleSubcategory::query()->where('category_id', $category->id)->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.articles.store'), [
                'title' => 'Panduan Lengkap Mencegah Pipa Dapur Mampet',
                'slug' => 'panduan-lengkap-mencegah-pipa-dapur-mampet',
                'excerpt' => 'Langkah praktis mencegah kerak lemak di saluran dapur rumah dan kafe.',
                'quick_answer' => 'Bersihkan minyak sebelum mencuci piring dan hindari soda api agar sambungan pipa PVC awet.',
                'body_html' => '<h2>Penyebab Lemak Membeku</h2><p>Lemak mengeras di pipa.</p><script>alert("xss")</script><img src="/images/test.webp" onerror="alert(1)" alt="uji"><p>[cta-konsultasi]</p><p>[Info Penting]Gunakan saringan halus.[/Info Penting]</p>',
                'category_id' => $category->id,
                'subcategory_id' => $subcategory->id,
                'related_service_slug' => 'jasa-kitchen-sink-mampet',
                'related_area_slug' => 'bandar-lampung',
                'focus_keyword' => 'pipa dapur mampet',
                'faq_questions' => ['Apakah air panas cukup untuk lemak pipa?'],
                'faq_answers' => ['Air panas hanya mencairkan sementara di dekat lubang bak cuci.'],
                'is_published' => '1',
            ])
            ->assertRedirect();

        $article = Article::query()->where('slug', 'panduan-lengkap-mencegah-pipa-dapur-mampet')->firstOrFail();

        // Filter index by topic & subcategory
        config(['siger.indexing_enabled' => true]);
        $filtered = $this->get(route('articles.index', ['topik' => $category->slug, 'subtopik' => $subcategory->slug]));
        $filtered->assertOk();
        $filtered->assertSee($article->title);
        $filtered->assertSee('<meta name="robots" content="noindex, follow">', false);

        // Detail page checks: XSS stripped, TOC anchor generated, shortcode rendered, Speakable + FAQPage present
        $detail = $this->get(route('articles.show', $article->slug));
        $detail->assertOk();
        $detail->assertDontSee('<script>alert("xss")</script>', false);
        $detail->assertDontSee('onerror="alert(1)"', false);
        $detail->assertSee('id="penyebab-lemak-membeku"', false);
        $detail->assertSee('Daftar Isi');
        $detail->assertSee('Butuh Penanganan Tanpa Bongkar di Lampung?');
        $detail->assertSee('Gunakan saringan halus.');
        $detail->assertSee('SpeakableSpecification', false);
        $detail->assertSee('FAQPage', false);
    }

    public function test_ai_crawl_discovery_endpoints_how_it_works_html_sitemap_and_indexnow_key(): void
    {
        $this->seed(LampungCoverageSeeder::class);

        $this->get('/llms.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('Siger Rooter')
            ->assertSee('Kota Bandar Lampung')
            ->assertDontSee('PT ')
            ->assertDontSee('Rp ');

        $this->get('/llms-full.txt')
            ->assertOk()
            ->assertSee('Kabupaten Pesisir Barat')
            ->assertSee('Standar Operasional (SOP)');

        $this->get('/.well-known/ai-catalog.json')
            ->assertOk()
            ->assertJsonPath('specVersion', '1.0')
            ->assertJsonPath('serviceArea.province', 'Lampung')
            ->assertJsonPath('serviceArea.citiesCount', 15);

        $this->get('/data/areas-index.json')
            ->assertOk()
            ->assertJsonCount(15);

        $this->get('/cara-kerja')
            ->assertOk()
            ->assertSee('HowTo', false)
            ->assertSee('Mesin Rooter Spiral Mekanis RIDGID');

        $this->get('/sitemap')
            ->assertOk()
            ->assertSee('Peta Situs Lengkap Siger Rooter');

        config(['siger.indexing_enabled' => true]);
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('OAI-SearchBot')
            ->assertSee('PerplexityBot')
            ->assertSee('ClaudeBot');

        // IndexNow verification file
        config(['siger.indexnow_key' => 'siger12345678abcd']);
        $this->get('/siger12345678abcd.txt')
            ->assertOk()
            ->assertSee('siger12345678abcd');
        $this->get('/wrongkey12345678.txt')->assertNotFound();
    }

    public function test_diagnostic_wizard_warranty_terms_image_sitemap_llms_header_and_nine_pillar_articles(): void
    {
        $this->seed([
            LampungCoverageSeeder::class,
            ServiceAndEquipmentSeeder::class,
            ArticleTaxonomySeeder::class,
            PillarArticleSeeder::class,
        ]);

        $this->assertSame(9, Article::published()->count());

        $home = $this->get(route('home'));
        $home->assertOk();
        $home->assertHeader('Link', '</llms.txt>; rel="describedby"; type="text/plain"');
        $home->assertSee('id="quick-search-dialog"', false);
        $home->assertSee('id="siger-lightbox"', false);

        $this->get(route('diagnostic.index'))
            ->assertOk()
            ->assertSee('Cek Gejala &amp; Rekomendasi Penanganan', false);

        $this->get(route('warranty'))
            ->assertOk()
            ->assertSee('Garansi Pengecekan 30 Hari')
            ->assertSee('FAQPage', false);

        $this->get(route('legal.terms'))
            ->assertOk()
            ->assertSee('Syarat &amp; Ketentuan Layanan Siger Rooter', false);

        // Branded 404 page
        $this->get('/halaman-tidak-terdaftar-xyz')
            ->assertNotFound()
            ->assertSee('Halaman Tidak Ditemukan')
            ->assertSee('Kembali ke Beranda');

        // Image Sitemap namespace & entries
        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertOk();
        $sitemap->assertSee('xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"', false);
        $sitemap->assertSee(route('diagnostic.index'), false);
        $sitemap->assertSee(route('warranty'), false);
    }

    public function test_admin_dashboard_account_password_security_and_area_hero_filter(): void
    {
        $this->seed(LampungCoverageSeeder::class);

        $admin = User::factory()->create([
            'name' => 'Operator Awal',
            'email' => 'awal@sigerrooter.local',
            'password' => Hash::make('LamaPass123'),
        ]);

        $this->actingAs($admin);

        // Dashboard renders real metrics
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Operasional &amp; Kesehatan SEO', false)
            ->assertSee('15 Kab');

        // Area hero missing filter works
        $this->get(route('admin.areas.index', ['hero' => 'missing']))
            ->assertOk()
            ->assertSee('Kota Bandar Lampung');

        // Account profile update
        $this->put(route('admin.account.profile'), [
            'name' => 'Operator Produksi',
            'email' => 'produksi@sigerrooter.id',
        ])->assertRedirect(route('admin.account.edit'));

        $admin->refresh();
        $this->assertSame('Operator Produksi', $admin->name);
        $this->assertSame('produksi@sigerrooter.id', $admin->email);

        // Reject wrong current password
        $this->put(route('admin.account.password'), [
            'current_password' => 'SalahPass123',
            'password' => 'BaruKuat2026',
            'password_confirmation' => 'BaruKuat2026',
        ])->assertSessionHasErrors('current_password');

        // Accept valid password change
        $this->put(route('admin.account.password'), [
            'current_password' => 'LamaPass123',
            'password' => 'BaruKuat2026',
            'password_confirmation' => 'BaruKuat2026',
        ])->assertRedirect(route('admin.account.edit'));

        $admin->refresh();
        $this->assertTrue(Hash::check('BaruKuat2026', $admin->password));
    }
}
