@extends('layouts.admin')

@section('title', 'SEO — Admin · khayrul.dev')
@section('page_title', 'SEO')

@section('content')
@php
  $seoEntries = collect();
  foreach ($pages as $p) {
    $tLen = strlen((string) ($p->meta_title ?? ''));
    $dLen = strlen((string) ($p->meta_description ?? ''));
    $score = ($tLen >= 20 && $tLen <= 65 && $dLen >= 70 && $dLen <= 165) ? 100 : (($tLen > 0 && $dLen > 0) ? 72 : ($tLen > 0 ? 45 : 0));
    $tier = $score >= 80 ? 'ok' : ($score >= 55 ? 'warn' : 'bad');
    $seoEntries->push([
      'group' => 'pages',
      'icon' => 'fa-solid fa-file-lines',
      'name' => $p->title,
      'slug' => $p->slug,
      'url' => $p->slug === 'home' ? '/' : '/'.$p->slug,
      'title' => $p->meta_title ?? '',
      'desc' => $p->meta_description ?? '',
      'kw' => $p->focus_keyword ?? '',
      'canonical' => $p->canonical_url ?? '',
      'index' => $p->allow_indexing ?? true,
      'score' => $score,
      'tier' => $tier,
    ]);
  }
  foreach ($projects as $pr) {
    $tLen = strlen((string) ($pr->meta_title ?? ''));
    $dLen = strlen((string) ($pr->meta_description ?? ''));
    $score = ($tLen >= 20 && $tLen <= 65 && $dLen >= 70 && $dLen <= 165) ? 100 : (($tLen > 0 || $dLen > 0) ? 68 : 25);
    $tier = $score >= 80 ? 'ok' : ($score >= 55 ? 'warn' : 'bad');
    $seoEntries->push([
      'group' => 'projects',
      'icon' => 'fa-solid fa-folder-open',
      'name' => $pr->title,
      'slug' => $pr->slug,
      'url' => '/projects/'.$pr->slug,
      'title' => $pr->meta_title ?? '',
      'desc' => $pr->meta_description ?? '',
      'kw' => $pr->focus_keyword ?? '',
      'canonical' => $pr->canonical_url ?? '',
      'index' => $pr->allow_indexing ?? true,
      'score' => $score,
      'tier' => $tier,
    ]);
  }
  foreach ($posts as $po) {
    $tLen = strlen((string) ($po->meta_title ?? ''));
    $dLen = strlen((string) ($po->meta_description ?? ''));
    $score = ($tLen >= 20 && $tLen <= 65 && $dLen >= 70 && $dLen <= 165) ? 100 : (($tLen > 0 || $dLen > 0) ? 68 : 25);
    $tier = $score >= 80 ? 'ok' : ($score >= 55 ? 'warn' : 'bad');
    $seoEntries->push([
      'group' => 'posts',
      'icon' => 'fa-solid fa-pen-nib',
      'name' => $po->title,
      'slug' => $po->slug,
      'url' => '/blog/'.$po->slug,
      'title' => $po->meta_title ?? '',
      'desc' => $po->meta_description ?? '',
      'kw' => $po->focus_keyword ?? '',
      'canonical' => $po->canonical_url ?? '',
      'index' => $po->allow_indexing ?? true,
      'score' => $score,
      'tier' => $tier,
    ]);
  }

  $avgScore = $seoEntries->isNotEmpty() ? (int) round((float) $seoEntries->avg('score')) : 85;
  $errCount = $seoEntries->where('tier', 'bad')->count();
  $warnCount = $seoEntries->where('tier', 'warn')->count() + (($mediaStats['missing_alt'] ?? 0) > 0 ? 1 : 0);
  $okCount = $seoEntries->where('tier', 'ok')->count();
  $ogImg = $settings['seo_og_image'] ?? 'assets/frontend/img/projects/multi-vendor-marketplace.svg';
  $robotsDefault = "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /login\n\nSitemap: ".url('/sitemap.xml');
@endphp

  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>SEO</div>
      <h1>SEO Manager</h1>
      <p>Control how your site appears in Google search results and social previews.</p>
    </div>
    <div class="head-actions">
      <button type="button" class="btn btn-accent js-run-audit"><i class="fa-solid fa-rotate me-2"></i>Run SEO audit</button>
    </div>
  </div>

  <!-- Score Overview -->
  <div class="row g-3 g-lg-4 mb-4">
    <div class="col-lg-4">
      <div class="a-card h-100 score-card">
        <div class="score-ring" style="--p:{{ $avgScore }}" id="scoreRing">
          <svg viewBox="0 0 120 120" aria-hidden="true"><circle cx="60" cy="60" r="52" class="track"/><circle cx="60" cy="60" r="52" class="bar" pathLength="100"/></svg>
          <div><b id="scoreVal">{{ $avgScore }}</b><small>/ 100</small></div>
        </div>
        <h5 class="mt-3 mb-1">Overall SEO score</h5>
        <p class="text-muted-c small mb-3">Computed across {{ $seoEntries->count() }} URLs</p>
        <div class="score-legend">
          <span class="bad"><b>{{ $errCount }}</b>Errors</span>
          <span class="warn"><b>{{ $warnCount }}</b>Warnings</span>
          <span class="ok"><b>{{ $okCount }}</b>Passed</span>
        </div>
      </div>
    </div>

    <div class="col-lg-8">
      <div class="a-card h-100">
        <div class="card-head"><div><h5>Audit results</h5><small>Resolve errors and missing metadata for stronger rankings.</small></div></div>
        <ul class="issue-list">
          @if ($errCount > 0)
            <li class="issue bad"><i class="fa-solid fa-circle-xmark"></i><div><b>{{ $errCount }} page(s) need meta title &amp; description</b><small>Click "Edit SEO" on any Poor row below</small></div></li>
          @endif
          @if (($mediaStats['missing_alt'] ?? 0) > 0)
            <li class="issue warn"><i class="fa-solid fa-triangle-exclamation"></i><div><b>{{ $mediaStats['missing_alt'] }} image(s) missing alt text</b><small>Media Library</small></div><a href="{{ route('admin.media.index') }}" class="link-s">Fix</a></li>
          @endif
          <li class="issue ok"><i class="fa-solid fa-circle-check"></i><div><b>Per-page canonical &amp; indexing controls active</b><small>{{ $okCount }} URLs pass metadata length checks</small></div></li>
          <li class="issue ok"><i class="fa-solid fa-circle-check"></i><div><b>{{ $redirects->where('is_active', true)->count() }} active URL redirect(s)</b><small>Preserves link equity for moved paths</small></div></li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Tabs -->
  <ul class="nav pill-tabs js-hash-tabs mb-3" role="tablist">
    <li class="nav-item" role="presentation"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-pages" data-hash="pages" type="button" role="tab"><i class="fa-solid fa-file-lines me-2"></i>Pages &amp; URLs <span class="cnt">{{ $seoEntries->count() }}</span></button></li>
    <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-global" data-hash="global" type="button" role="tab"><i class="fa-solid fa-globe me-2"></i>Global &amp; Schema</button></li>
    <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-redirects" data-hash="redirects" type="button" role="tab"><i class="fa-solid fa-arrow-right-arrow-left me-2"></i>Redirects <span class="cnt">{{ $redirects->count() }}</span></button></li>
    <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-sitemap" data-hash="sitemap" type="button" role="tab"><i class="fa-solid fa-sitemap me-2"></i>Sitemap &amp; Robots</button></li>
  </ul>

  <div class="tab-content">
    <!-- ============ PAGES TABLE ============ -->
    <div class="tab-pane fade show active" id="tab-pages" role="tabpanel">
      <div class="a-card p-0 overflow-hidden">
        <div class="list-toolbar">
          <div class="search-sm"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="seoSearch" placeholder="Search URLs &amp; titles…" aria-label="Search pages"></div>
          <div class="seg" id="seoFilter">
            <button type="button" class="active" data-f="all">All</button>
            <button type="button" data-f="ok">Good</button>
            <button type="button" data-f="warn">Needs work</button>
            <button type="button" data-f="bad">Poor</button>
          </div>
        </div>
        <div class="table-responsive-md">
          <table class="table a-table stack-table mb-0" id="seoTable">
            <thead><tr><th>URL</th><th>Meta title</th><th>Score</th><th>Indexing</th><th class="text-end">Action</th></tr></thead>
            <tbody>
              @foreach ($seoEntries as $entry)
                <tr data-seo='@json($entry)' data-score="{{ $entry['tier'] }}">
                  <td data-label="URL">
                    <div class="svc-cell">
                      <span class="svc-ico"><i class="{{ $entry['icon'] }}"></i></span>
                      <div><b class="svc-name">{{ Str::limit($entry['name'], 42) }}</b><small class="mono">{{ $entry['url'] }}</small></div>
                    </div>
                  </td>
                  <td data-label="Meta title" class="seo-t">
                    @if ($entry['title'] !== '')
                      {{ Str::limit($entry['title'], 68) }}
                    @else
                      <span class="text-danger-c">Missing</span>
                    @endif
                  </td>
                  <td data-label="Score">
                    <span class="score-pill {{ $entry['tier'] }}">
                      <b>{{ $entry['score'] }}</b>{{ $entry['tier'] === 'ok' ? 'Good' : ($entry['tier'] === 'warn' ? 'Needs work' : 'Poor') }}
                    </span>
                  </td>
                  <td data-label="Indexing">
                    <span class="badge-s {{ $entry['index'] ? 'ok' : 'muted' }}">{{ $entry['index'] ? 'Index' : 'No-index' }}</span>
                  </td>
                  <td class="text-end col-actions">
                    <button type="button" class="btn btn-ghost btn-sm js-seo-edit"><i class="fa-regular fa-pen-to-square me-1"></i>Edit SEO</button>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <div class="empty-row" id="seoEmpty" style="display:none;"><i class="fa-regular fa-file"></i>No URLs match your filter.</div>
      </div>
    </div>

    <!-- ============ GLOBAL & SCHEMA ============ -->
    <div class="tab-pane fade" id="tab-global" role="tabpanel">
      <form id="globalSeoForm" class="js-api-form" data-action="{{ route('api.v1.admin.seo.update') }}" data-method="PUT" novalidate>
        <div class="row g-4">
          <div class="col-xl-7">
            <div class="a-card st-card">
              <div class="st-card-head"><h5>Title format &amp; defaults</h5><small>Fallback meta tags and title template.</small></div>
              <div class="row g-3">
                <div class="col-md-8"><label class="form-label" for="titleTpl">Title template</label><input class="form-control mono" name="seo_title_template" id="titleTpl" value="{{ $settings['seo_title_template'] ?? '%page% — %site%' }}"></div>
                <div class="col-md-4"><label class="form-label" for="siteName">Site name</label><input class="form-control" name="seo_site_name" id="siteName" value="{{ $settings['seo_site_name'] ?? 'khayrul.dev' }}"></div>
                <div class="col-12"><div class="form-help">Example: <b class="mono" id="titleExample">About — khayrul.dev</b> &middot; tokens <span class="mono">%page%</span> and <span class="mono">%site%</span></div></div>
                <div class="col-12"><label class="form-label" for="seoDefTitle">Default meta title</label><input class="form-control" id="seoDefTitle" name="seo_default_title" value="{{ $settings['seo_default_title'] ?? '' }}"></div>
                <div class="col-12"><label class="form-label" for="seoDefDesc">Default meta description</label><textarea class="form-control" id="seoDefDesc" name="seo_default_description" rows="2">{{ $settings['seo_default_description'] ?? '' }}</textarea></div>
              </div>
            </div>

            <div class="a-card st-card">
              <div class="st-card-head"><h5>Social sharing</h5><small>OpenGraph &amp; X (Twitter) card defaults.</small></div>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label" for="twCard">X (Twitter) card</label>
                  <select class="form-select" id="twCard" name="seo_twitter_card">
                    <option value="summary_large_image" {{ ($settings['seo_twitter_card'] ?? 'summary_large_image') === 'summary_large_image' ? 'selected' : '' }}>Large image</option>
                    <option value="summary" {{ ($settings['seo_twitter_card'] ?? '') === 'summary' ? 'selected' : '' }}>Summary</option>
                  </select>
                </div>
                <div class="col-md-6"><label class="form-label" for="twUser">X username</label><div class="input-group-c"><span><i class="fa-solid fa-at"></i></span><input class="form-control" id="twUser" name="seo_twitter_user" value="{{ $settings['seo_twitter_user'] ?? 'coderkhayrul' }}"></div></div>
                <div class="col-12"><label class="form-label" for="seoOgPath">Default OG image path</label><input class="form-control mono" id="seoOgPath" name="seo_og_image" value="{{ $ogImg }}"></div>
              </div>
            </div>

            <div class="a-card st-card">
              <div class="st-card-head d-flex justify-content-between align-items-start gap-2 flex-wrap">
                <div><h5>Verification &amp; analytics</h5><small>Google Search Console, GA4 &amp; sitemap connection.</small></div>
                @if (!empty($settings['seo_google_verify']))
                  <span class="badge-s ok"><i class="fa-solid fa-circle-check me-1"></i>GSC Configured</span>
                @else
                  <span class="badge-s warn"><i class="fa-solid fa-circle-exclamation me-1"></i>GSC Pending</span>
                @endif
              </div>
              <div class="row g-3">
                <div class="col-12">
                  <label class="form-label">XML Sitemap URL</label>
                  <div class="copy-field">
                    <span class="mono">{{ url('/sitemap.xml') }}</span>
                    <button type="button" class="act-btn js-copy" data-copy-text="{{ url('/sitemap.xml') }}" title="Copy sitemap URL"><i class="fa-regular fa-copy"></i></button>
                  </div>
                </div>
                <div class="col-md-6"><label class="form-label" for="gVerify">Google Search Console</label><input class="form-control mono" id="gVerify" name="seo_google_verify" value="{{ $settings['seo_google_verify'] ?? '' }}" placeholder="verification code"></div>
                <div class="col-md-6"><label class="form-label" for="bVerify">Bing Webmaster</label><input class="form-control mono" id="bVerify" name="seo_bing_verify" value="{{ $settings['seo_bing_verify'] ?? '' }}" placeholder="verification code"></div>
                <div class="col-md-6"><label class="form-label" for="ga4Id">Google Analytics 4 (Measurement ID)</label><input class="form-control mono" id="ga4Id" name="seo_ga4" value="{{ $settings['seo_ga4'] ?? '' }}" placeholder="G-XXXXXXXXXX"></div>
                <div class="col-md-6"><label class="form-label" for="fbPix">Facebook Pixel</label><input class="form-control mono" id="fbPix" name="seo_fb_pixel" value="{{ $settings['seo_fb_pixel'] ?? '' }}" placeholder="Pixel ID"></div>
                <div class="col-12">
                  <label class="switch-row">
                    <span><b>Enable Google Analytics 4 tracking</b><small>Loads gtag.js only for public visitors (never logged-in admins).</small></span>
                    <span class="form-switch-c">
                      <input type="hidden" name="seo_ga4_enabled" value="0">
                      <input type="checkbox" class="js-bool-input" name="seo_ga4_enabled" value="1" {{ ($settings['seo_ga4_enabled'] ?? '0') === '1' ? 'checked' : '' }}><span></span>
                    </span>
                  </label>
                </div>
              </div>
            </div>

            <div class="a-card st-card">
              <div class="st-card-head"><h5>Local Business &amp; Google Business Profile</h5><small>NAP details used in ProfessionalService JSON-LD schema.</small></div>
              <div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="bizName">Business name</label><input class="form-control" id="bizName" name="business_name" value="{{ $settings['business_name'] ?? 'Khayrul Islam Shanto' }}"></div>
                <div class="col-md-6"><label class="form-label" for="bizType">Schema type / category</label><input class="form-control mono" id="bizType" name="business_type" value="{{ $settings['business_type'] ?? 'ProfessionalService' }}"></div>
                <div class="col-md-5"><label class="form-label" for="bizStreet">Street address</label><input class="form-control" id="bizStreet" name="business_street" value="{{ $settings['business_street'] ?? 'Shukrabad' }}"></div>
                <div class="col-md-3"><label class="form-label" for="bizCity">City</label><input class="form-control" id="bizCity" name="business_city" value="{{ $settings['business_city'] ?? 'Dhaka' }}"></div>
                <div class="col-md-2"><label class="form-label" for="bizZip">Postal</label><input class="form-control mono" id="bizZip" name="business_postal_code" value="{{ $settings['business_postal_code'] ?? '1208' }}"></div>
                <div class="col-md-2"><label class="form-label" for="bizCountry">Country</label><input class="form-control mono" id="bizCountry" name="business_country" value="{{ $settings['business_country'] ?? 'BD' }}"></div>
                <div class="col-md-3"><label class="form-label" for="bizLat">Latitude</label><input class="form-control mono" id="bizLat" name="business_latitude" value="{{ $settings['business_latitude'] ?? '23.7516' }}"></div>
                <div class="col-md-3"><label class="form-label" for="bizLng">Longitude</label><input class="form-control mono" id="bizLng" name="business_longitude" value="{{ $settings['business_longitude'] ?? '90.3765' }}"></div>
                <div class="col-md-6"><label class="form-label" for="bizHours">Opening hours</label><input class="form-control mono" id="bizHours" name="business_opening_hours" value="{{ $settings['business_opening_hours'] ?? 'Mo-Su 00:00-23:59' }}"></div>
                <div class="col-md-7"><label class="form-label" for="bizMap">Google Maps / GBP URL</label><input type="url" class="form-control" id="bizMap" name="google_maps_url" value="{{ $settings['google_maps_url'] ?? '' }}" placeholder="https://maps.google.com/..."></div>
                <div class="col-md-5"><label class="form-label" for="bizPlace">Google Place ID</label><input class="form-control mono" id="bizPlace" name="google_place_id" value="{{ $settings['google_place_id'] ?? '' }}" placeholder="ChIJ..."></div>
                <div class="col-12"><label class="form-label" for="bizAreas">Service areas <small class="text-muted-c fw-normal">comma-separated</small></label><input class="form-control" id="bizAreas" name="business_service_areas" value="{{ $settings['business_service_areas'] ?? 'Bangladesh, Dhaka, Araihazar, Narayanganj, United States, United Kingdom, Germany' }}"></div>
              </div>
            </div>
          </div>

          <div class="col-xl-5">
            <div class="a-card st-card">
              <div class="st-card-head"><h5>Person schema (JSON-LD)</h5><small>Structured identity metadata for search engines.</small></div>
              <div class="row g-3">
                <div class="col-12"><label class="form-label" for="schName">Name</label><input class="form-control js-schema" id="schName" name="seo_schema_name" value="{{ $settings['seo_schema_name'] ?? ($settings['owner_name'] ?? 'Khayrul Islam Shanto') }}"></div>
                <div class="col-12"><label class="form-label" for="schJob">Job title</label><input class="form-control js-schema" id="schJob" name="seo_schema_job" value="{{ $settings['seo_schema_job'] ?? ($settings['role_title'] ?? 'Web Engineer & Laravel Team Lead') }}"></div>
                <div class="col-12"><label class="form-label" for="schSame">Profiles <small class="text-muted-c fw-normal">one URL per line</small></label><textarea class="form-control mono js-schema" id="schSame" name="seo_schema_same" rows="3">{{ $settings['seo_schema_same'] ?? ($settings['github_url'] ?? 'https://github.com/coderkhayrul')."\n".($settings['linkedin_url'] ?? 'https://linkedin.com/in/coderkhayrul') }}</textarea></div>
                <div class="col-12">
                  <label class="form-label">Generated JSON-LD <button type="button" class="link-s border-0 bg-transparent p-0 js-copy" data-copy="#schemaOut"><i class="fa-regular fa-copy me-1"></i>Copy</button></label>
                  <pre class="code-out" id="schemaOut"></pre>
                </div>
              </div>
            </div>
            <button type="submit" class="btn btn-accent w-100"><i class="fa-solid fa-floppy-disk me-2"></i>Save global SEO</button>
          </div>
        </div>
      </form>
    </div>

    <!-- ============ REDIRECTS ============ -->
    <div class="tab-pane fade" id="tab-redirects" role="tabpanel">
      <div class="a-card st-card">
        <div class="st-card-head"><h5>Add redirect</h5><small>Forward legacy URLs safely.</small></div>
        <form class="row g-2 align-items-end js-api-form" id="redirectForm" data-action="{{ route('api.v1.admin.redirects.store') }}" data-method="POST" data-reload="true" novalidate>
          <div class="col-md-4"><label class="form-label" for="rdFrom">From (old path)</label><input class="form-control mono" id="rdFrom" name="from_path" placeholder="/old-page" required><div class="invalid-feedback"></div></div>
          <div class="col-md-4"><label class="form-label" for="rdTo">To (new path or URL)</label><input class="form-control mono" id="rdTo" name="to_path" placeholder="/projects" required><div class="invalid-feedback"></div></div>
          <div class="col-6 col-md-2"><label class="form-label" for="rdCode">Type</label><select class="form-select" id="rdCode" name="status_code"><option value="301">301 Permanent</option><option value="302">302 Temporary</option></select></div>
          <div class="col-6 col-md-2"><button type="submit" class="btn btn-accent w-100" style="height:46px"><i class="fa-solid fa-plus me-1"></i>Add</button></div>
        </form>
      </div>

      <div class="a-card p-0 overflow-hidden">
        <div class="table-responsive-md">
          <table class="table a-table stack-table mb-0" id="redirectTable">
            <thead><tr><th>From</th><th>To</th><th>Type</th><th>Hits</th><th>Active</th><th class="text-end">Action</th></tr></thead>
            <tbody>
              @forelse ($redirects as $rd)
                @php
                  $rdPayload = ['from_path' => $rd->from_path, 'to_path' => $rd->to_path, 'status_code' => $rd->status_code];
                @endphp
                <tr class="redirect-row">
                  <td data-label="From" class="mono">{{ $rd->from_path }}</td>
                  <td data-label="To" class="mono"><i class="fa-solid fa-arrow-right-long me-2 text-muted-c"></i>{{ $rd->to_path }}</td>
                  <td data-label="Type"><span class="badge-s {{ $rd->status_code === 301 ? 'ok' : 'warn' }}">{{ $rd->status_code }}</span></td>
                  <td data-label="Hits" class="mono">{{ number_format($rd->hits) }}</td>
                  <td data-label="Active">
                    <span class="form-switch-c sm">
                      <input type="checkbox" class="js-redirect-toggle" data-url="{{ route('api.v1.admin.redirects.update', $rd) }}" data-payload='@json($rdPayload)' {{ $rd->is_active ? 'checked' : '' }}>
                      <span></span>
                    </span>
                  </td>
                  <td class="text-end col-actions">
                    <button type="button" class="act-btn danger js-api-delete" data-url="{{ route('api.v1.admin.redirects.destroy', $rd) }}" data-name="{{ $rd->from_path }}" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
                  </td>
                </tr>
              @empty
                <tr><td colspan="6" class="text-center text-muted-c py-4">No redirects configured yet.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- ============ SITEMAP & ROBOTS ============ -->
    <div class="tab-pane fade" id="tab-sitemap" role="tabpanel">
      <form class="row g-4 js-api-form" data-action="{{ route('api.v1.admin.seo.update') }}" data-method="PUT" novalidate>
        <div class="col-xl-6">
          <div class="a-card st-card h-100">
            <div class="st-card-head"><h5>sitemap.xml inclusions</h5><small>Choose which entity types appear in your sitemap.</small></div>
            <div class="copy-field mb-3">
              <span class="mono">{{ url('/sitemap.xml') }}</span>
              <button type="button" class="act-btn js-copy" data-copy-text="{{ url('/sitemap.xml') }}" title="Copy"><i class="fa-regular fa-copy"></i></button>
            </div>
            <label class="switch-row mb-2">
              <span><b>Pages <span class="mono text-muted-c fw-normal small">&middot; {{ $pages->count() }} URLs</span></b><small>Home, About, Services, Projects, Blog</small></span>
              <span class="form-switch-c"><input type="hidden" name="seo_sitemap_pages" value="0"><input type="checkbox" class="js-bool-input" name="seo_sitemap_pages" value="1" {{ ($settings['seo_sitemap_pages'] ?? '1') !== '0' ? 'checked' : '' }}><span></span></span>
            </label>
            <label class="switch-row mb-2">
              <span><b>Projects <span class="mono text-muted-c fw-normal small">&middot; {{ $projects->count() }} URLs</span></b><small>Published case studies</small></span>
              <span class="form-switch-c"><input type="hidden" name="seo_sitemap_projects" value="0"><input type="checkbox" class="js-bool-input" name="seo_sitemap_projects" value="1" {{ ($settings['seo_sitemap_projects'] ?? '1') !== '0' ? 'checked' : '' }}><span></span></span>
            </label>
            <label class="switch-row mb-2">
              <span><b>Blog posts <span class="mono text-muted-c fw-normal small">&middot; {{ $posts->count() }} URLs</span></b><small>Published articles</small></span>
              <span class="form-switch-c"><input type="hidden" name="seo_sitemap_posts" value="0"><input type="checkbox" class="js-bool-input" name="seo_sitemap_posts" value="1" {{ ($settings['seo_sitemap_posts'] ?? '1') !== '0' ? 'checked' : '' }}><span></span></span>
            </label>
            <label class="switch-row mb-2">
              <span><b>Blog categories</b><small>Category archive filters</small></span>
              <span class="form-switch-c"><input type="hidden" name="seo_sitemap_categories" value="0"><input type="checkbox" class="js-bool-input" name="seo_sitemap_categories" value="1" {{ ($settings['seo_sitemap_categories'] ?? '0') === '1' ? 'checked' : '' }}><span></span></span>
            </label>
            <label class="switch-row mb-2">
              <span><b>Digital products</b><small>Shop showcase items</small></span>
              <span class="form-switch-c"><input type="hidden" name="seo_sitemap_products" value="0"><input type="checkbox" class="js-bool-input" name="seo_sitemap_products" value="1" {{ ($settings['seo_sitemap_products'] ?? '0') === '1' ? 'checked' : '' }}><span></span></span>
            </label>
          </div>
        </div>

        <div class="col-xl-6">
          <div class="a-card st-card h-100">
            <div class="st-card-head d-flex justify-content-between align-items-start gap-2">
              <div><h5>robots.txt</h5><small>Rules for search engine crawlers.</small></div>
              <button type="button" class="link-s border-0 bg-transparent js-robots-reset">Reset to default</button>
            </div>
            <textarea class="form-control mono robots-ed" id="robotsTxt" name="seo_robots_txt" rows="9" spellcheck="false" data-default="{{ $robotsDefault }}">{{ $settings['seo_robots_txt'] ?? $robotsDefault }}</textarea>
            <div class="d-flex justify-content-between align-items-center mt-3 gap-2 flex-wrap">
              <span class="form-help m-0"><i class="fa-solid fa-circle-info me-1"></i>Keep <span class="mono">/admin/</span> disallowed.</span>
              <button type="submit" class="btn btn-accent btn-sm"><i class="fa-solid fa-floppy-disk me-2"></i>Save sitemap &amp; robots</button>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- SEO Offcanvas Drawer Editor -->
  <div class="offcanvas offcanvas-end seo-editor" tabindex="-1" id="seoEditor" aria-labelledby="seoEditorTitle">
    <div class="offcanvas-header">
      <div><small class="mono text-muted-c" id="seoEdUrl">/</small><h5 class="offcanvas-title" id="seoEditorTitle">Edit SEO</h5></div>
      <button type="button" class="icon-btn" data-bs-dismiss="offcanvas" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <form class="offcanvas-body js-api-form" id="seoForm" data-action="{{ route('api.v1.admin.seo.update') }}" data-method="PUT" data-reload="true" novalidate>
      <input type="hidden" id="seoKindSlug" name="pages[0][slug]" value="">
      <div class="mb-3"><label class="form-label" for="seoKw">Focus keyword</label><div class="input-group-c"><span><i class="fa-solid fa-key"></i></span><input class="form-control" name="pages[0][focus_keyword]" id="seoKw" placeholder="e.g. laravel developer"></div></div>
      <div class="mb-3"><label class="form-label" for="seoTitle">Meta title <span class="char-count" data-for="seoTitle" data-max="60"></span></label><input class="form-control" name="pages[0][meta_title]" id="seoTitle" maxlength="180"><div class="len-bar"><span id="tBar"></span></div></div>
      <div class="mb-3"><label class="form-label" for="seoDesc">Meta description <span class="char-count" data-for="seoDesc" data-max="160"></span></label><textarea class="form-control" name="pages[0][meta_description]" id="seoDesc" rows="3" maxlength="500"></textarea><div class="len-bar"><span id="dBar"></span></div></div>
      <div class="mb-3"><label class="form-label" for="seoCanonical">Canonical URL <small class="text-muted-c fw-normal">optional</small></label><input type="url" class="form-control mono" id="seoCanonical" name="pages[0][canonical_url]" placeholder="https://khayrul.dev/…"></div>
      <label class="switch-row mb-4">
        <span><b>Allow indexing</b><small>Show this URL in search results</small></span>
        <span class="form-switch-c">
          <input type="hidden" id="seoIndexHidden" name="pages[0][allow_indexing]" value="0">
          <input type="checkbox" class="js-bool-input" name="pages[0][allow_indexing]" id="seoIndex" value="1"><span></span>
        </span>
      </label>

      <label class="form-label">Google preview</label>
      <div class="serp mb-3"><small id="pvUrl">khayrul.dev</small><b id="pvTitle">Title</b><p id="pvDesc">Description</p></div>
      <label class="form-label">Social preview</label>
      <div class="og-card mb-3"><img src="{{ asset($ogImg) }}" alt=""><div><small>KHAYRUL.DEV</small><b id="ogTitle">Title</b><p id="ogDesc">Description</p></div></div>

      <div class="check-box mb-4" id="seoChecks"></div>
      <button type="submit" class="btn btn-accent w-100"><i class="fa-solid fa-floppy-disk me-2"></i>Save SEO</button>
    </form>
  </div>
@endsection
