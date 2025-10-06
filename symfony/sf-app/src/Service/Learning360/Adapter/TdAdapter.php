<?php

namespace App\Service\Learning360\Adapter;

use App\Entity\Hp\Td;
use App\Interface\Learning360\SynchronizableGroupInterface;

class TdAdapter implements SynchronizableGroupInterface
{
    public function __construct(private Td $Td)
    {
    }

    public function getEntity(): object
    {
        return $this->Td;
    }

    public function getLearning360Id(): string
    {
        return $this->getEntity()->getLearning360Object()->getLearning360Uid();
    }

    public function getGroupName(): string
    {
        return $this->Td->getIgorName();
    }

    public function getGroupParentId(): ?string
    {
        return $this->Td?->getActionProduction()?->getTrainingPeriod()?->getLearning360Object()?->getLearning360Uid();
    }

    public function getCustomIdentifier(): string
    {
        return sprintf("GRP_%s", $this->getEntity()->getIgorUid());
    }
}
