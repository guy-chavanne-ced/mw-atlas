<?php

namespace App\Service\Ypareo\Model;

class ContractModel
{
    public function __construct(
        private readonly string $ypareoUid,
        private readonly string $teacher,
        private readonly string $accountingEstablishment,
        private readonly string $contractStatus,
        private readonly string $standardContract,
        private readonly string $startAt,
        private readonly string $stopAt,
        private readonly ?string $amendmentContractNumber,
    ) {
    }

    public function getYpareoUid(): string
    {
        return $this->ypareoUid;
    }

    public function getTeacher(): string
    {
        return $this->teacher;
    }

    public function getAccountingEstablishment(): string
    {
        return $this->accountingEstablishment;
    }

    public function getContractStatus(): string
    {
        return $this->contractStatus;
    }

    public function getStandardContract(): string
    {
        return $this->standardContract;
    }

    public function getStartAt(): string
    {
        return $this->startAt;
    }

    public function getStopAt(): string
    {
        return $this->stopAt;
    }

    public function getAmendmentContractNumber(): ?string
    {
        return $this->amendmentContractNumber;
    }
}
