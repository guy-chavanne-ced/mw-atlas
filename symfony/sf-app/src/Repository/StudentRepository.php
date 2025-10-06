<?php

namespace App\Repository;

use App\Entity\Igor\Registration;
use App\Entity\Student;
use App\Entity\Year;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\Persistence\ManagerRegistry;

/**
 * StudentRepository
 */
class StudentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Student::class);
    }

    public function markToSync(): void
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = "
            update hp_object inner join student on hp_object.student_id = student.id
            set hp_object.to_sync=true
            where student.to_sync = true;
        ";
        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();

        $sql = "
            update student
            set student.to_sync=false
            where student.to_sync = true;
        ";
        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();
    }

    public function findForHpRegistrationSync(Year $year)
    {
        $qb = $this->createQueryBuilder('student')
            ->innerJoin('student.hpObjects', 'hpObject')
            ->innerJoin('hpObject.year', 'year')
            ->andWhere('hpObject.registrationToSync = 1')
            ->andWhere('year = :year')
            ->setParameter('year', $year);

        return $qb->getQuery()->getResult();
    }

    public function findForHpSync(Year $year)
    {
        $qb = $this->createQueryBuilder('student')
            ->innerJoin('student.registrations', 'registration')
            ->innerJoin('registration.years', 'year')
            ->andWhere('year = :year')
            ->setParameter('year', $year);

        return $qb->getQuery()->getResult();
    }

    public function getIdsInIgor(): array
    {
        $qb = $this->createQueryBuilder('s')
            ->select('s.id')
            ->andWhere('s.inIgor = :true')
            ->setParameter('true', true);

        return array_column($qb->getQuery()->getScalarResult(), 'id');
    }

    public function markNotInIgor($ids): void
    {
        $this->createQueryBuilder('s')
            ->update()
            ->set('s.inIgor', ':false')
            ->setParameter('false', false)
            ->where('s.id in (:ids)')
            ->setParameter('ids', $ids)
            ->getQuery()->execute();
    }

    public function setToSync()
    {
        $this->createQueryBuilder('s')
            ->update()->set('s.toSync', ':true')
            ->where('s.toSync = :false')
            ->setParameter('true', true)
            ->setParameter('false', false)
            ->getQuery()->execute();
    }

    public function studentsToCreateInEdt()
    {
        $qb = $this->createQueryBuilder('s')
            ->andWhere('s.inIgor = :true')
            ->setParameter('true', true)
            ->andWhere('s.inHp = :false')
            ->setParameter('false', false);

        return $qb->setMaxResults(50)->getQuery()->getResult();
    }

    public function studentsToCreateInEdtNoLimit()
    {
        $qb = $this->createQueryBuilder('s')
            ->andWhere('s.inIgor = :true')
            ->setParameter('true', true)
            ->andWhere('s.inHp = :false')
            ->setParameter('false', false);

        return $qb->getQuery()->getResult();
    }

    public function studentsToUpdateInEdt()
    {
        $qb = $this->createQueryBuilder('s')
            ->andWhere('s.inIgor = :true')
            ->andWhere('s.inHp = :true')
            ->andWhere('s.toSync = :true')
            ->setParameter('true', true);

        return $qb->setMaxResults(25)->getQuery()->getResult();
    }

    public function studentsToUpdateInEdtNoLimit()
    {
        $qb = $this->createQueryBuilder('s')
            ->andWhere('s.inIgor = :true')
            ->andWhere('s.inHp = :true')
            ->andWhere('s.toSync = :true')
            ->setParameter('true', true);

        return $qb->getQuery()->getResult();
    }

    public function getGroups($studentId)
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
        SELECT class_group.igor_uid
        FROM student
        JOIN registration ON student.id = registration.student_id
        JOIN class_group ON class_group.id = registration.classgroup_id
        JOIN class_group_year ON class_group_year.class_group_id = class_group.id
        JOIN year ON year.id = class_group_year.year_id
        WHERE year.name = '2425' AND student.id = :studentId
    ";

        $stmt = $conn->prepare($sql);
        $result = $stmt->executeQuery(['studentId' => $studentId]);

        // Récupère uniquement les valeurs de igor_uid
        return array_column($result->fetchAllAssociative(), 'igor_uid');
    }

    /**
     * @param Student $student
     * @return Registration|null
     * @throws NonUniqueResultException
     */
    public function findOldestCurrentRegistration(Student $student): ?Registration
    {
        return $this->getEntityManager()
            ->createQueryBuilder()
            ->select('r')
            ->from(Registration::class, 'r')
            ->where('r.student = :student')
            ->andWhere('r.startAt <= :now')
            ->andWhere('r.stopAt >= :now')
            ->orderBy('r.createdAt', 'ASC')
            ->setParameter('student', $student)
            ->setParameter('now', new \DateTime())
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }


    public function findValidRegistrationForStudent($idStudent): array
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = "
SELECT DISTINCT
    lp.learning360_uid AS Uid_Promotion,
    lt.learning360_uid AS Uid_Td,
    ltp.learning360_uid AS Uid_TrainingPeriod,
    ls.learning360_uid AS Uid_School
FROM registration r
         JOIN class_group cg ON r.classgroup_id = cg.id
         LEFT JOIN learning360_object lp ON cg.id = lp.promotion_id AND lp.type = 'Promotion'
         LEFT JOIN learning360_object lt ON cg.id = lt.td_id AND lt.type = 'Td'
         LEFT JOIN action_production ap ON cg.actionProduction_id = ap.id
         LEFT JOIN training_period tp ON ap.training_period_id = tp.id
         LEFT JOIN learning360_object ltp ON tp.id = ltp.training_period_id AND ltp.type = 'TrainingPeriod'
         LEFT JOIN region rg ON tp.region_id = rg.id
         LEFT JOIN school s ON s.region_id = rg.id
         LEFT JOIN learning360_object ls ON ls.school_id = s.id AND ls.type = 'School'
WHERE r.student_id = :id
  AND NOW() > r.start_at - INTERVAL 7 DAY
  AND NOW() < r.stop_at + INTERVAL 60 DAY;
";

        $stmt = $conn->prepare($sql);
        $stmt->bindValue('id', $idStudent);

        return $stmt->executeQuery()->fetchAllAssociative();
    }

    public function findStudentsFor360LearningExport()
    {
        $queryBuilder = $this->createQueryBuilder('s');
        return $queryBuilder
            ->select('s')
            ->join('s.registrations', 'r')
            ->join('r.years', 'y')
            ->andWhere('y.isActive = true')
            ->getQuery()
            ->getResult();
    }

    public function inYear($idStudent)
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = "
        SELECT 1
        FROM student s
        JOIN registration r ON s.id = r.student_id
        JOIN registration_year ry ON r.id = ry.registration_id
        JOIN year y ON ry.year_id = y.id
        WHERE NOW() > y.start_at - INTERVAL 7 DAY
          AND s.id = :id
        LIMIT 1;
    ";

        $stmt = $conn->prepare($sql);
        $stmt->bindValue('id', $idStudent);

        return $stmt->executeQuery()->fetchOne();
    }

    public function getCustomFieldsData(Student $student): ?array
    {
        return $this->getEntityManager()
            ->createQueryBuilder()
            ->select('r', 'cg', 'ap', 'tp', 'brand', 'region')
            ->from(Registration::class, 'r')
            ->join('r.classgroup', 'cg')
            ->join('cg.actionProduction', 'ap')
            ->join('ap.trainingPeriod', 'tp')
            ->join('tp.brand', 'brand')
            ->join('tp.region', 'region')
            ->where('r.student = :student')
            ->orderBy('r.createdAt', 'DESC')
            ->setParameter('student', $student)
            ->setMaxResults(1)
            ->getQuery()
            ->getArrayResult();
    }
}
