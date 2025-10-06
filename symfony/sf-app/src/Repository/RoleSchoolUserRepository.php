<?php

namespace App\Repository;

use App\Entity\AccountingEstablishment;
use App\Entity\RoleSchoolUser;
use App\Entity\TrainingPeriod;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Query\Expr\Join;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * @method RoleSchoolUser|null find($id, $lockMode = null, $lockVersion = null)
 * @method RoleSchoolUser|null findOneBy(array $criteria, array $orderBy = null)
 * @method RoleSchoolUser[]    findAll()
 * @method RoleSchoolUser[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class RoleSchoolUserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, RoleSchoolUser::class);
    }

    public function findDataByUserId(UserInterface $user, AccountingEstablishment $accountingEstablishment): array
    {
        $qb = $this->createQueryBuilder('rsu');

        return $qb
            ->select(
                'b.id AS brand_id',
                'b.igorLongName AS brand_name',
                'ap.id AS action_production_id',
                'ap.actionProductionCode AS action_production_code'
            )
            ->join('rsu.school', 's')
            ->join('s.schoolEstablishments', 'se')
            ->join('s.brand', 'b')
            ->join('s.region', 'r')
            ->join(TrainingPeriod::class, 'tp', Join::WITH, $qb->expr()->andX(
                $qb->expr()->eq('tp.region', 'r'),
                $qb->expr()->eq('tp.brand', 'b'),
            ))
            ->join('tp.actionProductions', 'ap')
            ->andWhere($qb->expr()->eq('rsu.user', ':user'))
            ->andWhere($qb->expr()->eq('se.establishment', ':accountingEstablishment'))
            ->setParameter('user', $user)
            ->setParameter('accountingEstablishment', $accountingEstablishment)
            ->getQuery()
            ->getArrayResult();
    }
}
