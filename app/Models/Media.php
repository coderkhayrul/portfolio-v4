<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'file_name',
        'file_path',
        'folder',
        'disk',
        'mime_type',
        'file_size',
        'alt_text',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
        ];
    }
}
