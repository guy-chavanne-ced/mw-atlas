<?php

namespace App\Service\Ypareo\Repository;

class StandardContractRepository extends AbstractRepository
{
    public function findAll(): string
    {
        $qb = $this->createQueryBuilder();

        return $qb
            ->select(
                'tm.code_type_mission',
                'tm.nom_type_mission',
            )
            ->from('type_mission', 'tm')
            ->getInterpolatedSql()
        ;
    }
}
