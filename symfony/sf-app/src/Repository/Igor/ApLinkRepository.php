<?php

namespace App\Repository\Igor;

use App\Entity\Igor\ApLink;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ApLink>
 *
 * @method ApLink|null find($id, $lockMode = null, $lockVersion = null)
 * @method ApLink|null findOneBy(array $criteria, array $orderBy = null)
 * @method ApLink[]    findAll()
 * @method ApLink[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ApLinkRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ApLink::class);
    }

    public function getIdsInIgor(): array
    {
        $qb = $this->createQueryBuilder('a')
            ->select('a.id');

        return array_column($qb->getQuery()->getScalarResult(), 'id');
    }

    public function findForImport($data): ?ApLink
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.sharedAp = :sharedAp')
            ->setParameter('sharedAp', $data['sharedAp'])
            ->andWhere('a.linkedAp = :linkedAp')
            ->setParameter('linkedAp', $data['linkedAp'])
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function delete($ids)
    {
        if (empty($ids)) {
            return;
        }
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            delete from ap_link where id in (" . implode(',', $ids) . ");
        ";

        $stmt = $conn->prepare($sql);
        $stmt->executeQuery();
    }
}
