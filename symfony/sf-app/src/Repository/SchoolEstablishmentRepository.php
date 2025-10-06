<?php

namespace App\Repository;

use App\Entity\SchoolEstablishment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<SchoolEstablishment>
 */
class SchoolEstablishmentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SchoolEstablishment::class);
    }

    public function findForImport($data): ?SchoolEstablishment
    {
        return $this->createQueryBuilder('se')
            ->andWhere('se.school = :school')
            ->setParameter('school', $data['school'])
            ->andWhere('se.establishment = :establishment')
            ->setParameter('establishment', $data['establishment'])
            ->getQuery()
            ->getOneOrNullResult();
    }
}
