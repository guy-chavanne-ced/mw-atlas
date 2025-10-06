<?php

namespace App\Repository\Igor;

use App\Entity\Year;
use Doctrine\ORM\EntityRepository;

/**
 * CourseModuleRepository
 */
class CourseModuleRepository extends EntityRepository
{
    public function setToSync()
    {
        $this->createQueryBuilder('c')
            ->update()->set('c.toSync', ':true')
            ->where('c.toSync = :false')
            ->setParameter('true', true)
            ->setParameter('false', false)
            ->getQuery()->execute();
    }

    public function getHpUids(Year $year)
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
        select id, hp_uid from course_module where year_id = {$year->getId()}
        ";

        $stmt = $conn->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function modulesToCreateInEdt()
    {
        $qb = $this->createQueryBuilder('m')
            ->andWhere('m.inIgor = :true')
            ->setParameter('true', true)
            ->andWhere('m.UidHp IS NULL')
            ->andWhere('m.inHp = :false')
            ->setParameter('false', false);

        return $qb->getQuery()->getResult();
    }

    public function modulesToUpdateInEdt()
    {
        $qb = $this->createQueryBuilder('m')
            ->andWhere('m.inHp = :true')
            ->andWhere('m.UidHp IS NOT NULL')
            ->andWhere('m.inIgor = :true')
            ->andWhere('m.toSync = :true')
            ->setParameter('true', true);

        return $qb->getQuery()->getResult();
    }
}
