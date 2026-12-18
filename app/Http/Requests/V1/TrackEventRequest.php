<?php

declare(strict_types=1);

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TrackEventRequest extends FormRequest
{
    public const array ALLOWED_EVENTS = [
        'cv_download',
        'project_view',
        'contact_submit',
        'hire_me_click',
        'whatsapp_click',
    ];

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'event' => ['required', 'string', Rule::in(self::ALLOWED_EVENTS)],
            'path' => ['nullable', 'string', 'max:255'],
            'label' => ['nullable', 'string', 'max:180'],
            'meta' => ['nullable', 'array'],
        ];
    }
}
