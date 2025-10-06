<?php

namespace App\Repository;

use App\Entity\ContractStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method ContractStatus|null find($id, $lockMode = null, $lockVersion = null)
 * @method ContractStatus|null findOneBy(array $criteria, array $orderBy = null)
 * @method ContractStatus[]    findAll()
 * @method ContractStatus[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ContractStatusRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ContractStatus::class);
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
