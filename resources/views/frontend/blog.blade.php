@extends('layouts.app')

@section('title', $page->meta_title ?? 'Blog — Khayrul Islam Shanto | Laravel, Architecture & E-Commerce')
@section('meta_description', $page->meta_description ?? 'Practical articles on Laravel, software architecture, e-commerce and running apps in production.')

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
            <div class="prompt-line reveal d1"><span class="text-accent">khayrul@dev</span>:~$ {{ $page->content_json['terminal_prompt'] ?? 'ls ./notes --sort=latest' }}</div>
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

    @if ($featuredPost)
      <!-- =====================================================
           FEATURED POST
      ====================================================== -->
      <section class="pt-0 pb-5">
        <div class="container">
          <article class="card-c featured-post reveal">
            <div class="row g-0">
              <div class="col-lg-6">
                <a href="{{ route('blog.show', $featuredPost->slug) }}" class="thumb lg {{ $featuredPost->cover_tint ?: 't-rose' }} h-100">
                  <img src="{{ asset($featuredPost->cover_image ?: 'assets/frontend/img/blog/service-repository-layer.svg') }}" alt="{{ $featuredPost->title }}" loading="lazy">
                  <span class="p-badge hot">LATEST</span>
                </a>
              </div>
              <div class="col-lg-6">
                <div class="flagship-body">
                  <div class="post-meta mb-3">
                    <span class="chip star">{{ $featuredPost->category?->name ?? 'Laravel' }}</span>
                    <span><i class="fa-regular fa-calendar me-1"></i><time datetime="{{ $featuredPost->published_at?->toDateString() }}">{{ $featuredPost->published_at?->format('M d, Y') }}</time></span>
                    <span><i class="fa-regular fa-clock me-1"></i>{{ $featuredPost->read_time }} min read</span>
                  </div>
                  <h2 class="fp-title"><a href="{{ route('blog.show', $featuredPost->slug) }}">{{ $featuredPost->title }}</a></h2>
                  <p class="text-muted-c">{{ $featuredPost->excerpt }}</p>
                  <div class="author-row mt-4">
                    <span class="avatar-sm"><img src="{{ asset('assets/frontend/img/profile.svg') }}" alt="{{ $settings['owner_name'] ?? 'Khayrul Islam Shanto' }}"></span>
                    <div><b>{{ $settings['owner_name'] ?? 'Khayrul Islam Shanto' }}</b><small>{{ $settings['role_title'] ?? 'Web Engineer · Team Lead' }}</small></div>
                    <a href="{{ route('blog.show', $featuredPost->slug) }}" class="btn btn-accent ms-auto">Read <i class="fa-solid fa-arrow-right ms-1"></i></a>
                  </div>
                </div>
              </div>
            </div>
          </article>
        </div>
      </section>
    @endif

    @php
      $gridPosts = $featuredPost ? $posts->where('id', '!=', $featuredPost->id) : $posts;
    @endphp

    <!-- =====================================================
         ALL POSTS + SIDEBAR
    ====================================================== -->
    <section class="pt-0" id="posts">
      <div class="container">
        <div class="row g-5">
          <div class="col-lg-8">
            <div class="filter-bar mb-3 blog-filter">
              <button class="filter-btn active" type="button" data-filter="all">All<span class="cnt">{{ $gridPosts->count() }}</span></button>
              @foreach ($categories as $category)
                @php $cnt = $gridPosts->where('category_id', $category->id)->count(); @endphp
                <button class="filter-btn" type="button" data-filter="{{ $category->slug }}">{{ $category->name }}<span class="cnt">{{ $cnt }}</span></button>
              @endforeach
            </div>
            <div class="result-line" id="bResult">showing <b>{{ $gridPosts->count() }}</b> articles</div>

            <div class="row g-4" id="postGrid">
              @foreach ($gridPosts as $post)
                <div class="col-md-6 post-item" data-cat="{{ $post->category?->slug ?? 'all' }}">
                  <article class="card-c card-lift post">
                    <a href="{{ route('blog.show', $post->slug) }}" class="thumb {{ $post->cover_tint ?: 't-lime' }}">
                      <img src="{{ asset($post->cover_image ?: 'assets/frontend/img/blog/inventory-never-oversells.svg') }}" alt="{{ $post->title }}" loading="lazy">
                      <span class="p-badge">{{ $post->category?->name ?? 'Notes' }}</span>
                    </a>
                    <div class="post-body">
                      <div class="post-meta"><span><i class="fa-regular fa-calendar me-1"></i><time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format('M d, Y') }}</time></span><span><i class="fa-regular fa-clock me-1"></i>{{ $post->read_time }} min read</span></div>
                      <h5><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h5>
                      <p>{{ $post->excerpt }}</p>
                      <a href="{{ route('blog.show', $post->slug) }}" class="link-arrow">Read article <i class="fa-solid fa-arrow-right"></i></a>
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
                @foreach ($categories as $category)
                  @php $totalInCat = $posts->where('category_id', $category->id)->count(); @endphp
                  <a href="#" class="side-cat" data-filter="{{ $category->slug }}"><span>{{ $category->name }}</span><b>{{ str_pad((string) $totalInCat, 2, '0', STR_PAD_LEFT) }}</b></a>
                @endforeach
              </div>

              <div class="card-c side-card">
                <h6 class="side-title">// popular</h6>
                @foreach ($popularPosts as $popular)
                  <a href="{{ route('blog.show', $popular->slug) }}" class="mini-post">
                    <span class="mp-thumb"><img src="{{ asset($popular->cover_image ?: 'assets/frontend/img/blog/inventory-never-oversells.svg') }}" alt="{{ $popular->title }}" loading="lazy"></span>
                    <span><b>{{ $popular->title }}</b><small>{{ $popular->published_at?->format('M d, Y') }} &middot; {{ $popular->read_time }} min</small></span>
                  </a>
                @endforeach
              </div>

              <div class="card-c side-card">
                <h6 class="side-title">// tags</h6>
                <div class="tag-cloud">
                  @foreach ($tags->take(12) as $tag)
                    <a href="{{ route('blog.index') }}" class="tag">#{{ $tag->name }}</a>
                  @endforeach
                </div>
              </div>

              <div class="side-news">
                <i class="fa-regular fa-envelope-open"></i>
                <h5>Get new articles by email</h5>
                <p>Laravel, architecture &amp; e-commerce tips. No spam.</p>
                <form class="newsletter js-subscribe" data-action="{{ route('api.v1.newsletter.store') }}">
                  <input type="email" name="email" placeholder="your@email.com" required aria-label="Email">
                  <input type="text" class="hp-field" name="website" tabindex="-1" autocomplete="off">
                  <button class="btn btn-dark" type="submit" aria-label="Subscribe"><i class="fa-solid fa-arrow-right"></i></button>
                </form>
              </div>
            </aside>
          </div>
        </div>
      </div>
    </section>
@endsection
