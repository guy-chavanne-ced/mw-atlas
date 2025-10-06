<?php

namespace App\Repository;

use App\Entity\LogEntity;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<LogEntity>
 *
 * @method LogEntity|null find($id, $lockMode = null, $lockVersion = null)
 * @method LogEntity|null findOneBy(array $criteria, array $orderBy = null)
 * @method LogEntity[]    findAll()
 * @method LogEntity[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class LogEntityRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, LogEntity::class);
    }
}
