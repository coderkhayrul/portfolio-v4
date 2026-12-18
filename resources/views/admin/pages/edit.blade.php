@extends('layouts.admin')

@section('title', 'Edit '.$page->title.' — Pages · Admin')
@section('page_title', 'Edit Page')

@section('content')
@php
  $homeSectionLabels = [
    'show_marquee' => ['label' => 'Show Tech Marquee Strip', 'desc' => 'Scrolling stack badges directly under the hero section.'],
    'show_about' => ['label' => 'Show About Section', 'desc' => 'Personal introduction and animated experience counters.'],
    'show_services' => ['label' => 'Show Services Section', 'desc' => 'Cards displaying your core development offerings.'],
    'show_skills' => ['label' => 'Show Skills & Terminal Section', 'desc' => 'Progress bars and interactive terminal stack overview.'],
    'show_experience' => ['label' => 'Show Career Timeline', 'desc' => 'Work history timeline with CV download shortcut.'],
    'show_projects' => ['label' => 'Show Projects Portfolio', 'desc' => 'Flagship case study and filterable project showcase.'],
    'show_github' => ['label' => 'Show GitHub Open Source Section', 'desc' => 'Featured repositories and open-source stats.'],
    'show_products' => ['label' => 'Show Digital Products Section', 'desc' => 'Starter kits, scripts, and upcoming templates.'],
    'show_blog' => ['label' => 'Show Latest Blog Articles', 'desc' => 'Recent published technical guides and notes.'],
    'show_contact' => ['label' => 'Show Contact & CTA Band', 'desc' => 'Bottom inquiry form and Hire Me call-to-action.'],
  ];
  $sections = $page->sections_config ?? [];
  $blocks = $page->content_blocks ?? [];
  $ogPreview = !empty($page->og_image) ? asset($page->og_image) : asset('assets/frontend/img/profile.svg');
@endphp

  <div class="page-head">
    <div>
      <div class="crumb-s">
        <a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a>
        <span>/</span><a href="{{ route('admin.pages.index') }}">Pages</a>
        <span>/</span>{{ $page->title }}
      </div>
      <h1>Edit: {{ $page->title }}</h1>
      <p>Update menu visibility, hero text, page sections, and SEO tags in one place.</p>
    </div>
    <div class="head-actions d-flex gap-2">
      <a href="{{ url($page->resolvedUrl()) }}" target="_blank" rel="noopener" class="btn btn-ghost">
        <i class="fa-solid fa-arrow-up-right-from-square me-2"></i>Open Live Page
      </a>
      <button type="submit" form="pageEditorForm" class="btn btn-accent">
        <i class="fa-solid fa-floppy-disk me-2"></i>Save Changes
      </button>
    </div>
  </div>

  <ul class="nav pill-tabs js-hash-tabs mb-4" role="tablist">
    <li class="nav-item" role="presentation"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#ptab-nav" data-hash="nav" type="button" role="tab"><i class="fa-solid fa-compass me-2"></i>Navigation &amp; Visibility</button></li>
    <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#ptab-hero" data-hash="hero" type="button" role="tab"><i class="fa-solid fa-heading me-2"></i>Hero &amp; Page Copy</button></li>
    <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#ptab-sections" data-hash="sections" type="button" role="tab"><i class="fa-solid fa-toggle-on me-2"></i>Page Sections</button></li>
    <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#ptab-seo" data-hash="seo" type="button" role="tab"><i class="fa-solid fa-magnifying-glass-chart me-2"></i>SEO &amp; Social Preview</button></li>
  </ul>

  <form
    id="pageEditorForm"
    class="js-api-form"
    action="{{ route('api.v1.admin.pages.update', $page) }}"
    data-action="{{ route('api.v1.admin.pages.update', $page) }}"
    data-method="PUT"
    enctype="multipart/form-data"
    novalidate
  >
    @csrf
    @method('put')

    <div class="tab-content">
      <!-- 1. Navigation & Visibility -->
      <div class="tab-pane fade show active" id="ptab-nav" role="tabpanel">
        <div class="a-card st-card">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label" for="pgTitle">Admin Page Name *</label>
              <input type="text" class="form-control" id="pgTitle" name="title" value="{{ $page->title }}" required>
              <small class="form-help">Internal name shown in the Admin Panel list.</small>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="pgMenuLabel">Menu Label (Navbar Text)</label>
              <input type="text" class="form-control" id="pgMenuLabel" name="menu_label" value="{{ $page->menu_label ?: $page->title }}">
              <small class="form-help">Short text visitors click in the top header bar (e.g., Home, About, Projects).</small>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="pgUrl">Route URL</label>
              <input type="text" class="form-control mono" id="pgUrl" name="route_url" value="{{ $page->resolvedUrl() }}" {{ $page->is_system_page ? 'readonly' : '' }}>
              <small class="form-help">{{ $page->is_system_page ? 'System route URL is locked to protect links.' : 'URL path on your live website.' }}</small>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="pgDesc">Admin Helper Description</label>
              <input type="text" class="form-control" id="pgDesc" name="description" value="{{ $page->description ?? '' }}" placeholder="Short explanation of this page">
            </div>
            <div class="col-md-4">
              <label class="switch-row">
                <span><b>Show in Header</b><small>Visible in top desktop &amp; mobile navbar.</small></span>
                <span class="form-switch-c">
                  <input type="hidden" name="show_in_header" value="0">
                  <input type="checkbox" class="js-bool-input" name="show_in_header" value="1" {{ $page->show_in_header ? 'checked' : '' }}><span></span>
                </span>
              </label>
            </div>
            <div class="col-md-4">
              <label class="switch-row">
                <span><b>Show in Footer</b><small>Listed under footer navigation links.</small></span>
                <span class="form-switch-c">
                  <input type="hidden" name="show_in_footer" value="0">
                  <input type="checkbox" class="js-bool-input" name="show_in_footer" value="1" {{ $page->show_in_footer ? 'checked' : '' }}><span></span>
                </span>
              </label>
            </div>
            <div class="col-md-4">
              <label class="switch-row">
                <span><b>Page Active</b><small>Turn off to hide from menus &amp; live site.</small></span>
                <span class="form-switch-c">
                  <input type="hidden" name="is_active" value="0">
                  <input type="checkbox" class="js-bool-input" name="is_active" value="1" {{ $page->is_active ? 'checked' : '' }}><span></span>
                </span>
              </label>
            </div>
          </div>
        </div>
      </div>

      <!-- 2. Hero & Page Copy -->
      <div class="tab-pane fade" id="ptab-hero" role="tabpanel">
        <div class="a-card st-card">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label" for="pgHeroBadge">Hero Eyebrow / Badge</label>
              <input type="text" class="form-control mono" id="pgHeroBadge" name="hero_badge" value="{{ $page->hero_badge ?? '' }}" placeholder="// 01 — ABOUT ME">
              <small class="form-help">Small monospace label shown right above the page headline.</small>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="pgHeroTitle">Main Hero Headline</label>
              <input type="text" class="form-control" id="pgHeroTitle" name="hero_title" value="{{ $page->hero_title ?? '' }}" placeholder="Headline displayed at the top of the page">
            </div>
            <div class="col-12">
              <label class="form-label" for="pgHeroSub">Hero Subtitle / Intro Text</label>
              <textarea class="form-control" id="pgHeroSub" name="hero_subtitle" rows="3" placeholder="Short friendly intro shown below the headline">{{ $page->hero_subtitle ?? '' }}</textarea>
            </div>
            <div class="col-12">
              <label class="form-label" for="pgBody">Page Body Copy <small class="text-muted-c fw-normal">used for custom pages &amp; extra intro notes</small></label>
              <textarea class="form-control" id="pgBody" name="content_blocks[body]" rows="7" placeholder="Write page content here…">{{ $blocks['body'] ?? '' }}</textarea>
            </div>
          </div>
        </div>
      </div>

      <!-- 3. Page Sections Control -->
      <div class="tab-pane fade" id="ptab-sections" role="tabpanel">
        <div class="a-card st-card">
          <div class="st-card-head">
            <h5>Section Visibility Switches</h5>
            <small>Turn individual sections on or off on the frontend with one click.</small>
          </div>
          <div class="row g-3">
            @foreach ($homeSectionLabels as $key => $meta)
              <div class="col-md-6">
                <label class="switch-row h-100">
                  <span><b>{{ $meta['label'] }}</b><small>{{ $meta['desc'] }}</small></span>
                  <span class="form-switch-c">
                    <input type="hidden" name="sections_config[{{ $key }}]" value="0">
                    <input type="checkbox" class="js-bool-input" name="sections_config[{{ $key }}]" value="1" {{ $page->isSectionEnabled($key, true) ? 'checked' : '' }}><span></span>
                  </span>
                </label>
              </div>
            @endforeach
          </div>
        </div>
      </div>

      <!-- 4. SEO & Social Preview -->
      <div class="tab-pane fade" id="ptab-seo" role="tabpanel">
        <div class="a-card st-card">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label" for="pgMetaTitle">Meta Title</label>
              <input type="text" class="form-control" id="pgMetaTitle" name="meta_title" value="{{ $page->meta_title ?? '' }}" placeholder="Search engine title (50–60 chars recommended)">
            </div>
            <div class="col-12">
              <label class="form-label" for="pgMetaDesc">Meta Description</label>
              <textarea class="form-control" id="pgMetaDesc" name="meta_description" rows="3" placeholder="Short summary shown in Google results (140–160 chars recommended)">{{ $page->meta_description ?? '' }}</textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label">OG Social Share Image</label>
              <div class="upload-box wide">
                <img src="{{ $ogPreview }}" alt="OG Preview" class="up-preview">
                <div>
                  <label class="btn btn-ghost btn-sm mb-1">
                    <i class="fa-solid fa-cloud-arrow-up me-2"></i>Upload
                    <input type="file" name="og_image" accept="image/*" class="js-preview" hidden>
                  </label>
                  <small class="d-block">1200&times;630px recommended</small>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="pgCanonical">Canonical URL <small class="text-muted-c fw-normal">optional</small></label>
              <input type="url" class="form-control mono" id="pgCanonical" name="canonical_url" value="{{ $page->canonical_url ?? '' }}">
              <label class="switch-row mt-3">
                <span><b>Allow Search Indexing</b><small>Show this page in Google &amp; sitemap.xml</small></span>
                <span class="form-switch-c">
                  <input type="hidden" name="allow_indexing" value="0">
                  <input type="checkbox" class="js-bool-input" name="allow_indexing" value="1" {{ ($page->allow_indexing ?? true) ? 'checked' : '' }}><span></span>
                </span>
              </label>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="d-flex justify-content-end mt-4">
      <button type="submit" class="btn btn-accent px-4"><i class="fa-solid fa-floppy-disk me-2"></i>Save Page Changes</button>
    </div>
  </form>
@endsection
