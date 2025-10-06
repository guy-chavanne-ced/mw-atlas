<?php

namespace App\Service\Hyperplanning\Mapper;

use App\Entity\Igor\Course;
use App\Service\Hyperplanning\Model\CourseForTeamsLinkModel;

class CourseMapper
{
    public function convert(Course $course): CourseForTeamsLinkModel
    {
        return new CourseForTeamsLinkModel(
            $course->getHpUid(),
            $course->getWeek()->getHpNumber(),
            $course->getTeamsLink(),
            $course->getWeek()->getYear()->getName(),
        );
    }
}
