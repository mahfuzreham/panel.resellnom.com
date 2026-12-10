# Laravel 12 Setup

The `standalone-whmcs-platform` branch contains the Laravel application and customer billing foundation.

## Requirements
- PHP 8.2+
- Composer 2
- MySQL 8+ or MariaDB 10.6+
- Laravel-required PHP extensions: Ctype, cURL, DOM, Fileinfo, Filter, Hash, Mbstring, OpenSSL, PCRE, PDO, Session, Tokenizer, XML; enable pdo_mysql.
- Prefer a web document root pointing to the repository's `public/` directory.

## Installation
1. Clone and checkout `standalone-whmcs-platform`.
2. Run `composer install`.
3. Copy `.env.example` to `.env`.
4. Create a dedicated empty database and configure DB_* values.
5. Set a strong APP_KEY using `php artisan key:generate`.
6. Set PLATFORM_ADMIN_EMAIL and PLATFORM_ADMIN_PASSWORD in .env before seeding. Never commit .env.
7. Run `php artisan migrate --seed`.
8. Run `php artisan serve` for local development.

## Manual billing workflow
1. Sign in as the seeded admin and open **Payment methods** from the dashboard.
2. Add a manual method such as bKash or Nagad, with customer-facing payment instructions and supported currency.
3. Customer places an order, opens the generated invoice and selects **Pay now**.
4. Customer submits the transaction reference, amount and optional proof file.
5. Admin opens **Review payments** and approves or rejects the submission.
6. Approval updates the invoice paid balance and sets it to partially paid or paid.

Uploaded proof files are stored on Laravel's private local disk, not in the public web directory. Do not expose the storage directory through a public symlink.

## Payment gateway adapter foundation

A provider-neutral contract is now available at `App\\Contracts\\Payments\\PaymentGateway`, with normalized checkout and verified-payment data objects. `App\\Payments\\GatewayManager` resolves only trusted adapter classes registered in `config/payment_gateways.php`.

- Register an adapter class under `payment_gateways.drivers`; do not accept class names from user input or database values.
- Implement `createCheckout()` and `verifyCallback()`. The latter must validate the provider's signature/authenticity and confirm payment status server-to-server before returning success.
- Store provider secrets in the `PaymentMethod.credentials` attribute; it is encrypted by Laravel's Eloquent cast. Keep `APP_KEY` stable and backed up, because losing it makes encrypted credentials unreadable.
- Use transaction IDs as provider idempotency keys where supported. Reconcile callback amount and currency against the locked invoice before marking a transaction complete.
- No live provider adapter is registered yet. The current customer-facing workflow remains manual verification. Do not enter production API keys until a provider adapter has been implemented and sandbox-tested.

## Production
- Point the domain document root to Laravel's `public/` directory.
- Set APP_ENV=production and APP_DEBUG=false; use HTTPS and a dedicated least-privilege database user.
- Back up database and private storage securely.
- Configure a persistent queue worker: `php artisan queue:work --tries=3`.
- Configure scheduler cron: `* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1`.
- Run `php artisan config:cache && php artisan route:cache && php artisan view:cache` after deployment.
- Do not migrate a live database without a verified backup and staging test.

## Important migration note
The old native-PHP SQL schema and Laravel migrations are different schema generations. Use a fresh, dedicated database for Laravel. Do not run old SQL schema or migration scripts against it. Design and test any legacy data migration separately.

## Current validation status
No Composer install, migration execution, PHP lint, automated test, browser test or deployment was performed by the assistant. Run these in a staging environment before production. The provider-neutral adapter contract and registry are implemented, but no live gateway adapter, checkout flow or cryptographic callback handler is registered yet.
