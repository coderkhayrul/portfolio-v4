<?php

declare(strict_types=1);

namespace App\Http\Requests\V1\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SavePostRequest extends FormRequest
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
        $post = $this->route('post');
        $id = is_object($post) ? $post->id : $post;

        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:210', Rule::unique('posts', 'slug')->ignore($id)],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
            'tag_ids' => ['nullable', 'array'],
            'tag_ids.*' => ['integer', 'exists:tags,id'],
            'excerpt' => ['required', 'string', 'max:1000'],
            'content' => ['required', 'string'],
            'cover_image' => ['nullable', 'string', 'max:255'],
            'cover_tint' => ['nullable', 'string', 'max:30'],
            'read_time' => ['nullable', 'integer', 'min:1', 'max:120'],
            'is_featured' => ['sometimes', 'boolean'],
            'status' => ['required', 'string', Rule::in(['draft', 'scheduled', 'published'])],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
