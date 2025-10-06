<?php

namespace App\Teacher\Payment\Model;

readonly class ComplementaryActivityInfoForErrorModel
{
    public function __construct(
        private ?string $actionProductionCode,
        private ?int $contractLineId,
    ) {
    }

    public function getActionProductionCode(): ?string
    {
        return $this->actionProductionCode;
    }

    public function getContractLineId(): ?int
    {
        return $this->contractLineId;
    }
}
