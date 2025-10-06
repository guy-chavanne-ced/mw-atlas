<?php

namespace App\Teacher\Payment\Model;

use App\Enum\Payment\Item\ComplementaryActivityErrorEnum;
use App\Enum\Payment\Item\CourseErrorEnum;
use App\Enum\Payment\TeacherErrorEnum;

class ErrorModel
{
    public function __construct(
        private readonly CourseErrorEnum|ComplementaryActivityErrorEnum|TeacherErrorEnum $error,
        private readonly string $label,
        private TeacherContainerModel $teacherContainer,
        private readonly ErrorTypeModel $errorType,
    ) {
    }

    public function getError(): CourseErrorEnum|ComplementaryActivityErrorEnum|TeacherErrorEnum
    {
        return $this->error;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function getTeacherContainer(): TeacherContainerModel
    {
        return $this->teacherContainer;
    }

    public function getErrorType(): ErrorTypeModel
    {
        return $this->errorType;
    }
}
