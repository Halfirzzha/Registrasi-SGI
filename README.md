# PortalPro SGI - Local Starter Stack

Enterprise-grade local development skeleton for logistics portal platform.

## Stack

- Laravel 12
- PHP 8.4 runtime in Docker (requirement PHP 8.3+)
- PostgreSQL 16
- Redis 7
- Laravel Reverb + Laravel Echo
- Horizon (Redis queue)
- Octane with FrankenPHP
- Mailpit
- Adminer
- Dedicated scheduler service

## Services

- app: Octane + FrankenPHP HTTP runtime
- postgres: primary relational database
- redis: cache, session, and queue backend
- reverb: websocket server
- horizon: queue worker and monitoring process
- scheduler: schedule daemon
- mailpit: SMTP capture + inbox UI
- adminer: database UI

## Quick Start

```bash
cp .env.example .env

docker compose up -d --build
```

## Environment Profiles

Use `.env.example` as baseline, then apply one profile override:

- Docker profile: keep default `.env.example` service hostnames (`postgres`, `redis`)
- Host-local profile: merge overrides from `.env.local.example`
- Production baseline: merge hardened overrides from `.env.production.example`

## Verification

```bash
docker compose ps

docker compose exec -T app php artisan about --only=environment,cache,drivers
docker compose exec -T horizon php artisan horizon:status
docker compose exec -T scheduler php artisan schedule:list
```

## VPS Go-Live Checklist

Before opening traffic in production:

1. Set production profile from `.env.production.example` (do not reuse local `.env`).
2. Generate and verify app key:

```bash
docker compose exec -T app php artisan key:generate --force
docker compose exec -T app php artisan about --only=environment
```

3. Run database migration safely:

```bash
docker compose exec -T app php artisan migrate --force
```

4. Warm optimized caches:

```bash
docker compose exec -T app php artisan optimize:clear
docker compose exec -T app php artisan config:cache
docker compose exec -T app php artisan route:cache
docker compose exec -T app php artisan event:cache
docker compose exec -T app php artisan view:cache
```

5. Validate runtime health and queue workers:

```bash
curl -fsS http://127.0.0.1/health
docker compose exec -T horizon php artisan horizon:status
docker compose exec -T scheduler php artisan schedule:list
```

6. Ensure production hardening variables are set:
    - APP_ENV=production, APP_DEBUG=false
    - SESSION_SECURE_COOKIE=true, SESSION_HTTP_ONLY=true
    - TRUSTED_PROXIES set to known proxy addresses
    - HEALTH_EXPOSE_DETAILS=false
    - PUBLIC_REGISTRATION_STATUS_CACHE_SECONDS=20 (or tuned value)

7. Ensure test safety guard is never disabled in CI or VPS runtime:
    - keep ALLOW_UNSAFE_TEST_DATABASE=false for normal test execution
    - only set true on a dedicated isolated test database

## Local URLs

- App: http://localhost:8000
- Health: http://localhost:8000/up
- JSON Health: http://localhost:8000/health
- Reverb server port: http://localhost:8080
- Horizon dashboard: http://localhost:8000/horizon
- Adminer: http://localhost:8081
- Mailpit UI: http://localhost:8030

## Local Domain URLs (Optional)

This stack includes a Caddy reverse proxy so you can use local domain-style URLs on port 80:

- App: http://portal.localhost
- Mailpit UI: http://mail.portal.localhost
- Adminer: http://db.portal.localhost
- Reverb: http://reverb.portal.localhost

Notes:

- Modern browsers resolve `*.localhost` to loopback automatically, so no `/etc/hosts` entry is usually needed.
- If port 80 is used by another app, set `PROXY_PORT` in `.env` (for example `PROXY_PORT=8088`) and access with that port.

## Quality Gates

```bash
composer analyse
php artisan test
php artisan test --parallel
npm run build
npm run audit:deps
```

## Performance and Security Test Pack

K6 scripts for public vendor registration are available at [tests/performance/README.md](tests/performance/README.md).

Quick start:

```bash
k6 run tests/performance/k6/vendor-registration-load.js \
	-e BASE_URL=http://localhost:8000 \
	-e PROFILE=smoke \
	-e FLOW_MODE=full_submit

k6 run tests/performance/k6/vendor-registration-security.js \
	-e BASE_URL=http://localhost:8000
```

Limiter controls for benchmark windows are now configurable from env:

- `BACKOFFICE_RATE_LIMIT_PER_MINUTE`
- `PUBLIC_VENDOR_RATE_LIMIT_PER_MINUTE`
- `HEALTH_RATE_LIMIT_PER_MINUTE`

Vendor registration side effects are queued via `VENDOR_SIDE_EFFECTS_QUEUE` to keep request latency stable under burst traffic.

Operational controls for side-effects:

- `VENDOR_SIDE_EFFECTS_ENABLED`
- `VENDOR_DATABASE_NOTIFICATION_ENABLED`
- `VENDOR_DATABASE_NOTIFICATION_ACTIVE_ONLY`
- `VENDOR_SIDE_EFFECTS_CHUNK_SIZE`

Horizon queue coverage for side-effects:

- `HORIZON_QUEUES` (default: `default,notifications`)

Public anti-bot controls (Cloudflare Turnstile):

- `TURNSTILE_ENABLED`
- `TURNSTILE_TEST_MODE` (local/testing only)
- `TURNSTILE_TEST_TOKEN`
- `TURNSTILE_SITE_KEY`
- `TURNSTILE_SECRET_KEY`
- `TURNSTILE_VERIFY_URL`

## Cache Automation

Startup cache management is handled by [docker/entrypoint.sh](docker/entrypoint.sh).

- clear cache: optimize clear
- warm cache: config, routes, events, views
- fail-safe behavior: startup is not blocked by optional cache warmup failures

Control flags in env:

- AUTO_CACHE_MANAGE
- AUTO_CACHE_CLEAR
- AUTO_CACHE_WARM
- CACHE_WARM_CONFIG
- CACHE_WARM_ROUTE
- CACHE_WARM_EVENTS
- CACHE_WARM_VIEW

## Filament v3

This starter is now aligned to Laravel 12 and Filament v3.

Backoffice panel provider:

- [app/Providers/Filament/BackofficePanelProvider.php](app/Providers/Filament/BackofficePanelProvider.php)

Create first Backoffice user using native Filament command:

```bash
php artisan make:filament-user
```

### User Status Values

The `users.status` field uses an enum with these values:

- `active` (default)
- `inactive`
- `blocked`

## Upload Branding Images

To upload logo and favicon directly, place files in a single official path:

- storage/app/public/backoffice/branding/logo-light.png
- storage/app/public/backoffice/branding/logo-dark.png
- storage/app/public/backoffice/branding/favicon.png
- storage/app/public/backoffice/branding/sgi-brand.webp

The Backoffice panel automatically reads those files via [app/Providers/Filament/BackofficePanelProvider.php](app/Providers/Filament/BackofficePanelProvider.php), and now only uses the Backoffice path above.

## Default Avatars (By Gender)

Default avatar assets are stored in:

- storage/app/public/backoffice/avatar/avatar-putra.png
- storage/app/public/backoffice/avatar/avatar-putri.png

When users.avatar is empty, Backoffice uses a default avatar by gender:

- male: storage/app/public/backoffice/avatar/avatar-putra.png
- female: storage/app/public/backoffice/avatar/avatar-putri.png

For custom user avatars, set `users.avatar` to either:

- Relative public storage path, for example `backoffice/avatar/users/john-doe.png`
- Full URL, for example `https://cdn.example.com/avatar/john-doe.png`

Storage symlink is handled automatically on container startup through [docker/entrypoint.sh](docker/entrypoint.sh) when `AUTO_STORAGE_LINK=true`, using a relative symlink so it stays valid both in Docker and in the host workspace.

Manual command (if needed):

```bash
php artisan storage:link
```
