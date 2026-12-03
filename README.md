# School Management System

Laravel 11 + MySQL school management system with a first-run web installer.

## Phase 1 (v1.0.0)

- `/install` web installer: server requirements check, MySQL connection test, automatic `.env` creation, migrations, Super Admin creation
- Installer locks itself permanently after setup (`storage/app/installed.lock`) and returns 404 afterwards
- Login with email or username, role-based access (admin, accountant, teacher, parent, student)
- All configuration (school profile, SMTP, SMS, update settings) stored in MySQL, secrets encrypted
- `.env` holds only the database credentials and `APP_KEY`

## Installation

1. Download or clone this repository into your domain folder.
2. Install dependencies:

```bash
composer install --no-dev --optimize-autoloader
```

3. Create the environment file and application key:

```bash
cp .env.example .env
php artisan key:generate
php artisan storage:link
```

4. Point the domain document root to the `public` folder.
5. Open `https://yourdomain.com/install` and follow the three steps.

## Documentation

- `docs/INSTALL.md` — full Hostinger deployment guide
- `docs/CHANGELOG.md` — version history
