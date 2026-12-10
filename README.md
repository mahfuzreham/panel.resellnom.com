# ResellNom Billing & Automation Platform

A standalone WHMCS alternative for selling and managing hosting, domains, VPS, dedicated servers, SSL and configurable digital services.

## Independence
- Own application and database.
- No WHMCS API, WHMCS database, WHMCS hooks or runtime dependency.
- Provider-neutral adapters for hosting panels, domain registrars, payment gateways and server providers.
- Admin-managed SMTP, integrations and installable addons.

## Planned capabilities
- Admin panel, staff roles and customer portal.
- Product catalog, configurable pricing, cart, orders and service management.
- Invoices, recurring billing, renewals, payment reconciliation, refunds and credit ledger.
- Hosting provisioning for cPanel/WHM, Plesk, DirectAdmin and custom panels.
- Multi-registrar domain search, registration, transfer, renewal, restore, DNS and nameserver management.
- VPS and dedicated server lifecycle integrations.
- Configurable payment gateways, SMTP accounts, REST API and signed webhooks.
- Addon manager with versioned packages, permissions, settings and migrations.
- Support tickets, knowledgebase, audit logs, security events and system health.

## Technology baseline
- Laravel 12 / PHP 8.3+
- MySQL 8+ or compatible MariaDB
- Bootstrap 5 and JavaScript
- Laravel queues and scheduler
- Versioned REST API and signed webhooks

## Architecture
See [Standalone Platform Architecture](docs/PLATFORM_ARCHITECTURE.md) for the data model, adapter contracts, billing invariants, security requirements, delivery phases and acceptance criteria.

## Development status
The `standalone-whmcs-platform` branch establishes the standalone product direction and architecture baseline. This is not yet a completed or production-ready billing application; implementation and integration testing are the next steps.

## Deployment
A production deployment guide will be added after the Laravel application foundation, installer, queue worker and scheduler are implemented.
