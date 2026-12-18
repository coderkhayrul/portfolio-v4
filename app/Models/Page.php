<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'slug',
        'route_url',
        'title',
        'menu_label',
        'description',
        'template',
        'icon',
        'hero_badge',
        'hero_title',
        'hero_subtitle',
        'meta_title',
        'meta_description',
        'og_image',
        'focus_keyword',
        'canonical_url',
        'allow_indexing',
        'content_json',
        'sections_config',
        'content_blocks',
        'is_published',
        'show_in_header',
        'show_in_footer',
        'header_order',
        'is_active',
        'is_system_page',
        'is_front_page',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'content_json' => 'array',
            'sections_config' => 'array',
            'content_blocks' => 'array',
            'allow_indexing' => 'boolean',
            'is_published' => 'boolean',
            'show_in_header' => 'boolean',
            'show_in_footer' => 'boolean',
            'is_active' => 'boolean',
            'is_system_page' => 'boolean',
            'is_front_page' => 'boolean',
            'header_order' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function isSectionEnabled(string $key, bool $default = true): bool
    {
        $config = $this->sections_config;
        if (is_array($config) && array_key_exists($key, $config)) {
            return (bool) $config[$key];
        }

        $legacy = $this->content_json['sections_visible'] ?? null;
        $shortKey = str_starts_with($key, 'show_') ? substr($key, 5) : $key;
        if (is_array($legacy) && array_key_exists($shortKey, $legacy)) {
            return (bool) $legacy[$shortKey];
        }

        return $default;
    }

    public function resolvedUrl(): string
    {
        if (! empty($this->route_url)) {
            return str_starts_with($this->route_url, 'http') || str_starts_with($this->route_url, '/')
                ? $this->route_url
                : '/'.$this->route_url;
        }

        return $this->slug === 'home' ? '/' : '/page/'.$this->slug;
    }
}
