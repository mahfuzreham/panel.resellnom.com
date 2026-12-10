# RN 1.0.1

Release channel: development / staged rollout  
Branch: `release-1`

## Included in this build
- RN 1.0.1 version identity in the administration shell.
- Admin/staff client directory with search by name, email, phone and company.
- Client status filter (active, pending, suspended).
- Client profile with account details, recent orders, invoices and services.
- Client account status update with server-side role checks.
- Client navigation in the WHMCS-inspired administration sidebar.
- Classic WHMCS/Bolt-inspired administration skin: blue topbar, charcoal navigation, compact colored KPI tiles and right-side shortcuts/system information.
- Dashboard widgets for live BDT payment totals, pending payments/orders, overdue invoices, provisioning attention and client totals.
- Responsive dashboard layout for tablet and mobile. Unsupported scheduler and staff-presence data are labelled as not configured rather than shown as fabricated values.

## Existing platform foundation
- Authentication and client registration.
- Product catalog, order/invoice creation and customer dashboard.
- Manual payment review and ShurjoPay sandbox integration foundation.
- cPanel/WHM server registry and shared/reseller hosting provisioning foundation.

## Not included / still in development
RN 1.0.1 is not a complete WHMCS replacement. Recurring billing, automated invoice generation/reminders, support tickets, registrar integrations/domain lifecycle, Plesk/DirectAdmin/VPS/dedicated provisioning, addon manager, SMTP settings UI, full staff permission matrix, reports, API/webhooks and import tools remain future milestones.

## Deployment
Pull the `release-1` branch, then run:
```bash
php artisan optimize:clear
php artisan route:list
```
Review the migration state before running any migration. No new database migration is required for the client directory in this release; it uses existing user, order, invoice and service tables.

## Verification status
Repository changes are committed. PHP lint, Laravel route boot, browser testing and live hosting/payment tests have not been executed in the remote hosting environment. Do not treat this build as production-certified until those checks pass.


## Additional admin operations modules
- Orders: searchable, status-filtered order register with client and item summary.
- Invoices: searchable invoice register with due date, status and total.
- Transactions: searchable payment ledger with gateway/method, invoice and status context.
- Services: searchable customer service register with product, domain/server, lifecycle status and next due date.
- Reports: date-range summary for order, invoice and new-client counts; completed payment totals are grouped by currency to avoid mixing currencies.
- These modules use the existing platform tables; no new migration is introduced by this change.
- Domain registration, ticketing, tax reports, addon installation and platform/SMTP settings remain planned and are not active functionality yet.
- Verification remains pending on the target hosting server: run PHP lint, `php artisan route:list`, then browser checks after deployment.

## WHM server setup improvements
- Server setup accepts a main IP address and primary/secondary nameserver hostnames.
- Saving a WHM server immediately attempts the WHM version API test and records the result.
- Test Connection remains available for later manual checks.
- HTTP 401/403, TLS validation and network timeout failures receive actionable diagnostic guidance.
- Added migration `2026_12_11_000001_add_server_nameservers.php`; apply it after taking a database backup.
- Nameserver values are stored as server configuration only; this release does not change DNS zones, registrar glue records or the server's actual authoritative DNS configuration.
- Live WHM connection still needs verification from the deployed billing host using the configured WHM API token.

## Multi-currency billing foundation
- USD is the platform base currency (rate 1.0); admin can enable currencies and configure exchange rates.
- New customer registration asks for country: Bangladesh defaults to BDT; other countries default to USD.
- Product price and setup fee are converted into the customer's selected currency when creating an order; order and invoice store a fixed currency/amount snapshot.
- Payment methods are already filtered by invoice currency through their configured supported-currency list.
- Admin currency settings: `/admin/currencies`.
- Add migration `2026_12_11_000002_add_multi_currency_support.php` before using country-based defaults.
- Configure the BDT exchange rate manually before ordering in BDT; no guessed or hard-coded live FX rate is applied. Existing customer currencies and historical invoices are not silently rewritten.
