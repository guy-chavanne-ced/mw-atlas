<?php

namespace App\Service\Ypareo\Repository;

use App\Enum\YpareoResourceEnum;

class ComplementaryActivityRepository extends AbstractRepository
{
    public function findAll(): string
    {
        $qb = $this->createQueryBuilder();

        return $qb
            ->select(
                'gc.code_groupe_charge AS ypareo_uid',
                'cm.code_contrat_mission AS contract',
                'tc.nom_type_charge AS type',
                'gc.prix_unitaire AS cost',
                'gc.quantite AS quantity',
                'gc.date_charge AS application_date',
                'ie.id_base_externe AS action_production_code',
            )
            ->from('contrat_mission', 'cm')
            ->innerJoin(
                'cm',
                'groupe_charge',
                'gc',
                $qb->expr()->eq('gc.code_contrat_mission', 'cm.code_contrat_mission'),
            )
            ->innerJoin(
                'gc',
                'groupe',
                'g',
                $qb->expr()->eq('g.code_groupe', 'gc.code_groupe'),
            )
            ->innerJoin(
                'gc',
                'identifiant_externe',
                'ie',
                $qb->expr()->and(
                    $qb->expr()->eq('ie.code_ressource', 'g.code_groupe'),
                    $qb->expr()->eq('ie.type_ressource', ':ypareoGroupResource')
                )
            )
            ->innerJoin(
                'gc',
                'charge',
                'c',
                $qb->expr()->eq('c.code_charge', 'gc.code_charge'),
            )
            ->innerJoin(
                'c',
                'type_charge',
                'tc',
                $qb->expr()->eq('tc.code_type_charge', 'c.code_type_charge'),
            )
            ->setParameter(
                'ypareoGroupResource',
                YpareoResourceEnum::GROUP->value
            )
            ->getInterpolatedSql();
    }
}
