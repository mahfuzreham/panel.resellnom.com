# ResellNom Billing Platform — cPanel Deployment

Target hostname: `billing.resellnom.com`

## Requirements

- PHP 8.2 or newer (PHP 8.3 recommended), Composer 2
- MySQL 8 / compatible MariaDB
- PHP extensions: BCMath, Ctype, cURL, DOM, Fileinfo, Filter, Hash, Mbstring, OpenSSL, PDO, pdo_mysql, Session, Tokenizer, XML
- HTTPS certificate for billing.resellnom.com
- Outbound HTTPS access to Stripe and configured hosting APIs

## Recommended directory layout

Keep application source outside the public web root:

```text
/home/CPANEL_USER/
  resellnom-billing/       # Laravel project, .env, vendor, storage
  public_html/             # public web root for billing.resellnom.com
```

In cPanel → Domains, set the document root for `billing.resellnom.com` to:

```text
/home/CPANEL_USER/resellnom-billing/public
```

If cPanel allows a custom document root, this is the preferred layout. Do not put the Laravel project root, `.env`, `vendor`, or `storage` inside a publicly served directory.

## Install

1. Create a dedicated MySQL database and database user in cPanel → MySQL Databases. Grant the user all privileges on this database.
2. Upload the repository source or clone the repository into `/home/CPANEL_USER/resellnom-billing`.
3. Checkout branch `standalone-whmcs-platform`.
4. Select PHP 8.3 in cPanel → MultiPHP Manager. Enable the extensions listed above.
5. In Terminal, run:

   ```bash
   cd ~/resellnom-billing
   composer install --no-dev --prefer-dist --optimize-autoloader
   ```

6. Ensure `storage` and `bootstrap/cache` are writable by the cPanel account.
7. Open `https://billing.resellnom.com/install`. Complete the installer using the new database and create the first admin. The installer generates the production APP_KEY and runs migrations.
8. Verify `APP_URL=https://billing.resellnom.com`, `APP_ENV=production`, and `APP_DEBUG=false` in the generated `.env`.
9. Keep `storage/app/installed.lock`. Never remove it on a live system.

If you cannot point the domain document root to the Laravel `public` folder, ask the hosting provider to enable a custom document root. Avoid copying the project root into `public_html` or exposing `.env`.

## Stripe configuration

1. In Stripe Dashboard, use test mode first and obtain an API secret key beginning `sk_test_`.
2. In Developers → Webhooks, add endpoint:

   ```text
   https://billing.resellnom.com/payments/stripe/webhook
   ```

3. Subscribe to these events:
   - `checkout.session.completed`
   - `checkout.session.async_payment_succeeded`
   - `checkout.session.async_payment_failed`
   - `checkout.session.expired`
4. Reveal the endpoint signing secret beginning `whsec_`.
5. Sign in to ResellNom Admin → Payment methods. Add **Stripe Checkout**, paste the secret key and webhook signing secret, select the currencies enabled on your Stripe account, and initially save it as Disabled.
6. Enable the payment method after verifying the webhook endpoint in Stripe test mode.
7. Place a low-value test invoice and complete a test-card payment. Confirm that the webhook marks the transaction complete and invoice paid. Do not mark an invoice paid from the browser success redirect.
8. Switch to live mode only after test mode passes. Replace both credentials with live-mode values and configure the live-mode webhook endpoint/secret separately.

The application encrypts Stripe credentials using Laravel's encrypted Eloquent cast. Keep `APP_KEY` private and backed up. If it is lost or changed, stored gateway secrets cannot be decrypted. Never commit `.env`, API keys, or webhook secrets.

Stripe Checkout accepts only currencies and payment methods enabled for the connected Stripe account and region. Confirm supported settlement/presentment currencies with Stripe. Do not assume BDT is accepted by every Stripe account. Stripe is not available for direct merchant onboarding in every country; use the country where your Stripe account is legally registered.

## cPanel cron jobs

### Laravel scheduler

Add one cron job running every minute:

```cron
* * * * * cd /home/CPANEL_USER/resellnom-billing && /usr/local/bin/php artisan schedule:run >> /dev/null 2>&1
```

Replace the PHP path with the CLI path shown by your cPanel host.

### Database queue worker on shared cPanel

If Supervisor/systemd is unavailable, add a cron job every minute:

```cron
* * * * * cd /home/CPANEL_USER/resellnom-billing && /usr/local/bin/php artisan queue:work database --stop-when-empty --tries=3 --timeout=90 >> /dev/null 2>&1
```

Use a real persistent worker under Supervisor/systemd on VPS hosting. Do not run multiple long-lived workers on shared hosting without provider approval.

## Post-deployment commands

Run from the Laravel project root:

```bash
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan about
```

Keep queue and scheduler configured. Monitor `storage/logs/laravel.log`, failed jobs, Stripe webhook delivery attempts, and invoice reconciliation.

## Rollback and safety

- Take a database and private-storage backup before updating.
- Test migrations and payment callbacks in staging first.
- Do not expose Laravel source, .env, backups, logs, or payment proof uploads.
- Do not disable TLS certificate verification.
- Verify Stripe webhook signatures and compare session ID, transaction, amount, and currency before updating invoices.
- The Stripe Checkout integration currently handles one-time invoice payments. Subscription billing, automated recurring invoice creation, refunds, disputes, and Stripe Connect are not part of this release.
