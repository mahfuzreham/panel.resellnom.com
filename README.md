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
- PHP 8.2+ (current repository foundation is native PHP with PDO; a framework migration is a separate architectural decision)
- MySQL 8+ or compatible MariaDB
- Bootstrap 5 and JavaScript
- Queue worker and scheduler integration (to be implemented)
- Versioned REST API and signed webhooks

## Architecture
See [Standalone Platform Architecture](docs/PLATFORM_ARCHITECTURE.md) for the data model, adapter contracts, billing invariants, security requirements, delivery phases and acceptance criteria.

## Development status
The `standalone-whmcs-platform` branch now includes the billing schema migration, customer self-registration, an admin product-catalog screen, and provider-neutral payment/hosting adapter contracts. This is an early development milestone, not a completed or production-ready billing application. The current repository is a native PHP/PDO application; no Laravel conversion has been performed.

## Deployment
Apply `database/migrations/004_standalone_billing_core.sql` to the platform database after the existing `database/schema.sql`. Back up the database first. The migration has not yet been executed against your live database; test on staging before production.
