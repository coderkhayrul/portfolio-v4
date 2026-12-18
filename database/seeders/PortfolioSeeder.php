<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\AdminNotification;
use App\Models\Category;
use App\Models\Comment;
use App\Models\DigitalProduct;
use App\Models\Experience;
use App\Models\Faq;
use App\Models\GithubRepo;
use App\Models\Media;
use App\Models\Message;
use App\Models\NewsletterCampaign;
use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\Redirect;
use App\Models\Service;
use App\Models\ServicePlan;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\Subscriber;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $admin = $this->seedAdminUser();
        $this->seedSettings();
        $this->seedPages();
        $this->seedServices();
        $this->seedServicePlansAndFaqs();
        [$projectCategories, $postCategories, $tags] = $this->seedCategoriesAndTags();
        $this->seedProjects($projectCategories, $tags);
        $firstPost = $this->seedPostsAndComments($postCategories, $tags);
        $this->seedExperiences();
        $this->seedSkills();
        $this->seedGithubRepos();
        $this->seedDigitalProducts();
        $this->seedEngagementAndSystem($admin, $firstPost);
        $this->seedRedirectsAndCampaigns($firstPost);

        Cache::forget('portfolio_home_cache');
        Cache::forget('site_settings_cache');
        Cache::forget('portfolio_sitemap_cache');
    }

    private function seedAdminUser(): User
    {
        return User::updateOrCreate(
            ['email' => 'hello@khayrul.dev'],
            [
                'name' => 'Khayrul Islam Shanto',
                'job_title' => 'Web Engineer & Laravel Team Lead',
                'avatar' => 'assets/frontend/img/profile.svg',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
    }

    private function seedSettings(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'khayrul.dev', 'group' => 'identity', 'type' => 'string'],
            ['key' => 'site_url', 'value' => 'https://khayrul.dev', 'group' => 'identity', 'type' => 'url'],
            ['key' => 'owner_name', 'value' => 'Khayrul Islam Shanto', 'group' => 'identity', 'type' => 'string'],
            ['key' => 'role_title', 'value' => 'Web Engineer & Laravel Team Lead', 'group' => 'identity', 'type' => 'string'],
            ['key' => 'availability_text', 'value' => 'Available for projects · Remote · Dhaka, GMT+6', 'group' => 'identity', 'type' => 'string'],
            ['key' => 'show_availability', 'value' => '1', 'group' => 'identity', 'type' => 'boolean'],
            ['key' => 'bio_short', 'value' => 'Web Engineer & Laravel Team Lead building custom software, websites and e-commerce solutions that scale.', 'group' => 'identity', 'type' => 'text'],
            ['key' => 'site_logo', 'value' => 'assets/frontend/img/profile.svg', 'group' => 'identity', 'type' => 'string'],
            ['key' => 'site_favicon', 'value' => 'assets/frontend/img/profile.svg', 'group' => 'identity', 'type' => 'string'],
            ['key' => 'cv_path', 'value' => '', 'group' => 'identity', 'type' => 'string'],
            ['key' => 'footer_copyright', 'value' => '© 2026 Khayrul Islam Shanto · Built with Laravel 13 & Bootstrap 5.3', 'group' => 'identity', 'type' => 'string'],

            ['key' => 'default_theme', 'value' => 'dark', 'group' => 'theme', 'type' => 'string'],
            ['key' => 'accent_color', 'value' => '#c6f432', 'group' => 'theme', 'type' => 'color'],
            ['key' => 'accent_secondary', 'value' => '#38bdf8', 'group' => 'theme', 'type' => 'color'],
            ['key' => 'bg_dark', 'value' => '#060b16', 'group' => 'theme', 'type' => 'color'],
            ['key' => 'bg_dark_alt', 'value' => '#0a1222', 'group' => 'theme', 'type' => 'color'],
            ['key' => 'card_dark', 'value' => '#0d1629', 'group' => 'theme', 'type' => 'color'],

            ['key' => 'contact_email', 'value' => 'hello@khayrul.dev', 'group' => 'contact', 'type' => 'email'],
            ['key' => 'contact_to', 'value' => 'hello@khayrul.dev', 'group' => 'contact', 'type' => 'email'],
            ['key' => 'contact_phone', 'value' => '01835-061968', 'group' => 'contact', 'type' => 'string'],
            ['key' => 'whatsapp_number', 'value' => '+8801835061968', 'group' => 'contact', 'type' => 'string'],
            ['key' => 'location', 'value' => 'Araihazar, Dhaka, Bangladesh', 'group' => 'contact', 'type' => 'string'],
            ['key' => 'notify_message', 'value' => '1', 'group' => 'notifications', 'type' => 'boolean'],
            ['key' => 'notify_comment', 'value' => '1', 'group' => 'notifications', 'type' => 'boolean'],
            ['key' => 'notify_subscriber', 'value' => '1', 'group' => 'notifications', 'type' => 'boolean'],
            ['key' => 'maintenance_mode', 'value' => '0', 'group' => 'system', 'type' => 'boolean'],

            ['key' => 'github_username', 'value' => 'coderkhayrul', 'group' => 'social', 'type' => 'string'],
            ['key' => 'github_url', 'value' => 'https://github.com/coderkhayrul', 'group' => 'social', 'type' => 'url'],
            ['key' => 'linkedin_url', 'value' => 'https://linkedin.com/in/coderkhayrul', 'group' => 'social', 'type' => 'url'],
            ['key' => 'facebook_url', 'value' => 'https://facebook.com/coderkhayrul', 'group' => 'social', 'type' => 'url'],
            ['key' => 'x_url', 'value' => 'https://x.com/coderkhayrul', 'group' => 'social', 'type' => 'url'],

            ['key' => 'years_experience', 'value' => '5+', 'group' => 'stats', 'type' => 'string'],
            ['key' => 'projects_delivered', 'value' => '50+', 'group' => 'stats', 'type' => 'string'],
            ['key' => 'companies_count', 'value' => '4', 'group' => 'stats', 'type' => 'string'],
            ['key' => 'happy_clients', 'value' => '30+', 'group' => 'stats', 'type' => 'string'],

            ['key' => 'github_max_repos', 'value' => '6', 'group' => 'github', 'type' => 'integer'],
            ['key' => 'github_sort_by', 'value' => 'stars', 'group' => 'github', 'type' => 'string'],
            ['key' => 'github_show_stars', 'value' => '1', 'group' => 'github', 'type' => 'boolean'],
            ['key' => 'github_auto_sync', 'value' => '0', 'group' => 'github', 'type' => 'boolean'],

            ['key' => 'shop_enabled', 'value' => '1', 'group' => 'shop', 'type' => 'boolean'],
            ['key' => 'shop_currency', 'value' => 'USD', 'group' => 'shop', 'type' => 'string'],
            ['key' => 'comments_enabled', 'value' => '1', 'group' => 'blog', 'type' => 'boolean'],
            ['key' => 'comments_moderate', 'value' => '1', 'group' => 'blog', 'type' => 'boolean'],

            ['key' => 'seo_site_name', 'value' => 'Khayrul Islam Shanto', 'group' => 'seo', 'type' => 'string'],
            ['key' => 'seo_title_template', 'value' => '{title} — khayrul.dev', 'group' => 'seo', 'type' => 'string'],
            ['key' => 'seo_default_title', 'value' => 'Khayrul Islam Shanto — Web Engineer & Laravel Team Lead', 'group' => 'seo', 'type' => 'string'],
            ['key' => 'seo_default_description', 'value' => 'Khayrul Islam Shanto — Web Engineer, Laravel expert, software architecture and e-commerce specialist. Custom software, websites and e-commerce solutions.', 'group' => 'seo', 'type' => 'text'],
            ['key' => 'seo_og_image', 'value' => 'assets/frontend/img/profile.svg', 'group' => 'seo', 'type' => 'string'],
            ['key' => 'seo_twitter_card', 'value' => 'summary_large_image', 'group' => 'seo', 'type' => 'string'],
            ['key' => 'seo_twitter_user', 'value' => '@coderkhayrul', 'group' => 'seo', 'type' => 'string'],
            ['key' => 'seo_schema_name', 'value' => 'Khayrul Islam Shanto', 'group' => 'seo', 'type' => 'string'],
            ['key' => 'seo_schema_job', 'value' => 'Web Engineer & Laravel Team Lead', 'group' => 'seo', 'type' => 'string'],
            ['key' => 'seo_schema_same', 'value' => "https://www.facebook.com/coderkhayrul\nhttps://www.linkedin.com/in/coderkhayrul/\nhttps://x.com/coderkhayrul\nhttps://wa.me/01835061968\nhttps://github.com/coderkhayrul", 'group' => 'seo', 'type' => 'text'],
            ['key' => 'seo_ga4_enabled', 'value' => '0', 'group' => 'seo', 'type' => 'boolean'],
            ['key' => 'business_name', 'value' => 'Khayrul Islam Shanto', 'group' => 'seo', 'type' => 'string'],
            ['key' => 'business_type', 'value' => 'ProfessionalService', 'group' => 'seo', 'type' => 'string'],
            ['key' => 'business_street', 'value' => 'Shukrabad', 'group' => 'seo', 'type' => 'string'],
            ['key' => 'business_city', 'value' => 'Dhaka', 'group' => 'seo', 'type' => 'string'],
            ['key' => 'business_postal_code', 'value' => '1208', 'group' => 'seo', 'type' => 'string'],
            ['key' => 'business_country', 'value' => 'BD', 'group' => 'seo', 'type' => 'string'],
            ['key' => 'business_latitude', 'value' => '23.7516', 'group' => 'seo', 'type' => 'string'],
            ['key' => 'business_longitude', 'value' => '90.3765', 'group' => 'seo', 'type' => 'string'],
            ['key' => 'google_maps_url', 'value' => '', 'group' => 'seo', 'type' => 'url'],
            ['key' => 'google_place_id', 'value' => '', 'group' => 'seo', 'type' => 'string'],
            ['key' => 'business_opening_hours', 'value' => 'Mo-Su 00:00-23:59', 'group' => 'seo', 'type' => 'string'],
            ['key' => 'business_service_areas', 'value' => 'Bangladesh, Dhaka, Araihazar, Narayanganj, United States, United Kingdom, Germany', 'group' => 'seo', 'type' => 'text'],
            ['key' => 'seo_robots_txt', 'value' => "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /login\nDisallow: /api\nDisallow: /storage/private\n\nSitemap: https://khayrul.dev/sitemap.xml", 'group' => 'seo', 'type' => 'text'],
            ['key' => 'seo_sitemap_pages', 'value' => '1', 'group' => 'seo', 'type' => 'boolean'],
            ['key' => 'seo_sitemap_projects', 'value' => '1', 'group' => 'seo', 'type' => 'boolean'],
            ['key' => 'seo_sitemap_posts', 'value' => '1', 'group' => 'seo', 'type' => 'boolean'],
            ['key' => 'seo_sitemap_categories', 'value' => '1', 'group' => 'seo', 'type' => 'boolean'],
            ['key' => 'seo_sitemap_products', 'value' => '1', 'group' => 'seo', 'type' => 'boolean'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }

    private function seedPages(): void
    {
        $pages = [
            [
                'slug' => 'home',
                'title' => 'Home',
                'template' => 'landing',
                'icon' => 'fa-solid fa-house',
                'focus_keyword' => 'laravel web engineer',
                'canonical_url' => 'https://khayrul.dev/',
                'allow_indexing' => true,
                'is_front_page' => true,
                'sort_order' => 1,
                'meta_title' => 'Khayrul Islam Shanto — Web Engineer & Laravel Team Lead',
                'meta_description' => 'Khayrul Islam Shanto — Web Engineer, Laravel expert, software architecture and e-commerce specialist. Custom software, websites and e-commerce solutions.',
                'content_json' => [
                    'hero_heading' => 'Khayrul Islam Shanto',
                    'hero_summary' => 'Web Engineer & Laravel Team Lead building scalable e-commerce marketplaces, ERP/POS business software and high-speed web apps.',
                    'hero_roles' => ['Team Lead', 'Laravel Engineer', 'Software Architect', 'E-Commerce Expert', 'Full-Stack Developer'],
                    'about_heading' => 'Engineering clean systems that run real businesses.',
                    'cta_heading' => 'Need a Laravel team lead for your next product?',
                    'sections_visible' => [
                        'hero' => true,
                        'about' => true,
                        'services' => true,
                        'skills' => true,
                        'experience' => true,
                        'projects' => true,
                        'github' => true,
                        'products' => true,
                        'blog' => true,
                        'contact' => true,
                    ],
                ],
                'is_published' => true,
            ],
            [
                'slug' => 'about',
                'title' => 'About',
                'template' => 'about',
                'icon' => 'fa-regular fa-user',
                'focus_keyword' => 'khayrul islam shanto developer',
                'canonical_url' => 'https://khayrul.dev/about',
                'allow_indexing' => true,
                'is_front_page' => false,
                'sort_order' => 2,
                'meta_title' => 'About — Khayrul Islam Shanto | Web Engineer & Laravel Team Lead',
                'meta_description' => 'About Khayrul Islam Shanto — Web Engineer, Laravel expert, software architecture and e-commerce specialist based in Araihazar, Dhaka.',
                'content_json' => [
                    'location' => 'Araihazar, Dhaka, Bangladesh',
                    'languages' => 'Bangla, English',
                    'now_focus' => 'Leading the dev team & designing scalable Laravel architecture',
                ],
                'is_published' => true,
            ],
            [
                'slug' => 'services',
                'title' => 'Services',
                'template' => 'services',
                'icon' => 'fa-solid fa-layer-group',
                'focus_keyword' => 'laravel development services',
                'canonical_url' => 'https://khayrul.dev/services',
                'allow_indexing' => true,
                'is_front_page' => false,
                'sort_order' => 3,
                'meta_title' => 'Services — Khayrul Islam Shanto | Web Design, Laravel Development & E-Commerce',
                'meta_description' => 'End-to-end Laravel web development, custom ERP/POS applications, e-commerce platforms, and Ubuntu server deployment.',
                'content_json' => [
                    'reply_time' => '< 24h',
                    'currency_note' => 'prices in USD · local (BDT) pricing available on request',
                ],
                'is_published' => true,
            ],
            [
                'slug' => 'projects',
                'title' => 'Projects',
                'template' => 'archive',
                'icon' => 'fa-solid fa-folder-open',
                'focus_keyword' => 'laravel ecommerce portfolio',
                'canonical_url' => 'https://khayrul.dev/projects',
                'allow_indexing' => true,
                'is_front_page' => false,
                'sort_order' => 4,
                'meta_title' => 'Projects — Khayrul Islam Shanto | Laravel & E-Commerce Portfolio',
                'meta_description' => 'E-commerce platforms, custom business applications, websites and open-source tools built by Khayrul Islam Shanto.',
                'content_json' => [
                    'showcased_count' => 12,
                ],
                'is_published' => true,
            ],
            [
                'slug' => 'blog',
                'title' => 'Blog',
                'template' => 'blog',
                'icon' => 'fa-solid fa-pen-nib',
                'focus_keyword' => 'laravel engineering blog',
                'canonical_url' => 'https://khayrul.dev/blog',
                'allow_indexing' => true,
                'is_front_page' => false,
                'sort_order' => 5,
                'meta_title' => 'Blog — Khayrul Islam Shanto | Laravel, Architecture & E-Commerce',
                'meta_description' => 'Practical articles on Laravel, software architecture, e-commerce and running apps in production.',
                'content_json' => [
                    'terminal_prompt' => 'ls ./notes --sort=latest',
                ],
                'is_published' => true,
            ],
            [
                'slug' => 'shop',
                'title' => 'Digital Products',
                'template' => 'shop',
                'icon' => 'fa-solid fa-bag-shopping',
                'focus_keyword' => 'laravel admin starter kit',
                'canonical_url' => 'https://khayrul.dev/shop',
                'allow_indexing' => true,
                'is_front_page' => false,
                'sort_order' => 6,
                'meta_title' => 'Digital Products & Shop — Khayrul Islam Shanto',
                'meta_description' => 'Ready-made Laravel starter kits, e-commerce scripts, POS & inventory tools, and Bootstrap UI templates.',
                'content_json' => [
                    'status_note' => 'Scripts, templates and starter kits — launching soon.',
                ],
                'is_published' => true,
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(['slug' => $page['slug']], $page);
        }
    }

    private function seedServices(): void
    {
        $services = [
            [
                'title' => 'Web Designing',
                'slug' => 'web-design',
                'short_desc' => 'Modern, responsive and conversion-focused UI that looks great on every screen.',
                'full_desc' => 'Clean layouts with clear typography, strong visual hierarchy and a mobile-first approach, so your visitors understand your business quickly and take action.',
                'icon' => 'fa-solid fa-pen-ruler',
                'features' => ['Responsive design for mobile, tablet & desktop', 'Landing pages & business websites', 'UI kits built with Bootstrap or Tailwind', 'Speed-friendly, SEO-ready markup', 'Redesign of existing websites'],
                'deliverables_json' => ['Figma / HTML design', 'Responsive pages', 'Source files'],
                'tech_json' => ['HTML5', 'CSS3', 'Bootstrap', 'Tailwind'],
                'price' => 150.00,
                'price_unit' => 'project',
                'hide_price' => false,
                'price_label' => '$150',
                'show_home' => true,
                'cover_image' => 'assets/frontend/img/projects/corporate-website.svg',
                'meta_title' => 'Web Designing Services — Khayrul Islam Shanto',
                'meta_description' => 'Modern responsive UI design built with Bootstrap 5 and Tailwind CSS.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Web Development',
                'slug' => 'web-development',
                'short_desc' => 'Fast, secure and SEO-friendly websites built on Laravel with clean, maintainable code.',
                'full_desc' => 'From a business website with an admin panel to a full web application, built with Laravel best practices — structured code, proper validation and security by default.',
                'icon' => 'fa-solid fa-code',
                'features' => ['Laravel websites with admin dashboard', 'Content management (CMS) & blog', 'REST API development & integration', 'Multi-language & SEO setup', 'Third-party API integrations'],
                'deliverables_json' => ['Full source code', 'Admin panel', 'Documentation'],
                'tech_json' => ['Laravel', 'PHP', 'MySQL', 'Vue.js'],
                'price' => 400.00,
                'price_unit' => 'project',
                'hide_price' => false,
                'price_label' => '$400',
                'show_home' => true,
                'cover_image' => 'assets/frontend/img/projects/real-estate-portal.svg',
                'meta_title' => 'Laravel Web Development — Khayrul Islam Shanto',
                'meta_description' => 'Custom Laravel websites, admin panels, CMS and REST APIs.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Custom Application',
                'slug' => 'custom-application',
                'short_desc' => 'Tailor-made business software — ERP, POS, CRM, inventory and accounting systems.',
                'full_desc' => 'Starting with your real business process, designing the database and architecture, then building software that removes manual work and provides clear reports.',
                'icon' => 'fa-solid fa-cubes',
                'features' => ['Software architecture & database design', 'Inventory, POS & accounting systems', 'HR, payroll & CRM modules', 'Role & permission management', 'Reports, exports & automation'],
                'deliverables_json' => ['Requirement analysis', 'Working software', 'Training & handover'],
                'tech_json' => ['Laravel', 'MySQL', 'jQuery', 'Ajax'],
                'price' => 800.00,
                'price_unit' => 'project',
                'hide_price' => false,
                'price_label' => '$800',
                'show_home' => true,
                'cover_image' => 'assets/frontend/img/projects/erp-dashboard.svg',
                'meta_title' => 'Custom ERP, POS & Business Applications — Khayrul Islam Shanto',
                'meta_description' => 'Tailor-made Laravel ERP, POS, CRM, inventory and accounting software.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'E-Commerce Solutions',
                'slug' => 'ecommerce',
                'short_desc' => 'Complete online stores with payment gateways, courier integration and order management.',
                'full_desc' => 'Fast mobile-first online stores and multi-vendor marketplaces ready to handle real orders, stock, payment gateways and courier APIs without errors.',
                'icon' => 'fa-solid fa-cart-shopping',
                'features' => ['Single-vendor & multi-vendor stores', 'Payment gateway integration', 'Courier API & order tracking', 'Inventory, coupons & campaigns', 'Sales & vendor reports'],
                'deliverables_json' => ['Online store', 'Admin & vendor panels', 'Payment setup'],
                'tech_json' => ['Laravel', 'Vue.js', 'Redis', 'Payments'],
                'price' => 700.00,
                'price_unit' => 'project',
                'hide_price' => false,
                'price_label' => '$700',
                'show_home' => true,
                'cover_image' => 'assets/frontend/img/projects/multi-vendor-marketplace.svg',
                'meta_title' => 'Laravel E-Commerce & Multi-Vendor Solutions — Khayrul Islam Shanto',
                'meta_description' => 'Single-vendor and multi-vendor e-commerce platforms with payment & courier APIs.',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Server & Deployment',
                'slug' => 'server-deployment',
                'short_desc' => 'Production-ready deployment on Ubuntu, DigitalOcean, Linode and AWS with SSL & Cloudflare.',
                'full_desc' => 'Secure, fast Ubuntu server provisioning for Laravel applications with Nginx, PHP-FPM, MySQL tuning, SSL, Cloudflare CDN, Supervisor queue workers and automated backups.',
                'icon' => 'fa-solid fa-server',
                'features' => ['VPS setup & security hardening', 'Nginx, PHP-FPM & MySQL tuning', 'SSL, DNS & Cloudflare CDN', 'Queue workers & scheduled jobs', 'Automated backups & monitoring'],
                'deliverables_json' => ['Live server', 'SSL & domain setup', 'Deploy guide'],
                'tech_json' => ['Ubuntu', 'DigitalOcean', 'AWS', 'Cloudflare'],
                'price' => 80.00,
                'price_unit' => 'server',
                'hide_price' => false,
                'price_label' => '$80',
                'show_home' => true,
                'cover_image' => 'assets/frontend/img/blog/deploy-laravel-ubuntu.svg',
                'meta_title' => 'Ubuntu Server Provisioning & Laravel Deployment — Khayrul Islam Shanto',
                'meta_description' => 'Production deployment with Nginx, PHP-FPM, SSL, Cloudflare and Supervisor.',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'title' => 'Maintenance & Support',
                'slug' => 'maintenance',
                'short_desc' => 'Bug fixes, performance tuning, upgrades and ongoing support for your existing apps.',
                'full_desc' => 'Ongoing maintenance for Laravel projects — bug fixing, query optimisation, version upgrades, security patches and monthly support plans.',
                'icon' => 'fa-solid fa-screwdriver-wrench',
                'features' => ['Bug fixing & code review', 'Speed & query optimisation', 'Laravel / PHP version upgrades', 'Security patches & backups', 'Monthly support plans'],
                'deliverables_json' => ['Fixes & updates', 'Monthly report', 'Priority support'],
                'tech_json' => ['Laravel', 'PHP', 'Git', 'Performance'],
                'price' => 50.00,
                'price_unit' => 'month',
                'hide_price' => false,
                'price_label' => '$50/mo',
                'show_home' => true,
                'cover_image' => 'assets/frontend/img/blog/laravel-queues-production.svg',
                'meta_title' => 'Laravel Maintenance & Support Plans — Khayrul Islam Shanto',
                'meta_description' => 'Ongoing bug fixes, performance optimization and security updates.',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['slug' => $service['slug']], $service);
        }
    }

    private function seedServicePlansAndFaqs(): void
    {
        $plans = [
            [
                'name' => 'Starter Website',
                'subtitle' => 'Ideal for personal brands, landing pages & small businesses',
                'price' => '$299',
                'price_note' => 'one-time · 1–2 weeks',
                'is_popular' => false,
                'features_json' => [
                    'Responsive Bootstrap 5 / custom UI',
                    'Laravel CMS & dynamic contact form',
                    'On-page SEO & OpenGraph setup',
                    'Ubuntu VPS / Cloudflare deployment',
                ],
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Business & E-Commerce',
                'subtitle' => 'Most requested for online stores & custom Laravel web apps',
                'price' => '$799',
                'price_note' => 'starting · 3–5 weeks',
                'is_popular' => true,
                'features_json' => [
                    'Full Laravel architecture & admin panel',
                    'Payment gateway & courier API integration',
                    'Inventory, coupons, invoices & reports',
                    'Redis caching, queue workers & 30-day support',
                ],
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Enterprise / Team Lead',
                'subtitle' => 'Multi-vendor marketplaces, ERP/POS or monthly engineering retainer',
                'price' => 'Custom',
                'price_note' => 'project or monthly retainer',
                'is_popular' => false,
                'features_json' => [
                    'System architecture & database modeling',
                    'Multi-vendor / multi-branch ERP & POS',
                    'REST API for mobile apps & Vue frontends',
                    'Dedicated server hardening & priority SLA',
                ],
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($plans as $plan) {
            ServicePlan::updateOrCreate(['name' => $plan['name']], $plan);
        }

        $faqs = [
            [
                'question' => 'How do we get started and what do payments look like?',
                'answer' => 'We begin with a short discovery call or written brief to lock scope and timeline. Standard milestone billing is 40% kickoff, 40% staging demo, and 20% upon production launch.',
                'group' => 'services',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'question' => 'Do you support Bangladeshi payment gateways and courier APIs?',
                'answer' => 'Yes — I regularly integrate SSLCommerz, bKash, Nagad, Stripe, and courier APIs including Steadfast, Pathao, and RedX with webhook verification and tracking.',
                'group' => 'services',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'question' => 'Will I own the full source code and server infrastructure?',
                'answer' => '100%. Every project is delivered cleanly to your Git repository and deployed on your DigitalOcean, Linode, or AWS server with documentation and handover training.',
                'group' => 'services',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'question' => 'Are you available for remote team-lead roles or agency retainers?',
                'answer' => 'Yes. Alongside fixed-scope builds, I work with product teams as a Laravel Team Lead / Architect for code reviews, system design, and production delivery.',
                'group' => 'about',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(['question' => $faq['question']], $faq);
        }
    }

    /**
     * @return array{0: array<string, Category>, 1: array<string, Category>, 2: array<string, Tag>}
     */
    private function seedCategoriesAndTags(): array
    {
        $projectCatDefs = [
            'ecommerce' => ['name' => 'E-Commerce', 'slug' => 'e-commerce', 'type' => 'project', 'color' => '#c6f432', 'sort_order' => 1],
            'app' => ['name' => 'Custom App', 'slug' => 'custom-app', 'type' => 'project', 'color' => '#38bdf8', 'sort_order' => 2],
            'web' => ['name' => 'Website', 'slug' => 'website', 'type' => 'project', 'color' => '#f59e0b', 'sort_order' => 3],
            'oss' => ['name' => 'Open Source', 'slug' => 'open-source', 'type' => 'project', 'color' => '#a78bfa', 'sort_order' => 4],
        ];

        $projectCategories = [];
        foreach ($projectCatDefs as $key => $cat) {
            $projectCategories[$key] = Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        $postCatDefs = [
            'laravel' => ['name' => 'Laravel', 'slug' => 'laravel', 'type' => 'post', 'color' => '#ff2d20', 'sort_order' => 1],
            'ecommerce' => ['name' => 'E-Commerce', 'slug' => 'post-e-commerce', 'type' => 'post', 'color' => '#c6f432', 'sort_order' => 2],
            'devops' => ['name' => 'DevOps', 'slug' => 'devops', 'type' => 'post', 'color' => '#38bdf8', 'sort_order' => 3],
            'database' => ['name' => 'Database', 'slug' => 'database', 'type' => 'post', 'color' => '#f59e0b', 'sort_order' => 4],
            'frontend' => ['name' => 'Frontend', 'slug' => 'frontend', 'type' => 'post', 'color' => '#fb7185', 'sort_order' => 5],
            'career' => ['name' => 'Career', 'slug' => 'career', 'type' => 'post', 'color' => '#34d399', 'sort_order' => 6],
        ];

        $postCategories = [];
        foreach ($postCatDefs as $key => $cat) {
            $postCategories[$key] = Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        $tagNames = [
            'Laravel', 'PHP', 'MySQL', 'Redis', 'Vue.js', 'Bootstrap', 'Tailwind',
            'jQuery', 'Ajax', 'Nginx', 'Architecture', 'Performance', 'Security',
            'E-Commerce', 'DevOps', 'REST API', 'Open Source', 'CleanCode',
        ];

        $tags = [];
        foreach ($tagNames as $name) {
            $slug = Str::slug($name);
            $tags[$name] = Tag::updateOrCreate(['slug' => $slug], ['name' => $name, 'slug' => $slug]);
        }

        return [$projectCategories, $postCategories, $tags];
    }

    /**
     * @param  array<string, Category>  $projectCategories
     * @param  array<string, Tag>  $tags
     */
    private function seedProjects(array $projectCategories, array $tags): void
    {
        $projects = [
            [
                'title' => 'Multi-Vendor E-Commerce Platform',
                'slug' => 'multi-vendor-marketplace',
                'cat_key' => 'ecommerce',
                'summary' => 'A complete marketplace where multiple sellers manage their own stores, products and orders from a single platform.',
                'overview' => 'Built from the ground up in Laravel to support 120+ active merchants, real-time stock locking, split sub-orders, automated commission ledgers, and live courier tracking.',
                'challenge' => 'The existing single-vendor store could not support multiple sellers. Orders, stock and payouts were managed manually in spreadsheets, causing overselling, slow payout calculations, and no real-time vendor visibility.',
                'constraints_json' => [
                    'Launch ahead of the peak Eid shopping campaign within 4 months',
                    'Zero oversold inventory during simultaneous flash-sale checkouts',
                    'Separate vendor sub-order status & commission settlement per seller',
                ],
                'approach' => 'Split the system into Catalog, Orders, Vendors, Payments and Shipping modules using a service layer, database transactions with row locking at checkout, automated commission & payout jobs, Redis caching, and Cloudflare CDN.',
                'approach_json' => [
                    'Modular service & repository layer isolating catalog, checkout, vendor payouts & shipping',
                    'Pessimistic row locking (`lockForUpdate`) inside `DB::transaction()` for atomic stock deduction',
                    'Supervisor queue workers processing IPN callbacks, invoices & courier webhook events',
                    'Redis catalog caching + Cloudflare CDN edge rules cutting page load time by 3x',
                ],
                'outcome' => 'Launched on time before the festive season with automated vendor payouts, real-time analytics, 3x faster page loads, and zero oversold orders.',
                'learnings' => 'Splitting parent customer orders into vendor sub-orders at checkout kept refunds, shipping labels, and payout ledgers clean without complex reconciliation scripts.',
                'architecture_json' => [
                    ['layer' => 'client', 'items' => ['Storefront', 'Vendor Panel', 'Admin Panel']],
                    ['layer' => 'edge', 'items' => ['Cloudflare CDN', 'SSL', 'Nginx']],
                    ['layer' => 'app', 'items' => ['Laravel', 'Services', 'Repositories', 'REST API']],
                    ['layer' => 'data', 'items' => ['MySQL', 'Redis Cache', 'Queue Workers']],
                    ['layer' => 'external', 'items' => ['Payment Gateway', 'Courier API', 'SMS / Email']],
                ],
                'tech_stack_json' => ['Laravel', 'MySQL', 'Vue.js', 'Bootstrap', 'Redis'],
                'highlights_json' => [
                    'Vendor dashboard with commission & payout system',
                    'Payment gateway & courier API integration',
                    'Inventory, coupons, reports & role permissions',
                ],
                'metrics_json' => [
                    ['label' => 'Active vendors', 'value' => '120+'],
                    ['label' => 'Products', 'value' => '10k+'],
                    ['label' => 'Faster pages', 'value' => '3x'],
                    ['label' => 'Oversold orders', 'value' => '0'],
                ],
                'client' => 'Retail Company',
                'role' => 'Architect & Lead Dev',
                'team_size' => '4 Engineers',
                'timeline' => '4 Months',
                'year' => '2025',
                'live_url' => 'https://khayrul.dev/projects/multi-vendor-marketplace',
                'github_url' => 'https://github.com/coderkhayrul',
                'thumbnail' => 'assets/frontend/img/projects/multi-vendor-marketplace.svg',
                'thumb_tint' => 't-lime',
                'gallery_json' => [
                    ['label' => 'Admin Dashboard', 'src' => 'assets/frontend/img/projects/gallery-dashboard.svg', 'tint' => 't-lime', 'icon' => 'fa-gauge-high', 'path' => '/admin'],
                    ['label' => 'Vendor Panel', 'src' => 'assets/frontend/img/projects/gallery-vendor.svg', 'tint' => 't-sky', 'icon' => 'fa-store', 'path' => '/vendor'],
                    ['label' => 'Storefront', 'src' => 'assets/frontend/img/projects/gallery-storefront.svg', 'tint' => 't-rose', 'icon' => 'fa-bag-shopping', 'path' => '/'],
                    ['label' => 'Checkout', 'src' => 'assets/frontend/img/projects/gallery-checkout.svg', 'tint' => 't-violet', 'icon' => 'fa-credit-card', 'path' => '/checkout'],
                    ['label' => 'Order Tracking', 'src' => 'assets/frontend/img/projects/gallery-orders.svg', 'tint' => 't-amber', 'icon' => 'fa-truck-fast', 'path' => '/orders'],
                ],
                'is_flagship' => true,
                'is_featured' => true,
                'show_home' => true,
                'status' => 'published',
                'meta_title' => 'Multi-Vendor E-Commerce Platform Case Study — Khayrul Islam Shanto',
                'meta_description' => 'Laravel & Vue.js multi-vendor marketplace serving 120+ sellers and 10k+ SKUs with row-locked inventory and automated payouts.',
                'allow_indexing' => true,
                'sort_order' => 1,
                'tags' => ['Laravel', 'MySQL', 'Vue.js', 'Bootstrap', 'Redis', 'E-Commerce'],
            ],
            [
                'title' => 'Customer Ledger & Accounting',
                'slug' => 'customer-ledger-accounting',
                'cat_key' => 'app',
                'summary' => 'Customer due tracking, payments, invoices and printable ledger statements for small businesses.',
                'client' => 'Distribution Business',
                'role' => 'Lead Developer',
                'timeline' => '2 Months',
                'year' => '2026',
                'thumbnail' => 'assets/frontend/img/projects/customer-ledger.svg',
                'thumb_tint' => 't-sky',
                'tech_stack_json' => ['Laravel', 'jQuery', 'Ajax'],
                'is_flagship' => false,
                'is_featured' => true,
                'status' => 'published',
                'sort_order' => 2,
                'tags' => ['Laravel', 'jQuery', 'Ajax'],
            ],
            [
                'title' => 'Inventory & POS System',
                'slug' => 'inventory-pos-system',
                'cat_key' => 'app',
                'summary' => 'Point-of-sale with barcode, stock control, purchase, sales, customer ledger and detailed reporting.',
                'client' => 'Retail Chain',
                'role' => 'Full-Stack Architect',
                'timeline' => '3 Months',
                'year' => '2025',
                'thumbnail' => 'assets/frontend/img/projects/inventory-pos.svg',
                'thumb_tint' => 't-violet',
                'tech_stack_json' => ['Laravel', 'Bootstrap', 'MySQL', 'jQuery', 'Ajax'],
                'is_flagship' => false,
                'is_featured' => true,
                'status' => 'published',
                'sort_order' => 3,
                'tags' => ['Laravel', 'Bootstrap', 'MySQL', 'jQuery', 'Ajax'],
            ],
            [
                'title' => 'Fashion Online Store',
                'slug' => 'fashion-online-store',
                'cat_key' => 'ecommerce',
                'summary' => 'Mobile-first store with product variants, wishlist, coupons, payment gateway and order tracking.',
                'client' => 'Apparel Brand',
                'role' => 'Lead Developer',
                'timeline' => '6 Weeks',
                'year' => '2024',
                'thumbnail' => 'assets/frontend/img/projects/fashion-store.svg',
                'thumb_tint' => 't-rose',
                'tech_stack_json' => ['Laravel', 'Tailwind', 'MySQL'],
                'is_flagship' => false,
                'is_featured' => true,
                'status' => 'published',
                'sort_order' => 4,
                'tags' => ['Laravel', 'Tailwind', 'MySQL', 'E-Commerce'],
            ],
            [
                'title' => 'Business ERP Dashboard',
                'slug' => 'business-erp-dashboard',
                'cat_key' => 'app',
                'summary' => 'HR, payroll, accounts and CRM modules in one dashboard with role-based permissions.',
                'client' => 'Enterprise Client',
                'role' => 'Web Engineer',
                'timeline' => '5 Months',
                'year' => '2024',
                'thumbnail' => 'assets/frontend/img/projects/erp-dashboard.svg',
                'thumb_tint' => 't-sky',
                'tech_stack_json' => ['Laravel', 'Vue.js', 'REST API'],
                'is_flagship' => false,
                'is_featured' => true,
                'status' => 'published',
                'sort_order' => 5,
                'tags' => ['Laravel', 'Vue.js', 'REST API'],
            ],
            [
                'title' => 'Corporate Company Website',
                'slug' => 'corporate-company-website',
                'cat_key' => 'web',
                'summary' => 'SEO-friendly corporate site with CMS, blog, careers and multi-language support.',
                'client' => 'Corporate Group',
                'role' => 'Web Developer',
                'timeline' => '3 Weeks',
                'year' => '2023',
                'thumbnail' => 'assets/frontend/img/projects/corporate-website.svg',
                'thumb_tint' => 't-amber',
                'tech_stack_json' => ['Laravel', 'Bootstrap'],
                'is_flagship' => false,
                'is_featured' => true,
                'status' => 'published',
                'sort_order' => 6,
                'tags' => ['Laravel', 'Bootstrap'],
            ],
            [
                'title' => 'Grocery Delivery Platform',
                'slug' => 'grocery-delivery-platform',
                'cat_key' => 'ecommerce',
                'summary' => 'Online grocery with delivery zones, time slots, wallet and courier tracking.',
                'client' => 'FreshMart BD',
                'role' => 'Backend Architect',
                'timeline' => '3 Months',
                'year' => '2024',
                'thumbnail' => 'assets/frontend/img/projects/grocery-delivery.svg',
                'thumb_tint' => 't-lime',
                'tech_stack_json' => ['Laravel', 'REST API', 'Vue.js'],
                'is_flagship' => false,
                'is_featured' => true,
                'status' => 'published',
                'sort_order' => 7,
                'tags' => ['Laravel', 'REST API', 'Vue.js', 'E-Commerce'],
            ],
            [
                'title' => 'Education & LMS Portal',
                'slug' => 'education-lms-portal',
                'cat_key' => 'web',
                'summary' => 'Courses, enrolment, online exams, results and auto-generated certificates.',
                'client' => 'EdTech Academy',
                'role' => 'Full-Stack Developer',
                'timeline' => '2 Months',
                'year' => '2023',
                'thumbnail' => 'assets/frontend/img/projects/lms-portal.svg',
                'thumb_tint' => 't-sky',
                'tech_stack_json' => ['Laravel', 'jQuery', 'MySQL'],
                'is_flagship' => false,
                'is_featured' => true,
                'status' => 'published',
                'sort_order' => 8,
                'tags' => ['Laravel', 'jQuery', 'MySQL'],
            ],
            [
                'title' => 'Laravel E-Commerce Starter',
                'slug' => 'laravel-ecommerce-starter',
                'cat_key' => 'oss',
                'summary' => 'Open-source starter kit for building online stores quickly with Laravel and Bootstrap.',
                'client' => 'Open Source',
                'role' => 'Author',
                'timeline' => 'Ongoing',
                'year' => '2025',
                'github_url' => 'https://github.com/coderkhayrul/laravel-ecommerce-starter',
                'thumbnail' => 'assets/frontend/img/projects/laravel-ecommerce-starter.svg',
                'thumb_tint' => 't-lime',
                'tech_stack_json' => ['Laravel', 'Open Source'],
                'is_flagship' => false,
                'is_featured' => false,
                'status' => 'published',
                'sort_order' => 9,
                'tags' => ['Laravel', 'Open Source'],
            ],
            [
                'title' => 'Clinic Management System',
                'slug' => 'clinic-management-system',
                'cat_key' => 'app',
                'summary' => 'Appointments, patient records, prescriptions and billing for clinics.',
                'client' => 'HealthCare Center',
                'role' => 'Web Application Developer',
                'timeline' => '2 Months',
                'year' => '2022',
                'thumbnail' => 'assets/frontend/img/projects/clinic-management.svg',
                'thumb_tint' => 't-rose',
                'tech_stack_json' => ['Laravel', 'Ajax', 'Bootstrap'],
                'is_flagship' => false,
                'is_featured' => false,
                'status' => 'published',
                'sort_order' => 10,
                'tags' => ['Laravel', 'Ajax', 'Bootstrap'],
            ],
            [
                'title' => 'Courier API Wrapper',
                'slug' => 'courier-api-wrapper',
                'cat_key' => 'oss',
                'summary' => 'Unified PHP package for integrating popular Bangladeshi courier services.',
                'client' => 'Open Source',
                'role' => 'Maintainer',
                'timeline' => 'Ongoing',
                'year' => '2024',
                'github_url' => 'https://github.com/coderkhayrul/bd-courier-api',
                'thumbnail' => 'assets/frontend/img/projects/courier-api.svg',
                'thumb_tint' => 't-sky',
                'tech_stack_json' => ['PHP', 'REST API'],
                'is_flagship' => false,
                'is_featured' => false,
                'status' => 'published',
                'sort_order' => 11,
                'tags' => ['PHP', 'Open Source', 'REST API'],
            ],
            [
                'title' => 'Real Estate Listing Portal',
                'slug' => 'real-estate-listing-portal',
                'cat_key' => 'web',
                'summary' => 'Property listings with advanced search, map view, agent profiles and enquiries.',
                'client' => 'Property Agency',
                'role' => 'Full-Stack Developer',
                'timeline' => '2 Months',
                'year' => '2022',
                'thumbnail' => 'assets/frontend/img/projects/real-estate-portal.svg',
                'thumb_tint' => 't-lime',
                'tech_stack_json' => ['Laravel', 'Vue.js'],
                'is_flagship' => false,
                'is_featured' => false,
                'status' => 'published',
                'sort_order' => 12,
                'tags' => ['Laravel', 'Vue.js'],
            ],
        ];

        foreach ($projects as $index => $data) {
            $catKey = $data['cat_key'];
            $tagNames = $data['tags'];
            unset($data['cat_key'], $data['tags']);

            $category = $projectCategories[$catKey];
            $data['category_id'] = $category->id;
            $data['show_home'] ??= $index <= 6;
            $data['team_size'] ??= '1–2 Engineers';
            $data['overview'] ??= $data['summary'];
            $data['allow_indexing'] ??= true;
            $data['meta_title'] ??= $data['title'].' — Khayrul Islam Shanto';
            $data['meta_description'] ??= $data['summary'];

            $project = Project::updateOrCreate(['slug' => $data['slug']], $data);
            $project->categories()->sync([$category->id]);

            $tagIds = collect($tagNames)
                ->map(fn (string $name): ?int => $tags[$name]->id ?? null)
                ->filter()
                ->values()
                ->all();
            $project->tags()->sync($tagIds);
        }
    }

    /**
     * @param  array<string, Category>  $postCategories
     * @param  array<string, Tag>  $tags
     */
    private function seedPostsAndComments(array $postCategories, array $tags): ?Post
    {
        $posts = [
            [
                'title' => 'Structuring large Laravel projects with a service & repository layer',
                'slug' => 'structuring-large-laravel-projects',
                'cat_key' => 'laravel',
                'excerpt' => 'How I keep controllers thin and business logic testable as projects grow — with real folder structure and code.',
                'content' => '<p>When a Laravel project is small, putting everything inside controllers feels fast. Splitting the application into FormRequests, thin Controllers, Services for business rules, and Repositories keeps logic reusable across web, API, and queued jobs.</p><h2>Key Takeaways</h2><ul><li>Keep controllers limited to validation, calling a service, and returning a response.</li><li>Wrap multi-table writes inside DB::transaction().</li><li>Cache read-heavy sections and invalidate on updates.</li></ul>',
                'cover_image' => 'assets/frontend/img/blog/service-repository-layer.svg',
                'cover_tint' => 't-rose',
                'read_time' => 6,
                'views_count' => 1284,
                'is_featured' => true,
                'status' => 'published',
                'published_at' => '2026-12-02 10:14:00',
                'tags' => ['Laravel', 'Architecture', 'PHP', 'CleanCode'],
            ],
            [
                'title' => 'Designing an order & inventory system that never oversells',
                'slug' => 'designing-order-inventory-system',
                'cat_key' => 'ecommerce',
                'excerpt' => 'Database transactions, row locking and stock reservation patterns for busy online stores.',
                'content' => '<p>High-traffic flash sales expose race conditions quickly when stock is decremented without pessimistic locking. Using lockForUpdate() inside database transactions and short-lived checkout reservations prevents overselling.</p>',
                'cover_image' => 'assets/frontend/img/blog/inventory-never-oversells.svg',
                'cover_tint' => 't-lime',
                'read_time' => 8,
                'views_count' => 962,
                'is_featured' => false,
                'status' => 'published',
                'published_at' => '2026-11-18 09:00:00',
                'tags' => ['Laravel', 'E-Commerce', 'MySQL'],
            ],
            [
                'title' => 'Deploying Laravel on Ubuntu with Nginx, SSL & Cloudflare',
                'slug' => 'deploying-laravel-on-ubuntu',
                'cat_key' => 'devops',
                'excerpt' => 'The step-by-step production checklist I use for every new VPS.',
                'content' => '<p>From provisioning PHP 8.4-FPM and Nginx security headers to setting up Supervisor queue workers and Cloudflare SSL, this checklist ensures smooth zero-downtime deployments.</p>',
                'cover_image' => 'assets/frontend/img/blog/deploy-laravel-ubuntu.svg',
                'cover_tint' => 't-sky',
                'read_time' => 5,
                'views_count' => 2105,
                'is_featured' => false,
                'status' => 'published',
                'published_at' => '2026-10-27 14:30:00',
                'tags' => ['Laravel', 'DevOps', 'Nginx', 'Security'],
            ],
            [
                'title' => 'Laravel queues in production: Supervisor, retries & failed jobs',
                'slug' => 'laravel-queues-in-production',
                'cat_key' => 'laravel',
                'excerpt' => 'Running queue workers reliably — monitoring, retries, timeouts and handling failures.',
                'content' => '<p>Background jobs keep web requests snappy when sending emails, webhooks, or generating PDFs. Configuring Supervisor with proper backoff and failed_jobs monitoring keeps production resilient.</p>',
                'cover_image' => 'assets/frontend/img/blog/laravel-queues-production.svg',
                'cover_tint' => 't-violet',
                'read_time' => 7,
                'views_count' => 740,
                'is_featured' => false,
                'status' => 'published',
                'published_at' => '2026-10-05 11:00:00',
                'tags' => ['Laravel', 'Performance', 'DevOps'],
            ],
            [
                'title' => 'MySQL indexing tips that made my slow queries fast again',
                'slug' => 'mysql-indexing-tips',
                'cat_key' => 'database',
                'excerpt' => 'Composite indexes, EXPLAIN and the common mistakes that silently slow down your app.',
                'content' => '<p>Understanding leftmost prefix rules, covering indexes, and reading EXPLAIN output turns multi-second reporting queries into single-digit millisecond lookups.</p>',
                'cover_image' => 'assets/frontend/img/blog/mysql-indexing-tips.svg',
                'cover_tint' => 't-amber',
                'read_time' => 6,
                'views_count' => 815,
                'is_featured' => false,
                'status' => 'published',
                'published_at' => '2026-09-14 08:20:00',
                'tags' => ['MySQL', 'Performance'],
            ],
            [
                'title' => 'Building a role & permission system from scratch',
                'slug' => 'building-role-permission-system',
                'cat_key' => 'laravel',
                'excerpt' => 'Gates, policies and a clean database design for flexible access control.',
                'content' => '<p>Combining Laravel Policies with cached role-permission lookups gives fine-grained authorization without N+1 queries on every request.</p>',
                'cover_image' => 'assets/frontend/img/blog/role-permission-system.svg',
                'cover_tint' => 't-sky',
                'read_time' => 9,
                'views_count' => 690,
                'is_featured' => false,
                'status' => 'published',
                'published_at' => '2026-08-22 16:00:00',
                'tags' => ['Laravel', 'Security', 'Architecture'],
            ],
            [
                'title' => 'Integrating payment gateways in a Laravel e-commerce app',
                'slug' => 'integrating-payment-gateways-laravel',
                'cat_key' => 'ecommerce',
                'excerpt' => 'Callbacks, IPN validation and keeping orders and payments in sync.',
                'content' => '<p>Always verify webhook signatures and server-to-server transaction validation before marking an order paid, and handle idempotent retries cleanly.</p>',
                'cover_image' => 'assets/frontend/img/blog/payment-gateway-laravel.svg',
                'cover_tint' => 't-rose',
                'read_time' => 7,
                'views_count' => 530,
                'is_featured' => false,
                'status' => 'published',
                'published_at' => '2026-07-30 12:00:00',
                'tags' => ['Laravel', 'E-Commerce', 'Security'],
            ],
            [
                'title' => 'jQuery Ajax CRUD with Laravel validation — the clean way',
                'slug' => 'jquery-ajax-crud-laravel-validation',
                'cat_key' => 'frontend',
                'excerpt' => 'Showing validation errors, toasts and loading states without a page reload.',
                'content' => '<p>Using a global X-CSRF-TOKEN $.ajaxSetup and FormRequest 422 JSON responses keeps Bootstrap 5 forms responsive, accessible, and easy to maintain.</p>',
                'cover_image' => 'assets/frontend/img/blog/jquery-ajax-crud.svg',
                'cover_tint' => 't-amber',
                'read_time' => 5,
                'views_count' => 480,
                'is_featured' => false,
                'status' => 'published',
                'published_at' => '2026-06-16 15:10:00',
                'tags' => ['Laravel', 'jQuery', 'Ajax', 'Bootstrap'],
            ],
            [
                'title' => 'Leading a small dev team: lessons from my first year',
                'slug' => 'leading-small-dev-team',
                'cat_key' => 'career',
                'excerpt' => 'Code reviews, planning and communication — what changed when I became a team lead.',
                'content' => '<p>Transitioning from individual contributor to Team Lead means optimizing for team clarity, predictable architecture, and unblocking teammates early.</p>',
                'cover_image' => 'assets/frontend/img/blog/leading-dev-team.svg',
                'cover_tint' => 't-lime',
                'read_time' => 6,
                'views_count' => 410,
                'is_featured' => false,
                'status' => 'published',
                'published_at' => '2026-05-25 10:00:00',
                'tags' => ['Architecture', 'CleanCode'],
            ],
            [
                'title' => 'Caching strategies with Redis for faster online stores',
                'slug' => 'caching-strategies-with-redis',
                'cat_key' => 'ecommerce',
                'excerpt' => 'What to cache, when to clear it and how to avoid stale prices and stock.',
                'content' => '<p>Cache catalog listings, settings, and homepage queries with automatic Cache::forget() invalidation inside your service layer mutations.</p>',
                'cover_image' => 'assets/frontend/img/blog/redis-caching-ecommerce.svg',
                'cover_tint' => 't-violet',
                'read_time' => 6,
                'views_count' => 0,
                'is_featured' => false,
                'status' => 'scheduled',
                'published_at' => '2026-12-20 09:00:00',
                'tags' => ['Laravel', 'Redis', 'E-Commerce', 'Performance'],
            ],
        ];

        $firstPost = null;

        foreach ($posts as $data) {
            $catKey = $data['cat_key'];
            $tagNames = $data['tags'];
            unset($data['cat_key'], $data['tags']);

            $category = $postCategories[$catKey];
            $data['category_id'] = $category->id;
            $data['comments_enabled'] ??= true;
            $data['allow_indexing'] ??= true;
            $data['meta_title'] ??= $data['title'].' — Khayrul Islam Shanto';
            $data['meta_description'] ??= $data['excerpt'];

            $post = Post::updateOrCreate(['slug' => $data['slug']], $data);
            $post->categories()->sync([$category->id]);

            $tagIds = collect($tagNames)
                ->map(fn (string $name): ?int => $tags[$name]->id ?? null)
                ->filter()
                ->values()
                ->all();
            $post->tags()->sync($tagIds);

            $firstPost ??= $post;
        }

        if ($firstPost !== null) {
            $approvedComment = Comment::updateOrCreate(
                ['post_id' => $firstPost->id, 'email' => 'tanvir@example.com'],
                [
                    'name' => 'Tanvir Ahmed',
                    'website' => 'https://clothingbrand.com',
                    'body' => 'Great breakdown of keeping controllers thin and moving transactions into services!',
                    'is_approved' => true,
                    'status' => 'approved',
                    'is_admin_reply' => false,
                    'ip_address' => '103.112.0.14',
                ]
            );

            Comment::updateOrCreate(
                ['post_id' => $firstPost->id, 'parent_id' => $approvedComment->id, 'email' => 'hello@khayrul.dev'],
                [
                    'name' => 'Khayrul Islam Shanto',
                    'website' => 'https://khayrul.dev',
                    'body' => 'Thanks Tanvir! Wrapping multi-table mutations inside DB::transaction() inside the service layer keeps controllers super readable.',
                    'is_approved' => true,
                    'status' => 'approved',
                    'is_admin_reply' => true,
                    'ip_address' => '127.0.0.1',
                ]
            );

            Comment::updateOrCreate(
                ['post_id' => $firstPost->id, 'email' => 'sadia@example.com'],
                [
                    'name' => 'Sadia Rahman',
                    'website' => 'https://retailshops.com',
                    'body' => 'Could you share how you handle cache invalidation across services and queued jobs?',
                    'is_approved' => false,
                    'status' => 'pending',
                    'is_admin_reply' => false,
                    'ip_address' => '103.112.0.22',
                ]
            );
        }

        return $firstPost;
    }

    private function seedExperiences(): void
    {
        $experiences = [
            [
                'role' => 'Software Developer · Team Lead',
                'company' => 'Arialkha Limited',
                'employment_type' => 'Full-time',
                'period' => '2024 — Present',
                'start_date' => '2024-03',
                'end_date' => null,
                'location' => 'Dhaka, Bangladesh',
                'description' => 'Leading the development team, designing system architecture and delivering e-commerce and custom business solutions to production.',
                'highlights_json' => [
                    'Lead the development team — planning, task distribution and code reviews.',
                    'Design system architecture for e-commerce and custom business applications.',
                    'Own deployment and production servers with Ubuntu, Cloudflare and SSL.',
                ],
                'tags_json' => ['Laravel', 'Architecture', 'E-Commerce', 'Team Lead'],
                'is_current' => true,
                'sort_order' => 1,
            ],
            [
                'role' => 'Web Engineer',
                'company' => 'Binary Fusion',
                'employment_type' => 'Full-time',
                'period' => '2023 — 2024',
                'start_date' => '2023-02',
                'end_date' => '2024-02',
                'location' => 'Dhaka, Bangladesh',
                'description' => 'Engineered scalable web applications, REST APIs and admin systems with a focus on performance and clean code.',
                'highlights_json' => [
                    'Engineered scalable web applications and REST APIs.',
                    'Improved performance with query optimisation and caching.',
                ],
                'tags_json' => ['Laravel', 'REST API', 'MySQL'],
                'is_current' => false,
                'sort_order' => 2,
            ],
            [
                'role' => 'Web Application Developer',
                'company' => 'DigitalHub Solution LTD.',
                'employment_type' => 'Full-time',
                'period' => '2021 — 2023',
                'start_date' => '2021-04',
                'end_date' => '2023-01',
                'location' => 'Dhaka, Bangladesh',
                'description' => 'Built custom web applications and dashboards for clients, from requirement analysis to deployment.',
                'highlights_json' => [
                    'Built custom web applications and admin dashboards for clients.',
                    'Handled the full cycle — requirements, development and deployment.',
                ],
                'tags_json' => ['PHP', 'Vue.js', 'Ajax'],
                'is_current' => false,
                'sort_order' => 3,
            ],
            [
                'role' => 'Junior Web Developer',
                'company' => 'Zakir Soft',
                'employment_type' => 'Full-time',
                'period' => '2020 — 2021',
                'start_date' => '2020-02',
                'end_date' => '2021-03',
                'location' => 'Dhaka, Bangladesh',
                'description' => 'Started my professional journey building responsive websites and learning Laravel in real-world projects.',
                'highlights_json' => [
                    'Started my professional journey building responsive websites.',
                    'Learned Laravel through real-world client projects.',
                ],
                'tags_json' => ['HTML/CSS', 'Bootstrap', 'jQuery'],
                'is_current' => false,
                'sort_order' => 4,
            ],
        ];

        foreach ($experiences as $exp) {
            Experience::updateOrCreate(
                ['company' => $exp['company'], 'role' => $exp['role']],
                $exp
            );
        }
    }

    private function seedSkills(): void
    {
        $skills = [
            // Frontend
            ['name' => 'HTML5', 'group' => 'frontend', 'icon_class' => 'fa-brands fa-html5', 'icon_color' => '#e34f26', 'proficiency' => 94, 'is_primary' => false, 'sort_order' => 1],
            ['name' => 'CSS3', 'group' => 'frontend', 'icon_class' => 'fa-brands fa-css3-alt', 'icon_color' => '#1572b6', 'proficiency' => 92, 'is_primary' => false, 'sort_order' => 2],
            ['name' => 'JavaScript', 'group' => 'frontend', 'icon_class' => 'fa-brands fa-js', 'icon_color' => '#f7df1e', 'proficiency' => 86, 'is_primary' => false, 'sort_order' => 3],
            ['name' => 'jQuery', 'group' => 'frontend', 'icon_class' => 'fa-solid fa-dollar-sign', 'icon_color' => '#0769ad', 'proficiency' => 90, 'is_primary' => false, 'sort_order' => 4],
            ['name' => 'Ajax', 'group' => 'frontend', 'icon_class' => 'fa-solid fa-arrows-rotate', 'icon_color' => '#38bdf8', 'proficiency' => 90, 'is_primary' => false, 'sort_order' => 5],
            ['name' => 'Bootstrap', 'group' => 'frontend', 'icon_class' => 'fa-brands fa-bootstrap', 'icon_color' => '#7952b3', 'proficiency' => 92, 'is_primary' => true, 'sort_order' => 6],
            ['name' => 'Vue.js', 'group' => 'frontend', 'icon_class' => 'fa-brands fa-vuejs', 'icon_color' => '#42b883', 'proficiency' => 84, 'is_primary' => false, 'sort_order' => 7],
            ['name' => 'Tailwind CSS', 'group' => 'frontend', 'icon_class' => 'fa-solid fa-wind', 'icon_color' => '#38bdf8', 'proficiency' => 85, 'is_primary' => false, 'sort_order' => 8],

            // Backend
            ['name' => 'Laravel', 'group' => 'backend', 'icon_class' => 'fa-brands fa-laravel', 'icon_color' => '#ff2d20', 'proficiency' => 95, 'is_primary' => true, 'sort_order' => 9],
            ['name' => 'PHP', 'group' => 'backend', 'icon_class' => 'fa-brands fa-php', 'icon_color' => '#777bb4', 'proficiency' => 95, 'is_primary' => true, 'sort_order' => 10],
            ['name' => 'MySQL', 'group' => 'backend', 'icon_class' => 'fa-solid fa-database', 'icon_color' => '#4479a1', 'proficiency' => 90, 'is_primary' => true, 'sort_order' => 11],
            ['name' => 'Artisan Tools', 'group' => 'backend', 'icon_class' => 'fa-solid fa-terminal', 'icon_color' => '#c6f432', 'proficiency' => 90, 'is_primary' => false, 'sort_order' => 12],
            ['name' => 'Deploy & Production', 'group' => 'backend', 'icon_class' => 'fa-solid fa-rocket', 'icon_color' => '#f59e0b', 'proficiency' => 88, 'is_primary' => false, 'sort_order' => 13],

            // Server
            ['name' => 'Ubuntu', 'group' => 'server', 'icon_class' => 'fa-brands fa-ubuntu', 'icon_color' => '#e95420', 'proficiency' => 84, 'is_primary' => false, 'sort_order' => 14],
            ['name' => 'Cloudflare', 'group' => 'server', 'icon_class' => 'fa-brands fa-cloudflare', 'icon_color' => '#f38020', 'proficiency' => 85, 'is_primary' => false, 'sort_order' => 15],
            ['name' => 'DigitalOcean', 'group' => 'server', 'icon_class' => 'fa-brands fa-digital-ocean', 'icon_color' => '#0080ff', 'proficiency' => 82, 'is_primary' => false, 'sort_order' => 16],
            ['name' => 'Linode', 'group' => 'server', 'icon_class' => 'fa-solid fa-cloud', 'icon_color' => '#02b159', 'proficiency' => 80, 'is_primary' => false, 'sort_order' => 17],
            ['name' => 'SSL', 'group' => 'server', 'icon_class' => 'fa-solid fa-lock', 'icon_color' => '#22c55e', 'proficiency' => 88, 'is_primary' => false, 'sort_order' => 18],
            ['name' => 'AWS', 'group' => 'server', 'icon_class' => 'fa-brands fa-aws', 'icon_color' => '#ff9900', 'proficiency' => 78, 'is_primary' => false, 'sort_order' => 19],
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(
                ['name' => $skill['name'], 'group' => $skill['group']],
                $skill
            );
        }
    }

    private function seedGithubRepos(): void
    {
        $repos = [
            [
                'name' => 'laravel-ecommerce-starter',
                'description' => 'Production-ready e-commerce starter built with Laravel, MySQL and Bootstrap.',
                'language' => 'PHP',
                'language_color' => '#777bb4',
                'stars' => 42,
                'forks' => 11,
                'repo_url' => 'https://github.com/coderkhayrul/laravel-ecommerce-starter',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'laravel-role-permission',
                'description' => 'Simple, flexible role & permission management package for Laravel apps.',
                'language' => 'PHP',
                'language_color' => '#777bb4',
                'stars' => 28,
                'forks' => 7,
                'repo_url' => 'https://github.com/coderkhayrul/laravel-role-permission',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'bd-courier-api',
                'description' => 'Unified API wrapper for popular Bangladeshi courier services.',
                'language' => 'PHP',
                'language_color' => '#777bb4',
                'stars' => 64,
                'forks' => 19,
                'repo_url' => 'https://github.com/coderkhayrul/bd-courier-api',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'vue-admin-dashboard',
                'description' => 'Clean admin dashboard UI built with Vue.js and Tailwind CSS.',
                'language' => 'Vue',
                'language_color' => '#42b883',
                'stars' => 19,
                'forks' => 5,
                'repo_url' => 'https://github.com/coderkhayrul/vue-admin-dashboard',
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'deploy-scripts',
                'description' => 'Bash scripts to provision Ubuntu servers for Laravel with Nginx & SSL.',
                'language' => 'Shell',
                'language_color' => '#89e051',
                'stars' => 31,
                'forks' => 9,
                'repo_url' => 'https://github.com/coderkhayrul/deploy-scripts',
                'is_featured' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'jquery-ajax-crud',
                'description' => 'Laravel + jQuery Ajax CRUD boilerplate with validation and toasts.',
                'language' => 'JavaScript',
                'language_color' => '#f1e05a',
                'stars' => 23,
                'forks' => 6,
                'repo_url' => 'https://github.com/coderkhayrul/jquery-ajax-crud',
                'is_featured' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($repos as $idx => $repo) {
            $repo['is_visible'] = true;
            $repo['repo_updated_at'] = now()->subDays(($idx + 1) * 4);
            GithubRepo::updateOrCreate(['name' => $repo['name']], $repo);
        }
    }

    private function seedDigitalProducts(): void
    {
        $products = [
            [
                'title' => 'Laravel Admin Starter Kit',
                'slug' => 'laravel-admin-starter-kit',
                'short_desc' => 'Auth, roles, permissions, media manager & dark/light dashboard ready for SaaS and business apps.',
                'type' => 'script',
                'version' => '1.2.0',
                'sales_count' => 0,
                'price' => null,
                'old_price' => null,
                'thumbnail' => 'assets/frontend/img/products/laravel-admin-starter.svg',
                'thumb_tint' => 't-lime',
                'badge_text' => 'COMING SOON',
                'demo_url' => null,
                'tags_json' => ['Laravel', 'Sanctum', 'Bootstrap 5'],
                'status' => 'coming_soon',
                'sort_order' => 1,
            ],
            [
                'title' => 'E-Commerce Script',
                'slug' => 'ecommerce-script',
                'short_desc' => 'Complete online store with product variants, cart, coupons, payment gateways and admin panel.',
                'type' => 'script',
                'version' => '2.0.0',
                'sales_count' => 0,
                'price' => null,
                'old_price' => null,
                'thumbnail' => 'assets/frontend/img/products/ecommerce-script.svg',
                'thumb_tint' => 't-rose',
                'badge_text' => 'COMING SOON',
                'demo_url' => null,
                'tags_json' => ['Laravel', 'MySQL', 'Redis'],
                'status' => 'coming_soon',
                'sort_order' => 2,
            ],
            [
                'title' => 'POS & Inventory',
                'slug' => 'pos-inventory',
                'short_desc' => 'Retail point-of-sale with barcode scanning, stock alerts, supplier ledger and daily sales reports.',
                'type' => 'script',
                'version' => '1.1.0',
                'sales_count' => 0,
                'price' => null,
                'old_price' => null,
                'thumbnail' => 'assets/frontend/img/products/pos-inventory.svg',
                'thumb_tint' => 't-sky',
                'badge_text' => 'COMING SOON',
                'demo_url' => null,
                'tags_json' => ['Laravel', 'jQuery', 'Ajax'],
                'status' => 'coming_soon',
                'sort_order' => 3,
            ],
            [
                'title' => 'Bootstrap UI Templates',
                'slug' => 'bootstrap-ui-templates',
                'short_desc' => 'Modern dark/light responsive HTML templates crafted with Bootstrap 5.3 and clean design tokens.',
                'type' => 'template',
                'version' => '1.0.0',
                'sales_count' => 0,
                'price' => null,
                'old_price' => null,
                'thumbnail' => 'assets/frontend/img/products/bootstrap-templates.svg',
                'thumb_tint' => 't-violet',
                'badge_text' => 'COMING SOON',
                'demo_url' => null,
                'tags_json' => ['Bootstrap 5.3', 'HTML5', 'CSS3'],
                'status' => 'coming_soon',
                'sort_order' => 4,
            ],
        ];

        foreach ($products as $product) {
            DigitalProduct::updateOrCreate(['slug' => $product['slug']], $product);
        }
    }

    private function seedEngagementAndSystem(User $admin, ?Post $firstPost): void
    {
        $messages = [
            [
                'source' => 'hire',
                'name' => 'Tanvir Ahmed',
                'email' => 'tanvir@clothingbrand.com',
                'phone' => '+8801711000001',
                'service' => 'E-Commerce',
                'subject' => 'Multi-vendor clothing storefront with bKash & Steadfast',
                'label' => 'E-Commerce',
                'budget' => '$500 – $2k',
                'message' => 'E-commerce website for my clothing brand with bKash, SSLCommerz and Steadfast courier integration.',
                'is_read' => false,
                'folder' => 'inbox',
                'is_starred' => true,
                'lead_status' => 'New',
                'replies_json' => [],
                'meta_json' => ['engagement' => 'project', 'services' => ['E-Commerce', 'Server & Deployment'], 'timeline' => '4–6 weeks'],
                'ip_address' => '127.0.0.1',
            ],
            [
                'source' => 'contact',
                'name' => 'Sadia Rahman',
                'email' => 'sadia@retailshops.com',
                'phone' => '+8801711000002',
                'service' => 'Custom Application',
                'subject' => 'POS & Inventory system across 3 retail branches',
                'label' => 'Custom App',
                'budget' => '$2k – $5k',
                'message' => 'Need a POS & inventory system for 3 shops with centralized stock transfer and daily profit reports.',
                'is_read' => false,
                'folder' => 'inbox',
                'is_starred' => false,
                'lead_status' => 'Qualified',
                'replies_json' => [],
                'meta_json' => ['engagement' => 'project', 'services' => ['Custom Application']],
                'ip_address' => '127.0.0.1',
            ],
            [
                'source' => 'hire',
                'name' => 'John Miller',
                'email' => 'john.miller@techcorp.io',
                'phone' => null,
                'service' => 'Web Development',
                'subject' => 'Senior Laravel Team Lead 3-month SaaS contract',
                'label' => 'Architecture',
                'budget' => '$5k+',
                'message' => 'Looking for a senior Laravel developer / team lead for a 3-month SaaS architecture contract.',
                'is_read' => true,
                'folder' => 'inbox',
                'is_starred' => true,
                'lead_status' => 'Replied',
                'replies_json' => [
                    [
                        'subject' => 'Re: Senior Laravel Team Lead 3-month SaaS contract',
                        'body' => 'Hi John, thanks for reaching out! I am available for remote architecture leadership — happy to schedule a quick technical call.',
                        'sent_at' => now()->subDay()->toIso8601String(),
                    ],
                ],
                'meta_json' => ['engagement' => 'retainer', 'services' => ['Web Development']],
                'ip_address' => '127.0.0.1',
            ],
        ];

        foreach ($messages as $msg) {
            Message::updateOrCreate(
                ['email' => $msg['email'], 'service' => $msg['service']],
                $msg
            );
        }

        $subscribers = [
            ['email' => 'tanvir@clothingbrand.com', 'name' => 'Tanvir Ahmed', 'source' => 'blog', 'status' => 'active', 'open_rate' => 86, 'is_active' => true, 'subscribed_at' => now()->subDays(18)],
            ['email' => 'sadia@retailshops.com', 'name' => 'Sadia Rahman', 'source' => 'footer', 'status' => 'active', 'open_rate' => 72, 'is_active' => true, 'subscribed_at' => now()->subDays(9)],
            ['email' => 'dev.community@khayrul.dev', 'name' => 'Dev Community', 'source' => 'shop', 'status' => 'active', 'open_rate' => 94, 'is_active' => true, 'subscribed_at' => now()->subDays(3)],
        ];

        foreach ($subscribers as $sub) {
            Subscriber::updateOrCreate(['email' => $sub['email']], $sub);
        }

        $mediaFiles = [
            ['file_name' => 'profile.svg', 'file_path' => 'assets/frontend/img/profile.svg', 'mime_type' => 'image/svg+xml', 'file_size' => 3059, 'alt_text' => 'Khayrul Islam Shanto profile avatar', 'folder' => 'Profile', 'disk' => 'public'],
            ['file_name' => 'multi-vendor-marketplace.svg', 'file_path' => 'assets/frontend/img/projects/multi-vendor-marketplace.svg', 'mime_type' => 'image/svg+xml', 'file_size' => 7326, 'alt_text' => 'Multi-Vendor E-Commerce Platform', 'folder' => 'Projects', 'disk' => 'public'],
            ['file_name' => 'service-repository-layer.svg', 'file_path' => 'assets/frontend/img/blog/service-repository-layer.svg', 'mime_type' => 'image/svg+xml', 'file_size' => 2052, 'alt_text' => 'Service & Repository Layer Cover', 'folder' => 'Blog', 'disk' => 'public'],
        ];

        foreach ($mediaFiles as $item) {
            Media::updateOrCreate(['file_path' => $item['file_path']], $item);
        }

        if (ActivityLog::count() === 0) {
            $logs = [
                ['user_id' => $admin->id, 'action' => 'Published', 'subject' => 'Structuring large Laravel projects with a service & repository layer', 'icon' => 'fa-solid fa-pen-nib', 'tone' => 'lime', 'created_at' => now()->subDays(2)],
                ['user_id' => $admin->id, 'action' => 'Added project', 'subject' => 'Customer Ledger & Accounting', 'icon' => 'fa-solid fa-folder-plus', 'tone' => 'sky', 'created_at' => now()->subDays(5)],
                ['user_id' => $admin->id, 'action' => 'Updated experience', 'subject' => 'Arialkha Limited', 'icon' => 'fa-solid fa-briefcase', 'tone' => 'amber', 'created_at' => now()->subDays(8)],
                ['user_id' => $admin->id, 'action' => 'Updated settings', 'subject' => 'SEO meta defaults & #c6f432 theme tokens', 'icon' => 'fa-solid fa-gear', 'tone' => 'rose', 'created_at' => now()->subDays(12)],
            ];

            foreach ($logs as $log) {
                ActivityLog::create($log);
            }
        }

        if (AdminNotification::count() === 0) {
            AdminNotification::create([
                'type' => 'message',
                'title' => 'New message from Tanvir Ahmed',
                'subtitle' => 'Multi-vendor clothing storefront with bKash & Steadfast',
                'url' => route('admin.messages.index'),
                'icon_class' => 'fa-solid fa-envelope',
                'tone' => 'lime',
                'read_at' => null,
            ]);
            AdminNotification::create([
                'type' => 'comment',
                'title' => 'Pending comment on "Structuring large Laravel projects"',
                'subtitle' => 'Sadia Rahman',
                'url' => route('admin.comments.index'),
                'icon_class' => 'fa-solid fa-comments',
                'tone' => 'sky',
                'read_at' => null,
            ]);
            AdminNotification::create([
                'type' => 'subscriber',
                'title' => 'Subscriber: dev.community@khayrul.dev',
                'subtitle' => 'Newsletter signup',
                'url' => route('admin.subscribers.index'),
                'icon_class' => 'fa-solid fa-user-plus',
                'tone' => 'violet',
                'read_at' => now()->subHour(),
            ]);
        }
    }

    private function seedRedirectsAndCampaigns(?Post $firstPost): void
    {
        $redirects = [
            ['from_path' => '/portfolio', 'to_path' => '/projects', 'status_code' => 301, 'hits' => 124, 'is_active' => true],
            ['from_path' => '/cv', 'to_path' => '/resume/download', 'status_code' => 302, 'hits' => 48, 'is_active' => true],
        ];

        foreach ($redirects as $redirect) {
            Redirect::updateOrCreate(['from_path' => $redirect['from_path']], $redirect);
        }

        NewsletterCampaign::updateOrCreate(
            ['subject' => 'New guide: Structuring large Laravel projects cleanly'],
            [
                'post_id' => $firstPost?->id,
                'body' => 'Check out my latest engineering breakdown on structuring Laravel services, database transactions, and cache invalidation.',
                'status' => 'sent',
                'recipients_count' => 3,
                'sent_at' => now()->subDays(2),
            ]
        );
    }
}
