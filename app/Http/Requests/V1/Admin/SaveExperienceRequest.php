<?php

declare(strict_types=1);

namespace App\Http\Requests\V1\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveExperienceRequest extends FormRequest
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
            'role' => ['required', 'string', 'max:150'],
            'company' => ['required', 'string', 'max:150'],
            'employment_type' => ['nullable', 'string', Rule::in(['Full-time', 'Part-time', 'Contract', 'Freelance', 'Internship'])],
            'period' => ['nullable', 'string', 'max:80'],
            'start_date' => ['nullable', 'string', 'max:20'],
            'end_date' => ['nullable', 'string', 'max:20'],
            'location' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'highlights_json' => ['nullable', 'array'],
            'highlights_json.*' => ['string', 'max:300'],
            'tags_json' => ['nullable', 'array'],
            'tags_json.*' => ['string', 'max:60'],
            'is_current' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
