<?php

namespace App\Interface\Learning360;

interface SynchronizableGroupInterface extends SynchronizableEntityInterface
{
    public function getGroupName(): string;

    public function getGroupParentId(): ?string;

    public function getCustomIdentifier(): string;
}
