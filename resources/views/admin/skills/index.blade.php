@extends('layouts.admin')

@section('title', 'Skills — Admin · khayrul.dev')
@section('page_title', 'Skills')

@section('content')
  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Skills</div>
      <h1>Skills &amp; Toolkit</h1>
      <p>Manage frontend, backend, and server technologies shown in the interactive terminal.</p>
    </div>
    <div class="head-actions">
      <button type="button" class="btn btn-accent js-open-create-modal" data-modal="#skillModal" data-action="{{ route('api.v1.admin.skills.store') }}" data-title="Add Skill">
        <i class="fa-solid fa-plus me-2"></i>Add Skill
      </button>
    </div>
  </div>

  <div class="a-card">
    <div class="table-responsive">
      <table class="table a-table">
        <thead><tr><th>Skill</th><th>Group</th><th>Proficiency</th><th>Primary</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          @forelse ($skills as $skill)
            <tr>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <i class="{{ $skill->icon_class ?: 'fa-solid fa-code' }}" style="color: {{ $skill->icon_color ?: 'var(--accent-ink)' }}"></i>
                  <b style="color:var(--text)">{{ $skill->name }}</b>
                </div>
              </td>
              <td><span class="tag-s">{{ $skill->group }}</span></td>
              <td style="min-width:140px;">
                <div class="d-flex align-items-center gap-2">
                  <div class="tp-bar flex-grow-1"><div style="width:{{ $skill->proficiency }}%"></div></div>
                  <span class="mono small">{{ $skill->proficiency }}%</span>
                </div>
              </td>
              <td>{!! $skill->is_primary ? '<span class="badge-s ok">Primary</span>' : '<span class="text-muted small">Standard</span>' !!}</td>
              <td class="text-end text-nowrap">
                <button type="button" class="act-btn js-open-edit-modal" data-modal="#skillModal" data-action="{{ route('api.v1.admin.skills.update', $skill) }}" data-method="PUT" data-title="Edit Skill" data-record='@json($skill)' title="Edit">
                  <i class="fa-regular fa-pen-to-square"></i>
                </button>
                <button type="button" class="act-btn danger js-api-delete" data-url="{{ route('api.v1.admin.skills.destroy', $skill) }}" data-name="{{ $skill->name }}" title="Delete">
                  <i class="fa-regular fa-trash-can"></i>
                </button>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-muted py-4">No skills added yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="modal fade" id="skillModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Skill</h5><button type="button" class="icon-btn" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button></div>
        <form class="admin-form js-api-form" data-reload="true" novalidate>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-6"><label class="form-label" for="skName">Name *</label><input type="text" class="form-control" id="skName" name="name" required></div>
              <div class="col-md-6">
                <label class="form-label" for="skGroup">Group *</label>
                <select class="form-select" id="skGroup" name="group" required>
                  <option value="frontend">Frontend</option>
                  <option value="backend">Backend</option>
                  <option value="server">Server</option>
                </select>
              </div>
              <div class="col-md-6"><label class="form-label" for="skIcon">Icon Class</label><input type="text" class="form-control mono" id="skIcon" name="icon_class" placeholder="fa-brands fa-laravel"></div>
              <div class="col-md-6"><label class="form-label" for="skColor">Icon Color</label><input type="text" class="form-control mono" id="skColor" name="icon_color" placeholder="#ff2d20"></div>
              <div class="col-md-4"><label class="form-label" for="skProf">Proficiency (%) *</label><input type="number" class="form-control" id="skProf" name="proficiency" value="85" min="1" max="100" required></div>
              <div class="col-md-4"><label class="form-label" for="skOrder">Sort Order</label><input type="number" class="form-control" id="skOrder" name="sort_order" value="0" min="0"></div>
              <div class="col-md-4 d-flex align-items-end pb-2">
                <div class="form-check form-switch">
                  <input type="hidden" name="is_primary" value="0">
                  <input class="form-check-input" type="checkbox" id="skPrimary" name="is_primary" value="1">
                  <label class="form-check-label" for="skPrimary">Primary</label>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer"><button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-accent btn-sm">Save Skill</button></div>
        </form>
      </div>
    </div>
  </div>
@endsection
