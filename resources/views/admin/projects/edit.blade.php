@extends('layouts.admin')

@section('title', 'Edit Project — Admin · khayrul.dev')
@section('page_title', 'Edit Project')

@section('content')
  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span><a href="{{ route('admin.projects.index') }}">Projects</a><span>/</span>Edit</div>
      <h1>Edit: {{ $project->title }}</h1>
      <p>Update case study details, metrics, tech stack, and visibility.</p>
    </div>
    <div class="head-actions">
      <a href="{{ route('projects.show', $project->slug) }}" target="_blank" rel="noopener" class="btn btn-ghost"><i class="fa-regular fa-eye me-2"></i>Preview</a>
      <a href="{{ route('admin.projects.index') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-left me-2"></i>Back</a>
    </div>
  </div>

  <div class="a-card">
    <form class="admin-form js-api-form" data-action="{{ route('api.v1.admin.projects.update', $project) }}" data-method="PUT" data-redirect="{{ route('admin.projects.index') }}" novalidate>
      @include('admin.projects._form', ['project' => $project])
      <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-accent"><i class="fa-solid fa-floppy-disk me-2"></i>Update Project</button>
        <a href="{{ route('admin.projects.index') }}" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
@endsection
