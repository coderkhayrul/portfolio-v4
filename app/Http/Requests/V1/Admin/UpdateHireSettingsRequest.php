<?php

declare(strict_types=1);

namespace App\Http\Requests\V1\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHireSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'hire_status_text' => ['nullable', 'string', 'max:180'],
            'hire_is_available' => ['sometimes', 'boolean'],
            'hire_hero_title' => ['nullable', 'string', 'max:180'],
            'hire_hero_subtitle' => ['nullable', 'string', 'max:500'],
            'hire_response_time' => ['nullable', 'string', 'max:60'],
            'hire_booking_url' => ['nullable', 'url', 'max:255'],
            'hire_faqs_json' => ['nullable', 'array'],
            'hire_faqs_json.*.question' => ['required_with:hire_faqs_json', 'string', 'max:255'],
            'hire_faqs_json.*.answer' => ['required_with:hire_faqs_json', 'string', 'max:2000'],
        ];
    }
}
