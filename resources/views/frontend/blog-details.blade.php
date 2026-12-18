@extends('layouts.app')

@section('title', $post->title . ' — Blog | ' . ($settings['owner_name'] ?? 'Khayrul Islam Shanto'))
@section('meta_description', $post->excerpt)
@section('og_type', 'article')
@section('og_image', asset($post->cover_image ?: 'assets/frontend/img/blog/service-repository-layer.svg'))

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
          <span>{{ $post->category?->name ?? 'Article' }}</span>
        </nav>
        <div class="article-head">
          <div class="d-flex flex-wrap gap-2 mb-3 reveal d1">
            <a href="{{ route('blog.index') }}" class="chip star">{{ $post->category?->name ?? 'Laravel' }}</a>
            @foreach ($post->tags as $tag)
              <span class="chip">{{ $tag->name }}</span>
            @endforeach
          </div>
          <h1 class="pd-title article-title reveal d1">{{ $post->title }}</h1>
          <p class="sec-sub reveal d2" style="max-width:720px">{{ $post->excerpt }}</p>
          <div class="author-row mt-4 reveal d3">
            <span class="avatar-sm"><img src="{{ asset('assets/frontend/img/profile.svg') }}" alt="{{ $settings['owner_name'] ?? 'Khayrul Islam Shanto' }}"></span>
            <div><b>{{ $settings['owner_name'] ?? 'Khayrul Islam Shanto' }}</b><small>{{ $settings['role_title'] ?? 'Web Engineer · Team Lead' }}</small></div>
            <div class="post-meta ms-md-4">
              <span><i class="fa-regular fa-calendar me-1"></i><time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format('M d, Y') }}</time></span>
              <span><i class="fa-regular fa-clock me-1"></i>{{ $post->read_time }} min read</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Cover -->
    <section class="pt-0 pb-5">
      <div class="container">
        <figure class="article-cover reveal"><img src="{{ asset($post->cover_image ?: 'assets/frontend/img/blog/service-repository-layer.svg') }}" alt="{{ $post->title }}"></figure>
      </div>
    </section>

    <!-- =====================================================
         ARTICLE BODY
    ====================================================== -->
    <section class="pt-0" id="article">
      <div class="container">
        <div class="row g-5">
          <div class="col-lg-8">
            <article class="post-content" data-progress>
              <p class="lead-p">{{ $post->excerpt }}</p>

              {!! $post->safeContent() !!}

              <!-- Tags + share -->
              <div class="article-foot">
                <div class="tag-cloud">
                  @foreach ($post->tags as $tag)
                    <a href="{{ route('blog.index') }}" class="tag">#{{ $tag->name }}</a>
                  @endforeach
                </div>
                <div class="social">
                  <a href="#" class="js-share" data-net="facebook" aria-label="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                  <a href="#" class="js-share" data-net="linkedin" aria-label="Share on LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                  <a href="#" class="js-share" data-net="x" aria-label="Share on X"><i class="fa-brands fa-x-twitter"></i></a>
                  <a href="#" class="js-copy-link" aria-label="Copy link"><i class="fa-solid fa-link"></i></a>
                </div>
              </div>

              <!-- Author box -->
              <div class="author-box">
                <span class="avatar-lg"><img src="{{ asset('assets/frontend/img/profile.svg') }}" alt="{{ $settings['owner_name'] ?? 'Khayrul Islam Shanto' }}"></span>
                <div>
                  <small class="mono text-accent">written by</small>
                  <h5>{{ $settings['owner_name'] ?? 'Khayrul Islam Shanto' }}</h5>
                  <p>{{ $settings['bio_short'] ?? 'Web Engineer & Laravel Team Lead with 5+ years of experience building custom software and e-commerce platforms.' }}</p>
                  <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('about') }}" class="link-arrow">About me <i class="fa-solid fa-arrow-right"></i></a>
                    <a href="{{ route('home') }}#contact" class="link-arrow">Hire me <i class="fa-solid fa-arrow-right"></i></a>
                  </div>
                </div>
              </div>

              <!-- Prev / Next -->
              <div class="pn-nav mt-4">
                @if ($previousPost)
                  <a href="{{ route('blog.show', $previousPost->slug) }}" class="pn-item">
                    <small><i class="fa-solid fa-arrow-left me-2"></i>Previous article</small>
                    <b>{{ $previousPost->title }}</b>
                  </a>
                @else
                  <a href="{{ route('blog.index') }}" class="pn-item">
                    <small><i class="fa-solid fa-arrow-left me-2"></i>Archive</small>
                    <b>All Articles</b>
                  </a>
                @endif
                <a href="{{ route('blog.index') }}" class="pn-all" aria-label="All articles" title="All articles"><i class="fa-solid fa-grip"></i></a>
                @if ($nextPost)
                  <a href="{{ route('blog.show', $nextPost->slug) }}" class="pn-item text-end">
                    <small>Next article<i class="fa-solid fa-arrow-right ms-2"></i></small>
                    <b>{{ $nextPost->title }}</b>
                  </a>
                @else
                  <a href="{{ route('blog.index') }}" class="pn-item text-end">
                    <small>Keep exploring<i class="fa-solid fa-arrow-right ms-2"></i></small>
                    <b>More Articles</b>
                  </a>
                @endif
              </div>

              <!-- Comments -->
              <div class="comments" id="comments">
                <h3><i class="fa-regular fa-comments me-2 text-accent"></i>Comments ({{ $post->comments->count() }})</h3>
                @if ($post->comments->isNotEmpty())
                  <div class="d-flex flex-column gap-3 my-4">
                    @foreach ($post->comments as $comment)
                      <div class="card-c p-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                          <b>{{ $comment->name }}</b>
                          <small class="mono text-muted-c">{{ $comment->created_at?->diffForHumans() }}</small>
                        </div>
                        <p class="mb-0 text-muted-c">{{ $comment->body }}</p>
                      </div>
                    @endforeach
                  </div>
                @endif

                <p class="text-muted-c small">Leave a comment &mdash; your email address will not be published.</p>
                <form id="commentForm" data-action="{{ route('api.v1.blog.comments.store', $post->slug) }}" novalidate>
                  <div class="row g-3">
                    <div class="col-md-6"><input type="text" name="name" class="form-control" placeholder="Name *" required aria-label="Name"></div>
                    <div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Email *" required aria-label="Email"></div>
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
              <div class="card-c side-card">
                <h6 class="side-title">// popular</h6>
                @foreach ($popularPosts as $popular)
                  <a href="{{ route('blog.show', $popular->slug) }}" class="mini-post">
                    <span class="mp-thumb"><img src="{{ asset($popular->cover_image ?: 'assets/frontend/img/blog/inventory-never-oversells.svg') }}" alt="{{ $popular->title }}" loading="lazy"></span>
                    <span><b>{{ $popular->title }}</b><small>{{ $popular->published_at?->format('M d, Y') }} &middot; {{ $popular->read_time }} min</small></span>
                  </a>
                @endforeach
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

    @if ($relatedPosts->isNotEmpty())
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
            @foreach ($relatedPosts as $index => $relPost)
              <div class="col-md-6 col-lg-4 reveal d{{ $index % 3 }}">
                <article class="card-c card-lift post">
                  <a href="{{ route('blog.show', $relPost->slug) }}" class="thumb {{ $relPost->cover_tint ?: 't-violet' }}">
                    <img src="{{ asset($relPost->cover_image ?: 'assets/frontend/img/blog/laravel-queues-production.svg') }}" alt="{{ $relPost->title }}" loading="lazy">
                    <span class="p-badge">{{ $relPost->category?->name ?? 'Notes' }}</span>
                  </a>
                  <div class="post-body">
                    <div class="post-meta"><span><i class="fa-regular fa-calendar me-1"></i><time datetime="{{ $relPost->published_at?->toDateString() }}">{{ $relPost->published_at?->format('M d, Y') }}</time></span><span><i class="fa-regular fa-clock me-1"></i>{{ $relPost->read_time }} min read</span></div>
                    <h5><a href="{{ route('blog.show', $relPost->slug) }}">{{ $relPost->title }}</a></h5>
                    <p>{{ $relPost->excerpt }}</p>
                    <a href="{{ route('blog.show', $relPost->slug) }}" class="link-arrow">Read article <i class="fa-solid fa-arrow-right"></i></a>
                  </div>
                </article>
              </div>
            @endforeach
          </div>
        </div>
      </section>
    @endif
@endsection
