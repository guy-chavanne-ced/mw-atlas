<?php

namespace App\Repository;

use App\Entity\Apprenticeship;
use App\Entity\Year;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Apprenticeship>
 *
 * @method Apprenticeship|null find($id, $lockMode = null, $lockVersion = null)
 * @method Apprenticeship|null findOneBy(array $criteria, array $orderBy = null)
 * @method Apprenticeship[]    findAll()
 * @method Apprenticeship[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ApprenticeshipRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Apprenticeship::class);
    }

    public function findForHpSync(Year $year)
    {
        $qb = $this->createQueryBuilder('apprenticeship')
            ->innerJoin('apprenticeship.apprenticeshipPeriods', 'period')
            ->innerJoin('period.years', 'year')
            ->andWhere('year = :year')
            ->setParameter('year', $year);

        return $qb->getQuery()->getResult();
    }


    public function markToSync(): void
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = "
            update hp_object inner join apprenticeship on hp_object.apprenticeship_id = apprenticeship.id
            set hp_object.to_sync=true
            where apprenticeship.to_sync = true
        ";
        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();

        $sql = "
            update apprenticeship
            set apprenticeship.to_sync=false
            where apprenticeship.to_sync = true
        ";
        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();
    }
}
