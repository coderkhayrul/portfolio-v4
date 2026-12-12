@extends('layouts.admin')

@section('title', 'New Post — Admin · khayrul.dev')
@section('page_title', 'New Post')

@section('content')
  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span><a href="{{ route('admin.posts.index') }}">Blog Posts</a><span>/</span>New</div>
      <h1>Write a new post</h1>
      <p>Write in Markdown — use the toolbar or switch to Preview to see how it looks.</p>
    </div>
    <div class="head-actions">
      <a href="{{ route('admin.posts.index') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-left me-2"></i>Back</a>
      <button type="submit" form="contentForm" class="btn btn-accent"><i class="fa-solid fa-paper-plane me-2"></i>Publish</button>
    </div>
  </div>

  @include('admin.posts._form')
@endsection
