<?php

namespace App\Service\Igor\TypeConverter;

use App\Entity\AccountingEstablishment;
use App\Entity\Teacher;
use App\Entity\Year;
use Doctrine\ORM\EntityManagerInterface;

class ContractTypeConverter extends TypeConverter
{
    private array $teacherIds = [];
    private array $years = [];

    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
        $this->teacherIds = $this->entityManager->getRepository(Teacher::class)->getIgorUids();

        foreach ($this->entityManager->getRepository(Year::class)->findAll() as $res) {
            $this->years[] = $res;
        }
    }

    public function convert(&$data): array
    {
        $savData = $data;
        $logs = [];

        //convert startAt
        try {
            if ($data['startAt'] === '') {
                $data['startAt'] = null;
            } elseif ($data['startAt']) {
                ($data['startAt'] = \DateTimeImmutable::createFromFormat(
                    'Y-m-d H:i:s.u',
                    $data['startAt']
                ))
                || throw new \Exception();
            }
        } catch (\Exception) {
            $logs[] = $this->log('CANNOT FORMAT', 'startAt', $savData);
        }

        //convert stopAt
        try {
            if ($data['stopAt'] === '') {
                $data['stopAt'] = null;
            } elseif ($data['stopAt']) {
                ($data['stopAt'] = \DateTimeImmutable::createFromFormat(
                    'Y-m-d H:i:s.u',
                    $data['stopAt']
                ))
                || throw new \Exception();
            }
        } catch (\Exception) {
            $logs[] = $this->log('CANNOT FORMAT', 'stopAt', $savData);
        }

        //convert closedAt
        try {
            if ($data['closedAt'] === '') {
                $data['closedAt'] = null;
            } elseif ($data['closedAt']) {
                ($data['closedAt'] = \DateTimeImmutable::createFromFormat(
                    'Y-m-d H:i:s.u',
                    $data['closedAt']
                ))
                || throw new \Exception();
            }
        } catch (\Exception) {
            $logs[] = $this->log('CANNOT FORMAT', 'closedAt', $savData);
        }

        //convert igorCreatedAt
        try {
            if ($data['igorCreatedAt'] === '') {
                $data['igorCreatedAt'] = null;
            } elseif ($data['igorCreatedAt']) {
                ($data['igorCreatedAt'] = \DateTimeImmutable::createFromFormat(
                    'Y-m-d H:i:s.u',
                    $data['igorCreatedAt']
                ))
                || throw new \Exception();
            }
        } catch (\Exception) {
            $logs[] = $this->log('CANNOT FORMAT', 'igorCreatedAt', $savData);
        }

        //convert igorUpdatedAt
        try {
            if ($data['igorUpdatedAt'] === '') {
                $data['igorUpdatedAt'] = null;
            } elseif ($data['igorUpdatedAt']) {
                ($data['igorUpdatedAt'] = \DateTimeImmutable::createFromFormat(
                    'Y-m-d H:i:s.u',
                    $data['igorUpdatedAt']
                ))
                || throw new \Exception();
            }
        } catch (\Exception) {
            $logs[] = $this->log('CANNOT FORMAT', 'igorUpdatedAt', $savData);
        }

        //get Teacher
        if (key_exists($data['teacher'], $this->teacherIds)) {
            $data['teacher'] = $this->entityManager->getReference(
                Teacher::class,
                $this->teacherIds[$data['teacher']]
            );
        } else {
            $data['teacher'] = null;
            $logs[] = $this->log('CANNOT FIND', 'teacher', $savData);
        }

        //get AccountingEstablishment
        ($data['accountingEstablishment'] = $this->entityManager->getRepository(
            AccountingEstablishment::class
        )->findOneBy(
            ['igorUid' => $data['accountingEstablishment']]
        ))
        || $logs[] = $this->log('CANNOT FIND', 'accountingEstablishment', $savData);

        //get years
        $years = [];
        if ($data['startAt']) {
            if ($data['stopAt']) {
                /** @var Year $year */
                foreach ($this->years as $year) {
                    if (!($data['stopAt'] <= $year->getStartAt() || $data['startAt'] > $year->getStopAt())) {
                        $years[] = $this->entityManager->getReference(Year::class, $year->getId());
                    }
                }
            } else {
                foreach ($this->years as $year) {
                    if ($data['startAt'] <= $year->getStopAt()) {
                        $years[] = $this->entityManager->getReference(Year::class, $year->getId());
                    }
                }
            }
        }
        $data['years'] = $years;

        return $logs;
    }
}
