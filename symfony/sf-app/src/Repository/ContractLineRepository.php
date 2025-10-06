<?php

namespace App\Repository;

use App\Entity\ContractLine;
use App\Entity\Igor\Course;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Common\Collections\Order;
use Doctrine\ORM\Query\Expr\Join;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method ContractLine|null find($id, $lockMode = null, $lockVersion = null)
 * @method ContractLine|null findOneBy(array $criteria, array $orderBy = null)
 * @method ContractLine[]    findAll()
 * @method ContractLine[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ContractLineRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ContractLine::class);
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
            delete from contract_line where id in (" . implode(',', $ids) . ");
        ";

        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();
    }

    public function getIdsInYpareo(): array
    {
        $qb = $this->createQueryBuilder('cl');

        return $qb
            ->select('cl.id')
            ->andWhere($qb->expr()->isNotNull('cl.ypareoUid'))
            ->getQuery()
            ->getSingleColumnResult();
    }

    /**
     * @return ContractLine[]
     */
    public function getContractLines(Course $course): array
    {
        $qb = $this->createQueryBuilder('cl');
        $actionProduction = $course->getPromotion()?->getActionProduction()
            ?? $course->getTd()?->getActionProduction();

        return $qb
            ->innerJoin('cl.contract', 'c')
            ->innerJoin('cl.courseType', 'ct')
            ->andWhere($qb->expr()->eq('c.teacher', ':teacher'))
            ->andWhere($qb->expr()->gte(':startAt', 'c.startAt'))
            ->andWhere($qb->expr()->lte(':stopAt', 'c.stopAt'))
            ->andWhere($qb->expr()->eq('ct.name', ':activityCode'))
            ->andWhere($qb->expr()->eq('cl.actionProduction', ':actionProduction'))
            ->setParameter('teacher', $course->getTeacher())
            ->setParameter('startAt', $course->getStartAt())
            ->setParameter('stopAt', $course->getStopAt())
            ->setParameter('activityCode', $course->getActivityType())
            ->setParameter('actionProduction', $actionProduction)
            ->getQuery()
            ->getResult();
    }

    public function getCourseIdsWithContractLineIds(): array
    {
        $qb = $this->createQueryBuilder('cl');

        return $qb
            ->select('co.id AS course_id, cl.id AS contract_line_id')
            ->innerJoin('cl.actionProduction', 'ap')
            ->innerJoin('cl.courseType', 'ct')
            ->innerJoin('cl.contract', 'c')
            ->innerJoin(Course::class, 'co', Join::WITH, $qb->expr()->andX(
                $qb->expr()->eq('co.activityType', 'ct.name'),
                $qb->expr()->gte('co.startAt', 'c.startAt'),
                $qb->expr()->lte('co.stopAt', 'c.stopAt'),
                $qb->expr()->eq('co.teacher', 'c.teacher'),
            ))
            ->leftJoin('co.Td', 'td', Join::WITH, 'td.actionProduction = cl.actionProduction AND co.Promotion IS NULL')
            ->leftJoin('co.Promotion', 'p', Join::WITH, 'p.actionProduction = cl.actionProduction AND co.Td IS NULL')
            ->andWhere($qb->expr()->isNotNull('cl.ypareoUid'))
            ->andWhere($qb->expr()->orX(
                $qb->expr()->andX($qb->expr()->isNotNull('td.id'), $qb->expr()->isNull('p.id')),
                $qb->expr()->andX($qb->expr()->isNull('td.id'), $qb->expr()->isNotNull('p.id')),
            ))
            ->addOrderBy('co.id', Order::Ascending->value)
            ->addOrderBy('cl.id', Order::Ascending->value)
            ->getQuery()
            ->getArrayResult();
    }
}
