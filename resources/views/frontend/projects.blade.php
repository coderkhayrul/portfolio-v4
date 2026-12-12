@extends('layouts.app')

@section('title', $page->meta_title ?? 'Projects — Khayrul Islam Shanto | Laravel & E-Commerce Portfolio')
@section('meta_description', $page->meta_description ?? 'E-commerce platforms, custom business applications, websites and open-source tools built by Khayrul Islam Shanto.')

@section('content')
    <!-- =====================================================
         PAGE HERO
    ====================================================== -->
    <section class="page-hero pb-5">
      <div class="container">
        <nav class="crumb reveal" aria-label="breadcrumb">
          <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i></a>
          <i class="fa-solid fa-chevron-right"></i>
          <span>Projects</span>
        </nav>
        <div class="row align-items-end g-4">
          <div class="col-lg-7">
            <div class="prompt-line reveal d1"><span class="text-accent">khayrul@dev</span>:~$ ls ./projects</div>
            <h1 class="page-title reveal d1">My <span class="outline">work</span><span class="text-accent">.</span></h1>
            <p class="sec-sub reveal d2">E-commerce platforms, custom business applications, websites and open-source tools &mdash; designed, built and shipped to production.</p>
          </div>
          <div class="col-lg-5 reveal d2">
            <div class="hero-stats">
              <div><b><span class="counter" data-count="{{ $projects->count() }}">0</span></b><small>Showcased</small></div>
              <div><b><span class="counter" data-count="{{ (int) preg_replace('/\D+/', '', (string) ($settings['projects_delivered'] ?? '50')) }}">0</span><span>+</span></b><small>Delivered</small></div>
              <div><b><span class="counter" data-count="{{ $categories->count() }}">0</span></b><small>Categories</small></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    @if ($flagshipProject)
      <!-- =====================================================
           FEATURED
      ====================================================== -->
      <section class="pt-0 pb-5" id="featured">
        <div class="container">
          <div class="card-c flagship reveal">
            <div class="row g-0">
              <div class="col-lg-6">
                <div class="flagship-body">
                  <span class="chip star mb-3"><i class="fa-solid fa-star"></i> Featured Case Study</span>
                  <h2 class="fw-bold mb-2" style="letter-spacing:-.02em">{{ $flagshipProject->title }}</h2>
                  <p class="text-muted-c">{{ $flagshipProject->summary }}</p>
                  <div class="row g-3 my-3">
                    <div class="col-6"><div class="mini-fact"><small>Role</small><b>{{ $flagshipProject->role ?? 'Architect & Lead Dev' }}</b></div></div>
                    <div class="col-6"><div class="mini-fact"><small>Type</small><b>{{ $flagshipProject->category?->name ?? 'E-Commerce' }}</b></div></div>
                    <div class="col-6"><div class="mini-fact"><small>Year</small><b>{{ $flagshipProject->year ?? '2025' }}</b></div></div>
                    <div class="col-6"><div class="mini-fact"><small>Stack</small><b>{{ implode(' · ', array_slice($flagshipProject->tech_stack_json ?? ['Laravel'], 0, 2)) }}</b></div></div>
                  </div>
                  @if (!empty($flagshipProject->highlights_json))
                    <ul class="mb-4">
                      @foreach ($flagshipProject->highlights_json as $highlight)
                        <li><i class="fa-solid fa-check"></i>{{ $highlight }}</li>
                      @endforeach
                    </ul>
                  @endif
                  <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('projects.show', $flagshipProject->slug) }}" class="btn btn-accent">Read Case Study <i class="fa-solid fa-arrow-right ms-1"></i></a>
                    @if ($flagshipProject->live_url)
                      <a href="{{ $flagshipProject->live_url }}" target="_blank" rel="noopener" class="btn btn-ghost"><i class="fa-solid fa-arrow-up-right-from-square me-2"></i>Live Demo</a>
                    @endif
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="thumb lg {{ $flagshipProject->thumb_tint ?: 't-lime' }}">
                  <img src="{{ asset($flagshipProject->thumbnail ?: 'assets/frontend/img/projects/multi-vendor-marketplace.svg') }}" alt="{{ $flagshipProject->title }}" loading="lazy">
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    @endif

    <!-- =====================================================
         ALL PROJECTS
    ====================================================== -->
    <section class="pt-0" id="work">
      <div class="toolbar">
        <div class="container">
          <div class="row g-2 align-items-center">
            <div class="col-lg-5 order-lg-2">
              <div class="d-flex gap-2">
                <div class="search-box flex-grow-1">
                  <i class="fa-solid fa-magnifying-glass"></i>
                  <input type="search" class="form-control" id="pSearch" placeholder="Search projects or tech…" aria-label="Search projects">
                  <kbd class="d-none d-md-inline">/</kbd>
                </div>
                <select class="form-select w-auto" id="pSort" aria-label="Sort projects">
                  <option value="latest">Latest</option>
                  <option value="oldest">Oldest</option>
                  <option value="az">A &ndash; Z</option>
                </select>
                <div class="view-toggle d-none d-md-flex">
                  <button class="active" type="button" data-view="grid" aria-label="Grid view"><i class="fa-solid fa-grip"></i></button>
                  <button type="button" data-view="list" aria-label="List view"><i class="fa-solid fa-list"></i></button>
                </div>
              </div>
            </div>
            <div class="col-lg-7 order-lg-1">
              <div class="filter-bar">
                <button class="filter-btn active" type="button" data-filter="all">All<span class="cnt">{{ $projects->count() }}</span></button>
                @foreach ($categories as $category)
                  @php $catCount = $projects->where('category_id', $category->id)->count(); @endphp
                  <button class="filter-btn" type="button" data-filter="{{ $category->slug }}">{{ $category->name }}<span class="cnt">{{ $catCount }}</span></button>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="container">
        <div class="result-line" id="resultLine">showing <b>{{ $projects->count() }}</b> projects</div>
        <div class="row g-4" id="workGrid" data-endpoint="{{ route('api.v1.projects.index') }}">
          @foreach ($projects as $index => $project)
            <div class="col-md-6 col-lg-4 project-item" data-cat="{{ $project->category?->slug ?? 'all' }}" data-year="{{ $project->year ?? '2025' }}" data-title="{{ $project->title }}" data-order="{{ $index }}">
              <div class="card-c card-lift project-card">
                <a href="{{ route('projects.show', $project->slug) }}" class="thumb {{ $project->thumb_tint ?: 't-lime' }}">
                  <img src="{{ asset($project->thumbnail ?: 'assets/frontend/img/projects/multi-vendor-marketplace.svg') }}" alt="{{ $project->title }}" loading="lazy">
                  @if ($project->is_flagship)
                    <span class="p-badge hot">FEATURED</span>
                  @elseif ($project->category?->slug === 'open-source')
                    <span class="p-badge">OPEN SOURCE</span>
                  @endif
                </a>
                <div class="project-body">
                  <div class="project-top"><span class="project-cat">// {{ strtolower($project->category?->name ?? 'project') }}</span><span class="project-year">{{ $project->year ?? '2025' }}</span></div>
                  <h5><a href="{{ route('projects.show', $project->slug) }}">{{ $project->title }}</a></h5>
                  <p>{{ $project->summary }}</p>
                  @if (!empty($project->tech_stack_json))
                    <div class="d-flex flex-wrap gap-2 mb-3">
                      @foreach (array_slice($project->tech_stack_json, 0, 4) as $tech)
                        <span class="chip">{{ $tech }}</span>
                      @endforeach
                    </div>
                  @endif
                  <div class="project-actions">
                    <a href="{{ route('projects.show', $project->slug) }}" class="link-arrow">View details <i class="fa-solid fa-arrow-right"></i></a>
                    @if ($project->live_url)
                      <a href="{{ $project->live_url }}" target="_blank" rel="noopener" class="icon-btn" aria-label="Live preview" title="Live preview"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>

        <div class="empty-state" id="emptyState">
          <i class="fa-solid fa-folder-open d-block"></i>
          <h5>No projects found</h5>
          <p class="text-muted-c mb-3">Try a different keyword or category.</p>
          <button class="btn btn-ghost" type="button" id="resetFilters"><i class="fa-solid fa-rotate-left me-2"></i>Reset filters</button>
        </div>

        <div class="text-center mt-5">
          <button class="btn btn-ghost" type="button" id="loadMore"><i class="fa-solid fa-plus me-2"></i>Load more projects</button>
        </div>
      </div>
    </section>

    <!-- =====================================================
         INDUSTRIES + CTA
    ====================================================== -->
    <section class="band" id="industries">
      <div class="container">
        <div class="row g-5 align-items-center">
          <div class="col-lg-4">
            <div class="sec-label reveal">Industries</div>
            <h2 class="sec-title reveal d1">Businesses I've built for</h2>
            <p class="sec-sub mt-3 reveal d2">Different industries, same goal &mdash; software that saves time and grows revenue.</p>
          </div>
          <div class="col-lg-8">
            <div class="row g-3 row-cols-2 row-cols-md-3">
              <div class="col reveal"><div class="industry"><i class="fa-solid fa-shirt"></i>Fashion &amp; Retail</div></div>
              <div class="col reveal d1"><div class="industry"><i class="fa-solid fa-basket-shopping"></i>Grocery</div></div>
              <div class="col reveal d2"><div class="industry"><i class="fa-solid fa-graduation-cap"></i>Education</div></div>
              <div class="col reveal"><div class="industry"><i class="fa-solid fa-stethoscope"></i>Healthcare</div></div>
              <div class="col reveal d1"><div class="industry"><i class="fa-solid fa-house-chimney"></i>Real Estate</div></div>
              <div class="col reveal d2"><div class="industry"><i class="fa-solid fa-industry"></i>Manufacturing</div></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section>
      <div class="container">
        <div class="cta-band reveal">
          <div class="row align-items-center g-4 position-relative" style="z-index:1">
            <div class="col-lg-8">
              <h2 class="mb-2">Have a project in mind?</h2>
              <p class="mb-0">Let's turn your idea into the next project on this page.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
              <a href="{{ route('home') }}#contact" class="btn btn-dark"><i class="fa-regular fa-paper-plane me-2"></i>Start a Project</a>
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection
