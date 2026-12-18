<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
        'admin_notes',
        'ip_address',
    ];
}
