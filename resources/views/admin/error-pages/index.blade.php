@extends('layouts.admin')

@section('title', 'Error Pages — Admin · khayrul.dev')
@section('page_title', 'Error Pages')

@section('content')
  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Error Pages</div>
      <h1>Error Pages</h1>
      <p>Customize copy, buttons, and search visibility for every HTTP status page with database fail-safe defaults.</p>
    </div>
  </div>

  <ul class="nav pill-tabs js-hash-tabs mb-4" role="tablist">
    @foreach ($errorPages as $idx => $ep)
      <li class="nav-item" role="presentation">
        <button
          class="nav-link {{ $idx === 0 ? 'active' : '' }}"
          data-bs-toggle="pill"
          data-bs-target="#tab-err-{{ $ep['code'] }}"
          data-hash="http-{{ $ep['code'] }}"
          type="button"
          role="tab"
        >
          <span class="mono fw-semibold">{{ $ep['code'] }}</span>
        </button>
      </li>
    @endforeach
  </ul>

  <div class="tab-content">
    @foreach ($errorPages as $idx => $ep)
      <div class="tab-pane fade {{ $idx === 0 ? 'show active' : '' }}" id="tab-err-{{ $ep['code'] }}" role="tabpanel">
        <div class="a-card st-card">
          <div class="st-card-head d-flex justify-content-between align-items-start gap-2 flex-wrap">
            <div>
              <h5>HTTP {{ $ep['code'] }} &mdash; {{ $ep['title'] }}</h5>
              <small>Rendered via <span class="mono">resources/views/errors/{{ $ep['code'] }}.blade.php</span> and cached safely.</small>
            </div>
            <a href="{{ route('admin.error-pages.preview', $ep['code']) }}" target="_blank" rel="noopener" class="btn btn-ghost btn-sm">
              <i class="fa-solid fa-arrow-up-right-from-square me-2"></i>Preview {{ $ep['code'] }}
            </a>
          </div>

          <form
            class="row g-3 js-api-form"
            action="{{ route('api.v1.admin.error-pages.update', $ep['code']) }}"
            data-action="{{ route('api.v1.admin.error-pages.update', $ep['code']) }}"
            data-method="PUT"
            novalidate
          >
            @csrf
            @method('put')
            <div class="col-md-5">
              <label class="form-label" for="badge_{{ $ep['code'] }}">Badge Text *</label>
              <input type="text" class="form-control mono" id="badge_{{ $ep['code'] }}" name="badge_text" value="{{ $ep['badge_text'] }}" required>
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-7">
              <label class="form-label" for="title_{{ $ep['code'] }}">Headline *</label>
              <input type="text" class="form-control" id="title_{{ $ep['code'] }}" name="title" value="{{ $ep['title'] }}" required>
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-12">
              <label class="form-label" for="desc_{{ $ep['code'] }}">Description *</label>
              <textarea class="form-control" id="desc_{{ $ep['code'] }}" name="description" rows="3" required>{{ $ep['description'] }}</textarea>
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="pText_{{ $ep['code'] }}">Primary Button Label *</label>
              <input type="text" class="form-control" id="pText_{{ $ep['code'] }}" name="primary_btn_text" value="{{ $ep['primary_btn_text'] }}" required>
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="pUrl_{{ $ep['code'] }}">Primary Button URL *</label>
              <input type="text" class="form-control mono" id="pUrl_{{ $ep['code'] }}" name="primary_btn_url" value="{{ $ep['primary_btn_url'] }}" required>
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="sText_{{ $ep['code'] }}">Secondary Button Label <small class="text-muted-c fw-normal">optional</small></label>
              <input type="text" class="form-control" id="sText_{{ $ep['code'] }}" name="secondary_btn_text" value="{{ $ep['secondary_btn_text'] ?? '' }}">
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="sUrl_{{ $ep['code'] }}">Secondary Button URL <small class="text-muted-c fw-normal">optional</small></label>
              <input type="text" class="form-control mono" id="sUrl_{{ $ep['code'] }}" name="secondary_btn_url" value="{{ $ep['secondary_btn_url'] ?? '' }}">
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-6">
              <label class="switch-row">
                <span><b>Show blog/project search box</b><small>Helpful for 404 recovery.</small></span>
                <span class="form-switch-c">
                  <input type="hidden" name="show_search" value="0">
                  <input type="checkbox" class="js-bool-input" name="show_search" value="1" {{ $ep['show_search'] ? 'checked' : '' }}><span></span>
                </span>
              </label>
            </div>
            <div class="col-md-6">
              <label class="switch-row">
                <span><b>Active custom copy</b><small>Disable to fall back to built-in default copy.</small></span>
                <span class="form-switch-c">
                  <input type="hidden" name="is_active" value="0">
                  <input type="checkbox" class="js-bool-input" name="is_active" value="1" {{ $ep['is_active'] ? 'checked' : '' }}><span></span>
                </span>
              </label>
            </div>
            <div class="col-12 d-flex justify-content-end gap-2 pt-2">
              <a href="{{ route('admin.error-pages.preview', $ep['code']) }}" target="_blank" rel="noopener" class="btn btn-ghost">
                <i class="fa-regular fa-eye me-2"></i>Preview
              </a>
              <button type="submit" class="btn btn-accent">
                <i class="fa-solid fa-floppy-disk me-2"></i>Save HTTP {{ $ep['code'] }}
              </button>
            </div>
          </form>
        </div>
      </div>
    @endforeach
  </div>
@endsection
