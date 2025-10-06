<?php

namespace App\Service\Graph\Meeting\Mapper;

use App\Entity\Igor\Course;
use App\Service\Graph\Meeting\Model\CourseModel;

class CourseMapper
{
    public function convert(Course $course): CourseModel
    {
        return new CourseModel(
            $course->getId(),
            $course->getStartAt(),
            $course->getStopAt(),
            $course->getCourseModule()->getIgorName(),
            $course?->getTeacher()?->getProfessionalEmail(),
        );
    }
}
