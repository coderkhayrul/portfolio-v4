    <!-- =====================================================
         04 EXPERIENCE
    ====================================================== -->
    <section id="experience" style="background: var(--bg-2); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
      <div class="container">
        <div class="row g-5">
          <div class="col-lg-4">
            <div class="sec-label reveal">04 &mdash; Trajectory</div>
            <h2 class="sec-title reveal d1">{{ $page?->content_json['experience_heading'] ?? 'Work experience' }}</h2>
            <p class="sec-sub mt-3 reveal d2">{{ $page?->content_json['experience_sub'] ?? 'From junior developer to team lead — a journey of building, learning and leading.' }}</p>
            @if (!empty($settings['cv_path']))
              <a href="{{ route('resume.download') }}" class="btn btn-ghost mt-3 reveal d3"><i class="fa-solid fa-download me-2"></i>Download CV</a>
            @else
              <a href="#contact" class="btn btn-ghost mt-3 reveal d3"><i class="fa-solid fa-download me-2"></i>Request CV</a>
            @endif
          </div>
          <div class="col-lg-8">
            <div class="timeline">
              @foreach ($experiences as $exp)
                <div class="tl-item {{ $exp->is_current ? 'current' : '' }} reveal">
                  <div class="card-c tl-card">
                    @if ($exp->is_current)
                      <div class="d-flex justify-content-between flex-wrap gap-2 align-items-center">
                        <span class="tl-date">{{ $exp->period }}</span>
                        <span class="badge-now">CURRENT</span>
                      </div>
                    @else
                      <span class="tl-date">{{ $exp->period }}</span>
                    @endif
                    <h3 class="h5">{{ $exp->role }}</h3>
                    <div class="tl-company">
                      <i class="fa-regular fa-building me-1"></i> {{ $exp->company }}
                      @if ($exp->location)
                        <span class="text-muted-c"> &middot; {{ $exp->location }}</span>
                      @endif
                    </div>
                    @if ($exp->description)
                      <p>{{ $exp->description }}</p>
                    @endif
                    @if (!empty($exp->tags_json))
                      <div class="d-flex flex-wrap gap-2">
                        @foreach ($exp->tags_json as $tag)
                          <span class="chip">{{ $tag }}</span>
                        @endforeach
                      </div>
                    @endif
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </section>
