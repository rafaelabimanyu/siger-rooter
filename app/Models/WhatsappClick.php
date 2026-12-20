<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappClick extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'cta_slot',
        'page_path',
        'service_slug',
        'area_slug',
        'clicked_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'clicked_at' => 'datetime',
        ];
    }
}
