<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="robots" content="noindex, nofollow">
  <title>500 &mdash; Server Error | khayrul.dev</title>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/frontend/css/style.css') }}">

  <style>
    :root {
      --err-bg: #060b16;
      --err-surface: #0b1222;
      --err-accent: #c6f432;
      --err-border: rgba(255, 255, 255, 0.09);
      --err-muted: #94a3b8;
    }
    body.err-page {
      min-height: 100vh;
      display: flex;
      align-items: center;
      background-color: var(--err-bg);
      color: #f8fafc;
      font-family: 'Space Grotesk', system-ui, -apple-system, sans-serif;
    }
    .err-card {
      background: var(--err-surface);
      border: 1px solid var(--err-border);
      border-radius: 1.25rem;
      padding: clamp(2rem, 5vw, 3.5rem);
      box-shadow: 0 24px 70px rgba(0, 0, 0, 0.45);
    }
    .err-code {
      font-family: 'JetBrains Mono', monospace;
      font-size: clamp(3.5rem, 10vw, 6.25rem);
      font-weight: 700;
      line-height: 1;
      color: var(--err-accent);
      letter-spacing: -0.04em;
    }
    .err-prompt {
      font-family: 'JetBrains Mono', monospace;
      font-size: 0.875rem;
      color: var(--err-muted);
    }
    .btn-err-accent {
      background-color: var(--err-accent);
      color: #060b16;
      font-weight: 600;
      border: none;
      padding: 0.72rem 1.35rem;
      border-radius: 0.65rem;
    }
    .btn-err-accent:hover {
      background-color: #d6fa5c;
      color: #060b16;
    }
    .btn-err-ghost {
      background: transparent;
      color: #f8fafc;
      border: 1px solid var(--err-border);
      padding: 0.72rem 1.35rem;
      border-radius: 0.65rem;
    }
    .btn-err-ghost:hover {
      border-color: var(--err-accent);
      color: var(--err-accent);
    }
  </style>
</head>
<body class="err-page">
  <div class="bg-grid"></div>
  <div class="bg-glow g1"></div>

  <main class="container position-relative" style="z-index: 2;">
    <div class="row justify-content-center">
      <div class="col-lg-7">
        <div class="err-card text-center">
          <div class="err-prompt mb-3">
            <span style="color: #c6f432;">khayrul@dev</span>:~$ tail -n 1 storage/logs/laravel.log &rarr; HTTP 500
          </div>
          <div class="err-code mb-3">500</div>
          <h1 class="h2 fw-bold mb-3">Unexpected server error</h1>
          <p class="mb-4 mx-auto" style="max-width: 30rem; color: #94a3b8;">
            Something went wrong while handling your request. The issue has been logged and will be investigated shortly.
          </p>
          <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="{{ url('/') }}" class="btn btn-err-accent">
              <i class="fa-solid fa-house me-2"></i>Return Home
            </a>
            <a href="mailto:hello@khayrul.dev" class="btn btn-err-ghost">
              <i class="fa-solid fa-envelope me-2"></i>Report Issue
            </a>
          </div>
        </div>
      </div>
    </div>
  </main>
</body>
</html>
