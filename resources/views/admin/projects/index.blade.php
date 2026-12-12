@extends('layouts.admin')

@section('title', 'Projects — Admin · khayrul.dev')
@section('page_title', 'Projects')

@section('content')
      <div class="page-head">
        <div>
          <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Projects</div>
          <h1>Projects</h1>
          <p>Your portfolio work &mdash; case studies, screenshots and results.</p>
        </div>
        <div class="head-actions">
          <a href="{{ route('admin.projects.create') }}" class="btn btn-accent"><i class="fa-solid fa-folder-plus me-2"></i>Add Project</a>
        </div>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3"><div class="a-card mini-stat h-100"><span class="stat-icon lime"><i class="fa-solid fa-folder-open"></i></span><div><b>{{ $stats['total'] ?? $projects->total() }}</b><small>Total projects</small></div></div></div>
        <div class="col-6 col-lg-3"><div class="a-card mini-stat h-100"><span class="stat-icon sky"><i class="fa-solid fa-circle-check"></i></span><div><b>{{ $stats['published'] ?? 0 }}</b><small>Published</small></div></div></div>
        <div class="col-6 col-lg-3"><div class="a-card mini-stat h-100"><span class="stat-icon violet"><i class="fa-solid fa-house"></i></span><div><b data-home-count>{{ $stats['on_home'] ?? 0 }}</b><small>On home page</small></div></div></div>
        <div class="col-6 col-lg-3"><div class="a-card mini-stat h-100"><span class="stat-icon amber"><i class="fa-solid fa-star"></i></span><div><b>{{ $stats['featured'] ?? 0 }}</b><small>Featured</small></div></div></div>
      </div>

      <div class="a-card p-0 overflow-hidden">
        <div class="list-toolbar">
          <div class="seg" id="postTabs">
            <button type="button" class="active" data-f="all">All</button>
            <button type="button" data-f="published">Published</button>
            <button type="button" data-f="draft">Drafts</button>
            <button type="button" data-f="archived">Archived</button>
          </div>
          <div class="search-sm"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="listSearch" placeholder="Search projects or clients…" aria-label="Search projects"></div>
          <select class="form-select form-select-sm sel-sm" id="listCat" aria-label="Category">
            <option value="all">All categories</option>
            @foreach ($categories as $category)
              <option value="{{ strtolower($category->name) }}">{{ $category->name }}</option>
            @endforeach
          </select>
        </div>

        <div class="table-responsive-md">
          <table class="table a-table stack-table js-list-table" data-kind="project">
            <thead>
              <tr>
                <th>Project</th>
                <th>Client</th>
                <th>Year</th>
                <th>Status</th>
                <th>Flagship / Featured</th>
                <th>On home</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($projects as $project)
                @php
                  $catName = $project->category?->name ?? 'General';
                  $basePayload = [
                    'title' => $project->title,
                    'summary' => $project->summary,
                    'status' => $project->status,
                  ];
                @endphp
                <tr data-status="{{ $project->status }}" data-cat="{{ strtolower($catName) }}">
                  <td class="td-main">
                    <div class="post-cell">
                      <img src="{{ asset($project->thumbnail ?: 'assets/frontend/img/projects/multi-vendor-marketplace.svg') }}" alt="{{ $project->title }}" loading="lazy">
                      <div>
                        <a href="{{ route('admin.projects.edit', $project) }}" class="p-title">{{ $project->title }}</a>
                        <small>{{ $catName }}</small>
                      </div>
                    </div>
                  </td>
                  <td data-label="Client">{{ $project->client ?: '—' }}</td>
                  <td data-label="Year" class="mono">{{ $project->year ?: '—' }}</td>
                  <td data-label="Status">
                    <span class="badge-s {{ $project->status === 'published' ? 'ok' : ($project->status === 'draft' ? 'warn' : 'muted') }}">
                      {{ ucfirst($project->status) }}
                    </span>
                  </td>
                  <td data-label="Flagship / Featured">
                    <div class="d-flex align-items-center gap-1">
                      <button
                        type="button"
                        class="act-btn feat-btn js-toggle-project-flag {{ $project->is_flagship ? 'on' : '' }}"
                        data-url="{{ route('api.v1.admin.projects.update', $project) }}"
                        data-field="is_flagship"
                        data-val="{{ $project->is_flagship ? '1' : '0' }}"
                        data-payload='@json($basePayload)'
                        title="Toggle flagship case study"
                      ><i class="{{ $project->is_flagship ? 'fa-solid' : 'fa-regular' }} fa-star"></i></button>
                      @if ($project->is_flagship)
                        <span class="badge-s ok">Flagship</span>
                      @elseif ($project->is_featured)
                        <span class="badge-s warn">Featured</span>
                      @endif
                    </div>
                  </td>
                  <td data-label="On home">
                    <label class="form-switch-c sm" title="Show on home page">
                      <input
                        type="checkbox"
                        class="js-toggle-project-switch"
                        data-url="{{ route('api.v1.admin.projects.update', $project) }}"
                        data-field="show_home"
                        data-payload='@json($basePayload)'
                        {{ $project->show_home ? 'checked' : '' }}
                        aria-label="Show on home page"
                      >
                      <span></span>
                    </label>
                  </td>
                  <td class="text-end text-nowrap col-actions">
                    <a href="{{ route('admin.projects.edit', $project) }}" class="act-btn" title="Edit"><i class="fa-regular fa-pen-to-square"></i></a>
                    @if ($project->status === 'published')
                      <a href="{{ route('projects.show', $project->slug) }}" target="_blank" rel="noopener" class="act-btn" title="View"><i class="fa-regular fa-eye"></i></a>
                    @endif
                    <button type="button" class="act-btn danger js-api-delete" data-url="{{ route('api.v1.admin.projects.destroy', $project) }}" data-name="{{ $project->title }}" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
                  </td>
                </tr>
              @empty
                <tr><td colspan="7" class="text-center text-muted-c py-4">No projects found.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="empty-row" id="listEmpty" style="display:none;"><i class="fa-regular fa-folder-open"></i>No projects match your filter.</div>

        @if ($projects->hasPages())
          <div class="p-3 border-top border-secondary border-opacity-10">
            {{ $projects->links() }}
          </div>
        @endif
      </div>
@endsection
