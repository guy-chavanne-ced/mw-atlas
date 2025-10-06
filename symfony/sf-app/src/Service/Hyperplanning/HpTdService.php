<?php

namespace App\Service\Hyperplanning;

use App\Entity\Hp\HpTd;
use App\Entity\Hp\LogHpSoap;
use App\Entity\Hp\Td;
use App\Entity\Igor\ApLink;
use App\Entity\Year;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;

class HpTdService extends HpService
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
        $classname = 'Td';
        $this->initFamilies(
            $this->hp_families['family_use'][$classname],
            array_intersect($this->hp_families['family_use'][$classname], $this->hp_families['mapped_family'])
        );
    }

    protected function getHpStatus($obj, Year $year): string
    {
        /** @var Td $obj */
        $status = parent::getHpStatus($obj, $year);

        $status === 'CREATION_NEEDED'
        && $obj->getActionProduction()->getPromotion()?->getHpPartition($year)?->getHpUid() === null
        && $status = 'NOTHING_TO_DO';

        !$obj->isInIgor()
        && $obj->isInHp($year)
        && null !== $obj->getHpObject($year)->getHpUid()
        && $status = 'DELETE_NEEDED';

        return $status;
    }

    public function tdSync(Td &$td, Year $year): bool
    {
        $status = $this->getHpStatus($td, $year);
        $toPersist = false;

        if ($status === 'NOTHING_TO_DO') {
            if ($td->getHpObject($year)?->isToSync() === true) {
                $toPersist = true;
                $td->getHpObject($year)->setToSync(false);
            }
        }

        if ($status === 'DELETE_NEEDED') {
            ['error' => $error] = $this->call('SupprimerTDOption', $td)(
                $td->getHpObject($year)->getHpUid()
            );
            !$error
            && $td->getHpObject($year)->setHpUid(null) && $toPersist = true;

            $error && $status = 'UPDATE_NEEDED';
        }

        if ($status === 'CREATION_NEEDED') {
            ['res' => $hpUid, 'error' => $error]
                = $this->call('CreerTDAvecIdentifiant', $td)(
                    $td->getPartitionUid($year),
                    $td->getHpName(),
                    $td->getHpCode(),
                    $td->getHpIdentifier(),
                );

            if ('OBJECT_EXIST' === $error) {
                ['res' => $hpUid] =
                    $this->call('AccederTDParPartitionNomEtCode', $td)(
                        $td->getPartitionUid($year),
                        $td->getHpName(),
                        $td->getHpCode(),
                    );
            }

            if ($hpUid) {
                $hpObject = $td->getHpObject($year);
                if (!$hpObject) {
                    $hpObject = new HpTd();
                    $hpObject->setYear($year);
                    $td->addHpObject($hpObject);
                }
                $hpObject
                    ->setToSync(false)
                    ->setHpUid($hpUid);
            }
            $toPersist = true; //todo: a remonter dans le if??
        }

        if (
            ($status === 'CREATION_NEEDED' && isset($hpUid))
            || $status === 'UPDATE_NEEDED'
            || $status === 'INACTIVE_NEEDED'
        ) {
            $this->call('ModifierIdentifiantTDOption', $td)(
                $td->getHpObject($year)->getHpUid(),
                $td->getHpIdentifier(),
            );
            $td->getHpName()
            && $this->call('ModifierNomTDOption', $td)(
                $td->getHpObject($year)->getHpUid(),
                $td->getHpName(),
            );

            try {
                $td->getHpLongName()
                && $this->call('ModifierLibelleLongTDOption', $td)(
                    $td->getHpObject($year)->getHpUid(),
                    $td->getHpLongName(),
                );
            } catch (\Exception $e) {
                if ('SELON_ACTION_ERROR' === $e->getMessage()) {
                    $log = new LogHpSoap();
                    $log->setTd($td);
                    $log->setMessage('Unauthorized label');
                    $log->setMessage(
                        'Unauthorized label "SELON ACTION": td.getHpLongName() with igorUid:'
                        . $td->getIgorUid()
                    );
                    $log->setType('warning');
                    $this->entityManager->persist($log);
                    $this->entityManager->flush($log);
                }
            }

            //transpose families values
            $familiesValue = $this->transposeFamiliesValues($this->getHpOptions($td));

            //write into Hp Families
            foreach ($familiesValue as $familyName => $labels) {
                $labels
                && $this->setFamilyValues(
                    'TDOption',
                    $td->getHpObject($year)->getHpUid(),
                    $labels,
                    $familyName
                );
            }

            $td->getHpObject($year)->setToSync(false);

            $toPersist = true;
        }

        return $toPersist;
    }

    public function getHpOptions(Td $td): array
    {
        $schools = [];
        $brand = $td->getActionProduction()->getTrainingPeriod()?->getBrand() ?: '';
        $campus = $td->getActionProduction()->getTrainingPeriod()?->getRegion()?->getCampus() ?: '';
        $brand && $campus && $schools[] = "$brand $campus";

        /** @var ApLink $apLink */
        foreach ($td->getActionProduction()->getApLinks() ?: [] as $apLink) {
            ($apLink->getLinkedAp()->getTrainingPeriod()?->getRegion()?->getCampus()
                && $apLink->getLinkedAp()?->getTrainingPeriod()?->getBrand())
            && $schools[] = $apLink->getLinkedAp()?->getTrainingPeriod()?->getBrand()
                . ' '
                . $apLink->getLinkedAp()->getTrainingPeriod()?->getRegion()?->getCampus();
        }
        $schools = array_unique($schools);

        if ($td->getActionProduction()->isIsPublic()) {
            if (count($td->getActionProduction()->getApLinks()) > 0) {
                $sharingStatus = 'Partagé';
            } else {
                $sharingStatus = 'Public';
            }
        } else {
            $sharingStatus = 'Privé';
        }

        return [
            'MARQUE' => [$td->getActionProduction()->getTrainingPeriod()?->getBrand()?->getIgorShortName() ?: ''],
            'ECOLE' => array_unique($schools),
            'VILLE' => [
                $td->getActionProduction()->getTrainingPeriod()?->getRegion()?->getCampus()?->getHpName() ?: ''
            ],
            'ANNEE SCOLAIRE' => [$td->getSchoolYear()],
            'STATUT BD IGOR' => $td->isInIgor() ? ['Actif'] : ['Supprimé'],
            'STATUT AP IGOR' => [$td->getActionProduction()->getIgorStatus()],
            'IGOR - AP PARTAGEE' => [$sharingStatus],
        ];
    }
}
