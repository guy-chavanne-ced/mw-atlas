<?php

namespace App\Repository;

use App\Entity\AccountingEstablishment;
use App\Entity\ComplementaryActivity;
use App\Entity\PaymentExport;
use App\Entity\PaymentItemComplementaryActivity;
use App\Entity\PaymentPeriod;
use App\Entity\RoleSchoolUser;
use App\Entity\School;
use App\Entity\SchoolEstablishment;
use App\Entity\Teacher;
use App\Enum\StandardContractEnum;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Common\Collections\Order;
use Doctrine\ORM\Query;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * @method ComplementaryActivity|null find($id, $lockMode = null, $lockVersion = null)
 * @method ComplementaryActivity|null findOneBy(array $criteria, array $orderBy = null)
 * @method ComplementaryActivity[]    findAll()
 * @method ComplementaryActivity[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ComplementaryActivityRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ComplementaryActivity::class);
    }

    public function getIdsInYpareo(): array
    {
        $qb = $this->createQueryBuilder('ca');

        return $qb
            ->select('ca.id')
            ->getQuery()
            ->getSingleColumnResult();
    }

    public function delete($ids)
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = \sprintf(
            'DELETE FROM complementary_activity 
            WHERE complementarity_activity.id IN (%s);',
            \implode(',', $ids)
        );
        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();
    }

    public function getComplementaryActivitiesForPayment(
        UserInterface $user,
        AccountingEstablishment $accountingEstablishment,
        PaymentPeriod $paymentPeriod,
        ?Teacher $teacher,
    ): \Generator {
        $qb = $this->createQueryBuilder('ca');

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
                'ca.id AS complementary_activity_id',
                'ca.applicationDate AS application_date',
                'ca.type AS complementary_activity_type',
                'ca.cost AS complementary_activity_rate',
                'ca.quantity AS complementary_activity_quantity',
                'ctl.id AS complementary_activity_contract_line_id',
                'ae.name AS accounting_establishment_name',
                'ct.ypareoUid AS contract_number',
                'sc.label AS standard_contract',
                'r.igorName AS region_name',
                'b.igorLongName AS brand_name',
                'p.igorName AS promotion_code',
                'pica.id AS payment_item_complementary_activity_id',
                'pe.id AS payment_export_id',
                'pis.id AS payment_item_status_id',
                'ap.actionProductionCode AS action_production_code',
            )
            ->leftJoin('ca.actionProduction', 'ap')
            ->leftJoin('ca.contractLine', 'ctl')
            ->leftJoin('ap.promotion', 'p')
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
            ->leftJoin('ca.contract', 'ct')
            ->leftJoin('ct.accountingEstablishment', 'ae')
            ->leftJoin('ct.teacher', 't')
            ->leftJoin('ct.standardContract', 'sc')
            ->leftJoin(
                PaymentExport::class,
                'pe',
                Query\Expr\Join::WITH,
                $qb->expr()->eq('pe.accountingEstablishment', 'ct.accountingEstablishment')
            )
            ->leftJoin(PaymentItemComplementaryActivity::class, 'pica', Query\Expr\Join::WITH, $qb->expr()->andX(
                $qb->expr()->eq('pica.paymentExport', 'pe'),
                $qb->expr()->eq('pica.complementaryActivity', 'ca'),
            ))
            ->leftJoin('pe.paymentPeriod', 'pp')
            ->leftJoin('pica.paymentItemStatus', 'pis')
            ->andWhere($qb->expr()->in('sc.label', ':labels'))
            ->andWhere($qb->expr()->between('ca.applicationDate', 'pp.startAt', 'pp.stopAt'))
            ->andWhere($qb->expr()->eq('ct.accountingEstablishment', ':accountingEstablishment'))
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

        foreach ($query->toIterable([], Query::HYDRATE_ARRAY) as $complementaryActivity) {
            yield $complementaryActivity;
        }
    }
}
