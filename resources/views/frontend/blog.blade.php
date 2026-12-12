@extends('layouts.app')

@section('title', 'Blog — Khayrul Islam Shanto | Laravel, Architecture & E-Commerce')
@section('meta_description', 'Blog by Khayrul Islam Shanto — Web Engineer, Laravel expert, software architecture and e-commerce specialist. Custom software, websites and e-commerce solutions.')

@section('content')
    <!-- =====================================================
         PAGE HERO
    ====================================================== -->
    <section class="page-hero pb-5">
      <div class="container">
        <nav class="crumb reveal" aria-label="breadcrumb">
          <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i></a>
          <i class="fa-solid fa-chevron-right"></i>
          <span>Blog</span>
        </nav>
        <div class="row align-items-end g-4">
          <div class="col-lg-7">
            <div class="prompt-line reveal d1"><span class="text-accent">khayrul@dev</span>:~$ ls ./notes --sort=latest</div>
            <h1 class="page-title reveal d1">Notes <span class="outline">&amp; blog</span><span class="text-accent">.</span></h1>
            <p class="sec-sub reveal d2">Practical articles on Laravel, software architecture, e-commerce and running apps in production.</p>
          </div>
          <div class="col-lg-5 reveal d2">
            <div class="search-box blog-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="search" class="form-control" id="bSearch" placeholder="Search articles…" aria-label="Search articles">
              <kbd class="d-none d-md-inline">/</kbd>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================
         FEATURED POST
    ====================================================== -->
    <section class="pt-0 pb-5">
      <div class="container">
        <article class="card-c featured-post reveal">
          <div class="row g-0">
            <div class="col-lg-6">
              <a href="{{ route('blog.show', 'structuring-large-laravel-projects') }}" class="thumb lg t-rose h-100">
                <img src="{{ asset('assets/frontend/img/blog/service-repository-layer.svg') }}" alt="Structuring large Laravel projects with a service &amp; repository layer" loading="lazy">
                <span class="p-badge hot">LATEST</span>
              </a>
            </div>
            <div class="col-lg-6">
              <div class="flagship-body">
                <div class="post-meta mb-3"><span class="chip star">Laravel</span><span><i class="fa-regular fa-calendar me-1"></i><time datetime="2026-12-02">Dec 02, 2026</time></span><span><i class="fa-regular fa-clock me-1"></i>6 min read</span></div>
                <h2 class="fp-title"><a href="{{ route('blog.show', 'structuring-large-laravel-projects') }}">Structuring large Laravel projects with a service &amp; repository layer</a></h2>
                <p class="text-muted-c">How I keep controllers thin and business logic testable as projects grow &mdash; with real folder structure and code.</p>
                <div class="author-row mt-4">
                  <span class="avatar-sm"><img src="{{ asset('assets/frontend/img/profile.svg') }}" alt="Khayrul Islam Shanto"></span>
                  <div><b>Khayrul Islam Shanto</b><small>Web Engineer &middot; Team Lead</small></div>
                  <a href="{{ route('blog.show', 'structuring-large-laravel-projects') }}" class="btn btn-accent ms-auto">Read <i class="fa-solid fa-arrow-right ms-1"></i></a>
                </div>
              </div>
            </div>
          </div>
        </article>
      </div>
    </section>

    <!-- =====================================================
         ALL POSTS + SIDEBAR
    ====================================================== -->
    <section class="pt-0" id="posts">
      <div class="container">
        <div class="row g-5">
          <div class="col-lg-8">
            <div class="filter-bar mb-3 blog-filter">
              <button class="filter-btn active" type="button" data-filter="all">All<span class="cnt">9</span></button>
              <button class="filter-btn" type="button" data-filter="laravel">Laravel<span class="cnt">3</span></button>
              <button class="filter-btn" type="button" data-filter="ecommerce">E-Commerce<span class="cnt">3</span></button>
              <button class="filter-btn" type="button" data-filter="devops">DevOps<span class="cnt">1</span></button>
              <button class="filter-btn" type="button" data-filter="database">Database<span class="cnt">1</span></button>
              <button class="filter-btn" type="button" data-filter="frontend">Frontend<span class="cnt">1</span></button>
              <button class="filter-btn" type="button" data-filter="career">Career<span class="cnt">1</span></button>
            </div>
            <div class="result-line" id="bResult">showing <b>9</b> articles</div>

            @php
              $posts = [
                ['slug' => 'designing-order-inventory-system', 'cat' => 'ecommerce', 'badge' => 'E-Commerce', 'tint' => 't-lime', 'img' => 'inventory-never-oversells.svg', 'dateIso' => '2026-11-18', 'date' => 'Nov 18, 2026', 'read' => '8 min read', 'title' => 'Designing an order & inventory system that never oversells', 'excerpt' => 'Database transactions, row locking and stock reservation patterns for busy online stores.'],
                ['slug' => 'deploying-laravel-on-ubuntu', 'cat' => 'devops', 'badge' => 'DevOps', 'tint' => 't-sky', 'img' => 'deploy-laravel-ubuntu.svg', 'dateIso' => '2026-10-27', 'date' => 'Oct 27, 2026', 'read' => '5 min read', 'title' => 'Deploying Laravel on Ubuntu with Nginx, SSL & Cloudflare', 'excerpt' => 'The step-by-step production checklist I use for every new VPS.'],
                ['slug' => 'laravel-queues-in-production', 'cat' => 'laravel', 'badge' => 'Laravel', 'tint' => 't-violet', 'img' => 'laravel-queues-production.svg', 'dateIso' => '2026-10-05', 'date' => 'Oct 05, 2026', 'read' => '7 min read', 'title' => 'Laravel queues in production: Supervisor, retries & failed jobs', 'excerpt' => 'Running queue workers reliably — monitoring, retries, timeouts and handling failures.'],
                ['slug' => 'mysql-indexing-tips', 'cat' => 'database', 'badge' => 'Database', 'tint' => 't-amber', 'img' => 'mysql-indexing-tips.svg', 'dateIso' => '2026-09-14', 'date' => 'Sep 14, 2026', 'read' => '6 min read', 'title' => 'MySQL indexing tips that made my slow queries fast again', 'excerpt' => 'Composite indexes, EXPLAIN and the common mistakes that silently slow down your app.'],
                ['slug' => 'building-role-permission-system', 'cat' => 'laravel', 'badge' => 'Laravel', 'tint' => 't-sky', 'img' => 'role-permission-system.svg', 'dateIso' => '2026-08-22', 'date' => 'Aug 22, 2026', 'read' => '9 min read', 'title' => 'Building a role & permission system from scratch', 'excerpt' => 'Gates, policies and a clean database design for flexible access control.'],
                ['slug' => 'integrating-payment-gateways-laravel', 'cat' => 'ecommerce', 'badge' => 'E-Commerce', 'tint' => 't-rose', 'img' => 'payment-gateway-laravel.svg', 'dateIso' => '2026-07-30', 'date' => 'Jul 30, 2026', 'read' => '7 min read', 'title' => 'Integrating payment gateways in a Laravel e-commerce app', 'excerpt' => 'Callbacks, IPN validation and keeping orders and payments in sync.'],
                ['slug' => 'jquery-ajax-crud-laravel-validation', 'cat' => 'frontend', 'badge' => 'Frontend', 'tint' => 't-amber', 'img' => 'jquery-ajax-crud.svg', 'dateIso' => '2026-06-16', 'date' => 'Jun 16, 2026', 'read' => '5 min read', 'title' => 'jQuery Ajax CRUD with Laravel validation — the clean way', 'excerpt' => 'Showing validation errors, toasts and loading states without a page reload.'],
                ['slug' => 'leading-small-dev-team', 'cat' => 'career', 'badge' => 'Career', 'tint' => 't-lime', 'img' => 'leading-dev-team.svg', 'dateIso' => '2026-05-25', 'date' => 'May 25, 2026', 'read' => '6 min read', 'title' => 'Leading a small dev team: lessons from my first year', 'excerpt' => 'Code reviews, planning and communication — what changed when I became a team lead.'],
                ['slug' => 'caching-strategies-with-redis', 'cat' => 'ecommerce', 'badge' => 'E-Commerce', 'tint' => 't-violet', 'img' => 'redis-caching-ecommerce.svg', 'dateIso' => '2026-04-30', 'date' => 'Apr 30, 2026', 'read' => '6 min read', 'title' => 'Caching strategies with Redis for faster online stores', 'excerpt' => 'What to cache, when to clear it and how to avoid stale prices and stock.'],
              ];
            @endphp

            <div class="row g-4" id="postGrid">
              @foreach ($posts as $post)
                <div class="col-md-6 post-item" data-cat="{{ $post['cat'] }}">
                  <article class="card-c card-lift post">
                    <a href="{{ route('blog.show', $post['slug']) }}" class="thumb {{ $post['tint'] }}">
                      <img src="{{ asset('assets/frontend/img/blog/' . $post['img']) }}" alt="{{ $post['title'] }}" loading="lazy">
                      <span class="p-badge">{{ $post['badge'] }}</span>
                    </a>
                    <div class="post-body">
                      <div class="post-meta"><span><i class="fa-regular fa-calendar me-1"></i><time datetime="{{ $post['dateIso'] }}">{{ $post['date'] }}</time></span><span><i class="fa-regular fa-clock me-1"></i>{{ $post['read'] }}</span></div>
                      <h5><a href="{{ route('blog.show', $post['slug']) }}">{{ $post['title'] }}</a></h5>
                      <p>{{ $post['excerpt'] }}</p>
                      <a href="{{ route('blog.show', $post['slug']) }}" class="link-arrow">Read article <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                  </article>
                </div>
              @endforeach
            </div>

            <div class="empty-state" id="bEmpty">
              <i class="fa-regular fa-file-lines d-block"></i>
              <h5>No articles found</h5>
              <p class="text-muted-c mb-3">Try another keyword or category.</p>
              <button class="btn btn-ghost" type="button" id="bReset"><i class="fa-solid fa-rotate-left me-2"></i>Show all articles</button>
            </div>

            <nav class="mt-5" aria-label="Blog pagination">
              <ul class="pagination pager justify-content-center" id="bPager"></ul>
            </nav>
          </div>

          <!-- Sidebar -->
          <div class="col-lg-4">
            <aside class="blog-sidebar">
              <div class="card-c side-card">
                <h6 class="side-title">// categories</h6>
                <a href="#" class="side-cat" data-filter="laravel"><span>Laravel</span><b>03</b></a>
                <a href="#" class="side-cat" data-filter="ecommerce"><span>E-Commerce</span><b>03</b></a>
                <a href="#" class="side-cat" data-filter="devops"><span>DevOps</span><b>01</b></a>
                <a href="#" class="side-cat" data-filter="database"><span>Database</span><b>01</b></a>
                <a href="#" class="side-cat" data-filter="frontend"><span>Frontend</span><b>01</b></a>
                <a href="#" class="side-cat" data-filter="career"><span>Career</span><b>01</b></a>
              </div>
              <div class="card-c side-card">
                <h6 class="side-title">// popular</h6>
                <a href="{{ route('blog.show', 'designing-order-inventory-system') }}" class="mini-post">
                  <span class="mp-thumb"><img src="{{ asset('assets/frontend/img/blog/inventory-never-oversells.svg') }}" alt="" loading="lazy"></span>
                  <span><b>Designing an order &amp; inventory system that never oversells</b><small>Nov 18, 2026 &middot; 8 min</small></span>
                </a>
                <a href="{{ route('blog.show', 'deploying-laravel-on-ubuntu') }}" class="mini-post">
                  <span class="mp-thumb"><img src="{{ asset('assets/frontend/img/blog/deploy-laravel-ubuntu.svg') }}" alt="" loading="lazy"></span>
                  <span><b>Deploying Laravel on Ubuntu with Nginx, SSL &amp; Cloudflare</b><small>Oct 27, 2026 &middot; 5 min</small></span>
                </a>
                <a href="{{ route('blog.show', 'mysql-indexing-tips') }}" class="mini-post">
                  <span class="mp-thumb"><img src="{{ asset('assets/frontend/img/blog/mysql-indexing-tips.svg') }}" alt="" loading="lazy"></span>
                  <span><b>MySQL indexing tips that made my slow queries fast again</b><small>Sep 14, 2026 &middot; 6 min</small></span>
                </a>
              </div>
              <div class="card-c side-card">
                <h6 class="side-title">// tags</h6>
                <div class="tag-cloud"><a href="{{ route('blog.index') }}" class="tag">#Laravel</a><a href="{{ route('blog.index') }}" class="tag">#PHP</a><a href="{{ route('blog.index') }}" class="tag">#MySQL</a><a href="{{ route('blog.index') }}" class="tag">#Redis</a><a href="{{ route('blog.index') }}" class="tag">#Nginx</a><a href="{{ route('blog.index') }}" class="tag">#Vue.js</a><a href="{{ route('blog.index') }}" class="tag">#jQuery</a><a href="{{ route('blog.index') }}" class="tag">#Architecture</a><a href="{{ route('blog.index') }}" class="tag">#Performance</a><a href="{{ route('blog.index') }}" class="tag">#Security</a><a href="{{ route('blog.index') }}" class="tag">#E-Commerce</a><a href="{{ route('blog.index') }}" class="tag">#DevOps</a></div>
              </div>
              <div class="side-news">
                <i class="fa-regular fa-envelope-open"></i>
                <h5>Get new articles by email</h5>
                <p>Laravel, architecture &amp; e-commerce tips. No spam.</p>
                <form class="newsletter js-subscribe">
                  <input type="email" name="email" placeholder="your@email.com" required aria-label="Email">
                  <button class="btn btn-dark" type="submit" aria-label="Subscribe"><i class="fa-solid fa-arrow-right"></i></button>
                </form>
              </div>
            </aside>
          </div>
        </div>
      </div>
    </section>
@endsection
