<?php

namespace App\\Payments;

use App\\Contracts\\Payments\\PaymentGateway;
use App\\Models\\PaymentMethod;
use InvalidArgumentException;

class GatewayManager
{
    /** @var array<string, PaymentGateway> */
    private array $resolved = [];

    public function driver(string $name): PaymentGateway
    {
        if (isset($this->resolved[$name])) {
            return $this->resolved[$name];
        }

        $class = config("payment_gateways.drivers.{$name}");

        if (! is_string($class) || ! class_exists($class)) {
            throw new InvalidArgumentException("Payment gateway [{$name}] is not registered.");
        }

        $gateway = app($class);

        if (! $gateway instanceof PaymentGateway) {
            throw new InvalidArgumentException("Payment gateway [{$name}] must implement ".PaymentGateway::class.'.');
        }

        return $this->resolved[$name] = $gateway;
    }

    public function forMethod(PaymentMethod $method): PaymentGateway
    {
        return $this->driver($method->adapter);
    }

    /** @return array<string, string> */
    public function availableDrivers(): array
    {
        return config('payment_gateways.labels', []);
    }
}
