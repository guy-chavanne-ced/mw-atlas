<?php

namespace App\Repository\Igor;

use App\Entity\Igor\Registration;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Registration>
 *
 * @method Registration|null find($id, $lockMode = null, $lockVersion = null)
 * @method Registration|null findOneBy(array $criteria, array $orderBy = null)
 * @method Registration[]    findAll()
 * @method Registration[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class RegistrationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Registration::class);
    }

    public function getIgorUids()
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
        select id, igor_uid from registration
        ";

        $stmt = $conn->prepare($sql);
        $resultSet = $stmt->executeQuery();

        return $resultSet->fetchAllAssociative();
    }

    public function getIds(): array
    {
        $qb = $this->createQueryBuilder('sg')
            ->select('sg.id');

        return array_column($qb->getQuery()->getScalarResult(), 'id');
    }

    public function delete($ids)
    {
        if (empty($ids)) {
            return;
        }
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            delete from log_hp_soap where registration_id in (" . implode(',', $ids) . ");
            delete from registration where id in (" . implode(',', $ids) . ");
        ";

        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();
    }

    public function markToSync(): void
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = "
            update hp_object 
                inner join student on hp_object.student_id = student.id
                inner join registration on student.id = registration.student_id
            set hp_object.registration_to_sync=true
            where registration.to_sync = true;
        ";
        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();

        $sql = "
            update registration
            set registration.to_sync=false
            where registration.to_sync = true;
        ";

        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();
    }


    public function findDateToDesactivateForStudent($id360Group): array
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = "SELECT
   MAX(r.stop_at + INTERVAL 60 DAY) AS stop_at
FROM registration r
         JOIN class_group cg ON r.classgroup_id = cg.id
        JOIN learning360_object l ON (r.classgroup_id = l.promotion_id or r.classgroup_id = l.td_id)
WHERE l.learning360_uid = :id360
AND (cg.type = 'Promotion' OR cg.type = 'Td');
";

        $stmt = $conn->prepare($sql);
        $stmt->bindValue('id360', $id360Group);

        return $stmt->executeQuery()->fetchAllAssociative();
    }
}
