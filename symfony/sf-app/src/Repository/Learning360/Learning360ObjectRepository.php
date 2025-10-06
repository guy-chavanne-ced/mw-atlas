<?php

namespace App\Repository\Learning360;

use App\Entity\Learning360Object;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Learning360Object>
 */
class Learning360ObjectRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Learning360Object::class);
    }

    //    /**
    //     * @return Learning360Object[] Returns an array of Learning360Object objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('l')
    //            ->andWhere('l.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('l.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Learning360Object
    //    {
    //        return $this->createQueryBuilder('l')
    //            ->andWhere('l.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

    public function findId360WithId($idMW)
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = "SELECT id FROM registration WHERE student_id = :id AND NOW() < stop_at";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue('id', $idStudent);

        // Exécution de la requête et récupération d'une liste simple des IDs
        return $stmt->executeQuery()->fetchFirstColumn();
    }

    public function allId360($type): array
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = "
        SELECT learning360_uid 
        FROM learning360_object 
        WHERE type = :type;
    ";

        $stmt = $conn->prepare($sql);
        $result = $stmt->executeQuery(['type' => $type]);

        return array_column($result->fetchAllAssociative(), 'learning360_uid');
    }
}
