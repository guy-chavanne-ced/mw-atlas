<?php

namespace App\Service\Igor\TypeConverter;

use App\Entity\ActionProduction;
use App\Entity\Igor\Brand;
use App\Entity\Igor\Region;
use App\Entity\Year;
use Doctrine\ORM\EntityManagerInterface;

class TdTypeConverter extends TypeConverter
{
    private array $years = [];

    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
        foreach ($this->entityManager->getRepository(Year::class)->findBy(['isActive' => 1]) as $res) {
            $this->years[] = $res;
        }
    }

    public function convert(&$data): array
    {
        $savData = $data;
        $logs = [];

        if ('GEN000' === $data['codeModule'] && '10' !== $data['groupNumber']) {
            //get ActionProduction
            if (
                !($data['actionProduction'] = $this->entityManager->getRepository(ActionProduction::class)
                    ->findOneBy(['igorUid' => $data['actionProduction']]))
            ) {
                $logs[] = $this->log('CANNOT FIND', 'actionProduction', $savData);
                $data['actionProduction'] = null;
            }

            $data['inIgor'] = $data['actionProduction']?->isInIgor() ? true : false;

            //get Brand
            ($data['brand'] = $this
                ->entityManager
                ->getRepository(Brand::class)
                ->findOneBy(['igorUid' => $data['brand']]))
            || $logs[] = $this->log('CANNOT FIND', 'brand', $savData);

            //get Campus
            ($data['campus'] =
                $this->entityManager
                    ->getRepository(Region::class)
                    ->findOneBy(['igorUid' => $data['campus']])
                    ?->getCampus())
            || $logs[] = $this->log('CANNOT FIND', 'campus', $savData);

            //get years
            $years = [];
            /** @var Year $year */
            if ($data['actionProduction']) {
                foreach ($this->years as $year) {
                    if (
                        !(
                            $data['actionProduction']->getStopAt() <= $year->getStartAt()
                            || $data['actionProduction']->getStartAt() > $year->getStopAt()
                        )
                    ) {
                        $years[] = $this->entityManager->getReference(Year::class, $year->getId());
                    }
                }
            }
            $data['years'] = $years;
        } else {
            $data = null;
        }

        return $logs;
    }
}
