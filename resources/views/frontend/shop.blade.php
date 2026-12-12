@extends('layouts.app')

@section('title', 'Digital Products & Shop — Khayrul Islam Shanto')
@section('meta_description', 'Ready-made Laravel starter kits, e-commerce scripts, POS & inventory tools, and Bootstrap UI templates by Khayrul Islam Shanto.')

@section('content')
    <!-- =====================================================
         PAGE HERO
    ====================================================== -->
    <section class="page-hero pb-5">
      <div class="container">
        <nav class="crumb reveal" aria-label="breadcrumb">
          <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i></a>
          <i class="fa-solid fa-chevron-right"></i>
          <span>Digital Products</span>
        </nav>
        <div class="row align-items-end g-4">
          <div class="col-lg-7">
            <div class="prompt-line reveal d1"><span class="text-accent">khayrul@dev</span>:~$ ls ./products --status=upcoming</div>
            <h1 class="page-title reveal d1">Digital <span class="outline">shop</span><span class="text-accent">.</span></h1>
            <p class="sec-sub reveal d2">Production-ready Laravel starter kits, e-commerce scripts, POS systems and Bootstrap 5 UI templates &mdash; launching soon.</p>
          </div>
          <div class="col-lg-5 reveal d2">
            <div class="hero-stats">
              <div><b><span class="counter" data-count="4">0</span></b><small>Upcoming</small></div>
              <div><b>Laravel 13</b><small>Ready</small></div>
              <div><b>Lifetime</b><small>Updates</small></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================
         PRODUCTS GRID
    ====================================================== -->
    <section class="pt-0" id="shop-products">
      <div class="container">
        @php
          $products = [
            [
              'title' => 'Laravel Admin Starter Kit',
              'desc' => 'Auth, roles, permissions, media manager & dark/light dashboard ready for SaaS and business apps.',
              'tint' => 't-lime',
              'img' => 'laravel-admin-starter.svg',
              'tags' => ['Laravel', 'Sanctum', 'Bootstrap 5'],
            ],
            [
              'title' => 'E-Commerce Script',
              'desc' => 'Complete online store with product variants, cart, coupons, payment gateways and admin panel.',
              'tint' => 't-rose',
              'img' => 'ecommerce-script.svg',
              'tags' => ['Laravel', 'MySQL', 'Redis'],
            ],
            [
              'title' => 'POS & Inventory',
              'desc' => 'Retail point-of-sale with barcode scanning, stock alerts, supplier ledger and daily sales reports.',
              'tint' => 't-sky',
              'img' => 'pos-inventory.svg',
              'tags' => ['Laravel', 'jQuery', 'Ajax'],
            ],
            [
              'title' => 'Bootstrap UI Templates',
              'desc' => 'Modern dark/light responsive HTML templates crafted with Bootstrap 5.3 and clean design tokens.',
              'tint' => 't-violet',
              'img' => 'bootstrap-templates.svg',
              'tags' => ['Bootstrap 5.3', 'HTML5', 'CSS3'],
            ],
          ];
        @endphp

        <div class="row g-4">
          @foreach ($products as $index => $product)
            <div class="col-md-6 col-lg-3 reveal d{{ $index % 4 }}">
              <div class="card-c card-lift product h-100 d-flex flex-column">
                <div class="thumb {{ $product['tint'] }}">
                  <img src="{{ asset('assets/frontend/img/products/' . $product['img']) }}" alt="{{ $product['title'] }}" loading="lazy">
                  <span class="soon">COMING SOON</span>
                </div>
                <div class="product-body flex-grow-1 d-flex flex-column">
                  <h6>{{ $product['title'] }}</h6>
                  <p>{{ $product['desc'] }}</p>
                  <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach ($product['tags'] as $tag)
                      <span class="chip">{{ $tag }}</span>
                    @endforeach
                  </div>
                  <div class="d-flex justify-content-between align-items-center mt-auto">
                    <span class="price">$&mdash;</span>
                    <a href="{{ route('home') }}#contact" class="btn btn-ghost btn-sm">Notify Me <i class="fa-regular fa-bell ms-1"></i></a>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>

        <div class="cta-band mt-5 reveal">
          <div class="row align-items-center g-4 position-relative" style="z-index:1">
            <div class="col-lg-8">
              <h2 class="mb-2">Want early access or a custom license?</h2>
              <p class="mb-0">Subscribe to the newsletter or reach out directly for custom deployments and source licenses.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
              <a href="{{ route('home') }}#contact" class="btn btn-dark"><i class="fa-regular fa-paper-plane me-2"></i>Get Early Access</a>
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection
