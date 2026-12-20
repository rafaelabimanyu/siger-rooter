<?php

namespace App\Models;

use Database\Factories\ReviewFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'customer_name',
    'area_city_slug',
    'area_district_slug',
    'area_label',
    'service_slug',
    'rating',
    'comment',
    'source',
    'reviewed_at',
    'is_verified',
    'is_published',
])]
class Review extends Model
{
    /** @use HasFactory<ReviewFactory> */
    use HasFactory;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'rating' => 5,
        'source' => 'google_maps',
        'is_verified' => true,
        'is_published' => true,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'reviewed_at' => 'date',
            'is_verified' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function sourceLabel(): string
    {
        return match ($this->source) {
            'google_maps' => 'Google Maps',
            'whatsapp' => 'WhatsApp Terverifikasi',
            'langsung' => 'Ulasan Langsung',
            default => 'Pelanggan Terverifikasi',
        };
    }

    /**
     * @param  Builder<Review>  $query
     * @return Builder<Review>
     */
    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
