<?php

namespace App\Jobs;

use App\Models\Service;
use App\Services\Provisioning\WhmApiClient;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class ProvisionHostingService implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 5;

    public int $uniqueFor = 3600;

    public function uniqueId(): string
    {
        return 'hosting-service-'.$this->serviceId;
    }

    public function __construct(public readonly int $serviceId)
    {
    }

    public function backoff(): array
    {
        return [60, 300, 900, 1800];
    }

    public function handle(): void
    {
        $service = Service::with(['product', 'server', 'orderItem', 'user'])->findOrFail($this->serviceId);

        if ($service->status === 'active' && $service->provisioned_at) {
            return;
        }

        $product = $service->product;
        $server = $service->server;
        $domain = (string) $service->domain;
        $package = (string) $product?->package_name;

        if (! $product || ! $server || $product->module_name !== 'whm' || ! $product->auto_provision) {
            throw new RuntimeException('Product provisioning is not configured for WHM.');
        }
        if ($domain === '' || filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) === false) {
            throw new RuntimeException('The service does not have a valid domain name.');
        }
        if ($package === '') {
            throw new RuntimeException('The product does not have a WHM package mapped.');
        }

        $credentials = $service->credentials ?? [];
        $username = (string) ($service->username ?: 'rn'.substr(hash('sha256', $service->id.'|'.$domain), 0, 8));
        $password = (string) ($credentials['password'] ?? Str::password(24));

        // Persist the generated credentials before contacting WHM so a retry can safely reuse them.
        $previousAttempt = $service->provisioning_started_at !== null;
        $service->username = $username;
        $service->credentials = array_merge($credentials, ['password' => $password]);
        $service->status = 'provisioning';
        $service->provisioning_started_at ??= now();
        $service->provisioning_attempts = (int) $service->provisioning_attempts + 1;
        $service->provisioning_error = null;
        $service->save();

        try {
            $client = new WhmApiClient($server);
            $existing = $client->findAccountByDomain($domain);

            if ($existing) {
                if (! $previousAttempt || strtolower((string) ($existing['user'] ?? '')) !== strtolower($username)) {
                    throw new RuntimeException('A cPanel account already exists for this domain. No changes were made.');
                }
            } else {
                $client->createAccount([
                    'domain' => $domain,
                    'username' => $username,
                    'password' => $password,
                    'plan' => $package,
                    'email' => $service->user?->email,
                ]);
            }

            $service->status = 'active';
            $service->provisioned_at = now();
            $service->provisioning_error = null;
            $service->save();

            $order = $service->orderItem?->order;
            if ($order) {
                $remaining = Service::whereHas('orderItem', fn ($query) => $query->where('order_id', $order->id))
                    ->whereIn('status', ['pending', 'provisioning', 'provision_failed'])->exists();
                if (! $remaining) {
                    $order->update(['status' => 'active']);
                }
            }
        } catch (Throwable $exception) {
            $service->status = 'provision_failed';
            $service->provisioning_error = Str::limit($exception->getMessage(), 2000, '');
            $service->save();
            throw $exception;
        }
    }

    public function failed(Throwable $exception): void
    {
        $service = Service::find($this->serviceId);
        if (! $service || $service->status === 'active') {
            return;
        }

        $service->status = 'provision_failed';
        $service->provisioning_error = Str::limit($exception->getMessage(), 2000, '');
        $service->save();

        $order = $service->orderItem?->order;
        if ($order) {
            $order->update(['status' => 'failed']);
        }
    }
}
