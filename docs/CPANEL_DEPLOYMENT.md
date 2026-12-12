# ResellNom cPanel Deployment

Target hostname: panel.resellnom.com

## Server requirements

- PHP 8.2+ (PHP 8.3 recommended), Composer 2
- MySQL 8 or compatible MariaDB
- PHP extensions: BCMath, Ctype, cURL, DOM, Fileinfo, Filter, Hash, Mbstring, OpenSSL, PDO, pdo_mysql, Session, Tokenizer, XML
- Valid HTTPS certificate for panel.resellnom.com
- Outbound HTTPS to Stripe and configured hosting APIs

## Directory layout

Keep the Laravel application outside the public web root:

    /home/CPANEL_USER/
      resellnom-billing/       # complete Laravel project, .env, vendor, storage
      public_html/             # unrelated/default web root

In cPanel → Domains, set panel.resellnom.com document root to:

    /home/CPANEL_USER/resellnom-billing/public

If the host does not allow a custom document root, ask the provider to configure it. Never expose the Laravel project root, .env, vendor, storage, logs, or backups under a public directory.

## Install

1. Create a dedicated MySQL database and database user in cPanel → MySQL Databases. Grant all privileges on this database.
2. Clone/upload this repository into /home/CPANEL_USER/resellnom-billing.
3. Checkout branch standalone-whmcs-platform.
4. Select PHP 8.3 in MultiPHP Manager and enable the required extensions.
5. Generate and commit composer.lock from a PHP 8.3 development environment before production deployment:

       composer update --no-interaction --prefer-dist
       git add composer.lock
       git commit -m "Lock production dependencies"

6. In cPanel Terminal, install production dependencies:

       cd ~/resellnom-billing
       composer install --no-dev --prefer-dist --optimize-autoloader

7. Ensure storage and bootstrap/cache are writable by the cPanel account.
8. Open https://panel.resellnom.com/install. Complete the installer with the new database and create the first admin. The installer generates APP_KEY and runs migrations.
9. Verify APP_URL=https://panel.resellnom.com, APP_ENV=production, APP_DEBUG=false in the generated .env.
10. Keep storage/app/installed.lock. Never remove it on a live system.

The installer needs the Laravel project root writable to create .env. Keep that directory outside the public web root.

## Stripe setup

1. Start with Stripe test mode and an API secret beginning sk_test_.
2. In Stripe Dashboard → Developers → Webhooks, add:

       https://panel.resellnom.com/payments/stripe/webhook

3. Subscribe to checkout.session.completed, checkout.session.async_payment_succeeded, checkout.session.async_payment_failed, and checkout.session.expired.
4. Copy the endpoint signing secret beginning whsec_.
5. In ResellNom Admin → Payment methods, add Stripe Checkout. Enter the secret key and webhook signing secret, set the enabled currency list, and save Disabled initially.
6. Verify the test webhook and then enable the payment method.
7. Complete a low-value test invoice and confirm transaction completion and exactly one invoice balance update.
8. Enable live credentials only after test approval. Use a live API key and live webhook signing secret from the same Stripe mode.

The payment method must list the exact invoice currency. The application stores amounts to two decimal places and rejects zero-decimal and three-decimal Stripe currencies. Confirm that Stripe supports the selected presentment currency for the country and capabilities of your account. Do not assume BDT is available for every Stripe account.

Stripe credentials are encrypted using Laravel's encrypted Eloquent cast. Back up APP_KEY securely. If it is lost or changed, stored gateway secrets cannot be decrypted. Never commit .env or gateway secrets.

## cPanel cron jobs

Scheduler, every minute (adjust the PHP CLI path for your host):

    * * * * * cd /home/CPANEL_USER/resellnom-billing && /usr/local/bin/php artisan schedule:run >> /dev/null 2>&1

Database queue worker on shared cPanel, every minute:

    * * * * * cd /home/CPANEL_USER/resellnom-billing && /usr/local/bin/php artisan queue:work database --stop-when-empty --tries=3 --timeout=90 >> /dev/null 2>&1

On a VPS, prefer a persistent queue worker managed by Supervisor or systemd.

## Post-deployment

Run from the Laravel project root:

    php artisan migrate --force
    php artisan optimize:clear
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    php artisan about

Monitor storage/logs/laravel.log, failed jobs, Stripe webhook delivery attempts, and invoice reconciliation.

## Release safety

- Back up database and private storage before updates.
- Test migrations and payment callbacks in staging first.
- Verify HTTPS and public document-root isolation.
- Keep APP_DEBUG=false and the installer lock in production.
- This release supports one-time hosted Checkout payments only. Subscriptions, recurring invoice creation, refunds, disputes, and Stripe Connect are not included.
