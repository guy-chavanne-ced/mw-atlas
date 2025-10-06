<?php

namespace App\Repository;

use App\Entity\ContractLine;
use App\Entity\Teacher;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method Teacher|null find($id, $lockMode = null, $lockVersion = null)
 * @method Teacher|null findOneBy(array $criteria, array $orderBy = null)
 * @method Teacher[]    findAll()
 * @method Teacher[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class TeacherRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Teacher::class);
    }

    public function findForHpSync(array $years)
    {
        $qb = $this->createQueryBuilder('teacher');
        $qb
            ->leftJoin('teacher.contracts', 'contract')
            ->leftJoin('contract.years', 'year')
            ->andWhere(
                $qb->expr()->orX(
                    $qb->expr()->isNull('contract'),
                    $qb->expr()->in('year', ':years')
                )
            )
            ->setParameter('years', $years);

        return $qb->getQuery()->getResult();
    }

    public function getIdsInIgor(): array
    {
        $qb = $this->createQueryBuilder('t')
            ->select('t.id')
            ->andWhere('t.inIgor = :true')
            ->setParameter('true', true);

        return array_column($qb->getQuery()->getScalarResult(), 'id');
    }

    public function markToSync(): void
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = "
            update hp_object inner join teacher on hp_object.teacher_id = teacher.id
            set hp_object.to_sync=true
            where teacher.to_sync = true
        ";
        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();

        $sql = "
            update teacher
            set teacher.to_sync=false
            where teacher.to_sync = true
        ";
        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();
    }

    public function markNotInIgor($ids): void
    {
        $qb = $this->createQueryBuilder('c');
        $qb->update()
            ->set('c.igorUid', ':igorUid')
            ->set('c.inIgor', ':inIgor')
            ->set('c.toSync', ':toSync')
            ->setParameter('igorUid', null)
            ->setParameter('inIgor', false)
            ->setParameter('toSync', true)
            ->where('c.id in (:ids)')
            ->setParameter('ids', $ids)
            ->getQuery()->execute();
    }


    public function markNotInYpareo(array $ids): void
    {
        $qb = $this->createQueryBuilder('c');

        $qb->update()
            ->set('c.ypareoUid', ':ypareoUid')
            ->set('c.inYpareo', ':inYpareo')
            ->set('c.toSync', ':toSync')
            ->setParameter('ypareoUid', null)
            ->setParameter('inYpareo', false)
            ->setParameter('toSync', true)
            ->where('c.id in (:ids)')
            ->setParameter('ids', $ids)
            ->getQuery()
            ->execute()
        ;
    }

    public function getIgorUids(): array
    {
        $qb = $this->createQueryBuilder('t');

        return \array_column(
            $qb
                ->select('t.id', 't.igorUid')
                ->andWhere($qb->expr()->isNotNull('t.igorUid'))
                ->andWhere($qb->expr()->eq('t.inIgor', ':inIgor'))
                ->setParameter('inIgor', true)
                ->getQuery()
                ->getArrayResult(),
            'id',
            'igorUid'
        );
    }

    public function getIds(): array
    {
        $qb = $this->createQueryBuilder('t');

        return \array_column(
            $qb
                ->select('t.id')
                ->andWhere($qb->expr()->isNotNull('t.igorUid'))
                ->andWhere($qb->expr()->eq('t.inIgor', ':inIgor'))
                ->setParameter('inIgor', true)
                ->getQuery()
                ->getArrayResult(),
            'id',
            'id'
        );
    }

    public function getYpareoUids()
    {
        $qb = $this->createQueryBuilder('t');

        return \array_column(
            $qb
                ->select('t.id, t.ypareoUid')
                ->andWhere($qb->expr()->isNotNull('t.ypareoUid'))
                ->getQuery()
                ->getArrayResult(),
            'id',
            'ypareoUid'
        );
    }

    public function setToSync()
    {
        $this->createQueryBuilder('t')
            ->update()->set('t.toSync', ':true')
            ->where('t.toSync = :false')
            ->setParameter('true', true)
            ->setParameter('false', false)
            ->getQuery()->execute();
    }

    public function teachersToCreateInEdtNoLimit()
    {
        $qb = $this->createQueryBuilder('t')
            ->andWhere('t.inIgor = :true')
            ->setParameter('true', true)
            ->andWhere('t.inHp = :false')
            ->setParameter('false', false);

        return $qb->getQuery()->getResult();
    }

    public function teachersToUpdateInEdtNoLimit()
    {
        $qb = $this->createQueryBuilder('t')
            ->andWhere('t.inIgor = :true')
            ->andWhere('t.inHp = :true')
            ->andWhere('t.toSync = :true')
            ->setParameter('true', true);

        return $qb->getQuery()->getResult();
    }


    public function getIdsInYpareo(): array
    {
        $qb = $this->createQueryBuilder('t');

        return $qb
            ->select('t.id')
            ->andWhere($qb->expr()->isNotNull('t.ypareoUid'))
            ->andWhere($qb->expr()->eq('t.inYpareo', ':inYpareo'))
            ->setParameter('inYpareo', true)
            ->getQuery()
            ->getSingleColumnResult()
        ;
    }

    public function getIdTeachersByEmail(string $email): ?int
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = "SELECT id FROM teacher WHERE professional_email = :email LIMIT 1";
        $stmt = $conn->prepare($sql);
        $result = $stmt->executeQuery(['email' => $email]);

        $row = $result->fetchAssociative();

        return $row ? (int) $row['id'] : null;
    }

    public function findTeachersFor360LearningExport()
    {
        $standardContracts = ['CDI', 'CDD', 'CDII', 'CDJ', 'CDU', 'CI', 'TI'];

        $queryBuilder = $this->createQueryBuilder('t');
        return $queryBuilder
            ->select('t')
            ->join('t.contracts', 'c')
            ->join('c.years', 'y')
            ->andWhere('y.isActive = true')
            ->andWhere('c.standardContract IN (:standardContracts)')
            ->setParameter('standardContracts', $standardContracts)
            ->getQuery()
            ->getResult();
    }

    public function inYear($idTeacher): bool
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = "
        SELECT 1
        FROM teacher t
        JOIN contract c ON t.id = c.teacher_id
        JOIN contract_year cy ON c.id = cy.contract_id
        JOIN year y ON cy.year_id = y.id
        WHERE NOW() >= y.start_at
          AND t.id = :id
        LIMIT 1;
    ";

        $stmt = $conn->prepare($sql);
        $stmt->bindValue('id', $idTeacher);

        return (bool) $stmt->executeQuery()->fetchOne();
    }


    public function findClassGroupForTeacher($idTeacher): array
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = "SELECT DISTINCT
            lp.learning360_uid AS Uid_Promotion,
            lt.learning360_uid AS Uid_Td,
            st.learning360_uid AS Uid_SchoolTeacher
        FROM teacher t
                 JOIN teacher_class_group tcg ON t.id = tcg.teacher_id
                 JOIN year y ON tcg.year_id = y.id
                 LEFT JOIN class_group cg ON tcg.class_group_id = cg.id
                 LEFT JOIN learning360_object lp ON cg.id = lp.promotion_id AND lp.type = 'Promotion'
                 LEFT JOIN learning360_object lt ON cg.id = lt.td_id AND lt.type = 'Td'
                LEFT JOIN action_production ap ON cg.actionProduction_id = ap.id
                 LEFT JOIN training_period tp ON ap.training_period_id = tp.id
                 LEFT JOIN region r ON  tp.region_id = r.campus_id
                 LEFT JOIN school s ON s.region_id = r.id 
                 LEFT JOIN learning360_object st ON s.id = st.school_id AND st.type = 'SchoolTeacher'
        WHERE t.id = :id
          AND y.start_at <= NOW()
          AND y.stop_at >= NOW();";

        $stmt = $conn->prepare($sql);
        $stmt->bindValue('id', $idTeacher);

        return $stmt->executeQuery()->fetchAllAssociative();
    }

    public function getCustomFieldsData(Teacher $teacher)
    {
        return $this->getEntityManager()
            ->createQueryBuilder()
            ->select('cl', 'c', 'b')
            ->from(ContractLine::class, 'cl')
            ->join('cl.contract', 'c')
            ->join('cl.brand', 'b')
            ->where('c.teacher = :teacher')
            ->orderBy('c.createdAt', 'DESC')
            ->setParameter('teacher', $teacher)
            ->setMaxResults(1)
            ->getQuery()
            ->getArrayResult();
    }
}
