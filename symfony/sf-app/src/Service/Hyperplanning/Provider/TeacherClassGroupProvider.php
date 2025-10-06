<?php

namespace App\Service\Hyperplanning\Provider;

use App\Entity\Year;
use App\Repository\Igor\CourseRepository;
use App\Service\Hyperplanning\Model\CollectionTeacherClassGroupModel;
use App\Service\Hyperplanning\Model\TeacherClassGroupModel;

class TeacherClassGroupProvider
{
    public function __construct(
        private readonly CourseRepository $courseRepository
    ) {
    }

    public function getListTeacherClassGroup(Year $year): CollectionTeacherClassGroupModel
    {
        $data = new CollectionTeacherClassGroupModel();

        foreach ($this->courseRepository->getListTeacherClassGroup($year) as $teacherClassGroup) {
            $data->addElement(new TeacherClassGroupModel(
                $teacherClassGroup['teacher'],
                $teacherClassGroup['class_group_promotion'] ?? $teacherClassGroup['class_group_td'],
                $year->getId(),
            ));
        }

        return $data;
    }
}
