<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('article_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 120)->unique();
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('article_subcategories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('category_id')
                ->constrained('article_categories')
                ->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('slug', 140);
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->timestamps();

            $table->unique(['category_id', 'slug']);
        });

        Schema::table('articles', function (Blueprint $table): void {
            $table->foreignId('category_id')
                ->nullable()
                ->after('topic_goal')
                ->constrained('article_categories')
                ->nullOnDelete();
            $table->foreignId('subcategory_id')
                ->nullable()
                ->after('category_id')
                ->constrained('article_subcategories')
                ->nullOnDelete();
            $table->longText('body_html')->nullable()->after('body_markdown');
            $table->text('quick_answer')->nullable()->after('excerpt');
            $table->string('focus_keyword', 120)->nullable()->after('meta_description');
            $table->json('faqs')->nullable()->after('focus_keyword');
            $table->boolean('is_featured')->default(false)->after('is_published')->index();
            $table->unsignedInteger('views_count')->default(0)->after('is_featured');
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('subcategory_id');
            $table->dropConstrainedForeignId('category_id');
            $table->dropColumn([
                'body_html',
                'quick_answer',
                'focus_keyword',
                'faqs',
                'is_featured',
                'views_count',
            ]);
        });

        Schema::dropIfExists('article_subcategories');
        Schema::dropIfExists('article_categories');
    }
};
