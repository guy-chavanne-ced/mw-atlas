<?php

namespace App\Service\Learning360\Resolver;

use App\Entity\TrainingPeriod;
use App\Repository\TrainingPeriodRepository;
use Doctrine\DBAL\Exception;

readonly class TrainingPeriodResolver
{
    public function __construct(private TrainingPeriodRepository $repository)
    {
    }

    /**
     * @param TrainingPeriod $trainingPeriod
     * @return false|mixed
     * @throws Exception
     */
    public function resolve(TrainingPeriod $trainingPeriod): mixed
    {
        return $this->repository->findParentId(trainingPeriod: $trainingPeriod);
    }
}
