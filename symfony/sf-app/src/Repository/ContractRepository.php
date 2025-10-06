<?php

namespace App\Repository;

use App\Entity\Contract;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method Contract|null find($id, $lockMode = null, $lockVersion = null)
 * @method Contract|null findOneBy(array $criteria, array $orderBy = null)
 * @method Contract[]    findAll()
 * @method Contract[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ContractRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Contract::class);
    }

    public function getIgorUids()
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
        select id, igor_uid, amendment_contract_number from contract
        ";

        $stmt = $conn->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIdsInIgor(): array
    {
        $qb = $this->createQueryBuilder('a')
            ->select('a.id');

        return array_column($qb->getQuery()->getScalarResult(), 'id');
    }

    public function delete($ids)
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            update course set contract_id = null where contract_id in (" . implode(',', $ids) . ");
            delete from contract_line where contract_id in (" . implode(',', $ids) . ");
            delete from contract where id in (" . implode(',', $ids) . ");
        ";

        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();
    }

    public function getIdsInYpareo(): array
    {
        $qb = $this->createQueryBuilder('c');

        return $qb
            ->select('c.id')
            ->andWhere($qb->expr()->isNotNull('c.ypareoUid'))
            ->getQuery()
            ->getSingleColumnResult();
    }

    public function getYpareoUids()
    {
        $qb = $this->createQueryBuilder('c');

        return \array_column(
            $qb
                ->select('c.id, c.ypareoUid')
                ->andWhere($qb->expr()->isNotNull('c.ypareoUid'))
                ->getQuery()
                ->getArrayResult(),
            'id',
            'ypareoUid'
        );
    }
}
