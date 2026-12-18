<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ErrorPage extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'badge_text',
        'title',
        'description',
        'primary_btn_text',
        'primary_btn_url',
        'secondary_btn_text',
        'secondary_btn_url',
        'show_search',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'code' => 'integer',
            'show_search' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
