<?php

namespace App\Service\Hyperplanning;

use App\Entity\Hp\HpTutor;
use App\Entity\Tutor;
use App\Entity\Year;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;

class HpTutorService extends HpService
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
        $classname = 'Tutor';
        $this->initFamilies(
            $this->hp_families['family_use'][$classname],
            array_intersect($this->hp_families['family_use'][$classname], $this->hp_families['mapped_family'])
        );
    }

    protected function getHpStatus($obj, Year $year): string
    {
        if ($obj->getApprenticeships()->first()->getCompany()->isInHp($year)) {
            return parent::getHpStatus($obj, $year);
        } else {
            return 'NOTHING_TO_DO';
        }
    }

    public function tutorSync(Tutor &$tutor, Year $year): bool
    {
        $status = $this->getHpStatus($tutor, $year);
        $toPersist = false;

        if ($status === 'NOTHING_TO_DO') {
            if ($tutor->getHpObject($year)?->isToSync() === true) {
                $toPersist = true;
                $tutor->getHpObject($year)->setToSync(false);
            }
        }

        if ($status === 'CREATION_NEEDED') {
            ['res' => $hpUid, 'error' => $error]
                = $this->call('CreerContactAvecIdentifiant', $tutor)(
                    $tutor->getName(),
                    $tutor->getFirstName(),
                    $tutor->getApprenticeships()->first()?->getCompany()->getHpObject($year)?->getHpUid(),
                    $tutor->getIgorUid()
                );

            if ('OBJECT_EXIST' === $error) {
                ['res' => $hpUid]
                    = $this->call('AccederContactParIdentifiant', $tutor)(
                        $tutor->getIgorUid()
                    );
            }

            if ($hpUid) {
                $hpObject = $tutor->getHpObject($year);
                if (!$hpObject) {
                    $hpObject = new HpTutor();
                    $hpObject->setYear($year);
                    $tutor->addHpObject($hpObject);
                }
                $hpObject
                    ->setToSync(false)
                    ->setHpUid($hpUid);

                $this->log(
                    [
                        'action' => 'company_creation',
                        'context' =>
                            [
                                'igorUid' => $tutor->getIgorUid(),
                                'hpUid' => $tutor->getHpObject($year)->getHpUid(),
                            ],
                    ]
                );
            }
            $toPersist = true; //todo: a remonter dans le if??
        }

        if (($status === 'CREATION_NEEDED' && $hpUid) || $status === 'UPDATE_NEEDED') {
//            foreach ($tutor->getApprenticeships() as $k => $apprenticeship) {
//                if ($k !== 0) {
//                    $this->call('AjouterEntrepriseContact', $tutor)(
//                        $tutor->getHpObject($year)->getHpUid(),
//                        $apprenticeship->getCompany()->getHpObject($year)->getHpUid()
//                    );
//                }
//                if ($apprenticeship->getHpUid($year)) {
//                    $this->call('ModifierEstMaitreStageEntreprise', $tutor)(
//                        $apprenticeship->getHpUid($year),
//                        $tutor->getHpObject($year)->getHpUid(),
//                        true
//                    );
//                }
//            }
            $this->call('AutorisationReceptionEMailContact', $tutor)(
                $tutor->getHpObject($year)->getHpUid(),
                true
            );
            $this->call('ModifierEMailContact', $tutor)(
                $tutor->getHpObject($year)->getHpUid(),
                $tutor->getEmail()
            );
            $this->call('TelephonePortableContact', $tutor)(
                $tutor->getHpObject($year)->getHpUid(),
                $tutor->getPhone()
            );

//            //transpose families values
//            $familiesValue = $this->transposeFamiliesValues($company->getHpOptions());
//
//            //write into Hp Families
//            foreach ($familiesValue as $famille => $value) {
////                $value &&
//                $this->setFamilyValues(
//                    'Etudiant',
//                    $student->getHpObject($year)->getHpUid(),
//                    $value,
//                    $famille
//                );
//            }

            $toPersist = true;
            $tutor->getHpObject($year)->setToSync(false);
        }

        if ($status === 'DELETE_NEEDED') {
//            $toPersist=true;
        }
        return $toPersist;
    }
}
