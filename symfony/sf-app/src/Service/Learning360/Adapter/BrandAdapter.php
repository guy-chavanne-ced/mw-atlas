<?php

namespace App\Service\Learning360\Adapter;

use App\Entity\Igor\Brand;
use App\Interface\Learning360\SynchronizableGroupInterface;

readonly class BrandAdapter implements SynchronizableGroupInterface
{
    public function __construct(private Brand $brand)
    {
    }

    public function getGroupName(): string
    {
        return $this->brand->getIgorLongName();
    }

    public function getGroupParentId(): ?string
    {
        return $_ENV['THREE_SIXTY_LEARNING_ROOT'];
    }

    public function getEntity(): Brand
    {
        return $this->brand;
    }

    public function getLearning360Id(): string
    {
        return $this->getEntity()->getLearning360Object()->getLearning360Uid();
    }
    public function getCustomIdentifier(): string
    {
        return $this->getEntity()->getIgorUid();
    }
}
