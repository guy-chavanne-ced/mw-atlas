<?php

namespace App\Repository;

use App\Entity\LogDomain;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method LogDomain|null find($id, $lockMode = null, $lockVersion = null)
 * @method LogDomain|null findOneBy(array $criteria, array $orderBy = null)
 * @method LogDomain[]    findAll()
 * @method LogDomain[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class LogDomainRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, LogDomain::class);
    }
}
