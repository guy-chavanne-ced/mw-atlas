<?php

namespace App\Csv\Model;

use App\Enum\GroupFlPeriodCodeEnum;

class GroupFlModel
{
    public function __construct(
        private readonly int $groupId,
        private readonly string $groupShortName,
        private readonly string $groupMidlleName,
        private readonly string $groupLongName,
        private readonly \DateTimeImmutable $startAt,
        private readonly \DateTimeImmutable $stopAt,
        private readonly int $maxWorkforce,
        private readonly string $establishmentCode,
        private readonly string $trainingCode,
        private readonly GroupFlPeriodCodeEnum $periodCode,
        private readonly int $modular = 1,
        private readonly int $groupPlanning = 1,
        private readonly ?string $calendarPlanning = null,
    ) {
    }

    public function getGroupId(): int
    {
        return $this->groupId;
    }

    public function getGroupShortName(): string
    {
        return $this->groupShortName;
    }

    public function getGroupMidlleName(): string
    {
        return $this->groupMidlleName;
    }

    public function getGroupLongName(): string
    {
        return $this->groupLongName;
    }

    public function getStartAt(): \DateTimeImmutable
    {
        return $this->startAt;
    }

    public function getStopAt(): \DateTimeImmutable
    {
        return $this->stopAt;
    }

    public function getMaxWorkforce(): int
    {
        return $this->maxWorkforce;
    }

    public function getEstablishmentCode(): string
    {
        return $this->establishmentCode;
    }

    public function getTrainingCode(): string
    {
        return $this->trainingCode;
    }

    public function getPeriodCode(): GroupFlPeriodCodeEnum
    {
        return $this->periodCode;
    }

    public function getModular(): int
    {
        return $this->modular;
    }

    public function getGroupPlanning(): int
    {
        return $this->groupPlanning;
    }

    public function getCalendarPlanning(): ?string
    {
        return $this->calendarPlanning;
    }
}
