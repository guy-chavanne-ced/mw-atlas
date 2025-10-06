<?php

namespace App\Teacher\Payment\Model;

class TeacherContainerModel
{
    /** @var TeacherModel[] */
    private array $listTeacher = [];

    public function getListTeacher(): array
    {
        return \array_values($this->listTeacher);
    }

    public function addTeacher(TeacherModel $teacher): TeacherModel
    {
        $this->listTeacher[$teacher->getId()] = new TeacherModel(
            $teacher->getId(),
            $teacher->getFirstName(),
            $teacher->getLastName(),
            $teacher->getSocialSecurityNumber(),
            new PaymentItemContainerModel()
        );

        return $this->listTeacher[$teacher->getId()];
    }

    public function getTeacher(TeacherModel $teacher): ?TeacherModel
    {
        $teacherId = $teacher->getId();

        if (!isset($this->listTeacher[$teacherId])) {
            return null;
        }

        return $this->listTeacher[$teacherId];
    }
}
