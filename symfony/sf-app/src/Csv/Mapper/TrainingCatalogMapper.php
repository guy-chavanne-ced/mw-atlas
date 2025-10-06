<?php

namespace App\Csv\Mapper;

use App\Csv\Model\TrainingCatalogModel;

class TrainingCatalogMapper
{
    public function convert(array $data): TrainingCatalogModel
    {
        return new TrainingCatalogModel(
            (int) $data['EXTERNAL_TRAINING_ID'],
            (string) $data['BRAND'],
            (string) $data['PROGRAM_LEVEL'],
            (string) $data['ACTIVITY_SECTOR_CODE'],
        );
    }
}
