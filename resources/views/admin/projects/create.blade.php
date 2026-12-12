@extends('layouts.admin')

@section('title', 'New Project — Admin · khayrul.dev')
@section('page_title', 'New Project')

@section('content')
  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span><a href="{{ route('admin.projects.index') }}">Projects</a><span>/</span>Create</div>
      <h1>Create Project</h1>
      <p>Add a new portfolio case study or custom software showcase.</p>
    </div>
    <div class="head-actions">
      <a href="{{ route('admin.projects.index') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-left me-2"></i>Back</a>
    </div>
  </div>

  <div class="a-card">
    <form class="admin-form js-api-form" data-action="{{ route('api.v1.admin.projects.store') }}" data-method="POST" data-redirect="{{ route('admin.projects.index') }}" novalidate>
      @include('admin.projects._form')
      <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-accent"><i class="fa-solid fa-floppy-disk me-2"></i>Save Project</button>
        <a href="{{ route('admin.projects.index') }}" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
@endsection
