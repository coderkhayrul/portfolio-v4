@extends('layouts.app')

@section('title', 'Multi-Vendor Marketplace — Case Study | Khayrul Islam Shanto')
@section('meta_description', 'Case study: Multi-Vendor Marketplace built with Laravel, Vue.js, MySQL and Redis by Khayrul Islam Shanto.')

@section('content')
    <div class="read-progress" id="readProgress"></div>

    <!-- =====================================================
         PROJECT HERO
    ====================================================== -->
    <section class="page-hero pb-4">
      <div class="container">
        <nav class="crumb reveal" aria-label="breadcrumb">
          <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i></a>
          <i class="fa-solid fa-chevron-right"></i>
          <a href="{{ route('projects.index') }}">Projects</a>
          <i class="fa-solid fa-chevron-right"></i>
          <span>Multi-Vendor Marketplace</span>
        </nav>

        <div class="row g-4 align-items-end">
          <div class="col-lg-8">
            <div class="d-flex flex-wrap gap-2 mb-3 reveal d1">
              <span class="chip star"><i class="fa-solid fa-star"></i> Featured</span>
              <span class="chip">// e-commerce</span>
              <span class="chip"><span class="pulse d-inline-block me-1" style="width:6px;height:6px"></span> Live</span>
            </div>
            <h1 class="pd-title reveal d1">Multi-Vendor Marketplace<span class="text-accent">.</span></h1>
            <p class="sec-sub reveal d2" style="max-width:680px">A complete marketplace platform where multiple sellers run their own stores &mdash; products, orders, payouts &mdash; while a central admin controls commissions, payments and delivery.</p>
          </div>
          <div class="col-lg-4 text-lg-end reveal d2">
            <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
              <a href="{{ route('home') }}#contact" class="btn btn-accent"><i class="fa-solid fa-arrow-up-right-from-square me-2"></i>Live Demo</a>
              <a href="https://github.com/" target="_blank" rel="noopener" class="btn btn-ghost"><i class="fa-brands fa-github me-2"></i>Source</a>
            </div>
          </div>
        </div>

        <div class="meta-strip reveal d3">
          <div><small>Client</small><b>Retail Company</b></div>
          <div><small>My Role</small><b>Architect &amp; Lead Dev</b></div>
          <div><small>Timeline</small><b>4 Months</b></div>
          <div><small>Year</small><b>2025</b></div>
          <div><small>Team</small><b>4 People</b></div>
        </div>
      </div>
    </section>

    <!-- =====================================================
         GALLERY
    ====================================================== -->
    <section class="pt-0 pb-5" id="gallery">
      <div class="container">
        <div class="gallery-main card-c reveal">
          <div class="gallery-stage t-lime" id="galStage">
            <img src="{{ asset('assets/frontend/img/projects/gallery-dashboard.svg') }}" alt="Admin Dashboard" id="galImg">
            <span class="stage-label" id="galLabel"><i class="fa-solid fa-gauge-high me-2"></i>Admin Dashboard</span>
          </div>
        </div>
        <div class="gallery-thumbs reveal d1">
          <button class="g-thumb active" type="button" data-src="{{ asset('assets/frontend/img/projects/gallery-dashboard.svg') }}" data-tint="t-lime" data-label="Admin Dashboard" data-icon="fa-gauge-high" data-path="/admin"><span><img src="{{ asset('assets/frontend/img/projects/gallery-dashboard.svg') }}" alt="Dashboard" loading="lazy"></span>Dashboard</button>
          <button class="g-thumb" type="button" data-src="{{ asset('assets/frontend/img/projects/gallery-vendor.svg') }}" data-tint="t-sky" data-label="Vendor Panel" data-icon="fa-store" data-path="/vendor"><span><img src="{{ asset('assets/frontend/img/projects/gallery-vendor.svg') }}" alt="Vendor Panel" loading="lazy"></span>Vendor Panel</button>
          <button class="g-thumb" type="button" data-src="{{ asset('assets/frontend/img/projects/gallery-storefront.svg') }}" data-tint="t-rose" data-label="Storefront" data-icon="fa-bag-shopping" data-path="/"><span><img src="{{ asset('assets/frontend/img/projects/gallery-storefront.svg') }}" alt="Storefront" loading="lazy"></span>Storefront</button>
          <button class="g-thumb" type="button" data-src="{{ asset('assets/frontend/img/projects/gallery-checkout.svg') }}" data-tint="t-violet" data-label="Checkout" data-icon="fa-credit-card" data-path="/checkout"><span><img src="{{ asset('assets/frontend/img/projects/gallery-checkout.svg') }}" alt="Checkout" loading="lazy"></span>Checkout</button>
          <button class="g-thumb" type="button" data-src="{{ asset('assets/frontend/img/projects/gallery-orders.svg') }}" data-tint="t-amber" data-label="Order Tracking" data-icon="fa-truck-fast" data-path="/orders"><span><img src="{{ asset('assets/frontend/img/projects/gallery-orders.svg') }}" alt="Orders" loading="lazy"></span>Orders</button>
        </div>
      </div>
    </section>

    <!-- =====================================================
         CASE STUDY CONTENT
    ====================================================== -->
    <section class="pt-0" id="case">
      <div class="container">

        <!-- Mobile TOC -->
        <div class="toc-mobile d-lg-none" data-toc>
          <a href="#overview" class="active">Overview</a>
          <a href="#problem">Problem</a>
          <a href="#constraints">Constraints</a>
          <a href="#approach">Approach</a>
          <a href="#features">Features</a>
          <a href="#architecture">Architecture</a>
          <a href="#outcome">Outcome</a>
          <a href="#learnings">Learnings</a>
        </div>

        <div class="row g-5">
          <!-- Main content -->
          <div class="col-lg-8">
            <article class="case" data-progress>

              <div class="case-block" id="overview">
                <div class="sec-label">01 &mdash; Overview</div>
                <h2>Project overview</h2>
                <p>The client was selling through a single online store and wanted to grow into a marketplace by inviting other sellers. They needed a platform where each vendor could manage their own products and orders, while the business kept full control over commissions, payments and delivery.</p>
                <p>I was responsible for the <strong>software architecture</strong>, database design, leading a small development team and deploying the platform to production.</p>
              </div>

              <div class="case-block" id="problem">
                <div class="sec-label">02 &mdash; The Problem</div>
                <h2>What needed to be solved</h2>
                <div class="pac-card problem">
                  <i class="fa-solid fa-triangle-exclamation"></i>
                  <div>
                    <p class="mb-2">The existing store could not support multiple sellers. Orders, stock and payouts were managed manually in spreadsheets, which caused:</p>
                    <ul class="case-list">
                      <li>Overselling when stock was updated late</li>
                      <li>Slow and error-prone vendor payout calculations</li>
                      <li>No visibility into each vendor's sales and performance</li>
                    </ul>
                  </div>
                </div>
              </div>

              <div class="case-block" id="constraints">
                <div class="sec-label">03 &mdash; Constraints</div>
                <h2>Constraints we worked within</h2>
                <div class="row g-3">
                  <div class="col-md-6"><div class="constraint"><i class="fa-regular fa-clock"></i><div><b>Tight timeline</b><span>Launch in 4 months, before the festive season.</span></div></div></div>
                  <div class="col-md-6"><div class="constraint"><i class="fa-solid fa-database"></i><div><b>Existing data</b><span>Migrate products, customers and orders without downtime.</span></div></div></div>
                  <div class="col-md-6"><div class="constraint"><i class="fa-solid fa-mobile-screen"></i><div><b>Mobile-first users</b><span>Most customers shop from low-end mobile devices.</span></div></div></div>
                  <div class="col-md-6"><div class="constraint"><i class="fa-solid fa-wallet"></i><div><b>Budget</b><span>Run on an affordable VPS, not expensive cloud services.</span></div></div></div>
                </div>
              </div>

              <div class="case-block" id="approach">
                <div class="sec-label">04 &mdash; My Approach</div>
                <h2>How I solved it</h2>
                <div class="approach-steps">
                  <div class="a-step"><span>01</span><div><b>Modular architecture</b><p>Split the system into Catalog, Orders, Vendors, Payments and Shipping modules using a service &amp; repository layer to keep code clean and testable.</p></div></div>
                  <div class="a-step"><span>02</span><div><b>Reliable stock handling</b><p>Used database transactions and row locking with stock reservation at checkout, so the same item can never be sold twice.</p></div></div>
                  <div class="a-step"><span>03</span><div><b>Automated payouts</b><p>Commission rules per category and vendor, with scheduled jobs that calculate payouts and generate statements automatically.</p></div></div>
                  <div class="a-step"><span>04</span><div><b>Speed &amp; scale</b><p>Redis caching, queued emails and notifications, optimised queries and Cloudflare CDN for fast pages on mobile networks.</p></div></div>
                </div>
              </div>

              <div class="case-block" id="features">
                <div class="sec-label">05 &mdash; Key Features</div>
                <h2>What the platform does</h2>
                <div class="row g-3">
                  <div class="col-sm-6"><div class="feature"><i class="fa-solid fa-store"></i><b>Vendor stores</b><span>Each seller gets a branded store page and own dashboard.</span></div></div>
                  <div class="col-sm-6"><div class="feature"><i class="fa-solid fa-percent"></i><b>Commission engine</b><span>Flexible commission by vendor, category or product.</span></div></div>
                  <div class="col-sm-6"><div class="feature"><i class="fa-solid fa-credit-card"></i><b>Payment gateway</b><span>Online payments plus cash on delivery support.</span></div></div>
                  <div class="col-sm-6"><div class="feature"><i class="fa-solid fa-truck-fast"></i><b>Courier integration</b><span>Automatic parcel booking and live order tracking.</span></div></div>
                  <div class="col-sm-6"><div class="feature"><i class="fa-solid fa-boxes-stacked"></i><b>Inventory control</b><span>Real-time stock, low-stock alerts and variants.</span></div></div>
                  <div class="col-sm-6"><div class="feature"><i class="fa-solid fa-user-shield"></i><b>Roles &amp; permissions</b><span>Granular access for admins, staff and vendors.</span></div></div>
                  <div class="col-sm-6"><div class="feature"><i class="fa-solid fa-ticket"></i><b>Coupons &amp; campaigns</b><span>Flash sales, vouchers and vendor-level discounts.</span></div></div>
                  <div class="col-sm-6"><div class="feature"><i class="fa-solid fa-chart-pie"></i><b>Reports</b><span>Sales, payout and vendor performance analytics.</span></div></div>
                </div>
              </div>

              <div class="case-block" id="architecture">
                <div class="sec-label">06 &mdash; Architecture</div>
                <h2>System architecture</h2>
                <div class="terminal">
                  <div class="terminal-bar"><span class="r"></span><span class="y"></span><span class="g"></span><small>architecture.txt</small></div>
                  <div class="terminal-body arch">
                    <div class="arch-layer"><span class="al-name">client</span><div class="al-items"><span>Storefront</span><span>Vendor Panel</span><span>Admin Panel</span></div></div>
                    <div class="arch-arrow"><i class="fa-solid fa-arrow-down"></i></div>
                    <div class="arch-layer"><span class="al-name">edge</span><div class="al-items"><span>Cloudflare CDN</span><span>SSL</span><span>Nginx</span></div></div>
                    <div class="arch-arrow"><i class="fa-solid fa-arrow-down"></i></div>
                    <div class="arch-layer hl"><span class="al-name">app</span><div class="al-items"><span>Laravel</span><span>Services</span><span>Repositories</span><span>REST API</span></div></div>
                    <div class="arch-arrow"><i class="fa-solid fa-arrow-down"></i></div>
                    <div class="arch-layer"><span class="al-name">data</span><div class="al-items"><span>MySQL</span><span>Redis Cache</span><span>Queue Workers</span></div></div>
                    <div class="arch-arrow"><i class="fa-solid fa-arrow-down"></i></div>
                    <div class="arch-layer"><span class="al-name">external</span><div class="al-items"><span>Payment Gateway</span><span>Courier API</span><span>SMS / Email</span></div></div>
                  </div>
                </div>
              </div>

              <div class="case-block" id="outcome">
                <div class="sec-label">07 &mdash; Outcome</div>
                <h2>Results</h2>
                <div class="row g-3 mb-4">
                  <div class="col-6 col-md-3"><div class="card-c stat stat-sm text-center"><div class="num"><span class="counter" data-count="120">0</span><span>+</span></div><p>Active vendors</p></div></div>
                  <div class="col-6 col-md-3"><div class="card-c stat stat-sm text-center"><div class="num"><span class="counter" data-count="10">0</span><span>k+</span></div><p>Products</p></div></div>
                  <div class="col-6 col-md-3"><div class="card-c stat stat-sm text-center"><div class="num"><span class="counter" data-count="3">0</span><span>x</span></div><p>Faster pages</p></div></div>
                  <div class="col-6 col-md-3"><div class="card-c stat stat-sm text-center"><div class="num"><span class="counter" data-count="0">0</span></div><p>Oversold orders</p></div></div>
                </div>
                <div class="pac-card outcome">
                  <i class="fa-solid fa-circle-check"></i>
                  <ul class="case-list mb-0">
                    <li>Launched on time, before the festive season sales.</li>
                    <li>Vendor payouts became fully automated &mdash; no more spreadsheets.</li>
                    <li>The admin team now sees every vendor's performance in real time.</li>
                  </ul>
                </div>
              </div>

              <div class="case-block" id="learnings">
                <div class="sec-label">08 &mdash; Learnings</div>
                <h2>What I learned</h2>
                <blockquote class="pull-quote">
                  <i class="fa-solid fa-quote-left"></i>
                  Designing the data model for money and stock first &mdash; before writing any UI &mdash; saved weeks of rework later.
                </blockquote>
                <p>Clear module boundaries also made it easy for the team to work in parallel, and the same foundation can now be reused for future e-commerce projects.</p>
              </div>

              <!-- Share -->
              <div class="share-bar">
                <span class="mono small text-muted-c">share this project</span>
                <div class="social">
                  <a href="#" class="js-share" data-net="facebook" aria-label="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                  <a href="#" class="js-share" data-net="linkedin" aria-label="Share on LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                  <a href="#" class="js-share" data-net="x" aria-label="Share on X"><i class="fa-brands fa-x-twitter"></i></a>
                  <a href="#" class="js-copy-link" aria-label="Copy link"><i class="fa-solid fa-link"></i></a>
                </div>
              </div>
            </article>
          </div>

          <!-- Sidebar -->
          <div class="col-lg-4">
            <aside class="pd-sidebar">
              <div class="card-c side-card">
                <h6 class="side-title">// project info</h6>
                <div class="info-row"><span><i class="fa-regular fa-user"></i>Client</span><b>Retail Company</b></div>
                <div class="info-row"><span><i class="fa-solid fa-user-gear"></i>Role</span><b>Architect &amp; Lead</b></div>
                <div class="info-row"><span><i class="fa-regular fa-calendar"></i>Duration</span><b>4 Months</b></div>
                <div class="info-row"><span><i class="fa-solid fa-layer-group"></i>Category</span><b>E-Commerce</b></div>
                <div class="info-row"><span><i class="fa-solid fa-signal"></i>Status</span><b class="text-accent">Live</b></div>
                <h6 class="side-title mt-4">// tech stack</h6>
                <div class="d-flex flex-wrap gap-2">
                  <span class="skill-tag m-0"><i class="fa-brands fa-laravel" style="color:#ff2d20"></i>Laravel</span>
                  <span class="skill-tag m-0"><i class="fa-brands fa-vuejs" style="color:#42b883"></i>Vue.js</span>
                  <span class="skill-tag m-0"><i class="fa-solid fa-database" style="color:#4479a1"></i>MySQL</span>
                  <span class="skill-tag m-0"><i class="fa-solid fa-bolt" style="color:#dc382d"></i>Redis</span>
                  <span class="skill-tag m-0"><i class="fa-brands fa-bootstrap" style="color:#7952b3"></i>Bootstrap</span>
                  <span class="skill-tag m-0"><i class="fa-brands fa-cloudflare" style="color:#f38020"></i>Cloudflare</span>
                </div>
              </div>

              <div class="card-c side-card d-none d-lg-block">
                <h6 class="side-title">// on this page</h6>
                <nav class="toc" data-toc>
                  <a href="#overview" class="active">Overview</a>
                  <a href="#problem">The Problem</a>
                  <a href="#constraints">Constraints</a>
                  <a href="#approach">My Approach</a>
                  <a href="#features">Key Features</a>
                  <a href="#architecture">Architecture</a>
                  <a href="#outcome">Outcome</a>
                  <a href="#learnings">Learnings</a>
                </nav>
              </div>

              <div class="side-cta">
                <i class="fa-solid fa-rocket"></i>
                <h5>Need something similar?</h5>
                <p>I can build a marketplace or online store tailored to your business.</p>
                <a href="{{ route('home') }}#contact" class="btn btn-dark w-100">Let's talk <i class="fa-solid fa-arrow-right ms-1"></i></a>
              </div>
            </aside>
          </div>
        </div>

        <!-- Prev / Next -->
        <div class="pn-nav">
          <a href="{{ route('projects.show', 'real-estate-listing-portal') }}" class="pn-item">
            <small><i class="fa-solid fa-arrow-left me-2"></i>Previous project</small>
            <b>Real Estate Listing Portal</b>
          </a>
          <a href="{{ route('projects.index') }}" class="pn-all" aria-label="All projects" title="All projects"><i class="fa-solid fa-grip"></i></a>
          <a href="{{ route('projects.show', 'customer-ledger-accounting') }}" class="pn-item text-end">
            <small>Next project<i class="fa-solid fa-arrow-right ms-2"></i></small>
            <b>Customer Ledger &amp; Accounting</b>
          </a>
        </div>
      </div>
    </section>

    <!-- =====================================================
         RELATED PROJECTS
    ====================================================== -->
    <section class="band" id="related">
      <div class="container">
        <div class="row align-items-end mb-5 g-3">
          <div class="col-lg-7">
            <div class="sec-label reveal">More work</div>
            <h2 class="sec-title reveal d1">Related projects</h2>
          </div>
          <div class="col-lg-5 text-lg-end reveal d2">
            <span class="swipe-hint"><i class="fa-solid fa-hand-pointer"></i> swipe to explore</span>
            <a href="{{ route('projects.index') }}" class="link-arrow d-none d-md-inline-flex">All projects <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="row g-4 swipe-row">
          <div class="col-md-6 col-lg-4 reveal">
            <div class="card-c card-lift project-card">
              <a href="{{ route('projects.show', 'fashion-online-store') }}" class="thumb t-rose">
                <img src="{{ asset('assets/frontend/img/projects/fashion-store.svg') }}" alt="Fashion Online Store" loading="lazy">
              </a>
              <div class="project-body">
                <div class="project-top"><span class="project-cat">// e-commerce</span><span class="project-year">2024</span></div>
                <h5><a href="{{ route('projects.show', 'fashion-online-store') }}">Fashion Online Store</a></h5>
                <p>Mobile-first store with variants, wishlist, coupons and order tracking.</p>
                <a href="{{ route('projects.show', 'fashion-online-store') }}" class="link-arrow">View details <i class="fa-solid fa-arrow-right"></i></a>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 reveal d1">
            <div class="card-c card-lift project-card">
              <a href="{{ route('projects.show', 'grocery-delivery-platform') }}" class="thumb t-amber">
                <img src="{{ asset('assets/frontend/img/projects/grocery-delivery.svg') }}" alt="Grocery Delivery Platform" loading="lazy">
              </a>
              <div class="project-body">
                <div class="project-top"><span class="project-cat">// e-commerce</span><span class="project-year">2024</span></div>
                <h5><a href="{{ route('projects.show', 'grocery-delivery-platform') }}">Grocery Delivery Platform</a></h5>
                <p>Delivery zones, time slots, wallet and courier tracking.</p>
                <a href="{{ route('projects.show', 'grocery-delivery-platform') }}" class="link-arrow">View details <i class="fa-solid fa-arrow-right"></i></a>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 reveal d2">
            <div class="card-c card-lift project-card">
              <a href="{{ route('projects.show', 'inventory-pos-system') }}" class="thumb t-violet">
                <img src="{{ asset('assets/frontend/img/projects/inventory-pos.svg') }}" alt="Inventory &amp; POS System" loading="lazy">
              </a>
              <div class="project-body">
                <div class="project-top"><span class="project-cat">// custom app</span><span class="project-year">2025</span></div>
                <h5><a href="{{ route('projects.show', 'inventory-pos-system') }}">Inventory &amp; POS System</a></h5>
                <p>Barcode POS with stock control, purchases and daily reports.</p>
                <a href="{{ route('projects.show', 'inventory-pos-system') }}" class="link-arrow">View details <i class="fa-solid fa-arrow-right"></i></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection
