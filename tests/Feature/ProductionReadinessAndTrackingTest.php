<?php

namespace Tests\Feature;

use App\Mail\NewLeadSubmittedMail;
use App\Models\User;
use App\Models\WhatsappClick;
use App\Support\CoverageAreaCatalog;
use App\Support\SeoCacheManager;
use App\Support\ServiceCatalog;
use Database\Seeders\LampungCoverageSeeder;
use Database\Seeders\ServiceAndEquipmentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ProductionReadinessAndTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_whatsapp_click_beacon_endpoint_records_valid_clicks_and_rejects_invalid_payloads(): void
    {
        $this->postJson(route('events.wa-click'), [
            'cta_slot' => 'area_quick_dispatch',
            'page_path' => '/area/bandar-lampung/kedaton',
            'service_slug' => 'jasa-wc-mampet',
            'area_slug' => 'bandar-lampung',
        ])->assertNoContent();

        $this->assertDatabaseHas('whatsapp_clicks', [
            'cta_slot' => 'area_quick_dispatch',
            'page_path' => '/area/bandar-lampung/kedaton',
            'service_slug' => 'jasa-wc-mampet',
            'area_slug' => 'bandar-lampung',
        ]);

        // Reject invalid path (must start with /)
        $this->postJson(route('events.wa-click'), [
            'cta_slot' => 'bad slot!',
            'page_path' => 'https://evil.example',
        ])->assertStatus(422);

        $this->assertSame(1, WhatsappClick::query()->count());
    }

    public function test_contact_form_sends_email_notification_when_configured_and_skips_when_empty(): void
    {
        Mail::fake();
        config()->set('siger.contact.lead_notify_email', 'operator@sigerrooter.id');

        $this->post(route('contact.store'), [
            'customer_name' => 'Bu Rina',
            'customer_phone' => '081234567890',
            'area' => 'Kedaton, Bandar Lampung',
            'problem_type' => 'WC / Kloset Mampet',
            'problem_notes' => 'Air kloset naik sejak malam.',
        ])->assertRedirect(route('contact.index'));

        Mail::assertSent(NewLeadSubmittedMail::class, function (NewLeadSubmittedMail $mail): bool {
            return $mail->hasTo('operator@sigerrooter.id')
                && $mail->lead->customer_name === 'Bu Rina'
                && $mail->lead->area === 'Kedaton, Bandar Lampung';
        });

        // When unconfigured, no mail should be sent and submission still succeeds
        Mail::fake();
        config()->set('siger.contact.lead_notify_email', '');

        $this->post(route('contact.store'), [
            'customer_name' => 'Mas Adi',
            'customer_phone' => '081299998888',
            'area' => 'Way Halim, Bandar Lampung',
            'problem_type' => 'Pembersihan Grease Trap',
        ])->assertRedirect(route('contact.index'));

        Mail::assertNothingSent();
    }

    public function test_public_og_dimensions_and_area_quick_dispatch_and_webpage_schema_render_properly(): void
    {
        $this->seed([
            ServiceAndEquipmentSeeder::class,
            LampungCoverageSeeder::class,
        ]);

        $response = $this->get(route('areas.district', ['city' => 'bandar-lampung', 'district' => 'kedaton']));
        $response->assertOk()
            ->assertSee('property="og:image:width" content="1200"', false)
            ->assertSee('property="og:image:height" content="630"', false)
            ->assertSee('property="og:image:alt"', false)
            ->assertSee('name="twitter:image:alt"', false)
            ->assertSee('data-area-quick-dispatch', false)
            ->assertSee('data-hero-sentinel', false)
            ->assertSee('href="tel:+628137011973"', false)
            ->assertSee('"@type":"WebPage"', false)
            ->assertSee('"dateModified"', false);
    }

    public function test_catalog_cache_populates_and_invalidates_via_seo_cache_manager(): void
    {
        $this->seed([
            ServiceAndEquipmentSeeder::class,
            LampungCoverageSeeder::class,
        ]);

        $seoCache = app(SeoCacheManager::class);
        $seoCache->clearAll();

        app(ServiceCatalog::class)->services();
        app(ServiceCatalog::class)->equipments();
        app(CoverageAreaCatalog::class)->cities();
        app(CoverageAreaCatalog::class)->finderPayload();

        $this->assertTrue(Cache::has('siger:catalog_services'));
        $this->assertTrue(Cache::has('siger:catalog_equipments'));
        $this->assertTrue(Cache::has('siger:catalog_cities'));
        $this->assertTrue(Cache::has('siger:catalog_finder_payload'));

        $seoCache->clearAll();

        $this->assertFalse(Cache::has('siger:catalog_services'));
        $this->assertFalse(Cache::has('siger:catalog_equipments'));
        $this->assertFalse(Cache::has('siger:catalog_cities'));
        $this->assertFalse(Cache::has('siger:catalog_finder_payload'));
    }

    public function test_admin_dashboard_displays_wa_click_stats_and_pre_launch_readiness_checklist(): void
    {
        $admin = User::factory()->create();

        WhatsappClick::create([
            'cta_slot' => 'area_quick_dispatch',
            'page_path' => '/area/bandar-lampung/kedaton',
            'service_slug' => 'jasa-wc-mampet',
            'area_slug' => 'bandar-lampung',
            'clicked_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pelacakan Klik WhatsApp Internal')
            ->assertSee('/area/bandar-lampung/kedaton')
            ->assertSee('jasa-wc-mampet')
            ->assertSee('Pre-Launch Readiness Checklist');
    }
}
