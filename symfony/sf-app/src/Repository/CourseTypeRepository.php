<?php

namespace App\Repository;

use App\Entity\CourseType;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method CourseType|null find($id, $lockMode = null, $lockVersion = null)
 * @method CourseType|null findOneBy(array $criteria, array $orderBy = null)
 * @method CourseType[]    findAll()
 * @method CourseType[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class CourseTypeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CourseType::class);
    }

    public function getIdsInYpareo(): array
    {
        $qb = $this->createQueryBuilder('ct');

        return $qb
            ->select('ct.id')
            ->andWhere($qb->expr()->isNotNull('ct.ypareoUid'))
            ->getQuery()
            ->getSingleColumnResult();
    }

    public function getYpareoUids()
    {
        $qb = $this->createQueryBuilder('ct');

        return \array_column(
            $qb
                ->select('ct.id, ct.ypareoUid')
                ->andWhere($qb->expr()->isNotNull('ct.ypareoUid'))
                ->getQuery()
                ->getArrayResult(),
            'id',
            'ypareoUid'
        );
    }
}
