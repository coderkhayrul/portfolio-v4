@extends('layouts.admin')

@section('title', 'Messages — Admin · khayrul.dev')
@section('page_title', 'Messages')
@section('main_class', 'mail-page')

@section('content')
@php
  $tones = ['lime', 'sky', 'violet', 'amber', 'rose'];
  $labels = ['E-Commerce' => 'lime', 'Custom App' => 'sky', 'Hiring' => 'violet', 'Web Design' => 'amber', 'Server' => 'rose'];
@endphp

  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Messages</div>
      <h1>Messages</h1>
      <p>Enquiries from the contact form and hire brief on your website.</p>
    </div>
    <div class="head-actions">
      <button type="button" class="btn btn-ghost js-mark-all" data-url="{{ route('api.v1.admin.messages.mark-all-read') }}">
        <i class="fa-solid fa-check-double me-2"></i>Mark all read
      </button>
    </div>
  </div>

  <div class="mail-app" id="mailApp">
    <!-- Folders -->
    <aside class="mail-folders">
      <div class="mf-group">Folders</div>
      <button type="button" class="mf-link active" data-f="inbox"><i class="fa-solid fa-inbox"></i>Inbox<span class="mf-cnt" data-cnt="inbox">{{ $folderCounts['inbox'] ?? 0 }}</span></button>
      <button type="button" class="mf-link" data-f="starred"><i class="fa-solid fa-star"></i>Starred<span class="mf-cnt" data-cnt="starred">{{ $folderCounts['starred'] ?? 0 }}</span></button>
      <button type="button" class="mf-link" data-f="unread"><i class="fa-solid fa-envelope"></i>Unread<span class="mf-cnt" data-cnt="unread">{{ $folderCounts['unread'] ?? 0 }}</span></button>
      <button type="button" class="mf-link" data-f="archived"><i class="fa-solid fa-box-archive"></i>Archived<span class="mf-cnt" data-cnt="archived">{{ $folderCounts['archived'] ?? 0 }}</span></button>
      <button type="button" class="mf-link" data-f="spam"><i class="fa-solid fa-ban"></i>Spam<span class="mf-cnt" data-cnt="spam">{{ $folderCounts['spam'] ?? 0 }}</span></button>
      <button type="button" class="mf-link" data-f="trash"><i class="fa-solid fa-trash-can"></i>Trash<span class="mf-cnt" data-cnt="trash">{{ ($folderCounts['trash'] ?? 0) > 0 ? $folderCounts['trash'] : '' }}</span></button>

      <div class="mf-group mt-3">Labels</div>
      @foreach ($labels as $lblName => $lblTone)
        <button type="button" class="mf-link" data-label="{{ $lblName }}"><span class="lab-dot {{ $lblTone }}"></span>{{ $lblName }}</button>
      @endforeach
    </aside>

    <!-- List -->
    <section class="mail-list">
      <div class="ml-head">
        <div class="search-sm w-100 mw-100">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="search" id="mailSearch" placeholder="Search messages…" aria-label="Search messages">
        </div>
        <div class="ml-chips" id="mfChips">
          <button type="button" class="active" data-f="inbox">Inbox</button>
          <button type="button" data-f="starred">Starred</button>
          <button type="button" data-f="unread">Unread</button>
          <button type="button" data-f="archived">Archived</button>
          <button type="button" data-f="spam">Spam</button>
        </div>
      </div>

      <div class="ml-items" id="mailItems">
        @foreach ($messages as $idx => $msg)
          @php
            $parts = preg_split('/\s+/', trim($msg->name)) ?: ['U'];
            $ini = strtoupper(substr($parts[0], 0, 1).(isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
            $tone = $tones[$idx % count($tones)];
            $lbl = $msg->label ?: ($msg->service ?: '');
            $lblTone = $labels[$lbl] ?? $tone;
            $payload = [
              'id' => $msg->id,
              'name' => $msg->name,
              'email' => $msg->email,
              'phone' => $msg->phone,
              'service' => $msg->service,
              'label' => $lbl,
              'budget' => $msg->budget,
              'subject' => $msg->subject ?: (($msg->service ?: 'Project').' inquiry'),
              'message' => $msg->message,
              'date' => $msg->created_at?->format('d M Y, H:i') ?? '',
              'time' => $msg->created_at?->diffForHumans() ?? '',
              'is_read' => (bool) $msg->is_read,
              'is_starred' => (bool) $msg->is_starred,
              'folder' => $msg->folder ?: 'inbox',
              'lead_status' => $msg->lead_status ?: 'New',
              'replies' => $msg->replies_json ?? [],
              'ip' => $msg->ip_address,
              'source_page' => $msg->source_page ?: '/#contact',
              'ini' => $ini,
              'tone' => $tone,
            ];
          @endphp
          <button
            type="button"
            class="mail-item {{ $msg->is_read ? '' : 'unread' }}"
            data-msg='@json($payload)'
            data-folder="{{ $msg->folder ?: 'inbox' }}"
            data-label="{{ $lbl }}"
            data-star="{{ $msg->is_starred ? '1' : '0' }}"
            data-update-url="{{ route('api.v1.admin.messages.update', $msg) }}"
            data-reply-url="{{ route('api.v1.admin.messages.reply', $msg) }}"
            data-delete-url="{{ route('api.v1.admin.messages.destroy', $msg) }}"
          >
            <span class="avatar-i {{ $tone }}">{{ $ini }}</span>
            <span class="mi-body">
              <span class="mi-top"><b>{{ $msg->name }}</b><small>{{ $msg->created_at?->diffForHumans() }}</small></span>
              <span class="mi-sub">{{ $payload['subject'] }}</span>
              <span class="mi-prev">{{ Str::limit($msg->message, 88) }}</span>
              <span class="mi-tags">
                @if ($lbl)
                  <span class="lab {{ $lblTone }}">{{ $lbl }}</span>
                @endif
                <i class="fa-solid fa-star mi-star {{ $msg->is_starred ? 'on' : '' }}"></i>
              </span>
            </span>
          </button>
        @endforeach
      </div>

      <div class="empty-row" id="mailEmpty" style="{{ $messages->isEmpty() ? '' : 'display:none;' }}">
        <i class="fa-regular fa-envelope-open"></i>No messages in this view.
      </div>
    </section>

    <!-- Reader -->
    <section class="mail-read" id="mailRead">
      <div class="mr-bar">
        <button type="button" class="icon-btn d-xl-none js-back" aria-label="Back to list"><i class="fa-solid fa-arrow-left"></i></button>
        <div class="mr-actions">
          <button type="button" class="act-btn js-star" title="Star"><i class="fa-regular fa-star"></i></button>
          <button type="button" class="act-btn js-unread" title="Toggle read/unread"><i class="fa-regular fa-envelope"></i></button>
          <button type="button" class="act-btn js-archive" title="Archive"><i class="fa-solid fa-box-archive"></i></button>
          <button type="button" class="act-btn js-spam" title="Report spam"><i class="fa-solid fa-ban"></i></button>
          <button type="button" class="act-btn danger js-trash" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
        </div>
        <select class="form-select form-select-sm sel-sm lead-sel" id="leadStatus" aria-label="Lead status">
          <option value="New">New</option>
          <option value="In progress">In progress</option>
          <option value="Won">Won</option>
          <option value="Lost">Lost</option>
        </select>
      </div>

      <div class="mr-scroll">
        <h2 class="mr-subject" id="mrSubject">Select a message</h2>
        <div class="mr-from">
          <span class="avatar-i lime" id="mrAvatar">K</span>
          <div class="flex-grow-1 min-w-0">
            <b id="mrName">—</b>
            <a class="d-block mono small text-muted-c text-truncate" id="mrEmail" href="#">—</a>
          </div>
          <small class="mono text-muted-c text-nowrap" id="mrDate"></small>
        </div>
        <div class="mr-info">
          <div><small>Service</small><b id="mrLabel">—</b></div>
          <div><small>Budget</small><b id="mrBudget">—</b></div>
          <div><small>Phone</small><b id="mrPhone">—</b></div>
        </div>
        <div class="mr-body" id="mrBody">Choose an inquiry from the inbox list to inspect details and reply.</div>
        <div class="mr-thread" id="mrThread"></div>

        <form class="reply-box" id="replyForm" enctype="multipart/form-data" novalidate>
          <div class="rb-head"><i class="fa-solid fa-reply me-2"></i>Reply to <b id="rbTo">Sender</b></div>
          <div class="tpl-row">
            <span class="mono small text-muted-c me-1">Quick reply:</span>
            <button type="button" class="tpl-chip" data-tpl="Hi {first},

Thanks a lot for reaching out! Your project sounds interesting. Could we schedule a short call this week to discuss the details?

Best regards,
Khayrul">Thanks + call</button>
            <button type="button" class="tpl-chip" data-tpl="Hi {first},

Thank you for the details. Based on your requirements, I've prepared a rough timeline and estimate for your review.

Best regards,
Khayrul">Send quote</button>
            <button type="button" class="tpl-chip" data-tpl="Hi {first},

Thank you for thinking of me. Unfortunately I'm booked right now, but I'd be glad to reconnect once my schedule opens up.

Best regards,
Khayrul">Not available</button>
          </div>
          <textarea class="form-control" id="replyText" rows="5" placeholder="Write your reply…"></textarea>
          <div class="rb-foot">
            <label class="btn btn-ghost btn-sm mb-0"><i class="fa-solid fa-paperclip me-2"></i><span id="attachName">Attach</span><input type="file" hidden id="replyAttach"></label>
            <button type="submit" class="btn btn-accent btn-sm"><i class="fa-regular fa-paper-plane me-2"></i>Send reply</button>
          </div>
        </form>
        <div class="mr-meta mono" id="mrMeta"></div>
      </div>
    </section>
  </div>
@endsection
