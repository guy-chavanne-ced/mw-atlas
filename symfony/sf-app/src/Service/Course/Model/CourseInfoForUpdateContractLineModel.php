<?php

namespace App\Service\Course\Model;

class CourseInfoForUpdateContractLineModel
{
    public function __construct(
        private readonly int $courseId,
        private readonly ?int $contractLineId,
        private readonly ?int $contractLineCounter,
    ) {
    }

    public function getCourseId(): int
    {
        return $this->courseId;
    }

    public function getContractLineId(): ?int
    {
        return $this->contractLineId;
    }

    public function getContractLineCounter(): ?int
    {
        return $this->contractLineCounter;
    }
}
