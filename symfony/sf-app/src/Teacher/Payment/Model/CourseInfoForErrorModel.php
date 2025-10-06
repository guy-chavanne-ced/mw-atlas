<?php

namespace App\Teacher\Payment\Model;

readonly class CourseInfoForErrorModel
{
    public function __construct(
        private ?int $teacherCounter,
        private ?int $classGroupCounter,
        private ?int $contractLineCounter,
        private ?string $activityType,
    ) {
    }

    public function getTeacherCounter(): ?int
    {
        return $this->teacherCounter;
    }

    public function getClassGroupCounter(): ?int
    {
        return $this->classGroupCounter;
    }

    public function getContractLineCounter(): ?int
    {
        return $this->contractLineCounter;
    }

    public function getActivityType(): ?string
    {
        return $this->activityType;
    }
}
