<?php

namespace App\Service\Hyperplanning;

use App\Entity\Hp\HpStudent;
use App\Entity\Hp\LogHpSoap;
use App\Entity\Student;
use App\Entity\Year;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;

class HpStudentService extends HpService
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
        $classname = 'Student';
        $this->initFamilies(
            $this->hp_families['family_use'][$classname],
            array_intersect($this->hp_families['family_use'][$classname], $this->hp_families['mapped_family'])
        );
    }

    protected function getHpStatus($obj, Year $year): string
    {
        $status = parent::getHpStatus($obj, $year);

        $status === 'CREATION_NEEDED'
        && $obj->getRegistrations()->count() === 0
        && $status = 'NO_REGISTRATION';

        return $status;
    }

    public function studentSync(Student &$student, Year $year): bool
    {
        $status = $this->getHpStatus($student, $year);
        $toPersist = false;

        if ($status === 'NOTHING_TO_DO') {
            if ($student->getHpObject($year)?->isToSync() === true) {
                $toPersist = true;
                $student->getHpObject($year)->setToSync(false);
            }
        }

        if ($status === 'CREATION_NEEDED') {
            ['res' => $hpUid, 'error' => $error]
                = $this->call('CreerEtudiantAvecIdentifiant', $student)(
                    $student->getHpLastName(),
                    $student->getHpFirstName(),
                    $student->getHpBirthDate(),
                    $student->getIgorUid()
                );

            if ('OBJECT_EXIST' === $error) {
                ['res' => $hpUid]
                    = $this->call('AccederEtudiantParIdentifiant', $student)(
                        $student->getIgorUid()
                    );
            }

            if ($hpUid) {
                $hpObject = $student->getHpObject($year);
                if (!$hpObject) {
                    $hpObject = new HpStudent();
                    $hpObject->setYear($year);
                    $student->addHpObject($hpObject);
                }
                $hpObject
                    ->setToSync(false)
                    ->setHpUid($hpUid);

                $this->log(
                    [
                        'action' => 'student_creation',
                        'context' =>
                            [
                                'igorUid' => $student->getIgorUid(),
                                'hpUid' => $student->getHpObject($year)->getHpUid(),
                            ],
                    ]
                );
            }
            $toPersist = true; //todo: a remonter dans le if??
        }

        if (($status === 'CREATION_NEEDED' && $hpUid) || $status === 'UPDATE_NEEDED') {
            $status === 'UPDATE_NEEDED' &&
            $this->call('ModifierNomEtudiant', $student)(
                $student->getHpObject($year)->getHpUid(),
                $student->getHpLastName()
            );

            $status === 'UPDATE_NEEDED' &&
            $this->call('ModifierPrenomEtudiant', $student)(
                $student->getHpObject($year)->getHpUid(),
                $student->getHpFirstName()
            );

            $this->call('ModifierCiviliteEtudiant', $student)(
                $student->getHpObject($year)->getHpUid(),
                $student->getHpCivility()
            );

            $student->getINECode() && $student->getINECode() !== 'NULL'
            && $this->call('ModifierNumeroINEEtudiant', $student)(
                $student->getHpObject($year)->getHpUid(),
                $student->getHpINECode()
            );

            $this->call('ModifierDateDeNaissanceEtudiant', $student)(
                $student->getHpObject($year)->getHpUid(),
                $student->getHpBirthDate()
            );

            $this->call('ModifierSexeEtudiant', $student)(
                $student->getHpObject($year)->getHpUid(),
                $student->getHpSex()
            );

            $this->call('ModifierTelephonePortableEtudiant', $student)(
                $student->getHpObject($year)->getHpUid(),
                $student->getHpCellNumber()
            );

            $this->call('ModifierEMailEtudiant', $student)(
                $student->getHpObject($year)->getHpUid(),
                $student->getHpEmailAddress()
            );

            $student->getHpEmailAddress()
            && $this->call('ModifierIdentifiantConnexionEtudiant', $student)(
                $student->getHpObject($year)->getHpUid(),
                $student->getHpEmailAddress()
            );

            //transpose families values
            $familiesValue = $this->transposeFamiliesValues($student->getHpOptions());

            //write into Hp Families
            foreach ($familiesValue as $famille => $value) {
//                $value &&
                $this->setFamilyValues(
                    'Etudiant',
                    $student->getHpObject($year)->getHpUid(),
                    $value,
                    $famille
                );
            }

            $toPersist = true;
            $student->getHpObject($year)->setToSync(false);
        }

        if ($status === 'NO_REGISTRATION') {
            $log = new LogHpSoap();
            $log
                ->setStudent($student)
                ->setMessage('no registration')
                ->setType('info');
            $this->entityManager->persist($log);
            $student->getHpObject($year)->setToSync(false);
            $toPersist = true;
        }
        if ($status === 'DELETE_NEEDED') {
//            $toPersist=true;
        }
        return $toPersist;
    }
}
