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
              <span class="delta up"><i class="fa-solid fa-chart-simple"></i>{{ !empty($hasLiveTracking) ? number_format((int) ($kpis['unique_visitors'] ?? 0)).' unique' : ($kpis['published_posts'] ?? 0).' live' }}</span>
            </div>
            <div class="stat-val" data-count="{{ $kpis['total_visits'] ?? 0 }}">{{ number_format((int) ($kpis['total_visits'] ?? 0)) }}</div>
            <div class="stat-label">{{ !empty($hasLiveTracking) ? 'Total Visits' : 'Total Post Views' }} <span>&middot; {{ !empty($hasLiveTracking) ? 'first-party analytics' : 'read analytics' }}</span></div>
            <svg class="spark" viewBox="0 0 120 40" preserveAspectRatio="none" aria-hidden="true"><defs><linearGradient id="sp78939" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#c6f432" stop-opacity=".35"/><stop offset="1" stop-color="#c6f432" stop-opacity="0"/></linearGradient></defs><path d="M0,40 L0.0,36.0 L10.9,30.9 L21.8,34.3 L32.7,25.9 L43.6,27.6 L54.5,20.8 L65.5,24.2 L76.4,15.8 L87.3,17.5 L98.2,10.7 L109.1,12.4 L120.0,4.0 L120,40 Z" fill="url(#sp78939)"/><polyline points="0.0,36.0 10.9,30.9 21.8,34.3 32.7,25.9 43.6,27.6 54.5,20.8 65.5,24.2 76.4,15.8 87.3,17.5 98.2,10.7 109.1,12.4 120.0,4.0" fill="none" stroke="#c6f432" stroke-width="2" stroke-linejoin="round" stroke-linecap="round"/></svg>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="a-card stat-card">
            <div class="d-flex justify-content-between align-items-start">
              <span class="stat-icon sky"><i class="fa-solid fa-envelope"></i></span>
              <span class="delta {{ ($kpis['unread_messages'] ?? 0) > 0 ? 'up' : 'neutral' }}">{{ $kpis['unread_messages'] ?? 0 }} unread</span>
            </div>
            <div class="stat-val" data-count="{{ $kpis['total_messages'] ?? 0 }}">{{ $kpis['total_messages'] ?? 0 }}</div>
            <div class="stat-label">Messages <span>&middot; client inbox</span></div>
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
            <div class="stat-label">Projects <span>&middot; {{ $kpis['published_projects'] ?? 0 }} live</span></div>
            <svg class="spark" viewBox="0 0 120 40" preserveAspectRatio="none" aria-hidden="true"><defs><linearGradient id="sp60373" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f59e0b" stop-opacity=".35"/><stop offset="1" stop-color="#f59e0b" stop-opacity="0"/></linearGradient></defs><path d="M0,40 L0.0,36.0 L10.9,36.0 L21.8,30.7 L32.7,30.7 L43.6,25.3 L54.5,25.3 L65.5,20.0 L76.4,14.7 L87.3,14.7 L98.2,9.3 L109.1,9.3 L120.0,4.0 L120,40 Z" fill="url(#sp60373)"/><polyline points="0.0,36.0 10.9,36.0 21.8,30.7 32.7,30.7 43.6,25.3 54.5,25.3 65.5,20.0 76.4,14.7 87.3,14.7 98.2,9.3 109.1,9.3 120.0,4.0" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linejoin="round" stroke-linecap="round"/></svg>
          </div>
        </div>
      </div>

      <!-- Chart + Category Views Breakdown -->
      <div class="row g-3 g-lg-4 mb-4">
        <div class="col-xl-8">
          <div class="a-card h-100">
            <div class="card-head">
              <div><h5>Activity &amp; views overview</h5><small>Post reads &amp; engagement recorded across dates</small></div>
              <div class="seg" id="chartRange">
                <button type="button" data-range="7d">7D</button>
                <button type="button" data-range="30d" class="active">30D</button>
                <button type="button" data-range="12m">12M</button>
              </div>
            </div>
            <div class="chart-legend">
              <span><i style="background:#c6f432"></i>Views / Activity <b id="sumViews">&mdash;</b></span>
              <span><i style="background:#38bdf8"></i>Unique <b id="sumUnique">&mdash;</b></span>
            </div>
            <div class="chart-wrap" id="visitChart" data-chart='@json($visitSeries ?? [])' aria-label="Visitors chart"></div>
          </div>
        </div>
        <div class="col-xl-4">
          <div class="a-card h-100">
            <div class="card-head"><div><h5>{{ !empty($hasLiveTracking) ? 'Traffic sources' : 'Views by category' }}</h5><small>{{ !empty($hasLiveTracking) ? 'First-party referrer breakdown' : 'Published articles share' }}</small></div></div>
            @php
              $breakdown = $categoryBreakdown ?? [];
              $totalBreakViews = array_sum(array_column($breakdown, 'views'));
            @endphp
            <div class="donut-wrap">
              <svg viewBox="0 0 42 42" class="donut" aria-hidden="true">
                <circle cx="21" cy="21" r="15.915" fill="none" stroke="var(--card-2)" stroke-width="5"/>
                @foreach ($breakdown as $seg)
                  @php
                    $dash = max(0, min(100, (float) $seg['percent']));
                    $gap = max(0, 100 - $dash);
                  @endphp
                  <circle cx="21" cy="21" r="15.915" fill="none" stroke="{{ $seg['color'] }}" stroke-width="5" stroke-dasharray="{{ $dash }} {{ $gap }}" stroke-dashoffset="{{ $seg['offset'] }}"/>
                @endforeach
              </svg>
              <div class="donut-center"><b>{{ $totalBreakViews >= 1000 ? number_format($totalBreakViews / 1000, 1).'k' : number_format($totalBreakViews) }}</b><small>{{ !empty($hasLiveTracking) ? 'visits' : 'views' }}</small></div>
            </div>
            <ul class="legend-list">
              @forelse ($breakdown as $seg)
                <li><span class="lg-dot" style="background:{{ $seg['color'] }}"></span>{{ $seg['name'] }}<b>{{ $seg['percent'] }}%</b></li>
              @empty
                <li class="text-muted-c small">No published article views yet.</li>
              @endforelse
            </ul>
          </div>
        </div>
      </div>

      <!-- Messages + posts -->
      <div class="row g-3 g-lg-4 mb-4">
        <div class="col-xl-4">
          <div class="a-card h-100">
            <div class="card-head"><div><h5>Recent messages</h5><small>From the contact &amp; hire forms</small></div><a href="{{ route('admin.messages.index') }}" class="link-s">View all</a></div>
            <div class="msg-list">
              @php $tones = ['lime', 'sky', 'violet', 'amber', 'rose']; @endphp
              @forelse ($recentMessages as $idx => $msg)
                @php
                  $initials = collect(explode(' ', trim((string) $msg->name)))->filter()->map(fn ($p) => strtoupper(substr($p, 0, 1)))->take(2)->implode('');
                @endphp
                <a href="{{ route('admin.messages.index') }}" class="msg-item {{ $msg->is_read ? '' : 'unread' }}">
                  <span class="avatar-i {{ $tones[$idx % count($tones)] }}">{{ $initials ?: 'U' }}</span>
                  <span class="msg-body">
                    <span class="msg-top"><b>{{ $msg->name }}</b><small>{{ $msg->created_at?->diffForHumans(short: true) }}</small></span>
                    <span class="msg-sub">{{ $msg->subject ?: \Illuminate\Support\Str::limit($msg->message, 65) }}</span>
                    @if ($msg->label || $msg->service)
                      <span class="tag-s">{{ $msg->label ?: $msg->service }}</span>
                    @endif
                  </span>
                </a>
              @empty
                <p class="text-muted-c small mb-0">No messages received yet.</p>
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
                    <tr><td colspan="5" class="text-center text-muted-c">No blog posts yet.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Content overview + top viewed posts + activity -->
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
              <div class="d-flex justify-content-between align-items-center mb-2"><b>Site setup</b><span class="mono text-accent">{{ $checklist['percentage'] ?? 0 }}%</span></div>
              <div class="tp-bar mb-3"><div style="width:{{ $checklist['percentage'] ?? 0 }}%"></div></div>
              <ul class="check-list">
                <li class="{{ !empty($checklist['has_profile']) ? 'done' : '' }}"><i class="{{ !empty($checklist['has_profile']) ? 'fa-solid fa-circle-check' : 'fa-regular fa-circle' }}"></i>Profile photo &amp; bio</li>
                <li class="{{ !empty($checklist['services_priced']) ? 'done' : '' }}"><i class="{{ !empty($checklist['services_priced']) ? 'fa-solid fa-circle-check' : 'fa-regular fa-circle' }}"></i>All services have prices</li>
                <li class="{{ !empty($checklist['pages_seo']) ? 'done' : '' }}"><i class="{{ !empty($checklist['pages_seo']) ? 'fa-solid fa-circle-check' : 'fa-regular fa-circle' }}"></i>SEO meta for every page</li>
                <li class="{{ !empty($checklist['has_cv']) ? 'done' : '' }}"><i class="{{ !empty($checklist['has_cv']) ? 'fa-solid fa-circle-check' : 'fa-regular fa-circle' }}"></i>Upload CV (PDF)</li>
                <li class="{{ !empty($checklist['has_github']) ? 'done' : '' }}"><i class="{{ !empty($checklist['has_github']) ? 'fa-solid fa-circle-check' : 'fa-regular fa-circle' }}"></i>Connect GitHub username</li>
              </ul>
            </div>
          </div>
        </div>
        <div class="col-lg-6 col-xl-4">
          <div class="a-card h-100">
            <div class="card-head"><div><h5>{{ !empty($topPages) ? 'Top pages' : 'Top articles' }}</h5><small>{{ !empty($topPages) ? 'Most visited URLs across your site' : 'Most read published posts' }}</small></div></div>
            @if (!empty($topPages))
              @foreach ($topPages as $pg)
                <div class="tp-row">
                  <div class="tp-head">
                    <span><b class="mono">{{ \Illuminate\Support\Str::limit($pg['path'], 34) }}</b><small>{{ number_format($pg['unique']) }} unique visitors</small></span>
                    <span class="mono">{{ number_format($pg['views']) }}</span>
                  </div>
                  <div class="tp-bar"><div style="width:{{ $pg['percent'] }}%"></div></div>
                </div>
              @endforeach
              @if (!empty($deviceBreakdown))
                <div class="d-flex flex-wrap gap-2 mt-3 pt-2 border-top border-secondary border-opacity-10">
                  @foreach ($deviceBreakdown as $dev)
                    <span class="badge-s muted">{{ $dev['device'] }} · {{ $dev['percent'] }}%</span>
                  @endforeach
                </div>
              @endif
            @else
              @forelse ($topPosts ?? [] as $tp)
                <div class="tp-row">
                  <div class="tp-head">
                    <span><b>{{ \Illuminate\Support\Str::limit($tp['title'], 32) }}</b><small class="mono">/blog/{{ $tp['slug'] }}</small></span>
                    <span class="mono">{{ number_format($tp['views']) }}</span>
                  </div>
                  <div class="tp-bar"><div style="width:{{ $tp['percent'] }}%"></div></div>
                </div>
              @empty
                <p class="text-muted-c small mb-0">No published articles yet.</p>
              @endforelse
            @endif
          </div>
        </div>
        <div class="col-xl-4">
          <div class="a-card h-100">
            <div class="card-head"><div><h5>{{ isset($recentEvents) && $recentEvents->isNotEmpty() ? 'Recent events & activity' : 'Recent activity' }}</h5><small>{{ isset($recentEvents) && $recentEvents->isNotEmpty() ? 'Live visitor actions & admin updates' : 'Your latest changes' }}</small></div></div>
            <ul class="timeline-s">
              @if (isset($recentEvents) && $recentEvents->isNotEmpty())
                @foreach ($recentEvents->take(4) as $ev)
                  <li>
                    <span class="tl-ico sky"><i class="fa-solid fa-bolt"></i></span>
                    <div>
                      <p><b>{{ str_replace('_', ' ', ucfirst($ev->event_name)) }}</b> {{ $ev->label ?: $ev->path }}</p>
                      <small>{{ $ev->device_type }} &middot; {{ $ev->created_at?->diffForHumans() }}</small>
                    </div>
                  </li>
                @endforeach
              @endif
              @forelse ($recentActivity as $log)
                <li>
                  <span class="tl-ico {{ $log->tone }}"><i class="{{ $log->icon }}"></i></span>
                  <div>
                    <p>{{ $log->action }} <b>{{ $log->subject }}</b></p>
                    <small>{{ $log->created_at?->format('M d · h:i A') }}</small>
                  </div>
                </li>
              @empty
                @if (!isset($recentEvents) || $recentEvents->isEmpty())
                  <li><p class="text-muted-c small mb-0">No activity recorded yet.</p></li>
                @endif
              @endforelse
            </ul>
          </div>
        </div>
      </div>
@endsection
