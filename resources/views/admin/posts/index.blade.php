@extends('layouts.admin')

@section('title', 'Blog Posts — Admin · khayrul.dev')
@section('page_title', 'Blog Posts')

@section('content')
@php
  $viewsFormatted = $stats['total_views'] >= 1000
    ? number_format($stats['total_views'] / 1000, 1).'k'
    : number_format($stats['total_views']);
@endphp

  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Blog Posts</div>
      <h1>Blog Posts</h1>
      <p>Write, schedule and manage the articles on your blog.</p>
    </div>
    <div class="head-actions">
      <a href="{{ route('admin.posts.create') }}" class="btn btn-accent"><i class="fa-solid fa-pen-nib me-2"></i>Write a Post</a>
    </div>
  </div>

  <!-- KPI Stats -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="a-card mini-stat h-100"><span class="stat-icon lime"><i class="fa-solid fa-circle-check"></i></span><div><b>{{ $stats['published'] }}</b><small>Published</small></div></div></div>
    <div class="col-6 col-lg-3"><div class="a-card mini-stat h-100"><span class="stat-icon sky"><i class="fa-solid fa-file-pen"></i></span><div><b>{{ $stats['draft'] }}</b><small>Drafts</small></div></div></div>
    <div class="col-6 col-lg-3"><div class="a-card mini-stat h-100"><span class="stat-icon amber"><i class="fa-solid fa-calendar-check"></i></span><div><b>{{ $stats['scheduled'] }}</b><small>Scheduled</small></div></div></div>
    <div class="col-6 col-lg-3"><div class="a-card mini-stat h-100"><span class="stat-icon violet"><i class="fa-solid fa-eye"></i></span><div><b>{{ $viewsFormatted }}</b><small>Total views</small></div></div></div>
  </div>

  <div class="a-card p-0 overflow-hidden">
    <div class="list-toolbar">
      <div class="seg" id="postTabs">
        <button type="button" class="active" data-f="all">All <span class="cnt-s">{{ $stats['total'] }}</span></button>
        <button type="button" data-f="published">Published <span class="cnt-s">{{ $stats['published'] }}</span></button>
        <button type="button" data-f="draft">Drafts <span class="cnt-s">{{ $stats['draft'] }}</span></button>
        <button type="button" data-f="scheduled">Scheduled <span class="cnt-s">{{ $stats['scheduled'] }}</span></button>
      </div>
      <div class="search-sm">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="search" id="listSearch" placeholder="Search posts…" aria-label="Search posts">
      </div>
      <select class="form-select form-select-sm sel-sm" id="listCat" aria-label="Category">
        <option value="all">All categories</option>
        @foreach ($categories as $cat)
          <option value="{{ $cat->id }}">{{ $cat->name }}</option>
        @endforeach
      </select>
      <div class="bulk-bar w-100" id="listBulk" data-url="{{ route('api.v1.admin.posts.bulk') }}">
        <span class="mono"><b id="listBulkCount">0</b> selected</span>
        <button type="button" class="btn btn-ghost btn-sm" data-bulk="published">Publish</button>
        <button type="button" class="btn btn-ghost btn-sm" data-bulk="draft">Move to drafts</button>
        <button type="button" class="btn btn-danger-c btn-sm ms-auto" data-bulk="delete"><i class="fa-regular fa-trash-can me-1"></i>Delete</button>
      </div>
    </div>

    <div class="table-responsive-md">
      <table class="table a-table stack-table js-list-table mb-0" data-kind="post">
        <thead>
          <tr>
            <th class="col-check"><label class="check-c"><input type="checkbox" class="js-check-all" aria-label="Select all"><span></span></label></th>
            <th>Post</th>
            <th>Status</th>
            <th>Views</th>
            <th>Comments</th>
            <th>Date</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($posts as $post)
            @php
              $cover = $post->cover_image ?: 'assets/frontend/img/blog/service-repository-layer.svg';
              $badgeClass = $post->status === 'published' ? 'ok' : ($post->status === 'scheduled' ? 'warn' : 'muted');
            @endphp
            <tr data-status="{{ $post->status }}" data-cat-id="{{ $post->category_id ?? '' }}">
              <td class="col-check">
                <label class="check-c"><input type="checkbox" class="row-check" value="{{ $post->id }}" aria-label="Select post"><span></span></label>
              </td>
              <td class="td-main">
                <div class="post-cell">
                  <img src="{{ asset($cover) }}" alt="{{ $post->title }}" loading="lazy">
                  <div>
                    <a href="{{ route('admin.posts.edit', $post) }}" class="p-title">{{ $post->title }}</a>
                    <small>
                      {{ $post->category?->name ?? 'General' }}
                      @if ($post->is_featured)
                        &middot; <i class="fa-solid fa-star text-warning"></i> Featured
                      @endif
                      &middot; {{ $post->read_time }} min read
                    </small>
                  </div>
                </div>
              </td>
              <td data-label="Status"><span class="badge-s {{ $badgeClass }} p-status">{{ ucfirst($post->status) }}</span></td>
              <td data-label="Views" class="mono">{{ $post->status === 'draft' && $post->views_count === 0 ? '—' : number_format($post->views_count) }}</td>
              <td data-label="Comments" class="mono"><i class="fa-regular fa-comment me-1 text-muted-c"></i>{{ $post->comments_count ?? 0 }}</td>
              <td data-label="Date" class="text-nowrap">{{ $post->published_at?->format('M d, Y') ?? ($post->updated_at?->diffForHumans() ?? '—') }}</td>
              <td class="text-end text-nowrap col-actions">
                <a href="{{ route('admin.posts.edit', $post) }}" class="act-btn" title="Edit"><i class="fa-regular fa-pen-to-square"></i></a>
                <a href="{{ route('blog.show', $post->slug) }}" target="_blank" rel="noopener" class="act-btn" title="View"><i class="fa-regular fa-eye"></i></a>
                <button
                  type="button"
                  class="act-btn danger js-api-delete"
                  data-url="{{ route('api.v1.admin.posts.destroy', $post) }}"
                  data-name="{{ $post->title }}"
                  title="Delete"
                ><i class="fa-regular fa-trash-can"></i></button>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="text-center text-muted-c py-4">No blog posts yet. Click "Write a Post" to get started.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="empty-row" id="postEmpty" style="display:none;"><i class="fa-regular fa-newspaper"></i>No posts match your current filters.</div>

    @if ($posts->hasPages())
      <div class="p-3 border-top border-secondary-subtle">{{ $posts->links() }}</div>
    @endif
  </div>
@endsection
