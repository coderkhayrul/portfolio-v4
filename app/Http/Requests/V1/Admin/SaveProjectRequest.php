<?php

declare(strict_types=1);

namespace App\Http\Requests\V1\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveProjectRequest extends FormRequest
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
        $project = $this->route('project');
        $id = is_object($project) ? $project->id : $project;

        return [
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:190', Rule::unique('projects', 'slug')->ignore($id)],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
            'tag_ids' => ['nullable', 'array'],
            'tag_ids.*' => ['integer', 'exists:tags,id'],
            'tag_names' => ['nullable', 'array'],
            'tag_names.*' => ['string', 'max:80'],
            'summary' => ['required', 'string', 'max:1000'],
            'overview' => ['nullable', 'string'],
            'challenge' => ['nullable', 'string'],
            'constraints_json' => ['nullable', 'array'],
            'constraints_json.*' => ['string', 'max:300'],
            'approach' => ['nullable', 'string'],
            'approach_json' => ['nullable', 'array'],
            'approach_json.*' => ['string', 'max:300'],
            'outcome' => ['nullable', 'string'],
            'architecture_json' => ['nullable', 'array'],
            'tech_stack_json' => ['nullable', 'array'],
            'highlights_json' => ['nullable', 'array'],
            'metrics_json' => ['nullable', 'array'],
            'learnings' => ['nullable', 'string'],
            'client' => ['nullable', 'string', 'max:120'],
            'role' => ['nullable', 'string', 'max:120'],
            'timeline' => ['nullable', 'string', 'max:80'],
            'team_size' => ['nullable', 'string', 'max:60'],
            'year' => ['nullable', 'string', 'max:10'],
            'live_url' => ['nullable', 'url', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'thumbnail' => ['nullable', 'string', 'max:255'],
            'cover' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:5120'],
            'thumb_tint' => ['nullable', 'string', 'max:30'],
            'gallery_json' => ['nullable', 'array'],
            'gallery_uploads' => ['nullable', 'array'],
            'gallery_uploads.*' => ['file', 'mimes:jpg,jpeg,png,webp,svg', 'max:5120'],
            'is_flagship' => ['sometimes', 'boolean'],
            'is_featured' => ['sometimes', 'boolean'],
            'show_home' => ['sometimes', 'boolean'],
            'status' => ['required', 'string', Rule::in(['draft', 'published', 'archived'])],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'focus_keyword' => ['nullable', 'string', 'max:120'],
            'canonical_url' => ['nullable', 'url', 'max:255'],
            'allow_indexing' => ['sometimes', 'boolean'],
        ];
    }
}
