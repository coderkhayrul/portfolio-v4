@extends('layouts.app')

@section('title', $page->meta_title ?? 'About — Khayrul Islam Shanto | Web Engineer & Laravel Team Lead')
@section('meta_description', $page->meta_description ?? 'About Khayrul Islam Shanto — Web Engineer, Laravel expert, software architecture and e-commerce specialist.')

@section('content')
@php
  $years = (int) preg_replace('/\D+/', '', (string) ($settings['years_experience'] ?? '5'));
  $projectsDelivered = (int) preg_replace('/\D+/', '', (string) ($settings['projects_delivered'] ?? '50'));
  $companies = (int) preg_replace('/\D+/', '', (string) ($settings['companies_count'] ?? '4'));
  $clients = (int) preg_replace('/\D+/', '', (string) ($settings['happy_clients'] ?? '30'));
@endphp
    <!-- =====================================================
         PAGE HERO
    ====================================================== -->
    <section class="page-hero">
      <div class="container">
        <nav class="crumb reveal" aria-label="breadcrumb">
          <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i></a>
          <i class="fa-solid fa-chevron-right"></i>
          <span>About</span>
        </nav>
        <div class="row align-items-end g-4">
          <div class="col-lg-8">
            <div class="prompt-line reveal d1"><span class="text-accent">khayrul@dev</span>:~$ cat about.md</div>
            <h1 class="page-title reveal d1">About <span class="outline">me</span><span class="text-accent">.</span></h1>
            <p class="sec-sub reveal d2">Web Engineer, Laravel specialist and Team Lead &mdash; the person behind the code, and the way I build software.</p>
          </div>
          <div class="col-lg-4 text-lg-end reveal d2">
            <span class="status-pill"><span class="pulse"></span> Open to freelance &amp; contract</span>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================
         01 INTRO
    ====================================================== -->
    <section id="intro" class="pt-0">
      <div class="container">
        <div class="row g-5 align-items-start">
          <div class="col-lg-5">
            <div class="about-photo reveal">
              <div class="profile-card">
                <div class="avatar-frame">
                  <img src="{{ asset('assets/frontend/img/profile.svg') }}" alt="{{ $settings['owner_name'] ?? 'Khayrul Islam Shanto' }}">
                </div>
              </div>
              <div class="float-badge fb-1"><i class="fa-solid fa-user-tie"></i><div><b>Team Lead</b><small>Current role</small></div></div>
              <div class="float-badge fb-2"><i class="fa-brands fa-laravel"></i><div><b>{{ $years }}+ Years</b><small>Laravel &amp; PHP</small></div></div>
            </div>

            <div class="card-c info-card mt-4 reveal d1">
              <div class="info-row"><span><i class="fa-regular fa-user"></i>Name</span><b>{{ $settings['owner_name'] ?? 'Khayrul Islam Shanto' }}</b></div>
              <div class="info-row"><span><i class="fa-solid fa-briefcase"></i>Role</span><b>{{ $settings['role_title'] ?? 'Web Engineer · Team Lead' }}</b></div>
              <div class="info-row"><span><i class="fa-solid fa-location-dot"></i>Based in</span><b>{{ $settings['location'] ?? 'Araihazar, Dhaka, Bangladesh' }}</b></div>
              <div class="info-row"><span><i class="fa-solid fa-award"></i>Experience</span><b>{{ $years }}+ Years</b></div>
              <div class="info-row"><span><i class="fa-regular fa-envelope"></i>Email</span><b><a href="mailto:{{ $settings['contact_email'] ?? 'hello@khayrul.dev' }}">{{ $settings['contact_email'] ?? 'hello@khayrul.dev' }}</a></b></div>
              <div class="info-row"><span><i class="fa-solid fa-language"></i>Languages</span><b>{{ $page->content_json['languages'] ?? 'Bangla, English' }}</b></div>
              <div class="info-row"><span><i class="fa-solid fa-circle-check"></i>Freelance</span><b class="text-accent">Available</b></div>
            </div>
          </div>

          <div class="col-lg-7">
            <div class="sec-label reveal">01 &mdash; Who I am</div>
            <h2 class="sec-title reveal d1">I turn complex business problems into <span class="text-accent">clean, reliable</span> software.</h2>
            <div class="about-text mt-4 reveal d2">
              <p>Hi, I'm <strong>{{ $settings['owner_name'] ?? 'Khayrul Islam Shanto' }}</strong> &mdash; a Web Engineer who loves <strong>software architecture</strong>. For more than <strong>{{ $years }} years</strong> I've been building with <strong>PHP &amp; Laravel</strong>, and I've delivered many custom applications and websites for businesses of different sizes.</p>
              <p>My strongest area is <strong>e-commerce</strong> &mdash; online stores, multi-vendor marketplaces, payment and courier integrations, inventory and order management. I enjoy designing systems that stay fast and maintainable as they grow.</p>
              <p>Today I work as a <strong>Team Lead</strong>: planning architecture, reviewing code, mentoring developers and making sure what we build goes to production safely &mdash; on Ubuntu servers, DigitalOcean, Linode, AWS and Cloudflare.</p>
            </div>

            <div class="signature reveal d2">
              <span class="mono text-muted-c small">&mdash; {{ $settings['owner_name'] ?? 'Khayrul Islam Shanto' }}</span>
            </div>

            <div class="d-flex flex-wrap gap-3 mt-4 reveal d3">
              @if (!empty($settings['cv_path']))
                <a href="{{ route('resume.download') }}" class="btn btn-accent"><i class="fa-solid fa-download me-2"></i>Download CV</a>
              @else
                <a href="{{ route('home') }}#contact" class="btn btn-accent"><i class="fa-solid fa-download me-2"></i>Request CV</a>
              @endif
              <a href="{{ route('home') }}#contact" class="btn btn-ghost"><i class="fa-regular fa-paper-plane me-2"></i>Hire Me</a>
            </div>

            <div class="row g-3 mt-4">
              <div class="col-6 col-md-3 reveal">
                <div class="card-c stat stat-sm"><div class="num"><span class="counter" data-count="{{ $years }}">0</span><span>+</span></div><p>Years</p></div>
              </div>
              <div class="col-6 col-md-3 reveal d1">
                <div class="card-c stat stat-sm"><div class="num"><span class="counter" data-count="{{ $projectsDelivered }}">0</span><span>+</span></div><p>Projects</p></div>
              </div>
              <div class="col-6 col-md-3 reveal d2">
                <div class="card-c stat stat-sm"><div class="num"><span class="counter" data-count="{{ $companies }}">0</span></div><p>Companies</p></div>
              </div>
              <div class="col-6 col-md-3 reveal d3">
                <div class="card-c stat stat-sm"><div class="num"><span class="counter" data-count="{{ $clients }}">0</span><span>+</span></div><p>Clients</p></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================
         02 NOW
    ====================================================== -->
    <section id="now" class="band">
      <div class="container">
        <div class="row g-5 align-items-center">
          <div class="col-lg-5">
            <div class="sec-label reveal">02 &mdash; Now</div>
            <h2 class="sec-title reveal d1">What I'm doing right now</h2>
            <p class="sec-sub mt-3 reveal d2">A quick snapshot of my current focus, what I'm learning and whether I can take on new work.</p>
          </div>
          <div class="col-lg-7 reveal d1">
            <div class="terminal">
              <div class="terminal-bar"><span class="r"></span><span class="y"></span><span class="g"></span><small>now.json</small></div>
              <div class="terminal-body now-panel">
                <div class="now-row"><span class="k">focus</span><span class="v">{{ $page->content_json['now_focus'] ?? 'Leading the dev team & designing scalable Laravel architecture' }}</span></div>
                <div class="now-row"><span class="k">building</span><span class="v">E-commerce &amp; custom business applications</span></div>
                <div class="now-row"><span class="k">learning</span><span class="v">System design, queues &amp; high-traffic optimisation</span></div>
                <div class="now-row"><span class="k">side</span><span class="v">Digital products &mdash; Laravel starter kits &amp; scripts</span></div>
                <div class="now-row"><span class="k">availability</span><span class="v"><span class="pulse d-inline-block me-2"></span>Open for freelance &amp; contract projects</span></div>
                <div class="now-row"><span class="k">updated</span><span class="v text-muted-c" id="nowUpdated">Dec 2026</span></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================
         03 HOW I WORK
    ====================================================== -->
    <section id="process">
      <div class="container">
        <div class="row align-items-end mb-5 g-3">
          <div class="col-lg-7">
            <div class="sec-label reveal">03 &mdash; Process</div>
            <h2 class="sec-title reveal d1">How I work with clients</h2>
            <p class="sec-sub mt-3 reveal d2">A clear, step-by-step process so you always know what's happening and what comes next.</p>
          </div>
          <div class="col-lg-5 text-lg-end reveal d2"><span class="swipe-hint"><i class="fa-solid fa-hand-pointer"></i> swipe to explore</span></div>
        </div>
        <div class="row g-4 swipe-row">
          <div class="col-md-6 col-lg-4 reveal"><div class="card-c card-lift step"><div class="step-top"><span class="step-num">01</span><i class="fa-solid fa-comments"></i></div><h5>Discover</h5><p>We talk about your goals, users and budget. I ask the right questions to understand the real problem.</p></div></div>
          <div class="col-md-6 col-lg-4 reveal d1"><div class="card-c card-lift step"><div class="step-top"><span class="step-num">02</span><i class="fa-solid fa-sitemap"></i></div><h5>Plan &amp; Architect</h5><p>Database design, modules, timeline and a clear scope &mdash; so there are no surprises later.</p></div></div>
          <div class="col-md-6 col-lg-4 reveal d2"><div class="card-c card-lift step"><div class="step-top"><span class="step-num">03</span><i class="fa-solid fa-pen-ruler"></i></div><h5>Design</h5><p>Modern, responsive UI that works perfectly on mobile, tablet and desktop.</p></div></div>
          <div class="col-md-6 col-lg-4 reveal"><div class="card-c card-lift step"><div class="step-top"><span class="step-num">04</span><i class="fa-solid fa-code"></i></div><h5>Develop</h5><p>Clean Laravel code with regular progress updates and demo links you can review.</p></div></div>
          <div class="col-md-6 col-lg-4 reveal d1"><div class="card-c card-lift step"><div class="step-top"><span class="step-num">05</span><i class="fa-solid fa-vial-circle-check"></i></div><h5>Test &amp; Launch</h5><p>Testing, security checks and a smooth deployment to a production server with SSL.</p></div></div>
          <div class="col-md-6 col-lg-4 reveal d2"><div class="card-c card-lift step"><div class="step-top"><span class="step-num">06</span><i class="fa-solid fa-headset"></i></div><h5>Support</h5><p>After launch I stay available for fixes, improvements and new features.</p></div></div>
        </div>
      </div>
    </section>

    <!-- =====================================================
         04 VALUES
    ====================================================== -->
    <section id="values" class="band">
      <div class="container">
        <div class="row g-5">
          <div class="col-lg-4">
            <div class="sec-label reveal">04 &mdash; Principles</div>
            <h2 class="sec-title reveal d1">What I bring to every project</h2>
            <p class="sec-sub mt-3 reveal d2">The standards I hold myself and my team to.</p>
          </div>
          <div class="col-lg-8">
            <div class="row g-4">
              <div class="col-md-6 reveal"><div class="value-item"><i class="fa-solid fa-diagram-project"></i><div><h5>Clean architecture</h5><p>Well-structured, documented code that other developers can easily maintain and extend.</p></div></div></div>
              <div class="col-md-6 reveal d1"><div class="value-item"><i class="fa-solid fa-gauge-high"></i><div><h5>Performance first</h5><p>Optimised queries, caching and fast pages &mdash; because speed directly affects sales.</p></div></div></div>
              <div class="col-md-6 reveal d2"><div class="value-item"><i class="fa-solid fa-shield-halved"></i><div><h5>Security by default</h5><p>Validation, permissions, SSL and secure server setup on every project.</p></div></div></div>
              <div class="col-md-6 reveal d3"><div class="value-item"><i class="fa-solid fa-handshake"></i><div><h5>Honest communication</h5><p>Clear estimates, regular updates and on-time delivery &mdash; no hidden surprises.</p></div></div></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================
         05 JOURNEY (Experience)
    ====================================================== -->
    <section id="journey">
      <div class="container">
        <div class="row g-5">
          <div class="col-lg-4">
            <div class="sticky-lg-top" style="top: 110px;">
              <div class="sec-label reveal">05 &mdash; Journey</div>
              <h2 class="sec-title reveal d1">My career so far</h2>
              <p class="sec-sub mt-3 reveal d2">From junior developer to team lead &mdash; every role taught me something new about building and shipping software.</p>
              <div class="journey-summary reveal d3">
                <div><b>{{ $experiences->count() }}</b><small>Companies</small></div>
                <div><b>{{ $years }}+</b><small>Years</small></div>
                <div><b>1</b><small>Team led</small></div>
              </div>
            </div>
          </div>
          <div class="col-lg-8">
            <div class="timeline">
              @foreach ($experiences as $exp)
                <div class="tl-item {{ $exp->is_current ? 'current' : '' }} reveal">
                  <div class="card-c tl-card">
                    @if ($exp->is_current)
                      <div class="d-flex justify-content-between flex-wrap gap-2 align-items-center">
                        <span class="tl-date">{{ $exp->period }}</span><span class="badge-now">CURRENT</span>
                      </div>
                    @else
                      <span class="tl-date">{{ $exp->period }}</span>
                    @endif
                    <h5>{{ $exp->role }}</h5>
                    <div class="tl-company"><i class="fa-regular fa-building me-1"></i> {{ $exp->company }}</div>
                    @if (!empty($exp->highlights_json))
                      <ul class="tl-points">
                        @foreach ($exp->highlights_json as $highlight)
                          <li>{{ $highlight }}</li>
                        @endforeach
                      </ul>
                    @elseif ($exp->description)
                      <p>{{ $exp->description }}</p>
                    @endif
                    @if (!empty($exp->tags_json))
                      <div class="d-flex flex-wrap gap-2">
                        @foreach ($exp->tags_json as $tag)
                          <span class="chip">{{ $tag }}</span>
                        @endforeach
                      </div>
                    @endif
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================
         06 TECH STACK
    ====================================================== -->
    <section id="stack" class="band">
      <div class="container">
        <div class="text-center mb-5">
          <div class="sec-label reveal">06 &mdash; Tech Stack</div>
          <h2 class="sec-title reveal d1">Tools I work with every day</h2>
        </div>
        <div class="row g-3 row-cols-3 row-cols-md-4 row-cols-lg-6 justify-content-center">
          @foreach ($skills as $skill)
            <div class="col reveal">
              <div class="tech">
                <i class="{{ $skill->icon_class ?: 'fa-solid fa-code' }}" style="color:{{ $skill->icon_color ?: 'var(--accent-ink)' }}"></i>
                <span>{{ $skill->name }}</span>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>

    <!-- =====================================================
         07 FAQ
    ====================================================== -->
    <section id="faq">
      <div class="container">
        <div class="row g-5">
          <div class="col-lg-4">
            <div class="sec-label reveal">07 &mdash; FAQ</div>
            <h2 class="sec-title reveal d1">Questions clients often ask</h2>
            <p class="sec-sub mt-3 reveal d2">Can't find your answer? Just send me a message.</p>
            <a href="{{ route('home') }}#contact" class="btn btn-ghost mt-3 reveal d3"><i class="fa-regular fa-comment-dots me-2"></i>Ask a question</a>
          </div>
          <div class="col-lg-8 reveal d1">
            <div class="accordion faq" id="faqAcc">
              <div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#f1">Do you work with clients outside Bangladesh?</button></h3><div id="f1" class="accordion-collapse collapse show" data-bs-parent="#faqAcc"><div class="accordion-body">Yes. I work remotely with clients worldwide and communicate through email, WhatsApp, Google Meet or Zoom &mdash; whatever suits you best.</div></div></div>
              <div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f2">How long does a typical project take?</button></h3><div id="f2" class="accordion-collapse collapse" data-bs-parent="#faqAcc"><div class="accordion-body">It depends on the scope. A business website usually takes 1&ndash;3 weeks, while a full e-commerce platform or custom application can take 1&ndash;3 months. You'll get a clear timeline before we start.</div></div></div>
              <div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f3">Will I own the source code?</button></h3><div id="f3" class="accordion-collapse collapse" data-bs-parent="#faqAcc"><div class="accordion-body">Yes. After final payment, you receive the complete source code and full ownership of your project.</div></div></div>
              <div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f4">Do you provide support after launch?</button></h3><div id="f4" class="accordion-collapse collapse" data-bs-parent="#faqAcc"><div class="accordion-body">Yes. Every project includes a free support period for bug fixes, and I offer monthly maintenance plans for updates, backups and new features.</div></div></div>
              <div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f5">Can you work on an existing Laravel project?</button></h3><div id="f5" class="accordion-collapse collapse" data-bs-parent="#faqAcc"><div class="accordion-body">Absolutely. I can fix bugs, improve performance, upgrade Laravel versions or add new features to your existing application.</div></div></div>
            </div>
          </div>
        </div>

        <div class="cta-band mt-5 reveal">
          <div class="row align-items-center g-4 position-relative" style="z-index:1">
            <div class="col-lg-8">
              <h2 class="mb-2">Like what you see? Let's work together.</h2>
              <p class="mb-0">Tell me about your idea &mdash; I'll reply within 24 hours.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
              <a href="{{ route('home') }}#contact" class="btn btn-dark"><i class="fa-regular fa-paper-plane me-2"></i>Start a Project</a>
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection
