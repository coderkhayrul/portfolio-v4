<?php

declare(strict_types=1);

namespace App\Http\Requests\V1\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateErrorPageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'badge_text' => ['required', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:1000'],
            'primary_btn_text' => ['required', 'string', 'max:80'],
            'primary_btn_url' => ['required', 'string', 'max:255'],
            'secondary_btn_text' => ['nullable', 'string', 'max:80'],
            'secondary_btn_url' => ['nullable', 'string', 'max:255'],
            'show_search' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
