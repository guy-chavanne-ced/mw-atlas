<?php

namespace App\Repository\Igor;

use App\Entity\Igor\ClassroomCategory;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ClassroomCategoryRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ClassroomCategory::class);
    }

    public function markToSync(): void
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = "
            update hp_object inner join classroom_category on hp_object.classroom_category_id = classroom_category.id
            set hp_object.to_sync=true
            where classroom_category.to_sync = true
        ";
        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();

        $sql = "
            update classroom_category
            set classroom_category.to_sync=false
            where classroom_category.to_sync = true
        ";
        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();
    }

    public function setToSync()
    {
        $this->createQueryBuilder('cc')
            ->update()->set('cc.toSync', ':true')
            ->where('cc.toSync = :false')
            ->setParameter('true', true)
            ->setParameter('false', false)
            ->getQuery()->execute();
    }

    public function setToSyncFromClassroom()
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            update classroom_category
            inner join classroom on classroom_category.id = classroom.classroom_category_id and classroom.to_sync = true
            set classroom_category.to_sync = true
            where classroom_category.to_sync = false;
        ";

        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();
    }

    public function classroomCategoriesToCreateInEdt()
    {
        $qb = $this->createQueryBuilder('cc')
            ->leftJoin('cc.classrooms', 'c')
            ->andWhere('c.inHp = :true')
            ->setParameter('true', true)
            ->andWhere('cc.inIgor = :true')
            ->setParameter('true', true)
            ->andWhere('cc.inHp = :false')
            ->setParameter('false', false)
        ;

        return $qb->getQuery()->getResult();
    }
}
