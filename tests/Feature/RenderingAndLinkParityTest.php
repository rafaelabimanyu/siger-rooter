<?php

namespace Tests\Feature;

use Database\Seeders\PillarArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RenderingAndLinkParityTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_core_public_routes_render_with_200_status(): void
    {
        $this->seed(PillarArticleSeeder::class);

        $routes = [
            route('home'),
            route('services.index'),
            route('services.show', 'jasa-saluran-mampet'),
            route('services.show', 'jasa-wc-mampet'),
            route('services.show', 'jasa-kitchen-sink-mampet'),
            route('services.show', 'jasa-floor-drain-mampet'),
            route('services.show', 'jasa-grease-trap'),
            route('services.show', 'jasa-instalasi-plumbing'),
            route('areas.city', 'bandar-lampung'),
            route('areas.city', 'metro'),
            route('areas.district', ['city' => 'bandar-lampung', 'district' => 'kedaton']),
            route('areas.district', ['city' => 'metro', 'district' => 'metro-selatan']),
            route('documentations.index'),
            route('articles.index'),
            route('articles.show', 'cara-kerja-mesin-rooter-ridgid-tanpa-bongkar'),
            route('about.index'),
            route('contact.index'),
            route('legal.privacy'),
        ];

        foreach ($routes as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_desktop_navbar_and_mobile_drawer_share_identical_navigation_links(): void
    {
        $html = (string) $this->get(route('home'))->getContent();

        preg_match('/<nav[^>]*aria-label="Navigasi Utama"[^>]*>(.*?)<\/nav>/s', $html, $desktopNav);
        preg_match('/<nav[^>]*aria-label="Menu Mobile"[^>]*>(.*?)<\/nav>/s', $html, $mobileNav);

        $this->assertNotEmpty($desktopNav[1] ?? '');
        $this->assertNotEmpty($mobileNav[1] ?? '');

        foreach (config('siger.navigation') as $item) {
            $expectedUrl = route($item['route'], $item['params'] ?? []);
            $this->assertStringContainsString($expectedUrl, $desktopNav[1]);
            $this->assertStringContainsString($expectedUrl, $mobileNav[1]);
            $this->assertStringContainsString($item['label'], $desktopNav[1]);
            $this->assertStringContainsString($item['label'], $mobileNav[1]);
        }

        $this->assertStringContainsString(route('contact.index'), $mobileNav[1]);
    }

    public function test_character_assets_have_explicit_dimensions_and_correct_loading_priorities(): void
    {
        $homeHtml = (string) $this->get(route('home'))->getContent();

        // Hero Pose 1 must have width, height, fetchpriority="high" and NO loading="lazy"
        $this->assertMatchesRegularExpression(
            '/<img[^>]*src="[^"]*technician-rooter\.webp"[^>]*width="439"[^>]*height="800"[^>]*fetchpriority="high"[^>]*>/s',
            $homeHtml
        );
        $this->assertDoesNotMatchRegularExpression(
            '/<img[^>]*src="[^"]*technician-rooter\.webp"[^>]*loading="lazy"/s',
            $homeHtml
        );

        // Closing Band Pose 2 on Beranda must use loading="lazy" with explicit dimensions
        $this->assertMatchesRegularExpression(
            '/<img[^>]*src="[^"]*technician-survey\.webp"[^>]*width="539"[^>]*height="800"[^>]*loading="lazy"[^>]*>/s',
            $homeHtml
        );

        // Kontak Hero Pose 2 must use fetchpriority="high"
        $contactHtml = (string) $this->get(route('contact.index'))->getContent();
        $this->assertMatchesRegularExpression(
            '/<img[^>]*src="[^"]*technician-survey\.webp"[^>]*width="539"[^>]*height="800"[^>]*fetchpriority="high"[^>]*>/s',
            $contactHtml
        );
    }

    public function test_mobile_sticky_wa_bar_renders_on_public_pages_and_is_hidden_on_contact_page(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-wa-cta="mobile_sticky_bar"', false);

        $this->get(route('contact.index'))
            ->assertOk()
            ->assertDontSee('data-wa-cta="mobile_sticky_bar"', false);
    }
}
