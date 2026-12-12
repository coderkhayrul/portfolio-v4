<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServicePlan extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'name',
        'subtitle',
        'price',
        'price_note',
        'is_popular',
        'features_json',
        'sort_order',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_popular' => 'boolean',
            'features_json' => 'array',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
