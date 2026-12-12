@extends('layouts.admin')

@section('title', 'Edit Post — Admin · khayrul.dev')
@section('page_title', 'Edit Post')

@section('content')
  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span><a href="{{ route('admin.posts.index') }}">Blog Posts</a><span>/</span>Edit</div>
      <h1>Edit post</h1>
      <p>
        {{ $post->published_at ? 'Published '.$post->published_at->format('M d, Y') : ucfirst($post->status) }}
        &middot; {{ number_format($post->views_count) }} views
        &middot; {{ $post->read_time }} min read
      </p>
    </div>
    <div class="head-actions">
      <a href="{{ route('admin.posts.index') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-left me-2"></i>Back</a>
      <a href="{{ route('blog.show', $post->slug) }}" target="_blank" rel="noopener" class="btn btn-ghost"><i class="fa-regular fa-eye me-2"></i>Preview</a>
      <button type="submit" form="contentForm" class="btn btn-accent"><i class="fa-solid fa-paper-plane me-2"></i>Update</button>
    </div>
  </div>

  @include('admin.posts._form', ['post' => $post])
@endsection
