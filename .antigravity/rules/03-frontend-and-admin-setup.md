# Frontend & Admin Template Integration Rules

1. **Strict Asset Separation:**
   - Move `/_frontend_design` static assets (images, SVGs in `assets/img/`, `style.css`, `script.js`) to `public/assets/frontend/` and link via `{{ asset('assets/frontend/...') }}`.
   - Move `/_admin_design` static assets (`admin.css`, `admin.js`, images) to `public/assets/admin/` and link via `{{ asset('assets/admin/...') }}`.
   - Delete temporary `/_frontend_design` and `/_admin_design` folders after mastering and verification.

2. **Public Frontend Blade Structure (`resources/views/frontend/`):**
   - **Master Layout (`resources/views/layouts/app.blade.php`):** Include `<html lang="en" data-theme="dark">`, `.bg-grid`, `.bg-glow.g1`, `.bg-glow.g2`, fixed `.site-nav` navbar, mobile `#mobileMenu` offcanvas, mobile `.bottom-nav`, `#cmdModal` Command Palette (`Ctrl K`), `#toast`, and `#toTop`.
   - **Modular Sections (`resources/views/frontend/sections/`):** Split `index.html` into isolated partials (1-to-1 mappable to future Vue components):
     - `hero.blade.php` (Availability pill, typed role, profile card with floating badges, tech marquee)
     - `about.blade.php` (`01 — About` & animated counters)
     - `services.blade.php` (`02 — Services` 6 cards)
     - `skills.blade.php` (`03 — Toolkit` progress meters + interactive terminal `whoami --skills`)
     - `experience.blade.php` (`04 — Trajectory` timeline + CV download)
     - `projects.blade.php` (`05 — Projects` category filter bar, Flagship card, project grid)
     - `github.blade.php` (`06 — Open Source` `#repoGrid`)
     - `products.blade.php` (`07 — Digital Products` coming soon cards)
     - `blog.blade.php` (`08 — Notes` latest articles)
     - `contact.blade.php` (`09 — Contact` budget pills, honeypot spam protection, and `.cta-band`)
   - **Inner Pages:** Support `about`, `services`, `projects`, `project-details`, `blog`, `blog-details`, and `shop` routes extending `layouts.app`.

3. **Admin Panel Blade Structure (`resources/views/admin/`):**
   - **Master Layout (`resources/views/layouts/admin.blade.php`):** Include `.admin-sidebar` (collapsible `sidebar-mini` on desktop, offcanvas on mobile), `.topbar` (search `Ctrl K`, theme toggle, notifications dropdown, profile dropdown), `.admin-bottom` mobile nav with `#quickCreate` modal, and `.admin-footer`.
   - **Admin Modules:** Build CRUD pages matching the sidebar navigation: `Dashboard` (with SVG sparklines, visitor chart, traffic sources donut, recent messages, recent posts, site setup checklist, activity log), `Pages`, `Services`, `Projects`, `Blog Posts`, `Categories & Tags`, `Experience`, `Skills`, `GitHub Repos`, `Digital Products`, `Messages`, `Comments`, `Subscribers`, `Media Library`, `SEO`, `Profile`, and `Settings`.
   - **Auth Styling:** Style Breeze's `resources/views/auth/login.blade.php` using the `.auth-body` / `.auth-wrap` split layout from `admin.css`.

4. **Zero Inline JavaScript (Modular jQuery):**
   - NEVER write inline `<script>` tags inside Blade files.
   - Keep UI interactions in `public/assets/frontend/js/script.js` and `public/assets/admin/js/admin.js`, and place API AJAX handlers in `modules/*.js` with global `X-CSRF-TOKEN` header setup.