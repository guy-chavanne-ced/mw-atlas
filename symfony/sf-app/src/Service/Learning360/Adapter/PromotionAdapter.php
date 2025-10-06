<?php

namespace App\Service\Learning360\Adapter;

use App\Entity\Hp\Promotion;
use App\Interface\Learning360\SynchronizableGroupInterface;

readonly class PromotionAdapter implements SynchronizableGroupInterface
{
    public function __construct(private Promotion $promotion)
    {
    }

    public function getGroupName(): string
    {
        return $this->promotion->getIgorName();
    }

    public function getGroupParentId(): ?string
    {
        return $this->promotion?->getActionProduction()?->getTrainingPeriod()?->getLearning360Object()
            ?->getLearning360Uid();
    }

    public function getEntity(): Promotion
    {
        return $this->promotion;
    }

    public function getLearning360Id(): string
    {
        return $this->getEntity()->getLearning360Object()->getLearning360Uid();
    }

    public function getCustomIdentifier(): string
    {
        return sprintf("GRP_%s", $this->getEntity()->getIgorUid());
    }
}
