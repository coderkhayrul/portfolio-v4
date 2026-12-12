@extends('layouts.app')

@section('title', $page->meta_title ?? 'Digital Products & Shop — Khayrul Islam Shanto')
@section('meta_description', $page->meta_description ?? 'Ready-made Laravel starter kits, e-commerce scripts, POS & inventory tools, and Bootstrap UI templates.')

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
            <p class="sec-sub reveal d2">{{ $page->content_json['status_note'] ?? 'Production-ready Laravel starter kits, e-commerce scripts, POS systems and Bootstrap 5 UI templates — launching soon.' }}</p>
          </div>
          <div class="col-lg-5 reveal d2">
            <div class="hero-stats">
              <div><b><span class="counter" data-count="{{ $products->count() }}">0</span></b><small>Products</small></div>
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
        <div class="row g-4">
          @foreach ($products as $index => $product)
            <div class="col-md-6 col-lg-3 reveal d{{ $index % 4 }}">
              <div class="card-c card-lift product h-100 d-flex flex-column">
                <div class="thumb {{ $product->thumb_tint ?: 't-lime' }}">
                  <img src="{{ asset($product->thumbnail ?: 'assets/frontend/img/products/laravel-admin-starter.svg') }}" alt="{{ $product->title }}" loading="lazy">
                  @if ($product->badge_text)
                    <span class="soon">{{ $product->badge_text }}</span>
                  @endif
                </div>
                <div class="product-body flex-grow-1 d-flex flex-column">
                  <h6>{{ $product->title }}</h6>
                  <p>{{ $product->short_desc }}</p>
                  @if (!empty($product->tags_json))
                    <div class="d-flex flex-wrap gap-2 mb-3">
                      @foreach ($product->tags_json as $tag)
                        <span class="chip">{{ $tag }}</span>
                      @endforeach
                    </div>
                  @endif
                  <div class="d-flex justify-content-between align-items-center mt-auto">
                    <span class="price">{{ $product->price !== null ? '$' . number_format((float) $product->price, 0) : '$—' }}</span>
                    @if ($product->demo_url)
                      <a href="{{ $product->demo_url }}" target="_blank" rel="noopener" class="btn btn-ghost btn-sm">Demo <i class="fa-solid fa-arrow-up-right-from-square ms-1"></i></a>
                    @else
                      <a href="{{ route('home') }}#contact" class="btn btn-ghost btn-sm">Notify Me <i class="fa-regular fa-bell ms-1"></i></a>
                    @endif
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
