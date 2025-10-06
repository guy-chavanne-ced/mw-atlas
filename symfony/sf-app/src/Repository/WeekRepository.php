<?php

namespace App\Repository;

use App\Entity\Week;
use App\Entity\Year;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Week>
 *
 * @method Week|null find($id, $lockMode = null, $lockVersion = null)
 * @method Week|null findOneBy(array $criteria, array $orderBy = null)
 * @method Week[]    findAll()
 * @method Week[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class WeekRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Week::class);
    }

    public function findForImport($data)
    {
        return $this->createQueryBuilder('w')
            ->andWhere('w.startAt = :startAt')
            ->setParameter('startAt', $data['startAt'])
            ->andWhere('w.stopAt = :stopAt')
            ->setParameter('stopAt', $data['stopAt'])
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function getFirstWeek(Year $year): ?Week
    {
        return $this->createQueryBuilder('w')
            ->andWhere('w.year = :year')
            ->setParameter('year', $year)
            ->orderBy('w.startAt', 'ASC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
