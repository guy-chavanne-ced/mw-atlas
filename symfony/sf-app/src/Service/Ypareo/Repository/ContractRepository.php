<?php

namespace App\Service\Ypareo\Repository;

class ContractRepository extends AbstractRepository
{
    public function findAll(): string
    {
        $qb = $this->createQueryBuilder();

        return $qb
            ->select(
                'cm.code_contrat_mission AS ypareo_uid',
                'cm.code_personnel AS teacher',
                'cm.code_site AS accounting_establishment',
                "CASE WHEN 1 = cm.is_signe THEN 'signed' ELSE 'to sign' END AS contract_status",
                'tm.abrege_type_mission AS standard_contract',
                'cm.date_deb AS start_at',
                'cm.date_fin AS stop_at',
                'cm.numero_avenant AS amendment_contract_number',
            )
            ->from('contrat_mission', 'cm')
            ->innerJoin(
                'cm',
                'type_mission',
                'tm',
                $qb->expr()->and(
                    $qb->expr()->eq('tm.code_type_mission', 'cm.code_type_mission')
                )
            )
            ->getInterpolatedSql();
    }
}
