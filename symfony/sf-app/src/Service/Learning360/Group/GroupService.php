<?php

namespace App\Service\Learning360\Group;

use App\Service\Learning360\ApiClient;
use App\Service\Learning360\ApiLogger;

readonly class GroupService
{
    public function __construct(
        private ApiClient $client,
        private readonly ?ApiLogger $logger = null
    ) {
    }

    /**
     * @param string $userId
     * @return array Return an array with user's groups ids
     */
    public function getUserGroupIds(string $userId): array
    {
        try {
            $response = $this->client->get("users/$userId");
            $data = json_decode($response->getContent(), true);
        } catch (\Throwable $exception) {
            $this->logger?->log(sprintf("[GroupService::getUserGroupIds] %s", $exception->getMessage()));
            return [];
        }

        if (!isset($data['groups']) || !is_array($data['groups'])) {
            return [];
        }

        return array_map(fn($group) => $group['_id'], $data['groups']);
    }

    public function addUserToGroup(string $userId, string $groupId, string $role): void
    {
        try {
            $this->client->put(endpoint: "groups/$groupId/users/$userId", payload: ['role' => $role]);
        } catch (\Throwable $exception) {
            $this->logger?->log(sprintf("[GroupService::addUserToGroup] %s", $exception->getMessage()));
        }
    }

    public function removeUserFromGroup(string $userId, string $groupId): void
    {
        try {
            $this->client->delete(endpoint: "groups/$groupId/users/$userId");
        } catch (\Throwable $exception) {
            $this->logger?->log(sprintf("[GroupService::removeUserFromGroup] %s", $exception->getMessage()));
        }
    }
}
