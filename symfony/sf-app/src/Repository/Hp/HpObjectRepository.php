<?php

namespace App\Repository\Hp;

use App\Entity\Hp\HpObject;
use App\Entity\Year;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * HpObjectRepository
 */
class HpObjectRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, HpObject::class);
    }

    public function markToSync($classname, Year $year)
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = "
            update hp_object 
            set to_sync = 1
            where hp_object." . $classname . "_id is not null and year_id = " . $year->getId() . ";
        ";

        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();
    }

    public function getTeachersHpUids(Year $year)
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
        select teacher_id as id, hp_uid from hp_object where teacher_id is not null and year_id = {$year->getId()}
        ";

        $stmt = $conn->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getPromotionsHpUids(Year $year)
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
        select promotion_id as id, hp_uid from hp_object where promotion_id is not null and year_id = {$year->getId()}
        ";

        $stmt = $conn->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getTdsHpUids(Year $year)
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
        select td_id as id, hp_uid from hp_object where td_id is not null and year_id = {$year->getId()}
        ";

        $stmt = $conn->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getClassroomsHpUids(Year $year)
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
        select classroom_id as id, hp_uid from hp_object where classroom_id is not null and year_id = {$year->getId()}
        ";

        $stmt = $conn->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }
}
