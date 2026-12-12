    <!-- =====================================================
         07 DIGITAL PRODUCTS (Coming soon)
    ====================================================== -->
    <section id="products">
      <div class="container">
        <div class="row align-items-end mb-5 g-3">
          <div class="col-lg-7">
            <div class="sec-label reveal">07 &mdash; Digital Products</div>
            <h2 class="sec-title reveal d1">Ready-made tools for developers &amp; businesses</h2>
            <p class="sec-sub mt-3 reveal d2">Scripts, templates and starter kits &mdash; launching soon.</p>
          </div>
          <div class="col-lg-5 text-lg-end reveal d2">
            <a href="{{ route('shop') }}" class="link-arrow">Visit shop <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="row g-4 swipe-row">
          @foreach ($products as $index => $product)
            <div class="col-md-6 col-lg-3 reveal d{{ $index % 4 }}">
              <div class="card-c card-lift product">
                <div class="thumb {{ $product->thumb_tint ?: 't-lime' }}">
                  <img src="{{ asset($product->thumbnail ?: 'assets/frontend/img/products/laravel-admin-starter.svg') }}" alt="{{ $product->title }}" loading="lazy">
                  @if ($product->badge_text)
                    <span class="soon">{{ $product->badge_text }}</span>
                  @endif
                </div>
                <div class="product-body">
                  <h6>{{ $product->title }}</h6>
                  <p>{{ $product->short_desc }}</p>
                  <div class="d-flex justify-content-between align-items-center">
                    <span class="price">{{ $product->price !== null ? '$' . number_format((float) $product->price, 0) : '$—' }}</span>
                    <a href="{{ route('shop') }}" class="icon-btn" aria-label="View"><i class="fa-solid fa-arrow-right"></i></a>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
