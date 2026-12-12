@extends('layouts.admin')

@section('title', 'Pages — Admin · khayrul.dev')
@section('page_title', 'Pages')

@section('content')
  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Pages</div>
      <h1>Pages &amp; Sections</h1>
      <p>Manage titles, SEO metadata, and publication status for each public route.</p>
    </div>
  </div>

  <div class="row g-3 g-lg-4">
    @foreach ($pages as $page)
      <div class="col-md-6 col-xl-4">
        <div class="a-card h-100 d-flex flex-column">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <div>
              <h5 class="mb-0 fw-semibold">{{ $page->title }}</h5>
              <small class="mono text-muted">/{{ $page->slug === 'home' ? '' : $page->slug }}</small>
            </div>
            <span class="badge-s {{ $page->is_published ? 'ok' : 'muted' }}">{{ $page->is_published ? 'Published' : 'Hidden' }}</span>
          </div>
          <p class="small text-muted mb-3">{{ $page->meta_description }}</p>
          <div class="mt-auto d-flex justify-content-between align-items-center pt-2 border-top" style="border-color: var(--border) !important;">
            <span class="mono small text-muted">{{ Str::limit($page->meta_title ?? $page->title, 28) }}</span>
            <button
              type="button"
              class="btn btn-ghost btn-sm js-open-edit-modal"
              data-modal="#pageModal"
              data-action="{{ route('api.v1.admin.pages.update', $page) }}"
              data-method="PUT"
              data-record='@json($page)'
            ><i class="fa-regular fa-pen-to-square me-1"></i>Edit</button>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <div class="modal fade" id="pageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Page</h5>
          <button type="button" class="icon-btn" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form class="admin-form js-api-form" data-reload="true" novalidate>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label" for="pgTitle">Page Title *</label>
              <input type="text" class="form-control" id="pgTitle" name="title" required>
            </div>
            <div class="mb-3">
              <label class="form-label" for="pgMetaTitle">Meta Title</label>
              <input type="text" class="form-control" id="pgMetaTitle" name="meta_title">
            </div>
            <div class="mb-3">
              <label class="form-label" for="pgMetaDesc">Meta Description</label>
              <textarea class="form-control" id="pgMetaDesc" name="meta_description" rows="3"></textarea>
            </div>
            <div class="form-check form-switch">
              <input type="hidden" name="is_published" value="0">
              <input class="form-check-input" type="checkbox" id="pgPublished" name="is_published" value="1">
              <label class="form-check-label" for="pgPublished">Published</label>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-accent btn-sm">Save Changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection
