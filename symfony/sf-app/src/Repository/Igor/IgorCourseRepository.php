<?php

namespace App\Repository\Igor;

use App\Entity\Igor\IgorCourse;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<IgorCourse>
 *
 * @method IgorCourse|null find($id, $lockMode = null, $lockVersion = null)
 * @method IgorCourse|null findOneBy(array $criteria, array $orderBy = null)
 * @method IgorCourse[]    findAll()
 * @method IgorCourse[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class IgorCourseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, IgorCourse::class);
    }

    public function getIdsInIgor($startAt = null, $stopAt = null): array
    {
        $qb = $this->createQueryBuilder('crs')
            ->select('crs.id');

        $startAt && $stopAt
        && $qb
            ->andWhere('crs.startAt >= :startAt')
            ->andWhere('crs.stopAt < :stopAt')
            ->setParameter('startAt', $startAt)
            ->setParameter('stopAt', $stopAt);

        return array_column($qb->getQuery()->getScalarResult(), 'id');
    }

    public function delete($ids)
    {
        if (empty($ids)) {
            return;
        }
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            delete from igor_course where id in (" . implode(',', $ids) . ");
        ";

        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();
    }
}
