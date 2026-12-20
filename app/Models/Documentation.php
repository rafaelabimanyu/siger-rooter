<?php

namespace App\Models;

use Database\Factories\DocumentationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'service_slug',
    'area_slug',
    'district_label',
    'media_type',
    'media_path',
    'media_width',
    'media_height',
    'caption',
    'has_customer_consent',
    'is_ai_illustration',
    'worked_at',
    'is_published',
])]
class Documentation extends Model
{
    /** @use HasFactory<DocumentationFactory> */
    use HasFactory;

    /**
     * Mirror safe consent-first defaults on unsaved instances.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'has_customer_consent' => false,
        'is_published' => false,
        'is_ai_illustration' => false,
        'media_type' => 'photo',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'media_width' => 'integer',
            'media_height' => 'integer',
            'has_customer_consent' => 'boolean',
            'is_ai_illustration' => 'boolean',
            'worked_at' => 'date',
            'is_published' => 'boolean',
        ];
    }

    /**
     * Scope query to records explicitly consented by the customer and published.
     *
     * @param  Builder<Documentation>  $query
     * @return Builder<Documentation>
     */
    #[Scope]
    protected function publiclyVisible(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->where('has_customer_consent', true);
    }
}
