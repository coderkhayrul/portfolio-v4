# Ubuntu VPS Deployment Checklist (`khayrul.dev` — Laravel 13 + PHP 8.4)

Target stack: **Ubuntu 24.04 LTS**, **Nginx**, **PHP 8.4-FPM**, **MySQL 8 / PostgreSQL**, **Supervisor**, **Certbot (Let's Encrypt)**.

---

## 1. Server Packages & PHP 8.4 Setup

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y software-properties-common nginx mysql-server supervisor git unzip curl
sudo add-apt-repository -y ppa:ondrej/php
sudo apt update
sudo apt install -y \
  php8.4-fpm php8.4-cli php8.4-common php8.4-mysql \
  php8.4-xml php8.4-mbstring php8.4-curl php8.4-zip \
  php8.4-bcmath php8.4-intl php8.4-gd php8.4-sqlite3
```

Install Composer globally:

```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
composer -V
php -v
```

---

## 2. Database & Application Directory

```bash
sudo mkdir -p /var/www/portfolio
sudo chown -R $USER:www-data /var/www/portfolio
cd /var/www/portfolio
git clone <your-repo-url> .
```

Create production database & user in MySQL:

```sql
CREATE DATABASE portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'portfolio_user'@'127.0.0.1' IDENTIFIED BY 'STRONG_RANDOM_PASSWORD';
GRANT ALL PRIVILEGES ON portfolio.* TO 'portfolio_user'@'127.0.0.1';
FLUSH PRIVILEGES;
```

---

## 3. Environment Configuration (`.env`)

```bash
cp .env.example .env
php artisan key:generate
```

Verify key production values inside `.env`:

- `APP_NAME="Khayrul Islam Shanto"`
- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://khayrul.dev`
- `SANCTUM_STATEFUL_DOMAINS=khayrul.dev,www.khayrul.dev`
- `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_DATABASE=portfolio`, `DB_USERNAME=portfolio_user`, `DB_PASSWORD=...`
- `QUEUE_CONNECTION=database`
- `CACHE_STORE=database` (or `redis` if Redis is configured)
- `SESSION_DRIVER=database`
- `SESSION_SECURE_COOKIE=true`
- `MAIL_MAILER=smtp` + SMTP credentials + `MAIL_FROM_ADDRESS="hello@khayrul.dev"`

---

## 4. Build, Migrate, Seed & Storage Link

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force

# Initial deploy only — seeds Khayrul Islam Shanto admin user & portfolio defaults:
php artisan db:seed --force

php artisan storage:link
```

> **Important:** Immediately log in at `/login` (`hello@khayrul.dev` / seeded password) and update the admin password from `/admin/profile`.

---

## 5. Permissions & Laravel Caches

```bash
sudo chown -R www-data:www-data /var/www/portfolio/storage /var/www/portfolio/bootstrap/cache
sudo chmod -R 775 /var/www/portfolio/storage /var/www/portfolio/bootstrap/cache

php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

---

## 6. Nginx & SSL (Certbot)

```bash
sudo cp /var/www/portfolio/deploy/nginx.conf /etc/nginx/sites-available/khayrul.dev
sudo ln -sf /etc/nginx/sites-available/khayrul.dev /etc/nginx/sites-enabled/khayrul.dev
sudo rm -f /etc/nginx/sites-enabled/default
sudo nginx -t
sudo systemctl reload nginx

# Provision Let's Encrypt TLS certificate
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d khayrul.dev -d www.khayrul.dev
```

After SSL is issued, enable `Strict-Transport-Security` in `/etc/nginx/sites-available/khayrul.dev` and reload Nginx.

---

## 7. Supervisor Queue Workers & Cron Scheduler

```bash
sudo cp /var/www/portfolio/deploy/supervisor-worker.conf /etc/supervisor/conf.d/portfolio-worker.conf
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start portfolio-worker:*
sudo supervisorctl status
```

Add the Laravel scheduler cron entry for `www-data`:

```bash
(sudo crontab -u www-data -l 2>/dev/null; echo "* * * * * cd /var/www/portfolio && php artisan schedule:run >> /dev/null 2>&1") | sudo crontab -u www-data -
```

---

## 8. Zero-Downtime Redeploy Commands

```bash
cd /var/www/portfolio
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan queue:restart
sudo supervisorctl restart portfolio-worker:*
```

---

## 9. Post-Deploy Verification Checklist

- [ ] `GET https://khayrul.dev/up` returns `200 OK`
- [ ] `GET https://khayrul.dev/api/v1/health` returns `{"status":"ok","version":"v1"}`
- [ ] Security headers (`X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`) present on HTTP responses
- [ ] `/register` returns `404` (public registration disabled)
- [ ] `/admin` redirects unauthenticated users to `/login`
- [ ] `/api/v1/admin/*` rejects unauthenticated requests with `401`
- [ ] Contact form email notification processed asynchronously by `portfolio-worker`
- [ ] Custom `404` page renders for non-existent routes
