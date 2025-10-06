<?php

namespace App\Service\Learning360;

use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;
use Symfony\Contracts\HttpClient\ResponseStreamInterface;

class ApiClient
{
    public function __construct(
        private readonly string $url,
        private readonly string $apiKey,
        private readonly string $companyId,
        private readonly CsvLogger $csvLogger,
        private readonly bool $simulationMode,
        private readonly ?ApiLogger $logger = null,
        private ?HttpClientInterface $client = null,
    ) {
        $this->client = $client ?? HttpClient::create();
    }

    /**
     * @param string $endpoint
     * @param string|null $id
     * @return ResponseInterface
     * @throws ClientExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws ServerExceptionInterface
     * @throws TransportExceptionInterface
     */
    public function get(string $endpoint, ?string $id = null): ResponseInterface
    {
        return $this->request(method: 'GET', endpoint: $endpoint . ($id ?? ""));
    }

    /**
     * @param string $endpoint
     * @param array $payload
     * @return ResponseInterface
     * @throws ClientExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws ServerExceptionInterface
     * @throws TransportExceptionInterface
     */
    public function post(string $endpoint, array $payload = []): ResponseInterface
    {
        return $this->request(method: 'POST', endpoint: $endpoint, options: ['json' => $payload]);
    }

    /**
     * @param string $endpoint
     * @param array $payload
     * @return ResponseInterface
     * @throws ClientExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws ServerExceptionInterface
     * @throws TransportExceptionInterface
     */
    public function put(string $endpoint, array $payload = []): ResponseInterface
    {
        return $this->request(method: 'PUT', endpoint: $endpoint, options: ['json' => $payload]);
    }

    /**
     * @param string $endpoint
     * @return ResponseInterface
     * @throws ClientExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws ServerExceptionInterface
     * @throws TransportExceptionInterface
     */
    public function delete(string $endpoint): ResponseInterface
    {
        return $this->request(method: 'DELETE', endpoint: $endpoint);
    }

    /**
     * @param string $method
     * @param string $endpoint
     * @param array $options
     * @return ResponseInterface
     * @throws TransportExceptionInterface
     * @throws ClientExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws ServerExceptionInterface
     */
    public function request(string $method, string $endpoint, array $options = []): ResponseInterface
    {
        $options['headers']['X-apiKey'] = $this->apiKey;
        $options['headers']['X-company-id'] = $this->companyId;
        $options['verify_peer'] = false;
        $options['verify_host'] = false;

        if ($this->simulationMode) {
            $this->csvLogger->addApiInfo(
                $endpoint,
                $method,
                $options['json'] ?? []
            );

            $mockResponse = new MockResponse(json_encode(['simulation_id' => uniqid('sim_', true)]), [
                'http_code' => 200,
            ]);

            $mockClient = new MockHttpClient($mockResponse);

            return $mockClient->request($method, $endpoint, $options);
        }

        $response = $this->client->request($method, "{$this->url}$endpoint", $options);
        $statusCode = $response->getStatusCode();

        if ($statusCode >= 400) {
            $body = $response->getContent(false);

            $error = null;
            try {
                $decoded = json_decode($body, true);
                $error = $decoded['error'] ?? $body;
            } catch (\Throwable) {
                $error = $body;
            }

            $message = sprintf(
                "Status code [%d] for [%s] '%s' \nError: '%s'",
                $statusCode,
                $method,
                $endpoint,
                json_encode($error, JSON_PRETTY_PRINT)
            );
            $this->logger?->log($message);

            throw new \RuntimeException($message);
        }

        return $response;
    }

    /**
     * @param iterable $responses
     * @param float|null $timeout
     * @return ResponseStreamInterface
     */
    public function stream(iterable $responses, float $timeout = null): ResponseStreamInterface
    {
        return $this->client->stream($responses, $timeout);
    }
}
