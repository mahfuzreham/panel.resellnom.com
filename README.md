# ResellNom Standalone Hosting & Billing Platform

A Laravel 12 application intended as an independent WHMCS alternative for selling and managing shared/reseller hosting, domains, VPS, dedicated servers, SSL and configurable digital services.

## Independence
- Own application and database; no WHMCS API, database, hooks or runtime dependency.
- Laravel authentication, Eloquent models, Blade UI, migrations and queues.
- Provider-neutral adapters for hosting panels, registrars, payment gateways and server providers.
- Admin-managed SMTP, integrations and future installable addons.

## Technology
- Laravel 12 / PHP 8.2+
- MySQL 8+ or compatible MariaDB
- Responsive Blade UI
- Laravel queues, scheduler and REST API foundation
- BCMath for precise monetary calculations

## Implemented foundation
- Laravel 12 Composer project and Artisan entrypoint.
- Laravel bootstrap, routes, environment template and core configuration.
- Laravel database migration for users, products, orders, invoices, payments, servers, services, queue/cache/session tables.
- Customer registration, login and logout.
- Customer-facing product catalog and order-to-invoice creation.
- Admin product catalog create/list screens.
- Dashboard overview for customers and admin/staff.
- Encrypted service credential model casting.
- Laravel deployment/setup guide.

## Setup
See [Laravel Setup](docs/LARAVEL_SETUP.md). Use a fresh dedicated database for this Laravel schema. Do not run the legacy native-PHP SQL schema or migration files against it.

## Development status
This is an initial Laravel application scaffold. Composer install, migrations, PHP linting, browser testing and deployment have **not** been run in this environment. It is not production-ready yet. Payment gateway integrations and verification, manual payment review, recurring billing, automatic hosting/domain/VPS provisioning, registrar modules, addon manager, support desk, admin roles/permissions and production installer still require implementation and testing.
