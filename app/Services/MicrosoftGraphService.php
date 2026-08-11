<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class MicrosoftGraphService
{
    public function __construct()
    {
        $this->token = config('microsoft.graph_token');
        $this->baseUrl = 'https://graph.microsoft.com/v1.0';
    }

    public function get(string $path, array $query = []): ?array
    {
        return $this->request('GET', $path, $query);
    }

    public function post(string $path, array $body = []): ?array
    {
        return $this->request('POST', $path, [], $body);
    }

    protected function request(string $method, string $path, array $query = [], array $body = []): ?array
    {
        if (! $this->token) {
            return null;
        }

        $response = Http::acceptJson()
            ->withToken($this->token)
            ->timeout(30)
            ->retry(2, 100)
            ->{strtolower($method)}("{$this->baseUrl}{$path}", $method === 'GET' ? $query : $body);

        if (! $response->successful()) {
            return null;
        }

        return $response->json();
    }

    public function users(array $query = []): array
    {
        return $this->paginate('/users', $query);
    }

    public function licenses(array $query = []): array
    {
        return $this->paginate('/subscribedSkus', $query);
    }

    public function mailboxes(array $query = []): array
    {
        return $this->paginate('/users', array_merge($query, ['$select' => 'displayName,mail,userPrincipalName,accountEnabled']));
    }

    public function mfaStatus(array $query = []): array
    {
        return $this->paginate('/reports/getMfaStatus', $query);
    }

    protected function paginate(string $path, array $query = []): array
    {
        $results = [];
        $url = $path;

        do {
            $response = $this->get($url, $query);
            if (! $response) {
                break;
            }

            $results = array_merge($results, $response['value'] ?? []);
            $url = $response['@odata.nextLink'] ?? null;
        } while ($url);

        return $results;
    }
}
