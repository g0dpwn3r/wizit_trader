## Purpose

Short, practical guidance for AI coding agents working on this repository (Laravel 8 PHP app with Laravel Mix front-end). Focus on concrete, discoverable patterns, common commands, and where to change behavior.

## Big picture

- Framework: Laravel 8 (see `composer.json`). PHP 7.4+ is expected.
- App structure: standard Laravel layout. Back-end controllers live under `app/Http/Controllers`, models under `app/`, routes in `routes/`, views in `resources/views` and asset sources in `resources/js`/`resources/sass`.
- Authentication: Uses Laravel auth routes via `Auth::routes(['verify' => true])` in `routes/web.php`. Email verification is enabled. The dashboard is protected by `auth` + `verified` middleware (`DashboardController`).

## Key files to inspect first

- `routes/web.php` — wired endpoints and custom POST endpoints (`/proclogin`, `/procregister`, `/procregister/checkemail`, `/procregister/checkpassword`).
- `app/Http/Controllers/*` — Login/Register/Dashboard/Home controllers contain the primary app flows. Controllers return views or JSON (AJAX) responses and use `$request->validate()`.
- `app/Data.php` — simple Eloquent model used by `HomeController` via constructor injection.
- `resources/views/pages` — registration, components, and layout fragments (head/banner/register form).
- `database/migrations` and `database/seeds` — schema and seed data.
- `composer.json` / `package.json` — developer commands, Laravel Mix config and dependencies.
- `Dockerfile`, `create_container.sh`, `reset.sh` — container and development environment helpers. Docker image includes Xdebug.

## Data flows & patterns (concrete examples)

- Home page: `HomeController::__construct` injects `App\Data` and populates `$this->data` which is passed to the `home` view. Change site-wide page data there.
- Registration flow: `RegisterController::register` validates `reg_email` and `reg_password`, hashes with `Hash::make()` and creates a `User` record, then redirects to `/`. There are AJAX endpoints for live checks at `/procregister/checkemail` and `/procregister/checkpassword` that return JSON and use HTTP 500 for validation failure.
- Login flow: `LoginController::login` uses `Auth::attempt()` and returns redirect on success or JSON 500 on failure.

## Conventions & gotchas

- Validation style: controllers use `$request->validate()` and return JSON with HTTP 500 on client input errors — follow that pattern for new AJAX endpoints.
- Routes use controller string notation (`Controller@method`) in `routes/web.php` rather than route closures.
- Views are Blade templates under `resources/views` and partials are included with `@include('pages.components.*')`.
- Environment: `.env` is expected. Composer scripts attempt to copy `.env.example` to `.env` on install, but check it locally if it already exists.
- Database credentials and mail settings come from `.env`; do not hardcode secrets.

## Build / run / debug (exact commands)

Install PHP deps and generate app key:

```bash
composer install
# if .env missing
cp .env.example .env
php artisan key:generate
```

Run migrations & seed (adjust .env DB credentials first):

```bash
php artisan migrate --seed
```

Frontend (assets) build using Laravel Mix:

```bash
npm install
npm run dev    # build for development
npm run production   # build for production
```

Local dev using PHP built-in server or Docker (repo contains helpers):

```bash
php artisan serve      # simple local server
# OR build a container (Dockerfile + create_container.sh exist)
./create_container.sh  # project helper - inspect script before running
```

Tests:

```bash
./vendor/bin/phpunit   # runs PHPUnit using phpunit.xml
```

Debugging: the Docker image installs Xdebug — containerized debugging is preferred if using the provided Dockerfile.

## How to add a new endpoint

1. Add route in `routes/web.php` using the existing controller@method style.
2. Implement method in `app/Http/Controllers/YourController.php`. Follow existing patterns: use `$request->validate()`, return view for page loads, return JSON with 200 or 500 for AJAX.
3. Add Blade template under `resources/views` and link asset inclusion via `resources/js` if needed.

## Tests & quick checks

- Add feature tests under `tests/Feature` that mimic HTTP requests to controllers (see `TestCase.php` for app bootstrapping).
- Run `phpunit` after migrations and seeding.

## When to open a PR vs small patch guidance for AI

- Prefer small, focused changes. Match existing style (controller validations, JSON error responses, redirect behavior). Reference the exact view/route changed in PR descriptions.

## Where to look for more context

- `README.md` provides generic Laravel info. Use `composer.json` and `package.json` for exact versions and scripts. Inspect `Dockerfile` and `create_container.sh` before running containers.

---

If anything here is unclear or you want more details (example tests, a CI job, or how `create_container.sh` works), tell me which area to expand and I'll add it.
