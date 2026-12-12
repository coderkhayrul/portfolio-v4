<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    /** @var array<int, string> */
    protected $fillable = [
        'name',
        'group',
        'icon_class',
        'icon_color',
        'proficiency',
        'is_primary',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'proficiency' => 'integer',
            'is_primary' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
