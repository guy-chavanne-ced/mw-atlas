<?php

namespace App\Service\Learning360\Adapter;

use App\Interface\Learning360\SynchronizableUserInterface;

readonly class SynchronizableUserAdapter implements SynchronizableUserInterface
{
    public function __construct(
        private string $id360,
        private string $role,
        private array $targetGroupIds
    ) {
    }

    public function getLearning360Id(): string
    {
        return $this->id360;
    }

    public function getLearning360Role(): string
    {
        return $this->role;
    }

    public function getTargetGroupIds(): array
    {
        return $this->targetGroupIds;
    }
}
