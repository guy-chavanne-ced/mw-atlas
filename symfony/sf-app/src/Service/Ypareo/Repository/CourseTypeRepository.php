<?php

namespace App\Service\Ypareo\Repository;

class CourseTypeRepository extends AbstractRepository
{
    public function findAll(): string
    {
        $qb = $this->createQueryBuilder();

        return $qb
            ->select(
                'tc.code_type_cours AS ypareo_uid',
                'tc.nom_type_cours',
            )
            ->from('type_cours', 'tc')
            ->getInterpolatedSql();
    }
}
