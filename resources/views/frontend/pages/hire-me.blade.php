@extends('layouts.app')

@section('title', $page->meta_title ?? 'Hire Me — Khayrul Islam Shanto')
@section('meta_description', $page->meta_description ?? 'Hire Khayrul Islam Shanto for Laravel web applications, e-commerce platforms, or team leadership.')

@section('content')
@php
  $isAvailable = (bool) ($hireSettings['hire_is_available'] ?? true);
  $statusText = (string) ($hireSettings['hire_status_text'] ?? 'Available for Q1/Q2 Projects & Team Lead Roles');
  $heroTitle = (string) ($hireSettings['hire_hero_title'] ?? "Let's build something reliable & scalable.");
  $heroSubtitle = (string) ($hireSettings['hire_hero_subtitle'] ?? 'Share your project scope, retainer needs, or architecture challenge.');
  $responseTime = (string) ($hireSettings['hire_response_time'] ?? '< 24 Hours');
  $bookingUrl = trim((string) ($hireSettings['hire_booking_url'] ?? ''));
  $waNumber = preg_replace('/\D+/', '', (string) ($siteSettings['whatsapp_number'] ?? '8801835061968'));
  $budgetOptions = ['$500 – $1k', '$1k – $3k', '$3k – $7k', '$7k+', 'Monthly Retainer'];
  $timelineOptions = ['Urgent (< 2 Weeks)', '1–2 Months', '3+ Months', 'Flexible'];
@endphp

<section class="page-hero">
  <div class="container">
    <nav class="crumb mono small mb-3" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a><span>/</span><span>Hire Me</span>
    </nav>

    <div class="row align-items-end g-4">
      <div class="col-lg-8">
        <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill mb-3 mono small" style="background:var(--card);border:1px solid var(--border);">
          <span style="width:9px;height:9px;border-radius:50%;display:inline-block;background:{{ $isAvailable ? '#22c55e' : '#f59e0b' }};box-shadow:0 0 0 4px {{ $isAvailable ? 'rgba(34,197,94,.2)' : 'rgba(245,158,11,.2)' }};"></span>
          <span>{{ $statusText }}</span>
        </div>

        <h1 class="page-title mb-3">{{ $heroTitle }}</h1>
        <p class="lead text-muted-c mb-4" style="max-width:62ch;">{{ $heroSubtitle }}</p>

        <div class="d-flex flex-wrap gap-2 mb-4">
          <span class="badge rounded-pill px-3 py-2 mono fw-normal" style="background:var(--card);border:1px solid var(--border);color:var(--text);">
            <i class="fa-regular fa-clock text-accent me-2"></i>Reply: {{ $responseTime }}
          </span>
          <span class="badge rounded-pill px-3 py-2 mono fw-normal" style="background:var(--card);border:1px solid var(--border);color:var(--text);">
            <i class="fa-solid fa-location-dot text-accent me-2"></i>Dhaka, GMT+6 &middot; Remote
          </span>
        </div>

        <div class="d-flex flex-wrap gap-3">
          <a href="#discoveryForm" class="btn btn-accent">
            <i class="fa-solid fa-paper-plane me-2"></i>Start Project Brief
          </a>
          @if ($bookingUrl !== '')
            <a href="{{ $bookingUrl }}" target="_blank" rel="noopener" class="btn btn-ghost" data-track-event="hire_me_click">
              <i class="fa-regular fa-calendar-check me-2"></i>Book a Discovery Call
            </a>
          @endif
          <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener" class="btn btn-ghost">
            <i class="fa-brands fa-whatsapp me-2"></i>WhatsApp Direct
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Engagement Models -->
<section class="py-5">
  <div class="container">
    <div class="mb-4">
      <span class="mono small text-accent">01 — Engagement Models</span>
      <h2 class="h2 fw-bold mt-1 mb-2">Choose how we work together</h2>
      <p class="text-muted-c mb-0">Flexible options tailored for startups, agencies, and growing businesses.</p>
    </div>

    <div class="row g-4">
      @foreach ($packages as $pkg)
        <div class="col-md-6 col-lg-4">
          <div class="h-100 p-4 rounded-4 d-flex flex-column position-relative" style="background:var(--card);border:1px solid {{ !empty($pkg['is_featured']) ? 'var(--accent)' : 'var(--border)' }};">
            @if (!empty($pkg['badge_text']))
              <span class="badge rounded-pill mono small align-self-start mb-3" style="background:rgba(198,244,50,.15);color:var(--accent);border:1px solid rgba(198,244,50,.35);">
                {{ $pkg['badge_text'] }}
              </span>
            @endif

            <div class="d-flex align-items-center gap-3 mb-3">
              <span class="d-inline-flex align-items-center justify-content-center rounded-3" style="width:46px;height:46px;background:var(--card-2);color:var(--accent);font-size:1.15rem;">
                <i class="{{ $pkg['icon_class'] ?: 'fa-solid fa-rocket' }}"></i>
              </span>
              <div>
                <h3 class="h5 fw-bold mb-0">{{ $pkg['title'] }}</h3>
                <small class="mono text-muted-c text-uppercase">{{ $pkg['billing_cycle'] }}</small>
              </div>
            </div>

            @if (!empty($pkg['subtitle']))
              <p class="text-muted-c small mb-3">{{ $pkg['subtitle'] }}</p>
            @endif

            <div class="h3 fw-bold mb-3" style="color:var(--accent);">{{ $pkg['price_label'] }}</div>

            <ul class="list-unstyled d-grid gap-2 small mb-4 flex-grow-1">
              @foreach ($pkg['features_json'] ?? [] as $feature)
                <li class="d-flex gap-2 align-items-start">
                  <i class="fa-solid fa-circle-check text-accent mt-1"></i>
                  <span>{{ $feature }}</span>
                </li>
              @endforeach
            </ul>

            <button
              type="button"
              class="btn {{ !empty($pkg['is_featured']) ? 'btn-accent' : 'btn-ghost' }} w-100 js-select-plan"
              data-plan="{{ $pkg['title'] }}"
            >
              Select Plan <i class="fa-solid fa-arrow-down ms-2"></i>
            </button>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- Project Discovery Form -->
<section class="py-5" id="discoveryForm">
  <div class="container">
    <div class="row g-4 g-lg-5 align-items-start">
      <div class="col-lg-5">
        <span class="mono small text-accent">02 — Project Discovery</span>
        <h2 class="h2 fw-bold mt-1 mb-3">Tell me about your project</h2>
        <p class="text-muted-c mb-4">The more context you share, the sharper my estimate and architecture proposal will be.</p>

        <div class="d-grid gap-3">
          <div class="p-3 rounded-3 d-flex gap-3 align-items-start" style="background:var(--card);border:1px solid var(--border);">
            <span class="mono text-accent fw-bold">01</span>
            <div><b class="d-block">Discovery &amp; Scope</b><small class="text-muted-c">We review goals, integrations, and timeline in a brief call or written thread.</small></div>
          </div>
          <div class="p-3 rounded-3 d-flex gap-3 align-items-start" style="background:var(--card);border:1px solid var(--border);">
            <span class="mono text-accent fw-bold">02</span>
            <div><b class="d-block">Architecture &amp; Proposal</b><small class="text-muted-c">Clear deliverables, milestones, tech stack, and fixed or monthly quote.</small></div>
          </div>
          <div class="p-3 rounded-3 d-flex gap-3 align-items-start" style="background:var(--card);border:1px solid var(--border);">
            <span class="mono text-accent fw-bold">03</span>
            <div><b class="d-block">Build, Review &amp; Launch</b><small class="text-muted-c">Clean Laravel code, staging previews, production deployment, and handover.</small></div>
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <form
          id="hireMeForm"
          class="p-4 p-md-5 rounded-4"
          style="background:var(--card);border:1px solid var(--border);"
          data-action="{{ route('api.v1.hire-me.store') }}"
          enctype="multipart/form-data"
          novalidate
        >
          <div class="hp-field" aria-hidden="true">
            <label for="hp_website_hire">Leave this field blank</label>
            <input type="text" id="hp_website_hire" name="website" tabindex="-1" autocomplete="off">
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label" for="hireName">Full Name *</label>
              <input type="text" class="form-control" id="hireName" name="name" placeholder="Your name" required>
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="hireEmail">Email Address *</label>
              <input type="email" class="form-control" id="hireEmail" name="email" placeholder="you@company.com" required>
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="hirePhone">WhatsApp / Phone</label>
              <input type="text" class="form-control" id="hirePhone" name="phone" placeholder="+880 1XXX-XXXXXX">
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="hireCompany">Company / Agency</label>
              <input type="text" class="form-control" id="hireCompany" name="company_name" placeholder="Optional">
              <div class="invalid-feedback"></div>
            </div>

            <div class="col-md-6">
              <label class="form-label" for="hireEngagement">Engagement Type *</label>
              <select class="form-select" id="hireEngagement" name="engagement_type" required>
                @foreach ($packages as $pkg)
                  <option value="{{ $pkg['title'] }}">{{ $pkg['title'] }}</option>
                @endforeach
                @if (empty($packages))
                  <option value="Custom Web / App Build">Custom Web / App Build</option>
                  <option value="Dedicated Laravel Retainer">Dedicated Laravel Retainer</option>
                  <option value="Architecture & Server Audit">Architecture &amp; Server Audit</option>
                @endif
              </select>
              <div class="invalid-feedback"></div>
            </div>

            <div class="col-md-6">
              <label class="form-label" for="hireService">Primary Service *</label>
              <select class="form-select" id="hireService" name="service_needed" required>
                @foreach ($services as $svc)
                  <option value="{{ $svc }}">{{ $svc }}</option>
                @endforeach
                @if (empty($services))
                  <option value="Web Development">Web Development</option>
                  <option value="E-Commerce Solutions">E-Commerce Solutions</option>
                  <option value="Custom Application">Custom Application</option>
                @endif
              </select>
              <div class="invalid-feedback"></div>
            </div>

            <div class="col-12">
              <label class="form-label d-block">Estimated Budget</label>
              <div class="d-flex flex-wrap gap-2">
                @foreach ($budgetOptions as $idx => $budget)
                  <input type="radio" class="btn-check" name="budget_range" id="budget_{{ $idx }}" value="{{ $budget }}" {{ $idx === 1 ? 'checked' : '' }}>
                  <label class="btn btn-ghost btn-sm" for="budget_{{ $idx }}">{{ $budget }}</label>
                @endforeach
              </div>
            </div>

            <div class="col-12">
              <label class="form-label d-block">Target Timeline</label>
              <div class="d-flex flex-wrap gap-2">
                @foreach ($timelineOptions as $idx => $time)
                  <input type="radio" class="btn-check" name="timeline" id="timeline_{{ $idx }}" value="{{ $time }}" {{ $idx === 1 ? 'checked' : '' }}>
                  <label class="btn btn-ghost btn-sm" for="timeline_{{ $idx }}">{{ $time }}</label>
                @endforeach
              </div>
            </div>

            <div class="col-12">
              <label class="form-label" for="hireBrief">Project Brief *</label>
              <textarea class="form-control" id="hireBrief" name="project_brief" rows="4" placeholder="Describe what you're building, key features, integrations, or current pain points…" required></textarea>
              <div class="invalid-feedback"></div>
            </div>

            <div class="col-12">
              <label class="form-label" for="hireAttachment">Attach Brief / Spec <small class="text-muted-c fw-normal">(optional · PDF, DOC, ZIP, PNG/JPG · max 5MB)</small></label>
              <input type="file" class="form-control" id="hireAttachment" name="attachment" accept=".pdf,.doc,.docx,.zip,.png,.jpg,.jpeg">
              <div class="invalid-feedback"></div>
            </div>

            <div class="col-12 pt-2">
              <button type="submit" class="btn btn-accent w-100 py-3">
                <i class="fa-solid fa-paper-plane me-2"></i>Send Project Inquiry
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- FAQs -->
@if (!empty($faqs))
<section class="py-5">
  <div class="container">
    <div class="mb-4 text-center">
      <span class="mono small text-accent">03 — FAQ</span>
      <h2 class="h2 fw-bold mt-1">Common hiring questions</h2>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="accordion" id="hireFaqAccordion">
          @foreach ($faqs as $idx => $faq)
            <div class="accordion-item mb-3 rounded-3 overflow-hidden" style="background:var(--card);border:1px solid var(--border);">
              <h3 class="accordion-header">
                <button class="accordion-button {{ $idx === 0 ? '' : 'collapsed' }} fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#hireFaq_{{ $idx }}" style="background:var(--card);color:var(--text);box-shadow:none;">
                  {{ $faq['question'] ?? '' }}
                </button>
              </h3>
              <div id="hireFaq_{{ $idx }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}" data-bs-parent="#hireFaqAccordion">
                <div class="accordion-body text-muted-c">
                  {{ $faq['answer'] ?? '' }}
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>
@endif
@endsection

@push('scripts')
  <script src="{{ asset('assets/frontend/js/modules/hire-me.js') }}"></script>
@endpush
