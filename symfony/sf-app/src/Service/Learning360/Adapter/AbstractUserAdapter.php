<?php

namespace App\Service\Learning360\Adapter;

use App\Interface\Learning360\UserAdapterInterface;

abstract readonly class AbstractUserAdapter implements UserAdapterInterface
{
    public function __construct(protected object $entity)
    {
    }

    public function getEntity(): object
    {
        return $this->entity;
    }

    public function getCustomIdentifier(): string
    {
        return $this->entity->getIgorUid();
    }

    public function getFirstName(): string
    {
        return $this->entity->getHpFirstName();
    }

    public function getLastName(): string
    {
        return $this->entity->getHpLastName();
    }

    abstract public function getEmail(): string;

    abstract public function getCustomFields(): array;

    abstract public function getLearning360Id(): string;

    abstract public function getLearning360Role(): string;

    abstract public function getTargetGroupIds(): array;
}
