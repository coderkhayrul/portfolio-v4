@php
  $ghUser = $settings['github_username'] ?? 'coderkhayrul';
  $ghUrl = $settings['github_url'] ?? ('https://github.com/' . $ghUser);
@endphp
    <!-- =====================================================
         06 OPEN SOURCE / GITHUB
    ====================================================== -->
    <section id="github" style="background: var(--bg-2); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
      <div class="container">
        <div class="row align-items-end mb-5 g-3">
          <div class="col-lg-7">
            <div class="sec-label reveal">06 &mdash; Open Source</div>
            <h2 class="sec-title reveal d1">Selected GitHub repositories</h2>
            <p class="sec-sub mt-3 reveal d2">Code I share with the community &mdash; packages, starters and experiments.</p>
          </div>
          <div class="col-lg-5 text-lg-end reveal d2">
            <a href="{{ $ghUrl }}" target="_blank" rel="noopener" class="btn btn-ghost" id="ghProfileBtn"><i class="fa-brands fa-github me-2"></i>Follow on GitHub</a>
          </div>
        </div>
        <div class="row g-4 swipe-row" id="repoGrid" data-username="{{ $ghUser }}" data-endpoint="{{ route('api.v1.repositories.index') }}">
          @foreach ($repositories as $repo)
            <div class="col-md-6 col-lg-4 reveal in">
              <a href="{{ $repo->repo_url ?: $ghUrl }}" target="_blank" rel="noopener" class="card-c card-lift repo d-flex">
                <div class="repo-head"><i class="fa-regular fa-folder"></i>{{ $repo->name }}</div>
                <p>{{ $repo->description ?? 'No description' }}</p>
                <div class="repo-meta">
                  <span><span class="lang-dot" style="background:{{ $repo->language_color ?: '#777bb4' }}"></span>{{ $repo->language ?: '—' }}</span>
                  <span><i class="fa-regular fa-star me-1"></i>{{ $repo->stars }}</span>
                  <span><i class="fa-solid fa-code-fork me-1"></i>{{ $repo->forks }}</span>
                </div>
              </a>
            </div>
          @endforeach
        </div>
      </div>
    </section>
