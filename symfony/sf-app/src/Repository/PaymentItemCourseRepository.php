<?php

namespace App\Repository;

use App\Entity\Hp\Promotion;
use App\Entity\PaymentExport;
use App\Entity\PaymentItemCourse;
use App\Entity\RoleSchoolUser;
use App\Entity\School;
use App\Entity\Teacher;
use App\Enum\RoleEnum;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Query\Expr\Join;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * @method PaymentItemCourse|null find($id, $lockMode = null, $lockVersion = null)
 * @method PaymentItemCourse|null findOneBy(array $criteria, array $orderBy = null)
 * @method PaymentItemCourse[]    findAll()
 * @method PaymentItemCourse[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PaymentItemCourseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PaymentItemCourse::class);
    }

    /**
     * @return PaymentItemCourse[]
     */
    public function getListByUserAndPaymentExportAndTeacher(
        UserInterface $user,
        PaymentExport $paymentExport,
        Teacher $teacher,
    ): array {
        $qb = $this->createQueryBuilder('pic');

        return $qb
            ->innerJoin('pic.course', 'c')
            ->leftJoin('c.Promotion', 'p')
            ->leftJoin('c.Td', 'td')
            ->leftJoin(Promotion::class, 'promotion', Join::WITH, $qb->expr()->orX(
                $qb->expr()->eq('promotion.actionProduction', 'td.actionProduction'),
                $qb->expr()->eq('promotion.actionProduction', 'p.actionProduction'),
            ))
            ->leftJoin('promotion.actionProduction', 'ap')
            ->leftJoin('ap.trainingPeriod', 'tp')
            ->innerJoin(School::class, 's', Join::WITH, $qb->expr()->andX(
                $qb->expr()->eq('s.brand', 'tp.brand'),
                $qb->expr()->eq('s.region', 'tp.region'),
            ))
            ->innerJoin(RoleSchoolUser::class, 'rsu', Join::WITH, $qb->expr()->eq('rsu.school', 's'))
            ->innerJoin('rsu.role', 'r')
            ->andWhere($qb->expr()->eq('rsu.user', ':user'))
            ->andWhere($qb->expr()->eq('pic.paymentExport', ':paymentExport'))
            ->andWhere($qb->expr()->eq('c.teacher', ':teacher'))
            ->andWhere($qb->expr()->eq('r.code', ':role'))
            ->setParameter('user', $user)
            ->setParameter('paymentExport', $paymentExport)
            ->setParameter('teacher', $teacher)
            ->setParameter('role', RoleEnum::ADMINISTRATIVE_MANAGER->value)
            ->getQuery()
            ->getResult();
    }
}
