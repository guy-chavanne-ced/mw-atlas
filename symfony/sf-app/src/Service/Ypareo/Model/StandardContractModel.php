<?php

namespace App\Service\Ypareo\Model;

class StandardContractModel
{
    public function __construct(
        private readonly string $ypareoUid,
        private readonly string $label,
        private readonly bool $isEnabled,
    ) {
    }

    public function getYpareoUid(): string
    {
        return $this->ypareoUid;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function getIsEnabled(): bool
    {
        return $this->isEnabled;
    }
}
