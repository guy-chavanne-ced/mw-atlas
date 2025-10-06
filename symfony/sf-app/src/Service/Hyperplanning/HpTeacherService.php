<?php

namespace App\Service\Hyperplanning;

use App\Entity\Contract;
use App\Entity\ContractLine;
use App\Entity\Hp\HpTeacher;
use App\Entity\Igor\Course;
use App\Entity\Teacher;
use App\Entity\SchoolEstablishment;
use App\Entity\Year;
use App\Service\YearService;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\Service\Attribute\Required;

class HpTeacherService extends HpService
{
    #[Required] public YearService $yearService;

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
        $classname = 'Teacher';
        $this->initFamilies(
            $this->hp_families['family_use'][$classname],
            array_intersect($this->hp_families['family_use'][$classname], $this->hp_families['mapped_family'])
        );
    }

    protected function getHpStatus($obj, Year $year): string
    {
        /** @var Teacher $obj */
        $status = parent::getHpStatus($obj, $year);

        !$obj->isInIgor()
        && $obj->isInHp($year)
        && null !== $obj->getHpObject($year)->getHpUid()
        && $status = 'DELETE_NEEDED';

        return $status;
    }

    public function teacherSync(Teacher &$teacher, Year $year): bool
    {
        $status = $this->getHpStatus($teacher, $year);
        $toPersist = false;

        if ($status === 'NOTHING_TO_DO') {
            if ($teacher->getHpObject($year)?->isToSync() === true) {
                $toPersist = true;
                $teacher->getHpObject($year)->setToSync(false);
            }
        }

        if ($status === 'DELETE_NEEDED') {
            ['error' => $error]
                = $this->call('SupprimerEnseignant', $teacher)($teacher->getHpObject($year)->getHpUid());

            !$error && $teacher->getHpObject($year)->setHpUid(null) && $toPersist = true;
            $error && $status = 'UPDATE_NEEDED';
        }

        if ($status === 'CREATION_NEEDED') {
            ['res' => $hpUid, 'error' => $error]
                = $this->call('CreerEnseignantAvecIdentifiant', $teacher)(
                    $teacher->getHpLastName(),
                    $teacher->getHpFirstName(),
                    $teacher->getHpCode(),
                    $teacher->getHpIdentifier()
                );

            if ('OBJECT_EXIST' === $error) {
                ['res' => $hpUid]
                    = $this->call('AccederEnseignantParIdentifiant', $teacher)(
                        $teacher->getHpIdentifier()
                    );
            }

            if ($hpUid) {
                $hpObject = $teacher->getHpObject($year);
                if (!$hpObject) {
                    $hpObject = new HpTeacher();
                    $hpObject->setYear($year);
                    $teacher->addHpObject($hpObject);
                }
                $hpObject
                    ->setToSync(false)
                    ->setHpUid($hpUid);

                $this->log(
                    [
                        'action' => 'teacher_creation',
                        'context' =>
                            [
                                'igorUid' => $teacher->getIgorUid(),
                                'hpUid' => $teacher->getHpObject($year)->getHpUid(),
                            ],
                    ]
                );
            }
            $toPersist = true;
        }

        if ($status === 'CREATION_NEEDED' || $status === 'UPDATE_NEEDED') {
            $this->call('ModifierCiviliteEnseignant', $teacher)(
                $teacher->getHpObject($year)->getHpUid(),
                $teacher->getHpCivility()
            );
            $this->call('ModifierNomEnseignant', $teacher)(
                $teacher->getHpObject($year)->getHpUid(),
                $teacher->getHpLastName()
            );
            $this->call('ModifierPrenomEnseignant', $teacher)(
                $teacher->getHpObject($year)->getHpUid(),
                $teacher->getHpFirstName()
            );
            $this->call('ModifierEMailEnseignant', $teacher)(
                $teacher->getHpObject($year)->getHpUid(),
                $teacher->getHpEmailAddress()
            );
            $this->call('ModifierEMail2Enseignant', $teacher)(
                $teacher->getHpObject($year)->getHpUid(),
                $teacher->getHpEmailAddress2()
            );
            $this->call('ModifierTelephonePortableEnseignant', $teacher)(
                $teacher->getHpObject($year)->getHpUid(),
                $teacher->getHpCellNumber()
            );
            $teacher->getHpLogin()
            && $this->call('ModifierIdentifiantConnexionEnseignant', $teacher)(
                $teacher->getHpObject($year)->getHpUid(),
                $teacher->getHpLogin()
            );
            $teacher->getBirthDate()
            && $this->call('ModifierDateDeNaissanceEnseignant', $teacher)(
                $teacher->getHpObject($year)->getHpUid(),
                $teacher->getHpBirthDate()
            );

            //transpose families values
            $familiesValue = $this->transposeFamiliesValues($this->getHpOptions($teacher, $year));

            //write into Hp Families
            foreach ($familiesValue as $familyName => $labels) {
//                $labels &&
                $this->setFamilyValues(
                    'Enseignant',
                    $teacher->getHpObject($year)->getHpUid(),
                    $labels,
                    $familyName
                );
            }

            $toPersist = true;
            $teacher->getHpObject($year)->setToSync(false);
        }

        return $toPersist;
    }

    public function getHpOptions(Teacher $teacher, Year $year): array
    {
        $schools = [];
        $contractTypes = [];
        $contracts = [];
        $brands = [];
        $cities = [];
        /** @var Contract $contract */
        foreach ($teacher->getContracts($year) as $contract) {
            if ($contract->getStatus() === 'Annulé') {
                continue;
            }

            if (
                $contract->isActiveBetween(
                    $this->yearService->getPreviousYear($year)->getStartAt(),
                    $year->getStopAt()
                )
            ) {
                $standardContractLabel = $contract->getStandardContract()?->getLabel();
                $contractTypes[] = $contract->getStandardContract();

                $contracts[] =
                    vsprintf("%s - %s - %s/%s - %s - %s", [
                        $contract->getAccountingEstablishment()?->getName() ?: '(Etab vide)',
                        $standardContractLabel,
                        $contract->getYpareoUid(),
                        $contract->getAmendmentContractNumber(),
                        $contract->getStartAt()->format('d/m/Y'),
                        $contract->getStopAt() ? $contract->getStopAt()->format('d/m/Y') : 'en cours',
                    ]);

                $schoolEstablishments = $contract->getAccountingEstablishment()?->getSchoolEstablishments() ?: [];

                /** @var SchoolEstablishment $schoolEstablishment */
                foreach ($schoolEstablishments as $schoolEstablishment) {
                    $schools[] = $schoolEstablishment->getSchool()->getBrand()->getIgorLongName();
                }

                /** @var ContractLine $line */
                foreach ($contract->getContractLines() as $line) {
                    if ($line->getCampus()) {
                        $cities[] = $line->getCampus()->getHpName();
                    }
                    if ($line->getBrand()) {
                        $brands[] = $line->getBrand()?->getIgorShortName();
                    }
                }
            } else {
                //todo: verifier si le if est encore utile apres $teacher->getContracts($year)
            }
        }

        $schools = array_unique($schools);
        $brands = array_unique($brands);
        $cities = array_unique($cities);

        if (count($contracts) === 0) {
            $status = 'Pas de contrat';
        } else {
            $coursesWithNoAffectation = $this->entityManager->getRepository(Course::class)->findBy(
                ['teacher' => $teacher, 'contract' => null]
            );
            if (count($coursesWithNoAffectation) > 0) {
                $status = 'Certains cours n\'ont pas de contrat';
            } else {
                $status = 'Tous les cours ont un contrat';
            }
        }

        return [
            'MARQUE' => $brands,
            'CONTRAT' => $contracts,
            'CONTRAT [ECOLE]' => $schools,
            'CONTRAT [ETAT]' => [$status],
            'CONTRAT [TYPE]' => array_unique($contractTypes),
            'DESYNCHRO [MWTOHYP]' => count($schools) === 0 ? ['Pas de contract actif sur année scolaire N er N-1'] : [],
            'VILLE' => $cities,
            'STATUT BD IGOR' => ($teacher->getIgorUid() === null) ? ['Supprimé'] : ['Actif'],
        ];
    }
}
