# ResellNom Billing & Automation Platform
## Standalone WHMCS Alternative — Architecture Baseline

This project is an independent hosting, domain, server and billing automation platform. It must not require WHMCS, call the WHMCS API, read a WHMCS database, or depend on WHMCS hooks.

## Product goals
- Sell and manage shared/reseller hosting, VPS, dedicated servers, domains, SSL and configurable digital services.
- Provide a customer portal, staff/admin control panel, recurring billing and automated provisioning.
- Support multiple providers through installable adapters rather than hard-coded vendor logic.
- Keep all customer, order, service, invoice, payment and configuration data in this platform's own database.

## Recommended baseline
- Backend: Laravel 12, PHP 8.3+
- Database: MySQL 8+ / compatible MariaDB
- UI: Bootstrap 5, responsive admin and client layouts
- Background work: Laravel queues and scheduler
- Interfaces: versioned REST API, signed webhooks
- Deployment: cPanel-compatible shared hosting where possible; VPS recommended for queues and provisioning workers.

## Architecture boundaries
1. Core: identity, authorization, customers, catalog, orders, services, billing, invoices, transactions, notifications, audit trail.
2. Billing: pricing, billing cycles, prorations, due dates, tax, coupons, credits, refunds, dunning and renewal automation.
3. Provisioning: provider-neutral service lifecycle with create/suspend/unsuspend/terminate/change-package actions.
4. Integrations: payment gateways, domain registrars, hosting control panels, virtualization/VPS providers, SMTP/SMS.
5. Extensions: versioned addon packages with manifests, permissions, settings, migrations and lifecycle hooks.
6. Operations: queue monitoring, cron health, backups, logs, security events and diagnostics.

## Core data model
Use platform-owned tables with foreign keys and indexes. Initial entities:
- users, roles, permissions, role_user, user_profiles, client_contacts
- products, product_groups, product_prices, configurable_options, product_addons
- orders, order_items, services, service_credentials (encrypted), service_events
- servers, server_groups, server_modules, server_module_settings (encrypted)
- domains, domain_contacts, domain_nameservers, domain_dns_records, domain_events
- registrars, registrar_modules, registrar_module_settings (encrypted)
- invoices, invoice_items, invoice_events, transactions, refunds, credit_balances
- payment_gateways, payment_gateway_settings (encrypted), payment_webhook_events
- tickets, ticket_replies, departments, knowledgebase_articles
- email_templates, smtp_accounts, notification_logs
- addons, addon_versions, addon_settings, addon_permissions
- api_tokens, webhooks, webhook_deliveries, audit_logs, security_events
- jobs, failed_jobs, migrations, password_reset_tokens, sessions

Never store raw card data, plaintext provider passwords, API secrets or SMTP credentials. Encrypt secrets at rest and mask them in the UI.

## Adapter contracts
Every integration implements a stable interface and reports capabilities:
- Hosting panel: testConnection, createAccount, suspendAccount, unsuspendAccount, terminateAccount, changePackage, usage.
- Registrar: testConnection, checkAvailability, registerDomain, transferDomain, renewDomain, restoreDomain, getInfo, updateNameservers, manageDns, eppCode.
- Payment gateway: createPayment, verifyCallback, queryPayment, refund (only where supported), parseWebhook.
- Server provider: testConnection, listInstances, createInstance, reboot, shutdown, powerOn, rebuild, terminate, getUsage.
- Mail transport: verifyConfiguration, send, deliveryResult (if supported).

Each adapter must validate inputs, normalize provider errors, use idempotency keys for create/payment operations, and write auditable events. Provider-specific credentials belong to encrypted settings, never source code.

## Billing invariants
- An order is not a paid order until a verified payment event is recorded.
- Gateway callbacks must be signature-verified and idempotent.
- Never provision twice for the same paid order item.
- Renewal invoices must be generated once per service and billing period.
- Suspension and termination follow configurable grace periods and explicit service states.
- Refunds and chargebacks must reconcile invoice, transaction and service state.
- All money values use decimal database columns and an explicit currency code; never floating point.

## Security and reliability
- RBAC with least-privilege permissions and staff audit logs.
- CSRF protection, validation, output escaping, rate limiting and secure session settings.
- 2FA support for admins and optional customers.
- Encrypt integration credentials and service secrets.
- Signed, replay-protected webhooks; idempotent queue jobs.
- Database backups, restore testing, queue retries and failed-job visibility.
- Never expose credentials in logs, API responses, exports or exception pages.

## Admin and customer areas
Admin: dashboard, customers, products, orders, services, invoices, transactions, gateways, registrars, servers, modules/addons, staff/RBAC, tickets, email/SMTP, API/webhooks, logs, system health and settings.

Customer: profile, security, order flow, invoices, payment history, active services, service actions, domain management, tickets, notifications and API access where enabled.

## Delivery plan
1. Inspect current repository and preserve its domain-platform work; create this standalone branch as the integration baseline.
2. Implement Laravel application foundation, own schema, installer/environment validation, authentication, RBAC and admin/client shells.
3. Implement catalog, order lifecycle, invoice engine, transaction ledger and manual payment method.
4. Add payment gateway SDK/adapter framework, webhook verification and SMTP configuration.
5. Add hosting panel adapters and provisioning queue.
6. Add registrar adapter framework and domain lifecycle.
7. Add VPS/dedicated provider adapters, addon manager, REST API and webhooks.
8. Add automated tests, security review, backup/restore, cron/queue health and staging/live acceptance tests.

## Acceptance criteria
- A clean installation creates and uses only this platform's database.
- No runtime dependency on WHMCS APIs, tables, hooks or credentials.
- Admin can create a product, customer can order it, payment can be verified, invoice is reconciled and a service is provisioned once.
- Integrations can be configured from admin UI without editing core code.
- Failed provider actions are visible, retryable and auditable.
- A fresh deployment guide documents PHP extensions, database, queue worker, scheduler, storage permissions, backups and rollback.
