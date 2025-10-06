<?php

namespace App\Service\Learning360;

use App\Enum\Learning360\StatusEnum;
use App\Service\Learning360\Builder\SimulationObjectBuilder;
use App\Service\Learning360\Resolver\StatusResolver;
use Doctrine\ORM\NonUniqueResultException;

readonly class SynchronizationService
{
    public function __construct(
        private iterable $handlers,
        private CsvLogger $logger,
        private bool $simulationMode,
        private StatusResolver $statusResolver,
        private SimulationObjectBuilder $builder,
    ) {
    }

    /**
     * @param object $object
     * @return int
     * @throws NonUniqueResultException
     */
    public function synchronize(object $object): int
    {
        $status = $this->statusResolver->resolve($object);

        if ($this->simulationMode === true) {
            [$objectType, $igorUid, $name] = $this->builder->build(object: $object);

            if ($status->value === StatusEnum::NOTHING_TO_DO->value) {
                $this->logger->addObjectInfo(
                    objectType: $objectType,
                    name: $name,
                    uid: $igorUid,
                    status: $status->value
                );
            }

            $this->logger->setCurrentContext(context: [
                'type' => $objectType,
                'name' => $name,
                'uid' => $igorUid,
                'status' => $status->value
            ]);
        }

        foreach ($this->handlers as $handler) {
            if ($handler->supports(object: $object)) {
                return match ($status) {
                    StatusEnum::CREATION_NEEDED => $handler->create(object: $object),
                    StatusEnum::UPDATE_NEEDED => $handler->update(object: $object),
                    StatusEnum::NOTHING_TO_DO => false,
                };
            }
        }

        throw new \LogicException('No handler found for object: ' . \get_class($object));
    }
}
