<?php

namespace App\Repository;

use App\Entity\TrainingPeriod;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\Exception;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<TrainingPeriod>
 */
class TrainingPeriodRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TrainingPeriod::class);
    }

    public function findAllIgorId(): array
    {
        $qb = $this->createQueryBuilder('trainingPeriod')
            ->andWhere('trainingPeriod.igorUid IS NOT NULL');
        $results = $qb->getQuery()->getArrayResult();
        return array_map(fn($row) => $row['igorUid'], $results);
    }

    /**
     * @param TrainingPeriod $trainingPeriod
     * @return false|mixed
     * @throws Exception
     */
    public function findParentId(TrainingPeriod $trainingPeriod): mixed
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "SELECT l.learning360_uid
                FROM training_period t 
                    INNER JOIN school s on s.brand_id = t.brand_id AND s.region_id = t.region_id
                    INNER JOIN learning360_object l ON s.id = l.school_id
                WHERE t.id = :id
                AND l.type = 'School'";

        $stmt = $conn->prepare(sql: $sql);
        $stmt->bindValue(param: 'id', value: $trainingPeriod->getId());
        return $stmt->executeQuery()->fetchOne();
    }

    /**
     * @param TrainingPeriod $trainingPeriod
     * @return float|int|mixed|string|null
     * @throws NonUniqueResultException
     */
    public function isActive(TrainingPeriod $trainingPeriod): mixed
    {
        $queryBuilder = $this->createQueryBuilder('tp');

        return $queryBuilder
            ->select('tp')
            ->innerJoin('tp.trainingPeriodYears', 'tpy')
            ->innerJoin('tpy.year', 'y')
            ->where('tp.id = :id')
            ->andWhere('y.isActive = true')
            ->setParameter('id', $trainingPeriod->getId())
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findTrainingPeriodsFor360LearningExport()
    {
        $queryBuilder = $this->createQueryBuilder('tp');
        return $queryBuilder
            ->select('tp')
            ->innerJoin('tp.trainingPeriodYears', 'tpy')
            ->innerJoin('tpy.year', 'y')
            ->andWhere('y.isActive = true')
            ->andWhere('tp.inIgor = true')
            ->getQuery()
            ->getResult();
    }
}
