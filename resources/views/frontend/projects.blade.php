@extends('layouts.app')

@section('title', 'Projects — Khayrul Islam Shanto | Laravel & E-Commerce Portfolio')
@section('meta_description', 'Projects by Khayrul Islam Shanto — Web Engineer, Laravel expert, software architecture and e-commerce specialist. Custom software, websites and e-commerce solutions.')

@section('content')
    <!-- =====================================================
         PAGE HERO
    ====================================================== -->
    <section class="page-hero pb-5">
      <div class="container">
        <nav class="crumb reveal" aria-label="breadcrumb">
          <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i></a>
          <i class="fa-solid fa-chevron-right"></i>
          <span>Projects</span>
        </nav>
        <div class="row align-items-end g-4">
          <div class="col-lg-7">
            <div class="prompt-line reveal d1"><span class="text-accent">khayrul@dev</span>:~$ ls ./projects</div>
            <h1 class="page-title reveal d1">My <span class="outline">work</span><span class="text-accent">.</span></h1>
            <p class="sec-sub reveal d2">E-commerce platforms, custom business applications, websites and open-source tools &mdash; designed, built and shipped to production.</p>
          </div>
          <div class="col-lg-5 reveal d2">
            <div class="hero-stats">
              <div><b><span class="counter" data-count="12">0</span></b><small>Showcased</small></div>
              <div><b><span class="counter" data-count="50">0</span><span>+</span></b><small>Delivered</small></div>
              <div><b><span class="counter" data-count="4">0</span></b><small>Categories</small></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================
         FEATURED
    ====================================================== -->
    <section class="pt-0 pb-5" id="featured">
      <div class="container">
        <div class="card-c flagship reveal">
          <div class="row g-0">
            <div class="col-lg-6">
              <div class="flagship-body">
                <span class="chip star mb-3"><i class="fa-solid fa-star"></i> Featured Case Study</span>
                <h2 class="fw-bold mb-2" style="letter-spacing:-.02em">Multi-Vendor Marketplace</h2>
                <p class="text-muted-c">A complete marketplace platform where multiple sellers manage their own stores, products, orders and payouts &mdash; with a central admin controlling everything.</p>
                <div class="row g-3 my-3">
                  <div class="col-6"><div class="mini-fact"><small>Role</small><b>Architect &amp; Lead Dev</b></div></div>
                  <div class="col-6"><div class="mini-fact"><small>Type</small><b>E-Commerce</b></div></div>
                  <div class="col-6"><div class="mini-fact"><small>Year</small><b>2025</b></div></div>
                  <div class="col-6"><div class="mini-fact"><small>Stack</small><b>Laravel &middot; Vue</b></div></div>
                </div>
                <ul class="mb-4">
                  <li><i class="fa-solid fa-check"></i>Vendor dashboard with commission &amp; payout system</li>
                  <li><i class="fa-solid fa-check"></i>Payment gateway &amp; courier API integration</li>
                  <li><i class="fa-solid fa-check"></i>Inventory, coupons, reports &amp; role permissions</li>
                </ul>
                <div class="d-flex flex-wrap gap-3">
                  <a href="{{ route('projects.show', 'multi-vendor-marketplace') }}" class="btn btn-accent">Read Case Study <i class="fa-solid fa-arrow-right ms-1"></i></a>
                  <a href="{{ route('projects.show', 'multi-vendor-marketplace') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-up-right-from-square me-2"></i>Live Demo</a>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="thumb lg t-lime">
                <img src="{{ asset('assets/frontend/img/projects/multi-vendor-marketplace.svg') }}" alt="Multi-Vendor" loading="lazy">
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================
         ALL PROJECTS
    ====================================================== -->
    <section class="pt-0" id="work">
      <div class="toolbar">
        <div class="container">
          <div class="row g-2 align-items-center">
            <div class="col-lg-5 order-lg-2">
              <div class="d-flex gap-2">
                <div class="search-box flex-grow-1">
                  <i class="fa-solid fa-magnifying-glass"></i>
                  <input type="search" class="form-control" id="pSearch" placeholder="Search projects or tech…" aria-label="Search projects">
                  <kbd class="d-none d-md-inline">/</kbd>
                </div>
                <select class="form-select w-auto" id="pSort" aria-label="Sort projects">
                  <option value="latest">Latest</option>
                  <option value="oldest">Oldest</option>
                  <option value="az">A &ndash; Z</option>
                </select>
                <div class="view-toggle d-none d-md-flex">
                  <button class="active" type="button" data-view="grid" aria-label="Grid view"><i class="fa-solid fa-grip"></i></button>
                  <button type="button" data-view="list" aria-label="List view"><i class="fa-solid fa-list"></i></button>
                </div>
              </div>
            </div>
            <div class="col-lg-7 order-lg-1">
              <div class="filter-bar">
                <button class="filter-btn active" type="button" data-filter="all">All<span class="cnt">12</span></button>
                <button class="filter-btn" type="button" data-filter="ecommerce">E-Commerce<span class="cnt">3</span></button>
                <button class="filter-btn" type="button" data-filter="app">Custom App<span class="cnt">4</span></button>
                <button class="filter-btn" type="button" data-filter="web">Website<span class="cnt">3</span></button>
                <button class="filter-btn" type="button" data-filter="oss">Open Source<span class="cnt">2</span></button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="container">
        <div class="result-line" id="resultLine">showing <b>12</b> projects</div>
        <div class="row g-4" id="workGrid">
          @php
            $projects = [
              ['slug' => 'multi-vendor-marketplace', 'cat' => 'ecommerce', 'catLabel' => '// e-commerce', 'year' => '2025', 'title' => 'Multi-Vendor Marketplace', 'order' => 0, 'tint' => 't-lime', 'img' => 'multi-vendor-marketplace.svg', 'badge' => 'FEATURED', 'badgeHot' => true, 'desc' => 'Marketplace where sellers run their own stores with commission, payouts and a powerful admin panel.', 'tags' => ['Laravel', 'Vue.js', 'MySQL', 'Redis']],
              ['slug' => 'customer-ledger-accounting', 'cat' => 'app', 'catLabel' => '// custom app', 'year' => '2026', 'title' => 'Customer Ledger & Accounting', 'order' => 1, 'tint' => 't-sky', 'img' => 'customer-ledger.svg', 'badge' => 'NEW', 'badgeHot' => true, 'desc' => 'Customer due tracking, payments, invoices and printable ledger statements for small businesses.', 'tags' => ['Laravel', 'jQuery', 'Ajax']],
              ['slug' => 'inventory-pos-system', 'cat' => 'app', 'catLabel' => '// custom app', 'year' => '2025', 'title' => 'Inventory & POS System', 'order' => 2, 'tint' => 't-violet', 'img' => 'inventory-pos.svg', 'badge' => null, 'badgeHot' => false, 'desc' => 'Point-of-sale with barcode, stock control, purchases, returns and daily sales reports.', 'tags' => ['Laravel', 'Bootstrap', 'MySQL']],
              ['slug' => 'fashion-online-store', 'cat' => 'ecommerce', 'catLabel' => '// e-commerce', 'year' => '2024', 'title' => 'Fashion Online Store', 'order' => 3, 'tint' => 't-rose', 'img' => 'fashion-store.svg', 'badge' => null, 'badgeHot' => false, 'desc' => 'Mobile-first store with product variants, wishlist, coupons, payment gateway and order tracking.', 'tags' => ['Laravel', 'Tailwind', 'MySQL']],
              ['slug' => 'grocery-delivery-platform', 'cat' => 'ecommerce', 'catLabel' => '// e-commerce', 'year' => '2024', 'title' => 'Grocery Delivery Platform', 'order' => 4, 'tint' => 't-amber', 'img' => 'grocery-delivery.svg', 'badge' => null, 'badgeHot' => false, 'desc' => 'Online grocery with delivery zones, time slots, wallet and courier tracking.', 'tags' => ['Laravel', 'REST API', 'Vue.js']],
              ['slug' => 'business-erp-dashboard', 'cat' => 'app', 'catLabel' => '// custom app', 'year' => '2024', 'title' => 'Business ERP Dashboard', 'order' => 5, 'tint' => 't-sky', 'img' => 'erp-dashboard.svg', 'badge' => null, 'badgeHot' => false, 'desc' => 'HR, payroll, accounts and CRM modules in one dashboard with role-based permissions.', 'tags' => ['Laravel', 'Vue.js', 'API']],
              ['slug' => 'laravel-ecommerce-starter', 'cat' => 'oss', 'catLabel' => '// open source', 'year' => '2025', 'title' => 'Laravel E-Commerce Starter', 'order' => 6, 'tint' => 't-lime', 'img' => 'laravel-ecommerce-starter.svg', 'badge' => 'OPEN SOURCE', 'badgeHot' => false, 'desc' => 'Open-source starter kit for building online stores quickly with Laravel and Bootstrap.', 'tags' => ['Laravel', 'Open Source']],
              ['slug' => 'corporate-company-website', 'cat' => 'web', 'catLabel' => '// website', 'year' => '2023', 'title' => 'Corporate Company Website', 'order' => 7, 'tint' => 't-amber', 'img' => 'corporate-website.svg', 'badge' => null, 'badgeHot' => false, 'desc' => 'SEO-friendly corporate site with CMS, blog, careers and multi-language support.', 'tags' => ['Laravel', 'Bootstrap']],
              ['slug' => 'education-lms-portal', 'cat' => 'web', 'catLabel' => '// website', 'year' => '2023', 'title' => 'Education & LMS Portal', 'order' => 8, 'tint' => 't-violet', 'img' => 'lms-portal.svg', 'badge' => null, 'badgeHot' => false, 'desc' => 'Courses, enrolment, online exams, results and auto-generated certificates.', 'tags' => ['Laravel', 'jQuery', 'MySQL']],
              ['slug' => 'clinic-management-system', 'cat' => 'app', 'catLabel' => '// custom app', 'year' => '2022', 'title' => 'Clinic Management System', 'order' => 9, 'tint' => 't-rose', 'img' => 'clinic-management.svg', 'badge' => null, 'badgeHot' => false, 'desc' => 'Appointments, patient records, prescriptions and billing for clinics.', 'tags' => ['Laravel', 'Ajax', 'Bootstrap']],
              ['slug' => 'courier-api-wrapper', 'cat' => 'oss', 'catLabel' => '// open source', 'year' => '2024', 'title' => 'Courier API Wrapper', 'order' => 10, 'tint' => 't-sky', 'img' => 'courier-api.svg', 'badge' => 'OPEN SOURCE', 'badgeHot' => false, 'desc' => 'Unified PHP package for integrating popular Bangladeshi courier services.', 'tags' => ['PHP', 'Package']],
              ['slug' => 'real-estate-listing-portal', 'cat' => 'web', 'catLabel' => '// website', 'year' => '2022', 'title' => 'Real Estate Listing Portal', 'order' => 11, 'tint' => 't-lime', 'img' => 'real-estate-portal.svg', 'badge' => null, 'badgeHot' => false, 'desc' => 'Property listings with advanced search, map view, agent profiles and enquiries.', 'tags' => ['Laravel', 'Vue.js']],
            ];
          @endphp

          @foreach ($projects as $project)
            <div class="col-md-6 col-lg-4 project-item" data-cat="{{ $project['cat'] }}" data-year="{{ $project['year'] }}" data-title="{{ $project['title'] }}" data-order="{{ $project['order'] }}">
              <div class="card-c card-lift project-card">
                <a href="{{ route('projects.show', $project['slug']) }}" class="thumb {{ $project['tint'] }}">
                  <img src="{{ asset('assets/frontend/img/projects/' . $project['img']) }}" alt="{{ $project['title'] }}" loading="lazy">
                  @if ($project['badge'])
                    <span class="p-badge {{ $project['badgeHot'] ? 'hot' : '' }}">{{ $project['badge'] }}</span>
                  @endif
                </a>
                <div class="project-body">
                  <div class="project-top"><span class="project-cat">{{ $project['catLabel'] }}</span><span class="project-year">{{ $project['year'] }}</span></div>
                  <h5><a href="{{ route('projects.show', $project['slug']) }}">{{ $project['title'] }}</a></h5>
                  <p>{{ $project['desc'] }}</p>
                  <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach ($project['tags'] as $tag)
                      <span class="chip">{{ $tag }}</span>
                    @endforeach
                  </div>
                  <div class="project-actions">
                    <a href="{{ route('projects.show', $project['slug']) }}" class="link-arrow">View details <i class="fa-solid fa-arrow-right"></i></a>
                    <a href="{{ route('projects.show', $project['slug']) }}" class="icon-btn" aria-label="Live preview" title="Live preview"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>

        <div class="empty-state" id="emptyState">
          <i class="fa-solid fa-folder-open d-block"></i>
          <h5>No projects found</h5>
          <p class="text-muted-c mb-3">Try a different keyword or category.</p>
          <button class="btn btn-ghost" type="button" id="resetFilters"><i class="fa-solid fa-rotate-left me-2"></i>Reset filters</button>
        </div>

        <div class="text-center mt-5">
          <button class="btn btn-ghost" type="button" id="loadMore"><i class="fa-solid fa-plus me-2"></i>Load more projects</button>
        </div>
      </div>
    </section>

    <!-- =====================================================
         INDUSTRIES
    ====================================================== -->
    <section class="band" id="industries">
      <div class="container">
        <div class="row g-5 align-items-center">
          <div class="col-lg-4">
            <div class="sec-label reveal">Industries</div>
            <h2 class="sec-title reveal d1">Businesses I've built for</h2>
            <p class="sec-sub mt-3 reveal d2">Different industries, same goal &mdash; software that saves time and grows revenue.</p>
          </div>
          <div class="col-lg-8">
            <div class="row g-3 row-cols-2 row-cols-md-3">
              <div class="col reveal"><div class="industry"><i class="fa-solid fa-shirt"></i>Fashion &amp; Retail</div></div>
              <div class="col reveal d1"><div class="industry"><i class="fa-solid fa-basket-shopping"></i>Grocery</div></div>
              <div class="col reveal d2"><div class="industry"><i class="fa-solid fa-graduation-cap"></i>Education</div></div>
              <div class="col reveal"><div class="industry"><i class="fa-solid fa-stethoscope"></i>Healthcare</div></div>
              <div class="col reveal d1"><div class="industry"><i class="fa-solid fa-house-chimney"></i>Real Estate</div></div>
              <div class="col reveal d2"><div class="industry"><i class="fa-solid fa-industry"></i>Manufacturing</div></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================
         CTA
    ====================================================== -->
    <section>
      <div class="container">
        <div class="cta-band reveal">
          <div class="row align-items-center g-4 position-relative" style="z-index:1">
            <div class="col-lg-8">
              <h2 class="mb-2">Have a project in mind?</h2>
              <p class="mb-0">Let's turn your idea into the next project on this page.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
              <a href="{{ route('home') }}#contact" class="btn btn-dark"><i class="fa-regular fa-paper-plane me-2"></i>Start a Project</a>
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection
