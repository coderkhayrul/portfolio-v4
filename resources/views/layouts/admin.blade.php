@php
  $authUser = auth()->user();
  $avatarUrl = $authUser?->avatar ? asset($authUser->avatar) : asset('assets/admin/img/profile.svg');
  $userTitle = $authUser?->job_title ?: 'Administrator';
  $unreadCount = (int) ($unread_messages ?? 0);
  $pendingCount = (int) ($pending_comments ?? 0);
  $newHireCount = (int) ($new_hire_inquiries ?? 0);
  $topbarNotifs = $topbarNotifications ?? collect();
  $unreadNotifCount = (int) ($unreadNotificationsCount ?? 0);
  $hasAlerts = $unreadNotifCount > 0;
  $notificationItems = $notifications ?? [];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Dashboard — Admin · khayrul.dev')</title>
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#060b16">

  <!-- Bootstrap 5.3.3 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <!-- Font Awesome 6.5.2 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
  <!-- Admin styles -->
  <link rel="stylesheet" href="{{ asset('assets/admin/css/admin.css') }}">
  @stack('styles')
</head>
<body>

  <!-- =====================================================
       SIDEBAR
  ====================================================== -->
  <aside class="admin-sidebar" id="sidebar">
    <div class="side-head">
      <a href="{{ route('admin.dashboard') }}" class="brand">
        <span class="brand-mark">KS</span>
        <span class="label">khayrul.dev<small>admin panel</small></span>
      </a>
      <button class="icon-btn d-lg-none" id="sidebarClose" type="button" aria-label="Close menu"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <nav class="side-nav" aria-label="Admin sidebar navigation">
      <div class="nav-group">Main</div>
      <a href="{{ route('admin.dashboard') }}" class="side-link {{ request()->routeIs('admin.dashboard', 'dashboard') ? 'active' : '' }}" title="Dashboard"><i class="fa-solid fa-gauge-high"></i><span class="label">Dashboard</span></a>

      <div class="nav-group">Content</div>
      <a href="{{ route('admin.pages.index') }}" class="side-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}" title="Pages"><i class="fa-solid fa-file-lines"></i><span class="label">Pages</span></a>
      <a href="{{ route('admin.services.index') }}" class="side-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}" title="Services"><i class="fa-solid fa-layer-group"></i><span class="label">Services</span></a>
      <a href="{{ route('admin.projects.index') }}" class="side-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}" title="Projects"><i class="fa-solid fa-folder-open"></i><span class="label">Projects</span></a>
      <a href="{{ route('admin.posts.index') }}" class="side-link {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}" title="Blog Posts"><i class="fa-solid fa-pen-nib"></i><span class="label">Blog Posts</span></a>
      <a href="{{ route('admin.taxonomies.index') }}" class="side-link {{ request()->routeIs('admin.taxonomies.*') ? 'active' : '' }}" title="Categories &amp; Tags"><i class="fa-solid fa-tags"></i><span class="label">Categories &amp; Tags</span></a>
      <a href="{{ route('admin.experiences.index') }}" class="side-link {{ request()->routeIs('admin.experiences.*') ? 'active' : '' }}" title="Experience"><i class="fa-solid fa-briefcase"></i><span class="label">Experience</span></a>
      <a href="{{ route('admin.skills.index') }}" class="side-link {{ request()->routeIs('admin.skills.*') ? 'active' : '' }}" title="Skills"><i class="fa-solid fa-code"></i><span class="label">Skills</span></a>
      <a href="{{ route('admin.repositories.index') }}" class="side-link {{ request()->routeIs('admin.repositories.*') ? 'active' : '' }}" title="GitHub Repos"><i class="fa-brands fa-github"></i><span class="label">GitHub Repos</span></a>
      <a href="{{ route('admin.products.index') }}" class="side-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" title="Digital Products"><i class="fa-solid fa-bag-shopping"></i><span class="label">Digital Products</span><span class="nav-badge soon">Soon</span></a>

      <div class="nav-group">Engagement</div>
      <a href="{{ route('admin.hire.index') }}" class="side-link {{ request()->routeIs('admin.hire.*') ? 'active' : '' }}" title="Hire Me"><i class="fa-solid fa-handshake"></i><span class="label">Hire Me</span>@if ($newHireCount > 0)<span class="nav-badge count">{{ $newHireCount }}</span>@endif</a>
      <a href="{{ route('admin.messages.index') }}" class="side-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}" title="Messages"><i class="fa-solid fa-envelope"></i><span class="label">Messages</span>@if ($unreadCount > 0)<span class="nav-badge count">{{ $unreadCount }}</span>@endif</a>
      <a href="{{ route('admin.comments.index') }}" class="side-link {{ request()->routeIs('admin.comments.*') ? 'active' : '' }}" title="Comments"><i class="fa-solid fa-comments"></i><span class="label">Comments</span>@if ($pendingCount > 0)<span class="nav-badge count">{{ $pendingCount }}</span>@endif</a>
      <a href="{{ route('admin.subscribers.index') }}" class="side-link {{ request()->routeIs('admin.subscribers.*') ? 'active' : '' }}" title="Subscribers"><i class="fa-solid fa-user-group"></i><span class="label">Subscribers</span></a>

      <div class="nav-group">System</div>
      <a href="{{ route('admin.media.index') }}" class="side-link {{ request()->routeIs('admin.media.*') ? 'active' : '' }}" title="Media Library"><i class="fa-solid fa-photo-film"></i><span class="label">Media Library</span></a>
      <a href="{{ route('admin.seo.index') }}" class="side-link {{ request()->routeIs('admin.seo.*') ? 'active' : '' }}" title="SEO"><i class="fa-solid fa-magnifying-glass-chart"></i><span class="label">SEO</span></a>
      <a href="{{ route('admin.error-pages.index') }}" class="side-link {{ request()->routeIs('admin.error-pages.*') ? 'active' : '' }}" title="Error Pages"><i class="fa-solid fa-triangle-exclamation"></i><span class="label">Error Pages</span></a>
      <a href="{{ route('admin.profile.edit') }}" class="side-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}" title="Profile"><i class="fa-regular fa-user"></i><span class="label">Profile</span></a>
      <a href="{{ route('admin.settings.index') }}" class="side-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" title="Settings"><i class="fa-solid fa-gear"></i><span class="label">Settings</span></a>
    </nav>
    <div class="side-foot">
      <a href="{{ route('home') }}" target="_blank" rel="noopener" class="side-link"><i class="fa-solid fa-arrow-up-right-from-square"></i><span class="label">View Website</span></a>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="side-link danger w-100 border-0 bg-transparent text-start">
          <i class="fa-solid fa-right-from-bracket"></i><span class="label">Logout</span>
        </button>
      </form>
    </div>
  </aside>
  <div class="side-backdrop" id="sideBackdrop"></div>

  <!-- =====================================================
       MAIN
  ====================================================== -->
  <div class="admin-main">

    <!-- Topbar -->
    <header class="topbar">
      <button class="icon-btn" id="sidebarToggle" type="button" aria-label="Toggle menu"><i class="fa-solid fa-bars-staggered"></i></button>
      <div class="top-title d-lg-none">@yield('page_title', 'Dashboard')</div>
      <div class="top-search d-none d-lg-flex">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="search" id="adminGlobalSearch" placeholder="Search posts, projects, messages…" aria-label="Search">
        <kbd>Ctrl K</kbd>
      </div>
      <div class="top-actions">
        <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-ghost btn-sm d-none d-md-inline-flex"><i class="fa-solid fa-globe me-2"></i>View Site</a>
        <button class="icon-btn" id="themeToggle" type="button" aria-label="Toggle theme"><i class="fa-solid fa-sun"></i></button>

        <div class="dropdown">
          <button class="icon-btn {{ $hasAlerts ? 'has-dot' : '' }}" id="notifBellBtn" type="button" data-bs-toggle="dropdown" aria-label="Notifications"><i class="fa-regular fa-bell"></i></button>
          <div class="dropdown-menu dropdown-menu-end drop-panel">
            <div class="drop-head"><b>Notifications <span class="badge-s muted ms-1" id="notifUnreadBadge">{{ $unreadNotifCount }}</span></b><a href="#" class="js-mark-read" data-url="{{ route('api.v1.admin.notifications.mark-all-read') }}">Mark all read</a></div>
            <div id="topbarNotifList">
              @forelse ($topbarNotifs as $item)
                <a
                  href="{{ $item->url ?: route('admin.dashboard') }}"
                  class="drop-item js-notif-item {{ $item->read_at === null ? 'unread' : '' }}"
                  data-read-url="{{ route('api.v1.admin.notifications.read', $item) }}"
                >
                  <span class="di-icon {{ $item->tone ?: 'lime' }}"><i class="{{ $item->icon_class ?: 'fa-solid fa-bell' }}"></i></span>
                  <span><b>{{ $item->title }}</b><small>{{ $item->created_at?->diffForHumans(short: true) }}</small></span>
                </a>
              @empty
                <div class="px-3 py-3 text-muted-c small">All caught up &mdash; no new notifications.</div>
              @endforelse
            </div>
            <a href="{{ route('admin.messages.index') }}" class="drop-foot">View all notifications</a>
          </div>
        </div>

        <div class="dropdown">
          <button class="profile-btn" type="button" data-bs-toggle="dropdown" aria-label="Account">
            <img src="{{ $avatarUrl }}" alt="{{ $authUser?->name ?? 'Khayrul Islam Shanto' }}" class="js-admin-avatar">
            <span class="d-none d-xl-block text-start"><b class="js-admin-name">{{ $authUser?->name ?? 'Khayrul Islam' }}</b><small class="js-admin-title">{{ $userTitle }}</small></span>
            <i class="fa-solid fa-chevron-down d-none d-xl-inline"></i>
          </button>
          <div class="dropdown-menu dropdown-menu-end drop-panel drop-sm">
            <div class="drop-user">
              <img src="{{ $avatarUrl }}" alt="{{ $authUser?->name ?? 'Khayrul Islam Shanto' }}" class="js-admin-avatar">
              <div><b class="js-admin-name">{{ $authUser?->name ?? 'Khayrul Islam Shanto' }}</b><small class="js-admin-email">{{ $authUser?->email ?? 'hello@khayrul.dev' }}</small></div>
            </div>
            <a href="{{ route('admin.profile.edit') }}" class="drop-link"><i class="fa-regular fa-user"></i>My Profile</a>
            <a href="{{ route('admin.settings.index') }}" class="drop-link"><i class="fa-solid fa-gear"></i>Settings</a>
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="drop-link"><i class="fa-solid fa-globe"></i>View Website</a>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="drop-link danger w-100 border-0 bg-transparent text-start">
                <i class="fa-solid fa-right-from-bracket"></i>Logout
              </button>
            </form>
          </div>
        </div>
      </div>
    </header>

    <main class="admin-content @yield('main_class')">
      @yield('content')
    </main>

    <footer class="admin-footer">
      <span>&copy; <span class="js-year"></span> khayrul.dev &mdash; Admin Panel</span>
      <span class="mono">v1.0.0</span>
    </footer>
  </div>

  <!-- Mobile bottom nav (app-like) -->
  <nav class="admin-bottom d-lg-none" aria-label="Admin navigation">
    <a href="{{ route('admin.dashboard') }}" class="ab-item {{ request()->routeIs('admin.dashboard', 'dashboard') ? 'active' : '' }}"><i class="fa-solid fa-gauge-high"></i>Home</a>
    <a href="{{ route('admin.posts.index') }}" class="ab-item {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}"><i class="fa-solid fa-pen-nib"></i>Posts</a>
    <div class="ab-center">
      <button type="button" data-bs-toggle="modal" data-bs-target="#quickCreate" aria-label="Create new"><i class="fa-solid fa-plus"></i></button>
    </div>
    <a href="{{ route('admin.messages.index') }}" class="ab-item {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}"><i class="fa-solid fa-envelope"></i>Inbox @if ($unreadCount > 0)<span class="ab-dot">{{ $unreadCount }}</span>@endif</a>
    <button class="ab-item" id="bottomMenu" type="button"><i class="fa-solid fa-grip"></i>Menu</button>
  </nav>

  <!-- Quick create modal -->
  <div class="modal fade" id="quickCreate" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Create new</h5>
          <button class="icon-btn" type="button" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-6"><a href="{{ route('admin.posts.create') }}" class="qc-item"><i class="fa-solid fa-pen-nib"></i><b>Blog Post</b><small>Write an article</small></a></div>
            <div class="col-6"><a href="{{ route('admin.projects.create') }}" class="qc-item"><i class="fa-solid fa-folder-plus"></i><b>Project</b><small>Add to portfolio</small></a></div>
            <div class="col-6"><a href="{{ route('admin.services.index') }}" class="qc-item"><i class="fa-solid fa-layer-group"></i><b>Service</b><small>New offering</small></a></div>
            <div class="col-6"><a href="{{ route('admin.media.index') }}" class="qc-item"><i class="fa-solid fa-cloud-arrow-up"></i><b>Upload Media</b><small>Images &amp; files</small></a></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Confirm Delete Modal -->
  <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Confirm Delete</h5>
          <button class="icon-btn" type="button" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
          <p class="mb-0 text-muted-c small" id="confirmDeleteMessage">Are you sure you want to delete this item? This action cannot be undone.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-danger-soft btn-sm" id="confirmDeleteBtn">Delete</button>
        </div>
      </div>
    </div>
  </div>

  <div class="toast-c" id="toast"><i class="fa-solid fa-circle-check"></i><span id="toastMsg"></span></div>

  <!-- Scripts -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('assets/admin/js/modules/api-client.js') }}"></script>
  <script src="{{ asset('assets/admin/js/admin.js') }}"></script>
  <script src="{{ asset('assets/admin/js/modules/crud.js') }}"></script>
  <script src="{{ asset('assets/admin/js/modules/catalog-editors.js') }}"></script>
  <script src="{{ asset('assets/admin/js/modules/content-editors.js') }}"></script>
  <script src="{{ asset('assets/admin/js/modules/engagement.js') }}"></script>
  <script src="{{ asset('assets/admin/js/modules/media.js') }}"></script>
  <script src="{{ asset('assets/admin/js/modules/seo-settings.js') }}"></script>
  <script src="{{ asset('assets/admin/js/modules/mail-admin.js') }}"></script>
  <script src="{{ asset('assets/admin/js/modules/notifications.js') }}"></script>
  <script src="{{ asset('assets/admin/js/modules/subscribers.js') }}"></script>
  @stack('scripts')
</body>
</html>
