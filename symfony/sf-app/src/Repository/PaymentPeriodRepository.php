<?php

namespace App\Repository;

use App\Entity\PaymentPeriod;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method PaymentPeriod|null find($id, $lockMode = null, $lockVersion = null)
 * @method PaymentPeriod|null findOneBy(array $criteria, array $orderBy = null)
 * @method PaymentPeriod[]    findAll()
 * @method PaymentPeriod[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PaymentPeriodRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PaymentPeriod::class);
    }
}
