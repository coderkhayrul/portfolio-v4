@extends('layouts.admin')

@section('title', 'Experience — Admin · khayrul.dev')
@section('page_title', 'Experience')

@section('content')
  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Experience</div>
      <h1>Work Experience</h1>
      <p>Manage career timeline entries shown on Home and About pages.</p>
    </div>
    <div class="head-actions">
      <button type="button" class="btn btn-accent js-open-create-modal" data-modal="#experienceModal" data-action="{{ route('api.v1.admin.experiences.store') }}" data-title="Add Experience">
        <i class="fa-solid fa-plus me-2"></i>Add Experience
      </button>
    </div>
  </div>

  <div class="a-card">
    <div class="table-responsive">
      <table class="table a-table">
        <thead><tr><th>Role &amp; Company</th><th>Period</th><th>Location</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          @forelse ($experiences as $exp)
            <tr>
              <td>
                <b class="d-block" style="color:var(--text)">{{ $exp->role }}</b>
                <small class="text-muted">{{ $exp->company }}</small>
              </td>
              <td class="mono">{{ $exp->period }}</td>
              <td>{{ $exp->location ?? '—' }}</td>
              <td><span class="badge-s {{ $exp->is_current ? 'ok' : 'muted' }}">{{ $exp->is_current ? 'Current' : 'Past' }}</span></td>
              <td class="text-end text-nowrap">
                <button type="button" class="act-btn js-open-edit-modal" data-modal="#experienceModal" data-action="{{ route('api.v1.admin.experiences.update', $exp) }}" data-method="PUT" data-title="Edit Experience" data-record='@json($exp)' title="Edit">
                  <i class="fa-regular fa-pen-to-square"></i>
                </button>
                <button type="button" class="act-btn danger js-api-delete" data-url="{{ route('api.v1.admin.experiences.destroy', $exp) }}" data-name="{{ $exp->company }}" title="Delete">
                  <i class="fa-regular fa-trash-can"></i>
                </button>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-muted py-4">No experience entries yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="modal fade" id="experienceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Experience</h5><button type="button" class="icon-btn" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button></div>
        <form class="admin-form js-api-form" data-reload="true" novalidate>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-6"><label class="form-label" for="expRole">Role *</label><input type="text" class="form-control" id="expRole" name="role" required></div>
              <div class="col-md-6"><label class="form-label" for="expCompany">Company *</label><input type="text" class="form-control" id="expCompany" name="company" required></div>
              <div class="col-md-4"><label class="form-label" for="expPeriod">Period *</label><input type="text" class="form-control" id="expPeriod" name="period" placeholder="2024 — Present" required></div>
              <div class="col-md-4"><label class="form-label" for="expLocation">Location</label><input type="text" class="form-control" id="expLocation" name="location" placeholder="Dhaka, Bangladesh"></div>
              <div class="col-md-2"><label class="form-label" for="expOrder">Order</label><input type="number" class="form-control" id="expOrder" name="sort_order" value="0" min="0"></div>
              <div class="col-md-2 d-flex align-items-end pb-2">
                <div class="form-check form-switch">
                  <input type="hidden" name="is_current" value="0">
                  <input class="form-check-input" type="checkbox" id="expCurrent" name="is_current" value="1">
                  <label class="form-check-label" for="expCurrent">Current</label>
                </div>
              </div>
              <div class="col-12"><label class="form-label" for="expDesc">Description</label><textarea class="form-control" id="expDesc" name="description" rows="3"></textarea></div>
              <div class="col-12"><label class="form-label" for="expTags">Tags (comma-separated)</label><input type="text" class="form-control js-csv-array" id="expTags" data-target="tags_json" placeholder="Laravel, Architecture, E-Commerce"></div>
            </div>
          </div>
          <div class="modal-footer"><button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-accent btn-sm">Save Experience</button></div>
        </form>
      </div>
    </div>
  </div>
@endsection
