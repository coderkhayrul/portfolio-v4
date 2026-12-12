<?php

declare(strict_types=1);

namespace App\Http\Requests\V1\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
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
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,svg,pdf', 'max:5120'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'directory' => ['nullable', 'string', 'in:media,projects,blog,cv,products,profile,documents'],
            'folder' => ['nullable', 'string', 'in:Projects,Blog,Products,Profile,Documents,Uploads'],
        ];
    }
}
