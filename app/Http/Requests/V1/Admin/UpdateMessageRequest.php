<?php

declare(strict_types=1);

namespace App\Http\Requests\V1\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMessageRequest extends FormRequest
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
            'is_read' => ['sometimes', 'boolean'],
            'is_starred' => ['sometimes', 'boolean'],
            'folder' => ['sometimes', 'string', Rule::in(['inbox', 'archived', 'spam', 'trash'])],
            'lead_status' => ['sometimes', 'string', Rule::in(['New', 'In progress', 'Won', 'Lost'])],
            'label' => ['nullable', 'string', 'max:60'],
        ];
    }
}
