<?php

namespace App\Logger\Model;

use App\Logger\Interface\ExtraSerializer;

class ContractLineModel implements ExtraSerializer
{
    public function __construct(
        private readonly int $courseId
    ) {
    }

    public function getCourseId(): int
    {
        return $this->courseId;
    }

    public function extraSerialize(): array
    {
        return [
            \sprintf('courseId = %d', $this->courseId),
        ];
    }
}
