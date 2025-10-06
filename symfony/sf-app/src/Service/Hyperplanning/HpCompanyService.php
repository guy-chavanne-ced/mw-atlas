<?php

namespace App\Service\Hyperplanning;

use App\Entity\Company;
use App\Entity\Hp\HpCompany;
use App\Entity\Year;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;

class HpCompanyService extends HpService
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
        $classname = 'Company';
        $this->initFamilies(
            $this->hp_families['family_use'][$classname],
            array_intersect($this->hp_families['family_use'][$classname], $this->hp_families['mapped_family'])
        );
    }

    public function companySync(Company &$company, Year $year): bool
    {
        $status = $this->getHpStatus($company, $year);
        $toPersist = false;

        if ($status === 'NOTHING_TO_DO') {
            if ($company->getHpObject($year)?->isToSync() === true) {
                $toPersist = true;
                $company->getHpObject($year)->setToSync(false);
            }
        }

        if ($status === 'CREATION_NEEDED') {
            ['res' => $hpUid, 'error' => $error]
                = $this->call('CreerEntrepriseAvecIdentifiant', $company)(
                    $company->getName(),
                    $company->getIgorUid()
                );

            if ('OBJECT_EXIST' === $error) {
                ['res' => $hpUid]
                    = $this->call('AccederEntrepriseParIdentifiant', $company)(
                        $company->getIgorUid()
                    );
            }

            if ($hpUid) {
                $hpObject = $company->getHpObject($year);
                if (!$hpObject) {
                    $hpObject = new HpCompany();
                    $hpObject->setYear($year);
                    $company->addHpObject($hpObject);
                }
                $hpObject
                    ->setToSync(false)
                    ->setHpUid($hpUid);

                $this->log(
                    [
                        'action' => 'company_creation',
                        'context' =>
                            [
                                'igorUid' => $company->getIgorUid(),
                                'hpUid' => $company->getHpObject($year)->getHpUid(),
                            ],
                    ]
                );
            }
            $toPersist = true; //todo: a remonter dans le if??
        }

        if (($status === 'CREATION_NEEDED' && $hpUid) || $status === 'UPDATE_NEEDED') {
            $status === 'UPDATE_NEEDED' &&
            $this->call('ModifierIdentifiantEntreprise', $company)(
                $company->getHpObject($year)->getHpUid(),
                $company->getIgorUid()
            );

            $this->call('ModifierRaisonSocialeEntreprise', $company)(
                $company->getHpObject($year)->getHpUid(),
                $company->getName()
            );

            $this->call('ModifierNumeroSIRETEntreprise', $company)(
                $company->getHpObject($year)->getHpUid(),
                $company->getSiret()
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
            $company->getHpObject($year)->setToSync(false);
        }

        if ($status === 'DELETE_NEEDED') {
//            $toPersist=true;
        }
        return $toPersist;
    }
}
