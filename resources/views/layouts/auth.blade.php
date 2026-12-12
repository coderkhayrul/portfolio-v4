<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Sign In — Admin · khayrul.dev')</title>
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
<body class="auth-body">

  <div class="auth-wrap">

    <!-- =====================================================
         LEFT — brand showcase (desktop)
    ====================================================== -->
    <section class="auth-side d-none d-lg-flex">
      <div class="auth-grid"></div>
      <a href="{{ route('home') }}" class="brand">
        <span class="brand-mark">KS</span>
        <span class="label">khayrul.dev<small>admin panel</small></span>
      </a>

      <div class="auth-pitch">
        <span class="auth-chip"><span class="pulse-dot"></span>Portfolio CMS</span>
        <h2>Manage your entire portfolio from <span class="text-accent">one place</span>.</h2>
        <p>Projects, blog posts, services, messages and media &mdash; update everything on khayrul.dev without touching code.</p>

        <div class="auth-preview">
          <img src="{{ asset('assets/admin/img/projects/gallery-dashboard.svg') }}" alt="Admin dashboard preview">
          <div class="ap-float f1"><i class="fa-solid fa-layer-group"></i><div><b>Portfolio</b><small>dynamic &amp; cached</small></div></div>
          <div class="ap-float f2"><i class="fa-solid fa-shield-halved"></i><div><b>Sanctum</b><small>secured CMS API</small></div></div>
        </div>

        <ul class="auth-points">
          <li><i class="fa-solid fa-check"></i>Write &amp; schedule blog posts</li>
          <li><i class="fa-solid fa-check"></i>Add projects with case studies</li>
          <li><i class="fa-solid fa-check"></i>Reply to client messages</li>
        </ul>
      </div>

      <div class="auth-side-foot mono">&copy; <span class="js-year"></span> khayrul.dev &middot; secured admin area</div>
    </section>

    <!-- =====================================================
         RIGHT — form
    ====================================================== -->
    <section class="auth-main">
      <div class="auth-top">
        <a href="{{ route('home') }}" class="brand d-lg-none">
          <span class="brand-mark">KS</span>
          <span class="label">khayrul.dev<small>admin panel</small></span>
        </a>
        <a href="{{ route('home') }}" class="back-link d-none d-lg-inline-flex"><i class="fa-solid fa-arrow-left"></i>Back to website</a>
        <button class="icon-btn ms-auto" id="themeToggle" type="button" aria-label="Toggle theme"><i class="fa-solid fa-sun"></i></button>
      </div>

      <div class="auth-card">
        @yield('content')
      </div>

      <div class="auth-legal">
        <a href="{{ route('home') }}"><i class="fa-solid fa-globe me-1"></i>khayrul.dev</a>
        <span>&middot;</span>
        <span>Private Admin Access</span>
      </div>
    </section>
  </div>

  <div class="toast-c" id="toast"><i class="fa-solid fa-circle-check"></i><span id="toastMsg"></span></div>

  <!-- Scripts -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('assets/admin/js/modules/api-client.js') }}"></script>
  <script src="{{ asset('assets/admin/js/admin.js') }}"></script>
  @stack('scripts')
</body>
</html>
