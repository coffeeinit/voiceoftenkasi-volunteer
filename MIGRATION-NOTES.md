# Migration notes: Vue/Inertia removed, Livewire + Flux + Filament

> Round 2 (below) supersedes round 1 where they differ: `/thanks` is gone, and RBAC is in.


## What changed

**Removed**
- All Vue code: `resources/js/**` (Register, Login, Profile, Thanks pages and `app.js`).
- Inertia: `HandleInertiaRequests`, `config/inertia.php`, `resources/views/app.blade.php`, and the Inertia and Ziggy packages in `composer.json` and `package.json`.
- Controllers that only served Inertia pages: `VolunteerController`, `VolunteerAuthController`, `ProfileController`.
- The compiled `public/build` bundle and the stale `bootstrap/cache` files (they referenced Inertia providers).
- The old `storage/logs/laravel.log`. It may have contained volunteer data, so do not restore it from the zip.

**Public pages (3 plus login)**
- `/` is `App\Livewire\RegisterVolunteer`, a Livewire full-page component using Flux inputs. It reuses `StoreVolunteerRequest::rules()`, so the validation is unchanged.
- `/thanks` is a Blade view. It reads the registration ID from the flash session.
- `/volunteer/login` is Filament's login, customised by `App\Filament\Volunteer\Pages\VolunteerLogin` to use the registration ID instead of an email.
- `/login` redirects to `/volunteer/login`, so old links still work.

**Volunteer panel (new, Filament)**
- `App\Providers\Filament\VolunteerPanelProvider`, id `volunteer`, path `/volunteer`, guard `volunteer`.
- Dashboard widgets: profile with QR code, hours and status, and a table of the volunteer's own attendance.
- Volunteers can only open this panel (`Volunteer::canAccessPanel`).

**Admin panel**
- The dashboard now shows three numbers: volunteers (with active count), checked in now, and check-ins today (`VolunteerStatsWidget`). The Laravel account and Filament info widgets are removed.
- Everything else in `/admin` is unchanged: volunteers, attendance, QR scan, files, system health.
- `User::canAccessPanel` now allows only the `admin` panel.

**Tests**
- Registration tests now use `Livewire::test()`.
- New `PanelAccessTest` covers: volunteer login with registration ID, wrong password, volunteer blocked from `/admin`, admin blocked from `/volunteer`.

## Commands to run after pulling this

```bash
composer validate                                           # composer.json already has Inertia/Ziggy removed and livewire/flux added
composer update                                             # rebuilds composer.lock to match
php artisan optimize:clear
php artisan filament:assets
npm install                                                 # package-lock.json is already regenerated here
npm run build
php artisan test
php artisan route:list
```

If `composer update` cannot resolve `livewire/flux:^2.0`, run `composer show -a livewire/flux` to see the available versions and change the constraint in `composer.json`.

## Checked here, and what was not

Checked in this environment:
- Every PHP file parses (`php -l`, PHP 8.3; the project targets 8.5, and the syntax used is compatible).
- Filament 5 APIs used (login page methods, panel guard, user name contract, widget and table override points, route naming) were checked against the Filament 5.x source.
- Flux component names and props used in the registration form (fieldset, legend, checkbox group, select option, placeholder, viewable, description, file input, card, button href) were checked against the Flux source.
- Livewire 4 `redirectRoute`, `#[Layout]`, `#[Title]`, `@livewireStyles` and `@livewireScripts` were checked against the Livewire source.
- A Tailwind 4 + Vite 8 build of the CSS pipeline runs and emits utilities.

Not checked here (needs the real environment):
- `composer install` and a running app. The sandbox has no Packagist access, so no Laravel boot, no migrations and no PHPUnit run.
- The full Flux-styled public page. It needs `vendor/livewire/flux`, which is only present after `composer install`.

## Decisions you may want to change

- **RBAC is deferred.** Admin access is still "any admin account is a full admin". Spatie Laravel Permission can be added later on top of the `web` guard without touching the volunteer panel.
- **No password reset.** The old project did not have it, and the admin can set a new password in the admin panel. Filament can add it later with `authPasswordBroker('volunteers')` and `->passwordReset()`.
- **Inactive volunteers can still sign in**, as before. To block them, change `Volunteer::canAccessPanel` to also check `status === 'active'`.
- **Volunteers can view their profile only, not edit it.** Editing can be added as one more Filament page or form if needed.
- **Livewire sends form values back to the browser with each request**, including the password fields, as part of the component state. The value is only visible to the person typing it, and the page is replaced after a successful save. Still, avoid submitting this form on a shared computer.
- **`UPGRADE-NOTES.md` is out of date.** It describes the Inertia setup and is kept as history. `README.md` and this file are current.


## Round 2: public pages reduced, RBAC added

**Public pages are now two:** `/` (marketing, Blade + Flux) and `/register` (Livewire + Flux). `/thanks` is removed. After registration, the same page shows the ID and a link to the volunteer login.

**Volunteer login, profile and attendance are Filament only**, in the `volunteer` panel. It uses the same brand and colour as the admin panel.

**RBAC with `spatie/laravel-permission`**
- `User` uses `HasRoles`. An admin needs at least one role to enter `/admin`.
- `RolesAndPermissionsSeeder` creates 21 permissions and 6 roles (see README).
- `Super Admin` passes every check through `Gate::before` in `AppServiceProvider`. Volunteers are not `User` models, so this never applies to them.
- Resources (`Volunteer`, `Document`, relation manager, `Users`), pages (`Attendance log`, `Scan attendance`), the dashboard widget, System Health, Telescope, and the QR scan endpoint all check permissions.
- New admin **Users** resource to create accounts and assign roles (needs `users.manage`).
- `php artisan admin:grant <email> <role>` for assigning roles from the command line.

**Commands to run**

```bash
composer update                                   # installs spatie/laravel-permission ^8.5
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan migrate
php artisan db:seed --class=RolesAndPermissionsSeeder
php artisan admin:grant you@example.com "Super Admin"
php artisan test
```

**Not checked here:** the same as round 1. The sandbox cannot reach Packagist, so no `composer install`, no migrations, and no PHPUnit run. Spatie's Laravel requirement (`illuminate/contracts` ^12 or ^13) was checked from its source. Filament's permission hooks were checked against Filament 5 source.

**Placeholder copy:** the marketing page text in `resources/views/marketing.blade.php` is written generically. Replace it with the organisation's own wording.

## Round 3: one sign-in, protected data, audit trail

**Sign-in.** `/login` is the only sign-in page. Filament panels no longer have their own login pages; guests are sent to `/login`. `VolunteerLogin` is removed.

**Public pages:** `/` and `/register`. Nothing else is public.

**Protected data.** QR codes and photos are served only to the owner or to an admin with `volunteers.view`. They were public URLs before. The print sheet is at `/admin/volunteers/{id}/print`.

**Audit.** `spatie/laravel-activitylog` records changes to personal fields (not passwords) and every print.

**Security.** Password minimum raised from 6 to 8 characters. Sign-in is rate limited. Security headers are added to every response. Session cookies are secure in `.env.example`.

**Telescope** was already limited to `system.telescope.view` in round 2. Nothing else changed there. Set `TELESCOPE_ENABLED=false` in production.

**Events.** Planned, not built. Permissions `events.view` and `events.manage` are reserved; see the README for the plan.

### Commands after pulling round 3

```bash
composer update                                   # adds spatie/laravel-activitylog ^5.1
php artisan vendor:publish --tag=laravel-activitylog-migrations
php artisan migrate
php artisan db:seed --class=RolesAndPermissionsSeeder   # re-run: adds the events permissions
php artisan optimize:clear
php artisan test
```

### Move existing volunteer photos to the private disk

Photos uploaded before this round are in `storage/app/public/volunteers`. Database paths stay the same, so move the files:

```bash
mkdir -p storage/app/private/volunteers
mv storage/app/public/volunteers/* storage/app/private/volunteers/ 2>/dev/null
```

Then remove any public link to them if you created one.

### Not checked here

As before: the sandbox has no Packagist access, so no `composer install`, no migrations, and no PHPUnit run. Checked here: PHP syntax on every file, and the Filament, Livewire, Flux, Spatie Permission and Activity Log APIs against their source.

## Round 4: reduce, add reports and email, PgBouncer

**Removed:** Telescope, its migrations and config; the Health package, its Filament page, and its S3 check; Tinker; the CSV export (replaced by Excel); `UPGRADE-NOTES.md` and `FEATURE-NOTES.md`, both outdated; the event permissions (events use Google Forms).

**Added:**
- **Laravel Pulse** at `/pulse`, limited to `system.monitoring.view`.
- **Spatie Backup**: nightly encrypted backups, scheduled in `routes/console.php`. Config steps are in the README.
- **Spatie Simple Excel**: volunteer lists and attendance exported as `.xlsx`.
- **dompdf**: volunteer lists, the attendance summary, and a per-volunteer PDF, all embedding their images.
- **Email**: welcome email after registration (no password); hours-summary PDF on request.
- **Reports**: `/admin/attendance-report` with period filter, Excel and PDF downloads.
- **PgBouncer** configuration in `docker/pgbouncer/`.
- **Session and mail settings** in `.env.example`.

**Permission change:** `system.health.view` and `system.telescope.view` are replaced by `system.monitoring.view`. Re-run the seeder, then remove the old rows (SQL in the README).

**Commands after pulling round 4:**

```bash
composer update
php artisan vendor:publish --tag=pulse-migrations
php artisan vendor:publish --provider="Spatie\Backup\BackupServiceProvider"
php artisan queue:table
php artisan migrate
php artisan db:seed --class=RolesAndPermissionsSeeder
php artisan optimize:clear
php artisan test
```

**Not checked here:** nothing has been installed or run. The sandbox cannot reach Packagist. Checked here: PHP syntax on every file, route names, and the APIs of Pulse, Simple Excel, dompdf, the Backup config keys, the QR library, and Laravel's mail attachment method, all against their source.


## Round 5: Telescope for local development

- `laravel/telescope` ^5.29 is in `require-dev` only. `dont-discover` stops automatic loading.
- `AppServiceProvider` registers Telescope only when `APP_ENV=local` and the package is installed.
- `App\Providers\TelescopeServiceProvider` overrides Telescope's default access rule, which lets anyone in on a local machine. Access now needs `system.telescope.view`.
- Re-run the seeder to add `system.telescope.view`: `php artisan db:seed --class=RolesAndPermissionsSeeder`.
- Locally: `php artisan vendor:publish --tag=telescope-migrations && php artisan migrate`.
- Test: `tests/Feature/TelescopeLocalOnlyTest.php` checks `/telescope` is absent outside local.
- Not checked here: Telescope has not been installed or run (no Packagist access). Checked: its `authorization()` and `Telescope::auth` API, the migration tag `telescope-migrations`, and Laravel 12 and 13 support, against its source.
