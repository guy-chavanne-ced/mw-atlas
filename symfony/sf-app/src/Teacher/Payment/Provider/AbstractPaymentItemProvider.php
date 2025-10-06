<?php

namespace App\Teacher\Payment\Provider;

use App\Enum\Payment\TeacherErrorEnum;
use App\Teacher\Payment\Model\ErrorContainerModel;
use App\Teacher\Payment\Model\TeacherModel;

abstract class AbstractPaymentItemProvider
{
    protected function addTeacherInError(
        ErrorContainerModel $errorContainer,
        TeacherErrorEnum $error,
        TeacherModel $teacher
    ): void {
        $errorTeacherContainer = $errorContainer
            ->getError($error)
            ->getTeacherContainer();
        $errorTeacher = $errorTeacherContainer
            ->getTeacher($teacher);

        if (null === $errorTeacher) {
            $errorTeacherContainer->addTeacher($teacher);
        }
    }
}
