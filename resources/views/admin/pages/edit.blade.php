@extends('layouts.admin')

@section('title', 'Edit Page: '.$page->title.' — Admin · khayrul.dev')
@section('page_title', 'Edit Page')

@section('content')
      @php
        $c = is_array($page->content_json) ? $page->content_json : [];
        $vis = is_array($c['sections_visible'] ?? null) ? $c['sections_visible'] : [];
        $isHome = $page->slug === 'home';
        $roles = is_array($c['hero_roles'] ?? null) ? $c['hero_roles'] : ['Team Lead', 'Laravel Engineer', 'Software Architect', 'E-Commerce Expert', 'Full-Stack Developer'];
        $previewUrl = $isHome ? route('home') : url('/'.$page->slug);
      @endphp

      <div class="page-head">
        <div>
          <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span><a href="{{ route('admin.pages.index') }}">Pages</a><span>/</span>{{ $page->title }}</div>
          <h1>Edit page: {{ $page->title }}</h1>
          <p>Turn sections on or off, edit copy, and customize search engine appearance.</p>
        </div>
        <div class="head-actions">
          <a href="{{ route('admin.pages.index') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-left me-2"></i>Back</a>
          <a href="{{ $previewUrl }}" target="_blank" rel="noopener" class="btn btn-ghost"><i class="fa-regular fa-eye me-2"></i>View page</a>
          <button type="submit" form="contentForm" class="btn btn-accent"><i class="fa-solid fa-floppy-disk me-2"></i>Save changes</button>
        </div>
      </div>

      <form
        id="contentForm"
        class="svc-form js-api-form"
        data-action="{{ route('api.v1.admin.pages.update', $page) }}"
        data-method="PUT"
        data-redirect="{{ route('admin.pages.index') }}"
        novalidate
      >
        <div class="row g-4">
          <div class="col-xl-8">
            <div class="a-card st-card">
              <div class="row g-3">
                <div class="col-md-8">
                  <label class="form-label">Page Title <span class="req">*</span></label>
                  <input class="form-control js-seo-title-fallback" name="title" value="{{ $page->title }}" required>
                  <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-4">
                  <label class="form-label">Template</label>
                  <select class="form-select" name="template">
                    <option value="landing" {{ ($page->template ?? 'landing') === 'landing' ? 'selected' : '' }}>Landing</option>
                    <option value="text" {{ ($page->template ?? '') === 'text' ? 'selected' : '' }}>Text Page</option>
                  </select>
                </div>
              </div>
            </div>

            @if ($isHome)
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <span class="mono small text-muted-c"><b class="text-accent" id="secOn">0</b> of 10 sections visible</span>
                <div class="d-flex gap-2">
                  <button type="button" class="btn btn-ghost btn-sm js-expand-all">Expand all</button>
                  <button type="button" class="btn btn-ghost btn-sm js-collapse-all">Collapse all</button>
                </div>
              </div>

              <div class="sec-list-b" id="secList">
                <!-- 1 Hero -->
                <div class="sec-card open" data-sec="hero">
                  <div class="sec-head">
                    <span class="sec-ico"><i class="fa-solid fa-star"></i></span>
                    <button type="button" class="sec-toggle-btn"><b>Hero</b><small>Status badge, typing roles, intro and CTAs</small></button>
                    <span class="form-switch-c sm" title="Show on page"><input type="hidden" name="content_json[sections_visible][hero]" value="0"><input type="checkbox" class="js-sec-show" name="content_json[sections_visible][hero]" value="1" {{ ($vis['hero'] ?? '1') ? 'checked' : '' }}><span></span></span>
                    <button type="button" class="act-btn sec-chev" aria-label="Expand"><i class="fa-solid fa-chevron-down"></i></button>
                  </div>
                  <div class="sec-body">
                    <div class="row g-3">
                      <div class="col-12"><label class="form-label">Status badge</label><input class="form-control" name="content_json[hero_badge]" value="{{ $c['hero_badge'] ?? ($settings['availability_text'] ?? 'Available for projects · Remote · Dhaka, GMT+6') }}"></div>
                      <div class="col-md-6"><label class="form-label">Eyebrow / Terminal handle</label><input class="form-control mono" name="content_json[hero_handle]" value="{{ $c['hero_handle'] ?? 'khayrul@dev:~$ whoami' }}"></div>
                      <div class="col-md-6"><label class="form-label">Primary / Secondary CTAs</label><div class="d-flex gap-2"><input class="form-control" name="content_json[hero_btn1]" value="{{ $c['hero_btn1'] ?? 'View Projects' }}"><input class="form-control" name="content_json[hero_btn2]" value="{{ $c['hero_btn2'] ?? 'Get In Touch' }}"></div></div>
                      <div class="col-12">
                        <label class="form-label">Typing roles <small class="text-muted-c fw-normal">press Enter after each</small></label>
                        <div class="tag-input" data-name="content_json[hero_roles]">
                          @foreach ($roles as $r)
                            <span class="tag-chip">{{ $r }}<input type="hidden" name="content_json[hero_roles][]" value="{{ $r }}"><button type="button" aria-label="Remove">&times;</button></span>
                          @endforeach
                          <input type="text" placeholder="Add a role…">
                        </div>
                      </div>
                      <div class="col-12"><label class="form-label">Intro text</label><textarea class="form-control" name="content_json[hero_text]" rows="3">{{ $c['hero_text'] ?? ($settings['bio'] ?? '') }}</textarea></div>
                    </div>
                  </div>
                </div>

                <!-- 2 About -->
                <div class="sec-card" data-sec="about">
                  <div class="sec-head">
                    <span class="sec-ico"><i class="fa-solid fa-user"></i></span>
                    <button type="button" class="sec-toggle-btn"><b>About</b><small>Heading, intro copy and 4 metrics</small></button>
                    <span class="form-switch-c sm"><input type="hidden" name="content_json[sections_visible][about]" value="0"><input type="checkbox" class="js-sec-show" name="content_json[sections_visible][about]" value="1" {{ ($vis['about'] ?? '1') ? 'checked' : '' }}><span></span></span>
                    <button type="button" class="act-btn sec-chev" aria-label="Expand"><i class="fa-solid fa-chevron-down"></i></button>
                  </div>
                  <div class="sec-body">
                    <div class="row g-3">
                      <div class="col-12"><label class="form-label">Heading</label><input class="form-control" name="content_json[about_title]" value="{{ $c['about_title'] ?? 'Engineering software that businesses rely on.' }}"></div>
                      <div class="col-12"><label class="form-label">Text</label><textarea class="form-control" name="content_json[about_text]" rows="3">{{ $c['about_text'] ?? '' }}</textarea></div>
                    </div>
                  </div>
                </div>

                @foreach ([
                  'services' => ['label' => 'Services', 'desc' => 'What I can do for you', 'icon' => 'fa-solid fa-layer-group', 'field' => 'services_title', 'default' => 'What I can do for you'],
                  'skills' => ['label' => 'Skills / Toolkit', 'desc' => 'Terminal-style skill groups', 'icon' => 'fa-solid fa-code', 'field' => 'skills_title', 'default' => 'Skills & technologies'],
                  'experience' => ['label' => 'Experience', 'desc' => 'Work trajectory timeline', 'icon' => 'fa-solid fa-briefcase', 'field' => 'exp_title', 'default' => 'Work experience'],
                  'projects' => ['label' => 'Projects', 'desc' => 'Flagship + selected work', 'icon' => 'fa-solid fa-folder-open', 'field' => 'projects_title', 'default' => 'Selected work'],
                  'github' => ['label' => 'GitHub repositories', 'desc' => 'Open-source showcase', 'icon' => 'fa-brands fa-github', 'field' => 'gh_title', 'default' => 'Selected GitHub repositories'],
                  'products' => ['label' => 'Digital products', 'desc' => 'Shop preview cards', 'icon' => 'fa-solid fa-bag-shopping', 'field' => 'products_title', 'default' => 'Ready-made tools for developers & businesses'],
                  'blog' => ['label' => 'Latest blog posts', 'desc' => 'Newest articles', 'icon' => 'fa-solid fa-pen-nib', 'field' => 'blog_title', 'default' => 'Latest from the blog'],
                ] as $secKey => $secMeta)
                  <div class="sec-card" data-sec="{{ $secKey }}">
                    <div class="sec-head">
                      <span class="sec-ico"><i class="{{ $secMeta['icon'] }}"></i></span>
                      <button type="button" class="sec-toggle-btn"><b>{{ $secMeta['label'] }}</b><small>{{ $secMeta['desc'] }}</small></button>
                      <span class="form-switch-c sm"><input type="hidden" name="content_json[sections_visible][{{ $secKey }}]" value="0"><input type="checkbox" class="js-sec-show" name="content_json[sections_visible][{{ $secKey }}]" value="1" {{ ($vis[$secKey] ?? '1') ? 'checked' : '' }}><span></span></span>
                      <button type="button" class="act-btn sec-chev" aria-label="Expand"><i class="fa-solid fa-chevron-down"></i></button>
                    </div>
                    <div class="sec-body">
                      <label class="form-label">Heading</label>
                      <input class="form-control" name="content_json[{{ $secMeta['field'] }}]" value="{{ $c[$secMeta['field']] ?? $secMeta['default'] }}">
                    </div>
                  </div>
                @endforeach

                <!-- 10 Contact -->
                <div class="sec-card" data-sec="contact">
                  <div class="sec-head">
                    <span class="sec-ico"><i class="fa-solid fa-envelope"></i></span>
                    <button type="button" class="sec-toggle-btn"><b>Contact</b><small>Form &amp; CTA band heading</small></button>
                    <span class="form-switch-c sm"><input type="hidden" name="content_json[sections_visible][contact]" value="0"><input type="checkbox" class="js-sec-show" name="content_json[sections_visible][contact]" value="1" {{ ($vis['contact'] ?? '1') ? 'checked' : '' }}><span></span></span>
                    <button type="button" class="act-btn sec-chev" aria-label="Expand"><i class="fa-solid fa-chevron-down"></i></button>
                  </div>
                  <div class="sec-body">
                    <div class="row g-3">
                      <div class="col-12"><label class="form-label">Contact heading</label><input class="form-control" name="content_json[contact_title]" value="{{ $c['contact_title'] ?? "Let's build something great together." }}"></div>
                      <div class="col-12"><label class="form-label">CTA band heading</label><input class="form-control" name="content_json[cta_heading]" value="{{ $c['cta_heading'] ?? 'Need a Laravel team lead for your next product?' }}"></div>
                    </div>
                  </div>
                </div>
              </div>
            @else
              <div class="a-card st-card">
                <div class="st-card-head"><h5>Page Content</h5><small>Headline, intro and custom copy for {{ $page->title }}.</small></div>
                <div class="mb-3"><label class="form-label">Hero Headline</label><input class="form-control" name="content_json[headline]" value="{{ $c['headline'] ?? $page->title }}"></div>
                <div class="mb-3"><label class="form-label">Subheading / Intro</label><textarea class="form-control js-seo-desc-fallback" name="content_json[intro]" rows="3">{{ $c['intro'] ?? $page->meta_description }}</textarea></div>
                <div class="mb-0"><label class="form-label">Main Body</label><textarea class="form-control" name="content_json[body]" rows="8">{{ $c['body'] ?? '' }}</textarea></div>
              </div>
            @endif
          </div>

          <div class="col-xl-4">
            <div class="side-sticky">
              @if ($isHome)
                <div class="a-card st-card">
                  <div class="st-card-head"><h5>Page outline</h5><small>Visible sections on Home.</small></div>
                  <ol class="outline" id="outline"></ol>
                </div>
              @endif

              <div class="a-card st-card">
                <div class="st-card-head"><h5>Visibility &amp; Status</h5><small>Publishing controls.</small></div>
                <label class="switch-row mb-2">
                  <span><b>Published</b><small>Accessible on website</small></span>
                  <span class="form-switch-c"><input type="hidden" name="is_published" value="0"><input type="checkbox" name="is_published" value="1" {{ $page->is_published ? 'checked' : '' }}><span></span></span>
                </label>
                <label class="switch-row mb-3">
                  <span><b>Allow indexing</b><small>Show page in search engines</small></span>
                  <span class="form-switch-c"><input type="hidden" name="allow_indexing" value="0"><input type="checkbox" name="allow_indexing" value="1" {{ ($page->allow_indexing ?? true) ? 'checked' : '' }}><span></span></span>
                </label>
                <button type="submit" class="btn btn-accent w-100"><i class="fa-solid fa-floppy-disk me-2"></i>Save changes</button>
              </div>

              <div class="a-card st-card">
                <div class="st-card-head"><h5>SEO</h5><small>How this page appears in Google.</small></div>
                <div class="mb-3"><label class="form-label">Meta title <span class="char-count" data-for="metaT" data-max="60"></span></label><input class="form-control js-seo-t" name="meta_title" id="metaT" maxlength="180" value="{{ $page->meta_title ?? '' }}" placeholder="Defaults to page title"></div>
                <div class="mb-3"><label class="form-label">Meta description <span class="char-count" data-for="metaD" data-max="160"></span></label><textarea class="form-control js-seo-d" name="meta_description" id="metaD" rows="2" maxlength="500">{{ $page->meta_description ?? '' }}</textarea></div>
                <div class="mb-3"><label class="form-label">Focus keyword</label><input class="form-control" name="focus_keyword" value="{{ $page->focus_keyword ?? '' }}"></div>
                <div class="mb-3"><label class="form-label">Canonical URL</label><input type="url" class="form-control mono" name="canonical_url" value="{{ $page->canonical_url ?? '' }}" placeholder="https://khayrul.dev/…"></div>
                <div class="serp"><small class="js-serp-url" data-base="khayrul.dev">khayrul.dev &rsaquo; {{ $page->slug }}</small><b class="js-serp-t">{{ $page->meta_title ?: $page->title }}</b><p class="js-serp-d">{{ $page->meta_description ?: 'Meta description preview…' }}</p></div>
              </div>
            </div>
          </div>
        </div>
      </form>
@endsection
