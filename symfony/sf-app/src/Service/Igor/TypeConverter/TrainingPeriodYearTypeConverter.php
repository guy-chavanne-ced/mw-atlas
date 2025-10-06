<?php

namespace App\Service\Igor\TypeConverter;

use App\Repository\TrainingPeriodRepository;
use App\Repository\YearRepository;

class TrainingPeriodYearTypeConverter extends TypeConverter
{
    public function __construct(
        private readonly TrainingPeriodRepository $trainingPeriodRepository,
        private readonly YearRepository $yearRepository,
    ) {
    }

    public function convert(&$data): array
    {
        $savData = $data;
        $logs = [];

        ($data['trainingPeriod'] = $this->trainingPeriodRepository->findOneBy(['igorUid' => $data['trainingPeriod']]))
        || $logs[] = $this->log('CANNOT FIND', 'trainingPeriod', $savData);

        ($data['year'] = $this->yearRepository->findOneBy(['id' => $data['year']]))
        || $logs[] = $this->log('CANNOT FIND', 'year', $savData);

        return $logs;
    }
}
