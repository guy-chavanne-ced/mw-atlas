<?php

namespace App\Service\Learning360\Adapter;

use App\Entity\School;
use App\Interface\Learning360\SynchronizableGroupInterface;

readonly class SchoolTeacherAdapter implements SynchronizableGroupInterface
{
    public function __construct(private School $school)
    {
    }

    public function getEntity(): School
    {
        return $this->school;
    }

    public function getLearning360Id(): ?string
    {
        return $this->getEntity()->getLearning360SchoolTeacher()?->getLearning360Uid();
    }

    public function getGroupName(): string
    {
        return $this->school->getBrand()->getIgorLongName() . $this->school->getRegion()->getCampus();
    }

    public function getGroupParentId(): ?string
    {
        return $this->getEntity()->getLearning360Object()?->getLearning360Uid();
    }

    public function getCustomIdentifier(): string
    {
        return sprintf("999_IntersMarqueCampus-%s", $this->getEntity()->getIgorUid());
    }
}
