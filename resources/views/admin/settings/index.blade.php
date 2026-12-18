@extends('layouts.admin')

@section('title', 'Settings — Admin · khayrul.dev')
@section('page_title', 'Settings')

@section('content')
@php
  $s = $settingMap ?? [];
  $logoUrl = !empty($s['site_logo']) ? asset($s['site_logo']) : asset('assets/frontend/img/profile.svg');
  $faviconUrl = !empty($s['site_favicon']) ? asset($s['site_favicon']) : asset('assets/frontend/img/profile.svg');
  $photoUrl = !empty($s['profile_photo']) ? asset($s['profile_photo']) : asset('assets/frontend/img/profile.svg');
  $ogUrl = !empty($s['seo_og_image']) ? asset($s['seo_og_image']) : asset('assets/frontend/img/projects/multi-vendor-marketplace.svg');
  $accent = $s['accent_color'] ?? '#c6f432';
  $accentSwatches = ['#c6f432', '#38bdf8', '#a78bfa', '#fb7185', '#f59e0b', '#22c55e'];
  $defTheme = $s['default_theme'] ?? 'dark';
@endphp

  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Settings</div>
      <h1>Settings</h1>
      <p>Manage your website identity, profile, branding, social links, SEO and cache.</p>
    </div>
    <div class="head-actions">
      <button type="submit" form="settingsForm" class="btn btn-accent"><i class="fa-solid fa-floppy-disk me-2"></i>Save changes</button>
    </div>
  </div>

  <div class="settings-layout">
    <aside class="st-nav-wrap">
      <nav class="st-nav js-hash-tabs" role="tablist" id="settingsTabs">
        <button class="st-tab active" data-bs-toggle="pill" data-bs-target="#tab-general" type="button" role="tab" data-hash="general">
          <i class="fa-solid fa-sliders"></i><span><b>General</b><small>Site name, logo, status</small></span>
        </button>
        <button class="st-tab" data-bs-toggle="pill" data-bs-target="#tab-profile" type="button" role="tab" data-hash="profile">
          <i class="fa-solid fa-user"></i><span><b>Profile &amp; CV</b><small>Public bio, stats, resume</small></span>
        </button>
        <button class="st-tab" data-bs-toggle="pill" data-bs-target="#tab-social" type="button" role="tab" data-hash="social">
          <i class="fa-solid fa-share-nodes"></i><span><b>Social Links</b><small>GitHub, LinkedIn &amp; X</small></span>
        </button>
        <button class="st-tab" data-bs-toggle="pill" data-bs-target="#tab-appearance" type="button" role="tab" data-hash="appearance">
          <i class="fa-solid fa-palette"></i><span><b>Appearance</b><small>Theme, accent color</small></span>
        </button>
        <button class="st-tab" data-bs-toggle="pill" data-bs-target="#tab-email" type="button" role="tab" data-hash="email">
          <i class="fa-solid fa-envelope-open-text"></i><span><b>Notifications</b><small>Alerts &amp; contact routing</small></span>
        </button>
        <button class="st-tab" data-bs-toggle="pill" data-bs-target="#tab-mail" type="button" role="tab" data-hash="mail">
          <i class="fa-solid fa-server"></i><span><b>Mail / SMTP</b><small>Dynamic email &amp; test</small></span>
        </button>
        <button class="st-tab" data-bs-toggle="pill" data-bs-target="#tab-seo" type="button" role="tab" data-hash="seo">
          <i class="fa-solid fa-magnifying-glass-chart"></i><span><b>SEO &amp; OG</b><small>Meta tags &amp; share image</small></span>
        </button>
        <button class="st-tab" data-bs-toggle="pill" data-bs-target="#tab-security" type="button" role="tab" data-hash="security">
          <i class="fa-solid fa-shield-halved"></i><span><b>Security</b><small>Admin password</small></span>
        </button>
        <button class="st-tab" data-bs-toggle="pill" data-bs-target="#tab-backup" type="button" role="tab" data-hash="backup">
          <i class="fa-solid fa-database"></i><span><b>Cache &amp; Data</b><small>Clear site caches</small></span>
        </button>
      </nav>
    </aside>

    <div class="st-content">
      <form
        id="settingsForm"
        class="tab-content js-api-form"
        data-action="{{ route('api.v1.admin.settings.update') }}"
        data-method="PUT"
        data-reload="true"
        enctype="multipart/form-data"
        novalidate
      >
        <!-- ============ GENERAL ============ -->
        <div class="tab-pane fade show active" id="tab-general" role="tabpanel">
          <div class="st-head"><h4>General settings</h4><p>Core identity used across the website and header.</p></div>
          <div class="a-card st-card">
            <div class="st-card-head"><h5>Site information</h5><small>Shown in the navbar, footer, and title tags.</small></div>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label" for="stSiteName">Site name / brand</label>
                <input type="text" class="form-control" id="stSiteName" name="settings[site_name]" value="{{ $s['site_name'] ?? 'khayrul.dev' }}">
              </div>
              <div class="col-md-6">
                <label class="form-label" for="stAvailability">Availability badge</label>
                <input type="text" class="form-control" id="stAvailability" name="settings[availability_text]" value="{{ $s['availability_text'] ?? 'Available for projects · Remote · Dhaka, GMT+6' }}">
              </div>
              <div class="col-md-6">
                <label class="form-label" for="stSiteUrl">Site URL</label>
                <div class="input-group-c"><span><i class="fa-solid fa-globe"></i></span><input type="url" class="form-control" id="stSiteUrl" name="settings[site_url]" value="{{ $s['site_url'] ?? 'https://khayrul.dev' }}"></div>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="stAdminEmail">Contact email</label>
                <div class="input-group-c"><span><i class="fa-solid fa-envelope"></i></span><input type="email" class="form-control" id="stAdminEmail" name="settings[contact_email]" value="{{ $s['contact_email'] ?? 'hello@khayrul.dev' }}"></div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Logo</label>
                <div class="upload-box round">
                  <img src="{{ $logoUrl }}" alt="Logo preview" class="up-preview">
                  <div>
                    <label class="btn btn-ghost btn-sm mb-1"><i class="fa-solid fa-cloud-arrow-up me-2"></i>Upload<input type="file" name="logo" accept="image/*" class="js-preview" hidden></label>
                    <small class="d-block">PNG or SVG &middot; max 5MB</small>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Favicon</label>
                <div class="upload-box round sm">
                  <img src="{{ $faviconUrl }}" alt="Favicon preview" class="up-preview">
                  <div>
                    <label class="btn btn-ghost btn-sm mb-1"><i class="fa-solid fa-cloud-arrow-up me-2"></i>Upload<input type="file" name="favicon" accept="image/*" class="js-preview" hidden></label>
                    <small class="d-block">PNG or SVG</small>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="a-card st-card">
            <div class="st-card-head"><h5>Site status</h5><small>Availability indicator and maintenance toggle.</small></div>
            <label class="switch-row mb-2">
              <span><b>Show "Available for projects" badge</b><small>Displays the active green badge in the hero section.</small></span>
              <span class="form-switch-c">
                <input type="hidden" name="settings[show_availability]" value="0">
                <input type="checkbox" class="js-bool-input" name="settings[show_availability]" value="1" {{ ($s['show_availability'] ?? '1') !== '0' ? 'checked' : '' }}><span></span>
              </span>
            </label>
            <label class="switch-row">
              <span><b>Maintenance mode</b><small>Show maintenance notice while working offline.</small></span>
              <span class="form-switch-c">
                <input type="hidden" name="settings[maintenance_mode]" value="0">
                <input type="checkbox" class="js-bool-input" name="settings[maintenance_mode]" value="1" {{ ($s['maintenance_mode'] ?? '0') === '1' ? 'checked' : '' }}><span></span>
              </span>
            </label>
          </div>
        </div>

        <!-- ============ PROFILE & CV ============ -->
        <div class="tab-pane fade" id="tab-profile" role="tabpanel">
          <div class="st-head"><h4>Profile &amp; Resume</h4><p>Shown on the public Home hero, About, and Contact sections.</p></div>
          <div class="a-card st-card">
            <div class="st-card-head"><h5>Personal details</h5><small>Public engineer profile and key portfolio counters.</small></div>
            <div class="row g-3">
              <div class="col-12">
                <div class="profile-up">
                  <img src="{{ $photoUrl }}" alt="Profile photo" class="up-preview">
                  <div>
                    <b>Profile photo</b>
                    <small class="d-block mb-2">Square portrait image &middot; JPG, PNG, WebP or SVG</small>
                    <label class="btn btn-ghost btn-sm"><i class="fa-solid fa-camera me-2"></i>Change photo<input type="file" name="profile_photo" accept="image/*" class="js-preview" hidden></label>
                  </div>
                </div>
              </div>
              <div class="col-md-6"><label class="form-label" for="stOwnerName">Full name</label><input type="text" class="form-control" id="stOwnerName" name="settings[owner_name]" value="{{ $s['owner_name'] ?? 'Khayrul Islam Shanto' }}"></div>
              <div class="col-md-6"><label class="form-label" for="stRoleTitle">Professional title</label><input type="text" class="form-control" id="stRoleTitle" name="settings[role_title]" value="{{ $s['role_title'] ?? 'Web Engineer & Laravel Team Lead' }}"></div>
              <div class="col-md-6"><label class="form-label" for="stLocation">Location</label><div class="input-group-c"><span><i class="fa-solid fa-location-dot"></i></span><input type="text" class="form-control" id="stLocation" name="settings[location]" value="{{ $s['location'] ?? 'Araihazar, Dhaka, Bangladesh' }}"></div></div>
              <div class="col-md-6"><label class="form-label" for="stPhone">Phone / WhatsApp</label><div class="input-group-c"><span><i class="fa-brands fa-whatsapp"></i></span><input type="text" class="form-control" id="stPhone" name="settings[contact_phone]" value="{{ $s['contact_phone'] ?? '01835-061968' }}"></div></div>
              <div class="col-md-3 col-6"><label class="form-label" for="stYears">Years exp.</label><input type="text" class="form-control" id="stYears" name="settings[years_experience]" value="{{ $s['years_experience'] ?? '5+' }}"></div>
              <div class="col-md-3 col-6"><label class="form-label" for="stProjs">Projects</label><input type="text" class="form-control" id="stProjs" name="settings[projects_delivered]" value="{{ $s['projects_delivered'] ?? '50+' }}"></div>
              <div class="col-md-3 col-6"><label class="form-label" for="stCos">Companies</label><input type="text" class="form-control" id="stCos" name="settings[companies_count]" value="{{ $s['companies_count'] ?? '4' }}"></div>
              <div class="col-md-3 col-6"><label class="form-label" for="stClients">Happy clients</label><input type="text" class="form-control" id="stClients" name="settings[happy_clients]" value="{{ $s['happy_clients'] ?? '30+' }}"></div>
              <div class="col-12">
                <label class="form-label" for="stBio">Short bio</label>
                <textarea class="form-control" id="stBio" name="settings[bio_short]" rows="3">{{ $s['bio_short'] ?? '' }}</textarea>
              </div>
              <div class="col-12">
                <label class="form-label">CV / Resume (PDF)</label>
                <div class="file-row">
                  <span class="file-ico"><i class="fa-regular fa-file-pdf"></i></span>
                  <span class="flex-grow-1 min-w-0">
                    <b class="js-file-name text-truncate d-block">{{ !empty($s['cv_path']) ? basename($s['cv_path']) : 'No PDF uploaded yet' }}</b>
                    <small class="d-block">PDF &middot; max 5MB &middot; served by the "Download CV" button</small>
                  </span>
                  <label class="btn btn-ghost btn-sm mb-0"><i class="fa-solid fa-upload me-2"></i>Upload PDF<input type="file" name="cv_file" accept="application/pdf" class="js-file" hidden></label>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- ============ SOCIAL LINKS ============ -->
        <div class="tab-pane fade" id="tab-social" role="tabpanel">
          <div class="st-head"><h4>Social links</h4><p>Shown in the hero, footer, and mobile menu.</p></div>
          <div class="a-card st-card">
            <div class="st-card-head"><h5>Profiles</h5><small>Leave blank to hide any social icon.</small></div>
            <div class="row g-3">
              <div class="col-md-6"><label class="form-label" for="stGh">GitHub</label><div class="input-group-c"><span><i class="fa-brands fa-github"></i></span><input type="url" class="form-control" id="stGh" name="settings[github_url]" value="{{ $s['github_url'] ?? 'https://github.com/coderkhayrul' }}"></div></div>
              <div class="col-md-6"><label class="form-label" for="stLi">LinkedIn</label><div class="input-group-c"><span><i class="fa-brands fa-linkedin-in"></i></span><input type="url" class="form-control" id="stLi" name="settings[linkedin_url]" value="{{ $s['linkedin_url'] ?? 'https://linkedin.com/in/coderkhayrul' }}"></div></div>
              <div class="col-md-6"><label class="form-label" for="stFb">Facebook</label><div class="input-group-c"><span><i class="fa-brands fa-facebook-f"></i></span><input type="url" class="form-control" id="stFb" name="settings[facebook_url]" value="{{ $s['facebook_url'] ?? 'https://facebook.com/coderkhayrul' }}"></div></div>
              <div class="col-md-6"><label class="form-label" for="stX">X (Twitter)</label><div class="input-group-c"><span><i class="fa-brands fa-x-twitter"></i></span><input type="url" class="form-control" id="stX" name="settings[x_url]" value="{{ $s['x_url'] ?? 'https://x.com/coderkhayrul' }}"></div></div>
              <div class="col-md-6"><label class="form-label" for="stWa">WhatsApp Number</label><div class="input-group-c"><span><i class="fa-brands fa-whatsapp"></i></span><input type="text" class="form-control" id="stWa" name="settings[whatsapp_number]" value="{{ $s['whatsapp_number'] ?? '+8801835061968' }}"></div></div>
              <div class="col-md-6"><label class="form-label" for="stGhUser">GitHub Username</label><div class="input-group-c"><span><i class="fa-solid fa-at"></i></span><input type="text" class="form-control" id="stGhUser" name="settings[github_username]" value="{{ $s['github_username'] ?? 'coderkhayrul' }}"></div></div>
            </div>
          </div>
        </div>

        <!-- ============ APPEARANCE ============ -->
        <div class="tab-pane fade" id="tab-appearance" role="tabpanel">
          <div class="st-head"><h4>Appearance</h4><p>Configure default theme and brand tokens.</p></div>
          <div class="a-card st-card">
            <div class="st-card-head"><h5>Default theme</h5><small>Visitors can still toggle between Dark and Light.</small></div>
            <div class="theme-grid">
              <label class="theme-opt"><input type="radio" name="settings[default_theme]" value="dark" {{ $defTheme === 'dark' ? 'checked' : '' }}><span class="theme-prev dark"><i></i><i></i><i></i></span><b><i class="fa-solid fa-moon me-2"></i>Dark</b></label>
              <label class="theme-opt"><input type="radio" name="settings[default_theme]" value="light" {{ $defTheme === 'light' ? 'checked' : '' }}><span class="theme-prev light"><i></i><i></i><i></i></span><b><i class="fa-solid fa-sun me-2"></i>Light</b></label>
            </div>
          </div>

          <div class="a-card st-card">
            <div class="st-card-head"><h5>Brand colors</h5><small>Electric Lime &amp; Deep Navy palette defaults.</small></div>
            <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
              <div class="swatches">
                @foreach ($accentSwatches as $hex)
                  <label class="swatch" style="--c:{{ $hex }}">
                    <input type="radio" name="accent_swatch" value="{{ $hex }}" {{ strtolower($accent) === strtolower($hex) ? 'checked' : '' }}><span></span>
                  </label>
                @endforeach
              </div>
              <label class="custom-color">
                <input type="color" name="settings[accent_color]" value="{{ $accent }}" id="accentPicker">
                <span class="mono" id="accentHex">{{ $accent }}</span>
              </label>
            </div>
            <div class="row g-3">
              <div class="col-md-4"><label class="form-label" for="cBgDark">Dark Background</label><input type="color" class="form-control form-control-color w-100" id="cBgDark" name="settings[bg_dark]" value="{{ $s['bg_dark'] ?? '#060b16' }}"></div>
              <div class="col-md-4"><label class="form-label" for="cCardDark">Card Surface</label><input type="color" class="form-control form-control-color w-100" id="cCardDark" name="settings[card_dark]" value="{{ $s['card_dark'] ?? '#0d1629' }}"></div>
              <div class="col-md-4"><label class="form-label" for="cAccent2">Secondary Accent</label><input type="color" class="form-control form-control-color w-100" id="cAccent2" name="settings[accent_secondary]" value="{{ $s['accent_secondary'] ?? '#38bdf8' }}"></div>
            </div>
          </div>
        </div>

        <!-- ============ NOTIFICATIONS ============ -->
        <div class="tab-pane fade" id="tab-email" role="tabpanel">
          <div class="st-head"><h4>Notifications &amp; Contact</h4><p>How incoming inquiries and comments trigger notifications.</p></div>
          <div class="a-card st-card">
            <div class="st-card-head"><h5>Alerts</h5><small>Choose which events send email notifications.</small></div>
            <div class="mb-3">
              <label class="form-label" for="stNotifyTo">Notification recipient email</label>
              <div class="input-group-c"><span><i class="fa-solid fa-inbox"></i></span><input type="email" class="form-control" id="stNotifyTo" name="settings[contact_to]" value="{{ $s['contact_to'] ?? ($s['contact_email'] ?? 'hello@khayrul.dev') }}"></div>
            </div>
            <label class="switch-row mb-2"><span><b>New contact message</b><small>Notify when a visitor submits the contact form.</small></span><span class="form-switch-c"><input type="hidden" name="settings[notify_message]" value="0"><input type="checkbox" class="js-bool-input" name="settings[notify_message]" value="1" {{ ($s['notify_message'] ?? '1') !== '0' ? 'checked' : '' }}><span></span></span></label>
            <label class="switch-row mb-2"><span><b>New blog comment</b><small>Notify when a reader leaves a comment.</small></span><span class="form-switch-c"><input type="hidden" name="settings[notify_comment]" value="0"><input type="checkbox" class="js-bool-input" name="settings[notify_comment]" value="1" {{ ($s['notify_comment'] ?? '1') !== '0' ? 'checked' : '' }}><span></span></span></label>
            <label class="switch-row"><span><b>New newsletter subscriber</b><small>Notify when someone joins the mailing list.</small></span><span class="form-switch-c"><input type="hidden" name="settings[notify_subscriber]" value="0"><input type="checkbox" class="js-bool-input" name="settings[notify_subscriber]" value="1" {{ ($s['notify_subscriber'] ?? '0') === '1' ? 'checked' : '' }}><span></span></span></label>
          </div>
        </div>

        <!-- ============ SEO & OG ============ -->
        <div class="tab-pane fade" id="tab-seo" role="tabpanel">
          <div class="st-head"><h4>SEO Defaults</h4><p>Fallback title, description and social share image.</p></div>
          <div class="a-card st-card">
            <div class="row g-3">
              <div class="col-12">
                <label class="form-label" for="metaTitle">Default meta title</label>
                <input type="text" class="form-control" id="metaTitle" name="settings[seo_default_title]" value="{{ $s['seo_default_title'] ?? '' }}">
              </div>
              <div class="col-12">
                <label class="form-label" for="metaDesc">Default meta description</label>
                <textarea class="form-control" id="metaDesc" name="settings[seo_default_description]" rows="3">{{ $s['seo_default_description'] ?? '' }}</textarea>
              </div>
              <div class="col-12">
                <div class="serp">
                  <small>khayrul.dev</small>
                  <b id="serpTitle">{{ $s['seo_default_title'] ?? 'Khayrul Islam Shanto — Web Engineer & Laravel Team Lead' }}</b>
                  <p id="serpDesc">{{ $s['seo_default_description'] ?? '' }}</p>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Social share image (OG)</label>
                <div class="upload-box wide">
                  <img src="{{ $ogUrl }}" alt="OG preview" class="up-preview">
                  <div>
                    <label class="btn btn-ghost btn-sm mb-1"><i class="fa-solid fa-cloud-arrow-up me-2"></i>Upload<input type="file" name="og_image" accept="image/*" class="js-preview" hidden></label>
                    <small class="d-block">1200&times;630px recommended</small>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- ============ SECURITY (LINK TO PROFILE FORM BELOW) ============ -->
        <div class="tab-pane fade" id="tab-security" role="tabpanel">
          <div class="st-head"><h4>Security</h4><p>Manage administrator credentials safely.</p></div>
          <div class="a-card st-card">
            <div class="st-card-head"><h5>Account password &amp; email</h5><small>Managed via authenticated Laravel Breeze profile controls.</small></div>
            <p class="text-muted-c small mb-3">Update your admin password or email address directly on your Profile page without affecting site settings.</p>
            <a href="{{ route('admin.profile.edit') }}" class="btn btn-accent btn-sm"><i class="fa-solid fa-key me-2"></i>Open Profile &amp; Password</a>
          </div>
        </div>

        <!-- ============ CACHE & DATA ============ -->
        <div class="tab-pane fade" id="tab-backup" role="tabpanel">
          <div class="st-head"><h4>Cache &amp; Data</h4><p>Flush cached portfolio payloads and compiled Blade views.</p></div>
          <div class="a-card st-card">
            <div class="st-card-head"><h5>Application cache</h5><small>Portfolio queries and settings are cached automatically and invalidated on save.</small></div>
            <div class="tool-row">
              <span><b>Flush portfolio &amp; view caches</b><small class="d-block">Clears `portfolio_home_cache`, `site_settings_cache`, and compiled views.</small></span>
              <button type="button" class="btn btn-ghost btn-sm js-clear-cache" data-url="{{ route('api.v1.admin.settings.clear-cache') }}">
                <i class="fa-solid fa-broom me-2"></i>Clear cache
              </button>
            </div>
          </div>
        </div>
      </form>

      <!-- ============ DYNAMIC MAIL / SMTP (STANDALONE FORM) ============ -->
      @php $ms = $mailSettings ?? []; @endphp
      <div class="tab-content mt-0">
        <div class="tab-pane fade" id="tab-mail" role="tabpanel">
          <div class="st-head"><h4>Mail &amp; SMTP Configuration</h4><p>Configure encrypted database-driven SMTP credentials applied at runtime with instant fallback to <span class="mono">.env</span>.</p></div>

          <form id="mailSettingsForm" class="a-card st-card mb-4" data-action="{{ route('api.v1.admin.settings.mail.save') }}" novalidate>
            @csrf
            <div class="st-card-head"><h5>SMTP Server Credentials</h5><small>Leave password blank to preserve the existing encrypted password.</small></div>
            <div class="row g-3">
              <div class="col-12">
                <label class="switch-row">
                  <span><b>Enable Dynamic DB Mail Config</b><small>Overrides <span class="mono">.env</span> mail configuration immediately when active.</small></span>
                  <span class="form-switch-c">
                    <input type="checkbox" name="mail_is_active" id="mailIsActive" value="1" {{ !empty($ms['mail_is_active']) ? 'checked' : '' }}><span></span>
                  </span>
                </label>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="mailDriver">Mail Driver *</label>
                <select class="form-select" id="mailDriver" name="mail_driver">
                  @foreach (['smtp' => 'SMTP', 'sendmail' => 'Sendmail', 'log' => 'Log (Testing)'] as $drv => $lbl)
                    <option value="{{ $drv }}" {{ ($ms['mail_driver'] ?? 'smtp') === $drv ? 'selected' : '' }}>{{ $lbl }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-5">
                <label class="form-label" for="mailHost">SMTP Host</label>
                <input type="text" class="form-control mono" id="mailHost" name="mail_host" value="{{ $ms['mail_host'] ?? 'smtp.gmail.com' }}" placeholder="smtp.gmail.com">
              </div>
              <div class="col-md-3">
                <label class="form-label" for="mailPort">Port</label>
                <input type="number" class="form-control mono" id="mailPort" name="mail_port" value="{{ $ms['mail_port'] ?? '587' }}" placeholder="587">
              </div>
              <div class="col-md-4">
                <label class="form-label" for="mailEncryption">Encryption</label>
                <select class="form-select" id="mailEncryption" name="mail_encryption">
                  @foreach (['tls' => 'TLS (587)', 'ssl' => 'SSL (465)', 'none' => 'None'] as $enc => $lbl)
                    <option value="{{ $enc }}" {{ ($ms['mail_encryption'] ?? 'tls') === $enc ? 'selected' : '' }}>{{ $lbl }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="mailUsername">SMTP Username</label>
                <input type="text" class="form-control mono" id="mailUsername" name="mail_username" value="{{ $ms['mail_username'] ?? '' }}" autocomplete="off">
              </div>
              <div class="col-md-4">
                <label class="form-label" for="mailPassword">SMTP Password @if (!empty($ms['has_password']))<span class="badge-s ok ms-1">Saved</span>@endif</label>
                <div class="input-group">
                  <input type="password" class="form-control mono" id="mailPassword" name="mail_password" placeholder="{{ !empty($ms['has_password']) ? '•••••••• (unchanged)' : 'App password' }}" autocomplete="new-password">
                  <button type="button" class="btn btn-ghost js-toggle-pw" data-target="#mailPassword" aria-label="Show/hide password"><i class="fa-regular fa-eye"></i></button>
                </div>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="mailFromAddr">From Address *</label>
                <input type="email" class="form-control" id="mailFromAddr" name="mail_from_address" value="{{ $ms['mail_from_address'] ?? 'hello@khayrul.dev' }}" required>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="mailFromName">From Name *</label>
                <input type="text" class="form-control" id="mailFromName" name="mail_from_name" value="{{ $ms['mail_from_name'] ?? 'Khayrul Islam Shanto' }}" required>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="mailReplyTo">Reply-To Address</label>
                <input type="email" class="form-control" id="mailReplyTo" name="mail_reply_to" value="{{ $ms['mail_reply_to'] ?? 'hello@khayrul.dev' }}">
              </div>
              <div class="col-12 d-flex justify-content-end pt-2">
                <button type="submit" class="btn btn-accent"><i class="fa-solid fa-floppy-disk me-2"></i>Save Mail Settings</button>
              </div>
            </div>
          </form>

          <form id="testMailForm" class="a-card st-card" data-action="{{ route('api.v1.admin.settings.mail.test') }}" novalidate>
            @csrf
            <div class="st-card-head"><h5>Send Diagnostic Test Email</h5><small>Verify live SMTP delivery before replying to customers.</small></div>
            <div class="row g-2 align-items-end">
              <div class="col-md-8">
                <label class="form-label" for="testMailTo">Recipient Email</label>
                <input type="email" class="form-control" id="testMailTo" name="test_email" value="{{ auth()->user()->email ?? 'hello@khayrul.dev' }}" required>
              </div>
              <div class="col-md-4">
                <button type="submit" class="btn btn-ghost w-100" style="height:46px;"><i class="fa-regular fa-paper-plane me-2"></i>Send Test Email</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Unsaved changes bar -->
  <div class="save-bar" id="saveBar">
    <span><i class="fa-solid fa-circle-exclamation me-2"></i>You have unsaved changes</span>
    <div class="d-flex gap-2">
      <button type="button" class="btn btn-ghost btn-sm" id="discardBtn">Discard</button>
      <button type="submit" form="settingsForm" class="btn btn-accent btn-sm"><i class="fa-solid fa-floppy-disk me-2"></i>Save</button>
    </div>
  </div>
@endsection
