@extends('layouts.app')

@section('title', $project->title . ' — Case Study | ' . ($settings['owner_name'] ?? 'Khayrul Islam Shanto'))
@section('meta_description', $project->summary)
@section('og_image', asset($project->thumbnail ?: 'assets/frontend/img/projects/multi-vendor-marketplace.svg'))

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
          <span>{{ $project->title }}</span>
        </nav>

        <div class="row g-4 align-items-end">
          <div class="col-lg-8">
            <div class="d-flex flex-wrap gap-2 mb-3 reveal d1">
              @if ($project->is_flagship || $project->is_featured)
                <span class="chip star"><i class="fa-solid fa-star"></i> {{ $project->is_flagship ? 'Flagship' : 'Featured' }}</span>
              @endif
              <span class="chip">// {{ strtolower($project->category?->name ?? 'project') }}</span>
              <span class="chip"><span class="pulse d-inline-block me-1" style="width:6px;height:6px"></span> Live</span>
            </div>
            <h1 class="pd-title reveal d1">{{ $project->title }}<span class="text-accent">.</span></h1>
            <p class="sec-sub reveal d2" style="max-width:680px">{{ $project->summary }}</p>
          </div>
          <div class="col-lg-4 text-lg-end reveal d2">
            <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
              @if ($project->live_url)
                <a href="{{ $project->live_url }}" target="_blank" rel="noopener" class="btn btn-accent"><i class="fa-solid fa-arrow-up-right-from-square me-2"></i>Live Demo</a>
              @else
                <a href="{{ route('home') }}#contact" class="btn btn-accent"><i class="fa-regular fa-paper-plane me-2"></i>Request Demo</a>
              @endif
              @if ($project->github_url)
                <a href="{{ $project->github_url }}" target="_blank" rel="noopener" class="btn btn-ghost"><i class="fa-brands fa-github me-2"></i>Source</a>
              @endif
            </div>
          </div>
        </div>

        <div class="meta-strip reveal d3">
          <div><small>Client</small><b>{{ $project->client ?? 'Confidential' }}</b></div>
          <div><small>My Role</small><b>{{ $project->role ?? 'Architect & Lead Dev' }}</b></div>
          <div><small>Timeline</small><b>{{ $project->timeline ?? '—' }}</b></div>
          <div><small>Year</small><b>{{ $project->year ?? '2025' }}</b></div>
          <div><small>Category</small><b>{{ $project->category?->name ?? 'Software' }}</b></div>
        </div>
      </div>
    </section>

    @php
      $gallery = $project->gallery_json ?: [
        ['label' => $project->title, 'src' => $project->thumbnail ?: 'assets/frontend/img/projects/gallery-dashboard.svg', 'tint' => $project->thumb_tint ?: 't-lime', 'icon' => 'fa-gauge-high', 'path' => '/'],
      ];
      $firstSlide = $gallery[0];
    @endphp

    <!-- =====================================================
         GALLERY
    ====================================================== -->
    <section class="pt-0 pb-5" id="gallery">
      <div class="container">
        <div class="gallery-main card-c reveal">
          <div class="gallery-stage {{ $firstSlide['tint'] ?? 't-lime' }}" id="galStage">
            <img src="{{ asset($firstSlide['src']) }}" alt="{{ $firstSlide['label'] }}" id="galImg">
            <span class="stage-label" id="galLabel"><i class="fa-solid {{ $firstSlide['icon'] ?? 'fa-gauge-high' }} me-2"></i>{{ $firstSlide['label'] }}</span>
          </div>
        </div>
        @if (count($gallery) > 1)
          <div class="gallery-thumbs reveal d1">
            @foreach ($gallery as $idx => $slide)
              <button
                class="g-thumb {{ $idx === 0 ? 'active' : '' }}"
                type="button"
                data-src="{{ asset($slide['src']) }}"
                data-tint="{{ $slide['tint'] ?? 't-lime' }}"
                data-label="{{ $slide['label'] }}"
                data-icon="{{ $slide['icon'] ?? 'fa-gauge-high' }}"
                data-path="{{ $slide['path'] ?? '/' }}"
              >
                <span><img src="{{ asset($slide['src']) }}" alt="{{ $slide['label'] }}" loading="lazy"></span>{{ $slide['label'] }}
              </button>
            @endforeach
          </div>
        @endif
      </div>
    </section>

    <!-- =====================================================
         CASE STUDY CONTENT
    ====================================================== -->
    <section class="pt-0" id="case">
      <div class="container">

        <div class="toc-mobile d-lg-none" data-toc>
          <a href="#overview" class="active">Overview</a>
          @if ($project->challenge)<a href="#problem">Challenge</a>@endif
          @if ($project->approach)<a href="#approach">Approach</a>@endif
          @if (!empty($project->architecture_json))<a href="#architecture">Architecture</a>@endif
          @if ($project->outcome)<a href="#outcome">Outcome</a>@endif
        </div>

        <div class="row g-5">
          <div class="col-lg-8">
            <article class="case" data-progress>

              <div class="case-block" id="overview">
                <div class="sec-label">01 &mdash; Overview</div>
                <h2>Project overview</h2>
                <p>{{ $project->summary }}</p>
                @if (!empty($project->highlights_json))
                  <ul class="case-list">
                    @foreach ($project->highlights_json as $highlight)
                      <li>{{ $highlight }}</li>
                    @endforeach
                  </ul>
                @endif
              </div>

              @if ($project->challenge)
                <div class="case-block" id="problem">
                  <div class="sec-label">02 &mdash; The Challenge</div>
                  <h2>What needed to be solved</h2>
                  <div class="pac-card problem">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <div><p class="mb-0">{{ $project->challenge }}</p></div>
                  </div>
                </div>
              @endif

              @if ($project->approach)
                <div class="case-block" id="approach">
                  <div class="sec-label">03 &mdash; My Approach</div>
                  <h2>How I solved it</h2>
                  <p>{{ $project->approach }}</p>
                </div>
              @endif

              @if (!empty($project->architecture_json))
                <div class="case-block" id="architecture">
                  <div class="sec-label">04 &mdash; Architecture</div>
                  <h2>System architecture</h2>
                  <div class="terminal">
                    <div class="terminal-bar"><span class="r"></span><span class="y"></span><span class="g"></span><small>architecture.txt</small></div>
                    <div class="terminal-body arch">
                      @foreach ($project->architecture_json as $layerIdx => $layer)
                        @if ($layerIdx > 0)
                          <div class="arch-arrow"><i class="fa-solid fa-arrow-down"></i></div>
                        @endif
                        <div class="arch-layer {{ ($layer['layer'] ?? '') === 'app' ? 'hl' : '' }}">
                          <span class="al-name">{{ $layer['layer'] ?? 'layer' }}</span>
                          <div class="al-items">
                            @foreach ($layer['items'] ?? [] as $item)
                              <span>{{ $item }}</span>
                            @endforeach
                          </div>
                        </div>
                      @endforeach
                    </div>
                  </div>
                </div>
              @endif

              @if ($project->outcome || !empty($project->metrics_json))
                <div class="case-block" id="outcome">
                  <div class="sec-label">05 &mdash; Outcome</div>
                  <h2>Results</h2>
                  @if (!empty($project->metrics_json))
                    <div class="row g-3 mb-4">
                      @foreach ($project->metrics_json as $metric)
                        <div class="col-6 col-md-3">
                          <div class="card-c stat stat-sm text-center">
                            <div class="num">{{ $metric['value'] }}</div>
                            <p>{{ $metric['label'] }}</p>
                          </div>
                        </div>
                      @endforeach
                    </div>
                  @endif
                  @if ($project->outcome)
                    <div class="pac-card outcome">
                      <i class="fa-solid fa-circle-check"></i>
                      <p class="mb-0">{{ $project->outcome }}</p>
                    </div>
                  @endif
                </div>
              @endif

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
                <div class="info-row"><span><i class="fa-regular fa-user"></i>Client</span><b>{{ $project->client ?? 'Confidential' }}</b></div>
                <div class="info-row"><span><i class="fa-solid fa-user-gear"></i>Role</span><b>{{ $project->role ?? 'Architect & Lead' }}</b></div>
                <div class="info-row"><span><i class="fa-regular fa-calendar"></i>Duration</span><b>{{ $project->timeline ?? '—' }}</b></div>
                <div class="info-row"><span><i class="fa-solid fa-layer-group"></i>Category</span><b>{{ $project->category?->name ?? 'Software' }}</b></div>
                <div class="info-row"><span><i class="fa-solid fa-signal"></i>Status</span><b class="text-accent">{{ ucfirst($project->status) }}</b></div>
                @if (!empty($project->tech_stack_json))
                  <h6 class="side-title mt-4">// tech stack</h6>
                  <div class="d-flex flex-wrap gap-2">
                    @foreach ($project->tech_stack_json as $tech)
                      <span class="skill-tag m-0">{{ $tech }}</span>
                    @endforeach
                  </div>
                @endif
              </div>

              <div class="card-c side-card d-none d-lg-block">
                <h6 class="side-title">// on this page</h6>
                <nav class="toc" data-toc>
                  <a href="#overview" class="active">Overview</a>
                  @if ($project->challenge)<a href="#problem">The Challenge</a>@endif
                  @if ($project->approach)<a href="#approach">My Approach</a>@endif
                  @if (!empty($project->architecture_json))<a href="#architecture">Architecture</a>@endif
                  @if ($project->outcome)<a href="#outcome">Outcome</a>@endif
                </nav>
              </div>

              <div class="side-cta">
                <i class="fa-solid fa-rocket"></i>
                <h5>Need something similar?</h5>
                <p>I can build a custom application or online store tailored to your business.</p>
                <a href="{{ route('home') }}#contact" class="btn btn-dark w-100">Let's talk <i class="fa-solid fa-arrow-right ms-1"></i></a>
              </div>
            </aside>
          </div>
        </div>

        <!-- Prev / Next -->
        <div class="pn-nav">
          @if ($previousProject)
            <a href="{{ route('projects.show', $previousProject->slug) }}" class="pn-item">
              <small><i class="fa-solid fa-arrow-left me-2"></i>Previous project</small>
              <b>{{ $previousProject->title }}</b>
            </a>
          @else
            <a href="{{ route('projects.index') }}" class="pn-item">
              <small><i class="fa-solid fa-arrow-left me-2"></i>Portfolio</small>
              <b>All Projects</b>
            </a>
          @endif
          <a href="{{ route('projects.index') }}" class="pn-all" aria-label="All projects" title="All projects"><i class="fa-solid fa-grip"></i></a>
          @if ($nextProject)
            <a href="{{ route('projects.show', $nextProject->slug) }}" class="pn-item text-end">
              <small>Next project<i class="fa-solid fa-arrow-right ms-2"></i></small>
              <b>{{ $nextProject->title }}</b>
            </a>
          @else
            <a href="{{ route('home') }}#contact" class="pn-item text-end">
              <small>Start yours<i class="fa-solid fa-arrow-right ms-2"></i></small>
              <b>Hire Me</b>
            </a>
          @endif
        </div>
      </div>
    </section>

    @if ($relatedProjects->isNotEmpty())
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
            @foreach ($relatedProjects as $index => $rel)
              <div class="col-md-6 col-lg-4 reveal d{{ $index % 3 }}">
                <div class="card-c card-lift project-card">
                  <a href="{{ route('projects.show', $rel->slug) }}" class="thumb {{ $rel->thumb_tint ?: 't-rose' }}">
                    <img src="{{ asset($rel->thumbnail ?: 'assets/frontend/img/projects/fashion-store.svg') }}" alt="{{ $rel->title }}" loading="lazy">
                  </a>
                  <div class="project-body">
                    <div class="project-top"><span class="project-cat">// {{ strtolower($rel->category?->name ?? 'project') }}</span><span class="project-year">{{ $rel->year }}</span></div>
                    <h5><a href="{{ route('projects.show', $rel->slug) }}">{{ $rel->title }}</a></h5>
                    <p>{{ $rel->summary }}</p>
                    <a href="{{ route('projects.show', $rel->slug) }}" class="link-arrow">View details <i class="fa-solid fa-arrow-right"></i></a>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </section>
    @endif
@endsection
