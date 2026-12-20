<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\CoverageArea;
use App\Models\Documentation;
use App\Models\Equipment;
use App\Models\Service;
use App\Models\User;
use App\Support\MediaOptimizer;
use Database\Seeders\LampungCoverageSeeder;
use Database\Seeders\ServiceAndEquipmentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPhotoUploadAndFormsTest extends TestCase
{
    use RefreshDatabase;

    public function test_media_optimizer_handles_12mp_phone_photos_and_resizes_to_1920px_webp(): void
    {
        Storage::fake('public');

        $photo = UploadedFile::fake()->image('kamera-hp-12mp.jpg', 4000, 3000);
        $stored = app(MediaOptimizer::class)->storeImage($photo, 'services');

        $this->assertSame(1920, $stored['width']);
        $this->assertSame(1440, $stored['height']);
        $this->assertStringEndsWith('.webp', $stored['path']);
        Storage::disk('public')->assertExists($stored['path']);
    }

    public function test_admin_photo_forms_render_live_preview_uploader_and_global_validation_errors(): void
    {
        $this->seed([
            LampungCoverageSeeder::class,
            ServiceAndEquipmentSeeder::class,
        ]);

        $admin = User::factory()->create();
        $service = Service::query()->firstOrFail();
        $equipment = Equipment::query()->firstOrFail();
        $area = CoverageArea::query()->cities()->firstOrFail();

        $this->actingAs($admin);

        foreach ([
            route('admin.services.edit', $service),
            route('admin.areas.edit', $area),
            route('admin.equipments.index'),
            route('admin.equipments.edit', $equipment),
            route('admin.documentations.index'),
            route('admin.articles.create'),
        ] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('data-image-uploader', false)
                ->assertSee('data-upload-preview', false);
        }

        // Invalid upload on services.edit must surface visible Indonesian error via global Admin layout
        $badFile = UploadedFile::fake()->create('dokumen.pdf', 50, 'application/pdf');
        $this->from(route('admin.services.edit', $service))
            ->followingRedirects()
            ->put(route('admin.services.update', $service), [
                'name' => $service->name,
                'short_name' => $service->short_name,
                'summary' => $service->summary,
                'ideal_for' => $service->ideal_for,
                'process_summary' => $service->process_summary,
                'symptoms_text' => implode("\n", $service->symptoms ?? ['Air lambat surut']),
                'image_file' => $badFile,
                'is_active' => '1',
            ])
            ->assertOk()
            ->assertSee('Format foto harus JPG, PNG, atau WebP.');
    }

    public function test_admin_can_upload_and_remove_photos_across_equipment_and_article_forms(): void
    {
        Storage::fake('public');
        $this->seed(ServiceAndEquipmentSeeder::class);

        $admin = User::factory()->create();
        $this->actingAs($admin);

        // Equipment create with photo
        $this->post(route('admin.equipments.store'), [
            'name' => 'Kabel Spiral Cadangan RIDGID',
            'category' => 'Aksesori Kabel',
            'short_description' => 'Kabel spiral cadangan untuk jalur pipa panjang.',
            'specs_text' => "Fleksibel\nTahan karat",
            'image_file' => UploadedFile::fake()->image('kabel-ridgid.png', 1600, 1000),
            'image_alt' => 'Kabel spiral cadangan',
        ])->assertRedirect(route('admin.equipments.index'));

        $equipment = Equipment::query()->where('name', 'Kabel Spiral Cadangan RIDGID')->firstOrFail();
        $this->assertNotNull($equipment->image_path);
        Storage::disk('public')->assertExists($equipment->image_path);

        // Article create with cover photo, then remove_cover_image on update
        $this->post(route('admin.articles.store'), [
            'title' => 'Tips Perawatan Pipa Dapur Lampung',
            'excerpt' => 'Langkah perawatan pipa dapur agar tidak tersumbat lemak.',
            'body_html' => '<h2>Rawat Rutin</h2><p>Gunakan saringan bak cuci piring.</p>',
            'cover_image' => UploadedFile::fake()->image('cover-dapur.jpg', 1200, 750),
            'cover_alt' => 'Ilustrasi perawatan pipa dapur',
            'is_published' => '1',
        ])->assertRedirect();

        $article = Article::query()->where('title', 'Tips Perawatan Pipa Dapur Lampung')->firstOrFail();
        $oldCover = $article->cover_image_path;
        $this->assertNotNull($oldCover);
        Storage::disk('public')->assertExists($oldCover);

        $this->put(route('admin.articles.update', $article), [
            'title' => $article->title,
            'excerpt' => $article->excerpt,
            'body_html' => $article->body_html,
            'remove_cover_image' => '1',
            'is_published' => '1',
        ])->assertRedirect(route('admin.articles.edit', $article));

        $article->refresh();
        $this->assertNull($article->cover_image_path);
        Storage::disk('public')->assertMissing($oldCover);
    }

    public function test_admin_can_edit_archived_documentation_replace_photo_and_publish_with_consent(): void
    {
        Storage::fake('public');
        $this->seed([
            LampungCoverageSeeder::class,
            ServiceAndEquipmentSeeder::class,
        ]);

        $admin = User::factory()->create();
        $this->actingAs($admin);

        // Save initial draft/archive without consent
        $this->post(route('admin.documentations.store'), [
            'title' => 'Draft Saluran Dapur Metro',
            'service_slug' => 'jasa-kitchen-sink-mampet',
            'area_slug' => 'metro',
            'district_label' => 'Metro Selatan, Kota Metro',
            'caption' => 'Menunggu izin pelanggan.',
            'media' => UploadedFile::fake()->image('draft-awal.jpg', 1000, 750),
            'publish_action' => 'archive',
        ])->assertRedirect(route('admin.documentations.index'));

        $doc = Documentation::query()->where('title', 'Draft Saluran Dapur Metro')->firstOrFail();
        $oldMediaPath = $doc->media_path;

        // Edit page renders with uploader and current draft data
        $this->get(route('admin.documentations.edit', $doc))
            ->assertOk()
            ->assertSee('Edit Dokumentasi Pekerjaan')
            ->assertSee('data-image-uploader', false);

        // Still blocks publish if consent remains unchecked
        $this->put(route('admin.documentations.update', $doc), [
            'title' => 'Draft Saluran Dapur Metro',
            'service_slug' => 'jasa-kitchen-sink-mampet',
            'area_slug' => 'metro',
            'district_label' => 'Metro Selatan, Kota Metro',
            'caption' => 'Belum dicentang izin.',
            'publish_action' => 'publish',
        ])->assertSessionHasErrors('has_customer_consent');

        // Edit metadata, replace photo, grant consent, and publish
        $this->put(route('admin.documentations.update', $doc), [
            'title' => 'Pembersihan Dapur Metro Berizin',
            'service_slug' => 'jasa-kitchen-sink-mampet',
            'area_slug' => 'metro',
            'district_label' => 'Metro Selatan, Kota Metro',
            'caption' => 'Pembersihan lemak tuntas dan pelanggan sudah menyetujui penayangan.',
            'media' => UploadedFile::fake()->image('foto-baru.png', 1200, 800),
            'has_customer_consent' => '1',
            'publish_action' => 'publish',
        ])->assertRedirect(route('admin.documentations.index'));

        $doc->refresh();
        $this->assertSame('Pembersihan Dapur Metro Berizin', $doc->title);
        $this->assertTrue($doc->has_customer_consent);
        $this->assertTrue($doc->is_published);
        $this->assertNotSame($oldMediaPath, $doc->media_path);
        Storage::disk('public')->assertMissing($oldMediaPath);
        Storage::disk('public')->assertExists($doc->media_path);

        $this->get(route('documentations.index'))
            ->assertOk()
            ->assertSee('Pembersihan Dapur Metro Berizin');
    }
}
