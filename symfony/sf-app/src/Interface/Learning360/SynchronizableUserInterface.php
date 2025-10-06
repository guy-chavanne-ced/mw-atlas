<?php

namespace App\Interface\Learning360;

interface SynchronizableUserInterface
{
    public function getLearning360Role(): string;

    public function getTargetGroupIds(): array;
}
