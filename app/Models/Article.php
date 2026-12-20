<?php

namespace App\Models;

use Database\Factories\ArticleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'title',
    'slug',
    'excerpt',
    'quick_answer',
    'body_markdown',
    'body_html',
    'topic_goal',
    'category_id',
    'subcategory_id',
    'related_service_slug',
    'related_area_slug',
    'cover_image_path',
    'cover_alt',
    'is_ai_illustration',
    'meta_title',
    'meta_description',
    'focus_keyword',
    'faqs',
    'is_published',
    'is_featured',
    'views_count',
    'published_at',
])]
class Article extends Model
{
    /** @use HasFactory<ArticleFactory> */
    use HasFactory;

    /**
     * Mirror database defaults on unsaved instances.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_ai_illustration' => false,
        'is_published' => false,
        'is_featured' => false,
        'views_count' => 0,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category_id' => 'integer',
            'subcategory_id' => 'integer',
            'faqs' => 'array',
            'is_ai_illustration' => 'boolean',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'views_count' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<ArticleCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ArticleCategory::class, 'category_id');
    }

    /**
     * @return BelongsTo<ArticleSubcategory, $this>
     */
    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(ArticleSubcategory::class, 'subcategory_id');
    }

    public function resolvedQuickAnswer(): string
    {
        if ($this->quick_answer !== null && trim($this->quick_answer) !== '') {
            return trim($this->quick_answer);
        }

        return (string) $this->excerpt;
    }

    /**
     * Scope query to published articles whose publish timestamp has arrived.
     *
     * @param  Builder<Article>  $query
     * @return Builder<Article>
     */
    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
}
