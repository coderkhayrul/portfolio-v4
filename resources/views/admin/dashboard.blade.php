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
          <a href="{{ route('admin.posts.index') }}" class="btn btn-accent"><i class="fa-solid fa-plus me-2"></i>New Post</a>
          <a href="{{ route('admin.projects.index') }}" class="btn btn-ghost"><i class="fa-solid fa-folder-plus me-2"></i>New Project</a>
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
            <div class="stat-val" data-count="24580">24,580</div>
            <div class="stat-label">Total Visits <span>&middot; vs last month</span></div>
            <svg class="spark" viewBox="0 0 120 40" preserveAspectRatio="none" aria-hidden="true"><defs><linearGradient id="sp78939" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#c6f432" stop-opacity=".35"/><stop offset="1" stop-color="#c6f432" stop-opacity="0"/></linearGradient></defs><path d="M0,40 L0.0,36.0 L10.9,30.9 L21.8,34.3 L32.7,25.9 L43.6,27.6 L54.5,20.8 L65.5,24.2 L76.4,15.8 L87.3,17.5 L98.2,10.7 L109.1,12.4 L120.0,4.0 L120,40 Z" fill="url(#sp78939)"/><polyline points="0.0,36.0 10.9,30.9 21.8,34.3 32.7,25.9 43.6,27.6 54.5,20.8 65.5,24.2 76.4,15.8 87.3,17.5 98.2,10.7 109.1,12.4 120.0,4.0" fill="none" stroke="#c6f432" stroke-width="2" stroke-linejoin="round" stroke-linecap="round"/></svg>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="a-card stat-card">
            <div class="d-flex justify-content-between align-items-start">
              <span class="stat-icon sky"><i class="fa-solid fa-envelope"></i></span>
              <span class="delta up"><i class="fa-solid fa-arrow-trend-up"></i>+5</span>
            </div>
            <div class="stat-val" data-count="38">38</div>
            <div class="stat-label">New Messages <span>&middot; 5 unread</span></div>
            <svg class="spark" viewBox="0 0 120 40" preserveAspectRatio="none" aria-hidden="true"><defs><linearGradient id="sp28255" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#38bdf8" stop-opacity=".35"/><stop offset="1" stop-color="#38bdf8" stop-opacity="0"/></linearGradient></defs><path d="M0,40 L0.0,36.0 L10.9,26.9 L21.8,31.4 L32.7,22.3 L43.6,26.9 L54.5,17.7 L65.5,22.3 L76.4,13.1 L87.3,22.3 L98.2,8.6 L109.1,17.7 L120.0,4.0 L120,40 Z" fill="url(#sp28255)"/><polyline points="0.0,36.0 10.9,26.9 21.8,31.4 32.7,22.3 43.6,26.9 54.5,17.7 65.5,22.3 76.4,13.1 87.3,22.3 98.2,8.6 109.1,17.7 120.0,4.0" fill="none" stroke="#38bdf8" stroke-width="2" stroke-linejoin="round" stroke-linecap="round"/></svg>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="a-card stat-card">
            <div class="d-flex justify-content-between align-items-start">
              <span class="stat-icon violet"><i class="fa-solid fa-pen-nib"></i></span>
              <span class="delta neutral">2 drafts</span>
            </div>
            <div class="stat-val" data-count="10">10</div>
            <div class="stat-label">Blog Posts <span>&middot; 8 published</span></div>
            <svg class="spark" viewBox="0 0 120 40" preserveAspectRatio="none" aria-hidden="true"><defs><linearGradient id="sp85131" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#a78bfa" stop-opacity=".35"/><stop offset="1" stop-color="#a78bfa" stop-opacity="0"/></linearGradient></defs><path d="M0,40 L0.0,36.0 L10.9,36.0 L21.8,30.7 L32.7,30.7 L43.6,25.3 L54.5,25.3 L65.5,20.0 L76.4,20.0 L87.3,14.7 L98.2,14.7 L109.1,9.3 L120.0,4.0 L120,40 Z" fill="url(#sp85131)"/><polyline points="0.0,36.0 10.9,36.0 21.8,30.7 32.7,30.7 43.6,25.3 54.5,25.3 65.5,20.0 76.4,20.0 87.3,14.7 98.2,14.7 109.1,9.3 120.0,4.0" fill="none" stroke="#a78bfa" stroke-width="2" stroke-linejoin="round" stroke-linecap="round"/></svg>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="a-card stat-card">
            <div class="d-flex justify-content-between align-items-start">
              <span class="stat-icon amber"><i class="fa-solid fa-folder-open"></i></span>
              <span class="delta up"><i class="fa-solid fa-arrow-trend-up"></i>+1</span>
            </div>
            <div class="stat-val" data-count="12">12</div>
            <div class="stat-label">Projects <span>&middot; this month</span></div>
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
              <a href="{{ route('admin.messages.index') }}" class="msg-item unread">
                <span class="avatar-i lime">TA</span>
                <span class="msg-body"><span class="msg-top"><b>Tanvir Ahmed</b><small>2 min</small></span><span class="msg-sub">E-commerce website for my clothing brand</span><span class="tag-s">E-Commerce</span></span>
              </a>
              <a href="{{ route('admin.messages.index') }}" class="msg-item unread">
                <span class="avatar-i sky">SR</span>
                <span class="msg-body"><span class="msg-top"><b>Sadia Rahman</b><small>1 hour</small></span><span class="msg-sub">Need a POS &amp; inventory system for 3 shops</span><span class="tag-s">Custom App</span></span>
              </a>
              <a href="{{ route('admin.messages.index') }}" class="msg-item unread">
                <span class="avatar-i violet">JM</span>
                <span class="msg-body"><span class="msg-top"><b>John Miller</b><small>3 hours</small></span><span class="msg-sub">Laravel developer for a 3-month contract?</span><span class="tag-s">Hiring</span></span>
              </a>
              <a href="{{ route('admin.messages.index') }}" class="msg-item">
                <span class="avatar-i amber">NA</span>
                <span class="msg-body"><span class="msg-top"><b>Nadia Akter</b><small>Yesterday</small></span><span class="msg-sub">Website redesign &mdash; corporate company</span><span class="tag-s">Web Design</span></span>
              </a>
              <a href="{{ route('admin.messages.index') }}" class="msg-item">
                <span class="avatar-i rose">RH</span>
                <span class="msg-body"><span class="msg-top"><b>Rafiq Hasan</b><small>2 days</small></span><span class="msg-sub">Server setup and SSL for our Laravel app</span><span class="tag-s">Server</span></span>
              </a>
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
                  <tr>
                    <td><div class="post-cell"><img src="{{ asset('assets/frontend/img/blog/service-repository-layer.svg') }}" alt="" loading="lazy"><div><a href="{{ route('admin.posts.index') }}">Structuring large Laravel projects with a service &amp; repository layer</a><small>Laravel</small></div></div></td>
                    <td><span class="badge-s ok">Published</span></td>
                    <td class="mono">1,284</td>
                    <td class="text-nowrap">Dec 02, 2026</td>
                    <td class="text-end text-nowrap">
                      <a href="{{ route('admin.posts.index') }}" class="act-btn" title="Edit"><i class="fa-regular fa-pen-to-square"></i></a>
                      <a href="{{ route('blog.show', 'structuring-large-laravel-projects') }}" target="_blank" rel="noopener" class="act-btn" title="View"><i class="fa-regular fa-eye"></i></a>
                      <button type="button" class="act-btn danger js-delete" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
                    </td>
                  </tr>
                  <tr>
                    <td><div class="post-cell"><img src="{{ asset('assets/frontend/img/blog/inventory-never-oversells.svg') }}" alt="" loading="lazy"><div><a href="{{ route('admin.posts.index') }}">Designing an order &amp; inventory system that never oversells</a><small>E-Commerce</small></div></div></td>
                    <td><span class="badge-s ok">Published</span></td>
                    <td class="mono">962</td>
                    <td class="text-nowrap">Nov 18, 2026</td>
                    <td class="text-end text-nowrap">
                      <a href="{{ route('admin.posts.index') }}" class="act-btn" title="Edit"><i class="fa-regular fa-pen-to-square"></i></a>
                      <a href="{{ route('blog.show', 'designing-order-inventory-system') }}" target="_blank" rel="noopener" class="act-btn" title="View"><i class="fa-regular fa-eye"></i></a>
                      <button type="button" class="act-btn danger js-delete" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
                    </td>
                  </tr>
                  <tr>
                    <td><div class="post-cell"><img src="{{ asset('assets/frontend/img/blog/deploy-laravel-ubuntu.svg') }}" alt="" loading="lazy"><div><a href="{{ route('admin.posts.index') }}">Deploying Laravel on Ubuntu with Nginx, SSL &amp; Cloudflare</a><small>DevOps</small></div></div></td>
                    <td><span class="badge-s ok">Published</span></td>
                    <td class="mono">2,105</td>
                    <td class="text-nowrap">Oct 27, 2026</td>
                    <td class="text-end text-nowrap">
                      <a href="{{ route('admin.posts.index') }}" class="act-btn" title="Edit"><i class="fa-regular fa-pen-to-square"></i></a>
                      <a href="{{ route('blog.show', 'deploying-laravel-on-ubuntu') }}" target="_blank" rel="noopener" class="act-btn" title="View"><i class="fa-regular fa-eye"></i></a>
                      <button type="button" class="act-btn danger js-delete" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
                    </td>
                  </tr>
                  <tr>
                    <td><div class="post-cell"><img src="{{ asset('assets/frontend/img/blog/redis-caching-ecommerce.svg') }}" alt="" loading="lazy"><div><a href="{{ route('admin.posts.index') }}">Caching strategies with Redis for faster online stores</a><small>E-Commerce</small></div></div></td>
                    <td><span class="badge-s warn">Scheduled</span></td>
                    <td class="mono">&mdash;</td>
                    <td class="text-nowrap">Dec 20, 2026</td>
                    <td class="text-end text-nowrap">
                      <a href="{{ route('admin.posts.index') }}" class="act-btn" title="Edit"><i class="fa-regular fa-pen-to-square"></i></a>
                      <a href="{{ route('blog.show', 'caching-strategies-with-redis') }}" target="_blank" rel="noopener" class="act-btn" title="View"><i class="fa-regular fa-eye"></i></a>
                      <button type="button" class="act-btn danger js-delete" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
                    </td>
                  </tr>
                  <tr>
                    <td><div class="post-cell"><img src="{{ asset('assets/frontend/img/blog/laravel-queues-production.svg') }}" alt="" loading="lazy"><div><a href="{{ route('admin.posts.index') }}">Laravel queues in production: Supervisor, retries &amp; failed jobs</a><small>Laravel</small></div></div></td>
                    <td><span class="badge-s muted">Draft</span></td>
                    <td class="mono">&mdash;</td>
                    <td class="text-nowrap">Edited 2h ago</td>
                    <td class="text-end text-nowrap">
                      <a href="{{ route('admin.posts.index') }}" class="act-btn" title="Edit"><i class="fa-regular fa-pen-to-square"></i></a>
                      <a href="{{ route('blog.show', 'laravel-queues-in-production') }}" target="_blank" rel="noopener" class="act-btn" title="View"><i class="fa-regular fa-eye"></i></a>
                      <button type="button" class="act-btn danger js-delete" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
                    </td>
                  </tr>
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
              <a href="{{ route('admin.services.index') }}" class="co-item"><i class="fa-solid fa-layer-group"></i><b>6</b><small>Services</small></a>
              <a href="{{ route('admin.projects.index') }}" class="co-item"><i class="fa-solid fa-folder-open"></i><b>12</b><small>Projects</small></a>
              <a href="{{ route('admin.posts.index') }}" class="co-item"><i class="fa-solid fa-pen-nib"></i><b>10</b><small>Posts</small></a>
              <a href="{{ route('admin.experiences.index') }}" class="co-item"><i class="fa-solid fa-briefcase"></i><b>4</b><small>Experience</small></a>
              <a href="{{ route('admin.skills.index') }}" class="co-item"><i class="fa-solid fa-code"></i><b>19</b><small>Skills</small></a>
              <a href="{{ route('admin.repositories.index') }}" class="co-item"><i class="fa-brands fa-github"></i><b>6</b><small>Repos</small></a>
            </div>
            <div class="setup-box">
              <div class="d-flex justify-content-between align-items-center mb-2"><b>Site setup</b><span class="mono text-accent">60%</span></div>
              <div class="tp-bar mb-3"><div style="width:60%"></div></div>
              <ul class="check-list">
                <li class="done"><i class="fa-solid fa-circle-check"></i>Profile photo &amp; bio</li>
                <li class="done"><i class="fa-solid fa-circle-check"></i>All services have prices</li>
                <li class="done"><i class="fa-solid fa-circle-check"></i>SEO meta for every page</li>
                <li><i class="fa-regular fa-circle"></i>Upload CV (PDF)</li>
                <li><i class="fa-regular fa-circle"></i>Connect GitHub username</li>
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
              <div class="tp-head"><span><b>Blog &middot; Service layer</b><small class="mono">/blog/laravel-service-layer</small></span><span class="mono">3,410</span></div>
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
              <li><span class="tl-ico lime"><i class="fa-solid fa-pen-nib"></i></span><div><p>Published <b>Structuring large Laravel projects&hellip;</b></p><small>Dec 02 &middot; 10:14 AM</small></div></li>
              <li><span class="tl-ico sky"><i class="fa-solid fa-folder-plus"></i></span><div><p>Added project <b>Customer Ledger &amp; Accounting</b></p><small>Nov 29 &middot; 04:40 PM</small></div></li>
              <li><span class="tl-ico violet"><i class="fa-solid fa-image"></i></span><div><p>Uploaded <b>6 images</b> to Media Library</p><small>Nov 29 &middot; 04:32 PM</small></div></li>
              <li><span class="tl-ico amber"><i class="fa-solid fa-briefcase"></i></span><div><p>Updated experience <b>Arialkha Limited</b></p><small>Nov 25 &middot; 11:02 AM</small></div></li>
              <li><span class="tl-ico rose"><i class="fa-solid fa-gear"></i></span><div><p>Changed <b>SEO meta description</b> of Home</p><small>Nov 20 &middot; 09:15 AM</small></div></li>
            </ul>
          </div>
        </div>
      </div>
@endsection
