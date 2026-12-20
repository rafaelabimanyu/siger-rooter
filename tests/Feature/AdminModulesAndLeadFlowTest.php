<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Documentation;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminModulesAndLeadFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_creates_lead_respects_honeypot_and_throttles_after_ten_attempts(): void
    {
        // Honeypot filled by bot must not persist
        $this->post(route('contact.store'), [
            'website_hp' => 'https://spam-bot.example',
            'customer_name' => 'Bot Spam',
            'customer_phone' => '081234567890',
            'area' => 'Kedaton, Bandar Lampung',
            'problem_type' => 'WC / Kloset Mampet',
        ])->assertRedirect(route('contact.index'));

        $this->assertDatabaseCount('leads', 0);

        // Valid human submission
        $validResponse = $this->post(route('contact.store'), [
            'website_hp' => '',
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081272001234',
            'area' => 'Kedaton, Bandar Lampung',
            'problem_type' => 'WC / Kloset Mampet',
            'problem_notes' => 'WC lantai 1 lambat surut.',
        ]);

        $validResponse->assertRedirect(route('contact.index'));
        $validResponse->assertSessionHas('contact_success');
        $this->assertDatabaseHas('leads', [
            'customer_name' => 'Budi Santoso',
            'status' => 'baru',
            'lead_source' => 'website_form',
        ]);

        // 8 more valid/invalid POST requests hit 10/min total (2 already used above), 11th returns 429
        for ($i = 3; $i <= 10; $i++) {
            $this->post(route('contact.store'), [
                'website_hp' => 'skip-'.$i,
                'customer_name' => 'User '.$i,
                'customer_phone' => '081272001234',
                'area' => 'Kedaton, Bandar Lampung',
                'problem_type' => 'WC / Kloset Mampet',
            ]);
        }

        $this->post(route('contact.store'), [
            'customer_name' => 'Rate Limited User',
            'customer_phone' => '081272001234',
            'area' => 'Kedaton, Bandar Lampung',
            'problem_type' => 'WC / Kloset Mampet',
        ])->assertStatus(429);
    }

    public function test_admin_leads_module_filters_updates_and_prevents_csv_formula_injection(): void
    {
        $admin = User::factory()->create();
        $dangerousLead = Lead::factory()->create([
            'customer_name' => '=CMD("calc")',
            'customer_phone' => '+081299990000',
            'status' => 'baru',
            'area' => 'Metro Selatan, Kota Metro',
        ]);
        Lead::factory()->create([
            'customer_name' => 'Siti Rahma',
            'status' => 'terjadwal',
            'area' => 'Sukarame, Bandar Lampung',
        ]);

        $this->actingAs($admin);

        // Filter search
        $filtered = $this->get(route('admin.leads.index', ['status' => 'terjadwal']));
        $filtered->assertOk();
        $filtered->assertSee('Siti Rahma');
        $filtered->assertDontSee('=CMD');

        // Status update
        $this->patch(route('admin.leads.update', $dangerousLead), [
            'status' => 'menunggu_estimasi',
        ])->assertRedirect();

        $this->assertDatabaseHas('leads', [
            'id' => $dangerousLead->id,
            'status' => 'menunggu_estimasi',
        ]);

        // CSV Export escapes leading formula chars (=, +, -, @)
        $export = $this->get(route('admin.leads.export'));
        $export->assertOk();
        $csvContent = $export->streamedContent();
        $this->assertStringContainsString("'=CMD", $csvContent);
        $this->assertStringContainsString("'+081299990000", $csvContent);

        // Delete
        $this->delete(route('admin.leads.destroy', $dangerousLead))->assertRedirect();
        $this->assertDatabaseMissing('leads', ['id' => $dangerousLead->id]);
    }

    public function test_admin_articles_sanitizes_slugs_and_strips_xss_in_markdown_output(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);

        $response = $this->post(route('admin.articles.store'), [
            'title' => 'Cara Bersihkan Pipa',
            'slug' => 'Cara Bersihkan Pipa - Salin Judul - Copy 2',
            'excerpt' => 'Ringkasan penanganan aman tanpa bahan kimia keras.',
            'body_markdown' => "## Aman\n\n<script>alert(1)</script>\n\n[Klik](javascript:alert(1))",
            'topic_goal' => 'edukasi',
            'related_service_slug' => 'jasa-saluran-mampet',
            'related_area_slug' => 'bandar-lampung',
            'is_ai_illustration' => '1',
            'is_published' => '1',
        ]);

        $article = Article::firstOrFail();
        $response->assertRedirect(route('admin.articles.edit', $article));
        $this->assertSame('cara-bersihkan-pipa', $article->slug);

        $publicView = $this->get(route('articles.show', $article->slug));
        $publicView->assertOk();
        $publicView->assertDontSee('<script>alert(1)</script>', false);
        $publicView->assertDontSee('javascript:alert(1)', false);
        $publicView->assertSee('Ilustrasi edukasi (bukan foto lapangan)');
    }

    public function test_admin_documentation_consent_gate_blocks_unconsented_publish_and_revoke_hides_immediately(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        $this->actingAs($admin);

        // Reject SVG upload
        $svg = UploadedFile::fake()->create('evil.svg', 4, 'image/svg+xml');
        $this->post(route('admin.documentations.store'), [
            'title' => 'Upload SVG',
            'service_slug' => 'jasa-wc-mampet',
            'area_slug' => 'bandar-lampung',
            'district_label' => 'Kedaton, Bandar Lampung',
            'caption' => 'Percobaan SVG',
            'media' => $svg,
            'publish_action' => 'archive',
        ])->assertSessionHasErrors('media');
        $this->assertDatabaseCount('documentations', 0);

        // Block publish without customer consent
        $photoWithoutConsent = UploadedFile::fake()->image('wc-work.jpg', 800, 600);
        $this->post(route('admin.documentations.store'), [
            'title' => 'Penanganan WC Tanpa Izin',
            'service_slug' => 'jasa-wc-mampet',
            'area_slug' => 'bandar-lampung',
            'district_label' => 'Kedaton, Bandar Lampung',
            'caption' => 'Foto belum ada izin.',
            'media' => $photoWithoutConsent,
            'publish_action' => 'publish',
        ])->assertSessionHasErrors('has_customer_consent');
        $this->assertDatabaseCount('documentations', 0);

        // Archive without consent works and stays hidden from /dokumentasi
        $archivePhoto = UploadedFile::fake()->image('arsip-internal.jpg', 800, 600);
        $this->post(route('admin.documentations.store'), [
            'title' => 'Arsip Internal Dapur',
            'service_slug' => 'jasa-kitchen-sink-mampet',
            'area_slug' => 'metro',
            'district_label' => 'Metro Selatan, Kota Metro',
            'caption' => 'Arsip internal sebelum izin.',
            'media' => $archivePhoto,
            'publish_action' => 'archive',
        ])->assertRedirect(route('admin.documentations.index'));

        $this->get(route('documentations.index'))->assertDontSee('Arsip Internal Dapur');

        // Publish with consent shows publicly, then revoke hides immediately
        $consentedPhoto = UploadedFile::fake()->image('berizin-wc.png', 1000, 750);
        $this->post(route('admin.documentations.store'), [
            'title' => 'Penanganan WC Berizin',
            'service_slug' => 'jasa-wc-mampet',
            'area_slug' => 'bandar-lampung',
            'district_label' => 'Kedaton, Bandar Lampung',
            'caption' => 'Pembersihan mekanis selesai lancar.',
            'media' => $consentedPhoto,
            'has_customer_consent' => '1',
            'publish_action' => 'publish',
        ])->assertRedirect(route('admin.documentations.index'));

        $publishedDoc = Documentation::where('title', 'Penanganan WC Berizin')->firstOrFail();
        Storage::disk('public')->assertExists($publishedDoc->media_path);

        $this->get(route('documentations.index'))->assertSee('Penanganan WC Berizin');

        $this->patch(route('admin.documentations.revoke', $publishedDoc))->assertRedirect();
        $this->get(route('documentations.index'))->assertDontSee('Penanganan WC Berizin');
    }
}
