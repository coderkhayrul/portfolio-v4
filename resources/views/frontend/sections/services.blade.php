    <!-- =====================================================
         02 SERVICES
    ====================================================== -->
    <section id="services" style="background: var(--bg-2); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
      <div class="container">
        <div class="row align-items-end mb-5 g-3">
          <div class="col-lg-7">
            <div class="sec-label reveal">02 &mdash; Services</div>
            <h2 class="sec-title reveal d1">{{ $page?->content_json['services_heading'] ?? 'What I can do for you' }}</h2>
            <p class="sec-sub mt-3 reveal d2">{{ $page?->content_json['services_sub'] ?? 'End-to-end solutions — from pixel-perfect interfaces to robust back-ends and production servers.' }}</p>
          </div>
          <div class="col-lg-5 text-lg-end reveal d2">
            <span class="swipe-hint"><i class="fa-solid fa-hand-pointer"></i> swipe to explore</span>
            <a href="{{ route('services') }}" class="link-arrow d-none d-md-inline-flex">All services <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>

        <div class="row g-4 swipe-row">
          @foreach ($services->take(6) as $index => $service)
            <div class="col-md-6 col-lg-4 reveal d{{ $index % 3 }}">
              <div class="card-c card-lift service">
                <span class="num-tag">/{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                <div class="service-icon"><i class="{{ $service->icon }}"></i></div>
                <h3 class="h4">{{ $service->title }}</h3>
                <p>{{ $service->short_desc }}</p>
                @if (!empty($service->features))
                  <ul>
                    @foreach (array_slice($service->features, 0, 3) as $feature)
                      <li><i class="fa-solid fa-circle"></i>{{ $feature }}</li>
                    @endforeach
                  </ul>
                @endif
                <a href="{{ route('services') }}#{{ $service->slug }}" class="link-arrow" aria-label="Learn more about {{ $service->title }}">Learn more <span class="visually-hidden">about {{ $service->title }}</span><i class="fa-solid fa-arrow-right"></i></a>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
