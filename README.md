# ResellNom Standalone Hosting & Billing Platform

A Laravel 12 application intended as an independent WHMCS alternative for selling and managing shared/reseller hosting, domains, VPS, dedicated servers, SSL and configurable digital services.

## Independence
- Own application and database; no WHMCS API, database, hooks or runtime dependency.
- Laravel authentication, Eloquent models, Blade UI, migrations and queues.
- ShurjoPay REST adapter with sandbox/live endpoints, encrypted merchant settings, checkout redirect, return handler, IPN and server-side verification flow.
- Admin-managed SMTP, integrations and future installable addons.

## Technology
- Laravel 12 / PHP 8.2+
- MySQL 8+ or compatible MariaDB
- Responsive Blade UI
- Laravel queues, scheduler and REST API foundation
- BCMath for precise monetary calculations

## Implemented foundation
- Laravel 12 Composer project, Artisan entrypoint, bootstrap, routes and core configuration.
- Core schema for users, products, orders, invoices, transactions, payment methods, servers, services, queues, cache and sessions.
- WHMCS-style first-run web installer at `/install`: app URL/timezone, MySQL connection, administrator creation, automatic Laravel migrations/seeding, production defaults and a persistent install lock.
- Customer registration, login and logout.
- Customer product catalog and order-to-invoice creation.
- Admin product catalog create/list screens.
- WHMCS-inspired admin interface with a persistent dark sidebar, grouped navigation, responsive mobile drawer, top bar, theme toggle, dashboard KPI cards and quick links.
- Customer dashboard and invoice payment entry point.
- Manual payment method management for admin/staff billing operations (admin-only writes).
- Customer manual payment submission with transaction reference and optional private proof upload.
- Admin-only payment approval/rejection with invoice paid-balance reconciliation.
- Encrypted model casts for service credentials and payment-method credentials.
- cPanel/WHM server registry with encrypted API tokens and connection testing.
- Paid-invoice automatic cPanel provisioning for Shared/Reseller Hosting products: server/package mapping, customer domain capture, queued account creation, retry/backoff, duplicate-domain checks, encrypted service credentials and owner-only cPanel login details on the dashboard.
- ShurjoPay sandbox method is auto-seeded with the official public test credentials; checkout and server-side verification flow are implemented. Live credentials are not enabled.
- Laravel deployment/setup guide.

## Setup
Open `https://YOUR-DOMAIN/install` after uploading the application and pointing the domain document root to `public/`. Complete the wizard using a newly created empty MySQL/MariaDB database and create the first administrator. The installer writes `.env`, generates `APP_KEY`, runs migrations and seeders, then creates `storage/app/installed.lock` to lock itself.

See [Laravel Setup](docs/LARAVEL_SETUP.md). Use a fresh dedicated database for this Laravel schema. Do not run the legacy native-PHP SQL schema or migration files against it.

## Development status
This is still an early application scaffold, not a production-ready WHMCS replacement. Composer installation, migrations, PHP linting, automated tests, browser tests and deployment have **not** been run in this environment. ShurjoPay sandbox credentials and an active test method are seeded automatically; no sandbox payment has yet been executed from this environment. Live credentials are not enabled; bKash/Nagad/SSLCommerz integrations remain outstanding. Do not enable production collection until sandbox verification is complete. Recurring billing, registrar adapters, addon manager, support desk, granular roles/permissions, SMTP settings UI and production hardening remain outstanding.


## Release identity
- Current development release: **RN 1.0.1**.
- Release notes: [docs/RELEASE_NOTES_RN_1.0.1.md](docs/RELEASE_NOTES_RN_1.0.1.md).
- WHMCS feature roadmap: [docs/WHMCS_FEATURE_PARITY.md](docs/WHMCS_FEATURE_PARITY.md).
- RN 1.0.1 adds admin client search, client profile, order/invoice/service overview and account status management. This is a staged development release, not full WHMCS feature parity.

- RN 1.0.1 admin dashboard refreshed to a classic WHMCS/Bolt-inspired layout with live operational counters and explicit not-configured states for unfinished automation/presence features.

- Admin operations now include searchable Orders, Invoices, Transactions and Services registers plus date-range reports (RN 1.0.1).
