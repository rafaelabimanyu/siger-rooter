<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('whatsapp_clicks', function (Blueprint $table): void {
            $table->id();
            $table->string('cta_slot', 64)->index();
            $table->string('page_path', 180)->index();
            $table->string('service_slug', 80)->nullable()->index();
            $table->string('area_slug', 80)->nullable()->index();
            $table->timestamp('clicked_at')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('whatsapp_clicks');
    }
};
