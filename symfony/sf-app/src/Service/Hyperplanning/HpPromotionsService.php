<?php

namespace App\Service\Hyperplanning;

use App\Entity\Hp\HpPartition;
use App\Entity\Hp\HpPromotion;
use App\Entity\Hp\LogHpSoap;
use App\Entity\Hp\Promotion;
use App\Entity\Hp\Td;
use App\Entity\Igor\ApLink;
use App\Entity\Year;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;

class HpPromotionsService extends HpService
{
    public function __construct(
        public $hp_families,
        LoggerInterface $logger,
        EntityManagerInterface $entityManager
    ) {
        parent::__construct($logger, $entityManager);
    }

    public function init(Year $year, $hpParameters)
    {
        parent::init($year, $hpParameters);
        $classname = 'Promotion';
        $this->initFamilies(
            $this->hp_families['family_use'][$classname],
            array_intersect($this->hp_families['family_use'][$classname], $this->hp_families['mapped_family'])
        );
    }

    protected function getHpStatus($obj, Year $year): string
    {
        $status = parent::getHpStatus($obj, $year);

        !$obj->isInIgor()
        && $obj->isInHp($year)
        && null !== $obj->getHpObject($year)->getHpUid()
        && $status = 'DELETE_NEEDED';

        return $status;
    }

    public function promotionSync(Promotion &$promotion, Year $year): bool
    {
        $this->log(
            [
                'action' => 'promotion_sync',
                'context' =>
                    [
                        'igorUid' => $promotion->getIgorUid(),
                    ],
            ]
        );
        $status = $this->getHpStatus($promotion, $year);
        $toPersist = false;

        if ($status === 'NOTHING_TO_DO') {
            if ($promotion->getHpObject($year)?->isToSync() === true) {
                $toPersist = true;
                $promotion->getHpObject($year)->setToSync(false);
            }
        }

        if ($status === 'DELETE_NEEDED') {
            $canBeDelete = true;
            /** @var Td $td */
            foreach ($promotion->getActionProduction()?->getTds() as $td) {
                if ($td->getHpObject($year)?->getHpUid() != null) {
                    $canBeDelete = false;
                }
            }

            if ($canBeDelete) {
                $error = null;
                if ($promotion->getHpPartition($year)?->getHpUid()) {
                    ['error' => $error] = $this->call('SupprimerPartition', $promotion)(
                        $promotion->getHpPartition($year)?->getHpUid()
                    );
                    !$error && $promotion->getHpPartition($year)->setHpUid(null) && $toPersist = true;
                }

                !$error
                && ['error' => $error] = $this->call('SupprimerPromotion', $promotion)(
                    $promotion->getHpObject($year)->getHpUid()
                );

                !$error && $promotion->getHpObject($year)->setHpUid(null) && $toPersist = true;
                $error && $status = 'UPDATE_NEEDED';
            }
        }

        if ($status === 'CREATION_NEEDED') {
            $hpUid = $error = null;

            try {
                $promotion->getHpName()
                && ['res' => $hpUid, 'error' => $error]
                    = $this->call('CreerPromotionAvecIdentifiant', $promotion)(
                        $promotion->getHpName(),
                        $promotion->getHpCode(),
                        $promotion->getHpIdentifier()
                    );
            } catch (\Exception $e) {
                if ('SELON_ACTION_ERROR' === $e->getMessage()) {
                    $log = new LogHpSoap();
                    $log->setPromotion($promotion);
                    $log->setMessage(
                        'Unauthorized label "SELON ACTION": promotion.getHpName() with igorUid:'
                        . $promotion->getIgorUid()
                    );
                    $log->setType('warning');
                    $this->entityManager->persist($log);
                    $this->entityManager->flush($log);
                }
            }

            if ('OBJECT_EXIST' === $error) {
                ['res' => $hpUid]
                    = $this->call('AccederPromotionParIdentifiant', $promotion)(
                        $promotion->getHpIdentifier()
                    );
            }

            if ($hpUid) {
                $hpObject = $promotion->getHpObject($year);
                if (!$hpObject) {
                    $hpObject = new HpPromotion();
                    $hpObject->setYear($year);
                    $promotion->addHpObject($hpObject);
                }
                $hpObject
                    ->setToSync(false)
                    ->setHpUid($hpUid);

                $this->log(
                    [
                        'action' => 'promotion_creation',
                        'context' =>
                            [
                                'igorUid' => $promotion->getIgorUid(),
                                'hpUid' => $promotion->getHpObject($year)->gethpuid(),
                            ],
                    ]
                );
            }
            $toPersist = true;
        }

        if (
            ($status === 'CREATION_NEEDED' && isset($hpUid))
            || $status === 'UPDATE_NEEDED'
            || $status === 'INACTIVE_NEEDED'
        ) {
            if ($status === 'UPDATE_NEEDED') {
                try {
                    $promotion->getHpName()
                    && $this->call('ModifierNomPromotion', $promotion)(
                        $promotion->getHpObject($year)->getHpUid(),
                        $promotion->getHpName()
                    );
                } catch (\Exception $e) {
                    if ('SELON_ACTION_ERROR' === $e->getMessage()) {
                        $log = new LogHpSoap();
                        $log->setPromotion($promotion);
                        $log->setMessage(
                            'Unauthorized label "SELON ACTION": promotion.getHpName() with igorUid:'
                            . $promotion->getIgorUid()
                        );
                        $log->setType('warning');
                        $this->entityManager->persist($log);
                        $this->entityManager->flush($log);
                    }
                }
            }

            try {
                $promotion->getHpLongName()
                && $this->call('ModifierLibelleLongPromotion', $promotion)(
                    $promotion->getHpObject($year)->getHpUid(),
                    $promotion->getHpLongName()
                );
            } catch (\Exception $e) {
                if ('SELON_ACTION_ERROR' === $e->getMessage()) {
                    $log = new LogHpSoap();
                    $log->setPromotion($promotion);
                    $log->setMessage(
                        'Unauthorized label "SELON ACTION": promotion.getHpLongName() with igorUid:'
                        . $promotion->getIgorUid()
                    );
                    $log->setType('warning');
                    $this->entityManager->persist($log);
                    $this->entityManager->flush($log);
                }
            }

            //transpose families values
            $familiesValue = $this->transposeFamiliesValues($this->getHpOptions($promotion));

            //write into Hp Families
            if ($promotion->getHpObject($year)->getHpUid()) {
                foreach ($familiesValue as $familyName => $labels) {
                    $labels
                    && $this->setFamilyValues(
                        'Promotion',
                        $promotion->getHpObject($year)->getHpUid(),
                        $labels,
                        $familyName
                    );
                }
            }

            $promotion->getHpObject($year)->setToSync(false);
            $this->log(
                [
                    'action' => 'promotion_update',
                    'context' =>
                        [
                            'igorUid' => $promotion->getIgorUid(),
                            'hpUid' => $promotion->getHpObject($year)->gethpuid(),
                        ],
                ]
            );
            $toPersist = true;
        }

        return $toPersist;
    }

    public function partitionsSync(Promotion &$promotion, Year $year): bool
    {
        $this->log(
            [
                'action' => 'partition_sync',
                'context' =>
                    [
                        'igorUid' => $promotion->getIgorUid(),
                    ],
            ]
        );

        $toPersist = false;
        $status = 'NOTHING_TO_DO';

        $promotion->isInIgor()
        && $promotion->getHpObject($year)?->getHpUid() !== null
        && count($promotion->getActionProduction()->getTds()) > 0
        && $promotion->getHpPartition($year)?->getHpUid() === null
        && $status = 'CREATION_NEEDED';

        !$promotion->isInIgor()
        && $promotion->getHpPartition($year)?->getHpUid() !== null
        && $status = 'DELETE_NEEDED';

        $promotion->getHpPartition($year)?->getHpUid() !== null
        && count($promotion->getActionProduction()->getTds()) == 0
        && $status = 'DELETE_NEEDED';

        if ($status === 'CREATION_NEEDED') {
            ['res' => $hpUid, 'error' => $error]
                = $this->call('CreerPartitionDeLaPromotion', $promotion)(
                    $promotion->getHpObject($year)->getHpUid(),
                    $promotion->getHpPartitionName(),
                );

            if ('OBJECT_EXIST' === $error) {
                ['res' => $hpUid]
                    = $this->call('AccederPartitionParPromotionEtNom', $promotion)(
                        $promotion->getHpObject($year)->getHpUid(),
                        $promotion->getHpPartitionName()
                    );
            }

            if ($hpUid) {
                $hpPartition = $promotion->getHpPartition($year);
                if (!$hpPartition) {
                    $hpPartition = new HpPartition();
                    $hpPartition->setYear($year);
                    $promotion->addHpPartition($hpPartition);
                }
                $hpPartition
                    ->setToSync(false)
                    ->setHpUid($hpUid);
                $this->log(
                    [
                        'action' => 'partition_creation',
                        'context' =>
                            [
                                'igorUid' => $promotion->getIgorUid(),
                                'hpUid' => $promotion->getHpPartition($year)->gethpuid(),
                            ],
                    ]
                );
            }
            $toPersist = true; //todo: remonter dans le if??
        }

        return $toPersist;
    }

    public function getHpOptions(Promotion $promotion): array
    {
        $schools = [];
        $brand = $promotion->getActionProduction()->getTrainingPeriod()?->getBrand() ?: '';
        $campus = $promotion->getActionProduction()->getTrainingPeriod()?->getRegion()->getCampus() ?: '';
        $brand && $campus && $schools[] = "$brand $campus";

        /** @var ApLink $apLink */
        foreach ($promotion->getActionProduction()->getApLinks() ?: [] as $apLink) {
            ($apLink->getLinkedAp()?->getTrainingPeriod()?->getRegion()?->getCampus()
                && $apLink->getLinkedAp()?->getTrainingPeriod()?->getBrand())
            && $schools[] = $apLink->getLinkedAp()?->getTrainingPeriod()?->getBrand()
                . ' '
                . $apLink->getLinkedAp()->getTrainingPeriod()?->getRegion()->getCampus();
        }
        $schools = array_unique($schools);
        sort($schools);

        if ($promotion->getActionProduction()->isIsPublic()) {
            if (count($promotion->getActionProduction()->getApLinks()) > 0) {
                $sharingStatus = 'Partagé';
            } else {
                $sharingStatus = 'Public';
            }
        } else {
            $sharingStatus = 'Privé';
        }

        return [
            'MARQUE' => [$promotion->getActionProduction()->getTrainingPeriod()?->getBrand()->getIgorShortName() ?: ''],
            'ECOLE' => array_unique($schools),
            'VILLE' => [
                $promotion->getActionProduction()->getTrainingPeriod()?->getRegion()->getCampus()?->getHpName() ?: ''
            ],
            'ANNEE SCOLAIRE' => [$promotion->getSchoolYear()],
            'STATUT BD IGOR' => $promotion->isInIgor() ? ['Actif'] : ['Supprimé'],
            'STATUT AP IGOR' => [$promotion->getActionProduction()->getIgorStatus()],
            'IGOR - AP PARTAGEE' => [$sharingStatus],
        ];
    }
}
