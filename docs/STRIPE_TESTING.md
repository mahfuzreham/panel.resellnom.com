# Stripe Checkout staging checklist

Webhook endpoint:

    https://panel.resellnom.com/payments/stripe/webhook

Subscribe to:
- checkout.session.completed
- checkout.session.async_payment_succeeded
- checkout.session.async_payment_failed
- checkout.session.expired

The API key and webhook signing secret must belong to the same Stripe mode. The webhook validates the signature and compares event livemode with the configured API key mode.

## Test sequence

1. Add a disabled Stripe Checkout method with a test secret key and test webhook signing secret.
2. Add only currencies enabled for the connected Stripe account. This app stores amounts to two decimal places and rejects zero-decimal and three-decimal Stripe currencies.
3. Enable the method and create a low-value unpaid invoice.
4. Start Checkout and complete payment in Stripe test mode.
5. Confirm the transaction becomes completed and invoice paid balance increases exactly once.
6. Replay the same webhook event. Confirm no second balance increment occurs.
7. Start checkout, leave the Stripe page open, and retry from the invoice page. Confirm the existing open session is reused.
8. Allow a Checkout session to expire. Retry and confirm a new transaction/session can be created.
9. Send a webhook with an invalid signature. Confirm HTTP 400 and no invoice changes.
10. Test incorrect amount/currency in an isolated fixture. Confirm no invoice balance change.
11. Confirm browser success/cancel returns never change invoice payment state.
12. Confirm a paid hosting invoice queues provisioning and repeated webhook deliveries do not create duplicate services or accounts.

## Stripe CLI

On a trusted development machine with the official Stripe CLI installed:

    stripe listen --forward-to https://panel.resellnom.com/payments/stripe/webhook

Use the signing secret printed by the CLI only for the matching staging payment method. Never commit or share production secrets.

## Release gate

- [ ] PHP syntax checks pass.
- [ ] Composer dependencies are locked and install with --no-dev.
- [ ] Laravel migrations pass on a clean staging database.
- [ ] Route, config, and view caches build successfully.
- [ ] Test-mode payment, invalid signature, duplicate delivery, and expiry tests pass.
- [ ] Database and private storage backups are verified.
- [ ] HTTPS and public document-root isolation are verified.
- [ ] Live credentials are enabled only after test approval.
- [ ] Webhook and failed-job monitoring are enabled.

This integration supports one-time hosted Checkout payments only. Subscriptions, automatic renewals, refunds, disputes, and Stripe Connect are not included.
