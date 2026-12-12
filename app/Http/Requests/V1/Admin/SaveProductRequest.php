<?php

declare(strict_types=1);

namespace App\Http\Requests\V1\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveProductRequest extends FormRequest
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
        $product = $this->route('product');
        $id = is_object($product) ? $product->id : $product;

        return [
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:160', Rule::unique('digital_products', 'slug')->ignore($id)],
            'short_desc' => ['required', 'string', 'max:500'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'old_price' => ['nullable', 'numeric', 'min:0'],
            'thumbnail' => ['nullable', 'string', 'max:255'],
            'thumb_tint' => ['nullable', 'string', 'max:30'],
            'badge_text' => ['nullable', 'string', 'max:40'],
            'demo_url' => ['nullable', 'url', 'max:255'],
            'tags_json' => ['nullable', 'array'],
            'tags_json.*' => ['string', 'max:50'],
            'status' => ['required', 'string', Rule::in(['coming_soon', 'published', 'draft'])],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
