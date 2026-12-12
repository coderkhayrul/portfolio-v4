    <!-- =====================================================
         08 BLOG
    ====================================================== -->
    <section id="blog" style="background: var(--bg-2); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
      <div class="container">
        <div class="row align-items-end mb-5 g-3">
          <div class="col-lg-7">
            <div class="sec-label reveal">08 &mdash; Notes</div>
            <h2 class="sec-title reveal d1">Latest from the blog</h2>
            <p class="sec-sub mt-3 reveal d2">Thoughts on Laravel, architecture, e-commerce and shipping software.</p>
          </div>
          <div class="col-lg-5 text-lg-end reveal d2">
            <a href="{{ route('blog.index') }}" class="link-arrow">Read all articles <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="row g-4 swipe-row">
          <div class="col-md-6 col-lg-4 reveal">
            <article class="card-c card-lift post">
              <a href="{{ route('blog.show', 'structuring-large-laravel-projects') }}" class="thumb t-rose">
                <img src="{{ asset('assets/frontend/img/blog/service-repository-layer.svg') }}" alt="Structuring large Laravel projects with a service &amp; repository layer" loading="lazy">
              </a>
              <div class="post-body">
                <div class="post-meta"><span><i class="fa-regular fa-folder me-1"></i>Laravel</span><span><i class="fa-regular fa-calendar me-1"></i>Dec 2026</span><span><i class="fa-regular fa-clock me-1"></i>6 min</span></div>
                <h5><a href="{{ route('blog.show', 'structuring-large-laravel-projects') }}">Structuring large Laravel projects with a service &amp; repository layer</a></h5>
                <p>How I keep controllers thin and business logic testable as projects grow.</p>
                <a href="{{ route('blog.show', 'structuring-large-laravel-projects') }}" class="link-arrow">Read more <i class="fa-solid fa-arrow-right"></i></a>
              </div>
            </article>
          </div>
          <div class="col-md-6 col-lg-4 reveal d1">
            <article class="card-c card-lift post">
              <a href="{{ route('blog.show', 'designing-order-inventory-system') }}" class="thumb t-lime">
                <img src="{{ asset('assets/frontend/img/blog/inventory-never-oversells.svg') }}" alt="Designing an order &amp; inventory system that never oversells" loading="lazy">
              </a>
              <div class="post-body">
                <div class="post-meta"><span><i class="fa-regular fa-folder me-1"></i>E-Commerce</span><span><i class="fa-regular fa-calendar me-1"></i>Nov 2026</span><span><i class="fa-regular fa-clock me-1"></i>8 min</span></div>
                <h5><a href="{{ route('blog.show', 'designing-order-inventory-system') }}">Designing an order &amp; inventory system that never oversells</a></h5>
                <p>Database locking, queues and stock reservation patterns for busy stores.</p>
                <a href="{{ route('blog.show', 'designing-order-inventory-system') }}" class="link-arrow">Read more <i class="fa-solid fa-arrow-right"></i></a>
              </div>
            </article>
          </div>
          <div class="col-md-6 col-lg-4 reveal d2">
            <article class="card-c card-lift post">
              <a href="{{ route('blog.show', 'deploying-laravel-on-ubuntu') }}" class="thumb t-sky">
                <img src="{{ asset('assets/frontend/img/blog/deploy-laravel-ubuntu.svg') }}" alt="Deploying Laravel on Ubuntu with Nginx, SSL &amp; Cloudflare" loading="lazy">
              </a>
              <div class="post-body">
                <div class="post-meta"><span><i class="fa-regular fa-folder me-1"></i>DevOps</span><span><i class="fa-regular fa-calendar me-1"></i>Oct 2026</span><span><i class="fa-regular fa-clock me-1"></i>5 min</span></div>
                <h5><a href="{{ route('blog.show', 'deploying-laravel-on-ubuntu') }}">Deploying Laravel on Ubuntu with Nginx, SSL &amp; Cloudflare</a></h5>
                <p>A step-by-step production checklist I use for every new server.</p>
                <a href="{{ route('blog.show', 'deploying-laravel-on-ubuntu') }}" class="link-arrow">Read more <i class="fa-solid fa-arrow-right"></i></a>
              </div>
            </article>
          </div>
        </div>
      </div>
    </section>
