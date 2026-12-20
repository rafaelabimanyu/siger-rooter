<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Documentation;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FoundationAndGuardrailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_headers_and_prelaunch_noindex_are_enforced_by_default(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $response->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        config(['siger.indexing_enabled' => true]);

        $publicResponse = $this->get('/');
        $publicResponse->assertOk();
        $publicResponse->assertHeaderMissing('X-Robots-Tag');

        $loginResponse = $this->get(route('login'));
        $loginResponse->assertOk();
        $loginResponse->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        $user = User::factory()->create();
        $adminResponse = $this->actingAs($user)->get(route('admin.leads.index'));
        $adminResponse->assertOk();
        $adminResponse->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_siger_configuration_exposes_canonical_services_areas_faqs_and_prelaunch_lock(): void
    {
        $this->assertFalse(config('siger.indexing_enabled'));

        $services = config('siger.services');
        $this->assertCount(6, $services);
        $this->assertSame([
            'jasa-saluran-mampet',
            'jasa-wc-mampet',
            'jasa-kitchen-sink-mampet',
            'jasa-floor-drain-mampet',
            'jasa-grease-trap',
            'jasa-instalasi-plumbing',
        ], array_keys($services));

        $cities = config('siger.areas.cities');
        $this->assertSame(['bandar-lampung', 'metro'], array_keys($cities));
        $this->assertCount(20, $cities['bandar-lampung']['districts']);
        $this->assertCount(5, $cities['metro']['districts']);
        $this->assertTrue($cities['metro']['districts']['metro-selatan']['is_base']);

        $bandarLampungIndexable = array_filter(
            $cities['bandar-lampung']['districts'],
            fn (array $district): bool => $district['is_indexable'],
        );
        $metroIndexable = array_filter(
            $cities['metro']['districts'],
            fn (array $district): bool => $district['is_indexable'],
        );
        $this->assertCount(4, $bandarLampungIndexable);
        $this->assertCount(3, $metroIndexable);

        $this->assertCount(5, config('siger.faqs'));
    }

    public function test_documentation_publicly_visible_scope_requires_both_published_and_customer_consent(): void
    {
        Documentation::factory()->create([
            'is_published' => false,
            'has_customer_consent' => false,
        ]);
        Documentation::factory()->create([
            'is_published' => true,
            'has_customer_consent' => false,
        ]);
        Documentation::factory()->create([
            'is_published' => false,
            'has_customer_consent' => true,
        ]);
        $visible = Documentation::factory()->consentedPublished()->create();

        $ids = Documentation::publiclyVisible()->pluck('id')->all();

        $this->assertSame([$visible->id], $ids);
    }

    public function test_article_published_scope_excludes_drafts_and_scheduled_articles(): void
    {
        Article::factory()->create();
        Article::factory()->scheduled()->create();
        $published = Article::factory()->published()->create();

        $ids = Article::published()->pluck('id')->all();

        $this->assertSame([$published->id], $ids);
    }

    public function test_guest_is_redirected_and_authenticated_operator_can_access_admin_and_logout(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $user = User::factory()->create([
            'name' => 'Teknisi Metro',
            'email' => 'teknisi@sigerrooter.local',
            'password' => Hash::make('rahasia-123'),
        ]);

        $loginResponse = $this->post(route('login.store'), [
            'email' => 'teknisi@sigerrooter.local',
            'password' => 'rahasia-123',
        ]);

        $loginResponse->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Operasional');

        $leadsResponse = $this->get(route('admin.leads.index'));
        $leadsResponse->assertOk();
        $leadsResponse->assertSee('Lead Tracker');
        $leadsResponse->assertSee('Teknisi Metro');

        $logoutResponse = $this->post(route('logout'));
        $logoutResponse->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_invalid_login_preserves_email_and_throttles_after_five_attempts(): void
    {
        User::factory()->create([
            'email' => 'operator@sigerrooter.local',
            'password' => Hash::make('rahasia-123'),
        ]);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $response = $this->from(route('login'))->post(route('login.store'), [
                'email' => 'operator@sigerrooter.local',
                'password' => 'salah-terus',
            ]);

            $response->assertRedirect(route('login'));
            $response->assertSessionHasErrors('email');
            $this->assertSame('operator@sigerrooter.local', session()->get('_old_input.email'));
            $this->assertGuest();
        }

        $throttled = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'operator@sigerrooter.local',
            'password' => 'salah-terus',
        ]);

        $throttled->assertStatus(429);
    }

    public function test_database_seeder_creates_operator_and_pillar_articles_idempotently(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseHas('users', [
            'email' => 'admin@sigerrooter.local',
        ]);
        $this->assertDatabaseCount('articles', 9);
    }
}
