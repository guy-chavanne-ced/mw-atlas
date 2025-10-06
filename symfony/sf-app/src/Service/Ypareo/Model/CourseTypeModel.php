<?php

namespace App\Service\Ypareo\Model;

class CourseTypeModel
{
    public function __construct(
        private readonly string $ypareoUid,
        private readonly string $name,
    ) {
    }

    public function getYpareoUid(): string
    {
        return $this->ypareoUid;
    }

    public function getName(): string
    {
        return $this->name;
    }
}
