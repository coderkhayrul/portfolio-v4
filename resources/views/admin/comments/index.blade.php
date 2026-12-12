@extends('layouts.admin')

@section('title', 'Comments — Admin · khayrul.dev')
@section('page_title', 'Comments')

@section('content')
  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Comments</div>
      <h1>Blog Comments</h1>
      <p>Approve or moderate comments submitted on blog posts.</p>
    </div>
  </div>

  <div class="a-card">
    <div class="table-responsive">
      <table class="table a-table">
        <thead><tr><th>Author</th><th>Article</th><th>Comment</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          @forelse ($comments as $comment)
            <tr data-comment-row="{{ $comment->id }}">
              <td>
                <b class="d-block" style="color:var(--text)">{{ $comment->name }}</b>
                <small class="mono text-muted">{{ $comment->email }}</small>
              </td>
              <td>
                @if ($comment->post)
                  <a href="{{ route('blog.show', $comment->post->slug) }}" target="_blank" rel="noopener" class="link-s">{{ Str::limit($comment->post->title, 36) }}</a>
                @else
                  <span class="text-muted">—</span>
                @endif
              </td>
              <td>{{ Str::limit($comment->body, 80) }}</td>
              <td>
                <span class="badge-s js-comment-status {{ $comment->is_approved ? 'ok' : 'warn' }}">{{ $comment->is_approved ? 'Approved' : 'Pending' }}</span>
              </td>
              <td class="text-end text-nowrap">
                <button
                  type="button"
                  class="act-btn js-toggle-comment"
                  data-id="{{ $comment->id }}"
                  data-url="{{ route('api.v1.admin.comments.update', $comment) }}"
                  data-approved="{{ $comment->is_approved ? '1' : '0' }}"
                  title="{{ $comment->is_approved ? 'Unapprove' : 'Approve' }}"
                ><i class="fa-solid fa-check"></i></button>
                <button type="button" class="act-btn danger js-api-delete" data-url="{{ route('api.v1.admin.comments.destroy', $comment) }}" data-name="{{ $comment->name }}" title="Delete">
                  <i class="fa-regular fa-trash-can"></i>
                </button>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-muted py-4">No comments awaiting moderation.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if ($comments->hasPages())
      <div class="mt-3">{{ $comments->links() }}</div>
    @endif
  </div>
@endsection
