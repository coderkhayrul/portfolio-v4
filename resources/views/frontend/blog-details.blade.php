@extends('layouts.app')

@section('title', 'Structuring Large Laravel Projects — Blog | Khayrul Islam Shanto')
@section('meta_description', 'How I keep controllers thin and business logic testable as Laravel projects grow — with real folder structure and code.')

@section('content')
    <div class="read-progress" id="readProgress"></div>

    <!-- =====================================================
         ARTICLE HEADER
    ====================================================== -->
    <section class="page-hero pb-4">
      <div class="container">
        <nav class="crumb reveal" aria-label="breadcrumb">
          <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i></a>
          <i class="fa-solid fa-chevron-right"></i>
          <a href="{{ route('blog.index') }}">Blog</a>
          <i class="fa-solid fa-chevron-right"></i>
          <span>Laravel</span>
        </nav>
        <div class="article-head">
          <div class="d-flex flex-wrap gap-2 mb-3 reveal d1">
            <a href="{{ route('blog.index') }}" class="chip star">Laravel</a>
            <span class="chip">Architecture</span>
            <span class="chip">Best Practices</span>
          </div>
          <h1 class="pd-title article-title reveal d1">Structuring large Laravel projects with a service &amp; repository layer</h1>
          <p class="sec-sub reveal d2" style="max-width:720px">How I keep controllers thin and business logic testable as projects grow &mdash; with real folder structure and code.</p>
          <div class="author-row mt-4 reveal d3">
            <span class="avatar-sm"><img src="{{ asset('assets/frontend/img/profile.svg') }}" alt="Khayrul Islam Shanto"></span>
            <div><b>Khayrul Islam Shanto</b><small>Web Engineer &middot; Team Lead</small></div>
            <div class="post-meta ms-md-4">
              <span><i class="fa-regular fa-calendar me-1"></i><time datetime="2026-12-02">Dec 02, 2026</time></span>
              <span><i class="fa-regular fa-clock me-1"></i>6 min read</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Cover -->
    <section class="pt-0 pb-5">
      <div class="container">
        <figure class="article-cover reveal"><img src="{{ asset('assets/frontend/img/blog/service-repository-layer.svg') }}" alt="Structuring large Laravel projects with a service &amp; repository layer"></figure>
      </div>
    </section>

    <!-- =====================================================
         ARTICLE BODY
    ====================================================== -->
    <section class="pt-0" id="article">
      <div class="container">
        <div class="toc-mobile d-lg-none" data-toc>
          <a href="#why" class="active">Why</a>
          <a href="#structure">Structure</a>
          <a href="#repository">Repository</a>
          <a href="#service">Service</a>
          <a href="#controller">Controller</a>
          <a href="#tips">Tips</a>
          <a href="#conclusion">Conclusion</a>
        </div>

        <div class="row g-5">
          <div class="col-lg-8">
            <article class="post-content" data-progress>
              <p class="lead-p">When a Laravel project is small, putting everything inside controllers feels fast. But after a few months, controllers grow to hundreds of lines, logic gets copied between places and every change becomes risky. Here is the structure I use in production projects to keep things clean.</p>

              <h2 id="why">Why controllers get messy</h2>
              <p>A controller should only do three things: receive the request, call the right code, and return a response. Problems start when it also validates data, talks to the database, sends emails and calculates prices. That code can't be reused from a command, a queued job or an API endpoint.</p>
              <div class="callout warn">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <div><b>Warning sign</b>If you copy the same query or calculation into a second controller, it's time to move it out.</div>
              </div>

              <h2 id="structure">The folder structure</h2>
              <p>I split the application into clear layers. Each layer has one job:</p>
              <div class="code-block">
                <div class="code-head"><span>structure</span><button class="code-copy" type="button"><i class="fa-regular fa-copy"></i> Copy</button></div>
                <pre><code>app/
├── Http/
│   ├── Controllers/     <span class="tk-c"># thin — only request &amp; response</span>
│   └── Requests/        <span class="tk-c"># validation rules</span>
├── Services/            <span class="tk-c"># business logic</span>
├── Repositories/        <span class="tk-c"># database queries</span>
│   └── Contracts/       <span class="tk-c"># interfaces</span>
└── Models/</code></pre>
              </div>

              <h2 id="repository">The repository layer</h2>
              <p>Repositories hold <strong>all database queries</strong>. Controllers and services never write Eloquent queries directly. This makes it easy to optimise a query in one place, or swap the data source later.</p>
              <ul>
                <li>One repository per main model (Order, Product, Vendor).</li>
                <li>Bind an interface to the implementation in a service provider.</li>
                <li>Return models or collections &mdash; never HTTP responses.</li>
              </ul>

              <h2 id="service">The service layer</h2>
              <p>Services contain the <strong>business rules</strong>: placing an order, calculating commission, reserving stock. They use repositories and can be called from anywhere.</p>
              <div class="code-block">
                <div class="code-head"><span>php</span><button class="code-copy" type="button"><i class="fa-regular fa-copy"></i> Copy</button></div>
                <pre><code><span class="tk-c">// app/Services/OrderService.php</span>
<span class="tk-k">namespace</span> App\Services;

<span class="tk-k">use</span> App\Repositories\OrderRepository;
<span class="tk-k">use</span> Illuminate\Support\Facades\DB;

<span class="tk-k">class</span> <span class="tk-t">OrderService</span>
{
    <span class="tk-k">public function</span> <span class="tk-f">__construct</span>(
        <span class="tk-k">private</span> <span class="tk-t">OrderRepository</span> <span class="tk-v">$orders</span>
    ) {}

    <span class="tk-k">public function</span> <span class="tk-f">place</span>(<span class="tk-t">array</span> <span class="tk-v">$data</span>): <span class="tk-t">Order</span>
    {
        <span class="tk-k">return</span> DB::<span class="tk-f">transaction</span>(<span class="tk-k">fn</span> () =&gt;
            <span class="tk-v">$this</span>-&gt;orders-&gt;<span class="tk-f">create</span>(<span class="tk-v">$data</span>)
        );
    }
}</code></pre>
              </div>

              <h2 id="controller">A thin controller</h2>
              <p>With validation in a Form Request and logic in a service, the controller becomes tiny and easy to read:</p>
              <div class="code-block">
                <div class="code-head"><span>php</span><button class="code-copy" type="button"><i class="fa-regular fa-copy"></i> Copy</button></div>
                <pre><code><span class="tk-c">// app/Http/Controllers/OrderController.php</span>
<span class="tk-k">public function</span> <span class="tk-f">store</span>(<span class="tk-t">StoreOrderRequest</span> <span class="tk-v">$request</span>, <span class="tk-t">OrderService</span> <span class="tk-v">$service</span>)
{
    <span class="tk-v">$order</span> = <span class="tk-v">$service</span>-&gt;<span class="tk-f">place</span>(<span class="tk-v">$request</span>-&gt;<span class="tk-f">validated</span>());

    <span class="tk-k">return</span> <span class="tk-f">redirect</span>()-&gt;<span class="tk-f">route</span>(<span class="tk-s">'orders.show'</span>, <span class="tk-v">$order</span>);
}</code></pre>
              </div>
              <blockquote class="pull-quote">
                <i class="fa-solid fa-quote-left"></i>
                Controllers should be boring. All the interesting decisions belong in services.
              </blockquote>

              <h2 id="tips">Practical tips</h2>
              <div class="table-wrap">
                <table class="table table-c">
                  <thead><tr><th>Layer</th><th>Responsibility</th><th>Avoid</th></tr></thead>
                  <tbody>
                    <tr><td><code>Controller</code></td><td>Request &amp; response</td><td>Queries, calculations</td></tr>
                    <tr><td><code>FormRequest</code></td><td>Validation &amp; authorization</td><td>Business logic</td></tr>
                    <tr><td><code>Service</code></td><td>Business rules, transactions</td><td>HTTP-specific code</td></tr>
                    <tr><td><code>Repository</code></td><td>Database queries</td><td>Sending emails, responses</td></tr>
                  </tbody>
                </table>
              </div>
              <div class="callout tip">
                <i class="fa-solid fa-lightbulb"></i>
                <div><b>Tip</b>Don't add a repository for every tiny model. Use this structure where the business logic is real &mdash; orders, payments, stock.</div>
              </div>

              <h2 id="conclusion">Conclusion</h2>
              <p>This structure has saved my team a lot of time on large e-commerce and custom projects. New developers find code faster, bugs are easier to fix, and the same service can power the website, the API and background jobs.</p>

              <!-- Tags + share -->
              <div class="article-foot">
                <div class="tag-cloud"><a href="{{ route('blog.index') }}" class="tag">#Laravel</a><a href="{{ route('blog.index') }}" class="tag">#Architecture</a><a href="{{ route('blog.index') }}" class="tag">#PHP</a><a href="{{ route('blog.index') }}" class="tag">#CleanCode</a></div>
                <div class="social">
                  <a href="#" class="js-share" data-net="facebook" aria-label="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                  <a href="#" class="js-share" data-net="linkedin" aria-label="Share on LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                  <a href="#" class="js-share" data-net="x" aria-label="Share on X"><i class="fa-brands fa-x-twitter"></i></a>
                  <a href="#" class="js-copy-link" aria-label="Copy link"><i class="fa-solid fa-link"></i></a>
                </div>
              </div>

              <!-- Author box -->
              <div class="author-box">
                <span class="avatar-lg"><img src="{{ asset('assets/frontend/img/profile.svg') }}" alt="Khayrul Islam Shanto"></span>
                <div>
                  <small class="mono text-accent">written by</small>
                  <h5>Khayrul Islam Shanto</h5>
                  <p>Web Engineer &amp; Laravel Team Lead with 5+ years of experience building custom software and e-commerce platforms.</p>
                  <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('about') }}" class="link-arrow">About me <i class="fa-solid fa-arrow-right"></i></a>
                    <a href="{{ route('home') }}#contact" class="link-arrow">Hire me <i class="fa-solid fa-arrow-right"></i></a>
                  </div>
                </div>
              </div>

              <!-- Prev / Next -->
              <div class="pn-nav mt-4">
                <a href="{{ route('blog.show', 'designing-order-inventory-system') }}" class="pn-item">
                  <small><i class="fa-solid fa-arrow-left me-2"></i>Previous article</small>
                  <b>Designing an order &amp; inventory system that never oversells</b>
                </a>
                <a href="{{ route('blog.index') }}" class="pn-all" aria-label="All articles" title="All articles"><i class="fa-solid fa-grip"></i></a>
                <a href="{{ route('blog.index') }}" class="pn-item text-end">
                  <small>Next article<i class="fa-solid fa-arrow-right ms-2"></i></small>
                  <b>Coming soon</b>
                </a>
              </div>

              <!-- Comments -->
              <div class="comments" id="comments">
                <h3><i class="fa-regular fa-comments me-2 text-accent"></i>Leave a comment</h3>
                <p class="text-muted-c small">Your email address will not be published.</p>
                <form id="commentForm" novalidate>
                  <div class="row g-3">
                    <div class="col-md-6"><input type="text" name="author_name" class="form-control" placeholder="Name *" required aria-label="Name"></div>
                    <div class="col-md-6"><input type="email" name="author_email" class="form-control" placeholder="Email *" required aria-label="Email"></div>
                    <div class="col-12"><textarea name="body" class="form-control" rows="4" placeholder="Write your comment… *" required aria-label="Comment"></textarea></div>
                    <input type="text" class="hp-field" name="website" tabindex="-1" autocomplete="off">
                    <div class="col-12"><button class="btn btn-accent" type="submit"><i class="fa-regular fa-paper-plane me-2"></i>Post Comment</button></div>
                  </div>
                </form>
              </div>
            </article>
          </div>

          <!-- Sidebar -->
          <div class="col-lg-4">
            <aside class="pd-sidebar">
              <div class="card-c side-card d-none d-lg-block">
                <h6 class="side-title">// on this page</h6>
                <nav class="toc" data-toc>
                  <a href="#why" class="active">Why controllers get messy</a>
                  <a href="#structure">The folder structure</a>
                  <a href="#repository">The repository layer</a>
                  <a href="#service">The service layer</a>
                  <a href="#controller">A thin controller</a>
                  <a href="#tips">Practical tips</a>
                  <a href="#conclusion">Conclusion</a>
                </nav>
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

    <!-- =====================================================
         RELATED
    ====================================================== -->
    <section class="band">
      <div class="container">
        <div class="row align-items-end mb-5 g-3">
          <div class="col-lg-7">
            <div class="sec-label reveal">Keep reading</div>
            <h2 class="sec-title reveal d1">Related articles</h2>
          </div>
          <div class="col-lg-5 text-lg-end reveal d2">
            <span class="swipe-hint"><i class="fa-solid fa-hand-pointer"></i> swipe to explore</span>
            <a href="{{ route('blog.index') }}" class="link-arrow d-none d-md-inline-flex">All articles <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="row g-4 swipe-row">
          <div class="col-md-6 col-lg-4 reveal" data-cat="laravel">
            <article class="card-c card-lift post">
              <a href="{{ route('blog.show', 'laravel-queues-in-production') }}" class="thumb t-violet">
                <img src="{{ asset('assets/frontend/img/blog/laravel-queues-production.svg') }}" alt="Laravel queues in production: Supervisor, retries &amp; failed jobs" loading="lazy">
                <span class="p-badge">Laravel</span>
              </a>
              <div class="post-body">
                <div class="post-meta"><span><i class="fa-regular fa-calendar me-1"></i><time datetime="2026-10-05">Oct 05, 2026</time></span><span><i class="fa-regular fa-clock me-1"></i>7 min read</span></div>
                <h5><a href="{{ route('blog.show', 'laravel-queues-in-production') }}">Laravel queues in production: Supervisor, retries &amp; failed jobs</a></h5>
                <p>Running queue workers reliably &mdash; monitoring, retries, timeouts and handling failures.</p>
                <a href="{{ route('blog.show', 'laravel-queues-in-production') }}" class="link-arrow">Read article <i class="fa-solid fa-arrow-right"></i></a>
              </div>
            </article>
          </div>
          <div class="col-md-6 col-lg-4 reveal" data-cat="laravel">
            <article class="card-c card-lift post">
              <a href="{{ route('blog.show', 'building-role-permission-system') }}" class="thumb t-sky">
                <img src="{{ asset('assets/frontend/img/blog/role-permission-system.svg') }}" alt="Building a role &amp; permission system from scratch" loading="lazy">
                <span class="p-badge">Laravel</span>
              </a>
              <div class="post-body">
                <div class="post-meta"><span><i class="fa-regular fa-calendar me-1"></i><time datetime="2026-08-22">Aug 22, 2026</time></span><span><i class="fa-regular fa-clock me-1"></i>9 min read</span></div>
                <h5><a href="{{ route('blog.show', 'building-role-permission-system') }}">Building a role &amp; permission system from scratch</a></h5>
                <p>Gates, policies and a clean database design for flexible access control.</p>
                <a href="{{ route('blog.show', 'building-role-permission-system') }}" class="link-arrow">Read article <i class="fa-solid fa-arrow-right"></i></a>
              </div>
            </article>
          </div>
          <div class="col-md-6 col-lg-4 reveal" data-cat="ecommerce">
            <article class="card-c card-lift post">
              <a href="{{ route('blog.show', 'designing-order-inventory-system') }}" class="thumb t-lime">
                <img src="{{ asset('assets/frontend/img/blog/inventory-never-oversells.svg') }}" alt="Designing an order &amp; inventory system that never oversells" loading="lazy">
                <span class="p-badge">E-Commerce</span>
              </a>
              <div class="post-body">
                <div class="post-meta"><span><i class="fa-regular fa-calendar me-1"></i><time datetime="2026-11-18">Nov 18, 2026</time></span><span><i class="fa-regular fa-clock me-1"></i>8 min read</span></div>
                <h5><a href="{{ route('blog.show', 'designing-order-inventory-system') }}">Designing an order &amp; inventory system that never oversells</a></h5>
                <p>Database transactions, row locking and stock reservation patterns for busy online stores.</p>
                <a href="{{ route('blog.show', 'designing-order-inventory-system') }}" class="link-arrow">Read article <i class="fa-solid fa-arrow-right"></i></a>
              </div>
            </article>
          </div>
        </div>
      </div>
    </section>
@endsection
