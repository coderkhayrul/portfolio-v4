@extends('layouts.admin')

@section('title', 'Pages & Navigation — Admin · khayrul.dev')
@section('page_title', 'Pages')

@section('content')
@php
  $headerItems = $pages->where('show_in_header', true)->sortBy('header_order')->values();
@endphp

  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Pages</div>
      <h1>Pages &amp; Header Menu</h1>
      <p>Drag to reorder your live website navbar, toggle page sections, or create new custom pages.</p>
    </div>
    <div class="head-actions">
      <button type="button" class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#createCustomPageModal">
        <i class="fa-solid fa-plus me-2"></i>Create Custom Page
      </button>
    </div>
  </div>

  <!-- SECTION A: Drag-and-Drop Header Menu Bar -->
  <div class="a-card mb-4">
    <div class="card-head d-flex justify-content-between align-items-start gap-2 flex-wrap">
      <div>
        <h5><i class="fa-solid fa-bars-staggered text-accent me-2"></i>Header Navbar Order</h5>
        <small>Drag any row by the handle to change the exact left-to-right order in your live website header.</small>
      </div>
      <span class="badge-s ok"><i class="fa-solid fa-bolt me-1"></i>Auto-saves on drop</span>
    </div>

    <div id="headerMenuSortable" class="d-grid gap-2" data-reorder-url="{{ route('api.v1.admin.pages.reorder-header') }}">
      @forelse ($pages->sortBy('header_order') as $idx => $p)
        <div
          class="d-flex align-items-center justify-content-between gap-3 px-3 py-2 rounded-3 header-sort-item"
          data-id="{{ $p->id }}"
          style="background:var(--card-2);border:1px solid var(--border);cursor:grab;"
        >
          <div class="d-flex align-items-center gap-3 min-w-0">
            <span class="text-muted-c js-drag-handle" title="Drag to reorder"><i class="fa-solid fa-grip-vertical"></i></span>
            <span class="badge rounded-pill mono js-sort-pos" style="background:rgba(198,244,50,.14);color:var(--accent);min-width:34px;">#{{ $idx + 1 }}</span>
            <div class="min-w-0">
              <b class="d-block text-truncate">{{ $p->menu_label ?: $p->title }}</b>
              <small class="mono text-muted-c">{{ $p->resolvedUrl() }}</small>
            </div>
          </div>
          <div class="d-flex align-items-center gap-3 flex-shrink-0">
            <label class="switch-row m-0 p-0 border-0 bg-transparent d-flex align-items-center gap-2" title="Show in Header Navbar">
              <small class="text-muted-c d-none d-sm-inline">Header</small>
              <span class="form-switch-c sm">
                <input
                  type="checkbox"
                  class="js-page-toggle"
                  data-url="{{ route('api.v1.admin.pages.toggle', $p) }}"
                  data-field="show_in_header"
                  {{ $p->show_in_header ? 'checked' : '' }}
                ><span></span>
              </span>
            </label>
            <a href="{{ route('admin.pages.edit', $p) }}" class="btn btn-ghost btn-sm">
              <i class="fa-regular fa-pen-to-square me-1"></i>Edit
            </a>
          </div>
        </div>
      @empty
        <p class="text-muted-c small mb-0">No pages available yet.</p>
      @endforelse
    </div>
  </div>

  <!-- SECTION B: All Website Pages Table -->
  <div class="a-card p-0 overflow-hidden">
    <div class="list-toolbar">
      <div class="search-sm">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="search" id="pageListSearch" placeholder="Search pages…" aria-label="Search pages">
      </div>
      <span class="mono small text-muted-c ms-auto">{{ $pages->count() }} pages</span>
    </div>

    <div class="table-responsive-md">
      <table class="table a-table stack-table mb-0" id="pagesListTable">
        <thead>
          <tr>
            <th>Page</th>
            <th>Menu Label</th>
            <th>Order</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($pages as $p)
            <tr>
              <td data-label="Page">
                <div class="svc-cell">
                  <span class="svc-ico"><i class="{{ $p->icon ?: 'fa-solid fa-file-lines' }}"></i></span>
                  <div>
                    <b class="svc-name">{{ $p->title }} @if ($p->is_system_page)<span class="badge-s muted ms-1">System</span>@endif</b>
                    <small class="d-block text-muted-c">{{ $p->description ?: $p->resolvedUrl() }}</small>
                  </div>
                </div>
              </td>
              <td data-label="Menu Label">
                <span class="mono">{{ $p->menu_label ?: $p->title }}</span>
                <small class="d-block mono text-muted-c">{{ $p->resolvedUrl() }}</small>
              </td>
              <td data-label="Order"><span class="badge-s ok mono">#{{ $p->header_order ?: $loop->iteration }}</span></td>
              <td data-label="Status">
                <label class="form-switch-c sm mb-0" title="Toggle page active status">
                  <input
                    type="checkbox"
                    class="js-page-toggle"
                    data-url="{{ route('api.v1.admin.pages.toggle', $p) }}"
                    data-field="is_active"
                    {{ $p->is_active ? 'checked' : '' }}
                  ><span></span>
                </label>
              </td>
              <td class="text-end col-actions text-nowrap">
                <a href="{{ url($p->resolvedUrl()) }}" target="_blank" rel="noopener" class="act-btn" title="Open Live Page">
                  <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>
                <a href="{{ route('admin.pages.edit', $p) }}" class="btn btn-ghost btn-sm">
                  <i class="fa-regular fa-pen-to-square me-1"></i>Edit Page
                </a>
                @if (! $p->is_system_page)
                  <button
                    type="button"
                    class="act-btn danger js-api-delete"
                    data-url="{{ route('api.v1.admin.pages.destroy', $p) }}"
                    data-name="{{ $p->title }}"
                    title="Delete custom page"
                  >
                    <i class="fa-regular fa-trash-can"></i>
                  </button>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <!-- Create Custom Page Modal -->
  <div class="modal fade" id="createCustomPageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form
        class="modal-content js-api-form"
        id="createCustomPageForm"
        action="{{ route('api.v1.admin.pages.store') }}"
        data-action="{{ route('api.v1.admin.pages.store') }}"
        data-method="POST"
        data-reload="true"
        novalidate
      >
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Create Custom Page</h5>
          <button type="button" class="icon-btn ms-auto" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label" for="cpTitle">Page Title *</label>
              <input type="text" class="form-control" id="cpTitle" name="title" placeholder="e.g. Case Studies or Privacy Policy" required>
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="cpMenuLabel">Navbar Menu Label</label>
              <input type="text" class="form-control" id="cpMenuLabel" name="menu_label" placeholder="Short label in header">
            </div>
            <div class="col-md-6">
              <label class="form-label" for="cpSlug">URL Slug <small class="text-muted-c fw-normal">optional</small></label>
              <input type="text" class="form-control mono" id="cpSlug" name="slug" placeholder="auto-from-title">
            </div>
            <div class="col-12">
              <label class="form-label" for="cpDesc">Short Admin Description</label>
              <input type="text" class="form-control" id="cpDesc" name="description" placeholder="Brief note about what this page shows">
            </div>
            <div class="col-6">
              <label class="switch-row">
                <span><b>Show in Header</b></span>
                <span class="form-switch-c sm"><input type="hidden" name="show_in_header" value="0"><input type="checkbox" name="show_in_header" value="1"><span></span></span>
              </label>
            </div>
            <div class="col-6">
              <label class="switch-row">
                <span><b>Show in Footer</b></span>
                <span class="form-switch-c sm"><input type="hidden" name="show_in_footer" value="0"><input type="checkbox" name="show_in_footer" value="1" checked><span></span></span>
              </label>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-accent btn-sm"><i class="fa-solid fa-plus me-2"></i>Create Page</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
  <script src="{{ asset('assets/admin/js/modules/pages.js') }}"></script>
@endpush
