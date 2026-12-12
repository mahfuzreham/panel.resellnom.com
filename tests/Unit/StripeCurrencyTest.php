<?php

namespace Tests\Unit;

use App\Payments\StripeGateway;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionMethod;
use RuntimeException;

final class StripeCurrencyTest extends TestCase
{
    private function minorUnits(string $amount, string $currency): int
    {
        $gateway = (new ReflectionClass(StripeGateway::class))->newInstanceWithoutConstructor();
        $method = new ReflectionMethod(StripeGateway::class, 'minorUnits');

        return $method->invoke($gateway, $amount, $currency);
    }

    public function test_two_decimal_currency_is_converted_to_minor_units(): void
    {
        self::assertSame(12345, $this->minorUnits('123.45', 'USD'));
        self::assertSame(100, $this->minorUnits('1.00', 'EUR'));
    }

    public function test_zero_decimal_currency_is_rejected(): void
    {
        $this->expectException(RuntimeException::class);
        $this->minorUnits('100', 'JPY');
    }

    public function test_three_decimal_currency_is_rejected(): void
    {
        $this->expectException(RuntimeException::class);
        $this->minorUnits('1.25', 'BHD');
    }

    public function test_invalid_currency_is_rejected(): void
    {
        $this->expectException(RuntimeException::class);
        $this->minorUnits('12.00', 'US');
    }

    public function test_zero_amount_is_rejected(): void
    {
        $this->expectException(RuntimeException::class);
        $this->minorUnits('0.00', 'USD');
    }
}
