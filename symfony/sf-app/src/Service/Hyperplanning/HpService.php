<?php

namespace App\Service\Hyperplanning;

use App\Entity\Hp\HpMapping;
use App\Entity\Igor\Course;
use App\Entity\Year;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\Service\Attribute\Required;

class HpService extends HpSoapService
{
    public array $familiesUid = [];
    public array $labels = [];
    protected array $mappedFamilies = [];

    #[required] public EntityManagerInterface $entityManager;

    public function __construct(LoggerInterface $logger, EntityManagerInterface $entityManager)
    {
        parent::__construct($logger, $entityManager);
    }

    protected function transposeFamiliesValues($hpOptions)
    {
        $familiesValue = [];
        foreach ($hpOptions as $familyName => $labels) {
            $familiesValue[$familyName] = [];

            if (!key_exists($familyName, $this->mappedFamilies)) {
                $familiesValue[$familyName] = $labels;
            } else {
                if ($labels) {
                    foreach ($labels as $label) {
                        $mapping = $this->entityManager->getRepository(HpMapping::class)->findOneBy([
                            'category' => $familyName,
                            'input' => $label
                        ]);
                        $mappedLabel = $mapping?->getOutput();
                        if ($mappedLabel) {
                            $familiesValue[$familyName][] = $mappedLabel;
                        } elseif (!$mapping) {
                            $newMapping = new HpMapping();
                            $newMapping->setCategory($familyName);
                            $newMapping->setInput($label);
                            $this->entityManager->persist($newMapping);
                            $this->entityManager->flush();
                        }
                    }
                }
            }
        }
        return $familiesValue;
    }

    public function initFamilies($familiesName, $mappedFamilies = []): void
    {
        $this->io->title('Load families labels');
        foreach ($mappedFamilies as $familyName) {
            $this->mappedFamilies[$familyName] = null;
        }

        //read and load in an array the hp labels families
        foreach ($familiesName as $familyName) {
            $this->io->writeln('Load ' . $familyName);

            //get Family hpUid
            ['res' => $familyUids] = $this->call('FamillesDeLibelle')($familyName);

            $familyUid = null;
            if (!$familyUids) {
                $this->logger->error('Famille <' . $familyName . '> doesn\'t exist');
            } else {
                $familyUid = $familyUids[0];
            }

            //save Family hpUid
            $this->familiesUid[$familyName] = $familyUid;

            //get Family labels
            if ($familyUid) {
                //get labels hpUids
                ['res' => $labelsUids] = $this->call('ToutesLesRubriquesDeLaFamille')($familyUid);
                //get labels
                ['res' => $labels] = $this->call('LibellesTableauDeRubriques')($labelsUids);

                //save Family labels
                $this->labels[$familyName] = [];
                foreach ($labelsUids as $k => $labelUid) {
                    $this->labels[$familyName][$labels[$k]] = $labelUid;
                }
            }
        }
    }

    public function setFamilyValues($objectType, $objectUid, $labels, $familyName): void
    {
        if (!key_exists($familyName, $this->familiesUid)) {
            $this->logger->error("$familyName family is not initialize for " . strtoupper($objectType ?: ''));
            return;
        }
        $functions = [
            'RubriqueDeFamille' => [
                'Matiere' => 'RubriqueDeLaMatiereDeFamille',
                'Enseignant' => 'RubriqueDeLEnseignantDeFamille',
                'Promotion' => 'RubriqueDeLaPromotionDeFamille',
                'TDOption' => 'RubriqueDuTDOptionDeFamille',
                'Etudiant' => 'RubriqueDeLEtudiantDeFamille',
                'Salle' => 'RubriqueDeLaSalleDeFamille',
                'Cours' => 'RubriqueDuCoursDeFamille',
            ],
            'AjouterUneRubrique' => [
                'Matiere' => 'AjouterUneRubriqueALaMatiere',
                'Enseignant' => 'AjouterUneRubriqueALEnseignant',
                'Promotion' => 'AjouterUneRubriqueALaPromotion',
                'TDOption' => 'AjouterUneRubriqueAuTDOption',
                'Etudiant' => 'AjouterUneRubriqueALEtudiant',
                'Salle' => 'AjouterUneRubriqueALaSalle',
                'Cours' => 'AjouterUneRubriqueAuCours',
            ],
            'EnleverUneRubrique' => [
                'Matiere' => 'EnleverUneRubriqueALaMatiere',
                'Enseignant' => 'EnleverUneRubriqueALEnseignant',
                'Promotion' => 'EnleverUneRubriqueALaPromotion',
                'TDOption' => 'EnleverUneRubriqueAuTDOption',
                'Etudiant' => 'EnleverUneRubriqueALEtudiant',
                'Salle' => 'EnleverUneRubriqueALaSalle',
                'Cours' => 'EnleverUneRubriqueAuCours',
            ]
        ];

        //get family labels uids for this object
        ['res' => $a_actualLabelsUids] = $this->call($functions['RubriqueDeFamille'][$objectType])(
            $this->familiesUid[$familyName],
            $objectUid
        );

        null === $a_actualLabelsUids
        && $a_actualLabelsUids = [];


        $goalLabelsUid = [];
        foreach ($labels as $label) {
            //tronquer libelle si taille > 80 caracteres        //todo: deplacer dans les entites getHpOptions()
            if (strlen($label) > 80) {
                $label = substr($label, 0, 79);
                $label = trim($label);
            }

            //get labelUid
            $labelUid = key_exists($label, $this->labels[$familyName]) ? $this->labels[$familyName][$label] : null;

//            //create label if not exist and if family is an mappedFamily
//            if (!$labelUid && key_exists($familyName, $this->mappedFamilies)) {
            //create label if not exist
            if (!$labelUid) {
                $this->logger->warning("add label $label for family $familyName " . $this->familiesUid[$familyName]);

                //create it
                ['res' => $labelUid] = $this->call('CreerRubriqueDeFamille')($this->familiesUid[$familyName], $label);
                //save labelUid in mem
                $this->labels[$familyName][$label] = $labelUid;
            }

            if ($labelUid) {
                $goalLabelsUid[] = $labelUid;
            } else {
                $this->logger->warning('label <' . $label . '> doesn\'t exist for <' . $familyName . '> family');
            }
        }

        $labelsUidsToAdd = array_diff($goalLabelsUid, $a_actualLabelsUids);
        $labelsUidsToRemove = array_diff($a_actualLabelsUids, $goalLabelsUid);

        //update object families
        foreach ($labelsUidsToAdd as $labelUid) {
            $this->call($functions['AjouterUneRubrique'][$objectType])($labelUid, $objectUid);
        }
        foreach ($labelsUidsToRemove as $labelUid) {
            $this->call($functions['EnleverUneRubrique'][$objectType])($labelUid, $objectUid);
        }
    }

    protected function log($infos = [])
    {
//        $this->io->info($infos['action'] . "\n" . json_encode($infos['context']));
        //todo: remettre en place le log??
    }

    protected function getHpStatus($obj, Year $year): string
    {
        if (
            get_class($obj) === Course::class
        ) {
            $status = 'NOTHING_TO_DO';

            $obj->isInIgor()
            && (!$obj->isInHp($year) || null === $obj->getHpUid())
            && $status = 'CREATION_NEEDED';

            $obj->isInIgor()
            && $obj->isInHp($year)
            && null !== $obj->getHpUid($year)
            && $obj->isToSync()
            && $status = 'UPDATE_NEEDED';

            !$obj->isInIgor()
            && $obj->isInHp($year)
            && null !== $obj->getHpUid($year)
            && $status = 'INACTIVE_NEEDED';
        } else {
            $status = 'NOTHING_TO_DO';

            $obj->isInIgor()
            && (!$obj->isInHp($year) || null === $obj->getHpUid($year))
            && $status = 'CREATION_NEEDED';

            $obj->isInIgor()
            && $obj->isInHp($year)
            && null !== $obj->getHpUid($year)
            && $obj->getHpObject($year)->isToSync()
            && $status = 'UPDATE_NEEDED';

            !$obj->isInIgor()
            && $obj->isInHp($year)
            && null !== $obj->getHpUid($year)
            && $status = 'INACTIVE_NEEDED';
        }

        return $status;
    }
}
