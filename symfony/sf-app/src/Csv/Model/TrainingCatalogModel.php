<?php

namespace App\Csv\Model;

use App\Csv\Validator\TrainingCatalog;

#[TrainingCatalog]
class TrainingCatalogModel
{
    public function __construct(
        private readonly int $externalTrainingId,
        private readonly string $brand,
        private readonly string $programLevel,
        private readonly string $sectorActivityCode,
        private readonly int $isFl = 1,
    ) {
    }

    public function getExternalTrainingId(): int
    {
        return $this->externalTrainingId;
    }

    public function getBrand(): string
    {
        return $this->brand;
    }

    public function getProgramLevel(): string
    {
        return $this->programLevel;
    }

    public function getSectorActivityCode(): string
    {
        return $this->sectorActivityCode;
    }

    public function getIsFl(): int
    {
        return $this->isFl;
    }
}
