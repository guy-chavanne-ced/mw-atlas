<?php

namespace App\Repository\Igor;

use App\Entity\Igor\Classroom;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ClassroomRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Classroom::class);
    }

    public function markToSync(): void
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = "
            update hp_object inner join classroom on hp_object.classroom_id = classroom.id
            set hp_object.to_sync=true
            where classroom.to_sync = true
        ";
        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();

        $sql = "
            update classroom
            set classroom.to_sync=false
            where classroom.to_sync = true
        ";
        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();
    }

    public function setToSync()
    {
        $this->createQueryBuilder('c')
            ->update()->set('c.toSync', ':true')
            ->where('c.toSync = :false')
            ->setParameter('true', true)
            ->setParameter('false', false)
            ->getQuery()->execute();
    }

    public function getIdsInIgor(): array
    {
        $qb = $this->createQueryBuilder('c')
            ->select('c.id')
            ->andWhere('c.inIgor = :true')
            ->setParameter('true', true);

        return array_column($qb->getQuery()->getScalarResult(), 'id');
    }

    public function markNotInIgor($ids): void
    {
        $this->createQueryBuilder('clas')
            ->update()
            ->set('clas.inIgor', ':false')
            ->setParameter('false', false)
            ->where('clas.id in (:ids)')
            ->setParameter('ids', $ids)
            ->getQuery()->execute();
    }
}
