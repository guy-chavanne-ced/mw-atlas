<?php

namespace App\Repository;

use App\Entity\Coordinator;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Coordinator>
 *
 * @method Coordinator|null find($id, $lockMode = null, $lockVersion = null)
 * @method Coordinator|null findOneBy(array $criteria, array $orderBy = null)
 * @method Coordinator[]    findAll()
 * @method Coordinator[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class CoordinatorRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Coordinator::class);
    }

    public function findForImport($data): ?Coordinator
    {
        return $this->createQueryBuilder('coordinator')
            ->andWhere('coordinator.actionProduction = :actionProduction')
            ->andWhere('coordinator.teacher = :teacher')
            ->andWhere('coordinator.year = :year')
            ->setParameter('actionProduction', $data['actionProduction'])
            ->setParameter('teacher', $data['teacher'])
            ->setParameter('year', $data['year'])
            ->getQuery()
            ->getOneOrNullResult();
    }
}
