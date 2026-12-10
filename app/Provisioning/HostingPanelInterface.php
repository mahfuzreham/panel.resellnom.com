<?php
declare(strict_types=1);

namespace ResellNom\Provisioning;

/**
 * Hosting control-panel adapter contract. Secrets are supplied by the
 * encrypted server configuration layer, never embedded in adapter source.
 */
interface HostingPanelInterface
{
    public function code(): string;

    public function testConnection(array $credentials): array;

    public function createAccount(array $service, array $package, array $credentials): array;

    public function suspendAccount(array $service, array $credentials): array;

    public function unsuspendAccount(array $service, array $credentials): array;

    public function terminateAccount(array $service, array $credentials): array;

    public function changePackage(array $service, array $package, array $credentials): array;
}
