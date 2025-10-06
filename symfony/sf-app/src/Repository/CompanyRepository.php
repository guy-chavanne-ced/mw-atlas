<?php

namespace App\Repository;

use App\Entity\Company;
use App\Entity\Year;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Company>
 *
 * @method Company|null find($id, $lockMode = null, $lockVersion = null)
 * @method Company|null findOneBy(array $criteria, array $orderBy = null)
 * @method Company[]    findAll()
 * @method Company[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class CompanyRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Company::class);
    }

    public function getIgorUids()
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
        select id, igor_uid from company
        ";

        $stmt = $conn->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function findForHpSync(Year $year)
    {
        $qb = $this->createQueryBuilder('company')
            ->innerJoin('company.apprenticeships', 'apprenticeship')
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
            update hp_object inner join company on hp_object.company_id = company.id
            set hp_object.to_sync=true
            where company.to_sync = true
        ";
        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();

        $sql = "
            update company
            set company.to_sync=false
            where company.to_sync = true
        ";
        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();
    }
}
