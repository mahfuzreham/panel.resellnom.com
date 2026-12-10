# Laravel 12 Setup

The `standalone-whmcs-platform` branch is being migrated to Laravel 12. The existing native-PHP implementation is retained in the branch history and legacy source paths while the Laravel application becomes the active front controller.

## Requirements
- PHP 8.2+
- Composer 2
- MySQL 8+ or MariaDB 10.6+
- PHP extensions required by Laravel 12: Ctype, cURL, DOM, Fileinfo, Filter, Hash, Mbstring, OpenSSL, PCRE, PDO, Session, Tokenizer, XML; also enable pdo_mysql.
- Web server document root should point to the repository's `public/` directory. If the hosting provider requires the repository root as document root, the root rewrite file forwards requests to `public/`; keep application source directories inaccessible.

## Local installation
1. Clone and checkout `standalone-whmcs-platform`.
2. Run `composer install`.
3. Copy `.env.example` to `.env`.
4. Create a dedicated empty database and configure DB_* values.
5. Set a strong APP_KEY using `php artisan key:generate`.
6. Set PLATFORM_ADMIN_EMAIL and PLATFORM_ADMIN_PASSWORD in .env before seeding. Use a unique password and do not commit .env.
7. Run `php artisan migrate --seed`.
8. Run `php artisan serve` for local development.

## Production
- Point the domain document root to the Laravel `public/` directory where possible.
- Set APP_ENV=production and APP_DEBUG=false.
- Use HTTPS, a dedicated database user, least-privilege permissions and encrypted backups.
- Configure a persistent queue worker: `php artisan queue:work --tries=3`.
- Configure scheduler cron: `* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1`.
- Run `php artisan config:cache && php artisan route:cache && php artisan view:cache` after deployment.
- Do not run migrations on a live database until a verified backup and staging test exist.

## Important migration note
The old native-PHP SQL schema and the new Laravel migrations are different schema generations. Use a fresh, dedicated database for the Laravel installation. Do not run the old SQL schema or old SQL migration scripts against the new Laravel database. A data migration from the legacy domain platform must be designed and tested separately.

## Current status
This is a Laravel application foundation and initial customer/order workflow scaffold. It has not yet been installed with Composer, executed against MySQL, PHP-linted, or tested in a browser. Payment gateway verification, automated hosting/domain provisioning, recurring billing, registrar adapters, admin CRUD, addon manager and production installer remain future implementation work.
