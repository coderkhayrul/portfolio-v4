<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class HireInquiry extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'company_name',
        'engagement_type',
        'service_needed',
        'budget_range',
        'timeline',
        'project_brief',
        'attachment_path',
        'status',
        'replied_at',
        'admin_notes',
        'ip_address',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'replied_at' => 'datetime',
        ];
    }

    public function replies(): MorphMany
    {
        return $this->morphMany(MessageReply::class, 'repliable')->latest();
    }
}
