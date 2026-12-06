# Voice of Tenkasi: volunteer platform

Volunteer registration, sign-in, attendance (entry and exit times), QR check-in, PDF and Excel reports, email, and private file storage.
Laravel only: no separate frontend framework.

## What it does

| Area | Who | What |
|---|---|---|
| Marketing page | Public | `/` |
| Registration | Public | `/register`: shows the registration ID after submitting, and emails a welcome message |
| Sign-in | Everyone | `/login`: one page. An email signs in as an administrator. A registration ID signs in as a volunteer |
| Volunteer area | Volunteer | `/volunteer`: own profile, QR code, own attendance |
| Admin panel | Admin with a role | `/admin`: volunteers, attendance log, QR scanner, attendance report, files, admin users |
| Reports | Admin with `reports.view` / `reports.export` | `/admin/attendance-report`: hours by volunteer. Download as Excel or PDF |
| Volunteer PDF | Admin with `volunteers.view` | One volunteer's detail sheet. Download, print, or email to the volunteer |
| Monitoring | Admin with `system.monitoring.view` | `/pulse`: production dashboard |

Events, forms, and salary are not in the app. Event sign-up uses Google Forms, linked from the marketing page.

## Stack

- PHP 8.5, Laravel 13
- Filament 5 (admin and volunteer panels)
- Livewire 4 and Flux (free edition) for public pages
- Tailwind CSS 4 and Vite 8, only for the public pages
- PostgreSQL, through PgBouncer in production
- Spatie: permission, activity log, backup, simple-excel
- Laravel Pulse (monitoring), barryvdh/laravel-dompdf (PDF), endroid/qr-code (QR codes)
- AWS S3 or compatible storage for uploaded files

## Packages and why

| Package | Purpose | Notes |
|---|---|---|
| `filament/filament` | Admin and volunteer panels | Includes Livewire |
| `livewire/flux` (free) | Public page components | Check the licence covers your use |
| `spatie/laravel-permission` | Roles and permissions | 6 roles, 21 permissions |
| `spatie/laravel-activitylog` | Audit trail: changes, prints, PDF downloads | Passwords are never logged |
| `laravel/pulse` | Production monitoring | Replaces Telescope and the Health package |
| `spatie/laravel-backup` | Encrypted nightly backups | Set up below |
| `spatie/simple-excel` | Excel exports | Streams rows, so large exports stay small in memory |
| `barryvdh/laravel-dompdf` | PDF generation | Pure PHP, no browser needed |
| `endroid/qr-code` | QR codes | |
| `league/flysystem-aws-s3-v3` | S3 file storage | |

Removed in an earlier round: Telescope from production (it is back for local development only, see below), the Health package and its Filament page (Pulse and `/up` cover it), and Tinker.

## Roles and permissions

| Role | Can do |
|---|---|
| Super Admin | Everything, including Pulse |
| Administrator | Volunteers, attendance, files, reports, admin users |
| Volunteer Manager | Volunteers and reports |
| Attendance Manager | Attendance, volunteer lookup, reports |
| Document Manager | Files only |
| Viewer | Read-only volunteers, attendance, files, reports |

Assign roles in **Admin users**, or from the command line: `php artisan admin:grant you@example.com "Administrator"`.

## Access and security

- One sign-in page. Wrong details always get the same message.
- Five failed attempts per identifier and IP lock sign-in for a minute.
- Only one account type is signed in per browser.
- Session ID regenerated at sign-in. Cookies are `Secure`, `HttpOnly`, `SameSite=Lax` (see `.env.example`).
- QR codes, photos, PDFs, and prints are only for the owner, or for an authorised admin.
- Security headers on every response. Camera allowed for this site only, for the QR scanner.
- Passwords need 8 characters or more.

## First installation

```bash
cp .env.example .env
composer install
php artisan key:generate

php artisan migrate
php artisan vendor:publish --tag=laravel-activitylog-migrations
php artisan vendor:publish --tag=pulse-migrations
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan vendor:publish --provider="Spatie\Backup\BackupServiceProvider"
php artisan migrate

php artisan db:seed --class=RolesAndPermissionsSeeder
php artisan make:filament-user
php artisan admin:grant you@example.com "Super Admin"

php artisan queue:table && php artisan migrate   # jobs table for emails
php artisan filament:assets
php artisan storage:link
php artisan view:clear

npm install && npm run build
php artisan serve
```

## Email

Emails are queued. Set these in `.env`:

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=...
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="volunteers@your-ngo.org"
MAIL_FROM_NAME="Voice of Tenkasi"
QUEUE_CONNECTION=database
```

Run a queue worker on the server (under Supervisor or systemd): `php artisan queue:work --tries=3`.

Emails sent:
- **Welcome:** after registration, with the registration ID. Never the password.
- **Hours summary:** an admin clicks "Email summary" on a volunteer. The PDF is attached and goes only to that volunteer's address.

## Reports and exports

- **Attendance report:** choose a period. Hours are totalled for completed sessions only. Open sessions are excluded until checked out.
- **Excel:** the attendance report exports every session, one per line. Volunteer lists export all volunteers, or only the selected rows.
- **PDF:** attendance summary, volunteer list (selected rows), and a single volunteer's detail sheet.
- Every volunteer PDF download and print is recorded in the activity log.

Tamil names: dompdf's default font does not include Tamil letters. If names are stored in Tamil, install a Tamil TTF such as Noto Sans Tamil in dompdf's font folder before generating PDFs. Ask before rolling this out.

## Telescope (local development only)

Telescope shows every request, query, job, mail, and exception while you develop. It is a dev dependency and is loaded only when `APP_ENV=local`, so it is not in production.

One-time setup on your machine:

```bash
composer install                      # includes dev dependencies
php artisan vendor:publish --tag=telescope-migrations
php artisan migrate
```

Then open `/telescope` after signing in as an admin with the `system.telescope.view` permission (Super Admin has it). Telescope's default would let anyone in on a local machine. This project overrides that, so a guest gets a 403.

Production installs use `composer install --no-dev`, which removes Telescope. For a test, `tests/Feature/TelescopeLocalOnlyTest.php` checks that `/telescope` does not exist outside local.

## Monitoring with Pulse

`/pulse` shows slow requests, slow queries, errors, queues, and server usage. Pulse is light enough for production. Access is limited by the `system.monitoring.view` permission. Pulse is not a debugger: use local logs and the activity log for investigations.

## Backups

Backups are encrypted and stored off-server. Set up once:

1. Publish the config: `php artisan vendor:publish --provider="Spatie\Backup\BackupServiceProvider"`.
2. In `config/backup.php`:
   - `source.databases` → `['pgsql']`
   - `source.files.include` → `[storage_path('app/private')]`
   - `destination.disks` → `['s3']` (a private bucket)
   - `encryption` → `'default'`, `password` → `env('BACKUP_ARCHIVE_PASSWORD')`
3. Set `BACKUP_ARCHIVE_PASSWORD` in `.env`. Store it separately from the server. Without it, backups cannot be opened.
4. The server needs `pg_dump`. Install the PostgreSQL client tools matching your server version.
5. Test a restore on a separate machine before relying on backups.

The schedule is in `routes/console.php`: backup nightly at 02:00, clean old backups at 03:00, and check backup health at 03:30. Keep the scheduler running with `* * * * * cd /path/to/app && php artisan schedule:run >> /dev/null 2>&1`.

## PgBouncer (production)

See `docker/pgbouncer/README.md`. Laravel connects to PgBouncer on port 6432 in transaction mode.

## Local development

- Telescope is on locally (see above). Pulse is for production.
- Use `php artisan serve` and `npm run dev` together.
- Tests use SQLite in memory: `php artisan test`.

## Tests

```bash
php artisan test
```

The CI workflow runs the tests, then checks the migrations against PostgreSQL.

## Operational notes

- Never commit `.env`, `userlist.txt`, or production credentials.
- Imported volunteers without a password must have one set in the admin panel before they can sign in.
- QR scanning needs camera permission, and HTTPS outside localhost.
- The old `volunteers:import-sqlite` command still updates existing rows by `registration_id`.

## Removing old permissions

Round 3 created permissions that no longer exist. Remove them once:

```sql
DELETE FROM permissions WHERE name IN (
  'events.view', 'events.manage',
  'system.health.view', 'system.telescope.view'
);
```
