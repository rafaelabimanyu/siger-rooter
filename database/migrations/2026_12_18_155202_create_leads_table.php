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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->timestamp('received_at')->useCurrent()->index();
            $table->string('customer_name', 120);
            $table->string('customer_phone', 32);
            $table->string('area', 120);
            $table->string('problem_type', 120);
            $table->text('problem_notes')->nullable();
            $table->string('lead_source', 32)->default('website_form')->index();
            $table->string('source_page')->nullable();
            $table->string('status', 32)->default('baru')->index();
            $table->text('estimate_note')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->text('outcome_note')->nullable();
            $table->text('follow_up_note')->nullable();
            $table->timestamps();

            $table->index(['status', 'received_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
