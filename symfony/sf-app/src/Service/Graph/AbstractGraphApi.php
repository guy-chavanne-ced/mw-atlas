<?php

namespace App\Service\Graph;

use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;
use Symfony\Contracts\Service\Attribute\Required;

abstract class AbstractGraphApi
{
    #[required] public CacheInterface $cache;

    public function __construct(
        protected readonly string $loginUrl,
        protected readonly string $loginUri,
        protected readonly string $tenantId,
        protected readonly string $url,
        protected readonly string $userId,
        protected readonly string $clientId,
        protected readonly string $clientSecret,
    ) {
    }

    protected function getHeaders(): array
    {
        return [
            'Authorization' => $this->getToken(),
            'Accept' => 'application/json',
        ];
    }

    protected function getToken(): string
    {
        return $this->cache->get('graph_token', fn(ItemInterface $item) => $this->fetchToken($item));
    }

    protected function fetchToken(ItemInterface $item): string
    {
        $item->expiresAfter(60 * 55);
        $uri = \sprintf('%s/%s/%s', $this->loginUrl, $this->tenantId, $this->loginUri);
        $body = [
            'grant_type' => 'client_credentials',
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'scope' => 'https://graph.microsoft.com/.default',
        ];
        $client = HttpClient::create();
        $response = $client->request(Request::METHOD_POST, $uri, [
            'body' => $body,
        ]);

        if ($response->getStatusCode() !== Response::HTTP_OK) {
            throw new \Exception('cannot connect to Graph');
        }

        $content = \json_decode($response->getContent(), true);

        return $content['access_token'];
    }
}
