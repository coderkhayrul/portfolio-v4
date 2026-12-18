    <!-- =====================================================
         08 BLOG
    ====================================================== -->
    <section id="blog" style="background: var(--bg-2); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
      <div class="container">
        <div class="row align-items-end mb-5 g-3">
          <div class="col-lg-7">
            <div class="sec-label reveal">08 &mdash; Notes</div>
            <h2 class="sec-title reveal d1">{{ $page?->content_json['blog_heading'] ?? 'Latest from the blog' }}</h2>
            <p class="sec-sub mt-3 reveal d2">{{ $page?->content_json['blog_sub'] ?? 'Thoughts on Laravel, architecture, e-commerce and shipping software.' }}</p>
          </div>
          <div class="col-lg-5 text-lg-end reveal d2">
            <a href="{{ route('blog.index') }}" class="link-arrow">Read all articles <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="row g-4 swipe-row">
          @foreach ($posts as $index => $post)
            <div class="col-md-6 col-lg-4 reveal d{{ $index % 3 }}">
              <article class="card-c card-lift post">
                <a href="{{ route('blog.show', $post->slug) }}" class="thumb {{ $post->cover_tint ?: 't-rose' }}">
                  <img src="{{ asset($post->cover_image ?: 'assets/frontend/img/blog/service-repository-layer.svg') }}" alt="{{ $post->title }}" loading="lazy">
                </a>
                <div class="post-body">
                  <div class="post-meta">
                    <span><i class="fa-regular fa-folder me-1"></i>{{ $post->category?->name ?? 'General' }}</span>
                    <span><i class="fa-regular fa-calendar me-1"></i>{{ $post->published_at?->format('M Y') }}</span>
                    <span><i class="fa-regular fa-clock me-1"></i>{{ $post->read_time }} min</span>
                  </div>
                  <h3 class="h5"><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h3>
                  <p>{{ $post->excerpt }}</p>
                  <a href="{{ route('blog.show', $post->slug) }}" class="link-arrow" aria-label="Read more about {{ $post->title }}">Read more <span class="visually-hidden">about {{ $post->title }}</span><i class="fa-solid fa-arrow-right"></i></a>
                </div>
              </article>
            </div>
          @endforeach
        </div>
      </div>
    </section>
