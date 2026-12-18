<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $homeSections = [
            'show_marquee' => true,
            'show_about' => true,
            'show_services' => true,
            'show_skills' => true,
            'show_experience' => true,
            'show_projects' => true,
            'show_github' => true,
            'show_products' => true,
            'show_blog' => true,
            'show_contact' => true,
        ];

        $pages = [
            [
                'slug' => 'home',
                'title' => 'Home',
                'menu_label' => 'Home',
                'route_url' => '/',
                'description' => 'Main landing page with hero, services, skills & portfolio',
                'icon' => 'fa-solid fa-house',
                'hero_badge' => '// FULL-STACK LARAVEL ENGINEER',
                'hero_title' => 'Khayrul Islam Shanto',
                'hero_subtitle' => 'Web Engineer & Laravel Team Lead building scalable e-commerce marketplaces, ERP/POS business software and high-speed web apps.',
                'show_in_header' => true,
                'show_in_footer' => true,
                'header_order' => 1,
                'sort_order' => 1,
                'is_active' => true,
                'is_published' => true,
                'is_system_page' => true,
                'is_front_page' => true,
                'sections_config' => $homeSections,
            ],
            [
                'slug' => 'about',
                'title' => 'About Me',
                'menu_label' => 'About',
                'route_url' => '/about',
                'description' => 'Career timeline, engineering workflow & personal bio',
                'icon' => 'fa-regular fa-user',
                'hero_badge' => '// 01 — ABOUT ME',
                'hero_title' => 'About me.',
                'hero_subtitle' => '5+ years architecting Laravel software, e-commerce platforms, and leading engineering teams.',
                'show_in_header' => true,
                'show_in_footer' => true,
                'header_order' => 2,
                'sort_order' => 2,
                'is_active' => true,
                'is_published' => true,
                'is_system_page' => true,
                'is_front_page' => false,
            ],
            [
                'slug' => 'services',
                'title' => 'Services',
                'menu_label' => 'Services',
                'route_url' => '/services',
                'description' => 'Development offerings, pricing tiers & service FAQs',
                'icon' => 'fa-solid fa-layer-group',
                'hero_badge' => '// 02 — SERVICES',
                'hero_title' => 'What I do.',
                'hero_subtitle' => 'End-to-end Laravel web development, custom business apps, e-commerce & deployment.',
                'show_in_header' => true,
                'show_in_footer' => true,
                'header_order' => 3,
                'sort_order' => 3,
                'is_active' => true,
                'is_published' => true,
                'is_system_page' => true,
                'is_front_page' => false,
            ],
            [
                'slug' => 'projects',
                'title' => 'Projects',
                'menu_label' => 'Projects',
                'route_url' => '/projects',
                'description' => 'Filterable portfolio of case studies & flagship builds',
                'icon' => 'fa-solid fa-folder-open',
                'hero_badge' => '// 05 — PROJECTS',
                'hero_title' => 'My work.',
                'hero_subtitle' => 'Selected e-commerce platforms, custom business software & open-source tools.',
                'show_in_header' => true,
                'show_in_footer' => true,
                'header_order' => 4,
                'sort_order' => 4,
                'is_active' => true,
                'is_published' => true,
                'is_system_page' => true,
                'is_front_page' => false,
            ],
            [
                'slug' => 'blog',
                'title' => 'Blog',
                'menu_label' => 'Blog',
                'route_url' => '/blog',
                'description' => 'Engineering articles, architecture guides & tutorials',
                'icon' => 'fa-solid fa-pen-nib',
                'hero_badge' => '// 08 — NOTES & BLOG',
                'hero_title' => 'Notes & blog.',
                'hero_subtitle' => 'Practical articles on Laravel, software architecture, e-commerce & production ops.',
                'show_in_header' => true,
                'show_in_footer' => true,
                'header_order' => 5,
                'sort_order' => 5,
                'is_active' => true,
                'is_published' => true,
                'is_system_page' => true,
                'is_front_page' => false,
            ],
            [
                'slug' => 'shop',
                'title' => 'Digital Products',
                'menu_label' => 'Shop',
                'route_url' => '/shop',
                'description' => 'Laravel starter kits, scripts & Bootstrap UI templates',
                'icon' => 'fa-solid fa-bag-shopping',
                'hero_badge' => '// 07 — DIGITAL SHOP',
                'hero_title' => 'Digital shop.',
                'hero_subtitle' => 'Ready-made Laravel scripts, admin starters, and UI templates.',
                'show_in_header' => false,
                'show_in_footer' => true,
                'header_order' => 6,
                'sort_order' => 6,
                'is_active' => true,
                'is_published' => true,
                'is_system_page' => true,
                'is_front_page' => false,
            ],
            [
                'slug' => 'hire-me',
                'title' => 'Hire Me',
                'menu_label' => 'Hire Me',
                'route_url' => '/hire-me',
                'description' => 'Engagement packages, availability & project brief form',
                'icon' => 'fa-solid fa-handshake',
                'hero_badge' => '// WORK TOGETHER',
                'hero_title' => "Let's build something reliable & scalable.",
                'hero_subtitle' => 'Share your project scope, retainer needs, or architecture challenge.',
                'show_in_header' => false,
                'show_in_footer' => true,
                'header_order' => 7,
                'sort_order' => 7,
                'is_active' => true,
                'is_published' => true,
                'is_system_page' => true,
                'is_front_page' => false,
            ],
            [
                'slug' => 'contact',
                'title' => 'Contact',
                'menu_label' => 'Contact',
                'route_url' => '/#contact',
                'description' => 'Direct contact form, phone, WhatsApp & email section',
                'icon' => 'fa-solid fa-envelope',
                'hero_badge' => '// 09 — CONTACT',
                'hero_title' => 'Get in touch.',
                'hero_subtitle' => 'Have a project in mind? Send a message and I will reply within 24 hours.',
                'show_in_header' => true,
                'show_in_footer' => true,
                'header_order' => 8,
                'sort_order' => 8,
                'is_active' => true,
                'is_published' => true,
                'is_system_page' => true,
                'is_front_page' => false,
            ],
        ];

        foreach ($pages as $data) {
            Page::updateOrCreate(['slug' => $data['slug']], $data);
            Cache::forget("page_slug_{$data['slug']}");
        }

        Cache::forget('header_menu_cache');
        Cache::forget('footer_menu_cache');
        Cache::forget('portfolio_home_cache');
    }
}
