@extends('layouts.admin')

@section('title', 'Messages — Admin · khayrul.dev')
@section('page_title', 'Messages')

@section('content')
  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Messages</div>
      <h1>Contact Inbox</h1>
      <p>Review client project inquiries, inspect budgets, and mark messages as read.</p>
    </div>
  </div>

  <div class="a-card">
    <div class="table-responsive">
      <table class="table a-table">
        <thead><tr><th>Sender</th><th>Service &amp; Budget</th><th>Message</th><th>Received</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          @forelse ($messages as $msg)
            <tr data-message-row="{{ $msg->id }}">
              <td>
                <b class="d-block" style="color:var(--text)">{{ $msg->name }}</b>
                <small class="mono text-muted">{{ $msg->email }}</small>
              </td>
              <td>
                <span class="tag-s">{{ $msg->service ?? 'General' }}</span>
                <small class="d-block mono mt-1">{{ $msg->budget ?? '—' }}</small>
              </td>
              <td>{{ Str::limit($msg->message, 65) }}</td>
              <td class="text-nowrap small">{{ $msg->created_at?->diffForHumans() }}</td>
              <td>
                <span class="badge-s js-msg-status {{ $msg->is_read ? 'muted' : 'ok' }}">{{ $msg->is_read ? 'Read' : 'Unread' }}</span>
              </td>
              <td class="text-end text-nowrap">
                <button
                  type="button"
                  class="act-btn js-open-message"
                  data-id="{{ $msg->id }}"
                  data-update-url="{{ route('api.v1.admin.messages.update', $msg) }}"
                  data-record='@json($msg)'
                  title="Read message"
                ><i class="fa-regular fa-envelope-open"></i></button>
                <button
                  type="button"
                  class="act-btn js-toggle-read"
                  data-id="{{ $msg->id }}"
                  data-url="{{ route('api.v1.admin.messages.update', $msg) }}"
                  data-read="{{ $msg->is_read ? '1' : '0' }}"
                  title="Toggle read"
                ><i class="fa-solid fa-check-double"></i></button>
                <button type="button" class="act-btn danger js-api-delete" data-url="{{ route('api.v1.admin.messages.destroy', $msg) }}" data-name="{{ $msg->name }}" title="Delete">
                  <i class="fa-regular fa-trash-can"></i>
                </button>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Inbox is empty.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if ($messages->hasPages())
      <div class="mt-3">{{ $messages->links() }}</div>
    @endif
  </div>

  <!-- Inbox Message Modal -->
  <div class="modal fade" id="messageDrawerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <div>
            <h5 class="modal-title mb-0" id="mSenderName">Message</h5>
            <small class="mono text-muted" id="mSenderMeta"></small>
          </div>
          <button type="button" class="icon-btn" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
          <div class="row g-2 mb-3">
            <div class="col-md-4"><div class="co-item p-3"><small>Service</small><b id="mService" class="fs-6">—</b></div></div>
            <div class="col-md-4"><div class="co-item p-3"><small>Budget</small><b id="mBudget" class="fs-6">—</b></div></div>
            <div class="col-md-4"><div class="co-item p-3"><small>Phone / WhatsApp</small><b id="mPhone" class="fs-6">—</b></div></div>
          </div>
          <div class="setup-box">
            <p class="mb-0" id="mBody" style="white-space: pre-wrap; color: var(--text);"></p>
          </div>
        </div>
        <div class="modal-footer">
          <a href="#" id="mReplyMail" class="btn btn-accent btn-sm"><i class="fa-regular fa-paper-plane me-1"></i>Reply via Email</a>
          <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
@endsection
