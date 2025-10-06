<?php

namespace App\Repository;

use App\Entity\Tutor;
use App\Entity\Year;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Tutor>
 *
 * @method Tutor|null find($id, $lockMode = null, $lockVersion = null)
 * @method Tutor|null findOneBy(array $criteria, array $orderBy = null)
 * @method Tutor[]    findAll()
 * @method Tutor[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class TutorRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Tutor::class);
    }

    public function getIgorUids()
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
        select id, igor_uid from tutor
        ";

        $stmt = $conn->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function findForHpSync(Year $year)
    {
        $qb = $this->createQueryBuilder('tutor')
            ->innerJoin('tutor.apprenticeships', 'apprenticeship')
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
            update hp_object inner join tutor on hp_object.tutor_id = tutor.id
            set hp_object.to_sync=true
            where tutor.to_sync = true
        ";
        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();

        $sql = "
            update tutor
            set tutor.to_sync=false
            where tutor.to_sync = true
        ";
        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();
    }
}
