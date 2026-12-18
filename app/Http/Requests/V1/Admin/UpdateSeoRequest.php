<?php

declare(strict_types=1);

namespace App\Http\Requests\V1\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSeoRequest extends FormRequest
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
            'seo_default_title' => ['nullable', 'string', 'max:180'],
            'seo_default_description' => ['nullable', 'string', 'max:500'],
            'seo_title_template' => ['nullable', 'string', 'max:120'],
            'seo_site_name' => ['nullable', 'string', 'max:100'],
            'seo_twitter_card' => ['nullable', 'string', 'max:40'],
            'seo_twitter_user' => ['nullable', 'string', 'max:80'],
            'seo_og_image' => ['nullable', 'string', 'max:255'],
            'seo_google_verify' => ['nullable', 'string', 'max:150'],
            'seo_bing_verify' => ['nullable', 'string', 'max:150'],
            'seo_ga4' => ['nullable', 'string', 'max:60'],
            'seo_ga4_enabled' => ['sometimes', 'boolean'],
            'seo_fb_pixel' => ['nullable', 'string', 'max:60'],
            'seo_schema_name' => ['nullable', 'string', 'max:120'],
            'seo_schema_job' => ['nullable', 'string', 'max:180'],
            'seo_schema_same' => ['nullable', 'string', 'max:2000'],
            'business_name' => ['nullable', 'string', 'max:150'],
            'business_type' => ['nullable', 'string', 'max:100'],
            'business_street' => ['nullable', 'string', 'max:180'],
            'business_city' => ['nullable', 'string', 'max:100'],
            'business_postal_code' => ['nullable', 'string', 'max:30'],
            'business_country' => ['nullable', 'string', 'max:10'],
            'business_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'business_longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'google_maps_url' => ['nullable', 'url', 'max:500'],
            'google_place_id' => ['nullable', 'string', 'max:150'],
            'business_opening_hours' => ['nullable', 'string', 'max:100'],
            'business_service_areas' => ['nullable', 'string', 'max:500'],
            'seo_robots_txt' => ['nullable', 'string', 'max:4000'],
            'seo_sitemap_pages' => ['sometimes', 'boolean'],
            'seo_sitemap_projects' => ['sometimes', 'boolean'],
            'seo_sitemap_posts' => ['sometimes', 'boolean'],
            'seo_sitemap_categories' => ['sometimes', 'boolean'],
            'seo_sitemap_products' => ['sometimes', 'boolean'],
            'pages' => ['nullable', 'array'],
            'pages.*.slug' => ['required_with:pages', 'string', 'exists:pages,slug'],
            'pages.*.meta_title' => ['nullable', 'string', 'max:180'],
            'pages.*.meta_description' => ['nullable', 'string', 'max:500'],
            'pages.*.focus_keyword' => ['nullable', 'string', 'max:120'],
            'pages.*.canonical_url' => ['nullable', 'url', 'max:255'],
            'pages.*.allow_indexing' => ['sometimes', 'boolean'],
            'posts' => ['nullable', 'array'],
            'posts.*.slug' => ['required_with:posts', 'string', 'exists:posts,slug'],
            'posts.*.meta_title' => ['nullable', 'string', 'max:180'],
            'posts.*.meta_description' => ['nullable', 'string', 'max:500'],
            'posts.*.focus_keyword' => ['nullable', 'string', 'max:120'],
            'posts.*.canonical_url' => ['nullable', 'url', 'max:255'],
            'posts.*.allow_indexing' => ['sometimes', 'boolean'],
            'projects' => ['nullable', 'array'],
            'projects.*.slug' => ['required_with:projects', 'string', 'exists:projects,slug'],
            'projects.*.meta_title' => ['nullable', 'string', 'max:180'],
            'projects.*.meta_description' => ['nullable', 'string', 'max:500'],
            'projects.*.focus_keyword' => ['nullable', 'string', 'max:120'],
            'projects.*.canonical_url' => ['nullable', 'url', 'max:255'],
            'projects.*.allow_indexing' => ['sometimes', 'boolean'],
        ];
    }
}
