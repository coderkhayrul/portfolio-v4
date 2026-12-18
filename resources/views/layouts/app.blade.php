@php
  $siteName = $siteSettings['site_name'] ?? 'khayrul.dev';
  $ownerName = $siteSettings['owner_name'] ?? 'Khayrul Islam Shanto';
  $defaultTitle = $siteSettings['seo_default_title'] ?? 'Khayrul Islam Shanto — Web Engineer & Laravel Team Lead';
  $defaultDesc = $siteSettings['seo_default_description'] ?? 'Khayrul Islam Shanto — Web Engineer, Laravel expert, software architecture and e-commerce specialist. Custom software, websites and e-commerce solutions.';
  $defaultTheme = $siteSettings['default_theme'] ?? 'dark';
  $githubUrl = $siteSettings['github_url'] ?? 'https://github.com/coderkhayrul';
  $linkedinUrl = $siteSettings['linkedin_url'] ?? 'https://linkedin.com/in/coderkhayrul';
  $facebookUrl = $siteSettings['facebook_url'] ?? 'https://facebook.com/coderkhayrul';
  $xUrl = $siteSettings['x_url'] ?? 'https://x.com/coderkhayrul';
  $contactEmail = $siteSettings['contact_email'] ?? 'hello@khayrul.dev';

  $resolvedTitle = trim($__env->yieldContent('title')) ?: ($page?->meta_title ?: $defaultTitle);
  $resolvedDesc = trim($__env->yieldContent('meta_description')) ?: ($page?->meta_description ?: $defaultDesc);
  $ogDefaultPath = !empty($siteSettings['seo_og_image']) ? $siteSettings['seo_og_image'] : 'assets/frontend/img/projects/multi-vendor-marketplace.svg';
  $resolvedImage = trim($__env->yieldContent('og_image')) ?: asset($ogDefaultPath);
  $resolvedOgType = trim($__env->yieldContent('og_type')) ?: 'website';
  $faviconPath = !empty($siteSettings['site_favicon']) ? asset($siteSettings['site_favicon']) : null;
  $logoPath = !empty($siteSettings['site_logo']) ? asset($siteSettings['site_logo']) : null;
  $contactUrl = Route::has('contact') ? route('contact') : route('home').'#contact';
  $hireUrl = Route::has('hire-me') ? route('hire-me') : route('home').'#contact';
  $allowIndexing = !isset($page) || ($page->allow_indexing ?? true);
  $twitterUser = trim((string) ($siteSettings['seo_twitter_user'] ?? ''), '@');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $defaultTheme }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="track-event-url" content="{{ route('api.v1.track-event') }}">
  <title>{{ $resolvedTitle }}</title>
  <meta name="description" content="{{ $resolvedDesc }}">
  @if (! $allowIndexing)
    <meta name="robots" content="noindex, nofollow">
  @endif
  <link rel="canonical" href="{{ !empty($page?->canonical_url) ? $page->canonical_url : url()->current() }}">
  @if ($faviconPath)
    <link rel="icon" href="{{ $faviconPath }}">
  @endif
  @if (!empty($siteSettings['seo_google_verify']))
    <meta name="google-site-verification" content="{{ $siteSettings['seo_google_verify'] }}">
  @endif
  @if (!empty($siteSettings['seo_bing_verify']))
    <meta name="msvalidate.01" content="{{ $siteSettings['seo_bing_verify'] }}">
  @endif
  <meta name="theme-color" content="{{ $siteSettings['bg_dark'] ?? '#060b16' }}">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

  <!-- OpenGraph & Twitter -->
  <meta property="og:type" content="{{ $resolvedOgType }}">
  <meta property="og:site_name" content="{{ $siteName }}">
  <meta property="og:title" content="{{ $resolvedTitle }}">
  <meta property="og:description" content="{{ $resolvedDesc }}">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:image" content="{{ $resolvedImage }}">
  <meta name="twitter:card" content="{{ $siteSettings['seo_twitter_card'] ?? 'summary_large_image' }}">
  @if ($twitterUser !== '')
    <meta name="twitter:site" content="{{ '@'.$twitterUser }}">
  @endif
  <meta name="twitter:title" content="{{ $resolvedTitle }}">
  <meta name="twitter:description" content="{{ $resolvedDesc }}">
  <meta name="twitter:image" content="{{ $resolvedImage }}">

  <!-- Preconnect & LCP Preload -->
  <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
  <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preload" as="image" href="{{ asset('assets/frontend/img/profile.svg') }}" fetchpriority="high">

  <!-- Bootstrap 5.3.3 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <!-- Font Awesome 6.5.2 (non-blocking) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"></noscript>
  <!-- Fonts (non-blocking) -->
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
  <noscript><link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet"></noscript>

  <!-- Custom styles (minified + cache-busted) -->
  <link rel="stylesheet" href="{{ asset('assets/frontend/css/style.min.css') }}?v={{ file_exists(public_path('assets/frontend/css/style.min.css')) ? filemtime(public_path('assets/frontend/css/style.min.css')) : '1' }}">
  <x-seo.schema :page="$page ?? null" :post="$post ?? null" :project="$project ?? null" />
  @guest
    @if (($siteSettings['seo_ga4_enabled'] ?? '0') === '1' && !empty($siteSettings['seo_ga4']))
      <meta name="ga4-id" content="{{ $siteSettings['seo_ga4'] }}">
      <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($siteSettings['seo_ga4']) }}"></script>
    @endif
  @endguest
  @stack('styles')
</head>
<body>

  <div class="bg-grid"></div>
  <div class="bg-glow g1"></div>
  <div class="bg-glow g2"></div>

  <!-- =====================================================
       HEADER / NAVBAR
  ====================================================== -->
  <header>
    <nav class="navbar navbar-expand-lg fixed-top site-nav" id="siteNav">
      <div class="container">
        <a class="brand" href="{{ route('home') }}">
          @if ($logoPath)
            <span class="brand-mark"><img src="{{ $logoPath }}" alt="{{ $siteName }}" style="width:22px;height:22px;object-fit:contain;border-radius:6px;"></span>
          @else
            <span class="brand-mark">KS</span>
          @endif
          <span>{{ $siteName }}<small>web engineer</small></span>
        </a>

        <ul class="navbar-nav mx-auto d-none d-lg-flex">
          @if (isset($headerMenuPages) && $headerMenuPages->isNotEmpty())
            @foreach ($headerMenuPages as $navPage)
              @php
                $navUrl = url($navPage->resolvedUrl());
                $navActive = ($navPage->slug === 'home' && request()->routeIs('home'))
                  || ($navPage->slug !== 'home' && request()->is(ltrim($navPage->resolvedUrl(), '/').'*'));
              @endphp
              <li class="nav-item">
                <a class="nav-link {{ $navActive ? 'active' : '' }}" href="{{ $navUrl }}">{{ $navPage->menu_label ?: $navPage->title }}</a>
              </li>
            @endforeach
          @else
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}" href="{{ route('services') }}">Services</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}" href="{{ route('projects.index') }}">Projects</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}" href="{{ route('blog.index') }}">Blog</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ $contactUrl }}">Contact</a></li>
          @endif
        </ul>

        <div class="d-flex align-items-center gap-2">
          <span class="kbd-hint d-none d-xl-inline-flex" data-bs-toggle="modal" data-bs-target="#cmdModal">
            <i class="fa-solid fa-magnifying-glass"></i> Jump to&hellip; <kbd>Ctrl K</kbd>
          </span>
          <button class="icon-btn" id="themeToggle" type="button" aria-label="Toggle theme"><i class="fa-solid fa-sun"></i></button>
          @if ($githubUrl)
            <a class="icon-btn d-none d-sm-inline-grid" href="{{ $githubUrl }}" target="_blank" rel="noopener" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>
          @endif
          <a href="{{ $hireUrl }}" class="btn btn-accent d-none d-lg-inline-block py-2">Hire Me <i class="fa-solid fa-arrow-right ms-1"></i></a>
          <button class="icon-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-label="Menu"><i class="fa-solid fa-bars-staggered"></i></button>
        </div>
      </div>
    </nav>
  </header>

  <!-- Mobile Menu (Offcanvas) -->
  <div class="offcanvas offcanvas-end" tabindex="-1" id="mobileMenu" style="max-width: 320px;">
    <div class="offcanvas-header oc-head">
      <a class="brand" href="{{ route('home') }}"><span class="brand-mark">KS</span><span>{{ $siteName }}<small>web engineer</small></span></a>
      <button class="icon-btn oc-close" type="button" data-bs-dismiss="offcanvas" aria-label="Close menu"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
      @if (isset($headerMenuPages) && $headerMenuPages->isNotEmpty())
        @foreach ($headerMenuPages as $navPage)
          <a class="menu-link" href="{{ url($navPage->resolvedUrl()) }}" data-bs-dismiss="offcanvas">
            <i class="{{ $navPage->icon ?: 'fa-solid fa-file-lines' }}"></i> {{ $navPage->menu_label ?: $navPage->title }}
          </a>
        @endforeach
      @endif
      <a class="menu-link" href="{{ route('shop') }}" data-bs-dismiss="offcanvas"><i class="fa-solid fa-bag-shopping"></i> Digital Products</a>
      <a class="menu-link" href="{{ $hireUrl }}" data-bs-dismiss="offcanvas"><i class="fa-solid fa-handshake"></i> Hire Me</a>
      <div class="mt-auto pt-4">
        <a href="{{ $hireUrl }}" class="btn btn-accent w-100" data-bs-dismiss="offcanvas">Start a Project <i class="fa-solid fa-arrow-right ms-1"></i></a>
        <div class="social justify-content-center mt-3">
          @if ($githubUrl)<a href="{{ $githubUrl }}" target="_blank" rel="noopener" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>@endif
          @if ($linkedinUrl)<a href="{{ $linkedinUrl }}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>@endif
          @if ($facebookUrl)<a href="{{ $facebookUrl }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>@endif
          <a href="mailto:{{ $contactEmail }}" aria-label="Email"><i class="fa-solid fa-envelope"></i></a>
        </div>
      </div>
    </div>
  </div>

  <main>
    @yield('content')
  </main>

  <!-- =====================================================
       FOOTER
  ====================================================== -->
  <footer>
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-4">
          <a class="brand mb-3" href="{{ route('home') }}">
            @if ($logoPath)
              <span class="brand-mark"><img src="{{ $logoPath }}" alt="{{ $siteName }}" style="width:22px;height:22px;object-fit:contain;border-radius:6px;"></span>
            @else
              <span class="brand-mark">KS</span>
            @endif
            <span>{{ $siteName }}<small>web engineer</small></span>
          </a>
          <p class="text-muted-c mt-3">{{ $siteSettings['bio_short'] ?? 'Web Engineer & Laravel Team Lead building custom software, websites and e-commerce solutions that scale.' }}</p>
          <div class="social mt-4">
            @if ($githubUrl)<a href="{{ $githubUrl }}" target="_blank" rel="noopener" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>@endif
            @if ($linkedinUrl)<a href="{{ $linkedinUrl }}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>@endif
            @if ($facebookUrl)<a href="{{ $facebookUrl }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>@endif
            @if ($xUrl)<a href="{{ $xUrl }}" target="_blank" rel="noopener" aria-label="X"><i class="fa-brands fa-x-twitter"></i></a>@endif
          </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
          <h3 class="h6">// navigate</h3>
          <ul>
            @if (isset($footerMenuPages) && $footerMenuPages->isNotEmpty())
              @foreach ($footerMenuPages as $ftPage)
                <li><a href="{{ url($ftPage->resolvedUrl()) }}">{{ $ftPage->menu_label ?: $ftPage->title }}</a></li>
              @endforeach
            @else
              <li><a href="{{ route('home') }}">Home</a></li>
              <li><a href="{{ route('about') }}">About</a></li>
              <li><a href="{{ route('projects.index') }}">Projects</a></li>
              <li><a href="{{ route('blog.index') }}">Blog</a></li>
              <li><a href="{{ $contactUrl }}">Contact</a></li>
              <li><a href="{{ $hireUrl }}">Hire Me</a></li>
            @endif
          </ul>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
          <h3 class="h6">// services</h3>
          <ul>
            <li><a href="{{ route('services') }}#web-design">Web Design</a></li>
            <li><a href="{{ route('services') }}#web-development">Web Development</a></li>
            <li><a href="{{ route('services') }}#custom-application">Custom Apps</a></li>
            <li><a href="{{ route('services') }}#ecommerce">E-Commerce</a></li>
            <li><a href="{{ route('shop') }}">Digital Products</a></li>
          </ul>
        </div>
        <div class="col-md-4 col-lg-4">
          <h3 class="h6">// newsletter</h3>
          <p class="text-muted-c small">Get new articles and product launches in your inbox.</p>
          <form class="newsletter" id="newsletterForm" data-action="{{ route('api.v1.newsletter.store') }}" novalidate>
            <input type="email" name="email" placeholder="your@email.com" required aria-label="Email">
            <div class="hp-field" aria-hidden="true">
              <label for="hp_website_newsletter">Leave this field blank</label>
              <input type="text" id="hp_website_newsletter" name="website" tabindex="-1" autocomplete="off">
            </div>
            <button class="btn btn-accent" type="submit" aria-label="Subscribe"><i class="fa-solid fa-arrow-right"></i></button>
          </form>
        </div>
      </div>
      <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between gap-2">
        <span>&copy; <span id="year"></span> {{ $ownerName }}. All rights reserved.</span>
        <span class="mono small">Built with <i class="fa-solid fa-heart text-accent"></i> Laravel &amp; Bootstrap &middot; Dhaka</span>
      </div>
    </div>
  </footer>

  <!-- Mobile bottom app nav -->
  <nav class="bottom-nav d-lg-none" aria-label="Mobile navigation">
    <a href="{{ route('home') }}" class="bn-item {{ request()->routeIs('home') ? 'active' : '' }}" data-target="home"><i class="fa-solid fa-house"></i>Home</a>
    <a href="{{ route('about') }}" class="bn-item {{ request()->routeIs('about') ? 'active' : '' }}" data-target="about"><i class="fa-solid fa-user"></i>About</a>
    <div class="bn-center"><a href="{{ $hireUrl }}" aria-label="Hire me"><i class="fa-solid fa-paper-plane"></i></a></div>
    <a href="{{ route('projects.index') }}" class="bn-item {{ request()->routeIs('projects.*') ? 'active' : '' }}" data-target="projects"><i class="fa-solid fa-folder-open"></i>Projects</a>
    <a href="{{ route('blog.index') }}" class="bn-item {{ request()->routeIs('blog.*') ? 'active' : '' }}" data-target="blog"><i class="fa-solid fa-pen-nib"></i>Blog</a>
  </nav>

  <button class="icon-btn to-top" id="toTop" type="button" aria-label="Back to top"><i class="fa-solid fa-arrow-up"></i></button>
  <div class="toast-c" id="toast"><i class="fa-solid fa-circle-check"></i><span id="toastMsg"></span></div>

  <!-- Command palette -->
  <div class="modal fade" id="cmdModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content overflow-hidden">
        <input type="text" class="form-control cmd-input" id="cmdInput" placeholder="Type to jump to a section…" autocomplete="off">
        <div class="cmd-list" id="cmdList">
          <a class="cmd-item" href="{{ route('home') }}#home"><i class="fa-solid fa-house"></i>Home<small>00</small></a>
          <a class="cmd-item" href="{{ route('about') }}"><i class="fa-solid fa-user"></i>About Me<small>page</small></a>
          <a class="cmd-item" href="{{ route('services') }}"><i class="fa-solid fa-layer-group"></i>Services<small>page</small></a>
          <a class="cmd-item" href="{{ route('home') }}#skills"><i class="fa-solid fa-code"></i>Skills &amp; Toolkit<small>03</small></a>
          <a class="cmd-item" href="{{ route('about') }}#journey"><i class="fa-solid fa-briefcase"></i>Experience<small>04</small></a>
          <a class="cmd-item" href="{{ route('projects.index') }}"><i class="fa-solid fa-folder-open"></i>All Projects<small>page</small></a>
          <a class="cmd-item" href="{{ route('home') }}#github"><i class="fa-brands fa-github"></i>Open Source<small>06</small></a>
          <a class="cmd-item" href="{{ route('shop') }}"><i class="fa-solid fa-bag-shopping"></i>Digital Products<small>page</small></a>
          <a class="cmd-item" href="{{ route('blog.index') }}"><i class="fa-solid fa-pen-nib"></i>Blog<small>page</small></a>
          <a class="cmd-item" href="{{ $contactUrl }}"><i class="fa-solid fa-envelope"></i>Contact<small>09</small></a>
          <a class="cmd-item" href="{{ $hireUrl }}"><i class="fa-solid fa-handshake"></i>Hire Me<small>page</small></a>
        </div>
      </div>
    </div>
  </div>

  <!-- Scripts (deferred + bundled) -->
  <script defer src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script defer src="{{ asset('assets/frontend/js/app.bundle.min.js') }}?v={{ file_exists(public_path('assets/frontend/js/app.bundle.min.js')) ? filemtime(public_path('assets/frontend/js/app.bundle.min.js')) : '1' }}"></script>
  @stack('scripts')
</body>
</html>
