<?php

namespace App\Interface\Learning360;

interface UserAdapterInterface extends SynchronizableEntityInterface
{
    public function getEmail(): string;

    public function getFirstName(): string;

    public function getLastName(): string;

    public function getCustomIdentifier(): string;

    public function getCustomFields(): array;
}
