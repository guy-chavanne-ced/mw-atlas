<?php

namespace App\Repository;

use App\Entity\Year;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Year>
 *
 * @method Year|null find($id, $lockMode = null, $lockVersion = null)
 * @method Year|null findOneBy(array $criteria, array $orderBy = null)
 * @method Year[]    findAll()
 * @method Year[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class YearRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Year::class);
    }

    public function getFirstActiveYear(): ?Year
    {
        return $this->createQueryBuilder('y')
            ->andWhere('y.isActive = 1')
            ->orderBy('y.startAt', 'asc')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function getLastActiveYear(): ?Year
    {
        return $this->createQueryBuilder('y')
            ->andWhere('y.isActive = 1')
            ->orderBy('y.startAt', 'desc')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function getActiveIds(): array
    {
        $qb = $this->createQueryBuilder('y');

        return \array_column(
            $qb
                ->select('y.id')
                ->andWhere($qb->expr()->eq('y.isActive', ':active'))
                ->setParameter('active', true)
                ->getQuery()
                ->getArrayResult(),
            'id',
            'id'
        );
    }
}
