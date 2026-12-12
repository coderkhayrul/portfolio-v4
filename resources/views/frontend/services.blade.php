@extends('layouts.app')

@section('title', $page->meta_title ?? 'Services — Khayrul Islam Shanto | Web Design, Laravel Development & E-Commerce')
@section('meta_description', $page->meta_description ?? 'End-to-end Laravel web development, custom software, e-commerce, and server deployment.')

@section('content')
    <!-- =====================================================
         PAGE HERO
    ====================================================== -->
    <section class="page-hero pb-5">
      <div class="container">
        <nav class="crumb reveal" aria-label="breadcrumb">
          <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i></a>
          <i class="fa-solid fa-chevron-right"></i>
          <span>Services</span>
        </nav>
        <div class="row align-items-end g-4">
          <div class="col-lg-7">
            <div class="prompt-line reveal d1"><span class="text-accent">khayrul@dev</span>:~$ cat services.json</div>
            <h1 class="page-title reveal d1">What I <span class="outline">do</span><span class="text-accent">.</span></h1>
            <p class="sec-sub reveal d2">From design to deployment &mdash; I help businesses launch websites, custom software and online stores that are fast, secure and built to grow.</p>
            <div class="d-flex flex-wrap gap-3 mt-4 reveal d3">
              <a href="{{ route('home') }}#contact" class="btn btn-accent"><i class="fa-regular fa-paper-plane me-2"></i>Start a Project</a>
              <a href="#pricing" class="btn btn-ghost"><i class="fa-solid fa-tags me-2"></i>See Pricing</a>
            </div>
          </div>
          <div class="col-lg-5 reveal d2">
            <div class="hero-stats">
              <div><b><span class="counter" data-count="{{ $services->count() }}">0</span></b><small>Services</small></div>
              <div><b><span class="counter" data-count="{{ (int) preg_replace('/\D+/', '', (string) ($settings['projects_delivered'] ?? '50')) }}">0</span><span>+</span></b><small>Projects</small></div>
              <div><b>&lt;<span class="counter" data-count="24">0</span>h</b><small>Reply time</small></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================
         OVERVIEW
    ====================================================== -->
    <section class="pt-0" id="overview">
      <div class="container">
        <div class="row g-4">
          @foreach ($services as $index => $service)
            <div class="col-md-6 col-lg-4 reveal d{{ $index % 3 }}">
              <a href="#{{ $service->slug }}" class="card-c card-lift service d-block h-100">
                <span class="num-tag">/{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                <div class="service-icon"><i class="{{ $service->icon }}"></i></div>
                <h4>{{ $service->title }}</h4>
                <p>{{ $service->short_desc }}</p>
                <span class="link-arrow">See details <i class="fa-solid fa-arrow-down"></i></span>
              </a>
            </div>
          @endforeach
        </div>
      </div>
    </section>

    <!-- =====================================================
         SERVICE DETAILS
    ====================================================== -->
    <section class="band pt-0" id="details">
      <nav class="svc-nav" data-toc aria-label="Services">
        @foreach ($services as $index => $service)
          <a href="#{{ $service->slug }}" class="{{ $index === 0 ? 'active' : '' }}"><i class="{{ $service->icon }}"></i>{{ $service->title }}</a>
        @endforeach
      </nav>
      <div class="container">
        @php
          $visualImages = [
            'assets/frontend/img/projects/corporate-website.svg',
            'assets/frontend/img/projects/erp-dashboard.svg',
            'assets/frontend/img/projects/inventory-pos.svg',
            'assets/frontend/img/projects/multi-vendor-marketplace.svg',
            'assets/frontend/img/projects/laravel-ecommerce-starter.svg',
            'assets/frontend/img/projects/gallery-dashboard.svg',
          ];
        @endphp
        @foreach ($services as $index => $service)
          <div class="svc-detail" id="{{ $service->slug }}">
            <div class="row g-5 align-items-center {{ $index % 2 === 1 ? 'flex-lg-row-reverse' : '' }}">
              <div class="col-lg-6 reveal">
                <div class="svc-visual">
                  <img src="{{ asset($visualImages[$index % count($visualImages)]) }}" alt="{{ $service->title }}" loading="lazy">
                  <span class="svc-badge"><i class="{{ $service->icon }}"></i>{{ $service->title }}</span>
                </div>
              </div>
              <div class="col-lg-6 reveal d1">
                <div class="sec-label">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }} &mdash; Service</div>
                <h2 class="svc-title">{{ $service->title }}</h2>
                <p class="svc-lead">{{ $service->short_desc }}</p>
                @if ($service->full_desc)
                  <p class="text-muted-c">{{ $service->full_desc }}</p>
                @endif
                @if (!empty($service->features))
                  <h6 class="side-title mt-4">// what's included</h6>
                  <ul class="svc-list">
                    @foreach ($service->features as $feature)
                      <li><i class="fa-solid fa-check"></i>{{ $feature }}</li>
                    @endforeach
                  </ul>
                @endif
                @if (!empty($service->deliverables_json))
                  <h6 class="side-title mt-4">// deliverables</h6>
                  <div class="d-flex flex-wrap gap-2 mb-4">
                    @foreach ($service->deliverables_json as $deliverable)
                      <span class="chip"><i class="fa-regular fa-file-lines"></i>{{ $deliverable }}</span>
                    @endforeach
                  </div>
                @endif
                @if (!empty($service->tech_json))
                  <div class="d-flex flex-wrap gap-2 mb-4">
                    @foreach ($service->tech_json as $tech)
                      <span class="skill-tag m-0">{{ $tech }}</span>
                    @endforeach
                  </div>
                @endif
                <div class="svc-foot">
                  <div><small>Starting from</small><b>{{ $service->price_label ?? 'Custom' }}</b></div>
                  <a href="{{ route('home') }}#contact" class="btn btn-accent">Get a Quote <i class="fa-solid fa-arrow-right ms-1"></i></a>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </section>

    <!-- =====================================================
         PROCESS & PRICING
    ====================================================== -->
    <section id="process">
      <div class="container">
        <div class="text-center mb-5">
          <div class="sec-label reveal">Process</div>
          <h2 class="sec-title reveal d1">Simple steps, no surprises</h2>
          <p class="sec-sub mx-auto mt-3 reveal d2">A transparent workflow so you always know what's happening.</p>
        </div>
        <div class="flow">
          <div class="flow-step reveal"><span class="flow-icon"><i class="fa-solid fa-comments"></i><em>01</em></span><b>Discuss</b><small>Free call to understand your goals</small></div>
          <div class="flow-step reveal d1"><span class="flow-icon"><i class="fa-solid fa-file-signature"></i><em>02</em></span><b>Proposal</b><small>Scope, timeline &amp; fixed price</small></div>
          <div class="flow-step reveal d2"><span class="flow-icon"><i class="fa-solid fa-pen-ruler"></i><em>03</em></span><b>Design</b><small>UI you review &amp; approve</small></div>
          <div class="flow-step reveal"><span class="flow-icon"><i class="fa-solid fa-code"></i><em>04</em></span><b>Develop</b><small>Weekly progress &amp; demo links</small></div>
          <div class="flow-step reveal d1"><span class="flow-icon"><i class="fa-solid fa-rocket"></i><em>05</em></span><b>Launch</b><small>Testing, deploy &amp; handover</small></div>
          <div class="flow-step reveal d2"><span class="flow-icon"><i class="fa-solid fa-headset"></i><em>06</em></span><b>Support</b><small>Fixes &amp; improvements</small></div>
        </div>
      </div>
    </section>

    <section class="band" id="pricing">
      <div class="container">
        <div class="text-center mb-5">
          <div class="sec-label reveal">Pricing</div>
          <h2 class="sec-title reveal d1">Packages that fit your budget</h2>
          <p class="sec-sub mx-auto mt-3 reveal d2">Starting prices &mdash; every project gets a fixed quote after a free consultation.</p>
        </div>
        <div class="row g-4 align-items-stretch swipe-row">
          <div class="col-md-6 col-lg-4 reveal">
            <div class="plan">
              <h5>Starter</h5>
              <p class="plan-sub">For personal brands &amp; small businesses</p>
              <div class="plan-price"><b>$299</b><small>one-time</small></div>
              <ul><li><i class="fa-solid fa-check"></i>Up to 5 pages</li><li><i class="fa-solid fa-check"></i>Responsive design</li><li><i class="fa-solid fa-check"></i>Contact form</li><li><i class="fa-solid fa-check"></i>Basic SEO setup</li><li><i class="fa-solid fa-check"></i>SSL &amp; deployment</li><li><i class="fa-solid fa-check"></i>15 days free support</li><li class="no"><i class="fa-solid fa-xmark"></i>Admin panel</li><li class="no"><i class="fa-solid fa-xmark"></i>E-commerce</li></ul>
              <a href="{{ route('home') }}#contact" class="btn btn-ghost w-100">Get Started <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 reveal d1">
            <div class="plan hot">
              <span class="plan-flag">MOST POPULAR</span>
              <h5>Business</h5>
              <p class="plan-sub">For growing businesses &amp; online stores</p>
              <div class="plan-price"><b>$999</b><small>one-time</small></div>
              <ul><li><i class="fa-solid fa-check"></i>Up to 15 pages / modules</li><li><i class="fa-solid fa-check"></i>Laravel admin panel</li><li><i class="fa-solid fa-check"></i>E-commerce or booking</li><li><i class="fa-solid fa-check"></i>Payment gateway integration</li><li><i class="fa-solid fa-check"></i>Speed &amp; SEO optimisation</li><li><i class="fa-solid fa-check"></i>30 days free support</li></ul>
              <a href="{{ route('home') }}#contact" class="btn btn-accent w-100">Get Started <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 reveal d2">
            <div class="plan">
              <h5>Custom</h5>
              <p class="plan-sub">For complex apps, ERP &amp; marketplaces</p>
              <div class="plan-price"><b>Let's talk</b><small>custom quote</small></div>
              <ul><li><i class="fa-solid fa-check"></i>Software architecture</li><li><i class="fa-solid fa-check"></i>Unlimited modules</li><li><i class="fa-solid fa-check"></i>Roles &amp; permissions</li><li><i class="fa-solid fa-check"></i>API &amp; third-party integration</li><li><i class="fa-solid fa-check"></i>Server setup &amp; scaling</li><li><i class="fa-solid fa-check"></i>60 days free support</li></ul>
              <a href="{{ route('home') }}#contact" class="btn btn-ghost w-100">Request a Quote <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
          </div>
        </div>
        <p class="text-center text-muted-c small mt-4 mono reveal">* {{ $page->content_json['currency_note'] ?? 'prices in USD · local (BDT) pricing available on request' }}</p>
      </div>
    </section>
@endsection
