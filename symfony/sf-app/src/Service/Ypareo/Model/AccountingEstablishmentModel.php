<?php

namespace App\Service\Ypareo\Model;

class AccountingEstablishmentModel
{
    public function __construct(
        private readonly string $igorUid,
        private readonly string $ypareoUid,
        private readonly ?string $name = null,
    ) {
    }

    public function getIgorUid(): string
    {
        return $this->igorUid;
    }

    public function getYpareoUid(): string
    {
        return $this->ypareoUid;
    }

    public function getName(): ?string
    {
        return $this->name;
    }
}
