@php
  $years = (int) preg_replace('/\D+/', '', (string) ($settings['years_experience'] ?? '5'));
  $projectsDelivered = (int) preg_replace('/\D+/', '', (string) ($settings['projects_delivered'] ?? '50'));
  $companies = (int) preg_replace('/\D+/', '', (string) ($settings['companies_count'] ?? '4'));
  $clients = (int) preg_replace('/\D+/', '', (string) ($settings['happy_clients'] ?? '30'));
  $ownerName = $settings['owner_name'] ?? 'Khayrul Islam Shanto';
@endphp
    <!-- =====================================================
         01 ABOUT
    ====================================================== -->
    <section id="about">
      <div class="container">
        <div class="row g-5 align-items-center">
          <div class="col-lg-6">
            <div class="sec-label reveal">01 &mdash; About</div>
            <h2 class="sec-title reveal d1">{{ $page?->content_json['about_heading'] ?? 'Engineering software that businesses rely on.' }}</h2>
            <div class="about-text mt-4 reveal d2">
              @if (!empty($page?->content_json['about_lead']))
                <p>{{ $page->content_json['about_lead'] }}</p>
              @else
                <p>I'm <strong>{{ $ownerName }}</strong>, a Web Engineer with a deep focus on <strong>software architecture</strong> and more than <strong>{{ $years }} years</strong> of hands-on experience with <strong>PHP &amp; Laravel</strong>.</p>
                <p>I've built many custom applications and websites, and I specialise in <strong>e-commerce</strong>. Today I work as a <strong>Team Lead</strong>, guiding developers, shaping architecture and shipping reliable products to production.</p>
              @endif
            </div>
            <a href="{{ route('about') }}" class="link-arrow mt-2 reveal d3">More about me <i class="fa-solid fa-arrow-right"></i></a>
          </div>
          <div class="col-lg-6">
            <div class="row g-3">
              <div class="col-6 reveal">
                <div class="card-c stat"><div class="num"><span class="counter" data-count="{{ $years }}">0</span><span>+</span></div><p>Years of experience</p></div>
              </div>
              <div class="col-6 reveal d1">
                <div class="card-c stat"><div class="num"><span class="counter" data-count="{{ $projectsDelivered }}">0</span><span>+</span></div><p>Projects delivered</p></div>
              </div>
              <div class="col-6 reveal d2">
                <div class="card-c stat"><div class="num"><span class="counter" data-count="{{ $companies }}">0</span></div><p>Companies worked with</p></div>
              </div>
              <div class="col-6 reveal d3">
                <div class="card-c stat"><div class="num"><span class="counter" data-count="{{ $clients }}">0</span><span>+</span></div><p>Happy clients</p></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
