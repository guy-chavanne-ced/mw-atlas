<?php

namespace App\Repository;

use App\Entity\Hp\HpStudent;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method HpStudent|null find($id, $lockMode = null, $lockVersion = null)
 * @method HpStudent|null findOneBy(array $criteria, array $orderBy = null)
 * @method HpStudent[] findAll()
 * @method HpStudent[] findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class HpStudentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, HpStudent::class);
    }
}
