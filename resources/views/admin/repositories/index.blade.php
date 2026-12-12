@extends('layouts.admin')

@section('title', 'GitHub Repos — Admin · khayrul.dev')
@section('page_title', 'GitHub Repos')

@section('content')
@php
  $githubUser = $settings['github_username'] ?? 'coderkhayrul';
  $maxRepos = (int) ($settings['github_max_repos'] ?? 6);
  $sortBy = $settings['github_sort_by'] ?? 'sort_order';
  $showStars = ($settings['github_show_stars'] ?? '1') !== '0';
  $autoSync = ($settings['github_auto_sync'] ?? '1') !== '0';
  $shownCount = $repositories->where('is_visible', true)->count();
@endphp

  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>GitHub Repos</div>
      <h1>GitHub Repositories</h1>
      <p>Choose which repositories appear in the "Open Source" section of your home page.</p>
    </div>
    <div class="head-actions">
      <a href="{{ route('home') }}#github" target="_blank" rel="noopener" class="btn btn-ghost"><i class="fa-regular fa-eye me-2"></i>Preview section</a>
      <button type="button" class="btn btn-accent js-open-repo-modal" data-action="{{ route('api.v1.admin.repositories.store') }}">
        <i class="fa-solid fa-plus me-2"></i>Add Repository
      </button>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-xl-4">
      <div class="side-sticky">
        <form
          class="a-card st-card js-api-form"
          id="ghForm"
          data-action="{{ route('api.v1.admin.repositories.sync') }}"
          data-method="POST"
          data-reload="true"
          novalidate
        >
          <div class="gh-head">
            <span class="gh-logo"><i class="fa-brands fa-github"></i></span>
            <div>
              <h5 class="m-0">GitHub account</h5>
              <small class="text-muted-c" id="ghStatus">{{ '@'.$githubUser }} &middot; {{ $repositories->count() }} synced</small>
            </div>
          </div>
          <label class="form-label mt-3" for="ghUser">Username <span class="req">*</span></label>
          <div class="input-group-c mb-3">
            <span><i class="fa-solid fa-at"></i></span>
            <input class="form-control" name="username" id="ghUser" value="{{ $githubUser }}" placeholder="e.g. coderkhayrul" autocomplete="off" required>
          </div>
          <div class="invalid-feedback"></div>
          <button type="submit" class="btn btn-accent w-100"><i class="fa-solid fa-rotate me-2"></i>Fetch repositories</button>
          <p class="form-help mb-0 mt-2"><i class="fa-solid fa-circle-info me-1"></i>Uses the public GitHub REST API — syncs stars, forks &amp; descriptions.</p>
        </form>

        <form
          class="a-card st-card js-api-form"
          id="ghDisplay"
          data-action="{{ route('api.v1.admin.settings.update') }}"
          data-method="PUT"
          novalidate
        >
          <div class="st-card-head"><h5>Display</h5><small>How the section looks on your site.</small></div>
          <div class="row g-3">
            <div class="col-6">
              <label class="form-label" for="ghMax">Max repos</label>
              <select class="form-select" id="ghMax" name="settings[github_max_repos]">
                @foreach ([3, 6, 9] as $num)
                  <option value="{{ $num }}" {{ $maxRepos === $num ? 'selected' : '' }}>{{ $num }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-6">
              <label class="form-label" for="ghSort">Sort by</label>
              <select class="form-select" id="ghSort" name="settings[github_sort_by]">
                <option value="sort_order" {{ $sortBy === 'sort_order' ? 'selected' : '' }}>My order</option>
                <option value="stars" {{ $sortBy === 'stars' ? 'selected' : '' }}>Most stars</option>
                <option value="updated" {{ $sortBy === 'updated' ? 'selected' : '' }}>Recently updated</option>
              </select>
            </div>
          </div>
          <label class="switch-row mt-3 mb-2">
            <span><b>Show stars &amp; forks</b></span>
            <span class="form-switch-c">
              <input type="hidden" name="settings[github_show_stars]" value="0">
              <input type="checkbox" class="js-bool-input" name="settings[github_show_stars]" value="1" {{ $showStars ? 'checked' : '' }}><span></span>
            </span>
          </label>
          <label class="switch-row mb-3">
            <span><b>Auto-sync daily</b><small>Keep descriptions and stars fresh</small></span>
            <span class="form-switch-c">
              <input type="hidden" name="settings[github_auto_sync]" value="0">
              <input type="checkbox" class="js-bool-input" name="settings[github_auto_sync]" value="1" {{ $autoSync ? 'checked' : '' }}><span></span>
            </span>
          </label>
          <button type="submit" class="btn btn-ghost w-100"><i class="fa-solid fa-floppy-disk me-2"></i>Save display settings</button>
        </form>
      </div>
    </div>

    <div class="col-xl-8">
      <div class="a-card p-0 overflow-hidden">
        <div class="list-toolbar">
          <div class="search-sm">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="search" id="repoSearch" placeholder="Search repositories…" aria-label="Search repositories">
          </div>
          <div class="seg" id="repoFilter">
            <button type="button" class="active" data-f="all">All</button>
            <button type="button" data-f="shown">Shown</button>
            <button type="button" data-f="hidden">Hidden</button>
          </div>
          <span class="ms-auto shown-count"><b id="shownCount">{{ $shownCount }}</b> / <span id="maxCount">{{ $maxRepos }}</span> shown on site</span>
        </div>

        <div class="repo-list" id="repoList">
          @forelse ($repositories as $repo)
            @php
              $basePayload = [
                'name' => $repo->name,
                'description' => $repo->description,
                'language' => $repo->language,
                'language_color' => $repo->language_color,
                'stars' => $repo->stars,
                'forks' => $repo->forks,
                'repo_url' => $repo->repo_url,
                'is_featured' => $repo->is_featured,
                'is_visible' => $repo->is_visible,
                'sort_order' => $repo->sort_order,
              ];
            @endphp
            <div class="repo-row {{ $repo->is_visible ? '' : 'off' }}" data-visible="{{ $repo->is_visible ? '1' : '0' }}">
              <span class="mono small text-muted-c">#{{ $repo->sort_order }}</span>
              <span class="repo-ico"><i class="fa-regular fa-folder"></i></span>
              <div class="repo-info">
                <a href="{{ $repo->repo_url ?: '#' }}" target="_blank" rel="noopener" class="repo-name">{{ $repo->name }}</a>
                <p>{{ $repo->description ?: 'No description provided.' }}</p>
                <div class="repo-meta">
                  @if ($repo->language)
                    <span><i class="lang-dot" style="background:{{ $repo->language_color ?: '#777bb4' }}"></i>{{ $repo->language }}</span>
                  @endif
                  <span><i class="fa-regular fa-star"></i>{{ number_format($repo->stars) }}</span>
                  <span><i class="fa-solid fa-code-fork"></i>{{ number_format($repo->forks) }}</span>
                  @if ($repo->repo_updated_at)
                    <span>Updated {{ $repo->repo_updated_at->diffForHumans() }}</span>
                  @endif
                </div>
              </div>
              <button
                type="button"
                class="act-btn feat-btn js-toggle-repo-attr {{ $repo->is_featured ? 'on' : '' }}"
                data-url="{{ route('api.v1.admin.repositories.update', $repo) }}"
                data-field="is_featured"
                data-payload='@json($basePayload)'
                title="Pin as featured"
              ><i class="{{ $repo->is_featured ? 'fa-solid' : 'fa-regular' }} fa-star"></i></button>
              <label class="show-sw" title="Show on website">
                <span class="mono small">Show</span>
                <span class="form-switch-c sm">
                  <input
                    type="checkbox"
                    class="js-show js-toggle-repo-attr"
                    data-url="{{ route('api.v1.admin.repositories.update', $repo) }}"
                    data-field="is_visible"
                    data-payload='@json($basePayload)'
                    {{ $repo->is_visible ? 'checked' : '' }}
                  ><span></span>
                </span>
              </label>
              <button
                type="button"
                class="act-btn js-open-repo-modal"
                data-action="{{ route('api.v1.admin.repositories.update', $repo) }}"
                data-record='@json($repo)'
                title="Edit"
              ><i class="fa-regular fa-pen-to-square"></i></button>
              <button
                type="button"
                class="act-btn danger js-api-delete"
                data-url="{{ route('api.v1.admin.repositories.destroy', $repo) }}"
                data-name="{{ $repo->name }}"
                title="Delete"
              ><i class="fa-regular fa-trash-can"></i></button>
            </div>
          @empty
            <div class="text-center py-5 text-muted-c">No repositories yet. Add one manually or fetch from GitHub.</div>
          @endforelse
        </div>

        <div class="empty-row" id="repoEmpty" style="display:none;"><i class="fa-brands fa-github"></i>No repositories found.</div>
        <div class="list-foot"><span class="mono text-muted-c"><i class="fa-solid fa-star me-2"></i>Starred repos appear first in the Open Source section.</span></div>
      </div>
    </div>
  </div>

  <!-- Repository Modal -->
  <div class="modal fade" id="repoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form class="modal-content js-api-form" id="repoForm" data-reload="true" novalidate>
        <div class="modal-header">
          <h5 class="modal-title"><span class="js-modal-title">Add repository</span></h5>
          <button type="button" class="icon-btn" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label" for="rpName">Repository name <span class="req">*</span></label>
              <input class="form-control" id="rpName" name="name" required>
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="rpUrl">GitHub URL</label>
              <input type="url" class="form-control mono" id="rpUrl" name="repo_url" placeholder="https://github.com/coderkhayrul/…">
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-4">
              <label class="form-label" for="rpLang">Language</label>
              <input class="form-control" id="rpLang" name="language" placeholder="PHP">
            </div>
            <div class="col-md-4">
              <label class="form-label" for="rpColor">Dot color</label>
              <input type="color" class="form-control form-control-color w-100" id="rpColor" name="language_color" value="#777bb4">
            </div>
            <div class="col-md-4">
              <label class="form-label" for="rpOrder">Order</label>
              <input type="number" class="form-control" id="rpOrder" name="sort_order" value="1" min="0">
            </div>
            <div class="col-md-6">
              <label class="form-label" for="rpStars">Stars</label>
              <input type="number" class="form-control" id="rpStars" name="stars" value="0" min="0">
            </div>
            <div class="col-md-6">
              <label class="form-label" for="rpForks">Forks</label>
              <input type="number" class="form-control" id="rpForks" name="forks" value="0" min="0">
            </div>
            <div class="col-12">
              <label class="form-label" for="rpDesc">Description</label>
              <textarea class="form-control" id="rpDesc" name="description" rows="2"></textarea>
            </div>
            <div class="col-6">
              <label class="switch-row py-2">
                <span><b>Featured</b></span>
                <span class="form-switch-c">
                  <input type="hidden" name="is_featured" value="0">
                  <input type="checkbox" class="js-bool-input" id="rpFeaturedSwitch" name="is_featured" value="1"><span></span>
                </span>
              </label>
            </div>
            <div class="col-6">
              <label class="switch-row py-2">
                <span><b>Show on site</b></span>
                <span class="form-switch-c">
                  <input type="hidden" name="is_visible" value="0">
                  <input type="checkbox" class="js-bool-input" id="rpVisibleSwitch" name="is_visible" value="1" checked><span></span>
                </span>
              </label>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-accent btn-sm"><i class="fa-solid fa-floppy-disk me-2"></i>Save repository</button>
        </div>
      </form>
    </div>
  </div>
@endsection
