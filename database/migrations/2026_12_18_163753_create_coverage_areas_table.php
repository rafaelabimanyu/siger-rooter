<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coverage_areas', function (Blueprint $table): void {
            $table->id();
            $table->string('slug_key', 190)->unique();
            $table->string('type', 20)->index();
            $table->string('city_slug', 100)->index();
            $table->string('city_name', 120);
            $table->string('district_slug', 120)->nullable()->index();
            $table->string('district_name', 120)->nullable();
            $table->unsignedTinyInteger('zone')->default(2)->index();
            $table->string('eta_label', 120)->nullable();
            $table->boolean('is_base')->default(false);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_indexable')->default(false);
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('hero_image_path')->nullable();
            $table->string('hero_image_alt')->nullable();
            $table->text('summary')->nullable();
            $table->text('intro')->nullable();
            $table->text('local_profile')->nullable();
            $table->json('local_challenges')->nullable();
            $table->json('faqs')->nullable();
            $table->string('meta_title', 70)->nullable();
            $table->string('meta_description', 170)->nullable();
            $table->string('focus_keyword', 120)->nullable();
            $table->timestamps();

            $table->index(['city_slug', 'type']);
            $table->index(['is_active', 'is_indexable']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coverage_areas');
    }
};
