<?php

namespace App\Repository;

use App\Entity\TrainingPeriodYear;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class TrainingPeriodYearRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TrainingPeriodYear::class);
    }

    public function findForImport($data): ?TrainingPeriodYear
    {
        return $this->createQueryBuilder('tpy')
            ->andWhere('tpy.trainingPeriod = :trainingPeriod')
            ->setParameter('trainingPeriod', $data['trainingPeriod'])
            ->andWhere('tpy.year = :year')
            ->setParameter('year', $data['year'])
            ->getQuery()
            ->getOneOrNullResult();
    }
}
