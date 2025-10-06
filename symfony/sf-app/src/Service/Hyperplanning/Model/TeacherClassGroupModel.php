<?php

namespace App\Service\Hyperplanning\Model;

class TeacherClassGroupModel
{
    public function __construct(
        private readonly int $teacher,
        private readonly int $classGroup,
        private readonly int $year,
    ) {
    }

    public function getTeacher(): int
    {
        return $this->teacher;
    }

    public function getClassGroup(): int
    {
        return $this->classGroup;
    }

    public function getYear(): int
    {
        return $this->year;
    }
}
