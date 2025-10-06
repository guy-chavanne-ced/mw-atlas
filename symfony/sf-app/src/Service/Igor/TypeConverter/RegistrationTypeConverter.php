<?php

namespace App\Service\Igor\TypeConverter;

use App\Entity\Apprenticeship;
use App\Entity\Igor\ClassGroup;
use App\Entity\Student;
use App\Entity\Year;
use Doctrine\ORM\EntityManagerInterface;

class RegistrationTypeConverter extends TypeConverter
{
    private array $studentIds = [];
    private array $apprenticeshipIds = [];
    private array $classGroupIds = [];
    private array $years = [];

    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
        foreach ($this->entityManager->getRepository(Student::class)->findAll() as $res) {
            $this->studentIds[$res->getIgorPersonUid()] = $res->getId();
        }
        foreach ($this->entityManager->getRepository(Apprenticeship::class)->findAll() as $res) {
            $this->apprenticeshipIds[$res->getIgorUid()] = $res->getId();
        }
        foreach ($this->entityManager->getRepository(ClassGroup::class)->findAll() as $res) {
            $this->classGroupIds[$res->getIgorUid()] = $res->getId();
        }
        foreach ($this->entityManager->getRepository(Year::class)->findBy(['isActive' => 1]) as $res) {
            $this->years[] = $res;
        }
    }

    public function convert(&$data): array
    {
        $savData = $data;
        $logs = [];

        //convert student
        if (key_exists($data['student'], $this->studentIds)) {
            $data['student'] = $this->entityManager->getReference(
                Student::class,
                $this->studentIds[$data['student']]
            );
        } else {
            $data['student'] = null;
            $logs[] = $this->log(
                'CANNOT FIND',
                'student',
                $savData,
            );
        }

        //convert apprenticeship
        if (key_exists($data['apprenticeship'], $this->apprenticeshipIds)) {
            $data['apprenticeship'] = $this->entityManager->getReference(
                Apprenticeship::class,
                $this->apprenticeshipIds[$data['apprenticeship']]
            );
        } else {
            $data['apprenticeship'] = null;
        }

        //convert classGroup
        if (key_exists($data['classGroup'], $this->classGroupIds)) {
            $data['classGroup'] = $this->entityManager->getReference(
                ClassGroup::class,
                $this->classGroupIds[$data['classGroup']]
            );
        } else {
            $data['classGroup'] = null;
            $logs[] = $this->log(
                'CANNOT FIND',
                'classGroup',
                $savData,
            );
        }

        //convert createdAt,
        try {
            if ($data['createdAt']) {
                ($data['createdAt'] = (\DateTimeImmutable::createFromFormat(
                    'Y-m-d H:i:s.u',
                    $data['createdAt']
                )->add(new \DateInterval('P1D'))))
                || throw new \Exception();
            }
        } catch (\Exception $e) {
            $logs[] = $this->log('CANNOT FORMAT', 'createdAt', $savData);
        }

        //convert updatedAt,
        try {
            if ($data['updatedAt']) {
                ($data['updatedAt'] = (\DateTimeImmutable::createFromFormat(
                    'Y-m-d H:i:s.u',
                    $data['updatedAt']
                )->add(new \DateInterval('P1D'))))
                || throw new \Exception();
            }
        } catch (\Exception $e) {
            $logs[] = $this->log('CANNOT FORMAT', 'updatedAt', $savData);
        }

        //convert startAt,
        try {
            if ($data['startAt']) {
                ($data['startAt'] = \DateTimeImmutable::createFromFormat(
                    'Y-m-d H:i:s.u',
                    $data['startAt']
                ))
                || throw new \Exception();
            }
        } catch (\Exception $e) {
            $data['startAt'] = null;
            $logs[] = $this->log('CANNOT FORMAT', 'startAt', $savData);
        }

        //convert stopAt,
        try {
            if ($data['stopAt']) {
                ($data['stopAt'] = (\DateTimeImmutable::createFromFormat(
                    'Y-m-d H:i:s.u',
                    $data['stopAt']
                )->add(new \DateInterval('P1D'))))
                || throw new \Exception();
            }
        } catch (\Exception $e) {
            $data['stopAt'] = null;
            $logs[] = $this->log('CANNOT FORMAT', 'stopAt', $savData);
        }

        //convert exitAt
        try {
            if ($data['exitAt']) {
                ($data['exitAt'] = (\DateTimeImmutable::createFromFormat(
                    'Y-m-d H:i:s.u', //sql
                    $data['exitAt']
                )->add(new \DateInterval('P1D'))))
                || throw new \Exception();
            }
        } catch (\Exception $e) {
            $logs[] = $this->log('CANNOT FORMAT', 'exitAt', $savData);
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

        //convert situation,
        //convert status,
        //convert exitReason,

        return $logs;
    }
}
