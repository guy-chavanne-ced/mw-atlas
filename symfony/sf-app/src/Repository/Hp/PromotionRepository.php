<?php

namespace App\Repository\Hp;

use App\Entity\Hp\Promotion;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\Persistence\ManagerRegistry;

class PromotionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Promotion::class);
    }

    /**
     * @param Promotion $promotion
     * @return float|int|mixed|string|null
     * @throws NonUniqueResultException
     */
    public function isActive(Promotion $promotion): mixed
    {
        $queryBuilder = $this->createQueryBuilder('p');
        return $queryBuilder
            ->select('p')
            ->innerJoin('p.classGroupYears', 'cgy')
            ->innerJoin('cgy.year', 'y')
            ->where('p.id = :id')
            ->andWhere('y.isActive = true')
            ->setParameter('id', $promotion->getId())
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findPromotionsFor360LearningExport(): mixed
    {
        $queryBuilder = $this->createQueryBuilder('p');
        return $queryBuilder
            ->select('p')
            ->innerJoin('p.classGroupYears', 'cgy')
            ->innerJoin('cgy.year', 'y')
            ->andWhere('y.isActive = true')
            ->andWhere('p.inIgor = true')
            ->getQuery()
            ->getResult();
    }
}
