<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\HirePackage;
use App\Models\Setting;
use App\Services\Hire\HireService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class HireMeSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'title' => 'Custom Web / App Build',
                'subtitle' => 'Fixed-scope Laravel web applications, e-commerce marketplaces, ERP/POS systems & REST APIs.',
                'badge_text' => 'FIXED SCOPE',
                'price_label' => 'Starting at $800',
                'billing_cycle' => 'fixed',
                'features_json' => [
                    'System architecture & database modeling',
                    'Clean Laravel 13 + Bootstrap 5 / Vue build',
                    'Payment gateway & courier API integration',
                    'Production VPS setup, SSL & 30-day support',
                ],
                'icon_class' => 'fa-solid fa-rocket',
                'is_featured' => false,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Dedicated Laravel Team Lead',
                'subtitle' => 'Embedded senior engineer & team lead for growing product teams, agencies, and SaaS platforms.',
                'badge_text' => 'MOST POPULAR',
                'price_label' => '$2,500/mo',
                'billing_cycle' => 'monthly',
                'features_json' => [
                    'Sprint planning, architecture & code reviews',
                    'Hands-on complex feature & API delivery',
                    'Performance tuning, Redis & queue reliability',
                    'Direct Slack/WhatsApp & weekly demos',
                ],
                'icon_class' => 'fa-solid fa-users-gear',
                'is_featured' => true,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Technical & Server Audit',
                'subtitle' => 'Targeted deep-dive to fix slow queries, security risks, deployment bottlenecks, or scaling issues.',
                'badge_text' => 'CONSULTATION',
                'price_label' => '$120/hr',
                'billing_cycle' => 'hourly',
                'features_json' => [
                    'Laravel architecture & security review',
                    'MySQL indexing & N+1 query optimization',
                    'Ubuntu / Nginx / PHP-FPM / Cloudflare audit',
                    'Actionable written remediation roadmap',
                ],
                'icon_class' => 'fa-solid fa-shield-halved',
                'is_featured' => false,
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($packages as $pkg) {
            HirePackage::updateOrCreate(['title' => $pkg['title']], $pkg);
        }

        $faqs = [
            [
                'question' => 'How quickly can we kick off a new project?',
                'answer' => 'I reply to every discovery brief within 24 hours. Depending on current sprint commitments, fixed-scope builds and retainers typically start within 3–7 business days.',
            ],
            [
                'question' => 'Do you work with international clients and different time zones?',
                'answer' => 'Yes — I am based in Dhaka (GMT+6) and regularly collaborate with teams across Bangladesh, the US, UK, and Europe via async updates, GitHub PRs, and scheduled overlap calls.',
            ],
            [
                'question' => 'What payment structure do you offer for fixed-scope projects?',
                'answer' => 'Standard milestone billing is 40% kickoff deposit, 40% upon staging delivery, and 20% after production deployment and handover. Bank transfer, Payoneer, Wise, and local bKash/SSLCommerz options are available.',
            ],
            [
                'question' => 'Will I get full source code ownership and post-launch support?',
                'answer' => 'Absolutely. All code is pushed directly to your Git repository with clean documentation, and every fixed-scope build includes 30 days of complimentary bug-fix support after launch.',
            ],
        ];

        $settings = [
            ['key' => 'hire_is_available', 'value' => '1', 'group' => 'hire', 'type' => 'boolean'],
            ['key' => 'hire_status_text', 'value' => 'Available for Q1/Q2 Projects & Team Lead Roles', 'group' => 'hire', 'type' => 'string'],
            ['key' => 'hire_hero_title', 'value' => "Let's build something reliable & scalable.", 'group' => 'hire', 'type' => 'string'],
            ['key' => 'hire_hero_subtitle', 'value' => 'Tell me about your Laravel web app, e-commerce marketplace, custom ERP/POS, or engineering leadership needs. I respond with a clear technical plan within 24 hours.', 'group' => 'hire', 'type' => 'text'],
            ['key' => 'hire_response_time', 'value' => '< 24 Hours', 'group' => 'hire', 'type' => 'string'],
            ['key' => 'hire_booking_url', 'value' => '', 'group' => 'hire', 'type' => 'url'],
            ['key' => 'hire_faqs_json', 'value' => json_encode($faqs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'group' => 'hire', 'type' => 'json'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        Cache::forget(HireService::CACHE_KEY);
    }
}
