# Modular Service Pattern & API-First Architecture Rules

1. **Domain / Module Organization:**
   - Organize all business logic inside `app/Services/` (or `app/Domains/`):
     - `Portfolio`: `ProjectService`, `CategoryTagService`, `ProductService`, `RepositoryService`
     - `Blog`: `PostService`, `CommentService`, `NewsletterService`
     - `Career`: `ExperienceService`, `SkillService`, `ServiceOfferingService`
     - `Engagement`: `MessageService`, `AnalyticsService`
     - `System`: `SettingService`, `SeoService`, `MediaService`, `ActivityLogService`

2. **Thin Controllers & Strict 3-Step Flow (PHP 8.4):**
   - Controllers (`Web`, `Admin`, `Api\V1`) must NEVER contain direct Eloquent queries, file upload code, or `DB::transaction()`.
   - Follow a strict 3-step flow:
     1. Validate requests via dedicated `FormRequest` classes.
     2. Pass validated data/DTOs to a `Service` method.
     3. Return a Blade `view()`, `redirect()`, or `JsonResource`.

3. **Database Transactions:**
   - Wrap multi-table writes (e.g., syncing project/post categories & tags, media replacement, logging admin activity) inside `DB::transaction()`.

4. **API-First Readiness (`/api/v1`):**
   - Expose all CRUD actions, contact form submissions, newsletter subscriptions, blog comments, and portfolio filters under `routes/api.php` (`/api/v1/*`) using Laravel `JsonResource` (`app/Http/Resources/V1/*`).
   - Configure Sanctum stateful domains (`EnsureFrontendRequestsAreStateful`) so jQuery AJAX consumes `/api/v1/*` via session cookies today, while Vue.js and Mobile Apps consume the same endpoints via Bearer tokens tomorrow.