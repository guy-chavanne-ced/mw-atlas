<?php

namespace App\Service\Ypareo\Repository;

use App\Enum\YpareoResourceEnum;

class TeacherRepository extends AbstractRepository
{
    public function getIgorAndYpareoTeacherIds(): string
    {
        $qb = $this->createQueryBuilder();

        return $qb
            ->select(
                'ie.id_base_externe AS igor_uid',
                'p.code_personnel AS ypareo_uid',
                'rde.texte_saisi AS social_security_number',
            )
            ->from('personnel', 'p')
            ->innerJoin(
                'p',
                'identifiant_externe',
                'ie',
                $qb->expr()->and(
                    $qb->expr()->eq('ie.code_ressource', 'p.code_personnel'),
                    $qb->expr()->eq('ie.type_ressource', ':ypareoTeacherResource')
                )
            )
            ->innerJoin(
                'p',
                'rub_detail_entite',
                'rde',
                $qb->expr()->eq('rde.code_ressource', 'p.code_personnel')
            )
            ->innerJoin(
                'rde',
                'rubrique',
                'r',
                $qb->expr()->eq('r.code_rubrique', 'rde.code_rubrique')
            )
            ->innerJoin(
                'r',
                'rub_par_onglet',
                'rpo',
                $qb->expr()->eq('rpo.code_rubrique', 'r.code_rubrique')
            )
            ->innerJoin(
                'rpo',
                'rub_onglet',
                'ro',
                $qb->expr()->eq('ro.code_rub_onglet', 'rpo.code_rub_onglet')
            )
            ->innerJoin(
                'ro',
                'rub_entite',
                're',
                $qb->expr()->and(
                    $qb->expr()->eq('re.code_rub_entite', 'ro.code_rub_entite'),
                    $qb->expr()->eq('re.type_ressource', ':ypareoTeacherResource')
                )
            )
            ->andWhere($qb->expr()->eq('p.plus_utilise', ':teacher_not_used'))
            ->andWhere($qb->expr()->isNotNull('rde.texte_saisi'))
            ->setParameter('ypareoTeacherResource', YpareoResourceEnum::TEACHER->value)
            ->setParameter('teacher_not_used', 0)
            ->getInterpolatedSql();
    }

    public function findAll(): string
    {
        $qb = $this->createQueryBuilder();

        return $qb
            ->select(
                'ie.id_base_externe AS igor_uid',
                'p.code_personnel AS ypareo_uid',
                'rde.texte_saisi AS social_security_number',
                'p.nom_personnel',
                'p.nom_jf',
                'p.prenom_personnel',
                'p.date_naissance',
                'c.abrege_civilite',
            )
            ->from('personnel', 'p')
            ->innerJoin(
                'p',
                'identifiant_externe',
                'ie',
                $qb->expr()->and(
                    $qb->expr()->eq('ie.code_ressource', 'p.code_personnel'),
                    $qb->expr()->eq('ie.type_ressource', ':ypareoTeacherResource')
                )
            )
            ->innerJoin('p', 'civilite', 'c', $qb->expr()->eq('c.code_civilite', 'p.code_civilite'))
            ->innerJoin(
                'p',
                'rub_detail_entite',
                'rde',
                $qb->expr()->eq('rde.code_ressource', 'p.code_personnel')
            )
            ->innerJoin(
                'rde',
                'rubrique',
                'r',
                $qb->expr()->eq('r.code_rubrique', 'rde.code_rubrique')
            )
            ->innerJoin(
                'r',
                'rub_par_onglet',
                'rpo',
                $qb->expr()->eq('rpo.code_rubrique', 'r.code_rubrique')
            )
            ->innerJoin(
                'rpo',
                'rub_onglet',
                'ro',
                $qb->expr()->eq('ro.code_rub_onglet', 'rpo.code_rub_onglet')
            )
            ->innerJoin(
                'ro',
                'rub_entite',
                're',
                $qb->expr()->and(
                    $qb->expr()->eq('re.code_rub_entite', 'ro.code_rub_entite'),
                    $qb->expr()->eq('re.type_ressource', ':ypareoTeacherResource')
                )
            )
            ->andWhere($qb->expr()->eq('p.plus_utilise', ':teacher_not_used'))
            ->andWhere($qb->expr()->isNotNull('rde.texte_saisi'))
            ->setParameter('ypareoTeacherResource', YpareoResourceEnum::TEACHER->value)
            ->setParameter('teacher_not_used', 0)
            ->getInterpolatedSql();
    }
}
