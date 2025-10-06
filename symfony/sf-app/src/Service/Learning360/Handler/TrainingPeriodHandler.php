<?php

namespace App\Service\Learning360\Handler;

use App\Entity\TrainingPeriod;
use App\Factory\Learning360\GroupFactory;
use App\Interface\Learning360\HandlerInterface;
use App\Service\Learning360\Adapter\TrainingPeriodAdapter;
use App\Service\Learning360\Group\GroupMappingPersister;
use App\Service\Learning360\Resolver\TrainingPeriodResolver;

readonly class TrainingPeriodHandler implements HandlerInterface
{
    public function __construct(
        private GroupFactory $factory,
        private GroupMappingPersister $persister,
        private TrainingPeriodResolver $resolver,
    ) {
    }

    public function supports(object $object): bool
    {
        return $object instanceof TrainingPeriod;
    }

    public function create(object $object): bool
    {
        /** @var TrainingPeriod $object */
        $adapter = new TrainingPeriodAdapter(
            trainingPeriod: $object,
            parentId: $this->resolver->resolve(trainingPeriod: $object)
        );

        $groupId = $this->factory->create(object: $adapter);
        if (null != $groupId) {
            $this->persister->persist(entity: $adapter->getEntity(), groupId: $groupId);
        }

        return true;
    }

    public function update(object $object): bool
    {
        /** @var TrainingPeriod $object */
        $adapter = new TrainingPeriodAdapter(
            trainingPeriod: $object,
            parentId: $this->resolver->resolve(trainingPeriod: $object)
        );

        $this->factory->update(object: $adapter);
        $this->persister->setToSynchronize(entity: $object);

        return true;
    }
}
