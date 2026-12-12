@extends('layouts.admin')

@section('title', 'Edit Post — Admin · khayrul.dev')
@section('page_title', 'Edit Post')

@section('content')
  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span><a href="{{ route('admin.posts.index') }}">Blog Posts</a><span>/</span>Edit</div>
      <h1>Edit: {{ $post->title }}</h1>
      <p>Update article content, tags, SEO excerpt, and publish status.</p>
    </div>
    <div class="head-actions">
      <a href="{{ route('blog.show', $post->slug) }}" target="_blank" rel="noopener" class="btn btn-ghost"><i class="fa-regular fa-eye me-2"></i>Preview</a>
      <a href="{{ route('admin.posts.index') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-left me-2"></i>Back</a>
    </div>
  </div>

  <div class="a-card">
    <form class="admin-form js-api-form" data-action="{{ route('api.v1.admin.posts.update', $post) }}" data-method="PUT" data-redirect="{{ route('admin.posts.index') }}" novalidate>
      @include('admin.posts._form', ['post' => $post])
      <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-accent"><i class="fa-solid fa-floppy-disk me-2"></i>Update Post</button>
        <a href="{{ route('admin.posts.index') }}" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
@endsection
