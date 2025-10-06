<?php

namespace App\Service\Learning360\Resolver;

use App\Entity\Teacher;
use App\Repository\TeacherRepository;

readonly class TeacherCustomFieldsResolver
{
    public function __construct(private TeacherRepository $repository)
    {
    }

    public function resolve(Teacher $teacher): ?array
    {
        $data = $this->repository->getCustomFieldsData($teacher);

        if (empty($data)) {
            return null;
        }

        $data = $data[0];

        if (!isset($data['contract']['startAt'], $data['contract']['stopAt'], $data['brand'])) {
            return null;
        }

        $contractStartDate = $data['contract']['startAt']->format('Y-m-d');
        $contractEndDate = $data['contract']['stopAt']->format('Y-m-d');
        $brandName = $data['brand']['igorLongName'];

        return [
            'startDate' => $contractStartDate,
            'endDate' => $contractEndDate,
            'brand' => $brandName,
        ];
    }
}
