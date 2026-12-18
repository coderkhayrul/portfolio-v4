@php
  $shopEnabled = ($settings['shop_enabled'] ?? '0') === '1';
@endphp
    <!-- =====================================================
         07 DIGITAL PRODUCTS
    ====================================================== -->
    <section id="products">
      <div class="container">
        <div class="row align-items-end mb-5 g-3">
          <div class="col-lg-7">
            <div class="sec-label reveal">07 &mdash; Digital Products</div>
            <h2 class="sec-title reveal d1">{{ $page?->content_json['products_heading'] ?? 'Ready-made tools for developers & businesses' }}</h2>
            <p class="sec-sub mt-3 reveal d2">{{ $shopEnabled ? 'Scripts, templates and starter kits — available now.' : 'Scripts, templates and starter kits — launching soon.' }}</p>
          </div>
          <div class="col-lg-5 text-lg-end reveal d2">
            <a href="{{ route('shop') }}" class="link-arrow">Visit shop <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="row g-4 swipe-row">
          @foreach ($products->take(4) as $index => $product)
            @php
              $isComing = in_array($product->status, ['coming_soon', 'coming'], true);
              $badge = $product->badge_text ?: ($isComing ? 'COMING SOON' : null);
              $priceLabel = (!$shopEnabled && $isComing) || $product->price === null
                ? '$—'
                : '$'.rtrim(rtrim(number_format((float) $product->price, 2), '0'), '.');
            @endphp
            <div class="col-md-6 col-lg-3 reveal d{{ $index % 4 }}">
              <div class="card-c card-lift product">
                <div class="thumb {{ $product->thumb_tint ?: 't-lime' }}">
                  <img src="{{ asset($product->thumbnail ?: 'assets/frontend/img/products/laravel-admin-starter.svg') }}" alt="{{ $product->title }}" loading="lazy">
                  @if ($badge)
                    <span class="soon">{{ $badge }}</span>
                  @endif
                </div>
                <div class="product-body">
                  <h3 class="h6">{{ $product->title }}</h3>
                  <p>{{ $product->short_desc }}</p>
                  <div class="d-flex justify-content-between align-items-center">
                    <span class="price">
                      {{ $priceLabel }}
                      @if ($shopEnabled && $product->old_price !== null)
                        <del class="text-muted-c small ms-1">${{ rtrim(rtrim(number_format((float) $product->old_price, 2), '0'), '.') }}</del>
                      @endif
                    </span>
                    <a href="{{ route('shop') }}" class="icon-btn" aria-label="View {{ $product->title }}"><i class="fa-solid fa-arrow-right"></i></a>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
