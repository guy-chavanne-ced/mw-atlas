<?php

namespace App\Service\Hyperplanning;

use App\Entity\Apprenticeship;
use App\Entity\Hp\HpApprenticeship;
use App\Entity\Year;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;

class HpApprenticeshipService extends HpService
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
        $classname = 'Apprenticeship';
        $this->initFamilies(
            $this->hp_families['family_use'][$classname],
            array_intersect($this->hp_families['family_use'][$classname], $this->hp_families['mapped_family'])
        );
    }

    public function apprenticeshipSync(Apprenticeship $apprenticeship, Year $year): bool
    {
        $status = $this->getHpStatus($apprenticeship, $year);
        $toPersist = false;

        if ($status === 'NOTHING_TO_DO') {
            if ($apprenticeship->getHpObject($year)?->isToSync() === true) {
                $toPersist = true;
                $apprenticeship->getHpObject($year)->setToSync(false);
            }
        }

        if ($status === 'CREATION_NEEDED') {
            if (
                !($apprenticeship->getStudent()->getHpObject($year)?->getHpUid()
                    && $apprenticeship->getCompany()->getHpObject($year)->getHpUid())
            ) {
                return false; // todo: Add log
            }
            ['res' => $hpUid, 'error' => $error]
                = $this->call('CreerAlternanceAvecEntreprise', $apprenticeship)(
                    $apprenticeship->getStudent()->getHpObject($year)->getHpUid(),
                    $apprenticeship->getCompany()->getHpObject($year)->getHpUid(),
                );

            if ('OBJECT_EXIST' === $error) {
                ['res' => $apprenticeshipsHpUids]
                    = $this->call('AccederAlternancesParEtudiant', $apprenticeship)(
                        $apprenticeship->getStudent()->getHpObject($year)->getHpUid()
                    );
                foreach ($apprenticeshipsHpUids as $apprenticeshipsHpUid) {
                    ['res' => $companyHpUid]
                        = $this->call('EntrepriseAlternance', $apprenticeship)(
                            $apprenticeshipsHpUid
                        );
                    if ($companyHpUid === $apprenticeship->getCompany()->getHpObject($year)->getHpUid()) {
                        $hpUid = $apprenticeshipsHpUid;
                    }
                }
            }

            if ($hpUid) {
                $hpObject = $apprenticeship->getHpObject($year);
                if (!$hpObject) {
                    $hpObject = new HpApprenticeship();
                    $hpObject->setYear($year);
                    $apprenticeship->addHpObject($hpObject);
                }
                $hpObject
                    ->setToSync(false)
                    ->setHpUid($hpUid);

                $this->log(
                    [
                        'action' => 'apprenticeship_creation',
                        'context' =>
                            [
                                'igorUid' => $apprenticeship->getIgorUid(),
                                'hpUid' => $apprenticeship->getHpObject($year)->getHpUid(),
                            ],
                    ]
                );
            }
            $toPersist = true; //todo: a remonter dans le if??
        }

        if (($status === 'CREATION_NEEDED' && $hpUid) || $status === 'UPDATE_NEEDED') {
//            $this->call('ModifierTypeContratAlternance')(
//                $apprenticeship->getHpObject($year)->getHpUid(),
//                'caApprentissage'
//            );

            if ($apprenticeship->getTutor()->getHpObject($year)?->getHpUid()) {
                $this->call('AjouterEntrepriseContact',)(
                    $apprenticeship->getTutor()->getHpObject($year)->getHpUid(),
                    $apprenticeship->getCompany()->getHpObject($year)->getHpUid()
                );

                $this->call('ModifierEstMaitreStageEntreprise')(
                    $apprenticeship->getCompany()->getHpObject($year)->getHpUid(),
                    $apprenticeship->getTutor()->getHpObject($year)->getHpUid(),
                    true
                );

                $this->call('AjouterMaitreTuteurAlternance')(
                    $apprenticeship->getHpObject($year)->getHpUid(),
                    $apprenticeship->getTutor()->getHpObject($year)->getHpUid()
                );
            }

            $this->call('ModifierDatesContratAlternance')(
                $apprenticeship->getHpObject($year)->getHpUid(),
                $apprenticeship->getApprenticeshipPeriods()->first()->getStartAt()->format('Y-m-d'),
                $apprenticeship->getApprenticeshipPeriods()->last()->getStopAt()->format('Y-m-d'),
            );

            $toPersist = true;
            $apprenticeship->getHpObject($year)->setToSync(false);
        }

        if ($status === 'DELETE_NEEDED') {
//            $toPersist=true;
        }
        return $toPersist;
    }
}
