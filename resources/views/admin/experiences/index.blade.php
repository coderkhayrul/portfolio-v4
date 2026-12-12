@extends('layouts.admin')

@section('title', 'Experience — Admin · khayrul.dev')
@section('page_title', 'Experience')

@section('content')
@php
  $companiesCount = $experiences->pluck('company')->filter()->unique()->count();
  $currentRole = $experiences->firstWhere('is_current', true)?->role ?? '—';
  $yearsExp = $settings['years_experience'] ?? '5+';
@endphp

  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Experience</div>
      <h1>Experience</h1>
      <p>Your work history shown on the home page timeline and the About page.</p>
    </div>
    <div class="head-actions">
      <a href="{{ route('about') }}#journey" target="_blank" rel="noopener" class="btn btn-ghost"><i class="fa-regular fa-eye me-2"></i>Preview</a>
      <button type="button" class="btn btn-accent js-open-exp-modal" data-action="{{ route('api.v1.admin.experiences.store') }}">
        <i class="fa-solid fa-plus me-2"></i>Add Experience
      </button>
    </div>
  </div>

  <!-- Stats -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="a-card mini-stat h-100"><span class="stat-icon lime"><i class="fa-solid fa-briefcase"></i></span><div><b>{{ $experiences->count() }}</b><small>Positions</small></div></div></div>
    <div class="col-6 col-lg-3"><div class="a-card mini-stat h-100"><span class="stat-icon sky"><i class="fa-solid fa-building"></i></span><div><b>{{ $companiesCount }}</b><small>Companies</small></div></div></div>
    <div class="col-6 col-lg-3"><div class="a-card mini-stat h-100"><span class="stat-icon violet"><i class="fa-solid fa-calendar"></i></span><div><b>{{ $yearsExp }} yrs</b><small>Total experience</small></div></div></div>
    <div class="col-6 col-lg-3"><div class="a-card mini-stat h-100"><span class="stat-icon amber"><i class="fa-solid fa-user-tie"></i></span><div><b class="text-truncate d-block" style="max-width:150px;" title="{{ $currentRole }}">{{ Str::limit($currentRole, 18) }}</b><small>Current role</small></div></div></div>
  </div>

  <!-- Timeline -->
  <div class="job-timeline" id="jobList">
    @forelse ($experiences as $exp)
      <div class="job {{ $exp->is_current ? 'current' : '' }}">
        <span class="job-dot"></span>
        <div class="a-card job-card">
          <div class="job-top">
            <span class="mono small text-muted-c">#{{ $exp->sort_order ?? $loop->iteration }}</span>
            <div class="flex-grow-1 min-w-0">
              <div class="job-date mono">
                {{ $exp->period }}
                @if ($exp->is_current)
                  <span class="badge-now">CURRENT</span>
                @endif
              </div>
              <h5>{{ $exp->role }}</h5>
              <div class="job-co">
                <i class="fa-regular fa-building me-1"></i>{{ $exp->company }}
                <span>
                  @if ($exp->location) &middot; {{ $exp->location }} @endif
                  @if ($exp->employment_type) &middot; {{ $exp->employment_type }} @endif
                </span>
              </div>
            </div>
            <div class="text-nowrap">
              <button
                type="button"
                class="act-btn js-open-exp-modal"
                data-action="{{ route('api.v1.admin.experiences.update', $exp) }}"
                data-record='@json($exp)'
                title="Edit"
              ><i class="fa-regular fa-pen-to-square"></i></button>
              <button
                type="button"
                class="act-btn danger js-api-delete"
                data-url="{{ route('api.v1.admin.experiences.destroy', $exp) }}"
                data-name="{{ $exp->company }}"
                title="Delete"
              ><i class="fa-regular fa-trash-can"></i></button>
            </div>
          </div>

          @if ($exp->description)
            <p class="job-desc">{{ $exp->description }}</p>
          @endif

          @if (!empty($exp->highlights_json))
            <ul class="job-pts">
              @foreach ($exp->highlights_json as $point)
                <li>{{ $point }}</li>
              @endforeach
            </ul>
          @endif

          @if (!empty($exp->tags_json))
            <div class="d-flex flex-wrap gap-2">
              @foreach ($exp->tags_json as $tag)
                <span class="chip-s">{{ $tag }}</span>
              @endforeach
            </div>
          @endif
        </div>
      </div>
    @empty
      <div class="a-card text-center py-5 text-muted-c">No experience entries added yet. Click "Add Experience" to create one.</div>
    @endforelse
  </div>

  <!-- Experience Modal -->
  <div class="modal fade" id="experienceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <form class="modal-content js-api-form" id="experienceForm" data-reload="true" novalidate>
        <div class="modal-header">
          <h5 class="modal-title"><span class="js-modal-title">Add experience</span></h5>
          <button type="button" class="icon-btn" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label" for="expRole">Job title <span class="req">*</span></label>
              <input class="form-control" id="expRole" name="role" required>
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="expCompany">Company <span class="req">*</span></label>
              <input class="form-control" id="expCompany" name="company" required>
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="expLocation">Location</label>
              <input class="form-control" id="expLocation" name="location" placeholder="Dhaka, Bangladesh">
            </div>
            <div class="col-md-6">
              <label class="form-label" for="expType">Employment type</label>
              <select class="form-select" id="expType" name="employment_type">
                <option value="Full-time">Full-time</option>
                <option value="Part-time">Part-time</option>
                <option value="Contract">Contract</option>
                <option value="Freelance">Freelance</option>
                <option value="Internship">Internship</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label" for="expStartDate">Start month</label>
              <input type="month" class="form-control" id="expStartDate" name="start_date">
            </div>
            <div class="col-md-4">
              <label class="form-label" for="expEndDate">End month</label>
              <input type="month" class="form-control" id="expEndDate" name="end_date">
            </div>
            <div class="col-md-4">
              <label class="form-label" for="expPeriod">Display period <small class="text-muted-c fw-normal">auto if empty</small></label>
              <input class="form-control" id="expPeriod" name="period" placeholder="2024 — Present">
            </div>
            <div class="col-md-8 d-flex align-items-end">
              <label class="switch-row py-2 w-100">
                <span><b>I currently work here</b><small>Highlights badge as CURRENT</small></span>
                <span class="form-switch-c">
                  <input type="hidden" name="is_current" value="0">
                  <input type="checkbox" class="js-bool-input" id="expCurrentSwitch" name="is_current" value="1"><span></span>
                </span>
              </label>
            </div>
            <div class="col-md-4">
              <label class="form-label" for="expSortOrder">Sort order</label>
              <input type="number" class="form-control" id="expSortOrder" name="sort_order" value="1" min="0">
            </div>
            <div class="col-12">
              <label class="form-label" for="expDesc">Short description</label>
              <textarea class="form-control" id="expDesc" name="description" rows="2" placeholder="Role summary and core responsibilities…"></textarea>
            </div>
            <div class="col-12">
              <label class="form-label" for="expHighlightsText">Key achievements <small class="text-muted-c fw-normal">one per line</small></label>
              <textarea class="form-control" id="expHighlightsText" rows="4" placeholder="Lead the development team — planning and code reviews.&#10;Design system architecture for e-commerce applications."></textarea>
            </div>
            <div class="col-12">
              <label class="form-label" for="expTagsCsv">Skills used <small class="text-muted-c fw-normal">comma separated</small></label>
              <input class="form-control js-csv-array" id="expTagsCsv" data-target="tags_json" placeholder="Laravel, Architecture, MySQL, Team Lead">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-accent btn-sm"><i class="fa-solid fa-floppy-disk me-2"></i>Save experience</button>
        </div>
      </form>
    </div>
  </div>
@endsection
