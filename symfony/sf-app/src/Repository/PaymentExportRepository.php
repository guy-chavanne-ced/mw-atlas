<?php

namespace App\Repository;

use App\Entity\PaymentExport;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method PaymentExport|null find($id, $lockMode = null, $lockVersion = null)
 * @method PaymentExport|null findOneBy(array $criteria, array $orderBy = null)
 * @method PaymentExport[]    findAll()
 * @method PaymentExport[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PaymentExportRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PaymentExport::class);
    }
}
