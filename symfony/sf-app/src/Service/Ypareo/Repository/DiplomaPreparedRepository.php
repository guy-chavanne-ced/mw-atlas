<?php

namespace App\Service\Ypareo\Repository;

class DiplomaPreparedRepository extends AbstractRepository
{
    public function findAll(): string
    {
        $qb = $this->createQueryBuilder();

        return $qb
            ->select('dp.*')
            ->from('diplome_prepare', 'dp')
            ->getInterpolatedSql();
    }
}
