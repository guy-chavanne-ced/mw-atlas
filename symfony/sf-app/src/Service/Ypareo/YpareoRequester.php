<?php

namespace App\Service\Ypareo;

use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class YpareoRequester
{
    public function __construct(
        private readonly HttpClientInterface $client,
        private readonly string $ypareoApiUrl,
        private readonly string $requesterPath,
        private readonly string $ypareoApiToken,
        private readonly bool $verifyPeer = true,
        private readonly bool $verifyHost = true,
    ) {
    }

    public function execute(string $sql): array
    {
        try {
            $response = $this->client->request(
                method: 'POST',
                url: $this->ypareoApiUrl . $this->requesterPath,
                options: [
                    'headers' => [
                        'X-Auth-Token' => $this->ypareoApiToken,
                    ],
                    'json' => ['sql' => $sql],
                    'verify_peer' => $this->verifyPeer,
                    'verify_host' => $this->verifyHost,
                ],
            );
            return $response->toArray();
        } catch (ClientExceptionInterface $e) {
            throw new \RuntimeException($e->getMessage());
        }
    }
}
