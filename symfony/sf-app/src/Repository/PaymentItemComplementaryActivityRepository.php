<?php

namespace App\Repository;

use App\Entity\PaymentExport;
use App\Entity\PaymentItemComplementaryActivity;
use App\Entity\RoleSchoolUser;
use App\Entity\School;
use App\Entity\Teacher;
use App\Enum\RoleEnum;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Query\Expr\Join;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * @method PaymentItemComplementaryActivity|null find($id, $lockMode = null, $lockVersion = null)
 * @method PaymentItemComplementaryActivity|null findOneBy(array $criteria, array $orderBy = null)
 * @method PaymentItemComplementaryActivity[]    findAll()
 * @method PaymentItemComplementaryActivity[]    findBy(array $criteria,array $orderBy=null,$limit=null,$offset=null)
 */
class PaymentItemComplementaryActivityRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PaymentItemComplementaryActivity::class);
    }

    /**
     * @return PaymentItemComplementaryActivity[]
     */
    public function getListByUserAndPaymentExportAndTeacher(
        UserInterface $user,
        PaymentExport $paymentExport,
        Teacher $teacher,
    ): array {
        $qb = $this->createQueryBuilder('pica');

        return $qb
            ->innerJoin('pica.complementaryActivity', 'ca')
            ->innerJoin('ca.contract', 'c')
            ->innerJoin('ca.actionProduction', 'ap')
            ->innerJoin('ap.trainingPeriod', 'tp')
            ->innerJoin(School::class, 's', Join::WITH, $qb->expr()->andX(
                $qb->expr()->eq('s.brand', 'tp.brand'),
                $qb->expr()->eq('s.region', 'tp.region'),
            ))
            ->innerJoin(RoleSchoolUser::class, 'rsu', Join::WITH, $qb->expr()->eq('rsu.school', 's'))
            ->innerJoin('rsu.role', 'r')
            ->andWhere($qb->expr()->eq('rsu.user', ':user'))
            ->andWhere($qb->expr()->eq('pica.paymentExport', ':paymentExport'))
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
