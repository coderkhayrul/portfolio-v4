@php
  $statusCode = (int) ($code ?? 500);
  $resolved = $errorPage ?? app(\App\Services\ErrorPageService::class)->forCode($statusCode);
  $badgeText = (string) ($resolved['badge_text'] ?? '// HTTP '.$statusCode);
  $headline = (string) ($resolved['title'] ?? 'Something went wrong.');
  $description = (string) ($resolved['description'] ?? 'Please try again or return to the homepage.');
  $primaryText = (string) ($resolved['primary_btn_text'] ?? 'Back to Home');
  $primaryUrl = (string) ($resolved['primary_btn_url'] ?? '/');
  $secondaryText = $resolved['secondary_btn_text'] ?? null;
  $secondaryUrl = $resolved['secondary_btn_url'] ?? null;
  $showSearch = ! empty($resolved['show_search']);
@endphp
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#060b16">
  <title>{{ $statusCode }} — {{ $headline }} · khayrul.dev</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/frontend/css/style.css') }}">
</head>
<body>
  <div class="bg-grid" style="background-color:#060b16;"></div>
  <div class="bg-glow g1"></div>
  <div class="bg-glow g2"></div>

  <main class="min-vh-100 d-flex align-items-center justify-content-center py-5 px-3 position-relative" style="z-index:2;">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-7 col-xl-6">
          <div class="p-4 p-md-5 rounded-4 text-center" style="background:var(--card,#0d1629);border:1px solid var(--border,rgba(255,255,255,.08));box-shadow:0 24px 60px rgba(0,0,0,.35);">
            @if (!empty($isPreview))
              <div class="mb-3">
                <span class="badge rounded-pill px-3 py-2 mono small" style="background:rgba(198,244,50,.12);color:var(--accent,#c6f432);border:1px solid rgba(198,244,50,.3);">
                  PREVIEW MODE &middot; HTTP {{ $statusCode }}
                </span>
              </div>
            @endif

            <div class="mono small text-accent mb-2">{{ $badgeText }}</div>
            <div class="display-1 fw-bold lh-1 mb-3 mono" style="color:var(--accent,#c6f432);font-size:clamp(4rem,10vw,6.5rem);letter-spacing:-.04em;">
              {{ $statusCode }}
            </div>
            <h1 class="h2 fw-bold mb-3">{{ $headline }}</h1>
            <p class="text-muted-c mb-4 mx-auto" style="max-width:48ch;">{{ $description }}</p>

            @if ($showSearch)
              <form action="/projects" method="GET" class="mb-4 mx-auto" style="max-width:420px;">
                <div class="input-group">
                  <input type="search" name="q" class="form-control" placeholder="Search projects or case studies…" aria-label="Search projects">
                  <button class="btn btn-accent" type="submit" aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
                </div>
              </form>
            @endif

            <div class="d-flex flex-wrap justify-content-center gap-2 gap-sm-3">
              <a href="{{ url($primaryUrl) }}" class="btn btn-accent">
                <i class="fa-solid fa-arrow-left me-2"></i>{{ $primaryText }}
              </a>
              @if (!empty($secondaryText) && !empty($secondaryUrl))
                <a href="{{ url($secondaryUrl) }}" class="btn btn-ghost">
                  {{ $secondaryText }}
                </a>
              @endif
            </div>

            <div class="mt-4 pt-3 border-top border-secondary border-opacity-10 d-flex justify-content-between align-items-center small mono text-muted-c">
              <span>khayrul.dev</span>
              <button type="button" class="icon-btn" id="themeToggle" aria-label="Toggle theme" style="width:34px;height:34px;">
                <i class="fa-solid fa-sun"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('assets/frontend/js/script.js') }}"></script>
</body>
</html>
