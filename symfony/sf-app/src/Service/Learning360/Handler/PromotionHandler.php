<?php

namespace App\Service\Learning360\Handler;

use App\Entity\Hp\Promotion;
use App\Factory\Learning360\GroupFactory;
use App\Interface\Learning360\HandlerInterface;
use App\Service\Learning360\Adapter\PromotionAdapter;
use App\Service\Learning360\Group\GroupMappingPersister;

readonly class PromotionHandler implements HandlerInterface
{
    public function __construct(
        private GroupFactory $factory,
        private GroupMappingPersister $persister,
    ) {
    }

    public function supports(object $object): bool
    {
        return $object instanceof Promotion;
    }

    public function create(object $object): bool
    {
        /** @var Promotion $object */
        $adapter = new PromotionAdapter($object);
        $groupId = $this->factory->create(object: $adapter);
        if (null != $groupId) {
            $this->persister->persist(entity: $adapter->getEntity(), groupId: $groupId);
        }
        return true;
    }

    public function update(object $object): bool
    {
        /** @var Promotion $object */
        $adapter = new PromotionAdapter($object);
        $this->factory->update(object: $adapter);
        $this->persister->setToSynchronize(entity: $object);

        return true;
    }
}
