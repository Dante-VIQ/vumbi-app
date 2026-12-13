# Shared Hosting Deployment

The hosting PHP installation must allow Composer to start child processes. Composer uses `proc_open`; hosting configurations that include `proc_open`, `proc_close`, or `popen` in `disable_functions` will fail with:

```text
The Process class relies on proc_open, which is not available on your PHP installation.
```

## Preferred deployment

Build on the same PHP 8.2+ platform locally or in CI. Do not run `composer update` on the shared host.

```bash
./scripts/build-production.sh
```

Set `DEPLOY_MIGRATE=1` only when migrations should run after the build:

```bash
DEPLOY_MIGRATE=1 ./scripts/build-production.sh
```

Upload or deploy:

- `vendor/`
- `public/build/`
- `bootstrap/cache/`
- the application source
- `.env` configured for production
- `composer.lock`

Do not deploy local `.env`, node modules, test databases, or credentials.

After upload, verify PHP process support if SSH is available:

```bash
php -r 'var_dump(function_exists("proc_open"));'
php -r 'echo ini_get("disable_functions");'
```

`proc_open` must return `true`. If it is disabled and the host control panel cannot enable it, use a managed Laravel host or VPS. The application can run with `proc_open` disabled, but the host cannot build dependencies or execute Composer scripts.

## Server preparation

On the shared host, point the web root at `public/`, set `APP_ENV=production`, set `APP_DEBUG=false`, and run or schedule the following commands only after deployment:

```bash
php artisan optimize
php artisan migrate --force
php artisan storage:link
```

Do not run `composer update` in production. Use a lock-file deployment built elsewhere.
