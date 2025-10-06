<?php

namespace App\Teacher\Payment\Helper;

use App\Enum\Payment\Item\CourseErrorEnum;
use App\Teacher\Payment\Model\CourseInfoForErrorModel;

readonly class CourseErrorHelper
{
    /**
     * @return CourseErrorEnum[]
     */
    public function getErrors(CourseInfoForErrorModel $courseInfoForError): array
    {
        $errors = [];

        if (null === $courseInfoForError->getActivityType()) {
            $errors[] = CourseErrorEnum::WITHOUT_ACTIVITY;
        }

        if (null !== $courseInfoForError->getClassGroupCounter()) {
            switch ($courseInfoForError->getClassGroupCounter()) {
                case 0:
                    $errors[] = CourseErrorEnum::WITHOUT_GROUP;
                    break;
                case 1:
                    break;
                default:
                    $errors[] = CourseErrorEnum::WITH_MANY_GROUPS;
            }
        }

        if (null !== $courseInfoForError->getTeacherCounter()) {
            switch ($courseInfoForError->getTeacherCounter()) {
                case 0:
                    $errors[] = CourseErrorEnum::WITHOUT_TEACHER;
                    break;
                case 1:
                    break;
                default:
                    $errors[] = CourseErrorEnum::WITH_MANY_TEACHERS;
            }
        }

        if (null !== $courseInfoForError->getContractLineCounter()) {
            switch ($courseInfoForError->getContractLineCounter()) {
                case 0:
                    $errors[] = CourseErrorEnum::WITHOUT_CONTRACT;
                    break;
                case 1:
                    break;
                default:
                    $errors[] = CourseErrorEnum::WITH_MANY_CONTRACTS;
            }
        }

        return $errors;
    }
}
