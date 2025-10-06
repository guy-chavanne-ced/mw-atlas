<?php

namespace App\Service\Ypareo\Model;

class ComplementaryActivityModel
{
    public function __construct(
        private readonly string $ypareoUid,
        private readonly string $contract,
        private readonly string $type,
        private readonly string $cost,
        private readonly string $quantity,
        private readonly string $applicationDate,
        private readonly string $actionProduction,
    ) {
    }

    public function getYpareoUid(): string
    {
        return $this->ypareoUid;
    }

    public function getContract(): string
    {
        return $this->contract;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getCost(): string
    {
        return $this->cost;
    }

    public function getQuantity(): string
    {
        return $this->quantity;
    }

    public function getApplicationDate(): string
    {
        return $this->applicationDate;
    }

    public function getActionProduction(): string
    {
        return $this->actionProduction;
    }
}
