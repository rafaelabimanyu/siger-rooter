<?php

namespace App\Models;

use Database\Factories\LeadFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'received_at',
    'customer_name',
    'customer_phone',
    'area',
    'problem_type',
    'problem_notes',
    'lead_source',
    'source_page',
    'status',
    'estimate_note',
    'scheduled_at',
    'outcome_note',
    'follow_up_note',
])]
class Lead extends Model
{
    /** @use HasFactory<LeadFactory> */
    use HasFactory;

    /**
     * Mirror database defaults on unsaved instances.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'baru',
        'lead_source' => 'website_form',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'received_at' => 'datetime',
            'scheduled_at' => 'datetime',
        ];
    }

    /**
     * Scope query to leads matching the given pipeline status.
     *
     * @param  Builder<Lead>  $query
     * @return Builder<Lead>
     */
    #[Scope]
    protected function withStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }
}
