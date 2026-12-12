@extends('layouts.admin')

@section('title', 'New Post — Admin · khayrul.dev')
@section('page_title', 'New Post')

@section('content')
  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span><a href="{{ route('admin.posts.index') }}">Blog Posts</a><span>/</span>Create</div>
      <h1>Write Blog Post</h1>
      <p>Publish or schedule a new technical article.</p>
    </div>
    <div class="head-actions">
      <a href="{{ route('admin.posts.index') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-left me-2"></i>Back</a>
    </div>
  </div>

  <div class="a-card">
    <form class="admin-form js-api-form" data-action="{{ route('api.v1.admin.posts.store') }}" data-method="POST" data-redirect="{{ route('admin.posts.index') }}" novalidate>
      @include('admin.posts._form')
      <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-accent"><i class="fa-solid fa-floppy-disk me-2"></i>Save Post</button>
        <a href="{{ route('admin.posts.index') }}" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
@endsection
