<?php

namespace App\Repository;

use App\Entity\PaymentExportStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method PaymentExportStatus|null find($id, $lockMode = null, $lockVersion = null)
 * @method PaymentExportStatus|null findOneBy(array $criteria, array $orderBy = null)
 * @method PaymentExportStatus[]    findAll()
 * @method PaymentExportStatus[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PaymentExportStatusRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PaymentExportStatus::class);
    }
}
