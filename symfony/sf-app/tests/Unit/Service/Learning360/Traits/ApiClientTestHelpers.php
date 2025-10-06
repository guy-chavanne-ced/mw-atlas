<?php

namespace App\tests\Unit\Service\Learning360\Traits;

use App\Service\Learning360\ApiClient;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

trait ApiClientTestHelpers
{
    protected function expectedHeaders(): array
    {
        return [
            'headers' => [
                'X-apiKey' => '123456ABC',
                'X-company-id' => 'DEF123456',
            ],
            'verify_peer' => false,
            'verify_host' => false,
        ];
    }

    protected function createMockHttpClient(
        ResponseInterface $response,
        string $method,
        string $url,
        array $options
    ): HttpClientInterface {
        $httpClient = $this->createMock(HttpClientInterface::class);

        $httpClient->expects($this->once())
                   ->method('request')
                   ->with($method, $url, $options)
                   ->willReturn($response);

        return $httpClient;
    }

    protected function createApiClient(HttpClientInterface $client): ApiClient
    {
        return new ApiClient(
            url: 'https://api.test.com/',
            apiKey: '123456ABC',
            companyId: 'DEF123456',
            client: $client
        );
    }
}
