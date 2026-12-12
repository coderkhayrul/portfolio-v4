<?php

declare(strict_types=1);

namespace App\Http\Requests\V1\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveSkillRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:80'],
            'group' => ['required', 'string', Rule::in(['frontend', 'backend', 'server'])],
            'icon_class' => ['nullable', 'string', 'max:80'],
            'icon_color' => ['nullable', 'string', 'max:30'],
            'proficiency' => ['required', 'integer', 'min:1', 'max:100'],
            'is_primary' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
