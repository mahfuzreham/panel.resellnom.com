<?php
declare(strict_types=1);

namespace ResellNom\Payments;

use RuntimeException;

final class PaymentGatewayManager
{
    /** @var array<string, PaymentGatewayInterface> */
    private array $gateways = [];

    public function register(PaymentGatewayInterface $gateway): void
    {
        $code = strtolower(trim($gateway->code()));
        if ($code === '' || isset($this->gateways[$code])) {
            throw new RuntimeException('Payment gateway code is empty or already registered.');
        }
        $this->gateways[$code] = $gateway;
    }

    public function get(string $code): PaymentGatewayInterface
    {
        $key = strtolower(trim($code));
        if (!isset($this->gateways[$key])) {
            throw new RuntimeException('Payment gateway is not installed or enabled.');
        }
        return $this->gateways[$key];
    }

    /** @return string[] */
    public function available(): array
    {
        return array_keys($this->gateways);
    }
}
