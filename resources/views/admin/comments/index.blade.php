@extends('layouts.admin')

@section('title', 'Comments — Admin · khayrul.dev')
@section('page_title', 'Comments')

@section('content')
@php
  $tones = ['lime', 'sky', 'violet', 'amber', 'rose'];
  $allowComments = ($settings['comments_enabled'] ?? '1') !== '0';
  $holdApproval = ($settings['comments_moderate'] ?? '1') !== '0';
  $notifyComments = ($settings['comments_notify'] ?? '1') !== '0';
  $closeAfter = $settings['comments_close_days'] ?? '90 days';
  $blockedWords = $settings['comments_blocked_words'] ?? "backlinks\ncasino\nfree iphone";
@endphp

  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Comments</div>
      <h1>Comments</h1>
      <p>Review, approve and reply to reader comments on your blog posts.</p>
    </div>
    <div class="head-actions">
      <button type="button" class="btn btn-ghost js-empty-spam"><i class="fa-solid fa-broom me-2"></i>Empty spam</button>
      <button type="button" class="btn btn-accent js-approve-all"><i class="fa-solid fa-check-double me-2"></i>Approve all pending</button>
    </div>
  </div>

  <!-- Stats -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="a-card mini-stat"><span class="stat-icon sky"><i class="fa-solid fa-comments"></i></span><div><b>{{ $statusCounts['all'] ?? 0 }}</b><small>Total comments</small></div></div></div>
    <div class="col-6 col-lg-3"><div class="a-card mini-stat"><span class="stat-icon amber"><i class="fa-solid fa-hourglass-half"></i></span><div><b>{{ $statusCounts['pending'] ?? 0 }}</b><small>Awaiting review</small></div></div></div>
    <div class="col-6 col-lg-3"><div class="a-card mini-stat"><span class="stat-icon lime"><i class="fa-solid fa-circle-check"></i></span><div><b>{{ $statusCounts['approved'] ?? 0 }}</b><small>Approved</small></div></div></div>
    <div class="col-6 col-lg-3"><div class="a-card mini-stat"><span class="stat-icon rose"><i class="fa-solid fa-ban"></i></span><div><b>{{ $statusCounts['spam'] ?? 0 }}</b><small>Spam blocked</small></div></div></div>
  </div>

  <div class="row g-4">
    <div class="col-xl-8">
      <div class="pill-tabs" id="cmTabs">
        <button type="button" class="{{ ($statusCounts['pending'] ?? 0) === 0 ? 'active' : '' }}" data-f="all">All <span class="cnt">{{ $statusCounts['all'] ?? 0 }}</span></button>
        <button type="button" class="{{ ($statusCounts['pending'] ?? 0) > 0 ? 'active' : '' }}" data-f="pending">Pending <span class="cnt">{{ $statusCounts['pending'] ?? 0 }}</span></button>
        <button type="button" data-f="approved">Approved <span class="cnt">{{ $statusCounts['approved'] ?? 0 }}</span></button>
        <button type="button" data-f="spam">Spam <span class="cnt">{{ $statusCounts['spam'] ?? 0 }}</span></button>
        <button type="button" data-f="trash">Trash <span class="cnt">{{ $statusCounts['trash'] ?? 0 }}</span></button>
      </div>

      <div class="a-card cm-toolbar">
        <div class="search-sm">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="search" id="cmSearch" placeholder="Search comments, names or emails…" aria-label="Search comments">
        </div>
        <select class="form-select form-select-sm sel-sm" id="cmPost" aria-label="Filter by post">
          <option value="all">All posts</option>
          @foreach ($posts as $p)
            <option value="{{ $p->id }}">{{ Str::limit($p->title, 48) }}</option>
          @endforeach
        </select>
        <div class="bulk-bar w-100" id="cmBulk">
          <span class="mono"><b id="cmBulkCount">0</b> selected</span>
          <button type="button" class="btn btn-ghost btn-sm" id="cmSelAll">Select all</button>
          <button type="button" class="btn btn-ghost btn-sm" data-bulk="approved"><i class="fa-solid fa-check me-1"></i>Approve</button>
          <button type="button" class="btn btn-ghost btn-sm" data-bulk="spam"><i class="fa-solid fa-ban me-1"></i>Spam</button>
          <button type="button" class="btn btn-danger-c btn-sm ms-auto" data-bulk="trash"><i class="fa-regular fa-trash-can me-1"></i>Trash</button>
        </div>
      </div>

      <div class="cm-list" id="cmList">
        @forelse ($comments as $idx => $comment)
          @php
            $status = $comment->status ?: ($comment->is_approved ? 'approved' : 'pending');
            $badgeCls = $status === 'approved' ? 'ok' : ($status === 'pending' ? 'warn' : ($status === 'spam' ? 'bad' : 'muted'));
            $parts = preg_split('/\s+/', trim($comment->name)) ?: ['U'];
            $ini = strtoupper(substr($parts[0], 0, 1).(isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
            $tone = $tones[$idx % count($tones)];
          @endphp
          <article
            class="a-card cm {{ $status === 'pending' ? 'cm-pending' : '' }}"
            data-status="{{ $status }}"
            data-post-id="{{ $comment->post_id }}"
            data-author="{{ $comment->name }}"
            data-update-url="{{ route('api.v1.admin.comments.update', $comment) }}"
            data-reply-url="{{ route('api.v1.admin.comments.reply', $comment) }}"
            data-delete-url="{{ route('api.v1.admin.comments.destroy', $comment) }}"
          >
            <div class="cm-head">
              <label class="check-c cm-check"><input type="checkbox" class="cm-sel" aria-label="Select comment"><span></span></label>
              <span class="avatar-i {{ $tone }}">{{ $ini }}</span>
              <div class="cm-who">
                <b>{{ $comment->name }}</b>
                <span class="cm-meta">
                  <a href="mailto:{{ $comment->email }}" class="mono">{{ $comment->email }}</a>
                  @if ($comment->website)
                    <a href="{{ $comment->website }}" target="_blank" rel="noopener nofollow" class="cm-site"><i class="fa-solid fa-link me-1"></i>Website</a>
                  @endif
                  @if ($comment->ip_address)
                    <span class="mono">IP {{ $comment->ip_address }}</span>
                  @endif
                </span>
              </div>
              <div class="cm-right">
                <span class="badge-s {{ $badgeCls }} cm-status">{{ ucfirst($status) }}</span>
                <small class="mono">{{ $comment->created_at?->diffForHumans() }}</small>
              </div>
            </div>

            @if ($comment->post)
              <a href="{{ route('blog.show', $comment->post->slug) }}#comments" target="_blank" rel="noopener" class="cm-post">
                <i class="fa-regular fa-file-lines me-2"></i>on <b>{{ $comment->post->title }}</b>
              </a>
            @endif

            <p class="cm-text">{{ $comment->body }}</p>

            @if ($comment->replies->isNotEmpty())
              <div class="cm-thread">
                @foreach ($comment->replies as $reply)
                  <div class="cm-reply">
                    <span class="avatar-i lime sm">K</span>
                    <div>
                      <b>{{ $reply->name }} <span class="badge-s ok ms-1">Author</span></b>
                      <small class="mono">{{ $reply->created_at?->format('d M, H:i') }}</small>
                      <p>{{ $reply->body }}</p>
                    </div>
                  </div>
                @endforeach
              </div>
            @endif

            <div class="cm-actions">
              <button type="button" class="cm-btn ok js-approve"><i class="fa-solid fa-check"></i><span>Approve</span></button>
              <button type="button" class="cm-btn js-unapprove"><i class="fa-solid fa-rotate-left"></i><span>Unapprove</span></button>
              <button type="button" class="cm-btn js-reply"><i class="fa-solid fa-reply"></i><span>Reply</span></button>
              <button type="button" class="cm-btn js-edit"><i class="fa-regular fa-pen-to-square"></i><span>Edit</span></button>
              <button type="button" class="cm-btn warn js-spam"><i class="fa-solid fa-ban"></i><span>Spam</span></button>
              <button type="button" class="cm-btn js-notspam"><i class="fa-solid fa-shield-halved"></i><span>Not spam</span></button>
              <button type="button" class="cm-btn js-restore"><i class="fa-solid fa-trash-arrow-up"></i><span>Restore</span></button>
              <button type="button" class="cm-btn danger js-trash"><i class="fa-regular fa-trash-can"></i><span>Trash</span></button>
              <button type="button" class="cm-btn danger js-delete"><i class="fa-solid fa-xmark"></i><span>Delete forever</span></button>
            </div>
          </article>
        @empty
          <div class="a-card text-center py-5 text-muted-c">No blog comments yet.</div>
        @endforelse
      </div>

      <div class="a-card empty-row" id="cmEmpty" style="display:none;"><i class="fa-regular fa-comments"></i>No comments match this filter.</div>
    </div>

    <div class="col-xl-4">
      <div class="side-sticky">
        <form
          class="a-card st-card js-api-form"
          id="cmSettings"
          data-action="{{ route('api.v1.admin.settings.update') }}"
          data-method="PUT"
          novalidate
        >
          <div class="st-card-head"><h5>Moderation settings</h5><small>Rules for new comments.</small></div>
          <label class="switch-row mb-2">
            <span><b>Allow comments</b><small>Show comment form on blog posts</small></span>
            <span class="form-switch-c">
              <input type="hidden" name="settings[comments_enabled]" value="0">
              <input type="checkbox" class="js-bool-input" name="settings[comments_enabled]" value="1" {{ $allowComments ? 'checked' : '' }}><span></span>
            </span>
          </label>
          <label class="switch-row mb-2">
            <span><b>Hold for approval</b><small>New comments wait until approved</small></span>
            <span class="form-switch-c">
              <input type="hidden" name="settings[comments_moderate]" value="0">
              <input type="checkbox" class="js-bool-input" name="settings[comments_moderate]" value="1" {{ $holdApproval ? 'checked' : '' }}><span></span>
            </span>
          </label>
          <label class="switch-row mb-3">
            <span><b>Email me on new comments</b><small>Notify when moderation needed</small></span>
            <span class="form-switch-c">
              <input type="hidden" name="settings[comments_notify]" value="0">
              <input type="checkbox" class="js-bool-input" name="settings[comments_notify]" value="1" {{ $notifyComments ? 'checked' : '' }}><span></span>
            </span>
          </label>
          <div class="mb-3">
            <label class="form-label" for="cmCloseDays">Close comments after</label>
            <select class="form-select" id="cmCloseDays" name="settings[comments_close_days]">
              @foreach (['Never', '30 days', '90 days', '1 year'] as $opt)
                <option value="{{ $opt }}" {{ $closeAfter === $opt ? 'selected' : '' }}>{{ $opt }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label" for="cmBlocked">Blocked words <small class="text-muted-c fw-normal">one per line</small></label>
            <textarea class="form-control mono" id="cmBlocked" name="settings[comments_blocked_words]" rows="4">{{ $blockedWords }}</textarea>
          </div>
          <button type="submit" class="btn btn-accent w-100"><i class="fa-solid fa-floppy-disk me-2"></i>Save settings</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Reply Modal -->
  <div class="modal fade" id="cmReplyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form class="modal-content js-api-form" id="cmReplyForm" data-method="POST" data-reload="true" novalidate>
        <div class="modal-header">
          <h5 class="modal-title">Reply to <span id="cmReplyAuthor">Reader</span></h5>
          <button type="button" class="icon-btn" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
          <label class="form-label" for="cmReplyBody">Your reply <span class="req">*</span></label>
          <textarea class="form-control" id="cmReplyBody" name="body" rows="4" required></textarea>
          <div class="invalid-feedback"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-accent btn-sm"><i class="fa-solid fa-reply me-2"></i>Post reply</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Edit Comment Modal -->
  <div class="modal fade" id="cmEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form class="modal-content js-api-form" id="cmEditForm" data-method="PUT" data-reload="true" novalidate>
        <div class="modal-header">
          <h5 class="modal-title">Edit comment</h5>
          <button type="button" class="icon-btn" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
          <label class="form-label" for="cmEditBody">Comment body <span class="req">*</span></label>
          <textarea class="form-control" id="cmEditBody" name="body" rows="4" required></textarea>
          <div class="invalid-feedback"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-accent btn-sm"><i class="fa-solid fa-floppy-disk me-2"></i>Save changes</button>
        </div>
      </form>
    </div>
  </div>
@endsection
