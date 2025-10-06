<?php

namespace App\Repository;

use App\Entity\School;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method School|null find($id, $lockMode = null, $lockVersion = null)
 * @method School|null findOneBy(array $criteria, array $orderBy = null)
 * @method School[]    findAll()
 * @method School[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class SchoolRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, School::class);
    }

    public function findAllIgorId(): array
    {
        $qb = $this->createQueryBuilder('school')
            ->andWhere('school.igorUid IS NOT NULL');
        $results = $qb->getQuery()->getArrayResult();

        return array_map(fn($row) => $row['igorUid'], $results);
    }

    public function findForIgorImport($hpSync, $learning360Sync)
    {
        $qb = match ([$hpSync, $learning360Sync]) {
            [false, false] => [],
            [true, false]
            => $this->createQueryBuilder('school')
                ->andWhere('school.toHpSync = 1'),
            [false, true]
            => $this->createQueryBuilder('school')
                ->andWhere('school.toLearning360Sync = 1'),
            [true, true]
            => $this->createQueryBuilder('school')
                ->andWhere('school.toHpSync = 1 OR school.toLearning360Sync = 1'),
        };

        $codes = array_map(function (School $school) {
            return $school->getIgorUid();
        }, $qb->getQuery()->getResult());

        return $codes;
    }

    /**
     * @param School $school
     * @return mixed
     * @throws NonUniqueResultException
     * @todo maybe find another, more suitable name
     */
    public function isActive(School $school): mixed
    {
        $queryBuilder = $this->createQueryBuilder('s');
        return $queryBuilder
            ->select('s')
            ->where('s.id = :id')
            ->andWhere('s.toLearning360Sync = true')
            ->setParameter('id', $school->getId())
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findSchoolsFor360LearningExport()
    {
        $queryBuilder = $this->createQueryBuilder('s');
        return $queryBuilder
            ->select('s')
            ->andWhere('s.toLearning360Sync = true')
            ->getQuery()
            ->getResult();
    }
}
