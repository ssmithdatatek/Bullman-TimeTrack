# Running this project with Laragon (Windows)

This app is **Laravel 8** and expects **PHP ^7.3 or ^8.0** (see `composer.json`).

## 1. PHP and Laragon services

- Laragon: **Start All** (Apache or Nginx + MySQL if you use local DB).
- **Menu → PHP → version**: choose **8.0** (or 7.4) if available.

## 2. Project location (avoid spaces in the URL path)

Your repo path contains spaces (`Bullman - TimeTrack`). Laragon and some tools behave better with a short path.

**Option A — Symlink into Laragon’s `www` folder** (recommended, run **cmd as Administrator**):

```bat
mklink /D "C:\laragon\www\TimeTrack" "c:\Users\StuartSmith\source\repos\Bullman - TimeTrack"
```

Then work from `C:\laragon\www\TimeTrack` in the terminal, or keep editing in your repo (same files).

**Option B — Keep the project where it is** and use `php artisan serve` (see step 5).

## 3. Install PHP dependencies

Open **Laragon Terminal** (so it uses Laragon’s PHP), `cd` to the project folder, then:

```bat
composer install
```

If you do not have a `.env` file yet:

```bat
copy .env.example .env
php artisan key:generate
```

## 4. Database: hosted MySQL vs local copy

**You do not have to export a copy to Laragon** if:

- The host allows **remote MySQL** connections from your IP (or `0.0.0.0` / `%` user — follow your host’s security guidance).
- **Firewall / security groups** allow your home/office IP on port `3306` (or the port your host uses).
- You put the correct values in `.env`: `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, and if the host requires SSL, configure that per your provider’s Laravel docs (often `MYSQL_ATTR_SSL_CA` in `database.php` or options in `.env`).

**When a local database is still a good idea**

- You want to work **offline**, run **destructive migrations/tests** safely, or avoid touching **production/staging** data.
- Your host **blocks** remote MySQL from desktop IPs.

Then create a database in **Laragon’s MySQL** (HeidiSQL / phpMyAdmin / `mysql` CLI), set `.env` to `DB_HOST=127.0.0.1`, `DB_USERNAME=root`, `DB_PASSWORD=` (Laragon default is often empty), import a dump if you need real data, or run `php artisan migrate` (and seeders if you use them) for a fresh schema.

## 5. Point the web server at Laravel’s `public` folder

Laravel’s document root must be the **`public`** directory, not the repo root.

**Quick test (no vhost tuning):** from the project folder:

```bat
php artisan serve
```

Open `http://127.0.0.1:8000` (or the URL Artisan prints).

**With Laragon’s Apache `.test` site:** ensure the virtual host **DocumentRoot** (or equivalent) is:

`...\TimeTrack\public`  
(or `...\Bullman - TimeTrack\public` if you did not symlink).

Reload Apache after changes.

## 6. Application URL

In `.env`, set `APP_URL` to match how you open the site, for example:

- `APP_URL=http://127.0.0.1:8000` if using `artisan serve`
- `APP_URL=http://timetrack.test` if using a Laragon hostname

## 7. Migrate the database

After `.env` database settings are correct:

```bat
php artisan migrate
```

## 8. Common issues

| Issue | What to check |
|--------|----------------|
| 500 / blank page | `storage` and `bootstrap\cache` writable; `APP_DEBUG=true` while developing |
| CSS/JS wrong host | `APP_URL` matches the URL in the browser |
| Database connection refused | Host firewall, MySQL user `HOST`, correct `DB_PORT`, SSL options |
| Old PHP errors | Laragon PHP version vs `composer.json` |
