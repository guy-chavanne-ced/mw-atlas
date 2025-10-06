<?php

namespace App\Teacher\Payment\Model;

class ToQualifyContainerModel
{
    public function __construct(
        private TeacherContainerModel $teacherContainer,
    ) {
    }

    public function getTeacherContainer(): TeacherContainerModel
    {
        return $this->teacherContainer;
    }
}
