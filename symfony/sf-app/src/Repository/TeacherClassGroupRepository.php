<?php

namespace App\Repository;

use App\Entity\TeacherClassGroup;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method TeacherClassGroup|null find($id, $lockMode = null, $lockVersion = null)
 * @method TeacherClassGroup|null findOneBy(array $criteria, array $orderBy = null)
 * @method TeacherClassGroup[]    findAll()
 * @method TeacherClassGroup[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class TeacherClassGroupRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TeacherClassGroup::class);
    }

    public function findForImport(array $data): ?TeacherClassGroup
    {
        $qb = $this->createQueryBuilder('tcg');

        return $qb
            ->andWhere($qb->expr()->eq('tcg.teacher', ':teacher'))
            ->andWhere($qb->expr()->eq('tcg.classGroup', ':classGroup'))
            ->andWhere($qb->expr()->eq('tcg.year', ':year'))
            ->setParameter('teacher', $data['teacher'])
            ->setParameter('classGroup', $data['classGroup'])
            ->setParameter('year', $data['year'])
            ->getQuery()
            ->getOneOrNullResult();
    }
}
