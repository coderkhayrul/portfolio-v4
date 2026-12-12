@extends('layouts.admin')

@section('title', 'Blog Posts — Admin · khayrul.dev')
@section('page_title', 'Blog Posts')

@section('content')
  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Blog Posts</div>
      <h1>Blog Posts</h1>
      <p>Write, schedule, and manage technical articles.</p>
    </div>
    <div class="head-actions">
      <a href="{{ route('admin.posts.create') }}" class="btn btn-accent"><i class="fa-solid fa-plus me-2"></i>New Post</a>
    </div>
  </div>

  <div class="a-card">
    <div class="table-responsive">
      <table class="table a-table">
        <thead>
          <tr>
            <th>Article</th>
            <th>Read Time</th>
            <th>Views</th>
            <th>Status</th>
            <th>Published</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($posts as $post)
            <tr data-row-id="post-{{ $post->id }}">
              <td>
                <div class="post-cell">
                  <img src="{{ asset($post->cover_image ?: 'assets/frontend/img/blog/service-repository-layer.svg') }}" alt="{{ $post->title }}" loading="lazy">
                  <div>
                    <a href="{{ route('admin.posts.edit', $post) }}">{{ $post->title }}</a>
                    <small>{{ $post->category?->name ?? 'General' }}</small>
                  </div>
                </div>
              </td>
              <td class="mono">{{ $post->read_time }} min</td>
              <td class="mono">{{ number_format($post->views_count) }}</td>
              <td>
                <span class="badge-s {{ $post->status === 'published' ? 'ok' : ($post->status === 'scheduled' ? 'warn' : 'muted') }}">{{ ucfirst($post->status) }}</span>
              </td>
              <td class="text-nowrap">{{ $post->published_at?->format('M d, Y') ?? '—' }}</td>
              <td class="text-end text-nowrap">
                <a href="{{ route('admin.posts.edit', $post) }}" class="act-btn" title="Edit"><i class="fa-regular fa-pen-to-square"></i></a>
                <a href="{{ route('blog.show', $post->slug) }}" target="_blank" rel="noopener" class="act-btn" title="View"><i class="fa-regular fa-eye"></i></a>
                <button type="button" class="act-btn danger js-api-delete" data-url="{{ route('api.v1.admin.posts.destroy', $post) }}" data-name="{{ $post->title }}" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="text-center text-muted py-4">No blog posts yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if ($posts->hasPages())
      <div class="mt-3">{{ $posts->links() }}</div>
    @endif
  </div>
@endsection
