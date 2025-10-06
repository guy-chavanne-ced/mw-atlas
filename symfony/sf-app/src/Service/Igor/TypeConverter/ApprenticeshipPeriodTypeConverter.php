<?php

namespace App\Service\Igor\TypeConverter;

use App\Entity\Apprenticeship;
use App\Entity\Year;
use Doctrine\ORM\EntityManagerInterface;

class ApprenticeshipPeriodTypeConverter extends TypeConverter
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

        //get apprenticeship
        ($data['apprenticeship'] = $this->entityManager->getRepository(Apprenticeship::class)->findOneBy(
            ['igorUid' => $data['apprenticeship']]
        ))
        || $logs[] = $this->log('CANNOT FIND', 'apprenticeship', $savData);


        //convert startAt
        try {
            if ($data['startAt']) {
                ($data['startAt'] = \DateTimeImmutable::createFromFormat(
                    'Y-m-d H:i:s.u',                            //sql
                    $data['startAt']
                ))
                || throw new \Exception();
            }
        } catch (\Exception) {
            $logs[] = $this->log('CANNOT FORMAT', 'startAt', $savData);
        }

        //convert stopAt
        try {
            if ($data['stopAt']) {
                ($data['stopAt'] = \DateTimeImmutable::createFromFormat(
                    'Y-m-d H:i:s.u', //sql
                    //                    'Y-m-d H:i:s', //csv
                    $data['stopAt']
                ))
                || throw new \Exception();
            }
        } catch (\Exception) {
            $logs[] = $this->log('CANNOT FORMAT', 'stopAt', $savData);
        }

        //get years
        $years = [];
        if ($data['startAt'] && $data['stopAt']) {
            /** @var Year $year */
            foreach ($this->years as $year) {
                if (!($data['stopAt'] <= $year->getStartAt() || $data['startAt'] > $year->getStopAt())) {
                    $years[] = $this->entityManager->getReference(Year::class, $year->getId());
                }
            }
        }
        $data['years'] = $years;

        return $logs;
    }
}
