<?php

namespace App\Service\Learning360\Adapter;

use App\Entity\Teacher;
use App\Interface\Learning360\SynchronizableGroupInterface;

readonly class TeacherGroupAdapter implements SynchronizableGroupInterface
{
    public function __construct(private Teacher $teacher)
    {
    }

    public function getGroupName(): string
    {
        return $this->teacher->getName();
    }

    public function getGroupParentId(): ?string
    {
        return $_ENV['THREE_SIXTY_LEARNING_ROOT_TEACHER'];
    }

    public function getEntity(): Teacher
    {
        return $this->teacher;
    }

    public function getLearning360Id(): string
    {
        return $this->getEntity()->getLearning360GroupTeacher()->getLearning360Uid();
    }

    public function getCustomIdentifier(): string
    {
        return sprintf("999_IntersCetD-%s", $this->getEntity()->getIgorUid());
    }
}
