<?php

namespace App\Repository\Hp;

use App\Entity\Hp\HpMapping;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<HpMapping>
 *
 * @method HpMapping|null find($id, $lockMode = null, $lockVersion = null)
 * @method HpMapping|null findOneBy(array $criteria, array $orderBy = null)
 * @method HpMapping[]    findAll()
 * @method HpMapping[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class HpMappingRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, HpMapping::class);
    }
}
