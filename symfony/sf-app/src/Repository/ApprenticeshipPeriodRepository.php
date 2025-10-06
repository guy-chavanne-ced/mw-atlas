<?php

namespace App\Repository;

use App\Entity\ApprenticeshipPeriod;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ApprenticeshipPeriod>
 *
 * @method ApprenticeshipPeriod|null find($id, $lockMode = null, $lockVersion = null)
 * @method ApprenticeshipPeriod|null findOneBy(array $criteria, array $orderBy = null)
 * @method ApprenticeshipPeriod[]    findAll()
 * @method ApprenticeshipPeriod[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ApprenticeshipPeriodRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ApprenticeshipPeriod::class);
    }

    public function findForImport($data): ?ApprenticeshipPeriod
    {
        return $this->createQueryBuilder('ap')
            ->andWhere('ap.apprenticeship = :apprenticeship')
            ->setParameter('apprenticeship', $data['apprenticeship'])
            ->andWhere('ap.startAt = :startAt')
            ->setParameter('startAt', $data['startAt'])
            ->andWhere('ap.stopAt = :stopAt')
            ->setParameter('stopAt', $data['stopAt'])
            ->getQuery()
            ->getOneOrNullResult();
    }
}
