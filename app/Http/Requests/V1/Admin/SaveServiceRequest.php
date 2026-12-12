<?php

declare(strict_types=1);

namespace App\Http\Requests\V1\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveServiceRequest extends FormRequest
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
        $service = $this->route('service');
        $id = is_object($service) ? $service->id : $service;

        return [
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:160', Rule::unique('services', 'slug')->ignore($id)],
            'short_desc' => ['required', 'string', 'max:500'],
            'full_desc' => ['nullable', 'string'],
            'icon' => ['required', 'string', 'max:80'],
            'cover_image' => ['nullable', 'string', 'max:255'],
            'cover' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:5120'],
            'features' => ['nullable', 'array'],
            'features.*' => ['string', 'max:255'],
            'deliverables_json' => ['nullable', 'array'],
            'deliverables_json.*' => ['string', 'max:255'],
            'tech_json' => ['nullable', 'array'],
            'tech_json.*' => ['string', 'max:100'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'price_unit' => ['nullable', 'string', 'max:40'],
            'price_label' => ['nullable', 'string', 'max:60'],
            'hide_price' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
            'show_home' => ['sometimes', 'boolean'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:500'],
        ];
    }
}
