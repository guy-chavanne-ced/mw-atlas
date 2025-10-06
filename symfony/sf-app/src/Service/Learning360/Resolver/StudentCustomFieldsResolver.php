<?php

namespace App\Service\Learning360\Resolver;

use App\Entity\Student;
use App\Repository\StudentRepository;

readonly class StudentCustomFieldsResolver
{
    public function __construct(private StudentRepository $repository)
    {
    }

    public function resolve(Student $student): ?array
    {
        $data = $this->repository->getCustomFieldsData($student);

        if (empty($data)) {
            return null;
        }

        $data = $data[0];

        if (!isset($data['startAt'], $data['stopAt'], $data['classgroup'])) {
            return null;
        }

        $trainingPeriodStartDate = $data['startAt']->format('Y-m-d');
        $trainingPeriodEndDate = $data['stopAt']->format('Y-m-d');
        $brandName = $data['classgroup']['actionProduction']['trainingPeriod']['brand']['igorLongName'];
        $areaName = $data['classgroup']['actionProduction']['trainingPeriod']['region']['igorName'];

        return [
            'campus' => "$brandName - $areaName",
            'startDate' => $trainingPeriodStartDate,
            'endDate' => $trainingPeriodEndDate,
            'brand' => $brandName,
        ];
    }
}
