# Security Hardening, Caching & Queue Rules

1. **Authentication & Route Protection:**
   - Disable public `/register` routes in `routes/auth.php`. Seed the primary admin account (`Khayrul Islam Shanto`) exclusively via `DatabaseSeeder`.
   - Protect all `/admin/*` web routes with `auth` middleware and `/api/v1/admin/*` endpoints with `auth:sanctum`.
   - Enforce `noindex, nofollow` meta tags on all admin and auth layouts.

2. **Spam, Validation, XSS & File Upload Hardening:**
   - Validate the hidden honeypot field (`website` must be empty) and apply `throttle:3,1` middleware on `POST /api/v1/contact`, `POST /api/v1/newsletter`, and `POST /api/v1/blog/{slug}/comments`.
   - Define explicit `$fillable` arrays on all Eloquent Models; never use `$guarded = []`.
   - Escape all Blade outputs `{{ $var }}`. Only allow sanitized HTML for blog post rich-text bodies.
   - Centralize all uploads (project thumbnails, blog covers, CV PDF, media library) in `MediaService`: validate MIME types (`jpg,jpeg,png,webp,svg,pdf|max:5120`), store in `storage/app/public/`, and generate hashed filenames (`$file->hashName()`).

3. **Caching & Performance:**
   - Cache public portfolio sections, settings, and SEO metadata (`portfolio_home_cache`, `site_settings_cache`) and automatically invalidate (`Cache::forget`) inside Service methods on create/update/delete.
   - Keep `admin.css` and `admin.js` strictly isolated from public `layouts/app.blade.php`.

4. **Event-Driven Queues:**
   - Dispatch queued events (`ContactMessageReceived`, `NewsletterSubscribed`) to handle email notifications asynchronously without slowing down AJAX responses.