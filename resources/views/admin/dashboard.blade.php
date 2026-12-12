@extends('layouts.admin')

@section('title', 'Dashboard — Admin · khayrul.dev')
@section('page_title', 'Dashboard')

@section('content')
      <!-- Page header -->
      <div class="page-head">
        <div>
          <div class="crumb-s"><i class="fa-solid fa-house"></i><span>/</span>Dashboard</div>
          <h1><span class="js-greet">Welcome back</span>, {{ auth()->user()->name ?? 'Khayrul' }} <span class="wave">&#128075;</span></h1>
          <p>Here's what's happening with your portfolio today &middot; <span class="mono js-today"></span></p>
        </div>
        <div class="head-actions">
          <a href="{{ route('admin.posts.create') }}" class="btn btn-accent"><i class="fa-solid fa-plus me-2"></i>New Post</a>
          <a href="{{ route('admin.projects.create') }}" class="btn btn-ghost"><i class="fa-solid fa-folder-plus me-2"></i>New Project</a>
        </div>
      </div>

      <!-- Stats -->
      <div class="row g-3 g-lg-4 mb-4">
        <div class="col-6 col-xl-3">
          <div class="a-card stat-card">
            <div class="d-flex justify-content-between align-items-start">
              <span class="stat-icon lime"><i class="fa-solid fa-eye"></i></span>
              <span class="delta up"><i class="fa-solid fa-arrow-trend-up"></i>+18.2%</span>
            </div>
            <div class="stat-val" data-count="{{ $kpis['total_visits'] ?? 0 }}">{{ number_format((int) ($kpis['total_visits'] ?? 0)) }}</div>
            <div class="stat-label">Total Visits <span>&middot; vs last month</span></div>
            <svg class="spark" viewBox="0 0 120 40" preserveAspectRatio="none" aria-hidden="true"><defs><linearGradient id="sp78939" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#c6f432" stop-opacity=".35"/><stop offset="1" stop-color="#c6f432" stop-opacity="0"/></linearGradient></defs><path d="M0,40 L0.0,36.0 L10.9,30.9 L21.8,34.3 L32.7,25.9 L43.6,27.6 L54.5,20.8 L65.5,24.2 L76.4,15.8 L87.3,17.5 L98.2,10.7 L109.1,12.4 L120.0,4.0 L120,40 Z" fill="url(#sp78939)"/><polyline points="0.0,36.0 10.9,30.9 21.8,34.3 32.7,25.9 43.6,27.6 54.5,20.8 65.5,24.2 76.4,15.8 87.3,17.5 98.2,10.7 109.1,12.4 120.0,4.0" fill="none" stroke="#c6f432" stroke-width="2" stroke-linejoin="round" stroke-linecap="round"/></svg>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="a-card stat-card">
            <div class="d-flex justify-content-between align-items-start">
              <span class="stat-icon sky"><i class="fa-solid fa-envelope"></i></span>
              <span class="delta up"><i class="fa-solid fa-arrow-trend-up"></i>+{{ $kpis['unread_messages'] ?? 0 }}</span>
            </div>
            <div class="stat-val" data-count="{{ $kpis['total_messages'] ?? 0 }}">{{ $kpis['total_messages'] ?? 0 }}</div>
            <div class="stat-label">Messages <span>&middot; {{ $kpis['unread_messages'] ?? 0 }} unread</span></div>
            <svg class="spark" viewBox="0 0 120 40" preserveAspectRatio="none" aria-hidden="true"><defs><linearGradient id="sp28255" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#38bdf8" stop-opacity=".35"/><stop offset="1" stop-color="#38bdf8" stop-opacity="0"/></linearGradient></defs><path d="M0,40 L0.0,36.0 L10.9,26.9 L21.8,31.4 L32.7,22.3 L43.6,26.9 L54.5,17.7 L65.5,22.3 L76.4,13.1 L87.3,22.3 L98.2,8.6 L109.1,17.7 L120.0,4.0 L120,40 Z" fill="url(#sp28255)"/><polyline points="0.0,36.0 10.9,26.9 21.8,31.4 32.7,22.3 43.6,26.9 54.5,17.7 65.5,22.3 76.4,13.1 87.3,22.3 98.2,8.6 109.1,17.7 120.0,4.0" fill="none" stroke="#38bdf8" stroke-width="2" stroke-linejoin="round" stroke-linecap="round"/></svg>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="a-card stat-card">
            <div class="d-flex justify-content-between align-items-start">
              <span class="stat-icon violet"><i class="fa-solid fa-pen-nib"></i></span>
              <span class="delta neutral">{{ $kpis['draft_posts'] ?? 0 }} drafts</span>
            </div>
            <div class="stat-val" data-count="{{ $kpis['total_posts'] ?? 0 }}">{{ $kpis['total_posts'] ?? 0 }}</div>
            <div class="stat-label">Blog Posts <span>&middot; {{ $kpis['published_posts'] ?? 0 }} published</span></div>
            <svg class="spark" viewBox="0 0 120 40" preserveAspectRatio="none" aria-hidden="true"><defs><linearGradient id="sp85131" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#a78bfa" stop-opacity=".35"/><stop offset="1" stop-color="#a78bfa" stop-opacity="0"/></linearGradient></defs><path d="M0,40 L0.0,36.0 L10.9,36.0 L21.8,30.7 L32.7,30.7 L43.6,25.3 L54.5,25.3 L65.5,20.0 L76.4,20.0 L87.3,14.7 L98.2,14.7 L109.1,9.3 L120.0,4.0 L120,40 Z" fill="url(#sp85131)"/><polyline points="0.0,36.0 10.9,36.0 21.8,30.7 32.7,30.7 43.6,25.3 54.5,25.3 65.5,20.0 76.4,20.0 87.3,14.7 98.2,14.7 109.1,9.3 120.0,4.0" fill="none" stroke="#a78bfa" stroke-width="2" stroke-linejoin="round" stroke-linecap="round"/></svg>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="a-card stat-card">
            <div class="d-flex justify-content-between align-items-start">
              <span class="stat-icon amber"><i class="fa-solid fa-folder-open"></i></span>
              <span class="delta up">{{ $kpis['active_subscribers'] ?? 0 }} subs</span>
            </div>
            <div class="stat-val" data-count="{{ $kpis['total_projects'] ?? 0 }}">{{ $kpis['total_projects'] ?? 0 }}</div>
            <div class="stat-label">Projects <span>&middot; portfolio items</span></div>
            <svg class="spark" viewBox="0 0 120 40" preserveAspectRatio="none" aria-hidden="true"><defs><linearGradient id="sp60373" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f59e0b" stop-opacity=".35"/><stop offset="1" stop-color="#f59e0b" stop-opacity="0"/></linearGradient></defs><path d="M0,40 L0.0,36.0 L10.9,36.0 L21.8,30.7 L32.7,30.7 L43.6,25.3 L54.5,25.3 L65.5,20.0 L76.4,14.7 L87.3,14.7 L98.2,9.3 L109.1,9.3 L120.0,4.0 L120,40 Z" fill="url(#sp60373)"/><polyline points="0.0,36.0 10.9,36.0 21.8,30.7 32.7,30.7 43.6,25.3 54.5,25.3 65.5,20.0 76.4,14.7 87.3,14.7 98.2,9.3 109.1,9.3 120.0,4.0" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linejoin="round" stroke-linecap="round"/></svg>
          </div>
        </div>
      </div>

      <!-- Chart + sources -->
      <div class="row g-3 g-lg-4 mb-4">
        <div class="col-xl-8">
          <div class="a-card h-100">
            <div class="card-head">
              <div><h5>Visitors overview</h5><small>Page views &amp; unique visitors</small></div>
              <div class="seg" id="chartRange">
                <button type="button" data-range="7d">7D</button>
                <button type="button" data-range="30d" class="active">30D</button>
                <button type="button" data-range="12m">12M</button>
              </div>
            </div>
            <div class="chart-legend">
              <span><i style="background:#c6f432"></i>Page views <b id="sumViews">&mdash;</b></span>
              <span><i style="background:#38bdf8"></i>Unique visitors <b id="sumUnique">&mdash;</b></span>
            </div>
            <div class="chart-wrap" id="visitChart" aria-label="Visitors chart"></div>
          </div>
        </div>
        <div class="col-xl-4">
          <div class="a-card h-100">
            <div class="card-head"><div><h5>Traffic sources</h5><small>Last 30 days</small></div></div>
            <div class="donut-wrap">
              <svg viewBox="0 0 42 42" class="donut" aria-hidden="true">
                <circle cx="21" cy="21" r="15.915" fill="none" stroke="var(--card-2)" stroke-width="5"/>
                <circle cx="21" cy="21" r="15.915" fill="none" stroke="#c6f432" stroke-width="5" stroke-dasharray="45.4 54.6" stroke-dashoffset="25"/>
                <circle cx="21" cy="21" r="15.915" fill="none" stroke="#38bdf8" stroke-width="5" stroke-dasharray="23.4 76.6" stroke-dashoffset="-21"/>
                <circle cx="21" cy="21" r="15.915" fill="none" stroke="#a78bfa" stroke-width="5" stroke-dasharray="13.4 86.6" stroke-dashoffset="-45"/>
                <circle cx="21" cy="21" r="15.915" fill="none" stroke="#f59e0b" stroke-width="5" stroke-dasharray="9.4 90.6" stroke-dashoffset="-59"/>
                <circle cx="21" cy="21" r="15.915" fill="none" stroke="#fb7185" stroke-width="5" stroke-dasharray="5.4 94.6" stroke-dashoffset="-69"/>
              </svg>
              <div class="donut-center"><b>24.5k</b><small>visits</small></div>
            </div>
            <ul class="legend-list">
              <li><span class="lg-dot" style="background:#c6f432"></span>Google Search<b>46%</b></li>
              <li><span class="lg-dot" style="background:#38bdf8"></span>Direct<b>24%</b></li>
              <li><span class="lg-dot" style="background:#a78bfa"></span>Facebook<b>14%</b></li>
              <li><span class="lg-dot" style="background:#f59e0b"></span>LinkedIn<b>10%</b></li>
              <li><span class="lg-dot" style="background:#fb7185"></span>GitHub<b>6%</b></li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Messages + posts -->
      <div class="row g-3 g-lg-4 mb-4">
        <div class="col-xl-4">
          <div class="a-card h-100">
            <div class="card-head"><div><h5>Recent messages</h5><small>From the contact form</small></div><a href="{{ route('admin.messages.index') }}" class="link-s">View all</a></div>
            <div class="msg-list">
              @php $tones = ['lime', 'sky', 'violet', 'amber', 'rose']; @endphp
              @forelse ($recentMessages as $idx => $msg)
                @php
                  $initials = collect(explode(' ', trim($msg->name)))->filter()->map(fn ($p) => strtoupper(substr($p, 0, 1)))->take(2)->implode('');
                @endphp
                <a href="{{ route('admin.messages.index') }}" class="msg-item {{ $msg->is_read ? '' : 'unread' }}">
                  <span class="avatar-i {{ $tones[$idx % count($tones)] }}">{{ $initials ?: 'U' }}</span>
                  <span class="msg-body">
                    <span class="msg-top"><b>{{ $msg->name }}</b><small>{{ $msg->created_at?->diffForHumans(short: true) }}</small></span>
                    <span class="msg-sub">{{ $msg->message }}</span>
                    @if ($msg->service)
                      <span class="tag-s">{{ $msg->service }}</span>
                    @endif
                  </span>
                </a>
              @empty
                <p class="text-muted small mb-0">No messages received yet.</p>
              @endforelse
            </div>
          </div>
        </div>
        <div class="col-xl-8">
          <div class="a-card h-100">
            <div class="card-head"><div><h5>Recent blog posts</h5><small>Latest articles &amp; drafts</small></div><a href="{{ route('admin.posts.index') }}" class="link-s">Manage posts</a></div>
            <div class="table-responsive">
              <table class="table a-table">
                <thead><tr><th>Title</th><th>Status</th><th>Views</th><th>Date</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                  @forelse ($recentPosts as $post)
                    <tr>
                      <td>
                        <div class="post-cell">
                          <img src="{{ asset($post->cover_image ?: 'assets/frontend/img/blog/service-repository-layer.svg') }}" alt="{{ $post->title }}" loading="lazy">
                          <div>
                            <a href="{{ route('admin.posts.edit', $post) }}">{{ $post->title }}</a>
                            <small>{{ $post->category?->name ?? 'General' }}</small>
                          </div>
                        </div>
                      </td>
                      <td>
                        @if ($post->status === 'published')
                          <span class="badge-s ok">Published</span>
                        @elseif ($post->status === 'scheduled')
                          <span class="badge-s warn">Scheduled</span>
                        @else
                          <span class="badge-s muted">Draft</span>
                        @endif
                      </td>
                      <td class="mono">{{ $post->views_count > 0 ? number_format($post->views_count) : '—' }}</td>
                      <td class="text-nowrap">{{ $post->published_at?->format('M d, Y') ?? $post->updated_at?->diffForHumans() }}</td>
                      <td class="text-end text-nowrap">
                        <a href="{{ route('admin.posts.edit', $post) }}" class="act-btn" title="Edit"><i class="fa-regular fa-pen-to-square"></i></a>
                        <a href="{{ route('blog.show', $post->slug) }}" target="_blank" rel="noopener" class="act-btn" title="View"><i class="fa-regular fa-eye"></i></a>
                        <button type="button" class="act-btn danger js-api-delete" data-url="{{ route('api.v1.admin.posts.destroy', $post) }}" data-name="{{ $post->title }}" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
                      </td>
                    </tr>
                  @empty
                    <tr><td colspan="5" class="text-center text-muted">No blog posts yet.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Content overview + top pages + activity -->
      <div class="row g-3 g-lg-4">
        <div class="col-lg-6 col-xl-4">
          <div class="a-card h-100">
            <div class="card-head"><div><h5>Content overview</h5><small>Everything on your site</small></div></div>
            <div class="co-grid">
              <a href="{{ route('admin.services.index') }}" class="co-item"><i class="fa-solid fa-layer-group"></i><b>{{ $counts['services'] ?? 0 }}</b><small>Services</small></a>
              <a href="{{ route('admin.projects.index') }}" class="co-item"><i class="fa-solid fa-folder-open"></i><b>{{ $counts['projects'] ?? 0 }}</b><small>Projects</small></a>
              <a href="{{ route('admin.posts.index') }}" class="co-item"><i class="fa-solid fa-pen-nib"></i><b>{{ $counts['posts'] ?? 0 }}</b><small>Posts</small></a>
              <a href="{{ route('admin.experiences.index') }}" class="co-item"><i class="fa-solid fa-briefcase"></i><b>{{ $counts['experiences'] ?? 0 }}</b><small>Experience</small></a>
              <a href="{{ route('admin.skills.index') }}" class="co-item"><i class="fa-solid fa-code"></i><b>{{ $counts['skills'] ?? 0 }}</b><small>Skills</small></a>
              <a href="{{ route('admin.repositories.index') }}" class="co-item"><i class="fa-brands fa-github"></i><b>{{ $counts['repositories'] ?? 0 }}</b><small>Repos</small></a>
            </div>
            <div class="setup-box">
              <div class="d-flex justify-content-between align-items-center mb-2"><b>Site setup</b><span class="mono text-accent">{{ $checklist['percentage'] ?? 60 }}%</span></div>
              <div class="tp-bar mb-3"><div style="width:{{ $checklist['percentage'] ?? 60 }}%"></div></div>
              <ul class="check-list">
                <li class="done"><i class="fa-solid fa-circle-check"></i>Profile photo &amp; bio</li>
                <li class="done"><i class="fa-solid fa-circle-check"></i>All services have prices</li>
                <li class="done"><i class="fa-solid fa-circle-check"></i>SEO meta for every page</li>
                <li class="{{ !empty($checklist['has_cv']) ? 'done' : '' }}"><i class="{{ !empty($checklist['has_cv']) ? 'fa-solid fa-circle-check' : 'fa-regular fa-circle' }}"></i>Upload CV (PDF)</li>
                <li class="{{ !empty($checklist['has_github']) ? 'done' : '' }}"><i class="{{ !empty($checklist['has_github']) ? 'fa-solid fa-circle-check' : 'fa-regular fa-circle' }}"></i>Connect GitHub username</li>
              </ul>
            </div>
          </div>
        </div>
        <div class="col-lg-6 col-xl-4">
          <div class="a-card h-100">
            <div class="card-head"><div><h5>Top pages</h5><small>Most visited this month</small></div></div>
            <div class="tp-row">
              <div class="tp-head"><span><b>Home</b><small class="mono">/</small></span><span class="mono">9,840</span></div>
              <div class="tp-bar"><div style="width:100%"></div></div>
            </div>
            <div class="tp-row">
              <div class="tp-head"><span><b>Projects</b><small class="mono">/projects</small></span><span class="mono">5,120</span></div>
              <div class="tp-bar"><div style="width:52%"></div></div>
            </div>
            <div class="tp-row">
              <div class="tp-head"><span><b>Blog &middot; Service layer</b><small class="mono">/blog/structuring-large-laravel-projects</small></span><span class="mono">3,410</span></div>
              <div class="tp-bar"><div style="width:35%"></div></div>
            </div>
            <div class="tp-row">
              <div class="tp-head"><span><b>Services</b><small class="mono">/services</small></span><span class="mono">2,860</span></div>
              <div class="tp-bar"><div style="width:29%"></div></div>
            </div>
            <div class="tp-row">
              <div class="tp-head"><span><b>About</b><small class="mono">/about</small></span><span class="mono">1,930</span></div>
              <div class="tp-bar"><div style="width:20%"></div></div>
            </div>
          </div>
        </div>
        <div class="col-xl-4">
          <div class="a-card h-100">
            <div class="card-head"><div><h5>Recent activity</h5><small>Your latest changes</small></div></div>
            <ul class="timeline-s">
              @forelse ($recentActivity as $log)
                <li>
                  <span class="tl-ico {{ $log->tone }}"><i class="{{ $log->icon }}"></i></span>
                  <div>
                    <p>{{ $log->action }} <b>{{ $log->subject }}</b></p>
                    <small>{{ $log->created_at?->format('M d · h:i A') }}</small>
                  </div>
                </li>
              @empty
                <li><p class="text-muted small mb-0">No activity recorded yet.</p></li>
              @endforelse
            </ul>
          </div>
        </div>
      </div>
@endsection
