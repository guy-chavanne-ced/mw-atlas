<?php

namespace App\Interface\Learning360;

interface SynchronizableEntityInterface
{
    public function getEntity(): object;

    public function getLearning360Id(): ?string;
}
