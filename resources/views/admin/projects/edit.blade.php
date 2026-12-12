@extends('layouts.admin')

@section('title', 'Edit Project — Admin · khayrul.dev')
@section('page_title', 'Edit Project')

@section('content')
      <div class="page-head">
        <div>
          <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span><a href="{{ route('admin.projects.index') }}">Projects</a><span>/</span>Edit</div>
          <h1>Edit: {{ $project->title }}</h1>
          <p>Last updated {{ $project->updated_at?->format('M d, Y') }} @if ($project->is_flagship) &middot; flagship case study @endif</p>
        </div>
        <div class="head-actions">
          <a href="{{ route('admin.projects.index') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-left me-2"></i>Back</a>
          @if ($project->status === 'published')
            <a href="{{ route('projects.show', $project->slug) }}" target="_blank" rel="noopener" class="btn btn-ghost"><i class="fa-regular fa-eye me-2"></i>Preview</a>
          @endif
          <button type="submit" form="contentForm" class="btn btn-accent"><i class="fa-solid fa-floppy-disk me-2"></i>Update</button>
        </div>
      </div>

      @include('admin.projects._form', ['project' => $project])
@endsection
