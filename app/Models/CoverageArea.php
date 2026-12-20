<?php

namespace App\Models;

use Database\Factories\CoverageAreaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'slug_key',
    'type',
    'city_slug',
    'city_name',
    'district_slug',
    'district_name',
    'zone',
    'eta_label',
    'is_base',
    'is_active',
    'is_indexable',
    'latitude',
    'longitude',
    'hero_image_path',
    'hero_image_alt',
    'summary',
    'intro',
    'local_profile',
    'local_challenges',
    'faqs',
    'meta_title',
    'meta_description',
    'focus_keyword',
])]
class CoverageArea extends Model
{
    /** @use HasFactory<CoverageAreaFactory> */
    use HasFactory;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'zone' => 2,
        'is_base' => false,
        'is_active' => true,
        'is_indexable' => false,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'zone' => 'integer',
            'is_base' => 'boolean',
            'is_active' => 'boolean',
            'is_indexable' => 'boolean',
            'latitude' => 'float',
            'longitude' => 'float',
            'local_challenges' => 'array',
            'faqs' => 'array',
        ];
    }

    public function isCity(): bool
    {
        return $this->type === 'city';
    }

    public function isDistrict(): bool
    {
        return $this->type === 'district';
    }

    public function displayName(): string
    {
        return $this->isDistrict() && $this->district_name !== null
            ? $this->district_name.', '.$this->city_name
            : $this->city_name;
    }

    public function shortLocationName(): string
    {
        return $this->isDistrict() && $this->district_name !== null
            ? $this->district_name
            : $this->city_name;
    }

    public function resolvedEta(): string
    {
        if ($this->eta_label !== null && trim($this->eta_label) !== '') {
            return trim($this->eta_label);
        }

        return (string) config("siger.eta_zones.{$this->zone}.eta", 'Penjadwalan hari sama / terdekat via WA');
    }

    public function resolvedZoneLabel(): string
    {
        return (string) config("siger.eta_zones.{$this->zone}.label", 'Zona Lampung');
    }

    public function resolvedHeroImageUrl(?self $parentCity = null): ?string
    {
        if ($this->hero_image_path !== null && $this->hero_image_path !== '') {
            return asset('storage/'.ltrim($this->hero_image_path, '/'));
        }

        if ($parentCity !== null && $parentCity->hero_image_path !== null && $parentCity->hero_image_path !== '') {
            return asset('storage/'.ltrim($parentCity->hero_image_path, '/'));
        }

        return null;
    }

    public function publicUrl(): string
    {
        if ($this->isDistrict() && $this->district_slug !== null) {
            return route('areas.district', [
                'city' => $this->city_slug,
                'district' => $this->district_slug,
            ]);
        }

        return route('areas.city', ['city' => $this->city_slug]);
    }

    /**
     * @param  Builder<CoverageArea>  $query
     * @return Builder<CoverageArea>
     */
    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @param  Builder<CoverageArea>  $query
     * @return Builder<CoverageArea>
     */
    #[Scope]
    protected function cities(Builder $query): Builder
    {
        return $query->where('type', 'city');
    }

    /**
     * @param  Builder<CoverageArea>  $query
     * @return Builder<CoverageArea>
     */
    #[Scope]
    protected function districts(Builder $query): Builder
    {
        return $query->where('type', 'district');
    }

    /**
     * @param  Builder<CoverageArea>  $query
     * @return Builder<CoverageArea>
     */
    #[Scope]
    protected function indexable(Builder $query): Builder
    {
        return $query->where('is_active', true)->where('is_indexable', true);
    }
}
