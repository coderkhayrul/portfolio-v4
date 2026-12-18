    <!-- =====================================================
         05 PROJECTS
    ====================================================== -->
    <section id="projects">
      <div class="container">
        <div class="row align-items-end mb-4 g-3">
          <div class="col-lg-6">
            <div class="sec-label reveal">05 &mdash; Projects</div>
            <h2 class="sec-title reveal d1">{{ $page?->content_json['projects_heading'] ?? 'Selected work' }}</h2>
            <p class="sec-sub mt-3 reveal d2">{{ $page?->content_json['projects_sub'] ?? "A few things I've designed, built and shipped." }}</p>
          </div>
          <div class="col-lg-6 reveal d2">
            <div class="filter-bar justify-content-lg-end" id="homeProjectFilters">
              <button class="filter-btn active" type="button" data-filter="all">All</button>
              @foreach ($projectCategories->where('slug', '!=', 'open-source') as $category)
                <button class="filter-btn" type="button" data-filter="{{ $category->slug }}">{{ $category->name }}</button>
              @endforeach
            </div>
          </div>
        </div>

        @if ($flagshipProject)
          <!-- Flagship -->
          <div class="card-c flagship mb-4 reveal">
            <div class="row g-0">
              <div class="col-lg-6">
                <div class="flagship-body">
                  <span class="chip star mb-3"><i class="fa-solid fa-star"></i> Flagship Project</span>
                  <h3 class="fw-bold mb-2" style="letter-spacing:-.02em">{{ $flagshipProject->title }}</h3>
                  <p class="text-muted-c">{{ $flagshipProject->summary }}</p>
                  @if (!empty($flagshipProject->highlights_json))
                    <ul class="my-4">
                      @foreach ($flagshipProject->highlights_json as $highlight)
                        <li><i class="fa-solid fa-check"></i>{{ $highlight }}</li>
                      @endforeach
                    </ul>
                  @endif
                  @if (!empty($flagshipProject->tech_stack_json))
                    <div class="d-flex flex-wrap gap-2 mb-4">
                      @foreach ($flagshipProject->tech_stack_json as $tech)
                        <span class="chip">{{ $tech }}</span>
                      @endforeach
                    </div>
                  @endif
                  <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('projects.show', $flagshipProject->slug) }}" class="btn btn-accent">Case Study <i class="fa-solid fa-arrow-right ms-1"></i></a>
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
        @endif

        <div class="row g-4" id="projectGrid" data-endpoint="{{ route('api.v1.projects.index') }}">
          @foreach ($projects as $index => $project)
            <div class="col-md-6 col-lg-4 project-item reveal d{{ $index % 3 }}" data-cat="{{ $project->category?->slug ?? 'all' }}">
              <div class="card-c card-lift project-card">
                <div class="thumb {{ $project->thumb_tint ?: 't-sky' }}">
                  <img src="{{ asset($project->thumbnail ?: 'assets/frontend/img/projects/inventory-pos.svg') }}" alt="{{ $project->title }}" loading="lazy">
                </div>
                <div class="project-body">
                  <span class="project-cat">// {{ strtolower($project->category?->name ?? 'project') }}</span>
                  <h4 class="h5">{{ $project->title }}</h4>
                  <p>{{ $project->summary }}</p>
                  @if (!empty($project->tech_stack_json))
                    <div class="d-flex flex-wrap gap-2 mb-3">
                      @foreach (array_slice($project->tech_stack_json, 0, 3) as $tech)
                        <span class="chip">{{ $tech }}</span>
                      @endforeach
                    </div>
                  @endif
                  <a href="{{ route('projects.show', $project->slug) }}" class="link-arrow" aria-label="View details about {{ $project->title }}">View details <span class="visually-hidden">about {{ $project->title }}</span><i class="fa-solid fa-arrow-right"></i></a>
                </div>
              </div>
            </div>
          @endforeach
        </div>

        <div class="text-center mt-5 reveal">
          <a href="{{ route('projects.index') }}" class="btn btn-ghost">View all projects <i class="fa-solid fa-arrow-right ms-2"></i></a>
        </div>
      </div>
    </section>
