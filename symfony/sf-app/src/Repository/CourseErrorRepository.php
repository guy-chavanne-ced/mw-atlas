<?php

namespace App\Repository;

use App\Entity\CourseError;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<CourseError>
 *
 * @method CourseError|null find($id, $lockMode = null, $lockVersion = null)
 * @method CourseError|null findOneBy(array $criteria, array $orderBy = null)
 * @method CourseError[]    findAll()
 * @method CourseError[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class CourseErrorRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CourseError::class);
    }

    public function getCourseErrorIds($errorId): array
    {
        $qb = $this->createQueryBuilder('ce')
            ->select('ce.id')
            ->andWhere('ce.error = :errorId')
            ->setParameter('errorId', $errorId);

        return array_column($qb->getQuery()->getScalarResult(), 'id');
    }

    public function delete($ids): void
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            delete from course_error where id in (" . implode(',', $ids) . ");
        ";

        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();
    }

    public function findForImport($data)
    {
        return $this->createQueryBuilder('ce')
            ->andWhere('ce.course = :course')
            ->setParameter('course', $data['course'])
            ->andWhere('ce.error = :error')
            ->setParameter('error', $data['error'])
            ->getQuery()
            ->getOneOrNullResult();
    }
}
