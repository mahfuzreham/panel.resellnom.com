<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsurePlatformInstalled;
use App\Models\Invoice;
use App\Models\PaymentMethod;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Stripe\Webhook;
use Tests\TestCase;

final class StripeWebhookTest extends TestCase
{
    use RefreshDatabase;

    private const WEBHOOK_SECRET = 'whsec_test_secret';

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(EnsurePlatformInstalled::class);
        config(['app.key' => 'base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=']);
        $this->app->forgetInstance('encrypter');
    }

    public function test_missing_signature_is_rejected(): void
    {
        $this->post('/payments/stripe/webhook')->assertBadRequest();
    }

    public function test_signed_payment_completes_invoice_once_when_event_is_replayed(): void
    {
        [$invoice, $transaction] = $this->stripePaymentFixture();
        $payload = $this->eventPayload($transaction, 'evt_checkout_paid_001', 5000);
        $signature = $this->stripeSignature($payload);

        $this->sendWebhook($payload, $signature)->assertOk();
        $this->sendWebhook($payload, $signature)->assertOk();

        $this->assertDatabaseHas('invoices', [
            'id' => $invoice->id,
            'status' => 'paid',
            'paid_total' => '50.00',
        ]);
        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'status' => 'completed',
        ]);
        $this->assertDatabaseCount('stripe_webhook_events', 1);
    }

    public function test_signed_payment_with_wrong_amount_does_not_credit_invoice(): void
    {
        [$invoice, $transaction] = $this->stripePaymentFixture();
        $payload = $this->eventPayload($transaction, 'evt_checkout_wrong_amount', 4999);
        $signature = Webhook::generateTestHeaderString($payload, self::WEBHOOK_SECRET);

        $this->sendWebhook($payload, $signature)->assertStatus(500);

        $this->assertDatabaseHas('invoices', [
            'id' => $invoice->id,
            'status' => 'unpaid',
            'paid_total' => '0.00',
        ]);
        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'status' => 'pending',
        ]);
        $this->assertDatabaseCount('stripe_webhook_events', 0);
    }

    private function stripeSignature(string $payload): string
    {
        $timestamp = time();
        $signature = hash_hmac('sha256', $timestamp.'.'.$payload, self::WEBHOOK_SECRET);

        return 't='.$timestamp.',v1='.$signature;
    }

    private function stripePaymentFixture(): array
    {
        $user = User::create([
            'name' => 'Stripe Test Customer',
            'email' => 'stripe-test@example.test',
            'password' => 'a-secure-test-password',
            'role' => 'client',
            'status' => 'active',
            'currency' => 'USD',
        ]);

        $method = PaymentMethod::create([
            'name' => 'Stripe Test',
            'adapter' => 'stripe',
            'credentials' => [
                'secret_key' => 'sk_test_abc123',
                'webhook_secret' => self::WEBHOOK_SECRET,
            ],
            'currencies' => ['USD'],
            'status' => 'active',
            'sort_order' => 1,
        ]);

        $invoice = Invoice::create([
            'user_id' => $user->id,
            'invoice_number' => 'INV-STRIPE-TEST-001',
            'status' => 'unpaid',
            'issue_date' => now()->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
            'subtotal' => '50.00',
            'tax_total' => '0.00',
            'total' => '50.00',
            'paid_total' => '0.00',
            'currency' => 'USD',
        ]);

        $transaction = Transaction::create([
            'user_id' => $user->id,
            'invoice_id' => $invoice->id,
            'payment_method_id' => $method->id,
            'transaction_id' => 'RNSTRTEST001',
            'amount' => '50.00',
            'currency' => 'USD',
            'status' => 'pending',
            'source' => 'gateway',
            'gateway_reference' => 'cs_test_checkout_001',
            'idempotency_key' => 'stripe-test-idempotency-001',
        ]);

        return [$invoice, $transaction];
    }

    private function eventPayload(Transaction $transaction, string $eventId, int $amountTotal): string
    {
        return json_encode([
            'id' => $eventId,
            'object' => 'event',
            'api_version' => '2025-02-24.acacia',
            'created' => now()->timestamp,
            'data' => [
                'object' => [
                    'id' => $transaction->gateway_reference,
                    'object' => 'checkout.session',
                    'client_reference_id' => (string) $transaction->id,
                    'currency' => 'usd',
                    'amount_total' => $amountTotal,
                    'payment_status' => 'paid',
                    'status' => 'complete',
                    'livemode' => false,
                    'metadata' => [
                        'transaction_id' => (string) $transaction->id,
                        'invoice_id' => (string) $transaction->invoice_id,
                    ],
                    'payment_intent' => 'pi_test_123',
                ],
            ],
            'livemode' => false,
            'pending_webhooks' => 1,
            'type' => 'checkout.session.completed',
        ], JSON_THROW_ON_ERROR);
    }

    private function sendWebhook(string $payload, string $signature)
    {
        return $this->call(
            'POST',
            '/payments/stripe/webhook',
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_STRIPE_SIGNATURE' => $signature],
            $payload
        );
    }
}
