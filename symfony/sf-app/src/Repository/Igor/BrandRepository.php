<?php

namespace App\Repository\Igor;

use App\Entity\Igor\Brand;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\Persistence\ManagerRegistry;

class BrandRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Brand::class);
    }

    /**
     * @return Brand[] Returns an array of Brand objects
     */
    public function findByCampuses($campuses = null): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT DISTINCT brand.id, brand.igor_long_name FROM school
            INNER JOIN region ON school.region_id = region.id
            INNER JOIN brand ON school.brand_id = brand.id
        ";

        if ($campuses) {
            $sql .= "WHERE campus_id IN (" . implode(',', $campuses) . ")
        ";
        }

        $sql .= "ORDER BY brand.igor_long_name
        ";

        $stmt = $conn->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }


    public function findAllIgorId(): array
    {
        $qb = $this->createQueryBuilder('brand')
            ->andWhere('brand.igorUid IS NOT NULL');
        $results = $qb->getQuery()->getArrayResult();
        return array_map(fn($row) => $row['igorUid'], $results);
    }

    /**
     * @param Brand $brand
     * @return float|int|mixed|string|null
     * @throws NonUniqueResultException
     * @todo for the time being, we just check if the brand exists,
     * maybe in the future, check with more precise criteria
     */
    public function isActive(Brand $brand): mixed
    {
        $queryBuilder = $this->createQueryBuilder('b');
        return $queryBuilder
            ->select('b')
            ->where('b.id = :id')
            ->setParameter('id', $brand->getId())
            ->getQuery()
            ->getOneOrNullResult();
    }
}
