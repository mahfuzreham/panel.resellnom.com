<?php

namespace App\Services\Provisioning;

use App\Models\Server;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class WhmApiClient
{
    public function __construct(private readonly Server $server)
    {
        if ($server->panel_type !== 'cpanel') {
            throw new RuntimeException('This server is not configured for cPanel/WHM.');
        }
    }

    private function request(string $function, array $params = [], string $method = 'GET'): array
    {
        $token = (string) data_get($this->server->credentials, 'api_token');
        if ($token === '') {
            throw new RuntimeException('WHM API token is missing.');
        }

        $host = preg_replace('/^https?:\/\//i', '', $this->server->hostname);
        $host = rtrim((string) $host, '/');
        $client = Http::withOptions(['verify' => true])
            ->withHeaders([
                'Authorization' => 'whm '.$this->server->username.':'.$token,
                'Accept' => 'application/json',
            ])
            ->timeout(20);
        $url = 'https://'.$host.':'.$this->server->port.'/json-api/'.$function;
        $query = ['api.version' => 1, ...$params];
        // Account passwords must be sent in the HTTPS request body, never in the URL/query string.
        $response = strtoupper($method) === 'POST'
            ? $client->asForm()->post($url, $query)
            : $client->get($url, $query);

        if (! $response->successful()) {
            throw new RuntimeException('WHM API HTTP '.$response->status().': '.$response->body());
        }

        $payload = $response->json();
        if (! is_array($payload)) {
            throw new RuntimeException('WHM returned an invalid JSON response.');
        }

        $metadata = data_get($payload, 'metadata');
        if (is_array($metadata) && (int) ($metadata['result'] ?? 0) !== 1) {
            throw new RuntimeException((string) ($metadata['reason'] ?? 'WHM API request failed.'));
        }

        return $payload;
    }

    public function testConnection(): array
    {
        $payload = $this->request('version');
        return [
            'version' => (string) data_get($payload, 'version', 'Connected'),
            'hostname' => $this->server->hostname,
        ];
    }

    public function createAccount(array $account): array
    {
        foreach (['domain', 'username', 'password', 'plan'] as $key) {
            if (empty($account[$key])) {
                throw new RuntimeException('Missing required account field: '.$key);
            }
        }

        if (! preg_match('/^[a-z0-9]{1,16}$/i', $account['username'])) {
            throw new RuntimeException('cPanel username must be 1–16 alphanumeric characters.');
        }
        if (filter_var($account['domain'], FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) === false) {
            throw new RuntimeException('A valid fully-qualified domain is required.');
        }

        $payload = $this->request('createacct', [
            'domain' => $account['domain'],
            'username' => $account['username'],
            'password' => $account['password'],
            'plan' => $account['plan'],
            'contactemail' => $account['email'] ?? '',
        ], 'POST');

        $result = data_get($payload, 'result.0');
        if (! is_array($result) || (int) ($result['status'] ?? 0) !== 1) {
            throw new RuntimeException((string) data_get($result, 'statusmsg', 'WHM account creation failed.'));
        }

        return $result;
    }
}
