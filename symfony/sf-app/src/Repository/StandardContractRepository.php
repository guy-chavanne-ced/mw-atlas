<?php

namespace App\Repository;

use App\Entity\StandardContract;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method StandardContract|null find($id, $lockMode = null, $lockVersion = null)
 * @method StandardContract|null findOneBy(array $criteria, array $orderBy = null)
 * @method StandardContract[]    findAll()
 * @method StandardContract[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class StandardContractRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, StandardContract::class);
    }

    public function getIdsInYpareo(): array
    {
        $qb = $this->createQueryBuilder('sc');

        return $qb
            ->select('sc.id')
            ->andWhere($qb->expr()->isNotNull('sc.ypareoUid'))
            ->getQuery()
            ->getSingleColumnResult()
        ;
    }

    public function getIdsIndexedByLabel(): array
    {
        $qb = $this->createQueryBuilder('cs');

        return \array_column(
            $qb
                ->getQuery()
                ->getArrayResult(),
            'id',
            'label'
        );
    }
}
