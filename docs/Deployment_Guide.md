# ProMart.lk — Deployment Guide

This guide covers deploying ProMart.lk on a local development machine (Windows with XAMPP, or macOS/Linux), on a LAN server, and on a typical single-server production host. The application is a standard Laravel 13 monolith; it has no queue workers, external APIs or payment gateway dependencies.

A deployment diagram is available in `Figures/fig_deployment.svg` (and `.png`).

---

## 1. Deployment Requirements

| Component | Minimum | Notes |
|---|---|---|
| PHP | 8.3 (tested on 8.5) | Extensions: `pdo`, `pdo_mysql` (or `pdo_sqlite`), `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo`, `gd`, `dom` |
| Composer | 2.x | Needed for installing dependencies unless `vendor/` is shipped |
| Web server | Apache 2.4 or Nginx | The document root **must** point to `public/` |
| Database | MySQL 8.0 / MariaDB 10.4+ | SQLite 3 is supported for evaluation and automated tests |
| Disk | ~100 MB | Plus uploaded logos and project photos under `storage/app/public` |

No Node.js build step is required: Bootstrap and Bootstrap Icons are loaded from CDN and no Vite assets are referenced by the Blade layouts.

---

## 2. Environment Configuration

Copy `.env.example` to `.env` and adjust the values below. Generate the application key once with `php artisan key:generate`.

| Variable | Recommended (production) | Purpose |
|---|---|---|
| `APP_NAME` | `"ProMart.lk"` | Browser title and branding |
| `APP_ENV` | `production` | Enables production behaviour |
| `APP_KEY` | generated | Encryption of cookies/sessions — never commit or reuse across environments |
| `APP_DEBUG` | `false` | Hides stack traces from users |
| `APP_URL` | `https://your-domain.lk` | Used for generated links and asset URLs |
| `DB_CONNECTION` | `mysql` | `sqlite` for local trials |
| `DB_HOST` / `DB_PORT` | `127.0.0.1` / `3306` | Database server |
| `DB_DATABASE` | `promart` | Database name |
| `DB_USERNAME` / `DB_PASSWORD` | dedicated account | Do not use `root` with an empty password in production |
| `SESSION_DRIVER` | `database` (default) or `file` | `database` uses the `sessions` table created by migrations |
| `CACHE_STORE` | `database` (default) or `file` | `database` uses the `cache` table |
| `QUEUE_CONNECTION` | `sync` or `database` | No queued jobs are currently dispatched |
| `MAIL_MAILER` | `log` | The application does not send email; inquiries are handled in-app |
| `LOG_CHANNEL` | `stack` / `daily` | Application log |

`.env.example` is configured for SQLite by default. The demonstration `.env` used during development points at MySQL (`DB_DATABASE=promart`, `root`, empty password) for local XAMPP use only — create a dedicated database user for any shared or public deployment.

---

## 3. Local Development (Windows / XAMPP)

1. Start **Apache** and **MySQL** from the XAMPP Control Panel (only MySQL is strictly required; `php artisan serve` provides the web server).
2. Create the database:
   ```sql
   CREATE DATABASE promart CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. From the project folder:
   ```powershell
   composer install
   copy .env.example .env
   php artisan key:generate
   ```
4. Set the `DB_*` values in `.env` to `mysql`, `127.0.0.1`, `3306`, `promart`, `root`, empty password.
5. Migrate, seed, link storage and serve:
   ```powershell
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```
6. Open <http://127.0.0.1:8000> and sign in with a demo account from the README (password `password`).

**Quick SQLite trial without MySQL:**

```powershell
New-Item -ItemType File -Path database/database.sqlite -Force
# set DB_CONNECTION=sqlite in .env (DB_DATABASE can stay commented out)
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

### Windows notes

- If Composer or Artisan reports that `bootstrap/cache` or `storage` is not writable, clear the Read-only attribute:
  ```powershell
  attrib -R bootstrap\cache /S /D
  attrib -R storage /S /D
  ```
  This is common when the project is stored under a OneDrive-synced folder.
- Ensure `extension=pdo_mysql` and `extension=gd` are enabled in `php.ini`.

---

## 4. Production Deployment (Linux, Nginx + PHP-FPM)

The following procedure assumes Ubuntu 24.04 with Nginx, PHP 8.3+ FPM, MySQL 8 and Composer installed.

### 4.1 Application files

```bash
sudo mkdir -p /var/www/promart
sudo chown -R $USER:www-data /var/www/promart
# copy or git clone the project into /var/www/promart
cd /var/www/promart
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
```

Edit `.env` with production values (section 2) and point `APP_URL` at the site address.

### 4.2 Database

```sql
CREATE DATABASE promart CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'promart'@'localhost' IDENTIFIED BY 'use-a-strong-password';
GRANT ALL PRIVILEGES ON promart.* TO 'promart'@'localhost';
FLUSH PRIVILEGES;
```

```bash
php artisan migrate --force
# For a demonstration install only:
php artisan db:seed --force
```

For a real deployment, do **not** run `DemoDataSeeder`: create the first administrator manually (for example through `php artisan tinker` with a hashed password) and remove or change the demo credentials.

### 4.3 Permissions and storage link

```bash
php artisan storage:link
sudo chown -R www-data:www-data storage bootstrap/cache
sudo find storage bootstrap/cache -type d -exec chmod 775 {} \;
sudo find storage bootstrap/cache -type f -exec chmod 664 {} \;
```

`storage/app/public` holds uploaded logos and project photos exposed through the `public/storage` symlink.

### 4.4 Cache configuration and routes

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Re-run these commands after any configuration or template change. If you later edit `.env`, run `php artisan config:clear` first.

### 4.5 Nginx virtual host

```nginx
server {
    listen 80;
    server_name promart.example.lk;
    root /var/www/promart/public;

    index index.php;
    charset utf-8;
    client_max_body_size 8M;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 4.6 Apache virtual host (alternative)

```apache
<VirtualHost *:80>
    ServerName promart.example.lk
    DocumentRoot /var/www/promart/public

    <Directory /var/www/promart/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/promart-error.log
    CustomLog ${APACHE_LOG_DIR}/promart-access.log combined
</VirtualHost>
```

Enable `mod_rewrite` and `mod_headers` (`a2enmod rewrite headers`). The shipped `public/.htaccess` already routes requests to `index.php` and blocks dotfiles.

### 4.7 HTTPS

Terminate TLS at the web server or a reverse proxy. With Nginx and Certbot:

```bash
sudo certbot --nginx -d promart.example.lk
```

Set `APP_URL=https://promart.example.lk` and `APP_ENV=production`, `APP_DEBUG=false`. Cookies are encrypted by Laravel and marked `Secure` when served over HTTPS.

### 4.8 Process management

No background processes are required. If you later move sessions, cache or queues to the database, ensure MySQL is running before PHP-FPM. PHP-FPM is managed with `systemctl status php8.3-fpm`.

---

## 5. Shared Hosting (cPanel) Notes

1. Upload the project **outside** `public_html` (for example `/home/user/promart`).
2. Point the domain's document root to `/home/user/promart/public`, or upload only the contents of `public/` into `public_html` and edit `public/index.php` so `require __DIR__.'/../vendor/autoload.php'` resolves to the project location.
3. Create a MySQL database and user in cPanel and enter the credentials in `.env`.
4. Run `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force`, `php artisan storage:link`, and the cache commands via SSH or cPanel Terminal. If SSH is unavailable, run migrations locally against the remote database and upload `storage/` and `vendor/`.
5. Ensure `storage/` and `bootstrap/cache/` are writable (`755`/`775`).

---

## 6. Post-Deployment Verification

| Step | Check |
|---|---|
| 1 | `GET /` returns 200 with categories, featured companies and the Trust Score bar |
| 2 | `GET /marketplace` lists only verified, active companies; filters and pagination work |
| 3 | `GET /companies/ranking` and `/companies/success` render with scores between 0 and 100 |
| 4 | `GET /companies/{slug}` and `/listings/{slug}` load an approved company/listing |
| 5 | Register a customer, submit an inquiry from a company profile, and see it in the customer dashboard |
| 6 | Log in as a company and reply to the inquiry; confirm the status becomes `replied` and the reply appears |
| 7 | Log in as an admin and verify a pending company; confirm it appears in the marketplace |
| 8 | Accessing `/admin/...` as a customer or company returns **403**; guests are redirected to `/login` |
| 9 | Uploaded logos and project photos resolve through `/storage/...` |
| 10 | With `APP_DEBUG=false`, an unknown URL renders the standard 404 page without a stack trace |
| 11 | Registering without ticking the privacy consent checkbox is rejected; `/privacy` and the footer Privacy Notice link load |
| 12 | Submit an inquiry and confirm the company owner's bell shows an unread badge; open the notification and land on the inquiry; `/notifications` lists it and **Mark all as read** clears the badge |

Automated regression check (uses the in-memory SQLite test database):

```bash
php artisan test
```

Expected: 152 tests passing (864 assertions).

---

## 7. Routine Maintenance and Backups

**Database backup (MySQL):**

```bash
mysqldump -u promart -p --single-transaction --routines --triggers promart > promart-$(date +%F).sql
```

**Restore:**

```bash
mysql -u promart -p promart < promart-YYYY-MM-DD.sql
```

**Uploaded media backup:** archive `storage/app/public/` (logos and project photos). The `public/storage` symlink is recreated with `php artisan storage:link`.

**Log rotation:** configure `LOG_CHANNEL=daily` in `.env` and prune `storage/logs/` periodically, or use logrotate on `storage/logs/laravel.log`.

**Updating the application:** replace the code, run `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force`, then `php artisan config:cache route:cache view:cache`.

**Regenerating demo media (demonstration environments only):**

```bash
php artisan promart:logos
php artisan promart:project-photos
```

---

## 8. Troubleshooting

| Symptom | Likely cause | Resolution |
|---|---|---|
| `500` with "Please provide a valid cache path" | `storage/framework/*` missing or read-only | Create `storage/framework/{cache,sessions,views}` and clear Read-only attributes (`attrib -R storage /S /D` on Windows) |
| `SQLSTATE[HY000] [2002] No connection could be made` | MySQL not running or wrong `DB_HOST`/`DB_PORT` | Start MySQL; verify `.env` and `php artisan config:clear` |
| `SQLSTATE[HY000] [1045] Access denied` | Wrong database credentials | Update `DB_USERNAME`/`DB_PASSWORD`; clear cached config |
| `SQLSTATE[HY000]: no such table` | Migrations not run (or wrong SQLite file) | Run `php artisan migrate --seed` against the configured database |
| `419 Page Expired` | CSRF token mismatch / expired session | Reload the form; check `SESSION_DRIVER` and `APP_KEY`; ensure storage is writable |
| Browser unstyled | CDN blocked | Allow `cdn.jsdelivr.net` in the network/firewall (Bootstrap CSS/JS and icons are loaded from CDN) |
| Images broken under `/storage/...` | Storage symlink missing | Run `php artisan storage:link` (or `mklink /D` on Windows without symlink privilege) |
| Uploaded files missing after restart (Docker) | Uploads stored inside container | Mount `storage/app/public` as a persistent volume |
| `403 You do not have permission to access this page.` | Role middleware rejected the account | Sign in with an account of the correct role; verified via `role` column |
| PHP 8.5 deprecation about `PDO::MYSQL_ATTR_SSL_CA` | Old config used deprecated constant | Already resolved in `config/database.php` (uses `Pdo\Mysql::ATTR_SSL_CA` when available) |

---

## 9. Rollback

1. Restore the previous release directory (or git checkout of the previous tag).
2. Restore the database dump taken before the update.
3. Clear caches: `php artisan optimize:clear`.
4. Rebuild caches: `php artisan config:cache route:cache view:cache`.
5. Re-run the post-deployment verification checklist.
