@extends('layouts.admin')

@section('title', 'Subscribers — Admin · khayrul.dev')
@section('page_title', 'Subscribers')

@section('content')
@php
  $tones = ['lime', 'sky', 'violet', 'amber', 'rose'];
@endphp

  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Subscribers</div>
      <h1>Subscribers</h1>
      <p>People who joined your newsletter from the blog and footer.</p>
    </div>
    <div class="head-actions">
      <button type="button" class="btn btn-ghost" data-bs-toggle="modal" data-bs-target="#importModal"><i class="fa-solid fa-file-import me-2"></i>Import</button>
      <button type="button" class="btn btn-ghost js-export"><i class="fa-solid fa-file-export me-2"></i>Export CSV</button>
      <button type="button" class="btn btn-accent js-open-newsletter-modal" data-mode="all">
        <i class="fa-regular fa-paper-plane me-2"></i>Broadcast to All Active
      </button>
    </div>
  </div>

  <!-- Stats -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="a-card mini-stat h-100"><span class="stat-icon lime"><i class="fa-solid fa-user-group"></i></span><div><b id="statTotal">{{ $stats['total'] ?? 0 }}</b><small>Total subscribers</small></div></div></div>
    <div class="col-6 col-lg-3"><div class="a-card mini-stat h-100"><span class="stat-icon sky"><i class="fa-solid fa-user-check"></i></span><div><b id="statActive">{{ $stats['active'] ?? 0 }}</b><small>Active</small></div></div></div>
    <div class="col-6 col-lg-3"><div class="a-card mini-stat h-100"><span class="stat-icon violet"><i class="fa-solid fa-envelope-open"></i></span><div><b>{{ $stats['avg_open_rate'] ?? 0 }}%</b><small>Avg. open rate</small></div></div></div>
    <div class="col-6 col-lg-3"><div class="a-card mini-stat h-100"><span class="stat-icon amber"><i class="fa-solid fa-arrow-trend-up"></i></span><div><b>+{{ $stats['this_month'] ?? 0 }}</b><small>This month</small></div></div></div>
  </div>

  <div class="a-card p-0 overflow-hidden">
    <div class="list-toolbar">
      <div class="search-sm">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="search" id="subSearch" placeholder="Search name or email…" aria-label="Search subscribers">
      </div>
      <div class="seg" id="subFilter">
        <button type="button" class="active" data-f="all">All</button>
        <button type="button" data-f="active">Active</button>
        <button type="button" data-f="unsub">Unsubscribed</button>
        <button type="button" data-f="bounced">Bounced</button>
      </div>
      <button type="button" class="btn btn-ghost btn-sm ms-auto" data-bs-toggle="modal" data-bs-target="#addSubModal">
        <i class="fa-solid fa-plus me-2"></i>Add subscriber
      </button>
      <div class="bulk-bar w-100" id="subBulk">
        <span class="mono"><b id="subBulkCount">0</b> selected</span>
        <button type="button" class="btn btn-ghost btn-sm js-bulk-export">Export selected</button>
        <button type="button" class="btn btn-ghost btn-sm js-bulk-unsub">Unsubscribe</button>
        <button type="button" class="btn btn-danger-c btn-sm ms-auto js-bulk-del"><i class="fa-regular fa-trash-can me-1"></i>Delete</button>
      </div>
    </div>

    <div class="table-responsive-md">
      <table class="table a-table stack-table mb-0" id="subTable">
        <thead>
          <tr>
            <th class="col-check"><label class="check-c"><input type="checkbox" id="subAll" aria-label="Select all"><span></span></label></th>
            <th>Subscriber</th>
            <th>Source</th>
            <th>Status</th>
            <th>Open rate</th>
            <th>Last Sent</th>
            <th>Subscribed</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($subscribers as $idx => $sub)
            @php
              $status = $sub->status ?: ($sub->is_active ? 'active' : 'unsub');
              $badgeCls = $status === 'active' ? 'ok' : ($status === 'bounced' ? 'bad' : 'muted');
              $statusTxt = $status === 'active' ? 'Active' : ($status === 'bounced' ? 'Bounced' : 'Unsubscribed');
              $displayName = $sub->name ?: Str::before($sub->email, '@');
              $ini = strtoupper(substr($displayName, 0, 2));
              $tone = $tones[$idx % count($tones)];
              $rate = (int) ($sub->open_rate ?? 0);
            @endphp
            <tr data-status="{{ $status }}" data-source="{{ $sub->source ?? 'Footer' }}">
              <td class="col-check"><label class="check-c"><input type="checkbox" class="row-check" aria-label="Select subscriber"><span></span></label></td>
              <td data-label="Subscriber">
                <div class="svc-cell">
                  <span class="avatar-i {{ $tone }} sm">{{ $ini }}</span>
                  <div>
                    <b class="svc-name s-name">{{ $displayName }}</b>
                    <small class="mono s-email">{{ $sub->email }}</small>
                  </div>
                </div>
              </td>
              <td data-label="Source">{{ $sub->source ?? 'Footer' }}</td>
              <td data-label="Status"><span class="badge-s js-sub-badge {{ $badgeCls }}">{{ $statusTxt }}</span></td>
              <td data-label="Open rate"><div class="open-rate"><span><i style="width:{{ $rate }}%"></i></span><b class="mono">{{ $rate }}%</b></div></td>
              <td data-label="Last Sent" class="mono text-nowrap js-last-sent">{{ $sub->last_sent_at?->format('Y-m-d H:i') ?? '—' }}</td>
              <td data-label="Subscribed" class="mono text-nowrap s-date">{{ ($sub->subscribed_at ?? $sub->created_at)?->format('Y-m-d') }}</td>
              <td class="text-end col-actions text-nowrap">
                <button
                  type="button"
                  class="act-btn js-open-newsletter-modal"
                  data-mode="individual"
                  data-subscriber-id="{{ $sub->id }}"
                  data-subscriber-name="{{ $displayName }}"
                  data-subscriber-email="{{ $sub->email }}"
                  title="Send Newsletter"
                  {{ $status !== 'active' ? 'disabled' : '' }}
                ><i class="fa-regular fa-paper-plane"></i></button>
                <a href="mailto:{{ $sub->email }}" class="act-btn" title="Email"><i class="fa-regular fa-envelope"></i></a>
                <button
                  type="button"
                  class="act-btn js-unsub"
                  data-url="{{ route('api.v1.admin.subscribers.update', $sub) }}"
                  title="Toggle active / unsubscribe"
                ><i class="fa-solid fa-user-minus"></i></button>
                <button
                  type="button"
                  class="act-btn danger js-api-delete"
                  data-url="{{ route('api.v1.admin.subscribers.destroy', $sub) }}"
                  data-name="{{ $sub->email }}"
                  title="Delete"
                ><i class="fa-regular fa-trash-can"></i></button>
              </td>
            </tr>
          @empty
            <tr><td colspan="8" class="text-center text-muted-c py-4">No newsletter subscribers yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="empty-row" id="subEmpty" style="display:none;"><i class="fa-regular fa-user"></i>No subscribers match your search.</div>
    <div class="list-foot align-items-center">
      <span class="mono text-muted-c" id="subShowing"></span>
      @if ($subscribers->hasPages())
        <div>{{ $subscribers->links() }}</div>
      @endif
    </div>
  </div>

  <!-- Add subscriber -->
  <div class="modal fade" id="addSubModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form class="modal-content js-api-form" id="addSubForm" data-action="{{ route('api.v1.admin.subscribers.store') }}" data-method="POST" data-reload="true" novalidate>
        <div class="modal-header"><h5 class="modal-title">Add subscriber</h5><button type="button" class="icon-btn" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button></div>
        <div class="modal-body">
          <label class="form-label" for="addSubEmail">Email <span class="req">*</span></label>
          <input type="email" class="form-control mb-3" id="addSubEmail" name="email" placeholder="name@example.com" required>
          <div class="invalid-feedback"></div>
          <label class="form-label" for="addSubName">Name</label>
          <input class="form-control mb-3" id="addSubName" name="name" placeholder="Optional">
          <input type="hidden" name="source" value="Manual">
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-accent btn-sm"><i class="fa-solid fa-plus me-2"></i>Add</button></div>
      </form>
    </div>
  </div>

  <!-- Import CSV Modal -->
  <div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Import subscribers</h5><button type="button" class="icon-btn" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button></div>
        <div class="modal-body">
          <label class="dropzone mini" id="csvDrop">
            <input type="file" accept=".csv,text/csv" hidden id="csvInput">
            <span class="dz-ico"><i class="fa-solid fa-file-csv"></i></span>
            <b>Choose a CSV file</b>
            <small>Columns: <span class="mono">email, name</span> &middot; optional header row</small>
          </label>
          <div class="import-result small mono text-muted-c mt-2" id="importResult"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-accent btn-sm" id="importBtn" data-url="{{ route('api.v1.admin.subscribers.import') }}" disabled>
            <i class="fa-solid fa-file-import me-2"></i>Import
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Newsletter Campaign Modal -->
  <div class="modal fade" id="newsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <form class="modal-content js-api-form" id="newsForm" data-action="{{ route('api.v1.admin.subscribers.campaign') }}" data-method="POST" novalidate>
        <div class="modal-header">
          <div>
            <h5 class="modal-title">Send newsletter</h5>
            <small class="text-muted-c">To <b class="text-accent" id="newsCount">{{ $stats['active'] ?? 0 }}</b> active subscribers</small>
          </div>
          <button type="button" class="icon-btn" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label" for="newsSubject">Subject <span class="req">*</span></label>
              <input class="form-control" id="newsSubject" name="subject" placeholder="e.g. New article: Laravel queues in production" required>
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-4">
              <label class="form-label" for="newsPost">Include post</label>
              <select class="form-select" id="newsPost" name="post_id">
                <option value="">None</option>
                @foreach ($latestPosts as $lp)
                  <option value="{{ $lp->id }}">{{ Str::limit($lp->title, 36) }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-12">
              <label class="form-label" for="newsBody">Message <span class="req">*</span></label>
              <textarea class="form-control" id="newsBody" name="body" rows="6" placeholder="Hi there,&#10;&#10;Here's what I've been working on…" required></textarea>
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="newsSchedule">Schedule (optional)</label>
              <input type="datetime-local" class="form-control" id="newsSchedule" name="scheduled_at">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-accent btn-sm"><i class="fa-regular fa-paper-plane me-2"></i>Send newsletter</button>
        </div>
      </form>
    </div>
  </div>
  <!-- Branded Individual / Broadcast Newsletter Modal -->
  <div class="modal fade" id="sendNewsletterModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <form class="modal-content" id="sendNewsletterForm" data-action="{{ route('api.v1.admin.subscribers.send-newsletter') }}" novalidate>
        @csrf
        <input type="hidden" name="recipient_mode" id="snRecipientMode" value="all">
        <input type="hidden" name="subscriber_id" id="snSubscriberId" value="">
        <div class="modal-header">
          <div>
            <h5 class="modal-title" id="snModalTitle">Send Newsletter</h5>
            <small class="text-muted-c" id="snRecipientHint">Broadcasting to <b class="text-accent">{{ $stats['active'] ?? 0 }}</b> active subscribers</small>
          </div>
          <button type="button" class="icon-btn" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
          <div class="mb-3 d-none" id="snIndividualBadgeWrap">
            <span class="badge-s ok"><i class="fa-regular fa-user me-1"></i>To: <span id="snIndividualBadge"></span></span>
          </div>
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label" for="snSubject">Subject *</label>
              <input type="text" class="form-control" id="snSubject" name="subject" placeholder="e.g. New guide: Laravel queues in production" required>
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-12">
              <label class="form-label" for="snBody">Newsletter Content *</label>
              <textarea class="form-control" id="snBody" name="body" rows="6" placeholder="Write your update for subscribers…" required></textarea>
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-5">
              <label class="form-label" for="snCtaText">CTA Button Label <small class="text-muted-c fw-normal">optional</small></label>
              <input type="text" class="form-control" id="snCtaText" name="cta_text" placeholder="Read Full Article">
            </div>
            <div class="col-md-7">
              <label class="form-label" for="snCtaUrl">CTA Button URL <small class="text-muted-c fw-normal">optional</small></label>
              <input type="url" class="form-control" id="snCtaUrl" name="cta_url" placeholder="https://khayrul.dev/blog/...">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-accent btn-sm"><i class="fa-regular fa-paper-plane me-2"></i>Send Newsletter</button>
        </div>
      </form>
    </div>
  </div>
@endsection
