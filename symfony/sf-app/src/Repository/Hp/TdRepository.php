<?php

namespace App\Repository\Hp;

use App\Entity\Hp\Td;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\Persistence\ManagerRegistry;

class TdRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Td::class);
    }

    /**
     * @param Td $td
     * @return float|int|mixed|string|null
     * @throws NonUniqueResultException
     */
    public function isActive(Td $td): mixed
    {
        $queryBuilder = $this->createQueryBuilder('t');
        return $queryBuilder
            ->select('t')
            ->innerJoin('t.classGroupYears', 'cgy')
            ->innerJoin('cgy.year', 'y')
            ->where('t.id = :id')
            ->andWhere('y.isActive = true')
            ->setParameter('id', $td->getId())
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findTdsFor360LearningExport(): mixed
    {
        $queryBuilder = $this->createQueryBuilder('t');
        return $queryBuilder
            ->select('t')
            ->innerJoin('t.classGroupYears', 'cgy')
            ->innerJoin('cgy.year', 'y')
            ->andWhere('y.isActive = true')
            ->andWhere('t.inIgor = true')
            ->getQuery()
            ->getResult();
    }
}
