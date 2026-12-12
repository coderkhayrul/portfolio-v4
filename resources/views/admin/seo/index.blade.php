@extends('layouts.admin')

@section('title', 'SEO Settings — Admin · khayrul.dev')
@section('page_title', 'SEO')

@section('content')
  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>SEO</div>
      <h1>SEO Metadata</h1>
      <p>Configure global SEO fallbacks and per-page meta titles and descriptions.</p>
    </div>
  </div>

  @php
    $defaultMap = $defaults->pluck('value', 'key');
  @endphp

  <form class="admin-form js-api-form" data-action="{{ route('api.v1.admin.seo.update') }}" data-method="PUT" novalidate>
    <div class="a-card mb-4">
      <div class="card-head"><div><h5>Global SEO Defaults</h5><small>Fallback metadata for public routes</small></div></div>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label" for="seoDefTitle">Default Meta Title</label>
          <input type="text" class="form-control" id="seoDefTitle" name="seo_default_title" value="{{ $defaultMap['seo_default_title'] ?? '' }}">
        </div>
        <div class="col-md-6">
          <label class="form-label" for="seoDefDesc">Default Meta Description</label>
          <textarea class="form-control" id="seoDefDesc" name="seo_default_description" rows="2">{{ $defaultMap['seo_default_description'] ?? '' }}</textarea>
        </div>
      </div>
    </div>

    <div class="a-card">
      <div class="card-head"><div><h5>Per-Page Meta Tags</h5><small>Override metadata for individual pages</small></div></div>
      <div class="row g-3">
        @foreach ($pages as $index => $page)
          <div class="col-md-6">
            <div class="setup-box h-100">
              <div class="d-flex justify-content-between mb-2">
                <b>{{ $page->title }}</b>
                <span class="mono small text-muted">/{{ $page->slug === 'home' ? '' : $page->slug }}</span>
              </div>
              <input type="hidden" name="pages[{{ $index }}][slug]" value="{{ $page->slug }}">
              <div class="mb-2">
                <label class="form-label small" for="pmt{{ $index }}">Meta Title</label>
                <input type="text" class="form-control" id="pmt{{ $index }}" name="pages[{{ $index }}][meta_title]" value="{{ $page->meta_title }}">
              </div>
              <div>
                <label class="form-label small" for="pmd{{ $index }}">Meta Description</label>
                <textarea class="form-control" id="pmd{{ $index }}" name="pages[{{ $index }}][meta_description]" rows="2">{{ $page->meta_description }}</textarea>
              </div>
            </div>
          </div>
        @endforeach
      </div>
      <div class="mt-4">
        <button type="submit" class="btn btn-accent"><i class="fa-solid fa-floppy-disk me-2"></i>Save SEO Settings</button>
      </div>
    </div>
  </form>
@endsection
