<?php

namespace App\Service\Learning360\Adapter;

use App\Entity\Teacher;
use App\Enum\Learning360\CustomFieldEnum;
use App\Interface\Learning360\SynchronizableGroupInterface;
use App\Interface\Learning360\SynchronizableUserInterface;

readonly class TeacherAdapter extends AbstractUserAdapter implements
    SynchronizableUserInterface,
    SynchronizableGroupInterface
{
    public function __construct(
        private Teacher $teacher,
        private array $targetGroupIds,
        private ?array $resolvedCustomFields
    ) {
        parent::__construct($teacher);
    }

    public function getGroupName(): string
    {
        return $this->teacher->getName();
    }

    public function getGroupParentId(): ?string
    {
        return $_ENV['THREE_SIXTY_LEARNING_ROOT'];
    }

    public function getEntity(): Teacher
    {
        return $this->teacher;
    }

    public function getLearning360Id(): string
    {
        return $this->getEntity()->getLearning360Object()->getLearning360Uid();
    }

    public function getEmail(): string
    {
        return $this->getEntity()->getHpEmailAddress();
    }

    public function getFirstName(): string
    {
        return $this->getEntity()->getHpFirstName();
    }

    public function getLastName(): string
    {
        return $this->getEntity()->getHpLastName();
    }

    public function getCustomIdentifier(): string
    {
        return $this->getEntity()->getIgorUid();
    }

    public function getCustomFields(): array
    {
        return [
            CustomFieldEnum::CIVILITY->value => $this->getEntity()->getCivility() ?? 'No data',
            CustomFieldEnum::CONTRACT_START->value => $this->getResolvedCustomFields()['startDate'] ?? 'No data',
            CustomFieldEnum::CONTRACT_END->value => $this->getResolvedCustomFields()['endDate'] ?? 'No data',
            CustomFieldEnum::FUNCTION->value => $this->getLearning360Role(),
            CustomFieldEnum::BRAND->value => $this->getResolvedCustomFields()['brand'] ?? 'No data',
        ];
    }

    public function getLearning360Role(): string
    {
        return 'author';
    }

    public function getTargetGroupIds(): array
    {
        return $this->targetGroupIds;
    }

    private function getResolvedCustomFields(): ?array
    {
        return $this->resolvedCustomFields;
    }
}
