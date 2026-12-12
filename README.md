# ResellNom Standalone Hosting & Billing Platform

A Laravel application intended as an independent WHMCS alternative for selling and managing shared/reseller hosting, domains, VPS, dedicated servers, SSL and configurable digital services.

## Independence
- Own application and database; no WHMCS API, database, hooks or runtime dependency.
- Laravel authentication, Eloquent models, Blade UI, migrations and queues.
- Provider-neutral payment adapter contract with Stripe Checkout and ShurjoPay integration.
- Stripe Checkout uses hosted payment pages; signed webhooks are the sole source of truth for successful payment reconciliation.
- Admin-managed SMTP, integrations and future installable addons.

## Technology
- Laravel 12 / PHP 8.2+
- MySQL 8+ or compatible MariaDB
- Responsive Blade UI
- Laravel queues, scheduler and REST API foundation
- BCMath for precise monetary calculations
- Stripe PHP SDK

## Implemented foundation
- Laravel 12 Composer project, Artisan entrypoint, bootstrap, routes and core configuration.
- Core schema for users, products, orders, invoices, transactions, payment methods, servers, services, queues, cache and sessions.
- WHMCS-style first-run web installer at `/install`: app URL/timezone, MySQL connection, administrator creation, automatic Laravel migrations/seeding, production defaults and a persistent install lock.
- Customer registration, login and logout.
- Customer product catalog and order-to-invoice creation.
- Admin product catalog create/list screens.
- Customer dashboard and invoice payment entry point.
- Manual payment method management for admin/staff billing operations (admin-only writes).
- Customer manual payment submission with transaction reference and optional private proof upload.
- Admin-only payment approval/rejection with invoice paid-balance reconciliation.
- Encrypted model casts for service credentials and payment-method credentials.
- cPanel/WHM server registry with encrypted API tokens and connection testing.
- Paid-invoice automatic cPanel provisioning for Shared/Reseller Hosting products: server/package mapping, customer domain capture, queued account creation, retry/backoff, duplicate-domain checks, encrypted service credentials and owner-only cPanel login details on the dashboard.
- ShurjoPay sandbox/live adapter, checkout and server-side verification flow.
- Stripe Checkout adapter for one-time invoice payments, encrypted secret and webhook signing secret storage, signature-verified webhook processing, amount/currency/session matching, event idempotency, invoice reconciliation and automatic paid-invoice provisioning dispatch.
- cPanel deployment guide for `panel.resellnom.com`.

## Stripe setup

See [Stripe staging and release checklist](docs/STRIPE_TESTING.md).

1. Run Composer install so `stripe/stripe-php` is installed.
2. In Stripe Dashboard, create a webhook endpoint at `https://billing.resellnom.com/payments/stripe/webhook`.
3. Subscribe to `checkout.session.completed`, `checkout.session.async_payment_succeeded`, `checkout.session.async_payment_failed`, and `checkout.session.expired`.
4. Add Stripe Checkout in Admin → Payment methods using your secret key and endpoint signing secret. Credentials are encrypted at rest.
5. Test in Stripe test mode before enabling live mode. The browser return URL never marks an invoice paid; only a verified webhook can do that.

Stripe currencies depend on the country and capabilities of your Stripe account. Confirm supported currencies in Stripe Dashboard before enabling a currency. The current adapter handles one-time invoice payments; subscriptions and automatic recurring billing remain future work.

## Setup and deployment

See [cPanel Deployment](docs/CPANEL_DEPLOYMENT.md) and [Laravel Setup](docs/LARAVEL_SETUP.md).

Use a fresh, dedicated MySQL/MariaDB database for this Laravel schema. Do not run the legacy native-PHP SQL schema or migration files against it.

## Development status

Stripe Checkout source, signed webhook reconciliation, session retry handling, currency validation, cPanel deployment instructions, and a Stripe staging checklist are committed. GitHub Actions successfully resolved Composer dependencies, ran 5 PHPUnit tests (6 assertions), and linted the PHP source. The workflow generated and committed composer.lock. No Stripe test payment, clean-database migration test, browser test, or live cPanel deployment has been performed yet; complete the staging checklist before collecting production payments. Recurring billing, registrar adapters, addon manager, support desk, granular roles/permissions, SMTP settings UI, refunds, and further production hardening remain outstanding.
