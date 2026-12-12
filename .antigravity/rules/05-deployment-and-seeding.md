# Seeding, Error Pages & PHP 8.4 Production Readiness

1. **Authentic Portfolio Seeder (`PortfolioSeeder`):**
   - Seed realistic data matching `index.html` and `dashboard.html` for **Khayrul Islam Shanto** (`khayrul.dev` — Web Engineer & Laravel Team Lead, Dhaka, Bangladesh):
     - **Stats & Profile:** 5+ Years experience, 50+ Projects, 4 Companies, 30+ Happy clients, GitHub username, contact email, WhatsApp, and social links.
     - **Work Experience:** Arialkha Limited (2024—Present, Software Developer · Team Lead), Binary Fusion (2023—2024, Web Engineer), DigitalHub Solution LTD. (2021—2023, Web Application Developer), Zakir Soft (2020—2021, Junior Web Developer).
     - **Skills:** Frontend (HTML5, CSS3, JavaScript, jQuery, Ajax, Bootstrap, Vue.js, Tailwind CSS), Backend (Laravel, PHP, MySQL, Artisan Tools, Deploy & Production), Server (Ubuntu, Cloudflare, DigitalOcean, Linode, SSL, AWS) with proficiency percentages.
     - **Projects, Services, Digital Products & Blog Posts:** Seed the flagship Multi-Vendor E-Commerce Platform, 6 core services, 4 upcoming digital products, and initial Laravel/DevOps blog articles.

2. **Brand-Consistent Error Views:**
   - Create `resources/views/errors/404.blade.php` and `500.blade.php` styled with the `#060b16` & `#c6f432` design tokens.

3. **PHP 8.4 Server Blueprint (`deploy/`):**
   - Include production templates in `deploy/`:
     - `deploy/nginx.conf` (configured for `php8.4-fpm.sock`, security headers, gzip/brotli, and static asset caching).
     - `deploy/supervisor-worker.conf` (for Laravel queue workers).
     - `deploy/DEPLOY.md` (Ubuntu VPS deployment checklist).