<?php

namespace App\Service\Learning360\Adapter;

use App\Entity\TrainingPeriod;
use App\Interface\Learning360\SynchronizableGroupInterface;

readonly class TrainingPeriodAdapter implements SynchronizableGroupInterface
{
    public function __construct(private TrainingPeriod $trainingPeriod, private ?string $parentId)
    {
    }

    public function getGroupName(): string
    {
        return $this->trainingPeriod->getName();
    }

    public function getGroupParentId(): ?string
    {
        return $this->parentId;
    }

    public function getEntity(): TrainingPeriod
    {
        return $this->trainingPeriod;
    }

    public function getLearning360Id(): string
    {
        return $this->getEntity()->getLearning360Object()->getLearning360Uid();
    }

    public function getCustomIdentifier(): string
    {
        return sprintf("PF_%s", $this->getEntity()->getIgorUid());
    }
}
