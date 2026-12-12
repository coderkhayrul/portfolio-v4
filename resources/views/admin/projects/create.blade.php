@extends('layouts.admin')

@section('title', 'Add Project — Admin · khayrul.dev')
@section('page_title', 'Add Project')

@section('content')
      <div class="page-head">
        <div>
          <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span><a href="{{ route('admin.projects.index') }}">Projects</a><span>/</span>Create</div>
          <h1>Add new project</h1>
          <p>Create a portfolio case study with tech stack, metrics and gallery.</p>
        </div>
        <div class="head-actions">
          <a href="{{ route('admin.projects.index') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-left me-2"></i>Back</a>
          <button type="submit" form="contentForm" class="btn btn-accent"><i class="fa-solid fa-floppy-disk me-2"></i>Publish</button>
        </div>
      </div>

      @include('admin.projects._form')
@endsection
