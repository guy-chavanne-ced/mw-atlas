<?php

namespace App\Service\Ypareo\Model;

class ContractLineModel
{
    public function __construct(
        private readonly string $ypareoUid,
        private readonly string $contract,
        private readonly string $actionProduction,
        private readonly string $courseType,
        private readonly string $cost,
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

    public function getActionProduction(): string
    {
        return $this->actionProduction;
    }

    public function getCourseType(): string
    {
        return $this->courseType;
    }

    public function getCost(): string
    {
        return $this->cost;
    }
}
