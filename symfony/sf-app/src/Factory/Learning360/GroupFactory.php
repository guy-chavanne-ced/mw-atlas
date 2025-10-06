<?php

namespace App\Factory\Learning360;

use App\Interface\Learning360\SynchronizableGroupInterface;
use App\Service\Learning360\ApiClient;
use App\Service\Learning360\ApiLogger;

readonly class GroupFactory
{
    public function __construct(
        private ApiClient $client,
        private ?ApiLogger $logger = null
    ) {
    }

    /**
     * @param SynchronizableGroupInterface $object
     * @return string|null
     */
    public function create(SynchronizableGroupInterface $object): ?string
    {
        if ($object->getGroupParentId() == null) {
            return null;
        }

        $payload = [
            'name' => $object->getGroupName(),
            'public' => 'false',
            'parent' => $object->getGroupParentId(),
            'custom' => $object->getCustomIdentifier(),
        ];

        try {
            $response = $this->client->post(endpoint: 'groups/', payload: $payload);
            $data = json_decode(json: $response->getContent(), associative: true);

            return $data['id'] ?? null;
        } catch (\Throwable $exception) {
            $this->logger?->log(sprintf("[GroupFactory::create] %s", $exception->getMessage()));
            return null;
        }
    }

    /**
     * @param SynchronizableGroupInterface $object
     * @return void
     */
    public function update(SynchronizableGroupInterface $object): void
    {
        if ($object->getGroupParentId() == null) {
            return;
        }

        $payload = [
            'name' => $object->getGroupName(),
            'public' => 'false',
            'parent' => $object->getGroupParentId(),
        ];

        try {
            $this->client->put(
                endpoint: "groups/{$object->getLearning360Id()}",
                payload: $payload
            );
        } catch (\Throwable $exception) {
            $this->logger?->log(sprintf("[GroupFactory::update] %s", $exception->getMessage()));
        }
    }
}
