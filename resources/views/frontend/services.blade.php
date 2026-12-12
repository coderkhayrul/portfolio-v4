@extends('layouts.app')

@section('title', 'Services — Khayrul Islam Shanto | Web Design, Laravel Development & E-Commerce')
@section('meta_description', 'Services by Khayrul Islam Shanto — Web Engineer, Laravel expert, software architecture and e-commerce specialist. Custom software, websites and e-commerce solutions.')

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
              <div><b><span class="counter" data-count="6">0</span></b><small>Services</small></div>
              <div><b><span class="counter" data-count="50">0</span><span>+</span></b><small>Projects</small></div>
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
          <div class="col-md-6 col-lg-4 reveal">
            <a href="#web-design" class="card-c card-lift service d-block h-100">
              <span class="num-tag">/01</span>
              <div class="service-icon"><i class="fa-solid fa-pen-ruler"></i></div>
              <h4>Web Designing</h4>
              <p>Modern, responsive and conversion-focused interfaces that look great on every screen &mdash; from mobile to large desktops.</p>
              <span class="link-arrow">See details <i class="fa-solid fa-arrow-down"></i></span>
            </a>
          </div>
          <div class="col-md-6 col-lg-4 reveal d1">
            <a href="#web-development" class="card-c card-lift service d-block h-100">
              <span class="num-tag">/02</span>
              <div class="service-icon"><i class="fa-solid fa-code"></i></div>
              <h4>Web Development</h4>
              <p>Fast, secure and SEO-friendly websites and web apps built on Laravel with clean, maintainable code.</p>
              <span class="link-arrow">See details <i class="fa-solid fa-arrow-down"></i></span>
            </a>
          </div>
          <div class="col-md-6 col-lg-4 reveal d2">
            <a href="#custom-application" class="card-c card-lift service d-block h-100">
              <span class="num-tag">/03</span>
              <div class="service-icon"><i class="fa-solid fa-cubes"></i></div>
              <h4>Custom Application</h4>
              <p>Tailor-made business software &mdash; ERP, POS, CRM, inventory and accounting systems designed around how you work.</p>
              <span class="link-arrow">See details <i class="fa-solid fa-arrow-down"></i></span>
            </a>
          </div>
          <div class="col-md-6 col-lg-4 reveal">
            <a href="#ecommerce" class="card-c card-lift service d-block h-100">
              <span class="num-tag">/04</span>
              <div class="service-icon"><i class="fa-solid fa-cart-shopping"></i></div>
              <h4>E-Commerce Solutions</h4>
              <p>Complete online stores and multi-vendor marketplaces with payments, courier integration and order management.</p>
              <span class="link-arrow">See details <i class="fa-solid fa-arrow-down"></i></span>
            </a>
          </div>
          <div class="col-md-6 col-lg-4 reveal d1">
            <a href="#server-deployment" class="card-c card-lift service d-block h-100">
              <span class="num-tag">/05</span>
              <div class="service-icon"><i class="fa-solid fa-server"></i></div>
              <h4>Server &amp; Deployment</h4>
              <p>Production-ready deployment on Ubuntu, DigitalOcean, Linode and AWS with SSL, Cloudflare and backups.</p>
              <span class="link-arrow">See details <i class="fa-solid fa-arrow-down"></i></span>
            </a>
          </div>
          <div class="col-md-6 col-lg-4 reveal d2">
            <a href="#maintenance" class="card-c card-lift service d-block h-100">
              <span class="num-tag">/06</span>
              <div class="service-icon"><i class="fa-solid fa-screwdriver-wrench"></i></div>
              <h4>Maintenance &amp; Support</h4>
              <p>Bug fixes, performance tuning, Laravel upgrades and ongoing support for your existing applications.</p>
              <span class="link-arrow">See details <i class="fa-solid fa-arrow-down"></i></span>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================
         SERVICE DETAILS
    ====================================================== -->
    <section class="band pt-0" id="details">
      <nav class="svc-nav" data-toc aria-label="Services">
        <a href="#web-design" class="active"><i class="fa-solid fa-pen-ruler"></i>Web Designing</a>
        <a href="#web-development"><i class="fa-solid fa-code"></i>Web Development</a>
        <a href="#custom-application"><i class="fa-solid fa-cubes"></i>Custom Application</a>
        <a href="#ecommerce"><i class="fa-solid fa-cart-shopping"></i>E-Commerce Solutions</a>
        <a href="#server-deployment"><i class="fa-solid fa-server"></i>Server &amp; Deployment</a>
        <a href="#maintenance"><i class="fa-solid fa-screwdriver-wrench"></i>Maintenance &amp; Support</a>
      </nav>
      <div class="container">
        <div class="svc-detail" id="web-design">
          <div class="row g-5 align-items-center">
            <div class="col-lg-6 reveal">
              <div class="svc-visual">
                <img src="{{ asset('assets/frontend/img/projects/corporate-website.svg') }}" alt="Web Designing" loading="lazy">
                <span class="svc-badge"><i class="fa-solid fa-pen-ruler"></i>Web Designing</span>
              </div>
            </div>
            <div class="col-lg-6 reveal d1">
              <div class="sec-label">01 &mdash; Service</div>
              <h2 class="svc-title">Web Designing</h2>
              <p class="svc-lead">Modern, responsive and conversion-focused interfaces that look great on every screen &mdash; from mobile to large desktops.</p>
              <p class="text-muted-c">I design clean layouts with clear typography, strong visual hierarchy and a mobile-first approach, so your visitors understand your business quickly and take action.</p>
              <h6 class="side-title mt-4">// what's included</h6>
              <ul class="svc-list">
                <li><i class="fa-solid fa-check"></i>Responsive design for mobile, tablet &amp; desktop</li>
                <li><i class="fa-solid fa-check"></i>Landing pages &amp; business websites</li>
                <li><i class="fa-solid fa-check"></i>UI kits built with Bootstrap or Tailwind</li>
                <li><i class="fa-solid fa-check"></i>Speed-friendly, SEO-ready markup</li>
                <li><i class="fa-solid fa-check"></i>Redesign of existing websites</li>
              </ul>
              <h6 class="side-title mt-4">// deliverables</h6>
              <div class="d-flex flex-wrap gap-2 mb-4"><span class="chip"><i class="fa-regular fa-file-lines"></i>Figma / HTML design</span><span class="chip"><i class="fa-regular fa-file-lines"></i>Responsive pages</span><span class="chip"><i class="fa-regular fa-file-lines"></i>Source files</span></div>
              <div class="d-flex flex-wrap gap-2 mb-4"><span class="skill-tag m-0"><i class="fa-brands fa-html5" style="color:#e34f26"></i>HTML5</span><span class="skill-tag m-0"><i class="fa-brands fa-css3-alt" style="color:#1572b6"></i>CSS3</span><span class="skill-tag m-0"><i class="fa-brands fa-bootstrap" style="color:#7952b3"></i>Bootstrap</span><span class="skill-tag m-0"><i class="fa-solid fa-wind" style="color:#38bdf8"></i>Tailwind</span></div>
              <div class="svc-foot">
                <div><small>Starting from</small><b>$150</b></div>
                <a href="{{ route('home') }}#contact" class="btn btn-accent">Get a Quote <i class="fa-solid fa-arrow-right ms-1"></i></a>
              </div>
            </div>
          </div>
        </div>

        <div class="svc-detail" id="web-development">
          <div class="row g-5 align-items-center flex-lg-row-reverse">
            <div class="col-lg-6 reveal">
              <div class="svc-visual">
                <img src="{{ asset('assets/frontend/img/projects/erp-dashboard.svg') }}" alt="Web Development" loading="lazy">
                <span class="svc-badge"><i class="fa-solid fa-code"></i>Web Development</span>
              </div>
            </div>
            <div class="col-lg-6 reveal d1">
              <div class="sec-label">02 &mdash; Service</div>
              <h2 class="svc-title">Web Development</h2>
              <p class="svc-lead">Fast, secure and SEO-friendly websites and web apps built on Laravel with clean, maintainable code.</p>
              <p class="text-muted-c">From a business website with an admin panel to a full web application, I build with Laravel best practices &mdash; structured code, proper validation and security by default.</p>
              <h6 class="side-title mt-4">// what's included</h6>
              <ul class="svc-list">
                <li><i class="fa-solid fa-check"></i>Laravel websites with admin dashboard</li>
                <li><i class="fa-solid fa-check"></i>Content management (CMS) &amp; blog</li>
                <li><i class="fa-solid fa-check"></i>REST API development &amp; integration</li>
                <li><i class="fa-solid fa-check"></i>Multi-language &amp; SEO setup</li>
                <li><i class="fa-solid fa-check"></i>Third-party API integrations</li>
              </ul>
              <h6 class="side-title mt-4">// deliverables</h6>
              <div class="d-flex flex-wrap gap-2 mb-4"><span class="chip"><i class="fa-regular fa-file-lines"></i>Full source code</span><span class="chip"><i class="fa-regular fa-file-lines"></i>Admin panel</span><span class="chip"><i class="fa-regular fa-file-lines"></i>Documentation</span></div>
              <div class="d-flex flex-wrap gap-2 mb-4"><span class="skill-tag m-0"><i class="fa-brands fa-laravel" style="color:#ff2d20"></i>Laravel</span><span class="skill-tag m-0"><i class="fa-brands fa-php" style="color:#777bb4"></i>PHP</span><span class="skill-tag m-0"><i class="fa-solid fa-database" style="color:#4479a1"></i>MySQL</span><span class="skill-tag m-0"><i class="fa-brands fa-vuejs" style="color:#42b883"></i>Vue.js</span></div>
              <div class="svc-foot">
                <div><small>Starting from</small><b>$400</b></div>
                <a href="{{ route('home') }}#contact" class="btn btn-accent">Get a Quote <i class="fa-solid fa-arrow-right ms-1"></i></a>
              </div>
            </div>
          </div>
        </div>

        <div class="svc-detail" id="custom-application">
          <div class="row g-5 align-items-center">
            <div class="col-lg-6 reveal">
              <div class="svc-visual">
                <img src="{{ asset('assets/frontend/img/projects/inventory-pos.svg') }}" alt="Custom Application" loading="lazy">
                <span class="svc-badge"><i class="fa-solid fa-cubes"></i>Custom Application</span>
              </div>
            </div>
            <div class="col-lg-6 reveal d1">
              <div class="sec-label">03 &mdash; Service</div>
              <h2 class="svc-title">Custom Application</h2>
              <p class="svc-lead">Tailor-made business software &mdash; ERP, POS, CRM, inventory and accounting systems designed around how you work.</p>
              <p class="text-muted-c">I start with your real business process, design the database and architecture, then build software that removes manual work and gives you clear reports.</p>
              <h6 class="side-title mt-4">// what's included</h6>
              <ul class="svc-list">
                <li><i class="fa-solid fa-check"></i>Software architecture &amp; database design</li>
                <li><i class="fa-solid fa-check"></i>Inventory, POS &amp; accounting systems</li>
                <li><i class="fa-solid fa-check"></i>HR, payroll &amp; CRM modules</li>
                <li><i class="fa-solid fa-check"></i>Role &amp; permission management</li>
                <li><i class="fa-solid fa-check"></i>Reports, exports &amp; automation</li>
              </ul>
              <h6 class="side-title mt-4">// deliverables</h6>
              <div class="d-flex flex-wrap gap-2 mb-4"><span class="chip"><i class="fa-regular fa-file-lines"></i>Requirement analysis</span><span class="chip"><i class="fa-regular fa-file-lines"></i>Working software</span><span class="chip"><i class="fa-regular fa-file-lines"></i>Training &amp; handover</span></div>
              <div class="d-flex flex-wrap gap-2 mb-4"><span class="skill-tag m-0"><i class="fa-brands fa-laravel" style="color:#ff2d20"></i>Laravel</span><span class="skill-tag m-0"><i class="fa-solid fa-database" style="color:#4479a1"></i>MySQL</span><span class="skill-tag m-0"><i class="fa-solid fa-dollar-sign" style="color:#0769ad"></i>jQuery</span><span class="skill-tag m-0"><i class="fa-solid fa-arrows-rotate" style="color:#38bdf8"></i>Ajax</span></div>
              <div class="svc-foot">
                <div><small>Starting from</small><b>$800</b></div>
                <a href="{{ route('home') }}#contact" class="btn btn-accent">Get a Quote <i class="fa-solid fa-arrow-right ms-1"></i></a>
              </div>
            </div>
          </div>
        </div>

        <div class="svc-detail" id="ecommerce">
          <div class="row g-5 align-items-center flex-lg-row-reverse">
            <div class="col-lg-6 reveal">
              <div class="svc-visual">
                <img src="{{ asset('assets/frontend/img/projects/multi-vendor-marketplace.svg') }}" alt="E-Commerce Solutions" loading="lazy">
                <span class="svc-badge"><i class="fa-solid fa-cart-shopping"></i>E-Commerce Solutions</span>
              </div>
            </div>
            <div class="col-lg-6 reveal d1">
              <div class="sec-label">04 &mdash; Service</div>
              <h2 class="svc-title">E-Commerce Solutions</h2>
              <p class="svc-lead">Complete online stores and multi-vendor marketplaces with payments, courier integration and order management.</p>
              <p class="text-muted-c">E-commerce is my strongest area. I build stores that are fast on mobile, easy to manage and ready to handle real orders, stock and payments without errors.</p>
              <h6 class="side-title mt-4">// what's included</h6>
              <ul class="svc-list">
                <li><i class="fa-solid fa-check"></i>Single-vendor &amp; multi-vendor stores</li>
                <li><i class="fa-solid fa-check"></i>Payment gateway integration</li>
                <li><i class="fa-solid fa-check"></i>Courier API &amp; order tracking</li>
                <li><i class="fa-solid fa-check"></i>Inventory, coupons &amp; campaigns</li>
                <li><i class="fa-solid fa-check"></i>Sales &amp; vendor reports</li>
              </ul>
              <h6 class="side-title mt-4">// deliverables</h6>
              <div class="d-flex flex-wrap gap-2 mb-4"><span class="chip"><i class="fa-regular fa-file-lines"></i>Online store</span><span class="chip"><i class="fa-regular fa-file-lines"></i>Admin &amp; vendor panels</span><span class="chip"><i class="fa-regular fa-file-lines"></i>Payment setup</span></div>
              <div class="d-flex flex-wrap gap-2 mb-4"><span class="skill-tag m-0"><i class="fa-brands fa-laravel" style="color:#ff2d20"></i>Laravel</span><span class="skill-tag m-0"><i class="fa-brands fa-vuejs" style="color:#42b883"></i>Vue.js</span><span class="skill-tag m-0"><i class="fa-solid fa-bolt" style="color:#dc382d"></i>Redis</span><span class="skill-tag m-0"><i class="fa-solid fa-credit-card" style="color:#c6f432"></i>Payments</span></div>
              <div class="svc-foot">
                <div><small>Starting from</small><b>$700</b></div>
                <a href="{{ route('home') }}#contact" class="btn btn-accent">Get a Quote <i class="fa-solid fa-arrow-right ms-1"></i></a>
              </div>
            </div>
          </div>
        </div>

        <div class="svc-detail" id="server-deployment">
          <div class="row g-5 align-items-center">
            <div class="col-lg-6 reveal">
              <div class="svc-visual">
                <img src="{{ asset('assets/frontend/img/projects/laravel-ecommerce-starter.svg') }}" alt="Server &amp; Deployment" loading="lazy">
                <span class="svc-badge"><i class="fa-solid fa-server"></i>Server &amp; Deployment</span>
              </div>
            </div>
            <div class="col-lg-6 reveal d1">
              <div class="sec-label">05 &mdash; Service</div>
              <h2 class="svc-title">Server &amp; Deployment</h2>
              <p class="svc-lead">Production-ready deployment on Ubuntu, DigitalOcean, Linode and AWS with SSL, Cloudflare and backups.</p>
              <p class="text-muted-c">I set up secure, fast servers for Laravel applications and handle everything needed to go live safely &mdash; and stay online.</p>
              <h6 class="side-title mt-4">// what's included</h6>
              <ul class="svc-list">
                <li><i class="fa-solid fa-check"></i>VPS setup &amp; security hardening</li>
                <li><i class="fa-solid fa-check"></i>Nginx, PHP-FPM &amp; MySQL tuning</li>
                <li><i class="fa-solid fa-check"></i>SSL, DNS &amp; Cloudflare CDN</li>
                <li><i class="fa-solid fa-check"></i>Queue workers &amp; scheduled jobs</li>
                <li><i class="fa-solid fa-check"></i>Automated backups &amp; monitoring</li>
              </ul>
              <h6 class="side-title mt-4">// deliverables</h6>
              <div class="d-flex flex-wrap gap-2 mb-4"><span class="chip"><i class="fa-regular fa-file-lines"></i>Live server</span><span class="chip"><i class="fa-regular fa-file-lines"></i>SSL &amp; domain setup</span><span class="chip"><i class="fa-regular fa-file-lines"></i>Deploy guide</span></div>
              <div class="d-flex flex-wrap gap-2 mb-4"><span class="skill-tag m-0"><i class="fa-brands fa-ubuntu" style="color:#e95420"></i>Ubuntu</span><span class="skill-tag m-0"><i class="fa-brands fa-digital-ocean" style="color:#0080ff"></i>DigitalOcean</span><span class="skill-tag m-0"><i class="fa-brands fa-aws" style="color:#ff9900"></i>AWS</span><span class="skill-tag m-0"><i class="fa-brands fa-cloudflare" style="color:#f38020"></i>Cloudflare</span></div>
              <div class="svc-foot">
                <div><small>Starting from</small><b>$80</b></div>
                <a href="{{ route('home') }}#contact" class="btn btn-accent">Get a Quote <i class="fa-solid fa-arrow-right ms-1"></i></a>
              </div>
            </div>
          </div>
        </div>

        <div class="svc-detail" id="maintenance">
          <div class="row g-5 align-items-center flex-lg-row-reverse">
            <div class="col-lg-6 reveal">
              <div class="svc-visual">
                <img src="{{ asset('assets/frontend/img/projects/gallery-dashboard.svg') }}" alt="Maintenance &amp; Support" loading="lazy">
                <span class="svc-badge"><i class="fa-solid fa-screwdriver-wrench"></i>Maintenance &amp; Support</span>
              </div>
            </div>
            <div class="col-lg-6 reveal d1">
              <div class="sec-label">06 &mdash; Service</div>
              <h2 class="svc-title">Maintenance &amp; Support</h2>
              <p class="svc-lead">Bug fixes, performance tuning, Laravel upgrades and ongoing support for your existing applications.</p>
              <p class="text-muted-c">Already have a Laravel project? I can fix issues, speed it up, upgrade old versions and keep adding the features your business needs.</p>
              <h6 class="side-title mt-4">// what's included</h6>
              <ul class="svc-list">
                <li><i class="fa-solid fa-check"></i>Bug fixing &amp; code review</li>
                <li><i class="fa-solid fa-check"></i>Speed &amp; query optimisation</li>
                <li><i class="fa-solid fa-check"></i>Laravel / PHP version upgrades</li>
                <li><i class="fa-solid fa-check"></i>Security patches &amp; backups</li>
                <li><i class="fa-solid fa-check"></i>Monthly support plans</li>
              </ul>
              <h6 class="side-title mt-4">// deliverables</h6>
              <div class="d-flex flex-wrap gap-2 mb-4"><span class="chip"><i class="fa-regular fa-file-lines"></i>Fixes &amp; updates</span><span class="chip"><i class="fa-regular fa-file-lines"></i>Monthly report</span><span class="chip"><i class="fa-regular fa-file-lines"></i>Priority support</span></div>
              <div class="d-flex flex-wrap gap-2 mb-4"><span class="skill-tag m-0"><i class="fa-brands fa-laravel" style="color:#ff2d20"></i>Laravel</span><span class="skill-tag m-0"><i class="fa-brands fa-php" style="color:#777bb4"></i>PHP</span><span class="skill-tag m-0"><i class="fa-brands fa-git-alt" style="color:#f05032"></i>Git</span><span class="skill-tag m-0"><i class="fa-solid fa-gauge-high" style="color:#c6f432"></i>Performance</span></div>
              <div class="svc-foot">
                <div><small>Starting from</small><b>$50/mo</b></div>
                <a href="{{ route('home') }}#contact" class="btn btn-accent">Get a Quote <i class="fa-solid fa-arrow-right ms-1"></i></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================
         PROCESS
    ====================================================== -->
    <section id="process">
      <div class="container">
        <div class="text-center mb-5">
          <div class="sec-label reveal">Process</div>
          <h2 class="sec-title reveal d1">Simple steps, no surprises</h2>
          <p class="sec-sub mx-auto mt-3 reveal d2">A transparent workflow so you always know what's happening.</p>
        </div>
        <div class="flow">
          <div class="flow-step reveal">
            <span class="flow-icon"><i class="fa-solid fa-comments"></i><em>01</em></span>
            <b>Discuss</b><small>Free call to understand your goals</small>
          </div>
          <div class="flow-step reveal d1">
            <span class="flow-icon"><i class="fa-solid fa-file-signature"></i><em>02</em></span>
            <b>Proposal</b><small>Scope, timeline &amp; fixed price</small>
          </div>
          <div class="flow-step reveal d2">
            <span class="flow-icon"><i class="fa-solid fa-pen-ruler"></i><em>03</em></span>
            <b>Design</b><small>UI you review &amp; approve</small>
          </div>
          <div class="flow-step reveal">
            <span class="flow-icon"><i class="fa-solid fa-code"></i><em>04</em></span>
            <b>Develop</b><small>Weekly progress &amp; demo links</small>
          </div>
          <div class="flow-step reveal d1">
            <span class="flow-icon"><i class="fa-solid fa-rocket"></i><em>05</em></span>
            <b>Launch</b><small>Testing, deploy &amp; handover</small>
          </div>
          <div class="flow-step reveal d2">
            <span class="flow-icon"><i class="fa-solid fa-headset"></i><em>06</em></span>
            <b>Support</b><small>Fixes &amp; improvements</small>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================
         PRICING
    ====================================================== -->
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
        <p class="text-center text-muted-c small mt-4 mono reveal">* prices in USD &middot; local (BDT) pricing available on request</p>
      </div>
    </section>

    <!-- =====================================================
         WHY ME
    ====================================================== -->
    <section id="why">
      <div class="container">
        <div class="row g-5 align-items-center">
          <div class="col-lg-5">
            <div class="sec-label reveal">Why work with me</div>
            <h2 class="sec-title reveal d1">An engineer who thinks about your business</h2>
            <p class="sec-sub mt-3 reveal d2">I don't just write code &mdash; I plan architecture, lead teams and care about results after launch.</p>
            <a href="{{ route('about') }}" class="link-arrow mt-3 reveal d3">More about me <i class="fa-solid fa-arrow-right"></i></a>
          </div>
          <div class="col-lg-7">
            <div class="row g-4">
              <div class="col-md-6 reveal"><div class="value-item"><i class="fa-solid fa-user-tie"></i><div><h5>Team Lead experience</h5><p>Used to planning, reviewing and shipping large projects on time.</p></div></div></div>
              <div class="col-md-6 reveal d1"><div class="value-item"><i class="fa-solid fa-cart-shopping"></i><div><h5>E-commerce expert</h5><p>Payments, couriers, stock and orders &mdash; done right the first time.</p></div></div></div>
              <div class="col-md-6 reveal d2"><div class="value-item"><i class="fa-solid fa-rocket"></i><div><h5>End-to-end delivery</h5><p>Design, development, server and support &mdash; one person, one point of contact.</p></div></div></div>
              <div class="col-md-6 reveal d3"><div class="value-item"><i class="fa-solid fa-file-code"></i><div><h5>You own the code</h5><p>Full source code and documentation handed over after launch.</p></div></div></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================
         FAQ + CTA
    ====================================================== -->
    <section class="band" id="faq">
      <div class="container">
        <div class="row g-5">
          <div class="col-lg-4">
            <div class="sec-label reveal">FAQ</div>
            <h2 class="sec-title reveal d1">Before we start</h2>
            <p class="sec-sub mt-3 reveal d2">Common questions about pricing, payment and the process.</p>
          </div>
          <div class="col-lg-8 reveal d1">
            <div class="accordion faq" id="svcFaq">
              <div class="accordion-item">
                <h3 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#sf0">How much does a website or application cost?</button></h3>
                <div id="sf0" class="accordion-collapse collapse show" data-bs-parent="#svcFaq"><div class="accordion-body">It depends on features and complexity. The prices above are starting points &mdash; after a short discussion I send a fixed quote, so there are no surprises.</div></div>
              </div>
              <div class="accordion-item">
                <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sf1">How do payments work?</button></h3>
                <div id="sf1" class="accordion-collapse collapse" data-bs-parent="#svcFaq"><div class="accordion-body">Usually 40% advance to start, 40% after the main development milestone and 20% after launch. For long projects we can split it into monthly milestones.</div></div>
              </div>
              <div class="accordion-item">
                <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sf2">Do I need to provide hosting and a domain?</button></h3>
                <div id="sf2" class="accordion-collapse collapse" data-bs-parent="#svcFaq"><div class="accordion-body">If you already have them, I'll use them. If not, I'll recommend the right hosting for your project and set everything up for you.</div></div>
              </div>
              <div class="accordion-item">
                <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sf3">Can you redesign or improve my existing website?</button></h3>
                <div id="sf3" class="accordion-collapse collapse" data-bs-parent="#svcFaq"><div class="accordion-body">Yes. I can redesign the UI, migrate it to Laravel, fix bugs or improve speed &mdash; while keeping your existing data safe.</div></div>
              </div>
              <div class="accordion-item">
                <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sf4">Will my website work well on mobile?</button></h3>
                <div id="sf4" class="accordion-collapse collapse" data-bs-parent="#svcFaq"><div class="accordion-body">Absolutely. Every project is built mobile-first and tested on phones, tablets and desktops before launch.</div></div>
              </div>
            </div>
          </div>
        </div>
        <div class="cta-band mt-5 reveal">
          <div class="row align-items-center g-4 position-relative" style="z-index:1">
            <div class="col-lg-8">
              <h2 class="mb-2">Not sure which service you need?</h2>
              <p class="mb-0">Tell me about your idea &mdash; I'll suggest the best solution and a fixed quote, free.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
              <a href="{{ route('home') }}#contact" class="btn btn-dark"><i class="fa-solid fa-calendar-check me-2"></i>Free Consultation</a>
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection
