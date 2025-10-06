<?php

namespace App\Repository\Igor;

use App\Entity\Igor\ClassGroup;
use App\Entity\Year;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * ClassGroupRepository
 */
class ClassGroupRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ClassGroup::class);
    }

    public function markToSync(): void
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = "
            update hp_object
            inner join class_group on hp_object.promotion_id = class_group.id
                or hp_object.td_id = class_group.id
            set hp_object.to_sync=true
            where class_group.to_sync = true
        ";
        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();

        $sql = "
            update class_group
            set class_group.to_sync=false
            where class_group.to_sync = true
        ";
        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();
    }

    public function findForHpSync(Year $year, $type)
    {
        $qb = $this->createQueryBuilder('classgroup')
                   ->innerJoin('classgroup.years', 'year')
                   ->andWhere('year = :year')
                   ->setParameter('year', $year)
                   ->andWhere('classgroup INSTANCE OF :type')
                   ->setParameter('type', $type);

        return $qb->getQuery()->getResult();
    }

    public function markToHpSyncFromApLinks($apLinksIds)
    {
        if (empty($apLinksIds)) {
            return;
        }
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            update class_group
            inner join ap_link on ap_link.shared_ap_id = class_group.actionProduction_id
            set to_sync=true
            where ap_link.id in (" . implode(', ', $apLinksIds) . ")        
        ";

        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();
    }

    public function getForGeneratedWeekImport($data)
    {
        $qb = $this->createQueryBuilder('g')
                   ->leftJoin('g.actionProduction', 'ap')
                   ->andWhere('ap.inIgor = 1')
                   ->andWhere('ap.actionProductionCode = :apCode')
                   ->setParameter('apCode', $data['apCode'])
                   ->andWhere('g.groupNumber = :groupNumber')
                   ->setParameter('groupNumber', $data['groupNumber']);

        return $qb->getQuery()->getOneOrNullResult();
    }

    public function getIdsInIgor($type): array
    {
        $qb = $this->createQueryBuilder('c')
                   ->select('c.id')
                   ->andWhere('c.inIgor = :true')
                   ->setParameter('true', true)
                   ->andWhere('c INSTANCE OF :type')
                   ->setParameter('type', $type);

        return array_column($qb->getQuery()->getScalarResult(), 'id');
    }

    public function markNotInIgor($ids): void
    {
        $qb = $this->createQueryBuilder('c');
        $qb->update()->set('c.inIgor', ':false')
           ->setParameter('false', false)
           ->where('c.id in (:ids)')
           ->setParameter('ids', $ids)
           ->getQuery()->execute();
    }

    public function getIgorUids()
    {
        $qb = $this->createQueryBuilder('cg');

        return \array_column(
            $qb
                ->select('cg.id', 'cg.igorUid')
                ->andWhere($qb->expr()->isNotNull('cg.igorUid'))
                ->andWhere($qb->expr()->eq('cg.inIgor', ':inIgor'))
                ->setParameter('inIgor', true)
                ->getQuery()
                ->getArrayResult(),
            'id',
            'igorUid'
        );
    }

    public function getIds()
    {
        $qb = $this->createQueryBuilder('cg');

        return \array_column(
            $qb
                ->select('cg.id')
                ->andWhere($qb->expr()->isNotNull('cg.igorUid'))
                ->andWhere($qb->expr()->eq('cg.inIgor', ':inIgor'))
                ->setParameter('inIgor', true)
                ->getQuery()
                ->getArrayResult(),
            'id',
            'id'
        );
    }
}
