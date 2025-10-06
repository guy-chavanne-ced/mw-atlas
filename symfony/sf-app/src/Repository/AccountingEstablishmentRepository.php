<?php

namespace App\Repository;

use App\Entity\Igor\Brand;
use App\Entity\Igor\Campus;
use App\Entity\AccountingEstablishment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method AccountingEstablishment|null find($id, $lockMode = null, $lockVersion = null)
 * @method AccountingEstablishment|null findOneBy(array $criteria, array $orderBy = null)
 * @method AccountingEstablishment[]    findAll()
 * @method AccountingEstablishment[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class AccountingEstablishmentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AccountingEstablishment::class);
    }

    public function getByBrandAndCampus(?Brand $brand, ?Campus $campus)
    {
        if ($brand === null || $campus === null) {
            return [];
        }

        $qb = $this->createQueryBuilder('ae')
            ->join('ae.schoolEstablishments', 'sae')
            ->join('sae.school', 's')
            ->join('s.region', 'r')
            ->andWhere('s.brand = :brand')
            ->andWhere('r.campus = :campus')
            ->setParameter('brand', $brand)
            ->setParameter('campus', $campus);

        return $qb->getQuery()->getResult();
    }

    public function getByBrand(?Brand $brand)
    {
        if ($brand === null) {
            return [];
        }

        $qb = $this->createQueryBuilder('ae')
            ->join('ae.schoolEstablishments', 'sae')
            ->join('sae.school', 's')
            ->andWhere('s.brand = :brand')
            ->setParameter('brand', $brand);

        return $qb->getQuery()->getResult();
    }

    public function getAccountingEstablishmentToSync()
    {
        $qb = $this->createQueryBuilder('ae')
            ->andWhere('ae.toSync = :true')
            ->setParameter('true', true);

        return $qb->getQuery()->getResult();
    }

    public function getIdsInYpareo(): array
    {
        $qb = $this->createQueryBuilder('ae');

        return $qb
            ->select('ae.id')
            ->andWhere($qb->expr()->isNotNull('ae.ypareoUid'))
            ->andWhere($qb->expr()->eq('ae.inYpareo', ':inYpareo'))
            ->setParameter('inYpareo', true)
            ->getQuery()
            ->getSingleColumnResult()
        ;
    }

    public function markNotInYpareo(array $ids): void
    {
        $qb = $this->createQueryBuilder('ae');

        $qb->update()
            ->set('ae.ypareoUid', ':ypareoUid')
            ->set('ae.inYpareo', ':inYpareo')
            ->set('ae.toSync', ':toSync')
            ->setParameter('ypareoUid', null)
            ->setParameter('inYpareo', false)
            ->setParameter('toSync', true)
            ->where('ae.id in (:ids)')
            ->setParameter('ids', $ids)
            ->getQuery()
            ->execute()
        ;
    }

    public function getYpareoUids()
    {
        $qb = $this->createQueryBuilder('ae');

        return \array_column(
            $qb
                ->select('ae.id, ae.ypareoUid')
                ->andWhere($qb->expr()->isNotNull('ae.ypareoUid'))
                ->getQuery()
                ->getArrayResult(),
            'id',
            'ypareoUid'
        );
    }
}
