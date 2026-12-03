# Installation on Hostinger (shared / business hosting)

## 1. Prepare hosting

1. hPanel -> **Databases -> MySQL Databases**: create a database, a user and a strong password. Note all three.
2. hPanel -> **Advanced -> PHP Configuration**: select PHP 8.2 or newer and make sure these extensions are enabled: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `curl`, `gd`, `zip`, `bcmath`, `xml`, `tokenizer`.
3. hPanel -> **Advanced -> SSH Access**: enable SSH and note the host, port and username.

## 2. Upload the code

Option A (recommended, SSH):

```bash
ssh uXXXXXXXX@your-server-ip -p 65002
cd domains/yourdomain.com
rm -rf public_html
git clone https://github.com/muhammadawan2199-tech/School.git public_html
cd public_html
```

Option B (File Manager): download the ZIP from GitHub (Code -> Download ZIP), upload it into `domains/yourdomain.com/`, extract it, and rename the extracted folder to `public_html`.

## 3. Install dependencies (this is where `composer install --no-dev` runs)

Still inside `domains/yourdomain.com/public_html` over SSH:

```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
php artisan storage:link
chmod -R 775 storage bootstrap/cache
```

If `composer` is not found, run `composer2 install --no-dev --optimize-autoloader` (Hostinger ships Composer 2 under that name on some plans).

## 4. Point the domain at /public

hPanel -> **Domains -> yourdomain.com -> Manage -> Document root**: set it to `public_html/public`. If your plan does not allow changing the document root, the project-root `.htaccess` already forwards requests into `/public`.

## 5. Run the installer

Open `https://yourdomain.com/install` and complete the three steps:

1. Server check (all items must be green).
2. MySQL details (the installer tests the connection, writes `.env`, creates all tables).
3. Super Admin account.

After step 3 the file `storage/app/installed.lock` is created and `/install` returns 404 forever. To reinstall on purpose, delete that file and the database tables manually.

## 6. After installation

- Log in and open **Settings** to set the school name, logo, currency, timezone and SMTP.
- Keep a copy of `.env`. `APP_KEY` inside it decrypts the SMTP password and GitHub token stored in MySQL.
- Add the cron job in hPanel -> **Advanced -> Cron Jobs**: `* * * * * php /home/uXXXXXXXX/domains/yourdomain.com/public_html/artisan schedule:run >> /dev/null 2>&1`
- Enable free SSL: hPanel -> **Security -> SSL**.

## 7. Updating

Log in as Super Admin -> **System Update** -> Check for updates -> Download & apply. The updater backs up the code, keeps `.env`, `storage` and uploads, runs migrations and rolls back automatically if any step fails.

Manual alternative over SSH:

```bash
cd domains/yourdomain.com/public_html
php artisan down
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan db:seed --force
php artisan optimize:clear
php artisan up
```
