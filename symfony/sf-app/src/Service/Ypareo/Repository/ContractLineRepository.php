<?php

namespace App\Service\Ypareo\Repository;

use App\Enum\YpareoResourceEnum;

class ContractLineRepository extends AbstractRepository
{
    public function findAll(): string
    {
        $qb = $this->createQueryBuilder();

        return $qb
            ->select(
                'cmd.code_contrat_mission_detail AS ypareo_uid',
                'cmd.code_contrat_mission AS contract',
                'ie.id_base_externe AS action_production',
                'cmd.code_type_cours AS course_type',
                'cmd.prix AS cost',
            )
            ->from('contrat_mission_detail', 'cmd')
            ->innerJoin(
                'cmd',
                'identifiant_externe',
                'ie',
                $qb->expr()->and(
                    $qb->expr()->eq('ie.code_ressource', 'cmd.code_groupe'),
                    $qb->expr()->eq('ie.type_ressource', ':ypareoGroupResource'),
                    $qb->expr()->isNotNull('cmd.code_type_cours'),
                )
            )
            ->setParameter(
                'ypareoGroupResource',
                YpareoResourceEnum::GROUP->value
            )
            ->getInterpolatedSql();
    }
}
