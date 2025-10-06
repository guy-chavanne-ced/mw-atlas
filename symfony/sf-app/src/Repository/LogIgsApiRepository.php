<?php

namespace App\Repository;

use App\Entity\Igor\LogIgsApi;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<LogIgsApi>
 *
 * @method LogIgsApi|null find($id, $lockMode = null, $lockVersion = null)
 * @method LogIgsApi|null findOneBy(array $criteria, array $orderBy = null)
 * @method LogIgsApi[]    findAll()
 * @method LogIgsApi[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class LogIgsApiRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, LogIgsApi::class);
    }
}
