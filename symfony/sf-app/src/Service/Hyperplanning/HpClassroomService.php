<?php

namespace App\Service\Hyperplanning;

use App\Entity\Hp\HpClassroom;
use App\Entity\Hp\HpClassroomCategory;
use App\Entity\Igor\Classroom;
use App\Entity\Igor\ClassroomCategory;
use App\Entity\Year;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;

class HpClassroomService extends HpService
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
        $classname = 'Classroom';
        $this->initFamilies(
            $this->hp_families['family_use'][$classname],
            array_intersect($this->hp_families['family_use'][$classname], $this->hp_families['mapped_family'])
        );
    }

    protected function getHpStatus($obj, Year $year): string
    {
        $status = parent::getHpStatus($obj, $year);

        if (get_class($obj) === ClassroomCategory::class) {
            count($obj->getActiveClassrooms()) === 0 && !$obj->isInHp($year)
            && $status = 'NOTHING_TO_DO';

            count($obj->getActiveClassrooms()) === 0 && $obj->isInHp($year)
            && $status = 'DELETE_NEEDED';
        }

        return $status;
    }

    public function classroomSync(Classroom &$classroom, Year $year): bool
    {
        $this->log(
            [
                'action' => 'classroom_sync',
                'context' =>
                    [
                        'igorUid' => $classroom->getIgorUid(),
                    ],
            ]
        );
        return $this->classroomOrClassroomCategorySync($classroom, $year);
    }

    public function classroomCategorySync(ClassroomCategory &$category, Year $year): bool
    {
        $this->log(
            [
                'action' => 'classroom_category_sync',
                'context' =>
                    [
                        'igorUid' => $category->getIgorUid(),
                    ],
            ]
        );
        return $this->classroomOrClassroomCategorySync($category, $year);
    }

    private function classroomOrClassroomCategorySync(Classroom|ClassroomCategory &$obj, Year $year): bool
    {
        $status = $this->getHpStatus($obj, $year);
        $toPersist = false;

        if ($status === 'NOTHING_TO_DO') {
            if ($obj->getHpObject($year)?->isToSync() === true) {
                $toPersist = true;
                $obj->getHpObject($year)->setToSync(false);
            }
        }

        if ($status === 'CREATION_NEEDED') {
            ['res' => $hpUid, 'error' => $error]
                = $this->call('CreerSalleAvecIdentifiant', $obj)(
                    $obj->getHpName(),
                    $obj->getHpCode(),
                    $obj->getHpIdentifier()
                );

            if ('OBJECT_EXIST' === $error) {
                ['res' => $hpUid]
                    = $this->call('AccederSalleParIdentifiant', $obj)(
                        $obj->getHpIdentifier()
                    );
            }

            if ($hpUid) {
                $hpObject = $obj->getHpObject($year);
                if (!$hpObject) {
                    $hpObject = match (get_class($obj)) {
                        Classroom::class => new HpClassroom(),
                        ClassroomCategory::class => new HpClassroomCategory(),
                    };
                    $hpObject->setYear($year);
                    $obj->addHpObject($hpObject);
                }
                $hpObject
                    ->setToSync(false)
                    ->setHpUid($hpUid);

                $this->log(
                    [
                        'action' => 'classroom_creation',
                        'context' =>
                            [
                                'igorUid' => $obj->getIgorUid(),
                                'hpUid' => $obj->getHpObject($year)->gethpuid(),
                            ],
                    ]
                );
            }
            $toPersist = true; //todo: il faut pas le mettre dans le if ($hpUid)
        }

        if ($status === 'CREATION_NEEDED' || $status === 'UPDATE_NEEDED' || $status === 'INACTIVE_NEEDED') {
            $status === 'UPDATE_NEEDED'
            && $this->call('ModifierNomSalle', $obj)(
                $obj->getHpObject($year)->getHpUid(),
                $obj->getHpName()
            );

            $this->call('ModifierLibelleLongSalle', $obj)(
                $obj->getHpObject($year)->getHpUid(),
                $obj->getHpLongName()
            );

            $obj->getHpSite()
            && $this->call('ModifierSiteSalle', $obj)(
                $obj->getHpObject($year)->getHpUid(),
                $obj->getHpSite()
            );

            get_class($obj) === Classroom::class
            && $this->call('ModifierCapaciteSalle', $obj)(
                $obj->getHpObject($year)->getHpUid(),
                $obj->getHpCapacity()
            );

//            if (get_class($obj) === Classroom::class) {  //todo: verifier en recette si necessaire
            //transpose families values
            $familiesValue = $this->transposeFamiliesValues($obj->getHpOptions());
            //write into Hp Families
            foreach ($familiesValue as $famille => $value) {
                $this->setFamilyValues(
                    'Salle',
                    $obj->getHpObject($year)->getHpUid(),
                    $value,
                    $famille
                );
            }
//            }

            $obj->getHpObject($year)->setToSync(false);
            $this->log(
                [
                    'action' => 'classroom_update',
                    'context' =>
                        [
                            'igorUid' => $obj->getIgorUid(),
                            'hpUid' => $obj->getHpObject($year)->gethpuid(),
                        ],
                ]
            );
            $toPersist = true;
        }

        return $toPersist;
    }

    public function classroomCategoryAddClassrooms(ClassroomCategory $classroomCategory, Year $year)
    {
        $this->log(
            [
                'action' => 'classroomCategory_addClassrooms',
                'context' =>
                    [
                        'igorUid' => $classroomCategory->getIgorUid(),
                        'hpUid' => $classroomCategory->getHpObject($year)->gethpuid(),
                    ],
            ]
        );

        $this->call('ModifierNombreSallesMaxSalle', $classroomCategory)(
            $classroomCategory->getHpObject($year)->getHpUid(),
            (count($classroomCategory->getActiveClassrooms()) == 1
                ? 2
                : count($classroomCategory->getActiveClassrooms())
            )
        );


        ['res' => $classroomHpIds] = $this->call('SallesGroupeDeSalles', $classroomCategory)(
            $classroomCategory->getHpObject($year)->getHpUid()
        );

        /** @var Classroom $classroom */
        foreach ($classroomCategory->getClassrooms() as $classroom) {
            if ($classroom->isInIgor()) {
                if (!in_array($classroom->getHpObject($year)->getHpUid(), $classroomHpIds ?: [])) {
                    if ($classroom->isInHp($year)) {
                        if (
                            $this->call('SalleEstDansUnGroupeDeSalles', $classroom)(
                                $classroom->getHpObject($year)->getHpUid()
                            )
                        ) {
                            $this->call('RetirerSalleDeSonGroupeDeSalles', $classroom)(
                                $classroom->getHpObject($year)->getHpUid()
                            );
                        }
                        $this->log(
                            [
                                'action' => 'classroomCategory_addClassroom',
                                'context' =>
                                    [
                                        'igorUid' => $classroomCategory->getIgorUid(),
                                        'hpUid' => $classroomCategory->getHpObject($year)->gethpuid(),
                                        'classroomIgorUid' => $classroom->getIgorUid(),
                                        'classroomHpUid' => $classroom->getHpObject($year)->gethpuid(),
                                    ],
                            ]
                        );
                        ['res' => $res, 'error' => $error] = $this->call('AjouterSalleAuGroupeDeSalles', $classroom)(
                            $classroom->getHpObject($year)->getHpUid(),
                            $classroomCategory->getHpObject($year)->getHpUid()
                        );
                    }
                }
            } else {
                if ($classroom->isInHp($year)) {
                    if (
                        $this->call('SalleEstDansUnGroupeDeSalles', $classroom)(
                            $classroom->getHpObject($year)->getHpUid()
                        )
                    ) {
                        $this->call('RetirerSalleDeSonGroupeDeSalles', $classroom)(
                            $classroom->getHpObject($year)->getHpUid()
                        );
                    }
                }
            }
        }

        return true;
    }
}
