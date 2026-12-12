@extends('layouts.admin')

@section('title', 'Services — Admin · khayrul.dev')
@section('page_title', 'Services')

@section('content')
  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Services</div>
      <h1>Services</h1>
      <p>Manage service offerings, starting price labels, and feature lists.</p>
    </div>
    <div class="head-actions">
      <button type="button" class="btn btn-accent js-open-create-modal" data-modal="#serviceModal" data-action="{{ route('api.v1.admin.services.store') }}" data-title="Add Service">
        <i class="fa-solid fa-plus me-2"></i>New Service
      </button>
    </div>
  </div>

  <div class="a-card">
    <div class="table-responsive">
      <table class="table a-table">
        <thead>
          <tr>
            <th>Service</th>
            <th>Price</th>
            <th>Order</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($services as $service)
            <tr>
              <td>
                <div class="d-flex align-items-center gap-3">
                  <span class="stat-icon lime"><i class="{{ $service->icon }}"></i></span>
                  <div>
                    <b class="d-block" style="color:var(--text)">{{ $service->title }}</b>
                    <small class="text-muted">{{ Str::limit($service->short_desc, 75) }}</small>
                  </div>
                </div>
              </td>
              <td class="mono">{{ $service->price_label ?? '—' }}</td>
              <td class="mono">{{ $service->sort_order }}</td>
              <td>
                <span class="badge-s {{ $service->is_active ? 'ok' : 'muted' }}">{{ $service->is_active ? 'Active' : 'Inactive' }}</span>
              </td>
              <td class="text-end text-nowrap">
                <button type="button" class="act-btn js-open-edit-modal" data-modal="#serviceModal" data-action="{{ route('api.v1.admin.services.update', $service) }}" data-method="PUT" data-title="Edit Service" data-record='@json($service)' title="Edit">
                  <i class="fa-regular fa-pen-to-square"></i>
                </button>
                <button type="button" class="act-btn danger js-api-delete" data-url="{{ route('api.v1.admin.services.destroy', $service) }}" data-name="{{ $service->title }}" title="Delete">
                  <i class="fa-regular fa-trash-can"></i>
                </button>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-muted py-4">No services yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="modal fade" id="serviceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Service</h5>
          <button type="button" class="icon-btn" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form class="admin-form js-api-form" data-reload="true" novalidate>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label" for="svcTitle">Title *</label>
                <input type="text" class="form-control" id="svcTitle" name="title" required>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="svcIcon">Font Awesome Icon *</label>
                <input type="text" class="form-control mono" id="svcIcon" name="icon" value="fa-solid fa-code" required>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="svcPrice">Starting Price Label</label>
                <input type="text" class="form-control" id="svcPrice" name="price_label" placeholder="$400">
              </div>
              <div class="col-md-3">
                <label class="form-label" for="svcOrder">Sort Order</label>
                <input type="number" class="form-control" id="svcOrder" name="sort_order" value="0" min="0">
              </div>
              <div class="col-md-3 d-flex align-items-end pb-2">
                <div class="form-check form-switch">
                  <input type="hidden" name="is_active" value="0">
                  <input class="form-check-input" type="checkbox" id="svcActive" name="is_active" value="1" checked>
                  <label class="form-check-label" for="svcActive">Active</label>
                </div>
              </div>
              <div class="col-12">
                <label class="form-label" for="svcShort">Short Description *</label>
                <textarea class="form-control" id="svcShort" name="short_desc" rows="2" required></textarea>
              </div>
              <div class="col-12">
                <label class="form-label" for="svcFull">Full Description</label>
                <textarea class="form-control" id="svcFull" name="full_desc" rows="3"></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-accent btn-sm">Save Service</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection
