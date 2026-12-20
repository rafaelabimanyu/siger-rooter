<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('documentations', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('service_slug', 64)->index();
            $table->string('area_slug', 64)->index();
            $table->string('district_label', 120);
            $table->string('media_type', 32)->default('photo');
            $table->string('media_path');
            $table->unsignedSmallInteger('media_width');
            $table->unsignedSmallInteger('media_height');
            $table->text('caption');
            $table->boolean('has_customer_consent')->default(false)->index();
            $table->boolean('is_ai_illustration')->default(false);
            $table->date('worked_at')->nullable();
            $table->boolean('is_published')->default(false)->index();
            $table->timestamps();

            $table->index(['is_published', 'has_customer_consent', 'worked_at'], 'docs_pub_consent_worked_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documentations');
    }
};
