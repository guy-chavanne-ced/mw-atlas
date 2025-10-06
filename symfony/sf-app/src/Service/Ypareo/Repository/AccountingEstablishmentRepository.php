<?php

namespace App\Service\Ypareo\Repository;

use App\Enum\YpareoResourceEnum;

class AccountingEstablishmentRepository extends AbstractRepository
{
    public function getIgorAndYpareoAccountingEstablishmentIds(): string
    {
        $qb = $this->createQueryBuilder();

        return $qb
            ->select(
                'ie.id_base_externe AS igor_uid',
                's.code_site AS ypareo_uid',
            )
            ->from('site', 's')
            ->innerJoin(
                's',
                'identifiant_externe',
                'ie',
                $qb->expr()->and(
                    $qb->expr()->eq('ie.code_ressource', 's.code_site'),
                    $qb->expr()->eq('ie.type_ressource', ':ypareoAccountingEstablishmentResource')
                )
            )
            ->setParameter(
                'ypareoAccountingEstablishmentResource',
                YpareoResourceEnum::ACCOUNTING_ESTABLISHMENT->value
            )
            ->getInterpolatedSql();
    }

    public function findAll(): string
    {
        $qb = $this->createQueryBuilder();

        return $qb
            ->select(
                'ie.id_base_externe AS igor_uid',
                's.code_site AS ypareo_uid, s.nom_site',
            )
            ->from('site', 's')
            ->innerJoin(
                's',
                'identifiant_externe',
                'ie',
                $qb->expr()->and(
                    $qb->expr()->eq('ie.code_ressource', 's.code_site'),
                    $qb->expr()->eq('ie.type_ressource', ':ypareoAccountingEstablishmentResource')
                )
            )
            ->setParameter(
                'ypareoAccountingEstablishmentResource',
                YpareoResourceEnum::ACCOUNTING_ESTABLISHMENT->value
            )
            ->getInterpolatedSql();
    }
}
