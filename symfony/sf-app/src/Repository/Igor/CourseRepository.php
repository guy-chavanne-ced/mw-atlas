<?php

namespace App\Repository\Igor;

use App\Entity\AccountingEstablishment;
use App\Entity\ActionProduction;
use App\Entity\Hp\Promotion;
use App\Entity\Igor\ClassGroup;
use App\Entity\Igor\Course;
use App\Entity\PaymentExport;
use App\Entity\PaymentItemCourse;
use App\Entity\PaymentPeriod;
use App\Entity\RoleSchoolUser;
use App\Entity\School;
use App\Entity\SchoolEstablishment;
use App\Entity\Teacher;
use App\Entity\Year;
use App\Enum\StandardContractEnum;
use App\Enum\TeamsStatusEnum;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Common\Collections\Order;
use Doctrine\ORM\Query;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * @extends ServiceEntityRepository<Course>
 *
 * @method Course|null find($id, $lockMode = null, $lockVersion = null)
 * @method Course|null findOneBy(array $criteria, array $orderBy = null)
 * @method Course[]    findAll()
 * @method Course[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class CourseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Course::class);
    }

    public function getCourseWithError($parameters)
    {
        [
            'start' => $start,
            'stop' => $stop,
            'campuses' => $campuses,
            'brand' => $brands,
            'aps' => $aps,
        ] = $parameters;


        $qb = $this->createQueryBuilder('crs')
            ->setMaxResults(250)
            ->join('crs.courseErrors', 'courseError');

        if ($start && $stop) {
            $qb
                ->andWhere('crs.startAt >= :start')
                ->andWhere('crs.stopAt < :stop')
                ->setParameter('start', $start)
                ->setParameter('stop', $stop);
        }

        $qb
            ->leftJoin(
                ClassGroup::class,
                'grp',
                'WITH',
                'crs.Promotion = grp.id OR crs.Td = grp.id'
            );

        if ($aps) {
            $qb
                ->join(
                    ActionProduction::class,
                    'ap',
                    'WITH',
                    'grp.actionProduction = ap.id'
                )
                ->andWhere('ap.id in (:aps)')
                ->setParameter('aps', $aps);
        }

        if ($campuses) {
            $qb
                ->join('grp.campus', 'cam')
                ->andWhere('cam.id in (:campuses)')
                ->setParameter('campuses', $campuses);
        }

        if ($brands) {
            $qb
                ->join('grp.brand', 'bra')
                ->andWhere('bra.id in (:brands)')
                ->setParameter('brands', $brands);
        }

        return $qb->getQuery()->getResult();
    }

    public function getCourseByError($id)
    {
        $function = 'getCourseByError' . $id;
        return $this->$function($id);
    }

    private function getCourseByError1($id)
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT distinct " . $id . " as error, course.id as course FROM course
            INNER JOIN log_course_hp_sync
                ON course.id = log_course_hp_sync.course_id
            INNER JOIN log_course_igor_sync
                ON log_course_hp_sync.id = log_course_igor_sync.log_course_hp_sync_id
            WHERE response LIKE 
                '%Le cours est programm% apr%s la fin de l%action de production.%'
            AND course.hp_uid IS NOT NULL;
        ";

        $stmt = $conn->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    private function getCourseByError2($id)
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT distinct " . $id . " as error, course.id as course FROM course
            INNER JOIN log_course_hp_sync
                ON course.id = log_course_hp_sync.course_id
            INNER JOIN log_course_igor_sync
                ON log_course_hp_sync.id = log_course_igor_sync.log_course_hp_sync_id
            WHERE response LIKE 
                '%Le cours est programm% avant le d%but de l%action de production.%'
            AND course.hp_uid IS NOT NULL;
        ";

        $stmt = $conn->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    private function getCourseByError3($id)
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT " . $id . " as error, course.id as course 
            FROM course 
            WHERE course.td_id IS NULL AND course.promotion_id IS NULL;
        ";

        $stmt = $conn->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    private function getCourseByError4($id)
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT " . $id . " as error, course.id as course 
            FROM course 
            WHERE course.teacher_id IS NULL;
        ";

        $stmt = $conn->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    private function getCourseByError5($id)
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT " . $id . " as error, course.id as course 
            FROM course 
            WHERE course.activity_type IS NULL;
        ";

        $stmt = $conn->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    private function getCourseByError6($id)
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT " . $id . " as error, course.id as course 
            FROM course 
            WHERE course.classgroup_counter > 1;
        ";

        $stmt = $conn->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    private function getCourseByError7($id)
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT " . $id . " as error, course.id as course 
            FROM course 
            WHERE course.teacher_counter > 1;
        ";

        $stmt = $conn->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    private function getCourseByError8($id)
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT " . $id . " as error, course.id as course
            FROM course
            LEFT JOIN course_module course_module1
                ON course.course_module_id = course_module1.id AND course_module1.igor_name = 'Matière à préciser'
            LEFT JOIN course_module course_module2
                ON course.course_module_id = course_module2.id AND course_module2.igor_name = 'Réservation de salles'
            WHERE course_module1.id IS NOT NULL OR course_module2.id IS NOT NULL;
        ";

        $stmt = $conn->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    private function getCourseByError9($id)
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT " . $id . " as error, course.id as course
            FROM course
            INNER JOIN class_group 
                ON course.promotion_id = class_group.id OR course.td_id = class_group.id
            INNER JOIN action_production 
                ON class_group.actionProduction_id = action_production.id
            WHERE action_production.igor_status = 'Annulée';
        ";

        $stmt = $conn->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    private function getCourseByError10($id)
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT " . $id . " as error, course.id as course
            FROM course
            INNER JOIN class_group 
                ON course.promotion_id = class_group.id OR course.td_id = class_group.id
            INNER JOIN action_production 
                ON class_group.actionProduction_id = action_production.id
            WHERE action_production.in_igor = false";

        $stmt = $conn->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    private function getCourseByError11($id)
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT " . $id . " as error, course.id as course
            FROM course
            WHERE teacher_id IS NOT NULL 
            AND contract_id IS NULL 
            AND JSON_LENGTH(JSON_EXTRACT(json_diag, '$.result')) > 1;";

        $stmt = $conn->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getForIgorCheck($data)
    {
        $qb = $this->createQueryBuilder('crs')
            ->join(
                ClassGroup::class,
                'grp',
                'WITH',
                '(crs.Promotion = grp.id OR crs.Td = grp.id) AND grp.groupNumber = :groupNumber'
            )
            ->join(
                ActionProduction::class,
                'ap',
                'WITH',
                'grp.actionProduction = ap.id AND ap.actionProductionCode = :apCode'
            )
            ->andWhere('crs.startAt = :startAt')
            ->andWhere('crs.stopAt = :stopAt')
            ->setParameter('groupNumber', $data['groupNumber'])
            ->setParameter('apCode', $data['actionProductionCode'])
            ->setParameter('startAt', $data['startAt'])
            ->setParameter('stopAt', $data['stopAt'])
            ->andWhere('crs.hpUid is not null');

        return $qb->getQuery()->getOneOrNullResult();
    }

    public function getOnHpUpdate($shortUniqKey)
    {
        $qb = $this->createQueryBuilder('crs')
            ->andWhere('crs.shortUniqKey = :shortUniqKey')
            ->setParameter('shortUniqKey', $shortUniqKey)
            ->andWhere('crs.hpUid is not null');

        return $qb->getQuery()->getOneOrNullResult();
    }

    public function getIgorUidByDatesAndApCodes($startAt, $stopAt, $apCodes)
    {
        $qb = $this->createQueryBuilder('c')
            ->select('c.igorUid')
            ->join(
                ClassGroup::class,
                'grp',
                'WITH',
                'c.Promotion = grp.id OR c.Td = grp.id'
            )
            ->join(ActionProduction::class, 'ap', 'WITH', 'grp.actionProduction = ap.id')
            ->andWhere('ap.actionProductionCode in (:apCodes)')
            ->andwhere('c.startAt > :startAt')
            ->andWhere('c.stopAt < :stopAt')
            ->andWhere('c.igorUid is not null')
            ->andWhere('c.hpUid is not null')
            ->setParameter('startAt', $startAt->format('Y-m-d'))
            ->setParameter('stopAt', $stopAt->format('Y-m-d'))
            ->setParameter('apCodes', explode(',', $apCodes));

        $res = $qb->getQuery()->getResult();
        $igorUidsFromMw = array_map(
            function ($data) {
                return $data['igorUid'];
            },
            $res
        );

        return $igorUidsFromMw;
    }

    public function getForAssignContract()
    {
        $today = new \DateTimeImmutable('today');
        $qb = $this->createQueryBuilder('crs')
            ->andWhere('crs.hpUid IS NOT NULL')
            ->andWhere('crs.startAt > :today')
            ->setParameter('today', $today);

        return $qb->getQuery()->getResult();
    }

    public function getForCoordinatorCheck($ap, $activitiesType)
    {
        $today = new \DateTimeImmutable('today');
        $qb = $this->createQueryBuilder('crs')
            ->leftJoin(
                ClassGroup::class,
                'grp',
                'WITH',
                'crs.Promotion = grp.id OR crs.Td = grp.id'
            )
            ->andWhere('grp.actionProduction = :ap')
            ->setParameter('ap', $ap)
            ->andWhere('crs.activityType in (:activitiesType)')
            ->setParameter('activitiesType', $activitiesType)
            ->andWhere('crs.startAt > :today')
            ->setParameter('today', $today);

        return $qb->getQuery()->getResult();
    }

    public function getOnCourseModuleUpdate($courseModule)
    {
        $qb = $this->createQueryBuilder('c')
            ->andWhere('c.courseModule = :courseModule')
            ->setParameter('courseModule', $courseModule)
            ->andWhere('c.startAt >= :today')
            ->setParameter('today', new \DateTimeImmutable('today'));

        return $qb->getQuery()->getResult();
    }

    public function findByCle($cle)
    {
        $qb = $this->createQueryBuilder('c')
            ->andWhere('c.ClesDedoublonnage = :cle')
            ->setParameter('cle', $cle);

        return $qb->getQuery()->getResult();
    }


    public function detectDeletion($shortUniqKeys, $start, $stop)
    {
        $qb = $this->createQueryBuilder('c')
            ->andWhere('c.inHp = true');

        if (!empty($shortUniqKeys)) {
            $qb->andWhere('c.shortUniqKey not in (:shortUniqKeys)')
                ->setParameter('shortUniqKeys', $shortUniqKeys)
                ->andWhere('c.inHp = true');
        }

        if ($start && $stop) {
            $stop = $stop->add(new \DateInterval('P1D'));

            $qb->andWhere('c.startAt >= :start')
                ->andWhere('c.stopAt < :stop')
                ->setParameter('start', $start)
                ->setParameter('stop', $stop);
        }
        return $qb->getQuery()->getResult();
    }

    public function getDeduplicationKeys()
    {
        $qb = $this->createQueryBuilder('c')
            ->select('c.deduplicationKey')
            ->andWhere('c.inIgor = :true')
            ->setParameter('true', true);

        return $qb->getQuery()->getScalarResult();
    }

    public function getCoursesForIgorSync($start = null, $stop = null)
    {
        $qb = $this->createQueryBuilder('c')
            ->innerJoin('c.lastLogCourseHpSync', 'logHp')
            ->leftJoin('logHp.lastLogCourseIgorSync', 'logIgor')
            ->andWhere('logIgor.id is null OR logIgor.isSuccess = false')
            ->orderBy(
                "c.startAt, 
                CASE
                    logHp.action
                        WHEN 'DELETION' THEN 1
                        WHEN 'UPDATE' THEN 2
                        WHEN 'CREATION' THEN 3
                        ELSE 4
                END
            "
            );

        $start && $qb
            ->andWhere('c.startAt > :start')
            ->setParameter('start', $start->format('Y-m-d'));
        $stop && $qb
            ->andWhere('c.stopAt < :stop')
            ->setParameter('stop', $stop->format('Y-m-d'));

        return $qb->getQuery()->getResult();
    }

    public function isUpToDate($fatherUid, $updatedAt): bool
    {
        $nSessions = $this->createQueryBuilder('c')
            ->select('COUNT(c.id) as nSessions')
            ->andWhere('c.hpUid = :fatherUid')
            ->setParameter('fatherUid', $fatherUid)
            ->getQuery()
            ->getSingleScalarResult();
        if (0 === $nSessions) {
            return false;
        }

        $nUpToDateSessions = $this->createQueryBuilder('c')
            ->select('COUNT(c.id) as nSessions')
            ->andWhere('c.hpUid = :fatherUid')
            ->andWhere('c.hpUpdatedAt = :updatedAt')
            ->setParameter('fatherUid', $fatherUid)
            ->setParameter('updatedAt', new \DateTimeImmutable($updatedAt))
            ->getQuery()
            ->getSingleScalarResult();
        if ($nSessions == $nUpToDateSessions) {
            return true;
        } else {
            return false;
        }
    }

    public function getListTeacherClassGroup(Year $year): array
    {
        $qb = $this->createQueryBuilder('c');

        return $qb
            ->select('DISTINCT t.id AS teacher', 'p.id as class_group_promotion', 'td.id AS class_group_td')
            ->innerJoin('c.teacher', 't')
            ->innerJoin('c.contract', 'contract')
            ->leftJoin('c.Promotion', 'p')
            ->leftJoin('c.Td', 'td')
            ->andWhere($qb->expr()->isNotNull('c.igorUid'))
            ->andWhere($qb->expr()->eq('c.inIgor', ':inIgor'))
            ->andWhere($qb->expr()->gt('c.startAt', ':startAt'))
            ->andWhere($qb->expr()->lt('c.stopAt', ':stopAt'))
            ->andWhere(
                $qb->expr()->not(
                    $qb->expr()->andX(
                        $qb->expr()->isNull('td.id'),
                        $qb->expr()->isNull('p.id'),
                    )
                )
            )
            ->andWhere(
                $qb->expr()->not(
                    $qb->expr()->andX(
                        $qb->expr()->isNotNull('td.id'),
                        $qb->expr()->isNotNull('p.id'),
                    )
                )
            )
            ->setParameter('inIgor', true)
            ->setParameter('startAt', $year->getStartAt())
            ->setparameter('stopAt', $year->getStopAt())
            ->getQuery()
            ->getArrayResult();
    }

    public function getCoursesForPayment(
        UserInterface $user,
        AccountingEstablishment $accountingEstablishment,
        PaymentPeriod $paymentPeriod,
        ?Teacher $teacher,
    ): \Generator {
        $qb = $this->createQueryBuilder('co');

        if (null !== $teacher) {
            $qb
                ->andWhere($qb->expr()->eq('ct.teacher', ':teacher'))
                ->setParameter('teacher', $teacher);
        }

        $query = $qb
            ->select(
                't.id AS teacher_id',
                't.name AS teacher_last_name',
                't.firstName AS teacher_first_name',
                't.socialSecurityNumber AS teacher_social_security_number',
                'co.id AS course_id',
                'co.startAt AS course_start_at',
                'co.stopAt AS course_stop_at',
                'co.activityType AS course_activity_type',
                'co.teacherCounter AS course_teacher_counter',
                'co.classgroupCounter AS course_class_group_counter',
                'co.contractLineCounter AS course_contract_line_counter',
                'ae.name AS accounting_establishment_name',
                'ct.ypareoUid AS contract_number',
                'sc.label AS standard_contract',
                'r.igorName AS region_name',
                'b.igorLongName AS brand_name',
                'promotion.igorName AS promotion_code',
                'cl.cost AS rate',
                'pic.id AS payment_item_course_id',
                'pe.id AS payment_export_id',
                'pis.id AS payment_item_status_id',
                'ap.actionProductionCode AS action_production_code',
            )
            ->leftJoin('co.contractLine', 'cl')
            ->leftJoin('co.Promotion', 'p')
            ->leftJoin('co.Td', 'td')
            ->leftJoin(Promotion::class, 'promotion', Query\Expr\Join::WITH, $qb->expr()->orX(
                $qb->expr()->eq('promotion.actionProduction', 'td.actionProduction'),
                $qb->expr()->eq('promotion.actionProduction', 'p.actionProduction'),
            ))
            ->leftJoin('promotion.actionProduction', 'ap')
            ->leftJoin('ap.trainingPeriod', 'tp')
            ->leftJoin('tp.region', 'r')
            ->leftJoin('tp.brand', 'b')
            ->leftJoin(School::class, 's', Query\Expr\Join::WITH, $qb->expr()->andX(
                $qb->expr()->eq('s.brand', 'b'),
                $qb->expr()->eq('s.region', 'r'),
                $qb->expr()->eq('s.toHpSync', ':schoolIsSynchroWithHp'),
            ))
            ->leftJoin(SchoolEstablishment::class, 'se', Query\Expr\Join::WITH, $qb->expr()->eq('se.school', 's'))
            ->leftJoin(RoleSchoolUser::class, 'rsu', Query\Expr\Join::WITH, $qb->expr()->eq('rsu.school', 's'))
            ->leftJoin('se.establishment', 'ae')
            ->leftJoin('cl.contract', 'ct')
            ->leftJoin('ct.teacher', 't')
            ->leftJoin('ct.standardContract', 'sc')
            ->leftJoin(
                PaymentExport::class,
                'pe',
                Query\Expr\Join::WITH,
                $qb->expr()->eq('pe.accountingEstablishment', 'se.establishment')
            )
            ->leftJoin('pe.paymentPeriod', 'pp')
            ->leftJoin(PaymentItemCourse::class, 'pic', Query\Expr\Join::WITH, $qb->expr()->andX(
                $qb->expr()->eq('pic.paymentExport', 'pe'),
                $qb->expr()->eq('pic.course', 'co'),
            ))
            ->leftJoin('pic.paymentItemStatus', 'pis')
            ->andWhere($qb->expr()->in('sc.label', ':labels'))
            ->andWhere($qb->expr()->between('co.startAt', 'pp.startAt', 'pp.stopAt'))
            ->andWhere($qb->expr()->eq('se.establishment', ':accountingEstablishment'))
            ->andWhere($qb->expr()->eq('pe.paymentPeriod', ':paymentPeriod'))
            ->andWhere($qb->expr()->eq('rsu.user', ':user'))
            ->setParameter('labels', [
                StandardContractEnum::CDU->value,
                StandardContractEnum::CDJ->value,
                StandardContractEnum::CI->value,
                StandardContractEnum::SURV->value,
            ])
            ->setParameter('paymentPeriod', $paymentPeriod)
            ->setParameter('user', $user)
            ->setParameter('schoolIsSynchroWithHp', true)
            ->setParameter('accountingEstablishment', $accountingEstablishment)
            ->addOrderBy('t.id', Order::Ascending->value)
            ->getQuery();

        foreach ($query->toIterable([], Query::HYDRATE_ARRAY) as $course) {
            yield $course;
        }
    }

    public function getCountListCourseForCreateMeeting(\DateTimeInterface $startAt, \DateTimeInterface $stopAt): int
    {
        $qb = $this->createQueryBuilder('c');

        return $qb
            ->select('COUNT(c.id)')
            ->leftJoin('c.teacher', 't')
            ->innerJoin('c.courseModule', 'cm')
            ->innerJoin('c.week', 'w')
            ->innerJoin('w.year', 'y')
            ->andWhere($qb->expr()->gte('c.startAt', ':startAt'))
            ->andWhere($qb->expr()->lt('c.stopAt', ':stopAt'))
            ->andWhere($qb->expr()->isNotNull('cm.igorName'))
            ->andWhere($qb->expr()->eq('y.isActive', ':active'))
            ->andWhere($qb->expr()->eq('c.inHp', ':inHp'))
            ->andWhere($qb->expr()->isNull('c.teamsLink'))
            ->andWhere($qb->expr()->orX(
                $qb->expr()->isNull('c.teamsStatus'),
                $qb->expr()->neq('c.teamsStatus', ':teamsStatus'),
            ))
            ->setParameter('startAt', $startAt)
            ->setParameter('stopAt', $stopAt)
            ->setParameter('active', true)
            ->setParameter('inHp', true)
            ->setParameter('teamsStatus', TeamsStatusEnum::LINK_CREATION_FAILED->value)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * @return Course[]
     */
    public function getListCourseForCreateMeeting(
        \DateTimeInterface $startAt,
        \DateTimeInterface $stopAt,
        int $offset,
        int $limit,
    ): array {
        $qb = $this->createQueryBuilder('c');

        return $qb
            ->addSelect('t, cm')
            ->leftJoin('c.teacher', 't')
            ->innerJoin('c.courseModule', 'cm')
            ->innerJoin('c.week', 'w')
            ->innerJoin('w.year', 'y')
            ->andWhere($qb->expr()->gte('c.startAt', ':startAt'))
            ->andWhere($qb->expr()->lt('c.stopAt', ':stopAt'))
            ->andWhere($qb->expr()->isNotNull('cm.igorName'))
            ->andWhere($qb->expr()->eq('y.isActive', ':active'))
            ->andWhere($qb->expr()->eq('c.inHp', ':inHp'))
            ->andWhere($qb->expr()->isNull('c.teamsLink'))
            ->andWhere($qb->expr()->orX(
                $qb->expr()->isNull('c.teamsStatus'),
                $qb->expr()->neq('c.teamsStatus', ':teamsStatus'),
            ))
            ->setParameter('startAt', $startAt)
            ->setParameter('stopAt', $stopAt)
            ->setParameter('active', true)
            ->setParameter('inHp', true)
            ->setParameter('teamsStatus', TeamsStatusEnum::LINK_CREATION_FAILED->value)
            ->setFirstResult($offset)
            ->setMaxResults($limit)
            ->orderBy($qb->expr()->asc('c.id'))
            ->getQuery()
            ->getResult();
    }

    public function getCountListCourseForDeleteMeeting(): int
    {
        $qb = $this->createQueryBuilder('c');

        return $qb
            ->select('COUNT(c.id)')
            ->andWhere($qb->expr()->isNotNull('c.teamsMeetingId'))
            ->andWhere($qb->expr()->eq('c.inHp', ':inHp'))
            ->andWhere($qb->expr()->orX(
                $qb->expr()->isNull('c.teamsStatus'),
                $qb->expr()->neq('c.teamsStatus', ':teamsStatus'),
            ))
            ->setParameter('inHp', false)
            ->setParameter('teamsStatus', TeamsStatusEnum::LINK_DELETE_FAILED->value)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * @return Course[]
     */
    public function getListCourseForDeleteMeeting(
        int $offset,
        int $limit,
    ): array {
        $qb = $this->createQueryBuilder('c');

        return $qb
            ->andWhere($qb->expr()->isNotNull('c.teamsMeetingId'))
            ->andWhere($qb->expr()->eq('c.inHp', ':inHp'))
            ->andWhere($qb->expr()->orX(
                $qb->expr()->isNull('c.teamsStatus'),
                $qb->expr()->neq('c.teamsStatus', ':teamsStatus'),
            ))
            ->setParameter('inHp', false)
            ->setParameter('teamsStatus', TeamsStatusEnum::LINK_DELETE_FAILED->value)
            ->setFirstResult($offset)
            ->setMaxResults($limit)
            ->orderBy($qb->expr()->asc('c.id'))
            ->getQuery()
            ->getResult();
    }

    public function getCountListCourseForUpdateMeeting(): int
    {
        $qb = $this->createQueryBuilder('c');

        return $qb
            ->select('COUNT(c.id)')
            ->andWhere($qb->expr()->eq('c.inHp', ':inHp'))
            ->andWhere($qb->expr()->eq('c.teamsLinkToUpdate', ':teamsLinkToUpdate'))
            ->andWhere($qb->expr()->orX(
                $qb->expr()->isNull('c.teamsStatus'),
                $qb->expr()->neq('c.teamsStatus', ':teamsStatus'),
            ))
            ->setParameter('inHp', true)
            ->setParameter('teamsLinkToUpdate', true)
            ->setParameter('teamsStatus', TeamsStatusEnum::LINK_UPDATE_FAILED->value)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * @return Course[]
     */
    public function getListCourseForUpdateMeeting(
        int $offset,
        int $limit,
    ): array {
        $qb = $this->createQueryBuilder('c');

        return $qb
            ->andWhere($qb->expr()->eq('c.inHp', ':inHp'))
            ->andWhere($qb->expr()->eq('c.teamsLinkToUpdate', ':teamsLinkToUpdate'))
            ->andWhere($qb->expr()->orX(
                $qb->expr()->isNull('c.teamsStatus'),
                $qb->expr()->neq('c.teamsStatus', ':teamsStatus'),
            ))
            ->setParameter('inHp', true)
            ->setParameter('teamsLinkToUpdate', true)
            ->setParameter('teamsStatus', TeamsStatusEnum::LINK_UPDATE_FAILED->value)
            ->setFirstResult($offset)
            ->setMaxResults($limit)
            ->orderBy($qb->expr()->asc('c.id'))
            ->getQuery()
            ->getResult();
    }

    public function getCountListCourseWithTeamsLink(\DateTimeInterface $startAt, \DateTimeInterface $stopAt): int
    {
        $qb = $this->createQueryBuilder('c');

        return $qb
            ->select('COUNT(c.id)')
            ->innerJoin('c.courseModule', 'cm')
            ->innerJoin('c.week', 'w')
            ->innerJoin('w.year', 'y')
            ->andWhere($qb->expr()->gte('c.startAt', ':startAt'))
            ->andWhere($qb->expr()->lt('c.stopAt', ':stopAt'))
            ->andWhere($qb->expr()->isNotNull('c.hpUid'))
            ->andWhere($qb->expr()->isNotNull('c.teamsLink'))
            ->andWhere($qb->expr()->eq('c.inHp', ':inHp'))
            ->andWhere($qb->expr()->isNotNull('cm.igorName'))
            ->andWhere($qb->expr()->isNotNull('w.year'))
            ->andWhere($qb->expr()->eq('y.isActive', ':active'))
            ->andWhere($qb->expr()->isNull('c.teamsSentDate'))
            ->andWhere($qb->expr()->orX(
                $qb->expr()->isNull('c.teamsStatus'),
                $qb->expr()->neq('c.teamsStatus', ':teamsStatus'),
            ))
            ->setParameter('startAt', $startAt)
            ->setParameter('stopAt', $stopAt)
            ->setParameter('inHp', true)
            ->setParameter('active', true)
            ->setParameter('teamsStatus', TeamsStatusEnum::LINK_SENT_TO_HP_FAILED->value)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * @return Course[]
     */
    public function getListCourseWithTeamsLink(
        \DateTimeInterface $startAt,
        \DateTimeInterface $stopAt,
        int $offset,
        int $limit,
    ): array {
        $qb = $this->createQueryBuilder('c');

        return $qb
            ->addSelect('w, y')
            ->innerJoin('c.courseModule', 'cm')
            ->innerJoin('c.week', 'w')
            ->leftJoin('w.year', 'y')
            ->andWhere($qb->expr()->gte('c.startAt', ':startAt'))
            ->andWhere($qb->expr()->lt('c.stopAt', ':stopAt'))
            ->andWhere($qb->expr()->isNotNull('c.hpUid'))
            ->andWhere($qb->expr()->isNotNull('c.teamsLink'))
            ->andWhere($qb->expr()->eq('c.inHp', ':inHp'))
            ->andWhere($qb->expr()->isNotNull('cm.igorName'))
            ->andWhere($qb->expr()->isNotNull('w.year'))
            ->andWhere($qb->expr()->eq('y.isActive', ':active'))
            ->andWhere($qb->expr()->isNull('c.teamsSentDate'))
            ->andWhere($qb->expr()->orX(
                $qb->expr()->isNull('c.teamsStatus'),
                $qb->expr()->neq('c.teamsStatus', ':teamsStatus'),
            ))
            ->setParameter('startAt', $startAt)
            ->setParameter('stopAt', $stopAt)
            ->setParameter('inHp', true)
            ->setParameter('active', true)
            ->setParameter('teamsStatus', TeamsStatusEnum::LINK_SENT_TO_HP_FAILED->value)
            ->orderBy($qb->expr()->asc('c.id'))
            ->setFirstResult($offset)
            ->setMaxResults($limit)
            ->orderBy($qb->expr()->asc('c.id'))
            ->getQuery()
            ->getResult();
    }
}
