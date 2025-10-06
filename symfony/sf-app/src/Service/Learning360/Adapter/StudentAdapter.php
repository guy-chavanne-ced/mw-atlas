<?php

namespace App\Service\Learning360\Adapter;

use App\Entity\Student;
use App\Enum\Learning360\CustomFieldEnum;
use App\Interface\Learning360\SynchronizableUserInterface;
use App\Repository\StudentRepository;

readonly class StudentAdapter extends AbstractUserAdapter implements SynchronizableUserInterface
{
    private StudentRepository $studentRepository;

    public function __construct(
        private Student $student,
        private array $targetGroupIds,
        private ?array $resolvedCustomFields
    ) {
        parent::__construct($student);
    }

    public function getEntity(): Student
    {
        return $this->student;
    }

    public function getLearning360Id(): string
    {
        return $this->getEntity()->getLearning360Object()->getLearning360Uid();
    }

    public function getEmail(): string
    {
        return $this->getEntity()->getProfessionalEmail();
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
            CustomFieldEnum::CAMPUS->value => $this->getResolvedCustomFields()['campus'] ?? 'No data',
            CustomFieldEnum::CIVILITY->value => $this->getEntity()->getCivility() ?? 'No data',
            CustomFieldEnum::TRACK->value => $this->getEntity()->getTrack() ?? 'No data',
            CustomFieldEnum::CYCLE->value => $this->getEntity()->getCycle() ?? 'No data',
            CustomFieldEnum::TRAINING_PERIOD_START->value => $this->getResolvedCustomFields()['startDate'] ?? 'No data',
            CustomFieldEnum::TRAINING_PERIOD_END->value => $this->getResolvedCustomFields()['endDate'] ?? 'No data',
            CustomFieldEnum::FUNCTION->value => $this->getLearning360Role(),
            CustomFieldEnum::DISABILITY->value => (string) $this->getEntity()->isDisability() ?? 'No data',
            CustomFieldEnum::STUDY_MODE->value => $this->getEntity()->getStudyMode() ?? 'No data',
            CustomFieldEnum::BRAND->value => $this->getResolvedCustomFields()['brand'] ?? 'No data',
        ];
    }

    public function getLearning360Role(): string
    {
        return 'learner';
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
