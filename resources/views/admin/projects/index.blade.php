@extends('layouts.admin')

@section('title', 'Projects — Admin · khayrul.dev')
@section('page_title', 'Projects')

@section('content')
  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Projects</div>
      <h1>Portfolio Projects</h1>
      <p>Manage case studies, flagship highlights, tech stacks, and publication status.</p>
    </div>
    <div class="head-actions">
      <a href="{{ route('admin.projects.create') }}" class="btn btn-accent"><i class="fa-solid fa-plus me-2"></i>New Project</a>
    </div>
  </div>

  <div class="a-card">
    <div class="table-responsive">
      <table class="table a-table">
        <thead>
          <tr>
            <th>Project</th>
            <th>Category</th>
            <th>Year</th>
            <th>Flags</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($projects as $project)
            <tr data-row-id="project-{{ $project->id }}">
              <td>
                <div class="post-cell">
                  <img src="{{ asset($project->thumbnail ?: 'assets/frontend/img/projects/multi-vendor-marketplace.svg') }}" alt="{{ $project->title }}" loading="lazy">
                  <div>
                    <a href="{{ route('admin.projects.edit', $project) }}">{{ $project->title }}</a>
                    <small>{{ $project->slug }}</small>
                  </div>
                </div>
              </td>
              <td>{{ $project->category?->name ?? 'Uncategorized' }}</td>
              <td class="mono">{{ $project->year ?? '—' }}</td>
              <td>
                @if ($project->is_flagship)
                  <span class="badge-s ok me-1">Flagship</span>
                @endif
                @if ($project->is_featured)
                  <span class="badge-s warn">Featured</span>
                @endif
              </td>
              <td>
                <span class="badge-s {{ $project->status === 'published' ? 'ok' : 'muted' }}">{{ ucfirst($project->status) }}</span>
              </td>
              <td class="text-end text-nowrap">
                <a href="{{ route('admin.projects.edit', $project) }}" class="act-btn" title="Edit"><i class="fa-regular fa-pen-to-square"></i></a>
                <a href="{{ route('projects.show', $project->slug) }}" target="_blank" rel="noopener" class="act-btn" title="View"><i class="fa-regular fa-eye"></i></a>
                <button type="button" class="act-btn danger js-api-delete" data-url="{{ route('api.v1.admin.projects.destroy', $project) }}" data-name="{{ $project->title }}" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="text-center text-muted py-4">No projects found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if ($projects->hasPages())
      <div class="mt-3">{{ $projects->links() }}</div>
    @endif
  </div>
@endsection
