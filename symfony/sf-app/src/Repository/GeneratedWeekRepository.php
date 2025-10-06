<?php

namespace App\Repository;

use App\Entity\GeneratedWeek;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<GeneratedWeek>
 *
 * @method GeneratedWeek|null find($id, $lockMode = null, $lockVersion = null)
 * @method GeneratedWeek|null findOneBy(array $criteria, array $orderBy = null)
 * @method GeneratedWeek[]    findAll()
 * @method GeneratedWeek[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class GeneratedWeekRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, GeneratedWeek::class);
    }

    public function findForImport($data): ?GeneratedWeek
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.classGroup = :classGroup')
            ->setParameter('classGroup', $data['classGroup'])
            ->andWhere('s.week = :week')
            ->setParameter('week', $data['week'])
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function getIdsInIgor($startAt, $stopAt): array
    {
        $qb = $this->createQueryBuilder('s')
            ->select('s.id')
            ->join('s.week', 'w')
            ->andWhere('w.startAt >= :startAt')
            ->andWhere('w.stopAt <= :stopAt')
            ->setParameter('startAt', $startAt)
            ->setParameter('stopAt', $stopAt);
        return array_column($qb->getQuery()->getScalarResult(), 'id');
    }

    public function delete($ids): void
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            delete from generated_week where id in (" . implode(',', $ids) . ");
        ";

        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();
    }
}
