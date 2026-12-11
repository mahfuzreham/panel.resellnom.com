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
        if ($server->status !== 'active') {
            throw new RuntimeException('The selected WHM server is not active.');
        }
    }

    private function request(string $function, array $params = [], string $method = 'GET'): array
    {
        $token = (string) data_get($this->server->credentials, 'api_token');
        if ($token === '') {
            throw new RuntimeException('WHM API token is missing.');
        }

        $host = preg_replace('/^https?:\\/\\//i', '', $this->server->hostname);
        $host = rtrim((string) $host, '/');
        $url = 'https://'.$host.':'.$this->server->port.'/json-api/'.$function;
        $client = Http::withOptions(['verify' => true])
            ->withHeaders([
                'Authorization' => 'whm '.$this->server->username.':'.$token,
                'Accept' => 'application/json',
            ])
            ->timeout(25);

        $response = strtoupper($method) === 'POST'
            ? $client->asForm()->post($url, array_merge(['api.version' => 1], $params))
            : $client->get($url, array_merge(['api.version' => 1], $params));

        if (! $response->successful()) {
            if ($response->status() === 403) {
                throw new RuntimeException('WHM API HTTP 403. The request reached the WHM endpoint but access was denied.');
            }
            if ($response->status() === 401) {
                throw new RuntimeException('WHM API HTTP 401. Check the WHM API username and token.');
            }
            throw new RuntimeException('WHM API HTTP '.$response->status().'.');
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
        // listaccts verifies the token can access the WHM account API.
        // No server-version privilege is required for ResellNom provisioning.
        $payload = $this->request('listaccts', ['limit' => 1]);
        $accounts = data_get($payload, 'data.acct', []);
        if (! is_array($accounts)) {
            throw new RuntimeException('WHM listaccts returned an unexpected response.');
        }

        return [
            'account_api' => 'listaccts',
            'account_count_returned' => count($accounts),
            'hostname' => $this->server->hostname,
            'ip_address' => $this->server->ip_address,
            'nameservers' => array_values(array_filter([$this->server->nameserver1, $this->server->nameserver2])),
        ];
    }

    public function findAccountByDomain(string $domain): ?array
    {
        $payload = $this->request('listaccts', ['searchtype'=>'domain','search'=>$domain]);
        $accounts = data_get($payload, 'data.acct', []);
        if (! is_array($accounts)) return null;
        foreach ($accounts as $account) {
            if (is_array($account) && strtolower((string) ($account['domain'] ?? '')) === strtolower($domain)) return $account;
        }
        return null;
    }

    public function createAccount(array $account): array
    {
        foreach (['domain','username','password','plan'] as $key) {
            if (empty($account[$key])) throw new RuntimeException('Missing required account field: '.$key);
        }
        if (! preg_match('/^[a-z0-9]{1,16}$/i', $account['username'])) throw new RuntimeException('cPanel username must be 1–16 alphanumeric characters.');
        if (filter_var($account['domain'], FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) === false) throw new RuntimeException('A valid fully-qualified domain is required.');
        $payload = $this->request('createacct', [
            'domain'=>$account['domain'],'username'=>$account['username'],'password'=>$account['password'],
            'plan'=>$account['plan'],'contactemail'=>$account['email'] ?? '',
        ], 'POST');
        $result = data_get($payload, 'result.0');
        if (! is_array($result) || (int) ($result['status'] ?? 0) !== 1) {
            throw new RuntimeException((string) data_get($result, 'statusmsg', 'WHM account creation failed.'));
        }
        return $result;
    }
}
