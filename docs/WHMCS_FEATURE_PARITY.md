# WHMCS Feature Parity Plan

This document is the implementation checklist for the ResellNom standalone billing platform. It is based on the current repository audit and WHMCS's public product overview and WHMCS 9.1 getting-started documentation.

## Current repository baseline (release-1)

Implemented or partially implemented:
- Customer registration, login, logout and basic client dashboard.
- Product catalog and basic product creation.
- Orders and invoice generation from product checkout.
- Manual payment submissions and admin approval/rejection.
- ShurjoPay checkout/return/IPN verification foundation (sandbox only).
- Server registry and cPanel/WHM provisioning for shared/reseller hosting.
- Basic services table and customer-only cPanel credentials display.
- WHMCS-inspired admin shell and summary dashboard.

Not yet a complete WHMCS-equivalent:
- No complete client profile/contacts/notes/activity management.
- No recurring billing, scheduled invoice generation, reminders, dunning or automatic suspension/unsuspension/termination lifecycle.
- No domain portfolio, TLD pricing, availability lookup, registrar adapters, registration/transfer/renewal/sync/WHOIS management.
- No full product groups, configurable options, product addons, bundles, promotions/coupons, upgrade/downgrade or proration.
- No support departments, tickets, replies, attachments, email piping, knowledgebase, downloads or service status page.
- No complete admin/staff roles, permission matrix, audit trail or admin activity log.
- No customer credit balance, refunds, transaction ledger, tax/VAT configuration or multi-currency exchange-rate management.
- No general settings UI, SMTP/email templates, notification rules, cron/automation settings or system health/log viewer.
- No addon/module manager, registrar module manager, provisioning module SDK, public API keys/webhooks or import/migration wizard.
- No full reporting suite, affiliate/referral system or fraud/risk controls.

## Target feature inventory

### 1. Clients
- Client list, search, filters, profile, editable billing/contact details.
- Multiple contacts and contact permissions.
- Client groups, custom fields, internal notes, activity timeline.
- Client login-as with explicit audit logging and strict admin permission.
- Account status, verification and fraud flags.

### 2. Orders and catalog
- Product groups and product types: shared hosting, reseller hosting, VPS, dedicated server, domains, SSL and generic services.
- Product pricing by billing cycle, setup fees, stock limits and hidden/retired products.
- Configurable options, product addons, bundles, promotions/coupons.
- Order review, fraud screening, cancellation, upgrade/downgrade and configurable order acceptance.

### 3. Billing and payments
- One-time and recurring invoices, prorata, tax rules, late fees and credit balance.
- Invoice PDF, payment allocation, partial payments, refunds and transaction ledger.
- Multiple gateway adapters with webhook/IPN verification and idempotency.
- Automated invoice generation, due reminders, overdue notices and payment retries.
- bKash, Nagad, ShurjoPay and other gateways as separately testable adapters.

### 4. Service provisioning
- Driver/adapter architecture for cPanel/WHM, Plesk, DirectAdmin, Virtualizor/SolusVM and custom panels.
- Create, suspend, unsuspend, terminate, change package, password reset and usage sync.
- Provisioning queue, retries, idempotency, action history and manual retry controls.
- VPS/dedicated server lifecycle and provider API integrations.

### 5. Domains and SSL
- TLD catalogue and registration/renewal/transfer pricing.
- Domain availability lookup and suggestions.
- Registrar adapter SDK and per-registrar credentials.
- Register, transfer, renew, sync, nameserver/contact/DNS updates, EPP status and expiry reminders.
- SSL certificate products, issuance, renewal and lifecycle tracking.

### 6. Support
- Departments, priorities, statuses, assignment and staff ownership.
- Ticket creation, threaded replies, attachments, internal notes and canned responses.
- Email notifications and inbound email piping.
- Knowledgebase categories/articles, downloads and service status page.

### 7. Admin, staff and configuration
- Granular role/permission matrix, staff accounts and admin activity log.
- Company, localization, currency, tax, invoice, checkout and security settings.
- SMTP profiles, email templates, notification rules and outbound mail log.
- Server, gateway, registrar and module configuration.
- Addon/module manager with safe enable/disable, version/dependency checks and signed package policy.

### 8. Automation, reporting and integrations
- Scheduler/cron dashboard, task history, retries and alerting.
- Recurring billing, reminders, service lifecycle and domain renewal jobs.
- Sales, revenue, tax, collections, ageing, product, server and support reports.
- API tokens, scoped API permissions, webhooks and integration event log.
- Import wizard with dry-run, mapping, validation, rollback strategy and audit trail.
- Affiliate/referral tracking and fraud/risk review.

## Recommended implementation sequence

1. **Core administration and data integrity:** client management, staff permissions, audit logs, settings, SMTP and navigation.
2. **Complete commerce:** product groups/options/addons, order lifecycle, coupons, taxes, credit, refunds and transaction ledger.
3. **Recurring billing engine:** billing cycles, invoice scheduler, reminders, payment retries and service lifecycle automation.
4. **Support centre:** departments, tickets, replies, attachments, email notifications and knowledgebase.
5. **Domains and SSL:** TLD pricing, domain search, registrar adapter contract and domain lifecycle.
6. **Provisioning expansion:** formal module SDK, Plesk, DirectAdmin, VPS and dedicated server providers.
7. **Operations and extensibility:** reports, API/webhooks, addon manager, import wizard, affiliate and fraud tools.
8. **Production hardening:** automated tests, permissions review, payment security, queue/scheduler monitoring, backups and upgrade process.

## Non-negotiable implementation rules

- Keep the application independent: do not introduce WHMCS API, database, hooks or runtime dependencies.
- Use migrations and backwards-compatible schema changes; never edit production data manually.
- Enforce ownership and role permissions in policies/controllers, not only in the UI.
- Keep payment callbacks server-verified, idempotent and ledger-backed.
- Put provisioning and recurring tasks on queues/scheduler with retry limits and audit records.
- Encrypt credentials and secrets; never expose server/gateway credentials to clients.
- Do not mark an integration production-ready until sandbox tests and failure-path tests pass.
- Every feature needs migrations, authorization, validation, admin/client UI, tests and setup documentation.

## Reference sources

- WHMCS product capabilities: https://www.whmcs.com/
- WHMCS 9.1 getting started (servers, products, domains, gateways, support departments, system and automation settings): https://docs.whmcs.com/9-1/getting-started/get-started-with-whmcs/
- WHMCS setup tasks: https://docs.whmcs.com/9-1/getting-started/setup-tasks/
