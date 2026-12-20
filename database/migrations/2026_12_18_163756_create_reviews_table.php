<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table): void {
            $table->id();
            $table->string('customer_name', 120);
            $table->string('area_city_slug', 100)->nullable()->index();
            $table->string('area_district_slug', 120)->nullable()->index();
            $table->string('area_label', 160);
            $table->string('service_slug', 120)->nullable()->index();
            $table->unsignedTinyInteger('rating');
            $table->text('comment');
            $table->string('source', 40)->default('google_maps');
            $table->date('reviewed_at')->nullable();
            $table->boolean('is_verified')->default(true);
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();

            $table->index(['is_published', 'area_city_slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
