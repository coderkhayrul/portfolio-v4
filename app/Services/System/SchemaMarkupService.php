<?php

declare(strict_types=1);

namespace App\Services\System;

use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;

class SchemaMarkupService
{
    public function __construct(
        private readonly SettingService $settings,
    ) {}

    /**
     * Build JSON-LD schema blocks for the current page.
     *
     * @return array<int, array<string, mixed>>
     */
    public function buildForRequest(?Page $page = null, ?Post $post = null, ?Project $project = null): array
    {
        $settings = $this->settings->keyValueMap();
        $siteUrl = rtrim((string) ($settings['site_url'] ?? url('/')), '/');
        $siteName = (string) ($settings['site_name'] ?? 'khayrul.dev');
        $ownerName = (string) ($settings['seo_schema_name'] ?? $settings['owner_name'] ?? 'Khayrul Islam Shanto');
        $businessName = (string) ($settings['business_name'] ?? $ownerName);
        $jobTitle = (string) ($settings['seo_schema_job'] ?? $settings['role_title'] ?? 'Web Engineer & Laravel Team Lead');
        $email = (string) ($settings['contact_email'] ?? 'hello@khayrul.dev');
        $telephone = (string) ($settings['whatsapp_number'] ?? $settings['contact_phone'] ?? '+8801835061968');
        $ogPath = (string) ($settings['seo_og_image'] ?? 'assets/frontend/img/profile.svg');
        $imageUrl = asset($ogPath);
        $sameAs = $this->resolveSameAsUrls($settings);

        $schemas = [];

        $isHome = request()->routeIs('home') || ($page?->slug === 'home');
        $isContact = request()->routeIs('contact') || ($page?->slug === 'contact');
        $isHire = request()->routeIs('hire-me') || ($page?->slug === 'hire-me');

        if ($isHome || $isContact || $isHire) {
            $schemas[] = $this->websiteSchema($siteUrl, $siteName, $ownerName);
            $schemas[] = $this->professionalServiceSchema($settings, $siteUrl, $businessName, $imageUrl, $telephone, $email, $sameAs);
            $schemas[] = $this->personSchema($siteUrl, $ownerName, $jobTitle, $imageUrl, $email, $telephone, $sameAs);
        }

        if (! $isHome) {
            $breadcrumbs = $this->buildBreadcrumbs($siteUrl, $page, $post, $project);
            if (count($breadcrumbs) > 1) {
                $schemas[] = [
                    '@context' => 'https://schema.org',
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => $breadcrumbs,
                ];
            }
        }

        if ($post !== null) {
            $schemas[] = $this->blogPostingSchema($post, $siteUrl, $ownerName, $businessName, $imageUrl);
        }

        if ($project !== null) {
            $schemas[] = $this->projectSchema($project, $siteUrl, $ownerName);
        }

        return $schemas;
    }

    /**
     * @return array<string, mixed>
     */
    private function websiteSchema(string $siteUrl, string $siteName, string $ownerName): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => $siteUrl.'/#website',
            'url' => $siteUrl.'/',
            'name' => $siteName,
            'alternateName' => $ownerName,
            'inLanguage' => 'en',
        ];
    }

    /**
     * @param  array<string, string|null>  $settings
     * @param  array<int, string>  $sameAs
     * @return array<string, mixed>
     */
    private function professionalServiceSchema(
        array $settings,
        string $siteUrl,
        string $businessName,
        string $imageUrl,
        string $telephone,
        string $email,
        array $sameAs,
    ): array {
        $street = (string) ($settings['business_street'] ?? 'Shukrabad');
        $city = (string) ($settings['business_city'] ?? 'Dhaka');
        $postalCode = (string) ($settings['business_postal_code'] ?? '1208');
        $country = (string) ($settings['business_country'] ?? 'BD');
        $lat = $settings['business_latitude'] ?? '23.7516';
        $lng = $settings['business_longitude'] ?? '90.3765';
        $mapsUrl = trim((string) ($settings['google_maps_url'] ?? ''));
        $areasRaw = (string) ($settings['business_service_areas'] ?? 'Bangladesh, Dhaka, Araihazar, Narayanganj, United States, United Kingdom, Germany');
        $areas = array_values(array_filter(array_map('trim', explode(',', $areasRaw))));

        $serviceItems = Service::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['title', 'short_desc'])
            ->map(fn (Service $service): array => [
                '@type' => 'Offer',
                'itemOffered' => [
                    '@type' => 'Service',
                    'name' => $service->title,
                    'description' => $service->short_desc,
                ],
            ])->all();

        if ($serviceItems === []) {
            $serviceItems = [
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Website Development']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Custom Application Development']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'E-Commerce & Software Development']],
            ];
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'ProfessionalService',
            '@id' => $siteUrl.'/#business',
            'name' => $businessName,
            'description' => (string) ($settings['seo_default_description'] ?? $settings['bio_short'] ?? 'Website Designer & Laravel Web Engineer'),
            'url' => $siteUrl.'/',
            'image' => $imageUrl,
            'telephone' => $telephone,
            'email' => $email,
            'priceRange' => '$$',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $street,
                'addressLocality' => $city,
                'postalCode' => $postalCode,
                'addressCountry' => $country,
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => is_numeric($lat) ? (float) $lat : 23.7516,
                'longitude' => is_numeric($lng) ? (float) $lng : 90.3765,
            ],
            'openingHoursSpecification' => [
                [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                    'opens' => '00:00',
                    'closes' => '23:59',
                ],
            ],
            'areaServed' => array_map(fn (string $area): array => [
                '@type' => 'Place',
                'name' => $area,
            ], $areas),
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Web & Software Engineering Services',
                'itemListElement' => $serviceItems,
            ],
            'sameAs' => $sameAs,
        ];

        if ($mapsUrl !== '') {
            $schema['hasMap'] = $mapsUrl;
        }

        return $schema;
    }

    /**
     * @param  array<int, string>  $sameAs
     * @return array<string, mixed>
     */
    private function personSchema(
        string $siteUrl,
        string $ownerName,
        string $jobTitle,
        string $imageUrl,
        string $email,
        string $telephone,
        array $sameAs,
    ): array {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            '@id' => $siteUrl.'/#person',
            'name' => $ownerName,
            'jobTitle' => $jobTitle,
            'url' => $siteUrl.'/',
            'image' => $imageUrl,
            'email' => 'mailto:'.$email,
            'telephone' => $telephone,
            'knowsAbout' => [
                'Laravel',
                'PHP 8.4',
                'Software Architecture',
                'E-Commerce Development',
                'REST API Development',
                'MySQL',
                'Redis',
                'Vue.js',
                'Bootstrap 5',
                'Ubuntu Server Deployment',
            ],
            'sameAs' => $sameAs,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function blogPostingSchema(
        Post $post,
        string $siteUrl,
        string $ownerName,
        string $businessName,
        string $defaultImageUrl,
    ): array {
        $url = ! empty($post->canonical_url) ? $post->canonical_url : route('blog.show', $post->slug);
        $image = ! empty($post->cover_image) ? asset($post->cover_image) : $defaultImageUrl;

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $post->meta_title ?: $post->title,
            'description' => $post->meta_description ?: $post->excerpt,
            'image' => [$image],
            'datePublished' => ($post->published_at ?? $post->created_at)?->toAtomString(),
            'dateModified' => ($post->updated_at ?? $post->published_at ?? $post->created_at)?->toAtomString(),
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $url,
            ],
            'author' => [
                '@type' => 'Person',
                'name' => $ownerName,
                'url' => $siteUrl.'/',
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => $businessName,
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => $defaultImageUrl,
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function projectSchema(Project $project, string $siteUrl, string $ownerName): array
    {
        $url = ! empty($project->canonical_url) ? $project->canonical_url : route('projects.show', $project->slug);
        $image = ! empty($project->thumbnail) ? asset($project->thumbnail) : asset('assets/frontend/img/profile.svg');
        $keywords = is_array($project->tech_stack_json) ? implode(', ', $project->tech_stack_json) : '';

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'SoftwareApplication',
            'name' => $project->title,
            'description' => $project->meta_description ?: $project->summary,
            'url' => $url,
            'image' => $image,
            'applicationCategory' => $project->category?->name ?? 'WebApplication',
            'operatingSystem' => 'Web',
            'author' => [
                '@type' => 'Person',
                'name' => $ownerName,
                'url' => $siteUrl.'/',
            ],
        ];

        if ($keywords !== '') {
            $schema['keywords'] = $keywords;
        }

        if (! empty($project->year)) {
            $schema['datePublished'] = (string) $project->year;
        }

        return $schema;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildBreadcrumbs(string $siteUrl, ?Page $page, ?Post $post, ?Project $project): array
    {
        $items = [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Home',
                'item' => $siteUrl.'/',
            ],
        ];

        if ($post !== null) {
            $items[] = [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => 'Blog',
                'item' => route('blog.index'),
            ];
            $items[] = [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => $post->title,
                'item' => route('blog.show', $post->slug),
            ];

            return $items;
        }

        if ($project !== null) {
            $items[] = [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => 'Projects',
                'item' => route('projects.index'),
            ];
            $items[] = [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => $project->title,
                'item' => route('projects.show', $project->slug),
            ];

            return $items;
        }

        if ($page !== null && $page->slug !== 'home') {
            $items[] = [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => $page->title,
                'item' => url()->current(),
            ];
        }

        return $items;
    }

    /**
     * @param  array<string, string|null>  $settings
     * @return array<int, string>
     */
    private function resolveSameAsUrls(array $settings): array
    {
        $raw = trim((string) ($settings['seo_schema_same'] ?? ''));
        $lines = $raw !== '' ? preg_split('/\r?\n/', $raw) ?: [] : [];

        $urls = array_map('trim', $lines);

        if ($urls === []) {
            $urls = array_filter([
                $settings['facebook_url'] ?? 'https://www.facebook.com/coderkhayrul',
                $settings['linkedin_url'] ?? 'https://www.linkedin.com/in/coderkhayrul/',
                $settings['x_url'] ?? 'https://x.com/coderkhayrul',
                $settings['github_url'] ?? 'https://github.com/coderkhayrul',
                'https://wa.me/01835061968',
            ]);
        }

        return array_values(array_unique(array_filter($urls)));
    }
}
