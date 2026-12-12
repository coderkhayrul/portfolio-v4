@extends('layouts.admin')

@section('title', 'GitHub Repos — Admin · khayrul.dev')
@section('page_title', 'GitHub Repos')

@section('content')
  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>GitHub Repos</div>
      <h1>GitHub Repositories</h1>
      <p>Manage open-source repositories highlighted on the portfolio.</p>
    </div>
    <div class="head-actions">
      <button type="button" class="btn btn-accent js-open-create-modal" data-modal="#repoModal" data-action="{{ route('api.v1.admin.repositories.store') }}" data-title="Add Repository">
        <i class="fa-solid fa-plus me-2"></i>Add Repository
      </button>
    </div>
  </div>

  <div class="a-card">
    <div class="table-responsive">
      <table class="table a-table">
        <thead><tr><th>Repository</th><th>Language</th><th>Stars / Forks</th><th>Featured</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          @forelse ($repositories as $repo)
            <tr>
              <td>
                <b class="d-block" style="color:var(--text)">{{ $repo->name }}</b>
                <small class="text-muted">{{ Str::limit($repo->description, 75) }}</small>
              </td>
              <td><span class="tag-s">{{ $repo->language ?? '—' }}</span></td>
              <td class="mono small"><i class="fa-regular fa-star me-1"></i>{{ $repo->stars }} &middot; <i class="fa-solid fa-code-fork me-1"></i>{{ $repo->forks }}</td>
              <td><span class="badge-s {{ $repo->is_featured ? 'ok' : 'muted' }}">{{ $repo->is_featured ? 'Featured' : 'Hidden' }}</span></td>
              <td class="text-end text-nowrap">
                @if ($repo->repo_url)
                  <a href="{{ $repo->repo_url }}" target="_blank" rel="noopener" class="act-btn" title="Open on GitHub"><i class="fa-brands fa-github"></i></a>
                @endif
                <button type="button" class="act-btn js-open-edit-modal" data-modal="#repoModal" data-action="{{ route('api.v1.admin.repositories.update', $repo) }}" data-method="PUT" data-title="Edit Repository" data-record='@json($repo)' title="Edit">
                  <i class="fa-regular fa-pen-to-square"></i>
                </button>
                <button type="button" class="act-btn danger js-api-delete" data-url="{{ route('api.v1.admin.repositories.destroy', $repo) }}" data-name="{{ $repo->name }}" title="Delete">
                  <i class="fa-regular fa-trash-can"></i>
                </button>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-muted py-4">No repositories found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="modal fade" id="repoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Repository</h5><button type="button" class="icon-btn" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button></div>
        <form class="admin-form js-api-form" data-reload="true" novalidate>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-6"><label class="form-label" for="rpName">Repository Name *</label><input type="text" class="form-control" id="rpName" name="name" required></div>
              <div class="col-md-6"><label class="form-label" for="rpUrl">GitHub URL</label><input type="url" class="form-control" id="rpUrl" name="repo_url" placeholder="https://github.com/coderkhayrul/..."></div>
              <div class="col-md-4"><label class="form-label" for="rpLang">Language</label><input type="text" class="form-control" id="rpLang" name="language" placeholder="PHP"></div>
              <div class="col-md-4"><label class="form-label" for="rpColor">Color</label><input type="text" class="form-control mono" id="rpColor" name="language_color" placeholder="#777bb4"></div>
              <div class="col-md-4"><label class="form-label" for="rpOrder">Sort Order</label><input type="number" class="form-control" id="rpOrder" name="sort_order" value="0" min="0"></div>
              <div class="col-md-4"><label class="form-label" for="rpStars">Stars</label><input type="number" class="form-control" id="rpStars" name="stars" value="0" min="0"></div>
              <div class="col-md-4"><label class="form-label" for="rpForks">Forks</label><input type="number" class="form-control" id="rpForks" name="forks" value="0" min="0"></div>
              <div class="col-md-4 d-flex align-items-end pb-2">
                <div class="form-check form-switch">
                  <input type="hidden" name="is_featured" value="0">
                  <input class="form-check-input" type="checkbox" id="rpFeatured" name="is_featured" value="1" checked>
                  <label class="form-check-label" for="rpFeatured">Featured</label>
                </div>
              </div>
              <div class="col-12"><label class="form-label" for="rpDesc">Description</label><textarea class="form-control" id="rpDesc" name="description" rows="2"></textarea></div>
            </div>
          </div>
          <div class="modal-footer"><button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-accent btn-sm">Save Repository</button></div>
        </form>
      </div>
    </div>
  </div>
@endsection
