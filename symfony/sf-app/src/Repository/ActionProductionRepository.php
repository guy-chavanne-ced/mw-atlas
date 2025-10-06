<?php

namespace App\Repository;

use App\Entity\ActionProduction;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method ActionProduction|null find($id, $lockMode = null, $lockVersion = null)
 * @method ActionProduction|null findOneBy(array $criteria, array $orderBy = null)
 * @method ActionProduction[]    findAll()
 * @method ActionProduction[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ActionProductionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ActionProduction::class);
    }

    public function getIgorCodes($withLyon = true)
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            select 
                action_production.id, 
                action_production.action_production_code 
            from action_production
        ";

        if (!$withLyon) {
            $sql .= '
            inner join campus on action_production.campus_id = campus.id
            where campus.igor_name <> "UPIL";';
        }

        $stmt = $conn->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIdsInIgor(): array
    {
        $qb = $this->createQueryBuilder('a')
            ->select('a.id')
            ->andWhere('a.inIgor = :true')
            ->setParameter('true', true);

        return array_column($qb->getQuery()->getScalarResult(), 'id');
    }

    public function markNotInIgor($ids): void
    {
        $qb = $this->createQueryBuilder('a');
        $qb->update()
            ->set('a.inIgor', ':false')
            ->setParameter('false', false)
            ->set('a.igorStatus', ':igorStatus')
            ->setParameter('igorStatus', 'Supprimé')
            ->where('a.id in (:ids)')
            ->setParameter('ids', $ids)
            ->getQuery()->execute();
    }

    public function getActionProductionCodes()
    {
        $qb = $this->createQueryBuilder('ap');

        return \array_column(
            $qb
                ->select('ap.id, ap.actionProductionCode')
                ->andWhere($qb->expr()->isNotNull('ap.igorUid'))
                ->andWhere($qb->expr()->eq('ap.inIgor', ':inIgor'))
                ->setParameter('inIgor', true)
                ->getQuery()
                ->getArrayResult(),
            'id',
            'actionProductionCode'
        );
    }
}
