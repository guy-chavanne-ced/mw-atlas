<?php

namespace App\Csv;

use App\Csv\CsvFile\GroupFlCsvFile;
use App\Csv\CsvFile\TrainingCatalogCsvFile;
use App\Enum\CsvTypeEnum;

class CsvFactory
{
    public function __construct(
        private readonly GroupFlCsvFile $groupFlCsvFile,
        private readonly TrainingCatalogCsvFile $trainingCatalogCsvFile,
    ) {
    }

    public function create(CsvTypeEnum $csvType): CsvInterface
    {
        return match ($csvType) {
            CsvTypeEnum::GROUPE_FL => $this->groupFlCsvFile,
            CsvTypeEnum::TRAINING_CATALOG => $this->trainingCatalogCsvFile,
        };
    }
}
