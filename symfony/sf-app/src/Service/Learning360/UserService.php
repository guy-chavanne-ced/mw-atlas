<?php

namespace App\Service\Learning360;

use App\Entity\Student;
use App\Entity\Teacher;
use App\Entity\Learning360Student;
use App\Entity\Learning360Teacher;
use App\Enum\Learning360\CustomFieldEnum;
use App\Interface\Learning360\UserAdapterInterface;
use App\Mapper\Learning360\CustomFieldMapper;
use Doctrine\ORM\EntityManagerInterface;

readonly class UserService
{
    public function __construct(
        private ApiClient $api,
        private EntityManagerInterface $em,
        private CustomFieldMapper $fieldMapper,
        private readonly ?ApiLogger $logger = null
    ) {
    }

    public function create(UserAdapterInterface $adapter): ?string
    {
        $payload = [
            'mail' => $adapter->getEmail(),
            'firstName' => $adapter->getFirstName(),
            'lastName' => $adapter->getLastName(),
            'password' => 'Random-Strong-Password-Please-Replace',
            'custom' => $adapter->getCustomIdentifier(),
        ];

        try {
            $response = $this->api->post('users/', $payload);

            $data = json_decode($response->getContent(), true);
            return $data['_id'] ?? null;
        } catch (\Throwable $exception) {
            $this->logger?->log(sprintf("[UserService::create] %s", $exception->getMessage()));
            return null;
        }
    }

    /**
     * @param UserAdapterInterface $adapter
     * @param string $userId
     * @return void
     */
    public function updateCustomFields(UserAdapterInterface $adapter, string $userId): void
    {
        $fields = [];

        foreach ($adapter->getCustomFields() as $key => $value) {
            $fields[] = [
                'customField' => $this->fieldMapper->getId(CustomFieldEnum::from(value: $key))
                    ?? throw new \RuntimeException("Unknown field $key"),
                'value' => $value,
            ];
        }

        try {
            $this->api->put("users/$userId", ['customFields' => $fields]);
        } catch (\Throwable $exception) {
            $this->logger?->log(sprintf("[UserService::update] %s", $exception->getMessage()));
            return;
        }
    }

    public function persistEntity(UserAdapterInterface $adapter, string $userId): void
    {
        $entity = $adapter->getEntity();
        $learning360Entity = match (true) {
            $entity instanceof Student => (new Learning360Student())->setStudent($entity),
            $entity instanceof Teacher => (new Learning360Teacher())->setTeacher($entity),
            default => throw new \LogicException("Unsupported entity type")
        };

        $learning360Entity
            ->setLearning360Uid($userId)
            ->setToSync(false)
            ->setToSyncRight(true);
        $this->em->persist($learning360Entity);
    }

    public function persistSyncRights(UserAdapterInterface $adapter): void
    {
        $entity = $adapter->getEntity();
        $learning360Entity = $entity->getLearning360Object();
        $learning360Entity->setToSyncRight(true);
        $this->em->persist($learning360Entity);
    }
}
