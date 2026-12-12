# Tech Stack, Updated Design Tokens & Bootstrap 5.3 Rules

1. **Core Backend & Migration Stack:**
   - **PHP & Framework:** PHP 8.4+ (use modern PHP 8.4 features like property hooks, asymmetric visibility, `array_find()`, and strict typing `declare(strict_types=1);` where appropriate) with the latest Laravel version.
   - **Database & Cache:** MySQL / PostgreSQL and Redis (with file/database cache fallback).
   - **Authentication:** Laravel Breeze (Blade stack) for Admin web login + Laravel Sanctum for Stateful AJAX and future Vue.js / Mobile App API tokens.
   - **Current Frontend (Phase 1):** Laravel Blade templates, **Bootstrap 5.3.3**, Font Awesome 6.5+, jQuery 3.7.1 (modular AJAX), and custom CSS (`style.css` & `admin.css`).
   - **Future Frontend (Phase 2):** Decoupled architecture ready for seamless migration to Vue.js (SPA/Inertia) and Mobile App without rewriting backend services.

2. **Strict Bootstrap 5.3 Guidelines (NO Tailwind CSS):**
   - NEVER use Tailwind CSS utility classes in Blade views.
   - Configure `Illuminate\Pagination\Paginator::useBootstrapFive();` inside `AppServiceProvider::boot()`.
   - Build all responsive grids and alignments strictly using Bootstrap 5.3's `container`, `row`, `col-*`, and `d-flex` utilities.

3. **Updated Brand Identity & Design Tokens (`khayrul.dev`):**
   - Preserve the exact CSS variables from `style.css` and `admin.css` with **Dark Mode (`data-theme="dark"`) as default** and Light Mode (`data-theme="light"`) toggle support persisted in `localStorage`:
     - **Dark Background (`--bg` / `--bg-2`):** `#060b16` / `#0a1222`
     - **Card Surface (`--card` / `--card-2`):** `#0d1629` / `#111c33`
     - **Primary Accent (`--accent`):** `#c6f432` (Electric Lime) with `--on-accent: #0a1208`
     - **Secondary Accent (`--accent-2`):** `#38bdf8` (Sky Blue)
     - **Text / Muted (`--text` / `--muted`):** `#e7edf7` / `#8b9ab4`
     - **Light Mode Accent Ink (`--accent-ink`):** `#4d7c0f` on `#f5f7fb` background
   - **Typography:** Load `Space Grotesk` (primary UI font) and `JetBrains Mono` (code, badges, terminal, dates, and technical labels).