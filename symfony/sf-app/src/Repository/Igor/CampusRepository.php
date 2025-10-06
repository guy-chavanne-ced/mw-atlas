<?php

namespace App\Repository\Igor;

use App\Entity\Igor\Campus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class CampusRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Campus::class);
    }

    /**
     * @return Campus[] Returns an array of Campus objects
     */
    public function findByBrands($brands = null): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT DISTINCT campus.id, campus.igor_name FROM campus
            INNER JOIN region on campus.id = region.campus_id
            INNER JOIN school on region.id = school.region_id
        ";

        if ($brands) {
            $sql .= "WHERE school.brand_id in (" . implode(',', $brands) . ")
        ";
        }

        $sql .= "ORDER BY campus.igor_name
        ";

        $stmt = $conn->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }
}
