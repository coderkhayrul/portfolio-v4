@extends('layouts.admin')

@section('title', 'Hire Me — Admin · khayrul.dev')
@section('page_title', 'Hire Me')

@section('content')
@php
  $statuses = [
    'new' => ['label' => 'New', 'badge' => 'warn'],
    'reviewing' => ['label' => 'Reviewing', 'badge' => 'muted'],
    'call_scheduled' => ['label' => 'Call Scheduled', 'badge' => 'ok'],
    'proposal_sent' => ['label' => 'Proposal Sent', 'badge' => 'ok'],
    'won' => ['label' => 'Won', 'badge' => 'ok'],
    'archived' => ['label' => 'Archived', 'badge' => 'muted'],
  ];
@endphp

  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Hire Me</div>
      <h1>Hire Me Manager</h1>
      <p>Manage incoming project discovery briefs, engagement packages, live availability, and hiring FAQs.</p>
    </div>
    <div class="head-actions">
      <a href="{{ route('hire-me') }}" target="_blank" rel="noopener" class="btn btn-ghost">
        <i class="fa-solid fa-arrow-up-right-from-square me-2"></i>View /hire-me
      </a>
    </div>
  </div>

  <ul class="nav pill-tabs js-hash-tabs mb-4" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-inquiries" data-hash="inquiries" type="button" role="tab">
        <i class="fa-solid fa-inbox me-2"></i>Inquiries Pipeline <span class="cnt">{{ $newCount }}</span>
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-packages" data-hash="packages" type="button" role="tab">
        <i class="fa-solid fa-boxes-stacked me-2"></i>Engagement Packages <span class="cnt">{{ $packages->count() }}</span>
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-hire-settings" data-hash="settings" type="button" role="tab">
        <i class="fa-solid fa-sliders me-2"></i>Page Settings &amp; FAQs
      </button>
    </li>
  </ul>

  <div class="tab-content">
    <!-- ============ INQUIRIES PIPELINE ============ -->
    <div class="tab-pane fade show active" id="tab-inquiries" role="tabpanel">
      <div class="a-card p-0 overflow-hidden">
        <div class="table-responsive-md">
          <table class="table a-table stack-table mb-0">
            <thead>
              <tr>
                <th>Client</th>
                <th>Engagement / Service</th>
                <th>Budget &amp; Timeline</th>
                <th>Status</th>
                <th>Received</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($inquiries as $inq)
                @php $st = $statuses[$inq->status] ?? ['label' => ucfirst($inq->status), 'badge' => 'muted']; @endphp
                <tr>
                  <td data-label="Client">
                    <b class="d-block">{{ $inq->name }}</b>
                    <small class="text-muted-c d-block">{{ $inq->email }}</small>
                    @if ($inq->company_name)
                      <small class="mono text-accent">{{ $inq->company_name }}</small>
                    @endif
                  </td>
                  <td data-label="Engagement">
                    <b class="d-block">{{ $inq->engagement_type }}</b>
                    <small class="text-muted-c">{{ $inq->service_needed }}</small>
                  </td>
                  <td data-label="Budget">
                    <span class="mono d-block">{{ $inq->budget_range ?: '—' }}</span>
                    <small class="text-muted-c">{{ $inq->timeline ?: 'Flexible' }}</small>
                  </td>
                  <td data-label="Status">
                    <span class="badge-s {{ $st['badge'] }}">{{ $st['label'] }}</span>
                  </td>
                  <td data-label="Received" class="text-nowrap small text-muted-c">
                    {{ $inq->created_at?->diffForHumans() }}
                  </td>
                  <td class="text-end col-actions text-nowrap">
                    @if ($inq->attachment_path)
                      <a href="{{ route('api.v1.admin.hire.inquiries.attachment', $inq) }}" class="act-btn" title="Download brief">
                        <i class="fa-solid fa-paperclip"></i>
                      </a>
                    @endif
                    <button
                      type="button"
                      class="act-btn js-open-inquiry"
                      title="Inspect & update"
                      data-url="{{ route('api.v1.admin.hire.inquiries.update', $inq) }}"
                      data-inquiry='@json($inq)'
                      data-attachment-url="{{ $inq->attachment_path ? route('api.v1.admin.hire.inquiries.attachment', $inq) : '' }}"
                    >
                      <i class="fa-regular fa-eye"></i>
                    </button>
                    <button
                      type="button"
                      class="act-btn danger js-api-delete"
                      data-url="{{ route('api.v1.admin.hire.inquiries.destroy', $inq) }}"
                      data-name="{{ $inq->name }}"
                      title="Delete"
                    >
                      <i class="fa-regular fa-trash-can"></i>
                    </button>
                  </td>
                </tr>
              @empty
                <tr><td colspan="6" class="text-center text-muted-c py-4">No project inquiries received yet.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        @if ($inquiries->hasPages())
          <div class="p-3">{{ $inquiries->links() }}</div>
        @endif
      </div>
    </div>

    <!-- ============ ENGAGEMENT PACKAGES ============ -->
    <div class="tab-pane fade" id="tab-packages" role="tabpanel">
      <div class="d-flex justify-content-end mb-3">
        <button
          type="button"
          class="btn btn-accent btn-sm js-open-hire-pkg"
          data-mode="create"
          data-url="{{ route('api.v1.admin.hire.packages.store') }}"
        >
          <i class="fa-solid fa-plus me-2"></i>Add Package
        </button>
      </div>

      <div class="row g-4">
        @forelse ($packages as $pkg)
          <div class="col-md-6 col-xl-4">
            <div class="a-card h-100 d-flex flex-column">
              <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <div class="d-flex align-items-center gap-2">
                  <span class="stat-icon lime"><i class="{{ $pkg->icon_class ?: 'fa-solid fa-rocket' }}"></i></span>
                  <div>
                    <h5 class="mb-0">{{ $pkg->title }}</h5>
                    <small class="mono text-muted-c">{{ strtoupper($pkg->billing_cycle) }} &middot; Order {{ $pkg->sort_order }}</small>
                  </div>
                </div>
                <span class="badge-s {{ $pkg->is_active ? 'ok' : 'muted' }}">{{ $pkg->is_active ? 'Active' : 'Hidden' }}</span>
              </div>
              <div class="h4 fw-bold text-accent mb-2">{{ $pkg->price_label }}</div>
              <p class="small text-muted-c mb-3">{{ $pkg->subtitle }}</p>
              <ul class="small text-muted-c ps-3 mb-4 flex-grow-1">
                @foreach ($pkg->features_json ?? [] as $feat)
                  <li>{{ $feat }}</li>
                @endforeach
              </ul>
              <div class="d-flex gap-2 justify-content-end">
                <button
                  type="button"
                  class="btn btn-ghost btn-sm js-open-hire-pkg"
                  data-mode="edit"
                  data-url="{{ route('api.v1.admin.hire.packages.update', $pkg) }}"
                  data-package='@json($pkg)'
                >
                  <i class="fa-regular fa-pen-to-square me-1"></i>Edit
                </button>
                <button
                  type="button"
                  class="btn btn-danger-soft btn-sm js-api-delete"
                  data-url="{{ route('api.v1.admin.hire.packages.destroy', $pkg) }}"
                  data-name="{{ $pkg->title }}"
                >
                  <i class="fa-regular fa-trash-can"></i>
                </button>
              </div>
            </div>
          </div>
        @empty
          <div class="col-12"><div class="a-card text-center text-muted-c py-5">No engagement packages configured yet.</div></div>
        @endforelse
      </div>
    </div>

    <!-- ============ PAGE SETTINGS & FAQS ============ -->
    <div class="tab-pane fade" id="tab-hire-settings" role="tabpanel">
      <form
        id="hireSettingsForm"
        class="a-card st-card"
        action="{{ route('api.v1.admin.hire.settings.update') }}"
        data-action="{{ route('api.v1.admin.hire.settings.update') }}"
        novalidate
      >
        @csrf
        @method('put')

        <div class="row g-3">
          <div class="col-12">
            <label class="switch-row">
              <span><b>Available for Hire</b><small>Shows green live dot when ON, amber booked indicator when OFF.</small></span>
              <span class="form-switch-c">
                <input type="hidden" name="hire_is_available" value="0">
                <input type="checkbox" name="hire_is_available" value="1" {{ !empty($hireSettings['hire_is_available']) ? 'checked' : '' }}><span></span>
              </span>
            </label>
          </div>
          <div class="col-md-8">
            <label class="form-label" for="hsStatusText">Availability Status Text</label>
            <input type="text" class="form-control" id="hsStatusText" name="hire_status_text" value="{{ $hireSettings['hire_status_text'] ?? '' }}">
          </div>
          <div class="col-md-4">
            <label class="form-label" for="hsReplyTime">Response Time</label>
            <input type="text" class="form-control mono" id="hsReplyTime" name="hire_response_time" value="{{ $hireSettings['hire_response_time'] ?? '< 24 Hours' }}">
          </div>
          <div class="col-12">
            <label class="form-label" for="hsHeroTitle">Hero Headline</label>
            <input type="text" class="form-control" id="hsHeroTitle" name="hire_hero_title" value="{{ $hireSettings['hire_hero_title'] ?? '' }}">
          </div>
          <div class="col-12">
            <label class="form-label" for="hsHeroSub">Hero Subtitle</label>
            <textarea class="form-control" id="hsHeroSub" name="hire_hero_subtitle" rows="2">{{ $hireSettings['hire_hero_subtitle'] ?? '' }}</textarea>
          </div>
          <div class="col-12">
            <label class="form-label" for="hsBooking">Discovery Call Booking URL <small class="text-muted-c fw-normal">Calendly / Google Meet</small></label>
            <input type="url" class="form-control" id="hsBooking" name="hire_booking_url" value="{{ $hireSettings['hire_booking_url'] ?? '' }}" placeholder="https://calendly.com/...">
          </div>

          <div class="col-12 pt-3 border-top border-secondary border-opacity-10">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="mb-0">Hiring FAQs</h5>
              <button type="button" class="btn btn-ghost btn-sm" id="addHireFaqBtn"><i class="fa-solid fa-plus me-1"></i>Add FAQ</button>
            </div>
            <div id="hireFaqRows" class="d-grid gap-3">
              @foreach ($faqs as $idx => $faq)
                <div class="p-3 rounded-3 hire-faq-row" style="background:var(--card-2);border:1px solid var(--border);">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="mono small text-muted-c">FAQ Item</span>
                    <button type="button" class="act-btn danger js-remove-faq" title="Remove FAQ"><i class="fa-regular fa-trash-can"></i></button>
                  </div>
                  <input type="text" class="form-control mb-2 js-faq-q" placeholder="Question" value="{{ $faq['question'] ?? '' }}">
                  <textarea class="form-control js-faq-a" rows="2" placeholder="Answer">{{ $faq['answer'] ?? '' }}</textarea>
                </div>
              @endforeach
            </div>
          </div>

          <div class="col-12 pt-2 d-flex justify-content-end">
            <button type="submit" class="btn btn-accent"><i class="fa-solid fa-floppy-disk me-2"></i>Save Hire Page Settings</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Inquiry Detail / Update Modal -->
  <div class="modal fade" id="inquiryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <form class="modal-content" id="inquiryUpdateForm" novalidate>
        <div class="modal-header">
          <h5 class="modal-title" id="inqModalTitle">Inquiry Details</h5>
          <button type="button" class="icon-btn" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
          <div class="row g-3 mb-3">
            <div class="col-md-6"><small class="text-muted-c d-block">Client</small><b id="inqName">—</b><div class="small text-muted-c" id="inqContact">—</div></div>
            <div class="col-md-6"><small class="text-muted-c d-block">Engagement / Service</small><b id="inqEngagement">—</b><div class="small text-muted-c" id="inqMeta">—</div></div>
            <div class="col-12">
              <small class="text-muted-c d-block mb-1">Project Brief</small>
              <div class="p-3 rounded-3 small" id="inqBrief" style="background:var(--card-2);border:1px solid var(--border);white-space:pre-wrap;"></div>
              <a href="#" id="inqAttachmentLink" class="btn btn-ghost btn-sm mt-2 d-none" target="_blank" rel="noopener">
                <i class="fa-solid fa-paperclip me-1"></i>Download Attachment
              </a>
            </div>
            <div class="col-md-5">
              <label class="form-label" for="inqStatus">Pipeline Status</label>
              <select class="form-select" id="inqStatus" name="status">
                @foreach ($statuses as $key => $meta)
                  <option value="{{ $key }}">{{ $meta['label'] }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-12">
              <label class="form-label" for="inqNotes">Internal Admin Notes</label>
              <textarea class="form-control" id="inqNotes" name="admin_notes" rows="3" placeholder="Private follow-up notes, call summary, estimate sent…"></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-accent btn-sm"><i class="fa-solid fa-floppy-disk me-1"></i>Save Update</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Engagement Package Create/Edit Modal -->
  <div class="modal fade" id="hirePackageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form class="modal-content" id="hirePackageForm" novalidate>
        <div class="modal-header">
          <h5 class="modal-title" id="hpModalTitle">Engagement Package</h5>
          <button type="button" class="icon-btn" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-12"><label class="form-label">Title *</label><input type="text" class="form-control" name="title" required></div>
            <div class="col-12"><label class="form-label">Subtitle</label><input type="text" class="form-control" name="subtitle"></div>
            <div class="col-md-6"><label class="form-label">Price Label *</label><input type="text" class="form-control" name="price_label" placeholder="Starting at $800" required></div>
            <div class="col-md-6">
              <label class="form-label">Billing Cycle *</label>
              <select class="form-select" name="billing_cycle">
                <option value="fixed">Fixed</option>
                <option value="monthly">Monthly</option>
                <option value="hourly">Hourly</option>
              </select>
            </div>
            <div class="col-md-6"><label class="form-label">Badge Text</label><input type="text" class="form-control" name="badge_text" placeholder="MOST POPULAR"></div>
            <div class="col-md-3"><label class="form-label">Icon Class</label><input type="text" class="form-control mono" name="icon_class" value="fa-solid fa-rocket"></div>
            <div class="col-md-3"><label class="form-label">Sort Order</label><input type="number" class="form-control" name="sort_order" value="1" min="0"></div>
            <div class="col-12"><label class="form-label">Features <small class="text-muted-c fw-normal">one per line</small></label><textarea class="form-control" name="features_text" rows="4"></textarea></div>
            <div class="col-6">
              <label class="switch-row"><span><b>Featured</b></span><span class="form-switch-c"><input type="checkbox" name="is_featured" value="1"><span></span></span></label>
            </div>
            <div class="col-6">
              <label class="switch-row"><span><b>Active</b></span><span class="form-switch-c"><input type="checkbox" name="is_active" value="1" checked><span></span></span></label>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-accent btn-sm"><i class="fa-solid fa-floppy-disk me-1"></i>Save Package</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
  <script src="{{ asset('assets/admin/js/modules/hire-admin.js') }}"></script>
@endpush
